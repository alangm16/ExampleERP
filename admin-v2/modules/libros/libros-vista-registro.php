<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search-suscripciones" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
        <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Suscripciones Activas</h6>
        <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <!-- Búsqueda por nombre/email -->
                <input type="text" 
                       v-model="busqueda" 
                       class="form-control form-control-sm" 
                       placeholder="Buscar" 
                       @input="ejecutar_busqueda()">

                <!--
                <select v-model="filtroEstado" @change="ejecutar_busqueda()" class="form-control form-control-sm ml-3">
                    <option value="">-- Estado --</option>
                    <option value="Activa">Activa</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="Cancelada">Cancelada</option>
                </select>
                -->

                <span class="ml-3 text-primary font-weight-bold text-nowrap">{{ total_de_resultados }} resultados</span>
            </div>
        </div>
    </div>
</div>

<!-- Tabla dinamica -->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content-suscripciones" v-cloak>
    <div class="container-fluid">
        <div class="card card-custom">
            <div class="card-body table-responsive">
                <table class="table table-separate table-head-custom table-checkable">
                    <thead>
                        <tr>
                            <th>Nombre Usuario</th>
                            <th>Email</th>
                            <th>Dirección</th> 
                            <th>Referencias</th>
                            <th>Plan</th>
                            <th>Estado Suscripción</th>
                            <th>Inicio Suscripción</th>
                            <th>Próximo Cobro</th>
                            <!--<th>Acciones</th>-->
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="s in suscripciones_pag" :key="s.SUSCRIPCION_ID">
                            <td>{{ s.NOMBRE_USUARIO }}</td>
                            <td>{{ s.EMAIL }}</td>
                            <td  style="white-space: pre-wrap;">{{ s.DIRECCION_COMPLETA }}</td>
                            <td>{{ s.REFERENCIAS }}</td>
                            <td>{{ s.NOMBRE_PLAN }}</td>
                            <td>
                                <span class="badge" 
                                      :class="{
                                          'badge-success': s.ESTADO_SUSCRIPCION=='Activa',
                                          'badge-danger': s.ESTADO_SUSCRIPCION=='Cancelada',
                                          'badge-warning': s.ESTADO_SUSCRIPCION=='Pendiente'
                                      }">
                                    {{ s.ESTADO_SUSCRIPCION }}
                                </span>
                            </td>
                            <td>{{ s.INICIO_SUSCRIPCION }}</td>
                            <td>{{ s.PROXIMO_COBRO }}</td>
                            <!--<td>
                                <button class="btn btn-sm btn-danger" 
                                        @click="cancelar_suscripcion(s)" 
                                        v-if="s.ESTADO_SUSCRIPCION!='Cancelada'">
                                    Cancelar
                                </button>
                            </td>
                            -->
                        </tr>
                        <tr v-if="suscripciones_pag.length==0">
                            <td colspan="8" class="text-center">No se encontraron resultados.</td>
                        </tr>
                    </tbody>
                </table>

                <!-- paginacion -->
                <div class="d-flex justify-content-center mt-3">
                    <button class="btn btn-light btn-sm mr-2" @click="mover_pagina(1)">Primera</button>
                    <button class="btn btn-light btn-sm mr-2" @click="mover_pagina(pagina_actual-1)">Anterior</button>
                    <span class="mx-2">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>
                    <button class="btn btn-light btn-sm ml-2" @click="mover_pagina(pagina_actual+1)">Siguiente</button>
                    <button class="btn btn-light btn-sm ml-2" @click="mover_pagina(total_de_paginas)">Última</button>
                </div>
            </div>
        </div>
    </div>
</div>
