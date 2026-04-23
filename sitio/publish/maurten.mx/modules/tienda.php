<?php
$usuario = $_SESSION['usuario'];
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
</script>

<style>[v-cloak]{display:none;}</style>

<main class="main" id="vue-content">
    <section class="vista-tienda bg-white pt-0 pb-2">
        <div>
            <div class="container-title-inicio">
                <div class="title-vista-tienda mt-0">
                    <h1 class="title text-left mt-0 mb-2">Adquiere nuestros productos
                    </h1>
                    <h5 class="text-left">En Maurten, hemos desarrollado una bebida que aporta a tu
                        nutrición, además de contener ingredientes de origen natural</h5>
                </div>
            </div>
            <div class="container-shop-inicio">
                <div class="products mb-0 mt-5">
                    <div class="d-flex pl-5 pr-5 justify-content-between align-items-center">
                        <div class="form-group mb-0">
                            <h2 class="text-primary-blue-ultra">
                                {{ categoria_actual_nombre }}
                            </h2>

                            <div class="ml-3">
                            <span class="text-primary-blue-ultra font-weight-bold">Total de productos: {{
                                total_registros }}</span>
                        </div>

                        </div>

                         <div class="justify-content-end ml-auto">
                         <select id="selectCategoria" class="form-control text-primary-blue-ultra"
                                v-model="categoria_actual">
                                <option value="">Selecciona una categoría</option>
                                <option v-for="categoria in categorias" :value="categoria.ID">
                                    {{ categoria.NOMBRE_CORTO_CATEGORIA }}
                                </option>
                            </select>
                         </div>
                    </div>
                    <div class="row justify-content-left">
                        <div class="col-md-4 col-sm-12 mb-4 p-0" v-for="producto in productos" :key="producto.ID">
                            <div class="product product-7 text-center container-product">
                                <div class="product-figure">
                                                                       <figure class="product-media">
                                       <span class="product-label label-new"
                                           v-if="envio_gratis(producto.CARACTERISTICAS) && !es_drinkmix(producto)">Disponible para pickup o envío</span>
                                        <span class="product-label label-new"
                                           v-if="es_drinkmix(producto)">Fórmula mejorada</span>
                                        <span class="product-label label-new"
                                           v-if="checar_evento_activo(producto.CARACTERISTICAS)">{{checar_evento_activo(producto.CARACTERISTICAS)}}</span>
                                       <span class="product-label label-alternativas"
                                           v-if="esta_agotado(producto) && obtener_alternativas_compra(producto.CARACTERISTICAS)"
                                           @click="mostrar_modal_alternativas(producto)">Alternativas de Compra</span>
                                       <a :href="'<?php echo $ref_rel; ?>producto/' + producto.ID">
                                           <img :src="producto.IMAGEN ? ruta_a_imagen(producto.IMAGEN) : '<?php echo $ref_rel; ?>assets/img/icon/no-image.png'"
                                               alt="Imagen del producto" class="img-fluid" />
                                           <span class="agotado-label" v-if="esta_agotado(producto)">AGOTADO</span>
                                       </a>
                                   </figure>
                                </div>
                                <div class="product-body text-left" style="background-color: #fff;">
                                    <h3 class="product-title">
                                        <a :href="'<?php echo $ref_rel; ?>producto/' + producto.ID" class="text-dark">
                                            {{ producto.NOMBRE_PRODUCTO }}
                                        </a>
                                    </h3>
                                    <div class="product-price text-left">
                                        <span v-if="producto.ES_TARJETA_REGALO == 1 || producto.ES_TARJETA_REGALO == '1'">Precio personalizable</span>
                                        <span v-else>$ {{ formatear_precio(producto.PRECIO_FINAL) }}</span>
                                        <p class="text-muted mb-1"></p>
                                        <p class="text-muted mb-1" v-if="obtener_porciones(producto.CARACTERISTICAS)">
                                            <span class="text-dark">(</span>
                                            {{obtener_porciones(producto.CARACTERISTICAS)}})
                                        </p>
                                    </div>
                                    
                                    
                                    
                                    <div class="cont-btn-product">
                                        <template v-if="!esta_agotado(producto)">
                                            <a v-if="checar_evento_activo(producto.CARACTERISTICAS)" @click="mostrar_modal_reserva()" class="btn-product">
                                                <span>Reservar</span>
                                            </a>
                                            <a v-else-if="(producto.ES_TARJETA_REGALO == 1 || producto.ES_TARJETA_REGALO == '1')" :href="'<?php echo $ref_rel; ?>producto/' + producto.ID" class="btn-product">
                                                <span>Agregar al carrito</span>
                                            </a>
                                            <a v-else-if="!es_bicarb(producto) && producto.CANTIDAD === 0" class="btn-product">
                                                <span>No hay disponibles</span>
                                            </a>
                                            <a v-else-if="!es_bicarb(producto)" @click="agregar_carrito({ ID_PRODUCTO: producto.ID, CANTIDAD: 1 })" class="btn-product">
                                                <span>Agregar al carrito</span>
                                            </a>
                                            <a v-else-if="es_bicarb(producto)" :href="'<?php echo $ref_rel; ?>producto/' + producto.ID" class="btn-product">
                                                <span>Quiero saber más</span>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pagination-custom d-flex justify-content-between pl-5">
                    <ul class="pagination-list">
                        <li :class="{ disabled: pagina === 1 }" @click="mover_pagina(pagina - 1)">
                            <span>&larr;</span>
                        </li>
                        <li v-for="n in total_de_paginas" :key="n" :class="{ active: pagina === n }"
                            @click="mover_pagina(n)">
                            <span>{{ n }}</span>
                        </li>
                        <li :class="{ disabled: pagina === total_de_paginas }" @click="mover_pagina(pagina + 1)">
                            <span>&rarr;</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal de Alternativas de Compra -->
    <div id="modal-alternativas" class="modal-alternativas" v-if="modal_alternativas_visible" @click="cerrar_modal_alternativas" v-cloak>
        <div class="modal-alternativas-content" @click.stop>
            <div class="modal-alternativas-header">
                <h5 class="modal-alternativas-title">
                    <i class="fas fa-external-link-alt mr-2"></i>
                    Alternativas de Compra
                </h5>
                <button type="button" class="modal-alternativas-close" @click="cerrar_modal_alternativas">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-alternativas-body">
                <div class="producto-info mb-3">
                    <img :src="producto_modal.IMAGEN ? ruta_a_imagen(producto_modal.IMAGEN) : '<?php echo $ref_rel; ?>assets/img/icon/no-image.png'"
                         alt="Imagen del producto" class="producto-modal-imagen" />
                    <div class="producto-modal-details">
                        <h6 class="producto-modal-nombre">{{ producto_modal.NOMBRE_PRODUCTO }}</h6>
                        <p class="producto-modal-precio">${{ formatear_precio(producto_modal.PRECIO_FINAL) }}</p>
                    </div>
                </div>
                <div class="alert alert-info">
                    <h6 class="text-primary mb-2">
                        <i class="fas fa-external-link-alt mr-1"></i>Encuéntralo en:
                    </h6>
                    <div class="alternativas-links">
                        <a v-for="(enlace, index) in obtener_enlaces_alternativas(producto_modal.CARACTERISTICAS)" 
                           :key="index"
                           :href="enlace" 
                           target="_blank"
                           class="btn btn-sm btn-outline-primary"
                           :title="enlace">
                            <i class="fas fa-external-link-alt mr-1"></i>
                            Ver en Amazon
                        </a>
                    </div>
                </div>
            </div>
            <div class="modal-alternativas-footer">
                <button type="button" class="btn btn-secondary" @click="cerrar_modal_alternativas">
                    Cerrar
                </button>
            </div>
        </div>
    </div>



    <!--<div id="modal-reserva" class="modal-alternativas d-flex flex-column text-align-center"  v-if="modal_reservas"  v-cloak>
        <div class="modal-evento-registro-content">
            <div class="d-flex justify-content-end mb-2">
                <button type="button" class="modal-event-close" @click="cerrar_modal_reserva">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="d-flex justify-content-center">
             <img src="assets/images/maurten/logos/logo_maurten_dark.png" style="height: 80px;" alt="">
            </div>
            
             <h3 class="mt-4">Por favor completa el siguiente formulario para reservar tu producto</h3>
            <form  class="d-flex  flex-column mb-5 ">
               
                <label for="nombre">Nombre completo</label>
                <input  type="text" id="nombre" v-model="datos_reserva.nombre" name="nombre" placeholder="Nombre Completo" required>

                <label for="email">Email</label>
                <input  type="email" id="email" v-model="datos_reserva.email" name="email" placeholder="Email" required>
            </form>

            <div class="d-flex  justify-content-center">
                <button @click="enviar_reservacion" type="submit" class="btn-product">Reservar</button>
            </div>
        </div>
        
    </div>-->
</main>
