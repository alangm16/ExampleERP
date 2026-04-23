<?php
//require "../../functions/apiserver.php";
//require "validar_sesion.php";
session_start();
$token = "8878cbce19174eec416685e1fbb147cb";
$permalink = @$_REQUEST["permalink"];
$opts = [
  "http" => [
    "method" => "GET",
    "header" => "token: " . $token . " \r\n"
  ]
];

if (empty($_SESSION["logged_in"])) {
    // Permitir acceso solo si hay permalink
    if (!isset($_REQUEST["permalink"])) {
        echo '<script> window.location = "../inicio";</script>';
        die();
    }
}

$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/cursos/curso_permalink_temario/?permalink=' . $permalink, false, $context);
$curso = json_decode($response);

// var_dump($global_public_repo);
// var_dump($curso);
if (isset($_REQUEST['id'])) {
  echo "<script type='text/javascript'> var id_curso_pago = '" . $_REQUEST['id'] . "'; </script>";
} else {
  echo "<script type='text/javascript'> var id_curso_pago = 0; </script>";
}
?>

<!-- Hotjar Tracking Code -->
<script>
  (function (h, o, t, j, a, r)
  {
    h.hj = h.hj || function () { (h.hj.q = h.hj.q || []).push(arguments) };
    h._hjSettings = { hjid: 2974831, hjsv: 6 };
    a = o.getElementsByTagName('head')[0];
    r = o.createElement('script'); r.async = 1;
    r.src = t + h._hjSettings.hjid + j + h._hjSettings.hjsv;
    a.appendChild(r);
  })(window, document, 'https://static.hotjar.com/c/hotjar-', '.js?sv=');
</script>

<script type="text/javascript">
  <?php
  $usuario = isset($_SESSION['logged_in']) ? $_SESSION["usuario"]->EMAIL : '';
  echo "var permalink = '" . $permalink . "'; ";
  echo "var curso = '" . $curso->ID . "'; ";
  echo "var global_apiserver = '" . $global_apiserver . "'; ";
  echo "var curso = '" . $curso->NOMBRE . "'; ";
  echo "var usuario = '" . $usuario . "'; ";
  ?>
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.getElementById("togglePass");
  const input = document.getElementById("pass");

  if (toggle && input) {
    toggle.addEventListener("click", function () {
      const icon = this.querySelector("i");
      input.type = input.type === "password" ? "text" : "password";

      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    });
  }
});
</script>

<style>
.btn-login-redirect{background:#6a7867 !important;border-color:#6a7867 !important;color:#fff !important;border-radius:32px}
.btn-login-redirect:hover,.btn-login-redirect:focus{background:#5d6b5b !important;border-color:#5d6b5b !important;color:#fff !important;box-shadow:none !important}
.btn-login-redirect:active,.btn-login-redirect:focus:active,.btn-login-redirect:active:focus{background:#4f5c4e !important;border-color:#4f5c4e !important;color:#fff !important;box-shadow:none !important}
</style>

<div id="vue-content" class="compra-curso-vista">
  <section class="page-wrapper">
    <div class="container">

      <h2 class="text-center mb-2">Finalizar Compra</h2>
      <p class="text-center mb-3">Completa tu información para acceder al curso</p>

      <div class="d-flex justify-content-center mb-4">
        <div class="btn-group btn-switch-group" role="group"
          style="max-width: 900px; width: 100%; border-radius: 7rem; overflow: visible;">
          <a class="btn btn-switch-left" :class="{ active: tab_seleccionada === 1 }" @click="cambiarTab(1)">
            <i class="fa fa-user me-2"></i> Datos de la compra
          </a>
          <a class="btn btn-switch-right" :class="{ active: tab_seleccionada === 2 }" @click="cambiarTab(2)">
            <i class="fa fa-credit-card me-2"></i> Revisión de la compra
          </a>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="row">

            <div class="col-md-7">
              <div class="card p-4 mb-4">
                <h5 class="text-btn-color">Datos de la compra</h5>
                <p class="text-muted mb-4"><?= $curso->NOMBRE ?></p>

                <?php if(empty($_SESSION["logged_in"])): ?>
                <div class="mb-3">
                  <a href="<?= $ref_rel . 'login?' . http_build_query(['redirect' => 'compra-curso', 'permalink' => $permalink]) ?>" class="btn btn-login-redirect w-100">
                    Ya tengo cuenta, iniciar sesión
                  </a>
                </div>
                <?php endif; ?>

                <div class="mb-3">
                  <label class="form-label">Nombre</label>
                  <input type="text" id="nombre" class="form-control" v-model="nombre" placeholder="Introduce tu nombre" required :disabled="logueado" pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$" title="Solo letras y espacios permitidos">
                </div>

                <div class="mb-3">
                  <label class="form-label">Apellidos</label>
                  <input type="text" id="apellidos" class="form-control" v-model="apellidos" 
                         :placeholder="logueado ? (apellidos ? apellidos : 'Sin apellidos registrados') : 'Introduce tus apellidos'" 
                         :disabled="logueado" pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$" title="Solo letras y espacios permitidos">
                </div>

                <div class="mb-3">
                  <label class="form-label">Correo</label>
                  <input type="email" id="email" class="form-control" v-model="email" placeholder="Introduce un correo" @blur="validar_compra_repetida" :disabled="logueado_email">
                </div>

                <div class="mb-3" v-if="!logueado">
                  <label class="form-label" style="text-transform: none;">Cree una contraseña</label>
                  <div class="position-relative">
                    <input type="password" id="pass" class="form-control" v-model="password" placeholder="Introduce una contraseña" required pattern="^(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{7,}$" title="La contraseña debe tener al menos 7 caracteres, 1 letra mayúscula y 1 número">
                    <span id="togglePass" class="togg-pass">
                      <i class="fa-solid fa-eye"></i>
                    </span>
                  </div>
                </div>

                <div class="position-relative mb-3">
                  <label class="form-label">Teléfono</label>
                  <input type="tel" id="telefono" class="form-control" v-model="telefono" placeholder="Introduce un numero telefonico" required :disabled="logueado" pattern="^\d{10,15}$" title="Solo números, entre 10 y 15 dígitos" inputmode="numeric">
                </div>

                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" v-model="terminos" id="chkTerminos" required>
                  <label class="form-check-label" for="chkTerminos">Acepto Términos Y Condiciones</label>
                </div>

                <small><a href="./editar-usuario" v-if="logueado">Modifica tus datos si hay algún error</a></small>
              </div>
            </div>

            <div class="col-md-5">
              <div class="card p-4">
                <h5 class="text-btn-color">Total</h5>
                <p class="text-muted">Si tienes un cupón por favor aplícalo ahora.</p>

                <div class="mb-3">
                  <input v-model="cupon.NOMBRE" :disabled="cupon.VALIDAR === true" type="text" class="form-control"
                    placeholder="Código de cupón" style="text-transform:uppercase">
                  <span v-if="response_cupon.response === 'warning'"
                    class="text-warning">{{response_cupon.message}}</span>
                  <span v-if="cupon.VALIDAR === true" class="form-text text-muted">Cupón: {{cupon.CUPON}}
                    aplicado</span>
                  <span v-if="cupon.VALIDAR === false && !response_cupon.response" class="text-danger">Cupón no válido,
                    {{cupon.TEXTO}}</span>
                </div>

                <button type="button" class="btn btn-outline-success w-100 mb-4 btn-apply-coupon"
                  @click="buscar_cupon()" :disabled="cupon.VALIDAR === true">
                  Aplicar Cupón
                </button>

                <ul class="list-group list-group-flush mb-3">
                  <li v-if="precio.PRECIO_INFLADO && precio.PORCENTAJE_DESCUENTO > 0" class="list-group-item d-flex justify-content-between align-items-center">
                    Subtotal (precio de lista)
                    <strong><span class="text-btn-color text-muted text-decoration-line-through">${{formatPrice(precio.PRECIO_INFLADO)}}</span></strong>
                  </li>
                  <li v-if="precio.PORCENTAJE_DESCUENTO > 0" class="list-group-item d-flex justify-content-between align-items-center">
                    Descuento
                    <strong><span class="text-btn-color">{{precio.PORCENTAJE_DESCUENTO}}%</span></strong>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    Subtotal
                    <strong><span v-if="costo" class="text-btn-color">{{costo}}</span></strong>
                  </li>
                  <li v-if="precio.porcentaje && precio.porcentaje > 0" class="list-group-item d-flex justify-content-between align-items-center">
                    Descuento cupón
                    <strong><span class="text-btn-color">-${{formatPrice(precio.porcentaje)}}</span></strong>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    <strong class="text-btn-color">Total</strong>
                    <strong><span v-if="precio.TOTAL !=''" class="text-btn-color">${{formatPrice(precio.TOTAL)}}</span></strong>
                  </li>
                </ul>
                <button class="btn btn-success w-100 btn-next" @click="validacion_campos">Siguiente</button>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </section>
</div>