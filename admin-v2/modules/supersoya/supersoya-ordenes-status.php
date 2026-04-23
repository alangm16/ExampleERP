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
    .entregaInfoHead{
        z-index: 1;
    }
    .info-box {
        display: none;
        grid-template-columns: 50% 50%;
        background-color: white;
        width: 17rem;
        height: 17rem;
        border-radius: 0.5rem;
        padding: 1rem;
        border: 1px solid #ccc;
        position: absolute;
        text-align: left;
        z-index: 2;
    }
    td.entregaInfo:hover + #info, div.info-box:hover {
        display: block;
    }
    td.entregaInfo:hover {
        opacity: 0.5;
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
                    <select v-model="select_proveedor" class="form-control select2" id="select_proveedores">
                        <option v-for="proveedor in proveedores" :value="proveedor.ID_PROVEEDOR">
                            {{proveedor.PROVEEDOR_BUSCADOR}}
                        </option>
                    </select>
                </div>
                <!--begin::Data range-->
				<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
					<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
					<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
				</a>
				<!--end::Data range-->
                <!-- <div v-show="select_proveedor && productos.length > 0">
                    <label for="tipoOrden" class="text-dark mt-2 mb-2 ml-2">Tipo</label>
                    <select name="tipoOrden" id="optionTipo" class="mr-2 ml-2" v-model="tipoOrden">
                        <option value="all">Todos</option>
                        <option value="si">Entregadas</option>
                        <option value="no">No entregadas</option>
                    </select>
                </div> -->
                <a @click="obtener_ordenes_de_compras_by_proveedor" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
            <!--end::Info-->
            <!-- <div class="d-flex align-items-center" v-if="folioSelected != ''">
                <a class="btn btn-primary btn-hover-primary mr-2" href="./?view=supersoya-ordenes-status">Ordenes entregadas</a>
                <button class="btn btn-primary btn-hover-primary mr-2" @click="imprimir()">
                    Exportar a PDF
                </button>
                <button class="btn btn-primary btn-hover-primary mr-2" @click="exportarExcel()">
                    Exportar a Excel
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
                    <div class="card-body p-7" id="card-body">
                        <!-- Porcentaje cmplimiento proveedor -->
                        <div v-show="select_proveedor && ordenes.length > 0" class="col-9 mx-auto mb-3 mt-0">
                            <h5>Porcentaje de cumplimiento del proveedor</h5>                
                            <div class="progress" style="height: 30px;">
                                <div class="progress-bar font-size-lg" role="progressbar" :style="'width: '+porcentajeCumplimiento+'%;'" :aria-valuenow="porcentajeCumplimiento" aria-valuemin="0" aria-valuemax="100">{{porcentajeCumplimiento}}%</div>
                            </div>
                        </div>
                        <div class="row">
                            <div v-show="select_proveedor && ordenes.length > 0" class="form-group col-12">
                                <div class="table-responsive w-100" style="border-right: 5px solid #ced2d5; height: 65vh ">
                                        <table class="table table-bordered border border-dark" style="height: 50vh" id="table-ordenes">
                                        <thead class="thead">
                                            <tr class="text-left">
                                                <th class="font-size-lg now-wrap-th text-center" scope="col" style="position: sticky;top: 0px;left: 0px;z-index: 15;background-color: white;">Folio ODC</th>
                                                <th class="font-size-lg now-wrap-th text-center" scope="col" style="position: sticky;top: 0px;left: 70px;z-index: 15;background-color: white;">Fecha ODC</th>
                                                <th class="font-size-lg now-wrap-th text-center entregaInfoHead" scope="col" v-for="tienda in tiendas" style="max-width: 150px; min-width: 150px">{{tienda.TIENDAS}}</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">
                                            <tr v-for="(orden, index) in ordenes">
                                                <td class="now-wrap-th text-center p-0 scrollFix1">{{orden.FOLIO}}</td>
                                                <td class="now-wrap-th text-center p-0 scrollFix2">{{orden.FECHA_ODC}}</td>
                                                <!--td class="now-wrap-th text-center p-0" v-for="tienda in tiendas" :style="getStatusPedido(index, tienda.TCLAVE)">{{getFechaEntrada(index, tienda.TCLAVE)}}</td-->
                                                <td class="now-wrap-th text-center p-0 entregaInfo" onmouseover="showInfo(event, this)" onmouseout="hideInfo()" onmousemove="actualizarPosicionElemento2(event)" v-for="tienda in tiendas" :style="getStatusPedido(index, tienda.TCLAVE)">{{getFechaEntrada(index, tienda.TCLAVE)}}</td>
                                                <div id="info" class="info-box">
                                                    <p class="infoHead"><b>Pedido:</b></p>
                                                    <p id="infoPedido" class="infoValue"></p>
                                                    
                                                    <p class="infoHead"><b>Recibido:</b></p>
                                                    <p id="infoRecibido" class="infoValue">/p>
                                                        
                                                    <p class="infoHead"><b>Faltante:</b></p>
                                                    <p id="infoFaltante" class="infoValue"></p>
                                                    
                                                    <p class="infoHead"><b>Importe ODC:</b></p>
                                                    <p id="infoImporteODC" class="infoValue"></p>
                                                </div>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-if="(!select_proveedor || !flag_busqueda) && sucursalesODC.length == 0" class="alert alert-light" role="alert">
                            Elije el proveedor para mostrar sus ordenes de compra entregadas
                        </div>
                        <div v-if="select_proveedor && flag_busqueda && ordenes.length == 0" class="alert alert-light" role="alert">
                            No se encontraron ordenes de compra para este proveedor
                        </div>
                        <div v-if="productos.length == 0 && flagBusquedaSucursales" class="alert alert-light" role="alert">
                            No se encontraron productos para esta tienda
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

<script>
    function showInfo(event, td) {
        var tienda = document.getElementsByTagName('th')[td.cellIndex].textContent;
        var proveedor = app.select_proveedor;
        var fecha = td.parentElement.cells[1].textContent;
        
        app.getDatosDetallados(tienda, proveedor, fecha);
    
        // Mostrar el div de información
        const infoBox = document.getElementById('info');
        infoBox.style.display = 'grid';
    }
    function actualizarPosicionElemento2(event) {
        var elemento2 = document.getElementById('info');
        
        if((document.getElementById('infoPedido').textContent) == "NaN"){
            elemento2.style.display = 'none';
        }else{
            if (elemento2) {
                elemento2.style.display = 'grid';
                var mouseX = event.clientX;
                var mouseY = event.clientY;
                if ((mouseX)<1150)
                    mouseX = event.clientX - 87;
                else
                    mouseX = event.clientX - 343;
                if ((mouseY)<475)
                    mouseY = event.clientY - 180;
                else
                    mouseY = event.clientY - 435;
                elemento2.style.left = mouseX + 'px';
                elemento2.style.top = mouseY + 'px';
            }
        }
    }
    function hideInfo() {
        const infoBox = document.getElementById('info');
        infoBox.style.display = 'none';
    }
</script>