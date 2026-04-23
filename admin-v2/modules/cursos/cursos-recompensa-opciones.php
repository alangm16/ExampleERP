<?php
$id_recompensa = $_REQUEST['id_recompensa'] ?? '';
?>
<script>var global_id_recompensa = <?= $id_recompensa ? "'".$id_recompensa."'" : 'null' ?>;</script>
<div id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestionar opciones de compra para {{nombre_recompensa}}</h6>
			</div>
			<div class="d-flex align-items-center">
				<a @click="agregar_opcion()" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" style="cursor: pointer;"> Añadir opción </a>
			</div>
		</div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
		<div class="d-flex flex-column-fluid">
			<div class="container-fluid">
				<div v-if="opciones.length === 0 && !cargando" class="card card-custom">
					<div class="card-body text-center py-15">
						<div class="mb-8">
							<i class="fas fa-gift text-muted opacity-50" style="font-size: 5rem;"></i>
						</div>
						<h3 class="text-dark font-weight-bold mb-4">Aún no hay opciones</h3>
						<p class="text-muted font-size-lg mb-8 mx-auto" style="max-width: 400px;">
							Esta recompensa no tiene opciones de compra creadas. Comienza agregando la primera opción.
						</p>
						<button class="btn btn-primary btn-lg" @click="agregar_opcion()">Crear primera opción</button>
					</div>
				</div>
				<div v-else>
					<div v-for="(opcion, index) in opciones" :key="opcion.ID || 'temp-' + index" class="mb-5">
						<div class="card card-custom opcion-card" :class="{'opcion-card-editing': opcion.editing}">
							<div class="card-header border-0 pt-5">
								<div class="card-title">
									<h4 class="text-dark d-flex align-items-center">
										<i class="fas fa-shopping-bag text-primary mr-2" style="font-size: 1.2rem;"></i>
										Opción {{ index + 1 }}
									</h4>
								</div>
								<div class="card-toolbar">
									<div class="d-flex align-items-center mr-3">
										<label class="mb-0 mr-2 text-dark font-weight-bold">Estado:</label>
										<span class="switch switch-primary mr-2">
											<label>
												<input v-model="opcion.ACTIVO" type="checkbox" :checked="opcion.ACTIVO == 1" @change="opcion.ACTIVO = opcion.ACTIVO ? 1 : 0" />
												<span></span>
											</label>
										</span>
										<span class="label label-inline font-weight-bold" :class="opcion.ACTIVO == 1 ? 'label-light-success' : 'label-light-warning'">
											{{ opcion.ACTIVO == 1 ? 'ACTIVO' : 'INACTIVO' }}
										</span>
									</div>
									<button @click="guardar_opcion(opcion)" class="btn btn-primary btn-sm font-weight-bold mr-2" :disabled="guardando">
										<i class="fas fa-save mr-1"></i> Guardar
									</button>
									<button @click="eliminar_opcion(opcion)" class="btn btn-danger btn-sm font-weight-bold">
										<i class="fas fa-trash mr-1"></i> Eliminar
									</button>
								</div>
							</div>
							<div class="card-body pt-0">
								<div class="form-group row">
									<label class="col-3 col-form-label">Título: <span class="text-danger">*</span></label>
									<div class="col-9">
										<input v-model="opcion.NOMBRE" class="form-control" type="text" placeholder="Nombre de la opción">
									</div>
								</div>
								<div class="form-group row">
									<label class="col-3 col-form-label">Descripción: </label>
									<div class="col-9">
										<textarea v-model="opcion.DESCRIPCION" class="form-control" rows="3" placeholder="Descripción de la opción"></textarea>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-3 col-form-label">Categoría: </label>
									<div class="col-9">
										<select v-model="opcion.CATEGORIA" class="form-control">
											<option value="">Selecciona una categoría</option>
											<option v-for="categoria in categorias_disponibles" :key="categoria" :value="categoria">
												{{categoria}}
											</option>
										</select>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-3 col-form-label">Costo (puntos): <span class="text-danger">*</span></label>
									<div class="col-9">
										<input v-model="opcion.COSTO" class="form-control" type="number" min="0" placeholder="Costo en puntos">
									</div>
								</div>
								<div class="form-group row">
									<label class="col-3 col-form-label">Cupones: </label>
									<div class="col-9">
										<div class="card">
											<div class="card-header py-2 d-flex justify-content-between align-items-center">
												<div class="d-flex align-items-center">
													<i class="fas fa-ticket-alt text-primary mr-2" style="font-size: 1.1rem;"></i>
													<h6 class="mb-0">Códigos de cupones</h6>
													<span class="badge badge-primary ml-3">{{opcion.cupones ? opcion.cupones.length : 0}} cupón(es)</span>
												</div>
												<div class="d-flex align-items-center">
													<i class="fas fa-filter text-primary mr-2"></i>
													<div class="mr-2 font-weight-bold">Estado:</div>
													<select v-model="opcion.filtro_estado" class="form-control form-control-sm" style="width: 180px;">
														<option value="DISPONIBLE">Disponible</option>
														<option value="EXPIRADO">Expirado</option>
														<option value="CANJEADO">Canjeado</option>
														<option value="TODOS">Todos</option>
													</select>
												</div>
											</div>
											<div class="card-body p-3">
												<div class="input-group mb-3">
													<input v-model="opcion.nuevo_cupon" 
														@keyup.enter="agregar_cupon(opcion)" 
														type="text" 
														placeholder="Ingresa código de cupón y presiona Enter" 
														class="form-control form-control-sm">
													<div class="input-group-append">
														<button @click="agregar_cupon(opcion)" 
																type="button" 
																class="btn btn-primary btn-sm"
																:disabled="!opcion.nuevo_cupon || opcion.nuevo_cupon.trim() === ''">
															<i class="fas fa-plus"></i> Agregar
														</button>
													</div>
												</div>
												<div v-if="opcion.cupones && opcion.cupones.length > 0" class="cupones-list">
													<div v-if="get_cupones_filtrados(opcion).length === 0" class="text-center text-muted py-4">
														<i class="fas fa-search fa-2x mb-2"></i>
														<p class="mb-0">No hay cupones en estado "{{opcion.filtro_estado.toLowerCase()}}"</p>
														<small>Cambia el filtro para ver otros estados</small>
													</div>
													<div v-else v-for="(cupon, cupon_index) in get_cupones_filtrados(opcion)" 
														:key="cupon.CODIGO + '-' + cupon_index" 
														class="cupon-item d-flex justify-content-between align-items-start mb-2 p-3 rounded"
														:class="{
															'cupon-disponible': cupon.ESTADO === 'DISPONIBLE',
															'cupon-expirado': cupon.ESTADO === 'EXPIRADO',
															'cupon-canjeado': cupon.ESTADO === 'CANJEADO'
														}">
														<div class="d-flex flex-column flex-grow-1">
															<div class="d-flex align-items-center mb-2">
																<i class="fas fa-ticket-alt text-primary mr-2"></i>
																<span class="font-weight-bold text-dark">{{ cupon.CODIGO }}</span>
															</div>
															<div v-if="cupon.ESTADO === 'DISPONIBLE' || cupon.ESTADO === 'EXPIRADO'" class="d-flex align-items-center mt-1">
																<label class="mb-1 d-block text-dark mr-2" style="font-size: 0.95rem;">Expiración:</label>
																<div class="input-group" style="max-width: 200px;">
																	<input 
																		type="date" 
																		class="form-control custom-date-input" 
																		:value="cupon.FECHA_EXPIRACION || ''"
																		@input="actualizar_fecha_expiracion(cupon, $event.target.value)"
																		:min="new Date().toISOString().split('T')[0]"
																	/>
																	<div class="input-group-append bg-white">
																		<button @click="limpiar_fecha_cupon(opcion, cupon)" type="button" class="btn btn-outline-danger btn-sm" title="Limpiar fecha">
																			<i class="fas fa-times"></i>
																		</button>
																	</div>
																</div>
															</div>
															<div v-else class="d-flex align-items-center mt-1 text-dark" style="font-size:0.95rem;">
																Canjeado el: {{ formatear_fecha(cupon.FECHA_CANJE) }}
															</div>
														</div>
														<div class="d-flex flex-column align-items-end ml-2">
															<span class="label label-inline mb-2"
																:class="{
																	'label-light-success': cupon.ESTADO === 'DISPONIBLE',
																	'label-light-danger': cupon.ESTADO === 'EXPIRADO',
																	'label-light-primary': cupon.ESTADO === 'CANJEADO'
																}">
																{{ cupon.ESTADO.toLowerCase() }}
															</span>
															<button v-if="cupon.ESTADO !== 'CANJEADO'" @click="eliminar_cupon(opcion, cupon)" 
																	type="button" 
																	class="btn btn-danger btn-sm"
																	title="Eliminar cupón">
																<i class="fas fa-trash text-white p-0"></i>
															</button>
														</div>
													</div>
												</div>
												<div v-else class="text-center text-muted py-3">
													<i class="fas fa-ticket-alt fa-2x mb-2"></i>
													<p class="mb-0">No hay cupones agregados</p>
													<small>Agrega al menos un cupón para continuar</small>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<style>
.cupon-item {
    transition: all 0.2s ease;
    border: 1px solid #e9ecef;
    background-color: #f9f9f9;
}

.cupon-item:hover {
    background-color: #f8f9fa !important;
    border-color: #007bff;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.cupones-list {
    max-height: 300px;
    overflow-y: auto;
}

.cupones-list::-webkit-scrollbar {
    width: 6px;
}

.cupones-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.cupones-list::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.cupones-list::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

[v-cloak] {
    display: none !important;
}

.custom-date-input {
    border: 1px solid #e1e3ea;
    border-radius: 0.25rem;
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.custom-date-input:focus {
    border-color: #3699FF;
    outline: 0;
    box-shadow: 0 0 0 0.2rem rgba(54, 153, 255, 0.25);
}

.opcion-card {
    border: 1px solid #E4E6EF;
    transition: all 0.2s ease;
}

.opcion-card:hover {
    border: 2px solid #3699FF;
    box-shadow: 0 2px 8px rgba(54, 153, 255, 0.1);
}

.opcion-card-editing {
    border: 2px solid #3699FF;
    box-shadow: 0 2px 8px rgba(54, 153, 255, 0.15);
}
</style>

