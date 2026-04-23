<style>
    .now-wrap-th {
        white-space: nowrap;
        vertical-align: baseline !important;
    }

    thead tr:nth-child(1) th {
        background: white;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .td-hover:hover {
        cursor: pointer;
    }

    #first_table::-webkit-scrollbar {
        display: none;
    }

    table th,
    table td {
        font-size: 12px !important;
        vertical-align: middle
    }

    .input-table {
        padding: 0.75rem;
        text-align: center;
        width: 100%;
        height: 100%;
        border: none;
        background: transparent;
    }

    .table-info {
        background-color: #ccbaf1 !important;
    }
</style>
<div class="d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    <?= $VISTA->VISTA; ?>
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <div class="max-w-300px mt-0 mb-2 mr-2">
                    <select id="selecAnio" class="form-control selectpicker">
                        <option value="#">Selecciona el año</option>
                        <option v-for="anio in anios" :value="anio">{{anio}}</option>
                    </select>
                </div>
                <div class="max-w-300px mt-0 mb-2">
                    <select id="selecMes" class="form-control selectpicker">
                        <option value="#">Selecciona el mes</option>
                        <option v-for="(mes, index) in meses" :value="index">{{mes}}</option>
                    </select>
                </div>
                <a v-on:click="getValueMes" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!--begin::Actions-->
                <div v-show="showPresupuesto">
                    <a href="#" @click="descargaExcel()" id="export_excel" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
                        <i class="icon text-dark-50 flaticon-download-1"></i> Descargar a Excel
                    </a>
                </div>
                <!--end::Actions-->
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Profile 4-->
            <div class="row" data-sticky-container>
                <!--begin::Content-->
                <div class="col-md-12 col-xl-12">
                    <!--start::Card Historial de ventas-->
                    <div id="historial_ventas" role="tabpanel" aria-labelledby="historial_ventas">
                        <div class="card card-custom" id="card_proveedor">
                            <!--begin::Card-->
                            <div class="card card-custom" id="card_body">
                                <div class="flex-wrap border-0 pt-0 pb-0">
                                    <div class="card-body p-7" id="card-body" style="padding-top: 5px !important; padding-bottom: 5px !important;">
                                        <div class="col-md-12 pl-0">
                                            <div v-show="showPresupuesto" class="table-responsive" style="height: 65vh" id="second-table">
                                                <table class="table" style="height: 20vh">
                                                    <thead class="thead">
                                                        <tr>
                                                            <th class="now-wrap-th text-center" scope="col">Tienda</th>
                                                            <th class="now-wrap-th text-center" scope="col">Inflación</th>
                                                            <th class="now-wrap-th text-center" scope="col">Crecimiento</th>
                                                            <th class="now-wrap-th text-center" scope="col">Barra</th>
                                                            <th class="now-wrap-th text-center" scope="col"># Vendedores</th>
                                                            <th class="now-wrap-th text-center" scope="col">Fecha referencia</th>
                                                            <th class="now-wrap-th text-center" scope="col">Referencia barra s/Imp</th>
                                                            <th class="now-wrap-th text-center" scope="col">Referencia piso s/Imp</th>
                                                            <th class="now-wrap-th text-center" scope="col">Referencia TAE s/Imp</th>
                                                            <th class="now-wrap-th text-center" scope="col">Referencia subtotal</th>
                                                            <th class="now-wrap-th text-center" scope="col">Referencia impuestos</th>
                                                            <th class="now-wrap-th text-center" scope="col">Referencia total</th>
                                                            <th class="now-wrap-th text-center" scope="col">Presupuesto barra s/imp</th>
                                                            <th class="now-wrap-th text-center" scope="col">Presupuesto piso s/imp</th>
                                                            <th class="now-wrap-th text-center" scope="col">TAE s/Imp</th>
                                                            <th class="now-wrap-th text-center" scope="col">Presupuesto subtotal s/imp</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(tienda, indexT) in tiendas">
                                                            <th class="now-wrap-th text-center p-0" scope="col"><a class="text-black" :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.TCLAVE" target="_blank">{{tienda.TNOMBRE}}</a></th>
                                                            <th class="now-wrap-th text-center td-hover p-0" scope="col">{{obtenerInflacion(indexT)}}%</th>
                                                            <th class="now-wrap-th text-center td-hover p-0" scope="col">{{obtenerCrecimiento(indexT)}}%</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">{{obtenerBarra(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">{{obtenerVendedores(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">{{obtenerFechaRef(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerBarraRef(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerPisoRef(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerTAERef(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerSubtotalRef(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerImpuestosRef(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerTotalRef(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerBarraPr(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerPisoPr(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerTAEPr(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerSubtotalPr(indexT)}}</th>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>



                                        <div v-if="showPresupuesto"></div>
                                        <div v-else class="alert alert-light" role="alert">Selecciona un año y mes para consultar un presupuesto</div>
                                    </div>
                                </div>
                                <div v-show="showPresupuesto" class="table-responsive" style="height: 0vh" id="excel-table">
                                            <table class="table" style="height: 0vh">
                                                <thead class="thead">
                                                    <tr>
                                                        <th class="now-wrap-th text-center" scope="col">Tienda</th>
                                                        <th class="now-wrap-th text-center" scope="col">Inflación</th>
                                                        <th class="now-wrap-th text-center" scope="col">Crecimiento</th>
                                                        <th class="now-wrap-th text-center" scope="col">Barra</th>
                                                        <th class="now-wrap-th text-center" scope="col"># Vendedores</th>
                                                        <th class="now-wrap-th text-center" scope="col">Fecha referencia</th>
                                                        <th class="now-wrap-th text-center" scope="col">Referencia barra s/Imp</th>
                                                        <th class="now-wrap-th text-center" scope="col">Referencia piso s/Imp</th>
                                                        <th class="now-wrap-th text-center" scope="col">Referencia TAE s/Imp</th>
                                                        <th class="now-wrap-th text-center" scope="col">Referencia subtotal</th>
                                                        <th class="now-wrap-th text-center" scope="col">Referencia impuestos</th>
                                                        <th class="now-wrap-th text-center" scope="col">Referencia total</th>
                                                        <th class="now-wrap-th text-center" scope="col">Presupuesto barra s/imp</th>
                                                        <th class="now-wrap-th text-center" scope="col">Presupuesto piso s/imp</th>
                                                        <th class="now-wrap-th text-center" scope="col">TAE s/Imp</th>
                                                        <th class="now-wrap-th text-center" scope="col">Presupuesto subtotal s/imp</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(tienda, indexT) in tiendas">
                                                        <th class="now-wrap-th text-center p-0" scope="col"><a class="text-black" :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.TCLAVE" target="_blank">{{tienda.TNOMBRE}}</a></th>
                                                        <th class="now-wrap-th text-center td-hover p-0" scope="col">{{obtenerInflacion(indexT)}}%</th>
                                                        <th class="now-wrap-th text-center td-hover p-0" scope="col">{{obtenerCrecimiento(indexT)}}%</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n">{{obtenerBarra(indexT)}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n">{{obtenerVendedores(indexT)}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="d">{{obtenerFechaRef(indexT)}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerBarraRef(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerPisoRef(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerTAERef(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerSubtotalRef(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerImpuestosRef(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerTotalRef(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerBarraPr(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerPisoPr(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerTAEPr(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                        <th class="now-wrap-th text-center p-0" scope="col" data-t="n" data-num-fmt="$#,##0_);($#,##0)">{{obtenerSubtotalPr(indexT).toString().replace(/[,\s]/g, '')}}</th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                <!--end::Card-->
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Content-->
            </div>
            <!--end::Profile 4-->
        </div>
        <!--end::Container-->
    </div>
</div>