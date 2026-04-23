<?php 
// error_reporting(E_ALL);
// ini_set("display_errors",1);

$opts = [
    "http" => [
    "method" => "GET",
    "header" => 
    "token: ".$token." \r\n"
    ]
];  
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver.'/public/ecommerce/orden/?orden='.$_REQUEST[orden], false, $context);
$orden_de_compra = json_decode($reponse, true)["data"];

$reponse = file_get_contents($global_apiserver.'/public/config/getall/', false, $context);
$config = json_decode($reponse, true);

// SDK de Mercado Pago
require '../../functions/vendor/autoload.php';

// Agrega credenciales
MercadoPago\SDK::setAccessToken($config[AccessToken][VALUE]);
// MercadoPago\SDK::setAccessToken('APP_USR-5682563934488336-120202-ad9993c217650afc204e59680049cdec-679944473');
// TEST-5987583179235087-082006-50140998e4260a56a3f3fe0f29692c95-142560668

// Crea un objeto de preferencia
$preference = new MercadoPago\Preference();

$productos_en_orden = json_decode($orden_de_compra[PRODUCTOS], true);
$cupon_aplicado = json_decode($orden_de_compra[CUPON], true);
$costos_extra = $orden_de_compra[COSTOS_EXTRA];

$array_productos_mercadopago = array();
for ($i=0; $i < count($productos_en_orden); $i++) {
    // Crea un ítem en la preferencia
    $item = new MercadoPago\Item();
    $item->title = $productos_en_orden[$i]["NOMBRE_VARIANTE"];
    $item->quantity = $productos_en_orden[$i]["CANTIDAD"];
    $item->unit_price = $productos_en_orden[$i]["PRECIO"]; 
    array_push($array_productos_mercadopago, $item);
}

$subtotal = 0;
for ($i=0; $i<count($productos_en_orden); $i++) {
    $subtotal += $productos_en_orden[$i][CANTIDAD] * $productos_en_orden[$i][PRECIO];
}

$descuento = 0;
$total = $subtotal;

// Cálculo de descuento por cupón aplicado
if ( !is_null($cupon_aplicado) ) {
    if ($cupon_aplicado[TIPO] == "cantidad") {
        $descuento = $cupon_aplicado[VALOR];
        $total = $subtotal - $descuento;
    }
    else if ($cupon_aplicado[TIPO] == "porcentaje"){
        $descuento = $subtotal * ($cupon_aplicado[VALOR] / 100);
        $total = $subtotal - $descuento;
    }

    $item = new MercadoPago\Item();
    $item->title = $cupon_aplicado[CUPON];
    $item->quantity = 1;
    $item->unit_price = -1*$descuento; 
    array_push($array_productos_mercadopago, $item);
}

for ($i=0; $i < count($costos_extra) ; $i++) {
    $item = new MercadoPago\Item();
    $item->title = $costos_extra[$i][CONCEPTO];
    $item->quantity = 1;
    $item->unit_price = $costos_extra[$i][VALUE];
    array_push($array_productos_mercadopago, $item);
    $total += $costos_extra[$i][VALUE];
}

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
$preference->external_reference = "orden-".$orden_de_compra["ID"];
$preference->items = $array_productos_mercadopago;
$preference->back_urls = array(
    "success" => $config[PaymentSuccessLink][VALUE],
    "failure" => $config[PaymentFailureLink][VALUE],
    "pending" => $config[PaymentPendingLink][VALUE]
);
$preference->auto_return = "approved";

$preference->save();


if (!$orden_de_compra) {
    echo '<script type="text/javascript">window.location.href = ".";</script>';
    die();
}

//var_dump($preference);
?>

<!-- Tab Header Starts -->
<header class="container">
    <div class="row">
        <div class="col-lg-12 mt-70 mb-40">
            <div class="tab-accordion cart-tab">
                <div class="tab">
                    <ul class="d-flex justify-content-between">
                        <li class="tab-one" style="pointer-events: none;"><h4 class="principal">Carrito</h4></li>
                        <li class="tab-second" style="pointer-events: none;"><h4 class="principal">Datos de envío</h4></li>
                        <li class="tab-three active" style="pointer-events: none;"><h4 class="principal">Pagar</h4></li>
                        <li class="tab-four" style="pointer-events: none;"><h4 class="principal">Resumen</h4></li>
                    </ul>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Tab Header End -->
<!-- Tab Content Starts -->
<div class="tab-content-section" ng-controller="pagar_controller" ng-init="init();">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="tab-content">
                    <div class="tab-three-content lost active current">

                        <!-- Cart Section Starts -->
                        <div class="cart-section">
                           <div class="cart-title">
                               <h2 class="principal">Pagar</h2>
                           </div>

                           <div class="cart-box">
                               <div class="row">
                                    <div class="col-xl-6" style="right: -300px;">
                                       <div class="contact-address">
                                            <h3 class="principal-bold">Datos de envío</h3>
                                            <br>
                                            <div class="single-part">
                                                <h6 class="principal-bold">Nombre:</h6>
                                                <p class="secundario"><?php echo $orden_de_compra[NOMBRE] .' '. $orden_de_compra[APELLIDOS]; ?></p>
                                            </div>

                                            <div class="single-part mt-40">
                                                <h6 class="principal-bold">Contacto:</h6>
                                                <p class="secundario"><?php echo $orden_de_compra[TELEFONO] .' / '. $orden_de_compra[EMAIL]; ?></p>
                                            </div>
                                             
                                            <div class="single-part mt-40">
                                                <h6 class="principal-bold">Dirección:</h6>
                                                <p class="secundario"><?php echo $orden_de_compra[CALLE] .' '. $orden_de_compra[NUM_EXTERIOR];
                                                    if ($orden_de_compra[NUM_INTERIOR]) {
                                                        echo ' Interior Number: '.$orden_de_compra[NUM_INTERIOR]; 
                                                    }
                                                    ?></p>
                                                <p class="secundario"><?php echo $orden_de_compra[MUNICIPIO] .', '. $orden_de_compra[ESTADO] .', '. $orden_de_compra[CODIGO_POSTAL]; ?></p>
                                                <p class="secundario"><?php echo $orden_de_compra[PAIS]; ?></p>
                                            </div>    

                                            <div class="single-part mt-40">
                                                <h6 class="principal-bold">Instrucciones de entrega:</h6>
                                                <p class="secundario"></p>
                                            </div>  
                                        </div>     
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="contact-bg">
                                            <div class="contact-address">
                                                <h3 class="principal-bold">Pedido</h3>
                                                <br>
                                                <table>
                                                    <thead>
                                                        <th class="principal-bold" style="width: 80px;">Ítem</th>
                                                        <th class="principal-bold" style="width: 50px;">Pzas.</th>
                                                        <th class="principal-bold" style="width: 100px;">Precio</th>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                            foreach ($productos_en_orden as $producto) {
                                                                echo '<tr>';
                                                                echo '  <td class="secundario">'. $producto[NOMBRE_VARIANTE] .'</td>';
                                                                echo '  <td class="secundario">'. $producto[CANTIDAD] .'</td>';
                                                                echo '  <td class="principal">$'. $producto[CANTIDAD] * $producto[PRECIO] .'.00</td>';
                                                                echo '</tr>';
                                                            }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                           </div>  
                        </div>
                        <!-- Cart Section End -->                 
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Tab Content End -->

<!-- Estimation Section Starts -->
<section class="estimation-section-main section-padding-top4" ng-controller="carrito_controller" ng-init="draw_carrito_checkout();">
        <div class="container">
            <div class="row estimation-section">
                <div class="col-lg-6">
                    <div class="estimation-left">
                        <div class="left-title">
                            <h4 class="principal">Desgloce</h4>
                        </div>
                        
                        <div class="left-text d-md-flex">
                            <div class="name">
                                <ul>
                                    <li class="secundario">Pedido</li>
                                    <li class="secundario">Código de descuento</li>
                                    <li class="secundario">Descuento</li>
                                    <li class="secundario">Envío</li>
                                </ul>
                            </div>
                            <div class="price">
                                <ul>
                                    <li class="principal">$<?php echo $orden_de_compra[SUBTOTAL]; ?>.00</li>
                                    <li class="secundario"><?php echo $cupon_aplicado[CUPON]; ?></li>
                                    <li class="principal" id="descuento">$<?php echo $orden_de_compra[DESCUENTO]; ?>.00</li>
                                    <li class="principal">$170.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="estimation-right text-right">
                        <div class="right-title">
                            <h4 class="principal">Total</h4>
                            <h3 id="estimacion-subtotal" class="principal">$<?php echo $orden_de_compra[TOTAL]; ?>.00</h3>
                            <a id="continue" subtotal="{{subtotal}}" href="<?php echo $preference->init_point; ?>" class="template-btn2 off1 principal">Pagar <span>&rharu;</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>
<!-- Estimation Section End -->