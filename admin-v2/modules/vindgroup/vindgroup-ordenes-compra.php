<style>
@font-face {
		font-family: 'ArialNarrow';
		src: url('./assets/fonts/ArialNarrow.ttf');
		}		
		.title{
			font-size: 16px;
		}        
		.reporte{
			align-items: center;
			display: flex;
			flex-direction: column;
			background-color: none;
			margin-top: 40px;
            width: 800px;            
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
                    <div class="card-body pt-md-8 px-md-15">
                        <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-ordenesCompra">
                            <thead>
                                <tr>
                                    <th>Folio</th>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Folio Requisición</th>
                                    <th>RFC</th>                                    
                                    <th>Domicilio</th>
                                    <th>Teléfono</th>
                                    <th>Colonia</th>
                                    <th>CP</th>
                                    <th>Localidad</th>                                    
                                    <th>Estado</th>
                                    <th>País</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>			
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!-- Modal-->
    <div class="modal fade" id="modal-editar-orden-compra" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-editar-orden-compra-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-editar-orden-compra-label">Editar Orden de compra</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div>                                               
                        <div class="form-group row">
                            <label class="col-3 col-form-label">Fecha</label>
                            <div class="col-9">
                                <div class="input-group date">
                                    <input id="datepicker" name="fecha" type="text" class="form-control" readonly  placeholder="Seleccione una fecha"/>
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="la la-calendar-check-o"></i>
                                        </span>
                                    </div>
                                 </div>     
                            </div>
                        </div>                        
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" v-on:click="guardar_orden_compra()">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal-->
    <div class="modal fade bd-example-modal-lg" id="modal-imprimir" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-orden-compra-pdf-label">
                        Orden de Compra
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body d-flex justify-content-center" style="background-color: none;">
                    <div id="reporte" v-html="reporte" ></div>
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
    </div>
</div>