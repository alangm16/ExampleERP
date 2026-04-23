<div id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Nueva requisición
                </h5>
                <h8 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Folio:
                </h8>
                <div class="col-4 col-md-4">                    
                    <input type="text" class="form-control" :id="folio" v-model="folioNuevo" style="width: 140px;">
                </div>
                <!--end::Title-->
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
            </div>
            <!--end::Details-->
            <button type="button" class="btn btn-primary font-weight-bold btn-sm" @click="guardarRequisicion">
                Guardar
            </button>
        </div>
    </div>
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid" v-cloak>
                <!--begin::Card-->
                <div class="card card-custom">
                    <div class="card-body pt-md-8 px-md-15 row">
                        <div class="col-4 col-md-4 col-sm-12 mb-2">
                            <label for="fechaS" class="form-label">Fecha de solicitud</label>
                            <input type="date" class="form-control" id="fechaS" v-model="dataRequisicion.TODAY">
                        </div>
                        <div class="col-4 col-md-4 col-sm-12 mb-2">
                            <label for="puestoS" class="form-label">Puesto</label>
                            <input type="text" class="form-control" id="puestoS" v-model="dataRequisicion.PUESTO_S" disabled>
                        </div>
                        <div class="col-4 col-md-4 col-sm-12 mb-2">
                            <label for="solicitante" class="form-label">Solicitante</label>
                            <input type="text" class="form-control" id="solicitante" v-model="dataRequisicion.SOLICITANTE" disabled>
                        </div>
                        <div class="col-4 col-md-4 col-sm-12 mb-2">
                            <label for="departamentoS" class="form-label">Departamento</label>
                            <input type="text" class="form-control" id="departamentoS" v-model="dataRequisicion.DEPARTAMENTO" disabled>
                        </div>
                        <div class="col-4 col-md-4 col-sm-12 mb-2">
                            <label for="empresaS" class="form-label">Empresa</label>
                                <select id="select_empresa" class="form-control" v-model="empresa_selected" style="width:100%" @change="onChangeE()">
                                    <option v-for="empresa in empresas" v-bind:value="empresa" >{{empresa}}</option>
                                </select>											
                        </div>
                        <div class="col-4 col-md-4 col-sm-12 mb-2">                        
                            <label for="autoriza" class="form-label">Persona que autoriza</label>
                            <select class="form-control custom-select" id="select_colaboradores" v-model="op_colaboradorID" style="width:100%">
                                <option v-for="colabs in colaboradoresFiltrados" :value="colabs.ID">{{colabs.ID + " " + colabs.JEFE}}</option>
                            </select>

                                <!-- <select class="form-control custom-select" id="select_usuarios" v-model="op_proyectos" style="width:100%">
                                    <option v-for="proyectos in proyectos_requi" :value="proyectos.ID">{{ proyectos.ID + ". " + proyectos.NOMBRE}}</option>
                                </select> -->
                        </div>
                        <div class="col-4 col-md-4 col-sm-12 mb-2">
                            <label for="fechaL" class="form-label">Fecha límite</label>
                            <input type="date" class="form-control" id="fechaL" v-model="fechaLimite">
                        </div>
                        <div class="col-4 col-md-4 col-sm-12 mb-2">
                            <label for="proyectoR" class="form-label">Conectar Proyecto</label>
                            <div class="col-9">
                                <select class="form-control custom-select" id="select_usuarios" v-model="op_proyectos" style="width:100%">
                                    <option v-for="proyectos in proyectos_requi" :value="proyectos.ID">{{ proyectos.ID + ". " + proyectos.NOMBRE}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-4 col-md-4 col-sm-12 mb-2">
                            <label for="numero_items" class="form-label">Número de items</label>
                            <input type="text" class="form-control" id="numero_items" v-model="numero_items" disabled>
                            <div class="d-flex">
                                <input type="number" class="w-25 form-control mr-2" id="item_extra" v-model="item_extra">
                                <a class="btn btn-sm btn-outline-primary d-flex align-items-center mr-2" @click="agregarItem(item_extra)">Añadir ITEMS</a>
                                <a class="btn btn-sm btn-outline-primary d-flex align-items-center" @click="eliminar_items(item_extra)">Eliminar ITEMS</a>
                            </div>
                        </div>

                        <div class="col-12 col-md-12 col-sm-12 mb-2 row" v-for="(items,index) in numero_items">
                            <!--begin::Group-->
                            <div class="col-1 col-md-1 col-sm-12 mb-2">
                                <label for="item" class="form-label" style="width:50%">ITEM</label>
                                <label for="item" class="form-label" style="width:50%">{{index+1}}</label>
                            </div>
                            <div class="col-10 col-md-10 col-sm-8 mb-2">
                                <label for="descrip" class="form-label">Descripción ítem {{index+1}}</label>
                                <input type="text" class="form-control" :id="'descrip'+index" placeholder="Exposición detallada del producto o servicio que se solicita">
                            </div>
                            <div class="col-4 col-md-4 col-sm-4 mb-2">
                                <label for="fechaL" class="form-label">¿Es crítico?</label>
                                <div>
                                    <label class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                        <input :id="'checkfact'+index" type="checkbox" @click="vincularItems(items, index)">
                                        <span @click=""></span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-4 col-md-4 col-sm-12 mb-2">
                                <label for="categoria" class="form-label">Categoria ítem {{index+1}}</label>
                                <select name="categoria" :id="'categoria'+index" class="form-control">
                                    <option value="#">Selecciona una categoría</option>
                                    <option value="producto">Producto</option>
                                    <option value="servicio">Servicio</option>
                                </select>
                            </div>
                            <!-- <div class="col-4 col-md-4 col-sm-4 mb-2">
                                <label for="fechaL" class="form-label">¿El Producto o Servicio es Nuevo?</label>
                                <div>
                                    <label class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                        <input :id="'checkNuevo'+index" type="checkbox">
                                        <span @click=""></span>
                                    </label>
                                    </div>
                            </div>
                            <div class="col-4 col-md-4 col-sm-12 mb-2">
                                <label for="rubro" class="form-label">Rubro de gasto {{index+1}}</label>
                                <select name="rubro" :id="'rubro'+index" class="form-control">
                                    <option value="#">Selecciona una categoría</option>
                                    <option value="operativo">Operativo</option>
                                    <option value="administrativo">Administrativo</option>
                                </select>
                            </div> -->
                            <div class="col-7 col-md-7 col-sm-7 mb-2">
                                <label for="descrip" class="form-label">Actividad</label>                                                              
                                <select name="actividad" :id="'actividad'+index" class="form-control" placeholder="Indicar la actividad" v-model="actividades[index]" @change="onChangeJ(index)">                                    
                                    <option value="Gastos Operativos">Gastos Operativos</option> 
                                    <option value="Gastos Administrativos">Gastos Administrativos</option>
                                    <option value="Gastos de Ventas">Gastos de Ventas</option>
                                    <option value="Gastos Operativos: Viáticos">Gastos Operativos: Viáticos</option>
                                </select>
                            </div>          
                            <i aria-hidden="true" class="fas fa-info-circle" v-if="actividades[index] == 'Gastos Operativos'" title="Erogaciones relacionados a proyectos o servicios prestados."></i>                   
                            <i aria-hidden="true" class="fas fa-info-circle" v-if="actividades[index] == 'Gastos Administrativos'" title="Erogaciones relacionados a proyectos administrativos (papelería, mantenimiento de equipos, renta, servicios)."></i>                   
                            <i aria-hidden="true" class="fas fa-info-circle" v-if="actividades[index] == 'Gastos de Ventas'" title="Para artículos de compra venta."></i> 
                            <i aria-hidden="true" class="fas fa-info-circle" v-if="actividades[index] == 'Gastos Operativos: Viáticos'" title="Erogaciones relacionados a proyectos o servicios prestados"></i>                                                                           
                            <div class="col-4 col-md-4 col-sm-12 mb-2">
                                <label for="codigo" class="form-label">Código</label>
                                <input type="text" class="form-control" :id="'codigo'+index" placeholder="Número de producto solicitado">
                            </div>
                            <div class="col-4 col-md-4 col-sm-12 mb-2">
                                <label for="cantidad" class="form-label">Cantidad ítem {{index+1}}</label>
                                <input type="number" class="form-control" :id="'cantidad'+index" @change="onChangeH()">
                            </div>
                            <div class="col-4 col-md-4 col-sm-12 mb-2">
                                <label for="unidad" class="form-label">Unidad ítem {{index+1}}</label>
                                <input type="text" class="form-control" :id="'unidad'+index" placeholder="Unidad de medida del producto a adquirir">
                            </div>
                            <div class="col-4 col-md-4 col-sm-12 mb-2">
                                <label for="precio" class="form-label">Precio Unitario</label>
                                <input type="number" class="form-control" :id="'precio'+index" @change="onChangeH()">
                            </div>
                            <div class="col-4 col-md-4 col-sm-12 mb-2">
                                <label for="importe" class="form-label">Importe</label>
                                <input type="text" class="form-control" v-model="importe[index]" :id="'importe'+index"  disabled>
                            </div>
                            <div class="col-12 col-md-12 col-sm-12 mb-2" v-show="criticos[index] == true">
                                <label for="criteriosAc" class="form-label">Criterios de aceptación ítem {{index+1}}</label>
                                <textarea name="criteriosAc" :id="'criteriosAc'+index" cols="30" rows="10" class="form-control" placeholder="Conjunto de condiciones que deben de cumplir el producto o servicio para su correcto uso o ejecución"></textarea>
                            </div>
                            <div class="col-12 form-group row">
                                <div class="col-12">
                                    <div :id="'dropzone_archivos_requi'+index" class="dropzone dropzone-default dropzone-success dz-clickable p-0">
                                        <div class="dropzone-msg dz-message needsclick">
                                            <h3 class="dropzone-msg-title">
                                                Archivos ítem {{index+1}}
                                            </h3> 
                                            <span class="dropzone-msg-desc">Arrastralo o da click aqui</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 text-center py-5">
                                    <a @click="eliminar_archivo" :id="'remove_file_dropzone'+index" class="dropzone-remove-all btn btn-light-primary font-weight-bold btn-sm d-none">Quitar Archivo</a>
                                </div>
                            </div>
                            <!--end::Group-->
                        </div>             
                    </div>			
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
</div>
<script>
    var correo = "<?php echo $_SESSION["usuario"]->EMAIL ?>";
</script>