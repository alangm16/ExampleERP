<?= $_REQUEST['dia'] ? '<script>var dia = ' . $_REQUEST['dia'] . '</script>' : '<script>var dia = 1; </script>' ?>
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
                    Reservaciones
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                <form class="quick-search-form">
                    <div class="d-flex align-items-center flex-wrap mr-2">
                        
                        <!-- Zona -->
                        <div class="d-flex align-items-center flex-wrap mr-2">
                            <div class="mr-2">
                                <select class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" id="filtro_zona" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una zona" v-model="zonaElegida">
                                    <option value=""> Zonas </option>
                                    <option value="driving zone"> Bahías </option>
                                    <option value="simulador"> Simulador </option>
                                    <option value="mini-golf"> Mini Golf </option>
                                </select>
                            </div>
                        </div>
                        <!-- Calendario -->
                        <div class="ml-2 btn-group">
                            <button class="btn btn-secondary font-weight-bold btn-sm dropdown-toggle" type="button" 
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                + <i class="fas fa-filter icon-sm"></i> Fechas
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg" style="min-width: 35vw;">
                                <form class="px-8 py-8">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label>A partir de la fecha ...</label>
                                                <input type="date" class="form-control form-control-sm" v-model="fecha_Inicial">
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label>Hasta la fecha ...</label>
                                                <input type="date" class="form-control form-control-sm" v-model="fecha_Final">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <div class="ml-2 btn-group">
                            <button class="btn btn-primary ml-2" @click="obtenerFacturas()">
                                Buscar
                            </button>
                        </div>

                        <div class="ml-2 btn-group">
                            <form class="quick-search-form">
                                <div class="form-group m-0">
                                    <div class="d-flex align-items-center" id="kt_subheader_search">
                                        <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{rango_fechas_reserva}}</span>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                </form>
                </div>
                <!--end::Search Form-->
            </div>
            <!-- <label>ID de la reservación</label> -->
            <!-- Input id -->
            <div class="input-icon input-icon-right">
                <input v-model="busqueda_term" @keyup.enter="buscarReserva()" type="text" id="busqueda_term" class="form-control" placeholder="ID de la reservación">
                <span>
                    <i class="flaticon2-search-1 icon-md"></i>
                </span>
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
                            <li v-for="dia in dias" class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[dia.INDEX === dia_selected ? 'active' : '']" :href="'?view=golfhub-reservaciones&menu=golfhub-reservaciones&dia=' + dia.INDEX">
                                    <span class="nav-text font-size-lg">{{dia.NOMBRE}}</span>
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
                                <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-reservaciones">
                                    <thead>
                                        <tr>
                                            <th>Fecha y hora</th>
                                            <th>Cliente</th>
                                            <th>Zona</th>
                                            <th>Total</th>
                                            <th></th>
                                            <th>Bahias reservadas</th>
                                            <th>ID (QR)</th>
                                            <th>Teléfono</th>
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