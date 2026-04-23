<?php
	$reponse = file_get_contents(GLOBAL_APISERVER.'/private/eldesastre/detalles/producto?id='.$_REQUEST['id'], false, $context);
	$detalles_libro = json_decode($reponse)->data;

	$reponse_c = file_get_contents(GLOBAL_APISERVER.'/private/eldesastre/cubierta/producto/meta?id_pro='.$detalles_libro[0]->GTIN, false, $context);
	$url_cubierta = $reponse_c;
?>

<script>
	info_recibida = <?php echo(strip_tags($detalles_libro[0]->SINOPSIS)); ?>;
	texto = info_recibida; 
</script>

<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
            	<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Detalles del título: <?php echo $detalles_libro[0]->TITULO; ?>
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
        </div>
</div>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak style="padding: 0px; position: relative; top: 15px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container"> 
			<!--begin::Card-->
			<div class="card card-custom d-flex justify-content-center align-items-center">
				<div class="card-body" style="width: 70vw !important;">
					<div class="container">
						<div class="row">
							<?php 
								if(strlen($url_cubierta) > 108) { ?>
									<div class="col">
								  		<img style="width: 14vw !important;" class="mt-3 mr-5" src='data:image/jpeg;base64,<?php echo $url_cubierta;?>'/>    
								    </div>
								<?php } ?>
						    <div class="col-10">

						      	<div class="form-group row">
									<label class="col-form-label col-3 text-lg-right text-left"><b>Titulo</b></label>
									<div class="col-9">
										<input disabled="disabled" class="form-control form-control-lg form-control-solid" type="text" 
										value='<?php echo $detalles_libro[0]->TITULO;?>' />
									</div>
								</div>

								<div class="form-group row">
									<?php
										$autores = ""; 
										foreach (json_decode($detalles_libro[0]->AUTOR) as $autor) {
											$autores .= $autor->firstName.' '.$autor->lastName.", "; 
										}
									?>

									<label class="col-form-label col-3 text-lg-right text-left"><b>Autor</b></label>
									<div class="col-9">
										<input disabled="disabled" class="form-control form-control-lg form-control-solid" type="text" value='<?php echo $autores; ?>' />
									</div>
								</div>

								<div class="form-group row">
									<label class="col-form-label col-3 text-lg-right text-left"><b>Editorial</b></label>
									<div class="col-9">
										<input disabled="disabled" class="form-control form-control-lg form-control-solid" type="text" value='<?php echo $detalles_libro[0]->EDITORIAL; ?>' />
									</div>
								</div>

								<div class="form-group row">
									<label class="col-form-label col-3 text-lg-right text-left"><b>ISBN</b></label>
									<div class="col-9">
										<input disabled="disabled" class="form-control form-control-lg form-control-solid" type="text" value='<?php echo $detalles_libro[0]->GTIN; ?>' />
									</div>
								</div>

								<div class="form-group row">
									<label class="col-form-label col-3 text-lg-right text-left"><b>Fecha de <br> publicación</b></label>
									<div class="col-9">
										<input disabled="disabled" class="form-control form-control-lg form-control-solid" type="text" value='<?php echo $detalles_libro[0]->FECHA_DE_PUBLICACION; ?>' />
									</div>
								</div>

								<div class="form-group row mb-4">
									<label class="col-form-label col-3 text-lg-right text-left"><b>Sinopsis</b></label>
									<div class="col-9" v-cloak>
										<textarea disabled="disabled" class="form-control" id="exampleTextarea" rows="3" style="height: 165px;">{{texto[0]}}</textarea>
									</div>
								</div>
								<br>

								<div class="form-group row justify-content-end">
									<div class="col-lg-5 mb-3">
										<label><b>Altura:</b></label>
										<input disabled="disabled" type="email" class="form-control" value='<?php echo $detalles_libro[0]->ALTURA.' cm'; ?>'/>
									</div>
									<div class="col-lg-5 mb-3">
										<label><b>No Pagínas:</b></label>
										<input disabled="disabled" type="email" class="form-control" value='<?php echo $detalles_libro[0]->NUMERO_DE_PAGINAS; ?>'/>
									</div>
									<div class="col-lg-5">
										<label><b>Ancho:</b></label>
										<input disabled="disabled" type="email" class="form-control" value='<?php echo $detalles_libro[0]->ANCHO.' cm'; ?>'/>
									</div>
									<div class="col-lg-5">
										<label><b>Profundidad:</b></label>
										<input disabled="disabled" type="email" class="form-control" value='<?php echo $detalles_libro[0]->PRODUNDIDAD; ?>'/>
									</div>
								</div>	

						    </div>
						</div>
					</div>
				</div>			
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
	<!--end::Entry-->
