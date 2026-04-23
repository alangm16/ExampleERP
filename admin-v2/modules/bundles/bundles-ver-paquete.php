<div id="vueSeeBundle">
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Bundles</h6>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <div class="d-flex align-items-center">
                    <div class="ml-5" style="width: 245px;">
                        <div class="input-group input-group-sm input-group-solid">
                            <input type="text" v-model="search" id="kt_subheader_search_form"
                                placeholder="Busca por nombre del paquete" class="form-control"
                                v-on:keyup.enter="searchBundles()">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <span class="svg-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"></rect>
                                                <path
                                                    d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z"
                                                    fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                <path
                                                    d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z"
                                                    fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3"
                        @click="searchBundles()">
                        Buscar
                    </a>
                </div>
                <span v-cloak class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{bundlesFiltered.length}}
                    resultados</span>
            </div>
            <div class="d-flex align-items-center">
                <a class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip"
                    href="./?view=bundles-crear-nuevo&menu=bundles-crear-nuevo" data-placement="top"
                    data-original-title="Crear Bundle"> Crear Bundle </a>
            </div>
        </div>
    </div>

    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
        <div class="d-flex flex-column-fluid">
            <div class="container-fluid">
                <div class="card card-custom">
                    <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                        <div class="card-body table-responsive">
                            <table class="table table-separate table-head-custom table-checkable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>NOMBRE</th>
                                        <th>PRECIO</th>
                                        <th>ACCIONES</th>
                                    </tr>
                                </thead>
                                <tbody v-cloak>
                                    <tr v-show="bundlesFiltered.length" role="row" class="odd"
                                        v-for="(bundle, index) of paginar" :key="index">
                                        <td style="width: 20%;">
                                            <div class="font-weight-bold">
                                                {{bundle.ID}}
                                            </div>
                                        </td>
                                        <td style="width: 30%;">
                                            <div class="font-weight-bold">
                                                {{bundle.NOMBRE}}
                                            </div>
                                        </td>
                                        <td style="width: 20%;">
                                            <div class="font-weight-bolder font-size-lg mb-0">
                                                ${{bundle.PRECIO}}
                                            </div>
                                        </td>

                                        <td style="width: 20%;">
                                            <div class="btn-group dropdown">
                                                <button type="button"
                                                    class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item" data-toggle="modal" @click="getBundle(bundle)" data-target="#modal-visualizar-paquete">Visualizar</a>
                                                    <div class="dropdown-divider"></div>
                                                        <a class="dropdown-item" @click="archivarBundle(bundle.ID)">Archivar</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-show="!bundlesFiltered.length">
                                        <td colspan="8" class="text-center">
                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de
                                                limpiar los filtros de busqueda</h5>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="row align-items-center">
                                <div class="col-6">
                                    <div class="mr-6 ml-3" style="width: 110px;">
                                        <select v-model="per_page" @change="pagina_actual = 1"
                                            class="form-control form-control-sm form-control-solid"
                                            data-toggle="tooltip" data-placement="top"
                                            data-original-title="Selecciona una cantidad de registros para ver por página">
                                            <option v-for="(item, index) in cantidades_registros" :value="item">{{ item
                                                }} registros</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">

                                    <pagination class="d-flex justify-content-end" :records="bundlesFiltered.length"
                                        v-model="pagina_actual" :per-page="per_page"
                                        :options="{
                                                            theme: 'bootstrap4',
                                                            texts: {
                                                            count: 'Mostrando del {from} al {to} de un total de {count} paquetes|{count} paquetes|Un paquete'}}">
                                    </pagination>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-visualizar-paquete" data-backdrop="static" tabindex="-1" role="dialog"
        aria-labelledby="modal-visualizar-paquete" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content px-3">
                <div class="modal-header">
                    <h5 class="modal-title">Contenido de {{selectedBundle.NOMBRE}} |
                        ${{parseFloat(selectedBundle.PRECIO).toFixed(2)}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <div style="min-height: fit-content;">
                        <div class="card-toolbar" style="height: fit-content;">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" data-toggle="tab"
                                        href="#view_tab_modal_paquete_generales">
                                        <span class="nav-text">Contenido</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card-body px-0">
                        <div class="tab-content" style="max-height: 70vh!important; overflow-y: auto;">
                            <div class="tab-pane container active" id="view_tab_modal_paquete_generales"
                                role="tabpanel">
                                <div class="w-100 mt-5">
                                    <div class="row">
                                        <div class="col-12" style="text-align: center;">
                                            <div class="card-body table-responsive">
                                                <table class="table table-separate table-head-custom table-checkable align-middle">
                                                    <thead>
                                                        <tr>
                                                            <th>ID</th>
                                                            <th>IMAGEN</th>
                                                            <th>NOMBRE</th>
                                                            <th>PRECIO</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody v-cloak>
                                                        <tr v-show="selectedBundleCourses.length" role="row" class="odd" v-for="(course, index) of selectedBundleCourses" :key="index">
                                                            <td class="text-center font-weight-bold">
                                                                <div class="my-auto">{{course.ID}}</div>                                                            
                                                            </td>
                                                            <td>
                                                                <div class="symbol-label min-w-90px min-h-90px">
                                                                    <img :src="course.IMAGEN ? 
                                                                    image + '/' + course.IMAGEN : 
                                                                            assets/media/clever/no-image.png" style="object-fit:cover; width:90px; height: 90px;">
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <div class="font-weight-bold">
                                                                    {{course.NOMBRE}}
                                                                </div>
                                                            </td>
                                                            <td class="text-center">
                                                                <div class="font-weight-bolder font-size-lg mb-0">
                                                                    ${{course.PRECIO}}
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr v-show="!selectedBundleCourses.length">
                                                            <td colspan="4" class="text-center">
                                                                <h2 class="text-dark-50 my-5"> No se han encontrado
                                                                    cursos relacionados a este paquete.</h2>
                                                                <h5 class="text-dark-50"><i
                                                                        class="fa fa-info-circle"></i></h5>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold"
                        data-dismiss="modal">Cerrar</button>
                    <!-- <button type="button" class="btn btn-primary font-weight-bold">Guardar</button> -->
                </div>
            </div>
        </div>
    </div>
</div>





<script src="assets/js/vue-pagination-2.min.js"></script>