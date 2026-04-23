<?php
session_start(); // Asegúrate de que la sesión esté iniciada

// Verificar si la sesión está activa y el usuario está logueado
if (!isset($_SESSION['usuario']) || !isset($_SESSION['id_usuario'])) {
    // Si la sesión no está activa, redirigir al usuario a la página de login
    header("Location: ./login.php");
    exit();
}

$usuario = $_SESSION['usuario'];
$id_user = $_SESSION["id_usuario"];

$opts = [
    "http" => [
        "method" => "GET",
        "header" => "token: " . $_SESSION["token"] . " \r\n" 
    ]
];
$context = stream_context_create($opts);

$url = "/public/nodum/usuario/informacion-especifica/?id=" . $id_user; 
$response_info = file_get_contents($global_apiserver . $url, false, $context);

// Verificar si la respuesta de la API es válida
if ($response_info === FALSE) {
    // Si la API no responde, redirigir al usuario a la página de login
    header("Location: ./login.php");
    exit();
}

$info_usuario = json_decode($response_info, true); // Decodificar la respuesta JSON

// Verificar si se obtuvo la información específica del usuario
if ($info_usuario != null && $info_usuario["response"] == "success") {
    $contrasenia_cambiada = $info_usuario["message"]["CONTRASENIA_CAMBIADA"]; // Obtener el valor de CONTRASENIA_CAMBIADA
} else {
    // Si no se pudo obtener la información, establecer un valor por defecto
    $contrasenia_cambiada = 0; // Por defecto, asumimos que no ha cambiado la contraseña
}

// Verificar si la contraseña ha sido cambiada
if ($contrasenia_cambiada == 0 && basename($_SERVER['PHP_SELF']) != 'restablecer_contraseña.php') {
    
    echo '<script>
        Swal.fire({
            title: "Acceso Restringido",
            text: "Debes cambiar tu contraseña para continuar.",
            icon: "warning",
            confirmButtonText: "Cambiar Contraseña",
            allowOutsideClick: false, // Evita cerrar la modal haciendo clic fuera
            allowEscapeKey: false, // Evita cerrar la modal con la tecla ESC
            showCloseButton: false, // Oculta el botón de cierre (la "X")
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = "./restablecer_contraseña"; // Redirigir a la página de restablecer contraseña
            }
        });
    </script>';
    exit(); // Detener la ejecución del script
}
?>
<script>
    <?php echo "var usuario = '$usuario';" ?>
</script>

<style>
    .nav-pills.bg-selected-blue-ultra .nav-link.active{
        background-color: #01276f !important;
        color: white !important;
    }
    .nav-link{
        color: #01276f !important;
    }
</style>
<main>
    <!-- breadcrumb-area-start -->
    <!-- <section class="slider-active single-slider">
        <div>
            <div class="">
                <div class=" row d-flex pt-50 pb-0 rounded-top" data-background="assets/img/bg/04.jpg">
                    <div class="container">
                        
                    </div>
                </div>
                <div class=" row border border-top-0 d-flex rounded-bottom pt-50 pb-0">
                </div>
                <div class="row">
                            <div class="col-xl-12">
                                <div data-animation="fadeInUp" data-delay=".4s" class="bg-light rounded-pill shadow py-2 px-5 d-inline-block align-items-center">
                                        <h4 class="mb-0">Bienvenido Jose Ramiro</h4>
                                    
                                </div>
                            </div>
                        </div>
            </div>
        </div>
    </section> -->
    <section id="vue-navbar" v-cloak>
        <div class="slider-active single-slider">
            <div class="">
                <div class="d-flex pt-50 pb-0 rounded-top" >
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div data-animation="fadeInUp" data-delay=".3s" class="bg-light rounded-pill shadow py-2 px-5 d-inline-block align-items-center">
                                        <h4 class="mb-0">Bienvenido {{nombre_usuario}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border border-top-0 d-flex rounded-bottom  pb-30 ">
                    <!-- <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="breadcrumb-wrapper py-0 my-3 rounded border border-left-0 shadow" data-animation="fadeInLeft" data-delay=".4s">
                                    <ul class="breadcrumb-menu">
                                        <li><a href="index.html">Inicio</a></li>
                                        <li><span>Mi cuenta</span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>

    <div id="app" v-cloak>
        <div class="container">
            <div id="vue-content" class="row">
                <div class="col-xl-3">
                </div>
                <div class="col-xl-9">
                    <div class="slider-active single-slider">
                        <div class="col-xl-12">
                            <div class="breadcrumb-wrapper py-0 my-3 rounded border border-left-0 shadow" data-animation="fadeInLeft" data-delay=".3s">
                                <!-- <div class="breadcrumb-text py-2 d-flex align-items-center">
                                    <h4>Mi cuenta</h4>
                                </div> -->
                                <ul class="breadcrumb-menu">
                                    <li><a :href="'<?php echo $ref_rel;?>perfil_cliente'">Mi cuenta</a></li>
                                    <!-- <li><span>Mi cuenta</span></li> -->
                                    <li><span>{{seccion_actual}}</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- shop-full-area-start -->
        <div class="shop-area pt-20 pb-100 d-flex justify-content-center" id="shop-area-start" >
            <!--begin::Aside-->
            <div class="flex-column">
                <!--begin::Aside Menu-->
                <div class="flex-column-fluid">

                            <li class="nav flex-column nav-pills">
                                <a class="nav-link bg-primary-blue-ultra" style= "cursor:pointer; color: white!important;" data-toggle="tab"  role="tab"  aria-selected="true" id="left-bar">
                                    MENÚ
                                </a>
                            </li>

                            <li class="breadcrumb-menu flex-column nav-pills" data-toggle="tab"  role="tab"  aria-selected="true" id="menu-celular">
                                <a class="nav-link" style= "cursor:pointer; color: white !important;">
                                    <i class="fal fa-bars" style="margin-right: 5px;"></i> MENÚ 
                                </a>
                            </li>                                  

                            <div class="nav flex-column nav-pills d-none" id="v-pills-tab-movil" role="tablist" aria-orientation="vertical">
                                        
                                    <!--a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#vue-productos" role="tab" aria-controls="v-pills-home" @click="seccion('Productos frecuentes')" aria-selected="true">Productos frecuentes</a-->
                                    <!--a class="nav-link active text-primary-blue-ultra" id="v-pills-profile-tab" data-toggle="pill" href="#vue-cotizaciones" role="tab" aria-controls="v-pills-profile" @click="seccion('Cotizaciones')" aria-selected="false">Cotizaciones</a-->
                                    <a class="nav-link active" id="v-pills-messages-tab" data-toggle="pill" href="#vue-ventas" role="tab" aria-controls="v-pills-messages" @click="seccion('Ventas')" aria-selected="false">Ventas</a>
                                    <a class="nav-link" id="v-pills-odv-tab" data-toggle="pill" href="#vue-ordenes-ventas" role="tab" aria-controls="v-pills-odv" @click="seccion('Ordenes de venta')" aria-selected="false">Ordenes de venta</a>
                                    <a class="nav-link " href="<?php echo $ref_rel;?>mi_perfil" aria-selected="false">Mi Perfil</a>   
                                    <a class="nav-link " id="v-pills-pcp-tab" data-toggle="pill" href="#vue-cuentas-cobrar" role="tab" aria-controls="v-pills-cc" @click="seccion('Cuentas por cobrar')" aria-selected="false">Cuentas por cobrar</a>
                                    <div class="nav-link" style="display: flex; justify-content: center;">
                                        <p class="mt-1 h5" id="cerrar-menu-celular">X</p>
                                    </div>
                                    
                     
                            </div>
                        
                        <!--begin::Menu Container-->
                        <div class="my-5" data-menu-vertical="1" data-menu-scroll="1" data-menu-dropdown-timeout="500">
                            <!--begin::Menu Nav-->       
                            <div class="extra-info-left" id="extra-left">
                                    <div class="close-icon" id="close-icon">
                                        <button class="text-primary-red-ultra">
                                            <i class="far fa-window-close" ></i>
                                        </button>
                                    </div>                               
                                <ul class="menu-nav">
                                    <div id="seccion" class="col-xl-2 col-lg-2 ">                            
                                        <div class="nav flex-column nav-pills bg-selected-blue-ultra" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                            
                                                <!--a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#vue-productos" role="tab" aria-controls="v-pills-home" @click="seccion('Productos frecuentes')" aria-selected="true" style="width: 165px;">Productos frecuentes</a-->
                                                <!--a class="nav-link active" id="v-pills-profile-tab  text-primary-blue-ultra" data-toggle="pill" href="#vue-cotizaciones" role="tab" aria-controls="v-pills-profile" @click="seccion('Cotizaciones')" aria-selected="false" style="width: 165px;">Cotizaciones</a-->
                                                <a class="nav-link active" id="v-pills-messages-tab" data-toggle="pill" href="#vue-ventas" role="tab" aria-controls="v-pills-messages" @click="seccion('Ventas')" aria-selected="false" style="width: 165px;" >Ventas</a>
                                                <a class="nav-link" id="v-pills-odv-tab" data-toggle="pill" href="#vue-ordenes-ventas" role="tab" aria-controls="v-pills-odv" @click="seccion('Ordenes de venta')" aria-selected="false" style="width: 165px;" >Ordenes de venta</a>
                                                <a class="nav-link" id="v-pills-pcp-tab" data-toggle="pill" href="#vue-cuentas-cobrar" role="tab" aria-controls="v-pills-cc" @click="seccion('Cuentas por cobrar')" aria-selected="false" style="width: 165px;">Cuentas por cobrar</a>
                                                <a class="nav-link " href="<?php echo $ref_rel;?>mi_perfil" aria-selected="false" style="width: 165px;">Mi Perfil</a>
          
                                        </div>
                                    </div>
                                </ul>
                            </div>

                            <!--end::Menu Nav-->
                    </div>
                        <!--end::Menu Container-->
                </div>
                    <!--end::Aside Menu-->
            </div>

            <!--end::Aside-->
            <!--begin::Content-->
        <!-- shop-full-area-start -->
                    <div class="col-xl-10 col-lg-8 " id="todo">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div id="vue-productos" class="tab-pane fade" role="tabpanel" aria-labelledby="v-pills-home-tab">
                                <div class="pro-ful-tab ">
                                    <div class="row mb-20">
                                        <div class="col-xl-3 col-lg-3 col-md-3">
                                            <div class="product-02-tab mb-20">
                                                <ul class="nav justify-content-start product-nav" id="myTab" role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">
                                                            <i class="fas fa-th-large"></i>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">
                                                            <i class="fas fa-bars"></i>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-6">
                                            <div class="pro-tab1-content pt-15 mb-20 text-center">
                                                <h4>Mostrando {{cantidad_registros}} resultados de {{cantidad_total_registros}} productos</h4>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-3">
                                            <div class="pro-filter mb-20 f-right">
                                                <form action="#">
                                                    <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" name="pro-filter" id="pro-filter" style="width: 190px;">
                                                        <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                                    </select>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="product-tab-content">
                                        <div class="tab-content" id="myTabContent">
                                            <div class="tab-pane fade" id="home" role="tabpanel" aria-labelledby="home-tab">
                                                <div class="row" v-if="list_productos.length > 0">
                                                    <div class="col-xl-4 cl-lg-4 col-md-6" v-for="(producto, index) in list_productos" >
                                                        <div class="product-03-wrapper grey-2-bg pos-rel text-center mb-30">
                                                            <div class="badge-tag">
                                                                <span class="product-tag pro-tag hot-1">Nuevo</span>
                                                            </div>
                                                            <div class="product-02-img pos-rel">
                                                                <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">
                                                                    <img :src="ruta_a_imagen(producto.IMAGEN)"  alt="" v-if="producto.IMAGEN">
                                                                    <img src="assets/img/slider/01.jpg" sytle="width: 100%;" alt="" v-else>
                                                                </a>
                                                                <div class="product-action">
                                                                    <a class="action-btn" href="#"><i class="far fa-heart"></i></a>
                                                                    <a class="action-btn" href="#"><i class="fa fa-cart-plus"></i></a>
                                                                    <a class="action-btn" href="#"><i class="fa-solid fa-cart-plus"></i></a>
                                                                </div>
                                                            </div>
                                                            <div class="product-text">
                                                                <h5>{{producto.SKU}}
                                                                <h4><a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">{{producto.NOMBRE_PRODUCTO}}</a></h4>
                                                                <span>${{producto.PRECIO_REFERENCIA}}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" v-else>
                                                    <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column">
                                                        <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                        <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                                <div v-if="list_productos.length > 0">
                                                    <div class="row" v-for="(producto, index) in list_productos">
                                                        <div class="col-xl-4 col-lg-4">
                                                            <div class="product mb-30">
                                                                <div class="product-img">
                                                                    <a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">
                                                                        <img :src="ruta_a_imagen(producto.IMAGEN)" alt="" v-if="producto.IMAGEN">
                                                                        <img src="assets/img/slider/01.jpg" sytle="width: 100%;" alt="" v-else>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-8 col-lg-8">
                                                            <div class="product-list-content mb-30">
                                                                <div class="product-text pro-tab-info">
                                                                    <h5>{{producto.SKU}}</h5>
                                                                    <h4><a :href="'<?php echo $ref_rel;?>producto/' + producto.ID">{{producto.NOMBRE_PRODUCTO}}</a></h4>
                                                                    <span>${{producto.PRECIO_REFERENCIA}}</span>
                                                                </div>
                                                                <p>{{producto.DESCRIPCION}}
                                                                    </p>
                                                                <div class="product-action product-02-action">
                                                                    <a class="action-btn" href="#"><i class="far fa-heart"></i></a>
                                                                    <a class="action-btn" href="#"><i class="fa-solid fa-cart-plus"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" v-else>
                                                    <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column">
                                                        <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                        <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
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
                                                        <a @click="mover_pagina(pagina_actual-1)" >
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
                                        <!-- <div v-if="list_productos.length > 0" class="col-12">                                    
                                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                                <div class="d-flex flex-wrap py-2 mr-3">
                                                    
                                                    <div class="ml-2 my-auto">
                                                        Ver 
                                                    </div>                                            
                                                    <div class="mr-6 my-auto ml-3"  style="width: 110px;">
                                                        <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
                                                            <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                                        </select>
                                                    </div>
                                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                                        <i class="fa fa-angle-left icon-xs"></i>
                                                    </a>
                                                    <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
                                                        <i class="fa fa-angle-left"></i> Anterior
                                                    </a>
        
                                                    <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
        
                                                    <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
                                                        Siguiente  <i class="fa fa-angle-right icon-xs"></i>
                                                    </a>
                                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                            <div id="vue-cotizaciones" class="tab-pane fade" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                <div v-if="cotizaciones.length > 0" class="pro-ful-tab">
                                    <div class="row mb-20">
                                        <div class="col-xl-9 col-lg-9 col-md-9">
                                            <div class="pro-tab1-content pt-15 mb-20 text-center">
                                                <h4>Mostrando {{cantidad_registros}} de {{cantidad_total_registros}} cotizaciones</h4>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-3">
                                            <div class="pro-filter mb-20 f-right">
                                                <form action="#">
                                                    <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" name="pro-filter" id="pro-filter" style="width: 190px;">
                                                        <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                                    </select>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-content table-responsive d-flex justify-content-center align-items-center  text-primary-blue-ultra ">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div v-if="cotizaciones.length > 0">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th class="product-remove">ID</th>
                                                        <th class="product-thumbnail">Nombre</th>
                                                        <th class="cart-product-name">Status</th>
                                                        <th class="product-subtotal">Total</th>
                                                        <th class="product-subtotal">Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(cotizacion,index) in cotizaciones">
                                                        <td class="product-thumbnail">{{cotizacion.ID}}</td>
                                                        <td class="product-name"> {{cotizacion.FOLIO_COTIZACION}}</td>
                                                        <td class="product-price">{{cotizacion.STATUS}}</td>
                                                        <td class="product-subtotal"><span class="amount">$ {{cotizacion.SUBTOTAL}}</span></td>
                                                        <td class="text-center">
                                                            <div class="btn-group dropdown">
                                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    Opciones
                                                                </button>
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
                                            <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column">
                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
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
                                                    <a @click="mover_pagina(pagina_actual-1)" >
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
                            <div id="vue-ventas" class="tab-pane fade show active" role="tabpanel" aria-labelledby="v-pills-messages-tab">
                                <div v-if="ordenes_venta.length > 0" class="pro-ful-tab">
                                    <div class="row mb-20">
                                        <div class="col-xl-9 col-lg-9 col-md-9">
                                            <div class="pro-tab1-content pt-15 mb-20 text-center">
                                                <h4>Mostrando {{cantidad_registros}} de {{cantidad_total_registros}} resultados</h4>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-3">
                                            <div class="pro-filter mb-20 f-right">
                                                <form action="#">
                                                    <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" name="pro-filter" id="pro-filter" style="width: 190px;">
                                                        <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                                    </select>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-content table-responsive  text-primary-blue-ultra">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div v-if="ordenes_venta.length > 0">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th class="product-thumbnail">Imagen</th>
                                                        <th class="cart-product-name">Producto</th>
                                                        <th class="product-price">Cantidad comprada</th>
                                                        <th class="product-subtotal">Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(venta,index) in ordenes_venta">
                                                        <td class="product-thumbnail">
                                                            <img :src="ruta_a_imagen(venta.IMAGEN)" sytle="width: 100%;" alt="" v-if="venta.IMAGEN">
                                                            <img src="<?php echo $ref_rel;?>assets/img/no-image/no-image-available.png" sytle="width: 100%;" alt="" v-else>
                                                        </td>
                                                        <td class="product-name"> {{venta.NOMBRE_PRODUCTO}}</td>
                                                        <td class="product-price">{{venta.COMPRADOS}}</td>
                                                        <td class="product-subtotal"><span class="amount">{{parseFloat(venta.PRECIO_REFERENCIA * venta.COMPRADOS ).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}}</span></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row" v-else>
                                            <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column">
                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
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
                                                    <a @click="mover_pagina(pagina_actual-1)" >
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
                            <div id="vue-ordenes-ventas" class="tab-pane fade" role="tabpanel" aria-labelledby="v-pills-odv-tab">
                                <div v-if="ordenes.length > 0" class="pro-ful-tab">
                                    <div class="row mb-20">
                                        <div class="col-xl-9 col-lg-9 col-md-9">
                                            <div class="pro-tab1-content pt-15 mb-20 text-center">
                                                <h4>Mostrando {{cantidad_registros}} de {{cantidad_total_registros}} ordenes de venta</h4>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-3">
                                            <div class="pro-filter mb-20 f-right">
                                                <form action="#">
                                                    <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" name="pro-filter" id="pro-filter" style="width: 190px;">
                                                        <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                                    </select>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-content table-responsive d-flex justify-content-center align-items-center  text-primary-blue-ultra">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div v-if="ordenes.length > 0">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th class="product-remove">ID</th>
                                                        <th class="product-thumbnail">Folio</th>
                                                        <th class="product-subtotal">Envio</th>
                                                        <th class="product-subtotal">Llegada</th>
                                                        <th class="cart-product-name">Status</th>                                                   
                                                        <th class="product-subtotal">Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(orden,index) in ordenes">
                                                        <td class="product-thumbnail">{{orden.ID}}</td>
                                                        <td class="product-name"> {{orden.CODIGO_INTERNO}}</td>
                                                        <td class="product-subtotal"><span class="amount">{{orden.FECHA_PROGRAMADA_ENVIO}}</span></td>
                                                        <td class="product-subtotal"><span class="amount">{{orden.FECHA_ESTIMADA_LLEGADA}}</span></td>
                                                        <td class="product-price">{{orden.STATUS}}</td>
                                                        
                                                        <td class="text-center">
                                                            <div class="btn-group dropdown">
                                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    Opciones
                                                                </button>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <a class="dropdown-item" style="cursor: pointer;" @click="show_modal_odv(orden.ID)">Revisar</a>
                                                                    <a class="dropdown-item" style="cursor: pointer;" @click="comprar(orden.ID)">Volver a comprar</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row" v-else>
                                            <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column">
                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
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
                                                    <a @click="mover_pagina(pagina_actual-1)" >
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
                            <!-- <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">hola 4</div> -->
                            <div id="vue-cuentas-cobrar" class="tab-pane fade" role="tabpanel" aria-labelledby="v-pills-cpc-tab">
                                <div v-if="cuentas.length > 0" class="pro-ful-tab">
                                    <div class="row mb-20">
                                        <div class="col-xl-9 col-lg-9 col-md-9">
                                            <div class="pro-tab1-content pt-15 mb-20 text-center">
                                                <h4>Mostrando {{cantidad_registros}} de {{cantidad_total_registros}} cuentas por cobrar</h4>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-3">
                                            <div class="pro-filter mb-20 f-right">
                                                <form action="#">
                                                    <select @change="cambiar_cantidad_registros" v-model="cantidad_registros_elegida" name="pro-filter" id="pro-filter" style="width: 190px;">
                                                        <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                                    </select>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-3 mx-5">
                            <div class="d-flex justify-content-center align-items-center flex-wrap mr-1">
                                <!-- <h6 class="text-dark mt-2 mb-2 mr-5">Filtro</h6> -->
                                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200">
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="ml-5" style="width: 245px;">
                                        <div class="input-group input-group-sm">
                                            <input type="text" class="form-control" v-model="busqueda_cuentas"
                                                v-on:keyup.enter="buscar()" placeholder="Buscar por id, orden"
                                                id='filtro-cuentras-x-cobrar'>
                                            <div class="input-group-append">
                                                <span class="input-group-text bg-primary-blue-ultra">
                                                    <i class="fa fa-search text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                                <div class="ml-1">
                                    <a @click="buscar()"
                                        class="btn btn-primary nav-link btn-sm font-weight-bold bg-primary-blue-ultra"
                                        data-toggle="tooltip" data-placement="top"
                                        data-original-title="Clic para aplicar los filtros" style="color: white !important;"> Buscar</a>
                                </div>
                                <div class="ml-2">
                                    <a @click="limpiar_filtro()"
                                        class="btn btn-secondary nav-link active btn-sm font-weight-bold bg-primary-red-ultra .brd-primary-red-ultra"
                                        data-toggle="tooltip" data-placement="top"
                                        data-original-title="Clic para aplicar los filtros"><i
                                            class="fa fa-eraser"></i></a>
                                </div>
                            </div>
                        </div>
                                <div class="table-content table-responsive d-flex justify-content-center align-items-center  text-primary-blue-ultra">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div v-if="cuentas.length > 0">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th class="product-remove">ID</th>
                                                        <th class="product-thumbnail">Orden</th>
                                                        <th class="product-subtotal">Almacen</th>
                                                        <th class="product-subtotal">Tipo de pago</th>
                                                        <th class="product-subtotal">Resumen</th>
                                                        <th class="cart-product-name">Status</th>                                                   
                                                        <th class="product-subtotal">Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(orden,index) in cuentas">
                                                        <td class="product-thumbnail">{{orden.ID}}</td>
                                                        <td class="product-name"> {{orden.ORDEN}}
                                                            <br> {{orden.CLIENTE}}
                                                        </td>
                                                        <td class="product-subtotal"><span
                                                                class="amount">{{orden.ALMACEN}}</span></td>
                                                        <td class="product-subtotal"><span class="amount">{{orden.TIPO}}</span>
                                                        </td>
                                                        <td class="product-subtotal"><span class="amount">
                                                                Por cobrar: {{formateo_moneda(orden.SALDO)}}<br>
                                                                De: {{formateo_moneda(orden.MONTO_PAGABLE)}}<br>
                                                                <hr width="100%" style="margin-top:10px"><!-- quitable -->
                                                                <div style="color: gray; font-size: smaller; margin-top:-10px"> <!-- esto es legal ? -->
                                                                    Total inicial: {{formateo_moneda(orden.MONTO_TOTAL)}}
                                                                </div>
                                                            </span></td>
                                                        <td class="product-price">{{orden.STATUS}}
                                                            <br>
                                                            Actualizado: {{formateo_fecha(orden.FECHA_ACTUALIZACION)}}
                                                            <br>
                                                            Creado: {{formateo_fecha(orden.FECHA_CREACION)}}
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="btn-group dropdown">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                    Opciones
                                                                </button>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <a class="dropdown-item"
                                                                        @click="show_modal_cpc(orden.ID)">Revisar</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="row" v-else>
                                            <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column">
                                                <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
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
                                                    <a @click="mover_pagina(pagina_actual-1)" >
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
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                    <div class="modal-body " style="background-color: none;">
                                    <div id="orden" v-html="orden" ></div>
                                </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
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
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                    <div class="modal-body " style="background-color: none;">
                                    <div id="orden_venta" v-html="orden" ></div>
                                </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary font-weight-bold" v-on:click="imprimir()">Imprimir</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL DE PREPARAR ORDEN DE VENTA -->
        <div class="modal fade" id="nodum-preparar-odv" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-titulo">Detalle compra</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-body " style="background-color: none;">
                            <div class="container-fluid" v-cloak>
                                <div class="card card-custom">
                                    <div class="card-body table-responsive">
                                        <table class="table table-separate table-head-custom table-checkable" id="datatable-productos">
                                            <thead>
                                                <tr>								
                                                    <th>Producto</th>
                                                    <th>Cantidad solicitada</th>
                                                    <th>Cantidad disponible</th>
                                                    <th>Cantidad faltante</th>
                                                    <th>Precio</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="productos.length > 0">
                                                    <tr role="row" class="odd" v-for="p in productos">
                                                        <td>
                                                            <div class="font-weight-bold text-muted">
                                                                {{p.NOMBRE_PRODUCTO}}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="font-weight-bold text-muted">
                                                                {{p.CANTIDAD}}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="font-weight-bold text-muted">
                                                                {{p.EXISTENCIAS}}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="font-weight-bold text-muted">
                                                                {{Math.max(p.CANTIDAD - p.EXISTENCIAS, 0)}}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="font-weight-bold text-muted">
                                                                {{p.PRECIO_REFERENCIA}}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td colspan="8" class="text-center">
                                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de que la orden tenga productos</h5>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-6"> 
                                    <div class="form-group">
                                        <label class="d-block">
                                            Elige una forma de pago<span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" v-model="cuenta_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una forma de intención de pago" >
                                            <option v-for="cuenta in lista_tipos_cuentas" :value="cuenta.ID">{{ cuenta.ID }} - {{ cuenta.NOMBRE }}</option>
                                        </select>
                                        <span class="form-text text-muted">
                                            Tipo de forma de pago, contado, crédito, plazos fijos, etc...
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary font-weight-bold" v-on:click="validacion_compra">Comprar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL CUENTAS COBRAR -->
        <div class="modal fade" id="nodum-imprimir-cpc" data-backdrop="static"
            tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-titulo">Cuentas por cobrar</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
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
                                        <a class="nav-link active" id="ingresos-tab" data-toggle="tab" href="#ingresos" role="tab" aria-controls="ingresos" aria-selected="true">Ingresos</a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" id="movimientos-tab" data-toggle="tab" href="#movimientos" role="tab" aria-controls="movimientos" aria-selected="false">Movimientos</a>
                                    </li>
                                </ul>
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="ingresos"
                                        role="tabpanel" aria-labelledby="ingresos-tab">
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
                                                        <td>{{ingreso.DESCRIPCION == "" ? "-Sin Descripción-" : ingreso.DESCRIPCION }}</td>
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
                                            No hay movimientos que mostrar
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
                                                        <td>{{movimiento.STATUS_ANTERIOR == null ? "Inicializado" : movimiento.STATUS_ANTERIOR}} 
                                                            <i class="fa-solid fa-arrow-right"></i> 
                                                            {{movimiento.STATUS_NUEVO}}
                                                        </td>
                                                        <td>
                                                            Movimientos: {{formateo_moneda(movimiento.MOVIMIENTO)}}
                                                            <br>
                                                            Monto: {{formateo_moneda(movimiento.MONTO_MOVIMIENTO)}}
                                                        </td>
                                                        <td>{{movimiento.COMENTARIOS == null ? "-Sin comentarios-" : movimiento.COMENTARIOS}}</td>
                                                        <td>{{movimiento.RESUMEN == null ? "-Sin resumen-" : movimiento.RESUMEN}}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</main>