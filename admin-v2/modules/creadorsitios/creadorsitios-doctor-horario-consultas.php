<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Creador de sitios web > {{vistaNuevoDoctor ? 'Nuevo' : 'Actualizar'}} Doctor
                </h5>
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{doctor_aux.NOMBRE}}</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <a v-if="!vistaNuevoDoctor" class="btn btn-primary btn-sm ml-2" v-bind:href="url" target="_blank">
                    <i class="flaticon2-website"></i>
                    Ver en sitio
                </a>
                <!--begin::Dropdown-->
                <div v-if="vistaNuevoDoctor" class="dropdown dropdown-inline ml-2">
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-save"></i>
                        Guardar
                    </button>
                    <div class="dropdown-menu dropdown-menu-sm">
                        <ul class="navi">
                            <li class="navi-item">
                                <a href="#" @click="guardar_doctor(1)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Guardar y seguir</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="guardar_doctor(2)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Guardar y agregar nuevo</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="guardar_doctor(3)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-hourglass-1"></i>
                                    </span>
                                    <span class="navi-text">Guardar y salir</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!--end::Dropdown-->
                <!--begin::Dropdown-->
                <div v-else class="dropdown dropdown-inline ml-2">
                    <button type="button" class="btn btn-primary btn-sm font-weight-bold" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-save"></i>
                        Actualizar
                    </button>
                    <div class="dropdown-menu dropdown-menu-sm">
                        <ul class="navi">
                            <li class="navi-item">
                                <a href="#" @click="editar_doctor(1)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-writing"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y seguir</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="editar_doctor(2)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y agregar nuevo</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="editar_doctor(3)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-hourglass-1"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y salir</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!--end::Dropdown-->
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid flex-column">
        <div id="clevercloud-loanding">
            <img src="assets/images/clevercloud-loader.gif" alt="">
        </div>
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                <!--begin::Card header-->
                <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                    <!--begin::Toolbar-->
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=creadorsitios-doctor&creadorsitios-doctor&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="flaticon-edit-1"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Datos generales</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li v-if="!vistaNuevoDoctor" class="nav-item mr-3">
                                <a class="nav-link" href="./?view=creadorsitios-doctor-certificados&creadorsitios-doctor&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fas fa-medal"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Certificados</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li v-if="!vistaNuevoDoctor" class="nav-item mr-3">
                                <a class="nav-link active" href="#horario-consultas">
                                    <span class="nav-icon">
                                        <i class="flaticon2-calendar-2"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Horario de Consultas</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li v-if="!vistaNuevoDoctor" class="nav-item mr-3">
                                <a class="nav-link" href="./?view=creadorsitios-doctor-banner&creadorsitios-doctor&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="flaticon2-browser"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Banner</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li v-if="!vistaNuevoDoctor" class="nav-item mr-3">
                                <a class="nav-link" href="./?view=creadorsitios-doctor-galeria&creadorsitios-doctor&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="far fa-images"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Galería de Imagenes</span>
                                </a>
                            </li>
                            <!--end::Item-->
                        </ul>
                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Card header-->
                <div class="tab-content">
                    <!--begin::Tab-->
                    <div class="tab-pane show active px-7" id="horario-consultas" role="tabpanel">
                        <div class="card-body">
                            <!--begin::Row-->
                            <div class="row">
                                <div class="col-xl-2"></div>
                                <div class="col-xl-7 my-2">
                                    <!--begin::Group-->
                                    <div class="form-group row">
                                        <div v-for="(horario, index) in horario_citas" class="form-group row mr-0 ml-0">
                                            <div class="col-10 pl-0 pr-0">
                                                <label class="col-form-label">Tipo de servicio:</label>
                                                <div class="radio-inline">
                                                    <label class="radio">
                                                        <input v-model="horario.TIPO_SERVICIO" @change="init_txt_moneda" value="CONSULTA" type="radio">
                                                        <span></span>Consulta</label>
                                                    <label class="radio">
                                                        <input v-model="horario.TIPO_SERVICIO" @change="init_txt_moneda" value="SERVICIO" type="radio">
                                                        <span></span>Producto/Servicio</label>
                                                </div>
                                            </div>
                                            <div v-if="horario.TIPO_SERVICIO === 'CONSULTA'" class="col-10 pl-0 pr-0">
                                                <label class="col-form-label">Dia(s):</label>
                                                <input v-model="horario.DIAS" type="text" class="form-control" id="horario_citas" placeholder="P. ejem. Lunes a Viernes">
                                            </div>
                                            <div v-if="horario.TIPO_SERVICIO === 'CONSULTA'" class="col-2 align-self-end">
                                                <label class="col-form-label" style="visibility: hidden;">acc</label>
                                                <a @click="eliminar_horario_citas(index)" v-if="horario_citas.length > 1" class="btn btn-sm btn-icon btn-danger"> <i class="fa fa-trash"></i> </a>
                                            </div>
                                            <div v-if="horario.TIPO_SERVICIO === 'CONSULTA'" class="col-6 pl-0">
                                                <label class="col-form-label">De:</label>
                                                <input v-model="horario.DE" type="time" class="form-control" id="horario_citas">
                                            </div>
                                            <div v-if="horario.TIPO_SERVICIO === 'CONSULTA'" class="col-6 pr-0">
                                                <label class="col-form-label">A:</label>
                                                <input v-model="horario.A" type="time" class="form-control" id="horario_citas">
                                            </div>
                                            <div v-if="horario.TIPO_SERVICIO === 'CONSULTA'" class="col-10 pl-0 pr-0">
                                                <label class="col-form-label">Costo de consulta:</label>
                                                <input v-model="horario.COSTO_CONSULTA" type="text" class="form-control txt-moneda" @keyup="horario.COSTO_CONSULTA = this.event.target.value;" id="costo_consulta">
                                            </div>
                                            <div v-if="horario.TIPO_SERVICIO === 'SERVICIO'" class="col-10 pl-0 pr-0">
                                                <label class="col-form-label">Descripción:</label>
                                                <input v-model.trim="horario.DESCRIPCION_SERVICIO" type="text" class="form-control" placeholder="">
                                            </div>
                                            <div v-if="horario.TIPO_SERVICIO === 'SERVICIO'" class="col-2 align-self-end">
                                                <label class="col-form-label" style="visibility: hidden;">acc</label>
                                                <a @click="eliminar_horario_citas(index)" v-if="horario_citas.length > 1" class="btn btn-sm btn-icon btn-danger"> <i class="fa fa-trash"></i> </a>
                                            </div>
                                            <div v-if="horario.TIPO_SERVICIO === 'SERVICIO'" class="col-10 pl-0 pr-0">
                                                <label class="col-form-label">Costo de producto/servicio:</label>
                                                <input v-model="horario.COSTO_SERVICIO" type="text" class="form-control txt-moneda" @keyup="horario.COSTO_SERVICIO = this.event.target.value;">
                                            </div>
                                        </div>
                                        <div class="col-12 pl-0">
                                            <a @click="agregar_horario_citas" class="btn btn-primary"> <i class="fa fa-plus"></i> Agregar </a>
                                        </div>
                                    </div>
                                    <!--end::Group-->
                                </div>
                            </div>
                            <!--end::Row-->
                        </div>
                    </div>
                    <!--end::Tab-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!--end::Entry-->
</div>