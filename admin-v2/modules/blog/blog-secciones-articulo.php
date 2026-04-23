<?php

$id_articulo = 'null';
if (isset($_REQUEST['id_articulo'])) {
	$id_articulo = $_REQUEST['id_articulo'];
}
echo "<script>let id_articulo = $id_articulo;</script>";
$reponseArticuloSecciones = file_get_contents(GLOBAL_APISERVER . '/private/blog/articulo/?id=' . $id_articulo, false, $context);
$articulo_secciones = json_decode($reponseArticuloSecciones)->data;


?>

<div id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">

		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<div class="d-flex align-items-center flex-wrap mr-2">

				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Editar secciones</h5>
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<span class="text-dark-50 font-weight-bold"><?= $articulo_secciones->TITULO_ARTICULO; ?></span>
				<span class="switch switch-primary switch-sm ml-5"><label><input @change="activo()" v-model="articulo.ACTIVO" type="checkbox" dname="select"> <span></span></label></span>
			</div>

			<div>
				<a :href="url" class="btn btn-icon btn-light-primary btn-sm mr-2" disabled data-toggle="tooltip" title="Ver artículo en sitio web">
					<i class="flaticon2-website"></i>
				</a>
				<a href='./?view=blog-crear-articulo&id_articulo=<?= $id_articulo; ?>' class="btn btn-success font-weight-bold btn-sm">
					Datos generales del artículo
				</a>
			</div>
		</div>
	</div>

	<div class="content d-flex flex-column flex-column-fluid">

		<div class="container-fluid d-flex flex-column-fluid">
			<div class="card card-custom card-body pt-md-15 px-md-18">

				<section v-for="seccion in secciones" style="border-bottom: 1px solid gray; margin-bottom: 30px" class="d-flex flex-row pt-3 pb-5 align-items-center">

					<div class="col-11">

						<div v-if="seccion.TIPO=='imagen'">
							<div class="row d-flex justify-content-center">
								<div class="custom-file col-3 mx-2">

									<label style="padding-left: 35px;padding-top: 15px;">Imagen larga</label>
								</div>
								<div class="custom-file col-3 mx-2">

									<label style="padding-left: 35px;padding-top: 15px;">Imagen mediana</label>
								</div>
								<div class="custom-file col-3 mx-2">

									<label style="padding-left: 35px;padding-top: 15px;">Imagen pequeña</label>
								</div>
							</div>
							<div class="row d-flex justify-content-center mb-5">
								<div class="col-3 mx-2">
									<img src='assets/media/clever/no-image.png' class="img-thumbnail mt-5" v-bind:id="`img-${seccion.ID}`">
								</div>
								<div class="col-3 mx-2">
									<img src='assets/media/clever/no-image.png' class="img-thumbnail mt-5" v-bind:id="`imgM-${seccion.ID}`">
								</div>
								<div class="col-3 mx-2">
									<img src='assets/media/clever/no-image.png' class="img-thumbnail mt-5" v-bind:id="`imgS-${seccion.ID}`">
								</div>
							</div>
							<div class="row d-flex justify-content-center mb-5">
								<div class="col-3 mx-2" style="padding-left: 95px;">
									<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
										<i class="fas fa-upload" style="color: blue;"></i>
										<input style="display: none;" type="file" class="custom-file-input" v-bind:id="`iimg-${seccion.ID}`" accept=".png, .jpg, .jpeg, .gif, .webp, .bmp, .tiff, .heic, .heif, .svg ">
									</label>
								</div>
								<div class="col-3 mx-2" style="padding-left: 95px;">
									<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
										<i class="fas fa-upload" style="color: blue;"></i>
										<input style="display: none;" type="file" class="custom-file-input" v-bind:id="`iimgM-${seccion.ID}`" accept=".png, .jpg, .jpeg, .gif, .webp, .bmp, .tiff, .heic, .heif, .svg ">
									</label>
								</div>
								<div class="col-3 mx-2" style="padding-left: 95px;">
									<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
										<i class="fas fa-upload" style="color: blue;"></i>
										<input style="display: none;" type="file" class="custom-file-input" v-bind:id="`iimgS-${seccion.ID}`" accept=".png, .jpg, .jpeg, .gif, .webp, .bmp, .tiff, .heic, .heif, .svg ">
									</label>
								</div>
							</div>
							<div class="row justify-content-center">
								<div class="col-7">
									<input class="form-control mb-1" v-bind:id="`caption-${seccion.ID}`" placeholder="Pie de foto">
									<input class="form-control mb-1" v-bind:id="`alt-${seccion.ID}`" placeholder="Descripción de foto">
									<input class="form-control mb-1" v-bind:id="`url-${seccion.ID}`" placeholder="URL del link">
									<input class="form-control mb-1" v-bind:id="`author-${seccion.ID}`" placeholder="Autor de la fotografía">
								</div>
							</div>

						</div>

						<textarea class="editor" v-bind:id="`txt-${seccion.ID}`" v-model="seccion.VALUE" v-if="seccion.TIPO=='texto'"></textarea>
						
						<h1 v-if="seccion.TIPO=='anuncio'" class="text-center">En esta sección saldrá tu aununcio publicitario</h1>
						
						<input v-if="seccion.TIPO=='youtube'" v-bind:id="`txt-${seccion.ID}`" class="form-control" placeholder="Link de Youtube" v-bind:value="seccion.VALUE" />
						<p v-if="seccion.TIPO=='youtube'" class="pt-5">Si tu link posee la cadena "&ab_channel=" seguido de texto, remuevela junto el texto adicional para mejor compatibilidad. </p>
					
						<label class="pl-3 fw-bold" v-if="seccion.TIPO=='html'">HTML</label>
						<textarea class="form-control" placeholder='Inserta tu html' rows="14" max-rows="20" v-bind:id="`txt-${seccion.ID}`" v-model="seccion.VALUE" v-if="seccion.TIPO=='html'"></textarea>
						
						<label class="pl-3 fw-bold" v-if="seccion.TIPO=='embed'">EMBED</label>
						<textarea class="form-control" placeholder='Inserta tu embed sin modificar el código que arroja tu sitio' rows="14" max-rows="20" v-bind:id="`txt-${seccion.ID}`" v-model="seccion.VALUE" v-if="seccion.TIPO=='embed'"></textarea>
					</div>

					<div class="col-1 d-flex flex-column justify-content-center mt-3 mb-3">
						<a class="btn btn-transparent-primary btn-hover-primary btn-icon mb-1" @click="add(seccion.ID)">
							<i class="fas fa-plus"></i>
						</a>
						<a class="btn btn-transparent-primary btn-hover-secondary btn-icon mb-1" @click="move('arriba', seccion.ID)">
							<i class="fas fa-chevron-up"></i>
						</a>
						<a class="btn btn-transparent-primary btn-hover-secondary btn-icon mb-1" @click="move('abajo', seccion.ID)">
							<i class="fas fa-chevron-down"></i>
						</a>
						<a class="btn btn-transparent-primary btn-hover-primary btn-icon mb-1" @click="save(seccion.ID)">
							<i class="far fa-save"></i>
						</a>
						<a class="btn btn-transparent-primary btn-hover-danger btn-icon mb-1" @click="remove(seccion.ID)">
							<i class="far fa-trash-alt"></i>
						</a>
					</div>
				</section>
			</div>
		</div>
	</div>


	<!--begin::Modal Add Section-->
	<div class="modal fade" id="modal-add-section">
		<div class="modal-dialog modal-content">
			<div class="modal-header">
				<h5 class="modal-title">
					Agregar sección
				</h5>
			</div>

			<div class="modal-body">
				<label>Tipo </label>
				<select class="form-control" v-model='add_type'>
					<option selected value="texto">Texto</option>
					<option value="imagen">Imagen</option>
					<option value="youtube">Video de Youtube</option>
					<option value="anuncio">Anuncio</option>
					<option value="html">HTML</option>
					<option value="embed">EMBED</option>
				</select>
			</div>

			<div class="modal-footer">
				<button class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
					Cancelar
				</button>

				<button class="btn btn-primary" @click="insert()">
					Agregar sección
				</button>
			</div>
		</div>
	</div>
	<!--end::Modal Add Section-->

</div>