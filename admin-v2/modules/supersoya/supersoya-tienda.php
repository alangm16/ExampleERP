<div class="d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 id="vistaNombre" v-if="vistaNuevaTienda" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<h5 id="vistaNombre" v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				Actualizar tienda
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
				<div v-if="vistaNuevaTienda" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-save text-dark-50"></i> Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="guardar_tienda(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar y agregar nueva</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="guardar_tienda(3)" class="navi-link">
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
						<i class="fas fa-save text-dark-50"></i> Actualizar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" @click="editar_tienda(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_tienda(2)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Actualizar y agregar nueva</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_tienda(3)" class="navi-link">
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
			<!--begin::Card-->
			<div class="card card-custom" style="top: -5px;">
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form" id="kt_form">
						<div class="tab-content">
							<!--begin::Tab-->
							<div class="tab-pane show active px-7" id="tienda_datos_generales" role="tabpanel">
								<!--begin::Row-->
								<div class="row">
									<div class="col-xl-2"></div>
									<div class="col-xl-7 my-2">
										<!--begin::Row-->
										<div class="row">
											<label class="col-3"></label>
											<div class="col-9">
												<h6 class="text-dark font-weight-bold mb-10">Generales:</h6>
											</div>
										</div>
										<!--end::Row-->
										<!--begin::Group-->
										<div class="form-group row">
										<label class="col-form-label col-4 text-lg-right text-left">¿La Tienda está Activa?</label>
											<div class="col-1">
												<input v-model="activo" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Razón Social (nombre completo)</label>
											<div class="col-8">
												<input v-model="razon" class="form-control form-control-lg form-control-solid" type="text" maxlength="60">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Nombre Corto</label>
											<div class="col-8">
												<input v-model="nombre" class="form-control form-control-lg form-control-solid" type="text" maxlength="20">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">RFC</label>
											<div class="col-8">
												<input v-model="rfc" class="form-control form-control-lg form-control-solid" type="text" maxlength="15">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Nombre p/Reportes</label>
											<div class="col-8">
												<input v-model="nombreReportes" class="form-control form-control-lg form-control-solid" type="text" maxlength="200">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Clave Cliente SMN</label>
											<div class="col-8">
												<input v-model="smn" class="form-control form-control-lg form-control-solid" type="text" maxlength="10">
											</div>
										</div>
										<br>
										<label class="col-form-label col-4 text-lg-right text-left">Dirección: </label>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Calle</label>
											<div class="col-8">
												<input v-model="calle" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Número</label>
											<div class="col-8">
												<input v-model="numero" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Colonia</label>
											<div class="col-8">
												<input v-model="colonia" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Estado</label>
											<div class="col-8">
												<input v-model="estado" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Código Postal</label>
											<div class="col-8">
												<input v-model="CP" class="form-control form-control-lg form-control-solid" type="text" maxlength="100" placeholder="C.P. ...">
											</div>
										</div>
										<br><br>
										<div class="form-group row">
										<label class="col-form-label col-4 text-lg-right text-left">¿Es Franquicia?</label>
											<div class="col-1">
												<input v-model="franquicia" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Zona de Supervisión</label>
											<div class="col-8">
												<input v-model="zona" class="form-control form-control-lg form-control-solid" type="number" min="0" >
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Días de Inventario</label>
											<div class="col-8">
												<input v-model="dInv" class="form-control form-control-lg form-control-solid" type="number" min="0">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Días de Inventario (Perecederos)</label>
											<div class="col-8">
												<input v-model="dInvP" class="form-control form-control-lg form-control-solid" type="number" min="0">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Teléfonos</label>
											<div class="col-8">
												<input v-model="tels" class="form-control form-control-lg form-control-solid" type="text" maxlength="100">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">E-Mail</label>
											<div class="col-8">
												<input v-model="email" class="form-control form-control-lg form-control-solid" type="text" maxlength="30">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Gerente</label>
											<div class="col-8">
												<input v-model="gerente" class="form-control form-control-lg form-control-solid" type="text" maxlength="30">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Subgerente</label>
											<div class="col-8">
												<input v-model="subgerente" class="form-control form-control-lg form-control-solid" type="text" maxlength="30">
											</div>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-4 text-lg-right text-left">¿Pedidos Automáticos?</label>
											<div class="col-1">
												<input v-model="pedidosAutom" type="checkbox" class="form-control form-control-sm form-control-solid"  v-on:change='on_change_dia_pedido'>
											</div>
										</div>
										<div class="form-group row" id="diaPed">
											<label class="col-form-label col-4 text-lg-right text-left">Día de Pedido</label>
											<div class="col-8">
												<select class="form-control custom-select" id="select_dia_pedido" v-model="diaPedido">
													<option v-for="dia in dias" :value="dia.NUMERO">{{ dia.NUMERO + ". " + dia.NOMBRE }}</option>
												</select>
											</div>
										</div>
										<div class="form-group row">
										<label class="col-form-label col-4 text-lg-right text-left">¿Control de Pagos y Bancos?</label>
											<div class="col-1">
												<input v-model="controlPagos" type="checkbox" class="form-control form-control-sm form-control-solid">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Tipo de Tienda</label>
											<div class="col-8">
												<select class="form-control custom-select" id="select_tipo_tienda" v-model="tipoTienda">
													<option v-for="tienda in tipo_tienda" :value="tienda.TIPO">{{ tienda.TIPO }}</option>
												</select>
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Semana</label>
											<div class="col-8">
												<input v-model="semana" class="form-control form-control-lg form-control-solid" type="number" min="0">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Factor</label>
											<div class="col-8">
												<input v-model="factor" class="form-control form-control-lg form-control-solid" type="number" min="0" max="1" step="0.01" placeholder="0.5 para 50%" maxlength="10">
											</div>
										</div>
										<div class="form-group row">
											<label class="col-form-label col-4 text-lg-right text-left">Segmento Contable</label>
											<div class="col-8">
												<input v-model="segmento" class="form-control form-control-lg form-control-solid" type="text" maxlength="200">
											</div>
										</div>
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

<?= $_REQUEST['id_tienda'] ? '<script>var id_tienda = '.$_REQUEST['id_tienda'].'</script>' : '<script>var id_tienda = null </script>'?>; 