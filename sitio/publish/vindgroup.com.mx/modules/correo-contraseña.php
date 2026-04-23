<style>
.page_header_wrapper{
  height: 0px !important;
}
.page_copyright{
  height: 0px !important;
}
.copyright{
  height: 0px !important;
  display: none !important;
}
.recuperar{
  display: grid !important;
}
.recuinput{
  font-size: 16px !important;
    font-weight: normal !important;
    background: rgba(57, 57, 57, 0.07) !important;
    margin: 12.5px 0 !important;
    height: 68px !important;
    border: none !important;
    padding: 0 30px !important;
    border-radius: 10px !important;
}
.login .container h1 {
    margin-top: 200px !important;
    font-size: 35px !important;
    font-weight: bolder !important;
}
</style>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>vindgroup</title>
  <link rel="stylesheet" href="assets/css/vindgroup-login.css">
  <link rel="stylesheet" href="assets/css/animations.css">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
<!-- 	<link rel="stylesheet" href="assets/css/main.css" id="color-switcher-link"> -->
	<link rel="stylesheet" href="assets/css/animations.css">
	<link rel="stylesheet" href="assets/css/fonts.css">
	<script src="assets/js/vendor/modernizr-2.6.2.min.js"></script>
  <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
</head>
<body>
<div class="preloader">
        <div class="preloader_image"></div>
    </div>
<div class="parent clearfix" id="vue-content">
    <div class="bg-illustration">
      <!-- <img src="https://i.ibb.co/Pcg0Pk1/logo.png" alt="logo"> -->
    </div>
    
    <div class="login">
      <div class="container">
        <h1>Recuperar <br> contraseña</h1>    
        <div class="login-form">
          <div class="recuperar">
                <label for="password1">Email:</label>
                <input class="recuinput" type="text" placeholder="e-mail" v-model="correo">
                <div style="text-align: right;">
                  <button class="btn btn-primary" @click="recuperar()">Recuperar</button>
                </div>
          </div>
        </div>    
      </div>
      </div>
  </div>
  <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/compressed.js"></script>
  <script src="assets/js/main.js"></script>
  <script type="text/javascript">
  <?php
  echo "var global_apiserver = '" . $global_apiserver . "'; ";
  echo "var token = '" . $token . "'; ";
  ?>
</script>
</body>
</html>