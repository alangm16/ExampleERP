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
	$response = file_get_contents($global_apiserver.'/public/ecommerce/orden/?orden='.$_REQUEST["orden"], false, $context);
    $response = json_decode($response, true)["data"];
    $productos = json_decode($response["PRODUCTOS"], true);
    $costo_envio = json_decode($response["COSTO_ENVIO"], true);
	//$categorias = json_decode($reponse, true);

?>

<div class="page-title-area item-bg-3">
    <div class="container">
        <div class="page-title-content">
            <h2>Pago Pendiente</h2>
        </div>
    </div>
</div>
<!-- Start of Main -->
<main class="main order">

    <!-- Start of PageContent -->
    <div class="page-content mb-10 pb-2">
        <div class="container">
            <br>
            <br>
            <div class="section-title">
                <h2 class="text-class" style="color: #164A41 !important;">Tu pago está siendo procesado, ¡Te notificaremos cuando esté listo!</h2>
            </div>
            <p class="text-center pb-2" style="color: #580628;">Una vez acreditado el tiempo máximo de envío es de 48 horas hábiles.</p>
            <section class="cart-area ptb-100" style="padding: 10px">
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
                            </form>
                        </div>
                    </div>
                </div>
            </section>
            <div style="display: flex !important;justify-content: center !important;">   
                <div class="info-envio" style="">
                    <h3>Informacion De Envío </h3>
                    <table class="address-table">
                        <tbody>
                            <tr>
                                <th>Nombre:</th>
                                <td>ㅤ<?=$response["NOMBRE"]?> <?=$response["APELLIDOS"]?></td>
                            </tr>
                            <tr>
                                <th>Calle y numero:</th>
                                <td>ㅤ<?=$response["CALLE"]?> <?=$response["NUM_EXTERIOR"]?> <?=$response["NUM_INTERIOR"]?></td>
                            </tr>
                            <tr>
                                <th>Municipio:</th>
                                <td>ㅤ<?=$response["MUNICIPIO"]?></td>
                            </tr>
                            <tr>
                                <th>Estado:</th>
                                <td>ㅤ<?=$response["ESTADO"]?></td>
                            </tr>
                            <tr>
                                <th>Pais:</th>
                                <td>ㅤ<?=$response["PAIS"]?></td>
                            </tr>
                            <tr>
                                <th>Codigo Postal:</th>
                                <td>ㅤ<?=$response["CODIGO_POSTAL"]?></td>
                            </tr>
                            <tr>
                                <th>Telefono:</th>
                                <td>ㅤ<?=$response["TELEFONO"]?></td>
                            </tr>
                            <tr class="email">
                                <th>Email:</th>
                                <td>ㅤ<?=$response["EMAIL"]?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>      
            <!-- End of Account Address -->
            <br>
            <div style="display: flex;justify-content: center;">                                   
            <a href="./catalogo" class="btn btn-dark btn-rounded btn-icon-left btn-back mt-6" style="display: flex;justify-content: center; width: 200px"><i class="w-icon-long-arrow-left"></i>Regresar a la tienda</a>
            </div>
            <div class="text-center pt-5">
                <span  style="color: #580628;"> Si requieres factura de tu compra, envíanos tu comprobante de situación fiscal a </span> 
                <a class="text-center" href="mailto:web@menguz.com.mx" style="color: #8C0E42;"> web@menguz.com.mx </a>
            </div>
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->
<style>
    .info-envio {
  background: #ffffff;
  padding: 40px;
  width: 450px;
  max-width: 620px;
  -webkit-box-shadow: 0 2px 48px 0 rgba(0, 0, 0, 0.08);
  box-shadow: 0 2px 48px 0 rgba(0, 0, 0, 0.08);
  border-radius: 5px;
}
  .info-envio h3 {
  margin-bottom: 25px;
  font-size: 20px;
  font-weight: 700;

}
</style>

