<!-- Page Content Start -->
<div id="mainContent">
    <section class="contact-section page-contact" id="contact">
        <div class="contact-video-background">
            <video id="contact-video" autoplay muted playsinline loop webkit-playsinline="" x-webkit-airplay="deny" disablePictureInPicture defaultMuted preload="metadata">
                Tu navegador no soporta el formato de video.
            </video>
            <div id="contact-image-background" class="image-background"></div>
        </div>
        <div class="contact-content" v-if="contactItems.length > 0">
            <div class="contact-list">
                <!-- Elementos dinámicos desde Vue.js -->
                <div v-for="(item, index) in contactItems" :key="index" class="contact-item">
                    <p v-if="item.cargo" class="contact-role-small text-uppercase" :style="{ color: item.cargo.styles.color, fontSize: item.cargo.styles.fontSize }">{{ item.cargo.valor }}</p>
                    <a v-if="item.correo" :href="'mailto:' + item.correo.valor" class="contact-email-small text-uppercase" :style="{ color: item.correo.styles.color, fontSize: item.correo.styles.fontSize }">{{ item.correo.valor }}</a>
                    <p v-if="item.nombre" class="contact-name-big text-uppercase" :style="{ color: item.nombre.styles.color, fontSize: item.nombre.styles.fontSize }">{{ item.nombre.valor }}</p>
                    <p v-for="(extra, extraIndex) in item.extra" :key="extraIndex" class="contact-extra text-uppercase" :style="{ color: extra.styles.color, fontSize: extra.styles.fontSize }">{{ extra.valor }}</p>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- Page Content End -->
