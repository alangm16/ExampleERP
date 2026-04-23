<?= $_REQUEST['id'] ? '<script>var id = ' . $_REQUEST['id'] . '</script>' : '<script>var id = null </script>' ?>
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
                </h5>
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{vacante.TITULO}}</span>
                </div>
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
                <!--end::Separator-->
                <span class="text-dark-50 font-weight-bold mt-2 mb-2 mr-5" id="kt_subheader_total">Oferta</span>
                <!--end::Search Form-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--begin::Search-->
				<div class="input-group input-group-sm input-group-solid  max-w-175px">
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
            <!--end::Info-->
            <!--begin::Toolbar-->
            <!-- <div class="d-flex align-items-center">
                <button type="button" class="btn btn-primary btn-sm font-weight-bold" data-toggle="modal" data-target="#modal-nueva-solicitud">
                    <i class="fas fa-plus"></i>
                    Agregar candidato
                </button>
            </div> -->
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid flex-column">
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
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=pearo-vacante&id=<?= $_REQUEST['id']; ?>&id_empresa=<?= $_REQUEST['id_empresa']; ?>">
                                    <span class="nav-icon">
                                        <i class="flaticon-edit-1"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Datos generales</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link active" href="#solicitudes">
                                    <span class="nav-icon">
                                        <i class="fas fa-clipboard-list"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Solicitudes</span>
                                </a>
                            </li>
                            <!--end::Item-->
                        </ul>
                    </div>
                    <!--end::Toolbar-->
                </div>
                <div class="card-body pt-4 px-10">
                    <!-- Tabs fases de contratación Start-->
                    <ul class="nav nav-tabs mb-5">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="?view=pearo-vacante-solicitudes&pearo-vacantes&id=<?php echo $_REQUEST['id'];?>&id_empresa=<?php echo $_REQUEST['id_empresa']; ?>">Todos</a>
                        </li>
                        <li>
                            <div v-if="vacante.FASE_BACKGROUND_CH == 'Candidatos'">
                                <a class="nav-link btn btn-light-warning" :href="'?view=pearo-vacantes-solicitudes-fase0&id=<?php echo $_REQUEST['id'];?>&id_empresa=<?php echo $_REQUEST['id_empresa']; ?>'">Candidatos</a>
                            </div>
                            <div v-else>
                                <a class="nav-link" :href="'?view=pearo-vacantes-solicitudes-fase0&id=<?php echo $_REQUEST['id'];?>&id_empresa=<?php echo $_REQUEST['id_empresa']; ?>'">Candidatos</a>
                            </div>
                        </li>
                        <li class="nav-item" v-for="(paso, index) in fasesVacante">
                            <div v-if="vistaAct == paso.ID_FASE">
                                <div v-if="vacante.FASE_BACKGROUND_CH == paso.NOMBRE">
                                    <a class="nav-link active btn btn-light-warning" :href="'?view=pearo-vacantes-solicitudes-fase'+paso.ID_FASE+'&id=<?php echo $_REQUEST['id'];?>&id_empresa=<?php echo $_REQUEST['id_empresa']; ?>'">{{paso.NOMBRE}}</a>
                                </div>
                                <div v-else>
                                    <a class="nav-link active" :href="'?view=pearo-vacantes-solicitudes-fase'+paso.ID_FASE+'&id=<?php echo $_REQUEST['id'];?>&id_empresa=<?php echo $_REQUEST['id_empresa']; ?>'">{{paso.NOMBRE}}</a>
                                </div>
                            </div>                            
                           	<div v-else-if="paso.ID_FASE == -1">
                               <div v-if="vacante.FASE_BACKGROUND_CH == paso.NOMBRE">
                                    <a class="nav-link btn btn-light-warning" :href="'?view=pearo-vacantes-solicitudes-fase-personalizada&permalink='+paso.PERMALINK+'&id=<?php echo $_REQUEST['id'];?>&id_empresa=<?php echo $_REQUEST['id_empresa']; ?>'">{{paso.NOMBRE}}</a>
                                </div>
                                <div v-else>
                                    <a class="nav-link" :href="'?view=pearo-vacantes-solicitudes-fase-personalizada&permalink='+paso.PERMALINK+'&id=<?php echo $_REQUEST['id'];?>&id_empresa=<?php echo $_REQUEST['id_empresa']; ?>'">{{paso.NOMBRE}}</a>
                                </div>
                        	</div>
                        	<div v-else>
                                <div v-if="paso.ID_FASE != 0">
                                    <div v-if="vacante.FASE_BACKGROUND_CH == paso.NOMBRE">
                                        <a class="nav-link btn btn-light-warning" :href="'?view=pearo-vacantes-solicitudes-fase'+paso.ID_FASE+'&id=<?php echo $_REQUEST['id'];?>&id_empresa=<?php echo $_REQUEST['id_empresa']; ?>'">{{paso.NOMBRE}}</a>
                                    </div>
                                    <div v-else>
                                        <a class="nav-link" :href="'?view=pearo-vacantes-solicitudes-fase'+paso.ID_FASE+'&id=<?php echo $_REQUEST['id'];?>&id_empresa=<?php echo $_REQUEST['id_empresa']; ?>'">{{paso.NOMBRE}}</a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <!-- Tabs fases de contratación End-->
                    <div class="card card-custom px-3 py-5" style="display: inline-block; width: 100%" id="acciones-en-lote">
				        <label><b>Acciones en lote:&nbsp;&nbsp;&nbsp;</b></label>
				        <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" type="button" @click="mover_en_lote">
                        <i class="icon text-dark-50 fas fa-exchange-alt"></i>Modificar Fase
				        </a>
			        </div>                        
                    <!--begin: Datatable-->
                    <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-vacante-solicitudes" width="100%">
                        <thead>
                            <tr>
                                <th></th>
								<th></th>                                     
                                <th>Empleado(Correo)</th>
                                <th>Estatus</th>
                                <th>Fecha</th>
                                <th>Último Contacto</th>
                                <th>Comentarios</th>
                                <th>Dirección</th>
                                <th>Pais</th>
                                <th>Acciones</th>
                                <th>Archivos</th>
                                <th>Oferta</th>
                            </tr>
                        </thead>
                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!--end::Entry-->
    <!-- Modal-->
	<div class="modal fade" id="modal-editar-solicitud" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-vacante-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-editar-solicitud-label">Editar solicitud</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Estatus solicitud</label>
                        <div class="col-9">
                            <div class="input-group">
                                <select v-model="solicitud.ID_STATUS" class="form-control"> 
                                    <option v-for="s in status" :value="s.ID">{{s.STATUS}}</option>
                                </select>
                            </div>		
                        </div>
					</div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Comentarios</label>
                        <div class="col-9">
                            <div class="input-group">
                                <textarea v-model.trim="solicitud.COMENTARIOS" class="form-control" type="text" rows="5"> </textarea>
                            </div>		
                        </div>
                    </div>	
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Último contacto</label>
                        <div class="col-9">
                            <input v-model="solicitud.ULTIMO_CONTACTO" class="form-control" type="datetime-local" />	
                        </div>
                    </div>				
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-dismiss="modal">
                    <i class="icon text-dark-50 la la-times-circle-o"></i> Cancelar
                    </button>
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="editar_solicitud()">
                    <i class="icon text-dark-50 fas fa-save"></i> Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
	<div class="modal fade" id="modal-nueva-solicitud" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nueva-solicitud-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nueva-solicitud-label">Agregar solicitud</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-group row align-items-center">
						<label class="col-3 col-form-label">Empleados</label>
						<div class="col-9">
							<div class="radio-inline">
								<label class="radio">
									<input type="radio" value="registrados" v-model="op_nuevo_empleado"/>
									<span></span>
									Registrados
								</label>
								<label class="radio">
									<input type="radio" value="nuevo" v-model="op_nuevo_empleado"/>
									<span></span>
									Nuevo
								</label>
							</div>
						</div>
					</div>				
					<div v-if="op_nuevo_empleado === 'registrados'" class="form-group row">
						<label class="col-3 col-form-label">Registrados</label>
						<div class="col-9">
							<select class="form-control custom-select" id="select_empleados" v-model="op_nuevo_empleado" style="width: 100%">
								<option v-for="empleado in empleados" :value="empleado.ID">{{ empleado.ID + ". " + empleado.EMAIL}}</option>
							</select>
						</div>
					</div>
					<div v-if="op_nuevo_empleado === 'nuevo'">
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model.trim="solicitud.NOMBRE" class="form-control" type="text">
								</div>		
							</div>
						</div>
                        <div class="form-group row">
							<label class="col-3 col-form-label">Email</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model.trim="solicitud.EMAIL" class="form-control" type="text">
								</div>		
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Telefono</label>
							<div class="col-9">
								<div class="input-group">
									<input v-model.trim="solicitud.TELEFONO" class="form-control" type="text">
								</div>		
							</div>
						</div>
                        <div class="form-group row">
							<label class="col-3 col-form-label">Fecha de nacimiento</label>
							<div class="col-9">
                            <div class="input-group">
									<input v-model.trim="solicitud.FECHA_NACIMIEMTO" class="form-control" type="date">
								</div>		
							</div>
						</div>
					</div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Estatus solicitud</label>
                        <div class="col-9">
                            <div class="input-group">
                                <select v-model="solicitud.ID_STATUS" class="form-control"> 
                                    <option v-for="s in status" :value="s.ID">{{s.STATUS}}</option>
                                </select>
                            </div>		
                        </div>
					</div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label">Comentarios</label>
                        <div class="col-9">
                            <div class="input-group">
                                <textarea v-model.trim="solicitud.COMENTARIOS" class="form-control" type="text" rows="5"> </textarea>
                            </div>		
                        </div>
                    </div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
					<button type="button" class="btn btn-primary" v-on:click="guardar_solicitud()">
						Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
    <!-- Modal-->
    <div class="modal fade" id="modal-documentos" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-documentos-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
				<h5 class="modal-title" id="modal-documentos-label">Archivos del aplicante</h5>
					<button type="button" class="close" v-on:click="cerrar()">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" id="botonCP" v-on:click="obtenerCP()">
                    <i class="icon text-dark-50 la la-file-text-o"></i> Carta de Presentación
					</button>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" id="botonCV" v-on:click="obtenerCV()">
                    <i class="icon text-dark-50 la la-file-text-o"></i>CV
					</button>
				</div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="cerrar()">
                    <i class="icon text-dark-50 la la-times-circle-o"></i>Cerrar
					</button>
				</div>
			</div>
		</div>
	</div>
    <!--Modal-->
    <!-- Modal elegir fase-->
    <div class="modal fade" id="modal-fase" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-fase-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
				<h5 class="modal-title" id="modal-documentos-label">Modificar fase</h5>
					<button type="button" class="close" v-on:click="cerrar()">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <h6>Modificar la fase de contratación de la solicitud</h6>
                    <!-- <div class="form-check" v-for="(paso, index) in fasesVacante">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="radioFase" :value="paso.ID_FASE">
                        <label class="form-check-label" for="radioFase">
                            {{paso.NOMBRE}}
                        </label>
                    </div> -->
                    <select class="custom-select" aria-label="multiple select example" v-model="faseSolicitudSingle">
                        <option value="null">Selecciona una fase para mover la solicitud</option>                  
                        <option v-if="paso.ID_FASE==0" v-for="(paso, index) in fasesVacante" :value="8">{{paso.NOMBRE}}</option>
                        <option v-if="paso.ID_FASE==-1" v-for="(paso, index) in fasesVacante" :value="paso.PERMALINK">{{paso.NOMBRE}}</option>
                        <option v-if="paso.ID_FASE!=-1 && paso.ID_FASE!=0" v-for="(paso, index) in fasesVacante" :value="paso.ID_FASE">{{paso.NOMBRE}}</option>
                    </select>	
				</div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-dismiss="modal">
                    <i class="icon text-dark-50 la la-times-circle-o"></i> Cancelar
                    </button>
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="actualizarFaseSolicitud()">
                    <i class="icon text-dark-50 fas fa-save"></i> Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
    <!--Modal-->
        <!--Modal para Cambio Fase en Lote-->
        <div class="modal fade" id="modal-fase-lote" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-fase-lote-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
				<h5 class="modal-title" id="modal-documentos-label">Modificar fase</h5>
					<button type="button" class="close" v-on:click="cerrar()">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <h6>Modificar la fase de contratación de la solicitud</h6>
                    <!-- <div class="form-check" v-for="(paso, index) in fasesVacante">
                        <input class="form-check-input" type="radio" name="flexRadioDefault" id="radioFase" :value="paso.ID_FASE">
                        <label class="form-check-label" for="radioFase">
                            {{paso.NOMBRE}}
                        </label>
                    </div> -->
                    <select class="custom-select" aria-label="multiple select example" v-model="faseSolicitudLote">
                        <option value="null">Selecciona una fase para mover la solicitud</option>
                        <option v-if="paso.ID_FASE==0" v-for="(paso, index) in fasesVacante" :value="8">{{paso.NOMBRE}}</option>
                        <option v-if="paso.ID_FASE==-1" v-for="(paso, index) in fasesVacante" :value="paso.PERMALINK">{{paso.NOMBRE}}</option>
                        <option v-if="paso.ID_FASE!=-1 && paso.ID_FASE!=0" v-for="(paso, index) in fasesVacante" :value="paso.ID_FASE">{{paso.NOMBRE}}</option>
                    </select>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" data-dismiss="modal">
                    <i class="icon text-dark-50 la la-times-circle-o"></i> Cancelar
                    </button>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="actualizarFaseLote()">
                    <i class="icon text-dark-50 fas fa-save"></i> Guardar
                    </button>
				</div>
			</div>
		</div>
	</div>
    <!--Modal-->
    <!-- Modal oferta solicitud-->
    <div class="modal fade" id="modal-oferta" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-oferta-label" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
				<h5 class="modal-title" id="modal-oferta-label">Oferta del aplicante</h5>
					<button type="button" class="close" v-on:click="cerrar()">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <div class="p-2">
                        <h6 class="text-center">Empleado: {{info_empleado_oferta.NOMBRE}}</h6>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="redactar" v-model="tipo_oferta" name="ofertaRedactar" id="ofertaRedactar">
                            <label class="form-check-label" for="ofertaRedactar">
                                Redactar oferta
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="pdf" v-model="tipo_oferta" name="ofertaPDF" id="ofertaPDF">
                            <label class="form-check-label" for="ofertaPDF">
                                Subir PDF
                            </label>
                        </div>
                    </div>
                    <div v-if="tipo_oferta == 'redactar'">
                        <textarea class="form-control editor" id="txtarea" name="txtarea" v-model="ofertaRedact" rows="10"></textarea>
                    </div>
                    <div v-else-if="tipo_oferta == 'pdf'">
                        <div v-if="fileOferta != null" class="mb-2">
                            <p>Archivo PDF de la oferta actual:</p><a :href="pubic_repo+'/'+fileOferta" target="_blank">{{fileOferta}}</a>
                        </div>
                        <div id="dropzone_archivo" class="dropzone dropzone-default dropzone-primary dz-clickable p-0">
                            <div class="dropzone-msg dz-message needsclick">
                                <h3 class="dropzone-msg-title">
                                    Tu Archivo PDF
                                </h3>
                                <span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
                            </div>
                        </div>
                        <div class="col-12 text-center py-5">
                            <a @click="eliminar_archivo" id="remove_file_dropzone" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
                        </div>
                    </div>
				</div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" v-on:click="cerrar()">
                    <i class="icon text-dark-50 la la-times-circle-o"></i>Cerrar
					</button>
                    <button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="guardarArchivo()">
                    <i class="icon text-dark-50 fas fa-save"></i> Guardar
					</button>
				</div>
			</div>
		</div>
	</div>
    <!--Modal-->
</div>