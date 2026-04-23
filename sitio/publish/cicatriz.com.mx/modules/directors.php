<div id="mainContent">
    <section class="directors-section" :class="{ 'videos-ready': videoReady }" id="directors" v-cloak>
        <div class="directors-background"></div>
        <div v-if="noElementsMessage" class="no-elements">
            {{ noElementsMessage }}
        </div>
        <!-- Contenedor de media que se muestra al hacer hover -->
        <div class="director-media-container hidden" data-permalink=""></div>
        <div class="directors-video-overlay"></div>
        <div class="sello-image sello-01 pos-default"></div>
        <div class="directors-content">
            <div class="directors-container">
                <div class="directors-list-container">
                    <ul class="directors-names" v-show="!loading">
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>