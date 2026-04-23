<?= $_REQUEST['id_empresa'] ? '<script>var id_empresa = '.$_REQUEST['id_empresa'].'</script>' : '<script>var id_empresa = "" </script>'?>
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
                <li class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>perfilEmpresa&id_empleado=<?php echo $id_empleado?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Información</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li class="nav-item mr-3">
                    <a class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Activos Empresa</span>
                    </a>
                </li>
                <!--end::Item-->
            </ul>
        </div>
        <!--end::Toolbar-->
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                    <ul class="flex flex-wrap text-sm font-medium text-center text-gray-500">
                        <li class="mr-2 options-tabs">
                            <a :href="'./activosEmpresa-all&id_empresa='+id_empresa+'&id_empleado=<?php echo $id_empleado?>'" class="inline-block py-3 px-4 rounded-lg bg-white hover:text-black" aria-current="page">Todos</a>
                        </li>
                        <li class="mr-2">
                            <a class="inline-block py-3 px-4 rounded-lg bg-blue-400 text-white active">Asignados</a>
                        </li>
                        <li class="mr-2 options-tabs">
                            <a :href="'./activosEmpresa-sinAsig&id_empresa='+id_empresa+'&id_empleado=<?php echo $id_empleado?>'" class="inline-block py-3 px-4 rounded-lg bg-white hover:text-black">Sin asignar</a>
                        </li>
                    </ul>
                </div>
                <div class="row align-items-center">
                    <div v-if="id_empleado2 === ''" class="col-8">
                        <h3 class="mb-0">Activos asignados de {{empresa}}</h3>
                    </div>
                </div>
            </div>
            <div class="card dashboard-area-tabs p-relative o-hidden mb-0">
                <div v-show="activos.length > 0" class="card-body tab-content">
                    <div class="tab-pane active text-70" id="tab1" role="tabpanel">
                        <div class="table-auto overflow-auto" data-toggle="lists">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th><a class="sort">Nombre</a></th>
                                        <th><a class="sort">Categoria</a></th>
                                        <th><a class="sort">Número de serie</a></th>
                                        <th><a class="sort">Empleado</a></th>
                                        <th><a class="sort">Fecha de asignación</a></th>
                                        <?php if ($permisos == "cliente"): ?>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <?php endif ?>
                                    </tr>
                                </thead>
                                <tbody class="list" id="clients">
                                    <tr v-for="activo in activos">
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{activo.NOMBRE}}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{activo.CATEGORIA}}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{activo.NUMERO_SERIE}}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{activo.EMPLEADO}}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span>{{activo.FECHA_ASIGNACION}}</span>
                                            </div>
                                        </td>
                                        <?php if($permisos == "cliente"):?>
                                        <td>
                                            <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                                <div class="media-body">
                                                    <div class="d-flex justify-content-center">
                                                        <a style="background-color: #a72222 !important; color: #fff !important;" class="text-center btn btn-sm btn-primary py-2 col-12" @click="borrar(activo.ID)">
                                                            Eliminar activo
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                                <div class="media-body">
                                                    <div class="d-flex justify-content-center">
                                                        <a style="background-color: #4254bb !important;" @click="modificarActivo(activo.ID)" class="btn btn-sm btn-primary py-2 col-12 text-white">Editar activo
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="media flex-nowrap align-items-center" style="white-space: nowrap;">
                                                <div class="media-body">
                                                    <div class="d-flex justify-content-center">
                                                        <a style="background-color: #349ff7 !important;" @click="devolverActivo(activo.ID, activo.ID_EMPLEADO)" class="btn btn-sm btn-primary py-2 col-12 text-white"> Devolver activo
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <?php endif ?>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div v-if="!activos.length > 0">
                    No se encontraron activos para esta empresa
                </div>
            </div>
            <!--card dashboard-->
        </div>
    </div>
</div>
