<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Duplicar usuarios BUZZ</h5>
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
	<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container" v-cloak> 
				<!--begin::Card-->
				<div class="card card-custom">
					<div class="card-header flex-wrap border-0 pt-6 pb-0">
						<div class="card-body">
							<!--begin: Datatable-->
							<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-productos">
								<thead>
									<tr>
										<th>Nombre</th>
										<th>Email</th>
										<th>Permalink</th>
										<th>Hashtag</th>
										<th>Duplicar</th>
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