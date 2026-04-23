<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="padding: 0px; position: relative; top: -60px;">
				<div class="card-header">
					<h3 v-if="vistaIsNuevo" class="card-title">Agrega paciente</h3>
					<h3 v-else class="card-title">Editar paciente</h3>
					<div class="card-toolbar">
						<div class="example-tools justify-content-center">
							<span class="example-toggle" data-toggle="tooltip" title="" data-original-title="View code"></span>
							<span class="example-copy" data-toggle="tooltip" title="" data-original-title="Copy code"></span>
						</div>
					</div>
				</div>
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form">
						<div class="card-body">
							<div class="form-group row">
								<div class="col-lg-4">
									<label>Nombre del paciente</label>
									<input type="text" class="form-control" placeholder="" v-model="formulario.NOMBRE" />
									<span class="form-text text-danger" v-show="errors_inputs.includes('NOMBRE')">El Nombre del paciente es obligatorio</span>
								</div>
								<div class="col-lg-2">
									<label>Género</label>
									<select v-model="formulario.SEXO" class="form-control">
										<option disabled></option>
										<option value="M">Hombre</option>
										<option value="F">Mujer</option>
									</select>
									<span class="form-text text-danger" v-show="errors_inputs.includes('SEXO')">El Sexo es obligatorio</span>
								</div>
								<div class="col-lg-2">
									<label>Edad</label>
									<input type="number" class="form-control" placeholder="" v-model="formulario.EDAD" />
									<span class="form-text text-danger" v-show="errors_inputs.includes('EDAD')">La Edad es obligatoria</span>
								</div>
								<div class="col-lg-4">
									<label>Fecha de nacimiento</label>
									<!-- <input type="text" class="form-control" placeholder="Enter contact number" v-model="formulario.FECHA_NACIMIENTO" /> -->
									<input type="text" class="form-control"  id="datepicker_fecha_nacimiento"  placeholder="Selecciona una fecha" readonly="readonly">
									<!-- <span class="form-text text-muted">Please enter your contact</span> -->
								</div>
							</div>
							<div class="form-group row">
								<div class="col-4">
									<label>Estado civil</label>
									<input v-model="formulario.ESTADO_CIVIL" type="text" class="form-control">
									
								</div>
								<div class="col-4">
									<label>Ocupación</label>
									<input v-model="formulario.OCUPACION" type="text" class="form-control">

								</div>
								<div class="col-4">
									<label>Nacionalidad</label>
									<input v-model="formulario.NACIONALIDAD" type="text" class="form-control">

								</div>
							</div>
							<div class="form-group row">
								<div class="col-8">
									<label>Dirección</label>
									<input v-model="formulario.DIRECCION" type="text" class="form-control">
									
								</div>
								<div class="col-4">
									<label>Colonia</label>
									<input v-model="formulario.COLONIA" type="text" class="form-control">

								</div>
							</div>
							<div class="form-group row">
								<div class="col-4">
									<label>Municipio</label>
									<input v-model="formulario.MUNICIPIO" type="text" class="form-control">
									
								</div>
								<div class="col-4">
									<label>Estado</label>
									<input v-model="formulario.ESTADO" type="text" class="form-control">

								</div>
								<div class="col-4">
									<label>Código postal</label>
									<input v-model="formulario.CODIGO_POSTAL" type="text" class="form-control">

								</div>
							</div>
							<div class="form-group row">
								<div class="col-4">
									<label>Teléfono fijo</label>
									<input v-model="formulario.TELEFONO_FIJO" type="text" class="form-control">
									
								</div>
								<div class="col-4">
									<label>Teléfono celular</label>
									<input v-model="formulario.TELEFONO_CELULAR" type="text" class="form-control">

								</div>
								<div class="col-4">
									<label>Teléfono trabajo</label>
									<input v-model="formulario.TELEFONO_TRABAJO" type="text" class="form-control">

								</div>
							</div>
							<div class="form-group row">
								<div class="col-12">
									<label>Notas</label>
									<textarea v-model="formulario.NOTAS" class="form-control" rows="3" spellcheck="false" data-gramm="false"></textarea>
								</div>
							</div>
						</div>
						<div class="card-footer">
							<div class="row">
								<div class="col-lg-9"></div>
								<div class="col-lg-3">
									<button type="button" onclick="history.back()" class="btn btn-secondary">Regresar</button>
									<button type="button" class="btn btn-primary mr-2" @click="guardar(1)">Guardar</button>
								</div>
							</div>
						</div>
					</form>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
</div> 

<?= $_REQUEST['id'] ? '
	<script>var id = '.$_REQUEST['id'].'</script>' : '
	<script>var id = null; </script>'
?>