<?php
echo "<script> var id = " . ($_REQUEST["id"] ? $_REQUEST["id"] : "null") . "; </script>"
    ?>

<style>
    .row {
        margin: 1.25rem 0 !important;
    }
</style>

<div class="content d-flex flex-lg-row flex-column" id="detallesUsuario" v-cloak style="height: 100%; padding:15px;">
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
                    Detalles de usuario
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar -->
            <div class="d-flex align-items-center">
                <!-- begin::Actions -->
                <a class="btn btn-sm mr-2" style="background-color:#0048C1; color:white; border-radius:5px;"
                    data-toggle="tooltip" data-placement="top" @click="btn_editar_usuario()">
                    Editar usuario
                </a>
                <!-- end::Actions -->
            </div>
            <!-- end::Toolbar -->
        </div>
    </div>

    <div class="d-flex flex-column-fluid col-3.1">
        <!--begin::Container-->
        <div class="container" style="padding:8px ;">
            <!--begin::Card-->
            <div class="card"
                style="margin: bottom 15px; table-layout: fixed; height:100%; width:100%; display: flex; flex-direction: column; overflow: hidden;">
                <!--begin::Card body-->
                <div class="">
                    <form class="form" id="kt_form">
                        <div class="tab-content">
                            <!--begin::Tab-->
                            <div class="tab-pane show active px-7" id="datos_del_usuario" role="tabpanel"
                                style="display: flex; flex-direction: column; height: 100%;">
                                <!--begin::Row-->
                                <div class="">
                                    <div class="flex-grow-1">
                                        <!--begin::Row-->
                                        <div class="row">
                                            <div class="">
                                                <h6 class="text-dark font-weight-bold mb-8">Datos generales:</h6>
                                            </div>
                                        </div>


                                        <div class="d-flex justify-content-center mb-6;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="90" height="90"
                                                viewBox="0 0 30 30">
                                                <path id="Path_1" data-name="Path 1"
                                                    d="M12,12A4,4,0,1,0,8,8,4,4,0,0,0,12,12Zm0,2c-2.67,0-8,1.34-8,4v2H20V18C20,15.34,14.67,14,12,14Z"
                                                    transform="translate(3 2)" />
                                                <g id="Ellipse_1" data-name="Ellipse 1" fill="none" stroke="#000"
                                                    stroke-width="1">
                                                    <circle cx="15" cy="15" r="15" stroke="none" />
                                                    <circle cx="15" cy="15" r="14.5" fill="none" />
                                                </g>
                                            </svg>
                                        </div>

                                        <!--end::Row-->
                                        <!--begin::Group-->
                                        <div class="form-group column d-flex justify-content-center">
                                            <!-- <label class="col-form-label col-12 text-lg-left font-weight-bold text-left ">Nombre:</label> -->
                                            <div class="col-10 text-center">
                                                <p class=" "
                                                    style="margin-bottom: 0px; font-size: 1.1rem; font-weight: bold;">
                                                    {{nombre}}</p>
                                            </div>
                                        </div>
                                        <!--end::Group-->
                                        <!--begin::Group-->
                                        <div class="form-group column d-flex justify-content-center">
                                            <!-- <label class="col-form-label col-12 text-lg-left  font-weight-bold  text-left">Fecha de nacimiento:</label> -->
                                            <div class="col-10 text-center">
                                                <div v-if="creditos < 30">
                                                    <p>Progreso para certificacion: {{creditos}}/30</p>
                                                    <div class="progress" id="progress_bar_certificacion"
                                                        role="progressbar" aria-valuenow="30" aria-valuemin="0"
                                                        aria-valuetext="25 percent" aria-valuemax="100"
                                                        style="height: 25px; border-radius: 20px">
                                                        <span class="progress-meter"
                                                            :style="{ width: porcentaje_barra, backgroundColor: '#0048C1'}">
                                                        </span>
                                                    </div>
                                                </div>
                                                <div v-else>
                                                    <p>Válido para certificarse <img class="pr-1"
                                                            src="<?= $ref_rel; ?>assets/images/badge.png"
                                                            alt="Icono"></img></p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group column d-flex justify-content-center">
                                            <div class="col-10 text-left d-flex align-items-center">
                                                <!-- Ícono -->
                                                <i class="fa fa-envelope"
                                                    style="color: #0048C1; font-size: 24px; margin-right: 10px;"></i>
                                                <div>
                                                    <strong>Correo:</strong>
                                                    <p class="mb-0">{{email}}</p>
                                                    <!-- mb-0 para eliminar el margen inferior -->
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group column d-flex justify-content-center">
                                            <div class="col-10 text-left d-flex align-items-center">
                                                <!-- Ícono -->
                                                <i class="fa fa-phone"
                                                    style="color: #0048C1; font-size: 24px; margin-right: 10px;"></i>
                                                <div>
                                                    <strong>Teléfono:</strong>
                                                    <p class="mb-0">{{telefono}}</p>
                                                    <!-- mb-0 para eliminar el margen inferior -->
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group column d-flex justify-content-center ">
                                            <div class="col-10 text-left d-flex align-items-center">
                                                <!-- Ícono -->
                                                <i class="fa fa-calendar"
                                                    style="color: #0048C1; font-size: 24px; margin-right: 10px;"></i>
                                                <div>
                                                    <strong>Cumpleaños:</strong>
                                                    <p class="mb-0">{{birthdate}}</p>
                                                    <!-- mb-0 para eliminar el margen inferior -->
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group column d-flex justify-content-center"
                                            style="margin-top: 50px">
                                            <div class="text-center">
                                                <a :href="`./?view=webinars-usuarios-estado-cuenta&menu=webinars-usuarios-estado-cuenta&id=${usuario_id}`"
                                                    type="button" class="btn mb-5 boton-pequeno-redondo"
                                                    style="width: 220px; height: 40px; border-radius: 10px; cursor: pointer; display: flex; justify-content: center; align-items: center; background-color: #E3E4F6; color: #0048C1;">
                                                    Estado de cuenta
                                                </a>
                                                <a @click="recuperarContrasena()" type="button" class="btn btn-peq"
                                                    style="width: 220px; height: 40px; border-radius: 10px; cursor: pointer; display: flex; justify-content: center; background-color: #E3E4F6; color: #0048C1; align-items: center;">
                                                    Recuperar contraseña
                                                </a>
                                            </div>
                                        </div>
                                        <!-- <p>{{ usuario_id}}</p> -->
                                        <!--end::Group-->
                                    </div>
                                </div>
                            </div>
                            <!--end::Row-->
                        </div>
                        <!--end::Tab-->
                </div>
                </form>
            </div>
            <!--begin::Card body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Container-->

    <div class="d-flex flex-column-fluid col-9" style="width: 100%; padding:10px;">
        <!--begin::Container-->
        <div class="container" v-cloak style="width: 100%; padding:0px; margin-top: 0; padding-top: 0;">
            <!--begin::Card-->
            <div id="detallesUsuario" v-cloak>
                <!-- Dropdown de Webinars fijo en la parte superior -->
                <div class="d-flex align-items-start">

                    <div class="dropdown-fixed" style="margin-bottom: 15px;">
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownWebinars"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color:#E3E4F6; color:#0048C1; border: none; padding: 5px 15px; font-size: 14px; border-radius: 5px; cursor: pointer; transition: background-color 0.3s">
                                Webinars
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownWebinars">
                                <a class="dropdown-item" href="#"
                                    onclick="document.getElementById('dropdownWebinars').innerText = 'Webinars';"
                                    @click=" dropdown = 'webinars'; showTab('div-saldos')">Webinars</a>
                                <a class="dropdown-item" href="#"
                                    onclick="document.getElementById('dropdownWebinars').innerText = 'Cursos en Linea';"
                                    @click="dropdown = 'cursos'; showTab('div-pagos')">Cursos en linea</a>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between w-100">
                        <!-- Contenedor del total de usuarios (izquierda) -->
                        <div id="custom-total-container">
                            <h5 id="total-usuarios" class="text-dark-50 font-weight-bold ml-3"></h5>
                        </div>

                        <!-- Barra de búsqueda (derecha) -->
                        <div style="width: 245px;">
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control form-control-sm border-secondary"
                                    id="custom-search-input" placeholder="Buscar..." style="border-radius: 4px;">
                                <div class="input-group-append">
                                    <span class="input-group-text" style="background-color: #0048C1;">
                                        <i class="la la-search text-white"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-custom"
                    style="height:100%; table-layout: fixed; width: 100%; display: flex; flex-direction: column; justify-content: space-between;">
                    <!--begin::Card header-->
                    <div class="card-header pt-md-10 px-md-15" v-if="dropdown === 'webinars'">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab-saldos" @click="showTab('div-saldos')">Saldos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-webinars" @click="showTab('div-webinars')">Webinars</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-tareasweb" @click="showTab('div-tareasweb')">Tareas</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-header pt-md-10 px-md-15" v-if="dropdown === 'cursos'">
                        <ul class="nav nav-tabs">
                            <li class="nav-item">
                                <a class="nav-link" id="tab-pagos" @click="showTab('div-pagos')">Pagos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-cursos" @click="showTab('div-cursos')">Cursos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-tareas" @click="showTab('div-tareas')">Tareas</a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px; display: block;" id="div-saldos">
                        <!--begin: Datatable-->
                        <div style="overflow-x:auto; overflow-y:auto; max-height:550px;">
                            <table
                                class="table table-separate table-hover table-head-custom table-checkable display nowrap space"
                                id="datatable-saldos" style="width: auto; min-width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="text-left">ID</th>
                                        <th class="text-left">Saldo</th>
                                        <th class="text-left">Status</th>
                                        <th class="text-left">Curso</th> <!-- cursos en línea y webinars -->
                                        <th class="text-left">Fecha Actualizacion</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <!--end: Datatable-->
                    </div>

                    <div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px; display:none;"
                        id="div-webinars">
                        <!--begin: Datatable-->
                        <div style="overflow-x: auto; overflow-y: auto; width: 100%;">
                            <table
                                class="table table-separate table-hover table-head-custom table-checkable display nowrap space"
                                id="datatable-webinars" width="100%;">
                                <thead>
                                    <tr>
                                        <th class="text-left">ID</th>
                                        <th class="text-left">Nombre</th>
                                        <th class="text-left">Descripcion</th>
                                        <th class="text-left">Fecha de inicio</th>
                                        <th class="text-left">Fecha de fin</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <!--end: Datatable-->
                    </div>
                    <div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px; display:none;"
                        id="div-tareasweb">
                        <!--begin: Datatable-->
                        <div style="overflow-x: auto; overflow-y: auto; max-height: 550px;">
                            <table
                                class="table table-separate table-hover table-head-custom table-checkable display nowrap space"
                                id="datatable-tareasweb" width="100%;">
                                <thead>
                                    <tr>
                                        <th class="text-left">Tarea</th>
                                        <th class="text-left">Descripcion</th>
                                        <th class="text-left">Clase</th>
                                        <th class="text-left">Fecha de Entrega</th>
                                        <th class="text-left">Calificación</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <!--end: Datatable-->
                    </div>

                    <div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px; display:none;" id="div-pagos">
                        <!--begin: Datatable-->
                        <div style="overflow-x: auto; overflow-y: auto; max-height: 550px;">
                            <table
                                class="table table-separate table-hover table-head-custom table-checkable display nowrap space"
                                id="datatable-pagos" width="100%;">
                                <thead>
                                    <tr>
                                        <th class="text-left">ID</th>
                                        <th class="text-left">Total</th>
                                        <th class="text-left">Tipo de pago</th>
                                        <th class="text-left">Status</th>
                                        <th class="text-left">Curso</th> <!-- cursos en línea y webinars -->
                                        <th class="text-center">Fecha</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <!--end: Datatable-->
                    </div>

                    <div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px; display:none;" id="div-cursos">
                        <!--begin: Datatable-->
                        <div style="overflow-x: auto; overflow-y: auto; max-height: 550px;">
                            <table
                                class="table table-separate table-hover table-head-custom table-checkable display nowrap space"
                                id="datatable-cursos" width="100%;">
                                <thead>
                                    <tr>
                                        <th class="text-left">ID</th>
                                        <th class="text-left">Nombre</th>
                                        <!-- <th class="text-center">Resumen</th> -->
                                        <th class="text-center">Fecha</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-left">Acciones</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <!--end: Datatable-->
                    </div>

                    <div class="card-body pt-md-10 px-md-15" style="width: 100%; padding: 0px; display:none;" id="div-tareas">
                        <!-- begin:: Datatable -->
                        <div style="overflow-x: auto; overflow-y: auto; max-height: 550px;">
                            <table
                                class="table table-separate table-hover table-head-custom table-checkable display nowrap space"
                                id="datatable-tareas" width="100%;">
                                <thead>
                                    <tr>
                                        <th class="text-left">ID</th>
                                        <th class="text-left">Clase</th>
                                        <th class="text-left">Módulo</th>
                                        <th class="text-left">Curso</th>
                                        <th class="text-left">Fecha</th>
                                        <th class="text-left">Documento</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <!-- end:: Datatable -->
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>

        <div class="modal fade" id="modal-editar-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-usuario-label" aria-hidden="true">
            <div class="modal-dialog modal-md" role="dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Editar usuario</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <h4 aria-hidden="true">X</h4>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group row">
                            <i class="fa fa-user" style="color: black; position: absolute; margin-top: 12px;"></i>
                            <label class="col-4 col-form-label" style="padding-left: 25px;">Nombre:</label>
                            <div class="col-7">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="nombre-usuario" v-model="edit_nombre">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <i class="fa fa-user" style="color: black; position: absolute; margin-top: 12px;"></i>
                            <label class="col-4 col-form-label" style="padding-left: 25px;">Apellido:</label>
                            <div class="col-7">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="apellido-usuario"
                                        v-model="edit_apellido">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <i class="fa fa-envelope" style="color: black; position: absolute; margin-top: 12px;"></i>
                            <label class="col-4 col-form-label" style="padding-left: 25px;">Correo:</label>
                            <div class="col-7">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="correo-usuario" v-model="edit_email">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <i class="fa fa-phone" style="color: black; position: absolute; margin-top: 12px;"></i>
                            <label class="col-4 col-form-label" style="padding-left: 25px;">Teléfono:</label>
                            <div class="col-7">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="telefono-usuario"
                                        v-model="edit_telefono">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <i class="fa fa-calendar" style="color: black; position: absolute; margin-top: 12px;"></i>
                            <label class="col-4 col-form-label" style="padding-left: 25px;">Fecha de nacimiento:</label>
                            <div class="col-7">
                                <div class="input-group">
                                    <input type="date" class="form-control" id="birthdate-usuario"
                                        v-model="edit_birthdate">
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <i class="fa fa-star" style="color: black; position: absolute; margin-top: 12px;"></i>
                            <label class="col-4 col-form-label" style="padding-left: 25px;">Créditos extra:</label>
                            <div class="col-7">
                                <div class="input-group">
                                    <input type="number" class="form-control" min="0" id="creditos-extra"
                                        v-model="creditos_extra">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn grey btn-secondary" data-dismiss="modal"
                            @click="getDetallesUsuario()">Cancelar</button>
                        <button type="button" class="btn btn-primary" @click="editarUsuario()">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>