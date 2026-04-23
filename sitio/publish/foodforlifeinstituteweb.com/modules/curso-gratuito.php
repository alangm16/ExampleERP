<?php
require "../../functions/apiserver.php";

session_start();
$token = "8878cbce19174eec416685e1fbb147cb";
$permalink = @$_REQUEST["permalink"];

if (!isset($_REQUEST["permalink"]))
{
    echo '<script> window.location = "../inicio";</script>';
    die();
}

$curso = get_webinars_webinar($token, $permalink);
if (!$curso || !isset($curso['ID']))
{
    die('Error: No se pudo obtener los datos del curso');
}

$opts = [
    "http" => [
        "method" => "GET",
        "header" => "token: " . $token . " \r\n"
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/webinars/congreso/fases/', false, $context);
$id_congreso = json_decode($response, true)["data"]["ID_CATEGORIA"];

if ($curso['MODALIDAD_ASISTENCIA'] == "ambos")
{
    echo '<script>var modalidad_defecto = "zoom"</script>';
}
else
{
    echo '<script>var modalidad_defecto = "' . $curso['MODALIDAD_ASISTENCIA'] . '"</script>';
}

$usuario = isset($_SESSION['logged_in']) ? $_SESSION["usuario"]->EMAIL : '';
$ref_rel = $ref_rel ?? './';
$global_public_repo = $global_public_repo ?? '';
?>
<script type="text/javascript">
<?php
echo "var permalink = '" . $permalink . "'; ";
echo "var webinar = '" . $curso['ID'] . "'; ";
echo "var global_apiserver = '" . $global_apiserver . "'; ";
echo "var curso = '" . addslashes($curso['NOMBRE']) . "'; ";
echo "var usuario = '" . $usuario . "'; ";
?>
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("togglePass");
    const input = document.getElementById("pass");
    if (toggle && input)
    {
        toggle.addEventListener("click", function ()
        {
            const icon = this.querySelector("i");
            input.type = input.type === "password" ? "text" : "password";
            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
        });
    }
});
</script>

<div id="curso-gratuito-app" class="curso-gratuito-wrapper" v-cloak>
    <div class="container-fluid curso-gratuito-container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="curso-info-modern">
                    <div class="curso-header-modern">
                        <div class="categ-curso-modern" v-if="curso">
                            <span class="badge-categoria" v-if="curso.ID_CATEGORIA == 2 || curso.ID_CATEGORIA == 3">Talleres</span>
                            <span class="badge-categoria" v-else-if="curso.ID_CATEGORIA == 1">Diplomados</span>
                            <span class="badge-categoria" v-else-if="curso.ID_CATEGORIA == 4">Exposición</span>
                            <span class="badge-categoria" v-else-if="curso.ID_CATEGORIA == 5">Congreso</span>
                        </div>
                        <h1 class="curso-titulo-modern" v-if="curso">{{ curso.NOMBRE }}</h1>
                    </div>
                    <div class="media-container-modern" v-if="curso">
                        <div class="media-wrapper">
                            <video v-if="curso.VIDEO" class="responsive-video-player-modern" controls muted autoplay loop playsinline>
                                <source :src="'<?= $global_public_repo ?>/' + curso.VIDEO" type="video/mp4" />
                                Tu navegador no soporta el elemento de video.
                            </video>
                            <div v-else class="imagen-wrapper">
                                <img v-if="curso.IMAGEN" :src="'<?= $global_public_repo ?>/' + curso.IMAGEN" alt="Imagen del curso" class="curso-imagen-modern" />
                                <img v-else src="<?= $ref_rel ?>assets/images/No-image.png" alt="Imagen no disponible" class="curso-imagen-modern" />
                            </div>
                        </div>
                    </div>
                    <div class="curso-detalles-modern" v-if="curso">
                        <div class="detalle-item-modern" style="margin-bottom: .8rem">
                            <i class="fas fa-video"></i>
                            <span v-if="curso.MODALIDAD_ASISTENCIA == 'zoom'"><!--Formato:--> En línea (Zoom) en vivo</span>
                            <span v-else-if="curso.MODALIDAD_ASISTENCIA == 'presencial'"><!--Formato:--> Presencial</span>
                            <span v-else><!--Formato:--> Presencial y en línea</span>
                        </div>
                        <div class="detalle-item-modern" style="margin-bottom: .8rem"  v-if="curso.DOCENTE">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <span><!--Imparte:--> {{ curso.DOCENTE }}</span>
                        </div>
                        <div class="detalle-item-modern" style="margin-bottom: .8rem"  v-if="curso.DURACION">
                            <i class="fas fa-clock"></i>
                            <span><!--Duración:--> {{ curso.DURACION }}</span>
                        </div>
                        <div class="detalle-item-modern" style="margin-bottom: .4rem"v-if="curso.HORARIO">
                            <i class="fas fa-calendar-check"></i>
                            <span><!--Horario:--> {{ curso.HORARIO }}</span>
                        </div>
                    </div>
                    <div class="curso-descripcion-modern" v-if="curso && curso.DESCRIPCION_LARGA" v-html="curso.DESCRIPCION_LARGA"></div>
                    <div class="curso-seccion-modern" v-if="curso && curso.PORQUE_TOMARLO">
                        <h3 class="seccion-titulo-modern">
                            <i class="fas fa-lightbulb"></i>
                            Por qué tomarlo
                        </h3>
                        <div class="seccion-contenido-modern" v-html="curso.PORQUE_TOMARLO"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="formulario-inscripcion-modern">
                    <div class="form-header-modern">
                        <h3 class="form-title-modern">Inscripción gratuita</h3>
                        <p class="form-subtitle-modern">{{ curso ? curso.NOMBRE : '' }}</p>
                    </div>

                    <div class="form-body-modern">

                        <!-- Fecha -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">
                                <i class="fas fa-calendar-alt"></i>
                                Fecha
                            </label>

                            <div v-if="fechas.length > 0">
                                <select class="form-control-modern" v-model="fecha" :disabled="fechas.length <= 1" autocomplete="off">
                                    <option value="" disabled>Selecciona una fecha</option>
                                    <option v-for="fec in fechas" :key="fec.ID" :value="fec.ID" :disabled="es_fecha_vencida(fec.FECHA_INICIO)">
                                        {{ fec.FECHA_INICIO }}{{ es_fecha_vencida(fec.FECHA_INICIO) ? ' (Vencida)' : '' }}
                                    </option>
                                </select>
                            </div>

                            <div v-else class="alert-modern alert-warning-modern">
                                <i class="fa fa-exclamation-triangle"></i>
                                <div class="alert-content">
                                    <strong>Sin fechas disponibles</strong>
                                    <small>Por el momento no hay fechas programadas para este taller. Contacta con nosotros para más información.</small>
                                </div>
                            </div>
                        </div>

                        <!-- Nombre -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">
                                <i class="fas fa-user"></i>
                                Nombre
                            </label>
                            <input type="text" id="nombre" class="form-control-modern" v-model.trim="nombre" placeholder="Introduce tu nombre" :disabled="logueado" maxlength="50" autocomplete="given-name">
                        </div>

                        <!-- Apellidos -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">
                                <i class="fas fa-user"></i>
                                Apellidos
                            </label>
                            <input type="text" id="apellidos" class="form-control-modern" v-model.trim="apellidos" :placeholder="logueado ? (apellidos ? apellidos : 'Sin apellidos registrados') : 'Introduce tus apellidos'" :disabled="logueado" maxlength="50" autocomplete="family-name">
                        </div>

                        <!-- Email -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">
                                <i class="fas fa-envelope"></i>
                                Correo electrónico
                            </label>
                            <input type="email" id="email" class="form-control-modern" v-model.trim="email" placeholder="Introduce tu correo electrónico" :disabled="logueado_email" maxlength="50" autocomplete="email">
                        </div>

                        <!-- Teléfono -->
                        <div class="form-group-modern">
                            <label class="form-label-modern">
                                <i class="fas fa-phone"></i>
                                Teléfono
                            </label>
                            <input type="tel" id="telefono" class="form-control-modern" v-model.trim="telefono" placeholder="Introduce tu número telefónico" :disabled="logueado" maxlength="20" inputmode="numeric" autocomplete="tel">
                        </div>

                        <!-- Términos -->
                        <div class="form-check-modern">
                            <input class="form-check-input-modern" type="checkbox" v-model="terminos" id="chkTerminos" autocomplete="off">
                            <label class="form-check-label-modern" for="chkTerminos">
                                Acepto los <a href="#" target="_blank">términos y condiciones</a>
                            </label>
                        </div>

                        <div class="form-footer-modern">
                            <small v-if="logueado" class="edit-link-modern">
                                <a href="./editar-usuario?curso-gratuito=<?= $permalink ?>">
                                    <i class="fas fa-edit"></i>
                                    Modifica tus datos si hay algún error
                                </a>
                            </small>

                            <button type="button" @click="on_submit_inscripcion()" class="btn-inscribirse-modern" :disabled="procesando">
                                <span v-if="!procesando">
                                    <i class="fas fa-user-plus"></i>
                                    Inscribirse ahora
                                </span>
                                <span v-else>
                                    <i class="fas fa-spinner fa-spin"></i>
                                    Procesando...
                                </span>
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




