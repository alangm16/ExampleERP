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
$response = file_get_contents($global_apiserver . '/public/cursos/curso_permalink_temario/?permalink=' . $permalink, false, $context);
$curso = json_decode($response);
// var_dump($global_public_repo);
//var_dump($curso['COSTOS']);




?>
<script type="text/javascript">
  <?php
  echo "var permalink = '" . $permalink . "'; ";
  echo "var global_public_repo ='" . $global_public_repo . "'; ";
  ?>
</script>
<div id="vue-content">

  <section class="page-header">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-8">

          <div class="title-block">
            <br>
            <br>
            <h1><?= $curso->NOMBRE; ?></h1>
            <ul class="list-inline mb-0">
              <li class="list-inline-item">
                <?= $curso->RESUMEN ?>
              </li>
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
              <!--  <a class="nav-item nav-link" id="nav-instructor-tab" data-toggle="tab" href="#nav-instructor" role="tab" aria-controls="nav-contact" aria-selected="false">Instructores</a> -->
              <!-- <a class="nav-item nav-link" id="nav-feedback-tab" data-toggle="tab" href="#nav-feedback" role="tab" aria-controls="nav-contact" aria-selected="false">Calificaciones</a> -->
            </div>
          </nav>
          <div class="tab-content edutim-course-content" id="nav-tabContent">
            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
              <div class="single-course-details ">
                <h4 class="course-title">Resumen</h4>
                <p>
                  <?= $curso->DESCRIPCION ?>
                </p>

                <h4 class="course-title">¿Qué aprenderás?</h4>
                <div class="course-widget course-info">
                  <?= $curso->QUE_APRENDERAS; ?>
                </div>

                <h4 class="course-title">¿A quién está dirigido?</h4>
                <div class="course-widget course-info">
                  <?= $curso->PARA_QUIEN; ?>
                </div>

                <h4 class="course-title">¿Por qué tomarlo?</h4>
                <div class="course-widget course-info">
                  <?= $curso->PORQUE_TOMARLO; ?>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="nav-topics" role="tabpanel" aria-labelledby="nav-topics-tab">
              <div class="edutim-course-curriculum ">
                <div class="curriculum-scrollable">
                  <ul class="curriculum-sections">
                    <?php foreach ($curso->TEMARIO as $key => $seccion): ?>
                      <li class="section">
                        <div class="section-header">
                          <div class="section-left">
                            <h5 class="section-title"><?= $key + 1; ?> - <?= $seccion->NOMBRE ?></h5>
                            <p class="section-desc"><?= $seccion->DESCRIPCION ?></p>
                          </div>
                        </div>

                      <?php endforeach; ?>
                  </ul>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="nav-instructor" role="tabpanel" aria-labelledby="nav-instructor-tab">
              <!-- Course instructor start -->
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
                <img src="<?= $global_public_repo . '/' . $curso->IMAGEN ?>" alt="" class="img-fluid w-100">
              </div>
              <ul>
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-money-bill"></i>Precio:</span>
                    <a class="d-inline-block">
                      <?php
                      // if(!$curso['COSTOS'])
                      echo '<h4 class="course-price"> <span class="price">$ ' . intval($curso->COSTO) . ' MXN</span></h4>';
                      ?>
                    </a>
                  </div>
                </li>

                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span><i class="far fa-file-alt"></i>Temas:</span>
                    <?= sizeof($curso->TEMARIO) ?>
                  </div>
                </li>
                <!-- <li>
                <div class="d-flex justify-content-between align-items-center">
                  <span><i class="fa fa-user"></i>Alumnos:</span>
                  <a href="#" class="d-inline-block">0</a>
                </div> -->
                <li>
                  <div class="d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-clock"></i>Duración:</span>
                    <?= $curso->DURACION; ?>
                  </div>
                </li>

                <li>
                </li>
              </ul>
              <div class="buy-btn">
                <button class="button button-enroll-course btn btn-primary" @click="inscribirse()">
                  Inscribirse
                </button>

                <!-- <button  @click="modal(<?php echo $pdf; ?>)" v-else>Invierte en tu salud</button>  -->
                <!--<button  v-else class="button button-enroll-course btn btn-primary">
                Inscribirse
              </button>-->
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