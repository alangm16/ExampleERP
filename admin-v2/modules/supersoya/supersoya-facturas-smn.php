<style>
    .btn-SMN {
        display: block;
        width: 100%;
        border-color: #E4E6EF;
        background-color: transparent;
    }

    .content-controls {
        margin-top: 1.75rem;
    }

    .now-wrap-th {
        white-space: nowrap;
    }

    thead tr:nth-child(1) th {
        background: white;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .table th, .table td {
        padding: 0;
    }
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
                <!--end::Page Title-->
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
                            <div class="form-group content-controls col-2">
                                <input type="file" id="archivo_txt" @change="cambioArchivo" accept="text/plain" style="display: none;"/>
                                <button  id="" @click="cargarArchivo()" class="btn btn-lg btn-text-dark-50 font-weight-bold btn-hover-bg-light btn-SMN"><!--  -->
                                    Carga archivo
                                </button>
                                <button  id="" @click="importarArchivo()" class="btn btn-lg btn-text-dark-50 font-weight-bold btn-hover-bg-light btn-SMN mt-2" :disabled='importar_disabled'><!-- @click="descargaExcel()" -->
                                    Importar
                                </button>
                            </div>
                            <div class="form-group content-controls col-6">
                                <div class="d-flex">
                                    <label class="col-form-label text-left mr-3">Proveedor:</label>
                                    <select v-model="select_proveedor" class="form-control select2" id="select-proveedores">
                                        <option v-for="proveedor in proveedores" :value="proveedor.PCLAVE">
                                            {{proveedor.PCLAVE.toString().padStart(3, '0') + " " + proveedor.PRAZON}}
                                        </option>
                                    </select>
                                </div>
                                <div class="mt-2">
                                    <label class="col-form-label text-left">Importar por:</label>
                                    <div class="d-flex">
                                        <div class="form-check mr-4">
                                            <input class="form-check-input" type="radio" name="importarPor" id="importarPor1" value="clave_proveedor" v-model="importar_por">
                                            <label class="form-check-label" for="importarPor1">Clave Proveedor</label>
                                        </div>
                                        <div class="form-check mr-4">
                                            <input class="form-check-input" type="radio" name="importarPor" id="importarPor1" value="clave_dasta" v-model="importar_por">
                                            <label class="form-check-label" for="importarPor1">Clave Dasta</label>
                                        </div>
                                        <div class="form-check mr-4">
                                            <input class="form-check-input" type="radio" name="importarPor" id="importarPor1" value="codigo_barras" v-model="importar_por">
                                            <label class="form-check-label" for="importarPor1">Codigo de Barras</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group content-controls col-2">
                                <div class="d-flex">
                                    <label class="col-form-label text-left mr-3">ODC:</label>
                                    <div class="">
                                        <input v-model.trim="odc" class="form-control form-control-lg form-control-solid" type="text">
                                    </div>
                                </div>
                                <label class="text-left mt-4">Cantidad</label>
                                <div class="form-check ml-3">
                                    <input class="form-check-input" type="radio" name="cantidad" id="cantidad1" value="empaque" v-model="cantidad">
                                    <label class="form-check-label" for="cantidad1">Empaque</label>
                                </div>
                                <div class="form-check ml-3 mt-1">
                                    <input class="form-check-input" type="radio" name="cantidad" id="cantidad1" value="pieza" v-model="cantidad">
                                    <label class="form-check-label" for="cantidad1">Pieza</label>
                                </div>
                            </div>
                            <div class="form-group content-controls col-2">
                                <label class="text-left mt-4">Mostrar</label>
                                <div class="form-check ml-3">
                                    <input class="form-check-input" type="radio" name="mostrar" id="mostrar1" value="todos" v-model="mostrar">
                                    <label class="form-check-label" for="mostrar1">Todos</label>
                                </div>
                                <div class="form-check ml-3 mt-1">
                                    <input class="form-check-input" type="radio" name="mostrar" id="mostrar1" value="solo_ok" v-model="mostrar">
                                    <label class="form-check-label" for="mostrar1">Solo OK</label>
                                </div>
                                <div class="form-check ml-3 mt-1">
                                    <input class="form-check-input" type="radio" name="mostrar" id="mostrar1" value="errores" v-model="mostrar">
                                    <label class="form-check-label" for="mostrar1">Errores</label>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive" style="height: 65vh" id="second_smn">
                            <table class="table" style="height: 50vh">
                                <thead class="thead">
                                    <tr>
                                        <th class="now-wrap-th text-center" scope="col">Clave</th>
                                        <th class="now-wrap-th text-center" scope="col">Producto</th>
                                        <th class="now-wrap-th text-center" scope="col">Codigobarras</th>
                                        <th class="now-wrap-th text-center" scope="col">Descripción</th>
                                        <th class="now-wrap-th text-center" scope="col">Cantidad</th>
                                        <th class="now-wrap-th text-center" scope="col">Folio</th>
                                        <th class="now-wrap-th text-center" scope="col">Cliente</th>
                                        <th class="now-wrap-th text-center" scope="col">Fecha</th>
                                        <th class="now-wrap-th text-center" scope="col">Tienda</th>
                                        <th class="now-wrap-th text-center" scope="col">Empaque</th>
                                        <th class="now-wrap-th text-center" scope="col">Loc</th>
                                        <th class="now-wrap-th text-center" scope="col">Consec</th>
                                        <th class="now-wrap-th text-center" scope="col">Diferencias</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="detalle in factura_detallada">
                                        <td class="font-size-lg text-center">
                                            {{detalle.clave}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.producto}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.codigobarras}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.descripcion}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.cantidad}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.folio}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.cliente}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.fecha}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.tienda}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.empaque}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.loc}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.consec}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{detalle.diferencias}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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
