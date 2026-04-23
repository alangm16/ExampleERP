<style>
    .h-85 {
        height: 85% !important;
    }
    .color-venta {
        height: 10px;
        width: 10px;
        display: inline-block;
        border-radius: 96px;
    }
    .a {
        background-color: #356AFF;
    }
    .b {
        background-color: #3BD973;
    }
    .c {
        background-color: #E92828;
    }
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Dashboard de avance</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" :class="[!loanding ? 'd-block' : '']" style="display: none;">
           
            
            <div class="row">
                <div class="col-12">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    Totales
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Total de proyectos</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{PROYECTOS}} </h4>
                                        <p>Proyectos activos</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Total de parques</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.PARQUES}}</h4>
                                        <p>total de parques</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Numero de tecnicos</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.TECNICOS}}</h4>
                                        <p>Tecnicos trabajando</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Aerogeneradores</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.WTGS}}</h4>
                                        <p>WTG´S activos</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Horas totales trabajadas</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.HORAS}}</h4>
                                        <p>Total de horas</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    Horas trabajas en {{current_year}}
                                </h3>
                            </div>
                            <div class="d-flex align-items-center flex-wrap mr-2">
                                <label>Tipo de rango:&nbsp;</label><br>
                                <select  v-model="select_rango">
                                    <option :value = "{selected: 'd'}">Día</option>
                                    <option :value = "{selected: 's'}">Semana</option>
                                    <option :value = "{selected: 'm'}">Mes</option>
                                </select>&nbsp;&nbsp;
                                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                                <label>Rango de fechas:&nbsp;</label><br>
                                <a  class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
                                    <span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
                                    <span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
                                </a>&nbsp;&nbsp;
                                <button class="btn btn-primary btn-primary--icon" @click="obtener_datos" id="botonBuscar">
                                    <span>
                                        <i class="la la-search"></i>
                                        <span>Buscar</span>
                                    </span>
                                </button>&nbsp;&nbsp;
                            </div>
                        </div>
                        <div class="card-body" >
                            <div class="d-flex">
                            </div>
                            <!--begin::Chart-->
                            <div id="chart"></div>
                            <!--end::Chart-->
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
            </div>
            
        </div>
        <!--end::Entry-->
    </div>
</div>