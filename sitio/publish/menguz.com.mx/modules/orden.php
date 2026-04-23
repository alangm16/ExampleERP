<?php

    $opts = [
        "http" => [
        "method" => "GET",
        "header" =>
        "token: ".$token." \r\n"
        ]
    ];

    $context = stream_context_create($opts);

    $response = file_get_contents($global_apiserver.'/public/ecommerce/orden/?orden='.$_REQUEST["orden"], false, $context);
    //$response = file_get_contents($global_apiserver.'/public/ecommerce/orden/?orden='.$_REQUEST["orden"], false, $context);
    $response = json_decode($response, true)["data"];

    $productos = json_decode($response["PRODUCTOS"], true);
    $costo_envio = json_decode($response["COSTO_ENVIO"], true);

?>

<div class="page-title-area item-bg-3">
    <div class="container">
        <div class="page-title-content">
            <h2> Ordenes </h2>
        </div>
    </div>
</div>


<section class="cart-area ptb-100">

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
                                            <img src="assets/img/cart/1.png" alt="item">
                                        </a>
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

                        <h3> Totales | <?=$response["ID"]?> </h3>
                            
                        <ul>
                            <li>Informacion De Envío </br> </br>
                                Fecha: <span> <?= date_format(date_create($response["FECHA_CREACION"]), "d/m/Y") ?> </span> </br> 
                                Método de pago: <span><?=$response["PAGO_CON"]?> </span> </br> 
                                Nombre: <span> <?=$response["NOMBRE"]?> </span> </br> 
                                Apellidos: <span> <?=$response["APELLIDOS"]?> </span> </br> 
                                Correo: <span> <?=$response["EMAIL"]?> </span> </br> 
                                Teléfono: <span> <?=$response["TELEFONO"]?> </span> </br> 
                                Calle: <span> <?=$response["CALLE"]?> </span> </br> 
                                Número Exterior: <span> <?=$response["NUM_EXTERIOR"]?> <?=$response["NUM_INTERIOR"]?> </span></br>
                                Ciudad: <span> <?=$response["MUNICIPIO"]?> </span></br>
                                Estado: <span> <?=$response["ESTADO"]?> </span></br>
                                País: <span> <?=$response["PAIS"]?> </span></br>
                                Código postal: <span> <?=$response["CODIGO_POSTAL"]?> </span></br>
                            </li>
                            <li>Subtotal <span> $<?=number_format( $response["SUBTOTAL"] ,2,'.',',')?> </span></li>
                            <li>Costo de envío <span> $<?php echo $costo_envio["COSTO_ENVIO"] ?> </span></li>
                            <li>Total <span><b> $<?=number_format($response["TOTAL"],2,'.',',')?> </b></span></li>

                        </ul>

                        <div class="d-flex">
                            <a href="./usuario" style="margin:auto; margin-top: 3%;" class="default-btn"> Regresar a compras anteriores. </a>
                        </div>

                    </div>

                </form>

            </div>
        </div>
    </div>

</section>