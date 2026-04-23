<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Sitio web > Encuestas de satisfacción
                </h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <div id="kt_subheader_search" class="d-flex align-items-center">
                    <span id="kt_subheader_total" class="text-dark-50 font-weight-bold">Ve las respuestas a las encuestas de satisfacción </span>
                </div>
                <!--end::Title-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
        </div>
    </div>
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                <!--begin::Card body-->
                <div class="card-body">
                    <div class="tab-pane fade show px-md-7" v-for="(respuesta, index) in respuestas">
                        <ul style="list-style: none">
                            <li><h3>{{respuesta.fecha}}</h3></li>
                                <ul style="list-style: none">
                                    <li><h4>{{respuesta.pregunta}}{{respuesta.resp}}</h4></li>
                                </ul>
                        </ul>
                    </div>
                <!--begin::Card body-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
</div>