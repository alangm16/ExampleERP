<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Características</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<!-- <div class="ml-2">
				<select  class="form-control form-control-sm form-control-solid" v-model="tipo_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un tipo de pago">
					<option value="null">Todos los tipo de pago</option>
					<option value="EFECTIVO">EFECTIVO</option>
					<option value="DEPOSITO">DEPOSITO</option>
					<option value="TRANSFERENCIA">TRANSFERENCIA</option>
				</select>
			</div>
			<div class="ml-2">
				<span class="px-3 font-size-base ml-2" >Desde: </span>
			</div>
			<div class="ml-2">
				<input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_inicial">
			</div>

			<div class="ml-2">
				<span class="px-3 font-size-base ml-2" >Hasta: </span>
			</div>
			<div class="ml-2">
				<input type="date" class="form-control form-control-sm form-control-solid"  v-model="fecha_final">
			</div>

			<div class="ml-2">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div> -->
			<span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
				{{total_de_resultados}} resultados
			</span>
			<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
				Sin resultados
			</span>
			<!-- Terminan filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar una caracteristica"> Agregar característica </a>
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
						<table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas">
							<thead>
								<tr>
									<th>ID</th>
									<th>CARACTERÍSTICA</th>
									<th>DESCRIPCIÓN</th>
									<th>FECHA</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_caracteristicas.length > 0">
									<tr v-for="caracteristicas in lista_caracteristicas">
										<td>
											{{ caracteristicas.ID }}
										<td>
											{{ caracteristicas.CARACTERISTICA }}
										</td>
										<td>
											{{ caracteristicas.DESCRIPCION }}
										</td>
										<td>
											{{ formatear_fecha(caracteristicas.FECHA_CREACION) }}
                                        </td>
										<td>
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="show_modal_editar(caracteristicas.ID, caracteristicas.CARACTERISTICA, caracteristicas.DESCRIPCION)">Editar</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_caracteristica(caracteristicas.ID)">Eliminar</a>
											    </div>
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
										</td>
									</tr>
                        		</template>
							</tbody>
						</table>
						<!--end: Datatable-->
						<div v-if="lista_caracteristicas.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" >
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

<!-- Modal-->
<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agregar cateracterística</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
					<label>
						CARACTERISTICA
						<span class="text-danger">*</span>
					</label>
					<input type="text" v-model="CARACTERISTICA"  class="form-control" placeholder="ej. Autor">
					<span class="form-text text-muted">
						Ingresa el nombre de la característica que deseas agregar
					</span>
				</div>
				<div class="form-group">
					<label>
						DESCRIPCION<span class="text-danger">*</span>
					</label>
					<textarea name="" id="" cols="30" rows="10" class="form-control" v-model="DESCRIPCION" placeholder="Ingresa una descripción de la característica">

					</textarea>
				</div>
            </div>
            <div class="modal-footer">
            	<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button  type="button" class="btn btn-primary font-weight-bold" @click="guardar_caracteristica()">Guardar</button>
            </div>
        </div>
    </div>
</div>

