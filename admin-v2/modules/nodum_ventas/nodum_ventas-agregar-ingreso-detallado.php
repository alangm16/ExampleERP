<!-- Toolbar -->
<div id="vue-search" class="subheader subheader-solid py-2 py-lg-4" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!-- Start of Info -->
        <div class="d-flex align-items-center flex-wrap mr-2">
            <h6 class="text-dark my-2">Ingreso detallado </h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<span>  
				Ingreso por: <strong class="text-success">+ {{monto_ingreso.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' })}} </strong> 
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
            <a @click="guardar" class="btn btn-light-primary font-weight-bold btn-sm font-size-base ml-1" type="button" v-bind:class="(Math.abs(parseFloat(monto_ingreso))>0)? '':'disabled'">Guardar</a>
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

                        <h1 class="text-dark align-self-center d-flex justify-content-center align-items-center mt-3">{{ codigo_orden }}</h1>

                        <div class="d-flex align-self-center justify-content-center align-items-center">
                            <div class="label label-lg font-weight-bold  label-light-primary label-inline" style="width: 100px;">{{ status_cuenta }}</div>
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
                                            data-content="Forma en que se ha pericibido este ingreso: transferencia, depósito, efectivo..."
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </label>
                                    
                                    <select v-bind:class="forma_pago_elegida? 'border-success' : 'border-danger'" @click="" class="form-control" v-model="forma_pago_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona la forma en que se pagará la cuenta">
                                        <option :value="null" disabled>Elige una forma de pago</option>
                                        <option v-for="forma_pago in lista_formas_pago" :value="forma_pago.ID">{{forma_pago.NOMBRE}}</option>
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
                                            title="Monto del ingreso" 
                                            data-content="Monto total del pago que se registrará, por default se llena con el saldo por pagar de la cuenta y automáticamente cambia conforme se seleccionan los productos relacionados"
                                        >
                                            <sup>?</sup>
                                        </span>
                                    </label>
                                    <input @input="cambiar_monto_ingreso" type="number" v-model="monto" class="form-control" v-bind:class="monto && !isNaN(monto) && monto > 0? 'border-success' : 'border-danger'" disabled>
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
                            data-content=   "1) En la columna COBRADOS de la tabla, ingresa cuántas piezas están incluídas en ese pago. <br>
                                            2) El subtotal por producto lo podrás ver en la columna SUBTOTAL y al final el total resumido, mismo que representará el <b> MONTO del ingreso </b><br>
                                            3) Cuando tu ingreso sea un monto válido, hayas elegido un método de pago y en general tu captura sea correcta, podrás ver habilitado el botón de <b>Guardar</b>. <br><br>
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
                                    <th class="align-middle" style="width: 25%;">PRODUCTO</th>
                                    <th style="width: 12%;">COSTO</th>
                                    <th style="width: 10%;">SOLICITADOS</th>                                    
                                    <th style="width: 13%;">POR COBRAR</th>
                                    <th style="width: 10%;">COBRADOS</th>
                                    <th style="width: 20%;">SUBTOTAL</th>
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
                                        <td>{{ producto.CANTIDAD_SOLICITADA }}</td>                                        
                                        <td>{{ producto.PIEZAS_COBRABLES}}</td>
                                        <td>
                                            <input @input="actualizar_cobrados(index, producto.COBRADOS)"  @blur="revisar_campo_vacio(index)" type="number" class="form-control" v-model="producto.COBRADOS" :max="producto.PIEZAS_COBRABLES">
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