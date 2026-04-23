<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Pedidos para empacar</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()"
							id="kt_subheader_search_form" placeholder="Busca por folio o cliente" class="form-control">
						<div class="input-group-append">
							<a class="input-group-text" @click="ejecutar_busqueda()" style="cursor: pointer;">
								<i class="fa fa-search"></i>
							</a>
						</div>
					</div>
				</div>
				<a class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()" style="cursor: pointer;">
					Buscar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content"
	style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body">
						<div class="table-responsive d-none d-md-block">
							<table class="table table-separate table-head-custom table-checkable" id="datatable-pedidos">
								<thead>
									<tr>
										<th>Folio</th>
										<th>Cliente</th>
										<th>Prioridad</th>
										<th>Fecha</th>
										<th style="text-align: center;">Horario</th>
										<th>Resumen</th>
										<th>Acciones</th>
									</tr>
								</thead>
								<tbody>
									<template v-if="pedidos.length > 0">
										<tr v-for="p in pedidos" :key="p.id_pedido">
											<td><div class="font-weight-bold text-dark">{{ p.folio || p.id_pedido }}</div></td>
											<td><div class="text-dark-75 font-size-lg mb-0">{{ p.cliente }}</div></td>
											<td><span class="badge d-flex align-items-center px-2 py-1" :style="{
														'background-color': p.prioridad === 'EXTREMA' ? '#AF08D8 !important' :
																		p.prioridad === 'CRITICA' ? '#e23653' :
																		p.prioridad === 'ALTA' ? '#f97a1f' : 
																		p.prioridad === 'BAJA' ? '#17ad00' : '#48c721ff',
														'color': p.prioridad === 'EXTREMA' ? '#FFFFFF !important' :
																p.prioridad === 'CRITICA' ? '#ffffffff' :
																p.prioridad === 'ALTA' ? '#ffffffff' : 
																p.prioridad === 'BAJA' ? '#ffffffff' : '#ffffffff',
														'border': p.prioridad === 'EXTREMA' ? '1px solid #8A06AB !important' :
																  p.prioridad === 'CRITICA' ? '1px solid #b21a3f !important' :
																  p.prioridad === 'ALTA' ? '1px solid #c45710 !important' :
																  p.prioridad === 'BAJA' ? '1px solid #0e7a00 !important' :
																  '1px solid #2f8b12 !important',
														'border-radius': '5px',
														'font-weight': '500',
														'font-size': '0.9rem',
														'display': 'inline-flex',
														'justify-content': 'center'
													}">
													<i class="flaticon-warning-sign mr-2" :style="{
														'color': p.prioridad === 'EXTREMA' ? '#ffffffff' :
																p.prioridad === 'CRITICA' ? '#ffffffff' :
																p.prioridad === 'ALTA' ? '#ffffffff' : 
																p.prioridad === 'BAJA' ? '#ffffffff' : '#ffffffff',
														'font-size': '1rem',
														'justify-content': 'center',
													}"></i>
													{{ p.prioridad || '' }}
												</span></td>
											<td><div class="font-weight-bold text-dark">{{ p.fecha }}</div></td>
											<td style="text-align: center; vertical-align: middle;">
												<span class="label label-inline font-weight-bold" :class="p.horario_recepcion === 'AM' ? 'label-am' : 'label-pm'" style="display: inline-flex; align-items: center; justify-content: center; min-width: 70px;"> 
													<i :class="p.horario_recepcion === 'AM' ? 'fas fa-sun mr-1' : 'fas fa-moon mr-1'"></i> {{ p.horario_recepcion || '—' }}
												</span>
											</td>
											<td>
												<div class="text-dark-75 font-size-lg mb-0">
												{{ (p.resumen_productos && p.resumen_productos.total_piezas !== undefined)  ? (p.resumen_productos.total_piezas + ' uds')  : 'Sin productos' }}
												</div>
											</td>
											<td>
												<div class="btn-group dropdown">
													<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
														Opciones
													</button>
													<div class="dropdown-menu">
														<a class="dropdown-item" @click="iniciar_empacado(p)" style="cursor: pointer;">Iniciar empacamiento</a>
													</div>
												</div>
											</td>
										</tr>
									</template>
									<template v-else>
										<tr>
											<td colspan="7" class="text-center">
												<h2 class="text-dark-50 my-5">No hay pedidos para empacar</h2>
											</td>
										</tr>
									</template>
								</tbody>
							</table>
						</div>

						<div class="d-md-none">
							<template v-if="pedidos.length > 0">
								<div class="card mb-3" v-for="p in pedidos" :key="p.id_pedido" style="border-left: 4px solid #0048BC;">
									<div class="card-body">
										<div class="d-flex justify-content-between align-items-start mb-2">
											<div>
												<h6 class="font-weight-bold text-dark mb-1">{{ p.folio || p.id_pedido }}</h6>
												<p class="text-muted mb-0 small">{{ p.cliente }}</p>
											</div>
											<span class="badge d-flex align-items-center px-2 py-1" :style="{
												'background-color': p.prioridad === 'EXTREMA' ? '#AF08D8 !important' :
																p.prioridad === 'CRITICA' ? '#e23653' :
																p.prioridad === 'ALTA' ? '#f97a1f' : 
																p.prioridad === 'BAJA' ? '#17ad00' : '#48c721ff',
												'color': p.prioridad === 'EXTREMA' ? '#FFFFFF !important' :
														p.prioridad === 'CRITICA' ? '#ffffffff' :
														p.prioridad === 'ALTA' ? '#ffffffff' : 
														p.prioridad === 'BAJA' ? '#ffffffff' : '#ffffffff',
												'border': p.prioridad === 'EXTREMA' ? '1px solid #8A06AB !important' :
														  p.prioridad === 'CRITICA' ? '1px solid #b21a3f !important' :
														  p.prioridad === 'ALTA' ? '1px solid #c45710 !important' :
														  p.prioridad === 'BAJA' ? '1px solid #0e7a00 !important' :
														  '1px solid #2f8b12 !important',
												'border-radius': '5px',
												'font-weight': '500',
												'font-size': '0.75rem',
												'display': 'inline-flex',
												'justify-content': 'center',
												'padding': '4px 8px'
											}">
												<i class="flaticon-warning-sign mr-1" style="font-size: 0.75rem;"></i>
												{{ p.prioridad || '' }}
											</span>
										</div>
										<div class="row mt-3">
											<div class="col-6 mb-2">
												<small class="text-muted d-block">Fecha</small>
												<span class="font-weight-bold">{{ p.fecha }}</span>
											</div>
											<div class="col-6 mb-2">
												<small class="text-muted d-block">Horario</small>
												<span class="label label-inline font-weight-bold" :class="p.horario_recepcion === 'AM' ? 'label-am' : 'label-pm'" style="display: inline-flex; align-items: center; justify-content: center; min-width: 60px; font-size: 0.75rem; padding: 0.25rem 0.5rem;"> 
													<i :class="p.horario_recepcion === 'AM' ? 'fas fa-sun mr-1' : 'fas fa-moon mr-1'"></i> {{ p.horario_recepcion || '—' }}
												</span>
											</div>
											<div class="col-12 mb-2">
												<small class="text-muted d-block">Resumen</small>
												<span class="font-weight-bold">{{ (p.resumen_productos && p.resumen_productos.total_piezas !== undefined)  ? (p.resumen_productos.total_piezas + ' uds')  : 'Sin productos' }}</span>
											</div>
										</div>
										<div class="mt-3">
											<button type="button" class="btn btn-primary btn-sm w-100 font-weight-bold" @click="iniciar_empacado(p)" style="cursor: pointer;">
												<i class="fas fa-box-open mr-2"></i>Iniciar empacamiento
											</button>
										</div>
									</div>
								</div>
							</template>
							<template v-else>
								<div class="text-center py-5">
									<h2 class="text-dark-50">No hay pedidos para empacar</h2>
								</div>
							</template>
						</div>
						<div class="col-12 mt-3" v-if="pedidos.length > 0">
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<div class="ml-2 my-auto">Ver</div>
									<div class="mr-6 my-auto ml-3" style="width:110px;">
										<select @change="cambiar_cantidad_registros"
										class="form-control form-control-sm form-control-solid"
										v-model="cantidad_registros_elegida">
											<option v-for="(item, index) in cantidades_registros" :key="index" :value="item">{{ item }} registros</option>
										</select>
									</div>
									<a @click="mover_pagina(1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==1)?'opacity:0.5;pointer-events:none;':''">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a @click="mover_pagina(pagina_actual-1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==1)?'opacity:0.5;pointer-events:none;':''">
										<i class="ki ki-bold-arrow-back icon-xs"></i> <span class="d-none d-sm-inline">Anterior</span>
									</a>
									<span class="text-muted mx-2 my-auto">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>
									<a @click="mover_pagina(pagina_actual+1)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==total_de_paginas)?'opacity:0.5;pointer-events:none;':''">
										<span class="d-none d-sm-inline">Siguiente </span><i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a @click="mover_pagina(total_de_paginas)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==total_de_paginas)?'opacity:0.5;pointer-events:none;':''">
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
</div>

<!-- MODAL EMPACADO -->
<div class="modal fade" id="vue-modal-empacado" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-empacado-title" aria-modal="true" v-cloak>
	<div class="modal-dialog modal-lg" role="document" style="max-width: 800px;">
		<div class="modal-content" style="max-height: 90vh; display: flex; flex-direction: column;">
			<div class="modal-header" style="background: linear-gradient(135deg, #0047bc 0%, #0066ff 100%); border-bottom: 3px solid #003a9e;">
				<h5 class="modal-title text-white font-weight-bold" id="modal-empacado-title">
					<i class="fas fa-box-open mr-2"></i>Factura: {{ pedido.folio || '—' }}
				</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar modal" @click="cerrar" style="opacity: 1; text-shadow: none;">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<div class="modal-body" style="flex: 1; overflow-y: auto; max-height: calc(90vh - 120px); padding: 1.5rem;">
				<div class="row mb-4">
					<div class="col-md-6">
						<p class="mb-3"><b>Cliente:</b> {{ pedido.cliente || '—' }}</p>
						<p class="mb-3"><b>Fecha del pedido:</b> {{ pedido.fecha || '—' }}</p>
					</div>
					<div class="col-md-6">
						<p class="mb-3"><b>Horario:</b> 
							<span class="badge" :class="{'badge-primary': pedido.horario === 'AM', 'badge-dark': pedido.horario === 'PM', 'badge-warning': !['AM', 'PM'].includes(pedido.horario)}">
								<i class="fas" :class="{'fa-sun': pedido.horario === 'AM', 'fa-moon': pedido.horario === 'PM', 'fa-clock': !['AM', 'PM'].includes(pedido.horario)}"></i> 
								{{ pedido.horario || 'SIN HORARIO' }}
							</span>
						</p>
					</div>
				</div>
				<div class="row mb-4">
					<div class="col-md-6">
						<p class="mb-3"><b>RFC:</b> {{ pedido.rfc || 'el dato no existe' }}</p>
						<p class="mb-3"><b>Telefono:</b> {{ pedido.telefono || 'el dato no existe' }}</p>
					</div>
					<div class="col-md-6">
						<p class="mb-3"><b>Telefono 2:</b> {{ pedido.telefono_2 || 'el dato no existe' }}</p>
					</div>
				</div>
				<div class="border-top pt-3 mb-4">
					<div class="form-group">
						<label class="form-label d-flex align-items-center mb-2">
							<i class="fas fa-map-marker-alt text-primary mr-2"></i>
							<b>Dirección</b>
							<small class="text-muted ml-2">(Editable)</small>
						</label>
						<textarea id="direccion_editable" class="form-control form-control-lg input-mobile" v-model.trim="direccion_editable" placeholder="Ej: Calle, Número, Colonia, Código Postal" rows="3" style="font-size: 0.95rem; resize: vertical;"></textarea>
						<small class="form-text text-muted">
							<i class="fas fa-edit mr-1"></i>Puedes editar la dirección completa del pedido
						</small>
					</div>
				</div>

				<div class="border-top pt-3 mb-4" v-if="descripcion && descripcion.trim() !== ''">
					<div class="form-group">
						<label class="form-label d-flex align-items-center mb-2">
							<i class="flaticon2-notepad text-primary mr-2"></i>
							<b>Descripción</b>
						</label>
						<div class="bg-light p-3 rounded border">
							<p class="text-dark mb-0" style="white-space: pre-wrap;">{{ descripcion }}</p>
						</div>
					</div>
				</div>

				<div class="border-top pt-3 mb-4">
					<div class="form-group">
						<label class="form-label d-flex align-items-center mb-2">
							<i class="fas fa-sticky-note text-primary mr-2"></i>
							<b>Nota del chofer</b>
							<small class="text-muted ml-2">(Editable)</small>
						</label>
						<textarea id="nota_editable" class="form-control form-control-lg input-mobile" v-model.trim="nota_editable" placeholder="Escribe una nota sobre el pedido..." rows="4" style="font-size: 0.95rem; resize: vertical;"></textarea>
						<small class="form-text text-muted">
							<i class="fas fa-edit mr-1"></i>Puedes agregar una nota que será visible para el chofer
						</small>
					</div>
				</div>

				<div class="border-top pt-3 mb-3">
					<h6 class="text-primary mb-2"><i class="fas fa-list mr-2"></i>Lista de productos</h6>
					<table class="tabla-productos">
						<thead>
							<tr>
								<th>Producto</th>
								<th style="width: 100px; text-align: center;">Cantidad</th>
							</tr>
						</thead>
						<tbody>
							<tr v-for="(prod, index) in productos" :key="index">
								<td>{{ prod.NOMBRE_PRODUCTO }}</td>
								<td style="text-align: center;">
									<span class="badge badge-primary">{{ prod.CANTIDAD_REQUERIDA }} {{ parseInt(prod.CANTIDAD_REQUERIDA) > 1 ? 'uds' : 'ud' }}</span>
								</td>
							</tr>
							<tr v-if="!productos || productos.length === 0">
								<td colspan="2" class="text-center text-muted py-4">Sin productos registrados</td>
							</tr>
						</tbody>
					</table>
					<div class="mt-2">
						<small class="text-muted">Total de productos: <b>{{ resumen.total_articulos || 0 }}</b> • Total de unidades: <b>{{ resumen.total_piezas || 0 }}</b></small>
					</div>
				</div>

				<div class="border-top pt-3 mb-3">
					<h6 class="text-primary mb-3"><i class="fas fa-box-open mr-2"></i>Datos de envío</h6>

					<div class="row">
						<!-- Cajas -->
						<div class="col-md-4 col-12 mb-3">
							<label class="form-label"><b>Número de cajas</b> <span class="text-danger">*</span></label>
							<input
								type="number"
								id="num_cajas"
								class="form-control input-mobile"
								v-model.number="num_cajas"
								min="0"
								placeholder="Ej: 3"
								aria-required="true"
								required
							>
							<small class="text-muted">Captura solo cajas físicas.</small>
						</div>

						<!-- Atados -->
						<div class="col-md-4 col-12 mb-3">
							<label class="form-label"><b>Atados</b> <span class="text-danger">*</span></label>
							<input
								type="number"
								id="num_atados"
								class="form-control input-mobile"
								v-model.number="num_atados"
								min="0"
								placeholder="Ej: 2"
								aria-required="true"
								required
							>
							<small class="text-muted">Captura atados (se suman a paquetes).</small>
						</div>

						<!-- Paquetes (auto) -->
						<div class="col-md-4 col-12 mb-3">
							<label class="form-label"><b>Paquetes (auto)</b></label>
							<input
								type="number"
								id="num_paquetes"
								class="form-control input-mobile"
								:value="num_paquetes"
								readonly
								tabindex="-1"
							>
							<small class="text-muted">Se calcula automáticamente: cajas + atados.</small>
						</div>
					</div>

					<div class="row">
						<!-- Peso -->
						<div class="col-md-4 col-12 mb-3">
							<label class="form-label"><b>Peso total (kg)</b> <span class="text-danger">*</span></label>
							<input type="number" id="peso_total" step="0.01" class="form-control input-mobile" v-model.number="peso_total" min="0" placeholder="Ej: 12.50" aria-required="true" required>
						</div>
						<!-- Transporte (Paquetería Autocomplete) -->
						<div class="col-md-8 col-12 mb-3">
							<label class="form-label d-flex align-items-center justify-content-between mb-2">
								<span class="font-weight-bold">Transporte <span class="text-danger">*</span></span>
								<small class="text-muted" v-if="buscando_paqueterias">Buscando...</small>
							</label>

							<div class="position-relative">
								<input type="text" id="transporte" class="form-control input-mobile" v-model.trim="transporte" maxlength="120" autocomplete="off" aria-required="true" placeholder="Teclea para buscar paquetería..." required @input="on_input_transporte" @focus="on_focus_transporte" @keydown.down.prevent="mover_cursor_paqueterias(1)" @keydown.up.prevent="mover_cursor_paqueterias(-1)" @keydown.enter.prevent="seleccionar_cursor_paqueterias" @blur="on_blur_transporte">
								<!-- Dropdown de sugerencias -->
								<div v-if="mostrar_sugerencias_paqueterias" class="dropdown-menu show w-100 shadow-sm" style="max-height: 260px; overflow-y: auto; z-index: 2000;">
									<button type="button" class="dropdown-item d-flex align-items-center justify-content-between dropdown-item-mobile" :class="{ active: idx === cursor_paqueterias }" v-for="(p, idx) in paqueterias_sugeridas" :key="p.id_paqueteria" @mousedown.prevent="seleccionar_paqueteria(p)">
										<span class="text-truncate pr-2" style="max-width: 85%;">
											{{ p.paqueteria }}
										</span>

										<span v-if="p.predeterminado === 'S'" class="badge badge-light-primary">
											Predeterminada
										</span>
									</button>

									<div class="dropdown-item text-muted dropdown-item-mobile" v-if="!buscando_paqueterias && transporte && transporte.length >= 2 && !paqueterias_sugeridas.length">
										Sin coincidencias.
									</div>

									<div class="dropdown-item text-muted dropdown-item-mobile" v-if="!buscando_paqueterias && (!transporte || transporte.length < 2)">
										Teclea al menos 2 caracteres...
									</div>
								</div>
							</div>

							<small class="text-muted d-block mt-1" v-if="id_paqueteria">
								Seleccionada: ID {{ id_paqueteria }}
							</small>
						</div>
					</div>

					<div class="row">
						<!-- C/ seguro -->
						<div class="col-md-4 col-12 mb-3">
							<label class="form-label d-block mb-2"><b>C/ seguro</b> <span class="text-danger">*</span></label>
							<div class="d-flex flex-wrap radio-primary">
								<label class="mr-4 mb-0 radio-label-mobile">
									<input type="radio" v-model="con_seguro" :value="true" required> Sí
								</label>
								<label class="mb-0 radio-label-mobile">
									<input type="radio" v-model="con_seguro" :value="false" required> No
								</label>
							</div>
						</div>

						<!-- Importe -->
						<div class="col-md-4 col-12 mb-3">
							<label class="form-label"><b>Importe</b> <span class="text-danger">*</span></label>
							<input type="number" id="importe" step="0.01" class="form-control input-mobile" v-model.number="importe" min="0.01" placeholder="Ej: 1250.50" aria-required="true" required>
						</div>

						<!-- Flete -->
						<div class="col-md-4 col-12 mb-3">
							<label class="form-label d-block mb-2"><b>Flete</b> <span class="text-danger">*</span></label>
							<div class="d-flex flex-wrap radio-primary">
								<label class="mr-4 mb-0 radio-label-mobile">
									<input type="radio" name="flete_tipo" :value="1" v-model.number="flete_tipo" required> Pagado
								</label>
								<label class="mb-0 radio-label-mobile">
									<input type="radio" name="flete_tipo" :value="0" v-model.number="flete_tipo" required> Por cobrar
								</label>
							</div>
						</div>
					</div>

					<div class="row">
						<!-- Entrega -->
						<div class="col-md-4 col-12 mb-3">
							<label class="form-label d-block mb-2"><b>Entrega</b> <span class="text-danger">*</span></label>
							<div class="d-flex flex-wrap radio-primary">
								<label class="mr-4 mb-0 radio-label-mobile">
									<input type="radio" name="tipo_entrega" value="Domicilio" v-model="tipo_entrega" required> Domicilio
								</label>
								<label class="mb-0 radio-label-mobile">
									<input type="radio" name="tipo_entrega" value="Ocurre" v-model="tipo_entrega" required> Ocurre
								</label>
							</div>
						</div>

						<!-- Ciudad -->
						<div class="col-md-8 col-12 mb-3">
							<label class="form-label"><b>Ciudad</b> <span class="text-danger">*</span></label>
							<input type="text" id="ciudad" class="form-control input-mobile" v-model.trim="ciudad" placeholder="Ej: Ciudad de México" aria-required="true" required>
						</div>
					</div>
				</div>

				<div class="border-top pt-3">
					<h6 class="text-primary mb-3">
						<i class="fas fa-camera mr-2"></i>Foto del empaque
						<span v-if="fotos_local.length > 0" class="badge badge-primary ml-2">{{ fotos_local.length }}</span>
					</h6>
					<div class="seccion-camara">
						<div class="text-center mb-3">
							<button type="button" class="btn btn-primary btn-sm mr-2 mb-2 btn-mobile" @click="abrir_camara" aria-label="Abrir cámara para tomar foto del empaque">
								<i class="fas fa-camera mr-1"></i> Tomar foto
							</button>
							<button type="button" v-if="fotos_local.length > 0" class="btn btn-light-primary btn-sm mb-2 btn-mobile" @click="ver_galeria_completa" aria-label="Ver todas las fotos en tamaño completo">
								<i class="fas fa-images mr-1"></i> Ver galería
							</button>
						</div>
					</div>
					<div v-if="fotos_local.length > 0" class="row mt-3">
						<div class="col-md-4 col-sm-6 mb-3" v-for="(src, idx) in fotos_local" :key="'foto'+idx">
							<div style="position: relative; display: inline-block; width: 100%; max-width: 200px;">
								<img :src="src" :alt="'Foto del embarque ' + (idx + 1)" class="img-thumbnail" style="width: 100%; border-radius: 8px; cursor: pointer;" @click="ver_foto(idx)">
								<button type="button" class="btn btn-danger btn-sm" @click.stop="eliminar_foto_local(idx)" style="position: absolute; top: 10px; right: 10px;" :aria-label="'Eliminar foto ' + (idx + 1)">
									<i class="fas fa-trash mr-1"></i>Eliminar
								</button>
								<div style="position: absolute; bottom: 10px; left: 10px; background: rgba(0,0,0,0.6); color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold;">
									{{ idx + 1 }}
								</div>
							</div>
						</div>
					</div>
					<div v-else class="alert alert-warning mt-3 mb-0">
						<i class="fas fa-exclamation-triangle mr-2"></i>Debes tomar al menos una foto del empaque. Es obligatorio que todas las cajas a enviar estén fotografiadas en su totalidad.
					</div>
				</div>
			</div>

			<div class="modal-footer" style="position: sticky; bottom: 0; background: white; z-index: 10; border-top: 1px solid #ddd; padding: 1rem 1.5rem;">
				<button type="button" class="btn btn-light-primary font-weight-bold btn-footer-mobile" @click="cerrar" aria-label="Cerrar modal sin guardar">
					Cerrar
				</button>
				<button type="button" class="btn btn-primary font-weight-bold btn-footer-mobile" @click="guardar_finalizar" :disabled="guardando" aria-label="Guardar y marcar pedido como empacado">
					<span v-if="guardando">
						<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
						Guardando...
					</span>
					<span v-else>
						<i class="fas fa-check mr-2"></i> Marcar como empacado
					</span>
				</button>
			</div>

		</div>
	</div>
</div>

<!-- OVERLAY CÁMARA (instancia independiente) -->
<div id="overlay-camara" v-cloak>
	<div v-if="overlay_activo" class="ccam-overlay" role="dialog" aria-labelledby="overlay-camara-title" aria-modal="true">
		<div class="ccam-toolbar">
			<button type="button" class="btn btn-danger btn-sm font-weight-bold btn-camara-mobile" @click="cerrar_overlay" aria-label="Cerrar cámara">
				<i class="fas fa-times mr-1" aria-hidden="true"></i> Cerrar
			</button>
			<div class="flex-1"></div>
			<div class="d-flex align-items-center mr-3">
				<span v-if="!stream" class="text-dark mr-3">
					<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
					<span class="ml-2">Iniciando cámara...</span>
				</span>
			</div>
			<button type="button" class="btn btn-light btn-sm font-weight-bold mr-2 btn-camara-mobile" @click="cambiar_camara" :disabled="!stream" aria-label="Cambiar entre cámara frontal y trasera">
				<i class="fas fa-sync mr-1" aria-hidden="true"></i> Cambiar cámara
			</button>
			<button type="button" class="btn btn-primary btn-sm font-weight-bold btn-camara-mobile" @click="tomar_foto" :disabled="!stream" aria-label="Capturar foto">
				<i class="fas fa-camera-retro mr-1" aria-hidden="true"></i> Tomar foto
			</button>
		</div>

		<div class="ccam-video-wrap">
			<div v-if="!stream" class="ccam-loading">
				<div class="text-center text-white">
					<i class="fas fa-camera fa-3x mb-3"></i>
					<p class="font-size-lg">Preparando cámara...</p>
				</div>
			</div>
			<video ref="video" autoplay playsinline muted aria-label="Vista previa de la cámara"></video>
			<canvas ref="canvas" style="display:none;" aria-hidden="true"></canvas>
			<div v-if="stream" class="ccam-guide">
				<div class="ccam-guide-line"></div>
				<div class="ccam-guide-text">Alinea las cajas dentro del marco</div>
			</div>
		</div>
	</div>
</div>

<style>

	.radio-primary,
	.radio-primary input[type="radio"]
	{
		accent-color: #0048BC;
	}

	.label-am {
		background-color: #FCA439 !important;
		color: #fff !important;
		border-radius: 24px !important;
		padding: 0.5rem 1rem !important;
		font-weight: 600 !important;
		font-size: 0.875rem !important;
		letter-spacing: 0.3px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		box-shadow: 0 2px 8px rgba(252, 164, 57, 0.4);
		transition: all 0.2s ease-in-out;
		text-transform: uppercase;
	}

	.label-pm {
		background-color: #0048BC !important;
		color: #fff !important;
		border-radius: 24px !important;
		padding: 0.5rem 1rem !important;
		font-weight: 600 !important;
		font-size: 0.875rem !important;
		letter-spacing: 0.3px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		box-shadow: 0 2px 8px rgba(0, 72, 188, 0.4);
		transition: all 0.2s ease-in-out;
		text-transform: uppercase;
	}

	.label-am i,
	.label-pm i {
	color: #fff !important;
	margin-right: 6px;
	filter: drop-shadow(0 0 2px rgba(0, 0, 0, 0.3));
	}


	.label-am:hover,
	.label-pm:hover {
		transform: translateY(-2px) scale(1.05);
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
		transition: all 0.2s ease-in-out;
	}

	#datatable-pedidos tbody td {
		vertical-align: middle;
	}



	.ccam-overlay{
		position: fixed; inset: 0; z-index: 1085;
		background: rgba(0,0,0,0.85); display: flex; flex-direction: column;
	}
	.ccam-toolbar{
		display:flex; align-items:center; padding:1rem 1.25rem; background: rgba(255,255,255,0.95);
		box-shadow: 0 2px 8px rgba(0,0,0,0.1); flex-shrink: 0;
	}
	.ccam-toolbar .flex-1{ flex:1; }
	.ccam-toolbar .btn {
		white-space: nowrap;
		display: inline-flex;
		align-items: center;
		justify-content: center;
	}
	.ccam-video-wrap{
		flex:1; display:flex; align-items:center; justify-content:center; padding:1.5rem;
		position: relative;
	}
	.ccam-video-wrap video{
		width: 100%; max-width: 980px; max-height: calc(100vh - 150px);
		border-radius: 12px; background:#000; box-shadow: 0 4px 20px rgba(0,0,0,0.5);
	}
	.ccam-loading{
		position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
		background: rgba(0,0,0,0.7); border-radius: 12px;
	}
	.ccam-guide{
		position: absolute; inset: 1.5rem; pointer-events: none;
		display: flex; flex-direction: column; align-items: center; justify-content: center;
	}
	.ccam-guide-line{
		width: 90%; max-width: 800px; height: 2px;
		background: rgba(255,255,255,0.6); border-radius: 1px;
		box-shadow: 0 0 10px rgba(255,255,255,0.3);
	}
	.ccam-guide-text{
		margin-top: 1rem; color: white; font-size: 0.9rem;
		text-shadow: 0 2px 4px rgba(0,0,0,0.5);
		background: rgba(0,0,0,0.4); padding: 0.5rem 1rem; border-radius: 20px;
	}

	.tabla-productos {
		width: 100%;
		border-collapse: collapse;
		margin-top: 10px;
	}

	.tabla-productos th {
		background-color: #f8f9fa;
		padding: 10px;
		text-align: left;
		font-weight: bold;
		border-bottom: 2px solid #dee2e6;
	}

	.tabla-productos td {
		padding: 10px;
		border-bottom: 1px solid #dee2e6;
	}

	.tabla-productos tr:hover {
		background-color: #f8f9fa;
	}

	.seccion-camara {
		background: #f8f9fa;
		padding: 15px;
		border-radius: 8px;
		margin-top: 15px;
	}

	@media (max-width: 768px) {
		#vue-search .subheader-separator {
			display: none;
		}
		#vue-search h6 {
			width: 100%;
			margin-bottom: 0.5rem;
		}
		#vue-search .d-flex.align-items-center {
			width: 100%;
			margin-left: 0 !important;
		}
		#vue-search .ml-5 {
			margin-left: 0 !important;
		}
		#vue-search span.text-dark-50 {
			width: 100%;
			margin-left: 0 !important;
			margin-top: 0.5rem;
		}

		#vue-modal-empacado .modal-dialog {
			margin: 0;
			max-width: 100%;
			height: 100vh;
			display: flex;
			align-items: stretch;
		}
		#vue-modal-empacado .modal-content {
			max-height: 100vh;
			height: 100vh;
			border-radius: 0;
			margin: 0;
		}
		#vue-modal-empacado .modal-header {
			padding: 0.75rem 1rem;
			flex-shrink: 0;
		}
		#vue-modal-empacado .modal-body {
			max-height: calc(100vh - 140px);
			padding: 0.75rem;
			overflow-y: auto;
			-webkit-overflow-scrolling: touch;
		}
		#vue-modal-empacado .modal-footer {
			padding: 0.75rem;
			flex-shrink: 0;
			flex-wrap: wrap;
		}
		#vue-modal-empacado .input-mobile {
			font-size: 16px;
			min-height: 44px;
		}
		#vue-modal-empacado .dropdown-item-mobile {
			min-height: 44px;
			padding: 0.75rem 1rem;
		}
		#vue-modal-empacado .col-6,
		#vue-modal-empacado .col-12 {
			margin-bottom: 1rem;
		}
		#vue-modal-empacado .btn-mobile {
			min-height: 44px;
			min-width: 120px;
			font-size: 0.95rem;
		}
		#vue-modal-empacado .btn-footer-mobile {
			min-height: 44px;
			font-size: 0.95rem;
			width: 100%;
			margin-bottom: 0.5rem;
		}
		#vue-modal-empacado .radio-label-mobile {
			min-height: 44px;
			display: flex;
			align-items: center;
			padding: 0.5rem;
		}
		#vue-modal-empacado .radio-label-mobile input[type="radio"] {
			width: 20px;
			height: 20px;
			margin-right: 0.5rem;
		}
		#vue-modal-empacado .dropdown-menu {
			max-height: 200px;
		}
		#vue-modal-empacado .img-thumbnail {
			min-height: 100px;
		}

		#vue-content .col-12 .d-flex.justify-content-between {
			float: none !important;
		}
		#vue-content .col-12 .d-flex.flex-wrap {
			width: 100%;
			justify-content: center;
		}
		#vue-content .col-12 .d-flex.flex-wrap > div:first-child {
			width: 100%;
			justify-content: center;
			margin-bottom: 1rem;
		}

		.ccam-toolbar {
			padding: 0.75rem;
			flex-wrap: wrap;
		}
		.ccam-toolbar .btn-camara-mobile {
			min-height: 44px;
			font-size: 0.85rem;
			padding: 0.5rem 0.9rem;
			margin: 0.25rem;
			white-space: nowrap;
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
		.ccam-toolbar .btn-camara-mobile i {
			margin-right: 0.4rem !important;
		}
		.ccam-toolbar .btn-camara-mobile span {
			display: inline;
		}
		.ccam-toolbar .d-flex.align-items-center {
			margin-right: 0.5rem !important;
		}
		.ccam-toolbar .d-flex.align-items-center span {
			font-size: 0.85rem;
		}
		.ccam-toolbar .d-flex.align-items-center .ml-2 {
			display: inline;
		}
		.ccam-video-wrap {
			padding: 0.25rem;
		}
		.ccam-video-wrap video {
			max-height: calc(100vh - 120px);
			border-radius: 4px;
		}
		.ccam-guide-text {
			font-size: 0.75rem;
			padding: 0.4rem 0.8rem;
		}
	}

	@media (min-width: 769px) {
		#vue-modal-empacado .btn-footer-mobile {
			width: auto;
			margin-bottom: 0;
		}
	}

	@media (max-width: 576px) {
		#vue-content .card-body {
			padding: 0.5rem;
		}
		#vue-content .table-responsive {
			font-size: 0.875rem;
		}
	}
</style>
