<?php 
	$opts = [
	    "http" => [
	        "method" => "GET",
	        "header" => 
	            "token: ".$token." \r\n"
	    ]
	];
	//session_start();
	$valor = $_REQUEST["vacante"];
	$context = stream_context_create($opts);
	$info_vacante = json_decode(file_get_contents($global_apiserver.'/public/pearo/obtener_vacante/?vacante_permalink='.$valor, false, $context));
?>

<div class="main-content" id="vue-content" v-cloak>
	<div class="container-fluid">
		<div class="card bg-secondary shadow">	
		</div>
		<div class="card-body">
			<h3 class="mb-4" >Realiza tu registro a una vacante</h3>
			<form>
				<div class="row">
					<div class="col-lg-8 pl-lg-4">
						<h6 class="heading-small text-muted mb-4">Datos personales</h6>
						<div class="row">
							<div class="col-lg-6">
							    <div class="form-group focused">
							        <label class="form-control-label" for="input-nombre">Nombre completo</label>
							        <input type="text" id="input-nombre" class="form-control form-control-alternative" v-model="nombre"/>
							    </div>
							</div>
							<div class="col-lg-6">
							    <div class="form-group focused">
							    	<label class="form-control-label mb-1">Foto</label>
							        <label class="form-control form-control-alternative file-box" for="input-foto">Haz clic aquí para subir tu foto</label>
							        <input type="file" name="imagen" id="input-foto" accept=".png, .jpg, .jpeg">
							    </div>
							</div>
							<div class="col-lg-6">
							    <div class="form-group focused">
							        <label class="form-control-label" for="input-email">E-mail</label>
							        <input type="text" id="input-email" class="form-control form-control-alternative" v-model="email"/>
							    </div>
							</div>
							<div class="col-lg-6">
							    <div class="form-group focused">
							        <label class="form-control-label" for="input-telefono">Teléfono</label>
							        <input type="number" id="input-telefono" class="form-control form-control-alternative"v-model="telefono"/>
							    </div>
							</div>
							<div class="col-lg-6">
							    <div class="form-group focused">
							        <label class="form-control-label" for="input-fecha">Fecha de nacimiento</label>
							        <input type="text" id="input-fecha" placeholder="AAAA-MM-DD" class="form-control form-control-alternative"v-model="fecha_nac"/>
							    </div>
							</div>
							<div class="col-lg-6">
							    <div class="form-group focused">
							        <label class="form-control-label" for="input-pais">País</label>
							        <select class="form-control datatable-input" v-model="op_paises" id="op_paises">
                          				<option v-for="pais in latam_paises" :value="{selected: pais}" v-bind:value="pais" v-bind:key="pais">{{pais}}</option>
                        			</select>
							    </div>
							</div>
							<div class="col-lg-6">
							    <div class="form-group focused">
							        <label class="form-control-label" for="input-direccion">Dirección</label>
							        <input type="text" id="input-direccion" class="form-control form-control-alternative"v-model="direccion"/>
							    </div>
							</div>
							<!--<div class="col-lg-6">
							    <div class="form-group focused">
							        <label class="form-control-label" for="input-contraseña">Contraseña</label>
							        <input type="password" id="input-contraseña" class="form-control form-control-alternative" v-model="password"/>
							    </div>
							</div>-->
						</div>
						<h6 class="heading-small text-muted mb-4">Documentos</h6>
						<div class="row">
							<div class="col-lg-6">
							    <div class="form-group focused">
							    	<label class="form-control-label mb-1">Carta de presentación (Opcional) - PDF</label>
							        <label class="form-control form-control-alternative file-box" for="input-carta-prec">Haz clic aquí para subir tu carta de presentación</label>
							        <input type="file" id="input-carta-prec" name="carta" accept=".pdf">
							    </div>
							</div>
							<div class="col-lg-6">
							    <div class="form-group focused">
							        <label class="form-control-label mb-1">CV - PDF</label>
							        <label class="form-control form-control-alternative file-box" for="input-cv">Haz clic aquí para subir tu CV</label>
							        <input type="file" id="input-cv" name="cv" accept=".pdf">
							    </div>
							</div>
						</div>
						<div class="row justify-content-center">
							<a href="#" @click="guardar_vacante" class="btn btn-sm btn-primary py-3">Guardar registro</a>	
						</div>
					</div>
					<div class="col-lg-4">
						<div class="row bg-white rounded-large justify-content-center">
							<?php if ($info_vacante[0] == null):?>
								<h1>Error: la vacante no existe</h1>
							<?php else: ?>	
							<h4 class="my-4">INFORMACIÓN DE LA VACANTE</h4>
							<div class="col-lg-11">
							    <div class="form-group focused text-center">
							        <h4 class="text-muted">TÍTULO</h4>
							        <p><?=$info_vacante[0]->TITULO?></p>
							    </div>
							</div>
							<div class="col-lg-11">
							    <div class="form-group focused text-center">
							        <h4 class="text-muted">DESCRIPICÓN</h4>
							        <p><?=$info_vacante[0]->JOB_DETAILS?></p>
							    </div>
							</div>
							<div class="col-lg-11">
							    <div class="form-group focused text-center">
							        <h4 class="text-muted">Requisitos</h4>
							        <p><?=$info_vacante[0]->CONOCIMIENTOS?></p>
							    </div>
							</div>
							<?php endif ?>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
<?='<script> var id_vacante ='.$info_vacante[0]->ID.'</script>'?>
<?='<script> var permalink_vacante ="'.$valor.'"</script>'?>