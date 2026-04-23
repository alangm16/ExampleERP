<?php
session_start();
$id_empresa = $empresa->ID;
$filtro_nombre= "";
if (isset($_REQUEST["filtro"])) {
  $filtro_nombre = $_REQUEST["filtro"];
}
$filtro_correo= "";
if (isset($_REQUEST["filtro2"])) {
  $filtro_correo = $_REQUEST["filtro2"];
}

$data = array('filter_tab'=>"todos",
              'filter_name'=>$filtro_nombre,
              'filter_email'=>$filtro_correo,
              'e'=>$id_empresa);
$reponse = file_get_contents($global_apiserver.'/public/pearo/empleados/filtrado/?'.http_build_query($data), false, $context);
$empleados_todos = json_decode($reponse)->data;

$data = array('filter_tab'=>"activos",
              'filter_name'=>$filtro_nombre,
              'filter_email'=>$filtro_correo,
              'e'=>$id_empresa);
$reponse2 = file_get_contents($global_apiserver.'/public/pearo/empleados/filtrado/?'.http_build_query($data), false, $context);
$empleados_activos = json_decode($reponse2)->data;

$data = array('filter_tab'=>"inactivos",
              'filter_name'=>$filtro_nombre,
              'filter_email'=>$filtro_correo,
              'e'=>$id_empresa);
$reponse3 = file_get_contents($global_apiserver.'/public/pearo/empleados/filtrado/?'.http_build_query($data), false, $context);
$empleados_inactivos = json_decode($reponse3)->data;

?>
<div class="col-xl-8 order-xl-2">
    <div class="main-content" id="vue-content" v-cloak>
        <div class="card dashboard-area-tabs p-relative o-hidden mb-0">
            <form class="pt-5">
                <div class="container-fluid">
                    <div class="row align-items-center justify-content-center text-center">
                        <div class="col-md-4 col-12">
                            <a href="#tab1">
                                <span><strong class="card-title">Todos</strong></span>
                                <span>
                                    Total:
                                    <?php echo count($empleados_todos) ?>
                                </span>
                            </a>
                        </div>
                        <div class="col-md-4 col-12">
                            <a href="#tab2">
                                <strong class="card-title">Activos</strong>
                                <span>
                                    Total:
                                    <?php echo count($empleados_activos) ?>
                                </span>
                            </a>
                        </div>
                        <div class="col-md-4 col-12">
                            <a href="#tab3">
                                <strong class="card-title">Inactivos</strong>
                                <span>
                                    Total:
                                    <?php echo count($empleados_inactivos) ?>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="row justify-content-end align-items-center text-center pt-3">
                        <div class="col-md-4 col-sm-12">
                            <input type="text" id="input-nombre" class="form-control form-control-alternative" v-model="filtro" placeholder="Clic en botón para filtrar" />
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <a @click="filtrar" class="btn btn-sm btn-primary py-3">
                                <span class="flex d-flex flex-column">
                                    <label class="form-control-label" style="color: #fff; margin: 0px !important;" for="input-nombre">Filtrar por nombre</label>
                                </span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-12">
                            <a @click="filtrar2" class="btn btn-sm btn-primary py-3">
                                <span class="flex d-flex flex-column">
                                    <label class="form-control-label" style="color: #fff; margin: 0px !important;" for="input-nombre">Filtrar por correo</label>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
            <?php if (count($empleados_todos)>0):?>
            <div class="card-body tab-content">
                <div class="tab-pane active text-70" id="tab1" role="tabpanel">
                    <div class="table-auto table-responsive" data-toggle="lists">
                        <h3 class="text-center">Todos</h3>
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th><a class="sort">ID</a></th>
                                    <th><a class="sort">Nombre</a></th>
                                    <th><a class="sort">Permisos</a></th>
                                    <th><a class="sort">Área</a></th>
                                    <th><a class="sort">Jefe directo</a></th>
                                    <th><a class="sort">País</a></th>
                                    <th><a class="sort">Dirección</a></th>
                                    <th><a class="sort"></a></th>
                                </tr>
                            </thead>
                            <tbody class="list" id="clients">
                                <?php for ($i=0; $i < count($empleados_todos); $i++): ?>
                                <tr>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_todos[$i]->ID?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <a style="color: #000;" href="./perfilEmpleado&id_empleado=<?=$empleados_todos[$i]->ID?>">
                                                    <div class="d-flex flex-column">
                                                        <span><?=$empleados_todos[$i]->NOMBRE?></span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_todos[$i]->PERMISOS?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="col-2">
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_todos[$i]->AREA?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <a style="color: #000;" href="./perfilEmpleado&id_empleado2=<?=$empleados_todos[$i]->JEFE_DIRECTO_ID?>&id_empleado=<?=$id_empleado?>">
                                                    <div class="d-flex flex-column">
                                                        <span><?=$empleados_todos[$i]->JEFE_DIRECTO?></span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_todos[$i]->PAIS?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_todos[$i]->DIRECCION?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <a class="btn btn-sm btn-primary" href="./background-check-empleado&id_empleado2=<?=$empleados_todos[$i]->JEFE_DIRECTO_ID?>&id_empleado=<?=$id_empleado?>&idBack=<?=$empleados_todos[$i]->ID?>">Background Check</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br />
                <?php endif ?>
                <hr class="my-4" />
                <br />
                <?php if (count($empleados_activos)>0):?>
                <div class="tab-pane text-70" id="tab2" role="tabpanel">
                    <div class="table-auto table-responsive" data-toggle="lists">
                        <h3 class="text-center">Activos</h3>
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th><a class="sort">ID</a></th>
                                    <th><a class="sort">Nombre</a></th>
                                    <th><a class="sort">Permisos</a></th>
                                    <th><a class="sort">Área</a></th>
                                    <th><a class="sort">Jefe directo</a></th>
                                    <th><a class="sort">País</a></th>
                                    <th><a class="sort">Dirección</a></th>
                                    <th><a class="sort"></a></th>
                                </tr>
                            </thead>
                            <tbody class="list" id="clients">
                                <?php for ($i=0; $i < count($empleados_activos); $i++): ?>
                                <tr>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_activos[$i]->ID?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <a style="color: #000;" href="./perfilEmpleado&id_empleado2=<?=$empleados_activos[$i]->ID?>&id_empleado=<?=$id_empleado?>">
                                                    <div class="d-flex flex-column">
                                                        <span><?=$empleados_activos[$i]->NOMBRE?></span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_activos[$i]->PERMISOS?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_activos[$i]->AREA?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <a style="color: #000;" href="./perfilEmpleado&id_empleado2=<?=$empleados_activos[$i]->JEFE_DIRECTO_ID?>&id_empleado=<?=$id_empleado?>">
                                                    <div class="d-flex flex-column">
                                                        <span><?=$empleados_activos[$i]->JEFE_DIRECTO?></span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_activos[$i]->PAIS?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_activos[$i]->DIRECCION?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                <a class="btn btn-sm btn-primary" href="./background-check-empleado&id_empleado2=<?=$empleados_todos[$i]->JEFE_DIRECTO_ID?>&id_empleado=<?=$id_empleado?>&idBack=<?=$empleados_activos[$i]->ID?>">Background Check</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endfor ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br />
                <?php endif ?>
                <hr class="my-4" />
                <br />
                <?php if (count($empleados_inactivos)>0):?>
                <div class="tab-pane text-70" id="tab3" role="tabpanel">
                    <div class="table-auto table-responsive" data-toggle="lists">
                        <!--<div class="alert alert-primary text-center" role="alert">
                              Inactivos
                            </div>-->
                        <h3 class="text-center">Inactivos</h3>
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th><a class="sort">ID</a></th>
                                    <th><a class="sort">Nombre</a></th>
                                    <th><a class="sort">Permisos</a></th>
                                    <th><a class="sort">Área</a></th>
                                    <th><a class="sort">Jefe directo</a></th>
                                    <th><a class="sort">País</a></th>
                                    <th><a class="sort">Dirección</a></th>
                                    <th><a class="sort"></a></th>
                                </tr>
                            </thead>
                            <tbody class="list" id="clients">
                                <?php for ($i=0; $i < count($empleados_inactivos); $i++): ?>
                                <tr>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_inactivos[$i]->ID?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <a style="color: #000;" href="./perfilEmpleado&id_empleado2=<?=$empleados_inactivos[$i]->ID?>&id_empleado=<?=$id_empleado?>">
                                                    <div class="d-flex flex-column">
                                                        <span><?=$empleados_inactivos[$i]->NOMBRE?></span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_inactivos[$i]->PERMISOS?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_inactivos[$i]->AREA?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <a style="color: #000;" href="./perfilEmpleado&id_empleado2=<?=$empleados_inactivos[$i]->JEFE_DIRECTO_ID?>&id_empleado=<?=$id_empleado?>">
                                                    <div class="d-flex flex-column">
                                                        <span><?=$empleados_inactivos[$i]->JEFE_DIRECTO?></span>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_inactivos[$i]->PAIS?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                    <span><?=$empleados_inactivos[$i]->DIRECCION?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="media align-items-center">
                                            <div class="media-body">
                                                <div class="d-flex flex-column">
                                                <a class="btn btn-sm btn-primary" href="./background-check-empleado&id_empleado2=<?=$empleados_todos[$i]->JEFE_DIRECTO_ID?>&id_empleado=<?=$id_empleado?>&idBack=<?=$empleados_inactivos[$i]->ID?>">Background Check</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endfor ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br />
                <br />
                <?php endif ?>
            </div>
            <!--card body tab-content-->
        </div>
        <!--card dashboard-->
    </div>
</div>
<?= $_REQUEST['id_tab'] ? '<script>var id_tab = '.$_REQUEST['id_tab'].'</script>' : '<script>var id_tab = null </script>'?>
<?= $_REQUEST['id_empresa'] ? '<script>var id_empresa = '.$_REQUEST['id_empresa'].'</script>' : '<script>var id_empresa = null </script>'?>