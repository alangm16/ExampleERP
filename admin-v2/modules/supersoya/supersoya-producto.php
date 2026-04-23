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
<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div id="kt_subheader" class="subheader py-2 py-lg-4 subheader-solid">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<?php if(!isset($_REQUEST['iclave'])): ?>
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<?php else: ?>
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				Editar Producto
				</h5>
				<?php endif; ?>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoproducto" class="text-dark-50 font-weight-bold" id="kt_subheader_total">({{iclave}}) {{IDESC}}</span>
				</div>&nbsp;&nbsp;&nbsp;
				<!--end::Search Form-->
                <!--end::Title-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<?php if(!isset($_REQUEST['iclave'])): ?>
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save text-dark-50"></i> Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_producto(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_producto(3)" class="navi-link">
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
				<?php else: ?>
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save text-dark-50"></i> Actualizar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="actualizar_producto(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="actualizar_producto(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nuevo</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="actualizar_producto(3)" class="navi-link">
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
				<?php endif; ?>

			</div>
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<?php if(isset($_REQUEST['iclave'])): ?>
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" >
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-ventas-producto&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-truck"></i>
									</span>
									<span class="nav-text font-size-lg">Ventas</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-kardex&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Kardex</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-controles&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="far fa-keyboard"></i>
									</span>
									<span class="nav-text font-size-lg">Controles</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-precio&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-money-check-alt"></i>
									</span>
									<span class="nav-text font-size-lg">Precio</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-existencias-productos&menu=supersoya-productos&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas fa-boxes"></i>
									</span>
									<span class="nav-text font-size-lg">Existencias</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=supersoya-ventas-grafico&menu=supersoya-ventas_&iclave=<?php echo($_REQUEST['iclave'])?>">
									<span class="nav-icon">
										<i class="fas la-chart-pie"></i>
									</span>
									<span class="nav-text font-size-lg">Graficos</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<?php else: ?>
					<!--end::Toolbar-->
					<!--begin::Toolbar-->
					<?php endif; ?>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="producto_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-1"></div>
									<div class="col-xl-8 my-2">
										<!--begin::Row-->
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Generales</h6>
											</div>
										</div>
										<!--end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Clave:</label>
											<div class="col-9">
												<input v-model="ID" class="form-control form-control-lg form-control-solid" type="text" disabled>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Código de Barras:</label>
											<div class="col-9">
												<input v-model="ICODIGOBARRAS" class="form-control form-control-lg form-control-solid" type="text" maxlength="40">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Clave Corta:</label>
											<div class="col-3">
												<input v-model="ICB" class="form-control form-control-lg form-control-solid" type="text" maxlength="13" placeholder="opcional">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Clave Proveedor:</label>
											<div class="col-3">
												<input v-model="ICLAVEPROV" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre:</label>
											<div class="col-9">
												<input v-model="IDESC" class="form-control form-control-lg form-control-solid" type="text" maxlength="40">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Nombre Corto:</label>
											<div class="col-9">
												<input v-model="INOMREGIST" class="form-control form-control-lg form-control-solid" type="text" maxlength="35">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Info. del Producto:</label>
											<div class="col-9">
												<textarea class="form-control editor" id="txtarea" name="txtarea" v-model="IINFO" rows="10"></textarea>
												<!--<div id="txtarea">{{IINFO}}</div>-->
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">No. Idetificación SAT:</label>
											<div class="col-3">
												<input v-model="vch_3" class="form-control form-control-lg form-control-solid" type="text" maxlength="20">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Clave Unidad SAT:</label>
											<div class="col-3">
												<input v-model="vch_4" class="form-control form-control-lg form-control-solid" type="text" maxlength="20">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">¿Aplica IVA?</label>
											<div class="col-1">
												<input v-model="IV_CLAVE" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
											<div class="col-2"></div>
											<label class="col-form-label col-3 text-lg-right text-left">¿Aplica IEPS?</label>
											<div class="col-1">
												<input v-model="IE_CLAVE" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Proveedor:</label>
											<div class="col-9">
												<select class="form-control form-control-lg form-control-solid" id="select_proveedor" v-model="proveedor">
													<option v-for="proveedor in proveedores" :value="proveedor.PCLAVE">{{proveedor.PCLAVE + ". "+ proveedor.PNOMBRE}}</option>
												</select>
												<span v-show="PROVEEDOR != '' && PROVEEDOR != null" class="text-muted">La clave del Proveedor elegido anteriormente es: {{PROVEEDOR}}, favor de elegir un Proveedor nuevamente</span>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Grupo:</label>
											<div class="col-9">
												<select class="form-control form-control-lg form-control-solid" id="select_grupo" v-model="grupo">
													<option v-for="grupo in grupos" :value="grupo.GCLAVE">{{grupo.GCLAVE + ". "+ grupo.GDESC}}</option>
												</select>
												<span v-show="GRUPO != '' && GRUPO != null" class="text-muted">La clave del Grupo elegido anteriormente es: {{GRUPO}}, favor de elegir un Grupo nuevamente</span>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Línea:</label>
											<div class="col-9">
												<select class="form-control form-control-lg form-control-solid" id="select_linea" v-model="linea" disabled>
													<option v-for="linea in lineas" :value="linea.LCLAVE">{{linea.LCLAVE + ". "+ linea.LDESC}}</option>
												</select>
												<span v-show="LINEA != '' && LINEA != null" class="text-muted">La clave de la Línea elegida anteriormente es: {{LINEA}}, favor de elegir una Línea nuevamente</span>
											</div>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-3 text-lg-right text-left">Vigencia:</label>
											<div class="col-4">
												<input v-model="date_1" class="form-control form-control-lg form-control-solid" type="date">
											</div>
											<label class="col-form-label col-1 text-lg-right text-left">al</label>
											<div class="col-4">
												<input v-model="date_2" class="form-control form-control-lg form-control-solid" type="date">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Costo:</label>
											<div class="col-3">
												<input v-on:blur="obtener_margen()" v-model="ICOSTO" class="form-control form-control-lg form-control-solid" type="number" step="1">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Costo Neto:</label>
											<div class="col-3">
												<input v-model="ICOSTONETO" class="form-control form-control-lg form-control-solid" type="number" step="1">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Costo Normal de Venta:</label>
											<div class="col-3">
												<input v-on:blur="obtener_margen()" v-model="IVENTA" class="form-control form-control-lg form-control-solid" type="number" step="1">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Costo Neto de Venta:</label>
											<div class="col-3">
												<input v-model="IVENTANETO" class="form-control form-control-lg form-control-solid" type="number" step="1">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Margen:</label>
											<div class="col-3">
												<input v-model="margen" class="form-control form-control-lg form-control-solid" type="text" disabled placeholder="disabled">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Unidad del Producto:</label>
											<div class="col-3">
												<input v-model="IUNIDAD" class="form-control form-control-lg form-control-solid" type="text" maxlength="15">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Descuento en la Venta:</label>
											<div class="col-3">
												<input v-model="IDESCVENTA" class="form-control form-control-lg form-control-solid" type="number" min="0" max="1" step="0.1" placeholder="0.5 para 50%">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Costo de Venta a Socios:</label>
											<div class="col-3">
												<input v-model="IVENTAS" class="form-control form-control-lg form-control-solid" type="number" min="0">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Costo Antiguo:</label>
											<div class="col-3">
												<input v-model="ICOSTOANT" class="form-control form-control-lg form-control-solid text-muted" type="text" disabled>
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Costo de Venta Antiguo:</label>
											<div class="col-3">
												<input v-model="IVENTAANT" class="form-control form-control-lg form-control-solid text-muted" type="text" disabled>
											</div>
										</div>
									    <div class="row justify-content-between" style="margin-bottom:30px;margin-left:125px;">
											<label class="checkbox col-4 checkbox-lg">
												<input v-model="producto.IACTIVO" type="checkbox"/>
												<span style="margin-right:15px;"></span>
												Activo
											</label>
											<label class="checkbox col-4 checkbox-lg">
												<input type="checkbox"/>
												<span style="margin-right:15px;"></span>
												 Carga registradora
											</label>
											<label class="checkbox col-4 checkbox-lg">
												<input v-model="producto.INOSURTESMN" type="checkbox"/>
												<span style="margin-right:15px;"></span>
												 No Surte SMN
											</label>											 
										</div>
										<div class="row justify-content-between" style="margin-bottom:30px;margin-left:125px;">
											<label class="checkbox col-4 checkbox-lg"> 
												<input v-model="producto.ITRASBARRA" type="checkbox"/>
												<span style="margin-right:15px;"></span>
												Traspaso a Barra
											</label>
											<label class="checkbox col-4 checkbox-lg">
												<input type="checkbox">
												<span style="margin-right:15px;"></span>
												Producto de Barra
											</label>										
											<label class="checkbox col-4 checkbox-lg">
												<input type="checkbox">
												<span style="margin-right:15px;"></span>
												Pedido Manual
											</label>
										</div>
										<div class="row justify-content-between" style="margin-bottom:30px;margin-left:125px;">
											<label class="checkbox col-4 checkbox-lg"> 
												<input type="checkbox">
												<span style="margin-right:15px;"></span>
												Almacen con Exist
											</label>
											<label class="checkbox col-4 checkbox-lg"> 
												<input type="checkbox" class="form-control form-control-sm form-control-solid"/>
												<span style="margin-right:15px;"></span>
												Pesable
											</label>
											<label class="checkbox col-4 checkbox-lg"> 
												<input type="checkbox" class="form-control form-control-sm form-control-solid">
												<span style="margin-right:15px;"></span>
												Calcula Max y Min
											</label>
										</div>
										<div class="row justify-content-between" style="margin-bottom:30px;margin-left:125px;">
											<label class="checkbox col-4 checkbox-lg"> 
												<input type="checkbox">
												<span style="margin-right:15px;"></span>
												Mayoreo
											</label>	
											<label class="checkbox col-4 checkbox-lg"> 
												<input type="checkbox"/>
												<span style="margin-right:15px;"></span>
												Pedir Maximo
											</label>
											<label class="checkbox col-4 checkbox-lg"> 
												<input type="checkbox"/>
												<span style="margin-right:15px;"></span>
												Perecedero
											</label>
										</div>
										<div class="row justify-content-center" style="margin-bottom:30px;margin-left:125px;">
											<label class="checkbox col-4 checkbox-lg"> 
												<input type="checkbox" class="form-control form-control-sm form-control-solid"/>
												<span style="margin-right:15px;"></span>
												Consigación
											</label>					
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Tecla:</label>
											<div class="col-3">
												<input v-model="ITECLA" class="form-control form-control-lg form-control-solid" type="number" placeholder="pequeño">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Empaque:</label>
											<div class="col-3">
												<input v-model="IEMPAQUE" class="form-control form-control-lg form-control-solid" type="number" placeholder="pequeño">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Mínimo:</label>
											<div class="col-3">
												<input v-model="IMIN" class="form-control form-control-lg form-control-solid" type="number" placeholder="pequeño">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Máximo:</label>
											<div class="col-3">
												<input v-model="IMAX" class="form-control form-control-lg form-control-solid" type="number" placeholder="pequeño">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Redondeo:</label>
											<div class="col-3">
												<input class="form-control form-control-lg form-control-solid" type="text" disabled placeholder="disabled">
											</div>
											<label class="col-form-label col-3 text-lg-right text-left">Tipo de Tienda:</label>
											<div class="col-3">
												<select class="form-control form-control-lg form-control-solid" id="select_tipo_tienda" v-model="tienda">
													<option v-for="tienda in tiendas" :value="tienda.TIPO">{{tienda.NUMERO + ". "+ tienda.TIPO}}</option>
												</select>
												<span v-show="TIENDA != '' && TIENDA != null" class="text-muted">Elegido anteriormente: {{TIENDA}}</span>
											</div>
										</div>
										<!--end::Group-->
									</div>
								</div>
								<!--end::Row-->
							</div>
							<!--end::Tab-->
						</div>
					</form>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
</div>

<?= $_REQUEST['iclave'] ? '<script>var id = '.$_REQUEST['iclave'].';</script>' : '<script>var id = null; </script>'?>