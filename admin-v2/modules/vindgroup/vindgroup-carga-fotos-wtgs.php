
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Carga de fotos
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total"></span>
				</div>
				<!--end::Search Form-->
				
			</div>
			<div v-if="bandFotos == true"  class="d-flex align-items-center">
					<div class="dropdown dropdown-inline ml-2">
						<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="modal" data-target="#modal-cargar-fotos">
							Cargar fotos
						</button>						
					</div>
				</div>
			<!--end::Details-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card body-->
				<div class="card-body">
					<div class="tab-content pt-5">
						<!--begin::Tab Content-->
						<div v-if="bandFotos == true" class="tab-pane active" id="kt_apps_contacts_view_tab_2" role="tabpanel">
							<div class="row">
								<div class="col-md-3 col-xxl-3 col-lg-3"  v-for="(imagen, index) in filenames">
									<!--begin::Card-->
									<div class="card card-custom card-shadowless">
										<div class="card-body p-0">
											<!--begin::Image-->
											<div class="overlay">
												<div class="overlay-wrapper rounded bg-light text-center">
													<img :src="base + imagen" alt="" class="mw-100">
												</div>												
											</div>
											<!--end::Image-->
											<!--begin::Details-->	
											<div class="text-center mt-5 mb-md-0 mb-lg-5 mb-md-0 mb-lg-5 mb-lg-0 mb-5 d-flex flex-column">
												<a href="#" class="font-size-h5 font-weight-bolder text-dark-75 text-hover-primary mb-1"></a>
												<span class="font-size-lg"></span>
											</div>										
											<!--end::Details-->
										</div>
									</div>
									<!--end::Card-->
								</div>								
							</div>
						</div>
						<div v-else>
							<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
								No hay fotos disponibles para su carga.
							</h5>
						</div>
						<!--end::Tab Content-->
					</div>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<div class="modal fade text-left" id="modal-cargar-fotos" tabindex="-1" role="dialog"  aria-modal="false">
	        <div class="modal-dialog " role="document">
	            <div class="modal-content">
	                <div class="modal-header">
	                   <h4 class="modal-title" >Clasificar Fotos</h4>
	                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                        <span aria-hidden="true">×</span>
	                    </button>
	                </div>
	                <div class="modal-body">
						<div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">Parque</label>
							<div class="col-9">
								<select id="selectParque" class="form-control custom-select w-100" style="width: 25em;" v-model="parque">
									<option v-for="pq in parques" v-bind:value="pq.ID">{{pq.ID}} - {{pq.PARQUE}}</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">Proyecto</label>
							<div class="col-9">
								<select id="selectProyecto" class="form-control custom-select" style="width: 25em;" v-model="proyecto" @change="obtener_wtgs()">
									<option v-for="p in proyectos" v-bind:value="p.ID">{{p.ID}} - {{p.NOMBRE}}</option>
								</select>
							</div>
						</div>
						<div class="form-group row justify-content-center">
	                        <label class="col-form-label col-5 text-center"><input v-model="wtg" type="checkbox" name="checkbox1" class="mr-2"><span></span>¿Clasificar por WTG?</label>
	                    </div>
	                    <div v-if="wtg" class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">WTG</label>
							<div class="col-9">
								<select id="selectAero" class="form-control custom-select w-100" style="width: 25em;" v-model="aero">
									<option v-for="a in aeros" v-bind:value="a.ID">{{a.ID}} - {{a.NOMBRE}}</option>
								</select>
							</div>
						</div>
	                </div>
	                <div class="modal-footer">
	                    <button type="button" id="refresh" class="btn grey btn-secondary" data-dismiss="modal">Cancelar</button>
	                    <button type="button" id="refresh" class="btn grey btn-primary"  v-on:click="guardarImagenes()" data-dismiss="modal">Guardar</button>
	                </div>
	            </div>
	        </div>
	    </div>
</div>