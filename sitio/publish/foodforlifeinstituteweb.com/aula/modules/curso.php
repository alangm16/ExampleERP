<?php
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
$reponse = file_get_contents($global_apiserver . '/public/webinars/cursos_by_categoria/?cat=2', false, $context);
$talleres = json_decode($reponse, true)["data"];
$response = file_get_contents($global_apiserver . '/public/cursos/cursos/', false, $context);
$cursos = json_decode($response, true);
//var_dump($cursos);
$num_talleres = count($talleres);
$num_cursos = count($cursos);


$curso = get_webinars_webinar($token, $permalink);

// var_dump($global_public_repo);
//var_dump($curso['COSTO']);

?>
<style>
  .modalidad {
    text-transform: none !important;
    color: #000;
    text-align: center;
  }
</style>


<script type="text/javascript">
  <?php
  if ($curso == null) {
    echo "window.location.replace('../inicio.php');";
  }
  echo "var permalink = '" . $permalink . "'; ";
  echo "var categoria = '" . $curso['ID_CATEGORIA'] . "'; ";
  echo "var pdf = '" . $curso['BROCHURE_PDF'] . "'; ";
  echo "var global_public_repo ='" . $global_public_repo . "'; ";
  ?>
</script>

<div id="vue-taller">
  <div class="d-none d-md-block">
    <div class="dropins1">
      <div class="colum1">
        <div v-if="curso.ID_CATEGORIA == 2">
          <p class="cat1">Categoría: Talleres</p>
        </div>
        <div v-else-if="curso.ID_CATEGORIA == 3">
          <p class="cat1">Categoría: Talleres</p>
        </div>
        <div v-else-if="curso.ID_CATEGORIA == 1">
          <p class="cat1">Categoría: Diplomados</p>
        </div>
        <div v-else-if="curso.ID_CATEGORIA == 4">
          <p class="cat1">Categoría: Exposición</p>
        </div>
        <div v-else-if="curso.ID_CATEGORIA == 5">
          <p class="cat1">Categoría: Congreso</p>
        </div>
        <div class="tallerdiv1">
          <p class="titletaller1">{{curso.NOMBRE}}</p>
          <div class="mas-vendidocurso mr-0">
            <img class="pr-1" src="<?= $ref_rel; ?>assets/images/badge.png" alt="Icono"></img>
            <span class="texto-morado" style="font-weight:600">Más vendidos</span>
          </div>
        </div>
        <p class="subtaller">{{curso.DESCRIPCION_CORTA}}</p>
        <p class="texttaller">{{descripcion_l_filtrada}}</p>

        <div class="tallerdiv1" style="justify-content: flex-start !important;">
          <i class="las la-calendar-day" style="font-size: 28px; margin-right: 10px;"></i>
          <p class="itemtaller2" style="margin-right: 10px;">Fechas: {{fechas}}</p>
          <i class="lar la-clock" style="font-size: 28px; margin-right: 10px;"></i>
          <p class="itemtaller2">Horario: {{ horario }}</p> </br>
        </div>
        <div class="tallerdiv1" style="justify-content: flex-start !important;">
          <i class='fas fa-chalkboard-teacher' style="font-size: 20px; margin-right: 10px;"></i>
          <div v-if="curso.MODALIDAD_ASISTENCIA == 'zoom'">
            <p class="itemtaller2"> Formato: En línea (zoom) en vivo</p>
          </div>
          <div v-else-if="curso.MODALIDAD_ASISTENCIA == 'presencial'">
            <p class="itemtaller2"> Formato: Presencial. Imparte Mónica Strauss</p>
          </div>
          <div v-else>
            <p class="itemtaller2"> Formato: Presencial y en línea</p>
          </div>
        </div>
        <p class="itemprecio">$ {{ curso.COSTO.COSTO }} MXN</p>
        <?php
        session_start(); // Asegúrate de iniciar la sesión al principio del archivo si aún no lo has hecho
        
        if ($_SESSION["logged_in"] == "true") {
          // Usuario no ha iniciado sesión
          ?>
          <a href="<?php echo $ref_rel; ?> compra-taller/<?= $permalink; ?>" class="btn-c-green btn3">Inscribirme</a>
          <?php
        } else {
          ?>
          <a data-open="exampleModal1" class="btn-c-green btn3">Inscribirme</a>
          <div class="small reveal" id="exampleModal1" data-reveal>
            <h2 class="titletaller1" style="margin-top: 3%; margin-left: 3%; margin-right: 3%;">Inicia sesión para
              inscibirte al curso</h2>
            <div class="row botones row-btns" style="margin-top: 7%; margin-bottom: 3%;">
              <a data-close aria-label="Close modal" class="btn1">Cancelar</a>
              <a href="<?php echo $ref_rel; ?>login?compra-taller=<?= $permalink; ?>" class="btn-c-green btn3">Ir a
                login</a>
            </div>
            <button class="close-button" data-close aria-label="Close modal" type="button">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <?php
        }
        ?>
        <ul class="accordion" data-accordion data-allow-all-closed="true"
          style="width: 100%; margin-top: auto; margin-bottom: 0; padding-top: 20px;">
          <li class="accordion-item borders" data-accordion-item>
            <a class="accordion-title" style="color: #90A692 !important; margin-left: 3%;">
              TEMARIO
            </a>
            <div class="accordion-content" data-tab-content
              style="border-color: transparent; background-color: transparent;">
              <ul>
                <!-- Aquí se iterará sobre curso.TEMARIO con Vue.js -->
                <li v-for="temario in curso.TEMARIO" class="descripcion">{{ temario.NOMBRE }}</li>
              </ul>
            </div>
          </li>
        </ul>
      </div>
      <div class="colum2">
        <div v-if="curso.LINK_VIDEO == null">
          <div v-if="curso.IMAGEN != null" class="reproductor-video">
            <img style="width: 100%; height: 100%;" :src="'<?= $global_public_repo ?>/' + curso.IMAGEN">
          </div>
          <div v-else class="reproductor-video">
            <img style="width: 100%; height: 100%;" src="<? $ref_rel; ?>assets/images/No-image.png"
              alt="Imagen no disponible">
          </div>
        </div>
        <div v-else class="reproductor-video">
          <video style="width: 100%; height: 100%;" controls>
            <source :src="videoSrc" type="video/mp4">
          </video>
        </div>
        <div class="botones pt-5">
          <a class="btn1">Agendar una llamada</a>
          <a href="https://wa.me/5538999297" class="btn1">Solicitar información</a>
        </div>
      </div>
    </div>

    <h1 class="otrostalleresfont align-self-center">Otros talleres</h1>
    <hr style="width: 20%; border: 1px solid #9099A6;">
    <div class="orbit" role="region" aria-label="Otros cursos" data-orbit style="margin-bottom: 7%;">
      <div class="orbit-wrapper">
        <ul class="orbit-container" style="min-height: 700px;">
          <?php
          $current_date = date("Y-m-d");
          $talleres_filtered = array();
          function proxima_fecha($a, $b)
          {
            if (isset($a["FECHA_INICIO"]) == false) {
              return PHP_INT_MAX;
            }
            if (strtotime($a["FECHA_INICIO"]) == false) {
              return PHP_INT_MAX;
            }
            return strtotime($a["FECHA_INICIO"]) > strtotime($b["FECHA_INICIO"]);
          }

          foreach ($talleres as $taller) {
            if ((strtotime($taller["FECHA_INICIO"]) > strtotime($current_date) || isset($taller["FECHA_INICIO"]) == false) && $taller["ID"] != $curso["ID"]) {
              array_push($talleres_filtered, $taller);
            }
          }

          usort($talleres, 'proxima_fecha');
          $not_null_array = array_filter($talleres, function ($item) {
            return $item['FECHA_INICIO'] != null;
          });

          $null_array = array_filter($talleres, function ($item) {
            return $item['FECHA_INICIO'] == null;
          });
          $talleres = array_merge($not_null_array, $null_array);
          $grupos_talleres = array_chunk($talleres, 3);

          $first_active = 0;

          foreach ($grupos_talleres as $grupo) {
            if ($first_active == 0) {
              echo '<li class="is-active orbit-slide">
              <div class="row row-cols-1 row-cols-md-3 g-4 mt-5 mb-5">';
              $first_active = 1;
            } else {
              echo '<li class="orbit-slide">
                  <div class="row row-cols-1 row-cols-md-3 g-4 mt-5 mb-5">';
            }
            foreach ($grupo as $taller) {
              $response = file_get_contents($global_apiserver . '/public/webinars/webinar/?permalink=' . $taller["ID"], false, $context);
              $DATOS_TALLER = json_decode($response, true)["data"];
              $fechas = $taller["FECHA_INICIO"] ? $taller["FECHA_INICIO"] : 'Sin fechas disponibles';
              $precio_taller = $DATOS_TALLER['COSTO']['COSTO'];
              echo '<div class="col">
                          <div class="card carddesktop" style="height:100%">
                            <div class="video"
                              style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                               <div
                              style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                <a href="' . $taller["PERMALINK"] . '">
                                  <img src="' . $global_public_repo . '/' . $taller["IMAGEN"] . '" style="width: 100%; height: 100%; object-fit: cover;">
                                </a>
                              </div>
                            </div>
                            <div class="card-body">
                            <div class="card-body-up" style="display: flex; flex-direction: column;">
                              <h5 class="card-title">' . $taller["NOMBRE"] . '</h5>
                              <p class="card-text">' . $taller["DESCRIPCION_CORTA"] . '</p>
                              <div class="row mt-auto" style="display: flex; justify-content: space-between;">
                                  <p style="font-size: 17px; font-weight: bolder; color: #8E7E9F !important; margin: 0;">$ ' . $precio_taller . ' MXN</p>
                                  <button type="button" class="btn4" onclick="window.location.href=\'' . $taller["PERMALINK"] . '\';"> Más información</button>
                              </div>
                            </div>
                            <hr>
                            <div style="display: flex; align-items: center;">
                              <img src="' . $ref_rel . 'assets/images/calendario.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Fecha de inicio: ' . $fechas . '</p>
                            </div>
                            <div style="display: flex; align-items: center;">
                              <img src="' . $ref_rel . 'assets/images/reloj.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Horario: ' . $taller["HORARIO"] . '</p>
                            </div>
                            <div style="display: flex; align-items: center;">
                              <img src="' . $ref_rel . 'assets/images/formatos.png" width="6%" height="6%"
                                style="margin-right: 10px;">
                              <p style="margin: 0;">Formato: ' . $taller["MODALIDAD_ASISTENCIA"] . '</p>
                            </div>
                          </div>
                        </div>
                      </div>';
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
        while ($countergroup < sizeof($grupos_talleres)) {
          echo '<button data-slide="' . $countergroup . '"></button>';
          $countergroup++;
        }
        ?>
      </nav>
    </div>
  </div>

  <!-- Version movil -->
  <!-- Seccion curso individual Diego curso4.php ffl4.css-->
  <div class="d-md-none">
    <div class="pl-2 pr-2 pt-3">
      <div class="cabeza-contenido">
        <div v-if="curso.LINK_VIDEO == null">
          <div class="reproductor-video">
            <img style="width: 100%; height: 100%;" :src="'<?= $global_public_repo ?>/' + curso.IMAGEN">
          </div>
        </div>
        <div v-else class="reproductor-video">
          <video style="width: 100%; height: 100%;" controls>
            <source :src="videoSrc" type="video/mp4">
          </video>
        </div>
        <div v-if="curso.ID_CATEGORIA == 2">
          <p class="categoria texto-morado">Categoría: Talleres</p>
        </div>
        <div v-else-if="curso.ID_CATEGORIA == 3">
          <p class="categoria texto-morado">Categoría: Talleres</p>
        </div>
        <div v-else-if="curso.ID_CATEGORIA == 1">
          <p class="categoria texto-morado">Categoría: Diplomados</p>
        </div>
        <div v-else-if="curso.ID_CATEGORIA == 4">
          <p class="categoria texto-morado">Categoría: Exposición</p>
        </div>
        <div v-else-if="curso.ID_CATEGORIA == 5">
          <p class="categoria texto-morado">Categoría: Congreso</p>
        </div>

        <div class="contenedor-titulo">
          <h1 class="titulo-principalcursom">{{curso.NOMBRE}}</h1>
          <div class="mas-vendidocursom">
            <img class="pr-1" src="<?= $ref_rel; ?>assets/images/badge.png" alt="Icono"></img>
            <span class="texto-morado" style="font-weight:600">Más vendidos</span>
          </div>
        </div>
        <h4 class="sub-titulocursom">{{curso.DESCRIPCION_CORTA}}</h4>
      </div>

      <div class="contenido-principal">
        <p class="descripcion">{{curso.DESCRIPCION_LARGA.slice(3, -4)}}</p>
        <div class="info">
          <div class="lista">
            <i class="fas fa-calendar fa-lg pr-2" style="color:#929AA6"></i>
            <span class="texto-morado">Fechas: {{fechas}}</span>
          </div>
          <div class="lista">
            <i class="fas fa-clock fa-lg pr-2" style="color:#929AA6"></i>
            <span class="texto-morado">Horario: {{curso.HORARIO}}</span>
          </div>
          <div class="lista">
            <div v-if="curso.MODALIDAD_ASISTENCIA == 'zoom'">
              <img class="pr-2 icono" src="<?= $ref_rel; ?>assets/images/horarioicono.png"></img>
              <span class="texto-morado">Formato: En línea (zoom) en vivo</span>
            </div>
            <div v-else-if="curso.MODALIDAD_ASISTENCIA == 'presencial'">
              <img class="pr-2 icono" src="<?= $ref_rel; ?>assets/images/horarioicono.png"></img>
              <span class="texto-morado">Formato: Presencial. Imparte Mónica Strausss</span>
            </div>
            <div v-else>
              <span class="texto-morado">Formato: Presencial y en línea</span>
            </div>
          </div>

        </div>
        <div class="precio precio-mb texto-morado">
          $ {{curso.COSTO.COSTO}} MXN
        </div>
        <?php
        if ($_SESSION["logged_in"] == "true") {
          // Usuario no ha iniciado sesión
          ?>
          <div class="btn-inscribe-mb">
            <a href="<?php echo $ref_rel; ?> compra-taller/<?= $permalink; ?>" class="boton-inscripcion"
              style="margin-bottom: 3%;">
              Inscribirme</a>
          </div>
          <?php
        } else {
          ?>
          <div class="btn-inscribe-mb">
            <button class="boton-inscripcion" style="margin-bottom: 3%;" data-open="exampleModal2">
              INSCRIBIRME
            </button>
          </div>
          <div class="small reveal" id="exampleModal2" data-reveal>
            <div style="margin-left: 3%; margin-right: 3%;">
              <h2 class="titletaller1" style="margin-top: 3%; font-size: 24px;">Inicia sesión para
                inscibirte al curso</h2>
              <div
                style="margin-top: 7%; margin-bottom: 3%; justify-content: space-between; display: flex; flex-direction: column; align-items: center;">
                <a data-close aria-label="Close modal" class="btn1" style="margin-bottom: 3%;">Cancelar</a>
                <a href="<?php echo $ref_rel; ?>login?compra-taller=<?= $permalink; ?>" class="btn-c-green btn3">Ir a
                  login</a>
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
                  <li v-for="temario in curso.TEMARIO" class="descripcion">{{ temario.NOMBRE }}</li>
                </ul>

              </div>
            </li>
          </ul>
        </div>
        <div class="contenedor-temario">
          <a class="boton-temario">AGENDAR UNA LLAMADA</a>
          <a href="https://wa.me/5538999297" class="boton-temario">SOLICITAR INFORMACIÓN</a>
        </div>
      </div>
    </div>
    <div id="otrostalleresm">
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

            foreach ($talleres as $taller) {
              $response = file_get_contents($global_apiserver . '/public/webinars/webinar/?permalink=' . $taller["ID"], false, $context);
              $DATOS_TALLER = json_decode($response, true)["data"];
              $fechas = $taller["FECHA_INICIO"] ? $taller["FECHA_INICIO"] : 'Sin fechas disponibles';
              $precio_taller = $DATOS_TALLER['COSTO']['COSTO'];
              if ($first_active == 0) {
                echo '<li class="orbit-slide is-active">';
                $first_active = 1;
              } else {
                echo '<li class="orbit-slide">';
              }
              echo '
                <div class="card" style="height: 90%;">
                  <div style="margin-left: 5%; margin-right: 5%; height: auto;">
                    <div style="width: 100%; height: 200px !important; margin-top: 5%;">
                      <a href="' . $taller["PERMALINK"] . '">  
                        <img src="' . $global_public_repo . '/' . $taller["IMAGEN"] . '" style="width: 100%; height: 100%; object-fit: cover;">
                      </a>
                    </div>
                    <div style="min-height: 275px; max-height: 275px; display: flex; flex-direction: column;">
                      <h1 class="cursocarruseltitulom">' . $taller["NOMBRE"] . '</h1>
                      <p class="cursocarruseldescripcionm">' . $taller["DESCRIPCION_CORTA"] . '</p>
                      <div class="row mt-auto" style="display: flex; justify-content: space-between; width: 100%; align-items: end;">
                        <h4 class="priceotrocursom" style="margin: 0; padding: 0;">$ ' . $precio_taller . ' MXN</h4>
                      </div>
                      <div class="row mt-auto" style="display: flex; justify-content: space-between; width: 100%; align-items: end;">
                        <button class="button otrocursobuttonm" style="margin: 0"
                          onclick="window.location.href=\'' . $taller["PERMALINK"] . '\';">MÁS INFORMACIÓN
                          </a></button>
                      </div>
                    </div>
                    <hr>
                    <div class="row align-middle">
                      <div class="icon-container">
                        <i class="fas fa-calendar fa-lg" style="color: #A690A4;"></i>
                        <p class="cursocarruselinfom">Fechas de inicio: ' . $fechas . '</p>
                      </div>
                    </div>

                    <div class="row align-middle">
                      <div class="icon-container">
                        <i class="fas fa-clock fa-lg" style="color: #A690A4;"></i>
                        <p class="cursocarruselinfom">Horario: ' . $taller["HORARIO"] . '</p>
                      </div>
                    </div>

                    <div class="row align-middle pb-2">
                      <div class="icon-container">
                        <img src="' . $ref_rel . 'assets/images/formatoicon.png">
                        <p class="cursocarruselinfom">Formato: ' . $taller["MODALIDAD_ASISTENCIA"] . '</p>
                      </div>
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
</div>


<script>
  <?php echo "var costos = '" . $precio_total . "'; "; ?>
</script>