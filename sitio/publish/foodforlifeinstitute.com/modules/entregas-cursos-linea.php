<?php

$opts = [
    "http" => [
        "method" => "GET",
        "header" =>
            "token: " . $_SESSION["token"] . " \r\n"
    ]
];
$context = stream_context_create($opts);
if ($_SESSION["usuario"] == null || $_SESSION["logged_in"] != "true") {
    echo '<script> window.location = "./login";</script>';
    die();
}
$user = $_SESSION["usuario"];
$response = file_get_contents($global_apiserver . '/public/webinars/usuario_by_email/?email=' . $email, false, $context);
$usuario = json_decode($response);
// var_dump($usuario);
if ($usuario != null) {
    if ($usuario->response == "success") {
        $id = $usuario->data->ID;
    } else {
        echo '<script> window.location = "./login";</script>';
        die();
    }
} else {
    echo '<script> window.location = "./login";</script>';
    die();
}

$response = file_get_contents($global_apiserver . '/public/cursos/cursos_linea/usuario/?id=' . $id, false, $context);
$cursos = json_decode($response);
// $response = file_get_contents($global_apiserver . '/public/webinars/cursos/tareas/usuario/?id=' . $id, false, $context);
// $tareas = json_decode($response);
// var_dump($cursos);
// var_dump($global_apiserver);
?>

<div class="d-none d-md-block">
    <section class="edutim-course-single edutim-course-content pb-4" style="background-color: rgb(237, 240, 237);">
        <div class="container" style="max-width: 75%; padding-top: 35px;">
            <div class="">
                <div class="widget widget_categories mt-4">
                    <h1>Entregas cursos en línea</h1>
                </div>
                <?php foreach ($cursos->data as $key => $curso) {
                    $response = file_get_contents($global_apiserver . '/public/cursos/modulos_curso/?id_curso=' . $curso->ID, false, $context);
                    $modulos = json_decode($response);
                    ?>
                    <ul class="accordion" data-accordion data-allow-all-closed="true"
                        style="width: 100%; margin-top: auto; margin-bottom: 0px; padding-top: 20px;">
                        <li class="accordion-item borders" data-accordion-item>
                            <a class="accordion-title" style="color: #90A692 !important; margin-left: 3%; font-size:1rem">
                                <?= $curso->NOMBRE ?>
                            </a>
                            <div class="accordion-content" data-tab-content
                                style="border-color: transparent; background-color: transparent;">
                                <ul style="list-style: none;">
                                    <div class="row row-cols-2 d-flex justify-content-center row-cols-lg-4">
                                        <?php foreach ($modulos->data as $key => $modulo) {
                                            foreach ($modulo->CLASES as $key => $clase) {
                                                $response = file_get_contents($global_apiserver . '/public/cursos/obtener_evidencias/?id_clase=' . $clase->ID, false, $context);
                                                $evidencias = json_decode($response);
                                                $filtered = array_filter($evidencias->data, function ($value) use ($id) {
                                                    return $value->ID_USUARIO == $id;
                                                });
                                                ?>
                                                <div class="col mt-4">
                                                    <li class="descripcion h-100">
                                                        <div class="card card-custom h-100 d-flex align-items-center align-self-center"
                                                            onclick="location.href = '<?= $ref_rel ?>clase/<?= $clase->ID ?>'"
                                                            style="cursor:pointer">
                                                            <div class="row d-flex h-100">
                                                                <div class="cell small-10 textodet2">
                                                                    <div class="row d-flex">
                                                                        <div class="col">
                                                                            <p><b>Clase:</b> <?= $clase->NOMBRE ?> </p>
                                                                            <p><b>Módulo:</b> <?= $modulo->NOMBRE ?></p>
                                                                        </div>
                                                                        <div class="col">
                                                                            <?php if (count($filtered) != 0) {
                                                                                // var_dump(reset($filtered));
                                                                                ?>
                                                                                <p><b>Estado:</b> <span>Entregada <i
                                                                                            class="fas fa-check"></i></span></p>
                                                                                <p><b>Fecha Entrega:</b> <br>
                                                                                    <?= reset($filtered)->FECHA_CREACION ?>
                                                                                </p>

                                                                                <?php
                                                                            } else {
                                                                                ?>
                                                                                <p><b>Estado:</b> Pendiente</p>

                                                                                <?php
                                                                            } ?>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </div>
                                            <?php }
                                        } ?>
                                    </div>

                                </ul>
                            </div>
                        </li>
                    </ul>
                <?php } ?>
            </div>
        </div>
    </section>
</div>