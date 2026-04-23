<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Certificados</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Busca por sku, nombre, desc.." class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"></rect>
											<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
											<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
										</g>
									</svg>
								</span>
							</span>
						</div>
					</div>					
				</div>
				<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
					Buscar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">	
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto"> Nuevo certificado </a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>


<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
        <!-- <p>Un QR</p>
        <div id="qr" name="qr"></div> -->
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-productos">
							<thead>
								<tr>
                                    <th>QR</th>									
									<th>Nombre</th>
									<th>Hash</th>
									<th>Equipo</th>
									<th>Periodo</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="c in certificados">
									<tr role="row" class="odd">
										<!-- <td class="dtr-control" tabindex="0" style="">
											{{p.ID}}
										</td> -->	
										<td>
											<span style="width: 250px;">
												<div class="d-flex align-items-center">
													<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                                                        <div ref="qr_gato" name="qr" :data-hash="'http://certificado.clevercloud.mx/validar/'+c.HASH_VALIDACION"></div>
													</div>
												</div>
											</span>
										</td>
                                        <td>
											<div class="font-weight-bold text-muted">
                                                {{c.NOMBRE_INTERN}}
											</div>
										</td>
                                        <td>
											<div class="font-weight-bold text-muted">
                                                {{c.HASH_VALIDACION}}
											</div>
										</td>
										<td>
											<div class="font-weight-bold text-muted">
												{{c.EQUIPO}}
											</div>
										</td>
										<td>
											<div class="font-weight-bold text-muted">
												{{c.PERIODO}}
											</div>
										</td>
										<td>
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
											        <a class="dropdown-item" @click="show_modal_editar(c.ID)" >ver detalles</a>
											        <div class="dropdown-divider"></div>
											        <a class="dropdown-item" @click="eliminar_registro(c.ID)">eliminar</a>
											    </div>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
							        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-back icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-arrow-back icon-xs"></i> anterior
							        </a>

							        <span class="text-muted ml-20 mr-20 mt-5">Página {{pagina_actual}} de {{total_de_paginas}}</span>

							        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-next icon-xs"></i>
							        </a>
							    </div>
							</div>
							<!--end:: Pagination-->
						</div>
					</div>
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>

<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="vue-modal-insertar-editar" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Nuevo certificado</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<div v-show="!read_only" class="col-lg-4" style="text-align: center;">
                        <div class="img-fluid" name="qr_ver" id="qr_ver"></div>
					</div>
					<div :class="{'col-lg-8' : !read_only, 'col-lg-12' : read_only}">
						<div class="row">
							<div class="col-lg-6">
								<label>Nombre<span class="text-danger">*</span></label>
								<input :disabled="!read_only" v-model="NOMBRE" type="text" class="form-control" placeholder="">
								<span class="form-text text-muted">Nombre Completo</span>
							</div>
							<div class="col-lg-6">
								<label>Equipo<span class="text-danger">*</span></label>
								<select :disabled="!read_only" v-model="EQUIPO" class="form-control">
									<option value="" selected></option>
									<option>Rojo</option>
                                    <option>Azul</option>
                                    <option>Verde</option>
                                    <option>Naranja</option>
									<option>Kubotix</option>
									<option>Investigación</option>
								</select>
								<span class="form-text text-muted">Añadir más opciones via código.</span>
							</div>
							<div class="col-lg-6 mt-5">
								<label>Periodo<span class="text-danger">*</span></label>
								<input :disabled="!read_only" v-model="PERIODO" type="text" class="form-control" placeholder="">
                                <span class="form-text text-muted">ej. 02/2022 - 04/2024</span>
							</div>
							<div class="col-lg-6 mt-5">
								<label>Hash</label>
								<input disabled v-model="HASH" type="text" class="form-control" placeholder="">
                                <span class="form-text text-muted">Se genera automáticamente.</span>
							</div>
						</div>
					</div>
				</div>
			
			</div>
			<div v-show="read_only" class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
				<button type="button" @click="guardar()" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
    </div>
</div>


<?= 
// Búsqueda
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "'.$_REQUEST['b'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?= 
// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>