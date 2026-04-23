<?= $_REQUEST['tclave'] ? '<script>var tclave = ' . $_REQUEST['tclave'] . '</script>' : '<script>var tclave = null </script>' ?>
<!--begin::Content-->
<div class="d-flex flex-column flex-column-fluid" id="vue-content">
	<!--begin::Subheader-->
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{tienda.TNOMBRE}}</span>
				</div>
				<!--end::Search Form-->

			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="actualizar_tienda()">
					<i class="fas fa-save text-dark-50"></i>
					Actualizar
				</button>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--end::Subheader-->
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Profile 4-->
			<div class="row" data-sticky-container>
				<!--begin::Content-->
				<div class="col-md-12 col-xl-12" style="top: -5px;">
					<div class="tab-content">
						<div class="tab-pane fade show active" id="datos_de_la_tienda" role="tabpanel" aria-labelledby="datos_de_la_tienda">
							<!--begin::Card Datos de producto-->
							<div class="card card-custom" id="card_producto" style="margin-bottom: -30px;">
								<!--begin::Header-->
								<div class="card-header card-header-tabs-line nav-tabs-line-3x">
									<!--begin::Toolbar-->
										<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave='+tclave" class="nav-link active">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-store-alt"></i>
													</span>
													<span class="nav-text font-size-lg">Datos de la tienda</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-ventas&menu=supersoya-tienda-ventas&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-clipboard"></i>
													</span>
													<span class="nav-text font-size-lg">Ventas</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-grafico&menu=supersoya-tienda-grafico&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-chart-pie"></i>
													</span>
													<span class="nav-text font-size-lg">Graficos</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-ticket-promedio-vend&menu=supersoya-ticket-promedio-vend&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-file-invoice-dollar"></i>
													</span>
													<span class="nav-text font-size-lg">Ventas por vendedor</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-ventas-detalladas&menu=supersoya-ventas-detalladas&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-file-invoice-dollar"></i>
													</span>
													<span class="nav-text font-size-lg">Ventas detalladas</span>
												</a>
											</li>
											<li class="nav-item mb-2 mr-3">
												<a :href="'./?view=supersoya-tienda-existencias&menu=supersoya-tienda-existencias&tclave='+tclave" class="nav-link">
													<span class="nav-icon mr-2">
														&nbsp;<i class="fas fa-boxes"></i>
													</span>
													<span class="nav-text font-size-lg">Existencias</span>
												</a>
											</li>
										</ul>
										<!--end::Toolbar-->
								</div>
								<!--end::Header-->
								<!--begin::Header-->
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Datos de la tienda</span>
									</h3>
								</div>
								<!--end::Header-->
								<!--begin::Body-->
								<div class="card-body">
									<div class="row justify-content-center">
										<div class="col-10">
											<!--begin::Group-->
											<div class="form-group row">
											<label class="col-form-label col-2">Activa</label>
											<div class="col-1">
											<input v-model="activo" type="checkbox" class="form-control" />
											</div>
											</div>
											<!--end::Group-->	
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Razon</label>
													<input v-model.trim="tienda.TRAZON" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->			
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Nombre corto</label>
													<input v-model.trim="tienda.TNOMBRE" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>RFC</label>
													<input v-model.trim="tienda.TRFC" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Nombre para reportes</label>
													<input v-model.trim="tienda.vch_1" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->	
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Clave Cliente SMN</label>
													<input v-model.trim="tienda.TCLIENTESMN" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->	
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Dirección</label>
													<textarea v-model.trim="tienda.TDIR" type="text" class="form-control"></textarea>
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
											<label class="col-form-label col-4">Franquicia</label>
											<div class="col-1">
											<input v-model="franquicia" type="checkbox" class="form-control" />
											</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Zona de Supervisión</label>
													<input v-model.trim="tienda.int_1" type="number" min="0" class="form-control" />
												</div>
											</div>
											<!--end::Group-->		
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Días de Inventario</label>
													<input v-model.trim="tienda.TDIAS" type="number" min="0" class="form-control" />
												</div>
											</div>
											<!--end::Group-->		
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Días de Inventario (Perecederos)</label>
													<input v-model.trim="tienda.sint_4" type="number" min="0" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Teléfono</label>
													<input v-model.trim="tienda.TTELS" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>E-mail</label>
													<input v-model.trim="tienda.TEMAIL" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Gerente</label>
													<input v-model.trim="tienda.TGTE" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->	
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Subgerente</label>
													<input v-model.trim="tienda.TSUB" type="text" class="form-control" />
												</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-4">Pedidos Automáticos</label>
													<div class="col-1">
														<input v-model="pedidosAutom" type="checkbox" class="form-control"  v-on:change='on_change_dia_pedido'>
													</div>
											</div>
											<!--end::Group-->	
											<!--begin::Group-->
											<div class="form-group row" id="diaPed" v-show="pedidosAutom==true">
												<label class="col-form-label col-4">Día de Pedido</label>
													<div class="col-8">
														<select class="form-control" id="select_dia_pedido" v-model="diaPedido">
														<option v-for="dia in dias" :value="dia.NUMERO"  :selected="dia.NUMERO==1">{{ dia.NOMBRE }}</option>
														</select>
													</div>
											</div>
											<!--end::Group-->												
											<!--begin::Group-->
											<div class="form-group row">
												<label class="col-form-label col-4">Control de Pagos y Bancos</label>
													<div class="col-1">
														<input v-model="controlPagos" type="checkbox" class="form-control" />
													</div>
											</div>
											<!--end::Group-->
											<!--begin::Group-->
											<div class="form-group row">	
												<label class="col-form-label col-4">Tipo de tienda</label>
													<div class="col-8">
														<select class="form-control" id="select_tipo_tienda" v-model="tipoTienda">
														<option v-for="tienda in tipo_tienda" :value="tienda.TIPO">{{ tienda.TIPO }}</option>
														</select>
													</div>
											</div>
											<!--end::Group-->	
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Semana</label>
													<input v-model.trim="tienda.TFRENTE" type="number" min="0" class="form-control" />
												</div>
											</div>
											<!--end::Group-->	
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Factor</label>
													<input v-model.trim="tienda.TFACTOR" class="form-control" type="number" min="0" max="1" step="0.01" placeholder="0.5 para 50%" maxlength="10"/>
												</div>
											</div>
											<!--end::Group-->	
											<!--begin::Group-->
											<div class="form-group row">
												<div class="col-12">
													<label>Segmento Contable</label>
													<input v-model.trim="tienda.vch_2" type="text" class="form-control"/>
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
										<span class="text-muted mt-3 font-weight-bold font-size-sm">Para crear existencias primero debes <br> registrar los datos del producto</span>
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
											<div class="form-group row align-items-center">
												<div class="col-12">
													<label></label>
												</div>
												<div class="col-12">
													<div class="input-group">
														<input type="text" class="form-control" />
														<div class="input-group-append">
															<a class="btn btn-icon btn-outline-danger" v-on:click="eliminar_caracteristica(key)">
																<i class="fas fa-trash-alt"></i>
															</a>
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
										<span class="text-muted mt-3 font-weight-bold font-size-sm">Para crear existencias primero debes <br> registrar los datos del producto</span>
									</h3>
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
												<th>Adquisición</th>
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
					</div>
				</div>
				<!--end::Content-->
			</div>
			<!--end::Profile 4-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
</div>

<style type="text/css">
	.mouse {
		cursor: pointer !important;
	}
</style>