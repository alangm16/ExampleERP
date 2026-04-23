<?php 
include "../../version.php";
require "../common/apiserver.php";

session_start();

// Limpiar sesión de login si han pasado más de 5 minutos
if (isset($_SESSION["login_processing_time"]) && 
    (time() - $_SESSION["login_processing_time"]) > 300) {
    unset($_SESSION["login_processing"]);
    unset($_SESSION["login_processing_time"]);
}

// Prevenir múltiples envíos del formulario
if (isset($_REQUEST["login"])) {
    // Verificar si ya se está procesando un login
    if (isset($_SESSION["login_processing"]) && $_SESSION["login_processing"] === true) {
        // Si ya se está procesando, mostrar mensaje y no hacer nada
        $mensaje_error = "Ya se está procesando un intento de inicio de sesión. Por favor espera.";
    } else {
        // Marcar que se está procesando el login con timestamp
        $_SESSION["login_processing"] = true;
        $_SESSION["login_processing_time"] = time();
        
        // Validar campos requeridos
        $username = trim($_REQUEST["nombre_usuario"] ?? "");
        $password = trim($_REQUEST["password"] ?? "");
        $token = trim($_REQUEST["instancia"] ?? "");
        
        // Verificar que todos los campos estén completos
        if (empty($username) || empty($password) || empty($token)) {
            $mensaje_error = "Por favor completa todos los campos requeridos.";
        } else {
            if (isset($_POST['recordar_usuario'])) {
                // Configura el tiempo de expiración de la cookie (por ejemplo, 30 días)
                $tiempo_expiracion = time() + (30 * 24 * 60 * 60);
                // Crea una cookie para recordar el nombre de usuario
                setcookie('nombre_usuario', $_POST['nombre_usuario'], $tiempo_expiracion);
                setcookie('contraseña_usuario', $_POST['password'], $tiempo_expiracion);
            }
            else {
                // Elimina las cookies estableciendo un tiempo de expiración pasado
                setcookie('nombre_usuario', '', time() - 3600);
                setcookie('contraseña_usuario', '', time() - 3600);
            }
            
            $mensaje_error = "";

            $_SESSION["token"] = $token;
            
            // Agregar timeout para evitar bloqueos
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => "token: ".$_SESSION["token"]." \r\n",
                    'timeout' => 15 // 15 segundos de timeout
                ]
            ]);
            
            $response = file_get_contents(GLOBAL_APISERVER.'/public/usuarios/login/?email='.$username.'&pass='.$password, false, $context);
            
            $usuario = json_decode($response);

            // Mejorar el manejo de errores para asegurar que siempre se muestre un mensaje
            if($response === false) {
                // Error de conexión
                $mensaje_error = "Error de conexión con el servidor. Verifica tu conexión a internet.";
            }
            else if($usuario === null) {
                // Error al decodificar JSON
                $mensaje_error = "Error en la respuesta del servidor. Intenta nuevamente.";
            }
            else if($usuario->response == "success") {
                // Login exitoso
                $_SESSION["logged_in"] = "true";
                $_SESSION["usuario"] = $usuario->data;
                $_SESSION["sesion"] = $usuario->data->HASH;
                $id_usuario = $usuario->data->ID_USUARIO;
                $id_instancia = $usuario->data->ID_INSTANCIA;
                $headers = [
                    "token: " . $_SESSION["token"],
                    "sesion: " . $usuario->data->HASH,
                    "Content-Type: application/json"
                ];
                $context = stream_context_create([
                    'http' => [
                        'method' => 'GET',
                        'header' => implode("\r\n", $headers),
                        'timeout' => 15
                    ]
                ]);
                $url_vista_usuario = GLOBAL_APISERVER . '/private/superadmin/usuario/vista-inicio/?id_usuario=' . $id_usuario;
                $response_vista_usuario = @file_get_contents($url_vista_usuario, false, $context);
                $vista_redireccion = $_REQUEST['view'];
                if($response_vista_usuario !== false)
                {
                    $vista_data = json_decode($response_vista_usuario, true);
                    if($vista_data && $vista_data['response'] === 'success' && !empty($vista_data['vista']))
                    {
                        $vista_id = $vista_data['vista']['ID'];
                        $url_validacion = GLOBAL_APISERVER . '/private/superadmin/usuario/tiene-acceso/?id_usuario=' . $id_usuario . '&id_vista=' . $vista_id;
                        $response_validacion = @file_get_contents($url_validacion, false, $context);
                        $acceso_data = json_decode($response_validacion, true);
                        if($acceso_data && $acceso_data['response'] === 'success' && $acceso_data['tiene_acceso'] === true)
                        {
                            $_SESSION["vista_inicio"] = $vista_data['vista'];
                            $vista_redireccion = $vista_data['vista']['RUTA'];
                        }else
                        {
                            $vista_data = null;
                        }
                    }
                    if((!isset($vista_data['vista']) || empty($vista_data['vista'])) && $id_instancia)
                    {
                        $url_vista_instancia = GLOBAL_APISERVER . '/private/superadmin/instancia/vista-inicio/?id_instancia=' . $id_instancia;
                        $response_vista_instancia = @file_get_contents($url_vista_instancia, false, $context);
                        if($response_vista_instancia !== false)
                        {
                            $vista_instancia_data = json_decode($response_vista_instancia, true);
                            if($vista_instancia_data && $vista_instancia_data['response'] === 'success' && !empty($vista_instancia_data['vista']))
                            {
                                $vista_id = $vista_instancia_data['vista']['ID'];
                                $url_validacion = GLOBAL_APISERVER . '/private/superadmin/usuario/tiene-acceso/?id_usuario=' . $id_usuario . '&id_vista=' . $vista_id;
                                $response_validacion = @file_get_contents($url_validacion, false, $context);
                                $acceso_data = json_decode($response_validacion, true);
                                if($acceso_data && $acceso_data['response'] === 'success' && $acceso_data['tiene_acceso'] === true)
                                {
                                    $_SESSION["vista_inicio"] = $vista_instancia_data['vista'];
                                    $vista_redireccion = $vista_instancia_data['vista']['RUTA'];
                                }else
                                {
                                    $vista_redireccion = $_REQUEST['view'];
                                }
                            }
                        }
                    }
                }
                header("location: ../?view=" . $vista_redireccion);
                unset($_SESSION["login_processing"]);
                unset($_SESSION["login_processing_time"]);
                exit();
            }

            else {
                // Login fallido - siempre mostrar mensaje
                $mensaje_error = isset($usuario->message) ? $usuario->message : "Credenciales incorrectas";
            }
        }
        // Limpiar el flag de procesamiento en caso de error
        unset($_SESSION["login_processing"]);
        unset($_SESSION["login_processing_time"]);
    }
}

if ($_REQUEST["logout"] == "true") {
  session_unset();
  session_destroy();
}

$opts = [
	"http" => [
		"method" => "GET",
		"header" => 
			"token: 7da9ce0ae714de9dc96b0a740aee1cef \r\n"
	]
];
$context = stream_context_create($opts);
$response = file_get_contents(GLOBAL_APISERVER.'/public/usuarios/login/dominios/', false, $context);
$dominios = json_decode($response, true)["data"];
$domain = $_SERVER['HTTP_HOST'];

for ($i=0; $i < count($dominios) ; $i++) { 
	$searchString = $dominios[$i]["DOMINIO"];
	if (strpos($domain, $searchString) !== false) {
		$logo_img = $dominios[$i]["LOGO_IMG"];
		$primary_color = $dominios[$i]["PRIMARY_COLOR"];
		$filter_line1 = $dominios[$i]["FILTER_LINE_1"];
		$filter_line2 = $dominios[$i]["FILTER_LINE_2"];
		$filter_line3 = $dominios[$i]["FILTER_LINE_3"];
	} 
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Login - Clever Cloud</title>
    <meta name="description" content="Inicia sesión en tu cuenta" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="shortcut icon" href="../assets/media/clever/clever-logo.png" type="image/x-icon"/>
    <script src="../common/apiserver.js?version=<?php echo VERSION ?>" type="text/javascript"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #ffffff;
            overflow-x: hidden;
        }

        .login-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sección izquierda - Formulario */
        .login-form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            z-index: 10;
        }

        .login-form-container {
            width: 100%;
            max-width: 400px;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .logo img {
            height: 80px;
            width: auto;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: bold;
            color: #0047BB;
            margin-left: 10px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-title {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #0047BB 0%, #FF9E1B 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 2rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #ffffff;
        }

        .form-control:focus {
            outline: none;
            border-color: #0047BB;
            box-shadow: 0 0 0 3px rgba(0, 71, 187, 0.1);
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            font-size: 1.1rem;
        }

        .password-toggle:hover {
            color: #374151;
        }

        .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            background: #ffffff;
            cursor: pointer;
        }

        .form-select:focus {
            outline: none;
            border-color: #0047BB;
            box-shadow: 0 0 0 3px rgba(0, 71, 187, 0.1);
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .checkbox-container input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 0.75rem;
            accent-color: #0047BB;
            margin: 0;
            transform: translateY(-1px);
        }

        .checkbox-container label {
            font-size: 0.9rem;
            color: #374151;
            cursor: pointer;
        }

        .forgot-password {
            color: #0047BB;
            text-decoration: none;
            font-size: 0.9rem;
            margin-left: auto;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 0.875rem 1.5rem;
            background: linear-gradient(135deg, #0047BB 0%, #FF9E1B 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 71, 187, 0.3);
        }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .alert-danger {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .version-info {
            text-align: center;
            color: #6b7280;
            font-size: 0.8rem;
            margin-top: 2rem;
        }

        /* Sección derecha - Visual */
        .visual-section {
            flex: 1;
            background: linear-gradient(135deg, #0047BB 0%, #FF9E1B 100%);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .visual-content {
            text-align: center;
            color: white;
            z-index: 5;
            position: relative;
        }

        .visual-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .visual-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        /* Elementos geométricos abstractos */
        .geometric-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .shape-1 {
            width: 200px;
            height: 200px;
            background: linear-gradient(45deg, #FF9E1B, #FFB84D);
            top: 10%;
            right: 10%;
            animation-delay: 0s;
        }

        .shape-2 {
            width: 150px;
            height: 150px;
            background: linear-gradient(45deg, #0047BB, #0066FF);
            bottom: 20%;
            left: 15%;
            animation-delay: 2s;
        }

        .shape-3 {
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #FF9E1B, #FFB84D);
            top: 60%;
            right: 20%;
            animation-delay: 4s;
        }

        .shape-4 {
            width: 120px;
            height: 120px;
            background: linear-gradient(45deg, #0047BB, #0066FF);
            top: 20%;
            left: 10%;
            animation-delay: 1s;
        }

        .shape-5 {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #FF9E1B, #FFB84D);
            bottom: 10%;
            right: 30%;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            
            .visual-section {
                display: none;
            }
            
            .login-form-section {
                padding: 1rem;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
            
            .visual-title {
                font-size: 2rem;
            }
            
            .logo {
                flex-direction: column;
                text-align: center;
            }
            
            .logo img {
                height: 70px;
                margin-bottom: 0.5rem;
            }
            
            .logo-text {
                font-size: 1.4rem;
                margin-left: 0;
            }
            
            .checkbox-container {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }
            
            .checkbox-container > div {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }
            
            .checkbox-container input[type="checkbox"] {
                margin: 0;
                transform: translateY(-1px);
            }
            
            .forgot-password {
                margin-left: 0;
                margin-top: 0.5rem;
            }
        }

        /* Efectos adicionales */
        .form-control::placeholder {
            color: #9ca3af;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Animación de entrada */
        .login-form-container {
            animation: slideInLeft 0.8s ease-out;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Efectos hover mejorados */
        .form-control:hover {
            border-color: #d1d5db;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Efecto de carga en el botón */
        .btn-login.loading {
            position: relative;
            color: transparent;
        }

        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin-left: -10px;
            margin-top: -10px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Mejoras en el logo */
        .logo {
            position: relative;
            display: inline-block;
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(135deg, #0047BB 0%, #FF9E1B 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .logo:hover::after {
            transform: scaleX(1);
        }

        /* Efecto de partículas en el fondo */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: particleFloat 8s infinite linear;
        }

        @keyframes particleFloat {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Sección del formulario -->
        <div class="login-form-section">
            <div class="login-form-container">
                <div class="logo-section">
                    <div class="logo">
                        <img src="images/clever-cloud-colores.webp" alt="Clever Cloud">
                    </div>
                </div>
                
                <h4 class="login-title">Inicia sesión</h4>
                
                <form method="post" novalidate>
                    <input type="hidden" name="view" value="<?php echo $_REQUEST['view']; ?>">
                    
                    <div class="form-group">
                        <label class="form-label">Correo electrónico</label>
                        <?php if (isset($_COOKIE['nombre_usuario'])): ?>
                            <input type="email" class="form-control" name="nombre_usuario" value="<?php echo $_COOKIE['nombre_usuario']; ?>" required>
                        <?php else: ?>
                            <input type="email" class="form-control" name="nombre_usuario" placeholder="tu@email.com" required>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Contraseña</label>
                        <div class="password-container">
                            <?php if (isset($_COOKIE['contraseña_usuario'])): ?>
                                <input type="password" class="form-control" name="password" value="<?php echo $_COOKIE['contraseña_usuario']; ?>" required>
                            <?php else: ?>
                                <input type="password" class="form-control" name="password" placeholder="••••••••" required>
                            <?php endif; ?>
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye-slash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tu negocio</label>
                        <select class="form-select" name="instancia" required>
                            <option value="" selected disabled>Selecciona tu negocio</option>
                        </select>
                    </div>
                    
                    <div class="checkbox-container">
                        <div>
                            <input type="checkbox" id="recordar" name="recordar_usuario">
                            <label for="recordar">Mantener sesión iniciada</label>
                        </div>
                        <a href="./password-olvidado.php" class="forgot-password">¿Olvidaste tu contraseña?</a>
                    </div>
                    
                    <?php if($mensaje_error != ""): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            <?php echo $mensaje_error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <button type="submit" name="login" value="login" class="btn-login">
                        Continuar
                    </button>
                </form>
                
                <div class="version-info">
                    Versión <?php echo VERSION; ?>
                </div>
            </div>
        </div>
        
        <!-- Sección visual -->
        <div class="visual-section">
            <div class="particles" id="particles"></div>
            <div class="geometric-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
                <div class="shape shape-4"></div>
                <div class="shape shape-5"></div>
            </div>
            
            <div class="visual-content">
                <h2 class="visual-title">Transformamos ideas en soluciones digitales innovadoras que impulsan el crecimiento de negocios.</h2>
                <p class="visual-subtitle">Accede a la plataforma Clever Cloud y descubre herramientas poderosas que te ayudarán a crecer y optimizar tu empresa</p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.querySelector('input[name="password"]');
            const toggleBtn = document.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.classList.remove('fa-eye-slash');
                toggleBtn.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                toggleBtn.classList.remove('fa-eye');
                toggleBtn.classList.add('fa-eye-slash');
            }
        }

        // Efecto de partículas
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 20;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 8 + 's';
                particle.style.animationDuration = (Math.random() * 3 + 5) + 's';
                particlesContainer.appendChild(particle);
            }
        }

        // Efecto de carga en el botón de login
        document.querySelector('form').addEventListener('submit', function(e) {
            const loginBtn = document.querySelector('.btn-login');
            loginBtn.classList.add('loading');
            loginBtn.textContent = 'Iniciando sesión...';
        });

        // Marcar checkbox si hay cookies
        <?php if (isset($_COOKIE['nombre_usuario'])): ?>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('recordar').checked = true;
        });
        <?php endif; ?>

        // Inicializar efectos cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
        });
    </script>
    
    <script src="./login.js?version=<?php echo VERSION ?>"></script>
</body>
</html>