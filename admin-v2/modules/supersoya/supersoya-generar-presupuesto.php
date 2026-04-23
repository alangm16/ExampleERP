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
                        <option :value="anioAct">{{anioAct}}</option>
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
            <!--begin::Dropdown-->
				<div class="dropdown dropdown-inline ml-2">
					
				</div>
				<!--end::Dropdown-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
                <!-- <div v-show="showPresupuesto">
                    <a href="#" @click="descargaExcel()" id="export_excel" class="btn btn-outline-primary btn-hover-primary mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
                        Descargar
                    </a>
                </div> -->
				<!--end::Actions-->
                <div v-show="showPresupuesto">
                    <button type="button" @click="guardarPresupuesto" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-save text-dark-50"></i> Guardar
                    </button>
                </div>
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
                                            <div v-show="showPresupuesto" class="table-responsive" style="height: 65vh" id="second_table">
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
                                                        <th class="now-wrap-th text-center" scope="col">Presupuesto TAE s/Imp</th>
                                                        <th class="now-wrap-th text-center" scope="col">Presupuesto total s/imp</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(tienda, indexT) in tiendas">
                                                            <th class="now-wrap-th text-center p-0" scope="col"><a class="text-black" :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.TCLAVE" target="_blank">{{tienda.TNOMBRE}}</a></th>
                                                            <th class="now-wrap-th text-center td-hover p-0" scope="col"><input :id="'inflacion'+indexT" v-on:keyup.enter="editInfl(indexT)" data-toggle="tooltip" data-trigger="focus" class="input-table p-0" size="5" :value="tienda.INFLACION"></th>
                                                            <th class="now-wrap-th text-center td-hover p-0" scope="col"><input :id="'crecimiento'+indexT" v-on:keyup.enter="editCre(indexT)" data-toggle="tooltip" data-trigger="focus" class="input-table p-0" size="5" :value="tienda.CRECIMIENTO"></th>
                                                            <th class="now-wrap-th text-center p-0" scope="col"><input v-model="obtenerBarra(indexT)" type="checkbox" disabled></th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">{{obtenerNumeroVendedores(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">{{obtenerFechaRef(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerReferenciaBarraSImp(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerReferenciaPisoSImp(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerReferenciaTAESImp(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerReferenciaSubtotalSImp(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerReferenciaImpuestos(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerReferenciaTotal(indexT)}}</th>
                                                            <th class="now-wrap-th text-center td-hover p-0" scope="col"><input :id="'prBarra'+indexT" v-on:keyup.enter="editPrBarra(indexT)" data-toggle="tooltip" data-trigger="focus" class="input-table p-0" size="5" :value="obtenerPresupuestoBarra(indexT)"></th>
                                                            <th class="now-wrap-th text-center td-hover p-0" scope="col"><input :id="'prPiso'+indexT" v-on:keyup.enter="editPrPiso(indexT)" data-toggle="tooltip" data-trigger="focus" class="input-table p-0" size="5" :value="obtenerPresupuestoPiso(indexT)"></th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerPresupuestoTAE(indexT)}}</th>
                                                            <th class="now-wrap-th text-center p-0" scope="col">$ {{obtenerPresupuestoSubtotal(indexT)}}</th>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div v-if="showPresupuesto"></div>
							            <div v-else class="alert alert-light" role="alert">Selecciona un año y mes para generar un presupuesto</div>
                                    </div>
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
