<style>
  @font-face {
    font-family: 'ArialNarrow';
    src: url('./assets/fonts/ArialNarrow.ttf');
  }

  .title {
    font-size: 11px;
  }

  .reporte {
    align-items: center;
    display: flex;
    flex-direction: column;
    background-color: none;
    margin-top: 40px;
  }

  .red {
    background-color: #ff0000;
  }

  #reporte {
    background-color: none;
  }

  .reporte table,
  .reporte th,
  .reporte td {
    border: 1px solid black;
    border-collapse: collapse;
    text-align: center;
    font-family: 'Arial_Narrow';
  }

  .espacio {
    height: 26px;


  }

  .campo {
    width: 120px;
  }

  .left {
    text-align: left !important;
    height: 30px;
    background-color: #b6b5b5;
    width: 100px;
  }

  table {
    width: 90%;
    background-color: none;
  }

  .restrictions {
    font-size: 9px;
  }

  .background {
    background-color: #b6b5b5;
  }

  .actividades {
    min-width: 250px;
    text-align: left;
  }

  .horas {
    min-width: 50px;
  }

  .wtg {
    min-width: 70px;
  }

  table {

    overflow-x: auto;
  }

  table td {
    word-wrap: break-word;
    max-width: 500px;
  }

  #datatable-actividades td {
    white-space: inherit;
  }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
  <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
      <!--begin::Details-->
      <div class="d-flex align-items-center flex-wrap mr-2">
        <!--begin::Title-->
        <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
          <i class="far fa-caret-square-left"></i>
        </a>
        <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
        </h5>
        <!--end::Title-->
        <!--end::Search Form-->
      </div>
      <!--end::Details-->
      <!--begin::Toolbar-->
      <div class="d-flex align-items-center">
      <button type="button" @click="guardar_respuestas" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" data-toggle="tooltip" data-placement="top"><i class="fas fa-save text-dark-50"></i>Guardar</button>
        <!-- <a type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" href="?view=pearo-archivos-background-nuevo&menu=pearo-archivos-background-nuevo&id=<?php echo $_REQUEST['id']; ?>"><i class="fas flaticon2-sheet text-dark-50"></i> Nuevo documento</a> -->
      </div>

      <!--end::Toolbar-->

    </div>
  </div>

  <div class="d-flex flex-column-fluid">
    <!--begin::Container-->
    <div class="container-fluid" v-cloak>
      <!--begin::Profile Personal Information-->
      <div class="row" data-sticky-container>
        <div class="col-md-5 col-xl-3" id="">

          <div class="card card-customsticky" data-sticky="true" data-margin-top="134" data-sticky-class="stickyjs">
            <div class="card-body">

              <div class="d-flex align-items-center">
                <div>
                  <span class="font-weight-bolder font-size-h5 text-dark-75">{{background.NOMBRE_EMPLEADO}}</span>

                  <div class="mt-2">
                  </div>
                </div>
              </div>

              <!--begin::Contact-->
              <div class="py-9">
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Fecha de solicitud:</span>
                  <a class="text-muted text-hover-primary">{{background.FECHA_SOLICITUD}}</a>
                </div>
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Fecha de conclución:</span>
                  <a class="text-muted text-hover-primary">{{background.FECHA_TERMINACION}}</a>
                </div>
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Puesto / Vacante:</span>
                  <a class="text-muted text-hover-primary">{{background.PUESTO_VACANTE}}</a>
                </div>
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Empresa:</span>
                  <a class="text-muted text-hover-primary">{{background.NOMBRE_EMPRESA}}</a>
                </div>
                <div class="d-flex align-items-center mb-2">
                  <span class="font-weight-bold mr-2">Estado:</span>
                  <a class="text-muted text-hover-primary">{{background.STATUS}}</a>
                </div>
              </div>

              <ul class="nav flex-column nav-light-primary nav-bold nav-pills">
                <li class="nav-item mb-2">
                  <a class="nav-link py-4" href="?view=pearo-imagenes-background&menu=pearo-imagenes-background&id=<?php echo $_REQUEST['id']; ?>" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-image-file"></i>
                    </span>
                    <span class="nav-text font-size-lg">Imagenes</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-datos-generales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-list-2"></i>
                    </span>
                    <span class="nav-text font-size-lg">Datos generales del aspirante</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-estructura-familiar-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-group"></i>
                    </span>
                    <span class="nav-text font-size-lg">Estructura familiar</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-aspectos-culturales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4 active" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-open-text-book"></i>
                    </span>
                    <span class="nav-text font-size-lg">Aspectos culturales</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-aspectos-generales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-copy"></i>
                    </span>
                    <span class="nav-text font-size-lg">Aspectos generales</span>
                  </a>
                </li>
                <!-- <li class="nav-item mb-2">
                  <a href="?view=pearo-documentacion-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-document"></i>
                    </span>
                    <span class="nav-text font-size-lg">Documentacion</span>
                  </a>
                </li> -->

                <li class="nav-item mb-2">
                  <a class="nav-link py-4" data-toggle="tooltip" href="?view=pearo-archivos-background&id=<?php echo $_REQUEST['id']; ?>">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-sheet"></i>
                    </span>
                    <span class="nav-text font-size-lg">Documentos</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-notas-background&menu=pearo-notas-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">

                    <span class="navi-icon mr-2">
                      <i class="fas fa-clipboard-list"></i>
                    </span>
                    <span class="nav-text font-size-lg">Notas</span>

                  </a>
                </li>
              </ul>
            </div>
          </div>

        </div>
        <div class="col-md-7 col-xl-9" id="">

          <div class="tab-content">

            <!--begin:: TabPane Aspectos culturales--->
            <div class="tab-pane fade show active" id="aspectos_culturales" role="tabpanel" aria-labelledby="aspectos_culturales">

              <div class="card card-custom" id="aspectos_culturales">
                <!--begin::Header-->
                <div class="card-header py-3">
                  <h3 class="card-title d-flex align-items-start justify-content-center flex-column">
                    <span class="card-label font-weight-bolder text-dark">Aspectos Culturales</span>
                  </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body">
                  <div class="row justify-content-center">
                    <div class="col-10">

                      <h1>Estado de salud: </h1>

                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Pertenece a algún tipo de agrupación y cual (política, religiosa, cultural o deportiva)?</label>
                        <input type="text" v-model.trim="agrupacion" class="form-control" />

                      </div>

                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Acostumbra leer? </label>
                        <input type="text" v-model.trim="leer" class="form-control" />

                      </div>

                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Que tipo de lectura le agrada? </label>
                        <input type="text" v-model.trim="lectura" class="form-control" />

                      </div>

                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Cual fue el ultimo libro que leyó? </label>
                        <input type="text" v-model.trim="libro" class="form-control" />

                      </div>

                      <h2>Ocupacion del tiempo libre: </h2>

                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Qué actividad realiza en su tiempo libre? </label>
                        <input type="text" v-model.trim="tiempo" class="form-control" />

                      </div>
                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Practica algún deporte y cuál? </label>
                        <input type="text" v-model.trim="deporte" class="form-control" />

                      </div>

                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Si practica algún deporte cuál es su frecuencia? </label>
                        <input type="text" v-model.trim="frecuencia" class="form-control" />

                      </div>

                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Con que frecuencia sale de vacaciones? </label>
                        <input type="text" v-model.trim="vacaciones" class="form-control" />

                      </div>

                      <h2>Relaciones interpersonales: </h2>

                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Considera que le es fácil relacionarse con la gente en general y por qué? </label>
                        <input type="text" v-model.trim="gente" class="form-control" />

                      </div>

                      <div class="form-group row">

                        <label style="font-weight: bold;">¿Cómo considera su relación con sus compañeros de su actual o anterior trabajo? </label>
                        <input type="text" v-model.trim="trabajo" class="form-control" />

                      </div>

                      <h2>Referencias: </h2>

                      <div id="kt_repeater_2">
                        <div id="kt_repeater_2">
                          <label class="col-form-label text-right">Referencia Laboral</label>
                          <div data-repeater-list="" class="col-lg-12">
                            <div data-repeater-item class="form-group row align-items-center">
                              <div class="col">
                                <div class="row mb-5">
                                  <label>Nombre del aspirante:</label>
                                  <input type="text" v-model.trim="aspirante" class="form-control" />
                                  <div class="d-md-none mb-2"></div>
                                </div>

                                <div class="row mb-5">
                                  <div class="col-md-6">
                                    <label>Empresa:</label>
                                    <input type="text" v-model.trim="empresa" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                  <div class="col-md-6">
                                    <label>Giro:</label>
                                    <input type="text" v-model.trim="giro" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                </div>

                                <div class="row mb-5">
                                  <div class="col-md-6">
                                    <label>Direccion:</label>
                                    <input type="text" v-model.trim="direccion" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                  <div class="col-md-6">
                                    <label>Telefono:</label>
                                    <input type="tel" v-model.trim="telefono" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                </div>

                                <div class="row mb-5">
                                  <label>Nombre y puesto del jefe inmediato:</label>
                                  <input type="text" v-model.trim="jefe" class="form-control" />
                                  <div class="d-md-none mb-2"></div>
                                </div>

                                <div class="row mb-5">
                                  <label>Nombre responsable de R.H:</label>
                                  <input type="text" v-model.trim="rh" class="form-control" />
                                  <div class="d-md-none mb-2"></div>
                                </div>

                                <div class="row mb-5">
                                  <div class="col-md-6">
                                    <label>Fecha de ingreso:</label>
                                    <input type="date" v-model.trim="fecha_ingreso" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                  <div class="col-md-6">
                                    <label>Fecha de egreso:</label>
                                    <input type="date" v-model.trim="fecha_egreso" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                </div>

                                <div class="row mb-5">
                                  <div class="col-md-6">
                                    <label>Puesto inicial:</label>
                                    <input type="text" v-model.trim="puesto_inicial" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                  <div class="col-md-6">
                                    <label>Puesto final:</label>
                                    <input type="tel" v-model.trim="puesto_final" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                </div>

                                <div class="row mb-5">
                                  <div class="col-md-6">
                                    <label>Sueldo mensual inicial:</label>
                                    <input type="number" v-model.trim="sueldo_inicial" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                  <div class="col-md-6">
                                    <label>Sueldo mensual final:</label>
                                    <input type="number" v-model.trim="sueldo_final" class="form-control" />
                                    <div class="d-md-none mb-2"></div>
                                  </div>
                                </div>

                                <div class="row mb-5">
                                  <label>Tipo de contrato:</label>
                                  <input type="text" v-model.trim="contrato" class="form-control" />
                                  <div class="d-md-none mb-2"></div>
                                </div>

                                <div class="row mb-5">
                                  <label>Motivo de separación:</label>
                                  <input type="text" v-model.trim="motivo" class="form-control" />
                                  <div class="d-md-none mb-2"></div>
                                </div>

                                <div class="row mb-5">
                                  <label>Es recomendable y porque:</label>
                                  <input type="text" v-model.trim="recomendable" class="form-control" />
                                  <div class="d-md-none mb-2"></div>
                                </div>

                                <div class="row mb-5">
                                  <label>Fecha de investigación:</label>
                                  <input type="date" v-model.trim="fecha_investigacion" class="form-control" />
                                  <div class="d-md-none mb-2"></div>
                                </div>
                              </div>


                              <!-- <div class="col-lg-12 mt-5">
                                <a v-on:click="addColumn('kt_repeater_2')" data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                  <i class="la la-trash-o"></i>Delete
                                </a>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="col-lg-2 col-form-label text-left"></label>
                          <div class="col-lg-4">
                            <a v-on:click="addColumn('kt_repeater_2')" data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                              <i class="la la-plus"></i>Add
                            </a>
                          </div>
                        </div> -->
                      </div>

                    </div>
                  </div>
                </div>
                <!--end::Body-->
              </div>
              <!--end::Card Datos de contacto-->
            </div>
            <!--end::Tab Pane Aspectos culturales-->
          </div>

        </div>
      </div>

      <!-- Aqui arriba -->
    </div>
  </div>

</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>