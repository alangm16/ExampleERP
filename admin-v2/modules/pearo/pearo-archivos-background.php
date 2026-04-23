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
        <!--begin::Separator-->
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
        <!--end::Search Form-->
      </div>
      <!--end::Details-->
      <!--begin::Toolbar-->
      <div class="d-flex align-items-center ">
        <!--begin::Search-->
				<div class="input-group input-group-sm input-group-solid  mt-2 mb-2 mr-5 max-w-175px">
				<input id="searchOuter" type="text" class="form-control pl-4" placeholder="Buscar documento" />
				<div class="input-group-append">
					<span class="input-group-text">
						<span class="svg-icon svg-icon-md">
							<!--begin::Svg Icon | path:assets/media/svg/icons/General/Search.svg-->
							<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
								<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
									<rect x="0" y="0" width="24" height="24" />
									<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
									<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero" />
								</g>
							</svg>
							<!--end::Svg Icon-->
						</span>
					</span>
				</div>
			</div>
			<!--end::Search-->
      <!--begin::Separator-->
      <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
        <a type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-light ml-2" @click="nuevo_documento()" ><i class="fas flaticon2-sheet text-dark-50"></i> Nuevo documento</a>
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
                <!-- <li class="nav-item mb-2">
                  <a href="?view=pearo-documentacion-background&id=<?php echo $_REQUEST['id']; ?>" class="nav-link py-4" data-toggle="tooltip" data-placement="right">
                    <span class="navi-icon mr-2">
                      <i class="far flaticon2-document"></i>
                    </span>
                    <span class="nav-text font-size-lg">Documentacion</span>
                  </a>
                </li> -->

                <li class="nav-item mb-2 ">
                  <a class="nav-link py-4 active" data-toggle="tab" href="#documentos">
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
            <!-- begin:: TabPane Documentos -->
            <div class="tab-pane fade show active" id="documentos" role="tabpanel" aria-labelledby="documentos">

              <div class="card card-custom" id="documentos">

                <div class="card-body">
                  <div class="row justify-content-center">
                    <div class="container" v-cloak>
                      <div class="card-body pt-md-10 px-md-15">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable  display nowrap" id="datatable-background-archivos" width="100%">
                          <thead class="text-center">
                            <tr>
                              <th>Nombre del documento</th>
                              <th>Fecha</th>
                              <th>Usuario</th>
                              <th>Comentario</th>
                              <th>Archivo</th>
                              <th>Acciones</th>
                            </tr>
                          </thead>
                        </table>
                        <!--end: Datatable-->
                      </div>
                      <!--end::Card-->
                    </div>
                  </div>
                </div>

                <!--end::Card-->
              </div>
            </div>
            <!-- End:: TabPane Documentos -->

          </div>

        </div>
      </div>

      <!-- Aqui arriba -->
    </div>
  </div>

  <div class="modal fade" id="modal-steps" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-steps-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-servicio-label">Adjuntar Documento </h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                           <div class="form-group row">
															<div class="col-md-12">
																<button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
													            <div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_2">
													              <div class="dropzone-msg dz-message needsclick">
													                <h3 class="dropzone-msg-title">Suelta tu documento aquí o haz clic para cargar.</h3>
													              </div>
													            </div>
															</div>											
														</div>

                            <div class="form-group row" v-if="!checkbox">
                                <label class="col-3 col-form-label text-lg-right text-left">Nombre del Documento: </label>
                                <div class="col-9">
                                  <div class="input-group">
                                    <select class="form-control datatable-input" v-model="nombreArchivo"  class="form-control">
                                      <option disabled value="">Seleccione un elemento</option>
                                      <option v-for="doc in documentos">{{doc}}</option>
                                    </select>
                                  </div>
                                  <div class="form-check row mb-5 p-5">
                                  <label class="form-check-label " for="flexCheckDefault">
                                          Otro 
                                    </label>
                                    <input class="form-check-input col-2" type="checkbox" v-model="checkbox" id="flexCheckDefault"  >
															  </div>
                              </div>
                              </div>
				                    <div class="form-group row" v-else>
                              <label class="col-3 col-form-label text-lg-right text-left">Nombre del Documento: </label>
                                  <div class="col-9">
                                    <input type="text" id="textNombre" v-model="nombreArchivo" class="form-control">
                                    <div class="form-check row mb-5 p-5">
                                  <label class="form-check-label " for="flexCheckDefault">
                                          Otro 
                                    </label>
                                    <input class="form-check-input col-2" type="checkbox" v-model="checkbox" id="flexCheckDefault"  >
															  </div>
                                  </div>
														</div>  


                                         
														<div class="form-group row">
															<label class="col-form-label col-3 text-lg-right text-left">Comentario del documento:</label>
																<div class="col-9">
																	<input type="text" id="textNota" v-model="notaArchivo" class="form-control">
																</div>
														</div>
                                    			
				</div>
				<div class="modal-footer">
					<div >
            <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-dismiss="modal">
            <i class="icon text-dark-50 la la-times-circle-o"></i> Cancelar
            </button>
						<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="insertar_archivo">
            <i class="icon text-dark-50 fas fa-save"></i> Guardar
            </button>
					</div>
				</div>
			</div>
		</div>
	</div>

  <div class="modal fade" id="modal-steps-editar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-steps-editar-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-servicio-label">Editar Documento </h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-grid gap-2">
      
                            <div class="form-group row">
															<div class="col-md-12">
																<button id="clear-dropzone" class="btn btn-danger d-none"><i class="ft-trash"></i>Clear Dropzone</button>
													            <div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_3">
													              <div class="dropzone-msg dz-message needsclick">
													                <h3 class="dropzone-msg-title">Suelta tu documento aquí o haz clic para cargar.</h3>
													              </div>
													            </div>
														    </div>											
														</div>
                            

                            <div class="form-group row" v-if="!checkbox">
                                <label class="col-3 col-form-label text-lg-right text-left">Nombre del Documento: </label>
                                <div class="col-9">
                                  <div class="input-group">
                                    <select class="form-control datatable-input" v-model="documento_a_editar.NOMBRE_DOCUMENTO"  class="form-control">
                                      <option disabled value="">Seleccione un elemento</option>
                                      <option v-for="doc in documentos">{{doc}}</option>
                                    </select>
                                  </div>
                                  <div class="form-check row mb-5 p-5">
                                  <label class="form-check-label " for="flexCheckDefault">
                                          Otro 
                                    </label>
                                    <input class="form-check-input col-2" type="checkbox" v-model="checkbox" id="flexCheckDefault"  >
															  </div>
                                </div>
                            </div>
                            <div class="form-group row" v-else>
                                <label class="col-3 col-form-label text-lg-right text-left">Nombre del Documento: </label>
																<div class="col-9">
																	<input type="text" id="textNombre" v-model="documento_a_editar.NOMBRE_DOCUMENTO" class="form-control">
                                  <div class="form-check row mb-5 p-5">
                                  <label class="form-check-label " for="flexCheckDefault">
                                          Otro 
                                    </label>
                                    <input class="form-check-input col-2" type="checkbox" v-model="checkbox" id="flexCheckDefault"  >
															  </div>
																</div>
                            </div>

														<div class="form-group row">
															<label class="col-form-label col-3 text-lg-right text-left">Comentario del documento:</label>
																<div class="col-9">
																	<input type="text" id="textNota" v-model="documento_a_editar.COMENTARIOS" class="form-control">
																</div>
														</div>
                                    			
				</div>
				<div class="modal-footer">
					<div >
						<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-dismiss="modal">
            <i class="icon text-dark-50 la la-times-circle-o"></i> Cancelar
            </button>
						<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="editar_archivo">
            <i class="icon text-dark-50 fas fa-save"></i> Guardar
            </button>
					</div>
				</div>
			</div>
		</div>
	</div>

</div>

<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>