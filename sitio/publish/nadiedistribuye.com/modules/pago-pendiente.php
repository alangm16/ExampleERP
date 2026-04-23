<style>
    .order-pending {
        font-size: 24px;
        color: #ffc107;
        margin-top: 30px;
        margin-bottom: 30px;
    }

	.realizar-pago {
        display: flex;
        justify-content: space-evenly;
        margin-top: 20px;
    }

    .order-view {
        list-style: none;
        padding: 0;
        margin-bottom: 30px;
    }

    .order-view li {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .order-view label {
        font-weight: bold;
    }

    .order-details-wrapper {
        margin-bottom: 30px;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
    }

    .order-table th,
    .order-table td {
        padding: 15px;
        border: 1px solid #ebebeb;
    }

    .order-table th {
        background-color: #f5f5f5;
    }

    .btn-shopping {
        margin-top: 20px;
    }
</style>

<head>
    <script src="pago-pendiente.js"></script>
</head>

<main>
    <!-- breadcrumb-area-start -->
    <div class="breadcrumb">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="breadcrumb-wrapper py-0">
                        <div class="breadcrumb-text">
                            <h2>Pendiente</h2>
                        </div>
                        <ul class="breadcrumb-menu">
                            <li><a href="./inicio">Inicio</a></li>
                            <li><span>Pago pendiente</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area-end -->

    <!-- Page Content -->
    <div id="vue-content">
        <section class="cart-area pt-0 pb-50">
            <div class="container">
                <!-- Mensaje de pago pendiente -->
                <div class="order-pending text-center font-weight-bolder text-dark mt-8 pb-4">
                    <i class="fas fa-clock"></i>
                    Tu pago está siendo procesado. ¡Te notificaremos cuando esté listo!
                </div>

                <!-- Resumen del pedido -->
                <ul class="order-view list-style-none">
                    <li>
                        <label>Número de pedido</label>
                        <strong>{{ id_orden }}</strong>
                    </li>
                    <li>
                        <label>Fecha</label>
                        <strong>{{ formatear_fecha(info_comprador.FECHA) }}</strong>
                    </li>
                    <li>
                        <label>Total</label>
                        <strong>${{ subtotal.toFixed(2) }}</strong>
                    </li>
                    <li>
                        <label>Método de pago</label>
                        <strong>Mercado Pago</strong>
                    </li>
                </ul>

                <!-- Detalles del pedido -->
                <div class="order-details-wrapper mb-5">
                    <h4 class="title text-uppercase ls-25 mb-5">Detalles del pedido</h4>
                    <table class="table order-table">
                        <thead>
                            <tr>
                                <th class="text-dark">Producto</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="producto in productos_carrito">
                                <td>
                                    <a :href="'./producto/'+ producto.ID_PRODUCTO" target="_blank">{{ producto.NOMBRE_PRODUCTO }}</a>&nbsp;<strong>x {{ producto.CANTIDAD }}</strong>
                                </td>
                                <td class="text-right">${{ (producto.PRECIO_REFERENCIA * producto.CANTIDAD).toFixed(2) }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Subtotal:</th>
                                <td class="text-right">${{ subtotal.toFixed(2) }}</td>
                            </tr>
                            <tr>
                                <th>Envío:</th>
                                <td class="text-right">${{ costoEnvio.toFixed(2) }}</td>
                            </tr>
                            <tr class="total">
                                <th>Total:</th>
                                <td class="text-right">${{ (subtotal + costoEnvio).toFixed(2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Detalles de envío -->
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

                <!-- Botón para regresar a la tienda -->
                <div class="realizar-pago text-center">
                    <a href="./libros" class="c-btn theme-btn" style="color:white!important; cursor: pointer;">
                        Regresar a la tienda
                    </a>
                </div>
            </div>
        </section>
    </div>
</main>
