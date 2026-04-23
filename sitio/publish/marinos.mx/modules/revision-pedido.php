<?php

if (!isset($_REQUEST["orden"])) {
    echo "<script>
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
//Obtener categoría
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver.'/public/config/getall/', false, $context);
$config = json_decode($response, true);
$response = file_get_contents($global_apiserver . '/public/ecommerce/orden-marinos/?orden=' . $_REQUEST["orden"], true, $context);
$response = json_decode($response, true)["data"];
$orden_de_compra = $response;
$productos = json_decode($response["PRODUCTOS_STATUS"], true);
$costo_envio = json_decode($response["COSTO_ENVIO"], true);
$cont_agotado = 0;
$cont_limitado = 0;
$cont_exist = 0;
foreach ($productos as $producto){
    if ($producto["PRODUCTO_STATUS"] == "agotado"){
        $cont_agotado = 1;
    }
    if ($producto["PRODUCTO_STATUS"] == "stocklimitado"){
        $cont_limitado = 1;
    }
    if ($producto["PRODUCTO_STATUS"] == "enexistencia"){
        $cont_exist = 1;
    }
}
// SDK de Mercado Pago
require '../../functions/vendor/autoload.php';

// Agrega credenciales
MercadoPago\SDK::setAccessToken($config[AccessToken][VALUE]);

// Crea un objeto de preferencia
$preference = new MercadoPago\Preference();

$array_productos_mercadopago = array();
    for ($i=0; $i < count($productos); $i++) {
        // Crea un í­tem en la preferencia
        if ($productos[$i]["PRODUCTO_STATUS"] == "enexistencia") {
            $item = new MercadoPago\Item();
            $item->title = $productos[$i]["NOMBRE"];
            $item->quantity = $productos[$i]["CANTIDAD"];
            $item->unit_price = (double) filter_var($productos[$i]["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); 
            array_push($array_productos_mercadopago, $item);
        } else if ($productos[$i]["PRODUCTO_STATUS"] == "stocklimitado") {
            $item = new MercadoPago\Item();
            $item->title = $productos[$i]["NOMBRE"];
            $item->quantity = $productos[$i]["stockConfirmado"];
            $item->unit_price = (double) filter_var($productos[$i]["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); 
            array_push($array_productos_mercadopago, $item);
        }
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

    $subtotal = $response["SUBTOTAL"];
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

<main class="main order">
    <div class="page-content mb-10 pb-2 pt-10">
        <div class="container">
            <div class="order-success text-center font-weight-bolder text-dark">
                <?php if ($cont_agotado == 1) {
                    if ($cont_exist == 1) {
                        echo "
                        <i class='fas fa-check'></i>
                            Tu orden fue confirmada, sin embargo ciertos productos se encuentran agotados.
                            <br/>
                            <br/>
                            Puedes pagar los productos indicados con existencia, o si deseas revisar productos similares, selecciona el producto para enviarnos un mensaje.
                        ";
                    }
                    else{
                        echo "
                        <i class='fas fa-xmark'></i>
                            No es posible hacer el pedido por falta de inventario.
                            <br/>
                            <br/>
                            Si deseas revisar productos similares, selecciona el producto para enviarnos un mensaje
                        ";
                    }
                    
                } else if($cont_limitado == 1) {
                    echo "
                    <i class='fas fa-check'></i>
                        Tu orden fue confirmada, sin embargo tuvo cambios a la cantidad de ciertos productos.
                        <br/>
                        <br/>
                        Puedes pagar los productos con las existencias indicadas, o selecciona el producto para enviarnos un mensaje.
                    ";
                } 
                else {
                    echo "
                    <i class='fas fa-check'></i>
                        ¡Gracias por tu compra! Puedes hacer el pago en el botón a continuación.
                    ";
                }
                ?>
            </div>    

            <div class="d-flex mt-10">
                    <?php if( floatval($response["TOTAL"]) > 0 ): ?>
                    <a href="<?=$preference->init_point?>"  class="btn btn-dark btn-rounded btn-icon-left btn-back" style="margin: auto;"><i class="fa-solid fa-credit-card"></i>Realizar el pago</a>
                    <?php else: ?>
                    <a href="<?=$ref_rel?>pago-cupon?orden=<?=$_REQUEST["orden"]?>" style="margin:auto;" class="btn btn-dark btn-rounded btn-icon-left btn-back mt-6"><i class="fa-solid fa-check-circle"></i>Confirmar pedido</a>
                    <?php endif; ?>
            </div>

            <ul class="order-view list-style-none">
                <li>
                    <label>Número de pedido</label>
                    <strong>
                        <?= $_REQUEST["orden"] ?>
                    </strong>
                </li>
                <li>
                    <label>Fecha</label>
                    <strong>
                        <?= date_format(date_create($response["FECHA_CREACION"]), "d/m/Y") ?>
                    </strong>
                </li>
                <li>
                    <label>Total</label>
                    <strong>$
                        <?= number_format($response["TOTAL"], 2, '.', ',') ?>
                    </strong>
                </li>
                <li>
                    <label>Método de pago</label>
                    <strong>
                        <?= $response["PAGO_CON"] ?>
                    </strong>
                </li>
            </ul>

            <div class="order-details-wrapper mb-5">
                <h4 class="title text-uppercase ls-25 mb-5">Detalles del pedido</h4>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th class="text-dark">Producto</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td>
                                    <span>
                                        <?= $producto["NOMBRE"] ?>
                                    </span>&nbsp;<strong>x
                                    <?php if ($producto["PRODUCTO_STATUS"] == "stocklimitado") {
                                        echo $producto["stockConfirmado"]; 
                                    }
                                    else{
                                        echo $producto["CANTIDAD"];
                                    }
                                    ?> 
                                    </strong>
                                </td>
                                <td>
                                    <?php if ($producto["PRODUCTO_STATUS"] == "enexistencia") {
                                        echo "<i class='fas fa-check-circle' style='padding-right: 10px;'></i><span style='color:green'>En existencia</span>";
                                    } else if ($producto["PRODUCTO_STATUS"] == "stocklimitado") {
                                        echo "<i class='fas fa-circle-exclamation' style='padding-right: 10px;'></i><span style='color:#FFA600'>Stock Limitado</span>";
                                        echo "<span style='color:#FFA600'>(Stock Solicitado: ";
                                        echo $producto["CANTIDAD"];
                                        echo ")</span>";
                                    } else {
                                        echo "<i class='fas fa-circle-exclamation' style='padding-right: 10px;'></i><span style='color:red'>No disponible</span>";
                                    } ?>
                                </td>
                                <td>$
                                    <?php if ($producto["PRODUCTO_STATUS"] == "stocklimitado") {
                                    echo (number_format(intval($producto["stockConfirmado"]) * (double) filter_var($producto["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION), 2));
                                    }
                                    else{
                                    echo (number_format(intval($producto["CANTIDAD"]) * (double) filter_var($producto["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION), 2));
                                    }
                                    ?> 
                                </td>
                            </tr>
                            <?php if ($producto["PRODUCTO_STATUS"] == "agotado" || $producto["PRODUCTO_STATUS"] == "stocklimitado") {
                                echo "
                                <tr class='d-flex' style='border-bottom: 0px'>
                                    <td class='m-auto'>
                                        <a target='_blank' href='https://api.whatsapp.com/send/?phone=";
                                        echo "5219982010290";
                                                                       
                                echo "&text="; 
                                if ($producto["PRODUCTO_STATUS"] == "stocklimitado") {
                                   echo "Hola! Mi ID de orden es: ";
                                   echo $response["ID"];
                                   echo ". Y me gustaría saber si poseen más inventario de ";
                                   echo $producto["NOMBRE"];
                                }
                                else{
                                    echo "Hola! Mi número de orden es: ";
                                    echo $response["ID"];
                                    echo ". Y me me gustaría si tienen en inventario productos similares a ";
                                    echo $producto["NOMBRE"];
                                }
                                     
                                echo " ' class='btn btn-dark btn-rounded btn-icon-left btn-back' style='background-color:#17A943 !important; font-size: 1.2rem; text-decoration: none; color: white;'>
                                            <i class='fa-solid fa-message' style='font-size: 1.2rem;'></i>
                                            CONTACTANOS POR ESTE PRODUCTO
                                        </a>
                                    </td>
                                </tr>";
                            } ?>
                        <?php endforeach; ?>
                        <?php if (floatval($response["DESCUENTO"]) > 0): ?>
                            <td>
                                <p>Descuento:</p>
                            </td>
                            <td>-$
                                <?= (number_format($response["DESCUENTO"], 2)) ?>
                            </td>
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
                            <th></th>
                            <td>$
                                <?= number_format($response["SUBTOTAL"], 2, '.', ',') ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Envío:</th>
                            <th></th>
                            <td>
                                <?php echo $costo_envio["TIPO_ENVIO"] . " - $" . $costo_envio["COSTO_ENVIO"] ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Método de pago:</th>
                            <th></th>
                            <td>
                                <?= $response["PAGO_CON"] ?>
                            </td>
                        </tr>
                        <tr class="total" >
                            <th class="border-no">Total:</th>
                            <th class="border-no"></th>
                            <td class="border-no">$
                                <?= number_format($response["TOTAL"], 2, '.', ',') ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div id="account-addresses">
                <div class="row">
                    <div class="col-sm-3"></div>
                    <div class="col-sm-6 mb-8">
                        <div class="ecommerce-address billing-address">
                            <h4 class="title title-underline ls-25 font-weight-bold">Datos de envío</h4>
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
                <div class="d-flex">
                    <?php if( floatval($response["TOTAL"]) > 0 ): ?>
                    <a href="<?=$preference->init_point?>" style=";" class="btn btn-dark btn-rounded btn-icon-left btn-back"><i class="fa-solid fa-credit-card"></i>Realizar el pago</a>
                    <?php else: ?>
                    <a href="<?=$ref_rel?>pago-cupon?orden=<?=$_REQUEST["orden"]?>"  class="btn btn-dark btn-rounded btn-icon-left btn-back mt-6"><i class="fa-solid fa-check-circle"></i>Confirmar pedido</a>
                    <?php endif; ?>
                </div>
                
            </div>
            
            <!-- End of Account Address -->

            <a href="./tienda" class="btn btn-dark btn-rounded btn-icon-left btn-back mt-6"><i
                    class="w-icon-long-arrow-left"></i>Regresar a la tienda</a>
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->