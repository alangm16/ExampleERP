<style>
    .btn-SMN {
        display: block;
        width: 100%;
        border-color: #E4E6EF;
        background-color: transparent;
    }
</style>


<div class="d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>
                <!--end::Page Title-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <!--end::subheader separation-->
                <div class="d-flex align-items-center">
                    <div class="d-flex mr-3">
                        <div class="max-w-300px mt-2 mb-2 mr-1">
                            <select v-model="Tienda" class="form-control datatable-input">
                                <option value="0" selected disabled>SELECCIONA TIENDA</option>
                                <option v-for="tienda in Tiendas" :value="tienda.TCLAVE">{{tienda.TNOMBRE}}</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex mr-3">
                        <div class="max-w-300px mt-2 mb-2 mr-1">
                            <input type="date" v-model="Fecha" class="form-control datatable-input">
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <a v-on:click="getInventario" data-toggle="tooltip" data-placement="top" data-original-title="Elige una empresa y da click aqui para descargar el archivo de artículos" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base lg-2 ml-2">
                    <i class="fas fa-file-download icon-lg"></i>
                    Archivo de artículos
                </a>
                <a v-on:click="ajustarInventario" data-toggle="tooltip" data-placement="top" data-original-title="Elige una empresa y da click aqui para realizar el Ajuste" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base lg-2 ml-2">
                    <i class="fas fa-cog icon-lg"></i>
                    Realizar Ajuste
                </a>
                <a v-show="ExistenElementosExcel" v-on:click="exportarExcel" data-toggle="tooltip" data-placement="top" data-original-title="Elige una empresa y da click aqui para descargar el reporte" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base lg-2 ml-2">
                    <i class="fas fa-file-download icon-lg"></i>
                    Reporte Diferencias
                </a>
                <a v-show="ExistenElementosValuacion" v-on:click="exportarPdf" data-toggle="tooltip" data-placement="top" data-original-title="Elige una empresa y da click aqui para descargar el reporte" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base lg-2 ml-2">
                    <i class="fas fa-file-download icon-lg"></i>
                    Valuación de inventario
                </a>
            </div>
        </div>
    </div>

    <div class="d-flex flex-column-fluid" v-cloak>
        <div class="container-fluid">
            <div class="card card-custom" id="card_body">
                <div class="flex-wrap border-0 pt-0 pb-0">
                    <div class="card-body p-7" id="card-body" style="padding-top: 5px !important; padding-bottom: 5px !important;">
                        <div class="row">
                            <div class="form-group content-controls col-2">
                                <input type="file" id="archivo_txt" @change="leerArchivo" accept="text/plain" style="display: none;" />
                                <button v-on:click="cargarArchivo" class="btn btn-lg btn-text-dark-50 font-weight-bold btn-hover-bg-light btn-SMN">
                                    Subir Conteo
                                </button>
                            </div>

                            <div class="form-group content-controls col-2">
                                <button v-on:click="importarArchivo" class="btn btn-lg btn-text-dark-50 font-weight-bold btn-hover-bg-light btn-SMN" :disabled='ImportarDisabled'>
                                    Importar Conteo
                                </button>
                            </div>

                            <div class="form-group content-controls col-2">
                                <button v-on:click="obtenerDiferencias" class="btn btn-lg btn-text-dark-50 font-weight-bold btn-hover-bg-light btn-SMN">
                                    Mostrar Diferencias
                                </button>
                            </div>

                            <div class="form-group content-controls col-2">
                                <button v-on:click="obtenerValuacion" class="btn btn-lg btn-text-dark-50 font-weight-bold btn-hover-bg-light btn-SMN">
                                    Mostrar Valuación
                                </button>
                            </div>                            

                        </div>

                        <div class="table-responsive" style="height: 65vh">
                            <table v-show="ExistenElementosConteo" class="table" style="height: 50vh">
                                <thead class="thead">
                                    <tr>
                                        <th class="now-wrap-th text-center" scope="col">CLAVE</th>
                                        <th class="now-wrap-th text-center" scope="col">DESCRIPCION</th>
                                        <th class="now-wrap-th text-center" scope="col">FISICO</th>
                                        <th class="now-wrap-th text-center" scope="col">TEORICO</th>
                                        <th class="now-wrap-th text-center" scope="col">DIFERENCIA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="Datos in ConteoInventario">
                                        <td class="font-size-lg text-center">
                                            {{Datos.CLAVE}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{Datos.DESCRIPCION}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{Datos.FISICO}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{Datos.TEORICO}}
                                        </td>
                                        <td class="font-size-lg text-center">
                                            {{Datos.DIFERENCIA}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <table v-show="ExistenElementosExcel" class="table" id="tabla-diferencias" data-cols-width="10,15,15,10,10,10,15,10,10">
                                <thead class="thead">
                                    <tr>
                                        <th class="now-wrap-th text-center font-weight-boldest" scope="col" data-a-h="center">CLAVE</th>
                                        <th class="now-wrap-th text-center font-weight-boldest" scope="col" data-a-h="center">CODIGOBARRAS</th>
                                        <th class="now-wrap-th text-center font-weight-boldest" scope="col" data-a-h="center">DESCRIPCION</th>
                                        <th class="now-wrap-th text-center font-weight-boldest" scope="col" data-a-h="center">UNIDAD</th>
                                        <th class="now-wrap-th text-center font-weight-boldest" scope="col" data-a-h="center">FISICO</th>
                                        <th class="now-wrap-th text-center font-weight-boldest" scope="col" data-a-h="center">TEORICO</th>
                                        <th class="now-wrap-th text-center font-weight-boldest" scope="col" data-a-h="center">DIFERENCIA</th>
                                        <th class="now-wrap-th text-center font-weight-boldest" scope="col" data-a-h="center">COSTO</th>
                                        <th class="now-wrap-th text-center font-weight-boldest" scope="col" data-a-h="center">VENTA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="Articulo in ArticulosToExcel">
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            {{Articulo.CLAVE}}
                                        </td>
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            {{Articulo.CODIGOBARRAS}}
                                        </td>
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            {{Articulo.DESCRIPCION}}
                                        </td>
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            {{Articulo.UNIDAD}}
                                        </td>
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            {{Articulo.FISICO}}
                                        </td>
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            {{Articulo.TEORICO}}
                                        </td>
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            {{Articulo.DIFERENCIA}}
                                        </td>
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            {{Articulo.COSTO}}
                                        </td>
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            {{Articulo.VENTA}}
                                        </td>
                                    </tr>

                                    <tr></tr>

                                    <tr>
                                        <td class="font-size-lg text-center font-weight-boldest now-wrap-th p-0">
                                            <h1>{{ Tienda }}</h1>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">
                                            Total Costo Faltante: {{total_costo_faltante}}
                                        </td>
                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">
                                            Total a costo: {{total_costo}}
                                        </td>

                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">

                                        </td>

                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">
                                            Total Venta Faltante: {{total_venta_faltante}}
                                        </td>
                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">
                                            Total a venta: {{total_venta}}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">
                                            Total Costo sobrante: {{total_costo_sobrante}}
                                        </td>
                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">

                                        </td>

                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">

                                        </td>

                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">
                                            Total Venta sobrante: {{total_venta_sobrante}}
                                        </td>
                                        <td class="font-size-lg  font-weight-boldest now-wrap-th p-0">

                                        </td>
                                    </tr>
                                </tbody>
                                <div id="reporteValuacion" v-html="reporteValuacion" v-show="ExistenElementosValuacion">
                                
                                </div>
                            </table>                                                         
                        </div>
                    </div>
                </div>                
                <!--end::Card-->
            </div>
        </div>
    </div>    
</div>
