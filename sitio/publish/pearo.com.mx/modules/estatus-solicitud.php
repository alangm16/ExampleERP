<?php 
$id_emp2= "";
$mismo_usuario = false;
if($id_cliente == $_REQUEST['id_empleado']){
  $mismo_usuario = true;//el usuario que inició sesión está viendo su propio perfil
}
?>

<div class="col-xl-8 order-xl-2">
    <div class="main-content" id="vue-content" v-cloak>
        <!--begin::Toolbar-->
        <div class="text-white">
            <ul class="nav nav-tabs nav-bolder nav-tabs-line nav-tabs-line-3x">
                <!--begin::Item-->
                <li class="nav-item mr-3">
                    <a href="<?=$ref_rel?>perfilEmpleado&id_empleado=<?=$id_empleado?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Información</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 !== ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>employeeList-docs&id_empleado=<?php echo $id_empleado ?>&id_empleado2=<?php echo($_REQUEST['id_empleado2']) ?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Documentos</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 === ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>employeeList-docs&id_empleado=<?php echo $id_empleado ?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Documentos</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 !== ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>employeeList-assets&id_empleado=<?php echo $id_empleado ?>&id_empleado2=<?php echo($_REQUEST['id_empleado2'])?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Activos</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 === ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>employeeList-assets&id_empleado=<?php echo $id_empleado ?>" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Activos</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li class="nav-item mr-3">
                    <a class="nav-link">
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
                    <div class="col-8">
                        <h3 class="mb-0">Solicitudes</h3>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-separate table-hover table-head-custom table-checkable">
                    <thead>
                        <tr>
                            <th>Empresa</th>
                            <th>Vacante</th>
                            <th>Fase actual</th>
                            <th>Avance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="solicitud in solicitudes">
                            <td>{{solicitud.EMPRESA}}</td>
                            <td>{{solicitud.TITULO}}</td>
                            <td>{{!solicitud.NOMBRE ? solicitud.FASE : solicitud.NOMBRE}}</td>
                            <td><label for="progress" style="width: 100%;">{{solicitud.PROGRESO}}%</label>
                            <progress id="progress" max="100" :value="solicitud.PROGRESO" style="width: 100%;"> {{solicitud.PROGRESO}}% </progress></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>