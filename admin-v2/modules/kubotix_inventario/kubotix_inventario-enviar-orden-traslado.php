<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" v-if="permiso">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5"> Enviar </h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<span>  
				Folio: <strong>{{codigo_interno}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  
				Origen: <strong> {{almacen_origen}} </strong>			
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  		
				Destino: <strong>{{almacen_destino}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  		
				Programado: <strong>{{fecha_programada_envio}} </strong> 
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
                    <div class="card-header flex-wrap border-0 my-4 mx-4" style="padding: 0.5em; " v-show="permiso">
						<div class="pb-5 w-100" >
							<table id="tabla-productos-entrada" class="table table-separate table-head-custom table-checkable">
								<thead>
									<tr>
										<th style="width: 25%!important;"> PRODUCTO </th>
										<th style="width: 18%;">
											PLANIFICADOS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true" data-trigger="hover"
												title="Columna: PLANIFICADOS" data-content="Cantidad de unidades por cada producto que a solicitud o planificación de alguien autorizado, se transfiere a otro almacén">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 18%;">
											ENVIADOS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true" data-trigger="hover"
												title="Columna: ENVIADOS" data-content="-Cantidad que está enviándose. <br> -El tope máximo de envío es la cantidad que se planificó/solicitó.">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 18%;">
											INCIDENCIAS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true" data-trigger="hover"
												title="Columna: INCIDENCIAS" data-content="Las incidencias son situaciones que surgen cuando el producto no se envía, se mandará incompleto, etc. <br><br>
													Si el procesamiento está correcto, no debe elegir ninguna incidencia y si desea agregar comentarios aun si la salida se enviará bien, elija la incidencia <strong> PROCESADO CORRECTAMENTE </strong>
												">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 21%;">
											COMENTARIOS
										</th>
									</tr>
								</thead>
								<tbody>
									<template v-for="(producto, index) in lista_productos">
										<tr role="row" class="odd">
											<td> 
												{{producto.NOMBRE_PRODUCTO}} <br>
												<span class="text-muted">{{producto.SKU}}({{producto.ID_PRODUCTO}})</span>
											</td>

											<td> 
												{{producto.CANTIDAD_PLANIFICADA}}
											</td>

											<td>
												<input @click="general_click_inputs" @input="set_cantidad_salida(index, producto.CANTIDAD_ENVIADA, producto.CANTIDAD_PLANIFICADA)" type="number" v-model="producto.CANTIDAD_ENVIADA"  min="0" :max="producto.CANTIDAD_PLANIFICADA" class="form-control">
											</td>

											<td>
												<select v-model="producto.ID_INCIDENCIA_ENVIO" class="form-control">
													<option :value="null" :disabled="parseInt(producto.CANTIDAD_ENVIADA) !==  parseInt(producto.CANTIDAD_PLANIFICADA)"> Sin incidencias </option>
													<option v-for="incidencia in catalogo_incidencias" :value="incidencia.ID"> {{incidencia.NOMBRE}}</option>
												</select>
											</td>

											<td>
												<textarea type="text" v-model="producto.COMENTARIOS_INCIDENCIA_ENVIO" v-if="producto.ID_INCIDENCIA_ENVIO" class="form-control" rows="3" cols="30"></textarea>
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

<!-- Recibe por método POST la orden de entrada (medida de seguridad) -->
<script>
  var global_id_orden = '<?= $_POST['id_orden_traslado'] ?? '' ?>';
</script>