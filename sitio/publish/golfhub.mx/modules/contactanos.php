<body class="archive woocommerce woocommerce-page body_style_wide body_filled article_style_stretch scheme_dark top_panel_show top_panel_above sidebar_hide">

        <!-- Body Wrap -->
        <div class="body_wrap">
            <!-- Page Wrap -->
            <div class="page_wrap">
                <?php require "./header.php"; ?>

            <!-- Breadcrumbs -->
            <div class="top_panel_title top_panel_style_8  title_present breadcrumbs_present scheme_original">
                <div class="top_panel_title_inner top_panel_inner_style_8">
                    <div class="content_wrap">
                        <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Contáctanos</h1>
                    </div>
                </div>
            </div>
            <!-- /Breadcrumbs -->
            <!-- Page Content Wrap -->
            <div class="page_content_wrap page_paddings_no" id="vue-content">
                <!-- Content -->
                <div class="content">
                    <article class="post_item post_item_single post_featured_default page">
                        <section class="post_content">
                            <div class="content_wrap" >
                                <!-- Services section -->
                                <div class="sc_section contact_services margin_top_medium margin_bottom_small">
                                    <div class="sc_section_inner" style="background-color: #014B46">
                                        <div class="sc_section_content_wrap">
                                            <div id="sc_services_2_wrap" class="sc_services_wrap">
                                                <div id="sc_services_2" class="sc_services sc_services_style_services-1 sc_services_type_icons margin_top_tiny margin_bottom_null width_100_per">
                                                    <div class="sc_columns columns_wrap">
                                                        <!-- Services item -->
                                                        <div class="column-1_3 column_padding_bottom">
                                                            <div id="sc_services_2_1" class="sc_services_item sc_services_item_1 odd first">
                                                                <img src="assets/images/Mail.png" alt="" style="width: 95px">
                                                                <div class="sc_services_item_content">
                                                                    <div class="sc_services_item_description" style="color: #D8BE88">
                                                                        <p><a href="mailto:<?php echo $SECCIONES["CONTACTO"]["correo"][0]; ?>"><span class="__cf_email__" data-cfemail="86efe8e0e9c6ffe9f3f4f5eff2e3a8e5e9eb"><?php echo $SECCIONES["CONTACTO"]["correo"][0]; ?></span></a></p>
                                                                        <p><a href="#"><?php echo $SECCIONES["CONTACTO"]["sitio"][0]; ?></a></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!-- /Services item --><!-- Services item --><div class="column-1_3 column_padding_bottom">
                                                            <div id="sc_services_2_2" class="sc_services_item sc_services_item_2 even">
                                                                <img src="assets/images/whatsapp.png" alt="" style="width: 75px">
                                                                <div class="sc_services_item_content">
                                                                    <div class="sc_services_item_description">
                                                                        <p> 
                                                                            <span class="display_block">
                                                                                <a href="https://api.whatsapp.com/send/?phone=52<?php echo $SECCIONES["CONTACTO"]["telefono-1"][0];?>&text&type=phone_number&app_absent=0" target="_blank" style="text-decoration: underline !important;">
                                                                                    <?php echo $SECCIONES["CONTACTO"]["telefono-1"][0]; ?>
                                                                                </a>
                                                                            </span>
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div><!-- /Services item --><!-- Services item --><div class="column-1_3 column_padding_bottom">
                                                            <div id="sc_services_2_3" class="sc_services_item sc_services_item_3 odd">
                                                                <img src="assets/images/Location.png" alt="" style="width: 55px">
                                                                <div class="sc_services_item_content">
                                                                    <div class="sc_services_item_description">
                                                                        <p><?php echo $SECCIONES["CONTACTO"]["direccion"][0]; ?></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- /Services item -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /Services section -->
                            </div>
                            <!-- Contact form section -->
                            <!-- <div class="sc_section alter_light_bg padding_top_80_imp padding_bottom_60_imp">
                                <div class="sc_section_inner">
                                    <div class="sc_section_content_wrap">
                                        <div class="content_wrap">
                                            <div id="sc_form_2_wrap" class="sc_form_wrap">
                                                <div id="sc_form_2" class="sc_form sc_form_style_form_1 aligncenter contact_form_custom_1">
                                                    <h2 class="sc_form_title sc_item_title"><?php echo $SECCIONES["CONTACTO"]["titulo"][0]; ?></h2>
                                                    <div class="sc_form_descr sc_item_descr"><?php echo $SECCIONES["CONTACTO"]["contenido"][0]; ?></div>
                                                    <form id="contact-form">
                                                        <div class="sc_form_info">
                                                            <div class="sc_form_item sc_form_field label_over">
                                                                <label class="required" for="sc_form_username">Nombre</label>
                                                                <input  type="text" id="txtNombre" name="txtNombre" placeholder="Nombre *">
                                                            </div>
                                                            <div class="sc_form_item sc_form_field label_over">
                                                                <label class="required" for="sc_form_email">Correo</label>
                                                                <input  type="text" id="txtEmail" name="txtEmail" placeholder="Correo *">
                                                            </div>
                                                            <div class="sc_form_item sc_form_field label_over">
                                                                <label class="required" for="sc_form_subj">Asunto</label>
                                                                <input  type="text" id="txtSubject" name="txtSubject" placeholder="Asunto">
                                                            </div>
                                                        </div>
                                                        <div class="sc_form_item sc_form_message label_over">
                                                            <label class="required" for="sc_form_message">Mensaje</label>
                                                            <textarea  id="txtMessage" name="txtMessage" placeholder="Mensaje"></textarea>
                                                        </div>
                                                        <div class="sc_form_item sc_form_button">
                                                                <button type="button" v-on:click="enviar_mensaje()"><?php echo $SECCIONES["CONTACTO"]["boton"][0]; ?></button>
                                                        </div>
                                                        <div class="result sc_infobox"></div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- /Contact form section -->
                            <!-- Google Map section -->
                            <div class="sc_section">
                                <div class="sc_section_inner">
                                    <div class="sc_section_content_wrap">
                                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d941.1727562307226!2d-99.26651263422362!3d19.339209222861513!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d200a5e9197ae3%3A0x6ab407987a6ed6fa!2sCam.%20Viejo%20a%20Mixcoac%2080%2C%20San%20Bartolo%20Ameyalco%2C%20%C3%81lvaro%20Obreg%C3%B3n%2C%2001800%20Ciudad%20de%20M%C3%A9xico%2C%20CDMX!5e0!3m2!1ses-419!2smx!4v1655778086364!5m2!1ses-419!2smx" style="width: 100vw; height:400px; border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                    </div>
                                </div>
                            </div>
                            <!-- /Google Map section -->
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

