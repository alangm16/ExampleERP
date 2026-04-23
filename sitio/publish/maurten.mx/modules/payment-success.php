<?php
if (!session_id()) {
    session_start();
}

// Validación inmediata - redirigir si no hay orden
if (!isset($_REQUEST["orden"]) || empty($_REQUEST["orden"])) {
    echo "<script>window.location.replace('./inicio');</script>";
    exit;
}

// Si el usuario está logueado pero no hay id_usuario en URL, agregarlo
$id_usuario = $_SESSION["id_usuario"] ?? 0;
if($id_usuario && $id_usuario != 0 && !isset($_REQUEST["id_usuario"])) {
    $url_params = "orden=" . $_REQUEST["orden"] . "&id_usuario=" . $id_usuario;
    if(isset($_REQUEST["uuid"])) {
        $url_params .= "&uuid=" . $_REQUEST["uuid"];
    }
    echo "<script>window.location.replace('./payment-success?" . $url_params . "');</script>";
    exit;
}

// Validar estatus del pedido y redirigir si es necesario
require '../../functions/apiserver.php';
$orden_id = $_REQUEST["orden"];
$id_usuario_url = $_REQUEST["id_usuario"] ?? null;
$uuid = $_REQUEST["uuid"] ?? null;

$opts_estatus = [
    "http" => [
        "method" => "GET",
        "header" => "token: " . $token . "\r\n"
    ]
];
$context_estatus = stream_context_create($opts_estatus);

$url_carrito_estatus = $global_apiserver . '/public/nodum/pedido/carrito_completo/?id_orden=' . $orden_id;
if($id_usuario_url && $id_usuario_url != '0' && $id_usuario_url != 'null') {
    $url_carrito_estatus .= '&id_usuario=' . $id_usuario_url;
}
if($uuid) {
    $url_carrito_estatus .= '&uuid=' . $uuid;
}

$response_estatus = @file_get_contents($url_carrito_estatus, false, $context_estatus);
$estatus_data = @json_decode($response_estatus, true);

if(isset($estatus_data['response']) && $estatus_data['response'] === 'success' && isset($estatus_data['data']['ESTATUS']))
{
    $estatus = $estatus_data['data']['ESTATUS'];
    
    // Construir URL base con parámetros
    $url_base = "orden=" . $orden_id;
    if($id_usuario_url && $id_usuario_url != '0' && $id_usuario_url != 'null') {
        $url_base .= "&id_usuario=" . $id_usuario_url;
    }
    if($uuid) {
        $url_base .= "&uuid=" . $uuid;
    }
    
    // Redirigir según estatus (solo si NO es ENTREGADO, ENVIADO o PREPARANDO)
    if($estatus === 'BORRADOR')
    {
        echo "<script>window.location.replace('./payment?" . $url_base . "');</script>";
        exit;
    }
    elseif($estatus === 'PENDIENTE')
    {
        echo "<script>window.location.replace('./payment-pending?" . $url_base . "');</script>";
        exit;
    }
    elseif($estatus === 'CANCELADO')
    {
        echo "<script>window.location.replace('./payment-rejected?" . $url_base . "');</script>";
        exit;
    }
    // Si es ENTREGADO, ENVIADO o PREPARANDO, continuar en payment-success.php (no redirigir)
}
else
{
    // Si no se puede obtener el estatus, redirigir al inicio
    echo "<script>window.location.replace('./inicio');</script>";
    exit;
}
?>

<style>
    .realizar-pago {
        display: flex;
        justify-content: center;
    }
</style>

<body class="payment-success">
    <div class="page-wrapper">
        <main>
            <!-- breadcrumb-area-start -->
            <div class="d-flex justify-content-center mt-2 mb-2">
                <div class="alert alert-pago d-flex align-items-start">
                    <div class="icono">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check2-circle" viewBox="0 0 16 16">
                            <path d="M2.5 8a5.5 5.5 0 0 1 8.25-4.764.5.5 0 0 0 .5-.866A6.5 6.5 0 1 0 14.5 8a.5.5 0 0 0-1 0 5.5 5.5 0 1 1-11 0" />
                            <path d="M15.354 3.354a.5.5 0 0 0-.708-.708L8 9.293 5.354 6.646a.5.5 0 1 0-.708.708l3 3a.5.5 0 0 0 .708 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="titulo">Pago exitoso</h4>
                        <p>¡Gracias por tu compra! Tu pago fue procesado correctamente.</p>
                    </div>
                </div>
            </div>

            <!-- breadcrumb-area-end -->

            <!-- Start of PageContent -->
            <div class="page-content mb-10 pb-2" id="vue-content">
                <div class="card border col-12">
                    <!-- End of Order Success -->
                    <h4 style="font-weight: 600;">Detalles de pedido</h4>
                    <div class="row pb-2">
                        <div class="col-lg-3 d-flex  align-items-center flex-column">
                            <label>Número de pedido</label>
                            <strong>{{orderId}}</strong>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center flex-column">
                            <label>Fecha</label>
                            <strong>{{formatear_fecha(informacion_cliente.FECHA)}}</strong>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center flex-column">
                            <label>Total</label>
                            <strong>${{formatear_total(total)}}</strong>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center flex-column">
                            <label>Método de pago</label>
                            <strong>Openpay</strong>
                        </div>
                    </div>

                    <!-- End of Order View -->
                    <div class="order-details-wrapper mb-5 ">
                        <table class="order-table col-12">
                            <thead>
                                <tr>
                                    <th>Productos</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="producto in items_carrito">
                                    <td>
                                        <a :href="'./producto/' + producto.ID_PRODUCTO" target="_blank">{{producto.NOMBRE_PRODUCTO}}</a>&nbsp;
                                        <br>
                                        <label>Cantidad: {{producto.CANTIDAD}}</label><span style="padding-left: 2rem;"><label>Precio unitario: {{producto.PRECIO_REFERENCIA}}</label></span>
                                    </td>
                                    <td>
                                        ${{(producto.PRECIO_REFERENCIA * producto.CANTIDAD).toFixed(2)}}
                                    </td>
                                    
                                <tr>
                                    <td colspan="2">
                                        <hr>
                                    </td>
                                </tr>
                                </tr>

                            </tbody>
                            <tfoot>


                                <tr>
                                    <th>Subtotal:</th>
                                    <td>${{formatear_total(subtotal)}}</td>
                                </tr>
                                <tr v-if="cupon_info && cupon_info.CODIGO">
                                    <th>Cupón aplicado:</th>
                                    <td><strong style="color:#000000;">{{cupon_info.CODIGO}}</strong></td>
                                </tr>
                                <tr>
                                    <th>Descuento:</th>
                                    <td v-if="cupon_info && cupon_info.VALOR_ORIGINAL">
                                        <span v-if="cupon_info.TIPO === 'Porcentaje'">-{{formatear_total(cupon_info.VALOR_ORIGINAL)}}%</span>
                                        <span v-else>-${{formatear_total(cupon_info.VALOR_ORIGINAL)}}</span>
                                    </td>
                                    <td v-else>
                                        -${{formatear_total(descuento)}}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Envío:</th>
                                    <td>${{formatear_total(costo_envio)}}</td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <hr>
                                    </td>
                                </tr>
                                <tr class="total">
                                    <th class="border-no">Total:</th>
                                    <td class="border-no">${{formatear_total(total)}}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- START of Account Address -->

                    <!-- End of Account Address -->

                </div>
                <div class="card border mt-5 col-12">
                    <div class="order-details-wrapper mb-5">
                        <h4 class="" style="font-weight: 600;">Detalles de envío</h4>
                        <div class="row flex-column flex-md-row">
                            <div class="card border col-5 mb-3 mb-md-0" v-if="tarjetas_regalo_info && tarjetas_regalo_info.NOMBRE_DESTINATARIO">
                                <div class="card-body">
                                    <table class="order-table">
                                        <tbody>
                                            <tr>
                                                <th colspan="2" style="padding-top: 20px; border-bottom: 2px solid #ccc; color: black;">
                                                    Datos del destinatario:
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Nombre:</th>
                                                <td style="text-align: left;">{{tarjetas_regalo_info.NOMBRE_DESTINATARIO}}</td>
                                            </tr>
                                            <tr>
                                                <th>Correo:</th>
                                                <td style="text-align: left;">{{tarjetas_regalo_info.EMAIL_DESTINATARIO}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card border" :class="tarjetas_regalo_info && tarjetas_regalo_info.NOMBRE_DESTINATARIO ? 'col-6' : 'col-12'">
                                <div class="card-body">
                                    <table class="order-table" v-if="direccion_cliente.CALLE && direccion_cliente.NUMERO_EXTERNO">
                                        <tbody>
                                            <tr>
                                                <th colspan="2" style="padding-top: 20px; border-bottom: 2px solid #ccc; color: black;">
                                                    Datos del Envío:
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Nombre:</th>
                                                <td style="text-align: left;">{{informacion_cliente.NOMBRE}}</td>
                                            </tr>
                                            <tr>
                                                <th>Dirección:</th>
                                                <td style="text-align: left;">
                                                    <span v-if="direccion_cliente.CALLE">{{direccion_cliente.CALLE}}</span>
                                                    <span v-if="direccion_cliente.NUMERO_EXTERNO">, {{direccion_cliente.NUMERO_EXTERNO}}</span>
                                                    <span v-if="direccion_cliente.NUMERO_INTERNO"> {{direccion_cliente.NUMERO_INTERNO}}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th></th>
                                                <td style="text-align: left;">
                                                    <span v-if="direccion_cliente.MUNICIPIO">{{direccion_cliente.MUNICIPIO}}</span>,
                                                    <span v-if="direccion_cliente.ESTADO">{{direccion_cliente.ESTADO}}</span>,
                                                    <span v-if="direccion_cliente.COLONIA">{{direccion_cliente.COLONIA}}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Código Postal:</th>
                                                <td style="text-align: left;"><span v-if="direccion_cliente.CODIGO_POSTAL">{{direccion_cliente.CODIGO_POSTAL}}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Teléfono:</th>
                                                <td style="text-align: left;">{{informacion_cliente.TELEFONO}}</td>
                                            </tr>
                                            <tr>
                                                <th>Correo:</th>
                                                <td style="text-align: left;">{{informacion_cliente.EMAIL}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table v-else>
                                        <tbody>
                                            <tr>
                                                <th colspan="2" style="padding-top: 20px; border-bottom: 2px solid #ccc; color: black;">
                                                    Datos del Envío:
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>Nombre:</th>
                                                <td style="text-align: left;">{{informacion_cliente.NOMBRE}}</td>
                                            </tr>
                                            <tr>
                                                <th>Teléfono:</th>
                                                <td style="text-align: left;">{{informacion_cliente.TELEFONO}}</td>
                                            </tr>
                                            <tr>
                                                <th>Correo:</th>
                                                <td style="text-align: left;">{{informacion_cliente.EMAIL}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    <button type="submit" class="btn btn-regreso"><a href="tienda">REGRESAR A LA TIENDA</a></button>
                </div>


            </div>
            <!-- End of PageContent -->

        </main>

    </div>

    <script src="payment-success.js"></script>



</body>