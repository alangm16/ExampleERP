<?php 
$opts = [
    "http" => [
        "method" => "GET",
        "header" => 
            "token: ".$_SESSION["token"]." \r\n"
    ]
];
session_start();
$valor = $_SESSION["ID"];
$context = stream_context_create($opts);
$id_cliente = file_get_contents($global_apiserver.'/public/pearo/id_empleado/?id_usuario_publico='.$valor, false, $context);
$id_cliente_res = json_decode($id_cliente);
$id_cliente = $id_cliente_res;
//OBTIENE EL ID DE LA EMPRESA
$id_empresa = file_get_contents($global_apiserver.'/public/pearo/id_empresa/?id_cliente='.$id_cliente, false, $context);
$respuesta = json_decode($id_empresa);
$id_empresa = $respuesta;
//OBTIENE LOS PERMISOS
$permisos = $_SESSION["permisos"];
$vacantes = json_decode(file_get_contents($global_apiserver.'/public/pearo/obtener_vacantes/', false, $context));
//crea una url para generar el link
$host= $_SERVER["HTTP_HOST"];
$url= $_SERVER["REQUEST_URI"];
//var_dump("https://" . $host . $url);
$url = explode("/", $url);
array_pop($url);
$newurl = '';
for ($i=0; $i < count($url) ; $i++) { 
  $newurl .= $url[$i]."/";
}
$newurl = "https://" . $host .$newurl;
?>

<div class="col-xl-8 order-xl-2">
    <div class="main-content" id="vue-content-t" v-cloak>
        <div class="card bg-secondary shadow">
            <?php if ($permisos == "cliente"): ?>
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-xl-12">
                        <div class="d-flex justify-content-center">
                            <h3 class="mb-0">VACANTES PUBLICADAS</h3>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-primary"v-on:click="redirect">AGREGAR</button>
                        </div>
                        <div class="modal fade" id="modal-agregar-vacante" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title" id="exampleModalLabel">Agrega una nueva vacante</h1>
                                    </div>
                                    <div class="modal-body">
                                        <form>
                                            <div class="mb-3">
                                                <label for="input-titulo" class="col-form-label">Titulo:</label>
                                                <input type="text" class="form-control" id="input-titulo" v-model="titulo" />
                                            </div>
                                            <div class="mb-3">
                                                <label for="input-desc" class="col-form-label">Descripción:</label>
                                                <input type="text" class="form-control" id="input-desc" v-model="descripcion" />
                                            </div>
                                            <div class="mb-3">
                                                <label for="input-requisitos" class="col-form-label">Requisitos:</label>
                                                <input type="text" class="form-control" id="input-requisitos" v-model="requisitos" />
                                            </div>
                                        </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" id="btn-close-modal">Cerrar</button>
                                        <button type="button" class="btn btn-primary" v-on:click="guardar_vacante">Agregar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card dashboard-area-tabs p-relative o-hidden mb-0">
            <?php if (count($vacantes)>0):?>
            <div class="card-body tab-content">
                <div class="tab-pane active text-70" id="tab1" role="tabpanel">
                    <div class="table-auto" data-toggle="lists">
                        <table class="table table-striped table-hover table-responsive">
                            <thead>
                                <tr>
                                    <th><a class="sort">Título</a></th>
                                    <th><a class="sort">Fecha de creación</a></th>
                                    <th><a class="sort">Número de candidatos</a></th>
                                    <th><a class="sort">Estatus</a></th>
                                    <th><a class="sort">Link</a></th>
                                </tr>
                            </thead>
                            <tbody class="list" id="clients">
                                <?php
                                for ($i=0; $i < count($vacantes); $i++): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span> <a href='<?php echo "./aplicantes-vacante&id_vancante=".$vacantes[$i]->ID?>'><?=$vacantes[$i]->TITULO?> </a></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span><?=$vacantes[$i]->FECHA_CREACION?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span><?=$vacantes[$i]->NUM_CANDIDATOS?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span><?=$vacantes[$i]->STATUS?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                           <span style="max-width: 22vw;"> <a target="_blank" href='<?=$newurl?>solicitud-vacante&vacante=<?=$vacantes[$i]->PERMALINK?>'><?=$newurl?>solicitud-vacante&vacante=<?=$vacantes[$i]->PERMALINK?> </a></span>
                                        </div>
                                    </td>
                                </tr>
                                <?php endfor ?>
                                <hr class="my-4" />
                            </tbody>
                        </table>
                    </div>
                </div>
                <br />
                <?php else: ?>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; No existen vacantes
                <br />
                <br />
                <?php endif?>
            </div>
            <!--card body tab-content-->
        </div>
        <!--card dashboard-->
        <?php else: ?>
        <h1>No tienes permiso para esta sección</h1>
        <?php endif ?>
    </div>
</div>