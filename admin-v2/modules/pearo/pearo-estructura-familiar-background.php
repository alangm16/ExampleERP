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

  /* #reporte {
    background-color: none;
  }

  .reporte table,
  .reporte th,
  .reporte td {
    border: 1px solid black;
    border-collapse: collapse;
    text-align: right;
    font-family: 'Arial_Narrow';
  } */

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
    width: 100%;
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

  /* table {

    overflow-x: auto;
  }

  table td {
    word-wrap: break-word;
    max-width: 500px;
  }

  #datatable-actividades td {
    white-space: inherit;
  } */

  .btn-añadir {
    margin-top: -52px;
  }

  .btn-añadir1 {
    margin-top: -100px;
  }

  .titulos {
    min-width: 250px;
    text-align: left;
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
      <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" @click="guardar_background()" data-toggle="tooltip" data-placement="top"><i class="fas fa-save text-dark-50"></i>Guardar</button>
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
                  <a href="?view=pearo-estructura-familiar-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4 active" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-group"></i>
                    </span>
                    <span class="nav-text font-size-lg">Estructura familiar</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-aspectos-culturales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-open-text-book"></i>
                    </span>
                    <span class="nav-text font-size-lg">Aspectos culturales</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-aspectos-generales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4 " data-toggle="tooltip" data-placement="right">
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

            <!--begin:: TabPane Estructura familiar--->
            <div class="tab-pane fade show active" id="estructura_familiar" role="tabpanel" aria-labelledby="estructura_familiar">

              <div class="card card-custom" id="estructura_familiar">
                <!--begin::Header-->
                <div class="card-header py-3">
                  <h3 class="card-title d-flex align-items-start justify-content-center flex-column">
                    <span class="card-label font-weight-bolder text-dark">Datos Estructura familiar</span>
                  </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body">
                  <div class="row justify-content-center">
                    <div class="col-10">
                      <div class="form-group row">
                        <div>
                          <div>
                            <label class="col-form-label text-right">Estructura familiar (personas que integran el hogar):</label>
                            <div class="col-lg-12">
                              <div v-for="(row, index) in nombreEstrc">
                                <div :id="'estructura-fam-'+index" class="form-group row align-items-center">
                                  <div class="col-md-4">
                                      <label>Nombre:</label>
                                      <input type="text" class="form-control" v-model="row.Nombre"/>
                                      <div class="d-md-none mb-2"></div>
                                    </div>
                                    <div class="col-md-4">
                                      <label>Parentesco:</label>
                                      <input type="text" class="form-control" v-model="row.Parentezco"/>
                                      <div class="d-md-none mb-2"></div>
                                    </div>
                                    <div class="col-md-4">
                                      <label>Edad:</label>
                                      <input type="number" class="form-control" v-model="row.Edad"/>
                                      <div class="d-md-none mb-2"></div>
                                    </div>
                                    <div class="col-md-4">
                                      <label>Ocupacion:</label>
                                      <input type="text" class="form-control" v-model="row.Ocupacion"/>
                                      <div class="d-md-none mb-2"></div>
                                    </div>
                                    <div class="col-md-4">
                                      <label>Estado civil:</label>
                                      <input type="text" class="form-control" v-model="row.Estadocivil"/>
                                      <div class="d-md-none mb-2"></div>
                                    </div>
                                    <div class="col-md-4">
                                      <label>Escolaridad:</label>
                                      <input type="text" class="form-control" v-model="row.Escolaridad"/>
                                      <div class="d-md-none mb-2"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12 mt-5">
                                  <!-- <a v-on:click="addColumn('kt_repeater_2')" data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Delete
                                  </a> -->
                                  <a @click="deleteRow(index)" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Borrar
                                  </a>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-lg-2 col-form-label text-left"></label>
                            <div class="col-lg-4">
                              <!-- <a v-on:click="addColumn('kt_repeater_2')" data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                                <i class="la la-plus"></i>Add
                              </a> -->
                              <a @click="addNombre" class="btn btn-sm font-weight-bolder btn-light-primary btn-añadir">
                                <i class="la la-plus"></i>Añadir
                              </a>
                            </div>
                          </div>
                        </div>

                      </div>

                      <div class="form-group row">

                        <div>
                          <div>
                            <label class="col-form-label text-right">Familia de origen padres, hermanos e hijos(que no vivan en el domicilio):</label>
                            <div class="col-lg-12">
                              <div v-for="(row, index) in nombreEstrc2">
                              <div :id="'estructura-fam-'+index" class="form-group row align-items-center">
                                <div class="col-md-4">
                                  <label>Nombre:</label>
                                  <input type="text" class="form-control" v-model="row.Nombrefam"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Parentesco:</label>
                                  <input type="text" class="form-control" v-model="row.Parentezcofam"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Edad:</label>
                                  <input type="number" class="form-control" v-model="row.Edadfam"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Ocupacion:</label>
                                  <input type="text" class="form-control" v-model="row.Ocupacionfam"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Estado civil:</label>
                                  <input type="text" class="form-control" v-model="row.Estadocivilfam"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Escolaridad:</label>
                                  <input type="text" class="form-control" v-model="row.Escolaridadfam"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                              </div>
                                <div class="col-lg-12 mt-5">
                                  <!-- <a v-on:click="addColumn('kt_repeater_3')" data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Delete
                                  </a> -->
                                  <a @click="deleteRowFam(index)" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Borrar
                                  </a>
                              </a>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-lg-2 col-form-label text-left"></label>
                            <div class="col-lg-4">
                              <!-- <a v-on:click="addColumn('kt_repeater_3')" data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                                <i class="la la-plus"></i>Add
                              </a> -->
                              <a @click="addFam" class="btn btn-sm font-weight-bolder btn-light-primary btn-añadir">
                                <i class="la la-plus"></i>Añadir
                              </a>
                            </div>
                          </div>
                        </div>

                      </div>

                      <div class="form-group row">

                        <div>
                          <div>
                            <label class="col-form-label text-right">Ingresos familiares:</label>
                            <div class="col-lg-12">
                            <div v-for="(row, index) in ingresos">
                              <div :id="'estructura-fam-'+index" class="form-group row align-items-center">
                                <div class="col-md-4">
                                  <label>Nombre:</label>
                                  <input type="text" class="form-control" v-model="row.Nombrein"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Parentesco:</label>
                                  <input type="text" class="form-control" v-model="row.Parentezcoin"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Ingreso mensual:</label>
                                  <input type="number" class="form-control" v-model="row.Ingresom"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Otro ingreso:</label>
                                  <input type="number" class="form-control" v-model="row.Otroingreso"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Aportacion mensual:</label>
                                  <input type="number" class="form-control" v-model="row.Aportacion"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-lg-12 mt-5">
                                  <!-- <a v-on:click="addColumn('kt_repeater_4')" data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Delete
                                  </a> -->
                                  <a @click="deleteRowIngreso(index)" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Borrar
                                  </a>
                                </div>
                              </div>
                            </div>
                           </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-lg-2 col-form-label text-left"></label>
                            <div class="col-lg-4">
                              <!-- <a v-on:click="addColumn('kt_repeater_4')" data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                                <i class="la la-plus"></i>Add
                              </a> -->
                              <a @click="addIngreso" class="btn btn-sm font-weight-bolder btn-light-primary btn-añadir1">
                                <i class="la la-plus"></i>Añadir
                              </a>
                            </div>
                          </div>
                        </div>

                      </div>

                      <div class="form-group row">

                        <div>
                          <div>
                            <label class="col-form-label text-right">Bienes Inmuebles:</label>
                            <div class="col-lg-12">
                              <div v-for="(row, index) in bienesInm">
                                <div :id="'estructura-fam-'+index" class="form-group row align-items-center">
                                <div class="col-md-6">
                                  <label>Tipo:</label>
                                  <input type="text" class="form-control" v-model="row.Tipo"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-6">
                                  <label>Valor comercial:</label>
                                  <input type="number" class="form-control" v-model="row.Valorcomercial"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-lg-12 mt-5">
                                  <!-- <a v-on:click="addColumn('kt_repeater_5')" data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Delete
                                  </a> -->
                                  <a @click="deleteRowInmueble(index)" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Borrar
                                  </a>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                          <div class="form-group row">
                            <label class="col-lg-2 col-form-label text-left"></label>
                            <div class="col-lg-4">
                              <!-- <a v-on:click="addColumn('kt_repeater_5')" data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                                <i class="la la-plus"></i>Add
                              </a> -->
                              <a @click="addInmueble" class="btn btn-sm font-weight-bolder btn-light-primary btn-añadir1">
                                <i class="la la-plus"></i>Añadir
                              </a>
                            </div>
                          </div>
                        </div>

                      </div>

                      <div class="form-group row">
                        <div>
                          <div>
                            <label class="col-form-label text-right">Egresos familiares (Los gastos son mensuales si hay algun recibo o consumo que no sea mensual especificar cada cuando se para o se compra):</label>
                            <div class="col-lg-12">
                              <div v-for="(row, index) in egresos">
                                <div :id="'estructura-fam-'+index" class="form-group row align-items-center">
                                <div class="col-md-6">
                                  <label>Tipo:</label>
                                  <input type="text" class="form-control" v-model="row.Tipoegreso"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-6">
                                  <label>Valor comercial:</label>
                                  <input type="number" class="form-control" v-model="row.Valor"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-lg-12 mt-5">
                                  <!-- <a v-on:click="addColumn('kt_repeater_6')" data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Delete
                                  </a> -->
                                  <a @click="deleteRowEgreso(index)" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Borrar
                                  </a>
                                </div>
                              </div>
                            </div>
                          </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-lg-2 col-form-label text-left"></label>
                            <div class="col-lg-4">
                              <!-- <a v-on:click="addColumn('kt_repeater_6')" data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                                <i class="la la-plus"></i>Add
                              </a> -->
                              <a @click="addEgreso"  class="btn btn-sm font-weight-bolder btn-light-primary btn-añadir1">
                                <i class="la la-plus"></i>Añadir
                              </a>
                            </div>
                          </div>
                        </div>

                      </div>


                      <div class="form-group row">
                        <div>
                          <div>
                            <label class="col-form-label text-right">Dependientes economicos del entrevistado:</label>
                            <div class="col-lg-12">
                            <div v-for="(row, index) in dependientes">
                            <div :id="'estructura-fam-'+index" class="form-group row align-items-center">
                                <div class="col-md-6">
                                  <label>Nombre:</label>
                                  <input type="text" class="form-control" v-model="row.Nombredep"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-6">
                                  <label>Parentesco:</label>
                                  <input type="text" class="form-control" v-model="row.Parentezcodep"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-lg-12 mt-5">
                                 <!--  <a v-on:click="addColumn('kt_repeater_7')" data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Delete
                                  </a> -->
                                  <a @click="deleteRowDependiente(index)" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Borrar
                                  </a>
                                </div>
                              </div>
                            </div>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-lg-2 col-form-label text-left"></label>
                            <div class="col-lg-4">
                              <!-- <a v-on:click="addColumn('kt_repeater_7')" data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                                <i class="la la-plus"></i>Add
                              </a> -->
                              <a @click="addDependiente"  class="btn btn-sm font-weight-bolder btn-light-primary btn-añadir1">
                                <i class="la la-plus"></i>Añadir
                              </a>
                            </div>
                          </div>
                        </div>

                      </div>

                      <div class="form-group row">
                        <div>
                          <div>
                            <label class="col-form-label text-right">Tarjetas de credito o departamentales del entrevistado:</label>
                            <div class="col-lg-12">
                            <div v-for="(row, index) in tarjetas">
                            <div :id="'estructura-fam-'+index" class="form-group row align-items-center">
                                <div class="col-md-6">
                                  <label>Institucion bancaria:</label>
                                  <input type="text" class="form-control" v-model="row.Banco"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-6">
                                  <label>Antiguedad:</label>
                                  <input type="text" class="form-control" v-model="row.Antiguedad"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-lg-12 mt-5">
                                  <!-- <a v-on:click="addColumn('kt_repeater_8')" data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Delete
                                  </a> -->
                                  <a @click="deleteRowTarjeta(index)" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Borrar
                                  </a>
                                </div>
                            </div>
                          </div>
                          </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-lg-2 col-form-label text-left"></label>
                            <div class="col-lg-4">
                              <!-- <a v-on:click="addColumn('kt_repeater_8')" data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                                <i class="la la-plus"></i>Add
                              </a> -->
                              <a @click="addTarjeta" class="btn btn-sm font-weight-bolder btn-light-primary btn-añadir1">
                                <i class="la la-plus"></i>Añadir
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div>
                          <div>
                            
                            <h6 class="title">Vehiculos del entrevistado:</h6>
                            <div class="col-lg-12">
                              <div v-for="(row, index) in vehiculos">
                              <div :id="'estructura-fam-'+index" class="form-group row align-items-center">
                                <div class="col-md-4">
                                  <label>Marca:</label>
                                  <input type="text" class="form-control" v-model="row.Marca"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Modelo:</label>
                                  <input type="text" class="form-control" v-model="row.Modelo"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Año:</label>
                                  <input type="text" class="form-control" v-model="row.Ano"/>
                                  <div class="d-md-none mb-2"></div>
                                </div>
                                <div class="col-lg-12 mt-5">
                                 <!--  <a v-on:click="addColumn('kt_repeater_9')" data-repeater-delete="" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Delete
                                  </a> -->
                                  <a @click="deleteRowVehiculo(index)" class="btn btn-sm font-weight-bolder btn-light-danger">
                                    <i class="la la-trash-o"></i>Borrar
                                  </a>
                                </div>
                              </div>
                              </div>
                            </div>
                          </div>
                          <div class="form-group row">
                            <label class="col-lg-2 col-form-label text-left"></label>
                            <div class="col-lg-4">
                              <!-- <a v-on:click="addColumn('kt_repeater_9')" data-repeater-create="" class="btn btn-sm font-weight-bolder btn-light-primary">
                                <i class="la la-plus"></i>Add
                              </a> -->
                              <a @click="addVehiculo" class="btn btn-sm font-weight-bolder btn-light-primary btn-añadir1">
                                <i class="la la-plus"></i>Añadir
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                          <div>
                            <h6>Situación del inmueble y mobiliario (donde vive el entrevistado)</h6>
                            <div class="col-lg-12">
                              <div class="form-group row align-items-center">
                                <div class="col-md-4">
                                  <label>Tipo vivienda</label>
                                  <input type="text" class="form-control" v-model="tipovivienda"/>
                                  <div class="d-md-none mb-4"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Régimen de propiedad</label>
                                  <input type="text" class="form-control" v-model="regimenpro"/>
                                  <div class="d-md-none mb-4"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Tiempo de residir en la vivienda</label>
                                  <input type="number" class="form-control" v-model="tiempor"/>
                                  <div class="d-md-none mb-4"></div>
                                </div>
                                </div>
                              </div>
                            </div>
                          <div>
                        
                        <div>
                            <div class="col-lg-12">
                              <div class="form-group row align-items-center">
                              <div class="col-md-4">
                                  <label>No. personas que habitan en la vivienda</label>
                                  <input type="number" class="form-control" v-model="numeroh"/>
                                  <div class="d-md-none mb-4"></div>
                                </div>  
                              <div class="col-md-4">
                                  <label>Zona</label>
                                  <input type="text" class="form-control" v-model="zona"/>
                                  <div class="d-md-none mb-4"></div>
                                </div>
                                <div class="col-md-4">
                                  <label>Clase</label>
                                  <input type="text" class="form-control" v-model="clase"/>
                                  <div class="d-md-none mb-4"></div>
                                </div>
                              </div>
                            </div>
                        </div>
                        <div>
                            <div class="col-lg-12">
                              <div class="form-group row align-items-center">
                                <div class="col-md-4">
                                  <label>Servicios(agua,luz,drenaje,alumbrado público, transporte público)</label>
                                  <input type="text" class="form-control" v-model="servicios"/>
                                  <div class="d-md-none mb-4"></div>
                                </div>
                              </div>
                            </div>
                        </div>
                      </div>
                      
                      <table><h6>Distribucion de la vivienda</h6></table>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Baño</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="bano.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="bano.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="bano.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                         </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Sala</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="sala.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="sala.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="sala.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Comedor</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="comedor.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="comedor.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="comedor.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                            <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Cocina</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="cocina.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="cocina.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="cocina.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Dormitorio</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="dormitorio.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="dormitorio.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="dormitorio.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:30%">Cochera</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="cochera.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="cochera.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="cochera.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Patio</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="patio.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="patio.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="patio.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Bodega</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="bodega.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="bodega.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="bodega.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Estudio</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="estudio.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="estudio.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="estudio.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Terraza</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="terraza.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="terraza.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="terraza.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="titulos"><h6>Mobiliario</h6><div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Estufa</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="estufa.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="estufa.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="estufa.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Refrigerador</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="refrigerador.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="refrigerador.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="refrigerador.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Microondas</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="microondas.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="microondas.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="microondas.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Lavadora</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="lavadora.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="lavadora.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="lavadora.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Pantalla</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="pantalla.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="pantalla.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="pantalla.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Sistema de cable</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="cable.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="cable.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="cable.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Computadora o laptops</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="laptop.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="laptop.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="laptop.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="titulos"><h6>Estado de salud</h6></div>

                      <div class="form-group row">

                        <label>¿Con que servicio médico cuenta?</label>
                        <input type="text" class="form-control" v-model="serviciomedico"/>

                      </div>
                      <div class="form-group row">

                        <label>¿Usted o algún familiar directo cuenta con problemas de diabetes o hipertensión? </label>
                        <input type="text" class="form-control" v-model="famsalud"/>

                      </div>
                      <div class="form-group row">

                        <label>¿Alguna lesión reciente y cuál sería? </label>
                        <input type="text" class="form-control" v-model="lesion"/>

                      </div>
                      <div class="form-group row">

                        <label>¿Está embarazada o en caso contrario su pareja? ¿Cuántos meses lleva? </label>
                        <input type="text" class="form-control" v-model="embarazo"/>

                      </div>
                      <div class="form-group row">

                        <label>¿Tiene algún impedimento que lo limite en su trabajo?</label>
                        <input type="text" class="form-control" v-model="impedimento"/>

                      </div>
                      <div class="form-group row">

                        <label>¿Padece o ha padecido alguna enfermedad grave o alergias? </label>
                        <input type="text" class="form-control" v-model="enfermedad"/>

                      </div>
                      <div class="form-group row">

                        <label>¿Qué intervenciones quirúrgicas ha tenido? </label>
                        <input type="text" class="form-control" v-model="intervenciones"/>

                      </div>
                      <div class="form-group row">

                        <label>¿Cómo consideras tu salud? </label>
                        <input type="text" class="form-control" v-model="salud"/>

                      </div>
                      <div class="form-group row">

                        <label>¿Cuál es su peso y estatura?</label>
                        <input type="text" class="form-control" v-model="pesoestatura"/>

                      </div>
                      <!--end::Group-->

                      <table><h6>Consumo de productos estimulantes</h6></table>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Cigarro</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="cigarro.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="cigarro.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="cigarro.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Bebidas alcoholicas</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="alcohol.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="alcohol.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="alcohol.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Cafe</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="cafe.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="cafe.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="cafe.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                          <table>
                            <tr>
                              <div class="col-12">
                                <th style="width:40%">Refresco</th>
                              </div>
                              <th style="width:30%">
                              <label class="checkbox">
                              <input type="radio" id="si" value="Si" v-model="refresco.radio"/>
                              <span></span>Si</label></th>
                              <th style="width:30%">
                              <div class="col-md-6 numero">
                              <label>Numero:
                              <input type="number" class="form-control" v-model="refresco.numero"/>
                              </label></th>
                            <tr>
                              <td></td>
                            <td><label class="checkbox">
                              <input type="radio" id="no" value="No" v-model="refresco.radio"/>
                              <span></span> No
                            </label></td></tr>
                          </table>
                          </div>
                        </div>
                      </div>

                      <div class="form-group row">
                        <label class="col-3 col-form-label">Otras:</label>
                        <div class="col-9 col-form-label">
                          <div class="checkbox-list">
                            <div class="col-md-6">
                              <input type="text" class="form-control" v-model="otras"/>
                              <div class="d-md-none mb-2"></div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>


                  </div>
                </div>
                <!--end::Body-->
              </div>
              <!--end::Card Datos de contacto-->
            </div>
            <!--end::Tab Pane Estructura familiar-->

          </div>

        </div>
      </div>

      <!-- Aqui arriba -->
    </div>
  </div>

</div>

<?= $_REQUEST['id'] ? '<script type="application/javascript"
> var id = ' . $_REQUEST['id'] . '</script>' : '<script type="application/javascript"
>var id = null </script>' ?>