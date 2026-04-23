<?php
    if (!isset($_SESSION["logged_in"])) {
        echo '<script> window.location = "./login";</script>';
    }
?>

<main>

<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>

    <!-- breadcrumb-area-start -->
    <div class="breadcrumb-area pt-60 pb-70">
        <div class="container">
            <div class="js-slick-carousel u-slick">
                <div class="js-slide">
                    <div class="col-xl-12">
                        <div class="breadcrumb-wrapper pt-5" data-scs-animation-in="fadeInUp" data-scs-animation-delay="200" style="height: 180px; width:450px;">
                            <div class="breadcrumb-text">
                                <h2 style="font-size: 3rem;">Carrito</h2>
                            </div>
                            <ul class="breadcrumb-menu mb-2" data-scs-animation-in="fadeInUp" data-scs-animation-delay="500">
                                <li><a href="index.html">Inicio</a></li>
                                <li><span>Carrito</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area-end -->
    <!-- Cart Area Strat-->
    <div id="vue-content">
        <section class="cart-area pt-100 pb-100">
            <!-- Boton de subir excel-->
            <div class="d-flex flex-column align-items-end"> <!-- Alinea todo a la derecha -->
                <span style="margin-right: 18%;"> <!-- Ajusta el margen según necesites -->
                    Recuerda incluir las columnas <b>CODIGO_BARRA</b> y <b>CANTIDAD</b> en ese orden.
                </span>
                <label class="c-btn theme-btn btn-file-wrapper" style="margin-right: 18%;" data-toggle="tooltip" data-placement="top" data-original-title="Clic aquí para subir tu archivo">
                    <i class="fas fa-file-upload icon-lg mr-2"></i> 
                    Subir archivo de Excel  
                    <input type="file" id="archivoExcel" accept=".xls,.xlsx" @change="subir_archivo($event)">
                </label>
            </div>

            <!--  <a @click="abrir_modal_wizard()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Clic aquí para subir tu archivo"> <i class="fas fa-file-upload icon-lg"></i> Cargar archivo</a> -->
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div action="#">
                            <div class="table-content table-responsive" v-if="id_carrito && productos && productos.length > 0">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="product-thumbnail text-primary-blue-ultra">Imagen</th>
                                            <th class="cart-product-name text-primary-blue-ultra">Producto</th>
                                            <th class="product-price text-primary-blue-ultra">Precio por unidad</th>
                                            <th class=" text-primary-blue-ultra">Cantidad</th>
                                            <th class="product-subtotal text-primary-blue-ultra">Total</th>
                                            <th class="product-remove text-primary-blue-ultra">Remover</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(producto, index) in productos">
                                            <td class="product-thumbnail">
                                                <a href="#">
                                                    <img v-if="producto.IMAGEN" :src="ruta_a_imagen(producto.IMAGEN)" alt="">
                                                    <img v-else src="<?php echo $ref_rel;?>assets/img/no-image/no-image-available.png" alt="">
                                                </a>
                                            </td>
                                            <td class="product-name text-primary-blue-ultra"><a href="#">{{producto.NOMBRE_PRODUCTO}}</a></td>
                                            <td class="product-price text-primary-blue-ultra"><span class="amount">${{producto.PRECIO_REFERENCIA}}</span></td>
                                            <td class="">
                                                <div class="count-custom">
                                                    <input type="number" @change="actualizar_cantidad_manualmente($event, index)" v-model="producto.CANTIDAD" >
                                                    <div class="btn-custom-count"  @click="actualizar_cantidad(index, 'dec')">-</div>
                                                    <div class="btn-custom-count" style="left: auto; right: 9px;"  @click="actualizar_cantidad(index, 'inc')">+</div>
                                                </div>
                                            </td>
                                            <td class="product-subtotal text-primary-blue-ultra"><span class="amount">{{parseFloat(producto.TOTAL).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}}</span></td>
                                            <td class="product-remove text-primary-red-ultra"><a><i class="fa fa-times" style="cursor: pointer; font-size: 2rem;" @click="eliminar_producto(producto.ID_CARRITO, producto.ID_PRODUCTO)"></i></a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center pt-15" v-else>
                                <h1 class="h2 font-weight-bolder text-dark mb-6">¡Agrega algunos productos al carrito primero!</h1>
                                <div class="h4 text-dark-50 font-weight-normal">Aún nada por aquí, visita la  <a href="./tienda" style="text-decoration: underline;">tienda</a></div>
                            </div>
                            <!--div class="row">
                                <div class="col-12">
                                    <div class="coupon-all">
                                        <div class="coupon">
                                            <input id="coupon_code" class="input-text" name="coupon_code" value="" placeholder="Código de cupón" type="text">
                                            <button class="c-btn theme-btn-2" name="apply_coupon" type="submit">Aplicar cupón</button>
                                        </div>
                                        <div class="coupon2">
                                            <input class="c-btn theme-btn" v-if="id_carrito" value="GUARDAR PARA DESPUÉS" @click="actualizar_carrito()">
                                        </div>
                                        <div class="coupon2">
                                            <input class="c-btn theme-btn" v-if="id_carrito" value="ELIMINAR CARRITO" @click="eliminar_carrito()">
                                        </div>
                                    </div>
                                </div>
                            </div-->
                            <div class="row">
                                <div class="col-9"></div>
                                <div class="col-3">
                                    <div class="mt-5 text-center" v-if="id_carrito && productos && productos.length > 0">
                                        <h4 class="text-primary-blue-ultra text-center">Total <span class="amount text-primary-red-ultra">{{parseFloat(subtotal).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}}</span></h4>
                                        <!-- <a class="c-btn theme-btn mt-3 w-100 mx-2" @click="cotizar" style="color:white!important;">Solicitar cotización</a> -->
                                        <a class="c-btn theme-btn mt-10" @click="comprar" style="color:white!important;">Comprar ahora</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div> 
    <!-- Cart Area End-->
<style>
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number] {
        -moz-appearance: textfield;
        appearance: input;
    }

    .count-custom input {
        height: 55px;
        width: 165px;
        border: 0;
        text-align: center;
        -moz-appearance: none;
        appearance: none;
        background: #fff1f0;
        border-radius: 30px;
        font-weight: 500;
        color: #747691;
        font-size: 16px;
    }

    .count-custom .btn-custom-count:hover {
        background: #e4573d;
        color: #ffffff;
    }

    .count-custom {
        position: relative;
        display: inline-block;
    }

    .btn-custom-count {
        position: absolute;
        top: 8px;
        left: 9px;
        font-size: 20px;
        color: #c4bedd;
        cursor: pointer;
        line-height: 1;
        width: 40px;
        height: 40px;
        background: #ffffff;
        font-size: 16px;
        text-align: center;
        line-height: 40px;
        font-weight: 500;
        border-radius: 50%;
        transition: 0.3s;
        border: none;
    }
    /*  Boton de subir excel*/
    .btn-file-wrapper {
            position: relative;
            display: inline-block;
            cursor: pointer;
            margin-left: 9%;
            margin-bottom: 2%;
        }

        .btn-file-wrapper input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .btn-custom-count:hover {
        background: #e4573d; !important
        color: #ffffff; !important
        }

        .txt-excel{
        margin-left: 9%;
        }
</style>

<!-- MODAL DE ORDEN DE VENTA -->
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
                                                    <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de agregar productos al carrito</h5>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-6"> 
                            <!-- <div class="form-group">
                                <label class="d-block">
                                    Elige una forma de pago<span class="text-danger">*</span>
                                </label>
                                <select class="form-control" v-model="cuenta_elegida" :value="tipo_pago" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una forma de intención de pago" >
                                    <option v-for="cuenta in lista_tipos_cuentas" :value="cuenta.ID">{{ cuenta.ID }} - {{ cuenta.NOMBRE }}</option>
                                </select>
                                <span class="form-text text-muted">
                                    Tipo de forma de pago, contado, crédito, plazos fijos, etc...
                                </span>
                            </div> -->
                            <div class="form-group">
                                <label class="d-block">
                                    Forma de pago<span class="text-danger">*</span>
                                </label>
                                <!-- Campo de entrada fijo y deshabilitado para mostrar tipo_pago -->
                                <input type="text" class="form-control" :value="tipo_pago" disabled />

                                <!-- <span class="form-text text-muted">
                                    Tipo de forma de pago: contado, crédito, plazos fijos, etc...
                                </span> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"  v-on:click="preunta_cotizacion">Cerrar</button> -->
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" v-on:click="validacion_compra">Comprar</button>
            </div>
        </div>
    </div>
</div>
