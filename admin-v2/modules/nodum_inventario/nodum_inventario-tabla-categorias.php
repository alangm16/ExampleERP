<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Categorías</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" class="form-control" v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()" placeholder="Buscar categorías">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>					
				</div>
			</div>
			<span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
				{{total_de_resultados}} resultados
			</span>
			<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
				Sin resultados
			</span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar una categoría"> Agregar categoría </a>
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
									<th>CLAVE</th>
									<th>CLAVE</th>
									<th>NOMBRE CORTO</th>
									<th>NOMBRE LARGO</th>
									<th>ACCIONES</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_categorias.length > 0">
									<tr v-for="categoria in lista_categorias">
										<td>{{categoria.ID}}</td>
										<td>{{categoria.CLAVE_INTERNA_CATEGORIA}}</td>
										<td>{{categoria.NOMBRE_CORTO_CATEGORIA}}</td>
										<td>{{categoria.NOMBRE_LARGO_CATEGORIA}}</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="show_modal_editar(categoria.ID ,categoria.CLAVE_INTERNA_CATEGORIA, categoria.NOMBRE_CORTO_CATEGORIA, categoria.NOMBRE_LARGO_CATEGORIA)">Editar</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" @click="eliminar_categoria(categoria.ID, categoria.CLAVE_INTERNA_CATEGORIA)">Eliminar</a>
												</div>
											</div>
										</td>
									</tr>
								</template>
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"><i class="fa fa-info-circle"></i> No se han encontrado resultados.</h2>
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

<!-- Modal-->
<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agregar categoría</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
					<label>
						Clave interna<span class="text-danger">*</span>
					</label>
					<input v-model="CLAVE_INTERNA_CATEGORIA" type="text" required class="form-control" placeholder="Define una clave de uso interno para tu nueva categoría">
				</div>
				<div class="form-group">
					<label>
						Nombre corto<span class="text-danger">*</span>
					</label>
					<input v-model="NOMBRE_CORTO_CATEGORIA" type="text" required class="form-control" placeholder="Escribe el nombre de la categoría nueva">
				</div>
				<div class="form-group">
					<label>
						Nombre largo
					</label>
					<input v-model="NOMBRE_LARGO_CATEGORIA" type="text" required class="form-control" placeholder="Nombre largo de uso opcional">
				</div>
            </div>
            <div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button  type="button" class="btn btn-primary font-weight-bold" @click="guardar_categoria()">Guardar</button>
            </div>
        </div>
    </div>
</div>

