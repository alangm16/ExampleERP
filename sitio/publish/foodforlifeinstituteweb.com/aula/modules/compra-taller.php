<?php
//require "../../functions/apiserver.php";
//require "validar_sesion.php";

//var_dump($_SESSION);
session_start();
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
//id del congreso
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/webinars/congreso/fases/', false, $context);
$id_congreso = json_decode($response, true)["data"]["ID_CATEGORIA"];

if ($_SESSION["logged_in"] != "true") {
  echo "<script> window.location = " . $ref_rel . "login?compra-taller=$permalink;</script>";
  die();
}

$curso = get_webinars_webinar($token, $permalink);
if ($curso['ID_CATEGORIA'] != 2 && $curso['ID_CATEGORIA'] != $id_congreso) // 2 es talleres
{
  echo '<script>window.location = "../curso/' . $permalink . '";</script>';
}

if ($curso['MODALIDAD_ASISTENCIA'] == "ambos") {
  echo '<script>var modalidad_defecto = "zoom"</script>';
} else {
  echo '<script>var modalidad_defecto = "' . $curso['MODALIDAD_ASISTENCIA'] . '"</script>';
}
// var_dump($global_public_repo);
// var_dump($curso);
if (isset($_REQUEST['id'])) {
  // var_dump($_REQUEST['id']);
  echo "<script type='text/javascript'>
    var id_webinar_pago = '" . $_REQUEST['id'] . "'; 
    </script>
    ";
} else {
  echo "<script type='text/javascript'>
    var id_webinar_pago = 0; 
    </script>
    ";
}
echo "<script type='text/javascript'>var id_fecha = " . (!empty($fecha) ? $fecha : "null") . ";</script>";


?>
<!-- Hotjar Tracking Code for https://foodforlifeinstitute.com/ -->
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
  ?>
</script>
<div id="vue-content">
  <section class="page-wrapper edutim-course-single edutim-course-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-11">
          <nav class="learn-press-nav-tabs">
            <div class="nav nav-tabs  course-nav" id="nav-tab" role="tablist">
              <a class="nav-item nav-link" v-bind:class="{active: tab_seleccionada === 1}"
                style="border-color:#5C7761;">Datos de la compra</a>
              <a class="nav-item nav-link">Revisión de la compra</a>
            </div>
          </nav>
          <div class="tab-content edutim-course-content" id="nav-tabContent">
            <div class="tab-pane fade show" v-bind:class="{active: tab_seleccionada === 1}" id="datos-compra"
              role="tabpanel" aria-labelledby="nav-home-tab">
              <div class="row align-items-center">
                <div class="col-lg-8 col-md-12">
                  <div class="instructor-content">
                    <div class="form-group row">
                      <label class="col-xl-3 col-lg-3 col-form-label ">Nombre del taller</label>
                      <div class="col-lg-5 col-xl-5">
                        <span class="subheading"> <?= $curso['NOMBRE'] ?></span>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-xl-3 col-lg-3 col-form-label">Fecha</label>
                      <div class="col-lg-5 col-xl-5">
                        <select :disabled="fechas.length === 0" class="form-control form-control-solid" v-model="fecha"
                          name="fecha" @change="obtener_precio()">
                          <option v-for="fec in fechas" :value=fec.ID>{{fec.FECHA_INICIO}}</option>
                        </select>
                        <span v-if="fechas.length === 0" class="text-warning">Sin fechas disponibles</span>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-xl-3 col-lg-3 col-form-label">Nombre</label>
                      <div class="col-lg-5 col-xl-5">
                        <input type="text" class="form-control form-control-solid" name="nombre" placeholder="Nombre"
                          v-model="nombre" required v-bind:disabled="logueado" />
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-xl-3 col-lg-3 col-form-label">Apellidos</label>
                      <div class="col-lg-5 col-xl-5">
                        <input type="text" class="form-control form-control-solid" name="apellidos"
                          placeholder="Apellidos" v-model="apellidos" required v-bind:disabled="logueado" />
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-xl-3 col-lg-3 col-form-label">Correo</label>
                      <div class="col-lg-5 col-xl-5">
                        <input type="text" class="form-control form-control-solid" name="email" placeholder="Correo"
                          v-model="email" v-on:blur="validar_compra_repetida" v-bind:disabled="logueado_email" />
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-xl-3 col-lg-3 col-form-label">Teléfono</label>
                      <div class="col-lg-5 col-xl-5">
                        <input type="text" class="form-control form-control-solid" name="telefono"
                          placeholder="Telefono" v-model="telefono" required v-bind:disabled="logueado" />
                      </div>
                    </div>
                    <!-- <div class="form-group row">
                <label class="col-xl-3 col-lg-3 col-form-label">Fecha de nacimiento</label>
                <div class="col-lg-5 col-xl-5">
                   <input type="date" class="form-control" v-model="fecha_nac" id="txtFechaNacimiento" required v-bind:disabled="logueado">
                </div>
              </div> -->
                    <div class="mb-2" style="margin-left: 1.4rem;">
                      <input class="form-check-input" style="margin-top: 0.5rem;" type="checkbox" v-model="terminos"
                        id="chkTerminos" required>
                      <label class="form-check-label">Acepto términos y condiciones</label>
                      <br>
                      <a href="../editar-usuario?compra-taller=<?= $permalink ?>">Modifica tus datos si hay algún
                        error</a>
                    </div>
                  </div>
                </div>
                <div v-if="fecha !=''" class="col-lg-4 col-md-12">
                  <article id="post-6" class="post-6 page type-page status-publish hentry">
                    <!-- .entry-header -->
                    <div class="entry-content">
                      <div class="woocommerce">
                        <div class="woocommerce-notices-wrapper"></div>
                        <form class="woocommerce-cart-form" action="" method="">
                          <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents"
                            cellspacing="0">
                            <thead>
                              <tr>
                                <th class="product-price">Subtotal</th>
                                <th class="product-price">Descuento</th>
                                <th class="product-price">Total</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr class="woocommerce-cart-form__cart-item cart_item">
                                <div class="kreen-checkout-coupon text-center">
                                  <p class="font-weight-bold mb-0">
                                    <?php
                                    if ($curso["ID_CATEGORIA"] == 1)
                                      $webinar = "diplomado";
                                    else
                                      $webinar = "taller";
                                    if ($curso['MODALIDAD_ASISTENCIA'] == "zoom") {
                                      echo "Este $webinar es en línea";
                                    } else if ($curso['MODALIDAD_ASISTENCIA'] == "presencial") {
                                      echo "Este $webinar es presencial";
                                    } else {
                                      echo "Selecciona la modalidad de asistencia:";
                                    }
                                    ?>
                                  </p>
                                  <?php if ($curso['MODALIDAD_ASISTENCIA'] == "ambos"): ?>
                                    <div class="custom-control custom-radio">
                                      <input type="radio" id="radiobtn-zoom" value="zoom" v-model="modalidad_seleccionada"
                                        class="custom-control-input">
                                      <label class="custom-control-label" for="radiobtn-zoom">Zoom</label>
                                    </div>
                                    <div class="custom-control custom-radio mb-3">
                                      <input type="radio" id="radiobtn-presencial" value="presencial"
                                        v-model="modalidad_seleccionada" class="custom-control-input">
                                      <label class="custom-control-label" for="radiobtn-presencial">Presencial</label>
                                    </div>
                                  <?php endif; ?>
                                  <?php //if($curso['ID_CATEGORIA'] != $id_congreso): ?>
                                  <p>Si tienes un cupón por favor aplícalo ahora.</p>
                                  <p class="form-row form-row-first justify-content-center">
                                    <input v-model="cupon.NOMBRE" :disabled="cupon.VALIDAR === true" type="text"
                                      name="coupon_code" id="txtCupon" class="input-text"
                                      style="text-transform:uppercase">
                                    <span v-if="response_cupon.response === 'warning'"
                                      class="fv-help-block text-warning text-center">{{response_cupon.message}}</span>
                                    <span v-if="cupon.VALIDAR === true" class="form-text text-muted">Cupón:
                                      {{cupon.CUPON}} aplicado</span>
                                    <span v-if="cupon.VALIDAR === false && !response_cupon.response" style="color: red;"
                                      class="fv-help-block">Cupón no válido, {{cupon.TEXTO}}</span>
                                  </p>
                                  <p class="form-row form-row-last">
                                    <button type="button" :disabled="cupon.VALIDAR === true" class="btn btn-main"
                                      v-on:click="buscar_cupon()" name="apply_coupon" id="btnCupon"
                                      value="Aplicar cupón" style="width: 100%;">
                                      Aplicar cupón
                                    </button>
                                  </p>
                                  <p class="form-row form-row-first" id="msj-cupon"></p>
                                  <div class="clear"></div>
                                  <?php //endif; ?>
                                </div>
                              </tr>
                              <tr class="woocommerce-cart-form__cart-item cart_item">
                                <td class="product-price" data-title="Price">
                                  <span class="woocommerce-Price-amount amount">{{costo}}</span>
                                </td>
                                <td class="product-price" data-title="Price">
                                  <span class="woocommerce-Price-amount amount">{{precio.porcentaje}}</span>
                                </td>
                                <td class="product-price" data-title="Price">
                                  <span class="woocommerce-Price-amount amount"><span v-if="precio.TOTAL !=''"
                                      class="woocommerce-Price-currencySymbol">$</span>{{precio.TOTAL}}</span>
                                </td>
                                <!--<td class="product-subtotal" data-title="Total">
                                            <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol">$</span>90.00</span>
                                          </td>-->
                              </tr>
                            </tbody>
                          </table>
                        </form>
                      </div>
                    </div><!-- .entry-content -->
                  </article>
                  <div class="d-flex flex-row-reverse m-2">
                    <!-- <button v-on:click="cambiar_tab(1)" class="btn btn-main">Siguiente</button>-->
                    <button v-on:click="obtener_nombre();" class="btn btn-main">Siguiente</button>
                  </div>
                </div>
              </div>
            </div>
          </div><!-- tab content-->
        </div>
      </div><!-- row-->
    </div> <!-- container-->
  </section>
</div>