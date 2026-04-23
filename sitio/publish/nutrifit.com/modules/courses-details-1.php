
<!-- Start Page Banner Area -->
<div class="page-banner-with-full-image item-bg3" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CURSO_1"]["cur-bannPrin-imagen"][0]; ?>);">
    <div class="container">
        <div class="page-banner-content-two">
            <h2><?php echo $SECCIONES["CURSO_1"]["cur-bannPrin-nombreCurso"][0]; ?></h2>
            <ul>
                <li>
                    <a href="<?=$ref_rel;?>inicio"><?php echo $SECCIONES["CURSO_1"]["cur-bannPrin-texto1"][0]; ?></a>
                </li>
                <li><?php echo $SECCIONES["CURSO_1"]["cur-bannPrin-texto2"][0]; ?></li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Banner Area -->

<!-- Start Courses Details Area -->
<section class="courses-details-area ptb-100">
    <div class="container">
        <div class="courses-details-image">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CURSO_1"]["cur-seccImaVid-imagen"][0]; ?>" alt="image">

            <a href="<?php echo $SECCIONES["CURSO_1"]["cur-seccImaVid-linkVid"][0]; ?>" class="video-btn popup-youtube">
                <i class="flaticon-play"></i>
            </a>
        </div>

        <div class="row">
            <div class="col-lg-8 col-md-12">
                <div class="courses-details-desc">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item"><a class="nav-link active" id="overview-tab" data-bs-toggle="tab" href="#overview" role="tab" aria-controls="overview"><?php echo $SECCIONES["CURSO_1"]["cur-descGen-tituloPestana"][0]; ?></a></li>
                        <li class="nav-item"><a class="nav-link" id="curriculum-tab" data-bs-toggle="tab" href="#curriculum" role="tab" aria-controls="curriculum"><?php echo $SECCIONES["CURSO_1"]["cur-planEstu-tituloPestana"][0]; ?></a></li>
                        <li class="nav-item"><a class="nav-link" id="instructor-tab" data-bs-toggle="tab" href="#instructor" role="tab" aria-controls="instructor"><?php echo $SECCIONES["CURSO_1"]["cur-inst-tituloPestana"][0]; ?></a></li>
                        <!-- <li class="nav-item"><a class="nav-link" id="reviews-tab" data-bs-toggle="tab" href="#reviews" role="tab" aria-controls="reviews">Reviews</a></li> -->
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="overview" role="tabpanel">
                            <div class="courses-overview">
                                <?php echo $SECCIONES["CURSO_1"]["cur-descGen-contenido"][0]; ?>
                                <!-- <h3>Course Description</h3>
                                <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit laborum.</p>

                                <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit laborum.</p>

                                <h3>Certification</h3>
                                <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit laborum.</p>
                                
                                <h3>Who This Course Is For</h3>
                                <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident sunt in culpa qui officia deserunt mollit laborum.</p> -->
                            </div>
                        </div>

                        <div class="tab-pane fade" id="curriculum" role="tabpanel">
                            <div class="courses-curriculum">
                                <?php 
                                    preg_match_all("/(<li>(.*?)<ul>(.*?)<\/ul><\/li><\/ul><\/li>)/", $SECCIONES["CURSO_1"]["cur-planEstu-contenido"][0], $modulos);

                                    $temario = array();

                                    foreach($modulos[0] as $key => $modulo){
                                        preg_match_all("/^<li>(.*?)<ul>/", $modulo, $nombreModulo);
                                        preg_match_all("/<ul><li>(.*?)<\/li><\/ul><\/li><\/ul>/", $modulo, $subModulo);
                                        preg_match_all("/<li>(.*?)<ul>(<li>(.*?)<\/li>)+?<\/ul><\/li>/", $subModulo[0][0], $temas);
                                        
                                        array_push($temario,array());
                                        array_push($temario[$key],$nombreModulo[1][0]);
                                        array_push($temario[$key],array());
                                        
                                        foreach($temas[0] as $key2 => $tema){
                                            preg_match_all("/^<li>(.*?)<ul>/", $tema, $nombreTema);
                                            preg_match_all("/<ul>(<li>(.*?)<\/li>)+?<\/ul>/", $tema, $datosTema);
                                            preg_match_all("/(<li>(.*?)<\/li>)+?/", $datosTema[0][0], $datoTema);
                                            
                                            array_push($temario[$key][1],array());
                                            array_push($temario[$key][1][$key2],$nombreTema[1][0]);
                                            array_push($temario[$key][1][$key2],$datoTema[2]);
                                        }
                                    }
                                ?>
                                <?php foreach($temario as $key => $mod): ?>
                                    <h3><?php echo $mod[0]; ?></h3>
                                    <ul>
                                    <?php foreach($mod[1] as $key2 => $tem): ?>
                                        <li><a href="#" class="d-flex justify-content-between align-items-center">
                                            <span class="courses-name"><?php echo $tem[0]; ?></span>
                                            <div class="courses-meta">
                                                &nbsp;
                                                <?php if ($tem[1][0] !== "" && $tem[1][0] !== "&nbsp;" && $tem[1][0] !== " "): ?>
                                                    <span class="duration"><?php echo $tem[1][0]; ?></span>
                                                <?php endif; ?>
                                                <span class="status locked"><i class='bx bx-lock'></i></span>
                                            </div>
                                        </a></li>
                                    <?php endforeach; ?>
                                    </ul>
                                <?php endforeach; ?>
                                <!-- <h3>Python Introduction</h3>
                                <ul>
                                    <li><a href="#" class="d-flex justify-content-between align-items-center">
                                        <span class="courses-name">Python Introduction</span>
                                        <div class="courses-meta">
                                            <span class="questions">5 questions</span>
                                            <span class="duration">01 Hour</span>
                                            <span class="status">Preview</span>
                                        </div>
                                    </a></li>
                                </ul>
                                <h3>Stepping into the World of Python</h3>
                                <ul>
                                    <li><a href="#" class="d-flex justify-content-between align-items-center">
                                        <span class="courses-name">NumPy Introduction</span>
                                        <div class="courses-meta">
                                            <span class="duration">15 Min</span>
                                            <span class="status locked"><i class='bx bx-lock'></i></span>
                                        </div>
                                    </a></li>
                                    <li><a href="#" class="d-flex justify-content-between align-items-center">
                                        <span class="courses-name">NumPy Getting Started</span>
                                        <div class="courses-meta">
                                            <span class="duration">30 Min</span>
                                            <span class="status locked"><i class='bx bx-lock'></i></span>
                                        </div>
                                    </a></li>
                                    <li><a href="#" class="d-flex justify-content-between align-items-center">
                                        <span class="courses-name">NumPy Creating Arrays</span>
                                        <div class="courses-meta">
                                            <span class="duration">45 Min</span>
                                            <span class="status locked"><i class='bx bx-lock'></i></span>
                                        </div>
                                    </a></li>
                                    <li><a href="#" class="d-flex justify-content-between align-items-center">
                                        <span class="courses-name">NumPy Array Indexing</span>
                                        <div class="courses-meta">
                                            <span class="questions">4 questions</span>
                                            <span class="duration">1 Hour</span>
                                            <span class="status locked"><i class='bx bx-lock'></i></span>
                                        </div>
                                    </a></li>
                                    <li><a href="#" class="d-flex justify-content-between align-items-center">
                                        <span class="courses-name">NumPy Array Slicing</span>
                                        <div class="courses-meta">
                                            <span class="duration">1.5 Hour</span>
                                            <span class="status locked"><i class='bx bx-lock'></i></span>
                                        </div>
                                    </a></li>
                                </ul>
                                <h3>Python MySQL</h3>
                                <ul>
                                    <li><a href="#" class="d-flex justify-content-between align-items-center">
                                        <span class="courses-name">Python MySQL</span>
                                        <div class="courses-meta">
                                            <span class="duration">01 Hour</span>
                                            <span class="status locked"><i class='bx bx-lock'></i></span>
                                        </div>
                                    </a></li>
                                    <li><a href="#" class="d-flex justify-content-between align-items-center">
                                        <span class="courses-name">Python MySQL Create Database</span>
                                        <div class="courses-meta">
                                            <span class="questions">3 questions</span>
                                            <span class="duration">1.1 Hour</span>
                                            <span class="status locked"><i class='bx bx-lock'></i></span>
                                        </div>
                                    </a></li>
                                    <li><a href="#" class="d-flex justify-content-between align-items-center">
                                        <span class="courses-name">Python MySQL Create Table</span>
                                        <div class="courses-meta">
                                            <span class="duration">1.5 Hour</span>
                                            <span class="status locked"><i class='bx bx-lock'></i></span>
                                        </div>
                                    </a></li>
                                </ul> -->
                            </div>
                        </div>

                        <div class="tab-pane fade" id="instructor" role="tabpanel">
                            <div class="courses-instructor">
                                <?php
                                    preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["CURSO_1"]["cur-inst-contenido"][0], $instructores);
                                ?>
                                <?php foreach($instructores[2] as $key => $instructor): ?>
                                    <div class="row align-items-center <?php echo $key > 0 ? 'courses-details-area__card-instructor' : ''; ?>">
                                        <div class="col-lg-4 col-md-4">
                                            <div class="instructor-image">
                                                <img src="<?php echo $global_public_repo . '/' . $SECCIONES["ENTRENADOR_" . $instructor]["ent-infoEnt-imagen"][0]; ?>" alt="image">
                                            </div>
                                        </div>
                    
                                        <div class="col-lg-8 col-md-8">
                                            <div class="instructor-content">
                                                <h3><?php echo $SECCIONES["ENTRENADOR_" . $instructor]["ent-infoEnt-nombre"][0]; ?></h3>
                                                <b><?php echo $SECCIONES["ENTRENADOR_" . $instructor]["ent-infoEnt-titulo"][0]; ?></b>
                                                <p><?php echo $SECCIONES["ENTRENADOR_" . $instructor]["ent-infoEnt-descripcion"][0]; ?></p>

                                                <ul class="social-link">
                                                    <li><a href="<?php echo $SECCIONES["ENTRENADOR_" . $instructor]["ent-infoEnt-redSocial1"][0]; ?>" target="_blank"><i class='bx bxl-facebook'></i></a></li>
                                                    <li><a href="<?php echo $SECCIONES["ENTRENADOR_" . $instructor]["ent-infoEnt-redSocial2"][0]; ?>" target="_blank"><i class='bx bxl-twitter'></i></a></li>
                                                    <li><a href="<?php echo $SECCIONES["ENTRENADOR_" . $instructor]["ent-infoEnt-redSocial3"][0]; ?>" target="_blank"><i class='bx bxl-instagram'></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <!-- <div class="row align-items-center">
                                    <div class="col-lg-4 col-md-4">
                                        <div class="instructor-image">
                                            <img src="assets/images/coaches/coaches-1.jpg" alt="image">
                                        </div>
                                    </div>
                
                                    <div class="col-lg-8 col-md-8">
                                        <div class="instructor-content">
                                            <h3>James Anderson</h3>
                                            <b>General Director</b>
                                            <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

                                            <ul class="social-link">
                                                <li><a href="#" target="_blank"><i class='bx bxl-facebook'></i></a></li>
                                                <li><a href="#" target="_blank"><i class='bx bxl-twitter'></i></a></li>
                                                <li><a href="#" target="_blank"><i class='bx bxl-instagram'></i></a></li>
                                                <li><a href="#" target="_blank"><i class='bx bxl-linkedin'></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>

                        <!-- <div class="tab-pane fade" id="reviews" role="tabpanel">
                            <div class="courses-reviews">
                                <h3>Course Rating</h3>
                                <div class="rating">
                                    <span class="bx bxs-star checked"></span>
                                    <span class="bx bxs-star checked"></span>
                                    <span class="bx bxs-star checked"></span>
                                    <span class="bx bxs-star checked"></span>
                                    <span class="bx bxs-star"></span>
                                </div>
                                <div class="rating-count">
                                    <span>4.1 average based on 4 reviews.</span>
                                </div>
                                <div class="row">
                                    <div class="side">
                                        <div>5 star</div>
                                    </div>
                                    <div class="middle">
                                        <div class="bar-container">
                                            <div class="bar-5"></div>
                                        </div>
                                    </div>
                                    <div class="side right">
                                        <div>02</div>
                                    </div>
                                    <div class="side">
                                        <div>4 star</div>
                                    </div>
                                    <div class="middle">
                                        <div class="bar-container">
                                            <div class="bar-4"></div>
                                        </div>
                                    </div>
                                    <div class="side right">
                                        <div>03</div>
                                    </div>
                                    <div class="side">
                                        <div>3 star</div>
                                    </div>
                                    <div class="middle">
                                        <div class="bar-container">
                                            <div class="bar-3"></div>
                                        </div>
                                    </div>
                                    <div class="side right">
                                        <div>04</div>
                                    </div>
                                    <div class="side">
                                        <div>2 star</div>
                                    </div>
                                    <div class="middle">
                                        <div class="bar-container">
                                            <div class="bar-2"></div>
                                        </div>
                                    </div>
                                    <div class="side right">
                                        <div>05</div>
                                    </div>
                                    <div class="side">
                                        <div>1 star</div>
                                    </div>
                                    <div class="middle">
                                        <div class="bar-container">
                                            <div class="bar-1"></div>
                                        </div>
                                    </div>
                                    <div class="side right">
                                        <div>00</div>
                                    </div>
                                </div>
                            </div>

                            <div class="courses-review-comments">
                                <h3>3 Reviews</h3>
                                <div class="user-review">
                                    <img src="assets/images/courses/images-1.jpg" alt="image">
                                    
                                    <div class="review-rating">
                                        <div class="review-stars">
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                        </div>

                                        <span class="d-inline-block">James Anderson</span>
                                    </div>

                                    <span class="d-block sub-comment">Excellent</span>
                                    <p>Very well built theme, couldn't be happier with it. Can't wait for future updates to see what else they add in.</p>
                                </div>

                                <div class="user-review">
                                    <img src="assets/images/courses/images-2.jpg" alt="image">
                                    
                                    <div class="review-rating">
                                        <div class="review-stars">
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star'></i>
                                            <i class='bx bxs-star'></i>
                                        </div>

                                        <span class="d-inline-block">Sarah Taylor</span>
                                    </div>

                                    <span class="d-block sub-comment">Video Quality!</span>
                                    <p>Was really easy to implement and they quickly answer my additional questions!</p>
                                </div>

                                <div class="user-review">
                                    <img src="assets/images/courses/images-3.jpg" alt="image">
                                    
                                    <div class="review-rating">
                                        <div class="review-stars">
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                        </div>

                                        <span class="d-inline-block">David Warner</span>
                                    </div>

                                    <span class="d-block sub-comment">Perfect Coding!</span>
                                    <p>Stunning design, very dedicated crew who welcome new ideas suggested by customers, nice support.</p>
                                </div>

                                <div class="user-review">
                                    <img src="assets/images/courses/images-4.jpg" alt="image">
                                    
                                    <div class="review-rating">
                                        <div class="review-stars">
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star checked'></i>
                                            <i class='bx bxs-star'></i>
                                        </div>

                                        <span class="d-inline-block">King Kong</span>
                                    </div>

                                    <span class="d-block sub-comment">Perfect Video!</span>
                                    <p>Stunning design, very dedicated crew who welcome new ideas suggested by customers, nice support.</p>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12">
                <div class="courses-details-info">
                    <div class="image">
                        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["CURSO_1"]["cur-tarInf-imagen"][0]; ?>" alt="image">

                        <a href="<?php echo $SECCIONES["CURSO_1"]["cur-tarInf-linkVid"][0]; ?>" class="video-btn popup-youtube">
                            <i class="flaticon-play-button"></i>
                        </a>
                    </div>

                    <ul class="info">
                        <li class="price">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Precio</span>
                                <?php echo $SECCIONES["CURSO_1"]["cur-tarInf-precio"][0]; ?>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Instructor</span>
                                <?php
                                    preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["CURSO_1"]["cur-inst-contenido"][0], $instructores);
                                ?>
                                <?php echo $SECCIONES["ENTRENADOR_" . $instructores[2][0]]["ent-infoEnt-nombre"][0]; ?>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Duración</span>
                                <?php echo $SECCIONES["CURSO_1"]["cur-tarInf-duracion"][0]; ?>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Lecciones</span>
                                <?php echo $SECCIONES["CURSO_1"]["cur-tarInf-lecciones"][0]; ?>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Estudiantes</span>
                                <?php echo $SECCIONES["CURSO_1"]["cur-tarInf-estudiantes"][0]; ?>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Acceso</span>
                                <?php echo $SECCIONES["CURSO_1"]["cur-tarInf-acceso"][0]; ?>
                            </div>
                        </li>
                    </ul>

                    <div class="courses-btn-box">
                        <a href="<?php echo json_decode($SECCIONES["CURSO_1"]["cur-tarInf-boton"][0], true)["link"]; ?>" class="default-btn"><?php echo json_decode($SECCIONES["CURSO_1"]["cur-tarInf-boton"][0], true)["texto"]; ?> <i class="flaticon-user"></i></a>
                    </div>

                    <div class="courses-share">
                        <div class="share-info">
                            <span><?php echo $SECCIONES["CURSO_1"]["cur-tarInf-tituRedSoal"][0]; ?></span>

                            <ul class="social-link">
                                <li><a href="<?php echo $SECCIONES["CURSO_1"]["cur-tarInf-link1RedSocial"][0]; ?>" class="d-block" target="_blank"><i class='bx bxl-facebook'></i></a></li>
                                <li><a href="<?php echo $SECCIONES["CURSO_1"]["cur-tarInf-link2RedSocial"][0]; ?>" class="d-block" target="_blank"><i class='bx bxl-twitter'></i></a></li>
                                <li><a href="<?php echo $SECCIONES["CURSO_1"]["cur-tarInf-link3RedSocial"][0]; ?>" class="d-block" target="_blank"><i class='bx bxl-instagram'></i></a></li>
                                <!-- <li><a href="#" class="d-block" target="_blank"><i class='bx bxl-linkedin'></i></a></li> -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Courses Details Area -->
