<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Ventanas emergentes</h5>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                <div class="d-flex align-items-center"> <div style="width: 245px;"> <div class="input-group input-group-sm input-group-solid">
                    <input type="text" v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()" id="kt_subheader_search_form" placeholder="Busca por título" class="form-control">
                    <div class="input-group-append">
                                <span class="input-group-text">
                                    <span class="svg-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"></rect>
                                                <path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                <path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <span class="text-muted font-weight-bold ml-4 mr-4">Gestiona las ventanas emergentes que aparecen en tus páginas</span> </div>
                <div class="d-flex align-items-center">
                    <button type="button" class="btn btn-primary font-weight-bolder" @click="nuevo_popup()">
                        <i class="fas fa-plus mr-2"></i>Nueva ventana
                    </button>
            </div>
        </div>
    </div>
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-body">
                        <table class="table table-separate table-head-custom table-checkable" id="datatable-popups">
                            <thead>
                                <tr>
                                    <th>TÍTULO</th>
                                    <th>VISTA ASIGNADA</th>
                                    <th>SUBTÍTULO</th>
                                    <th>ESTADO</th>
                                    <th>FECHA CREACIÓN</th>
                                    <th class="text-center">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="popups.length === 0">
                                    <td colspan="6" class="text-center py-10">
                                        <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                        <h5 class="text-muted font-weight-bold mb-1">No hay ventanas emergentes registradas</h5>
                                        <small class="text-muted">Crea tu primera ventana haciendo clic en "Nueva ventana"</small>
                                    </td>
                                </tr>

                                <tr v-for="popup in popups" :key="popup.ID">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-60 flex-shrink-0 mr-3">
                                                <img :src="ruta_imagen(popup.IMAGEN)" alt="Ventana" class="rounded" style="object-fit: cover; width: 60px; height: 60px;">
                                            </div>
                                            <div>
                                                <a href="javascript:;" class="font-weight-bold text-dark text-hover-primary mb-1 d-block">
                                                    {{ popup.TITULO }}
                                                </a>
                                                <small class="text-muted">#{{ popup.ID }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-muted font-weight-bold">
                                            {{ obtener_nombre_vista(popup.ID_VISTA) }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-muted font-weight-bold">
                                            {{ popup.SUBTITULO || '-' }}
                                        </div>
                                    </td>

                                    <td>
                                        <span v-if="popup.ACTIVO == 1" class="label label-inline label-light-success font-weight-bold">
                                            Activo
                                        </span>
                                        <span v-else class="label label-inline label-light-danger font-weight-bold">
                                            Inactivo
                                        </span>
                                    </td>

                                    <td>
                                        <div class="text-muted font-weight-bold">
                                            {{ formatear_fecha(popup.FECHA_CREACION) }}
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <div class="btn-group dropdown">
                                            <button type="button" class="btn btn-sm btn-light font-weight-bold dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Opciones
                                            </button>
                                            <div class="dropdown-menu">
                                                <a href="#" class="dropdown-item" @click.prevent="editar_popup_seleccionado(popup.ID)">Editar</a>
                                                <div class="dropdown-divider"></div>
                                                <a href="#" class="dropdown-item" @click.prevent="eliminar_popup(popup.ID)">Eliminar</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="col-12" v-if="popups.length > 0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <div class="ml-2 my-auto">Ver</div>
                                        <div class="mr-6 my-auto ml-3" style="width: 110px;">
                                            <select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model.number="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" title="Selecciona cantidad de registros por página">
                                            <option v-for="(item, index) in cantidades_registros" :key="'regs-'+index" :value="item">{{ item }} registros</option>
                                            </select>
                                        </div>
                                    <button @click="mover_pagina(1)" :disabled="pagina_actual == 1" class="btn btn-icon btn-sm btn-light mr-2 my-1" title="Primera página">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </button>

                                    <button @click="mover_pagina(pagina_actual - 1)" :disabled="pagina_actual == 1" class="btn btn-sm btn-light mr-2 my-1">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                    </button>

                                    <span class="text-muted ml-2 mr-2 mt-3">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>

                                    <button @click="mover_pagina(pagina_actual + 1)" :disabled="pagina_actual == total_de_paginas" class="btn btn-sm btn-light mr-2 my-1">
                                        Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </button>

                                    <button @click="mover_pagina(total_de_paginas)" :disabled="pagina_actual == total_de_paginas" class="btn btn-icon btn-sm btn-light mr-2 my-1" title="Última página">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal_popup" tabindex="-1" role="dialog" aria-labelledby="modal_popup_title" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
           <div class="modal-content">
               <div class="modal-header">
                   <h5 class="modal-title" id="modal_popup_title">
                       <i class="fas fa-bullhorn mr-2"></i>{{ es_nuevo ? 'Nueva Ventana' : 'Editar Ventana' }}
                   </h5>
                   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                       <span aria-hidden="true">&times;</span>
                   </button>
               </div>
               <div class="modal-body">
                   <form id="form_popup">
                       <div class="row">
                           <div class="col-md-8">
                               <div class="form-group">
                                   <label class="form-label font-weight-bold">Vista Asignada <span class="text-danger">*</span></label>
                                   <select v-model="id_vista" class="form-control form-control-solid form-control-lg">
                                       <option value="">Seleccione una vista</option>
                                       <option v-for="vista in vistas" :key="vista.ID" :value="vista.ID">
                                           {{ vista.PAGINA }} - ({{ vista.PERMALINK }})
                                       </option>
                                   </select>
                                   <span class="form-text text-muted">Página donde se mostrará esta ventana.</span>
                                   <div class="form-text text-info" v-if="vistas.length === 0">
                                       <i class="fas fa-info-circle"></i> No hay vistas disponibles. Verifica la conexión.
                                   </div>
                               </div>
                           </div>
                           <div class="col-md-4">
                               <div class="form-group">
                                   <label class="form-label font-weight-bold">Activar ventana</label>
                                   <div class="d-flex align-items-center mt-3">
                                       <span class="switch switch-sm switch-primary">
                                           <label>
                                               <input id="active" v-model="active" type="checkbox" :true-value="1" :false-value="0">
                                               <span></span>
                                           </label>
                                       </span>
                                       <span class="ml-3 text-muted" v-if="active == 1">Activo</span>
                                       <span class="ml-3 text-muted" v-else>Inactivo</span>
                                   </div>
                               </div>
                           </div>
                       </div>
                       <div class="separator separator-dashed my-5"></div>
                       <div class="row">
                           <div class="col-md-4">
                               <div class="form-group">
                                   <label class="form-label font-weight-bold">Imagen</label>

                                   <div class="image-input image-input-outline" id="imagen"
                                        :style="{ 'background-image': previsualizacion_imagen ? 'none' : 'url(assets/media/clever/no-image.png)' }">

                                       <div class="image-input-wrapper" id="image-wrapper"
                                            :style="{ 'background-image': previsualizacion_imagen ? `url(${previsualizacion_imagen})` : 'none' }"></div>

                                       <label @click="button_quitar_imagen = false"
                                           class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                           data-action="change" data-toggle="tooltip" title="Cambiar imagen">
                                           <i class="fa fa-pen icon-sm text-muted"></i>
                                           <input type="file" name="imagen" accept=".png, .jpg, .jpeg">
                                           <input type="hidden" name="imagen_remove">
                                       </label>

                                       <span @click="eliminar_nueva_imagen"
                                           class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                           data-action="cancel" data-toggle="tooltip" title="Cancelar">
                                           <i class="ki ki-bold-close icon-xs text-muted"></i>
                                       </span>

                                       <span @click="eliminar_nueva_imagen"
                                           class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                           data-action="remove" data-toggle="tooltip" title="Eliminar imagen">
                                           <i class="ki ki-bold-close icon-xs text-muted"></i>
                                       </span>
                                   </div>
                                   <span class="form-text text-muted">
                                       Recomendado: 500x300px. Formatos permitidos: JPG, PNG. Tamaño máximo: 5MB.
                                   </span>
                                   </div>
                           </div>
                           <div class="col-md-8">
                               <div class="form-group">
                                   <label class="form-label font-weight-bold">Título <span class="text-danger">*</span></label>
                                   <input v-model="titulo" class="form-control form-control-solid form-control-lg" type="text" maxlength="50" placeholder="Ingresa el título de la ventana">
                               </div>
                               <div class="form-group">
                                   <label class="form-label font-weight-bold">Subtítulo</label>
                                   <input v-model="subtitulo" class="form-control form-control-solid form-control-lg" type="text" maxlength="80" placeholder="Ingresa el subtítulo (opcional)">
                                   <span class="form-text text-muted">Máximo 80 caracteres</span>
                               </div>
                           </div>
                       </div>

                       <div class="form-group">
                           <label class="form-label font-weight-bold">Texto</label>
                           <textarea v-model="texto" class="form-control form-control-solid" id="textarea_descripcion" rows="3" maxlength="100" placeholder="Descripción de la ventana (opcional)"></textarea>
                           <span class="form-text text-muted">Máximo 100 caracteres</span>
                       </div>

                       <div class="form-group">
                           <label class="form-label font-weight-bold">Descripción larga</label>
                           <textarea v-model="descripcion_larga" class="form-control form-control-solid" id="textarea_descripcion_larga" rows="4" placeholder="Contenido principal o lista de puntos"></textarea>
                       </div>

                       <div class="form-group">
                           <label class="form-label font-weight-bold">Texto destacado</label>
                           <textarea v-model="texto_destacado" class="form-control form-control-solid" rows="3" maxlength="255" placeholder="Mensaje destacado o nota final"></textarea>
                           <span class="form-text text-muted">Máximo 255 caracteres</span>
                       </div>

                       <div class="separator separator-dashed my-5"></div>

                       <h5 class="font-weight-bold mb-4">Acción del Botón (Opcional)</h5>
                       <div class="row">
                           <div class="col-md-6">
                               <div class="form-group">
                                   <label class="form-label font-weight-bold">Texto en botón</label>
                                   <input v-model="texto_boton" class="form-control form-control-solid form-control-lg" type="text" maxlength="20" placeholder="Ej: Más información">
                                   <span class="form-text text-muted">Máximo 20 caracteres</span>
                               </div>
                           </div>
                           <div class="col-md-6">
                               <div class="form-group">
                                   <label class="form-label font-weight-bold">Link de botón</label>
                                   <input v-model="link_boton" class="form-control form-control-solid form-control-lg" type="text" maxlength="200" placeholder="https://ejemplo.com/pagina">
                                   <span class="form-text text-muted">URL completa donde redirige el botón</span>
                               </div>
                           </div>
                       </div>
                   </form>
               </div>
               <div class="modal-footer">
                   <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
                       <i class="fas fa-times mr-1"></i>Cancelar
                   </button>
                   <button type="button" class="btn btn-primary font-weight-bold" @click="guardar_popup()">
                       <i class="fas fa-save mr-1"></i>Guardar Cambios
                   </button>
               </div>
           </div>
       </div>
    </div>
</div>  