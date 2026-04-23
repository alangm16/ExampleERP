<body class="page body_style_wide body_filled article_style_stretch scheme_dark top_panel_show top_panel_over sidebar_hide">
        <!-- Body Wrap -->
        <div class="body_wrap">
            <!-- Page Wrap -->
            <div class="page_wrap">
            <?php require "./header.php"; ?>

            <!-- Breadcrumbs -->
            <div class="top_panel_title top_panel_style_8  title_present breadcrumbs_present scheme_original">
                <div class="top_panel_title_inner top_panel_inner_style_8">
                    <div class="content_wrap">
                        <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Sobre nosotros</h1>
                        <div class="breadcrumbs">
                            <a class="breadcrumbs_item home" href="inicio">Inicio</a>
                            <span class="breadcrumbs_delimiter"></span>
                            <span class="breadcrumbs_item current">Sobre nosotros</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Breadcrumbs -->
            <!-- Page Content Wrap -->
            <div class="page_content_wrap page_paddings_no">
                <!-- Content -->
                <div class="content">
                    <article class="post_item post_item_single page">
                        <section class="post_content">
                            <!-- Greeting section-->
                            <div class="sc_section greeting_section margin_top_huge margin_bottom_huge padding_top_null_imp padding_bottom_null_imp">
                                <div class="content_wrap greeting_section_bg" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["bienvenida-imagen"][0]; ?>);">
                                    <div class="sc_section_inner">
                                        <div class="sc_section_overlay">
                                            <div class="sc_section_content padding_on">
                                                <div class="sc_section_content_wrap">
                                                    <div class="columns_wrap sc_columns columns_nofluid no_margins sc_columns_count_2">
                                                        <!-- Welcome section column -->
                                                        <div class="column-1_2 sc_column_item sc_column_item_1 odd first"></div><!-- /Greeting section column --><!-- Greeting section column --><div class="column-1_2 sc_column_item sc_column_item_2 custom_shadow1 text_align_center even">
                                                            <div class="sc_column_item_inner template_dark_bg">
                                                                <h2 class="sc_title sc_title_regular margin_bottom_null inverse_text"><?php echo $SECCIONES["INICIO"]["bienvenida-titulo"][0]; ?></h2>
                                                                <h6 class="sc_title sc_title_regular sc_align_center custom_subtitle template_accent_2 margin_top_null margin_bottom_medium text_align_center"><?php echo $SECCIONES["INICIO"]["bienvenida-subtitulo"][0]; ?></h6>
                                                                <div class="margin_top_tiny- margin_bottom_15_imp padding_left_8_per_imp padding_right_8_per_imp">
                                                                    <p class="text_light">
                                                                    <?php echo $SECCIONES["INICIO"]["bienvenida-descripcion"][0]; ?>
                                                                    </p>
                                                                </div>
                                                            </div><!-- /Greeting section column -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Greeting section-->
                            <!-- Testimonials section -->
                            <div class="testimonials_section_bg" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["NOSOTROS"]["imagen-fondo"][0]; ?>);">
                                <div class="sc_section aligncenter">
                                    <div class="content_wrap">
                                        <div class="sc_section_inner">
                                            <div class="sc_section_content_wrap">
                                                <div id="sc_testimonials_1" class="sc_testimonials sc_testimonials_style_testimonials-1 testimonials_custom_1 aligncenter">
                                                    <h2 class="sc_testimonials_title sc_item_title"><?php echo $SECCIONES["NOSOTROS"]["titulo"][0]; ?></h2>
                                                    <div class="sc_slider_swiper swiper-slider-container sc_slider_nopagination sc_slider_controls sc_slider_controls_bottom" data-interval="7819" data-slides-min-width="250">
                                                        <!-- Testimonials slide 1 -->
                                                        <div class="slides swiper-wrapper">
                                                            <div class="swiper-slide" data-style="width:66%;">
                                                                <div id="sc_testimonials_4_1" class="sc_testimonial_item">
                                                                    <div class="sc_testimonial_content">
                                                                        <p><?php echo $SECCIONES["NOSOTROS"]["testimonio-1"][0]; ?></p>
                                                                    </div>
                                                                    <div class="sc_testimonial_author">
                                                                        <span class="sc_testimonial_author_name"><?php echo $SECCIONES["NOSOTROS"]["testimonio-1-autor"][0]; ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- /Testimonials slide 1 -->
                                                            <!-- Testimonials slide 2 -->
                                                            <div class="swiper-slide" data-style="width:66%;">
                                                                <div id="sc_testimonials_4_2" class="sc_testimonial_item">
                                                                    <div class="sc_testimonial_content">
                                                                        <p><?php echo $SECCIONES["NOSOTROS"]["testimonio-2"][0]; ?></p>
                                                                    </div>
                                                                    <div class="sc_testimonial_author">
                                                                        <span class="sc_testimonial_author_name"><?php echo $SECCIONES["NOSOTROS"]["testimonio-2-autor"][0]; ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- /Testimonials slide 2 -->
                                                            <!-- Testimonials slide 3 -->
                                                            <div class="swiper-slide" data-style="width:66%;">
                                                                <div id="sc_testimonials_4_3" class="sc_testimonial_item">
                                                                    <div class="sc_testimonial_content">
                                                                        <p><?php echo $SECCIONES["NOSOTROS"]["testimonio-3"][0]; ?></p>
                                                                    </div>
                                                                    <div class="sc_testimonial_author">
                                                                        <span class="sc_testimonial_author_name"><?php echo $SECCIONES["NOSOTROS"]["testimonio-3-autor"][0]; ?></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- /Testimonials slide 3 -->
                                                        </div>
                                                        <div class="sc_slider_controls_wrap">
                                                            <a class="sc_slider_prev" href="#"></a>
                                                            <a class="sc_slider_next" href="#"></a>
                                                        </div>
                                                        <div class="sc_slider_pagination_wrap"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Testimonials section -->
                            <!-- Field Review Section-->
                            <div class="sc_content custom_slider_1 alter_light_bg">
                                <div class="content_wrap">
                                    <div class="columns_wrap sc_columns columns_nofluid sc_columns_count_2">
                                        <!-- Features -->
                                        <div class="column-1_2 sc_column_item sc_column_item_1 odd first">
                                            <h2 class="sc_title sc_title_regular margin_top_huge margin_bottom_null"><?php echo $SECCIONES["INICIO"]["caracteristicas-titulo"][0]; ?></h2>
                                            <h6 class="sc_title sc_title_regular custom_subtitle template_accent_1 margin_top_null margin_bottom_medium"><?php echo $SECCIONES["INICIO"]["caracteristicas-subtitulo"][0]; ?></h6>
                                            <div class="text_uppercase margin_bottom_25_imp padding_right_5_per_imp">
                                                <p class="font_size_0_875em"><?php echo $SECCIONES["INICIO"]["caracteristicas-contenido"][0]; ?></p>
                                            </div>
                                            <ul class="sc_list sc_list_style_iconed margin_top_null margin_bottom_tiny-">
                                                <li class="sc_list_item odd first" title="No daily water usage">
                                                    <span class="sc_list_icon icon-check93"></span><?php echo $SECCIONES["INICIO"]["caracteristicas-item-1"][0]; ?>
                                                </li>
                                                <li class="sc_list_item even">
                                                    <span class="sc_list_icon icon-check93"></span><?php echo $SECCIONES["INICIO"]["caracteristicas-item-2"][0]; ?>
                                                </li>
                                                <li class="sc_list_item odd">
                                                    <span class="sc_list_icon icon-check93"></span><?php echo $SECCIONES["INICIO"]["caracteristicas-item-3"][0]; ?>
                                                </li>
                                                <li class="sc_list_item even">
                                                    <span class="sc_list_icon icon-check93"></span><?php echo $SECCIONES["INICIO"]["caracteristicas-item-4"][0]; ?>
                                                </li>
                                            </ul>
                                            <a href="<?php echo json_decode($SECCIONES["INICIO"]["caracteristicas-boton"][0], true)["link"]; ?>" class="sc_button sc_button_square sc_button_style_filled sc_button_size_medium sc_button_style_2 margin_top_large"><?php echo json_decode($SECCIONES["INICIO"]["caracteristicas-boton"][0], true)["texto"]; ?></a>
                                        </div><!-- /Features --><!-- Slider --><div class="column-1_2 sc_column_item sc_column_item_2 even text_align_center">
                                            <div class="sc_column_item_inner field_review_slider_pattern">
                                                <div id="sc_slider_1" class="sc_slider sc_slider_swiper swiper-slider-container sc_slider_height_fixed sc_slider_nocontrols sc_slider_pagination sc_slider_bg width_100per border_none_imp" data-old-height="500px" data-interval="8974">
                                                    <div class="slides swiper-wrapper">
                                                        <div class="swiper-slide field_review_slider_slide1" data-style="width:100%;height:500px;" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["caracteristicas-imagen-1"][0]; ?>);"></div>
                                                        <div class="swiper-slide field_review_slider_slide2" data-style="width:100%;height:500px;" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["caracteristicas-imagen-2"][0]; ?>);"></div>
                                                        <div class="swiper-slide field_review_slider_slide3" data-style="width:100%;height:500px;" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["caracteristicas-imagen-3"][0]; ?>);"></div>
                                                        <div class="swiper-slide field_review_slider_slide4" data-style="width:100%;height:500px;" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["INICIO"]["caracteristicas-imagen-4"][0]; ?>);"></div>
                                                    </div>
                                                    <div class="sc_slider_pagination_wrap"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /Slider -->
                                    </div>
                                </div>
                            </div>
                            <!-- /Field Review Section-->
                        </section>
                    </article>
                </div>
                <!-- /Content -->
            </div>
            <!-- /Page Content Wrap -->

            <!-- Footer && Copyright -->
            <?php require "./footer.php"; ?>
            <!-- /Footer && /Copyright -->
            </div>
            <!-- /Page Wrap -->
        </div>
        <!-- /Body Wrap -->
</body>

<a href="#" class="scroll_to_top icon-up" title="Scroll to top"></a>

<script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script type="text/javascript" src="assets/js/jquery/jquery.js"></script>

<script type="text/javascript" src="assets/js/_packed.js"></script>
<script type="text/javascript" src="assets/js/main.min.js"></script>

<script type="text/javascript" src="assets/js/vendor/revslider/jquery.themepunch.tools.min.js"></script>
<script type="text/javascript" src="assets/js/vendor/revslider/jquery.themepunch.revolution.min.js"></script>

<script type="text/javascript" src="assets/js/vendor/revslider/revolution.extension.slideanims.min.js"></script>
<script type="text/javascript" src="assets/js/vendor/revslider/revolution.extension.layeranimation.min.js"></script>
<script type="text/javascript" src="assets/js/vendor/revslider/revolution.extension.navigation.min.js"></script>

<script type="text/javascript" src="assets/js/rev-slider2.min.js"></script>

<script type="text/javascript" src="assets/js/core.utils.min.js"></script>
<script type="text/javascript" src="assets/js/core.init.min.js"></script>
<script type="text/javascript" src="assets/js/template.init.min.js"></script>

<script type="text/javascript" src="assets/js/shortcodes.min.js"></script>
<script type="text/javascript" src="assets/js/core.messages.min.js"></script>

<script type="text/javascript" src="assets/js/vendor/magnific/jquery.magnific-popup.min.js"></script>
<script type="text/javascript" src="assets/js/vendor/swiper/swiper.min.js"></script>

