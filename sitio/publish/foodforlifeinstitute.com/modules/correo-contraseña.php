<script src="../../functions/sweetalert2.all.js"></script>
  <script src="https://demo.clevercloudapp.com/sitio/functions/angular.min.js"></script>
  <script src="https://demo.clevercloudapp.com/sitio/functions/angular-app.js"></script>
  <?php
  require "../../functions/apiserver.php";
  $token="8878cbce19174eec416685e1fbb147cb";
  ?>
<div ng-controller="correo_contrasenia_controller" ng-init="init();">

<section class="contact section-padding" >
  <div class="container">
    <div class="row align-items-center justify-content-center">
      <div class="col-lg-7 col-xl-7">
        <div class="section-heading center-heading">
          <!--<span class="subheading">contact</span>-->
          <h3>Envío de correo para reestablecer contraseña</h3>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-4">
        <form class="contact__form form-row " id="contactForm">
           <div class="col-lg-12">
             <div class="form-group">
               <input type="text" ng-model="correo" id="correo" name="correo" class="form-control" placeholder="Correo">
             </div>
           </div>                       
         <div class="col-lg-12 d-flex justify-content-center">
           <div class="mt-4 ">
             <button ng-click="verificar()"name="login" value="login" class="btn btn-main" type="submit">Envío de correo</button>
           </div>
         </div>
       </form> 
     </div>
   </div>
 </div>
</section>
</div>
<script type="text/javascript">
  <?php
   echo "var global_apiserver = '" . $global_apiserver . "'; ";
    echo "var token = '" . $token . "'; ";
  ?>
</script>