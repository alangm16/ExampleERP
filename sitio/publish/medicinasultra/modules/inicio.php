<?php
$usuario=$_SESSION['usuario'];
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>
<main>

        <!-- Llamada al vue ubicado en index-->
        <div id="app">

            <!-- Carrusel con ID seleccionado -->
            <vue-carrusel-banners id-carrusel="2" tipo="banner" slide-width="100%" slide-height="80vh" max-width="98%"></vue-carrusel-banners>
            
            <vue-carrusel-banners id-carrusel="1" tipo="banner" slide-width="100%" slide-height="30vh" max-width="98%"></vue-carrusel-banners>

            <!-- <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-12 col-lg-12">
                        <div class="banner-wrapper mb-30" style="max-height: 300px!important;">
                            <div class="banner-img pos-rel" style="max-height: 300px!important;">
                                <a href="tienda"><img src="<?php echo $ref_rel ?>assets/img/categorias/TopVentas_1520x310px.jpg" alt="" style="max-height: 300px!important; object-fit: cover;"></a>
                                <div class="banner-text">
                                    <span> </span>
                                    <h2 style="color: #fff;">Medicamentos</h2>
                                    <div class="b-button red-b-button">
                                        <a style="color: #fff;" href=".">Ver <i class="far fa-plus"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <!-- Doble carrusel en una fila -->
            <div class="carrusel-contenedor-doble">
                <vue-carrusel-banners id-carrusel="3" tipo="producto" slide-width="100%" slide-height="100%"></vue-carrusel-banners>
                <vue-carrusel-banners id-carrusel="9" tipo="producto" slide-width="100%" slide-height="100%"></vue-carrusel-banners>
            </div>
           
            <!-- banner-area-start -->
            <!-- <div class="banner-area banner-pb pt-30 pb-70 pl-55 pr-55" >
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12">
                            <div class="banner-wrapper mb-30" style="max-height: 300px!important;">
                                <div class="banner-img pos-rel" style="max-height: 300px!important;">
                                    <a href="tienda"><img src="<?php echo $ref_rel ?>assets/img/categorias/TopVentas_1520x310px.jpg" alt="" style="max-height: 300px!important; object-fit: cover;"></a>
                                    <div class="banner-text">
                                        <span> </span>
                                        <h2 style="color: #fff;">Medicamentos</h2>
                                        <div class="b-button red-b-button">
                                            <a style="color: #fff;" href=".">Ver <i class="far fa-plus"></i></a>
                                         </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4">
                            <div class="banner-wrapper mb-30">
                                <div class="banner-img pos-rel">
                                    <a href="tienda"><img src="<?php echo $ref_rel ?>assets/img/categorias/2.png" alt=""></a>
                                    <div class="banner-text">
                                        <h2 style="color: #fff;">Alta 
                                            especialidad</h2>
                                        <div class="b-button red-b-button">
                                            <a style="color: #fff;" href=",">Ver <i class="far fa-plus"></i></a>
                                         </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4">
                            <div class="banner-wrapper mb-30">
                                <div class="banner-img pos-rel">
                                    <a href="tienda"><img src="<?php echo $ref_rel ?>assets/img/categorias/3.png" alt=""></a>
                                    <div class="banner-text">
                                        <h2 style="color: #fff;">Vitaminas y suplementos</h2>
                                        <div class="b-button red-b-button">
                                            <a style="color: #fff;" href=".">Ver <i class="far fa-plus"></i></a>
                                         </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="banner-wrapper mb-30">
                                <div class="banner-img pos-rel">
                                    <a href="tienda"><img src="assets/img/categorias/Taviden-flu_730x262px.jpg" alt=""></a>
                                    <div class="banner-text">
                                        <h2 style="color: #fff;">Antibióticos</h2>
                                        <div class="b-button red-b-button">
                                            <a style="color: #fff;" href=".">Ver <i class="far fa-plus"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="banner-wrapper mb-30">
                                <div class="banner-img pos-rel">
                                    <a href="tienda"><img src="assets/img/categorias/Cobedina_730x262px.jpg" alt=""></a>
                                    <div class="banner-text">
                                        <h2 style="color: #fff;">Desinflamatorios</h2>
                                        <div class="b-button red-b-button">
                                            <a style="color: #fff;" href=".">Ver <i class="far fa-plus"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <!-- banner-area-end -->

            <!-- product-area-start -->
            <!-- <div class="product-area pb-50">
                <div class="container-fluid">
                    <div class="tab-border mb-60">
                        <div class="row">
                            <div class="col-xl-7 col-lg-6">
                                <div class="section-title mb-25">
                                    <h2>Productos </h2>
                                </div>
                            </div>
                            <div class="col-xl-5 col-lg-6">
                                <div class="product-tab mb-25" id="seccion">
                                    <ul class="nav justify-content-start justify-content-lg-end product-nav" id="myTab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#vue-productosmasvendidos" role="tab" aria-controls="home" aria-selected="true">
                                            <i class="fa-solid fa-shield"></i> Más vendidos
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#vue-productosnuevos" role="tab" aria-controls="profile" aria-selected="false">
                                            <i class="far fa-clock"></i>  Nuevos productos
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-tab-content">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="vue-productosmasvendidos" role="tabpanel" aria-labelledby="home-tab">
                                <div class="row">
                                    <div class="col-xl-3 cl-lg-3 col-md-6" v-for="(producto, index) in list_productos.slice(0,4)">
                                        <div class="product-wrapper text-center mb-45">
                                            <div class="product-img pos-rel">
                                                <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">
                                                    <img :src="ruta_a_imagen(producto.IMAGEN)" alt="">
                                                    <img class="secondary-img" :src="ruta_a_imagen(producto.IMAGEN)" alt="">
                                                </a>
                                                <div class="product-action" v-if=usuario_iniciado>
                                                    <a class="c-btn" @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})">Agregar al carrito <i class="far fa-plus"></i></a>
                                                </div>
                                            </div>
                                            <div class="product-text">
                                                <h5>Medicamento</h5>
                                                <h4><a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">{{producto.NOMBRE_PRODUCTO}}</a></h4>
                                                <div v-if=usuario_iniciado>
                                                    <h4><a>${{producto.PRECIO_REFERENCIA}}</a></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="vue-productosnuevos" role="tabpanel" aria-labelledby="profile-tab">
                                <div class="row">
                                    <div class="col-xl-3 cl-lg-3 col-md-6" v-for="(producto, index) in list_productos">
                                        <div class="product-wrapper text-center mb-45">
                                            <div class="product-img pos-rel">
                                                <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">
                                                    <img :src="ruta_a_imagen(producto.IMAGEN)" alt="">
                                                    <img class="secondary-img" :src="ruta_a_imagen(producto.IMAGEN)" alt="">
                                                </a>
                                                <div class="product-action" v-if=usuario_iniciado>
                                                    <a class="c-btn" @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})">Agregar al carrito <i class="far fa-plus"></i></a>
                                                </div>
                                            </div>
                                            <div class="product-text">
                                                <h5>Medicamento</h5>
                                                <h4><a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">{{producto.NOMBRE_PRODUCTO}}</a></h4>
                                                <div v-if=usuario_iniciado>
                                                    <h4><a>${{producto.PRECIO_REFERENCIA}}</a></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <!-- product-area-end -->


            <!-- product-area-start -->
            <div class="product-area pb-70">
                <div class="container">
                    <div class="row mb-30">
                        <div class="col-xl-7 col-lg-7 col-md-7">
                            <div class="section-title mb-30">
                                <h2>Algunos de nuestros productos</h2>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-5 col-md-5">
                            <div class="b-button shop-btn s-btn text-md-right mb-30">
                                <a href="tienda">Ver todos los productos <i class="fal fa-long-arrow-right"></i></a>
                                </div>
                        </div>
                    </div>
                    <!-- carousel-productos-nuevos-start -->
                    <vue-carrusel-productos-nuevos
                        id-carrusel="productosnuevos"
                        :cantidad="10"
                        slide-width="auto"
                        :no-image-url="'<?php echo $ref_rel;?>assets/img/no-image/no-image-available.png'"
                        usuario="<?php echo (!empty($usuario)) ? $usuario : ''; ?>">

                    </vue-carrusel-productos-nuevos>
                    <!-- carousel-productos-nuevos-end -->
                    
                    <!--<div class="row" id="vue-productos">
                        <div class="col-xl-3 col-lg-4 col-md-6 up-card-producto" v-for="(producto, index) in list_productos">
                            <div class="product-02-wrapper pos-rel text-center mb-30">
                                <div class="product-02-img pos-rel">
                                    <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">
                                        <img v-if="producto.EXISTE_IMAGEN" :src="ruta_a_imagen(producto.IMAGEN, index)" alt="">
                                        <img v-else src="<?php echo $ref_rel;?>assets/img/no-image/no-image-available.png" alt="">
                                    </a>
                                    <--div class="product-action" v-if=usuario_iniciado>
                                        <a class="action-btn" @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})"><i class="fa-solid fa-cart-plus"></i></a>
                                    </div--
                                </div>
                                <div class="product-text">
                                    <h5>Medicamento</h5>
                                    <a class="btn text-white bg-primary-blue-ultra" v-if="usuario_iniciado" @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})" style="border-radius: 20px;">+ Agregar</a>
                                    <a class="btn text-white bg-primary-blue-ultra" v-else @click="ir_login" style="border-radius: 20px;">Inicia sesión</a>

                                    <h4><a href="product-details.html" class="text-hover-red-ultra text-primary-blue-ultra">{{producto.NOMBRE_PRODUCTO}}</a></h4>
                                    <div v-if=usuario_iniciado>
                                        <h4 class="text-primary-red-ultra"><a>${{producto.PRECIO_REFERENCIA}}</a></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
            <!-- product-area-end -->

            <!-- brand-area-start -->
            <div class="container" style="border-top: 2px solid #f4f4f4; padding-top: 50px">
                <div class="col-xl-6 col-lg-6 offset-lg-3 offset-xl-3">
                    <div class="section-title text-center mb-65">
                        <h2>Laboratorios</h2>
                    </div>
                </div>
            </div>
            <div class="brand-area pb-40">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                            <div class="single-brand mb-60">
                                <img src="<?php echo $ref_rel ?>assets/img/brand/1.png" alt="">
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                            <div class="single-brand mb-60">
                                <img src="<?php echo $ref_rel ?>assets/img/brand/2.png" alt="">
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                            <div class="single-brand mb-60">
                                <img src="<?php echo $ref_rel ?>assets/img/brand/3.png" alt="">
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                            <div class="single-brand mb-60">
                                <img src="<?php echo $ref_rel ?>assets/img/brand/44.png" alt="">
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                            <div class="single-brand mb-60">
                                <img src="<?php echo $ref_rel ?>assets/img/brand/5.png" alt="">
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-3 col-6">
                            <div class="single-brand mb-60">
                                <img src="<?php echo $ref_rel ?>assets/img/brand/6.png" alt="">
                            </div>
                        </div>                    
                    </div>
                </div>
            </div>
            <!-- brand-area-end -->

            <!-- features-area-start -->
            <div class="features-area pt-60 pb-30 grey-2-bg">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-5 col-lg-5 col-md-6 mr-5">
                            <div class="features-wrapper mb-30 row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <img src="assets/img/inicio/3.png">
                                </div>
                                <div class="col-xl-8 col-lg-8 col-md-6">
                                    <div class="features-text">
                                        <h3>Envío Nacional</h3>
                                        <p class="text-primary-gray-black" style="">Entrega rápida y segura de productos a todo de México.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--div class="col-xl-4 col-lg-4 col-md-6">
                            <div class="features-wrapper mb-30 row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <img src="assets/img/inicio/2.png">
                                </div>
                                <div class="col-xl-8 col-lg-8 col-md-6">
                                    <div class="features-text">
                                        <h3>Devoluciones</h3>
                                        <!--p>Mira nuestro proceso de devoluciones <a href="https://www.youtube.com/watch?v=bdYOPi9hOI4&t=106s" class="text-primary-blue-ultra">aquí.</a></p-->
                                        <!--p>Envía un correo a: <a href="mailto:devoluciones@medicinasultra.com?subject=Proceso%de%devoluciones." class="text-primary-blue-ultra" style="word-wrap: break-word;">devoluciones@medicinasultra.com</a> para darte atención personalizada</p>
                                    </div>
                                </div>
                            </div>
                        </div-->
                        <div class="col-xl-5 col-lg-5 col-md-6">
                            <div class="features-wrapper mb-30 row">
                                <div class="col-xl-4 col-lg-4 col-md-6">
                                    <img src="assets/img/inicio/1.png">
                                </div>
                                <div class="col-xl-8 col-lg-8 col-md-6">
                                    <div class="features-text">
                                        <h3>100% Seguro</h3>
                                        <p class="text-primary-gray-black" style="">Comprometidos con una entrega sin contratiempos.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- features-area-end -->
        </div>
</main>