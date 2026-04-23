<!--begin::Page Vendors Styles(used by this page)-->
<?php
	$currentDay = date("d/m/Y", mktime(0, 0, 0, date("m"), date("d")-5, date("Y")));
    $fiveDaysBefore = date("d/m/Y");
?>
<style>
	.dataTables_length{
		display: none;
	}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
			</a>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Corte diario</h5>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<!--begin::Actions-->
			<!--begin::Dropdown-->
			<div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar">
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
			<!--end::Dropdown-->
			<a class="btn btn-success btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top"  v-on:click="show_modal_nuevo_corte('insertar');" data-original-title="Añadir corte">
				<i class="far fa-plus-square"></i>
			</a>
			<!--end::Actions-->
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-15 px-md-18">
					<!--begin: Search Form-->
					<form class="">
						<div class="row mb-8 align-middle">
							<div class="col-lg-4 mb-lg-0 mb-6">
								<label>Rango de fechas:</label>
								<div class="input-daterange input-group" id="rango_fechas">
									<input type="text" class="form-control datatable-input" name="fecha_inicial" placeholder="Desde" autocomplete="off" value="<?= $currentDay ?>" />
									<div class="input-group-append">
										<span class="input-group-text">
											<i class="la la-ellipsis-h"></i>
										</span>
									</div>
									<input type="text" class="form-control datatable-input" name="fecha_final" placeholder="Hasta" autocomplete="off" value="<?= $fiveDaysBefore ?>"/>
								</div>
							</div>
							<div class="col-lg-3 mb-lg-0 mb-3">
								<label>Usuario:</label>
								<select class="form-control custom-select" id="select_usuarios" v-model="vendedor" style="width:90%">
								<option value="" >Todos</option>
								<option v-for="usu in usuarios_cortes" :value=usu.ID >{{usu.NOMBRE}}</option>
							</select>
							</div>
							<div class="col-lg-4 align-self-end">
								<button class="btn btn-primary btn-primary--icon" @click="obtener_ventas_filtros">
									<span>
										<i class="la la-search"></i>
										<span>Buscar</span>
									</span>
								</button>&#160;&#160;
								<button class="btn btn-secondary btn-secondary--icon" @click="resetear_filtros">
									<span>
										<i class="la la-close"></i>
										<span>Quitar Filtros</span>
									</span>
								</button>
							</div>
						</div>
					</form>
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-cortes">
							<thead>
								<tr>
									<th>ID</th>
									<th>Fecha</th>
									<th>Vendedor</th>
									<th>Fondo final</th>
									<th>Ventas totales</th>
									<th>Acciones</th>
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
	<!--end::Entry-->
		<div class="modal fade" id="modal-nuevo-corte" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-corte-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-corte-label">Agregar / Editar corte</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Fecha</label>
						<div class="col-9">
							<input disabled v-model="fecha" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Vendedor</label>
						<div class="col-9">
							<select  class="form-control form-control-lg form-control-solid" v-model="vendedor"  @change="ventas_por_pago()" name="vendedor" >
								<option disabled :value="''">Elige un vendedor</option>
								<option v-for="user in usuarios" :value=user.ID >{{user.NOMBRE}}</option>
							</select>
							<label v-if="vendedor!='' & ventas==''" class="text-dark font-weight-light mb-1 text-lg-center text-center ">Este vendedor no cuenta con ventas este día.</label>
						</div>
						
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Fondo inicial</label>
						<div class="col-9">
							<input  v-model="fondo_inicial" v-on:blur="obtener_fondo_final()" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Ventas efectivo</label>
						<div class="col-9">
							<input disabled v-model="ventas_efectivo" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Ventas en terminal</label>
						<div class="col-9">
							<input disabled v-model="ventas_terminal" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Transferencias</label>
						<div class="col-9">
							<input disabled v-model="transferencias" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Gastos</label>
						<div class="col-9">
							<input  v-model="gastos" v-on:blur="obtener_fondo_final()" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Propinas en terminal</label>
						<div class="col-9">
							<input  v-on:blur="obtener_fondo_final()" v-model="propinas" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Retiros</label>
						<div class="col-9">
							<input  v-model="retiros" v-on:blur="obtener_fondo_final()" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Fondo final</label>
						<div class="col-9">
							<input  disabled v-model="fondo_final" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
					<div class="form-group row">
						<label class="col-form-label col-3 text-lg-right text-left">Ventas totales</label>
						<div class="col-9">
							<input disabled v-model="ventas" class="form-control form-control-lg form-control-solid" type="text">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn grey btn-secondary" @click="limpiar_campos()" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" @click="guardar_corte_diario()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
</div>