<!--begin::Page Vendors Styles(used by this page)-->
<style>
	span.dtr-data {
		display: block;
		width: 100%;
		white-space: normal;
	}

	,
	.dataTables_wrapper .dataTable th,
	.dataTables_wrapper .dataTable td {
		vertical-align: top
	}
</style>
<div id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Lista de colaboradores
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<div class="min-w-100px max-w-200px mr-2">
					<select v-model="selectPuesto" class="form-control select2" id="select_puesto">
						<option v-for="puesto in puestos" :value="puesto.PUESTO">
							{{puesto.PUESTO}}
						</option>
					</select>
				</div>
				<div class="min-w-100px max-w-200px mr-2">
					<select v-model="selectArea" class="form-control select2" id="select_area">
						<option v-for="area in areas" :value="area.VALUE">
							{{area.AREA}}
						</option>
					</select>
				</div>
				<div class="min-w-100px max-w-200px mr-2">
					<select v-model="selectEmpresa" class="form-control select2" id="select_empresa">
						<option v-for="empresa in empresas" :value="empresa.EMPRESA">
							{{empresa.EMPRESA}}
						</option>
					</select>
				</div>
				<a @click="obtenerColaboradores" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
					<i class="icon text-dark-50 flaticon-search"></i> Filtrar
				</a>
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<a class="btn btn-primary btn-hover-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo puesto" @click="nuevoColaborador">
						Nuevo colaborador
					</a>
				</div>
				<!--end::Dropdown-->
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container-fluid" v-cloak>
				<!--begin::Card-->
				<div class="card card-custom">
					<div class="card-body pt-md-8 px-md-15">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-colaboradores">
							<thead>
								<tr>
									<th>NOMBRE</th>
									<th>PUESTO</th>
									<th>EMPRESA</th>
									<th>ÁREA</th>
									<th>TELEFONO PERSONAL</th>
									<th>CORREO EMPRESARIAL</th>
									<th>GENERO</th>
									<th>TIPO CARGO</th>
									<th>DEPARTAMENTO</th>
									<th>NIVEL ESTUDIOS</th>
									<th>NOMBRE CARRERA</th>
									<th>CURP</th>
									<th>NSS</th>
									<th>RFC</th>
									<th>LUGAR DE RESIDENCIA</th>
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
	</div>
	<!-- Modal editar puesto:start -->
	<div class="modal fade" id="modal-editar-colaborador" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-editar-puesto-label">
						Editar colaborador
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body col-12 row">
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NOMBRE</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NOMBRE">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">APELLIDO PATERNO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.APELLIDO_PATERNO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">APELLIDO MATERNO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.APELLIDO_MATERNO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NIVEL DE ESTUDIOS</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NIVEL_ESTUDIOS">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">FECHA DE CONTRATACION</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="date" v-model="infoColaborador.FECHA_CONTRATACION">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NOMBRE CARRERA</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NOMBRE_CARRERA">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">FECHA NACIMIENTO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="date" v-model="infoColaborador.FECHA_NACIMIENTO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">CURP</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.CURP">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NSS</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NSS">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">RFC</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.RFC">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">LUGAR DE RESIDENCIA</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.LUGAR_RESIDENCIA">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TIPO DE SANGRE</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TIPO_SANGRE">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TELEFONO PERSONAL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TELEFONO_PERSONAL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TELEFONO CASA</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TELEFONO_CASA">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TELEFONO EMPRESA</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TELEFONO_EMPRESA">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">RESTRICCIONES DE SALUD</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.RESTRICCIONES_SALUD">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">CORREO EMPRESARIAL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="email" v-model="infoColaborador.EMAIL_EMPRESARIAL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">CORREO PERSONAL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="email" v-model="infoColaborador.EMAIL_PERSONAL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">GENERO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.GENERO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">ESTADO CIVIL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.ESTADO_CIVIL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NÚMERO DE HIJOS</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="number" v-model="infoColaborador.N_HIJOS">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NOMBRE DEL FAMILIAR</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NOMBRE_FAMILIAR">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">CURP DEL FAMILIAR</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.CURP_FAMILIAR">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">RELACIÓN FAMILIAR</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.RELACION_FAMILIAR">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TELEFONO FAMILIAR</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TELEFONO_FAMILIAR">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">REGISTRO PATRONAL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.REGISTRO_PATRONAL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TIPO DE CARGO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TIPO_CARGO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">DEPARTAMENTO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.DEPARTAMENTO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TIPO DE TURNO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TIPO_TURNO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TIPO DE CONTRATO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TIPO_CONTRATO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">FECHA DE VENCIMIENTO DEL CONTRATO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="date" v-model="infoColaborador.FECHA_VENCIMIENTO_CONTRATO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">PERFIL DEL PUESTO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.PERFIL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">ÁREA</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.AREA">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">PRIMA DE RIESGO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.PRIMA_RIESGO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">EMPRESA</label>
						<div class="col-12">
							<div class="input-group">
								<select name="empresa" id="select_empresas" data-show-subtext="false" data-live-search="true" v-model="selectEmpresa" @change="get_colabs_by_emp" class="selectpicker form-control select2">
									<!-- <option v-for="colaborador in colaboradores" :value="colaboradores.ID"> {{colaborador.NOMBRE}}</option> -->
								</select>
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">PUESTO</label>
						<div class="col-12">
							<div class="input-group">
								<select name="puesto" id="select_puestos" data-show-subtext="false" data-live-search="true" v-model="infoColaborador.ID_PUESTO" class="selectpicker form-control select2">
								</select>
							</div>
						</div>
					</div>

					<div class="form-group row col-6">
						<label class="col-12 col-form-label">PERSONA QUE AUTORIZA</label>
						<div class="col-12">
							<div class="input-group">
								<select name="colaborador" id="select_colaborador" data-show-subtext="false" data-live-search="true" v-model="infoColaborador.ID_JEFE" class="selectpicker form-control select2">
									<!-- <option v-for="colaborador in colaboradores" :value="colaboradores.ID"> {{colaborador.NOMBRE}}</option> -->
								</select>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" @click="actualizarPuesto">
						Actualizar
					</button>
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal editar puesto:end -->
	<!-- Modal nuevo puesto:start -->
	<div class="modal fade" id="modal-nuevo-colaborador" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-puesto-label">
						Nuevo colaborador
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body col-12 row">
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NOMBRE</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NOMBRE">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">APELLIDO PATERNO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.APELLIDO_PATERNO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">APELLIDO MATERNO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.APELLIDO_MATERNO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">PUESTO</label>
						<div class="col-12">
							<select name="puesto" id="puesto" v-model="infoColaborador.ID_PUESTO" class="form-control">
								<option value="#" selected>Selecciona un puesto</option>
								<option v-for="puesto in puestosToChose" :value="puesto.ID">{{puesto.PUESTO}} - {{puesto.EMPRESA}}</option>
							</select>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NIVEL DE ESTUDIOS</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NIVEL_ESTUDIOS">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">FECHA DE CONTRATACION</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="date" v-model="infoColaborador.FECHA_CONTRATACION">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NOMBRE CARRERA</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NOMBRE_CARRERA">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">FECHA NACIMIENTO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="date" v-model="infoColaborador.FECHA_NACIMIENTO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">CURP</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.CURP">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NSS</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NSS">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">RFC</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.RFC">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">LUGAR DE RESIDENCIA</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.LUGAR_RESIDENCIA">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TIPO DE SANGRE</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TIPO_SANGRE">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TELEFONO PERSONAL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TELEFONO_PERSONAL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TELEFONO CASA</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TELEFONO_CASA">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TELEFONO EMPRESA</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TELEFONO_EMPRESA">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">RESTRICCIONES DE SALUD</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.RESTRICCIONES_SALUD">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">CORREO EMPRESARIAL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="email" v-model="infoColaborador.EMAIL_EMPRESARIAL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">CORREO PERSONAL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="email" v-model="infoColaborador.EMAIL_PERSONAL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">GENERO</label>
						<div class="col-12">
							<select name="area" id="area" v-model="infoColaborador.GENERO" class="form-control">
								<option value="F">FEMENINO</option>
								<option value="M">MASCULINO</option>
							</select>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">ESTADO CIVIL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.ESTADO_CIVIL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NÚMERO DE HIJOS</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="number" v-model="infoColaborador.N_HIJOS">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">NOMBRE DEL FAMILIAR</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.NOMBRE_FAMILIAR">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">CURP DEL FAMILIAR</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.CURP_FAMILIAR">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">RELACIÓN FAMILIAR</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.RELACION_FAMILIAR">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TELEFONO FAMILIAR</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TELEFONO_FAMILIAR">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">REGISTRO PATRONAL</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.REGISTRO_PATRONAL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TIPO DE CARGO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TIPO_CARGO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">DEPARTAMENTO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.DEPARTAMENTO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TIPO DE TURNO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TIPO_TURNO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">TIPO DE CONTRATO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.TIPO_CONTRATO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">FECHA DE VENCIMIENTO DEL CONTRATO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="date" v-model="infoColaborador.FECHA_VENCIMIENTO_CONTRATO">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">PERFIL DEL PUESTO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.PERFIL">
							</div>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">ÁREA</label>
						<div class="col-12">
							<select name="area" id="area" v-model="infoColaborador.AREA" class="form-control">
								<option value="A" selected>ADMINISTRATIVOS</option>
								<option value="O">OPERATIVOS</option>
							</select>
						</div>
					</div>
					<div class="form-group row col-6">
						<label class="col-12 col-form-label">PRIMA DE RIESGO</label>
						<div class="col-12">
							<div class="input-group">
								<input class="form-control" type="text" v-model="infoColaborador.PRIMA_RIESGO">
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" @click="agregarColaborador">
						Guardar
					</button>
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal nuevo puesto:end -->
</div>