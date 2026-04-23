<div class="col-xl-8 order-xl-2">
    <div class="main-content" id="vue-content" v-cloak>
        <!--begin::Toolbar-->
        <div class="text-white">
            <ul class="nav nav-tabs nav-bolder nav-tabs-line nav-tabs-line-3x">
                <!--begin::Item-->
                <li v-if="id_empleado2 !== ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>perfilEmpleado&id_empleado=<?php echo $id_empleado?>&id_empleado2=<?php echo($_REQUEST['id_empleado2'])?>" class="nav-link" data-toggle="tab">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Información</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li v-if="id_empleado2 === ''" class="nav-item mr-3">
                    <a href="<?php echo $ref_rel; ?>perfilEmpleado&id_empleado=<?php echo $id_empleado?>" class="nav-link" data-toggle="tab">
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
            </ul>
        </div>
        <!--end::Toolbar-->
        <div class="card bg-secondary shadow">
            <div v-if="id_activo === ''" class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div v-if="id_empleado2 !== ''" class="col-4">
                        <h3 class="mb-0">Nuevo activo asignado para {{empleado2.NOMBRE}}</h3>
                    </div>
                    <div v-if="id_empleado2 === ''" class="col-4">
                        <h3 class="mb-0">Nuevo activo asignado para {{empleado.NOMBRE}}</h3>
                    </div>
                    <div class="col-4 text-right">
                        <button @click="add_activo('1')" class="btn btn-sm btn-primary py-3">Agregar nuevo y continuar aquí</button>
                    </div>
                    <div v-if="id_empleado2 !== ''" class="col-4 text-right">
                        <button @click="add_activo('2')" class="btn btn-sm btn-primary py-3">Agregar nuevo y salir</button>
                    </div>
                    <div v-if="id_empleado2 === ''" class="col-4 text-right">
                        <button @click="add_activo('3')" class="btn btn-sm btn-primary py-3">Agregar nuevo y salir</button>
                    </div>
                </div>
            </div>
            <div v-if="id_activo !== ''" class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-4">
                        <h3 class="mb-0">Editar activo</h3>
                    </div>
                    <div v-if="id_empleado2 !== ''" class="col-4 text-right">
                        <button @click="editar_activo('2')" class="btn btn-sm btn-primary py-3">Guardar y salir</button>
                    </div>
                    <div v-if="id_empleado2 === ''" class="col-4 text-right">
                        <button @click="editar_activo('3')" class="btn btn-sm btn-primary py-3">Guardar y salir</button>
                    </div>
                    <div v-if="id_empleado2 !== ''" class="col-4 text-right">
                        <button onclick="location.href='<?php echo $ref_rel; ?>employeeList-assets&id_empleado=<?php echo $id_empleado?>&id_empleado2=<?php echo($_REQUEST['id_empleado2'])?>'" class="btn btn-sm btn-primary py-3">Salir</button>
                    </div>
                    <div v-if="id_empleado2 === ''" class="col-4 text-right">
                        <button onclick="location.href='<?php echo $ref_rel; ?>employeeList-assets&id_empleado=<?php echo $id_empleado?>'" class="btn btn-sm btn-primary py-3 col-4">Salir</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form>
                    <div class="pl-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-no-serie">Numero de serie del activo</label>
                                    <input type="text" id="input-no-serie" class="form-control form-control-alternative" v-model="activo.NUMERO_SERIE" />
                                    <label class="form-control-label" for="input-descripcion">Descripción del activo</label>
                                    <input type="text" id="input-descripcion" class="form-control form-control-alternative" v-model="activo.NOMBRE" />
                                    <label class="form-control-label" for="input-categoria">Categoria del activo</label>
                                    <div>
                                        <select class="form-control datatable-input" v-model="activo.CATEGORIA" id="op_categorias">
                                            <option v-for="cat in categorias" :value="{selected: cat}" v-bind:value="cat" v-bind:key="cat">{{cat}}</option>
                                        </select>
                                    </div>
                                    <label class="form-control-label" for="calendario_1">Fecha de adquisicion</label>
                                    <input type="date" class="form-control datatable-input" id="calendario_1" name="fecha_inicial" placeholder="Fecha de Adquisición" autocomplete="off" v-model="activo.FECHA_ADQUISICION" />
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $_REQUEST['id_activo'] ? '<script>var id_activo = '.$_REQUEST['id_activo'].'</script>' : '<script>var id_activo = "" </script>'?>