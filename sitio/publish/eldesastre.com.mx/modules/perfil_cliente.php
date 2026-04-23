<?php
$usuario=$_SESSION['usuario'];
?>
<script>
	var global_token = '<?= $token ?>';
	var global_public_repo = '<?= $global_public_repo ?>';
    <?php echo "var usuario = '$usuario';" ?>
</script>

<main>
    <div class="bg-image--3 d-flex pb-0 rounded-top" style="padding-top: 125px;" id="vue-navbar" v-cloak>
        <div class="container">
            <div class="col-lg-12 text-center">
                <!-- Title Section -->
                <div class="bradcaump__inner">
                    <h2 class="bradcaump-title">Mi cuenta</h2>
                </div>
            </div>
            <div class="row">
                <!-- Welcome Message Section -->
                <div class="col-xl-12 text-start">
                    <div class="animated fadeIn delay-2s bg-light rounded-pill shadow py-2 px-5 d-inline-block align-items-center" style="transform: translateY(15px); box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.5); border-radius: 5px;">
                        <h4 class="mb-0">Bienvenido {{nombre_usuario}}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div> 

    <!-- Cart Area Strat-->
    <div id="vue-content" style="padding-top:70px;" v-cloak>
        <section class="cart-area pt-100 pb-100">
            <div class="container-fluid">

                <div class="row">
                    <!--Editoriales-->
                    <div class="col-lg-2 col-12 order-1 order-lg-1 md-mt-15 sm-mt-15 txt-color">
                        <div class="wn__sidebar">
                            
                        </div>
                        
                        <div class="shop__sidebar">
                            <aside class="wedget__categories poroduct--cat">
                                <h3 class="wedget__title text-center">Menú</h3>
                                    <ul class="nav" role="tablist" style="display: flex; flex-direction: column;">
                                        <li>
                                            <a class=" nav-button active" data-toggle="tab" href="#pedidos" role="tab">Pedidos</a>
                                            
                                        </li>
                                        <!-- <li>
                                            <a class="nav-button" data-toggle="tab" href="#mi-perfil" role="tab">Mi perfil</a>
                                        </li> -->
                                    </ul>
                            </aside>
                        </div>
                    </div>
                    <!--Libros-->
                    <div class="col-lg-10 col-12 order-2 order-lg-2">
                        <div class="container">
                            <!-- Start Single Tab Content -->
                            <div class="row single__tab tab-pane fade show active" id="pedidos" role="tabpanel">
                                
                                <div class="table-content table-responsive" v-if="pedidos.length > 0">
                                    <div v-if="pedidos.length > 0" class="pro-ful-tab">
                                        <div class="row mb-20">
                                            <div class="col-xl-9 col-lg-9 col-md-9">
                                                <div class="pro-tab1-content pt-15 mb-20 text-center">
                                                    <h4>Mostrando {{cantidad_registros}} de {{cantidad_total_registros}} pedidos</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="product-remove">ID</th>
                                                <th class="product-thumbnail">Fecha del pedido</th>
                                                <th class="cart-product-name">Dirección</th>
                                                <th class="cart-product-name">Status</th>
                                                <th class="product-subtotal">Número de rastreo</th>
                                                <th class="product-subtotal">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(pedido,index) in pedidos">
                                                <td class="product-thumbnail">{{pedido.ID}}</td>
                                                <td class="product-name"> {{pedido.FECHA_CREACION}}</td>
                                                <td class="product-status">
                                                    <strong>Calle:</strong> {{pedido.CALLE}}, 
                                                    <strong>Colonia:</strong> {{pedido.COLONIA}}, 
                                                    <strong>C.P.</strong> {{pedido.CODIGO_POSTAL}}
                                                </td>
                                                <td class="product-phone" v-if="pedido.ESTATUS == 'BORRADOR'">PENDIENTES</td>
                                                <td class="product-phone"v-else>{{pedido.ESTATUS}}</td>
                                                <td class="text-center">{{ pedido.NUMERO_RASTREO ? pedido.NUMERO_RASTREO : "Sin número de rastreo" }}</td>
                                                <td class="text-center">
                                                    <div class="dropdown">
                                                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            Opciones
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <a class="dropdown-item" @click="show_modal_pedido(pedido.ID)" style="cursor:pointer;">Ver detalle del pedido</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row" v-else>
                                    <div class="col-xl-12 d-flex justify-content-center align-items-center flex-column">
                                        <h2 class="text-dark-50 my-5"> No se han encontrado resultados.</h2>
                                        <h5 class="text-dark-50"><i class="fa fa-info-circle"></i> Asegúrese de limpiar los filtros de búsqueda</h5>
                                    </div>
                                </div>
                            <div v-if="pedidos.length > 0" class="col-12">
							<!--begin::Pagination-->
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
							    <div class="d-flex flex-wrap py-2 mr-3">
									
									<div class="ml-2 my-auto">
										Ver 
									</div>
									<!-- Select de registros visibles por página en tabla-->
									<div class="mr-6 my-auto ml-3" style="width: 110px;" >
										<select @change="cambiar_cantidad_registros" class="form-control form-control-sm form-control-solid" v-model="cantidad_registros_elegida" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una cantidad de registros para ver por página">
											<option v-for="(item, index) in cantidades_registros" :value="item">{{ item }} registros</option>
										</select>
									</div>
							        <a @click="mover_pagina(1)" v-bind:class="(pagina_actual==1)?'disabled':''" class="btn btn-icon btn-sm btn-info btn-light mr-2 my-3" style="border:none;">
							        	<i class="fa fa-angle-double-left icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(pagina_actual-1)" v-bind:class="(pagina_actual==1)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1" style="border:none;">
							        	<i class="fa fa-angle-left icon-xs"></i> Anterior
							        </a>

							        <span class="text-muted ml-20 mr-20 mt-2">Página {{pagina_actual}} de {{total_de_paginas}}</span>

							        <a @click="mover_pagina(pagina_actual+1)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-sm btn-light mr-2 my-1" style="border:none;">
							        	Siguiente  <i class="fa fa-angle-right icon-xs"></i>
							        </a>
							        <a @click="mover_pagina(total_de_paginas)" v-bind:class="(pagina_actual==total_de_paginas)?'disabled':''"  class="btn btn-icon btn-sm btn-light mr-2 my-3" style="border:none;">
							        	<i class="fa fa-angle-double-right icon-xs"></i>
							        </a>
							    </div>
							</div>
							<!--end:: Pagination-->
						</div>
                            </div>
                            <div class="row single__tab tab-pane fadee" id="mi-perfil" role="tabpanel">
                                
                            </div>
                            
                        </div>
                    </div>
                    
                </div>
            </div>

        </section>
    </div>


<!-- Modal -->
<div class="modal fade" id="modalverpedido" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-cloak>
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Pedido #{{id_pedido}}</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3 class="text-center">Detalle del pedido</h3>
                    <div class="row">
                        <div class="col-6">
                            <div class="d-flex flex-column flex-grow-1">
                                <p class="font-weight-bold text-dark-75 text-hover-primary h5 mb-1 my-0" v-if="pedido_detalle.TIPO == 'ENVÍO'">Detalle de envio</p>
                                <div v-else>
                                    <p class="font-weight-bold text-dark-75 h5 text-hover-primary my-0">Detalle de recepción</p>
                                    <span class="text-muted font-weight-bold">Recoger en sucursal</span>
                                </div>
                            </div>
                            <div class="text-dark-50 m-0 pt-0 font-weight-normal" v-if="pedido_detalle.TIPO == 'ENVÍO'">
                                <p class="my-0">Estado: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.ESTADO}}</span></p>
                                <p class="my-0">Municipio: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.MUNICIPIO}}</span></p>
                                <p class="my-0">Colonia: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.COLONIA}}</span></p>
                                <P class="my-0">Calle: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.CALLE}}</span></P>
                                <P class="my-0">Número interno: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.NUMERO_INTERNO}}</span></P>
                                <p class="my-0">Número externo: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.NUMERO_EXTERNO}}</span></p>
                                <p class="my-0">Código postal: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.CODIGO_POSTAL}}</span></p>
                                <p class="my-0">Referencias: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.REFERENCIAS}}</span></p>
                                <p class="my-0">Calle: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.CALLE_1}}</span></p>
                                <p class="my-0">Calle: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.CALLE_2}}</span></p>
                                <p class="my-0">Indicaciones: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.INDICACIONES}}</span></p>
                                <!-- <P>Numero rastreo: <span class="font-weight-bold text-dark-75 text-hover-primary">{{numero_rastreo ? numero_rastreo : 'No asignado'}}</span></P> -->
                            </div>
                            <div class="text-dark-50 m-0 font-weight-normal" v-else>
                                <P>Sucursal de recepción: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.NOMBRE_ALMACEN}}</span></P>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex flex-column flex-grow-1">
                                <p class="font-weight-bold text-dark-75 text-hover-primary h5 mb-1">Detalle del cliente</p>
                            </div>
                            <p class="my-0">Cliente: <span class="font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.NOMBRE_CLIENTE}}</span></p>
                            <p class="my-0">Email: <span class="my-0 font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.EMAIL}}</span></p>
                            <p class="my-0">Teléfono: <span class="my-0 font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.TELEFONO}}</span></p>
                            <P class="my-0">Estatus: <span class="my-0 font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.ESTATUS}}</span></P>
                            <p class="my-0">Tipo de envío: <span class="my-0 font-weight-bold text-dark-75 text-hover-primary">{{pedido_detalle.TIPO}}</span></p>
                        </div>
                    </div>
                <div class="col-12">                    
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(producto, index) in pedido_productos">
                                <td>{{producto.NOMBRE_PRODUCTO}}</td>
                                <td>{{producto.CANTIDAD}}</td>
                                <td>{{global_numero_a_moneda_mxn(producto.PRECIO_REFERENCIA)}}</td>
                                <td>{{global_numero_a_moneda_mxn(producto.SUBTOTAL)}}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-right">Subtotal</td>
                                <td>{{global_numero_a_moneda_mxn(pedido_detalle.SUBTOTAL)}}</td>
                            </tr>
                            <tr v-if="pedido_detalle.COSTO_ENVIO > 0">
                                <td colspan="3" class="text-right">Costo de envío</td>
                                <td>{{global_numero_a_moneda_mxn(pedido_detalle.COSTO_ENVIO)}}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-right">Total</td>
                                <td>{{global_numero_a_moneda_mxn(pedido_detalle.TOTAL)}}</td>
                            </tr>
                    </table>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
    <!-- Cart Area End-->
    <style>
        .nav-button {
            width: 100%;
            text-align: left;
            background: none;
            border: none;
            font-size: 16px;
            cursor: pointer;
            color: #666;
            border-radius: 4px;
            transition: all 0.3s ease;
            background-color: #fff;
            display: block;
            margin: 10px;
            padding-left: 10px;
        }

        .nav-button:hover {
            background-color:rgb(74, 140, 160);
            color: white !important;
        }

        .nav-button.active {
            background-color:rgb(74, 140, 160);
            color: white !important;
        }
    </style>

</main>