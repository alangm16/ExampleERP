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
<?php
	$fiveDaysBefore = date("d/m/Y", mktime(0, 0, 0, date("m"), date("d")-5, date("Y")));
    $currentDay = date("d/m/Y");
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
                Reservaciones con status "no-shown"  </h5>
                <!--end::Title-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
            	<!--begin::Dropdown-->
            	<button type="button" id="export_excel" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
            			<i class="fas fa-download"></i>
            	</button>
            	<!--end::Dropdown-->
            	
            	<!--end::Actions-->
            </div>
			<!--end::Toolbar-->
        </div>
    </div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-10 px-md-15">
					<!--begin: Datatable-->
                    <div class="row mb-8 align-middle">
                        <div class="col-lg-4 mb-lg-0 mb-6">
                            <label>Rango de fechas:</label>
                            <div class="input-daterange input-group" id="rango_fechas">
                                <input class="form-control datatable-input" placeholder="Desde" autocomplete="off" id="filtros.start" value="<?= $fiveDaysBefore ?>" />
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-ellipsis-h"></i>
                                    </span>
                                </div>
                                <input class="form-control datatable-input" placeholder="Hasta" autocomplete="off" id="filtros.end" value="<?= $currentDay ?>" />
                            </div>
                        </div>
                        
                        <div class="col-lg-3 align-self-end">
                            <button class="btn btn-primary btn-primary--icon" @click="filtrar">
                                    <i class="la la-search"></i> Buscar
                            </button>&nbsp;&nbsp;
                            <button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtrado">
                                    <i class="la la-close"></i> Resetear
                            </button>
                        </div>
                    </div>

					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-show">
						<thead>
							<tr>
								
                                <th>ID</th>
                                <th>ID_CLIENTE</th>
                                <th>STATUS</th>
                                <th>ZONA</th>
                                <th>TOTAL</th>
                                <th>NOMBRE</th>
                                <th>EMAIL</th>
                                <th>TELEFONO</th>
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
</div>