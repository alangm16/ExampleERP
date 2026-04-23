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
<style>
    .navbar-nav>li {
        visibility: hidden;
    }

    .regresar-sitio {
        display: block !important;
        visibility: visible !important;
    }

    #icon-cart {
        display: none;
    }

    [v-cloak] {
        display: none;
    }
</style>
<div id="vue-content">
    <div class="vistapc">
        <section class="edutim-course-single edutim-course-content" style="padding-top: 50px">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Course Sidebar start -->
                        <div class="course-sidebar">
                            <div class="course-widget course-details-info" style="border-top: none">
                                <div class="row justify-content-center">
                                    <div class="col-7" style="margin-top: 20px; text-align: center;" v-cloak>
                                        <h2> {{curso.NOMBRE}} </h2>
                                    </div>
                                    <div class="buy-btn" style="margin-left: 75%; width: 180px; position: absolute;"><a
                                        href='../bienvenida-inicio&email=<?php echo $email; ?>'><button
                                        class="button button-enroll-course btn btn-primary">
                                        Ver mis cursos
                                    </button></a></div>
                                </div>
                                <div class="row justify-content-center align-items-center text-center">
                                    <div class="col-4">
                                        <img v-bind:src="repo + '/' + curso.IMAGEN" alt="" class="img-fluid" style="border-radius: initial;">
                                    </div>
                                    <br>
                                    <div class="col-8" style="margin-top: 10px; text-align: justify;" v-cloak>
                                        <?php echo $curso->data->DESCRIPCION ?>
                                        <br>
                                        <div v-if="curso.MANUAL_PDF != null">
                                            <a :href="'<?= $global_public_repo ?>/' + curso.MANUAL_PDF" target="_blank"
                                                class="text-dark-75 font-weight-bold mt-5 font-size-lg">
                                                Descargar manual
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="progress" style="margin-top: 10px;">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            v-bind:style="'width: '+total+'%;'" aria-valuenow="25" aria-valuemin="0"
                                            aria-valuemax="100" v-cloak>{{total}}%</div>
                                    </div>

                                    <div class="buy-btn" style="margin-top:20px">
                                        <a v-bind:href="'../clase/'+LINK"> <button
                                                class="button button-enroll-course btn btn-primary">
                                                Continuar
                                            </button>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- Course Sidebar end -->
                        </div>
                    </div>
                </div>
                <br><br>
                <div style="margin-top: 20px; text-align: center;">
                    <h2> Modulos </h2>
                </div>

                <div class="container" style="margin-top:20px" v-for="(modulo, index) in modulos">
                    <div class="row">
                        <div class="col-lg-12">
                            <!-- Course Sidebar start -->
                            <div class="course-sidebar">
                                <div class="course-widget course-details-info" style="border-top: none">
                                    <div class="row  ">
                                        <div class="col-6" style="margin-top: 20px" v-cloak>
                                            <h4> {{modulo.NOMBRE}} </h4>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-9" style="margin-top: 10px; text-align: justify;" v-cloak>
                                            {{modulo.DESCRIPCION}}
                                        </div>
                                        <div class="col-3"><img v-bind:src="repo + '/' + curso.IMAGEN" alt=""
                                                class="img-fluid" style="border-radius: initial; margin-top: -30px;"> </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="progress" style="margin-top: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                v-bind:style="'width: '+modulo.porcentaje+'%;'" aria-valuenow="25"
                                                aria-valuemin="0" aria-valuemax="100" v-cloak>{{modulo.porcentaje}}%</div>
                                        </div>
                                    </div>
                                    <div class="buy-btn" style="margin-top:20px; width: 15%; margin-left:85%;">
                                        <a v-bind:href="'../clase/'+modulo.CLASES.ID_CLASE"> <button
                                                class="button button-enroll-course btn btn-primary">
                                                Continuar
                                            </button>
                                        </a>
                                    </div>
                                </div>


                            </div>
                            <!-- Course Sidebar end -->
                        </div>


                    </div>
                </div>
        </section>
    </div>

    <div class="vistamv">
        <section class="edutim-course-single edutim-course-content" style="padding-top: 50px">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Course Sidebar start -->
                        <div class="course-sidebar">
                            <div class="course-widget course-details-info" style="border-top: none">
                                <div class="row justify-content-center">
                                    <div id="nm-curso" class="col-7" style="margin-top: 20px" v-cloak>
                                        <h2 class="nm-curso2"> {{curso.NOMBRE}} </h2>
                                    </div>
                                    <div id="btn-vercursos2" class="buy-btn" style="margin-left: 75%; width: 180px; position: absolute;"><a
                                            href='../bienvenida-inicio&email=<?php echo $email; ?>'><button id="btn-vercursos"
                                                class="button button-enroll-course btn btn-primary">
                                                Ver mis cursos
                                            </button></a></div>
                                </div>
                                <div id="mv-cur1" class="row">
                                    <div d="mv-cur2" class="col-6"><img v-bind:src="repo + '/' + curso.IMAGEN" alt="" class="img-fluid"
                                            style="border-radius: initial;"> </div>
                                    <div class="col-8" style="margin-top: 10px; text-align: center;" v-cloak>
                                        <?php echo $curso->data->DESCRIPCION ?>

                                        <br>
                                        <div v-if="curso.MANUAL_PDF != null">
                                            <a :href="'<?= $global_public_repo ?>/' + curso.MANUAL_PDF" target="_blank"
                                                class="text-dark-75 font-weight-bold mt-5 font-size-lg">Descargar
                                                manual
                                                <i class="fa fa-eye"></i></a>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-12">
                                    <div class="progress" style="margin-top: 10px;">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            v-bind:style="'width: '+total+'%;'" aria-valuenow="25" aria-valuemin="0"
                                            aria-valuemax="100" v-cloak>{{total}}%</div>
                                    </div>

                                    <div class="buy-btn" style="margin-top:20px">
                                        <a v-bind:href="'../clase/'+LINK"> <button
                                                class="button button-enroll-course btn btn-primary">
                                                Continuar
                                            </button>
                                        </a>
                                    </div>
                                </div>


                            </div>
                            <!-- Course Sidebar end -->
                        </div>


                    </div>
                </div>
                <br><br>
                <div style="margin-top: 20px; text-align: center;">
                    <h2> Modulos </h2>
                </div>

                <div id="mod1" class="container" style="margin-top:20px" v-for="(modulo, index) in modulos">
                    <div id="mod1" class="row">
                        <div id="mod1" class="col-lg-12">
                            <!-- Course Sidebar start -->
                            <div id="mod1" class="course-sidebar">
                                <div id="mod1" class="course-widget course-details-info" style="border-top: none">
                                    <div class="row  ">
                                        <div id="mod1" class="col-12" style="margin-top: 20px" v-cloak>
                                            <h4 id="mod1"> {{modulo.NOMBRE}} </h4>
                                        </div>

                                    </div>
                                    <div class="row" id="mod1">
                                        <div id="mod1" class="col-10" style="margin-top: 10px; text-align: center;" v-cloak>
                                            {{modulo.DESCRIPCION}}
                                        </div>
                                        <div class="col-12"><img v-bind:src="repo + '/' + curso.IMAGEN" alt=""
                                                class="img-fluid" style="border-radius: initial; margin-top: -20px;"> </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="progress" style="margin-top: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                v-bind:style="'width: '+modulo.porcentaje+'%;'" aria-valuenow="25"
                                                aria-valuemin="0" aria-valuemax="100" v-cloak>{{modulo.porcentaje}}%</div>
                                        </div>
                                    </div>
                                    <div class="buy-btn" style="margin-top:20px; width: 100%; ">
                                        <a v-bind:href="'../clase/'+modulo.CLASES.ID_CLASE"> <button
                                                class="button button-enroll-course btn btn-primary">
                                                Continuar
                                            </button>
                                        </a>
                                    </div>
                                </div>


                            </div>
                            <!-- Course Sidebar end -->
                        </div>


                    </div>
                </div>
        </section>

    </div>

</div>
<br> <br>