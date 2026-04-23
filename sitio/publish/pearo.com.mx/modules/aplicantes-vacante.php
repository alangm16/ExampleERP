<?php
$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$_SESSION["token"]." \r\n"
    ]
];
session_start();
$id_vacante = strval($_REQUEST["id_vacante"]);
$filtro_nombre= "";
if (isset($_REQUEST["filtro"])) {
  $filtro_nombre = $_REQUEST["filtro"];
}
$filtro_correo= "";
if (isset($_REQUEST["filtro2"])) {
  $filtro_correo = $_REQUEST["filtro2"];
}
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver.'/public/pearo/aplicantes/vacante/?id_vacante='.$id_vacante.'&nombre='.$filtro_nombre.'&correo='.$filtro_correo, false, $context);
$informacion = json_decode($response);
$cant = $informacion->empleados;
$info = json_decode($response)->info;
$docs = json_decode($response)->documentos;

?>
<script type="text/javascript">  
  <?php 
  echo "var global_public_repo ='" . $global_public_repo . "'; ";
  ?>
</script>
<div class="col-xl-8 order-xl-2">
    <div class="main-content" id="vue-content" v-cloak>
        <div class="card dashboard-area-tabs p-relative o-hidden mb-0">
            <form class="pt-5">
                <div class="container-fluid">
                    <div class="row align-items-center justify-content-center text-center">
                        <div class="col-md-4 col-12">
                            <h1>{{vacante}} </h1><br>
                            Descripción: <br>
                            <h3>{{desc_vacante}}</h3> <br>
                                <strong class="card-title">Cantidad de aplicantes: </strong>
                                <span>
                                    <?php echo count($cant) ?>
                                </span>
                        </div>
                    </div>
                    <?php if (count($cant)>0):?>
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
                    <?php endif;?>
                </div>
            </form>
            <?php if (count($cant)>0):?>
            <div class="tab-pane active text-70" id="tab2" role="tabpanel">
                <div class="table-auto table-responsive" data-toggle="lists">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th><a class="sort">ID</a></th>
                                <th><a class="sort">Nombre</a></th>
                                <th><a class="sort">Correo</a></th>
                                <th><a class="sort">Dirección</a></th>
                                <th><a class="sort">País</a></th>
                                <th><a class="sort">CP</a></th>
                                <th><a class="sort">CV</a></th>
                            </tr>
                        </thead>
                        <tbody class="list" id="clients">
                            <?php for($i = 0; $i < count($cant); $i++): $id_emp = strval($cant[$i])?>  
                            <tr>
                                <td>
                                    <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                        <div class="media-body">
                                            <div class="d-flex flex-column">
                                                <span><?=$info->$id_emp[0]->ID?></span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                        <div class="media-body">
                                            <div class="d-flex flex-column">
                                                <span><?=$info->$id_emp[0]->NOMBRE?></span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                        <div class="media-body">
                                            <div class="d-flex flex-column">
                                                <span><?=$info->$id_emp[0]->EMAIL?></span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                        <div class="media-body">
                                            <div class="d-flex flex-column">
                                                <span><?=$info->$id_emp[0]->DIRECCION?></span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                        <div class="media-body">
                                            <div class="d-flex flex-column">
                                                <span><?=$info->$id_emp[0]->PAIS?></span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                        <div class="media-body">
                                            <div class="d-flex flex-column">
                                                <?php if($docs->$id_emp[0]->ARCHIVO != ""): $id_arch=$docs->$id_emp[0]->ID ?>
                                                    <a v-on:click="verArchivo('<?=$info->$id_emp[0]->ID?>', 0)" ><span class="fa fa-file-download"></span></a>
                                                <?php endif?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                        <div class="media-body">
                                            <div class="d-flex flex-column">
                                            <?php if($docs->$id_emp[1]->ARCHIVO != ""):?>
                                                <a v-on:click="verArchivo('<?=$info->$id_emp[0]->ID?>', 1)" ><span class="fa fa-file-download"></span></a>
                                                <?php endif?>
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
            <?php endif ?>
            <br>
        </div><!--card dashboard-->
    </div><!--main content-->
</div>
<?= $_REQUEST['id_vacante'] ? '<script>var id_vacante = '.$_REQUEST['id_vacante'].'</script>' : '<script>var id_vacante = null </script>'?>