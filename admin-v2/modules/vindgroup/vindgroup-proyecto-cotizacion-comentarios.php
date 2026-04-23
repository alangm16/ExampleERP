<style>
	@font-face {
	font-family: 'ArialNarrow';
	src: url('./assets/fonts/ArialNarrow.ttf');
	}
	.title{
		font-size: 11px;
	}
	.reporte{
		align-items: center;
		display: flex;
		flex-direction: column;
		background-color: none;
	}
	#reporte{
		background-color: none;
	}
	.reporte table, .reporte  th, .reporte td {
		border: 1px solid black;
		border-collapse: collapse;
		text-align: center;
		font-family: 'Arial_Narrow';
	}
			
	.espacio  {
		height:26px;

		
	}
	.campo {
		width: 120px;
	}
	.left {
		height: 30px;
		width: 100px;
	}
	table {
			width: 100%; 
			background-color: none;
	}
	.restrictions{
		font-size: 9px;
	}
	.background{
		background-color: #b6b5b5; 
	}
	.actividadesM{
			min-width: 350px;
			text-align: left;
	}
	.actividadesm{
			min-width: 150px;
			text-align: left;
	}
	table {
		overflow-x:auto;
	}
	table td {
		word-wrap: break-word;
		max-width: 500px;
	}
	#datatable-actividades td {
		white-space:inherit;
	}
	.total{
		border-top: 2px solid black !important;
	}
	.texto-f{
		width: 100%;
		text-align: justify;
		margin-bottom: 10px;
		line-height: 25px;
	}
	.titulo-cliente{
		width: 100%;
		font-size: 15px;
		margin-bottom: 20px;
		margin-top: 15px;
		text-align: left;
	}
	.header-logo{
		width: 100%;
	}
	.header-img{
		width: 30%;
		text-align: center;
	}
	.header-title{
		width: 60%;
		font-size: 20px;
		margin-left: 22px;
	}
	.header-empresa{
		width: 100%;
		text-align: center;
		font-size: 17px;
	}
	.tabla-estilo{
		margin-top: 5px;
		margin-bottom: 20px;
	}
	.textarea-container {
	position: relative;
	}

	#myTextarea {
	width: 85%;
	}

	#button-container {
	position: absolute;
	bottom: 0;
	right: 0;
	width: 15%;
	height: 100%;
	}
	#myButton {
	width: 100% ;
	height: 100%;
	background-color: #fcca03;
	color: #000;
	/* quitar el borde */
	border: none;
	display: flex;
    justify-content: center;
    align-items: center;
	border-radius: 0 5px 5px 0;
	}
	#myButton:hover {
	background-color: #333;
	color:  #fcca03;
	}
	.scroll 
	{
		height: 400px;
		overflow: auto;
	}
	.scroll::-webkit-scrollbar 
	{
		width: 7px;
	}
	.scroll::-webkit-scrollbar-thumb 
	{
		background: #fcca03 !important;
		border-radius: 5px;
	}
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
				<i class="far fa-caret-square-left"></i>
				</a>
				<!--begin::Title-->
				<h5  class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Costos de proyecto
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}} </span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<!-- <div class="d-flex align-items-center"> -->
				<!-- <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" @click="abrir_modal_correo()" data-toggle="tooltip" data-placement="top" data-original-title="Enviar correo">
                    <i class="far fa-envelope"></i>
				<a href="#" id="export_excel" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a excel">
					<i class="fas fa-download"></i>
				</a>
				<div v-show="mostrarDescargaCostos">
					<a id="exportar_pdf" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Descargar a pdf" @click="modal_cotizacion_reporte()">
						<i class="far fa-file-pdf"></i>
					</a>
				</div>
				<a @click="abrir_modal_vacante('agregar')" class="btn btn-success btn-hover-success btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Nuevo costo extra">
					<i class="far fa-plus-square"></i>
				</a> -->
				<!--end::Dropdown-->
			<!-- </div> -->
			<!--end::Toolbar-->

		</div>
	</div>
	<div class="d-flex flex-column-fluid">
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
								<a class="nav-link" href="./?view=vindgroup-proyecto-cotizacion-reporte&menu=vindgroup-proyecto-cotizacion-reporte&id=<?php echo $_REQUEST['id']; ?>">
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
								<a class="nav-link active"  href="#">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Comentarios</span>
								</a>
							</li>
								<!--end::Item-->
							</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<form class="form" id="kt_form">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="curso_datos_generales123312423523" role="tabpanel">
							<!--begin::Row-->
							<div class="card-body">
								<!--begin::Forms Widget 11-->
										<div class="card card-custom gutter-b">
											<!--begin::Body-->
											<div class="card-body">
												<!--begin::Top-->
												<div class="d-flex align-items-center">
													<!--begin::Symbol-->
													<div class="symbol symbol-45 symbol-light mr-5">
														<span class="symbol-label">
															<span class="svg-icon svg-icon-lg svg-icon-primary">
																<!--begin::Svg Icon | path:assets/media/svg/icons/General/Clipboard.svg-->
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<rect x="0" y="0" width="24" height="24" />
																		<path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3" />
																		<path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000" />
																		<rect fill="#000000" opacity="0.3" x="7" y="10" width="5" height="2" rx="1" />
																		<rect fill="#000000" opacity="0.3" x="7" y="14" width="9" height="2" rx="1" />
																	</g>
																</svg>
																<!--end::Svg Icon-->
															</span>
														</span>
													</div>
													<!--end::Symbol-->
													<!--begin::Info-->
													<div class="d-flex flex-column flex-grow-1">
														<a href="#" class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder">Comentarios</a>
														<div class="d-flex">
															<div class="d-flex align-items-center pr-5">
																<span class="svg-icon svg-icon-md svg-icon-primary pr-1">
																	<!--begin::Svg Icon | path:assets/media/svg/icons/Home/Clock.svg-->
																	<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																		<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																			<rect x="0" y="0" width="24" height="24" />
																			<path d="M12,22 C7.02943725,22 3,17.9705627 3,13 C3,8.02943725 7.02943725,4 12,4 C16.9705627,4 21,8.02943725 21,13 C21,17.9705627 16.9705627,22 12,22 Z" fill="#000000" opacity="0.3" />
																			<path d="M11.9630156,7.5 L12.0475062,7.5 C12.3043819,7.5 12.5194647,7.69464724 12.5450248,7.95024814 L13,12.5 L16.2480695,14.3560397 C16.403857,14.4450611 16.5,14.6107328 16.5,14.7901613 L16.5,15 C16.5,15.2109164 16.3290185,15.3818979 16.1181021,15.3818979 C16.0841582,15.3818979 16.0503659,15.3773725 16.0176181,15.3684413 L11.3986612,14.1087258 C11.1672824,14.0456225 11.0132986,13.8271186 11.0316926,13.5879956 L11.4644883,7.96165175 C11.4845267,7.70115317 11.7017474,7.5 11.9630156,7.5 Z" fill="#000000" />
																		</g>
																	</svg>
																	<!--end::Svg Icon-->
																</span>
																<span class="text-muted font-weight-bold">{{cotizacion[0].FECHA_CREACION.split(' ')[0]}}</span>
															</div>
															<div class="d-flex align-items-center">
																<span class="svg-icon svg-icon-md svg-icon-primary pr-1">
																	<!--begin::Svg Icon | path:assets/media/svg/icons/Layout/Layout-arrange.svg-->
																	<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																		<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																			<rect x="0" y="0" width="24" height="24" />
																			<path d="M5.5,4 L9.5,4 C10.3284271,4 11,4.67157288 11,5.5 L11,6.5 C11,7.32842712 10.3284271,8 9.5,8 L5.5,8 C4.67157288,8 4,7.32842712 4,6.5 L4,5.5 C4,4.67157288 4.67157288,4 5.5,4 Z M14.5,16 L18.5,16 C19.3284271,16 20,16.6715729 20,17.5 L20,18.5 C20,19.3284271 19.3284271,20 18.5,20 L14.5,20 C13.6715729,20 13,19.3284271 13,18.5 L13,17.5 C13,16.6715729 13.6715729,16 14.5,16 Z" fill="#000000" />
																			<path d="M5.5,10 L9.5,10 C10.3284271,10 11,10.6715729 11,11.5 L11,18.5 C11,19.3284271 10.3284271,20 9.5,20 L5.5,20 C4.67157288,20 4,19.3284271 4,18.5 L4,11.5 C4,10.6715729 4.67157288,10 5.5,10 Z M14.5,4 L18.5,4 C19.3284271,4 20,4.67157288 20,5.5 L20,12.5 C20,13.3284271 19.3284271,14 18.5,14 L14.5,14 C13.6715729,14 13,13.3284271 13,12.5 L13,5.5 C13,4.67157288 13.6715729,4 14.5,4 Z" fill="#000000" opacity="0.3" />
																		</g>
																	</svg>
																	<!--end::Svg Icon-->
																</span>
																<span class="text-muted font-weight-bold">{{cotizacion[0].CODIGO}}</span>
															</div>
														</div>
													</div>
													<!--end::Info-->
												</div>
												<!--end::Top-->
												<!--begin::Bottom-->
												<div class="pt-3 scroll" id="comentarios">
													<!--begin::Text-->
													<!-- <p class="text-dark-75 font-size-lg font-weight-normal pt-5 mb-6">Outlines keep you honest. They stop you from indulging in poorly thought-out metaphors</p> -->
													<!--end::Text-->
													<!--begin::Item-->
													<div class="d-flex pt-5" v-for="comentario in comentarios">
														<!--begin::Symbol-->
														<div class="symbol symbol-40 symbol-light-success mr-5 mt-1">
															<span class="symbol-label">
																<img src="assets/media/svg/avatars/009-boy-4.svg" class="h-75 align-self-end" alt="" />
															</span>
														</div>
														<!--end::Symbol-->
														<!--begin::Info-->
														<div class="d-flex flex-column flex-row-fluid">
															<!--begin::Info-->
															<div class="d-flex align-items-center flex-wrap">
																<a href="#" class="text-dark-75 text-hover-primary mb-1 font-size-lg font-weight-bolder pr-6">{{comentario.USUARIO}}</a>
																<span class="text-muted font-weight-normal flex-grow-1 font-size-sm">{{comentario.FECHA.split(' ')[1]}}</span>
																<span class="text-muted font-weight-normal font-size-sm">{{comentario.FECHA.split(' ')[0]}}</span>
															</div>
															<span class="text-dark-75 font-size-sm font-weight-normal pt-1">{{comentario.COMENTARIO}}</span>
															<!--end::Info-->
														</div>
														<!--end::Info-->
													</div>
													<!--end::Item-->
													
												</div>
												<!--end::Bottom-->
												<!--begin::Separator-->
												<div class="separator separator-solid mt-9 mb-4"></div>
												<!--end::Separator-->
												<!--begin::Editor-->
												<form class="position-relative">
													<!-- agregar el boton a lado de un textarea -->
													<div class="textarea-container">
													<textarea class="my-textarea form-control border-0 p-0 pr-10 resize-none " id="myTextarea" placeholder="Comentarios" v-model="comentario"rows="2" cols="50"></textarea>
													<div id="button-container">
														<a id="myButton" data-toggle="tooltip" title="Enviar" @click="enviarComentario()">
															<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send" viewBox="0 0 16 16">
															<path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z"/>
															</svg>
														</a>
													</div>
													</div>
													
												</form>
												<!--edit::Editor-->
											</div>
											<!--end::Body-->
										</div>
										<!--end::Forms Widget 11-->
							</div>		
							<!--end::Row-->
						</div>
						<!--end::Tab-->
					</div>
				</form>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>

</div>

<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>