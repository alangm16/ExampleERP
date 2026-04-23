<div id="vue-content">
<span>
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Entregas: {{info_alumno[0].NOMBRE}}</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <div class="d-flex align-items-center">
				</div>				
            </div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
</span>

<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-equipos">
							<thead>
								<tr>
									<th>ID</th>																	
									<th class="text-center">Clase</th>
									<th class="text-center">Módulo</th>																			
									<th class="text-center">Fecha</th>	
									<th class="text-center">Status</th>												
									<th class="text-center">Acciones</th>									
								</tr>
							</thead>
							<tbody>
								<template v-if="alumnos.length > 0">
									<tr v-for="e in alumnos" :key="e.ID_CLASE" role="row" class="odd">                                                                                
										<td class="dtr-control" tabindex="0">{{e.ID_CLASE}}</td>        
										<td style="min-width: 230px; max-width: 230px;">{{e.CLASE}}</td>                                
										<td style="min-width: 230px; max-width: 230px;">{{e.MODULO}}</td>
										<td style="min-width: 230px; max-width: 230px;">{{e.FECHA_CREACION}}</td>     
										<td style="">
											<span v-if="e.STATUS == 'APROBADA'" class="badge rounded-pill bg-light-success text-success font-size-sm">Aprobada</span>
                                        	<span v-if="e.STATUS == 'PENDIENTE'" class="badge rounded-pill bg-light-warning text-warning font-size-sm">Pendiente</span> 
											<span v-if="e.STATUS == 'RECHAZADA'" class="badge rounded-pill bg-light-danger text-danger font-size-sm">Rechazada</span> 
                                        </td>		
										<!-- <td style="">
											<span v-if="e.APROBADA" class="badge rounded-pill bg-light-success text-success font-size-sm">Aprobada</span>
                                        	<span v-if="!e.APROBADA" class="badge rounded-pill bg-light-danger text-warning font-size-sm">Pendiente</span> 
                                        </td>										            -->
										<td>
											<div class="btn-group dropdown">
												<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
													Opciones
												</button>
												<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="detallesEntrega(e.ID_CLASE)">Ver detalles</a>
												</div>
											</div>
										</td>                                                                            
									</tr>
								</template>
								
								<template v-else>
									<tr>
										<td colspan="5" class="text-center">No se han registrado entregas por parte del alumno.</td>
									</tr>
								</template>
							</tbody>

						</table>
						<!--end: Datatable-->
						<div class="col-12" v-if="alumnos.length > 0">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
							        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-double-arrow-back icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	<i class="ki ki-bold-arrow-back icon-xs"></i> anterior
							        </a>

							        <span class="text-muted ml-20 mr-20 mt-3">Pagina {{pagina_actual}} de {{total_de_paginas}}</span>

							        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1">
							        	siguiente  <i class="ki ki-bold-arrow-next icon-xs"></i>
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
</div>

<?= 
	$_REQUEST['id_alumno'] ? '
	<script>var id_alumno = "'.$_REQUEST['id_alumno'].'"</script>' : '
	<script>var id_alumno = null; </script>'
?>

<?= 
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "'.$_REQUEST['b'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?= 
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>