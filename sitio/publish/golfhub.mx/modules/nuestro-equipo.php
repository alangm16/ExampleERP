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
                        <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Nuestro equipo</h1>
                        <div class="breadcrumbs">
                            <a class="breadcrumbs_item home" href="inicio">Inicio</a>
                            <span class="breadcrumbs_delimiter"></span>
                            <span class="breadcrumbs_item current">Nuestro equipo</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Breadcrumbs -->
            <!-- Page Content Wrap -->
            <div class="page_content_wrap page_paddings_no">
                <div class="content">
                    <article class="post_item post_item_single page">
                        <section class="post_content">
                            <div class="content_wrap">
                                <!-- Team section -->
                                <div class="sc_section margin_top_huge">
                                    <div class="sc_section_inner">
                                        <div class="sc_section_content_wrap">
                                            <div id="sc_team_3_wrap" class="sc_team_wrap">
                                                <div id="sc_team_3" class="sc_team sc_team_style_team-4 width_100_per">
                                                    <h2 class="sc_team_title sc_item_title"><?php echo $SECCIONES["EQUIPO"]["equipo-titulo"][0]; ?></h2>
                                                    <div class="sc_team_descr sc_item_descr"><?php echo $SECCIONES["EQUIPO"]["equipo-contenido"][0]; ?></div>
                                                    <div class="sc_columns columns_wrap">
                                                        <!-- Team Item -->
                                                        <div class="column-1_3 column_padding_bottom">
                                                            <div id="sc_team_3_1" class="sc_team_item sc_team_item_1 odd first">
                                                                <div class="sc_team_item_avatar">
                                                                    <img alt="Dale Adams" src="<?php echo $global_public_repo . '/' . $SECCIONES["EQUIPO"]["equipo-imagen-1"][0]; ?>">
                                                                    <div class="sc_team_item_hover">
                                                                        <div class="sc_team_item_info">
                                                                            <h5 class="sc_team_item_title">
                                                                                <a href="team-member.html"><?php echo $SECCIONES["EQUIPO"]["equipo-nombre-1"][0]; ?></a>
                                                                            </h5>
                                                                            <div class="sc_team_item_position"><?php echo $SECCIONES["EQUIPO"]["equipo-cargo-1"][0]; ?></div>
                                                                            <div class="sc_team_item_description"><?php echo $SECCIONES["EQUIPO"]["equipo-descripcion-1"][0]; ?></div>
                                                                            
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!-- /Team Item --><!-- Team Item --><div class="column-1_3 column_padding_bottom">
                                                            <div id="sc_team_3_2" class="sc_team_item sc_team_item_2 even">
                                                                <div class="sc_team_item_avatar">
                                                                    <img alt="Logan James" src="<?php echo $global_public_repo . '/' . $SECCIONES["EQUIPO"]["equipo-imagen-2"][0]; ?>">
                                                                    <div class="sc_team_item_hover">
                                                                        <div class="sc_team_item_info">
                                                                            <h5 class="sc_team_item_title">
                                                                                <a href="team-member.html"><?php echo $SECCIONES["EQUIPO"]["equipo-nombre-2"][0]; ?></a>
                                                                            </h5>
                                                                            <div class="sc_team_item_position"><?php echo $SECCIONES["EQUIPO"]["equipo-cargo-2"][0]; ?></div>
                                                                            <div class="sc_team_item_description"><?php echo $SECCIONES["EQUIPO"]["equipo-descripcion-2"][0]; ?></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!-- /Team Item --><!-- Team Item --><div class="column-1_3 column_padding_bottom">
                                                            <div id="sc_team_3_3" class="sc_team_item sc_team_item_3 odd">
                                                                <div class="sc_team_item_avatar">
                                                                    <img alt="Tracy Scott" src="<?php echo $global_public_repo . '/' . $SECCIONES["EQUIPO"]["equipo-imagen-3"][0]; ?>">
                                                                    <div class="sc_team_item_hover">
                                                                        <div class="sc_team_item_info">
                                                                            <h5 class="sc_team_item_title">
                                                                                <a href="team-member.html"><?php echo $SECCIONES["EQUIPO"]["equipo-nombre-3"][0]; ?></a>
                                                                            </h5>
                                                                            <div class="sc_team_item_position"><?php echo $SECCIONES["EQUIPO"]["equipo-cargo-3"][0]; ?></div>
                                                                            <div class="sc_team_item_description"><?php echo $SECCIONES["EQUIPO"]["equipo-descripcion-3"][0]; ?></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!-- /Team Item -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="sc_section sc_section_block margin_top_small margin_bottom_huge aligncenter">
                                                <div class="sc_section_inner">
                                                    <div class="sc_section_content_wrap">
                                                        <a href="<?php echo json_decode($SECCIONES["EQUIPO"]["equipo-boton"][0], true)["link"]; ?>" class="sc_button sc_button_square sc_button_style_filled2 sc_button_size_medium margin_top_null margin_bottom_null"><?php echo json_decode($SECCIONES["EQUIPO"]["equipo-boton"][0], true)["texto"]; ?></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Team section -->
                            </div>
                            
                        </section>
                    </article>
                </div>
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

