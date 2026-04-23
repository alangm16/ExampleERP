<style>
    span.dtr-data {
        display: block;
        width: 100%;
        white-space: normal;
    },
    .dataTables_wrapper .dataTable th, .dataTables_wrapper .dataTable td {
        vertical-align: top
    }
</style>
<?php
$day = date('w');
$week_start = date('d/m/Y', strtotime('-'.($day-1).' days'));
$week_end = date('d/m/Y', strtotime('+'.(7-$day).' days'));
?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Details-->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <!--begin::Title-->
            <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                <i class="far fa-caret-square-left"></i>
            </a>
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                Reportes
            </h5>
            <!--end::Title-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
            <span class="text-muted font-weight-bold mr-4"></span>
        </div>
        <!--end::Details-->
        <!--begin::Toolbar-->
        <div class="d-flex align-items-center">
           <!--begin::Dropdown-->
           <!-- <button type="button" id="export_excel" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
             <i class="fas fa-download"></i>
         </button> -->
        </div>
        <!--end::Toolbar-->
    </div>
</div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
                <div class="card-header">
                    <h3 class="card-title">Semanales</h3>
                </div>
				<div class="card-body pt-md-10 px-md-15">
                    <!--begin: Search Form-->
                    <form class="">
                        <div class="row mb-8 align-middle">
                            <div class="col-lg-4 mb-lg-0 mb-6">
                                <label>Rango de fechas:</label>
                                <div class="input-daterange input-group" id="rango_fechas">
                                    <input type="text" class="form-control datatable-input" id="fecha_inicial" placeholder="Desde" autocomplete="off" value="<?=$week_start?>" />
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-ellipsis-h"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control datatable-input" id="fecha_final" placeholder="Hasta" autocomplete="off" value="<?=$week_end?>" />
                                </div>
                            </div>
                            <div class="col-lg-4 align-self-end">
                                <button class="btn btn-primary btn-primary--icon" @click="actualizar_tabla_reportes_semanales">
                                    <span>
                                        <i class="la la-search"></i>
                                        <span>Buscar</span>
                                    </span>
                                </button>&#160;&#160;
                                <button class="btn btn-secondary btn-secondary--icon d-none" @click="resetear_filtros">
                                    <span>
                                        <i class="la la-close"></i>
                                        <span>Resetear</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </form>
                    <!--begin: Datatable-->
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-reportes-semanales">
						<thead>
							<tr>
                                <th>Código</th>
                                <th>Semana</th>
                                <th>Acciones</th>
							</tr>
						</thead>
					</table>
					<!--end: Datatable-->
				</div>			
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid mt-5">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak> 
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-header">
                    <h3 class="card-title">Diarios</h3>
                </div>
                <div class="card-body pt-md-10 px-md-15">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-reportes-diarios-completos">
                        <thead>
                            <tr>
                                <th>Proyecto</th>
                                <th>Fecha de actividad</th>
                                <th>Fecha Inicio y Fin de Proyecto</th>
                                <th>Parque</th>
                                <th>Servicio</th>
                                <th>Equipo de trabajo</th>
                                <th>Tipo aerogenerador</th>
                                <th>Técnicos</th>
                                <th>Actividades</th>
                            </tr>
                        </thead>
                    </table>
                    <!--end: Datatable-->
                </div>          
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
    <!-- Modal-->
    <div class="modal fade" id="modal-reportes-diarios" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-reportes-diarios-label">
                        Reportes diarios
                        <span class="text-muted" v-if="filtros_fechas.fi && filtros_fechas.ff">De {{formatear_fecha(filtros_fechas.fi) + ' a ' + formatear_fecha(filtros_fechas.ff)}}</span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-hover table-head-custom table-checkable collapsed display nowrap" id="datatable-reportes-diarios">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Equipo de <br> trabajo</th>
                                <th>WTG</th>
                                <th>Técnicos</th>
                                <th>Actividades</th>
                                <th>Hrs en el día</th>
                                <th>Hrs trabajadas</th>
                                <th>Hrs stand by</th>
                                <th>Total hrs trabajadas</th>
                                <th>Total hrs stand by</th>
                            </tr> 
                        </thead>
                    </table>
                    <!--end: Datatable-->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>