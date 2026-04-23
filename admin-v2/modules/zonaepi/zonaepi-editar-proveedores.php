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
					Agregar proveedor 
				</h6>
				<h6 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5"> 
					Actualizar proveedor 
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
								<label>Razón Social</label>
								<input type="text" class="form-control" placeholder="Escribe la Razón Social" id="textRS"/>							
							</div>
							<div class="col-lg-4 mb-2">
								<label>RFC</label>
								<input type="text" class="form-control" placeholder="Escribe el RFC" id="textRFC"/>							
							</div>
							<div class="col-lg-4 mb-2">
								<label>Telefono</label>
								<input type="text" class="form-control" placeholder="Escribe el telefono de contacto" id="textTELEFONO" />							
							</div>
							<div class="col-lg-4 mb-2">
								<label>Email</label>
								<input type="text" class="form-control" placeholder="Escribe el email de contacto" id="textEMAIL"/>							
							</div>
							<div class="col-lg-4 mb-2">
								<label>Contacto</label>
								<input type="text" class="form-control" placeholder="Escribe el nombre del contacto" id="textCONTACTO" >							
							</div>
							<div class="col-lg-4 mb-2">
								<label>Área</label>
								<select name="rubro" :id="area" class="form-control" v-model="area">
									<option value="">Selecciona una Area</option>
									<option value="1">Compras</option>
									<option value="2">Mantenimiento</option>									
								</select>									
							</div>
							<div class="col-lg-4 mb-2">
								<label>Parque</label>
								<select name="rubro" :id="parque" class="form-control" v-model="parque">	
									<option value="">Selecciona un Parque</option>
									<option v-for="p in parques" v-bind:value="p.ID"  >{{p.NOMBRE}}</option>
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