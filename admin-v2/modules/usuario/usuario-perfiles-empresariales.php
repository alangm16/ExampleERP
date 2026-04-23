
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Empresas BUZZ</h5>
        </div>
        <!--end::Info-->
        <!--begin::Toolbar-->
        <div class="d-flex align-items-center">
            <!--begin::Actions-->
            <a href="#" id="export_excel" class="btn btn-light-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Exportar a excel">
                <i class="fas fa-download"></i>
                Exportar a excel
            </a>

            <a href="./?view=usuario-perfil-empresarial&menu=usuario-perfil-empresarial"  class="btn btn-primary btn-sm" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo usuario">
                <i class="fas fa-plus"></i>
                Nueva empresa
            </a>
            <!--end::Actions-->
        </div>
        <!--end::Toolbar-->
    </div>
</div>
<!--begin::Entry-->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container" v-cloak> 
            <!--begin::Card-->
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-body">
                        <!--begin: Datatable-->
                        <table data-order='[[ 0, "desc" ]]' class="table table-separate table-hover table-head-custom table-checkable" id="datatable-empresas">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>Nombre</th>
                                    <th>Permalink</th>
                                    <th>Hashtag</th>
                                    <th>Miembro desde...</th>
                                    <th>Editar</th>
                                </tr>
                            </thead>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
</div>
<!--end::Entry-->
