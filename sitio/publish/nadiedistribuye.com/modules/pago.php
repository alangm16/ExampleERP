<?php

if(!isset($_REQUEST["orden"]))
{
    echo "<script>window.location.replace('./inicio');</script>";
    exit;
}

$orden_id = $_REQUEST["orden"];
$id_usuario = $_SESSION["id_usuario"];

// Recuperar la cookie
$cookie = isset($_COOKIE['UUID_USER_NOT_LOGGED_IN']) ? $_COOKIE['UUID_USER_NOT_LOGGED_IN'] : '';

// Configurar el encabezado HTTP con las cookies
$opts = [
    "http" => [
                    "method" => "GET",
                    "header" => "Cookie: UUID_USER_NOT_LOGGED_IN=" . $cookie . "\r\n" .
                                "token: " . $token . "\r\n"
                ]
];

$context = stream_context_create($opts);

// Obtener la configuración
$response = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
$config = json_decode($response, true);

// Obtener los datos del carrito
$response_carrito = file_get_contents($global_apiserver . '/public/nodum/pedido/carrito_completo/?id_usuario=' . $id_usuario . '&id_orden=' . $orden_id, false, $context);
$carrito_data = json_decode($response_carrito, true);

if(isset($carrito_data['response']) && $carrito_data['response'] === 'error')
{
    echo "<script>window.location.replace('./inicio');</script>";
    exit;
}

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

$preference->notification_url = $global_apiserver . "/webhook/mp_ecommerce/notificaciones/nadie_distribuye/" . $notificacion . "/";
$preference->save();

?>

<style>
    .realizar-pago {
        display: flex;
        justify-content: space-evenly;
        margin-top: 20px;
    }

    .order-details-wrapper {
        margin-bottom: 30px;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
    }

    .order-table th,
    .order-table td {
        padding: 15px;
        border: 1px solid #ebebeb;
    }

    .order-table th {
        background-color: #f5f5f5;
    }

    .order-view {
        list-style: none;
        padding: 0;
        margin-bottom: 30px;
    }

    .order-view li {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .order-view label {
        font-weight: bold;
    }
</style>

<head>
    <script type="text/javascript">
        const GLOBAL_ID = '<?php echo($_SESSION["id_usuario"])?>';
    </script>
    <script src="pago.js"></script>
</head>

<main>
    <!-- breadcrumb-area-start -->
    <div class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="breadcrumb-wrapper py-0">
                        <div class="breadcrumb-text">
                            <h2>Pago</h2>
                        </div>
                        <ul class="breadcrumb-menu">
                            <li><a href="./inicio">Inicio</a></li>
                            <li><span>Pago</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area-end -->

    <!-- Page Content -->
    <div id="vue-content">
        <section class="cart-area pt-50 pb-50">
            <div class="container">
                <!-- Resumen del pedido -->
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
                        <strong>$<?=number_format($subtotal,2,'.',',')?></strong>
                    </li>
                    <li>
                        <label>Método de pago</label>
                        <strong>Mercado pago</strong>
                    </li>
                </ul>

                <!-- Detalles del pedido -->
                <div class="order-details-wrapper mb-5">
                    <h4 class="title text-uppercase ls-25 mb-5">Detalles del pedido</h4>
                    <table class="table order-table">
                        <thead>
                            <tr>
                                <th class="text-dark">Producto</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($info_carrito as $producto): ?>
                            <tr>
                                <td>
                                    <a><?= $producto["NOMBRE_PRODUCTO"] ?></a>&nbsp;<strong>x <?= $producto["CANTIDAD"] ?></strong>
                                </td>
                                <td class="text-right">$<?= number_format(intval($producto["CANTIDAD"]) * (double)$producto["PRECIO_REFERENCIA"], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Subtotal:</th>
                                <td class="text-right">$<?= number_format($subtotal, 2, '.', ',') ?></td>
                            </tr>
                            <tr>
                                <th>Envío:</th>
                                <td class="text-right">$<?= number_format($costoEnvio, 2, '.', ',') ?></td>
                            </tr>
                            <tr class="total">
                                <th>Total:</th>
                                <td class="text-right">$<?= number_format($subtotal + $costoEnvio, 2, '.', ',') ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Detalles de envío -->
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
                                    <td><?= $info_dirreccion["NOMBRE_ALMACEN"] ?></td>
                                </tr>
                                <tr>
                                    <th>Dirección del almacén</th>
                                    <td><?= $info_dirreccion["DIRECCION_ALMACEN"] ?></td>
                                </tr>
                                <tr>
                                    <th>Tipo de almacén</th>
                                    <td><?= $info_dirreccion["TIPO_ALMACEN"] ?></td>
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

                <!-- Botones de acción -->
                <div class="realizar-pago">
                    <!-- Botón para comprar después -->
                    <a class="c-btn theme-btn mr-2" v-on:click="recuperar_carrito" style="color:white!important; cursor: pointer;">
                        Comprar después
                    </a>
                    <!-- Botón para realizar el pago -->
                    <a href="<?=$preference->init_point?>" class="c-btn theme-btn" style="color:white!important; cursor: pointer;">
                        Realizar el pago
                    </a>
                </div>
            </div>
        </section>
    </div>
</main>
