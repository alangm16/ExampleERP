<div class="col-xl-8 order-xl-2" >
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
          <a href="<?=$ref_rel?>perfilEmpleado&id_empleado=<?=$id_empleado?>" class="nav-link">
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
            <span class="nav-text font-size-lg">Documentos</span>
          </a>
        </li>
        <!--end::Item-->
        <!--begin::Item-->
        <li v-if="id_empleado2 !== ''" class="nav-item mr-3">
          <a href="<?php echo $ref_rel; ?>employeeList-assets&id_empleado=<?php echo $id_empleado?>&id_empleado2=<?php echo($_REQUEST['id_empleado2'])?>" class="nav-link">
            <span class="nav-icon">
              <i class="fa-solid fa-rectangle-list"></i>
            </span>
            <span class="nav-text font-size-lg">Activos</span>
          </a>
        </li>
        <!--end::Item-->
        <!--begin::Item-->
        <li v-if="id_empleado2 === ''" class="nav-item mr-3">
          <a href="<?php echo $ref_rel; ?>employeeList-assets&id_empleado=<?php echo $id_empleado?>" class="nav-link">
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
            <h3 class="mb-0" >Documentos de {{empleado.NOMBRE}}</h3>
          </div>
          <div class="col-2 text-right">
          </div>
        </div>
        <div class="card-body">
          <!--begin: Datatable-->
          <table class="table table-separate table-hover table-head-custom table-checkable" id="">
            <thead>
              <tr>
                <th>Nombre</th>
                <th>Archivo</th>
                <th>Fecha de subida</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Curriculum vitae (CV)</td>
                <td>
                  <button id ="sin_cv_boton" type="button" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" v-on:click="show_modal_nuevo_archivo('1');">
                    <span>Agregar archivo</span>
                  </button>   
                  <a style="display: none" id ="con_cv_boton" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" href="" target="_blank"> Visualizar archivo</a>               
                </td>                  
                <td>
                  <p id ="sin_cv_fecha">Sin subir</p>
                  <label id ="con_cv_fecha"></label>
                </td>
                <td style="display: none" id ="con_cv_status">En espera</td>
                <td id ="sin_cv_status">Sin subir</td>
              </tr>                  
              <tr>
                <td>Identificación oficial (INE)</td>
                <td>
                  <button id ="sin_ine_boton" type="button" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" v-on:click="show_modal_nuevo_archivo('2');">
                    <span>Agregar archivo</span>
                  </button>   
                  <a style="display: none" id ="con_ine_boton" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" href="" target="_blank"> Visualizar archivo</a>               
                </td>                  
                <td>
                  <p id ="sin_ine_fecha">Sin subir</p>
                  <label id ="con_ine_fecha"></label>
                </td>
                <td style="display: none" id ="con_ine_status">En espera</td>
                <td id ="sin_ine_status">Sin subir</td>
              </tr>
              <tr>
                <td>Número de seguridad social (NSS)</td>
                <td>
                  <button id ="sin_nss_boton" type="button" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" v-on:click="show_modal_nuevo_archivo('3');">
                    <span>Agregar archivo</span>
                  </button>   
                  <a style="display: none" style="display: none" id ="con_nss_boton" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" href="" target="_blank"> Visualizar archivo</a>               
                </td>                  
                <td>
                  <p id ="sin_nss_fecha">Sin subir</p>
                  <label id ="con_nss_fecha"></label>
                </td>
                <td style="display: none" id ="con_nss_status">En espera</td>
                <td id ="sin_nss_status">Sin subir</td>
              </tr>
              <tr>
                <td>Aviso de retención de descuentos (INFONAVIT)</td>
                <td>
                  <button id ="sin_info_boton" type="button" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" v-on:click="show_modal_nuevo_archivo('4');">
                    <span>Agregar archivo</span>
                  </button>   
                  <a style="display: none" id ="con_info_boton" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" href="" target="_blank"> Visualizar archivo</a>               
                </td>                  
                <td>
                  <p id ="sin_info_fecha">Sin subir</p>
                  <label id ="con_info_fecha"></label>
                </td>
                <td style="display: none" id ="con_info_status">En espera</td>
                <td id ="sin_info_status">Sin subir</td>
              </tr>
              <tr>
                <td>Clave única de registro poblacional (CURP)</td>
                <td>
                  <button id ="sin_curp_boton" type="button" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" v-on:click="show_modal_nuevo_archivo('5');">
                    <span>Agregar archivo</span>
                  </button>   
                  <a style="display: none" id ="con_curp_boton" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" href="" target="_blank"> Visualizar archivo</a>               
                </td>                  
                <td>
                  <p id ="sin_curp_fecha">Sin subir</p>
                  <label id ="con_curp_fecha"></label>
                </td>
                <td style="display: none" id ="con_curp_status">En espera</td>
                <td id ="sin_curp_status">Sin subir</td>
              </tr>
              <tr>
                <td>Registro federal de contribuyentes (RFC)</td>
                <td>
                  <button id ="sin_rfc_boton" type="button" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" v-on:click="show_modal_nuevo_archivo('6');">
                    <span>Agregar archivo</span>
                  </button>   
                  <a style="display: none" id ="con_rfc_boton" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" href="" target="_blank"> Visualizar archivo</a>               
                </td>                  
                <td>
                  <p id ="sin_rfc_fecha">Sin subir</p>
                  <label id ="con_rfc_fecha"></label>
                </td>
                <td style="display: none" id ="con_rfc_status">En espera</td>
                <td id ="sin_rfc_status">Sin subir</td>
              </tr>
              <tr>
                <td>Comprobación de antecedentes</td>
                <td>
                  <button id ="sin_CA_boton" type="button" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" v-on:click="show_modal_nuevo_archivo('7');">
                    <span>Agregar archivo</span>
                  </button>   
                  <a style="display: none" id ="con_CA_boton" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" href="" target="_blank"> Visualizar archivo</a>    
                </td>                  
                <td>
                  <p id ="sin_CA_fecha">Sin subir</p>
                  <label id ="con_CA_fecha"></label>
                </td>
                <td style="display: none" id ="con_CA_status">En espera</td>
                <td id ="sin_CA_status">Sin subir</td>
              </tr>
              <tr>
                <td>Constancia de situación fiscal</td>
                <td>
                  <button id ="sin_const_boton" type="button" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" v-on:click="show_modal_nuevo_archivo('8');">
                    <span>Agregar archivo</span>
                  </button>   
                  <a style="display: none" id ="con_const_boton" class="btn btn-primary font-weight-bold btn-sm ml-2 py-3" href="" target="_blank"> Visualizar archivo</a>    
                </td>                  
                <td>
                  <p id ="sin_const_fecha">Sin subir</p>
                  <label id ="con_const_fecha"></label>
                </td>
                <td style="display: none" id ="con_const_status">En espera</td>
                <td id ="sin_const_status">Sin subir</td>
              </tr>
            </tbody>
          </table>
          <!--end: Datatable-->
        </div>
      </div>
    </div>

    <div class="modal fade text-left" id="modal-nuevo-archivo" tabindex="-1" role="dialog"  aria-modal="false">
      <div class="modal-dialog " role="document">
        <div class="modal-content">
          <div class="modal-header">
          <h4 class="modal-title" >Agregar documento</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
                <div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
                  <div class="dropzone-msg dz-message needsclick">
                    <h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
                  </div>
                </div>
              </div>
            </div>
            
          </div>
          <div class="modal-footer">
            <button type="button" id="refresh" class="btn grey btn-secondary" data-dismiss="modal" @click="insertar_archivo">Aceptar</button>
          </div>
        </div>
      </div>
    <!-- End Modal -->
    </div>

  </div>

<!-- End Modal -->
</div>
<?= $_REQUEST['id_empleado'] ? '<script>var id_empleado = '.$_REQUEST['id_empleado'].'</script>' : '<script>var id_empleado = "" </script>'?>
<?= $_REQUEST['id_empleado2'] ? '<script>var id_empleado2 = '.$_REQUEST['id_empleado2'].'</script>' : '<script>var id_empleado2 = "" </script>'?>
