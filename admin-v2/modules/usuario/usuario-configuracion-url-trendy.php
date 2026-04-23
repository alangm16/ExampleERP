<style>
    .wrap-text {
        width: 10em; 
        word-wrap: break-word;
        white-space: normal;
    },
    .form-element {
        display: block;
        margin-bottom: 15px; /* Opcional, para agregar espacio entre los grupos de formularios */
    }
    .form-group2 {
        margin-bottom: 15px; /* Espacio entre los grupos de formularios */
        display: block;
    }
    .form-group2 label {
        display: block;
        margin-bottom: 5px; /* Espacio entre el label y el select */
    }
</style>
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
                        Administrar Trendy Cards
                    </h5>
                    <!--end::Title-->
                    <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                    <div class="ml-2">
                        <select class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" v-model="selectedFiltro" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un filtro" v-select2-appsearch >
                            <option :value="null"> Todos </option>
                            <option v-for="filtro in lista_filtrado" :value="filtro">{{filtro}}</option>
                        </select>
                    </div>
                    <div class="ml-2">
                        <select class="form-control form-control-sm form-control-solid mr-10 my-auto ml-1" id="empresa-select-filtrado" v-model="selectedEmpresaFiltrado" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un empresa"  >
                            <option v-for="empresa in empresas" :key="empresa.ID" :value="empresa.ID">
                                {{ empresa.NOMBRE }}
                            </option>
                        </select>
                    </div>
                    <button class="btn btn-primary btn-sm" style="margin-left: 20px;" @click="filtrar">FILTRAR</button>
                    <!--begin::Barra de búsqueda-->
                    <div class="ml-5" style="width: 245px;">
                        <div class="input-group input-group-sm">
                            <input type="search" class="form-control" id="customSearch" placeholder="Buscar aquí">
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-search"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <!--end::Barra de búsqueda-->
                </div>
                <!--end::Details-->
                <!--begin::Toolbar-->
                <div class="d-flex align-items-center">
                    <!--begin::Dropdown-->
                    <button type="button" id="export_excel" data-toggle="tooltip" data-placement="top" data-original-title="Descargar Excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
                            <i class="fas fa-download"></i>
                    </button>
                    <!--end::Dropdown-->
                    <!--begin::button save -->
                    <button type="button" @click="actualizar_impresa_valor()" data-toggle="tooltip" data-placement="top" data-original-title="Guardar cambios" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
                            <i class="fas fa-save"></i>
                    </button>
                    <!--end::button save-->
                    <a @click="showModalgenerarURLs()" class="btn btn-success btn-sm">
                        <i class="ki ki-plus icon-sm"></i> Generar más URLs
                    </a>
                    <!--end::Actions-->
                </div>
                <!--end::Toolbar-->
            </div>
    </div>
	<!--begin::Entry-->
	<div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px; align-items: center;">
		<!--begin::Container-->
		<div class="d-flex flex-column-fluid" style="width: 95%;" v-cloak > 
			<!--begin::Card-->
			<div class="card card-custom" style="width: 100%;" >
				<div class="card-body pt-md-10 px-md-15">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-buzz-urls" width="100%">
						<thead>
							<tr>
								<th>ID</th>
								<th>URL</th>
                                <th></th>
								<th>Usuario</th>
                                <th>Empresa</th>
                                <th>Código QR</th>
                                <th>Impresa</th>
                                
                                <th>Entregada</th>
                                
                                <th>Acciones</th>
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
                    <div class="form-group form-group2 row mx-5">
                        <label class="col-form-label">Empresa: </label>
                        <select style="width: 425px;" id="empresa-select-generarURLs" v-model="selectedEmpresaGenerarURLs">
                            <option v-for="empresa in empresas" :key="empresa.ID" :value="empresa.ID">{{ empresa.NOMBRE }}</option>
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
    <!-- Modal-->
    <div class="modal fade" id="modal-conectar-URL" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-add-urls-label">Introduce tus datos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group form-group2 row mx-5">
                        <label class="col-form-label">Empresa: </label>
                        <select style="width: 425px;" id="empresa-select-conectar" v-model="selectedEmpresaConectar">
                            <option v-for="empresa in empresas" :key="empresa.ID" :value="empresa.ID">{{ empresa.NOMBRE }}</option>
                        </select>
                    </div>
                    <div class="form-group row mx-5">
                        <label>E-mail:</label>
                        <select style="width: 425px;" id="usuario-select" v-model="selectedUsuario">
                            <option v-for="usuario in usuarios" :key="usuario.ID" :value="usuario.ID">{{ usuario.EMAIL }}</option>
                        </select>
                    </div>
                    <div class="form-group form-group2 row mx-5">
                        <label class="col-form-label">Código único</label>
                        <input class="form-control" v-model="clave" :value="clave" disabled />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" @click="saveTrendyCard()">
                        Conectar
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

