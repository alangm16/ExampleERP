<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Creador de sitios > Doctores
                </h5>
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!--begin::Actions-->
                <a id="export_excel" class="btn btn-primary btn-hover-primary btn-sm mr-2">
                    <i class="fas fa-download"></i>
                    Descargar excel
                </a>
                <a href="./?view=creadorsitios-doctor&menu=creadorsitios-doctor" class="btn btn-primary btn-hover-primary btn-sm">
                    <i class="fas fa-plus"></i>
                    Nuevo doctor
                </a>
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid flex-column">
        <div id="clevercloud-loanding">
            <img src="assets/images/clevercloud-loader.gif" alt="">
        </div>
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-body pt-15 px-18">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-doctores" width="100%">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Especialidad</th>
                                <th>Cédula</th>
                                <th>Enfermedades tratadas</th>
                                <th>Costo por consulta</th>
                                <th>Ubicacion consultorio</th>
                                <th>No. Consultorio</th>
                                <th>Telefono</th>
                                <th></th>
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