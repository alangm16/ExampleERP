<!-- INICIA: Subheader de la vista -->
<div id="vue-app" class="subheader py-2 py-lg-4 subheader-solid" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Nota de venta</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <span class="font-weight-bold text-primary mr-4">
                    Folio: <span class="text-dark">{{ FOLIO_ORDEN || 'Ingresar folio' }}</span>
                </span>
                <span class="font-weight-bold text-primary mr-4">
                    Almacén: 
                    <span v-if="ID_ALMACEN" class="text-dark">{{ obtener_nombre_almacen() }}</span>
                    <span v-else class="text-muted">Seleccionar almacén</span>
                </span>
                <span class="font-weight-bold text-primary">
                    Cliente: 
                    <span v-if="ID_CLIENTE" class="text-dark">{{ obtener_nombre_cliente() }}</span>
                    <span v-else class="text-muted">Seleccionar cliente</span>
                </span>
            </div>
        </div>
    </div>
</div>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;" v-cloak>
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
            <!-- ROW PRINCIPAL PARA COLUMNAS -->
            <div class="row">
				<!-- SECCIÓN PRINCIPAL - 2/3 del ancho -->
				<div class="col-md-8">
					<div class="card card-custom mb-4">
						<div class="card-header">
							<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
								<div class="d-flex align-items-center flex-wrap mr-2">
									<h5 class="card-title mb-0">
										<i class="fas fa-plus-circle text-primary mr-2"></i>
										Nueva nota de venta
									</h5>
								</div>
							</div>
						</div>
						<div class="card-body" style="padding: 0.75rem;">
							<div class="row">
								<div class="col-md-4">
									<div class="form-group mb-1">
										<label class="mb-1"> Folio nota <span class="text-danger">*</span></label>
										<input v-model="FOLIO_ORDEN" type="text" placeholder="Ej: ORD-2025-0001" class="form-control form-control-sm">
										<small class="form-text text-muted" style="font-size: 0.85rem;">Formato sugerido: ORD-YYYY-NNNN (debe ser único)</small>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-1">
										<label class="mb-1"> Almacén <span class="text-danger">*</span></label>
										<select v-model="ID_ALMACEN" :disabled="hay_productos_seleccionados" class="form-control form-control-sm">
											<option :value="null">Seleccionar almacén</option>
											<option v-for="almacen in almacenes" :key="almacen.ID_ALMACEN" :value="almacen">
												{{almacen.NOMBRE}}
											</option>
										</select>
										<small v-if="hay_productos_seleccionados" class="form-text text-warning"><i class="fas fa-lock mr-1"></i>No se puede cambiar el almacén con productos agregados</small>
									</div>
								</div>
								<div class="col-md-4">
									<div class="form-group mb-1">
										<label class="mb-1"> Cliente <span class="text-danger">*</span></label>
										<v-autocomplete
											v-model="ID_CLIENTE"
											:items="clientes"
											:item-text="obtener_texto_cliente"
											item-value="ID_CLIENTE"
											:return-object="true"
											:filter="filtrar_clientes_autocomplete"
											placeholder="Seleccionar cliente"
											outlined
											dense
											clearable
											hide-details="auto"
											:attach="true"
											:search-input.sync="busqueda_cliente"
											no-data-text="No hay clientes disponibles"
										>
											<template v-slot:item="{ item }">
												<div class="d-flex flex-column">
													<span class="font-weight-bold text-primary">{{ item.NOMBRE_CLIENTE }}</span>
													<span class="small">Folio: {{ item.FOLIO_CLIENTA }}</span>
												</div>
											</template>
										</v-autocomplete>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group mb-1">
										<label class="mb-1"> Fecha orden <span class="text-danger">*</span></label>
										<input v-model="FECHA_ORDEN" type="date" class="form-control form-control-sm">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-1">
										<label class="mb-1"> Fecha evento </label>
										<input v-model="FECHA_EVENTO" type="date" class="form-control form-control-sm">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group mb-1">
										<label class="mb-1"> Fecha promesa </label>
										<input v-model="FECHA_PROMESA" type="date" class="form-control form-control-sm">
										<small class="form-text text-muted" style="font-size: 0.85rem;">Fecha en que se promete entregar el pedido</small>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-1">
										<label class="mb-1"> Fecha brindis </label>
										<input v-model="FECHA_BRINDIS" type="date" class="form-control form-control-sm">
										<small class="form-text text-muted" style="font-size: 0.85rem;">Fecha del brindis del evento</small>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-6">
									<div class="form-group mb-1">
										<label class="mb-1"> Estado orden <span class="text-danger">*</span></label>
										<input v-model="estado_orden_texto" type="text" class="form-control form-control-sm" readonly>
										<small class="form-text text-muted" style="font-size: 0.85rem;">Las nuevas órdenes siempre inician en estado PLANIFICADO</small>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-1">
										<label class="mb-1"> Observaciones </label>
										<textarea v-model="OBSERVACIONES" placeholder="Escribe alguna observación sobre la orden" class="form-control form-control-sm" rows="2"></textarea>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="card card-custom">
						<div class="card-header">
							<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
								<div class="d-flex align-items-center flex-wrap mr-2">
									<h5 class="card-title mb-0">
										<i class="fas fa-box text-primary mr-2"></i>
										Detalle de personas ({{personas_detalle.length}})
									</h5>
								</div>
								<div class="d-flex align-items-center">
									<button @click="agregar_persona" class="btn btn-primary btn-sm">
										<i class="fas fa-plus mr-1"></i>
										Agregar persona
									</button>
								</div>
							</div>
						</div>
						<div class="card-body" style="padding: 0.75rem;">
							<!-- Lista de productos -->
							<div v-for="(persona, index) in personas_detalle" :key="index" class="border rounded p-3 mb-3" v-cloak>
								<div class="d-flex justify-content-between align-items-center mb-2">
									<h6 class="mb-0">Persona {{ index + 1 }}</h6>
									<button @click="eliminar_persona(index)" class="btn btn-sm btn-danger">
										<i class="fas fa-trash"></i>
									</button>
								</div>
								
								<div class="row">
									<div class="col-md-2">
										<div class="form-group mb-1">
											<label class="mb-1"> Folio persona </label>
											<input v-model="persona.FOLIO_PERSONA" type="text" class="form-control form-control-sm" placeholder="Ej: DP-001">
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group mb-1">
											<label class="mb-1"> Nombre completo <span class="text-danger">*</span></label>
											<input v-model="persona.NOMBRE_COMPLETO" type="text" class="form-control form-control-sm" placeholder="Nombre completo de la persona">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Teléfono </label>
											<input v-model="persona.TELEFONO_PERSONA" type="tel" class="form-control form-control-sm" placeholder="Ej: 5512345678">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Relación cliente </label>
											<select v-model="persona.RELACION_CLIENTE" class="form-control form-control-sm">
												<option value="">Seleccionar relación</option>
												<option value="NOVIA">Novia</option>
												<option value="NOVIO">Novio</option>
												<option value="DAMA_HONOR">Dama de honor</option>
												<option value="QUINCEANERA">Quinceañera</option>
												<option value="NINA_FLORES">Niña de flores</option>
												<option value="MADRINA">Madrina</option>
												<option value="MAMA_NOVIA">Mamá de la novia</option>
												<option value="MAMA_NOVIO">Mamá del novio</option>
												<option value="PAPA_NOVIA">Papá de la novia</option>
												<option value="PAPA_NOVIO">Papá del novio</option>
												<option value="HERMANA_NOVIA">Hermana de la novia</option>
												<option value="HERMANA_NOVIO">Hermana del novio</option>
												<option value="ABUELA_NOVIA">Abuela de la novia</option>
												<option value="ABUELA_NOVIO">Abuela del novio</option>
												<option value="TIA_NOVIA">Tía de la novia</option>
												<option value="TIA_NOVIO">Tía del novio</option>
												<option value="PRIMA_NOVIA">Prima de la novia</option>
												<option value="PRIMA_NOVIO">Prima del novio</option>
												<option value="AMIGA">Amiga</option>
												<option value="AMIGO">Amigo</option>
												<option value="INVITADA">Invitada</option>
												<option value="INVITADO">Invitado</option>
												<option value="OTRO">Otro</option>
											</select>
										</div>
									</div>
								</div>
								
								<div class="row">
									<div class="col-md-5">
										<div class="form-group mb-1">
											<label class="mb-1"> Producto <span class="text-danger">*</span></label>
											<v-autocomplete
												class="producto-autocomplete"
												v-model="persona.ID_PRODUCTO"
												:items="productos"
												item-text="NOMBRE_PRODUCTO"
												item-value="ID_PRODUCTO"
												:filter="filtrar_productos_autocomplete"
												placeholder="Buscar producto..."
												outlined
												dense
												clearable
												hide-details="auto"
												:attach="true"
												:search-input.sync="persona.busqueda_producto"
												no-data-text="No hay productos disponibles"
												:disabled="!ID_ALMACEN"
												@change="seleccionar_producto(index)"
											>
												<template v-slot:item="{ item }">
													<div class="d-flex flex-column">
														<span class="font-weight-bold text-primary">{{ item.NOMBRE_PRODUCTO }}</span>
														<span class="small">SKU: {{ item.SKU || 'Sin SKU' }}</span>
													</div>
												</template>
											</v-autocomplete>
											<div v-if="!ID_ALMACEN" class="form-text text-warning">
												Selecciona un almacén primero
											</div>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Talla </label>
											<select v-model="persona.ID_TALLA" @change="seleccionar_talla(index)" class="form-control form-control-sm">
												<option value="">Seleccionar</option>
												<option v-for="talla in persona.tallas_disponibles" :key="talla.ID_PRODUCTO_TALLA" :value="talla.ID_TALLA">
													{{talla.NOMBRE_TALLA}}
												</option>
											</select>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group mb-1">
											<label class="mb-1"> Color </label>
											<input v-model="persona.COLOR" type="text" class="form-control form-control-sm" placeholder="Ej: Rojo, Azul">
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Medida busto (cm) </label>
											<input v-model="persona.MEDIDA_BUSTO" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="0.00">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Medida cintura (cm) </label>
											<input v-model="persona.MEDIDA_CINTURA" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="0.00">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Medida cadera (cm) </label>
											<input v-model="persona.MEDIDA_CADERA" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="0.00">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Medida altura (cm) </label>
											<input v-model="persona.MEDIDA_ALTURA" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="0.00">
										</div>
									</div>
								</div>
								
								<div class="row">
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Cantidad <span class="text-danger">*</span></label>
											<input v-model="persona.CANTIDAD" @input="calcular_subtotal(index)" type="number" min="1" step="0.01" class="form-control form-control-sm" placeholder="0.00">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Precio unitario <span class="text-danger">*</span></label>
											<input v-model="persona.PRECIO_UNITARIO" @input="calcular_subtotal(index)" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="0.00" >
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Precio adicional </label>
											<input v-model="persona.PRECIO_ADICIONAL" @input="calcular_subtotal(index)" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="0.00">
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group mb-1">
											<label class="mb-1"> Subtotal </label>
											<input v-model="persona.SUBTOTAL" type="number" min="0" step="0.01" class="form-control form-control-sm" readonly placeholder="0.00">
										</div>
									</div>
								</div>
								
								<div class="row">
									<div class="col-md-6">
										<div class="form-group mb-1">
											<label class="mb-1"> Especificaciones </label>
											<textarea v-model="persona.ESPECIFICACIONES" class="form-control form-control-sm" rows="2" placeholder="Detalles técnicos del producto"></textarea>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group mb-1">
											<label class="mb-1"> Detalles especiales </label>
											<textarea v-model="persona.DETALLES_ESPECIALES" class="form-control form-control-sm" rows="2" placeholder="Requerimientos especiales"></textarea>
										</div>
									</div>
								</div>
								
								<div class="row">
									<div class="col-md-6">
										<div class="form-group mb-1">
											<label class="mb-1"> Observaciones </label>
											<textarea v-model="persona.OBSERVACIONES" class="form-control form-control-sm" rows="2" placeholder="Observaciones adicionales"></textarea>
										</div>
									</div>
								</div>
							</div>
							
							<!-- Mensaje cuando no hay productos -->
							<div v-if="personas_detalle.length === 0" class="text-center py-4">
								<i class="fas fa-box fa-3x text-muted mb-3"></i>
								<h6 class="text-muted">No hay personas agregadas</h6>
								<p class="text-muted">Haz clic en "Agregar persona" para comenzar</p>
							</div>
						</div>
					</div>
				</div>
				
				<!-- RESUMEN DEL PEDIDO -->
				<div class="col-md-4">
					<div class="card card-custom" style="position: sticky; top: 110px; z-index: 1000; max-height: calc(100vh - 40px); overflow-y: auto;" v-cloak>
						<div class="card-header">
							<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
								<div class="d-flex align-items-center flex-wrap mr-2">
									<h5 class="card-title mb-0">
										<i class="fas fa-clipboard-list text-primary mr-2"></i>
										Resumen del pedido
									</h5>
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="mb-3">
								<div class="d-flex justify-content-between align-items-start">
									<div>
										<h6 class="text-muted mb-1">Folio</h6>
										<p class="mb-0 font-weight-bold text-primary">{{FOLIO_ORDEN || 'Ingresar folio'}}</p>
									</div>
									<div class="text-right">
										<h6 class="text-muted mb-1">Almacén</h6>
										<p v-if="ID_ALMACEN" class="mb-0 font-weight-bold">{{obtener_nombre_almacen()}}</p>
										<p v-else class="mb-0 text-muted">Seleccionar almacén</p>
									</div>
								</div>
							</div>
							
							<div class="mb-3">
								<div class="d-flex justify-content-between align-items-start">
									<div>
										<h6 class="text-muted mb-1">Cliente</h6>
										<p v-if="ID_CLIENTE" class="mb-0 font-weight-bold">{{obtener_nombre_cliente()}}</p>
										<p v-else class="mb-0 text-muted">Seleccionar cliente</p>
										<small v-if="ID_CLIENTE" class="text-muted">{{obtener_folio_cliente()}}</small>
									</div>
									<div class="text-right">
										<h6 class="text-muted mb-1">Estado</h6>
										<span :class="obtener_clase_estado(estado_orden_texto)" class="badge">{{estado_orden_texto}}</span>
									</div>
								</div>
							</div>
							
							<div class="mb-3">
								<div class="d-flex justify-content-between align-items-start">
									<div>
										<h6 class="text-muted mb-1">Fecha orden</h6>
										<p class="mb-0">{{FECHA_ORDEN ? formatear_fecha_segura(FECHA_ORDEN) : 'Seleccionar fecha'}}</p>
									</div>
									<div v-if="FECHA_EVENTO" class="text-right">
										<h6 class="text-muted mb-1">Fecha evento</h6>
										<p class="mb-0 text-info">{{formatear_fecha_segura(FECHA_EVENTO)}}</p>
									</div>
								</div>
							</div>
							
							<hr>
							
							<div class="mb-3">
								<h6 class="text-muted mb-2">Personas ({{personas_detalle.length}})</h6>
								<div v-if="personas_detalle.length > 0">
									<div v-for="(persona, index) in personas_detalle" :key="index" class="d-flex justify-content-between mb-1">
										<small class="text-truncate" style="max-width: 150px;" :title="persona.NOMBRE_COMPLETO">
											{{persona.NOMBRE_COMPLETO || 'Sin nombre'}}
										</small>
										<small class="font-weight-bold">${{parseFloat(persona.SUBTOTAL || 0).toFixed(2)}}</small>
									</div>
								</div>
								<div v-else class="text-center py-2">
									<small class="text-muted">No hay personas agregadas</small>
								</div>
							</div>
							
							<hr>
							
							<div class="d-flex justify-content-between">
								<strong class="text-primary">Total:</strong>
								<strong class="text-primary">${{total_orden.toFixed(2)}}</strong>
							</div>
							
							<hr>
							
							<div class="text-center">
								<button @click="guardar_orden_completa" :disabled="!validar_formulario_completo()" :class="{'btn-primary': validar_formulario_completo(), 'btn-secondary': !validar_formulario_completo()}" :style="{'cursor': validar_formulario_completo() ? 'pointer' : 'not-allowed'}" class="btn btn-sm mr-2">
									<i class="fas fa-save mr-1"></i>
									Guardar orden completa
								</button>
								<button @click="mostrar_modal_imprimir" :disabled="!validar_formulario_completo()" :class="{'btn-light-primary': validar_formulario_completo(), 'btn-secondary': !validar_formulario_completo()}" :style="{'cursor': validar_formulario_completo() ? 'pointer' : 'not-allowed'}" class="btn btn-sm">
									<i class="fas fa-print mr-1"></i>
									Imprimir
								</button>
							</div>
							
							<!-- Botón para ver insumos faltantes (solo aparece cuando hay problemas de stock) -->
							<div v-if="hay_problemas_stock" class="text-center mt-3">
								<button @click="mostrar_modal_insumos_faltantes" class="btn btn-warning btn-sm">
									<i class="fas fa-exclamation-triangle mr-2"></i>
									Ver insumos faltantes para fabricación
								</button>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- FIN: VISTA -->
		</div>
	</div>
</div>
<!-- FIN: Cuerpo de la vista -->

<!-- INICIA: Modal para imprimir orden de venta -->
<div id="vue-modal-imprimir-orden" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade show" aria-modal="true" v-cloak>
	<div role="document" class="modal-dialog" style="max-width: 600px;">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Vista previa - Orden de venta</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div class="text-center mb-3">
					<div id="orden_imprimir" v-html="orden_imprimir || 'Cargando vista previa...'" class="mx-auto" style="max-width: 500px; background: white; padding: 20px; border: 1px solid #ddd; min-height: 200px;"></div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
				<button @click="imprimir_orden" type="button" class="btn btn-primary font-weight-bold">
					<i class="fas fa-print mr-1"></i>
					Imprimir
				</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para imprimir orden de venta -->

<!-- INICIA: Modal para mostrar insumos faltantes -->
<div id="vue-modal-insumos-faltantes" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade" aria-modal="true" v-cloak>
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">	
					<i class="fas fa-exclamation-triangle text-warning mr-2"></i>
					Insumos faltantes para fabricación
				</h5>
				<button type="button" data-dismiss="modal" aria-label="Close" class="close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-body">
				<div v-if="productos_con_problemas.length > 0">
					<div v-for="(persona, index) in productos_con_problemas" :key="index" class="mb-4">
						<div class="card">
							<div class="card-header">
								<h6 class="mb-1">
									<i class="fas fa-user mr-2"></i>
									{{persona.NOMBRE_COMPLETO || 'Sin nombre'}} - Cantidad: {{persona.CANTIDAD}}
								</h6>
								<small class="text-muted">
									<i class="fas fa-info-circle mr-1"></i>
									Se requiere fabricar productos adicionales debido a stock insuficiente
								</small>
							</div>
							<div class="card-body">
								<div v-if="persona.mensaje_stock" class="mb-4">
									<div class="d-flex align-items-center p-3 rounded" :style="persona.alerta_stock === 'danger' ? 'background-color: #f8d7da; border-left: 4px solid #dc3545;' : 'background-color: #fff3cd; border-left: 4px solid #ffc107;'">
										<div class="mr-3">
											<i :class="persona.alerta_stock === 'danger' ? 'fas fa-times-circle text-danger' : 'fas fa-exclamation-triangle text-warning'" style="font-size: 1.5rem;"></i>
										</div>
										<div class="flex-grow-1">
											<h6 class="mb-1 font-weight-bold" :class="persona.alerta_stock === 'danger' ? 'text-danger' : 'text-warning'">
												{{persona.alerta_stock === 'danger' ? 'No se puede fabricar' : 'Fabricación limitada'}}
											</h6>
											<p class="mb-0 text-muted small">{{persona.mensaje_stock}}</p>
										</div>
									</div>
								</div>

								<div v-if="persona.insumos_faltantes && persona.insumos_faltantes.length > 0">
									<div class="table-responsive">
										<table class="table table-sm table-bordered">
											<thead class="thead-light">
												<tr>
													<th>Insumo</th>
													<th>SKU</th>
													<th>Por Producto</th>
													<th>Productos Extra</th>
													<th>Total Necesario</th>
													<th>Disponible</th>
													<th>Falta</th>
													<th>Unidad</th>
													<th>Tipo</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="insumo in persona.insumos_faltantes" :key="insumo.id_insumo">
													<td>
														<strong>{{insumo.nombre_insumo}}</strong>
														<div v-if="insumo.observaciones" class="small text-muted">
															{{insumo.observaciones}}
														</div>
													</td>
													<td>
														<code>{{insumo.sku}}</code>
													</td>
													<td class="text-center">
														{{insumo.cantidad_por_producto}}
													</td>
													<td class="text-center">
														{{insumo.productos_extra_necesarios}}
													</td>
													<td class="text-center">
														{{insumo.cantidad_total_necesaria}}
													</td>
													<td class="text-center">
														{{insumo.stock_disponible}}
													</td>
													<td class="text-center">
														{{insumo.cantidad_falta}}
													</td>
													<td class="text-center">
														<small>{{insumo.unidad_medida}}</small>
													</td>
													<td class="text-center">
														<span v-if="insumo.es_opcional" class="badge badge-warning">
															<i class="fas fa-exclamation-triangle mr-1"></i>
															Opcional
														</span>
														<span v-else>
															<i class="fas fa-exclamation-circle mr-1"></i>
															Obligatorio
														</span>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
								<div v-else class="alert alert-success">
									<i class="fas fa-check-circle mr-2"></i>
									No faltan insumos para este producto.
								</div>
							</div>
						</div>
					</div>
				</div>

				<div v-else class="text-center py-4">
					<i class="fas fa-check-circle fa-3x text-success mb-3"></i>
					<h5 class="text-success">¡Excelente!</h5>
					<p class="text-muted">No hay problemas de stock en los productos seleccionados.</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para mostrar insumos faltantes -->

<!-- INICIA: Modal para pago inicial -->
<div id="vue-modal-pago" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" class="modal fade" v-cloak>
	<div role="document" class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					<i class="fas fa-dollar-sign mr-2"></i>
					Cuenta por cobrar
				</h5>
			</div>
			<div class="modal-body">
				<div class="alert alert-light">
					<div class="alert-text">
						<i class="fas fa-check-circle mr-2"></i>
						<strong>Orden creada correctamente.</strong> Ahora registra el pago inicial o déjalo en $0.00 para pago posterior.
					</div>
				</div>
				<div class="alert alert-light-info border border-primary border-3 mb-4">
					<div class="form-group mb-0">
						<label class="font-weight-bold d-block mb-3">
							<i class="fas fa-list-ul mr-2"></i>
							Tipo de gestión de pagos
						</label>
						<div class="row">
							<div class="col-md-6">
								<div class="custom-control custom-radio mb-2">
									<input type="radio" id="pago_general" name="tipo_pago" class="custom-control-input" value="0" v-model="tipo_pago_detallable">
									<label class="custom-control-label" for="pago_general">
										<strong>Pago General</strong>
										<small class="d-block text-muted">Un solo pago para toda la orden (más simple)</small>
									</label>
								</div>
							</div>
							<div class="col-md-6">
								<div class="custom-control custom-radio mb-2">
									<input type="radio" id="pago_persona" name="tipo_pago" class="custom-control-input" value="1" v-model="tipo_pago_detallable">
									<label class="custom-control-label" for="pago_persona">
										<strong>Pago por Persona</strong>
										<small class="d-block text-muted">Gestión individual de pagos por cada persona</small>
									</label>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="row mb-4">
					<div class="col-md-6">
						<div class="card card-custom bg-light-primary">
							<div class="card-body py-4">
								<div class="text-primary mb-2"><i class="fas fa-shopping-cart mr-2"></i>Total de la orden</div>
								<h2 class="font-weight-bold text-primary mb-0">${{total_orden.toFixed(2)}}</h2>
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div class="card card-custom"
							:class="
								(monto_pago_inicial == 0) ? 'bg-light-warning' :
								(monto_pago_inicial < total_orden) ? 'bg-light-primary' :
								'bg-light-success'">
							<div class="card-body py-4">
								<div class="mb-2"
									:class="
										(monto_pago_inicial == 0) ? 'text-warning' :
										(monto_pago_inicial < total_orden) ? 'text-primary' :
										'text-success'">
									<i class="fas fa-clock mr-2"></i>Saldo pendiente
								</div>
								<h2 class="font-weight-bold mb-0"
									:class="
										(monto_pago_inicial == 0) ? 'text-warning' :
										(monto_pago_inicial < total_orden) ? 'text-primary' :
										'text-success'">
									${{(total_orden - monto_pago_inicial).toFixed(2)}}
								</h2>
							</div>
						</div>
					</div>
				</div>
				<div class="separator separator-dashed my-5"></div>
				
				<div v-if="tipo_pago_detallable === '0'">
					<div class="form-group">
						<label class="font-weight-bold">Monto del pago inicial <span class="text-muted">(opcional)</span></label>
						<div class="input-group input-group-lg">
							<div class="input-group-prepend">
								<span class="input-group-text bg-primary text-white">
									<i class="fas fa-dollar-sign"></i>
								</span>
							</div>
							<input v-model.number="monto_pago_inicial" type="number" step="0.01" min="0" :max="total_orden" placeholder="0.00" class="form-control form-control-lg font-weight-bold">
						</div>
						<span class="form-text text-muted">Si el cliente pagará después, déjalo en $0.00</span>
					</div>
				</div>

				<div v-if="tipo_pago_detallable === '1'">
					<h6 class="font-weight-bold mb-4">
						<i class="fas fa-users mr-2"></i>
						Pagos individuales por persona
					</h6>
					<div class="card mb-3" v-for="(persona, index) in personas_detalle" :key="index">
						<div class="card-body">
							<div class="row align-items-center">
								<div class="col-md-5">
									<div class="d-flex align-items-center">
										<div class="symbol symbol-40 symbol-light-primary mr-3">
											<span class="symbol-label font-size-h5 font-weight-bold">{{index + 1}}</span>
										</div>
										<div>
											<div class="font-weight-bold text-dark-75">{{persona.NOMBRE_COMPLETO || 'Persona ' + (index + 1)}}</div>
											<div class="text-muted font-size-sm">Total: ${{parseFloat(persona.SUBTOTAL || 0).toFixed(2)}}</div>
										</div>
									</div>
								</div>
								<div class="col-md-7">
									<label class="font-weight-bold font-size-sm">Monto del pago inicial</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<span class="input-group-text bg-light-primary text-primary">
												<i class="fas fa-dollar-sign"></i>
											</span>
										</div>
										<input 
											v-model.number="persona.monto_pago" 
											type="number" 
											step="0.01" 
											min="0" 
											:max="parseFloat(persona.SUBTOTAL || 0)" 
											placeholder="0.00" 
											class="form-control font-weight-bold">
									</div>
									<span class="form-text text-muted">Máximo: ${{parseFloat(persona.SUBTOTAL || 0).toFixed(2)}}</span>
								</div>
							</div>
						</div>
					</div>
					<div class="alert alert-light-info">
						<div class="d-flex align-items-center">
							<i class="fas fa-calculator mr-3 font-size-h4"></i>
							<div class="flex-grow-1">
								<div class="font-weight-bold">Total de pagos registrados</div>
								<div class="text-muted font-size-sm">Suma de todos los pagos individuales</div>
							</div>
							<div class="font-size-h3 font-weight-boldest text-primary">
								${{total_pagos_personas.toFixed(2)}}
							</div>
						</div>
					</div>
				</div>

				<div class="row" v-if="monto_pago_inicial > 0">
					<div class="col-md-6">
						<div class="form-group">
							<label class="font-weight-bold">Fecha del primer pago <span class="text-danger">*</span></label>
							<input v-model="fecha_primer_pago" type="date" class="form-control">
							<span class="form-text text-muted">Selecciona la fecha en que se realiza el pago inicial.</span>
						</div>
					</div>
				</div>
				<div class="row" v-if="monto_pago_inicial > 0">
					<div class="col-md-4">
						<div class="form-group">
							<label class="font-weight-bold">Folio de ingreso</label>
							<input v-model="folio_ingreso" type="text" placeholder="Ej: ING-2025-0001" class="form-control">
							<span class="form-text text-muted">Opcional. Si se deja vacío, se generará automáticamente.</span>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label class="font-weight-bold">Referencia/No. de operación</label>
							<input v-model="referencia_pago" type="text" placeholder="Ej: Transferencia 1234, Cheque 5678" class="form-control">
							<span class="form-text text-muted">Opcional</span>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label class="font-weight-bold">Método de pago <span class="text-danger">*</span></label>
							<select v-model="metodo_pago" class="form-control">
								<option value="EFECTIVO">Efectivo</option>
								<option value="TARJETA">Tarjeta</option>
								<option value="TRANSFERENCIA">Transferencia</option>
								<option value="CHEQUE">Cheque</option>
								<option value="OTRO">Otro</option>
							</select>
						</div>
					</div>
				</div>
				<div class="form-group" v-if="monto_pago_inicial > 0">
					<label class="font-weight-bold">Observaciones del pago</label>
					<textarea v-model="observaciones_pago" rows="2" placeholder="Ej: Anticipo del 50%..." class="form-control"></textarea>
				</div>
				<div class="alert alert-light-warning mt-4" v-if="!monto_pago_inicial || monto_pago_inicial == 0">
					<div class="alert-text">
						<i class="fas fa-info-circle mr-2"></i>
						<strong>Sin pago inicial:</strong> La cuenta por cobrar se creará con estado <span class="badge badge-warning">PENDIENTE</span>
					</div>
				</div>
				<div class="alert alert-light-success mt-4" v-else-if="monto_pago_inicial >= total_orden">
					<div class="alert-text">
						<i class="fas fa-check-circle mr-2"></i>
						<strong>Pago completo:</strong> La cuenta por cobrar se marcará como <span class="badge badge-success">PAGADO</span>
					</div>
				</div>
				<div class="alert alert-light-warning mt-4" v-else>
					<div class="alert-text">
						<i class="fas fa-exclamation-circle mr-2"></i>
						<strong>Pago parcial:</strong> La cuenta por cobrar quedará en estado <span class="badge badge-primary">PARCIAL</span>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button @click="guardar_cuenta_cobrar" type="button" class="btn btn-primary btn-lg font-weight-bold px-8">
					<i class="fas fa-check mr-2"></i>
					{{monto_pago_inicial > 0 ? 'Registrar pago y finalizar' : 'Continuar sin pago'}}
				</button>
			</div>
		</div>
	</div>
</div>
<!-- FIN: Modal para pago inicial -->
