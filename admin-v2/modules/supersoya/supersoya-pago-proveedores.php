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
<div class="d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative;">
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
                <div class="max-w-150px mr-1">
                    <select name="tipo_filtro" id="tipo_filtro" class="form-control selectpicker" v-model="tipo_filtro">
                        <option value="prov">Proveedor</option>
                        <option value="prov_tienda">Tienda y Proveedor</option>
                    </select>
                </div>
				<div class="max-w-250px mr-1" v-show="tipo_filtro == 'prov_tienda'">
                    <select id="select_tiendas" v-model="select_tienda" class="form-control select2">
                        <option v-for="tienda in tiendas" :value="tienda.TCLAVE">{{tienda.TNOMBRE}}</option>
                    </select>
                </div>
                <div class="max-w-250px mr-1">
                    <select v-model="select_proveedor" class="form-control select2" id="select_proveedores">
                        <option v-for="proveedor in proveedores" :value="proveedor.ID_PROVEEDOR">
                            {{proveedor.ID_PROVEEDOR}} {{proveedor.PROVEEDOR_BUSCADOR}}
                        </option>
                    </select>
                </div>
                <div class="max-w-200px">
                    <input type="date" class="form-control" v-model="fechaPago">
                </div>
                <a @click="obtenerPagosProveedores" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
            <div class="dropdown dropdown-inline ml-2" id="acciones-lote">
                <div class="d-flex align-items-center">
                    <p class="text-dark font-weight-bold mt-2 mb-2 mr-5">Importe: $ {{importeCadena}}</p>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="ingresarReferencia">
                        <i class="fas fa-money-check-alt text-dark-50"></i>
                        Pagar
                    </button>
                </div>                                 
            </div>
            <!-- <div class="d-flex align-items-center">
                <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="ingresarReferencia">
					<i class="fas fa-money-check-alt text-dark-50"></i>
					Pagar
				</button>
			</div> -->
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
                            <div v-show="hasData" class="col-md-12 pl-0">
                                <div class="table-responsive" style="heigth: 65vh;" id="table_pagos">
                                    <table class="table" style="heigth: 25vh;">
                                        <thead class="thead">
                                            <th class="now-wrap-th text-center" scope="col">Pagar</th>
                                            <th class="now-wrap-th text-center" scope="col">Fecha Ingreso</th>
                                            <th class="now-wrap-th text-center" scope="col">Fecha Pago</th>
                                            <th class="now-wrap-th text-center" scope="col">Tda. Clave</th>
                                            <th class="now-wrap-th text-center" scope="col">Tienda Nombre</th>
                                            <th class="now-wrap-th text-center" scope="col">Tienda Cuenta</th>
                                            <th class="now-wrap-th text-center" scope="col">Prov. Clave</th>
                                            <th class="now-wrap-th text-center" scope="col">Proveedor Razón Social</th>
                                            <th class="now-wrap-th text-center" scope="col">TM</th>
                                            <th class="now-wrap-th text-center" scope="col">Folio</th>
                                            <th class="now-wrap-th text-center" scope="col">Factura</th>
                                            <th class="now-wrap-th text-center" scope="col">Importe</th>
                                            <th class="now-wrap-th text-center" scope="col">Proveedor Banco</th>
                                            <th class="now-wrap-th text-center" scope="col">Proveedor Num. Cuenta</th>
                                        </thead>
                                        <tbody>
                                            <tr v-for="pago in pagos">
                                                <th scope="col"><input type="checkbox" checked disabled></th>
                                                <td class="font-size-lg text-center">{{pago.FECHA_INGRESO}}</td>
                                                <td class="font-size-lg text-center">{{pago.FECHA_PAGO}}</td>
                                                <td class="font-size-lg text-center">{{pago.TIENDA_CLAVE}}</td>
                                                <td class="font-size-lg text-center">{{pago.TIENDA_NOMBRE}}</td>
                                                <td class="font-size-lg text-center">{{pago.TNDA_CUENTA}}</td>
                                                <td class="font-size-lg text-center">{{pago.PROV_CLAVE}}</td>
                                                <td class="font-size-lg text-center">{{pago.PROV_RAZON_SOCIAL}}</td>
                                                <td class="font-size-lg text-center">{{pago.TM}}</td>
                                                <td class="font-size-lg text-center">{{pago.FOLIO}}</td>
                                                <td class="font-size-lg text-center">{{pago.FACTURA}}</td>
                                                <td class="font-size-lg text-center">{{pago.IMPORTE}}</td>
                                                <td class="font-size-lg text-center">{{pago.BANCO}}</td>
                                                <td class="font-size-lg text-center">{{pago.NO_CUENTA}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-if="!flag_busqueda" class="alert alert-light" role="alert">
                            Selecciona un proveedor y/o una tienda para ver sus pagos
                        </div>
                        <div v-if="!hasData && flag_busqueda" class="alert alert-light mt-2" role="alert">
                            No existen pagos programados para el proveedor seleccionado
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!-- Start modal -->
    <div class="modal fade" id="modal-referencia-bancaria" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-referencia-bancaria-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-tecnico-label">Referencia bancaria</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                                          
                        <label for="folioInput">Referencia</label>
                        <input type="text" name="folioInput" class="form-control mb-1" placeholder="Folio" v-model="referenciaB">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" @click="pagarCompras">
                        Continuar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- End modal -->  
</div>