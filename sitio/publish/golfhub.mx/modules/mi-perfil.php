<link rel="stylesheet" href="https://intl-tel-input.com/node_modules/intl-tel-input/build/css/intlTelInput.css?40" />
<link rel="stylesheet" type="text/css" href="assets/css/golfhub.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    h5 {
        color: #66978E;
        margin-bottom: 0;
    }

    select {
        max-height: 45px;
    }

    #content {
        font-weight: 400;
        color: #000;
    }

    #phone {
        font-size: 20px;
        height: 40px;
        width: 220px;
        /* padding: 5px; */
    }

    .wrapper {
        display: flex;
        justify-content: center;
        align-items: center; 
        margin-top: 100px;
        margin-bottom: 100px;
    }

    .card {
        max-width: auto;
        max-height: auto;
        border-radius: 10px;
        border: 1px solid #01302D;
        padding-left: 50px;
        padding-right: 50px;

        display: grid;
        grid-template-columns: repeat(2, 1fr);
        /* grid-auto-rows: minmax(100px, auto); */
    }
    
    .title {
        grid-column: 1;
        grid-row: 1;

        font-size: 23px;
        font-weight: 400;
        display: flex;
        align-items: center;
    }

    .btns-1 {
        grid-column: 2;
        grid-row: 1;
        
        display: flex;
        align-items: center;
        justify-content: right;
    }

    .content {
        grid-column: 1 / -1;
        grid-row: 2;
        
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        margin-bottom: 25px;
    }

    .btn-c-pss {
        color: #D8BE88;
        background-color: #22655E;
        border-radius: 15px;
        max-width: 180px;
        max-height: 40px;
        font-size: 10px;

        padding: 8px;
    }

    .btn-c-pss:hover {
        background-color: rgb(1, 48, 45);
    }

    .btn-edit {
        color: #D8BE88;
        background-color: #22655E;
        border-radius: 15px;
        max-width: 90px;
        max-height: 40px;
        font-size: 10px;

        padding: 8px;

        margin-left: 10px;
    }

    .btn-edit:hover {
        background-color: rgb(1, 48, 45);
    }

    .name {
        grid-column: 1 / -1;
        grid-row: 1;
    }

    .birthdate {
        grid-column: 1;
        grid-row: 2;

        display: grid;
        grid-template-columns: (1, 1fr) ;
    }
    .birthdateTitle {
        grid-column: 1;
        grid-row: 1;
    }
    .datePick {
        grid-column: 1;
        grid-row: 2;
        width: 240px;
        height: 40px;
        border-radius: 10px;
        background-color: #FAF5E4;
        border: 1px solid #66978E;
        font-size: 20px;
        font-weight: 400;
        /* margin-top: 10px; */
        margin-top: 0;

        font-size: 20px;
        /* height: 40px; */
    }
    .birthdateAlert {
        grid-column: 1;
        grid-row: 3;
        margin-top: -8px;
    }

    .email {
        grid-column: 2;
        grid-row: 2;

        display: grid;
        grid-template-columns: (1, 1fr);
    }
    .emailTitle {
        grid-column: 1;
        grid-row: 1;
    }
    .emailInp {
        grid-column: 1;
        grid-row: 2;
        
        max-width: 250px;

        font-size: 20px;
        height: 40px;
        padding: 5px;
    }
    .emailAlert {
        grid-column: 2;
        grid-row: 3;
        margin-top: -8px;
    }

    .num-wrapper {
        grid-column: 3;
        grid-row: 2;

        display: flex;
        justify-content: center;
        /* background-color: #D8BE88; */
    }

    .btns-2 {
        grid-column: 1;
        grid-row: 3;
        margin-bottom: 15px;
        max-width: 200px;
        
        display: grid;
        grid-template-columns: repeat(1, 1fr);
    }

    .btn-g {
        grid-column: 1;
        grid-row: 1;

        border-radius: 15px;
        max-width: 90px;
        max-height: 40px;
        font-size: 10px;
        background-color: #22655E;

        padding: 8px;
    }

    .btn-g:hover {
        background-color: rgb(1, 48, 45);
    }

    .btn-c {
        grid-column: 2;
        grid-row: 1;

        border-radius: 15px;
        max-width: 90px;
        max-height: 40px;
        font-size: 10px;

        padding: 8px;
    }

    .num-wrapper2 {
        grid-column: 3;
        grid-row: 2;
        display: grid;
        grid-template-columns: repeat(1, 1fr);
    }
    .num-wrapper2 > * {
        justify-self: center;
    }


    .num-title {
        grid-column: 1;
        grid-row: 1;
        /* margin-bottom: 0;   */
    }
    .num {
        grid-column: 1;
        grid-row: 2;
        
        /* flex-direction: column; */
        
        display: flex;
        margin-top: 0; 
    }
    .phoneAlert {
        grid-column: 3;
        grid-row: 3;
        display: flex;
        justify-content: center;
        margin-top: -8px;
        margin-left: 15px;
    }

    .gender {
        grid-column: 1;
        grid-row: 3;
    }

    .cou-cit {
        width: 200px;
        grid-column: 2;
        grid-row: 3;
        display: grid;
    }

    .cou-cit:has(h5):has(input) {
        grid-column: 3;
        padding-left: 60px;
    }
    .cou-cit2 {
        padding-left: 60px;
        width: 200px;
        grid-column: 3;
        grid-row: 3;
        display: grid;
    }

    .city {
        grid-column: 1;
        grid-row: 1;
    }

    .country {
        grid-column: 2;
        grid-row: 1;
    }

    .countryInp {
        width: 250px;
        /* margin-top: 10px; */

        font-size: 20px;
        height: 40px;
        padding: 5px;
    }

    .cityInp {
        width: 220px;
        /* margin-top: 10px; */

        font-size: 20px;
        height: 40px;
        padding: 5px;
    }

    .genderInp {
        font-size: 20px;
        height: 40px;
        padding: 5px;
        width: 237px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .card_mobile{
         display: none;
    }

    .btns-1_phone{
        display: none;
    }

    @media (343px <= width <= 431px) {
        h5 {
            font-size: 1.5em;
        }
        .card{
            padding: 0 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .content{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
        }

        .datePick{
            width: 300px;
            text-align: center;
        }

        #phone{
            width: 240px;
            max-width: 240px;
        }

        .emailInp, .cityInp, .countryInp{
            width: 300px;
            max-width: 300px;
            text-align: center;
        }

        .genderInp{
            width: 300px;
            max-width: 300px;
        }

        .cou-cit, .cou-cit2{
            display: block;
            padding: 0;
            width: 300px;
            padding-left: 0 !important
        }

        .btns-1{
            display: none;
        }
        .btns-1_phone{            
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 100%;
        }

        .btns-2{
            width: 100%;
            max-width: 100%;
        }
    }
    .btn-g:disabled {
        cursor: not-allowed; 
        opacity: 0.6;
    }

</style>
<body class="archive woocommerce woocommerce-page body_style_wide body_filled article_style_stretch 
scheme_original top_panel_show top_panel_above sidebar_show sidebar_right">
    <div class="body_wrap">
        <?php require "./header.php"; ?>
        <div class="page_wrap" id="vue-content">
            
            <!-- Breadcrumbs -->
            <div class="top_panel_title top_panel_style_8 title_present breadcrumbs_present scheme_original">
                <div class="top_panel_title_inner top_panel_inner_style_8">
                    <div class="content_wrap">
                        <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Mi Perfil</h1>
                    </div>
                </div>
            </div>
            <!-- /Breadcrumbs -->
            <div class="wrapper" v-cloak>
                <div class="card" v-show="!vista">
                    <h4 class="title">Información Personal</h4>
                    <div class="btns-1_phone">
                        <button class="btn-c-pss" @click="changePass()">Cambiar contraseña</button>
                        <button class="btn-edit" @click="vista = true">Editar <i class="fas fa-edit"></i></button>
                    </div>
                    <div class="content">
                        
                        <h5 class="name">Nombre<br><span id="content">{{ infoUsr.NOMBRE }}</span></h5>
                        <h5 class="birthdate">Fecha de Nacimiento<br><span id="content">{{ infoUsr.FECHA_EDIT }}</span></h5>
                        <h5 class="email">Correo Electrónico<br><span id="content">{{ infoUsr.EMAIL }}</span></h5>
                        <div class="num-wrapper">
                            <h5 class="number">Número de Teléfono<br><span id="content">{{ infoUsr.WHATSAPP }}</span></h5>
                        </div>
                    </div>   
                    <div class="btns-1">
                        <button class="btn-c-pss" @click="changePass()">Cambiar contraseña</button>
                        <button class="btn-edit" @click="vista = true">Editar <i class="fas fa-edit"></i></button>
                    </div>
                </div>
                <!-- Vista de Edicion -->
                <div v-show="vista">
                    <div class="card">
                        <h4 class="title">Información Personal</h4>
                        <div class="content">
                            <h5 class="name">Nombre<br><span id="content">{{ infoUsr.NOMBRE }}</span></h5>

                            <div class="birthdate">
                                <h5 class="birthdateTitle">Fecha de Nacimiento <span style="color: #C55751; font-weight: bold;">* </span>  </h5>
                                <input
                                    class="datePick" 
                                    type="date" 
                                    placeholder="Tu Fecha de Nacimiento" 
                                    v-model="birthdate"
                                ></input>
                            </div>
                            <div class="birthdateAlert">
                                <p style="font-size: 15px; color: #C55751; font-weight: 500;">{{ birthdateConsole }}</p>
                            </div>
                            
                            <div class="email">
                                <h5 class="emailTitle">Correo Electrónico <span style="color: #C55751; font-weight: bold;">* </span>  </h5>
                                <input 
                                    class="emailInp" 
                                    type="text" 
                                    placeholder="Tu correo" 
                                    v-model="email"
                                ></input>
                            </div>
                            <div class="emailAlert">
                                <p style="font-size: 15px; color: #C55751; font-weight: 500;">{{ emailConsole }}</p>
                            </div>

                            <div class="num-wrapper2">
                                <h5 class="num-title">Número de Teléfono <span style="color: #C55751; font-weight: bold;">* </span>  </h5>
                                <div class="num">
                                    <input 
                                        style="
                                            margin-top: 0;
                                            
                                            font-size: 20px;
                                        "
                                        type="text" 
                                        maxlength="12" 
                                        placeholder="123 456 7890" 
                                        
                                        id="phone"
                                        name="phone"
                                        v-model="phone"
                                        @input="formatearTelefono" 
                                    ></input>
                                </div>
                            </div>
                            <div class="phoneAlert">
                                <p style="font-size: 15px; color: #C55751; font-weight: 500;">{{ phoneConsole }}</p>
                            </div>
                            <div class="mb-2" style="grid-column: span 3; align-items: center; justify-content: flex-start; margin-top: 1.5em;">
                                <input class="form-check-input" type="checkbox" id="chkTerminos" v-model="chkTerminosSelected" style="background-color: #FAF5E4; margin-right: 10px;">
                                <label class="form-check-label">Acepto <a href="./terminos_condiciones" style="color: #0C2F43; font-weight: bold;"> Términos y Condiciones</a> y <a href="./politicas_privacidad" style="color: #0C2F43; font-weight: bold;">Políticas de Privacidad</a> 
                                    <span style="color: #C55751; font-weight: bold;">* </span>    
                                </label>
                            </div>
                        </div>
                        <div class="btns-2">
                            <button class="btn-g" @click="upInfoUsr()" :disabled="!chkTerminosSelected">Guardar</button>
                            <button class="btn-c" @click="vista = false; canEdit()">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>

            <?php require "./footer.php"; ?>
        </div>
    </div>
    
    <!-- CcPiker -->
    <script src="//code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="assets/js/jquery/jquery.ccpicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="assets/css/jquery.ccpicker.css">
    <!-- /CcPiker -->
    <!-- Moment -->
    <script src="assets/js/moment.min.js"></script>
    <!-- /Moment -->
    
    <a href="#" class="scroll_to_top icon-up" title="Scroll to top" id="scroll_button"></a>

    <script type="text/javascript" src="assets/js/_packed.js"></script>
    <script type="text/javascript" src="assets/js/main.min.js"></script>

    <script type="text/javascript" src="assets/js/core.utils.min.js"></script>
    <script type="text/javascript" src="assets/js/core.init.min.js"></script>
    <script type="text/javascript" src="assets/js/template.init.min.js"></script>

    <script type="text/javascript" src="assets/js/shortcodes.min.js"></script>
    <script type="text/javascript" src="assets/js/core.messages.min.js"></script>

    <script type="text/javascript" src="assets/js/vendor/magnific/jquery.magnific-popup.min.js"></script>

    <script type="text/javascript" src="assets/js/jquery/ui/mouse.min.js"></script>
    <script type="text/javascript" src="0-original/js/jquery/ui/slider.min.js"></script>
    <script type="text/javascript" src="0-original/js/jquery/jquery-ui-touch-punch.min.js"></script>
    <script type="text/javascript" src="0-original/js/vendor/woocommerce/price-slider.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" integrity="sha512-T/tUfKSV1bihCnd+MxKD0Hm1uBBroVYBOYSk1knyvQ9VyZJpc/ALb4P0r6ubwVPSGB2GvjeoMAJJImBG12TiaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://intl-tel-input.com/node_modules/intl-tel-input/build/js/intlTelInput.js?71"></script>
    <script src="assets/js/toastr.min.js"></script>