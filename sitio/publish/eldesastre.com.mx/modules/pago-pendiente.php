<!-- Start of Main -->
<main class="main order">
    <!-- Start Bradcaump area -->
    <div class="ht__bradcaump__area bg-image--3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">Pago pendiente</h2>
                        <nav class="bradcaump-content">
                            <a class="breadcrumb_item" href="./inicio">Inicio</a>
                            <span class="brd-separetor">/</span>
                            <span class="breadcrumb_item active">Pago Pendiente</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Bradcaump area -->

    <!-- Start of PageContent -->
    <div class="page-content mb-10 pb-2" id="vue-content">
        <div class="container">
            <div class="order-success text-center font-weight-bolder text-dark mt-8">
                <i class="fas fa-clock"></i>
                Tu pago está siendo procesado. ¡Te notificaremos cuando esté listo!
            </div>
            <!-- End of Order Success -->

            <ul class="order-view list-style-none">
                <li>
                    <label>Número de pedido</label>
                    <strong>{{id_orden}}</strong>
                </li>
                <li>
                    <label>Fecha</label>
                    <strong>{{formatear_fecha(info_comprador.FECHA)}}</strong>
                </li>
                <li>
                    <label>Total</label>
                    <strong>{{global_numero_a_moneda_mxn(total)}}</strong>
                </li>
                <li>
                    <label>Método de pago</label>
                    <strong>Mercado Pago</strong>
                </li>
            </ul>
            <!-- End of Order View -->

            <div class="order-details-wrapper mb-5">
                <h4 class="title text-uppercase ls-25 mb-5">Detalles del pedido</h4>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th class="text-dark">Producto</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="producto in productos_carrito">
                            <td>
                                <a :href="'./producto/'+ producto.ID_PRODUCTO" target="_blank">{{producto.NOMBRE_PRODUCTO}}</a>&nbsp;<strong>x {{producto.CANTIDAD}}</strong>
                            </td>
                            <td>{{global_numero_a_moneda_mxn(parseFloat(producto.PRECIO_REFERENCIA) * parseFloat(producto.CANTIDAD))}}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Subtotal:</th>
                            <td>{{global_numero_a_moneda_mxn(subtotal)}}</td>
                        </tr>
                        <tr>
                            <th>Envío:</th>
                            <td>{{global_numero_a_moneda_mxn(costo_envio)}}</td>
                        </tr>
                        <tr class="total">
                            <th class="border-no">Total:</th>
                            <td class="border-no">{{global_numero_a_moneda_mxn(total)}}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- START of Account Address -->
            <div class="order-details-wrapper mb-5">
                <h4 class="title text-uppercase ls-25 mb-5">Detalles de envío</h4>
                <table class="table order-table">
                    <tbody>
                        <template v-if="direccion_comprador.CALLE && direccion_comprador.NUMERO_EXTERNO && direccion_comprador.MUNICIPIO">
                            <!-- Dirección normal -->
                            <tr>
                                <th>Nombre</th>
                                <td>{{ info_comprador.NOMBRE }}</td>
                            </tr>
                            <tr>
                                <th>Dirección</th>
                                <td>{{ direccion_comprador.CALLE }} {{ direccion_comprador.NUMERO_EXTERNO }} {{ direccion_comprador.NUMERO_INTERNO }}</td>
                            </tr>
                            <tr>
                                <th>Colonia</th>
                                <td>{{ direccion_comprador.COLONIA }}</td>
                            </tr>
                            <tr>
                                <th>Municipio/Estado</th>
                                <td>{{ direccion_comprador.MUNICIPIO }}, {{ direccion_comprador.ESTADO }}</td>
                            </tr>
                            <tr>
                                <th>Código Postal</th>
                                <td>{{ direccion_comprador.CODIGO_POSTAL }}</td>
                            </tr>
                            <tr>
                                <th>Teléfono</th>
                                <td>{{ info_comprador.TELEFONO }}</td>
                            </tr>
                            <tr>
                                <th>Correo</th>
                                <td>{{ info_comprador.EMAIL }}</td>
                            </tr>
                        </template>
                        <template v-else-if="direccion_comprador.NOMBRE_ALMACEN && direccion_comprador.DIRECCION_ALMACEN && direccion_comprador.TIPO_ALMACEN">
                            <!-- Dirección del almacén -->
                            <tr>
                                <th>Nombre del almacén</th>
                                <td>{{ direccion_comprador.NOMBRE_ALMACEN }}</td>
                            </tr>
                            <tr>
                                <th>Dirección del almacén</th>
                                <td>{{ direccion_comprador.DIRECCION_ALMACEN }}</td>
                            </tr>
                            <tr>
                                <th>Tipo de almacén</th>
                                <td>{{ direccion_comprador.TIPO_ALMACEN }}</td>
                            </tr>
                        </template>
                        <template v-else>
                            <!-- Información no disponible -->
                            <tr>
                                <th colspan="2">No se encontraron detalles de envío o del almacén.</th>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <!-- End of Account Address -->
            <a href="./libreria/" class="btn btn-dark btn-rounded btn-icon-left btn-shopping mr-auto" style="color: white;">
                <i class="fa fa-store"></i>Regresar a la tienda
            </a>
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->
