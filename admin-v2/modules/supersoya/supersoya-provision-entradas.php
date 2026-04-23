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
                <div class="max-w-300px">
                    <select v-model="select_proveedor" class="form-control select2" id="select_proveedores">
                        <option v-for="proveedor in proveedores" :value="proveedor.ID_PROVEEDOR">
                            {{proveedor.ID_PROVEEDOR}} {{proveedor.PROVEEDOR_BUSCADOR}}
                        </option>
                    </select>
                </div>
                <!--begin::Data range-->
				<div class="row">
                    <label class="col-form-label text-lg-right text-left ml-5 mr-1">Fecha de inicio</label>
                    <div class="">
                        <div class="input-group date">
                            <input class="form-control" type="date" v-model="inicio">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-calendar-check-o"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="ml-2">
                        <div class="input-group text">
                            <input class="form-control" type="text" v-model="folio" placeholder="Folio de ODC">
                        </div>
                    </div>
                </div>
				<!--end::Data range-->
                <a @click="obtenerOrdenesCompra()" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
            <!--end::Info-->
            <!-- <div class="d-flex align-items-center" v-if="folioSelected != ''">
                <button v-if="distribuidores()" @click="abrirModalExportadoEspecial()" class="btn btn-primary btn-hover-primary mr-2" >
                    Exportado especial
                </button>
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
                        <div class="row">
                            <div v-show="ordenes.length > 0" class="form-group col-6">
                                <div class="table-responsive w-100" style="border-right: 5px solid #ced2d5; height: 30vh">
                                    <table class="table table-hover" style="height: 20vh" id="table-ordenes">
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th" scope="col">Tm</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Folio</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">F.inicio</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">F.fin</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Importe</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-right">
                                            <tr v-for="(orden, index) in ordenes" v-on:click="obtener_orden_compra(orden.FOLIO, index, orden.pclave)">
                                                <td class="now-wrap-th p-0">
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
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div v-show="facturas.length > 0" class="form-group col-6">
                                <div class="table-responsive w-100" style="border-right: 5px solid #ced2d5; height: 30vh">
                                    <table class="table table-hover" style="height: 20vh" id="table-facturas">
                                        <thead class="thead">
                                            <tr class="text-center">
                                                <th class="font-size-lg now-wrap-th" scope="col">Tienda</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Folio ODC</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Folio Factura</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Fecha</th>
                                                <th class="font-size-lg now-wrap-th" scope="col">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody class="text-center">
                                            <tr v-for="(factura, index) in facturas" class="now-wrap-th p-0">
                                                <td class="now-wrap-th p-0">{{factura.TNOMBRE}}</td>
                                                <td class="now-wrap-th p-0">{{factura.ATMREF}}</td>
                                                <td class="now-wrap-th p-0">{{factura.FOLIO_FACTURA}}</td>
                                                <td class="now-wrap-th p-0">{{factura.ULT_ACT}}</td>
                                                <td class="now-wrap-th p-0"><button @click="facturaEditar(factura.FOLIO_FACTURA, factura.TCLAVE, factura.ATMREF)" class="btn btn-outline-dark btn-sm">Modificar</button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div v-if="flagSelectOrden && facturas.length == 0" class="col-6 alert alert-light" role="alert">
                                Esta orden de compra no tiene facturas asociadas aún
                            </div>
                            <div v-show="productos.length > 0" class="col-md-4 pr-0">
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
                                                <td class="now-wrap-th p-0">{{producto.NOMBRE_PRODUCTO}}</td>
                                                <td class="now-wrap-th p-0">{{producto.UNIDAD_PRODUCTO}} {{producto.EMPAQUE_PRODUCTO}}</td>
                                                <td class="now-wrap-th p-0">{{'$ ' + producto.COSTO_PRODUCTO}}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="now-wrap-th p-0">
                                                    Total (Cantidad)
                                                    <br>
                                                    Total (Costo)
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div v-show="productos.length > 0" class="col-md-8 pl-0">
                                <div class="table-responsive" style="height: 60vh" id="second_table">
                                    <table class="table" style="height: 50vh">
                                        <thead class="thead">
                                            <tr>
                                                <th v-for="tienda in tiendas" class="now-wrap-th text-center" scope="col">{{tienda.NOMBRE_TIENDA}}</th>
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
                                                    {{obtener_compra(tienda.ID_TIENDA)}} <br>
                                                    ${{obtener_sum_compra(tienda.ID_TIENDA)}}
                                                </td>
                                                <td class="text-center font-weight-boldest now-wrap-th p-0">
                                                    {{sum_total_compras.TOTAL_SUM_PRODUCTOS}} <br>
                                                    ${{sum_total_compras.TOTAL_SUMA_COMPRAS}}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-if="ordenes.length == 0" class="alert alert-light" role="alert">
                            Elige un proveedor, fecha de inicio o folio de orden de compra
                        </div>
                        <div v-if="!flagSelectOrden && ordenes.length > 0" class="alert alert-light mt-2" role="alert">
                            Elige una orden de compra para ver las facturas y el listado de productos
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
     <!-- modal editar OD factura -->
     <div class="modal" id="modalEditar" data-backdrop="static" tabindex="-1" role="dialog" >
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content d-flex flex-column">
                <div class="modal-header">
                    <h5 class="modal-title">Provisión de entradas</h5>
                    <button type="button" class="close" @click="cerrarModalPDF()" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <div class="mb-3">
                            <label for="tienda" class="form-label">Tienda</label>
                            <input class="form-control" type="text" name="tienda" v-model="odcEditar.TNOMBRE" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="orden" class="form-label">ODC</label>
                            <input class="form-control" type="text" name="orden" v-model="odcEditar.ATMREF" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input class="form-control" type="text" name="fecha" v-model="odcEditar.ATMFECHA" disabled>
                        </div>
                        <div class="mb-3">
                            <label for="factura" class="form-label">Factura</label>
                            <input class="form-control" type="text" name="factura" v-model="odcEditar.DPFOLIO">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger font-weight-bold" @click="cerrarModalPDF()">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="editarFactura()">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>