<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Ingreso detallado </h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<span>  
				Ingreso por: <strong class="text-success">+ {{monto_ingreso.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}} </strong> 
			</span>
			<!--div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  
				Acumulado: <strong v-bind:class="Math.abs(parseFloat(monto_ingreso) - parseFloat(monto_acumulado)) <= umbral_monto_subtotal? 'text-success' : 'text-danger'"> {{monto_acumulado.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}} </strong>			
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  		
				{{monto_faltante >= 0? 'Sobrante': 'Faltante'}}: <strong v-bind:class="Math.abs(monto_faltante) <= umbral_monto_subtotal? 'text-success' : 'text-danger'">{{ (monto_faltante >= 0? monto_faltante: (-1*monto_faltante)).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}} </strong> 
			</span-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
            <span>  		
				No. de productos: <strong>{{cantidad_productos}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
        </div>
        <!-- End of Info -->

        <!-- Start of Toolbar -->
        <div style="display: flex;">
            <span
                style="font-size: 1em; cursor: pointer"
                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                title="Entrada general" 
                data-content="Escribe un valor con el que quieras llenar todos los campos"
            >
                <input class="form-control" type="number" v-model="entrada_general" style="float:right;">
            </span>
            
            <button @click="llenar_entrada_general" class="btn btn-light-primary font-weight-bold btn-sm font-size-base ml-1" min="0" type="button">Llenar</button>
            <a @click="guardar" class="btn btn-light-primary font-weight-bold btn-sm font-size-base ml-1" type="button" v-bind:class="(Math.abs(parseFloat(monto_ingreso))>0)? '':'disabled'">Guardar</a>
        </div>
        <!-- End of Toolbar -->
    </div>
</div>


<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2" v-cloak>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="id_cuenta" class="card card-custom card-body " style="height: 80vh; overflow-y: auto; overflow-x: hidden;">
                    <!-- Start of Left Column -->
                    <div class="flex-grow-1" style="">

                        <h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{ codigo_orden }}</h1>

                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;">{{ status_cuenta }}</div>
                        </div>

                        <hr />

                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>
                                        Forma de pago
                                        <span
                                            style="font-size: 1em; cursor: pointer"
                                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                            title="Forma o método de pago" 
                                            data-content="Forma en que se ha pericibido este ingreso: transferencia, depósito, efectivo..."
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </label>
                                    
                                    <select v-bind:class="forma_pago_elegida? 'border-success' : 'border-danger'" @click="" class="form-control" v-model="forma_pago_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona la forma en que se pagará la cuenta">
                                        <option :value="null" disabled>Elige</option>
                                        <option v-for="forma_pago in lista_formas_pago" :value="forma_pago">{{forma_pago}}</option>
                                    </select>
                                    
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>
                                        Monto del pago
                                        <span
                                            style="font-size: 1em; cursor: pointer"
                                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                            title="Monto del ingreso" 
                                            data-content="Monto total del pago que se registrará, por default se llena con el saldo por pagar de la cuenta y automáticamente cambia conforme se seleccionan los productos relacionados"
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </label>
                                    <input @input="cambiar_monto_ingreso" type="number" v-model="monto" class="form-control" v-bind:class="monto && !isNaN(monto) && monto > 0? 'border-success' : 'border-danger'" disabled>
                                </div>
                            </div>

                            <div class="col-12" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
                                <div class="form-group">
                                    <label>
                                        Categoría primaria
                                        <span
                                            style="font-size: 1em; cursor: pointer"
                                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                            title="Categoría primaria" 
                                            data-content="Agrega manualmente la categoría primaria de este ingreso"
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </label>
                                    <select @click="" class="form-control" v-model="categoria_primaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categoría">
                                        <option :value="null">Elige una categoría</option>
                                        <option v-for="categoria in lista_categorias" :value="categoria.ID" v-if="categoria.TIPO == 'INGRESO' && categoria.ORDEN == 1">{{categoria.NOMBRE_CATEGORIA}}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
                                <div class="form-group">
                                    <label>
                                        Categoría secundaria
                                        <span
                                            style="font-size: 1em; cursor: pointer"
                                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                            title="Categoría secundaria" 
                                            data-content="Agrega manualmente la categoría secundaria dee ste ingreso"
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </label>
                                    <select @click="" class="form-control" v-model="categoria_secundaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categoría">
                                        <option :value="null">Elige una categoría</option>
                                        <option v-for="categoria in lista_categorias" :value="categoria.ID" v-if="categoria.TIPO == 'INGRESO' && categoria.ORDEN == 2">{{categoria.NOMBRE_CATEGORIA}}</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="form-group">
                                    <label>
                                        Referencia
                                        <span
                                            style="font-size: 1em; cursor: pointer"
                                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                            title="Referencia" 
                                            data-content="Agrega manualmente la referencia del voucher, comprobante, factura, o algún identificador que después te sirva de referencia. (Podrías capturar por ejemplo el del archivo que cargarás)"
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </label>
                                    <input type="text" v-model="referencia" class="form-control" placeholder="Referencia del pago, voucher, CEP, etc...">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label>
                                        Descripción
                                        <span
                                            style="font-size: 1em; cursor: pointer"
                                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                            title="Descripción" 
                                            data-content="Agrega alguna descripción o comentarios del pago realizado, "
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </label>
                                    <input type="text" v-model="descripcion" class="form-control" placeholder="Descripción o comentarios">
                                </div>
                                <div class="form-group">
                                    <label>
                                        Nombre del archivo
                                    </label>
                                    <input type="text" v-model="identificador_archivo" placeholder="p.e. Comprobante de transferencia" class="form-control">
                                    <span class="form-text text-muted">
                                        Dejar vacío este campo si no se piensa adjuntar un archivo
                                    </span>
                                </div>
                                <div id="dropzone-archivo-ingreso" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4" v-show="identificador_archivo!=''">
                                    <div class="dropzone-msg dz-message needsclick" >
                                        <h3 class="dropzone-msg-title">
                                            1 Solo archivo: xml, txt, xlsx o PDF, jpg, jpeg, gif, png
                                        </h3> 
                                        <span class="dropzone-msg-desc">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- End of Left Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 80vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener detalles de la cuenta y su orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
            <div class="col-sm-9 pl-3 h-100">
                <div v-if="id_cuenta" class="card card-custom" style="height: 80vh;" v-cloak>
                    <!-- Start of Right Column -->
                    <div class="card-header" >
                        <span
                            style="cursor: pointer" class="my-auto"
                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                            title="¿Qué hacer?" 
                            data-content=   "1) En la columna COBRADOS de la tabla, ingresa cuántas piezas están incluídas en ese pago. <br>
                                             2) El subtotal por producto lo podrás ver en la columna SUBTOTAL y al final el total resumido, mismo que representará el <b> MONTO del ingreso </b><br>
                                             3) Cuando tu ingreso sea un monto válido, hayas elegido un método de pago y en general tu captura sea correcta, podrás ver habilitado el botón de <b>Guardar</b>. <br><br>
                                            "
                        >
                            <h2 class="my-auto">Productos de la orden <sup>?</sup></h2> 
                            
                        </span>
                    </div>
                    
                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <table class="table table-head-custom tabla-productos-vm-hl">
                            <thead>
                                <tr class="align-middle text-center">
                                    <th class="align-middle" style="width: 25%;">PRODUCTO</th>
                                    <th style="width: 12%;">COSTO</th>
                                    <th style="width: 10%;">SOLICITADOS</th>
                                    <th style="width: 10%;">DEVUELTOS</th>
                                    <th style="width: 13%;">POR COBRAR</th>
                                    <th style="width: 10%;">COBRADOS</th>
                                    <th style="width: 10%;">SUBTOTAL</th>
                                    <th v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA" style="width: 10%;">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="detalle_productos.length > 0">
                                    <tr v-for="(producto, index) in detalle_productos">
                                        <td>
                                            {{ producto.NOMBRE_PRODUCTO }} <br>
                                            <span class="text-muted">
                                                {{ producto.SKU}} <br>
                                            </span>
                                        </td>
                                        <td>{{ producto.COSTO_INDIVIDUAL }}</td>
                                        <td>{{ producto.CANTIDAD_SOLICITADA }}</td>
                                        <td>{{ producto.CANTIDAD_DEVUELTA }}</td>
                                        <td>{{ producto.PIEZAS_COBRABLES}}</td>
                                        <td>
                                            <input @input="actualizar_cobrados(index, producto.COBRADOS)"  @blur="revisar_campo_vacio(index)" type="number" class="form-control" v-model="producto.COBRADOS" :max="producto.PIEZAS_COBRABLES">
                                        </td>
                                        <td>{{parseFloat(producto.SUBTOTAL).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}}</td>
                                        <td v-if="CONFIG && CONFIG.INV_ENVIO_PARCIAL_ORDEN_VENTA" style="text-align:center;">
                                            <div class="btn-group dropdown">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item" @click="mostrar_modal_historial(producto)">Ver movimientos</a>													
                                                </div>
                                            </div>																							
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="14" class="text-center pt-20">
                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                        </td>
                                    </tr>
                                </template>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-right"> <b> Total </b> </td>
                                    <td> {{ parseFloat(monto).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- End of Table Content -->

                    </div>
                    <!-- End of Right Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 80vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener los detalles de la orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de historial de movimientos -->
<div class="modal fade" id="vue-modal-historial-movimientos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true" v-cloak>
	<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-history text-primary mr-2"></i>
                    Historial de Movimientos
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
			<div class="modal-body">
				<div class="container-fluid">
					<!-- Información del producto -->
					<div class="row mb-5">
						<div class="col-12">
							<div class="card card-custom card-stretch">
								<div class="card-body p-4">
									<div class="d-flex align-items-center">
										<div class="symbol symbol-50 symbol-light-primary mr-4">
											<span class="symbol-label">
												<i class="fas fa-box text-primary font-size-h3"></i>
											</span>
										</div>
										<div class="d-flex flex-column">
											<h4 class="text-dark font-weight-bold mb-1">{{historial_producto.NOMBRE_PRODUCTO || 'N/A'}}</h4>
											<span class="text-muted font-size-sm">SKU: {{historial_producto.SKU || 'N/A'}}</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- Información del cliente y totales -->
					<div class="row mb-5" v-if="historial_producto.MOVIMIENTOS_INGRESOS && historial_producto.MOVIMIENTOS_INGRESOS.length > 0">
						<div class="col-md-3 mb-4">
							<div class="card card-custom card-stretch bg-light-primary">
								<div class="card-body p-4">
									<div class="d-flex align-items-center">
										<div class="symbol symbol-40 symbol-light-primary mr-3">
											<span class="symbol-label">
												<i class="fas fa-user text-primary"></i>
											</span>
										</div>
										<div class="d-flex flex-column">
											<span class="text-dark-75 font-weight-bolder font-size-sm">Cliente</span>
											<span class="text-primary font-weight-bold font-size-sm">{{historial_producto.MOVIMIENTOS_INGRESOS[0].NOMBRE_CLIENTE || 'N/A'}}</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3 mb-4">
							<div class="card card-custom card-stretch bg-light-primary">
								<div class="card-body p-4">
									<div class="d-flex align-items-center">
										<div class="symbol symbol-40 symbol-light-primary mr-3">
											<span class="symbol-label">
												<i class="fas fa-dollar-sign text-primary"></i>
											</span>
										</div>
										<div class="d-flex flex-column">
											<span class="text-dark-75 font-weight-bolder font-size-sm">Total Cobrado</span>
											<span class="text-primary font-weight-bold font-size-sm">{{formatCurrency(historial_producto.TOTAL_COBRADO_PRODUCTO || 0)}}</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3 mb-4">
							<div class="card card-custom card-stretch bg-light-primary">
								<div class="card-body p-4">
									<div class="d-flex align-items-center">
										<div class="symbol symbol-40 symbol-light-primary mr-3">
											<span class="symbol-label">
												<i class="fas fa-cubes text-primary"></i>
											</span>
										</div>
										<div class="d-flex flex-column">
											<span class="text-dark-75 font-weight-bolder font-size-sm">Piezas Cobradas</span>
											<span class="text-primary font-weight-bold font-size-sm">{{historial_producto.TOTAL_PIEZAS_COBRADAS || 0}}</span>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-3 mb-4">
							<div class="card card-custom card-stretch bg-light-primary">
								<div class="card-body p-4">
									<div class="d-flex align-items-center">
										<div class="symbol symbol-40 symbol-light-primary mr-3">
											<span class="symbol-label">
												<i class="fas fa-percentage text-primary"></i>
											</span>
										</div>
										<div class="d-flex flex-column">
											<span class="text-dark-75 font-weight-bolder font-size-sm">Cantidad de Ingresos</span>
											<span class="text-primary font-weight-bold font-size-sm">{{historial_producto.CANTIDAD_INGRESOS || 0}}</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Lista de movimientos -->
					<div class="row">
						<div class="col-12">
							<div class="card card-custom">
								<div class="card-header">
									<h3 class="card-title">
										<i class="fas fa-list-ul text-primary mr-2"></i>
										Movimientos Registrados
									</h3>
									<div class="card-toolbar">
										<span class="badge badge-primary badge-pill">{{historial_producto.MOVIMIENTOS_INGRESOS ? historial_producto.MOVIMIENTOS_INGRESOS.length : 0}} movimientos</span>
									</div>
								</div>
								<div class="card-body p-0">
									<div class="timeline timeline-1 mt-3" v-if="historial_producto.MOVIMIENTOS_INGRESOS && historial_producto.MOVIMIENTOS_INGRESOS.length > 0" style="margin-left: 20px;">
										<div class="timeline-item align-items-start" v-for="(movimiento, index) in historial_producto.MOVIMIENTOS_INGRESOS" :key="index">
											<div class="timeline-label font-weight-bolder text-dark-75 font-size-lg" style="min-width: 120px; padding-right: 20px;">
												{{formatDate(movimiento.FECHA_INGRESO)}}
											</div>
											<div class="timeline-badge">
												<i class="fa fa-genderless text-primary icon-xl"></i>
											</div>
											<div class="timeline-content text-muted font-weight-normal font-size-lg">
												<div class="card card-custom card-stretch">
													<div class="card-body p-4">
														<div class="row">
															<div class="col-md-2">
																<div class="d-flex flex-column text-center">
																	<span class="text-dark-75 font-weight-bolder font-size-sm">Piezas</span>
																	<span class="text-primary font-weight-bold font-size-h6">{{movimiento.PIEZAS_COBRADAS}}</span>
																</div>
															</div>
															<div class="col-md-2">
																<div class="d-flex flex-column text-center">
																<span class="text-dark-75 font-weight-bolder font-size-sm">Subtotal</span>
																<span class="text-primary font-weight-bold font-size-h6">{{formatCurrency(parseFloat(movimiento.SUBTOTAL_PRODUCTO))}}</span>
																</div>
															</div>
															<div class="col-md-3">
																<div class="d-flex flex-column text-center">
																	<span class="text-dark-75 font-weight-bolder font-size-sm">Usuario</span>
																	<span class="text-primary font-weight-bold">{{movimiento.NOMBRE_USUARIO || 'N/A'}}</span>
																</div>
															</div>
															<div class="col-md-3">
																<div class="d-flex flex-column text-center">
																	<span class="text-dark-75 font-weight-bolder font-size-sm">Hora</span>
																	<span class="text-muted">{{formatTime(movimiento.FECHA_INGRESO)}}</span>
																</div>
															</div>
														</div>
														<div class="row mt-3" v-if="movimiento.DESCRIPCION_INGRESO">
															<div class="col-12">
																<div class="d-flex flex-column text-center">
																	<span class="text-dark-75 font-weight-bolder font-size-sm mb-1">Descripción</span>
																	<div class="bg-light-primary rounded p-3">
																		<i class="fas fa-comment text-primary mr-2"></i>
																		<span class="text-dark-75">{{movimiento.DESCRIPCION_INGRESO}}</span>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="text-center py-10" v-else>
										<div class="symbol symbol-100 symbol-light-primary mb-5">
											<span class="symbol-label">
												<i class="fas fa-inbox text-primary font-size-h2"></i>
											</span>
										</div>
										<h4 class="text-dark font-weight-bold mb-2">Sin movimientos</h4>
										<p class="text-muted">Este producto no tiene movimientos registrados en la bitácora</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					<i class="fas fa-times mr-2"></i>
					Cerrar
				</button>
			</div>
		</div>
	</div>
</div>

<script>
    var global_id_cuenta = '<?= $_POST['id_cuenta'] ?? '' ?>';
</script>