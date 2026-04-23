<style>

    .hero.is-night {
        background-color: #2754a8;
        background: -webkit-gradient(linear, left top, right top, from(#396afc), to(#2948ff));
        background: linear-gradient(to right, #396afc, #2948ff);
        background: -webkit-gradient(linear, left bottom, left top, from(#396afc), to(#2948ff));
        background: linear-gradient(to top, #396afc, #2948ff);
    }

    small {
        font-size: .675em;
    }

</style>

<script>
global_projects = [];
</script>

<?php require_once("header-blog.php"); ?>

<main id="app">
    <!-- INICIA SECCION BANNER PRINCIPAL -->
    <div class="hero is-theme-primary is-slant" data-page-theme="core">

        <!-- Hero image -->
        <div id="main-hero" class="hero-body">
            <div class="container">
                <div class="columns is-vcentered">
                    <div class="column is-5 caption-column">
                        <h1 class="clean-title light-text">Convierte visitantes en clientes</h1>
                        <div class="subtitle is-5 no-margin">
                            En la era digital, las oportunidades de <span style="font-family: 'Nexa Bold';">vender en línea</span> son ilimitadas. Contar con un sitio web, un blog y una tienda en línea es esencial para destacar en un mercado competitivo.
                        </div>
                        <div class="cta-wrapper">
                            <div class="buttons">
                                <a href="#contacto" class="button button-cta primary-btn raised">Habla con un asesor</a>
                            </div>
                            <p style="color: #fff;" class="is-hidden-mobile">Estas empresas confiaron en nosotros</p>
                            <div class="clients-small is-hidden-mobile">                            
                                <img src="assets/img/clever/ffl-logo-blanco.png" alt="">
                                <img src="assets/img/clever/golfhub.png" alt="">
                                <img src="assets/img/clever/marinos.png" alt="">
                                
                            </div>
                        </div>
                    </div>
                    <div class="column is-8">
                        <!-- Hero square video -->
                        <div class="bulkit-player-container" style="width:90%; border-radius: 10px;">
                            <video id="hero-player" class="bulkit-player"  controls=""  data-demo-poster="assets/img/clever/video4.jpg" style="">
                                <source src="assets/img/clever/vende-en-el-mundo-digital.mp4" type="video/mp4">
                                <!--<source src="assets/img/clever/video-test.webm" type="video/webm">-->
                                <!--<source src="assets/img/video/hands.webm" type="video/webm">-->
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FIN SECCION BANNER PRINCIPAL -->

    <div id="main-features" class="section is-medium">
        <div class="container">
            <!--Side feature-->
            <div class="columns is-vcentered is-side-feature">
                <div class="column is-5 is-offset-1 text-column">
                    <h3 class="title is-3">Sitio web</h3>
                    <p>
                    Imagina tu sitio web como tu tarjeta de presentación virtual. <br>
                    Es la primera impresión que los visitantes obtendrán de tu negocio, 
                    y sabes lo que dicen sobre las primeras impresiones. <br>
                    Por eso es esencial que tu sitio web sea atractivo, 
                    fácil de navegar y esté lleno de contenido relevante.
                    </p>
                    <a target="_blank" href="https://ardenes.mx">
                        Ver en vivo
                    </a>
                </div>
                <div class="column is-6 media-column">
                    <img class="pattern is-left" src="assets/img/clever/p-1.svg" alt="">
                    <a target="_blank" href="https://ardenes.mx">
                        <img class="mockup" src="assets/img/clever/website-ardenes.png" alt="">
                    </a>
                </div>
            </div>
            <!--Side feature-->
            <div class="columns is-vcentered is-side-feature">
                <div class="column is-6 media-column is-hidden-mobile">
                    <img class="pattern is-right" src="assets/img/clever/p-1.svg" alt="">
                    <a target="_blank" href="https://fundaciontortilla.org/">
                        <img class="mockup" src="assets/img/clever/website-tortilla.png" alt="">
                    </a>
                </div>
                <div class="column is-5 text-column">
                    <h3 class="title is-3">Blog</h3>
                    <p>
                    Imagina tener la oportunidad de hablar directamente con tus clientes, 
                    responder a sus preguntas y preocupaciones, y mostrarles que eres un experto en tu industria. 
                    Un blog te permite hacer exactamente eso, puedes compartir información valiosa, consejos, y novedades 
                    de tu negocio, lo que aumenta la confianza de tus clientes y los mantiene interesados en lo que ofreces.
                    </p>
                    <a target="_blank" href="https://fundaciontortilla.org/">
                        Ver en vivo
                    </a>
                </div>
                <div class="column is-6 media-column is-hidden-desktop">
                    <img class="pattern is-right" src="assets/img/clever/p-1.svg" alt="">
                    <a target="_blank" href="https://fundaciontortilla.org/">
                        <img class="mockup" src="assets/img/clever/website-tortilla.png" alt="">
                    </a>
                </div>
            </div>
            <!--Side feature-->
            <div class="columns is-vcentered is-side-feature">
                <div class="column is-5 is-offset-1 text-column">
                    <h3 class="title is-3">Tienda en línea</h3>
                    <p>
                    Una tienda en línea es como un escaparate mágico que nunca cierra. 
                    Imagina poder vender tus productos o servicios las 24 horas del día, los 7 días de la semana, 
                    sin importar donde te encuentres, con una tienda en línea, esta visión se convierte en una realidad.
                    </p>
                    <a target="_blank" href="https://demo.clevercloudapp.com/sitio/publish/tago.com/inicio">
                        Ver en vivo
                    </a>
                </div>
                <div class="column is-6 media-column">
                    <img class="pattern is-left" src="assets/img/clever/p-1.svg" alt="">
                    <a target="_blank" href="https://demo.clevercloudapp.com/sitio/publish/tago.com/inicio">
                        <img class="mockup" src="assets/img/clever/website-tago.png" alt="">
                    </a>                    
                </div>
            </div>
            <!--CTA-->
            <div class="section-cta has-text-centered">
                <a href="#contacto" class="button button-cta primary-btn">Habla con un asesor</a>
                <p>Contáctanos para una asesoría sin compromiso.</p>
            </div>
        </div>
    </div>

    <!-- INICIA SECCION 4 RAZONES-->
    <div id="product" class="section is-grey is-medium is-skewed-sm">
        <div class="container is-reverse-skewed-sm">
            <!-- Title -->
            <div class="section-title-wrapper has-text-centered">
                <h2 class="section-title-landing">Empieza a vender en internet</h2>
                <h4>Te voy a dar 4 razones por las que necesitas tener un sitio web, un blog y una tienda en línea</h4>
            </div>

            <div class="content-wrapper">
                <div class="columns is-vcentered is-multiline has-text-centered">
                    <!-- Icon block -->
                    <div class="column is-3">
                        <div class="wavy-icon-box">
                            <img src="assets/img/clever/view.png" style="width: 60px;">
                            <div class="box-title">Visibilidad</div>
                            <p class="box-content is-tablet-padded">
                            Un sitio web te hace visible en línea, permitiendo que los clientes te encuentren fácilmente.
                            </p>
                        </div>
                    </div>
                    <!-- Icon block -->
                    <div class="column is-3">
                        <div class="wavy-icon-box">
                            <img src="assets/img/clever/secure.png" style="width: 60px;">
                            <div class="box-title">Confianza</div>
                            <p class="box-content is-tablet-padded">
                            Un blog te permite demostrar autoridad en tu industria, construyendo confianza con tu audiencia.
                            </p>
                        </div>
                    </div>
                    <!-- Icon block -->
                    <div class="column is-3">
                        <div class="wavy-icon-box">
                            <img src="assets/img/clever/bar-chart.png" style="width: 60px;"> 
                            <div class="box-title">Crecimiento</div>
                            <p class="box-content is-tablet-padded">
                            Una tienda en línea te permite vender tus productos en cualquier momento, generando ventas constantes.
                            </p>
                        </div>
                    </div>
                    <!-- Icon block -->
                    <div class="column is-3">
                        <div class="wavy-icon-box">
                            <img src="assets/img/clever/user.png" style="width: 60px;">
                            <div class="box-title">Alcance</div>
                            <p class="box-content is-tablet-padded">
                            La combinación de estos elementos amplía tu alcance, atrayendo a un público más amplio.
                            </p>
                        </div>
                    </div>
                </div>
                <!--CTA-->
                <div class="section-cta has-text-centered">
                    <a href="#contacto" class="button button-cta primary-btn">Habla con un asesor</a>
                    <p>Contáctanos para una asesoría sin compromiso.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- FIN SECCION 4 RAZONES-->

    <!-- INICIA SECCION PROYECTOS QUE HEMOS HECHO -->
    <div class="section is-medium">
        <div class="container">
            <!--Title-->
            <div class="section-title is-flex">
                <div class="title-wrap">
                    <div class="section-title-wrapper">
                        <h2 class="section-title-landing">Proyectos que hemos desarrollado</h2>
                        <h4>Te dejamos una selección de algunos de los proyectos exitosos que hemos trabajado.</h4>
                    </div>
                </div>
            </div>

            <!--Themes-->
            <div class="columns is-multiline theme-list">
                <div class="column is-4">
                    <a target="_blank" href="https://ana-polanco.com/"><img class="theme-preview" src="assets/img/clever/portafolio-clever-cloud/1.png " alt=""></a>
                </div>
                <div class="column is-4">
                    <a target="_blank" href="https://mobarak.com.mx/"><img class="theme-preview" src="assets/img/clever/portafolio-clever-cloud/2.png " alt=""></a>
                </div>                
                <div class="column is-4">
                    <a target="_blank" href="https://www.treceinmobiliaria.com/"><img class="theme-preview" src="assets/img/clever/portafolio-clever-cloud/4.png " alt=""></a>
                </div>
                <div class="column is-4">
                    <a target="_blank" href="https://marinos.com.mx/"><img class="theme-preview" src="assets/img/clever/portafolio-clever-cloud/7.png " alt=""></a>
                </div>
                <div class="column is-4">
                    <a target="_blank" href="https://menguz.com.mx/"><img class="theme-preview" src="assets/img/clever/portafolio-clever-cloud/9.png " alt=""></a>
                </div>
                <div class="column is-4">
                    <a target="_blank" href="https://www.mondepool.com/"><img class="theme-preview" src="assets/img/clever/portafolio-clever-cloud/3.png " alt=""></a>
                </div>
            </div>

            <div class="section-cta has-text-centered">
                <a href="#contacto" class="button button-cta primary-btn raised">Habla con un asesor</a>
                <p>Contáctanos para una asesoría sin compromiso.</p>
            </div>
        </div>
    </div>
    <!-- FIN SECCION PROYECTOS QUE HEMOS HECHO -->

    <!-- INICIA SECCION DEMO-->
    <div id="services" class="section is-grey is-medium is-skewed-sm">
        <div class="container is-reverse-skewed-sm">
            <!-- Title -->
            <div class="section-title-wrapper has-text-centered mb-60">
                <h2 class="section-title-landing">Centraliza toda tu operación</h2>
                <h4>Con nuestro panel de control puedes administrar tu sitio web, blog y tienda desde un solo lugar </h4>
            </div>

            <!--Mockup-->
            <div class="mockup-wrap">
                <div class="image-wrap">
                    <!-- Hero square video -->
                    <div class="bulkit-player-container" style="width:90%; border-radius: 10px; margin-bottom: 20px;">
                        <video id="hero-player" class="bulkit-player"  controls=""  data-demo-poster="assets/img/clever/login-clever-cloud.png" style="">
                            <source src="assets/img/clever/video-demo-de-panel-clever-cloud.mp4" type="video/mp4">
                            <!--<source src="assets/img/clever/video-test.webm" type="video/webm">-->
                            <!--<source src="assets/img/video/hands.webm" type="video/webm">-->
                        </video>
                    </div>

                    <div class="columns is-multiline app-features">
                        <div class="column is-6">
                            <!-- Side icon box -->
                            <div class="content content-flex">
                                <div class="dark-text">
                                    <img src="assets/img/clever/edit.png" style="width:135px;">
                                </div>
                                <div class="dark-text has-text-left ml-30">
                                    <h5 class="text-bold">Edición rápida</h5>
                                    <p>
                                    Con nuestro panel de control, puedes editar tu sitio web, blog y tienda de forma rápida y sencilla, lo que te permite realizar actualizaciones sin complicaciones.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="column is-6">
                            <!-- Side icon box -->
                            <div class="content content-flex">
                                <div class="dark-text">
                                    <img src="assets/img/clever/key.png" style="width:135px;">
                                </div>
                                <div class="dark-text has-text-left ml-30">
                                    <h5 class="text-bold">Acceso en cualquier lugar</h5>
                                    <p>
                                    Nuestro panel te brinda la flexibilidad de administrar tu presencia en línea desde cualquier lugar, permitiéndote estar al tanto de tu negocio en todo momento.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="column is-6">
                            <!-- Side icon box -->
                            <div class="content content-flex">
                                <div class="dark-text">
                                    <img src="assets/img/clever/team.png" style="width:135px;">
                                </div>
                                <div class="dark-text has-text-left ml-30">
                                    <h5 class="text-bold">Trabaja con tu equipo</h5>
                                    <p>
                                    Da accesos y permisos a una o varias personas de tu equipo para poder editar y modificar tu sitio desde tu panel de control.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="column is-6">
                            <!-- Side icon box -->
                            <div class="content content-flex">
                                <div class="dark-text">
                                    <img src="assets/img/clever/cutout.png" style="width:135px;">
                                </div>
                                <div class="dark-text has-text-left ml-30">
                                    <h5 class="text-bold">Soporte técnico</h5>
                                    <p>
                                    Nuestro equipo de soporte técnico realiza seguimientos de los problemas reportados por ustedes nuestros usuarios, para que tu sitio siempre funcione sin complicaciones.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="section-cta has-text-centered pb-40">
                        <a href="#contacto" class="button button-cta primary-btn raised">Habla con un asesor</a>
                        <p>Contáctanos para una asesoría sin compromiso.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FIN SECCION DEMO-->

    <div class="section is-medium">
        <div class="container">
            <!-- Title -->
            <div class="section-title-wrapper has-text-centered">
                <h2 class="section-title-landing">Testimonios</h2>
                <h4>Lo que dicen nuestros clientes de nosotros</h4>
            </div>

            <div class="content-wrapper">
                <div class="columns">
                    <div class="column"></div>

                    <div class="column is-6">
                        <!-- Carousel wrapper -->
                        <div class="testimonials is-wavy">
                            <!-- Testimonial item -->
                            <div class="testimonial-item">
                                <div class="flex-card card-overflow raised">
                                    <div class="testimonial-avatar">
                                        <img src="assets/img/clever/laura-dubois.jpg" alt="" data-demo-src="assets/img/clever/laura-dubois.jpg">
                                    </div>
                                    <div class="testimonial-name">
                                        <h3>Laura Dubois</h3>
                                        <span>Bloguera de viajes</span>
                                    </div>
                                    <div class="testimonial-content">
                                        <p>
                                        Como amante de los viajes, siempre quise compartir mis experiencias. Un blog fue la respuesta. Gracias a él, puedo conectar con personas de todo el mundo y compartir mis aventuras. Este blog me ha permitido crear una comunidad apasionada de viajeros, y estoy emocionado por lo que está por venir
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonial item -->
                            <div class="testimonial-item">
                                <div class="flex-card card-overflow raised">
                                    <div class="testimonial-avatar">
                                        <img src="250x250.png" alt="" data-demo-src="assets/img/clever/gerardo-santos.jpg">
                                    </div>
                                    <div class="testimonial-name">
                                        <h3>Gerardo Santos</h3>
                                        <span>Emprendedor</span>
                                    </div>
                                    <div class="testimonial-content">
                                        <p>
                                        Tenía mi negocio, pero sentía que necesitaba llegar a más clientes. Implementé un sitio web y una tienda en línea, y wow, ¡qué diferencia! Mi negocio ahora está abierto 24/7, y las ventas se han disparado. ¡Gracias a esta plataforma, mi negocio está en la cima del juego digital!
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonial item -->
                            <div class="testimonial-item">
                                <div class="flex-card card-overflow raised">
                                    <div class="testimonial-avatar">
                                        <img src="250x250.png" alt="" data-demo-src="assets/img/clever/maria-santoro.jpg">
                                    </div>
                                    <div class="testimonial-name">
                                        <h3>Maria Santoro</h3>
                                        <span>Empresaria</span>
                                    </div>
                                    <div class="testimonial-content">
                                        <p>
                                        Como dueña de una tienda, la administración de mi negocio solía ser un desafío. Sin embargo, con un panel de control que me permite gestionar todo desde un solo lugar, la vida se ha vuelto mucho más sencilla. Puedo actualizar productos y mantener mi tienda actualizada en minutos, sin importar dónde me encuentre. Esta plataforma ha transformado la forma en que hago negocios.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="column"></div>
                    
                </div>
                <!--CTA-->
                <div class="section-cta has-text-centered">
                    <a href="#contacto" class="button button-cta primary-btn">Habla con un asesor</a>
                    <p>Contáctanos para una asesoría sin compromiso.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="pricing" class="section is-grey is-medium">
        <div class="container">
            <!-- Title -->
            <div class="section-title-wrapper has-text-centered">
                <h2 class="section-title-landing">Precios</h2>
                <h4>¿Cuánto cuesta tener un sitio web, un blog y una tienda en línea?</h4>
            </div>

            <div class="pricing-wrapper">
                <div class="columns">
                    <div class="column is-4">
                        <div class="pricing-box">
                            <!--<img src="assets/img/graphics/icons/ecommerce-pricing-icon-1-core.svg" data-base-url="assets/img/graphics/icons/ecommerce-pricing-icon-1" data-extension=".svg" alt="">-->
                            <h3>Sitio web</h3>
                            <p>Para publicidad básica</p>
                            <div class="price">
                                <div class="price-number">
                                    <span style="color: #0047bc;">$7,500<small>MXN</small></span>
                                </div>
                                <small>más $200mxn mensuales</small>
                            </div>
                            <p>Página de venta</p>
                            <p>Página de contacto</p>
                            <p>Optimización para Google</p>
                            <p>Formulario de contacto</p>
                            <p>Chat de WhatsApp</p>
                            <p>Redes sociales</p>                        
                            <!--<a class="button primary-btn raised is-fullwidth">Comprar ahora</a>-->
                        </div>
                    </div>
                    <div class="column is-4">
                        <div class="pricing-box">
                            <!--<img src="assets/img/graphics/icons/ecommerce-pricing-icon-2-core.svg" data-base-url="assets/img/graphics/icons/ecommerce-pricing-icon-2" data-extension=".svg" alt="">-->
                            <h3>Blog</h3>
                            <p>Para estrategia en google</p>
                            <div class="price">
                                <div class="price-number">
                                    <span style="color: #0047bc;">$12,000<small>MXN</small></span>
                                </div>
                                <small>más $300mxn mensuales</small>
                            </div>
                            <p>Página de venta</p>
                            <p>Página de contacto</p>
                            <p>Optimización para Google</p>
                            <p>Formulario de contacto</p>
                            <p>Chat de WhatsApp</p>
                            <p>Redes sociales</p>             
                            <p>Buscador de artículos</p>
                            <p>Una página por cada artículo</p>
                            <!--<a class="button primary-btn raised is-fullwidth">Comprar ahora</a>-->
                        </div>
                    </div>
                    <div class="column is-4">
                        <div class="pricing-box">
                            <!--<img src="assets/img/graphics/icons/ecommerce-pricing-icon-3-core.svg" data-base-url="assets/img/graphics/icons/ecommerce-pricing-icon-3" data-extension=".svg" alt="">-->
                            <h3>Tienda en línea</h3>
                            <p>Para automatizar ventas</p>
                            <div class="price">
                                <div class="price-number">
                                    <span style="color: #0047bc;">$19,500<small>MXN</small></span>
                                </div>
                                <small>más $400mxn mensuales</small>
                            </div>
                            <p>Página de venta</p>
                            <p>Página de contacto</p>
                            <p>Optimización para Google</p>
                            <p>Formulario de contacto</p>
                            <p>Chat de WhatsApp</p>
                            <p>Redes sociales</p>                        
                            <p>Buscador de artículos</p>
                            <p>Una página por cada artículo</p>
                            <p>Buscador de productos</p>
                            <p>Una página por cada producto</p>
                            <p>Carrito de compras</p>
                            <p>Checkout</p>
                            <p>Conexión con Mercado Pago</p>
                            <!--<a class="button primary-btn raised is-fullwidth">Comprar ahora</a>-->
                        </div>
                    </div>
                </div>
            </div>

            <!--CTA-->
            <div class="section-cta has-text-centered">
                <a href="#contacto" class="button button-cta primary-btn">Habla con un asesor</a>
                <p>Contáctanos para una asesoría sin compromiso.</p>
            </div>
        </div>
    </div>

    <div id="contacto" class="hero-body">
        <div class="container">
            <div class="columns is-vcentered">
                <div class="column is-5 is-offset-1 signup-column has-text-left">
                    <!--Update Pill-->
                    <div class="update-pill">
                        <span class="inner-tag">Atención</span>
                        <span class="inner-text">Te regalamos la primer asesoría</span>
                    </div>

                    <div class="section-title-wrapper">
                        <h2 class="section-title-landing">Contáctanos</h2>
                        <h4>
                            No esperes más, ponte en contacto con nosotros, platícanos de tu negocio y te damos una asesoría personalizada completamente <strong>GRATIS</strong>.                
                        </h4>
                        <h5>
                            Déjanos tus datos y uno de nuestros asesores se pondrá en contacto contigo a la brevedad.
                        </h5>
                    </div>

                </div>
                <div class="column is-5 is-offset-1">
                    <!-- Header Form -->
                    <div class="hero-form">
                        <div class="flex-card">
                            <div class="field">
                                <label>Nombre completo <small>*</small></label>
                                <div class="control has-icons-left">
                                    <input v-model="lead.txtNombreCompleto" class="input is-medium has-shadow" type="text" placeholder="">
                                    <span class="icon is-small is-left">
                                        <i class="sl sl-icon-user"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="field">
                                <label>Nombre de la empresa <small>*</small></label>
                                <div class="control has-icons-left">
                                    <input v-model="lead.txtEmpresa" class="input is-medium has-shadow" type="text" placeholder="">
                                    <span class="icon is-small is-left">
                                        <i class="sl sl-icon-settings"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="field">
                                <label>Rol en la empresa <small>*</small></label>
                                <div class="control has-icons-left">
                                    <input v-model="lead.txtRol" class="input is-medium has-shadow" type="text" placeholder="">
                                    <span class="icon is-small is-left">
                                        <i class="sl sl-icon-badge"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="field">
                                <label>Correo electrónico <small>*</small></label>
                                <div class="control has-icons-left">
                                    <input v-model="lead.txtEmail" class="input is-medium has-shadow" type="text" placeholder="">
                                    <span class="icon is-small is-left">
                                        <i class="sl sl-icon-envelope-open"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="field">
                                <label>Número de WhatsApp <small>*</small></label>
                                <div class="control has-icons-left">
                                    <input v-model="lead.txtWhatsapp" class="input is-medium has-shadow" type="text" placeholder="">
                                    <span class="icon is-small is-left">
                                        <i class="sl sl-icon-phone  "></i>
                                    </span>
                                </div>
                            </div>


                            <div class="field switch-toggle-wrap is-grouped pt-10 pb-10">
                                <div class="control">
                                    <label class="slide-toggle">
                                        <input type="checkbox">
                                        <span class="toggler">
                                        <span class="active">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        </span>
                                                            <span class="inactive">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                                        </span>
                                        </span>
                                    </label>
                                </div>
                                <div class="control">
                                    <span>Al dar click, acepto la
                                    <a>Política de privacidad</a>.</span>
                                </div>
                            </div>

                            <div class="field">
                                <div class="control">
                                    <button class="button button-cta primary-btn is-rounded is-bold is-fullwidth raised" type="button" @click="sendLead">
                                        Enviar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
    require_once("footer.php");
?>
