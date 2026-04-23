<?php

use PHPixie\Slice;

// Error reporting (descomentar para debug)
// error_reporting(E_ALL);
// ini_set("display_errors",1);

$permalink = @$_REQUEST["permalink"];

$opts = [
    "http" => [
        "method" => "GET",
        "header" => "token: " . $token . " \r\n"
    ]
];

$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/cursos/curso_permalink_temario/?permalink=' . $permalink, false, $context);
$curso = json_decode($response);

$response = file_get_contents($global_apiserver . '/public/cursos/cursos/', false, $context);
$cursos = json_decode($response, true);

$costo_valor = isset($curso->COSTO) ? (float)str_replace(',', '', $curso->COSTO) : 0;
$porcentaje_descuento_valor = isset($curso->PORCENTAJE_DESCUENTO) ? (float)str_replace(',', '', $curso->PORCENTAJE_DESCUENTO) : 0;

$precio_original_valor = null;
if(isset($curso->PRECIO_ORIGINAL) && $curso->PRECIO_ORIGINAL !== null && $curso->PRECIO_ORIGINAL !== '')
{
    $precio_original_valor = (float)str_replace(',', '', $curso->PRECIO_ORIGINAL);
}
elseif($porcentaje_descuento_valor > 0 && $costo_valor > 0)
{
    $precio_original_valor = $costo_valor / (1 - ($porcentaje_descuento_valor / 100));
}

$precio_con_descuento = number_format($costo_valor, 2);
$precio_original = $precio_original_valor !== null ? number_format($precio_original_valor, 2) : null;
$porcentaje_descuento = number_format($porcentaje_descuento_valor, 0);

$mostrar_descuento = $porcentaje_descuento_valor > 0 && $precio_original_valor !== null && $precio_original_valor > $costo_valor;
?>

<script type="text/javascript">
    <?php
    echo "var permalink = '" . $permalink . "'; ";
    echo "var global_public_repo ='" . $global_public_repo . "'; ";
    ?>
</script>

<div id="curso-linea-detalle" class="curso-detalle-container">
    <div class="curso-linea-grid">
        <div>
            <div class="curso-info-columna">
                <div class="curso-card">
                    <div class="categ-curso">
                        <p class="categoria-curso">Cursos en línea</p>
                    </div>

                    <!--Video-->
                    <div class="media-container" v-if="curso">
                        <?php
                        if ($curso->IMAGEN != '') {
                            echo '<img src="' . $global_public_repo . '/' . $curso->IMAGEN . '" alt="Imagen del curso" class="imagen-curso">';
                        } else {
                            echo '<img src="' . $ref_rel . 'assets/images/No-image.png" alt="Imagen no disponible" class="imagen-curso">';
                        }
                        ?>
                    </div>

                    <h1 class="titulo-curso"><?= $curso->NOMBRE ?></h1>

                    <!--<h4 class="resumen-curso"><?= $curso->RESUMEN ?></h4>-->

                    <p class="descripcion-curso">
                        <?php
                        $descripcion_curso = $curso->DESCRIPCION;
                        $descripcion_pura = strip_tags(str_replace('&nbsp;', '', $descripcion_curso));
                        echo $descripcion_pura;
                        ?>
                    </p>

                    <!-- Modalidad -->
                    <div class="curso-detalles">
                        <i class="fas fa-video"></i>
                        <span v-else>Formato: Curso en línea autoguiado</span>
                    </div>

                    <a href="<?php echo $ref_rel; ?>compra-curso?permalink=<?= $permalink; ?>" class="btn-llamada btn-llamada-movil">
                        Inscribirme
                    </a>
                    <!--<div class="boton-inscripcion-container">
                        <?php
                        session_start();
                        if ($_SESSION["logged_in"] == "true") {
                        ?>
                            <a href="<?php echo $ref_rel; ?>compra-curso?permalink=<?= $permalink; ?>" class="btn-inscribirme">
                                Inscribirme
                            </a>
                        <?php
                        } else {
                        ?>
                            <a href="<?php echo $ref_rel . "login?" . http_build_query(['redirect' => 'compra-taller', 'permalink' => $permalink]); ?>" class="btn-inscribirme">
                                Inscribirme ahora
                            </a>
                        <?php
                        }
                        ?>
                    </div>-->
                </div>
            </div>

            <div class="temario-container">
                <h3 class="temario-titulo">TEMARIO</h3>
                <?php if (!empty($curso->TEMARIO)): ?>
                    <ul class="temario-lista">
                        <?php foreach ($curso->TEMARIO as $index => $seccion): ?>
                            <li class="temario-item">
                                <div class="temario-bloque">
                                <span class="num-temario"><?= $index + 1 ?></span>
                                <span class="temario-texto"><?= $seccion->NOMBRE ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="fecha-item">
                        <div class="icono-cuadrado">
                            <i class="fa-regular fa-file-lines"></i>
                        </div>
                        <div>
                            <strong>No hay temario disponible</strong>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Columna derecha - imagen/video -->
        <div class="curso-media" v-if="curso">
            <div class="media-container">
                <?php
                if ($curso->IMAGEN != '') {
                    echo '<img src="' . $global_public_repo . '/' . $curso->IMAGEN . '" alt="Imagen del curso" class="imagen-curso">';
                } else {
                    echo '<img src="' . $ref_rel . 'assets/images/No-image.png" alt="Imagen no disponible" class="imagen-curso">';
                }
                ?>
            </div>
            <div class="precio-curso-card">
                <p class="precio-card-titulo">
                    <?php if ($mostrar_descuento): ?>
                    Precio con descuento
                    <?php else: ?>
                    Precio
                    <?php endif; ?>
                </p>
                <p class="precio-card-valor">$ <?= $precio_con_descuento ?> MXN</p>
                <?php if ($mostrar_descuento): ?>
                <div class="precio-card-detalle">
                    <div class="precio-card-item">
                        <span class="precio-card-label">Precio original</span>
                            <span class="precio-card-text precio-card-text-original">$ <?= $precio_original ?> MXN</span>
                    </div>
                    <div class="precio-card-item">
                        <span class="precio-card-label">Descuento</span>
                        <span class="precio-card-text"><?= $porcentaje_descuento ?>%</span>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="botones-contacto mt-0">
                <!--Redirigir a la pagina de cursos aun sin estar logueado-->
                <a href="<?php echo $ref_rel; ?>compra-curso?permalink=<?= $permalink; ?>" class="btn-llamada btn-llamada-desktop">
                    Inscribirme
                </a>
                <a href="https://wa.me/5538999297" class="btn-whatsapp">Solicitar información</a>
            </div>

            <!-- Detalles del curso -->
            <div class="info-curso-detalle">
                <div class="detalle-item">
                    <div class="icono-circulo">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <p>Duración</p>
                        <strong><span><?= $curso->DURACION ?></span></strong>
                    </div>
                </div>
                <div class="detalle-item">
                    <div class="icono-circulo">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div>
                        <p>Créditos</p>
                        <strong><span><?= $curso->CREDITOS ?></span></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
