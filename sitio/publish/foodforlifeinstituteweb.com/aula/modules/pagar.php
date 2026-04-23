<?php
$data = array(
  'inscripcion' => $_REQUEST["inscripcion"]
);
$opts = [
  "http" => [
    "method" => "GET",
    "header" =>
      "token: " . $token . " \r\n"
  ]
];
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver . '/public/webinars/inscripcion/usuario/?' . http_build_query($data), false, $context);
$orden_de_compra = json_decode($reponse);
//var_dump($orden_de_compra);
$reponse = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
$config = json_decode($reponse, true);


// SDK de Mercado Pago
require '../../../functions/vendor/autoload.php';
// Agrega credenciales
MercadoPago\SDK::setAccessToken($config["AccessToken"]["VALUE"]);
// MercadoPago\SDK::setAccessToken('APP_USR-5682563934488336-120202-ad9993c217650afc204e59680049cdec-679944473');
// TEST-5987583179235087-082006-50140998e4260a56a3f3fe0f29692c95-142560668

// Crea un objeto de preferencia
$preference = new MercadoPago\Preference();

$producto_nombre = $orden_de_compra->data->NOMBRE;
$nombre_usuario = $orden_de_compra->data->USUARIO;
$apellido_usuario = $orden_de_compra->data->APELLIDO;
$email_usuario = $orden_de_compra->data->EMAIL;
$telefono_usuario = $orden_de_compra->data->TELEFONO;
$producto_precio = $orden_de_compra->data->TOTAL;
$permalink = $orden_de_compra->data->PERMALINK;
$modalidad = $orden_de_compra->data->MODALIDAD_ASISTENCIA;
$array_productos_mercadopago = array();
//Añadir información del curso a mercado pago
$item = new MercadoPago\Item();
$item->title = $producto_nombre;
$item->quantity = 1;
$item->unit_price = $producto_precio;
array_push($array_productos_mercadopago, $item);

$subtotal = 0;
$subtotal = $orden_de_compra->data->TOTAL;
$total = $subtotal;
$preference->payment_methods = array(
  "excluded_payment_types" => array(
    array("id" => "ticket"),
    array("id" => "atm")
  ),
  "excluded_payment_methods" => array(
    array("id" => "oxxo"),
    array("id" => "mercadopagocard")
  ),
);
$preference->external_reference = "inscripcion-" . $orden_de_compra->data->ID;
$preference->items = $array_productos_mercadopago;
$preference->back_urls = array(
  "success" => $config["PaymentSuccessLink"]["VALUE"],
  "failure" => $config["PaymentFailureLink"]["VALUE"],
  "pending" => $config["PaymentPendingLink"]["VALUE"]
);
$preference->notification_url = $global_apiserver . "/webhook/foodforlife/notificaciones/" . $orden_de_compra->data->NOTIFICACION . "/";
$preference->auto_return = "approved";

$preference->save();
//var_dump($preference);

if (!$data['inscripcion']) {
  echo '<script> window.location = "../inicio";</script>';
  die();
}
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
  echo "var id = '" . $_REQUEST["inscripcion"] . "'; ";

  ?>
</script>
<div id="vue-content">
  <section class="page-wrapper edutim-course-single edutim-course-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-11">
          <nav class="learn-press-nav-tabs">
            <div class="nav nav-tabs  course-nav" id="nav-tab" role="tablist">
              <a class="nav-item nav-link">Datos de la compra</a>
              <a class="nav-item nav-link active " style="border-color:#5C7761;">Revisión de la compra</a>
            </div>
          </nav>
          <div class="tab-content edutim-course-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="datos-compra" role="tabpanel" aria-labelledby="nav-home-tab">
              <section class="space-3">
                <div class="container sm-center">
                  <div class="row">
                    <div class="col-lg-5">
                      <div class="cart-collaterals">
                        <div class="cart_totals ">
                          <h2>Datos personales</h2>
                          <table cellspacing="0" class="shop_table shop_table_responsive">
                            <tbody>
                              <tr class="cart-subtotal">
                                <th>Nombre</th>
                                <td data-title="Subtotal"><?= $nombre_usuario . ' ' . $apellido_usuario ?></td>
                              </tr>
                              <tr class="order-total">
                                <th>Correo</th>
                                <td data-title="Total"><?= $email_usuario ?></td>
                              </tr>
                              <tr class="order-total">
                                <th>Teléfono</th>
                                <td data-title="Total"> <?= $telefono_usuario ?></td>
                              </tr>
                              <tr class="order-total">
                                <th>Modalidad</th>
                                <td><?= $modalidad ?></td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-7">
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
                                    <th class="product-thumbnail">&nbsp;</th>
                                    <th class="product-name">Taller</th>
                                    <th class="product-price">Total</th>
                                  </tr>
                                </thead>
                                <tbody>
                                  <tr class="woocommerce-cart-form__cart-item cart_item">
                                    <td class="product-thumbnail">
                                      <a href="#"><img style="max-width: 8em;" height="324"
                                          src="<?= $global_public_repo . '/' . $orden_de_compra->data->IMAGEN ?>"
                                          class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail"
                                          alt=""></a>
                                    </td>
                                    <td class="product-name" data-title="Product">
                                      <a style="color: #5C7761;" href="#"><?= $producto_nombre ?></a>
                                    </td>

                                    <td class="product-price" data-title="Price">
                                      <span class="woocommerce-Price-amount amount"><span
                                          class="woocommerce-Price-currencySymbol">$</span><?= $producto_precio ?></span>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </form>
                          </div>
                        </div><!-- .entry-content -->
                      </article>
                    </div>
                  </div>
                </div>
              </section>
              <div class="d-flex justify-content-between m-2">
                <a class="btn btn-main"
                  href="../compra-taller/<?php echo $permalink ?>&id=<?php echo $orden_de_compra->data->ID ?>">Atrás</a>
                <?php if ($producto_precio == 0) {

                  ?>
                  <a class="btn btn-main" @click="inscribir()">Inscribir</a>
                <?php } else { ?>
                  <a class="btn btn-main" href="<?php echo $preference->init_point; ?>">Pagar</a>
                <?php } ?>
              </div>
            </div>
          </div><!-- tab content-->
        </div>
      </div><!-- row-->
    </div> <!-- container-->
  </section>
</div>