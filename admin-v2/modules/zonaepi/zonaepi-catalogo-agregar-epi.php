<style>
	#modal-galeria-fotos .modal-body {
		max-height: 400px;
		/* Ajusta la altura máxima según tus necesidades */
		overflow-y: auto;
	}

	.select2-container {
		width: 100% !important;
		/* Ajusta el ancho del contenedor del select2 */
	}

	.img-container {
      width: 350px;
      height: 250px;
      overflow: hidden; /* Para asegurar de que la imagen no se salga del contenedor */
	  justify-content: center; /* Centra la imagen horizontalmente */
	  align-items: center; /* Centra la imagen verticalmente */
    }

    .img-container img {
      width: 100%;
      height: 100%;
      object-fit: cover; /* Ajusta la imagen para que cubra todo el contenedor sin distorsión */
    }

</style>



<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader" v-cloak>
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h6 v-if="vistaIsNuevo" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Agregar equipo nuevo
				</h6>
				<h6 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar equipo
				</h6>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaIsNuevo" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{textNombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<button type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" @click="guardar(1)" data-toggle="tooltip" data-placement="top" data-original-title="Guardar datos">
					Guardar datos
				</button>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom" style="padding: 0px; position: relative; top: -15px;">
				<!-- <div class="card-header">
					<h6 class="card-title">
						Datos generales
					</h6>
				</div> -->
				<div class="card-header card-header-tabs-line" style="min-height: fit-content;">
					<div class="card-toolbar" style="height: fit-content;">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<li class="nav-item mr-3">
								<button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab" href="">
									<span class="nav-text font-size-lg">EQUIPO</span>
								</button>
							</li>
						</ul>
					</div>
				</div>
				<!--begin::Card body-->
				<div class="card-body">
					<form class="form">
						<div class="card-body" >
							<div class="form-group row">
								<div class="col-12">
									<label>Imagen</label>
								</div>
								<div class="col-12 d-flex justify-content-md-center mb-3">
									<div class="image-input" id="kt_imagen_producto">
										<div class="image-input-wrapper" id="image-wrapper-producto" style="background-image: url(assets/media/clever/no-image.png); margin: auto;"></div>
										<span class="form-text text-muted">Se permiten archivos: png, jpg, jpeg.</span>
										<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambia imagen">
											<i class="fa fa-pen icon-sm text-muted"></i>
											<input type="file" name="input_imagen_producto" accept=".png, .jpg, .jpeg"/>
											<input type="hidden" name="input_imagen_producto_remove"/>
										</label>

										<span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel imagen">
											<i class="ki ki-bold-close icon-xs text-muted"></i>
										</span>
									</div>
								</div>
								<!-- <div>
									<div class="image-input image-input-outline" v-bind:class="[ vistaIsNuevo ? 'image-input-empty':'' ]" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
										<div class="image-input-wrapper" id="image-wrapper"></div>
										<label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
											<i class="fa fa-pen icon-sm text-muted"></i>
											<input ref="fileInput" type="file" name="imagen" accept=".png, .jpg, .jpeg">
											<input type="hidden" name="imagen_remove">
										</label>
										<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
											<i class="ki ki-bold-close icon-xs text-muted"></i>
										</span>
										<span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
											<i class="ki ki-bold-close icon-xs text-muted"></i>
										</span>
									</div>
								</div> -->
							</div>

							<div class="form-group row">
								<div class="col-lg-4">
									<label>Equipo</label>								
									<div>										
										<input type="text" class="form-control" placeholder="Nombre del equipo..." v-model="textNombre">
									</div>								
								</div>														
								<div class="col-lg-4">
									<label>Marca Referencia</label>									
									<div>										
										<input type="text" class="form-control" placeholder="Marca del equipo..." v-model="textMarca">
									</div>	
								</div>
								<div class="col-lg-4">
									<label>Modelo Referencia</label>
									<div>										
										<input type="text" class="form-control" placeholder="Modelo del equipo..." v-model="textModelo">
									</div>	
								</div>	
							</div>										
						</div>
						<div class="card-footer">
							<div class="row">
								<div class="col-lg-9"></div>
								<div class="col-lg-3">
									<button type="button" class="btn btn-secondary" @click="cancel()">Cancel</button>
									<button type="button" class="btn btn-primary mr-2" @click="guardar(1)">Guardar datos</button>
								</div>
							</div>
						</div>
					</form>
				</div><!--begin::Card body-->
				
			</div><!--end::Card-->
			
		</div><!--end::Container-->
</div>


<?= $_REQUEST['id'] ? '
	<script>var id = ' . $_REQUEST['id'] . '</script>' : '
	<script>var id = null; </script>'
?>