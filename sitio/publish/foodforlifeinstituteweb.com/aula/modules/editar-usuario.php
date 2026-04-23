<?php
require "../../../functions/apiserver.php";

session_start();
$token = "8878cbce19174eec416685e1fbb147cb";
$permalink = "";
if (isset($_REQUEST["compra-curso"]) && $_REQUEST["compra-curso"] != "") {
    $permalink = "?compra-curso=" . $_REQUEST["compra-curso"];
} else if (isset($_REQUEST["compra-taller"]) && $_REQUEST["compra-taller"] != "") {
    $permalink = "?compra-taller=" . $_REQUEST["compra-taller"];
}

$_SESSION["token"] = $token;

$opts = [
    "http" => [
        "method" => "GET",
        "header" =>
            "token: " . $_SESSION["token"] . " \r\n"
    ]
];

$es_registro = $_REQUEST["op"] == "registro";

if ($es_registro) {
    if ($_SESSION["logged_in"] == "true") {
        echo '<script> window.location = "./bienvenida-inicio&email=' . $email . '";</script>';
        die();
    }
    echo "<script>var es_registro = true;</script>";
    $nombre = isset($_REQUEST["nombre"]) ? $_REQUEST["nombre"] : "";
    $apellido = isset($_REQUEST["apellido"]) ? $_REQUEST["apellido"] : "";
    $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : "";
    $fecha_nac = isset($_REQUEST["fecha_nac"]) ? $_REQUEST["fecha_nac"] : "";
    $correo = isset($_REQUEST["email"]) ? $_REQUEST["email"] : "";
} else {
    if ($_SESSION["logged_in"] != "true") {
        echo '<script> window.location = "../inicio";</script>';
        die();
    }
    echo "<script>var es_registro = false;</script>";

    // recupera datos del usuario
    $opts["http"]["method"] = "GET";
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver . '/public/webinars/usuario_by_email_data/?usuario=' . $email, false, $context);

    $datos_usu = json_decode($response, false);
    $usuario_id = $datos_usu->ID;

    $nombre = isset($_REQUEST["nombre"]) ? $_REQUEST["nombre"] : $datos_usu->NOMBRE;
    $apellido = isset($_REQUEST["apellido"]) ? $_REQUEST["apellido"] : $datos_usu->APELLIDO;
    $telefono = isset($_REQUEST["telefono"]) ? $_REQUEST["telefono"] : $datos_usu->TELEFONO;
    $fecha_nac = isset($_REQUEST["fecha_nac"]) ? $_REQUEST["fecha_nac"] : $datos_usu->FECHA_NACIMIENTO;
}

$mensaje_error = "";
$redirect_despues_registro = "";

//--------------------------
//Si se trata de un registro
//--------------------------
if (isset($_REQUEST["registro"])) {
    $password = isset($_REQUEST["pass"]) ? $_REQUEST["pass"] : null;
    $registro_completo = false;

    if (trim($nombre) != "" && trim($correo) != "" && trim($telefono) != "" && trim($apellido) != "") {
        $make_ctx = function($method, $token, $json_body = null) {
            $headers = "token: " . $token . " \r\n";
            if ($method === "POST") {
                $headers .= "Content-Type: application/json\r\n";
            }

            $opts = [
                "http" => [
                    "method" => $method,
                    "header" => $headers
                ]
            ];

            if (!is_null($json_body)) {
                $opts["http"]["content"] = $json_body;
            }

            return stream_context_create($opts);
        };
        $ctx_validar = $make_ctx("GET", $token);
        $resp_raw = file_get_contents(
            $global_apiserver . '/public/webinars/usuario_validar/?email=' . urlencode($correo),
            false,
            $ctx_validar
        );

        $resp_email = json_decode($resp_raw, false);

        if ($resp_email && isset($resp_email->validacion) && $resp_email->validacion == false) {
            $post_data = array(
                "NOMBRE" => $nombre,
                "EMAIL" => $correo,
                "TELEFONO" => $telefono,
                "APELLIDOS" => $apellido,
                "FECHA_NACIMIENTO" => $fecha_nac,
                "PASSWORD" => (!is_null($password) && trim($password) !== "") ? $password : null
            );

            $ctx_cliente = $make_ctx("POST", $token, json_encode($post_data));
            $resp_cliente_raw = file_get_contents(
                $global_apiserver . '/public/webinars/cliente/',
                false,
                $ctx_cliente
            );

            $resp_webinar_usuario = json_decode($resp_cliente_raw, false);

            if ($resp_webinar_usuario && isset($resp_webinar_usuario->response) && $resp_webinar_usuario->response == "success") {
                $registro_completo = true;

                if (session_status() === PHP_SESSION_ACTIVE) {
                    session_regenerate_id(true);
                }

                $_SESSION["token"] = $token;

                if (!is_null($password) && trim($password) !== "") {

                    $ctx_login = $make_ctx("GET", $_SESSION["token"]);
                    $resp_login_raw = file_get_contents(
                        $global_apiserver . '/public/usuarios/login/usuarios/publicos/?email=' . urlencode($correo) . '&pass=' . urlencode($password),
                        false,
                        $ctx_login
                    );

                    $usuario_login = json_decode($resp_login_raw);

                    if ($usuario_login && isset($usuario_login->response) && $usuario_login->response === "success")
                    {
                        $_SESSION["logged_in"] = "true";
                        $_SESSION["usuario"] = $usuario_login->data;
                        $_SESSION["sesion"] = $usuario_login->data->HASH ?? null;
                        $_SESSION["id_usuario"] = $usuario_login->data->ID_USUARIO ?? null;
                        $email = $usuario_login->data->EMAIL ?? $correo;
                    }
                    else
                    {
                        $_SESSION["logged_in"] = "true";
                        $email = $correo;
                    }
                }
                else
                {
                    $_SESSION["logged_in"] = "true";
                    $email = $correo;
                }

                $post_redirect_url = "../inicio";
                if (isset($_REQUEST['redirect']) && $_REQUEST['redirect'] !== '') {
                    $destino = $_REQUEST['redirect'];
                    if (in_array($destino, ['compra-taller', 'compra-curso'])) {
                        $post_redirect_url = '../' . $destino;
                        if (isset($_REQUEST['permalink']) && $_REQUEST['permalink'] !== '') {
                            $post_redirect_url .= '?permalink=' . $_REQUEST['permalink'];
                        }
                    } else {
                        $post_redirect_url = "../inicio";
                    }
                } else if (isset($_REQUEST['compra-taller'])) {
                    $post_redirect_url = "../compra-taller/" . $_REQUEST['compra-taller'];
                } else if (isset($_REQUEST['compra-curso'])) {
                    $post_redirect_url = "../compra-curso/" . $_REQUEST['compra-curso'];
                } else if (isset($_REQUEST['congreso'])) {
                    $post_redirect_url = "./congreso";
                }

                $redirect_despues_registro = $post_redirect_url;
            } else {
                $mensaje_error = ($resp_webinar_usuario && isset($resp_webinar_usuario->message))
                    ? ($resp_webinar_usuario->message . " (error 0)")
                    : "No se pudo completar el registro. (error 0)";
            }

        } else {
            $mensaje_error = "Este email ya tiene una cuenta activa. Por favor, inicia sesión.";
        }

    } else {
        $mensaje_error = "Por favor, llena todos los campos";
    }
}
//-------------------------
//Si se trata de la edición
//-------------------------
else if (isset($_REQUEST["editar-usuario"])) {
    $edicion_completa = false;
    
    if (trim($nombre) != "" && trim($apellido) != "" && trim($telefono) != "" && trim($fecha_nac) != "") {
        $put_data = array(
            "ID" => $usuario_id,
            "NOMBRE" => $nombre,
            "EMAIL" => $correo,
            "APELLIDO" => $apellido,
            "TELEFONO" => $telefono,
            "FECHA_NACIMIENTO" => $fecha_nac,
            "ACTUALIZADO" => 1
        );

        $opts["http"]["method"] = "PUT";
        $opts["http"]["content"] = json_encode($put_data);
        $context = stream_context_create($opts);
        $response = file_get_contents($global_apiserver . '/public/webinars/modificar/', false, $context);

        $resp_modificacion = json_decode($response, false);

        if ($resp_modificacion->response == "success") {
            $edicion_completa = true;
            
            // Actualizar la sesión con los nuevos datos del usuario
            $_SESSION["usuario"]->NOMBRE = $nombre;
            $_SESSION["usuario"]->APELLIDOS = $apellido;
            $_SESSION["usuario"]->TELEFONO = $telefono;
            $_SESSION["usuario"]->FECHA_NACIMIENTO = $fecha_nac;
            
        } else {
            $mensaje_error = $resp_modificacion->message;
        }
    } else {
        $mensaje_error = "Por favor, llena todos los campos";
    }
}
?>

<script src="../../functions/sweetalert2.all.js"></script>

<div class="editar-usuario-container">
    <div class="editar-usuario-floating-shapes">
        <div class="editar-usuario-shape"></div>
        <div class="editar-usuario-shape"></div>
        <div class="editar-usuario-shape"></div>
        </div>
    <div class="editar-usuario-card">
        <div class="editar-usuario-header">
            <div class="editar-usuario-logo">
                    <i class="<?= $es_registro ? 'fas fa-user-plus' : 'fas fa-user-edit' ?>"></i>
            </div>
            <h1 class="editar-usuario-title"><?= $es_registro ? '¡Únete a Food for Life!' : '¡Editar perfil!' ?></h1>
            <p class="editar-usuario-subtitle"><?= $es_registro ? 'Crea tu cuenta y comienza tu viaje' : 'Actualiza tu información personal' ?></p>
        </div>
            <div style="padding: 0 40px 40px 40px;">
                <form id="contactForm" method="POST" <?php if ($es_registro) echo 'action="./registro' . $permalink . '"'; ?>>
                    
                <!-- Nombre y apellido -->
                <div class="editar-usuario-row">
                    <div class="editar-usuario-form-group editar-usuario-half">
                        <input type="text" id="nombre" name="nombre" class="editar-usuario-form-control" value="<?= $nombre ?>" placeholder="Nombre" required>
                            </div>
                    <div class="editar-usuario-form-group editar-usuario-half">
                        <input type="text" id="apellido" name="apellido" class="editar-usuario-form-control" value="<?= $apellido ?>" placeholder="Apellido" required>
                        </div>
                    </div>

                <!-- Nota -->
                <div class="editar-usuario-note">
                    <i class="fas fa-info-circle"></i> Este nombre aparecerá en tus diplomas
                    </div>

                <!-- Correo electrónico (solo en registro) -->
                    <?php if ($es_registro): ?>
                <div class="editar-usuario-form-group">
                    <input type="email" id="email" name="email" class="editar-usuario-form-control" value="<?= $correo ?>" placeholder="Tu correo electrónico" required>
                    </div>
                    <?php endif; ?>

                <!-- Teléfono y fecha de nacimiento -->
                <div class="editar-usuario-row">
                    <div class="editar-usuario-form-group editar-usuario-half">
                        <input type="tel" id="telefono" name="telefono" class="editar-usuario-form-control" value="<?= $telefono ?>" placeholder="Número de teléfono" inputmode="tel" required>
                    </div>
                    <div class="editar-usuario-form-group editar-usuario-half">
                        <input type="date" id="fecha_nac" name="fecha_nac" class="editar-usuario-form-control" value="<?= $fecha_nac ?>" placeholder="Fecha de nacimiento" required>
                                </div>
                            </div>

                <!-- Contraseñas (solo en registro) -->
                <?php if ($es_registro): ?>
                <div class="editar-usuario-row">
                    <div class="editar-usuario-form-group editar-usuario-half">
                        <div class="editar-usuario-password-field">
                            <input type="password" id="pass" name="pass" class="editar-usuario-form-control" placeholder="Tu contraseña" required>
                            <button type="button" class="editar-usuario-toggle-password" id="togglePass">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength" id="passwordStrength"></div>
                                </div>
                    <div class="editar-usuario-form-group editar-usuario-half">
                        <div class="editar-usuario-password-field">
                            <input type="password" id="repeat-pass" name="repeat-pass" class="editar-usuario-form-control" placeholder="Confirma tu contraseña" required>
                            <button type="button" class="editar-usuario-toggle-password" id="toggleRepeatPass">
                                <i class="fas fa-eye"></i>
                            </button>
                            </div>
                        <div class="password-match" id="passwordMatch"></div>
                        </div>
                    </div>
                    <?php endif; ?>

                <!-- Botón -->
                <?php if ($es_registro): ?>
                <button name="registro" value="registro" class="editar-usuario-btn" type="submit" id="submitBtn">
                    <i class="fas fa-user-plus"></i> Crear cuenta
                    </button>
                <div class="editar-usuario-links">
                        <a href="./login<?php echo $permalink ?>">
                        <i class="fas fa-arrow-left"></i> ¿Ya tienes cuenta? Inicia sesión
                        </a>
                    </div>
                <?php else: ?>
                <button name="editar-usuario" value="editar-usuario" class="editar-usuario-btn" type="submit">
                    <i class="fas fa-save"></i> Guardar cambios
                </button>
                <?php endif ?>

                </form>
        </div>
    </div>
</div>

<!-- SweetAlert -->
<script type="text/javascript">
    <?php if ($es_registro): ?>
        <?php if ($registro_completo): ?>
            var alerta = {
                titulo: "¡Excelente!",
                texto: "Se ha registrado tu usuario.",
                icono: "success",
                completar: function (result) {
                    window.location = "<?= isset($redirect_despues_registro) ? $redirect_despues_registro : '../inicio' ?>"
                }
            };
        <?php elseif ($mensaje_error != ""): ?>
            var alerta = {
                titulo: "¡Atención!",
                texto: "<?php echo $mensaje_error; ?>",
                icono: "error",
                completar: function (result) { }
            };
        <?php endif; ?>
    <?php else: ?>
        <?php if ($edicion_completa): ?>
            var alerta = {
                titulo: "¡Excelente!",
                texto: "Los cambios han sido guardados",
                icono: "success",
                completar: function (result) {
                    window.location = "./bienvenida-inicio&email=<?= $email ?>";
                }
            };
        <?php elseif ($mensaje_error != ""): ?>
            var alerta = {
                titulo: "¡Atención!",
                texto: "<?php echo $mensaje_error; ?>",
                icono: "error",
                completar: function (result) { }
            };
        <?php endif; ?>
    <?php endif; ?>

    if (typeof alerta !== 'undefined') {
        Swal.fire({
            title: alerta.titulo,
            text: alerta.texto,
            icon: alerta.icono,
            confirmButtonText: "Ok"
        }).then(alerta.completar);
    }
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const submitBtn = document.getElementById('submitBtn');
    
    // Funciones para mostrar/ocultar errores
    function mostrar_error_campo(campo, mensaje) {
        ocultar_error_campo(campo);
        const errorDiv = document.createElement('div');
        errorDiv.className = 'editar-usuario-validation-error';
        errorDiv.textContent = mensaje;
        const grupo = campo.closest('.editar-usuario-form-group');
        if(grupo) {
            grupo.appendChild(errorDiv);
        }
    }

    function ocultar_error_campo(campo) {
        const grupo = campo.closest('.editar-usuario-form-group');
        if(grupo) {
            const errores = grupo.querySelectorAll('.editar-usuario-validation-error');
            errores.forEach(error => error.remove());
        }
    }
    
    // Toggle password visibility
    const togglePass = document.getElementById('togglePass');
    const toggleRepeatPass = document.getElementById('toggleRepeatPass');
    
    if (togglePass) {
        togglePass.addEventListener('click', function() {
            let input = document.getElementById('pass');
            let icon = this.querySelector('i');
            
            input.type = input.type === 'password' ? 'text' : 'password';
            
            if(input.type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    }
    
    if (toggleRepeatPass) {
        toggleRepeatPass.addEventListener('click', function() {
            let input = document.getElementById('repeat-pass');
            let icon = this.querySelector('i');
            
            input.type = input.type === 'password' ? 'text' : 'password';
            
            if(input.type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    }

    // Validación de teléfono
    const telefonoField = document.getElementById('telefono');
    if (telefonoField) {
        telefonoField.addEventListener('input', function(e) {
            let valor = e.target.value.replace(/[^0-9+\-\s\(\)]/g, '');
            e.target.value = valor;
            
            // Limpiar mensaje anterior
            ocultar_error_campo(e.target);
            
            if (valor.trim()) {
                const telefonoLimpio = valor.replace(/[^\d]/g, '');
                if (telefonoLimpio.length < 10 || telefonoLimpio.length > 15) {
                    e.target.classList.add('error');
                    e.target.classList.remove('success');
                    mostrar_error_campo(e.target, 'El teléfono debe tener entre 10 y 15 dígitos');
                } else {
                    e.target.classList.remove('error', 'success');
                }
            } else {
                e.target.classList.remove('error', 'success');
            }
        });
        
        telefonoField.addEventListener('keypress', function(e) {
            const char = String.fromCharCode(e.which);
            if (!/[0-9+\-\s\(\)]/.test(char)) {
                e.preventDefault();
            }
        });
    }

    // Validación de edad
    const fechaField = document.getElementById('fecha_nac');
    if (fechaField) {
        const hoy = new Date();
        const hace15Anos = new Date(hoy.getFullYear() - 15, hoy.getMonth(), hoy.getDate());
        fechaField.max = hace15Anos.toISOString().split('T')[0];
        
        fechaField.addEventListener('change', function(e) {
            if (!e.target.value) return;
            
            // Limpiar mensaje anterior
            ocultar_error_campo(e.target);
            
            const fechaNac = new Date(e.target.value);
            const edad = hoy.getFullYear() - fechaNac.getFullYear();
            const mesActual = hoy.getMonth();
            const diaActual = hoy.getDate();
            const mesNacimiento = fechaNac.getMonth();
            const diaNacimiento = fechaNac.getDate();
            
            let edadFinal = edad;
            if (mesActual < mesNacimiento || (mesActual === mesNacimiento && diaActual < diaNacimiento)) {
                edadFinal--;
            }
            
            if (edadFinal < 15) {
                e.target.classList.add('error');
                e.target.classList.remove('success');
                mostrar_error_campo(e.target, 'Debes tener al menos 15 años para registrarte');
            } else {
                e.target.classList.remove('error', 'success');
            }
        });
    }
    
    // Password validation functions (restauradas de producción)
    function checkPasswordStrength(password) {
        let strength = 0;
        let feedback = [];
        
        if (password.length >= 8) strength++;
        else feedback.push('Mínimo 8 caracteres');
        
        if (/[a-z]/.test(password)) strength++;
        else feedback.push('Al menos una minúscula');
        
        if (/[A-Z]/.test(password)) strength++;
        else feedback.push('Al menos una mayúscula');
        
        if (/[0-9]/.test(password)) strength++;
        else feedback.push('Al menos un número');
        
        return { strength, feedback };
    }
    
    function updatePasswordStrength(password) {
        const strengthDiv = document.getElementById('passwordStrength');
        if (!strengthDiv) return;
        
        if (password.length === 0) {
            strengthDiv.className = 'password-strength';
            strengthDiv.textContent = '';
            return;
        }
        
        const { strength, feedback } = checkPasswordStrength(password);
        let strengthText = '';
        let strengthClass = '';
        
        if (strength <= 2) {
            strengthClass = 'weak';
            strengthText = 'Contraseña débil: ' + feedback.slice(0, 2).join(', ');
        } else if (strength <= 3) {
            strengthClass = 'medium';
            strengthText = 'Contraseña media: ' + feedback.slice(0, 1).join(', ');
        } else {
            strengthClass = 'strong';
            strengthText = '¡Contraseña fuerte!';
        }
        
        strengthDiv.className = `password-strength ${strengthClass}`;
        strengthDiv.textContent = strengthText;
    }
    
    function checkPasswordMatch() {
        const password = document.getElementById('pass');
        const repeatPassword = document.getElementById('repeat-pass');
        const matchDiv = document.getElementById('passwordMatch');
        
        if (!password || !repeatPassword || !matchDiv) return;
        
        if (repeatPassword.value.length === 0) {
            matchDiv.className = 'password-match';
            matchDiv.textContent = '';
            repeatPassword.classList.remove('error', 'success');
            return;
        }
        
        if (password.value === repeatPassword.value) {
            matchDiv.className = 'password-match match';
            matchDiv.textContent = '✓ Las contraseñas coinciden';
            repeatPassword.classList.remove('error');
            repeatPassword.classList.add('success');
        } else {
            matchDiv.className = 'password-match no-match';
            matchDiv.textContent = '✗ Las contraseñas no coinciden';
            repeatPassword.classList.remove('success');
            repeatPassword.classList.add('error');
        }
    }
    
    // Add event listeners for password validation
    const passwordInput = document.getElementById('pass');
    const repeatPasswordInput = document.getElementById('repeat-pass');
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            updatePasswordStrength(this.value);
            checkPasswordMatch();
            updateButtonState();
        });
    }
    
    if (repeatPasswordInput) {
        repeatPasswordInput.addEventListener('input', function() {
            checkPasswordMatch();
            updateButtonState();
        });
    }
    
    // Real-time button state update
    function updateButtonState() {
        if (!submitBtn || !passwordInput || !repeatPasswordInput) return;
        
        const password = passwordInput.value;
        const repeatPassword = repeatPasswordInput.value;
        const { strength } = checkPasswordStrength(password);
        
        if (password && repeatPassword && password === repeatPassword && strength >= 3) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
} else {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.6';
        }
    }
    
    // Form validation
    form.addEventListener('submit', function(e) {
        const requiredFields = [
            {el: document.getElementById('nombre'), nombre: 'Nombre'},
            {el: document.getElementById('apellido'), nombre: 'Apellido'},
            {el: document.getElementById('telefono'), nombre: 'Teléfono'},
            {el: document.getElementById('fecha_nac'), nombre: 'Fecha de nacimiento'},
            <?php if ($es_registro): ?>{el: document.getElementById('email'), nombre: 'Correo electrónico'}<?php endif; ?>
        ];
        
        let isValid = true;
        let firstError = null;
        let camposFaltantes = [];
        
        // Check required fields
        requiredFields.forEach(field => {
            if (!field.el || !field.el.value.trim()) {
                isValid = false;
                field.el.classList.add('error');
                if (!firstError) firstError = field.el;
                camposFaltantes.push(field.nombre);
            } else {
                field.el.classList.remove('error');
            }
        });
        
        // Validar edad
        const fechaEl = document.getElementById('fecha_nac');
        if (fechaEl && fechaEl.value) {
            const fechaNac = new Date(fechaEl.value);
            const hoy = new Date();
            let edad = hoy.getFullYear() - fechaNac.getFullYear();
            const m = hoy.getMonth() - fechaNac.getMonth();
            if (m < 0 || (m === 0 && hoy.getDate() < fechaNac.getDate())) {
                edad--;
            }
            
            if (edad < 15) {
                isValid = false;
                fechaEl.classList.add('error');
                Swal.fire({
                    title: "Edad insuficiente",
                    text: "Debes tener al menos 15 años para registrarte",
                    icon: "warning",
                    confirmButtonColor: "#6a7867"
                });
                e.preventDefault();
                return;
            }
        }
        
        // Validar teléfono
        if (telefonoField && telefonoField.value) {
            const telefonoLimpio = telefonoField.value.replace(/[^\d]/g, '');
            if (telefonoLimpio.length < 10 || telefonoLimpio.length > 15) {
                isValid = false;
                telefonoField.classList.add('error');
                Swal.fire({
                    title: "Teléfono inválido",
                    text: "El teléfono debe tener entre 10 y 15 dígitos",
                    icon: "warning",
                    confirmButtonColor: "#6a7867"
                });
                e.preventDefault();
                return;
            }
        }
        
        // Check password match if in registration mode
        if (passwordInput && repeatPasswordInput) {
            if (passwordInput.value !== repeatPasswordInput.value) {
                isValid = false;
                Swal.fire({
                    title: "Error de contraseñas",
                    text: "Las contraseñas no coinciden",
                    icon: "error",
                    confirmButtonColor: "#6a7867"
                });
                e.preventDefault();
                return;
            }
            
            // Check password strength
            const { strength } = checkPasswordStrength(passwordInput.value);
            if (strength < 3) {
                isValid = false;
    Swal.fire({
                    title: "Contraseña débil",
                    text: "Por favor, crea una contraseña más segura",
                    icon: "warning",
                    confirmButtonColor: "#6a7867"
                });
                e.preventDefault();
                return;
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            if (firstError) {
                firstError.focus();
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            // Mostrar SweetAlert con campos faltantes específicos
            if (camposFaltantes.length > 0) {
                Swal.fire({
                    title: "Campos requeridos",
                    html: "Faltan por llenar:<br><b>" + camposFaltantes.join(', ') + "</b>",
                    icon: "warning",
                    confirmButtonColor: "#6a7867"
                });
            } else {
                Swal.fire({
                    title: "Campos requeridos",
                    text: "Por favor completa todos los campos obligatorios",
                    icon: "warning",
                    confirmButtonColor: "#6a7867"
                });
            }
        }
    });
    
    // Initial button state
    updateButtonState();
});
</script>
