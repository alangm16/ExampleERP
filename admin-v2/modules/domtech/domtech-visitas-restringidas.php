<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Visitas Restringidas
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center">
                    <span class="text-dark-50 font-weight-bold">Domtech</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
            <!--begin::Buttons-->
            <div class="d-flex">
                <button @click="actualizarTabla()" class="btn btn-outline-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Actualizar">
                    Actualizar
                </button>
            </div>
            <!--end::Buttons-->
        </div>
    </div>
    <!--end::Subheader-->
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid"> 
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Card header-->
                    <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" href="#">
                                        <span class="nav-icon">
                                            <i class="fas fa-clipboard-check"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Lista de cancelados</span>
                                    </a>
                                </li>
                                <!--<li class="nav-item mr-3">
                                    <a class="nav-link" href="./?view=domtech-visitas-agotadas&menu=domtech-visitas-agotadas">
                                        <span class="nav-icon">
                                            <i class="fas fa-hourglass-end"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Visitas agotadas</span>
                                    </a>
                                </li>-->
                            </ul>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card header-->
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table v-cloak class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-visitas">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Fecha salida</th>
                                    <th>Detalles</th>
                                    <th>Editar Detalles</th>
                                </tr>
                            </thead>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
				<!--end::Card-->
            </div>
			<!--end::Container-->
        </div>
		<!--end::Entry-->
    </div>
    <!--end::Content-->
</div>