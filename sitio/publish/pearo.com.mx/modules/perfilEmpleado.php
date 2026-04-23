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
                    <a class="nav-link" data-toggle="tab">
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
                    <div class="col-8">
                        <h3 class="mb-0">Perfil de {{empleado.NOMBRE}}</h3>
                    </div>                                        
                    <?php if($mismo_usuario): ?>
                    <div class="col-4 text-right">
                        <a href="#" @click="editar_empleado" class="btn btn-sm btn-primary py-3">Actualizar</a>
                    </div>
                    <?php endif ?>

                </div>
            </div>
            <div class="card-body">
                <form>
                    <h6 class="heading-small text-muted mb-4">Datos personales</h6>
                    <div class="pl-lg-4">
                        <div class="row">
                                <?php if($mismo_usuario): ?>
                                    <div class="col-lg-12">
                                        <div class="form-group focused">
                                            <label class="form-control-label" for="imgfilePhoto">Imagen</label>
                                                    <div class="col-lg-5 order-lg-5">
                                                        <img style = "border-radius: 10px;" class="image-input" :src="'<?=$global_public_repo.'/'?>'+foto" height="155" width="155"/>                                                
                                                    </div>
                                                    
                                                    <br>
                                                    <div class="col-lg-12 order-lg-12">
                                                        <div class="row">
                                                            <div class="col-lg-auto order-lg-auto col-md-auto col-sm-auto">
                                                                <button type="button" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" v-on:click="show_modal_cambiar_imagen();" style="height: 48px;">
                                                                    <span>Cambiar foto</span>
                                                                </button>
                                                            </div>
                                                            <div class="col-lg-auto order-lg-auto col-md-auto col-sm-auto">
                                                                <input id="filePhoto" accept="image/*" type="file" name="file" @change="subirImagen()" class="dropify btn btn-primary font-weight-bold btn-sm ml-2 py-3" :data-default-file="empleado.FOTO ? `<?= $global_public_repo ?>/${empleado.FOTO}` : `assets/imgs/user.png`">
                                                            </div>
                                                        </div>
                                                                                                
                                                    </div>                                                                                        
                                        </div>
                                    </div>
                                    <?php else: ?>
                                        <div class="col-lg-6">
                                        <div class="form-group focused">
                                            <label class="form-control-label" for="input-nombre">Imagen</label>
                                                <div class="col-lg-5 order-lg-5">
                                                    <img style = "border-radius: 10px;" class="image-input" :src="`<?= $global_public_repo ?>/${empleado.FOTO}`" />      
                                                </div>                                            
                                        </div>
                                    </div>
                                    <?php endif ?>
                            
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-nombre">Nombre</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-nombre" class="form-control form-control-alternative" v-model="empleado.NOMBRE" />
                                    <?php else: ?>
                                    <input type="text" id="input-nombre" class="form-control form-control-alternative" v-model="empleado.NOMBRE" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-rfc">CURP</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-curp" class="form-control form-control-alternative" v-model="empleado.CURP" />
                                    <?php else: ?>
                                    <input type="text" id="input-curp" class="form-control form-control-alternative" v-model="empleado.CURP" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-rfc">RFC</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-rfc" class="form-control form-control-alternative" v-model="empleado.RFC" />
                                    <?php else: ?>
                                    <input type="text" id="input-rfc" class="form-control form-control-alternative" v-model="empleado.RFC" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-nss">NSS</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-nss" class="form-control form-control-alternative" v-model="empleado.NSS" />
                                    <?php else: ?>
                                    <input type="text" id="input-nss" class="form-control form-control-alternative" v-model="empleado.NSS" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-email">Email</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-email" class="form-control form-control-alternative" v-model.trim="empleado.EMAIL" />
                                    <?php else: ?>
                                    <input type="text" id="input-email" class="form-control form-control-alternative" v-model.trim="empleado.EMAIL" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-telefono">Teléfono</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-telefono" class="form-control form-control-alternative" v-model="empleado.TELEFONO" />
                                    <?php else: ?>
                                    <input type="text" id="input-telefono" class="form-control form-control-alternative" v-model="empleado.TELEFONO" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-fecha">Fecha de nacimiento</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.FECHA_NACIMIENTO" />
                                    <?php else: ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.FECHA_NACIMIENTO" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-fecha">País</label>
                                    <?php if($mismo_usuario): ?>
                                    <select class="form-control datatable-input" v-model="op_paises" id="op_paises">
                                        <option v-for="pais in latam_paises" :value="{selected: pais}" v-bind:value="pais" v-bind:key="pais">{{pais}}</option>
                                    </select>
                                    <?php else: ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.PAIS" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-fecha">Direccion</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.DIRECCION" />
                                    <?php else: ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.DIRECCION" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4" />
                    <!-- Address -->
                    <h6 class="heading-small text-muted mb-4">Datos bancarios</h6>
                    <div class="pl-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-fecha">Cuenta bancaria</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.CUENTA_BANCARIA" />
                                    <?php else: ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.CUENTA_BANCARIA" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-fecha">Clave</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.CLAVE" />
                                    <?php else: ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.CLAVE" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-fecha">Banco</label>
                                    <?php if($mismo_usuario): ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.BANCO" />
                                    <?php else: ?>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empleado.BANCO" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4" />
                    <!-- Address -->
                    <h6 class="heading-small text-muted mb-4">Datos generales</h6>
                    <div class="pl-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-permisos">Permisos</label>
                                    <?php if(($permisos == "administrador" || $permisos == "cliente") && $mismo_usuario): ?>
                                    <input type="text" id="input-permisos" class="form-control form-control-alternative" v-model="empleado.PERMISOS" />
                                    <?php else: ?>
                                    <input type="text" id="input-permisos" class="form-control form-control-alternative" v-model="empleado.PERMISOS" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-status">Status</label>
                                    <?php if(($permisos == "administrador" || $permisos == "cliente") && $mismo_usuario): ?>
                                    <input type="text" id="input-status" class="form-control form-control-alternative" v-model="empleado.STATUS" />
                                    <?php else: ?>
                                    <input type="text" id="input-status" class="form-control form-control-alternative" v-model="empleado.STATUS" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-puesto">Puesto</label>
                                    <?php if(($permisos == "administrador" || $permisos == "cliente") && $mismo_usuario): ?>
                                    <input type="text" id="input-puesto" class="form-control form-control-alternative" v-model="empleado.PUESTO" />
                                    <?php else: ?>
                                    <input type="text" id="input-puesto" class="form-control form-control-alternative" v-model="empleado.PUESTO" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-area">Area</label>
                                    <?php if(($permisos == "administrador" || $permisos == "cliente") && $mismo_usuario): ?>
                                    <input type="text" id="input-area" class="form-control form-control-alternative" v-model="empleado.AREA" />
                                    <?php else: ?>
                                    <input type="text" id="input-area" class="form-control form-control-alternative" v-model="empleado.AREA" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="op_empleados">Jefe directo</label>
                                    <?php if(($permisos == "administrador" || $permisos == "cliente") && $mismo_usuario): ?>
                                    <select class="form-control form-control-alternative" v-model="op_empleados" id="op_empleados">
                                        <option v-for="item in empleados_jefes" :value="{selected: item.ID}" v-bind:value="item.ID" v-bind:key="item.ID">{{item.NOMBRE}}</option>
                                    </select>
                                    <?php else: ?>
                                    <a style="background-color: #e9ecef;" v-bind:href="link_jefe" class="form-control form-control-alternative text-left"> {{nombre_jefe}}</a>
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-fecha-ingreso">Fecha de ingreso</label>
                                    <?php if(($permisos == "administrador" || $permisos == "cliente") && $mismo_usuario): ?>
                                    <input type="text" id="input-fecha-ingreso" class="form-control form-control-alternative" v-model="empleado.FECHA_INGRESO" />
                                    <?php else: ?>
                                    <input type="text" id="input-fecha-ingreso" class="form-control form-control-alternative" v-model="empleado.FECHA_INGRESO" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-resumen">Resumen</label>
                                    <?php if(($permisos == "administrador" || $permisos == "cliente") && $mismo_usuario): ?>
                                    <input type="text" id="input-resumen" class="form-control form-control-alternative" v-model="empleado.RESUMEN" />
                                    <?php else: ?>
                                    <input type="text" id="input-resumen" class="form-control form-control-alternative" v-model="empleado.RESUMEN" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-sueldo">Sueldo</label>
                                    <?php if(($permisos == "administrador" || $permisos == "cliente") && $mismo_usuario): ?>
                                    <input type="text" id="input-sueldo" class="form-control form-control-alternative" v-model.number="empleado.SUELDO" />
                                    <?php else: ?>
                                    <input type="text" id="input-sueldo" class="form-control form-control-alternative" v-model.number="empleado.SUELDO" disabled />
                                    <?php endif ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-beneficios">Beneficios</label>
                                    <?php if(($permisos == "administrador" || $permisos == "cliente") && $mismo_usuario): ?>
                                    <input type="text" id="input-beneficios" class="form-control form-control-alternative" v-model="empleado.BENEFICIOS" />
                                    <?php else: ?>
                                    <input type="text" id="input-beneficios" class="form-control form-control-alternative" v-model="empleado.BENEFICIOS" disabled />
                                    <?php endif?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4" />
                </form>
            </div>
        </div>
        <div class="modal fade text-left" id="modal-cambiar-imagen" tabindex="-1" role="dialog"  aria-modal="false">
    <div class="modal-dialog " role="document">
      <div class="modal-content">
        <div class="modal-header">
         <h4 class="modal-title" >Cambiar imagen de perfil</h4>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                <table class="table">
                    <tr>
                        <td>
                           <button v-on:click="imagen_predefinida('20220829113353eb170a9790c088f3e5608de51c766a89.png');" class="btn" type="button" id="refresh" data-dismiss="modal" aria-label="Close"> <img src="<?=$global_public_repo?>/20220829113353eb170a9790c088f3e5608de51c766a89.png" height ="100" width="100" /></button> 
                        </td>
                        <td>
                            <button v-on:click="imagen_predefinida('202208291134243d00c08f01d42acd776c3c49deadc174.png');" class="btn" type="button" id="refresh" data-dismiss="modal" aria-label="Close"> <img src="<?=$global_public_repo?>/202208291134243d00c08f01d42acd776c3c49deadc174.png" height ="100" width="100" /></button>
                        </td>
                        <td>
                            <button v-on:click="imagen_predefinida('202208291135054523aa6c4403734936c0dcab44e2eebc.png');" class="btn" type="button" id="refresh" data-dismiss="modal" aria-label="Close"> <img src="<?=$global_public_repo?>/202208291135054523aa6c4403734936c0dcab44e2eebc.png" height ="100" width="100" /></button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <button v-on:click="imagen_predefinida('20220829113525e4d30cba222769708c11948962cd75de.png');" class="btn" type="button" id="refresh" data-dismiss="modal" aria-label="Close"> <img src="<?=$global_public_repo?>/20220829113525e4d30cba222769708c11948962cd75de.png" height ="100" width="100" /></button>
                        </td>
                        <td>
                            <button v-on:click="imagen_predefinida('20220829113542a1d6549d430a6ba412ed6e2bc0be35e0.png');" class="btn" type="button" id="refresh" data-dismiss="modal" aria-label="Close"> <img src="<?=$global_public_repo?>/20220829113542a1d6549d430a6ba412ed6e2bc0be35e0.png" height ="100" width="100" /></button>
                        </td>
                        <td>
                            <button v-on:click="imagen_predefinida('202208291136103b45bea6c86549a39a9f7f8746af6186.png');" class="btn" type="button" id="refresh" data-dismiss="modal" aria-label="Close"> <img src="<?=$global_public_repo?>/202208291136103b45bea6c86549a39a9f7f8746af6186.png" height ="100" width="100" /></button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <button v-on:click="imagen_predefinida('20220829113629299dea430442a7b80e5e8f51dac8f24a.png');" class="btn" type="button" id="refresh" data-dismiss="modal" aria-label="Close"> <img src="<?=$global_public_repo?>/20220829113629299dea430442a7b80e5e8f51dac8f24a.png" height ="100" width="100" /></button>
                        </td>
                        <td>
                            <button v-on:click="imagen_predefinida('20220829113638b4fab63e8cba261f464fb0be8f3a20ee.png');" class="btn" type="button" id="refresh" data-dismiss="modal" aria-label="Close"> <img src="<?=$global_public_repo?>/20220829113638b4fab63e8cba261f464fb0be8f3a20ee.png" height ="100" width="100" /></button>
                        </td>
                        <td>
                            <button v-on:click="imagen_predefinida('202208291136593e6c15f2dc064c88ae307d5c2029a2cb.png');" class="btn" type="button" id="refresh" data-dismiss="modal" aria-label="Close"> <img src="<?=$global_public_repo?>/202208291136593e6c15f2dc064c88ae307d5c2029a2cb.png" height ="100" width="100" /></button>
                        </td>
                    </tr>
                </table>
            </div>
            </div>            
        </div>
      </div>      
    </div>
  </div>
  <!-- End Modal -->
</div>
    </div>

    

</div>