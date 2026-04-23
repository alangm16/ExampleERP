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
        // Crea un ítem en la preferencia
        $item = new MercadoPago\Item();
        $item->title = $productos[$i]["NOMBRE"];
        $item->quantity = $productos[$i]["CANTIDAD"];
        $item->unit_price = $productos[$i]["PRECIO"]; 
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

    $subtotal = 0;
    for ($i=0; $i<count($productos); $i++) {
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
    //var_dump($orden_de_compra);
    //var_dump($productos);
?>

    <div class="page-title-area item-bg-3">
        <div class="container">
            <div class="page-title-content">
                <h2>Resumen</h2>
                <ul>
                    <li>
                        <a href="<?=$ref_rel?>inicio">
                            Inicio
                            <i class="fa fa-chevron-right"></i>
                        </a>
                    </li>
                    <li>Resumen</li>
                </ul>
            </div>
        </div>
    </div>


    <section class="cart-area ptb-100">
        <div class="cart-table table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th scope="col"></th>
                        <th scope="col">Numero de pedido</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Total</th>
                        <th scope="col">Metodo de pago</th>
                        <th scope="col"></th>
                    </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="product-thumbnail">
                    <label></label>
                    </td>
                    <td class="product-thumbnail">
                    <strong><?=$_REQUEST["orden"]?></strong>
                    </td>
                    <td class="product-name">
                        <strong><?= date_format(date_create($response["FECHA_CREACION"]), "d/m/Y") ?></strong>
                    </td>
                    <td class="product-price">
                    <strong>$<?=number_format($response["TOTAL"],2,'.',',')?></strong>
                    </td>
                    <td class="product-quantity">
                    <label><?=$response["PAGO_CON"]?></label>
                    </td>
                    <td class="product-thumbnail">
                    <label></label>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        <br/>
        <br/>
        <br/>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <form>
                        <div class="cart-table table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Producto</th>
                                        <th scope="col">Nombre</th>
                                        <th scope="col">Precio Unitario</th>
                                        <th scope="col">Cantidad</th>
                                        <th scope="col">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($productos as $producto): ?>
                                    <tr>
                                        <td class="product-thumbnail">
                                            <a href="#">
                                                <img src='https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/<?=$producto["IMAGEN"]?>' alt="item">
                                            </a>
                                            <!-- <a href="#">
                                                        <img src="assets/img/cart/1.png" alt="item">
                                            </a> -->
                                        </td>
                                        <td class="product-name">
                                            <a href="#"><?=$producto["NOMBRE"]?></a>
                                        </td>
                                        <td class="product-price">
                                            <span class="unit-amount">$<?=$producto["PRECIO"]?></span>
                                        </td>
                                        <td class="product-quantity">
                                            <div class="input-counter">
                                                <input type="text" disabled value="<?=$producto["CANTIDAD"]?>">
                                            </div>
                                        </td>
                                        <td class="product-subtotal">
                                            <span class="subtotal-amount">$<?=( number_format( intval($producto["CANTIDAD"]) * (double)filter_var($producto["PRECIO"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION), 2 ) )?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="cart-totals" style="margin-top: 20px !important; margin-left: auto; margin-right: auto;">
                            <h3>Totales</h3>
                            <ul>
                                <!-- <li>Informacion De Envio </li> -->
                                <li>Informacion De Envío </br>
                                    Nombre: <span><?=$response["NOMBRE"]?></span> </br> 
                                    Apellidos: <span><?=$response["APELLIDOS"]?></span> </br> 
                                    Correo: <span><?=$response["EMAIL"]?></span> </br> 
                                    Teléfono: <span><?=$response["TELEFONO"]?></span> </br> 
                                    Calle:        <span><?=$response["CALLE"]?></span> </br> 
                                    Número Exterior: <span><?=$response["NUM_EXTERIOR"]?> <?=$response["NUM_INTERIOR"]?></span></br>
                                    Ciudad: <span><?=$response["MUNICIPIO"]?></span></br>
                                    Estado: <span><?=$response["ESTADO"]?></span></br>
                                    País: <span><?=$response["PAIS"]?></span></br>
                                    Código postal: <span><?=$response["CODIGO_POSTAL"]?></span></br>
                                    
                                
                                </li>
                                <li>Subtotal <span>$<?=number_format( $response["SUBTOTAL"] ,2,'.',',')?></span></li>
                                <li>Costo de envío <span>$<?php echo $costo_envio["COSTO_ENVIO"] ?></span></li>
                                <li>Total <span><b>$<?=number_format($response["TOTAL"],2,'.',',')?></b></span></li>
                            </ul>
                            <input type="checkbox" id="check-condi"> He leído y estoy de acuerdo con los términos y condiciones.
                            <div class="d-flex">
                                <!-- <a href="<?php echo $preference->init_point; ?>" style="margin:auto;" class="default-btn">Pagar</a> -->
                                <a href="" style="margin:auto; margin-top: 3%;" class="default-btn" onclick="return OkCheck()">Pagar</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

<script>

    function OkCheck(){

        var checkBox = document.getElementById('check-condi').checked;

        if(checkBox == false) {

            Swal.fire({
                icon: 'error',
                title: '¡Error!',
                text: 'Debes Aceptar Los Terminos y Condiciones.',
            });

            return false;

        }else{

            window.location.href="<?php echo $preference->init_point; ?>";

            return true;
        }  
    }

</script>