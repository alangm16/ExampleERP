<style type="text/css">
	tr, th{
		cursor: auto !important;
	}
</style>
<script type="text/javascript">
	<?php
		echo "var global_id_tienda = '" . $_REQUEST['id_tienda']. "';";
        echo "var global_id_producto = '" . $_REQUEST['id_producto']. "';";
		echo "var global_fecha_ini = '" . $_REQUEST['fecha_ini']. "';";
		echo "var global_fecha_fin = '" . $_REQUEST['fecha_fin']. "';";
	?>
</script>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content"  style="padding: 0px; position: relative; top: 5px;">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Page Title-->
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
				<!--end::Page Title-->
				<!--begin::subheader separation-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
				<!--end::subheader separation-->
				<span class="text-muted font-weight-bold mr-4">Filtros</span>
				<!--begin::Data range-->
				<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
					<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
					<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
				</a>
				<!--end::Data range-->
				<a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="actualiza_tabla">
					<i class="icon text-dark-50 flaticon-refresh"></i> Filtrar
				</a>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Buttons-->
				<a href="#" class="btn btn-light btn-hover-primary btn-sm btn-icon">
					<i class="flaticon-download-1 text-muted"></i>
				</a>
				<!--end::Buttons-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid" v-cloak>
		<!--begin::Container-->
		<div class="container-fluid"> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="flex-wrap border-0 pt-0 pb-0">
					<div class="card-body p-7">
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label class="font-weight-bold font-size-h6">Producto:</label>
                                <p>{{producto.IDESC}}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="font-weight-bold font-size-h6">Tienda:</label>
                                <p>{{tienda.NOMBRE_TIENDA}}</p>
                            </div>
                        </div>
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-productos" style="margin: 0rem 0 !important;">
							<thead>
								<tr>
									<th>No Ticket</th>
									<th>Cantidad</th>
									<th>Total</th>
									<th>Fecha</th>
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
</div>
