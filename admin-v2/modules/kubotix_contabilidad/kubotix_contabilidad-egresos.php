<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Egresos</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- Filtros de búsqueda -->
			<div class="ml-2">
				<select @click="" class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" data-var-name="forma_pago_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un tipo de pago" v-select2-appsearch>
						<option :value="null">Todos los tipos de pago</option>
						<option v-for="forma_pago in lista_formas_pago" :value="forma_pago">{{forma_pago}}</option>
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
							<div class="col-6"> 
								<div class="form-group">
									<label for="proveedor">Seleccionar Proveedor:</label>
									<select v-model="proveedor_elegido" class="form-control">
										<option value="" disabled selected>Seleccione un proveedor</option>
										<option :value="null">Todos los proveedores</option>
										<option v-for="proveedor in lista_proveedores" :key="proveedor.ID" :value="proveedor.ID">
											{{ proveedor.NOMBRE }}
										</option>
									</select>
								</div>	
							</div>
                        </div>
                    </form>
                </div>
            </div>

			<div class="ml-2">
				<a @click="buscar()" class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Clic para aplicar los filtros"> Buscar</a>
			</div>
			<span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
				{{total_de_resultados}} resultados
			</span>
			<span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
				Sin resultados
			</span>
			<span id="popover_total" data-old-id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5" data-toggle="popover" data-placement="bottom" data-content="Mes actual: 0">
				Total: {{ total_monto | formatCurrency }}
			</span>
			<!-- Terminan filtros de búsqueda -->
		</div>

		<div class="d-flex align-items-center">
			<button type="button" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-download icon-sm"></i>
			Reportes
			</button>
			<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
				<li><a class="dropdown-item" @click="descargar_egresos_seleccionados()">Descargar selección</a></li>
			</ul>
			<a @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar un egreso"> Agregar egreso </a>
		</div>
	</div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="height: 100%;">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas">
							<thead>
								<tr>
									<th class="text-center">
										<a @click="selecciona_todos_egresos()" class="btn btn-icon btn-light-success btn-light-primary font-weight-bold btn-sm px-4 font-size-base" data-toggle="tooltip" data-placement="top" :data-original-title="contador_egresos_seleccionados == 0? 'Selecciona todos los egresos' : 'Quitar selección de egresos'">
											<i :class="contador_egresos_seleccionados == 0? 'la la-list-alt' : 'la la-list-ul'"></i>
										</a>
									</th>
									<th class="pb-6">ID</th>
									<th class="pb-6">DESCRIPCIÓN</th>
									<th class="pb-6">TIPO</th>
									<th class="pb-6">MONTO $</th>
									<th class="pb-6" style="width: 15%;">FECHA</th>
									<th class="pb-6 text-center">Acciones</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="lista_egresos.length > 0">
									<tr v-for="egreso in lista_egresos">
										<td class="text-center">
											<input type="checkbox" class="checkbox-primary" style="transform: scale(1.6);" v-model="egreso.SELECCIONADO">
										</td>
										<td>
											{{ egreso.ID }}
										</td>
										<td v-if = "!egreso.DESCRIPCION ">
											<span class="font-italic"> - Sin descripción - </span> <br>
											<span class="text-muted" v-if="egreso.PROVEEDOR  || egreso.CODIGO_INTERNO">
   										 		{{ egreso.CODIGO_INTERNO || egreso.PROVEEDOR ? 'Pertenece a :' : 'Pertenece a : ' }}
   										 		{{ egreso.CODIGO_INTERNO ? egreso.CODIGO_INTERNO : egreso.PROVEEDOR }}
  											</span>
										</td>
										<td v-else>
											<span v-if="egreso.DESCRIPCION">{{egreso.DESCRIPCION}} <br></span>
											<span class="text-muted" v-if="egreso.PROVEEDOR  || egreso.CODIGO_INTERNO">
   										 		{{ egreso.CODIGO_INTERNO || egreso.PROVEEDOR ? 'Pertenece a :' : 'Pertenece a : ' }}
   										 		{{ egreso.CODIGO_INTERNO ? egreso.CODIGO_INTERNO : egreso.PROVEEDOR }}
  											</span>
										</td>
										<td>
											{{ egreso.FORMA }}
										<td>
											${{ egreso.MONTO }}
										<td>
											{{ egreso.FECHA_MOVIMIENTO}}
                                        </td>
										<td class="text-center">
											<div class="btn-group dropdown" v-if="!egreso.ID_CUENTA_POR_PAGAR || permiso_detalle">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="ver_detalles(egreso.ID)" v-if="permiso_detalle">Revisar</a>
													<a class="dropdown-item" @click="show_modal_editar(egreso.ID, egreso.DESCRIPCION, egreso.FORMA, egreso.REFERENCIA, egreso.MONTO, egreso.FECHA_MOVIMIENTO, egreso.ID_CATEGORIA_PRIMARIA, egreso.ID_CATEGORIA_SECUNDARIA, egreso.ID_CUENTA_POR_PAGAR, egreso.ID_DOCUMENTO)" v-if="(!egreso.ID_CUENTA_POR_PAGAR || (egreso.ID_CUENTA_POR_PAGAR && CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR)) && (PERMISO_ACTUALIZACION && puedeModificar(egreso.FECHA_MOVIMIENTO))">Editar</a>
													<div class="dropdown-divider" v-if="PERMISO_ELIMINACION && puedeModificar(egreso.FECHA_MOVIMIENTO) && FEATURE_NUBEESTANCIA"></div>
													<a class="dropdown-item text-danger" @click="eliminar_egreso(egreso.ID, egreso.STATUS)" v-if="PERMISO_ELIMINACION && puedeModificar(egreso.FECHA_MOVIMIENTO) && FEATURE_NUBEESTANCIA"><strong>Eliminar</strong></a>
											    </div>
											</div>
											<div  v-else="egreso.ID_CUENTA_POR_PAGAR" class="font-weight-bolder font-size-lg text-center" >
												-
											</div>
										</td>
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
						<!--end: Datatable-->
						<!--begin: Datatable para exportar a excel-->
						<div  style="display: none!important;">
							<table class="table table-separate table-head-custom table-checkable" id="tabla-egresos-excel" data-cols-width="10,35,40,25,20,20,25">
								<thead class="thead">
									<tr class="align-middle text-center">
										<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">ID</th>
										<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">DETALLE</th>
										<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">DESCRIPCIÓN</th>
										<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">TIPO</th>
										<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">REFERENCIA</th>
										<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">MONTO</th>
										<th data-a-h="center" data-fill-color="BFBFBF" data-f-bold="true" scope="col">FECHA</th>
									</tr>
								</thead>
								<tbody>
									<template v-if="lista_egresos_seleccionados.length > 0">
										<tr v-for="egreso in lista_egresos_seleccionados">
											<td class="text-center" data-a-h="center">
												{{ egreso.ID }}
											</td>
											<td class="text-center" data-a-h="left">
												{{ egreso.CODIGO_INTERNO || egreso.PROVEEDOR ? 'Pertenece a :' : 'Egreso directo' }} {{ egreso.CODIGO_INTERNO ? egreso.CODIGO_INTERNO : egreso.PROVEEDOR }}
											</td>
											<td class="text-center" data-a-h="left">
												{{ egreso.DESCRIPCION?? '- Sin descripción -'}}
											</td>
											<td class="text-center" data-a-h="left">
												{{ egreso.FORMA?? '- Sin tipo de pago -'}}
											</td>
											<td class="text-center" data-a-h="left">
												{{ egreso.REFERENCIA?? '- Sin referencia -'}}
											</td>
											<td class="text-center" data-t="n" data-a-h="center">
												{{ egreso.MONTO }}
											<td class="text-center" data-a-h="center">
												{{ egreso.FECHA_MOVIMIENTO}}
											</td>
										</tr>
									</template>
								</tbody>
							</table>
						</div>
						<!--end: Datatable para excel-->
						<div v-if="lista_egresos.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" style="width: 110px;" >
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
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
</div>

<!-- Start of Modal -->
<div class="modal fade" id="vue-modal-insertar-editar" data-app>
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Agregar egreso</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
			<div class="modal-body">
				<div class="container-fluid">
					<div class="row">
						<div class="pb-0 col-6">
							<div class="form-group mb-0">
								<label>Descripcion<span class="text-danger">*</span></label>
								<input type="text" v-model="descripcion_elegida" maxlength="100" class="form-control" placeholder="ej. Pago de internet">
								<small class="form-text text-muted">Descripcion del ingreso.</small>
							</div>
						</div>
						<div class="pb-0 col-6">
							<div class="form-group mb-0">
								<label class="d-block">Forma de pago<span class="text-danger">*</span></label>								
								<select class="form-control" v-model="forma_pago_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona la forma de pago">
										<option disabled selected style="display:none;" value="">Selecciona la forma de pago</option>
										<option v-for="forma_pago in lista_formas_pago" :value="forma_pago">{{forma_pago}}</option>
								</select>
								<small class="form-text text-muted">Método en que se realizó el pago</small>
							</div>
						</div>
						<div class="pb-0 col-6">
							<div class="form-group mb-0">
								<label>Referencia</label>
								<input type="text" v-model="referencia_elegida" maxlength="100" class="form-control" placeholder="Agrega una referencia (del pago, voucher, CEP, etc...)">
								<small class="form-text text-muted">Referencia de pago</small>
							</div>
						</div>
						<div class="pb-0 col-6">
							<div class="form-group mb-0">
								<label>Monto Total<span class="text-danger">*</span></label>
								<input type="number" min="1" required pattern="[0-9.]+" required v-model="monto_elegido" maxlength="100" class="form-control" placeholder="">
								<small class="form-text text-muted">Total del egreso.</small>
							</div>
						</div>
						<div class="pb-0 col-6" v-if="permiso_mov_historico ">
							<div class="form-group mb-0" >
								<label>Asigna la fecha histórica<span class="text-danger">*</span></label>
								<label class="checkbox-list">
										<div class="checkbox" >
												<input type="checkbox" name="Checkboxes"  v-model="check_fecha_historica" />
												<span> </span>
												<label class="form-check-label">
														Fecha histórica
												</label>
										</div>
										<div class="input-group" v-if="check_fecha_historica" >
												<input
												type="datetime-local"
												placeholder="Ingrese Fecha"
												class="form-control"
												v-model="fecha_historica"
												:max="fecha_hoy"
												/>
										</div>
								</label>
							</div>
						</div>
						<div class="pb-0 col-6" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
							<div class="form-group">
								<label>Categorización Primaria<span class="text-danger">*</span></label>
								<!-- <select class="form-control" v-model="categoria_primaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categorización"> 
									<option disabled selected style="display:none;" value="">Seleccione una categorización</option> 
									<option v-for="categoria in lista_categoria" :value="categoria.ID" v-if="categoria.TIPO == 'EGRESO' && categoria.ORDEN == 1">{{categoria.NOMBRE_CATEGORIA}}</option>
								</select>-->
								<v-autocomplete
                                            id="categoria_primaria"
                                            v-model="categoria_primaria"
                                            :items="filtar_categorias(1)"
                                            item-value="ID"
                                            item-text="NOMBRE_CATEGORIA"
                                            outlined
                                            dense
                                            clearable
                                            placeholder="Selecciona una categorización"
                                            :rules="[v => !!v || 'Seleccione una Categoría Primaria']"
                                ></v-autocomplete>
								<small class="form-text text-muted">Categoría primaria a la que pertenece</small>
							</div>
						</div>
						<div class="pb-0 col-6" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
							<div class="form-group mb-0">
								<label class="d-block">Categorización Secundaria<span class="text-danger">*</span></label>
								<!-- <select class="form-control" v-model="categoria_secundaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categorización">
									<option disabled selected style="display:none;" value="">Seleccione una categorización</option>
									<option v-for="categoria in lista_categoria" :value="categoria.ID" v-if="categoria.TIPO == 'EGRESO' && categoria.ORDEN == 2">{{categoria.NOMBRE_CATEGORIA}}</option> 
								</select> -->
								<v-autocomplete
                                            id="categoria_secundaria"
                                            v-model="categoria_secundaria"
                                            :items="filtar_categorias(2)"
                                            item-value="ID"
                                            item-text="NOMBRE_CATEGORIA"
                                            outlined
                                            dense
                                            clearable
                                            placeholder="Selecciona una categorización"
                                            :rules="[v => !!v || 'Seleccione una Categoría Secundaria']"
                                ></v-autocomplete>
								<small class="form-text text-muted">Categoría secundaria a la que pertenece</small>
							</div>
						</div>
						<div v-if="FEATURE_NUBEESTANCIA" class="pb-0 col-6">
							<div class="form-group mb-0">
								<label class="d-block">Documento</label>
								<select class="form-control"
										v-model="documento_elegido"
										data-toggle="tooltip"
										data-placement="top"
										data-original-title="Selecciona el tipo de documento">
									<option disabled selected style="display:none;" value="">
										Selecciona el documento
									</option>
									<option v-for="doc in lista_documentos"
											:key="doc.ID_DOCUMENTO"
											:value="doc.ID_DOCUMENTO">
										{{ doc.NOMBRE }}
									</option>
								</select>
								<small class="form-text text-muted">
									Tipo de documento asociado al egreso
								</small>
							</div>
						</div>
					</div>
					<div class="row" >
						<div class="form-group pb-0 col-6 m-auto">
							<div class="row">
								<div class="col text-center">
									<label>
										Sube diferentes archivos relacionados al egreso
									</label>
									<label>
										<a class="btn btn-light-primary" @click="agregar_archivo" > + Añadir</a>
									</label>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
					<div class="form-group pb-0 col-6" v-for="(archivo, index) in lista_archivos" :key="archivo.CONTROL">
							<div class="row">
								<div class="col-8">
									<input type="text" maxlength="100" v-model="archivo.IDENTIFICADOR" class="form-control" placeholder="Identificador/Nombre del archivo">
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-primary ml-4" @click="limpiar_dropzone(index)">
										<i class="fa fa-eraser icon-nm"></i>
									</a>
								</div>
								<div class="col-2 px-2" v-if="archivo.ID == ''">
									<a class="btn btn-danger ml-4" @click="quitar_archivo(index)"> 
										<i class="far fa-trash-alt icon-nm"></i>
									</a>
								</div>
							</div>
							<div :id="'dropzone-archivo-' + archivo.CONTROL" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
								<div class="dropzone-msg dz-message needsclick" >
									<h3 class="dropzone-msg-title" v-if="archivo.ID == ''">
										1 Solo archivo: xml, txt, xlsx o PDF.
									</h3> 
									<div v-else>
										<i :class="archivo.FILETYPE_ICON" class="icon-3x"> </i> <br>
										<span class="text-muted">{{identificador_extension(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)}}</span>
									</div>
									
									<span class="dropzone-msg-desc" v-if="archivo.ID == ''">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
            
			<div class="modal-footer">
				<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
				<button @click="guardar_egreso()" class="btn btn-primary font-weight-bold">Guardar</button>
			</div>
        </div>
    </div>
</div>


<!-- Modal detalles egreso -->
<div class="modal fade" id="vue-modal-detalles-egresos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="titulo-egreso">Datos generales</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="modal-body ">
                <div class="container">
                
                    <div class="row">
                        <h2 class="h2 text-dark font-weight-bold col-12  mb-5">Detalles</h2>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-1">Descripción: <span class="text-muted">{{detalles_egresos.DESCRIPCION}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Referencia: <span class="text-muted">{{detalles_egresos.REFERENCIA}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Tipo: <span class="text-muted">{{detalles_egresos.FORMA}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Monto: <span class="text-muted">{{parseFloat(detalles_egresos.MONTO) | formatCurrency}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Usuario creación: <span class="text-muted">{{detalles_egresos.USUARIO_CREACION}}</span></div>
                        <div class="col-xl-4 font-weight-bold font-size-lg mb-2">Fecha creación: <span class="text-muted">{{detalles_egresos.FECHA_CREACION}}</span></div>
						<div class="col-xl-4 font-weight-bold font-size-lg mb-2" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
							Primera categoría: 
							<span class="text-muted">
								{{ detalles_egresos.CATEGORIAS && detalles_egresos.CATEGORIAS.PRIMERA? detalles_egresos.CATEGORIAS.PRIMERA.NOMBRE_CATEGORIA : 'Sin categoría' }}
							</span><br>
							Segunda categoría: 
							<span class="text-muted">
								{{ detalles_egresos.CATEGORIAS && detalles_egresos.CATEGORIAS.SEGUNDA? detalles_egresos.CATEGORIAS.SEGUNDA.NOMBRE_CATEGORIA : 'Sin categoría' }}
							</span><br>
						</div>
						<div v-if="FEATURE_NUBEESTANCIA" class="col-xl-4 font-weight-bold font-size-lg mb-2">Documento: <span class="text-muted">{{ detalles_egresos.NOMBRE_DOCUMENTO ? detalles_egresos.NOMBRE_DOCUMENTO : 'Sin documento' }}</span></div>
						<div class="col-xl-4 font-weight-bold font-size-lg mb-2">Fecha movimiento: <span class="text-muted">{{detalles_egresos.FECHA_MOVIMIENTO}}</span></div>
                    </div>
                    
                    <div class=" mt-5 mb-5"></div>

                    <ul class="nav nav-tabs nav-tabs-line nav-bold">
                        <li class="nav-item" v-if="hay_detalles">
                            <a class="nav-link " ref="tabs" data-toggle="tab" id="tab1-tab" href="#tab_detalles" :class="{'active': hay_detalles}">Detalles</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" id="tab2-tab" href="#tab_archivos" :class="{'active': !hay_detalles}">Archivos</a>
                        </li>
                    </ul>

                    <div class="tab-content mt-5" id="myTabContent">
                        <div class="tab-pane fade" id="tab_detalles" role="tabpanel" aria-labelledby="tab_detalles" v-if="hay_detalles" :class="{'show active': hay_detalles}">
                            <div class="row" v-if="hay_detalles">
                                <div class="container-fluid" v-cloak>
                                    <table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
                                        <thead class="sticky-top bg-white" style="top: 25px;">
                                            <tr>
                                                <th style="width: 30%!important;">Producto</th>
                                                <th style="width: 20%!important;">Proveedor</th>
                                                <th style="width: 17%!important;" class="text-center">Unidades cobradas</th>
                                                <th style="width: 18%!important;" class="text-center">Costo por unidad</th>
                                                <th style="width: 15%!important;" class="text-center">Total</th>
                                                
                                            </tr>
                                        </thead>
                                    </table>
                                    <div class="scrollable-card-perfil-view" data-scroll="true" style="height: 40vh!important; max-height: 50vh!important; overflow: auto;">
                                        <table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
                                            <tbody>
                                                <template>
                                                    <tr role="row" class="odd" v-for="egreso in egreso_detallado">
                                                        <td style="width: 30%!important;">
                                                            <div class="font-weight-bold font-size-lg"> {{egreso.NOMBRE_PRODUCTO}} </div>
                                                            <div class="font-weight-bold font-size-lg mb-0">SKU: <span class="mb-0 text-muted"> {{egreso.SKU}} </span>
                                                        </td>
                                                        <td style="width: 20%!important;">
                                                            <div class="font-weight-bold font-size-lg mb-0">{{egreso.PROVEEDOR}}</div>
                                                        </td>
                                                        <td style="width: 17%!important;" >
                                                            <div class="font-weight-bold font-size-lg mb-0 text-center"> {{egreso.PIEZAS_PAGADAS}} </div>
                                                        </td>
                                                        <td style="width: 18%!important;">
                                                            <div class="font-weight-bold font-size-lg mb-0 text-center"> {{parseFloat(egreso.COSTO_PIEZA) | formatCurrency}} </div>
                                                        </td>
                                                        <td style="width: 15%!important;">
                                                            <div class="font-weight-bold font-size-lg mb-0 text-center"> {{parseFloat(egreso.SUBTOTAL) | formatCurrency}} </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="tab-pane fade" id="tab_archivos" role="tabpanel" aria-labelledby="tab_archivos" :class="{'show active': !hay_detalles}">
                            <div class="row">
                                <div class="container-fluid" v-cloak>
                                    <table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
                                        <thead class="sticky-top bg-white" style="top: 25px;">
                                            <tr>
                                                <th style="width: 25%!important;">Nombre</th>
                                                <th style="width: 25%!important;">Usuario</th>
                                                <th style="width: 25%!important;">Fecha</th>
                                                <th style="width: 15%!important;" class="text-center">Acciones</th>
                                            </tr>
                                        </thead>
                                    </table>
                                    <div class="scrollable-card-perfil-view" data-scroll="true" style="height: 40vh!important; max-height: 50vh!important; overflow: auto;">
                                        <table id="datatable-productos" class="table table-separate  table-head-custom table-checkable">
                                            <tbody>
                                                <template v-if="egreso_archivos.length > 0">
                                                    <tr role="row" class="odd" v-for="archivo in egreso_archivos">
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg"> {{archivo.IDENTIFICADOR}} </div>
														</td>
														<td style="width: 25%!important;">
															<div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{archivo.USUARIO_CREACION}} </span></div>
                                                            <div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted"> {{archivo.USUARIO_ACTUALIZACION}} </span>
														</td>
                                                        <td style="width: 25%!important;">
                                                        <div class="font-weight-bold font-size-lg mb-0">Creación: <span class="mb-0 text-muted"> {{archivo.FECHA_CREACION}} </span></div>
                                                            <div class="font-weight-bold font-size-lg mb-0">Actualización: <span class="mb-0 text-muted"> {{archivo.FECHA_ACTUALIZACION}} </span>
                                                        </td>
														<td style="width: 15%!important;" class="text-center">
                                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"  data-original-title="ver archivo" title="ver archivo" @click="ver_archivo(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)" v-if="archivo.NOMBRE_REPOSITORIO.endsWith('.pdf')">
                                                                <i class="fas fa-file-pdf fa-xl"></i>
                                                            </a>
															<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2"  data-original-title="ver archivo" title="ver archivo" @click="ver_archivo(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)" v-else-if="archivo.NOMBRE_REPOSITORIO.endsWith('.png') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpg') || archivo.NOMBRE_REPOSITORIO.endsWith('.jpeg') || archivo.NOMBRE_REPOSITORIO.endsWith('.gif')">
                                                                <i class="fas fa-file-image fa-xl"></i>
                                                            </a>
                                                            <div class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" v-else>
                                                                -
                                                            </div>
                                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-original-title="Descargar archivo" download title="Descargar archivo" @click="descargar_archivo(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)">
                                                                <i class="fa fa-download fa-xl"></i>
                                                            </a>
														</td>
                                                    </tr>
                                                </template>
                                                <template v-else>
													<tr>
														<td colspan="14" class="text-center">
															<h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
															<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber agregado archivos a este egreso</h5>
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
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade " id="visor_archivos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document" style="min-height: 500px;">
    <div class="modal-content"  style="min-height: 500px;">
      <div class="modal-header">
        <h5 class="modal-title" id="archivo-title" style="color:rgb(55,0,0)">Archivo </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="bodyModal">
        <object id="pdfViewer" data="#" type="application/pdf" width="100%" height="100%"  style="min-height: 500px;">
			<p> <a href="#">No se pudo cargar el archivo en esta página, click aquí para verlo en una pestaña completa </a></p>
		</object>
	 </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
