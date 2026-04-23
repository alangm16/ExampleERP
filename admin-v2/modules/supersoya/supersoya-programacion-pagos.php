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
    .header-tienda{
        background: white;
        text-align: left;
        padding-left: 5px;
    }
    .checkbox.checkbox-lg {
        height: 20px;
        width: 20px;
    }
    .checkbox {
        background-color: white;
        border: 1px solid;
    }
    .fila-factura:hover{
        background-color: rgba(240, 255, 255, 0.4);
    }
    .center-check input[type="checkbox"]{
        float: left;
        margin: 0 auto;
        width: 100%;
    }
    #tabla-detalles-integracion th {
        background-color: rgb(146, 208, 80);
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
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <!--end::Actions-->
				<!--end::Separator-->
                <div class="max-w-350px" v-show="showFilterProv">
                    <select v-model="select_tienda" class="form-control select2 min-w-175px" id="select_tiendas">
                        <option v-for="tienda in tiendasFind" :value="tienda.TCLAVE">
                            {{tienda.TNOMBRE}}
                        </option>
                    </select>
                </div>
                <div class="max-w-250px" v-show="showFilterProv" style="margin-left: 5px; margin-right: 5px; ">
                    <select v-model="select_proveedor" class="form-control select2" id="select_proveedores">
                        <option v-for="proveedor in proveedoresFind" :value="proveedor.PCLAVE">
                            {{proveedor.PCLAVE}} {{proveedor.PRAZON}} ({{proveedor.PNOMBRE}})
                        </option>
                    </select>
                </div>
                 <!--begin::Data range-->
                <div class="max-w-500px" v-show="showFilterProv">
                    <input v-model.trim="fecha" class="form-control" type="date">
                </div>
                <!--end::Data range-->
                <!--div class="max-w-500px" v-show="showFilterProv" style="margin-left: 5px; ">                    
                    <label><input type="checkbox" v-model="select_estado" > Programada para Pago</label><br>
                </div-->
               
                <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="obtenerFacturasProveedor()">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
            <!--end::Info-->
            <div class="dropdown dropdown-inline ml-2" id="acciones-lote">
                <div class="d-flex align-items-center">
                    <p class="text-dark font-weight-bold mt-2 mb-2 mr-5">Importe Acomulado: $ {{ImporteCadena}}</p>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="descargarReporte">
                        <i class="icon text-dark-50 flaticon-download-1"></i> Reporte
                    </button>   
                </div>                                 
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
                    <div class="card-body p-7" id="card-body" style="padding-top: 10px !important; padding-bottom: 0px !important;">
                        <div class="row">
                            <div v-show="showFilterProv2" class="form-group col-12">
                                <div class="table-responsive" style="border-right: 5px solid #ced2d5; height: 70vh">
                                <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="operacionTodasLasFacturas(true)">
                                    Seleccionar todos
                                </button> 
                                <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="operacionTodasLasFacturas(false)">
                                    Deseleccionar todos
                                </button> 
                                    <table class="table" data-cols-width="10,12,12,12,15,10,40,4,7,7,15,15,15,23,23" style="height: 20vh" id="table-facturas">
                                        <thead class="thead">
                                            <tr class="text-center">                                                
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Programar</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Fecha Ingreso</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Fecha Pago</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Tienda Clave</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Tienda Nombre</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Prov. Clave</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Proveedor</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">TM</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Folio</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Factura</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Importe</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Estado</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Proveedor Banco</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Proveedor Num. Cuenta</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Clabe Interbancaria</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">                                            
                                            <tr v-for="(data, indice) in facturas" class="fila-factura">
                                                <td v-if="data.Estado=='Revisada'" class="center-check text-center now-wrap-th"><!--label style="max-width: 14px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4" value = "0"><p style="display: none;">0</p-->
                                                                            <input v-bind:id='"F-"+data.Factura+"-"+data.Folio+"-"+data.Importe' class="checkFactura checkbox checkbox-lg checkbox-lg" type="checkbox" @click="handleSelectedItems(data.Factura,data.Folio,data.Prov_Clave,data.Importe,data.Num_Cuenta,data.Tienda_Clave,data.Proveedor_Banco)">
                                                                            <!--span @click="handleSelectedItems(data.Factura,data.Folio,data.Prov_Clave,data.Importe,data.Num_Cuenta,data.Tienda_Clave,data.Proveedor_Banco)"></span-->
                                                                        <!--/label></td-->
                                                <td v-else class="center-check text-center now-wrap-th"><!--label style="max-width: 14px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4" value = "4"><p style="display: none;">4</p-->
                                                                            <input v-bind:id='"F-"+data.Factura+"-"+data.Folio+"-"+data.Importe' class="checkFactura checkbox checkbox-lg checkbox-lg" type="checkbox" checked="checked" @click="handleSelectedItems(data.Factura,data.Folio,data.Prov_Clave,data.Importe,data.Num_Cuenta,data.Tienda_Clave,data.Proveedor_Banco)">
                                                                            <!--span @click="handleSelectedItems(data.Factura,data.Folio,data.Prov_Clave,data.Importe,data.Num_Cuenta,data.Tienda_Clave,data.Proveedor_Banco)"></span-->
                                                                        <!--/label></td-->
                                                <td class="text-center now-wrap-th">{{data.Fecha_Ingreso}}</td>
                                                <td class="text-center now-wrap-th">{{data.Fecha_Pago}}</td>
                                                <td class="text-center now-wrap-th">{{data.Tienda_Clave}}</td>
                                                <td class="text-center now-wrap-th">{{data.Tienda_Nombre}}</td>
                                                <td class="text-center now-wrap-th">{{data.Prov_Clave}}</td>
                                                <td class="text-center now-wrap-th">{{data.Proveedor}}</td>
                                                <td class="text-center now-wrap-th">{{data.TM}}</td>
                                                <td class="text-center now-wrap-th">{{data.Folio}}</td>
                                                <td class="text-center now-wrap-th">{{data.Factura}}</td>
                                                <td class="text-center now-wrap-th">{{data.Importe < 0? '- $'+ data.Importe.toString().substring(1) : '$'+ data.Importe}}</td>
                                                <td class="text-center now-wrap-th" class="importeFactura" v-bind:id='"Estado-"+data.Factura+"-"+data.Folio+"-"+data.Importe'>{{data.Estado}}</td>
                                                <td class="text-center now-wrap-th">{{data.Proveedor_Banco}}</td>
                                                <td class="text-center now-wrap-th">{{data.Num_Cuenta}}</td>
                                                <td class="text-center now-wrap-th">{{data.Clabe_Interbanc}}</td>                                               
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-responsive" style="border-right: 5px solid #ced2d5; height: 0vh">
                                    <table class="table" style="height: 0vh" data-cols-width="15,50,15,15"  id="tabla-detalles-integracion">
                                        <tr>
                                            <td class="text-center now-wrap-th" colspan="4" data-a-h="center" data-s="font-weight:bold">Programacion de Pagos {{this.fecha_reporte}}</td>                          
                                        </tr> 
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center" data-s="font-weight:bold">Tienda Nombre</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center" data-s="font-weight:bold">Proveedor</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center" data-s="font-weight:bold">Factura</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center" data-s="font-weight:bold">Importe</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">                                       
                                            <tr v-for="(data, indice) in facturasIntegracion">
                                                <td class="text-center now-wrap-th">{{data.TIENDA}}</td>
                                                <td class="text-center now-wrap-th">{{data.PROVEEDOR}}</td>
                                                <td class="text-center now-wrap-th" data-a-h="right">{{data.FACTURA}}</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="#,##0.##;-#,##0.##" data-a-wrap="true">{{data.IMPORTE.toString().replace(/[,\s]/g, '')}}</td>                          
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                    <table class="table" style="height: 0vh" data-cols-width="10,12,12,12,15,10,40,4,7,7,15,15,15,23,23"  id="table-facturas-fake">
                                        <thead class="thead">
                                            <tr class="text-center">                                                
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Programar</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Fecha Ingreso</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Fecha Pago</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Tienda Clave</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Tienda Nombre</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Prov. Clave</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Proveedor</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">TM</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Folio</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Factura</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Importe</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Estado</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Proveedor Banco</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Proveedor Num. Cuenta</th>
                                                <th class="font-size-lg now-wrap-th" scope="col" data-a-h="center">Clabe Interbancaria</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">                                            
                                            <tr v-for="(data, indice) in facturas">
                                                <td v-if="data.Estado=='Revisada'" class="text-center now-wrap-th" data-t="n" data-num-fmt="###0_);(###0)" data-a-wrap="true"><label style="max-width: 14px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4" value = "0"><p style="display: none;">0</p>
                                                                            <input type="checkbox" value="1">
                                                                            <span @click="handleSelectedItems(data.Factura,data.Folio,data.Prov_Clave,data.Importe,data.Num_Cuenta,data.Tienda_Clave,data.Proveedor_Banco)"></span>
                                                                        </label></td>
                                                <td v-else class="text-center now-wrap-th" data-t="n" data-num-fmt="###0_);(###0)" data-a-wrap="true"><label style="max-width: 14px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4" value = "4"><p style="display: none;">4</p>
                                                                            <input type="checkbox" value="1" checked="checked">
                                                                            <span @click="handleSelectedItems(data.Factura,data.Folio,data.Prov_Clave,data.Importe,data.Num_Cuenta,data.Tienda_Clave,data.Proveedor_Banco)"></span>
                                                                        </label></td>
                                                <td class="text-center now-wrap-th">{{data.Fecha_Ingreso}}</td>
                                                <td class="text-center now-wrap-th">{{data.Fecha_Pago}}</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="#,##0_);(#,##0)" data-a-wrap="true">{{Number(data.Tienda_Clave)}}</td>
                                                <td class="text-center now-wrap-th">{{data.Tienda_Nombre}}</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="#,##0_);(#,##0)" data-a-wrap="true">{{data.Prov_Clave}}</td>
                                                <td class="text-center now-wrap-th">{{data.Proveedor}}</td>
                                                <td class="text-center now-wrap-th">{{data.TM}}</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="#,##0_);(#,##0)" data-a-wrap="true" v-if="isNaN(data.Factura)">0</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="#,##0_);(#,##0)" data-a-wrap="true" v-else>{{data.Folio}}</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="#,##0_);(#,##0)" data-a-wrap="true" v-if="isNaN(data.Factura)">0</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="#,##0_);(#,##0)" data-a-wrap="true" v-else>{{data.Factura}}</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">{{data.Importe.toString().replace(/[,\s]/g, '')}}</td>
                                                <td class="text-center now-wrap-th">{{data.Estado}}</td>
                                                <td class="text-center now-wrap-th">{{data.Proveedor_Banco}}</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="###0_);(###0)" data-a-wrap="true" v-if="data.Num_Cuenta == 'No hay datos'">0</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="###0_);(###0)" data-a-wrap="true" v-else>{{data.Num_Cuenta}}</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="###0_);(###0)" data-a-wrap="true" v-if="data.Clabe_Interbanc == 'No hay datos'">0</td>
                                                <td class="text-center now-wrap-th" data-t="n" data-num-fmt="###0_);(###0)" data-a-wrap="true" v-else>{{data.Clabe_Interbanc}}</td>                                               
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-striped table-hover" data-cols-width="15,40,20,20,20" style="height: 20vh; display: none;" id="table-facturas2">
                                        <thead class="thead-dark">
                                            <tr class="text-center">                                                
                                                <!--th class="font-size-lg" scope="col" data-a-h="center">Clave proveedor</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Proveedor</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Proveedor Banco</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Proveedor Num. Cuenta</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Total Proveedor</th-->
                                                <th class="font-size-lg" scope="col" data-a-h="center">Proveedor Banco</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Clave proveedor</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Razón Social <br> Proveedor</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Proveedor Num. Cuenta</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Total Proveedor</th>                                                 
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">                                            
                                            <tr v-for="(data, indice) in reporteProv">
                                                <td class="text-center">{{data.BANCO}}</td>
                                                <td class="text-center">{{data.CLAVE}}</td>
                                                <td class="text-center">{{data.RAZON}}</td>
                                                <td class="text-center">{{data.CLABE}}</td>
                                                <td class="text-center">$ {{data.TOTAL}}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center">Total:</td>
                                                <td class="text-center">$ {{totalReporte}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-striped table-hover" data-cols-width="15,40,20,20,20" style="height: 0vh; display: none;" id="table-facturas2-fake">
                                        <thead class="thead-dark">
                                            <tr class="text-center">                                                
                                                <th class="font-size-lg" scope="col" data-a-h="center">Clave proveedor</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Proveedor</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Proveedor Banco</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Proveedor Num. Cuenta</th>
                                                <th class="font-size-lg" scope="col" data-a-h="center">Total Proveedor</th>                                               
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">                                            
                                            <tr v-for="(data, indice) in reporteProv">
                                                <td class="text-center" data-t="n" data-num-fmt="###0_);(###0)" data-a-wrap="true">{{data.PCLAVE}}</td>
                                                <td class="text-center">{{data.PRAZON}}</td>
                                                <td class="text-center">{{data.vch_2}}</td>
                                                <td class="text-center" data-t="n" data-num-fmt="###0_);(###0)" data-a-wrap="true">{{data.vch_3}}</td>
                                                <td class="text-center" data-t="n" data-num-fmt="$###0_);($###0)" data-a-wrap="true">{{data.PSALDO}}</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center">Total:</td>
                                                <td class="text-center" data-t="n" data-num-fmt="$###0_);($###0)" data-a-wrap="true">{{total}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-if="showFilterProv2 == false" class="alert alert-light" role="alert">
                            Seleccione una fecha para ver sus facturas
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