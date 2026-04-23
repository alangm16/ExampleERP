<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Instancias</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda" name="BUSQUEDA" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Filtrar Instancias" data-toggle="tooltip" data-placement="top" data-original-title="Buscar instancias por instancia, nombre o cliente" class="form-control">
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
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default mx-3" @click="ejecutar_busqueda()">
                    Buscar
                </a>
            </div>
            <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                {{total_de_resultados}} resultados
            </span>
            <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                Sin resultados
            </span>
        </div>
        <!--end::Info-->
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
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-instancias">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Instancia</th>
                                    <th>Nombre</th>
                                    <th>Cliente</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="instancias.length > 0">
                                    <tr v-for="i in instancias" role="row" class="odd" :key="i.id">
                                        <td>{{i.ID}}</td>
                                        <td>{{i.INSTANCIA}}</td>
                                        <td>{{i.NOMBRE}}</td>
                                        <td>{{i.CLIENTE}}</td>
                                        <td>{{i.TIPO}}</td>
                                        <td>
                                            <strong>
                                                <span v-if="i.ESTADO == 1" class="label label-inline label-light-default font-weight-bold label-success">ACTIVO </span>
                                                <span v-else-if="i.ESTADO == 0" class="label label-inline label-light-default font-weight-bold label-danger">INACTIVO</span>
                                                <span v-else>OTRO</span>
                                            </strong>
                                        </td>
                                        
                                        <td>
                                            <div class="btn-group dropdown">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a @click="ver_detalles_instancias(i.ID, 'view_tab_analisis')" class="dropdown-item">Perfil (análisis)</a>
                                                    <a @click="ver_detalles_instancias(i.ID, 'view_tab_dat')" class="dropdown-item">Volumen información</a>
                                                    <a @click="show_modal_proceso_0(i.ID, i.INSTANCIA, i.NOMBRE)" class="dropdown-item" data-placement="top" data-original-title="Se realizará el traslado de la información de la instancia, permisos, módulos, usuarios... [Proceso 0]">Trasladar instancia</a>
                                                    <a @click="show_modal_proceso_1(i.ID)" class="dropdown-item" data-placement="top" data-original-title="Se copiará la información de esta instancia a otra (productos con sus características, categorías, almacenes, etc.) [Proceso 1]">Copiar información</a>
                                                </div>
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
                        <div v-if="instancias.length > 0" class="col-12">
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <div class="ml-2 my-auto">
                                        Ver
                                    </div>
                                    <div class="mr-6 my-auto ml-3">
                                        <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
                                            <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
                                        </select>
                                    </div>
                                    <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                    </a>
                                    <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de {{total_de_paginas}}</span>
                                    <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1">
                                        Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!-- Formulario para enviar por método más seguro que permalink el id de la orden de entrada a cargar -->
	<form id="form-operaciones-externas" method="POST" action="" style="display:none;">
		<input type="hidden" id="id_instancia" name="id_instancia" value="">
	</form>
	<!-- Fin form -->
</div>


<div class="modal fade" id="modal-trasladar-instancia-proceso-0" v-cloak tabindex="-1" role="dialog" aria-labelledby="modal-copiar-instancia-proceso-0" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-copiar-instancia-proceso-0">Trasladar instancia (Proceso 0)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-custom alert-default" role="alert">
                    <div class="alert-icon">
                        <span class="svg-icon svg-icon-primary svg-icon-xl">
                            <!--begin::Svg Icon | path:assets/media/svg/icons/Tools/Compass.svg-->
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path d="M7.07744993,12.3040451 C7.72444571,13.0716094 8.54044565,13.6920474 9.46808594,14.1079953 L5,23 L4.5,18 L7.07744993,12.3040451 Z M14.5865511,14.2597864 C15.5319561,13.9019016 16.375416,13.3366121 17.0614026,12.6194459 L19.5,18 L19,23 L14.5865511,14.2597864 Z M12,3.55271368e-14 C12.8284271,3.53749572e-14 13.5,0.671572875 13.5,1.5 L13.5,4 L10.5,4 L10.5,1.5 C10.5,0.671572875 11.1715729,3.56793164e-14 12,3.55271368e-14 Z" fill="#000000" opacity="0.3" />
                                    <path d="M12,10 C13.1045695,10 14,9.1045695 14,8 C14,6.8954305 13.1045695,6 12,6 C10.8954305,6 10,6.8954305 10,8 C10,9.1045695 10.8954305,10 12,10 Z M12,13 C9.23857625,13 7,10.7614237 7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 C17,10.7614237 14.7614237,13 12,13 Z" fill="#000000" fill-rule="nonzero" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                    </div>
                    <div class="alert-text">Este proceso permitirá realizar la desactivación de una instancia y a su vez realizar el copiado de la información de la misma, usuarios, permisos a módulos y vistas; así como las variables de configuración globales. <br> En los sigueintes campos deberás registrar los datos con los que quedará archivada esta instancia actual</div>
                </div>
                <div class="form-group">
                    <label> Nombre
                    <span class="text-danger">*</span></label>
                    <input type="text" v-model="renombre" class="form-control" placeholder="p.e. distribuidora-libros-old" />
                    <span class="form-text text-muted">Corresponde al campo de NOMBRE en la tabla de instancias del superadmin</span>
                </div>
                <div class="form-group">
                    <label> Título
                    <span class="text-danger">*</span></label>
                    <input type="text" v-model="retitulo" class="form-control" placeholder="p.e. Distribuidora libros (OLD)" />
                    <span class="form-text text-muted">Corresponde al campo de TITULO en la tabla de instancias del superadmin</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="ejecutar_proceso_0">Ejecutar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-trasladar-instancia-proceso-1" v-cloak tabindex="-1" role="dialog" aria-labelledby="modal-trasladar-instancia-proceso-0" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-trasladar-instancia-proceso-0">Copiar información (Proceso 1)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-custom alert-default" role="alert">
                    <div class="alert-icon">
                        <span class="svg-icon svg-icon-primary svg-icon-xl">
                            <!--begin::Svg Icon | path:assets/media/svg/icons/Tools/Compass.svg-->
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path d="M7.07744993,12.3040451 C7.72444571,13.0716094 8.54044565,13.6920474 9.46808594,14.1079953 L5,23 L4.5,18 L7.07744993,12.3040451 Z M14.5865511,14.2597864 C15.5319561,13.9019016 16.375416,13.3366121 17.0614026,12.6194459 L19.5,18 L19,23 L14.5865511,14.2597864 Z M12,3.55271368e-14 C12.8284271,3.53749572e-14 13.5,0.671572875 13.5,1.5 L13.5,4 L10.5,4 L10.5,1.5 C10.5,0.671572875 11.1715729,3.56793164e-14 12,3.55271368e-14 Z" fill="#000000" opacity="0.3" />
                                    <path d="M12,10 C13.1045695,10 14,9.1045695 14,8 C14,6.8954305 13.1045695,6 12,6 C10.8954305,6 10,6.8954305 10,8 C10,9.1045695 10.8954305,10 12,10 Z M12,13 C9.23857625,13 7,10.7614237 7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 C17,10.7614237 14.7614237,13 12,13 Z" fill="#000000" fill-rule="nonzero" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                    </div>
                    <div class="alert-text">Con este proceso, llevarás los datos a la instancia de destino que deberás elegir a continuación. <br> Se copiarán: productos (categorías y características incluídas), almacenes, lista de proveedores, permisos en el punto de venta y permisos de traslado.</div>
                </div>
                <div class="form-group">
                    <label> Instancia de destino
                    <span class="text-danger">*</span></label>
                    <select class="form-control" v-model="id_instancia_destino" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona la instancia de destino" >
                        <option disabled selected style="display:none;" :value="null">Selecciona el destino</option>
                        <option v-for="instancia in lista_instancias" :value="instancia.ID">{{instancia.ID }} - {{instancia.NOMBRE}}</option>
                    </select>
                    <span class="form-text text-muted">Los datos se copiarán a la instancia que elijas en el selector</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="ejecutar_proceso_1">Ejecutar</button>
            </div>
        </div>
    </div>
</div>