<div id="directors-new" v-cloak>
    <div class="directors-background"></div>
    <!-- Iteramos por cada grupo completo -->
    <div v-for="(group, groupIndex) in groupedVideos" :key="'group-' + groupIndex" class="director-group">
        <!-- Hero con video de fondo -->
        <section class="director-hero" 
                 v-if="group.hero"
                 @mouseenter="!isMobileComputed && playVideo($event)"
                 @mouseleave="!isMobileComputed && pauseVideo($event)"
                 @click="openVideoModal(group.hero)">
            <video loop muted playsinline webkit-playsinline :autoplay="isMobileComputed" preload="auto" class="background-video" disablePictureInPicture x5-video-player-type="h5" x5-video-player-fullscreen="true" :src="getSelectedUrl(group.hero)">
            </video>

            <div>
                <p class="director-name-new">{{ group.hero.film }}</p>
                <p class="director-name-film">{{ group.hero.name }}</p>
            </div>
        </section>
        <!-- Espaciador - Solo en desktop -->
        <div class="spacer" v-if="!isMobileComputed"></div>
        <!-- Sección de videos small y large para este grupo -->
        <section class="director-gallery">
            <div>
                <!-- Dos videos pequeños -->
                <div class="video-row" v-if="group.small.length > 0">
                    <div v-for="(video, i) in group.small" 
                         :key="'small-' + groupIndex + '-' + i" 
                         class="video-small"
                         @mouseenter="!isMobileComputed && playVideo($event)"
                         @mouseleave="!isMobileComputed && pauseVideo($event)"
                         @click="openVideoModal(video)">
                        <video loop muted playsinline webkit-playsinline :autoplay="isMobileComputed" preload="auto" disablePictureInPicture x5-video-player-type="h5" x5-video-player-fullscreen="true" :src="getSelectedUrl(video)">
                        </video>

                        <p class="video-title">{{ video.film }}</p>
                        <p class="video-subtitle">{{ video.name }}</p>
                    </div>
                </div>
                    <!-- Videos grandes -->
                <div v-for="(video, i) in group.big"
                        :key="'big-' + groupIndex + '-' + i"
                        class="video-large"
                        @mouseenter="!isMobileComputed && playVideo($event)"
                        @mouseleave="!isMobileComputed && pauseVideo($event)"
                        @click="openVideoModal(video)">
                    <video loop muted playsinline webkit-playsinline :autoplay="isMobileComputed" preload="auto" disablePictureInPicture x5-video-player-type="h5" x5-video-player-fullscreen="true" :src="getSelectedUrl(video)">
                    </video>

                        <p class="video-title">{{ video.film }}</p>
                        <p class="video-subtitle">{{ video.name }}</p>
                </div>
            </div>
        </section>
    </div>
    
    <!-- Modal de video -->
    <transition name="modal">
        <div v-if="modalVideo" class="video-modal" @click="closeVideoModal">
            <div class="video-modal-content" @click.stop>
                <button class="close-modal" @click="closeVideoModal">×</button>
                <div class="modal-video-wrapper">
                    <transition name="fade">
                        <div v-if="modalVideoLoading" class="modal-video-preloader">
                            <div class="modal-spinner">
                                <svg viewBox="0 0 100 100" class="modal-spinner__svg">
                                    <circle class="modal-spinner__track" cx="50" cy="50" r="42"></circle>
                                </svg>
                                <img src="00_Cicatriz/05_BrandSign/300ppi/CIC_BS04.png" alt="Cicatriz" class="modal-preloader__logo modal-logo-a">
                                <img src="00_Cicatriz/05_BrandSign/300ppi/CIC_BS0.png" alt="Cicatriz" class="modal-preloader__logo modal-logo-b">
                            </div>
                        </div>
                    </transition>
                    <video 
                        ref="modalVideoPlayer"
                        controls 
                        autoplay 
                        preload="metadata"
                        class="modal-video-player">
                        <source :src="modalVideo.vimeoUrl" type="video/mp4">
                    </video>
                </div>
                <div class="modal-video-info">
                    <h2 class="modal-video-title">{{ modalVideo.film }}</h2>
                    <p class="modal-video-subtitle">{{ modalVideo.name }}</p>
                </div>
            </div>
        </div>
    </transition>
</div>