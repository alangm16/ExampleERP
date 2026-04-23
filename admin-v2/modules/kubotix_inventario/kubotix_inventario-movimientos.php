<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark mt-2 mb-2 mr-5">Bitácora de movimientos</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="ml-5" style="width: 211px;">
                <div class="input-group input-group-sm input-group-solid">
                    <input id="busqueda" v-on:keyup.enter="buscar()" v-model="busqueda" type="text"
                        placeholder="Buscar por producto" class="form-control" data-toggle="tooltip"
                        data-placement="top">
                </div>
            </div>

			<div class="ml-2" style="width: 170px;">
                <select v-model="movimiento" id="movimiento" class="ml-2 form-control form-control-sm form-control-solid h-25" data-toggle="tooltip" data-placement="top" >
                    <option value="" selected>Filtro por movimiento</option>
                    <option v-for="m in tipo_movimientos" >{{ m.TIPO_MOVIMIENTO }}</option>
                </select>
            </div>

			<div class="ml-7 btn-group">
                <button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    + 
                    <i class="fas fa-filter icon-sm"></i>
                        Filtros
                </button>
                <div class="dropdown-menu dropdown-menu-lg"  @click.stop="" style="min-width: 35vw;">
                    <form class="px-8 py-8">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>A partir de fecha ...</label> <br>
                                    <input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_inicial">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label>Hasta la fecha ...</label> <br>
                                    <input type="date" class="form-control form-control-sm form-control-solid" v-model="fecha_final">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="ml-2" style="width: 4.9%">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top"> Buscar</a>
			</div>

			<span class="text-dark-50 font-weight-bold ml-15" id="kt_subheader_total">
				{{total_de_resultados}} resultados
			</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->

		<!--end::Toolbar-->
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-movimientos">
							<thead>
								<tr>
									<!-- <th>ID</th> -->
									<th style="width: 8%;">Movimiento</th>
									<th style="width: 20%;">Producto</th>
									<th style="width: 15%;">Existencias</th>
									<th style="width: 10%;">Descripción</th>
									<th style="width: 10%;">Usuario y fecha</th>
								</tr>
							</thead>
							<tbody>
								<template v-if = "movimientos.length > 0">
									<tr v-for="m in movimientos" role="row" class="odd">
										<!-- <td class="dtr-control" tabindex="0" style="">
											{{m.ID}}
										</td> -->
										<td>{{m.TIPO_MOVIMIENTO}}</td>
										<td>
											{{m.NOMBRE_PRODUCTO}}
											<div class="font-weight-bold text-muted">
												Almacén: {{m.NOMBRE_ALMACEN}}
											</div>
											<div class="font-weight-bold text-muted">
												SKU: {{m.SKU_PRODUCTO}}
											</div>
										</td>
										<td>
											<div class="font-weight-bold text-muted">
												Existencias antes: {{m.EXISTENCIA_ANTERIOR}}
											</div>
											<div class="font-weight-bold text-muted">
												Movimiento: {{m.CANTIDAD}}
											</div>
											<div class="font-weight-bold">
												Existencias después: {{m.EXISTENCIA_NUEVA}}
											</div>
										</td>
										<td>
											<div class="label label-inline label-light-default font-weight-bold"  style="font-size: 1em; cursor: pointer" data-container="body" data-trigger="hover" data-toggle="popover" data-placement="right" data-html="true" title="Comentarios" :data-content="m.COMENTARIOS ? m.COMENTARIOS : 'Sin comentarios'">
												<label style="font-size: 10.4 px; text-align: center;" class="overflow-hidden" :class="m.COMENTARIOS == 'Sin comentarios'? 'text-muted' : '' "> 
													Comentario <b v-if="m.COMENTARIOS != 'Sin comentarios'"> </b> 
												</label>	
											</div>
											<br>
											<br>
											<div class="label label-inline label-light-default font-weight-bold" style="font-size: 1em; cursor: pointer" data-container="body" data-trigger="hover" data-toggle="popover" data-placement="right" data-html="true" title="Resumen" :data-content="m.RESUMEN ? m.RESUMEN : 'Sin resumen'">
												<label style="font-size: 10.4 px; text-align: center;" class="overflow-hidden" :class="m.RESUMEN == 'Sin resumen' ? 'text-muted' : '' ">
													Resumen <b v-if="m.RESUMEN != 'Sin resumen'"> </b>
												</label>
											</div>
										</td>
										<td>
											<div class="font-weight-bold">
												{{m.FECHA_MOVIMIENTO}}
											</div>
											<div class="font-weight-bold text-muted">
												{{m.NOMBRE_USUARIO_MOVIMIENTO}}
											</div>	
										</td>
									</tr>

								</template>
								<!--Mensaje de advertencia-->
								<template v-else>
                           			 <tr>
                               			<td colspan="14" class="text-center">
                                    		<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                    		<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros</h5>
                                		</td>
                            		</tr>
                        		</template>

							</tbody>
						</table>
						<!--end: Datatable-->
						<div  class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
								<div class="ml-2 my-auto">
                                   Ver
                           		</div>
							    <!--Select de registro visibles por página en la tabla-->
								<div class="mr-6 my-auto ml-3" style="width: 110px;">
                                	<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top">
                                    <option v-for="(item, index) in  cantidades_registros" :value="item">{{ item }} registros</option>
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
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "'.$_REQUEST['b'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?= 
// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>