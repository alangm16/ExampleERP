<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .order-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    .order-table th,
    .order-table td {
        padding: 12px;
        text-align: left;
        border: none;
        background-color: white;
    }

    .order-table th {
        font-weight: bold;
        font-size: 18px;
    }

    .order-table tbody td {
        font-size: 16px;
    }

    .order-table tfoot td,
    .order-table tfoot th {
        font-size: 16px;
        text-align: left;
    }

    @media (max-width: 767px) {
        .order-table {
            font-size: 14px;
        }

        .order-table th,
        .order-table td {
            padding: 8px;
        }

        .order-table tbody td {
            font-size: 14px;
        }

        .order-table tfoot td,
        .order-table tfoot th {
            font-size: 14px;
        }

        .order-table thead {
            display: none;
        }

        .order-table tbody tr {
            display: block;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .order-table tbody td {
            display: block;
            text-align: right;
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .order-table tbody td::before {
            content: attr(data-label);
            float: left;
            font-weight: bold;
            text-transform: uppercase;
        }

        .order-table tfoot tr {
            display: block;
            text-align: right;
        }

        .order-table tfoot td {
            display: block;
            padding: 12px;
        }
    }

    .order-table tbody td.price {
        text-align: right;
    }

    .order-table tfoot .total td {
        font-size: 14px;
    }

    .order-table tbody th[colspan="2"] {
        background-color: #f0f8ff;
        padding-top: 20px;
        border-bottom: 2px solid #ccc;
    }

    .order-table tbody th[colspan="2"].datos-envio {
        background-color: #f5f5dc;
        padding-top: 20px;
        border-bottom: 2px solid #ccc;
    }
</style>

<!-- Start of Main -->
<main class="main order">
    <!-- Start Bradcaump area -->
    <div class="ht__bradcaump__area bg-image--3">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">Pago fallido</h2>
                        <nav class="bradcaump-content">
                            <a class="breadcrumb_item" href="./inicio">Inicio</a>
                            <span class="brd-separetor">/</span>
                            <span class="breadcrumb_item active">Pago Fallido</span>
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
                <i class="fas fa-times-circle"></i>
                Tu pago fue rechazado. ¡Lamentamos los inconvenientes!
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
                    <strong>${{(total)}}</strong>
                </li>
                <li>
                    <label>Método de pago</label>
                    <strong>Mercado Pago</strong>
                </li>
            </ul>
            <!-- End of Order View -->

            <!-- Tabla de detalles del pedido -->
            <div class="order-details-wrapper mb-5">
                <h4 class="title text-uppercase ls-25 mb-5">Detalles del pedido</h4>
                <div class="table-wrapper">
                    <table class="order-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th class="text-dark" style="padding: 10px; text-align: left;">Producto</th>
                                <th class="text-dark" style="padding: 10px; text-align: right;">Precio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="producto in productos_carrito">
                                <td style="padding: 10px; text-align: left;" data-label="Producto">
                                    <a :href="'./producto/'+ producto.ID_PRODUCTO" target="_blank">{{producto.NOMBRE_PRODUCTO}}</a>&nbsp;
                                    <strong>x {{producto.CANTIDAD}}</strong>
                                </td>
                                <td style="padding: 10px; text-align: right;" data-label="Precio">
                                    ${{(producto.PRECIO_REFERENCIA * producto.CANTIDAD)}}
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <!-- Subtotal -->
                            <tr>
                                <th style="padding: 10px; text-align: left;">Subtotal:</th>
                                <td style="padding: 10px; text-align: right;">${{(subtotal)}}</td>
                            </tr>
                            <!-- Envío -->
                            <tr>
                                <th style="padding: 10px; text-align: left;">Envío:</th>
                                <td style="padding: 10px; text-align: right;">${{costo_envio}}</td>
                            </tr>
                            <!-- Total -->
                            <tr class="total">
                                <th style="padding: 10px; text-align: left;">Total:</th>
                                <td style="padding: 10px; text-align: right; font-size: 14px;">${{(total)}}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Tabla de detalles de envío -->
            <div class="order-details-wrapper mb-5">
                <h4 class="title text-uppercase ls-25 mb-5">Detalles de envío</h4>
                <div class="table-wrapper">
                    <table class="order-table" style="width: 100%; border-collapse: collapse;">
                        <tbody>
                            <!-- Datos de Almacén (si existen) -->
                            <template v-if="direccion_comprador.NOMBRE_ALMACEN && direccion_comprador.DIRECCION_ALMACEN && direccion_comprador.TIPO_ALMACEN">
                                <tr>
                                    <th colspan="2" style="padding: 10px; background-color: #f0f8ff; border-bottom: 2px solid #ccc; text-align: left;">
                                        Datos de Almacén
                                    </th>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Nombre del almacén:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">{{ direccion_comprador.NOMBRE_ALMACEN }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Dirección del almacén:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">{{ direccion_comprador.DIRECCION_ALMACEN }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Tipo de almacén:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">{{ direccion_comprador.TIPO_ALMACEN }}</td>
                                </tr>
                            </template>

                            <!-- Datos del Envío (si existen) -->
                            <template v-if="direccion_comprador.CALLE && direccion_comprador.NUMERO_EXTERNO">
                                <tr>
                                    <th colspan="2" style="padding: 10px; background-color: #f5f5dc; border-bottom: 2px solid #ccc; text-align: left;">
                                        Datos del Envío
                                    </th>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Nombre:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">{{ info_comprador.NOMBRE }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Dirección:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">
                                        {{ direccion_comprador.CALLE }} {{ direccion_comprador.NUMERO_EXTERNO }} {{ direccion_comprador.NUMERO_INTERNO }}
                                    </td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Colonia:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">{{ direccion_comprador.COLONIA }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Municipio/Estado:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">{{ direccion_comprador.MUNICIPIO }}, {{ direccion_comprador.ESTADO }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Código Postal:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">{{ direccion_comprador.CODIGO_POSTAL }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Teléfono:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">{{ info_comprador.TELEFONO }}</td>
                                </tr>
                                <tr>
                                    <th style="padding: 10px; text-align: left; width: 30%;">Correo:</th>
                                    <td style="padding: 10px; text-align: left; width: 70%;">{{ info_comprador.EMAIL }}</td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- End of Account Address -->

            <a href="./inicio" class="btn btn-dark btn-rounded btn-icon-left btn-shopping mr-auto" style="color: white;">
                <i class="fa fa-store"></i>Regresar a la tienda
            </a>
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->