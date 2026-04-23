<?php
// error_reporting(E_ALL);
// ini_set("display_errors",1);
session_start(); // Inicia sesión para acceder a los datos del usuario
$usuario_sesion = $_SESSION['usuario'] ?? null;
?>
<?php
$data = array(
  'inscripcion' => $_REQUEST["inscripcion"]
);
$opts = [
  "http" => [
    "method" => "GET",
    "header" => "token: " . $token . " \r\n"
  ]
];
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver . '/public/webinars/inscripcion/usuario/?' . http_build_query($data), false, $context);
$orden_de_compra = json_decode($reponse);

$reponse = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
$config = json_decode($reponse, true);

//======Mercado pago======
require '../../functions/vendor/autoload.php';
MercadoPago\SDK::setAccessToken($config["AccessToken"]["VALUE"]);
$preference = new MercadoPago\Preference();


//======Paypal======
// Incluir la librería de PayPal
require '../../functions/vendor/paypallib/vendor/autoload.php';
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Core\LiveEnvironment; 
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersGetRequest;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;

$producto_nombre = $orden_de_compra->data->NOMBRE;
$nombre_usuario = $orden_de_compra->data->USUARIO;
$apellido_usuario = isset($orden_de_compra->data->APELLIDO) ? $orden_de_compra->data->APELLIDO : '';
$email_usuario = $orden_de_compra->data->EMAIL;
$telefono_usuario = $orden_de_compra->data->TELEFONO;
$producto_precio = $orden_de_compra->data->TOTAL;
$permalink = $orden_de_compra->data->PERMALINK;
$modalidad = $orden_de_compra->data->MODALIDAD_ASISTENCIA;

//======Mercado pago======
//Añadir información del curso a mercado pago
$array_productos_mercadopago = array();
    $item = new MercadoPago\Item();
    $item->title = $producto_nombre;
    $item->quantity = 1;
    $item->unit_price = $producto_precio; 
array_push($array_productos_mercadopago, $item);

// Datos de cliente prayer
$payer = new MercadoPago\Payer();
$payer->name = $nombre_usuario;
$payer->surname = $apellido_usuario;
$payer->email = $email_usuario;
$payer->phone = array(
    "area_code" => "52",
    "number" => $telefono_usuario
);
$preference->payer = $payer;

$subtotal = 0;
$subtotal=$orden_de_compra->data->TOTAL;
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
$preference->external_reference = "inscripcion-".$orden_de_compra->data->ID;
$preference->items = $array_productos_mercadopago;
$preference->back_urls = array(
    "success" => $config['PaymentSuccessLink']['VALUE'],
    "failure" => $config['PaymentFailureLink']['VALUE'],
    "pending" => $config['PaymentPendingLink']['VALUE']
);
$preference->notification_url = $global_apiserver."/webhook/foodforlife/notificaciones/".$orden_de_compra->data->NOTIFICACION."/";
$preference->auto_return = "approved";
$preference->save();


//======Paypal======
// Configurar PayPal
$clientId = $config["PaypalClientID"]["VALUE"];
$clientSecret = $config["PaypalClientSecret"]["VALUE"];

if ($_SERVER['HTTP_HOST'] === 'foodforlifeinstitute.com')
{
    $env_class = '\\PayPalCheckoutSdk\\Core\\ProductionEnvironment';
}
else
{
    $env_class = '\\PayPalCheckoutSdk\\Core\\SandboxEnvironment';
}

$environment = new $env_class($clientId, $clientSecret);
$client_class = '\\PayPalCheckoutSdk\\Core\\PayPalHttpClient';
$client = new $client_class($environment);

$paypal_order_id = null;
$paypal_approval_url = null;

if ($producto_precio > 0) 
{
    try {
        // Crear orden en PayPal
        $request_class = '\\PayPalCheckoutSdk\\Orders\\OrdersCreateRequest';
        $request = new $request_class();
        $request->prefer('return=representation');
        $request->body = [
          "intent" => "CAPTURE",
          "purchase_units" => [[
              "reference_id" => $orden_de_compra->data->ID,
              "custom_id" => $orden_de_compra->data->ID,
              "amount" => [
                  "currency_code" => "MXN",
                  "value" => number_format($producto_precio, 2, '.', '')
              ],
              "description" => $producto_nombre
          ]],
          "payment_source" => [
              "paypal" => [
                  "experience_context" => [
                      "payment_method_preference" => "IMMEDIATE_PAYMENT_REQUIRED",
                      "brand_name" => "Food for Life Institute",
                      "locale" => "es-MX",
                      "landing_page" => "LOGIN",
                      "shipping_preference" => "NO_SHIPPING",
                      "user_action" => "CONTINUE",
                      "return_url" => $config["PaymentConfirmLinkPaypal"]["VALUE"]."?external_reference=inscripcion-" . $orden_de_compra->data->ID,
                      "cancel_url" => $config["PaymentFailureLinkPaypal"]["VALUE"]. "?external_reference=inscripcion-" . $orden_de_compra->data->ID
                  ]
              ]
          ]
      ];

        $response = $client->execute($request);
        $paypal_order_id = $response->result->id;
        
        // Obtener la URL de aprobación del usuario
        foreach ($response->result->links as $link) 
        {
            if ($link->rel === 'payer-action') 
            {
                $paypal_approval_url = $link->href;
                break;
            }
        }
        // Solo actualizar el status inicial a "creado"
        $update_data = json_encode([
            'ID' => $orden_de_compra->data->ID,
            'STATUS' => 'creada',
            'TIPO_DE_PAGO' => 'paypal',
            'ID_PAGO' => $paypal_order_id
        ]);

        $update_opts = [
            "http" => [
                "method" => "PUT",
                "header" => "token: " . $token . " \r\n",
                'content' => $update_data
            ]
        ];

        $update_context = stream_context_create($update_opts);
        file_get_contents($global_apiserver . '/public/cursos/inscripcion/status/', false, $update_context);

        error_log("Orden PayPal creada exitosamente. Order ID: $paypal_order_id, Reference ID: " . $orden_de_compra->data->ID);

    } catch (Exception $e) {
        error_log("Error al crear orden PayPal: " . $e->getMessage());
        $paypal_approval_url = null;
    }
}

if (!$data['inscripcion']) {
  echo '<script> window.location = "../inicio";</script>';
  die();
}
?>

<script>
  var orden_id = <?= json_encode($orden_de_compra->data->ID) ?>;
  var paypal_approval_url = "<?= htmlspecialchars($paypal_approval_url) ?>";
  var mercado_pago_url = "<?= htmlspecialchars($preference->init_point) ?>";
</script>

<link rel="stylesheet" href="assets/css/pago-taller.css">

<div id="vue-content" class="pt-5 pb-5">
  <section class="page-wrapper edutim-course-single edutim-course-content">
    <div class="container d-flex flex-column align-items-center">
      <h2 class="text-center mb-3 pago-taller-title">Finalizar Compra</h2>
      <p class="text-center mb-5">Completa tu información para acceder al taller</p>

      <div class="d-flex justify-content-center mb-4 w-100" style="max-width: 900px;">
        <div class="btn-group pago-taller-switch-group" role="group">
          <a class="btn pago-taller-btn-left" disabled>
            <i class="fa fa-user me-2"></i> Datos de la compra
          </a>
          <a class="btn pago-taller-btn-right" disabled>
            <i class="fa fa-credit-card me-2"></i> Revisión de la compra
          </a>
        </div>
      </div>

      <div class="card p-4 mb-4"
        style="max-width: 700px; width: 100%; border: 1px solid #e1e1e1; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);">
        <h3 class="text-center mb-4" style="color: #5C7761;">Datos personales</h3>
        <div class="row mb-3">
          <div class="col-md-6">
            <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre_usuario . ' ' . $apellido_usuario) ?></p>
            <p><strong>Teléfono:</strong> <?= htmlspecialchars($telefono_usuario) ?></p>
            <p><strong>Modalidad:</strong> <?= htmlspecialchars($modalidad) ?></p>
          </div>
          <div class="col-md-6">
            <p><strong>Correo:</strong> <?= htmlspecialchars($email_usuario) ?></p>
          </div>
        </div>

        <div class="text-center mb-3">
          <img src="<?= htmlspecialchars($global_public_repo . '/' . $orden_de_compra->data->IMAGEN) ?>" alt="Taller"
            class="img-fluid rounded" style="max-height: 150px; object-fit: cover;">
        </div>

        <div class="text-center mb-3">
          <p style="margin-bottom: 0; color: #5C7761;"><strong>Taller</strong></p>
          <p style="color: #555;"><?= htmlspecialchars($producto_nombre) ?></p>
        </div>

        <h4 class="text-center mb-2" style="color: #5C7761;"><strong>Total</strong></h4>
        <h2 class="text-center mb-4" style="color: #5C7761; font-weight: bold;">
          $<?= number_format($producto_precio, 2) ?></h2>

        <div class="pago-curso-group-bottom">
          <?php if ($producto_precio == 0) { ?>
            <a class="btn pago-curso-pay-btn" @click="inscribir()">Inscribir</a>
            <a class="btn pago-curso-outline-btn" href="./compra-taller?permalink=<?= urlencode($permalink) ?>&id=<?= $orden_de_compra->data->ID ?>">Atrás</a>
          <?php } else { ?>
            <a class="btn pago-curso-pay-btn" href="javascript:void(0);" @click="actualizar_metodo_pago('paypal', <?= $orden_de_compra->data->ID ?>)">
              <i class="fab fa-paypal me-2"></i>Pagar con PayPal
            </a>
            <a class="btn pago-curso-pay-btn" href="javascript:void(0);" @click="actualizar_metodo_pago('mercado_pago', <?= $orden_de_compra->data->ID ?>)">
              <i class="fas fa-credit-card me-2"></i>Pagar con Mercado Pago
            </a>
          <?php } ?>
        </div>
          <?php if ($producto_precio > 0) { ?>
            <div class="div-btn-atras">
              <a class="btn pago-curso-outline-btn btn-btn-atras" href="./compra-taller?permalink=<?= urlencode($permalink) ?>&id=<?= $orden_de_compra->data->ID ?>">Atrás</a>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </section>
</div>