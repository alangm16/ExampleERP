<main>
<!-- breadcrumb-area-start -->
<div class="breadcrumb" style="">
    <div class="container">
        <div class="js-slick-carousel u-slick slick-initialized slick-slider">
            <div class="slick-list draggable"><div class="slick-track" style="opacity: 1; width: 1400px; transform: translate3d(0px, 0px, 0px);"><div class="js-slide slick-slide slick-current slick-active" data-slick-index="0" aria-hidden="false" style="width: 1400px; height: auto;" tabindex="0">
                <div class="col-xl-12">
                    <div class="breadcrumb-wrapper py-0 animated fadeInUp" data-scs-animation-in="fadeInUp" data-scs-animation-delay="200" style="animation-delay: 200ms; opacity: 1;">
                        <div class="breadcrumb-text">
                            <h2>Libros</h2>
                        </div>
                        <ul class="breadcrumb-menu mb-2 animated fadeInUp" data-scs-animation-in="fadeInUp" data-scs-animation-delay="500" style="animation-delay: 500ms; opacity: 1;">
                            <li><a href="index.html" tabindex="0">Inicio</a></li>
                            <li><span>Libros</span></li>
                        </ul>
                    </div>
                </div>
            </div></div></div>
        </div>
    </div>
</div>
<style>
    .select-category {
        color: #e4573d !important;
    }
</style>
<!-- shop-full-area-start -->
<div class="sh0p-area pt-50 pb-50" id="vue-content">
    <div class="container-fluid">
        <div class="row">
            <!--div class="col-xl-2 col-lg-3 shop1-sidebar">
                <div class="category-sidebar cat-side mb-30">
                    <h3 class="cat-title">Categorías</h3>
                    <div class="category-item">
                        <ul>
                            <li v-for="categoria in categorias">
                                <a :class="{'select-category': categoria.CLAVE_INTERNA_CATEGORIA === categoria_actual}" style="cursor: pointer;" @click="asignar_categoria(categoria.CLAVE_INTERNA_CATEGORIA)">{{categoria.NOMBRE_CORTO_CATEGORIA}}</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div-->
            <div class="col-12">
                <div class="pro-ful-tab">
                    <!--div class="row">
                        <div class="col-3">
                            <input value="<?php echo $search; ?>"
                                    class="form-control bg-white-100 min-width-380 py-2d75 height-4 border-white-100"
                                    name="buscar" type="text" placeholder="Buscar libros ..." 
                                    aria-label="Search" @input="buscar_productos"
                            >
                        </div>
                    </div-->
                    <div class="row g-3 align-items-center mx-5">
                        
                        <!-- Filtro de búsqueda -->
                        <div class="col-md-3">
                            <label for="busqueda" class="form-label text-muted" @keydown.enter="buscar_productos">Buscar</label>
                            <input type="text" id="busqueda" class="form-control" v-model="busqueda" @keydown.enter="buscar_productos" placeholder="Buscar libro...">
                        </div>

                        <!-- Filtro de categorías -->
                        <div class="col-md-3">
                            <label for="categoria" class="form-label text-muted">Categoría</label>
                            <select id="categoria" class="form-select" v-model="categoria_actual" @change="buscar_productos">
                                <option value="">Todas las categorías</option>
                                <option v-for="categoria in categorias" :value="categoria.ID">{{categoria.NOMBRE_CORTO_CATEGORIA}}</option>
                            </select>
                        </div>

                        <!-- Filtro de editoriales -->
                        <div class="col-md-3">
                            <label for="editorial" class="form-label text-muted">Editorial</label>
                            <select id="editorial" class="form-select" v-model="proveedor_actual" @change="buscar_productos">
                                <option value="">Todas las editoriales</option>
                                <option v-for="proveedor in proveedores" :value="proveedor.ID_PROVEEDOR">{{proveedor.ID_PROVEEDOR}}</option>
                            </select>
                        </div>
                        <!-- Buscar -->
                        <div class="col-md-1">
                            <a class="btn btn-primary mt-4" @click="buscar_productos"> Buscar </a>
                        </div>
                        <div class="col-md-1">
                            <label for="ordenamiento" class="form-label text-muted">Ordenamiento</label>
                            <select style="width: 190px;" v-model="tipo_orden" @change="cambiar_cantidad_registros()" class="form-select">
                                <option value="">Predeterminado </option>
                                <option value="nuevos">Nuevos productos </option>
                                <option value="a-z">Orden A - Z </option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-20">
                        <div class="col-xl-3 col-lg-3 col-md-3">
                            <div class="product-02-tab mb-20">
                                <!--ul class="nav justify-content-start product-nav" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">
                                            <i class="fas fa-th-large"></i>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">
                                            <i class="fas fa-bars"></i>
                                        </a>
                                    </li>
                                </ul-->
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="pro-tab1-content pt-8 mb-8 text-center">
                                <h4 v-if="total_registros == 0">No se encontró ningún producto.</h4>
                                <template v-else>
                                    <h4 v-if="total_registros == 1"> 1 producto | página {{pagina}} de {{total_de_paginas}}</h4>
                                    <h4 v-else>{{total_registros}} productos | página {{pagina}} de {{total_de_paginas}}</h4>
                                </template>
                            </div>
                        </div>
                        
                    </div>
                    <div class="product-tab-content">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-lg-3 d-flex align-items-stretch" v-for="producto in productos">
                                            <div class="product-03-wrapper pos-rel text-center mb-30 w-100">
                                                <div class="product-02-img pos-rel">
                                                    <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">
                                                        <img v-if="producto.IMAGEN" :src="ruta_a_imagen(producto.IMAGEN)" alt="producto" >
                                                        <img v-else src="./assets/images/no-image.png" alt="producto" >
                                                    </a>
                                                </div>
                                                <div style="padding-top: 20px;">
                                                    <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
                                                        <a class="btn btn-primary w-100"  @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})" style="border-radius: 50px; max-width: 100px; padding: 8px 0; background-color: #000000; color: #ffffff; border: none"> + Agregar </a>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="product-text">
                                                    <h4 style="min-height: 46px;"><a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">{{ producto.NOMBRE_PRODUCTO }}</a></h4>
                                                    <span style="font-size: 20px;color: #ff6060;">${{ producto.PRECIO_FINAL }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-if="total_registros != 0">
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