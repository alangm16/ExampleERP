<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Costos de envio
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            <!--begin::Actions-->
                <!--begin::Dropdown-->
                <div class="dropdown dropdown-inline ml-2">
                    <span>
                        <button type="button" class="btn btn-primary font-weight-bold btn-sm agregar-costos" data-toggle="tooltip" data-placement="top" data-original-title="Agregar" >
                            Agregar
                        </button>
                    </span>
                </div>
                <!--end::Dropdown-->
            <!--end::Actions-->
            </div>
            <!--end::Toolbar-->
        </div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak> 
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-costos">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tipo de envio</th>
                                    <th>Estado</th>
                                    <th>Cantidad Min</th>
                                    <th>Cantidad Max</th>
                                    <th>Costo de envio</th>
                                    <th>Acciones</th>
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
    </div>
    <!-- Modal-->
    <div class="modal fade" id="modal-nuevo-costo" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-costo-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-costo-label">Costos de envio</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Tipo de envio</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <select id="cmbTipoEnvio" v-model="costo_a_agregar.TIPO_ENVIO" class="form-control" onChange="mostrar(this.value);">
                                        <option value="" disabled>Seleccione un tipo de envio</option>
                                        <option value= "Estado">Estado</option> 
                                        <option value= "Estandar">Estandar</option>
                                        <option value= "Express">Express</option>
                                    </select>
                                </div>      
                            </div>
                        </div>
                        <script type="text/javascript">
                        function mostrar(id){
                            if(id == "Estado"){
                                $("#form-estado").show();
                                $("#form-min").hide();
                                $("#form-max").hide();
                            }
                            if(id == "Estandar" || id == "Express"){
                                $("#form-estado").hide();
                                $("#form-min").show();
                                $("#form-max").show();
                            }
                        }
                        </script>
                        <div class="form-group row" id="form-estado" style="display:none;">
                            <label class="col-3 col-form-label">Estado</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <select id="txtEstado" v-model="costo_a_agregar.ESTADO" class="form-control" placeholder="Selecciona un estado">
                                    <option>Sleeciona un estado</option>
                                    <option value="Aguascalientes">Aguascalientes</option>
                                    <option value="Baja California">Baja California</option>
                                    <option value="Baja California Sur">Baja California Sur</option>
                                    <option value="Campeche">Campeche</option>
                                    <option value="Chiapas">Chiapas</option>
                                    <option value="Chihuahua">Chihuahua</option>
                                    <option value="Coahuila">Coahuila</option>
                                    <option value="Chiapas">Chiapas</option>
                                    <option value="Colima">Colima</option>
                                    <option value="Distrito Federal">Distrito Federal</option>
                                    <option value="Durango">Durango</option>
                                    <option value="Guanajuato">Guanajuato</option>
                                    <option value="Guerrero">Guerrero</option>
                                    <option value="Hidalgo">Hidalgo</option>
                                    <option value="Jalisco">Jalisco</option>
                                    <option value="Mexico">Mexico</option>
                                    <option value="Michoacán">Michoacán</option>
                                    <option value="Morelos">Morelos</option>
                                    <option value="Nayarit">Nayarit</option>
                                    <option value="Nuevo León">Nuevo León</option>
                                    <option value="Oaxaca">Oaxaca</option>
                                    <option value="Puebla">Puebla</option>
                                    <option value="Querétaro">Querétaro</option>
                                    <option value="Quintana Roo">Quintana Roo</option>
                                    <option value="San Luis Potosí">San Luis Potosí</option>
                                    <option value="Sinaloa">Sinaloa</option>
                                    <option value="Sonora">Sonora</option>
                                    <option value="Tabasco">Tabasco</option>
                                    <option value="Tamaulipas">Tamaulipas</option>
                                    <option value="Tlaxcala">Tlaxcala</option>
                                    <option value="Veracruz">Veracruz</option>
                                    <option value="Yucatán">Yucatán</option>
                                    <option value="Zacatecas">Zacatecas</option>
                                    </select>
                                </div>      
                            </div>
                        </div>
                        <div class="form-group row" id="form-min" style="display:none;">
                            <label class="col-3 col-form-label">Cantidad Minima</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <input id="txtCantidadMax" v-model="costo_a_agregar.MIN" class="form-control" type="number">
                                </div>      
                            </div>
                        </div>
                        <div class="form-group row" id="form-max" style="display:none;">
                            <label class="col-3 col-form-label">Cantidad Maxima</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <input id="txtCantidadMax" v-model="costo_a_agregar.MAX" class="form-control" type="number">
                                </div>      
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Costo de envio</label>
                            <div class="col-9">
                                <div class="input-group">
                                    <input id="txtCostoEnvio" v-model="costo_a_agregar.COSTO_ENVIO" class="form-control" type="number">
                                </div>      
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="guardar_costo()">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
