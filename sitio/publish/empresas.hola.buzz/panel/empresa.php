<style>
    .card-header-tabs-line {
        border-bottom: 2px solid #e2e5ec;
    }

    .nav-tabs .nav-link {
        color: #6c757d;
        padding: 10px 20px;
        font-weight: 500;
    }

    .nav-tabs .nav-link.active {
        color: #1e3a8a;
        background-color: transparent;
        border-color: transparent;
        border-bottom: 2px solid #1e3a8a;
    }

    .nav-tabs .nav-link .nav-icon {
        margin-right: 8px;
    }

    .nav-tabs .nav-link.active .nav-icon {
        color: #1e3a8a;
    }

    .nav-tabs .nav-link:hover {
        color: #1e3a8a;
    }

    .nav-tabs .nav-icon {
        color: #6c757d;
        font-size: 16px;
    }

    .nav-tabs .nav-link.active .nav-text {
        color: #1e3a8a;
        font-weight: 600;
    }

    .nav-tabs .nav-text {
        font-size: 15px;
    }

    .nav-tabs {
        border-bottom: none;
    }

    .header-container {
        margin-bottom: 10px;
        margin-left: 20px;
        margin-top: 10px;
    }

    .header-container button {
        margin-right: 20px;
    }

    .logo {
        margin-bottom: 10px;
    }

    .vista-previa-degradado,
    .vista-previa-color-solido {
        margin-top: 10px;
        padding: 10px;
        border: 1px solid #e2e5ec;
        border-radius: 5px;
    }

    .form-group.row {
        margin-bottom: 10px;
        margin-top: 10px;
    }

    /* Estilos para los switches */
    .switchs {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 25px;
    }

    .switchs input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .sliders {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }

    .sliders:before {
        position: absolute;
        content: "";
        height: 21px;
        width: 21px;
        left: 2px;
        bottom: 2px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked+.sliders {
        background-color: #3674f5;

    }

    input:checked+.sliders:before {
        transform: translateX(25px);
    }

    .profile-picture-container {
        position: relative;
        width: 150px;
        height: 150px;
    }

    .image-input {
        position: relative;
        display: inline-block;
    }

    .profile-picture {
        width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .edit-icon,
    .remove-icon {
        position: absolute;
        background-color: white;
        border-radius: 50%;
        padding: 5px;
        cursor: pointer;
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

    input[type="file"] {
        display: none;
    }

    .image-input {
        width: 150px;
        height: 150px;
        overflow: hidden;
        background-size: cover;
        background-position: center;
        border-radius: 0;
    }

    .image-input-wrapper {
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
    }

    .position-relative {
        position: relative;
    }

    .d-inline-block {
        display: inline-block;
    }

    .align-items-center {
        align-items: center;
    }

    .justify-content-end {
        justify-content: flex-end;
    }

    .col-3,
    .col-9 {
        display: flex;
        align-items: center;
    }

    .row.align-items-center {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }

    .form-control {
        background-color: #f8f9fa;
        border: 1px solid #ced4da;
        padding: 0.375rem 0.75rem;
        border-radius: 0.25rem;
    }

    .select-container {
        display: flex;
        align-items: center;
    }

    .btn-light-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }

    .btn-light-danger:hover {
        background-color: #f5c6cb;
        color: #fff;
    }

    .btn-primary .fa-plus {
        margin-right: 0.5rem;
    }

    .mb-4 {
        margin-bottom: 1rem !important;
    }

    .custom-select-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .custom-select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        width: 100%;
        padding-right: 30px;
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        padding: 0.375rem 0.75rem;
        background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 4 5"><path fill="%23343a40" d="M2 0L0 2h4zm0 5L0 3h4z"/></svg>');
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 10px;
    }

    .custom-select-wrapper::after {
        content: '';
        position: absolute;
        top: 50%;
        right: 10px;
        pointer-events: none;
        transform: translateY(-50%);
    }

    .custom-select-wrapper {
        position: relative;
        width: 100%;
    }

    .custom-select {
        width: 100%;
        padding-right: 30px;
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        appearance: none;
        -moz-appearance: none;
        -webkit-appearance: none;
        background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 4 5"><path fill="%23343a40" d="M2 0L0 2h4zm0 5L0 3h4z"/></svg>');
        background-repeat: no-repeat;
        background-position: right 10px center;
        background-size: 10px;
    }

    .btn-light-danger {
        background-color: transparent;
        border-color: none;
        color: #721c24;
        padding: 0.375rem 0.75rem;
        border-radius: 0.25rem;
    }

    .btn-light-danger .fa-trash {
        font-size: 16px;
        color: #e57373;
    }

    .btn-light-danger:hover {
        background-color: #f5c6cb;
        color: #fff;
    }

    .mosaico-ghost {
        opacity: 0.75;
        background-color: rgba(117, 170, 255, 0.5);
    }

    .mosaico-oculto {
        opacity: 0.5;
    }

    @media (max-width: 768px) {
        .image-input {
            width: 100%;
            /* Imágenes ocupan el 100% del contenedor en pantallas pequeñas */
        }
    }

    @media (min-width: 769px) and (max-width: 1024px) {
        .image-input {
            width: 48%;
            /* Dos imágenes por fila en pantallas medianas */
        }
    }

    @media (max-width: 768px) {
        .row {
            flex-direction: column;
            /* Cambia a una columna en pantallas pequeñas */
        }
    }
</style>
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-empresa">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                <!--begin::Card header-->
                <div class="header-container d-flex justify-content-between align-items-center">
                    <h1>{{nombre}}</h1>
                    <div>
                        <button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false"
                            style="background-Color: #3674f5; border: #3674f5;" @click="editar_empresa">
                            <span class="svg-icon svg-icon-primary svg-icon-2x">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="30px" height="30px" viewBox="0 0 24 24" version="1.1">
                                    <title>Stockholm-icons / General / Save</title>
                                    <desc>Created with Sketch.</desc>
                                    <defs />
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <polygon points="0 0 24 0 24 24 0 24" />
                                        <path
                                            d="M17,4 L6,4 C4.79111111,4 4,4.7 4,6 L4,18 C4,19.3 4.79111111,20 6,20 L18,20 C19.2,20 20,19.3 20,18 L20,7.20710678 C20,7.07449854 19.9473216,6.94732158 19.8535534,6.85355339 L17,4 Z M17,11 L7,11 L7,4 L17,4 L17,11 Z"
                                            fill="#FFFFFF" fill-rule="nonzero" />
                                        <rect fill="#000000" opacity="0.3" x="12" y="4" width="3" height="5" rx="0.5" />
                                    </g>
                                </svg>
                            </span>
                            Guardar
                        </button>
                    </div>
                </div>

                <!--begin::Toolbar || Tabs navs-->
                <div class="card-toolbar">
                    <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x" role="tablist">
                        <!--begin::Item-->
                        <li class="nav-item mr-3" role="presentation">
                            <a class="nav-link active" id="ex1-tab-1" data-toggle="tab" href="#ex1-tabs-1" role="tab"
                                aria-controls="ex1-tabs-1" aria-selected="true">
                                <span class="nav-icon">
                                    <i class="fas fa-clipboard"></i>
                                </span>
                                <span class="nav-text font-size-lg">Configuración General</span>
                            </a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="nav-item mr-3" role="presentation">
                            <a class="nav-link" id="ex1-tab-2" data-toggle="tab" href="#ex1-tabs-2" role="tab"
                                aria-controls="ex1-tabs-2" aria-selected="false">
                                <span class="nav-icon">
                                    <i class="fa fa-bolt"></i>
                                </span>
                                <span class="nav-text font-size-lg">Tarjeta de Presentación</span>
                            </a>
                        </li>
                        <!--end::Item-->
                        <!--begin::Item-->
                        <li class="nav-item mr-3" role="presentation">
                            <a class="nav-link" id="ex1-tab-3" data-toggle="tab" href="#ex1-tabs-3" role="tab"
                                aria-controls="ex1-tabs-3" aria-selected="false">
                                <span class="nav-icon">
                                    <i class="fas fa-id-badge"></i>
                                </span>
                                <span class="nav-text font-size-lg">Sitio Web</span>
                            </a>
                        </li>
                        <!--end::Item-->
                    </ul>
                </div>
                <!--end::Toolbar || Tabs navs-->

                <div class="tab-content" id="ex1-content">
                    <div class="tab-pane fade show active" id="ex1-tabs-1" role="tabpanel" aria-labelledby="ex1-tab-1">
                        <div class="card-body border-top">
                            <div class="row align-items-center">
                                <!-- NOMBRE -->
                                <div class="col-sm-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="nombre" class="form-label">Nombre</label>
                                        <input type="text" class="form-control" id="nombre" placeholder="Nombre"
                                            v-model="nombre">
                                    </div>
                                </div>

                                <!-- LOGO EMPRESA -->
                                <div class="col-sm-12 col-md-6">
                                    <div class="form-group row align-items-center">
                                        <span
                                            class="col-form-label col-4 text-lg-right font-size-lg d-flex align-items-center justify-content-end">
                                            Logo Formulario de Registro
                                        </span>
                                        <div class="col-8 d-flex align-items-center">
                                            <div class="position-relative d-inline-block">
                                                <div class="image-input image-input-outline"
                                                    :style="`background-image: url(${logoVista || '../assets/images/no-image.png'})`">
                                                    <div class="image-input-wrapper"></div>
                                                </div>
                                                <label
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto"
                                                    data-action="change" data-toggle="tooltip" title="Cambiar logo" style="z-index: 1;">
                                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                                    <input type="file" name="logo_formulario"
                                                        accept=".png, .jpg, .jpeg, .gif" @change="actualizarLogo">
                                                </label>

                                                <span @click="eliminarLogo"
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto"
                                                    data-action="remove" data-toggle="tooltip" title="Eliminar logo" style="z-index: 1;">
                                                    <i class="fa fa-times icon-xs text-muted"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- COLOR PRIMARIO -->
                                <div class="col-sm-12 col-md-6">
                                    <span class="form-label">Color Predeterminado</span>
                                    <div class="mb-3">
                                        <span class="switch switch-primary">
                                            <select class="form-control" title="" v-model="color"
                                                @change="showInputColor(color)">
                                                <option :value="{selected:'Azul'}"
                                                    :disabled="colorSecundario.secundario === 'Azul'">Azul</option>
                                                <option :value="{selected:'Amarillo'}"
                                                    :disabled="colorSecundario.secundario === 'Amarillo'">Amarillo
                                                </option>
                                                <option :value="{selected:'Morado'}"
                                                    :disabled="colorSecundario.secundario === 'Morado'">Morado
                                                </option>
                                                <option :value="{selected:'Rojo'}"
                                                    :disabled="colorSecundario.secundario === 'Rojo'">Rojo</option>
                                                <option :value="{selected:'Rosa'}"
                                                    :disabled="colorSecundario.secundario === 'Rosa'">Rosa</option>
                                                <option :value="{selected:'Verde'}"
                                                    :disabled="colorSecundario.secundario === 'Verde'">Verde
                                                </option>
                                                <option :value="{selected:'Negro'}"
                                                    :disabled="colorSecundario.secundario === 'Negro'">Negro
                                                </option>
                                                <option v-if="color.selected && color.selected.startsWith('#')"
                                                    :value="{selected: color.selected}">Color personalizado</option>
                                                <option :value="{selected: '#'}">Agregar código HEX</option>
                                            </select>
                                        </span>
                                        <div class="row" v-if="color.selected=='Rojo'"
                                            style="background-color: #CC4757;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="color.selected=='Amarillo'"
                                            style="background-color: #EDB44C;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="color.selected=='Azul'"
                                            style="background-color: #75AAFF;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="color.selected=='Morado'"
                                            style="background-color: #A65BEE;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="color.selected=='Verde'"
                                            style="background-color: #57B770;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="color.selected=='Rosa'"
                                            style="background-color: #EEA3C8;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="color.selected=='Negro'"
                                            style="background-color: #000000;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="color.selected.startsWith('#')"
                                            :style="{ backgroundColor: color.selected }"
                                            style="margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                    </div>
                                </div>
                                <!-- COLOR SECUNDARIO -->
                                <div class="col-sm-12 col-md-6">
                                    <span class="form-label">Color Secundario</span>
                                    <div class="mb-3">
                                        <span class="switch switch-primary">
                                            <select class="form-control" title="" v-model="colorSecundario"
                                                @change="showInputColorSecondary(colorSecundario)">
                                                <option :value="{secundario:'Azul'}"
                                                    :disabled="color.selected === 'Azul'">
                                                    Azul
                                                </option>
                                                <option :value="{secundario:'Amarillo'}"
                                                    :disabled="color.selected === 'Amarillo'">Amarillo</option>
                                                <option :value="{secundario:'Morado'}"
                                                    :disabled="color.selected === 'Morado'">
                                                    Morado</option>
                                                <option :value="{secundario:'Rojo'}"
                                                    :disabled="color.selected === 'Rojo'">
                                                    Rojo
                                                </option>
                                                <option :value="{secundario:'Rosa'}"
                                                    :disabled="color.selected === 'Rosa'">
                                                    Rosa
                                                </option>
                                                <option :value="{secundario:'Verde'}"
                                                    :disabled="color.selected === 'Verde'">
                                                    Verde</option>
                                                <option :value="{secundario:'Negro'}"
                                                    :disabled="color.selected === 'Negro'">
                                                    Negro</option>
                                                <option
                                                    v-if="colorSecundario.secundario && colorSecundario.secundario.startsWith('#')"
                                                    :value="{secundario: colorSecundario.secundario}">Color
                                                    personalizado</option>
                                                <option :value="{secundario: '#'}">Agregar código HEX</option>
                                            </select>
                                        </span>
                                        <div class="row" v-if="colorSecundario.secundario=='Rojo'"
                                            style="background-color: #CC4757;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="colorSecundario.secundario=='Amarillo'"
                                            style="background-color: #EDB44C;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="colorSecundario.secundario=='Azul'"
                                            style="background-color: #75AAFF;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="colorSecundario.secundario=='Morado'"
                                            style="background-color: #A65BEE;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="colorSecundario.secundario=='Rojo'"
                                            style="background-color: #CC4757;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="colorSecundario.secundario=='Verde'"
                                            style="background-color: #57B770;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="colorSecundario.secundario=='Rosa'"
                                            style="background-color: #EEA3C8;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="colorSecundario.secundario=='Negro'"
                                            style="background-color: #000000;margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                        <div class="row" v-else-if="colorSecundario.secundario.startsWith('#')"
                                            :style="{ backgroundColor: colorSecundario.secundario }"
                                            style="margin: 0px 3px; border-radius: 2px; height: 5px;">
                                            <label></label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 col-md-6">
                                    <div class=" mb-3">
                                        <!-- Select de tipo de fondo -->
                                        <div class="form-group row">
                                            <span class="form-label">Tipo de fondo</span>
                                            <select class="form-control" id="tipo-fondo" v-model="tipoFondo">
                                                <option value="degradado">Degradado</option>
                                                <option value="solido">Sólido</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-6">
                                    <div class="mt-3">
                                        <!-- Tipo de fondo para degradado -->
                                        <div v-if="tipoFondo === 'degradado'" class="form-group row">
                                            <span class="col-form-label col-12 text-lg-center font-size-lg"><strong>Elige
                                                    6 colores para el degradado de fondo en página de
                                                    registro</strong></span>
                                            <div class="col-6">
                                                <div class="col-12" v-for="(color, index) in colores_degradado"
                                                    :key="index">
                                                    <label class="col-5 text-lg-right"
                                                        :for="'color-picker-' + index">Color
                                                        {{
                                                        index + 1
                                                        }}:</label>
                                                    <input class="col-5 btn-white" type="color"
                                                        :id="'color-picker-' + index"
                                                        v-model="colores_degradado[index]">
                                                </div>
                                            </div>
                                            <div class="col-3 vista-previa-degradado" style="width: 50%;">
                                                <span>Vista previa</span>
                                            </div>
                                        </div>

                                        <!-- Tipo de fondo para color solido -->
                                        <div v-else-if="tipoFondo === 'solido'" class="form-group row">
                                            <span class="col-form-label col-12 text-lg-center font-size-lg"><strong>Elige
                                                    el color sólido de fondo en página de registro</strong></span>
                                            <div class="col-6">
                                                <label class="col-5 text-lg-right" for="color-solido">Color
                                                    sólido:</label>
                                                <input class="col-5 btn-white" type="color" id="color-solido"
                                                    v-model="colorSolido" @input="actualizar_solido">
                                            </div>

                                            <div class="col-3 vista-previa-color-solido"
                                                :style="{'background-color': colorSolido}">
                                                <span>Vista previa</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="ex1-tabs-2" role="tabpanel" aria-labelledby="ex1-tab-2">
                        <div class="card-body border-top">
                            <div class="row">
                                <!-- FOTO DE PERFIL -->
                                <div class="form-group row align-items-center">
                                    <span
                                        class="col-form-label col-4 text-lg-right font-size-lg d-flex align-items-center justify-content-end">
                                        Foto de Perfil
                                    </span>
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="position-relative d-inline-block">
                                            <div class="image-input image-input-outline"
                                                :style="`background-image: url(${fotoPerfilVista || '../assets/images/no-image.png'})`">
                                                <div class="image-input-wrapper"></div>
                                            </div>
                                            <label
                                                class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto"
                                                data-action="change" data-toggle="tooltip"
                                                title="Cambiar foto de perfil" style="z-index: 1;">
                                                <i class="fa fa-pen icon-sm text-muted"></i>
                                                <input type="file" name="foto_perfil" accept=".png, .jpg, .jpeg, .gif"
                                                    @change="actualizarFotoPerfil">
                                            </label>
                                            <span @click="eliminarFotoPerfil"
                                                class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto"
                                                data-action="remove" data-toggle="tooltip"
                                                title="Eliminar foto de perfil" style="z-index: 1;">
                                                <i class="fa fa-times icon-xs text-muted"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row align-items-center">
                                    <span
                                        class="col-form-label col-4 text-lg-right font-size-lg d-flex align-items-center justify-content-end">Foto
                                        de Portada</span>
                                    <div class="col-8 d-flex align-items-center">
                                        <div class="position-relative d-inline-block">
                                            <div class="image-input image-input-outline"
                                                :style="`background-image: url(${fotoPortadaVista || '../assets/images/no-image.png'})`">
                                                <div class="image-input-wrapper"></div>
                                            </div>
                                            <label
                                                class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto"
                                                data-action="change" data-toggle="tooltip"
                                                title="Cambiar foto de portada" style="z-index: 1;">
                                                <i class="fa fa-pen icon-sm text-muted"></i>
                                                <input type="file" name="foto_portada" accept=".png, .jpg, .jpeg, .gif"
                                                    @change="actualizarFotoPortada">
                                            </label>
                                            <span @click="eliminarFotoPortada"
                                                class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto"
                                                data-action="remove" data-toggle="tooltip"
                                                title="Eliminar foto de portada" style="z-index: 1;">
                                                <i class="fa fa-times icon-xs text-muted"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Foto de
                                    Perfil</span>
                                <div class="col-9 d-flex align-items-end">
                                    <label class="switchs">
                                        <input v-model="foto_presentacion_activa" type="checkbox" checked="checked"
                                            name="select">
                                        <span class="sliders"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Foto de
                                    Portada</span>
                                <div class="col-9 d-flex align-items-end">
                                    <label class="switchs">
                                        <input v-model="portada_presentacion_activa" type="checkbox" checked="checked"
                                            name="select">
                                        <span class="sliders"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Edición de
                                    Redes</span>
                                <div class="col-9 d-flex align-items-end">
                                    <label class="switchs">
                                        <input v-model="redes_activas" type="checkbox" checked="checked" name="select">
                                        <span class="sliders"></span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-group row">
                                <!-- Sección de redes sociales ya agregadas -->
                                <div v-for="(red, index) in redesSociales" :key="index"
                                    class="row align-items-center mb-4">
                                    <div class="col-lg-3">
                                        <div class="custom-select-wrapper">
                                            <select v-model="red.nombre" class="form-control custom-select">
                                                <option value="Facebook">Facebook</option>
                                                <option value="LinkedIn">LinkedIn</option>
                                                <option value="Instagram">Instagram</option>
                                                <option value="Twitter">Twitter</option>
                                                <option value="Youtube">Youtube</option>
                                                <option value="WhatsApp">WhatsApp</option>
                                                <option value="Telegram">Telegram</option>
                                                <option value="Airbnb">Airbnb</option>
                                                <option value="Apple Music">Apple Music</option>
                                                <option value="Behance">Behance</option>
                                                <option value="Blogger">Blogger</option>
                                                <option value="CodePen">CodePen</option>
                                                <option value="DeviantArt">DeviantArt</option>
                                                <option value="Discord">Discord</option>
                                                <option value="Dropbox">Dropbox</option>
                                                <option value="Evernote">Evernote</option>
                                                <option value="Flickr">Flickr</option>
                                                <option value="Foursquare">Foursquare</option>
                                                <option value="Git">Git</option>
                                                <option value="Github">Github</option>
                                                <option value="GoFundMe">GoFundMe</option>
                                                <option value="GoodReads">GoodReads</option>
                                                <option value="Google Drive">Google Drive</option>
                                                <option value="Google">Google</option>
                                                <option value="Kickstarter">Kickstarter</option>
                                                <option value="Location">Location</option>
                                                <option value="Messenger">Messenger</option>
                                                <option value="Onlyfans">Onlyfans</option>
                                                <option value="Patreon">Patreon</option>
                                                <option value="Paypal">Paypal</option>
                                                <option value="PDF">PDF</option>
                                                <option value="Pinterest">Pinterest</option>
                                                <option value="Reddit">Reddit</option>
                                                <option value="RSS">RSS</option>
                                                <option value="Skype">Skype</option>
                                                <option value="Slack">Slack</option>
                                                <option value="Snapchat">Snapchat</option>
                                                <option value="SoundCloud">SoundCloud</option>
                                                <option value="Spotify">Spotify</option>
                                                <option value="Stack Overflow">Stack Overflow</option>
                                                <option value="Steam">Steam</option>
                                                <option value="TikTok">TikTok</option>
                                                <option value="Tinder">Tinder</option>
                                                <option value="Trello">Trello</option>
                                                <option value="Tripadvisor">Tripadvisor</option>
                                                <option value="Tumblr">Tumblr</option>
                                                <option value="Twitch">Twitch</option>
                                                <option value="Uber">Uber</option>
                                                <option value="Vimeo">Vimeo</option>
                                                <option value="Wattpad">Wattpad</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control" v-model="red.url"
                                            placeholder="URL de la red social">
                                    </div>
                                    <div class="col-lg-1 d-flex justify-content-center">
                                        <button type="button" class="btn btn-light-danger btn-sm"
                                            @click="eliminarRedSocial(index)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Botón para agregar una nueva red social -->
                                <div class="row mb-4">
                                    <div class="col-lg-3">
                                        <div class="custom-select-wrapper">
                                            <!-- Agregar opción predeterminada con valor vacío -->
                                            <select class="form-control custom-select" v-model="redSocialSeleccionada">
                                                <option disabled value="">Redes Sociales</option>
                                                <!-- Aquí es el valor predeterminado -->
                                                <option value="Facebook">Facebook</option>
                                                <option value="LinkedIn">LinkedIn</option>
                                                <option value="Instagram">Instagram</option>
                                                <option value="Twitter">Twitter</option>
                                                <option value="Youtube">Youtube</option>
                                                <option value="WhatsApp">WhatsApp</option>
                                                <option value="Telegram">Telegram</option>
                                                <option value="Airbnb">Airbnb</option>
                                                <option value="Apple Music">Apple Music</option>
                                                <option value="Behance">Behance</option>
                                                <option value="Blogger">Blogger</option>
                                                <option value="CodePen">CodePen</option>
                                                <option value="DeviantArt">DeviantArt</option>
                                                <option value="Discord">Discord</option>
                                                <option value="Dropbox">Dropbox</option>
                                                <option value="Evernote">Evernote</option>
                                                <option value="Flickr">Flickr</option>
                                                <option value="Foursquare">Foursquare</option>
                                                <option value="Git">Git</option>
                                                <option value="Github">Github</option>
                                                <option value="GoFundMe">GoFundMe</option>
                                                <option value="GoodReads">GoodReads</option>
                                                <option value="Google Drive">Google Drive</option>
                                                <option value="Google">Google</option>
                                                <option value="Kickstarter">Kickstarter</option>
                                                <option value="Location">Location</option>
                                                <option value="Messenger">Messenger</option>
                                                <option value="Onlyfans">Onlyfans</option>
                                                <option value="Patreon">Patreon</option>
                                                <option value="Paypal">Paypal</option>
                                                <option value="PDF">PDF</option>
                                                <option value="Pinterest">Pinterest</option>
                                                <option value="Reddit">Reddit</option>
                                                <option value="RSS">RSS</option>
                                                <option value="Skype">Skype</option>
                                                <option value="Slack">Slack</option>
                                                <option value="Snapchat">Snapchat</option>
                                                <option value="SoundCloud">SoundCloud</option>
                                                <option value="Spotify">Spotify</option>
                                                <option value="Stack Overflow">Stack Overflow</option>
                                                <option value="Steam">Steam</option>
                                                <option value="TikTok">TikTok</option>
                                                <option value="Tinder">Tinder</option>
                                                <option value="Trello">Trello</option>
                                                <option value="Tripadvisor">Tripadvisor</option>
                                                <option value="Tumblr">Tumblr</option>
                                                <option value="Twitch">Twitch</option>
                                                <option value="Uber">Uber</option>
                                                <option value="Vimeo">Vimeo</option>
                                                <option value="Wattpad">Wattpad</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <input type="text" class="form-control" v-model="urlRedSocial"
                                            placeholder="URL de la red social">
                                    </div>
                                    <div class="col-lg-1 d-flex justify-content-center">
                                        <button type="button" class="btn btn-primary btn-block"
                                            @click="agregarRedSocial">Agregar</button>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label">Texto de botón adicional</label>
                                <div class="col-lg-9">
                                    <input type="text" class="form-control" v-model="textoBoton"
                                        placeholder="Texto del botón">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-3 col-form-label">URL del botón</label>
                                <div class="col-lg-9">
                                    <input type="text" class="form-control" v-model="urlBoton"
                                        placeholder="URL del botón">
                                </div>
                            </div>

                            <div class="form-group row">
                                <!-- LOGO EMPRESA -->
                                <div class="col-sm-12 col-md-6">
                                    <div class="form-group row align-items-center">
                                        <span
                                            class="col-form-label col-4 text-lg-right font-size-lg d-flex align-items-center justify-content-end">
                                            Logo de Empresa
                                        </span>
                                        <div class="col-8 d-flex align-items-center">
                                            <div class="position-relative d-inline-block">
                                                <div class="image-input image-input-outline"
                                                    id="logo_empresa_perfil"
                                                    :style="`background-image: url(${logo_empresa_perfil || '../assets/images/no-image.png'})`">
                                                    <div class="image-input-wrapper"></div>
                                                </div>
                                                <label
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto"
                                                    data-action="change" data-toggle="tooltip" title="Cambiar logo" style="z-index: 1;">
                                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                                    <input type="file" name="logo_empresa_perfil"
                                                        accept=".png, .jpg, .jpeg, .gif" @change="actualizarLogoPerfil">
                                                </label>
                                                <span @click="eliminar_logo_perfil"
                                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto"
                                                    data-action="remove" data-toggle="tooltip" title="Eliminar logo" style="z-index: 1;">
                                                    <i class="fa fa-times icon-xs text-muted"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-6">
                                    <div class="mb-3">
                                        <label for="tamañoLogo" class="form-label">Tamaño logo</label>
                                        <input type="text" class="form-control" id="tamano_logo_empresa"
                                            placeholder="Tamaño logo" v-model="tamano_logo_empresa">
                                        <span class="form-text text-muted">Escribir los pixeles deseeados para el
                                            logo</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="ex1-tabs-3" role="tabpanel" aria-labelledby="ex1-tab-3" style="display: flex; padding: 0 10%;">
                        <div class="container mt-5">
                            <!--begin::Form-->
                            <form class="form">

                                <!--begin::Group -->
                                <div style="display: none" class="form-group row">
                                    <span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Foto de Sitio Web</span>
                                    <div class="col-9 d-flex align-items-end">
                                        <label class="switchs">
                                            <input v-model="foto_perfil_publico_activa" type="checkbox" checked="checked" name="select">
                                            <span class="sliders"></span>
                                        </label>
                                    </div>
                                </div>
                                <!--end::Group-->
                                <!--begin::Group-->
                                <div style="display: none" class="form-group row">
                                    <span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Foto de Portada Pública</span>
                                    <div class="col-9 d-flex align-items-end">
                                        <label class="switchs">
                                            <input v-model="foto_portada_publica_activa" type="checkbox" checked="checked" name="select">
                                            <span class="sliders"></span>
                                        </label>
                                    </div>
                                </div>
                                <!--end::Group-->
                                <!--begin::Group-->
                                <div class="form-group row" v-show="!es_usuario_empresarial">
                                    <span class="col-form-label col-3 text-lg-right font-size-lg">Perfiles Verificados</span>
                                    <div class="col-9 d-flex align-items-end">
                                        <label class="switchs">
                                            <input v-model="perfil_verificado" type="checkbox" checked="checked" name="select">
                                            <span class="sliders"></span>
                                        </label>
                                    </div>
                                </div>
                                <!--end::Group-->

                                <!--begin::Group-->
                                <div class="form-group row">
                                    <span class="col-form-label col-3 text-lg-right font-size-lg">Conectar Sitio Web</span>
                                    <div class="col-9 d-flex align-items-end">
                                        <label class="switchs">
                                            <input v-model="habilitar_perfil_publico" type="checkbox" checked="checked" name="select" :disabled="habilitar_seccion_sitio_web ==0">
                                            <span class="sliders"></span>
                                        </label>
                                    </div>
                                </div>
                                <!--end::Group-->

                                <!--begin::Group-->
                                <div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Habilitar Sitio Web</span>
									<div class="col-9 d-flex align-items-end">
										<label class="switchs">
											<input v-model="habilitar_seccion_sitio_web" type="checkbox" checked="checked" name="select">
											<span class="sliders"></span>
										</label>
									</div>
								</div>
                                <!--end::Group-->

                                <!--begin::Group-->
                                <!-- <div class="form-group row">
									<span class="col-form-label col-3 text-lg-right font-size-lg">Tipo de mosaico</span>
									<div class="col-9">
										<div class="row">
											<div class="col-6">
												<select name="" id="" class="form-control">
													<option value="">Selecciona el tipo</option>
												</select>
											</div>
											<div class="col-6 d-flex align-items-center">
												<span class="mr-3"><i class="fas fa-trash" style="color: #f8969b;"></i></span>
												<span><i class="fa fa-calendar" style="color: #65aefd;"></i></span>
											</div>
										</div>
									</div>
								</div> -->
                                <!--end::Group-->
                                <!--begin::Group-->
                                <!-- <div class="form-group row">
									<div class="col-3 text-lg-right font-size-lg d-flex justify-content-end">
										<button class="btn btn-primary">
											<i class="fas fa-plus"></i>Agregar
										</button>
									</div>
								</div> -->
                                <!--end::Group-->

                                <div>
                                    <div v-for="(mosaico,idx) in mosaicos" class="pt-5" style="border-bottom: 2px dashed rgb(204, 204, 204);" :class="[{ 'mosaico-oculto': mosaico.OCULTO !== '0' }]">
                                        <div class="form-group row">
                                            <label class="col-form-label col-3 text-lg-right text-left">Tipo de mosaico</label>
                                            <div class="col-6">
                                                <select class="form-select col-form-label text-left" v-model="mosaico.TIPO">
                                                    <option value="">Selecciona el tipo</option>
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
                                            <label class="col-form-label col-3 text-lg-right">Texto</label>
                                            <div class="col-9">
                                                <textarea class="form-control" v-model="mosaico.TEXTO" rows="3" placeholder="Tu texto aquí"></textarea>
                                            </div>

                                            <label class="col-form-label col-3 text-lg-right" style="margin-top: 10px;">Autor</label>
                                            <div class="col-9" style="margin-top: 10px;">
                                                <input class="form-control" v-model="mosaico.TITULO" type="text" placeholder="Título">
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
                                                    <label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen" style="z-index: 1;" >
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
                                                        <input type="hidden" name="imagen_remove">
                                                    </label>

                                                    <span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                        <i class="fa fa-times icon-xs text-muted"></i>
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
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
                                                        <input type="hidden" name="imagen_remove">
                                                    </label>

                                                    <span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                        <i class="fa fa-times icon-xs text-muted"></i>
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
                                                            <i class="fa fa-pen icon-sm text-muted"></i>
                                                            <input type="file" accept=".png, .jpg, .jpeg" @change="fileUpload($event, idx, imgIdx)" style="display:none;">
                                                        </label>
                                                        <span @click="eliminar_imagenCarrusel(idx, imgIdx)"
                                                            class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" style="z-index: 1;">
                                                            <i class="fa fa-times icon-xs text-muted"></i>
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
                                            <label class="col-form-label col-3 text-left">Red social 1</label>
                                            <div class="col-3">
                                                <select class="form-select" v-model="mosaico.redsocial1">
                                                    <option value="">Red social</option>
                                                    <option v-for="red in redes_sociales">{{red.NOMBRE}}</option>
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <input v-model="mosaico.link1" @blur="this.event.target.value = validar_prefijo_url_mosaicos(this.event.target.value, idx, 'redsocial1')" class="form-control" type="text" placeholder="Link de tu red social">
                                            </div>

                                            <label class="col-form-label col-3 text-left" style="margin-top: 10px;">Red social 2</label>
                                            <div class="col-3" style="margin-top: 10px;">
                                                <select class="form-select" v-model="mosaico.redsocial2">
                                                    <option value="">Red social</option>
                                                    <option v-for="red in redes_sociales">{{red.NOMBRE}}</option>
                                                </select>
                                            </div>
                                            <div class="col-6" style="margin-top: 10px;">
                                                <input v-model="mosaico.link2" @blur="this.event.target.value = validar_prefijo_url_mosaicos(this.event.target.value, idx, 'redsocial2')" class="form-control" type="text" placeholder="Link de tu red social">
                                            </div>

                                            <label class="col-form-label col-3 text-left" style="margin-top: 10px;">Red social 3</label>
                                            <div class="col-3" style="margin-top: 10px;">
                                                <select class="form-select" v-model="mosaico.redsocial3">
                                                    <option value="">Red social</option>
                                                    <option v-for="red in redes_sociales">{{red.NOMBRE}}</option>
                                                </select>
                                            </div>
                                            <div class="col-6" style="margin-top: 10px;">
                                                <input v-model="mosaico.link3" @blur="this.event.target.value = validar_prefijo_url_mosaicos(this.event.target.value, idx, 'redsocial3')" class="form-control" type="text" placeholder="Link de tu red social">
                                            </div>
                                        </div>
                                        <div class="form-group row" v-if="mosaico.TIPO === 'pdf'">
                                            <label class="col-form-label col-3 text-lg-right text-left">Archivo PDF</label>
                                            <div class="col-6">
                                                <div class="custom-file">
                                                    <input @change="mosaicoRutaActualizar($event, mosaico)" type="file" accept="application/pdf" class="custom-file-input custom-file-pdf" :id="'pdfFile' + idx" />
                                                    <label class="custom-file-label" :for="'pdfFile' + idx">{{mosaicoRutaArchivo(mosaico)}}</label>
                                                </div>
                                                <span v-if="mosaico.LINK" class="text-muted">
                                                    <a :href="getPdfEnlace(mosaico)" target="_blank">Ver archivo guardado</a>
                                                </span>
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
                                                    <label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow cambiar-foto" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen" style="z-index: 1;">
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
                                                        <input type="hidden" name="imagen_remove">
                                                    </label>

                                                    <span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                        <i class="fa fa-times icon-xs text-muted"></i>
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
                                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                                        <input type="file" :name="'mosaico'+idx" accept=".png, .jpg, .jpeg" @change="cambiarimagen($event,idx)">
                                                        <input type="hidden" name="imagen_remove">
                                                    </label>

                                                    <span v-if="mosaico.IMAGEN_M != null" @click="eliminar_imagen(idx)" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow borrar-foto" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen" style="z-index: 1;">
                                                        <i class="fa fa-times icon-xs text-muted"></i>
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

                            </form>
                            <!--end::Form-->
                        </div>
                    </div>
                </div>
                <!--end::Form-->
            </div>
        </div>
        <!-- Additional tab panes would go here -->
    </div>
</div>
<!--end::Card-->
</div>
<!--end::Container-->
</div>
<!--end::Entry-->
</div>

<script src="../panel/empresa.js"></script>