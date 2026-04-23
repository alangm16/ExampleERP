<style>
    .bahias-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px; /* Espaciado entre elementos */
    }

    .form-check {
        width: calc(33.33% - 10px); /* 3 columnas */
        box-sizing: border-box;
    }
</style>
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding:0px;">

    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Configuraciones de precios
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->

            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <button v-if="activeTab === 'precio-general'" @click="guardarConfiguraciones()" class="btn btn-outline-primary btn-sm mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Guardar">
                    Guardar
                </button>
                <button v-if="activeTab === 'servicios-adicionales'" @click="agregarServicioAdicional()" class="btn btn-primary mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Agregar">
                    Agregar
                </button>
            </div>
            <!--end::Toolbar-->
        </div>
    </div>

    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-tabs-space-md nav-tabs-line nav-bold nav-tabs-line-3x" id="configTabs" role="tablist">
                            <li class="nav-item mr-3">
                                <a class="nav-link" :class="{ 'active': activeTab === 'precio-general' }" id="precio-general-tab" data-toggle="tab" href="#precio-general" role="tab" @click="activeTab = 'precio-general'">Precio general</a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" :class="{ 'active': activeTab === 'servicios-adicionales' }" id="servicios-adicionales-tab" data-toggle="tab" href="#servicios-adicionales" role="tab" @click="activeTab = 'servicios-adicionales'">Servicios adicionales</a>
                            </li>
                        </ul>
                        <div class="tab-content mt-3" id="configTabsContent">
                            <div class="tab-pane fade" :class="{ 'show': activeTab === 'precio-general', 'active': activeTab === 'precio-general' }" id="precio-general" role="tabpanel">
                                <div class="row text-center mt-10 mb-10">
                                    <div class="col-12">
                                        <h3>Lista de configuraciones</h3>
                                        <hr>
                                    </div>
                                </div>
                                <div v-for="(configuracion, index) in configuraciones" class="row rounded m-3 p-3" style="border:1px solid #c21825;">
                                    <div class="card-header w-100 d-flex justify-content-between align-items-center mb-2">
                                        <div class="card-title m-0">
                                            <h6 class="card-label">{{index + 1}} - Configuración por bahía</h6>
                                        </div>
                                        <div class="card-toolbar">
                                            <a class="btn btn-danger btn-icon" @click="eliminarConfiguracion(index)">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-4 mt-2">
                                        <label>Zona:</label>
                                        <select v-model="configuracion.ZONA" class="form-control">
                                            <option value="driving zone">Driving zone</option>
                                            <option value="simulador">Simulador</option>
                                            <option value="mini golf">Minigolf</option>
                                        </select>
                                    </div>
                                    <div class="col-4 mt-2">
                                        <label>Tiempo:</label>
                                        <select v-model="configuracion.TIEMPO" class="form-control">
                                            <option v-for="hora in [1,2]" :value="hora">{{60 * hora}} minutos</option>
                                            <option v-if="configuracion.ZONA == 'simulador'" :value="3">180 minutos</option>
                                        </select>
                                    </div>
                                    <div class="col-4 mt-2">
                                        <label>Jugadores:</label>
                                        <select v-model="configuracion.JUGADORES" class="form-control">
                                            <option value="0">Cualquier cantidad</option>
                                            <option v-for="numJugadores in [1,2,3,4]" :value="numJugadores">{{numJugadores}} {{numJugadores === 1 ? 'jugador' : 'jugadores'}}</option>
                                            <option v-if="configuracion.ZONA == 'simulador' || configuracion.ZONA == 'mini golf'" :value="5">5 jugadores</option>
                                        </select>
                                    </div>
                                    <div class="col-4 mt-2">
                                        <label>Categoría:</label>
                                        <select v-model="configuracion.CATEGORIA" class="form-control">
                                            <option value="">Sin categoría</option>
                                            <option v-if="configuracion.ZONA == 'driving zone'" value="Infantil">Infantil</option>
                                            <option v-if="configuracion.ZONA == 'driving zone'" value="Senior">Senior</option>
                                            <option v-if="configuracion.ZONA == 'driving zone'" value="General">General</option>
                                            <option v-if="configuracion.ZONA == 'driving zone'" value="Mujer">Mujer</option>
                                        </select>
                                    </div>
                                    <div class="col-4 mt-2">
                                        <label>Precio:</label>
                                        <input v-model="configuracion.PRECIO" type="number" class="form-control">
                                    </div>
                                </div>
                                <div class="row text-center mt-10 mb-10 justify-content-center">
                                    <button @click="agregarConfiguracion()" class="btn btn-danger"><i class="fas fa-plus"></i> Agregar</button>
                                </div>
                            </div>
                            <div class="tab-pane fade" :class="{ 'show': activeTab === 'servicios-adicionales', 'active': activeTab === 'servicios-adicionales' }" id="servicios-adicionales" role="tabpanel">
                                <div>
                                    <table class="table table-separate table-hover table-head-custom table-checkable display nowrap" id="datatable-servicios">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Nombre del servicio</th>
                                                <th>Descripción</th>
                                                <th>Precio adicional</th>
                                                <th>Zona</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>   
            </div>
        </div>
    </div>

    <!-- Modal para el guardado de datos -->
    <div class="modal fade" id="modal-servicio-adicional" tabindex="-1" aria-labelledby="modal-servicio-label" aria-hidden="true"> 
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-servicio-label">Agregar servicio adicional</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label>Nombre</label>
                            <input type="text" v-model="nuevoServicio.NOMBRE" class="form-control" placeholder="Ingrese el nombre">
                        </div>
                        <div class="form-group">
                            <label>Descripción</label>
                            <textarea v-model="nuevoServicio.DESCRIPCION" class="form-control" placeholder="Ingrese una descripción"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Precio adicional</label>
                            <input type="number" v-model="nuevoServicio.PRECIO_ADICIONAL" class="form-control" placeholder="Ingrese el precio">
                        </div>
                        <div class="form-group">
                            <label>Zona</label>
                            <select v-model="nuevoServicio.zona" @change="onZonaChange" class="form-control">
                                <option value="">Seleccione una zona</option>
                                <option value="Driving zone">Driving zone</option>
                                <option value="Simulador">Simulador</option>
                                <option value="Mini golf">Mini golf</option>
                            </select>
                        </div>
                        <div class="form-group" v-if="nuevoServicio.zona === 'Driving zone' && bahiasFiltradas.length > 0">
                            <label>Bahías</label>
                            <div class="bahias-container">
                                <div v-for="bahia in bahiasFiltradas" :key="bahia.ID" class="form-check">
                                    <input type="checkbox" :value="bahia.ID" v-model="nuevoServicio.subzona" class="form-check-input" :id="'bahia_' + bahia.ID"/>
                                    <label class="form-check-label" :for="'bahia_' + bahia.ID">
                                        {{ bahia.NOMBRE }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="guardarServicioAdicional()">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>