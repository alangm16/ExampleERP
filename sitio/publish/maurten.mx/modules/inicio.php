<?php
$usuario = $_SESSION['usuario'];
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>

<div class="page-wrapper" style="background-color: rgb(237, 237, 240);">
    <main class="main" id="vue-inicioproductos">
        <div class="banner banner-big">
            <a href="#">
                <img src="assets/images/maurten/slider/slider-1.png" alt="Banner">
            </a>

            <div class="banner-content banner-content-right">
                <h1 class="banner-title">Rendimiento, sin límites.<br>Maurten lo hace posible.</h1>
                <!-- End .banner-title -->
            </div><!-- End .banner-content -->
        </div><!-- End .banner -->

        <div class="cta cta-hidro-text bg-image pt-10 pb-10"
            style="background-image: url(assets/images/maurten/Inicio.jpg); ">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Columna del texto -->
                    <div class="col-12 col-lg-6 d-flex justify-content-start">
                        <div class="cta-text ">
                            <h3>La bebida creada para revolucionar <br>la nutrición deportiva</h3>
                        </div>
                    </div>
                    <!-- Columna del botón -->
                    <div
                        class="col-12 col-lg-6 d-flex justify-content-lg-end justify-content-start mt-4 mt-lg-0 hidro-btn">
                        <a :href="'<?php echo $ref_rel; ?>producto/' + 13923" class="btn"><span>Compra Drink Mix 160 aquí</span><i
                                class="icon-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>


        <div class="mb-4"></div><!-- End .mb-6 -->
        <div class="inimau2 container">
            <div class="heading heading-center mb-3">
                <h2 class="titlemau1 title">Adquiere nuestros productos</h2><!-- End .title -->
                <h5 class="">En Maurten, hemos desarrollado una bebida que aporta a tu nutrición, además de contener
                    ingredientes de origen natural</h5><!-- End .title -->
            </div><!-- End .heading -->
            <div class="tab-content tab-content-carousel">
                <div class="tab-pane p-0 fade show active" id="trendy-all-tab" role="tabpanel"
                    aria-labelledby="trendy-all-link">
                    <div class="owl-carousel owl-simple carousel-equal-height carousel-with-shadow" data-toggle="owl"
                        data-owl-options='{
                                "nav": false,
                                "dots": true,
                                "margin": 20,
                                "loop": false,
                                "responsive": {
                                    "0": {
                                        "items":2
                                    },
                                    "480": {
                                        "items":2
                                    },
                                    "768": {
                                        "items":3
                                    },
                                    "992": {
                                        "items":4
                                    },
                                    "1200": {
                                        "items":4,
                                        "nav": true
                                    }
                                }
                            }'>
                        <div class="product product-2" v-for="producto in list_productos" :key="producto.ID">
                            <figure class="product-media">
                                <a :href="'<?php echo $ref_rel; ?>producto/' + producto.ID">
                                    <img :src="producto.IMAGEN ? ruta_a_imagen(producto.IMAGEN) : '<?php echo $ref_rel; ?>assets/img/icon/no-image.png'"
                                        alt="Product image" class="product-image">
                                </a>
                            </figure><!-- End .product-media -->

                            <div class="product-body">
                                <h3 class="product-title">
                                    <a :href="'<?php echo $ref_rel; ?>producto/' + producto.ID">{{
                                        producto.NOMBRE_PRODUCTO }}</a>
                                </h3>
                                <!-- End .product-title -->
                                <div class="product-price" style="gap:5px;">
                                    <!-- estos estilos de abajo so temporales mientras se corrige la descripcion -->
                                    $ {{ formatear_precio(producto.PRECIO_REFERENCIA) }} <span></span>
                                </div><!-- End .product-price -->
                                <div class="btn-buy btn-compra-inicio">
                                    <a v-if="!esta_agotado(producto)"
                                        @click.prevent="agregar_carrito({ ID_PRODUCTO: producto.ID, CANTIDAD: 1 })"
                                        class="btn btn-outline-primary-2" style="width: 100%;">Comprar</a>
                                    <button v-else disabled
                                            class="btn btn-outline-secondary"
                                            style="width: 100%;">Agotado</button>
                                </div>


                            </div><!-- End .product-body -->
                        </div><!-- End .product -->
                    </div><!-- End .owl-carousel -->
                </div><!-- .End .tab-pane -->
            </div><!-- End .tab-content -->
        </div><!-- End .container -->

        <div class="cta pt-6 pb-7 cta-welcome">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-sm-10 col-md-8 col-lg-6">
                        <div class="cta-text text-center">
                            <h3 class="cta-title text-white">Bienvenido a Maurten</h3><!-- End .cta-title -->
                            <p class="cta-desc text-light">Registrate y obtén un 10% de descuento en tu primera compra.
                            </p><!-- End .cta-desc -->

                            <a href="./registro" class="btn  btn-rounded"><span>Registrate aquí</span><i
                                    class="icon-long-arrow-right"></i></a>
                        </div><!-- End .cta-text -->
                    </div><!-- End .col-sm-10 col-md-8 col-lg-6 -->
                </div><!-- End .row -->
            </div><!-- End .container -->
        </div><!-- End .cta -->

        <div class="page-content container-fluid">
            <div class="FAQmaurten row">
                <div class="col-md-12 text-center">
                    <h1 class="FQAtitle">Información sobre pedidos</h1><!-- End .title mb-3 -->
                </div><!-- End .col-12 -->
                <div class="col-md-10 mx-auto">
                    <div class="tabs-vertical">
                        <ul class="nav nav-tabs flex-column" id="tabs-8" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab-29-tab" data-toggle="tab" href="#tab-29" role="tab"
                                    aria-controls="tab-29" aria-selected="true">Pedidos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-30-tab" data-toggle="tab" href="#tab-30" role="tab"
                                    aria-controls="tab-30" aria-selected="false">Métodos de pago</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-31-tab" data-toggle="tab" href="#tab-31" role="tab"
                                    aria-controls="tab-31" aria-selected="false">Envío</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-32-tab" data-toggle="tab" href="#tab-32" role="tab"
                                    aria-controls="tab-32" aria-selected="false">Información personal</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-32-tab" data-toggle="tab" href="#tab-33" role="tab"
                                    aria-controls="tab-32" aria-selected="false">Contacto</a>
                            </li>
                        </ul>
                        <div class="tab-content tab-content-border" id="tab-content-8">
                            <div class="tab-pane fade show active" id="tab-29" role="tabpanel"
                                aria-labelledby="tab-29-tab">
                                <h4>¿Puedo comprar sus productos en otros tamaños y formatos?</h4>
                                <p class="questionmau">El Maurten Drink Mix 160 sólo viene en una caja de 18 porciones;
                                    el Maurten Drink Mix 320 viene en una caja de 14 porciones. El Gel 100 y el Gel 100
                                    Caf 100 vienen en una caja de 12 porciones.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Me enviarán una confirmación del pedido y un recibo? </h4>
                                <p class="questionmau">Sí, la confirmación y el recibo se enviarán a tu correo
                                    electrónico después de que completes el pedido</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cómo pido cantidades más grandes para mi equipo/federación/organización?</h4>
                                <p class="questionmau">Por favor envía un correo electrónico a info@maurten.mx y te
                                    ayudaremos con tu pedido.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Qué pasa si realizo mi pedido durante sábado o domingo? </h4>
                                <p class="questionmau">Los pedidos se procesan de lunes a viernes, por lo que a partir
                                    del siguiente lunes, tu pedido será procesado para su envío.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Puedo comprar mi producto Maurten en otro sitio en el extranjero? </h4>
                                <p class="questionmau">Sí, pero al llegar a la Aduana Mexicana no lo podrás importar, ya
                                    que carece de los sellos correspondientes de COFEPRIS, por lo que perderás tu
                                    compra.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                            </div><!-- .End .tab-pane -->
                            <div class="tab-pane fade" id="tab-30" role="tabpanel" aria-labelledby="tab-30-tab">
                                <h4> ¿Qué métodos de pago están disponibles en maurten.mx?</h4>
                                <p class="questionmau">1.- Tarjetas de crédito y débito Visa, Mastercard y American
                                    Express </br> 2.- Tarjetas de Vales Carnet y Si Vale </br>3.- Pago en efectivo en
                                    tiendas de conveniencia </br> 4.- Transferencia bancaria</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> Tengo un código de cupón. ¿Cómo lo uso?</h4>
                                <p class="questionmau">Ve al carrito de compras en la parte superior de la página.
                                    Introduce tu código en el campo “Cupón” y haz clic en "Aplicar cupón".</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿El precio incluye IVA?</h4>
                                <p class="questionmau">Sí, todos los precios incluyen IVA.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Cómo puedo asegurarme de que el método de pago es seguro?</h4>
                                <p class="questionmau">Todas las transacciones en maurten.mx están cifradas de forma
                                    segura. Usamos Open Pay para todos los pagos, lo que significa que no almacenamos ni
                                    recopilamos ningún dato de tu pago.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                            </div><!-- .End .tab-pane -->
                            <div class="tab-pane fade" id="tab-31" role="tabpanel" aria-labelledby="tab-31-tab">
                                <h4> ¿Cuánto cuesta el envío?</h4>
                                <p class="questionmau">El costo de envío varía según la entidad federativa y la región a
                                    la que quieras enviar. Al momento del cobro se te desglosa el monto a pagar por
                                    envío.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cuál es el tiempo de entrega? </h4>
                                <p class="questionmau">El tiempo promedio de envío son 4 días. Al momento de confirmar
                                    tu pedido te llegará un número de guía para que puedas saber dónde esta tu producto
                                    Maurten.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cuentan con envío gratis? </h4>
                                <p class="questionmau">Si tu compra cumple con un monto mínimo de $2,000.00 MXN, será
                                    elegible para envío gratis.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Temporadas altas </h4>
                                <p class="questionmau">Durante los periodos de alta demanda (como el Buen Fin o la
                                    temporada de fiestas), las empresas de mensajería tienen más trabajo y, por tanto,
                                    la entrega puede demorar uno o dos días más de lo habitual.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Qué servicio de mensajería utiliza Maurten?</h4>
                                <p class="questionmau">Tu pedido se entregará por medio de DHL.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cómo puedo rastrear mi envío? </h4>
                                <p class="questionmau">Recibirás un código de seguimiento una vez que se te envíe el
                                    pedido desde nuestro almacén.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Qué puedo hacer si no recibo mi pedido?</h4>
                                <p class="questionmau">Si no has recibido tu pedido en un plazo de 14 días, envía un
                                    correo electrónico a info@maurten.mx. Recuerda incluir tu número de pedido en el
                                    correo.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> Recibí el artículo equivocado. ¿Qué hago? </h4>
                                <p class="questionmau">Ponte en contacto con info@maurten.mx para obtener ayuda. Incluye
                                    siempre tu número de pedido en el correo electrónico.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿A dónde puedo dirigirme si tengo más preguntas relacionadas con el envío? </h4>
                                <p class="questionmau">Envía un correo electrónico a info@maurten.mx</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                            </div><!-- .End .tab-pane -->
                            <div class="tab-pane fade" id="tab-32" role="tabpanel" aria-labelledby="tab-32-tab">
                                <h4> ¿Dónde puedo encontrar su política de privacidad? </h4>
                                <p class="questionmau">Encontrarás nuestra política de privacidad <a style="text-decoration: underline;" :href="'<?php echo $ref_rel; ?>aviso-privacidad'">aquí</a>.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Cómo elimino mi cuenta?</h4>
                                <p class="questionmau">Envía un correo electrónico a info@maurten.mx y nos encargaremos
                                    de eliminar tu cuenta.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Qué harán con la información que recopilen sobre mí?</h4>
                                <p class="questionmau">Encontrarás todos los detalles sobre cómo tratamos tu información
                                    personal en la política de privacidad y la política de cookies.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cómo me doy de baja de su boletín? </h4>
                                <p class="questionmau">Simplemente haz clic en “darse de baja de esta lista” en la parte
                                    inferior del correo electrónico del boletín. También puedes enviarnos un correo
                                    electrónico a info@maurten.mx y eliminaremos tu dirección de correo electrónico de
                                    la lista.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Contacto</h4>
                                <p class="questionmau">No dudes en contactarnos si tienes alguna pregunta sobre los
                                    productos o la empresa. También nos encantaría saber de ti si estás buscando
                                    asociarte con nosotros.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Servicio al cliente </h4>
                                <p class="questionmau">Para preguntas sobre pedidos, envíos, devoluciones, etc., envía
                                    un correo electrónico a info@maurten.mx. Negocios, consultas y prensa </br>Para
                                    preguntas sobre negocios, consultas, prensa, etc., envía un correo electrónico a
                                    info@maurten.mx.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Dirección</h4>
                                <p class="questionmau">Paseo de las Palmas #1 int.101 </br>Lomas de Cocoyoc
                                    </br>Atlatlahucan, Morelos </br>C.P. 62840</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">

                            </div><!-- .End .tab-pane -->
                            <div class="tab-pane fade" id="tab-33" role="tabpanel" aria-labelledby="tab-32-tab">
                                <h4>Servicio al cliente </h4>
                                <p class="questionmau">Para preguntas sobre pedidos, envíos, devoluciones, etc.,
                                    escríbenos a info@maurten.mx o envía un mensaje al teléfono: +52 56 1620 1151</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Negocio, consultas y prensa </h4>
                                <p class="questionmau">Para preguntas sobre nuestro negocio, consultas o prensa, etc.,
                                    escríbenos a info@maurten.mx o envía un mensaje al teléfono: +52 56 1620 1151</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Dirección</h4>
                                <p class="questionmau">Paseo de las Palmas #1 int.101 </br>Lomas de Cocoyoc
                                    </br>Atlatlahucan, Morelos </br>C.P. 62840</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                            </div><!-- .End .tab-pane -->
                        </div><!-- End .tab-content -->
                    </div><!-- End .tabs-vertical -->
                </div><!-- End .col-md-6 -->
            </div><!-- End .row -->
        </div>
    </main><!-- End .main -->

    <button id="scroll-top" title="Back to Top"><i class="icon-arrow-up"></i></button>
</div><!-- End .page-wrapper -->
</body>