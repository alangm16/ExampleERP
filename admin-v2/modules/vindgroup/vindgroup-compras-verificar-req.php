<style>
		@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
		}
		.title{
			font-size: 11px;
		}
        .subtitle{
            font-size: 7px;
        }
		.reporte{
			align-items: center;
			display: flex;
			flex-direction: column;
			background-color: none;
			margin-top: 40px;
		}
		.red{
			background-color: #ff0000;
		}
		#reporte{
			background-color: none;
		}
		h3 {
			text-align: center;
			}
		.reporte table, .reporte  th, .reporte td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
			font-family: 'Arial_Narrow';
        }
        .space{
            border-collapse: separate;
            border-spacing: 20px 0;
        }
                
        .espacio  {
            height:26px;

           
		}
        .campo {
            width: 120px;
        }
        .left {
            text-align: left !important;
            height: 30px;
            background-color: #b6b5b5;
            width: 100px;
        }
        .center {
            text-align: center !important;
            height: 30px;
            background-color: #b6b5b5;
            width: 100px;
        }
        table {
             width: 90%; 
			 background-color: none;
        }
        .restrictions{
            font-size: 9px;
        }
        .background{
            background-color: #b6b5b5; 
        }
		.actividades{
			 min-width: 250px;
			 text-align: left;
		}
		.horas{
			min-width: 50px;
		}
		.wtg{
			min-width: 70px;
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
</style>
<div id="vue-content" class="d-flex flex-column flex-column-fluid">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Listado de requisiciones
                </h5>
                <div>                    
                    <input type="text" class="form-control" v-model="busquedaFolio" placeholder="Busqueda por Folio o Fecha Solicitud">
                </div>
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="filtrarFolioRequis()">
					Buscar
				</a> 
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3 mr-3" @click="obtenerRequisiciones()">
					Limpiar Busqueda
				</a> 
                <div style="width: 150px;">
					<select v-model="filtro" class="form-control form-control-sm form-control-solid">
						<option value= 4 selected>Filtrar por Status</option>
                        <option value = 3>Todas</option>
                        <option value = 0>Rechazadas</option>
                        <option value = 1>Aprobadas</option>
                        <option value = 2>Pendientes</option>
					</select>
				</div>           										    	
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="filtrarRequis()">
					Buscar
				</a>                                                                            
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>				
            </div>
            <!--end::Details-->
        </div>
    </div>
    <div>
        <!--begin::Entry-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid" v-cloak>
                <!--begin::Card-->	
                <div class="card card-custom">
                    <div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-requis">
							<thead>
								<tr>
                                    <th>Fecha solicitud</th>
                                    <th>Folio</th>
                                    <th>Puesto</th>
                                    <th>Solicitante</th>
                                    <th>Departamento</th>
                                    <th>Empresa</th>
                                    <th>Fecha límite</th>                                                                      
                                    <th>Proyecto</th> 
                                    <th>Estado</th>
                                    <!-- <th>Comentarios</th>     -->
                                    <th>Acciones</th>                                  
								</tr>
							</thead>
							<tbody>
								<template v-for="(r, index) in requisiciones">
									<tr role="row" class="odd" >
                                        <td style="">{{r.FECHA_REQ}}</td>
                                        <td style=""><a>{{r.FOLIO}}</a></td>                                        
                                        <td style="">{{r.PUESTO}}</td>
                                        <td style="">{{r.SOLICITANTE}}</td>
                                        <td style="">{{r.DEPARTAMENTO}}</td>
                                        <td style="min-width: 100px; max-width: 100px;"><span v-if="r.NOMBRE_EMPRESA == '1'">VND GROUP</span><span v-if="r.NOMBRE_EMPRESA == '2'">VISUS</span><span v-if="r.NOMBRE_EMPRESA == '3'">ZONA EPI</span><span v-if="r.NOMBRE_EMPRESA == '4'">SALVACON</span></td>
                                        <td style="">{{r.FECHA_LIMITE}}</td>  
                                        <td style="">{{r.PROYECTO_NOMBRE}}</td>                                        
                                        <td style=""><span v-if="r.ESTADO == 'Aprobada'" class="badge rounded-pill bg-light-success text-success font-size-sm">{{r.ESTADO}}</span>
                                        <span v-if="r.ESTADO == 'Rechazada'" class="badge rounded-pill bg-light-danger text-danger font-size-sm">{{r.ESTADO}}</span>
                                        <span v-if="r.ESTADO == 'Pendiente'" class="badge rounded-pill bg-light-warning text-warning font-size-sm">{{r.ESTADO}}</span></td>
                                        <!-- <td style="">{{r.COMENTARIOS.COMENTARIO}}</td>  -->
                                        <td>  
                                        <div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">											    	
											        <a class="dropdown-item" @click="validarRequisicion(r.ID, r)">Verificar</a>
											        <div class="dropdown-divider"></div>						
                                                    <a class="dropdown-item" @click="generarReporte(r)">Generar Reporte</a>					        
											    </div>
											</div>
                                        </td>  
                                        <!-- <td style=""><button class="btn btn-primary" v-if="r.ITEMS.length > 0" @click="myFunction(index)">Mostrar ITEMS</button></td>                                          -->
									</tr>
                                    <div :id="'myDIV'+index" style="display: none;">
                                        <div class="card-body"  v-if="r.ITEMS.length > 0">
                                            <table class="table" style="background-color: #DBF9C;">                                                 
                                                <tr v-if="r.ITEMS.length > 0" >
                                                    <th>ITEM</th>
                                                    <th>Descripcion</th>
                                                    <th>Critico</th>
                                                    <th>Categoria</th>
                                                    <th>¿El producto o servicio es Nuevo?</th>
                                                    <th>Rubro de gasto</th>
                                                    <th>Actividad</th>
                                                    <th>Código</th>
                                                    <th>Cantidad</th>
                                                    <th>Unidad</th>
                                                    <th>Precio Unitario</th>
                                                    <th>Importe</th>
                                                    <th>Criterios de aceptación</th>
                                                    <th><b>Archivos</th>
                                                </tr>                                                 
                                                <tr v-for="(rq, index1) in r.ITEMS">
                                                    <td>{{index1+1}}</td>
                                                    <td>{{rq.DESCRIPCION}}</td>
                                                    <td><a v-if="rq.CRITICO == '0'">No</a><a v-if="rq.CRITICO == '1'">Si</a></td>                             
                                                    <td>{{rq.CATEGORIA_COMPRA}}</td>                             
                                                    <td><a v-if="rq.NUEVO == '0'">No</a><a v-if="rq.NUEVO == '1'">Si</a></td>                             
                                                    <td>{{rq.RUBRO_GASTO}}</td> 
                                                    <td>{{rq.ACTIVIDAD}}</td>
                                                    <td>{{rq.CODIGO}}</td>
                                                    <td>{{rq.CANTIDAD}}</td>                             
                                                    <td>{{rq.UNIDAD}}</td>                             
                                                    <td>{{rq.PRECIO_UNITARIO}}</td>                             
                                                    <td>{{rq.IMPORTE}}</td> 
                                                    <td>{{rq.CRITERIOS_ACEPTACION}}</td>
                                                    <td>
                                                        <a v-for="rqi in rq.ARCHIVOS">
                                                            {{rqi.NOMBRE}} 
                                                            <button type="button" class="close" @click="download(rqi.ARCHIVO)">
                                                            <i class="fa fa-download"></i>
                                                            </button>
                                                            </br></br>
                                                        </a>
                                                    </td>                                                                                                                                                                   
                                                </tr>                                                                                                                                
                                            </table> 
                                            <div style="display: block; padding: 50px"></div>                                        
                                        </div>
                                    </div>
								</template>
							</tbody>
						</table>		
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!--S Start Modal-->
	<div class="modal fade" id="modal-validar_req" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-tecnico-label" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-nuevo-tecnico-label">Verificar requisición</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <h6>{{infoReq.DESCRIPCION}}</h6>
                    <h6>Comentarios Previos:</h6>
                    <div id="comentarios">
                        <div v-for="coment in comentarios"> 
                            <div class="d-flex align-items-center mt-5" >  
                                <div class="symbol symbol-label symbol-xxl-1 mr-1" width="50" height="50">
                                    <img class="symbol-label" :src="coment.IMAGEN_REPO">                                                                                                                                                                                                                                                                                               
                                </div>   
                                <div class="d-flex flex-column">
                                <a><b>{{ coment.AUTOR_COMENTARIO}}</b> - {{ coment.FECHA_CREACION}}<br></a>
                                    <a>{{ coment.COMENTARIO }}</a>
                                </div>                                      
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-12 col-form-label">Comentario</label>
                        <div class="col-12">
                            <div class="input-group">
                                <textarea id="comentario" v-model="comentario" class="form-control" cols="30" rows="10"></textarea>
                            </div>		
                        </div>
                    </div>
				</div>
				<div class="modal-footer">
                <button type="button" class="btn btn-secondary" @click="guardarStatusRequisicon(3)">
						Enviar Comentario
					</button>
					<button type="button" class="btn btn-danger" @click="guardarStatusRequisicon(0)">
						Rechazar
					</button>
                    <button type="button" class="btn btn-success" @click="guardarStatusRequisicon(1)">
						Aprobar
					</button>                    
				</div>
			</div>
		</div>
	</div>
    <!-- End modal -->
    <div class="modal fade bd-example-modal-xl" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal-reportes-diarios-label">
						Requisición
					</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body d-flex justify-content-center" style="background-color: none;">
					<div id="reporte" v-html="reporte" ></div>
				</div>
				<div class="modal-footer">
					<button type="button" v-on:click="cerrarModal" class="btn btn-light-primary font-weight-bold">
						Cerrar
					</button>
					<button v-on:click="print_comprobante" type="button" class="btn btn-primary">
						Imprimir
					</button>
				</div>
			</div>
			
		</div>
	</div>
</div>
<script>
    var correo = "<?php echo $_SESSION["usuario"]->EMAIL ?>";
</script>