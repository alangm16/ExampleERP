<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
    <div v-cloak>
        <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                <!--begin::Details-->
                <div class="d-flex align-items-center flex-wrap mr-2">
                    <!--begin::Title-->
                    <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                        <i class="far fa-caret-square-left"></i>
                    </a>
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                        Actualizar cuestionario
                    </h5>
                    <!--end::Title-->
                    <!--begin::Separator-->
                    <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                    <!--end::Separator-->
                    <!--begin::Search Form-->
                    <div class="d-flex align-items-center" id="kt_subheader_search">
                        <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">cuestionarios</span>
                    </div>
                    <!--end::Search Form-->
                </div>
                <!--end::Details-->
                <!--begin::Toolbar-->
                <div class="d-flex align-items-center">
                    <!--begin::Actions-->
                    <!--begin::Dropdown-->
                    <div class="dropdown dropdown-inline ml-2">
                        <!-- <span v-if="">
                            <button @click="abrir_modal()" type="button" id="subir-imagen" class="btn btn-primary font-weight-bold btn-sm agregar-usuario" data-toggle="tooltip" data-placement="top" data-original-title="Guardar">
                                Subir Img
                            </button>
                        </span> -->
                        <!--<span v-if="">
                            <button @click="abrir_modal()" type="button" id="subir-imagen" class="btn btn-primary font-weight-bold btn-sm agregar-usuario" data-toggle="tooltip" data-placement="top" data-original-title="Guardar">
                                Subir Img
                            </button>
                        </span>-->
                    </div>

                    <div class="dropdown dropdown-inline ml-2">
                        <span>
                            <button type="button" class="btn btn-primary font-weight-bold btn-sm agregar-usuario" disabled data-toggle="tooltip" data-placement="top" data-original-title="Cancelar">
                                Regresar
                            </button>
                        </span>
                    </div>

                    <!--end::Dropdown-->
                    <!--end::Actions-->
                </div>
                <!--end::Toolbar-->

            </div>
        </div>
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Card header-->
                    <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <!--begin::Item-->
                                <li class="nav-item mr-3">
                                    <a class="nav-link" href="?view=leproyectos-editar-proyecto&menu=leproyectos-proyectos&id=<?php echo $_REQUEST['id_proyecto'] ?>">
                                        <span class="nav-icon">
                                            <i class="far fa-id-card"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Datos Generales</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3">
                                    <a class="nav-link" v-bind:href="'?view=leproyectos-formatos-proyecto&menu=leproyectos-proyectos&id=<?php echo $_REQUEST['id_proyecto'] ?>'">
                                        <span class="nav-icon">
                                            <i class="fas fa-clipboard-list"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Formatos</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" href="#">
                                        <span class="nav-icon">
                                            <i class="fas fa-clipboard-list"></i>
                                        </span>
                                        <span class="nav-text font-size-lg">Editar cuestionarios</span>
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
                        <div v-for="(seccion,index) in vista_secciones">
                            <template v-if="seccion.NOMBRE === 'ORGANIGRAMA DE LA UNIDAD INTERNA DE PROTECCIÓN CIVIL'">
                                <div class="row" v-bind:style="seccion.STYLE">
                                    <div class="col-lg-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="text-center">
                                                    <h4>{{seccion.NOMBRE}}</h4>
                                                </div>
                                            </div>
                                            <div style="padding: 20px;" class="d-flex flex-column justify-content-center align-items-center">
                                                <div class="col-12 d-flex mb-3" v-for="org in organigrama">
                                                    <label class="col-2" for="exampleInputEmail1">{{org.CARGO_ORGANIGRAMA}}</label>
                                                    <input type="text" class="form-control mr-3" placeholder="Nombre(s)" v-model="org.NOMBRE_PERSONAL">
                                                    <input type="text" class="form-control mr-3" placeholder="Apellidos" v-model="org.APELLIDOS">
                                                    <input type="text" class="form-control mr-3" placeholder="E-mail" v-model="org.EMAIL">
                                                    <input type="text" class="form-control mr-3" placeholder="Teléfono" v-model="org.TELEFONO">
                                                </div>
                                                <div v-for="(item, index) in items" :key="index" class="d-flex mb-3">
                                                    <input type="text" class="form-control mr-3" placeholder="Puesto en la empresa" v-model="item.cargo_nuevo">
                                                    <input type="text" class="form-control mr-3" placeholder="Nombre(s)" v-model="item.personal_nuevo">
                                                    <input type="text" class="form-control mr-3" placeholder="Apellidos" v-model="item.apellidos">
                                                    <input type="text" class="form-control mr-3" placeholder="E-mail" v-model="item.email">
                                                    <input type="text" class="form-control mr-3" placeholder="Teléfono" v-model="item.telefono">
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <!-- boton agregar fila -->
                                                        <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Agregar fila" data-placement="top" data-original-title="Agregar fila">
                                                            <a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="agregar_cargo()">
                                                                <i class="ki ki-plus icon-xs"></i>
                                                            </a>
                                                        </div>
                                                        <!-- boton eliminar fila -->
                                                        <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Eliminar fila" data-placement="top" data-original-title="Eliminar fila">
                                                            <button class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="borrar_cargo()">
                                                                <i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <!-- <template v-else-if="seccion.NOMBRE === 'RELACIÓN DE PERSONAL CAPACITADO'">
                                <div class="row" v-bind:style="seccion.STYLE">
                                    <div class="col-lg-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="text-center">
                                                    <h4>{{seccion.NOMBRE}}</h4>
                                                </div>
                                            </div>
                                            <div style="padding: 20px;" class="d-flex flex-column justify-content-center align-items-center">
                                                <div class="col-12 d-flex mb-3">
                                                    <strong class="col-2">Nombre(s)</strong>
                                                    <strong class="col-2">Puesto UIPC</strong>
                                                    <strong class="col-2">Manejo de extintores</strong>
                                                    <strong class="col-2">Primeros Auxilios</strong>
                                                    <strong class="col-2">Evacuacion y resguardo</strong>
                                                    <strong class="col-2">Busqueda y rescate</strong>

                                                </div>
                                                <div class="col-12 d-flex mb-3" v-for="org in organigrama">
                                                    <input type="text" class="form-control mr-3" placeholder="Nombre(s)" v-model="org.NOMBRE_PERSONAL" disabled>
                                                    <input type="text" class="form-control mr-3" placeholder="Puesto UIPC" v-model="org.CARGO_ORGANIGRAMA" disabled>
                                                    <input type="date" class="form-control mr-3" placeholder="Manejo de extintores curso del proveedor" v-model="org.MANEJO_EXTINTORES">
                                                    <input type="date" class="form-control mr-3" placeholder="Primeros Auxilios" v-model="org.PRIMEROS_AUXILIOS">
                                                    <input type="date" class="form-control mr-3" placeholder="Evacuacion y resguardo" v-model="org.EVACUACION_RESGUARDO">
                                                    <input type="date" class="form-control mr-3" placeholder="Busqueda y rescate" v-model="org.BUSQUEDA_RESCATE">
                                                </div>
                                                <div v-for="(item, index) in items" :key="index" class="d-flex mb-3 col-12">
                                                    <input type="text" class="form-control mr-3" placeholder="Nombre(s)">
                                                    <input type="text" class="form-control mr-3" placeholder="Puesto UIPC">
                                                    <input type="date" class="form-control mr-3" placeholder="Manejo de extintores curso del proveedor">
                                                    <input type="date" class="form-control mr-3" placeholder="Primeros Auxilios">
                                                    <input type="date" class="form-control mr-3" placeholder="Evacuacion y resguardo">
                                                    <input type="date" class="form-control mr-3" placeholder="Busqueda y rescate">
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">                                                    
                                                        <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Agregar fila" data-placement="top" data-original-title="Agregar fila">
                                                            <a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="agregar_cargo()">
                                                                <i class="ki ki-plus icon-xs"></i>
                                                            </a>
                                                        </div>                                                        
                                                        <div class="dropdown dropdown-inline" data-toggle="tooltip" title="Eliminar fila" data-placement="top" data-original-title="Eliminar fila">
                                                            <button class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="borrar_cargo()">
                                                                <i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template> -->
                            <template v-else>
                                <div class="row" :id="'vista'+index" v-bind:style="seccion.STYLE">
                                    <div class="col-lg-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="text-center">
                                                    <h4>{{seccion.NOMBRE}}</h4>
                                                    <ul class="list-group list-group-flush">
                                                        <li class="list-group-item" v-for="(categorias,i) in seccion.CATEGORIAS">
                                                            <div class="container">
                                                                <div class="row">
                                                                    <div class="col-12 d-flex justify-content-between align-items-center">
                                                                        <p class="h6"><strong>{{categorias}}</strong></p>
                                                                        <button @click="abrir_modal(seccion.PREGUNTAS[i])" v-if="categorias == 'EVIDENCIA'" type="button" id="subir-imagen" class="btn btn-primary font-weight-bold btn-sm agregar-usuario" data-toggle="tooltip" data-placement="top" data-original-title="Guardar">
                                                                            Subir Img
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group">
                                                                    <div class="row text-right">
                                                                        <div :class="{'col-6' : preguntas.TIPO === 'Imagen', 'col-4' : preguntas.TIPO !== 'Imagen'}" v-for="(preguntas, j) in seccion.PREGUNTAS[i]">
                                                                            <label class="col-form-label" style="text-align: left; display: flex;">{{preguntas.PREGUNTA}}</label>
                                                                            <div v-if="preguntas.TIPO == 'checkbox'">
                                                                                <input type="checkbox" class="required form-control" v-model="preguntas.RESPUESTA">
                                                                            </div>
                                                                            <div v-else-if = "preguntas.TIPO == 'Disabled'">
                                                                            </div>
                                                                            <div v-else-if = "preguntas.TIPO == 'Textarea'">
                                                                                <textarea class="required form-control" v-model="preguntas.RESPUESTA" placeholder="Ingresa el texto" style="resize: vertical; width: 500px;min-height: 80px; max-height: 150px;"></textarea>
                                                                            </div>
                                                                            <div v-else-if = "preguntas.TIPO == 'Date'">
                                                                                <input type="date" value="2023-01-01" class="required form-control" v-model="preguntas.RESPUESTA">
                                                                            </div>
                                                                            <div v-else-if = "preguntas.TIPO == 'Imagen'" class="image-container mb-12" :style="{ display: 'flex', justifyContent: 'center', alignItems: 'center' }">
                                                                                <!-- <img v-if="preguntas.RESPUESTA" :src="base + preguntas.RESPUESTA" alt="" class="mw-100" style="height: 200px; object-fit: contain;"> -->
                                                                                <div class="overlay" v-if="preguntas.RESPUESTA">
                                                                                    <div class="overlay-wrapper rounded bg-light text-center">
                                                                                        <img :src="base + preguntas.RESPUESTA" alt="" class="mw-100" style="height: 200px;  object-fit: contain;">
                                                                                    </div>
                                                                                    <div class="overlay-layer">
                                                                                        <a v-on:click="borrar_foto(seccion.PREGUNTAS[i], j)" href="#" class="btn font-weight-bolder btn-sm btn-light-danger" style="margin: 10px;"><i class="fas fa-trash"></i></a>
                                                                                    </div>
                                                                                </div>
                                                                                <img v-else src="assets/media/clever/no-image.png" alt="" class="mw-100" style="height: 200px; object-fit: contain;">
                                                                            </div>        
                                                                            <div v-else>
                                                                                <input type="text" class="required form-control" v-model="preguntas.RESPUESTA">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div v-if="seccion.TIPO =='multiple' && index == seccion.PREGUNTAS[i].length-1">
                                                                    <!-- BUTTON PARA AGREGAR  -->
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <button type="button" class="btn btn-primary" @click="agregarPregunta()">Agregar</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="card-footer d-flex justify-content-around" v-if="actas != true">
                        <!-- <a href="#" class="btn btn-success font-weight-bold" @click="saveConstitutiveAct()"><i class="la la-save"></i>Guardar</a> -->
                            <a href="#" class="btn btn-primary font-weight-bold " @click="restar_index()" v-if="index!=0"><i class="la la-arrow-left"></i>Regresar</a>

                            <a href="#" class="btn btn-primary font-weight-bold disabled" v-else><i class="la la-arrow-left"></i>Regresar</a>
                            <a href="#" class="btn btn-success font-weight-bold" @click="guardar_respuestas()"><i class="la la-save"></i>Guardar</a>

                            <a href="#" class="btn btn-primary font-weight-bold" @click="sumar_index()" v-if="index!=vista_secciones.length-1">Siguiente <i class="la la-arrow-right"></i></a>
                            <a href="#" class="btn btn-primary font-weight-bold disabled" v-else>Siguiente <i class="la la-arrow-right"></i></a>
                        </div>
                        <div class="text-justify" v-if="actas == true">
                            <div class="card-body">
                                    <h4 class="card-title" v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '1' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 1">1.1 ACTA CONSTITUTIVA de la UIPC</h4>
                                    <h4 class="card-title" v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '2' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 2">1.1.1 ACTA CONSTITUTIVA de la UIPC (con brigada multifuncional)</h4>
                                <!--   <h6 class="card-subtitle">Crear Acta</h6> -->
                                    <form id="form-acta" class="form p-t-20 mt-4 ml-5 mr-5">
                                        <h5 style="text-align: justify;">
                                            En la ciudad de {{cliente.MUNICIPIO}} siendo el dia {{dia}} del mes de {{mes}} del año {{year}} donde se encuentran las instalaciones de {{cliente.NOMBRE}}, los CC.:
                                        </h5>
                                        <br>
                                        <!-- text area -->
                                        <div class="col-12">
                                            <textarea
                                                class="form-control"
                                                id="exampleTextarea1"
                                                rows="8"
                                                v-model="acta.CC"
                                                @input="bloqueo_auto_cc = false"
                                            ></textarea>
                                            </div>

                                        <br>
                                        <h5 style="text-align: justify;">
                                            con objeto de constituir formalmente la Unidad Interna de Protección Civil de conformidad con el siguiente fundamento legal:
                                            Con fundamento en la Ley General de Protección Civil y su reglamento, la Ley de Protección Civil y
                                            Gestión Integral de Riesgos del Estado de Baja California y su reglamento, el Sistema Nacional de
                                            Protección Civil, el Programa Nacional de Protección Civil vigente;
                                        </h5>   
                                        <br>                 
                                        <div class="col-12">
                                            <input type="text" class="form-control" v-model="acta.VIGENTE">
                                        </div>
                                        <br>
                                        <h5 style="text-align: justify;">
                                            ,constituye la Unidad Interna de Protección Civil del Inmueble.
                                            La Unidad Interna de Protección Civil del inmueble es el órgano operativo para prevenir y enfrentar
                                            emergencias que pudieran presentarse en el inmueble de referencia y tiene:
                                            <br>
                                            La responsabilidad de desarrollar y dirigir las acciones de Protección Civil, en la elaboración,
                                            implementación, coordinación y operación del Programa Interno y sus correspondientes
                                            subprogramas de prevención, auxilio y recuperación con el objeto de prevenir o mitigar los daños
                                            que puedan ocasionar los siniestros en su personal, o público asistente, patrimonio y/o entorno
                                            dentro de sus instalaciones.
                                            <br> <br>
                                            La Unidad Interna de Protección Civil queda integrada por las siguientes personas:
                                        </h5>
                                            <br>
                                        <div v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '1' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 1">
                                            <div v-if="'RESPONSABLE' in activos">
                                                <div class="col-4">
                                                    <label for="responsable">Responsable del Inmueble, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.RESPONSABLE">
                                                </div>
                                            </div>
                                            <div v-if="'R_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="r_suplente">Suplente del Responsable del Inmueble, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.R_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'COORDINADOR' in activos">
                                                <div class="col-4">
                                                    <label for="coordinador">Coordinador Operativo, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.COORDINADOR">
                                                </div>
                                            </div>
                                            <div v-if="'C_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="c_suplente">Suplente del Coordinador Operativo, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.C_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_EDIFICIO' in activos">
                                                <div class="col-4">
                                                    <label for="jefe_edificio">Jefe de Edificio (cuando aplique), el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_EDIFICIO">
                                                </div>
                                            </div>
                                            <div v-if="'J_E_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="j_e_suplente">Suplente del Jefe de Edificio (cuando aplique), el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_E_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_PISO' in activos">
                                                <div class="col-4">
                                                    <label for="jefe_piso">Jefe de Piso (cuando aplique), el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_PISO">
                                                </div>
                                            </div>
                                            <div v-if="'J_P_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="j_p_suplente">Suplente del Jefe de Piso (cuando aplique), el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_P_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_AUXILIOS' in activos">
                                                <div class="col-4">
                                                    <label>Jefe de la Brigada de Primeros Auxilios, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_AUXILIOS">
                                                </div>
                                            </div>
                                            <div v-if="'J_A_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label>Suplente del Jefe de Brigada de Primeros Auxilios, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_A_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_PREVENCION' in activos">
                                                <div class="col-4">
                                                    <label>Jefe de la Brigada de Prevención de Incendios, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_PREVENCION">
                                                </div>
                                            </div>
                                            <div v-if="'PREVENCION_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label>Suplente del Jefe de la Brigada de Prevención de Incendios, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.PREVENCION_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_EVACUACION' in activos">
                                                <div class="col-4">
                                                    <label>Jefe de la Brigada de Evacuación, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_EVACUACION">
                                                </div>
                                            </div>
                                            <div v-if="'EVACUACION_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label>Suplente del Jefe de la Brigada de Evacuación, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.EVACUACION_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_BUSQUEDA' in activos">
                                                <div class="col-4">
                                                    <label>Jefe de la Brigada de Búsqueda y Rescate, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_BUSQUEDA">
                                                </div>
                                            </div>
                                            <div v-if="'J_B_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label>Suplente del Jefe de la Brigada de Búsqueda y Rescate, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_B_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_MULTI' in activos">
                                                <div class="col-4">
                                                    <label for="jefe_multi">Jefe de la Brigada Multifuncional, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_MULTI">
                                                </div>
                                            </div>
                                            <div v-if="'J_M_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="j_m_suplente">Suplente del Jefe de Brigada Multifuncional, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_M_SUPLENTE">
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="proyecto.ID_TIPO_ACTA_CONSTITUTIVA == '2' || proyecto.ID_TIPO_ACTA_CONSTITUTIVA == 2">
                                            <div v-if="'RESPONSABLE' in activos">
                                                <div class="col-4">
                                                    <label for="responsable">Responsable del Inmueble, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.RESPONSABLE">
                                                </div>
                                            </div>
                                            <div v-if="'R_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="r_suplente">Suplente del Responsable del Inmueble, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.R_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'COORDINADOR' in activos">
                                                <div class="col-4">
                                                    <label for="coordinador">Coordinador Operativo, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.COORDINADOR">
                                                </div>
                                            </div>
                                            <div v-if="'C_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="c_suplente">Suplente del Coordinador Operativo, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.C_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_EDIFICIO' in activos">
                                                <div class="col-4">
                                                    <label for="jefe_edificio">Jefe de Edificio (cuando aplique), el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_EDIFICIO">
                                                </div>
                                            </div>
                                            <div v-if="'J_E_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="j_e_suplente">Suplente del Jefe de Edificio (cuando aplique), el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_E_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_PISO' in activos">
                                                <div class="col-4">
                                                    <label for="jefe_piso">Jefe de Piso (cuando aplique), el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_PISO">
                                                </div>
                                            </div>
                                            <div v-if="'J_P_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="j_p_suplente">Suplente del Jefe de Piso (cuando aplique), el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_P_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_AUXILIOS' in activos">
                                                <div class="col-4">
                                                    <label>Jefe de la Brigada de Primeros Auxilios, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_AUXILIOS">
                                                </div>
                                            </div>
                                            <div v-if="'J_A_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label>Suplente del Jefe de Brigada de Primeros Auxilios, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_A_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_PREVENCION' in activos">
                                                <div class="col-4">
                                                    <label>Jefe de la Brigada de Prevención de Incendios, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_PREVENCION">
                                                </div>
                                            </div>
                                            <div v-if="'PREVENCION_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label>Suplente del Jefe de la Brigada de Prevención de Incendios, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.PREVENCION_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_EVACUACION' in activos">
                                                <div class="col-4">
                                                    <label>Jefe de la Brigada de Evacuación, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_EVACUACION">
                                                </div>
                                            </div>
                                            <div v-if="'EVACUACION_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label>Suplente del Jefe de la Brigada de Evacuación, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.EVACUACION_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_BUSQUEDA' in activos">
                                                <div class="col-4">
                                                    <label>Jefe de la Brigada de Búsqueda y Rescate, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_BUSQUEDA">
                                                </div>
                                            </div>
                                            <div v-if="'J_B_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label>Suplente del Jefe de la Brigada de Búsqueda y Rescate, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_B_SUPLENTE">
                                                </div>
                                            </div>
                                            <div v-if="'JEFE_MULTI' in activos">
                                                <div class="col-4">
                                                    <label for="jefe_multi">Jefe de la Brigada Multifuncional, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.JEFE_MULTI">
                                                </div>
                                            </div>
                                            <div v-if="'J_M_SUPLENTE' in activos">
                                                <div class="col-4">
                                                    <label for="j_m_suplente">Suplente del Jefe de Brigada Multifuncional, el C</label>
                                                </div>
                                                <div class="col-4">
                                                    <input type="text" class="form-control" v-model="acta.J_M_SUPLENTE">
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <h5 style="text-align: justify;">
                                            De conformidad con los preceptos legales aplicables, el desempeño de estas comisiones no significa
                                            nuevo nombramiento o cambio de las condiciones de la relación laboral con el organismo, sin
                                            remuneración alguna. 
                                            <br> <br>
                                            La Unidad Interna de Protección Civil tendrá las atribuciones y funciones que se dictan en el
                                            contexto del presente documento.
                                            <br><br>
                                            Leída la presente acta firman los que en ella intervienen de conformidad para los fines y efectos
                                            legales que haya lugar, en la ciudad de {{cliente.MUNICIPIO}} siendo las {{hora}}
                                            horas del día {{dia}} del mes de {{mes}} de {{year}}.
                                        </h5>
                                    </form>
                                    <br>
                                    <!-- buttton de guaradado alineado a la derecha de color verde -->
                                    <div class="col-12" style="text-align: end;">
                                        <button class="btn btn-success"  @click="guardarActa()">Guardar</button>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>

                    </div>
                    <!--begin::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
    </div>
    <div class="modal fade text-left" id="modal-subir-fotos" tabindex="-1" role="dialog"  aria-modal="false">
		<div class="modal-dialog " role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" >Agregar fotos</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-md-12">
							<button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
							<div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
								<div class="dropzone-msg dz-message needsclick">
									<h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
									<span class="dropzone-msg-desc">Sube hasta {{cantidad_fotos}} archivos</span>
								</div>
							</div>
						</div>
					</div>

				</div>
				<div class="modal-footer">
					<button type="button" id="refresh" class="btn grey btn-secondary" data-dismiss="modal">Aceptar</button>
				</div>
			</div>
		</div>
	</div>
</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>
<?= $_REQUEST['id_proyecto'] ? '<script>var id_proyecto = ' . $_REQUEST['id_proyecto'] . '</script>' : '<script>var id_proyecto = null </script>' ?>