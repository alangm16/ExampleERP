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

<div class="modal fade in" id="modal-diplomado" tabindex="-1" role="dialog"
  style="background-color: rgb(186 204 165 / 57%)">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body" style="padding: 0px;">
        <div class="container-fluid">
          <div class="row equal">

            <div class="col-md-12" style="padding: 0px 15px; ">
              <button type="button" class="close" data-dismiss="modal"
                style="font-size: 30px; opacity: .7; top: 1%; left: 93%;color: #28340a;">&times;</button>
              <br>
              <br>
              <?php


              echo $curso["FORMULARIO_CUSTOM"];
              ?>



            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="vue-content">

  <section class="page-header">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-8">

          <div class="title-block">
            <br>
            <br>
            <h1><?= $curso['NOMBRE']; ?></h1>
            <ul class="list-inline mb-0">
              <li class="list-inline-item">
                <?= $curso['DESCRIPCION_CORTA'] ?>
              </li>
              <div style="padding:25px" class="row justify-content-center">
                <?php if ($curso['ICONOS'][0]["IMAGEN"] != ""): ?>
                  <img style="padding:20px; max-width: 15%; height: 6em;"
                    src="<?= $global_public_repo . '/' . $curso['ICONOS'][0]["IMAGEN"] ?>" alt="" class="img-fluid">
                <?php endif; ?>
                <?php if ($curso['ICONOS'][1]["IMAGEN"] != ""): ?>
                  <img style="padding:20px;max-width: 15%; height: 6em; "
                    src="<?= $global_public_repo . '/' . $curso['ICONOS'][1]["IMAGEN"] ?>" alt="" class="img-fluid">
                <?php endif; ?>
                <?php if ($curso['ICONOS'][2]["IMAGEN"] != ""): ?>
                  <img style="padding:20px;max-width: 15%; height: 6em;"
                    src="<?= $global_public_repo . '/' . $curso['ICONOS'][2]["IMAGEN"] ?>" alt="" class="img-fluid">
                <?php endif; ?>
              </div>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>


  <section class="page-wrapper edutim-course-single edutim-course-content">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          <nav class="course-single-tabs learn-press-nav-tabs">
            <div class="nav nav-tabs  course-nav" id="nav-tab" role="tablist">
              <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab"
                aria-controls="nav-home" aria-selected="true">Resumen</a>
              <a class="nav-item nav-link" id="nav-topics-tab" data-toggle="tab" href="#nav-topics" role="tab"
                aria-controls="nav-profile" aria-selected="false">Temario</a>
              <a class="nav-item nav-link" id="nav-instructor-tab" data-toggle="tab" href="#nav-instructor" role="tab"
                aria-controls="nav-contact" aria-selected="false">Instructores</a>
              <!-- <a class="nav-item nav-link" id="nav-feedback-tab" data-toggle="tab" href="#nav-feedback" role="tab" aria-controls="nav-contact" aria-selected="false">Calificaciones</a> -->
            </div>
          </nav>
          <div class="tab-content edutim-course-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
              <div class="single-course-details ">
                <h4 class="course-title">Resumen</h4>
                <p>
                  <?= $curso['DESCRIPCION_LARGA'] ?>
                </p>

                <h4 class="course-title">¿Qué aprenderás?</h4>
                <div class="course-widget course-info">
                  <?= $curso['QUE_APRENDERAS']; ?>
                </div>

                <h4 class="course-title">¿A quién está dirigido?</h4>
                <div class="course-widget course-info">
                  <?= $curso['PARA_QUIEN']; ?>
                </div>

                <h4 class="course-title">¿Por qué tomarlo?</h4>
                <div class="course-widget course-info">
                  <?= $curso['PORQUE_TOMARLO']; ?>
                </div>
                <?php if (!is_null($curso['LINK_VIDEO']) && $curso['LINK_VIDEO'] !== ""): ?>
                  <div style="text-align:center;" class="course-widget course-info">
                    <video width="90%" height="315" controls>
                      <source src="<?= $global_public_repo . '/' . $curso['LINK_VIDEO'] ?>" type="video/mp4">
                      <source src="<?= $global_public_repo . '/' . $curso['LINK_VIDEO'] ?>" type="video/mp4">
                      <source src="<?= $global_public_repo . '/' . $curso['LINK_VIDEO'] ?>" type="video/ogg">
                      Your browser does not support the video tag.
                    </video>
                  </div>
                <?php endif; ?>

                <div class="container mt-4 text-center">
                  <a v-if="categoria == 1 || categoria == 2" @click="descargar_pdf()"
                    :class="{ 'btn btn-main': true, 'disabled': pdf == '' }" target="_blank"
                    style="color: white;">Descargar brochure</a>
                  <p v-if="pdf==''" style="opacity: 0.5; font-size: 14px;">
                    No hay brochures disponibles
                  </p>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="nav-topics" role="tabpanel" aria-labelledby="nav-topics-tab">
              <div class="edutim-course-curriculum ">
                <div class="curriculum-scrollable">
                  <ul class="curriculum-sections">
                    <?php foreach ($curso['TEMARIO'] as $key => $seccion): ?>
                      <li class="section">
                        <div class="section-header">
                          <div class="section-left">
                            <h5 class="section-title"><?= $key + 1; ?> - <?= $seccion['NOMBRE'] ?></h5>
                            <p class="section-desc"><?= $seccion['DESCRIPCION'] ?></p>
                          </div>
                        </div>

                        <!-- <ul class="section-content">
                      <li class="course-item has-status course-item-lp_lesson">
                        <a class="section-item-link" href="#">
                          <span class="item-name">Lesson 1</span>
                          <div class="course-item-meta">
                            <span class="item-meta duration">10 min</span>
                            <i class="item-meta course-item-status"></i>
                          </div>
                        </a>
                      </li>
                      <li class="course-item has-status course-item-lp_lesson">
                        <a class="section-item-link" href="#">
                          <span class="item-name">Lesson 2</span>
                          <div class="course-item-meta">
                            <span class="item-meta duration">30 min</span>
                            <i class="item-meta course-item-status"></i>
                          </div>
                        </a>

                      </li>
                      <li class="course-item course-item-lp_quiz course-item-lp_lesson">
                        <a class="section-item-link" href="#">
                          <span class="item-name">Quiz 1</span>
                          <div class="course-item-meta">

                            <span class="item-meta count-questions">14 questions</span>
                            <span class="item-meta duration">10 min</span><i class="fa item-meta course-item-status trans"></i>
                          </div>
                        </a>
                      </li>
                    </ul>
                  </li> -->
                      <?php endforeach; ?>
                  </ul>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="nav-instructor" role="tabpanel" aria-labelledby="nav-instructor-tab">
              <!-- Course instructor start -->
              <?php foreach ($curso['INSTRUCTORES'] as $instructor): ?>
                <div class="courses-instructor">
                  <div class="single-instructor-box">
                    <div class="row align-items-center">
                      <div class="col-lg-4 col-md-4">
                        <div class="instructor-image">
                          <img style="min-width: 70%; max-width: 70%; height: auto; padding: 10px;"
                            src="<?= $global_public_repo . '/' . $instructor['FOTO'] ?>" alt="" class="img-fluid">
                        </div>
                      </div>

                      <div class="col-lg-8 col-md-8">
                        <div class="instructor-content">
                          <h4><a href="#"><?= $instructor["NOMBRE"] ?></a></h4>
                          <span class="sub-title">
                            <p><?= $instructor['TITULO_PROFESIONAL'] ?></p>
                          </span>

                          <p><?= $instructor['DESCRIPCION'] ?></p>

                          <!-- <ul class="user-social-links">
                        <li><a href="#"> <i class="fab fa-facebook"></i></a></li>

                        <li><a href="#"> <i class="fab fa-twitter"></i></a></li>

                        <li><a href="#"> <i class="fab fa-linkedin"></i></a></li>

                        <li><a href="#"> <i class="fab fa-youtube"></i></a></li>
                      </ul> -->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <!-- Conurse  instructor end -->
            <!-- <div class="tab-pane fade" id="nav-feedback" role="tabpanel" aria-labelledby="nav-feedback-tab">
            <div id="course-reviews">
              <h3 class="course-review-head">Calificaciones</h3>
              <ul class="course-reviews-list">
                <li>
                  <div class="course-review">
                    <div class="course-single-review">
                      <div class="row">
                        <div class="col-lg-3 col-md-3">
                          <div class="user-image">
                            <img src="<?= $ref_rel; ?>assets/images/blog/author.jpg" alt="" class="img-fluid">
                          </div>
                        </div>

                        <div class="col-lg-9 col-md-9">
                          <div class="user-content user-review-content">
                            <h4 class="user-name">eduhash</h4>
                            <div class="rating review-stars-rated">
                              <a href="#"><i class="fa fa-star"></i></a>
                              <a href="#"><i class="fa fa-star"></i></a>
                              <a href="#"><i class="fa fa-star"></i></a>
                              <a href="#"><i class="fa fa-star"></i></a>
                              <a href="#"><i class="fa fa-star-half"></i></a>
                            </div>
                            <p class="review-title">Cover all topicc </p>
                            <div class="review-text">
                              <div class="review-content">
                                The course identify things we want to change and then figure out the things that need to be done to create the desired outcome. The course helped me in clearly define problems and generate a wider variety of quality solutions. Support more structures analysis of options leading to better decisions.
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
                <li>
                  <div class="course-review">
                    <div class="course-single-review">
                      <div class="row">
                        <div class="col-lg-3 col-md-3">
                          <div class="user-image">
                            <img src="assets/images/blog/author.jpg" alt="" class="img-fluid">
                          </div>
                        </div>

                        <div class="col-lg-9 col-md-9">
                          <div class="user-content user-review-content">
                            <h4 class="user-name">eduhash</h4>
                            <div class="rating review-stars-rated">
                              <a href="#"><i class="fa fa-star"></i></a>
                              <a href="#"><i class="fa fa-star"></i></a>
                              <a href="#"><i class="fa fa-star"></i></a>
                              <a href="#"><i class="fa fa-star"></i></a>
                              <a href="#"><i class="fa fa-star-half"></i></a>
                            </div>
                            <p class="review-title">Cover all topicc </p>

                            <div class="review-text">
                              <div class="review-content">
                                The course identify things we want to change and then figure out the things that need to be done to create the desired outcome. The course helped me in clearly define problems and generate a wider variety of quality solutions. Support more structures analysis of options leading to better decisions.
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div> -->
          </div>

        </div>

        <div class="col-lg-4">
          <!-- Course Sidebar start -->
          <div class="course-sidebar course-sidebar-2">
            <div class="course-widget course-details-info">
              <div class="course-thumbnail">
                <img src="<?= $global_public_repo . '/' . $curso['IMAGEN'] ?>" alt="" class="img-fluid w-100">
              </div>
              <ul>
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-money-bill"></i>Precio:</span>
                    <a class="d-inline-block">
                      <?php
                      // if(!$curso['COSTOS'])
                      $tag_precio = '<h4 class="course-price"> <span class="price">diplomado</span></h4>';
                      $precio_total = $curso['COSTO']["COSTO"];
                      if ($curso['ID_CATEGORIA'] != '1') { // Esconder precio de los diplomados
                        if ($precio_total):
                          $tag_precio = '<h4 class="course-price"><span class="price" style="font-size: 25px;">$' . $precio_total . ' MXN</span></h4>';
                        else:
                          $tag_precio = '<h4 class="course-price">-</h4>';
                        endif;

                      }
                      echo $tag_precio;
                      ?>
                    </a>
                  </div>
                </li>
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span><i
                        class="far fa-user"></i><?= sizeof($curso['INSTRUCTORES']) > 1 ? 'Instructores:' : 'Instructor:' ?>
                      <?php foreach ($curso['INSTRUCTORES'] as $key => $instructor): ?>
                        <?= $instructor['NOMBRE']; ?>  <?= sizeof($curso['INSTRUCTORES']) - 1 > $key ? ',' : '.' ?>
                      <?php endforeach; ?>
                    </span>
                  </div>
                </li>

                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span><i class="far fa-file-alt"></i>Temas:</span>
                    <?= sizeof($curso['TEMARIO']) ?>
                  </div>
                </li>
                <!-- <li>
                <div class="d-flex justify-content-between align-items-center">
                  <span><i class="fa fa-user"></i>Alumnos:</span>
                  <a href="#" class="d-inline-block">0</a>
                </div> -->
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-calendar"></i>Duración:</span>
                    <?= $curso['DURACION']; ?>
                  </div>
                </li>
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-clock"></i>Horario:</span>
                    <?= $curso['HORARIO']; ?>
                  </div>
                </li>


                <li>
                  <div class="align-items-center">
                    <span><i class="far fa-calendar"></i>Próximas fechas:</span>
                    <?php $fechas = $curso['PROXIMA_FECHA'];
                    echo "<ol class='text-right'>";
                    foreach ($fechas as $fecha) {
                      echo "<li>" . $fecha['FECHA_INICIO'] . "</li>";
                    }
                    echo "</ol>";
                    ?>
                  </div>
                </li>

                <li>
                  <div class="d-flex justify-content-center align-items-center">
                    <span class="modalidad"><i style="color: inherit;" class="fas fa-chalkboard"></i><?php
                    if ($curso["ID_CATEGORIA"] == 1)
                      $webinar = "diplomado";
                    else
                      $webinar = "taller";
                    if ($curso['MODALIDAD_ASISTENCIA'] == "zoom") {
                      echo "Este $webinar es en vivo vía Zoom";
                    } else if ($curso['MODALIDAD_ASISTENCIA'] == "presencial") {
                      echo "Este $webinar es presencial";
                    } else {
                      echo "Este $webinar se puede tomar en línea o presencial";
                    }
                    ?>
                    </span>
                  </div>
                </li>
              </ul>
              <div class="buy-btn">
                <button v-if="categoria == 2 && costos !=''" class="button button-enroll-course btn btn-primary"
                  @click="inscribirse()">
                  Inscribirse
                </button>
              </div>
              <div class="buy-btn">
                <button v-if="categoria == 2 && costos !=''" class="button button-enroll-course btn btn-primary"
                  onclick="window.location.href='https://wa.me/5538999297'">
                  <i class="fab fa-whatsapp"></i> Contactar por WhatsApp
                </button>
              </div>
              <div class="buy-btn">
                <button v-if="categoria == 1" class="buy-btn" @click="modal(<?php echo $pdf; ?>)">
                  ¡Me interesa inscribirme!
                </button>
                <!--  <a v-else="categoria == 1" class="link" @click="modal(<?php echo $pdf; ?>)">
                    Pedir Informes
              </a>    -->
                <a v-else="categoria == 1" class="link"
                  href="https://forms.monday.com/forms/e39cff4698d1a54c83b8229bfc2b623e?r=use1" target="_blank">
                  Pedir Informes
                </a>

                <!-- <button id="btn-abrir-popup"  @click="abrirPopup()" class="button btn btn-primary btn-abrir-popup">Pruebas</button> -->


                <div class="buy-btn">
                  <div v-if="categoria == 1" class="pt-2"> <!-- diplomados -->
                    <?php if ($curso['PROXIMA_FECHA']['FECHA_INICIO'] != NULL): ?>
                      <button class="">
                        Añadir al carrito
                      </button>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <!-- <div class="course-latest">
            <h4>Popular Courses</h4>
            <ul class="recent-posts course-popular">
              <li>
                <div class="widget-post-thumb">
                  <a href="#"><img src="assets/images/course/course-sm1.jpg" alt="" class="img-fluid"></a>
                </div>
                <div class="widget-post-body">
                  <h6> <a href="#">Wordpress Theme Development</a></h6>
                  <h5>$120</h5>
                </div>
              </li>
              <li>
                <div class="widget-post-thumb">
                  <a href="#"><img src="assets/images/course/course-sm2.jpg" alt="" class="img-fluid"></a>
                </div>
                <div class="widget-post-body">
                  <h6> <a href="#">mastering Photoshop for beginners</a></h6>
                  <h5>$100</h5>
                </div>
              </li>
              <li>
                <div class="widget-post-thumb">
                  <a href="#"><img src="assets/images/course/course-sm3.jpg" alt="" class="img-fluid"></a>
                </div>
                <div class="widget-post-body">
                  <h6> <a href="#">Photography mastering adobe tool</a></h6>
                  <h5>$100</h5>
                </div>
              </li>
            </ul>
          </div> -->
            </div>
            <!-- Course Sidebar end -->

          </div>

        </div>
        <br><br>
      </div>

  </section>
</div>
<!--div style="width: 80%; text-aling:center; margin:auto"  <?php if ($curso["ID_CATEGORIA"] != 1) {
  echo 'style="display: none;"';
} ?> >
  <script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/v2-legacy.js"></script>
  <script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/v2.js"></script>

  <script>
    hbspt.forms.create({
      region: "na1",
      portalId: "7742689",
      formId: "d5c877ba-dcae-4853-83df-1e92806a89af",
      onFormSubmit: function($form) {
      
        window.location.href = "../agradecimiento";

      }
    });
  </script>
</div-->
<script>
  <?php echo "var costos = '" . $precio_total . "'; "; ?>
</script>