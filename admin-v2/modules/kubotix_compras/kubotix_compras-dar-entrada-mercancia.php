<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Dar entrada</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<span>  
				Folio: <strong>{{codigo_orden}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  
				Proveedor: <strong> {{nombre_proveedor}} </strong>			
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  		
				Almacén: <strong>{{nombre_almacen}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  		
				Fecha: <strong>{{fecha_lectura}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!-- begin: Tool de parámetros de configuración-->
			<div class="dropdown dropdown-inline" data-toggle="tooltip" title="" data-placement="left" data-original-title="Opciones avanzadas">
				<a href="#" class="btn btn-sm btn-light-primary px-auto py-auto" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<span class="svg-icon svg-icon-primary svg-icon-md">
						<!--begin::Svg Icon | path:assets/media/svg/icons/Files/File-plus.svg-->
						<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<rect x="0" y="0" width="24" height="24"></rect>
								<path d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z" fill="#000000"></path>
							</g>
						</svg>
						<!--end::Svg Icon-->
					</span>
				</a>
				<div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right py-1" x-placement="bottom-end" style="position: absolute; transform: translate3d(-218px, 32px, 0px); top: 0px; left: 0px; will-change: transform;">
					<!--begin::Navigation-->
					<ul class="navi navi-hover py-5">
						<li class="navi-item">
							<a href="#" class="navi-link" @click="abrir_configuracion_costos_precios">
								<span class="navi-icon">
									<i class="flaticon-coins"></i>
								</span>
								<span class="navi-text">Costos y precios</span>
							</a>
						</li>
					</ul>
					<!--end::Navigation-->
				</div>
			</div>
			<!-- end:   Tool de parámetros de configuración-->
			<a @click="guardar_detalle()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Guardar la entrada"> Guardar </a>
			
		</div>
		<!--end::Toolbar-->
	</div>
		
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
            <div class="row">
                <!--begin::Card-->
                <div class="card card-custom pb-4 " style="height: 80vh; width:100%; overflow-y: auto;">
                    <div class="card-header flex-wrap border-0 my-4 mx-4" style="padding: 0.5em; ">
						<div class="pb-5">
							<table id="tabla-productos-entrada" class="table table-separate table-head-custom table-checkable">
								<thead>
									<tr>
										<th style="width: 20%!important;"> PRODUCTO </th>
										<th style="width: 10%;"> 
											SOLICITADOS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: SOLICITADOS" data-content="Cantidad solicitada en el pedido">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 10%;">
											RECIBIDOS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: RECIBIDOS" data-content="Cantidad que está llegando. <br> El tope máximo de recepción es la cantidad solicitada.">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 10%;" v-if="permiso_ordenes_entrada == 'false'">
											COSTO
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: COSTO" data-content="
													- Costo (monto a pagar por unidad) del producto <br>
													- Por default el campo carga el costo de la última compra (si es cero, nunca ha entrado a almacén este producto) <br>
													- El contorno <strong> ROJO </strong> indica que hay un error en la captura del dato (siempre debe capturar una cantidad mayor a cero)<br>
													- El contorno <strong> MORADO </strong> indica que el costo capturado es mayor al precio de venta (Puede mantenerlo así, si al finalizar piensa configurar su cálculo automático)<br><br>
													<span class='text-muted'> Si desea calcular el costo automáticamente revise las opciones de costos y precios en la configuración </span>
												">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 10%;" v-if="permiso_ordenes_entrada == 'false'">
											PRECIO
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: PRECIO" data-content="
													- Precio al que se tiene planeado vender el producto al público <br>
													- Por default el campo carga el precio de venta (si es cero, nunca ha entrado a almacén este producto) <br>
													- El contorno <strong> ROJO </strong> indica que hay un error en la captura del dato (siempre debe capturar una cantidad mayor a cero) <br>
													- El contorno <strong> MORADO </strong> indica que el precio capturado es menor al costo de compra (Puede mantenerlo así, si al finalizar piensa configurar su cálculo automático)<br><br>
													<span class='text-muted'> Si desea calcular el precio automáticamente revise las opciones de costos y precios en la configuración </span>
												">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 16%;" v-if="permiso_ordenes_entrada == 'false'">
											RESUMEN
										</th>
										<th style="width: 14%;">
											INCIDENCIAS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: INCIDENCIAS" data-content="Las incidencias son situaciones que surgen cuando el producto no llegó, llego incompleto, hay piezas dañadas, etc. <br><br>
													Si el procesamiento está correcto, no debe elegir ninguna incidencia y si desea agregar comentarios aun si la entrada está bien, elija la incidencia <strong> PROCESADO CORRECTAMENTE </strong>
												">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 10%;">
											COMENTARIOS
										</th>
									</tr>
								</thead>
								<tbody>
									<template v-for="(producto, index) in lista_productos">
										<tr role="row" class="odd odd-vertical-top">
											<td> 
												{{producto.NOMBRE_PRODUCTO}} <br>
												<span class="text-muted">{{producto.SKU}}</span>
											</td>

											<td> 
												{{producto.CANTIDAD_SOLICITADA}}
											</td>

											<td>
												<input @click="general_click_inputs" @input="set_cantidad_entrada(index, producto.CANTIDAD_RECIBIDA, producto.CANTIDAD_SOLICITADA)" type="number" v-model="producto.CANTIDAD_RECIBIDA"  min="0" :max="producto.CANTIDAD_SOLICITADA" class="form-control">
											</td>

											<td v-if="permiso_ordenes_entrada == 'false'">
												<input @input="set_costo_llegada(index, producto.COSTO_LLEGADO)" v-bind:style="producto.COSTO_LLEGADO <=0 || producto.COSTO_LLEGADO==''? 'border-color:red;': parseFloat(producto.COSTO_LLEGADO) > parseFloat(producto.PRECIO_VENTA_PUBLICO)? 'border-color: purple;' : 'border-color: green;'" type="number" v-model="producto.COSTO_LLEGADO"  min="0" class="form-control"> <br>
											</td>

											<td v-if="permiso_ordenes_entrada == 'false'">
												<input @input="set_precio_venta(index, producto.PRECIO_VENTA_PUBLICO)" v-bind:style="producto.PRECIO_VENTA_PUBLICO <=0 || producto.PRECIO_VENTA_PUBLICO ==''? 'border-color:red;': parseFloat(producto.PRECIO_VENTA_PUBLICO) < parseFloat(producto.COSTO_LLEGADO)? 'border-color: purple;' : 'border-color: green;'" type="number" v-model="producto.PRECIO_VENTA_PUBLICO"  min="0" class="form-control">
											</td>

											<td v-if="permiso_ordenes_entrada == 'false'">
												<span> $ {{producto.COSTO_LLEGADO}} por pieza</span> <br>
												<span class="text-muted"> $ {{producto.COSTO_TOTAL}} total</span> <br>
											</td>

											<td>
												<select v-model="producto.ID_INCIDENCIA" class="form-control">
													<option :value="null"> Sin incidencias </option>
													<option v-for="incidencia in catalogo_incidencias" :value="incidencia.ID"> {{incidencia.ID}} - {{incidencia.NOMBRE}}</option>
												</select>
											</td>

											<td>
												<textarea type="text" v-model="producto.COMENTARIOS" v-if="producto.ID_INCIDENCIA" class="form-control" rows="2" cols="20"></textarea>
												<span v-else> Sin incidencias </span>
											</td>

										</tr>
									</template>
								</tbody>
							</table>
						</div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
		</div>
		<!--end::Container-->
	</div>
    <!--end::Entry-->
</div>


<!-- Modal-->
<div class="modal fade" id="vue-modal-configurar-costos-precios" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Configuración de precios y costos </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
					<label class="mb-4">
						Elige una forma de cálculo automático de alguna columna de la entrada.
					</label>
					<div class="radio-list">
						<label class="radio">
							<input type="radio" name="group_costos" value="1" v-model="opcion_costos"/>
							<span></span>
							Precio de venta en función de costo
						</label>
						<label class="radio">
							<input type="radio" name="group_costos" value="2" v-model="opcion_costos"/>
							<span></span>
							Costo en función de precio de venta
						</label>
					</div>
					<label class="text-muted mt-4">
						LLena todos los campos de <strong> {{opcion_costos==1?  'costo de llegada' : 'precio de venta'}} </strong> 
					</label>
				</div>

				<div class="form-group">
					<label>{{opcion_costos==1? 'Margen' : 'Descuento'}}</label>
					<div class="input-group">
						<div class="input-group-prepend">
							<button class="btn btn-secondary" type="button">%</button>
						</div>
						<input type="text" class="form-control" placeholder="Ej. 75" v-model="porcentaje_costos"/><br>
					</div>
					<label class="text-muted mt-4">
						{{opcion_costos==1? 'Margen de ganancia del precio de venta' : 'Porcentaje del precio de venta (descuento sobre PVP)'}}
					</label>
				</div>
            </div>
            <div class="modal-footer">
            	<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                <button class="btn btn-primary" @click="ajustar_costos"> Ajustar {{opcion_costos == 1? 'precios' : 'costos'}} </button>
            </div>
        </div>
    </div>
</div>


<!-- Recibe por método POST la orden de entrada (medida de seguridad) -->
<script>
  var global_id_orden_entrada = '<?= $_POST['id_orden_entrada'] ?? '' ?>';
</script>