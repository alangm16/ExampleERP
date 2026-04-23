<body>
    <div class="tienda-container" id="vue-content" v-cloak>

        <!-- Sección de reconocimiento a empresas -->
        <section class="tienda-empresas-section">
            <h2 class="tienda-empresas-titulo">Empresas que premian tu esfuerzo</h2>
            <p class="tienda-empresas-descripcion">Un programa hecho posible por empresas que creen en tu dedicación.</p>
        </section>

        <!-- Puntos disponibles -->
        <section class="tienda-points-section">
            <div class="tienda-points-box">
                <h4><i class="fas fa-star"
                        style="background:#fbc07f; color:white; padding:8px; border-radius:50%; font-size:20px; margin-right:15px;"></i>Puntos
                    Disponibles</h4>
                <span class="tienda-points">{{puntos_usuario}}</span>
                <p>¡Sigue participando para ganar más puntos!</p>
            </div>
        </section>

        <div class="tienda-main-container">
            <!-- Filtros -->
            <div class="tienda-filters" v-cloak>
                <button @click="filtrar_por_categoria('todos')"
                    :class="['tienda-filter-btn', categoria_actual === 'todos' ? 'tienda-active' : '']">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Todos</span>
                </button>
                <button v-for="categoria in categorias_disponibles" :key="categoria"
                    @click="filtrar_por_categoria(categoria)"
                    :class="['tienda-filter-btn', categoria_actual === categoria ? 'tienda-active' : '']">
                    <i class="fas fa-tag"></i>
                    <span>{{categoria}}</span>
                </button>
            </div>
        </div>

        <!-- Lista de productos -->
        <section class="tienda-products" v-cloak>
            <div v-for="recompensa in recompensas_filtradas" :key="recompensa.ID"
                :class="['tienda-product-card', !recompensa.DISPONIBLE && !recompensa.ya_canjeada && recompensa.NOMBRE !== 'SAMSUNG' ? 'tienda-soldout' : '', recompensa.ya_canjeada ? 'tienda-canjeada' : '']">

                <div v-if="!recompensa.DISPONIBLE && !recompensa.ya_canjeada && recompensa.NOMBRE !== 'SAMSUNG'"
                    class="tienda-image-container tienda-soldout-overlay">
                    <img :src="recompensa.IMAGEN ? ruta_a_imagen(recompensa.IMAGEN) : '<?= $ref_rel; ?>assets/images/fundacion/defaultPerfil.png'"
                        :alt="recompensa.NOMBRE">
                </div>
                <img v-else
                    :src="recompensa.IMAGEN ? ruta_a_imagen(recompensa.IMAGEN) : '<?= $ref_rel; ?>assets/images/fundacion/defaultPerfil.png'"
                    :alt="recompensa.NOMBRE">

                <div class="tienda-product-content">
                    <div class="tienda-product-header">
                        <h5>{{recompensa.NOMBRE}}</h5>
                        <span v-if="recompensa.ya_canjeada" class="badge badge-success">
                            <i class="fas fa-check-circle"></i> Canjeada
                        </span>
                    </div>
                    <p>{{recompensa.DESCRIPCION}}</p>
                    <div class="tienda-product-info">
                        <span class="tienda-price">
                            <i class="fas fa-star"></i> {{recompensa.RANGO_PRECIO}}
                        </span>
                        <span v-if="!recompensa.ya_canjeada && recompensa.NUM_OPCIONES && recompensa.NOMBRE !== 'SAMSUNG'"
                            :class="['tienda-status', recompensa.DISPONIBLE ? 'tienda-available' : 'tienda-soldout']">
                            {{recompensa.NUM_OPCIONES}} {{recompensa.NUM_OPCIONES === 1 ? 'opción' : 'opciones'}}
                        </span>
                        <span v-else-if="!recompensa.ya_canjeada && recompensa.NOMBRE !== 'SAMSUNG'" :class="['tienda-status', 'tienda-soldout']">
                            Agotado
                        </span>
                        <span v-else class="badge badge-info">
                            <i class="fas fa-download"></i> Disponible
                        </span>
                    </div>

                    <button v-if="recompensa.ya_canjeada" @click="mostrar_modal_certificado(recompensa)"
                        class="btn btn-info">
                        <i class="fas fa-download"></i> Ver certificado
                    </button>
                    <button v-else @click="ver_detalles(recompensa)" :disabled="!recompensa.DISPONIBLE && recompensa.NOMBRE !== 'SAMSUNG'"
                        :class="{'tienda-disabled': !recompensa.DISPONIBLE && recompensa.NOMBRE !== 'SAMSUNG'}">
                        {{(!recompensa.DISPONIBLE && recompensa.NOMBRE !== 'SAMSUNG') ? 'Agotado' : 'Ver detalles'}}
                    </button>
                </div>

                <span v-if="!recompensa.DISPONIBLE && !recompensa.ya_canjeada && recompensa.NOMBRE !== 'SAMSUNG'"
                    class="tienda-diagonal-ribbon">Agotado</span>
                <span v-if="recompensa.ya_canjeada" class="tienda-diagonal-ribbon badge badge-success">Canjeada</span>
            </div>
            <div v-if="recompensas_filtradas.length === 0" class="no-competitors-message" v-cloak>
                <div class="no-competitors-icon-wrapper">
                    <i class="fa-solid fa-gift"></i>
                </div>
                <h3>¡Aún no hay recompensas disponibles!</h3>
                <p>
                    No hay recompensas en la tienda con los filtros seleccionados.
                </p>
            </div>
        </section>

        <!-- Modal de Detalles de Producto -->
        <div id="tienda-modal" class="tienda-modal" @click="cerrar_modal">
            <div class="tienda-modal-content tienda-modal-two-column" @click.stop>
                <span class="tienda-close" @click="cerrar_modal">&times;</span>

                <div class="tienda-modal-body-wrapper">
                    <!-- Columna Izquierda: Información -->
                    <div class="tienda-modal-left">
                        <div class="tienda-modal-header">
                            <h4 id="tienda-modal-title">Título del producto</h4>
                            <span v-if="recompensa_actual && recompensa_actual.ya_canjeada" class="badge badge-success">
                                <i class="fas fa-check-circle"></i> Ya canjeada
                            </span>
                        </div>

                        <div class="tienda-modal-image-container">
                            <img id="tienda-modal-image" src="" alt="Imagen del producto">
                        </div>

                        <p id="tienda-modal-description"></p>

                        <div v-if="recompensa_actual && recompensa_actual.DOCUMENTO" class="tienda-modal-archivo-container mt-3">
                            <div v-if="es_imagen_documento(recompensa_actual.DOCUMENTO)" class="tienda-archivo-preview">
                                <h6 class="mb-2"><i class="fas fa-image text-primary"></i> Vista previa</h6>
                                <img :src="ruta_a_archivo(recompensa_actual.DOCUMENTO)" :alt="recompensa_actual.NOMBRE" class="img-fluid rounded" style="max-width: 100%; max-height: 400px; cursor: pointer;" @click="abrir_archivo_modal(recompensa_actual.DOCUMENTO, 'image')">
                            </div>
                            <div v-else class="tienda-archivo-preview">
                                <h6 class="mb-2"><i class="fas fa-file-pdf text-danger"></i> Documento adicional</h6>
                                <div class="alert alert-info d-flex align-items-center" style="cursor: pointer;" @click="abrir_archivo_modal(recompensa_actual.DOCUMENTO, 'pdf')">
                                    <i class="fas fa-file-pdf fa-2x mr-3 text-danger"></i>
                                    <div>
                                        <strong>Ver documento PDF</strong>
                                        <p class="mb-0 text-muted">Haz clic para abrir el documento</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="recompensa_actual && recompensa_actual.ya_canjeada && recompensa_actual.detalles_canje"
                            class="alert alert-success">
                            <h6><i class="fas fa-info-circle"></i> Información del canje</h6>
                            <p><strong>Código de cupón:</strong>
                                <span class="badge badge-light">{{recompensa_actual.detalles_canje.CODIGO_CUPON}}</span>
                            </p>
                            <p><strong>Fecha de canje:</strong>
                                {{formatear_fecha(recompensa_actual.detalles_canje.FECHA_CANJE)}}
                            </p>
                        </div>
                    </div>

                    <!-- Columna Derecha: Opciones -->
                    <div v-if="recompensa_actual && !recompensa_actual.ya_canjeada" class="tienda-modal-right">
                        <div class="tienda-modal-opciones-header">
                            <p class="tienda-modal-seleccionar"><strong>Selecciona una opción
                                    ({{recompensa_actual.OPCIONES ? recompensa_actual.OPCIONES.length : 0}})</strong>
                            </p>
                        </div>
                        <div class="tienda-modal-opciones-container">
                            <div v-for="opcion in recompensa_actual.OPCIONES" :key="opcion.ID"
                                :data-opcion-id="opcion.ID"
                                :class="['tienda-opcion-card', 'tienda-opcion-compact', opcion_seleccionada && opcion_seleccionada.ID === opcion.ID ? 'tienda-opcion-selected tienda-opcion-expanded' : '', opcion.EXISTENCIAS_DISPONIBLES <= 0 ? 'tienda-opcion-agotada' : '', opcion.FECHA_EXPIRACION && fecha_expiro(opcion.FECHA_EXPIRACION) ? 'tienda-opcion-expirada' : '']"
                                @click="seleccionar_opcion(opcion)">
                                <!-- Vista Compacta (siempre visible) -->
                                <div class="tienda-opcion-compact-view">
                                    <div class="tienda-opcion-header">
                                        <h5>{{opcion.NOMBRE}}</h5>
                                        <div class="tienda-opcion-actions">
                                            <i v-if="opcion_seleccionada && opcion_seleccionada.ID === opcion.ID"
                                                class="fas fa-check-circle tienda-opcion-check"></i>
                                            <i v-else class="fas fa-chevron-down tienda-opcion-chevron"></i>
                                        </div>
                                    </div>
                                    <div class="tienda-opcion-precio-stock">
                                        <span class="tienda-opcion-precio">
                                            <i class="fas fa-star"></i> {{opcion.COSTO}}
                                        </span>
                                        <span v-if="opcion.FECHA_EXPIRACION && fecha_expiro(opcion.FECHA_EXPIRACION)" class="badge badge-danger tienda-opcion-badge tienda-opcion-badge-expirado">
                                            <i class="fas fa-exclamation-triangle"></i> Expirado
                                        </span>
                                        <span v-else-if="opcion.EXISTENCIAS_DISPONIBLES > 0"
                                            class="tienda-opcion-badge tienda-opcion-badge-disponible">
                                            {{opcion.EXISTENCIAS_DISPONIBLES}}
                                            disponible{{opcion.EXISTENCIAS_DISPONIBLES > 1 ? 's' : ''}}
                                        </span>
                                        <span v-else class="badge badge-danger tienda-opcion-badge">
                                            Agotado
                                        </span>
                                    </div>
                                    <div v-if="opcion.FECHA_EXPIRACION" class="tienda-opcion-fecha-expiracion" :class="{'tienda-opcion-fecha-expirada': fecha_expiro(opcion.FECHA_EXPIRACION)}">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>Expira: {{formatear_fecha(opcion.FECHA_EXPIRACION)}}</span>
                                    </div>
                                </div>

                                <!-- Vista Expandida (solo cuando está seleccionada) -->
                                <div v-if="opcion_seleccionada && opcion_seleccionada.ID === opcion.ID"
                                    class="tienda-opcion-expanded-view">
                                    <p v-if="opcion.DESCRIPCION" class="tienda-opcion-descripcion">
                                        {{opcion.DESCRIPCION}}</p>
                                    <span v-if="opcion.CATEGORIA" class="tienda-opcion-categoria">
                                        <strong>Categoría:</strong> {{opcion.CATEGORIA}}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer del modal con botón de acción -->
                <div class="tienda-modal-footer">
                    <button v-if="recompensa_actual && recompensa_actual.ya_canjeada"
                        @click="mostrar_modal_certificado(recompensa_actual)" class="btn btn-info">
                        <i class="fas fa-certificate"></i> Ver certificado
                    </button>
                    <button v-else id="tienda-modal-action" @click="canjear_recompensa(recompensa_actual)"
                        :disabled="!opcion_seleccionada || (opcion_seleccionada && opcion_seleccionada.EXISTENCIAS_DISPONIBLES <= 0)"
                        :class="{'btn-disabled': !opcion_seleccionada || (opcion_seleccionada && opcion_seleccionada.EXISTENCIAS_DISPONIBLES <= 0)}">
                        Canjear ahora
                    </button>
                </div>
            </div>
        </div>

        <div id="tienda-modal-certificado" class="tienda-modal" @click="cerrar_modal_certificado">
            <div class="tienda-modal-content tienda-modal-certificado certificado-nuevo" @click.stop>

                <!-- Encabezado naranja con estrella -->
                <div class="certificado-top">
                    <!-- Contenedor de partículas -->
                    <div class="particulas-container" ref="particulasContainer"></div>
                    <div class="estrella-container">
                        <div class="estrella-outer">
                            <!-- Ondas expansivas -->
                            <div class="onda onda-1"></div>
                            <div class="onda onda-2"></div>
                            <div class="estrella-inner">
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                    <h3>¡Cupón activado!</h3>
                </div>

                <!-- Cuerpo blanco dinámico -->
                <div class="certificado-bottom">
                    <h4 class="cup-title">
                        {{ certificado_recompensa ? certificado_recompensa.NOMBRE : 'Nombre del cupón' }}
                    </h4>
                    <p class="cup-subtitle">
                        {{ certificado_recompensa ? certificado_recompensa.DESCRIPCION : 'Cupón del 100% de descuento'
                        }}
                    </p>

                    <div class="descarga-box">
                        <div class="descarga-info">
                            <i class="fas fa-info-circle"></i>
                            <div>
                                <strong>Descarga automática iniciada</strong>
                                <p>
                                    Si no se descargó automáticamente, haz clic en el botón de abajo para descargar tu
                                    certificado.
                                </p>
                            </div>
                        </div>
                    </div>

                    <button @click="descargar_certificado(certificado_recompensa)" class="btn-descargar">
                        Descargar certificado <i class="fas fa-file-pdf"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="tienda-modal-archivo" class="tienda-modal" @click="cerrar_archivo_modal">
            <div class="tienda-modal-content tienda-modal-archivo-content" @click.stop>
                <span class="tienda-close" @click="cerrar_archivo_modal">&times;</span>
                <div v-if="archivo_modal_tipo === 'image'" class="tienda-archivo-modal-body">
                    <img :src="archivo_modal_url" alt="Vista previa" class="img-fluid" style="max-width: 100%; max-height: 90vh;">
                </div>
                <div v-else-if="archivo_modal_tipo === 'pdf'" class="tienda-archivo-modal-body">
                    <iframe :src="archivo_modal_url" style="width: 100%; height: 100%; border: none;"></iframe>
                </div>
            </div>
        </div>

    </div>

    <!-- Start Potenciadores y Bonificaciones Area  -->
    <div id="vue-potenciadores" class="wrapper potenciadores-bonificaciones-wrapper" v-cloak>
        <div class="container potenciadores-bonificaciones-container">
            <div class="row potenciadores-bonificaciones-row-title">
                <div class="col-lg-12">
                    <div class="potenciadores-bonificaciones-section-title">
                        <h2 class="potenciadores-bonificaciones-title">Potenciadores y bonificaciones</h2>
                        <p class="potenciadores-bonificaciones-description">Completa retos especiales y obtén bonificaciones adicionales que te ayudarán a potenciar tu aprendizaje. ¡Cada esfuerzo cuenta y cada logro te acerca más a tus objetivos!</p>
                    </div>
                </div>
            </div>
            <div class="row potenciadores-bonificaciones-row-content">
                <div class="col-lg-6 col-sm-12" data-sal="slide-up" data-sal-duration="700">
                    <div class="potenciador-card">
                        <h3 class="potenciador-title">
                            <i class="fa-solid fa-rocket"></i>Potenciadores
                        </h3>
                        <p class="potenciador-description">
                            Los potenciadores son retos especiales que premian cuando entregas cierto número de evidencias del mismo tipo en un solo día. Por ejemplo: si entregas 3 evidencias de SER en un día, recibes un bonus especial. No dependen de fechas, sino de cumplir el reto.
                        </p>
                        <div v-if="potenciadores_activos && potenciadores_clases.length > 0" class="potenciadores-list">
                            <h4 class="potenciadores-subtitle">Potenciadores disponibles:</h4>
                            <div v-for="potenciador in potenciadores_clases" :key="potenciador.ID" class="potenciador-item">
                                <div class="potenciador-header">
                                    <strong class="potenciador-clase">{{potenciador.CLASE}}</strong>
                                    <span class="potenciador-badge">+{{potenciador.PUNTOS}} puntos</span>
                                </div>
                                <p class="potenciador-info">
                                    <i class="fa-solid fa-tasks"></i>
                                    Entrega <strong>{{potenciador.EVIDENCIAS_REQUERIDAS}}</strong> evidencias en un día
                                </p>
                                <p v-if="potenciador.DESCRIPCION" class="potenciador-descripcion">{{potenciador.DESCRIPCION}}</p>
                            </div>
                        </div>
                        <div v-else class="potenciador-empty">
                            <p>Los potenciadores estarán disponibles próximamente.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-12" data-sal="slide-up" data-sal-duration="700">
                    <div class="bonificacion-card">
                        <h3 class="bonificacion-title">
                            <i class="fa-solid fa-gift"></i>Bonificaciones
                        </h3>
                        <p class="bonificacion-description">
                            Las bonificaciones son oportunidades especiales para ganar puntos extra durante un tiempo limitado. Cuando una bonificación está activa, las actividades de cierta clase o módulo te dan puntos adicionales si las realizas dentro del período indicado.
                        </p>
                        <div class="bonificacion-info-box">
                            <p class="bonificacion-info-item">
                                <i class="fa-solid fa-calendar-days"></i>
                                <strong>Período limitado:</strong> Las bonificaciones tienen fechas de inicio y fin específicas.
                            </p>
                            <p class="bonificacion-info-item">
                                <i class="fa-solid fa-star"></i>
                                <strong>Puntos extra:</strong> Gana puntos adicionales por completar actividades durante el período activo.
                            </p>
                            <p class="bonificacion-info-item">
                                <i class="fa-solid fa-tag"></i>
                                <strong>Por clase:</strong> Cada bonificación está asociada a una clase específica de actividad.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Potenciadores y Bonificaciones Area  -->

<style>
.tienda-product-card img,
.tienda-image-container img
{
    width: 100%;
    max-width: 100%;
    height: auto;
    object-fit: contain;
    display: block;
}

.tienda-image-container
{
    width: 100%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.tienda-modal-image-container
{
    width: 100% !important;
    height: auto !important;
    min-height: 200px;
    max-height: 70vh;
    background: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 20px;
    overflow: hidden;
    position: relative;
    display: flex !important;
    align-items: center;
    justify-content: center;
    padding: 10px 0;
}

.tienda-modal-image-container img
{
    width: 100% !important;
    max-width: 100% !important;
    height: auto !important;
    min-height: auto !important;
    min-width: auto !important;
    object-fit: contain !important;
    object-position: center center;
    border-radius: 8px;
    transition: opacity 0.3s ease;
    position: relative !important;
    top: auto !important;
    left: auto !important;
    z-index: 1;
    display: block;
}

.tienda-modal-archivo-content
{
    max-width: 85vw !important;
    width: 85vw !important;
    max-height: 95vh !important;
    height: 95vh !important;
    margin: auto;
    padding: 20px;
    position: relative;
    display: flex;
    flex-direction: column;
}

.tienda-modal-archivo-content .tienda-close
{
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 35px;
    font-weight: bold;
    color: #333;
    cursor: pointer;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.9);
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.tienda-modal-archivo-content .tienda-close:hover
{
    background: rgba(255, 255, 255, 1);
    transform: scale(1.1);
}

.tienda-archivo-modal-body
{
    width: 100%;
    height: calc(100% - 20px);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: auto;
    padding: 0;
}

.tienda-archivo-modal-body img
{
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.tienda-archivo-modal-body iframe
{
    width: 100%;
    height: 100%;
    border: none;
}

@media (max-width: 768px)
{
    .tienda-modal-archivo-content
    {
        max-width: 95vw !important;
        width: 95vw !important;
        max-height: 98vh !important;
        height: 98vh !important;
        padding: 10px;
    }
}
</style>
</body>