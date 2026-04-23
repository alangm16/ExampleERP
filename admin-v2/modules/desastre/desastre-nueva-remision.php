<style>
input[type=number]::-webkit-inner-spin-button,
input[type=number]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type=number] {
    -moz-appearance: textfield;
}

#tabla-cortes-detalles {
    overflow-y: auto;
    max-height: 50vh;
}

#tabla-cortes-detalles thead th {
    position: sticky;
    top: 0;
    z-index: 1;
    background-color: white;
}
</style>
<?= $_REQUEST['id'] ? '<script>const id = ' . $_REQUEST['id'] . '</script>' : '<script>const id = null </script>' ?>
<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();"
                    class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
                    data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Productos de una remisión
                </h5>

                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold mr-2" id="kt_subheader_total">{{remision.ID}}</span>
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{remision.NOMBRE}}</span>
                </div>
                <!--end::Title-->
            </div>
            <div class="d-flex align-items-center">
                <button v-if="(id_tab != 3 && cargados >=1) || all_data.length == 0 "
                    class="btn btn-warning btn-warning--icon mr-2" disabled>
                    <span>
                        <span>Cargar Productos </span>
                    </span>
                </button>
                <button v-if="id_tab != 3 && cargados == 0 && all_data.length > 0"
                    class="btn btn-primary btn-primary--icon mr-2" @click="cargar_existencias()">
                    <span>
                        <span>Cargar Productos</span>
                    </span>
                </button>
                <button v-if="id_tab ==3" class="btn btn-primary btn-primary--icon mr-2" @click="cargar_archivo()">
                    <span>
                        <span>Cargar Archivo</span>
                    </span>
                </button>
                <!--end::Dropdown-->
                <!-- <a @click="abrir_modal"  class="btn btn-primary">
							Cargar Excel
						</a> -->

                <!--end::Actions-->
            </div>
            <!--end::Details-->
        </div>
    </div>

    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">

        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container">

                <!--begin::Card-->
                <div class="card card-custom">
                    <div class="card-header card-header-tabs-line nav-tabs-line-3x" style="padding: 1rem 1.5rem;">
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <!--begin::Item-->
                                <li class="nav-item mr-3">
                                    <a class="nav-link" v-bind:class="[id_tab === 1 ? 'active' : '']" @click="tabs(1)">
                                        <span class="nav-text font-size-lg">Productos</span>
                                    </a>
                                </li>
                                <div v-if="adquisicion=='consignación'">
                                    <li class="nav-item mr-3">
                                        <a class="nav-link" v-bind:class="[id_tab === 2 ? 'active' : '']"
                                            @click="tabs(2)">
                                            <span class="nav-text font-size-lg">Cortes</span>
                                        </a>
                                    </li>
                                </div>
                                <li class="nav-item mr-3">
                                    <a class="nav-link" v-bind:class="[id_tab === 3 ? 'active' : '']" @click="tabs(3)">
                                        <span class="nav-text font-size-lg">Archivos</span>
                                    </a>
                                </li>

                                <!--end::Item-->
                            </ul>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <div class="card-body pt-md-15 px-md-18">
                        <div v-show="id_tab==1">
                            <h6>Agrega productos a una remisión </h6>
                            <form class="d-flex mt-5">
                                <div class="form-group d-flex">
                                    <div class="d-flex align-items-center">
                                        <p style="margin-top: 10px !important">Busca por ISBN</p>
                                        <div style="width: 30vw !important" class="input-icon mr-3 ml-3">
                                            <input type="text" v-model="busqueda" class="form-control"
                                                placeholder="ISBN" @keyup.Enter="obtener_busqueda()" />
                                            <span>
                                                <i class="flaticon2-search-1 text-muted"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-primary btn-primary--icon mr-2" @click="obtener_busqueda()">
                                        <span>
                                            <i class="la la-search"></i>
                                            <span>Buscar</span>
                                        </span>
                                    </button>
                                    <button v-if="adquisicion=='consignación'" :disabled="vendidos_remision <= 0"
                                        type="button" class="btn btn-primary" data-toggle="modal"
                                        data-target="#exampleModal">
                                        Corte
                                    </button>
                                    <button v-if="adquisicion=='consignación'" type="button" class="btn btn-primary"
                                        data-toggle="modal" data-target="#exampleModalScrollable">
                                        Devolución
                                    </button>
                                    <a :href="global_repo+'/'+remision.ARCHIVO" target="_blank"
                                        v-show="remision.ARCHIVO !== null"
                                        class="btn btn-icon btn-light btn-hover-primary btn-lg" data-toggle="tooltip"
                                        data-placement="top" data-original-title="Ver factura">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>
                                    <a v-show="remision.ARCHIVO === null"
                                        class="btn btn-icon btn-light btn-hover-primary btn-lg" @click="abrir_modal3()"
                                        data-toggle="tooltip" data-placement="top" data-original-title="Subir factura">
                                        <i class="fas fa-upload"></i>
                                    </a>

                                </div>
                            </form>
                        </div>
                        <div v-show="id_tab==2">
                            <h6>Cortes </h6>
                        </div>
                        <p class="font-weight-bolder">
                        <div class="container">
                            <div class="row">
                                <div class="col">
                                    <ul class="list-group">
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div v-if="(adquisicion=='consignación' && id_tab != 3)"
                                                v-on="mostrar_total()">
                                                <!-- 	<span class="font-weight-bolder">Total a pagar a proveedor: </span>{{total_pagar | divisa}}<br>
										<span v-if="cargados==1" class="font-weight-bolder">Total pagado: </span>{{total_pagar -total_pagado | divisa}}<br> -->
                                                <span class="font-weight-bolder">Ganancias totales:
                                                </span>{{ganancias | divisa}}
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div v-if="adquisicion !='consignación' || id_tab != 3"
                                                v-on="mostrar_total()">
                                                <span class="font-weight-bolder">Total pagado a proveedor:
                                                </span>{{total_pagar | divisa}}<br>
                                                <!-- <span class="font-weight-bolder">Ganancias totales: </span>{{ganancias | divisa}} -->
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="font-weight-bolder">Subtotal:
                                                </span>{{subtotal | divisa}}<br>
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="font-weight-bolder">Total: </span>{{total | divisa}} <br>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col" v-on="cantidad_registros_ejemplares()">
                                    <ul class="list-group">
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="font-weight-bolder">Cantidad de registros:
                                                </span>{{cantidad_registros}}<br>
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="font-weight-bolder">Cantidad de ejemplares:
                                                </span>{{cantidad_ejemplares}}<br>
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="font-weight-bolder">Descuento:
                                                </span>{{descuento | divisa}}<br>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col">
                                    <ul class="list-group">
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="font-weight-bolder">Fecha de Carga:
                                                </span>{{fecha_carga | formatDate}}<br>
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="font-weight-bolder">Fecha de Recepción:
                                                </span>{{remision.FECHA_RECEPCION | formatDate}}<br>
                                            </div>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <span class="font-weight-bolder">Tipo de Remisión:
                                                </span>{{remision.ADQUISICION}} <br>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        </p>
                        <div class="modal fade" id="exampleModalScrollable" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Devolución</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <!--begin: Datatable-->
                                        <table
                                            class="table table-separate table-hover table-head-custom table-checkable display nowrap"
                                            id="datatable-modal-devolucion">
                                            <thead>
                                                <tr>
                                                    <th>NOMBRE</th>
                                                    <th>VALOR DE COSTO</th>
                                                    <th>TOTAL VENDIDOS</th>
                                                    <th>RESTANTES</th>
                                                    <th>A PROVEEDOR</th>
                                                </tr>
                                            </thead>
                                        </table>
                                        <!--end: Datatable-->

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-primary font-weight-bold"
                                            data-dismiss="modal">Cancelar</button>
                                        <button type="button" class="btn btn-primary"
                                            @click="suma_inputs()">Devolver</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Corte: {{remision.NOMBRE}}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <!--begin::Card-->
                                    <div class="modal-body">

                                        <!--begin: Datatable-->
                                        <table
                                            class="table table-separate table-hover table-head-custom table-checkable display nowrap"
                                            id="datatable-modal">
                                            <thead>
                                                <tr>
                                                    <th>LIBRO</th>
                                                    <th>VENDIDOS EN CORTE</th>
                                                    <th>PRECIO DE VENTA</th>
                                                    <th>COSTO</th>
                                                    <th>PAGO A PROVEEDOR</th>
                                                </tr>
                                            </thead>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4" style="text-align:right">TOTAL A PAGAR:</th>
                                                    <th id="total" class="total" name="total"></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <!--end: Datatable-->
                                    </div>
                                    <!--end::Card-->
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light-primary font-weight-bold"
                                            data-dismiss="modal">Cancelar</button>
                                        <button type="button" class="btn btn-primary"
                                            @click="realizar_corte_detalles_todos()">Guardar corte</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--begin: Datatable-->
                        <div v-show="id_tab==1">
                            <div class="checkbox-list">
                                <label class="checkbox">
                                    <input type="checkbox" v-model="mostrar_valores_default" />
                                    <span></span>
                                    Modificar valores por defecto
                                </label>
                            </div>
                            <div v-show="mostrar_valores_default">
                                <div class="form-group row">
                                    <label class="col-3 col-form-label">Tipo de costo</label>
                                    <div class="col-9">
                                        <div class="input-group">
                                            <select class="form-control" v-model="tipo_costo_default">
                                                <!-- v-model -->
                                                <option value="" disabled>Seleccione</option>
                                                <option value="porcentaje">Porcentaje</option>
                                                <option value="valor">Valor</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-3 col-form-label">Valor costo</label>
                                    <div class="col-9">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">
                                                    <i v-if="tipo_costo_default == 'valor'"
                                                        class="la la-dollar-sign pr-1"></i>
                                                    <i v-if="tipo_costo_default == 'porcentaje'"
                                                        class="la la-percent pr-1"></i>
                                                </span>
                                            </div>
                                            <input class="form-control form-control-lg form-control-solid txt-moneda"
                                                v-model="valor_costo_default"><!-- v-model -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <table class="table table-separate table-hover table-head-custom table-checkable"
                                id="datatable-resultados">
                                <thead>
                                    <tr>
                                        <th>ISBN</th>
                                        <th>Titulo</th>
                                        <th>Autor</th>
                                        <th>Editorial</th>
                                        <th>Cantidad</th>
                                        <th>Precio de Venta</th>
                                        <th>Información de Ventas</th>
                                        <th>Detalle de Precios</th>
                                        <!-- <th>Total Vendidos</th>
										<th>Libros Devueltos</th>
										<th>Tipo de Costo</th>
										<th>Valor de Costo</th>
										<th>Vendidos este Corte</th>
										<th>Porcentaje a Deber</th>
										<th>Descuento</th> -->

                                        <th></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div v-show="id_tab==3">
                            <table class="table table-separate table-hover table-head-custom table-checkable"
                                id="databale-archivos">
                                <thead>
                                    <tr>
                                        <th>Nombre de archivo</th>
                                        <th>fecha</th>
                                        <th>cometarios</th>
                                        <th>Archivo</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div id="tabla-cortes-detalles">
                            <table v-show="id_tab==2"
                                class="table table-separate table-hover table-head-custom table-checkable table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Estatus</th>
                                        <th>Fecha</th>
                                        <th>Número de productos</th>
                                        <th>Pagar a proveedor</th>
                                        <th>Ganancias</th>
                                        <th>Archivo</th>
                                        <th>Archivo Extra</th>
                                    </tr>
                                </thead>
                                <tr v-for="data in all_corte">
                                    <td>{{data.ID}}</td>
                                    <td>{{data.ESTATUS}}</td>
                                    <td>{{data.FECHA}}</td>
                                    <td>{{data.TOTAL_PRODUCTOS}}</td>
                                    <td>{{data.TOTAL_PAGAR | divisa}}</td>
                                    <td>{{data.GANANCIA | divisa}}</td>
                                    <td>
                                        <a :href="global_repo+'/'+data.ARCHIVO" target="_blank"
                                            v-show="data.ARCHIVO !== ''"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm"
                                            data-toggle="tooltip" data-placement="top"
                                            data-original-title="Ver factura">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>
                                        <a v-show="data.ARCHIVO === ''"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm"
                                            @click="abrir_modal(data.ID)" data-toggle="tooltip" data-placement="top"
                                            data-original-title="Subir factura">
                                            <i class="fas fa-upload"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <a :href="global_repo+'/'+data.ARCHIVO_EXTRA" target="_blank"
                                            v-show="data.ARCHIVO_EXTRA!==NULL"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm"
                                            data-toggle="tooltip" data-placement="top"
                                            data-original-title="Ver Archivo">
                                            <i class="fas fa-file-invoice"></i>
                                        </a>
                                        <a v-show="data.ARCHIVO_EXTRA===NULL"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm"
                                            @click="abrir_modalExtra(data.ID)" data-toggle="tooltip"
                                            data-placement="top" data-original-title="Subir factura">
                                            <i class="fas fa-upload"></i>
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->


        <!-- Modal Agregar Producto-->
        <div class="modal fade" id="modal-agregar-producto" data-backdrop="static" tabindex="-1" role="dialog"
            aria-labelledby="modal-nuevo-usuario-label" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Nombre
                                    <span v-if="validar.NOMBRE == true">*</span>
                                    <span v-if="validar.NOMBRE == false">**</span>
                                </label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model="nombre" class="form-control" type="text" name="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">SKU
                                    <span v-if="validar.SKU == true">*</span>
                                    <span v-if="validar.SKU == false">**</span>
                                </label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model="sku" id="txt_sku" class="form-control" type="text" name="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Autor
                                    <span v-if="validar.AUTOR == true">*</span>
                                    <span v-if="validar.AUTOR == false">**</span>
                                </label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model="autor" class="form-control" type="text" name="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Editorial
                                    <span v-if="validar.EDITORIAL == true">*</span>
                                    <span v-if="validar.EDITORIAL == false">**</span>
                                </label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model="op_editorial" class="form-control" type="text" name="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Tipo de costo</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <select class="form-control" v-model="tipo_costo">
                                            <option value="" disabled>Seleccione</option>
                                            <option value="porcentaje">Porcentaje</option>
                                            <option value="valor">Valor</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Valor costo</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-dollar-sign pr-1" v-if="tipo_costo == 'valor'"></i>
                                                <i class="la la-percent pr-1" v-if="tipo_costo == 'porcentaje'"></i>
                                            </span>
                                        </div>
                                        <input v-model="valor_costo"
                                            class="form-control form-control-lg form-control-solid txt-moneda">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-3 col-form-label">Precio
                                    <span v-if="validar.PRECIO == true">*</span>
                                    <span v-if="validar.PRECIO == false">**</span>
                                </label>
                                <div class="col-9">
                                    <div class="input-group input-group-lg input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-dollar-sign pr-1"></i>
                                            </span>
                                        </div>
                                        <input type="number" v-model="precio"
                                            class="form-control form-control-lg form-control-solid txt-moneda">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Cantidad</label>
                                <div class="col-9">
                                    <div class="input-group input-group-lg input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-boxes pr-1"></i>
                                            </span>
                                        </div>
                                        <input type="number" v-model="cantidad" min="1" pattern="^[0-9]+"
                                            class="form-control form-control-lg form-control-solid" value="1">
                                    </div>
                                </div>
                                <br>

                            </div>
                            <!-- <div class="form-group row">
								<label class="col-3 col-form-label">Descuento</label>
								<div class="col-9">
									<div class="input-group input-group-lg input-group-solid">
										<div class="input-group-prepend">
											<span class="input-group-text">
												<i class="fas fa-percent" style="font-size: 0.8em;"></i>
											</span>
										</div>
										<input type="number" min="0" v-model="descuento" pattern="^[0-9]+" class="form-control form-control-lg form-control-solid" value="0">
									</div>
								</div>
								<br>
							</div> -->
                            <p class="text-right"> * Datos obtenidos de Metabooks </p>
                            <p class="text-right"> ** Datos obtenidos de inventario </p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary"
                            v-on:click="guardar_remision_nueva">Guardar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Editar Producto-->
        <div class="modal fade" id="modal-editar-producto" data-backdrop="static" tabindex="-1" role="dialog"
            aria-labelledby="modal-nuevo-usuario-label" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Nombre</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model="nombre" class="form-control" type="text" name="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">SKU</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model="sku" id="txt_sku" class="form-control" type="text" name="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Autor</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model="autor" class="form-control" type="text" name="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Editorial</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <input v-model="op_editorial" class="form-control" type="text" name="">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Tipo de costo</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <select class="form-control" v-model="tipo_costo">
                                            <option value="" disabled>Seleccione</option>
                                            <option value="porcentaje">Porcentaje</option>
                                            <option value="valor">Valor</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Valor costo</label>
                                <div class="col-9">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-dollar-sign pr-1" v-if="tipo_costo == 'valor'"></i>
                                                <i class="la la-percent pr-1" v-if="tipo_costo == 'porcentaje'"></i>
                                            </span>
                                        </div>
                                        <input v-model="valor_costo"
                                            class="form-control form-control-lg form-control-solid txt-moneda">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-3 col-form-label">Precio</label>
                                <div class="col-9">
                                    <div class="input-group input-group-lg input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-dollar-sign pr-1"></i>
                                            </span>
                                        </div>
                                        <input type="number" v-model="precio"
                                            class="form-control form-control-lg form-control-solid txt-moneda">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-3 col-form-label">Cantidad</label>
                                <div class="col-9">
                                    <div class="input-group input-group-lg input-group-solid">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="la la-boxes pr-1"></i>
                                            </span>
                                        </div>
                                        <input type="number" v-model="cantidad" min="1" pattern="^[0-9]+"
                                            class="form-control form-control-lg form-control-solid" value="1">
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="form-group row">
								<label class="col-3 col-form-label">Descuento</label>
								<div class="col-9">
									<div class="input-group input-group-lg input-group-solid">
										<div class="input-group-prepend">
											<span class="input-group-text">
												<i class="fas fa-percent" style="font-size: 0.8em;"></i>
											</span>
										</div>
										<input type="number" min="0" v-model="descuento" pattern="^[0-9]+" class="form-control form-control-lg form-control-solid" value="0">
									</div>
								</div>
								<br>
							</div> -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" v-on:click="guardar_remision">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal-carga" data-backdrop="static" tabindex="-1" role="dialog"
            aria-labelledby="modal-carga-label" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div>
                            <div class="form-group row">
                                <div class="col-12">
                                    <div id="dropzone_facturas"
                                        class="dropzone dropzone-default dropzone-success dz-clickable p-0">
                                        <div class="dropzone-msg dz-message needsclick">
                                            <h3 class="dropzone-msg-title">
                                                Tu Factura
                                            </h3>
                                            <span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 text-center py-5">
                                    <a @click="elimiar_archivo" id="remove_file_dropzone"
                                        class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar
                                        Archivo</a>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" v-on:click="subir_factura()">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal-cargaExtra" data-backdrop="static" tabindex="-1" role="dialog"
            aria-labelledby="modal-carga-label" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div>
                            <div class="form-group row">
                                <div class="col-12">
                                    <div id="dropzone_extras"
                                        class="dropzone dropzone-default dropzone-success dz-clickable p-0">
                                        <div class="dropzone-msg dz-message needsclick">
                                            <h3 class="dropzone-msg-title">
                                                Tu archivo
                                            </h3>
                                            <span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 text-center py-5">
                                    <a @click="elimiar_archivo" id="remove_file_dropzone"
                                        class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar
                                        Archivo</a>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" v-on:click="subir_extra()">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-carga3" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="modal-carga-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div>
                        <div class="form-group row">
                            <div class="col-12">
                                <div id="dropzone" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
                                    <div class="dropzone-msg dz-message needsclick">
                                        <h3 class="dropzone-msg-title">
                                            Tu Archivo
                                        </h3>
                                        <span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 text-center py-5">
                                <a @click="elimiar_archivo" id="remove_file_dropzone"
                                    class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar
                                    Archivo</a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold"
                        data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="subir_facturaR()">Guardar</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-editar-vendidos" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="modal-nuevo-usuario-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div>
                        <div class="form-group row">
                            <label class="col-3 ">Nombre</label>
                            <div class="col-9">
                                <div class="">
                                    <p>{{nombre}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3">SKU</label>
                            <div class="col-9">
                                <div class="">
                                    <p>{{sku}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3">Autor</label>
                            <div class="col-9">
                                <div class="">
                                    <p>{{autor}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 ">Editorial</label>
                            <div class="col-9">
                                <div>
                                    <p class="">{{op_editorial}}</p>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 ">Agregar Vendidos</label>
                            <div class="col-9">
                                <div class="">
                                    <input v-model="vendido" class="form-control" type="text" name="">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-3 ">Vendidos</label>
                            <div class="col-9">
                                <div class="">
                                    {{vendidos}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary"
                            v-on:click="actualizar_vendidos()">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_archivos" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="modal-steps-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-servicio-label">Adjuntar Documento </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row" v-if="url_archivo != ''">
                        <div class="col-6">
                            <!-- link para ver documento -->
                            <a :href="url_archivo" target="_blank"
                                class="btn btn-light-primary font-weight-bold btn-sm">Ver Archivo</a>
                        </div>
                        <!-- eliminar archivo -->
                        <div class="col-6">
                            <button type="button" class="btn btn-light-danger font-weight-bold btn-sm"
                                v-on:click="eliminar_archivo_drop()">Editar Archivo</button>
                        </div>
                    </div>
                    <div class="form-group row" v-else>
                        <div class="col-md-12">
                            <button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear
                                Dropzone</button>
                            <div class="dropzone dropzone-default dropzone-primary" id="archivo_remision">
                                <div class="dropzone-msg dz-message needsclick">
                                    <h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-3 col-form-label text-lg-right text-left">Nombre: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <input type="text" class="form-control" v-model="documento.NOMBRE"
                                    placeholder="Nombre del archivo">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-form-label col-3 text-lg-right text-left">Comentario:</label>
                        <div class="col-9">
                            <input type="text" class="form-control" v-model="documento.COMENTARIO"
                                placeholder="Comentario del archivo">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <div>
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Cancelar</button>
                        <button v-if="documento.ID == undefined" type="button" class="btn btn-primary"
                            @click="insertar_archivo()">Guardar</button>
                        <button v-else type="button" class="btn btn-primary"
                            @click="insertar_archivo()">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>