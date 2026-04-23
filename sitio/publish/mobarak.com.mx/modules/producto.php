        <?php
            if (!isset($_GET["p"]) || $_GET["p"] == "") {
                echo '<script type="text/javascript">window.history.back();</script>';
            }
        
            $data = array(
                "p" => $_GET['p'],
            );

            $PRODUCTO = get_ecommerce_producto($token, $data['p']);
            $PRODUCTO_INFO = $PRODUCTO["DATOS_ADICIONALES_PRODUCTO"];
            $PRODUCTO = $PRODUCTO["DATOS_GENERALES_PRODUCTO"];
        ?> 
        <!-- Page Banner Start -->
        <div class="section page-banner-section" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRODUCTOS"]["encabezado-productos"][0]; ?>);">
            <div class="shape-2"></div>
            <div class="container">
                <div class="page-banner-wrap">
                    <div class="row">
                        <div class="col-lg-12">
                            <!-- Page Banner Content Start -->
                            <div class="page-banner text-center">
                                <h2 class="title"><?php echo $PRODUCTO["NOMBRE"]; ?></h2>
                                <ul class="breadcrumb justify-content-center">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Productos</li>
                                    <li class="breadcrumb-item active" aria-current="page"><?php echo $PRODUCTO["NOMBRE"]; ?></li>
                                </ul>
                            </div>
                            <!-- Page Banner Content End -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Banner End -->
        <!-- About-2 Start -->
        <div class="section about-section-2 section-padding" style="background-image: url(<?php echo $ref_rel;?>assets/images/bg/about-2-bg.jpg);">
            <div class="container">
                <!-- About-2 Wrap Start -->
                <div class="about-wrap-2">
                    <div class="row">
                        <div class="col-lg-6">
                            <!-- About-2 Image Start -->
                            <div class="about-img">
                                <img src="<?php echo $global_public_repo . '/' . $PRODUCTO["IMAGEN"]; ?>" alt="">
                                <div class="about-content" style="padding-top: 1rem;">
                                    <div class="about-list">
                                        <p style="text-align: justify;">
                                            <?php
                                                $texto = $PRODUCTO["DESCRIPCION"];
                                                $texto = substr($texto, strpos($texto, "<p>"), strpos($texto, "</p>"));
                                                $search  = array('<p>', '</p>');
                                                $replace = "";
                                                echo str_replace($search, $replace, $texto);
                                            ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <!-- About-2 Image End -->
                        </div>
                        <div class="col-lg-6">
                            <!-- About-2 Content Start -->
                            <div class="about-content">
                                <div class="section-title2">
                                    <h2 class="title"><span><?php echo $PRODUCTO["NOMBRE"]; ?></span></h2>
                                </div>
                                <div class="about-list">
                                    <ul style="padding-top: 1rem;">
                                        <?php
                                            $texto = $PRODUCTO["DESCRIPCION"];
                                            $texto = substr($texto, strpos($texto, "<ul>"), strpos($texto, "</ul>"));
                                            $search  = array('<ul>', '</ul>');
                                            $replace = "";
                                            $texto = str_replace($search, $replace, $texto);
                                            $lista = explode("</li><li>", $texto);
                                            foreach ($lista as $item) {
                                                $search  = array('<li>', '</li>');
                                                $replace = "";
                                                $item = str_replace($search, $replace, $item);
                                                echo '<li>
                                                    <span class="about-icon"><i class="fas fa-check"></i></span>
                                                    <span class="about-text">' . $item . '</span>
                                                </li>';
                                            }
                                        ?>
                                    </ul>
                                </div>
                                <div class="about-btn">
                                    <a class="btn btn-2" href="<?php echo $PRODUCTO_INFO["fichas-tecnicas"]["VALOR"];?>" target="_blank">Ficha Técnica</a>
                                </div>
                            </div>
                            <!-- About-2 Content End -->
                        </div>
                    </div>
                </div>
                <!-- About-2 Wrap End -->
            </div>
        </div>
        <!-- About-2 End -->