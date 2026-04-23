<!-- Subheader -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Reporte de Compras</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" class="form-control" v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()" placeholder="Buscar por Nombre y ISBN">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>

                <div class="ml-2 btn-group">
                    <button class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-filter icon-sm"></i>
                            Filtros
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg"  @click.stop="" style="min-width: 35vw;">
                        <form class="px-8 py-8">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Elige un código de remisión</label> <br>
                                        <select id="selectRemision" class="form-control form-control-sm form-control-solid"
                                                data-var-name="remision"
                                                v-select2-appsearch>
                                            <option :value="null">Todos los códigos de remisión</option>
                                            <option v-for="remision in lista_remisiones" :value="remision.ID">{{ remision.CODIGO_INTERNO }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Elige un almacén</label> <br>
                                        <select id="selectAlmacen" class="form-control form-control-sm form-control-solid"
                                                data-var-name="almacen"
                                                v-select2-appsearch>
                                            <option :value="null">Todos los almacenes</option>
                                            <option v-for="almacen in todos_almacenes" :value="almacen.ID">{{ almacen.NOMBRE_ALMACEN }} ({{ almacen.CLAVE }})</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Elige un proveedor</label> <br>
                                        <select id="selectProveedor" class="form-control form-control-sm form-control-solid"
                                                data-var-name="proveedor"
                                                v-select2-appsearch>
                                            <option :value="null">Todos los proveedores</option>
                                            <option v-for="proveedor in lista_proveedores" :value="proveedor.ID">{{ proveedor.NOMBRE }} ({{ proveedor.CLAVE }})</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Elige un estatus</label> <br>
                                        <select id="selectEstatus" class="form-control form-control-sm form-control-solid"
                                                data-var-name="estatus"
                                                v-select2-appsearch>
                                            <option :value="null">Todos los estatus</option>
                                            <option v-for="estatus in lista_estatus" :value="estatus.ID">{{ estatus.NOMBRE }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
				</div>
                <a class="btn btn-light-primary btn-sm btn-hover-bg-default mx-3 font-weight-bold" @click="ejecutar_busqueda()" data-toggle="tooltip" data-placement="top" data-original-title="Filtra los resultados con los parámetros seleccionados"> Buscar </a>
            </div>
            <span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
        </div>
        <!-- End of Info -->
        <!-- Start of Toolbar -->
        <div class="d-flex align-items-center">
            <a @click="descargar_reporte()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar en Excel"> <i class="fas fa-download icon-sm"></i> Exportar</a>
        </div>
    </div>
</div>

<!-- Content -->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
    <div class="container-fluid" v-cloak>
        <div class="card card-custom card-body">
            <div class="table-responsive">
                <!-- Start of Table Content -->
                <table class="table table-head-custom" id="datatable-compras">
                    <thead>
                        <tr>
                            <!-- Generar los encabezados de las columnas de forma dinámica -->
                            <th v-for="(col, index) in columnas" :key="index">{{ col.nombre }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Si hay compras disponibles, generar filas -->
                        <template v-if="compras.length > 0">
                            <tr v-for="(compra, index) in compras" :key="index">
                                <!-- Generar las celdas de forma dinámica para cada fila -->
                                <td v-for="(col, index) in columnas" :key="index" v-html="obtenerValor(compra, col.campo)" :style="{ width: col.ancho }">
                                </td>
                            </tr>
                        </template>

                        <!-- Si no hay datos, mostrar un mensaje -->
                        <template v-else>
                            <tr>
                                <td colspan="11" class="text-center">
                                    <h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
                                    <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda.</h5>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <!-- End of Table Content -->

                <!-- Start of Pagination -->
                <div class="col-12">
                    <!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3"  style="width: 110px;">
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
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
        <!-- Tabla oculta para generar el excel del inventario -->
        <div style="display: none!important;">
            <table class="table" id="tabla-reportes" :data-cols-width="anchoColumnas" >
                <thead class="thead">
                    <tr>
                        <th class="now-wrap-th text-center" scope="col" data-a-h="center" data-a-wrap="true" v-for="(col, index) in columnas" :key="index">{{ col.nombre }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(compra, index) in reportes" :key="index">
                        <td v-for="(col, index) in columnas" :key="index">
                            {{ obtenerValor(compra, col.campo) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- Termina tabla oculta para generar el excel del inventario -->
    </div>
    <!-- Formulario para enviar por método más seguro que permalink el id de la orden de entrada a cargar -->
	<form id="form-operaciones-externas" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_proveedor" name="id_proveedor" value="">
	</form>
	<!-- Fin form -->
</div>