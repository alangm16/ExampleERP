<div id="mainContent">
    <section class="directors-section" :class="{ 'videos-ready': videoReady }" id="umbral" v-cloak>
        <!-- Fondo negro -->
        <div class="directors-background"></div>
        
        <div v-if="noElementsMessage" class="no-elements">
            {{ noElementsMessage }}
        </div>
        
        <!-- Contenedor de media que se muestra al hacer hover -->
        <div class="director-media-container hidden" data-permalink=""></div>
        
        <!-- Capa oscura superpuesta -->
        <div class="directors-video-overlay"></div>
        <div class="sello-image sello-01 pos-default"></div>
        <div class="directors-content">
            <div class="directors-container">
                <div class="directors-list-container">
                    <!-- Lista de directores (se genera dinámicamente) -->
                    <ul class="directors-names umbral-names" v-show="!loading">
                        <!-- Los elementos <li> se generarán dinámicamente desde JavaScript -->
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>