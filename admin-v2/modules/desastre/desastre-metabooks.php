<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Metabooks
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
        </div>
</div>

<div class="content" id="vue-content" v-cloak>
	<!--begin::Entry-->
	<div class="">
		<!--begin::Container-->
		<div class="container"> 
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="container">
					<div class="row">
						<div class="col-sm mt-6">
							<label class="ml-1"><b>Buscar por: </b></label>
						    <select v-model="op_tipo_busqueda" class="form-control" id="select_busqueda">
						      	<option value="isbn">Búsqueda por ISBN</option>
								<option value="titulo" >Búsqueda por título</option>
								<option value="editorial" >Búsqueda de Editorial</option>
								<option value="autor" >Búsqueda de Autor</option>
								<option value="keywords" >Búsqueda por palabras clave</option>
						    </select>
						    <div v-show="op_tipo_busqueda == 'titulo'">
						    	<div class="mt-3 ml-1">
							    	<label for="checkbox">Agregar autor: </label>
						    		<input type="checkbox" id="checkbox" v-model="add_autor">
							    </div>
							    <div class="mt-1 ml-1">
							    	<label for="checkbox">Agregar Editorial: </label>
						    		<input type="checkbox" id="checkbox" v-model="add_editorial">
							    </div>
						    </div>
						</div>
						<div class="col-sm mt-6">
							<label class="ml-1"><b>Busqueda: </b></label>
							<input type="text" v-model="busqueda" class="form-control" @keyup.Enter="obtener_busqueda()" />

							<div v-show="add_autor == true" class="mt-2">
								<label class="ml-1"><b>Autor: </b></label>
								<input type="text" v-model="busqueda_autor" class="form-control" />
							</div>

							<div v-show="add_editorial == true" class="mt-2">
								<label class="ml-1"><b>Editorial: </b></label>
								<input type="text" v-model="busqueda_editorial" class="form-control" />
							</div>
							
							<div class="mt-3">
								<button class="btn btn-primary btn-primary--icon mr-3" @click="obtener_busqueda()">
									<span>
										<i class="la la-search"></i>
										<span>Buscar</span>
									</span>
								</button>
								<button class="btn btn-secondary btn-primary--icon" @click="limpiar_campos()">
									<span>
										<i class="fas fa-eraser"></i>
										<span>Limpiar</span>
									</span>
								</button>
							</div>
						</div>
					</div>
				</div>

				<div class="container">
					<!--begin: Datatable-->
					<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-resultados">
						<thead>
							<tr>
								<th>Titulo</th>
								<th>ISBN</th>
								<th>Autor</th>
								<th>Editorial</th>
								<th>Fecha de publicación</th>
								<th>Cubierta</th>
							</tr>
						</thead>
					</table>
					<!--end: Datatable-->		
				</div>
			</div>			

		</div>
			<!--end::Card-->
	</div>
		<!--end::Container-->
</div>
	<!--end::Entry-->