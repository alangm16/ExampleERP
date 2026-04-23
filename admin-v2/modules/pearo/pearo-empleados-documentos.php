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
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    <?= $VISTA->VISTA; ?>
                </h5>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <a v-bind:href="'./?view=pearo-crear-empresa&menu=pearo-crear-empleado&id_empresa='+
                    id_empresa" class="text-dark-50 font-weight-bold"id="kt_subheader_total">{{ empresa }}</a>
                </div>
                <!--end::Search Form-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search-->
				<div class="input-group input-group-sm input-group-solid max-w-175px">
				<input id="searchOuter" type="text" class="form-control pl-4" placeholder="Buscar" />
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
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="show_modal_nuevo_archivo('insertar');">
                    <i class="icon text-dark-50 fas fa-plus"></i> Agregar documento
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
                <!--begin::Card header-->
                <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                    <!--begin::Toolbar-->
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                            <!--begin::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a href="?view=pearo-crear-empleado&menu=pearo-empleados-documentos&id_empleado=<?php echo($_REQUEST['id_empleado'])?>" class="nav-link">
                                    <span class="nav-icon">
                                        <i class="flaticon-edit-1"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Datos Geneales</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a href="#" class="nav-link active" data-toggle="tab">
                                    <span class="nav-icon">
                                        <i class="fas fa-list"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Documentos</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
							<li class="nav-item mr-3">
								<a href="?view=pearo-empleados-activos-asignados&menu=pearo-crear-empleado&id_empleado=<?php echo($_REQUEST['id_empleado'])?>" class="nav-link">
									<span class="nav-icon">
										<i class="fas fa-list"></i>
									</span>
									<span class="nav-text font-size-lg">Activos Asignados</span>
								</a>
							</li>
							<!--end::Item-->
                        </ul>
                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Card header-->
                <!--begin::Card body-->
                <form class="form" id="kt_form">
                    <div class="tab-content">
                        <!--begin::Tab-->
                        <div class="tab-pane show active px-7" role="tabpanel">
                            <!--begin::Row-->
                            <div class="card-body">
                                <!--begin: Datatable-->
                                <table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-documentos">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>NOMBRE</th>
                                            <th>ARCHIVO</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                </table>
                                <!--end: Datatable-->
                            </div>
                            <!--end::Row-->
                        </div>
                        <!--end::Tab-->
                    </div>
                </form>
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
                    <h5 class="modal-title" id="modal-nuevo-archivo-label">Agregar documento</h5>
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
                                        Tu Archivo PDF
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
                        <label class="col-3 col-form-label">Documento:</label>
                        <div class="col-9">
                            <select  v-model="documento" class="form-control form-control-lg">
                                <option>CV</option>
                                <option>INE</option>
                                <option>NSS</option>
                                <option>INFONAVIT - Aviso de retención de descuentos</option>
                                <option>CURP</option>
                                <option>RFC</option>
                                <option>Comprobación de antecedentes</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-dismiss="modal">
                     Cancelar
                    </button>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="guardar_archivo()" id="modal-nuevo-archivo-boton">
                     Agregar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal -->
 
</div>
<?= $_REQUEST['id_empleado'] ? '<script>var id_empleado = '.$_REQUEST['id_empleado'].'</script>' : '<script>var id_empleado = null </script>'?>; 