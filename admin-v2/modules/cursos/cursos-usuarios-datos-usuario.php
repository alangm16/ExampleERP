<?php
echo "<script> var id = " . ($_REQUEST["id"] ? $_REQUEST["id"] : "null") . "; </script>"
  ?>
<style>
  .row {
    margin: 1.25rem 0 !important;
  }
  
  .info-container {
  display: flex;
  flex-direction: column;
  gap: 15px;
  padding: 25px;
  border: 1px solid #ddd;
  border-radius: 10px;
  background-color: #ffffff;
  box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
  max-width: 600px;
  margin: 20px auto;
  overflow: hidden;
}

.info-item {
  padding: 9px;
  font-size: 14px;
  color: #444;
  background-color: #fafafa;
  border-radius: 10px;
  display: flex;
  justify-content: space-between; 
  align-items: center;
  border: 1px solid #e0e0e0;
  transition: background-color 0.3s ease;
}

.info-item:hover {
  background-color: #f0f0f0;
}

.info-item strong {
  font-weight: 600;
  color: #333;
  margin-right: 10px;
  flex-shrink: 0;
  min-width: 150px;
}

.info-data {
  text-align: right;
  color: #444;
  font-size: 14px;
}


</style>
<div class="content d-flex flex-row flex-column-fluid" id="detallesUsuario" v-cloak>
  <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
      <!--begin::Details-->
      <div class="d-flex align-items-center flex-wrap mr-2">
        <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2"
          data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
          <i class="far fa-caret-square-left"></i>
        </a>
        <!--begin::Title-->
        <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
          Detalles de usuario
        </h5>
        <!--end::Title-->
        <!--begin::Separator-->
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
        <!--end::Separator-->
        <!--begin::Search Form-->
        <div class="d-flex align-items-center" id="kt_subheader_search">
          <span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
        </div>
        <!--end::Search Form-->
      </div>
      <!--end::Details-->
      <!--begin::Toolbar -->
      <div class="d-flex-align-items-center">
        <!--begin::Actions -->
        <a class="btn btn-success btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar usuario" @click="btn_editar_usuario()">
          <i class="far fa-edit"></i>
        </a>
        <!--end::Actions -->
      </div>
      <!--end::Toolbar -->

    </div>
  </div>

  <div class="d-flex flex-column-fluid col-3">
    <!--begin::Container-->
    <div class="container">
      <!--begin::Card-->
      <div class="card ">
        <!--begin::Card body-->
        <div class="">
          <form class="form" id="kt_form">
            <div class="tab-content">
              <!--begin::Tab-->
              <div class="tab-pane show active px-7" id="datos_del_usuario" role="tabpanel">
                <!--begin::Row-->
                <div class="">
                  <div class="">
                    <!--begin::Row-->
                    <div class="row">
                      <div class="">
                        <h6 class="text-dark font-weight-bold mb-8">Datos Generales:</h6>
                      </div>
                    </div>


                    <div class="d-flex justify-content-center mb-8">
                      <svg xmlns="http://www.w3.org/2000/svg" width="90" height="90" viewBox="0 0 30 30">
                        <path id="Path_1" data-name="Path 1"
                          d="M12,12A4,4,0,1,0,8,8,4,4,0,0,0,12,12Zm0,2c-2.67,0-8,1.34-8,4v2H20V18C20,15.34,14.67,14,12,14Z"
                          transform="translate(3 2)" />
                        <g id="Ellipse_1" data-name="Ellipse 1" fill="none" stroke="#000" stroke-width="1">
                          <circle cx="15" cy="15" r="15" stroke="none" />
                          <circle cx="15" cy="15" r="14.5" fill="none" />
                        </g>
                      </svg>
                    </div>


                    <!--end::Row-->
                    <!--begin::Group-->
                    <div class="form-group column d-flex justify-content-center">
                      <!-- <label class="col-form-label col-12 text-lg-left font-weight-bold text-left ">Nombre:</label> -->
                      <div class="col-10 text-center">
                        <i class="fa fa-user"
                          style="color: black; position: absolute; margin-left: -140px; margin-top: 8px;"></i>
                        <p class=" " style="padding: 8px 0; background: #F6F6F6; border-radius: 5px;">{{nombre}}</p>
                      </div>
                    </div>
                    <!--end::Group-->
                    <!--begin::Group-->
                    <div class="form-group column d-flex justify-content-center">
                      <!-- <label class="col-form-label col-12 text-lg-left font-weight-bold text-left">Correo electronico:</label> -->
                      <div class="col-10 text-center">
                        <i class="fa fa-envelope"
                          style="color: black; position: absolute; margin-left: -140px; margin-top: 8px;"></i>
                        <p class="" style="padding: 8px 0; background: #F6F6F6; border-radius: 5px;">{{email}}</p>
                      </div>
                    </div>
                    <!--end::Group-->
                    <!--begin::Group-->
                    <div class="form-group column d-flex justify-content-center">
                      <!-- <label class="col-form-label col-12 text-lg-left font-weight-bold text-left">Teléfono:</label> -->
                      <div class="col-10 text-center">
                        <i class="fa fa-phone"
                          style="color: black; position: absolute; margin-left: -140px; margin-top: 8px;"></i>
                        <p class="" style="padding: 8px 0; background: #F6F6F6; border-radius: 5px;">{{telefono}}</p>
                      </div>
                    </div>
                    <!--end::Group-->
                    <!--begin::Group-->
                    <div class="form-group column d-flex justify-content-center">
                      <!-- <label class="col-form-label col-12 text-lg-left  font-weight-bold  text-left">Fecha de nacimiento:</label> -->
                      <div class="col-10 text-center">
                        <i class="fa fa-calendar"
                          style="color: black; position: absolute; margin-left: -140px; margin-top: 8px;"></i>
                        <p class="" style="padding: 8px 0; background: #F6F6F6; border-radius: 5px;">{{birthdate}}</p>
                      </div>
                    </div>
                    <div class="form-group column d-flex justify-content-center" v-if="!fundacion">
                      <div class="col-10 text-center">
                        <div v-if="creditos < 30">
                          <p>Progreso para certificacion: {{creditos}}/30</p>
                          <div class="progress" id="progress_bar_certificacion" role="progressbar" aria-valuenow="30"
                            aria-valuemin="0" aria-valuetext="25 percent" aria-valuemax="100" style="height: 20px;">
                            <span class="progress-meter"
                              :style="{ width: porcentaje_barra, backgroundColor: '#0048BC'}">
                            </span>
                          </div>
                        </div>
                        <div v-else>
                          <p>Válido para certificarse <img class="pr-1" src="<?= $ref_rel; ?>assets/images/badge.png"
                              alt="Icono"></img></p>
                        </div>
                      </div>
                    </div>
                    <div class="mb-12 d-flex justify-content-center" v-if="!fundacion">
                      <div class="col-10 text-center">
                        <a :href="`./?view=webinars-usuarios-estado-cuenta&menu=webinars-usuarios-estado-cuenta&id=${usuario_id}`"
                          type="button" class="btn btn-primary pr-2"
                          style="width:48%; height:60px; display: inline-block; vertical-align: middle; text-align: center;">
                          Estado de Cuenta</a>
                        <a @click="recuperarContrasena()" type="button" class="btn btn-primary pl-2"
                          style="width:48%; height:60px; display: inline-block;"> Recuperar contraseña </a>
                      </div>
                    </div>

                    <!-- <p>{{ usuario_id}}</p> -->
                    <!--end::Group-->
                  </div>
                </div>
              </div>
              <!--end::Row-->
            </div>
            <!--end::Tab-->
        </div>
        </form>
      </div>
      <!--begin::Card body-->
    </div>
    <!--end::Card-->
  </div>
  <!--end::Container-->

  <div class="d-flex flex-column-fluid col-9" style="width:100%">
    <!--begin::Container-->
    <div class="container" v-cloak style="width: 100% !important;">
      <!--begin::Card-->
      <div class="card card-custom" style="width:100%">
        <!--begin::Card header-->
        <div class="card-header pt-md-10 px-md-15">
          <ul class="nav nav-tabs">
            <li class="nav-item" v-if="fundacion">
              <a class="nav-link" id="tab-info" @click="showTab('div-info')">Información</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" id="tab-pagos" @click="showTab('div-pagos')">Pagos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="tab-cursos" @click="showTab('div-cursos')">Cursos</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="tab-tareas" @click="showTab('div-tareas')">Tareas</a>
            </li>
          </ul>
        </div>
        <div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px;" id="div-pagos">
          <!--begin: Datatable-->
          <table class="table table-separate table-hover table-head-custom table-checkable display nowrap space"
            id="datatable-pagoss" width="100%">
            <thead>
              <tr>
                <th class="text-center">ID</th>
                <th class="text-center">Total</th>
                <th class="text-center">Tipo de pago</th>
                <th class="text-center">Status</th>
                <th class="text-center">Curso</th> <!-- cursos en línea y webinars -->
                <th class="text-center">Fecha</th>

              </tr>
            </thead>
          </table>
          <!--end: Datatable-->
        </div>
        <div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px; display:none; overflow-x:auto;" id="div-cursos">
          <!--begin: Datatable-->
          <table class="table table-separate table-hover table-head-custom table-checkable display nowrap space"
            id="datatable-cursos" width="100%">
            <thead>
              <tr>
                <th class="text-center">ID</th>
                <th class="text-center">Nombre</th>
                <!-- <th class="text-center">Resumen</th> -->
                <th class="text-center">Fecha</th>
                <th class="text-center">Status</th>
                <th class="text-center">Acciones</th>
              </tr>
            </thead>
          </table>
          <!--end: Datatable-->
        </div>
        <div class="card-body pt-md-10 px-md-15" style="width: 100%; padding: 0px; display:none;" id="div-tareas">
          <!-- begin:: Datatable -->
           <table class="table table-separate table-hover table-head-custom table-checkable display nowrap space" id="datatable-tareas" style="width: 100%;">
            <thead>
              <tr>
                <th class="text-center">ID</th>
                <th class="text-center">Clase</th>
                <th class="text-center">Módulo</th>
                <th class="text-center">Curso</th>
                <th class="text-center">Fecha</th>
                <th class="text-center">Documento</th>
              </tr>
            </thead>
           </table>
          <!-- end:: Datatable -->
        </div>
        <!-- Contenido de la pestaña "Información" -->
        <div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px; display:none;" id="div-info" v-if="fundacion">
          <div class="info-container">
            <div id="info-nombre" class="info-item">
              <strong>Nombre:</strong> {{ nombre }}
            </div>
            <div id="info-email" class="info-item">
              <strong>Email:</strong> {{ email }}
            </div>
            <div id="info-telefono" class="info-item">
              <strong>Teléfono:</strong> {{ telefono }}
            </div>
            <div id="info-grado-estudios" class="info-item">
              <strong>Grado de Estudios:</strong> {{ grado_estudios }}
            </div>
            <div id="info-instituto" class="info-item">
              <strong>Instituto:</strong> {{ instituto }}
            </div>
            <div id="info-estado" class="info-item">
              <strong>Estado:</strong> {{ estado }}
            </div>
            <div id="info-fecha-nacimiento" class="info-item">
              <strong>Fecha de Nacimiento:</strong> {{ birthdate }}
            </div>
            <div id="info-sexo" class="info-item">
              <strong>Sexo:</strong> {{ sexo }}
            </div>
          </div>
        </div>
      </div>
      <!--end::Card-->
    </div>
    <!--end::Container-->
  </div>
  <div class="modal fade" id="modal-editar-usuario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-usuario-label" aria-hidden="true">
    <div class="modal-dialog modal-md" role="dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Editar usuario</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <h4 aria-hidden="true">X</h4>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group row">
            <i class="fa fa-user" style="color: black; position: absolute; margin-top: 12px;"></i>
            <label class="col-4 col-form-label" style="padding-left: 25px;">Nombre:</label>
            <div class="col-7">
              <div class="input-group">
                <input type="text" class="form-control" id="nombre-usuario" v-model="edit_nombre">
              </div>
            </div>
          </div>
          <div class="form-group row">
            <i class="fa fa-user" style="color: black; position: absolute; margin-top: 12px;"></i>
            <label class="col-4 col-form-label" style="padding-left: 25px;">Apellido:</label>
            <div class="col-7">
              <div class="input-group">
                <input type="text" class="form-control" id="apellido-usuario" v-model="edit_apellido">
              </div>
            </div>
          </div>
          <div class="form-group row">
            <i class="fa fa-envelope" style="color: black; position: absolute; margin-top: 12px;"></i>
            <label class="col-4 col-form-label" style="padding-left: 25px;">Correo:</label>
            <div class="col-7">
              <div class="input-group">
                <input type="text" class="form-control" id="correo-usuario" v-model="edit_email">
              </div>
            </div>
          </div>
          <div class="form-group row">
            <i class="fa fa-phone" style="color: black; position: absolute; margin-top: 12px;"></i>
            <label class="col-4 col-form-label" style="padding-left: 25px;">Teléfono:</label>
            <div class="col-7">
              <div class="input-group">
                <input type="text" class="form-control" id="telefono-usuario" v-model="edit_telefono">
              </div>
            </div>
          </div>
          <div class="form-group row">
            <i class="fa fa-calendar" style="color: black; position: absolute; margin-top: 12px;"></i>
            <label class="col-4 col-form-label" style="padding-left: 25px;">Fecha de nacimiento:</label>
            <div class="col-7">
              <div class="input-group">
                <input type="date" class="form-control" id="birthdate-usuario" v-model="edit_birthdate">
              </div>
            </div>
          </div>
          <div class="form-group row">
            <i class="fa fa-star" style="color: black; position: absolute; margin-top: 12px;"></i>
            <label class="col-4 col-form-label" style="padding-left: 25px;">Créditos Extra:</label>
            <div class="col-7">
              <div class="input-group">
                <input type="number" class="form-control" min="0" id="creditos-extra" v-model="creditos_extra">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn grey btn-secondary" data-dismiss="modal" @click="getDetallesUsuario()">Cancelar</button>
          <button type="button" class="btn btn-primary" @click="editarUsuario()">Aceptar</button>
        </div>
      </div>
    </div>
  </div>
</div>



<!-- 
<div class="d-flex flex-column-fluid col-6">

  <div class="card-body pt-md-10 px-md-15" style="width:100%; padding:0px;">

  </div>
</div> -->