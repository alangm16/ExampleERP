<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<style>
	.container_length {
  	display: flex;
  	flex-direction: row; 
  	align-items: center; 
  	justify-content: space-between; 
}

.container_length h6 {
  margin: 0;
  line-height: 1; 
}
</style>
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" id="vue-search">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Filtrado de reservaciones</h5>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center"> 
				<div class="ml-2">
					<select  @click="" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" id="filtro_zona" data-var-name="zona_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una zona" v-select2-appsearch >
						<option disabled="disabled" value="null" hidden> Zonas </option>
						<option :value="null"> Todas </option>
						<option v-for="zona in lista_zona" :value="zona">{{zona == "Mini-golf" ? "Minigolf" : zona}}</option>
					</select>
				</div>
				<div class="ml-2">
					<select  @click="" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" id="filtro_procedencia" data-var-name="procedencia_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una procedencia" v-select2-appsearch >
						<option disabled="disabled" value="null" hidden> Procedencias </option>
						<option :value="null"> Todas </option>
						<option value="Range" > Range</option>
						<option value="Sitio Web" > Sitio Web</option>
					</select>
				</div>
				<div class="ml-2">
					<select  @click="" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" id="filtro_pago" data-var-name="pago_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un tipo de pago" v-select2-appsearch >
						<option disabled="disabled" value="null" hidden> Tipos de pago </option>
						<option :value="null"> Todos </option>
						<option value="efectivo" > Efectivo </option>
						<option value="tarjeta" > Tarjeta </option>
						<option value="cortesia" >  Cortesia </option>
						<option value="otro" >  Otro </option>
					</select>
				</div>
				<div class="ml-2 btn-group">
					<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						+ 
						<i class="fas fa-filter icon-sm"></i>
						Fechas
					</button>
					<div class="dropdown-menu dropdown-menu-lg"  style="min-width: 35vw;">
						<form class="px-8 py-8">
							<div class="row">
								<div class="col-6">
									<div class="form-group">
										<label>A partir de la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_inicial">
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Hasta la fecha ...</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_final">
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="ml-2" style="width: 7%">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<div class="ml-10 container_length">
				<h6> Total </h6>
				<div class="btn btn-light-primary font-weight-bold ml-3">{{ shared.data.arrayLength }}</div>
			</div>
			
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
				<i class="fas fa-download"></i>
			</a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content-prc" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid" >
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-6 pb-0">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-pagos">
							<thead>
								<tr>
									<th>FECHA</th>
									<th>ZONA</th>
									<th>TOTAL</th>
									<th>NOMBRE</th>
									<th>PROCEDENCIA</th>
									<th>PAGO</th>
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