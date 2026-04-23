<head>
    <link rel="stylesheet" href="../assets/css/style.bundle.min.css">
    <link rel="stylesheet" href="../assets/css/style.changes.css">
</head>
<style>
    .icono_banderas {
        display: grid;
        grid-template-columns: 100px calc(100% - 100px);
    }

    .hex-select {
        display: none;
    }

    .hex-select-active {
        display: inline-block;
    }

    .custom-file-pdf.custom-file-input:lang(en)~.custom-file-label::after {
        content: "Buscar" !important;
    }

    .cambiar-foto,
    .borrar-foto {
        position: absolute;
        z-index: 20;
        background-color: rgba(255, 255, 255, 0.9);
        /* Fondo blanco con mayor opacidad */
        border-radius: 50%;
        padding: 5px;
        cursor: pointer;
        color: #000;
        /* Asegura que el icono sea visible */
        font-size: 18px;
        /* Aumenta el tamaño del icono */
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        /* Añade una sombra para mejor visibilidad */
        width: 30px;
        height: 30px;
    }

    .cambiar-foto {
        font-size: 16px;
        color: black;
        z-index: 999;
        top: 5px;
        right: 5px;
    }

    .borrar-foto {
        z-index: 10;
        bottom: 5px;
        right: 5px;
    }

    .edit-icon,
    .remove-icon {
        position: absolute;
        background-color: white;
        border-radius: 50%;
        padding: 5px;
        cursor: pointer;
    }

    .mosaico-ghost {
        opacity: 0.75;
        background-color: rgba(117, 170, 255, 0.5);
    }

    .mosaico-oculto {
        opacity: 0.5;
    }
</style>
<div class="container-fluid" id="vue-content" v-cloak>
    <div class="py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <!--begin::Title-->
                <h5 v-if="vistaNuevoUsuario" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Nuevo usuario
                </h5>
                <h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Actualizar usuario
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span v-if="permalink" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
                </div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <!-- <a :href="url" target="_blank" data-toggle="tooltip" data-original-title="Ver card en sitio web" class="btn btn-light-primary-custom-blue btn-sm" >
                    <i class="flaticon2-website"></i>
                    Ver en sitio
                </a> -->
                <!--begin::Dropdown-->
                <div v-if="vistaNuevoUsuario" class="dropdown dropdown-inline ml-2">
                    <button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" onclick="validar3()">
                        <i class="fas fa-save"></i>
                        Guardar
                    </button>
                    <div class="dropdown-menu dropdown-menu-sm">
                        <ul class="navi">
                            <li class="navi-item">
                                <a href="#" @click="guardar_producto(2)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Guardar y agregar nuevo</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="guardar_producto(3)" class="navi-link">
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
                    <button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style=" backgroundColor: #3674f5; border: #3674f5;" @click="editar_producto(1)">
                        <i class="fas fa-save"></i>
                        Guardar
                    </button>
                    <!-- <div class="dropdown-menu dropdown-menu-sm">
                        <ul class="navi">
                            <li class="navi-item">
                                <a href="#" @click="editar_producto(1)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-writing"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y seguir</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="editar_producto(2)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-medical-records"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y agregar nuevo</span>
                                </a>
                            </li>
                            <li class="navi-item">
                                <a href="#" @click="editar_producto(3)" class="navi-link">
                                    <span class="navi-icon">
                                        <i class="flaticon2-hourglass-1"></i>
                                    </span>
                                    <span class="navi-text">Actualizar y salir</span>
                                </a>
                            </li>

                        </ul>
                    </div> -->
                </div>
                <!--end::Dropdown-->
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <div class="d-flex flex-column-fluid ">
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
                                <a class="nav-link active" data-toggle="tab" href="#datos_del_usuario">
                                    <span class="nav-icon">
                                        <i class="fas fa-clipboard"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Configuración perfil</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" data-toggle="tab" href="#redes_sociales_usuario">
                                    <span class="nav-icon">
                                        <i class="fa fa-bolt"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">BUZZ Card</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!-- begin::Item -->
                            <li class="nav-item mr-3">
                                <a class="nav-link" data-toggle="tab" href="#contactame">
                                    <span class="nav-icon">
                                        <span class="svg-icon">
                                            <i class="fas fa-file"></i>
                                        </span>
                                    </span>
                                    <span class="nav-text font-size-lg">VCF</span>
                                </a>
                            </li>
                            <!-- end::Item -->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" data-toggle="tab" href="#habilidades_usuario">
                                    <span class="nav-icon">
                                        <span class="svg-icon">
                                            <i class="fas fa-id-badge"></i>
                                        </span>
                                    </span>
                                    <span class="nav-text font-size-lg">BUZZ Profile</span>
                                </a>

                            </li>
                            <!--end::Item-->
                        </ul>
                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <div class="card-body">
                    <form class="form" id="kt_form">
                        <div class="tab-content">
                            <!--begin::Tab-->
                            <div class="tab-pane show active px-7" id="datos_del_usuario" role="tabpanel">
                                <!--begin::Row-->
                                <div class="row">
                                    <div class="col-xl-2"></div>
                                    <div class="col-xl-7 my-2">
                                        <!--begin::Group-->
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Activo</label>
                                            <div class="col-3">
                                                <span class="switch switch-primary">
                                                    <label>
                                                        <input v-model="activo" type="checkbox" checked="checked" name="select" />
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!--end::Group-->
                                        <div class="form-group row" v-show="!es_usuario_empresarial">
                                            <label class="col-form-label col-3 text-lg-right text-left">Verificado</label>
                                            <div class="col-3">
                                                <span class="switch switch-primary">
                                                    <label>
                                                        <input v-model="verificado" type="checkbox" checked="checked" name="select" />
                                                        <span></span>
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                        <!--end::Group-->
                                        <!-- <div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">premium</label>
											<div class="col-3">
												<span class="switch switch-primary">
													<label>
														<input v-model="premium" type="checkbox" checked="checked" name="select" />
														<span></span>
													</label>
												</span>
											</div>
										</div> -->
                                        <!--end::Group-->
                                        <!--begin::Group-->
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Nombre*</label>
                                            <div class="col-9">
                                                <input id="textNombre" v-on:blur="crear_permalink" v-model.trim="nombre" class="form-control form-control-lg form-control-solid" type="text" required>
                                            </div>
                                        </div>
                                        <!--end::Group-->
                                        <!--begin::Group-->
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Correo*</label>
                                            <div class="col-9">
                                                <input v-model.trim="email" class="form-control form-control-lg form-control-solid" type="text" required id="email">
                                            </div>
                                        </div>
                                        <!--end::Group-->
                                        <!--begin::Group-->
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Descripción</label>
                                            <!--En la base de datos se sigue haciendo referencia al campo de PUESTO, el cliente pidió el cambio de puesto a descripción pero en el controlador sigue siendo como puesto y en los servicios también.
												- Meli
											-->
                                            <div class="col-9">
                                                <input v-model.trim="puesto" class="form-control form-control-lg form-control-solid" type="text">
                                            </div>
                                        </div>
                                        <!--end::Group-->
                                        <!--begin::Group-->
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Permalink card</label>
                                            <div class="col-9">
                                                <input id="textPermalink" v-model.trim="permalinkWithoutAccents" v-on:blur="generar_qr(permalink)" :disabled="!vistaNuevoUsuario" class="form-control form-control-lg form-control-solid" type="text">
                                                <span class="form-text text-muted">El permalink solo puede tener letras, números y guiones bajos o medios, sin caracteres especiales ni espacios </span>
                                            </div>
                                        </div>
                                        <!--end::Group-->
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Color</label>
                                            <div class="col-6 mb-5">
                                                <span class="switch switch-primary">
                                                    <select class="form-control " title="" v-model="color_selected" @change="showInputColor(color_selected)">
                                                        <option :value="{selected:'Amarillo'}">Amarillo</option>
                                                        <option :value="{selected:'Azul'}">Azul</option>
                                                        <option :value="{selected:'Morado'}">Morado</option>
                                                        <option :value="{selected:'Rojo'}">Rojo</option>
                                                        <option :value="{selected:'Rosa'}">Rosa</option>
                                                        <option :value="{selected:'Verde'}">Verde</option>
                                                        <option :value="{selected:'Negro'}">Negro</option>
                                                        <!-- <option :value="{selected:'#'}">Agregar código HEX</option> -->
                                                        <option v-if="color_selected.selected.startsWith('#')" :value="{selected: color_selected.selected}">Color personalizado</option>
                                                        <option v-else :value="{selected:'#333'}">Agregar código HEX</option>
                                                    </select>
                                                </span>
                                                <div class="row" v-if="color_selected.selected=='Rojo'" style="background-color: #CC4757;margin: 0px 3px; border-radius: 2px;">
                                                    <label></label>
                                                </div>
                                                <div class="row" v-else-if="color_selected.selected=='Amarillo'" style="background-color: #EDB44C;margin: 0px 3px; border-radius: 2px;">
                                                    <label></label>
                                                </div>
                                                <div class="row" v-else-if="color_selected.selected=='Azul'" style="background-color: #75AAFF;margin: 0px 3px; border-radius: 2px;">
                                                    <label></label>
                                                </div>
                                                <div class="row" v-else-if="color_selected.selected=='Morado'" style="background-color: #A65BEE;margin: 0px 3px; border-radius: 2px;">
                                                    <label></label>
                                                </div>
                                                <div class="row" v-else-if="color_selected.selected=='Verde'" style="background-color: #57B770;margin: 0px 3px; border-radius: 2px;">
                                                    <label></label>
                                                </div>
                                                <div class="row" v-else-if="color_selected.selected=='Rosa'" style="background-color: #EEA3C8;margin: 0px 3px; border-radius: 2px;">
                                                    <label></label>
                                                </div>
                                                <div class="row" v-else-if="color_selected.selected=='Negro'" style="background-color: #000;margin: 0px 3px; border-radius: 2px;">
                                                    <label></label>
                                                </div>
                                                <div class="row" v-else-if="color_selected.selected.startsWith('#')" :style="{ backgroundColor: color_selected.selected }" style="margin: 0px 3px; border-radius: 2px;">
                                                    <label></label>
                                                </div>

                                            </div>
                                            <!-- <div class="row" v-if="color_selected.selected.startsWith('#')"> -->
                                            <div class="col-3"></div>
                                            <label class="col-form-label col-3 text-lg-right text-left hex-select">Código HEX</label>
                                            <div class="col-6">
                                                <input type="text" id="HEX" name="HEX" :value="color_selected.selected" placeholder="Agregar código Hexadecimal" class="form-control form-control-lg form-control-solid hex-select">
                                            </div>
                                            <div class="col-3 hex-select">
                                                <button class="btn btn-primary btn-large" @click="saveHexColor()">Enviar</button>
                                            </div>


                                        </div>
                                        <!--begin::Group-->
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Código Qr
                                                <div class="d-flex align-items-center justify-content-end">
                                                    <a v-on:click="descargar_qr" class="btn btn-link-success font-weight-bold mr-2">Descargar</a>
                                                    <i class="far fa-question-circle" data-toggle="tooltip" title="El qr se descargará en formato png"></i>
                                                </div>
                                            </label>
                                            <div class="col-9">
                                                <div id="qr-buzz-user"></div>
                                                <span class="form-text">Link de qr: <strong>{{qrcode.link}}</strong></span>
                                                <span class="form-text text-muted">El código qr se genera a partir del permalink</span>
                                            </div>
                                        </div>
                                        <!--end::Group-->
                                        <!--begin::LOGO_EMPRES-->
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Logo Empresa</label>
                                            <div class="col-9">
                                                <div class="image-input image-input-outline" v-bind:class="[ vistaNuevoUsuario || !logo_empresa ? 'image-input-empty':'' ]" id="logo_empresa" style="background-image: url(../assets/images/no-image.png)">
                                                    <div class="image-input-wrapper" id="image-wrapper-logo-empresa"></div>
                                                    <label @click="button_quitar_logo_empresa = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="Cambiar imagen" style="z-index: 1;">
                                                        <input type="file" name="logo_empresa" accept=".png, .jpg, .jpeg">
                                                        <input type="hidden" name="imagen_remove">
                                                        <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                    </label>
                                                    <span @click="button_quitar_logo_empresa = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="cancel" data-toggle="tooltip" title="Eliminar imagen" style="z-index: 1;">
                                                        <i class="fa fa-times icon-lg text-muted"></i>
                                                    </span>
                                                    <span @click="button_quitar_logo_empresa = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="Eliminar imagen" style="z-index: 1;">
                                                        <i class="fa fa-times icon-lg text-muted"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Tamaño logo</label>
                                            <div class="col-9">
                                                <input v-model.trim="tamano_logo" class="form-control form-control-lg form-control-solid" type="text">
                                                <span class="form-text text-muted">Escribir los pixeles deseeados para el logo</span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Hashtags</label>
                                            <div class="col-9">
                                                <input :disabled="es_usuario_empresarial" v-model.trim="hashtag" class="form-control form-control-lg form-control-solid" type="text" name="hashtag" id="hashtag">
                                                <span class="form-text text-muted">Cada hashtag debe de comenzar con # y la separación entre hashtags debe de ser una coma (,).</span>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Password tarjeta de presentación</label>
                                            <div class="col-9">
                                                <input v-model.trim="pass_publi" class="form-control form-control-lg form-control-solid" name="pass_publi" id="pass_publi">
                                            </div>
                                        </div>
                                        <!--end::LOGO_EMPRES-->
                                        <!--begin::Group-->
                                        <!-- <div class="form-group row">
											<label class="col-form-label col-3 text-lg-right text-left">whatsapp

												<form action="">
													<select name="numeri-code" id="codic-num" style="height : 32px;padding: 6px;width: 49%;">
														<option value="volvo">+52 </option>
														<option value="saab">+33</option>
														<option value="opel">+55</option>
														<option value="audi">+123</option>
													</select>

												</form>
											</label>


											<div class="col-9">
												<input v-model="telefono" class="form-control form-control-lg form-control-solid" type="text">
											</div>
										</div> -->
                                        <!--end::Group-->
                                    </div>
                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Tab-->
                            <!--begin::Tab-->
                            <div class="tab-pane px-7" id="redes_sociales_usuario" role="tabpanel">
                                <!--begin::Row-->
                                <div class="row">
                                    <div class="col-xl-2"></div>
                                    <div class="col-xl-7">
                                        <div class="my-2">
                                            <!--begin::IMAGEN_CARD-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Imagen Card</label>
                                                <div class="col-9">
                                                    <div class="image-input image-input-outline" v-bind:class="[ vistaNuevoUsuario || !imagen ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(../assets/images/no-image.png)">
                                                        <div class="image-input-wrapper" id="image-wrapper"></div>
                                                        <label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen" style="z-index: 1;">
                                                            <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                            <input type="file" name="imagen" accept=".png, .jpg, .jpeg">
                                                            <input type="hidden" name="imagen_remove">
                                                        </label>
                                                        <span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;" >
                                                            <i class="fa fa-times icon-lg text-muted"></i>
                                                        </span>
                                                        <span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                            <i class="fa fa-times icon-lg text-muted"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::IMAGEN_CARD-->
                                            <!--begin::FONDO-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Fondo Card</label>
                                                <div class="col-9">
                                                    <div class="image-input image-input-outline" v-bind:class="[ vistaNuevoUsuario || !fondo ? 'image-input-empty':'' ]" id="fondo" style="background-image: url(../assets/images/no-image.png)">
                                                        <div class="image-input-wrapper" id="image-wrapper-fondo"></div>
                                                        <label @click="button_quitar_fondo = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen" style="z-index: 1;">
                                                            <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                            <input type="file" name="fondo" accept=".png, .jpg, .jpeg">
                                                            <input type="hidden" name="imagen_remove">
                                                        </label>
                                                        <span @click="button_quitar_fondo = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                            <i class="fa fa-times icon-lg text-muted"></i>
                                                        </span>
                                                        <span @click="button_quitar_fondo = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                            <i class="fa fa-times icon-lg text-muted"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::FONDO-->
                                            <!--begin::Group-->
                                            <div class="row mt-3"
                                                v-for="(red_usuario, idx) in redes_usuario"
                                                v-if="red_usuario.status !== 'deleted'">
                                                <!-- <center v-if="!red_usuario.PERMISO_EDICION"> <em> <span class="text-muted"> La administración de tu empresa ha prohibido la edición de esta red </span> </em> </center> -->
                                                <div class="col-2 col-sm-3 d-flex justify-content-md-end mb-2 mb-sm-0">
                                                    <img v-if="red_usuario.ICONO" :src="`${newUrl}assets/images/socials-icons/${red_usuario.ICONO}`" width="32px" height="32px" alt="">
                                                </div>
                                                <div class="col-sm-6 col-xl-7 d-flex flex-column">
                                                    <div class="form-group mb-0">
                                                        <select @change="modificarRedSocial(red_usuario)" class="form-control " v-model="red_usuario.ID_RED_SOCIAL">
                                                            <option disabled :value="''">Red social</option>
                                                            <option v-for="red in redes_sociales" :value="red.ID">
                                                                {{red.NOMBRE}}
                                                            </option>
                                                        </select>
                                                        <span class="text-muted">Red </span>
                                                    </div>
                                                    <div class="form-group">
                                                        <input
                                                            @keyup="modificarRedSocial(red_usuario)"
                                                            @blur="validar_prefijo_url_redes_usuario(this.event.target.value, idx)"
                                                            v-model="red_usuario.LINK"
                                                            class="form-control "
                                                            type="text"
                                                            placeholder="Link de tu red social">
                                                        <span class="text-muted">Link de la red social</span>
                                                    </div>
                                                </div>
                                                <div class="col-2 mt-1 mt-md-0">
                                                    <button
                                                        :disabled="redes_usuario.length <= 1"
                                                        @click="eliminarRedSocial(red_usuario,idx)"
                                                        class="btn btn-icon btn-icon-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row mt-2 mb-3">
                                                <div class="col-4 col-xl-3 d-grid btn-small-element">
                                                    <a
                                                        v-if="redes_usuario.length < 4"
                                                        @click="agregarRedSocial()"
                                                        class="btn btn-primary waves-effect waves-light">
                                                        Agregar
                                                    </a>
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <!--begin::Group-->
                                            <div class="form-group row mt-8 pt-8"><label class="col-form-label col-3 text-lg-right text-left">Método de contacto</label>
                                                <div class="col-6">
                                                    <select @change="modificarContactame()" v-model="contactame.tipo" class="form-control ">
                                                        <option value="whatsapp">Whatsapp</option>
                                                        <option value="mail">Correo</option>
                                                        <!-- <option v-for="red in redes_sociales" :value="red.ID">{{red.NOMBRE}}</option> -->
                                                        <option value="otro">Otro</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <!--begin::Group-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Texto del botón</label>
                                                <div class="col-9">
                                                    <input v-model="contactame.texto" class="form-control form-control-lg form-control-solid" type="text" placeholder="Texto del botón">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">
                                                    {{contactame.tipo === 'whatsapp' ? 'Número de teléfono' : contactame.tipo === 'mail' ? 'Dirección de correo' : 'Link de contacto'  }}
                                                </label>
                                                <div class="col-9">
                                                    <div v-bind:class="{icono_banderas: contactame.tipo === 'whatsapp'}">
                                                        <input id="txtWhatsapp"
                                                            v-model="contactame.link"
                                                            @blur="validar_link(this.event.target.value,'link_contacto')"
                                                            class="form-control form-control-lg form-control-solid"
                                                            type="text"
                                                            :placeholder="contactame.tipo === 'whatsapp' ? '551234567' : contactame.tipo === 'mail' ? 'Tu dirección de correo electrónico' : 'La url de tu perfil'">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group row" v-if="contactame.tipo === 'whatsapp'">
                                                <label class="col-form-label col-3 text-lg-right text-left">
                                                    Saludo de contacto
                                                </label>
                                                <div class="col-9">
                                                    <input v-model="contactame.saludo_contacto" class="form-control form-control-lg form-control-solid" type="text" placeholder="El saludo inicial">
                                                </div>
                                            </div>

                                            <div class="form-group row mt-8 pt-8 mb-0">
                                                <label class="col-form-label col-3 text-lg-right text-left">
                                                    Texto de botón adicional
                                                </label>
                                                <div class="col-9">
                                                    <input v-model="boton_custom.texto" class="form-control form-control-lg form-control-solid" type="text" placeholder="Texto del botón">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">
                                                    URL del botón adicional
                                                </label>
                                                <div class="col-9">
                                                    <input v-model="boton_custom.link" class="form-control form-control-lg form-control-solid" type="text" placeholder="URL del botón">
                                                </div>
                                            </div>
                                            <div class="form-group row mt-8 pt-8 mb-0" v-show="!es_usuario_empresarial">
                                                <label class="col-form-label col-3 text-lg-right text-left">
                                                    Link Personalizado
                                                </label>
                                                <div class="col-8">
                                                    <input v-model="url_redireccion" @blur="validar_link(this.event.target.value,'url_redirecc')" class="form-control form-control-lg form-control-solid" type="text" placeholder="https://">
                                                </div>
                                                <div class="col-1 d-flex align-items-center">
                                                    <button
                                                        @click="url_redireccion=''"
                                                        class="btn btn-icon btn-icon-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                        </div>
                                    </div>
                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Tab-->
                            <!-- begin::Tab -->
                            <div class="tab-pane px-7" id="habilidades_usuario" role="tabpanel">
                                <!--begin::Row-->
                                <div class="row">
                                    <div class="col-xl-2"></div>
                                    <div class="col-xl-7">
                                        <div class="my-2">
                                            <!--begin::VIEWS_PROFILE-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Vistas</label>
                                                <div class="col-9 d-flex align-items-center">

                                                    <div class="col-sm-8 col-xl-9">
                                                        <div type="text">
                                                            <i class="fa fa-eye" style="font-size: 15px;"></i>
                                                            {{ this.num_visitas }} personas han visto tu perfil
                                                        </div>
                                                    </div>
                                                    <!-- <input v-model.trim="num_visitas" class="form-control form-control-lg form-control-solid" type="text" readonly> -->
                                                </div>
                                            </div>
                                            <!--end::VIEWS_PROFILE-->
                                            <!--begin::PERMALINK_PROFILE-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Usuario</label>
                                                <div class="col-9">
                                                    <input id="textPermalink" v-model.trim="permalink_profile" v-on:input="editar_permalink" v-on:blur="crear_permalink_profile" class="form-control form-control-lg form-control-solid" type="text">
                                                    <span class="form-text text-muted">El usuario solo puede tener letras, números y guiones bajos o medios, sin caracteres especiales ni espacios </span>
                                                </div>
                                            </div>
                                            <!--end::PERMALINK_PROFILE-->
                                            <!--begin::PUBLIC_USER-->
                                            <div class="form-group row d-flex align-items-end">
                                                <label class="col-form-label col-3 text-lg-right text-left">Conectar Sitio Web</label>
                                                <div class="col-3">
                                                    <span class="switch switch-primary">
                                                        <label>
                                                            <input v-model="perfil_publico" type="checkbox" checked="checked" name="select" />
                                                            <span></span>
                                                        </label>
                                                    </span>
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <!--begin::IMAGEN_PROFILE-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Imagen Profile</label>
                                                <div class="col-9">
                                                    <div class="image-input image-input-outline" v-bind:class="[ vistaNuevoUsuario || !imagen_profile ? 'image-input-empty':'' ]" id="imagen_profile" style="background-image: url(../assets/images/no-image.png)">
                                                        <div class="image-input-wrapper" id="image-wrapper-profile"></div>
                                                        <label @click="button_quitar_imagen_profile = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen" style="z-index: 1;">
                                                            <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                            <input type="file" name="imagen_profile" accept=".png, .jpg, .jpeg">
                                                            <input type="hidden" name="imagen_remove">
                                                        </label>
                                                        <span @click="button_quitar_imagen_profile = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                            <i class="fa fa-times icon-lg text-muted"></i>
                                                        </span>
                                                        <span @click="button_quitar_imagen_profile = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                            <i class="fa fa-times icon-lg text-muted"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::IMAGEN_PROFILE-->
                                            <!--begin::FONDO-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Header Profile</label>
                                                <div class="col-9">
                                                    <div class="image-input image-input-outline" v-bind:class="[ vistaNuevoUsuario || !fondo_profile ? 'image-input-empty':'' ]" id="fondo_profile" style="background-image: url(../assets/images/no-image.png)">
                                                        <div class="image-input-wrapper" id="image-wrapper-fondo-profile"></div>
                                                        <label @click="button_quitar_fondo_profile = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen" style="z-index: 1;">
                                                            <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                            <input type="file" name="fondo_profile" accept=".png, .jpg, .jpeg">
                                                            <input type="hidden" name="imagen_remove">
                                                        </label>
                                                        <span @click="button_quitar_fondo_profile = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                            <i class="fa fa-times icon-lg text-muted"></i>
                                                        </span>
                                                        <span @click="button_quitar_fondo_profile = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                            <i class="fa fa-times icon-lg text-muted"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end::FONDO-->
                                            <!--begin::Group-->
                                            <div >
                                                <div v-for="(mosaico,idx) in mosaicos" class="pt-5" style="border-bottom: 2px dashed rgb(204, 204, 204);" :class="[{ 'mosaico-oculto': mosaico.OCULTO !== '0' }]">
                                                    <div class="form-group row">
                                                        <label class="col-form-label col-3 text-lg-right text-left ">Tipo de mosaico</label>
                                                        <div class="col-6">
                                                            <select class="form-control col-form-label text-left" v-model="mosaico.TIPO">
                                                                <option value="" disabled selected>Selecciona el tipo</option>
                                                                <option value="video">Video</option>
                                                                <option value="titulo">Título</option>
                                                                <option value="embeded">Embeded</option>
                                                                <option value="texto">Texto</option>
                                                                <option value="link">Link</option>
                                                                <option value="imagen">Imagen</option>
                                                                <option value="carrusel">Carrusel de imágenes</option>
                                                                <option value="redes">Redes sociales</option>
                                                                <option value="pdf">Archivo PDF</option>
                                                                <option value="whats">Whatsapp</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-3 d-flex justify-content-around align-items-center">
                                                            <div class="d-flex align-items-center">
                                                                <button :disabled="mosaicos.length === 1" style="color: red;" class="btn btn-icon btn-icon-danger border-0" @click.prevent="eliminarMosaico(mosaico,idx)">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <button class="btn btn-icon btn-icon-danger" @click.prevent="visibilidadMosaico(idx)">
                                                                    <i :class="[mosaico.OCULTO === '1' ? 'fas fa-eye' : 'fas fa-eye-slash', 'text-primary c-pointer mr-1']"></i>
                                                                </button>
                                                            </div>
                                                            <div v-if="mosaico.TIPO !== 'redes'" class="d-flex align-items-center">
                                                                <button class="btn btn-icon btn-icon-primary" style="color: #3674f5;" @click.prevent="agendarMosaico(mosaico,idx)">
                                                                    <i class="fas fa-calendar-alt"></i>
                                                                </button>
                                                            </div>
                                                            <div v-if="( 1 != mosaicos.length && mosaicos.length != idx+1 )" class="col-1 d-flex align-items-center">
                                                                <button class="btn btn-icon btn-icon-primary" style="color: #3674f5;" @click.prevent="down_array(idx)">
                                                                    <i class="fas fa-arrow-down"></i>
                                                                </button>
                                                            </div>
                                                            <div v-if="( idx != 0 )" class="col-1 d-flex align-items-center">
                                                                <button class="btn btn-icon btn-icon-primary" style="color: #3674f5;" @click.prevent="up_array(idx)">
                                                                    <i class="fas fa-arrow-up"></i>
                                                                </button>
                                                            </div>
                                                            <div v-if="mosaico.TIPO === 'titulo'" class="d-flex align-items-center">
                                                                <button class="btn btn-icon btn-icon-primary" style="color: #3674f5;" @click.prevent="colapsarGrupoTitulo(idx)">
                                                                    <i :class="['fas', mosaico.MOSTRAR === '1' ? 'fa-angle-up' : 'fa-angle-double-down']"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row" v-if="mosaico.TIPO === 'video'">
                                                        <label class="col-form-label col-3 text-lg-right text-left">Link</label>
                                                        <div class="col-6">
                                                            <input class="form-control" type="text" v-model="mosaico.LINK" @blur="validar_prefijo_url_mosaicos(this.event.target.value, idx, 'LINK')" placeholder="www.youtube.com/watch?v=">
                                                        </div>

                                                    </div>
                                                    <div class="form-group row" v-if="mosaico.TIPO === 'titulo'">
                                                        <label class="col-form-label col-3 text-lg-right text-left">Título</label>
                                                        <div class="col-6">
                                                            <input class="form-control" v-model="mosaico.TITULO" type="text" placeholder="Título">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row" v-if="mosaico.TIPO === 'embeded'">
                                                        <label class="col-form-label col-3 text-lg-right text-left">Embeded</label>
                                                        <div class="col-6">
                                                            <textarea class="form-control" v-model="mosaico.TEXTO" rows="5"></textarea>
                                                        </div>

                                                    </div>
                                                    <div class="form-group row" v-if="mosaico.TIPO === 'texto'">
                                                        <label class="col-form-label col-3 text-lg-right text-left">Texto</label>
                                                        <textarea class="form-control col-form-label col-6" v-model="mosaico.TEXTO" rows="3"></textarea>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Autor</label>
                                                        <div class="col-6">
                                                            <input class="form-control" style="margin-top: 10px;" v-model="mosaico.TITULO" type="text" placeholder="Título">
                                                        </div>

                                                    </div>
                                                    <div class="form-group row" v-if="mosaico.TIPO === 'link'">
                                                        <label class="col-form-label col-3 text-lg-right text-left">Link</label>
                                                        <div class="col-6">
                                                            <input class="form-control " v-model="mosaico.LINK" type="text" @blur="validar_prefijo_url_mosaicos(this.event.target.value, idx, 'LINK')" placeholder="www.youtube.com/">
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Título</label>
                                                        <div class="col-6">
                                                            <input class="form-control" style="margin-top: 10px;" v-model="mosaico.TITULO" type="text">
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Subtítulo</label>
                                                        <div class="col-6">
                                                            <input class="form-control" v-model="mosaico.TEXTO" style="margin-top: 10px;" type="text">
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Imagen</label>
                                                        <div class="col-9">
                                                            <div class="image-input image-input-outline" style="margin-top: 20px;" style="background-image: url(../assets/images/no-image.png)">
                                                                <div class="image-input-wrapper">
                                                                    <img :id="'mosaicoimg' + idx" :src="mosaico.IMAGEN_M ? mosaico.IMAGEN_M : '../assets/images/no-image.png'" alt="Imagen de Mosaico" class="image-input-wrapper">
                                                                </div>
                                                                <label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
                                                                    <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                                    <input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
                                                                    <input type="hidden" name="imagen_remove">
                                                                </label>

                                                                <span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
                                                                    <i class="fa fa-times icon-lg text-muted"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row" v-if="mosaico.TIPO === 'imagen'">
                                                        <label class="col-form-label col-3 text-lg-right text-left">Imagen</label>
                                                        <div class="col-9">
                                                            <div class="image-input image-input-outline" style="margin-top: 20px;" style="background-image: url(../assets/images/no-image.png)">
                                                                <div class="image-input-wrapper">
                                                                    <img :id="'mosaicoimg' + idx" :src="mosaico.IMAGEN_M ? mosaico.IMAGEN_M : '../assets/images/no-image.png'" alt="Imagen de Mosaico" class="image-input-wrapper">
                                                                </div>
                                                                <label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen" style="z-index: 1;">
                                                                    <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                                    <input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
                                                                    <input type="hidden" name="imagen_remove">
                                                                </label>

                                                                <span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                                    <i class="fa fa-times icon-lg text-muted"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                     <!-- CARRUSEL DE IMÁGENES -->
                                                    <div v-if="mosaico.TIPO === 'carrusel'" class="form-group row">
                                                        <div class="row-1 mt-5">
                                                            <button style="background-color:#3674f5;" @click.prevent="agregarImagenCarrusel(idx)" class="btn btn-primary">
                                                                <i class="fas fa-plus mr-2"></i>Agregar imagen
                                                            </button>
                                                        </div>

                                                        <!-- Contenedor en fila para las imágenes -->
                                                        <div class="row mt-3">
                                                            <div class="col-md-4 d-flex flex-column justify-content-center align-items-center" v-for="(imagen, imgIdx) in mosaico.CARRUSEL.imagenes" :key="imagen.key">
                                                                <div class="image-input image-input-outline" style="margin-top: 20px;"
                                                                    :style="{ backgroundImage: `url(${getImageUrl(imagen.IMG)})` }">
                                                                    <div class="image-input-wrapper">
                                                                        <img :id="'imgmosaicoImg' + imgIdx"
                                                                            :src="getImageUrl(imagen.IMG)"
                                                                            alt="Imagen de Mosaico" style="width: 100%; height: 100%; object-fit: cover;">
                                                                    </div>
                                                                    <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" style="z-index: 1;">
                                                                        <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                                        <input type="file" accept=".png, .jpg, .jpeg" @change="fileUpload($event, idx, imgIdx)" style="display:none;">
                                                                    </label>
                                                                    <span @click="eliminar_imagenCarrusel(idx, imgIdx)"
                                                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" style="z-index: 1;">
                                                                        <i class="fa fa-times icon-lg text-muted"></i>
                                                                    </span>
                                                                </div>
                                                                <div class="row">
                                                                    <!-- Flechas de movimiento izquierda y derecha -->
                                                                    <div v-if="mosaico.CARRUSEL.imagenes.length > 1" class="d-flex justify-content-between mt-2">
                                                                        <div class="d-flex align-items-center" v-if="imgIdx != 0">
                                                                            <button class="btn btn-icon btn-icon-primary" style="color: #3674f5; margin-right: 5px;" @click.prevent="left_array(idx, imgIdx)">
                                                                                <i class="fas fa-arrow-left"></i>
                                                                            </button>
                                                                        </div>
                                                                        <div class="d-flex align-items-center" v-if="imgIdx != mosaico.CARRUSEL.imagenes.length - 1">
                                                                            <button class="btn btn-icon btn-icon-primary" style="color: #3674f5; margin-left: 5px;" @click.prevent="right_array(idx, imgIdx)">
                                                                                <i class="fas fa-arrow-right"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- FIN DE CARRUSEL DE IMÁGENES -->
                                                    <div class="form-group row" v-if="mosaico.TIPO === 'redes'">
                                                        <select class="form-control col-form-label col-3 text-left" v-model="mosaico.redsocial1">
                                                            <option value="">Red social</option>
                                                            <option v-for="red in redes_sociales">
                                                                {{red.NOMBRE}}
                                                            </option>
                                                        </select>
                                                        <div class="col-6">
                                                            <input
                                                                v-model="mosaico.link1"
                                                                @blur="this.event.target.value = validar_prefijo_url_mosaicos(this.event.target.value, idx, 'redsocial1')"
                                                                class="form-control"
                                                                type="text"
                                                                placeholder="Link de tu red social">
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <select class="form-control col-form-label col-3 text-left" style="margin-top: 10px;" v-model="mosaico.redsocial2">
                                                            <option value="">Red social</option>
                                                            <option v-for="red in redes_sociales">
                                                                {{red.NOMBRE}}
                                                            </option>
                                                        </select>
                                                        <div class="col-6">
                                                            <input
                                                                v-model="mosaico.link2"
                                                                @blur="this.event.target.value = validar_prefijo_url_mosaicos(this.event.target.value, idx, 'redsocial2')"
                                                                class="form-control"
                                                                type="text"
                                                                placeholder="Link de tu red social" style="margin-top: 10px;">

                                                        </div>
                                                        <div class="col-3"></div>
                                                        <select class="form-control col-form-label col-3 text-left" style="margin-top: 10px;" v-model="mosaico.redsocial3">
                                                            <option value="">Red social</option>
                                                            <option v-for="red in redes_sociales">
                                                                {{red.NOMBRE}}
                                                            </option>
                                                        </select>
                                                        <div class="col-6">
                                                            <input
                                                                v-model="mosaico.link3"
                                                                @blur="this.event.target.value = validar_prefijo_url_mosaicos(this.event.target.value, idx, 'redsocial3')"
                                                                class="form-control"
                                                                type="text"
                                                                placeholder="Link de tu red social" style="margin-top: 10px;">
                                                        </div>

                                                    </div>
                                                    <div class="form-group row" v-if="mosaico.TIPO === 'pdf'">
                                                        <label class="col-form-label col-3 text-lg-right text-left">Archivo PDF</label>
                                                        <div class="col-6">
                                                            <div class="custom-file">
                                                                <input @change="mosaicoRutaActualizar($event, mosaico)" type="file" accept="application/pdf" class="custom-file-input custom-file-pdf" :id="'pdfFile' + idx" />
                                                                <label class="custom-file-label">{{mosaicoRutaArchivo(mosaico)}}</label>
                                                            </div>
                                                            <span v-if="mosaico.LINK" class="text-muted"><a :href="getPdfEnlace(mosaico)" target="_blank">Ver archivo guardado</a></span>
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Título</label>
                                                        <div class="col-6">
                                                            <input class="form-control" style="margin-top: 10px;" v-model="mosaico.TITULO" type="text">
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Subtítulo</label>
                                                        <div class="col-6">
                                                            <input class="form-control" v-model="mosaico.TEXTO" style="margin-top: 10px;" type="text">
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Imagen</label>
                                                        <div class="col-9">
                                                            <div class="image-input image-input-outline" style="margin-top: 20px;" style="background-image: url(../assets/images/no-image.png)">
                                                                <div class="image-input-wrapper">
                                                                    <img :id="'mosaicoimg' + idx" :src="mosaico.IMAGEN_M ? mosaico.IMAGEN_M : '../assets/images/no-image.png'" alt="Imagen de Mosaico" class="image-input-wrapper">
                                                                </div>
                                                                <label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
                                                                    <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                                    <input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
                                                                    <input type="hidden" name="imagen_remove">
                                                                </label>

                                                                <span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
                                                                    <i class="fa fa-times icon-lg text-muted"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row" v-if="mosaico.TIPO === 'whats'">
                                                        <label class="col-form-label col-3 text-lg-right text-left">Número telefónico</label>
                                                        <div class="col-6">
                                                            <input class="form-control " v-model="mosaico.TELEFONO" type="text" @blur="validar_whats(mosaico.TELEFONO,idx)" placeholder="528963487563">
                                                            <span class="text-muted"><a :href="mosaico.LINK" target="_blank"> LINK </a></span>
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Título</label>
                                                        <div class="col-6">
                                                            <input class="form-control" style="margin-top: 10px;" v-model="mosaico.TITULO" type="text">
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Subtítulo</label>
                                                        <div class="col-6">
                                                            <input class="form-control" v-model="mosaico.TEXTO" style="margin-top: 10px;" type="text">
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Mensaje predetermindado</label>
                                                        <div class="col-6">
                                                            <input class="form-control" v-model="mosaico.MENSAJE" @blur="validar_mensaje(mosaico.MENSAJE,idx)" style="margin-top: 10px;" type="text">
                                                        </div>
                                                        <div class="col-3"></div>
                                                        <label class="col-form-label col-3 text-lg-right text-left" style="margin-top: 10px;">Imagen</label>
                                                        <div class="col-9">
                                                            <div class="image-input image-input-outline" style="margin-top: 20px;" style="background-image: url(../assets/images/no-image.png)">
                                                                <div class="image-input-wrapper">
                                                                    <img :id="'mosaicoimg' + idx" :src="mosaico.IMAGEN_M ? mosaico.IMAGEN_M : '../assets/images/no-image.png'" alt="Imagen de Mosaico" class="image-input-wrapper">
                                                                </div>
                                                                <label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen" style="z-index: 1;">
                                                                    <i class="fa fa-pencil-alt icon-sm text-muted"></i>
                                                                    <input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
                                                                    <input type="hidden" name="imagen_remove">
                                                                </label>

                                                                <span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                                    <i class="fa fa-times icon-lg text-muted"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="row-1 mt-5">
                                                <button style="background-color:#3674f5 ;"
                                                    @click.prevent="agregarMosaico()"
                                                    class="btn btn-primary">
                                                    <i class="fas fa-plus mr-2"></i>Agregar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end::Row-->
                            </div>
                            <!--end::Tab-->
                            <!-- beggin::Tab -->
                            <div class="tab-pane px-8" id="contactame" role="tabpanel">
                                <!--begin::Row-->
                                <div class="row">
                                    <div class="col-xl-2"></div>
                                    <div class="col-xl-8">
                                        <div class="my-2">
                                            <!--begin::Group-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Texto del botón</label>
                                                <div class="col-9">
                                                    <input id="txt_custom_save_contact" v-model.trim="custom_save_contact" class="form-control form-control-lg form-control-solid" type="text">
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <!--begin::Group-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Teléfono</label>
                                                <div class="col-9">
                                                    <input id="textEmpresa" v-model.trim="telefono" class="form-control form-control-lg form-control-solid" type="text" required>
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <!--begin::Group-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Correo 2</label>
                                                <div class="col-9">
                                                    <input v-model.trim="email_2" class="form-control form-control-lg form-control-solid" type="text" id="email_2">
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <!--begin::Group-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Empresa</label>
                                                <div class="col-9">
                                                    <input id="textEmpresa" v-model.trim="empresa" class="form-control form-control-lg form-control-solid" type="text">
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <!--begin::Group-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Telefono 2</label>
                                                <div class="col-9">
                                                    <input id="textEmpresa" v-model.trim="telefono_2" class="form-control form-control-lg form-control-solid" type="text" required>
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                            <!--begin::Group-->
                                            <div class="form-group row ">
                                                <label class="col-form-label col-3 text-lg-right text-left">
                                                    Cumpleaños
                                                </label>
                                                <div class="col-8">
                                                    <input type="text" class="form-control form-control-lg" id="fecha_nacimiento" placeholder="Elije la fecha de tu cumpleaños" />

                                                </div>
                                                <div class="col-1 d-flex align-items-center">
                                                    <button
                                                        @click="limpiar()"
                                                        class="btn btn-icon btn-icon-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!--end::Group-->
                                            <!--begin::Group-->
                                            <div class="form-group row">
                                                <label class="col-form-label col-3 text-lg-right text-left">Pagina web</label>
                                                <div class="col-9">
                                                    <input v-model.trim="pagina_web" @blur="validar_link(this.event.target.value,'pagina_web')" class="form-control form-control-lg form-control-solid" type="text">
                                                </div>
                                            </div>
                                            <!--end::Group-->
                                        </div>
                                    </div>
                                </div>
                                <!--end::Row-->
                            </div>
                            <!-- end::Tab -->
                            <!--begin::Tab-->

                            <!--end::Tab-->
                        </div>
                    </form>
                </div>
                <!--begin::Card body-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
</div>
<script src="../panel/editar-usuario.js"></script>
<?= $_REQUEST['permalink'] ? '<script>var permalink = "' . $_REQUEST['permalink'] . '"</script>' : '<script>var permalink = null </script>' ?>;