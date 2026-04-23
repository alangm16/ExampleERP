<!--begin::Page Vendors Styles(used by this page)-->
<?= $_REQUEST['id_tab'] ? '<script>var id_tab = '.$_REQUEST['id_tab'].'</script>' : '<script>var id_tab = 2; </script>'?>
<style>
	@media screen and (max-width: 1200px) {
		div.dataTables_wrapper div.dataTables_filter input{
			width: 100% !important;
		}
	}
		
	
</style>
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<style>
	.dataTables_length{
		display: none;
	}
</style>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Accesos directos
				</h5>
				<!--end::Title-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Actions-->
				<!-- <a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
				</a> -->
				<!--begin::Dropdown-->
			<div class="dropdown dropdown-inline mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar">
				<button type="button" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fas fa-download"></i>
				</button>
				<div class="dropdown-menu dropdown-menu-sm">
					<ul class="navi">
						<li class="navi-item">
							<a href="#" id="export_pdf" class="navi-link">
								<span class="navi-icon">
									<i class="far fa-file-pdf"></i>
								</span>
								<span class="navi-text">PDF</span>
							</a>
						</li>
						
					</ul>
				</div>
			</div>
			<!--end::Dropdown-->
				<a id="nuevo_acceso_directo" class="btn btn-success font-weight-bold btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Agregar acceso directo">
					<i class="far fa-plus-square"></i>
				</a>
				<!--end::Actions-->
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak style="padding: 0px; position: relative; top: 15px;">
		<!--begin::Entry-->
		<div class="d-flex flex-column-fluid">
			<!--begin::Container-->
			<div class="container"> 
			
				<div class="card card-custom">
				<div class="card-header card-header-tabs-line nav-tabs-line-3x" style="padding: 1rem 1.5rem;">
                    <!--begin::Toolbar-->
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 1 ? 'active' : '']" href="?view=pos-accesos-directos&menu=pos-accesos-directos&id_tab=1">
                                    <span class="nav-text font-size-lg">Todos</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 2 ? 'active' : '']" href="?view=pos-accesos-directos&menu=pos-accesos-directos&id_tab=2">
                                    <span class="nav-text font-size-lg">Activo</span>
                                </a>
                            </li>
                          <!--   <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 3 ? 'active' : '']" href="?view=pos-accesos-directos&menu=pos-accesos-directos&id_tab=3">
                                    <span class="nav-text font-size-lg">Borrador</span>
                                </a>
                            </li> -->
                            <li class="nav-item mr-3">
                                <a class="nav-link" v-bind:class="[id_tab === 4 ? 'active' : '']" href="?view=pos-accesos-directos&menu=pos-accesos-directos&id_tab=4">
                                    <span class="nav-text font-size-lg">Archivados</span>
                                </a>
                            </li>
                            <!--end::Item-->
                        </ul>
                    </div>
					
                    <!--end::Toolbar-->
                </div>
				
				<div class="card card-custom px-3 py-5" style="display: inline-block; width: 100%" id="acciones-en-lote">
				<label><b>Acciones en lote:&nbsp;&nbsp;&nbsp;</b></label>
				<a class="btn btn-light-primary btn-sm mr-2" type="button" @click="borrar_en_lote">
					Eliminar
				</a>
			</div>
					<div class="card-body pt-md-15 px-md-18">
						<!--begin: Datatable-->
						<table class="table table-separate table-hover table-head-custom table-checkable" id="datatable-accesos-directos">
							<thead>
								<tr>
									<th></th>
									<th></th>
									<th>Imágen</th>
									<th>Nombre</th>
									<th></th>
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
		<div class="modal fade" id="modal-nuevo-ad" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-ad-label" aria-hidden="true">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modal-nuevo-ad-label">Agregar / Editar acceso directo</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group row">
							<label class="col-form-label col-3 text-left">Imágen</label>
							<div class="col-9">
								<div class="image-input image-input-outline" v-bind:class="[ !imagen ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
									<div class="image-input-wrapper" id="image-wrapper"></div>
									<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
										<i class="fa fa-pen icon-sm text-muted"></i>
										<input type="file" name="imagen" accept=".png, .jpg, .jpeg">
										<input type="hidden" name="imagen_remove">
									</label>
									<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
										<i class="ki ki-bold-close icon-xs text-muted"></i>
									</span>
									<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
										<i class="ki ki-bold-close icon-xs text-muted"></i>
									</span>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-3 col-form-label">Nombre: </label>
							<div class="col-9">
								<div class="input-group">
									<input v-model.lazy.trim="ad_a_editar.NOMBRE" class="form-control" type="text">
								</div>							
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-primary" v-on:click="guardar_acceso_directo()">
							Guardar
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
