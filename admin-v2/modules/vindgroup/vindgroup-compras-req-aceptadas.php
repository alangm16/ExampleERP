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
        .center {
            text-align: center;
            justify-content: center;
        }
		.red{
			background-color: #ff0000;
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
            text-align: left !important;
            height: 30px;
            background-color: #b6b5b5;
            width: 100px;
        }
        .leftColumn {
            text-align: left;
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
        .max{
            max-width: 150px;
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
                    Mis requisiciones
                </h5>
                <div>                    
                    <input type="text" class="form-control" v-model="busquedaFolio" placeholder="Busqueda por Palabra Clave">
                </div>
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="filtrarFolioRequis()">
					Buscar
				</a>
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3 mr-3" @click="limpiarRequisiciones()">
					Limpiar Busqueda
				</a> 
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="ml-3" style="width: 150px;">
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
                
				<!--end::Separator-->
            </div>
            <!--end::Details-->
        </div>
    </div>
    <div>
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid" >
                <!--begin::Card-->
                <div class="card card-custom">
                    <!-- <div class="card-body pt-md-8 px-md-15">
                        <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-myrequisiciones">
                            <thead>
                                <tr>
                                    <th>Fecha solicitud</th>
                                    <th>Folio</th>
                                    <th>Puesto</th>
                                    <th>Solicitante</th>
                                    <th>Departamento</th>
                                    <th>Empresa</th>
                                    <th>Fecha límite</th>                                                                      
                                    <th>Observaciones</th>
                                    <th>Estado</th>
                                    <th>Comentarios</th>                                    
                                    <th></th>
                                </tr>                                
                            </thead>
                        </table>
                    </div>	 -->                    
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
                                    <th>Comentarios</th>    
                                    <th>Acciones</th>                                  
								</tr>
							</thead>
							<tbody>
								<template v-for="(r, index) in requisiciones">
                                    <tr role="row" class="odd" >
                                        <td>{{r.FECHA_REQ}}</td>
                                        <td><a @click="show_modal_editar(r.FOLIO, r.ID)" key="${r.FOLIO}" href="#">{{r.FOLIO}}</a></td>
                                        <td>{{r.PUESTO}}</td>
                                        <td>{{r.SOLICITANTE}}</td>
                                        <td>{{r.DEPARTAMENTO}}</td>
                                        <td style="min-width: 100px; max-width: 100px;"><span v-if="r.ID_EMPRESA == '1'">VND GROUP</span><span v-if="r.ID_EMPRESA == '2'">VISUS</span><span v-if="r.ID_EMPRESA == '3'">ZONA EPI</span><span v-if="r.ID_EMPRESA == '4'">SALVACON</span></td>
                                        <td>{{r.FECHA_LIMITE}}</td>
                                        <td>{{r.PROYECTO_NOMBRE}}</td>
                                        <td><span v-if="r.ESTADO == 'Aprobada'" class="badge rounded-pill bg-light-success text-success font-size-sm">{{r.ESTADO}}</span>
                                        <span v-if="r.ESTADO == 'Rechazada'" class="badge rounded-pill bg-light-danger text-danger font-size-sm">{{r.ESTADO}}</span>
                                        <span v-if="r.ESTADO == 'Pendiente'" class="badge rounded-pill bg-light-warning text-warning font-size-sm">{{r.ESTADO}}</span></td>
                                        <td>{{r.COMENTARIOS.COMENTARIO}}</td>
                                        <td>
                                        <div class="btn-group dropdown">
											    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
											        Opciones
											    </button>
											    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">											    	
											        <a class="dropdown-item" @click="validarRequisicion(r.ID)">Agregar comentario</a>
											        <div class="dropdown-divider"></div>						
                                                    <a class="dropdown-item" @click="generarReporte(r)">Generar Documento</a>					        
											    </div>
											</div>
                                        </td>                                         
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
						<!--end: Datatable-->						
                    </div>		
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
					<h5 class="modal-title" id="modal-nuevo-tecnico-label">Comentarios</h5>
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
                <button type="button" class="btn btn-secondary" @click="guardarStatusRequisicon()">
						Enviar Comentario
					</button>					
				</div>
			</div>
		</div>
	</div>
    <!-- End modal -->
    <!-- Modal-->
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
    <!-- Modal-->
    <div class="modal fade" id="modal-editar-requi" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-requi-label" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">                                              
                        <h5 class="modal-title" id="modal-editar-requi-label">Editar requisicion</h5>
                            <h8 class="text-dark font-weight-bold mt-2 mb-2 mr-5">                    
                                Folio:
                            </h8>                             
                            <input type="text" class="form-control col-sm-8" :id="folio" v-model="editar_campo.FOLIO_REQ">                                                                           
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>                                                                     
                <div class="center modal-body card-body pt-md-8 px-md-15 row">
                    <div class="center col-12 col-md-12 col-sm-12 mb-10">
                        <h6>{{infoReq.DESCRIPCION}}</h6>
                        <h6>Comentarios Previos:</h6>
                        <div class="center" id="comentarios">
                            <div v-for="coment in comentarios"> 
                                <div class="center d-flex mt-3" >  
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
                </div>
                <!-- <div class="col-12 text-center py-5">
                    <a @click="eliminar_archivo" :id="'remove_file_dropzone'+index" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
                </div> -->
                <div class="col-4 col-md-4 col-sm-12 mb-2">
                    <label class="form-label">Fecha de solicitud</label>
                    <input type="date" class="form-control" id="fecha_req" disabled>
                </div>
                <!-- <div class="col-4 col-md-4 col-sm-12 mb-2">
                    <label class="form-label">Fecha de actualizacion</label>
                    <input type="date" class="form-control" id="fecha_actualizacion" disabled>
                </div> -->
                <div class="col-4 col-md-4 col-sm-12 mb-2">
                    <label class="form-label">Puesto</label>
                    <input type="text" class="form-control" id="puesto" disabled>

                </div>
                <div class="col-4 col-md-4 col-sm-12 mb-2">
                    <label class="form-label">Solicitante</label>
                    <input type="text" class="form-control" id="solicitante" disabled>
                </div>
                <div class="col-4 col-md-4 col-sm-12 mb-2">
                    <label class="form-label">Departamento</label>
                    <input type="text" class="form-control" id="departamento" disabled>
                </div>
                <div class="col-4 col-md-4 col-sm-12 mb-2">
                    <label for="empresaS" class="form-label">Empresa</label>
                        <select id="select_empresa" class="form-control" v-model="empresa_selected" style="width:100%" @change="onChangeE()">
                            <option v-for="empresa in empresas" v-bind:value="empresa" >{{empresa}}</option>
                        </select>											
                </div>
                <div class="col-4 col-md-4 col-sm-12 mb-2">                        
                    <label for="autoriza" class="form-label">Persona que autoriza</label>                    
                    <select class="form-control" id="select_colaboradores" v-model="op_colaborador" style="width:100%">
                            <option v-for="colabs in colaboradores" :value="colabs.ID">{{colabs.JEFE}}</option>
                        </select>
                </div>        
                <div class="col-4 col-md-4 col-sm-12 mb-2">
                    <label class="form-label">Fecha limite</label>
                    <input type="date" class="form-control" id="fecha_limite" value="FECHA_LIMITE" v-model="editar_campo.FECHA_LIMITE">
                </div>
                <div class="col-4 col-md-4 col-sm-12 mb-2">
                    <label for="proyectoR" class="form-label">Conectar Proyecto</label>
                    <div class="col-15">
                        <select class="form-control" id="select_usuarios" v-model="op_proyectos" style="width:100%">
                            <option v-for="proyectos in proyectos_requi" :value="proyectos.ID">{{ proyectos.ID + ". " + proyectos.NOMBRE}}</option>
                        </select>
                    </div>
                </div>
                <div class="col-4 col-md-4 col-sm-12 mb-2">
                    <label for="numero_items" class="form-label">Número de items</label>
                    <input type="text" class="form-control" id="numero_items" v-model="numero_items" disabled>
                    <button type="button" class="btn btn-primary" v-on:click="agregarItem()">
                            Agregar ITEM
                        </button>
                </div>

                <div class="col-12 col-md-12 col-sm-12 mb-2 row" v-for="(item, index) in ITEMS">
                    <div class="col-1 col-md-1 col-sm-12 mt-15 mb-2">
                        <label for="item" class="form-label" style="width:50%">ITEM</label>
                        <label for="item" class="form-label" style="width:50%">{{index+1}}</label>
                    </div>
                    <div class="col-10 col-md-10 col-sm-8 mt-15 mb-2">
                        <label for="descrip" class="form-label">Descripción ítem {{index+1}}</label>
                        <input type="text" class="form-control" :id="'descrip'+index" v-model="item.DESCRIPCION">
                    </div>
                    <div class="col-4 col-md-4 col-sm-4 mb-2 center">
                        <label for="fechaL" class="form-label">¿Es crítico?</label>
                        <div>
                            <label class="checkbox checkbox-lg checkbox-lg flex-shrink-0 center">
                                <input :id="'checkfact'+index" type="checkbox" v-model="item.CRITICO">
                                <span @click=""></span>
                            </label>
                        </div>
                    </div>
                    <div class="col-4 col-md-4 col-sm-12 mb-2">
                        <label for="categoria" class="form-label">Categoria ítem {{index+1}}</label>
                        <select name="categoria" :id="'categoria'+index" class="form-control" v-model="item.CATEGORIA_COMPRA">
                            <option value="#">Selecciona una categoría</option>
                            <option value="producto">Producto</option>
                            <option value="servicio">Servicio</option>
                        </select>
                    </div>
                    <div class="col-4 col-md-4 col-sm-4 mb-2 center">
                        <label for="fechaL" class="form-label">¿El Producto o Servicio es Nuevo?</label>
                        <div>
                            <label class="checkbox checkbox-lg checkbox-lg flex-shrink-0 center">
                                <input :id="'checkNuevo'+index" type="checkbox" v-model="item.NUEVO">
                                <span @click=""></span>
                            </label>
                            </div>
                    </div>
                    <div class="col-4 col-md-4 col-sm-12 mb-2">
                        <label for="rubro" class="form-label">Rubro de gasto {{index+1}}</label>
                        <select name="rubro" :id="'rubro'+index" class="form-control" v-model="item.RUBRO_GASTO">
                            <option value="#">Selecciona una categoría</option>
                            <option value="operativo">Operativo</option>
                            <option value="administrativo">Administrativo</option>
                        </select>
                    </div>
                    <div class="col-7 col-md-7 col-sm-7 mb-2">
                        <label for="descrip" class="form-label">Actividad</label>                                                              
                        <select name="actividad" :id="'actividad'+index" class="form-control" v-model="item.ACTIVIDAD">                                    
                            <option value="Gastos Operativos">Gastos Operativos</option> 
                            <option value="Gastos Administrativos">Gastos Administrativos</option>
                            <option value="Gastos de Ventas">Gastos de Ventas</option><
                            <option value="Gastos Operativos: Viáticos">Gastos Operativos: Viáticos</option>
                        </select>
                    </div>
                    <div class="col-4 col-md-4 col-sm-12 mb-2">
                        <label for="codigo" class="form-label">Código</label>
                        <input type="number" class="form-control" :id="'codigo'+index" v-model="item.CODIGO">
                    </div>
                    <div class="col-4 col-md-4 col-sm-12 mb-2">
                        <label for="cantidad" class="form-label">Cantidad ítem {{index+1}}</label>
                        <input type="number" class="form-control" :id="'cantidad'+index" v-model="item.CANTIDAD" @change="onChangeF()">
                    </div>
                    <div class="col-4 col-md-4 col-sm-12 mb-2">
                        <label for="unidad" class="form-label">Unidad ítem {{index+1}}</label>
                        <input type="text" class="form-control" :id="'unidad'+index" v-model="item.UNIDAD">
                    </div>
                    <div class="col-4 col-md-4 col-sm-12 mb-2">
                        <label for="precio" class="form-label">Precio Unitario</label>
                        <input type="number" class="form-control" :id="'precio'+index" v-model="item.PRECIO_UNITARIO" @change="onChangeF()">
                    </div>
                    <div class="col-4 col-md-4 col-sm-12 mb-2">
                        <label for="importe" class="form-label">Importe</label>
                        <input type="text" class="form-control" :id="'importe'+index" v-model="item.IMPORTE" disabled>
                    </div>
                    <div class="col-4 col-md-4 col-sm-12 mt-7 mb-2">
                        <button type="button" class="btn btn-primary" v-on:click="eliminarITEM(index)">
                            Eliminar ITEM
                        </button>
                    </div>
                    <div class="col-12 col-md-12 col-sm-12 mb-2" v-show="item.CRITICO == true">
                        <label for="criteriosAc" class="form-label">Criterios de aceptación ítem {{index+1}}</label>
                        <textarea name="criteriosAc" :id="'criteriosAc'+index" cols="10" rows="3" class="form-control" v-model="item.CRITERIOS_ACEPTACION"></textarea>
                    </div>
                    <div class="col-12 col-md-12 col-sm-12 mb-2">
                        <a class="mb-4">Archivos</a>
                        <li class="mb-2" v-for="(archivo, index) in item.ARCHIVO">{{archivo.NOMBRE}}
                        <button type="button" class="close  ml-5" @click="download(archivo.ARCHIVO)">
                            <i class="fa fa-download"></i>
                        </button>
                        <button type="button" class="close" @click="eliminarARCHIVO(archivo)">
                            <i class="fa fa-trash"></i>
                        </button>
                        </li>
                    </div>
                    <div class="col-12">
                        <div :id="'dropzone_archivos'+index" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
                            <div class="dropzone-msg dz-message needsclick">
                                <h3 class="dropzone-msg-title">
                                    Archivos ítem {{index+1}}
                                </h3> 
                                <span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="float: left;">
                    <button type="button" class="btn btn-light-primary font-weight-bold" style="float: left;" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="guardarRequisicion()">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>


</div>
</div>
<script>
    var correo = "<?php echo $_SESSION["usuario"]->EMAIL ?>";
</script>