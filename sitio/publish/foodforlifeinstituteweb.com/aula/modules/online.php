<?php
require "../../../functions/apiserver.php";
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
    $response = file_get_contents($global_apiserver . '/public/usuarios/get/usuario/?email=' . $email, false, $context);
    $data = file_get_contents($global_apiserver . '/public/cursos/curso_by_permalink/?permalink=' . $_REQUEST["permalink"], false, $context);
    $curso = json_decode($data);
    //var_dump($curso->data -> DESCRIPCION);
    $usuario = json_decode($response);
    if ($usuario != null) {
        if ($usuario->response == "success") {
            $nombre = $usuario->data->NOMBRE;
            $id = $usuario->data->ID;
            $email = $usuario->data->EMAIL;
        } else {
            $mensaje_error = $usuario->message;
            //  var_dump($mensaje_error);
        }
    } else {
        $mensaje_error = "Acceso incorrecto, error no controlado";
    }
}
?>

<script type="text/javascript">
    <?php
    echo "var global_apiserver = '" . $global_apiserver . "'; ";
    echo "var global_public_repo = '" . $global_public_repo . "'; ";
    echo "var id_usuario = '" . $id . "'; ";
    echo "var email = '" . $email . "'; ";
    echo "var permalink = '" . $_REQUEST["permalink"] . "'; ";
    ?>
</script>
<body class="vista-online-aula">
    <!-- CONTENEDOR PRINCIPAL VUE.JS -->
    <div id="vue-content" class="section-content-top online-content" v-cloak>
        <div class="vistapc-online-curso">
            <section class="online-edutim-course-single">
                <div class="container">
                    <div class="btn-back-clase mb-3">
                        <button @click="go_back()" class="btn-back-icon" title="Regresar">
                            <i class="icon-circle-arrow-left"></i>
                        </button>
                    </div>

                    <!--LAYOUT PRINCIPAL -->
                    <div class="online-main-layout">

                        <div class="online-modules-section">
                            <!-- Titulo de curso -->
                            <h1 class="online-course-main-title" v-cloak>{{curso.NOMBRE}}</h1>

                            <!-- Listado de modulos-->
                            <h2 class="online-modules-title">
                                <svg xmlns="http://www.w3.org/2000/svg" class="module-icon" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 7v14" />
                                    <path d="M3 18a1 1 0 0 1-1 1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                                </svg>
                                Listado de módulos
                            </h2>

                            <div class="online-modules-subtitle">Contenido estructurado del curso</div>

                            <div class="online-modules-container">
                                <!-- Iteración de módulos -->
                                <div v-for="(modulo, index) in modulos" class="online-module-item">
                                    <div class="online-module-content">

                                        <!-- Imagen del módulo -->
                                        <img v-bind:src="repo + '/' + curso.IMAGEN" alt="" class="online-module-image">

                                        <!-- Información del módulo -->
                                        <div class="online-module-info">

                                            <!-- Título y estado -->
                                            <div class="online-module-header">
                                                <h4 v-cloak>{{ modulo.NOMBRE }}</h4>
                                                <span class="online-status-badge" :class="getStatusClass(modulo.porcentaje)">
                                                    {{ getStatusText(modulo.porcentaje) }}
                                                </span>
                                            </div>

                                            <!-- Descripción -->
                                            <p class="online-module-description" v-cloak>{{ modulo.DESCRIPCION }}</p>

                                            <!-- Progreso del módulo -->
                                            <div class="online-module-progress">
                                                <!-- Header -->
                                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                                    <div style="font-size: 12px; color: #64748b; font-weight: 600; font-family: 'Montserrat', sans-serif;">
                                                        Progreso
                                                    </div>
                                                    <div style="font-size: 13px; color: #64748b; font-weight: 600;" v-cloak>
                                                        {{ formatPercentage(modulo.porcentaje) }}
                                                    </div>
                                                </div>
                                                <div class="online-progress">
                                                    <div class="online-progress-bar" v-bind:style="'width: '+modulo.porcentaje+'%;'" v-cloak></div>
                                                </div>
                                            </div>

                                            <!-- Botón de acción -->
                                            <div class="online-module-actions">
                                                <a :href="'../clase/'+modulo.CLASES.ID_CLASE"
                                                   :class="modulo.porcentaje === 100 ? 'online-btn-revisar' : 'online-btn-continuar-modulo'">
                                                    {{modulo.porcentaje === 100 ? 'Revisar' : 'Continuar'}}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Informacion del curso-->
                        <div class="online-course-header">
                            <div class="online-course-info-grid">

                                <div style="text-align: center;">
                                    <img v-bind:src="repo + '/' + curso.IMAGEN" alt="" class="online-course-image">
                                    <h1 class="online-mobile-course" v-cloak>{{curso.NOMBRE}}</h1>
                                </div>
                                <!-- Tarjeta de curso -->
                                <div class="online-progress-card">
                                    <div class="online-progreso-curso">
                                        Progreso del curso
                                    </div>
                                    <div class="online-main-progress">
                                        <div class="online-progress">
                                            <div class="online-progress-bar" v-bind:style="'width: '+total+'%;'" v-cloak></div>
                                        </div>
                                        <div class="online-progress-label" v-cloak>
                                            {{formatPercentage(total)}}
                                        </div>
                                    </div>

                                    <!-- Botones de acción -->
                                    <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                                        <a v-bind:href="'../clase/'+getNextModuleLink()" class="online-btn-continuar-principal">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 class="lucide lucide-play-icon">
                                                <polygon points="6 3 20 12 6 21 6 3" />
                                            </svg>
                                            Continuar curso
                                        </a>

                                        <a v-if="hasManual()" :href="'<?= $global_public_repo ?>/' + curso.MANUAL_PDF" target="_blank" class="online-btn-descargar-manual">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download-icon lucide-download">
                                                <path d="M12 15V3"/>
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                <path d="m7 10 5 5 5-5"/>
                                            </svg>
                                            Descargar manual
                                        </a>
                                    </div>
                                </div>

                                <!-- Contenido principal -->
                                <div class="online-course-main-content">
                                    <div class="online-course-description" v-cloak>
                                        <?php echo $curso->data->DESCRIPCION ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script>
    // Mostrar título mobile solo en dispositivos móviles
    if (window.innerWidth <= 768) {
        document.querySelector('.mobile-course-title').style.display = 'block';
    }
    </script>
</body>