<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                <!--begin::Details-->
                <div class="d-flex align-items-center flex-wrap mr-2">
                    <!--begin::Title-->
                    <a @click="cambiar_tab_paginacion" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
                        <i class="far fa-caret-square-left"></i>
                    </a>
                    <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                        Generar URLs Empresariales
                    </h5>
                    <!--end::Title-->
                    <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                    <span class="text-muted font-weight-bold mr-4">Crea URLs para redirigir hacia un usuario empresarial de BUZZ</span>
                </div>
                <!--end::Details-->
                <!--begin::Toolbar-->
                <div class="d-flex align-items-center">
                    <!--begin::Dropdown-->
                    <button type="button" id="export_excel" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
                            <i class="fas fa-download"></i>
                    </button>
                    <!--end::Dropdown-->
                    <!-- button save -->
                    <button type="button" @click="actualizar_impresa_valor()" data-toggle="tooltip" data-placement="top" data-original-title="Guardar cambios" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
                            <i class="fas fa-save"></i>
                    </button>
                    <!--end::Dropdown-->
                    <a @click="showModalgenerarURLs()" class="btn btn-success btn-sm">
                        <i class="ki ki-plus icon-sm"></i> Generar más URLs
                    </a>
                    <!--end::Actions-->
                </div>
                <!--end::Toolbar-->
            </div>
    </div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-body pt-md-10 px-md-15">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-buzz-urls" width="100%">
						<thead>
							<tr>
								<th>ID</th>
								<th>URL</th>
								<th>Empresa</th>
                                <th>Código QR</th>
                                <th>Impresa</th>
                                <th>Perdida</th>
                                <th>Entregada</th>
                                <th>Tipo</th>
							</tr>
						</thead>
					</table>
					<!--end: Datatable-->
                    
				</div>	
                		
			</div>
			<!--end::Card-->
		</div>
        
		<!--end::Container-->
	</div>
	<!--end::Entry-->

    <!-- Modal-->
    <div class="modal fade" id="modal-qr" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-qr-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-qr-label">Código QR para {{claveModal}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">

                    <div id="qr-buzz-url" class="d-flex justify-content-center"></div> 
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" @click="descargarQR()">
                        Descargar QR
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal-->
    <div class="modal fade" id="modal-add-urls" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-add-urls-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-add-urls-label">Generar más URLs</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group row mx-5">
                        <label class="col-form-label">Número de URLs a generar: </label>
                        <input type="number" class="form-control" v-model="cantidad">					

                    </div>

                    <div class="form-group row mx-5">
                        <label class="col-form-label">Empresa: </label>
                        <select class="form-control" v-model="selectedEmpresa" @change="seleccionarEmpresa(selectedEmpresa)">
                            <option value="" disabled>Selecciona una empresa</option>
                            <option v-for="empresa in empresas" :value="empresa.ID">{{ empresa.NOMBRE }}</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" @click="generarURLs()">
                        Generar
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

