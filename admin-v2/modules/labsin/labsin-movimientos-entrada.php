<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Bitácora de Inventario</h6>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- BEGIN: Filtros de búsqueda -->
            <div class="d-flex align-items-center">
				<div class="ml-5" style="width: 275px;">
					<div class="input-group input-group-sm input-group-solid">
						<input type="text" v-model="busqueda"  v-on:keyup.enter="buscar" id="kt_subheader_search_form" placeholder="Buscar en observaciones" class="form-control">
							<div class="input-group-append">
								<span class="input-group-text">
									<span class="svg-icon">
										<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
											<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
												<rect x="0" y="0" width="24" height="24"></rect>
												<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
												<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
											</g>
										</svg>
									</span>
								</span>
							</div>
					</div>					
				</div>
				<div class="ml-2 btn-group">
					<button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						+ 
						<i class="fas fa-filter icon-sm"></i>
							Filtros
					</button>
					<div class="dropdown-menu dropdown-menu-lg"  @click.stop="" style="min-width: 40vw;">
						<form class="px-8 py-8">
							<div class="row">
								<div class="col-4">
									<div class="form-group">
										<label>Tipo de movimiento</label> <br>
										<select class="form-control form-control-sm form-control-solid" data-var-name="tipo_movimiento" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un tipo" v-select2-appsearch>
											<option value="">Todos los tipos</option>
											<option value="entrada">Entrada</option>
											<option value="salida">Salida</option>
											<option value="ajuste">Ajuste</option>
										</select>
									</div>	
								</div>
								<div class="col-4">
									<div class="form-group">
										<label>ID Producto</label> <br>
										<input type="number" class="form-control form-control-sm" v-model="id_producto" placeholder="ID del producto">
									</div>
								</div>
								<div class="col-4">
									<div class="form-group">
										<label>ID Almacén</label> <br>
										<input type="number" class="form-control form-control-sm" v-model="id_almacen" placeholder="ID del almacén">
									</div>
								</div>
								<div class="dropdown-divider col-12 mb-6"></div>
								<div class="col-4">
									<div class="form-group">
										<label>ID Lote</label> <br>
										<input type="number" class="form-control form-control-sm" v-model="id_lote" placeholder="ID del lote">
									</div>
								</div>
								<div class="col-4">
									<div class="form-group">
										<label>Fecha desde</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_desde">
									</div>
								</div>
								<div class="col-4">
									<div class="form-group">
										<label>Fecha hasta</label> <br>
										<input type="date" class="form-control form-control-sm" v-model="fecha_hasta">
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
			<span class="text-dark-50 font-weight-bold ml-10" id="kt_subheader_total">
				{{total_de_resultados}} resultados
			</span>
			<!-- END: Filtros de búsqueda -->
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom" >
				<div class="card-header flex-wrap border-0 pt-1 pb-0">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-bitacora_inventario">
  <thead>
    <tr>
      <th width="8%">ID</th>
      <th width="12%">Tipo</th>
      <th width="15%">Producto/Almacén/Lote</th>
      <th width="12%" class="text-center">Cantidad</th>
      <th width="15%">Existencias</th>
      <th width="12%">Fecha Movimiento</th>
      <th width="15%">Observaciones</th>
      <th width="11%">Control</th>
    </tr>
  </thead>

  <tbody>
    <template v-if="movimientos.length > 0">
      <tr role="row" class="odd" v-for="mov in movimientos" :key="mov.ID">
        <!-- ID -->
        <td class="text-center"><b>{{ mov.ID }}</b></td>

        <!-- Tipo -->
        <td>
          <span class="badge badge-pill"
                :class="{
                  'badge-success': mov.TIPO_MOVIMIENTO === 'entrada',
                  'badge-danger' : mov.TIPO_MOVIMIENTO === 'salida',
                  'badge-warning': mov.TIPO_MOVIMIENTO === 'ajuste'
                }">
            {{ (mov.TIPO_MOVIMIENTO || '').toUpperCase() }}
          </span>
        </td>

        
        <td>
          <!-- Producto -->
          <div>
            Producto:
            <template v-if="mov.PRODUCTO || mov.SKU">
              <span class="text-dark">
                <b>{{ mov.PRODUCTO}}</b>
              </span>
              <small class="text-muted" v-if="mov.SKU">
                &nbsp;(SKU: {{ mov.SKU }})
              </small>
            </template>
            <template v-else>
              <span class="text-muted"> {{ mov.ID_PRODUCTO }}</span>
            </template>
          </div>

          <!-- Almacén -->
          <div>
            Almacén:
            <template v-if="mov.NOMBRE_ALMACEN">
              <span class="text-dark"><b>{{ mov.NOMBRE_ALMACEN }}</b></span>
            </template>
            <template v-else>
              <span class="text-muted"> {{ mov.ID_ALMACEN }}</span>
            </template>
          </div>

          <!-- Lote -->
          <div>
            Lote:
            <template v-if="mov.CODIGO_LOTE">
              <span class="text-dark"><b>{{ mov.CODIGO_LOTE }}</b></span>
            </template>
            <template v-else>
              <span class="text-muted">{{ mov.ID_LOTE }}</span>
            </template>
          </div>
        </td>

        <!-- Cantidad -->
        <td class="text-center">
          <b class="text-primary">{{ mov.CANTIDAD }}</b>
        </td>

        <!-- Existencias -->
        <td>
          <div>Antes: <span class="text-muted">{{ mov.EXISTENCIAS_ANTES }}</span></div>
          <div>Después: <span class="text-success"><b>{{ mov.EXISTENCIAS_DESPUES }}</b></span></div>
        </td>

        <!-- Fechas -->
        <td>
          <span class="text-muted">{{ format_date(mov.FECHA_MOVIMIENTO) }}</span>
        </td>

        <!-- Observaciones (popover) -->
        <td>
          <span style="font-size:1em; cursor:pointer"
                data-container="body" data-trigger="hover"
                data-toggle="popover" data-placement="left"
                data-html="true" title="Observaciones completas"
                :data-content="mov.OBSERVACIONES || 'Sin observaciones'">
            <label class="overflow-hidden" :class="!mov.OBSERVACIONES ? 'text-muted' : ''">
              {{ mov.OBSERVACIONES ? (mov.OBSERVACIONES.length>50 ? mov.OBSERVACIONES.substring(0,50) + '...' : mov.OBSERVACIONES) : 'Sin observaciones' }}
            </label>
          </span>
        </td>

        <!-- Control -->
        <td>
  <div style="font-size: 12px;">
    <div>
      Movido por:
      <span class="text-muted">
        {{ mov.NOMBRE_USUARIO_MOVIMIENTO || mov.USUARIO_MOVIMIENTO }}
      </span>
    </div>

    <div>
      Creado: <span class="text-muted">{{ format_date(mov.FECHA_CREACION) }}</span>
    </div>
    <div>
      Por: <span class="text-muted">
        {{ mov.NOMBRE_USUARIO_CREACION || mov.USUARIO_CREACION }}
      </span>
    </div>

    <div v-if="mov.FECHA_ACTUALIZACION">
      Actualizado: <span class="text-muted">{{ format_date(mov.FECHA_ACTUALIZACION) }}</span>
    </div>
    <div v-if="mov.FECHA_ACTUALIZACION">
      Por: <span class="text-muted">
        {{ mov.NOMBRE_USUARIO_ACTUALIZACION || mov.USUARIO_ACTUALIZACION }}
      </span>
    </div>
  </div>
</td>

      </tr>
    </template>

    <template v-else>
      <tr>
        <td colspan="8" class="text-center">
          <h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
          <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda</h5>
        </td>
      </tr>
    </template>
  </tbody>
</table>

						<!--end: Datatable-->
						<div v-if="movimientos.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-10">
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid mr-6 my-auto ml-1" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
							        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-back icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
							        </a>
							        <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
							        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	Siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-next icon-xs"></i>
							        </a>
							    </div>
							</div>
							<!--end:: Pagination-->
						</div>
					</div>
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>

<?= 
// Búsqueda
	$_REQUEST['q'] ? '
	<script>var global_busqueda = "'.$_REQUEST['q'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?= 
// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>