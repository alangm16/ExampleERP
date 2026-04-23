<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<style>
    #editor-texto-banner {
        border: 1px solid #e4e6ef;
        border-radius: 0.42rem;
        background-color: #ffffff;
        outline: none;
        direction: ltr !important;
        text-align: left !important;
        unicode-bidi: bidi-override;
    }
    #editor-texto-banner:focus {
        border-color: #3699ff;
        box-shadow: 0 0 0 0.2rem rgba(54, 153, 255, 0.25);
    }
    #editor-texto-banner strong {
        font-weight: bold;
    }
    #editor-texto-banner:empty:before {
        content: attr(data-placeholder);
        color: #a1a5b7;
        pointer-events: none;
    }
    #editor-texto-banner * {
        direction: ltr !important;
        text-align: left !important;
    }
    .file-wrapper input[type="file"] {
        display: none;
    }
    .btn-file {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        cursor: pointer;
    }
    .file-name {
        margin-left: 10px;
        font-style: italic;
        color: #555;
    }
    #editor-texto-notificacion {
        border: 1px solid #e4e6ef;
        border-radius: 0.42rem;
        background-color: #ffffff;
        outline: none;
        direction: ltr !important;
        text-align: left !important;
        unicode-bidi: bidi-override;
    }
    #editor-texto-notificacion:focus {
        border-color: #3699ff;
        box-shadow: 0 0 0 0.2rem rgba(54, 153, 255, 0.25);
    }
    #editor-texto-notificacion strong {
        font-weight: bold;
    }
    #editor-texto-notificacion:empty:before {
        content: attr(data-placeholder);
        color: #a1a5b7;
        pointer-events: none;
    }
    #editor-texto-notificacion * {
        direction: ltr !important;
        text-align: left !important;
    }
    #wizard-notificacion-envio .modal-body {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }
    #wizard-notificacion .wizard-steps {
        padding: 0 20px;
    }
    #wizard-notificacion .wizard-step {
        text-align: center;
        flex: 1;
        position: relative;
        z-index: 1;
    }
    #wizard-notificacion .wizard-step::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 50%;
        width: 100%;
        height: 2px;
        background: #E4E6EF;
        z-index: -1;
    }
    #wizard-notificacion .wizard-step:last-child::before {
        display: none;
    }
    #wizard-notificacion .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #E4E6EF;
        color: #7E8299;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        margin: 0 auto;
        transition: all 0.3s ease;
        position: relative;
        z-index: 2;
    }
    #wizard-notificacion .wizard-step.active .step-circle {
        background: #0048bc;
        color: white;
        box-shadow: 0 0 0 4px rgba(0, 72, 188, 0.2);
    }
    #wizard-notificacion .wizard-step.completed .step-circle {
        background: #cfe2ff;
        color: #0048bc;
        box-shadow: 0 0 0 3px rgba(0, 72, 188, 0.1);
    }
    #wizard-notificacion .step-label {
        margin-top: 10px;
        font-size: 12px;
        color: #7E8299;
        font-weight: 500;
    }
    #wizard-notificacion .wizard-step.active .step-label {
        color: #0048bc;
        font-weight: 600;
    }
    #wizard-notificacion .wizard-step.completed .step-label {
        color: #0048bc;
    }
</style>

<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                <i class="far fa-caret-square-left"></i>
            </a>
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestión de Banners y Notificaciones</h5>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 ml-5 mr-5 bg-gray-200"></div>
        </div>
        <div class="d-flex align-items-center">
            <a v-if="vistaActual === 'banners'" @click="show_modal_insertar()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nuevo banner" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                Nuevo banner
            </a>
            <a v-if="vistaActual === 'notificaciones'" @click="show_modal_insertar_notificacion()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nueva notificación" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> 
                Nueva notificación
            </a>
        </div>
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header card-header-tabs-line">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-3x" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link" @click.prevent="cambiarVista('banners')" :class="{ 'active': vistaActual === 'banners' }" href="#">
                                    <span class="nav-text">Banners</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" @click.prevent="cambiarVista('notificaciones')" :class="{ 'active': vistaActual === 'notificaciones' }" href="#">
                                    <span class="nav-text">Notificaciones</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card-body">
                    <div v-if="vistaActual === 'banners'">
                        <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-banners">
                            <thead>
                                <tr>
                                    <th>Ruta</th>
                                    <th>Texto</th>
                                    <th>Icono</th>
                                    <th>Botón</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div v-if="vistaActual === 'notificaciones'">
                        <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-notificaciones">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Texto</th>
                                    <th>Icono</th>
                                    <th>Tipo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade" v-cloak>
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Nuevo banner</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label> Ruta
                    </label>
                    <input v-model="obj_banner.RUTA" type="text" placeholder="Ej: grupos-lectura, challenges, perfil (dejar vacío para banner global de challenge)" class="form-control">
                    <span class="form-text text-muted"> Ruta donde aparecerá el banner (sin / al inicio). Dejar vacío si es banner global de challenge. </span>
                </div>
                <div class="form-group">
                    <div class="d-flex align-items-center mb-2">
                        <label class="mb-0">
                            <span> Texto del banner <span class="text-danger">*</span> </span>
                        </label>
                        <span class="d-flex align-items-center ml-3" @click.stop>
                            <button type="button" @click.stop="aplicarFormato('bold')" class="btn btn-xs btn-light-primary mr-1" title="Negrita"><strong>B</strong></button>
                            <span v-if="obj_banner.TIPO === 'challenge'" class="d-flex align-items-center ml-2">
                                <button type="button" @click.stop="insertarVariable('{title}')" class="btn btn-xs btn-light-primary mr-1" title="Insertar título del challenge">Título</button>
                                <button type="button" @click.stop="insertarVariable('{count}')" class="btn btn-xs btn-light-primary mr-1" title="Insertar número de challenges">Cantidad</button>
                                <button type="button" @click.stop="insertarVariable('{extra}')" class="btn btn-xs btn-light-primary" title="Insertar challenges extra">Extra</button>
                            </span>
                        </span>
                    </div>
                    <div id="editor-texto-banner" contenteditable="true" dir="ltr" class="form-control" style="min-height: 80px; padding: 8px 12px; white-space: pre-wrap; direction: ltr; text-align: left;" @input="actualizarTextoEditor" @paste="manejarPegado" :data-placeholder="'Escribe el mensaje del banner'"></div>
                    <span v-if="obj_banner.TIPO === 'challenge'" class="form-text text-muted"> Ejemplo: "¡Estás inscrito en {title}{extra}!" se mostrará como "¡Estás inscrito en <strong>Prueba 2 de wizard</strong> y 1 más!" (el {title} siempre se muestra en negrita automáticamente) </span>
                    <span v-else class="form-text text-muted"> Selecciona texto y usa el botón <strong>B</strong> para aplicar negrita. </span>
                </div>
                <div v-if="obj_banner.TIPO === 'challenge'" class="form-group">
                    <label> Etapa del challenge <span class="text-danger">*</span>
                    </label>
                    <select v-model="obj_banner.ETAPA_CHALLENGE" class="form-control">
                        <option value="">Selecciona una etapa</option>
                        <option value="discovery">Discovery - Challenge activo sin inscribir</option>
                        <option value="pending">Pending - Inscrito pero sin publicar</option>
                        <option value="progress">Progress - Ya publicó en el challenge</option>
                        <option value="article">Article - En artículo que participa</option>
                        <option value="winner">Winner - En artículo ganador de challenge</option>
                    </select>
                    <span class="form-text text-muted"> 
                        <strong>Discovery:</strong> Se muestra cuando hay challenges activos y el usuario no está inscrito. Variables: {count}<br>
                        <strong>Pending:</strong> Se muestra cuando el usuario está inscrito pero aún no ha publicado. Variables: {title} (se muestra en negrita automáticamente), {count}, {extra}<br>
                        <strong>Progress:</strong> Se muestra cuando el usuario ya publicó en el challenge. Variables: {title} (se muestra en negrita automáticamente), {count}, {extra}<br>
                        <strong>Article:</strong> Se muestra en artículos que participan en un challenge. Variables: {title} (se muestra en negrita automáticamente)<br>
                        <strong>Winner:</strong> Se muestra en artículos ganadores de un challenge. Variables: {title} (se muestra en negrita automáticamente)
                    </span>
                </div>
                <div class="form-group">
                    <label> Icono
                    </label>
                    <input v-model="obj_banner.ICONO" type="text" placeholder="Ej: ✍️, 🏆, 👤" class="form-control">
                    <span class="form-text text-muted"> Emoji o código de icono (opcional). </span>
                </div>
                <div class="form-group">
                    <label> Texto del botón
                    </label>
                    <input v-model="obj_banner.TEXTO_BOTON" type="text" placeholder="Ej: Escribe tu texto, Ver más" class="form-control">
                    <span class="form-text text-muted"> Si está vacío, el botón no se mostrará. </span>
                </div>
                <div class="form-group">
                    <div class="d-flex align-items-center mb-2">
                        <label class="mb-0">
                            <span> URL del botón </span>
                        </label>
                        <span v-if="obj_banner.TIPO === 'challenge' && !(obj_banner.ABRIR_MODAL == 1)" class="d-flex align-items-center ml-3" @click.stop>
                            <button type="button" @click.stop="obj_banner.URL_BOTON = (obj_banner.URL_BOTON || '') + '{tag}'" class="btn btn-xs btn-light-primary" title="Insertar tag del challenge">Tag</button>
                        </span>
                    </div>
                    <input v-model="obj_banner.URL_BOTON" type="text" placeholder="Ej: crear-articulo, inicio?tag={tag}" class="form-control" :disabled="obj_banner.TIPO === 'challenge' && obj_banner.ABRIR_MODAL == 1">
                    <span class="form-text text-muted" v-if="obj_banner.TIPO === 'challenge' && obj_banner.ABRIR_MODAL == 1"> La URL no se usará porque el botón abrirá el modal del challenge. </span>
                    <span class="form-text text-muted" v-else-if="obj_banner.TIPO === 'challenge'"> URL relativa donde redirige el botón. Puedes usar {tag} para insertar el hashtag del challenge activo dinámicamente. Ejemplo: "inicio?tag={tag}" se convertirá en "inicio?tag=imawizard" </span>
                    <span class="form-text text-muted" v-else> URL relativa donde redirige el botón. </span>
                </div>
                <div class="form-group">
                    <label> Tipo de banner
                    </label>
                    <select v-model="obj_banner.TIPO" class="form-control">
                        <option value="contextual">Contextual</option>
                        <option value="challenge">Challenge</option>
                    </select>
                </div>
                <div v-if="obj_banner.TIPO === 'challenge'" class="form-group">
                    <label> Challenge
                    </label>
                    <select v-model="obj_banner.ID_CHALLENGE" class="form-control" @change="normalizarIdChallenge">
                        <option value="">Ninguno (banner global para todos los challenges activos)</option>
                        <option v-for="challenge in challenges_lista" :key="challenge.ID" :value="challenge.ID">{{ challenge.TITULO }}</option>
                    </select>
                    <span class="form-text text-muted"> Selecciona un challenge específico o deja "Ninguno" para banner global. </span>
                </div>
                <div v-if="obj_banner.TIPO === 'challenge'" class="form-group">
                    <div class="checkbox-inline">
                        <label class="checkbox">
                            <input type="checkbox" v-model="obj_banner.MOSTRAR_TAG" :true-value="1" :false-value="0">
                            <span></span>
                            Mostrar tag del challenge
                        </label>
                    </div>
                    <span class="form-text text-muted"> El tag del challenge se mostrará después del texto del banner como un enlace al hashtag. Solo funciona si hay un challenge específico seleccionado. </span>
                </div>
                <div v-if="obj_banner.TIPO === 'challenge'" class="form-group">
                    <div class="checkbox-inline">
                        <label class="checkbox">
                            <input type="checkbox" v-model="obj_banner.ABRIR_MODAL" :true-value="1" :false-value="0">
                            <span></span>
                            Botón abre modal del challenge
                        </label>
                    </div>
                    <span class="form-text text-muted"> Si está activo, el botón abrirá el modal del challenge en vez de usar la URL del botón. Solo funciona si hay un challenge específico seleccionado. </span>
                </div>
                <div class="form-group">
                    <label> Horas antes de volver a mostrar
                    </label>
                    <input v-model.number="obj_banner.DISMISS_HOURS" type="number" placeholder="24" class="form-control">
                    <span class="form-text text-muted"> Horas antes de que el usuario pueda ver el banner nuevamente después de cerrarlo. </span>
                </div>
                <div class="form-group">
                    <div class="checkbox-inline">
                        <label class="checkbox">
                            <input type="checkbox" v-model="obj_banner.ACTIVO" :true-value="1" :false-value="0">
                            <span></span>
                            Banner activo
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                <button @click="guardar()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>

<div id="vue-modal-notificacion" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" class="modal fade" v-cloak>
    <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo-notificacion" class="modal-title">Nueva notificación</h5>
                <button type="button" data-dismiss="modal" aria-label="Close" class="close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label> Título <span class="text-danger">*</span>
                    </label>
                    <input v-model="obj_notificacion.TITULO" type="text" placeholder="Ej: Nueva actualización, Anuncio importante" class="form-control">
                    <span class="form-text text-muted"> Título que aparecerá en la notificación. </span>
                </div>
                <div class="form-group">
                    <div class="d-flex align-items-center mb-2">
                        <label class="mb-0">
                            <span> Texto de la notificación <span class="text-danger">*</span> </span>
                        </label>
                        <span class="d-flex align-items-center ml-3" @click.stop>
                            <button type="button" @click.stop="aplicarFormatoNotificacion('bold')" class="btn btn-xs btn-light-primary mr-1" title="Negrita"><strong>B</strong></button>
                        </span>
                    </div>
                    <div id="editor-texto-notificacion" contenteditable="true" dir="ltr" class="form-control" style="min-height: 80px; padding: 8px 12px; white-space: pre-wrap; direction: ltr; text-align: left;" @input="actualizarTextoEditorNotificacion" @paste="manejarPegadoNotificacion" :data-placeholder="'Escribe el mensaje de la notificación'"></div>
                    <span class="form-text text-muted"> Selecciona texto y usa el botón <strong>B</strong> para aplicar negrita. </span>
                </div>
                <div class="form-group">
                    <label> Icono (SVG)
                    </label>
                    <div class="file-wrapper">
                        <label for="file-upload-icono-notificacion" class="btn btn-primary btn-sm font-weight-bold btn-file">
                            Subir icono SVG
                        </label>
                        <input id="file-upload-icono-notificacion" type="file" accept=".svg,image/svg+xml" @change="onFileChangeIconoNotificacion"/>
                        <span class="file-name ml-2" v-if="iconoNombreNotificacion">{{ iconoNombreNotificacion }}</span>
                    </div>
                    <div v-if="obj_notificacion.ICONO && !iconoArchivoNotificacion" class="mt-2">
                        <span class="form-text text-muted"> Icono actual: </span>
                        <img :src="obj_notificacion.ICONO.startsWith('http') ? obj_notificacion.ICONO : (GLOBAL_REPOSERVER + '/public/' + obj_notificacion.ICONO)" alt="Icono actual" style="max-width: 32px; max-height: 32px; vertical-align: middle;">
                    </div>
                    <span class="form-text text-muted"> Sube un archivo SVG para el icono de la notificación (opcional). </span>
                </div>
                <div class="form-group">
                    <label> Redirección
                    </label>
                    <div class="radio-inline">
                        <label class="radio">
                            <input type="radio" v-model="tipo_redireccion_notificacion" value="manual">
                            <span></span>
                            URL manual
                        </label>
                        <label class="radio ml-5">
                            <input type="radio" v-model="tipo_redireccion_notificacion" value="articulo">
                            <span></span>
                            Redirigir a artículo
                        </label>
                        <label class="radio ml-5">
                            <input type="radio" v-model="tipo_redireccion_notificacion" value="challenge">
                            <span></span>
                            Redirigir a challenge
                        </label>
                        <label class="radio ml-5">
                            <input type="radio" v-model="tipo_redireccion_notificacion" value="usuario">
                            <span></span>
                            Redirigir a usuario
                        </label>
                        <label class="radio ml-5">
                            <input type="radio" v-model="tipo_redireccion_notificacion" value="ninguna">
                            <span></span>
                            Sin redirección
                        </label>
                    </div>
                </div>
                <div class="form-group" v-if="tipo_redireccion_notificacion === 'articulo'">
                    <label> Buscar artículo
                    </label>
                    <div class="input-group">
                        <input v-model="busqueda_articulo_redireccion" type="text" placeholder="Buscar por título o ID..." class="form-control" @input="buscarArticulosRedireccion">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-search"></i>
                            </span>
                        </div>
                    </div>
                    <div v-if="resultados_busqueda_articulo_redireccion.length > 0" class="mt-2" style="max-height: 200px; overflow-y: auto; border: 1px solid #e4e6ef; border-radius: 0.42rem; padding: 8px;">
                        <div v-for="articulo in resultados_busqueda_articulo_redireccion" :key="articulo.ID" @click="seleccionarArticuloRedireccion(articulo)" class="p-2 mb-1 cursor-pointer" style="border-bottom: 1px solid #f1f1f2; cursor: pointer;" :class="{'bg-light-primary': id_redireccion_articulo == articulo.ID}">
                            <strong>{{ articulo.TITULO }}</strong> <span class="text-muted">(ID: {{ articulo.ID }})</span>
                        </div>
                    </div>
                    <div v-if="id_redireccion_articulo" class="mt-2">
                        <span class="badge badge-primary">Artículo seleccionado: ID {{ id_redireccion_articulo }}</span>
                    </div>
                    <span class="form-text text-muted"> Busca y selecciona el artículo al que redirigirá la notificación. </span>
                </div>
                <div class="form-group" v-if="tipo_redireccion_notificacion === 'challenge'">
                    <label> Buscar challenge
                    </label>
                    <div class="input-group">
                        <input v-model="busqueda_challenge_redireccion" type="text" placeholder="Buscar por título o ID..." class="form-control" @input="buscarChallengesRedireccion">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-search"></i>
                            </span>
                        </div>
                    </div>
                    <div v-if="resultados_busqueda_challenge_redireccion.length > 0" class="mt-2" style="max-height: 200px; overflow-y: auto; border: 1px solid #e4e6ef; border-radius: 0.42rem; padding: 8px;">
                        <div v-for="challenge in resultados_busqueda_challenge_redireccion" :key="challenge.ID" @click="seleccionarChallengeRedireccion(challenge)" class="p-2 mb-1 cursor-pointer" style="border-bottom: 1px solid #f1f1f2; cursor: pointer;" :class="{'bg-light-primary': id_redireccion_challenge == challenge.ID}">
                            <strong>{{ challenge.TITULO }}</strong> <span class="text-muted">(ID: {{ challenge.ID }})</span>
                        </div>
                    </div>
                    <div v-if="id_redireccion_challenge" class="mt-2">
                        <span class="badge badge-primary">Challenge seleccionado: ID {{ id_redireccion_challenge }}</span>
                    </div>
                    <span class="form-text text-muted"> Busca y selecciona el challenge al que redirigirá la notificación. </span>
                </div>
                <div class="form-group" v-if="tipo_redireccion_notificacion === 'usuario'">
                    <label> Buscar usuario
                    </label>
                    <div class="input-group">
                        <input v-model="busqueda_usuario_redireccion" type="text" placeholder="Buscar por nombre, usuario o ID..." class="form-control" @input="buscarUsuariosRedireccion">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-search"></i>
                            </span>
                        </div>
                    </div>
                    <div v-if="resultados_busqueda_usuario_redireccion.length > 0" class="mt-2" style="max-height: 200px; overflow-y: auto; border: 1px solid #e4e6ef; border-radius: 0.42rem; padding: 8px;">
                        <div v-for="usuario in resultados_busqueda_usuario_redireccion" :key="usuario.ID" @click="seleccionarUsuarioRedireccion(usuario)" class="p-2 mb-1 cursor-pointer" style="border-bottom: 1px solid #f1f1f2; cursor: pointer;" :class="{'bg-light-primary': id_redireccion_usuario == usuario.ID}">
                            <strong>{{ usuario.NOMBRE }}</strong> <span class="text-muted">(@{{ usuario.USUARIO }} - ID: {{ usuario.ID }})</span>
                        </div>
                    </div>
                    <div v-if="id_redireccion_usuario" class="mt-2">
                        <span class="badge badge-primary">Usuario seleccionado: ID {{ id_redireccion_usuario }}</span>
                    </div>
                    <span class="form-text text-muted"> Busca y selecciona el usuario al que redirigirá la notificación. </span>
                </div>
                <div class="form-group" v-if="tipo_redireccion_notificacion === 'manual'">
                    <label> URL de enlace
                    </label>
                    <input v-model="obj_notificacion.URL_REDIRECCION" type="text" placeholder="Ej: inicio, articulo?id=123, perfil?id=456" class="form-control">
                    <span class="form-text text-muted"> URL relativa donde redirige al hacer clic en la notificación. </span>
                </div>
                <div class="form-group" v-if="tipo_redireccion_notificacion !== 'ninguna' && tipo_redireccion_notificacion !== 'manual'">
                    <label> URL de enlace (generada automáticamente)
                    </label>
                    <input v-model="obj_notificacion.URL_REDIRECCION" type="text" class="form-control" readonly>
                    <span class="form-text text-muted"> Esta URL se genera automáticamente según tu selección. </span>
                </div>
                <div class="form-group">
                    <label> Tipo
                    </label>
                    <input v-model="obj_notificacion.TIPO" type="text" placeholder="custom" class="form-control" readonly>
                    <span class="form-text text-muted"> Tipo de notificación (automático). </span>
                </div>
                <div class="form-group">
                    <div class="checkbox-inline">
                        <label class="checkbox">
                            <input type="checkbox" v-model="obj_notificacion.ACTIVO" :true-value="1" :false-value="0">
                            <span></span>
                            Notificación activa
                        </label>
                    </div>
                    <span class="form-text text-muted"> Si está desactivada, la plantilla no se usará para crear nuevas notificaciones. </span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                <button @click="guardarNotificacion()" type="button" class="btn btn-primary font-weight-bold">Guardar y continuar</button>
            </div>
        </div>
    </div>
</div>

<div id="wizard-notificacion-envio" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="wizardNotificacionEnvio" aria-hidden="true" v-cloak data-wizard-exclude="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asistente de envío de notificaciones</h5>
                <button type="button" class="close" @click="cerrarWizardNotificacion" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: calc(100vh - 200px); overflow-y: auto;">
                <div id="wizard-notificacion" class="mt-3">
                    <div class="wizard-steps d-flex justify-content-between mb-5 position-relative">
                        <div class="wizard-step active" data-step="1">
                            <div class="step-circle">1</div>
                            <div class="step-label">Usuarios de prueba</div>
                        </div>
                        <div class="wizard-step" data-step="2">
                            <div class="step-circle">2</div>
                            <div class="step-label">Destinatarios finales</div>
                        </div>
                        <div class="wizard-step" data-step="3">
                            <div class="step-circle">3</div>
                            <div class="step-label">Confirmación</div>
                        </div>
                        <div class="wizard-step" data-step="4">
                            <div class="step-circle">4</div>
                            <div class="step-label">Envío</div>
                        </div>
                        <div class="wizard-step" data-step="5">
                            <div class="step-circle">5</div>
                            <div class="step-label">Resultados</div>
                        </div>
                    </div>
                    <div class="wizard-content">
                        <div class="wizard-pane wizard-content-step-1" data-wizard-type="step-content">
                            <div class="form-group">
                                <label>Usuarios de prueba</label>
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered" id="datatable-notificacion-test">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="50" class="no-sort"><input type="checkbox" id="select-all-checkbox-test-notif"></th>
                                                <th>Nombre</th>
                                                <th>Email</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    <span id="selected-count-test-notif" class="text-muted">0 usuarios seleccionados</span>
                                </div>
                            </div>
                        </div>
                        <div class="wizard-pane wizard-content-step-2" data-wizard-type="step-content" style="display: none;">
                            <div class="form-group">
                                <label>Destinatarios finales</label>
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered" id="datatable-notificacion-final">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="50" class="no-sort"><input type="checkbox" id="select-all-checkbox-notif"></th>
                                                <th>Nombre</th>
                                                <th>Email</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    <span id="selected-count-notif" class="text-muted">0 usuarios seleccionados</span>
                                </div>
                            </div>
                        </div>
                        <div class="wizard-pane wizard-content-step-3" data-wizard-type="step-content" style="display: none;">
                            <div class="alert alert-primary">
                                <h4>Resumen del envío</h4>
                                <p><strong>Total de destinatarios:</strong> <span id="total-destinatarios-notif">0</span></p>
                                <p><strong>Total de notificaciones:</strong> <span id="total-notificaciones-notif">0</span></p>
                                <p><strong>Fecha de envío:</strong> <span id="fecha-envio-notif"></span></p>
                            </div>
                            <button id="btn-confirmar-envio-notif" class="btn btn-primary font-weight-bold">Confirmar y enviar</button>
                        </div>
                        <div class="wizard-pane wizard-content-step-4" data-wizard-type="step-content" style="display: none;">
                            <div id="progress-envio-container-notif">
                                <div class="progress mb-3">
                                    <div id="notif-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%">0%</div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h3 id="notif-stat-enviados">0</h3>
                                                <p class="text-muted mb-0">Enviados</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h3 id="notif-stat-errores">0</h3>
                                                <p class="text-muted mb-0">Errores</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h3 id="notif-stat-pendientes">0</h3>
                                                <p class="text-muted mb-0">Pendientes</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <h3 id="notif-progress-text">0 de 0</h3>
                                                <p class="text-muted mb-0">Procesados</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wizard-pane wizard-content-step-5" data-wizard-type="step-content" style="display: none;">
                            <div id="notif-resultado-final">
                                <div class="alert alert-success">
                                    <h4>Envío completado</h4>
                                    <p><strong>Total procesados:</strong> <span id="notif-result-total">0</span></p>
                                    <p><strong>Enviados exitosamente:</strong> <span id="notif-result-ok">0</span></p>
                                    <p><strong>Errores:</strong> <span id="notif-result-error">0</span></p>
                                    <p><strong>Duración:</strong> <span id="notif-result-duracion">0s</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wizard-footer">
                        <div class="wizard-action d-flex justify-content-between">
                            <button id="notif-btn-cancel" class="btn btn-light-primary font-weight-bold" @click="cerrarWizardNotificacion">Cancelar</button>
                            <div>
                                <button id="notif-btn-prev" class="btn btn-light-primary font-weight-bold mr-2" data-wizard-type="action-prev">Anterior</button>
                                <button id="notif-btn-next" class="btn btn-primary font-weight-bold" data-wizard-type="action-next">Siguiente</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

