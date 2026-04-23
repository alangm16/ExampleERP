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
					Agregar Cotización 
				</h6>
				<h6 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5"> 
					Editar Cotización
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
		<div class="container-fluid" v-cloak>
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
								<div class="col-lg-4">
									<label>Fecha de Entrega Estimada</label>
									<div class="input-group date">
										<input id="datepicker3" name="fecha3" type="text" class="form-control" readonly  placeholder="Seleccione una fecha"/>
										<div class="input-group-append">
											<span class="input-group-text">
											<i class="la la-calendar-check-o"></i>
											</span>
										</div>
									</div>
									<span class="form-text text-danger" v-show="band_fecha_cadu==true">La fecha de entrega estimada es obligatoria</span>
								</div>									
								<div class="col-lg-4">                                
									<label>Moneda</label>
									<div class="input-group mb-3">
										<select name="moneda" id="moneda" class="form-control">
											<option value="#">Selecciona un tipo de moneda</option>
											<option value="Pesos">$MXN Pesos</option>
											<option value="Dolares">$USD Dolares</option>
											<option value="Euros">€EUR Euros</option>
										</select>
									</div>  		
									<span class="form-text text-danger" v-show="band_moneda==true">Selecciona un tipo de moneda</span>
								</div>  										
								<div class="col-lg-4">
									<label>Proveedor</label>
									<div class="input-group mb-3">
										<select id="select_proveedor" name="proveedor" class="form-control" style="width:100%" v-model="proveedor" placeholder="Seleccione un proveedor">
											<option value="" selected>Selecciona un proveedor</option>
											<option v-for="p in proveedores" v-bind:value="p.ID" >{{p.RAZON_SOCIAL}}</option>
										</select>	
									</div>																		
								</div>																						
								<div class="col-lg-4">
									<label>Parque</label>
									<div class="input-group mb-3">
										<select v-model="parque" class="form-control datatable-input" id="selectParque">
											<option value="" disabled selected>Selecciona un parque</option>
											<template v-for="p in parques">
												<option :value="p.ID">{{p.NOMBRE}}</option>
											</template>						
										</select>
									</div>									
									<span class="form-text text-danger" v-show="band_parque==true">Selecciona un parque</span>
								</div>	
								<div class="col-lg-4">
									<label for="numero_items" class="form-label">Número de artículos</label>
									<input type="text" class="form-control" id="numero_items" v-model="numero_items" disabled>
								</div>				
								<div class="col-lg-4">					
									<label for="numero_items" class="form-label">         Funciones</label>
									<div class="d-flex" v-if="!vistaIsNuevo" >																												
										<a class="btn btn-sm btn-outline-primary d-flex align-items-center mr-2" @click="agregarItem(item_extra)">Añadir Artículos</a>
									</div>
									<div class="d-flex" v-else >																												
										<a class="btn btn-sm btn-outline-primary d-flex align-items-center mr-2" @click="agregarItem(item_extra)">Añadir Artículos</a>
										<a v-if="!vistaIsNuevo" class="btn btn-sm btn-outline-primary d-flex align-items-center" @click="eliminar_items()">Eliminar Artículos</a>
									</div>
								</div>
							</div>	
							<table v-if="!vistaIsNuevo" class="table table-separate table-head-custom table-checkable mb-5" id="datatable-archivos">
								<thead>
									<tr>								
										<th></th>
										<th>ARCHIVOS ADJUNTOS A LA COTIZACION</th>
										<th>OPCIONES</th>
									</tr>
								</thead>
								<tbody>
									<template v-for="(archivo, index) in cotizacion.ARCHIVOS">
										<tr role="row" class="odd">
											<td>{{index+1}}</td>
											<td>{{archivo.NOMBRE_ARCHIVO}}</td>
											<td><a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="download(archivo.ARCHIVO)"><i class="icon fas fa-file text-dark-50"></i></a><a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="eliminar_archivo_cotizacion(archivo.ID)"><i class="icon fas fa-trash text-dark-50"></i></a></td>									
										</tr>
									</template>
								</tbody>
							</table>	
							<div class="col-lg-12">
								<div id="dropzone_archivos" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
									<div class="dropzone-msg dz-message needsclick">
										<h3 class="dropzone-msg-title">
											Archivos
										</h3> 
										<span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
									</div>
								</div>
							</div>
							<div class="col-12 text-center py-5">
								<a @click="eliminar_archivo" id="remove_file_dropzone" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
							</div>	
							<div class="col-12 col-md-12 col-sm-12 mb-2 row" v-for="(items,index) in numero_items">
								<!--begin::Group-->
								<div class="col-1 col-md-1 col-sm-12 mb-2">
									<label for="item" class="form-label" style="width:100%">Artículo</label>
									<label for="item" class="form-label" style="width:50%">{{index+1}}</label>
								</div>
								<div class="col-10 col-md-10 col-sm-8 mb-4">
									<label for="descrip" class="form-label">Descripción Artículo {{index+1}}</label>
									<input type="text" class="form-control" :id="'descrip'+index" v-model="descripcion[index]" placeholder="Exposición detallada del producto o servicio que se solicita">
								</div>
								<div class="col-3 col-md-3 col-sm-12 mb-2">
									<label for="categoria" class="form-label">Categoria Artículo {{index+1}}</label>
									<select name="categoria" :id="'categoria'+index" v-model="categoria[index]" class="form-control">
										<option value="#">Selecciona categoría</option>
										<option value="producto">Producto</option>
										<option value="servicio">Servicio</option>
									</select>
								</div>        
								<div class="col-3 col-md-3 col-sm-12 mb-2">
									<label for="cantidad" class="form-label">Cantidad Artículo {{index+1}}</label>
									<input type="number" class="form-control" :id="'cantidad'+index" v-model="cantidad[index]" @change="onChangeH()" placeholder="Ingrese cuantos de este artículo desea">
								</div>
								<div class="col-3 col-md-3 col-sm-12 mb-2">
									<label for="precio" class="form-label">Precio Unitario</label>
									<input type="number" class="form-control" :id="'precio'+index" v-model="precio[index]" @change="onChangeH()" placeholder="Ingrese el precio unitario del artículo">
								</div>
								<div class="col-3 col-md-3 col-sm-12 mb-2">
									<label for="importe" class="form-label">Importe</label>
									<input type="text" class="form-control" v-model="importe[index]" :id="'importe'+index"  disabled>
								</div>	
								<div v-if="!vistaIsNuevo" class="col-4 col-md-4 col-sm-12 mb-12">
									
								</div>	
								<div v-if="!vistaIsNuevo" class="col-6 col-md-6 col-sm-12">
									<div class="col-8 col-md-8 col-sm-12 mb-12 d-flex justify-content-center">
										<a class="btn btn-sm btn-outline-danger" @click="eliminar_articulo_cotizacion(index)">Eliminar Artículo</a>
									</div>
								</div>

								<!-- <div v-if="!vistaIsNuevo" class="col-6 col-md-6 col-sm-12 mb-12">
									<a  class="btn btn-sm btn-outline-danger d-flex" @click="eliminar_items()">Eliminar Artículo</a>
								</div>	 -->
						
								<!--end::Group-->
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