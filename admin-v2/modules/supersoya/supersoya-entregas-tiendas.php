<style>
    .now-wrap-th {
        white-space: nowrap;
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
        vertical-align: middle;
    }
    #table-ordenes.table-striped tbody tr:nth-of-type(odd){
        background-color: #f9fafc;
    }
    .scrollFix1{
        position: sticky;
        top: 0px;
        left: 0px;
        z-index: 10;
        background-color: white;
    }
    .scrollFix2{
        position: sticky;
        top: 0px;
        left: 70px;
        z-index: 10;
        background-color: white;
    }
    /*Ajuste de filtros*/
	@media (max-width: 1366px) {
		.header-fixed.subheader-fixed .subheader {
			height: auto;
			padding-top: 5px!important;
			padding-bottom: 5px!important;
		}
		.header-fixed.subheader-fixed .subheader div div {
			row-gap: 0.75rem;
		}
		.content {
			padding-top: 70px;
		}
	}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <!--end::Actions-->
                <div class="max-w-300px">
                    <select v-model="select_tienda" class="form-control select2" id="select-tiendas">
                        <option v-for="tienda in tiendas" :value="tienda.TCLAVE">
                            {{tienda.TNOMBRE}}
                        </option>
                    </select>
                </div>
                <!--begin::Data range-->
				<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
					<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
					<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
				</a>
                <a @click="obtenerOrdenesTienda" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid" v-cloak>
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Card-->
            <div class="card card-custom" id="card_body">
                <div class="flex-wrap border-0 pt-0 pb-0">
                    <div class="card-body p-7" id="card-body">
                        <div class="row">
                            <div v-show="select_tienda && ordenes.length > 0" class="form-group col-12">
                                <div class="table-responsive w-100" style="border-right: 5px solid #ced2d5; height: 65vh">
                                    <table class="table table-hover" style="height: 50vh" id="table-ordenes">
                                        <thead class="thead">
                                            <tr class="text-left">
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Clave</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Proveedor</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Razón social</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">ODC</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Fecha ODC</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Pedido</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Surtido</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Faltante</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Porcentaje</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Importe ODC</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Fecha EM</th>
                                                <th class="font-size-lg now-wrap-th text-left" scope="col">Importe EM</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">
                                            <tr v-for="(orden, index) in ordenes">
                                                <td class="now-wrap-th text-left p-0">{{orden.PCLAVE}}</td>
                                                <td class="now-wrap-th text-left p-0">{{orden.PNOMBRE}}</td>
                                                <td class="now-wrap-th text-left p-0">{{orden.PRAZON}}</td>
                                                <td class="now-wrap-th text-left p-0">{{orden.ODC}}</td>
                                                <td class="now-wrap-th text-left p-0">{{orden.FECHA_ODC}}</td>
                                                <td class="now-wrap-th text-left p-0">{{orden.PEDIDO.PEDIDOS_F}}</td>
                                                <td class="now-wrap-th text-left p-0">{{orden.RECIBIDO.RECIBIDO_F}}</td>
                                                <td class="now-wrap-th text-left p-0">{{orden.FALTANTE}}</td>
                                                <td class="now-wrap-th text-left p-0">{{orden.PORCENTAJE}}%</td>
                                                <td class="now-wrap-th text-left p-0">${{orden.PEDIDO.IMPORTE_ODC}}</td>
                                                <td class="now-wrap-th text-left p-0">{{orden.RECIBIDO.FECHA_EM}}</td>
                                                <td class="now-wrap-th text-left p-0">${{orden.RECIBIDO.IMPORTE_EM}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-if="(!select_tienda || !flag_busqueda) && ordenes.length == 0" class="alert alert-light" role="alert">
                            Elije la tienda para mostrar sus ordenes de compra entregadas
                        </div>
                        <div v-if="select_tienda && flag_busqueda && ordenes.length == 0" class="alert alert-light" role="alert">
                            No se encontraron ordenes de compra para esta tienda
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>

</div>