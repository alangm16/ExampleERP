<?php 
    $permisos=$_SESSION['permisos'];
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$_SESSION["token"]." \r\n"
        ]
    ];
    $valor = $_SESSION["ID"];
    $context = stream_context_create($opts);
    $id_cliente = json_decode(file_get_contents($global_apiserver.'/public/pearo/id_empleado/?id_usuario_publico='.$valor, false, $context));
    //obtener empresa
    $empresa = json_decode(file_get_contents($global_apiserver.'/public/pearo/empresa_empleado/?id='.$id_cliente, false, $context));
    $empresa = $empresa->data[0];
    //obtener servicios
    $servicios = json_decode(file_get_contents($global_apiserver.'/public/pearo/obtener_servicios_empresa/?id_empresa='.$empresa->ID, false, $context));
?>
<div class="main-content">
    <!-- Top navbar -->
    <nav class="navbar navbar-top navbar-expand-md navbar-dark" id="navbar-main">
        <div class="container-fluid">
            <!-- Brand -->
            <h1 class="display-2 text-white"></h1>
            <!-- User -->
            <ul class="navbar-nav align-items-center d-none d-md-flex">
                <li class="nav-item dropdown"></li>
            </ul>
        </div>
    </nav>
    <!-- Header -->
    <div class="header pb-8 pt-5 pt-lg-8 d-flex align-items-center" style="max-height: 600px; background-color: #996af6; background-size: cover; background-position: center top;">
        <!-- Mask -->
        <span class="mask bg-gradient-default opacity-8"></span>
        <!-- Header container -->
    </div>
    <!-- Page content -->
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-4 order-xl-1 mb-5 mb-xl-0">
                <div class="card card-profile shadow">
                    <div class="row justify-content-center">
                        <div class="col-lg-3 order-lg-2">
                            <div class="card-profile-image">
                                <a href="#">
                                    <img class="rounded-circle" src="<?=$global_public_repo.'/'.$empleado->FOTO?>" />
                                </a>
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                    <div class="card-body pt-0 pt-md-4">
                        <div class="row">
                            <div class="col">
                                <div class="card-profile-stats d-flex justify-content-center mt-md-5">
                                    <div>
                                        <span class="heading"></span>
                                        <span class="description" style="text-transform: uppercase;"><?=$empleado->PERMISOS?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Info empleado -->
                        <div class="text-center">
                            <h3 style="text-transform: capitalize;"><?=$empleado->NOMBRE?></h3>
                            <div>
                                <p style="text-transform: capitalize;"><?= $empleado->PUESTO ?></p>
                            </div>
                            <div>
                                <p style="text-transform: capitalize;"><?= $empleado->AREA ?></p>
                            </div>
                            <p>
                                <span class="mr-2"><b>Empresa:</b></span><?=$empresa->NOMBRE?>
                            </p>
                        </div>
                        <hr class="my-4" />
                        <!-- info opciones -->
                        <div class="text-center">
                            <h3 style="text-transform: uppercase;">opciones</h3>
                            <ul class="text-left">
                                <li class="margen">
                                    <i class="icon-color fa-solid fa-house"></i><span class="ml-4"><a href="<?php echo $ref_rel; ?>perfilEmpleado&id_empleado=<?php echo $id_cliente?>">Mi perfil</a></span>
                                </li>
                                <?php if($permisos == "cliente"): ?>
                                <li class="margen">
                                    <i class="icon-color fa-solid fa-building"></i><span class="ml-4"><a href="<?php echo $ref_rel; ?>perfilEmpresa&id_empleado=<?php echo $id_cliente?>">Perfil de la empresa</a></span>
                                </li>
                                <?php endif ?>

                                <li class="margen">
                                    <i class="icon-color fa-solid fa-briefcase"></i><span class="ml-4"><a href="#">Portafolio</a></span>
                                </li>
                                <li class="margen">
                                    <i class="icon-color fa-solid fa-people-group"></i><span class="ml-4"><a href="#">Equipo</a></span>
                                </li>
                                <li class="margen">
                                    <i class="icon-color fa-solid fa-address-card"></i><span class="ml-4"><a href="#">Contacto</a></span>
                                </li>
                                <?php foreach ($servicios->data as $servicio): ?><!--start-->
                                <?php if($permisos == "cliente" && $servicio->NOMBRE == "Employees list"): ?>
                                    <li class="margen">
                                        <i class="icon-color fa-solid fa-clipboard-list"></i>
                                        <span class="ml-4">
                                            <a href="<?php echo $ref_rel; ?>employeeList&id_empleado=<?php echo $id_cliente?>"><?=$servicio->NOMBRE?></a>
                                        </span>
                                    </li>
                                <?php endif ?>
                                <?php if($permisos == "cliente" && $servicio->NOMBRE == "Background check"): ?>
                                    <li class="margen">
                                        <i class="icon-color fa-solid fa-user-check"></i>
                                        <span class="ml-4">
                                            <a href="#"><?=$servicio->NOMBRE?></a>
                                        </span>
                                    </li>
                                <?php endif ?>
                                <?php if($servicio->NOMBRE == "New Employees"): ?>
                                    <li class="margen">
                                        <i class="icon-color fa-solid fa-user-plus"></i>
                                        <span class="ml-4">
                                            <a href="#"><?=$servicio->NOMBRE?></a>
                                        </span>
                                    </li>
                                <?php endif ?>
                                <?php if($servicio->NOMBRE == "Recruitment"): ?>
                                    <li class="margen">
                                        <i class="icon-color fa-solid fa-users"></i>
                                        <span class="ml-4">
                                            <a href="<?=$ref_rel?>vacante-list&id_empleado=<?=$id_cliente?>"><?=$servicio->NOMBRE?></a>
                                        </span>
                                    </li>
                                <?php endif ?>
                                <?php if($servicio->NOMBRE == "Offboarding"): ?>
                                    <li class="margen">
                                        <i class="icon-color fa-solid fa-user-minus"></i>
                                        <span class="ml-4">
                                            <a href="#"><?=$servicio->NOMBRE?></a>
                                        </span>
                                    </li>
                                <?php endif ?>
                                <?php if($servicio->NOMBRE == "Onboarding"): ?>
                                    <li class="margen">
                                        <i class="icon-color fa-solid fa-plane-departure"></i>
                                        <span class="ml-4">
                                            <a href="#"><?=$servicio->NOMBRE?></a>
                                        </span>
                                    </li>
                                <?php endif ?>
                                <?php if($servicio->NOMBRE == "Payroll."): ?>
                                    <li class="margen">
                                        <i class="icon-color fa-solid fa-money-bill-wave"></i>
                                        <span class="ml-4">
                                            <a href="#"><?=$servicio->NOMBRE?></a>
                                        </span>
                                    </li>
                                <?php endif ?>
                                <?php if($servicio->NOMBRE == "Files"): ?>
                                    <li class="margen">
                                        <i class="icon-color fa-solid fa-file-alt"></i>
                                        <span class="ml-4">
                                            <a href="#"><?=$servicio->NOMBRE?></a>
                                        </span>
                                    </li>
                                <?php endif ?>
                                <?php if($servicio->NOMBRE == "Calendario."): ?>
                                    <li class="margen">
                                        <i class="icon-color fa-solid fa-calendar-alt"></i>
                                        <span class="ml-4">
                                            <a href="#"><?=$servicio->NOMBRE?></a>
                                        </span>
                                    </li>
                                <?php endif?>
                                <?php if($servicio->NOMBRE !== "Calendario." && $servicio->NOMBRE !== "Files" && $servicio->NOMBRE !== "Payroll." && $servicio->NOMBRE !== "Onboarding"
                          && $servicio->NOMBRE !== "Offboarding" && $servicio->NOMBRE !== "Recruitment" && $servicio->NOMBRE !== "Background check"
                          && $servicio->NOMBRE !== "New Employees" && $servicio->NOMBRE !== "Employees list"):?>
                                <li class="margen">
                                    <i class="icon-color fa-solid fa-question"></i><span class="ml-4"><a href="#"><?=$servicio->NOMBRE?></a></span>
                                </li>
                                <?php endif ?>
                                <?php endforeach ?><!-- end -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                if ($_REQUEST["view"] == "") {
                    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
                }
                else if (file_exists("modules/".$_REQUEST["view"].".php")){
                    include "modules/".$_REQUEST["view"].".php";
                } else {
                    echo '<script type="text/javascript">window.location.replace("./inicio");</script>';    
                }
            ?>
        </div>
        <?php
        $array_vistas_solicitud=["perfilEmpleado","perfilEmpresa"];
        ?>
        <?php if($id_emp2 == "" && $permisos == "cliente" && in_array($_REQUEST["view"], $array_vistas_solicitud)): ?>
            <div class="main-content" id="main-content-slide" v-cloak>
                <div class="max-w-md mb-8 mx-auto">
                    <h2 class="mt-2 text-4xl font-bold font-heading wow animate__animatedanimated animate__fadeInUp" data-wow-delay=".s">Solicitud de servicio</h2>
                </div>
                <label class="w-full mb-5 p-4 text-lg font-semibold" for="selectServicio">Selecciona el servicio que deseas contratar</label>
                <!-- <div class="mt-4 wow animate__animatedanimated animate__fadeInUp text-justify" data-wow-delay=".3s" v-for="servicio in servicios">
                          <label class="text-lg"><input class="mr-3 p-4 text-base font-semibold leading-none bg-blueGray-50 rounded outline-none" type="checkbox" name="selectServicio">{{servicio.NOMBRE}}</label>
                      </div> -->
                <div class="flex flex-wrap -mx-3 mb-6">
                    <div class="w-full md:w-1/2 lg:w-1/2 px-3 mb-6" v-for="servicio in serviciosContratar">
                        <div class="border border-gray-100 pt-8 px-6 pb-6 bg-white text-center rounded shadow hover:shadow-lg hover-up-2 transition duration-500 wow animate__animated animate__fadeInUp" data-wow-delay=".5s">
                            <label class="text-lg">
                                <input class="mr-3 p-4 text-base font-semibold leading-none bg-blueGray-50 rounded outline-none" type="checkbox" name="selectServicio" :value="servicio.NOMBRE" v-model="serviciosSelect" />{{servicio.NOMBRE}}
                            </label>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col justify-between items-center wow animate__animatedanimated animate__fadeInUp" data-wow-delay=".3s">
                    <button class="bg-button py-4 px-8 text-sm text-white font-semibold leading-none rounded" type="button" @click="enviarSolicitud()">Enviar solicitud</button>
                </div>
            </div>
        <?php endif?>
    </div>
</div>
<?= $_REQUEST['id_empleado'] && !empty($_REQUEST['id_empleado']) ? '<script>var id_empleado = '.$_REQUEST['id_empleado'].'</script>' : '<script>var id_empleado = "" </script>'?>
<?= $_REQUEST['id_empleado2'] && !empty($_REQUEST['id_empleado2']) ? '<script>var id_empleado2 = '.$_REQUEST['id_empleado2'].'</script>' : '<script>var id_empleado2 = "" </script>'?>
<?php if (file_exists("modules/".$_REQUEST["view"].".js")): ?>

        <script type="text/javascript" src="<?=$ref_rel;?>modules/<?=$_REQUEST["view"]?>.js"></script>
   
<?php endif ?>
 <script type="text/javascript" src="slide-bar.js"></script>
