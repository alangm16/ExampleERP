<link href="assets/css/pages/wizard/wizard-6.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-1">
            <h6 class="text-dark mt-2 mb-2 mr-5">Corte de caja</h6>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <!-- BEGIN: Filtros de búsqueda -->
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 275px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda"  v-on:keyup.enter="buscar" id="kt_subheader_search_form" placeholder="Buscar " class="form-control">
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

                    <div class="dropdown-menu dropdown-menu-lg"  @click.stop="" style="min-width: 35vw;">
                        <form class="px-8 py-8">
                            <div class="row">
                                <div class="dropdown-divider col-12 mb-6"></div>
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
            <span class="text-dark-50 font-weight-bold ml-10" id="kt_subheader_total">
                {{total_de_resultados}} resultados
            </span>
            <!-- END: Filtros de búsqueda -->
        </div>
        <div class="d-flex align-items-center">
            <button @click="show_modal_cajas_abiertas()" v-show="permiso_cerrar_otras_cajas" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Cierres y cortes de cajas pendientes de otros usuarios, se excluyen los personales (para ellos se usan los botones de la derecha)"> Cajas pendientes</button>
            <button @click="show_modal_cerrar_ventas()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Termina con las ventas del día que se incluirán en el corte de caja" :disabled="ventas_cerradas"> Cerrar ventas</button>
            <button @click="show_modal_insertar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Generar el corte final de las ventas del día" :disabled="! (ventas_cerradas && permiso_anadir_corte)"> Añadir corte</button>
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
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-categoria">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>FECHA DE CORTE</th>
                                    <th>VENDEDOR</th>
                                    <th>FONDO FINAL $</th>
                                    <th>VENTAS TOTALES $</th>
                                    <th>TIPO DE ERROR</th>
                                    <th>ACCIONES</th>
                                    <!--<th class = "text-center">Acciones</th>-->
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="lista_corte_caja.length > 0">
                                    <tr v-for="cortes in lista_corte_caja">
                                        <td>{{cortes.ID}}</td>
                                        <td>{{cortes.FECHA_CORTE}}</td>
                                        <td>{{cortes.VENDEDOR}}</td>
                                        <td>{{cortes.FONDO_FINAL_USUARIO}}</td>
                                        <td>{{cortes.MONTO_TOTAL_VENTAS}}</td>
                                        <td>
                                            <div v-if="cortes.TIPO_DISCREPANCIA !==null && cortes.TIPO_DISCREPANCIA !== ''">
                                                {{cortes.TIPO_DISCREPANCIA}}
                                            </div>
                                            <div v-else>
                                                <span class="text-muted">No se reportó un error</span>
                                            <div>
                                        </td>
                                        <td class="text-center">
											<div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
													<a class="dropdown-item" @click="revisar_detalles_corte(cortes.ID)">Ver detalles</a>
											    </div>
											</div>
										</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="14" class="text-center">
                                            <h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los filtros de busqueda</h5>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        <!--end: Datatable-->

                        <!-- Formulario para enviar por método más seguro que permalink el id del corte de salida a cargar -->
                        <form id="form-cargar-detalle-corte" method="POST" action="" style="display:none;">
                            <input type="hidden" id="id_corte_caja" name="id_corte_caja" value="">
                        </form>
                        <!-- Fin form -->

                        <div v-if="lista_corte_caja.length > 0" class="col-12">
                            <!--begin::Pagination-->
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    
                                    <div class="ml-2 my-auto">
                                        Ver 
                                    </div>
                                    <!-- Select de registros visibles por página en tabla-->
                                    <div class="mr-6 my-auto ml-3" style="width: 110px;">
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

<!-- Start of Modal "Corte Caja"-->

<div class="modal fade" id="vue-modal-corte-caja" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog  modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agregar corte</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <!--begin::Entry-->
                <div class="d-flex flex-column-fluid">
                    <!--begin::Container-->
                    <div class="container py-3 px-0">
                        <div class="card card-custom">
                            <div class="card-body p-0">
                                <!--begin::Wizard 6-->
                                <div class="wizard wizard-6 d-flex flex-column flex-lg-row flex-column-fluid" id="kt_wizard">
                                    <!--begin::Container-->
                                    <div class="wizard-content d-flex flex-column mx-auto w-100 w-lg-750px">
                                        <!--begin::Nav-->
                                        <div class="d-flex flex-column-auto flex-column">
                                            <!--begin: Wizard Nav-->
                                            <div class="wizard-nav  d-flex flex-column align-items-center align-items-lg-start">
                                                <!--begin::Wizard Steps-->
                                                <div class="wizard-steps d-flex flex-column flex-lg-row">
                                                    <!--begin::Wizard Step 1 Nav-->
                                                    <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step" data-wizard-state="current">
                                                        <div class="wizard-wrapper">
                                                            <div class="wizard-icon mx-1">
                                                                <i class="wizard-check ki ki-check"></i>
                                                                <span class="wizard-number">1</span>
                                                            </div>
                                                            <div class="wizard-label mr-1">
                                                                <h3 class="wizard-title">General</h3>
                                                                
                                                            </div>
                                                            <span class="svg-icon">
                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24" />
                                                                        <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                        <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <!--end::Wizard Step 1 Nav-->
                                                    <!--begin::Wizard Step 2 Nav-->
                                                    <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
                                                        <div class="wizard-wrapper">
                                                            <div class="wizard-icon mx-1">
                                                                <i class="wizard-check ki ki-check"></i>
                                                                <span class="wizard-number">2</span>
                                                            </div>
                                                            <div class="wizard-label mr-1">
                                                                <h3 class="wizard-title">Ingresos</h3>
                                                                <!-- <div class="wizard-desc">Residential address</div> -->
                                                            </div>
                                                            <span class="svg-icon">
                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24" />
                                                                        <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                        <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <!--end::Wizard Step 2 Nav-->
                                                    <!--begin::Wizard Step 3 Nav-->
                                                    <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
                                                        <div class="wizard-wrapper">
                                                            <div class="wizard-icon mx-1">
                                                                <i class="wizard-check ki ki-check"></i>
                                                                <span class="wizard-number">3</span>
                                                            </div>
                                                            <div class="wizard-label mr-1">
                                                                <h3 class="wizard-title">Egresos</h3>
                                                                <!-- <div class="wizard-desc">Submit form</div> -->
                                                            </div>
                                                            <span class="svg-icon">
                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24" />
                                                                        <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                        <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <!--end::Wizard Step 3 Nav-->
                                                    <!--begin::Wizard Step 4 Nav-->
                                                    <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
                                                        <div class="wizard-wrapper">
                                                            <div class="wizard-icon mx-1">
                                                                <i class="wizard-check ki ki-check"></i>
                                                                <span class="wizard-number">4</span>
                                                            </div>
                                                            <div class="wizard-label mr-1">
                                                                <h3 class="wizard-title">Procesar</h3>
                                                                <!-- <div class="wizard-desc">Submit form</div> -->
                                                            </div>
                                                            <span class="svg-icon">
                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24" />
                                                                        <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                        <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <!--end::Wizard Step 4 Nav-->
                                                    <!--begin::Wizard Step 5 Nav-->
                                                    <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
                                                        <div class="wizard-wrapper">
                                                            <div class="wizard-icon mx-1">
                                                                <i class="wizard-check ki ki-check"></i>
                                                                <span class="wizard-number">5</span>
                                                            </div>
                                                            <div class="wizard-label mr-1">
                                                                <h3 class="wizard-title">¡Completado!</h3>
                                                                <!-- <div class="wizard-desc">Submit form</div> -->
                                                            </div>
                                                            
                                                        </div>
                                                    </div>
                                                    <!--end::Wizard Step 5 Nav-->
                                                </div>
                                                <!--end::Wizard Steps-->
                                            </div>
                                            <!--end: Wizard Nav-->
                                        </div>
                                        <!--end::Nav-->
                                        <!--begin::Form-->
                                        <form class="px-10" novalidate="novalidate" id="kt_wizard_form">
                                            <!--begin: Wizard Step 1-->
                                            <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
                                                <!--begin::Title-->
                                                <div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
                                                    <div class="row py-3">
                                                        <div class="col-12">
                                                            <div class="text-muted font-weight-bold font-size-h6">
                                                                {{mensaje_ventas_cerradas}}
                                                            </div>
                                                            <div class="text-muted font-weight-bold font-size-h6">
                                                                Ventas contempladas desde el 
                                                                <strong class="text-primary"> {{fecha_apertura_ventas}} </strong> hasta el <strong class="text-primary">{{fecha_cierre_ventas}}</strong>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <hr style="margin-top: 10px; margin-bottom: 0; border-top: 1px solid #ddd;">
                                                        </div>
                                                    </div>
                                                    <div class="p-0 d-flex flex-column mx-auto" style="position: relative;">
                                                        <!--begin::Items-->
                                                        <div class="flex-grow-1">
                                                            <div class="row row-paddingless mt-5 mb-5">
                                                                <!--begin::Item-->
                                                                <div class="col-6">
                                                                    <div class="d-flex align-items-center mr-2">
                                                                        <!--begin::Symbol-->
                                                                        <div class="symbol symbol-45 symbol-light-info mr-4 flex-shrink-0">
                                                                            <div class="symbol-label">
                                                                                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\User.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                            <polygon points="0 0 24 0 24 24 0 24"/>
                                                                                            <path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                                            <path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero"/>
                                                                                        </g>
                                                                                    </svg><!--end::Svg Icon-->
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                        <!--end::Symbol-->
                                                                        <!--begin::Title-->
                                                                        <div>
                                                                            <div class="font-size-sm text-muted font-weight-bold">Vendedor</div>
                                                                            <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ usuario_vendedor}}</div>
                                                                        </div>
                                                                        <!--end::Title-->
                                                                    </div>
                                                                </div>
                                                                <!--end::Item-->
                                                                <!--begin::Item-->
                                                                <div class="col-6">
                                                                    <div class="d-flex align-items-center mr-2">
                                                                        <!--begin::Symbol-->
                                                                        <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                            <div class="symbol-label">
                                                                            <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Money.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                                    <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z" fill="#000000" opacity="0.3" transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) "/>
                                                                                    <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z" fill="#000000"/>
                                                                                </g>
                                                                            </svg><!--end::Svg Icon--></span>
                                                                            </div>
                                                                        </div>
                                                                        <!--end::Symbol-->
                                                                        <!--begin::Title-->
                                                                        <div>
                                                                            <div class="font-size-sm text-muted font-weight-bold">Ventas en efectivo</div>
                                                                            <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ formatear_a_moneda(total_ventas_efectivo) }}</div>
                                                                        </div>
                                                                        <!--end::Title-->
                                                                    </div>
                                                                </div>
                                                                <!--end::Widget Item-->
                                                            </div>
                                                            <div class="row row-paddingless mt-5 mb-5">
                                                                <!--begin::Item-->
                                                                <div class="col-6">
                                                                    <div class="d-flex align-items-center mr-2">
                                                                        <!--begin::Symbol-->
                                                                        <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                            <div class="symbol-label">
                                                                                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Bookmark.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                            <rect x="0" y="0" width="24" height="24"/>
                                                                                            <path d="M8,4 L16,4 C17.1045695,4 18,4.8954305 18,6 L18,17.726765 C18,18.2790497 17.5522847,18.726765 17,18.726765 C16.7498083,18.726765 16.5087052,18.6329798 16.3242754,18.4639191 L12.6757246,15.1194142 C12.2934034,14.7689531 11.7065966,14.7689531 11.3242754,15.1194142 L7.67572463,18.4639191 C7.26860564,18.8371115 6.63603827,18.8096086 6.26284586,18.4024896 C6.09378519,18.2180598 6,17.9769566 6,17.726765 L6,6 C6,4.8954305 6.8954305,4 8,4 Z" fill="#000000"/>
                                                                                        </g>
                                                                                    </svg>
                                                                                    <!--end::Svg Icon-->
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                        <!--end::Symbol-->
                                                                        <!--begin::Title-->
                                                                        <div>
                                                                            <div class="font-size-sm text-muted font-weight-bold">Sucursal</div>
                                                                            <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ sucursal}}</div>
                                                                        </div>
                                                                        <!--end::Title-->
                                                                    </div>
                                                                </div>
                                                                <!--end::Item-->
                                                                <!--begin::Item-->
                                                                <div class="col-6">
                                                                    <div class="d-flex align-items-center mr-2">
                                                                        <!--begin::Symbol-->
                                                                        <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                            <div class="symbol-label">
                                                                            <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Credit-card.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                                        <rect fill="#000000" opacity="0.3" x="2" y="5" width="20" height="14" rx="2"/>
                                                                                        <rect fill="#000000" x="2" y="8" width="20" height="3"/>
                                                                                        <rect fill="#000000" opacity="0.3" x="16" y="14" width="4" height="2" rx="1"/>
                                                                                    </g>
                                                                                </svg><!--end::Svg Icon-->
                                                                            </span>
                                                                            </div>
                                                                        </div>
                                                                        <!--end::Symbol-->
                                                                        <!--begin::Title-->
                                                                        <div>
                                                                        <div class="font-size-sm text-muted font-weight-bold">Ventas con tarjeta</div>
                                                                            <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ formatear_a_moneda(total_ventas_tarjeta) }}</div>
                                                                        </div>
                                                                        <!--end::Title-->
                                                                    </div>
                                                                </div>
                                                                <!--end::Item-->
                                                            </div>
                                                            <div class="row row-paddingless mt-5 mb-5">
                                                                <!--begin::Item-->
                                                                <div class="col-6">
                                                                    <div class="d-flex align-items-center mr-2">
                                                                        <!--begin::Symbol-->
                                                                        <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                            <div class="symbol-label">
                                                                            <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Box2.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                                        <path d="M4,9.67471899 L10.880262,13.6470401 C10.9543486,13.689814 11.0320333,13.7207107 11.1111111,13.740321 L11.1111111,21.4444444 L4.49070127,17.526473 C4.18655139,17.3464765 4,17.0193034 4,16.6658832 L4,9.67471899 Z M20,9.56911707 L20,16.6658832 C20,17.0193034 19.8134486,17.3464765 19.5092987,17.526473 L12.8888889,21.4444444 L12.8888889,13.6728275 C12.9050191,13.6647696 12.9210067,13.6561758 12.9368301,13.6470401 L20,9.56911707 Z" fill="#000000"/>
                                                                                        <path d="M4.21611835,7.74669402 C4.30015839,7.64056877 4.40623188,7.55087574 4.5299008,7.48500698 L11.5299008,3.75665466 C11.8237589,3.60013944 12.1762411,3.60013944 12.4700992,3.75665466 L19.4700992,7.48500698 C19.5654307,7.53578262 19.6503066,7.60071528 19.7226939,7.67641889 L12.0479413,12.1074394 C11.9974761,12.1365754 11.9509488,12.1699127 11.9085461,12.2067543 C11.8661433,12.1699127 11.819616,12.1365754 11.7691509,12.1074394 L4.21611835,7.74669402 Z" fill="#000000" opacity="0.3"/>
                                                                                    </g>
                                                                                </svg><!--end::Svg Icon-->
                                                                            </span>
                                                                                </div>
                                                                        </div>
                                                                        <!--end::Symbol-->
                                                                        <!--begin::Title-->
                                                                        <div>
                                                                            <div class="font-size-sm text-muted font-weight-bold">Monto inicial en caja (al inicio de la jornada):</div>
                                                                            <div class="font-size-lg text-dark-75 font-weight-bolder">{{ formatear_a_moneda(monto_inicial)}}</div>
                                                                        </div>
                                                                        <!--end::Title-->
                                                                    </div>
                                                                </div>
                                                                <!--end::Item-->
                                                                <!--begin::Item-->
                                                                <div class="col-6">
                                                                    <div class="d-flex align-items-center mr-2">
                                                                        <!--begin::Symbol-->
                                                                        <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                            <div class="symbol-label">
                                                                            <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Wallet.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                                        <circle fill="#000000" opacity="0.3" cx="20.5" cy="12.5" r="1.5"/>
                                                                                        <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 6.500000) rotate(-15.000000) translate(-12.000000, -6.500000) " x="3" y="3" width="18" height="7" rx="1"/>
                                                                                        <path d="M22,9.33681558 C21.5453723,9.12084552 21.0367986,9 20.5,9 C18.5670034,9 17,10.5670034 17,12.5 C17,14.4329966 18.5670034,16 20.5,16 C21.0367986,16 21.5453723,15.8791545 22,15.6631844 L22,18 C22,19.1045695 21.1045695,20 20,20 L4,20 C2.8954305,20 2,19.1045695 2,18 L2,6 C2,4.8954305 2.8954305,4 4,4 L20,4 C21.1045695,4 22,4.8954305 22,6 L22,9.33681558 Z" fill="#000000"/>
                                                                                    </g>
                                                                                </svg><!--end::Svg Icon-->
                                                                            </span>
                                                                            </div>
                                                                        </div>
                                                                        <!--end::Symbol-->
                                                                        <!--begin::Title-->
                                                                        <div>
                                                                        <div class="font-size-sm text-muted font-weight-bold">Ventas por Transferencia:</div>
                                                                            <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ formatear_a_moneda(total_ventas_transferencia) }}</div>
                                                                        </div>
                                                                        <!--end::Title-->
                                                                    </div>
                                                                </div>
                                                                <!--end::Item-->
                                                            </div>
                                                            <div class="row row-paddingless">
                                                                <!--begin::Item-->
                                                                <div class="col-6">
                                                                    <div class="d-flex align-items-center mr-2">
                                                                        <!--begin::Symbol-->
                                                                        <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                            <div class="symbol-label">
                                                                                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Gift.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                            <rect x="0" y="0" width="24" height="24"/>
                                                                                            <path d="M4,6 L20,6 C20.5522847,6 21,6.44771525 21,7 L21,8 C21,8.55228475 20.5522847,9 20,9 L4,9 C3.44771525,9 3,8.55228475 3,8 L3,7 C3,6.44771525 3.44771525,6 4,6 Z M5,11 L10,11 C10.5522847,11 11,11.4477153 11,12 L11,19 C11,19.5522847 10.5522847,20 10,20 L5,20 C4.44771525,20 4,19.5522847 4,19 L4,12 C4,11.4477153 4.44771525,11 5,11 Z M14,11 L19,11 C19.5522847,11 20,11.4477153 20,12 L20,19 C20,19.5522847 19.5522847,20 19,20 L14,20 C13.4477153,20 13,19.5522847 13,19 L13,12 C13,11.4477153 13.4477153,11 14,11 Z" fill="#000000"/>
                                                                                            <path d="M14.4452998,2.16794971 C14.9048285,1.86159725 15.5256978,1.98577112 15.8320503,2.4452998 C16.1384028,2.90482849 16.0142289,3.52569784 15.5547002,3.83205029 L12,6.20185043 L8.4452998,3.83205029 C7.98577112,3.52569784 7.86159725,2.90482849 8.16794971,2.4452998 C8.47430216,1.98577112 9.09517151,1.86159725 9.5547002,2.16794971 L12,3.79814957 L14.4452998,2.16794971 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                                        </g>
                                                                                    </svg><!--end::Svg Icon-->
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                        <!--end::Symbol-->
                                                                        <!--begin::Title-->
                                                                        <div>
                                                                            <div class="font-size-sm text-muted font-weight-bold">Propina:</div>
                                                                            <div class="font-size-lg text-dark-75 font-weight-bolder">{{ formatear_a_moneda(total_propina)}}</div>
                                                                        </div>
                                                                        <!--end::Title-->
                                                                    </div>
                                                                </div>
                                                                <!--end::Item-->
                                                                <!--begin::Item-->
                                                                <div class="col-6">
                                                                    <div class="d-flex align-items-center mr-2">
                                                                        <!--begin::Symbol-->
                                                                        <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                            <div class="symbol-label">
                                                                                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Dollar.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                            <rect x="0" y="0" width="24" height="24"/>
                                                                                            <rect fill="#000000" opacity="0.3" x="11.5" y="2" width="2" height="4" rx="1"/>
                                                                                            <rect fill="#000000" opacity="0.3" x="11.5" y="16" width="2" height="5" rx="1"/>
                                                                                            <path d="M15.493,8.044 C15.2143319,7.68933156 14.8501689,7.40750104 14.4005,7.1985 C13.9508311,6.98949895 13.5170021,6.885 13.099,6.885 C12.8836656,6.885 12.6651678,6.90399981 12.4435,6.942 C12.2218322,6.98000019 12.0223342,7.05283279 11.845,7.1605 C11.6676658,7.2681672 11.5188339,7.40749914 11.3985,7.5785 C11.2781661,7.74950085 11.218,7.96799867 11.218,8.234 C11.218,8.46200114 11.2654995,8.65199924 11.3605,8.804 C11.4555005,8.95600076 11.5948324,9.08899943 11.7785,9.203 C11.9621676,9.31700057 12.1806654,9.42149952 12.434,9.5165 C12.6873346,9.61150047 12.9723317,9.70966616 13.289,9.811 C13.7450023,9.96300076 14.2199975,10.1308324 14.714,10.3145 C15.2080025,10.4981676 15.6576646,10.7419985 16.063,11.046 C16.4683354,11.3500015 16.8039987,11.7268311 17.07,12.1765 C17.3360013,12.6261689 17.469,13.1866633 17.469,13.858 C17.469,14.6306705 17.3265014,15.2988305 17.0415,15.8625 C16.7564986,16.4261695 16.3733357,16.8916648 15.892,17.259 C15.4106643,17.6263352 14.8596698,17.8986658 14.239,18.076 C13.6183302,18.2533342 12.97867,18.342 12.32,18.342 C11.3573285,18.342 10.4263378,18.1741683 9.527,17.8385 C8.62766217,17.5028317 7.88033631,17.0246698 7.285,16.404 L9.413,14.238 C9.74233498,14.6433354 10.176164,14.9821653 10.7145,15.2545 C11.252836,15.5268347 11.7879973,15.663 12.32,15.663 C12.5606679,15.663 12.7949989,15.6376669 13.023,15.587 C13.2510011,15.5363331 13.4504991,15.4540006 13.6215,15.34 C13.7925009,15.2259994 13.9286662,15.0740009 14.03,14.884 C14.1313338,14.693999 14.182,14.4660013 14.182,14.2 C14.182,13.9466654 14.1186673,13.7313342 13.992,13.554 C13.8653327,13.3766658 13.6848345,13.2151674 13.4505,13.0695 C13.2161655,12.9238326 12.9248351,12.7908339 12.5765,12.6705 C12.2281649,12.5501661 11.8323355,12.420334 11.389,12.281 C10.9583312,12.141666 10.5371687,11.9770009 10.1255,11.787 C9.71383127,11.596999 9.34650161,11.3531682 9.0235,11.0555 C8.70049838,10.7578318 8.44083431,10.3968355 8.2445,9.9725 C8.04816568,9.54816454 7.95,9.03200304 7.95,8.424 C7.95,7.67666293 8.10199848,7.03700266 8.406,6.505 C8.71000152,5.97299734 9.10899753,5.53600171 9.603,5.194 C10.0970025,4.85199829 10.6543302,4.60183412 11.275,4.4435 C11.8956698,4.28516587 12.5226635,4.206 13.156,4.206 C13.9160038,4.206 14.6918294,4.34533194 15.4835,4.624 C16.2751706,4.90266806 16.9686637,5.31433061 17.564,5.859 L15.493,8.044 Z" fill="#000000"/>
                                                                                        </g>
                                                                                    </svg><!--end::Svg Icon-->
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                        <!--end::Symbol-->
                                                                        <!--begin::Title-->
                                                                        <div>
                                                                        <div class="font-size-sm text-muted font-weight-bold">Ventas totales:</div>
                                                                            <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ formatear_a_moneda(total_ventas_general) }}</div>
                                                                        </div>
                                                                        <!--end::Title-->
                                                                    </div>
                                                                </div>
                                                                <!--end::Item-->
                                                            </div>
                                                        </div>
                                                        <!--end::Items-->
                                                        
                                                        <div class="resize-triggers"><div class="expand-trigger"><div style="width: 414px; height: 449px;"></div></div><div class="contract-trigger"></div></div>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                <!--begin::Title-->
                                            </div>
                                            <!--end: Wizard Step 1-->
                                            <!--begin: Wizard Step 2-->
                                            <div class="pb-5" data-wizard-type="step-content">
                                                <!--begin::Title-->
                                                <div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
                                                    <!-- <div class="row">
                                                        <h3 class="font-weight-bolder text-dark font-size-h4">INGRESOS</h3>
                                                        <div class="text-muted font-weight-bold font-size-h6">
                                                            Se necesita que selecciones la relación de las columnas de tu archivo con los campos requeridos para la carga de productos, los campos requeridos son los marcados con <span class="text-danger">*</span>
                                                        </div>
                                                    </div> -->
                                                    <div class="row">
                                                        <div class="col-12 d-flex align-items-center  p-5">
                                                            <!--begin::Icon-->
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x mr-5"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Dollar.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                        <rect fill="#000000" opacity="0.3" x="11.5" y="2" width="2" height="4" rx="1"/>
                                                                        <rect fill="#000000" opacity="0.3" x="11.5" y="16" width="2" height="5" rx="1"/>
                                                                        <path d="M15.493,8.044 C15.2143319,7.68933156 14.8501689,7.40750104 14.4005,7.1985 C13.9508311,6.98949895 13.5170021,6.885 13.099,6.885 C12.8836656,6.885 12.6651678,6.90399981 12.4435,6.942 C12.2218322,6.98000019 12.0223342,7.05283279 11.845,7.1605 C11.6676658,7.2681672 11.5188339,7.40749914 11.3985,7.5785 C11.2781661,7.74950085 11.218,7.96799867 11.218,8.234 C11.218,8.46200114 11.2654995,8.65199924 11.3605,8.804 C11.4555005,8.95600076 11.5948324,9.08899943 11.7785,9.203 C11.9621676,9.31700057 12.1806654,9.42149952 12.434,9.5165 C12.6873346,9.61150047 12.9723317,9.70966616 13.289,9.811 C13.7450023,9.96300076 14.2199975,10.1308324 14.714,10.3145 C15.2080025,10.4981676 15.6576646,10.7419985 16.063,11.046 C16.4683354,11.3500015 16.8039987,11.7268311 17.07,12.1765 C17.3360013,12.6261689 17.469,13.1866633 17.469,13.858 C17.469,14.6306705 17.3265014,15.2988305 17.0415,15.8625 C16.7564986,16.4261695 16.3733357,16.8916648 15.892,17.259 C15.4106643,17.6263352 14.8596698,17.8986658 14.239,18.076 C13.6183302,18.2533342 12.97867,18.342 12.32,18.342 C11.3573285,18.342 10.4263378,18.1741683 9.527,17.8385 C8.62766217,17.5028317 7.88033631,17.0246698 7.285,16.404 L9.413,14.238 C9.74233498,14.6433354 10.176164,14.9821653 10.7145,15.2545 C11.252836,15.5268347 11.7879973,15.663 12.32,15.663 C12.5606679,15.663 12.7949989,15.6376669 13.023,15.587 C13.2510011,15.5363331 13.4504991,15.4540006 13.6215,15.34 C13.7925009,15.2259994 13.9286662,15.0740009 14.03,14.884 C14.1313338,14.693999 14.182,14.4660013 14.182,14.2 C14.182,13.9466654 14.1186673,13.7313342 13.992,13.554 C13.8653327,13.3766658 13.6848345,13.2151674 13.4505,13.0695 C13.2161655,12.9238326 12.9248351,12.7908339 12.5765,12.6705 C12.2281649,12.5501661 11.8323355,12.420334 11.389,12.281 C10.9583312,12.141666 10.5371687,11.9770009 10.1255,11.787 C9.71383127,11.596999 9.34650161,11.3531682 9.0235,11.0555 C8.70049838,10.7578318 8.44083431,10.3968355 8.2445,9.9725 C8.04816568,9.54816454 7.95,9.03200304 7.95,8.424 C7.95,7.67666293 8.10199848,7.03700266 8.406,6.505 C8.71000152,5.97299734 9.10899753,5.53600171 9.603,5.194 C10.0970025,4.85199829 10.6543302,4.60183412 11.275,4.4435 C11.8956698,4.28516587 12.5226635,4.206 13.156,4.206 C13.9160038,4.206 14.6918294,4.34533194 15.4835,4.624 C16.2751706,4.90266806 16.9686637,5.31433061 17.564,5.859 L15.493,8.044 Z" fill="#000000"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon-->
                                                            </span>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mr-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Ventas totales</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-info py-1 font-size-lg">
                                                                <div v-if="discrepancia > 0" class="text-success">
                                                                    Sobrante: {{formatear_a_moneda(sobrante)}}
                                                                </div>
                                                                <div v-else-if="discrepancia < 0" class="text-danger">
                                                                    Faltan: {{ formatear_a_moneda(-1 * discrepancia)}}
                                                                </div>
                                                                <div v-else class="text-primary">
                                                                    {{formatear_a_moneda(sobrante)}}
                                                                </div>
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <hr style="margin-top: 10px; margin-bottom: 0; border-top: 1px solid #ddd;">
                                                    </div>
                                                    <div class="container" style="overflow-y: auto; max-height: 300px;">
                                                        <div class="row">
                                                            <div class="col-12 p-5 mt-5">
                                                                <div class="row row-paddingless pb-5">
                                                                    <!--begin::Item-->
                                                                    <div class="col-6">
                                                                        <div class="d-flex align-items-center mr-2">
                                                                            <!--begin::Symbol-->
                                                                            <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                                <div class="symbol-label">
                                                                                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Money.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                                        <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z" fill="#000000" opacity="0.3" transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) "/>
                                                                                        <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z" fill="#000000"/>
                                                                                    </g>
                                                                                </svg><!--end::Svg Icon--></span>
                                                                                </div>
                                                                            </div>
                                                                            <!--end::Symbol-->
                                                                            <!--begin::Title-->
                                                                            <div>
                                                                                <div class="font-size-sm text-muted font-weight-bold">Ventas en efectivo</div>
                                                                                <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ formatear_a_moneda(total_ventas_efectivo) }}</div>
                                                                            </div>
                                                                            <!--end::Title-->
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Item-->
                                                                    <!--begin::Item-->
                                                                    <div class="col-6">
                                                                        <div class="d-flex align-items-center mr-2">
                                                                            <!--begin::Symbol-->
                                                                            <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                                <div class="symbol-label">
                                                                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Gift.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                                                <path d="M4,6 L20,6 C20.5522847,6 21,6.44771525 21,7 L21,8 C21,8.55228475 20.5522847,9 20,9 L4,9 C3.44771525,9 3,8.55228475 3,8 L3,7 C3,6.44771525 3.44771525,6 4,6 Z M5,11 L10,11 C10.5522847,11 11,11.4477153 11,12 L11,19 C11,19.5522847 10.5522847,20 10,20 L5,20 C4.44771525,20 4,19.5522847 4,19 L4,12 C4,11.4477153 4.44771525,11 5,11 Z M14,11 L19,11 C19.5522847,11 20,11.4477153 20,12 L20,19 C20,19.5522847 19.5522847,20 19,20 L14,20 C13.4477153,20 13,19.5522847 13,19 L13,12 C13,11.4477153 13.4477153,11 14,11 Z" fill="#000000"/>
                                                                                                <path d="M14.4452998,2.16794971 C14.9048285,1.86159725 15.5256978,1.98577112 15.8320503,2.4452998 C16.1384028,2.90482849 16.0142289,3.52569784 15.5547002,3.83205029 L12,6.20185043 L8.4452998,3.83205029 C7.98577112,3.52569784 7.86159725,2.90482849 8.16794971,2.4452998 C8.47430216,1.98577112 9.09517151,1.86159725 9.5547002,2.16794971 L12,3.79814957 L14.4452998,2.16794971 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                                            </g>
                                                                                        </svg><!--end::Svg Icon-->
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <!--end::Symbol-->
                                                                            <!--begin::Title-->
                                                                            <div>
                                                                                <div class="font-size-sm text-muted font-weight-bold">Propina en efectivo:</div>
                                                                                <div class="font-size-lg text-dark-75 font-weight-bolder">{{ formatear_a_moneda(propina_efectivo)}}</div>
                                                                            </div>
                                                                            <!--end::Title-->
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Item-->
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-8 m-auto">
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bolder text-dark">Efectivo en caja</label>
                                                                            <input class="form-control form-control-solid h-auto p-5 border-0 rounded-lg" @blur="revisar_formato_entrada('efectivo_en_caja')" @input="recalcular_fondos_y_sobrantes" @click="seleccionar_contenido($event)" type="number" min="1" required pattern="[0-9.]+" required v-model="efectivo_en_caja" maxlength="100" placeholder="" />
                                                                            <small class="form-text text-muted">Es el ingreso entregado en efectivo a caja</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <hr style="margin-top: 10px; margin-bottom: 0; border-top: 1px solid #ddd;">
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 p-5 mt-5">
                                                                <div class="row row-paddingless pb-5">
                                                                    <!--begin::Item-->
                                                                    <div class="col-6">
                                                                        <div class="d-flex align-items-center mr-2">
                                                                            <!--begin::Symbol-->
                                                                            <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                                <div class="symbol-label">
                                                                                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Wallet.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                            <rect x="0" y="0" width="24" height="24"/>
                                                                                            <circle fill="#000000" opacity="0.3" cx="20.5" cy="12.5" r="1.5"/>
                                                                                            <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 6.500000) rotate(-15.000000) translate(-12.000000, -6.500000) " x="3" y="3" width="18" height="7" rx="1"/>
                                                                                            <path d="M22,9.33681558 C21.5453723,9.12084552 21.0367986,9 20.5,9 C18.5670034,9 17,10.5670034 17,12.5 C17,14.4329966 18.5670034,16 20.5,16 C21.0367986,16 21.5453723,15.8791545 22,15.6631844 L22,18 C22,19.1045695 21.1045695,20 20,20 L4,20 C2.8954305,20 2,19.1045695 2,18 L2,6 C2,4.8954305 2.8954305,4 4,4 L20,4 C21.1045695,4 22,4.8954305 22,6 L22,9.33681558 Z" fill="#000000"/>
                                                                                        </g>
                                                                                    </svg><!--end::Svg Icon-->
                                                                                </span>
                                                                                </div>
                                                                            </div>
                                                                            <!--end::Symbol-->
                                                                            <!--begin::Title-->
                                                                            <div>
                                                                            <div class="font-size-sm text-muted font-weight-bold">Ventas por Transferencia:</div>
                                                                                <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ formatear_a_moneda(total_ventas_transferencia) }}</div>
                                                                            </div>
                                                                            <!--end::Title-->
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Item-->
                                                                    <!--begin::Item-->
                                                                    <div class="col-6">
                                                                        <div class="d-flex align-items-center mr-2">
                                                                            <!--begin::Symbol-->
                                                                            <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                                <div class="symbol-label">
                                                                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Gift.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                                                <path d="M4,6 L20,6 C20.5522847,6 21,6.44771525 21,7 L21,8 C21,8.55228475 20.5522847,9 20,9 L4,9 C3.44771525,9 3,8.55228475 3,8 L3,7 C3,6.44771525 3.44771525,6 4,6 Z M5,11 L10,11 C10.5522847,11 11,11.4477153 11,12 L11,19 C11,19.5522847 10.5522847,20 10,20 L5,20 C4.44771525,20 4,19.5522847 4,19 L4,12 C4,11.4477153 4.44771525,11 5,11 Z M14,11 L19,11 C19.5522847,11 20,11.4477153 20,12 L20,19 C20,19.5522847 19.5522847,20 19,20 L14,20 C13.4477153,20 13,19.5522847 13,19 L13,12 C13,11.4477153 13.4477153,11 14,11 Z" fill="#000000"/>
                                                                                                <path d="M14.4452998,2.16794971 C14.9048285,1.86159725 15.5256978,1.98577112 15.8320503,2.4452998 C16.1384028,2.90482849 16.0142289,3.52569784 15.5547002,3.83205029 L12,6.20185043 L8.4452998,3.83205029 C7.98577112,3.52569784 7.86159725,2.90482849 8.16794971,2.4452998 C8.47430216,1.98577112 9.09517151,1.86159725 9.5547002,2.16794971 L12,3.79814957 L14.4452998,2.16794971 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                                            </g>
                                                                                        </svg><!--end::Svg Icon-->
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <!--end::Symbol-->
                                                                            <!--begin::Title-->
                                                                            <div>
                                                                                <div class="font-size-sm text-muted font-weight-bold">Propina por tranferencia:</div>
                                                                                <div class="font-size-lg text-dark-75 font-weight-bolder">{{ formatear_a_moneda(propina_transferencia)}}</div>
                                                                            </div>
                                                                            <!--end::Title-->
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Item-->
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-8 m-auto">
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bolder text-dark">Tranferencia en caja</label>
                                                                            <input class="form-control form-control-solid h-auto p-5 border-0 rounded-lg" @blur="revisar_formato_entrada('transferencia_en_caja')" @input="recalcular_fondos_y_sobrantes" @click="seleccionar_contenido($event)" type="number" min="1" required pattern="[0-9.]+" required v-model="transferencia_en_caja" maxlength="100" placeholder="" />
                                                                            <small class="form-text text-muted">Es el ingreso entregado a través de transferencias electrónicas</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <hr style="margin-top: 10px; margin-bottom: 0; border-top: 1px solid #ddd;">
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 p-5 mt-5">
                                                                <div class="row row-paddingless pb-5">
                                                                    <!--begin::Item-->
                                                                    <div class="col-6">
                                                                        <div class="d-flex align-items-center mr-2">
                                                                            <!--begin::Symbol-->
                                                                            <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                                <div class="symbol-label">
                                                                                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Credit-card.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                            <rect x="0" y="0" width="24" height="24"/>
                                                                                            <rect fill="#000000" opacity="0.3" x="2" y="5" width="20" height="14" rx="2"/>
                                                                                            <rect fill="#000000" x="2" y="8" width="20" height="3"/>
                                                                                            <rect fill="#000000" opacity="0.3" x="16" y="14" width="4" height="2" rx="1"/>
                                                                                        </g>
                                                                                    </svg><!--end::Svg Icon-->
                                                                                </span>
                                                                                </div>
                                                                            </div>
                                                                            <!--end::Symbol-->
                                                                            <!--begin::Title-->
                                                                            <div>
                                                                            <div class="font-size-sm text-muted font-weight-bold">Ventas con tarjeta</div>
                                                                                <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ formatear_a_moneda(total_ventas_tarjeta) }}</div>
                                                                            </div>
                                                                            <!--end::Title-->
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Item-->
                                                                    <!--begin::Item-->
                                                                    <div class="col-6">
                                                                        <div class="d-flex align-items-center mr-2">
                                                                            <!--begin::Symbol-->
                                                                            <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                                <div class="symbol-label">
                                                                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Gift.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                                                <path d="M4,6 L20,6 C20.5522847,6 21,6.44771525 21,7 L21,8 C21,8.55228475 20.5522847,9 20,9 L4,9 C3.44771525,9 3,8.55228475 3,8 L3,7 C3,6.44771525 3.44771525,6 4,6 Z M5,11 L10,11 C10.5522847,11 11,11.4477153 11,12 L11,19 C11,19.5522847 10.5522847,20 10,20 L5,20 C4.44771525,20 4,19.5522847 4,19 L4,12 C4,11.4477153 4.44771525,11 5,11 Z M14,11 L19,11 C19.5522847,11 20,11.4477153 20,12 L20,19 C20,19.5522847 19.5522847,20 19,20 L14,20 C13.4477153,20 13,19.5522847 13,19 L13,12 C13,11.4477153 13.4477153,11 14,11 Z" fill="#000000"/>
                                                                                                <path d="M14.4452998,2.16794971 C14.9048285,1.86159725 15.5256978,1.98577112 15.8320503,2.4452998 C16.1384028,2.90482849 16.0142289,3.52569784 15.5547002,3.83205029 L12,6.20185043 L8.4452998,3.83205029 C7.98577112,3.52569784 7.86159725,2.90482849 8.16794971,2.4452998 C8.47430216,1.98577112 9.09517151,1.86159725 9.5547002,2.16794971 L12,3.79814957 L14.4452998,2.16794971 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                                            </g>
                                                                                        </svg><!--end::Svg Icon-->
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <!--end::Symbol-->
                                                                            <!--begin::Title-->
                                                                            <div>
                                                                                <div class="font-size-sm text-muted font-weight-bold">Propina en tarjeta:</div>
                                                                                <div class="font-size-lg text-dark-75 font-weight-bolder">{{ formatear_a_moneda(propina_tarjeta)}}</div>
                                                                            </div>
                                                                            <!--end::Title-->
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Item-->
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-8 m-auto">
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bolder text-dark">Terminal en caja</label>
                                                                            <input class="form-control form-control-solid h-auto p-5 border-0 rounded-lg" @blur="revisar_formato_entrada('tarjeta_en_caja')" @input="recalcular_fondos_y_sobrantes" @click="seleccionar_contenido($event)" type="number" min="1" required pattern="[0-9.]+" required v-model="tarjeta_en_caja" maxlength="100" placeholder="" />
                                                                            <small class="form-text text-muted">Es el ingreso entregado a través de una tarjeta (crédito o débito)</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                
                                            </div>
                                            <!--end: Wizard Step 2-->
                                            <!--begin: Wizard Step 3-->
                                            <div class="pb-5" data-wizard-type="step-content">
                                                <!--begin::Title-->
                                                <div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
                                                    <!-- <h3 class="font-weight-bolder text-dark font-size-h4">Egresos</h3>
                                                    <div class="text-muted font-weight-bold font-size-h5">Marca las columnas que deseas agregar como caracteristicas del producto.</div> -->
                                                    <div class="row">
                                                        <div class="col-12 d-flex align-items-center  p-5">
                                                            <!--begin::Icon-->
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x mr-5"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Dollar.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                        <rect fill="#000000" opacity="0.3" x="11.5" y="2" width="2" height="4" rx="1"/>
                                                                        <rect fill="#000000" opacity="0.3" x="11.5" y="16" width="2" height="5" rx="1"/>
                                                                        <path d="M15.493,8.044 C15.2143319,7.68933156 14.8501689,7.40750104 14.4005,7.1985 C13.9508311,6.98949895 13.5170021,6.885 13.099,6.885 C12.8836656,6.885 12.6651678,6.90399981 12.4435,6.942 C12.2218322,6.98000019 12.0223342,7.05283279 11.845,7.1605 C11.6676658,7.2681672 11.5188339,7.40749914 11.3985,7.5785 C11.2781661,7.74950085 11.218,7.96799867 11.218,8.234 C11.218,8.46200114 11.2654995,8.65199924 11.3605,8.804 C11.4555005,8.95600076 11.5948324,9.08899943 11.7785,9.203 C11.9621676,9.31700057 12.1806654,9.42149952 12.434,9.5165 C12.6873346,9.61150047 12.9723317,9.70966616 13.289,9.811 C13.7450023,9.96300076 14.2199975,10.1308324 14.714,10.3145 C15.2080025,10.4981676 15.6576646,10.7419985 16.063,11.046 C16.4683354,11.3500015 16.8039987,11.7268311 17.07,12.1765 C17.3360013,12.6261689 17.469,13.1866633 17.469,13.858 C17.469,14.6306705 17.3265014,15.2988305 17.0415,15.8625 C16.7564986,16.4261695 16.3733357,16.8916648 15.892,17.259 C15.4106643,17.6263352 14.8596698,17.8986658 14.239,18.076 C13.6183302,18.2533342 12.97867,18.342 12.32,18.342 C11.3573285,18.342 10.4263378,18.1741683 9.527,17.8385 C8.62766217,17.5028317 7.88033631,17.0246698 7.285,16.404 L9.413,14.238 C9.74233498,14.6433354 10.176164,14.9821653 10.7145,15.2545 C11.252836,15.5268347 11.7879973,15.663 12.32,15.663 C12.5606679,15.663 12.7949989,15.6376669 13.023,15.587 C13.2510011,15.5363331 13.4504991,15.4540006 13.6215,15.34 C13.7925009,15.2259994 13.9286662,15.0740009 14.03,14.884 C14.1313338,14.693999 14.182,14.4660013 14.182,14.2 C14.182,13.9466654 14.1186673,13.7313342 13.992,13.554 C13.8653327,13.3766658 13.6848345,13.2151674 13.4505,13.0695 C13.2161655,12.9238326 12.9248351,12.7908339 12.5765,12.6705 C12.2281649,12.5501661 11.8323355,12.420334 11.389,12.281 C10.9583312,12.141666 10.5371687,11.9770009 10.1255,11.787 C9.71383127,11.596999 9.34650161,11.3531682 9.0235,11.0555 C8.70049838,10.7578318 8.44083431,10.3968355 8.2445,9.9725 C8.04816568,9.54816454 7.95,9.03200304 7.95,8.424 C7.95,7.67666293 8.10199848,7.03700266 8.406,6.505 C8.71000152,5.97299734 9.10899753,5.53600171 9.603,5.194 C10.0970025,4.85199829 10.6543302,4.60183412 11.275,4.4435 C11.8956698,4.28516587 12.5226635,4.206 13.156,4.206 C13.9160038,4.206 14.6918294,4.34533194 15.4835,4.624 C16.2751706,4.90266806 16.9686637,5.31433061 17.564,5.859 L15.493,8.044 Z" fill="#000000"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon-->
                                                            </span>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mr-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Ventas totales</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-info py-1 font-size-lg">
                                                                <div v-if="discrepancia > 0" class="text-success">
                                                                    Sobrante: {{formatear_a_moneda(sobrante)}}
                                                                </div>
                                                                <div v-else-if="discrepancia < 0" class="text-danger">
                                                                    Faltan: {{ formatear_a_moneda(-1 * discrepancia)}}
                                                                </div>
                                                                <div v-else class="text-primary">
                                                                    {{formatear_a_moneda(sobrante)}}
                                                                </div>
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <hr style="margin-top: 10px; margin-bottom: 0; border-top: 1px solid #ddd;">
                                                    </div>
                                                    <div class="container">
                                                        <div class="row">
                                                            <div class="col-12 p-2">
                                                                <div class="row">
                                                                    <div class="col-8 m-auto">
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bolder text-dark">Gastos</label>
                                                                            <input class="form-control form-control-solid h-auto p-2 border-0 rounded-lg" @blur="revisar_formato_entrada('monto_gastos')" @input="recalcular_fondos_y_sobrantes" @click="seleccionar_contenido($event)" type="number" min="1" required pattern="[0-9.]+" v-model="monto_gastos" maxlength="100" placeholder="" />
                                                                            <small class="form-text text-muted">Gastos operativos u otros que salieron directamente de caja</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <hr style="margin-top: 10px; margin-bottom: 0; border-top: 1px solid #ddd;">
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-12 p-2">
                                                                <div class="row">
                                                                    <div class="col-8 m-auto">
                                                                        <div class="form-group">
                                                                            <label class="font-weight-bolder text-dark">Retiros</label>
                                                                            <input class="form-control form-control-solid h-auto p-2 border-0 rounded-lg" @blur="revisar_formato_entrada('monto_retiros')" @input="recalcular_fondos_y_sobrantes" @click="seleccionar_contenido($event)" type="number" min="1" required pattern="[0-9.]+" v-model="monto_retiros" maxlength="100" placeholder="" />
                                                                            <small class="form-text text-muted">Efectivo que salió de caja (no se incluye devolución de cambio al cliente)</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                            <div class="pb-5" data-wizard-type="step-content">
                                                <!--begin::Title-->
                                                <div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
                                                    <!-- <h3 class="font-weight-bolder text-dark font-size-h4">PROCESAR</h3>
                                                    <div class="text-muted font-weight-bold font-size-h5">Marca las columnas que deseas agregar como caracteristicas del producto.</div> -->
                                                    <div class="row">
                                                        <div class="col-12 d-flex align-items-center  p-5">
                                                            <!--begin::Icon-->
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x mr-5"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Dollar.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                        <rect fill="#000000" opacity="0.3" x="11.5" y="2" width="2" height="4" rx="1"/>
                                                                        <rect fill="#000000" opacity="0.3" x="11.5" y="16" width="2" height="5" rx="1"/>
                                                                        <path d="M15.493,8.044 C15.2143319,7.68933156 14.8501689,7.40750104 14.4005,7.1985 C13.9508311,6.98949895 13.5170021,6.885 13.099,6.885 C12.8836656,6.885 12.6651678,6.90399981 12.4435,6.942 C12.2218322,6.98000019 12.0223342,7.05283279 11.845,7.1605 C11.6676658,7.2681672 11.5188339,7.40749914 11.3985,7.5785 C11.2781661,7.74950085 11.218,7.96799867 11.218,8.234 C11.218,8.46200114 11.2654995,8.65199924 11.3605,8.804 C11.4555005,8.95600076 11.5948324,9.08899943 11.7785,9.203 C11.9621676,9.31700057 12.1806654,9.42149952 12.434,9.5165 C12.6873346,9.61150047 12.9723317,9.70966616 13.289,9.811 C13.7450023,9.96300076 14.2199975,10.1308324 14.714,10.3145 C15.2080025,10.4981676 15.6576646,10.7419985 16.063,11.046 C16.4683354,11.3500015 16.8039987,11.7268311 17.07,12.1765 C17.3360013,12.6261689 17.469,13.1866633 17.469,13.858 C17.469,14.6306705 17.3265014,15.2988305 17.0415,15.8625 C16.7564986,16.4261695 16.3733357,16.8916648 15.892,17.259 C15.4106643,17.6263352 14.8596698,17.8986658 14.239,18.076 C13.6183302,18.2533342 12.97867,18.342 12.32,18.342 C11.3573285,18.342 10.4263378,18.1741683 9.527,17.8385 C8.62766217,17.5028317 7.88033631,17.0246698 7.285,16.404 L9.413,14.238 C9.74233498,14.6433354 10.176164,14.9821653 10.7145,15.2545 C11.252836,15.5268347 11.7879973,15.663 12.32,15.663 C12.5606679,15.663 12.7949989,15.6376669 13.023,15.587 C13.2510011,15.5363331 13.4504991,15.4540006 13.6215,15.34 C13.7925009,15.2259994 13.9286662,15.0740009 14.03,14.884 C14.1313338,14.693999 14.182,14.4660013 14.182,14.2 C14.182,13.9466654 14.1186673,13.7313342 13.992,13.554 C13.8653327,13.3766658 13.6848345,13.2151674 13.4505,13.0695 C13.2161655,12.9238326 12.9248351,12.7908339 12.5765,12.6705 C12.2281649,12.5501661 11.8323355,12.420334 11.389,12.281 C10.9583312,12.141666 10.5371687,11.9770009 10.1255,11.787 C9.71383127,11.596999 9.34650161,11.3531682 9.0235,11.0555 C8.70049838,10.7578318 8.44083431,10.3968355 8.2445,9.9725 C8.04816568,9.54816454 7.95,9.03200304 7.95,8.424 C7.95,7.67666293 8.10199848,7.03700266 8.406,6.505 C8.71000152,5.97299734 9.10899753,5.53600171 9.603,5.194 C10.0970025,4.85199829 10.6543302,4.60183412 11.275,4.4435 C11.8956698,4.28516587 12.5226635,4.206 13.156,4.206 C13.9160038,4.206 14.6918294,4.34533194 15.4835,4.624 C16.2751706,4.90266806 16.9686637,5.31433061 17.564,5.859 L15.493,8.044 Z" fill="#000000"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon-->
                                                            </span>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mr-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Ventas totales</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-info py-1 font-size-lg">
                                                                <div v-if="discrepancia > 0" class="text-success">
                                                                    Sobrante: {{formatear_a_moneda(sobrante)}}
                                                                </div>
                                                                <div v-else-if="discrepancia < 0" class="text-danger">
                                                                    Faltan: {{ formatear_a_moneda(-1 * discrepancia)}}
                                                                </div>
                                                                <div v-else class="text-primary">
                                                                    {{formatear_a_moneda(sobrante)}}
                                                                </div>
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <hr style="margin-top: 10px; margin-bottom: 0; border-top: 1px solid #ddd;">
                                                    </div>
                                                    <div class="row row-paddingless pb-5 mt-5">
                                                        <!--begin::Item-->
                                                        <div class="col-6">
                                                            <div class="d-flex align-items-center mr-2">
                                                                <!--begin::Symbol-->
                                                                <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                    <div class="symbol-label">
                                                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Box1.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                                    <polygon fill="#000000" opacity="0.3" points="6 3 18 3 20 6.5 4 6.5"/>
                                                                                    <path d="M6,5 L18,5 C19.1045695,5 20,5.8954305 20,7 L20,19 C20,20.1045695 19.1045695,21 18,21 L6,21 C4.8954305,21 4,20.1045695 4,19 L4,7 C4,5.8954305 4.8954305,5 6,5 Z M9,9 C8.44771525,9 8,9.44771525 8,10 C8,10.5522847 8.44771525,11 9,11 L15,11 C15.5522847,11 16,10.5522847 16,10 C16,9.44771525 15.5522847,9 15,9 L9,9 Z" fill="#000000"/>
                                                                                </g>
                                                                            </svg><!--end::Svg Icon-->
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <!--end::Symbol-->
                                                                <!--begin::Title-->
                                                                <div>
                                                                    <div class="font-size-sm text-muted font-weight-bold">Fondo final en caja</div>
                                                                    <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{ formatear_a_moneda(fondo_final) }}</div>
                                                                </div>
                                                                <!--end::Title-->
                                                            </div>
                                                        </div>
                                                        <!--end::Item-->
                                                        <!--begin::Item-->
                                                        <div class="col-6">
                                                            <div class="d-flex align-items-center mr-2">
                                                                <!--begin::Symbol-->
                                                                <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                                    <div class="symbol-label">
                                                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Info-circle.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                                                    <rect fill="#000000" x="11" y="10" width="2" height="7" rx="1"/>
                                                                                    <rect fill="#000000" x="11" y="7" width="2" height="2" rx="1"/>
                                                                                </g>
                                                                            </svg><!--end::Svg Icon-->
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                                <!--end::Symbol-->
                                                                <!--begin::Title-->
                                                                <div>
                                                                    <div class="font-size-sm text-muted font-weight-bold">Tipo de error</div>
                                                                    <div class="font-size-lg font-weight-bolder" :class="{'text-primary': tipo_error == 'NINGUNO', 'text-success': tipo_error == 'SOBRANTE', 'text-danger': tipo_error == 'FALTANTE'}"
                                                                    >{{ tipo_error }}</div>
                                                                </div>
                                                                <!--end::Title-->
                                                            </div>
                                                        </div>
                                                        <!--end::Item-->
                                                    </div>
                                                    <div class="col-12">
                                                        <hr style="margin-top: 10px; margin-bottom: 0; border-top: 1px solid #ddd;">
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 p-5">
                                                            <div class="row">
                                                            <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bolder text-dark">Fecha del corte</label>
                                                                        <input class="form-control form-control-solid h-auto p-5 border-0 rounded-lg" name="fecha_corte" type="datetime-local" placeholder="Ingrese Fecha" required v-model="fecha_corte"/>
                                                                        <small class="form-text text-muted">Selecciona la fecha en la que se realizó el corte</small>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label class="font-weight-bolder text-dark">Comentarios</label>
                                                                        <textarea class="form-control form-control-solid h-auto p-5 border-0 rounded-lg" v-model="comentarios" rows="3" placeholder="Escribe cualquier comentario que consideres necesario"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                            <!--end: Wizard Step 3-->
                                            <!--begin: Wizard Step 4-->
                                            <div class="pb-5" data-wizard-type="step-content">
                                                <!--begin::Title-->
                                                <div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
                                                    <h3 class="font-weight-bolder text-dark font-size-h4">¡Completado!</h3>
                                                    <div class="text-muted font-weight-bold font-size-h5">Revisa los datos y da click en procesar para finalizar el corte de caja.</div>
                                                    <div class="row">
                                                        <div class="col-6 d-flex align-items-center p-5">
                                                            <!--begin::Icon-->
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x mr-5"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\User.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24"/>
                                                                        <path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                        <path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon-->
                                                            </span>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mr-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Vendedor</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-primary py-1 font-size-lg">
                                                                <div class="text-primary">
                                                                    {{usuario_vendedor}}
                                                                </div>
                                                                
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                        <div class="col-6 d-flex align-items-center p-5">
                                                            <!--begin::Icon-->
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x mr-5"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Bookmark.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                        <path d="M8,4 L16,4 C17.1045695,4 18,4.8954305 18,6 L18,17.726765 C18,18.2790497 17.5522847,18.726765 17,18.726765 C16.7498083,18.726765 16.5087052,18.6329798 16.3242754,18.4639191 L12.6757246,15.1194142 C12.2934034,14.7689531 11.7065966,14.7689531 11.3242754,15.1194142 L7.67572463,18.4639191 C7.26860564,18.8371115 6.63603827,18.8096086 6.26284586,18.4024896 C6.09378519,18.2180598 6,17.9769566 6,17.726765 L6,6 C6,4.8954305 6.8954305,4 8,4 Z" fill="#000000"/>
                                                                    </g>
                                                                </svg>
                                                                <!--end::Svg Icon-->
                                                            </span>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mr-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Sucursal</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-primary py-1 font-size-lg">
                                                                <div class="text-primary">
                                                                    {{sucursal}}
                                                                </div>
                                                                
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                        <div class="col-6 d-flex align-items-center p-5">
                                                            <!--begin::Icon-->
                                                            <i class="fa far fa-calendar text-primary icon-lg mr-5"></i>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mx-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Fecha del corte</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-primary py-1 font-size-lg">
                                                                <div class="text-primary">
                                                                    {{fecha_corte}}
                                                                </div>
                                                                
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                        <div class="col-6 d-flex align-items-center p-5">
                                                            <!--begin::Icon-->
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x mr-5"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Info-circle.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                                        <rect fill="#000000" x="11" y="10" width="2" height="7" rx="1"/>
                                                                        <rect fill="#000000" x="11" y="7" width="2" height="2" rx="1"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon-->
                                                            </span>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mr-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Tipo de error</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-primary py-1 font-size-lg">
                                                                <div class="text-primary" v-if="tipo_error == 'NINGUNO'">
                                                                    {{tipo_error}}
                                                                </div>
                                                                <div class="text-success" v-else-if="tipo_error == 'SOBRANTE'">
                                                                    {{tipo_error}}
                                                                </div>
                                                                <div class="text-danger" v-else-if="tipo_error == 'FALTANTE'">
                                                                    {{tipo_error}}
                                                                </div>
                                                                
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                        <div class="col-12">
                                                            <hr style="margin-top: 10px; margin-bottom: 0; border-top: 1px solid #ddd;">
                                                        </div>
                                                        <div class="col-12 d-flex align-items-center p-5">
                                                            <!--begin::Icon-->
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x mr-5"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Gift.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                        <path d="M4,6 L20,6 C20.5522847,6 21,6.44771525 21,7 L21,8 C21,8.55228475 20.5522847,9 20,9 L4,9 C3.44771525,9 3,8.55228475 3,8 L3,7 C3,6.44771525 3.44771525,6 4,6 Z M5,11 L10,11 C10.5522847,11 11,11.4477153 11,12 L11,19 C11,19.5522847 10.5522847,20 10,20 L5,20 C4.44771525,20 4,19.5522847 4,19 L4,12 C4,11.4477153 4.44771525,11 5,11 Z M14,11 L19,11 C19.5522847,11 20,11.4477153 20,12 L20,19 C20,19.5522847 19.5522847,20 19,20 L14,20 C13.4477153,20 13,19.5522847 13,19 L13,12 C13,11.4477153 13.4477153,11 14,11 Z" fill="#000000"/>
                                                                        <path d="M14.4452998,2.16794971 C14.9048285,1.86159725 15.5256978,1.98577112 15.8320503,2.4452998 C16.1384028,2.90482849 16.0142289,3.52569784 15.5547002,3.83205029 L12,6.20185043 L8.4452998,3.83205029 C7.98577112,3.52569784 7.86159725,2.90482849 8.16794971,2.4452998 C8.47430216,1.98577112 9.09517151,1.86159725 9.5547002,2.16794971 L12,3.79814957 L14.4452998,2.16794971 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon-->
                                                            </span>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mr-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Propinas</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-primary py-1 font-size-lg">
                                                                <div class="text-primary">
                                                                    {{ formatear_a_moneda(total_propina)}}
                                                                </div>
                                                                
                                                                
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                        <div class="col-12 d-flex align-items-center p-5">
                                                            <!--begin::Icon-->
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x mr-5"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Box1.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                        <polygon fill="#000000" opacity="0.3" points="6 3 18 3 20 6.5 4 6.5"/>
                                                                        <path d="M6,5 L18,5 C19.1045695,5 20,5.8954305 20,7 L20,19 C20,20.1045695 19.1045695,21 18,21 L6,21 C4.8954305,21 4,20.1045695 4,19 L4,7 C4,5.8954305 4.8954305,5 6,5 Z M9,9 C8.44771525,9 8,9.44771525 8,10 C8,10.5522847 8.44771525,11 9,11 L15,11 C15.5522847,11 16,10.5522847 16,10 C16,9.44771525 15.5522847,9 15,9 L9,9 Z" fill="#000000"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon-->
                                                            </span>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mr-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Fondo final en caja</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-primary py-1 font-size-lg">
                                                                <div class="text-primary">
                                                                    {{formatear_a_moneda(fondo_final)}}
                                                                </div>
                                                                
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                        <div class="col-12 d-flex align-items-center p-5">
                                                            <!--begin::Icon-->
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x mr-5"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Dollar.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24" height="24"/>
                                                                        <rect fill="#000000" opacity="0.3" x="11.5" y="2" width="2" height="4" rx="1"/>
                                                                        <rect fill="#000000" opacity="0.3" x="11.5" y="16" width="2" height="5" rx="1"/>
                                                                        <path d="M15.493,8.044 C15.2143319,7.68933156 14.8501689,7.40750104 14.4005,7.1985 C13.9508311,6.98949895 13.5170021,6.885 13.099,6.885 C12.8836656,6.885 12.6651678,6.90399981 12.4435,6.942 C12.2218322,6.98000019 12.0223342,7.05283279 11.845,7.1605 C11.6676658,7.2681672 11.5188339,7.40749914 11.3985,7.5785 C11.2781661,7.74950085 11.218,7.96799867 11.218,8.234 C11.218,8.46200114 11.2654995,8.65199924 11.3605,8.804 C11.4555005,8.95600076 11.5948324,9.08899943 11.7785,9.203 C11.9621676,9.31700057 12.1806654,9.42149952 12.434,9.5165 C12.6873346,9.61150047 12.9723317,9.70966616 13.289,9.811 C13.7450023,9.96300076 14.2199975,10.1308324 14.714,10.3145 C15.2080025,10.4981676 15.6576646,10.7419985 16.063,11.046 C16.4683354,11.3500015 16.8039987,11.7268311 17.07,12.1765 C17.3360013,12.6261689 17.469,13.1866633 17.469,13.858 C17.469,14.6306705 17.3265014,15.2988305 17.0415,15.8625 C16.7564986,16.4261695 16.3733357,16.8916648 15.892,17.259 C15.4106643,17.6263352 14.8596698,17.8986658 14.239,18.076 C13.6183302,18.2533342 12.97867,18.342 12.32,18.342 C11.3573285,18.342 10.4263378,18.1741683 9.527,17.8385 C8.62766217,17.5028317 7.88033631,17.0246698 7.285,16.404 L9.413,14.238 C9.74233498,14.6433354 10.176164,14.9821653 10.7145,15.2545 C11.252836,15.5268347 11.7879973,15.663 12.32,15.663 C12.5606679,15.663 12.7949989,15.6376669 13.023,15.587 C13.2510011,15.5363331 13.4504991,15.4540006 13.6215,15.34 C13.7925009,15.2259994 13.9286662,15.0740009 14.03,14.884 C14.1313338,14.693999 14.182,14.4660013 14.182,14.2 C14.182,13.9466654 14.1186673,13.7313342 13.992,13.554 C13.8653327,13.3766658 13.6848345,13.2151674 13.4505,13.0695 C13.2161655,12.9238326 12.9248351,12.7908339 12.5765,12.6705 C12.2281649,12.5501661 11.8323355,12.420334 11.389,12.281 C10.9583312,12.141666 10.5371687,11.9770009 10.1255,11.787 C9.71383127,11.596999 9.34650161,11.3531682 9.0235,11.0555 C8.70049838,10.7578318 8.44083431,10.3968355 8.2445,9.9725 C8.04816568,9.54816454 7.95,9.03200304 7.95,8.424 C7.95,7.67666293 8.10199848,7.03700266 8.406,6.505 C8.71000152,5.97299734 9.10899753,5.53600171 9.603,5.194 C10.0970025,4.85199829 10.6543302,4.60183412 11.275,4.4435 C11.8956698,4.28516587 12.5226635,4.206 13.156,4.206 C13.9160038,4.206 14.6918294,4.34533194 15.4835,4.624 C16.2751706,4.90266806 16.9686637,5.31433061 17.564,5.859 L15.493,8.044 Z" fill="#000000"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon-->
                                                            </span>
                                                            <!--end::Icon-->
                                                            <!--begin::Title-->
                                                            <div class="d-flex flex-column flex-grow-1 mr-2">
                                                                <a href="#" class="font-weight-bold text-dark-75 text-hover-primary font-size-lg mb-1">Corte</a>
                                                                <!-- <span class="text-muted font-weight-bold">Due in 2 Days</span> -->
                                                            </div>
                                                            <!--end::Title-->
                                                            <!--begin::Lable-->
                                                            <span class="font-weight-bolder text-primary py-1 font-size-lg">
                                                                <div v-if="discrepancia > 0" class="text-success">
                                                                    Sobrante: {{formatear_a_moneda(sobrante)}}
                                                                </div>
                                                                <div v-else-if="discrepancia < 0" class="text-danger">
                                                                    Faltan: {{ formatear_a_moneda(-1 * discrepancia)}}
                                                                </div>
                                                                <div v-else class="text-primary">
                                                                    {{formatear_a_moneda(sobrante)}}
                                                                </div>
                                                            </span>
                                                            <!--end::Lable-->
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        
                                                    </div>
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                            <!--end: Wizard Step 4-->
                                            <!--begin: Wizard Actions-->
                                            <div class="d-flex justify-content-between pt-7">
                                                <div class="mr-2">
                                                    <button type="button" class="btn btn-light-primary font-weight-bolder font-size-h6 pr-8 pl-6 py-4 my-3 mr-3" data-wizard-type="action-prev">
                                                    <span class="svg-icon svg-icon-md mr-2">
                                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Left-2.svg-->
                                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                                <rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000)" x="14" y="7" width="2" height="10" rx="1" />
                                                                <path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997)" />
                                                            </g>
                                                        </svg>
                                                        <!--end::Svg Icon-->
                                                    </span>Regresar</button>
                                                </div>
                                                <div>
                                                    <button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-submit" @click="guardar_corte()">Procesar 
                                                        <span class="svg-icon svg-icon-md ml-2">
                                                            <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Right-2.svg-->
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <polygon points="0 0 24 0 24 24 0 24" />
                                                                    <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                    <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                </g>
                                                            </svg>
                                                            <!--end::Svg Icon-->
                                                        </span>
                                                    </button>
                                                    <button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-next">Siguiente
                                                        <span class="svg-icon svg-icon-md ml-2">
                                                            <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Right-2.svg-->
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <polygon points="0 0 24 0 24 24 0 24" />
                                                                    <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                    <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                </g>
                                                            </svg>
                                                            <!--end::Svg Icon-->
                                                        </span>
                                                    </button>
                                                </div>
                                            </div>
                                            <!--end: Wizard Actions-->
                                        </form>
                                        <!--end::Form-->
                                    </div>
                                    <!--end::Container-->
                                </div>
                                <!--end::Wizard 6-->
                            </div>
                            <!--end::Wizard-->
                        </div>
                    </div>
                    <!--end::Container-->
                </div>
                <!--end::Entry-->
            </div>
        </div>
    </div>
</div>


<!-- begin modal cerrar punto de venta-->
<div class="modal fade" id="vue-modal-cerrar-ventas" tabindex="-1" role="dialog" aria-labelledby="vue-modal-cerrar-ventas" aria-hidden="true" data-backdrop="static" >
	<div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-dialog" role="document">
		    <div class="modal-content">
		        <div class="modal-header">
		            <h4 class="modal-title" id="exampleModalLabel">Cerrar las ventas en el punto de venta, hará que no se procesen las próximas ventas en el corte actual</h4>
		        </div>
		            
		        <div class="modal-body">
					<div class="form-group">
						<label> Vendedor Activo</label>
						<input type="text" v-model="usuario_vendedor" class="form-control" disabled>
					</div>
					<div class="form-group">
						<label> Sucursal Activa</label>
						<input type="text" v-model="sucursal" class="form-control" disabled>
					</div>
				</div>
		        <div class="modal-footer">
					<div>
						<label>¿Está seguro de cerrar las ventas?</label>
					</div>
				<div>
				<a type="button" class="btn btn-light-primary font-weight-bold" @click="cancelar()">Cancelar</a>
		            <button type="button" class="btn btn-primary font-weight-bold" @click="cerrar_ventas()">Cerrar punto de venta</button>
					</div>
		        </div>
		    </div>
		</div>
	</div>
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-cajas-pedientes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Cajas pendientes por cerrar</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" >
                <div class="card-body table-responsive"style="height: 50vh;">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas" >
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>VENDEDOR</th>
                                <th>SUCURSAL</th>
                                <th>FECHA APERTURA</th>
                                <th class="text-center">MONTO DE CIERRE</th>
                                <th clasS="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="cajas_pendientes.length > 0">
                                <tr v-for="caja in cajas_pendientes">
                                    <td>
                                        {{ caja.ID }}
                                    </td>
                                    <td>
                                        {{ caja.VENDEDOR }}
                                    </td>
                                    <td>
                                        {{ caja.SUCURSAL }}
                                    </td>
                                    <td>
                                        {{ caja.FECHA_APERTURA }}
                                    </td>
                                    <td class="text-center">
                                        {{ caja.MONTO_APERTURA }}
                                    </td>
                                    
                                    <td class="text-center p-1">
                                        <div class="btn-group dropdown">
                                            <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Opciones
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a v-if="caja.CAJA_ABIERTA == 1 && (caja.FECHA_HORA_CIERRE == null || caja.FECHA_HORA_CIERRE == '') " class="dropdown-item" @click="realizar_cierre_ventas(caja)">Cerrar ventas</a>
                                                <a v-if="caja.ID_CORTE_CAJA == null && caja.CAJA_ABIERTA == 0" class="dropdown-item" @click="realizar_corte_caja(caja)">Realizar corte</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr>
                                    <td colspan="14" class="text-center">
                                        <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                        <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No hay cajas pendientes por cerrar</h5>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>