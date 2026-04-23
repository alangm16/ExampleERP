<script src="https://unpkg.com/vue-select@latest"></script>
<link rel="stylesheet" href="https://unpkg.com/vue-select@latest/dist/vue-select.css">

<style>
	/* Estilos para el v-select */
	 .v-select .vs__dropdown-toggle{
        display: block;
        width: 100%;
        height: calc(1.5em + 1.3rem + 2px);
        padding: 0.65rem 1rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #3F4254;
        background-color: #ffffff;
        background-clip: padding-box;
        border: 1px solid #E4E6EF;
        border-radius: 0.42rem;
        -webkit-box-shadow: none;
        box-shadow: none;
        -webkit-transition: border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        transition: border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        display: flex;
        flex-direction: row;
    }

	.vs--disabled .vs__dropdown-toggle, .vs--disabled input {
        background-color: #F3F6F9 !important;
        opacity: 0.6;
        cursor: not-allowed;
    }
    .vs--disabled .vs__actions{
        display: none;
    }

	.vs__selected-options .vs__search, .vs__selected-options .vs__selected{
        margin: 0;
        padding: 0;
    }
    .vs__selected-options{
        overflow: hidden; /* solo para que el nombre del equipo no sobre salga cuando este seleccionado */
    }
    .vs__actions{
        padding-top: 0;
    }

    /* Estilos personalizados para la barra de búsqueda DataTable */
    #datatable-colaboradores_filter input {
        width: 100% !important; /* Establece tu propio ancho */
        height: 30px; /* Ajusta la altura según tus necesidades */
        padding: 3px; /* Ajusta el relleno según tus necesidades */
        box-sizing: border-box; /* Incluye el relleno y el borde en el ancho total */
    }

    /* Estilos adicionales si es necesario */
    #datatable-colaboradores_filter {
        margin-bottom: 10px; /* Puedes ajustar el margen inferior según tus necesidades */
        overflow: hidden; /* Puedes ajustar el desbordamiento según tus necesidades */
    }

	.modal-body {
        overflow-y: auto; /* Agrega desplazamiento vertical cuando sea necesario */
        max-height: 70vh; /* Establece una altura máxima para el desplazamiento vertical */
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5"> 
					Solicitud de EPIs y Ropa de Trabajo
				</h6>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button  type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" @click="generarSolicitud()" data-toggle="tooltip" data-placement="top" data-original-title="Guardar datos"> 
					Generar solicitud	
				</button>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="padding: 0px; position: relative; top: -15px; width: 100%; height: 80vh; overflow-y: auto;">
				
				<!--begin::Card body-->
				<div class="card-body">
					<div class="form-group row mb-4">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Tipo de solicitud</label>
                            <v-select class="w-100" :options="tipos_solicitud" v-model="vista_mostrar" :reduce="solicitud => solicitud.ID" label="RAZON_SOCIAL" placeholder="Seleccione el tipo de solicitud"></v-select>
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold">Folio de solicitud</label>
                            <input type="text" class="form-control" disabled v-model="folio"/>
                        </div>
                    </div>

					<form class="form">
						<!-- <div class="card-body"> -->
							<div class="form-group row">
								<div class="col-md-6">
									<label v-if="vista_mostrar == 0">Buscar EPIs</label>
									<label v-else>Buscar Ropa de Trabajo</label>
									
									<div class="input-group">
										
										<div class="input-group-prepend">
											<button class="btn btn-primary" type="button" @click="show_modal_buscar_eppepc()">Buscar</button>
										</div>
										<input v-if="vista_mostrar == 0" type="text" class="form-control" placeholder="Selecciona EPP/EPC" disabled>
										<input v-else type="text" class="form-control" placeholder="Selecciona ropa de trabajo" disabled>
	
										<div class="input-group mt-3" v-if="cantidades_fijas">
											<input type="text" class="form-control" placeholder="Ingresa tu nombre COMPLETO" v-model="nombre_solicitante">
										</div>
									</div>
								</div>
										
								<div class="col-md-6 d-flex align-items-end" v-if="!solicitudes">
									<button
										class="btn btn-light-primary font-weight-bold px-6"
										@click="agregarFilaVacia"
										data-toggle="tooltip"
										data-placement="top"
										:data-original-title="vista_mostrar == 0 ? 'Agregar EPIs' : 'Agregar Ropa Trabajo'"
									>
										<i class="fas fa-plus mr-1"></i>
										{{ vista_mostrar == 0 ? 'Agregar EPI' : 'Agregar ropa de trabajo' }}
									</button>
								</div>

								<!-- <button v-if="vista_mostrar == 0 && !solicitudes"  @click="agregarFilaVacia()" name="generate_table" type="button" class="btn btn-primary font-weight-bold btn-sm mr-3"  data-toggle="tooltip" data-placement="top" data-original-title="Agregar EPIs"> 
									Agregar
								</button>
							
								<button v-else-if="vista_mostrar == 1 && !solicitudes"  name="generate_table"  @click="agregarFilaVacia()" type="button" class="btn btn-primary font-weight-bold btn-sm mr-3"  data-toggle="tooltip" data-placement="top" data-original-title="Agregar Ropa Trabajo"> 
									Agregar	
								</button> -->						
										
							</div>
							<div class="example-preview mt-5">
								<div class="table-responsive-lg">

									<h3 class="text-center mx-auto mb-5" v-if="vista_mostrar == 0">EPIs Solicitados</h3>
									<h3 class="text-center mx-auto mb-5" v-else>Ropa de Trabajo Solicitada</h3>

									<table class="table table-bordered" id="datatable-solicitud">																			
										<thead>											
											<tr>
												<th scope="col">No.</th>
												<th scope="col">Nombre</th>
												<th scope="col">Tecnología</th>
												<th scope="col">Sitio</th>
												<th scope="col">Razón Social</th>
												<th scope="col">Cantidad</th>
												<th scope="col">Talla</th>
												<th scope="col">Comentarios</th>												
											</tr>
										</thead>
										<tbody v-if="articulos_solicitados.length == 0">
											<th scope="col" colspan="9">Sin selecciones.</th>
										</tbody>
										<tbody v-else>
											<template v-for="(articulo, index) in articulos_solicitados">
												<tr>
													<th scope="row" style="width: 30px;">{{index + 1}}</th>

													<td v-if= "articulo.EDITANDONOMBRE == ''" style="width: 150px;">
														<div class="checkbox-inline align-items-center justify-content-center">
															<input type="text" class="form-control col-12"  v-model="articulo.NOMBRE" >
														</div>
													</td>
													<td v-else style="width: 150px;" >{{articulo.NOMBRE}}</td>
													

													<td >{{articulo.SITIO.TECNOLOGIA}}</td>
													
													<td style="width: 150px;" v-if="!cantidades_fijas">
														<select id="select_sitio" class="form-control" v-model="articulo.SITIO">
															<option v-for="sitio in sitios" :value="sitio" :key="sitio.id">{{sitio.SITIO}}</option>
														</select>
													</td>

													<td style="width: 150px;" v-else>
														<select id="select_sitio_fijo" class="form-control" v-model="articulo.SITIO" @change="cantidadFija(articulo, articulo.SITIO, index)">
															<option v-for="sitio in sitios" :value="sitio" :key="sitio.id">{{sitio.SITIO}}</option>
														</select>
													</td>
												
													<td >{{articulo.SITIO.RAZON_SOCIAL}}</td>

													<td style="width: 100px" v-if="!cantidades_fijas">
														<div class="checkbox-inline align-items-center justify-content-center">
															<input type="number" class="form-control col-12" v-model="articulo.CANTIDAD">
														</div>
													</td>

													<!-- <td style="width: 100px" v-else>
														<div class="checkbox-inline align-items-center justify-content-center">
															<input type="text" class="form-control col-12" v-model="articulo.CANTIDAD" disabled>
														</div>
													</td> -->

													<td style="width: 100px" v-else>
														<div class="checkbox-inline align-items-center justify-content-center">
															<input type="number" class="form-control col-12" v-model="articulo.CANTIDAD" :min="0" :max="cantidad">
														</div>
													</td>
													
													<td v-if="articulo.EDITANDOTALLAS == ''" style="width: 150px;">
														<div class="checkbox-inline align-items-center justify-content-center">
															<input type="text" class="form-control col-12" v-model="articulo.TALLA" >
														</div>
													</td>
													<td v-else-if="articulo.TALLAS == []" style="width: 150px;">
													</td>
													<td v-else-if="articulo.TALLAS !== []" style="width: 150px;">
														<select id="select_talla" class="form-control" v-model="articulo.TALLA">
															<option v-for="talla in articulo.TALLAS">{{talla}}</option>
														</select>
													</td>
													

													<td style="width: 400px;">
														<div class="checkbox-inline align-items-center justify-content-center">
															<input type="text" class="form-control col-12" v-model="articulo.COMENTARIOS">
														</div>
													</td>	

													<td style="display: flex; justify-content: center; align-items: center;">
														<button type="button" class="btn btn-danger btn-sm" @click="eliminar_EPI(index)">
															<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="25" height="25" viewBox="0 0 24 24" stroke-width="1.5" stroke="#ffffff" fill="none" stroke-linecap="round" stroke-linejoin="round">
																<path stroke="none" d="M0 0h24v24H0z" fill="none"/>
																<path d="M4 7l16 0" />
																<path d="M10 11l0 6" />
																<path d="M14 11l0 6" />
																<path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
																<path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
															</svg>
														</button>
													</td>	

												</tr>
											</template>																						
										</tbody>
									</table>

									<table class="table table-bordered" id="datatable-solicitud-excel" :data-cols-width="colum_excel" style="display: none;">																			
										<thead>	
											<tr></tr>
											<tr></tr>
											<tr>
												<th></th>
												<th>Solicitado por:</th>
												<th>{{ajeno.NOMBRE}}</th>
											</tr>
											<tr></tr>										
											<tr>												
												<th scope="col">No.</th>
												<th scope="col">Nombre</th>
												<th scope="col">Tecnología</th>
												<th scope="col">Sitio</th>
												<th scope="col">Razón Social</th>
												<th scope="col">Cantidad</th>
												<th scope="col">Talla</th>
												<th scope="col">Comentarios</th>												
											</tr>
										</thead>
										<tbody v-if="articulos_solicitados.length == 0">
											<th scope="col" colspan="9">Sin selecciones.</th>
										</tbody>
										<tbody v-else>
											<template v-for="(articulo, index) in articulos_solicitados">
												<tr>													
													<th scope="row" style="width: 30px;">{{index + 1}}</th>
													<td style="width: 150px;">{{articulo.NOMBRE}}</td>
													<td style="width: 100px;" class="text-center">{{articulo.SITIO.TECNOLOGIA}}</td>
													<td style="width: 150px;" class="text-center">{{articulo.SITIO.SITIO}}</td>
													<td>{{articulo.SITIO.RAZON_SOCIAL}}</td>
													<td style="width: 100px">{{articulo.CANTIDAD}}</td>
													<td v-if="articulo.TALLAS != ''" style="width: 150px;">{{articulo.TALLA}}</td>
													<td v-else></td>
													<td style="width: 400px;">{{articulo.COMENTARIOS}}</td>																							
												</tr>
											</template>																						
										</tbody>
									</table>

								</div>
							</div>
							<div  v-if="articulos_solicitados.length != 0" class="col-lg-12 mb-5 text-right">									
								<button type="button" class="btn btn-danger mr-2" @click="vaciar_encontrados()">Vaciar seleccionados</button>
							</div>							
						<!-- </div> -->
					</form>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>

    <div class="modal fade bd-example-modal-lg" id="modal-buscar-eppepc" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-buscar-eppepc-label" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-buscar-eppepc-label" v-if="vista_mostrar == 0">Seleccionar EPIs</h5>
					<h5 class="modal-title" id="modal-buscar-eppepc-label" v-else>Seleccionar Ropa de Trabajo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div>                                               
						<div class="card card-custom">
							<div class="card-body pt-md-8 px-md-15">
								<!--begin: Datatable-->
								<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-colaboradores">
									<thead>
										<tr>											
											<th>Nombre</th>											
											<th>Tallas</th>											
											<th></th>
										</tr>
									</thead>
								</table>
								<!--end: Datatable-->
							</div>
						</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>                                           
                </div>
            </div>
        </div>
    </div>
	<div class="modal fade bd-example-modal-lg" id="modal-formulario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-formulario" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">                    
					<h5 class="modal-title" id="modal-formulario">Gestión EPP</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
	            <div class="modal-body" >
					<div class="form-group row" style="height: 45vh; overflow-y: auto;">
							<div class="col-lg-12 mb-5">
								<h3>Datos Generales:</h3>
							</div>							
							<div class="col-lg-12">
								<label>1.- Escribe tu nombre completo:<span class="text-danger">*</span></label>
								<div>
									<input type="text" class="form-control" placeholder="Nombre completo" v-model="ajeno.NOMBRE">
								</div>
								<span class="form-text text-danger" v-show="campo_restante.NOMBRE==true">Este campo es obligatorio.</span>
							</div>
							<div class="col-lg-12 mt-3">
								<label>2.- Escribe tu correo Enel (Si aún no tienes correo Enel, escribe NA)<span class="text-danger">*</span></label>
								<input type="text" class="form-control" placeholder="Escribe tu correo" v-model="ajeno.CORREO">
								<span class="form-text text-danger" v-show="campo_restante.CORREO==true">Este campo es obligatorio.</span>
							</div>
							<div class="col-lg-12 mt-3">
								<label>3.- Selecciona tu área (en caso de no encontrarla, selecciona **Otra**)<span class="text-danger">*</span></label>				
								<select v-model="ajeno.AREA" class="form-control datatable-input" >
									<option value="" disabled selected>Selecciona tu área</option>
									<template v-for="a in areas">
										<option :value="a.AREAS">{{a.AREAS}}</option>
									</template>
								</select>		
								<span class="form-text text-danger" v-show="campo_restante.AREA==true">Este campo es obligatorio.</span>							
							</div>		
							<div class="col-lg-12 mt-3">
								<label>4.- Si seleccionaste **Otra**; por favor, indícanos cuál es tu área</label>
								<input type="text" class="form-control" placeholder="Si seleccionaste **Otra**; por favor, indícanos cuál es tu área" v-model="ajeno.OTRO_AREA">
								<span class="form-text text-danger" v-show="campo_restante.OTRO_AREA==true">Este campo es obligatorio.</span>							
							</div>			
							<div class="col-lg-12 mt-3">
								<label>5.- Selecciona tu lugar de Trabajo (Donde radicas)<span class="text-danger">*</span></label>				
								<select v-model="ajeno.SITIO" class="form-control datatable-input" >
									<option value="" disabled selected>Selecciona tu sitio</option>
									<template v-for="s in sitios">
										<option :value="s.SITIO">{{s.SITIO}}</option>
									</template>
								</select>	
								<span class="form-text text-danger" v-show="campo_restante.SITIO==true">Este campo es obligatorio.</span>								
							</div>		
							<div class="col-lg-12 mt-3">
								<label>6.- Escribe el nombre de tu jefe directo<span class="text-danger">*</span></label>
								<input type="text" class="form-control" placeholder="Escribe el nombre de tu jefe directo" v-model="ajeno.JEFE">
								<span class="form-text text-danger" v-show="campo_restante.JEFE==true">Este campo es obligatorio.</span>
							</div>	
							<div class="col-lg-12 mt-3">
								<label>7.- Selecciona la opción que corresponda según sea el caso<span class="text-danger">*</span></label>
								<div class="ml-5">
									<input type="radio" id="nuevoIngreso" value="Nuevo Ingreso (Oficinas CDMX)" v-model="ajeno.SITUACION">
									<label for="nuevoIngreso">Nuevo Ingreso (Oficinas CDMX)</label>
								</div>
								<div class="ml-5">
									<input type="radio" id="visitaSitio" value="Voy de visita a Sitio" v-model="ajeno.SITUACION">
									<label for="visitaSitio">Voy de visita a Sitio</label>
								</div>
								<span class="form-text text-danger" v-show="campo_restante.SITUACION==true">Este campo es obligatorio.</span>
							</div>		
							<div class="col-lg-12 mt-3">
								<label>8.- ¿Con que perioricidad vas a Sitio?<span class="text-danger">*</span></label>
								<div class="ml-5">
									<input type="radio" id="nuevoIngreso" value="Menos de 2 veces al mes" v-model="ajeno.PERIORICIDAD">
									<label for="2veces">Menos de 2 veces al mes</label>
								</div>
								<div class="ml-5">
									<input type="radio" id="visitaSitio" value="Más de 3 veces al mes" v-model="ajeno.PERIORICIDAD">
									<label for="3veces">Más de 3 veces al mes</label>
								</div>
								<div class="ml-5">
									<input type="radio" id="visitaSitio" value="Visitas constantes sitio en distintas fechas" v-model="ajeno.PERIORICIDAD">
									<label for="distintas">Visitas constantes sitio en distintas fechas</label>
								</div>
								<span class="form-text text-danger" v-show="campo_restante.PERIORICIDAD==true">Este campo es obligatorio.</span>
							</div>
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
								<label>9.- Indica la fecha de tu primer visita<span class="text-danger">*</span></label>
								<input type="date" class="form-control" v-model="ajeno.PRIMER_VISITA">
								<span class="form-text text-danger" v-show="campo_restante.PRIMER_VISITA==true">Este campo es obligatorio.</span>
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
								<label>10.- Selecciona el Sitio al que irás de visita (Si vas a varios sitios o no vas a un sitio de Enel o Enel MX selecciona *Otro)<span class="text-danger">*</span></label>				
								<select v-model="ajeno.VISITA" class="form-control datatable-input" >
									<option value="" disabled selected>Selecciona el sitio que visitas</option>
									<template v-for="s in sitios">
										<option :value="s.SITIO">{{s.SITIO}}</option>
									</template>
									<option value="*Otro">*Otro</option>
								</select>	
								<span class="form-text text-danger" v-show="campo_restante.SITIO==true">Este campo es obligatorio.</span>								
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
								<label>11.- Si seleccionaste *Otro Indica a que sitio irás</label>
								<input type="text" class="form-control" placeholder="Si seleccionaste *Otro Indica a que sitio irás" v-model="ajeno.OTRO_VISITA">
								<span class="form-text text-danger" v-show="campo_restante.OTRO_VISITA==true">Este campo es obligatorio.</span>	
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD == 'Visitas constantes sitio en distintas fechas'">
								<label>12.- Indica la actividad o actividades que realizarás en tu visita a Sitio</label>
								<textarea class="form-control" placeholder="Indica la actividad o actividades que realizarás en tu visita a Sitio" v-model="ajeno.ACTIVIDAD"></textarea>
								<span class="form-text text-danger" v-show="campo_restante.ACTIVIDAD==true">Este campo es obligatorio.</span>
							</div>	
							<!--INICIA SEGUNDA ETAPA DEL CUESTIONARIO -->
							<div class="col-lg-12 mt-5 mb-5" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<h3>Fecha de Visita:</h3>
							</div>		
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<label>9.- Selecciona el Sitio al que irás de visita (Si vas a varios sitios o no vas a un sitio de Enel o Enel MX selecciona *Otro)<span class="text-danger">*</span></label>				
								<select v-model="ajeno.VISITA" class="form-control datatable-input" >
									<option value="" disabled selected>Selecciona el sitio que visitas</option>
									<template v-for="s in sitios">
										<option :value="s.SITIO">{{s.SITIO}}</option>
									</template>
									<option value="*Otro">*Otro</option>
								</select>	
								<span class="form-text text-danger" v-show="campo_restante.VISITA==true">Este campo es obligatorio.</span>								
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<label>10.- Indica en que fecha irás de visita a Sitio<span class="text-danger">*</span></label>
								<input type="date" class="form-control" v-model="ajeno.PRIMER_VISITA">
								<span class="form-text text-danger" v-show="campo_restante.PRIMER_VISITA==true">Este campo es obligatorio.</span>
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<label>11.- Si seleccionaste *Otro Indica a que sitio irás</label>
								<input type="text" class="form-control" placeholder="Si seleccionaste *Otro Indica a que sitio irás" v-model="ajeno.OTRO_VISITA">			
								<span class="form-text text-danger" v-show="campo_restante.OTRO_VISITA==true">Este campo es obligatorio.</span>						
							</div>	
							<div class="col-lg-12 mt-3" v-if="ajeno.PERIORICIDAD != 'Visitas constantes sitio en distintas fechas' && ajeno.PERIORICIDAD != ''">
								<label>12.- Indica la actividad o actividades que realizarás en tu visita a Sitio</label>
								<textarea class="form-control" placeholder="Indica la actividad o actividades que realizarás en tu visita a Sitio" v-model="ajeno.ACTIVIDAD"></textarea>
								<span class="form-text text-danger" v-show="campo_restante.ACTIVIDAD==true">Este campo es obligatorio.</span>
							</div>	
					</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal" @click="limpiarRestantes">Cerrar</button>     
					<button type="button" class="btn btn-primary font-weight-bold"  @click="guardarAjeno()">Generar Solicitud</button>                                           
                </div>
            </div>
        </div>
    </div>
	<!-- Modal-->

</div> 

<?= $_REQUEST['id'] ? '
	<script>var id = '.$_REQUEST['id'].'</script>' : '
	<script>var id = null; </script>'
?>
<?= $_REQUEST['equipo'] ? '
	<script>var equipo = '.$_REQUEST['equipo'].'</script>' : '
	<script>var equipo = null; </script>'
?>