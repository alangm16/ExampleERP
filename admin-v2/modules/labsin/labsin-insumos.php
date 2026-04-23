<!-- INICIA: Subheader de la vista -->
<div id="vue-app-subheader" class="subheader py-2 py-lg-4 subheader-solid" v-cloak data-app>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Reactivos y consumibles</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" v-model="busqueda" placeholder="Buscar insumos" class="form-control" @keyup.enter="buscar_insumos">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<a @click="buscar_insumos()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> 
                    Buscar 
                </a>
				<div class="ml-2 btn-group">
					<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						+
						<i class="fas fa-filter icon-sm"></i>
						Filtros
					</button>
					<div class="dropdown-menu dropdown-menu-lg" @click.stop="" style="min-width: 35vw;">
						<form class="px-8 py-8">
							<div class="row">
								<div class="col-6">
									<div class="form-group">
										<label>Elige una categoría</label> <br>
										<v-autocomplete
											v-model="filtro_categoria"
											:items="[{ID: null, NOMBRE: 'Todas las categorías'}, ...categorias]"
											item-text="NOMBRE"
											item-value="ID"
											placeholder="Todas las categorías"
											dense
											outlined
											hide-details
											attach
											class="v-select-sm"
											clearable
										></v-autocomplete>
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige un proveedor</label> <br>
										<v-autocomplete
											v-model="filtro_proveedor"
											:items="[{ID_PROVEEDOR: null, NOMBRE: 'Todos los proveedores'}, ...proveedores]"
											item-text="NOMBRE"
											item-value="ID_PROVEEDOR"
											placeholder="Todos los proveedores"
											dense
											outlined
											hide-details
											attach
											class="v-select-sm"
											clearable
										></v-autocomplete>
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige un almacén</label> <br>
										<v-autocomplete
											v-model="filtro_almacen"
											:items="[{ID: null, NOMBRE: 'Todos los almacenes'}, ...almacenes]"
											item-text="NOMBRE"
											item-value="ID"
											placeholder="Todos los almacenes"
											dense
											outlined
											hide-details
											attach
											class="v-select-sm"
											clearable
										></v-autocomplete>
									</div>
								</div>
								<div class="dropdown-divider col-12 mb-6"></div>
								<div class="col-6">
									<button @click="limpiar_filtros()" class="btn btn-light-primary btn-sm">Limpiar</button>
								</div>
								<div class="col-6">
									<button @click="aplicar_filtros()" class="btn btn-primary btn-sm">Aplicar</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">
                {{total_de_resultados}} resultados
            </span>
		</div>
		<div class="d-flex align-items-center">
			<a @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nuevo insumo" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                Nuevos Reactivos 
            </a>
		</div>
	</div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-app" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;" data-app>
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table id="datatable-insumos" class="table table-separate table-head-custom table-checkable">
							<thead>
								<tr>
                                    <th>ID</th>
                                    <th>SKU</th>
									<th>Nombre</th>
									<th>Categoría</th>
									<th>Proveedores</th>
									<th>Existencias</th>
									<th>Unidad</th>
									<th>Cantidad</th>
									<th>Tiempo Resp. (días)</th>
									<th>Requiere Lote</th>
									<th>Control Temp.</th>
                                	<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="p in productos">
									<tr role="row" class="odd">
										<td>
											{{p.ID_PRODUCTO}}
										</td>
										<td>
											{{p.SKU}}
										</td>
										<td>
											{{p.NOMBRE}}
										</td>
										<td>
											{{p.CATEGORIA_NOMBRE}}
										</td>
										<td>
											<span v-if="p.PROVEEDORES && p.PROVEEDORES.length > 0">
												<ul class="mb-0 pl-3">
													<li v-for="prov in p.PROVEEDORES">{{prov.NOMBRE}} - ${{prov.COSTO_UNITARIO}}</li>
												</ul>
											</span>
											<span v-else class="text-muted">Sin proveedores</span>
										</td>
										<td>
                                            <span v-if="p.ALMACENES && p.ALMACENES.length > 0">
                                                <ul class="mb-0 pl-3">
                                                    <li v-for="a in p.ALMACENES">{{a.NOMBRE}}: {{a.EXISTENCIAS}}</li>
													<li class="font-weight-bold">Total: {{p.EXISTENCIAS_TOTALES}} {{p.UNIDAD_MEDIDA_ABREVIATURA || p.UNIDAD_MEDIDA || '—'}}</li>
                                                </ul>
                                            </span>
                                            <span v-else class="text-muted">Sin almacén</span>
                                        </td>
										<td>
											{{p.UNIDAD_MEDIDA_ABREVIATURA || p.UNIDAD_MEDIDA || '—'}}
										</td>
										<td>
											{{ p.CANTIDAD }}
										</td>
										<td>
											{{ p.TIEMPO_RESPUESTA_DIAS }}
										</td>
										<td>
											<span v-if="p.REQUIERE_LOTE" class="label label-success label-inline">Sí</span>
											<span v-else class="label label-danger label-inline">No</span>
										</td>
										<td>
											<span v-if="p.CONTROL_TEMPERATURA" class="label label-success label-inline">Sí</span>
											<span v-else class="label label-danger label-inline">No</span>
										</td>
										<td>
											<div class="btn-group dropdown">
												<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
												<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
													<a class="dropdown-item" @click="show_modal_editar(p.ID_PRODUCTO);">Editar</a>
													<div class="dropdown-divider"></div>
													<a class="dropdown-item" 
													   @click="eliminar_registro(p.ID_PRODUCTO)"
													   :class="{ 'disabled': !puede_eliminar(p) }"
													   :style="{ 'opacity': puede_eliminar(p) ? '1' : '0.5', 'cursor': puede_eliminar(p) ? 'pointer' : 'not-allowed' }"
													   :title="puede_eliminar(p) ? 'Eliminar producto' : 'No se puede eliminar: tiene existencias en lotes'">
														Eliminar
													</a>
												</div>
											</div>
										</td>
									</tr>
								</template>
							</tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<a @click="cambiar_pagina(1)" :class="['btn btn-icon btn-sm', pagina_actual == 1 ? 'btn-light disabled' : 'btn-light-primary']" :disabled="pagina_actual == 1">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="cambiar_pagina(pagina_actual - 1)" :class="['btn btn-sm mr-2 my-1', pagina_actual == 1 ? 'btn-light disabled' : 'btn-light-primary']" :disabled="pagina_actual == 1">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
									</a>
									<span class="text-muted ml-20 mr-20 mt-5">Página {{pagina_actual}} de {{total_paginas}}</span>
									<a @click="cambiar_pagina(pagina_actual + 1)" :class="['btn btn-sm mr-2 my-1', pagina_actual == total_paginas ? 'btn-light disabled' : 'btn-light-primary']" :disabled="pagina_actual == total_paginas">
										Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="cambiar_pagina(total_paginas)" :class="['btn btn-icon btn-sm', pagina_actual == total_paginas ? 'btn-light disabled' : 'btn-light-primary']" :disabled="pagina_actual == total_paginas">
										<i class="ki ki-bold-double-arrow-next icon-xs"></i>
									</a>
								</div>

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- INICIA: Modal para editar e insertar insumos -->
	<div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true" v-cloak data-app>
		<div role="document" class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 id="modal-titulo" class="modal-title">Nuevos Reactivos y consumibles</h5>
					<button type="button" data-dismiss="modal" aria-label="Close" class="close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<ul class="nav nav-tabs" id="tab-insumo" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" id="tab-datos-generales" data-toggle="tab" href="#datos-generales" role="tab">Datos generales</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" id="tab-caracteristicas" data-toggle="tab" href="#caracteristicas" role="tab">Características</a>
						</li>
						<li class="nav-item" v-if="modo_edicion">
							<a class="nav-link" id="tab-proveedores" data-toggle="tab" href="#proveedores" role="tab">Proveedores</a>
						</li>
					</ul>
					<div class="tab-content mt-3">
						<div class="tab-pane fade show active" id="datos-generales" role="tabpanel">
							<div class="row">
								<!-- Columna izquierda -->
								<div class="col-md-6">
									<div class="form-group">
										<label> SKU <span class="text-danger">*</span></label>
										<input v-model="obj_producto.SKU" @input="validar_sku" @blur="validar_sku" type="text" placeholder="Define un SKU para el insumo" class="form-control">
										<span v-if="sku_duplicado" class="text-danger font-weight-bold">Este SKU ya existe para esta instancia</span>
										<span class="form-text text-muted"> Máximo 50 caracteres. </span>
									</div>
									<div class="form-group">
										<label> Código de Catálogo</label>
										<input v-model="obj_producto.CODIGO_CATALOGO" type="text" placeholder="Código del proveedor" class="form-control">
									</div>
									<div class="form-group">
										<label> Nombre <span class="text-danger">*</span></label>
										<input v-model="obj_producto.NOMBRE" type="text" placeholder="Escribe el nombre del insumo" class="form-control">
									</div>
									<div class="form-group">
										<label> Categoría <span class="text-danger">*</span></label>
										<v-autocomplete
											v-model="obj_producto.ID_CATEGORIA"
											:items="categorias"
											item-text="NOMBRE"
											item-value="ID"
											placeholder="Selecciona una categoría"
											dense
											outlined
											hide-details
											attach
											class="v-select-sm"
										></v-autocomplete>
									</div>
								</div>
								<!-- Columna derecha -->
								<div class="col-md-6">
									<div class="form-group">
										<label> Unidad de Medida <span class="text-danger">*</span></label>
										<v-autocomplete
											v-model="obj_producto.ID_UNIDAD_MEDIDA"
											:items="unidades_medida"
											item-text="NOMBRE"
											item-value="ID_UNIDAD_MEDIDA"
											placeholder="Selecciona unidad"
											dense
											outlined
											hide-details
											attach
											class="v-select-sm"
										></v-autocomplete>
									</div>
									<div class="form-group">
										<label> Caducidad Mínima (Meses) <span class="text-danger">*</span></label>
										<input v-model="obj_producto.VIDA_UTIL_MINIMA_DIAS" type="number" min="0" placeholder="Días mínimos de caducidad" class="form-control">
									</div>

                                    <div class="form-group">
										<label> Cantidad </label>
										<input
										v-model.number="obj_producto.CANTIDAD"
										type="number"
										step="0.01"
										min="0"
										class="form-control"
										placeholder="Ej. 50.00"
										>
										<small class="form-text text-muted"> Cantidad base o estándar del Reactivo y consumible. </small>
									</div>
									
									<div class="form-group">
										<label> Tiempo de Respuesta (días) </label>
										<input
										v-model.number="obj_producto.TIEMPO_RESPUESTA_DIAS"
										type="number"
										min="0"
										class="form-control"
										placeholder="Ej. 7"
										>
										<small class="form-text text-muted"> Tiempo estimado en días para reabastecer este Reactivo y consumible. </small>
									</div>

									<div class="form-group">
										<div class="checkbox-inline">
											<label class="checkbox">
												<input v-model="obj_producto.PERMITE_DECIMALES" type="checkbox">
												<span></span>
												Permite decimales
											</label>
										</div>
									</div>
									<div class="form-group">
										<div class="checkbox-inline">
											<label class="checkbox">
												<input v-model="obj_producto.REQUIERE_LOTE" type="checkbox">
												<span></span>
												Requiere control de lote
											</label>
										</div>
									</div>
									<div class="form-group">
										<div class="checkbox-inline">
											<label class="checkbox">
												<input v-model="obj_producto.CONTROL_TEMPERATURA" type="checkbox">
												<span></span>
												Requiere control de temperatura
											</label>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="caracteristicas" role="tabpanel">
							<div class="mb-2">
								<button type="button" class="btn btn-light-primary btn-sm" @click="agregar_caracteristica()">Agregar característica</button>
							</div>
							<div v-for="(car, idx) in obj_producto.caracteristicas" :key="idx" class="form-row align-items-center mb-2">
								<div class="col-5">
									<v-autocomplete
										v-model="car.ID_CARACTERISTICA"
										:items="caracteristicas_catalogo"
										item-text="CARACTERISTICA"
										item-value="ID"
										placeholder="Selecciona característica"
										dense
										outlined
										hide-details
										attach
										class="v-select-sm"
									></v-autocomplete>
								</div>
								<div class="col-5">
									<input v-model="car.DETALLE" type="text" class="form-control" placeholder="Detalle o valor">
								</div>
								<div class="col-2">
									<button type="button" class="btn btn-light-danger btn-sm" @click="eliminar_caracteristica(idx)">Eliminar</button>
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="proveedores" role="tabpanel">
							<div class="alert alert-primary mb-5">
								<div class="alert-text">Vincula proveedores a este producto y define el costo unitario de cada uno</div>
							</div>
							<div class="form-row align-items-center mb-4">
								<div class="col-5">
									<label>Proveedor</label>
									<v-autocomplete
										v-model="nuevo_proveedor.ID_PROVEEDOR"
										:items="proveedores"
										item-text="NOMBRE"
										item-value="ID_PROVEEDOR"
										placeholder="Selecciona un proveedor"
										dense
										outlined
										hide-details
										attach
										class="v-select-sm"
									></v-autocomplete>
								</div>
								<div class="col-4">
									<label>Costo unitario</label>
									<input v-model="nuevo_proveedor.COSTO_UNITARIO" type="number" step="0.01" min="0" class="form-control" placeholder="0.00">
								</div>
								<div class="col-3">
									<label>&nbsp;</label>
									<button type="button" class="btn btn-primary btn-sm btn-block" @click="vincular_proveedor()">Agregar proveedor</button>
								</div>
							</div>
							<div v-if="proveedores_vinculados.length" class="table-responsive">
								<table class="table table-bordered table-hover align-middle text-center m-0 w-100">
									<thead class="table-light">
									<tr>
										<th style="width: 100px;">Orden</th>
										<th style="width: 15%;">Prioridad</th>
										<th style="width: 45%;">Proveedor</th>
										<th style="width: 15%;">Costo unitario</th>
										<th style="width: 100px;">Acciones</th>
									</tr>
									</thead>
									<tbody>
										<tr v-for="(prov, index) in proveedores_vinculados" :key="prov.ID">
											<td class="text-center">
												<div class="btn-group btn-group-sm" role="group">
													<button
													class="btn btn-outline-primary"
													@click="mover_arriba(index)"
													:disabled="index === 0"
													title="Mover arriba"
													>
													<i class="fas fa-chevron-up"></i>
													</button>
													<button
													class="btn btn-outline-primary"
													@click="mover_abajo(index)"
													:disabled="index === proveedores_vinculados.length - 1"
													title="Mover abajo"
													>
													<i class="fas fa-chevron-down"></i>
													</button>
												</div>
											</td>
											<td>{{ prov.PRIORIDAD_COMPRA == 0 ? '-' : (prov.PRIORIDAD_COMPRA || index + 1) }}</td>
											<td class="text-start">{{ prov.NOMBRE_PROVEEDOR }}</td>
											<td>
												${{ parseFloat(prov.COSTO_UNITARIO || 0).toFixed(2) }}
												<small v-if="parseFloat(prov.COSTO_UNITARIO) === 0" class="text-muted fst-italic">
													Precio sin actualizar
												</small>
											</td>
											<td>
											<button
												class="btn btn-outline-danger btn-sm"
												@click="desvincular_proveedor(prov.ID)"
											>
												Eliminar
											</button>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
							<style scoped>
								.btn-group-sm .btn {
								width: 32px;
								height: 32px;
								display: flex;
								align-items: center;
								justify-content: center;
								border-radius: 50%;
								transition: all 0.2s ease;
								}
								.btn-group-sm .btn:hover:not(:disabled) {
								background-color: #0d6efd;
								color: #fff;
								}
								.btn-group-sm .btn:disabled {
								opacity: 0.4;
								cursor: not-allowed;
								}
								</style>

								<style scoped>
								.btn-sm {
								padding: 3px 8px;
								font-size: 13px;
								}
							</style>					
							<div v-else class="alert alert-secondary">
								<div class="alert-text">No hay proveedores vinculados a este producto</div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
					<button @click="guardar()" :disabled="sku_duplicado" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
				</div>
			</div>
		</div>
	</div>
	<!-- FIN: Modal para editar e insertar insumos -->
</div>
<!-- FIN: Cuerpo de la vista -->

<style>
.v-select-sm .v-input__control {
    min-height: 32px;
}

.v-select-sm .v-input__slot {
    min-height: 32px;
    padding: 0 8px;
}

.v-select-sm .v-label {
    font-size: 0.875rem;
}

.v-select-sm .v-autocomplete__selections {
    font-size: 0.875rem;
}

.v-select-sm .v-input__append-outer {
    margin-top: 0;
}

.v-select-sm .v-input__prepend-outer {
    margin-top: 0;
}

/* Ajustes para el modal */
.modal-body .v-autocomplete {
    margin-bottom: 1rem;
}

.modal-body .v-autocomplete:last-child {
    margin-bottom: 0;
}

/* Ajustes para el subheader */
.subheader .v-autocomplete {
    margin-bottom: 0;
}

.subheader .v-autocomplete .v-input__control {
    min-height: 28px;
}

.subheader .v-autocomplete .v-input__slot {
    min-height: 28px;
}

/* Estilos para botones deshabilitados */
.dropdown-item.disabled {
    color: #6c757d !important;
    background-color: #f8f9fa !important;
    cursor: not-allowed !important;
}

.dropdown-item.disabled:hover {
    background-color: #f8f9fa !important;
    color: #6c757d !important;
}

/* Estilos para el dropdown de filtros */
.dropdown-menu-right {
    right: 0 !important;
    left: auto !important;
}

.dropdown-header {
    color: #495057;
    font-size: 0.875rem;
    padding: 0.5rem 0;
    margin-bottom: 0.5rem;
}

.form-label {
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}
</style>

<script src="labsin-insumos.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/vuedraggable@2.24.3/dist/vuedraggable.umd.min.js"></script>
