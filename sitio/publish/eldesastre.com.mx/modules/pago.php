<?php

if(!isset($_REQUEST["orden"]))
{
    echo "<script>window.location.replace('./inicio');</script>";
    exit;
}

$orden_id = $_REQUEST["orden"];
$id_usuario = $_SESSION["id_usuario"];

$uuid = $_REQUEST["uuid"];

// Configurar el encabezado HTTP con las cookies
$opts = [
    "http" => [
                    "method" => "GET",
                    "header" => "token: " . $token . "\r\n"
                ]
];

$context = stream_context_create($opts);

// Obtener la configuración
$response = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
$config = json_decode($response, true);

// Obtener los datos del carrito
$response_carrito = file_get_contents($global_apiserver . '/public/nodum/pedido/carrito_completo/?id_usuario=' . $id_usuario . '&id_orden=' . $orden_id . '&uuid=' . $uuid,  false, $context);
$carrito_data = json_decode($response_carrito, true);

// if(isset($carrito_data['response']) && $carrito_data['response'] === 'error')
// {
//     echo "<script>window.location.replace('./inicio');</script>";
//     exit;
// }

$carrito_de_compra = $carrito_data["data"];
$subtotal = $carrito_de_compra["SUBTOTAL"];
$info_carrito = $carrito_de_compra["INFO_CARRITO"];
$info_comprador = $carrito_de_compra["INFO_COMPRADOR"];
$info_dirreccion = $carrito_de_compra["INFO_DIRECCION"];
$costoEnvio = isset($carrito_de_compra["COSTO_ENVIO"]) ? $carrito_de_compra["COSTO_ENVIO"] : 0.00;
$notificacion = $carrito_de_compra["INFO_COMPRADOR"]["NOTIFICACION"];

// Crear la preferencia de pago con MercadoPago
require '../../functions/vendor/autoload.php';

MercadoPago\SDK::setAccessToken($config["AccessToken"]["VALUE"]);

$preference = new MercadoPago\Preference();
$shipments = new MercadoPago\Shipments();

$shipments->cost = floatval($costoEnvio);
$shipments->mode = "not_specified";
$preference->shipments = $shipments;

$array_productos_mercadopago = array();

foreach($info_carrito as $producto)
{
    $item = new MercadoPago\Item();
    $item->title = $producto["NOMBRE_PRODUCTO"];
    $item->quantity = intval($producto["CANTIDAD"]);
    $item->unit_price = floatval($producto["PRECIO_REFERENCIA"]);
    $item->currency_id = "MXN";
    $item->description = $producto["DESCRIPCION"] ?? "";
    $item->category_id = "books";
    $array_productos_mercadopago[] = $item;
}

$preference->items = $array_productos_mercadopago;

$payer = new MercadoPago\Payer();
$payer->email = $info_comprador["EMAIL"];
$payer->name = $info_comprador["NOMBRE"];
$preference->payer = $payer;

$preference->external_reference = "orden-" . $orden_id ;
$preference->back_urls = [
                            "success" => $config["PaymentSuccessLink"]["VALUE"] . "?orden=" . $orden_id,
                            "failure" => $config["PaymentFailureLink"]["VALUE"] . "?orden=" . $orden_id,
                            "pending" => $config["PaymentPendingLink"]["VALUE"] . "?orden=" . $orden_id
                        ];

$preference->auto_return = "approved";

$preference->notification_url = $global_apiserver . "/webhook/mp_ecommerce/notificaciones/el_desastre/" . $notificacion . "/";
$preference->save();

?>

<style>
    .realizar-pago {
        display: flex;
        justify-content: space-evenly;
    }
</style>

<head>
    <script type="text/javascript">
        const GLOBAL_ID = '<?php echo($_SESSION["id_usuario"])?>';
    </script>
    <script src="pago.js"></script>
</head>

<!-- Start of Main -->
<main class="main order">
	<!-- Start Bradcaump area -->
	<div class="ht__bradcaump__area bg-image--3">
	    <div class="container">
		    <div class="row">
			    <div class="col-lg-12">
				    <div class="bradcaump__inner text-center">
					    <h2 class="bradcaump-title">Finaliza tu compra</h2>
						<nav class="bradcaump-content">
							<a class="breadcrumb_item" href="./inicio">Inicio</a>
							<span class="brd-separetor">/</span>
							<span class="breadcrumb_item active">Pago</span>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- End Bradcaump area -->
    <!-- Start of PageContent -->
    <div class="page-content mb-10 pb-2" id="vue-content">
        <div class="container">
            <!-- End of Order Success -->
            <ul class="order-view list-style-none">
                <li>
                    <label>Número de pedido</label>
                    <strong><?=$_REQUEST["orden"]?></strong>
                </li>
                <li>
                    <label>Fecha</label>
                    <strong><?= date_format(date_create($info_comprador["FECHA_CREACION"]), "d/m/Y") ?></strong>
                </li>
                <li>
                    <label>Total</label>
                    <strong>$<?=number_format($subtotal + $costoEnvio ,2,'.',',')?></strong>
                </li>
                <li>
                    <label>Método de pago</label>
                    <strong>Mercado Pago</strong>
                </li>
            </ul>
            <!-- End of Order View -->
           <div class="order-details-wrapper mb-5">
                <h4 class="title text-uppercase ls-25 mb-5">Detalles del pedido</h4>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th class="text-dark">Producto</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($info_carrito as $producto): ?>
                        <tr>
                            <td>
                                <a><?= $producto["NOMBRE_PRODUCTO"] ?></a>&nbsp;<strong>x <?= $producto["CANTIDAD"] ?></strong>
                            </td>
                            <td>$<?= number_format(intval($producto["CANTIDAD"]) * (double)$producto["PRECIO_REFERENCIA"], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Subtotal:</th>
                            <td>$<?= number_format($subtotal, 2, '.', ',') ?></td>
                        </tr>
                        <tr>
                            <th>Envío:</th>
                            <td>$<?= number_format($costoEnvio, 2, '.', ',') ?></td>
                        </tr>
                        <tr class="total">
                            <th class="border-no">Total:</th>
                            <td class="border-no">$<?= number_format($subtotal + $costoEnvio, 2, '.', ',') ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <!-- START of Account Address -->
            <div class="order-details-wrapper mb-5">
                <h4 class="title text-uppercase ls-25 mb-5">Detalles de envío</h4>
                <table class="table order-table">
                    <tbody>
                        <?php if (!empty($info_dirreccion["CALLE"]) && !empty($info_dirreccion["NUMERO_EXTERNO"]) && !empty($info_dirreccion["MUNICIPIO"])): ?>
                            <!-- Dirección normal -->
                            <tr>
                                <th>Nombre</th>
                                <td><?= $info_comprador["NOMBRE"] ?></td>
                            </tr>
                            <tr>
                                <th>Dirección</th>
                                <td><?= $info_dirreccion["CALLE"] ?> <?= $info_dirreccion["NUMERO_EXTERNO"] ?> <?= $info_dirreccion["NUMERO_INTERNO"] ?></td>
                            </tr>
                            <tr>
                                <th></th>
                                <td><?= $info_dirreccion["MUNICIPIO"] ?>, <?= $info_dirreccion["ESTADO"] ?>, <?= $info_dirreccion["COLONIA"] ?></td>
                            </tr>
                            <tr>
                                <th>Código postal</th>
                                <td><?= $info_dirreccion["CODIGO_POSTAL"] ?></td>
                            </tr>
                            <tr>
                                <th>Teléfono</th>
                                <td><?= $info_comprador["TELEFONO"] ?></td>
                            </tr>
                            <tr>
                                <th>Correo</th>
                                <td><?= $info_comprador["EMAIL"] ?></td>
                            </tr>
                        <?php elseif (!empty($info_dirreccion["NOMBRE_ALMACEN"]) && !empty($info_dirreccion["DIRECCION_ALMACEN"]) && !empty($info_dirreccion["TIPO_ALMACEN"])): ?>
                            <!-- Dirección de almacén -->
                            <tr>
                                <th>Nombre del almacén</th>
                                <td>
                                    <?= $info_dirreccion["NOMBRE_ALMACEN"] ?> <?= $carrito_de_compra["NOTAS"] ? '(' . $carrito_de_compra["NOTAS"] . ')' : '' ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Dirección del almacén</th>
                                <td><?= $info_dirreccion["DIRECCION_ALMACEN"] ?></td>
                            </tr>
                            <tr>
                                <th>Tipo de almacén</th>
                                <td><?= $info_dirreccion["TIPO_ALMACEN"] ?></td>
                            </tr>
                        <?php elseif (!empty($carrito_de_compra["NOTAS"])): ?>
                            <!-- Notas de recogida -->
                            <tr>
                                <th colspan="2">Se recoge en: <?= $carrito_de_compra["NOTAS"] ?></th>
                            </tr>
                        <?php else: ?>
                            <!-- Información no disponible -->
                            <tr>
                                <th colspan="2">No se encontraron detalles de envío o del almacén.</th>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- End of Account Address -->
            <div class="realizar-pago">
                <!-- boton para comprar en otro momento -->
                <a class="btn btn-dark btn-rounded btn-icon-left btn-back mt-6 text-white" v-on:click="recuperar_carrito">
                    <i class="fas fa-arrow-left text-white"></i> Comprar después
                </a>
                <!-- boton para realizar el pago -->
                <a href="<?=$preference->init_point?>" class="btn btn-dark btn-rounded btn-icon-left btn-back mt-6 text-white">
                    <i class="fas fa-credit-card text-white" ></i> Realizar el pago
                </a>
            </div>
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->
