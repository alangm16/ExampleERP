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
    .header-tienda{
        background: white;
        text-align: left;
        padding-left: 5px;
    }
    /*Ajuste de filtros*/
	@media (max-width: 1920px) {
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
                <!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
                <div class="max-w-300px">
                    <select v-model="select_proveedor" class="form-control select2" id="select_proveedores">
                        <option v-for="proveedor in proveedores" :value="proveedor.ID_PROVEEDOR">
                            {{proveedor.PROVEEDOR_BUSCADOR}}
                        </option>
                    </select>
                </div>
				<!--end::Data range-->
                <a @click="getProductos()" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
            <div class="d-flex align-items-center" v-if="existeData">
                <a href="#" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="exportarExcel()">
                    <i class="icon text-dark-50 flaticon-download-1"></i> Descargar a Excel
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
                    <div class="card-body p-7" id="card-body" style="padding-top: 5px !important; padding-bottom: 5px !important;">
                        <div class="row">
                            <div class="form-group col-12">
                                <div v-show="existeData" class="table-responsive w-100" style="border-right: 5px solid #ced2d5; height: 75vh">
                                    <table class="table table-hover" style="height: 70vh" id="table-ordenes">
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">TIENDA</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">MINIMO ANT</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">MAXIMO ANT</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">EXISTENCIA ANT</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">MINIMO NUEVO</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">PUNTO PEDIDO</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">MAXIMO NUEVO</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">CANTIDAD PEDIDO</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right" v-for="producto in productos">
                                            <tr>
                                                <th class="header-tienda now-wrap-th p-0">{{producto.ICLAVE}}</th>
                                                <th class="header-tienda now-wrap-th p-0" colspan="6">{{producto.IDESC}}</th>
                                            </tr>
                                            <tr v-for="tienda in tiendas">
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col">{{tienda.TNOMBRE}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col">{{producto.CANTIDADES[tienda.TCLAVE].CANTIDADES[0].ATMIN}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col">{{producto.CANTIDADES[tienda.TCLAVE].CANTIDADES[0].ATMAX}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col">{{producto.CANTIDADES[tienda.TCLAVE].CANTIDADES[0].ATEXIST}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col">{{producto.CANTIDADES[tienda.TCLAVE].VALORES.MINIMO}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col">{{producto.CANTIDADES[tienda.TCLAVE].VALORES.PUNTO_PEDIDO}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col">{{producto.CANTIDADES[tienda.TCLAVE].VALORES.MAXIMO}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col">{{producto.CANTIDADES[tienda.TCLAVE].VALORES.CANTIDAD_PEDIDO}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div v-show="existeData" class="table-responsive w-100" style="border-right: 5px solid #ced2d5; height: 75vh">
                                    <table class="table table-hover" style="height: 0vh" id="table-descarga">
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">TIENDA</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">MINIMO ANT</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">MAXIMO ANT</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">EXISTENCIA ANT</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">MINIMO NUEVO</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">PUNTO PEDIDO</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">MAXIMO NUEVO</th>
                                                <th class="font-size-lg text-center now-wrap-th" scope="col">CANTIDAD PEDIDO</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right" v-for="producto in productos">
                                            <tr>
                                                <th class="header-tienda now-wrap-th p-0" data-t="n">{{producto.ICLAVE}}</th>
                                                <th class="header-tienda now-wrap-th p-0" colspan="6">{{producto.IDESC}}</th>
                                            </tr>
                                            <tr v-for="tienda in tiendas">
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col">{{tienda.TNOMBRE}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col" data-t="n">{{producto.CANTIDADES[tienda.TCLAVE].CANTIDADES[0].ATMIN}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col"  data-t="n" >{{producto.CANTIDADES[tienda.TCLAVE].CANTIDADES[0].ATMAX}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col" data-t="n">{{producto.CANTIDADES[tienda.TCLAVE].CANTIDADES[0].ATEXIST}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col" data-t="n">{{producto.CANTIDADES[tienda.TCLAVE].VALORES.MINIMO}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col" data-t="n">{{producto.CANTIDADES[tienda.TCLAVE].VALORES.PUNTO_PEDIDO}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col" data-t="n">{{producto.CANTIDADES[tienda.TCLAVE].VALORES.MAXIMO}}</td>
                                                <td class="font-size-lg text-center now-wrpa-th p-0" scope="col" data-t="n">{{producto.CANTIDADES[tienda.TCLAVE].VALORES.CANTIDAD_PEDIDO}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-if="!existeData">
                                    <div class="alert alert-light" role="alert">No se encontraron productos para este proveedor</div>
                                </div>
                            </div>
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