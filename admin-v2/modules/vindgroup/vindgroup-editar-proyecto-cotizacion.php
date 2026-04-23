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
		background-color: white;
	}
	#reporte{
		background-color: white;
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
			background-color: white;
	}
	.restrictions{
		font-size: 9px;
	}
	/* .background{
		background-color: #b6b5b5; 
	} */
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
	.header-img>img{
		width: 110px;
		height: 100px;
	}
	.header-title{
		width: 60%;
		font-size: 20px;
		margin-left: 22px;
		text-align: center;
	}
	.tabla-estilo{
		margin-top: 5px;
		margin-bottom: 20px;
	}
	.name-subheader{
		font-size: 15px;
		font-weight: bold;
		background-color: yellow;
	}
	.name-subheader-text{
		font-size: 12px;
	}
	.lista-ul{
		list-style: none;
	}
	.column-subheader{
		width: 50%;
	}
	.empresa-info-left{
		width: 50%;
		font-size: 16px;
		text-align: center;
		padding: 5px;
	}
	.empresa-info-rigth{
		width: 50%;
		font-size: 11px !important;
		text-align: center;
		padding: 5px;
	}
	.contacto-cliente{
		padding-left: 10px;
		margin-top: 10px;
	}
	.labels-contacto{
		width: 15%;
		text-align: left;
		font-size: 12px;
		margin-right: 5px;
	}
	.labels-contacto-value{
		width: 80%;
		text-align: left;
		font-size: 12px;
	}
	.background-y{
		background-color: yellow;
	}
	.celda-est{
		min-width: 50px;
		text-align: left;
	}
	.celda-lg{
		min-width: 175px;
		text-align: left;
	}
	.info-agente{
		width: 60%;
	}
	.desglose-detalle{
		width: 40%;
	}
	#label-costo-desglose{
		width: 60%;
		font-size: 12px;
		text-align: right;
	}
	#value-costo-desglose{
		width: 40%;
		font-size: 12px;
		text-align: right;
	}
	#label-agente-info{
		width: 50%;
		font-size: 12px;
		text-align: left;
	}
	#firma-agente-info{
		width: 50%;
		font-size: 13px;
		text-align: center;
	}	
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak> 
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 v-if="vistaNuevoProyecto" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Nueva cotizacion
				</h5>
				<h5 v-else class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Actualizar cotizacion
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span v-if="!vistaNuevoProyecto" class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{nombre}}</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Details-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div v-if="vistaNuevoProyecto" class="dropdown dropdown-inline ml-2">
					<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						Guardar
					</button>
					<div class="dropdown-menu dropdown-menu-sm">
						<ul class="navi">
							<li class="navi-item"> 
								<a href="#" @click="guardar_proyecto()" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-medical-records"></i>
									</span>
									<span class="navi-text">Guardar</span>
								</a>
							</li>
						</ul>
					</div>
				</div>
				<!--end::Dropdown-->
				<!--begin::Dropdown-->
				<div v-else class="d-flex align-items-center">					
					<div>
					<button type="button" class="btn btn-primary font-weight-bold btn-sm"  @click="notif_envio_correo()" :disabled="status_email == 1">
							Enviar				
					</button>	    
					</div>

					<div class="dropdown dropdown-inline ml-2">
						<button type="button" class="btn btn-primary font-weight-bold btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							Guardar
						</button>
						<div class="dropdown-menu dropdown-menu-sm">
							<ul class="navi">
								<li class="navi-item">
									<a href="#" @click="editar_proyecto(1)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-writing"></i>
										</span>
										<span class="navi-text">Actualizar y seguir</span>
									</a>
								</li>
								<li class="navi-item">
									<a href="#" @click="editar_proyecto(2)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-medical-records"></i>
										</span>
										<span class="navi-text">Actualizar y agregar nuevo</span>
									</a>
								</li>
								<li class="navi-item">
									<a href="#" @click="editar_proyecto(3)" class="navi-link">
										<span class="navi-icon">
											<i class="flaticon2-hourglass-1"></i>
										</span>
										<span class="navi-text">Actualizar y salir</span>
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<!--end::Dropdown-->

			</div>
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
								<a class="nav-link active" href="#">
									<span class="nav-icon">
										<i class="far fa-id-card"></i>
									</span>
									<span class="nav-text font-size-lg">Datos Generales</span>
								</a>
							</li>
							<li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-proyecto-cotizacion-reporte&menu=vindgroup-proyecto-cotizacion-reporte&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Cotización</span>
								</a>
							</li>
							<!-- <li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
								<a class="nav-link" href="./?view=vindgroup-proyecto-cotizacion&menu=vindgroup-proyecto-cotizacion&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Costos extras</span>
								</a>
							</li> -->
							<li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
							<a class="nav-link" href="./?view=vindgroup-proyecto-cotizacion-comentarios&menu=vindgroup-proyecto-cotizacion-comentarios&id=<?php echo $_REQUEST['id']; ?>">
									<span class="nav-icon">
										<i class="fas fa-clipboard-list"></i>
									</span>
									<span class="nav-text font-size-lg">Comentarios</span>
								</a>
								</li>
							<!-- <li v-if="!vistaNuevoProyecto" class="nav-item mr-3">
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
					<div class="card-body">
						<form class="form">
							<div class="card-body">
								<div class="form-group row">
									<div class="col-lg-4">
										<label>Nombre del proyecto:</label>
										<input type="text" v-model="nombre"class="form-control" placeholder="Nombre del proyecto"/>
										<span class="form-text text-muted">Ingrese el nombre del proyecto</span>
									</div>
									<div class="col-lg-4">
										<label>Cliente: </label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-user"></i></span></div>
											<select id="select_cliente" class="form-control" v-model="op_cliente_selected">
												<option v-for="cliente in clientes" v-bind:value="{selected: cliente.ID}">{{cliente.NOMBRE_CONTACTO}}</option>
											</select>
										</div>
										<span class="form-text text-muted">Seleccione un cliente</span>
									</div>
									<div class="col-lg-4">
										<label>Parque eólico:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-certificate"></i></span></div>
											<select id="select_parque" v-on:blur="crear_codigo()" class="form-control" v-model="op_parque_selected" @change="onChangeParque()">
												<option v-for="parque in parques" v-bind:value="{selected: parque.ID}" v-bind:acrom="parque.ACRONIMO" v-bind:estado="parque.ESTADO" v-bind:numwtgs="parque.AEROGENERADORES">{{parque.PARQUE}}</option>
											</select>
										</div>
										<span class="form-text text-muted">Seleccione un Parque</span>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-lg-4">
										<label>Empresa:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-institution"></i></span></div>
											<select id="select_status" class="form-control" v-model="op_empresa_selected">
												<option v-for="empresa in empresas" v-bind:value="{selected: empresa.ID}">{{empresa.NOMBRE}}</option>
											</select>
										</div>
										<span class="form-text text-muted">Seleccione un Servicio</span>
									</div>
									<div class="col-lg-4">
										<label>Estado de la cotización:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-clipboard-check"></i></span></div>
											<select id="select_status" class="form-control" v-model="op_status_selected">
												<option v-bind:value="{selected: 'Pendiente'}"> Pendiente</option>
												<option v-bind:value="{selected: 'Aprobada'}"> Aprobada</option>
												<option v-bind:value="{selected: 'Rechazada'}"> Rechazada</option>
											</select>
										</div>
										<span class="form-text text-muted">Ingrese el estado de la cotizacion</span>
									</div>
									<div class="col-lg-4">
										<label>Codificacion del proyecto:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-id-card-alt"></i></span></div>
											 <input type="text" id="textCodigo" v-model="codigo" class="form-control" disabled>
										</div>
										<span class="form-text text-muted">Id del Proyecto</span>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-lg-4">
										<label>Fecha de inicio:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-calendar-check-o"></i></span></div>
											<input class="form-control" placeholder="" type="date" v-model="inicio" @change="onChangeWTG()"/>
										</div>
										<span class="form-text text-muted">Ingrese la fecha de inicio</span>
									</div>
									<div class="col-lg-4">
										<label>Fecha de fin:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-calendar-check-o"></i></span></div>
											<input class="form-control" type="date" v-model="fin" @change="onChangeWTG()" />
										</div>
										<span class="form-text text-muted">Ingrese la fehca de fin</span>
									</div>
									<div class="col-lg-4">
										<label>Moneda:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-money-bill-wave"></i></span></div>
											<select id="select_status" class="form-control" v-model="op_moneda_selected">
												<option v-bind:value="{selected: 'USD'}"> USD</option>
												<option v-bind:value="{selected: 'MXN'}"> MXN</option>
												<option v-bind:value="{selected: 'EUR'}"> EUR</option>
											</select>
										</div>
										<span class="form-text text-muted">Ingrese la moneda que trabajara en la cotización</span>
									</div>
								</div>
								<div class="form-group row d-flex justify-content-center">
									<div class="col-lg-6">
										<label>WTGS: </label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-briefcase"></i></span></div>
											<select id="select_status" class="form-control" v-model="op_wtgs_selected">
												<option v-bind:value="{selected: 'Horas hombre'}"> Horas Hombre</option>
												<option v-bind:value="{selected: 'WTGS'}"> WTGS</option>
											</select>
										</div>
										<span class="form-text text-muted">Seleccione un WTGS</span>
									</div>
								</div>

								<div class="form-group row">
									<div class="col-lg-6 ">
										<label>Servicio:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-certificate"></i></span></div>
											<select class="form-control" v-model="op_servicio_selected">
												<option v-for="servicio in servicios" v-bind:value="servicio.ID">{{servicio.NOMBRE}}</option>
											</select>
										</div>
										<span class="form-text text-muted">Seleccione un Servicio</span>
									</div>
									<!-- <div v-if="vistaNuevoProyecto == true" class="col-lg-1 d-flex flex-center">
										<div  class="dropdown dropdown-inline" data-toggle="tooltip" title="Agregar Servicio" data-placement="top" data-original-title="Agregar Servicio">
											<a class="btn btn-xs btn-light-success btn-icon" style="margin-right: 5px; " v-on:click="agregarServicio()">
												<i class="ki ki-plus icon-xs"></i>
											</a>
										</div>
									</div> -->
									<div class="col-lg-6">
										<label>Encargado del parque </label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-user-shield"></i></span></div>
											<select id="selectEncargado" class="form-control" v-model="encargadoE">
											</select>
											<div  class="dropdown dropdown-inline" data-toggle="tooltip" style="margin: auto;" title="Agregar Encargado" data-placement="top" data-original-title="Agregar Encargado">
											<a class="btn btn-sm btn-light-success btn-icon" data-toggle="modal" v-on:click="abrirModalEncargado()">
												<i class="la la-user-plus icon-lg"></i>
											</a>
										</div>
										</div>
										<span class="form-text text-muted">Seleccione un Encargado</span>
									</div>
								</div>
								<!-- <div v-if="numCotizaciones > 0" class="form-group row d-flex justify-content-center">
									<div v-for="(ietms,index) in numCotizaciones" class="col-lg-6"> -->
										<!--begin::Group-->
										<!-- <div :id="'formService'+index" >
											<label>Servicio:</label>
											<div class="input-group">
												<div class="input-group-prepend"><span class="input-group-text"><i class="la la-certificate"></i></span></div>
												<select class="form-control" :id="'serviceExtra'+index"  @change="capturarServicioSome()">
													<option v-for="servicio in servicios" v-bind:value="servicio.ID">{{servicio.NOMBRE}}</option>
												</select>
												<a :id="'eliminarServicio'+index" class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-servicio" data-toggle="tooltip" data-placement="top" data-original-title="Quitar servicio" @click="eliminarServicioSome(index)">
													<i class="fas fa-trash"></i>
												</a>
											</div>
										</div> -->
										<!--end::Group-->
									<!-- </div>	
								</div> -->
								<div class="form-group row d-flex justify-content-center">
									<h4>Solicitante de cotización</h4>
								</div>
								<div class="form-group row d-flex justify-content-center">
									<div class="col-lg-6">
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-user-shield"></i></span></div>
											<select id="selectSolicitante" class="form-control" v-model="encargadoE">
											</select>
											<div  class="dropdown dropdown-inline" data-toggle="tooltip" style="margin: auto;" title="Agregar un solicitante" data-placement="top" data-original-title="Agregar solicitante">
												<a class="btn btn-sm btn-light-success btn-icon" data-toggle="modal" v-on:click="abrirModalSolictante">
													<i class="la la-user-plus icon-lg"></i>
												</a>
											</div>
										</div>
										<span class="form-text text-muted">Seleccione un solicitante</span>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-lg-4">
										<label>Nombre:</label>
										<input type="text" class="form-control" placeholder="Nombre solicitante" v-model="nombreDelContacto" disabled/>
									</div>
									<div class="col-lg-4">
										<label>Telefono:</label>
										<div class="input-group">
										<div class="input-group-prepend"><span class="input-group-text"><i class="la la-mobile-phone"></i></span></div>
											<input type="text" class="form-control" placeholder="Telefono"  v-model="numeroDelContacto" disabled/>
										</div>
									</div>
									<div class="col-lg-4">
										<label>Correo:</label>
										<div class="input-group">
											<input type="email" class="form-control" placeholder="Correo" v-model="correoDelContacto" disabled/>
											<div class="input-group-append"><span class="input-group-text"><i class="la la-envelope"></i></span></div>
										</div>
									</div>
								</div>
								<div class="form-group row d-flex justify-content-center">
									<h4>Datos del redactor del documento</h4>
								</div>
								<div class="form-group row d-flex justify-content-center">
									<div class="col-lg-5">
										<label>Nombre:</label>
										<div class="input-group">
											<input type="text" class="form-control" placeholder="Nombre del redactor" v-model="nombreRedactor" disabled/>
										</div>
										<span class="form-text text-muted">Ingrese el nombre del redactor</span>
									</div>
									<div class="col-lg-5">
										<label>Puesto:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-bookmark-o"></i></span></div>
											<input type="text" class="form-control" placeholder="Puesto del redactor"  v-model="puestoRedactor" disabled/>
										</div>
										<span class="form-text text-muted">Ingrese el puesto del redactor</span>
									</div>
								</div>
							</div>
						</form>
					</div>
					<!--begin::Card body-->
				</div>
				<!--end::Card-->
			</div>
			<!--end::Container-->
		</div>		
		<!-- Modal descargar costos extras PDF 
		Formato almacenado para Requisiciones del departamento de Compras -->
		<!-- <div class="modal fade bd-example-modal-lg" id="modal-imprimir-cotizacion" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="modal-imprimir-cotizacion-label">
							Cotización pdf
						</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body d-flex justify-content-center" style="background-color: none;">
						<div id="reporte" v-html="reporte"></div>
					</div>
					<div class="modal-footer">
						<button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">
							Cerrar
						</button>
						<button v-on:click="print_comprobante" type="button" class="btn btn-primary">
							Imprimir
						</button>
					</div>
				</div>
			</div>
		</div> -->
		<div class="modal fade" id="modalEncargado" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog  modal-lg " role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Agregar encargado</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<form class="form">
							<div class="card-body">
								<div class="form-group row">
									<div class="col-lg-6">
										<label>Nombre:</label>
										<input type="text" class="form-control" placeholder="Nombre" v-model="nombreEncargado"/>
										<span class="form-text text-muted">Ingresa el nombre de encargado</span>
									</div>
									<div class="col-lg-6">
										<label>Puesto:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-bookmark-o"></i></span></div>
											<input type="text" class="form-control" placeholder="Puesto" v-model="puestoEncargado"/>
										</div>
										<span class="form-text text-muted">Ingresa un puesto</span>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-lg-6">
										<label>Telefono</label>
											<div class="input-group">
												<div class="input-group-prepend"><span class="input-group-text"><i class="la  la-mobile-phone"></i></span></div>
											<input type="number" class="form-control" placeholder="Telefono" v-model="telefonoEncargado"/>
											</div>
										<span class="form-text text-muted">Ingresa un telefono</span>
									</div>
									<div class="col-lg-6">
										<label>Correo:</label>
										<div class="input-group">
											<input type="email" class="form-control" placeholder="Correo" v-model="correoEncargado"/>
											<div class="input-group-append"><span class="input-group-text"><i class="la la-envelope"></i></span></div>
										</div>
										<span class="form-text text-muted">Ingresa un Correo</span>
									</div>
								</div>
								<div class="form-group row d-flex justify-content-center">
									<div class="col-lg-6">
										<label>Cliente: </label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-user"></i></span></div>
											<select id="select_cliente" class="form-control" v-model="op_cliente_encargado_selected">
												<option v-for="cliente in clientes" v-bind:value="{selected: cliente.ID}">{{cliente.NOMBRE_CONTACTO}}</option>
											</select>
										</div>
										<span class="form-text text-muted">Seleccione un cliente</span>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
						<button type="button" class="btn btn-primary font-weight-bold" v-on:click="agregarEncargado">Agregar</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="ModalSolicitante" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
			<div class="modal-dialog  modal-lg " role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Agregar Solicitante</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<i aria-hidden="true" class="ki ki-close"></i>
						</button>
					</div>
					<div class="modal-body">
						<form class="form">
							<div class="card-body">
								<div class="form-group row">
									<div class="col-lg-6">
										<label>Nombres:</label>
										<input type="text" class="form-control" placeholder="Nombre" v-model="nombreSoli"/>
										<span class="form-text text-muted">Ingresa el nombre del solicitante</span>
									</div>
									<div class="col-lg-6">
										<label>Apellidos:</label>
										<input type="text" class="form-control" placeholder="Apellido" v-model="apellidoSoli"/>
										<span class="form-text text-muted">Ingresa los apellidos del solicitante</span>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-lg-6">
										<label>Puesto:</label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-bookmark-o"></i></span></div>
											<input type="text" class="form-control" placeholder="Puesto" v-model="puestoSoli"/>
										</div>
										<span class="form-text text-muted">Ingresa un puesto</span>
									</div>
									<div class="col-lg-6">
										<label>Telefono</label>
											<div class="input-group">
												<div class="input-group-prepend"><span class="input-group-text"><i class="la  la-mobile-phone"></i></span></div>
											<input type="number" class="form-control" placeholder="Telefono" v-model="telefonoSoli"/>
											</div>
										<span class="form-text text-muted">Ingresa un telefono</span>
									</div>
									
								</div>
								<div class="form-group row">
									<div class="col-lg-6">
										<label>Correo:</label>
										<div class="input-group">
											<input type="email" class="form-control" placeholder="Correo" v-model="correoSoli"/>
											<div class="input-group-append"><span class="input-group-text"><i class="la la-envelope"></i></span></div>
										</div>
										<span class="form-text text-muted">Ingresa un Correo</span>
									</div>
									<div class="col-lg-6">
										<label>Cliente: </label>
										<div class="input-group">
											<div class="input-group-prepend"><span class="input-group-text"><i class="la la-user"></i></span></div>
											<select id="select_cliente" class="form-control" v-model="op_cliente_soli_selected">
												<option v-for="cliente in clientes" v-bind:value="{selected: cliente.ID}">{{cliente.NOMBRE_CONTACTO}}</option>
											</select>
										</div>
										<span class="form-text text-muted">Seleccione un cliente</span>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
						<button type="button" class="btn btn-primary font-weight-bold" v-on:click="agregarSolictante">Agregar</button>
					</div>
				</div>
			</div>
		</div>
	
	<!--end::Entry-->
</div>
<!--end::Content-->

	

	<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>
