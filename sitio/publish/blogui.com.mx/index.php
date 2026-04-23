<?php
    require "../../../version.php";
    require '../../functions/apicalls.php';
    require "../../functions/apiserver.php";
    require_once "includes/config.php";
    require_once BLOGUI_INCLUDES . "/session-manager.php";
    
    // Inicializar sesión usando el gestor
    BloguiSessionManager::initSession();
    
    $token = '05c782086d86a6ea8e58705ef20db3d1581';
    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];

    $blogui_view =array('reset');
    $blogui_view3=array('user');
    $ref_rel = "./";
    if (isset($_REQUEST["view"]) && in_array($_REQUEST["view"], $blogui_view)) {
        $ref_rel = "../";
    }
    
    if (isset($_REQUEST["view"]) && in_array($_REQUEST["view"], $blogui_view3)) {
        $ref_rel = "./../";
    }
    $protected_views=['crear-articulo','mis-articulos','chat','confi-perfil','comunidad', 'guardados', 'configuracion', 'bloqueados'];

    // verifica si es una vista que no necesita header
    $isAuthView = true;
    $view = isset($_REQUEST["view"]) ? $_REQUEST["view"] : ""; // Si no existe, será cadena vacía
    
    // La redirección se hará después de generar HTML para evitar flash

    // VALIDACIÓN DE EMERGENCIA: Detectar y corregir sesiones inconsistentes
    // IMPORTANTE: Excluir durante procesos de OAuth para evitar interrumpir la autenticación
    $isOAuthProcess = (isset($_REQUEST["view"]) && 
                      ($_REQUEST["view"] === "login" || 
                       $_REQUEST["view"] === "registro")) ||
                      isset($_GET['code']) ||           
                      isset($_GET['state']) ||          
                      isset($_POST['code']) ||
                      // Detectar si la URL contiene parámetros de OAuth
                      (isset($_SERVER['QUERY_STRING']) && 
                       (strpos($_SERVER['QUERY_STRING'], 'code=') !== false ||
                        strpos($_SERVER['QUERY_STRING'], 'state=') !== false));

    // También detectar si estamos en el proceso de establecer sesión via AJAX
    $isSessionSetup = false;
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        // Es una petición AJAX, puede ser el setPHPSession
        $isSessionSetup = true;
    }

    // Solo ejecutar validación de emergencia si NO estamos en proceso OAuth o setup de sesión
    if (isset($_SESSION['login_blogui']) && 
        $_SESSION['login_blogui'] === true && 
        !$isOAuthProcess && 
        !$isSessionSetup) {
        
        // Si existe login_blogui pero no hay datos de usuario válidos, forzar logout
        if (!isset($_SESSION['usuario']) || 
            !is_array($_SESSION['usuario']) || 
            empty($_SESSION['usuario']['ID']) || 
            empty($_SESSION['usuario']['EMAIL'])) {
            
            error_log("BlogUI EMERGENCY: Sesión inconsistente detectada - forzando logout (no OAuth)");
            
            // Limpiar sesión completamente
            session_unset();
            session_destroy();
            
            // Redirigir al login con parámetro de emergencia
            header("Location: ./login?logout=true");
            exit();
        }
    }



    // Verificar autenticación para vistas protegidas ANTES de generar HTML
    if (isset($_REQUEST["view"]) && in_array($_REQUEST["view"], $protected_views)) {
        // Ser más tolerante durante OAuth
        $allowPartialAuth = isset($_GET['code']) || isset($_GET['state']);
        if (!BloguiSessionManager::isAuthenticated($allowPartialAuth)){
            header("Location: " . $ref_rel."inicio");
            exit();
        }
    }
    
    ?>
<!DOCTYPE html>
<html lang="es">
    <head>
   
        <?php
            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            $id = $_GET['id'] ?? null;
            $share = $_GET['share'] ?? null;
            $view = $_GET['view'] ?? null;
            $articulo = null;
            $challenge = null;

            // Verificar si es un challenge compartido
            if ($share && $view === 'challenges') {
                $api_url = $global_apiserver . "/public/blogui/challenge_detalle/?id=$share";
                $token = "05c782086d86a6ea8e58705ef20db3d1581";
                
                $ch = curl_init($api_url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER => ["token: $token"]
                ]);
                
                $response = curl_exec($ch);
                curl_close($ch);
                
                $data = json_decode($response, true);
                $challenge = $data['data'] ?? null;
            }
            // Verificar si es un artículo
            else if ($id) {
                $api_url = $global_apiserver . "/public/blogui/articulo/?id=$id";
                $token = "05c782086d86a6ea8e58705ef20db3d1581";
                
                $ch = curl_init($api_url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER => ["token: $token"]
                ]);
                
                $response = curl_exec($ch);
                curl_close($ch);
                
                $data = json_decode($response, true);
                $articulo = $data['data'] ?? null;
            }

            // Definir URLs base
            $baseUrl = rtrim($global_sitio_server, '/');
            
            // Solo agregar /publish/blogui.com.mx/ si NO es producción (blogui.com)
            if (strpos($baseUrl, 'blogui.com') === false || strpos($baseUrl, 'blogui.com.mx') !== false) {
                // Es dev o testing, agregar la ruta completa
                if (substr($baseUrl, -13) !== 'blogui.com.mx') {
                    $baseUrl .= '/publish/blogui.com.mx';
                }
            }
            // Si es blogui.com (producción), no agregar nada
            
            $baseUrl = rtrim($baseUrl, '/') . '/';
            
            $repoServer = rtrim($global_public_repo, '/') . '/';
            
            // Definir imágenes por defecto con URL completa
            $imagenGeneral = $baseUrl . "assets/images/Facebook_compartir.png";
            $imagenTelegram = $baseUrl . "assets/images/Telegram_Share.png";

            // Detectar si es Telegram
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? "";
            $isTelegram = strpos(strtolower($userAgent), "telegrambot") !== false;

            // Generar metadatos según el tipo de contenido
            if ($challenge) {
                // Es un challenge compartido
                $titulo = "Blogui Challenge - " . $challenge['TITULO'];
                $descripcion = "¡Inscríbete al challenge y participa escribiendo un artículo relacionado! " . substr(strip_tags($challenge['DESCRIPCION'] ?? ""), 0, 120);
                
                // Usar imagen del challenge si existe, si no la imagen por defecto
                if (isset($challenge['IMAGEN']) && !empty(trim($challenge['IMAGEN']))) {
                    $imagen = $repoServer . $challenge['IMAGEN'];
                } else {
                    $imagen = $isTelegram ? $imagenTelegram : $imagenGeneral;
                }
                
                $url = $baseUrl . "challenges?share=" . htmlspecialchars($share);
            } else if ($articulo) {
                // Es un artículo
                $titulo = $articulo['TITULO'];
                $descripcion = $articulo['DESCRIPCION'] ?? substr(strip_tags($articulo['CONTENIDO'] ?? ""), 0, 150) . "...";
                $imagen = $isTelegram ? $imagenTelegram : $imagenGeneral;
                $url = $baseUrl . "articulo?id=" . htmlspecialchars($id);
            } else if ($id || $share) {
                // ID o share proporcionado pero no se encontró
                $titulo = "Blogui - Contenido no encontrado";
                $descripcion = "El contenido que buscas no existe o fue eliminado.";
                $imagen = $isTelegram ? $imagenTelegram : $imagenGeneral;
                $url = $baseUrl . "inicio";
            } else {
                // Página principal
                $titulo = "Bienvenido a Blogui";
                $descripcion = "Explora nuestros artículos sobre tecnología, marketing y más.";
                $imagen = $isTelegram ? $imagenTelegram : $imagenGeneral;
                $url = $baseUrl . "inicio";
            }
        ?>
        
        <!-- Funciones globales para manejo de sesión - DEBE IR AL PRINCIPIO -->
        <script>
        // Función global para esperar variables de sesión
        window.waitForBloguiSession = function(callback, maxAttempts = 20) {
            let attempts = 0;
            
            function check() {
                attempts++;
                
                if (window.BLOGUI_USER_ID !== undefined && 
                    window.BLOGUI_USER !== undefined && 
                    window.BLOGUI_USER_EMAIL !== undefined &&
                    window.BLOGUI_USER_ID !== null) {
                    
                    callback();
                } else if (attempts >= maxAttempts) {
                    console.error('❌ Timeout esperando variables de sesión');
                    callback(); // Ejecutar callback incluso si falla
                } else {
                    setTimeout(check, 50);
                }
            }
            
            check();
        };
        
        // Función para verificar si las variables están listas inmediatamente
        window.isBloguiSessionReady = function() {
            return window.BLOGUI_USER_ID !== undefined && 
                   window.BLOGUI_USER !== undefined && 
                   window.BLOGUI_USER_EMAIL !== undefined &&
                   window.BLOGUI_USER_ID !== null &&
                   window.BLOGUI_SESSION_READY === true;
        };
        
        // Función de emergencia para detectar sesiones inconsistentes
        window.checkEmergencyLogout = function() {
            // Solo ejecutar si realmente hay una sesión activa
            if (window.BLOGUI_IS_LOGGED_IN !== true) {
                return false; // No hay sesión, no hacer nada
            }
            
            // Si las variables globales están undefined o null después de cargar
            if (typeof window.BLOGUI_USER_ID === 'undefined' || 
                window.BLOGUI_USER_ID === null || 
                typeof window.BLOGUI_USER === 'undefined' || 
                window.BLOGUI_USER === null) {
                
                console.warn('🚨 EMERGENCIA: Variables de sesión nulas - ejecutando logout de emergencia');
                
                // Limpiar todo
                if (typeof localStorage !== 'undefined') {
                    localStorage.removeItem('usuario');
                }
                
                const fechaLogout = new Date();
                fechaLogout.setFullYear(fechaLogout.getFullYear() - 1);
                document.cookie = 'usuario=; path=/; expires=' + fechaLogout.toUTCString() + '; SameSite=Lax';
                
                // Redirigir inmediatamente
                window.location.href = './login?logout=true';
                return true; // Indica que se ejecutó logout de emergencia
            }
            return false; // No se necesitó logout de emergencia
        };
        
        <?php echo 'var global_token = "'.$token.'";'; ?>
        </script>
        
        <head>
            <meta property="og:type" content="article">
            <meta property="og:title" content="<?= htmlspecialchars($titulo) ?>">
            <meta property="og:description" content="<?= htmlspecialchars($descripcion) ?>">
            <meta property="og:image" content="<?= htmlspecialchars($imagen) ?>">
            <meta property="og:image:secure_url" content="<?= htmlspecialchars($imagen) ?>">
            <meta property="og:image:type" content="image/jpeg">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
            <meta property="og:url" content="<?= $url ?>">
        </head>

        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
        <meta name="mobile-web-app-capable" content="yes">
        
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="<?=$ref_rel;?>assets/images/favicon.svg">
        <link rel="icon" type="image/png" sizes="32x32" href="<?=$ref_rel;?>assets/images/favicon.svg">
        <link rel="icon" type="image/png" sizes="16x16" href="<?=$ref_rel;?>assets/images/favicon.svg">
        <link rel="apple-touch-icon" href="<?=$ref_rel;?>assets/images/favicon.svg">
        
        <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
   
        
        <!-- Custom CSS -->
        <link href="<?=$ref_rel;?>assets/css/style.css?version=<?php echo VERSION ?>" rel="stylesheet" type="text/css">
        <link href="<?=$ref_rel;?>assets/css/blogui.css?version=<?php echo VERSION ?>" rel="stylesheet" type="text/css">
        <link href="<?=$ref_rel;?>assets/css/csanim.css" rel="stylesheet" type="text/css">
        <link href="./assets/css/cropper.css" rel="stylesheet" />
        <!-- scripts -->
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/google.cliend.js"></script>
        <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/balloon-block/ckeditor.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/compressorjs/1.1.1/compressor.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/session-utils.js"></script>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        
        
        <title>Blogui.</title>
        <?php 
            $domain_to_track = 'blogui.com'; 
            $owa_site_id = ''; 
            $matomo_site_id = '15'; 
            include "../../functions/clever-analytics-tags.php"; 
        ?>
    </head>
    <body>

        <?php 
        require_once "icons.php";
        
        // IMPORTANTE: Primero verificar autenticación ANTES de cualquier lógica de vistas
        // Ser más tolerante durante OAuth
        $allowPartialAuth = isset($_GET['code']) || isset($_GET['state']);
        $isAuthenticated = BloguiSessionManager::isAuthenticated($allowPartialAuth);
        
        // Generar scripts para sincronizar datos de sesión con localStorage y cookies
        if($isAuthenticated) {
            echo "<script>window.BLOGUI_IS_LOGGED_IN = true;</script>";
            echo BloguiSessionManager::generateSyncScript();
            // Generar un ID único para este login (limpieza al logout)
            echo "<script>";
            echo "(function() {\n";
            echo "    // Si no existe LOGIN_ID o venimos de un logout, crear uno nuevo\n";
            echo "    const urlParams = new URLSearchParams(window.location.search);\n";
            echo "    const isLogout = urlParams.get('logout') === 'true';\n";
            echo "    \n";
            echo "    if (isLogout || !localStorage.getItem('BLOGUI_CURRENT_LOGIN_ID')) {\n";
            echo "        // Limpiar el LOGIN_ID anterior\n";
            echo "        localStorage.removeItem('BLOGUI_CURRENT_LOGIN_ID');\n";
            echo "        // Generar nuevo LOGIN_ID\n";
            echo "        const newLoginId = Date.now() + '_' + Math.random().toString(36).substr(2, 9);\n";
            echo "        localStorage.setItem('BLOGUI_CURRENT_LOGIN_ID', newLoginId);\n";
            echo "    } else {\n";
            echo "    }\n";
            echo "})();\n";
            echo "</script>";
        } else {
            echo "<script>window.BLOGUI_IS_LOGGED_IN = false;</script>";
        }
        
        // verifica si es una vista que no necesita header
        $view = isset($_REQUEST["view"]) ? $_REQUEST["view"] : "";
        $vistas_sin_header = ["login", "registro", "reset", "categorias-interes"];

        // Mostrar header siempre excepto para vistas de autenticación
        if (!in_array($view, $vistas_sin_header)) {
            require_once "header.php";
            $isAuthView = false;
        } else {
            $isAuthView = true;
        }
        
        // IMPORTANTE: Generar variables ANTES de cargar need_categories.js
        if($isAuthenticated) {
            echo "<script>
            // Generar variables ANTES de cargar cualquier módulo
            (function() {
                // Generar variables desde la sesión PHP inmediatamente
                " . BloguiSessionManager::generateUserVarsContent() . "
                
                // Marcar que las variables están listas
                window.BLOGUI_SESSION_READY = true;
                console.log('✅ Variables de sesión generadas ANTES de cargar módulos');
                
                // Disparar evento para notificar que la sesión está lista
                window.dispatchEvent(new CustomEvent('bloguiSessionReady', {
                    detail: { 
                        usuario: window.BLOGUI_USER,
                        userId: window.BLOGUI_USER_ID,
                        userEmail: window.BLOGUI_USER_EMAIL
                    }
                }));
            })();
            </script>";
        }
        
        ?>
        <script src="<?php echo $ref_rel;?>assets/js/need_categories.js"></script>
        <?php
        
        // Redirección JS para vista vacía (evita flash)
        if ($view == "") {
            echo '<script>window.location.href = "./inicio";</script>';
        } else if (file_exists("modules/".$_REQUEST["view"].".php")) {
            include_once "modules/".$_REQUEST["view"].".php";
        } else {
            echo '<!-- Vista no encontrada -->';
        }
        
        if (file_exists("modules/".$_REQUEST["view"].".js"))
            echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js?version='.VERSION.'"></script>';
        
        // Cargar módulo de notificaciones del menú lateral si el usuario está logueado
        if (BloguiSessionManager::isAuthenticated($allowPartialAuth)) {
            if (file_exists("modules/menu-lateral.js"))
                echo '<script type="text/javascript" src="'.$ref_rel.'modules/menu-lateral.js?version='.VERSION.'"></script>';
        }
        

        
        // verifica si es una vista que no es de authenticación para requerir el footer
        if (!$isAuthView && !in_array($_REQUEST["view"], array('crear-articulo')) && (isset($_REQUEST["edit"]) && $_REQUEST["edit"] == 'false')) {
        }
        
        ?>

        <!-- jQuery -->
        <script src="<?php echo $ref_rel;?>assets/jquery/jquery.min.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo $ref_rel;?>assets/bootstrap/js/bootstrap.min.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/tagify.js"></script>
        
        <!-- Plugin JavaScript -->
        <!-- <script src="<?php echo $ref_rel;?>assets/js/jquery.counterup.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.waypoints.js"></script> -->

        <!-- Validación de integridad de sesión (no bloqueante) -->
        <script>
        setTimeout(() => {
            // Detectar si estamos en proceso de OAuth o login
            const isOAuthProcess = window.location.search.includes('code=') || 
                                  window.location.search.includes('state=') ||
                                  window.location.pathname.includes('login') ||
                                  window.location.pathname.includes('registro');
            
            if (isOAuthProcess) {
                console.log('🔄 Proceso OAuth/Login detectado, saltando validación de emergencia');
                return;
            }
            
            if (window.checkEmergencyLogout && window.checkEmergencyLogout()) {
                return; // Si se ejecutó logout de emergencia, salir
            }
            
            // Validación de integridad de sesión: ID vs EMAIL
            if (
                typeof window.BLOGUI_USER_EMAIL !== 'undefined' &&
                window.BLOGUI_USER_EMAIL &&
                typeof window.BLOGUI_USER_ID !== 'undefined' &&
                window.BLOGUI_USER_ID
            ) {
                // Usar setTimeout para no bloquear la carga inicial
                setTimeout(async () => {
                    try {
                        console.log('🔍 Validando integridad de sesión...');
                        let email = window.BLOGUI_USER_EMAIL;
                        let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${email}`);
                        if (response.data && response.data.data && response.data.data.ID) {
                            let idFromApi = response.data.data.ID;
                            if (String(idFromApi) !== String(window.BLOGUI_USER_ID)) {
                                console.warn('🚨 DESINCRONIZACIÓN: IDs no coinciden');
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Sesión desincronizada',
                                    html: 'Detectamos un problema con tu sesión.<br>Tu sesión se cerrará para evitar errores o ver datos incorrectos.',
                                    showConfirmButton: true,
                                    confirmButtonText: 'Cerrar sesión',
                                    timer: 5000,
                                    timerProgressBar: true,
                                    allowOutsideClick: false
                                }).then(() => {
                                    if (typeof BloguiSessionUtils !== 'undefined' && BloguiSessionUtils.logout) {
                                        BloguiSessionUtils.logout();
                                    } else {
                                        window.location.href = './login?logout=true';
                                    }
                                });
                            } else {
                                console.log('✅ Integridad de sesión validada correctamente');
                            }
                        }
                    } catch (e) {
                        console.error('⚠️ Error validando integridad de sesión:', e);
                    }
                }, 3000); // Aumentado a 3 segundos para dar más tiempo al OAuth
            }
        }, 500); // Aumentado delay inicial también
        </script>

    </body>
</html>