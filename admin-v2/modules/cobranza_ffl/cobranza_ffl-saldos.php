<style>
    span.dtr-data {
        display: block;
        width: 100%;
        white-space: normal;
    }
    .dataTables_wrapper .dataTable th, .dataTables_wrapper .dataTable td {
        vertical-align: top
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px; width: 100%;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                <div class="d-flex align-items-center flex-wrap mr-2">
                    <a onclick="history.back()" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                        <i class="far fa-caret-square-left"></i>
                    </a>
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                        Saldos
                    </h5>
                    <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                    <span class="text-muted font-weight-bold mr-4">Visualiza cuentas por usuario y curso</span>
                </div>

                <div class="d-flex align-items-center">
                    <!-- <a @click="show_modal_agregar_saldo()" data-toggle="tooltip" data-placement="top" data-original-title="Agregar Saldo" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
                        <i class="fa fa-plus-square " aria-hidden="true"></i>
                    </a> -->
                    <button type="button" id="export_excel" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
                        <i class="fas fa-download "></i>
                    </button>
                </div>
            </div>
    </div>

	<div class="d-flex flex-column-fluid" style="width:100%">
		<div class="px-15" v-cloak  style="width: 100% !important;" > 
			<div class="card card-custom pb-5" style="width:100%">
				<div class="card-header card-header-tabs-line nav-tabs-line-3x" style="width:100%">        
					<div class="card-toolbar" style="width:100%;">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="flaticon2-warning"></i>
									</span>
									<span class="nav-text font-size-lg">Deuda</span>
								</a>
							</li>

							<li class="nav-item mr-3">
								<a class="nav-link" href="?view=cobranza_ffl-saldado&menu=cobranza_ffl-saldado">
									<span class="nav-icon">
										<i class="flaticon2-check-mark"></i>
									</span>
									<span class="nav-text font-size-lg">Saldado</span>
								</a>
							</li>

							<li class="nav-item mr-3">
								<a class="nav-link" href="?view=cobranza_ffl-adelanto&menu=cobranza_ffl-adelanto">
									<span class="nav-icon">
										<i class="flaticon2-fast-next"></i>
									</span>
									<span class="nav-text font-size-lg">Adelanto</span>
								</a>
							</li>
						</ul>
					</div>
				</div>

				<div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px;">
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap space" id="datatable-saldos" width="100%">
						<thead>
							<tr>
								<th>ID</th>
								<th>Usuario</th>
								<th>Email</th>
								<th>Curso</th> <!-- cursos en línea y webinars -->
                                <th>Saldo</th>
                                <th>Estatus</th>
                                <th>Plazos</th>
                                <th>Beca/Descuento</th>
                                <th>Cantidad</th>
                                <th>Fecha de Registro</th>
                                <th>Acciones</th>
							</tr>
						</thead>
					</table>
				</div>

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
                                        <div class="col-12">
                                            <div class="form-group row">
												<label class="col-xl-2 col-lg-2 col-form-label text-right">Webinar</label>
												<div class="col-lg-10 col-xl-10">
												<select  class="form-control form-control-solid" v-model="webinar"  @change="obtener_fechas()" name="webinar" >
													<option v-for="cur in curso" :value=cur.ID >{{cur.NOMBRE}}</option>
												</select>
												</div>
											</div>
											<div class="form-group row" >
												<label class="col-xl-2 col-lg-2 col-form-label text-right">Fecha</label>
												<div class="col-lg-10 col-xl-10">
												<select :disabled="fechas.length === 0 && webinar" class="form-control form-control-solid"  v-model="fecha"  name="fecha" @change="obtener_precio()" >
												<option v-for="fec in fechas" :value=fec.ID  >{{fec.FECHA_INICIO}}</option>
												</select>
												    <span v-if="fechas.length === 0 && webinar" class="text-warning">Sin fechas disponibles</span>		
												</div>
											</div>
											<div class="form-group row">
												<label class="col-xl-2 col-lg-2 col-form-label text-right">Usuario</label>
                                                <div class="col-lg-10 col-xl-10">
                                                    <select v-model="sel_usuario" class="form-control" id="select_dia_pedido">
                                                        <option data-tokens="helena" v-for="usu in usuarios" :value="usu.ID" >{{usu.USUARIO}}</option>
                                                    </select>
                                                </div>
											</div>
											<div class="form-group row">
                                                <label class="col-xl-2 col-lg-2 col-form-label text-right">Saldo Total</label>
                                                <div class="col-lg-10 col-xl-10">
                                                    <input class="form-control form-control-solid" type="text">
                                                </div>
                                            </div>
											<div class="form-group row">
                                                <label class="col-xl-2 col-lg-2 col-form-label text-right">Tipo de Descuento</label>
                                                <div class="col-lg-10 col-xl-10">
                                                    <select class="form-control" >
														<option value="" >Ninguno</option>
                                                        <option value="beca" >Beca</option>
                                                        <option value="descuento" >Descuento</option>
                                                    </select>
                                                </div>
                                            </div>
											<div class="form-group row">
                                                <label class="col-xl-2 col-lg-2 col-form-label text-right">Descuento</label>
                                                <div class="col-lg-10 col-xl-10">
                                                    <input class="form-control form-control-solid" type="text">
                                                </div>
                                            </div>
											<div class="form-group row">
                                                <label class="col-xl-2 col-lg-2 col-form-label text-right">Plazos</label>
                                                <div class="col-lg-10 col-xl-10">
                                                    <select class="form-control">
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
								</form>
							</div>
							</div>
						</div>
						</div>
					</div>
					</div>
				</div>			
			</div>
		</div>
	</div>
</div>

<script>
$(function() {
    $('.selectpicker').selectpicker();
  });
</script> 