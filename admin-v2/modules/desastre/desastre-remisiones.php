<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Remisiones de <?php echo $_SESSION["usuario"]->TITULO_INSTANCIA ?>
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!--end::Dropdown-->
                <a @click="abrir_modal_remision" class="btn btn-primary">
                    Nueva Remisión
                </a>

                <!--end::Actions-->
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <div class="card-body pt-md-15 px-md-18">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-hover table-head-custom table-checkable"
                            id="datatable-remisiones">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Número de Documento</th>
                                    <th>Proveedor</th>
                                    <th>Adquisición</th>
                                    <th>Fecha Creación</th>
                                    <th>Fecha de Recepción</th>
                                    <th>Plazo</th>
                                    <th>Fecha de Carga</th>
                                    <th>Acciones</th>
                                    <!--<th>Ajustes</th>-->
                                </tr>
                            </thead>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->

        <!-- Modal nuevo-usuario-->
        <div class="modal fade" id="modal-nuevo-usuario" data-backdrop="static" tabindex="-1" role="dialog"
            aria-labelledby="modal-nuevo-usuario-label" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div>
                            <!-- <div class="form-group row">
								<label class="col-3 col-form-label">Nombre</label>
								<div class="col-9">
									<div class="input-group">
										<input v-model.trim="remision_a_agregar.NOMBRE" class="form-control" type="text">
									</div>
								</div>
							</div> -->
                            <div v-show="!nuevo" class="form-group row">
                                <label class="col-3 col-form-label">Proveedor</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <select v-model.trim="remision_a_agregar.PROVEEDOR" class="form-control select2"
                                            id="select_proveedores" style="width: 100% !important;">
                                            <option disabled value="">Seleccione un proveedor</option>
                                            <option v-for="proveedor in proveedores" :value="proveedor.NOMBRE">
                                                {{proveedor.NOMBRE}}</option>
                                        </select>
                                    </div>
                                    <div class="d-flex justify-content-end align-items-center">
                                        <small id="validationInputs-proveedor"
                                            class="form-text text-danger col-6"></small>
                                        <label class="col-form-label col-6 text-lg-right text-left">
                                            Nuevo proveedor
                                        </label>
                                        <input type="checkbox" v-model="nuevo">
                                    </div>
                                </div>
                            </div>
                            <div v-show="nuevo" class="form-group row">
                                <label class="col-3 col-form-label">Proveedor</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model.trim="remision_a_agregar.PROVEEDOR" class="form-control"
                                            type="text">
                                    </div>
                                    <div class="d-flex justify-content-end align-items-center">
                                        <small id="validationInputs-proveedorNuevo"
                                            class="form-text text-danger col-6"></small>
                                        <label class="col-form-label col-6 text-lg-right text-left">
                                            Nuevo proveedor
                                        </label>
                                        <input type="checkbox" v-model="nuevo">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Adquisición</label>
                                <div class="col-9">
                                    <select v-model.trim="remision_a_agregar.ADQUISICION" class="form-control">
                                        <option disabled value="">Seleccione una adquisición</option>
                                        <option value="consignación">consignación</option>
                                        <option value="compra">compra</option>
                                    </select>
                                    <small id="validationInputs-adquisicion" class="form-text text-danger "></small>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">No. Documento</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model.trim="remision_a_agregar.NUMERO_DOCUMENTO" type="text"
                                            class="form-control" id="numero-input" name="numero" min="1" max="1000000"
                                            step="1">
                                    </div>
                                    <small id="validationInputs-numero_documento"
                                        class="form-text text-danger "></small>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="fecha-input" class="col-3 col-form-label">Fecha del Documento:</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model.trim="remision_a_agregar.FECHA_DOCUMENTO" type="date"
                                            class="form-control" id="fecha-input" name="fecha">
                                    </div>
                                    <small id="validationInputs-fecha_documento" class="form-text text-danger "></small>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="fecha-input" class="col-3 col-form-label">Fecha de Recepción:</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model.trim="remision_a_agregar.FECHA_RECEPCION" type="date"
                                            class="form-control" id="fecha-input" name="fecha">
                                    </div>
                                    <small id="validationInputs-fecha_recepcion" class="form-text text-danger "></small>
                                </div>
                            </div>
                            <div v-show="!selectDias" class="form-group row">
                                <label class="col-3 col-form-label">Plazo</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model.trim="remision_a_agregar.FECHA_FIN" type="date"
                                            class="form-control" id="fecha-input" name="fecha">
                                    </div>
                                    <div class="d-flex justify-content-end align-items-center">
                                        <small class="form-text text-muted col-6">
                                            (Opcional)
                                        </small>
                                        <label class="col-form-label col-6 text-lg-right text-left">
                                            Elegir plazo por días
                                        </label>
                                        <input type="checkbox" v-model="selectDias">
                                    </div>
                                </div>
                            </div>
                            <div v-show="selectDias" class="form-group row">
                                <label class="col-3 col-form-label">Plazo</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model.trim="remision_a_agregar.FECHA_FIN" type="number"
                                            class="form-control" id="numero-input" name="numero" min="1" max="1000000"
                                            step="1">
                                    </div>
                                    <div class="d-flex justify-content-end align-items-center">
                                        <small class="form-text text-muted col-6">
                                            (Opcional)
                                        </small>
                                        <label class="col-form-label col-6 text-lg-right text-left">
                                            Elegir plazo por días
                                        </label>
                                        <input type="checkbox" v-model="selectDias">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="fecha-input" class="col-3 col-form-label">Fecha de Creación:</label>
                                <div class="col-9">
                                    <div v-show="statusRemision" class="input-group">
                                        <input v-model="fechaActual" type="date" class="form-control" disabled>
                                    </div>
                                    <div v-show="!statusRemision" class="input-group">
                                        <input v-model.trim="remision_a_agregar.FECHA_CREACION" type="date"
                                            class="form-control" id="fecha-input" name="fecha" disabled>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal"
                                v-on:click="clearFormErrors()">Cancelar</button>
                            <button type="button" class="btn btn-primary"
                                v-on:click="guardar_proveedor()">Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>