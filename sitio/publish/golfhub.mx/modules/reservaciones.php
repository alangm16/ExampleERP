<link rel="stylesheet" href="https://intl-tel-input.com/node_modules/intl-tel-input/build/css/intlTelInput.css?40" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>

    [v-cloak] {
  display: none;
}

    /* Loading Screen Styles */
    .loading-screen {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: #22655e;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 0.5s ease-out, transform 0.3s ease-out;
        backdrop-filter: blur(5px);
    }

    .loading-screen.hidden {
        opacity: 0;
        transform: scale(0.95);
        pointer-events: none;
    }

    .loading-logo {
        width: 180px;
        height: auto;
        margin-bottom: 40px;
        opacity: 1;
        filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.1));
        animation: logoFloat 3s ease-in-out infinite;
        max-width: 90vw;
    }

    .loading-spinner {
        width: 50px;
        height: 50px;
        border: 3px solid rgba(250, 245, 228, 0.3);
        border-top: 3px solid #FAF5E4;
        border-radius: 50%;
        animation: spin 1.2s linear infinite;
        margin-bottom: 0;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes logoFloat {
        0%, 100% { 
            transform: translateY(0px);
            opacity: 1;
        }
        50% { 
            transform: translateY(-10px);
            opacity: 0.9;
        }
    }

    /* Responsive adjustments for loading */
    @media (max-width: 768px) {
        .loading-logo {
            width: 140px;
            margin-bottom: 30px;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border-width: 2px;
        }
    }

    @media (max-width: 480px) {
        .loading-logo {
            width: 120px;
            margin-bottom: 25px;
        }
        
        .loading-spinner {
            width: 35px;
            height: 35px;
        }
    }
    :root {
        --verde: brightness(0) saturate(100%) invert(57%) sepia(8%) saturate(1253%) hue-rotate(119deg) brightness(96%) contrast(85%);
        --rojo: brightness(0) saturate(100%) invert(52%) sepia(39%) saturate(2860%) hue-rotate(327deg) brightness(83%) contrast(82%);
        --azul: brightness(0) saturate(100%) invert(54%) sepia(30%) saturate(286%) hue-rotate(160deg) brightness(85%) contrast(87%);
        /* --naranja: brightness(0) saturate(100%) invert(50%) sepia(95%) saturate(2142%) hue-rotate(351deg) brightness(103%) contrast(101%); */
    }

    .toast-body, .toast{
        background-color: #fff;
        font-weight: bold;
        text-align: center;
        border-radius: 0.25rem;
        transition: opacity 1s ease;
    }
    .toast-header{
            background-color: #fff;
    }
    strong{
        font-family: "Afacad Flux";
        text-align: center;
        margin: 0rem auto;
    }                                               
    .toast-container{                                                     
        margin: 0rem auto;
        transition: all 3s ease;
    }
    .toast-error {
        color: #232323 !important;
    }
    .toast-close-button {
        display: block !important;
        position: absolute;
        top: 10px;
        right: 10px;
        color: #fff;
        background-color: #f44336; /* Color de fondo del botón */
        border: none;
        padding: 5px 10px;
        cursor: pointer;
    }

    /* Bahias */
    .bahias-wrapper {
        display: flex;
        flex-flow: row;
        justify-content: center;
        align-items: center;
        width: auto;
        gap: 5px;
        margin-top: 20px;
    }
    .bahia-wrapper {
        position: relative;
        display: inline-block;
    }
    .bahia-wrapper img {
        /* width: 100%; */
        width: auto;
        height: auto;
    }
    .bahia-btn {
        filter: var(--verde);
        max-width: 70px;
        max-height: 100px;
        display: flex;
    }

    .bahia-btn:hover {
        filter: var(--azul);
    }
    .selectedColor {
        filter: var(--azul);
    }
    .busyColor {
        filter: var(--rojo);
    }
    .busyColor:hover {
        filter: var(--rojo);
        cursor: not-allowed;
    }
    .pickColor {
        filter: var(--rojo);
    }
    .pickColor:hover {
        filter: var(--rojo);
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .bahia-btn {
            width: 40px; 
        }

    }

    @media (max-width: 640px) {
        .bahia-btn {
            width: 30px; 
        }
    }

    @media (max-width: 480px) {
        .bahia-btn {
            width: 20px; 
        }

        .bahias-wrapper {
            gap: 2.5px;
        }
    }

    @media (max-width: 767px) {

        .margin_bottom_large {
            margin-bottom: 50px !important;
        }

        .margin_top_huge {
            margin-top: 100px !important;
        }

        .mt-4 {
            margin-right: -15px !important;
        }

    }

    @media ((min-width: 768px) and (max-width: 1200px)) {

        .mt-4 {
            margin-right: -24px !important;
        }

    }

    .card-body {
        padding-left: 0px;
        padding-right: 0px;
    }

    /* Eliminar márgenes y padding de los elementos padres en móvil */
    @media (max-width: 768px) {
        
        .products {
            /* position: body; */
            
        }
        
    }



</style>
<body class="archive woocommerce woocommerce-page body_style_wide body_filled article_style_stretch scheme_original top_panel_show top_panel_above sidebar_show sidebar_right">
    <!-- Body Wrap -->
    <div class="body_wrap">
        
            <!-- Header -->
            <?php require "./header.php"; ?>
            <!-- /Header -->

        <!-- Loading Screen -->
        <div id="loading-screen" class="loading-screen">
            <img src="assets/images/LogoHeader.png" alt="GolfHub" class="loading-logo">
            <div class="loading-spinner"></div>
        </div>

        <script>
        // Fallback para ocultar loading si Vue no lo hace
        window.addEventListener('load', function() {
            setTimeout(function() {
                const loadingScreen = document.getElementById('loading-screen');
                if (loadingScreen && !loadingScreen.classList.contains('hidden')) {
                    console.log('Fallback: Ocultando loading screen...');
                    loadingScreen.classList.add('hidden');
                    setTimeout(function() {
                        if (loadingScreen && loadingScreen.parentNode) {
                            loadingScreen.parentNode.removeChild(loadingScreen);
                        }
                    }, 500);
                }
            }, 2000);
        });
        </script>

        <!-- Page Wrap -->
        <div class="page_wrap" id="vue-content" v-cloak>

            <!-- Breadcrumbs -->
            <div class="top_panel_title top_panel_style_8 title_present breadcrumbs_present scheme_original">
                <div class="top_panel_title_inner top_panel_inner_style_8">
                    <div class="content_wrap">
                        <h1 class="page_title" style="padding-top: 15px;padding-bottom: 15px;">Reservaciones</h1>
                        <!-- <div class="breadcrumbs">
                            <a class="breadcrumbs_item home" href="index.html">Home</a>
                            <span class="breadcrumbs_delimiter"></span>
                            <span class="breadcrumbs_item current">Reservaciones</span>
                        </div> -->
                    </div>
                </div>
            </div>
            <!-- /Breadcrumbs -->
            <!-- Page Content Wrap -->
            <div class="page_content_wrap page_paddings_yes">
                <div class="content_wrap" :style="tabIndex == 0 ? { display: 'grid', justifyContent: 'space-around'} : {} ">
                    <!-- Content -->
                    <div class="content">
                        <div class="list_products shop_mode_list">
                            <div class="sc_section animated fadeInUp normal" data-animation="animated fadeInUp normal">
                                <div class="sc_section_inner">
                                    <div class="sc_section_content_wrap">
                                        <div id="sc_tabs_2" class="sc_tabs sc_tabs_style_1" data-active="0">
                                            <ul class="sc_tabs_titles" id="list-tabs">
                                                <li class="sc_tabs_title">
                                                    <a href="#sc_tab_2-1" :style="{'pointer-events':validation_tabs[0]}" @click="changeTab(0)" class="theme_button" id="sc_tab_2-2_tab">1. Zona y disponibilidad</a>
                                                </li>
                                                <li class="sc_tabs_title last">
                                                    <a href="#sc_tab_2-2" :style="{'pointer-events':validation_tabs[1]}" @click="changeTab(1)" class="theme_button" id="sc_tab_2-3_tab">2. Bahias</a>
                                                </li>
                                                <!-- <li class="sc_tabs_title last">
                                                    <a href="#sc_tab_2-3" :style="{'pointer-events':validation_tabs[2]}" @click="changeTab(2)" class="theme_button" id="sc_tab_2-3_tab">3. Mis datos</a>
                                                </li> -->
                                                <li class="sc_tabs_title last">
                                                    <a href="#sc_tab_2-4" :style="{'pointer-events': (validation_tabs[3]!=='' || validation_tabs[2]!=='')?'none':'none'}" @click="changeTab(3)" class="theme_button" id="sc_tab_2-3_tab">3. Pago</a>
                                                </li>
                                            </ul>
                                            <div>
                                                
                                            </div>
                                            <div id="sc_tab_2-1" class="sc_tabs_content odd first">
                                                    <div class="movilpass">Paso 1 de 3</div>
                                                    <!-- <h4 class="text-center mt-2">Tus datos</h4>
                                                    <div class="form-group row">
                                                        <div class="col-11">
                                                            <label>Correo:</label>
                                                            <input id="txtEmail" v-model.trim="cliente.EMAIL" type="text" class="form-control" placeholder="E-mail" />
                                                            <span class="text-muted">{{cliente_message}}</span>
                                                        </div> -->
                                                        <!-- <div class="col-11">
                                                            <label>Nombre:</label>
                                                            <input id="txtNombre" v-model="cliente.NOMBRE" :disabled="cliente.ID.length >= 1" type="text" class="form-control" placeholder="Nombre completo" />
                                                        </div>
                                                        <div class="col-11">
                                                            <label>Whatsapp:</label><br>
                                                            <input type="tel" class="form-control" v-model="cliente.WHATSAPP" :disabled="cliente.ID.length >= 1" id="whatsapp">
                                                        </div> -->
                                                    <!-- </div> -->
                                                <!-- <div class="movilpass">Paso 1 de 4</div> -->
                                                <h4 class="text-center mt-2">Elige una zona y horario a reservar</h4>
                                                <hr>
                                                <div class="row mt-3 mb-3 justify-content-center  mb-4">
                                                    <p class="text-center espacio-margin">Elige la zona a reservar</p>
                                                    <div class="col-md-3 form-check text-center" style="padding-left: 9.750px">
                                                        <label>
                                                            <input style="position: absolute; opacity: 0; width: 0; height: 0; cursor: pointer;" class="form-check-input" v-model="reservacion.ZONA" value="driving zone" checked type="radio" name="zona" id="driving_zone">
                                                            <img src="assets/images/Driving.jpg" class="select-img select-img-primera">
                                                        </label>
                                                        <label class="select-label" for="driving_zone">
                                                            Bahías
                                                        </label>
                                                    </div>

                                                    <div class="col-md-3 form-check text-center" style="padding-left: 9.750px">
                                                        <label>
                                                            <input style="position: absolute; opacity: 0; width: 0; height: 0; cursor: pointer;" class="form-check-input" v-model="reservacion.ZONA" value="simulador" type="radio" name="zona" id="simulador">
                                                            <img src="assets/images/Simulador_F_20.jpg" class="select-img">
                                                        </label>
                                                        <label class="select-label" for="simulador">
                                                            Simulador 
                                                        </label>
                                                    </div>
                                                    <div class="col-md-3 form-check text-center" style="padding-left: 9.750px"> 
                                                        <label>
                                                            <input style="position: absolute; opacity: 0; width: 0; height: 0; cursor: pointer;" class="form-check-input" v-model="reservacion.ZONA" value="mini-golf" type="radio" name="zona" id="mini-golf">
                                                            <img src="assets/images/mini-golf v3.png" class="select-img">
                                                        </label>
                                                        <label class="select-label" for="mini-golf">
                                                            Mini golf
                                                        </label>
                                                    </div>
                                                </div>

                                                
                                                <!-- MOSTRAR paquetes -->
                                                <div class="row mt-3 mb-3 justify-content-center  mb-4" v-if="reservacion.ZONA == 'mini-golf' && switch_view_pack">
                                                    <p class="text-center">Paquetes</p>
                                                    <div class="col-md-5 form-check text-center">
                                                        <label>
                                                            <input style="position: absolute; opacity: 0; width: 0; height: 0; cursor: pointer;" class="form-check-input" v-model="reservacion.PAQUETE" value="child" checked type="radio" name="paquete" id="child">
                                                            <img src="assets/images/mini-golf-childrens v3.png" class="select-img">
                                                        </label>
                                                        <label class="select-label" for="child">
                                                            Paquete niños
                                                        </label>
                                                    </div>
                                                    <div class="col-md-5 form-check text-center">
                                                        <label>
                                                            <input style="position: absolute; opacity: 0; width: 0; height: 0; cursor: pointer;" class="form-check-input" v-model="reservacion.PAQUETE" value="woman" type="radio" name="paquete" id="woman">
                                                            <img src="assets/images/mini-golf-woman v3.png" class="select-img">
                                                        </label>
                                                        <label class="select-label" for="woman">
                                                            Paquete señora
                                                        </label>
                                                    </div>
                                                </div>
                                                <!-- END mostrar paquetes -->
                                                <div class="row justify-content-center" style="padding-bottom: 10px;">
                                                    <div class="col-11 col-sm-10 col-md-3">
                                                        <label>Fecha</label>
                                                        <input type="text" class="form-control" id="fecha_reserva" placeholder="Fecha de reserva" :readonly="true" />
                                                        <em>
                                                        <!-- <label class="col-12 text-muted text-center" id="avisoFechaLunes"></label> -->
                                                        </em>

                                                    </div>
                                                    <div class="col-11 col-sm-10 col-md-3">
                                                        <label>Hora a reservar</label>
                                                        <select v-model="reservacion.HORA_ENTRADA" class="form-select">
                                                            <option v-for="hora_entrada in horas_entrada" :value="hora_entrada">{{formatearHora(hora_entrada)}}</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-11 col-md-3 col-sm-10">
                                                        <div> 
                                                            <label>Tiempo de reserva</label>
                                                            <select v-model="reservacion.HORA_SALIDA" class="form-select" aria-label="Default select example">
                                                                <option v-for="(hora_salida, idxHoraSalida) in horas_salida" :value="hora_salida">{{formatearHora(hora_salida)}} ({{60* (idxHoraSalida + 1)}} min )</option>
                                                            </select>
                                                        </div>
                                                        <!-- <div v-show="reservacion.ZONA == 'mini-golf' && switch_view_pack == ''">
                                                            <label>Numero de hoyos</label>
                                                            <select v-model="reservacion.HOYOS" class="form-select">
                                                                <option disabled value="">Seleccione los hoyos</option>
                                                                <option v-for="option in Hoyos" v-bind:value="option.value">
                                                                  {{ option.text }}
                                                                </option>
                                                            </select>
                                                        </div> -->
                                                    </div>
                                                </div>
                                                 <!-- Switch mostrar-ocultar paquetes -->
                                                 <!-- <div class="row mt-3 mb-3 justify-content-center  mb-4" v-show="reservacion.ZONA == 'mini-golf'">
                                                    <div class="col-md-5 form-check text-center">
                                                        <div class="form-check form-switch">
                                                          <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" v-model="switch_view_pack">
                                                          <label class="form-check-label" for="flexSwitchCheckChecked">{{paquetes_watch}}</label>
                                                        </div>
                                                    </div>
                                                </div> -->
                                                <!-- END: Switch mostrar-ocultar paquetes -->
                                                
                                            </div>
                                            <div id="sc_tab_2-2" class="sc_tabs_content even">
                                                <div class="movilpass">Paso 2 de 3</div>
                                                <h4 class="text-center mt-2" v-show="reservacion.ZONA == 'driving zone'" >Agrega las bahías que quieras reservar</h4>
                                                <!-- Products list -->
                                                <ul class="products">
                                                    <!-- Product item -->
                                                    <li v-for="(bahiaReservacion, index) in reservacion.BAHIAS" class="product column-1_3 first">
                                                        <div class="card">
                                                            <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #FAF5E4">
                                                                <h5 class="m-1 fw-bold">
                                                                    {{index + 1}} - Datos de la {{ reservacion.ZONA == 'driving zone' ? "bahía" : "reservación"}} 
                                                                </h5>
                                                                <div>
                                                                    <button class="btn btn-danger btn-icon" @click="eliminarBahia(index); actBahias();" :disabled="reservacion.BAHIAS.length === 1"  v-if="index > 0">
                                                                        <i class="icon-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <div class="card-body" style="background-color: #FAF5E4">
                                                                <!-- Reservacion -->
                                                                <div class="post_item_wrap">
                                                                    <div class="post_content">
                                                                        <div class="row mb-3 justify-content-center" style="margin-right:0px;   ">
                                                                            <div class="col-lg-5 col-md-5 col-11">
                                                                                <label>Jugadores</label>
                                                                                <select 
                                                                                    v-model="bahiaReservacion.JUGADORES" 
                                                                                    class="form-select" 
                                                                                    aria-label="Default select example"
                                                                                >
                                                                                    <option value="1">1</option>
                                                                                    <option class="prepago"  value="2">2</option>
                                                                                    <option class="prepago"  value="3">3</option>
                                                                                    <option class="prepago" v-if="reservacion.ZONA != 'driving zone'" value="4">4</option>
                                                                                    <option class="prepago" v-if="reservacion.ZONA != 'driving zone'" value="5">5</option>
                                                                                </select>

                                                                            </div>
                                                                            <div class="col-lg-5 col-md-5 col-11" v-show="reservacion.ZONA!=='simulador' && reservacion.ZONA!=='mini-golf'">
                                                                                <label>Piso</label>
                                                                                <select 
                                                                                    v-model="bahiaReservacion.PISO" 
                                                                                    
                                                                                    @change="
                                                                                        validarPiso(bahiaReservacion.PISO, index);
                                                                                        actBahias();
                                                                                        bahiaReservacion.ID= '';
                                                                                    "

                                                                                    class="form-select" 
                                                                                    aria-label="Elije un piso"
                                                                                >
                                                                                    <option :value="''" disabled>
                                                                                        Elije un piso
                                                                                    </option>
                                                                                    <option v-for="piso in filterPisos(index)" :value="piso.NOMBRE">
                                                                                        {{piso.NOMBRE}}
                                                                                    </option>
                                                                                </select>
                                                                                <p v-if="bahiaReservacion.errors && bahiaReservacion.errors.PISO" class="error-message" style="color: #C55751; font-size: 12px; margin-top: 4px; font-weight: bold; margin-bottom: 0px">{{ bahiaReservacion.errors.PISO }}</p>
                                                                            </div>
                                                                            <div class="col-lg-5 col-md-5 col-11 mt-2" v-show="reservacion.ZONA!=='driving zone' && reservacion.ZONA!=='simulador' && reservacion.ZONA!=='mini-golf'">
                                                                                <label>Bahias disponibles</label>
                                                                                <select v-model="bahiaReservacion.ID" class="form-select" :disabled="!bahiaReservacion.PISO">
                                                                                    <option :value="''" disabled>
                                                                                        Elije una bahía
                                                                                    </option>
                                                                                    <!-- <option v-for="(bahiaSelect, idxBahiaSelect) in filterBahiasPorPiso(bahiaReservacion.PISO)" :value="bahiaSelect.ID" v-if="!estaAgregada(bahiaSelect.ID, index)"> -->
                                                                                    <option v-for="(bahiaSelect, idxBahiaSelect) in filterBahiasPorPiso(bahiaReservacion.PISO)" :value="bahiaSelect.ID" v-if="!estaAgregada(bahiaSelect.ID, index)">
                                                                                        {{bahiaSelect.NOMBRE}}
                                                                                    </option>
                                                                                </select>
                                                                                <p v-if="bahiaReservacion.errors && bahiaReservacion.errors.ID" class="error-message">{{ bahiaReservacion.errors.ID }}</p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3 justify-content-center align-items-end" style="margin-right:0px; margin-bottom: 0px !important;">
                                                                            <div class="col-lg-5 col-md-5 col-11 mt-2" v-show="bahiaReservacion.JUGADORES == 1 && reservacion.ZONA!=='simulador' && reservacion.ZONA!=='mini-golf'">
                                                                                <label>Categoría</label>
                                                                                <select v-model="bahiaReservacion.TIPO" class="form-select">
                                                                                    <option :value="''" disabled>
                                                                                        Elije una categoria
                                                                                    </option>
                                                                                    <option value= "Infantil" >Infantil (5-10)</option>
                                                                                    <option value= "Senior">Senior (65 en adelante)</option>
                                                                                    <option value= "General" selected>General (11-64)</option>
                                                                                    <option value= "Mujer" >Mujer (11-64)</option>
                                                                                </select>
                                                                                <p v-if="bahiaReservacion.errors && bahiaReservacion.errors.TIPO" class="error-message" style="color: #C55751; font-size: 12px; margin-top: 4px; font-weight: bold; margin-bottom: 0px;">{{ bahiaReservacion.errors.TIPO }}</p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mb-3 justify-content-center align-items-end" style="margin-right:0px;">
                                                                            <div class="col-11">
                                                                                <div class="bahias-wrapper">
                                                                                    <img
                                                                                        v-if="bahiaReservacion.PISO && reservacion.ZONA == 'driving zone'"
                                                                                        v-for="bahia in bahiasSVG[index]"
                                                                                        :src="bahia.img"
                                                                                        alt="'Bahia ' + bahia.numero"
                                                                                        class="bahia-btn"
                                                                                        :class="{   
                                                                                            busyColor: bahia.ocupada, 
                                                                                            selectedColor: bahia.selected, 
                                                                                            pickColor: bahia.pick
                                                                                        }"
                                                                                        :style="{ cursor: bahia.ocupada || bahia.pick ? 'not-allowed' : 'pointer' }"
                                                                                        :value="bahia.numero"
                                                                                        @click="
                                                                                            seleccionarBahia(index, bahia.id);
                                                                                            actBahias();
                                                                                            " 
                                                                                    />
                                                                                </div>
                                                                            </div>
                                                                            <p v-if="bahiaReservacion.errors && bahiaReservacion.errors.ID" class="error-message" style="color: #C55751; font-size: 12px; margin-top: 4px; font-weight: bold; text-align: center; margin-bottom: 0px;">{{ bahiaReservacion.errors.ID }}</p>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                                <!-- /Reservacion -->
                                                    <!--Toast-->
                                                 
                                                    <div class="toast-container" v-show="bahiaReservacion.JUGADORES <= 1 && reservacion.ZONA!=='simulador' && reservacion.ZONA!=='mini-golf'">
                                                              
                                                        <div role="alert" aria-live="assertive" aria-atomic="true" class="toast hide " data-bs-autohide="false" id="Toast">
                                                            <div class="toast-body" style="background-color: #FAF5E4">
                                                                En caso de que su edad no coincida con la categoría elegida, se cobrara la diferencia.                                                    </div>
                                                            </div>                                                 
                                                        </div>
                                                        <!--Toast-->

                                                    </div>
                                                        </div>

                                                    </li>
                                                    <!-- /Product item -->
                                                </ul>
                                                <!-- /Products list -->

                                                <div class="prepago">
                                                    <div class="d-flex justify-content-center" v-if="reservacion.BAHIAS.length < 4 && reservacion.ZONA =='driving zone'">
                                                        <div>
                                                            <a class="btn btn-red-gollfhub next-tab float-end" @click="agregarBahia(); actBahias();"><i class="icon-plus"></i> Agregar bahía </a>
                                                        </div>
                                                    </div>
                                                    <div class="alert alert-danger" role="alert" v-if="reservacion.BAHIAS.length > 3 && reservacion.ZONA!=='mini-golf'">
                                                        <p class="fw-bold m-0">Solamente puedes reservar 4 bahías</p>
                                                    </div>
                                                </div>
                                                
                                            </div>

                                            <!-- <div id="sc_tab_2-3" class="sc_tabs_content odd" style="overflow: inherit">
                                                <div class="movilpass">Paso 3 de 4</div>
                                                <div class="form-group row">
                                                    <div class="col-11">
                                                        <label>Correo:</label>
                                                        <input id="txtEmail" v-model.trim="cliente.EMAIL" type="text" class="form-control" placeholder="E-mail" />
                                                        <span class="text-muted">{{cliente_message}}</span>
                                                    </div>
                                                    <div class="col-11">
                                                        <label>Nombre:</label>
                                                        <input id="txtNombre" v-model="cliente.NOMBRE" :disabled="cliente.ID.length >= 1" type="text" class="form-control" placeholder="Nombre completo" />
                                                    </div>
                                                    <div class="col-11">
                                                        <label>Whatsapp:</label><br>
                                                        <input type="tel" class="form-control" v-model="cliente.WHATSAPP" :disabled="cliente.ID.length >= 1" id="whatsapp">
                                                    </div>
                                                </div>
                                            </div> -->

                                            
                                            <div id="sc_tab_2-4" class="sc_tabs_content odd">

                                                <div class="movilpass">Paso 3 de 3</div>
                                                <div class="woocommerce">

                                                    <form name="checkout" class="checkout woocommerce-checkout">
                                                        <!-- Order review -->
                                                        <h4 id="order_review_heading pt-0" class="mb-2 text-center">Tu reservación</h4>
                                                        <hr>
                                                        <div id="order_review" class="woocommerce-checkout-review-order table-responsive">
                                                            <table class="w-100 reserva-movil" v-for="bahiaT in dataBahias">
                                                                <tr>
                                                                    <td class="font-bold text-muted"><b>Bahia</b></td>
                                                                    <td class="font-bold text-right">{{ bahiaT.NOMBRE }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="font-bold text-muted"><b>Jugadores</b></td>
                                                                    <td class="font-weight-bold text-right">{{ bahiaT.JUGADORES }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="font-bold text-muted"><b>Precio</b></td>
                                                                    <td class="font-weight-bold text-right">{{ bahiaT.PRECIO }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="font-bold text-muted"><b>Extra(piso)</b></td>
                                                                    <td class="font-weight-bold text-right">{{ bahiaT.EXTRA }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="font-bold text-muted"><b>Subtotal</b></td>
                                                                    <td class="font-weight-bold text-right"> <span class="woocommerce-Price-currencySymbol">$</span>
                                                                        {{new Intl.NumberFormat("es-MX").format(bahiaT.SUBTOTAL)}}
                                                                    </td>
                                                                </tr>

                                                            </table>
                                                            <table class="total-movil">
                                                                <tr class="order-total">
                                                                    <th colspan="4">Total</th>
                                                                    <td class="text-end">
                                                                        <strong>
                                                                            <span class="woocommerce-Price-amount amount">
                                                                                <span class="woocommerce-Price-currencySymbol">$</span>{{precioTotal}}
                                                                            </span>
                                                                        </strong>
                                                                    </td>
                                                                </tr>
                                                            </table>
                                                            <table class="shop_table woocommerce-checkout-review-order-table">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="product-name">Bahias</th>
                                                                        <th class="">Jugadores</th>
                                                                        <th class="text-end">Precio</th>
                                                                        <!-- <th class="text-end">Extra(piso)</th> -->
                                                                        <th class="product-total text-end">Subtotal</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="bahiaT in dataBahias" class="cart_item">
                                                                        <td class="product-name">
                                                                            {{ bahiaT.NOMBRE }}
                                                                        </td>
                                                                        <td class="text-center">{{ bahiaT.JUGADORES }}</td>
                                                                        <td class="text-end">{{ bahiaT.PRECIO }}</td>
                                                                        <!-- <td class="text-end">{{ bahiaT.EXTRA }}</td> -->
                                                                        <td class="product-total text-end">
                                                                            <span class="woocommerce-Price-amount amount">
                                                                                <span class="woocommerce-Price-currencySymbol">$</span>
                                                                                {{new Intl.NumberFormat("es-MX").format(bahiaT.SUBTOTAL)}}
                                                                            </span>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                                <tfoot>
                                                                    <tr class="order-total">
                                                                        <th colspan="4">Total</th>
                                                                        <td class="text-end">
                                                                            <strong>
                                                                                <span class="woocommerce-Price-amount amount">
                                                                                    <span class="woocommerce-Price-currencySymbol">$</span>{{precioTotal}}
                                                                                </span>
                                                                            </strong>
                                                                        </td>
                                                                    </tr>
                                                                </tfoot>
                                                            </table>
                                                            <!-- Payment -->
                                                            <div id="payment" class="woocommerce-checkout-payment">
                                                                <div class="form-row place-order" style="background-color: #FAF5E4">
                                                                    <a @click="guardarCompra()" class="button" name="woocommerce_checkout_place_order" id="place_order" value="Place order" style="background: #198754;">Pagar</a>
                                                                    <a @click="cancelarCompra()" class="button alt me-2 cancel-button" name="" id="">Cancelar compra</a>
                                                                </div>
                                                            </div>
                                                            <!-- /Payment -->
                                                        </div>
                                                        <!-- /Order review -->
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-4 row" style="margin-right: -28px;">
                                            <div class="col-11 d-flex justify-content-between"  :style="{'width': '98%', 'padding-left': '0px', 'justify-content': (tabIndex < 1) ? 'center !important' : 'space-between !important'}">
                                                <a :style="{'pointer-events':(tabIndex > 0) ? '': 'none'}" v-if="tabIndex > 0" @click="changeTab(tabIndex - 1)" id="tab_boton_anterior" class="btn btn-red-gollfhub previous-tab">Regresar</a>
                                                <a :style="{'pointer-events':(tabIndex >= 0) ? '': 'none', 'opacity': (tabIndex >=0) ?'1': '0'}" @click="changeTab(tabIndex + 1)" id="tab_boton_siguiente" class="btn btn-red-gollfhub next-tab float-end">Continuar</a>
                                            </div>
                                        </div>
                                        <div class="sc_line sc_line_position_center_center sc_line_style_solid margin_top_huge margin_bottom_large"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Shortcode: Tabs -->
                        </div>
                    </div>
                    <!-- /Content -->
                    <!-- Sidebar -->
                    <div class="sidebar widget_area scheme_original" style="position: sticky; top: 80px"  v-if="tabIndex != 0">
                        <div class="ajustes-resumen-compra sidebar_inner widget_area_inner">
                            <aside class="widget widget_text">
                                <h6 class="widget_title" style="margin-bottom: 0.5em;">Resumen de compra</h6>
                                <hr>
                                <div class="textwidget">
                                    <span class="d-block"><strong>Zona: </strong>{{ zonaFormateada }}</span>
                                    <span class="d-block"><strong>Fecha: </strong>{{fechaConNombreDia}}</span>
                                    <div>
                                        <span class="d-block"><strong>Hora: </strong>{{formatear_hora}}</span>
                                    </div>
                                    
                                </div>
                            </aside>
                            <!-- Widget: Recent Reviews -->
                            <aside class="espacios-resumen-compra widget woocommerce widget_top_rated_products">
                                <!-- <h5 class="widget_title">Resumen de compra</h5> -->
                                <ul class="product_list_widget">
                                    <li class="tamano-resumen-compra" style="padding-bottom: 14px;" v-for="(bahia, index) in dataBahias">
                                        <a href="#" v-show="reservacion.ZONA == 'driving zone'">
                                            <span class="product-title">
                                                <strong>Bahía{{ bahia.SERVICIO ? ' con ' + bahia.SERVICIO.NOMBRE : '' }}:</strong> {{ bahia.NOMBRE }}
                                            </span>
                                        </a>
                                        <a href="#" v-show="reservacion.ZONA == 'driving zone'">
                                            <span class="product-title"><strong>Piso:</strong> {{bahia.PISO}}</span>
                                        </a>
                                        <span>
                                            <strong>Jugadores:</strong> {{bahia.JUGADORES}}
                                        </span>
                                        <div v-show="reservacion.PAQUETE !== ''">
                                            <a href="#">
                                                <span class="product-title"><strong>Paquete:</strong> {{paquete_selected}}</span>
                                            </a>
                                        </div>
                                        <br />
                                        <span class="woocommerce-Price-amount amount">
                                            <strong class="text-dark">Precio:</strong>
                                            <span class="woocommerce-Price-currencySymbol">$</span>
                                            {{ (Number(bahia.PRECIO) + (bahia.SERVICIO?.PRECIO || 0)).toFixed(2) }} MXN
                                        </span>
                                        <br />
                                        
                                        <a v-show="reservacion.ZONA == 'driving zone'">
                                            <!--<a v-if="bahia.SERVICIO">
                                                <span class="woocommerce-Price-amount amount">
                                                    <strong class="text-dark">{{bahia.SERVICIO.NOMBRE}}:</strong>
                                                    <span class="woocommerce-Price-currencySymbol">$</span>{{bahia.SERVICIO.PRECIO}}.00 MXN
                                                </span>
                                            </a>-->
                                        </a>
                                    </li>
                                    <li class="ajuste-padding-total-compra">
                                        <span class="total woocommerce-Price-amount amount">
                                            <strong>Total: $ {{precioTotal}} MXN</strong>
                                        </span>
                                    </li>
                                </ul>

                            </aside>
                            <!-- /Widget: Recent Reviews -->
                        </div>
                    </div>
                    <!-- /Sidebar -->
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

    <a href="#" class="scroll_to_top icon-up" title="Scroll to top" id="scroll_button"></a>


    <script src="//code.jquery.com/jquery-1.11.0.min.js"></script>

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
    <script src="assets/js/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js" integrity="sha512-T/tUfKSV1bihCnd+MxKD0Hm1uBBroVYBOYSk1knyvQ9VyZJpc/ALb4P0r6ubwVPSGB2GvjeoMAJJImBG12TiaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.es.min.js" integrity="sha512-5pjEAV8mgR98bRTcqwZ3An0MYSOleV04mwwYj2yw+7PBhFVf/0KcE+NEox0XrFiU5+x5t5qidmo5MgBkDD9hEw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://intl-tel-input.com/node_modules/intl-tel-input/build/js/intlTelInput.js?71"></script>
    <script src="assets/js/toastr.min.js"></script>