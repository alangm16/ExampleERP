<script src="https://unpkg.com/vue-select@latest"></script>
<link rel="stylesheet" href="https://unpkg.com/vue-select@latest/dist/vue-select.css">

<style>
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
    .vs--disabled .vs__dropdown-toggle, .vs--disabled input {
        background-color: #F3F6F9 !important;
        opacity: 0.6;
        cursor: not-allowed;
    }
    .vs--disabled .vs__actions{
        display: none;
    }
    .datos-producto{
        padding: 12px;
        border-bottom: 1px solid rgb(235, 237, 243);
    }
    .vs__selected-options .vs__search, .vs__selected-options .vs__selected{
        margin: 0;
        padding: 0;
    }
    .vs__selected-options{
        overflow: hidden; /* solo para que el nombre del equipo no sobre salga cuando este seleccionado */
    }
    .vs__actions{
        padding-top: 0;
    }
	.archivo-container {
        position: relative;
    }
    .archivo-badge {
        display: flex;
        align-items: center;
        background-color: #eee;
        border-radius: 4px;
        padding: 5px 12px;
        margin-top: 8px;
    }
    .archivo-nombre {
        flex: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
	.btn-eliminar-archivo {
        background: none;
        border: none;
        color: #f64e60;
        padding: 0 8px;
        cursor: pointer;
    }
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Enviar a mantenimiento EPP/EPC</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            </div>
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-primary font-weight-bold btn-sm mr-3" @click="guardarDatos" data-toggle="tooltip" data-placement="top" data-original-title="Guardar datos">Guardar</button>
            </div>
        </div>
    </div>

    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="form-group row mb-4">
                        <div class="col-md-4">
                            <label class="font-weight-bold">Seleccionar Proveedor</label>
                            <v-select class="w-100" :options="proveedores" v-model="id_proveedor" :reduce="prov => prov.ID" label="RAZON_SOCIAL" placeholder="Seleccione un proveedor"></v-select>
                        </div>
                        <div class="col-md-4">
                            <label class="font-weight-bold">Seleccionar parque</label>
                            <v-select class="w-100" ref="select_parque" :options="parques" v-model="id_parque" :reduce="parque => parque.ID" label="NOMBRE" placeholder="Seleccione un parque" :disabled="tieneEquiposSeleccionados"></v-select>
                        </div>
                        <div class="col-md-4">
                            <label class="font-weight-bold">Folio de mantenimiento</label>
                            <input type="text" class="form-control" disabled v-model="folio"/>
                        </div>
                    </div>

                    <div class="form-group row mb-4" v-if="id_parque">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Seleccionar equipo</label>
                            <v-select class="w-100" :options="equipo_proteccion" v-model="equipoSeleccionado" :reduce="equipo => equipo.ID" label="datos_equipo" placeholder="Seleccione un equipo" :disabled="!id_parque"></v-select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button class="btn btn-light-primary font-weight-bold px-6" @click="agregarEquipo" :disabled="!equipoSeleccionado">
                                <i class="fas fa-plus mr-1"></i> Agregar equipo
                            </button>
                        </div>
                    </div>

                    <!-- Lista de equipos agregados -->
                    <div class="mb-4" v-if="equiposAgregados.length > 0">
                        <div class="d-flex align-items-center bg-light-primary rounded p-3 mb-3">
                            <i class="fas fa-info-circle text-primary mr-3"></i>
                            <span class="text-dark-75">Los siguientes equipos serán enviados a mantenimiento.</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-separate table-head-custom table-checkable">
                                <thead>
                                    <tr>
                                        <th class="sticky" style="width: 25%">Información del equipo</th>
                                        <th class="sticky" style="width: 20%">Asignación</th>
                                        <th class="sticky" style="width: 30%">Observaciones</th>
                                        <th class="text-center" style="width: 20%">Archivo</th>
                                        <th class="text-center" style="width: 5%">Opciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(equipo, index) in equiposAgregados" :key="equipo.id">
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="font-size-md"><b>Nombre:</b> {{ equipo.nombre }}</span>
                                                <span class="font-size-md"><b>Marca</b> {{ equipo.marca }}</span>
                                                <span class="font-size-md"><b>Número serie:</b>  {{ equipo.serie }}</span>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div class="d-flex flex-column" v-if="equipo.asignacion == 'activa'">
                                                <span><b>Técnico:</b> {{ equipo.tecnico || 'No asignado' }}</span>
                                                <span><b>Proyecto:</b> {{ equipo.proyecto || 'No asignado' }}</span>
                                                <span><b>Planta:</b> {{ equipo.planta || 'No asignado' }}</span>
                                            </div>
                                            <div class="d-flex flex-column" v-else>
                                                <span><b>Ninguna</b></span>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <input type="text" class="form-control w-full" v-model="equipo.observaciones" placeholder="Escribe las observaciones correspondientes"/>
                                        </td>
                                        <td class="text-center align-middle">
                                            <div v-if="!tieneArchivoAsociado(index)">
                                                <button class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base w-100" @click="abrirModalArchivo(index)"data-toggle="tooltip" data-placement="top" data-original-title="Agregar archivo">
                                                    <i class="fas fa-solid fa-paperclip"></i> 
                                                    Agregar archivo
                                                </button>
                                            </div>
                                            <div v-else class="archivo-container w-100">
                                                <div class="d-flex align-items-center justify-content-between bg-light rounded p-2 border shadow-sm">
                                                    <div class="d-flex align-items-center">
                                                        <i class="far fa-file text-primary mr-2"></i>
                                                        <span class="text-truncate">{{ getNombreArchivo(index) }}</span>
                                                    </div>
                                                    <button class="btn btn-icon btn-xs btn-danger rounded-circle" @click="eliminarArchivo(index)" title="Eliminar archivo">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <button class="btn btn-sm btn-icon btn-danger" @click="eliminarEquipo(index)" title="Eliminar equipo">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Mensaje cuando no hay equipos o parque seleccionado -->
                    <div class="text-center p-10" v-if="id_parque && equiposAgregados.length === 0">
                        <div class="text-muted mb-3">
                            <i class="fas fa-info-circle fa-3x mb-3"></i>
                            <h5>No hay equipos seleccionados</h5>
                            <p>Seleccione un equipo y haga clic en "Agregar equipo" para comenzar.</p>
                        </div>
                    </div>
                    
                    <div class="text-center p-10" v-if="!id_parque">
                        <div class="text-muted mb-3">
                            <i class="fas fa-info-circle fa-3x mb-3"></i>
                            <h5>Seleccione un parque</h5>
                            <p>Debe seleccionar un parque para poder agregar equipos.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>  

    <!-- Modal don dropzone para archivos -->
    <div class="modal fade bd-example-modal-xl" id="modal-mantenimiento-dz" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
                <div class="modal-header justify-content-between">
                    <h5 class="modal-title">Agregar archivo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="dz-archivo-producto-mantenimiento" class="dropzone dropzone-default dropzone-success dz-clickable py-5">
                        <div class="dropzone-msg dz-message needsclick">
                            <h3 class="dropzone-msg-title"><i class="far fa-regular fa-file" style="font-size: 4rem;"></i></h3> 
                            <span class="dropzone-msg-desc" style="font-size: 1.5rem;">Elija un archivo o arrástrelo directamente aquí</span>
                        </div>
                    </div>                                            
                </div>
            </div>
        </div>
    </div>
</div>