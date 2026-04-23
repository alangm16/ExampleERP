<script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>
<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" style="height: 70px;">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2" style="width: 90%;">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Estadisticas Empresariales
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <!--end::Search Form-->
                <div class="max-w-300px" style="width: 20%; margin-left: 5px;">
                    <select id="empresa-select" v-model="selectedEmpresa" class="custom-select" :disabled="buscadorEmpresaOff">
                        <option v-for="empresa in empresas" :key="empresa.ID" :value="empresa.ID">
                            {{ empresa.NOMBRE }}
                        </option>
                    </select>
                </div>
                <div class="max-w-300px" style="width: 20%; margin-left: 30px;">
                    <select id="usuario-select" v-model="selectedUsuario" class="custom-select" :disabled="buscadorOff">
                        <option v-for="usuario in usuarios" :key="usuario.ID" :value="usuario.ID">{{ usuario.NOMBRE }}</option>
                    </select>
                </div>
                <!-- begin::Date range -->
                <a class="btn btn-sm btn-light font-weight-bold ml-5" id="date_range_picker" data-toggle="tooltip" title="Selecciona fechas" data-placement="right">
                    <span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
                    <span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Seleccionar fechas</span>
                </a>
                <!-- end::Date range -->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;" id="vue-content">
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Card header-->
                    <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <!--begin::Item-->
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" data-toggle="tab" href="#vista_general" @click="clickGeneral">
                                        <span class="nav-icon">
                                            <span class="svg-icon">
                                                <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Clipboard-list.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3" />
                                                        <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000" />
                                                        <rect fill="#000000" opacity="0.3" x="10" y="9" width="7" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="7" y="9" width="2" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="7" y="13" width="2" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="10" y="13" width="7" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="7" y="17" width="2" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="10" y="17" width="7" height="2" rx="1" />
                                                    </g>
                                                </svg>
                                                <!--end::Svg Icon-->
                                            </span>
                                        </span>
                                        <span class="nav-text font-size-lg">General</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3">
                                    <a class="nav-link" data-toggle="tab" href="#vistas_empresas" @click="clickEmpresa">
                                        <span class="nav-icon">
                                            <span class="svg-icon">
                                                <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Clipboard-list.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3" />
                                                        <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000" />
                                                        <rect fill="#000000" opacity="0.3" x="10" y="9" width="7" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="7" y="9" width="2" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="7" y="13" width="2" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="10" y="13" width="7" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="7" y="17" width="2" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="10" y="17" width="7" height="2" rx="1" />
                                                    </g>
                                                </svg>
                                                <!--end::Svg Icon-->
                                            </span>
                                        </span>
                                        <span class="nav-text font-size-lg">Empresas</span>
                                    </a>
                                </li>
                                <!--end::Item-->
                                <!--begin::Item-->
                                <li class="nav-item mr-3">
                                    <a class="nav-link" data-toggle="tab" href="#usuarios_empresariales" @click="clickUsuarios">
                                        <span class="nav-icon">
                                            <span class="svg-icon">
                                                <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Clipboard-list.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3" />
                                                        <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000" />
                                                        <rect fill="#000000" opacity="0.3" x="10" y="9" width="7" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="7" y="9" width="2" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="7" y="13" width="2" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="10" y="13" width="7" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="7" y="17" width="2" height="2" rx="1" />
                                                        <rect fill="#000000" opacity="0.3" x="10" y="17" width="7" height="2" rx="1" />
                                                    </g>
                                                </svg>
                                                <!--end::Svg Icon-->
                                            </span>
                                        </span>
                                        <span class="nav-text font-size-lg">Usuarios Empresariales</span>
                                    </a>
                                </li>
                                <!--end::Item-->

                            </ul>
                        </div>
                        <!--end::Toolbar-->

                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body">
                        <form class="form">
                            <div class="tab-content">
                                <!--begin::Tab-->
                                <!-- Vista General -->
                                <div class="tab-pane show active px-7" id="vista_general" role="tabpanel">
                                    <div class="card card-custom gutter-b">
                                        <div class="card-header flex-wrap border-0">
                                            <div class="card-body">
                                                <h3>General</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center">
                                        <div class="col-md-6">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label">Cantidad de usuarios por empresa</h3>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_usuarios_by_empresa"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label">Usuarios con mas visitas</h3>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_usuarios_mas_visitas_general"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center">
                                        <div class="col-md-6">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label">Empresas con mas visitas</h3>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_empresas_usuarios_mas_visitas_general"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end::Tab-->
                                <!--begin::Tab-->
                                <div class="tab-pane px-7" id="vistas_empresas" role="tabpanel">
                                    <div class="card card-custom gutter-b">
                                        <div class="card-header flex-wrap border-0">
                                            <div class="card-body">
                                                <h3 v-show="!selectedEmpresa">Número total de visitas a usuarios empresariales: {{ estadisticas.totalVistasEmp }}</h3>
                                                <h3 :hidden="!selectedEmpresa">Número total de visitas a usuarios de {{ nameEmpresa }}: {{ estadisticas.totalVistasEmp }}</h3>
                                                <h4>Nuevos Usuarios: {{ estadisticas.nuevosUsuarios }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center">
                                        <div class="col-md-6">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label" v-if="!nameEmpresa">Visitas a usuarios empresariales</h3>
                                                        <h3 class="card-label" v-else>Visitas a usuarios de {{nameEmpresa}}</h3>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_empresas"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label">
                                                            Usuarios nuevos
                                                            <span v-if="selectedEmpresa">
                                                                por fecha de: {{ selectedDates.rango }} de {{ nameEmpresa }}
                                                            </span>
                                                            <span v-else>
                                                                en el último mes
                                                            </span>
                                                        </h3>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_usuarios_nuevos"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6" v-show="selectedEmpresa">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label">Usuarios con mas visitas de {{nameEmpresa}}</h3>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_topusuarios"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6" v-show="selectedEmpresa">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label">Visitas a usuario de {{nameEmpresa}} de: {{selectedDates.rango}}</h3>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_visitas_empresa_rango"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--end::Tab-->
                                <div class="tab-pane px-7" id="usuarios_empresariales" role="tabpanel">
                                    <!--begin::Row-->
                                    <div class="card card-custom gutter-b">
                                        <div class="card-header flex-wrap border-0">
                                            <div class="card-body">
                                                <h1>Perfil: {{nombreUsuario}}</h1>
                                                <h3>Número total de visitas: al perfil: {{estadisticas.totalVistasUsuario}}</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center">
                                        <div class="col-md-6" v-if="mostrarGraficas">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label">Visitas a Perfil</h3>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_usuarios_perfil"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6" v-if="mostrarGraficas">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label">Clics a Mosaicos</h3>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_mosaicos"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6" v-show="selectedUsuario">
                                            <div class="card card-custom gutter-b">
                                                <div class="card-header h-auto">
                                                    <div class="card-title">
                                                        <h3 class="card-label">Visitas por fecha de: {{selectedDates.rango}}</h3>
                                                    </div>
                                                    <div class="card-title">
                                                        <h4 class="card-label">Total de visitas: {{estadisticas.visitasRango.series[0]}}</h4>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="chart_visitas_rango"></div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <!--end::Row-->
                                </div>
                                <!--begin::Tab-->

                                <!--end::Tab-->
                            </div>
                        </form>
                    </div>
                    <!--begin::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
    </div>
</div>