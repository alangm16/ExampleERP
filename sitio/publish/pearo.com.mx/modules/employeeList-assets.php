<?php
$reponse = file_get_contents($global_apiserver.'/public/pearo/activos_asignados/?id='.$id_empleado, false, $context);
$activos_asignados = json_decode($reponse)->data;

?>
<div class="col-xl-8 order-xl-2">
    <div class="main-content" id="vue-content" v-cloak>
        <!--begin::Toolbar-->
        <div class="text-white">
            <ul class="nav nav-tabs nav-bolder nav-tabs-line nav-tabs-line-3x">
                <!--begin::Item-->
                <li v-if="id_empleado2 !== ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>perfilEmpleado&id_empleado=<?php echo $id_empleado?>&id_empleado2=<?php echo($_REQUEST['id_empleado2'])?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Información</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 === ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>perfilEmpleado&id_empleado=<?php echo $id_empleado?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Información</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 !== ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>employeeList-docs&id_empleado=<?php echo $id_empleado?>&id_empleado2=<?php echo($_REQUEST['id_empleado2'])?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Documentos</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 === ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>employeeList-docs&id_empleado=<?php echo $id_empleado?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Documentos</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li class="nav-item mr-3">
                    <a class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Activos</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 !== ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>estatus-solicitud&id_empleado=<?php echo $id_empleado?>&id_empleado2=<?php echo($_REQUEST['id_empleado2'])?>" class="nav-link">
                        <span class="nav-icon">
                        <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Solicitudes</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 === ''" class="nav-item mr-3">
                    <a :href="'<?php echo $ref_rel; ?>estatus-solicitud&id_empresa='+id_empresa+'&id_empleado=<?php echo $id_empleado ?>'" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Solicitudes</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li class="nav-item mr-3" v-show="nothire == false">
                    <a :href="'<?php echo $ref_rel; ?>hirepacket&id_empresa='+id_empresa+'&id_empleado=<?php echo $id_empleado ?>'" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Mensaje de bienvenida</span>
                    </a>
                </li>
                <!--end::Item-->
            </ul>
        </div>
        <!--end::Toolbar-->
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div v-if="id_empleado2 !== ''" class="col-8">
                        <h3 class="mb-0">Activos asignados de {{empleado2.NOMBRE}}</h3>
                    </div>
                    <div v-if="id_empleado2 === ''" class="col-8">
                        <h3 class="mb-0">Activos asignados de {{empleado.NOMBRE}}</h3>
                    </div>
                    <?php if ($permisos == "administrador"): ?>

                    <div v-if="id_empleado2 === ''" class="col-3 text-right">
                        <a class="btn btn-sm btn-primary py-3" href="#" @click.prevent="asignarActivo(id_empleado)">
                            <i class="fas fa-plus"></i>
                            Asignar activo
                        </a>
                    </div>
                    <div v-if="id_empleado2 !== ''" class="col-2 text-right">
                        <a class="btn btn-sm btn-primary py-3" href="#" @click.prevent="asignarActivo(id_empleado2)">
                            <i class="fas fa-plus"></i>
                            Asignar activo
                        </a>
                    </div>
                    <?php endif ?>
                </div>
            </div>
            <div class="card dashboard-area-tabs p-relative o-hidden mb-0">
                <?php if (count($activos_asignados)>0):?>
                <div class="card-body tab-content">
                    <div class="tab-pane active text-70" id="tab1" role="tabpanel">
                        <div class="table-auto" data-toggle="lists">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th><a class="sort">Categoría</a></th>
                                        <th><a class="sort">Descripción</a></th>
                                        <th><a class="sort">Número de serie</a></th>
                                        <th><a class="sort">Fecha de asignación</a></th>
                                        <?php if ($permisos == "administrador"): ?>
                                        <th></th>
                                        <?php endif ?>
                                    </tr>
                                </thead>
                                <tbody class="list" id="clients">
                                    <?php for ($i=0; $i < count($activos_asignados); $i++): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span><?=$activos_asignados[$i]->CATEGORIA?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span><?=$activos_asignados[$i]->NOMBRE?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span><?=$activos_asignados[$i]->NUMERO_SERIE?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span><?=$activos_asignados[$i]->FECHA_ASIGNACION = explode(" ", $activos_asignados[$i]->FECHA_ASIGNACION)[0]?></span>
                                            </div>
                                        </td>
                                        <?php if($permisos == "administrador"):?>
                                        <td>
                                            <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                                <div class="media-body">
                                                    <div class="d-flex justify-content-center">
                                                        <?php if($id_emp2 != ""): ?>
                                                            <a style="background-color: #349ff7 !important;" class="btn btn-sm btn-primary py-2 col-12" href="#" @click.prevent="devolverActivo(id_empleado2, <?=$activos_asignados[$i]->ID?>)">
                                                        <?php else: ?>
                                                            <a
                                                            style="background-color: #349ff7 !important;"
                                                            class="btn btn-sm btn-primary py-2 col-12"
                                                            href="#" @click.prevent="devolverActivo(id_empleado, <?=$activos_asignados[$i]->ID?>)">
                                                        <?php endif; ?>
                                                            Devolver activo
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <?php else: ?>
                                        <td></td>
                                        <?php endif ?>
                                    </tr>
                                <?php endfor; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <br />
                    <?php else: ?>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; No existen activos asignados para el usuario solicitado
                    <br />
                    <br />
                    <?php endif?>
                </div>
                <!--card body tab-content-->
            </div>
            <!--card dashboard-->
        </div>
    </div>
</div>
