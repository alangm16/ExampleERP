        <?php
            $categoria = $_GET["c"] != "" ? $_GET["c"] : "Todos";

            $data = array(
                "c" => $_GET['c'],
            );
        
            $PRODUCTOS_TIPO = file_get_contents($global_apiserver . '/public/ecommerce/buscar/?c=' . $data['c'], false, $context_post);
            $PRODUCTOS_TIPO = json_decode($PRODUCTOS_TIPO, true)["data"];

            echo "<script>
                let products = JSON.parse('" . json_encode($PRODUCTOS_TIPO) . "');
            </script>";
        ?>
        <style>
            .filter-tags {
                width: 100%;
                display: flex;
                justify-content: center;
            }
            @media screen and (max-width: 500px) {
                .filter-tags {
                    flex-direction: column;
                    align-items: center;
                }
            }
        </style>
        <!-- Page Banner Start -->
        <div class="section page-banner-section" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRODUCTOS"]["encabezado-productos"][0]; ?>);">
            <div class="shape-2"></div>
            <div class="container">
                <div class="page-banner-wrap">
                    <div class="row">
                        <div class="col-lg-12">
                            <!-- Page Banner Content Start -->
                            <div class="page-banner text-center">
                                <h2 class="title"><?php echo $categoria; ?></h2>
                                <ul class="breadcrumb justify-content-center">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Productos</li>
                                    <li class="breadcrumb-item active" aria-current="page"><?php echo $categoria; ?></li>
                                </ul>
                            </div>
                            <!-- Page Banner Content End -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Banner End -->
        <!-- Case Study Start -->
        <div id="vue-container" class="section case-study-section-2 section-padding" style="background-image: url(<?php echo $ref_rel;?>assets/images/bg/c-study-bg.jpg); background-size: 100%;">
            <div class="container">
                <!-- Case Study Wrap Start -->
                <div class="filter-tags">
                    <div class="about-btn" style="margin-left:1rem;">
                        <button id="btn-all" @click="filter('all', 'btn-all')" class="btn btn-2 btn-etiqueta btn-etiqueta-2">Todos</button>
                    </div>
                    <div class="about-btn" style="margin-left:1rem;">
                        <button id="btn-color" @click="filter('color', 'btn-color')"  class="btn btn-2 btn-etiqueta btn-etiqueta-2">Color</button>
                    </div>
                    <div class="about-btn" style="margin-left:1rem;">
                        <button id="btn-monocromo" @click="filter('monocromo', 'btn-monocromo')" class="btn btn-2 btn-etiqueta btn-etiqueta-2">Monocromo</button>
                    </div>
                </div>
                <div class="case-study-wrap">
                    <!-- Case Study Content Wrap Start -->
                    <div class="case-study-content-wrap">
                        <div class="row">
                            <div v-for="producto in visible_products" class="col-lg-4 col-md-6">
                                <div class="case-study-item">
                                    <div class="case-study-img">
                                        <a :href="'../producto/' + producto.PERMALINK"><img :src="global_public_repo + '/' + producto.IMAGEN" :alt="producto.ALT_IMAGEN"></a>
                                    </div>
                                    <div class="case-study-content">
                                        <h3 class="title">
                                            <a :href="'../producto/' + producto.PERMALINK">
                                                {{producto.NOMBRE}}
                                            </a>
                                        </h3>
                                        <span>{{producto.CATEGORIA}} {{producto.ETIQUETAS}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Case Study Content Wrap End -->
                </div>
                <!-- Case Study Wrap End -->
            </div>
        </div>
        <!-- Case Study End -->
        <script src="<?php echo $ref_rel;?>modules/categoria.js"></script>