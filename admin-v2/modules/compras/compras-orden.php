<?php
	$reponse=file_get_contents(GLOBAL_APISERVER.'/private/inventario/ubicaciones_user/', false, $context);
	$ubicaciones=json_decode($reponse)->data;
?>

<style>
	div.dataTables_wrapper div.dataTables_filter input {
    	width: 100% !important;
	}
</style>

<?= $_REQUEST['id_orden'] ? '<script>var id_orden = '.$_REQUEST['id_orden'].'</script>' : '<script>var id_orden = null </script>'?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<!--begin::Subheader-->
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 v-if="vistaNuevaOrden" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Nueva orden
                </h5>
                <h5 v-if="!vistaNuevaOrden" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Actualizar orden
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                	<span v-if="!vistaNuevaOrden" class="text-dark-50 font-weight-bold" id="kt_subheader_total">
                		{{orden.NOMBRE}}
                		<span v-if="orden.STATUS" class="label label-primary label-md label-inline font-weight-bolder ml-2">{{orden.STATUS}}</span>
                	</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
        	<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<div class="dropdown">
					<button class="btn btn-light-primary dropdown-toggle" type="button" <?php if($_SESSION["ubicacion"]->ID){echo "ubicacion=".$_SESSION["ubicacion"]->ID;} ?> id="dropdownSucursal" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<?php if($_SESSION["ubicacion"]->NOMBRE){ echo $_SESSION["ubicacion"]->NOMBRE; } else { echo 'Selecciona sucursal'; } ?>
					</button>
					<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
						<?php
						foreach ($ubicaciones as $key => $value) {
							$params=http_build_query(array_merge($_GET,array('new_sucursal'=>$value->ID)));
							echo '<a class="dropdown-item" href="./?'.$params.'">'.$value->NOMBRE.'</a>';
						}
						?>
					</div>
				</div>
				&nbsp;	
				<a v-if="orden.STATUS && orden.STATUS !== 'cancelada'" v-on:click="actualizar_orden_status(validar_status)" class="btn btn-primary btn-sm"> Cambiar estatus a "{{validar_status}}" </a>
			</div>
			<!--end::Toolbar-->
        </div>
	</div>
	<!--end::Subheader-->
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Profile 4-->
			<div class="row">
				<!--begin::Aside-->
				<div class="col-md-5 col-xl-4" id="">
					<!--begin::Card-->
					<div class="card card-custom" id="card_orden">
						<div class="card-header">
							<h4 class="card-title">Generales</h4>
						</div>
						<div class="card-body">
							<!--begin::Group-->
							<div class="form-group row">
								<div class="col-12">
									<label>Nombre*</label>
									<input v-model.trim="orden.NOMBRE" type="text" class="form-control"/>
								</div>
							</div>
							<!--end::Group-->
							<!--begin::Group-->
							<div class="form-group row">
								<div class="col-12">
									<label>Proveedor</label>
									<select v-model="orden.PROVEEDOR" id="select-proveedores" type="text" class="form-control custom-select">
										<option v-bind:value = "null"> Ninguno </option>
										<option v-for="proveedor in proveedores" v-bind:value="proveedor.NOMBRE">
											{{proveedor.NOMBRE}}
										</option>
									</select>
								</div>
							</div>
							<!--end::Group-->
							<!--begin::Group-->
							<div class="form-group row">
								<div class="col-12">
									<label>Factura</label>
									<div v-show="!orden.FACTURA">
										<div class="dropzone dropzone-default dropzone-primary dz-clickable" id="factura">
											<div class="dropzone-msg dz-message needsclick my-0">
												<h3 class="dropzone-msg-title">Arrastra tu archivo aquí o de click para cargarlo.</h3>
												<span class="dropzone-msg-desc">Solo archivos pdf</span>
											</div>
										</div>
									</div>
									<div v-show="orden.FACTURA">
										<div class="d-flex flex-column align-items-center">
											<!--begin: botton change file-->
											<div class="dropdown dropdown-inline align-self-end">
												<a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													<i class="ki ki-bold-more-hor"></i>
												</a>
												<div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
													<!--begin::Navigation-->
													<ul class="navi navi-hover py-5">
														<li class="navi-item">
															<a href="" class="navi-link">
																<span class="navi-icon">
																	<i class="flaticon2-delete"></i>
																</span>
																<span class="navi-text" @click="orden.FACTURA = null">Reemplazar</span>
															</a>
														</li>
													</ul>
													<!--end::Navigation-->
												</div>
											</div>
											<!--end: Tite-->
											<!--begin: Icon-->
											<img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
											<!--end: Icon-->
											<!--begin: Tite-->
											<a :href="'<?=GLOBAL_PUBLIC_REPO?>/' + orden.FACTURA"  target="_blank" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver factura.pdf</a>
											<!--end: Tite-->
										</div>
									</div>
								</div>
							</div>
							<!--end::Group-->
						</div>
						<div class="card-footer text-right">
							<a v-if="vistaNuevaOrden" @click="guardar_orden(2)" class="btn btn-success">
								Guardar cambios
							</a>
							<a v-else="vistaNuevaOrden" @click="editar_orden(1)" class="btn btn-success">
								Actualizar cambios
							</a>
						</div>
					</div>
					<!--end::Card-->
				</div>
				<!--end::Aside-->
				<!--begin::Content-->
				<div class="col-md-7 col-xl-8">
					<!--begin::Advance Table Widget 8-->
					<div class="card card-custom" id="card_orden_productos">
						<!--begin::Header-->
						<div class="card-header">
							<h3 class="card-title">
								Productos
								<i v-if="vistaNuevaOrden" class="flaticon-questions-circular-button ml-3" data-toggle='tooltip' data-placement="right" data-original-title="Para asignar productos a la orden de compra, primero debes registrar los datos de la orden">
								</i>
							</h3>
							<div class="card-toolbar">
								<a v-if="!vistaNuevaOrden" :href="'./?view=compras-carga-productos&menu=carga-productos&id_orden=' + orden.ID" class="btn btn-success font-weight-bolder font-size-sm mr-2">
									Cargar productos desde excel
								</a>
								<a class="btn btn-success font-weight-bolder font-size-sm" v-on:click="show_modal_orden_productos('insertar')" :class="[vistaNuevaOrden ? 'disabled' : '' ]">
									Agregar producto a orden de compra
								</a>
							</div>
						</div>
						<!--end::Header-->
						<!--begin::Body-->
						<div class="card-body">
							<!--begin: Datatable-->
							<table class="table table-separate table-hover table-head-custom table-checkable collapsed" id="datatable-orden-productos">
								<thead>
									<tr>
										<th>Producto</th>
										<th>Cantidad</th>
										<th>Recibido (Fecha)</th>
										<th>Almacén</th>
										<th></th>
										<th>Adquisición</th>
										<th>Tipo costo</th>
										<th>Valor de costo</th>
									</tr>
								</thead>
							</table>
							<!--end: Datatable-->
						</div>
						<!--end::Body-->
					</div>
					<!--end::Advance Table Widget 8-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile 4-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
	<!-- Modal-->
	<div class="modal fade" id="modal-orden-productos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-orden-producto-label">Datos del producto</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<div class="col-lg-4">
							<label>Sku*:</label>
							<div class="input-group">
								<input v-model.trim="producto.SKU" :disabled="producto.ID_PRODUCTO" type="text" class="form-control"/>
								<div class="input-group-append">
									<a data-toggle="tooltip" data-placement="top" data-original-title="Buscar sku en inventario"  v-on:click="obtener_producto_de_inventario_by_sku" :class="[producto.ID_PRODUCTO ? 'disabled': '']" class="btn btn-primary"><i class="flaticon2-search-1 icon-md"></i></a>
								</div>
							</div>
							<span v-if="producto.ID_PRODUCTO" class="text-muted">
								Este producto es tomado desde el inventario
								<a v-on:click="limpiar_datos_generales_producto();''" class="btn btn-link-primary">Quitar</a>
							</span>
						</div>
						<div class="col-lg-4">
							<label>Nombre:</label>
							<input v-model.trim="producto.NOMBRE" :disabled="producto.ID_PRODUCTO" type="text" class="form-control"/>
						</div>
						<div class="col-lg-4">
							<label>Categoría</label>
							<select v-model="producto.CATEGORIA" :disabled="producto.ID_PRODUCTO" class="form-control">
								<option :value="'' || null">Ninguna</option>
								<option v-for="categoria in categorias" :value="categoria.CATEGORIA">{{categoria.CATEGORIA}}</option>
							</select>
						</div>
					</div>
					<div class="form-group row">
						<div class="col-lg-3">
							<label>Cantidad:</label>
							<div class="input-group input-group-lg input-group-solid">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="la la-boxes"></i>
									</span>
								</div>
								<input v-model="producto.CANTIDAD" type="number" min="1" pattern="^[0-9]+" class="form-control" @keyup="producto.CANTIDAD = Math.abs(parseInt(this.event.target.value));">
							</div>
						</div>
						<div class="col-lg-3" style="align-self: center;">
							<label id="label_checkbox_agregar_inv" class="checkbox checkbox-success">
								Agregar a inventario &nbsp;
								<input id="checkbox_agregar_inv" class="agregar_inv" type="checkbox" name="checkboxes3_1">
								<span></span>
							</label>
						</div>
						<div class="col-lg-3" v-if="agregar_inv == 1">
							<label>Precio sugerido:</label>
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="la la-dollar-sign"></i>
									</span>
								</div>
								<input v-model="producto.PRECIO_SUGERIDO" @keyup="producto.PRECIO_SUGERIDO = this.event.target.value;" type="text" class="form-control txt-moneda">
							</div>
						</div>
						<div class="col-lg-3" v-if="agregar_inv == 1">
							<label>Ubicación para agregar</label>
							<select v-model="producto.ID_UBICACION" class="form-control">
								<option v-for="ubi in ubicaciones" :value="ubi.ID">{{ubi.NOMBRE}}</option>
							</select>
						</div>
					</div>
					<div id="caracteristicas_libro" class="form-group row" v-if="producto.CATEGORIA=='Librería'">
						<div class="col-lg-4">
							<label>Autor:</label>
							<input v-model.trim="producto.AUTOR" :disabled="producto.ID_PRODUCTO" type="text" class="form-control"/>
						</div>
						<div class="col-lg-4">
							<label>Proveedor:</label>
							<input v-model.trim="producto.PROVEEDOR" :disabled="producto.ID_PRODUCTO" type="text" class="form-control"/>
						</div>
						<div class="col-lg-4">
							<label>Editorial:</label>
							<input v-model.trim="producto.EDITORIAL" :disabled="producto.ID_PRODUCTO" type="text" class="form-control"/>
						</div>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div class="form-group row">
						<div class="col-lg-4">
							<label>Adquisición</label>
							<select v-model="producto.ADQUISICION" class="form-control">
								<option :value="'' || null" disabled>Elije un tipo de adquisición</option>
								<option value="compra">Compra</option>
								<option value="consigna">Consigna</option>
							</select>
						</div>
						<div class="col-lg-4">
							<label>Tipo de Costo</label>
							<select v-model="producto.TIPO_COSTO" class="form-control" @change="producto.VAL_COSTO = null">
								<option :value="'' || null" disabled>Elije un tipo de costo</option>
								<option value="valor" >Valor</option>
								<option value="porcentaje" >Porcentaje</option>
							</select>
						</div>
						<div class="col-lg-4" v-show="producto.TIPO_COSTO === 'valor'">
							<label>Valor de Costo</label>
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="la la-dollar-sign"></i>
									</span>
								</div>
								<input v-model="producto.VAL_COSTO" @keyup="producto.VAL_COSTO = this.event.target.value;" type="text" class="form-control txt-moneda">
							</div>
						</div>
						<div class="col-lg-4" v-show="producto.TIPO_COSTO === 'porcentaje'">
							<label>Valor de Costo</label>
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="la la-percent"></i>
									</span>
								</div>
								<input v-model="producto.VAL_COSTO" @keyup="producto.VAL_COSTO = this.event.target.value;" type="text" class="form-control txt-porcentaje">
							</div>
						</div>
					</div>
					<!--end::Group-->
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary font-weight-bold" v-on:click="guardar_orden_producto">Guardar cambios</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal-->
	<div class="modal fade" id="modal-orden-producto-recibido" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-orden-producto-recibido-label">¿A que almacén seran asignadas?</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Almacenes</label>
						<div class="col-9">
							<select v-model="ubicacion" class="form-control">
								<option :value="'' || null" disabled> Elije el almacén </option>
								<option v-for="ubicacion in ubicaciones" :value="ubicacion.ID">{{ubicacion.NOMBRE}}</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary font-weight-bold" v-on:click="actualizar_orden_producto_recibido">Guardar</button>
				</div>
			</div>
		</div>
	</div>
</div>
<!--end::Content -->