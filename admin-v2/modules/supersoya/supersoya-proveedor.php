<style>
	/*Ajuste de filtros*/
	@media (max-width: 1366px) {
		.header-fixed.subheader-fixed .subheader {
			height: auto;
			padding-top: 5px!important;
			padding-bottom: 5px!important;
		}
		.header-fixed.subheader-fixed .subheader div div {
			row-gap: 0.75rem;
		}
		.content {
			padding-top: 70px;
		}
	}
</style>
<div class="d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevoProveedor" id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<h5 v-else id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				Editar Proveedor
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoProveedor" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save text-dark-50"></i>Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_proveedor(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_proveedor(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Guardar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<div v-else class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save text-dark-50"></i>Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_proveedor(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_proveedor(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_proveedor(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Profile 4-->
			<div class="row" data-sticky-container>
				<!--begin::Content-->
				<div class="col-md-12 col-xl-12">
					<div class="tab-content">
						<!--begin::Card Datos del proveedor-->
						<div class="tab-pane fade show active" id="datos_del_proveedor" role="tabpanel" aria-labelledby="datos_del_proveedor">
							<div class="card card-custom" id="card_proveedor">
								<div v-if="vistaNuevoProveedor" class="card-header card-header-tabs-line nav-tabs-line-3x">
									
								</div>
								<div v-else class="card-header card-header-tabs-line nav-tabs-line-3x">
									<!--begin::Toolbar-->
									<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link active" data-toggle="tab" href="#datos_del_proveedor">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-clipboard-list"></i>
												</span>
												<span class="nav-text font-size-lg">Datos Generales</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proveedor-historial-ventas&menu=supersoya-proveedor-historial-ventas&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-clipboard"></i>
												</span>
												<span class="nav-text font-size-lg">Historial de ventas</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proovedor-historial-compras&menu=supersoya-proovedor-historial-compras&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-clipboard-list"></i>
												</span>
												<span class="nav-text font-size-lg">Historial Compras</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proveedor-productos&menu=supersoya-proveedor-productos&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas fa-boxes"></i>
												</span>
												<span class="nav-text font-size-lg">Todos los productos</span>
											</a>
										</li>
										<li class="nav-item mb-2 mr-3">
											<a class="nav-link" :href="'./?view=supersoya-proveedor-grafica&menu=supersoya-proveedor-grafica&id_proveedor='+clave">
												<span class="nav-icon mr-2">
													&nbsp;<i class="fas la-chart-pie"></i>
												</span>
												<span class="nav-text font-size-lg">Graficos</span>
											</a>
										</li>
									</ul>
									
									<!--end::Toolbar-->
								</div>
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Clave</label>
											<div class="col-9">
												<input v-model="clave" class="form-control form-control-lg form-control-solid" type="number" min="0" :disabled="!vistaNuevoProveedor">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Razón Social</label>
											<div class="col-9">
												<input v-model="razon" class="form-control form-control-lg form-control-solid" type="text" maxlength="50">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Atención</label>
											<div class="col-9">
												<input v-model="atencion" class="form-control form-control-lg form-control-solid" type="text" maxlength="30">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre Comercial</label>
											<div class="col-9">
												<input v-model="nombre" class="form-control form-control-lg form-control-solid" type="text" maxlength="20">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">RFC</label>
											<div class="col-9">
												<input v-model="rfc" class="form-control form-control-lg form-control-solid" type="text" maxlength="15">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">E-Mail</label>
											<div class="col-9">
												<input v-model="email" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">E-Mail Ventas</label>
											<div class="col-9">
												<input v-model="emailv" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">E-Mail Pago</label>
											<div class="col-9">
												<input v-model="emailp" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Dirección</label>
											<div class="col-9">
												<input v-model="direccion" class="form-control form-control-lg form-control-solid" type="text" maxlength="200">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Teléfono</label>
											<div class="col-9">
												<input v-model="tel1" class="form-control form-control-lg form-control-solid" type="text" maxlength="15">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Teléfono 2</label>
											<div class="col-9">
												<input v-model="tel2" class="form-control form-control-lg form-control-solid" type="text" maxlength="15">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Teléfono 3</label>
											<div class="col-9">
												<input v-model="tel3" class="form-control form-control-lg form-control-solid" type="text" maxlength="15">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Plazo</label>
											<div class="col-9">
												<input v-model="plazo" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Banco</label>
											<div class="col-9">
												<input v-model="banco" class="form-control form-control-lg form-control-solid" type="text" maxlength="250">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Cuenta</label>
											<div class="col-9">
												<input v-model="cuenta" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Clabe Interbancaria</label>
											<div class="col-9">
												<input v-model="clabe" class="form-control form-control-lg form-control-solid" type="number">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Cuenta Contable</label>
											<div class="col-9">
												<input v-model="cuentacont" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Tiempo de Entrega</label>
											<div class="col-9">
												<input v-model="tiempoEntrega" class="form-control form-control-lg form-control-solid" type="number" min="0">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Vigencia del Pedido</label>
											<div class="col-9">
												<input v-model="vigencia" class="form-control form-control-lg form-control-solid" type="number" min="0" max="999">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Tipo de Distribución</label>
											<div class="col-7">
												<select class="form-control custom-select" v-model="tipoDistribucion">
													<option :value="{selected: '0'}">Pie de camión</option>
													<option :value="{selected: '1'}">Surte al almacén</option>
													<option :value="{selected: '2'}">Pie de camión con ODC</option>
												</select>
											</div>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">Fecha de Inicio</label>
											<div class="col-7">
												<div class="input-group date">
													<input class="form-control" type="date" v-model="fechaI">
													<div class="input-group-append">
														<span class="input-group-text">
															<i class="la la-calendar-check-o"></i>
														</span>
													</div>
												</div>
											</div>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">Fecha de Última Revisión</label>
											<div class="col-7">
												<div class="input-group date">
													<input class="form-control" type="date" v-model="fechaU">
													<div class="input-group-append">
														<span class="input-group-text">
															<i class="la la-calendar-check-o"></i>
														</span>
													</div>
												</div>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Almacén</label>
											<div class="col-7">
												<select class="form-control custom-select" id="select_almacen" v-model="almacen">
													<option v-for="almacen in almacenes" :value="almacen.TCLAVE">{{almacen.TNOMBRE}}</option>
												</select>
												<span v-show="id_almacen != '' && id_almacen != null && id_almacen >=1000" class="text-muted">El Almacén elegido anteriormente es: {{nombre_almacen}}, favor de elegir un almacén nuevamente</span>
												<span v-show="id_almacen != '' && id_almacen != null && id_almacen <1000" class="text-muted">No se había elegido un almacén anteriormente</span>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Tipo de Moneda</label>
											<div class="col-7">
												<select class="form-control custom-select" v-model="tipoMoneda">
													<option :value="{selected: '1'}">MXN</option>
													<option :value="{selected: '2'}">USD</option>
												</select>
											</div>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">Activo</label>
											<div class="col-1">
												<input v-model="activo" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
											<i data-toggle="tooltip" data-placement="top" title="" class="far fa-question-circle ml-3" data-original-title="El producto esta activo"></i>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">Producto Frágil</label>
											<div class="col-1">
												<input v-model="fragil" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
											<i data-toggle="tooltip" data-placement="top" title="" class="far fa-question-circle ml-3" data-original-title="El producto se considera fragil"></i>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">Inactivar Compra</label>
											<div class="col-1">
												<input v-model="inactivar" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
											<i data-toggle="tooltip" data-placement="top" title="" class="far fa-question-circle ml-3" data-original-title="Bloquea las compras de este prodcuto"></i>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">Se liquida en Tienda</label>
											<div class="col-1">
												<input v-model="liquida" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
											<i data-toggle="tooltip" data-placement="top" title="" class="far fa-question-circle ml-3" data-original-title="Se realiza la liquidación ela tienda"></i>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">Póliza de Provisión</label>
											<div class="col-1">
												<input v-model="poliza" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Notas</label>
											<div class="col-9">
												<input v-model="notas" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">¿Detener Pago?</label>
											<div class="col-1">
												<input v-model="detenerpago" type="checkbox" class="form-control form-control-sm form-control-solid" >
											</div>
										</div>
										<div class="form-group row" v-if="detenerpago == true">
											<label class="col-form-label col-3 text-lg-right text-left">Motivo</label>
											<div class="col-9">
												<input v-model="motivo" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
											</div>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">¿Es Proveedor?</label>
											<div class="col-1">
												<input v-model="proveedor" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">¿Es Distribuidor?</label>
											<div class="col-1">
												<input v-model="distribuidor" type="checkbox" class="form-control form-control-sm form-control-solid" v-on:change='on_change' >
											</div>
										</div>
										<div class="form-group row" v-if="distribuidor == true">
											<label class="col-form-label col-3 text-lg-right text-left">Selecciona las marcas que distribuyes</label>
											<div class="col-9">
											<select v-model="pclaves" id="select_provedores"  class="form-control form-control-lg form-control-solid" multiple>
													<option v-for="p in provedores" v-bind:value="p.ID_PROVEEDOR">{{p.PROVEEDOR_BUSCADOR}}</option>
												</select>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Compra Minima Foranea</label>
											<div class="col-9">
												<input v-model="comforanea" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Compra Minima Local</label>
											<div class="col-9">
												<input v-model="comlocal" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<!--end::Group-->
										</div><!--class col-10-->
									</div>
								</div>
								<!--end::Body-->
							</div>
						</div>
						<!--end::Card Datos del proveedor-->
					</div><!--Tab content-->
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile 4-->
		</div>
		<!--end::Container-->
	</div>
</div>

<?= $_REQUEST['id_proveedor'] ? '<script>var id_proveedor = '.$_REQUEST['id_proveedor'].'</script>' : '<script>var id_proveedor = null </script>'?>; 