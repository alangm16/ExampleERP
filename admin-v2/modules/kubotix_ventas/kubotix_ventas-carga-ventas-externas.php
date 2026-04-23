<!-- Styles del wizard -->
<link href="assets/css/pages/wizard/wizard-6.css" rel="stylesheet" type="text/css" />
<!-- End styles -->
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark mt-2 mb-2 mr-5">Carga masiva de ventas externas</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<!-- -->
			<span class="text-dark-50 font-weight-bold ml-5 " id="kt_subheader_total">
				{{total_de_resultados}} ventas externas a cargar
			</span>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
        <div class="d-flex align-items-center">
			<a v-if="btn_cargar_visible" @click="abrir_modal_wizard()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Cargar archivo Excel para ventas"> <i class="fas fa-file-upload icon-lg"></i> Cargar archivo</a>
            <a v-if="btn_guardar_visible" @click="guardar()" v-bind:class="btn_guardar_enabled? '' : 'disabled'" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Clic aquí para guardar los productos"> <i class="fas fa-save icon-lg"></i> Guardar </a>
			<a v-if="btn_guardar_visible" @click="cancelar()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2"> <i class="fas fa-undo icon-lg"></i> Cancelar </a>
		</div>
		<!--end::Toolbar-->
	</div>
</div>
<!-- -->
<div class="content d-flex flex-column flex-column-fluid"  style="padding: 0px; position: relative; top: 5px;" id="vue-content">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
			<!--begin::Card-->
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em; height: 80vh!important; overflow-y: auto;">
					<div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-movimientos">
							<thead>
								<tr>
									<th style="width: 7%">{{TITULOS_ETIQUETAS_TEXTOS.titulo_columna_proceso??'PROCESO'}}</th>
									<th style="width:10%">{{TITULOS_ETIQUETAS_TEXTOS.titulo_columna_codigo??'CÓDIGO'}}</th>
									<th style="width:25%">{{TITULOS_ETIQUETAS_TEXTOS.titulo_columna_producto??'PRODUCTO'}}</th>
									<th style="width:25%">{{TITULOS_ETIQUETAS_TEXTOS.titulo_columna_detalles??'DETALLES'}}</th>
                                    <th style="width:25%">{{TITULOS_ETIQUETAS_TEXTOS.titulo_columna_incidencias??'INCIDENCIAS'}}</th>
                                    <th style="width:15%">{{TITULOS_ETIQUETAS_TEXTOS.titulo_columna_acciones??'ACCIONES'}}</th>
								</tr>
							</thead>
							<tbody>
								<template v-for="(producto, index_producto) in productos_en_lista">
									<tr role="row" class="odd" :class="producto.INCIDENCIA_GENERAL" style="vertical-align: middle;" :key="index_producto" >
										<td>
                                            <span>
                                                <i :class="'fa ' + (producto.INCIDENCIA_GENERAL == `discarded-row`? 'fa-eye' : producto.INCIDENCIA_GENERAL == `success-row`? 'fa-check-circle' : producto.INCIDENCIA_GENERAL == `warning-row`? 'fa-exclamation-circle': producto.INCIDENCIA_GENERAL == `fixed-row`? 'fa-tools': 'fa-times-circle')  + ' icon-2x'" :style="{ color:  (producto.INCIDENCIA_GENERAL == `success-row` || producto.INCIDENCIA_GENERAL == `discarded-row`? '#00A103' : producto.INCIDENCIA_GENERAL == `warning-row`? '#FFA514': producto.INCIDENCIA_GENERAL == `fixed-row`? '#0C67C2': '#8A0315') }"></i>
                                            </span>
                                        </td>
										<td>{{producto["CODIGO"]}}</td>
										<td>{{producto["NOMBRE_PRODUCTO"]}}</td>
										<td>
											<span>Cliente: <strong>{{producto["CLIENTE"]}}</strong></span><br>
											<span>Telefono del cliente: <strong>{{producto["TELEFONO_CLIENTE"]}}</strong></span><br>
											<span>Correo del cliente: <strong>{{producto["CORREO_CLIENTE"]}}</strong></span><br>
											<span>Monto:$ {{producto["MONTO"]}}</span><br>
											<span>Cantidad: {{producto["CANTIDAD"]}}</span><br>
											<span>Status: {{ producto.STATUS }}</span><br>
											<span class="text-muted">
												Usuario que hizo la venta: {{ producto["USUARIO"] ? producto["USUARIO"] : 'Sin información' }}
											</span><br>
											<span class="text-muted">Fecha: {{ producto.FECHA}}</span><br>
										</td>
										<td>
											<div class="container">
												<div class="row" v-for="(incidencia, index_incidencia) in producto.INCIDENCIAS" :key="index_incidencia">
													<div class="col-1 text-center my-auto">
														<span>
															<i :class="'fa ' + (incidencia.CLASS == `discarded-row`? 'fa-eye' : incidencia.CLASS == `success-row`? 'fa-check-circle' : incidencia.CLASS == `warning-row`? 'fa-exclamation-circle': incidencia.CLASS == `fixed-row`? 'fa-tools': 'fa-times-circle')  + ' icon-md'" :style="{ color:  (incidencia.CLASS == `success-row` || incidencia.CLASS == `discarded-row`? '#00A103' : incidencia.CLASS == `warning-row`? '#FFA514': incidencia.CLASS == `fixed-row`? '#0C67C2': '#8A0315') }"></i>
														</span>
													</div>
													<div class="col-10 text-wrap text-left">
															{{incidencia.MENSAJE}}
													</div>
												</div>
											</div>
                                        </td>

										<td>
											<div class="text-wrap my-auto" v-if="producto.INCIDENCIA_GENERAL != 'success-row'  && producto.INCIDENCIA_GENERAL != 'discarded-row' && !producto.RESUELTO">
												<div class="btn-group dropdown">
													<button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
														Opciones
													</button>
													<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
														<a v-for="(incidencia, index_incidencia) in producto.INCIDENCIAS" :key="index_incidencia" class="dropdown-item" v-if="!incidencia.RESUELTO" @click="incidencia.EVENTO(index_producto, index_incidencia, producto)">{{incidencia.TEXTO_ITEM}}</a>
														<div class="dropdown-divider"></div>
														<a class="dropdown-item" @click="descartar_registro(index_producto)"> Descartar registro </a>
													</div>
												</div>
											</div>
											<div v-else>
												<strong> - </strong>
											</div>
										</td>
									</tr>
								</template>
								<template v-if="productos_en_lista.length === 0">
									<tr>
										<td colspan="14" class="text-center">
											<h2 class="text-dark-50 my-5">No se han encontrado resultados.</h2>
											<h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber cargado un archivo</h5>
										</td>
									</tr>
								</template>
							</tbody>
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
</div>

<!--begin::Modal Wizard (carga ventas) -->
<div class="modal fade" id="vue-modal-wizard" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog  modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Carga de ventas</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
				<!--begin::Entry-->
				<div class="d-flex flex-column-fluid">
					<!--begin::Container-->
					<div class="container">
						<div class="card card-custom">
							<div class="card-body p-0">
								<!--begin::Wizard 6-->
								<div class="wizard wizard-6 d-flex flex-column flex-lg-row flex-column-fluid" id="kt_wizard">
									<!--begin::Container-->
									<div class="wizard-content d-flex flex-column mx-auto w-100 w-md-900px">
										<!--begin::Nav-->
										<div class="d-flex flex-column-auto flex-column px-10">
											<!--begin: Wizard Nav-->
											<div class="wizard-nav  d-flex flex-column align-items-center align-items-md-start">
												<!--begin::Wizard Steps-->
												<div class="wizard-steps d-flex flex-column flex-md-row">
													<!--begin::Wizard Step 1 Nav-->
													<div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step" data-wizard-state="current">
														<div class="wizard-wrapper pr-lg-7 pr-5">
															<div class="wizard-icon">
																<i class="wizard-check ki ki-check"></i>
																<span class="wizard-number">1</span>
															</div>
															<div class="wizard-label mr-3">
																<h3 class="wizard-title">Cargar archivo</h3>
																
															</div>
															<span class="svg-icon">
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<polygon points="0 0 24 0 24 24 0 24" />
																		<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
																		<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
																	</g>
																</svg>
															</span>
														</div>
													</div>
													<!--end::Wizard Step 1 Nav-->
													<!--begin::Wizard Step 2 Nav-->
													<div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
														<div class="wizard-wrapper pr-lg-7 pr-5">
															<div class="wizard-icon">
																<i class="wizard-check ki ki-check"></i>
																<span class="wizard-number">2</span>
															</div>
															<div class="wizard-label mr-3">
																<h3 class="wizard-title">Configuración</h3>
																<!-- <div class="wizard-desc">Residential address</div> -->
															</div>
															<span class="svg-icon">
																<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<polygon points="0 0 24 0 24 24 0 24" />
																		<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
																		<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
																	</g>
																</svg>
															</span>
														</div>
													</div>
													<!--end::Wizard Step 2 Nav-->
													<!--begin::Wizard Step 3 Nav-->
													<div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
														<div class="wizard-wrapper pr-lg-7 pr-5">
															<div class="wizard-icon">
																<i class="wizard-check ki ki-check"></i>
																<span class="wizard-number">3</span>
															</div>
															<div class="wizard-label">
																<h3 class="wizard-title">Ajustes extras</h3>
																<!-- <div class="wizard-desc">Submit form</div> -->
															</div>
														</div>
													</div>
													<!--end::Wizard Step 3 Nav-->
													<!--begin::Wizard Step 4 Nav-->
													<div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
														<div class="wizard-wrapper">
															<div class="wizard-icon">
																<i class="wizard-check ki ki-check"></i>
																<span class="wizard-number">4</span>
															</div>
															<div class="wizard-label">
																<h3 class="wizard-title">¡Completado!</h3>
																<!-- <div class="wizard-desc">Submit form</div> -->
															</div>
														</div>
													</div>
													<!--end::Wizard Step 4 Nav-->
												</div>
												<!--end::Wizard Steps-->
											</div>
											<!--end: Wizard Nav-->
										</div>
										<!--end::Nav-->
										<!--begin::Form-->
										<form class="px-10" novalidate="novalidate" id="kt_wizard_form">
											<!--begin: Wizard Step 1-->
											<div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
												<!--begin::Title-->
												<div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
													<h3 class="font-weight-bolder text-dark font-size-h4">Carga de archivo Excel</h3>
													<div class="text-muted font-weight-bold font-size-h6">
														<div v-if="TITULOS_ETIQUETAS_TEXTOS.indicaciones_generales" v-html="TITULOS_ETIQUETAS_TEXTOS.indicaciones_generales">

														</div>
														<div v-else>
															Sube un archivo de extensión xlsx, asegúrate de tener las columnas: 
															<strong>Cliente (Nombre y Apellido)</strong>, <strong>Producto</strong>, <strong>Cantidad</strong>, 
															<strong>Monto</strong>, <strong>Descripción</strong>, <strong>Status</strong>, <strong>Comentarios</strong>,
															<strong>Fecha</strong>
														</div>
													</div>
												</div>
												<!--begin::Title-->
												<div class="form-group">
													<div id="dropzone-excel-ventas2" name="dropzone" class="col-8 m-auto dropzone dropzone-default dropzone-primary dz-clickable">
														<div class="dropzone-msg dz-message needsclick">
														<h3 class="dropzone-msg-title">
															Archivos XLSX (Libro de excel)
														</h3> 
														<span class="dropzone-msg-desc">Arrastra tu archivo y suéltalo o haz clic aquí.</span>
														</div>
														<div class="progress">
															<div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" :style="`width: ${progressWidth}%`">{{ progressWidth == 100 ? 'Completado' : progressWidth + '%' }}</div>
														</div>
													</div>
												</div>
												<div class="row " v-if="colum_excel.length > 0">
													<h5 class="text-center col-12 col-12">
														Columnas encontradas</h5>
												</div>
												<div class="form-group row d-flex justify-content-center" v-if="colum_excel.length > 0" style="overflow-x: auto; max-height: 13vh;">
													<div v-for="colum in colum_excel" class=" flex-wrap mr-3 ">
														<label for="">
														<span class="label label-lg label-inline label-light-primary font-weight-bold">{{ colum }}</span>
														</label>
													</div>
												</div>
											</div>
											<!--end: Wizard Step 1-->
											<!--begin: Wizard Step 2-->
											<div class="pb-5" data-wizard-type="step-content">
												<!--begin::Title-->
												<div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
													<h3 class="font-weight-bolder text-dark font-size-h4">Configuración de columnas</h3>
													<div class="text-muted font-weight-bold font-size-h6">
														Se necesita que selecciones la relación de las columnas de tu archivo con los campos requeridos para la carga de ventas, los campos requeridos son los marcados con <span class="text-danger">*</span>
													</div>
												</div>
												<!--begin::Title-->
												<div class="row" style="overflow-y: auto; max-height: 49vh;">
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_codigo??'CÓDIGO'}}<span class="text-danger"></span></label>
															<select name="CODIGO" class="form-control rounded-lg" v-model="cell_codigo" @change="agregar_select(0,cell_codigo)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene el código de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_nombre_producto??'NOMBRE DEL PRODUCTO'}}<span class="text-danger">*</span></label>
															<select name="NOMBRE_PRODUCTO" class="form-control rounded-lg" v-model="cell_producto" @change="agregar_select(1,cell_producto)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene el nombre de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_cliente??'CLIENTE'}}</label>
															<select name="fecha" class="form-control rounded-lg" v-model="cell_cliente" @change="agregar_select(2,cell_cliente)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene el cliente de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_telefono_cliente??'TELÉFONO CLIENTE'}}</label>
															<select name="fecha" class="form-control rounded-lg" v-model="cell_telefono_cliente" @change="agregar_select(3,cell_telefono_cliente)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene el cliente de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_correo_cliente??'CORREO CLIENTE'}}</label>
															<select name="fecha" class="form-control rounded-lg" v-model="cell_correo_cliente" @change="agregar_select(4,cell_correo_cliente)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene el cliente de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_status??'STATUS'}}</label>
															<select name="fecha" class="form-control rounded-lg" v-model="cell_status" @change="agregar_select(5,cell_status)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene el status de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_cantidad??'CANTIDAD'}}<span class="text-danger">*</span></label>
															<select name="CANTIDAD" class="form-control rounded-lg" v-model="cell_cantidad" @change="agregar_select(6,cell_cantidad)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene la cantidad de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_descripcion??'DESCRIPCIÓN'}}</label>
															<select name="country" class="form-control rounded-lg" v-model="cell_desc" @change="agregar_select(7,cell_desc)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene la descripción de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_monto??'MONTO'}}</label>
															<select name="country" class="form-control rounded-lg" v-model="cell_monto" @change="agregar_select(8,cell_monto)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene el monto de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_usuario??'USUARIO'}}</label>
															<select name="usuario" class="form-control rounded-lg" v-model="cell_usuario" @change="agregar_select(9,cell_usuario)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene el usuario que atendió la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													<div class="col-xl-4">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{TITULOS_ETIQUETAS_TEXTOS.select_fecha_movimiento??'FECHA DEL MOVIMIENTO'}}</label>
															<select name="fecha" class="form-control rounded-lg" v-model="cell_fecha" @change="agregar_select(10,cell_fecha)">
																<option value="">Select</option>
																<option v-for="colum in colum_excel" :value="colum" :disabled="colum_seleccionados.includes(colum)" :class="{'text-muted': colum_seleccionados.includes(colum)}">{{ colum }}</option>
															</select>
															<span class="form-text text-muted">Selecione la columna que contiene la fecha de movimiento de la venta.</span>
														</div>
														<!--end::Input-->
													</div>
													
												</div>
											</div>
											<!--end: Wizard Step 2-->
											<!--begin: Wizard Step 3-->
											<div class="pb-5" data-wizard-type="step-content">
												<!--begin::Title-->
												<div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
													<h3 class="font-weight-bolder text-dark font-size-h4">Agrega caracteristicas al producto de las ventas externas</h3>
													<div class="text-muted font-weight-bold font-size-h5">Marca las columnas que deseas agregar como caracteristicas del producto.</div>
												</div>
												<!--end::Title-->
												<div class="form-group row">
													<label class="col-form-label">Agregar caracteristicas al producto</label>
													<div class="col-form-label" style="overflow-y: auto; max-height: 13vh;">
														<div class="d-flex flex-wrap">
															<label class="checkbox p-4 checkbox-success" v-for="(colum, index) in caracteristicas_selected" :key="index" >
																<input type="checkbox" name="Checkboxes5" :value="colum" @change="agregar_caracteristica(colum)" v-model="checkbox_selected">
																<span class="mr-2">
																</span>
																{{ colum }}
															</label>
															
														</div>
														<span class="form-text text-muted">Selecciona las columnas que deseas agregar como caracteristicas del producto.</span>
													</div>
												</div>
												<div class="row" style="overflow-y: auto; max-height: 26vh;">
													<div class="col-xl-4" v-for="(carac,index) in caracteristicas" v-if="carac.name">
														<!--begin::Select-->
														<div class="form-group">
															<label class="font-weight-bolder text-dark">{{carac.name}}<span class="text-danger">*</span></label>
															<select name="NOMBRE_PRODUCTO" class="form-control rounded-lg" v-model="carac.rec" :name="carac.name.replace(' ','_')" @change="select_carac()">
																<option value="">Select</option>
																<option v-for="caracte in lista_caracteristicas" :value="caracte" :disabled="select_caracteristicas.includes(caracte.CARACTERISTICA)" :class="{'text-muted': select_caracteristicas.includes(caracte.CARACTERISTICA)}">{{ caracte.CARACTERISTICA }}</option>
															</select>
															<span class="form-text text-muted">{{carac.name}} 
																<span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Navigation\Arrow-right.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<polygon points="0 0 24 0 24 24 0 24"/>
																		<rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000) " x="11" y="5" width="2" height="14" rx="1"/>
																		<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997) "/>
																	</g>
																	</svg><!--end::Svg Icon-->
																</span> 
																{{carac.rec.CARACTERISTICA}}
															</span>
														</div>
														<!--end::Input-->
													</div>
												</div>
											</div>
											<!--end: Wizard Step 3-->
											<!--begin: Wizard Step 4-->
											<div class="pb-5" data-wizard-type="step-content">
												<!--begin::Title-->
												<div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
													<h3 class="font-weight-bolder text-dark font-size-h4">¡Completado!</h3>
													<div class="text-muted font-weight-bold font-size-h5">Revisa los datos y da click en finalizar</div>
												</div>
												<!--end::Title-->
												<!--begin::Section-->
												<h4 class="font-weight-bolder mb-3">
													<span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<polygon points="0 0 24 0 24 24 0 24"/>
																<path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
																<path d="M8.95128003,13.8153448 L10.9077535,13.8153448 L10.9077535,15.8230161 C10.9077535,16.0991584 11.1316112,16.3230161 11.4077535,16.3230161 L12.4310522,16.3230161 C12.7071946,16.3230161 12.9310522,16.0991584 12.9310522,15.8230161 L12.9310522,13.8153448 L14.8875257,13.8153448 C15.1636681,13.8153448 15.3875257,13.5914871 15.3875257,13.3153448 C15.3875257,13.1970331 15.345572,13.0825545 15.2691225,12.9922598 L12.3009997,9.48659872 C12.1225648,9.27584861 11.8070681,9.24965194 11.596318,9.42808682 C11.5752308,9.44594059 11.5556598,9.46551156 11.5378061,9.48659872 L8.56968321,12.9922598 C8.39124833,13.2030099 8.417445,13.5185067 8.62819511,13.6969416 C8.71848979,13.773391 8.8329684,13.8153448 8.95128003,13.8153448 Z" fill="#000000"/>
															</g>
														</svg><!--end::Svg Icon-->
													</span>
													Carga de archivo Excel
												</h4>
												<div class="text-dark-50 font-weight-bold line-height-lg pl-10 mb-8">
													<div class="font-size-lg font-weight-bolder">Nombre del archivo: <span class="text-muted">{{file_name.name}}</span> </div>
													<div class="font-size-lg font-weight-bolder">Status: <span class="label label-lg label-inline label-light-primary font-weight-bold">{{file_name.status}}</span></div>
												</div>
												<!--end::Section-->
												<!--begin::Section-->
												<h4 class="font-weight-bolder mb-1">
													<span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
														<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
															<rect x="0" y="0" width="24" height="24"/>
															<path d="M18.6225,9.75 L18.75,9.75 C19.9926407,9.75 21,10.7573593 21,12 C21,13.2426407 19.9926407,14.25 18.75,14.25 L18.6854912,14.249994 C18.4911876,14.250769 18.3158978,14.366855 18.2393549,14.5454486 C18.1556809,14.7351461 18.1942911,14.948087 18.3278301,15.0846699 L18.372535,15.129375 C18.7950334,15.5514036 19.03243,16.1240792 19.03243,16.72125 C19.03243,17.3184208 18.7950334,17.8910964 18.373125,18.312535 C17.9510964,18.7350334 17.3784208,18.97243 16.78125,18.97243 C16.1840792,18.97243 15.6114036,18.7350334 15.1896699,18.3128301 L15.1505513,18.2736469 C15.008087,18.1342911 14.7951461,18.0956809 14.6054486,18.1793549 C14.426855,18.2558978 14.310769,18.4311876 14.31,18.6225 L14.31,18.75 C14.31,19.9926407 13.3026407,21 12.06,21 C10.8173593,21 9.81,19.9926407 9.81,18.75 C9.80552409,18.4999185 9.67898539,18.3229986 9.44717599,18.2361469 C9.26485393,18.1556809 9.05191298,18.1942911 8.91533009,18.3278301 L8.870625,18.372535 C8.44859642,18.7950334 7.87592081,19.03243 7.27875,19.03243 C6.68157919,19.03243 6.10890358,18.7950334 5.68746499,18.373125 C5.26496665,17.9510964 5.02757002,17.3784208 5.02757002,16.78125 C5.02757002,16.1840792 5.26496665,15.6114036 5.68716991,15.1896699 L5.72635306,15.1505513 C5.86570889,15.008087 5.90431906,14.7951461 5.82064513,14.6054486 C5.74410223,14.426855 5.56881236,14.310769 5.3775,14.31 L5.25,14.31 C4.00735931,14.31 3,13.3026407 3,12.06 C3,10.8173593 4.00735931,9.81 5.25,9.81 C5.50008154,9.80552409 5.67700139,9.67898539 5.76385306,9.44717599 C5.84431906,9.26485393 5.80570889,9.05191298 5.67216991,8.91533009 L5.62746499,8.870625 C5.20496665,8.44859642 4.96757002,7.87592081 4.96757002,7.27875 C4.96757002,6.68157919 5.20496665,6.10890358 5.626875,5.68746499 C6.04890358,5.26496665 6.62157919,5.02757002 7.21875,5.02757002 C7.81592081,5.02757002 8.38859642,5.26496665 8.81033009,5.68716991 L8.84944872,5.72635306 C8.99191298,5.86570889 9.20485393,5.90431906 9.38717599,5.82385306 L9.49484664,5.80114977 C9.65041313,5.71688974 9.7492905,5.55401473 9.75,5.3775 L9.75,5.25 C9.75,4.00735931 10.7573593,3 12,3 C13.2426407,3 14.25,4.00735931 14.25,5.25 L14.249994,5.31450877 C14.250769,5.50881236 14.366855,5.68410223 14.552824,5.76385306 C14.7351461,5.84431906 14.948087,5.80570889 15.0846699,5.67216991 L15.129375,5.62746499 C15.5514036,5.20496665 16.1240792,4.96757002 16.72125,4.96757002 C17.3184208,4.96757002 17.8910964,5.20496665 18.312535,5.626875 C18.7350334,6.04890358 18.97243,6.62157919 18.97243,7.21875 C18.97243,7.81592081 18.7350334,8.38859642 18.3128301,8.81033009 L18.2736469,8.84944872 C18.1342911,8.99191298 18.0956809,9.20485393 18.1761469,9.38717599 L18.1988502,9.49484664 C18.2831103,9.65041313 18.4459853,9.7492905 18.6225,9.75 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
															<path d="M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z" fill="#000000"/>
														</g>
													</svg><!--end::Svg Icon--></span>
													Cofiguración de las columnas:
												</h4>
												<div style="overflow-y: auto; max-height: 22vh;">
													<div class="text-dark-50 font-weight-bold line-height-lg mb-8">
														<div v-for="carac in array_cells" v-if="!carac.ID">
															<span class="form-text text-muted pl-10">{{carac.ETIQUETA}} 
																<span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<polygon points="0 0 24 0 24 24 0 24"/>
																		<rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000) " x="11" y="5" width="2" height="14" rx="1"/>
																		<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997) "/>
																	</g>
																	</svg><!--end::Svg Icon-->
																</span> 
																{{carac.VALOR}}
															</span>
														</div>
													</div>
													<!--end::Section-->
													<!--begin::Section-->
													
												</div>
												<h4 class="font-weight-bolder mb-1">
													<span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Settings.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
														<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
															<rect opacity="0.200000003" x="0" y="0" width="24" height="24"/>
															<path d="M4.5,7 L9.5,7 C10.3284271,7 11,7.67157288 11,8.5 C11,9.32842712 10.3284271,10 9.5,10 L4.5,10 C3.67157288,10 3,9.32842712 3,8.5 C3,7.67157288 3.67157288,7 4.5,7 Z M13.5,15 L18.5,15 C19.3284271,15 20,15.6715729 20,16.5 C20,17.3284271 19.3284271,18 18.5,18 L13.5,18 C12.6715729,18 12,17.3284271 12,16.5 C12,15.6715729 12.6715729,15 13.5,15 Z" fill="#000000" opacity="0.3"/>
															<path d="M17,11 C15.3431458,11 14,9.65685425 14,8 C14,6.34314575 15.3431458,5 17,5 C18.6568542,5 20,6.34314575 20,8 C20,9.65685425 18.6568542,11 17,11 Z M6,19 C4.34314575,19 3,17.6568542 3,16 C3,14.3431458 4.34314575,13 6,13 C7.65685425,13 9,14.3431458 9,16 C9,17.6568542 7.65685425,19 6,19 Z" fill="#000000"/>
														</g>
													</svg>
													<span class="pulse-ring"></span>
													<!--end::Svg Icon--></span>
													Ajuste extras:
												</h4>
												<div style="overflow-y: auto; max-height: 15vh;">
													<div class="text-dark-50 font-weight-bold line-height-lg">
														<div v-for="carac in array_cells" v-if="carac.ID">
															<span class="form-text text-muted pl-10">{{carac.TEXTO}} 
																<span class="svg-icon svg-icon-primary pulse pulse-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
																	<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																		<polygon points="0 0 24 0 24 24 0 24"/>
																		<rect fill="#000000" opacity="0.3" transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000) " x="11" y="5" width="2" height="14" rx="1"/>
																		<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997) "/>
																	</g>
																	</svg><!--end::Svg Icon-->
																</span> 
																{{carac.VALOR}}
															</span>
														</div>
													</div>
													<div v-if="!caracteristicas.length">
														<span class="form-text text-muted pl-10">No hay ajustes extras</span>
													</div>
												</div>
												<!--end::Section-->
											</div>
											<!--end: Wizard Step 4-->
											<!--begin: Wizard Actions-->
											<div class="d-flex justify-content-between pt-7">
												<div class="mr-2">
													<button type="button" class="btn btn-light-primary font-weight-bolder font-size-h6 pr-8 pl-6 py-4 my-3 mr-3" data-wizard-type="action-prev">
													<span class="svg-icon svg-icon-md mr-2">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Left-2.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<polygon points="0 0 24 0 24 24 0 24" />
																<rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000)" x="14" y="7" width="2" height="10" rx="1" />
																<path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997)" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span>Regresar</button>
												</div>
												<div>
													<button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-submit" @click="agregar_info">Procesar 
													<span class="svg-icon svg-icon-md ml-2">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Right-2.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<polygon points="0 0 24 0 24 24 0 24" />
																<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
																<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span></button>
													<button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-next">Siguiente
													<span class="svg-icon svg-icon-md ml-2">
														<!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Right-2.svg-->
														<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
															<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
																<polygon points="0 0 24 0 24 24 0 24" />
																<rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
																<path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
															</g>
														</svg>
														<!--end::Svg Icon-->
													</span></button>
												</div>
											</div>
											<!--end: Wizard Actions-->
										</form>
										<!--end::Form-->
									</div>
									<!--end::Container-->
								</div>
								<!--end::Wizard 6-->
							</div>
							<!--end::Wizard-->
						</div>
					</div>
					<!--end::Container-->
				</div>
				<!--end::Entry-->
            </div>
        </div>
    </div>
</div>
<!--end::Modal Wizard (carga ventas) -->

<!--begin::Modal completar código -->
<div class="modal fade" id="vue-modal-capturar-codigo" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Capturar Código de venta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>
                        Código <span class="text-danger">*</span>
                    </label>
					<input type="number" min="1" required pattern="[0-9.]+" required v-model="sku" maxlength="100" class="form-control" placeholder="">
					<small class="form-text text-muted">Código de la venta.</small>
				</div>
            </div>
            <div class="modal-footer">
                <button @click="cerrar_modal" type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                <button @click="elegir_codigo" type="button" class="btn btn-primary font-weight-bold" :disabled="sku.trim() ==''">OK</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal completar código -->

<!--begin::Modal completar monto -->
<div class="modal fade" id="vue-modal-capturar-monto" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Capturar Monto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>
                        Monto <span class="text-danger">*</span>
                    </label>
					<input type="number" min="1" required pattern="[0-9.]+" required v-model="monto" maxlength="100" class="form-control" placeholder="">
					<small class="form-text text-muted">Monto total de la venta.</small>
				</div>
            </div>
            <div class="modal-footer">
                <button @click="cerrar_modal" type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                <button @click="elegir_monto" type="button" class="btn btn-primary font-weight-bold" :disabled="monto.trim() ==''">OK</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal completar monto -->

<!--begin::Modal completar cantidad -->
<div class="modal fade" id="vue-modal-capturar-cantidad" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Capturar Cantidad</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>
                        Cantidad <span class="text-danger">*</span>
                    </label>
					<input type="number" min="1" required pattern="[0-9.]+" required v-model="cantidad" maxlength="100" class="form-control" placeholder="">
					<small class="form-text text-muted">Cantidad total de la venta.</small>
				</div>
            </div>
            <div class="modal-footer">
                <button @click="cerrar_modal" type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                <button @click="elegir_cantidad" type="button" class="btn btn-primary font-weight-bold" :disabled="cantidad.trim() ==''">OK</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal completar cantidad -->

<!--begin::Modal cliente-->
<div class="modal fade" id="vue-modal-capturar-cliente" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
	<div class="modal-dialog modal-dialog-scrollable" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Registro de cliente</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<i aria-hidden="true" class="ki ki-close"></i>
				</button>
			</div>
			<div class="modal-header">
				<p>¿Está registrado con nosotros?</p>
			</div>
			<div class="modal-body">
				<ul class="nav nav-tabs">
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab" id="buscar_cliente" href="#buscar-tab" @click="opcionClientes('Buscar')">Buscar</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-toggle="tab" id="registrar_cliente" href="#registrar-tab"@click="opcionClientes('Registrar')">Registrar</a>
					</li>
				</ul>
					<div class="tab-content">
						<div class="tab-pane fade" id="buscar-tab">
							<div class="input-group mb-3 mt-4">
								<div class="input-group-prepend">
									<button class="btn btn-light" @click="buscar_clientes"><i class="fas fa-search"></i></button>
								</div>								
								<input type="text" class="form-control" placeholder="Buscar clientes por teléfono o email" v-model="info_cliente" @keyup.enter="buscar_clientes">
							</div>
							<div v-if="!info_cliente_resultados">
								<p>Aún no se realizan búsquedas.</p>
							</div>
							<div v-else>
								<div class="form-group">
									<div v-for="cliente in info_cliente_resultados" :key="cliente.ID" class="form-group row">									
										<div class="col-8">
											<p>Nombre: {{ cliente.NOMBRE }}</p>
											<p>Teléfono : {{ cliente.TELEFONO_1 }}</p>
											<p>Email: {{ cliente.EMAIL }}</p>
										</div>
										<div class="col-4 d-flex align-items-center">
											<button @click="seleccionar_cliente(cliente.ID), elegir_cliente()" class="btn btn-primary">Seleccionar</button>
										</div>
									</div>	
								</div>							
							</div>
							<div v-else>
								<p>No se encontraron resultados.</p>
							</div>
						</div>
						<div class="tab-pane fade mt-4" id="registrar-tab">
							<form>
								<div class="form-group">
									<label for="nombre">Nombre completo</label>
									<input type="text" class="form-control" id="nombre" name="nombre" v-model="usuario.nombre">
									<small class="form-text text-muted">Nombre completo del cliente.</small>
								</div>
								<div class="form-group">
									<label for="telefono1">Teléfono</label>
									<input type="text" class="form-control" id="telefono1" maxlength="20" @keydown="comprobar_telefono" name="telefono1" placeholder="ej. 5523242333" v-model="usuario.telefono1">
									<small class="form-text text-muted">Teléfono del cliente.</small>
								</div>
								<div class="form-group">
									<label for="email">Email</label>
									<input type="email" class="form-control" id="email" @keydown="comprobar_correo" name="email" v-model="usuario.email" placeholder="ej. jorge@gmail.com">
									<small class="form-text text-muted">Email del cliente.</small>
								</div>
								<button type="submit" id="btnRegistrarCliente" class="btn btn-sm btn-primary font-weight-bold" @click="registrarUsuario" style="float: right;">Registrar</button>
							</form>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" @click="limpiar_busqueda(); limpiar_registro();">Limpiar</button>
					<button @click="elegir_cliente" type="button" class="btn btn-primary font-weight-bold">OK</button>
				</div>
		</div>
	</div>
</div>
<!--end::Modal completar cliente -->

<script src="assets/js/pages/features/miscellaneous/xlsx.js"></script>