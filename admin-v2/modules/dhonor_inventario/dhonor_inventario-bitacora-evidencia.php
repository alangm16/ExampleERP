<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search-merma" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark mt-2 mb-2 mr-5">Merma</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="ml-5" style="width: 211px;">
				<div class="input-group input-group-sm input-group-solid">
					<input id="busqueda-merma" v-on:keyup.enter="buscar()" v-model="busqueda" type="text"
						placeholder="Buscar por producto" class="form-control" data-toggle="tooltip"
						data-placement="top">
				</div>
			</div>

			<div class="ml-7 btn-group">
				<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button"
					data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					+
					<i class="fas fa-filter icon-sm"></i>
					Filtros
				</button>
				<div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
					<form class="px-8 py-8">
						<div class="row">
							<div class="col-6">
								<div class="form-group">
									<label>A partir de fecha ...</label> <br>
									<input type="date" class="form-control form-control-sm form-control-solid"
										v-model="fecha_inicial">
								</div>
							</div>
							<div class="col-6">
								<div class="form-group">
									<label>Hasta la fecha ...</label> <br>
									<input type="date" class="form-control form-control-sm form-control-solid"
										v-model="fecha_final">
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>

			<div class="ml-2">
				<a @click="buscar()" class="btn btn-primary btn-sm font-weight-bold"
					data-toggle="tooltip" data-placement="top"> Buscar</a>
			</div>

			<div class="ml-2">
				<a @click="limpiar_filtros()" class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default"
					data-toggle="tooltip" data-placement="top" title="Limpiar filtros"> Limpiar</a>
			</div>

			<span class="text-dark-50 font-weight-bold ml-15" id="kt_subheader_total_merma">
				{{total_de_resultados}} resultados
			</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<a @click="exportar_excel()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">
				<i class="fas fa-file-excel text-success mr-2"></i>
				Exportar Excel
			</a>
		</div>
		<!--end::Toolbar-->
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content-merma"
	style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable"
							id="datatable-movimientos-merma">
							<thead>
								<tr>
									<!-- <th>ID</th> -->
									<th style="width: 8%;">Movimiento</th>
									<th style="width: 20%;">Producto</th>
									<th style="width: 15%;">Existencias</th>
									<th style="width: 10%;">Usuario y fecha</th>
									<th style="width: 10%;">Opciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="movimientos.length > 0">
									<tr v-for="m in movimientos" role="row" class="odd">
										<!-- <td class="dtr-control" tabindex="0" style="">
											{{m.ID}}
										</td> -->
										<td>
											<span class="badge badge-primary font-weight-bold">{{m.TIPO_MOVIMIENTO}}</span>
											<div class="font-weight-bold text-muted mt-1">
												{{m.MOTIVO_MOVIMIENTO}}
											</div>
										</td>
										<td>
											<div class="font-weight-bold text-primary">{{m.NOMBRE_PRODUCTO}}</div>
											<div class="font-weight-bold text-muted">
												Almacén: {{m.NOMBRE_ALMACEN}}
											</div>
											<div class="font-weight-bold text-muted">
												SKU: {{m.SKU_PRODUCTO}}
											</div>
										</td>
										<td>
											<div class="font-weight-bold text-muted">
												Existencias antes: {{m.EXISTENCIA_ANTERIOR}}
											</div>
											<div class="font-weight-bold text-muted">
												Movimiento: {{m.CANTIDAD}}
											</div>
											<div class="font-weight-bold">
												Existencias después: <span class="font-weight-bold text-primary">{{m.EXISTENCIA_NUEVA}}</span>
											</div>
										</td>
										<td>
											<div class="font-weight-bold">
												<span class="font-weight-bold text-primary">{{m.FECHA_MOVIMIENTO}}</span>
											</div>
											<div class="font-weight-bold text-muted">
												{{m.NOMBRE_USUARIO_MOVIMIENTO}}
											</div>
										</td>
										<td class="">
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="mostrar_detalles(m)">Revisar</a>
											    </div>
											</div>
										</td>
									</tr>

								</template>
								<!--Mensaje de advertencia-->
								<template v-else>
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de
												limpiar los filtros</h5>
										</td>
									</tr>
								</template>

							</tbody>
						</table>
						<!--end: Datatable-->
						<div class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap"
								style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<div class="ml-2 my-auto">
										Ver
									</div>
									<!--Select de registro visibles por página en la tabla-->
									<div class="mr-6 my-auto ml-3" style="width: 110px;">
										<select @change="cambiar_cantidad_registros"
											class="form-control form-control-sm form-control-solid"
											v-model="cantidad_registros_elegida" data-toggle="tooltip"
											data-placement="top">
											<option v-for="(item, index) in  cantidades_registros" :value="item">{{ item
												}} registros</option>
										</select>
									</div>

									<a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''"
										class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)"
										v-bind:class="(pagina_actual==1)?'disabled':''"
										class="btn btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
									</a>

									<span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de
										{{total_de_paginas}}</span>

									<a @click="mover_pagina(pagina_actual+1)"
										v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
										class="btn btn-sm btn-light mr-2 my-1">
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)"
										v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
										class="btn btn-icon btn-sm btn-light mr-2 my-1">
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
			
			<!-- Tabla oculta para exportación a Excel -->
			<div style="display: none;">
				<table id="tabla-excel-movimientos-merma">
					<thead>
						<tr>
							<th>Tipo de Movimiento</th>
							<th>Motivo de Movimiento</th>
							<th>Producto</th>
							<th>SKU</th>
							<th>Almacén</th>
							<th>Existencias Antes</th>
							<th>Cantidad Movimiento</th>
							<th>Existencias Después</th>
							<th>Fecha y Hora</th>
							<th>Usuario</th>
						</tr>
					</thead>
					<tbody>
						<tr v-for="m in movimientos">
							<td>{{m.TIPO_MOVIMIENTO}}</td>
							<td>{{m.MOTIVO_MOVIMIENTO}}</td>
							<td>{{m.NOMBRE_PRODUCTO}}</td>
							<td>{{m.SKU_PRODUCTO}}</td>
							<td>{{m.NOMBRE_ALMACEN}}</td>
							<td>{{m.EXISTENCIA_ANTERIOR}}</td>
							<td>{{m.CANTIDAD}}</td>
							<td>{{m.EXISTENCIA_NUEVA}}</td>
							<td>{{m.FECHA_MOVIMIENTO}}</td>
							<td>{{m.NOMBRE_USUARIO_MOVIMIENTO}}</td>
						</tr>
					</tbody>
				</table>
			</div>
			
		</div>
		<!--end::Entry-->
	</div>
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog"
	aria-labelledby="staticBackdrop" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="modal-titulo">Agregar almacén</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label>
						Nombre del almacén<span class="text-danger">*</span>
					</label>
					<input type="text" v-model="NOMBRE_ALMACEN" class="form-control" placeholder="e.j. CEDIS Norte">
					<!-- <span class="form-text text-muted">
						Máximo 10 caracteres.
					</span> -->
				</div>
				<div class="form-group">
					<label>
						Dirección del almacén<span class="text-danger">*</span>
					</label>
					<input type="text" v-model="NOMBRE_PRODUCTO" class="form-control"
						placeholder="e.j. Av Nacional No. 3 Col. Vistalinda">
				</div>
				<div class="form-group">
					<label>
						Tipo de almacén
					</label>
					<select v-model="TIPO_MOVIMIENTO" class="form-control">
						<option value="salida" selected="selected">bodega</option>
						<option value="entrada">sucursal</option>
					</select>
					<span class="form-text text-muted">
						Se define cómo "sucursal" cuando es un punto de venta y se define cómo "bodega" en caso
						contrario.
					</span>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold"
					data-dismiss="modal">Cerrar</button>
				<button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal con diseño formal -->
<div class="modal fade" id="modalDetalles" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-secondary-light py-3">
                <h4 class="modal-title font-weight-bolder mb-0">
                    Detalles del Movimiento
                </h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <!-- Card para Resumen -->
                <div class="card card-custom gutter-b shadow-sm">
                    <div class="card-header border-0 bg-light py-3">
                        <div class="card-title">
                            <h6 class="card-label font-weight-bolder text-dark mb-0">
                                <i class="fas fa-file-alt mr-2"></i>
                                Resumen del Movimiento
                            </h6>
                        </div>
                    </div>
                    <div class="card-body pt-4">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="font-weight-bolder mr-2">Tipo:</span>
                                        <span class="text-dark-75" v-text="'MERMA'"></span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="font-weight-bolder mr-2">Sku:</span>
                                        <span class="text-dark-75" v-text="SKU"></span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="font-weight-bolder mr-2">Producto:</span>
                                        <span class="text-dark-75" v-text="NOMBRE_PRODUCTO"></span>
                                    </div>
									<div class="d-flex align-items-center mb-3">
                                        <span class="font-weight-bolder mr-2">Reponsable:</span>
                                        <span class="text-dark-75" v-text="NOMBRE_USUARIO_MOVIMIENTO"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="font-weight-bolder mr-2">Existencia anterior:</span>
                                        <span class="text-dark-75" v-text="EXISTENCIA_ANTERIOR"></span>
                                    </div>
                                    <div class="d-flex align-items-center mb-3">
                                        <span class="font-weight-bolder mr-2">Existencias nuevas:</span>
                                        <span class="text-dark-75" v-text="EXISTENCIA_NUEVA"></span>
                                    </div>
									<div class="d-flex align-items-center mb-3">
                                        <span class="font-weight-bolder mr-2">Almacén:</span>
                                        <span class="text-dark-75" v-text="NOMBRE_ALMACEN"></span>
                                    </div><div class="d-flex align-items-center mb-3">
                                        <span class="font-weight-bolder mr-2">Fecha:</span>
                                        <span class="text-dark-75" v-text="FECHA_MOVIMIENTO"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card para Comentarios -->
                <div class="card card-custom gutter-b shadow-sm">
                    <div class="card-header border-0 bg-light py-3">
                        <div class="card-title">
                            <h6 class="card-label font-weight-bolder text-dark mb-0">
                                <i class="fas fa-comments mr-2"></i>
                                Comentarios
                            </h6>
                        </div>
                    </div>
                    <div class="card-body pt-4">
                        <div class="text-dark-75 font-size-lg" v-text="COMENTARIOS || 'Sin comentarios'"></div>
                    </div>
                </div>

                <!-- Card para Evidencias -->
                <div class="card card-custom shadow-sm" v-if="EVIDENCIAS.length >= 0">
                    <div class="card-header border-0 bg-light py-3">
                        <div class="card-title">
                            <h6 class="card-label font-weight-bolder text-dark mb-0">
                                <i class="fas fa-images mr-2"></i>
                                Evidencias
                            </h6>
                        </div>
                    </div>
                    <div class="card-body pt-4">
                        <div class="row">
                            <table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
								<tbody>
									<template v-if="EVIDENCIAS.length > 0">
										<tr role="row" class="odd" v-for="evidencia in EVIDENCIAS">
											<td style="width: 25%!important;">
												<div class="font-weight-bold font-size-lg"> {{evidencia.NOMBRE_EVIDENCIA}} </div>
											</td>
											<td style="width: 25%!important;">
												<div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{evidencia.USUARIO_CREACION}} </span></div>
												<div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted"> {{evidencia.USUARIO_ACTUALIZACION}} </span>
											</td>
											<td style="width: 25%!important;">
											<div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{evidencia.FECHA_CREACION}} </span></div>
												<div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted"> {{evidencia.FECHA_ACTUALIZACION}} </span>
											</td>
											<td style="width: 15%!important;" class="text-center">
												<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-original-title="ver imagen" title="ver imagen" @click="ver_archivo(evidencia.NOMBRE_EVIDENCIA, evidencia.NOMBRE_REPOSITORIO)" v-if="evidencia.NOMBRE_REPOSITORIO.endsWith('.png') || evidencia.NOMBRE_REPOSITORIO.endsWith('.jpg') || evidencia.NOMBRE_REPOSITORIO.endsWith('.jpeg') || evidencia.NOMBRE_REPOSITORIO.endsWith('.gif')">
													<i class="fas fa-file-image fa-xl"></i>
												</a>
												<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-original-title="ver PDF" title="ver PDF" @click="ver_archivo(evidencia.NOMBRE_EVIDENCIA, evidencia.NOMBRE_REPOSITORIO)" v-else-if="evidencia.NOMBRE_REPOSITORIO.endsWith('.pdf')">
													<i class="fas fa-file-pdf fa-xl"></i>
												</a>
												<div class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" v-else>
													-
												</div>
												<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-original-title="Descargar archivo" download title="Descargar archivo" @click="descargar_archivo(evidencia.NOMBRE_EVIDENCIA, evidencia.NOMBRE_REPOSITORIO)">
													<i class="fa fa-download fa-xl"></i>
												</a>
											</td>
										</tr>
									</template>
									<template v-else>
										<tr>
											<td colspan="14" class="text-center">
												<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
												<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber agregado archivos a este egreso</h5>
											</td>
										</tr>
									</template>
									
								</tbody>
							</table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-secondary-light py-3">
                <button type="button" class="btn btn-primary font-weight-bold px-6" data-dismiss="modal">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade " id="visor_archivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document" style="min-height: 500px;">
    <div class="modal-content"  style="min-height: 500px;">
      <div class="modal-header">
        <h5 class="modal-title" id="archivo-title" style="color:rgb(55,0,0)">Archivo </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="bodyModal">
        <object id="pdfViewer" data="#" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">
			<p> <a href="#">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p>
		</object>
	 </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<?=
	// Búsqueda
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "' . $_REQUEST['b'] . '"</script>' : '
	<script>var global_busqueda = null; </script>'
	?>

<?=
	// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = ' . $_REQUEST['p'] . '</script>' : '
	<script>var global_pagina = 1; </script>'
	?>