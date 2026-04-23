<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Pedidos listos para enviar</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input type="text" v-model="busqueda" v-on:keyup.enter="ejecutar_busqueda()" placeholder="Buscar por folio o cliente" class="form-control">
                        <div class="input-group-append">
                            <a class="input-group-text" @click="ejecutar_busqueda()" style="cursor: pointer;">
                                <i class="fa fa-search"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <a class="btn btn-light-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" @click="ejecutar_busqueda()" style="cursor: pointer;">
                    Buscar
                </a>
            </div>
            <span class="text-dark-50 font-weight-bold ml-5">{{ total_de_resultados }} resultados</span>
        </div>
    </div>
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding:0; position:relative; top:5px;" v-cloak>
    <div class="d-flex flex-column-fluid">
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding:0.5em;">
                    <div class="card-body">
                        <div class="table-responsive d-none d-md-block">
                            <table class="table table-separate table-head-custom table-checkable">
                                <thead>
                                    <tr>
                                        <th>Folio</th>
                                        <th>Cliente</th>
                                        <th>Prioridad</th>
                                        <th>Fecha</th>
                                        <th>Número de cajas</th>
                                        <th>Peso en kilogramos</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="pedidos.length > 0">
                                        <tr v-for="p in pedidos" :key="p.id_web">
                                            <td><div class="font-weight-bold text-dark">{{ p.folio || p.id_pedido }}</div></td>
                                            <td><div class="font-weight-bold text">{{ p.cliente }}</div></td>
                                            <td>
                                                <span class="badge d-flex align-items-center px-2 py-1" :style="{
                                                    'background-color': p.prioridad === 'EXTREMA' ? '#AF08D8 !important' :
                                                                    p.prioridad === 'CRITICA' ? '#e23653' :
                                                                    p.prioridad === 'ALTA' ? '#f97a1f' : 
                                                                    p.prioridad === 'BAJA' ? '#17ad00' : '#48c721ff',
                                                    'color': p.prioridad === 'EXTREMA' ? '#FFFFFF !important' :
                                                            p.prioridad === 'CRITICA' ? '#ffffffff' :
                                                            p.prioridad === 'ALTA' ? '#ffffffff' : 
                                                            p.prioridad === 'BAJA' ? '#ffffffff' : '#ffffffff',
                                                    'border': p.prioridad === 'EXTREMA' ? '1px solid #8A06AB !important' :
                                                              p.prioridad === 'CRITICA' ? '1px solid #b21a3f !important' :
                                                              p.prioridad === 'ALTA' ? '1px solid #c45710 !important' :
                                                              p.prioridad === 'BAJA' ? '1px solid #0e7a00 !important' :
                                                              '1px solid #2f8b12 !important',
                                                    'border-radius': '5px',
                                                    'font-weight': '500',
                                                    'font-size': '0.9rem',
                                                    'display': 'inline-flex',
                                                    'justify-content': 'center',
                                                    'padding': '6px 10px'
                                                }">
                                                    <i class="flaticon-warning-sign mr-2" :style="{
                                                        'color': p.prioridad === 'EXTREMA' ? '#ffffffff' :
                                                                p.prioridad === 'CRITICA' ? '#ffffffff' :
                                                                p.prioridad === 'ALTA' ? '#ffffffff' : 
                                                                p.prioridad === 'BAJA' ? '#ffffffff' : '#ffffffff',
                                                        'font-size': '1rem',
                                                        'justify-content': 'center',
                                                    }"></i>
                                                    {{ p.prioridad || 'Por Enviar' }}
                                                </span>
                                            </td>
                                            <td><div class="font-weight-bold text">{{ p.fecha }}</div></td>
                                            <td><span class="font-weight-bold">{{ p.num_cajas }}</span></td>
                                            <td><span class="font-weight-bold">{{ p.peso_kg }}</span></td>
                                            <td>
                                                <div class="btn-group dropdown">
                                                    <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Opciones
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item" @click="ver_detalle_pedido(p.id_pedido)" style="cursor: pointer;">
                                                            Enviar
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                <h2 class="text-dark-50 my-5">No hay pedidos listos para enviar</h2>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-md-none">
                            <template v-if="pedidos.length > 0">
                                <div class="card mb-3" v-for="p in pedidos" :key="p.id_web" style="border-left: 4px solid #0048BC;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="font-weight-bold text-dark mb-1">{{ p.folio || p.id_pedido }}</h6>
                                                <p class="text-muted mb-0 small">{{ p.cliente }}</p>
                                            </div>
                                            <span class="badge d-flex align-items-center px-2 py-1" :style="{
                                                'background-color': p.prioridad === 'EXTREMA' ? '#AF08D8 !important' :
                                                                p.prioridad === 'CRITICA' ? '#e23653' :
                                                                p.prioridad === 'ALTA' ? '#f97a1f' : 
                                                                p.prioridad === 'BAJA' ? '#17ad00' : '#48c721ff',
                                                'color': p.prioridad === 'EXTREMA' ? '#FFFFFF !important' :
                                                        p.prioridad === 'CRITICA' ? '#ffffffff' :
                                                        p.prioridad === 'ALTA' ? '#ffffffff' : 
                                                        p.prioridad === 'BAJA' ? '#ffffffff' : '#ffffffff',
                                                'border': p.prioridad === 'EXTREMA' ? '1px solid #8A06AB !important' :
                                                          p.prioridad === 'CRITICA' ? '1px solid #b21a3f !important' :
                                                          p.prioridad === 'ALTA' ? '1px solid #c45710 !important' :
                                                          p.prioridad === 'BAJA' ? '1px solid #0e7a00 !important' :
                                                          '1px solid #2f8b12 !important',
                                                'border-radius': '5px',
                                                'font-weight': '500',
                                                'font-size': '0.75rem',
                                                'display': 'inline-flex',
                                                'justify-content': 'center',
                                                'padding': '4px 8px'
                                            }">
                                                <i class="flaticon-warning-sign mr-1" style="font-size: 0.75rem;"></i>
                                                {{ p.prioridad || 'Por Enviar' }}
                                            </span>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-6 mb-2">
                                                <small class="text-muted d-block">Fecha</small>
                                                <span class="font-weight-bold">{{ p.fecha }}</span>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <small class="text-muted d-block">Cajas</small>
                                                <span class="font-weight-bold">{{ p.num_cajas }}</span>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <small class="text-muted d-block">Peso</small>
                                                <span class="font-weight-bold">{{ p.peso_kg }} kg</span>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <button type="button" class="btn btn-primary btn-sm w-100 font-weight-bold" @click="ver_detalle_pedido(p.id_pedido)" style="cursor: pointer;">
                                                <i class="fas fa-shipping-fast mr-2"></i>Enviar pedido
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template v-else>
                                <div class="text-center py-5">
                                    <h2 class="text-dark-50">No hay pedidos listos para enviar</h2>
                                </div>
                            </template>
                        </div>

                        <div class="col-12" v-if="pedidos.length > 0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                                <div class="d-flex flex-wrap py-2 mr-3">
                                    <div class="ml-2 my-auto">Ver</div>
                                    <div class="mr-6 my-auto ml-3" style="width:110px;">
                                        <select @change="cambiar_cantidad_registros"
                                        class="form-control form-control-sm form-control-solid"
                                        v-model="cantidad_registros_elegida">
                                            <option v-for="(item, index) in cantidades_registros" :key="index" :value="item">{{ item }} registros</option>
                                        </select>
                                    </div>
                                    <a @click="mover_pagina(1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==1)?'opacity:0.5;pointer-events:none;':''">
                                        <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(pagina_actual-1)" :class="(pagina_actual==1)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==1)?'opacity:0.5;pointer-events:none;':''">
                                        <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                                    </a>
                                    <span class="text-muted ml-20 mr-20 mt-3">Página {{ pagina_actual }} de {{ total_de_paginas }}</span>
                                    <a @click="mover_pagina(pagina_actual+1)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==total_de_paginas)?'opacity:0.5;pointer-events:none;':''">
                                        Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                                    </a>
                                    <a @click="mover_pagina(total_de_paginas)" :class="(pagina_actual==total_de_paginas)?'disabled':''" class="btn btn-icon btn-sm btn-light mr-2 my-1" style="cursor: pointer;" :style="(pagina_actual==total_de_paginas)?'opacity:0.5;pointer-events:none;':''">
                                        <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="vue-modal-enviar" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-enviar-title" aria-modal="true" v-cloak>
    <div class="modal-dialog modal-lg" role="document" style="max-width: 800px;">
        <div class="modal-content" style="max-height: 90vh; display: flex; flex-direction: column;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0047bc 0%, #0066ff 100%); border-bottom: 3px solid #003a9e;">
                <h5 class="modal-title text-white font-weight-bold" id="modal-enviar-title">
                    <i class="fas fa-shipping-fast mr-2"></i>Enviar pedido: {{ pedido.folio || '—' }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar modal" @click="cerrar" style="opacity: 1; text-shadow: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body" style="flex: 1; overflow-y: auto; max-height: calc(90vh - 120px); padding: 1.5rem;">
                <div class="row mb-3">
                    <div class="col-md-6 col-12 mb-3">
                        <div class="mb-2">
                            <small class="text-muted d-block">Cliente</small>
                            <p class="mb-0 font-weight-bold">{{ pedido.cliente || '—' }}</p>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted d-block">Fecha del pedido</small>
                            <p class="mb-0 font-weight-bold">{{ pedido.fecha || '—' }}</p>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted d-block">Transporte</small>
                            <p class="mb-0 font-weight-bold">{{ envio_detalle.transporte || '—' }}</p>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted d-block">Entrega • Flete • Seguro</small>
                            <p class="mb-0">
                                <span class="font-weight-bold">{{ envio_detalle.tipo_entrega || '—' }}</span> •
                                <span class="font-weight-bold">{{ envio_detalle.flete || '—' }}</span> •
                                <span class="font-weight-bold">
                                    <span v-if="envio_detalle.c_seguro === 1">Sí</span>
                                    <span v-else>No</span>
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-12 mb-3">
                        <div class="alert alert-primary d-flex align-items-center mb-0" style="border-left: 4px solid #0048BC;">
                            <i class="fas fa-boxes mr-2" style="font-size: 1.5rem;"></i>
                            <div>
                                <div class="mb-1">
                                    <strong>{{ totales.paquetes }}</strong> paquetes
                                    (<strong>{{ totales.num_cajas }}</strong> cajas +
                                    <strong>{{ totales.atados }}</strong> atados)
                                </div>
                                <div>
                                    <strong>{{ totales.peso_kg }}</strong> kg
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-3 mb-4">
                    <h6 class="text-primary mb-3"><i class="fas fa-info-circle mr-2"></i>Información del pedido</h6>
                    <div class="row">
                        <div class="col-md-6 col-12 mb-3">
                            <p class="mb-2"><b>Dirección:</b></p>
                            <div class="bg-light p-3 rounded border">
                                <p class="text-dark mb-0" style="white-space: pre-wrap;">{{ pedido.direccion || '—' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <p class="mb-2"><b>Importe:</b></p>
                            <div class="bg-light p-3 rounded border">
                                <p class="text-dark mb-0 font-weight-bold">${{ pedido.precio ? pedido.precio.toFixed(2) : '0.00' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-12 mb-3">
                            <p class="mb-2"><b>RFC:</b></p>
                            <div class="bg-light p-3 rounded border">
                                <p class="text-dark mb-0">{{ pedido.rfc || 'el dato no existe' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-12 mb-3">
                            <p class="mb-2"><b>Telefono:</b></p>
                            <div class="bg-light p-3 rounded border">
                                <p class="text-dark mb-0">{{ pedido.telefono || 'el dato no existe' }}</p>
                            </div>
                            <p class="mb-2 mt-3"><b>Telefono 2:</b></p>
                            <div class="bg-light p-3 rounded border">
                                <p class="text-dark mb-0">{{ pedido.telefono_2 || 'el dato no existe' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-3 mb-4" v-if="pedido.descripcion && pedido.descripcion.trim() !== ''">
                    <h6 class="text-primary mb-3"><i class="flaticon2-notepad mr-2"></i>Descripción</h6>
                    <div class="bg-light p-3 rounded border">
                        <p class="text-dark mb-0" style="white-space: pre-wrap;">{{ pedido.descripcion }}</p>
                    </div>
                </div>

                <div class="border-top pt-3 mb-4" v-if="pedido.nota && pedido.nota.trim() !== ''">
                    <h6 class="text-primary mb-3"><i class="fas fa-sticky-note mr-2"></i>Nota del empacador</h6>
                    <div class="bg-light p-3 rounded border">
                        <p class="text-dark mb-0" style="white-space: pre-wrap;">{{ pedido.nota }}</p>
                    </div>
                </div>


                <div class="border-top pt-3 mb-3">
                    <h6 class="text-primary mb-3"><i class="fas fa-truck mr-2"></i>Detalles del envío</h6>
                    <div class="row">
                        <div class="col-md-6 col-12 mb-3">
                            <label class="form-label d-flex align-items-center justify-content-between mb-2">
                                <span class="font-weight-bold">Paquetería <span class="text-danger">*</span></span>
                                <small class="text-muted" v-if="buscando_paqueterias">Buscando...</small>
                            </label>

                            <div class="position-relative">
                                <input type="text" id="carrier" class="form-control input-mobile" v-model.trim="envio.carrier_texto" :class="{'is-invalid': errores.carrier}" maxlength="255" autocomplete="off" aria-required="true" placeholder="Teclea para buscar paquetería..." @input="on_input_carrier" @focus="on_focus_carrier" @keydown.down.prevent="mover_cursor_paqueterias(1)" @keydown.up.prevent="mover_cursor_paqueterias(-1)" @keydown.enter.prevent="seleccionar_cursor_paqueterias" @blur="on_blur_carrier">

                                <div v-if="mostrar_sugerencias_paqueterias" class="dropdown-menu show w-100 shadow-sm" style="max-height: 260px; overflow-y: auto; z-index: 2000;" >
                                    <button type="button" class="dropdown-item d-flex align-items-center justify-content-between dropdown-item-mobile" :class="{ active: idx === cursor_paqueterias }" v-for="(p, idx) in paqueterias_sugeridas" :key="p.id_paqueteria" @mousedown.prevent="seleccionar_paqueteria(p)">
                                        <span class="text-truncate pr-2" style="max-width: 85%;">
                                            {{ p.paqueteria }}
                                        </span>
                                        <span v-if="p.predeterminado === 'S'" class="badge badge-light-primary">Predeterminada</span>
                                    </button>

                                    <div class="dropdown-item text-muted dropdown-item-mobile" v-if="!buscando_paqueterias && envio.carrier_texto && envio.carrier_texto.length >= 2 && !paqueterias_sugeridas.length">
                                        Sin coincidencias.
                                    </div>

                                    <div class="dropdown-item text-muted dropdown-item-mobile" v-if="!buscando_paqueterias && (!envio.carrier_texto || envio.carrier_texto.length < 2)">
                                        Teclea al menos 2 caracteres...
                                    </div>
                                </div>
                            </div>

                            <small class="form-text text-muted" v-if="!errores.carrier">
                                Selecciona la paquetería que realizará el envío.
                            </small>
                            <div v-if="errores.carrier" class="invalid-feedback d-block">
                                Debes seleccionar una paquetería válida del listado.
                            </div>

                            <small class="text-muted d-block mt-1" v-if="envio.id_paqueteria">
                                Seleccionada: ID {{ envio.id_paqueteria }}
                            </small>
                        </div>

                        <div class="col-md-6 col-12 mb-3">
                            <label class="form-label font-weight-bold mb-2">Código de rastreo</label>
                            <input type="text" class="form-control input-mobile" v-model.trim="envio.guia" placeholder="Ej: 1234567890 (opcional)" aria-describedby="guia_help">
                            <small id="guia_help" class="form-text text-muted">Ingresa el código de rastreo si está disponible (opcional)</small>
                        </div>

                        <div class="col-md-12 col-12 mb-3">
                            <label class="form-label font-weight-bold mb-2">Fecha de envío <span class="text-danger">*</span></label>
                            <div class="input-group date" id="kt_fecha_completa_picker" data-target-input="nearest">
                                <input type="text" id="fecha_completa" v-model="envio.fecha_estimada" class="form-control datetimepicker-input input-mobile" data-target="#kt_fecha_completa_picker" placeholder="dd/mm/yyyy" :class="{'is-invalid': errores.fecha}" aria-required="true" aria-describedby="fecha_help" style="background-color: #fff; cursor: pointer;">
                                <div class="input-group-append input-group-append-mobile" data-target="#kt_fecha_completa_picker" data-toggle="datetimepicker" style="cursor: pointer;">
                                    <span class="input-group-text"><i class="la la-calendar" style="color: #000;"></i></span>
                                </div>
                            </div>
                            <small id="fecha_help" class="form-text text-muted" v-if="!errores.fecha">Haz clic en el calendario para seleccionar la fecha</small>
                            <div v-if="errores.fecha" class="invalid-feedback d-block">Debes seleccionar una fecha válida</div>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-3">
                    <h6 class="text-primary mb-3">
                        <i class="fas fa-camera mr-2"></i>Fotos del empaque
                        <span v-if="pedido_fotos && pedido_fotos.length > 0" class="badge badge-primary ml-2">{{ pedido_fotos.length }}</span>
                    </h6>
                    <div class="row" v-if="pedido_fotos && pedido_fotos.length">
                        <div class="col-md-4 col-sm-6 col-6 mb-3" v-for="(f, idx) in pedido_fotos" :key="(f.id || f.filename || f.url || f.abs_url || ('idx-'+idx)) + '-' + (pedido.id_pedido || 'x')">
                            <div style="position: relative; display: inline-block; width: 100%; max-width: 200px;">
                                <img :src="foto_src(f)" :alt="f.filename || ('Foto ' + (idx + 1))" class="img-thumbnail" style="width: 100%; border-radius: 8px; cursor: pointer; min-height: 120px; object-fit: cover;" @error="on_img_error" @click="ver_foto(f)" loading="lazy">
                                <div style="position: absolute; bottom: 10px; left: 10px; background: rgba(0,0,0,0.6); color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold;">
                                    {{ idx + 1 }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else class="alert alert-info d-flex align-items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        <div>No hay fotos registradas para este pedido</div>
                    </div>
                </div>
                <div class="border-top pt-3">
                    <h6 class="text-primary mb-3">
                        <i class="fas fa-camera mr-2"></i>Fotos del envío

                        <!-- Contador: nuevas y total (si aplica) -->
                        <span v-if="(fotos_local && fotos_local.length > 0) || (pedido_fotos && pedido_fotos.length > 0)"
                            class="badge badge-primary ml-2">
                            <span v-if="fotos_local && fotos_local.length > 0">{{ fotos_local.length }}</span>
                        </span>
                    </h6>

                    <div class="seccion-camara">
                        <div class="text-center mb-3">
                            <button type="button" class="btn btn-primary btn-sm mr-2 mb-2 btn-mobile"
                                    @click="abrir_camara"
                                    aria-label="Abrir cámara para tomar foto del envío">
                                <i class="fas fa-camera mr-1"></i> Tomar foto
                            </button>

                            <button type="button"
                                    v-if="fotos_local && fotos_local.length > 0"
                                    class="btn btn-light-primary btn-sm mb-2 btn-mobile"
                                    @click="ver_galeria_completa_local"
                                    aria-label="Ver todas las fotos nuevas en tamaño completo">
                                <i class="fas fa-images mr-1"></i> Ver galería
                            </button>
                        </div>
                    </div>

                    <!-- Thumbnails de fotos nuevas (locales) -->
                    <div v-if="fotos_local && fotos_local.length > 0" class="row mt-3">
                        <div class="col-md-4 col-sm-6 col-6 mb-3"
                            v-for="(src, idx) in fotos_local"
                            :key="'foto_local_' + idx">

                            <div style="position: relative; display: inline-block; width: 100%; max-width: 200px;">
                                <img :src="src"
                                    :alt="'Foto del envío ' + (idx + 1)"
                                    class="img-thumbnail"
                                    style="width: 100%; border-radius: 8px; cursor: pointer; min-height: 120px; object-fit: cover;"
                                    @click="ver_foto_local(idx)"
                                    loading="lazy">

                                <button type="button"
                                        class="btn btn-danger btn-sm"
                                        @click.stop="eliminar_foto_local(idx)"
                                        style="position: absolute; top: 10px; right: 10px;"
                                        :aria-label="'Eliminar foto ' + (idx + 1)">
                                    <i class="fas fa-trash mr-1"></i>Eliminar
                                </button>

                                <div style="position: absolute; bottom: 10px; left: 10px; background: rgba(0,0,0,0.6); color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold;">
                                    {{ idx + 1 }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mensaje obligatorio si NO hay fotos nuevas -->
                    <div v-else class="alert alert-warning mt-3 mb-0">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Debes tomar al menos una foto del envío. Es obligatorio que todas las cajas a enviar estén fotografiadas en su totalidad.
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top" style="position: sticky; bottom: 0; background: white; z-index: 10; border-top: 1px solid #ddd; padding: 1rem 1.5rem;">
                <button type="button" class="btn btn-light-primary font-weight-bold btn-footer-mobile" @click="cerrar" aria-label="Cerrar modal sin guardar">
                    Cerrar
                </button>
                <button type="button" class="btn btn-primary font-weight-bold btn-footer-mobile" @click="confirmar_envio" :disabled="cargando" aria-label="Confirmar envío del pedido">
                    <span v-if="cargando">
                        <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        Procesando...
                    </span>
                    <span v-else>
                        <i class="fas fa-paper-plane mr-2"></i> Confirmar envío
                    </span>
                </button>
            </div>

        </div>
    </div>
</div>

<!-- OVERLAY CÁMARA (envío) -->
<div id="overlay-camara-enviar" v-cloak>
    <div v-if="overlay_activo" class="ccam-overlay" role="dialog" aria-labelledby="overlay-camara-enviar-title" aria-modal="true">
        <div class="ccam-toolbar">
            <button type="button" class="btn btn-danger btn-sm font-weight-bold btn-camara-mobile" @click="cerrar_overlay" aria-label="Cerrar cámara">
                <i class="fas fa-times mr-1" aria-hidden="true"></i> Cerrar
            </button>
            <div class="flex-1"></div>

            <div class="d-flex align-items-center mr-3">
                <span v-if="!stream" class="text-dark mr-3">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span class="ml-2">Iniciando cámara...</span>
                </span>
            </div>

            <button type="button" class="btn btn-light btn-sm font-weight-bold mr-2 btn-camara-mobile" @click="cambiar_camara" :disabled="!stream" aria-label="Cambiar entre cámara frontal y trasera">
                <i class="fas fa-sync mr-1" aria-hidden="true"></i> Cambiar cámara
            </button>

            <button type="button" class="btn btn-primary btn-sm font-weight-bold btn-camara-mobile" @click="tomar_foto" :disabled="!stream" aria-label="Capturar foto">
                <i class="fas fa-camera-retro mr-1" aria-hidden="true"></i> Tomar foto
            </button>
        </div>

        <div class="ccam-video-wrap">
            <div v-if="!stream" class="ccam-loading">
                <div class="text-center text-white">
                    <i class="fas fa-camera fa-3x mb-3"></i>
                    <p class="font-size-lg">Preparando cámara...</p>
                </div>
            </div>

            <video ref="video" autoplay playsinline muted aria-label="Vista previa de la cámara"></video>
            <canvas ref="canvas" style="display:none;" aria-hidden="true"></canvas>

            <div v-if="stream" class="ccam-guide">
                <div class="ccam-guide-line"></div>
                <div class="ccam-guide-text">Alinea las cajas dentro del marco</div>
            </div>
        </div>
    </div>
</div>

<style>
    @media (max-width: 768px) {
        #vue-search .subheader-separator {
            display: none;
        }
        #vue-search h6 {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        #vue-search .d-flex.align-items-center {
            width: 100%;
            margin-left: 0 !important;
        }
        #vue-search .ml-5 {
            margin-left: 0 !important;
        }
        #vue-search span.text-dark-50 {
            width: 100%;
            margin-left: 0 !important;
            margin-top: 0.5rem;
        }

        #vue-modal-enviar .modal-dialog {
            margin: 0;
            max-width: 100%;
            height: 100vh;
            display: flex;
            align-items: stretch;
        }
        #vue-modal-enviar .modal-content {
            max-height: 100vh;
            height: 100vh;
            border-radius: 0;
            margin: 0;
        }
        #vue-modal-enviar .modal-header {
            padding: 0.75rem 1rem;
            flex-shrink: 0;
        }
        #vue-modal-enviar .modal-body {
            max-height: calc(100vh - 140px);
            padding: 0.75rem;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        #vue-modal-enviar .modal-footer {
            padding: 0.75rem;
            flex-shrink: 0;
            flex-wrap: wrap;
        }
        #vue-modal-enviar .input-mobile {
            font-size: 16px;
            min-height: 44px;
        }
        #vue-modal-enviar .input-group-append-mobile .input-group-text {
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #vue-modal-enviar .dropdown-item-mobile {
            min-height: 44px;
            padding: 0.75rem 1rem;
        }
        #vue-modal-enviar .col-6,
        #vue-modal-enviar .col-12 {
            margin-bottom: 1rem;
        }
        #vue-modal-enviar .btn-mobile {
            min-height: 44px;
            min-width: 120px;
            font-size: 0.95rem;
        }
        #vue-modal-enviar .btn-footer-mobile {
            min-height: 44px;
            font-size: 0.95rem;
            width: 100%;
            margin-bottom: 0.5rem;
        }
        #vue-modal-enviar .dropdown-menu {
            max-height: 200px;
        }
        #vue-modal-enviar .img-thumbnail {
            min-height: 100px;
        }

        #vue-content .col-12 .d-flex.justify-content-between {
            float: none !important;
        }
        #vue-content .col-12 .d-flex.flex-wrap {
            width: 100%;
            justify-content: center;
        }
        #vue-content .col-12 .d-flex.flex-wrap > div:first-child {
            width: 100%;
            justify-content: center;
            margin-bottom: 1rem;
        }
    }

    @media (min-width: 769px) {
        #vue-modal-enviar .btn-footer-mobile {
            width: auto;
            margin-bottom: 0;
        }
    }

    @media (max-width: 576px) {
        #vue-content .card-body {
            padding: 0.5rem;
        }
        #vue-content .table-responsive {
            font-size: 0.875rem;
        }
    }

    .ccam-overlay{
        position: fixed; inset: 0; z-index: 1085;
        background: rgba(0,0,0,0.95); display: flex; flex-direction: column;
    }
    .ccam-toolbar{
        display:flex; align-items:center; padding:1rem 1.25rem; background: rgba(255,255,255,0.95);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1); flex-shrink: 0;
    }
    .ccam-toolbar .flex-1{ flex:1; }
    .ccam-toolbar .btn {
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
    }
    .ccam-video-wrap{
        flex:1; display:flex; align-items:center; justify-content:center; padding:0.5rem;
        position: relative; overflow: hidden;
    }
    .ccam-video-wrap video{
        width: 100%; max-width: 980px; max-height: calc(100vh - 120px);
        border-radius: 8px; background:#000; box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        object-fit: contain;
    }
    .ccam-loading{
        position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;
        background: rgba(0,0,0,0.7); border-radius: 8px;
    }
    .ccam-guide{
        position: absolute; inset: 0.5rem; pointer-events: none;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
    }
    .ccam-guide-line{
        width: 90%; max-width: 800px; height: 2px;
        background: rgba(255,255,255,0.6); border-radius: 1px;
        box-shadow: 0 0 10px rgba(255,255,255,0.3);
    }
    .ccam-guide-text{
        margin-top: 1rem; color: white; font-size: 0.85rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        background: rgba(0,0,0,0.4); padding: 0.5rem 1rem; border-radius: 20px;
        text-align: center;
    }
    .seccion-camara {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-top: 15px;
    }

    @media (max-width: 768px) {
        .ccam-toolbar {
            padding: 0.75rem;
            flex-wrap: wrap;
        }
        .ccam-toolbar .btn-camara-mobile {
            min-height: 44px;
            font-size: 0.85rem;
            padding: 0.5rem 0.9rem;
            margin: 0.25rem;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .ccam-toolbar .btn-camara-mobile i {
            margin-right: 0.4rem !important;
        }
        .ccam-toolbar .btn-camara-mobile span {
            display: inline;
        }
        .ccam-toolbar .d-flex.align-items-center {
            margin-right: 0.5rem !important;
        }
        .ccam-toolbar .d-flex.align-items-center span {
            font-size: 0.85rem;
        }
        .ccam-toolbar .d-flex.align-items-center .ml-2 {
            display: inline;
        }
        .ccam-video-wrap {
            padding: 0.25rem;
        }
        .ccam-video-wrap video {
            max-height: calc(100vh - 120px);
            border-radius: 4px;
        }
        .ccam-guide-text {
            font-size: 0.75rem;
            padding: 0.4rem 0.8rem;
        }
    }
</style>
