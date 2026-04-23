<main>

<!-- breadcrumb-area-start -->
<div class="breadcrumb-area pt-60 pb-70" >
    <div class="container">
        <div class="js-slick-carousel u-slick">
            <div class="js-slide" style="padding-left: 75px;">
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
</style>
<!-- shop-full-area-start -->
<div class="sh0p-area pt-40 pb-40" id="vue-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-3 col-lg-3 shop1-sidebar" >
                <div class="category-sidebar cat-side mb-30" style="background:none; border-right: solid #EEE;">
                    <h3 class="cat-title text-primary-blue-ultra">Categorías</h3>
                    <div class="category-item categorias-scroll">
                    <ul>
                        <li v-for="categoria in categorias" :key="'cat-' + categoria.NOMBRE">
                            <a class="text-primary-blue-ultra text-hover-red-ultra" :class="{ 'select-category': categoria.NOMBRE === categoria_actual }" style="cursor: pointer;" @click="asignar_filtro(categoria.NOMBRE, 'CATEGORIA')">
                                {{ categoria.NOMBRE }}
                            </a>
                        </li>
                    </ul>
                    </div>
                    <br>
                    <h3 class="cat-title text-primary-blue-ultra">Laboratorios</h3>
                    <div class="category-item categorias-scroll">
                        <ul>
                            <li v-for="prov in proveedores" :key="'prov-' + prov.NOMBRE">
                                <a class="text-primary-blue-ultra text-hover-red-ultra" :class="{ 'select-category': prov.NOMBRE === proveedor }" style="cursor: pointer;" @click="asignar_filtro(prov.NOMBRE, 'PROVEEDOR')">
                                    {{ prov.NOMBRE }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- <div class="category-sidebar cat-side mb-30">
                    <h3 class="cat-title">Categoria</h3>
                    <div class="product-11-wrapper text-center">
                        <div class="product-02-img pos-rel">
                            <a href="<?php echo $ref_rel;?>producto">
                                <img src="<?php echo $ref_rel ?>assets/img/products/c-1.png" alt="">
                            </a>
                            <div class="b-02-tag b-03-tag">
                                <h3>-20% <br> <span>descuento</span> </h3>
                            </div>
                        </div>
                        <div class="product-text">
                            <h4><a href="<?php echo $ref_rel;?>producto">Lab N95 Facemask</a></h4>
                            <span>$250.99</span>
                            <div class="c-side-button mt-20">
                                <a class="c-btn" href="#">Comprar <i class="far fa-plus"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                -->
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
                                <div class="row justify-content-center" v-if="cargando" style="column-gap: 10px;">
                                    <div class="spinner"></div>
                                    <h4  class="text-primary">
                                        Cargando productos...
                                    </h4>
                                </div>

                                <template v-else>
                                    <h4 v-if="total_registros == 0">No se encontro ningún producto</h4>
                                    <template v-else>
                                        <h4 v-if="total_registros == 1"> 1 producto | página {{pagina}} de {{total_de_paginas}}</h4>
                                        <h4 v-else>{{total_registros}} productos | página {{pagina}} de {{total_de_paginas}}</h4>
                                    </template>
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
                    <div class="product-tab-content mb-6">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-lg-3 mt-3 up-card-producto" style="min-height: 300px!important; max-height: 300px!important; height: 300px!important;" v-for="(producto, index_imagen) in productos">
                                            <div class="product-03-wrapper  pos-rel text-center mb-30 w-100 h-100">
                                                <div class="remove-bg">
                                                    <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">
                                                        <img class="remove-bg" v-if="producto.IMAGEN && producto.EXISTE_IMAGEN" :src="ruta_a_imagen(producto.IMAGEN, index_imagen)" alt="producto" loading="lazy" style="max-height: 120px; height:120px;">
                                                        <img class="remove-bg" v-else src="<?php echo $ref_rel;?>assets/img/no-image/no-image-available.png" alt="producto" style="max-height: 120px; height:120px;">
                                                    </a>
                                                </div>
                                                <div class="product-text" style="max-height: 60px;">
                                                    <a class="btn text-white bg-primary-blue-ultra" v-if="GLOBAL_ID && GLOBAL_ID != ''" @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})" style="border-radius: 20px;">+ Agregar</a>
                                                    <a class="btn text-white bg-primary-blue-ultra" v-else @click="ir_login" style="border-radius: 20px;">Inicia sesión</a>
                                                    <h4><a class="text-primary-blue-ultra" :href="'<?php echo $ref_rel;?>producto/' + producto.ID" style="font-size: 1rem;">{{ producto.NOMBRE_PRODUCTO }}</a></h4>
                                                    <span class="text-primary-gray-black" style="font-size: 1rem;">{{ producto.DESCRIPCION && producto.DESCRIPCION.length > 17? (producto.DESCRIPCION.slice(0, 17) + '...') : producto.DESCRIPCION}}</span> <br>
                                                    <span  v-if="GLOBAL_ID && GLOBAL_ID != ''" class="text-primary-red-ultra" style="font-size: 1.3rem;">${{ producto.PRECIO_FINAL }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row"  v-if="sugerencias.length > 0 && busqueda != ''">
                                            <h2 class="mt-5 text-primary-blue-ultra">
                                                Productos Relacionados
                                            </h2>
                                            <div class="container-fluid">
                                                <div class="row">
                                                    <div class="col-lg-3 mt-3 up-card-producto"
                                                        style="min-height: 300px!important; max-height: 300px!important; height: 300px!important;"
                                                        v-for="(sugerencia, index_sugerencia) in sugerencias">
                                                        <div class="product-03-wrapper pos-rel text-center mb-30 w-100 h-100">
                                                            <div class="remove-bg">
                                                                <a :href="'<?php echo $ref_rel; ?>producto/' + sugerencia.ID">
                                                                    <img class="remove-bg" v-if="sugerencia.IMAGEN && sugerencia.EXISTE_IMAGEN" :src="ruta_a_imagen(sugerencia.IMAGEN, productos.length + index_sugerencia)" alt="producto" style="max-height: 120px; height:120px;">
                                                                    <img class="remove-bg" v-else src="<?php echo $ref_rel;?>assets/img/no-image/no-image-available.png" alt="producto" style="max-height: 120px; height:120px;">
                                                                </a>
                                                            </div>
                                                            <div class="product-text" style="max-height: 60px;">
                                                                <a class="btn text-white bg-primary-blue-ultra"
                                                                    v-if="GLOBAL_ID && GLOBAL_ID != ''"
                                                                    @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})"
                                                                    style="border-radius: 20px;">
                                                                    + Agregar
                                                                </a>
                                                                <a class="btn text-white bg-primary-blue-ultra" v-else
                                                                    @click="ir_login"
                                                                    style="border-radius: 20px;">
                                                                    Inicia sesión
                                                                </a>
                                                                <h4>
                                                                    <a class="text-primary-blue-ultra"
                                                                        :href="'<?php echo $ref_rel; ?>producto/' + sugerencia.ID"
                                                                        style="font-size: 1rem;">
                                                                        {{ sugerencia.NOMBRE_PRODUCTO }}
                                                                    </a>
                                                                </h4>
                                                                <span class="text-primary-gray-black"
                                                                    style="font-size: 1rem;">
                                                                    {{ sugerencia.DESCRIPCION &&
                                                                    sugerencia.DESCRIPCION.length > 17 ?
                                                                    (sugerencia.DESCRIPCION.slice(0, 17) + '...') :
                                                                    sugerencia.DESCRIPCION }}
                                                                </span>
                                                                <br>
                                                                <span v-if="GLOBAL_ID && GLOBAL_ID != ''"
                                                                    class="text-primary-red-ultra"
                                                                    style="font-size: 1.3rem;">
                                                                    ${{ sugerencia.PRECIO_FINAL }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--div class="tab-pane" id="profilesdfd" role="tabpanel" aria-labelledby="profile-tab">
                                <div class="row" v-for="producto in productos">
                                    <div class="col-xl-4 col-lg-4">
                                        <div class="product mb-30">
                                            <div class="product-img">
                                                <a href="porduct-details.html"><img :src="ruta_a_imagen(producto.IMAGEN)" alt="producto"></a>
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
                                                <a class="action-btn"><i class="far fa-heart"></i></a>
                                                <a class="c-btn">Agregar al carrito <i class="far fa-plus"></i></a>
                                                <a class="action-btn" href="#"><i class="fa-solid fa-magnifying-glass-plus"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div-->
                        </div>
                    </div>
                    <div class="row mt-8" style="margin-top: 40px!important;" v-if="total_registros != 0">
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

<style>
    /* Estado seleccionado */
    .category-item ul {
        padding-left: 0;
    }

    .category-item li {
        list-style: none;
    }

    .category-item a {
        display: block;
        width: 100%;
        padding: 6px 12px;
        border-radius: 6px;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .category-item a:hover {
        background-color: #e3f2fd;
        color: #b71c1c !important;   
        text-decoration: none;
    }

    .select-category {
        background-color: #0d47a1;
        color: #ffffff !important;
        font-weight: 600;
    }

    .select-category:hover {
        background-color: #b71c1c;
        color: #ffffff !important;
    }

    .spinner {
    width: 20px;
    height: 20px;
    border: 5px solid #f3f3f3;
    border-top: 5px solid #4e97fd; 
    border-radius: 50%; 
    animation: spin 1s linear infinite;
    }

    @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
    }

</style>

</main>