<body class="bicarb-opciones">
    <div class="page-wrapper">
        <main>
            <div class="container-fluid banner-image d-flex align-items-center justify-content-center">
                <div class="row">
                    <div class="container-fluid">
                        <div class="banner banner-big">
                            <img src="<?= $ref_rel ?>assets/images/maurten/bicarb/bicarb-variant-choice-image.jpg" alt="Banner">
                        </div><!-- End .banner -->
                    </div><!-- End .col-12 -->
                </div><!-- End .row -->
            </div>
            <div class="container-fluid d-flex align-items-center justify-content-center text-bottom">
                <span>¿No estás seguro de cómo elegir el producto?&nbsp;</span><a href="producto/14018#elige-tamano">Sigue nuestra guía.</a>
            </div>

            <div id="vue-content" class="container-fluid d-flex align-items-center justify-content-center flex-column">
                <div class="tab-container">
                    <button
                        v-for="opcion in opcionesBicarb"
                        :key="opcion.id_producto"
                        @click="seleccionarID(opcion.id_producto)"
                        :class="{ 'active-tab': opcion.id_producto === idSeleccionado }"
                        :disabled="!tieneExistencias(opcion.id_producto)">
                        <span v-html="obtenerNombreTabConTachado(opcion)"></span>
                    </button>
                </div>

                <div class="contenido-tab mt-5 mb-5 d-flex align-items-start flex-column">
                    <div class="detalles-producto">
                        <div class="detalles-titulo-producto">
                            <h3 class="product-title detalles-titulo">{{ producto.NOMBRE_PRODUCTO }}</h3>
                        </div>
                    </div>
                    <div class="detalles-producto">
                        <div class="product-content detalles-des mb-3">
                            <p><strong>Caja con 4 porciones</strong></p>
                        </div>
                    </div>
                    <div class="detalles-producto">
                        <div class="product-content detalles-des mb-3">
                            <p>El <strong>Maurten Bicarb System</strong> es un sistema avanzado de combustible deportivo diseñado para ayudar a los atletas a superar los límites de esfuerzo y potencia durante el ejercicio de alta intensidad.</p>
                        </div>
                    </div>

                    <div class="detalles-producto">
                        <div class="d-flex flex-md-nowrap flex-wrap justify-content-between align-items-center w-100 gap-md-2">
                            <div class="detalles-precio"
                                :style="{ 'text-decoration': !tieneExistencias(idSeleccionado) ? 'line-through' : 'none' }">
                                ${{ formatear_precio(producto.PRECIO_REFERENCIA) }}
                            </div>

                            <div class="btn-add-carrito ">

                                <button
                                    @click="agregar_productos_carrito"
                                    :disabled="!tieneExistencias(idSeleccionado)"
                                    :class="{ 'btn-disabled': !tieneExistencias(idSeleccionado) }">
                                    {{ tieneExistencias(idSeleccionado) ? 'Añadir al carrito' : 'Sin existencias' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>