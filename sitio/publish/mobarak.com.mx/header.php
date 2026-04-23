<!-- Preloader start -->
            <div id="preloader">
                <div class="preloader">
                    <span></span>
                    <span></span>
                </div>
            </div>
            <!-- Preloader End -->

            <!-- Header Start  -->
            <div id="header" class="section header-section transparent-header">
                <div class="container">
                    <!-- Header Wrap Start  -->
                    <div class="header-wrap">
                        <div class="header-logo">
                            <a href="<?php echo $ref_rel;?>"
                                ><img src="<?php echo $ref_rel;?>assets/images/mbk-2.png" alt=""
                            /></a>
                        </div>

                        <div class="header-menu d-none d-lg-block">
                            <ul class="main-menu">
                                <li class="<?= $_REQUEST["view"] == 'inicio' ? 'active-menu' : '' ?>">
                                    <a href="<?php echo $ref_rel;?>">Inicio</a>
                                </li>
                                <li class="<?= $_REQUEST["view"] == 'nosotros' ? 'active-menu' : '' ?>">
                                    <a href="<?php echo $ref_rel;?>nosotros">Nosotros</a>
                                </li>
                                <li class="<?= $_REQUEST["view"] == 'productos' ? 'active-menu' : '' ?>">
                                    <a href="<?php echo $ref_rel;?>productos">Productos</a>
                                </li>
                                <li class="<?= $_REQUEST["view"] == 'soluciones' ? 'active-menu' : '' ?>">
                                    <a href="<?php echo $ref_rel;?>soluciones"
                                        >Soluciones de negocio</a
                                    >
                                </li>
                                <li class="<?= $_REQUEST["view"] == 'servicios' ? 'active-menu' : '' ?>">
                                    <a href="<?php echo $ref_rel;?>servicios">Servicios</a>
                                </li>
                                <li class="<?= $_REQUEST["view"] == 'contacto' ? 'active-menu' : '' ?>">
                                    <a href="<?php echo $ref_rel;?>contacto">Contacto</a>
                                </li>
                            </ul>
                        </div>

                        <!-- Header Meta Start -->
                        <div class="header-meta">
                            <!-- Header Info Start -->
                            <div class="header-info d-none d-md-flex">
                                <div class="info-icon">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div class="info-text">
                                    <span>Contáctanos</span>
                                    <span class="number">
                                        <a href="<?php echo str_replace(' ', '', 'https://wa.me/' . $SECCIONES["CONTACTO"]["numero-telefono"][0]) . '?text=Hola,%20estoy%20interesado%20en%20más%20información'; ?>" target="_blank">
                                            +<?php echo $SECCIONES["CONTACTO"]["numero-telefono"][0]; ?>
                                        </a>
                                    </span>
                                </div>
                            </div>
                            <!-- Header Toggle Start -->
                            <div class="header-toggle d-lg-none">
                                <button data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </button>
                            </div>
                            <!-- Header Toggle End -->
                        </div>
                        <!-- Header Meta End  -->
                    </div>
                    <!-- Header Wrap End  -->
                </div>
            </div>
            <!-- Header End -->
            
			<!-- Offcanvas Start-->
            <div class="offcanvas offcanvas-start" id="offcanvasExample">
                <div class="offcanvas-header">
                    <!-- Offcanvas Logo Start -->
                    <div class="offcanvas-logo">
                        <a href="./"
                            ><img
                                src="<?php echo $ref_rel;?>assets/images/mbk-1.png"
                                alt=""
                        /></a>
                    </div>
                    <!-- Offcanvas Logo End -->
                    <button
                        type="button"
                        class="close-btn"
                        data-bs-dismiss="offcanvas"
                    >
                        <i class="flaticon-close"></i>
                    </button>
                </div>

                <!-- Offcanvas Body Start -->
                <div class="offcanvas-body">
                    <div class="offcanvas-menu">
                        <ul class="main-menu">
                            <li class="active-menu">
                                <a href="<?php echo $ref_rel;?>inicio">Inicio</a>
                            </li>
                            <li>
                                <a href="<?php echo $ref_rel;?>nosotros">Nosotros</a>
                            </li>
                            <li>
                                <a href="<?php echo $ref_rel;?>productos">Productos</a>
                            </li>
                            <li>
                                <a href="<?php echo $ref_rel;?>soluciones">Soluciones de negocio</a>
                            </li>
                            <li><a href="<?php echo $ref_rel;?>servicios">Servicios</a></li>
                            <li><a href="<?php echo $ref_rel;?>contacto">Contacto</a></li>
                        </ul>
                    </div>
                </div>
                <!-- Offcanvas Body End -->
            </div>
            <!-- Offcanvas End -->