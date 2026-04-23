<link href="assets/css/pages/wizard/wizard-6.css" rel="stylesheet" type="text/css" />
<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Generar factura</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
            <h6 class="text-dark mt-2 mb-2 mr-5">Emisor: {{ razon_social_emisor }}</h6>
		</div>

		<div class="d-flex align-items-center">
            <button  @click="guardar_actualizar_factura" class="btn btn-primary mx-2">{{id_factura != "" ? 'Actualizar' : 'Guardar'}}</button>
            <button  @click="show_modal_ver_previa('iframePreviewPdf2')" class="btn btn-primary mx-2">Vista previa</button>
            <button  @click="sella_factura('iframePreviewPdf')" class="btn btn-primary">Sellar</button>
		</div>
	</div>
</div>

<div class="content flex-column-fluid py-0" style="padding: 0px; position: relative; top: 5px;">
	<div class="container-fluid">
        <div id="kt_form_1">
            <div class="row">
                <div class="col-lg-12 gutter-b" data-app id="vue-datos-generales">
                    <!--begin::Card-->
                    <div class="card card-custom card-stretch shadow">
                        <div class="card-header min-h-50px">
                            <div class="card-title">
                                <span class="card-icon">
                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3"/>
                                                <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000"/>
                                                <rect fill="#000000" opacity="0.3" x="7" y="10" width="5" height="2" rx="1"/>
                                                <rect fill="#000000" opacity="0.3" x="7" y="14" width="9" height="2" rx="1"/>
                                            </g>
                                        </svg><!--end::Svg Icon-->
                                    </span>
                                </span>
                                <h3 class="card-label">Datos generales</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <div class="form-group">
                                        <label>Regimen fiscal<span class="text-danger">*</span></label>
                                        <v-autocomplete
                                            id="regimen_fiscal"
                                            v-model="regimen_fiscal"
                                            :items="list_regimen_fiscal"
                                            item-text="NOMBRE"
                                            item-value="CLAVE"
                                            outlined
                                            dense
                                            clearable
                                            placeholder="Selecciona una opción"
                                            :rules="[v => !!v || 'Seleccione un regimen fiscal']"
                                            ref="regimen_fiscal"
                                        ></v-autocomplete>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <div class="form-group">
                                        <label for="exampleSelect1">Codigo postal <span class="text-danger">*</span></label>
                                        <input type="text" name="codigo_postal" v-model="emiso_codigo_postal" class="form-control">
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <div class="form-group">
                                        <label for="exampleSelect1">Fecha de emision <span class="text-danger">*</span></label>
                                        <input type="date" name="fecha_emision" class="form-control" v-model="fecha_emision">
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <div class="form-group">
                                        <label>Tipo de factura<span class="text-danger">*</span></label>
                                            <v-autocomplete
                                                id="tipo_factura"
                                                v-model="tipo_factura"
                                                :items="list_tipos_comprobante"
                                                item-text="NOMBRE"
                                                item-value="CLAVE"
                                                outlined
                                                dense
                                                clearable
                                                placeholder="Selecciona una opción"
                                                :rules="[v => !!v || 'Seleccione un tipo de factura']"
                                                ref="tipo_factura"
                                                select-on-focus
                                            ></v-autocomplete>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <div class="form-group">
                                        <label>Forma de pago <span class="text-danger">*</span></label>
                                        <v-autocomplete
                                            id="forma_pago"
                                            v-model="forma_pago"
                                            :items="list_formas_pago"
                                            item-text="NOMBRE"
                                            item-value="CLAVE"
                                            outlined
                                            dense
                                            clearable
                                            placeholder="Selecciona una opción"
                                            :rules="[v => !!v || 'Seleccione una forma de pago']"
                                            ref="forma_pago"
                                        ></v-autocomplete>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-4 col-xl-2">
                                    <div class="form-group">
                                        <label>Metodo de pago <span class="text-danger">*</span></label>
                                        <v-autocomplete
                                            id="metodo_pago"
                                            v-model="metodo_pago"
                                            :items="list_metodos_pago"
                                            item-text="NOMBRE"
                                            item-value="CLAVE"
                                            outlined
                                            dense
                                            clearable
                                            placeholder="Selecciona una opción"
                                            :rules="[v => !!v || 'Seleccione un metodo de pago']"
                                            ref="metodo_pago"
                                        ></v-autocomplete>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 col-md-4 col-lg-3 col-xl-2">
                                    <div class="form-group">
                                        <label>Moneda <span class="text-danger">*</span></label>
                                        <v-autocomplete
                                            id="moneda"
                                            v-model="moneda"
                                            :items="list_modena"
                                            item-text="NOMBRE"
                                            item-value="CLAVE"
                                            outlined
                                            dense
                                            clearable
                                            placeholder="Selecciona una opción"
                                            :rules="[v => !!v || 'Seleccione una moneda']"
                                            ref="moneda"
                                        ></v-autocomplete>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4 col-lg-3 col-xl-2">
                                    <div class="form-group">
                                        <label>Tipo de cambio <span class="text-danger">*</span></label>
                                        <input type="text" name="tipo_cambio" class="form-control" v-model="tipo_cambio" placeholder="Tipo de cambio" :disabled="moneda == 'MXN'">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->
                    <!-- Formulario para enviar por método más seguro que permalink el id de la orden de entrada a cargar -->
                    <form id="form-factura_emitida" method="POST" action="" style="display:none;">
                        <input type="hidden" id="busqueda" name="busqueda" value="">
                    </form>
                    <!-- Fin form -->
                </div>
                <div class="col-xl-12 col-lg-12  gutter-b pt-0" data-app id="vue-datos-cliente">
                    <!--begin::Card-->
                    <div class="card card-custom card-stretch shadow">
                        <div class="card-header min-h-50px">
                            <div class="card-title">
                                <span class="card-icon">
                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"/>
                                                <path d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                <path d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z" fill="#000000" fill-rule="nonzero"/>
                                            </g>
                                        </svg><!--end::Svg Icon-->
                                    </span>
                                </span>
                                <h3 class="card-label">Datos del cliente</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="row col-12 d-flex justify-content-center">
                                    <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4">
                                        <div class="col-sm-12 col-md-12 col-lg-10 col-xl-10">
                                            <div class="form-group">
                                                <label>Cliente frecuente <span class="text-danger">*</span></label>
                                                <v-autocomplete
                                                    id="cliente_frecuente"
                                                    v-model="cliente_frecuente"
                                                    :items="list_clientes"
                                                    item-text="NOMBRE"
                                                    item-value="ID_CLIENTE_REGIMEN_FISCAL"
                                                    outlined
                                                    dense
                                                    clearable
                                                    placeholder="Selecciona una opción"
                                                    :rules="[v => !!v || 'Seleccione un cliente frecuente']"
                                                    ref="cliente_frecuente"
                                                ></v-autocomplete>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4">
                                        <div class="form-group col-sm-12 col-md-12 col-lg-10 col-xl-10" v-if="cliente_frecuente == 'otro'">
                                            <label for="exampleSelect1">RFC <span class="text-danger">*</span></label>
                                            <input type="text" name="rfc_cliente" v-model="rfc_cliente" class="form-control">
                                        </div>
                                        <div class="form-group col-sm-12 col-md-12 col-lg-10 col-xl-10">
                                            <label for="exampleSelect1">Nombre o razón Social <span class="text-danger">*</span></label>
                                            <input type="text" name="razon_social" v-model="razon_social" class="form-control" :disabled="!cliente_frecuente">
                                        </div>
                                        <div class="form-group col-sm-12 col-md-12 col-lg-10 col-xl-10">
                                            <label for="exampleSelect1">Codigo postal <span class="text-danger">*</span></label>
                                            <input type="number" name="codigo_posta_cliente" v-model="codigo_postal_cliente" class="form-control" :disabled="!cliente_frecuente">
                                        </div>
                                        <div class="col-sm-12 col-md-12 col-lg-10 col-xl-10">
                                            <div class="form-group">
                                                <label>Regimen fiscal<span class="text-danger">*</span></label>
                                                <v-autocomplete
                                                    :disabled="!cliente_frecuente"
                                                    id="regimen_fiscal_cliente"
                                                    v-model="regimen_fiscal_cliente"
                                                    :items="list_regimen_fiscal"
                                                    item-text="NOMBRE"
                                                    item-value="CLAVE"
                                                    outlined
                                                    dense
                                                    clearable
                                                    placeholder="Selecciona una opción"
                                                    :rules="[v => !!v || 'Seleccione un regimen fiscal']"
                                                    ref="regimen_fiscal_cliente"
                                                ></v-autocomplete>
                                            </div>
                                        </div>
                                        </div>
                                    <div class="col-sm-4 col-md-4 col-lg-4 col-xl-4">
                                        <div class="col-sm-12 col-md-12 col-lg-10 col-xl-10">
                                            <div class="form-group">
                                                <label>Uso de la factura<span class="text-danger">*</span></label>
                                                <v-autocomplete
                                                    :disabled="!regimen_fiscal_cliente"
                                                    id="uso_factura"
                                                    v-model="uso_factura"
                                                    :items="list_usos_cfdi"
                                                    item-text="NOMBRE"
                                                    item-value="CLAVE"
                                                    outlined
                                                    dense
                                                    clearable
                                                    placeholder="Selecciona una opción"
                                                    :rules="[v => !!v || 'Seleccione un uso de la factura']"
                                                    ref="uso_factura"
                                                ></v-autocomplete>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- 1111 -->
                    </div>
                    <!--end::Card-->
                </div>
                <div class="col-xl-12 col-lg-12  gutter-b pt-0" data-app id="vue-producto_servicio">
                    <!--begin::Card-->
                    <div class="card card-custom card-stretch shadow">
                        <div class="card-header min-h-50px">
                            <div class="card-title">
                                <span class="card-icon">
                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <path d="M10.8226874,8.36941377 L12.7324324,9.82298668 C13.4112512,8.93113547 14.4592942,8.4 15.6,8.4 C17.5882251,8.4 19.2,10.0117749 19.2,12 C19.2,13.9882251 17.5882251,15.6 15.6,15.6 C14.5814697,15.6 13.6363389,15.1780547 12.9574041,14.4447676 L11.1963369,16.075302 C12.2923051,17.2590082 13.8596186,18 15.6,18 C18.9137085,18 21.6,15.3137085 21.6,12 C21.6,8.6862915 18.9137085,6 15.6,6 C13.6507856,6 11.9186648,6.9294879 10.8226874,8.36941377 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                <path d="M8.4,18 C5.0862915,18 2.4,15.3137085 2.4,12 C2.4,8.6862915 5.0862915,6 8.4,6 C11.7137085,6 14.4,8.6862915 14.4,12 C14.4,15.3137085 11.7137085,18 8.4,18 Z" fill="#000000"/>
                                            </g>
                                        </svg><!--end::Svg Icon-->
                                    </span>
                                </span>
                                <h3 class="card-label">Producto y servicio</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <button  @click="show_modal_producto" class="btn btn-primary mx-2">Agregar</button>
                                    <button @click="show_modal_impuestos" class="btn btn-primary font-weight-bold">Otros impuestos</button>
                            </div>
                            <div class="row">
                                <div class="container-fluid px-0 mb-5">
                                    <div class="row my-5">
                                        <table class="table table-separate table-head-custom table-checkable" id="datatable-cuentas">
                                            <thead>
                                                <tr class="text-center">
                                                    <th>DESCRIPCIÓN</th>
                                                    <th>PRODUCTO O SERVICIO</th>
                                                    <th>UNIDAD</th>
                                                    <th>CANTIDAD</th>
                                                    <th>VALOR UNITARIO</th>
                                                    <th>IMPORTE</th>
                                                    <th>DESCUENTO</th>
                                                    <th>OBJETO DE IMPUESTO</th>
                                                    <th>ACCIONES</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="existen_productos">
                                                    <tr v-for="(producto, index) in list_productos" class="text-center" v-if="producto.ARCHIVADO == 0">
                                                        <td>
                                                            {{ producto.DESCRIPCION }}
                                                        </td>
                                                        <td>
                                                            {{ producto.NOMBRE_PRODUCTO_SERVICIO }}
                                                        </td>
                                                        <td>
                                                            {{ producto.UNIDAD }}
                                                        </td>
                                                        <td>
                                                            {{ producto.CANTIDAD }}
                                                        <td>
                                                            {{ producto.VALOR_UNITARIO }}
                                                        <td>
                                                            {{ producto.IMPORTE }}
                                                        </td>
                                                        <td>
                                                            {{ producto.DESCUENTO }}
                                                        </td>
                                                        <td>
                                                            {{ producto.OBJETO_IMPUESTO }}
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="btn-group dropdown">
                                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    Opciones
                                                                </button>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <a class="dropdown-item" @click="editar_producto(index)" >Editar</a>
                                                                    <a class="dropdown-item" @click="eliminar_producto(index)" >Eliminar</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td colspan="14" class="text-center">
                                                            <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                                            <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegurese de haber agregado productos o servicios.</h5>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="separator separator-solid separator-border-5"></div>
                            <div v-if="list_productos.length > 0">
                                <h3 class=" text-dark font-weight-bold my-5">Totales</h3>
                                <div class="row d-flex justify-content-center ">
                                    <div class="row row-paddingless mt-5 mb-5">
                                        <!--begin::Item-->
                                        <div class="col-sm-6 col-md-2 col-lg-2">
                                            <div class="d-flex align-items-center mr-2">
                                                <!--begin::Symbol-->
                                                <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                    <div class="symbol-label">
                                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <circle fill="#000000" opacity="0.3" cx="20.5" cy="12.5" r="1.5"/>
                                                                    <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 6.500000) rotate(-15.000000) translate(-12.000000, -6.500000) " x="3" y="3" width="18" height="7" rx="1"/>
                                                                    <path d="M22,9.33681558 C21.5453723,9.12084552 21.0367986,9 20.5,9 C18.5670034,9 17,10.5670034 17,12.5 C17,14.4329966 18.5670034,16 20.5,16 C21.0367986,16 21.5453723,15.8791545 22,15.6631844 L22,18 C22,19.1045695 21.1045695,20 20,20 L4,20 C2.8954305,20 2,19.1045695 2,18 L2,6 C2,4.8954305 2.8954305,4 4,4 L20,4 C21.1045695,4 22,4.8954305 22,6 L22,9.33681558 Z" fill="#000000"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon-->
                                                        </span>
                                                    </div>
                                                </div>
                                                <!--end::Symbol-->
                                                <!--begin::Title-->
                                                <div>
                                                    <div class="font-size-sm text-muted font-weight-bold">Subtotal</div>
                                                    <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{global_numero_a_moneda_mxn(subtotal_general)}}</div>
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                        </div>
                                        <!--end::Item-->
                                        <!--begin::Item-->
                                        <div class="col-sm-6 col-md-2 col-lg-2">
                                            <div class="d-flex align-items-center mr-2">
                                                <!--begin::Symbol-->
                                                <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                    <div class="symbol-label">
                                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <polygon fill="#000000" opacity="0.3" points="12 20.0218549 8.47346039 21.7286168 6.86905972 18.1543453 3.07048824 17.1949849 4.13894342 13.4256452 1.84573388 10.2490577 5.08710286 8.04836581 5.3722735 4.14091196 9.2698837 4.53859595 12 1.72861679 14.7301163 4.53859595 18.6277265 4.14091196 18.9128971 8.04836581 22.1542661 10.2490577 19.8610566 13.4256452 20.9295118 17.1949849 17.1309403 18.1543453 15.5265396 21.7286168"/>
                                                                    <polygon fill="#000000" points="14.0890818 8.60255815 8.36079737 14.7014391 9.70868621 16.049328 15.4369707 9.950447"/>
                                                                    <path d="M10.8543431,9.1753866 C10.8543431,10.1252593 10.085524,10.8938719 9.13585777,10.8938719 C8.18793881,10.8938719 7.41737243,10.1252593 7.41737243,9.1753866 C7.41737243,8.22551387 8.18793881,7.45690126 9.13585777,7.45690126 C10.085524,7.45690126 10.8543431,8.22551387 10.8543431,9.1753866" fill="#000000" opacity="0.3"/>
                                                                    <path d="M14.8641422,16.6221564 C13.9162233,16.6221564 13.1456569,15.8535438 13.1456569,14.9036711 C13.1456569,13.9520555 13.9162233,13.1851857 14.8641422,13.1851857 C15.8138085,13.1851857 16.5826276,13.9520555 16.5826276,14.9036711 C16.5826276,15.8535438 15.8138085,16.6221564 14.8641422,16.6221564 Z" fill="#000000" opacity="0.3"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon-->
                                                        </span>
                                                    </div>
                                                </div>
                                                <!--end::Symbol-->
                                                <!--begin::Title-->
                                                <div>
                                                    <div class="font-size-sm text-muted font-weight-bold">Descuento</div>
                                                    <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{global_numero_a_moneda_mxn(descuento_general)}}</div>
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-3 col-lg-3">
                                            <div class="d-flex align-items-center mr-2">
                                                <!--begin::Symbol-->
                                                <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                    <div class="symbol-label">
                                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z" fill="#000000" opacity="0.3" transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) "/>
                                                            <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z" fill="#000000"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                    </div>
                                                </div>
                                                <!--end::Symbol-->
                                                <!--begin::Title-->
                                                <div>
                                                    <div class="font-size-sm text-muted font-weight-bold">Impuestos trasladado</div>
                                                    <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{global_numero_a_moneda_mxn(impuestos_trasladados)}}</div>
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-3 col-lg-3">
                                            <div class="d-flex align-items-center mr-2">
                                                <!--begin::Symbol-->
                                                <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                    <div class="symbol-label">
                                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z" fill="#000000" opacity="0.3" transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) "/>
                                                            <path d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z" fill="#000000"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                    </div>
                                                </div>
                                                <!--end::Symbol-->
                                                <!--begin::Title-->
                                                <div>
                                                    <div class="font-size-sm text-muted font-weight-bold">Impuestos retenidos</div>
                                                    <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{global_numero_a_moneda_mxn(impuestos_retenidos)}}</div>
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-2 col-lg-2">
                                            <div class="d-flex align-items-center mr-2">
                                                <!--begin::Symbol-->
                                                <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                    <div class="symbol-label">
                                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <rect fill="#000000" opacity="0.3" x="11.5" y="2" width="2" height="4" rx="1"/>
                                                                    <rect fill="#000000" opacity="0.3" x="11.5" y="16" width="2" height="5" rx="1"/>
                                                                    <path d="M15.493,8.044 C15.2143319,7.68933156 14.8501689,7.40750104 14.4005,7.1985 C13.9508311,6.98949895 13.5170021,6.885 13.099,6.885 C12.8836656,6.885 12.6651678,6.90399981 12.4435,6.942 C12.2218322,6.98000019 12.0223342,7.05283279 11.845,7.1605 C11.6676658,7.2681672 11.5188339,7.40749914 11.3985,7.5785 C11.2781661,7.74950085 11.218,7.96799867 11.218,8.234 C11.218,8.46200114 11.2654995,8.65199924 11.3605,8.804 C11.4555005,8.95600076 11.5948324,9.08899943 11.7785,9.203 C11.9621676,9.31700057 12.1806654,9.42149952 12.434,9.5165 C12.6873346,9.61150047 12.9723317,9.70966616 13.289,9.811 C13.7450023,9.96300076 14.2199975,10.1308324 14.714,10.3145 C15.2080025,10.4981676 15.6576646,10.7419985 16.063,11.046 C16.4683354,11.3500015 16.8039987,11.7268311 17.07,12.1765 C17.3360013,12.6261689 17.469,13.1866633 17.469,13.858 C17.469,14.6306705 17.3265014,15.2988305 17.0415,15.8625 C16.7564986,16.4261695 16.3733357,16.8916648 15.892,17.259 C15.4106643,17.6263352 14.8596698,17.8986658 14.239,18.076 C13.6183302,18.2533342 12.97867,18.342 12.32,18.342 C11.3573285,18.342 10.4263378,18.1741683 9.527,17.8385 C8.62766217,17.5028317 7.88033631,17.0246698 7.285,16.404 L9.413,14.238 C9.74233498,14.6433354 10.176164,14.9821653 10.7145,15.2545 C11.252836,15.5268347 11.7879973,15.663 12.32,15.663 C12.5606679,15.663 12.7949989,15.6376669 13.023,15.587 C13.2510011,15.5363331 13.4504991,15.4540006 13.6215,15.34 C13.7925009,15.2259994 13.9286662,15.0740009 14.03,14.884 C14.1313338,14.693999 14.182,14.4660013 14.182,14.2 C14.182,13.9466654 14.1186673,13.7313342 13.992,13.554 C13.8653327,13.3766658 13.6848345,13.2151674 13.4505,13.0695 C13.2161655,12.9238326 12.9248351,12.7908339 12.5765,12.6705 C12.2281649,12.5501661 11.8323355,12.420334 11.389,12.281 C10.9583312,12.141666 10.5371687,11.9770009 10.1255,11.787 C9.71383127,11.596999 9.34650161,11.3531682 9.0235,11.0555 C8.70049838,10.7578318 8.44083431,10.3968355 8.2445,9.9725 C8.04816568,9.54816454 7.95,9.03200304 7.95,8.424 C7.95,7.67666293 8.10199848,7.03700266 8.406,6.505 C8.71000152,5.97299734 9.10899753,5.53600171 9.603,5.194 C10.0970025,4.85199829 10.6543302,4.60183412 11.275,4.4435 C11.8956698,4.28516587 12.5226635,4.206 13.156,4.206 C13.9160038,4.206 14.6918294,4.34533194 15.4835,4.624 C16.2751706,4.90266806 16.9686637,5.31433061 17.564,5.859 L15.493,8.044 Z" fill="#000000"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon-->
                                                        </span>
                                                    </div>
                                                </div>
                                                <!--end::Symbol-->
                                                <!--begin::Title-->
                                                <div>
                                                    <div class="font-size-sm text-muted font-weight-bold">Total</div>
                                                    <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{global_numero_a_moneda_mxn(total_general)}}</div>
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                        </div>
                                        <!--end::Widget Item-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Start of Modal Producto-->
<div class="modal fade" id="vue-modal-producto" v-cloak>
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo-productos" class="modal-title">Agregar producto y servicio</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
            <div class="modal-body">
                <div class="container-fluid" id="form_modal">
                    <div class="row">
                        <div class="pb-0 col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label>Descripción detallada<span class="text-danger">*</span></label>
                                <input type="text" v-model="descripcion_detallada" name="decripcion_detallada" class="form-control" placeholder="ej. Desarrollo de software">
                            </div>
                        </div>
                        <div class="pb-0 col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label>Producto o servicio<span class="text-danger">*</span></label>
                                <v-autocomplete
                                    v-model="clave_producto_servicio"
                                    :items="list_claves_producto_servicio"
                                    item-text="DESCRIPCION"
                                    item-value="CLAVE"
                                    outlined
                                    dense
                                    clearable
                                    placeholder="Selecciona una opción"
                                    :rules="[v => !!v || 'Seleccione un producto o servicio']"
                                    ref="clave_producto_servicio"
                                    :search-input.sync="search_producto_servicio"
                                    @update:search-input="busqueda_producto_servicio"
                                    no-data-text="No se encontraron resultados"
                                ></v-autocomplete>
                            </div>
                        </div>
                        <div class="pb-0 col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label>Unidad de medida<span class="text-danger">*</span></label>
                                <v-autocomplete
                                    v-model="unidad_medida"
                                    :items="list_unidades_medida"
                                    item-text="NOMBRE"
                                    item-value="CLAVE"
                                    outlined
                                    dense
                                    clearable
                                    placeholder="Selecciona una opción"
                                    :rules="[v => !!v || 'Seleccione una unidad de medida']"
                                    ref="unidad_medida"
                                ></v-autocomplete>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="pb-0 col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label>Cantidad<span class="text-danger">*</span></label>
                                <input type="number" v-model="cantidad" name="cantidad_producto" @blur="revisar_formato_entrada('cantidad')" @click="seleccionar_contenido($event)" min="0" class="form-control" placeholder="ej. 10">
                            </div>
                        </div>
                        <div class="pb-0 col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label>Valor unitario<span class="text-danger">*</span></label>
                                <input type="number" v-model="valor_unitario" name="valor_unitario" @blur="revisar_formato_entrada('valor_unitario')" @click="seleccionar_contenido($event)" class="form-control" min="0" placeholder="ej. 100.00">
                            </div>
                        </div>
                        <div class="pb-0 col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label>Importe<span class="text-danger">*</span></label>
                                <input type="number" v-model="importe" min="0" class="form-control" placeholder="ej. 1000.00" readonly name="importe">
                                <small class="form-text text-muted">Importe total (cantidad * valor unitario - descuento).</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="pb-0 col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label>Descuento</label>
                                <input type="number" v-model="descuento" @blur="revisar_formato_entrada('descuento')" @click="seleccionar_contenido($event)" min="0" step="0.01" class="form-control">
                            </div>
                        </div>
                        <div class="pb-0 col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label>Número de identificación</label>
                                <input type="text" v-model="numero_identificacion" maxlength="100" class="form-control" placeholder="ej. ABC123">
                            </div>
                        </div>
                        <div class="pb-0 col-12 col-md-4">
                            <div class="form-group mb-0">
                                <label>Objeto impuesto<span class="text-danger">*</span></label>
                                <v-autocomplete
                                    v-model="objeto_impuesto"
                                    :items="list_objeto_impuesto"
                                    item-text="DESCRIPCION"
                                    item-value="CLAVE"
                                    outlined
                                    dense
                                    clearable
                                    placeholder="Selecciona una opción"
                                    :rules="[v => !!v || 'Seleccione un objeto impuesto']"
                                    ref="objeto_impuesto"
                                ></v-autocomplete>
                            </div>
                        </div>
                    </div>
                    <div v-if="objeto_impuesto === '02'" class="row d-flex justify-content-center">
                        <div class="dropdown-divider"></div>
                            <div class="row d-flex justify-content-center">
                                <div class="pb-0 col-4 form-group" v-for="(impuesto, index) in list_impuestos">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <span class="bullet bullet-bar bg-primary align-self-stretch mr-2"></span>
                                        <div class="d-flex flex-column">
                                            <label class="checkbox">
                                                <input type="checkbox" name="impuestos" :value="impuesto" v-model="impuesto_select"  @change="impuesto_select[index] == undefined || impuesto_select[index] == null ? actualizar_tipo_iva('') : ''"/>
                                                <span></span>
                                                <p class="font-weight-bold text-dark-75 font-size-lg m-auto px-2">
                                                    {{ impuesto.DESCRIPCION }}
                                                </p>
                                            </label>
                                        </div>
                                        
                                    </div>
                                    <div class="form-group text-center">
                                        <label class="d-block font-weight-bold">IVA trasladado</label>
                                        <div class="checkbox-inline d-flex justify-content-center checkbox">
                                            <label class="checkbox" :class="tipo_iva === 'EXENTO' || (impuesto_select[index] == undefined || impuesto_select[index] == null) ? 'checkbox-disabled' : ''">
                                                <input type="checkbox" name="tipo_iva" :checked="tipo_iva === 'Tasa'" @change="actualizar_tipo_iva('Tasa')" :disabled="tipo_iva =='EXENTO' || (impuesto_select[index] == undefined || impuesto_select[index] == null)"/>
                                                <span></span>
                                                Tasa
                                            </label>
                                            <!-- <label class="checkbox" :class="tipo_iva === 'Tasa' || (impuesto_select[index] == undefined || impuesto_select[index] == null) ? 'checkbox-disabled' : ''">
                                                <input type="checkbox" name="Checkboxes2" :checked="tipo_iva === 'EXENTO'" @change="actualizar_tipo_iva('EXENTO')" :disabled="tipo_iva =='Tasa' || (impuesto_select[index] == undefined || impuesto_select[index] == null)"/>
                                                <span></span>
                                                Exento
                                            </label> -->
                                        </div>
                                    </div>
                                    <div class="form-group mb-0">
                                        <label>Base<span class="text-danger">*</span></label>
                                        <input type="text" v-model="importe_base_iva" name="importe_base_iva" class="form-control" :disabled="tipo_iva == null">
                                    </div>
                                    <div class="form-group mb-0">
                                        <label>Valor<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <select v-model="valor_iva" class="form-control" name="valor_iva" :disabled="tipo_iva === null">
                                                <option v-for="iva in list_impuestos_tasa_cuota" :value="iva.VALOR_MAXIMO" >
                                                    {{ iva.VALOR_MAXIMO }}</option>
                                            </select>
                                            <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mb-0">
                                        <label>Importe<span class="text-danger">*</span></label>
                                        <input type="text" v-model="importe_iva" class="form-control" disabled>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button @click="guardar_producto()" class="btn btn-primary font-weight-bold">Guardar</button>
            </div>
        </div>
    </div>
</div>

<!-- Start of Modal Impuestos -->
<div class="modal fade" id="vue-modal-impuestos">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modal-titulo" class="modal-title">Agregar impuestos locales</h5>
                <button type="button" class="close" data-dismiss="modal"><i aria-hidden="true" class="ki ki-close"></i></button>
            </div>
            <div class="modal-body">
                <div class="container-fluid" id="form_modal_impuestos">
                    <div class="row">
                        <div class="col-12" style="padding: 0px;">
                            <div class="form-group mb-0">
                                <div class="d-flex align-items-center">
                                    <span class="bullet bullet-bar bg-primary align-self-stretch mr-2"></span>
                                    <div class="d-flex flex-column">
                                        <h6>Retenciones locales</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container">
                            <div class="row" style="margin: 10px" v-show="agregar_retencion_local === false">
                                <div>
                                    <button @click="agregar_retencion_local = true" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                            <div class="col-12" v-show="agregar_retencion_local === true">
                                <div class="row">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group mb-0">
                                            <label>Impuesto o derecho local retenido<span class="text-danger">*</span></label>
                                            <input type="text" v-model="impuesto_retenido" name="impuesto_retenido" class="form-control" placeholder="ej. Impuesto sobre ventas">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label>Porcentaje de retención<span class="text-danger">*</span></label>
                                            <div class="input-group">
                                            <input type="number" v-model="porcentaje_retencion" name="porcentaje_retencion" :min="0" :max="100" step="0.1" class="form-control" @input="porcentaje_retencion = Math.min(100, Math.max(0, porcentaje_retencion))" placeholder="ej. 5%"/>
                                            <div class="input-group-append"><span class="input-group-text">%</span></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="form-group mb-0">
                                            <label>Monto Trasladado<span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" v-model="monto_local_retenido" name="monto_local_retenido" class="form-control" placeholder="ej. 1000">
                                                <div class="input-group-append">
                                                        <span class="input-group-text">$</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 10px; margin-left: 1px; margin-bottom: 10px;">
                                    <div>
                                        <button @click="guardar_retencion_local()" class="btn btn-primary" style="margin-right: 10px;">Guardar</button>
                                    </div>
                                    <div>
                                        <button @click="agregar_retencion_local = false; limpiar_form()" class="btn btn-light-primary font-weight-bold">Cancelar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12" v-show="list_impuestos_retenidos.length > 0">
                                <div class="row" v-for="(impuesto, index) in list_impuestos_retenidos" :key="index" v-if="impuesto.ARCHIVADO == '0'">
                                    <div class="col-12 col-md-4">
                                        <div class="form-group mb-0">
                                            <label v-show="index === 0">Impuesto o derecho local retenido<span class="text-danger">*</span></label>
                                            <input type="text" v-model="impuesto.IMPUESTO" name="impuesto_derecho_retenido" class="form-control" :disabled="true">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group mb-0">
                                            <label v-show="index === 0">Porcentaje de retención<span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" v-model="impuesto.PORCENTAJE" name="porcentaje_retencion_local" class="form-control" :disabled="true">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group mb-0">
                                            <label v-show="index === 0">Monto retenido<span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="text" v-model="impuesto.MONTO" name="monto_retenido" class="form-control" :disabled="true">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">$</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <div class="form-group mb-0">
                                            <label v-show="index === 0">Opciones</label>
                                            <div class="btn-group dropdown w-100">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle w-100" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    Opciones
                                                </button>
                                                <div class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item" @click="editar_retencion(index)">Editar</a>
                                                    <a class="dropdown-item" @click="eliminar_retencion(index)">Eliminar</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 separator separator-solid py-0" v-if="list_impuestos_retenidos.length > 0"></div>
                            <div class="col-12">
                                <div class="row d-flex justify-content-center">
                                    <div class="row row-paddingless mt-5 mb-5" style="margin-top: 0px; margin-bottom: 0px">
                                        <!--begin::Item-->
                                        <div class="col-sm-6 col-md-6 col-lg-6">
                                            <div class="d-flex align-items-center mr-2">
                                                <!--begin::Symbol-->
                                                <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                    <div class="symbol-label">
                                                        <span class="svg-icon svg-icon-primary svg-icon-2x">
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <circle fill="#000000" opacity="0.3" cx="20.5" cy="12.5" r="1.5"/>
                                                                    <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 6.500000) rotate(-15.000000) translate(-12.000000, -6.500000) " x="3" y="3" width="18" height="7" rx="1"/>
                                                                    <path d="M22,9.33681558 C21.5453723,9.12084552 21.0367986,9 20.5,9 C18.5670034,9 17,10.5670034 17,12.5 C17,14.4329966 18.5670034,16 20.5,16 C21.0367986,16 21.5453723,15.8791545 22,15.6631844 L22,18 C22,19.1045695 21.1045695,20 20,20 L4,20 C2.8954305,20 2,19.1045695 2,18 L2,6 C2,4.8954305 2.8954305,4 4,4 L20,4 C21.1045695,4 22,4.8954305 22,6 L22,9.33681558 Z" fill="#000000"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon-->
                                                        </span>
                                                    </div>
                                                </div>
                                                <!--end::Symbol-->
                                                <!--begin::Title-->
                                                <div>
                                                    <div class="font-size-sm text-muted font-weight-bold">Monto total retenido</div>
                                                    <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{global_numero_a_moneda_mxn(monto_total_retenido)}}</div>
                                                </div>
                                                <!--end::Title-->
                                            </div>
                                        </div>
                                        <!--end::Item-->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12" style="padding: 0px; margin-top: 20px;">
                            <div class="form-group mb-0">
                                <div class="d-flex align-items-center">
                                    <span class="bullet bullet-bar bg-primary align-self-stretch mr-2"></span>
                                    <div class="d-flex flex-column">
                                        <h6>Traslados locales</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="container">
                            <div class="row" style="margin: 10px" v-show="agregar_traslado_local === false">
                                <div>
                                    <button @click="agregar_traslado_local = true" class="btn btn-primary">Agregar</button>
                                </div>
                            </div>
                            <div class="col-12" v-show="agregar_traslado_local === true">
                            <div class="row">
                                <div class="col-12 col-md-4">
                                    <div class="form-group mb-0">
                                        <label>Impuesto o derecho local trasladado<span class="text-danger">*</span></label>
                                        <input type="text" v-model="impuesto_trasladado" name="impuesto_trasladado" class="form-control" placeholder="ej. IVA">
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group">
                                        <label>Porcentaje de traslado<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number" v-model="porcentaje_traslado" name="porcentaje_trasladado" :min="0" :max="100" step="0.1" class="form-control" @input="porcentaje_traslado = Math.min(100, Math.max(0, porcentaje_traslado))" placeholder="ej. 16%">
                                            <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="form-group mb-0">
                                        <label>Monto trasladado<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" v-model="monto_local_trasladado" name="monto_local_trasladado" class="form-control" placeholder="ej. 1000">
                                            <div class="input-group-append">
                                                <span class="input-group-text">$</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 10px; margin-left: 1px; margin-bottom: 10px;">
                                <div>
                                    <button @click="guardar_traslado_local()" class="btn btn-primary" style="margin-right: 10px;">Guardar</button>
                                </div>
                                <div>
                                    <button @click="agregar_traslado_local = false; limpiar_form_traslado()" class="btn btn-light-primary font-weight-bold">Cancelar</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-12" v-show="list_impuestos_trasladados.length > 0">
                            <div class="row" v-for="(impuesto, index) in list_impuestos_trasladados" :key="index" v-if="impuesto.ARCHIVADO == '0'">
                                <div class="col-12 col-md-4">
                                    <div class="form-group mb-0">
                                        <label v-show="index === 0">Impuesto o derecho local trasladado<span class="text-danger">*</span></label>
                                        <input type="text" v-model="impuesto.IMPUESTO" name="impuesto_derecho_trasladado" class="form-control" :disabled="true">
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group mb-0">
                                        <label v-show="index === 0">Porcentaje de traslado<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" v-model="impuesto.PORCENTAJE" name="porcentaje_traslado_local" class="form-control" :disabled="true">
                                            <div class="input-group-append">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <div class="form-group mb-0">
                                        <label v-show="index === 0">Monto trasladado<span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" v-model="impuesto.MONTO" name="monto_trasladado" class="form-control" :disabled="true">
                                            <div class="input-group-append">
                                                <span class="input-group-text">$</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2">
                                    <div class="form-group mb-0">
                                        <label v-show="index === 0">Opciones</label>
                                        <div class="btn-group dropdown w-100">
                                            <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle w-100" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Opciones
                                            </button>
                                            <div class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" @click="editar_traslado(index)">Editar</a>
                                                <a class="dropdown-item" @click="eliminar_traslado(index)">Eliminar</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 separator separator-solid py-0" v-if="list_impuestos_trasladados.length > 0"></div>
                        <div class="col-12">
                            <div class="row d-flex justify-content-center">
                                <div class="row row-paddingless mt-5 mb-5" style="margin-top: 0px; margin-bottom: 0px">
                                    <!--begin::Item-->
                                    <div class="col-sm-6 col-md-6 col-lg-6">
                                        <div class="d-flex align-items-center mr-2">
                                            <!--begin::Symbol-->
                                            <div class="symbol symbol-45 symbol-light-primary mr-4 flex-shrink-0">
                                                <div class="symbol-label">
                                                    <span class="svg-icon svg-icon-primary svg-icon-2x">
                                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <circle fill="#000000" opacity="0.3" cx="20.5" cy="12.5" r="1.5"/>
                                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 6.500000) rotate(-15.000000) translate(-12.000000, -6.500000) " x="3" y="3" width="18" height="7" rx="1"/>
                                                                <path d="M22,9.33681558 C21.5453723,9.12084552 21.0367986,9 20.5,9 C18.5670034,9 17,10.5670034 17,12.5 C17,14.4329966 18.5670034,16 20.5,16 C21.0367986,16 21.5453723,15.8791545 22,15.6631844 L22,18 C22,19.1045695 21.1045695,20 20,20 L4,20 C2.8954305,20 2,19.1045695 2,18 L2,6 C2,4.8954305 2.8954305,4 4,4 L20,4 C21.1045695,4 22,4.8954305 22,6 L22,9.33681558 Z" fill="#000000"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon-->
                                                    </span>
                                                </div>
                                            </div>
                                                <!--end::Symbol-->
                                                <!--begin::Title-->
                                            <div>
                                                <div class="font-size-sm text-muted font-weight-bold">Monto total trasladado</div>
                                                <div class="font-size-lg text-dark-75 font-weight-bolder mt-1">{{global_numero_a_moneda_mxn(monto_total_trasladado)}}</div>
                                            </div>
                                                <!--end::Title-->
                                        </div>
                                    </div>
                                        <!--end::Item-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            <div class="modal-footer">
                <div>
                    <button class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-ver-pdf" tabindex="-1" role="dialog" aria-labelledby="modal-titulo" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Vista previa de la factura</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body" style="background-color: none;">
                <!-- Aquí se muestra el iframe para la vista previa del PDF -->
                <iframe id="iframePreviewPdf2" width="100%" height="650" frameborder="0"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Start of Modal PDF -->


<div class="modal fade" id="modal-sellar-factura" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog  modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-titulo">Sellar factura</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <!--begin::Entry-->
                <div class="d-flex flex-column-fluid">
                    <!--begin::Container-->
                    <div class="container py-3 px-0">
                        <div class="card card-custom">
                            <div class="card-body p-0">
                                <!--begin::Wizard 6-->
                                <div class="wizard wizard-6 d-flex flex-column flex-lg-row flex-column-fluid" id="kt_wizard">
                                    <!--begin::Container-->
                                    <div class="wizard-content d-flex flex-column mx-auto w-100 w-sm-400px w-md-450px w-lg-950px">
                                        <!--begin::Nav-->
                                        <div class="d-flex flex-column-auto flex-column">
                                            <!--begin: Wizard Nav-->
                                            <div class="wizard-nav  d-flex flex-column align-items-center align-items-lg-center">
                                                <!--begin::Wizard Steps-->
                                                <div class="wizard-steps d-flex flex-column flex-lg-row">
                                                    <!--begin::Wizard Step 1 Nav-->
                                                    <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step" data-wizard-state="current">
                                                        <div class="wizard-wrapper">
                                                            <div class="wizard-icon mx-1">
                                                                <i class="wizard-check ki ki-check"></i>
                                                                <span class=" wizard-number svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\File.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24"/>
                                                                        <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                        <rect fill="#000000" x="6" y="11" width="9" height="2" rx="1"/>
                                                                        <rect fill="#000000" x="6" y="15" width="5" height="2" rx="1"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon--></span>
                                                                <!-- <span class="wizard-number">1</span> -->
                                                            </div>
                                                            <div class="wizard-label mr-1">
                                                                <h3 class="wizard-title mb-0">Vista previa</h3>
                                                                <div class="wizard-desc">PDF de la factura</div>
                                                                
                                                            </div>
                                                            <span class="svg-icon">
                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24" />
                                                                        <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                        <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <!--end::Wizard Step 1 Nav-->
                                                    <!--begin::Wizard Step 2 Nav-->
                                                    <div class="wizard-step flex-grow-1 flex-basis-0" data-wizard-type="step">
                                                        <div class="wizard-wrapper">
                                                            <div class="wizard-icon mx-1">
                                                                <i class="wizard-check ki ki-check"></i>
                                                                    <span class="wizard-number svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Protected-file.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                            <polygon points="0 0 24 0 24 24 0 24"/>
                                                                            <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                            <path d="M14.5,12 C15.0522847,12 15.5,12.4477153 15.5,13 L15.5,16 C15.5,16.5522847 15.0522847,17 14.5,17 L9.5,17 C8.94771525,17 8.5,16.5522847 8.5,16 L8.5,13 C8.5,12.4477153 8.94771525,12 9.5,12 L9.5,11.5 C9.5,10.1192881 10.6192881,9 12,9 C13.3807119,9 14.5,10.1192881 14.5,11.5 L14.5,12 Z M12,10 C11.1715729,10 10.5,10.6715729 10.5,11.5 L10.5,12 L13.5,12 L13.5,11.5 C13.5,10.6715729 12.8284271,10 12,10 Z" fill="#000000"/>
                                                                        </g>
                                                                    </svg><!--end::Svg Icon--></span>
                                                                <!-- <span class="wizard-number">2</span> -->
                                                            </div>
                                                            <div class="wizard-label mr-1">
                                                                <h3 class="wizard-title mb-0">Sellado</h3>
                                                                <div class="wizard-desc">Agregar sello digital</div>
                                                            </div>
                                                            <!-- <span class="svg-icon">
                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24" />
                                                                        <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                        <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                    </g>
                                                                </svg>
                                                            </span> -->
                                                        </div>
                                                    </div>
                                                    <!--end::Wizard Step 2 Nav-->
                                                </div>
                                                <!--end::Wizard Steps-->
                                            </div>
                                            <!--end: Wizard Nav-->
                                        </div>
                                        <!--end::Nav-->
                                        <!--begin::Form-->
                                        <form class="px-10" novalidate="novalidate" id="kt_wizard_form">
                                            <!--begin: Wizard Step 1-->
                                            <div class="pb-5" data-wizard-type="step-content" data-wizard-state="current">
                                                <!--begin::Title-->
                                                <div class="pt-lg-0 pt-5 pb-5 text-center text-md-left" style="overflow: auto; max-height: 550px;">
                                                    <iframe id="iframePreviewPdf" width="100%" height="550" frameborder="0" ></iframe>
                                                </div>
                                                <!--begin::Title-->
                                            </div>
                                            <!--end: Wizard Step 1-->
                                            <!--begin: Wizard Step 2-->
                                            <div class="pb-5" data-wizard-type="step-content">
                                                <!--begin::Title-->
                                                <div class="pt-lg-0 pt-5 pb-5 text-center text-md-left">
													<h3 class="font-weight-bolder text-dark font-size-h4">¡Casi listo!</h3>
													<div class="text-muted font-weight-bold font-size-h5">Revisa los datos y da click en sellar</div>
												</div>
                                                <h4 class="font-weight-bolder mb-3">
													<span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Settings4.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
														<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
															<rect x="0" y="0" width="24" height="24"/>
															<path d="M18.6225,9.75 L18.75,9.75 C19.9926407,9.75 21,10.7573593 21,12 C21,13.2426407 19.9926407,14.25 18.75,14.25 L18.6854912,14.249994 C18.4911876,14.250769 18.3158978,14.366855 18.2393549,14.5454486 C18.1556809,14.7351461 18.1942911,14.948087 18.3278301,15.0846699 L18.372535,15.129375 C18.7950334,15.5514036 19.03243,16.1240792 19.03243,16.72125 C19.03243,17.3184208 18.7950334,17.8910964 18.373125,18.312535 C17.9510964,18.7350334 17.3784208,18.97243 16.78125,18.97243 C16.1840792,18.97243 15.6114036,18.7350334 15.1896699,18.3128301 L15.1505513,18.2736469 C15.008087,18.1342911 14.7951461,18.0956809 14.6054486,18.1793549 C14.426855,18.2558978 14.310769,18.4311876 14.31,18.6225 L14.31,18.75 C14.31,19.9926407 13.3026407,21 12.06,21 C10.8173593,21 9.81,19.9926407 9.81,18.75 C9.80552409,18.4999185 9.67898539,18.3229986 9.44717599,18.2361469 C9.26485393,18.1556809 9.05191298,18.1942911 8.91533009,18.3278301 L8.870625,18.372535 C8.44859642,18.7950334 7.87592081,19.03243 7.27875,19.03243 C6.68157919,19.03243 6.10890358,18.7950334 5.68746499,18.373125 C5.26496665,17.9510964 5.02757002,17.3784208 5.02757002,16.78125 C5.02757002,16.1840792 5.26496665,15.6114036 5.68716991,15.1896699 L5.72635306,15.1505513 C5.86570889,15.008087 5.90431906,14.7951461 5.82064513,14.6054486 C5.74410223,14.426855 5.56881236,14.310769 5.3775,14.31 L5.25,14.31 C4.00735931,14.31 3,13.3026407 3,12.06 C3,10.8173593 4.00735931,9.81 5.25,9.81 C5.50008154,9.80552409 5.67700139,9.67898539 5.76385306,9.44717599 C5.84431906,9.26485393 5.80570889,9.05191298 5.67216991,8.91533009 L5.62746499,8.870625 C5.20496665,8.44859642 4.96757002,7.87592081 4.96757002,7.27875 C4.96757002,6.68157919 5.20496665,6.10890358 5.626875,5.68746499 C6.04890358,5.26496665 6.62157919,5.02757002 7.21875,5.02757002 C7.81592081,5.02757002 8.38859642,5.26496665 8.81033009,5.68716991 L8.84944872,5.72635306 C8.99191298,5.86570889 9.20485393,5.90431906 9.38717599,5.82385306 L9.49484664,5.80114977 C9.65041313,5.71688974 9.7492905,5.55401473 9.75,5.3775 L9.75,5.25 C9.75,4.00735931 10.7573593,3 12,3 C13.2426407,3 14.25,4.00735931 14.25,5.25 L14.249994,5.31450877 C14.250769,5.50881236 14.366855,5.68410223 14.552824,5.76385306 C14.7351461,5.84431906 14.948087,5.80570889 15.0846699,5.67216991 L15.129375,5.62746499 C15.5514036,5.20496665 16.1240792,4.96757002 16.72125,4.96757002 C17.3184208,4.96757002 17.8910964,5.20496665 18.312535,5.626875 C18.7350334,6.04890358 18.97243,6.62157919 18.97243,7.21875 C18.97243,7.81592081 18.7350334,8.38859642 18.3128301,8.81033009 L18.2736469,8.84944872 C18.1342911,8.99191298 18.0956809,9.20485393 18.1761469,9.38717599 L18.1988502,9.49484664 C18.2831103,9.65041313 18.4459853,9.7492905 18.6225,9.75 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
															<path d="M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z" fill="#000000"/>
														</g>
													</svg><!--end::Svg Icon--></span>
													Cofiguración de la factura:
												</h4>
                                                <div class="text-dark-50 font-weight-bold line-height-lg pl-10 mb-2">
													<div class="font-size-lg font-weight-bolder"> RFC emisor: <span class="text-muted">{{info_factura_general.RFC_EMISOR ? info_factura_general.RFC_EMISOR : '...'}}</span></div>
												</div>
                                                <div class="text-dark-50 font-weight-bold line-height-lg pl-10 mb-2">
                                                    <div class="font-size-lg font-weight-bolder"> Regimen fiscal emisor: <span class="text-muted">{{info_factura_general.REGIMEN_FISCAL ? info_factura_general.REGIMEN_FISCAL : '...'}}</span></div>
												</div>
                                                <div class="text-dark-50 font-weight-bold line-height-lg pl-10 mb-2">
                                                    <div class="font-size-lg font-weight-bolder"> RFC receptor: <span class="text-muted">{{info_factura_general.RFC_RECEPTOR ? info_factura_general.RFC_RECEPTOR : '...'}}</span></div>
                                                </div>
                                                <div class="text-dark-50 font-weight-bold line-height-lg pl-10 mb-2">
													<div class="font-size-lg font-weight-bolder"> Razon social receptor: <span class="text-muted">{{info_factura_general.RAZON_SOCIAL_CLIENTE ? info_factura_general.RAZON_SOCIAL_CLIENTE : '...'}}</span></div>
												</div>
                                            </div>
                                            <!--end: Wizard Step 2-->
                                            <!--begin: Wizard Actions-->
                                            <div class="d-flex justify-content-between pt-7">
                                                <div class="mr-2">
                                                    <button type="button" class="btn btn-light-primary font-weight-bolder font-size-h6 pr-8 pl-6 py-4 my-3 mr-3" data-wizard-type="action-prev">
                                                    <span class="svg-icon svg-icon-md mr-2">
                                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Left-2.svg-->
                                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                                <rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000)" x="14" y="7" width="2" height="10" rx="1" />
                                                                <path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997)" />
                                                            </g>
                                                        </svg>
                                                        <!--end::Svg Icon-->
                                                    </span>Regresar</button>
                                                </div>
                                                <div>
                                                    <button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-submit" @click="sella_factura()">Sellar 
                                                        <span class="svg-icon svg-icon-md ml-2">
                                                            <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Right-2.svg-->
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <polygon points="0 0 24 0 24 24 0 24" />
                                                                    <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                    <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                </g>
                                                            </svg>
                                                            <!--end::Svg Icon-->
                                                        </span>
                                                    </button>
                                                    <button type="button" class="btn btn-primary font-weight-bolder font-size-h6 pl-8 pr-4 py-4 my-3" data-wizard-type="action-next">Siguiente
                                                        <span class="svg-icon svg-icon-md ml-2">
                                                            <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Right-2.svg-->
                                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <polygon points="0 0 24 0 24 24 0 24" />
                                                                    <rect fill="#000000" opacity="0.3" transform="translate(8.500000, 12.000000) rotate(-90.000000) translate(-8.500000, -12.000000)" x="7.5" y="7.5" width="2" height="9" rx="1" />
                                                                    <path d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997)" />
                                                                </g>
                                                            </svg>
                                                            <!--end::Svg Icon-->
                                                        </span>
                                                    </button>
                                                </div>
                                            </div>
                                            <!--end: Wizard Actions-->
                                        </form>
                                        <!--end::Form-->
                                    </div>
                                    <!--end::Container-->
                                </div>
                                <!--end::Wizard 6-->
                            </div>
                            <!--end::Wizard-->
                        </div>
                    </div>
                    <!--end::Container-->
                </div>
                <!--end::Entry-->
            </div>
        </div>
    </div>
</div>


<!-- Start of Modal PDF -->
<div class="modal fade" id="vue-descargar-archivos" tabindex="-1" data-backdrop="static" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
        <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Descargar archivos</h1>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <i aria-hidden="true" class="ki ki-close"></i>
            </button>
        </div>
        <div class="modal-body">
            <!-- descecar archivos -->
            <div class="container">
                <div class="row d-flex justify-content-center">
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                        <!--begin::Card-->
                        <div class="card card-custom gutter-b card-stretch">
                            <div class="card-header border-0">
                                <h3 class="card-title"></h3>
                                <div class="card-toolbar">
                                    <div class="dropdown dropdown-inline" data-toggle="tooltip" title="" data-placement="left" data-original-title="Opciones">
                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="ki ki-bold-more-hor"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                                            <!--begin::Navigation-->
                                            <ul class="navi navi-hover py-1">
                                                <li class="navi-item">
                                                    <a href="#" class="navi-link" @click="descargar_xml">
                                                        <span class="navi-icon">
                                                            <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\DownloadedFile.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                        <polygon points="0 0 24 0 24 24 0 24"/>
                                                                        <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                        <path d="M14.8875071,11.8306874 L12.9310336,11.8306874 L12.9310336,9.82301606 C12.9310336,9.54687369 12.707176,9.32301606 12.4310336,9.32301606 L11.4077349,9.32301606 C11.1315925,9.32301606 10.9077349,9.54687369 10.9077349,9.82301606 L10.9077349,11.8306874 L8.9512614,11.8306874 C8.67511903,11.8306874 8.4512614,12.054545 8.4512614,12.3306874 C8.4512614,12.448999 8.49321518,12.5634776 8.56966458,12.6537723 L11.5377874,16.1594334 C11.7162223,16.3701835 12.0317191,16.3963802 12.2424692,16.2179453 C12.2635563,16.2000915 12.2831273,16.1805206 12.3009811,16.1594334 L15.2691039,12.6537723 C15.4475388,12.4430222 15.4213421,12.1275254 15.210592,11.9490905 C15.1202973,11.8726411 15.0058187,11.8306874 14.8875071,11.8306874 Z" fill="#000000"/>
                                                                    </g>
                                                                </svg><!--end::Svg Icon-->
                                                            </span>
                                                        </span>
                                                        <span class="navi-text">Descargar</span>
                                                    </a>
                                                </li>
                                            </ul>
                                            <!--end::Navigation-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-column align-items-center">
                                    <!--begin: Icon-->
                                    <img alt="" class="max-h-65px" src="assets/media/svg/files/xml.svg">
                                    <!--end: Icon-->
                                    <!--begin: Tite-->
                                    <a href="#" class="text-dark-75 font-weight-bold mt-15 font-size-lg" @click="descargar_xml">{{formatearTextoYLimitarCaracteres(timbrados.uuid,15)}}.xml</a>
                                    <!--end: Tite-->
                                </div>
                            </div>
                        </div>
                        <!--end:: Card-->
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6">
                        <!--begin::Card-->
                        <div class="card card-custom gutter-b card-stretch">
                            <div class="card-header border-0">
                                <h3 class="card-title"></h3>
                                <div class="card-toolbar">
                                    <div class="dropdown dropdown-inline" data-toggle="tooltip" title="" data-placement="left" data-original-title="Opciones">
                                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="ki ki-bold-more-hor"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                                            <!--begin::Navigation-->
                                            <ul class="navi navi-hover py-1">
                                                <li class="navi-item">
                                                    <a href="#" class="navi-link" @click="descargar_pdf">
                                                        <span class="navi-icon">
                                                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\DownloadedFile.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <polygon points="0 0 24 0 24 24 0 24"/>
                                                                <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                <path d="M14.8875071,11.8306874 L12.9310336,11.8306874 L12.9310336,9.82301606 C12.9310336,9.54687369 12.707176,9.32301606 12.4310336,9.32301606 L11.4077349,9.32301606 C11.1315925,9.32301606 10.9077349,9.54687369 10.9077349,9.82301606 L10.9077349,11.8306874 L8.9512614,11.8306874 C8.67511903,11.8306874 8.4512614,12.054545 8.4512614,12.3306874 C8.4512614,12.448999 8.49321518,12.5634776 8.56966458,12.6537723 L11.5377874,16.1594334 C11.7162223,16.3701835 12.0317191,16.3963802 12.2424692,16.2179453 C12.2635563,16.2000915 12.2831273,16.1805206 12.3009811,16.1594334 L15.2691039,12.6537723 C15.4475388,12.4430222 15.4213421,12.1275254 15.210592,11.9490905 C15.1202973,11.8726411 15.0058187,11.8306874 14.8875071,11.8306874 Z" fill="#000000"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                        </span>
                                                        <span class="navi-text">Descargar</span>
                                                    </a>
                                                </li>
                                            </ul>
                                            <!--end::Navigation-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex flex-column align-items-center">
                                    <!--begin: Icon-->
                                    <img alt="" class="max-h-65px" src="assets/media/svg/files/pdf.svg">
                                    <!--end: Icon-->
                                    <!--begin: Tite-->
                                    <a href="#" class="text-dark-75 font-weight-bold mt-15 font-size-lg" @click="descargar_pdf">{{formatearTextoYLimitarCaracteres(timbrados.uuid,15)}}.pdf</a>
                                    <!--end: Tite-->
                                </div>
                            </div>
                        </div>
                        <!--end:: Card-->
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
        </div>
        </div>
    </div>
</div>

<script>
    var global_id_factura = '<?= $_POST['id_factura'] ?? '' ?>';
</script>