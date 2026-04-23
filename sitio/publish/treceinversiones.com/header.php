<?php
    //var_dump($_SESSION);
?>  
    <!--====== HEADER PART START ======-->
    <script src="https://kit.fontawesome.com/f356421e01.js" crossorigin="anonymous"></script>
    <header class="header-area h-100" style="background: #B79F5B;">
        <div class="main-header text-white shadow" style="position: absolute; top:0;"> 
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 p-0 m-0" style="background: #b0984a;">
                        <div class="main-header-item">
                            <div class="d-flex justify-content-between align-items-center" style="background: #b0984a;">

                                <div class="pl-30" style="background: #b0984a;">
                                    <a href="<?=$ref_rel?>inicio"><img class="logo-t" src="<?=$ref_rel;?>assets/images/logo blanco.png" alt="logo"></a>
                                </div>

                                <div class="header-menu d-none d-lg-block">
                                    <ul id="ul-header-page">
                                        <li class="hide-on-sesion">
                                            <a class="active poppins-semi-bold" href="<?=$ref_rel?>inicio" style="color: white;">Inicio</a>
                                        </li>
                                        <li class="hide-on-sesion">
                                            <a class="poppins-semi-bold" style="color: white;">Conoce más</a>
                                            <ul class="sub-menu">
                                                <li class="nav-bar"><a href="<?php echo $ref_rel; ?>nuestro-equipo">Nuestro equipo</a></li>
                                                <li class="nav-bar"><a href="<?php echo $ref_rel; ?>como-seleccionamos">Cómo seleccionamos</a></li>
                                                <li class="nav-bar"><a href="<?php echo $ref_rel; ?>como-invertir">Cómo invertir</a></li>
                                                <li class="nav-bar"><a href="<?php echo $ref_rel; ?>glosario-de-terminos">Glosario de términos</a></li>
                                                <li class="nav-bar"><a href="<?php echo $ref_rel; ?>oportunidades">Oportunidades</a></li>
                                                <li class="nav-bar"><a href="<?php echo $ref_rel; ?>seguridad-y-confianza">Seguridad y confianza</a></li>
                                            </ul>
                                        </li>
                                        <!-- LA SECCION DE NOTICIAS -->
                                        <li class="hide-on-sesion" style="display:none;">
                                            <a href="<?php echo $ref_rel; ?>noticiasN">Noticias</a>
                                        </li>
                                        <li class="hide-on-sesion">
                                            <a class="poppins-semi-bold" href="<?php echo $ref_rel; ?>calcula-tu-retorno" style="color: white;">Calcula tu retorno </a>
                                        </li>
                                        <li class="hide-on-sesion">
                                            <a class="poppins-semi-bold" href="<?php echo $ref_rel; ?>oportunidades" style="color: white;">Oportunidades</a>
                                        </li>
                                        <?php
                                            $opts = [
                                                    "http" => [
                                                    "method" => "GET",
                                                    "header" => 
                                                    "token: ".$token." \r\n"
                                                    ]
                                                ];  
                                            $context = stream_context_create($opts);
                                            $reponse = file_get_contents($global_apiserver.'/public/crowfounding/proyectos_by_user/?user='.$logged_inversionista["ID"], false, $context);
                                            $proyectos_navbar = json_decode($reponse, true)["data"];
                                            //var_dump($proyectos[0]["NOMBRE"]);
                                            if(count($proyectos_navbar) > 0 && !$_SESSION["proyecto_sesion"]) {
                                                echo '<script type="text/javascript"> window.location.replace("./?view=proyectos-user&new_proyecto=todos");</script>';
                                            }
                                        ?>
                                        <li id="proyectos-sesion" class="menu-item-has-children active sesion">
                                            <a  class="active ml-0 poppins-semi-boldr">
                                                <?= $_SESSION["proyecto_sesion"]->NOMBRE ?>
                                                <!-- <i class="fa fa-angle-double-down"></i> -->
                                            </a>
                                            <ul class="sub-menu poppins-regular">
                                                <?php if(count($proyectos_navbar) > 0): ?>
                                                    <?php 
                                                        $params = http_build_query(array_merge($_GET, array('new_proyecto'=>'todos')));
                                                    ?>
                                                    <li class="sesion"><a href="./?<?= $params ?>" <?= $_SESSION["proyecto_sesion"]->ID == 'todos' ? 'style="background-color: #1b1f2e; color: #fff;"' : '' ?> >Todos los proyectos</a></li>
                                                <?php endif; ?>
                                                <?php foreach($proyectos_navbar as $key => $p): ?>
                                                    <?php 
                                                        $params = http_build_query(array_merge($_GET, array('new_proyecto'=>$p['ID_PROYECTO'])));
                                                    ?>
                                                    <li class="sesion"><a href="./?<?= $params ?>" <?= $_SESSION["proyecto_sesion"]->ID == $p['ID_PROYECTO'] ? 'style="background-color: #1b1f2e; color: #fff;"' : '' ?> ><?= $p['NOMBRE'] ?></a></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                                <div class="d-flex w-25" style="height: 100%;">
                                    <?php if ($logged_inversionista): ?>
                                    <div class="d-none d-sm-block w-100 text-center py-5" style="background:#a48532; height:100%; ">
                                        <a class="poppins-semi-bold" href="<?= $ref_rel ?>proyectos-user&email=<?= $logged_inversionista["NOMBRE"] ?>" style="color: white;"><i class="fa-solid fa-user"></i> <?= $logged_inversionista["NOMBRE"] ?></a>
                                    </div>
                                    <div class="d-none d-sm-block w-100 text-center py-5" style="background: #fff;">
                                        <a class="poppins-semi-bold" href="<?= $ref_rel ?>login?logout=true" style="color: black;">Cerrar Sesión</a>
                                    </div>
                                    <?php else: ?>
                                    <div class="d-none d-sm-block w-100 text-center py-5" style="background:#a48532; height:100%; ">

                                        <a class="poppins-semi-bold" href="<?php echo $ref_rel; ?>login" style="color: white;"><i class="fa-solid fa-user"></i>¡Hola, inicia sesión!</a>
                                    </div>
                                    <div class="d-none d-sm-block w-100 text-center py-5" style="background: #fff;">
                                        <a class="poppins-semi-bold" href="<?php echo $ref_rel; ?>formulario" style="color: black;"><i class="fa-solid fa-user-plus"></i>¡Regístrate!</a>

                                    </div>
                                    <?php endif; ?>
                                </div>  
                                <div class="toggle-btn canvas_open d-lg-none d-flex align-items-center">
                                    <i class="fa fa-bars"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

    <!--====== HEADER PART ENDS ======-->
    <style type="text/css">
        @media handheld, only screen and (max-width: 767px) {
.list{
display:none;
}
.main-header{
    top:50px;
}
}
     .logo-t {
        width: 250px;
    }
    .toggle-btn{
        height: 50px;
        width:  15%;
    }
</style>