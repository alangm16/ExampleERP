<?php
require "../../functions/apiserver.php";
require "validar_sesion.php";

$token = "8878cbce19174eec416685e1fbb147cb";
//var_dump($_SESSION);
$email = $_SESSION["usuario"]->EMAIL;
if (isset($email)) {
    $mensaje_error = "";
    $_SESSION["token"] = $token;
    $opts = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: " . $_SESSION["token"] . " \r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents($global_apiserver . '/public/webinars/usuario_by_email/?email=' . $email, false, $context);
    $usuario = json_decode($response);
    $data = file_get_contents($global_apiserver . '/public/cursos/clases_all/?id_curso=' . $_REQUEST["permalink"] . '&id_usuario=' . $usuario->data->ID, false, $context);
    $clases = json_decode($data);
    //var_dump($clases);
    $clase = file_get_contents($global_apiserver . '/public/cursos/clase_by_id/?id_clase=' . $_REQUEST["permalink"], false, $context);
    $video_clase = json_decode($clase);
    //var_dump($video_clase);
    // var_dump($video_clase);
    //var_dump($curso->data -> DESCRIPCION);

    if ($usuario != null) {
        if ($usuario->response == "success") {
            $nombre = $usuario->data->NOMBRE;
            $id = $usuario->data->ID;
            //$email=$usuario->data->EMAIL;
        } else {
            $mensaje_error = $usuario->message;
            //  var_dump($mensaje_error);
        }
    } else {
        $mensaje_error = "Acceso incorrecto, error no controlado";
    }
}
?>
<style>
    .navbar-nav>li {
        visibility: hidden;
    }

    .q {
        display: none;
    }

    .regresar-sitio {
        display: block !important;
        visibility: visible !important;
    }

    #icon-cart {
        display: none;
    }

    .input-div {
        text-align: center !important;
        padding: 3% !important;
        border: thin solid black !important;
    }

    .cat-input {
        display: none !important;
    }

    .input-label {
        cursor: pointer !important;
    }

    .video-con {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%;
    }

    .video-con video,
    .video-con iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .espacio {
        margin-bottom: 35px;
    }
</style>
<script type="text/javascript">
    <?php
    echo "var global_apiserver = '" . $global_apiserver . "'; ";
    echo "var global_public_repo = '" . $global_public_repo . "'; ";
    echo "var id_usuario = '" . $id . "'; ";
    echo "var email = '" . $email . "'; ";
    echo "var permalink = '" . $_REQUEST["permalink"] . "'; ";
    echo "var modulo = '" . $video_clase->ID_MODULO . "'; ";

    ?>
</script>
<script src="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone-min.js"></script>
<link href="https://unpkg.com/dropzone@6.0.0-beta.1/dist/dropzone.css" rel="stylesheet" type="text/css" />
<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />

<div id="vue-content">
    <div class="vistapc">
        <div class="row" style="min-height: 100vh;">
            <div class="col-5 col-lg-3 col-md-4 col-sm-5 col-xl-3 menu_div">
                <nav id="nav_clase" class=' bounceInDown menu_vertical'>
                    <ul class="acorh">
                        <li class="back_menu"> <a :href="'../online/'+permalink"><i class="fas fa-bars icon-back"></i>
                                {{nombre}} </a> </li>
                        <li>
                            <h2> Contenido </h2>
                        </li>

                        <?php foreach ($clases as $key => $value): ?>
                            <li class="back_menu"> <a href=" "><i class="fas fa-angle-down icon-back"></i>
                                    <?php echo $value->MODULO->NOMBRE ?> </a>

                                <ul>
                                    <?php foreach ($value->MODULO->CLASES as $k => $v): ?>
                                        <?php if ($v->ID == $_REQUEST["permalink"]): ?>
                                            <?php
                                            $siguiete = $clases[$key]->MODULO->CLASES[$k + 1]->ID;
                                            if ($siguiete == null) {
                                                $siguiete = $clases[$key + 1]->MODULO->CLASES[0]->ID;
                                            }
                                            ?>
                                            <li><a href='#'> <i class="fas fa-check text-success"></i>
                                                    <?php echo ($k + 1) . '.' . $v->NOMBRE ?> </a> </li>

                                        <?php else: ?>
                                            <?php if ($v->VISTO == 0): ?>
                                                <li><a href='./<?php echo $v->ID; ?>'> <i class="far fa-dot-circle"></i>
                                                        <?php echo ($k + 1) . '.' . $v->NOMBRE; ?> </a> </li>
                                            <?php else: ?>
                                                <li><a href='./<?php echo $v->ID; ?>'> <i class="fas fa-check text-success"></i>
                                                        <?php echo ($k + 1) . '.' . $v->NOMBRE; ?> </a> </li>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php endforeach; ?>

                    </ul>
                </nav>
            </div>

            <div class="col-8 col-lg-7 col-md-6 col-sm-6 col-xl-8 ">
                <h2 class="title_class"> <?php echo $video_clase->NOMBRE ?> </h2>

                <div class="video-con">
                    <?php if (!is_null($video_clase->LINK) && $video_clase->LINK !== ""): ?>
                        <video controls class="mx-auto">
                            <source src="<?= $global_public_repo . '/' . $video_clase->LINK ?>" type="video/mp4">
                            <source src="<?= $global_public_repo . '/' . $video_clase->LINK ?>" type="video/mp4">
                            <source src="<?= $global_public_repo . '/' . $video_clase->LINK ?>" type="video/ogg">
                            Your browser does not support the video tag.
                        </video>
                    <?php endif; ?>
                    <?php if ($video_clase->TIPO == "VIMEO"): ?>
                        <iframe style="display: none;"
                            src="https://player.vimeo.com/video/<?php echo $video_clase->ID_VIDEO ?>" width="100%"
                            height="100%" frameborder="0" allow="autoplay; fullscreen; picture-in-picture"
                            allowfullscreen></iframe>
                    <?php else: ?>
                        <iframe style="display: none;"
                            src="https://www.youtube-nocookie.com/embed/<?php echo $video_clase->ID_VIDEO ?>"
                            frameborder="0" allowfullscreen></iframe>
                    <?php endif; ?>

                </div>
                <div class="espacio"></div>
                <div>
                    <div class="row text-under-vid">
                        <div class="col">
                            <h2>Instrucciones</h2>
                        </div>

                        <div class="col">
                            <?php if ($siguiete != null): ?>
                                <div class="buy-btn" style="float: right; margin-left: auto; margin-right: 0;">
                                    <a href='./<?php echo $siguiete; ?>'>
                                        <button type="button" class="button button-enroll-course btn btn-primary">
                                            <span class="button-text">Siguiente Clase </span>
                                            <i class="fa fa-arrow-right"></i>
                                        </button>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <p> <?php echo $video_clase->INSTRUCCIONES ?> </p>
                <h2>Documentos</h2>
                <div class=" documentos mb-5">
                    <div class="row">
                        <div class="col-4 documentos_row" v-for="documento in documentos">
                            <a :href="repo+'/'+documento.ARCHIVO" target="_blank" class="nav-link"><i
                                    class="fas fa-file-alt" style="font-size:50px"></i> {{documento.NOMBRE}} </a>
                        </div>
                        <div class="col-12 documentos_row" v-if="documentos.length === 0">
                            No hay documentos disponibles
                        </div>
                    </div>
                </div>
                <!-- Adjuntar documentos el css estaba bien feo-->
                <div class="mb-5" v-show="permite_evidencias">
                    <h2>Descripción de la tarea</h2>
                    <p> <?php echo $video_clase->TAREA ?> </p>
                    <br/>
                    <h2 class="mt-4">Tareas entregadas</h2>
                    <div v-if="tareas_subidas.length > 0" v-cloak>
                        <ul class="list-group">
                            <li v-for="(tarea, index) in tareas_subidas" :key="index" class="list-group-item d-flex align-items-center">
                                <i :class="icono_tarea(tarea.ARCHIVO)" class="me-3 fs-4 text-primary" style="margin-right: 8px;"></i>
                                <a :href="ruta_tarea(tarea.ARCHIVO)" target="_blank" class="text-truncate text-decoration-none" style="max-width: 80%; color: #0d6efd;" :title="tarea.ARCHIVO">
                                    {{ tarea.NOMBRE_ARCHIVO || tarea.ARCHIVO.split('/').pop() }}
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div v-else class="alert alert-info mt-2 d-flex align-items-center">
                        <i class="fa fa-info-circle fs-4" style="margin-right: 8px;"></i>
                        <div>No hay tareas entregadas hasta el momento.</div>
                    </div>
                    <br/>
                    <h2>Adjuntar evidencia</h2>
                    <div class="evidencia">
                        <div class="input-div">
                            <label for="myfile" class="input-label">
                                Selecciona tu archivo <br />
                                <i class="fa fa-2x fa-file"></i>
                                <input class="cat-input" type="file" accept=".pptx,.ppt,.doc,.docx,.pdf,image/*,image/*" name="myfile" id="myfile">
                                <br />
                                <span id="imageName"></span>
                            </label>
                        </div>
                        <div class="d-flex mt-2">
                            <button class="button button-enroll-course btn btn-primary m-auto" @click="guardar_evidencia()" > {{ evidencia_subida ? 'Volver a entregar' : 'Subir evidencia' }} </button>
                        </div>
                        <div v-if="evidencia_subida" id="subido" class="alert alert-success d-flex align-items-center mt-3" role="alert" v-cloak>
                            <i class="fa fa-check-circle me-2 fs-4" style="margin-right: 8px;"></i>
                            <div class="fw-bold">
                                Tu evidencia ya ha sido enviada correctamente
                            </div>
                        </div>
                        <div v-if="!evidencia_subida" id="sin-evidencia" class="alert alert-warning d-flex align-items-center mt-3" role="alert" v-cloak>
                            <i class="fa fa-exclamation-circle me-2 fs-4" style="margin-right: 8px;"></i>
                            <div class="fw-bold">Aún no has enviado ninguna evidencia. Por favor, sube tu archivo para completar esta tarea.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="vue-content2" class="vistamv">
        <div class="row"
            style=" margin: 0; display: flex; justify-content: center; align-items: center; flex-wrap: wrap; max-width: 396px;">
            <div class="menu_div">
                <nav id="nav_clase" class="menu_vertical">
                    <ul class="acorh">
                        <li id="toggleMenu" class="bottommv1">
                            <a id="toggleMenu">Ver contenido <i class='fas fa-angle-down'></i></a>
                            <ul class="dropdown2">
                                <?php foreach ($clases as $key => $value): ?>
                                    <li class="back_menu">
                                        <a href=" "><i class="fas fa-angle-down icon-back"></i>
                                            <?php echo $value->MODULO->NOMBRE; ?></a>
                                        <ul class="dropdown3">
                                            <?php foreach ($value->MODULO->CLASES as $k => $v): ?>
                                                <?php if ($v->ID == $_REQUEST["permalink"]): ?>
                                                    <?php
                                                    $siguiete = $clases[$key]->MODULO->CLASES[$k + 1]->ID;
                                                    if ($siguiete == null) {
                                                        $siguiete = $clases[$key + 1]->MODULO->CLASES[0]->ID;
                                                    }
                                                    ?>
                                                    <li><a href='#'> <i class="fas fa-check text-success"></i>
                                                            <?php echo ($k + 1) . '.' . $v->NOMBRE ?> </a> </li>

                                                <?php else: ?>
                                                    <?php if ($v->VISTO == 0): ?>
                                                        <li><a href='./<?php echo $v->ID; ?>'> <i class="far fa-dot-circle"></i>
                                                                <?php echo ($k + 1) . '.' . $v->NOMBRE; ?> </a> </li>
                                                    <?php else: ?>
                                                        <li><a href='./<?php echo $v->ID; ?>'> <i class="fas fa-check text-success"></i>
                                                                <?php echo ($k + 1) . '.' . $v->NOMBRE; ?> </a> </li>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </ul>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>

            <div
                class=" margin: 0; display: flex; justify-content: center; align-items: center; flex-wrap: wrap;  height: 100vh; max-width: 400px !important; ">
                <h2 class="title_class"> <?php echo $video_clase->NOMBRE ?> </h2>

                <div class="video-con2">
                    <?php if (!is_null($video_clase->LINK) && $video_clase->LINK !== ""): ?>
                        <video controls>
                            <source src="<?= $global_public_repo . '/' . $video_clase->LINK ?>" type="video/mp4">
                        </video>
                    <?php elseif ($video_clase->TIPO == "VIMEO" && !empty($video_clase->ID_VIDEO)): ?>
                        <iframe src="https://player.vimeo.com/video/<?= $video_clase->ID_VIDEO ?>" frameborder="0"
                            allowfullscreen></iframe>
                    <?php elseif (!empty($video_clase->ID_VIDEO)): ?>
                        <iframe src="https://www.youtube-nocookie.com/embed/<?= $video_clase->ID_VIDEO ?>" frameborder="0"
                            allowfullscreen></iframe>
                    <?php endif; ?>
                </div>

                <div class="espacio"></div>
                <div class="instrucciones">
                    <div class="row text-under-vid">
                        <div class="titinstu col ">
                            <h2>Instrucciones</h2>
                        </div>
                    </div>
                </div>
                <p class="instrucciones"> <?php echo $video_clase->INSTRUCCIONES ?> </p>

                <div class="tabsmv">
                    <button onclick="showTab('documentos')" class="tab-btnmv active"
                        id="tabDocumentos">Documentos</button>
                    <button onclick="showTab('tareas')" class="tab-btnmv" id="tabTareas">Tareas</button>
                </div>

                <!-- Contenido de Documentos -->
                <div id="documentos" class="instrucciones tab-contentmv">
                    <h2 class="instrucciones">Documentos</h2>
                    <div class=" documentos mb-5">
                        <div class="row">
                            <div class=" documentos_row" v-for="documento in documentos">
                                <a :href="repo+'/'+documento.ARCHIVO" target="_blank" class="instrucciones nav-link"><i
                                        class="fas fa-file-alt" style="font-size:50px"></i> {{documento.NOMBRE}} </a>
                            </div>
                            <div class="col-12 documentos_row" v-if="documentos.length === 0">
                                No hay documentos disponibles
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contenido de Tareas -->
                <div id="tareas" class="tab-contentmv" style="display: none;">
                    <div class="instrucciones mb-5" v-show="permite_evidencias">
                        <h2>Descripción de la tarea</h2>
                        <p> <?php echo $video_clase->TAREA ?> </p>
                        <br/>
                        <h2 class="mt-4">Tareas entregadas</h2>
                        <div v-if="tareas_subidas.length > 0" v-cloak>
                            <ul class="list-group">
                                <li v-for="(tarea, index) in tareas_subidas" :key="index" class="list-group-item d-flex align-items-center">
                                    <i :class="icono_tarea(tarea.ARCHIVO)" class="me-3 fs-4 text-primary" style="margin-right: 8px;"></i>
                                    <a :href="ruta_tarea(tarea.ARCHIVO)" target="_blank" class="text-truncate text-decoration-none" style="max-width: 80%; color: #0d6efd;" :title="tarea.ARCHIVO">
                                        {{ tarea.NOMBRE_ARCHIVO || tarea.ARCHIVO.split('/').pop() }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div v-else class="alert alert-info mt-2 d-flex align-items-center">
                            <i class="fa fa-info-circle fs-4" style="margin-right: 8px;"></i>
                            <div>No hay tareas entregadas hasta el momento.</div>
                        </div>
                        <br/>
                        <h2>Adjuntar evidencia</h2>
                        <div class="evidencia">
                            <div class="input-div">
                                <label for="myfile" class="input-label">
                                    Selecciona tu archivo <br />
                                    <i class="fa fa-2x fa-file"></i>
                                    <input class="cat-input" type="file" accept=".pptx,.ppt,.doc,.docx,.pdf,image/*,image/*" name="myfile" id="myfile">
                                    <br />
                                    <span id="imageName">{{ evidencia_nombre || 'No se ha seleccionado ningún archivo' }}</span>
                                </label>
                            </div>
                            <div class="d-flex mt-2">
                                <button class="button button-enroll-course btn btn-primary m-auto" @click="guardar_evidencia()" > {{ evidencia_subida ? 'Volver a entregar' : 'Subir evidencia' }} </button>
                            </div>
                            <div v-if="evidencia_subida" id="subido" class="alert alert-success d-flex align-items-center mt-3" role="alert" v-cloak>
                                <i class="fa fa-check-circle me-2 fs-4"></i>
                                <div class="fw-bold">
                                    Tu evidencia ya ha sido enviada correctamente
                                </div>
                            </div>
                            <div v-if="!evidencia_subida" id="sin-evidencia" class="alert alert-warning d-flex align-items-center mt-3" role="alert" v-cloak>
                                <i class="fa fa-exclamation-circle me-2 fs-4"></i>
                                <div class="fw-bold">
                                    Aún no has enviado ninguna evidencia. Por favor, sube tu archivo para completar esta tarea.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col" style="display:flex; justify-content: center; align-items: center; margin-top:5px;">
                <?php if ($siguiete != null): ?>
                    <div class="buy-btn">
                        <a href='./<?php echo $siguiete; ?>'>
                            <button type="button" class="buttonsig">
                                <span class="buttonsig">Siguiente Clase </span>
                                <i class="fa fa-arrow-right"></i>
                            </button>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>