<style>
    .btnHeaderMobile{
        border: 2px solid #F89D35;
        background-color: #F89D35;
        border-radius: 25px;
        color: white;
        width: 100%px;
        height: 38px;
        text-align: center;
        font-size: 1.4rem;
        padding: 0px 0px;
        font-weight: 500;
        letter-spacing: 0.08em;
    }

    .password-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        padding: 10px;
    }

    .password-wrapper i {
        position: absolute;
        right: 20px;
        cursor: pointer;
        color: #777;
        font-size: 18px;
        transition: color 0.3s ease-in-out;
    }

    /* Mobile */
    .password-wrapper-mobile {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    .password-wrapper-mobile i {
        position: absolute;
        right: 10px;
        cursor: pointer;
        color: #777;
        font-size: 18px;
        transition: color 0.3s ease-in-out;
        transform: translateY(-20%); 
    }

</style>

<?php
if($mensaje_error != ""){ ?>
            <script type="text/javascript">                    
                Swal.fire({
                        title: "Atención!",
                        text: "<?php echo $mensaje_error; ?>",
                        icon: "error",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                                window.location = "./inicio";
                        } 
                    })
            </script>
        <?php } ?>
<body class="rbt-header-sticky">
    <div id="vue-modal-registro">

    <!-- Start Header Area -->
    <header class="rbt-header rbt-header-4">
        <div class="rbt-sticky-placeholder"></div>
        <!-- Start Header Top -->
        <!--<div class="rbt-header-top rbt-header-top-1 variation-height-50 header-space-betwween bg-color-white border-top-bar-primary-color rbt-border-bottom d-none d-xl-block">
            <div class="container-fluid">
                <div class="rbt-header-sec align-items-center ">
                    <div class="rbt-header-sec-col rbt-header-left">
                        <div class="rbt-header-content">
                            <div class="header-info">
                                <ul class="rbt-information-list">
                                    <li>
                                        <a href="#"><i class="feather-phone"></i>+1-202-555-0174</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="rbt-separator"></div>
                            <div class="header-info">
                                <ul class="social-share-transparent">
                                    <li>
                                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-instagram"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-skype"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="fab fa-youtube"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="rbt-header-sec-col rbt-header-right">
                        <div class="rbt-header-content">
                            <div class="header-info">
                                <ul class="rbt-secondary-menu">
                                    <li><a href="my-account.html">My Account</a></li>
                                    <li><a href="#">FAQ</a></li>
                                    <li><a href="contact.html">Contact Us</a></li>
                                    <li><a href="privacy-policy.html">Privacy Policy</a></li>
                                    <li><a href="#">Terms & Condition</a></li>
                                </ul>
                            </div>
                            <div class="rbt-separator"></div>
                            <div class="header-info">
                                <div class="header-right-btn d-flex">
                                    <a class="rbt-btn rbt-switch-btn btn-gradient btn-xs" href="#">
                                        <span data-text="Join Now">Join Now</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- End Header Top -->

            <div class="rbt-header-wrapper header-space-betwween bg-color-white header-sticky">
                <div class="container-fluid">
                    <div class="mainbar-row rbt-navigation-start align-items-center">
                        <div class="header-left d-none d-xl-block" >     
                            <nav class="mainmenu-nav">
                                <ul class="mainmenu">
                                    <?php
                                    if ($_SESSION["logged_in"] == "true" && isset($_SESSION["logged_in"])) {
                                        ?>
                                        <li class="with-megamenu has-menu-child-item position-static">
                                            <a href="./start">INICIO</a>
                                        </li>
                                        <li class="with-megamenu has-menu-child-item">
                                            <a href="./course">NUESTRO CURSO</a>
                                        </li>
                                        <!--<li class="with-megamenu has-menu-child-item position-static">
                                            <a href="#">COMUNIDAD</a>
                                        </li>-->
                                        <li class="with-megamenu has-menu-child-item position-static">
                                            <a href="./perfil">MI PERFIL</a>
                                        </li>
                                        <li class="with-megamenu has-menu-child-item position-static">
                                            <a href="./tienda">TIENDA</a>
                                        </li>
                                        <li class="with-megamenu has-menu-child-item">
                                            <a href="./ranking">RANKING</a>
                                        </li>
                                        <?php
                                    }
                                    ?>
                                    <?php
                                    if (!$_SESSION["logged_in"] == "true" && !isset($_SESSION["logged_in"])) {
                                        ?>
                                        <li class="with-megamenu has-menu-child-item position-static">
                                            <a href="./inicio">INICIO</a>
                                        </li>
                                        <li class="with-megamenu has-menu-child-item">
                                            <a href="./course">NUESTRO CURSO</a>
                                        </li>
                                        <a class="bottom2" id="btnSesion" style="color: #F89D35;" href="#">INICIA SESIÓN</a>
                                        <a class="bottom3" href="./payment" style="color: white;">REGÍSTRATE</a>
                                        <?php
                                    }
                                    ?>
    <!----------------------------------------------------------MODALES --------------------------------------------------------------------------->           
                <dialog id="modal">
                    <button id="btncerrar" href="#"><i class="fa-solid fa-xmark"></i></button>
                    <form>
                    <p class="tittleform">Regístrate o inicia sesión</p>
                    <p class="formQues">¿Cuál es tu correo electrónico?</p>
                    <input class="formInput"type="text" placeholder="Correo electrónico" id="input-email" name="email" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">¿Tu contraseña?</p>
                    <!-- <input class="formInput" placeholder="Contraseña" id="pass" name="pass" type="password" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;"> -->
                    <div class="password-wrapper">
                        <input class="form-input" placeholder="Contraseña" id="pass" name="pass" type="password"  style="border-color: #FEF9EF; background-color: #FEF9EF;">
                        <i id="togglePassword" class="fa-solid fa-eye" ></i>
                    </div>
                    <div class="boton">
                    <button class="bottom4" style="width: 360px; color: white" type="submit" name="login" value="login">Inicia sesión</button>
                    </div>
                    <a class="textform" href="./payment">Crea Una Cuenta</a>
                    <a class="textform1" style="cursor: pointer;" href="./correo-contraseña">¿Olvídaste tu contraseña?</a>
                    </form>
                </dialog>
                <dialog id="modal2">
                    <button id="btncerrar2" href="#" ><i class="fa-solid fa-xmark"></i></button>
                    <form>
                    <p class="tittleform">Regístrate a Curso Educación Emocional MATEA!</p>
                    <p class="formQues">¿Cuál es tu nombre?</p>
                    <input class="formInput" type="text" v-model="registro.NOMBRE" placeholder="Nombre" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">¿Cuál es tu correo electrónico?</p>
                    <input class="formInput" type="text" v-model="registro.CORREO" placeholder="Correo electrónico" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">¿Tu contraseña?</p>
                    <input class="formInput" type="password" @input="validarContraseña()" v-model="registro.CONTRASENA" placeholder="Contraseña"  style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Confirma tu contraseña</p>
                    <input class="formInput" type="password"  @input="validarContraseña()" v-model="registro.CONTRASENA_CONFIRMA" placeholder="Contraseña" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p v-if="!contrasenaCoincide" class="text-muted" style="font-size: 12px; color: rgb(108, 117, 125); margin-left: 2vh; height: 1vh;">Contraseña no coincide</p>
                    <p class="formQues">Número de celular</p>
                    <input class="formInput" type="text" v-model="registro.CELULAR" placeholder="Número celular" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Grado que impartes</p>
                    <input class="formInput" type="text" v-model="registro.GRADO_ESTUDIOS" placeholder="Grado de estudios" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Colegio al que perteneces</p>
                    <input class="formInput" type="text" v-model="registro.COLEGIO" placeholder="Colegio al que perteneces" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Estado</p>
                    <input class="formInput" type="text" v-model="registro.ESTADO" placeholder="Estado" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Fecha de nacimiento</p>
                    <input class="formInput" type="date" v-model="registro.FECHA_NACIMIENTO" placeholder="Grado de estudios" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Sexo</p>
                    <input class="formInput" type="text"  v-model="registro.SEXO" placeholder="Sexo" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">            
                    <div class="boton">
                    <button class="bottom4" style="width: 360px; color: white" @click="agregarUsuario()">Comienza tu viaje de aprendizaje</button>
                    </div>
                        <a class="textform">Ingresa con tu cuenta</a>
                        <a class="textform2" style="cursor: pointer;" href="./correo-contraseña">¿Olvídaste tu contraseña?</a>
                    </form>
                </dialog>                  

    <!----------------------------------------------------------MODALES --------------------------------------------------------------------------->             
             </div>    
            
             <?php
                if (!$_SESSION["logged_in"] == "true" && !isset($_SESSION["logged_in"])) {
            ?>
            <div class="rbt-main-navigation ">
                <div class="logo logo-dark">
                    <a href="index.html">
                        <img src="assets/images/logo/logo1.jpeg" class="img-logo-encuentos" alt="Education Logo Images">
                    </a>
                </div>
            </div>  
            <?php
                }
            ?>
            
                    <div class="redessociales">    
                        <div class="social-iconn">                         
                        <a style="color: white" target="_blank" href="https://www.facebook.com/fundacionencuentos"><i class="fa-brands fa-facebook-f"></i></a>
                        </div>  
                        <div class="social-iconn">
                        <a style="color: white" target="_blank" href="https://www.youtube.com/channel/UCTWZbhAYuel7pqvKQlWBxWA"><i class="fa-brands fa-youtube"></i></a> 
                        </div>   
                        <div class="social-iconn">
                        <a style="color: white" target="_blank" href="https://www.instagram.com/encuentosteencuentro/?igshid=YmMyMTA2M2Y%3D"><i class="fa-brands fa-instagram"></i></a>  
                        </div>                                     
                    </div>
                    <div class="redessociales">
                        <div class="social-iconn2">                         
                        <a style="color: #F89D35;" target="_blank" href="https://encuentos.com.mx/"><i class="fa-solid fa-globe"></i></a>
                        </div> 
                        <div class="social-iconn2">                         
                        <a style="color: #F89D35;" target="_blank" href="https://wa.me/525543454097"><i class="fa-brands fa-whatsapp"></i></a>
                        </div> 

                    </div>
                    <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"){ ?>
                        <div class="redessociales ml--0">
                            <a href="<?php echo $ref_rel;?>inicio?logout=true" class="bottom3 mt-0" style="color:white; width:170px"><i class="fa-solid fa-arrow-right-from-bracket"></i></i> CERRAR SESIÓN</a>
                        </div>
                    <?php } ?>
            <div class="header-right">
                <!-- Start Mobile-Menu-Bar -->
                <div class="mobile-menu-bar d-block d-xl-none">
                    <div class="hamberger">
                        <button class="hamberger-button rbt-round-btn">
                            <i class="feather-menu"></i>
                        </button>
                    </div>
                </div>
                <!-- Start Mobile-Menu-Bar -->
            </div>

            <!-- Start Search Dropdown  -->
            <div class="rbt-search-dropdown">
                <div class="wrapper">
                    <div class="row">
                        <div class="col-lg-12">
                            <form action="#">
                                <input type="text" placeholder="What are you looking for?">
                                <div class="submit-btn">
                                    <a class="rbt-btn btn-gradient btn-md" href="#">Search</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="rbt-separator-mid">
                        <hr class="rbt-separator m-0">
                    </div>

                    <div class="row g-4 pt--30 pb--60">
                        <div class="col-lg-12">
                            <div class="section-title">
                                <h5 class="rbt-title-style-2">Our Top Course</h5>
                            </div>
                        </div>

                        <!-- Start Single Card  -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                            <div class="rbt-card variation-01 rbt-hover">
                                <div class="rbt-card-img">
                                    <a href="course-details.html">
                                        <img src="assets/images/course/course-online-01.jpg" alt="Card image">
                                    </a>
                                </div>
                                <div class="rbt-card-body">
                                    <h5 class="rbt-card-title"><a href="course-details.html">React Js</a>
                                    </h5>
                                    <div class="rbt-review">
                                        <div class="rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <span class="rating-count"> (15 Reviews)</span>
                                    </div>
                                    <div class="rbt-card-bottom">
                                        <div class="rbt-price">
                                            <span class="current-price">$15</span>
                                            <span class="off-price">$25</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Card  -->

                        <!-- Start Single Card  -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                            <div class="rbt-card variation-01 rbt-hover">
                                <div class="rbt-card-img">
                                    <a href="course-details.html">
                                        <img src="assets/images/course/course-online-02.jpg" alt="Card image">
                                    </a>
                                </div>
                                <div class="rbt-card-body">
                                    <h5 class="rbt-card-title"><a href="course-details.html">Java Program</a>
                                    </h5>
                                    <div class="rbt-review">
                                        <div class="rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <span class="rating-count"> (15 Reviews)</span>
                                    </div>
                                    <div class="rbt-card-bottom">
                                        <div class="rbt-price">
                                            <span class="current-price">$10</span>
                                            <span class="off-price">$40</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Card  -->

                        <!-- Start Single Card  -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                            <div class="rbt-card variation-01 rbt-hover">
                                <div class="rbt-card-img">
                                    <a href="course-details.html">
                                        <img src="assets/images/course/course-online-03.jpg" alt="Card image">
                                    </a>
                                </div>
                                <div class="rbt-card-body">
                                    <h5 class="rbt-card-title"><a href="course-details.html">Web Design</a>
                                    </h5>
                                    <div class="rbt-review">
                                        <div class="rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <span class="rating-count"> (15 Reviews)</span>
                                    </div>
                                    <div class="rbt-card-bottom">
                                        <div class="rbt-price">
                                            <span class="current-price">$10</span>
                                            <span class="off-price">$20</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Card  -->

                        <!-- Start Single Card  -->
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                            <div class="rbt-card variation-01 rbt-hover">
                                <div class="rbt-card-img">
                                    <a href="course-details.html">
                                        <img src="assets/images/course/course-online-04.jpg" alt="Card image">
                                    </a>
                                </div>
                                <div class="rbt-card-body">
                                    <h5 class="rbt-card-title"><a href="course-details.html">Web Design</a>
                                    </h5>
                                    <div class="rbt-review">
                                        <div class="rating">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <span class="rating-count"> (15 Reviews)</span>
                                    </div>
                                    <div class="rbt-card-bottom">
                                        <div class="rbt-price">
                                            <span class="current-price">$20</span>
                                            <span class="off-price">$40</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Card  -->
                    </div>

                </div>
            </div>
            <!-- End Search Dropdown  -->
        </div>

    </header>
    <!-- Mobile Menu Section -->
    <div class="popup-mobile-menu">
        <div class="inner-wrapper">
            <div class="inner-top">
                <div class="content">
                    <div class="logo">
                        <div class="logo d-none logo-light">
                            <a href="index.html">
                                <img src="assets/images/logo/logo1.jpeg" alt="Education Logo Images">
                            </a>
                        </div>
                    </div>
                    <div class="rbt-btn-close">
                        <button class="close-button rbt-round-btn"><i class="feather-x"></i></button>
                    </div>
                </div>
                <!-- <p class="description">Histudy is a education website template. You can customize all.</p> -->
                <!-- <ul class="navbar-top-left rbt-information-list justify-content-start mt-4">
                    <li>
                        <a href="mailto:hello@example.com"><i class="feather-mail"></i>example@gmail.com</a>
                    </li>
                    <li>
                        <a href="#"><i class="feather-phone"></i>(302) 555-0107</a>
                    </li>
                </ul> -->
            </div>

            <nav class="mainmenu-nav">
                <ul class="mainmenu">
                    <?php
                        if ($_SESSION["logged_in"] == "true" && isset($_SESSION["logged_in"])) {
                            ?>
                            <li class="position-static">
                                <a class="fw-bold" href="./start" style="color:#F89D35">INICIO</a>
                            </li>
                            <li class="position-static">
                                <a class="fw-bold" href="./course" style="color:#F89D35">NUESTRO CURSO</a>
                            </li>
                            <li class="position-static">
                                <a class="fw-bold" href="./perfil" style="color:#F89D35">MI PERFIL</a>
                            </li>
                            <li class="position-static">
                                <a  class="fw-bold" href="./tienda" style="color:#F89D35">TIENDA</a>
                            </li>
                            <li class="position-static">
                                <a class="fw-bold" href="./ranking" style="color:#F89D35">RANKING</a>
                            </li>
                            <?php
                        }
                    ?>
                                    
                    <!-- <li class="with-megamenu has-menu-child-item">
                        <a href="#">Courses <i class="feather-chevron-down"></i></a>
                        <div class="rbt-megamenu grid-item-2">
                            <div class="wrapper">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="mega-top-banner">
                                            <div class="content">
                                                <h4 class="title">Developer hub</h4>
                                                <p class="description">Start building fast, with code samples, key resources and more.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row row--15">
                                    <div class="col-lg-12 col-xl-6 col-xxl-6 single-mega-item">
                                        <h3 class="rbt-short-title">Course Layout</h3>
                                        <ul class="mega-menu-item">
                                            <li><a href="course-filter-one-toggle.html">Filter One Toggle</a></li>
                                            <li><a href="course-filter-one-open.html">Filter One Open</a></li>
                                            <li><a href="course-filter-two-toggle.html">Filter Two Toggle</a></li>
                                            <li><a href="course-filter-two-open.html">Filter Two Open</a></li>
                                            <li><a href="course-with-tab.html">Course With Tab</a></li>
                                            <li><a href="course-with-tab-two.html">Course With Tab Two</a></li>
                                            <li><a href="course-card-2.html">Course Card Two</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-12 col-xl-6 col-xxl-6 single-mega-item">
                                        <h3 class="rbt-short-title">Course Layout</h3>
                                        <ul class="mega-menu-item">
                                            <li><a href="course-card-3.html">Course Card Three</a></li>
                                            <li><a href="course-masonry.html">Course Masonry</a></li>
                                            <li><a href="course-with-sidebar.html">Course With Sidebar</a></li>
                                            <li><a href="course-details.html">Course Details</a></li>
                                            <li><a href="course-details-2.html">Course Details Two</a></li>
                                            <li><a href="lesson.html">Course Lesson <span class="rbt-badge-card">New</span></a></li>
                                            <li><a href="create-course.html">Create Course <span class="rbt-badge-card">New</span></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <ul class="nav-quick-access">
                                            <li><a href="#"><i class="feather-folder-minus"></i> Quick Start Guide</a></li>
                                            <li><a href="#"><i class="feather-folder-minus"></i> For Open Source</a></li>
                                            <li><a href="#"><i class="feather-folder-minus"></i> API Status</a></li>
                                            <li><a href="#"><i class="feather-folder-minus"></i> Support</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="has-dropdown has-menu-child-item">
                        <a href="#">Dashboard
                            <i class="feather-chevron-down"></i>
                        </a>
                        <ul class="submenu">
                            <li class="has-dropdown"><a href="#">Instructor Dashboard</a>
                                <ul class="submenu">
                                    <li><a href="instructor-dashboard.html">Dashboard</a></li>
                                    <li><a href="instructor-profile.html">Profile</a></li>
                                    <li><a href="instructor-enrolled-courses.html">Enrolled Courses</a></li>
                                    <li><a href="instructor-wishlist.html">Wishlist</a></li>
                                    <li><a href="instructor-reviews.html">Reviews</a></li>
                                    <li><a href="instructor-my-quiz-attempts.html">My Quiz Attempts</a></li>
                                    <li><a href="instructor-order-history.html">Order History</a></li>
                                    <li><a href="instructor-course.html">My Course</a></li>
                                    <li><a href="instructor-announcements.html">Announcements</a></li>
                                    <li><a href="instructor-quiz-attempts.html">Quiz Attempts</a></li>
                                    <li><a href="instructor-assignments.html">Assignments</a></li>
                                    <li><a href="instructor-settings.html">Settings</a></li>
                                </ul>
                            </li>
                            <li class="has-dropdown"><a href="#">Student Dashboard</a>
                                <ul class="submenu">
                                    <li><a href="student-dashboard.html">Dashboard</a></li>
                                    <li><a href="student-profile.html">Profile</a></li>
                                    <li><a href="student-enrolled-courses.html">Enrolled Courses</a></li>
                                    <li><a href="student-wishlist.html">Wishlist</a></li>
                                    <li><a href="student-reviews.html">Reviews</a></li>
                                    <li><a href="student-my-quiz-attempts.html">My Quiz Attempts</a></li>
                                    <li><a href="student-order-history.html">Order History</a></li>
                                    <li><a href="student-settings.html">Settings</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>

                    <li class="with-megamenu has-menu-child-item position-static">
                        <a href="#">Pages <i class="feather-chevron-down"></i></a>
                        <div class="rbt-megamenu grid-item-4">
                            <div class="wrapper">
                                <div class="row row--15">
                                    <div class="col-lg-12 col-xl-3 col-xxl-3 single-mega-item">
                                        <h3 class="rbt-short-title">Get Started</h3>
                                        <ul class="mega-menu-item">
                                            <li><a href="about-us-01.html">About Us</a></li>
                                            <li><a href="about-us-02.html">About Us 02</a></li>
                                            <li><a href="event-grid.html">Event Grid</a></li>
                                            <li><a href="event-list.html">Event List</a></li>
                                            <li><a href="event-sidebar.html">Event Sidebar</a></li>
                                            <li><a href="event-details.html">Event Details</a></li>
                                            <li><a href="academy-gallery.html">Academy Gallery</a></li>
                                            <li><a href="admission-guide.html">Admission Guide</a></li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-12 col-xl-3 col-xxl-3 single-mega-item">
                                        <h3 class="rbt-short-title">Get Started</h3>
                                        <ul class="mega-menu-item">
                                            <li><a href="profile.html">Profile</a></li>
                                            <li><a href="contact.html">Contact Us</a></li>
                                            <li><a href="become-a-teacher.html">Become a Teacher</a></li>
                                            <li><a href="instructor.html">Instructor</a></li>
                                            <li><a href="faqs.html">FAQS</a></li>
                                            <li><a href="privacy-policy.html">Privacy Policy</a></li>
                                            <li><a href="404.html">404 Page</a></li>
                                            <li><a href="maintenance.html">Maintenance</a></li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-12 col-xl-3 col-xxl-3 single-mega-item">
                                        <h3 class="rbt-short-title">Shop Pages</h3>
                                        <ul class="mega-menu-item">
                                            <li><a href="shop.html">Shop <span class="rbt-badge-card">Sale Anything</span></a></li>
                                            <li><a href="single-product.html">Single Product</a></li>
                                            <li><a href="cart.html">Cart Page</a></li>
                                            <li><a href="checkout.html">Checkout</a></li>
                                            <li><a href="wishlist.html">Wishlist Page</a></li>
                                            <li><a href="my-account.html">My Acount</a></li>
                                            <li><a href="login.html">Login & Register</a></li>
                                            <li><a href="subscription.html">Subscription</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-12 col-xl-3 col-xxl-3 single-mega-item">
                                        <div class="mega-category-item">
                                            <div class="nav-category-item">
                                                <div class="thumbnail">
                                                    <div class="image"><img src="assets/images/course/category-2.png" alt="Course images"></div>
                                                    <a href="course-filter-one-toggle.html">
                                                        <span>Online Education</span>
                                                        <i class="feather-chevron-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-category-item">
                                                <div class="thumbnail">
                                                    <div class="image"><img src="assets/images/course/category-1.png" alt="Course images"></div>
                                                    <a href="course-filter-one-toggle.html">
                                                        <span>Language Club</span>
                                                        <i class="feather-chevron-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-category-item">
                                                <div class="thumbnail">
                                                    <div class="image"><img src="assets/images/course/category-4.png" alt="Course images"></div>
                                                    <a href="course-filter-one-toggle.html">
                                                        <span>University Status</span>
                                                        <i class="feather-chevron-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-category-item">
                                                <div class="thumbnail">
                                                    <a href="course-filter-one-toggle.html">
                                                        <span>Course School</span>
                                                        <i class="feather-chevron-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="nav-category-item">
                                                <div class="thumbnail">
                                                    <div class="image"><img src="assets/images/course/category-9.png" alt="Course images"></div>
                                                    <a href="course-filter-one-toggle.html">
                                                        <span>Academy</span>
                                                        <i class="feather-chevron-right"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="with-megamenu has-menu-child-item position-static">
                        <a href="#">Elements <i class="feather-chevron-down"></i></a>
                        <div class="rbt-megamenu grid-item-3">
                            <div class="wrapper">
                                <div class="row row--15 single-dropdown-menu-presentation">
                                    <div class="col-lg-4 col-xxl-4 single-mega-item">
                                        <ul class="mega-menu-item">
                                            <li><a href="style-guide.html">Style Guide <span class="rbt-badge-card">Hot</span></a></li>
                                            <li><a href="accordion.html">Accordion</a></li>
                                            <li><a href="advancetab.html">Advance Tab</a></li>
                                            <li><a href="about.html">About <span class="rbt-badge-card">New</span></a></li>
                                            <li><a href="brand.html">Brand</a></li>
                                            <li><a href="button.html">Button</a></li>
                                            <li><a href="badge.html">Badge</a></li>
                                            <li><a href="card.html">Card</a></li>
                                            <li><a href="#">& More Coming</a></li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-4 col-xxl-4 single-mega-item">
                                        <ul class="mega-menu-item">
                                            <li><a href="call-to-action.html">Call To Action</a></li>
                                            <li><a href="counterup.html">Counter</a></li>
                                            <li><a href="category.html">Categories</a></li>
                                            <li><a href="header.html">Header Style</a></li>
                                            <li><a href="newsletter.html">Newsletter</a></li>
                                            <li><a href="team.html">Team</a></li>
                                            <li><a href="social.html">Social</a></li>
                                            <li><a href="list-style.html">List Style</a></li>
                                            <li><a href="#">& More Coming</a></li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-4 col-xxl-4 single-mega-item">
                                        <ul class="mega-menu-item">
                                            <li><a href="gallery.html">Gallery</a></li>
                                            <li><a href="pricing.html">Pricing</a></li>
                                            <li><a href="progressbar.html">Progressbar</a></li>
                                            <li><a href="testimonial.html">Testimonial</a></li>
                                            <li><a href="service.html">Service</a></li>
                                            <li><a href="split.html">Split Area</a></li>
                                            <li><a href="search.html">Search Style</a></li>
                                            <li><a href="instagram.html">Instagram Style</a></li>
                                            <li><a href="#">& More Coming</a></li>
                                        </ul>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="btn-wrapper">
                                            <a class="rbt-btn btn-gradient hover-icon-reverse square btn-xl w-100 text-center mt--30 hover-transform-none" href="#">
                                                <span class="icon-reverse-wrapper">
                                        <span class="btn-text">Visit Histudy Template</span>
                                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="with-megamenu has-menu-child-item position-static">
                        <a href="#">Blog <i class="feather-chevron-down"></i></a>
                        <div class="rbt-megamenu grid-item-3">
                            <div class="wrapper">
                                <div class="row row--15">
                                    <div class="col-lg-12 col-xl-4 col-xxl-4 single-mega-item">
                                        <h3 class="rbt-short-title">Blog Styles</h3>
                                        <ul class="mega-menu-item">
                                            <li><a href="blog-list.html">Blog List</a></li>
                                            <li><a href="blog.html">Blog Grid</a></li>
                                            <li><a href="blog-grid-minimal.html">Blog Grid Minimal</a></li>
                                            <li><a href="blog-with-sidebar.html">Blog With Sidebar</a></li>
                                            <li><a href="blog-details.html">Blog Details</a></li>
                                            <li><a href="post-format-standard.html">Post Format Standard</a></li>
                                            <li><a href="post-format-gallery.html">Post Format Gallery</a></li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-12 col-xl-4 col-xxl-4 single-mega-item">
                                        <h3 class="rbt-short-title">Get Started</h3>
                                        <ul class="mega-menu-item">
                                            <li><a href="post-format-quote.html">Post Format Quote</a></li>
                                            <li><a href="post-format-audio.html">Post Format Audio</a></li>
                                            <li><a href="post-format-video.html">Post Format Video</a></li>
                                            <li><a href="#">Media Under Title <span class="rbt-badge-card">Coming</span></a></li>
                                            <li><a href="#">Sticky Sidebar <span class="rbt-badge-card">Coming</span></a></li>
                                            <li><a href="#">Auto Masonry <span class="rbt-badge-card">Coming</span></a></li>
                                            <li><a href="#">Meta Overlaid <span class="rbt-badge-card">Coming</span></a></li>
                                        </ul>
                                    </div>

                                    <div class="col-lg-12 col-xl-4 col-xxl-4 single-mega-item">
                                        <div class="rbt-ads-wrapper">
                                            <a class="d-block" href="#"><img src="assets/images/service/mobile-cat.jpg" alt="Education Images"></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li> -->
                    <?php if (!isset($_SESSION["logged_in"]) && !$_SESSION["logged_in"] == "true") { ?>
                    <li class="position-static">
                        <a class="fw-bold" href="./inicio" style="color:#F89D35">INICIO</a>
                    </li>
                    <li class="position-static">
                        <a class="fw-bold" href="./course" style="color:#F89D35">NUESTRO CURSO</a>
                    </li>
                    <li class="position-static">
                        <a class="btnHeaderMobile w-100 p-0 d-flex align-items-center justify-content-center mb--5 mt--10" style="background-color:white; color:#F89D35" id="btnSesionMobile" href="#">INICIA SESIÓN</a>
                    </li>
                    <li class="position-static">
                        <a class="btnHeaderMobile w-100 p-0 d-flex align-items-center justify-content-center mb--10 mt--5" id="btnRegistroMobile" href="./payment">REGÍSTRATE</a>
                    </li>
                    <?php } ?>
                    <!-- MODALES MOBILE -->
                    <dialog id="modal3">
                    <button id="btncerrar3" href="#"><i class="fa-solid fa-xmark"></i></button>
                    <form>
                    <p class="tittleform">Regístrate o inicia sesión</p>
                    <p class="formQues">¿Cuál es tu correo electrónico?</p>
                    <input class="formInput"type="text" placeholder="Correo electrónico" id="input-email_mobile" name="email" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">¿Tu contraseña?</p>
                    <!-- <input class="formInput" placeholder="Contraseña" id="pass_mobile" name="pass" type="password" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;"> -->
                    <div class="password-wrapper-mobile">
                        <!-- <input class="form-input" placeholder="Contraseña" id="pass" name="pass" type="password" > -->
                        <input class="formInput" placeholder="Contraseña" id="pass_mobile" name="pass" type="password" style="border-color: #FEF9EF; background-color: #FEF9EF;">
                        <i id="togglePassword_mobile" class="fa-solid fa-eye" ></i>
                    </div>
                    <div class="boton">
                    <button class="bottom4" style="width: 360px; color: white" type="submit" name="login" value="login">Inicia sesión</button>
                    </div>
                    <a class="textform" href="./payment">Crea Una Cuenta</a>
                    <a class="textform1" style="cursor: pointer;" href="./correo-contraseña">¿Olvídaste tu contraseña?</a>
                    </form>
                </dialog>
                <dialog id="modal4">
                    <button id="btncerrar4" href="#" ><i class="fa-solid fa-xmark"></i></button>
                    <form>
                    <p class="tittleform">Regístrate a Curso Educación Emocional MATEA!</p>
                    <p class="formQues">¿Cuál es tu nombre?</p>
                    <input class="formInput" type="text" v-model="registro.NOMBRE" placeholder="Nombre" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">¿Cuál es tu correo electrónico?</p>
                    <input class="formInput" type="text" v-model="registro.CORREO" placeholder="Correo electrónico" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">¿Tu contraseña?</p>
                    <input class="formInput" type="password" @input="validarContraseña()" v-model="registro.CONTRASENA" placeholder="Contraseña"  style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Confirma tu contraseña</p>
                    <input class="formInput" type="password"  @input="validarContraseña()" v-model="registro.CONTRASENA_CONFIRMA" placeholder="Contraseña" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p v-if="!contrasenaCoincide" class="text-muted" style="font-size: 12px; color: rgb(108, 117, 125); margin-left: 2vh; height: 1vh;">Contraseña no coincide</p>
                    <p class="formQues">Número de celular</p>
                    <input class="formInput" type="text" v-model="registro.CELULAR" placeholder="Número celular" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Grado que impartes</p>
                    <input class="formInput" type="text" v-model="registro.GRADO_ESTUDIOS" placeholder="Grado de estudios" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Colegio al que perteneces</p>
                    <input class="formInput" type="text" v-model="registro.COLEGIO" placeholder="Colegio al que perteneces" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Estado</p>
                    <input class="formInput" type="text" v-model="registro.ESTADO" placeholder="Estado" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Fecha de nacimiento</p>
                    <input class="formInput" type="date" v-model="registro.FECHA_NACIMIENTO" placeholder="Grado de estudios" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">
                    <p class="formQues">Sexo</p>
                    <input class="formInput" type="text"  v-model="registro.SEXO" placeholder="Sexo" style="margin-bottom: 10px; border-color: #FEF9EF; background-color: #FEF9EF;">            
                    <div class="boton">
                    <button class="bottom4" style="width: 360px; color: white" @click="agregarUsuario()">Comienza tu viaje de aprendizaje</button>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <a class="textform text-break text-start text-sm-start">Ingresa con tu cuenta</a>
                        </div>
                        <div class="col-8">
                            <a class="textform2 text-start text-sm-start text-break" style="cursor: pointer;" href="./correo-contraseña">¿Olvídaste tu contraseña?</a>
                        </div>
                    </div>
                    </form>
                </dialog>
                        <!-- //MODALES MOBILE -->
                    <?php if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"){ ?>
                        <div class="rbt-btn-wrapper mb--20">
                                <a href="<?php echo $ref_rel;?>inicio?logout=true" class="btnHeaderMobile w-100 p-0 d-flex align-items-center justify-content-center mb--10 mt--5"><i class="fa-solid fa-arrow-right-from-bracket"></i></i> <span> CERRAR SESIÓN</span></a>
                        </div>
                    <?php } ?>
                </ul>
            </nav>

            <div class="mobile-menu-bottom">
                <div class="social-share-wrapper">
                    <span class="rbt-short-title d-block">síguenos en nuestras redes sociales y contáctanos</span>
                    <ul class="social-icon social-default transparent-with-border justify-content-start mt--10">
                        <li class="d-flex align-items-center justify-content-center">
                            <a class="border-0 d-flex align-items-center justify-content-center" style="background-color: #F89D35;" target="_blank" href="https://www.facebook.com/fundacionencuentos"><i class="fa-brands fa-facebook-f color-white fa-xl"></i></a>
                        </li>
                        <li class="d-flex align-items-center justify-content-center">
                            <a class="border-0 d-flex align-items-center justify-content-center" style="background-color: #F89D35;" target="_blank" href="https://www.youtube.com/channel/UCTWZbhAYuel7pqvKQlWBxWA"><i class="fa-brands fa-youtube color-white fa-xl"></i></a> 
                        </li>
                        <li class="d-flex align-items-center justify-content-center">
                            <a class="border-0 d-flex align-items-center justify-content-center" style="background-color: #F89D35;" target="_blank" href="https://www.instagram.com/encuentosteencuentro/?igshid=YmMyMTA2M2Y%3D"><i class="fa-brands fa-instagram fa-xl color-white"></i></a>  
                        </li>
                        <li class="d-flex align-items-center justify-content-center">
                            <a class="bg-white d-flex align-items-center justify-content-center" style="color: #F89D35; border: 2px solid #F89D35;" target="_blank" href="https://encuentos.com.mx/"><i class="fa-solid fa-globe fa-xl"></i></a>
                        </li>
                        <li class="d-flex align-items-center justify-content-center">
                            <a class="bg-white d-flex align-items-center justify-content-center" style="color: #F89D35; border: 2px solid #F89D35;" target="_blank" href="https://wa.me/525543454097"><i class="fa-brands fa-whatsapp fa-xl"></i></a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
    <!-- Start Side Vav -->
    <div class="rbt-cart-side-menu">
        <div class="inner-wrapper">
            <div class="inner-top">
                <div class="content">
                    <div class="title">
                        <h4 class="title mb--0">Your shopping cart</h4>
                    </div>
                    <div class="rbt-btn-close" id="btn_sideNavClose">
                        <button class="minicart-close-button rbt-round-btn"><i class="feather-x"></i></button>
                    </div>
                </div>
            </div>
            <nav class="side-nav w-100">
                <ul class="rbt-minicart-wrapper">
                    <li class="minicart-item">
                        <div class="thumbnail">
                            <a href="#">
                                <img src="assets/images/product/1.jpg" alt="Product Images">
                            </a>
                        </div>
                        <div class="product-content">
                            <h6 class="title"><a href="single-product.html">Miracle Morning</a></h6>

                            <span class="quantity">1 * <span class="price">$22</span></span>
                        </div>
                        <div class="close-btn">
                            <button class="rbt-round-btn"><i class="feather-x"></i></button>
                        </div>
                    </li>

                    <li class="minicart-item">
                        <div class="thumbnail">
                            <a href="#">
                                <img src="assets/images/product/7.jpg" alt="Product Images">
                            </a>
                        </div>
                        <div class="product-content">
                            <h6 class="title"><a href="single-product.html">Happy Strong</a></h6>

                            <span class="quantity">1 * <span class="price">$30</span></span>
                        </div>
                        <div class="close-btn">
                            <button class="rbt-round-btn"><i class="feather-x"></i></button>
                        </div>
                    </li>

                    <li class="minicart-item">
                        <div class="thumbnail">
                            <a href="#">
                                <img src="assets/images/product/3.jpg" alt="Product Images">
                            </a>
                        </div>
                        <div class="product-content">
                            <h6 class="title"><a href="single-product.html">Rich Dad Poor Dad</a></h6>

                            <span class="quantity">1 * <span class="price">$50</span></span>
                        </div>
                        <div class="close-btn">
                            <button class="rbt-round-btn"><i class="feather-x"></i></button>
                        </div>
                    </li>

                    <li class="minicart-item">
                        <div class="thumbnail">
                            <a href="#">
                                <img src="assets/images/product/4.jpg" alt="Product Images">
                            </a>
                        </div>
                        <div class="product-content">
                            <h6 class="title"><a href="single-product.html">Momentum Theorem</a></h6>

                            <span class="quantity">1 * <span class="price">$50</span></span>
                        </div>
                        <div class="close-btn">
                            <button class="rbt-round-btn"><i class="feather-x"></i></button>
                        </div>
                    </li>
                </ul>
            </nav>

            <div class="rbt-minicart-footer">
                <hr class="mb--0">
                <div class="rbt-cart-subttotal">
                    <p class="subtotal"><strong>Subtotal:</strong></p>
                    <p class="price">$121</p>
                </div>
                <hr class="mb--0">
                <div class="rbt-minicart-bottom mt--20">
                    <div class="view-cart-btn">
                        <a class="rbt-btn btn-border icon-hover w-100 text-center" href="#">
                            <span class="btn-text">View Cart</span>
                            <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                        </a>
                    </div>
                    <div class="checkout-btn mt--20">
                        <a class="rbt-btn btn-gradient icon-hover w-100 text-center" href="#">
                            <span class="btn-text">Checkout</span>
                            <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- End Side Vav -->
    <a class="close_side_menu" href="javascript:void(0);"></a>
    </div>

    <script>
        document.addEventListener('click', function(event)
        {
            if(event.target.matches('#togglePassword, #togglePassword *'))
            {
                event.preventDefault();
                let passwordInput = document.getElementById("pass");
                let icon = event.target.closest('#togglePassword') || event.target;
                if(passwordInput.type === "password")
                {
                    passwordInput.type = "text";
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                }
                else
                {
                    passwordInput.type = "password";
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                }
            }
        });
        //MOBILE
        document.addEventListener('touchstart', function(event)
        {
            if(event.target.matches('#togglePassword_mobile, #togglePassword_mobile *'))
            {
                event.preventDefault();
                let passwordInput = document.getElementById("pass_mobile");
                let icon = event.target.closest('#togglePassword_mobile') || event.target;
                if(passwordInput.type === "password")
                {
                    passwordInput.type = "text";
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                }
                else
                {
                    passwordInput.type = "password";
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                }
            }
        },
        {
            passive: false
        });
    </script>
    