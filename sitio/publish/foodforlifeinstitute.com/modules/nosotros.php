        <section class="page-header">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-lg-8 col-xl-8">
                <div class="title-block">
                  <h1>Sobre nosotros</h1>
                  <ul class="list-inline mb-0">
                    <li class="list-inline-item">
                      <a href="#">Home</a>
                    </li>
                     <li class="list-inline-item">/</li>
                    <li class="list-inline-item">
                        Nosotros
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </section>

        <div class="page-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-xl-6">
                        <div class="post-single">
                            <div class="single-post-content">
                                <h4><?php echo $SECCIONES["NOSOTROS"]["head-1"][0]; ?></h4>
                                <p><?php echo $SECCIONES["NOSOTROS"]["text-1"][0]; ?></p>
                                <h4><?php echo $SECCIONES["NOSOTROS"]["head-2"][0]; ?></h4>
                                <p><?php echo $SECCIONES["NOSOTROS"]["text-2"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-xl-6">
                        <div class="blog-sidebar mt-5 mt-lg-0">
                            <div class="post-thumb">
                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["img-block-1"][0]; ?>" alt="Nosotros" class="img-fluid rounded">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feature section start -->
        <section class="features">
            <div class="container">
                <div class="row ">
                    <div class="col-lg-3 col-md-6 col-xl-3 col-sm-6">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="<?php echo $SECCIONES["NOSOTROS"]["icon-1"][0]; ?>"></i>
                            </div>
                            <div class="feature-text">
                                <h4><?php echo $SECCIONES["NOSOTROS"]["title-icon-1"][0]; ?></h4>
                                <p><?php echo $SECCIONES["NOSOTROS"]["text-icon-1"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-3 col-md-6 col-xl-3 col-sm-6">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="<?php echo $SECCIONES["NOSOTROS"]["icon-2"][0]; ?>"></i>
                            </div>
                            <div class="feature-text">
                                <h4><?php echo $SECCIONES["NOSOTROS"]["title-icon-2"][0]; ?></h4>
                                <p><?php echo $SECCIONES["NOSOTROS"]["text-icon-2"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                     <div class="col-lg-3 col-md-6 col-xl-3 col-sm-6">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="<?php echo $SECCIONES["NOSOTROS"]["icon-3"][0]; ?>"></i>
                            </div>
                            <div class="feature-text">
                                <h4><?php echo $SECCIONES["NOSOTROS"]["title-icon-3"][0]; ?></h4>
                                <p><?php echo $SECCIONES["NOSOTROS"]["text-icon-3"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xl-3 col-sm-6">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="<?php echo $SECCIONES["NOSOTROS"]["icon-4"][0]; ?>"></i>
                            </div>
                            <div class="feature-text">
                                <h4><?php echo $SECCIONES["NOSOTROS"]["title-icon-4"][0]; ?></h4>
                                <p><?php echo $SECCIONES["NOSOTROS"]["text-icon-4"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Feature section End -->
        
        <!-- About Section Start -->
        <section class="about-section section-padding">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6 col-lg-6">
                       


                        <div class="video-block">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["img-block-2"][0]; ?>" alt="" class="img-fluid">
                            
                            <a href="#openModal" class="video-icon"><i class="fa fa-play"></i>
                            </a>
                            
                            <div id="openModal" class="modalDialog">
                            <div>
                        
                        <a href="#close" title="Close" class="close">X</a>
        
                         <iframe  id="iframeYoutube" width="700" height="315" src="https://www.youtube.com/embed/uT0U_xW-q2U" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen

                         ></iframe>                         
                         </div>
                         </div>

                       </div>
                       
                    </div>



                    <div class="col-xl-6 pl-5 col-lg-6">
                        <div class="section-heading mt-4 mt-lg-0 ">
                            <span class="subheading"><?php echo $SECCIONES["NOSOTROS"]["header-block-2"][0]; ?></span>
                            <h3><?php echo $SECCIONES["NOSOTROS"]["title-block-2"][0]; ?></h3>
                            <p><?php echo $SECCIONES["NOSOTROS"]["text-block-2"][0]; ?></p>
                        </div>
                        <?php echo $SECCIONES["NOSOTROS"]["body-block-2"][0]; ?>
                        <a href="<?php echo json_decode($SECCIONES["NOSOTROS"]["button-1-block-2"][0], true)["link"]; ?>" class="btn btn-main"><?php echo json_decode($SECCIONES["NOSOTROS"]["button-1-block-2"][0], true)["texto"]; ?></a>
                        <a href="<?php echo json_decode($SECCIONES["NOSOTROS"]["button-2-block-2"][0], true)["link"]; ?>" class="btn btn-main"><?php echo json_decode($SECCIONES["NOSOTROS"]["button-2-block-2"][0], true)["texto"]; ?></a>
                    </div>
                </div>
            </div>
        </section>
        <!-- About Section END -->
        
        <!-- COunter Section start -->
        <section class="counter-block">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12 bg-black counter-inner">
                        <div class="row">
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="counter-item text-center">
                                    <i class="las <?php echo $SECCIONES["NOSOTROS"]["icon-stadistics-1"][0]; ?>"></i>
                                    <div class="count">
                                        <span class="counter"><?php echo $SECCIONES["NOSOTROS"]["number-stadistics-1"][0]; ?></span>
                                    </div>
                                    <h6><?php echo $SECCIONES["NOSOTROS"]["text-stadistics-1"][0]; ?></h6>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="counter-item text-center">
                                    <i class="las <?php echo $SECCIONES["NOSOTROS"]["icon-stadistics-2"][0]; ?>"></i>
                                    <div class="count">
                                        <span class="counter"><?php echo $SECCIONES["NOSOTROS"]["number-stadistics-2"][0]; ?></span>
                                    </div>
                                    <h6><?php echo $SECCIONES["NOSOTROS"]["text-stadistics-2"][0]; ?></h6>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6">         
                                <div class="counter-item text-center">
                                    <i class="las <?php echo $SECCIONES["NOSOTROS"]["icon-stadistics-3"][0]; ?>"></i>
                                    <div class="count">
                                        <span class="counter"><?php echo $SECCIONES["NOSOTROS"]["number-stadistics-3"][0]; ?></span>
                                    </div>
                                    <h6><?php echo $SECCIONES["NOSOTROS"]["text-stadistics-3"][0]; ?></h6>
                                </div>
                            </div>
                        
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="counter-item text-center border-0">
                                    <i class="las <?php echo $SECCIONES["NOSOTROS"]["icon-stadistics-4"][0]; ?>"></i>
                                    <div class="count">
                                        <span class="counter"><?php echo $SECCIONES["NOSOTROS"]["number-stadistics-4"][0]; ?></span>%
                                    </div>
                                    <h6><?php echo $SECCIONES["NOSOTROS"]["text-stadistics-4"][0]; ?></h6>   
                                </div>
                            </div>
                        </div>
                    </div>
               </div>
            </div>
        </section>
        <!-- COunter Section End -->

        <!-- Team section start -->
        <section class="team section-padding">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7 col-xl-7">
                        <div class="section-heading center-heading">
                            <span class="subheading"><?php echo $SECCIONES["NOSOTROS"]["header"][0]; ?></span>
                            <h3><?php echo $SECCIONES["NOSOTROS"]["title"][0]; ?></h3>
                            <p><?php echo $SECCIONES["NOSOTROS"]["text"][0]; ?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="team-item mb-4 mb-lg-0">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["picture-1"][0]; ?>" alt="" class="img-fluid">
                            <div class="team-info">
                                <h5><?php echo $SECCIONES["NOSOTROS"]["name-1"][0]; ?></h5>
                                <p><?php echo $SECCIONES["NOSOTROS"]["rol-1"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="team-item mb-4 mb-lg-0">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["picture-2"][0]; ?>" alt="" class="img-fluid">
                            <div class="team-info">
                                <h5><?php echo $SECCIONES["NOSOTROS"]["name-2"][0]; ?></h5>
                                <p><?php echo $SECCIONES["NOSOTROS"]["rol-2"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="team-item mb-4 mb-lg-0">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["picture-3"][0]; ?>" alt="" class="img-fluid">
                            <div class="team-info">
                                <h5><?php echo $SECCIONES["NOSOTROS"]["name-3"][0]; ?></h5>
                                <p><?php echo $SECCIONES["NOSOTROS"]["rol-3"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="team-item">
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["picture-4"][0]; ?>" alt="" class="img-fluid">
                            <div class="team-info">
                                <h5><?php echo $SECCIONES["NOSOTROS"]["name-4"][0]; ?></h5>
                                <p><?php echo $SECCIONES["NOSOTROS"]["rol-4"][0]; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Team section End -->