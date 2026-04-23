<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Huraraches > Socios
                </h5>
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!--begin::Actions-->
                <a id="export_excel" class="btn btn-primary btn-hover-primary btn-sm mr-2">
                    <i class="fas fa-download"></i>
                    Descargar excel
                </a>
                <a href="" class="btn btn-primary btn-hover-primary btn-sm" v-on:click="show_modal_nuevo_socio('insertar')">
                    <i class="fas fa-plus"></i>
                    Nuevo socio
                </a>
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid flex-column">
        <div id="clevercloud-loanding">
            <img src="assets/images/clevercloud-loader.gif" alt="">
        </div>
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-body pt-15 px-18">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-socios" width="100%">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Teléfono</th>
                                <th>Porcentaje</th>
                                <th>Dirección</th>
                                <th></th>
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
    <!-- Modal-->
	<div class="modal fade" id="modal-nuevo-socio" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-tecnico-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-socio-label">Agregar socio</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">			
					<div class="form-group row">
						<label class="col-3 col-form-label" for="name">Nombre</label>
						<div class="col-9">
                        <div class="input-group">
                                <input v-model.trim="socio_a_editar.NOMBRE" class="form-control" type="text" id="name">
                            </div>
						</div>
					</div>
                    <div class="form-group row">
						<label class="col-3 col-form-label" for="phone">Teléfono</label>
						<div class="col-9">
                        <div class="input-group">
                                <input v-model.trim="socio_a_editar.TELEFONO" class="form-control" type="text" id="phone">
                            </div>
						</div>
					</div>
                    <div class="form-group row">
						<label class="col-3 col-form-label" for="address">Dirección</label>
						<div class="col-9">
                        <div class="input-group">
                                <textarea v-model.trim="socio_a_editar.DIRECCION" class="form-control" rows="3" placeholder="Máximo 200 caracteres" max="200" type="text" id="address">
                                </textarea>
                            </div>
						</div>
					</div>
                    <div class="form-group row">
						<label class="col-3 col-form-label" for="porcentaje">Porcentaje</label>
						<div class="col-9">
                        <div class="input-group">
                                <input v-model.trim="socio_a_editar.PORCENTAJE" @keyup="socio_a_editar.PORCENTAJE = this.event.target.value;"  class="form-control txt-porcentaje" type="text" id="porcentaje">
                            </div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
						Cancelar</button>
					<button type="button" class="btn btn-primary" id="btn-modal-nuevo-socio" v-on:click="guardar_socio()">
						Agregar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>