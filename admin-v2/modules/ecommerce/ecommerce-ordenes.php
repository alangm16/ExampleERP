<?= $_REQUEST['id_tab'] ? '<script>var id_tab = '.$_REQUEST['id_tab'].'</script>' : '<script>var id_tab = 1; </script>'?>
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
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
                    E-commerce: Órdenes de compra
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Revisa y gestiona tus órdenes de compra</span>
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
                <!--begin::Card header-->
                <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                    <!--begin::Toolbar-->
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 1 ? 'active' : '']" href="?view=ecommerce-ordenes&menu=ecommerce-ordenes&id_tab=1">
                                    <span class="nav-text font-size-lg">Creadas</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3" v-if="tipo_ecommerce == 'ENABLE_B2B'">
                                <a class="nav-link" v-bind:class="[id_tab === 10 ? 'active' : '']" href="?view=ecommerce-ordenes&menu=ecommerce-ordenes&id_tab=10">
                                    <span class="nav-text font-size-lg">Pendiente de confirmación</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3" v-if="tipo_ecommerce == 'ENABLE_B2B'">
                                <a class="nav-link" v-bind:class="[id_tab === 11 ? 'active' : '']" href="?view=ecommerce-ordenes&menu=ecommerce-ordenes&id_tab=11">
                                    <span class="nav-text font-size-lg">Pendiente de pago</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 2 ? 'active' : '']" href="?view=ecommerce-ordenes&menu=ecommerce-ordenes&id_tab=2">
                                    <span class="nav-text font-size-lg">Pagadas</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 3 ? 'active' : '']" href="?view=ecommerce-ordenes&menu=ecommerce-ordenes&id_tab=3">
                                    <span class="nav-text font-size-lg">Preparando</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 4 ? 'active' : '']" href="?view=ecommerce-ordenes&menu=ecommerce-ordenes&id_tab=4">
                                    <span class="nav-text font-size-lg">Enviadas</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3" v-if="recoger===1">
                                <a class="nav-link" v-bind:class="[id_tab === 9 ? 'active' : '']" href="?view=ecommerce-ordenes&menu=ecommerce-ordenes&id_tab=9">
                                    <span class="nav-text font-size-lg">Recoger en tienda</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 5 ? 'active' : '']" href="?view=ecommerce-ordenes&menu=ecommerce-ordenes&id_tab=5">
                                    <span class="nav-text font-size-lg">Entregadas</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 6 ? 'active' : '']" href="?view=ecommerce-ordenes&menu=ecommerce-ordenes&id_tab=6">
                                    <span class="nav-text font-size-lg">Canceladas</span>
                                </a>
                            </li>
                            <!--end::Item-->
                        </ul>
                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <form class="form" id="kt_form">
                    <div class="tab-content">
                        <!--begin::Tab-->
                        <div class="tab-pane show active px-7" role="tabpanel">
                            <!--begin::Row-->
                            <div class="card-body">
                                <!--begin: Datatable-->
                                <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-ordenes">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Email</th>
                                            <th>Tipo</th>
                                            <th>Estado</th>
                                            <th>Municipio</th>
                                            <th>Fecha de órden</th>
                                            <th>Ajustes</th>
                                        </tr>
                                    </thead>
                                </table>
                                <!--end: Datatable-->
                            </div>      
                            <!--end::Row-->
                        </div>
                        <!--end::Tab-->
                    </div>
                </form>
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
</div>
