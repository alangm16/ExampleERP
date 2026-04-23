<script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>

<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <!--begin::Title-->

                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Conectar Tarjeta BUZZ
                </h5>

                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->

                <!--end::Search Form-->
            </div>
            <!--end::Info-->
            <div class="dropdown dropdown-inline ml-2">
                <button type="button" class="btn btn-success font-weight-bold btn-sm btn-icon" type="button" @click="saveTrendyCard()">
                    <i class="fas fa-save"></i>
                </button>
            </div>
        </div>
    </div>
    <!--begin::Entry-->
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container">
                <!--begin::Card-->
                <div class="card card-custom gutter-b">
                    <div class="card-header flex-wrap border-0">
                        <div class="card-body">
                            <h4 class="header-title mb-3">Activa Tarjeta BUZZ</h4>
                            <div class="mb-3 row justify-content-center">
                                <div class="col-2"></div>
                                <div class="row col col-sm-12 justify-content-xs-center">
                                    <div class="col-sm-3"></div>
                                    <div class="col-xs-12 col-sm-5 col-xxl-3 d-flex align-items-center justify-content-center p-1 "><img src="../admin-v2/assets/images/BUZZ_Cards.svg" class="w-50"></div>

                                    <!--<div class=" col-sm-3 d-flex align-items-center justify-content-center"><a href="https://shop.hola.buzz/" type="button" class="btn btn-primary rounded-pill">¡Obtener Tarjeta!</a></div>-->

                                </div>
                                <div class="col-2"></div>
                            </div>

                            <form>
                                <div class="row">
                                    <div class="col-xl-2"></div>
                                    <div class="col-xl-7">
                                        <div v-cloak>
                                            <div class="col-12 mt-10 p-10 rounded border">
                                                <h3 class="mb-10 font-weight-bold text-dark mb-10 text-center">
                                                    Introduce tus datos
                                                </h3>
                                                <hr class="w-100">
                                                <div class="form-group row">
                                                    <div class="col-11">
                                                        <label>E-mail:</label>
                                                        <div class="input-group">
                                                            <input v-model="cliente.EMAIL" type="txt" class="form-control" placeholder="E-mail" disabled />
                                                            <div class="input-group-append">
                                                                <button class="btn btn-outline-primary" @click="buscarCliente(cliente)" data-toggle="tooltip" data-placement="top" title="Buscar cliente"><i class="fas fa-search"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-11">
                                                        <label>Nombre:</label>
                                                        <input v-model="cliente.NOMBRE" :value="cliente.ID" type="txt" class="form-control" placeholder="Nombre completo" disabled />
                                                    </div>
                                                    <div class="col-11">
                                                        <label for="clave" class="col-sm-4 col-xl-3 col-form-label text-md-end">
                                                        Código único&nbsp;
                                                            <span class="iconify" data-icon="akar-icons:question" data-toggle="tooltip" data-placement="bottom" title="Ingresa el código que se te proporcionó." id="tooltip-clave" style="color: gray; font-size: 18px; margin-top: -4px">
                                                            </span>
                                                        </label>
                                                            <input class="form-control" v-model="clave"  :value="clave">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!--end::Card-->
                <div class="modal fade" id="modal-buscar-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-reservar-bahia-label" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal-reservar-bahia-label">Buscar Cliente</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <i aria-hidden="true" class="ki ki-close"></i>
                                </button>
                            </div>
                            <div class="modal-body">

                                <form class="quick-search-form">
                                    <div class="form-group">
                                        <label>E-mail</label>
                                        <div class="input-icon input-icon-right">
                                            <input v-model="cliente_buscado.TERM" type="text" class="form-control" placeholder="E-mail de cliente" autofocus>
                                            <span>
                                                <i class="flaticon2-search-1 icon-md"></i>
                                            </span>
                                        </div>
                                    </div>
                                </form>

                                <!-- dropdown:beggin -->
                                <div v-if="search_cliente_error" class="text-muted text-center">
                                    {{search_cliente_message}}
                                </div>
                                <div class="text-center" v-if="loading_cliente">
                                    <div class="spinner-border" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </div>
                                <div v-show="clientes_encontrados.length > 0" class="font-size-sm text-primary font-weight-bolder text-uppercase mb-2">
                                    CLIENTES
                                </div>
                                <div v-show="clientes_encontrados.length > 0" id="clientes_items" class="quick-search-wrapper scroll ps ps--active-y" data-scroll="true" data-height="200" style="height: 200px; overflow: hidden;">
                                    <div class="quick-search-result">
                                        <div class="mb-10">
                                            <!-- Cliente item -->
                                            <div v-for="cliente_encontrado in clientes_encontrados" class="d-flex align-items-center flex-grow-1 mb-2">
                                                <div class="symbol symbol-30 bg-transparent flex-shrink-0">
                                                    <!-- <img src="https://preview.keenthemes.com/metronic/theme/html/demo1/dist/assets/media/svg/files/doc.svg" alt=""> -->
                                                    <div class="symbol symbol-40 symbol-light-dark flex-shrink-0">
                                                        <span class="symbol-label font-size-h4 font-weight-bold">
                                                            {{cliente_encontrado.NOMBRE[0]}}
                                                        </span>
                                                    </div>

                                                </div>
                                                <div @click="elegirCliente(cliente_encontrado)" class="d-flex flex-column ml-3 mt-2 mb-2 c-pointer">
                                                    <a class="font-weight-bold text-dark text-hover-primary">
                                                        {{cliente_encontrado.NOMBRE}}
                                                    </a>
                                                    <span class="font-size-sm font-weight-bold text-muted">
                                                        {{cliente_encontrado.EMAIL}}
                                                    </span>
                                                </div>
                                            </div>
                                            <!-- End: Cliente item -->
                                        </div>
                                    </div>
                                </div>
                                <!-- dropdown:end -->
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Container-->
            </div>
            <!--end::Entry-->
        </div>
    </div>
</div>