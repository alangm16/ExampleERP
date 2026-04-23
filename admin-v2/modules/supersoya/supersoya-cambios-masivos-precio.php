<style>
    #progress-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /*background: rgba(255, 255, 255, 0.8);*/
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 998; /* Asegura que esté por encima de otros elementos */
    }
    #progress-view {
        top: 0;
        left: 0;
        width: 25%;
        height: 25%;
        background: rgba(255, 255, 255, 1);
        border-radius: 20px;
        display: block;
        text-align: center;
        padding-top: 5%;
        padding-bottom: 7.5%;
        z-index: 999; /* Asegura que esté por encima de otros elementos */
    }
    
    #progress-bar {
        width: 75%;
        height: 20px;
        border: 1px solid #ccc;
        border-radius: 10px;
        background-color: #f0f0f0;
    }
    #progress-bar::-webkit-progress-bar {
        background-color: #f0f0f0;
        border-radius: 10px;
    }
    #progress-bar::-webkit-progress-value {
        background-color: #3498db; /* Color de fondo del progreso */
        border-radius: 10px;
    }



    table th, table td {
        font-size: 12px !important;
        vertical-align: middle;
    }

	.table-brief{
		margin-bottom: 0;
	}

	#a-imprimir .main-table {
		margin-bottom: 5rem;
	}

	/*Ajuste de filtros*/
	@media (max-width: 1366px) {
		.header-fixed.subheader-fixed .subheader {
			height: auto;
			padding-top: 5px!important;
			padding-bottom: 5px!important;
		}
		.header-fixed.subheader-fixed .subheader div div {
			row-gap: 0.75rem;
		}
		.content {
			padding-top: 70px;
		}
	}

</style>

<div id="vue-content" class="d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative;">
    <!--Encabezado para titulo y subir archivo-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><?= $VISTA->VISTA; ?></h5>

                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

                <div class="d-flex align-items-center" style="padding-Top: 5px;">
                    <div class="d-flex mr-3">
                        <div class="max-w-300px mt-0 mb-2 mr-1">
                            <input class="form-control datatable-input" style="width: 300px;" type="file" id="xlsFileInput" accept=".xls, .xlsx"/>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" onclick="app.handleFile()">Cargar y Mostrar Datos</button>
                </div>
            </div>
            <div class="d-flex align-items-center flex-wrap mr-2">

                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

				<div class="d-flex align-items-center" style="padding-Top: 5px;">
                    <div class="d-flex mr-3">
                        <div class="max-w-300px mt-0 mb-2 mr-1">
                            <button class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" onclick="app.generarPDF()">Imprimir PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Barra de progreso al subir un archivo-->
    <div id="contenidoNoOculto" class="card-header flex-wrap border-0 pt-6 pb-0">
        <div class="card-body p-7" id="card-body">
            <div class="row">
                <div class="col-md-12 pr-0" id="a-imprimir">
                    <div role="alert" class="alert alert-light" v-cloak>Seleccione un archivo .xls para mostrar los datos.</div>
                </div>
            </div>
        </div>
    </div>
    <div id="progress-container">
        <div id="progress-view">
            <p style="margin: 0;">Subiendo información, espere un momento</p>
            <progress id="progress-bar" max="100" value="0"></progress>
            <p id="progress-num" style="margin: 0;">0</p>
        </div>
    </div>
    <!--Cuerpo-->
    <div id="contenidoOculto" style="display: none; background-color: white; margin: 2.5% 5% 2.5% 5%; border-radius: 10px 10px 0 0;">
        <!--Filtros y botones-->
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap" style="background-color: white; border: 2px solid gray; border-radius: 10px 10px 0 0;">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5"><p id="tituloTabla"></p></h5>
                
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                
                <div class="d-flex align-items-center" style="padding-Top: 5px;">
                    <div class="d-flex mr-3">
                        <div class="max-w-300px mt-0 mb-2 mr-1">
                            <select class="mr-2 form-control selectpicker" v-model="selectedOption1" v-cloak>
                                <option value="Todo" selected>Todo</option>
                                <option value="Incremento">Incremento</option>
                                <option value="Decremento">Decremento</option>
                                <!--option value="whitout">Sin Cambios</option-->
                            </select>
                        </div>
                        <div class="max-w-300px mt-0 mb-2 mr-1">
                            <select class="mr-2 form-control selectpicker" v-model="selectedOption2" v-cloak>
                                <option value="Todo" selected>Todo</option>
                                <option value="conClaveSS">Con clave SS</option>
                                <option value="sinClaveSS">Sin clave SS</option>
                            </select>
                        </div>
					</div>
                    <button class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" onclick="app.filtrarTabla()">Filtrar</button>
				</div>
			</div>
            
            
            <div class="d-flex align-items-center flex-wrap mr-2">
                
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                
                <div class="d-flex align-items-center" style="padding-Top: 5px;">
                    <div class="d-flex mr-3">
                        <div class="max-w-300px mt-0 mb-2 mr-1">
                            <button class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" onclick="app.selectCheck()">Todos/Ninguno</button>
                        </div>
						<div class="max-w-300px mt-0 mb-2 mr-1">
                            <button class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2" onclick="app.actualizarDatos()">Aplicar cambios</button>
                        </div>
					</div>
				</div>
			</div>
		</div>
        
        <!--Tabla-->
        <div style="background-color: white; border: 2px solid gray; padding-bottom: 10px; border-radius: 0 0 10px 10px;">
            <div class="d-flex flex-column-fluid">
                <div class="container-fluid" v-cloak>
                    <div class="">
                        <table id="dataTable" class="table table-brief" style="border-radius: 100px;">
                            <thead class="thead">
                                
                            </thead>
                            <tbody>
                                
                            </tbody>
                        </table>
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.0/xlsx.full.min.js"></script>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/vfs_fonts.js"></script>
