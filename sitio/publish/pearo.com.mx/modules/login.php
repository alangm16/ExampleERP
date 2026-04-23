<?php
session_start();

if ($_REQUEST["logout"] == "true") {
    session_unset();
    session_destroy();
    echo '<script> window.location = "./login";</script>';
}
 if (isset($_REQUEST["login"])) {
    $email = $_REQUEST["email"];
    $password = $_REQUEST["pass"];
    $mensaje_error = "";
    $_SESSION["token"] = $token;
   
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$_SESSION["token"]." \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver.'/public/usuarios/login/usuarios/publicos/?email='.$email.'&pass='.$password, false, $context);
    $usuario = json_decode($response);
    $id_usuario = $usuario ->data->ID_USUARIO;
    $permisos= file_get_contents($global_apiserver.'/public/pearo/permisos_usuario/?ID_EMPLEADO='.$id_usuario, false, $context);
    $permisos = json_decode($permisos);
    $id_empleado_sesion= file_get_contents($global_apiserver.'/public/pearo/id_empleado/?id_usuario_publico='.$id_usuario, false, $context);
    $id_empleado_sesion = json_decode($id_empleado_sesion);
  if($usuario!=null){
    if( $usuario->response == "success" ){
        $_SESSION["logged_in"] = "true";
        $_SESSION["usuario"] = $usuario->data;
        $_SESSION["sesion"] = $usuario->data->HASH;
        $_SESSION["ID"] = $id_usuario;
        $_SESSION["permisos"] = $permisos;
        //$email=$usuario->data->EMAIL;
        //var_dump($_SESSION);
        if($permisos == 'administrador'){
            //echo '<script> window.location = "./portafolio";</script>';
            echo '<script> window.location = "./perfilEmpleado&id_empleado='.$id_empleado_sesion.'";</script>';
        }else if($permisos == 'empleado'){
            //echo '<script> window.location = "./portafolio";</script>';
            echo '<script> window.location = "./perfilEmpleado&id_empleado='.$id_empleado_sesion.'";</script>';
        }else if ($permisos == 'cliente'){
            //var_dump("2");
            echo '<script> window.location = "./perfilEmpleado&id_empleado='.$id_empleado_sesion.'";</script>';
        } else if ($permisos == 'usuario'){
            echo '<script> window.location = "./perfilEmpleado&id_empleado='.$id_empleado_sesion.'";</script>';
        }
       // echo '<script> window.location = "./inicio";</script>';
    }
    else{
        $mensaje_error = $usuario->message;    
       // var_dump($mensaje_error);
    }
  }
  else{
    $mensaje_error = "Acceso incorrecto, error no controlado";
  } 
}
?>
<section class="relative pb-20">
                <div class="hidden lg:block absolute inset-0 w-1/2 ml-auto">
                    <div class="flex items-center h-full wow animate__animated animate__fadeIn animated" data-wow-delay=".1s">
                        <img class="lg:max-w-lg mx-auto" src="assets/imgs/illustrations/space.svg" alt="">
                    </div>
                </div>
                <div class="container">
                    <div class="relative flex flex-wrap pt-12">
                        <div class="lg:flex lg:flex-col w-full lg:w-1/2 py-6 lg:pr-20">
                            <div class="w-full max-w-lg mx-auto lg:mx-0 my-auto wow animate__animated animate__fadeIn animated" data-wow-delay=".3s">
                                <span class="text-sm text-blueGray-400">Inicia sesión</span>
                                <h4 class="mb-6 text-3xl">Únete a nuestra comunidad</h4>
                                <form id="contactForm" method="POST">
                                <div class="flex mb-4 px-4 bg-blueGray-50 rounded border border-gray-200">
                              
                                    <input class="w-full py-4 text-xs placeholder-blueGray-400 font-semibold leading-none bg-blueGray-50 outline-none" type="email" id="email" name="email" placeholder="name@email.com">
                                    <svg class="h-6 w-6 ml-4 my-auto text-blueGray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                                    </svg>
                                </div>
                                <div class="flex mb-6 px-4 bg-blueGray-50 rounded border border-gray-200">
                                    <input class="w-full py-4 text-xs placeholder-blueGray-400 font-semibold leading-none bg-blueGray-50 outline-none" type="password" id="pass" name="pass" placeholder="Enter your password">
                                    <!--<button class="ml-4">-->
                                        <svg class="h-6 w-6 my-auto text-blueGray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    <!--</button>-->
                                </div>
                                <!-- <div class="float-left mb-6 wow animate__animated animate__fadeIn animated" data-wow-delay=".1s">
                                    <label class="inline-flex text-xs">
                                        <input type="checkbox" class="form-checkbox" checked="">
                                        <span class="ml-2">I agree to <a class="underline hover:text-blueGray-500" href="#">Police privacy</a> and <a class="underline hover:text-blueGray-500" href="#">Terms of Use</a></span>
                                    </label>
                                </div> -->
                                <button name="login" value="login"  type="submit" class="transition duration-300 ease-in-out transform hover:-translate-y-1 block w-full p-4 text-center text-xs text-white font-semibold leading-none bg-button rounded" >Iniciar</button>
                                </form> 
                             <!--    <p class="my-6 text-xs text-blueGray-400 text-center font-semibold">or continue with</p> -->
                                <!-- <button class="transition duration-300 ease-in-out transform hover:-translate-y-1 flex items-center w-full px-4 py-3 mb-2 text-xs text-blueGray-500 font-semibold leading-none border border-gray-200 hover:bg-blueGray-50 rounded" href="#">
                                    <img class="h-6 pr-10" src="assets/imgs/logos/facebook-sign.svg">
                                    <span>Sign In with Facebook</span>
                                </button> -->
                               <!--  <button class="transition duration-300 ease-in-out transform hover:-translate-y-1 flex items-center px-4 py-3 w-full text-xs text-blueGray-500 font-semibold leading-none border border-gray-200 hover:bg-blueGray-50 rounded" href="#">
                                    <img class="h-6 pr-10" src="assets/imgs/logos/google-sign.svg">
                                    <span>Sign In with Google</span>
                                </button> -->
                            </div>

                            <div class="w-full mt-12 mx-auto text-center">
                                <p>Don't Have an Account? <a class="inline-block text-xs color-a-lilac font-semibold leading-none wow animate__animated animate__fadeIn animated" data-wow-delay=".1s" href="signup.html">Sign Up now</a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
               if($mensaje_error != ""): ?>
                <script type="text/javascript">                    
                     Swal.fire({
                                title: "Atención!",
                                text: "<?php echo $mensaje_error; ?>",
                                icon: "error",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                     window.location = "./login";
                                }else{
                                }
                            })
                 </script>
              <?php endif; ?>
            </section>

<style>
    .login{
        display: none;
    }

    .logout{
        display: none;
    }
</style>