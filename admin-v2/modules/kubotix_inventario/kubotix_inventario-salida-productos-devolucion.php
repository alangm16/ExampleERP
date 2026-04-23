<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Dar salida </h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<span>  
				Folio: <strong>{{codigo_orden}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  
				Proveedor: <strong> {{nombre_proveedor}} </strong>			
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mbs-2 mr-5 ml-5 bg-gray-200"></div>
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
			<a @click="guardar_detalle()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Guardar la salida"> Guardar </a>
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
										<th style="width: auto; !important;"> PRODUCTO </th>
										<th style="width: auto; !important;"> EXISTENCIAS
											<span style="font-size: 1em; cursor: pointer" data-container="body" data-toggle="popover" data-placement="right" data-html="true" title="Columna: EXISTENCIAS" data-content="Cantidad disponible actualmente en el inventario para este producto.">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: auto;">
											POR DEVOLVER
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: POR DEVOLVER" data-content="Cantidad que el cliente devolvio y que se espera recibir">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: auto;">
											POR ENVIAR
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: RECIBIDOR" data-content="-Cantidad que se esta recibiendo. <br> -El tope máximo de envío es la cantidad por devolver.">
												<sup>?</sup>
											</span>
										</th>
										<!-- <th style="width: 19%;">
											RESUMEN
										</th> -->
										<th style="width: auto;">
											MOTIVO
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: MOTIVO" data-content="Estos comentarios fueron realizados al dar de alta la devolución<br><br>													
												">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: auto;">
											INCIDENCIAS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: INCIDENCIAS" data-content="Las incidencias son situaciones que surgen cuando el producto no se envía, o se mandará incompleto, etc. <br><br>
													Si el procesamiento está correcto, no debe elegir ninguna incidencia y si desea agregar comentarios aun si la salida se enviará bien, elija la incidencia <strong> PROCESADO CORRECTAMENTE </strong>
												">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: auto;">
											COMENTARIOS
										</th>
									</tr>
								</thead>
								<tbody>
									<template v-for="(producto, index) in lista_productos">
										<tr role="row" class="odd">
											<td> 
												{{producto.NOMBRE_PRODUCTO}} <br>
												<span class="text-muted">{{producto.SKU}}</span>
											</td>

											 <td>
												{{producto.EXISTENCIAS}} <br>
											</td>

											<td> 
												{{producto.CANTIDAD_POR_DEVOLVER}} <br>												
											</td>


											<td>
												<input @click="general_click_inputs" @input="set_cantidad_entrada(index, producto.CANTIDAD_DEVUELTA, producto.CANTIDAD_POR_DEVOLVER)" type="number" v-model="producto.CANTIDAD_DEVUELTA"  min="0" :max="producto.CANTIDAD_POR_DEVOLVER" class="form-control">
											</td>

											<td>
												{{producto.MOTIVO_DEVOLUCION}}<br> 
												<span class="text-muted">{{producto.COMENTARIOS}}</span> <br>												
											</td>

											<!-- <td> 
												POR COBRAR: $ {{parseFloat(producto.COSTO_INDIVIDUAL).toFixed(2)}} c/u <br>
												TOTAL: $ {{ parseFloat(producto.COSTO_INDIVIDUAL * producto.CANTIDAD_ENVIADA).toFixed(2)}}
											</td> -->

											<td>
												<select v-model="producto.ID_INCIDENCIA" class="form-control">
													<option :value="null"> Sin incidencias </option>
													<option v-for="incidencia in catalogo_incidencias" :value="incidencia.ID"> {{incidencia.ID}} - {{incidencia.NOMBRE}}</option>
												</select>
											</td>

											<td>
												<textarea type="text" v-model="producto.COMENTARIOS_ENTRADA" v-if="producto.ID_INCIDENCIA" class="form-control" rows="2" cols="20"></textarea>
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
<div class="modal fade" id="vue-modal-configurar-descuentos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Configuración de descuentos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
					<label class="mb-4">
						Clic en el switch para cambiar la forma en que se procesan los descuentos en los campos de la columna <strong> DESCUENTOS </strong> o el descuento general
					</label>
					<div class="row">
						<div class="col-12 mb-2 text-center">
							<span class="label label-xl label-inline label-light-primary"><strong>Descuento</strong></span>
						</div>
						<div class="col-4 my-auto text-right">
							<span v-bind:class="!forma_descuento? 'text-success':''"> <strong>Tanto %</strong></span>
						</div>
						<div class="col-4 my-auto mx-auto">
							<span class="switch switch-primary switch-doble-primary mx-auto">
								<label class="mx-auto">
									<input type="checkbox" v-model="forma_descuento" checked="checked"/>
									<span></span>
								</label>
							</span>
						</div>
						<div class="col-4 my-auto">
							<span v-bind:class="forma_descuento? 'text-success':''"><strong>Valor $</strong></span>
						</div>
					</div>
				</div>

				<div class="form-group mt-5">
					<label class="mb-4">
						Captura {{forma_descuento? 'una cantidad efectiva' : 'un porcentaje' }} si deseas aplicarlo como descuento general, ten en cuenta que el valor debe ser {{forma_descuento? 'como máximo el precio menor de todos los productos' : 'menor al 100%' }}.
					</label>
					<div class="row">
						<div class="col-5 text-right my-auto">
							<span class="pl-1"><strong>Descuento general:</strong></span>
						</div>
						<div class="col-7 my-auto">
							<div class="input-group">
								<div class="input-group-prepend">
									<button class="btn btn-secondary" type="button">{{!forma_descuento? '%' : '$'}}</button>
								</div>
								<input @input="validar_descuento_general" type="number" class="form-control" min="0" placeholder="15" v-model="descuento_general">
							</div>
							
						</div>
						<div class="col-12 my-2 mx-auto text-center">
							<a class="btn btn-primary w-25" @click="aplicar_descuento_general"> Aplicar </a>
						</div>

					</div>
				</div>
            </div>
            <div class="modal-footer">
            	<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Terminé</button>
            </div>
        </div>
    </div>
</div>


<!-- Recibe por método POST la orden de entrada (medida de seguridad) -->
<script>
  var global_id_orden_entrada = '<?= $_POST['id_orden_entrada'] ?? '' ?>';
  var global_folio_devolucion = '<?= $_POST['folio_devolucion'] ?? '' ?>';
</script>