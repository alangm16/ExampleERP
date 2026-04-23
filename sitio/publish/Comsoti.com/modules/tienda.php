<?php
$usuario=$_SESSION['usuario'];
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>

<main>

<!-- breadcrumb-area-start -->
<div class="breadcrumb-area pt-60 pb-70" style="background-image:url(assets/img/bg/product2.png)">
    <div class="container">
        <div class="js-slick-carousel u-slick">
            <div class="js-slide">
                <div class="col-xl-12">
                    <div class="breadcrumb-wrapper pt-5" data-scs-animation-in="fadeInUp" data-scs-animation-delay="200" style="height: 180px; width:450px;">
                        <div class="breadcrumb-text">
                            <h2 style="font-size: 3rem;">Productos</h2>
                        </div>
                        <ul class="breadcrumb-menu mb-2" data-scs-animation-in="fadeInUp" data-scs-animation-delay="500">
                            <li><a href="index.html">Inicio</a></li>
                            <li><span>Tienda</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb-area-end -->

<style>
    .select-category {
        color: #4e97fd !important;
    }
</style>


<!-- shop-full-area-start -->
<!-- TIENDA CON FILTRO -->
<div class="sh0p-area pt-40 pb-40" id="vue-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-3 col-lg-3 shop1-sidebar" >
                <div class="category-sidebar cat-side mb-30" style="background:none; border-right: solid #EEE;">
                    <h3 class="cat-title text-primary-blue-ultra">Categorías</h3>
                    <div class="category-item">
                        <ul>
                            <li v-for="categoria in categorias">
                                <a class="text-primary-blue-ultra text-hover-red-ultra" :class="{'select-category': categoria.CLAVE_INTERNA_CATEGORIA === categoria_actual}" style="cursor: pointer;" @click="asignar_categoria(categoria.CLAVE_INTERNA_CATEGORIA)">{{categoria.NOMBRE_CORTO_CATEGORIA}}</a>
                            </li>
                        </ul>
                    </div>
                </div>         
            </div>
            <div class="col-xl-9 col-lg-9">
                <div class="pro-ful-tab">
                    <div class="row mb-20">
                        <div class="col-xl-3 col-lg-3 col-md-3">
                            <div class="product-02-tab mb-20">
                                <ul class="nav justify-content-start product-nav" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active text-primary-blue-ultra brd-primary-blue-ultra" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">
                                            <i class="fas fa-th-large text-primary-blue-ultra"></i>
                                        </a>
                                    </li>
                                    <!--li class="nav-item">
                                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">
                                            <i class="fas fa-bars"></i>
                                        </a>
                                    </li-->
                                </ul>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-5 col-md-5">
                            <div class="pro-tab1-content pt-15 mb-20 text-center">
                                <h4 v-if="total_registros == 0">No se encontro ningún producto</h4>
                                <template v-else>
                                    <h4 v-if="total_registros == 1"> 1 producto | página {{pagina}} de {{total_de_paginas}}</h4>
                                    <h4 v-else>{{total_registros}} productos | página {{pagina}} de {{total_de_paginas}}</h4>
                                </template>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4">
                            <div class="pro-filter mb-20 f-right">
                                <form action="#">
                                    <select style="width: 190px;" v-model="tipo_orden" @change="cambiar_cantidad_registros()" name="pro-filter" id="pro-filter">
                                        <option value="">Predeterminado </option>
                                        <!-- <option value="mas_vendidos">Más vendidos </option> -->
                                        <option value="nuevos">Nuevos productos </option>
                                        <option value="a-z">Orden A a Z </option>
                                    </select>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="product-tab-content mb-5">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-lg-3 mt-3" style="min-height: 300px!important; max-height: 300px!important; height: 300px!important;" v-for="producto in productos">
                                            <div class="product-03-wrapper  pos-rel text-center mb-30 w-100 h-100">
                                                <span v-if="producto.RESTRINGIDO == 'SI'" class="badge bg-restringido position-absolute top-0 start-0 m-2">
                                                    🔒 Restringido
                                                </span>
                                                <div class="remove-bg">
                                                    <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">
                                                        <img :src="producto.IMAGEN ? ruta_a_imagen(producto.IMAGEN) : '<?php echo $ref_rel;?>assets/img/icon/no-image.png'" alt="Imagen del producto" style="max-height: 120px; height:120px;">
                                                    </a>
                                                </div>
                                                <div class="product-text" style="max-height: 60px;">
                                                    <a class="btn text-white bg-primary-blue-ultra" @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})" style="border-radius: 20px;">+ Agregar</a>                                                    
                                                    <h4><a class="text-primary-blue-ultra" :href="'<?php echo $ref_rel;?>producto/' + producto.ID" style="font-size: 20px;">{{ producto.NOMBRE_PRODUCTO }}</a></h4>
                                                    <span style="font-size: 1rem; color: #999">{{ producto.DESCRIPCION && producto.DESCRIPCION.length > 30? (producto.DESCRIPCION.slice(0, 30) + '...') : producto.DESCRIPCION}}</span> <br>
                                                    <span class="text-primary-red-ultra" style="font-size: 1.3rem;">${{ producto.PRECIO_FINAL }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="profilesdfd" role="tabpanel" aria-labelledby="profile-tab">
                                <div class="row" v-for="producto in productos">
                                    <div class="col-xl-4 col-lg-4">
                                        <div class="product mb-30">
                                            <div class="product-img">
                                                <a href="#"><img :src="ruta_a_imagen(producto.IMAGEN)" alt="producto"></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-8 col-lg-8">
                                        <div class="product-list-content mb-30">
                                            <div class="product-text pro-tab-info">
                                                <h4><a>{{ producto.NOMBRE_PRODUCTO }}</a></h4>
                                                <span>${{ producto.PRECIO_REFERENCIA }}</span>
                                            </div>
                                            <p>{{ producto.DESCRIPCION }}</p>
                                            <div class="product-action product-02-action">
                                                <a class="action-btn"></i></a>
                                                <a class="c-btn">Agregar al carrito <i class="far fa-plus"></i></a>
                                                <a class="action-btn" href="#"><i class="fa-solid fa-magnifying-glass-plus"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5" v-if="total_registros != 0">
                        <div class="col-12 d-flex align-items-end justify-content-center flex-wrap" style="column-gap: 20px">
                            <div class="basic-pagination mt-20 basic-pagination-2 text-center">
                                <ul>
                                    <li :class="(pagina==1)?'disabled':''" @click="mover_pagina(1)" style="cursor: pointer;"><a>
                                        <i class="fa fa-angle-double-left"></i>
                                    </a></li>
                                    <li :class="(pagina==1)?'disabled':''"><a @click="mover_pagina(pagina - 1)" style="cursor: pointer;">
                                        <i class="fa fa-angle-left"></i>
                                    </a></li>

                                    <li class="active">
                                        <a>{{ pagina }}</a>
                                    </li>

                                    <li :class="(pagina==total_de_paginas)?'disabled':''"><a @click="mover_pagina(pagina + 1)" style="cursor: pointer;">
                                        <i class="fa fa-angle-right"></i>
                                    </a></li>

                                    <li :class="(pagina==total_de_paginas)?'disabled':''"><a @click="mover_pagina(total_de_paginas)">
                                        <i class="fa fa-angle-double-right"></i>
                                    </a></li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-center justify-content-xl-start">
                                <div class="pro-filter">
                                    <select style="width: 175px;" v-model="cantidad_registros_elegida" @change="cambiar_cantidad_registros()" name="pro-filter" id="pro-filter">
                                        <option v-for="(item, index) in  cantidades_registros" :value="item">{{ item }} productos</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- shop-full-area-area -->


</main>