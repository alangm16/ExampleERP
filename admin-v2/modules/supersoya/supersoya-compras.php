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
<div class="d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                <?= $VISTA->VISTA; ?>
                </h5>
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
                <!--begin::Data range-->
				<a href="#" class="btn btn-sm btn-light font-weight-bold ml-2" id="date_range_picker" data-toggle="tooltip" title="" data-placement="right" data-original-title="Selecciona fechas">
					<span class="text-muted font-size-base font-weight-bold mr-2" id="date_range_picker_title"></span>
					<span class="text-primary font-size-base font-weight-bolder" id="date_range_picker_date">Jan 17 - Feb 15</span>
				</a>
				<!--end::Data range-->
                <a v-on:click="obtener_ordenes_de_compras_by_proveedor" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
            <!--end::Info-->
            <div class="dropdown dropdown-inline ml-2" v-if="folioSelected != ''">
                <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="icon text-dark-50 flaticon-download-1"></i> Exportar
                </button>
                <div class="dropdown-menu dropdown-menu-sm">
                    <ul class="navi">
                        <li class="navi-item">
                            <a href="#" v-if="distribuidores()" @click="abrirModalExportadoEspecial()" class="navi-link">
                                <span class="navi-icon">
                                    <i class="icon text-dark-50 flaticon-download-1"></i>
                                </span>
                                <span class="navi-text">Exportado especial</span>
                            </a>
                        </li>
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
                    <div class="card-body p-7" id="card-body">
                        <div class="row">
                            <div v-show="select_proveedor && ordenes.length > 0" class="form-group col-12">
                                <div class="table-responsive w-50" style="border-right: 5px solid #ced2d5; height: 30vh">
                                    <table class="table table-hover" style="height: 40vh" id="table-ordenes">
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th text-center" scope="col">Tm</th>
                                                <th class="font-size-lg now-wrap-th text-center" scope="col">Folio</th>
                                                <th class="font-size-lg now-wrap-th text-center" scope="col">F.inicio</th>
                                                <th class="font-size-lg now-wrap-th text-center" scope="col">F.fin</th>
                                                <th class="font-size-lg now-wrap-th text-center" scope="col">Importe</th>
                                                <th class="font-size-lg now-wrap-th text-center" scope="col">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">
                                            <tr v-for="(orden, index) in ordenes" v-on:click="obtener_orden_compra(orden.FOLIO, index)">
                                                <td class="now-wrap-th text-center p-0">
                                                    <div class="checkbox-inline">
                                                        <label class="checkbox">
                                                            <input v-model="orden.SELECTED" type="checkbox" name="Checkboxes2" />
                                                            <span></span>
                                                            {{orden.dpmov}}
                                                        </label>
                                                    </div>
                                                </td>
                                                <td class="now-wrap-th p-0">{{orden.FOLIO}}</td>
                                                <td class="now-wrap-th p-0">{{orden.FECHA_INICIO}}</td>
                                                <td class="now-wrap-th p-0">{{orden.FECHA_FIN}}</td>
                                                <td class="now-wrap-th p-0">${{orden.IMPORTE}}</td>
                                                <td class="now-wrap-th p-0"><button class="btn btn-outline-dark btn-sm p-1" @click="cancelarOrden(orden.FOLIO)">Cancelar orden</button><button class="btn btn-outline-dark btn-sm p-1 ml-1" @click="editarOrdenCompra(orden.FOLIO)">Editar orden</button></td>
                                            </tr>
                                            <tr v-for="(borrador, index) in borradores" v-on:click="obtener_orden_compra(borrador.FOLIO, index)">
                                                <td class="now-wrap-th text-center p-0">
                                                    <div class="checkbox-inline">
                                                        <label class="checkbox">
                                                            <input v-model="borrador.SELECTED" type="checkbox" name="Checkboxes2" />
                                                            <span></span>
                                                            Borrador
                                                        </label>
                                                    </div>
                                                </td>
                                                <td class="now-wrap-th p-0">{{borrador.FOLIO}}</td>
                                                <td class="now-wrap-th p-0">{{borrador.FECHA_INICIO}}</td>
                                                <td class="now-wrap-th p-0">{{borrador.FECHA_FIN}}</td>
                                                <td class="now-wrap-th p-0">${{borrador.IMPORTE}}</td>
                                                <td class="now-wrap-th p-0"><button class="btn btn-outline-dark btn-sm p-1 ml-1" @click="editarBorrador(borrador.FOLIO)">Editar Borrador</button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div id="tablapdf" style="width: 100%; display: flex;">
                                <div v-show="select_proveedor && productos.length > 0" class="col-md-4 pr-0">
                                    <div class="table-responsive" style="border-right: 5px solid #ced2d5; height: 60vh" id="first_table">
                                        <table class="table" style="height: 50vh">
                                            <thead class="thead">
                                                <tr>
                                                    <th class="font-size-lg now-wrap-th" scope="col">Clave</th>
                                                    <th class="font-size-lg now-wrap-th" scope="col">Descripción</th>
                                                    <th class="font-size-lg now-wrap-th" scope="col">Empaque</th>
                                                    <th class="font-size-lg now-wrap-th" scope="col">Costo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="producto in productos" :class="producto.TIPO_EMPAQUE_CLASS">
                                                    <th class="now-wrap-th p-0" scope="row">{{producto.ID_PRODUCTO}}</th>
                                                    <td class="now-wrap-th p-0"><a :href="'./?view=supersoya-producto&menu=supersoya-productos&iclave=' + producto.ID_PRODUCTO" target="_blank">{{producto.NOMBRE_PRODUCTO}}</a></td>
                                                    <td class="now-wrap-th p-0">{{producto.UNIDAD_PRODUCTO}} {{producto.EMPAQUE_PRODUCTO}}</td>
                                                    <td class="now-wrap-th p-0">{{'$ ' + producto.COSTO_PRODUCTO}}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4">
                                                        Total (Cantidad)
                                                        <br>
                                                        Total (Costo)
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div v-show="select_proveedor && productos.length > 0" class="col-md-8 pl-0">
                                    <div class="table-responsive" style="height: 60vh" id="second_table">
                                        <table class="table" style="height: 50vh">
                                            <thead class="thead">
                                                <tr>
                                                    <th v-for="tienda in tiendas" class="now-wrap-th text-center" scope="col"><a :href="'./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=' + tienda.ID_TIENDA" target="_blank">{{tienda.NOMBRE_TIENDA}}</a></th>
                                                    <th class="now-wrap-th text-center" scope="col">TOTAL</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(producto, index) in productos" :class="producto.TIPO_EMPAQUE_CLASS">
                                                    <td data-toggle="tooltip" v-bind:title="producto.NOMBRE_PRODUCTO"  v-for="(tienda, indext) in tiendas" v-on:click="obtener_existencia_producto_tienda(index, tienda.ID_TIENDA)" class="text-center td-hover now-wrap-th p-0">
                                                        {{obtener_cantidad_ordenada(index, tienda.ID_TIENDA)}}
                                                    </td>
                                                    <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                                        {{producto.TOTAL_COMPRAR}} 
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center font-weight-boldest now-wrap-th p-0" v-for="tienda in tiendas">
                                                        {{obtener_compra(tienda.ID_TIENDA)}}<br>
                                                        ${{obtener_sum_compra(tienda.ID_TIENDA)}}
                                                    </td>
                                                    <td class="text-center font-weight-boldest now-wrap-th p-0">
                                                        {{sum_total_compras.TOTAL_SUM_PRODUCTOS}}<br>
                                                        ${{sum_total_compras.TOTAL_SUMA_COMPRAS}} 
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <div v-if="(!select_proveedor || !flag_busqueda) && ordenes.length == 0" class="alert alert-light" role="alert">
                            Elije el proveedor para mostrar sus ordenes de compra
                        </div>
                        <div v-if="select_proveedor && flag_busqueda && ordenes.length == 0" class="alert alert-light" role="alert">
                            No se encontraron ordenes para este proveedor
                        </div>
                        <div v-if="productos.length == 0 && ordenes.length == 0 && flag_busqueda" class="alert alert-light" role="alert">
                            No se encontraron productos para este proveedor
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
            <div class="modal-content d-flex flex-column" style="min-height: 80vh;">
                <div class="modal-header">
                    <h5 class="modal-title">Exportar a PDF</h5>
                    <button type="button" class="close" @click="cerrarModalPDF()" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <object id="objpdf" type="application/pdf" class="flex-grow-1"> </object>
                <div v-if="pdfBlob != null" class="modal-footer">
                    <button type="button" class="btn btn-danger font-weight-bold" @click="cerrarModalPDF()">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="enviarCorreo()">
                        Enviar por correo
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- modal exportado especial -->
    <div class="modal" id="modal_exportado_especial" data-backdrop="static" tabindex="-1" role="dialog" >
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
                    <h5 class="modal-title">Exportado especial</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="$('#modal_exportado_especial').hide();">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <div class="row">
                        <div class="d-flex gx-3">
                            <button v-for="tienda in dataExport.TIENDAS" class="btn btn-primary mr-3" @click="exportarEspecial(tienda.ID_TIENDA)">
                                <i class="fas fa-file-download"></i>
                                {{tienda.NOMBRE_TIENDA}}
                            </button>
                        </div>
                        
                        <!-- <label class="checkbox checkbox-lg mr-0 mb-4 form-group col-md-4">
                            <input v-model="tiendas_seleccionadas" :value="tienda.TCLAVE" type="checkbox" @click="exportarEspecial()" />
                            <span></span>
                            {{tienda.TNOMBRE}}
                        </label> -->
                    </div>
                    <!-- <button class="btn btn-primary" @click="exportarEspecial()">Tienda 1</button>
                    <button class="btn btn-primary" @click="exportarEspecial()">Tienda 2</button> -->
				</div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"  onclick="$('#modal_exportado_especial').hide();">Cerrar</button>
				</div>
			</div>
		</div>
	</div>

</div>