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
    //Obtener categoría
	$context = stream_context_create($opts);
	$response = file_get_contents($global_apiserver.'/public/ecommerce/orden-marinos/?orden='.$_REQUEST["orden"], false, $context);
    $response = json_decode($response, true)["data"];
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
	//$categorias = json_decode($reponse, true);

?>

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
    <!-- End of Breadcrumb -->

    <!-- Start of PageContent -->
    <div class="page-content mb-10 pb-2">
        <div class="container">
            <div class="order-success text-center font-weight-bolder text-dark">
                <i class="fas fa-xmark"></i>
                Tu pago fue rechazado. ¡Lamentamos los inconvenientes!
            </div>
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
                                 &nbsp;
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
            </div>
            <!-- End of Account Address -->

            <a href="./tienda" class="btn btn-dark btn-rounded btn-icon-left btn-back mt-6"><i class="w-icon-long-arrow-left"></i>Regresar a la tienda</a>
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->