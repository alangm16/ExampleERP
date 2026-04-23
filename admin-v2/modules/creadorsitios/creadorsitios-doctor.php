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
                    <span v-if="!vistaNuevoDoctor" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{doctor_aux.NOMBRE}}</span>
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
                                <a class="nav-link active" href="#datos-generales">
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
                                <a class="nav-link" href="./?view=creadorsitios-doctor-horario-consultas&creadorsitios-doctor&id=<?= $_REQUEST['id']; ?>">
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
                    <div class="tab-pane show active px-7" id="datos-generales" role="tabpanel">
                        <div class="card-body">
                            <!--begin::Row-->
                            <div class="row">
                                <div class="col-xl-2"></div>
                                <div class="col-xl-7 my-2">
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="dominio" class="">Dominio</label>
                                        <input v-model.trim="doctor.DOMINIO" type="text" class="form-control" id="dominio">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="sitio" class="">Sitio</label>
                                        <input v-model.trim="doctor.SITIO" type="text" class="form-control" id="sitio">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="nombre" class="">Nombre</label>
                                        <input v-model.trim="doctor.NOMBRE" type="text" class="form-control" id="nombre">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group d-flex flex-column">
                                        <label class="">Foto Doctor</label>
                                        <div class="image-input image-input-outline" v-bind:class="[ vistaNuevoDoctor || !doctor.FOTO_DOCTOR ? 'image-input-empty':'' ]" id="foto_doctor" style="background-image: url(assets/media/clever/no-image.png); width: fit-content;">
                                            <div class="image-input-wrapper" id="image-wrapper-foto-doctor"></div>
                                            <label @click="button_quitar_foto_doctor = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
                                                <i class="fa fa-pen icon-sm text-muted"></i>
                                                <input type="file" name="foto_doctor" accept=".png, .jpg, .jpeg">
                                                <input type="hidden" name="imagen_remove">
                                            </label>
                                            <span @click="button_quitar_foto_doctor = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
                                                <i class="ki ki-bold-close icon-xs text-muted"></i>
                                            </span>
                                            <span @click="button_quitar_foto_doctor = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
                                                <i class="ki ki-bold-close icon-xs text-muted"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group d-flex flex-column">
                                        <label class="">Logo</label>
                                        <div class="image-input image-input-outline" v-bind:class="[ vistaNuevoDoctor || !doctor.LOGO ? 'image-input-empty':'' ]" id="foto_logo" style="background-image: url(assets/media/clever/no-image.png); width: fit-content;">
                                            <div class="image-input-wrapper" id="image-wrapper-logo"></div>
                                            <label @click="button_quitar_logo = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
                                                <i class="fa fa-pen icon-sm text-muted"></i>
                                                <input type="file" name="foto_logo" accept=".png, .jpg, .jpeg">
                                                <input type="hidden" name="imagen_remove">
                                            </label>
                                            <span @click="button_quitar_logo = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
                                                <i class="ki ki-bold-close icon-xs text-muted"></i>
                                            </span>
                                            <span @click="button_quitar_logo = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
                                                <i class="ki ki-bold-close icon-xs text-muted"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="slogan" class="">Slogan Footer</label>
                                        <textarea v-model.trim="doctor.SLOGAN_FOOTER" type="text" class="form-control" id="slogan" rows="3" max="100" placeholder="Máximo 100 carácteres"></textarea>
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="template" class="">Template</label>
                                        <select v-model.trim="doctor.ID_TEMPLATE" class="form-control" name="template" id="template">
                                            <option :value="null">Ninguno</option>
                                            <option v-for="template in templates" :value="template.ID">{{template.KEY}}</option>
                                        </select>
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="especialidad" class="">Especialidad</label>
                                        <input v-model.trim="doctor.ESPECIALIDAD" type="text" class="form-control" id="especialidad">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="cedula_profesional" class="">Cedula Profesional</label>
                                        <input v-model.trim="doctor.CEDULA_PROFESIONAL" type="text" class="form-control" id="cedula_profesional">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="input_enfermedades" class="">Enfermedades tratadas</label>
                                        <input v-model.trim="doctor.NOMBRE_ENFERMEDADES" type="text" class="form-control" placeholder="P.Ej. Enfermedades, Padecimientos " id="input_enfermedades_nombre">
                                        <span class="text-muted d-block mb-md-2">Máximo 50 carácteres</span>
                                        <input v-model.trim="doctor.ENFERMEDADES_TRATADAS" type="text" class="form-control" id="input_enfermedades">
                                        <span class="text-muted">Da un enter después de escribir la enfermendad</span>
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="costo_consulta" class="">Costo consulta</label>
                                        <input v-model="doctor.COSTO_CONSULTA" type="text" class="form-control txt-moneda" @keyup="doctor.COSTO_CONSULTA = this.event.target.value;" id="costo_consulta">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="ubicacion_consultorio" class="">Ubicación consultorio</label>
                                        <input v-model.trim="doctor.UBICACION_CONSULTORIO" type="text" class="form-control" id="ubicacion_consultorio">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="ubicacion_iframe" class="">Ubicación iframe google maps</label>
                                        <textarea v-model="doctor.UBICACION_IFRAME" type="text" class="form-control" id="ubicacion_iframe" rows="9"></textarea>
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="centro_medico" class="">Centro médico</label>
                                        <input v-model="doctor.CENTRO_MEDICO" type="text" class="form-control" placeholder="(Opcional)" id="centro_medico">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="numero_consultorio" class="">Número de consultorio</label>
                                        <input v-model="doctor.NUMERO_CONSULTORIO" type="number" class="form-control" id="numero_consultorio">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="email" class="">Email</label>
                                        <input v-model.trim="doctor.EMAIL" type="email" class="form-control" id="email" name="email">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="telefono_consul" class="">Teléfono del consultorio</label>
                                        <input v-model.trim="doctor.TELEFONO" type="text" class="form-control" id="telefono_consul" name="phone">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="whatsapp" class="">Télefono personal (Whatsapp)</label>
                                        <input v-model.trim="doctor.WHATSAPP" type="text" class="form-control" id="whatsapp" name="whatsapp" placeholder="(Opcional)">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="aseguradoras_recibidas" class="">Aseguradoras recibidas</label>
                                        <input v-model.trim="doctor.ASEGURADORAS_RECIBIDAS" type="text" class="form-control" id="aseguradoras_recibidas">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="textarea_sobre_mi" class="">Sobre el doctor</label>
                                        <div class="form-control" id="textarea_sobre_mi"></div>
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="formacion" class="">Formación</label>
                                        <input v-model.trim="doctor.FORMACION" type="text" class="form-control" id="formacion">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="colorHeader" class="">Color encabezado</label>
                                        <input class="form-control" type="color" v-model.trim="doctor.COLOR_HEADER" style="width:25%;">
                                    </div>
                                    <!--end::Group-->
                                    <!--begin::Group-->
                                    <div class="form-group">
                                        <label for="colorPage" class="">Color página</label>
                                        <input class="form-control" type="color" v-model.trim="doctor.COLOR_PAGE" style="width:25%;">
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