<div class="d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <!--end::Actions-->
				<!--end::Separator-->
                <!--begin::Data range-->
                <!--div class="max-w-500px">
                    <input class="form-control" type="date" v-model="fecha">
                </div-->
                <!--end::Data range-->
                <!--a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="obtenerFacturasProgramadas">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a-->
            </div>
            <h6 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">Total programado: $ {{totalProgramado}} {{resumenInterfaces}}</h6>
            <div v-if="hasData && facturas.length > 0">
                <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" @click="modalInsertDataBanco">
                    <i class="icon text-dark-50 flaticon-download-1"></i> Descargar interfaces de pago
                </button>
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid" v-cloak>
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Card-->
            <div class="card card-custom" id="card_body">
                <div class="flex-wrap border-0 pt-0 pb-0">
                    <div class="card-body p-7" id="card-body">
                        <div class="row">
                            <div v-show="facturas.length > 0" class="col-12">
                                <a v-if="selectedInterfaces.length > 0" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light" @click="cambiarFechaFacturas">Cambiar de fecha</a>
                                <div class="table-responsive" style="height: 65vh">
                                    <table class="table table-hover" style="height: 20vh" id="table-facturas-programadas">
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th" scope="col"></th>
                                                <th class="font-size-lg now-wrap-th" scope="col">CLAVE PROVEEDOR</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">CLAVE TIENDA</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">FACTURA</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">FOLIO</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">NO CUENTA</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">BANCO</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">MOVIMIENTO</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">IMPORTE</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">FECHA</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">RFC</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="factura in facturas">
                                                <td class="text-center">
                                                    <label style="max-width: 14px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4" value = "0">
                                                        <input type="checkbox" value="1">
                                                        <span @click="handleSelectedInterfaces(factura.FACTURA, factura.FOLIO)"></span>
                                                    </label>
                                                </td>
                                                <td class="text-center now-wrap-th">{{factura.PCLAVE}}</td>
                                                <td class="text-center now-wrap-th">{{factura.TCLAVE}}</td>
                                                <td class="text-center now-wrap-th">{{factura.FACTURA}}</td>
                                                <td class="text-center now-wrap-th">{{factura.FOLIO}}</td>
                                                <td class="text-center now-wrap-th">{{factura.NO_CUENTA}}</td>
                                                <td class="text-center now-wrap-th">{{factura.BANCO}}</td>
                                                <td class="text-center now-wrap-th">{{factura.MOVIMIENTO}}</td>
                                                <td class="text-center now-wrap-th">{{factura.IMPORTE}}</td>
                                                <td class="text-center now-wrap-th">{{factura.FECHA}}</td>
                                                <td class="text-center now-wrap-th">{{factura.RFC}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-if="hasSelected == false" class="alert alert-light" role="alert">
                            Seleccione una fecha para consultar las interfaces de pago de esa semana
                        </div>
                        <div v-if="facturas.length < 1 && hasSelected" class="alert alert-light" role="alert">
                            No existen pagos programados para la semana seleccionada
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!-- modal -->
    <div class="modal fade" id="modal-datos-banco" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-datos-banco-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-tecnico-label">Registro de datos bancarios</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">  
                        <label for="folioInput">No. de cuenta</label>
                        <input type="text" name="folioInput" class="form-control mb-1" placeholder="Folio" v-model="folioDB">
                        <label for="folio2Input">Fecha</label>
                        <input type="date" name="folio2Input" class="form-control" v-model="fechaModal">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" @click="generarInterfaces">
                        Continuar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- End modal -->    
</div>