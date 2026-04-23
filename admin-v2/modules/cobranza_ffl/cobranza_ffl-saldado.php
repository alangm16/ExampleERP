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
                                <a class="nav-link " href="?view=cobranza_ffl-saldos&menu=cobranza_ffl-saldos">
                                    <span class="nav-icon">
                                        <i class="flaticon2-warning"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Deuda</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link active"  href="#">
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

				<div class="card-body pt-md-10 px-md-15">
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-saldos" width="100%">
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
			</div>
		</div>
	</div>
</div>