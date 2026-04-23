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
    #tabla-Inc{
        margin-top: 0px;
    }
    /**Responsive para aprovechar al máximo tamaño de tabla */
    @media (max-width: 1206px){#tabla-Inc{margin-top: 40px !important;}}
    @media (max-width: 992px){#tabla-Inc{margin-top: 0px !important;}}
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
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
                <div class="max-w-350px" v-show="showFilterProv">
                    <select v-model="select_tienda" class="form-control select2 min-w-175px" id="select_tiendas">
                        <option v-for="tienda in tiendas" :value="tienda.TCLAVE">
                            {{tienda.NOMBRE}}
                        </option>                        
                    </select>
                </div>
                <div class="max-w-350px" v-show="showFilterProv">
                    <select v-model="select_proveedor" class="form-control select2 min-w-175px" id="select_proveedores">
                        <option v-for="proveedor in proveedores" :value="proveedor.PCLAVE">
                            {{proveedor.PCLAVE}} {{proveedor.NOMBRE}}
                        </option>
                    </select>
                </div>
                <!--begin::Data range-->
				<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
					<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
					<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
				</a>
				<!--end::Data range-->
                <a v-on:click="obtenerIncidencias" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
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
        <div class="container-fluid" id="tabla-Inc">
            <!--begin::Card-->
            <div class="card card-custom" id="card_body">
                <div class="flex-wrap border-0 pt-0 pb-0">
                    <div class="card-body p-7" id="card-body" style="padding-top: 5px !important; padding-bottom: 0px !important;">
                        <div class="row">
                            <div v-show="showFilterProv" class="form-group col-12">
                                <div class="table-responsive" style="height: 65vh" id="second_table">
                                    <table class="table table-hover" style="height: 20vh" id="table-incidencias">
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th" scope="col">Folio</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Factura</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Fecha <i :class="ordenIcono('fecha')" @click="ordenar('fecha')"></i></th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Producto</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Proveedor</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Cantidad</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Importe</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Incidencia</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Estado</th>                                                
                                            </tr>
                                        </thead>
                                        <tbody class="text-right" v-for="incidencia in incidencias">
                                            <tr>
                                                <th class="header-tienda now-wrap-th p-0" colspan="8">
                                                <a class="text-black" :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + incidencia.TCLAVE" target="_blank">({{incidencia.TCLAVE}}) {{incidencia.NOMBRE}}</a></th>
                                            </tr>
                                            <tr v-for="data in incidencia.INCIDENCIAS">
                                                <td class="text-center now-wrap-th p-0">{{data.FOLIO}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.FACTURA}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.FECHA}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.PRODUCTO}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.PROVEEDOR}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.CANTIDAD}}</td>
                                                <td class="text-center now-wrap-th p-0">$ {{data.IMPORTE}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.INCIDENCIA}}</td>                                                
                                                <td v-if="data.ESTADO=='campovacio'" class="text-center now-wrap-th p-0"><button @click="editarValor(data.FOLIO,data.TCLAVE, data.PCLAVE,data.ESTADO)" style="color: transparent !important; cursor: pointer; background-color: transparent !important; border: transparent !important;">{{data.ESTADO}}</button></td>
                                                <td v-else class="text-center now-wrap-th p-0"><button @click="editarValor(data.FOLIO,data.TCLAVE, data.PCLAVE,data.ESTADO)" style="color: #3699FF; cursor: pointer; background-color: transparent !important; border: transparent !important;">{{data.ESTADO}}</button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="table-responsive" style="height: 0vh" id="second_table_excel">
                                    <table class="table table-hover" style="height: 20vh" id="table-incidencias">
                                    <tr>
										<td >Tienda: {{nombretienda}}</td>	
									</tr>
                                    <tr>
										<td >Proveedor: {{nombreproveedor}}</td>	
									</tr>
									<tr>
										<td >Rango de dias: {{fechainicio}} a {{fechafin}}</td>	
									</tr>
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th" scope="col">Folio</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Factura</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Fecha <i :class="ordenIcono('fecha')" @click="ordenar('fecha')"></i></th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Producto</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Proveedor</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Cantidad</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Importe</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Incidencia</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Estado</th>                                                
                                            </tr>
                                        </thead>
                                        <tbody class="text-right" v-for="incidencia in incidencias">
                                            <tr>
                                                <th class="header-tienda now-wrap-th p-0" colspan="8">
                                                <a class="text-black" :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + incidencia.TCLAVE" target="_blank">({{incidencia.TCLAVE}}) {{incidencia.NOMBRE}}</a></th>
                                            </tr>
                                            <tr v-for="data in incidencia.INCIDENCIAS">
                                                <td class="text-center now-wrap-th p-0">{{data.FOLIO}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.FACTURA}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.FECHA}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.PRODUCTO}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.PROVEEDOR}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.CANTIDAD}}</td>
                                                <td class="text-center now-wrap-th p-0">$ {{data.IMPORTE}}</td>
                                                <td class="text-center now-wrap-th p-0">{{data.INCIDENCIA}}</td>                                                
                                                <td class="text-center now-wrap-th p-0"><a @click="editarValor(data.FOLIO,data.TCLAVE, data.PCLAVE)" href="#">{{data.ESTADO}}</a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-if="showFilterProv == false" class="alert alert-light" role="alert">
                            Elije una fecha para ver sus incidencias
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>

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
    <div class="modal" id="modalEditarValor" data-backdrop="static" tabindex="-1" role="dialog" >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content d-flex flex-column" style="min-height: 9vh;">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Estado de Incidencia</h5>
                    <button type="button" class="close" @click="cerrarModalEditarValor()" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Valor de Incidencia: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <select  class="form-control" id="select_valor_inc" v-model="incEditar.VALOR">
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
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="guardar_valor()">
                        Guardar
                    </button>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="cerrarModalEditarValor()">Cerrar</button>
                </div>               
            </div>
        </div>
    </div>
</div>