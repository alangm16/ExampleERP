<style>
    .table-container {
        max-height: 70vh;
        overflow-y: auto;
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestionar calendarios</h6>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <div class="d-flex align-items-center ml-2">
                    <div class="input-group input-group-sm d-flex align-items-center" style="width: 350px;">
                        <input type="text" v-model="busqueda" @keyup.enter="aplicar_filtros()" placeholder="Buscar por nombre o domicilio" class="form-control">
                        <a @click="aplicar_filtros()" class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-2" style="cursor: pointer;" tabindex="0">Buscar</a>
                    </div>
                    <div class="btn-group ml-2">
                        <button type="button" class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-filter icon-sm"></i> Filtros
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg" style="min-width: 500px;" @click.stop="">
                            <form class="px-8 py-8" @click.stop="">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Paseo</label>
                                            <select v-model="filtros.paseo" class="form-control form-control-sm">
                                                <option value="">Todos los paseos</option>
                                                <option v-for="paseo in paseos" :key="paseo" :value="paseo">{{paseo}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Frecuencia</label>
                                            <select v-model="filtros.frecuencia" class="form-control form-control-sm">
                                                <option value="">Todas las frecuencias</option>
                                                <option value="MENSUAL">Mensual</option>
                                                <option value="BIMESTRAL">Bimestral</option>
                                                <option value="TRIMESTRAL">Trimestral</option>
                                                <option value="SEMESTRAL">Semestral</option>
                                                <option value="ANUAL">Anual</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Monto cuota mínimo</label>
                                            <input v-model="filtros.monto_min" type="number" step="0.01" min="0" placeholder="0.00" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Monto cuota máximo</label>
                                            <input v-model="filtros.monto_max" type="number" step="0.01" min="0" placeholder="0.00" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Día de pago mínimo</label>
                                            <input v-model="filtros.dia_min" type="number" min="1" max="31" placeholder="1" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Día de pago máximo</label>
                                            <input v-model="filtros.dia_max" type="number" min="1" max="31" placeholder="31" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-4">
                                            <label class="checkbox checkbox-primary">
                                                <input type="checkbox" v-model="filtros.cerca_fecha_pago">
                                                <span></span>
                                                Solo registros cercanos a la fecha de pago (menos de 5 días)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end pt-4">
                                    <button type="button" @click.stop="limpiar_filtros()" class="btn btn-light btn-sm mr-2">Limpiar</button>
                                    <button type="button" @click.stop="aplicar_filtros()" class="btn btn-primary btn-sm">Aplicar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5" v-cloak>{{total_registros}} resultados</span>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <a @click="show_modal_insertar_calendario()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nuevo calendario" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;" tabindex="0">Agregar calendario</a>
            </div>
        </div>
    </div>
    <main class="d-flex flex-column-fluid" v-cloak>
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-body table-responsive">
                    <table id="datatable-calendarios" class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th>Nombre completo</th>
                                <th>Domicilio</th>
                                <th>Día de pago</th>
                                <th>Frecuencia</th>
                                <th>Monto cuota</th>
                                <th>Próxima fecha de pago</th>
                                <th>Estado</th>
                                <th>Fecha inicio</th>
                                <th>Fecha fin</th>
                                <th>Opciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="c in calendarios">
                                <tr>
                                    <td>{{c.NOMBRE_COMPLETO}}</td>
                                    <td>{{c.DOMICILIO}}</td>
                                    <td>{{c.DIA_PAGO || '--'}}</td>
                                    <td>{{c.FRECUENCIA}}</td>
                                    <td>{{c.MONTO_CUOTA + ' ' + c.MONEDA}}</td>
                                    <td>{{obtener_proxima_fecha_formateada(c)}}</td>
                                    <td>
                                        <span :class="['badge', obtener_estado_calendario(c).clase]">{{obtener_estado_calendario(c).texto}}</span>
                                    </td>
                                    <td>{{c.FECHA_INICIO}}</td>
                                    <td>{{c.FECHA_FIN || '--'}}</td>
                                    <td>
                                        <div class="btn-group dropdown">
                                            <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones</button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" @click="show_modal_editar_calendario(c.ID)">Editar</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" @click="eliminar_calendario(c.ID)">Eliminar</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div v-if="total_registros > 0" class="col-12">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="d-flex flex-wrap py-2">
                                <label for="cantidad_registros" class="ml-2 my-auto">Ver</label>
                                <div class="mr-6 my-auto ml-3" style="width: 110px;">
                                    <select id="cantidad_registros" @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida">
                                        <option v-for="(item, index) in cantidades_registros" :value="item" v-cloak>{{ item }} registros</option>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap py-2 mr-3">
                                <a @click="mover_pagina(1)" :class="{'disabled': pagina_actual==1}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
                                    <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                </a>
                                <a @click="mover_pagina(pagina_actual-1)" :class="{'disabled': pagina_actual==1}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
                                    <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                </a>
                                <span class="text-muted ml-20 mr-20 mt-1 d-flex align-items-center" v-cloak>Página {{pagina_actual}} de {{paginas_totales}}</span>
                                <a @click="mover_pagina(pagina_actual+1)" :class="{'disabled': pagina_actual==paginas_totales}" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
                                    Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                </a>
                                <a @click="mover_pagina(paginas_totales)" :class="{'disabled': pagina_actual==paginas_totales}" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;">
                                    <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <div class="modal fade" id="modal-insertar-calendario" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-insertar-calendario-label" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-insertar-calendario-label">{{modal_titulo}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="domicilio_habitante">Domicilio <span class="text-danger">*</span></label>
                        <select id="domicilio_habitante" v-model="obj_calendario.ID_PREDIO_HABITANTE" class="form-control" required>
                            <option value="" disabled>Selecciona un domicilio</option>
                            <option v-for="domicilio_habitante in domicilios_habitantes" :key="domicilio_habitante.ID" :value="domicilio_habitante.ID">{{domicilio_habitante.DOMICILIO}} - {{domicilio_habitante.NOMBRE_COMPLETO}}</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dia_pago">Día de pago<span class="text-danger">*</span></label>
                                <input id="dia_pago" v-model="obj_calendario.DIA_PAGO" type="number" min="1" max="31" placeholder="Día del mes" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="frecuencia">Frecuencia <span class="text-danger">*</span></label>
                                <select id="frecuencia" v-model="obj_calendario.FRECUENCIA" class="form-control" required>
                                    <option value="" disabled>Selecciona una frecuencia</option>
                                    <option value="MENSUAL">Mensual</option>
                                    <option value="BIMESTRAL">Bimestral</option>
                                    <option value="TRIMESTRAL">Trimestral</option>
                                    <option value="SEMESTRAL">Semestral</option>
                                    <option value="ANUAL">Anual</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="monto_cuota">Monto cuota <span class="text-danger">*</span></label>
                                <input id="monto_cuota" v-model="obj_calendario.MONTO_CUOTA" type="number" step="0.01" min="0" placeholder="0.00" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="moneda">Moneda <span class="text-danger">*</span></label>
                                <select id="moneda" v-model="obj_calendario.MONEDA" class="form-control" required>
                                    <option value="" disabled>Selecciona una moneda</option>
                                    <option value="MXN">MXN (Peso Mexicano)</option>
                                    <option value="USD">USD (Dólar Estadounidense)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_inicio">Fecha inicio <span class="text-danger">*</span></label>
                                <input id="fecha_inicio" v-model="obj_calendario.FECHA_INICIO" type="date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_fin">Fecha fin</label>
                                <input id="fecha_fin" v-model="obj_calendario.FECHA_FIN" type="date" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="observaciones">Observaciones</label>
                        <textarea id="observaciones" v-model="obj_calendario.OBSERVACIONES" placeholder="Escribe las observaciones" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Canales de recordatorio <span class="text-danger">*</span></label>
                        <div class="checkbox-list d-flex flex-row align-items-center">
                            <label class="checkbox checkbox-primary my-0 mr-2">
                                <input type="checkbox" value="SMS" v-model="obj_calendario.CANALES_RECORDATORIO">
                                <span></span>
                                SMS
                            </label>
                            <label class="checkbox checkbox-primary my-0 mr-2">
                                <input type="checkbox" value="WhatsApp" v-model="obj_calendario.CANALES_RECORDATORIO">
                                <span></span>
                                WhatsApp
                            </label>
                            <label class="checkbox checkbox-primary">
                                <input type="checkbox" value="Email" v-model="obj_calendario.CANALES_RECORDATORIO">
                                <span></span>
                                Email
                            </label>
                        </div>
                        <small class="form-text text-muted">Selecciona al menos un canal de recordatorio</small>
                    </div>
                    <div class="form-group">
                        <label for="dias_anticipacion">Días de anticipación del recordatorio <span class="text-danger">*</span></label>
                        <input id="dias_anticipacion" v-model="obj_calendario.DIAS_ANTICIPACION" type="number" min="0" placeholder="Ejemplo: 3" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                    <button @click="guardar_calendario()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</div>