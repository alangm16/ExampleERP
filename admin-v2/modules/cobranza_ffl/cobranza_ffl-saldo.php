<?php
echo "<script> var id = ". ($_REQUEST["id"] ? $_REQUEST["id"] : "null") .";"
    ."if(!id) location.href = './?view=cobranza_ffl-saldos&menu=cobranza_ffl-saldos'; </script>";
echo "<script> var id = ". ($_REQUEST["id"] ? $_REQUEST["id"] : "null") .";"
."if(!id) location.href = './?view=cobranza_ffl-saldos&menu=cobranza_ffl-saldos'; </script>";
echo "<script> var id = ". ($_REQUEST["id"] ? $_REQUEST["id"] : "null") .";" .
"var id_saldo = ". ($_REQUEST["id"] ? $_REQUEST["id"] : "null") .";" . "</script>";
?>
<style>
	span.dtr-data {
		display: block;
		width: 100%;
		white-space: normal;
	}

	.dataTables_wrapper .dataTable th,
	.dataTables_wrapper .dataTable td {
		vertical-align: top
	}
	.mouse {
			cursor: pointer !important;
	}
</style>
<div class="d-flex flex-column flex-column-fluid" id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="location.href= './?view=cobranza_ffl-saldos&menu=cobranza_ffl-saldos'" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
				<?= $VISTA->VISTA; ?>
				</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<span class="text-muted font-weight-bold mr-4" v-cloak>Gestiona los datos generales de un saldo</span>
			</div>
			<div class="d-flex align-items-center">
				<button type="button" @click="actualizarSaldo()" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" >
					<i class="fas fa-save text-dark-50"></i>
					Actualizar
				</button>
				<a @click="show_modal_nuevo_detalle()" data-toggle="tooltip" data-placement="top" data-original-title="Agregar Detalle" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
          		<i class="fa fa-plus-square " aria-hidden="true"></i>
        		</a>

				<button type="button" id="export_excel" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
				<i class="fas fa-download "></i>
				</button>
			</div>
		</div>
	</div>


	
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="row" data-sticky-container>
				<!-- Inicio de los detalles -->
				<div class="col-3" style="top: -5px;">
					<div class="tab-content">
						<div class="tab-pane fade show active" role="tabpanel" aria-labelledby="datos_del_saldo">
							<div class="card card-custom">
								
								<div class="card-header py-3">
									<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
										<span class="card-label font-weight-bolder text-dark">Datos Generales</span>
									</h3>
								</div>

								<div class="card-body" v-cloak>
                                    <div class="row justify-content-center">
                                        <div class="col-12">
                                            <div class="row">
												<div class="col-2 text-left">
													<input value="curso" v-model="tipo_curso" type="radio" class="form-control form-control-sm form-control-solid" disabled>
												</div>
                                                <label class="col-form-label col-10 text-left">Curso en línea</label>
                                                
                                            </div>
                                            <div class="row">
                                            	<div class="col-2 text-left">
                                                    <input value="webinar" v-model="tipo_curso" type="radio" class="form-control form-control-sm form-control-solid" disabled>
                                                </div>    
												<label class="col-form-label col-10 text-left">Webinar</label> 
                                            </div>
                                            <div v-show="tipo_curso === 'webinar'" class="row">	
                                                <label class="col-form-label col-12 text-left">Nombre del Webinar</label>
                                                <div class="col-12">
                                                    <select v-model="sel_webinar_gen" class="form-control" id="select_webinar_gen" disabled>
                                                        <option v-for="webinar in lista_webinars_gen" :value="webinar.ID" >{{webinar.NOMBRE}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <label class="col-form-label col-12 text-left">{{ (tipo_curso === 'curso' ? 'el curso en línea' : 'Fecha del webinar') }}</label>
                                                <div class="col-12">
                                                    <select v-model="sel_curso" class="form-control" id="select_cursos" disabled>
                                                        <option v-for="curso in cursos" :value="curso.ID" >{{curso.NOMBRE}}</option>
                                                    </select>
                                                </div>
                                            </div>
											<div class="row">
												<label class="col-form-label col-12 text-left">Usuario</label>
                                                <div class="col-12">
                                                    <select v-model="sel_usuario" class="form-control" id="select_dia_pedido" disabled>
                                                    <option v-for="usu in usuarios" :value="usu.ID" >{{usu.USUARIO}}</option>
                                                    </select>
                                                </div>
											</div>
											<div class="row">
                                                <label class="col-form-label col-12 text-left">Saldo inicial:</label>
                                                <div class="col-12">
                                                    <input class="form-control form-control-solid" v-model="saldo.SALDO_INICIAL" type="text">
                                                </div>
                                            </div>
											<div class="row">
                                                <label class="col-form-label col-12 text-left">Saldo total:</label>
                                                <div class="col-12">
                                                    <input class="form-control form-control-solid" v-model="saldo.SALDO_TOTAL" type="text">
                                                </div>
                                            </div>
											<div class="row">
                                                <label class="col-form-label col-12 text-left">Tipo de descuento</label>
                                                <div class="col-12">
                                                    <select v-model="saldo.TIPO_DESCUENTO" class="form-control" >
														<option value="" >Ninguno</option>
                                                        <option value="beca" >Beca</option>
                                                        <option value="descuento" >Descuento</option>
                                                    </select>
                                                </div>
                                            </div>
											<div class="row">
                                                <label class="col-form-label col-12 text-left">Descuento:</label>
                                                <div class="col-12">
                                                    <input class="form-control form-control-solid" v-model="saldo.CANTIDAD_DESCUENTO" type="text">
                                                </div>
                                            </div>
											<div class="form-group row">
                                                <label class="col-form-label col-12 text-left">Plazos</label>
                                                <div class="col-12">
                                                    <select v-model="saldo.PLAZOS" class="form-control" @change="calcular_costo_plazo()" disabled>
                                                        <option value="1" >1</option>
														<option value="2" >2</option>
                                                        <option value="3" >3</option>
                                                        <option value="4" >4</option>
                                                        <option value="5" >5</option>
                                                        <option value="6" >6</option>
														<option value="7" >7</option>
                                                        <option value="8" >8</option>
                                                        <option value="9" >9</option>
                                                    </select>
                                                </div>
                                            </div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
  				<!-- Inicio de la tabla de detalles -->
				<div class="col-9" style="top: -5px;">
					<div class="d-flex flex-column-fluid">
						<div class="">
							<div class="row" data-sticky-container>
								<div class="">
									<div class="tab-content">
										<div class="tab-pane fade show active" role="tabpanel" aria-labelledby="datos_del_saldo">
											<div class="card card-custom">
												<div class="card-header py-3">
													<h3 class="card-title d-flex align-items-start justify-content-center flex-column">
														<span class="card-label font-weight-bolder text-dark">Pagos</span>
													</h3>
												</div>
												<div class="card-body" v-cloak>
													<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-saldos-detalles" width="100%">
														<thead>
															<tr>
																<th>ID</th>
																<th>Monto</th>
																<!-- <th>Tipo de pago</th> -->
																<th>Cuenta</th>
																<th>Lugar de cobro</th>
																<th>Fecha de Registro</th>
																<th>Fecha de Pago</th>
																<th>Estado del Pago</th>
																<th>Acciones</th>
															</tr>
														</thead>
													</table
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
  				<!-- Modal de saldos -->
				<div class="modal fade" id="modal-ver-visitas" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-ver-visitas-label" aria-hidden="true">
					<div class="modal-dialog" role="document" style="max-width: 50%;">
					<div class="modal-content" style="padding: 15px;">
						<div class="d-flex" style="display: flex; justify-content: space-between;">
						<div class="d-flex align-items-center flex-wrap mr-2">
							<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
							Saldos
							</h5>
							<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
							<span class="text-muted font-weight-bold mr-4">Agregar/Modificar un Saldo</span>
						</div>
						<div>
							<a @click="guardarSaldo" id="btnGuardar" data-toggle="tooltip" data-placement="top" data-original-title="Guardar" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
							<i class="fas fa-save "></i>
							</a>
							<a @click="archivarSaldo" data-toggle="tooltip" v-show="showModule" @submit.prevent="onSubmit" data-placement="top" data-original-title="Archivar" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
							<i class="fa fa-archive "></i>
							</a>
							<button type="button" class="close p-2" @click="hide_moda_saldo">
							<i aria-hidden="true" class="ki ki-close"></i>
							</button>
						</div>
						</div>
						<hr>
						<div class="d-flex flex-column flex-column-fluid">
						<div class="d-flex flex-column-fluid">
							<div class="container-fluid">
							<div class="card card-custom">
								<div class="py-2 py-lg-4 subheader-solid" id="kt_subheader">
								</div>
								<div class="card-body">
								<form class="form" id="kt_form">
									<div class="tab-content">
									<div class="tab-pane show active px-7" id="producto_datos_generales" role="tabpanel">
										<div class="my-2">
											<div class="form-group row" v-show="showModule">
											<label class="col-form-label col-3 text-lg-right text-left">Id del Saldo:</label>
											<div class="col-4">
												<input v-model="id_balance" class="form-control form-control-lg form-control-solid" type="text" disabled>
											</div>
											</div>
											<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Monto:</label>
											<div class="col-9">
												<input class="form-control form-control-lg form-control-solid" v-model="ammount" type="text" maxlength="40">
											</div>
											</div>
											<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">ID de Pago:</label>
											<div class="col-9">
												<input class="form-control form-control-lg form-control-solid" v-model="id_Pago" type="text" maxlength="100">
											</div>
											</div>
											<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Estatus:</label>
											<div class="col-9">
												<select v-model="Pago" class="form-control">
												<option value="aprobado">Pagado</option>
												<option value="pendiente">Pendiente</option>
												</select>
											</div>
											</div>
											<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Fecha de Pago:</label>
											<div class="col-4">
												<input class="form-control form-control-lg form-control-solid" v-model="Fecha_Pago" type="date">
											</div>
											</div>
											<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Cuenta:</label>
											<div class="col-9">
												<select v-model="account" class="form-control">
													<option>Bancomer</option>
													<option>Banamex</option>
													<option>Efectivo</option>
													<option>Stripe</option>
													<option>Paypal</option>
													<option>Mercado Pago</option>
												</select>
											</div>
											</div>
											<div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">Lugar de Cobro:</label>
											<div class="col-9">
												<input class="form-control form-control-lg form-control-solid" v-model="paymentPlace" type="text" maxlength="50">
											</div>
											</div>

										</div>
									</div>
									</div>
								</div>
								</form>
							</div>
							</div>
						</div>
						</div>
					</div>
					</div>
				</div>
				<!-- END:Modal -->


			</div>
		</div>
	</div>
</div>