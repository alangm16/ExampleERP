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
<?php require('validar_sesion.php'); ?>
<?= $logged_inversionista["ID"] ? '<script>var id = ' . $logged_inversionista["ID"] . '</script>' : '<script>var id = null </script>' ?>
<?= $global_public_repo ? '<script>var repo = "' . $global_public_repo . '"</script>' : '<script>var repo = "" </script>' ?>
<?= $_SESSION["proyecto_sesion"]->ID ? '<script>var id_proyecto = "' . $_SESSION["proyecto_sesion"]->ID . '";</script>' : '<script>var id_proyecto = null; </script>' ?>
<?php echo "<script> var barra_panel_inversionista = 'pills_tab_barra_panel_inversionista'; </script>";?>
<section class="page-title-area bg_cover" style="background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PROYECTOS"]["imagen-misproyectos-1"][0]; ?>);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-title-content">
                    <span class="title title-my-projects"><span class="alt-title-my-projects">Gestor de </span>Archivos</span>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb poppins-regular">
                            <li class="breadcrumb-item"><a style="display: none;" href="#">Gestor de archivos</a></li>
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
                                        <a class="nav-link nav-item-my-projects nav-item-a active-my-projects-top" href="./proyectos-user">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/briefing-white.png"/>
                                            <span>Proyectos</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-my-projects nav-item-a middle-element-selector" href="./tablero-inversiones">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/table-white.png"/>
                                            <span>Tablero de Inversiones</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-my-projects nav-item-a  active-my-projects middle-element-selector" href="./gestor-archivos">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/paper-black.png"/>
                                            <span>Gestor de Archivos</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link nav-item-my-projects nav-item-a middle-element-selector" href="./noticias">
                                            <img class="" src="<?=$ref_rel;?>assets/images/user-icons/newspaper-white.png"/>    
                                            <span>Noticias</span>
                                        </a>
                                    </li>
                                    <li class="nav-item nav-item-my-projects-last">
                                        <a class="nav-link nav-item-my-projects nav-item-a" href="./panel-inversionista-propiedades-disponibles">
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
    <div class="container-fluid container-lg content-panel" id="vue-content">
        <!--====== EXPLORE PART START ======-->
        <section class="explore-area">
            <div class="row">
                <div class="col-12 n-content-subtitle">
                    <h3 class="poppins-medium n-subtitle" style="margin-bottom: 20px;">Mis proyectos</h3>
                    <select v-if="proyectos.length > 0" v-model="proyecto" v-on:change="actualizar_tabla" class="custom-select poppins-regular n-select-subtitle">
                        <option :value="'todos'">Todos los proyectos</option>
                        <option v-for="proyecto in proyectos" v-bind:value="proyecto.ID_PROYECTO">{{proyecto.NOMBRE}}</option>
                    </select>
                    <div v-if="proyectos.length === 0" class="alert alert-secondary poppins-regular" role="alert">
                        No se encontraron proyectos
                    </div>
                </div>
                <div v-show="loanding" class="col-12 text-center">
                    <div class="spinner-border text-warning mb-3" style="width: 3rem; height: 3rem;" role="status">
                        <span class="sr-only span-regular-num">Loading...</span>
                    </div>
                </div>
                <div v-show="!loanding" class="col-12 ga-general-content-table">
                    <div class="ga-content1-table-title">
                        <div class="ga-content2-table-title">
                            <h3 class="poppins-medium ga-table-title">Archivos</h3>
                        </div>
                    </div>
                    <table id="datatable-archivos" class="table table-striped table-bordered display no-wrap poppins-regular ga-table-custom" style="width:100%">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Proyecto</th>
                                <th>Título</th>
                                <th>Usuario</th>
                                <th>Archivo</th>
                                <th>Descripcion</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </section>
    </div>
</section>

<!--====== EXPLORE PART ENDS ======-->