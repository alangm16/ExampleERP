<?= $_REQUEST['id_producto'] ? '<script>var id_producto = ' . $_REQUEST['id_producto'] . '</script>' : '<script>var id_producto = null </script>' ?>
<?= '<script>var id_instancia =' . $_SESSION["usuario"]->ID_INSTANCIA . '</script>' ?>

<?= $_REQUEST['id_suc'] ? '<script>var id_ubicacion = ' . $_REQUEST['id_suc'] . '</script>' : '<script>var id_ubicacion = null </script>' ?>

<style>
	.nav .nav-link .nav-text {
		color: #3F4254;
	}

	.nav.nav-pills.nav-light-primary .show>.nav-link,
	.nav.nav-pills.nav-light-primary .nav-link:hover:not(.active) {
		background-color: #F3F6F9;
	}

	.nav.nav-pills.nav-light-primary .nav-link.active {
		background-color: #F3F6F9;
	}

	.nav-icon .svg-icon svg {
		height: 22px;
		width: 22px;
	}

	div.dataTables_wrapper div.dataTables_filter input {
		width: 100% !important;

	}

	@media screen and (max-width: 1024px) {
		div.dataTables_wrapper div.dataTables_filter input {
			width: 80% !important;

		}


	}

	@media screen and (max-width: 1200px) {
		.stickyjs {
			position: sticky !important;
			width: 100% !important;
		}
	}
</style>
<script>
	id_instancia = <?php echo $_SESSION['usuario']->ID_INSTANCIA ?>;
</script>
<!--begin::Content-->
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
				<h5 v-if="vistaNuevoProducto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nuevo producto
				</h5>
				<h5 v-if="!vistaNuevoProducto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar producto
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoProducto" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{aux_producto.NOMBRE}}</span>
				</div>
				<!--end::Search Form-->

			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button type="button" class="btn btn-primary font-weight-bold" v-if="vistaNuevoProducto" @click="guardar_producto()">
					<i class="fas fa-save"></i>
					Guardar
				</button>
				<button type="button" class="btn btn-primary font-weight-bold" v-else @click="editar_producto()">
					<i class="fas fa-save"></i>
					Guardar
				</button>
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
			<div class="row" data-sticky-container>
				<!--begin::Aside-->
				<div class="col-md-5 col-xl-4" id="">
					<!--begin::Card-->
					<div class="card card-customsticky" data-sticky="true" data-margin-top="134" data-sticky-class="stickyjs">
						<div class="card-body">
							<!--begin::User-->
							<div class="d-flex align-items-center pb-9">
								<div class="symbol symbol-60 symbol-xxl-100 mr-5 align-self-start align-self-xxl-center">
									<div class="symbol-label" v-bind:style="[aux_producto.IMAGEN ? {'background-image': 'url(<?= GLOBAL_PUBLIC_REPO ?>/' + aux_producto.IMAGEN + ')' } : {'background-image': 'url(assets/media/clever/no-image.png)' }]"></div>
								</div>
								<div>
									<a href="#" class="font-weight-bolder font-size-h5 text-dark-75 text-hover-primary">
										{{aux_producto.NOMBRE}}
									</a>
									<div class="text-muted">
										{{aux_producto.CATEGORIA}} ({{aux_producto.SKU}})
									</div>
								</div>
							</div>
							<!--end::User-->
							<ul class="nav flex-column nav-light-primary nav-bold nav-pills">
								<li class="nav-item mb-2">
									<a class="nav-link py-4 active" data-toggle="tab" href="#datos_del_producto">
										<span class="nav-icon mr-2">
											<i class="flaticon-clipboard icon-lg"></i>
										</span>
										<span class="nav-text font-size-lg">Datos de producto</span>
									</a>
								</li>
								<li v-if="!vistaNuevoProducto" class="nav-item mb-2">
									<a class="nav-link py-4" data-toggle="tab" href="#caracteristicas_especiales">
										<span class="nav-icon mr-2">
											<i class="fas fa-list icon-md"></i>
										</span>
										<span class="nav-text font-size-lg">Características especiales</span>
									</a>
								</li>
								<li v-if="!vistaNuevoProducto" class="nav-item mb-2">
									<a class="nav-link py-4" data-toggle="tab" href="#existencias">
										<span class="nav-icon mr-2">
											<span class="svg-icon">
												<i class="fas fa-boxes icon-md"></i>
											</span>
										</span>
										<span class="nav-text font-size-lg">Existencias</span>
									</a>
								</li>
								<li v-if="!vistaNuevoProducto" class="nav-item mb-2">
									<a class="nav-link py-4" data-toggle="tab" href="#ventas_historicas">
										<span class="nav-icon mr-2">
											<span class="svg-icon">
												<i class="fas fa-hand-holding-usd"></i>
											</span>
										</span>
										<span class="nav-text font-size-lg">Ventas</span>
									</a>
								</li>
								<li v-if="id_instancia == 45" class="nav-item mb-2">
									<a class="nav-link py-4" data-toggle="tab" href="#precios-canal-venta">
										<span class="nav-icon mr-2">
											<span class="svg-icon">
												<i class="fas fa-dollar-sign"></i>
											</span>
										</span>
										<span class="nav-text font-size-lg">Precios por canal de ventas</span>
									</a>
								</li>
								<li class="nav-item mb-2">
									<a class="mouse nav-link py-4" data-toggle="tab" @click="ir_a_bitacora()">
										<span class="nav-icon mr-2">
											<span class="svg-icon">
												<i class="fas fa-calendar-day"></i>
											</span>
										</span>
										<span class="nav-text font-size-lg">Historial de movimientos</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
					<!--end::Card-->
				</div>
				<!--end::Aside-->
				<!--begin::Content-->
				<div class="col-md-7 col-xl-8">
					<div class="tab-content">
						<div class="tab-pane fade show active" id="datos_del_producto" role="tabpanel" aria-labelledby="datos_del_producto">
							<!--begin::Card Datos de producto-->
							<div class="card card-custom" id="card_producto">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Datos de producto</span>
									</h3>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Imagen</label>
												</div>
												<div class="col-12 d-flex justify-content-md-center">
													<div class="image-input image-input-outline" v-bind:class="[ vistaNuevoProducto || !producto.IMAGEN ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
														<div class="image-input-wrapper" id="image-wrapper"></div>
														<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
															<i class="fa fa-pen icon-sm text-muted"></i>
															<input type="file" name="imagen" accept=".png, .jpg, .jpeg">
															<input type="hidden" name="imagen_remove">
														</label>
														<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
														<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
															<i class="ki ki-bold-close icon-xs text-muted"></i>
														</span>
													</div>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Código de barras</label>
													<div id="qr-buzz-user"></div>
													<img id="codigo" class="d-block mx-lg-auto" style="max-width: 100%" />
													<span class="text-muted">El código es generado a partir del Sku</span>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>SKU</label>
													<input v-model.trim="producto.SKU" v-on:blur="generar_barras" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Nombre</label>
													<input v-model.trim="producto.NOMBRE" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Descripción</label>
													<input v-model.trim="producto.DESCRIPCION" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Categoria</label>
													<select v-model="producto.CATEGORIA" v-on:change="obtener_caracteristicas" class="form-control">
														<option v-for="categoria in categorias" :value="categoria.CATEGORIA">
															{{categoria.CATEGORIA}}
														</option>
													</select>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Agrupador en punto de venta</label>
													<select class="form-control" v-model="producto.ACCESO_DIRECTO_INV">
														<option :value="'' || null">Ninguno</option>
														<option v-for="ad in accesos_directos" :value="ad.ID">
															{{ad.NOMBRE}}
														</option>
													</select>
												</div>
											</div>
											<!--end::Group-->
										</div>
									</div>
								</div>
								<!--end::Body-->
							</div>
							<!--end::Card Datos de producto-->
						</div>
						<div class="tab-pane fade" id="caracteristicas_especiales" role="tabpanel" aria-labelledby="caracteristicas_especiales">
							<!--begin::Card Caracteristicas-->
							<div class="card card-custom" id="card_caracteristicas_especiales">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title align-items-start flex-column">
										<span class="card-label font-weight-bolder text-dark">Características especiales</span>
										<span v-if="vistaNuevoProducto" class="text-muted mt-3 font-weight-bold font-size-sm">Para crear existencias primero debes <br> registrar los datos del producto</span>
										<span v-if="!vistaNuevoProducto" class="text-muted mt-3 font-weight-bold font-size-sm">
											{{total_caracteristicas}} registro(s) encontrado(s)
										</span>
									</h3>
									<div class="card-toolbar">
										<a class="btn btn-primary mr-2" data-toggle="modal" data-target="#modal-agregar-caracteristica">
											<i class="ki ki-plus icon-sm"></i>
											Agregar característica
										</a>
									</div>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
											<!--begin::Group-->
											<div class="form-group row align-items-center" v-for="(caracteristica, key) in caracteristicas">
												<div class="col-12">
													<label>{{key}}</label>
												</div>
												<div class="col-12">
													<div class="input-group">
														<input type="text" class="form-control" v-on:keyup="caracteristicas[key] = this.event.target.value;" v-bind:value="caracteristica" />
														<div class="input-group-append">
															<a class="btn btn-icon btn-outline-danger" v-on:click="eliminar_caracteristica(key)">
																<i class="fas fa-trash-alt"></i>
															</a>
														</div>
													</div>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row align-items-center">
												<div class="col-12">
													<label>CATEGORIA</label>
												</div>
												<div class="col-12">
													<div class="input-group">
														<select v-model="producto.CATEGORIA" v-on:change="obtener_caracteristicas" name="categoria" id="categoria" class="form-control">
															<option v-for="categoria in categorias" :value="categoria.CATEGORIA">
																{{categoria.CATEGORIA}}
															</option>
														</select>
														<div class="input-group-append">
															<!-- <a class="btn btn-icon btn-outline-danger" v-on:click="">
																<i class="fas fa-trash-alt"></i>
															</a> -->
														</div>
													</div>
												</div>
											</div>
											<!--end::Group-->
										</div>
									</div>
								</div>
								<!--end::Body-->
							</div>
							<!--end::Card Caracteristicas-->
						</div>
						<div class="tab-pane fade" id="existencias" role="tabpanel" aria-labelledby="existencias">
							<!--begin::Card Existencias-->
							<div class="card card-custom" id="card_existencias">
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title align-items-start flex-column">
										<span class="card-label font-weight-bolder text-dark">Existencias</span>
										<span v-if="vistaNuevoProducto" class="text-muted mt-3 font-weight-bold font-size-sm">Para crear existencias primero debes <br> registrar los datos del producto</span>
										<span v-if="!vistaNuevoProducto" class="text-muted mt-3 font-weight-bold font-size-sm">
											{{ total_existencias }} registro(s) encontrado(s)
										</span>
									</h3>
									<div class="card-toolbar">
										<a class="btn btn-primary font-weight-bolder font-size-sm" v-bind:class="{ disabled : vistaNuevoProducto }" v-on:click="show_modal_existencia('insertar')">
											<i class="ki ki-plus icon-sm"></i>
											Agregar existencia
										</a>
									</div>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<!--begin: Datatable-->
									<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-existencias">
										<thead>
											<tr>
												<th>Id</th>
												<th>Ubicación</th>
												<th>Cantidad</th>
												<th>Precio</th>
												<th>Limite</th>
												<th></th>
												<!-- <th>Adquisición</th> -->
												<th>Tipo costo</th>
												<th>Costo</th>
											</tr>
										</thead>
									</table>
									<!--end: Datatable-->
								</div>
								<!--end::Body-->
							</div>
							<!--end::Card Existencias-->
						</div>
						<div class="tab-pane fade" id="ventas_historicas" role="tabpanel" aria-labelledby="ventas_historicas">
							<div class="card card-custom">
								<div class="card-header py-3">
									<h3 class="card-title align-items-start flex-column">
										<span class="card-label font-weight-bolder text-dark">Reporte de ventas</span>
										<span class="text-muted mt-3 font-weight-bold font-size-sm">Ventas historicas y por fecha</span>

									</h3>
									<div class="card-toolbar">
										<div class="form-group col m-0">
											<div class="input-group timepicker">
												<div class="input-group-prepend">
													<span class="input-group-text">
														<i class="la la-clock-o"></i>
													</span>
												</div>
												<input class="form-control" id="fecha_seleccionada" type="text" readonly="true">
											</div>
										</div>
										<div class="checkbox-inline x-success">
											<label class="checkbox checkbox-success">
												<input type="checkbox" v-model="usar_fecha">
												<span></span>Usar fecha
											</label>
										</div>

									</div>
								</div>
								<!-- End card:header -->
								<div class="card-body">
									<div class="row">
										<div class="col">
											<h5 class="card-title align-items-start flex-column">
												<span class="card-label font-weight-bolder text-dark">
													Total de ventas: ${{total_ventas}}
												</span> <br>
												<span class="text-muted mt-3 font-weight-bold font-size-sm">
													{{usar_fecha ? `Ventas del ${fecha_ventas}` : 'Ventas historicas'}}
												</span>
											</h5>
										</div>
										<div class="col">
											<h5 class="card-title align-items-start flex-column">
												<span class="card-label font-weight-bolder text-dark">
													Utilidad total: ${{utilidad_total}}
												</span> <br>
												<span class="text-muted mt-3 font-weight-bold font-size-sm">
													{{usar_fecha ? `Utilidad del ${fecha_ventas}` : 'Utilidad historica'}}
												</span>
											</h5>
										</div>
									</div>

									<!--begin: Datatable-->
									<div class="card-body">
										<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-ventas">
											<thead>
												<tr>
													<th>ID</th>
													<th>Utilidad</th>
													<th>Fecha</th>
													<th>Cantidad</th>
													<th>Precio</th>
													<th>Subtotal</th>
													<th>Sucursal</th>
													<th>Remisión</th>
												</tr>
											</thead>
										</table>
									</div>
									<!--end: Datatable-->
								</div>
							</div>
						</div>
						<div class="tab-pane fade" id="precios-canal-venta" role="tabpanel" aria-labelledby="precios-canal-venta">
							<div class="card card-custom">
								<div class="card-header py-3 row">
									<h3 class="card-title align-items-start flex-column">
										<span class="card-label font-weight-bolder text-dark">Precios por canal de venta</span>
										<span class="text-muted mt-3 font-weight-bold font-size-sm">Precios asignados por canal de venta</span>
									</h3>
									<div class="card-toolbar">
										<a class="btn btn-primary font-weight-bolder font-size-sm" v-on:click="agregar_precio_modal()">
											<i class="ki ki-plus icon-sm"></i>
											Agregar precio
										</a>
									</div>
								</div>
								<div class="card-body">
									<!--begin: Datatable-->
									<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-canal-ventas">
										<thead>
											<tr>
												<th>Canal de ventas</th>
												<th>Precio</th>
												<th></th>
											</tr>
										</thead>
									</table>
									<!--end: Datatable-->
								</div>
							</div>
						</div>
					</div>
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile 4-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
	<!-- Modal Agregar Característica-->
	<div class="modal fade" id="modal-agregar-caracteristica" tabindex="-1" role="dialog" aria-modal="false">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">Escribe la información de la característica</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true"></span>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-3 col-form-label">Característica </label>
						<div class="col-9">
							<div class="input-group">
								<select class="form-control form-control-lg form-control-solid" id="select_caracteristica" v-model="nueva_caracteristica">
									<option v-for="nueva_caracteristica in caracteristica_adi" :value="nueva_caracteristica.CARACTERISTICA">{{nueva_caracteristica.ID + ". " + nueva_caracteristica.CARACTERISTICA}}</option>
								</select>
								<span class="text-muted">Las características se muestran según la categoría del producto: {{producto.CATEGORIA}}</span>
							</div>
						</div>
					</div>
					<div class="form-group row" v-show="nueva_caracteristica.selected == 'PROVEEDOR'">
						<div class="d-flex justify-content-end align-items-center">
							<label class="col-form-label col-12 text-lg-right text-left">¿Nuevo proveedor?</label>
							<input type="checkbox" v-model="nuevoProveedor">
						</div>
						<div class="col-12">
							<div v-show="nuevoProveedor == false">
								<select class="form-control form-control-lg form-control-solid" v-model="prov" id="select_proveedor">
									<option v-for="prov in proveedores" :value="prov.NOMBRE">{{prov.NOMBRE}}</option>
								</select>
							</div>
							<div v-show="nuevoProveedor == true">
								<input v-model="proveedor" class="form-control form-control-lg form-control-solid" type="text" placeholder="Nombre">
							</div>
						</div>
					</div>
					<div class="form-group row" v-show="nueva_caracteristica.selected == 'Editorial'">
						<div class="d-flex justify-content-end align-items-center">
							<label class="col-form-label col-12 text-lg-right text-left">¿Nueva editorial?</label>
							<input type="checkbox" v-model="nuevaEditorial">
						</div>
						<div class="col-12">
							<div v-show="nuevaEditorial == false">
								<select class="form-control form-control-lg form-control-solid" v-model="edi" id="select_editorial">
									<option v-for="edi in editoriales" :value="edi.NOMBRE">{{edi.NOMBRE}}</option>
								</select>
							</div>
							<div v-show="nuevaEditorial == true">
								<input v-model="editorial" class="form-control form-control-lg form-control-solid" type="text" placeholder="Nombre">
							</div>
						</div>
					</div>
					<div class="form-group row" v-show=" nueva_caracteristica.selected != '' && nueva_caracteristica.selected != 'Editorial' && nueva_caracteristica.selected != 'PROVEEDOR'">
						<label class="col-form-label col-3 text-lg-right text-left">Nombre:</label>
						<div class="col-9">
							<input v-model="valor_nueva_caracteristica" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn grey btn-secondary" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" @click="agregar_caracteristica">Aceptar</button>
				</div>
			</div>
		</div>
	</div>
	<!-- Modal Editar existencias-->
	<div class="modal fade" id="modal-nueva-existencia" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nueva-existencia" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-existencia-label">Agregar / Editar existencias</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<!--begin::Group-->
					<div v-show="existencia_opcion_guardado === 'insertar'" class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Ubicaciones*</label>
						<div class="col-9">
							<select class="form-control" v-model="existencia.ID_UBICACION" :disabled="ubicaciones_disp.length === 0">
								<option value="" disabled>Elije una ubicacion</option>
								<option v-for="ubicacion_disp in ubicaciones_disp" :value="ubicacion_disp.ID">
									{{ubicacion_disp.NOMBRE}}
								</option>
							</select>
							<span v-if="ubicaciones_disp.length === 0">El producto ya tiene exstencias en las ubicaciones a las que tienes permisos</span>
						</div>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div v-show="existencia_opcion_guardado === 'editar'" class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Ubicaciones*</label>
						<div class="col-9">
							<select class="form-control" v-model="existencia.ID_UBICACION">
								<option value="" disabled>Elije una ubicacion</option>
								<option v-for="ubicacion in ubicaciones_by_usuario" :value="ubicacion.ID">
									{{ubicacion.NOMBRE}}
								</option>
							</select>
						</div>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Precio*</label>
						<div class="col-9">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="la la-dollar-sign"></i>
									</span>
								</div>
								<input v-model="existencia.PRECIO" @keyup="existencia.PRECIO = this.event.target.value;" type="text" class="form-control txt-moneda">
							</div>
						</div>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div class="form-group row">
						<div class="col-3"></div>
						<div class="col-1">
							<input v-model="existencia.CONTABLE" type="checkbox" class="form-control form-control-sm">
						</div>
						<label class="col-form-label col-8 text-left">¿Este producto se maneja con existencias físicas?</label>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div v-show="existencia.CONTABLE" class="form-group row" id="txt-cantidad">
						<label class="col-form-label col-3 text-lg-right text-left">Cantidad*</label>
						<div class="col-9">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="la la-boxes"></i>
									</span>
								</div>
								<input v-model="existencia.CANTIDAD" type="number" min="1" pattern="^[0-9]+" class="form-control" value="1" @keyup="existencia.CANTIDAD = parseInt(this.event.target.value);">
							</div>
						</div>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Limite</label>
						<div class="col-9">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="la la-warning"></i>
									</span>
								</div>
								<input v-model="existencia.LIMITE" type="number" min="1" pattern="^[0-9]+" class="form-control form-control-lg form-control-solid" value="5">
							</div>
							<span>Notificación para avisar cuando esté por agotarse un producto</span>
						</div>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div class="form-group row" style="display: none;">
						<label class="col-form-label col-3 text-lg-right text-left">Adquisición</label>
						<div class="col-9">
							<select v-model="existencia.ADQUISICION" class="form-control">
								<option :value="'' || null">Ninguno</option>
								<option value="compra">Compra</option>
								<option value="consigna">Consigna</option>
							</select>
						</div>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Tipo de Costo</label>
						<div class="col-9">
							<select v-model="existencia.TIPO_COSTO" class="form-control" @change="existencia.VAL_COSTO = null">
								<option :value="'' || null">Ninguno</option>
								<option value="valor">Valor</option>
								<option value="porcentaje">Porcentaje</option>
							</select>
						</div>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div v-show="existencia.TIPO_COSTO === 'valor'" class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Valor de Costo</label>
						<div class="col-9">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="la la-dollar-sign"></i>
									</span>
								</div>
								<input v-model="existencia.VAL_COSTO" @keyup="existencia.VAL_COSTO = this.event.target.value;" type="number" class="form-control txt-moneda">
							</div>
						</div>
					</div>
					<!--end::Group-->
					<!--begin::Group-->
					<div v-show="existencia.TIPO_COSTO === 'porcentaje'" class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Valor de Costo</label>
						<div class="col-9">
							<div class="input-group">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="la la-percent"></i>
									</span>
								</div>
								<input v-model="existencia.VAL_COSTO" @keyup="existencia.VAL_COSTO = this.event.target.value;" type="number" class="form-control txt-porcentaje" onkeypress="return (event.charCode >= 48 && event.charCode <= 57)">
							</div>
						</div>
					</div>
					<!--end::Group-->

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-success" v-on:click="guardar_existencia">Guardar</button>
				</div>
			</div>
		</div>
	</div>
</div>

<style type="text/css">
	.mouse {
		cursor: pointer !important;
	}
</style>