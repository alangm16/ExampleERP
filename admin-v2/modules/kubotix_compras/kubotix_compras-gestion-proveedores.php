<!-- Subheader -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Proveedores</h6>
            <div class="subheader-separator subheader-separator-ver bg-gray-200 mx-4"></div>
            <div class="d-flex align-items-center">
                <div class="ml-5" style="width: 245px;">
                    <div class="input-group input-group-sm input-group-solid">
                        <input id="busqueda" v-on:keyup.enter="buscar()" v-model="busqueda" type="text"
                            placeholder="Busca por clave, nombre o titular" class="form-control" data-toggle="tooltip"
                            data-placement="top"
                            data-original-title="Ingrese el nombre del proveedor o titular a buscar">
                    </div>
                </div>

                <div class="mx-2" style="width: 180px;">
                    <!--<label class="my-4 font-weight-bold">Banco: </label>-->

                    <select data-var-name="filtroBanco" id="filtroBanco"
                        class="ml-2 form-control form-control-sm form-control-solid h-25" data-toggle="tooltip"
                        data-placement="top" data-original-title="Seleccione un banco para filtrar los resultados"
                        v-select2-appsearch>
                        <option value="" selected>Filtro por banco</option>
                        <option v-for="b in bancos">{{ b.BANCO }}</option>
                    </select>


                </div>
                <div v-if="FEATURE_LIBROTFS" class="mx-2" style="width: 180px;">
                    <select data-var-name="filtroEstado" id="filtroEstado"
                        class="ml-2 form-control form-control-sm form-control-solid h-25" data-toggle="tooltip"
                        data-placement="top" data-original-title="Seleccione un estado para filtrar los resultados"
                        v-select2-appsearch>
                        <option value="" selected>Entidad federativa</option>
                        <option v-for="e in estados" :key="e.CLAVE" v-bind:value="e.CLAVE">{{ e.NOMBRE_ESTADO }}
                        </option>
                    </select>
                </div>
                <a class="btn btn-light-primary btn-sm btn-hover-bg-default mx-3 font-weight-bold" @click="buscar()"
                    data-toggle="tooltip" data-placement="top"
                    data-original-title="Filtra los resultados con los parámetros seleccionados"> Buscar </a>
                <a @click="limpiar_filtros()"
                    class="btn mr-3 btn-light-primary btn-sm font-weight-bold btn-hover-bg-default"
                    data-toggle="tooltip" data-placement="top" title="Limpiar todos los filtros">
                    <i class="fas fa-times"></i> Limpiar
                </a>
                <span v-if="total_de_resultados" id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    {{total_de_resultados}} resultados
                </span>
                <span v-else id="kt_subheader_total" class="text-dark-50 font-weight-bold">
                    Sin resultados
                </span>
            </div>
        </div>
        <!-- End of Info -->
        <!-- Start of Toolbar -->
        <div class="d-flex align-items-center">
            <button @click="show_modal_insertar()"
                class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip"
                data-placement="top" data-original-title="Agrega un nuevo proveedor al sistema"> Agregar proveedor
            </button>
        </div>
    </div>
</div>

<!-- Content -->
<div id="vue-content" class="content flex-column-fluid py-2">
    <div class="container-fluid">
        <div class="card card-custom card-body">
            <div class="table-responsive">
                <!-- Start of Table Content -->
                <table class="table table-head-custom">
                    <thead>
                        <tr>
                            <th>Clave</th>
                            <th>Nombre</th>
                            <th style="width: 20%;">Razón Social</th>
                            <th>Contacto</th>
                            <th>Información Bancaria</th>
                            <th v-if="FEATURE_LIBROTFS">Detalles</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-if="proveedores.length > 0">
                            <tr v-for="p in proveedores" :key="p.ID" role="row" class="odd">
                                <td>{{ p.CLAVE }}</td>
                                <td>
                                    <p class="my-0">{{ p.NOMBRE }}</p>

                                </td>

                                <td v-if="!p.RAZON_SOCIAL && !p.RFC && !p.DIRECCION">
                                    <p class="my-0">Por definir</p>
                                </td>
                                <td v-else>
                                    <p v-if="p.RAZON_SOCIAL" class="my-0">{{p.RAZON_SOCIAL }}</p>
                                    <p v-if="p.RFC" class="my-0 text-muted font-weight-bold">RFC:{{p.RFC }}</p>
                                </td>
                                <td class="text-nowrap">
                                    <p class="my-0">Titular: {{ p.TITULAR }}</p>
                                    <p v-if="p.TELEFONO_1" class="my-0 text-muted font-weight-bold">Teléfono 1:
                                        {{p.TELEFONO_1 }}</p>
                                    <p v-if="p.TELEFONO_2" class="my-0 text-muted font-weight-bold my-0">Teléfono 2: {{
                                        p.TELEFONO_2 }}</p>
                                    <p v-if="p.EMAIL" class="my-0 text-muted font-weight-bold">Email: {{p.EMAIL }}</p>
                                </td>

                                <td v-if="!p.BANCO && !p.NO_CUENTA && !p.CLABE_INTERBANCARIA">
                                    <p class="my-0">Por definir</p>
                                </td>

                                <td v-else class="text-nowrap pb-3">
                                    <p v-if="p.BANCO" class="my-0">Banco: {{p.BANCO }}</p>
                                    <p v-if="p.NO_CUENTA" class="my-0 text-muted font-weight-bold">No. Cuenta:
                                        {{p.NO_CUENTA }}</p>
                                    <p v-if="p.CLABE_INTERBANCARIA" class="my-0 text-muted font-weight-bold">CLABE:
                                        {{p.CLABE_INTERBANCARIA }}</p>
                                </td>
                                <td v-if="FEATURE_LIBROTFS">
                                    <p class="my-0">Entidad federativa: {{ p.NOMBRE_ESTADO || 'Por definir' }}</p>
                                    <p class="my-0">Descuento Base: {{ p.DESCUENTO_BASE !== null ? p.DESCUENTO_BASE + '%' : 'Por definir' }}</p>
                                    <p class="my-0 text-muted font-weight-bold">Días de consignación: {{
                                        p.DIAS_CONSIGNACION !== null ? p.DIAS_CONSIGNACION : 'Por definir' }}</p>
                                </td>
                                <td>
                                    <div class="btn-group dropdown ">
                                        <button type="button"
                                            class="btn btn-sm btn-default btn-text-primary btn-hover-primary dropdown-toggle"
                                            data-toggle="dropdown">
                                            Opciones
                                        </button>
                                        <div class="dropdown-menu">
                                            <a @click="show_modal_editar(p.ID)" class="dropdown-item">Editar</a>

                                            <div class="dropdown-divider"></div>

                                            <a @click="ver_detalles_proveedor(p.ID, 'view_tab_analisis')"
                                                class="dropdown-item">Perfil</a>
                                            <a @click="ver_detalles_proveedor(p.ID, 'view_tab_existencias')"
                                                class="dropdown-item">Existencias</a>
                                            <a @click="ver_detalles_proveedor(p.ID, 'view_tab_movimientos')"
                                                class="dropdown-item">Movimientos</a>
                                            <a @click="ver_detalles_proveedor(p.ID, 'view_tab_ventas')"
                                                class="dropdown-item">Ventas</a>
                                            <a @click="ver_detalles_proveedor(p.ID, 'view_tab_cxp')"
                                                class="dropdown-item">Cuentas</a>
                                            <a @click="ver_detalles_proveedor(p.ID, 'view_tab_contactos')"
                                                class="dropdown-item">Contactos</a>
                                            <a @click="ver_detalles_proveedor(p.ID, 'view_tab_productos_x_cliente')"
                                                class="dropdown-item">Distribución</a>

                                            <div class="dropdown-divider"></div>

                                            <a @click="eliminar_registro(p.ID)" class="dropdown-item">Eliminar</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <template v-else>
                            <tr>
                                <td colspan="14" class="text-center">
                                    <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                    <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de limpiar los
                                        filtros de busqueda</h5>
                                </td>
                            </tr>
                        </template>

                    </tbody>
                </table>
                <!-- End of Table Content -->

                <!-- Start of Pagination -->
                <div v-if="proveedores.length > 0" class="col-12">
                    <!--begin::Pagination-->
                    <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                        <div class="d-flex flex-wrap py-2 mr-3">
                            <div class="ml-2 my-auto">
                                Ver
                            </div>
                            <!-- Select de registros visibles por página en tabla-->
                            <div class="mr-6 my-auto ml-3">
                                <select @change="cambiar_cantidad_registros"
                                    class="form-control form-control-sm form-control-solid"
                                    v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top"
                                    data-original-title="Selecciona una cantidad de registros para ver por página">
                                    <option v-for="(item, index) in cantidades_registros" :value="item">{{ item }}
                                        registros</option>
                                </select>
                            </div>
                            <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''"
                                class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                            </a>
                            <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"
                                class="btn btn-sm btn-light mr-2 my-1">
                                <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior
                            </a>
                            <span class="text-muted ml-20 mr-20 mt-3">Página {{pagina_actual}} de
                                {{total_de_paginas}}</span>
                            <a @click="mover_pagina(pagina_actual+1)"
                                v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
                                class="btn btn-sm btn-light mr-2 my-1">
                                Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                            </a>
                            <a @click="mover_pagina(total_de_paginas)"
                                v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"
                                class="btn btn-icon btn-sm btn-light mr-2 my-1">
                                <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                            </a>
                        </div>
                    </div>
                    <!--end:: Pagination-->
                </div>

            </div>
        </div>
    </div>
    <!-- Formulario para enviar por método más seguro que permalink el id de la orden de entrada a cargar -->
    <form id="form-operaciones-externas" method="POST" action="" style="display:none;">
        <input type="hidden" id="id_proveedor" name="id_proveedor" value="">
    </form>
    <!-- Fin form -->
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-insertar-editar" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="staticBackdrop" aria-hidden="true" data-app>
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agregar proveedor</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>

            <div class="modal-body">
                <div class="card card-custom">
                    <div class="card-header card-header-tabs-line" style="min-height: fit-content;">
                        <div class="card-toolbar" style="height: fit-content;">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" data-toggle="tab" href="#view_tab_modal_datos">
                                        <span class="nav-text">Datos de la empresa</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3">
                                    <a class="nav-link" data-toggle="tab" href="#view_tab_modal_contacto">
                                        <span class="nav-text">Datos de contacto</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3">
                                    <a class="nav-link" data-toggle="tab" href="#view_tab_modal_bancario">
                                        <span class="nav-text">Datos bancarios</span>
                                    </a>
                                </li>
                                <li class="nav-item mr-3" v-if="opcion == 'editar' && FEATURE_LIBROTFS">
                                    <a class="nav-link" data-toggle="tab" href="#editoriales">
                                        <span class="nav-text">Editoriales vinculadas</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body px-0">
                        <div class="tab-content" style="max-height: 70vh!important;">
                            <div class="tab-pane show active" id="view_tab_modal_datos" role="tabpanel">
                                <div class="row container">
                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Nombre del proveedor<span class="text-danger">*</span>
                                        </label>
                                        <input type="text" v-model="NOMBRE" class="form-control"
                                            placeholder="ej. Librería Veracruzana" maxlength="100">
                                        <span class="text-muted">Nombre para identificar al proveedor.</span>
                                    </div>
                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Razón Social
                                        </label>
                                        <input type="text" v-model="RAZON_SOCIAL" maxlength="250" class="form-control"
                                            placeholder="ej. Librería Veracruzana S.A. de C.V.">
                                    </div>
                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            RFC
                                        </label>
                                        <input type="text" v-model="RFC" maxlength="15" @keydown="comprobar_rfc"
                                            class="form-control" placeholder="ej. LIBV2353542" maxlength="15"
                                            data-toggle="tooltip" data-placement="top"
                                            data-original-title="RFC debe de tener una longitud maxima de 15 caracteres">
                                        <span class="text-muted">Ingrese únicamente números y letras</span>
                                    </div>
                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Clave del proveedor<span class="text-danger">*</span>
                                        </label>
                                        <input type="text" v-model="CLAVE" maxlength="20" @input="comprobar_clave"
                                            class="form-control" placeholder="ej. LIV" maxlength="100">
                                        <span class="text-muted">Clave del proveedor. Máximo 20 caracteres.</span>
                                    </div>
                                    <div v-if="FEATURE_LIBROTFS" class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Descuento base
                                        </label>
                                        <input type="number" v-model="DESCUENTO_BASE" min="0" max="100" step="0.01"
                                            @keydown="comprobar_descuento_keydown" @input="normalizar_descuento"
                                            @paste="handlePasteDescuento" @blur="validar_descuento_blur"
                                            class="form-control" placeholder="ej. 50%">
                                        <span class="text-muted">Sólo porcentajes de 0 a 100</span>
                                    </div>
                                    <div v-if="FEATURE_LIBROTFS" class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Días de consignación
                                        </label>
                                        <input type="number" v-model="DIAS_CONSIGNACION" min="0" step="1"
                                            @keydown="comprobar_dias" @blur="validar_dias_blur" class="form-control"
                                            placeholder="ej. 10">
                                        <span class="text-muted">Ingrese únicamente números enteros.</span>
                                    </div>
                                    <div v-if="FEATURE_LIBROTFS" class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Entidad federativa
                                        </label>
                                        <select data-var-name="ESTADO" id="ESTADO"
                                            class="ml-2 form-control form-control-sm form-control-solid h-25"
                                            data-toggle="tooltip" data-placement="top"
                                            data-original-title="Seleccione un estado de origen" v-select2-appmodal>
                                            <option value="" selected>Entidad federativa</option>
                                            <option v-for="e in ESTADOS" :key="e.CLAVE" v-bind:value="e.CLAVE">{{
                                                e.NOMBRE_ESTADO }}</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Dirección
                                        </label>
                                        <input type="text" v-model="DIRECCION" class="form-control"
                                            placeholder="e.j. Av Nacional No. 3 Col. Vistalinda">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="view_tab_modal_contacto" role="tabpanel">
                                <div class="row container">
                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Nombre del titular<span class="text-danger">*</span>
                                        </label>
                                        <input type="text" v-model="TITULAR" maxlength="100" class="form-control"
                                            placeholder="ej. Juan Perez" maxlength="100">
                                    </div>

                                    <div class="form-group col-sm-12 col-md-2">
                                        <label>
                                            Teléfono 1
                                        </label>
                                        <input type="tel" v-model="TELEFONO_1" maxlength="20"
                                            @keydown="comprobar_telefono" class="form-control"
                                            placeholder="ej. 5566245879" @keydown="formato_telefono" maxlength="20"
                                            data-toggle="tooltip" data-placement="top"
                                            data-original-title="El numero de telefono debe de tener una longitud de entre 10 a 20 digitos">
                                        <span class="text-muted"></span>
                                    </div>

                                    <div class="form-group col-sm-12 col-md-2">
                                        <label>
                                            Teléfono 2 <span class="text-muted">Opcional</span>
                                        </label>
                                        <input type="tel" v-model="TELEFONO_2" maxlength="20"
                                            @keydown="comprobar_telefono" class="form-control"
                                            placeholder="ej. 5566245872" @keydown="formato_telefono" maxlength="20"
                                            data-toggle="tooltip" data-placement="top"
                                            data-original-title="El numero de telefono debe de tener una longitud de entre 10 a 20 digitos">

                                    </div>

                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Correo electrónico
                                        </label>
                                        <input type="email" v-model="EMAIL" maxlength="320" class="form-control"
                                            placeholder="ej. juan.perez@gmail.com" maxlength="320">
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="view_tab_modal_bancario" role="tabpanel">
                                <div class="row container">
                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Banco
                                        </label>
                                        <input type="text" v-model="BANCO" maxlength="50" class="form-control"
                                            placeholder="ej. BBVA" maxlength="50">
                                    </div>

                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            Número de cuenta
                                        </label>
                                        <input type="number" @keydown="comprobar_numero" v-model="NO_CUENTA"
                                            maxlength="30" class="form-control" maxlength="30" data-toggle="tooltip"
                                            @keydown="formato_cuenta" data-placement="top"
                                            data-original-title="El No. de cuenta no debe exceder los 30 digitos">
                                        <span class="text-muted">Ingrese únicamente números</span>
                                    </div>

                                    <div class="form-group col-sm-12 col-md-4">
                                        <label>
                                            CLABE interbancaria
                                        </label>
                                        <input type="number" @keydown="comprobar_numero" min="0"
                                            v-model="CLABE_INTERBANCARIA" maxlength="18" class="form-control"
                                            maxlength="18" @keydown="formato_cuenta" data-toggle="tooltip"
                                            data-placement="top"
                                            data-original-title="El No. de cuenta no debe exceder los 18 digitos">
                                        <span class="text-muted">Ingrese únicamente números</span>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="editoriales" role="tabpanel" v-if="FEATURE_LIBROTFS">
                                <div class="alert alert-primary mb-5">
                                    <div class="alert-text">Vincula editoriales a este proveedor</div>
                                </div>
                                <div class="form-row align-items-center mb-4">
                                    <div class="col-4">
                                        <label>Editorial</label>
                                        <v-autocomplete v-model="nueva_editorial" :items="editoriales_disponibles"
                                            item-text="NOMBRE" item-value="ID" placeholder="Selecciona una editorial"
                                            dense outlined hide-details attach class="v-select-sm"></v-autocomplete>
                                    </div>
                                    <div class="col-3">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-primary btn-sm btn-block"
                                            @click="vincular_editorial()">Agregar editorial</button>
                                    </div>
                                </div>
                                <div v-if="editoriales_vinculadas.length" class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle text-center m-0 w-100">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 50%;">Editorial</th>
                                                <th style="width: 40%;">Descripción</th>
                                                <th style="width: 100px;">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="edit in editoriales_vinculadas" :key="edit.ID_EDITORIAL">
                                                <td class="text-start">{{ edit.NOMBRE }}</td>
                                                <td class="text-start">{{ edit.DESCRIPCION }}</td>
                                                <td>
                                                    <button class="btn btn-outline-danger btn-sm"
                                                        @click="desvincular_editorial(edit.ID_EDITORIAL)">
                                                        Eliminar
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-else class="alert alert-secondary">
                                    <div class="alert-text">No hay editoriales vinculadas a este proveedor</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cerrar</button>
                <button @click="comprobar_form" type="button" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>