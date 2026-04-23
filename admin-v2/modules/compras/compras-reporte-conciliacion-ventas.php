<style>
	.modal div.dataTables_wrapper div.dataTables_filter input {
    	width: auto !important;
	}
	.label.label-inline.label-lg {
		height: auto;
		padding: 0.3rem 0.75rem;
	}
</style>
<?= $_REQUEST['id_orden'] ? '<script>var id_orden = '.$_REQUEST['id_orden'].'</script>' : '<script>var id_orden = null </script>'?>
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
					Reporte de conciliación compras-ventas
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">
						{{orden.NOMBRE}} 
						<span class="label label-primary label-md label-inline font-weight-bolder ml-2">{{orden.STATUS}}</span>
					</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<div class="align-items-center mr-3" id="acciones-en-lote" style="display: none;">
					<a class="btn btn-primary btn-sm" v-on:click="marcar_pagados_en_lote">
						Marcar como pagados
					</a>
					<p class="mb-0 ml-2">
						<strong>Total: </strong> <span id="total"></span>
					</p>
				</div>
				<!--begin::Dropdown-->
				<div class="dropdown dropdown-inline" data-toggle="tooltip" data-placement="top" data-original-title="Exportar ordenes">
					<button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fas fa-download"></i>
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item">
								<a href="#" id="export_pdf" class="navi-link">
									<span class="navi-icon">
										<i class="far fa-file-pdf"></i>
									</span>
									<span class="navi-text">PDF</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" id="export_excel" class="navi-link">
									<span class="navi-icon">
										<i class="far fa-file-excel"></i>
									</span>
									<span class="navi-text">Excel</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-10 px-md-15">
					<div class="row form-group">
						<div class="col-md-4">
							<strong>
								Productos sin estatus:
							</strong>
							<span>{{cifras.PRODUCTOS_SIN_ESTATUS}}</span>
						</div>
						<div class="col-md-4 text-center">
							<strong>
								Productos vendidos:
							</strong>
							{{cifras.PRODUCTOS_VENDIDOS}}
						</div>
						<div class="col-md-4 text-right">
							<strong>
								Total productos pagados:
							</strong>
							{{cifras.TOTAL_PRODUCTOS_VENTIDOS}}
						</div>
					</div>
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-productos-by-orden">
						<thead>
							<tr>
								<th></th>
								<th>Producto</th>
								<th>Cantidad</th>
								<th>Almacén</th>
								<th>Adquisición</th>
								<th>Tipo/valor costo</th>
								<th>Recibido (Fecha)</th>
								<th></th>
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
	<!-- Modal-->
	<div class="modal fade" id="modal-ventas-by-proyecto" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-ventas-by-proyecto-label">
						Historial de ventas
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-12">
							<div class="d-flex justify-content-between pb-6">
								<div class="d-flex flex-column flex-root">
									<span class="font-weight-bolder mb-2">Producto</span>
									<span class="opacity-70">{{producto.NOMBRE}} <br> {{producto.SKU}}</span>
								</div>
								<div class="d-flex flex-column flex-root align-items-center">
									<span class="font-weight-bolder mb-2">Cantidad.</span>
									<span class="opacity-70">{{producto.CANTIDAD}}</span>
								</div>
								<div class="d-flex flex-column flex-root align-items-center">
									<span class="font-weight-bolder mb-2">Adquisición.</span>
									<span class="opacity-70">{{producto.ADQUISICION}}</span>
								</div>
								<div class="d-flex flex-column flex-root align-items-center">
									<span class="font-weight-bolder mb-2">Tipo costo/Valor de costo</span>
									<span class="opacity-70">{{producto.TIPO_COSTO}}/{{producto.VAL_COSTO}}</span>
								</div>
							</div>
							<div class="d-flex justify-content-start pb-6">
								<div class="d-flex flex-column flex-root align-items-start">
									<span class="font-weight-bolder mb-2">Este producto fue recibido el</span>
									<span class="opacity-70">{{formatear_fecha}}</span>
								</div>
							</div>
						</div>
					</div>
					<!--begin: Datatable-->
                    <table class="table table-separate table-hover table-head-custom table-checkable collapsed" id="datatable-ventas-de-producto" width="100%">
                        <thead>
                            <tr>
                                <th>VENTA</th>
                                <th>CANTIDAD</th>
                                <th>FECHA</th>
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