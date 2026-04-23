<?php
	$selected_tab = $_REQUEST["operation"]??"view_tab_analisis";
?>
<script>
    var global_selected_tab = '<?= $selected_tab ?? '' ?>';
</script>

<div class="d-flex flex-column-fluid py-0"  style="margin-top: -4vh;">
    <div class="container-fluid">
        <div class="d-flex flex-row">
            <div class="flex-row-auto offcanvas-mobile w-300px w-xl-350px" style="max-height: 90vh!important; display: flex; align-items: stretch;" id="vue-left-column"  id="kt_profile_aside" v-cloak>
                <div class="card card-custom"  style="flex: 1;">
				    <div class="card-header h-auto py-4">
				        <div class="card-title">
				            <h3 class="card-label">
				            	Datos de instancia
				            </h3>
				        </div>
				    </div>
				    <div class="card-body py-4" v-cloak style="">
						<div  data-scroll="true"  style="max-height: 60vh!important; overflow-x: hidden!important;">
							<div class="form-group row my-1 ml-4" >
								<div class="d-flex flex-column align-items-cente py-2">
									<span class="text-muted font-weight-bold">
										Instancia:
									</span>
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{instancia.INSTANCIA ? instancia.INSTANCIA : '-Por definir'}}
									</a>							
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<span class="text-muted font-weight-bold">
										Nombre:
									</span>
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{instancia.NOMBRE ? instancia.NOMBRE : '-Por definir'}}
									</a>							
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<span class="text-muted font-weight-bold">
										Cliente:
									</span>
									<a href="#" class="text-dark-75 font-size-lg mb-1">
                                        {{instancia.CLIENTE ? instancia.CLIENTE : '- Por definir'}}
									</a>							
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<span class="text-muted font-weight-bold">
										Tipo:
									</span>
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{instancia.TIPO ? instancia.TIPO : '- Por definir'}}
									</a>							
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<span class="text-muted font-weight-bold">
										Estado:
									</span>
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										<strong>
                                            <span v-if="instancia.ESTADO == 1" class="label label-lg label-light-success label-inline">Activo </span>
                                            <span v-else-if="instancia.ESTADO == 0" class="label label-lg label-light-danger label-inline">Inactivo</span>
                                            <span v-else>- Por definir</span>
                                        </strong>
									</a>							
								</div>
							</div>
						</div>
				    </div>
				</div> 
            </div>
            <!--begin::Content-->
            <!--<div class="flex-row-fluid ml-lg-8">-->
			<div class="container-fluid">
            	<div class="card card-custom gutter-b" >
				    <!--begin::Header-->
				    <div class="card-header card-header-tabs-line" id="app-search">
				        <div class="w-100">
							<div class="row align-items-center">
								<div class="col-md-7 col-sm-7 card-toolbar">
									<ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" role="tablist">
										<li class="nav-item mr-3">
											<a class="nav-link <?php if($selected_tab=='view_tab_analisis'){echo'active';} ?>" data-toggle="tab" href="#view_tab_analisis">
												<span class="nav-text">Análisis global</span>
											</a>
										</li>
										<li class="nav-item mr-3">
											<a class="nav-link <?php if($selected_tab=='view_tab_dat'){echo'active';} ?>" data-toggle="tab" href="#view_tab_dat">
												<span class="nav-text">Datos</span>
											</a>
										</li>
									</ul>
								</div>
								<div class="col-md-2 col-sm-6 px-0 pl-2">
									<input v-model="fecha_inicial" type="date" class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Fecha inicial de búsqueda">
								</div>
								<div class="col-md-2 col-sm-6 px-0 pl-2">
									<input v-model="fecha_final" type="date"  class="form-control" data-toggle="tooltip" data-placement="top" data-original-title="Fecha final de búsqueda">
								</div>
								<div class="col-md-1 col-sm-6 px-0 pl-2">
									<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" @click="ejecutar_busqueda()">
										Buscar
									</a>
								</div>
							</div>
						</div>
				    </div>
				    <!--end::Header-->
				    <!--begin::Body-->
				    <div class="card-body px-0" >
				        <div class="tab-content" style="max-height: 70vh!important;">
				        	<div class="tab-pane <?php if($selected_tab=='view_tab_analisis'){echo'active';} ?>" id="view_tab_analisis" role="tabpanel">
								<div data-scroll="true" style="height: 70vh!important; max-height: 70vh!important;">
									<div class="row" v-cloak>
										<div class="col-12 px-10" >				                    
											<div id="grafica_visitas_panel"></div>
										</div>
									</div>
									<div class="row" v-cloak>
										<div class="col-12 px-8">				                    
											<div id="grafica_vistas_mas_visitadas"></div>
										</div>	
									</div>
								</div>								
				        	</div>
							<div class="tab-pane <?php if($selected_tab=='view_tab_dat'){echo'active';} ?>" id="view_tab_dat" role="tabpanel">
								<div data-scroll="true" style="height: 70vh!important; max-height: 70vh!important;">
									<div class="row" v-cloak>	
										<div class="col-12 px-8">				                    
											<div id="grafica_archivos_subidos"></div>
										</div>
									</div>
									<div class="row" style="top: 40px;">
										<div class="container-fluid my-auto" v-cloak>
											<div class="card-title" >
												<h4 class="card-label">
													Volumen de datos
												</h4>
											</div>
											<hr/>
											<table id="datatable-volumen" class="table table-separate  table-head-custom table-checkable">
												<thead  class="bg-white">
													<tr>
														<th style="width: 13%!important;">REGISTROS</th>
														<th style="width: 42%!important;">CANTIDAD</th>
													</tr>
												</thead>
											</table>
											<div class="scrollable-card-perfil-view" data-scroll="true" style="height: 45vh!important; max-height: 45vh!important;">
												<table id="datatable-volumen" class="table table-separate  table-head-custom table-checkable">
													<tbody  >	
														<template v-if="volumen.length > 0">
															<tr role="row" class="odd" v-for="vol in volumen">
																<td style="width: 13%!important;">
																	{{vol.REGISTROS}}
																</td>
																<td style="width: 42%!important;">
																	<div class="font-weight-bold font-size-lg"> {{vol.CANTIDAD}} </div>
																</td style="width: 15%!important;">
															</tr>
														</template>
														<template v-else>
															<tr>
																<td colspan="14" class="text-center">
																	<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
																	<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
																</td>
															</tr>
														</template>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
				        	</div>						
				        </div>
				    </div>
				    <!--end::Body-->
				</div>
            </div>
            <!--end::Content-->
        </div>
    </div>
</div>

<script>
    var global_id_instancia = '<?= $_POST['id_instancia'] ?? '' ?>';
</script>