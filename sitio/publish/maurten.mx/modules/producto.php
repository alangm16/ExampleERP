<?php
$usuario = $_SESSION['usuario'];
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>

<style>[v-cloak]{display:none;}</style>

<main class="main">
    <div class="page-wrapper producto" id="vue-content" v-if="detalles_producto.GENERAL">
        <section class="fst-sec-product" v-cloak>
            <div>

                <!-- Vista exclusiva bicarb -->
                <div v-if="esBicarb" v-cloak>
                    <div>
                        <div class="nav-product container-fluid">
                            <nav>
                                <a href="<?= $ref_rel ?>inicio" class="link-nav-p">Inicio</a>
                                /
                                <a @click="ir_a_tienda_categoria()" class="link-nav-p" v-if="obtener_categoria_producto">{{ obtener_categoria_producto }}</a>
                                / <span v-html="nombre_sin_br"></span>
                            </nav>
                        </div>
                    </div>


                    <div class="product-details-top container-fluid" v-cloak>
                        <div class="row">
                            <div class="col-md-8 columna">
                                <div class="product-gallery product-gallery-vertical">
                                    <div class="d-flex justify-content-center align-items-center cont-img-product">
                                        <div class="img-v-producto">
                                            <img :src="ruta_a_imagen()" alt="" style="width: 90%; height: 90%; position: relative; padding: 0.5rem;">
                                        </div><!-- End .product-main-image -->
                                    </div><!-- End .row -->
                                </div><!-- End .product-gallery -->
                            </div><!-- End .col-md-6 -->

                            <div class="col-md-4 columna" v-cloak>
                                <div class="product-details">
                                    <div class="detalles-producto">
                                        <div class="detalles-titulo-producto">
                                            <h1 class="product-title detalles-titulo" style="max-width: 400px; word-wrap: break-word;"><span v-html="nombre_producto_modificado"></span></h1>
                                        </div>
                                    </div>
                                    <!-- End .product-title -->
                                    <div class="detalles-producto">
                                        <div class="product-content detalles-des mb-3">
                                            <p style="max-width: 400px; word-wrap: break-word;" v-html="detalles_producto.GENERAL.DESCRIPCION"></p>
                                        </div>
                                    </div>
                                    <div class="detalles-producto">
                                        <div class="product-content detalles-des mb-3">
                                            <a href="../como-usar-sistema-bicarb">
                                                <p style="text-decoration: underline;">¿Cuándo usar el Bicarb System?</p>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="detalles-producto">
                                        <div class="product-content detalles-des mb-3">
                                            <p>El Bicarb System incluye un recipiente para mezclar, un componente de hidrogel, un componente de bicarbonato y acceso al Sistema Digital Bicarb.</p>
                                        </div>
                                    </div>

                                    <div class="detalles-producto">
                                        <div class="product-content detalles-des mb-3">

                                            <p>Caja con 4 porciones.</p>

                                        </div>
                                    </div>

                                    <div class="detalles-producto botones-bicarb mt-2 mb-5" v-cloak>
                                        <div class="d-flex flex-column flex-md-row justify-content-between">
                                            <div class="col-12 col-md-6 mb-2 mb-md-0 btn-usuarios">
                                                <button class="btn btn-primary w-100">
                                                    <a onclick="window.location.href='<?= $ref_rel ?>bicarb-guide-tipo-atleta'">Usuario por primera vez</a>

                                                </button>
                                            </div>
                                            <div class="col-12 col-md-6 btn-usuarios">
                                                <button class="btn btn-secondary w-100" onclick="window.location.href='<?= $ref_rel ?>bicarb-opciones-de-compra'">
                                                    Usuario experimentado
                                                </button>
                                            </div>
                                        </div>
                                    </div>


                                     <!-- End .product-content -->
                                     <div class="detalles-producto" v-cloak>
                                         <div class="detalles-precio">
                                             ${{ formatear_precio(detalles_producto.GENERAL.PRECIO_REFERENCIA) }} <span>IVA incluido</span>
                                         </div>
                                     </div>
                                    
                                    <!-- Alternativas de compra - solo si está agotado y tiene alternativas -->
                                    <div class="detalles-producto" v-if="esta_agotado(detalles_producto.GENERAL) && obtener_alternativas_compra(detalles_producto.CARACTERISTICAS)" v-cloak>
                                        <!-- Etiqueta de Agotado -->
                                        <div class="mb-3">
                                            <span class="product-label label-agotado">
                                                <i class="fas fa-exclamation-triangle"></i> AGOTADO
                                            </span>
                                        </div>
                                        
                                        <div class="alternativas-compra-container" v-cloak>
                                            <div class="alert alert-info">
                                                <h6 class="text-primary mb-2">
                                                    <i class="fas fa-external-link-alt mr-1"></i>Encuéntralo en:
                                                </h6>
                                                <div class="alternativas-links">
                                                    <a v-for="(enlace, index) in obtener_enlaces_alternativas(detalles_producto.CARACTERISTICAS)"
                                                        :key="index"
                                                        :href="enlace"
                                                        target="_blank"
                                                        class="btn btn-sm btn-outline-primary"
                                                        :title="enlace">
                                                        <i class="fas fa-external-link-alt mr-1"></i>
                                                        Ver en Amazon
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- End .product-price -->
                                    <div class="detalles-producto" v-if="!esta_agotado(detalles_producto.GENERAL)" v-cloak>                                        <!-- Solo mostrar cantidad y carrito si NO es Bicarb -->
                                        <div class="flexbox-carrito-cant" v-if="!esBicarb">
                                            <div style="width: fit-content;">
                                                <div class="container-cantidad-pd">
                                                    <div class="btn-custom-count" @click="cambiar_cantidad(-1)">-</div>
                                                    <input type="number" @change="reescribir_a_uno" v-model="cantidad" value="1">
                                                    <div class="btn-custom-count" @click="cambiar_cantidad(1)">+</div>
                                                </div><!-- End .product-details-quantity -->
                                            </div><!-- End .details-filter-row -->
                                            
                                            <div v-if="checar_evento_activo(detalles_producto.CARACTERISTICAS)" class="product-details-action btn-add-carrito" v-cloak>
                                                <button @click="">Reservar</button>
                                            </div><!-- End .product-details-action -->

                                            <div v-else class="product-details-action btn-add-carrito" v-cloak>
                                                <button @click="agregar_productos_carrito">Añadir al carrito</button>
                                            </div><!-- End .product-details-action -->
                                        </div>
                                    </div>
                                    <!-- End .product-actions -->
                                </div><!-- End .product-details -->
                            </div><!-- End .col-md-6 -->
                        </div><!-- End .row -->
                    </div><!-- End .product-details-top -->

                    <section class="bg-white ingredientes-producto" v-cloak>
                        <div class="container-fluid">
                            <div class="mt-3">
                                <div class="p-5 info-adicional-product">

                                    <div v-if="galeria_imagenes.length > 0 ">
                                        <div class="row">
                                            <div class="col-md-8 pb-2 galeria-seccion">
                                                <div v-if="ruta_galeria_imagenes().length > 0" :class="['galeria-grid', (ruta_galeria_imagenes().length % 2 === 0 ? 'galeria-par' : 'galeria-impar')]">
                                                    <div
                                                        v-for="(rutaImagen, index) in ruta_galeria_imagenes()"
                                                        :key="index"
                                                        class="imagen-item">
                                                        <img :src="rutaImagen" :alt="`Imagen ${index + 1}`" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 mt-1 pb-2 ingredientes-contenedor" id="usuario-nuevo">

                                                <div v-if="detalle_descripcion_adicional">
                                                    <div class="detalles-adicional mb-3">
                                                        <div v-html="detalle_descripcion_adicional"></div>
                                                    </div>
                                                </div>

                                                <div id="accordion1" class="border rounded">
                                                    <div class="card border-0">
                                                        <div class="card-header" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                            <h5 class="mb-0">
                                                                <button class="btn" type="button">
                                                                    <span style="font-size: 1.2rem;"><strong>INGREDIENTES</strong> POR PORCION</span>
                                                                    <span class="collapse-icon"></span>
                                                                </button>
                                                            </h5>
                                                        </div>
                                                        <div id="collapseOne" class="collapse show border-top" aria-labelledby="headingOne" data-parent="#accordion1">
                                                            <div class="card-body">
                                                                <!-- TEMPORAL: eliminar el if cuando se quite la solución de paquetes -->
                                                                <div v-if="numSlidesPaquete() === 0" v-html="detalle_ingredientes" class="ingredientes-block"></div>
                                                                <!-- INICIO solución temporal carrusel paquetes -->
                                                                <div v-else>
                                                                    <div v-html="detalle_ingredientes"></div>
                                                                    <div v-if="numSlidesPaquete() > 1" class="paquete-carrusel-dots">
                                                                        <span
                                                                            v-for="(dot, idx) in numSlidesPaquete()"
                                                                            :key="idx"
                                                                            :class="['dot', { active: idx === slideActualPaquete }]"
                                                                            @click="mostrarSlidePaquete(idx)"></span>
                                                                    </div>
                                                                </div>
                                                                <!-- FIN solución temporal carrusel paquetes -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div id="accordion2" class="border rounded mt-3">
                                                    <div class="card border-0">
                                                        <div class="card-header collapsed" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                            <h5 class="mb-0">
                                                                <button class="btn" type="button">
                                                                    <span>INFORMACIÓN NUTRICIONAL</span>
                                                                    <span class="collapse-icon"></span>
                                                                </button>
                                                            </h5>
                                                        </div>
                                                        <div id="collapseTwo" class="collapse border-top" aria-labelledby="headingTwo" data-parent="#accordion2">
                                                            <div class="card-body">
                                                                <div v-if="imagenes_declaracion_nutrimental.length > 0">
                                                                    <div v-for="(item, index) in imagenes_declaracion_nutrimental" :key="index" class="declaracion-nutrimental-slide" :style="{ display: index === slideActualDeclaracionNutrimental ? '' : 'none' }">
                                                                        <img :src="'<?= $ref_rel ?>assets/images/maurten/etiquetas-declaracion-nutrimental/' + item.imagen" :alt="'Declaración nutrimental - ' + item.nombre" style="width: 100%; max-width: 100%; height: auto;">
                                                                    </div>
                                                                    <div v-if="imagenes_declaracion_nutrimental.length > 1" class="declaracion-nutrimental-dots mt-3">
                                                                        <span
                                                                            v-for="(item, idx) in imagenes_declaracion_nutrimental"
                                                                            :key="idx"
                                                                            :class="['dot', { active: idx === slideActualDeclaracionNutrimental }]"
                                                                            @click="mostrarSlideDeclaracionNutrimental(idx)"></span>
                                                                    </div>
                                                                </div>
                                                                <div v-else>
                                                                    <span v-html="detalle_info_nutrimental"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        </div>
                                    </template>
                                    <div v-if="!esTarjetaRegalo">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div id="accordion1" class="border rounded">
                                                    <div class="card border-0">
                                                        <div class="card-header" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                            <h5 class="mb-0">
                                                                <button class="btn" type="button">
                                                                    <span>INGREDIENTES</span>
                                                                    <span class="collapse-icon"></span>
                                                                </button>
                                                            </h5>
                                                        </div>
                                                        <div id="collapseOne" class="collapse show border-top" aria-labelledby="headingOne" data-parent="#accordion1">
                                                            <div class="card-body">
                                                                <div v-if="numSlidesPaquete() === 0" v-html="detalle_ingredientes"></div>
                                                                <div v-else>
                                                                    <div v-html="detalle_ingredientes"></div>
                                                                    <div v-if="numSlidesPaquete() > 1" class="paquete-carrusel-dots">
                                                                        <span
                                                                            v-for="(dot, idx) in numSlidesPaquete()"
                                                                            :key="idx"
                                                                            :class="['dot', { active: idx === slideActualPaquete }]"
                                                                            @click="mostrarSlidePaquete(idx)"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div id="accordion2" class="border rounded">
                                                    <div class="card border-0">
                                                        <div class="card-header collapsed" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                            <h5 class="mb-0">
                                                                <button class="btn" type="button">
                                                                    <span>INFORMACIÓN NUTRICIONAL</span>
                                                                    <span class="collapse-icon"></span>
                                                                </button>
                                                            </h5>
                                                        </div>
                                                        <div id="collapseTwo" class="collapse border-top" aria-labelledby="headingTwo" data-parent="#accordion2">
                                                            <div class="card-body">
                                                                <div v-if="imagenes_declaracion_nutrimental.length > 0">
                                                                    <div v-for="(item, index) in imagenes_declaracion_nutrimental" :key="index" class="declaracion-nutrimental-slide" :style="{ display: index === slideActualDeclaracionNutrimental ? '' : 'none' }">
                                                                        <img :src="'<?= $ref_rel ?>assets/images/maurten/etiquetas-declaracion-nutrimental/' + item.imagen" :alt="'Declaración nutrimental - ' + item.nombre" style="width: 100%; max-width: 100%; height: auto;">
                                                                    </div>
                                                                    <div v-if="imagenes_declaracion_nutrimental.length > 1" class="declaracion-nutrimental-dots mt-3">
                                                                        <span
                                                                            v-for="(item, idx) in imagenes_declaracion_nutrimental"
                                                                            :key="idx"
                                                                            :class="['dot', { active: idx === slideActualDeclaracionNutrimental }]"
                                                                            @click="mostrarSlideDeclaracionNutrimental(idx)"></span>
                                                                    </div>
                                                                </div>
                                                                <div v-else>
                                                                    <span v-html="detalle_info_nutrimental"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </section>

                    <section>
                        <div class="container-fluid bicarb-3col " id="elige-tamano">
                            <div class="mt-3">
                                <div class="row">
                                    <div class="col-lg-4 col-12 d-flex  align-items-center flex-column">
                                        <h3>Elige el tamaño <br> adecuado</h3>
                                    </div>
                                    <div class="col-lg-4 col-12 d-flex justify-content-start align-items-start flex-column">
                                        <p class="pb-2">El<strong> Maurten Bicarb System</strong>viene en cinco tamaños: 12, 15, 19, 22 y 25. El tamaño adecuado se determina según el peso del atleta y su experiencia previa. Generalmente, cuanto más pesado sea el atleta, mayor será el tamaño, pero puede que este no sea el caso para quienes lo usan por primera vez.</p>
                                        <p>Si eres nuevo al <strong>Maurten Bicarb System,</strong> le recomendamos una dosis de ~0,25 g/kg; los atletas más experimentados pueden llegar hasta ~0,3 g.</p>
                                    </div>

                                    <div class="col-lg-4 col-12 ">
                                        <img src="../assets/images/maurten/bicarb/bicarb-tabla-de-compra-538x1024.webp" alt="">
                                        <div class="detalles-producto botones-bicarb mt-2 mb-5">
                                            <div class="col-12 col-md-6 btn-usuarios">
                                                <button class="btn btn-secondary w-100" onclick="window.location.href='<?= $ref_rel ?>bicarb-opciones-de-compra'">
                                                    Elige el Bicarb System para tí
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </section>

                    <section
                        v-for="(seccion, index) in secciones_personalizadas"
                        :key="index"
                        class="bg-white">
                        <div class="container-fluid">
                            <div class="g-sz-container">
                                <div class="p-5 g-pd">
                                    <div v-if="seccion.titulo && seccion.descripcion && seccion.imagen">
                                        <div class="row m-0 flex-md-nowrap flex-wrap seccion-personalizada-imagen">
                                            <div class="col-md-6 col-12 p-0">
                                                <div class="sec-general-product">
                                                    <div class="container-general">
                                                        <div class="title-general-sec">
                                                            <h2>{{ seccion.titulo }}</h2>
                                                        </div>
                                                        <div class="info-general-sec">
                                                            <p v-html="seccion.descripcion"></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-12 p-0">
                                                <img :src="ruta_imagen_seccion(seccion.imagen)" alt="" style="width: 100%">
                                            </div>
                                        </div>
                                    </div>

                                    <div v-else>
                                        <div class="row m-0">
                                            <div class="col-md-12 p-0">
                                                <div class="sec-general-product">
                                                    <div class="container-general">
                                                        <div class="title-general-sec">
                                                            <h2>{{ seccion.titulo }}</h2>
                                                        </div>
                                                        <div class="info-general-sec">
                                                            <p v-html="seccion.descripcion"></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </section>


                    <section class="bg-white" v-if="!esTarjetaRegalo">
                        <div class="container-fluid">
                            <div class=" g-sz-container">
                                <div class="p-5 g-pd">
                                    <div>
                                        <div class="row m-0">
                                            <div class="col-md-6 p-0">
                                                <div>
                                                    <img src="<?= $ref_rel ?>assets/images/maurten/productos/maurten-mexico-sec2.png" alt="" style="width: 100%">
                                                </div>
                                            </div>
                                            <div class="col-md-6 p-0">
                                                <div class="sec-general-product">
                                                    <div class="container-general">
                                                        <div>
                                                            <div class="title-general-sec">
                                                                <h2>La guía energética</h2>
                                                            </div>
                                                            <div class="info-general-sec">
                                                                <div>
                                                                    <p>Perfecciona tu estrategia de alimentación para adaptarla mejor a la situación de entrenamiento o competencia. Nuestros científicos del deporte han diseñado cuidadosamente las guías energéticas de Maurten para ofrecer el producto adecuado en el momento adecuado y, así, optimizar la ingesta de carbohidratos en una gama de deportes e intensidades.</p>
                                                                </div>
                                                                <a href="#">La guía energética</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>




                </div>

                <div v-else>
                    <div>
                        <div class="nav-product">
                            <nav>
                                <a href="<?= $ref_rel ?>inicio" class="link-nav-p">Inicio</a>
                                /
                                <a href="javascript:void(0)" @click="ir_a_tienda_categoria()" class="link-nav-p" v-if="obtener_categoria_producto">{{ obtener_categoria_producto }}</a>
                                / <span v-html="nombre_sin_br"></span>
                            </nav>
                        </div>
                    </div>


                    <div class="product-details-top" v-if="!esTarjetaRegalo">
                        <div class="row">
                            <div class="col-md-8 columna">
                                <div class="product-gallery product-gallery-vertical">
                                    <div class="d-flex justify-content-center align-items-center cont-img-product">
                                        <div class="img-v-producto">
                                            <img :src="ruta_a_imagen()" alt="" style="width: 90%; height: 90%; position: relative; padding: 0.5rem;">
                                        </div><!-- End .product-main-image -->
                                    </div><!-- End .row -->
                                </div><!-- End .product-gallery -->
                            </div><!-- End .col-md-6 -->

                            <div class="col-md-4 columna">
                                <div class="product-details">
                                    <div class="detalles-producto">
                                        <div class="detalles-titulo-producto">
                                            <h1 class="product-title detalles-titulo" style="max-width: 400px; word-wrap: break-word;"><span v-html="nombre_producto_modificado"></span></h1>
                                        </div>
                                    </div>
                                    <!-- End .product-title -->
                                    <div class="detalles-producto" v-if="!esTarjetaRegalo">
                                        <div class="product-content detalles-des">
                                            <p style="max-width: 400px; word-wrap: break-word;" v-html="detalles_producto.GENERAL.DESCRIPCION"></p>
                                        </div>
                                    </div>

                                    <div class="detalles-producto" v-if="es_drinkmix && !esTarjetaRegalo">
                                        <div class="product-content detalles-des mb-3">
                                            <p style="max-width: 400px; word-wrap: break-word;">
                                                <strong>Fórmula mejorada</strong> - explorarla <a @click="scroll_a_seccion('formula-mejorada')" class="text-underline">aquí</a>
                                            </p>
                                        </div>
                                    </div>
                                    <!-- End .product-content -->

                                    <!-- Vista normal para productos que no son tarjeta de regalo -->
                                    <template v-if="!esTarjetaRegalo">
                                        <div class="detalles-producto">
                                            <div v-if="!checar_evento_activo(detalles_producto.CARACTERISTICAS)" class="detalles-precio">
                                                ${{ formatear_precio(detalles_producto.GENERAL.PRECIO_REFERENCIA) }} <span>IVA incluido</span>
                                            </div>
                                        </div>

                                        <!-- Alternativas de compra - solo si está agotado y tiene alternativas -->
                                        <div class="detalles-producto" v-if="esta_agotado(detalles_producto.GENERAL) && obtener_alternativas_compra(detalles_producto.CARACTERISTICAS)">
                                            <div class="alternativas-compra-container">
                                                <div class="alert alert-info">
                                                    <h6 class="text-primary mb-2">
                                                        <i class="fas fa-external-link-alt mr-1"></i>Encuéntralo en:
                                                    </h6>
                                                    <div class="alternativas-links">
                                                        <a v-for="(enlace, index) in obtener_enlaces_alternativas(detalles_producto.CARACTERISTICAS)"
                                                            :key="index"
                                                            :href="enlace"
                                                            target="_blank"
                                                            class="btn btn-sm btn-outline-primary"
                                                            :title="enlace">
                                                            <i class="fas fa-external-link-alt mr-1"></i>
                                                            Ver en Amazon
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- End .product-price -->
                                        <div class="detalles-producto" v-if="!esta_agotado(detalles_producto.GENERAL)">
                                            <div class="flexbox-carrito-cant" v-if="!esBicarb">
                                                <div style="width: fit-content;">
                                                    <div v-if="!checar_evento_activo(detalles_producto.CARACTERISTICAS)" class="container-cantidad-pd">
                                                        <div class="btn-custom-count" @click="cambiar_cantidad(-1)">-</div>
                                                        <input type="number" @change="reescribir_a_uno" v-model="cantidad" value="1">
                                                        <div class="btn-custom-count" @click="cambiar_cantidad(1)">+</div>
                                                    </div><!-- End .product-details-quantity -->
                                                </div><!-- End .details-filter-row -->

                                                <div v-if="checar_evento_activo(detalles_producto.CARACTERISTICAS)" class="product-details-action btn-add-carrito">
                                                    <button @click="mostrar_modal_reserva()">Reservar</button>
                                                </div><!-- End .product-details-action -->

                                                <div v-else class="product-details-action btn-add-carrito">
                                                    <button @click="agregar_productos_carrito">Añadir al carrito</button>
                                                </div><!-- End .product-details-action -->
                                            </div>
                                        </div>
                                    </template>
                                    <!-- End .product-actions -->
                                </div><!-- End .product-details -->
                            </div><!-- End .col-md-6 -->
                        </div><!-- End .row -->
                    </div><!-- End .product-details-top -->

                    <section class="bg-white ingredientes-producto">
                        <div class="container-fluid">
                            <div class="mt-3">
                                <div class="p-5 info-adicional-product">
                                    <!-- Vista para tarjeta de regalo -->
                                    <div v-if="esTarjetaRegalo" class="row" v-cloak>
                                        <div class="col-md-6 d-flex align-items-center justify-content-center" style="min-height: 400px;">
                                            <div v-if="ruta_a_imagen()" class="d-flex justify-content-center align-items-center cont-img-product" style="width: 100%; max-width: 400px;">
                                                <div class="img-v-producto">
                                                    <img :src="ruta_a_imagen()" alt="Tarjeta de regalo Maurten" style="width: 90%; height: 90%; position: relative; padding: 0.5rem;">
                                                </div>
                                            </div>
                                            <div v-else style="background-color: #000; width: 100%; max-width: 400px; aspect-ratio: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px; border-radius: 8px;">
                                                <div style="font-size: 80px; color: #fff; margin-bottom: 20px;">M</div>
                                                <div style="color: #fff; font-size: 14px; margin-bottom: 10px; letter-spacing: 2px;">GIFT CARD</div>
                                                <div style="color: #fff; font-size: 24px; font-weight: 600; margin-bottom: 20px;">MAURTEN</div>
                                                <div style="color: #fff; font-size: 20px; font-weight: 500;">
                                                    ${{ monto_seleccionado && monto_seleccionado > 0 ? formatear_precio(monto_seleccionado) : '0.00' }} MXN
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-4">
                                                <h1 class="mb-2" style="font-size: 2rem; font-weight: 700; color: #000;">Tarjeta de Regalo Maurten</h1>
                                                <p class="mb-4" style="color: #666; font-size: 1rem;">Elige el monto y regala nutrición premium</p>
                                            </div>
                                            
                                            <div class="mb-4">
                                                <h6 class="mb-3" style="font-weight: 600; color: #000; font-size: 0.85rem; letter-spacing: 0.5px;">SELECCIONA UN MONTO</h6>
                                                <div class="d-flex flex-wrap" style="gap: 10px;">
                                                    <button 
                                                        v-for="monto in montos_predefinidos" 
                                                        :key="monto"
                                                        @click="seleccionar_monto(monto)"
                                                        :style="{
                                                            'min-width': '80px',
                                                            'padding': '10px 20px',
                                                            'border': '1px solid #000',
                                                            'border-radius': '4px',
                                                            'background-color': monto_seleccionado === monto ? '#000' : '#fff',
                                                            'color': monto_seleccionado === monto ? '#fff' : '#000',
                                                            'font-weight': '500',
                                                            'cursor': 'pointer',
                                                            'transition': 'all 0.3s ease'
                                                        }"
                                                        @mouseover="$event.target.style.opacity = '0.8'"
                                                        @mouseout="$event.target.style.opacity = '1'">
                                                        ${{ monto.toLocaleString('es-MX') }}
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-4">
                                                <h6 class="mb-2" style="font-weight: 600; color: #000; font-size: 0.85rem; letter-spacing: 0.5px;">O INGRESA UN MONTO PERSONALIZADO</h6>
                                                <div class="input-group" style="max-width: 300px;">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" style="background-color: #fff; border: 1px solid #000; border-right: none; color: #000;">$</span>
                                                    </div>
                                                    <input 
                                                        type="number" 
                                                        v-model="monto_personalizado" 
                                                        @input="usar_monto_personalizado"
                                                        @blur="usar_monto_personalizado"
                                                        class="form-control" 
                                                        placeholder="Mínimo $100 MXN"
                                                        min="100"
                                                        step="1"
                                                        style="border: 1px solid #000; border-left: none; background-color: #fff; color: #000;">
                                                </div>
                                                <small class="text-muted" style="display: block; margin-top: 5px; color: #666;">Mínimo $100 MXN</small>
                                            </div>

                                            <div class="mb-4" style="min-height: 40px;">
                                                <div style="font-size: 1.5rem; font-weight: 600; color: #000;">
                                                    ${{ monto_seleccionado && monto_seleccionado > 0 ? formatear_precio(monto_seleccionado) : '0.00' }} <span style="font-size: 1rem; font-weight: normal;">MXN</span>
                                                </div>
                                            </div>

                                            <div class="product-details-action btn-add-carrito mb-3">
                                                <button 
                                                    @click="agregar_productos_carrito" 
                                                    :disabled="!monto_seleccionado || monto_seleccionado < 100"
                                                    style="
                                                        width: 100%;
                                                        max-width: 300px;
                                                        padding: 15px 30px;
                                                        background-color: #000 !important;
                                                        color: #fff !important;
                                                        border: none;
                                                        border-radius: 4px;
                                                        font-weight: 600;
                                                        font-size: 1rem;
                                                        cursor: pointer;
                                                        transition: all 0.3s ease;
                                                    "
                                                    :style="(!monto_seleccionado || monto_seleccionado < 100) ? 'opacity: 0.5; cursor: not-allowed;' : ''"
                                                    @mouseover="if(monto_seleccionado && monto_seleccionado >= 100) $event.target.style.opacity = '0.8'"
                                                    @mouseout="if(monto_seleccionado && monto_seleccionado >= 100) $event.target.style.opacity = '1'">
                                                    <span style="color: #fff !important;">Agregar al carrito</span>
                                                </button>
                                            </div>

                                            <div class="mt-3">
                                                <div style="color: #666; font-size: 1.1rem; font-weight: 500;">
                                                    <i class="fas fa-info-circle" style="margin-right: 5px;"></i> La tarjeta se entrega por correo electrónico. No requiere envío físico.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Vista normal para productos que no son tarjeta de regalo -->
                                    <template v-if="!esTarjetaRegalo">
                                        <div v-if="galeria_imagenes.length > 0 ">
                                            <div class="row">
                                                <div class="col-md-8 pb-2 galeria-seccion">
                                                    <div v-if="ruta_galeria_imagenes().length > 0" :class="['galeria-grid', (ruta_galeria_imagenes().length % 2 === 0 ? 'galeria-par' : 'galeria-impar')]">
                                                        <div
                                                            v-for="(rutaImagen, index) in ruta_galeria_imagenes()"
                                                            :key="index"
                                                            class="imagen-item">
                                                            <img :src="rutaImagen" :alt="`Imagen ${index + 1}`" />
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 mt-1 pb-2 ingredientes-contenedor" id="usuario-nuevo">

                                                    <div v-if="detalle_descripcion_adicional">
                                                        <div class="detalles-adicional mb-3">
                                                            <div v-html="detalle_descripcion_adicional"></div>
                                                        </div>
                                                    </div>

                                                    <div id="accordion1" class="border rounded">
                                                        <div class="card border-0">
                                                            <div class="card-header" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                                <h5 class="mb-0">
                                                                    <button class="btn" type="button">
                                                                        <span style="font-size: 1.2rem;"><strong>INGREDIENTES</strong> POR PORCION</span>
                                                                        <span class="collapse-icon"></span>
                                                                    </button>
                                                                </h5>
                                                            </div>
                                                            <div id="collapseOne" class="collapse show border-top" aria-labelledby="headingOne" data-parent="#accordion1">
                                                                <div class="card-body">
                                                                    <div v-if="numSlidesPaquete() === 0" v-html="detalle_ingredientes" class="ingredientes-block"></div>
                                                                    <div v-else>
                                                                        <div v-html="detalle_ingredientes"></div>
                                                                        <div v-if="numSlidesPaquete() > 1" class="paquete-carrusel-dots">
                                                                            <span
                                                                                v-for="(dot, idx) in numSlidesPaquete()"
                                                                                :key="idx"
                                                                                :class="['dot', { active: idx === slideActualPaquete }]"
                                                                                @click="mostrarSlidePaquete(idx)"></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div id="accordion2" class="border rounded mt-3">
                                                        <div class="card border-0">
                                                            <div class="card-header collapsed" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                                <h5 class="mb-0">
                                                                    <button class="btn" type="button">
                                                                        <span style="font-size: 1.2rem;">INFORMACIÓN <strong>NUTRICIONAL</strong></span>
                                                                        <span class="collapse-icon"></span>
                                                                    </button>
                                                                </h5>
                                                            </div>
                                                            <div id="collapseTwo" class="collapse border-top" aria-labelledby="headingTwo" data-parent="#accordion2">
                                                                <div class="card-body">
                                                                    <div v-if="imagenes_declaracion_nutrimental.length > 0">
                                                                        <div v-for="(item, index) in imagenes_declaracion_nutrimental" :key="index" class="declaracion-nutrimental-slide" :style="{ display: index === slideActualDeclaracionNutrimental ? '' : 'none' }">
                                                                            <img :src="'<?= $ref_rel ?>assets/images/maurten/etiquetas-declaracion-nutrimental/' + item.imagen" :alt="'Declaración nutrimental - ' + item.nombre" style="width: 100%; max-width: 100%; height: auto;">
                                                                        </div>
                                                                        <div v-if="imagenes_declaracion_nutrimental.length > 1" class="declaracion-nutrimental-dots mt-3">
                                                                            <span
                                                                                v-for="(item, idx) in imagenes_declaracion_nutrimental"
                                                                                :key="idx"
                                                                                :class="['dot', { active: idx === slideActualDeclaracionNutrimental }]"
                                                                                @click="mostrarSlideDeclaracionNutrimental(idx)"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div v-else>
                                                                        <span v-html="detalle_info_nutrimental" class="info-nutri-block"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    <div v-else>
                                        <div class="row">
                                            <div v-if="detalle_descripcion_adicional" class="col-md-12 mb-3">
                                                <div class="product-content detalles-adicional mb-3">
                                                    <div v-html="detalle_descripcion_adicional"></div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div id="accordion1" class="border rounded">
                                                    <div class="card border-0">
                                                        <div class="card-header" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                            <h5 class="mb-0">
                                                                <button class="btn" type="button">
                                                                    <span> <strong>INGREDIENTES</strong> POR PORCION</span>
                                                                    <span class="collapse-icon"></span>
                                                                </button>
                                                            </h5>
                                                        </div>
                                                        <div id="collapseOne" class="collapse show border-top" aria-labelledby="headingOne" data-parent="#accordion1">
                                                            <div class="card-body">
                                                                <!-- TEMPORAL: eliminar el if cuando se quite la solución de paquetes -->
                                                                <div v-if="numSlidesPaquete() === 0" v-html="detalle_ingredientes"></div>
                                                                <!-- INICIO solución temporal carrusel paquetes -->
                                                                <div v-else>
                                                                    <div v-html="detalle_ingredientes"></div>
                                                                    <div v-if="numSlidesPaquete() > 1" class="paquete-carrusel-dots">
                                                                        <span
                                                                            v-for="(dot, idx) in numSlidesPaquete()"
                                                                            :key="idx"
                                                                            :class="['dot', { active: idx === slideActualPaquete }]"
                                                                            @click="mostrarSlidePaquete(idx)"></span>
                                                                    </div>
                                                                </div>
                                                                <!-- FIN solución temporal carrusel paquetes -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mt-2 mt-md-0">
                                                <div id="accordion2" class="border rounded">
                                                    <div class="card border-0">
                                                        <div class="card-header collapsed" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                            <h5 class="mb-0">
                                                                <button class="btn" type="button">
                                                                    <span>INFORMACIÓN NUTRICIONAL</span>
                                                                    <span class="collapse-icon"></span>
                                                                </button>
                                                            </h5>
                                                        </div>
                                                        <div id="collapseTwo" class="collapse show  border-top" aria-labelledby="headingTwo" data-parent="#accordion2">
                                                            <div class="card-body">
                                                                <div v-if="imagenes_declaracion_nutrimental.length > 0">
                                                                    <div v-for="(item, index) in imagenes_declaracion_nutrimental" :key="index" class="declaracion-nutrimental-slide" :style="{ display: index === slideActualDeclaracionNutrimental ? '' : 'none' }">
                                                                        <img :src="'<?= $ref_rel ?>assets/images/maurten/etiquetas-declaracion-nutrimental/' + item.imagen" :alt="'Declaración nutrimental - ' + item.nombre" style="width: 100%; max-width: 100%; height: auto;">
                                                                    </div>
                                                                    <div v-if="imagenes_declaracion_nutrimental.length > 1" class="declaracion-nutrimental-dots mt-3">
                                                                        <span
                                                                            v-for="(item, idx) in imagenes_declaracion_nutrimental"
                                                                            :key="idx"
                                                                            :class="['dot', { active: idx === slideActualDeclaracionNutrimental }]"
                                                                            @click="mostrarSlideDeclaracionNutrimental(idx)"></span>
                                                                    </div>
                                                                </div>
                                                                <div v-else>
                                                                    <span v-html="detalle_info_nutrimental"></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </section>


                    <div>
                        <section

                            v-for="(grid, gridIndex) in bloques_grid"
                            :key="`grid-${gridIndex}`"
                            class="bg-white">
                            <div class="container-fluid">
                                <div class="g-sz-container">
                                    <div class="p-5 g-pd">

                                        <!-- Bloque de columnas (máximo 3) -->
                                        <div v-if="grid.tipo === 'columnas'" class="row m-0 ">
                                            <div v-if="titulo_grid_drinkmix(grid.secciones)" class="flex-column" id="formula-mejorada">
                                                <h2 class="mb-3">Fórmula mejorada . Mejor nutrición</h2>
                                                <h3 class="mb-3" style="color: black !important;">Descubre las nuevas mejoras del Drink Mix</h3>
                                            </div>

                                            <div class="row">
                                                <div
                                                    v-for="(seccion, index) in grid.secciones"
                                                    :key="`columna-${gridIndex}-${index}`"
                                                    :class="obtenerClaseColumna(grid.secciones.length)">
                                                    <div class="seccion-columna">
                                                        <!-- Imagen -->
                                                        <div class="imagen-seccion mb-3">
                                                            <img
                                                                :src="ruta_imagen_seccion(seccion.imagen)"
                                                                :alt="seccion.titulo"
                                                                class="img-fluid w-100">
                                                        </div>
                                                        <!-- Contenido -->
                                                        <div class="contenido-seccion">
                                                            <div class="title-general-sec">
                                                                <h3>{{ seccion.titulo }}</h3>
                                                            </div>
                                                            <div class="info-general-sec">
                                                                <div class="text-justify" style="word-break: break-word;" v-html="seccion.descripcion"></div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div v-else-if="grid.tipo === 'especial'" class=" mb-5 seccion-drink-mix" style="background-color: black;">
                                            <div>
                                                <div class="row m-0">
                                                    <div class="col-md-12 col-lg-6 col-12 p-4 d-flex flex-column justify-content-center">
                                                        <div class="title-general-sec-especial">
                                                            <h3 style="font-weight: bold;">{{ grid.seccion.titulo }}</h3>
                                                        </div>
                                                        <div class="info-general-sec-especial">
                                                            <div v-html="grid.seccion.descripcion"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 col-lg-6 col-12 p-0">

                                                        <div class="imagen-seccion-especial">
                                                            <img
                                                                :src="ruta_imagen_seccion(grid.seccion.imagen)"
                                                                :alt="grid.seccion.titulo"
                                                                class=" w-100">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                        <!-- Bloque individual -->

                                        <div v-else-if="grid.tipo === 'individual'">
                                            <div v-for="(seccion, index) in grid.seccion" :key="`individual-${gridIndex}-${index}`">
                                                <!-- Sección con imagen (layout alternado) -->
                                                <div v-if="seccion.titulo && seccion.descripcion && seccion.imagen" class="mb-4">
                                                    <!-- Layout PAR: Texto izquierda, Imagen derecha -->
                                                    <div v-if="gridIndex % 2 === 0" class="row m-0 flex-md-nowrap flex-wrap seccion-personalizada-imagen ">
                                                        <div class="col-md-7 col-12 p-4" style="background-color: #EEEEEE;">
                                                            <div class="sec-general-product">
                                                                <div class="container-general">
                                                                    <div class="title-general-sec">
                                                                        <h2 style="font-weight: bold;">{{ seccion.titulo }}</h2>
                                                                    </div>
                                                                    <div class="info-general-sec">
                                                                        <div v-html="seccion.descripcion"></div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-md-5 col-12 p-0">


                                                            <img :src="ruta_imagen_seccion(seccion.imagen)">

                                                        </div>
                                                    </div>
                                                    <div v-if="gridIndex % 2 === 1" class="row m-0 flex-md-nowrap ">
                                                        <div class="col-md-5 col-12 p-0 order-0 order-md-1">
                                                            <img :src="ruta_imagen_seccion(seccion.imagen)" :alt="seccion.titulo" class="img-fluid w-100 h-100" style="object-fit: cover;">
                                                        </div>
                                                        <div class="col-md-7 col-12 p-0 order-1 order-md-2">
                                                            <div class="sec-general-product">
                                                                <div class="container-general">
                                                                    <div class="title-general-sec">
                                                                        <h2 style="font-weight: bold;">{{ seccion.titulo }}</h2>
                                                                    </div>
                                                                    <div class="info-general-sec">
                                                                        <p v-html="seccion.descripcion"></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Sección solo texto (sin cambios) -->
                                                <div v-if="!seccion.imagen && seccion.titulo && seccion.descripcion" class="mb-4">
                                                    <div class="row m-0">
                                                        <div class="col-md-12 p-0">
                                                            <div class="sec-general-product" style="background-color: white !important;">
                                                                <div class="container-general">
                                                                    <div class="title-general-sec">
                                                                        <h2>{{ seccion.titulo }}</h2>
                                                                    </div>
                                                                    <div class="info-general-sec">
                                                                        <p v-html="seccion.descripcion"></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>

                    




                    <section class="bg-white" v-if="!esTarjetaRegalo">
                        <div class="container-fluid">
                            <div class=" g-sz-container">
                                <div class="p-5  g-pd">
                                    <div>
                                        <div class="row m-0">
                                            <div class="col-md-6 p-0">
                                                <div>
                                                    <img src="<?= $ref_rel ?>assets/images/maurten/productos/maurten-mexico-sec2.png" alt="" style="width: 100%">
                                                </div>
                                            </div>
                                            <div class="col-md-6 p-0">
                                                <div class="sec-general-product">
                                                    <div class="container-general">
                                                        <div>
                                                            <div class="title-general-sec">
                                                                <h2>La guía energética</h2>
                                                            </div>
                                                            <div class="info-general-sec">
                                                                <div>
                                                                    <p>Perfecciona tu estrategia de alimentación para adaptarla mejor a la situación de entrenamiento o competencia. Nuestros científicos del deporte han diseñado cuidadosamente las guías energéticas de Maurten para ofrecer el producto adecuado en el momento adecuado y, así, optimizar la ingesta de carbohidratos en una gama de deportes e intensidades.</p>
                                                                </div>
                                                                <a href="../guia-de-abastecimiento">Guía energética</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                </div>


            </div><!-- End .container -->
        </section>

        <!-- <div id="modal-reserva" class="modal-alternativas d-flex flex-column text-align-center"  v-if="modal_reservas"  v-cloak>
            <div class="modal-evento-registro-content" v-cloak>
                <div class="d-flex justify-content-end ">
                    <button type="button" class="modal-event-close" @click="cerrar_modal_reserva">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="mb-2 d-flex justify-content-center mt-2" style="height: 80px;">
                    <img src="../assets/images/maurten/logos/logo_maurten_dark.png" alt="">
                </div>
                <h3 class="mt-4">Por favor completa el siguiente formulario para reservar tu producto</h3>
                <form class="d-flex flex-column mb-5 " v-cloak>

                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" v-model="datos_reserva.nombre" name="nombre" placeholder="Nombre Completo" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" v-model="datos_reserva.email" name="email" placeholder="Email" required>
                </form>

                <div class="d-flex  justify-content-center" v-cloak>
                    <button @click="enviar_reservacion" type="submit" class="btn-product">Reservar</button>
                </div>
            </div>
        </div> -->

    </div><!-- End .page-content -->
</main><!-- End .main -->

<script>
    var global_id_producto = '<?= $_REQUEST["id"] ?? '' ?>';
    if (global_id_producto === undefined || global_id_producto === "") {
        window.location.replace("./inicio");
        alert("No se ha encontrado el producto.");
    }
</script>