<style>
    .apexcharts-title-text {
        font-weight: 600 !important;
    }
</style>

<div class="d-flex flex-column-fluid py-0" style="margin-top: -4vh;">
    <!--begin::Container-->
    <div class="container-fluid" id=vue-app-nodum-cotizaciones>
        <!--begin::Profile 2-->
        <div class="d-flex flex-row">
            <!--begin::Aside-->
            <div id="vue-left-column" class="card card-custom card-body offcanvas-mobile w-300px w-xl-350px flex-row-auto">
                <div class="flex-grow-1">
                    <div class="symbol symbol-60 symbol-circle symbol-xl-90 d-flex justify-content-center"></div>
                    <h1 class="text-dark text-center mt-3">{{orden_venta.FOLIO_COTIZACION}}</h1>
                    <div class="d-flex align-self-center justify-content-center align-items-center">
                        <div class="label label-light-success label-inline font-weight-bold label-lg">COTIZACION</div>
                    </div>
                    <hr>
                    <p><b>Autorizó: </b>{{orden_venta.AUTORIZO}}
                    </p>
                    <p><b>Almacén: </b>{{orden_venta.ALMACEN ? orden_venta.ALMACEN : 'No asignado'}}
                    </p>
                    <p><b>STATUS: </b>{{orden_venta.STATUS}}
                    </p>
                    <hr>
                    <h5 class="text-center">Cliente</h5>
                    <p><b>Cliente: </b>{{cliente.NOMBRE}}
                    </p>
                    <p><b>Dirección: </b>{{cliente.DIRECCION}}
                    </p>
                    <p><b>Email: </b>{{cliente.EMAIL}}
                    </p>
                    <p><b>Teléfono: </b>{{cliente.TELEFONO_1}}
                    </p>
                    <hr>
                </div>
                <div class="mt-2">
                    <div class="text-gray font-weight-light mb-0">
                        <p class="mb-0">Fecha: {{orden_venta.FECHA_CREACION}}</p>
                        <p><b>Total: {{total.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}}</b>
                        </p>
                    </div>
                </div>
                <div class="card-toolbar d-flex justify-content-center mt-3"><button data-toggle="tooltip" data-placement="right" data-original-title="Imprimir cotización" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" @click="mostrar_cotizacion()">Imprimir</button></div>
            </div>
            <!--end::Aside-->

            <!--begin::Content-->
            <div class="flex-row-fluid ml-lg-8">
                <div class="card card-custom gutter-b">
                    <!--begin::Header-->
                    <div class="card-header card-header-tabs-line">
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" data-toggle="tab" href="#view_tab_movimientos">
                                        <span class="nav-text">Productos</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="card-body px-0">
                        <div class="tab-content" style="max-height: 70vh!important;">
                            <div id="view_tab_movimientos" role="tabpanel" class="tab-pane active">
                                <div class="container-fluid my-auto">
                                    <table id="datatable-productos" class="table table-separate table-head-custom table-checkable">
                                        <thead class="bg-white" style="top: 95px;">
                                            <tr>
                                                <th style="width: 17% !important;">PRODUCTO</th>
                                                <th style="width: 15% !important;">PROOVEDOR</th>
                                                <th style="width: 15% !important;">CANTIDAD</th>
                                                <th style="width: 15% !important;">PRECIO</th>
                                                <th style="width: 15% !important;">DESCUENTO</th>
                                                <th style="width: 15% !important;">SUBTOTAL</th>
                                            </tr>
                                        </thead>
                                    </table>
                                    <div data-scroll="true" class="scrollable-card-perfil-view scroll ps ps--active-y" style="height: 45vh !important; max-height: 45vh !important; overflow: hidden;">
                                        <table id="datatable-productos" class="table table-separate table-head-custom table-checkable">
                                            <tbody>
                                                <tr role="row" class="odd" v-for="(producto, index) in productos">
                                                    <td style="width: 17% !important;">
                                                        <p class="font-weight-bold font-size-lg">
                                                            {{producto.NOMBRE_PRODUCTO}}
                                                        </p> <span class="form-text text-muted">SKU: {{producto.SKU}}</span>
                                                    </td>
                                                    <td style="width: 15% !important;">
                                                        {{producto.PROVEEDOR}}
                                                    </td>
                                                    <td style="width: 15% !important;">
                                                        {{producto.CANTIDAD}}
                                                    </td>
                                                    <td style="width: 15% !important;">
                                                        {{producto.PRECIO_VENTA}}
                                                    </td>
                                                    <td style="width: 15% !important;">
                                                        <div v-if="producto.DESCUENTO_EFECTIVO != 0 && producto.DESCUENTO_EFECTIVO != null">
                                                            Efectivo: $ {{ producto.DESCUENTO_EFECTIVO }}<br>
                                                        </div>
                                                        <div v-if="producto.DESCUENTO_PORCENTUAL != 0 && producto.DESCUENTO_PORCENTUAL != null">
                                                            Porcentual: {{ producto.DESCUENTO_PORCENTUAL }}%
                                                        </div>
                                                        <div v-else>
                                                            <span class="form-text text-muted"> No aplica </span>
                                                        </div>
                                                    </td>
                                                    <td style="width: 15% !important;">
                                                        {{ (producto.PRECIO_VENTA * producto.CANTIDAD - producto.DESCUENTO_EFECTIVO)  }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="ps__rail-x" style="left: 0px; bottom: -50px;">
                                            <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                                        </div>
                                        <div class="ps__rail-y" style="top: 50px; right: 0px; height: 249px;">
                                            <div class="ps__thumb-y" tabindex="0" style="top: 25px; height: 124px;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Body-->
                </div>
            </div>
        </div>
        <div class="modal fade" id="nodum-imprimir-orden-venta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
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
    </div>
</div>

<script>
    var global_id_cotizacion = '<?= $_POST['id_cotizacion'] ?? '' ?>';
</script>