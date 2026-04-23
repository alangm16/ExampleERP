<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
	        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
	            <!--begin::Details-->
	            <div class="d-flex align-items-center flex-wrap mr-2">
	                <!--begin::Title-->
	                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
	                    <i class="far fa-caret-square-left"></i>
	                </a>
	                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
	                    Fotos
	                </h5>
	                <!--end::Title-->
	                <div class="row ml-1">
						<div class="col-lg-12 col-md-9 col-sm-12">
							<select class="form-control selectpicker select-clas" v-model="opcion_mostrar">
								<option value="si" selected="selected">Clasificadas</option>
								<option value="no">No clasificadas</option>
							</select>
						</div>
					</div>
	            </div>
	            <!--end::Details-->
	            <!--begin::Toolbar-->
	            <div class="d-flex align-items-center">
	            </div>
				<!--end::Toolbar-->
	        </div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid"  style="padding: 0px; position: relative; top: 15px;">
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container-fluid"> 
				<!--begin::Card-->
				<div class="card card-custom">
					<div class="card-header flex-wrap border-0 pt-6 pb-0">
						<div class="ml-9" style="display: inline-block; width: 100%" id="acciones-en-lote">
							<label><b>Acciones en lote:&nbsp;&nbsp;&nbsp;</b></label>
							<!-- <a class="btn btn-light-primary btn-sm mr-2" type="button" @click="seleccionar_en_lote">
								Seleccionar Todos
							</a> -->
							<a class="btn btn-light-primary btn-sm mr-2" type="button" @click="quitar_seleccion_en_lote" >
								Quitar selección 
							</a>
							<a class="btn btn-light-primary btn-sm mr-2" type="button" @click="editar_en_lote">
								Clasificar
							</a>
						</div>
						<div class="card-body">
							<!--begin: Datatable-->
							<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-fotos">
								<thead>
									<tr>
										<th></th>
										<th>Foto</th>
										<th>Tipo de Componente</th>
										<th>Detalle</th>
										<th>Situación</th>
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
		</div>
	    <div class="modal fade text-left" id="modal-editar-fotos" tabindex="-1" role="dialog"  aria-modal="false">
	        <div class="modal-dialog " role="document">
	            <div class="modal-content">
	                <div class="modal-header">
	                   <h4 class="modal-title" >Editar Foto</h4>
	                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                        <span aria-hidden="true">×</span>
	                    </button>
	                </div>
	                <div class="modal-body">
						<div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">Parque</label>
							<div class="col-9">
								<select id="selectParque" class="form-control custom-select w-100" style="width: 25.5em;" v-model="parque">
									<option v-for="pq in parques" v-bind:value="pq.ID">{{pq.ID}} - {{pq.PARQUE}}</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">Proyecto</label>
							<div class="col-9">
								<select id="selectProyecto" class="form-control custom-select w-100" style="width: 25.5em;" v-model="proyecto" @change="obtener_wtgs()">
									<option v-for="p in proyectos" v-bind:value="p.ID">{{p.ID}} - {{p.NOMBRE}}</option>
								</select>
							</div>
						</div>
	                    <div class="form-group row">
							<label class="col-form-label col-3 text-lg-right text-left">WTG</label>
							<div class="col-9">
								<select id="selectAero" class="form-control custom-select w-100" style="width: 25.5em;" v-model="aero">
									<option v-for="a in aeros" v-bind:value="a.ID">{{a.ID}} - {{a.NOMBRE}}</option>
								</select>
							</div>
						</div>
	                    <div class="form-group row">
	                        <label class="col-form-label col-3 text-lg-right text-left">Componente</label>
	                        <div class="col-9">
	                            <input type="text" id="textComponente" v-model="componente" class="form-control">
	                        </div>
	                    </div>
	                    <div class="form-group row">
	                        <label class="col-form-label col-3 text-lg-right text-left">Detalle</label>
	                        <div class="col-9">
	                            <input type="text" id="textDetalle" v-model="detalle" class="form-control">
	                        </div>
	                    </div>
	                    <div class="form-group row" v-show="newSituacion==false">
	                        <label class="col-form-label col-3 text-lg-right text-left">Situación</label>
	                        <div class="col-9">
	                            <select id="select_situacion" class="form-control" v-model="situacion" >
									<option value="" disabled selected hidden>Selecciona una situación</option>
	                                <option v-for="pru in prueba">{{pru}}</option>
	                            </select>
	                            <label class="checkbox checkbox-primary text-muted mt-2"><input v-model="newSituacion" type="checkbox" name="checkbox1"><span class="mr-2"></span>¿Situación nueva?</label>
	                        </div>
	                    </div>
						<div class="form-group row" v-show="newSituacion==true">
	                        <label class="col-form-label col-3 text-lg-right text-left">Agregar Situacion</label>
	                        <div class="col-9">
	                            <input type="text" id="situacion_adicional" class="form-control" v-model="situacion_nueva" :disabled="newSituacion==false">
								<label class="checkbox checkbox-primary text-muted mt-2"><input v-model="newSituacion" type="checkbox" name="checkbox1"><span class="mr-2"></span>¿Situación nueva?</label>
	                        </div>
	                    </div>
						<div class="form-group row">
	                        <label class="col-form-label col-3 text-lg-right text-left">Tipo de Daño</label>
	                        <div class="col-9">
	                            <input type="text" id="textDaño" v-model="daño" class="form-control">
	                        </div>
	                    </div>
						<div class="form-group row" v-show="true">
	                        <label class="col-form-label col-3 text-lg-right text-left">Ubicación de la Pala</label>
	                        <div class="col-9">
	                            <select id="select_ubicacion" class="form-control" v-model="ubicacion" >
									<option v-bind:value="{selected: ''}" disabled selected hidden>Selecciona una ubicación</option>
	                                <option v-bind:value="{selected: 'Root-TE'}">Root - TE</option>
									<option v-bind:value="{selected: 'Root - LW'}">Root - LW</option>
									<option v-bind:value="{selected: 'Root - LE'}">Root - LE</option>
									<option v-bind:value="{selected: 'Root - WW'}">Root - WW</option>
									<option v-bind:value="{selected: 'Mid - TE'}">Mid - TE</option>
									<option v-bind:value="{selected: 'Mid - LW'}">Mid - LW</option>
									<option v-bind:value="{selected: 'Mid - LE'}">Mid - LE</option>
									<option v-bind:value="{selected: 'Mid - WW'}">Mid - WW</option>
									<option v-bind:value="{selected: 'Tip - TE'}">Tip - TE</option>
									<option v-bind:value="{selected: 'Tip - LW'}">Tip - LW</option>
									<option v-bind:value="{selected: 'Tip - LE'}">Tip - LE</option>
									<option v-bind:value="{selected: 'Tip - WW'}">Tip - WW</option>
	                            </select>
	                        </div>
	                    </div>
						<div class="form-group row">
	                        <label class="col-form-label col-3 text-lg-right text-left">Categoría del Daño</label>
	                        <div class="col-9">
	                            <input type="text" id="textCategoria" v-model="categoria" class="form-control">
	                        </div>
	                    </div>
						<!--<div class="form-group row">
	                        <label class="col-form-label col-3 text-lg-right text-left">Radio</label>
	                        <div class="col-9">
	                            <input type="text" id="textRadio" v-model="radio" class="form-control">
	                        </div>
	                    </div>-->
						<div class="form-group row">
	                        <label class="col-form-label col-3 text-lg-right text-left">Recomendación del Daño</label>
	                        <div class="col-9">
	                            <input type="text" id="textRecomendacion" v-model="recomendacion" class="form-control">
	                        </div>
	                    </div>
	                           
	                </div>
	                <div class="modal-footer">
	                    <button type="button" id="refresh" class="btn grey btn-secondary" data-dismiss="modal">Cancelar</button>
	                    <button type="button" id="refresh" class="btn grey btn-primary"  v-on:click="guardar_datos_fotos" data-dismiss="modal">Guardar</button>
	                </div>
	            </div>
	        </div>
	    </div>
	   	<div class="modal fade text-left" id="modal-ver-fotos" tabindex="-1" role="dialog"  aria-modal="false">
			<div class="modal-dialog" style="max-width: 900px;">
			    <div class="modal-content">      
	                <div class="modal-header">
	                   <h4 class="modal-title" >Ver Foto</h4>
	                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
	                        <span aria-hidden="true">×</span>
	                    </button>
	                </div>    
			        <div class="modal-body" style="text-align: center;">
			        	<img :src="repo+'/visus_fotos/'+archivo_foto" class="img-rounded" width="804" height="636" />   
			        </div>      
			        <div class="modal-footer">        
			            <button type="button" id="refresh" class="btn grey btn-secondary" data-dismiss="modal">Cerrar</button>    
			        </div>  
			    </div>  
			</div>
	    </div>
</div>