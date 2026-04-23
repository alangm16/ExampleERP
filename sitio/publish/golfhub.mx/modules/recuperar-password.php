<head>
    <style>
        .golfhub_poppu {
            box-shadow: transparent !important; 
        }
    </style>
</head>

<body class="archive woocommerce woocommerce-page  body_filled article_style_stretch scheme_original top_panel_show top_panel_above sidebar_show sidebar_right">
  <!-- Body Wrap -->
  <div class="body_wrap">
   
      <!-- Header -->
      <?php require "./header.php"; ?>
      <!-- /Header -->

        <!-- Page Wrap -->
        <div class="page_wrap" id="vue-password">

            <!-- Breadcrumbs -->
            <div class="top_panel_title top_panel_style_8 title_present breadcrumbs_present scheme_original">
                <div class="top_panel_title_inner top_panel_inner_style_8">
                <div class="content_wrap">
                    <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Recuperar contraseña</h1>
                </div>
                </div>
            </div>

            <div class="page_content_wrap page_paddings_yes" style=" padding: 4rem 0;">
                <div class="content_wrap">           
                <form style="max-width:700px; margin: 1rem auto 0 auto;" id='form'>

                    <div class="mb-2" style="margin: 2rem 0;">
                        <label class="form-check-label" style="font-size: 1.1em; margin: 1.5em 0">Ingresa tu dirección de correo electrónico registrada para recibir un enlace de restablecimiento de contraseña.</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" placeholder="Tu email" id="txtName" name="email" v-model="email">
                    </div>

                    <button class="btn btn-primary" style="background-color: #C55751; color: #D8BE88; border:none; margin: 2rem 0;" v-on:click="sendEmail()">Enviar email</button>
                </form>

                </div>
            </div>
            <!-- /Page Content Wrap -->

            <!-- Footer -->
            <?php require "./footer.php"; ?>
            <!-- /Footer -->
            
        </div>
        <!-- /Page Wrap -->

    </div>
    <!-- /Body Wrap -->
</body>



<a href="#" class="scroll_to_top icon-up" title="Scroll to top" id="scroll_button"></a>


<script src="//code.jquery.com/jquery-1.11.0.min.js"></script>

<script type="text/javascript" src="assets/js/_packed.js"></script>
<script type="text/javascript" src="assets/js/main.min.js"></script>

<script type="text/javascript" src="assets/js/core.utils.min.js"></script>
<script type="text/javascript" src="assets/js/core.init.min.js"></script>
<script type="text/javascript" src="assets/js/template.init.min.js"></script>

<script type="text/javascript" src="assets/js/shortcodes.min.js"></script>
<script type="text/javascript" src="assets/js/core.messages.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<script type="text/javascript" src="assets/js/jquery/jquery.ccpicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="assets/css/jquery.ccpicker.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer"/>