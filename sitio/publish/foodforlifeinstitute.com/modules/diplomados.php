    <section class="page-header">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 col-xl-8">
            <div class="title-block">
              <h1>Diplomados</h1>
              <ul class="list-inline mb-0">
                <li class="list-inline-item">
                  <a href="#">Home</a>
                </li>
                <li class="list-inline-item">/</li>
                <li class="list-inline-item">
                  Diplomados
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- COunter Section start -->
    <section class="counter-section section-padding">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="section-heading mb-4">
              <span class="subheading"></span>
              <h3 class="text-center"><?php echo $SECCIONES["DIPLOMADOS"]["title-principal"][0]; ?></h3>
              <h4 class="text-center"><?php echo $SECCIONES["DIPLOMADOS"]["subtitle-principal"][0]; ?></h4>
            </div>
          </div>
        </div>
        <div class="row mt-md-4">
          <!-- <div class="col-lg-4 col-md-6">
            <div class="counter-item">
              <div class="count d-flex justify-content-center mt-0 div-counter">
                <span class="counter-2">1</span>
              </div>
              <p class="text-center h5">Comida sana <br> + <br> Vida sana</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="counter-item">
              <div class="count d-flex justify-content-center mt-0 div-counter">
                <span class="counter-2">2</span>
              </div>
              <p class="text-center h5">Salud y Bienestar</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">         
            <div class="counter-item">
              <div class="count d-flex justify-content-center mt-0 div-counter">
                <span class="counter-2">3</span>
              </div>
              <p class="text-center h5">Food 4 Life</p>
            </div>
          </div> -->
          <div class="col-12">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["DIPLOMADOS"]["img-principal"][0]; ?>" class="img-fluid d-block mx-auto">
          </div>
        </div>
      </div>
    </section>
    <!-- COunter Section END -->

    <!-- About Section Start -->
    <section class="about section-padding">
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-lg-6">
            <div class="section-heading ">
              <span class="subheading"><?php echo $SECCIONES["DIPLOMADOS"]["head-caracteristicas"][0]; ?></span>
              <h3><?php echo $SECCIONES["DIPLOMADOS"]["title-caracteristicas"][0]; ?></h3>
              <!-- <p>The ultimate planning solution for busy women who want to reach their personal goals.Effortless comfortable eye-catching unique detail </p> -->
            </div>
            <div class="about-text-block">
              <div class="icon-box">
                <i class="las <?php echo $SECCIONES["DIPLOMADOS"]["icon-caracteristicas-1"][0]; ?>"></i>
              </div>
              <div class="about-desc">
                <h4><?php echo $SECCIONES["DIPLOMADOS"]["title-caracteristicas-1"][0]; ?></h4>
                <p><?php echo $SECCIONES["DIPLOMADOS"]["text-caracteristicas-1"][0]; ?></p>
              </div>
            </div>
            <div class="about-text-block">
              <div class="icon-box">
                <i class="las <?php echo $SECCIONES["DIPLOMADOS"]["icon-caracteristicas-2"][0]; ?>"></i>
              </div>
              <div class="about-desc">
                <h4><?php echo $SECCIONES["DIPLOMADOS"]["title-caracteristicas-2"][0]; ?></h4>
                <p><?php echo $SECCIONES["DIPLOMADOS"]["text-caracteristicas-2"][0]; ?></p>
              </div>
            </div>
            <div class="about-text-block">
              <div class="icon-box">
                <i class="las <?php echo $SECCIONES["DIPLOMADOS"]["icon-caracteristicas-3"][0]; ?>"></i>
              </div>
              <div class="about-desc">
                <h4><?php echo $SECCIONES["DIPLOMADOS"]["title-caracteristicas-3"][0]; ?></h4>
                <p><?php echo $SECCIONES["DIPLOMADOS"]["text-caracteristicas-3"][0]; ?></p>
              </div>
            </div>
            <div class="about-text-block">
              <div class="icon-box">
                <i class="las <?php echo $SECCIONES["DIPLOMADOS"]["icon-caracteristicas-4"][0]; ?>"></i>
              </div>
              <div class="about-desc">
                <h4><?php echo $SECCIONES["DIPLOMADOS"]["title-caracteristicas-4"][0]; ?></h4>
                <p><?php echo $SECCIONES["DIPLOMADOS"]["text-caracteristicas-4"][0]; ?></p>
              </div>
            </div>                
          </div>
          <div class="col-lg-6">
            <div class="about-img">
              <img src="<?php echo $global_public_repo . '/' . $SECCIONES["DIPLOMADOS"]["img-caracteristicas"][0]; ?>" alt="" class="img-fluid img-mxh-690">
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- About Section End -->

    <!-- About Section Start -->
    <section class="about-section section-padding">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-4 order-2 order-lg-1 mt-4 mt-lg-0">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["DIPLOMADOS"]["img-diplomado-1"][0]; ?>" alt="" class="img-fluid img-diplomados shadow-lg bg-white rounded">
          </div>
          <div class="col-lg-8 order-1 order-lg-2 d-flex flex-column">
            <div class="section-heading mt-4 mt-lg-0 mb-2">
              <span class="subheading"><?php echo $SECCIONES["DIPLOMADOS"]["head-diplomado-1"][0]; ?></span>
              <h3><?php echo $SECCIONES["DIPLOMADOS"]["title-diplomado-1"][0]; ?></h3>
              <p class="text-justify"><?php echo $SECCIONES["DIPLOMADOS"]["text-diplomado-1"][0]; ?></p>
            </div>
            <a href="<?php echo json_decode($SECCIONES["DIPLOMADOS"]["button-diplomado-1"][0], true)["link"]; ?>" class="btn btn-main mx-auto"><i class="las la-arrow-right"></i><?php echo json_decode($SECCIONES["DIPLOMADOS"]["button-diplomado-1"][0], true)["texto"]; ?></a>
          </div>
        </div>
        <div class="row align-items-center my-5">
          <div class="col-lg-4 order-2 order-lg-1 mt-4 mt-lg-0">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["DIPLOMADOS"]["img-diplomado-2"][0]; ?>" alt="" class="img-fluid img-diplomados shadow-lg bg-white rounded">
          </div>
          <div class="col-lg-8 order-1 order-lg-2 d-flex flex-column">
            <div class="section-heading mt-4 mt-lg-0 mb-2">
              <span class="subheading"><?php echo $SECCIONES["DIPLOMADOS"]["head-diplomado-2"][0]; ?></span>
              <h3><?php echo $SECCIONES["DIPLOMADOS"]["title-diplomado-2"][0]; ?></h3>
              <p class="text-justify"><?php echo $SECCIONES["DIPLOMADOS"]["text-diplomado-2"][0]; ?></p>
            </div>
            <a href="<?php echo json_decode($SECCIONES["DIPLOMADOS"]["button-diplomado-2"][0], true)["link"]; ?>" class="btn btn-main mx-auto"><i class="las la-arrow-right"></i><?php echo json_decode($SECCIONES["DIPLOMADOS"]["button-diplomado-2"][0], true)["texto"]; ?></a>
          </div>
        </div>
        <div class="row align-items-center">
          <div class="col-lg-4 order-2 order-lg-1 mt-4 mt-lg-0">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["DIPLOMADOS"]["img-diplomado-3"][0]; ?>" alt="" class="img-fluid img-diplomados shadow-lg bg-white rounded">
          </div>
          <div class="col-lg-8 order-1 order-lg-2 d-flex flex-column">
            <div class="section-heading mt-4 mt-lg-0 mb-2">
              <span class="subheading"><?php echo $SECCIONES["DIPLOMADOS"]["head-diplomado-3"][0]; ?></span>
              <h3><?php echo $SECCIONES["DIPLOMADOS"]["title-diplomado-3"][0]; ?></h3>
              <p class="text-justify"><?php echo $SECCIONES["DIPLOMADOS"]["text-diplomado-3"][0]; ?></p>
            </div>
            <a href="<?php echo json_decode($SECCIONES["DIPLOMADOS"]["button-diplomado-3"][0], true)["link"]; ?>" class="btn btn-main mx-auto"><i class="las la-arrow-right"></i><?php echo json_decode($SECCIONES["DIPLOMADOS"]["button-diplomado-3"][0], true)["texto"]; ?></a>
          </div>
        </div>
      </div>
    </section>
    <!-- About Section END -->
<!-- 
    <section class="section-padding course">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="course-block">
                        <div class="course-img">
                            <img src="assets/images/foodforlife/dt/healthy-food.jpg" alt="" class="img-fluid img-cursos">
                            <div class="course-price ">$120 </div>   
                        </div>
                        
                        <div class="course-content">
                            <div class="course-meta">
                                <span class="course-student"><i class="fa fa-user-alt"></i>340 Estudiantes</span>
                                <span class="course-duration"><i class="far fa-file-alt"></i>82 Clases</span>
                            </div> 
                            <h4><a href="#">Comida sana + vida sana</a></h4>
                            <p class="mb-3">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quis, alias.</p>   
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="course-block">
                        <div class="course-img">
                            <img src="assets/images/foodforlife/dt/sb.jpg" alt="" class="img-fluid img-cursos">
                            <div class="course-price ">$100 </div>   
                        </div>
                        
                        <div class="course-content">
                            <div class="course-meta">
                                <span class="course-student"><i class="fa fa-user-alt"></i>340 Estudiantes</span>
                                <span class="course-duration"><i class="far fa-file-alt"></i>82 Clases</span>
                            </div> 
                            <h4><a href="#">Salud & Bienestar</a></h4>
                            <p class="mb-3">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quis, alias.</p>    
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="course-block">
                        <div class="course-img">
                            <img src="assets/images/foodforlife/dt/f4l.jpg" alt="" class="img-fluid img-cursos">
                            <div class="course-price ">$100 </div>   
                        </div>
                        
                        <div class="course-content">
                            <div class="course-meta">
                                <span class="course-student"><i class="fa fa-user-alt"></i>340 Estudiantes</span>
                                <span class="course-duration"><i class="far fa-file-alt"></i>82 Clases</span>
                            </div> 
                            <h4><a href="#">Food 4 Life</a></h4>
                            <p class="mb-3">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Quis, alias.</p>   
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- CTA Sidebar start -->
    <section class="cta bg-gray section-padding">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-7">
                    <div class="section-heading center-heading mb-0">
                        <h3><?php echo $SECCIONES["DIPLOMADOS"]["title-more-info"][0]; ?></h3>
                        <p class="mb-4"><?php echo $SECCIONES["DIPLOMADOS"]["text-more-info"][0]; ?></p>
                        <a href="<?php echo json_decode($SECCIONES["DIPLOMADOS"]["button-more-info"][0], true)["link"]; ?>" class="btn btn-main"><i class="las la-arrow-right"></i><?php echo json_decode($SECCIONES["DIPLOMADOS"]["button-more-info"][0], true)["texto"]; ?>
</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA Sidebar end -->