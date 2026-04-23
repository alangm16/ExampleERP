<?php require('validar_sesion.php'); ?>
<?= $logged_inversionista["ID"] ? '<script>var id = ' . $logged_inversionista["ID"] . '</script>' : '<script>var id = null </script>' ?>
<?= $_SESSION["proyecto_sesion"]->ID ? '<script>var id_proyecto = "' . $_SESSION["proyecto_sesion"]->ID . '";</script>' : '<script>var id_proyecto = null; </script>' ?>
<?php echo "<script> var barra_panel_inversionista = 'pills_tab_barra_panel_inversionista'; </script>";?>
<style>
    .page-title-area .page-title-content::before {
        display: none;
    }
    @media only screen and (min-width: 990px) {
        aside{
        margin-left: 2vw;
        }
    }
</style>
<section class="page-title-area bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PROYECTOS"]["imagen-misproyectos-1"][0]; ?>);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-title-content">
                    <span class="title title-my-projects"><span class="alt-title-my-projects">Tablero de </span>Inversiones</span>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb poppins-regular">
                            <li class="breadcrumb-item"><a style="display: none;" href="#">Inversiones</a></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!--====== PAGE TITLE PART ENDS ======-->

<!--====== EXPLORE PART START ======-->

<section class="explore-area" id="container-panel">
        <aside id="aside">
            <section class="faq-design-area pb-120">
                <div class="container-lg">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="faq-tab-btn">
                                <ul class="nav nav-pills justify-content-between flex-row flex-lg-column" id="pills-tab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-a nav-item-my-projects active-my-projects-top" href="./proyectos-user">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/briefing-white.png"/>
                                            <span>Proyectos</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-a nav-item-my-projects active-my-projects middle-element-selector" href="./tablero-inversiones">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/table-black.png"/>
                                            <span>Tablero de Inversiones</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-a nav-item-my-projects middle-element-selector" href="./gestor-archivos">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/paper-white.png"/>
                                            <span>Gestor de Archivos</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-a nav-item-my-projects middle-element-selector" href="./noticias">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/newspaper-white.png"/>    
                                            <span>Noticias</span>
                                        </a>
                                    </li>
                                    <li class="nav-item nav-item-my-projects-last">
                                        <a class="nav-link nav-item-a nav-item-my-projects" href="./panel-inversionista-propiedades-disponibles">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/build-white.png"/>
                                            <span>Inversiones Disponibles</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    <div class="container content-panel" id="content-tablero-inversiones">
        <!--====== EXPLORE PART START ======-->
        <section class="explore-area">
            <div class="row">
                <div class="col-12 n-content-subtitle">
                    <h3 class="poppins-medium n-subtitle" style="margin-bottom: 20px;">Mis proyectos</h3>
                    <select v-if="proyectos.length > 0" v-model="proyecto" v-on:change="obtener_tablero_inversiones" class="custom-select poppins-regular n-select-subtitle">
                        <option :value="'todos'">Todos los proyectos</option>
                        <option v-for="proyecto in proyectos" v-bind:value="proyecto.ID_PROYECTO">{{proyecto.NOMBRE}}</option>
                    </select>
                    <div v-if="proyectos.length === 0" class="alert alert-secondary poppins-regular" role="alert">
                        No se encontraron proyectos
                    </div>
                </div>
            </div>
            <div class="row justify-content-center align-items-stretch">
                <div v-show="loanding" class="col-12 text-center">
                    <div class="spinner-border text-warning text-trece mb-3" style="width: 3rem; height: 3rem;" role="status">
                        <span class="sr-only span-regular-num">Loading...</span>
                    </div>
                </div>
                <div v-show="!loanding" class="col-lg-6 col-md-6 col-sm-12 mb-30">
                    <div class="explore-projects-item">
                        <div class="explore-projects-content ti-sec-dis-epc">
                            <div class="projects-range mb-4">
                                <!-- <div class="projects-range-content">
                                    <ul>
                                        <li>
                                            <p class="poppins-regular">
                                                <strong class="text-dark">¿Cómo está distribuido mi dinero?</strong>
                                            </p>
                                        </li>
                                    </ul>
                                </div> -->
                                <div class="d-flex justify-content-center">
                                    <h3 class="poppins-medium ti-sec-dis-title">¿Cómo está distribuido mi dinero?</h3>
                                </div>
                                <!-- <div class="row">
                                    <div class="col-md-6 mb-2 poppins-regular">
                                        <label class="mb-0 label label-light-success label-inline mr-2">Total</label>
                                        {{formatear_numero(tablero_inversiones.INVERSIONISTA.PORTAFOLIO)}}
                                    </div>
                                    <div class="col-md-6 mb-2 poppins-regular">
                                        <label class="mb-0 label label-light-deuda label-inline mr-2">Deuda</label>
                                        {{formatear_numero(tablero_inversiones.INVERSIONISTA.DEUDA)}}
                                    </div>
                                    <div class="col-md-6 mb-2 poppins-regular">
                                        <label class="mb-0 label label-light-capital label-inline mr-2">Capital</label>
                                        {{formatear_numero(tablero_inversiones.INVERSIONISTA.CAPITAL)}}
                                    </div>
                                </div> -->
                                <div class="ti-sec-dis-numbers">
                                    <ul>
                                        <li>
                                            <div class="d-flex justify-content-between">
                                                <p class="poppins-regular">Total:</p>
                                                <p class="poppins-regular ti-sec-dis-numbers-tb">{{formatear_numero(tablero_inversiones.INVERSIONISTA.PORTAFOLIO)}}</p>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex justify-content-between">
                                                <p class="poppins-regular">Capital:</p>
                                                <p class="poppins-regular ti-sec-dis-numbers-tb">{{formatear_numero(tablero_inversiones.INVERSIONISTA.CAPITAL)}}</p>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="d-flex justify-content-between">
                                                <p class="poppins-regular">Deuda:</p>
                                                <p class="poppins-regular ti-sec-dis-numbers-tb">{{formatear_numero(tablero_inversiones.INVERSIONISTA.DEUDA)}}</p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="projects-range mb-4 ti-sec-dis-proRange">
                                <div class="projects-range-content ti-sec-dis-proRangeCont">
                                    <ul class="poppins-regular">
                                        <li>
                                            <p>
                                                <strong class="text-dark">Deuda:</strong>
                                            </p>
                                        </li>
                                        <li>{{redondear_numero(tablero_inversiones.INVERSIONISTA.INVERTIDO_A_DEUDA_PORCENTAJE)}}%</li>
                                    </ul>
                                    <div class="progress ti-sec-dis-progress">
                                        <div class="progress-bar ti-sec-dis-progressBar" role="progressbar" :style="{width: tablero_inversiones.INVERSIONISTA.INVERTIDO_A_DEUDA_PORCENTAJE + '%'}" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="projects-range mb-4 ti-sec-dis-proRange">
                                <div class="projects-range-content ti-sec-dis-proRangeCont">
                                    <ul class="poppins-regular">
                                        <li>
                                            <p>
                                                <strong class="text-dark">Capital:</strong>
                                            </p>
                                        </li>
                                        <li>{{redondear_numero(tablero_inversiones.INVERSIONISTA.INVERTIDO_A_CAPITAL_PROCENTAJE)}}%</li>
                                    </ul>
                                    <div class="progress ti-sec-dis-progress">
                                        <div class="progress-bar ti-sec-dis-progressBar" role="progressbar" :style="{width: tablero_inversiones.INVERSIONISTA.INVERTIDO_A_CAPITAL_PROCENTAJE + '%'}" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <!--<hr>
                            <div v-if="proyecto !== 'todos' && (tablero_inversiones.INVERSIONISTA.INVERTIDO_A_DEUDA_PORCENTAJE_PERSONALIZADO != 0 || tablero_inversiones.INVERSIONISTA.INVERTIDO_A_CAPITAL_PROCENTAJE_PERSONALIZADO !=0)" class="projects-range mb-4">-->
                                <!-- tablero_inversiones.INVERSIONISTA.INVERTIDO_A_DEUDA_PORCENTAJE_PERSONALIZADO != 0 || tablero_inversiones.INVERSIONISTA.INVERTIDO_A_CAPITAL_PROCENTAJE_PERSONALIZADO !=0  -->
                                <!--<div class="projects-range-content">
                                    <ul>
                                        <li>
                                            <p>
                                                <strong class="text-dark">Portafolio Personalizado:</strong>
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <label class="mb-0 label label-light-deuda label-inline mr-2">Deuda</label>
                                        {{tablero_inversiones.INVERSIONISTA.INVERTIDO_A_DEUDA_PORCENTAJE_PERSONALIZADO}} %
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="mb-0 label label-light-capital label-inline mr-2">Capital</label>
                                        {{tablero_inversiones.INVERSIONISTA.INVERTIDO_A_CAPITAL_PROCENTAJE_PERSONALIZADO}} %
                                    </div>
                                </div>
                            </div>-->
                        </div>
                    </div>
                </div>
                <div v-show="!loanding" class="col-lg-6 col-md-6 col-sm-12 mb-30">
                    <!-- <div class="explore-projects-item"> -->
                        <div class="ti-grafica-pastel">
                            <canvas id="grafica_capital_dedua"></canvas>
                        </div>
                    <!-- </div> -->
                </div>
                <div v-show="!loanding" class="col-lg-12 col-md-12 col-sm-12 mb-30">
                    <!-- <div class="explore-projects-item">
                        <div class="explore-projects-content">
                            <div class="projects-range mb-3">
                                <div class="projects-range-content">
                                    <ul>
                                        <li>
                                            <p class="poppins-regular">
                                                <strong class="text-dark">Mis inversiones:</strong>
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                            </div> -->
                            <div class="ga-content1-table-title">
                                <div class="ga-content2-table-title">
                                    <h3 class="poppins-medium ga-table-title">Mis inversiones</h3>
                                </div>
                            </div>
                            <!-- <div v-show="loanding_filtros.dia" class="col-12 text-center">
                                <div class="spinner-border text-warning text-trece mb-3" style="width: 3rem; height: 3rem;" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </div> -->
                            <div class="projects-range mb-4">
                                <div class="projects-range-content">
                                    <div class="table-responsive" style="max-height: 300px; overflow-y: scroll;">
                                        <table id="datatable-mis-inversiones" class="table table-striped table-bordered display no-wrap poppins-regular ga-table-custom" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Campañas</th>
                                                    <th>Inversión</th>
                                                    <th>Tasa anual</th>
                                                    <th>TIR estimada</th>
                                                    <th>Pago intereses</th>
                                                    <th>Fecha inicial</th>
                                                    <th>Fecha de terminación</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        <!-- </div>
                    </div> -->
                </div>
                <div v-show="!loanding" class="col-lg-12 col-md-12 col-sm-12 mb-30">
                    <!-- <div class="explore-projects-item">
                        <div class="explore-projects-content">
                            <div class="projects-range mb-3">
                                <div class="projects-range-content">
                                    <ul>
                                        <li>
                                            <p class="poppins-regular">
                                                <strong class="text-dark">Pagos recibidos:</strong>
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                            </div> -->
                            <div class="ga-content1-table-title">
                                <div class="ga-content2-table-title">
                                    <h3 class="poppins-medium ga-table-title">Historial de pagos</h3>
                                </div>
                            </div>
                            <!-- <div v-show="loanding_filtros.dia" class="col-12 text-center">
                                <div class="spinner-border text-warning text-trece mb-3" style="width: 3rem; height: 3rem;" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </div> -->
                            <div class="projects-range mb-4"><!-- v-show="!loanding_filtros.dia && tablero_inversiones.INVERSIONISTA.INVERTIDO_A_DEUDA_PORCENTAJE > 0" -->
                                <div class="projects-range-content">
                                    <div class="table-responsive" style="max-height: 300px; overflow-y: scroll;">
                                        <table id="datatable-mis-pagos" class="table table-striped table-bordered display no-wrap poppins-regular ga-table-custom" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>Proyecto</th>
                                                    <th>Capital</th>
                                                    <th>Intereses</th>
                                                    <th>+IVA</th>
                                                    <th>-IVA retenido</th>
                                                    <th>-ISR retenido</th>
                                                    <th>Cantidad recibida</th>
                                                    <th>Documentos</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        <!-- </div>
                    </div> -->
                </div>
                <div style="display: none;" class="col-lg-12 col-md-12 col-sm-12 mb-30">
                    <div class="explore-projects-item">
                        <div class="explore-projects-content">
                            <div class="projects-range mb-3">
                                <div class="projects-range-content">
                                    <ul>
                                        <li>
                                            <p class="poppins-regular">
                                                <strong class="text-dark">Resultados:</strong>
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="projects-range mb-4">
                                <div class="projects-range-content">
                                    <div class="table-responsive" style="max-height: 500px; overflow-y: clip; overflow-x: auto;">
                                        <table id="datatable-resultados" class="table table-striped table-bordered display no-wrap poppins-regular" style="width:100%">
                                            <thead style="background-color: #b79f5b !important; color: #fff !important;">
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-show="show_grafica_proyeccion && !loanding" class="col-lg-12 col-md-12 col-sm-12 mb-30">
                    <!-- <div class="explore-projects-item">
                        <div class="explore-projects-content">
                            <div class="projects-range mb-1">
                                <div class="projects-range-content">
                                    <ul>
                                        <li>
                                            <p class="poppins-regular">
                                                <strong class="text-dark">Proyección anual:</strong>
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                            </div> -->
                            <div class="ga-content1-table-title">
                                <div class="ga-content2-table-title">
                                    <h3 class="poppins-medium ga-table-title">Proyección Anual</h3>
                                </div>
                            </div>
                            <div class="ti-proyAnual-grafica">
                                <div class="row ti-proyAnual-grafica-line">
                                    <div class="col-lg-12 col-md-12 col-sm-12 ti-proyAnual-grafica-lineg">
                                        <canvas id="grafica_proyeccion_anual"></canvas>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12">
                                        <div id="legend-container" class="d-flex align-items-center justify-content-center" style="height: 100%;"></div>
                                    </div>
                                </div>
                            </div>
                        <!-- </div>
                    </div> -->
                </div>
                <div v-show="!loanding" class="col-12">
                    <!-- <div class="explore-projects-item">
                        <div class="explore-projects-content">
                            <div class="projects-range mb-4">
                                <div class="projects-range-content">
                                    <ul>
                                        <li>
                                            <p class="poppins-regular">
                                                <strong class="text-dark">Resumen:</strong>
                                            </p>
                                        </li>
                                    </ul>
                                </div> -->
                                <div class="ga-content1-table-title">
                                    <div class="ga-content2-table-title">
                                        <h3 class="poppins-medium ga-table-title">Resumen</h3>
                                    </div>
                                </div>
                                <section class="faq-design-area pt-40 ti-resumen-content" id="resumen-inversion">
                                    <div class="container">
                                        <div class="row justify-content-center">
                                            <div class="col-11">
                                                <div class="faq-tab-btn">
                                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                                        <li class="nav-item w-100">
                                                            <a class="nav-link active ti-navLink w-100" href="#" style="height: auto; padding: 12px 0px;">
                                                                <div class="container-fluid">
                                                                    <div v-show="window_Width > 576" class="row">
                                                                        <div class="col-3">
                                                                            <ul class="poppins-regular ti-resumen-text">
                                                                                <li>
                                                                                    Capital Invertido
                                                                                </li>
                                                                                <li>
                                                                                    {{formatear_numero(tablero_inversiones.INVERSIONISTA.PORTAFOLIO)}}
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                        <div class="col-1 align-self-center symbol poppins-regular ti-resumen-text">
                                                                            +
                                                                        </div>
                                                                        <div class="col-3">
                                                                            <ul class="poppins-regular ti-resumen-text">
                                                                                <li>
                                                                                    Retornos generados
                                                                                </li>
                                                                                <li>
                                                                                    {{formatear_numero(retorno_generado)}}
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                        <div class="col-1 align-self-center symbol poppins-regular ti-resumen-text">
                                                                            =
                                                                        </div>
                                                                        <div class="col-3">
                                                                            <ul class="poppins-regular ti-resumen-text">
                                                                                <li>
                                                                                    Valor del portafolio
                                                                                </li>
                                                                                <li>
                                                                                    {{formatear_numero(valor_portafolio)}}
                                                                                </li>
                                                                            </ul>
                                                                        </div>

                                                                    </div>
                                                                    <div v-show="window_Width <= 576" class="row">
                                                                        <div class="col-sm-12">
                                                                            <div class="d-flex flex-row poppins-regular div-ne-black ti-resumen-text">
                                                                                Capital Invertido
                                                                            </div>
                                                                            <div class="d-flex flex-row-reverse poppins-regular ti-resumen-text">
                                                                                {{formatear_numero(tablero_inversiones.INVERSIONISTA.PORTAFOLIO)}}
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-12 align-self-center symbol d-flex poppins-regular ti-resumen-text">
                                                                            +
                                                                        </div>
                                                                        <div class="col-sm-12 pb-2 ti-resumen-linea">
                                                                            <div class="d-flex flex-row poppins-regular div-ne-black ti-resumen-text">
                                                                                Retornos generados
                                                                            </div>
                                                                            <div class="d-flex flex-row-reverse poppins-regular ti-resumen-text">
                                                                                {{formatear_numero(retorno_generado)}}
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-12 pt-2">
                                                                            <div class="d-flex flex-row poppins-regular div-ne-black ti-resumen-text">
                                                                                Valor del portafolio
                                                                            </div>
                                                                            <div class="d-flex flex-row-reverse poppins-regular ti-resumen-text">
                                                                                {{formatear_numero(valor_portafolio)}}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </section>
                            <!-- </div>
                        </div>
                    </div> -->
                </div>
            </div>
        </section>
    </div>
</section>

<!--====== EXPLORE PART ENDS ======-->