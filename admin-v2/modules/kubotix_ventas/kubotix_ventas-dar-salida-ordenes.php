<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Editar productos</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<span>  
				Folio: <strong>{{codigo_orden}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  
				Cliente: <strong> {{nombre_cliente}} </strong>			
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
							<a href="#" class="navi-link" @click="abrir_configuracion_descuentos">
								<span class="navi-icon">
									<i class="flaticon2-percentage"></i>
								</span>
								<span class="navi-text">Descuentos</span>
							</a>
						</li>
					</ul>
					<!--end::Navigation-->
				</div>
			</div>
			<!-- end:   Tool de parámetros de configuración-->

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
										<th style="width: 20%!important;"> PRODUCTO </th>
										<th style="width: 12%;">
											SOLICITADOS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: SOLICITADOS" data-content="Cantidad que el cliente solicitó en el pedido">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 18%; text-align: center;">
											PRECIO DE VENTA
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: PRECIO" data-content="Precio de venta del producto">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 17%;">
											DESCUENTOS
											<span style="font-size: 1em; cursor: pointer"
												data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
												title="Columna: DESCUENTOS" data-content="
													- Por default el descuento se trata de forma porcentual sobre el precio de venta. <br>
													- Para cambiar entre la forma de descuento porcentual y fija (una cantidad efectiva en concreto), da clic en el botón de configuraciones y elige la opción de <strong> Descuentos </strong>
												">
												<sup>?</sup>
											</span>
										</th>
										<th style="width: 18%;">
											RESUMEN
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
											<input type="number" @input="set_cantidad_salida(index, producto.CANTIDAD_SOLICITADA, producto.EXISTENCIAS)" v-model="producto.CANTIDAD_SOLICITADA"  min="0" :max="producto.EXISTENCIAS" class="form-control">
											<span>En almacen: {{producto.EXISTENCIAS}} </span>
											</td>

											<td>
												{{producto.PRECIO_VENTA}}<br>
												<span>$ c/u</span>
											</td>

											<td v-if="!forma_descuento">
												<div class="input-group">
													<div class="input-group-prepend">
														<button class="btn btn-secondary" type="button">%</button>
													</div>
													<input @input="set_descuento_porcentual(index, producto.DESCUENTO_PORCENTUAL)"  type="number" v-model="producto.DESCUENTO_PORCENTUAL"  min="0" max="100"  class="form-control">
												</div>
												
												<span>  $ (-) {{producto.DESCUENTO_EFECTIVO}}</span>
											</td>
											<td v-else>
												<div class="input-group">
													<div class="input-group-prepend">
														<button class="btn btn-secondary" type="button">$</button>
													</div>
													<input @input="set_descuento_efectivo(index, producto.DESCUENTO_EFECTIVO)" type="number" v-model="producto.DESCUENTO_EFECTIVO"  min="0"  class="form-control">
												</div>
												<span> - {{producto.DESCUENTO_PORCENTUAL}} %</span>
											</td>

											<td> 
												POR COBRAR: $ {{parseFloat(producto.COSTO_INDIVIDUAL).toFixed(2)}} c/u <br>
												TOTAL: $ {{ parseFloat(producto.COSTO_INDIVIDUAL * producto.CANTIDAD_SOLICITADA).toFixed(2)}}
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
  var global_id_orden_salida = '<?= $_POST['id_orden_salida'] ?? '' ?>';
</script>