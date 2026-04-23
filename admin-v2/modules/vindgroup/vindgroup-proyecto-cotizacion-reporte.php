<style>
	/* llamar archivo de css*/
	@font-face {
	font-family: 'ArialNarrow';
	src: url('./assets/fonts/ArialNarrow.ttf');
	}
	@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800;900&display=swap');
	.color-table{
		background-color: #c91517;
		color: #fff;
	}
</style>
<?php

$id_cotizacion = 'null';
if (isset($_REQUEST['id'])) {
	$id_cotizacion = $_REQUEST['id'];
}
echo "<script>let id_cotizacion = $id_cotizacion;</script>";
?>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak> 
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>				
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Reporte de cotización
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->				
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<!-- <div class="d-flex align-items-center">	
					<label class="mr-2">Empresa</label>									
					<select class="form-control form-control-sm ml-3" v-model="op_empresa_selected">
						<option value="SALVACON">SALVACON</option>
						<option value="Vindgroup">VINDGROUP</option>
						<option value="ZONAEPI">ZONAEPI</option>
						<option value="VISUS">VISUS</option>
					</select>
				</div> -->
				<div class="d-flex align-items-center">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm"  @click="notif_envio_correo()" :disabled="status_email == 1">
							Enviar				
					</button>	    
				</div>
				<div class="d-flex align-items-center">										
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="modal_cotizacion_reporte()">
						<i class="fas flaticon-doc text-dark-50"></i> Ver reporte
					</button>	
				</div>
				<div class="d-flex align-items-center">										
					<button type="button" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="save_prueba()">
						<i class="la la-floppy-o text-dark-50"></i> Guardar
					</button>	
				</div>
				<!--end::Dropdown-->

			</div>
			<!--end::Toolbar-->

		</div>
	</div>	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-editar-proyecto-cotizacion&menu=vindgroup-editar-proyecto-cotizacion&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Cotización</span>
								</a>
							</li>
							<!-- <li class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-proyecto-cotizacion&menu=vindgroup-proyecto-cotizacion&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Costos extras</span>
								</a>
							</li> -->
							<li class="nav-item mr-3">
							<a class="nav-link" href="./?view=vindgroup-proyecto-cotizacion-comentarios&menu=vindgroup-proyecto-cotizacion-comentarios&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Comentarios</span>
								</a>
								</li>
							<!-- <li class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-proyecto-cotizacion-archivos&menu=vindgroup-proyecto-cotizacion-archivos&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Adjuntar archivos</span>
								</a>
							</li> -->
								<!--end::Item-->
							</ul>
						</div>
						<!--end::Toolbar-->
					</div>
					<!--end::Card header-->
					<!--begin::Card body-->
				<div class="card" v-for="secciones in secciones_editables" >
                    <div class="card-header text-white  bg-dark sticky-top" :id="secciones.GRUPO" style="margin: 0px; padding: 0px;  top: 100px; z-index: 1;">
                        <h1 class="text-center my-0" >PAG {{secciones.ORDEN}}</h1>
                    </div>
                    <div class="card-body">
                        <div class="row row-cols-2">
							<div class="col-6">
								<div v-for="seccion of secciones.SECCIONES" v-if="secciones.GRUPO =='PAG 1'" class="row">
											<!-- Aqui va todos los inputs -->
											<!-- Pag 1 -->
											<!-- <div class="mb-3 col-12" v-if="seccion.KEY == 'titulo-principal'">
												<label class=" form-label">Titulo Principal:</label>
												<input type="text" class="form-control" placeholder="Titulo Principal" v-model="seccion.VALUE">
											</div> -->
											<!-- <div class="mb-3 col-12" v-if="seccion.KEY == 'subtitulo'">
												<label class=" form-label">Subtitulo:</label>
												<input type="text" class="form-control" placeholder="Subtitulo" v-model="seccion.VALUE">
											</div>
											<div class="mb-3 col-12" v-if="seccion.KEY == 'citación-nombre-para'">
												<label class="form-label">Citación Para:</label>
												<input type="text" class="form-control" placeholder="Nombre del solicitante" v-model="seccion.VALUE">
											</div> -->
											<!-- <div class="mb-3 col-12" v-if="seccion.KEY == 'parrafo-cargo-para'">
												<label class="form-label">Cargo solicitante de cotización:</label>
												<input type="text" class="form-control" placeholder="Cargo del solicitante" v-model="seccion.VALUE">
											</div> -->
											<!-- <div class="mb-3 col-12" v-if="seccion.KEY == 'citación-nombre-por'">
												<label class="form-label">Citación Por:</label>
												<input type="text" class="form-control" placeholder="Nombre del remitente" v-model="seccion.VALUE">
											</div>
											<div class="mb-3 col-12" v-if="seccion.KEY == 'parrafo-cargo-por'">
												<label class="form-label">Cargo:</label>
												<input type="text" class="form-control" placeholder="Cargo del solicitante" v-model="seccion.VALUE">
											</div> -->
										</div>
										<!-- Pag 3 -->
										<div v-for="seccion of secciones.SECCIONES" v-if="secciones.GRUPO =='PAG 3'" class="row">
											<div class="mb-3 col-12" v-if="seccion.KEY == 'titulo-principal'">
												<label class=" form-label">Titulo Principal:</label>
												<input type="text" class="form-control" placeholder="Titulo Principal" v-model="seccion.VALUE">
											</div>
											<div class="mb-3 col-12" v-if="seccion.KEY == 'parrafo-contenido'">
												<label class="form-label">Contenido:</label>
												<textarea class="form-control" id="exampleFormControlTextarea1" rows="5" v-model="seccion.VALUE"></textarea>
											</div>
										</div>
										<!-- Pag 4 -->
										<div v-for="seccion of secciones.SECCIONES" v-if="secciones.GRUPO =='PAG 4'" class="row">
											<div class="mb-3 col-12" v-if="seccion.KEY == 'titulo-principal'">
												<label class=" form-label">Titulo Principal:</label>
												<input type="text" class="form-control" placeholder="Titulo Principal" v-model="seccion.VALUE">
											</div>
											<div class="mb-3 col-12" v-if="seccion.KEY == 'parrafo-izquierdo'">
												<label class="form-label">Contenido lateral izquierdo:</label>
												<textarea class="form-control" id="exampleFormControlTextarea1" rows="5" v-model="seccion.VALUE"></textarea>
											</div>
											<div class="mb-3 col-12" v-if="seccion.KEY == 'parrafo-derecho'">
												<label class="form-label">Contenido lateral derecha:</label>
												<textarea class="form-control" id="exampleFormControlTextarea1" rows="5" v-model="seccion.VALUE"></textarea>
											</div>
										</div>
										<!-- Pag 5 -->
										<div v-for="seccion in secciones.SECCIONES" v-if="seccion.GRUPO=='PAG 5'" class="row">
											<!-- Aqui va todos los inputs -->
											<div class="mb-3 col-12" v-if="seccion.KEY == 'titulo-principal'">
												<label class=" form-label">Titulo Principal:</label>
												<input type="text" class="form-control" placeholder="Titulo Principal" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'subtitulo-1'">
												<label class=" form-label">Subtitulo 1:</label>
												<input type="text" class="form-control" placeholder="subtitulo-1" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'texto-1'">
												<label class="form-label">Contenido del subtitulo 1:</label>
												<textarea type="text" class="form-control" placeholder="Contenido 1" rows="4" v-model="seccion.VALUE"></textarea>
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'subtitulo-2'">
												<label class=" form-label">Subtitulo 2:</label>
												<input type="text" class="form-control" placeholder="subtitulo-2" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'texto-2'">
												<label class="form-label">Contenido del subtitulo 2:</label>
												<textarea type="text" class="form-control" placeholder="Contenido 2" rows="4" v-model="seccion.VALUE"></textarea>
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'subtitulo-3'">
												<label class=" form-label">Subtitulo 3:</label>
												<input type="text" class="form-control" placeholder="subtitulo-3" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'texto-3'">
												<label class="form-label">Contenido del subtitulo 3:</label>
												<textarea type="text" class="form-control" placeholder="Contenido 3" rows="4" v-model="seccion.VALUE"></textarea>
											</div>
										</div>
										<!-- Pag 8 -->
										<div v-for="seccion in secciones.SECCIONES" v-if="seccion.GRUPO=='PAG 8'" class="row">
											<!-- Aqui va todos los inputs -->
											<div class="mb-3 col-12" v-if="seccion.KEY == 'titulo-principal'">
												<label class=" form-label">Titulo Principal:</label>
												<input type="text" class="form-control" placeholder="Titulo Principal"  v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'subtitulo-1'">
												<label class=" form-label">Subtitulo 1:</label>
												<input type="text" class="form-control" placeholder="Subtitulo" v-model="seccion.VALUE">
											</div>
											
											<div class="mb-3 col-12" v-if="seccion.KEY == 'sub-subtitulo-1'">
												<label class=" form-label">Sub-subtitulo 1:</label>
												<input type="text" class="form-control" placeholder="Sub. subtitulo" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'texto-1'">
												<label class="form-label">Contenido 1</label>
												<textarea type="text" class="form-control" placeholder="Contenido 1" rows="4" v-model="seccion.VALUE"></textarea>
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'sub-subtitulo-2'">
												<label class=" form-label">Sub-subtitulo 2:</label>
												<input type="text" class="form-control" placeholder="Sub. subtitulo" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'texto-2'">
												<label class="form-label">Contenido 2</label>
												<textarea type="text" class="form-control" placeholder="Contenido 2" rows="4" v-model="seccion.VALUE"></textarea>
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'subtitulo-2'">
												<label class=" form-label">Subtitulo 2:</label>
												<input type="text" class="form-control" placeholder="Subtitulo" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'texto-3'">
												<label class="form-label">Contenido 3</label>
												<textarea type="text" class="form-control" placeholder="Contenido 3" rows="4" v-model="seccion.VALUE"></textarea>
											</div>
										</div>
											<!-- Pag 10 -->
										<div v-for="seccion in secciones.SECCIONES" v-if="seccion.GRUPO=='PAG 10'" class="row">
											<!-- Aqui va todos los inputs -->
											<div class="mb-3 col-12" v-if="seccion.KEY == 'titulo-principal'">
												<label class=" form-label">Titulo Principal:</label>
												<input type="text" class="form-control" placeholder="Titulo Principal" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'leyenda'">
												<label class="form-label">Leyenda:</label>
												<textarea type="text" class="form-control" placeholder="leyenda"  rows="2" v-model="seccion.VALUE"></textarea>
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'subtitulo'">
												<label class=" form-label">Subtitulo:</label>
												<input type="text" class="form-control" placeholder="Subtitulo" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'texto'">
												<label class="form-label">Contenido:</label>
												<textarea type="text" class="form-control" placeholder="Contenido 1" rows="4" v-model="seccion.VALUE"></textarea>
											</div>


											
										</div>
										 <!-- Pag 11 -->
										<div v-for="seccion in secciones.SECCIONES" v-if="seccion.GRUPO=='PAG 11'" class="row">
											<!-- Aqui va todos los inputs -->
											<div class="mb-3 col-12" v-if="seccion.KEY == 'titulo-principal'">
												<label class=" form-label">Titulo Principal:</label>
												<input type="text" class="form-control" placeholder="Titulo Principal" v-model="seccion.VALUE">
											</div>

											<div class="mb-3 col-12" v-if="seccion.KEY == 'texto'">
												<label class="form-label">Conclusion:</label>
												<textarea type="text" class="form-control" placeholder="Contenido 1" rows="8" v-model="seccion.VALUE"></textarea>
											</div>
										</div>
										<!-- Pag 12 -->
										<div v-for="seccion of secciones.SECCIONES" v-if="secciones.GRUPO =='PAG 12'" class="row">
											<div class="mb-3 col-12" v-if="seccion.KEY == 'titulo-principal'">
												<label class=" form-label">Titulo Principal:</label>
												<input type="text" class="form-control" placeholder="Titulo Principal" v-model="seccion.VALUE">
											</div>
											<div class="mb-3 col-12" v-if="seccion.KEY == 'nombre'">
												<label class=" form-label">Nombre:</label>
												<input type="text" class="form-control" placeholder="Nombre de contacto" v-model="seccion.VALUE">
											</div>
											<div class="mb-3 col-12" v-if="seccion.KEY == 'correo'">
												<label class=" form-label">Correo:</label>
												<input type="email" class="form-control" placeholder="Correo" v-model="seccion.VALUE">
											</div>
											<div class="mb-3 col-12" v-if="seccion.KEY == 'telefono-movil'">
												<label class=" form-label">Telefono móvil:</label>
												<input type="text" class="form-control" placeholder="Telefono móvil" v-model="seccion.VALUE">
											</div>
											<div class="mb-3 col-12" v-if="seccion.KEY == 'telefono-oficina'">
												<label class=" form-label">Telefono de oficina:</label>
												<input type="text" class="form-control" placeholder="Telefono de oficina" v-model="seccion.VALUE">
											</div>
										</div>
									</div>
									<div class="col">
										<div v-for="seccion in secciones.SECCIONES" class="row">
											<div v-if="seccion.TIPO == 'IMAGEN'" class="col-12">
												<div class="row d-flex justify-content-center">
													<div class="custom-file col-6 mx-2 text-center">
														<label>{{seccion.KEY}}</label>
													</div>
													<div class=" row d-flex justify-content-center mb-5">
														<div class="col-3 mx-2">
															<img src='assets/media/clever/no-image.png' class="img-thumbnail mt-5" v-bind:id="`imgM-${seccion.ID}`">
														</div>
													</div>
													<div class="row d-flex justify-content-center mb-5">
														<div class="col-3 mx-2" style="padding-left: 95px;">
															<label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
																<i class="fas fa-upload" style="color: blue;"></i>
																<input style="display: none;" type="file" class="custom-file-input" v-bind:id="`iimgM-${seccion.ID}`" accept=".png, .jpg, .jpeg">
															</label>
														</div>
													</div>
													
												</div>
												<!-- Tamaño  de la imagen con un toltip -->
												<div v-if="seccion.TAMAÑO" class="row d-flex justify-content-center text-primary">
													<label>
														Tamaño de imagen: {{seccion.TAMAÑO}}</label>
													
												</div>
											</div>
										</div>
									</div>
							<div v-if="secciones.GRUPO == 'PAG 2'" class="col-12">
								<div v-for = "seccion in secciones.SECCIONES" class="row">
									<div v-if="seccion.TIPO == 'TITULO'" class="col-5 mx-auto">
										<div  v-if="seccion.KEY =='titulo-principal'" class="form-group row">
											<label for="staticEmail" class="col-sm-4 col-form-label">Titulo principal</label>
											<div class="col-sm-8">
											<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
									</div>
								</div>
								<div class="col-10 py-5 mx-auto">
									<ul class="list-group">
										<li v-for= "seccion_i in secciones_editables" class="list-group-item d-flex justify-content-between align-items-center " v-if="seccion_i.GRUPO != 'PAG 1' && seccion_i.GRUPO != 'PAG 2'">
											<div v-for= "secciones_i in seccion_i.SECCIONES" v-if="secciones_i.TIPO == 'TITULO'">
												<div v-if="secciones_i.KEY =='titulo-principal'">
														<a :href="`#${secciones_i.GRUPO}`" class="text-dark font-weight-bold mb-1">{{secciones_i.VALUE}}</a>
												</div>
											</div>
											<span class="badge color-table badge-pill">PAG {{seccion_i.ORDEN}}</span>
										</li>
									</ul>
								</div>
							</div>
							<div v-if="secciones.GRUPO == 'PAG 6'"class="col-12">
								<div v-for = "seccion in secciones.SECCIONES" class="row">
									<div v-if="seccion.TIPO == 'TITULO'" class="col-10 mx-auto">
										<div  v-if="seccion.KEY =='titulo-principal'" class="form-group row">
											<label for="staticEmail" class="col-sm-2 col-form-label">Titulo principal</label>
											<div class="col-sm-10">
											<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
									</div>
									<div v-if="seccion.TIPO == 'TEXTO'" class="col-10 mx-auto">
										
										<div v-if="seccion.KEY =='parrafo-superior'" class="form-group row">
											<label for="staticEmail" class="col-sm-2 col-form-label">Parrafo superior</label>
											<div class="col-sm-10">
											<textarea class="form-control" rows="2" v-model="seccion.VALUE"></textarea>
											</div>
										</div>
									</div>
								</div>
								<div class="row row-cols-2">
									<!-- TABLAS-->
									<!-- TABLA superior Izquierda PAG 6 -->
									<div class="col-6 py-3">
										<div v-for = "seccion in secciones.SECCIONES" class="row">
											<div v-if="seccion.TIPO == 'TABLA_EN'" class="col-12">
												<div v-if="seccion.KEY =='tabla-s-iz-encabezado'">
													<label for="exampleSelect1">Tabla superior izquierda</label>
													<div class="table-responsive">
														<table class="table table-bordered table-hover">
															<thead class="color-table">
																<tr>
																	<th scope="col">
																		<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
																	</th>
																</tr>
															</thead>
															<tbody>
																<tr v-for="tabla_fila in seccion.TABLAS.TABLA_FI" v-if = "tabla_fila.ACTIVO == 1">
																	<td>
																		<input type="text" class="form-control" placeholder="Titulo" v-model="tabla_fila.VALUE">
																	</td>
																</tr>
															</tbody>
														</table>
														<div class="d-flex justify-content-center">
															<!-- boton agregar fila -->
															<div  class="dropdown dropdown-inline" data-toggle="tooltip" title="Agregar fila" data-placement="top" data-original-title="Agregar fila">
																<a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="agregar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)">
																	<i class="ki ki-plus icon-xs"></i>
																</a>
															</div>
															<!-- boton eliminar fila -->
															<div class="dropdown dropdown-inline" data-toggle="tooltip" title="Eliminar fila" data-placement="top" data-original-title="Eliminar fila">
																<!-- <a class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="eliminar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)">
																	<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
																</a> -->
																<button class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="eliminar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)">
																	<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
																</button>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<!-- TABLA superior derecha -->
									<div class="col py-3">
										<div v-for = "seccion in secciones.SECCIONES" class="row">
											<div v-if="seccion.TIPO == 'TABLA_EN'" class="col-12">
												<div v-if="seccion.KEY =='tabla-s-de-encabezado'">
													<label for="exampleSelect1">Tabla superior derecha</label>
													<div class="table-responsive">
														<table class="table table-bordered table-hover">
															<thead class="color-table">
																<tr>
																	<th scope="col">
																		<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
																	</th>
																</tr>
															</thead>
															<tbody>
																<tr v-for="tabla_fila in seccion.TABLAS.TABLA_FI" v-if = "tabla_fila.ACTIVO == 1">
																	<td>
																		<input type="text" class="form-control" placeholder="Titulo" v-model="tabla_fila.VALUE">
																	</td>
																</tr>
															</tbody>
														</table>
														<div class="d-flex justify-content-center">
															<!-- boton agregar fila -->
															<div  class="dropdown dropdown-inline" data-toggle="tooltip" title="Agregar fila" data-placement="top" data-original-title="Agregar fila">
																<a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="agregar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)">
																	<i class="ki ki-plus icon-xs"></i>
																</a>
															</div>
															<!-- boton eliminar fila -->
															<div class="dropdown dropdown-inline" data-toggle="tooltip" title="Eliminar fila" data-placement="top" data-original-title="Eliminar fila">
																<a class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="eliminar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)">
																	<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
																</a>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<!-- TABLA inferior Izquierda -->
									<div class="col-6">
										<div v-for = "seccion in secciones.SECCIONES" class="row">
											<div v-if="seccion.TIPO == 'TABLA_EN'" class="col-12">
												<div v-if="seccion.KEY =='tabla-i-iz-encabezado'">
													<label for="exampleSelect1">Tabla inferior izquierda</label>
													<div class="table-responsive">
														<table class="table table-bordered table-hover">
															<thead class="color-table">
																<tr>
																	<th scope="col">
																		<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
																	</th>
																</tr>
															</thead>
															<tbody>
																<tr v-for="tabla_fila in seccion.TABLAS.TABLA_FI" v-if = "tabla_fila.ACTIVO == 1">
																	<td>
																		<input type="text" class="form-control" placeholder="Titulo" v-model="tabla_fila.VALUE">
																	</td>
																</tr>
															</tbody>
														</table>
														<div class="d-flex justify-content-center">
															<div class="d-flex justify-content-center">
																<!-- boton agregar fila -->
																<div  class="dropdown dropdown-inline" data-toggle="tooltip" title="Agregar fila" data-placement="top" data-original-title="Agregar fila">
																	<a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="agregar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)">
																		<i class="ki ki-plus icon-xs"></i>
																	</a>
																</div>
																<!-- boton eliminar fila -->
																<div class="dropdown dropdown-inline" data-toggle="tooltip" title="Eliminar fila" data-placement="top" data-original-title="Eliminar fila">
																	<a class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="eliminar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)">
																		<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
																	</a>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<!-- TABLA inferior derecha -->
									<div class="col">
										<div v-for = "seccion in secciones.SECCIONES" class="row">
											<div v-if="seccion.TIPO == 'TABLA_EN'" class="col-12">
												<div v-if="seccion.KEY =='tabla-i-de-encabezado'">
													<label for="exampleSelect1">Tabla inferior derecha</label>
													<div class="table-responsive">
														<table class="table  table-hover">
															<thead class="color-table">
																<tr>
																	<th scope="col">
																		<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
																	</th>
																</tr>
															</thead>
															<tbody>
																<tr v-for="tabla_fila in seccion.TABLAS.TABLA_FI" v-if = "tabla_fila.ACTIVO == 1">
																	<td>
																		<input type="text" class="form-control" placeholder="Titulo" v-model="tabla_fila.VALUE">
																	</td>
																</tr>
															</tbody>
														</table>
														<div class="d-flex justify-content-center">
															<!-- boton agregar fila -->
															<!-- <button type="button" class="btn btn-primary" v-on:click="agregar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)"><i class="la la-plus-circle text-success mr-5"></i></button> -->
															<div  class="dropdown dropdown-inline" data-toggle="tooltip" title="Agregar fila" data-placement="top" data-original-title="Agregar fila">
																<a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="agregar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)">
																	<i class="ki ki-plus icon-xs"></i>
																</a>
															</div>
															<!-- boton eliminar fila -->
															<div class="dropdown dropdown-inline" data-toggle="tooltip" title="Eliminar fila" data-placement="top" data-original-title="Eliminar fila">
																<a class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="eliminar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)">
																	<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
																</a>
															</div>
														</div>
													</div>
													
												</div>
											</div>
										</div>
									</div>
									<!-- END TABLA PAGE 6 -->
								</div>
							</div>

							<!-- PAGE 7 -->
							<div v-if="secciones.GRUPO == 'PAG 7'"class="col-12">
								<div v-for = "seccion in secciones.SECCIONES" class="row">
									<div v-if="seccion.TIPO == 'TITULO'" class="col-10 mx-auto">
										<div  v-if="seccion.KEY =='titulo-principal'" class="form-group row">
											<label for="staticEmail" class="col-sm-3 col-form-label">Titulo principal</label>
											<div class="col-sm-9">
											<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
									</div>
									<div v-if="seccion.TIPO == 'DATE'" class="col-10 mx-auto">
										<div  v-if="seccion.KEY =='fecha-propuestas'" class="form-group row">
												<label for="staticEmail" class="col-sm-3 col-form-label">Fecha de propuestas</label>
											<div class="col-sm-9">
												<input type="date" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
										<div  v-if="seccion.KEY =='fecha-adjudicación'" class="form-group row">
												<label for="staticEmail" class="col-sm-3 col-form-label">Fecha de adjudicación</label>
											<div class="col-sm-9">
												<input type="date" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
										 <div  v-if="seccion.KEY =='revisión-inicial'" class="form-group row">
												<label for="staticEmail" class="col-sm-3 col-form-label">Revisión inicial</label>
											<div class="col-sm-9">
												<input type="date" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
									</div>
									<div v-if="seccion.TIPO == 'TEXTO'" class="col-10 mx-auto">
										<div  v-if="seccion.KEY =='Precio-aerogenerador'" class="form-group row">
											<label for="staticEmail" class="col-sm-3 col-form-label">Precio aerogenerador</label>
											<div class="col-sm-9">
											<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
										<div  v-if="seccion.KEY =='hora-técnico'" class="form-group row">
											<label for="staticEmail" class="col-sm-3 col-form-label">HH x técnico</label>
											<div class="col-sm-9">
											<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
										<div  v-if="seccion.KEY =='precio-hora'" class="form-group row">
											<label for="staticEmail" class="col-sm-3 col-form-label">Precio hora</label>
											<div class="col-sm-9">
											<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
									</div>
								</div>
							</div>
							<!-- END PAGE 7 -->
							<div v-if="secciones.GRUPO == 'PAG 9'"class="col-12">
								<div v-for = "seccion in secciones.SECCIONES" class="row">
									<div v-if="seccion.TIPO == 'TITULO'" class="col-10 mx-auto">
										<div  v-if="seccion.KEY =='titulo-principal'" class="form-group row row-cols-2">
											<label for="staticEmail" class="col-sm-2 col-form-label">Titulo principal</label>
											<div class="col-sm-10">
											<input type="text" class="form-control" placeholder="Titulo" v-model="seccion.VALUE">
											</div>
										</div>
									</div>
									<div v-if="seccion.TIPO == 'TEXTO'" class="col-10 mx-auto">
										
										<div v-if="seccion.KEY =='parrafo-superior'" class="form-group row">
											<label for="staticEmail" class="col-sm-2 col-form-label">Parrafo superior</label>
											<div class="col-sm-10">
											<textarea class="form-control" rows="3" v-model="seccion.VALUE"></textarea>
											</div>
										</div>
									</div>
								</div>
								<!-- Crear tabla -->
									<div class="row">
									<div class="col-12">
										<div class="text-center">
											<label for="exampleSelect1">Tabla central</label>
											<div class="table-responsive">
												<table class="table  table-hover columna-suma" id="tablaCostosExtra">
													<thead class="color-table">
														<tr>
															<th v-for="seccion in secciones.SECCIONES" v-if="seccion.TIPO == 'TABLA_EN'" scope="col">
																<label for="">{{seccion.VALUE}}</label>
															</th>
														</tr>
													</thead>
													<tbody  id="columna-suma">
														<tr>
															<td v-for="(seccion, index ) in secciones.SECCIONES" v-if="seccion.TIPO == 'TABLA_EN'" >
																<input v-for="tabla_fila in seccion.TABLAS.TABLA_FI" type="text" class="form-control" placeholder="Titulo" v-model="tabla_fila.VALUE" :id="seccion.ORDEN_GRUPO" v-if ="tabla_fila.ACTIVO == 1" :disabled="seccion.ORDEN_GRUPO == 10">
															</td>
														</tr>
													</tbody>
												</table>
												<div class="d-flex justify-content-center">
													<!-- boton agregar fila -->
													<!-- <button type="button" class="btn btn-primary" v-on:click="agregar_fila(seccion.ORDEN_GRUPO,seccion.GRUPO)"><i class="la la-plus-circle text-success mr-5"></i></button> -->
													<div  class="dropdown dropdown-inline" data-toggle="tooltip" title="Agregar fila" data-placement="top" data-original-title="Agregar fila">
														<a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="agregar_fila2(secciones.GRUPO)">
															<i class="ki ki-plus icon-xs"></i>
														</a>
													</div>
													<!-- boton eliminar fila -->
													<div class="dropdown dropdown-inline" data-toggle="tooltip" title="Eliminar fila" data-placement="top" data-original-title="Eliminar fila">
														<a class="btn btn-xs btn-light-danger btn-icon" style="margin-right: 5px; " v-on:click="eliminar_fila2(secciones.GRUPO)">
															<i class="icon-xl fas fa-trash" style="font-size: 1rem !important;"></i>
														</a>
													</div>
												</div>
												<div class="d-flex justify-content-end">
													<h1 class="text-right">Total: <span id="total">{{suma}}</span></h1>
												</div>
											</div>
											
										</div>
									</div>
								</div>
							</div>
							<!-- END TABLA -->

						</div>
					</div>
				</div>
					<!--begin::Card body-->
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>
		<!-- Modal descargar cotización PDF-->
		<div class="modal fade bd-example-modal-lg" id="modal-imprimir-cotizacion" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-xl bg-white">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modal-imprimir-cotizacion-label">
							Cotización pdf
						</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body d-flex justify-content-center" style="background-color: white;">
						<div id="reporte" v-html="reporte" style="background-color: white !important;"></div>
					</div>
					<div class="modal-footer">
						<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
							Cerrar
						</button>
						<button type="button" v-on:click="print_comprobante" class="btn btn-light-primary font-weight-bold">
							Imprimir
						</button>							
					</div>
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
					<!--<option value="youtube">Video de Youtube</option>-->
					<!--<option value="anuncio">Anuncio</option>-->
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

	<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>
