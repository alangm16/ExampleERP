<?php
$usuario = $_SESSION["usuario"];
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>

<main>
    <section id="vue-navbar" v-cloak>
        <div class="slider-active single-slider">
            <div class="background-container">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                           <div data-animation="fadeInUp" data-delay=".3s" class="bg-light rounded-pill shadow py-2 px-5 d-inline-block align-items-center">
                                <h5 class="mb-0">
                                    Bienvenido {{nombre_usuario}}
                                </h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="app" v-cloak>
        <!-- shop-full-area-start -->
        <div class="shop-area pt-2 pb-4" id="shop-area-start">
            <!--begin::Aside-->
            <div id="sidebar-menu">
                <button v-if="!menu_visible" @click="toggle_menu" class="menu-button">
                    <i class="fas fa-bars pt-5"></i> MENÚ
                </button>
                <div v-if="menu_visible" class="menu-container">
                    <button @click="toggle_menu" class="close-button">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <a :class="['nav-link', seccion_activa === 'Productos frecuentes' ? 'active' : '']" id="v-pills-home-tab" data-toggle="pill" href="#vue-productos" role="tab" aria-controls="v-pills-home" @click="seccion('Productos frecuentes')" :aria-selected="seccion_activa === 'Productos frecuentes'" style="width: 200px;">Productos frecuentes</a>
                        <a :class="['nav-link', seccion_activa === 'Cotizaciones' ? 'active' : '']" id="v-pills-profile-tab" data-toggle="pill" href="#vue-cotizaciones" role="tab" aria-controls="v-pills-profile" @click="seccion('Cotizaciones')" :aria-selected="seccion_activa === 'Cotizaciones'" style="width: 200px;">Cotizaciones</a>
                        <a :class="['nav-link', seccion_activa === 'Consignaciones activas' ? 'active' : '']" id="v-pills-ventas-tab" data-toggle="pill" href="#vue-ventas" role="tab" aria-controls="v-pills-ventas" @click="seccion('Consignaciones activas')" :aria-selected="seccion_activa === 'Consignaciones activas'" style="width: 200px;">Consignaciones activas</a>
                        <a :class="['nav-link', seccion_activa === 'Órdenes de venta' ? 'active' : '']" id="v-pills-ordenes-tab" data-toggle="pill" href="#vue-ordenes-ventas" role="tab" aria-controls="v-pills-ordenes" @click="seccion('Órdenes de venta')" :aria-selected="seccion_activa === 'Órdenes de venta'" style="width: 200px;">Órdenes de venta</a>
                        <a :class="['nav-link', seccion_activa === 'Cuentas por cobrar' ? 'active' : '']" v-show="mostrarCuentas" id="v-pills-cuentas-tab" data-toggle="pill" href="#vue-cuentas-cobrar" role="tab" aria-controls="v-pills-cuentas" @click="seccion('Cuentas por cobrar')" :aria-selected="seccion_activa === 'Cuentas por cobrar'" style="width: 200px;">Cuentas</a>
                        <a class="nav-link" href="<?php echo $ref_rel; ?>mi_perfil" aria-selected="false">Mi perfil</a>
                    </div>
                </div>
            </div> 
            <!--end::Aside Menu-->
            <div class="col-xl-10 col-lg-8 pt-0" id="todo">
                <div id="vue-content">
                    <nav class="breadcrumb-container" aria-label="Breadcrumb">
                        <ol class="breadcrumb-menu">
                            <li class="breadcrumb-item">
                                <a href="<?php echo $ref_rel; ?>perfil_cliente" class="breadcrumb-link">
                                    <i class="fas fa-user-circle breadcrumb-icon"></i> Mi cuenta
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                <span>{{seccion_actual}}</span>
                            </li>
                        </ol>
                    </nav>
                </div>
                <div class="tab-content" id="v-pills-tabContent">
                    <div :class="['tab-pane fade', seccion_activa === 'Productos frecuentes' ? 'show active' : '']" id="vue-productos" role="tabpanel" aria-labelledby="v-pills-home-tab">
                        <div class="pro-ful-tab">
                            <div class="row mb-20">
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                    <div class="product-02-tab mt-1 mb-0">
                                        <ul class="nav justify-content-start product-nav" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home"
                                                    role="tab" aria-controls="home" aria-selected="true">
                                                    <i class="fas fa-th-large"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="pro-tab1-content pt-15 mb-20 text-center">
                                        <h4>
                                            Mostrando {{cantidad_registros}} resultados de {{cantidad_total_registros}} productos
                                        </h4>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                    <div class="pro-filter mb-20 f-right">
                                        <form action="#">
                                            <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" name="pro-filter" id="pro-filter" style="width: 190px;">
                                                <option v-for="(item, index) in cantidades_registros" :value="item">
                                                    {{ item }} registros
                                                </option>
                                            </select>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="product-tab-content">
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                        <div class="row" v-if="list_productos.length > 0">
                                            <div class="col-xl-4 col-lg-4 col-md-6" v-for="(producto, index) in list_productos">
                                                <div class="product-03-wrapper pos-rel text-center mb-30">
                                                    <div class="badge-tag" style="position: absolute; top: 10px; left: 10px; background-color: #ff6060; border-radius: 10px; padding: 5px 15px; display: flex; justify-content: center; align-items: center; width: auto; height: auto;">
                                                        <span class="product-tag pro-tag hot-1" style="color: white; font-weight: bold; text-transform: uppercase; font-size: 14px; text-align: center; display: inline-block; width: 100%;">
                                                            Nuevo
                                                        </span>
                                                    </div>

                                                    <div class="product-02-img pos-rel">
                                                        <a :href="'<?php echo $ref_rel; ?>producto/' + producto.ID">
                                                            <img :src="ruta_a_imagen(producto.IMAGEN)" alt="Imagen del producto" v-if="producto.IMAGEN">
                                                            <img src="./assets/images/no-image.png" style="width: 40%;" alt="" v-else>
                                                        </a>
                                                        <div class="product-action">
                                                            <a class="action-btn" href="#">
                                                                <i class="far fa-heart"></i>
                                                            </a>
                                                            <a class="action-btn" href="#" @click="agregar_carrito({ID_PRODUCTO: producto.ID, CANTIDAD: 1})">
                                                                <i class="fa fa-cart-plus"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="product-text">
                                                        <h5>{{producto.SKU}}</h5>
                                                        <h4>
                                                            <a :href="'<?php echo $ref_rel; ?>producto/' + producto.ID">{{producto.NOMBRE_PRODUCTO}}</a>
                                                        </h4>
                                                        <span style="font-size: 20px;color: #ff6060;">
                                                            ${{producto.PRECIO_REFERENCIA}}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" v-else>
                                            <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column">
                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                <h5 class="text-dark-50">
                                                    <i class="fa fa-info-circle"></i>
                                                    Asegúrese de limpiar los filtros de búsqueda.
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div v-if="list_productos.length > 0" class="col-xl-12">
                                    <div class="basic-pagination mt-20 text-center">
                                        <ul>
                                            <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                                <a @click="mover_pagina(1)">
                                                    <i class="fa fa-angle-double-left"></i>
                                                </a>
                                            </li>
                                            <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                                <a @click="mover_pagina(pagina_actual-1)">
                                                    <i class="fa fa-angle-left"></i>
                                                </a>
                                            </li>
                                            <li class="active">
                                                <a>{{pagina_actual}} de {{total_de_paginas}}</a>
                                            </li>
                                            <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                                <a @click="mover_pagina(pagina_actual+1)" style="cursor: pointer;">
                                                    <i class="fa fa-angle-right"></i>
                                                </a>
                                            </li>
                                            <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                                <a @click="mover_pagina(total_de_paginas)">
                                                    <i class="fa fa-angle-double-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div :class="['tab-pane fade', seccion_activa === 'Cotizaciones' ? 'show active' : '']" id="vue-cotizaciones" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <div v-if="cotizaciones.length > 0" class="pro-ful-tab">
                            <div class="row mb-20">
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="pro-tab1-content pt-15 mb-20 text-center">
                                        <h4>Mostrando {{cantidad_registros}} de {{cantidad_total_registros}} cotizaciones</h4>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3 pr-5">
                                    <div class="pro-filter mb-20 f-right">
                                        <form action="#">
                                            <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" name="pro-filter" id="pro-filter" style="width: 190px;">
                                                <option v-for="(item, index) in cantidades_registros" :value="item">
                                                    {{ item }} registros
                                                </option>
                                            </select>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-content table-responsive d-flex justify-content-center align-items-center w-100">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div v-if="cotizaciones.length > 0">
                                    <table class="table table-bordered w-100">
                                        <thead>
                                            <tr>
                                                <th class="product-remove text-center" style="width: 10%;">ID</th>
                                                <th class="product-thumbnail text-center" style="width: 30%;">Nombre</th>
                                                <th class="cart-product-name text-center" style="width: 20%;">Status</th>
                                                <th class="product-subtotal text-center" style="width: 20%;">Total</th>
                                                <th class="product-subtotal text-center" style="width: 20%;">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(cotizacion, index) in cotizaciones" :key="index">
                                                <td class="product-thumbnail text-center">{{cotizacion.ID}}</td>
                                                <td class="product-name text-center">{{cotizacion.FOLIO_COTIZACION}}</td>
                                                <td class="product-price text-center">{{cotizacion.STATUS}}</td>
                                                <td class="product-subtotal text-center">
                                                    <span class="amount">${{cotizacion.SUBTOTAL}}</span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <a class="dropdown-item" @click="show_modal_cotizacion(cotizacion.ID)">Revisar</a>
                                                            <a class="dropdown-item" v-if="cotizacion.STATUS == 'COTIZADA'" @click="cambiar_status(cotizacion.ID)">Confirmar</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" v-if="cotizacion.STATUS == 'CREADA'" @click="eliminar_cotizacion(cotizacion.ID)">Eliminar</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row" v-else>
                                    <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column" style="min-height: 300px;">
                                        <h3 class="text-dark-50 my-3 text-center">No se han encontrado resultados.</h3>
                                        <h5 class="text-dark-50 text-center">
                                            <i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda.
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div v-if="cotizaciones.length > 0" class="col-xl-12">
                                <div class="basic-pagination mt-20 text-center">
                                    <ul>
                                        <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                            <a @click="mover_pagina(1)">
                                                <i class="fa fa-angle-double-left"></i>
                                            </a>
                                        </li>
                                        <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                            <a @click="mover_pagina(pagina_actual-1)">
                                                <i class="fa fa-angle-left"></i>
                                            </a>
                                        </li>
                                        <li class="active">
                                            <a>{{pagina_actual}} de {{total_de_paginas}}</a>
                                        </li>
                                        <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                            <a @click="mover_pagina(pagina_actual+1)" style="cursor: pointer;">
                                                <i class="fa fa-angle-right"></i>
                                            </a>
                                        </li>
                                        <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                            <a @click="mover_pagina(total_de_paginas)">
                                                <i class="fa fa-angle-double-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div :class="['tab-pane fade', seccion_activa === 'Consignaciones activas' ? 'show active' : '']" id="vue-ventas" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                       <div class="pro-ful-tab">
                            <div class="row mb-20">
                                <div class="col-xl-2 col-lg-2 col-md-2 ml-2">
                                    <span class="text-muted">Producto o remisión</span>
                                    <input type="text" class="form-control" v-model="busqueda" @keyup.enter="buscar" placeholder="Remisión, SKU, producto" />
                                </div>
                                <div class="col-xl-2 col-lg-2 col-md-2">
                                    <span class="text-muted">Desde</span>
                                    <input type="date" class="form-control" v-model="fecha_filtro_min" @keyup.enter="buscar" />
                                </div>
                                <div class="col-xl-2 col-lg-2 col-md-2">
                                    <span class="text-muted">Hasta</span>
                                    <input type="date" class="form-control" v-model="fecha_filtro_max" @keyup.enter="buscar" />
                                </div>
                                <div class="col-xl-1 col-lg-1 col-md-1 mt-4">
                                    <a class="btn btn-primary"  @click="buscar()"> Buscar</a>
                                </div>
                                <div class="col-2"></div>
                                <div class="col-xl-2 col-lg-2 col-md-2">
                                    <div class="">
                                        <div class="d-flex align-items-center">
                                            <a @click="descargar_excel()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2 mt-4" data-toggle="tooltip" data-placement="top"> <i class="fas fa-download icon-sm"></i>Excel</a>
                                            
                                            <form action="#" class="mt-4">
                                                <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" class="form-control" style="width: 130px; appearance:auto;">
                                                    <option v-for="(item, index) in cantidades_registros" :value="item">
                                                        {{ item }} registros
                                                    </option>
                                                </select>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="pro-tab1-content pt-15 mb-20 text-center">
                                    <h4>
                                        Mostrando {{cantidad_registros}} de {{cantidad_total_registros}} resultados
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="table-content table-responsive w-100">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div v-if="ordenes_venta.length > 0">
                                    <table class="table table-bordered w-100">
                                        <thead>
                                            <th class="cart-sku text-center" style="width: 30%;">Producto</th>
                                                <th class="cart-product-name text-center" style="width: 30%;">Remisión</th>
                                                <th class="product-price text-center" style="width: 20%;">Resumen</th>
                                                <th class="product-subtotal text-center" style="width: 20%;">Por cobrar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(venta, index) in ordenes_venta" :key="index">
                                                <td class="cart-sku text-center" style="vertical-align: middle;">
                                                    <div class="text-dark-75 font-size-lg mb-0">
                                                        <span class="font-weight-bold ">{{venta.NOMBRE_PRODUCTO}}</span><br>
                                                        <span class="text-muted">{{venta.SKU}}</span>
                                                    </div>
                                                </td>
                                                <td class="product-name text-center" style="vertical-align: middle;">
                                                    <span class="font-weight-bold text-hover-primary" style="color:#66a8ff;"> {{venta.CODIGO_ORDEN_VENTA}} </span> <br>
                                                    <span class="text-muted"> Creado: {{venta.FECHA_CREADA}} </span>
                                                </td>
                                                <td class="product-price text-center" style="vertical-align: middle;">
                                                    <div class="font-weight-bold font-size-lg mb-0">
                                                        Enviados: {{venta.CANTIDAD_ENVIADA_ABSOLUTA}} <br>
                                                        Devueltos: {{venta.CANTIDAD_DEVUELTA_ABSOLUTA}} <br>
                                                        Cobrados: {{venta.COBRADOS}} <br>
                                                    </div>
                                                </td>
                                                <td class="product-subtotal text-center" style="vertical-align: middle;">
                                                    <div class="font-weight-bold font-size-lg mb-0"> {{venta.COBRABLES}} </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <!-- Tabla oculta para generar el excel -->
                                    <div style="display: none!important;">
                                        <table class="table" id="tabla-consignaciones-activas" :data-cols-width="anchoColumnas" >
                                            <thead class="thead">
                                                <tr>
                                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">Producto</th>
                                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">SKU</th>
                                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">Remisión</th>
                                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">Fecha creación</th>
                                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">Enviados</th>
                                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">Devueltos</th>
                                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">Cobrados</th>
                                                    <th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">Por cobrar</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(venta, index) in ordenes_venta_excel" :key="index">
                                                    <td data-a-h="center">{{venta.NOMBRE_PRODUCTO}}</td>
                                                    <td data-a-h="center">{{venta.SKU}}</td>
                                                    <td data-a-h="center">{{venta.CODIGO_ORDEN_VENTA}}</td>
                                                    <td data-a-h="center">{{venta.FECHA_CREADA}}</td>
                                                    <td data-a-h="center"> 3{{venta.CANTIDAD_ENVIADA_ABSOLUTA}}</td>
                                                    <td data-a-h="center"> 3{{venta.CANTIDAD_DEVUELTA_ABSOLUTA}}</td>
                                                    <td data-a-h="center"> 3{{venta.COBRADOS}}</td>
                                                    <td data-a-h="center"> 4{{venta.COBRABLES}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- Termina tabla oculta para generar el excel -->
                                </div>
                                <div class="row" v-else>
                                    <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column" style="min-height: 300px;">
                                        <h3 class="text-dark-50 my-3 text-center">No se han encontrado resultados.</h3>
                                        <h5 class="text-dark-50 text-center">
                                            <i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda.
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div v-if="ordenes_venta.length > 0" class="col-xl-12">
                                <div class="basic-pagination mt-20 text-center">
                                    <ul>
                                        <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                            <a @click="mover_pagina(1)">
                                                <i class="fa fa-angle-double-left"></i>
                                            </a>
                                        </li>
                                        <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                            <a @click="mover_pagina(pagina_actual-1)">
                                                <i class="fa fa-angle-left"></i>
                                            </a>
                                        </li>
                                        <li class="active">
                                            <a>{{pagina_actual}} de {{total_de_paginas}}</a>
                                        </li>
                                        <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                            <a @click="mover_pagina(pagina_actual+1)" style="cursor: pointer;">
                                                <i class="fa fa-angle-right"></i>
                                            </a>
                                        </li>
                                        <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                            <a @click="mover_pagina(total_de_paginas)">
                                                <i class="fa fa-angle-double-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div :class="['tab-pane fade', seccion_activa === 'Órdenes de venta' ? 'show active' : '']" id="vue-ordenes-ventas" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <div v-if="ordenes.length > 0" class="pro-ful-tab">
                            <div class="row mb-20">
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="pro-tab1-content pt-15 mb-20 text-center">
                                        <h4>
                                            Mostrando {{cantidad_registros}} de {{cantidad_total_registros}} órdenes de venta
                                        </h4>
                                    </div>
                                </div>

                                <div class="col-xl-3 col-lg-3 col-md-3">
                                    <div class="pro-filter mb-20 f-right">
                                        <div class="d-flex align-items-center">
                                            <a @click="descargar_excel()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top"> <i class="fas fa-download icon-sm"></i>Excel</a>
                                            
                                            <form action="#">
                                                <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" name="pro-filter" id="pro-filter" style="width: 190px;">
                                                    <option v-for="(item, index) in cantidades_registros" :value="item">
                                                        {{ item }} registros
                                                    </option>
                                                </select>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-content table-responsive d-flex justify-content-center align-items-center w-100">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div v-if="ordenes.length > 0">
                                    <table class="table table-bordered w-100">
                                        <thead>
                                            <tr>
                                                <th class="product-remove text-center" style="width: 10%;">ID</th>
                                                <th class="product-thumbnail text-center" style="width: 20%;">Folio</th>
                                                <th class="product-subtotal text-center" style="width: 15%;">Envio</th>
                                                <th class="product-subtotal text-center" style="width: 15%;">Llegada</th>
                                                <th class="cart-product-name text-center" style="width: 20%;">Status</th>
                                                <th class="product-subtotal text-center" style="width: 20%;">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(orden, index) in ordenes" :key="index">
                                                <td class="product-thumbnail text-center">{{orden.ID}}</td>
                                                <td class="product-name text-center">{{orden.CODIGO_INTERNO}}</td>
                                                <td class="product-subtotal text-center">
                                                    <span class="amount">{{orden.FECHA_PROGRAMADA_ENVIO}}</span>
                                                </td>
                                                <td class="product-subtotal text-center">
                                                    <span class="amount">{{orden.FECHA_ESTIMADA_LLEGADA}}</span>
                                                </td>
                                                <td class="product-price text-center">{{orden.STATUS}}</td>
                                                <td class="text-center">
                                                    <div class="btn-group dropdown">
                                                        <button type="button"
                                                            class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
                                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            Opciones
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <a class="dropdown-item" @click="show_modal_odv(orden.ID)">Revisar PDF</a>
                                                            <a class="dropdown-item" @click="descargar_excel_ODV(orden.ID)">Descargar Excel</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <!-- Tabla oculta para generar el excel -->
                                    <div style="display: none!important;">
                                        <table class="table" id="tabla-ordenes" :data-cols-width="anchoColumnas" >
                                            <thead class="thead">
                                                <tr>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ID</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">FOLIO</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ENVIO</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">LLEGADA</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ESTATUS</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(orden, index) in ordenes" :key="index">
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.ID}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.CODIGO_INTERNO}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.FECHA_PROGRAMADA_ENVIO}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.FECHA_ESTIMADA_LLEGADA}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.STATUS}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- Termina tabla oculta para generar el excel del inventario -->

                                </div>
                                <div class="row" v-else>
                                    <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column" style="min-height: 300px;">
                                        <h3 class="text-dark-50 my-3 text-center">No se han encontrado resultados.</h3>
                                        <h5 class="text-dark-50 text-center">
                                            <i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda.
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div v-if="ordenes.length > 0" class="col-xl-12">
                                <div class="basic-pagination mt-20 text-center">
                                    <ul>
                                        <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                            <a @click="mover_pagina(1)">
                                                <i class="fa fa-angle-double-left"></i>
                                            </a>
                                        </li>
                                        <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                            <a @click="mover_pagina(pagina_actual-1)">
                                                <i class="fa fa-angle-left"></i>
                                            </a>
                                        </li>
                                        <li class="active">
                                            <a>{{pagina_actual}} de {{total_de_paginas}}</a>
                                        </li>
                                        <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                            <a @click="mover_pagina(pagina_actual+1)" style="cursor: pointer;">
                                                <i class="fa fa-angle-right"></i>
                                            </a>
                                        </li>
                                        <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                            <a @click="mover_pagina(total_de_paginas)">
                                                <i class="fa fa-angle-double-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div :class="['tab-pane fade', seccion_activa === 'Cuentas por cobrar' ? 'show active' : '']" id="vue-cuentas-cobrar" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                        <div v-if="cuentas.length > 0" class="pro-ful-tab">
                            <div class="row">
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="pro-tab1-content pt-15 mb-20 text-center">
                                        <h4>Mostrando {{cantidad_registros}} de {{cantidad_total_registros}} cuentas por cobrar</h4>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                    <div class="pro-filter mb-20 f-right">
                                        <div class="d-flex align-items-center">
                                            <a @click="descargar_excel()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top"> <i class="fas fa-download icon-sm"></i>Excel</a>
                                        
                                            <form action="#">
                                                <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" name="pro-filter" id="pro-filter" style="width: 190px;">
                                                    <option v-for="(item, index) in cantidades_registros" :value="item">
                                                        {{ item }} registros
                                                    </option>
                                                </select>
                                            </form>
                                        </div>  
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-3 mx-5">
                            <div class="d-flex justify-content-center align-items-center flex-wrap mr-1 pb-20">
                                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200">
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="ml-5" style="width: 200px;">
                                        <div class="input-group input-group-sm">
                                            <input type="text" class="form-control" v-model="busqueda_cuentas" v-on:keyup.enter="buscar()" placeholder="Buscar por id, orden" id='filtro-cuentras-x-cobrar'>
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="fa fa-search"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Empieza Filtro -->
                                <div class="ml-2 btn-group">
                                    <button @click="limpiar_filtro()" class="btn btn-secondary nav-link active btn-sm font-weight-bold" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros">
                                        <i class="fa fa-eraser"></i>
                                    </button>

                                    <div class="btn-group">
                                        <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-filter icon-sm"></i>
                                        </button>
                                        <div class="dropdown-menu" @click.stop="">
                                            <form class="px-5 py-2 form-group">
                                                <label>Elige el método de pago</label>
                                                <select v-model="metodo_pago" class="form-select">
                                                    <option value="TODOS">TODOS</option>
                                                    <option v-for="cuenta in tipos_cuentas" :value="cuenta.NOMBRE">
                                                        {{ cuenta.NOMBRE }}
                                                    </option>
                                                    <!-- <option value="CREDITO">CREDITO</option>
                                                    <option value="CONTADO">CONTADO</option> -->
                                                </select>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <!-- Termina Filtro -->
                                <div class="ml-2">
                                    <a @click="buscar()" class="btn btn-primary nav-link active btn-sm font-weight-bold" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros">
                                        Buscar
                                    </a>
                                </div>                              
                            </div>
                        </div>
                        <div class="table-content table-responsive d-flex justify-content-center align-items-center w-100">
                            <div class="col-xl-12 col-lg-12 col-md-12">
                                <div v-if="cuentas.length > 0" style="display: none!important;">
                                    <table class="table table-bordered w-100">
                                        <thead>
                                            <tr>
                                                <th class="product-remove text-center" style="width: 5%;">ID</th>
                                                <th class="product-thumbnail text-center" style="width: 20%;">Orden</th>
                                                <th class="product-subtotal text-center" style="width: 10%;">Almacén</th>
                                                <th class="product-subtotal text-center" style="width: 10%;">Pago</th>
                                                <th class="product-subtotal text-center" style="width: 25%;">Resumen</th>
                                                <th class="cart-product-name text-center" style="width: 20%;">Status</th>
                                                <th class="product-subtotal text-center" style="width: 10%;">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(orden, index) in cuentas" :key="index">
                                                <td class="product-thumbnail text-center" style="vertical-align: middle;">{{orden.ID}}</td>
                                                <td class="product-name text-center" style="vertical-align: middle;">
                                                    {{orden.ORDEN}}<br>{{orden.CLIENTE}}
                                                </td>
                                                <td class="product-subtotal text-center" style="vertical-align: middle;">
                                                    <span class="amount">{{orden.ALMACEN}}</span>
                                                </td>
                                                <td class="product-subtotal text-center" style="vertical-align: middle;">
                                                    <span class="amount">{{orden.TIPO}}</span>
                                                </td>
                                                <td class="product-subtotal text-left" style="vertical-align: middle;">
                                                    <span class="amount">
                                                        Por cobrar: {{formateo_moneda(orden.SALDO)}}<br>
                                                        De: {{formateo_moneda(orden.MONTO_PAGABLE)}}<br>
                                                        <hr style="margin-top:10px;">
                                                        <div style="color: gray; font-size: smaller;">
                                                            Total inicial: {{formateo_moneda(orden.MONTO_TOTAL)}}
                                                        </div>
                                                    </span>
                                                </td>
                                                <td class="product-price text-left" style="vertical-align: middle;">
                                                    {{orden.STATUS}}<br>
                                                    Actualizado: {{formateo_fecha(orden.FECHA_ACTUALIZACION)}}<br>
                                                    Creado: {{formateo_fecha(orden.FECHA_CREACION)}}
                                                </td>
                                                <td class="text-center" style="vertical-align: middle;">
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            Opciones
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <a class="dropdown-item" @click="show_modal_cpc(orden.ID)">Revisar</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                     <div style="display: none!important;">
                                        <table class="table" id="tabla-cuentas" :data-cols-width="anchoColumnas" >
                                            <thead class="thead">
                                                <tr>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ID</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ORDEN</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">CLIENTE</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ALMACÉN</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">TIPO DE PAGO</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">SALDO</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">MONTO A PAGAR</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">MONTO TOTAL</th>
                                                    <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true">ESTATUS</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(orden, index) in cuentas" :key="index">
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.ID}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.ORDEN}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.CLIENTE}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.ALMACEN}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.TIPO}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.SALDO}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.MONTO_PAGABLE}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.MONTO_TOTAL}}</td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0" data-a-wrap="true">{{orden.STATUS}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- Termina tabla oculta para generar el excel del inventario -->
                                </div>
                                <div class="row" v-else>
                                    <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column" style="min-height: 300px;">
                                        <h3 class="text-dark-50 my-3 text-center">No se han encontrado resultados.</h3>
                                        <h5 class="text-dark-50 text-center">
                                            <i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda.
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div v-if="cuentas.length > 0" class="col-xl-12">
                                <div class="basic-pagination mt-20 text-center">
                                    <ul>
                                        <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                            <a @click="mover_pagina(1)">
                                                <i class="fa fa-angle-double-left"></i>
                                            </a>
                                        </li>
                                        <li :class="(pagina_actual==1)?'disabled':''" style="cursor: pointer;">
                                            <a @click="mover_pagina(pagina_actual-1)">
                                                <i class="fa fa-angle-left"></i>
                                            </a>
                                        </li>
                                        <li class="active">
                                            <a>{{pagina_actual}} de {{total_de_paginas}}</a>
                                        </li>
                                        <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                            <a @click="mover_pagina(pagina_actual+1)" style="cursor: pointer;">
                                                <i class="fa fa-angle-right"></i>
                                            </a>
                                        </li>
                                        <li :class="(pagina_actual==total_de_paginas)?'disabled':''">
                                            <a @click="mover_pagina(total_de_paginas)">
                                                <i class="fa fa-angle-double-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- shop-full-area-area -->
    <div class="modal fade" id="nodum-imprimir-cotizacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-titulo">Cotización</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-body " style="background-color: none;">
                        <div id="orden" v-html="orden"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal" aria-label="Cerrar">Cerrar</button>
                    <button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE ORDEN DE VENTA -->
    <div class="modal fade" id="nodum-imprimir-odv" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-titulo">Orden de venta</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-body " style="background-color: none;">
                        <div id="orden_venta" v-html="orden"></div>
                    </div>
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal" aria-label="Cerrar">Cerrar</button>
                    <button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CUENTAS COBRAR -->
    <div class="modal fade" id="nodum-imprimir-cpc" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-titulo">Cuentas por cobrar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-body" style="background-color: none;">
                        <div id="cuenta_x_cobrar">
                            <div class="d-flex flex-wrap justify-content-between align-items-center p-3 bg-light rounded shadow-sm">
                                <div class="mb-3 mb-md-0">
                                    <strong>Orden:</strong>
                                    <span>{{info_cuenta.ORDEN == null ? "Aun no generado" : info_cuenta.ORDEN}}</span>
                                </div>
                                <div class="mb-3 mb-md-0">
                                    <strong>Tipo de pago:</strong>
                                    <span>{{info_cuenta.TIPO}}</span>
                                </div>
                                <div class="mb-3 mb-md-0">
                                    <strong>Total inicial:</strong>
                                    <span>{{formateo_moneda(info_cuenta.MONTO_TOTAL)}}</span>
                                </div>
                                <div class="mb-3 mb-md-0">
                                    <strong>Por cobrar:</strong>
                                    <span>{{formateo_moneda(info_cuenta.SALDO)}}</span>
                                </div>
                                <div class="mb-3 mb-md-0">
                                    <strong>De:</strong>
                                    <span>{{formateo_moneda(info_cuenta.MONTO_PAGABLE)}}</span>
                                </div>
                                <div class="mb-3 mb-md-0">
                                    <strong>Status:</strong>
                                    <span>{{info_cuenta.STATUS}}</span>
                                </div>
                            </div>
                            <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" id="ingresos-tab" data-toggle="tab" href="#ingresos"
                                        role="tab" aria-controls="ingresos" aria-selected="true">Ingresos</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" id="movimientos-tab" data-toggle="tab" href="#movimientos"
                                        role="tab" aria-controls="movimientos" aria-selected="false">Movimientos</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="ingresos" role="tabpanel" aria-labelledby="ingresos-tab">
                                    <p class="text-center" v-if="ingresos.length <= 0">
                                        No hay ingresos que mostrar
                                    </p>
                                    <div class="table-responsive" v-if="ingresos.length > 0">
                                        <table class="table table-striped table-hover tbl_ingresos">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Descripción</th>
                                                    <th>Tipo</th>
                                                    <th>Detalles</th>
                                                    <th>Pago</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(ingreso, index) in ingresos">
                                                    <td>{{ingreso.ID}}</td>
                                                    <td>{{ingreso.DESCRIPCION == "" ? "-Sin Descripción-" :
                                                        ingreso.DESCRIPCION }}
                                                    </td>
                                                    <td>{{ingreso.FORMA}}</td>
                                                    <td>
                                                        Movimiento: {{formateo_fecha(ingreso.FECHA_MOVIMIENTO)}}
                                                        <br>
                                                        Creado: {{formateo_fecha(ingreso.FECHA_CREACION)}}
                                                    </td>
                                                    <td>{{formateo_moneda(ingreso.MONTO)}}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4">Total</td>
                                                    <td>{{formateo_moneda(monto_total)}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="movimientos" role="tabpanel" aria-labelledby="movimientos-tab">
                                    <p class="text-center" v-if="movimientos.length <= 0">
                                        No hay movimientos que mostrar.
                                    </p>
                                    <div class="table-responsive" v-if="movimientos.length > 0">
                                        <table class="table table-striped table-hover tbl_movimientos">
                                            <thead>
                                                <tr>
                                                    <th>Por pagar</th>
                                                    <th>Saldos</th>
                                                    <th>Estado</th>
                                                    <th>Descripción</th>
                                                    <th>Comentarios</th>
                                                    <th>Resumen</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(movimiento, index) in movimientos">
                                                    <td>
                                                        Anterior: {{formateo_moneda(movimiento.MONTO_PAGABLE_ANTERIOR)}}
                                                        <br>
                                                        Nuevo: {{formateo_moneda(movimiento.MONTO_PAGABLE_NUEVO)}}
                                                    </td>
                                                    <td>
                                                        Anterior: {{formateo_moneda(movimiento.SALDO_ANTERIOR)}}
                                                        <br>
                                                        Nuevo: {{formateo_moneda(movimiento.SALDO_NUEVO)}}
                                                    </td>
                                                    <td>{{movimiento.STATUS_ANTERIOR == null ? "Inicializado" :
                                                        movimiento.STATUS_ANTERIOR}}
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                        {{movimiento.STATUS_NUEVO}}
                                                    </td>
                                                    <td>
                                                        Movimientos: {{formateo_moneda(movimiento.MOVIMIENTO)}}
                                                        <br>
                                                        Monto: {{formateo_moneda(movimiento.MONTO_MOVIMIENTO)}}
                                                    </td>
                                                    <td>{{movimiento.COMENTARIOS == null ? "-Sin comentarios-" :
                                                        movimiento.COMENTARIOS}}
                                                    </td>
                                                    <td>{{movimiento.RESUMEN == null ? "-Sin resumen-" :
                                                        movimiento.RESUMEN}}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal" aria-label="Cerrar">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
