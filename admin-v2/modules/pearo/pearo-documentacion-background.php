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
        <span class="text-dark font-weight-bold mt-2 mb-2 mr-5" id="kt_subheader_total">Comprobación de Antecedentes&nbsp;&nbsp;&nbsp;&nbsp;</span>
        <!--end::Title-->
        <!--begin::Separator-->
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
        <!--end::Separator-->
        <!--begin::Search Form-->
        <div class="d-flex align-items-center" id="kt_subheader_search">
          <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Documentacion</span>
        </div>
        <!--end::Search Form-->
      </div>
      <!--end::Details-->
      <!--begin::Toolbar-->
      <div class="d-flex align-items-center">
        <a type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" href="?view=pearo-archivos-background-nuevo&menu=pearo-archivos-background-nuevo&id=<?php echo $_REQUEST['id']; ?>"><i class="fas flaticon2-sheet text-dark-50"></i> Nuevo documento</a>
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
                    <span class="navi-text font-size-lg">Imagenes</span>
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
                  <a href="?view=pearo-aspectos-culturales-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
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
                <li class="nav-item mb-2">
                  <a href="?view=pearo-documentacion-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4 active" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-document"></i>
                    </span>
                    <span class="nav-text font-size-lg">Documentacion</span>
                  </a>
                </li>

                <li class="nav-item mb-2">
                  <a class="nav-link py-4" data-toggle="tooltip" href="?view=pearo-archivos-background&id=<?php echo $_REQUEST['id']; ?>">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-sheet"></i>
                    </span>
                    <span class="navi-text font-size-lg">Documentos</span>
                  </a>
                </li>
                <li class="nav-item mb-2">
                  <a href="?view=pearo-notas-background&menu=pearo-notas-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">

                    <span class="navi-icon mr-2">
                      <i class="fas fa-clipboard-list"></i>
                    </span>
                    <span class="navi-text font-size-lg">Notas</span>

                  </a>
                </li>
              </ul>
            </div>
          </div>

        </div>
        <div class="col-md-7 col-xl-9" id="">

          <div class="tab-content">
            <!--begin:: TabPane Documentacion--->
            <div class="tab-pane fade show active" id="documentacion" role="tabpanel" aria-labelledby="documentacion">

              <div class="card card-custom" id="documentacion">
                <!--begin::Header-->
                <div class="card-header py-3">
                  <h3 class="card-title d-flex align-items-start justify-content-center flex-column">
                    <span class="card-label font-weight-bolder text-dark">Documentacion</span>
                  </h3>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body">
                  <div class="row justify-content-center">
                    <div class="col-10">

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-6">
                          <h2>Documentacion</h2>

                        </div>
                        <div class="col-6">
                          <h2>Referencia</h2>
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>Acta de nacimiento</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>Acta de matrimonio</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>Acta de Credencial INE</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>Comrpobante de domicilio</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>Numero de seguro social</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>R.F.C</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>CURP</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>Certificados de estudio</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>Licencia de manejo</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>Carta de no antecedentes penales</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                      <!--begin::Group-->
                      <div class="form-group row">
                        <div class="col-4">
                          <p>Cartas de recomendacion laborales</p>
                        </div>
                        <div class="col-7">
                          <label>Referencia</label>
                          <input type="file" class="form-control" />
                        </div>
                      </div>
                      <!--end::Group-->

                    </div>
                  </div>
                </div>
                <!--end::Body-->
              </div>
              <!--end::Card Datos de contacto-->
            </div>
            <!--end::Tab Documentacion-->

          </div>

        </div>
      </div>

      <!-- Aqui arriba -->
    </div>
  </div>

</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>