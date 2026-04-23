<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . ';</script>' : '<script>var id = null; </script>' ?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Archivos en proyecto: {{proyecto_inversionista.NOMBRE_PROYECTO}}
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Inversionista: {{proyecto_inversionista.NOMBRE_INVERSIONISTA}}</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-primary font-weight-bold btn-sm ml-2" v-on:click="show_modal_nuevo_archivo('insertar');">
                    <i class="fas fa-plus"></i>
                    Agregar archivo
                </button>
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom">
                <!--begin::Row-->
                <div class="card-body pt-md-10 px-md-15">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-archivos">
                        <thead>
                            <tr>
                                <th>Creado</th>
                                <th>Título</th>
                                <th>Descripcion</th>
                                <th>Archivo</th>
                                <th></th>
                            </tr>
                        </thead>
                    </table>
                    <!--end: Datatable-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <!-- Modal-->
    <div class="modal fade" id="modal-nuevo-archivo" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-inversionista-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-archivo-label">Agregar archivo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Archivo:</label>
                        <div class="col-9">
                            <div v-show="!archivo_a_editar.ARCHIVO" id="dropzone_archivo" class="dropzone dropzone-default dropzone-primary dz-clickable p-0">
                                <div class="dropzone-msg dz-message needsclick">
                                    <h3 class="dropzone-msg-title">
                                        Tu Archivo Excel
                                    </h3>
                                    <span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
                                </div>
                            </div>
                            <div v-show="archivo_a_editar.ARCHIVO" class="">
                                <div class="d-flex flex-column align-items-center">
                                    <a v-on:click="archivo_a_editar.ARCHIVO = ''" class="btn btn-text-warning btn-hover-light-warning font-weight-bold mb-5 font-size-lg">Reemplazar</a>
                                    <!--begin: Icon-->
                                    <img alt="" class="max-h-65px" src="assets/media/svg/files/doc.svg">
                                    <!--end: Icon-->
                                    <!--begin: Tite-->
                                    <a href="#" class="text-dark-75 font-weight-bold mt-5 font-size-lg">Ver archivo</a>
                                    <!--end: Tite-->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Titulo:</label>
                        <div class="col-9">
                            <input v-model.trim="archivo_a_editar.TITULO" class="form-control" type="text" id="titulo">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label" for="descripcion">Descripción: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <textarea v-model.trim="archivo_a_editar.DESCRIPCION" class="form-control" type="text" id="titulo" placeholder="Máximo 100 carácteres" rows="5">
                                </textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
                        Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="guardar_archivo()" id="modal-nuevo-archivo-boton">
                        Agregar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>