<?php

if (!isset($_REQUEST["orden"])) {
    echo    "<script>
                window.location.replace('./inicio');
            </script>";
}


$opts = [
    "http" => [
        "method" => "GET",
        "header" =>
        "token: " . $token . " \r\n"
    ]
];


$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
$config = json_decode($response, true);

$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/ecommerce/orden/?orden=' . $_REQUEST["orden"], false, $context); //Orden 

$response = json_decode($response, true)["data"]; //Total

$orden_de_compra = $response;
$costo_envio = json_decode($orden_de_compra["COSTO_ENVIO"]);
$productos = json_decode($response["PRODUCTOS"], true); //obtiene ID,NOMBRE,PRECIO Y CANTIDAD DE PRODUCTOS
$cupon = json_decode($response["CUPON"], true);
// print_r($producto);




// SDK de Mercado Pago
require '../../functions/vendor/autoload.php';

// Agrega credenciales
MercadoPago\SDK::setAccessToken($config[AccessToken][VALUE]);

// Crea un objeto de preferencia
$preference = new MercadoPago\Preference();

$array_productos_mercadopago = array();
for ($i = 0; $i < count($productos); $i++) {
    // Crea un ítem en la preferencia
    $item = new MercadoPago\Item();
    $item->title = $productos[$i]["NOMBRE"];
    $item->quantity = $productos[$i]["CANTIDAD"];
    $item->unit_price = $productos[$i]["PRECIO"];
    array_push($array_productos_mercadopago, $item);
}
    if(floatval($response["DESCUENTO"]) > 0){
        $item = new MercadoPago\Item();
        $item->title = "Descuento";
        $item->quantity = 1;
        $item->unit_price = - floatval($response["DESCUENTO"]); 
        array_push($array_productos_mercadopago, $item);
    }

if (floatval($costo_envio->COSTO_ENVIO) > 0) {
    $title = "Envio" . " " . $costo_envio->TIPO_ENVIO;
    $item = new MercadoPago\Item();
    $item->title = $title;
    $item->quantity = 1;
    $item->unit_price = $costo_envio->COSTO_ENVIO;
    array_push($array_productos_mercadopago, $item);
}


$subtotal = 0;
for ($i = 0; $i < count($productos); $i++) {
    $subtotal += $productos[$i][CANTIDAD] * $productos[$i][PRECIO];
}

$descuento = 0;
$total = $response["TOTAL"];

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


$preference->external_reference = "orden-" . $orden_de_compra["ID"];
$preference->items = $array_productos_mercadopago;
$preference->back_urls = array(
    "success" => $config[PaymentSuccessLink][VALUE] . "?orden=" . $_REQUEST["orden"],
    "failure" => $config[PaymentFailureLink][VALUE] . "?orden=" . $_REQUEST["orden"],
    "pending" => $config[PaymentPendingLink][VALUE] . "?orden=" . $_REQUEST["orden"]
);
$preference->auto_return = "approved";
$preference->notification_url = $global_apiserver . "/webhook/mp_ecommerce/notificaciones/" . $orden_de_compra["NOTIFICACION"] . "/";
$preference->save();
//var_dump($orden_de_compra);
//var_dump($productos);



?>
<style>
    .tbl-detalle-pedido h2{
        margin-top: 30px;
        margin-bottom: 20px;
        font-size: 25px;             
    }

    .tbl-detalle-pedido .tbl-detalle-pedido-cab{
        font-size: 23px;        
    }
</style>

<section class="breadcrumb-area">
    <div class="banner-bg-img"></div>
    <div class="banner-shape-1"><img src="assets/img/banner/shape-1.png" alt="img"></div>
    <div class="banner-shape-2"><img src="assets/img/banner/shape-2.png" alt="img"></div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 align-self-center">
                <div class="banner-inner text-center">
                    <h3>Confirma
                    </h3>
                    <h1>TU PEDIDO
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= $rel_rel ?>inicio">Inicio</a></li>
                            <li class="breadcrumb-item"><a href="<?= $rel_rel ?>Checkout">Checkout</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Pagar</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- checkout area start -->
<div class="checkout-area pd-top-120 pd-bottom-120" id="vue-content-checkout">
     <div class="container">
         <div class="row justify-content-center">
             <div class="col-lg-7">
                 <div class="bill-payment-wrap">
                     <h5 class="w-100 text-center">Datos de tu orden
                     </h5>
                     <form class="default-form-wrap style-2">
                         <div class="row">
                             <div class="col-md-12">
                                 <span class="label">Nombre: <Strong><?= $response["NOMBRE"] . " " . $response["APELLIDOS"] ?></Strong></span>
                                 Fecha: <strong><?= date_format(date_create($response["FECHA_CREACION"]), "d/m/Y") ?></strong>
                                 
                             </div>                            
                             <div class="col-md-12">
                                 <span>Contacto: <strong><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol"></span><?= $response["TELEFONO"] . " / " . $response["EMAIL"] ?></bdi></span></strong></span>                                 
                             </div>  
                             <div class="col-md-12">
                                 <span>Dirección: <strong><?= $response["ESTADO"] . ", " . $response["PAIS"] . ", " . $response["MUNICIPIO"] . ", " . $response["CALLE"] . " No. " . $response["NUM_EXTERIOR"] . " No. int" . $response["NUM_INTERIOR"] ?></strong></span>                                
                             </div>
                             <div class="col-md-12 tbl-detalle-pedido">
                             <h2 class="text-center">Detalles del pedido</h2>
                                <table class="col-md-12">
                                    <thead class="border-bottom border-warning">
                                        <tr>
                                            <th class="col-md-6 tbl-detalle-pedido-cab">Producto</th>
                                            <th class="col-md-6 text-end tbl-detalle-pedido-cab">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($productos as $producto) : ?>
                                            <tr>
                                                <td class="pt-2">
                                                    <a href="#"><?= $producto["NOMBRE"] ?></a> <strong>&times;&nbsp;<?= $producto["CANTIDAD"] ?></strong>
                                                </td>
                                                <td class="text-end pt-2">
                                                    <span>
                                                        <bdi>
                                                            <span>&#36;</span>
                                                            <?= (number_format(intval($producto["CANTIDAD"]) * (float)filter_var($producto["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION), 2)) ?>
                                                        </bdi>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th class="pt-2">Subtotal:</th>
                                            <td class="pt-2 text-end"><span><span>&#036;</span><?= number_format($response["SUBTOTAL"], 2, '.', ',') ?></span></td>
                                        </tr>
                                        <tr>
                                            <th>Envío:</th>
                                            <td class="text-end"><?php echo $costo_envio->TIPO_ENVIO . ' - ' . $costo_envio->COSTO_ENVIO; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Método de pago:</th>
                                            <td class="text-end"><?= $response["PAGO_CON"] ?></td>
                                        </tr>
                                        <tr>
                                            <th>Total:</th>
                                            <td class="text-end"><span><span>&#036;</span><?= number_format($response["TOTAL"], 2, '.', ',') ?></span></td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <br>
                                <div>
                                    <div>
                                        <a class="btn btn-secondary w-100" href="<?php echo $preference->init_point; ?>"> CONTINUAR CON EL PAGO</a>
                                    </div>
                                </div>
                                <br>
                             </div>                             
                         </div>
                     </form>
                 </div>
             </div>             
         </div>
     </div>
 </div>
