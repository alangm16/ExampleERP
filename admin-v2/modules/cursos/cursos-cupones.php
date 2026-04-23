<style>
    span.dtr-data {
        display: block;
        width: 100%;
        white-space: normal;
    }
    .dataTables_wrapper .dataTable th, .dataTables_wrapper .dataTable td {
        vertical-align: top
    }
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
			<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
				<!--begin::Details-->
				<div class="d-flex align-items-center flex-wrap mr-2">
					<!--begin::Title-->
					<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
						<i class="far fa-caret-square-left"></i>
					</a>
					<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
						Cupones 
					</h5>
					<!--end::Title-->
					<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
					<span class="text-muted font-weight-bold mr-4">Webinars</span>
				</div>
				<!--end::Details-->
				<!--begin::Toolbar-->
				<div class="d-flex align-items-center">
					<!--begin::Dropdown-->
					<button type="button" id="export_excel" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
							<i class="fas fa-download"></i>
					</button>
					<!--end::Dropdown-->
					<a @click="show_modal_cupon('insertar')" class="btn btn-success btn-sm">
						<i class="ki ki-plus icon-sm"></i> Crear cupon
					</a>
					<!--end::Actions-->
				</div>
				<!--end::Toolbar-->
			</div>
	</div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-10 px-md-15">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-cupones">
						<thead>
							<tr>
								<th>Cupon</th>
                                <th>Tipo</th>
                                <th>Valor</th>
                                <th>Minimo de compra</th>
								<th>Usado</th>
								<th>Limite</th>
								<th>Activo</th>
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
	<div class="modal fade" id="modal-cupon" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-vista-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-cupon-label">Agregar / Editar cupon</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Activo</label>
						<div class="col-9">
							<span class="switch switch-primary">
								<label>
									<input v-model="cupon.ACTIVO" type="checkbox"  name="select" />
									<span></span>
								</label>
							</span>
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Nombre: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cupon.CUPON" class="form-control" type="text">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Tipo: </label>
						<div class="col-9">
							<div class="input-group">
								<select class="form-control" v-model="cupon.TIPO">
									<option>porcentaje</option>
									<option>cantidad</option>	
								</select>
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Valor: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cupon.VALOR" class="form-control" type="number">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Minimo de compra: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cupon.MINIMO_COMPRA" class="form-control" type="number">
							</div>							
						</div>
					</div>
					<div class="form-group row">
						<label class="col-3 col-form-label">Limite: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model.number="cupon.LIMITE" @keyup="cupon.LIMITE = Math.abs(parseInt(this.event.target.value))" class="form-control" type="number">
							</div>							
						</div>
					</div>
					<div v-if="editar_cupon_fechas" class="form-group row">
						<label class="col-3 col-form-label">Fecha de creacion: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cupon.FECHA_CREACION" class="form-control" type="date" name="fecha_creacion" id="fecha_creacion">
							</div>							
						</div>
					</div>
					<div v-if="editar_cupon_fechas" class="form-group row">
						<label class="col-3 col-form-label">Fecha de actualizacion: </label>
						<div class="col-9">
							<div class="input-group">
								<input v-model="cupon.FECHA_ACTUALIZACION" class="form-control" type="date" name="fecha_edicion" id="fecha_edicion">
							</div>							
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" v-on:click="guardar_cupon()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>