<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div v-cloak>
        <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap">
                <div class="d-flex align-items-center flex-wrap mr-2">
                    <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2"
                        data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                        <i class="far fa-caret-square-left"></i>
                    </a>
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                        Nuevo domicilio
                    </h5>
                    <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                </div>
                <div class="dropdown dropdown-inline ml-2">
                    <button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Guardar
                    </button>
                    <div class="dropdown-menu dropdown-menu-sm">
                        <ul class="navi">
                            <li class="navi-item">
                                <a href="" @click="guardar_domicilio(1)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Guardar y salir</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="" @click="guardar_domicilio(2)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Guardar y agregar nuevo</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-column-fluid">
            <div class="container-fluid">
                <div class="card card-custom">
                    <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" href="#">
                                        <span class="nav-icon">
                                            <i class="far fa-id-card"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Datos generales</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card-body">
                        <form class="form" id="kt_form">
                            <div class="tab-content">
                                <div class="tab-pane show active px-7" id="parque_datos_generales" role="tabpanel">
                                    <div class="row">
                                        <div class="col-12 col-md-1"></div>
                                        <div class="col-12 col-md-8 my-2">
                                            <div class="row">
                                                <label class="col-12 col-md-3"></label>
                                                <div class="col-12 col-md-9">
                                                    <h6 class="text-dark font-weight-bold mb-10">Generales</h6>
                                                </div>
                                            </div>

                                            <!-- Paseo -->
                                            <div class="form-group row">
                                                <label class="col-12 col-md-3 col-form-label">Paseo <span class="text-danger">*</span></label>
                                                <div class="col-12 col-md-9">
                                                    <select v-model="paseo_seleccionado" @change="verificar_paseo" class="form-control w-100" required>
                                                        <option value="" disabled selected>Selecciona un paseo</option>
                                                        <option v-for="(paseo, index) in paseos" :key="index" :value="paseo">
                                                            {{ paseo }}
                                                        </option>
                                                        <option value="otro" class="opcion-nueva">➕ Agregar nuevo paseo</option>
                                                    </select>
                                                    <input v-if="mostrar_nuevo_paseo" v-model="nuevo_paseo" type="text" class="form-control mt-2" placeholder="Escribe el nombre del paseo" />
                                                </div>
                                            </div>


                                            <!-- Número del predio -->
                                            <div class="form-group row">
                                                <label class="col-12 col-md-3 col-form-label">Número del predio <span class="text-danger">*</span></label>
                                                <div class="col-12 col-md-9">
                                                    <input v-model="numero_predio" class="form-control w-100" type="text" placeholder="Ej. 128" required>
                                                </div>
                                            </div>

                                            <!-- Tipo de predio -->
                                            <div class="form-group row">
                                                <label class="col-12 col-md-3 col-form-label">Tipo de predio (opcional)</label>
                                                <div class="col-12 col-md-9">
                                                    <select v-model="tipo_predio_seleccionado" class="form-control w-100">
                                                        <option value="" disabled selected>Selecciona un tipo de predio</option>
                                                        <option v-for="(tipo_predio, index) in tipos_de_predio" :key="index" :value="tipo_predio.ID">
                                                            {{ tipo_predio.NOMBRE }}
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Propietario -->
                                            <div class="form-group row">
                                                <label class="col-12 col-md-3 col-form-label">Propietario (opcional)</label>
                                                <div class="col-12 col-md-9">
                                                    <input v-model="propietario" class="form-control w-100" type="text" placeholder="Ej. Juan Pablo Pérez">
                                                </div>
                                            </div>

                                            <!-- Observaciones -->
                                            <div class="form-group row">
                                                <label class="col-12 col-md-3 col-form-label">Observaciones (opcional)</label>
                                                <div class="col-12 col-md-9">
                                                    <input v-model="observaciones" class="form-control w-100" type="text" placeholder="Ej. Casa color azul">
                                                </div>
                                            </div>

                                            <!-- Secciones -->
                                            <div class="form-group row">
                                                <label class="col-12 col-md-3 col-form-label">Sección (opcional)</label>
                                                <div class="col-12 col-md-9">
                                                    <input v-model="seccion" class="form-control w-100" type="text" placeholder="Ej. PRIMERA SECCION">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div> <!-- card-body -->
                </div> <!-- card -->
            </div> <!-- container -->
        </div>
    </div>
</div>