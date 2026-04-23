<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <a onclick="window.history.back();"
                class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip"
                data-placement="top" data-original-title="Regresar">
                <i class="far fa-caret-square-left"></i>
            </a>
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                Crear un nuevo paquete
            </h5>
            <!-- <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div> -->
        </div>

    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid">
    <div class="d-flex flex-column-fluid">
        <div id="vueBundle" class="container">
            <div class="d-flex flex-row">

                <div class="flex-row-fluid mt-12 mt-lg-0 ml-lg-8">
                    <div class="card card-custom card-stretch gutter-b">
                        <div class="card card-custom">
                            <div class="card-body">
                                <!-- CURSOS/WEBINARS INICIO -->
                                <div v-cloak>
                                    <div class="row align-items-center" style="margin-bottom: 30px;">
                                        <div class="col-lg-9 col-xl-10">
                                            <div class="row align-items-center">
                                                <div class="col-md-8 my-2 my-md-0">
                                                    <div class="input-icon">
                                                        <input type="text" class="form-control form-control-solid"
                                                            placeholder="Buscar" v-model="search"
                                                            v-on:keyup.enter="searchCourses()">
                                                        <span>
                                                            <i class="flaticon2-search-1 text-muted"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 my-2 my-md-0">
                                                    <select @change="changeVistaCursos()" v-model="selectOption"
                                                        class="form-control form-control-solid">
                                                        <option selected value="all">Todos</option>
                                                        <option value="cursos">Cursos</option>
                                                        <option value="webinars">Webinars</option>
                                                    </select>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-11">
                                        <div class="row justify-content-center mt-5" v-show="loading">
                                            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;"
                                                role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                        </div>
                                        <div class="bg-light-secondary rounded p-5 text-secondary text-center"
                                            v-if="!loading && !all.length">
                                            <p><i class="fas fa-exclamation-triangle fa-3x text-secondary"></i></p>
                                            <p>No se han encontrado cursos</p>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3 col-xxl-3 col-lg-3" v-for="(course, index) of paginar"
                                                :key="index">

                                                <div class="overlay">
                                                    <div @click="addToBundle(course)" style="cursor:pointer;">
                                                        <div class="card card-custom card-shadowless">
                                                            <div class="card-body p-0">

                                                                <div class="overlay-wrapper rounded bg-light text-center"
                                                                    style="width:auto; height:100px;">
                                                                    <img class="punto-de-venta-img"
                                                                        style="object-fit: cover;"
                                                                        :src=" !course.IMAGEN ? no_image : image + '/' + course.IMAGEN">
                                                                </div>
                                                                <div class="overlay-layer">
                                                                </div>
                                                                <div
                                                                    class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">
                                                                    <span class="font-size-lg">{{course.NOMBRE}}</span>
                                                                    <a
                                                                        class="font-size-h5 font-weight-bolder text-dark-75 text-hover-primary mb-1">${{course.PAGO_MXN}}</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 d-flex justify-content-end mt-4">
                                                <pagination class="d-flex justify-content-end" :records="all.length"
                                                    v-model="pagina_actual" :per-page="per_page"
                                                    :options="{
                                                            theme: 'bootstrap4',
                                                            texts: {
                                                            count: 'Mostrando del {from} al {to} de un total de {count} cursos|{count} cursos|Un curso'}}">
                                                </pagination>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-column offcanvas-mobile w-300px w-xl-325px align-self-start ml-10"
                    id="kt_profile_aside" v-cloak>
                    <div class="card card-custom gutter-b">
                        <div class="card-header border-0 pt-5 d-flex" v-cloak>
                        
                            <h6 class="card-title align-items-start flex-column mb-3">
                                
                                <span class="text-muted mt-1 font-weight-bolder font-size-sm">
                                    <?php echo strtoupper($_SESSION["usuario"]->TITULO_INSTANCIA); ?>
                                </span>
                            </h6>
                        </div>
                        <div class="card-body pt-4 pb-4 scroll-pull">
                            <div class="d-flex align-items-center mb-8" v-if="!bundleItems.length">
                                <a class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">No se han
                                    agregado cursos/webinars al paquete.</a>
                            </div>
                            <div v-else class="d-flex align-items-center mb-8" v-for="course in bundleItems">
                                <div class="symbol mr-5 pt-1">
                                    <div class="symbol-label min-w-48px min-h-90px"
                                        :style="[course.IMAGEN ? { backgroundImage: 'url(' + image + '/' + course.IMAGEN + ')' } : { backgroundImage: 'url(assets/media/clever/no-image.png)'}]">
                                    </div>
                                </div>

                                <div class="d-flex flex-column">
                                    <a class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">
                                        {{course.NOMBRE}}
                                    </a>
                                    <div class="d-flex align-items-center mt-2">
                                        <span class="font-weight-bold mr-1 text-dark-75 font-size-lg">
                                            ${{course.PAGO_MXN > 0 ? parseFloat(course.PAGO_MXN).toFixed(2) :
                                            0.00}}</span>

                                        <button @click="removeFromBundle(course)"
                                            class="btn btn-xs btn-light-danger btn-icon" style="margin-left: 10px;">
                                            <i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="offcanvas-footer" kt-hidden-height="112" style="padding: 0px 25px 20px;"
                            v-show="bundleItems.length">
                            <div class="d-flex align-items-center justify-content-between mb-7">
                                <span class="font-weight-bold text-muted font-size-sm mr-2"></span>
                                <span class="font-weight-bolder text-primary text-right" style="font-size: 16px;">Total:
                                    ${{bundleTotal}}</span>

                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="font-weight-bold text-muted font-size-sm mr-2"></span>
                                <span class="card-label font-size-h6 font-weight-bolder w-100 text-dark"><input
                                        type="text" class="text-right form-control form-control-flush" placeholder="Indica el nombre del paquete"
                                        v-model="bundleName"></span>

                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="font-weight-bold text-muted font-size-sm mr-2"></span>
                                <!-- <span class="font-weight-bolder text-primary text-right">
                                    <input class="form-control form-control-flush" v-model.number="bundlePrice"
                                        type="number" placeholder="Indica el precio">
                                </span> -->
                                <span class="font-weight-bolder text-primary text-right">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="text" class="form-control form-control-flush"
                                        style="text-align: right;" v-model.number="bundlePrice" type="number"
                                        placeholder="Indica el precio" aria-label="Amount (to the nearest dollar)">
                                </div>
                                </span>

                            </div>
                            <div class="text-right">

                                <button @click="submitBundle()" type="button"
                                    class="btn btn-block btn-primary text-weight-bold">Crear paquete</button>
                                <button @click="resetAll()" class="btn btn-block btn-outline-danger mt-2 d">Borrar
                                    todo</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<script src="assets/js/vue-pagination-2.min.js"></script>