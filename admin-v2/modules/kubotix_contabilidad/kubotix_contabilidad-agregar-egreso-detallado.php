<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Egreso detallado </h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<span>  
				Egreso por: <strong class="text-success"> {{monto_egreso.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}} </strong> 
			</span>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
            <span>  		
				No. de productos: <strong>{{cantidad_productos}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
        </div>
        <!-- End of Info -->

        <!-- Start of Toolbar -->
        <div style="display: flex;">
            <span
                style="font-size: 1em; cursor: pointer"
                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                title="Entrada general" 
                data-content="Escribe un valor con el que quieras llenar todos los campos"
            >
                <input class="form-control" type="number" v-model="entrada_general" style="float:right;">
            </span>
            
            <button @click="llenar_entrada_general" class="btn btn-light-primary font-weight-bold btn-sm font-size-base ml-1" min="0" type="button">Llenar</button>
            <a @click="guardar" class="btn btn-light-primary font-weight-bold btn-sm font-size-base ml-1" type="button" v-bind:class="( parseFloat(monto_egreso) > 0)? '':'disabled'">Guardar</a>
        </div>
        <!-- End of Toolbar -->
    </div>
</div>

<!-- Content -->
<div id="vue-content" class="content flex-column-fluid pt-2" v-cloak>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3 pr-3">
                <div v-if="id_cuenta" class="card card-custom card-body " style="height: 80vh; overflow-y: auto; overflow-x: hidden;">
                    <!-- Start of Left Column -->
                        <div class="flex-grow-1" style="">
                            <h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">
                                {{ codigo_orden }}
                            </h1>

                            <div class="d-flex align-self-center justify-content-center align-items-center">
                                <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;">
                                    {{ status_cuenta }}
                                </div>
                            </div>

                            <hr />

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>
                                            Forma de pago
                                            <span
                                                style="font-size: 1em; cursor: pointer"
                                                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                                title="Forma o método de pago" 
                                                data-content="Forma en que se ha de realizar o se ha realizado este egreso: transferencia, depósito, efectivo..."
                                            >
                                                <sup>?</sup>
                                            </span>
                                        </label>
                                        
                                        <select v-bind:class="forma_pago_elegida? 'border-success' : 'border-danger'" @click="" class="form-control" v-model="forma_pago_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona la forma en que se pagará la cuenta">
                                            <option :value="null" disabled>Elige</option>
                                            <option v-for="forma_pago in lista_formas_pago" :value="forma_pago">{{forma_pago}}</option>
                                        </select>
                                        
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>
                                            Monto del pago
                                            <span
                                                style="font-size: 1em; cursor: pointer"
                                                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                                title="Monto del egreso" 
                                                data-content="Monto total del pago que se registrará, por default se llena con el saldo por pagar de la cuenta y automáticamente cambia conforme se seleccionan los productos relacionados"
                                            >
                                                <sup>?</sup>
                                            </span>
                                        </label>
                                        <input @input="" type="number" v-model="monto" class="form-control" v-bind:class="monto && !isNaN(monto) && monto > 0? 'border-success' : 'border-danger'" disabled>
                                    </div>
                                </div>

                                <div class="col-12" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
                                    <div class="form-group">
                                        <label>
                                            Categoría primaria
                                            <span
                                                style="font-size: 1em; cursor: pointer"
                                                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                                title="Categoría primaria" 
                                                data-content="Agrega manualmente la categoría primaria de este egreso"
                                            >
                                                <sup>?</sup>
                                            </span>
                                        </label>
                                        <select @click="" class="form-control" v-model="categoria_primaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categoría">
                                            <option :value="null">Elige una categoría</option>
                                            <option v-for="categoria in lista_categorias" :value="categoria.ID" v-if="categoria.TIPO == 'EGRESO' && categoria.ORDEN == 1">{{categoria.NOMBRE_CATEGORIA}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12" v-if="CNT_GRL_PERMISO_CATEGORIZAR_ING_EGR">
                                    <div class="form-group">
                                        <label>
                                            Categoría secundaria
                                            <span
                                                style="font-size: 1em; cursor: pointer"
                                                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                                title="Categoría secundaria" 
                                                data-content="Agrega manualmente la categoría secundaria de este egreso"
                                            >
                                                <sup>?</sup>
                                            </span>
                                        </label>
                                        <select @click="" class="form-control" v-model="categoria_secundaria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categoría">
                                            <option :value="null">Elige una categoría</option>
                                            <option v-for="categoria in lista_categorias" :value="categoria.ID" v-if="categoria.TIPO == 'EGRESO' && categoria.ORDEN == 2">{{categoria.NOMBRE_CATEGORIA}}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6" v-if="permiso_mov_historico">
                                    <div class="form-group">
                                        <label>
                                            Asigna la fecha histórica<span class="text-danger">*</span>
                                        </label>
                                        <label class="checkbox-list">
                                                <div class="checkbox" >
                                                        <input type="checkbox" name="Checkboxes"  v-model="check_fecha_historica" />
                                                        <span> </span>
                                                        <label class="form-check-label">
                                                                Fecha histórica
                                                        </label>
                                                </div>
                                                <div class="input-group" v-if="check_fecha_historica" >
                                                        <input
                                                        type="datetime-local"
                                                        placeholder="Ingrese Fecha"
                                                        class="form-control"
                                                        v-model="fecha_historica"
                                                        :max="fecha_hoy"
                                                        />
                                                </div>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>
                                            Referencia
                                            <span
                                                style="font-size: 1em; cursor: pointer"
                                                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                                title="Referencia" 
                                                data-content="Agrega manualmente la referencia del voucher, comprobante, factura, o algún identificador que después te sirva de referencia. (Podrías capturar por ejemplo el del archivo que cargarás)"
                                            >
                                                <sup>?</sup>
                                            </span>
                                        </label>
                                        <input type="text" v-model="referencia" class="form-control" placeholder="Referencia del pago, voucher, CEP, etc...">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>
                                            Descripción
                                            <span
                                                style="font-size: 1em; cursor: pointer"
                                                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                                title="Descripción" 
                                                data-content="Agrega alguna descripción o comentarios del pago realizado, "
                                            >
                                                <sup>?</sup>
                                            </span>
                                        </label>
                                        <input type="text" v-model="descripcion" class="form-control" placeholder="Descripción o comentarios">
                                    </div>
                                    <div class="form-group">
                                        <label>
                                            Nombre del archivo
                                        </label>
                                        <input type="text" v-model="identificador_archivo" placeholder="p.e. Comprobante de transferencia" class="form-control">
                                        <span class="form-text text-muted">
                                            Dejar vacío este campo si no se piensa adjuntar un archivo
                                        </span>
                                    </div>
                                    <div id="dropzone-archivo-egreso" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4" v-show="identificador_archivo!=''">
                                        <div class="dropzone-msg dz-message needsclick">
                                            <h3 class="dropzone-msg-title">
                                                1 Solo archivo: xml, txt, xlsx o PDF, jpg, jpeg, gif, png
                                            </h3>
                                            <span class="dropzone-msg-desc">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="form-group d-none">
                                        <label>
                                            Sube diferentes archivos
                                            <span
                                                style="cursor: pointer"
                                                data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                                title="DASHABILITADO" 
                                                data-content="Debido cliente se encuentra deshabilitada, en cuanto de la orden se libera <b>+ Añadir</b>. <br><br>">
                                                <sup>?</sup>
                                            </span>
                                        </label>
                                        <div class="row-left">
                                            <label data-original-title="Debido al cliente se encuentra deshabilitada">
                                                <a class="btn btn-light-primary" @click="agregar_archivo"> + Añadir</a>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group d-none" v-for="(archivo, index) in lista_archivos" :key="archivo.CONTROL">
                                        <div class="row">
                                            <div class="col-6">
                                                <input type="text" maxlength="120" v-model="archivo.IDENTIFICADOR" class="form-control" placeholder="Nombre del archivo" style="width: 100px;">
                                            </div>
                                            <div class="col-3 px-2" v-if="archivo.ID == ''" style = "font-size: 1em; cursor: pointer">
                                                <a class="btn btn-primary ml-4" @click="limpiar_dropzone(index)">
                                                    <i class="fa fa-eraser icon-nm"></i>
                                                </a>
                                            </div>
                                            <div class="col-3 px-2" v-if="archivo.ID == ''" >
                                                <a class="btn btn-danger ml-4" @click="quitar_archivo(index)"> 
                                                    <i class="far fa-trash-alt icon-nm"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div :id="'dropzone-archivo-' + archivo.CONTROL" class="mt-4 dropzone dropzone-default dropzone-success dz-clickable p-4">
                                            <div class="dropzone-msg dz-message needsclick">
                                                <h3 class="dropzone-msg-title" v-if="archivo.ID == ''">
                                                    1 Solo archivo: xml, txt, xlsx o PDF.
                                                </h3> 
                                                <div v-else>
                                                    <span class="text-muted">{{identificador_extension(archivo.IDENTIFICADOR, archivo.NOMBRE_REPOSITORIO)}}</span>
                                                </div>
                                                <span class="dropzone-msg-desc" v-if="archivo.ID == ''">Arrastra tu archívo y suéltalo o haz clic aquí.</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <!-- End of Left Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 80vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener detalles de la cuenta y su orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
            <div class="col-sm-9 pl-3 h-100">
                <div v-if="id_cuenta" class="card card-custom" style="height: 80vh;" v-cloak>
                    <!-- Start of Right Column -->
                    <div class="card-header" >
                        <span
                            style="cursor: pointer" class="my-auto"
                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                            title="¿Qué hacer?" 
                            data-content=   "1) En la columna PAGADOS de la tabla, ingresa cuántas piezas están incluídas en ese pago. <br>
                                             2) El subtotal por producto lo podrás ver en la columna SUBTOTAL y al final el total resumido, mismo que representará el <b> MONTO del EGRESO </b><br>
                                             3) Cuando tu egreso sea un monto válido, hayas elegido un método de pago y en general tu captura sea correcta, podrás ver habilitado el botón de <b>Guardar</b>. <br><br>
                                            "
                        >
                            <h2 class="my-auto">Productos de la orden <sup>?</sup></h2> 
                            
                        </span>
                    </div>
                    
                    <div class="table-responsive px-5 flex-grow-1">
                        <!-- Start of Table Content -->
                        <table class="table table-head-custom tabla-productos-vm-hl">
                            <thead>
                                <tr class="align-middle text-center">
                                    <th class="align-middle" style="width: 24%;">PRODUCTO</th>
                                    <th style="width: 10%;">COSTO</th>
                                    <th style="width: 10%;">RECIBIDOS</th>
                                    <th style="width: 10%;">PAGADOS</th>
                                    <th style="width: 10%;">POR PAGAR</th>
                                    <th style="width: 11%;">
                                        SUGERIDOS
                                        <span
                                            style="font-size: 1em; cursor: pointer"
                                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                            title="SUGERENCIA DE PAGO"
                                            data-content="El sistema sugiere una cantidad determinada de unidades a pagar en función de las ventas que se tienen por órdenes de venta y en el punto de venta, por default el campo de la columna <B> A PAGAR </B> se llena con este valor."
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </th>
                                    <th style="width: 12.5%;">
                                        A PAGAR
                                        <span
                                            style="font-size: 1em; cursor: pointer"
                                            data-container="body" data-toggle="popover" data-placement="right"  data-html="true"
                                            title="A PAGAR" 
                                            data-content="En este campo debes capturar la cantidad de unidades por artículos por los que se generó o generará el egreso que se está registrando"
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </th>
                                    <th style="width: 12.5%;">SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="detalle_productos.length > 0">
                                    <tr v-for="(producto, index) in detalle_productos">
                                        <td>
                                            {{ producto.NOMBRE_PRODUCTO }} <br>
                                            <span class="text-muted">
                                                {{ producto.SKU}} <br>
                                            </span>
                                        </td>
                                        <td>{{ producto.COSTO_INDIVIDUAL }}</td>
                                        <td>{{ producto.CANTIDAD_RECIBIDA }}
                                            <p class="text-muted">
                                            DEVUELTOS: {{ producto.CANTIDAD_DEVUELTA}}
                                            </p>
                                        </td>
                                        <td>{{ producto.PAGADOS}}</td>
                                        <!-- <td>{{ producto.CANTIDAD_DEVUELTA}}</td> -->
                                        <td>{{ producto.POR_PAGAR}}</td>
                                        <td>{{ producto.SUGERENCIA_PIEZAS_PAGAR}}</td>
                                        <td>
                                            <input @input="actualizar_unidades_a_pagar(index, producto.PIEZAS_PAGABLES)"  @blur="revisar_campo_vacio(index)" type="number" class="form-control" v-model="producto.PIEZAS_PAGABLES" :max="producto.POR_PAGAR">
                                        </td>
                                        <td>{{parseFloat(producto.SUBTOTAL).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}}</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="14" class="text-center pt-20">
                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> No existen registros con los parámetros solicitados</h5>
                                        </td>
                                    </tr>
                                </template>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-right"> <b> Total </b> </td>
                                    <td> {{ parseFloat(monto).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- End of Table Content -->

                    </div>
                    <!-- End of Right Column -->
                </div>
                <div v-else class="card card-custom card-body d-flex align-items-center justify-content-center" style="height: 80vh;">
                    <div>
                        <h3 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3 text-center">Ocurrio un error al obtener los detalles de la orden</h3>
                        <h6 class="text-dark-50 text-center"><i class="fa fa-info-circle"></i> Contacte a su administrador para obtener más información</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    var global_id_cuenta = '<?= $_POST['id_cuenta'] ?? '' ?>';
</script>