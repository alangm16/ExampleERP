<?php 
require "../../functions/apiserver.php";
$validart = $_REQUEST["t"];
$token = "c1e9832c62e1704cf7ea7c408e633efd367";
if($validart)
{
  $opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
  ];
  $context = stream_context_create($opts);
  $response = file_get_contents($global_apiserver.'/public/usuarios/getbytoken/usuario/publico/?t='.$validart, false, $context);    
  $usuario = json_decode($response);

    if($usuario!=null){
        if( $usuario->response == "success" ){

        }
        else{
        $mensaje_error = $usuario->message;          
        }
    }
    else{
        $mensaje_error = "Acceso incorrecto, error no controlado";
    }
}
else{
?>
    <script type="text/javascript"> Swal.fire("Atención", "Tú código ya no es válido", "error");</script>
<?php }?>

<?php if($mensaje_error != ""): ?>
  <script type="text/javascript"> Swal.fire("Atención", "<?php echo $mensaje_error; ?>", "error");</script>
<?php endif;?>

<style>
.invalid-feedback {
  display: block !important; 
  width: 100%;
  margin-top: 0.25rem;
  font-size: 1.5rem;
  color:rgb(252, 218, 125); 
}
.valid-feedback {
  display: none; 
  width: 100%;
  margin-top: 0.25rem;
  font-size: 1.5rem;
  color:rgb(252, 218, 125); 
}

.toggle-password {
    position: absolute;
    right: 10px;
    top: 50%;
}


</style>

<div class="rbt-slider-main-wrapper position-relative" id="vue-course">
        <!-- Start Banner Area  -->
        <div class="swiper rbt-banner-activation rbt-slider-animation rbt-arrow-between">
            <div class="swiper-wrapper">
                <!-- Start Single Banner  -->
                <div class="swiper-slide">
                    <div style="margin-top:0;" class="rbt-banner-area rbt-banner-6 variation-03 bg_image bg_image--17" data-gradient-overlay="5">
                        <div class="wrapper w-100">
                            <div class="container">
                                <div class="row align-items-center">
                                    <div class="col-lg-12">
                                        <div class="inner text-center" style="align-items: center;">
                                        <!-- <form> -->
                                            <h2 style="color: #F89D35;">Asignar contraseña</h2>     
                                            <div>                                       
                                                <div style="position: relative; display: inline-block;">
                                                    <input :type="mostrar_password ? 'text' : 'password'" class="formInput mt-5" placeholder="Contraseña" id="user-password" v-model="pass" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF; padding-right: 40px;">
                                                    <!-- <i :class="mostrarPassword ? 'fas fa-eye-slash' : 'fas fa-eye'" class="fa fa-eye toggle-password" @click="togglePassword('password')"></i> -->
                                                    <i :class="icono_password" class="fa toggle-password" @click="togglePassword('password')"></i>
                                                </div>
                                                <div class="invalid-feedback" id="valida-mayuscula">Al menos una letra mayúscula</div>
                                                <div class="invalid-feedback" id="valida-numero">Al menos un número</div>
                                                <div class="invalid-feedback" id="valida-longitud">Al menos 8 letras de longitud</div>
                                            </div>
                                            <div>
                                                <div style="position: relative; display: inline-block;">
                                                    <input :type="mostrar_password_confirm ? 'text' : 'password'" class="formInput mt-5" placeholder="Repite tu contraseña" id="confirma-password" v-model="pass2" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF; padding-right: 40px;">
                                                    <!-- <i :class="mostrarPasswordConfirm ? 'fas fa-eye-slash' : 'fas fa-eye'" class="fa fa-eye toggle-password" @click="togglePassword('confirm')"></i> -->
                                                    <i :class="icono_password_confirm" class="fa toggle-password" @click="togglePassword('confirm')"></i>
                                                </div>
                                                <div class="invalid-feedback" id="valida-pass">Las contraseñas deben coincidir</div>
                                            </div>

                                            <div style="margin-top: 25px;">
                                                <div style="position: relative; display: inline-block; width: 260px;">
                                                    <button class="bottom4" style="color: white; width:100%" @click="reestablecer()" :disabled="!validPass || !checkPass" :style="{ backgroundColor: (!validPass || !checkPass) ? '#ffbc6f' : '#F89D35' }">Asignar contraseña</button>
                                                </div>
                                            </div> 
                                        <!-- </form> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Single Banner  -->


            </div>

            <div class="rbt-swiper-arrow rbt-arrow-left">
                <div class="custom-overfolow">
                    <i class="rbt-icon feather-arrow-left"></i>
                    <i class="rbt-icon-top feather-arrow-left"></i>
                </div>
            </div>

            <div class="rbt-swiper-arrow rbt-arrow-right">
                <div class="custom-overfolow">
                    <i class="rbt-icon feather-arrow-right"></i>
                    <i class="rbt-icon-top feather-arrow-right"></i>
                </div>
            </div>

        </div>

        <div class="swiper rbt-swiper-thumb rbtmySwiperThumb">
            
        </div>
        <!-- End Banner Area  -->
    </div>

<script type="text/javascript">
  <?php
  echo "var token_email = '" . $validart . "'; ";
   echo "var global_apiserver = '" . $global_apiserver . "'; ";
    echo "var token = '" . $token . "'; ";
  ?>
</script>