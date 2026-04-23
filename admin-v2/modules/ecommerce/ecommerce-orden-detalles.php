<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null; </script>' ?>
<?php
setlocale(LC_MONETARY, 'es_MX');
?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();"
                    class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
                    data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Ecommerce: detalles de orden
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                <!--begin::Card header-->
                <!-- <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                </div> -->
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body p-0">
                    <!-- begin: Invoice-->
                    <!-- begin: Invoice header-->
                    <div class="row justify-content-center pt-8 px-8 pt-md-10 px-md-0">
                        <div class="col-md-11">
                            <div class="d-flex justify-content-between pb-2 flex-column flex-md-row">
                                <div class="mb-10 d-flex flex-column">
                                    <h4 class="d-block display-5 font-weight-boldest">Órden de compra</h4>
                                    <span class="d-block text-dark-50 font-weight-bold">Referencia: orden-{{orden.ID}}
                                    </span>
                                </div>
                                <div class="d-flex flex-column align-items-md-end px-0">
                                    <span class="d-flex flex-column align-items-md-end opacity-70">
                                        <span class="mb-3">{{orden.FECHA_CREACION}}</span>
                                        <span class="label label-lg label-primary label-inline">{{orden.STATUS}}</span>
                                    </span>
                                </div>
                            </div>
                            <div class="border-bottom w-100"></div>
                            <div class="d-flex justify-content-between pt-6">
                                <div class="d-flex flex-column flex-root">
                                    <span class="font-weight-bolder mb-2 font-size-h6">A nombre de</span>
                                    <span class="opacity-70">
                                        <ul class="px-0 list-unstyled font-size-lg">
                                            <li>{{orden.NOMBRE + ' ' + orden.APELLIDOS}}</li>
                                            <li>{{orden.EMAIL}}</li>
                                            <li>{{orden.TELEFONO}}</li>
                                        </ul>
                                    </span>
                                </div>
                                <div v-if="recoger_tienda == 1" class="d-flex flex-column flex-root">
                                    <span class="font-weight-bolder mb-2 font-size-h6">Recoger en tienda</span>
                                </div>
                                <div v-else class="d-flex flex-column flex-root">
                                    <span class="font-weight-bolder mb-2 font-size-h6">Enviar a:</span>
                                    <span class="opacity-70">
                                        <ul class="px-0 list-unstyled font-size-lg">
                                            <li>Calle: {{orden.CALLE}}</li>
                                            <li>No. {{orden.NUM_EXTERIOR + ' '}} {{orden.NUM_INTERIOR ?
                                                orden.NUM_INTERIOR : '' }}</li>
                                            <li>{{orden.MUNICIPIO + ' ' + orden.ESTADO}}</li>
                                            <li>{{orden.CODIGO_POSTAL}}</li>
                                            <li>{{orden.PAIS}}</li>
                                        </ul>
                                    </span>
                                </div>
                                <div class="d-flex flex-column flex-root">
                                    <span class="font-weight-bolder mb-2 font-size-h6">Notas de cliente</span>
                                    <span class="opacity-70">
                                        <ul class="px-0 list-unstyled font-size-lg">
                                            <li>{{orden.NOTAS_CLIENTE}}</li>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between pt-6" v-if="datos_facturacion.NOMBRE !== ''">
                                <div class="d-flex flex-column flex-root">
                                    <span class="font-weight-bolder mb-2 font-size-h6">Datos de Facturación</span>
                                    <span class="opacity-70">
                                        <ul class="px-0 list-unstyled font-size-lg">
                                            <li>{{datos_facturacion.NOMBRE}}</li>
                                            <li>{{datos_facturacion.RFC}}</li>
                                            <li>{{datos_facturacion.PERSONA}}</li>
                                            <li>{{datos_facturacion.DIRECCION}}</li>
                                            <li>{{datos_facturacion.CP}}</li>
                                            <li>{{datos_facturacion.CORREO}}</li>
                                            <li>{{datos_facturacion.REGIMEN}}</li>
                                            <li>{{datos_facturacion.CFDI}}</li>
                                        </ul>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end: Invoice header-->
                    <!-- begin: Invoice body-->
                    <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0">
                        <div class="col-md-11">
                            <div class="table-responsive">
                                <table class="table table-stripe">
                                    <thead>
                                        <tr class="font-size-lg">
                                            <th class="pl-0 font-weight-bold text-muted text-uppercase">#</th>
                                            <th class="text-left font-weight-bold text-muted text-uppercase">Producto
                                            </th>
                                            <th class="text-right font-weight-bold text-muted text-uppercase">Cantidad
                                            </th>
                                            <th class="text-right pr-0 font-weight-bold text-muted text-uppercase">
                                                Precio</th>
                                            <th class="text-right pr-0 font-weight-bold text-muted text-uppercase">Total
                                            </th>
                                            <th v-if="mostrarOpciones"
                                                class="text-right pr-0 font-weight-bold text-muted text-uppercase">
                                                Opciones</th>
                                        </tr>
                                    </thead>
                                    <tbody style="border-bottom: 1px solid #EBEDF3">
                                        <tr v-for="(producto, key) in productos"
                                            class="font-weight-boldest font-size-lg">
                                            <td class="py-4 align-middle">{{key + 1}}</td>
                                            <td class="py-4 align-middle">{{producto.NOMBRE}}</td>
                                            <td v-if="producto.PRODUCTO_STATUS === 'enexistencia' || !producto.PRODUCTO_STATUS || producto.stockConfirmado == -1"
                                                class="text-right py-4 align-middle">{{producto.CANTIDAD}}</td>
                                            <td v-if="producto.PRODUCTO_STATUS === 'stocklimitado' && producto.stockConfirmado != -1"
                                                class="text-right py-4 align-middle">Original: <s
                                                    style=" padding-right: 15px"> {{producto.CANTIDAD}} </s>Nueva:
                                                {{producto.stockConfirmado}}</td>
                                            <td v-if="producto.PRODUCTO_STATUS === 'agotado'" class="text-right py-4 align-middle">Agotado 
                                                <!-- <s style=" padding-right: 15px"> {{producto.CANTIDAD}} </s> -->
                                                <!-- Nueva: {{producto.stockConfirmado}} -->
                                            </td>
                                            <td class="pr-0 py-4 text-right align-middle">
                                                ${{formatear_numero(producto.PRECIO)}}</td>
                                            <td v-if="producto.PRODUCTO_STATUS === 'stocklimitado'"
                                                class="text-primary pr-0 py-3 text-right align-middle">
                                                ${{formatear_numero(producto.stockConfirmado * producto.PRECIO)}}</td>
                                            <td v-else-if="producto.PRODUCTO_STATUS === 'agotado'"
                                                class="text-primary pr-0 py-3 text-right align-middle">
                                                $ 0</td>
                                            <td v-else class="text-primary pr-0 py-3 text-right align-middle">
                                                ${{formatear_numero(producto.CANTIDAD * producto.PRECIO)}}</td>
                                            <td v-if="mostrarOpciones"
                                                class="text-primary pr-0 py-3 text-right align-middle">
                                                <select class="form-control" v-model="producto.PRODUCTO_STATUS"
                                                    @change="mostrarModalStocklimitado(producto)">
                                                    <option value="" disabled selected>Seleccionar</option>
                                                    <option value="enexistencia">En existencia</option>
                                                    <option value="agotado">Agotado</option>
                                                    <option value="stocklimitado">Stock limitado</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Modal para stocklimitado -->
                            <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <form>
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Stock limitado
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- Display and modify the selectedProducto.stockConfirmado here -->
                                                <form>
                                                    <div class="form-group">
                                                        <label for="stockConfirmado">Ingrese una cantidad no mayor a la
                                                            de la orden</label>
                                                        <input type="number" class="form-control" id="stockConfirmado"
                                                            v-model="stockConfirmado" min="1"
                                                            :max="productoModal ? productoModal.CANTIDAD : 1">
                                                    </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Cerrar</button>
                                                <button type="submit" class="btn btn-primary"
                                                    @click="guardarStocklimitado(stockConfirmado)">Confirmar</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- Fin del modal para stocklimitado -->
                            <div class="d-flex justify-content-end">
                                <div class="col-md-4">
                                    <p class="lead">Resumen de pago</p>
                                    <div class="table-responsive">
                                        <table class="table" style="border-bottom: 1px solid #EBEDF3">
                                            <tbody class="font-size-lg">
                                                <tr>
                                                    <td>Subtotal</td>
                                                    <td class="text-right">$ {{formatear_numero(subtotal)}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Descuento ({{cupon_aplicado.CUPON ? cupon_aplicado.CUPON : ''}})
                                                    </td>
                                                    <td class="text-right">- $ {{formatear_numero(descuento)}}</td>
                                                </tr>
                                                <tr v-for="costo in costos_extra">
                                                    <td>{{costo.CONCEPTO}}</td>
                                                    <td class="text-right">$ {{formatear_numero(costo.VALUE)}}</td>
                                                </tr>
                                                <tr v-if="costos_envio != null">
                                                    <td>Envio {{costos_envio.TIPO_ENVIO}}</td>
                                                    <td class="text-right">$
                                                        {{formatear_numero(costos_envio.COSTO_ENVIO)}}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-bold-800">Total</td>
                                                    <td class="text-bold-800 text-right"> ${{formatear_numero(total)}}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <div class="col-md-4">
                                    <div v-if="orden.STATUS !== 'entregada' && orden.STATUS !== 'cancelada'"
                                        class="text-right">
                                        <button type="button" class="btn btn-danger" id="btnCancelar"
                                            @click="open_modal_cancelar_orden();">Cancelar</button>
                                        <button type="button" class="btn btn-primary" id="btnCambiarStatus"
                                            @click="open_modal_cambiar_status_de_orden(orden.STATUS);"
                                            :disabled="mostrarOpciones && !productos.every(producto => producto.PRODUCTO_STATUS !== null) || productos.every(producto => producto.PRODUCTO_STATUS === 'stocklimitado' && producto.stockConfirmado < 0)">Cambiar
                                            status</button>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end mt-2" v-if="orden.STATUS == 'pendientepago'">
                                <div class="col-md-4 d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary" id="btnCambiarStatus2" @click="cambiarrevision();">
                                        Cambiar a Revisión
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end: Invoice body-->
                </div>
                <!--begin::Card body-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <div class="modal fade text-left" id="modal-cambiar-status-orden" tabindex="-1" role="dialog"
        aria-labelledby="myModalLabel17" aria-modal="false">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="txtTituloModalCambiarStatus">Cambiar status</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="row" style="margin-bottom: 20px;">
                                    <label for="txtNotaStatus">Notas de status</label>
                                    <textarea id="txtNotaStatus" rows="6" class="form-control" v-model="notaStatus"
                                        placeholder="Escribe un mensaje personalizado"></textarea>
                                </div>
                            </div>
                            <div v-if="orden.STATUS=='preparando envío' && orden.RECOGER_TIENDA==0">
                                <div class="form-group row">
                                    <label>Paquetería</label>
                                    <div class="col-md-12" style=" padding-right: 0px; padding-left: 0px;">
                                        <select class="form-control" id="SelectPaq" v-model="paqueteria">
                                            <option v-if="paqueterias" v-for="data in paqueterias">{{data.PAQUETERIA}}
                                            </option>
                                            <option v-if="!paqueterias">Fedex</option>
                                            <option v-if="!paqueterias">DHL</option>
                                            <option v-if="!paqueterias">Redpack</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row" style="margin-bottom: 20px;">
                                        <label for="txtNotaStatus">Número de rastreo</label>
                                        <input id="txtNotaStatus" rows="6" class="form-control"
                                            v-model="rastreo"></input>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn grey btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btn-modal-upload-aceptar"
                        @click="update_orden();">Aceptar</button>
                </div>
            </div>
        </div>
    </div>
</div>