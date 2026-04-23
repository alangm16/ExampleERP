<?php
    if (!isset($_SESSION["logged_in"])) {
        //echo '<script> window.location = "./login";</script>';
    }
?>

<main>

    <!-- breadcrumb-area-start -->
    <div class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="breadcrumb-wrapper py-0">
                        <div class="breadcrumb-text">
                            <h2>Carrito</h2>
                        </div>
                        <ul class="breadcrumb-menu">
                            <li><a href="./inicio">Inicio</a></li>
                            <li><span>Carrito</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area-end -->

    <!-- Cart Area Strat-->
    <div id="vue-content">
        <section class="cart-area pt-50 pb-50">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div action="#">
                            <div class="table-content table-responsive" v-if="id_carrito && productos && productos.length > 0">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="product-thumbnail">Imagen</th>
                                            <th class="cart-product-name">Producto</th>
                                            <th class="product-price">Precio por unidad</th>
                                            <th class="text-center">Cantidad</th>
                                            <th class="text-center">Descuento</th>
                                            <th class="product-subtotal text-center">Total</th>
                                            <th class="product-remove text-center">Remover</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(producto, index) in productos" :key="producto.ID_PRODUCTO">
                                            <td class="product-thumbnail fila-carrito">
                                                <img v-if="producto.IMAGEN" :src="ruta_a_imagen(producto.IMAGEN)" class="img-fluid w-40" alt="">
                                                <img v-else src="./assets/images/no-image.png" class="img-fluid w-40" alt="">
                                            </td>
                                            <td class="product-name fila-carrito"><a href="#">{{producto.NOMBRE_PRODUCTO}}</a></td>
                                            <td class="product-price fila-carrito"><span class="amount">${{producto.PRECIO_REFERENCIA}}</span></td>
                                            <td class="text-center fila-carrito">
                                                <div class="count-custom">
                                                    <input type="number" @change="actualizar_cantidad_manualmente($event, index)" v-model="producto.CANTIDAD" >
                                                    <div class="btn-custom-count"  @click="actualizar_cantidad(index, 'dec')">-</div>
                                                    <div class="btn-custom-count" style="left: auto; right: 9px;"  @click="actualizar_cantidad(index, 'inc')">+</div>
                                                </div>
                                            </td>
                                            <td class="text-center fila-carrito">
                                                <span class="amount">
                                                           ${{ producto.DESCUENTO_TOTAL || '0.00' }}
                                                </span>
                                                <div v-if="producto.DESCUENTO_TOTAL && producto.PRECIO_REFERENCIA">
                                                    <small>({{porcentaje_descuento}}%)</small>
                                                </div>
                                            </td>
                                            <td class="product-subtotal text-center fila-carrito"><span class="amount">${{producto.TOTAL}}</span></td>
                                            <td class="product-remove text-center fila-carrito"><a><i class="fa fa-times" style="cursor: pointer;" @click="eliminar_producto(producto.ID_CARRITO, producto.ID_PRODUCTO)"></i></a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center pt-15" v-else>
                                <h1 class="h2 font-weight-bolder text-dark mb-6">¡Agrega algunos productos al carrito primero!</h1>
                                <div class="h4 text-dark-50 font-weight-normal">Aún nada por aquí, visita la  <a href="./libros" style="text-decoration: underline;">tienda.</a></div>
                            </div>
                            <div class="row" v-if="id_carrito && productos && productos.length > 0">
                                <div class="col-md-5 ml-auto text-right">
                                    <label for="tipo_pago" class="font-weight-bold mb-2">
                                        Selecciona tipo de pago:
                                    </label>
                                    <div class="select-container">
                                        <select id="tipo_pago" v-model="tipo_pago" @change="aplicar_descuento">
                                            <option value="CONTADO">Contado (Firme)</option>
                                            <option value="CREDITO">Crédito (Consignación)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4">
                                <div class="col-md-5 ml-auto">
                                    <div class="cart-page-total" v-if="id_carrito && productos && productos.length > 0">
                                        <h2>Total</h2>
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td>Subtotal</td>
                                                    <td class="text-right">${{subtotal}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Descuento</td>
                                                    <td class="text-right"> - ${{(descuento).toFixed(2)}} <span class="text-muted">({{porcentaje_descuento}}%)</span></td>
                                                </tr>
                                                <tr>
                                                    <td>Total</td>
                                                    <td class="text-right">${{(subtotal - descuento).toFixed(2)}}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-end mt-3">
                                            <!-- COMENTADO POR AHORA -->
                                            <button class="c-btn theme-btn" @click="cotizar()" :disabled="guardado" style="color:white!important; cursor: pointer;">Cotizar</button>
                                            <!-- <a class="c-btn theme-btn" @click="hacer_pedido()" v-if="tipo_cliente == null || tipo_cliente == 'pasarela de pago' " style="color:white!important; cursor: pointer;">Realizar pedido</a> -->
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
    .select-container {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    #tipo_pago {
        width: 100%;
        padding: 12px;
        border-radius: 30px;
        border: 1px solid #e0a1a0;
        background-color: #fff1f0;
        font-size: 16px;
        color: #747691;
        appearance: none;
        outline: none;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    #tipo_pago:hover {
        border-color: #e4573d;
        background-color: #fbe2df;
    }

    #tipo_pago:focus {
        border-color: #e4573d;
        box-shadow: 0 0 4px rgba(228, 87, 61, 0.5);
    }

    .select-container::after {
        content: '\25BC';
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        font-size: 18px;
        color: #747691;
        pointer-events: none;
    }

    .theme-btn {
        border: none;
    }
</style>

<!-- MODAL DE PEDIDO -->
<!-- <div class="modal fade" id="modal-preparar-pedido" tabindex="-1" aria-labelledby="extraLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content modal-center">
            <div class="modal-header">
                <h3 class="modal-title" id="">Termina tu compra</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" v-cloak style="overflow-y: auto; max-height: 700px;">
                <div class="row">
                    <div class="col-12">
                        <h4 class="modal-title" id="">Datos de contacto</h4>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="form-group">
                            <label class="d-block">
                                Nombre completo<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="datos_contacto.NOMBRE_CLIENTE" id="fullname" name="full-name">
                                Ingresa tu nombre completo
                            </span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="form-group">
                            <label class="d-block">
                                Teléfono<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="datos_contacto.TELEFONO" id="telefono" name="telefono" autocomplete="tel">
                            <span class="form-text text-muted">
                                Ingresa el número de teléfono de contacto
                            </span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="form-group">
                            <label class="d-block">
                                Correo electrónico<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="datos_contacto.EMAIL" id="email" name="correo" autocomplete="email">
                            <span class="form-text text-muted">
                                Ingresa tu correo electrónico
                            </span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="form-group">
                            <label class="d-block">
                                Forma de recepción
                            <span class="text-danger">*</span>
                            </label>
                            <select class="form-control" v-model="datos_contacto.TIPO" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una forma de intención de pago">
                                <option v-for="tipo in tipos_recepcion" :value="tipo.ID">{{ tipo.TEXTO }}</option>
                            </select>
                            <span class="form-text text-muted">
                                ¿Cómo quieres recibir tus productos?
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row mt-3 mb-1" v-if="datos_contacto.TIPO == 'ENVÍO'">
                    <div class="col-12">
                        <h4 class="modal-title mb-1" id="">Datos de envio</h4>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                                Estado<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.ESTADO">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                                Municipio<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.MUNICIPIO">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                            Colonia<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.COLONIA">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                                Calle<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.CALLE">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                                No. exterior<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.NUMERO_EXTERNO">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                                No. interior
                            </label>
                            <input class="form-control" type="text" v-model="direccion.NUMERO_INTERNO">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                            Código postal<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.CODIGO_POSTAL">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                                Entre calle (1): <span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.CALLE_1">
                            <span class="form-text text-muted">
                                Ayúdanos a ubicar mejor tu dirección
                            </span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                                Entre calle (2): <span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.CALLE_2">
                            <span class="form-text text-muted">
                                Ayúdanos a ubicar mejor tu dirección
                            </span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                                Referencias<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.REFERENCIAS">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="form-group">
                            <label class="d-block">
                                Indicaciones<span class="text-danger">*</span>
                            </label>
                            <input class="form-control" type="text" v-model="direccion.INDICACIONES">
                        </div>
                    </div>
                </div>
                <div class="row mt-3 mb-1" v-if="datos_contacto.TIPO == 'PICKUP'">
                    <div class="col-12">
                        <h4 class="modal-title mb-1" id="">Nuestras sucursales</h4>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="form-group">
                            <label class="d-block">
                                Elige la sucursal donde deseas recoger tu pedido<span class="text-danger">*</span>
                            </label>
                            <select class="form-control" v-model="sucursal_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una forma de intención de pago">
                                <option v-for="almacen in lista_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal" aria-label="Cerrar">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" v-on:click="guardar_pedido" :disabled="guardado">Comprar</button>
            </div>
        </div>
    </div>
</div> -->

<!-- MODAL DE ORDEN DE VENTA -->
<div class="modal fade" id="nodum-preparar-odv" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Detalle compra</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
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
                                                    <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegúrese de agregar productos al carrito.</h5>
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
                                    Tipo de forma de pago: contado, crédito, plazos fijos, etc.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-close btn-light-primary font-weight-bold" data-dismiss="modal"  v-on:click="pregunta_cotizacion">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" v-on:click="validacion_compra">Comprar</button>
            </div>
        </div>
    </div>
</div>
</main>
