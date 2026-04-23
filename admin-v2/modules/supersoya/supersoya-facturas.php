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
    /**Responsive para aprovechar al máximo tamaño de tabla */
    @media (max-height: 1200px){#second_table{height: 78vh !important;}}
    @media (max-height: 1077px){#second_table{height: 75vh !important;}}
    @media (max-height: 941px){#second_table{height: 74vh !important;}}
    @media (max-height: 870px){#second_table{height: 72vh !important;}}
    @media (max-height: 808px){#second_table{height: 70vh !important;}}
    @media (max-height: 757px){#second_table{height: 68vh !important;}}
    @media (max-height: 704px){#second_table{height: 65vh !important;}}
    @media (max-height: 667px){#second_table{height: 63vh !important;}}
    @media (max-height: 625px){#second_table{height: 61vh !important;}}
    @media (max-height: 593px){#second_table{height: 59vh !important;}}
    @media (max-height: 450px){#second_table{height: 55vh !important;}}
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
                <div class="max-w-300px mr-2" v-show="showFilterProv">
                    <select v-model="selectEstado" class="form-control select2" id="select_estados">
                        <option v-for="estado in estados" :value="estado.key">
                            {{estado.value}}
                        </option>
                    </select>
                </div>
                <div class="max-w-300px mr-2" v-show="showFilterProv">
                    <select v-model="selectEstado" class="form-control select2" id="select_tienda">
                        <option v-for="tienda in tiendas" :value="tienda.TCLAVE">
                            {{tienda.TNOMBRE}}
                        </option>
                    </select>
                </div>
                <div class="max-w-500px" v-show="showFilterProv">
                    <select v-model="select_proveedor" class="form-control select2" id="select_proveedores">
                        <option v-for="proveedor in proveedoresFind" :value="proveedor.ID">
                            {{proveedor.ID}} {{proveedor.NOMBRE}}
                        </option>
                    </select>
                </div>
                <!--begin::Data range-->
                <a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
                    <span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
                    <span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
                </a>
                <!--end::Data range-->
                <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="obtenerFacturasProveedor()">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
            <!--end::Info-->
            <div class="dropdown dropdown-inline ml-2" v-if="showFilterProv">
                <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="icon text-dark-50 flaticon-download-1"></i> Exportar
                </button>
                <div class="dropdown-menu dropdown-menu-sm">
                    <ul class="navi">
                        <li class="navi-item">
                            <a href="#" class="navi-link" @click="imprimir()">
                                <span class="navi-icon">
                                    <i class="icon text-dark-50 flaticon-download-1"></i>
                                </span>
                                <span class="navi-text">Exportar a PDF</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="#" class="navi-link" @click="exportarExcel()">
                                <span class="navi-icon">
                                    <i class="icon text-dark-50 flaticon-download-1"></i>
                                </span>
                                <span class="navi-text">Exportar a Excel</span>
                            </a>
                        </li>
                    </ul>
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
                    <div class="card-body p-7" id="card-body" style="padding-top: 5px !important; padding-bottom: 0px !important;">
                        <div class="row">
                            <div v-show="facturas.length > 0" class="form-group col-12">
                                <div class="table-responsive" style="height: 65vh" id="second_table">
                                    <div v-show="facturaXMLSelected">
                                        <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="cargarXML">
                                            Cargar XML
                                        </button> 
                                    </div>
                                    <table class="table table-hover" style="height: 20vh" id="table-facturas">
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th" scope="col">Cargar XML</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Fecha <i :class="ordenIcono('fecha')" @click="ordenar('fecha')"></i></th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Fecha Timb.</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Fecha Pago</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Tienda</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">TM</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Factura</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Folio</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">XML Total</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">XML Subtotal</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">XML IVA</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">XML IEPS</th>                                                
                                                <th class="font-size-lg now-wrap-th" scope="col">Subtotal</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">I.V.A.</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">IEPS</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Total</th>
                                                <th class="font-size-lg now-wrap-th" style="margin-left: 5px !important;" scope="col">XML UUID</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right" v-for="(factura, index) in facturas">
                                            <tr>
                                                <th class="header-tienda now-wrap-th p-0" colspan="10">
                                                <a :href="'./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor=' + factura.ID" target="_blank">({{factura.ID}}) {{factura.NOMBRE}}</a></th>
                                            </tr>
                                            <tr v-for="(data, indice) in factura.FACTURA[0]">
                                                <td class="text-center now-wrap-th p-0">
                                                    <label style="max-width: 7px !Important; padding-left: 20% !important;" class="checkbox checkbox-md flex-shrink-0 ml-4" value = "0">
                                                        <input class="checkfact" :id="'checkfact'+index+'-'+indice" type="checkbox" value="1">
                                                        <span @click="seleccionarFactura(data.Folio,data.ID_TIEND,data.Factura,index,indice)"></span>
                                                    </label>
                                                </td>
                                                <td class="text-center now-wrap-th p-0"><a @click="revision(data.ID_TIEND)" href="#">{{data.Fecha}}</a></td>                                                
                                                <td class="text-center now-wrap-th p-0">{{data.Fecha_Timb}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.Fecha_Pago}}</td>
                                                <td class="text-center now-wrap-th p-0">
                                                    <div class="dropdown">
                                                        <button class="btn btn-secondary dropdown-toggle" style="padding-top: 0px; padding-bottom: 0px; width: 100%; background-color: transparent; border-color: transparent;" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            {{data.Tienda}}
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <button class="dropdown-item" @click="getArticlesInvoice( data.ID_TIEND, data.ID_PROV, data.Folio, 'articuloFact-'+data.Folio )">Articulos</button>
                                                            <button class="dropdown-item">Movimientos</button>
                                                            <button class="dropdown-item">Revisión</button>
                                                            <button class="dropdown-item">Con Incidencia</button>
                                                            <button class="dropdown-item">Con Nota de Crédito</button>
                                                            <button class="dropdown-item">Pago Caja Chica</button>
                                                            <button class="dropdown-item">Comentarios</button>
                                                            <button class="dropdown-item">Cambio de Referencia</button>
                                                            <button class="dropdown-item">Cambio de Factura</button>
                                                            <button class="dropdown-item">Incidencias</button>
                                                            <button class="dropdown-item">Carga XML</button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center now-wrap-th p-0">{{data.TM}}</td>
                                                <td class="text-center now-wrap-th p-0"><a @click="editarFactura(data.Folio,data.Factura)" href="#">{{data.Factura}}</a></td>
                                                <td class="text-center now-wrap-th p-0">{{data.Folio}}</td>
                                                <td class="text-right now-wrap-th p-0">$ {{parseFloat(!data.XML_Total? '0.00' : data.XML_Total).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}}</td>
                                                <td class="text-right now-wrap-th p-0">$ {{parseFloat(!data.XML_Subtotal? '0.00' : data.XML_Subtotal).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}}</td>
                                                <td class="text-right now-wrap-th p-0">$ {{parseFloat(!data.XML_IVA? '0.00' : data.XML_IVA).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}}</td>
                                                <td class="text-right now-wrap-th p-0">$ {{parseFloat(!data.XML_IEPS? '0.00' : data.XML_IEPS).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}}</td>                                                
                                                <td class="text-right now-wrap-th p-0">$ {{parseFloat(!data.Subtotal? '0.00' : data.Subtotal).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}}</td>
                                                <td class="text-right now-wrap-th p-0">$ {{parseFloat(data.IVA).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}}</td>
                                                <td class="text-right now-wrap-th p-0">$ {{parseFloat(data.IEPS).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}}</td>
                                                <td class="text-right now-wrap-th p-0">$ {{parseFloat(data.Total).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}}</td>
                                                <td class="text-right now-wrap-th p-0">{{data.XML_UUID}}</td>
                                                <td class="text-center now-wrap-th p-0"><a @click="editarEstado(data.Folio,data.ID_TIEND, data.Factura)" href="#">{{data.Estado}}</a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-hover" style="height: 0vh; display: none;" id="table-facturas-excel"  data-cols-width="13,13,20,10,10,15,15,15,15,15,40,27">
                                    <tr>
                                        <td >Rango de dias: {{fechaini}} a {{fechafin}}</td>    
                                    </tr>
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th" scope="col">Fecha <i :class="ordenIcono('fecha')" @click="ordenar('fecha')"></i></th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Fecha Timb.</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Fecha Pago</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Tienda</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">TM</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Factura</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Folio</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Subtotal</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">I.V.A.</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">IEPS</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Total</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">XML UUID</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right" v-for="(factura, index) in facturas">
                                            <tr>
                                                <th class="header-tienda now-wrap-th p-0" colspan="10">
                                                <a :href="'./?view=supersoya-proveedor&menu=supersoya-proveedor&id_proveedor=' + factura.ID" target="_blank">({{factura.ID}}) {{factura.NOMBRE}}</a></th>
                                            </tr>
                                            <tr v-for="(data, indice) in factura.FACTURA[0]">
                                                <td class="text-center now-wrap-th p-0">{{data.Fecha}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.Fecha_Timb}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.Fecha_Pago}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.Tienda}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.TM}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.Factura}}&#847;&nbsp;</td>
                                                <td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="#,##0_);(#,##0)" data-a-wrap="true">
                                                    {{data.Folio.toString().replace(/[,\s]/g, '')}}
                                                </td>
                                                <td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
                                                    {{((!data.Subtotal? '0.00' : data.Subtotal)).toString().replace(/[,\s]/g, '')}}
                                                </td>
                                                <td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
                                                    {{data.IVA.toString().replace(/[,\s]/g, '')}}
                                                </td>
                                                <td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
                                                    {{data.IEPS.toString().replace(/[,\s]/g, '')}}
                                                </td>
                                                <td class="font-size-lg text-center font-weight-boldest" data-t="n" data-num-fmt="$#,##0_);($#,##0)" data-a-wrap="true">
                                                    {{data.Total.toString().replace(/[,\s]/g, '')}}
                                                </td>
                                                <td class="text-center now-wrap-th p-0">{{data.XML_UUID}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.Estado}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-if="facturas.length < 1" class="alert alert-light" role="alert">
                            Por favor selecciona los filtros para tu búsqueda
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!-- begin:Articulos-Factura -->
    <div class="d-flex flex-column-fluid" style="margin-top: 15px;" v-cloak>
        <!--begin::Container-->
        <div v-show="articulosFact.length > 0" class="container-fluid">
            <!--begin::Card-->
            <div class="card card-custom" id="card_body">
                <div class="flex-wrap border-0 pt-0 pb-0">
                    <div class="card-body p-7" id="card-body" style="padding-top: 5px !important; padding-bottom: 0px !important;">
                        <div class="row">
                            <div class="form-group col-12">
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="cerrarCardArticulosFact">
                                        Cerrar
                                    </button> 
                                </div>
                                <div class="table-responsive" style="height: 65vh" id="second_table">
                                    <table class="table table-hover" style="height: 20vh" id="table-facturas">
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th" scope="col">Clave</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Cant</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Descripción</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Unidad</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Costo</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Importe</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">
                                            <tr v-for="(data, indice) in articulosFact">
                                                <td class="text-center now-wrap-th p-0">{{data.ICLAVE}}</td>
                                                <td class="text-center now-wrap-th p-0">{{ parseInt(data.ATMCANT) }}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.IDESC}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.IUNIDAD}}</td>
                                                <td class="text-center now-wrap-th p-0">$ {{data.ICOSTO}}</td>                                                
                                                <td class="text-center now-wrap-th p-0">$ {{data.ATMCOSTO}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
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
    <!-- end:Articulos-Factura -->
    <!-- modal -->
    <div class="modal" id="modalpdf" data-backdrop="static" tabindex="-1" role="dialog" >
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content d-flex flex-column" style="min-height: 90vh;">
                <div class="modal-header">
                    <h5 class="modal-title">Exportar a PDF</h5>
                    <button type="button" class="close" @click="cerrarModalPDF()" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <object id="objpdf" type="application/pdf" class="flex-grow-1"> </object>
                <div v-if="pdfBlob != null" class="modal-footer">
                    <button type="button" class="btn btn-danger font-weight-bold" @click="cerrarModalPDF()">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal -->
    <div class="modal" id="modalRevision" data-backdrop="static" tabindex="-1" role="dialog" >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content d-flex flex-column" style="min-height: 9vh;">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Nota de Crédito</h5>
                    <button type="button" class="close" @click="cerrarModalRevision()" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Folio Nota de Crédito: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <input type="text" v-model="facturaRevision.NOTACREDITO" class="form-control form-control-lg form-control-solid">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Folio de Referencia: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <input type="text" v-model="facturaRevision.FOLIOREF" class="form-control form-control-lg form-control-solid">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Importe Total: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <input type="number" v-model="facturaRevision.IMPORTE" class="form-control form-control-lg form-control-solid">
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="guardar_valor()">
                        Guardar
                    </button>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="cerrarModalRevision()">Cerrar</button>
                </div>                
            </div>
        </div>
    </div>
    <!-- modal -->
    <div class="modal" id="modalEditarFactura" data-backdrop="static" tabindex="-1" role="dialog" >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content d-flex flex-column" style="min-height: 9vh;">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Factura de referencia</h5>
                    <button type="button" class="close" @click="cerrarModalEditarFactura()" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Factura de referencia: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <input type="text" v-model="factEditar.NVAFACTURA" class="form-control form-control-lg form-control-solid">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="guardar_factura()">
                        Guardar
                    </button>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="cerrarModalEditarFactura()">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal -->
    <div class="modal" id="modalEditarEstado" data-backdrop="static" tabindex="-1" role="dialog" >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content d-flex flex-column" style="min-height: 9vh;">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Estado de Factura</h5>
                    <button type="button" class="close" @click="cerrarModalEditarEstado()" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Estado de Factura: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <select  class="form-control" id="select_valor_inc" v-model="facturaEditar.VALOR">
                                    <option disabled value="">Seleccione un elemento</option>
                                    <option v-for="valor in valores" :value="valor.VALOR">
                                        {{valor.DESC}}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="guardar_estado()">
                        Guardar
                    </button>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="cerrarModalEditarEstado()">Cerrar</button>
                </div>                
            </div>
        </div>
    </div>
    <!-- modal -->
    <div class="modal" id="modalCargarXML" data-backdrop="static" tabindex="-1" role="dialog" >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content d-flex flex-column" style="min-height: 9vh;">
                <div class="modal-header">
                    <h5 class="modal-title">Cargar XML a factura</h5>
                    <button type="button" class="close" @click="cerrarModalCargarXML()" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <div class="col-12">
                            <div id="dropzone_facturas" class="dropzone dropzone-default dropzone-success dz-clickable p-25">
                                <div class="dropzone-msg dz-message needsclick">
                                    <h3 class="dropzone-msg-title">
                                        Archivos XML
                                    </h3> 
                                    <span class="dropzone-msg-desc">Arrastralos o da click aqui</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 text-center py-5">
                            <a @click="elimiar_archivo" id="remove_file_dropzone" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivos</a>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">                    
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="cerrarModalCargarXML()">Cerrar</button>
                </div>                
            </div>
        </div>
    </div>
</div>