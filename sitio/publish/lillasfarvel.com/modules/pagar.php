
<?php

$data = array(
    'orden'=>$_REQUEST["orden"]
);
$opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
];
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver.'/public/ecommerce/orden/?'.http_build_query($data), false, $context);
$orden_de_compra = json_decode($reponse, true)["data"];

$reponse = file_get_contents($global_apiserver.'/public/config/getall/', false, $context);
$config = json_decode($reponse, true);

// var_dump($orden_de_compra);

$precio_min = $PRECIO_MAX_MIN["MIN"];
$precio_max = $PRECIO_MAX_MIN["MAX"];


if ($_REQUEST["p1"] != "" && $_REQUEST["p2"] != "") {
    
    if ($_REQUEST["p1"] != "") {
        $precio_min = $_REQUEST["p1"];
    }

    if ($_REQUEST["p2"] != "") {
        $precio_max = $_REQUEST["p2"];
    }
}
    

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
    $item->title = $productos_en_orden[$i]["NOMBRE"];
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


?>

<script type="text/javascript">
  fbq('track', 'Resumen de compra LillasFarvel');
</script>


<div class="banner-wrapper has_background" style="margin-top: 100px; background-color: #fff;" >
    <div class="kreen-heading style-01" style="padding-top: 20px; padding-bottom: 10px;">
        <div class="heading-inner">
             <h3 class="title text-center"> 
               Revisa tu orden y completa tu pago
            </h3>
            <div role="navigation" aria-label="Breadcrumbs" class="breadcrumb-trail breadcrumbs">
            <ul class="trail-items breadcrumb">
                <li class="trail-item trail-begin"><a href="."><span>Inicio</span></a></li>
                <li class="trail-item trail-end active"><span>Checkout</span>
                <li class="trail-item trail-end active"><span>Pagar</span>
                </li>
            </ul>
        </div>
        </div>
    </div>
</div>
<main class="site-main  main-container no-sidebar" ng-controller="pagar_controller" ng-init="init();">
    <div class="container">
        <div class="row">
            <div class="main-content col-md-12">
                <div class="page-main-content">
                    <div class="kreen">
                        <form name="checkout" class="checkout kreen-checkout" novalidate="novalidate">
                            <div class="col2-set" id="customer_details">
                                <div class="col-1">
                                    <div class="kreen-billing-fields">
                                        <h3>Datos personales</h3>
                                        <div class="kreen-billing-fields__field-wrapper" style="height: 400px;">
                                            <p class="form-row form-row-first" id="billing_first_name_field" data-priority="10">
                                                <label for="billing_first_name" class="">Nombre: <?php echo $orden_de_compra["NOMBRE"] . " " . $orden_de_compra["APELLIDOS"];?> </label>
                                            </p>
                                            <p class="form-row form-row-first" id="billing_first_name_field" data-priority="10" style="width: calc(100% - 15px);">
                                                <label for="billing_first_name" class="">Contacto: <?php echo $orden_de_compra["TELEFONO"] . " / " . $orden_de_compra["EMAIL"];?> </label>
                                            </p>
                                            <p class="form-row form-row-first" id="billing_first_name_field" data-priority="10" style="width: calc(100% - 15px);">
                                                <label for="billing_first_name" class="">
                                                    Dirección: <?php echo $orden_de_compra["CALLE"] . " No. ext" . $orden_de_compra["NUM_EXTERIOR"] . " No. int" . $orden_de_compra["NUM_INTERIOR"];?> <br/>
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $orden_de_compra["MUNICIPIO"] . " " . $orden_de_compra["ESTADO"] . " C.P." . $orden_de_compra["CODIGO_POSTAL"];?> <br/>
                                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $orden_de_compra["PAIS"]; ?> 
                                                </label>
                                            </p>
                                            <p class="form-row form-row-first" id="billing_first_name_field" data-priority="10" style="width: calc(100% - 15px);">
                                                <label for="billing_first_name" class="">
                                                    Notas adicionales: <?php echo $orden_de_compra["NOTAS_CLIENTE"];?> <br/>
                                                </label>
                                            </p>  
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h3 id="order_review_heading">Tu orden de compra</h3>
                            <div id="order_review" class="kreen-checkout-review-order">
                                <table class="shop_table kreen-checkout-review-order-table">
                                    <thead>
                                    <tr>
                                        <th class="product-name">Producto</th>
                                        <th class="product-total">Total</th>
                                    </tr>
                                    </thead>
                                    <tbody id="tbody-carrito-checkout">
                                        <?php
                                        // $orden_de_compra
                                        // $productos_en_orden

                                        // $subtotal = 0;
                                        for ($i=0; $i<count($productos_en_orden); $i++) { 
                                            echo '<tr>';
                                            echo '<td class="product-name" width="85%">';
                                            echo '    '.$productos_en_orden[$i][NOMBRE].'&nbsp; ';
                                            echo '    <strong class="product-quantity">×'.$productos_en_orden[$i][CANTIDAD].'</strong>';
                                            echo '</td>';
                                            echo '<td class="product-total">';
                                            echo '    <span class="kreen-Price-amount amount">';
                                            echo '        <span class="kreen-Price-currencySymbol">$</span>'.$productos_en_orden[$i][PRECIO];
                                            echo '    </span>';
                                            echo '</td>';
                                            echo '</tr>';

                                            // $subtotal += $productos_en_orden[$i][CANTIDAD] * $productos_en_orden[$i][PRECIO];
                                        }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                    <tr class="cart-subtotal" style="background-color: #eeeeee;">
                                        <th>RESUMEN</th>
                                        <th></th>
                                    </tr>    
                                    <tr class="cart-subtotal">
                                        <th>Subtotal</th>
                                        <td><span class="kreen-Price-amount amount"><span
                                                class="kreen-Price-currencySymbol">$</span><?php echo $subtotal; ?></span></td>
                                    </tr>                                    
                                    <?php if ($orden_de_compra[CUPON] != ""): ?>
                                        <tr class="cart-subtotal" id="tr-descuento">
                                            <th>Descuento (<?php echo $cupon_aplicado[CUPON]; ?>)</th>
                                            <td>
                                                <span class="kreen-Price-amount amount" id="span-descuento">
                                                    $<?php echo $descuento; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endif;?>
                                    <?php
                                    // var_dump($costos_extra);
                                        for ($i=0; $i < count($costos_extra) ; $i++) { 
                                            echo '
                                                <tr class="cart-subtotal" id="tr-descuento">
                                                    <th>'.$costos_extra[$i][CONCEPTO].'</th>
                                                    <td>
                                                        <span class="kreen-Price-amount amount" id="span-descuento">
                                                            $'.$costos_extra[$i][VALUE].'
                                                        </span>
                                                    </td>
                                                </tr>
                                            ';
                                        }
                                    ?>
                                    <tr class="order-total">
                                        <th>Total (iva incluido)</th>
                                        <td><strong><span class="kreen-Price-amount amount"><span
                                                class="kreen-Price-currencySymbol">$</span><?php echo $total; ?></span></strong>
                                        </td>
                                    </tr>
                                    </tfoot>
                                </table>
                                
                                <input type="hidden" name="lang" value="en">
                                <div id="payment" class="kreen-checkout-payment">
                                    <div class="form-row place-order">
                                        <div class="kreen-terms-and-conditions-wrapper" style="padding: 20px 35px;">
                                             <a style="border-radius: 8px; background-color: #d6c792; padding: 10px; color: #fff;" href="<?php echo $preference->init_point; ?>">Pagar</a>
                                        </div>
                                     </div> 
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>