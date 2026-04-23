<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Categorias</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
            <div class="ml-5" style="width: 200px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="buscar" id="kt_subheader_search_form" placeholder="Buscar " class="form-control">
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

            <div class="ml-2" style="width: 7%">
				<span class="px-3 font-size-base ml-2" >Desde: </span>
			</div>
			<div class="ml-2" style="width: 12%">
				<input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_inicial">
			</div>

			<div class="ml-2" style="width: 7%">
				<span class="px-3 font-size-base ml-2" >Hasta: </span>
			</div>
			<div class="ml-2" style="width: 12%">
				<input type="date" class="form-control form-control-sm form-control-solid"  v-model="fecha_final">
			</div>

			<div class="ml-2">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
				{{total_de_resultados}} resultados
			</span>
			
			<!-- Terminan filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Crear una nueva categoria">Agregar categoria</a>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="height: 100%;">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-categoria">
							<thead>
								<tr>
									<th>ID</th>
									<th>NOMBRE</th>
									<th>DESCRIPCION</th>
									<th>FECHA</th>
                                    <th>TIPO</th>
                                    <th>ORDEN</th>
									<th class="text-center">ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_categorias.length > 0">
									<tr v-for="categoria in lista_categorias" class="text-justify">
										<td>
                                            {{categoria.ID}}
                                        </td>
                                        <td>
                                            {{categoria.NOMBRE_CATEGORIA}}
                                        </td>
											
										<td>
                                            {{categoria.DESCRIPCION}}
										</td>

										<td>
                                            {{categoria.FECHA_CREACION}}
                                        </td>

										<td>
											<span class="label label-inline label-light-primary font-weight-bold" v-if="categoria.TIPO === 'INGRESO'">
                                        		{{ categoria.TIPO }}
                                    		</span>
                                    		<span class="label label-inline label-light-danger font-weight-bold" v-else="categoria.TIPO === 'EGRESO'" >
                                        		{{ categoria.TIPO }}
                                    		</span>
                                            
										</td>

										<td>
											<span class="label label-inline label-light-primary font-weight-bold" v-if="categoria.ORDEN === '1'">
												{{categoria.ORDEN == 1? 'PRIMARIA' : categoria.ORDEN == 2? 'SECUNDARIA' : 'Desconocido'}}
                                    		</span>
                                    		<span class="label label-inline label-secondary font-weight-bold" v-else="categoria.ORDEN === '2'">
												{{categoria.ORDEN == 1? 'PRIMARIA' : categoria.ORDEN == 2? 'SECUNDARIA' : 'Desconocido'}}
                                    		</span>
											
                                        </td>

										<td class="text-center">
											<div class="btn-group dropdown" v-if="categoria.ELIMINABLE == 1">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="show_modal_editar(categoria.ID, categoria.NOMBRE_CATEGORIA, categoria.DESCRIPCION, categoria.TIPO, categoria.ORDEN)">Editar</a>
													<div class="dropdown-divider" ></div>
													<a class="dropdown-item" @click="eliminar_categoria(categoria.ID)">Eliminar</a>
											    </div>
											</div>
											<div class="text-center" v-else>
												-
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
                        		</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div v-if="lista_categorias.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" style="width: 110px;">
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
							        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-back icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
							        </a>

							        <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>

							        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	Siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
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

<!-- Start of Modal -->
<div class="modal fade" id="vue-modal-insertar-editar">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Agregar categoria</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
            <div class="container-fluid">
                <div class="row mb-3">
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Nombre<span class="text-danger">*</span></label>
							<input type="text" v-model="nombre" maxlength="100" class="form-control" placeholder="ej. Nombre">
							<small class="form-text text-muted">Nombre de la categoria.</small>
						</div>
					</div>
					<div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label>Descripción<span class="text-danger">*</span></label>
							<input type="text" v-model="descripcion" maxlength="100" class="form-control" placeholder="ej. Descripción que ayude a identificar una categoria">
							<small class="form-text text-muted">Descripción de las categoria.</small>
						</div>
					</div>
                    <div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label class="d-block">Orden<span class="text-danger">*</span></label>
							<select class="form-control" v-model="orden_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un orden">
								<option disabled selected style="display:none;" value="">Seleccione una orden</option>
								<option v-for="orden in lista_orden" :value="orden.ORDEN">{{orden.DESCRIPCION}}</option>
							</select>
							<small class="form-text text-muted"></small>
						</div>
					</div>
                    <div class="modal-body pb-0 col-6">
						<div class="form-group mb-0">
							<label class="d-block">Tipo<span class="text-danger">*</span></label>
							<select class="form-control" v-model="tipo_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Seleccione un tipo">
								<option disabled selected style="display:none;" value="">Seleccione un tipo</option>
								<option value="INGRESO">INGRESO</option>
								<option value="EGRESO">EGRESO</option>
							</select>
							<small class="form-text text-muted"></small>
						</div>
					</div>
		
                </div>
				
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button @click="guardar_categoria()" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>