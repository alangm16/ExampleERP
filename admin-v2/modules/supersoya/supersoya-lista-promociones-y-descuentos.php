<style>
	table td,
	table th {
		padding: 10px !important;
	}
</style>
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Lista de promociones y descuentos</h5>
			<div class="ml-2">
				<select @change="buscar_estatus_seleccionado()" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" v-model="estatus_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un estatus">
					<option v-for="status in listaEstatus" :key="status.id">{{status.value}}</option>
				</select>
			</div>
			<div class="ml-2">
				<select @change="buscar_nombre_seleccionado()" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" v-model="nombre_seleccionado" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un nombre">
					<option v-for="name in ListaNombre" :key="name.id">{{name.value}}</option>
				</select>
			</div>
		</div>
		<!--end::Info-->
	</div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 30px; position: relative; top: 15px; align-items: center;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0">
					<div class="card-body">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-promociones">
							<thead>
								<tr>
									<th class="text-center">Nombre y Descripción</th>
									<th class="text-center">Estatus</th>
									<th class="text-center">Fechas</th>
									<th class="text-center">Cantidad Permitida</th>
									<th class="text-center">Días que se aplica</th>
									<th class="text-center">Producto</th>
									<th class="text-center">Sucursales</th> 
									<th class="text-center">Opciones</th>
								</tr>
							</thead>
							<tbody>
								<tr v-for="promocion in data" :key="promocion.ID">
									<td>{{ promocion.TIPO_DESC }}</td>
									<td class="text-center w-auto h-auto">{{ promocion.DESCRIPCION }}</td>
									<td class="text-center">{{ promocion.FECHA_INICIO }}</td>
									<td class="text-center min-w-100 h-auto">{{ promocion.FECHA_FIN }}</td>
									<td class="text-center">{{ promocion.FECHA_FIN }}</td>
									<td class="text-center">{{ promocion.CANTIDAD_PERMITIDA }}</td>
									<td class="text-center">{{ promocion.DIAS }}</td>
									<td class="text-center">{{ promocion.IDESC }}</td>
									<td class="text-center">{{ promocion.TRAZON }}</td>

									<td></td> <!-- Espacio para el dropdown -->

								</tr>
							</tbody>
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