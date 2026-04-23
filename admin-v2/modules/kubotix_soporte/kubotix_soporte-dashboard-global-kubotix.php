<div id="vue-app-kubotix-estadisticas" class="content flex-column-fluid py-0" style="margin-top: -6vh;" v-cloak>
    <div class="container-fluid">
        <div class="card card-custom custom-margin card-body" style="min-height: 75vh;">
            <!-- Cabeceras -->
            <div class="d-flex">
                <!--begin: Info-->
                <div class="flex-grow-1">
                    <!--begin: Title-->
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <div class="mr-3">
                            <h1 class="d-flex align-items-center text-dark font-size-h1 font-weight-bold mr-3">
                                Estadísticas Kubotix
                            </h1>
                        </div>
                    </div>
                    <!--end: Title-->
                    <!--begin: Content-->
                    <div class="d-flex align-items-center flex-wrap justify-content-between">
                        <div class="d-flex flex-wrap align-items-center py-2">
                            <div class="d-flex align-items-center mr-10">
                                <div class="mr-6">
                                    <div class="font-weight-bold mb-2 text-center">Mes del reporte:</div>
                                    <input id="datepicker-input"class="form-control form-control-sm text-center rounded"type="text"placeholder="Selecciona un mes" style="cursor: pointer;" >
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end: Content-->
                </div>
                <!--end: Info-->
            </div>

            <div class="separator separator-solid my-7"></div>

            <!-- Sin datos -->
            <div class="row" v-if="!estadisticas">
                <div class="col">
                    <p>Seleccione un mes para el reporte de estadística</p>
                </div>
            </div>

            <div class="row row-paddingless" v-else>
                <!-- Card Vistas más utilizadas -->                
                <div class="col-lg-5">
                    <div class="card card-custom card-stretch gutter-b shadow p-3 mb-5 bg-white rounded ">
                        <!--begin::Header-->
                        <div class="card-header border-0 py-5">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label font-weight-bolder text-dark">Vistas más utilizadas.</span>
                            </h3>
                        </div>
                        <!--begin::Body-->
                        <div class="card-body pt-2">
                            <!--begin::Table-->
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <thead> <!-- Encabezado -->
                                        <tr>
                                            <th></th>
                                            <th class="h5">Nombre</th>
                                            <th class="h5 text-right">Total de visitas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!--begin::Item-->
                                        <tr v-for="vista in estadisticas.VISTAS_MAS_USADAS" :key="vista.NOMBRE">
                                            <td class="w-40px align-middle pb-6 pl-0 pr-2">
                                                <!--begin::Symbol-->
                                                <div class="symbol symbol-35 symbol-light-primary mr-4 flex-shrink-0">
                                                    <div class="symbol-label">
                                                        <span class="svg-icon svg-icon-lg svg-icon-primary">
                                                            <i class="flaticon2-browser-1 icon-2x text-primary font-weight-bold"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="font-size-lg text-dark-75 align-middle  pb-6">
                                                <p class="text-dark-75 text-hover-primary mb-1 font-size-lg">
                                                    {{ vista.NOMBRE }}
                                                </p>
                                            </td>
                                            <td class="font-size-lg text-dark-75 text-right align-middle pb-6">
                                                {{ vista.TOTAL_DE_VISITAS }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-1"></div>

                <div class="col-md-5">
                    <div class="d-flex flex-column flex-wrap">
                        <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                            <span class="mr-4">
                                <i class="flaticon2-pie-chart icon-10x text-muted font-weight-bold"></i>
                            </span>
                            <div class="d-flex flex-column text-dark-75">
                                <span class="font-weight-bolder h2">Instancias activas</span>
                                <span class="font-size-h1">
                                    <span class="text-dark-50 font-weight-bold"></span>
                                    {{ estadisticas.INSTANCIAS_KUBOTIX_ACTIVAS }}
                                </span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center flex-lg-fill mr-5 my-5">
                            <span class="mr-4">
                                <i class="flaticon2-line-chart icon-10x text-muted font-weight-bold"></i>
                            </span>
                            <div class="d-flex flex-column text-dark-75">
                                <span class="font-weight-bolder h2">Tasa de retención</span>
                                <span class="font-size-h1">
                                    <span class="text-dark-50 font-weight-bold"></span>
                                    {{ PORCENTAJE_RETENCION_CLIENTES }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>