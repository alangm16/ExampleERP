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
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak style="padding: 0px; position: relative;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
                <!--end::Page Title-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" :class="[!loanding ? 'd-block' : '']" style="display: none;">
            <div class="row">
                <div class="col-lg-3">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b h-85">
                        <div class="card-body p-0">
                            <!--begin::Chart-->
                            <div id="ingresos_totales" class="pt-4"></div>
                            <!--end::Chart-->
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
                <div class="col-lg-3">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b h-85">
                        <div class="card-body p-0">
                            <!--begin::Chart-->
                            <div id="costos_totales" class="pt-4"></div>
                            <!--end::Chart-->
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
                <div class="col-lg-3">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b h-85">
                        <div class="card-body p-0">
                            <!--begin::Chart-->
                            <div id="ganancias_totales" class="pt-4"></div>
                            <!--end::Chart-->
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
                <div class="col-lg-3">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b h-85">
                        <div class="card-body">
                            <div v-show="MARGEN.MARGEN" class="d-flex flex-column align-items-center justify-content-center h-100">
                                <h3>{{MARGEN.MARGEN}}%</h3>
                                <h4>Margen</h4>
                                <h5>{{current_year}}</h5>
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
                                    Ventas por mes {{current_year}}
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <!--begin::Chart-->
                            <div id="ventas_por_mes"></div>
                            <!--end::Chart-->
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
                                    Totales
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Total de tiendas</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.CANT_TIENDAS}}</h4>
                                        <p>Tiendas con ventas</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Total de proveedores</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.CANT_PROVEEDORES_ACTIVOS}}</h4>
                                        <p>Proveedores activos</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                              <!--   <div class="col-lg-3">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded">
                                        <!--begin::Content-->
                                      <!--   <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Productos activos</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.CANT_PRODUCTOS_ACTIVOS}}</h4>
                                        <p>Productos con ventas</p> -->
                                         <!--end::Content-->
                                   <!--  </div>
                                </div> --> 
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Productos con ventas</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.CANT_PRODUCTOS_VENDIDOS}}</h4>
                                        <p>Productos sin ventas</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Productos sin ventas</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{totales.CANT_PRODUCTOS_SIN_VENTAS}}</h4>
                                        <p>Tiendas con ventas</p>
                                        <!--end::Content-->
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="text-center shadow-sm p-3 mb-5 bg-white rounded" style="min-height: 210px;">
                                        <!--begin::Content-->
                                        <span class="font-size-h4 d-block d-block font-weight-boldest text-dark-75 py-2">Ventas totales de ayer</span>
                                        <h4 class="font-size-h6 d-block d-block font-weight-bold mb-7 text-dark-50">{{ TOTAL_YESTERDAY}}</h4>
                                        <p>Total de ventas del dia de ayer</p>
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
                                    Ventas por sucursal {{current_year}}
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex">
                                <p class="mr-4">A <span class="color-venta a"></span></p>
                                <p class="mr-4">B <span class="color-venta b"></span></p>
                                <p>C <span class="color-venta c"></span></p>
                            </div>
                            <!--begin::Chart-->
                            <div id="ventas_por_sucursal"></div>
                            <!--end::Chart-->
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
                                    Top {{top_productos}} productos más vendidos
                                </h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <!--begin::Chart-->
                            <div id="productos_mas_vendidos"></div>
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