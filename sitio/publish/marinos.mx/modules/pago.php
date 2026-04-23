<style>
    .carrito-no-hover{
        text-decoration: none;
    }
    .carrito-no-hover:hover{
        color: inherit;
    }
</style>

<?php 

if(!isset($_REQUEST["orden"])) {
    echo    "<script>
                window.location.replace('./inicio');
            </script>";
}


	$opts = [
		"http" => [
		"method" => "GET",
		"header" =>
		    "token: ".$token." \r\n"
		]
	];


    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver.'/public/config/getall/', false, $context);
    $config = json_decode($response, true);
    $response = file_get_contents($global_apiserver.'/public/ecommerce/orden/?orden='.$_REQUEST["orden"], false, $context);
    $response = json_decode($response, true)["data"];
    $orden_de_compra = $response;
    $productos = json_decode($response["PRODUCTOS"], true); //obtiene ID,NOMBRE,PRECIO Y CANTIDAD DE PRODUCTOS
    $costo_envio = json_decode($response["COSTO_ENVIO"], true);
    // SDK de Mercado Pago
    require '../../functions/vendor/autoload.php';

    // Agrega credenciales
    MercadoPago\SDK::setAccessToken($config[AccessToken][VALUE]);

    // Crea un objeto de preferencia
    $preference = new MercadoPago\Preference();


    //$productos_en_orden = json_decode($orden_de_compra[PRODUCTOS], true);
    //$cupon_aplicado = json_decode($orden_de_compra[CUPON], true);
    //$costos_extra = $orden_de_compra[COSTOS_EXTRA];
    
    $array_productos_mercadopago = array();
    for ($i=0; $i < count($productos); $i++) {
        // Crea un í­tem en la preferencia
        
        $item = new MercadoPago\Item();
        $item->title = $productos[$i]["NOMBRE"];
        $item->quantity = $productos[$i]["CANTIDAD"];
        $item->unit_price = (double)filter_var($productos[$i]["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); 
        array_push($array_productos_mercadopago, $item);
            
    }

    if($costo_envio["TIPO_ENVIO"] != 0){
        $title = "Envio" . " " . $costo_envio["TIPO_ENVIO"];
        $item = new MercadoPago\Item();
        $item->title = $title;
        $item->quantity = 1;
        $item->unit_price = $costo_envio["COSTO_ENVIO"];
        array_push($array_productos_mercadopago, $item);
    }

    if(floatval($response["DESCUENTO"]) > 0){
        $item = new MercadoPago\Item();
        $item->title = "Descuento";
        $item->quantity = 1;
        $item->unit_price = - floatval($response["DESCUENTO"]); 
        array_push($array_productos_mercadopago, $item);
    }

    $subtotal = 0;
    for ($i=0; $i<count($productos); $i++) {
        $subtotal += $productos[$i]["CANTIDAD"] * $productos[$i]["PRECIO"];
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
    $preference->external_reference = "orden-".$orden_de_compra["ID"];
    $preference->items = $array_productos_mercadopago;
    $preference->back_urls = array(
        "success" => $config[PaymentSuccessLink][VALUE]."?orden=".$_REQUEST["orden"],
        "failure" => $config[PaymentFailureLink][VALUE]."?orden=".$_REQUEST["orden"],
        "pending" => $config[PaymentPendingLink][VALUE]."?orden=".$_REQUEST["orden"]
    );
    $preference->auto_return = "approved";
    $preference->notification_url = $global_apiserver."/webhook/mp_ecommerce/notificaciones/".$orden_de_compra["NOTIFICACION"]."/";
    $preference->save();
 
    //var_dump($preference);



?>

<style>
    .divrealizarpago{
        display: flex;
        justify-content: center;
    }

</style>

<!-- Start of Main -->
<main class="main order">
    <!-- Start of Breadcrumb -->
    <nav class="breadcrumb-nav">
        <div class="container">
            <ul class="breadcrumb shop-breadcrumb bb-no">
                <li class="passed"><a class="carrito-no-hover">Carrito</a></li>
                <li class="passed"><a class="carrito-no-hover">Datos de Envío</a></li>
                <li class="active"><a class="carrito-no-hover">Resumen</a></li>
            </ul>
        </div>
        
    </nav>
    <!-- End of Breadcrumb -->]
    <div class="page-content mb-10 pb-2 pt-10">
        <div class="container">
            <div class="order-success text-center font-weight-bolder text-dark">
                <i class='fas fa-fa-check'></i>
                Tu orden ha sido recibida
                <br/>
                <br/>
                Te mandaremos un correo en cuanto la orden haya sido confirmada contra inventario.
            </div>
        </div>  
    </div>  

    <!-- Start of PageContent -->
    <div class="page-content mb-10 pb-2">
        <div class="container">
            <!-- End of Order Success -->

            <ul class="order-view list-style-none">
                <li>
                    <label>Número de pedido</label>
                    <strong><?=$_REQUEST["orden"]?></strong>
                </li>
                <!-- <li>
                    <label>Status</label>
                    <strong>On hold</strong>
                </li> -->
                <li>
                    <label>Fecha</label>
                    <strong><?= date_format(date_create($response["FECHA_CREACION"]), "d/m/Y") ?></strong>
                </li>
                <li>
                    <label>Total</label>
                    <strong>$<?=number_format($response["TOTAL"],2,'.',',')?></strong>
                </li>
                <li>
                    <label>Método de pago</label>
                    <strong><?=$response["PAGO_CON"]?></strong>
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
                        <?php foreach($productos as $producto): ?>
                        <tr>
                            <td>
                                <span><?=$producto["NOMBRE"]?></span>&nbsp;<strong>x <?=$producto["CANTIDAD"]?></strong><!-- <br>
                                Vendor : <a href="#">Vendor 1</a> -->
                            </td>
                            <td>$<?=( number_format( intval($producto["CANTIDAD"]) * (double)filter_var($producto["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION), 2 ) )?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(floatval($response["DESCUENTO"]) > 0): ?>
                        <td>
                            <p>Descuento:</p>
                        </td>
                        <td>-$<?=( number_format($response["DESCUENTO"] , 2 ) )?></td>
                        <?php endif; ?>
                        <!-- <tr>
                            <td>
                                <a href="#">Brown Backpack</a>&nbsp;<strong>x 1</strong><br>
                                Vendor : <a href="#">Vendor 1</a>
                            </td>
                            <td>$60.00</td>
                        </tr> -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Subtotal:</th>
                            <td>$<?=number_format( $response["SUBTOTAL"] ,2,'.',',')?></td>
                        </tr>
                        <tr>
                            <th>Envío:</th>
                            <td><?php echo $costo_envio["TIPO_ENVIO"]." - $".$costo_envio["COSTO_ENVIO"] ?></td>
                        </tr>
                        <tr>
                            <th>Método de pago:</th>
                            <td><?=$response["PAGO_CON"]?></td>
                        </tr>
                        <tr class="total">
                            <th class="border-no">Total:</th>
                            <td class="border-no">$<?=number_format($response["TOTAL"],2,'.',',')?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div id="account-addresses">
                <div class="row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-6">
                        <div class="ecommerce-address billing-address">
                            <h4 class="title title-underline ls-25 font-weight-bold text-center">Datos de envío</h4>
                            <address class="mb-4">
                                <table class="address-table">
                                    <tbody>
                                        <tr>
                                            <td><span class="font-weight-bold">Nombre:</span> <?=$response["NOMBRE"]?> <?=$response["APELLIDOS"]?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="font-weight-bold">Calle:</span> <?=$response["CALLE"]?> &nbsp <span class="font-weight-bold">No. Ext.:</span> <?=$response["NUM_EXTERIOR"]?> &nbsp <span class="font-weight-bold">No. Int.:</span> <?=$response["NUM_INTERIOR"]?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="font-weight-bold">Municipio:</span> <?=$response["MUNICIPIO"]?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="font-weight-bold">Estado:</span> <?=$response["ESTADO"]?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="font-weight-bold">Pais:</span> <?=$response["PAIS"]?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="font-weight-bold">Código Postal:</span> <?=$response["CODIGO_POSTAL"]?></td>
                                        </tr>
                                        <tr>
                                            <td><span class="font-weight-bold">Contacto:</span> <?=$response["TELEFONO"]?></td>
                                        </tr>
                                        <tr class="email">
                                            <td><span class="font-weight-bold">Email:</span> <?=$response["EMAIL"]?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </address>
                        </div>
                    </div>
                    <div class="col-sm-3"></div>
                </div>
            </div>
            <!-- End of Account Address -->
            <!-- <div class="divrealizarpago">
                <?php if( floatval($response["TOTAL"]) > 0 ): ?>
                <a href="<?=$preference->init_point?>"  class="btn btn-dark btn-rounded btn-icon-left btn-back"><i class="fa-solid fa-credit-card"></i>Realizar el pago</a>
                <?php else: ?>
                <a href="<?=$ref_rel?>pago-cupon?orden=<?=$_REQUEST["orden"]?>"  class="btn btn-dark btn-rounded btn-icon-left btn-back mt-6"><i class="fa-solid fa-check-circle"></i>Confirmar pedido</a>
                <?php endif; ?>
            </div> -->
            
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->