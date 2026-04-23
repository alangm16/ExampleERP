<!-- INICIA: Vista de gestión de entregas -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid" v-cloak>
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <!-- INICIA: Subheader -->
            <div class="subheader py-2 py-lg-4 subheader-solid">
                <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                    <div class="d-flex align-items-center flex-wrap mr-2">
                        <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestión de entregas</h6>
                        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold">
                                Orden: {{orden_info.FOLIO_ORDEN || 'Cargando...'}}
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <button @click="regresar_listado()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2">
                            Regresar al listado
                        </button>
                    </div>
                </div>
            </div>
            <!-- FIN: Subheader -->

            <!-- INICIA: Información de la orden -->
            <div class="card card-custom mb-5">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Información de la orden</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Folio de orden:</label>
                                <p class="form-control-static">{{orden_info.FOLIO_ORDEN}}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Fecha de orden:</label>
                                <p class="form-control-static">{{orden_info.FECHA_ORDEN}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FIN: Información de la orden -->

            <!-- INICIA: Productos para entrega -->
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Productos para entrega</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-separate table-head-custom table-checkable">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>SKU</th>
                                    <th>Cantidad fabricada</th>
                                    <th>Cantidad ya entregada</th>
                                    <th>Pendiente por entregar</th>
                                    <th>Cantidad a entregar</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(detalle, index) in detalles_orden">
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light mr-3">
                                                    <span class="symbol-label font-size-h5">{{detalle.PRODUCTO_NOMBRE.charAt(0)}}</span>
                                                </div>
                                                <div>
                                                    <div class="font-weight-bold">{{detalle.PRODUCTO_NOMBRE}}</div>
                                                    <small class="text-muted">{{detalle.NOMBRE_COMPLETO}}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{detalle.SKU}}</td>
                                        <td>
                                            <span class="badge badge-primary">{{parseFloat(detalle.CANTIDAD_FABRICADA || 0).toFixed(2)}}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{parseFloat(detalle.CANTIDAD_ENTREGADA || 0).toFixed(2)}}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-warning">{{calcular_pendiente(detalle)}}</span>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <input 
                                                    type="number" 
                                                    v-model="detalle.cantidad_entregar" 
                                                    :max="calcular_pendiente(detalle)"
                                                    min="0"
                                                    step="0.01"
                                                    class="form-control"
                                                    placeholder="0.00"
                                                >
                                            </div>
                                        </td>
                                        <td>
                                            <button 
                                                @click="entregar_producto(detalle, index)"
                                                :disabled="!detalle.cantidad_entregar || detalle.cantidad_entregar <= 0"
                                                class="btn btn-primary btn-sm"
                                            >
                                                Entregar
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- FIN: Productos para entrega -->

            <!-- INICIA: Resumen de entregas -->
            <div class="card card-custom mt-5">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">Resumen de entregas</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Total fabricado:</label>
                                <p class="form-control-static">{{calcular_total_fabricado()}}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Total entregado:</label>
                                <p class="form-control-static">{{calcular_total_entregado()}}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Pendiente por entregar:</label>
                                <p class="form-control-static">{{calcular_total_pendiente()}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FIN: Resumen de entregas -->
        </div>
    </div>
</div>
<!-- FIN: Vista de gestión de entregas -->
