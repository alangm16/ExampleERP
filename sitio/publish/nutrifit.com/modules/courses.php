
<!-- Start Page Banner Area -->
<div class="page-banner-with-full-image item-bg1" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["CURSOS"]["curs-bannPrin-imagen"][0]; ?>);">
    <div class="container">
        <div class="page-banner-content-two">
            <h2><?php echo $SECCIONES["CURSOS"]["curs-bannPrin-titulo"][0]; ?></h2>
            <ul>
                <li>
                    <a href="<?=$ref_rel;?>inicio"><?php echo $SECCIONES["CURSOS"]["curs-bannPrin-texto1"][0]; ?></a>
                </li>
                <li><?php echo $SECCIONES["CURSOS"]["curs-bannPrin-texto2"][0]; ?></li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Banner Area -->

<!-- Start Courses Area -->
<section class="courses-area ptb-100">
    <div class="container-fluid">
        <div class="psylo-grid-sorting row align-items-center">
            <div class="col-lg-6 col-md-6 result-count">
                <p>Se encontraron <span class="count">4</span> cursos disponibles</p>
            </div>

            <div class="col-lg-6 col-md-6 ordering">
                <div class="select-box">
                    <label>Ordenar Por:</label>
                    <select>
                        <option>Por Defecto</option>
                        <option>Popularidad</option>
                        <option>Lo último</option>
                        <option>Precio: Bajo a Alto</option>
                        <option>Precio: Alto a Bajo</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="<?=$ref_rel;?>courses-details-1" class="courses-area__a-course-image">
                            <img class="courses-area___course-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["CURSO_1"]["cur-tarInf-imagen"][0]; ?>" alt="image">
                        </a>
                        <div class="price"><?php echo $SECCIONES["CURSO_1"]["cur-tarInf-precio"][0]; ?></div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <?php
                                preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["CURSO_1"]["cur-inst-contenido"][0], $instructores);
                            ?>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["ENTRENADOR_" . $instructores[2][0]]["ent-infoEnt-imagen"][0]; ?>" class="rounded-circle" alt="image">
                            <span><?php echo $SECCIONES["ENTRENADOR_" . $instructores[2][0]]["ent-infoEnt-nombre"][0]; ?></span>
                        </div>
                        <h3>
                            <a href="<?=$ref_rel;?>courses-details-1"><?php echo $SECCIONES["CURSO_1"]["cur-bannPrin-nombreCurso"][0]; ?></a>
                        </h3>
                        <p><?php echo $SECCIONES["CURSO_1"]["cur-tarCurs-desBreCur"][0]; ?></p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> <?php echo $SECCIONES["CURSO_1"]["cur-tarInf-duracion"][0]; ?>
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> <?php echo $SECCIONES["CURSO_1"]["cur-tarCurs-disponibilidad"][0]; ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="<?=$ref_rel;?>courses-details-2" class="courses-area__a-course-image">
                            <img class="courses-area___course-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["CURSO_2"]["cur-tarInf-imagen"][0]; ?>" alt="image">
                        </a>
                        <div class="price"><?php echo $SECCIONES["CURSO_2"]["cur-tarInf-precio"][0]; ?></div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <?php
                                preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["CURSO_2"]["cur-inst-contenido"][0], $instructores);
                            ?>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["ENTRENADOR_" . $instructores[2][0]]["ent-infoEnt-imagen"][0]; ?>" class="rounded-circle" alt="image">
                            <span><?php echo $SECCIONES["ENTRENADOR_" . $instructores[2][0]]["ent-infoEnt-nombre"][0]; ?></span>
                        </div>
                        <h3>
                            <a href="<?=$ref_rel;?>courses-details-2"><?php echo $SECCIONES["CURSO_2"]["cur-bannPrin-nombreCurso"][0]; ?></a>
                        </h3>
                        <p><?php echo $SECCIONES["CURSO_2"]["cur-tarCurs-desBreCur"][0]; ?></p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> <?php echo $SECCIONES["CURSO_2"]["cur-tarInf-duracion"][0]; ?>
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> <?php echo $SECCIONES["CURSO_2"]["cur-tarCurs-disponibilidad"][0]; ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="<?=$ref_rel;?>courses-details-3" class="courses-area__a-course-image">
                            <img class="courses-area___course-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["CURSO_3"]["cur-tarInf-imagen"][0]; ?>" alt="image">
                        </a>
                        <div class="price"><?php echo $SECCIONES["CURSO_3"]["cur-tarInf-precio"][0]; ?></div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <?php
                                preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["CURSO_3"]["cur-inst-contenido"][0], $instructores);
                            ?>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["ENTRENADOR_" . $instructores[2][0]]["ent-infoEnt-imagen"][0]; ?>" class="rounded-circle" alt="image">
                            <span><?php echo $SECCIONES["ENTRENADOR_" . $instructores[2][0]]["ent-infoEnt-nombre"][0]; ?></span>
                        </div>
                        <h3>
                            <a href="<?=$ref_rel;?>courses-details-3"><?php echo $SECCIONES["CURSO_3"]["cur-bannPrin-nombreCurso"][0]; ?></a>
                        </h3>
                        <p><?php echo $SECCIONES["CURSO_3"]["cur-tarCurs-desBreCur"][0]; ?></p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> <?php echo $SECCIONES["CURSO_3"]["cur-tarInf-duracion"][0]; ?>
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> <?php echo $SECCIONES["CURSO_3"]["cur-tarCurs-disponibilidad"][0]; ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="<?=$ref_rel;?>courses-details-4" class="courses-area__a-course-image">
                            <img class="courses-area___course-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["CURSO_4"]["cur-tarInf-imagen"][0]; ?>" alt="image">
                        </a>
                        <div class="price"><?php echo $SECCIONES["CURSO_4"]["cur-tarInf-precio"][0]; ?></div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <?php
                                preg_match_all("/(<li>(.*?)<\/li>)+?/", $SECCIONES["CURSO_4"]["cur-inst-contenido"][0], $instructores);
                            ?>
                            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["ENTRENADOR_" . $instructores[2][0]]["ent-infoEnt-imagen"][0]; ?>" class="rounded-circle" alt="image">
                            <span><?php echo $SECCIONES["ENTRENADOR_" . $instructores[2][0]]["ent-infoEnt-nombre"][0]; ?></span>
                        </div>
                        <h3>
                            <a href="<?=$ref_rel;?>courses-details-4"><?php echo $SECCIONES["CURSO_4"]["cur-bannPrin-nombreCurso"][0]; ?></a>
                        </h3>
                        <p><?php echo $SECCIONES["CURSO_4"]["cur-tarCurs-desBreCur"][0]; ?></p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> <?php echo $SECCIONES["CURSO_4"]["cur-tarInf-duracion"][0]; ?>
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> <?php echo $SECCIONES["CURSO_4"]["cur-tarCurs-disponibilidad"][0]; ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="courses-details.html">
                            <img src="assets/images/courses/courses-5.jpg" alt="image">
                        </a>
                        <div class="price">$87</div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <img src="assets/images/courses/images-5.jpg" class="rounded-circle" alt="image">
                            <span>Elijah William</span>
                        </div>
                        <h3>
                            <a href="courses-details.html">Machine Learning A-Z™: Hands-On Python & R In Data Science</a>
                        </h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> 3 Weeks Long
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> Available Now
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="courses-details.html">
                            <img src="assets/images/courses/courses-6.jpg" alt="image">
                        </a>
                        <div class="price">$89</div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <img src="assets/images/courses/images-6.jpg" class="rounded-circle" alt="image">
                            <span>Liam Oliver</span>
                        </div>
                        <h3>
                            <a href="courses-details.html">R Programming A-Z™: R For Data Science With Real Exercises!</a>
                        </h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> 2 Weeks Long
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> Available Now
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="courses-details.html">
                            <img src="assets/images/courses/courses-7.jpg" alt="image">
                        </a>
                        <div class="price">$39</div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <img src="assets/images/courses/images-1.jpg" class="rounded-circle" alt="image">
                            <span>Alex Morgan</span>
                        </div>
                        <h3>
                            <a href="courses-details.html">Deep Learning The Numpy Stack in Python</a>
                        </h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> 8 Weeks Long
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> Available Now
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="courses-details.html">
                            <img src="assets/images/courses/courses-8.jpg" alt="image">
                        </a>
                        <div class="price">$49</div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <img src="assets/images/courses/images-2.jpg" class="rounded-circle" alt="image">
                            <span>Sarah Taylor</span>
                        </div>
                        <h3>
                            <a href="courses-details.html">Statistics for Data Science and Business Analysis</a>
                        </h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> 7 Weeks Long
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> Available Now
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="courses-details.html">
                            <img src="assets/images/courses/courses-9.jpg" alt="image">
                        </a>
                        <div class="price">$59</div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <img src="assets/images/courses/images-3.jpg" class="rounded-circle" alt="image">
                            <span>David Warner</span>
                        </div>
                        <h3>
                            <a href="courses-details.html">Microsoft Excel - Excel from Beginner to Advanced</a>
                        </h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> 2 Weeks Long
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> Available Now
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="courses-details.html">
                            <img src="assets/images/courses/courses-10.jpg" alt="image">
                        </a>
                        <div class="price">$75</div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <img src="assets/images/courses/images-4.jpg" class="rounded-circle" alt="image">
                            <span>Merv Adrian</span>
                        </div>
                        <h3>
                            <a href="courses-details.html">Python Django Web Development: To-Do App</a>
                        </h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> 10 Weeks Long
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> Available Now
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="courses-details.html">
                            <img src="assets/images/courses/courses-11.jpg" alt="image">
                        </a>
                        <div class="price">$87</div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <img src="assets/images/courses/images-5.jpg" class="rounded-circle" alt="image">
                            <span>Elijah William</span>
                        </div>
                        <h3>
                            <a href="courses-details.html">Oracle SQL Developer : Essentials, Tips and Tricks</a>
                        </h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> 3 Weeks Long
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> Available Now
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="single-courses-box">
                    <div class="courses-image">
                        <a href="courses-details.html">
                            <img src="assets/images/courses/courses-12.jpg" alt="image">
                        </a>
                        <div class="price">$89</div>
                    </div>
                    <div class="courses-content">
                        <div class="course-author d-flex align-items-center">
                            <img src="assets/images/courses/images-6.jpg" class="rounded-circle" alt="image">
                            <span>Liam Oliver</span>
                        </div>
                        <h3>
                            <a href="courses-details.html">Learning A-Z™: Hands-On Python In Data Science</a>
                        </h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut labore et dolore.</p>
                        <ul class="courses-box-footer d-flex justify-content-between align-items-center">
                            <li>
                                <i class='bx bxs-book'></i> 2 Weeks Long
                            </li>
                            <li>
                                <i class='bx bxs-group'></i> Available Now
                            </li>
                        </ul>
                    </div>
                </div>
            </div> -->

            <!-- <div class="col-lg-12 col-md-12">
                <div class="pagination-area">
                    <a href="#" class="prev page-numbers"><i class='bx bx-chevrons-left'></i></a>
                    <span class="page-numbers current" aria-current="page">1</span>
                    <a href="#" class="page-numbers">2</a>
                    <a href="#" class="page-numbers">3</a>
                    <a href="#" class="page-numbers">4</a>
                    <a href="#" class="next page-numbers"><i class='bx bx-chevrons-right'></i></a>
                </div>
            </div> -->
        </div>
    </div>
</section>
<!-- End Courses Area -->
