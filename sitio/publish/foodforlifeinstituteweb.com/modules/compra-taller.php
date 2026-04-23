<?php
require "../../functions/apiserver.php";
//require "validar_sesion.php";
session_start();
//var_dump($_SESSION);
$token = "8878cbce19174eec416685e1fbb147cb";
$permalink = @$_REQUEST["permalink"];

$fecha = $_REQUEST["fecha"];

$opts = [
  "http" => [
    "method" => "GET",
    "header" =>
      "token: " . $token . " \r\n"
  ]
];

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != "true") 
{
    // Permitir acceso solo si hay permalink
    if (!isset($_REQUEST["permalink"])) 
    {
        echo '<script> window.location = "../inicio";</script>';
        die();
    }
}

//id del congreso
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/webinars/congreso/fases/', false, $context);
$id_congreso = json_decode($response, true)["data"]["ID_CATEGORIA"];

$curso = get_webinars_webinar($token, $permalink);
// Debug: Verificar que se obtuvieron los datos del curso
if (!$curso || !isset($curso['ID'])) {
    echo '<script>console.error("Error: No se pudo obtener los datos del curso");</script>';
    die('Error: No se pudo obtener los datos del curso');
}
echo '<script>console.log("Curso obtenido:", ' . json_encode($curso) . ');</script>';

if ($curso['ID_CATEGORIA'] != 2 && $curso['ID_CATEGORIA'] != $id_congreso) {
  echo '<script>window.location = "../curso/' . $permalink . '";</script>';
}

if ($curso['MODALIDAD_ASISTENCIA'] == "ambos") {
  echo '<script>var modalidad_defecto = "zoom"</script>';
} else {
  echo '<script>var modalidad_defecto = "' . $curso['MODALIDAD_ASISTENCIA'] . '"</script>';
}

if(isset($_REQUEST['id']))
{
  echo "<script type='text/javascript'> var id_webinar_pago = '" . $_REQUEST['id'] . "'; </script>";
}
else
{
  echo "<script type='text/javascript'> var id_webinar_pago = 0; </script>";
}

echo "<script type='text/javascript'>var id_fecha = " . (!empty($fecha) ? $fecha : "null") . ";</script>";
?>

<!-- Hotjar -->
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
  echo "var webinar = '" . $curso['ID'] . "'; ";
  echo "var global_apiserver = '" . $global_apiserver . "'; ";
  echo "var curso = '" . $curso['NOMBRE'] . "'; ";
  echo "var usuario = '" . $usuario . "'; ";
  echo "console.log('Variables inicializadas - webinar:', webinar, 'global_apiserver:', global_apiserver);";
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

<div id="vue-content" class="pb-5 compra-taller-vista">
  <section class="page-wrapper">
    <div class="container">
      <h2 class="text-center mb-3">Finalizar Compra</h2>
      <p class="text-center mb-5">Completa tu información para acceder al taller</p>

      <div class="d-flex justify-content-center mb-4">
        <div class="btn-group btn-switch-group" role="group">
          <a class="btn btn-switch-left" :class="{ active: tab_seleccionada === 1 }" @click="tab_seleccionada = 1">
            <i class="fa fa-user me-2"></i> Datos de la compra
          </a>
          <a class="btn btn-switch-right" :class="{ active: tab_seleccionada === 2 }" @click="tab_seleccionada = 2">
            <i class="fa fa-credit-card me-2"></i> Revisión de la compra
          </a>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="row">

            <!-- IZQUIERDA -->
            <div class="col-md-7">
              <div class="card p-4 mb-4">
                <h5 class="text-btn-color">Datos de la compra</h5>
                <p class="text-muted mb-4"><?= $curso['NOMBRE'] ?></p>

                <?php if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != "true"): ?>
                <div class="mb-3">
                  <a href="<?= $ref_rel . 'aula/login?' . http_build_query(['redirect' => 'compra-taller', 'permalink' => $permalink]) ?>" class="btn btn-login-redirect w-100">
                    Ya tengo cuenta, iniciar sesión
                  </a>
                </div>
                <?php endif; ?>

                <div class="mb-3">
                  <label class="form-label">Fecha</label>
                  <div v-if="fechas.length > 0">
                    <select class="form-control" v-model="fecha" @change="obtener_precio()" :disabled="fechas.length <= 1" autocomplete="off">
                      <option value="" disabled>Selecciona una fecha</option>
                      <option v-for="fec in fechas" :value="fec.ID">{{ fec.FECHA_INICIO }}{{ esFechaVencida(fec.FECHA_INICIO) ? ' (Vencida)' : '' }}</option>
                    </select>
                    <div v-if="fecha" class="mt-2">
                      <small class="text-success">
                        <i class="fa fa-check-circle me-1"></i>Fecha seleccionada correctamente
                      </small>
                    </div>
                  </div>
                  <div v-else class="alert alert-warning" role="alert">
                    <i class="fa fa-exclamation-triangle me-2"></i>
                    <strong>Sin fechas disponibles</strong><br>
                    <small class="text-muted">Por el momento no hay fechas programadas para este taller. Contacta con nosotros para más información.</small>
                  </div>
                </div>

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
                  <label class="form-label">Crea una contraseña</label>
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
                  <label class="form-check-label" for="chkTerminos">Acepto Términos y Condiciones</label>
                </div>

                <small><a href="./editar-usuario?compra-taller=<?= $permalink ?>" v-if="logueado">Modifica tus datos si hay algún error</a></small>
              </div>
            </div>

            <!-- DERECHA -->
            <div class="col-md-5">
              <div class="card p-4">
                <h5 class="text-btn-color">Total</h5>
                <p class="text-muted">
                  <?= $curso["MODALIDAD_ASISTENCIA"] == "zoom" ? "Este taller es en línea" : ($curso["MODALIDAD_ASISTENCIA"] == "presencial" ? "Este taller es presencial" : "Selecciona la modalidad de asistencia") ?>
                </p>

                <?php if ($curso['MODALIDAD_ASISTENCIA'] == "ambos"): ?>
                  <div class="mb-3">
                    <div class="form-check">
                      <input class="form-check-input" type="radio" value="zoom" v-model="modalidad_seleccionada"
                        id="zoom">
                      <label class="form-check-label" for="zoom">Zoom</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" type="radio" value="presencial" v-model="modalidad_seleccionada"
                        id="presencial">
                      <label class="form-check-label" for="presencial">Presencial</label>
                    </div>
                  </div>
                <?php endif; ?>

                <div class="mb-3">
                  <input v-model="cupon.NOMBRE" :disabled="cupon.VALIDAR === true" type="text" class="form-control"
                    placeholder="Código de cupón" style="text-transform:uppercase">
                  <span v-if="response_cupon.response === 'warning'" class="text-warning">{{ response_cupon.message
                    }}</span>
                  <span v-if="cupon.VALIDAR === true" class="form-text text-muted">Cupón: {{ cupon.CUPON }}
                    aplicado</span>
                  <span v-if="cupon.VALIDAR === false && !response_cupon.response" class="text-danger">Cupón no válido,
                    {{ cupon.TEXTO }}</span>
                </div>

                <button type="button" class="btn btn-outline-success w-100 mb-4" @click="buscar_cupon()"
                  :disabled="cupon.VALIDAR === true">
                  Aplicar Cupón
                </button>

                <ul class="list-group list-group-flush mb-3">
                  <li v-if="precio.PRECIO_INFLADO && precio.PORCENTAJE_DESCUENTO > 0" class="list-group-item d-flex justify-content-between align-items-center">
                    Subtotal (precio de lista)
                    <strong class="text-btn-color text-muted text-decoration-line-through">${{ formatPrice(precio.PRECIO_INFLADO) }}</strong>
                  </li>
                  <li v-if="precio.PORCENTAJE_DESCUENTO > 0" class="list-group-item d-flex justify-content-between align-items-center">
                    Descuento
                    <strong class="text-btn-color">{{ precio.PORCENTAJE_DESCUENTO }}%</strong>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    Subtotal <strong class="text-btn-color">{{ costo }}</strong>
                  </li>
                  <li v-if="precio.porcentaje && precio.porcentaje > 0" class="list-group-item d-flex justify-content-between align-items-center">
                    Descuento cupón
                    <strong class="text-btn-color">-${{ formatPrice(precio.porcentaje) }}</strong>
                  </li>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    Total <strong class="text-btn-color">${{ formatPrice(precio.TOTAL) }}</strong>
                  </li>
                </ul>

                <button class="btn btn-success w-100" @click="validacion_campos">Siguiente</button>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </section>
</div>