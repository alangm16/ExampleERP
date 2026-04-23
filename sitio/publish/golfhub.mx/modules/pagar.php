<style>
       [v-cloak] {
  display: none;
}

    /* Loading Screen Styles */
    .loading-screen {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #22655e;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 0.5s ease-out, transform 0.3s ease-out;
        backdrop-filter: blur(5px);
    }

    .loading-screen.hidden {
        opacity: 0;
        transform: scale(0.95);
        pointer-events: none;
    }

    .loading-logo {
        width: 180px;
        height: auto;
        margin-bottom: 40px;
        opacity: 1;
        filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.1));
        animation: logoFloat 3s ease-in-out infinite;
        max-width: 90vw;
    }

    .loading-spinner {
        width: 50px;
        height: 50px;
        border: 3px solid rgba(250, 245, 228, 0.3);
        border-top: 3px solid #FAF5E4;
        border-radius: 50%;
        animation: spin 1.2s linear infinite;
        margin-bottom: 0;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes logoFloat {
        0%, 100% { 
            transform: translateY(0px);
            opacity: 1;
        }
        50% { 
            transform: translateY(-10px);
            opacity: 0.9;
        }
    }

    /* Responsive adjustments for loading */
    @media (max-width: 768px) {
        .loading-logo {
            width: 140px;
            margin-bottom: 30px;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border-width: 2px;
        }
    }

    @media (max-width: 480px) {
        .loading-logo {
            width: 120px;
            margin-bottom: 25px;
        }
        
        .loading-spinner {
            width: 35px;
            height: 35px;
        }
    }
    hr {
        margin: 1rem 0;
        color: inherit;
        background-color: currentColor;
        border: 0;
        opacity: .25;
    }
    hr:not([size]) {
        height: 1px;
    }
</style>
<?php

$opts = [
    "http" => [
      "method" => "GET",
      "header" => 
      "token: ".$token." \r\n"
    ]
];
$context = stream_context_create($opts);

if(isset($_REQUEST["pagar"])){
$data = array(
    'id'=>$_REQUEST["pagar"]
);

$response = file_get_contents($global_apiserver.'/public/golfhub/reservacion/by_id/?'.http_build_query($data), false, $context);
//var_dump($response);

    $orden_de_compra = json_decode($response);
    //var_dump($orden_de_compra);
    //var_dump($orden_de_compra->data[0]->ID);
    $response = file_get_contents($global_apiserver . '/public/config/getall/', false, $context);
    $config = json_decode($response, true);

    // SDK de Mercado Pago
    require '../../functions/vendor/autoload.php';
    // Agrega credenciales
    MercadoPago\SDK::setAccessToken($config[AccessToken][VALUE]);
    // MercadoPago\SDK::setAccessToken('APP_USR-5682563934488336-120202-ad9993c217650afc204e59680049cdec-679944473');
    // TEST-5987583179235087-082006-50140998e4260a56a3f3fe0f29692c95-142560668

    // Crea un objeto de preferencia
    $preference = new MercadoPago\Preference();

    $producto_nombre = $orden_de_compra->data[0]->ZONA;
    $nombre_usuario = $orden_de_compra->data->USUARIO;
    $email_usuario = $orden_de_compra->data->EMAIL;
    $id_reservacion = $orden_de_compra->data[0]->ID;
    echo '<script> var id = "' . $id_reservacion . '"</script>';
    //$telefono_usuario=$orden_de_compra->data->TELEFONO;
    $producto_precio = $orden_de_compra->data[0]->TOTAL;
    $array_productos_mercadopago = array();
    //Añadir información del curso a mercado pago
    $item = new MercadoPago\Item();
    //$item->title = $producto_nombre;
    $item->title = "Reservación golfhub";
    $item->quantity = 1;
    $item->unit_price = $producto_precio;
    array_push($array_productos_mercadopago, $item);

    $subtotal = 0;
    $subtotal = $orden_de_compra->data->TOTAL;
    $total = $subtotal;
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
    $preference->external_reference = "reservacion-" . $id_reservacion;
    $preference->items = $array_productos_mercadopago;
    $preference->back_urls = array(
        "success" => $config[PaymentSuccessLink][VALUE],
        "failure" => $config[PaymentFailureLink][VALUE],
        "pending" => $config[PaymentPendingLink][VALUE]
    );
    $preference->notification_url = $global_apiserver . "/webhook/golfhub/notificaciones/" . $orden_de_compra->data[0]->NOTIFICACION . "/";
    $preference->auto_return = "approved";

    $preference->save();
    //var_dump($preference);
} else {


    echo '<script> window.location = "../golfhub.mx/";</script>';
    die();
}
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://intl-tel-input.com/node_modules/intl-tel-input/build/css/intlTelInput.css?40" />

<body class="archive woocommerce woocommerce-page body_style_wide body_filled article_style_stretch scheme_original top_panel_show top_panel_above sidebar_show sidebar_right">
    <!-- Body Wrap -->
    <div class="body_wrap">

            <!-- Header -->
                <?php require "./header.php"; ?>
            <!-- /Header -->

        <!-- Loading Screen -->
        <div id="loading-screen" class="loading-screen">
            <img src="assets/images/LogoHeader.png" alt="GolfHub" class="loading-logo">
            <div class="loading-spinner"></div>
        </div>

        <script>
        // Fallback para ocultar loading si Vue no lo hace
        window.addEventListener('load', function() {
            setTimeout(function() {
                const loadingScreen = document.getElementById('loading-screen');
                if (loadingScreen && !loadingScreen.classList.contains('hidden')) {
                    console.log('Fallback: Ocultando loading screen...');
                    loadingScreen.classList.add('hidden');
                    setTimeout(function() {
                        if (loadingScreen && loadingScreen.parentNode) {
                            loadingScreen.parentNode.removeChild(loadingScreen);
                        }
                    }, 500);
                }
            }, 2000);
        });
        </script>

        <!-- Page Wrap -->
        <div class="page_wrap" id="vue-content" v-cloak>
            <div v-if="!mostrarSoloAlerta">
                <!-- Breadcrumbs -->
                <div class="top_panel_title top_panel_style_8 title_present breadcrumbs_present scheme_original">
                    <div class="top_panel_title_inner top_panel_inner_style_8">
                        <div class="content_wrap">
                            <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Reservaciones</h1>
                        </div>
                    </div>
                </div>
                <!-- /Breadcrumbs -->
                <!-- Page Content Wrap -->
                <div class="page_content_wrap page_paddings_yes">
                    <div class="content_wrap">
                        <!-- Content -->
                        <div class="content">
                            <div class="list_products shop_mode_list">
                                <div class="sc_section animated fadeInUp normal" data-animation="animated fadeInUp normal">
                                    <div class="sc_section_inner">
                                        <div class="sc_section_content_wrap">
                                            <div id="sc_tabs_2" class="sc_tabs sc_tabs_style_1" data-active="3">
                                                <ul class="sc_tabs_titles" id="list-tabs">
                                                    <li class="sc_tabs_title last">
                                                        <a @click="validar_botones_en_tab(0)" class="theme_button">1. Zona y disponibilidad</a>
                                                    </li>
                                                    <li class="sc_tabs_title last">
                                                        <a @click="validar_botones_en_tab(1)" class="theme_button">2. Bahias</a>
                                                    </li>
                                                    <!-- <li class="sc_tabs_title last">
                                                        <a  @click="validar_botones_en_tab(2)" class="theme_button" >3. Mis datos</a>
                                                    </li> -->
                                                    <li class="sc_tabs_title">
                                                        <a href="#sc_tab_2-4" @click="validar_botones_en_tab(3)" class="theme_button pago" id="sc_tab_2-3_tab">3. Pago</a>
                                                    </li>
                                                </ul>
                                                <div id="sc_tab_2-4" class="sc_tabs_content odd first">
                                                    <div class="movilpass">Paso 3 de 3</div>
                                                    <div class="woocommerce">
                                                        <form name="checkout" class="checkout woocommerce-checkout">
                                                            <!-- Order review -->
                                                            <div class="container-email-w100" v-if="getDatos">
                                                                <h4 class="text-center mt-2">Tus datos</h4>
                                                                <div class="center-flex-start">
                                                                    <label>Escribe tu email</label>
                                                                    <input id="txtEmail" v-model.trim="cliente.EMAIL" type="text" class="form-control" placeholder="E-mail" />
                                                                    <span class="text-muted" style="font-weight: 600; line-height: 16px; height: 16px;">{{cliente_message}} </span>
                                                                </div>
                                                            </div>
                                                            <h3 id="order_review_heading pt-0">Tu reservación</h3>
                                                            <div class="center-flex-start">
                                                                <label class="label-mensaje-contador">{{ mensajeContador }} {{ tiempoRestante }}</label>
                                                            </div>
                                                            <div id="order_review" class="woocommerce-checkout-review-order table-responsive">
                                                                <table class="w-100 reserva-movil" v-for="bahia in bahiasFormateadas">
                                                                    <tr>
                                                                        <td class="font-bold text-muted">
                                                                            <b v-if="datos.ZONA === 'driving zone'">Bahía</b>
                                                                            <b v-else>Zona</b>
                                                                        </td>
                                                                        <td class="font-bold text-right">{{ bahia.NOMBRE }}
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="font-bold text-muted"><b>Jugadores</b></td>
                                                                        <td class="font-weight-bold text-right">{{ bahia.JUGADORES }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="font-bold text-muted"><b>Precio</b></td>
                                                                        <td class="font-weight-bold text-right">{{ Number(bahia.PRECIO) }}.00</td>
                                                                    </tr>
                                                                    <!-- Ya no se cobrará extra por piso
                                                                        <tr>
                                                                            <td class="font-bold text-muted"><b>Extra(piso)</b></td>
                                                                            <td class="font-weight-bold text-right">{{ bahia.COSTO_EXTRA }}</td>
                                                                        </tr> 
                                                                    -->
                                                                    <tr v-if="bahia.SERVICIOS && bahia.SERVICIOS.length > 0" v-for="servicio in bahia.SERVICIOS">
                                                                        <td class="font-bold text-muted"><b>{{servicio.NOMBRE}}</b></td>
                                                                        <td class="font-weight-bold text-right">{{servicio.PRECIO}}.00</td>
                                                                    </tr>
                                                                    <tr v-else>
                                                                        <td class="font-bold text-muted"><b></b></td>
                                                                        <td class="font-weight-bold text-right"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td class="font-bold text-muted"><b>Subtotal</b></td>
                                                                        <td class="font-weight-bold text-right"> <span class="woocommerce-Price-currencySymbol">$</span>
                                                                            {{ calcularSubtotal(bahia) }}
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                <table class="total-movil">
                                                                    <tr class="order-total">
                                                                        <th colspan="4">Total</th>
                                                                        <td class="text-end">
                                                                            <strong>
                                                                                <span class="woocommerce-Price-amount amount">
                                                                                    <span class="woocommerce-Price-currencySymbol">$</span>{{calcularTotal()}}
                                                                                </span>
                                                                            </strong>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                                <table class="shop_table woocommerce-checkout-review-order-table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="product-name">{{ datos.ZONA === 'driving zone' ? 'Bahías' : 'Zona' }}</th>
                                                                            <th class="">Jugadores</th>
                                                                            <th class="">Precio</th>
                                                                            <th class="text-end" v-if="tieneServicio()">Servicios</th>
                                                                            <th class="text-end" v-else></th>
                                                                            <!-- Ya no se cobrará extra por piso
                                                                                <th class="text-end">Extra(piso)</th> 
                                                                            -->
                                                                            <th class="product-total text-end">Subtotal</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-for="bahia in bahiasFormateadas" class="cart_item">
                                                                            <td class="product-name">
                                                                                {{ bahia.NOMBRE }}
                                                                            </td>
                                                                            <td class="text-center">{{ bahia.JUGADORES }}</td>
                                                                            <td class="">{{ (Number(bahia.PRECIO) + (bahia.SERVICIO?.PRECIO || bahia.SERVICIOS?.[0]?.PRECIO || 0)).toFixed(2) }}</td>
                                                                            <td class="text-end" v-if="tieneServicio()">
                                                                                <div v-if="bahia.SERVICIOS && bahia.SERVICIOS.length > 0">
                                                                                    <div v-for= "servicio in bahia.SERVICIOS">
                                                                                        <span class="woocommerce-Price-amount amount">{{servicio.NOMBRE}}</span>
                                                                                    </div>
                                                                                </div>
                                                                                <div v-else>
                                                                                    Sin Servicio
                                                                                </div>
                                                                            </td>
                                                                            <td v-else>
                                                                                
                                                                            </td>
                                                                            <!-- <td class="text-end" v-else></td> -->
                                                                            <!-- Ya no se cobrará extra por piso
                                                                                <td class="text-end">{{ bahia.COSTO_EXTRA }}</td> 
                                                                            -->
                                                                            <td class="product-total text-end">
                                                                                <span class="woocommerce-Price-amount amount">
                                                                                    <span class="woocommerce-Price-currencySymbol">$</span>
                                                                                    {{ calcularSubtotal(bahia) }}
                                                                                </span>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                    <tfoot>
                                                                        <tr class="order-total">
                                                                            <th colspan="4">Total</th>
                                                                            <td class="text-end">
                                                                                <strong>
                                                                                    <span class="woocommerce-Price-amount amount">
                                                                                        <span class="woocommerce-Price-currencySymbol">$</span>{{calcularTotal()}}
                                                                                    </span>
                                                                                </strong>
                                                                            </td>
                                                                        </tr>
                                                                    </tfoot>
                                                                </table>
                                                                <div class="mb-2" style="display: flex; align-items: center; justify-content: flex-start;">
                                                                    <input class="form-check-input" type="checkbox" id="chkTerminos" v-model="chkTerminosSelected" @change="habilitarTerminos" style="background-color: #FAF5E4; margin-right: 10px;">
                                                                    <label class="form-check-label">Acepto <a href="./terminos_condiciones" style="color: #0C2F43; font-weight: bold;"> Términos y Condiciones</a> y <a href="./politicas_privacidad" style="color: #0C2F43; font-weight: bold;">Políticas de Privacidad</a> </label>
                                                                </div>
                                                                <div class="mb-2" style="display: flex; align-items: center; justify-content: flex-start;">
                                                                    <input class="form-check-input" type="checkbox" id="chkNoReembolsos" v-model="chkNoReembolsosSelected" @change="habilitarPoliticasReembolso" style="background-color: #FAF5E4; margin-right: 10px;">
                                                                    <label class="form-check-label" for="chkNoReembolsos">
                                                                        Acepto que una vez pagada la reservación no hay cambios, ni reembolsos.
                                                                    </label>
                                                                </div>
                                                                <!-- Payment -->
                                                                <div id="payment" class="woocommerce-checkout-payment">
                                                                    <div class="form-row place-order" style="background-color: #FAF5E4; display: inherit;">
                                                                        <!-- <a @click="cancelar_compra" class="button alt me-2 cancel-button" style="margin-bottom: 10px;">Cancelar compra</a>  -->
                                                                        <a
                                                                            href="#"
                                                                            :data-url="'<?php echo $preference->init_point; ?>'"
                                                                            @click.prevent="redirigirMercadoPago"
                                                                            class="button alt"
                                                                            name="woocommerce_checkout_place_order"
                                                                            id="place_order" value="Place order" style="background: #22655E; color: #D8BE88;"
                                                                            :class="{ 'boton-desactivado-pagar': isDisabled }">Pagar</a>
                                                                    </div>
                                                                </div>
                                                                <!-- /Payment -->
                                                            </div>
                                                            <!-- /Order review -->
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-4 row">
                                                <!--<div class="col-11 d-flex justify-content-between">
                                                    <a @click="boton_anterior" id="tab_boton_anterior" class="btn btn-red-gollfhub previous-tab">Regresar</a>
                                                    <a @click="boton_siguiente" id="tab_boton_siguiente" class="btn btn-red-gollfhub next-tab">Continuar</a>
                                                </div>-->
                                            </div>
                                            <div class="sc_line sc_line_position_center_center sc_line_style_solid margin_top_huge margin_bottom_large"></div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Shortcode: Tabs -->
                            </div>
                        </div>
                        <!-- /Content -->
                        <!-- Sidebar -->
                        <div class="sidebar widget_area scheme_original" style="position: sticky; top: 80px">
                            <div class="ajustes-resumen-compra sidebar_inner widget_area_inner">
                                <aside class="widget widget_text">
                                    <h5 class="widget_title" style="margin-bottom: 0.5em;">Resumen de compra</h5>
                                    <hr>
                                    <div class="textwidget">
                                        <span class="d-block"><strong>Zona: </strong>{{ zonaFormateada }}</span>
                                        <br>
                                        <span class="d-block"><strong>Fecha: </strong>{{fechaConNombreDia}}</span>
                                        <br>
                                        <span class="d-block"><strong>Hora: </strong> De {{formatear_hora}} a {{formatear_tiempo}} </span>
                                    </div>
                                    <!-- <div class="textwidget">
                                            <span class="d-block"><strong>A nombre de: </strong></span>
                                        </div> -->
                                </aside>
                                <!-- Widget: Recent Reviews -->
                                <aside class="espacios-resumen-compra widget woocommerce widget_top_rated_products">
                                    <!-- <h5 class="widget_title">Resumen de compra</h5> -->
                                    <ul class="product_list_widget">
                                        <li class="tamano-resumen-compra" style="padding-bottom: 14px;" v-for="(bahia, index) in bahiasFormateadas">
                                            <a href="#" v-show="datos.ZONA == 'driving zone'">
                                                <span class="product-title">
                                                <strong>Bahía{{ (bahia.SERVICIO || bahia.SERVICIOS?.[0]) ? ' con ' + (bahia.SERVICIO?.NOMBRE || bahia.SERVICIOS[0]?.NOMBRE) : '' }}:</strong> {{ bahia.NOMBRE }}
                                                </span>
                                            </a>
                                            <a href="#" v-show="datos.ZONA == 'driving zone'">
                                                <span class="product-title"><strong>Piso:</strong> {{bahia.PISO}}</span>
                                            </a>
                                            <span>
                                                <strong>Jugadores:</strong> {{bahia.JUGADORES}}
                                            </span>
                                            <br />
                                            <span class="woocommerce-Price-amount amount">
                                                <strong class="text-dark">Precio:</strong>
                                                <span class="woocommerce-Price-currencySymbol">$</span>{{ (Number(bahia.PRECIO) + (bahia.SERVICIO?.PRECIO || bahia.SERVICIOS?.[0]?.PRECIO || 0)).toFixed(2) }} MXN
                                            </span>
                                            <br v-if="bahia.SERVICIOS && bahia.SERVICIOS.length > 0"/>
                                            <!--<span class="woocommerce-Price-amount amount" v-if="bahia.SERVICIOS && bahia.SERVICIOS.length > 0" v-for="servicio in bahia.SERVICIOS">
                                                <strong class="text-dark">{{servicio.NOMBRE}}:</strong>
                                                <span class="woocommerce-Price-currencySymbol">$</span>{{servicio.PRECIO}}.00 MXN
                                            </span>-->
                                            <span class="woocommerce-Price-amount amount" v-else="">
                                                <strong class="text-dark"></strong>
                                                <span class="woocommerce-Price-currencySymbol"></span>
                                            </span>
                                            <!-- Ya no se cobrará extra por piso
                                                <span class="woocommerce-Price-amount amount">
                                                    <strong class="text-dark">Extra por piso:</strong>
                                                    <span class="woocommerce-Price-currencySymbol">$</span>{{bahia.COSTO_EXTRA}} MXN
                                                </span>
                                                <br /> 
                                            -->
                                            <!-- No se visualiza el tipo
                                                <br />  
                                                <span v-if="bahia.TIPO"><strong>Tipo de bahia:</strong> {{bahia.TIPO}}</span>
                                                <br />
                                                <span
                                                    v-for="tipo in bahia.tipos"
                                                    v-if="tipo.cantidad !== 0">
                                                    {{tipo.text}}: {{tipo.cantidad}}<br />
                                                </span> 
                                            -->

                                        </li>
                                        <li class="ajuste-padding-total-compra">
                                            <span class="total woocommerce-Price-amount amount">
                                                <strong>Total: $ {{calcularTotal()}} MXN</strong>
                                            </span>
                                        </li>

                                        <!-- Product item -->
                                        <!-- <li v-for="bahia in bahias_reservadas">
                                            <a href="shop-product-page.html" title="2014 TaylorMade Project (a) Stabd Bag">
                                                <span class="product-title"><strong>{{bahia.NOMBRE}}</strong></span>
                                            </a>
                                            <span class="woocommerce-Price-amount amount">
                                                <span class="woocommerce-Price-currencySymbol">$</span>{{bahia.PRECIO}} MXN
                                            </span>
                                            <br />
                                            <span><strong>Dia y hora:</strong> {{fecha}} a las {{bahia.HORA}}</span>
                                            <br />
                                            <span><strong>Jugadores:</strong>{{bahia.JUGADORES}}</span>
                                        </li> -->
                                        <!-- /Product item -->
                                    </ul>
                                </aside>
                                <!-- /Widget: Recent Reviews -->
                            </div>
                        </div>
                        <!-- /Sidebar -->
                    </div>
                </div>
                <!-- /Page Content Wrap -->
                <!-- Footer -->
                <?php require "./footer.php"; ?>
                <!-- /Footer -->
            </div>
            <div v-if="mostrarSoloAlerta">
                <div class="overlay-alerta"></div>
                <!-- Aquí va tu SweetAlert2, que ya se muestra por JS -->
            </div>

        </div>
        <!-- /Page Wrap -->
    </div>
    <!-- /Body Wrap -->

    <a href="#" class="scroll_to_top icon-up" title="Scroll to top" id="scroll_button"></a>


    <script src="//code.jquery.com/jquery-1.11.0.min.js"></script>

    <script type="text/javascript" src="assets/js/_packed.js"></script>
    <script type="text/javascript" src="assets/js/main.min.js"></script>

    <script type="text/javascript" src="assets/js/core.utils.min.js"></script>
    <script type="text/javascript" src="assets/js/core.init.min.js"></script>
    <script type="text/javascript" src="assets/js/template.init.min.js"></script>

    <script type="text/javascript" src="assets/js/shortcodes.min.js"></script>
    <script type="text/javascript" src="assets/js/core.messages.min.js"></script>

    <script type="text/javascript" src="assets/js/vendor/magnific/jquery.magnific-popup.min.js"></script>

    <script type="text/javascript" src="assets/js/jquery/ui/mouse.min.js"></script>
    <script type="text/javascript" src="0-original/js/jquery/ui/slider.min.js"></script>
    <script type="text/javascript" src="0-original/js/jquery/jquery-ui-touch-punch.min.js"></script>
    <script type="text/javascript" src="0-original/js/vendor/woocommerce/price-slider.min.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" integrity="sha512-T/tUfKSV1bihCnd+MxKD0Hm1uBBroVYBOYSk1knyvQ9VyZJpc/ALb4P0r6ubwVPSGB2GvjeoMAJJImBG12TiaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://intl-tel-input.com/node_modules/intl-tel-input/build/js/intlTelInput.js?71"></script>
    <script src="assets/js/toastr.min.js"></script>

    <style>
        a.disabled {
            pointer-events: none;
            cursor: default;
        }

        .sc_tabs.sc_tabs_style_1 .sc_tabs_titles li a:hover,
        .sc_tabs.sc_tabs_style_1 .sc_tabs_titles li.sc_tabs_active a,
        .sc_tabs.sc_tabs_style_1 .sc_tabs_titles li.ui-state-active a {
            color: #606466;
            border-color: transparent;
        }

        .pago .sc_tabs.sc_tabs_style_1 .sc_tabs_titles li a:hover,
        .sc_tabs.sc_tabs_style_1 .sc_tabs_titles li.sc_tabs_active a,
        .sc_tabs.sc_tabs_style_1 .sc_tabs_titles li.ui-state-active a {
            color: #c21825;
            border-color: #d65f6f;
        }
    </style>