<style>
    .center{
        text-align: center;
    }
    
    .notas-preview {
        max-height: 2.6em;        
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .btn-paginacion {
        border: none;
        background-color: transparent;
        color: #7a869a;
        padding: 5px 10px;
        margin: 0 2px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 14px;
        transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
        min-width: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }


    .btn-paginacion:hover:not(.active):not(.disabled) {
        background-color: #e9eef5;
        color: #004ecc;
    }

    .btn-paginacion.active {
        background-color: #004ecc;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(0, 78, 204, 0.35);
    }

    .btn-paginacion.btn-texto {
        background-color: #f1f3f5;
        color: #8a94a6;
        padding: 5px 15px;
    }

    .btn-paginacion.btn-texto:hover:not(.disabled) {
        background-color: #dde3ea;
        color: #004ecc;
    }

    .btn-paginacion.disabled,
    .btn-paginacion:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .btn-paginacion.disabled:hover,
    .btn-paginacion:disabled:hover {
        background-color: inherit;
        color: inherit;
    }
    .btn-paginacion.active {
        animation: pop 0.15s ease-in-out;
    }

    @keyframes pop {
        0% { transform: scale(0.95); }
        100% { transform: scale(1); }
    }

    .text-muted.small {
        font-size: 0.9rem;
        font-weight: 400;
    }
</style>

<!-- INICIA: Subheader de la vista -->
<section class="subheader subheader-solid py-5" id="caler-leads-subheader" v-cloak style="min-height: 70px;">
    <div class="container-fluid d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center flex-wrap mr-10">
            <h3 class="text-dark font-weight-bold mt-2 mb-2 mr-2">Leads</h3>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <!--<span class="text-muted font-size-lg mt-2 mb-2">Gestiona y da seguimiento a tus prospectos</span>p-->
        </div>
        <div class="d-flex align-items-center flex-grow-1 justify-content-between" style="gap: 1rem;">
            <!-- Filtros -->
            <div class="d-flex align-items-center" style="gap: 1rem;">
                <!-- Filtro por busqueda por nombre, email o empresa... -->
                <div class="input-group input-group-md" style="width: 340px;">
                    <input v-model="filtroBusqueda" type="text" class="form-control form-control-md" placeholder="Buscar por nombre, email o empresa...">
                    <div class="input-group-append">
                        <span class="input-group-text"><i class="la la-search"></i></span>
                    </div>
                </div>
                <!-- Filtro por Fecha ultimo contacto -->
                
                <div class="input-group input-group-md" style="width: 165px;">
                    <input v-model="filtroFecha" type="date" class="form-control">
                </div>
                
                <span class="text-muted" style="white-space: nowrap;">{{ totalResultados }} resultados</span>
            </div>
            <!-- Botones -->
            <div class="d-flex align-items-center" style="gap: 0.5rem;">
                
                <button @click="limpiarFiltros" @mouseup="$event.target.blur()" class="btn btn-light-primary font-weight-bold btn-md">
                    <i class="fas fa-times"></i> Limpiar filtros
                </button>
                <!--
                <button @mouseup="$event.target.blur()" class="btn btn-light-primary font-weight-bold btn-md">
                    <i class="fas fa-filter"></i> Kanban
                </button>
                -->
                <button class="btn btn-light-success font-weight-bold btn-md" onclick="abrirImportarModal()">
                    <i class="fas fa-file-excel"></i> Importar desde Excel
                </button>
                <button @click="agregarLead" class="btn btn-primary font-weight-bold btn-md">
                    <i class="fa fa-plus"></i> Agregar
                </button>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Subheader de la vista -->

<!-- INICIA: Cuerpo de la vista -->
<section class="content d-flex flex-column flex-column-fluid" id="caler-leads-app" style="padding: 0px; position: relative; top: 5px;">
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid" v-cloak>
            <div class="card card-custom">
                <div class="card-body table-responsive">
                    <table class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th>Contacto</th>
                                <th>Teléfono</th>
                                <th>Empresa</th>
                                <th class="center">Notas</th>
                                <th class="center">Total de Cursos</th>
                                <th>Último Contacto</th>
                                <th>Próximo Contacto</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="lead in leads">
                                <tr>
                                    <td>
                                        <div class="font-weight-bold">{{ lead.NOMBRE }}</div>
                                        <div class="text-muted">{{ lead.EMAIL }}</div>
                                    </td>
                                    <td>
                                        <div>
                                            <span v-if="lead.EXTENSION">
                                                +({{ lead.EXTENSION }})
                                            </span>
                                            <span>
                                                {{ lead.TELEFONO }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ lead.EMPRESA }}</td>
                                    <td class="text-center align-middle" style="max-width: 250px;">
                                        <span v-if="lead.NOTAS"
                                            class="text-muted font-italic d-block notas-preview"
                                            :title="lead.NOTAS">
                                            {{ lead.NOTAS }}
                                        </span>

                                        <span v-else class="text-muted">
                                            —
                                        </span>
                                    </td>
                                    <td class="center">
                                        <span class="badge badge-primary">{{ lead.TOTAL_CURSOS || 0 }}</span>
                                    </td>
                                    <td>
                                        <i class="la la-calendar"></i>
                                        {{ formatearFecha(lead.FECHA_ULTIMO_CONTACTO) || 'Sin contacto aún' }}
                                    </td>
                                    <td>
                                        <i class="la la-calendar"></i>
                                        {{ formatearFecha(lead.FECHA_PROXIMO_CONTACTO) || 'No programado' }}
                                    </td>
                                    <td>
                                        <div class="btn-group dropdown">
                                            <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-1 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Opciones
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a @click="verDetallesLead(lead.ID)" class="dropdown-item">Detalles</a>
                                                <a @click="editarLead(lead)" class="dropdown-item">Editar</a>
                                                <!-- <div class="dropdown-divider"></div>
                                                <a @click="eliminarLead(lead.ID)" class="dropdown-item">Eliminar</a> -->
                                            </div>
                                        </div>
                                        <button @click="llamarLead(lead.TELEFONO)" class="btn btn-icon btn-light btn-sm btn-text-success btn-hover-success">
                                            <i class="lab la-whatsapp fa-2x" style="color: #25D366;"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-3 px-3">
                        <div class="text-muted small">
                            Mostrando {{ rangoMostrado.inicio }} a {{ rangoMostrado.fin }} de {{ total_registros }} registros
                        </div>
                        <div class="d-flex align-items-center">
                            <button @click="paginaAnterior()" :disabled="pagina_actual === 1" class="btn-paginacion btn-texto":class="{'disabled': pagina_actual === 1}">
                                Anterior
                            </button>

                            <button v-for="pagina in total_paginas" :key="pagina" @click="irAPagina(pagina)"class="btn-paginacion":class="{'active': pagina === pagina_actual}">
                                {{ pagina }}
                            </button>

                            <button @click="paginaSiguiente()" :disabled="pagina_actual === total_paginas" class="btn-paginacion btn-texto" :class="{'disabled': pagina_actual === total_paginas}">
                                Siguiente
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Cuerpo de la vista -->

<!-- INICIA: Modal para crear/editar lead -->
<section id="caler-leads-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalLeadLabel" aria-hidden="true" v-cloak>
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLeadLabel">{{ modalModo === 'nuevo' ? 'Nuevo Lead' : 'Editar Lead' }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre <span class="text-danger">*</span></label>
                    <input v-model="leadSeleccionado.NOMBRE" type="text" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email <span class="text-danger">*</span></label>
                    <input v-model="leadSeleccionado.EMAIL" type="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-4">
                            <label>Extensión <span class="text-danger">*</span></label>
                            <input v-model="leadSeleccionado.EXTENSION" type="text" class="form-control" placeholder="Eje. +52" maxlength="4" inputmode="numeric" pattern="[0-9]*" @input="soloNumerosExtension"/>
                        </div>
                        <div class="col-8">
                            <label>Teléfono <span class="text-danger">*</span></label>
                            <input v-model="leadSeleccionado.TELEFONO" type="text" class="form-control" placeholder="Número" maxlength="10" inputmode="numeric" pattern="[0-9]*" @input="soloNumerosTelefono" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Empresa</label>
                    <input v-model="leadSeleccionado.EMPRESA" type="text" class="form-control">
                </div>
                <div class="form-group">
                    <label>Notas</label>
                    <textarea v-model="leadSeleccionado.NOTAS" class="form-control" rows="3"placeholder="Observaciones del lead..."></textarea>
                </div>
                <div class="form-group">
                    <label>Último contacto</label>
                    <input v-model="leadSeleccionado.FECHA_ULTIMO_CONTACTO" type="date" class="form-control">
                </div>
                <div class="form-group">
                    <label>Próximo contacto</label>
                    <input v-model="leadSeleccionado.FECHA_PROXIMO_CONTACTO" type="date" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" @click="guardarLead()">Guardar</button>
            </div>
        </div>
    </div>
</section>
<!-- FIN: Modal para crear/editar lead -->

<!-- INICIA: Modal para importar lead -->
<section id="caler-leads-importar-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="importarLabel" aria-hidden="true" v-cloak>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form @submit.prevent="subirExcel">
                <div class="modal-header">
                    <h5 class="modal-title" id="importarLabel">Importar Leads desde Excel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Cuando aún no se ha importado -->
                    <div v-if="!resultadoImportacion">
                        <div class="form-group">
                            <label for="files">Selecciona uno o más archivos Excel (.xlsx, .xls):</label>
                            <input type="file" id="files" class="form-control-file" accept=".xlsx,.xls" multiple @change="onFileChange">
                            <small class="form-text text-muted mt-2">
                                <b>Campos obligatorios:</b>
                                <span data-toggle="tooltip" title="El archivo Excel debe contener estas columnas: NOMBRE, EMAIL y TELEFONO.">
                                    NOMBRE*, EMAIL*, TELEFONO*
                                    <i class="fa fa-info-circle text-primary"></i>
                                </span>
                            </small>
                        </div>
                        <div v-if="archivos.length" class="mt-3">
                            <ul class="list-unstyled mb-0">
                                <li v-for="(file, idx) in archivos" :key="idx" class="text-muted">
                                    <i class="fa fa-file-excel text-success mr-2"></i>{{ file.name }}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Cuando ya se importó -->
                    <div v-else>
                        <div class="alert alert-info">
                            <h6><i class="fas fa-check-circle text-success"></i> Resumen de la importación:</h6>
                            <div class="mb-3">
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-user-plus"></i> {{ resultadoImportacion.exitosos }} leads importados correctamente
                                </span>
                            </div>
                            
                            <div v-if="resultadoImportacion.errores && resultadoImportacion.errores.length" class="mt-3">
                                <h6 class="text-warning">
                                    <i class="fas fa-exclamation-triangle"></i> Registros que no se pudieron importar:
                                </h6>
                                <div class="alert alert-warning">
                                    <div class="mb-2">
                                        <strong>{{ resultadoImportacion.errores.length }}</strong> registro(s) tuvieron problemas:
                                    </div>
                                    <ul class="mb-3">
                                        <li v-for="(err, idx) in resultadoImportacion.errores" :key="idx" class="mb-1">
                                            <small>{{ procesarMensajeError(err) }}</small>
                                        </li>
                                    </ul>
                                    <div class="mt-2 p-2 bg-light rounded">
                                        <small class="text-muted">
                                            <i class="fas fa-lightbulb text-warning"></i> 
                                            <strong>Recomendación:</strong> Revise su archivo Excel, corrija los problemas indicados y vuelva a importar solo los registros que fallaron.
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <div v-if="!resultadoImportacion.errores || resultadoImportacion.errores.length === 0" class="alert alert-success">
                                <i class="fas fa-thumbs-up"></i> ¡Todos los registros se importaron exitosamente!
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button v-if="!resultadoImportacion" type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button v-if="!resultadoImportacion" type="submit" class="btn btn-success font-weight-bold" :disabled="archivos.length === 0 || subiendo">
                        <span v-if="subiendo"><i class="fa fa-spinner fa-spin"></i> Subiendo...</span>
                        <span v-else>Subir</span>
                    </button>
                    <button v-if="resultadoImportacion" type="button" class="btn btn-primary font-weight-bold" @click="cerrarYRecargar">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- FIN: Modal para importar lead -->