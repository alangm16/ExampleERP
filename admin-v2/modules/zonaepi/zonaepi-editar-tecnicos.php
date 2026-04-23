<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h6 v-if="vistaIsNuevo" class="text-dark font-weight-bold mt-2 mb-2 mr-5"> 
					Agregar colaborador 
				</h6>
				<h6 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5"> 
					Actualizar colaborador 
				</h6>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaIsNuevo" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{textNombre}}</span>
				</div>				
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button  type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" @click="guardar(1)" data-toggle="tooltip" data-placement="top" data-original-title="Guardar datos"> 
					Guardar datos	
				</button>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="padding: 0px; position: relative; top: -15px;">
				<div class="card-header">
					<h6 class="card-title">
						Datos generales
					</h6>
				</div>
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form">
						<div class="card-body">
							<div class="form-group row">
								<div class="col-lg-4 mb-2">
									<label>ID Colaborador</label>
									<input type="text" class="form-control" placeholder="Escriba el ID del colaborador" id="textIDColab" v-model="idColab" />
									<span class="form-text text-danger" v-show="errors_inputs.includes('ID')">El ID del colaborador es obligatorio</span>
								</div>
								<div class="col-lg-4 mb-2">
									<label>Nombre</label>
									<input type="text" class="form-control" placeholder="Escriba el Nombre del colaborador" id="textNombre" v-model="textNombre" />
									<span class="form-text text-danger" v-show="errors_inputs.includes('NOMBRE')">El nombre del colaborador es obligatorio</span>
								</div>
								<div class="col-lg-4 mb-2">
									<label>Acrónimo del Trabajador</label>
									<input type="text" class="form-control" placeholder="Escriba las iniciales" id="textAcronimo" v-model="textAcronimo" />
									<span class="form-text text-danger"></span><!--v-show="errors_inputs.includes('ID')"-->
								</div>

								<div class="col-lg-4 mb-2">
									<label>CURP</label>
									<input type="text" class="form-control" placeholder="Escriba el CURP del colaborador" v-model="textCURP" style="text-transform: uppercase;" />
									<span class="form-text text-danger"></span>
								</div>
								<div class="col-lg-4 mb-2">
									<label>Email</label>
									<input type="text" class="form-control" placeholder="Escriba el Email del colaborador" id="textEmail" v-model="textEmail" />
									<span class="form-text text-danger" v-show="errors_inputs.includes('EMAIL')">El email es obligatoria</span>
								</div>
								<div class="col-lg-4 mb-2">
									<label>Teléfono</label>
									<input type="number" class="form-control" placeholder="Escriba el Teléfono del colaborador" id="textTelefono" v-model="textTelefono" />
									<span class="form-text text-danger" v-show="errors_inputs.includes('TELEFONO')">El teléfono es obligatoria</span>
								</div>
								<div class="col-lg-4 mb-2">
									<label>Parque</label>
									<div class="input-group mb-3">
										<select v-model="parque" class="form-control datatable-input" id="selectParque">
											<option value="" disabled selected>Selecciona un parque</option>
											<template v-for="p in parques">
												<option :value="p.ID">{{p.NOMBRE}}</option>
											</template>						
										</select>
									</div>																		
								</div>
								<div class="col-lg-4 mb-2">
									<label>Tipo de Personal</label>
									<div class="input-group mb-3">
										<select v-model="selectedTipo" class="form-control datatable-input" id="selectTipo">
											<option value="" disabled selected>Selecciona el tipo</option>
											
											<template v-for="tipo in area">
												<option :value="tipo.ID">{{tipo.NOMBRE}}</option>
											</template>	
																
										</select>
									</div>									
								</div>	
								
								<div class="col-lg-4 mb-2">
									<label>Puesto de Trabajo</label>
									<select v-model="selectedPuesto" class="form-control datatable-input" id="selectedPuesto">
									<option value="" disabled selected>Selecciona el puesto</option>
											
											<template v-for="puesto in perfil">
												<option :value="puesto.ID">{{puesto.NOMBRE}}</option>
											</template>	
									</select>										
								</div>

								<div class="col-lg-4 mb-2">
									<label>Planta</label>
									<select name="rubro" :id="planta" class="form-control" v-model="planta">
										<option value="#">Selecciona una Planta</option>
										<option value="WIND">WIND</option>
										<option value="SOLAR">SOLAR</option>
										<option value="HIDRO">HIDRO</option>
										<option value="GENERAL">GENERAL</option>
									</select>									
								</div>
							</div>														
						</div>
						<div class="card-footer">
							<div class="row">
								<div class="col-lg-9"></div>
								<div class="col-lg-3">
									<button type="button" class="btn btn-secondary" @click="cancel()">Cancel</button>
									<button type="button" class="btn btn-primary mr-2" @click="guardar(1)">Guardar datos</button>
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