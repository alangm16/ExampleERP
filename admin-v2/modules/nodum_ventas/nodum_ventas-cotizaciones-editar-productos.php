<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-1">
            <h6 class="text-dark mt-2 mb-2 mr-5">Editar productos</h6>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <span>
                Folio: <strong>{{codigo_orden}} </strong>
            </span>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
            <span>
                Cliente: <strong> {{nombre_cliente}} </strong>
            </span>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
            <span>
                Almacén: <strong>{{nombre_almacen}} </strong>
            </span>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
            <span>
                Fecha: <strong>{{fecha_lectura}} </strong>
            </span>
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
        </div>
        <!--end::Info-->
        <!--begin::Toolbar-->
        <div class="d-flex align-items-center">
            <!-- begin: Tool de parámetros de configuración-->
            <div class="dropdown dropdown-inline" data-toggle="tooltip" title="" data-placement="left"
                data-original-title="Opciones avanzadas">
                <a href="#" class="btn btn-sm btn-light-primary px-auto py-auto" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <span class="svg-icon svg-icon-primary svg-icon-md">
                        <!--begin::Svg Icon | path:assets/media/svg/icons/Files/File-plus.svg-->
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                            height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"></rect>
                                <path
                                    d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z"
                                    fill="#000000"></path>
                            </g>
                        </svg>
                        <!--end::Svg Icon-->
                    </span>
                </a>
                <div class="dropdown-menu p-0 m-0 dropdown-menu-md dropdown-menu-right py-1" x-placement="bottom-end"
                    style="position: absolute; transform: translate3d(-218px, 32px, 0px); top: 0px; left: 0px; will-change: transform;">
                    <!--begin::Navigation-->
                    <ul class="navi navi-hover py-5">
                        <li class="navi-item">
                            <a href="#" class="navi-link" @click="abrir_configuracion_descuentos">
                                <span class="navi-icon">
                                    <i class="flaticon2-percentage"></i>
                                </span>
                                <span class="navi-text">Descuentos</span>
                            </a>
                        </li>
                    </ul>
                    <!--end::Navigation-->
                </div>
            </div>
            <!-- end:   Tool de parámetros de configuración-->
            <a @click="abrir_modal_agregar_productos()"
                class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip"
                data-placement="top" data-original-title="Agregar mas productos a la cotización"> Agregar productos </a>
            <a @click="guardar_productos()"
                class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip"
                data-placement="top" data-original-title="Guardar la salida"> Guardar </a>
        </div>
        <!--end::Toolbar-->
    </div>

</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content"
    style="padding: 0px; position: relative; top: 5px;">
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container-fluid" v-cloak>
            <div class="row">
                <!--begin::Card-->
                <div class="card card-custom pb-4 " style="height: 80vh; width:100%; overflow-y: auto;">
                    <div class="card-header flex-wrap border-0 my-4 mx-4" style="padding: 0.5em; ">
                        <div class="pb-5">
                            <table id="tabla-productos-entrada"
                                class="table table-separate table-head-custom table-checkable">
                                <thead>
                                    <tr>
                                        <th style="width: 20%!important;"> PRODUCTO </th>
                                        <th style="width: 12%;">
                                            SOLICITADOS
                                            <span style="font-size: 1em; cursor: pointer" data-container="body"
                                                data-toggle="popover" data-placement="right" data-html="true"
                                                title="Columna: SOLICITADOS"
                                                data-content="Cantidad que el cliente solicitó en el pedido">
                                                <sup>?</sup>
                                            </span>
                                        </th>
                                        <th style="width: 18%;">
                                            PRECIO DE VENTA
                                            <span style="font-size: 1em; cursor: pointer" data-container="body"
                                                data-toggle="popover" data-placement="right" data-html="true"
                                                title="Columna: PRECIO" data-content="Precio de venta del producto">
                                                <sup>?</sup>
                                            </span>
                                        </th>
                                        <th style="width: 17%;">
                                            DESCUENTOS
                                            <span style="font-size: 1em; cursor: pointer" data-container="body"
                                                data-toggle="popover" data-placement="right" data-html="true"
                                                title="Columna: DESCUENTOS" data-content="
													- Por default el descuento se trata de forma porcentual sobre el precio de venta. <br>
													- Para cambiar entre la forma de descuento porcentual y fija (una cantidad efectiva en concreto), da clic en el botón de configuraciones y elige la opción de <strong> Descuentos </strong>
												">
                                                <sup>?</sup>
                                            </span>
                                        </th>
                                        <th style="width: 18%;">
                                            RESUMEN
                                        </th>
                                        <th style="width: 10%;">
                                            ACCIONES
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(producto, index) in lista_productos">
                                        <tr role="row" class="odd">
                                            <td>
                                                {{producto.NOMBRE_PRODUCTO}} <br>
                                                <span class="text-muted">{{producto.SKU}}</span>
                                            </td>

                                            <td>
                                                <input type="number"
                                                    @input="set_cantidad_salida(index, producto.CANTIDAD, producto.CANTIDAD)"
                                                    v-model="producto.CANTIDAD" min="0" :max="producto.EXISTENCIAS"
                                                    class="form-control" @change="forma_descuento ? set_descuento_efectivo(index, producto.DESCUENTO_EFECTIVO) : set_descuento_porcentual(index, producto.DESCUENTO_PORCENTUAL)">
                                                <span>En almacen: {{ producto.EXISTENCIAS || 'aun no definido' }}
                                                </span>
                                            </td>

                                            <td>
                                                <input @focus="selectAllText" v-model="producto.PRECIO_VENTA"
                                                    @input="set_precio_venta(index, producto.PRECIO_VENTA)" type="text"
                                                    min="0" step="0.01" class="form-control" @change="forma_descuento ? set_descuento_efectivo(index, producto.DESCUENTO_EFECTIVO) : set_descuento_porcentual(index, producto.DESCUENTO_PORCENTUAL)">
                                                <span>$ c/u</span>
                                            </td>

                                            <td v-if="!forma_descuento">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-secondary" type="button">%</button>
                                                    </div>
                                                    <input @focus="selectAllText"
                                                        @input="set_descuento_porcentual(index, producto.DESCUENTO_PORCENTUAL)"
                                                        type="number" v-model="producto.DESCUENTO_PORCENTUAL" min="0"
                                                        max="100" class="form-control">
                                                </div>
                                                <span> $ (-) {{producto.DESCUENTO_EFECTIVO}}</span>
                                            </td>
                                            <td v-else>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-secondary" type="button">$</button>
                                                    </div>
                                                    <input @focus="selectAllText"
                                                        @input="set_descuento_efectivo(index, producto.DESCUENTO_EFECTIVO)"
                                                        type="number" v-model="producto.DESCUENTO_EFECTIVO" min="0"
                                                        class="form-control">
                                                </div>
                                                <span> - {{producto.DESCUENTO_PORCENTUAL}} %</span>
                                            </td>

                                            <td>
                                                POR COBRAR: $
                                                {{parseFloat(producto.PRECIO_VENTA - producto.DESCUENTO_EFECTIVO).toFixed(2)}}
                                                c/u <br>
                                                TOTAL: $ {{ parseFloat(producto.MONTO_TOTAL).toFixed(2)}}
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group dropdown">
                                                    <button type="button"
                                                        class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
                                                        data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false">
                                                        Opciones
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <a class="dropdown-item"
                                                            @click="eliminar_producto(producto.ID, producto.ID_PRODUCTO)">Eliminar</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right"> <b> Productos solicitados </b> </td>
                                        <td> {{ total_productos }} </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right"> <b> Total </b> </td>
                                        <td> {{ parseFloat(total_monto).toLocaleString('es-MX', { style: 'currency', currency: 'MXN' }) }}
                                        </td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-configurar-descuentos" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Configuración de descuentos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="mb-4">
                        Clic en el switch para cambiar la forma en que se procesan los descuentos en los campos de la
                        columna <strong> DESCUENTOS </strong> o el descuento general
                    </label>
                    <div class="row">
                        <div class="col-12 mb-2 text-center">
                            <span
                                class="label label-xl label-inline label-light-primary"><strong>Descuento</strong></span>
                        </div>
                        <div class="col-4 my-auto text-right">
                            <span v-bind:class="!forma_descuento? 'text-success':''"> <strong>Tanto %</strong></span>
                        </div>
                        <div class="col-4 my-auto mx-auto">
                            <span class="switch switch-primary switch-doble-primary mx-auto">
                                <label class="mx-auto">
                                    <input type="checkbox" v-model="forma_descuento" checked="checked" />
                                    <span></span>
                                </label>
                            </span>
                        </div>
                        <div class="col-4 my-auto">
                            <span v-bind:class="forma_descuento? 'text-success':''"><strong>Valor $</strong></span>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-5">
                    <label class="mb-4">
                        Captura {{forma_descuento? 'una cantidad efectiva' : 'un porcentaje' }} si deseas aplicarlo como
                        descuento general, ten en cuenta que el valor debe ser
                        {{forma_descuento? 'como máximo el precio menor de todos los productos' : 'menor al 100%' }}.
                    </label>
                    <div class="row">
                        <div class="col-5 text-right my-auto">
                            <span class="pl-1"><strong>Descuento general:</strong></span>
                        </div>
                        <div class="col-7 my-auto">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <button class="btn btn-secondary"
                                        type="button">{{!forma_descuento? '%' : '$'}}</button>
                                </div>
                                <input @input="validar_descuento_general" type="number" class="form-control" min="0"
                                    placeholder="15" v-model="descuento_general">
                            </div>

                        </div>
                        <div class="col-12 my-2 mx-auto text-center">
                            <a class="btn btn-primary w-25" @click="aplicar_descuento_general"> Aplicar </a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Terminé</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal-->
<div class="modal fade" id="vue-modal-agregar-productos" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Agrega productos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="alert alert-custom alert-default w-100 text-center" role="alert">
                    <div class="alert-icon d-inline-block align-middle">
                        <span class="svg-icon svg-icon-primary svg-icon-xl">
                            <!--begin::Svg Icon | path:assets/media/svg/icons/Tools/Compass.svg-->
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M7.07744993,12.3040451 C7.72444571,13.0716094 8.54044565,13.6920474 9.46808594,14.1079953 L5,23 L4.5,18 L7.07744993,12.3040451 Z M14.5865511,14.2597864 C15.5319561,13.9019016 16.375416,13.3366121 17.0614026,12.6194459 L19.5,18 L19,23 L14.5865511,14.2597864 Z M12,3.55271368e-14 C12.8284271,3.53749572e-14 13.5,0.671572875 13.5,1.5 L13.5,4 L10.5,4 L10.5,1.5 C10.5,0.671572875 11.1715729,3.56793164e-14 12,3.55271368e-14 Z"
                                        fill="#000000" opacity="0.3" />
                                    <path
                                        d="M12,10 C13.1045695,10 14,9.1045695 14,8 C14,6.8954305 13.1045695,6 12,6 C10.8954305,6 10,6.8954305 10,8 C10,9.1045695 10.8954305,10 12,10 Z M12,13 C9.23857625,13 7,10.7614237 7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 C17,10.7614237 14.7614237,13 12,13 Z"
                                        fill="#000000" fill-rule="nonzero" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                    </div>
                    <div class="alert-text d-inline-block align-middle ml-3">Empieza la busqueda y agrega productos
                    </div>
                </div>
                <div class="w-100 text-center">
                    <div class="input-group w-50" style="display: inline-flex;">
                        <input type="search" v-model="busqueda" @input="buscar_productos()"
                            id="kt_subheader_search_form" placeholder="Busca por sku, nombre o descripción"
                            class="form-control">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"></rect>
                                            <path
                                                d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z"
                                                fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                            <path
                                                d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z"
                                                fill="#000000" fill-rule="nonzero"></path>
                                        </g>
                                    </svg>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <template v-if="todos_productos.length > 0">
                        <table id="tabla-productos" class="table table-separate table-head-custom table-checkable">
                            <thead>
                                <tr>
                                    <th style="width: 40%!important;"> Producto </th>
                                    <th style="width: 30%!important;"> Precio </th>
                                    <th style="width: 20%!important;"> Opciones </th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(producto, index) in todos_productos" role="row"
                                    class="odd">
                                    <tr role="row" class="odd">
                                        <td>
                                            {{producto.NOMBRE_PRODUCTO}}<br>
                                            <span class="text-muted">{{producto.SKU}}</span><br>
                                            <span class="text-muted">{{producto.DESCRIPCION}}</span>
                                        </td>
                                        <td>
                                            {{producto.PRECIO_REFERENCIA}}
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-light-primary"
                                                @click="agregar_productos(producto)">Agregar</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </template>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    @click="cerrar_modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Recibe por método POST la orden de entrada (medida de seguridad) -->
<script>
var global_id_cotizacion = '<?= $_POST['id_cotizacion'] ?? '' ?>';
</script>