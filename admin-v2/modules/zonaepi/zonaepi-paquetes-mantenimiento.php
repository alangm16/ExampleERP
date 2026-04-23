<script src="https://unpkg.com/vue-select@latest"></script>
<link rel="stylesheet" href="https://unpkg.com/vue-select@latest/dist/vue-select.css">

<style>
    .check-product{
        position: relative;
        margin: 0;
    }
    .v-select .vs__dropdown-toggle{
        display: block;
        width: 100%;
        height: calc(1.5em + 1.3rem + 2px);
        padding: 0.65rem 1rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #3F4254;
        background-color: #ffffff;
        background-clip: padding-box;
        border: 1px solid #E4E6EF;
        border-radius: 0.42rem;
        -webkit-box-shadow: none;
        box-shadow: none;
        -webkit-transition: border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        transition: border-color 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out, -webkit-box-shadow 0.15s ease-in-out;
        display: flex;
        flex-direction: row;
    }
    .vs__selected-options .vs__search, .vs__selected-options .vs__selected{
        margin: 0;
        padding: 0;
    }
    .vs__actions{
        padding-top: 0;
    }
    .utilizable {
        background-color: rgba(164, 233, 162, 0.5); /* Verde claro */
        padding: 8px 16px;
        border-radius: 10px;
        border: 1px solid #2b6729; /* Verde */
        color: #2b6729;
        display: inline-block;
        text-align: center;
        width: 100%;
    }
    .no-utilizable {
        background-color: rgba(242, 181, 181, 100); /* Rojo claro */
        padding: 8px 16px;
        border-radius: 10px;
        border: 1px solid #D63C3C; /* Rojo */
        color: #D63C3C;
        display: inline-block;
        text-align: center;
        width: 100%;
    }
    .text-truncate {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 80px;
        padding-right: 5px;
    }
    .text-folio-modal{
        color: gray;
    }
    .dropzone-msg-desc{
        display: block;
        margin-top: 0.8rem;
    }
    .table-container{
        max-height: 65vh;
        overflow-y: auto;
    }
    .modal .table-container{
        max-height: 50vh;
        overflow-y: auto;
    }
    .sticky{
        position: sticky;
		top: 0;
		background-color: white;
		z-index: 10;
    }

    .input-icon-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        width: 60px;
        text-align: center;
        right: 1px;
        top: 50%;
        transform: translateY(-50%);
        color: white;
        background-color: #0033cc; /* azul como en la imagen */
        border-top-right-radius: 5px;
        border-bottom-right-radius: 5px;
        padding: 8px 15px;
        cursor: pointer;
        font-size: 14px;
        user-select: none;
        transition: background-color 0.2s ease;
    }

    .input-icon:hover {
        background-color: #0022aa;
    }

    #datatable-trabajando-modal tbody tr:last-child td {
        padding-bottom: 40px;
        }
    .popover {
			display: none;
			margin-top: 25px;
			transform: translateX(-50%);
			background-color: #d0d7f7;
			color: #0048bc;
			padding: 5px;
			border-radius: 3px;
			font-size: 11px;
			white-space: nowrap;
			z-index: 2;
			max-width: max-content;
	}
    .icon_message {
		position: relative;
		display: inline-block;
	}
    .icon_message:hover .popover {
		display: block;
	}
    /* para hacer mas ancho el modal de "trabajando" */
    @media (min-width: 992px) {
        .modal-size-custom {
            max-width: 992px !important; 
        }
    }
    @media (min-width: 1200px) {
        .modal-size-custom {
            max-width: 1200px !important; 
        }
    }
    @media (min-width: 1400px) {
        .modal-size-custom {
            max-width: 1400px !important; 
        }
    }
</style>

<div class="subheader py-2 py-lg-4 subheader-solid">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2" id="vue-search" v-cloak>
			<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Paquetes de mantenimiento</h5>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm input-group-solid">	
                        <input type="text" v-model="busqueda" @input="filtrarNumeros" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Ingrese el folio..." class="form-control">					
						<div class="input-group-append">
							<span class="input-group-text">
								<span class="svg-icon">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"></rect>
											<path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
											<path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
										</g>
									</svg>
								</span>
							</span>
						</div>
					</div>					
				</div>
				<div class="ml-3" style="width: 250px;">
					<div class="input-group date">
						<input id="datepicker-busqueda" name="fecha_busqueda"  class="form-control" readonly  placeholder="Fecha de ingreso"/>
						<div class="input-group-append">
							<span role="button" @click="limpiar_date()" data-toggle="tooltip" data-placement="top" data-original-title="Quitar fecha seleccionada" class="input-group-text">
							<i class="la la-calendar-check-o"></i>
							</span>
						</div>
					</div>
				</div>
				<a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()">
					Buscar
				</a>
			</div>
			<span class="text-dark-50 font-weight-bold ml-5" id="kt_subheader_total">{{total_de_resultados}} resultados</span>
		</div>
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid p-0" id="vue-content" v-cloak>
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                            <li class="nav-item">
								<button class="nav-link pt-5 pb-4 active bg-transparent" data-toggle="tab" href="#Cont-Recibidos" >
									<span class="nav-text font-size-lg">Recibidos</span>
								</button>
							</li>
							<li class="nav-item">
								<button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="#Cont-Pendientes" >
									<span class="nav-text font-size-lg">Pendientes</span>
								</button>
							</li>
							<li class="nav-item">
								<button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="#Cont-Trabajando" >
									<span class="nav-text font-size-lg">Trabajando</span>
								</button>
							</li>
                            <li class="nav-item">
								<button class="nav-link pt-5 pb-4 bg-transparent" data-toggle="tab" href="#Cont-Finalizado" >
									<span class="nav-text font-size-lg">Finalizado</span>
								</button>
							</li>
						</ul>
					</div>
				</div>
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="Cont-Recibidos">
                            <div class="table-responsive" v-if="lista_paquetes.recibido && lista_paquetes.recibido.length > 0">
                                <div class="table-container">
                                <table class="table table-separate table-head-custom table-checkable" id="datatable-recibido-mant">
                                    <thead>
                                        <tr>
                                            <td class="sticky">FOLIO</td>
                                            <td class="sticky">DATOS DE ENVIO</td>
                                            <td class="sticky">CANTIDAD</td>
                                            <td class="sticky">FECHA INGRESO</td>
                                            <td class="sticky">ACCIÓN</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(paquete, index) in lista_paquetes.recibido">
                                            <tr>
                                                <td>{{paquete.FOLIO}}</td>
                                                <td>
                                                    <span>
                                                        <div class="font-size-md"><b>Parque:</b> {{paquete.PARQUE}}</div>
                                                        <div class="font-size-md"><b>Solicita:</b> ENEL</div>											
                                                    </span>
                                                </td>
                                                <td> <span class="ml-9">{{paquete.CANTIDAD}} </span></td>
                                                <td><span class="ml-5">{{paquete.FECHA_MOVIMIENTO}}</span></td>
                                                <td>
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">											    	
                                                            <a class="dropdown-item" @click="abrir_modal_equipos_recibidos(paquete.FOLIO)">Validar</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table> 
                                </div>
                            </div> 
                            <div v-else class="text-center p-4">
                                <p class="text-muted">Por el momento no hay paquetes recibidos.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Cont-Pendientes">
                            <div class="table-responsive" v-if="lista_paquetes.pendiente.length > 0">
                                <div class="table-container">
                                <table class="table table-separate table-head-custom table-checkable" id="datatable-pendientes-mant">
                                    <thead>
                                        <tr>
                                            <td class="sticky">FOLIO</td>
                                            <td class="sticky">DATOS DE ENVIO</td>
                                            <td class="sticky">CANTIDAD</td>
                                            <td class="sticky">FECHA INGRESO</td>
                                            <td class="sticky">ACCIÓN</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(paquete, index) in lista_paquetes.pendiente">
                                            <tr>
                                                <td>{{paquete.FOLIO}}</td>
                                                <td>
                                                    <span>
                                                        <div class="font-size-md"><b>Parque:</b> {{paquete.PARQUE}}</div>
                                                        <div class="font-size-md"><b>Solicita:</b> ENEL</div>											
                                                    </span>
                                                </td>
                                                <td> <span class="ml-9">{{paquete.CANTIDAD}} </span></td>
                                                <td><span class="ml-5">{{paquete.FECHA_MOVIMIENTO}}</span></td>
                                                <td>
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <a class="dropdown-item" v-if="paquete.FALTANTES > 0" @click="abrir_modal_equipos_faltantes(paquete.FOLIO)">Validar Faltantes</a>											    	
                                                            <a class="dropdown-item" v-else @click="abrir_modal_equipos_pendiente(paquete.FOLIO)">Actualizar estatus</a>
                                                        </div>
                                                    </div>
                                                    <i v-if="paquete.FALTANTES > 0" class="fas fa-solid fa-exclamation-circle icon_message">
                                                        <div class="popover">Este paquete aún tiene {{paquete.FALTANTES}} equipos por validar.</div>
                                                    </i> 
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table> 
                                </div>
                            </div> 
                            <div v-else class="text-center p-4">
                                <p class="text-muted">Por el momento no hay paquetes pendientes.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Cont-Trabajando">
                            <div class="table-responsive" v-if="lista_paquetes.trabajando.length > 0">
                                <div class="table-container">
                                <table class="table table-separate table-head-custom table-checkable" id="datatable-trabajando-mant">
                                    <thead>
                                        <tr>
                                            <td class="sticky">FOLIO</td>
                                            <td class="sticky">DATOS DE ENVIO</td>
                                            <td class="sticky">CANTIDAD</td>
                                            <td class="sticky">FECHA INGRESO</td>
                                            <td class="sticky">FECHA ENTREGA</td>
                                            <td class="sticky">DATOS RECEPCION</td>
                                            <td class="sticky">ACCION</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(paquete, index) in lista_paquetes.trabajando">
                                            <tr>
                                                <td>{{paquete.FOLIO}}</td>
                                                <td>
                                                    <span>
                                                        <div class="font-size-md"><b>Parque:</b> {{paquete.PARQUE}}</div>
                                                        <div class="font-size-md"><b>Solicita:</b> ENEL</div>											
                                                    </span>
                                                </td>
                                                <td> <span class="ml-9">{{paquete.CANTIDAD}} </span></td>
                                                <td><span class="ml-5">{{paquete.FECHA_MOVIMIENTO}}</span></td>
                                                <td><span class="ml-5">{{paquete.FECHA_ENTREGA_ESTIMADA}}</span></td>
                                                <td>
                                                    <span>
                                                        <div class="font-size-md"><b>Nombre:</b> {{paquete.RECEPTOR}}</div>
                                                        <!--<div class="font-size-md"><b>Correo:</b> nom@gmail.com</div>-->											
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">											    	
                                                            <a class="dropdown-item" @click="abrir_modal_equipos_trabajando(paquete.FOLIO, paquete.USUARIO_CREACION)">Ver equipos</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                                </div> 
                            </div> 
                            <div v-else class="text-center p-4">
                                <p class="text-muted">No hay paquetes en proceso de trabajo.</p>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Cont-Finalizado">
                            <div class="table-responsive" v-if="lista_paquetes.finalizado.length > 0">
                                <div class="table-container">
                                <table class="table table-separate table-head-custom table-checkable" id="datatable-finalizado-mant">
                                    <thead>
                                        <tr>
                                            <td class="sticky">FOLIO</td>
                                            <td class="sticky">DATOS DE ENVIO</td>
                                            <td class="sticky">CANTIDAD</td>
                                            <td class="sticky">FECHA INGRESO</td>
                                            <td class="sticky">FECHA ENTREGA</td>
                                            <td class="sticky">DATOS RECEPCION</td>
                                            <td class="sticky">ACCION</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(paquete, index) in lista_paquetes.finalizado">
                                            <tr>
                                                <td>{{paquete.FOLIO}}</td>
                                                <td>
                                                    <span>
                                                        <div class="font-size-md"><b>Parque:</b> {{paquete.PARQUE}}</div>
                                                        <div class="font-size-md"><b>Solicita:</b> ENEL</div>											
                                                    </span>
                                                </td>
                                                <td> <span class="ml-9">{{paquete.CANTIDAD}} </span></td>
                                                <td><span class="ml-5">{{paquete.FECHA_MOVIMIENTO}}</span></td>
                                                <td><span class="ml-5">{{paquete.FECHA_ENTREGA_ESTIMADA}}</span></td>
                                                <td>
                                                    <span>
                                                        <div class="font-size-md"><b>Nombre:</b> {{paquete.RECEPTOR}}</div>
                                                        <!--<div class="font-size-md"><b>Correo:</b> nom@gmail.com</div>-->											
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group dropdown">
                                                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">											    	
                                                            <a class="dropdown-item" @click="abrir_modal_finalizado(paquete.FOLIO)">Ver equipos</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                                </div> 
                            </div>
                            <div v-else class="text-center p-4">
                                <p class="text-muted">Aún no se ha finalizado algún paquete.</p>
                            </div>
                        </div>
                    </div>
                      
                </div>
            </div>
        </div>
    </div>

    <!-- modal con lista de productos (para recibidos) -->
    <div class="modal fade bd-example-modal-xl" data-backdrop="static" data-keyboard="false" id="modal-equipos-recibidos" tabindex="-1" role="dialog" aria-labelledby="modalProductosGrupo" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
						Validación de equipos
                        <span class="mx-3 border-left border-secondary text-folio-modal pl-3"> 
                            Folio: 
                            <span style="font-weight: 600;">{{ folio_paq }}</span>
                        </span>
					</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row pb-4 border-bottom border-secondary">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Nombre del receptor</label>
                            <input type="text" class="form-control" id="nombre_receptor" v-model="nombre_receptor" placeholder="Escribe el nombre">
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold">Buscar equipos</label>
                            <div class="input-icon-wrapper position-relative">
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    v-model="busqueda_equipo" 
                                    placeholder="Buscar equipos"
                                >
                                <span class="input-icon" @click="limpiarBusqueda" v-if="busqueda_equipo">
                                    &#10005;
                                </span>
                                <span class="input-icon" v-else>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                                </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive pt-5">
                        <div class="table-container">
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-completado-mant">
                            <thead>
                                <tr>
                                    <td class="sticky align-middle text-center">Seleccionar</td>
                                    <td class="sticky">Número serie</td>
                                    <td class="sticky">Nombre</td>
                                    <td class="sticky">Marca</td>
                                    <td class="sticky">Modelo</td>
                                </tr>
                            </thead>
                            <tbody>
                            <template v-if="equipos_filtrados.length > 0">
                                <tr v-for="(equipo, index) in equipos_filtrados" :key="equipo.ID_EQUIPO_MANTENIMIENTO">
                                    <td class="align-middle text-center">
                                    <input type="checkbox" v-model="equipos_seleccionados" :value="equipo.ID_EQUIPO_MANTENIMIENTO">
                                    </td>
                                    <td class="align-middle">{{equipo.NUMERO_SERIE}}</td>
                                    <td class="align-middle">{{equipo.NOMBRE}}</td>
                                    <td class="align-middle">{{equipo.MARCA}}</td>
                                    <td class="align-middle">{{equipo.MODELO}}</td>
                                </tr>
                            </template>

                            <!-- Mensaje si no hay resultados -->
                            <template v-else>
                                <tr>
                                    <td class=" align-middle text-center text-muted" colspan="5">No se encontró ningún equipo con ese criterio de búsqueda.</td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                        </div> 
                    </div>                                            
                </div>
                <div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary" @click="cambiar_estado_pendiente">Guardar</button>
				</div>
            </div>
        </div>
    </div>

    <!-- modal con lista de equipos faltantes -->
    <div class="modal fade bd-example-modal-xl" data-backdrop="static" data-keyboard="false" id="modal-equipos-faltantes" tabindex="-1" role="dialog" aria-labelledby="modalEquiposFaltantes" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
						Validación de equipos faltantes
                        <span class="mx-3 border-left border-secondary text-folio-modal pl-3"> 
                            Folio: 
                            <span style="font-weight: 600;">{{ folio_paq }}</span>
                        </span>
					</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row pb-4 border-bottom border-secondary">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Buscar equipos</label>
                            <div class="input-icon-wrapper position-relative">
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    v-model="busqueda_equipo" 
                                    placeholder="Buscar equipos"
                                >
                                <span class="input-icon" @click="limpiarBusqueda" v-if="busqueda_equipo">
                                    &#10005;
                                </span>
                                <span class="input-icon" v-else>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                                </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive pt-5">
                        <div class="table-container">
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-completado-mant">
                            <thead>
                                <tr>
                                    <td class="sticky">Número serie</td>
                                    <td class="sticky">Nombre</td>
                                    <td class="sticky">Marca</td>
                                    <td class="sticky">Modelo</td>
                                    <td class="sticky align-middle text-center">Estado del equipo</td>
                                </tr>
                            </thead>
                            <tbody>
                            <template v-if="equipos_filtrados.length > 0">
                                <tr v-for="(equipo, index) in equipos_filtrados" :key="equipo.ID_EQUIPO_MANTENIMIENTO">
                                    <td class="align-middle">{{equipo.NUMERO_SERIE}}</td>
                                    <td class="align-middle">{{equipo.NOMBRE}}</td>
                                    <td class="align-middle">{{equipo.MARCA}}</td>
                                    <td class="align-middle">{{equipo.MODELO}}</td>
                                    <td class="align-middle">
                                        <v-select class="w-100" :options="optionsFaltantes" :reduce="option => option.value" label="label" placeholder="Seleccionar" v-model="equipo.estado_seleccionado"></v-select>
                                    </td>
                                </tr>
                            </template>

                            <!-- Mensaje si no hay resultados -->
                            <template v-else>
                                <tr>
                                    <td class=" align-middle text-center text-muted" colspan="5">No se encontró ningún equipo con ese criterio de búsqueda.</td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                        </div> 
                    </div>                                            
                </div>
                <div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary" @click="cambiar_estado_equipos_faltantes">Guardar</button>
				</div>
            </div>
        </div>
    </div>

    <!-- modal con lista de productos (para pendiente) -->
    <div class="modal fade bd-example-modal-xl" id="modal-productos-estatus" tabindex="-1" role="dialog" aria-labelledby="modalProductosGrupo" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
						Listado de equipos
                        <span class="mx-3 border-left border-secondary text-folio-modal pl-3"> 
                            Folio: 
                            <span style="font-weight: 600;">{{ folio_paq }}</span>
                        </span>
					</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row pb-4 border-bottom border-secondary">
                        <div class="col-md-6">
                            <label class="font-weight-bold" for="datepicker-estimada">Fecha estimada de entrega</label>
                            <div class="input-group date">
                                <input id="datepicker-estimada" name="fecha-estimada" class="form-control" readonly placeholder="Seleccione una fecha"/>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-calendar-check-o"></i>
                                    </span>
                                </div>
                            </div>    
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold" for="equipo-observaciones">Receptor</label>
                            <input type="text" class="form-control" disabled v-model="recibe_paq"/>   
                        </div>
                    </div>
                    <div class="table-responsive pt-5">
                        <div class="table-container">
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-completado-mant">
                            <thead>
                                <tr>
                                    <td class="sticky">Número serie</td>
                                    <td class="sticky">Nombre</td>
                                    <td class="sticky">Asignación</td>
                                    <td class="sticky">Observaciones</td>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(equipo, index) in lista_equipos_paq">
                                    <tr>
                                        <td class="align-middle">{{equipo.NUMERO_SERIE}}</td>
                                        <td class="align-middle">{{equipo.NOMBRE}}</td>
                                        <td class="align-middle">
                                            <span v-if="equipo.ESTATUS_ASIGNACION == 'activa'">
                                                <div class="font-size-md">
                                                    <b>Técnico:</b> 
                                                    {{equipo.TECNICO || 'No asignado'}}
                                                </div>
                                                <div class="font-size-md">
                                                    <b>Proyecto:</b> 
                                                    {{equipo.PROYECTO || 'No asignado'}}
                                                </div>							
                                            </span>
                                            <span v-else>
                                                <div class="font-size-md">
                                                    <b>Ninguna</b>
                                                </div>
                                            </span>
                                        </td>
                                        <td class="align-middle">{{equipo.COMENTARIOS}}</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                        </div> 
                    </div>                                            
                </div>
                <div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary" @click="cambiar_estado_trabajando">Comenzar</button>
				</div>
            </div>
        </div>
    </div>

    <!-- modal con lista de productos (para trabajando) -->
    <div class="modal fade bd-example-modal-xl" id="modal-productos-retorno" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="modalProductosGrupo" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-size-custom">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
						Listado de equipos
                        <span class="mx-3 border-left border-secondary text-folio-modal pl-3"> 
                            Folio: 
                            <span style="font-weight: 600;">{{ folio_paq }}</span>
                        </span>
					</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <div class="table-container">
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-trabajando-modal">
                            <thead>
                                <tr>
                                    <td class="sticky">Información del equipo</td>
                                    <td class="sticky">Checklist</td>
                                    <td class="sticky">Certificado</td>
                                    <td class="sticky">Informe</td>
                                    <td class="sticky">Comentario</td>
                                    <td class="sticky">Estado del equipo</td>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(equipo, index) in lista_equipos_paq">
                                    <tr>
                                        <td class="align-middle">
                                            <span>
                                                <div class="font-size-md">
                                                    <b>Nombre:</b> 
                                                    {{equipo.NOMBRE}}
                                                </div>
                                                <div class="font-size-md">
                                                    <b>Número serie:</b> 
                                                    {{equipo.NUMERO_SERIE}}
                                                </div>	
                                                <div class="font-size-md">
                                                    <b>Técnico:</b> 
                                                    <span v-if="equipo.ESTATUS_ASIGNACION == 'activa'">
                                                        {{equipo.TECNICO}}
                                                    </span>
                                                    <span v-else>
                                                        No asignado
                                                    </span>
                                                </div>								
                                            </span>    
                                        </td>
                                        <td class="align-middle">
                                            <div v-if="!equipo_datos[index].checklist.length > 0">
                                                <button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base w-100" @click="abrir_modal_para_archivo('checklist',index)">
                                                    <i class="fas fa-solid fa-paperclip"></i> 
                                                    Agregar
                                                </button>
                                            </div>
                                            <div v-else>
                                                <div class="d-flex align-items-center justify-content-between bg-light p-2 rounded">
                                                    <div class="d-flex align-items-center">
                                                        <i class="far fa-file text-primary mr-2"></i>
                                                        <span class="text-truncate" style="max-width: 60px;">{{ equipo_datos[index].checklist[0].NAME }}</span>
                                                    </div>
                                                    <button class="btn btn-icon btn-xs btn-danger"  title="Eliminar archivo" @click="eliminar_archivo_cargado('checklist',index)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div v-if="!equipo_datos[index].certificado.length > 0">
                                                <button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base w-100" @click="abrir_modal_para_archivo('certificado',index)">
                                                    <i class="fas fa-solid fa-paperclip"></i> 
                                                    Agregar
                                                </button>
                                            </div>
                                            <div v-else>
                                                <div class="d-flex align-items-center justify-content-between bg-light p-2 rounded">
                                                    <div class="d-flex align-items-center">
                                                        <i class="far fa-file text-primary mr-2"></i>
                                                        <span class="text-truncate" style="max-width: 60px;">{{ equipo_datos[index].certificado[0].NAME }}</span>
                                                    </div>
                                                    <button class="btn btn-icon btn-xs btn-danger"  title="Eliminar archivo" @click="eliminar_archivo_cargado('certificado',index)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div v-if="!equipo_datos[index].informe.length > 0">
                                                <button class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base w-100" @click="abrir_modal_para_archivo('informe',index)">
                                                    <i class="fas fa-solid fa-paperclip"></i> 
                                                    Agregar
                                                </button>
                                            </div>
                                            <div v-else>
                                                <div class="d-flex align-items-center justify-content-between bg-light p-2 rounded">
                                                    <div class="d-flex align-items-center">
                                                        <i class="far fa-file text-primary mr-2"></i>
                                                        <span class="text-truncate" style="max-width: 60px;">{{ equipo_datos[index].informe[0].NAME }}</span>
                                                    </div>
                                                    <button class="btn btn-icon btn-xs btn-danger"  title="Eliminar archivo" @click="eliminar_archivo_cargado('informe',index)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <input type="text" class="form-control" v-model="equipo_datos[index].observacion"placeholder="Agrega algún comentario" />
                                        </td>
                                        <td class="align-middle">
                                            <v-select class="w-100" :options="options" v-model="equipo_datos[index].estado_equipo" :reduce="option => option.value" label="label" placeholder="Seleccionar"></v-select>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table> 
                        </div>
                    </div>                                            
                </div>
                <div class="modal-footer">
					<button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
					<button type="button" class="btn btn-primary" @click="cambiar_estado_finalizado()">Guardar</button>
				</div>
            </div>
        </div>
    </div>

    <!-- modal con dropzone para agregar certificado -->
    <div class="modal fade bd-example-modal-xl" id="modal-certificado-dz" tabindex="-1" role="dialog" aria-labelledby="modalCertificado" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Certificado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="dz-certificado-producto" class="dropzone dropzone-default dropzone-success dz-clickable py-5">
                        <div class="dropzone-msg dz-message needsclick">
                            <h3 class="dropzone-msg-title">
                                <i class="far fa-regular fa-file" style="font-size: 4rem;"></i>
                            </h3> 
                            <span class="dropzone-msg-desc" style="font-size: 1.5rem;">Elige un archivo o arrastralo directamente aquí</span>
                            <span class="dropzone-msg-desc">
                                <em>Solamente archivos PDF</em>
                            </span>
                        </div>
                    </div>                                            
                </div>
            </div>
        </div>
    </div>

    <!-- modal con dropzone para agregar checklist -->
    <div class="modal fade bd-example-modal-xl" id="modal-checklist-dz" tabindex="-1" role="dialog" aria-labelledby="modalChecklist" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Checklist</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="dz-checklist-producto" class="dropzone dropzone-default dropzone-success dz-clickable py-5">
                        <div class="dropzone-msg dz-message needsclick">
                            <h3 class="dropzone-msg-title">
                                <i class="far fa-regular fa-file" style="font-size: 4rem;"></i>
                            </h3> 
                            <span class="dropzone-msg-desc" style="font-size: 1.5rem;">Elige un archivo o arrastralo directamente aquí</span>
                            <span class="dropzone-msg-desc">
                                <em>Solamente archivos PDF</em>
                            </span>
                        </div>
                    </div>                                            
                </div>
            </div>
        </div>
    </div>

    <!-- modal con dropzone para agregar informe -->
    <div class="modal fade bd-example-modal-xl" id="modal-informe-dz" tabindex="-1" role="dialog" aria-labelledby="modalInforme" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Informe</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="dz-informe-producto" class="dropzone dropzone-default dropzone-success dz-clickable py-5">
                        <div class="dropzone-msg dz-message needsclick">
                            <h3 class="dropzone-msg-title">
                                <i class="far fa-regular fa-file" style="font-size: 4rem;"></i>
                            </h3> 
                            <span class="dropzone-msg-desc" style="font-size: 1.5rem;">Elige un archivo o arrastralo directamente aquí</span>
                            <span class="dropzone-msg-desc">
                                <em>Solamente archivos PDF</em>
                            </span>
                        </div>
                    </div>                                            
                </div>
            </div>
        </div>
    </div>

    <!-- modal con lista de productos (para finalizado) -->
    <div class="modal fade bd-example-modal-xl" id="modal-productos-finalizado" tabindex="-1" role="dialog" aria-labelledby="modalProductosGrupo" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Listado de equipos 
                        <span class="mx-3 border-left border-secondary text-folio-modal pl-3"> 
                            Folio: 
                            <span style="font-weight: 600;"> {{ folio_paq }}</span>
                        </span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <div class="table-container">
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-finalizado-mant">
                            <thead>
                                <tr>
                                    <td class="sticky">Información del equipo</td>
                                    <td class="sticky">Comentarios</td>
                                    <td class="sticky">Checklist</td>
                                    <td class="sticky">Certificado</td>
                                    <td class="sticky">Informe</td>
                                    <td class="sticky">Estado del equipo</td>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(equipo, index) in lista_equipos_paq">
                                    <tr>
                                        <td class="align-middle">
                                            <span>
                                                <div class="font-size-md">
                                                    <b>Nombre:</b> 
                                                    {{equipo.NOMBRE}}
                                                </div>
                                                <div class="font-size-md">
                                                    <b>Número serie:</b> 
                                                    {{equipo.NUMERO_SERIE}}
                                                </div>	
                                                <div class="font-size-md">
                                                    <b>Técnico:</b> 
                                                    <span v-if="equipo.ESTATUS_ASIGNACION == 'activa'">
                                                        {{equipo.TECNICO}}
                                                    </span>
                                                    <span v-else>
                                                        No asignado
                                                    </span>
                                                </div>								
                                            </span>    
                                        </td>
                                        <td class="align-middle">{{equipo.COMENTARIOS}}</td>
                                        <td class="align-middle">
                                            <div v-if="equipo.CHECKLIST !== null">
                                                <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="download(equipo.CHECKLIST, equipo.NOMBRE_CHECKLIST)">
                                                    <i class="fas fa-file text-dark-50"></i>
                                                </a>
                                            </div> 
                                            <div v-else>Ninguno</div>
                                        </td>
                                        <td class="align-middle">
                                            <div v-if="equipo.CERTIFICADO !== null">
                                                <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="download(equipo.CERTIFICADO, equipo.NOMBRE_CERTIFICADO)">
                                                    <i class="fas fa-file text-dark-50"></i>
                                                </a>
                                            </div> 
                                            <div v-else>Ninguno</div>
                                        </td>
                                        <td class="align-middle">
                                            <div v-if="equipo.INFORME !== null">
                                                <a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" @click="download(equipo.INFORME, equipo.NOMBRE_INFORME)">
                                                    <i class="fas fa-file text-dark-50"></i>
                                                </a>
                                            </div> 
                                            <div v-else>Ninguno</div>
                                        </td>
                                        <td class="align-middle">
                                            <span v-if="equipo.ESTADO_EQUIPO == 'no utilizable'">
                                                <div class="no-utilizable">No utilizable</div>
                                            </span>
                                            <span v-else>
                                                <div class="utilizable">Utilizable</div>
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table> 
                        </div>
                    </div>                                            
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= 
// Búsqueda
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "'.$_REQUEST['b'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?= 
// Parámetro: fecha
	$_REQUEST['f'] ? '
	<script>var global_fecha = "'.$_REQUEST['f'].'"</script>' : '
	<script>var global_fecha = ""; </script>'
?>

<?= 
// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>
