<style>
    .bg-payment {
        background: linear-gradient(rgba(56, 207, 56, 0.6),
                rgba(56, 207, 56, 0.6)),
            url("<?= $ref_rel; ?>assets/images/bg/payment-bg.jpg");
        background-size: cover;
        background-position: center;
    }

    .btnCanjear {    
        background-color: #f89d35;
        color: white;
        font-weight: 600;
        border: 0px;
        width: 30%;
        border-radius: 5%;
        height: 100%; /* Coincide con la altura del input */
        font-size: 1.8rem; /* Para mantener la coherencia */
    }

    .btn-integracion {
        width: 50px;
        height: 50px;
        background-color: white;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 0px;
    }

    .btn-integracion:hover {
        box-shadow: 2px 2px 5px 0px rgba(0, 0, 0, 0.5);
    }

    .required {
        color: #e02b27
    }

    .btnPayment {
        height: 60px;
        width: 120px;
        background-color: white;
        border-radius: 5px;
    }

    .selected {
        border: 3px solid #f89d35;
    }

    .btnComprar {
        background-color: #f89d35;
        color: white;
        font-size: 2.8rem;
        font-weight: 600;
        border: 0px;
        width: 100%;
        height: 70px;
        border-radius: 1%;
        margin-bottom: 20px;
    }

    .inscripcionInput:not(:focus) {
        background-color: white;
    }

   .custom-select {
    position: relative;
    width: 100%;
    background-color: white !important;

    }

    .custom-select input {
        padding: 10px;
        font-size: 16px;
        width: 100%;
        cursor: pointer;
        background-color: white !important;
    }

    .dropdown-options {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background-color: white;
        border: 1px solid #ccc;
        max-height: 200px;
        overflow-y: auto;
        list-style-type: none;
        padding: 0;
        margin: 0;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        z-index: 100;
    }

    .dropdown-options li {
        padding: 10px;
        cursor: pointer;
        font-size: 15px;
    }

    .dropdown-options li:hover {
        background-color: #f0f0f0;
    }

    @media (max-width: 300px) { 
        .validaciones {
            margin-top: -64px !important;
            margin-bottom: 65px !important;
        }
    }


</style>

<?php

    header('Content-Type: application/json; charset=utf-8');

    $opts = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: " . $token . " \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
    $config = json_decode($response, true);

    if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true") {
        echo '<script> const logged = true;</script>';
    } 
    else {
        echo '<script> const logged = false;</script>';
    }

    $context = stream_context_create($opts);
    require '../../functions/vendor/autoload.php';
    $responseC = file_get_contents($global_apiserver . '/public/cursos/curso_by_permalink/?permalink=educacion-emocional-matea', false, $context);
    $curso = json_decode($responseC);

    if (!isset($_POST['paymentWOForm']) && isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true" && $curso && isset($curso->data->ID))
    {
        $responseUV = file_get_contents($global_apiserver . '/public/webinars/usuario_validar/?email=' . urlencode($_SESSION["usuario"]), false, $context);
        $validarMail = json_decode($responseUV);
        if ($validarMail && ($validarMail->validacion === true || $validarMail->validacion == 1) && !empty($validarMail->data[0]->ID))
        {
            $id_webinar_usuario = $validarMail->data[0]->ID;
            $responseCompra = file_get_contents($global_apiserver . '/public/cursos/compra_repetida/?usuario=' . $id_webinar_usuario . '&curso=' . $curso->data->ID, false, $context);
            $validarCompra = json_decode($responseCompra);
            if ($validarCompra && $validarCompra->response == "success")
            {
                header('Location: ./vista-curso?ID_CURSO=' . $curso->data->ID . '&ARTICULO=0-0');
                exit();
            }
        }
    }

    if (isset($_POST['paymentWOForm'])) {
        $precioPagar = $_POST['precioPagar'] === 'teorico' ? $curso->data->COSTO_ALTERNATIVO : ($_POST['precioPagar'] === 'completo' ? $curso->data->COSTO : ($_POST['precioPagar'] === 'mejora' ? $curso->data->COSTO - $curso->data->COSTO_ALTERNATIVO : 0));
        $tipo_compra = $_POST['precioPagar'] == 'mejora' ? 'completo' : $_POST['precioPagar'];
        $id_cupon = $_POST['idCUPON'];

        if(isset($_REQUEST['cuponID']))
        {
            $cupon = $_REQUEST['cuponID'];
            if($cupon == '[object Object]' || empty($cupon))
            {
                $cupon = NULL;
            }

            if($cupon != NULL)
            {
                $cupon_decodeado = json_decode($cupon);
                if($cupon_decodeado && isset($cupon_decodeado->TIPO))
                {
                    if($cupon_decodeado->TIPO == 'porcentaje')
                    {
                        $precioPagar = $precioPagar * (1-(intval($cupon_decodeado->VALOR) / 100));
                        $precioPagar = round($precioPagar, 2);
                    }
                    else
                    {
                        $precioPagar = $precioPagar - $cupon_decodeado->VALOR;
                    }
                }
            }
        }
        
        MercadoPago\SDK::setAccessToken($config["AccessToken"]["VALUE"]);
        
        $preference = new MercadoPago\Preference();

         

        $array_productos_mercadopago = array();
        $item = new MercadoPago\Item();

        $item->title = $curso->data->NOMBRE;
        $item->quantity = 1;
        $item->unit_price = $precioPagar;

        array_push($array_productos_mercadopago, $item);

        $response = file_get_contents($global_apiserver . '/public/webinars/usuario_validar/?email=' . $_SESSION["usuario"], false, $context);
        $validarMail = json_decode($response);
        if ($validarMail->validacion == 1) {
            $id_webinar_usuario = $validarMail->data[0]->ID;
            // ------------------------------------------------ COMPROBAR COMPRA --------------------------------------------------------------------------
            $response = file_get_contents($global_apiserver . '/public/cursos/compra_repetida/?usuario=' . $id_webinar_usuario . '&curso=' . $curso->data->ID, false, $context);

            $validarCompra = json_decode($response);
            if (true) {
                $orden = array(
                    "ID" => $id_webinar_usuario,
                    "ID_CURSO" => $curso->data->ID,
                    "TIPO_DE_PAGO" => "mercado_pago",
                    "CURSO" => $curso->data->ID,
                    "curso" => $curso->data->ID,
                    "PRECIO" => $precioPagar,
                    "TIPO_CURSO" => $tipo_compra,
                    "CUPON" => $cupon,
                    "LUGAR_INSCRIPCION" => "sitio",
                );
                /* var_dump($orden); exit(); */
                $opts = [
                    "http" => [
                        "method" => "POST",
                        "content" => json_encode($orden),
                        "header" => "Content-Type: application/json\r\n" .
                            "token: " . $token . "\r\n",
                    ]
                ];
                $context = stream_context_create($opts);
                $response = file_get_contents($global_apiserver . "/public/cursos/pago/", false, $context);
                $orden = json_decode($response);
                /* var_dump($response); exit(); */
                if ($orden->response == "success") {

                    if($cupon){
                        
                        $info_cupon = new stdClass();
                        $info_cupon->ID = $id_cupon;
                        
                        $opts = [
                            "http" => [
                                "method" => "PUT",
                                "content" => json_encode($info_cupon),
                                "header" => "Content-Type: application/json\r\n" .
                                    "token: " . $token . "\r\n",
                            ]
                        ];
                        $context = stream_context_create($opts);
                        $response = file_get_contents($global_apiserver . "/public/webinars/cupon_uso/", false, $context);
                        $pago = json_decode($response);

                    }

                    if($precioPagar == 0)
                                        {                        
                                            $pago = new stdClass();
                                            $pago->STATUS = 'pagada';
                                            $pago->ID_PAGO = $orden->id;
                    
                                            $opts = [
                                                "http" => [
                                                    "method" => "PUT",
                                                    "content" => json_encode($pago),
                                                    "header" => "Content-Type: application/json\r\n" .
                                                        "token: " . $token . "\r\n",
                                                ]
                                            ];
                                            $context = stream_context_create($opts);
                                            $response = file_get_contents($global_apiserver . "/public/webinars/inscripcion_cupon/", false, $context);
                                            $pago = json_decode($response);
                    
                                            if ($pago->response == "success") {  
                                                echo '<script type="text/javascript">
                                                        Swal.fire({
                                                            icon: "success",
                                                            title: "Aprobado",
                                                            text: "Ya te encuentras inscrito al curso, redirigiendo a tu perfil.",
                                                            allowOutsideClick: false                    
                                                        }).then(result => {
                                                            if (result.isConfirmed) {
                                                                window.location = "./start";
                                                            }
                                                        });
                                                    </script>';                      
                                                // echo "<script type='text/javascript'>
                                                //         window.location.href = '" . $config['PaymentSuccessLink']['VALUE'] . "';
                                                //       </script>";
                                            } else{
                                                echo '<script type="text/javascript">
                                                        Swal.fire({
                                                            icon: "error",
                                                            title: "Error",
                                                            text: "Hubo un problema al procesar tu inscripción. Por favor, intenta nuevamente.",
                                                            allowOutsideClick: false                    
                                                        });
                                                    </script>';
                                            } 
                                            
                                        }
                    else{
                        $preference->external_reference = "inscripcion-" . $orden->id;
                        $preference->items = $array_productos_mercadopago;
                        $preference->back_urls = array(
                            "success" => $config["PaymentSuccessLink"]["VALUE"],
                            "failure" => $config["PaymentFailureLink"]["VALUE"],
                            "pending" => $config["PaymentPendingLink"]["VALUE"]
                        );
                        $payer = new MercadoPago\Payer();
                        $payer->email =$_POST['email'] ?? $_SESSION["usuario"];
                        $preference->payer = $payer;
                        $preference->notification_url = $global_apiserver . "/webhook/fundacioncuentos/notificaciones/" . $orden->notificacion . "/";
                        $preference->auto_return = "approved";
                        
                        $preference->save();
                        ?>
                        <script type="text/javascript">
                            <?php
                            echo "window.location = '" . $preference->init_point . "'";
                            ?>
                        </script>
                        <?php
                        die();
                    }

                } else {
                    echo '<script type="text/javascript">
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Error al crear la orden de compra",
                            allowOutsideClick: false
                        });
                    </script>';
                }

            }
        }
    }
    if (isset($_REQUEST["loginPayment"])) {

        $precioPagar = $_REQUEST['precioPagar'] === 'teorico' ? $curso->data->COSTO_ALTERNATIVO : ($_REQUEST['precioPagar'] === 'completo' ? $curso->data->COSTO : 0);

        $id_cupon = $_REQUEST['idCUPON'];

        if(isset($_REQUEST['cuponID']))
        {
            $cupon = $_REQUEST['cuponID'];
            if($cupon == '[object Object]' || empty($cupon))
            {
                $cupon = NULL;
            }

            if($cupon != NULL)
            {
                $cupon_decodeado = json_decode($cupon);
                if($cupon_decodeado && isset($cupon_decodeado->TIPO))
                {
                    if($cupon_decodeado->TIPO == 'porcentaje')
                    {
                        $precioPagar = $precioPagar * (1-(intval($cupon_decodeado->VALOR) / 100));
                        $precioPagar = round($precioPagar, 2);
                    }
                    else
                    {
                        $precioPagar = $precioPagar - $cupon_decodeado->VALOR;
                    }
                }
            }
        }

        MercadoPago\SDK::setAccessToken($config["AccessToken"]["VALUE"]);
        
        $preference = new MercadoPago\Preference();

        $array_productos_mercadopago = array();
        
        $item = new MercadoPago\Item();
        $item->title = $curso->data->NOMBRE;
        $item->quantity = 1;
        $item->unit_price = $precioPagar;
        array_push($array_productos_mercadopago, $item);

        $errores = [];

        if (empty($_REQUEST["nombrePayment"])) $errores[] = "El nombre es obligatorio";
        if (empty($_REQUEST["emailPayment"])) $errores[] = "El correo electrónico es obligatorio";
        if (empty($_REQUEST["passPayment"])) $errores[] = "La contraseña es obligatoria";
        if (empty($_REQUEST["passConfirmPayment"])) $errores[] = "La confirmación de contraseña es obligatoria";
        if (empty($_REQUEST["telefonoPayment"])) $errores[] = "El número de teléfono es obligatorio";
        if (empty($_REQUEST["colegioPayment"])) $errores[] = "El colegio es obligatorio";
        if (empty($_REQUEST["gradoPayment"])) $errores[] = "El grado es obligatorio";
        if (empty($_REQUEST["estadoPayment"])) $errores[] = "El estado es obligatorio";
        if (empty($_REQUEST["birthdatePayment"])) $errores[] = "La fecha de nacimiento es obligatoria";
        if (empty($_REQUEST["sexoPayment"])) $errores[] = "El sexo es obligatorio";

        if (!empty($_REQUEST["telefonoPayment"]) && !preg_match('/^[0-9]{10}$/', $_REQUEST["telefonoPayment"])) {
            $errores[] = "El número de teléfono debe tener exactamente 10 dígitos";
        }

        if (!empty($_REQUEST["emailPayment"]) && !filter_var($_REQUEST["emailPayment"], FILTER_VALIDATE_EMAIL)) {
            $errores[] = "El formato del correo electrónico no es válido";
        }

        if (empty($errores)) {
            $inscripcion = array(
                "NOMBRE" => $_REQUEST["nombrePayment"],
                "CORREO" => $_REQUEST["emailPayment"],
                "CONTRASENA" => $_REQUEST["passPayment"],
                "CONTRASENA_CONFIRMA" => $_REQUEST["passConfirmPayment"],
                "CELULAR" => $_REQUEST["telefonoPayment"],
                "COLEGIO" => $_REQUEST["colegioPayment"],
                "GRADO_ESTUDIOS" => $_REQUEST["gradoPayment"],
                "ESTADO" => $_REQUEST["estadoPayment"],
                "FECHA_NACIMIENTO" => $_REQUEST["birthdatePayment"],
                "SEXO" => $_REQUEST["sexoPayment"],
                "NUM_ALUMNOS" =>$_REQUEST["alumnosPayment"]
            );
            
            $response = file_get_contents($global_apiserver . '/public/webinars/usuario_validar/?email=' . $_REQUEST["emailPayment"], false, $context);
            $validarMail = json_decode($response);
            if ($validarMail->validacion != 1) {
                $id_webinar_usuario = !empty($validarMail->data[0]) ? $validarMail->data[0]->ID : null;
                $opts = [
                    "http" => [
                        "method" => "POST",
                        "content" => json_encode($inscripcion),
                        "header" => "Content-Type: application/json\r\n" .
                            "token: " . $token . "\r\n",
                    ]
                ];
                $context = stream_context_create($opts);
                $response = file_get_contents($global_apiserver . "/public/elearning/nuevo_usuario/", false, $context);
                $crearuser = json_decode($response);
    
                ?>
                <script type="text/javascript">
                    <?php
                    // echo "console.log('" . json_encode($response) . "'); ";
                    // echo "console.log('" . $inscripcion["CORREO"] . "'); ";
                    ?>
                </script>
                <?php
                $opts = [
                    "http" => [
                        "method" => "GET",
                        "header" =>
                            "token: " . $token . " \r\n"
                    ]
                ];
                $context = stream_context_create($opts);
                $response = file_get_contents($global_apiserver . '/public/webinars/usuario_validar/?email=' . $_REQUEST["emailPayment"], false, $context);
                $validarMail = json_decode($response);
                $id_webinar_usuario = $validarMail->data[0]->ID;
                if ($crearuser->response == "success") {
                    // ------------------------------------------------ LOGEAR USER -------------------------------------------------------------------------- PUEDE SER ESTO TAMBIEN
                    session_start();
                    if (!isset($_SESSION["logged_in"]) && !$_SESSION["logged_in"] == "true") {
                        setcookie('nombre_usuario', '', time() - 3600, "/");
                        setcookie('contraseña_usuario', '', time() - 3600, "/");
                        $mensaje_error = "";
                        $_SESSION["token"] = $token;
    
                        $opts = [
                            "http" => [
                                "method" => "GET",
                                "header" => "token: " . $_SESSION["token"] . " \r\n"
                            ]
                        ];
                        $context = stream_context_create($opts);
                        $response = file_get_contents($global_apiserver . '/public/usuarios/login/usuarios/publicos/fundacion-en-cuentos/?email=' . $_REQUEST["emailPayment"] . '&pass=' . $_REQUEST["passPayment"], false, $context);
                        $usuario = json_decode($response);
    
                        if ($usuario != null) {
                            if ($usuario->response == "success") {
                                $_SESSION["logged_in"] = "true";
                                $_SESSION["usuario"] = $usuario->data->EMAIL;
                                $_SESSION["nombre_usuario"] = ($usuario->data->APELLIDOS == "") ? $usuario->data->NOMBRE : $usuario->data->NOMBRE + ' ' + $usuario->data->APELLIDOS;
                                $_SESSION["sesion"] = $usuario->data->HASH;
                                $_SESSION["id_usuario"] = $usuario->data->ID_USUARIO;
                                $email = $usuario->data->EMAIL;
                                // ------------------------------------------------ COMPROBAR COMPRA --------------------------------------------------------------------------
                                $response = file_get_contents($global_apiserver . '/public/cursos/compra_repetida/?usuario=' . $id_webinar_usuario . '&curso=' . $curso->data->ID, false, $context);
                                $validarCompra = json_decode($response);
                                if ($validarCompra->response == "error") {
                                    $orden = array(
                                        "ID" => $id_webinar_usuario,
                                        "ID_CURSO" => $curso->data->ID,
                                        "TIPO_DE_PAGO" => "mercado_pago",
                                        "CURSO" => $curso->data->ID,
                                        "curso" => $curso->data->ID,
                                        "PRECIO" => $precioPagar,
                                        "TIPO_CURSO" => $_REQUEST['precioPagar'],
                                        "CUPON" => $cupon,
                                        "LUGAR_INSCRIPCION" => "sitio",
                                     );
                                    $opts = [
                                        "http" => [
                                            "method" => "POST",
                                            "content" => json_encode($orden),
                                            "header" => "Content-Type: application/json\r\n" .
                                                "token: " . $token . "\r\n",
                                        ]
                                    ];
                                    $context = stream_context_create($opts);
                                    $response = file_get_contents($global_apiserver . "/public/cursos/pago/", false, $context);
                                    $orden = json_decode($response);
                                    if ($orden->response == "success") {

                                        if($cupon != NULL){
                        
                                            $info_cupon = new stdClass();
                                            $info_cupon->ID = $id_cupon;
                                            
                                            $opts = [
                                                "http" => [
                                                    "method" => "PUT",
                                                    "content" => json_encode($info_cupon),
                                                    "header" => "Content-Type: application/json\r\n" .
                                                        "token: " . $token . "\r\n",
                                                ]
                                            ];
                                            $context = stream_context_create($opts);
                                            $response = file_get_contents($global_apiserver . "/public/webinars/cupon_uso/", false, $context);
                                            $pago = json_decode($response);
                    
                                        }

                                        if($precioPagar == 0)
                                        {                        
                                            $pago = new stdClass();
                                            $pago->STATUS = 'pagada';
                                            $pago->ID_PAGO = $orden->id;
                    
                                            $opts = [
                                                "http" => [
                                                    "method" => "PUT",
                                                    "content" => json_encode($pago),
                                                    "header" => "Content-Type: application/json\r\n" .
                                                        "token: " . $token . "\r\n",
                                                ]
                                            ];
                                            $context = stream_context_create($opts);
                                            $response = file_get_contents($global_apiserver . "/public/webinars/inscripcion_cupon/", false, $context);
                                            $pago = json_decode($response);
                    
                                            if ($pago->response == "success") {  
                                                echo '<script type="text/javascript">
                                                        Swal.fire({
                                                            icon: "success",
                                                            title: "Aprobado",
                                                            text: "Ya te encuentras inscrito al curso, redirigiendo a tu perfil.",
                                                            allowOutsideClick: false                    
                                                        }).then(result => {
                                                            if (result.isConfirmed) {
                                                                window.location = "./start";
                                                            }
                                                        });
                                                    </script>';                      
                                                // echo "<script type='text/javascript'>
                                                //         window.location.href = '" . $config['PaymentSuccessLink']['VALUE'] . "';
                                                //       </script>";
                                            } else{
                                                echo '<script type="text/javascript">
                                                        Swal.fire({
                                                            icon: "error",
                                                            title: "Error",
                                                            text: "Hubo un problema al procesar tu inscripción. Por favor, inténtalo nuevamente.",
                                                            allowOutsideClick: false                    
                                                        });
                                                    </script>';
                                            } 
                                            
                                        }
                                        else{
                                            $preference->external_reference = "inscripcion-" . $orden->id;
                                            $preference->items = $array_productos_mercadopago;
                                            $payer = new MercadoPago\Payer();
                                            $payer->email = $_REQUEST["emailPayment"] ?? $_SESSION["usuario"];
                                            $preference->payer = $payer;
                                            $preference->notification_url = $global_apiserver . "/webhook/fundacioncuentos/notificaciones/" . $orden->notificacion . "/";
                                            $preference->back_urls = array(
                                                "success" => $config["PaymentSuccessLink"]["VALUE"],
                                                "failure" => $config["PaymentFailureLink"]["VALUE"],
                                                "pending" => $config["PaymentPendingLink"]["VALUE"]
                                            );
                                            // $preference->notification_url = $global_apiserver."/webhook/foodforlife/notificaciones/".$orden_de_compra->data->NOTIFICACION."/";
                                            $preference->auto_return = "approved";
                        
                                            $preference->save();
                                            ?>
                                            <script type="text/javascript">
                                                <?php
                                                echo "window.location = '" . $preference->init_point . "'";
                                                ?>
                                            </script>
                                            <?php
                                            die();
                                        }
    
                                    } else {
                                        $mensaje_error = $orden->message;
                                        echo '<script type="text/javascript">
                                            Swal.fire({
                                                icon: "error",
                                                title: "Error",
                                                text: "Error al crear la orden de compra: ' . addslashes($mensaje_error) . '",
                                                allowOutsideClick: false
                                            });
                                        </script>';
                                    }
    
                                } else {
                                    echo '<script type="text/javascript">
                                        Swal.fire({
                                            icon: "warning",
                                            title: "Atención",
                                            text: "Ya hay una orden de compra hecha",
                                            allowOutsideClick: false
                                        }).then(result => {
                                            if (result.isConfirmed) {
                                                window.location = "./start";
                                            }
                                        });
                                    </script>';
                                }
                            } else {
                                $mensaje_error = $usuario->message;
                                echo '<script type="text/javascript">
                                    Swal.fire({
                                        icon: "error",
                                        title: "Error de inicio de sesión",
                                        text: "Error al iniciar sesión: ' . addslashes($mensaje_error) . '",
                                        allowOutsideClick: false
                                    });
                                </script>';
                            }
                        } else {
                            echo '<script type="text/javascript">
                                Swal.fire({
                                    icon: "error",
                                    title: "Usuario no encontrado",
                                    text: "No se encontró usuario para iniciar sesión",
                                    allowOutsideClick: false
                                });
                            </script>';
                        }
                    } else {
                        echo '<script type="text/javascript">
                            Swal.fire({
                                icon: "info",
                                title: "Sesión activa",
                                text: "Ya hay una sesión iniciada",
                                allowOutsideClick: false
                            });
                        </script>';
                    }
    
                } else {
                    echo '<script type="text/javascript">
                        Swal.fire({
                            icon: "error",
                            title: "Error al crear usuario",
                            text: "No se pudo crear el usuario: ' . addslashes($crearuser->message) . '",
                            allowOutsideClick: false
                        });
                    </script>';
                }
    
    
            } else {
                echo '<script type="text/javascript">
                    Swal.fire({
                        icon: "warning",
                        title: "Usuario existente",
                        text: "Ya existe un usuario con este correo electrónico",
                        allowOutsideClick: false
                    });
                </script>';
            }
        } else {
            echo '<script type="text/javascript">
                function showValidationErrors() {
                    Swal.fire({
                        icon: "warning",
                        title: "Campos incompletos",
                        html: "' . implode('<br>', $errores) . '",
                        allowOutsideClick: false
                    });
                }
                
                if (document.readyState === "complete") {
                    showValidationErrors();
                } else {
                    window.addEventListener("load", showValidationErrors);
                }
            </script>';
        }
    
    
    }
?>

<section class="slider-area rbt-banner-5 height-830 bg_image bg-payment" style="padding:80px 0" id="vue-inscripcion">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <?php if(!isset($_SESSION["logged_in"]) && !$_SESSION["logged_in"] == "true"){ ?>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12" style="background-color: white;">
                <div class="inner mt--40 ml--40 mr--40 mt_sm--20 ml_sm--20 mr_sm--20" style="height: 100%;" >
                    <form id="formPayment" method="POST">
                    <!-- INPUTS OCULTOS ACTUALIZADOS -->
                    <input type="hidden" v-model="inscripcion.tipo_curso" name="precioPagar">
                    <input type="hidden" v-model="cupon_json_string" name="cuponID">
                    <input type="hidden" v-model="id_cupon" name="idCUPON">
                    
                    <div class="row mb-3 d-flex align-items-end">
                        <div class="col-6">
                            <label class="form-label dark-text fw-light"><abbr class="required"
                                    title="Obligatorio">*</abbr> ¿Cuál es tu nombre completo?</label>
                            <input type="text" v-model="inscripcion.NOMBRE" name="nombrePayment" class="form-control" placeholder="Nombre completo" @input="validar_nombre" @blur="capitalizar_nombre">
                            <div class="position-relative validaciones">
                                <div id="valida-nombre-palabras" class="invalid-feedback d-none" style="font-size: 14px">El nombre debe tener mínimo 3 palabras</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label dark-text fw-light"><abbr class="required"
                                    title="Obligatorio">*</abbr> ¿Cuál es tu correo electrónico?</label>
                            <input type="email" v-model="inscripcion.CORREO" name="emailPayment" class="form-control" placeholder="correo@ejemplo.com" @input="validar_email">
                        </div>
                    </div>
                    <div class="row mb-3 align-items-end">
                        <div class="col-6 position-relative">
                            <label class="form-label dark-text fw-light">
                                <abbr class="required" title="Obligatorio">*</abbr> Crea una contraseña
                            </label>
                            <div class="position-relative">
                                <input :type="mostrar_password ? 'text' : 'password'" @input="validarContraseña()" name="passPayment" v-model="inscripcion.CONTRASENA" class="form-control pe-5" placeholder="Mínimo 8 caracteres">
                                <i :class="mostrar_password ? 'fas fa-eye-slash' : 'fas fa-eye'" class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer; color: gray;"
                                    @click="togglePassword('password')">
                                </i>
                            </div>
                        </div>
                        <div class="col-6 position-relative">
                            <label class="form-label dark-text fw-light">
                                <abbr class="required" title="Obligatorio">*</abbr> Confirma tu contraseña
                            </label>
                            <div class="position-relative">
                                <input :type="mostrar_password_confirm ? 'text' : 'password'" @input="validarContraseña()" name="passConfirmPayment" v-model="inscripcion.CONTRASENA_CONFIRMA" class="form-control pe-5" placeholder="Repite tu contraseña">
                                <i :class="mostrar_password_confirm ? 'fas fa-eye-slash' : 'fas fa-eye'" class="position-absolute top-50 end-0 translate-middle-y me-3"style="cursor: pointer; color: gray;"
                                    @click="togglePassword('confirm')">
                                </i>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3 align-items-start">
                        <div class="col-6">
                            <div class="position-relative validaciones" >
                                <div id="valida-longitud" class="invalid-feedback" style="font-size: 14px">Al menos 8 caracteres de longitud</div>
                                <div id="valida-mayuscula" class="invalid-feedback" style="font-size: 14px">Al menos una letra mayúscula</div>
                                <div id="valida-numero" class="invalid-feedback" style="font-size: 14px">Al menos un número</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="position-relative validaciones" >
                                <p v-if="!contrasenaCoincide" class="invalid-feedback d-block" style="font-size: 14px;">Contraseña no coincide</p>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3 align-items-end">
                        <div class="col-6">
                            <label class="form-label dark-text fw-light"><abbr class="required"
                                    title="Obligatorio">*</abbr> ¿Cuál es tu número celular?</label>
                            <input type="tel" v-model="inscripcion.CELULAR" name="telefonoPayment" class="form-control" maxlength="10" placeholder="10 dígitos" @input="validar_telefono">
                        </div>
                        <div class="col-6">
                            <label class="form-label dark-text fw-light"><abbr class="required"
                                    title="Obligatorio">*</abbr> ¿A qué colegio perteneces?</label>
                            <input type="text" v-model="inscripcion.COLEGIO" name="colegioPayment" class="form-control" placeholder="Nombre del colegio" @input="validar_colegio">
                        </div>
                    </div>
                    <div class="row mb-3 align-items-start">
                        <div class="col-6">
                            <div class="position-relative validaciones" >
                                <div id="valida-telefono-longitud" class="invalid-feedback" style="font-size: 14px">El número de celular debe tener exactamente 10 dígitos</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="position-relative validaciones" >
                                <div id="valida-colegio-longitud" class="invalid-feedback" style="font-size: 14px">Nombre completo del instituto (mínimo 3 caracteres)</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3 align-items-end">
                        <div class="col-6">
                            <label class="form-label dark-text fw-light"><abbr class="required"
                                    title="Obligatorio">*</abbr> ¿Qué grado impartes?</label>
                            <input type="text" v-model="inscripcion.GRADO_ESTUDIOS" name="gradoPayment" class="form-control" placeholder="Ej: Primero de primaria">
                        </div>
                        <div class="col-6">
                            <label class="form-label dark-text fw-light"><abbr class="required"
                                    title="Obligatorio">*</abbr> ¿En qué estado vives?</label>
                            <div class="custom-select" @click="toggleDropdownEstado">
                                <input type="text" v-model="inscripcion.ESTADO" name="estadoPayment" placeholder="Selecciona tu estado" readonly class="form-control">
                                <ul v-if="isDropdownVisibleEstado" class="dropdown-options">
                                <li v-for="estado in estadosMexico" :key="estado" @click="seleccionar_estado(estado, $event)">
                                    {{ estado }}
                                </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row mb--30 mb_sm--20 align-items-end">
                        <div class="col-6">
                            <label class="form-label dark-text fw-light">
                                <abbr class="required" title="Obligatorio">*</abbr> ¿Cuál es tu fecha de nacimiento?
                            </label>
                            <input type="date" v-model="inscripcion.FECHA_NACIMIENTO" 
                            @input="validarEdad()" 
                            @click="abrirCalendario2005($event)"
                            name="birthdatePayment" 
                            id="fechaNacimiento"
                            class="form-control" 
                            min="1960-01-01"
                            max="<?php echo date('Y-m-d'); ?>">
                            <div v-if="edad_invalida" class="text-danger small mt-1" style="font-size: 1px;">
                                <p style="font-size: 14px">Debes ingresar tu edad real</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label dark-text fw-light">
                                <abbr class="required" title="Obligatorio">*</abbr> ¿Cuál es tu sexo?
                            </label>
                            <div class="custom-select" @click="toggleDropdown">
                                <input type="text" v-model="inscripcion.SEXO" name="sexoPayment" placeholder="Selecciona tu sexo" readonly class="form-control">
                                <ul v-if="isDropdownVisible" class="dropdown-options">
                                    <li @click="seleccionar_sexo('Masculino', $event)">Masculino</li>
                                    <li @click="seleccionar_sexo('Femenino', $event)">Femenino</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3 align-items-end">
                        <div class="col-6">
                            <label class="form-label dark-text fw-light">
                            ¿Cuántos alumnos tienes a tu cargo?</label>
                            <input type="number" v-model="inscripcion.NUM_ALUMNOS" name="alumnosPayment" class="form-control" placeholder="0" min="0" @input="validar_alumnos">
                        </div>
                    </div>
                    </form>
                    
                    <p class="mb--30 mb_sm--20">¿Ya tienes una cuenta? Inicia Sesión <a id="registro-link" style="color:#2196f3">aquí.</a></p>
                </div>
            </div>
            <?php } ?>
            <div class="col-lg-6 col-md-6 col-sm-12 col-12" style="background-color: #00adbb;">
                <div class="text-start mt--40 ml--40 mr--40 mt_sm--20 ml_sm--20 mr_sm--20" v-cloak>
                    <div>
                        <img src="<?= $ref_rel; ?>assets/images/logo/logo.jpg" class="img-fluid">
                    </div>

                    <p class="description mb-0 color-white w-100 fw-light" style="font-size:2rem;">Detalles de
                        orden: Curso</p>

                    <p class="display-one fw-bold mb-4 color-white" style="font-size: 2.4rem;">{{datos_curso.NOMBRE}}
                    </p>
                    <p class="description color-white mb-0 fw-normal" style="font-size: 2rem;" v-html="datos_curso.DESCRIPCION">
                    </p>
                    
                    <!-- Curso Teórico -->
                    <!-- COMENTADO: Opción de curso teórico eliminada del frontend
                    <div class="pt-5 pb-1 px-5 border mb-3 border-black rounded rounded-lg" style="background-color: white; border: 1px solid black;">
                        <div class="d-flex align-content-around">
                            <input type="radio" class="form-check-input" id="teorico" name="tipoCurso" @change="seleccionarTipoCurso('teorico')">
                            <label class="form-label fs-1 mb-2" for="teorico"><strong>Curso teórico</strong></label>
                            <span class="ms-auto text-success fs-1">MXN ${{inscripcion.precio_teorico}}</span>
                        </div>
                        <ul>
                            Incluye:
                            <li>Acceso completo a los 7 módulos teóricos</li>
                            <li>Actividades SER (Autoreflexión)</li>
                        </ul>
                    </div>
                    -->
                                
                    <!-- Curso Completo -->
                    <div class="pt-5 pb-1 px-5 border border-black rounded rounded-lg" style="background-color: white; border: 1px solid black;">
                        <div class="d-flex align-content-around">
                            <input type="radio" class="form-check-input" id="completo" name="tipoCurso" @change="seleccionarTipoCurso('completo')" checked>
                            <label class="form-label fs-1 mb-2" for="completo"><strong>Curso completo</strong></label>
                            <span class="ms-auto text-success fs-1">MXN ${{inscripcion.precio_completo}}</span>
                        </div>
                        <ul>
                            Incluye:
                            <li>Todos los módulos teóricos</li>  
                            <li>Aplica lo aprendido con ejercicios prácticos en "SER", "ENSEÑAR" Y "LIDERAR"</li>
                            <li>Herramientas para fortalecer el vínculo emocional en el Aula</li>
                            <li>Ejercicios prácticos para trabajar contigo y con tus estudiantes</li>
                        </ul>
                    </div>
                    <div class="pt-4 pb-4">
                                
                    </div>
                    
                    <p class="fw-bold mb-4 color-white" style="font-size: 2.4rem;">Método de Pago:</p>
                    <div class="d-flex justify-content-around mb--20 mb_sm--10">
                        <button @click="changePayment('mercado_pago')" class="btnPayment"
                            v-bind:class="{'selected': paymentSelected=='mercado_pago'}">
                            <img src="<?= $ref_rel; ?>assets/images/payment/mercado-pago.png" class="img-fluid"
                                alt="Mercado Pago Logo">
                        </button>
                    </div>
                    
                    <label class="form-label color-white fw-light" style="font-size: 1.8rem;">¿Tienes un cupón de descuento?</label>
                    <div class="input-group mb-3 input-group-lg" style="display: flex; align-items: stretch;">
                        <input type="text" class="form-control dark-text fw-normal inscripcionInput"
                            placeholder="Código de descuento" aria-label="Código de descuento" style="font-size:1.8rem"
                            aria-describedby="btnCanjear" v-model="cupon.NOMBRE">
                        <button class="btnCanjear" type="button" id="btnCanjear" @click="buscar_cupon()">Canjear</button>
                    </div>

                   <h4 class="text-white">Total: MXN ${{inscripcion.precio_total }}</h4>
                   
                    <!-- FORMULARIO PARA USUARIOS LOGUEADOS -->
                    <form method="POST" id="formLogged" class="d-none">
                        <input type="hidden" v-model="inscripcion.tipo_curso" name="precioPagar">
                        <input type="hidden" v-model="cupon_json_string" name="cuponID">
                        <input type="hidden" v-model="id_cupon" name="idCUPON">
                    </form>                    
                    
                    <a v-if="!user_logged"><button class="btnComprar" form="formPayment" type="submit" name="loginPayment" value="login">Comprar</button></a>
                    <a v-else><button form="formLogged" class="btnComprar" type="submit" name="paymentWOForm" value="login">Comprar</button></a>
                </div>
            </div>
        </div>
    </div>
    
</section>