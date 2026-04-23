<?php
use PHPixie\Slice;

// error_reporting(E_ALL);
// ini_set("display_errors",1);

$permalink = @$_REQUEST["permalink"];
$opts = [
  "http" => [
    "method" => "GET",
    "header" =>
      "token: " . $token . " \r\n"
  ]
];

$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver . '/public/cursos/curso_permalink_temario/?permalink=' . $permalink, false, $context);
$curso = json_decode($response);
// var_dump($global_public_repo);
//var_dump($curso['COSTOS']);
$response = file_get_contents($global_apiserver . '/public/cursos/cursos/', false, $context);
$cursos = json_decode($response, true);



?>

<script type="text/javascript">
  <?php
  echo "var permalink = '" . $permalink . "'; ";
  echo "var global_public_repo ='" . $global_public_repo . "'; ";
  ?>
</script>

<div id="vue-cursolinea">
  <!-- version web -->
  <div class="d-none d-md-block">
    <div class="dropins1">
      <div class="colum1">
        <p class="cat1">Categoría: Cursos en línea</p>
        <div class="tallerdiv1">
          <p class="titletaller1">
            <?= $curso->NOMBRE ?>
          </p>
        </div>
        <p class="subtaller">
          <?= $curso->RESUMEN ?>
        </p>
        <p class="texttaller">
          <?php
          // Obtener la descripción del curso y filtrarlo
          $descripcion_curso = $curso->DESCRIPCION;
          $descripcion_pura = strip_tags(str_replace('&nbsp;', '', $descripcion_curso));

          echo $descripcion_pura;
          ?>
        </p>

        <div class="tallerdiv1">
          <i class="fas fa-calendar-day" style="font-size: 24px; margin-right: 10px; margin-top: 5px"
            style="align-self: center;"></i>
          <p class="itemtaller" style="margin-right: 10px; align-self: center; margin-bottom: 15px;">Duración:
            <?= $curso->DURACION ?>
          </p>
          <!--i class="lar la-clock" style="font-size: 28px; margin-right: 10px;"></i>
          <p class="itemtaller">Requisitos:
            <?= $curso->REQUISITOS ?>
          </p-->
          <i class='fas fa-chalkboard-teacher' style="font-size: 24px; margin-right: 10px; margin-top: 5px"></i>
          <p class="itemtaller2" style="margin-right: 10px; align-self: center; margin-bottom: 15px;"> Creditos:
            <?= $curso->CREDITOS ?>
          </p>
          <?php
          session_start(); // Asegúrate de iniciar la sesión al principio del archivo si aún no lo has hecho
          
          if ($_SESSION["logged_in"] == "true") {
            // Usuario no ha iniciado sesión
            ?>
            <a href="<?php echo $ref_rel; ?> compra-curso/<?= $permalink; ?>" style="margin-left: auto; margin-right: 0;"
              class="btn3">Inscribirme</a>
            <?php
          } else {
            ?>
            <a data-open="exampleModal1" class="btn3" style="margin-left: auto; margin-right: 0;">Inscribirme</a>
            <div class="small reveal" id="exampleModal1" data-reveal>
              <h2 class="titletaller1" style="margin-top: 3%; margin-left: 3%; margin-right: 3%;">Inicia sesión para
                inscibirte al curso</h2>
              <div class="row botones" style="margin-top: 7%; margin-bottom: 3%;">
                <a data-close aria-label="Close modal" class="btn1">Cancelar</a>
                <a href="<?php echo $ref_rel; ?>login?compra-curso=<?= $permalink; ?>" class="btn3">Ir a login</a>
              </div>
              <button class="close-button" data-close aria-label="Close modal" type="button">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <?php
          }
          ?>
        </div>


        <p class="itemprecio pt-2">$
          <?= $curso->COSTO ?> MXN
        </p>
        <ul class="accordion" data-accordion data-allow-all-closed="true"
          style="width: 100%; margin-top: auto; margin-bottom: 0px; padding-top: 20px;">
          <li class="accordion-item borders" data-accordion-item>
            <a class="accordion-title" style="color: #90A692 !important; margin-left: 3%;">
              TEMARIO
            </a>
            <div class="accordion-content" data-tab-content
              style="border-color: transparent; background-color: transparent;">
              <ul>
                <?php foreach ($curso->TEMARIO as $key => $seccion): ?>
                  <li class="descripcion">
                    <?= $seccion->NOMBRE ?>
                  <?php endforeach; ?>
              </ul>
            </div>
          </li>
        </ul>
      </div>
      <div class="colum2">
        <?php
        if ($curso->IMAGEN != '') {
          echo '
        <div class="image-container">
          <img src=" ' . $global_public_repo . '/' . $curso->IMAGEN . '" alt="Imagen del curso">
        </div>';
        } else {
          echo '<div class="image-container">
          <img src="' . $ref_rel . 'assets/images/No-image.png" alt="Imagen no disponible">
        </div>';
        }
        ?>
        <div class="botones">
          <a href="#" class="btn1">Agendar una llamada</a>
          <a href="https://wa.me/5538999297" class="btn1">Solicitar información</a>
        </div>
      </div>
    </div>
    <h1 class="otrostalleresfont align-self-center">Otros talleres</h1>
    <hr style="width: 20%; border: 1px solid #9099A6;">
    <div class="orbit" role="region" aria-label="Otros cursos" data-orbit style="margin-bottom: 5%;">
      <div class="orbit-wrapper">
        <ul class="orbit-container" style="min-height: 650px;">
          <?php
          $grupos_cursos = array_chunk($cursos, 3);

          $first_active = 0;

          foreach ($grupos_cursos as $grupo) {
            if ($first_active == 0) {
              echo '<li class="is-active orbit-slide">
              <div class="row row-cols-1 row-cols-md-3 g-4 mt-5 mb-5">';
              $first_active = 1;
            } else {
              echo '<li class="orbit-slide">
                  <div class="row row-cols-1 row-cols-md-3 g-4 mt-5 mb-5">';
            }
            foreach ($grupo as $cursoelement) {
              echo '<div class="col">
                          <div class="card carddesktop2" style="height:100%">
                            <div class="video"
                              style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                               <div
                              style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                <a href="' . $cursoelement["PERMALINK"] . '">
                                  <img src="' . $global_public_repo . '/' . $cursoelement["IMAGEN"] . '" style="width: 100%; height: 100%; object-fit: cover;">
                                </a>
                              </div>
                            </div>
                            <div class="card-body">
                            <div class="card-body-up" style="display: flex; flex-direction: column;">
                              <h5 class="card-title">' . $cursoelement["NOMBRE"] . '</h5>
                              <p class="card-text">' . $cursoelement["RESUMEN"] . '</p>
                              <div class="row mt-auto" style="display: flex; justify-content: space-between;">
                                  <p style="font-size: 17px; font-weight: bolder; color: #8E7E9F !important; margin: 0;">$ ' . $cursoelement["COSTO"] . ' MXN</p>
                                  <button type="button" class="btn4" onclick="window.location.href=\'' . $cursoelement["PERMALINK"] . '\';"> Más información</button>
                              </div>
                            </div>
                            <hr>
                            <div class="tallerdiv1" style="flex-direction: column;">
                            <div class="row" style="margin-left: 0px" >
                              <i class="fas fa-calendar-day" style="font-size: 16px; margin-right: 15px; margin-top: 5px"></i>
                              <p class="itemtaller" style="margin-right: 10px; margin-top: 7px; align-self: center;">Duración:
                              ' . $cursoelement["DURACION"] . '
                              </p>
                            </div>
                            <div class="row" style="margin-left: 0px" >
                              <i class= "fas fa-chalkboard-teacher" style="font-size: 16px; margin-right: 10px; margin-top: 5px"></i>
                              <p class="itemtaller2" style="margin-right: 10px; margin-top: 7px; align-self: center;"> Creditos:
                              ' . $cursoelement["CREDITOS"] . '
                              </p>
                            </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      ';
            }
            echo '</div></li>';
          }
          ?>
        </ul>
      </div>
      <nav class="orbit-bullets">
        <button class="is-active" data-slide="0"></button>
        <?php
        $countergroup = 1;
        while ($countergroup < sizeof($grupos_cursos)) {
          echo '<button data-slide="' . $countergroup . '"></button>';
          $countergroup++;
        }
        ?>
      </nav>
    </div>
  </div>

  <!-- Version movil -->
  <div class="d-md-none">
    <div class="pl-2 pr-2 pt-3">
      <div class="cabeza-contenido">
        <div class="reproductor-video">
          <?php
          if ($curso->IMAGEN != '') {
            echo '
                <div class="image-container2">
                  <img src="' . $global_public_repo . '/' . $curso->IMAGEN . '" alt="Imagen del curso">
                </div>';
          } else {
            echo
              '<div class="image-container2">
                  <img src="' . $ref_rel . 'assets/images/No-image.png" alt="Imagen no disponible" >
                </div>';
          }
          ?>
        </div>
      </div>
      <div>
        <p class="categoria texto-morado">Categoría: Cursos en línea</p>
      </div>
      <div class="contenedor-titulo">
        <h1 class="titulo-principalcursom">
          <?= $curso->NOMBRE ?>
        </h1>

      </div>
      <h4 class="sub-titulocursom">
        <?= $curso->RESUMEN ?>
      </h4>
    </div>

    <div class="contenido-principal">
      <p class="descripcion">
        <?php
        // Obtener la descripción del curso y filtrarlo
        $descripcion_curso = $curso->DESCRIPCION;
        $descripcion_pura = strip_tags(str_replace('&nbsp;', '', $descripcion_curso));

        echo $descripcion_pura;
        ?>
      </p>
      <div class="info">
        <div class="lista">
          <i class="fas fa-calendar fa-lg pr-2" style="color:#929AA6"></i>
          <span class="texto-morado">Duración:
            <?= $curso->DURACION ?>
          </span>
        </div>
        <div class="lista">
        </div>
        <div class="lista">
          <img class="pr-2 icono" src="<?= $ref_rel; ?>assets/images/horarioicono.png"></img>
          <span class="texto-morado">Créditos:
            <?= $curso->CREDITOS ?>
          </span>
        </div>

      </div>
      <div class="precio texto-morado">
        $
        <?= $curso->COSTO ?> MXN
      </div>
      <?php
      if ($_SESSION["logged_in"] == "true") {
        // Usuario no ha iniciado sesión
        ?>
        <a href="<?php echo $ref_rel; ?> compra-curso/<?= $permalink; ?>" class="boton-inscripcion"
          style="margin-bottom: 3%;">
          Inscribirme</a>
        <?php
      } else {
        ?>
        <button class="boton-inscripcion" style="margin-bottom: 3%;" data-open="exampleModal2">
          INSCRIBIRME
        </button>
        <div class="small reveal" id="exampleModal2" data-reveal>
          <div style="margin-left: 3%; margin-right: 3%;">
            <h2 class="titletaller1" style="margin-top: 3%; font-size: 24px;">Inicia sesión para
              inscibirte al curso</h2>
            <div style="margin-top: 7%; margin-bottom: 3%; justify-content: space-between;">
              <a data-close aria-label="Close modal" class="btn1" style="margin-bottom: 3%;">Cancelar</a>
              <a href="<?php echo $ref_rel; ?>login?compra-curso=<?= $permalink; ?>" class="btn3">Ir a login</a>
            </div>
          </div>
          <button class="close-button" data-close aria-label="Close modal">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <?php
      }
      ?>
      <div>
        <ul class="accordion" data-accordion data-allow-all-closed="true" style="width: 100%; padding-top: 20px;">
          <li class="accordion-item borders" style="font-size: 16px;" data-accordion-item>
            <a class="accordion-title" style="color: #90A692 !important; margin-left: 3%;">
              TEMARIO
            </a>

            <div class="accordion-content" data-tab-content
              style="border-color: transparent; background-color: transparent;">
              <ul>
                <?php foreach ($curso->TEMARIO as $key => $seccion): ?>
                  <li class="descripcion">
                    <?= $seccion->NOMBRE ?>
                  <?php endforeach; ?>
              </ul>

            </div>
          </li>
        </ul>
      </div>
      <div class="contenedor-temario">
        <a href="#" class="boton-temario">AGENDAR UNA LLAMADA</a>
        <a href="https://wa.me/5538999297" class="boton-temario">SOLICITAR INFORMACIÓN</a>
      </div>
    </div>
  </div>
  <h1 class="otrostalleresm"> Otros talleres</h1>
  <hr class="otrostalleresline">
  <div class="orbit" role="cursos" data-orbit>
    <div class="orbit-wrapper">
      <div class="orbit-controls">
        <button class="orbit-previous"><i class="fas fa-chevron-left" style="color: #A690A4;"></i></button>
        <button class="orbit-next" style="background-color: transparent;"><i class="fas fa-chevron-right"
            style="color: #A690A4;"></i></button>
      </div>
      <ul class="orbit-container" style="height: 700px; padding-bottom: 50px;">
        <?php
        $first_active = 0;

        foreach ($cursos as $cursoelementm) {
          if ($first_active == 0) {
            echo '<li class="orbit-slide is-active">';
            $first_active = 1;
          } else {
            echo '<li class="orbit-slide">';
          }
          echo '
                <div class="card carddesktop2m">
                  <div style="margin-left: 5%; margin-right: 5%;">
                    <div style="width: 100%; height: 200px !important; margin-top: 5%;">
                      <a href="' . $cursoelementm["PERMALINK"] . '">  
                        <img src="' . $global_public_repo . '/' . $cursoelementm["IMAGEN"] . '" style="width: 100%; height: 100%; object-fit: cover;">
                      </a>
                    </div>
                    <div style="display:flex; flex-direction: column; height: 335px;">
                      <h1 class="cursocarruseltitulom pt-1">' . $cursoelementm["NOMBRE"] . '</h1>
                      <p class="cursocarruseldescripcionm">' . $cursoelementm["RESUMEN"] . '</p>
                      <div style="margin-top: auto; align-content: end; ">
                        <h4 class="priceotrocursom"> $ ' . $cursoelementm["COSTO"] . ' MXN</h4>
                        <button class="button otrocursobuttonm" onclick="window.location.href=\'' . $cursoelementm["PERMALINK"] . '\';">MÁS INFORMACIÓN</button>
                      </div>
                    </div>
                    <hr style="margin-top: 0px;">
                    <div class="tallerdiv1" style="flex-direction: column;">
                      <div class="row" style="margin-left: 0px" >
                        <i class="fas fa-calendar-day" style="font-size: 18px; margin-right: 15px; margin-top: 5px"></i>
                        <p class="itemtaller" style="margin-right: 10px; margin-top: 7px;">Duración: ' . $cursoelementm["DURACION"] . '</p>
                      </div>
                      <div class="row" style="margin-left: 0px" >  
                        <i class="fas fa-chalkboard-teacher" style="font-size: 16px; margin-right: 10px; margin-top: 5px"></i>
                        <p class="itemtaller2" style="margin-right: 10px; margin-top: 7px;"> Créditos: ' . $cursoelementm["CREDITOS"] . '</p>
                      </div>
                  </div>
                </div>
              </li>';
        }
        ?>
      </ul>
    </div>
  </div>
</div>
</div>