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
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    <?= $VISTA->VISTA; ?>
                </h5>    
                <div class="ml-3">                    
                    <input  type="text" class="form-control" v-model="busquedaFolio" placeholder="Busqueda por Folio o Fecha Solicitud">
                </div>
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="filtrarFolioRequis()">
					Buscar
				</a>  
                <a class="btn btn-light-primary  btn-sm font-weight-bold btn-hover-bg-default ml-3 mr-3" @click="obtenerRequisiciones()">
					Limpiar Busqueda
				</a> 
      										    	
                <!--end::Title-->
                <!--begin::Separator-->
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
            <div class="container-fluid" v-cloak>
                <!--begin::Card-->
                <div class="card card-custom">
                    <!-- <div class="card-body pt-md-8 px-md-15">
                        <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-requisiciones">
                            <thead>
                                <tr>
                                <th>Fecha solicitud</th>    
                                <th>Folio</th>
                                <th>Puesto</th>
                                <th>Solicitante</th>
                                <th>Departamento</th>
                                <th>Empresa</th>
                                <th>Fecha límite</th>
                                <th>Estado</th>
                                <th>Resumen</th>                                                                                                                                      
                                </tr>
                            </thead>
                        </table>
                    </div>			 -->
                    <div class="card-body table-responsive">
						<!--begin: Datatable-->
						<table class="table table-separate table-head-custom table-checkable" id="datatable-requis">
							<thead>
								<tr>
                                    <th style="min-width: 100px; max-width: 100px;">Fecha solicitud</th>
                                    <th style="min-width: 200px; max-width: 200px;">Folio</th>
                                    <th style="min-width: 100px; max-width: 100px;">Puesto</th>
                                    <th style="min-width: 120px; max-width: 120px;">Solicitante</th>
                                    <th style="min-width: 140px; max-width: 140px;">Departamento</th>
                                    <th style="min-width: 100px; max-width: 100px;">Empresa</th>
                                    <th style="min-width: 100px; max-width: 100px;">Fecha límite</th>                                                                                                          <th style="min-width: 100px; max-width: 100px;">Proyecto</th> 
                                    <th style="min-width: 100px; max-width: 100px;">Estado</th>
                                    <th style="min-width: 120px; max-width: 120px;">Comentarios</th>    
                                    <th style="min-width: 100px; max-width: 100px;">Acciones</th>                                  
								</tr>
							</thead>
							<tbody>
								<template v-for="(r, index) in requisiciones">
									<tr role="row" class="odd" >
                                        <td style="min-width: 100px; max-width: 100px;">{{r.FECHA_REQ}}</td>
                                        <td style="min-width: 200px; max-width: 200px;"><a v-if="r.STATUS == 1" class="editar-requi" v-bind:href="'./?view=vindgroup-requisiciones-cotizaciones&menu=vindgroup-requisiciones-cotizaciones&id=' + r.ID">{{r.FOLIO}}</a><a v-else>{{r.FOLIO}}</a></td>                                        
                                        <td style="min-width: 100px; max-width: 100px;"><span v-if="r.A == 1">{{r.PUESTO.PUESTO}}</span><span v-else>{{r.PUESTO}}</span></td>
                                        <td style="min-width: 120px; max-width: 120px;">{{r.SOLICITANTE}}</td>
                                        <td style="min-width: 140px; max-width: 140px;">{{r.DEPARTAMENTO}}</td>
                                        <td style="min-width: 100px; max-width: 100px;"><span v-if="r.EMPRESA_NOMBRE == '1'">VND GROUP</span><span v-if="r.EMPRESA_NOMBRE == '2'">VISUS</span><span v-if="r.EMPRESA_NOMBRE == '3'">ZONA EPI</span><span v-if="r.EMPRESA_NOMBRE == '4'">SALVACON</span></td>
                                        <td style="min-width: 100px; max-width: 100px;">{{r.FECHA_LIMITE}}</td>
                                        <td style="min-width: 100px; max-width: 100px;">{{r.PROYECTO_NOMBRE}}</td>
                                        <td style="min-width: 100px; max-width: 100px;"><span v-if="r.ESTADO == 'Aprobada'" class="badge rounded-pill bg-light-success text-success font-size-sm">{{r.ESTADO}}</span>
                                        <span v-if="r.ESTADO == 'Rechazada'" class="badge rounded-pill bg-light-danger text-danger font-size-sm">{{r.ESTADO}}</span>
                                        <span v-if="r.ESTADO == 'Pendiente'" class="badge rounded-pill bg-light-warning text-warning font-size-sm">{{r.ESTADO}}</span></td>                                        
                                        <td style="min-width: 120px; max-width: 120px;">{{r.COMENTARIOS.COMENTARIO}}</td>  
                                        <td style=""><a class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 validar" @click="generarReporte(r)"><i class="icon fas fa-download text-dark-50"></i></a></td>                                 
									</tr>
                                    <div :id="'myDIV'+index" style="display: none;">
                                        <div class="card-body"  v-if="r.ITEMS.length > 0">
                                            <table class="table" style="background-color: #DBF9C;">                                                 
                                                <tr v-if="r.ITEMS.length > 0" >
                                                    <th style="min-width: 100px; max-width: 100px;">ITEM</th>
                                                    <th style="min-width: 200px; max-width: 200px;">Descripcion</th>
                                                    <th style="min-width: 100px; max-width: 100px;">Critico</th>
                                                    <th style="min-width: 120px; max-width: 120px;">Categoria</th>
                                                    <th style="min-width: 140px; max-width: 140px;">¿El producto o servicio es Nuevo?</th>
                                                    <th style="min-width: 100px; max-width: 100px;">Rubro de gasto</th>
                                                    <th style="min-width: 100px; max-width: 100px;">Actividad</th>
                                                    <th style="min-width: 150px; max-width: 150px;">Código</th>
                                                    <th style="min-width: 100px; max-width: 100px;">Cantidad</th>
                                                    <th style="min-width: 120px; max-width: 120px;">Unidad</th>
                                                    <th style="min-width: 100px; max-width: 100px;">Precio Unitario</th>
                                                    <th style="min-width: 100px; max-width: 100px;">Importe</th>
                                                    <th style="min-width: 100px; max-width: 100px;">Criterios de aceptación</th>
                                                    <!-- <th><b>Archivos</th> -->
                                                </tr>                                                 
                                                <tr v-for="(rq, index1) in r.ITEMS">
                                                    <td style="min-width: 100px; max-width: 100px;">{{index1+1}}</td>
                                                    <td style="min-width: 200px; max-width: 200px;">{{rq.DESCRIPCION}}</td>
                                                    <td style="min-width: 100px; max-width: 100px;"><a v-if="rq.CRITICO == '0'">No</a><a v-if="rq.CRITICO == '1'">Si</a></td>                             
                                                    <td style="min-width: 120px; max-width: 120px;">{{rq.CATEGORIA_COMPRA}}</td>                             
                                                    <td style="min-width: 140px; max-width: 140px;"><a v-if="rq.NUEVO == '0'">No</a><a v-if="rq.NUEVO == '1'">Si</a></td>                             
                                                    <td style="min-width: 100px; max-width: 100px;">{{rq.RUBRO_GASTO}}</td> 
                                                    <td style="min-width: 100px; max-width: 100px;">{{rq.ACTIVIDAD}}</td>
                                                    <td style="min-width: 150px; max-width: 150px;">{{rq.CODIGO}}</td>
                                                    <td style="min-width: 100px; max-width: 100px;">{{rq.CANTIDAD}}</td>                             
                                                    <td style="min-width: 120px; max-width: 120px;">{{rq.UNIDAD}}</td>                             
                                                    <td style="min-width: 100px; max-width: 100px;">{{rq.PRECIO_UNITARIO}}</td>                             
                                                    <td style="min-width: 100px; max-width: 100px;">{{rq.IMPORTE}}</td> 
                                                    <td style="min-width: 100px; max-width: 100px;">{{rq.CRITERIOS_ACEPTACION}}</td>
                                                    <!-- <td>{{rq.ARCHIVOS}}</td>                                                                                                                                                                     -->
                                                </tr>                                                                                                                                
                                            </table> 
                                            <div style="display: block; padding: 5px"></div>                                        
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