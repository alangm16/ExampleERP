<style>
    .now-wrap-th {
        white-space: nowrap;
    }

    thead tr:nth-child(1) th {
        background: white;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .td-hover:hover {
        cursor: pointer;
    }

    #first_table::-webkit-scrollbar {
        display: none;
    }

    /* Ponemos un color de fondo y redondeamos las esquinas del thumb */
    #second_table::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    #second_table::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 4px;
    }

    #second_table::-webkit-scrollbar-thumb:hover {
        background: #b3b3b3;
        box-shadow: 0 0 2px 1px rgba(0, 0, 0, 0.2);
    }

    #second_table::-webkit-scrollbar-thumb:active {
        background-color: #999999;
    }

    #second_table::-webkit-scrollbar-track {
        background: #e1e1e1;
        border-radius: 4px;
    }

    #second_table::-webkit-scrollbar-track:hover,
    #second_table::-webkit-scrollbar-track:active {
        background: #d4d4d4;
    }

    table th,
    table td {
        font-size: 12px !important;
    }

    .input-table {
        padding: 0.75rem;
        text-align: center;
        width: 100%;
        height: 100%;
        border: none;
        background: transparent;
    }
    .table-info {
        background-color: #ccbaf1 !important;
    }
    
    /*Ajuste de filtros*/
	@media (max-width: 1920px) {
		.header-fixed.subheader-fixed .subheader {
			height: auto;
			padding-top: 5px!important;
			padding-bottom: 5px!important;
		}
		.header-fixed.subheader-fixed .subheader div div {
			row-gap: 0.75rem;
		}
		.content {
			padding-top: 70px;
		}
	}

    #header-existencia-producto-tienda .now-wrap-th {
        display: inline-block;
    }

    #header-existencia-producto-tienda .now-wrap-th > div {
        font-size: 1rem;
        padding: 0.75rem;
        padding-top: 1rem;
        padding-bottom: 1rem;
    }

    #header-existencia-producto-tienda .now-wrap-th > div.existencias-header {
        font-weight: 600;
        border-bottom: 1px solid #EBEDF3;
    }

    #header-existencia-producto-tienda .table {
        display: flex;
        flex-wrap: wrap;
    }
    .fix-scroll1{
        position: sticky;
        left: 0px;
        top: 0px;
        z-index: 10;
        background-color: white;
    }
    .fix-scroll2{
        position: sticky;
        left: 55px;
        top: 0px;
        z-index: 10;
        background-color: white;
    }
    .fix-scroll3{
        position: sticky;
        left: 220px;
        top: 0px;
        z-index: 10;
        background-color: white;
    }
    .fix-scroll4{
        position: sticky;
        left: 298px;
        top: 0px;
        z-index: 10;
        background-color: white;
    }
    /**Responsive para aprovechar al máximo tamaño de tabla */
    @media (max-width: 1500px){.infoProductoTienda{margin-top: 40px;}}
    @media (max-width: 991px){.infoProductoTienda{margin-top: 0px;}}
    @media (max-height: 1077px){#second_table{height: 73vh !important;}}
    @media (max-height: 941px){#second_table{height: 70vh !important;}}
    @media (max-height: 870px){#second_table{height: 67vh !important;}}
    @media (max-height: 808px){#second_table{height: 65vh !important;}}
    @media (max-height: 757px){#second_table{height: 63vh !important;}}
    @media (max-height: 704px){#second_table{height: 60vh !important;}}
    @media (max-height: 667px){#second_table{height: 58vh !important;}}
    @media (max-height: 625px){#second_table{height: 55vh !important;}}
    @media (max-height: 593px){#second_table{height: 52vh !important;}}
    /**Con los filtros en 2 lineas */
    @media (max-height: 1077px) and (max-width: 1375px){#second_table{height: 70vh !important;}}
    @media (max-height: 941px) and (max-width: 1375px){#second_table{height: 65vh !important;}}
    @media (max-height: 868px) and (max-width: 1375px){#second_table{height: 63vh !important;}}
    @media (max-height: 808px) and (max-width: 1375px){#second_table{height: 60vh !important;}}
    @media (max-height: 757px) and (max-width: 1375px){#second_table{height: 57vh !important;}}
    @media (max-height: 704px) and (max-width: 1375px){#second_table{height: 54vh !important;}}
    @media (max-height: 667px) and (max-width: 1375px){#second_table{height: 52vh !important;}}
    @media (max-height: 625px) and (max-width: 1375px){#second_table{height: 48vh !important;}}
    @media (max-height: 593px) and (max-width: 1375px){#second_table{height: 46vh !important;}}
</style>
<div class="d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative;">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h7 v-if="editarOrden" id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-2">Editar Compra: {{folioEditar}}</h7>
                <h5 v-else id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-2"><?= $VISTA->VISTA; ?></h5>
                <!--end::Page Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
				<!--end::Separator-->
                <button class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-1" @click="mostrarModalTiendas()">
                    Seleccionar tiendas
                </button>
                <div class="max-w-300px">
                    <select v-model="select_proveedor" class="form-control select2" id="select_proveedores">
                        <option v-for="proveedor in proveedores" :value="proveedor.ID_PROVEEDOR">
                            {{proveedor.PROVEEDOR_BUSCADOR}}
                        </option>
                    </select>
                </div>
                <div class="checkbox-inline ml-2">
                    <label class="checkbox">
                        <input type="checkbox" v-model="considerar"/>
                        <span></span>
                        Considerar en el cálculo
                    </label>
                </div>
                <div class="checkbox-inline ml-2">
                    <label class="checkbox">
                        <input type="checkbox" v-model="borrador"/>
                        <span></span>
                        Enviar orden de compra
                    </label>
                </div>
                <div v-if="retomarOrden != ''" class="ml-2">
                    <select name="retomarOrden" id="retomarOrden" class="form-control datatable-input" v-model="retomarOrden">
                        <option value="false">Retomar orden</option>
                        <option value="true">Crear nueva orden</option>
                    </select>
                </div>
                <a v-on:click="obtener_productos" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="icon text-dark-50 flaticon-search"></i> Filtrar
                </a>
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <button v-on:click="generar_orden_compra_completa" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2">
                    <i class="flaticon-bag text-dark-50"></i>
                    Ver orden de compra
                </button>
                <button data-toggle="modal" data-target="#modal-ver-tiendas-a-marcar-cero" class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light">
                    Marcar tiendas a 0
                </button>
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex mb-2">
        <!--begin::Container-->
        <div class="container-fluid infoProductoTienda" v-show="info_existencia.NOMBRE_TIENDA" id="header-existencia-producto-tienda">
            <div class="card card-custom p-2">
                <div class="d-flex align-items-center flex-wrap">
                    <div class="d-flex align-items-center flex-lg-fill" v-for="filaInfo in headerExistenciaProducto">
                        <div class="d-flex flex-column text-dark-75">
                            <span class="font-weight-bolder font-size-sm text-center">{{filaInfo[0]}}</span>
                            <span class="font-weight-bolder font-size-h7 text-center">
                                <span class="text-dark-50 font-weight-bold">{{filaInfo[1]}}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid" v-cloak>
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Card-->
            <div class="card card-custom" id="card_body">
                <div class="flex-wrap border-0 pt-0 pb-0">
                    <div class="card-body p-7" style="padding-top: 5px !important; padding-bottom: 5px !important;">
                        <div v-show="select_proveedor && productos.length > 0" class="row">
                            <!-- <div class="col-md-4 pr-0">
                                <div class="table-responsive" style="border-right: 5px solid #ced2d5; height: 50vh" id="first_table">
                                    <table id="table-productos" class="table table-striped" style="height: 45vh">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th class="header-tabla-productos font-size-lg" scope="col">Clave</th>
                                                <th class="header-tabla-productos font-size-lg" scope="col">Descripción</th>
                                                <th class="header-tabla-productos font-size-lg" scope="col">Empaque</th>
                                                <th class="header-tabla-productos font-size-lg" scope="col">Costo</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="producto in productos" :class="producto.TIPO_EMPAQUE_CLASS">
                                                <th class="contenido-tableF now-wrap-th">{{producto.ID_PRODUCTO}}</th>
                                                <td class="contenido-tableF now-wrap-th"><a :href="'./?view=supersoya-producto&menu=supersoya-producto&iclave=' + producto.ID_PRODUCTO" target="_blank">{{producto.NOMBRE_PRODUCTO}}</a></td>
                                                <td class="contenido-tableF now-wrap-th">{{producto.UNIDAD_PRODUCTO}} {{producto.EMPAQUE_PRODUCTO}}</td>
                                                <td class="contenido-tableF now-wrap-th">{{'$ ' + producto.COSTO_PRODUCTO}}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4">
                                                    Total (Cantidad)
                                                    <br>
                                                    Total (Costo)
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div> -->
                            <div class="col-md-12 pl-0">
                                <div class="table-responsive" style="height: 50vh" id="second_table">
                                    <table class="table" style="height: 45vh">
                                        <thead class="thead">
                                            <tr>
                                                <th class="now-wrap-th text-center" scope="col" style="position: sticky;left: 0px;top: 0px;z-index: 15;background-color: white;">Clave</th>
                                                <th class="now-wrap-th text-left" scope="col" style="position: sticky;left: 55px;top: 0px;z-index: 15;background-color: white;">Descripción</th>
                                                <th class="now-wrap-th text-center" scope="col" style="position: sticky;left: 220px;top: 0px;z-index: 15;background-color: white;">Empaque</th>
                                                <th class="now-wrap-th text-center" scope="col" style="position: sticky;left: 298px;top: 0px;z-index: 15;background-color: white;">Costo</th>
                                                <th v-for="tienda in nombres_tiendas" class="now-wrap-th text-center" scope="col">{{tienda}}</th>
                                                <th class="now-wrap-th text-center" scope="col">TOTAL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(producto, index) in productos" :class="producto.TIPO_EMPAQUE_CLASS">
                                                <th class="text-center td-hover p-0 fix-scroll1">{{producto.ID_PRODUCTO}}</th>
                                                <td class="text-left now-wrap-th td-hover p-0 fix-scroll2"><a :href="'./?view=supersoya-producto&menu=supersoya-producto&iclave=' + producto.ID_PRODUCTO" target="_blank">{{producto.NOMBRE_PRODUCTO}}</a></td>
                                                <td class="text-center td-hover p-0 fix-scroll3">{{producto.UNIDAD_PRODUCTO}} {{producto.EMPAQUE_PRODUCTO}}</td>
                                                <td class="text-center td-hover p-0 fix-scroll4">{{'$ ' + producto.COSTO_PRODUCTO}}</td>
                                                <td v-for="(id, indext) in ides" :class="[(producto.EXISTENCIAS[id].STATUS_PRODUCTO), (producto.EXISTENCIAS[id].MARCADO_CERO ? 'border border-top-0 border-bottom-0 border-info' : '')]" v-on:click="obtener_existencia_producto_tienda(index, id)" class="text-center td-hover p-0">
                                                    <input 
                                                        data-toggle="tooltip"
                                                        data-trigger="focus"  
                                                        v-bind:title="producto.NOMBRE_PRODUCTO"
                                                        v-bind:id="'pec'+index+indext" 
                                                        v-model="producto.EXISTENCIAS[id].ORDENAR" 
                                                        v-bind:readonly="validar_read_only(producto.EXISTENCIAS[id].STATUS_PRODUCTO, producto.EXISTENCIAS[id].COMPRAR)" 
                                                        v-bind:max="producto.EXISTENCIAS[id].COMPRAR" 
                                                        v-on:keyup.enter="validar_orden_compra(producto.EXISTENCIAS[id].ORDENAR, producto.EXISTENCIAS[id].COMPRAR, index, producto.ID_PRODUCTO, id, producto.TIPO_EMPAQUE, producto.EXISTENCIAS[id].EXISTENCIAS, producto.EXISTENCIAS[id].MAXIMO_PRODUCTO)"
                                                        v-on:blur="validar_orden_compra(producto.EXISTENCIAS[id].ORDENAR, producto.EXISTENCIAS[id].COMPRAR, index, producto.ID_PRODUCTO, id, producto.TIPO_EMPAQUE, producto.EXISTENCIAS[id].EXISTENCIAS, producto.EXISTENCIAS[id].MAXIMO_PRODUCTO)" 
                                                        v-on:focus="obtener_existencia_producto_tienda(index, id)"
                                                        onkeypress="return event.charCode >= 48" 
                                                        class="input-table p-0"
                                                        
                                                        size="5">
                                                </td>
                                                <td class="font-size-lg text-center font-weight-boldest p-0">
                                                    {{producto.TOTAL_COMPRAR}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-right font-weight-boldest fix-scroll1">
                                                    Total (Cantidad)
                                                    <br>
                                                    Total (Costo)
                                                </td>
                                                <td class="text-center font-weight-boldest" v-for="id in ides">
                                                    {{obtener_compra(id)}} <br>
                                                    ${{obtener_sum_compra(id)}}
                                                </td>
                                                <td class="text-center font-weight-boldest">
                                                    {{sum_total_compras.TOTAL_SUM_PRODUCTOS}} <br>
                                                    {{number_to_currency(sum_total_compras.TOTAL_SUMA_COMPRAS)}}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div v-if="!select_proveedor || !flag_busqueda" class="form-group">
                            <div class="alert alert-light" role="alert">
                                Elije las tiendas y el proveedor para mostrar sus existencias
                            </div>
                        </div>
                        <div v-if="productos.length == 0 && flag_busqueda" class="form-group">
                            <div class="alert alert-light" role="alert">
                                No se encontraron productos para este proveedor o tiendas
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!-- Significado de código de colores -->
            <div v-show="select_proveedor && productos.length > 0" class="row m-0 mt-1" style="height: 20px;">
                <div class="bg-warning px-4 rounded-lg mr-7 h-100 text-white"><p>Topan Cero</p></div>
                <div class="bg-primary px-4 rounded-lg mr-7 h-100 text-white"><p>Bloqueado</p></div>
                <div class="bg-success px-4 rounded-lg mr-7 h-100 text-white"><p>Ambos</p></div>
                <div class="bg-danger px-4 rounded-lg mr-7 h-100 text-white"><p>Existencia Negativa</p></div>
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!-- Modal-->
    <div class="modal fade" id="modal-ver-orden-compra" tabindex="-1" role="dialog" aria-labelledby="modal-ver-orden-compra" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-ver-orden-compra-label">Detalles de orden</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group font-size-lg">
                        <strong>Proveedor: </strong> {{proveedor_selected.PROVEEDOR_BUSCADOR}}
                    </div>
                    <div v-if="Object.keys(orden_compra).length === 0" class="alert alert-secondary" role="alert">
                        Aun no se han agregado productos a esta orden de compra
                    </div>
                    <div class="accordion accordion-toggle-arrow form-group" id="accordionExample1">
                        <div v-for="(orden, id_tienda) in orden_compra" class="card">
                            <div class="card-header">
                                <div class="card-title" data-toggle="collapse" :data-target="'#collapse-orden'+id_tienda">
                                    {{orden.NOMBRE_TIENDA}}
                                </div>
                            </div>
                            <div :id="'collapse-orden'+id_tienda" class="collapse">
                                <div class="card-body">
                                    <div class="row">
                                        <div v-for="(producto, id_producto) in orden" class="form-group col-lg-4">
                                            <div v-if="id_producto != 'NOMBRE_TIENDA'" class="shadow-sm p-2 bg-white rounded">
                                                <p class="mb-0"><span class="font-weight-boldest">Producto:</span> {{producto.NOMBRE_PRODUCTO}}</p>
                                                <p class="mb-0 d-flex justify-content-between"><span class="font-weight-boldest">Costo:</span> {{number_to_currency(producto.COSTO)}}</p>
                                                <p class="mb-0 d-flex justify-content-between"><span class="font-weight-boldest">Ordenado:</span> {{producto.ORDEN}}</p>
                                                <p class="mb-0 d-flex justify-content-between"><span class="font-weight-boldest">Subtotal:</span> {{number_to_currency(producto.SUBTOTAL)}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <span class="font-weight-boldest font-size-h6 mr-3">Total de compra:</span>
                        <span class="font-size-h6">{{number_to_currency(total_orden_compra)}}</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                    <button type="button" v-bind:disabled="Object.keys(orden_compra).length === 0" v-on:click="insertar_orden_compra" class="btn btn-primary font-weight-bold">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-ver-tiendas-a-marcar-cero" tabindex="-1" role="dialog" aria-labelledby="modal-ver-orden-compra" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-ver-orden-compra-label">Tiendas a marcar en 0</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="checkbox-inline row">
                        <label v-for="(t, index) in tiendas" class="checkbox checkbox-lg mr-0 mb-4 form-group col-md-4":class="[ t.DISABLED ? 'checkbox-disabled' : '']">
                            <input v-model="t.CHECK_CAMBIAR_CERO" v-bind:disabled="t.DISABLED" type="checkbox" name="checkTiendas"/>
                            <span></span>
                            {{t.NOMBRE_TIENDA}}
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cancelar</button>
                    <button type="button" v-on:click="marcar_productos_en_cero" v-bind:disabled="tiendas.length === 0"  class="btn btn-primary font-weight-bold">
                        Marcar a 0
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="modal" tabindex="-1" id="comentario" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Comentario</h5>
                <span aria-hidden="true">&times;</span>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group row">
                    <label class="col-3 col-form-label">Comentario: </label>
                        <div class="col-9">
                            <div class="input-group">
                                 <input v-model="comentario" class="form-control" type="text">
                            </div>							
                        </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" @click="guardar_comentario">Guardar</button>
            </div>
            </div>
        </div>
    </div> -->
    <!-- Seleccionar tiendas -->
    <div class="modal fade" id="select_tiendas" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="select_tiendas-label" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
                    <h5 class="modal-title">Seleccionar tiendas</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<i aria-hidden="true" class="ki ki-close"></i>
					</button>
				</div>
				<div class="modal-body">
                    <div class="checkbox-inline row">
                        <label v-for="tienda in tiendas_lista" class="checkbox checkbox-lg mr-0 mb-4 form-group col-md-4">
                            <input v-model="tiendas_seleccionadas" :value="tienda.TCLAVE" type="checkbox" />
                            <span></span>
                            {{tienda.TNOMBRE}}
                        </label>
                    </div>
				</div>
				<div class="modal-footer">
                    <button type="button" class="btn btn-primary" @click="selectAllTiendas">Seleccionar todas</button>
                    <button type="button" class="btn btn-primary" @click="deselectAllTiendas">Deseleccionar todas</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
		</div>
	</div>
</div>