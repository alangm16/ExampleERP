<style>
    .table-container {
        max-height: 70vh;
        overflow-y: auto;
    }

    .checkbox-primary>.label::after {
        display: none !important;
    }

    #modal-insertar-editar-habitante .nav-tabs .nav-link {
        transition: all 0.3s ease;
    }

    #modal-insertar-editar-habitante .nav-tabs .nav-link:hover {
        color: #004ecc !important;
        border-bottom-color: #004ecc !important;
    }

    #modal-insertar-editar-habitante .nav-tabs .nav-link.active {
        color: #004ecc !important;
        font-weight: 700 !important;
        border-bottom: 3px solid #004ecc !important;
    }

    #modal-insertar-editar-habitante .nav-tabs .nav-link:not(.active) {
        color: #6c7293 !important;
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 15px;" v-cloak>
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <div class="d-flex align-items-center flex-wrap mr-2">
                <a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" title="Regresar">
                    <i class="far fa-caret-square-left"></i>
                </a>
                <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Gestionar habitantes</h6>
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
                <div v-if="vista_actual === 'habitantes'" class="d-flex align-items-center ml-2">
                    <div class="input-group input-group-sm d-flex align-items-center" style="width: 350px;">
                        <input type="text" v-model="texto_busqueda" @keyup.enter="aplicar_filtros()" placeholder="Ingresa un nombre, email, teléfono o RFC" class="form-control">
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
                                            <label>Tipo de relación</label>
                                            <select v-model="filtro_tipo_relacion" class="form-control form-control-sm">
                                                <option :value="null">Todos los tipos</option>
                                                <option value="PROPIETARIO">Propietario</option>
                                                <option value="ARRENDATARIO">Arrendatario</option>
                                                <option value="CONTACTO">Contacto</option>
                                                <option value="HABITANTE">Habitante</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Persona moral</label>
                                            <select v-model="filtro_persona_moral" class="form-control form-control-sm">
                                                <option :value="null">Todas</option>
                                                <option :value="1">Sí</option>
                                                <option :value="0">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Es principal</label>
                                            <select v-model="filtro_es_principal" class="form-control form-control-sm">
                                                <option :value="null">Todos</option>
                                                <option :value="1">Sí</option>
                                                <option :value="0">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Es responsable de pago</label>
                                            <select v-model="filtro_es_responsable_pago" class="form-control form-control-sm">
                                                <option :value="null">Todos</option>
                                                <option :value="1">Sí</option>
                                                <option :value="0">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Etiquetas</label>
                                            <select v-model="filtro_etiqueta" class="form-control form-control-sm">
                                                <option :value="null">Todas las etiquetas</option>
                                                <option v-for="e in etiquetas" :key="e.ID" :value="e.ID">{{e.NOMBRE}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Requiere factura</label>
                                            <select v-model="filtro_requiere_factura" class="form-control form-control-sm">
                                                <option :value="null">Todos</option>
                                                <option :value="1">Sí</option>
                                                <option :value="0">No</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Paseo</label>
                                            <select v-model="filtro_paseo" class="form-control form-control-sm">
                                                <option :value="null">Todos los paseos</option>
                                                <option v-for="p in paseos" :key="p" :value="p">{{p}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-4">
                                            <label>Tipo de predio</label>
                                            <select v-model="filtro_tipo_predio" class="form-control form-control-sm">
                                                <option :value="null">Todos los tipos</option>
                                                <option v-for="tp in tipos_predio" :key="tp.ID" :value="tp.NOMBRE">{{tp.NOMBRE}}</option>
                                            </select>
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
                <a v-if="vista_actual === 'habitantes'" @click="show_modal_insertar_habitante()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para agregar nuevo habitante" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;" tabindex="0">Agregar habitante</a>
                <a v-if="vista_actual === 'etiquetas'" @click="show_modal_insertar_etiqueta()" data-toggle="tooltip" data-placement="top" data-original-title="Clic para crear nueva etiqueta" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;" tabindex="0">Agregar etiqueta</a>
            </div>
        </div>
    </div>
    <main class="d-flex flex-column-fluid" v-cloak>
        <div class="container-fluid">
            <div class="card card-custom">
                <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                    <div class="card-toolbar">
                        <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                            <li class="nav-item mr-3">
                                <a class="nav-link" :class="{'active': vista_actual === 'habitantes'}" @click="cambiar_vista('habitantes')" style="cursor: pointer;">
                                    <span class="nav-icon">
                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Group.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <polygon points="0 0 24 0 24 24 0 24" />
                                                    <path d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                    <path d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z" fill="#000000" fill-rule="nonzero" />
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                    </span>
                                    <span class="nav-text font-size-lg">Habitantes</span>
                                </a>
                            </li>
                            <li class="nav-item mr-3">
                                <a class="nav-link" :class="{'active': vista_actual === 'etiquetas'}" @click="cambiar_vista('etiquetas')" style="cursor: pointer;">
                                    <span class="nav-icon">
                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Price1.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <polygon points="0 0 24 0 24 24 0 24" />
                                                    <path d="M3.52270623,14.028695 C2.82576459,13.3275941 2.82576459,12.19529 3.52270623,11.4941891 L11.6127629,3.54050571 C11.9489429,3.20999263 12.401513,3.0247814 12.8729533,3.0247814 L19.3274172,3.0247814 C20.3201611,3.0247814 21.124939,3.82955935 21.124939,4.82230326 L21.124939,11.2583059 C21.124939,11.7406659 20.9310733,12.2027862 20.5869271,12.5407722 L12.5103155,20.4728108 C12.1731575,20.8103442 11.7156477,21 11.2385688,21 C10.7614899,21 10.3039801,20.8103442 9.9668221,20.4728108 L3.52270623,14.028695 Z M16.9307214,9.01652093 C17.9234653,9.01652093 18.7282432,8.21174298 18.7282432,7.21899907 C18.7282432,6.22625516 17.9234653,5.42147721 16.9307214,5.42147721 C15.9379775,5.42147721 15.1331995,6.22625516 15.1331995,7.21899907 C15.1331995,8.21174298 15.9379775,9.01652093 16.9307214,9.01652093 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                    </span>
                                    <span class="nav-text font-size-lg">Etiquetas</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card-body table-responsive" v-if="vista_actual === 'habitantes'">
                    <table id="datatable-habitantes" class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 40px;"></th>
                                <th scope="col">ID</th>
                                <th scope="col">Nombre completo</th>
                                <th scope="col">Email</th>
                                <th scope="col">Celular</th>
                                <th scope="col">Teléfono</th>
                                <th scope="col">RFC</th>
                                <th scope="col">Es persona moral</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="h in habitantes">
                                <tr role="row" class="odd">
                                    <td>
                                        <a @click="toggle_fila_expandida(h.ID)" class="btn btn-sm btn-icon" style="cursor: pointer;">
                                            <i :class="filas_expandidas[h.ID] ? 'fas fa-chevron-down text-primary' : 'fas fa-chevron-right text-primary'"></i>
                                        </a>
                                    </td>
                                    <td>{{h.ID}}</td>
                                    <td>{{(h.NOMBRE || '') + ' ' + (h.APELLIDO_PATERNO || '') + ' ' + (h.APELLIDO_MATERNO || '') || '--'}}</td>
                                    <td>{{h.EMAIL || '--'}}</td>
                                    <td>{{h.CELULAR || '--'}}</td>
                                    <td>{{h.TELEFONO || '--'}}</td>
                                    <td>{{h.RFC || '--'}}</td>
                                    <td>
                                        <span v-if="h.ES_PERSONA_MORAL == 1" class="label label-light-success label-inline" style="display: inline-block;">Sí</span>
                                        <span v-else class="label label-light-danger label-inline" style="display: inline-block;">No</span>
                                    </td>
                                    <td>
                                        <div class="btn-group dropdown">
                                            <button type="button" :id="'options-dropdown-' + h.ID" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" tabindex="0">Opciones</button>
                                            <div :aria-labelledby="'options-dropdown-' + h.ID" class="dropdown-menu">
                                                <a class="dropdown-item" @click="show_modal_editar_habitante(h.ID)">Editar</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" @click="eliminar_habitante(h.ID)">Eliminar</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="filas_expandidas[h.ID]" class="bg-light">
                                    <td colspan="9">
                                        <div class="p-4">
                                            <h6 class="font-weight-bold mb-3">Domicilios</h6>
                                            <div v-if="h.DOMICILIOS && h.DOMICILIOS.length > 0">
                                                <div v-for="(domicilio, index) in h.DOMICILIOS" :key="index" class="mb-4 p-3 border rounded">
                                                    <h6 class="font-weight-bold mb-3">Domicilio {{index + 1}}</h6>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-2">
                                                                <strong>Paseo:</strong> {{domicilio.PASEO || '--'}}
                                                            </div>
                                                            <div class="mb-2">
                                                                <strong>Número de predio:</strong> {{domicilio.NUMERO_PREDIO || '--'}}
                                                            </div>
                                                            <div class="mb-2">
                                                                <strong>Tipo de predio:</strong> {{domicilio.TIPO_PREDIO_NOMBRE || '--'}}
                                                            </div>
                                                            <div class="mb-2">
                                                                <strong>Tipo de relación:</strong>
                                                                <span v-if="domicilio.TIPO_RELACION && domicilio.TIPO_RELACION.length > 0">
                                                                    <template v-for="(tipo, tipoIndex) in (Array.isArray(domicilio.TIPO_RELACION) ? domicilio.TIPO_RELACION : [domicilio.TIPO_RELACION])">
                                                                        <span :key="tipoIndex" class="label label-primary label-inline mr-1">
                                                                            {{tipo}}<span v-if="domicilio.ES_PRINCIPAL_POR_TIPO && (domicilio.ES_PRINCIPAL_POR_TIPO[tipo] === true || domicilio.ES_PRINCIPAL_POR_TIPO[tipo] == 1)"> (principal)</span>
                                                                        </span>
                                                                    </template>
                                                                </span>
                                                                <span v-else>--</span>
                                                            </div>
                                                            <div class="mb-2">
                                                                <strong>Es responsable de pago:</strong>
                                                                <span v-if="domicilio.ES_RESPONSABLE_PAGO == 1" class="label label-light-success label-inline ml-2">Sí</span>
                                                                <span v-else class="label label-light-danger label-inline ml-2">No</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-2">
                                                                <strong>Requiere factura:</strong>
                                                                <span v-if="domicilio.REQUIERE_FACTURA_DEFAULT == 1" class="label label-light-success label-inline ml-2">Sí</span>
                                                                <span v-else class="label label-light-danger label-inline ml-2">No</span>
                                                            </div>
                                                            <div class="mb-2">
                                                                <strong>Fecha inicio:</strong> {{domicilio.FECHA_INICIO || '--'}}
                                                            </div>
                                                            <div class="mb-2">
                                                                <strong>Fecha fin:</strong> {{domicilio.FECHA_FIN || '--'}}
                                                            </div>
                                                            <div class="mb-2" v-if="domicilio.OBSERVACIONES">
                                                                <strong>Observaciones:</strong>
                                                                <p class="mb-0 mt-1">{{domicilio.OBSERVACIONES}}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3" v-if="domicilio.ETIQUETAS && domicilio.ETIQUETAS.length > 0">
                                                        <div class="col-md-12">
                                                            <div class="mb-2">
                                                                <strong>Etiquetas:</strong>
                                                                <div class="mt-2">
                                                                    <div v-for="(etiqueta, etiqIndex) in domicilio.ETIQUETAS" :key="etiqIndex" class="mb-2 d-flex align-items-center">
                                                                        <span class="label label-inline mr-2" :style="'background-color: ' + (etiqueta.COLOR || '#000000') + '; color: #fff; padding: 4px 10px; border-radius: 3px; display: inline-block;'">
                                                                            {{etiqueta.NOMBRE || 'Etiqueta'}}
                                                                        </span>
                                                                        <span v-if="etiqueta.MOTIVO && etiqueta.MOTIVO.trim() !== ''" class="text-muted">
                                                                            <strong>Motivo:</strong> {{etiqueta.MOTIVO}}
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-3" v-else>
                                                        <div class="col-md-12">
                                                            <div class="mb-2">
                                                                <strong>Etiquetas:</strong>
                                                                <span class="text-muted ml-2">Sin etiquetas</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div v-else class="text-muted">
                                                No hay domicilios asociados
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
                <div class="card-body table-responsive" v-if="vista_actual === 'etiquetas'">
                    <table id="datatable-etiquetas" class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Descripción</th>
                                <th scope="col">Color</th>
                                <th scope="col">Es sistema</th>
                                <th scope="col">Es morosidad</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="e in etiquetas">
                                <tr role="row" class="odd">
                                    <td>{{e.ID}}</td>
                                    <td>{{e.NOMBRE}}</td>
                                    <td style="width: 600px; word-wrap: break-word;">{{e.DESCRIPCION || '--'}}</td>
                                    <td>
                                        <span class="label label-inline" :style="'background-color: ' + (e.COLOR_HEX || '#000000') + '; color: #fff; padding: 5px 10px; border-radius: 4px;'">{{e.COLOR_HEX || '--'}}</span>
                                    </td>
                                    <td>
                                        <span v-if="e.ES_SISTEMA == 1" class="label label-light-success label-inline">Sí</span>
                                        <span v-if="e.ES_SISTEMA == 0" class="label label-light-danger label-inline">No</span>
                                    </td>
                                    <td>
                                        <span v-if="e.ES_MOROSIDAD == 1" class="label label-light-success label-inline">Sí</span>
                                        <span v-if="e.ES_MOROSIDAD == 0" class="label label-light-danger label-inline">No</span>
                                    </td>
                                    <td>
                                        <div class="btn-group dropdown">
                                            <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle">Opciones</button>
                                            <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                <a class="dropdown-item" @click="show_modal_editar_etiqueta(e.ID)" tabindex="0">Editar</a>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" @click="eliminar_etiqueta(e.ID)" tabindex="0">Eliminar</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="modal-insertar-editar-habitante" data-backdrop="static" tabindex="-1" role="dialog" :aria-labelledby="operacion === 'insertar' ? 'modal-insertar-habitante-label' : 'modal-editar-habitante-label'" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document" style="max-width: 1200px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 v-if="operacion === 'insertar'" class="modal-title" id="modal-insertar-habitante-label">Nuevo habitante</h5>
                    <h5 v-if="operacion === 'editar'" class="modal-title" id="modal-editar-habitante-label">Editar habitante</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                    <div class="alert alert-primary mb-4" role="alert" style="background-color: #004ecc; color: #fff;">
                        <div class="alert-icon"><i class="flaticon-information" style="color: #fff;"></i></div>
                        <div class="alert-text" style="color: #fff;">
                            <strong>Importante:</strong> Los cambios realizados en este modal no se guardarán hasta que hagas clic en el botón "Guardar". Si eliminas un domicilio por error, puedes cancelar la operación cerrando el modal sin guardar los cambios.
                        </div>
                    </div>
                    <ul class="nav nav-tabs nav-tabs-line nav-tabs-line-2x" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tab-info-general" role="tab" style="color: #004ecc; font-weight: 600;">Información general</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-domicilios" role="tab" style="color: #6c7293; font-weight: 600;">Domicilios</a>
                        </li>
                    </ul>
                    <div class="tab-content mt-5">
                        <div class="tab-pane fade show active" id="tab-info-general" role="tabpanel">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="nombre_habitante">Nombre <span class="text-danger">*</span></label>
                                        <input id="nombre_habitante" v-model="obj_habitante.NOMBRE" type="text" placeholder="Escribe el nombre" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="apellido_paterno">Apellido paterno <span class="text-danger">*</span></label>
                                        <input id="apellido_paterno" v-model="obj_habitante.APELLIDO_PATERNO" type="text" placeholder="Escribe el apellido paterno" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="apellido_materno">Apellido materno <span class="text-danger">*</span></label>
                                        <input id="apellido_materno" v-model="obj_habitante.APELLIDO_MATERNO" type="text" placeholder="Escribe el apellido materno" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="telefono_habitante">Teléfono</label>
                                        <input id="telefono_habitante" v-model="obj_habitante.TELEFONO" type="text" placeholder="Escribe el teléfono" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="celular_habitante">Celular</label>
                                        <input id="celular_habitante" v-model="obj_habitante.CELULAR" type="text" placeholder="Escribe el celular" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="email_habitante">Email</label>
                                        <input id="email_habitante" v-model="obj_habitante.EMAIL" type="email" placeholder="Escribe el email" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="rfc_habitante">RFC</label>
                                        <input id="rfc_habitante" v-model="obj_habitante.RFC" type="text" placeholder="Escribe el RFC" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="form-group mb-0">
                                        <label class="checkbox checkbox-primary">
                                            <input id="persona_moral" type="checkbox" v-model="obj_habitante.ES_PERSONA_MORAL">
                                            <span class="mr-2"></span>
                                            ¿Es persona moral?
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="notas_habitante">Notas</label>
                                        <textarea id="notas_habitante" v-model="obj_habitante.NOTAS" placeholder="Escribe las notas" class="form-control" rows="4"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-domicilios" role="tabpanel">
                            <div v-if="obj_habitante.DOMICILIOS && obj_habitante.DOMICILIOS.length > 0">
                                <div v-for="(domicilio, index) in obj_habitante.DOMICILIOS" :key="index" :id="'domicilio-card-' + index" class="card mb-3">
                                    <div class="card-header" style="background-color: #f3f6f9; border-bottom: 2px solid #004ecc;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0" style="color: #004ecc; font-weight: 700; font-size: 1.2rem;">Domicilio {{index + 1}}</h5>
                                            <button type="button" @click="eliminar_domicilio(index)" class="btn btn-sm btn-light-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label :for="'paseo_domicilio_' + index">Paseo <span class="text-danger">*</span></label>
                                                    <select :id="'paseo_domicilio_' + index" v-model="domicilio.PASEO" @change="cambiar_paseo_domicilio(index)" class="form-control" required>
                                                        <option value="" disabled selected>Selecciona un paseo</option>
                                                        <option v-for="(paseo, pIndex) in paseos" :key="pIndex" :value="paseo">{{paseo}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label :for="'numero_predio_domicilio_' + index">Número de predio <span class="text-danger">*</span></label>
                                                    <select :id="'numero_predio_domicilio_' + index" v-model="domicilio.ID_PREDIO" class="form-control" required>
                                                        <option value="" disabled selected>Selecciona un número de predio</option>
                                                        <option v-for="predio in domicilio.PREDIOS_DISPONIBLES" :key="predio.ID" :value="predio.ID">{{predio.NUMERO_DE_PREDIO}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Tipo de relación <span class="text-danger">*</span></label>
                                                    <div class="d-flex flex-column">
                                                        <div class="d-flex align-items-center mb-2">
                                                            <label class="checkbox checkbox-primary mr-3 mb-0">
                                                                <input type="checkbox" :value="'PROPIETARIO'" v-model="domicilio.TIPO_RELACION" @change="inicializar_es_principal_por_tipo(index, 'PROPIETARIO', $event.target.checked)">
                                                                <span class="mr-2"></span>
                                                                PROPIETARIO
                                                            </label>
                                                            <label class="checkbox checkbox-primary mb-0" v-if="domicilio.TIPO_RELACION && domicilio.TIPO_RELACION.includes('PROPIETARIO')">
                                                                <input type="checkbox" :checked="domicilio.ES_PRINCIPAL_POR_TIPO && domicilio.ES_PRINCIPAL_POR_TIPO['PROPIETARIO'] === true" @change="cambiar_es_principal_por_tipo(index, 'PROPIETARIO', $event.target.checked)">
                                                                <span class="mr-2"></span>
                                                                Es principal
                                                            </label>
                                                        </div>
                                                        <div class="d-flex align-items-center mb-2">
                                                            <label class="checkbox checkbox-primary mr-3 mb-0">
                                                                <input type="checkbox" :value="'ARRENDATARIO'" v-model="domicilio.TIPO_RELACION" @change="inicializar_es_principal_por_tipo(index, 'ARRENDATARIO', $event.target.checked)">
                                                                <span class="mr-2"></span>
                                                                ARRENDATARIO
                                                            </label>
                                                            <label class="checkbox checkbox-primary mb-0" v-if="domicilio.TIPO_RELACION && domicilio.TIPO_RELACION.includes('ARRENDATARIO')">
                                                                <input type="checkbox" :checked="domicilio.ES_PRINCIPAL_POR_TIPO && domicilio.ES_PRINCIPAL_POR_TIPO['ARRENDATARIO'] === true" @change="cambiar_es_principal_por_tipo(index, 'ARRENDATARIO', $event.target.checked)">
                                                                <span class="mr-2"></span>
                                                                Es principal
                                                            </label>
                                                        </div>
                                                        <div class="d-flex align-items-center mb-2">
                                                            <label class="checkbox checkbox-primary mr-3 mb-0">
                                                                <input type="checkbox" :value="'CONTACTO'" v-model="domicilio.TIPO_RELACION" @change="inicializar_es_principal_por_tipo(index, 'CONTACTO', $event.target.checked)">
                                                                <span class="mr-2"></span>
                                                                CONTACTO
                                                            </label>
                                                            <label class="checkbox checkbox-primary mb-0" v-if="domicilio.TIPO_RELACION && domicilio.TIPO_RELACION.includes('CONTACTO')">
                                                                <input type="checkbox" :checked="domicilio.ES_PRINCIPAL_POR_TIPO && domicilio.ES_PRINCIPAL_POR_TIPO['CONTACTO'] === true" @change="cambiar_es_principal_por_tipo(index, 'CONTACTO', $event.target.checked)">
                                                                <span class="mr-2"></span>
                                                                Es principal
                                                            </label>
                                                        </div>
                                                        <div class="d-flex align-items-center mb-2">
                                                            <label class="checkbox checkbox-primary mr-3 mb-0">
                                                                <input type="checkbox" :value="'HABITANTE'" v-model="domicilio.TIPO_RELACION" @change="inicializar_es_principal_por_tipo(index, 'HABITANTE', $event.target.checked)">
                                                                <span class="mr-2"></span>
                                                                HABITANTE
                                                            </label>
                                                            <label class="checkbox checkbox-primary mb-0" v-if="domicilio.TIPO_RELACION && domicilio.TIPO_RELACION.includes('HABITANTE')">
                                                                <input type="checkbox" :checked="domicilio.ES_PRINCIPAL_POR_TIPO && domicilio.ES_PRINCIPAL_POR_TIPO['HABITANTE'] === true" @change="cambiar_es_principal_por_tipo(index, 'HABITANTE', $event.target.checked)">
                                                                <span class="mr-2"></span>
                                                                Es principal
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <small class="form-text text-muted">Selecciona uno o más tipos de relación</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Etiquetas</label>
                                                    <div class="d-flex flex-column">
                                                        <label v-for="etiqueta in etiquetas" :key="etiqueta.ID" class="checkbox checkbox-primary mb-2">
                                                            <input type="checkbox" :checked="etiqueta_seleccionada(index, etiqueta.ID)" @change="toggle_etiqueta_domicilio(index, etiqueta.ID, $event.target.checked)">
                                                            <span class="mr-2"></span>
                                                            <span class="label label-inline mx-2" :style="'background-color: ' + (etiqueta.COLOR_HEX || '#000000') + '; color: #fff; padding: 3px 8px; border-radius: 3px;'">{{etiqueta.NOMBRE}}</span>
                                                        </label>
                                                    </div>
                                                    <small class="form-text text-muted">Selecciona una o más etiquetas</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" v-if="domicilio.ETIQUETAS && domicilio.ETIQUETAS.length > 0">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Motivos de etiquetas</label>
                                                    <div v-for="(etiqueta_obj, etiq_index) in domicilio.ETIQUETAS" :key="etiqueta_obj.ID_ETIQUETA" class="mb-2">
                                                        <div class="d-flex align-items-center">
                                                            <span class="label label-inline mr-2" :style="'background-color: ' + (obtener_color_etiqueta(etiqueta_obj.ID_ETIQUETA) || '#000000') + '; color: #fff; padding: 3px 8px; border-radius: 3px; min-width: 120px;'">{{obtener_nombre_etiqueta(etiqueta_obj.ID_ETIQUETA)}}</span>
                                                            <input type="text" v-model="etiqueta_obj.MOTIVO" :placeholder="'Motivo para ' + obtener_nombre_etiqueta(etiqueta_obj.ID_ETIQUETA)" class="form-control form-control-sm" style="flex: 1;">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label :for="'fecha_inicio_domicilio_' + index">Fecha inicio</label>
                                                    <input :id="'fecha_inicio_domicilio_' + index" v-model="domicilio.FECHA_INICIO" type="date" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label :for="'fecha_fin_domicilio_' + index">Fecha fin</label>
                                                    <input :id="'fecha_fin_domicilio_' + index" v-model="domicilio.FECHA_FIN" type="date" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="checkbox checkbox-primary">
                                                        <input type="checkbox" v-model="domicilio.ES_RESPONSABLE_PAGO">
                                                        <span class="mr-2"></span>
                                                        ¿Es responsable de pago?
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="checkbox checkbox-primary">
                                                        <input type="checkbox" v-model="domicilio.REQUIERE_FACTURA_DEFAULT">
                                                        <span class="mr-2"></span>
                                                        ¿Requiere factura?
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label :for="'observaciones_domicilio_' + index">Observaciones</label>
                                                    <textarea :id="'observaciones_domicilio_' + index" v-model="domicilio.OBSERVACIONES" placeholder="Escribe las observaciones" class="form-control" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-muted text-center py-4">
                                No hay domicilios agregados. Haz clic en "Agregar domicilio" para añadir uno.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                    <button type="button" @click="agregar_domicilio()" class="btn btn-primary font-weight-bold">
                        <i class="fas fa-plus mr-2"></i>Agregar domicilio
                    </button>
                    <button v-if="operacion === 'insertar'" @click="guardar_habitante()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
                    <button v-if="operacion === 'editar'" @click="actualizar_habitante()" type="button" class="btn btn-primary font-weight-bold">Actualizar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-insertar-editar-etiqueta" data-backdrop="static" tabindex="-1" role="dialog" :aria-labelledby="operacion_etiqueta === 'insertar' ? 'modal-insertar-etiqueta-label' : 'modal-editar-etiqueta-label'" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 v-if="operacion_etiqueta === 'insertar'" class="modal-title" id="modal-insertar-etiqueta-label">Nueva etiqueta</h5>
                    <h5 v-if="operacion_etiqueta === 'editar'" class="modal-title" id="modal-editar-etiqueta-label">Editar etiqueta</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nombre_etiqueta">Nombre <span class="text-danger">*</span></label>
                        <input id="nombre_etiqueta" v-model="obj_etiqueta.NOMBRE" type="text" placeholder="Escribe el nombre de la etiqueta" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="descripcion_etiqueta">Descripción</label>
                        <textarea id="descripcion_etiqueta" v-model="obj_etiqueta.DESCRIPCION" placeholder="Escribe la descripción de la etiqueta" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="COLOR_HEX">Color hexadecimal</label>
                        <div class="input-group">
                            <input id="COLOR_HEX" v-model="obj_etiqueta.COLOR_HEX" type="text" placeholder="#000000" class="form-control">
                            <div class="input-group-append">
                                <input type="color" :value="obj_etiqueta.COLOR_HEX || '#000000'" @input="obj_etiqueta.COLOR_HEX = $event.target.value" class="form-control" style="width: 50px; height: 38px; padding: 2px;">
                            </div>
                        </div>
                        <small class="form-text text-muted">Ingresa un color hexadecimal o selecciona uno con el selector</small>
                    </div>
                    <div class="form-group">
                        <label class="checkbox checkbox-primary">
                            <input id="es_sistema" type="checkbox" v-model="obj_etiqueta.ES_SISTEMA">
                            <span class="mr-2"></span>
                            ¿Es sistema?
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="checkbox checkbox-primary">
                            <input id="es_morosidad" type="checkbox" v-model="obj_etiqueta.ES_MOROSIDAD">
                            <span class="mr-2"></span>
                            ¿Es morosidad?
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-dismiss="modal" class="btn btn-light-primary font-weight-bold">Cerrar</button>
                    <button v-if="operacion_etiqueta === 'insertar'" @click="guardar_etiqueta()" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
                    <button v-if="operacion_etiqueta === 'editar'" @click="actualizar_etiqueta()" type="button" class="btn btn-primary font-weight-bold">Actualizar</button>
                </div>
            </div>
        </div>
    </div>
</div>