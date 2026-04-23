<?php
    require '../../functions/apicalls.php';  
    session_start();
    $token = '79e9f88b3e011e791d357b7a51809bfbc04';
   
    if ($_REQUEST["logout"] == "true") {
      session_unset();
      session_destroy();
      header("Location: ./");
    } 
    if($_SESSION["logged_in"] == "true"){
      echo '<script> window.location = "./inicio";</script>';
  }
    if (isset($_REQUEST["login"])) {
      $email = $_REQUEST["email"];
      $password = $_REQUEST["pass"];
      $mensaje_error = "";
      $_SESSION["token"] = $token;
     // var_dump($_SESSION["token"]);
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
      if($usuario!=null){
        if( $usuario->response == "success" ){
            $_SESSION["logged_in"] = "true";
            $_SESSION["email"] = $usuario->data->EMAIL;
            $_SESSION["nombre"] = $usuario->data->NOMBRE;
            $_SESSION["sesion"] = $usuario->data->HASH;
            //var_dump($_SESSION);
           echo '<script> window.location = "./inicio";</script>';
        }
        else{
          $mensaje_error = $usuario->message;     
          echo '<script language="javascript">alert("Error de autentificación: ' . $mensaje_error . '");</script>';     
          
        }
      }
      else{
        $mensaje_error = "Acceso incorrecto, error no controlado";
      }
    }
	  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Consultoría</title>
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="shortcut icon" href="assets/images/LOGOLEConsultores.svg" type="assets/images/x-icon">
</head>
<body>
    <div>
   <!--  <h2>LE Consultores</h2> -->
<div class="container" id="container">
	<div class="form-container sign-in-container">
        <img class="logo" src="assets/images/LOGOLEConsultores-1.png">
		<form  method="POST">
			<h3>Inicia Sesión</h3>
			<span>Ingresa tu correo y contraseña</span>
			<input type="email" placeholder="Email"  id="email" name="email" required />
			<input type="password" placeholder="Password" id="pass" name="pass" required />
			<a href="#">¿No recuerdas la contraseña?</a>
			<button  name="login" value="login"  type="submit">Iniciar Sesión</button>
		</form>
	</div>
	<div class="overlay-container">
		<div class="overlay">
			<div class="overlay-panel overlay-left">
				<h1>Bienvenido!</h1>
                <p>Por favor inicia sesión para continuar</p>
				<!-- <p>To keep connected with us please login with your personal info</p> -->
				<!-- <button class="ghost" id="signIn">Sign In</button> -->
			</div>
			<div class="overlay-panel overlay-right">
				<h1>Bienvenido!</h1>
                <p>Por favor inicia sesión para continuar</p>
				<!-- <button class="ghost" id="signUp">Sign Up</button> -->
			</div>
		</div>
	</div>
</div>

    </div>
</body>
</html>