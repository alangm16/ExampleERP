<!-- Page Content Start -->
<div id="mainContent">
    <section class="about-us-section page-about-us" id="about-us">
        <div class="about-us-video-background">
            <video id="about-us-video" muted playsinline loop webkit-playsinline preload="auto" disablePictureInPicture>
                Tu navegador no soporta el formato de video.
            </video>
            <div id="about-us-image-background" class="image-background"></div>
        </div>
        <div class="about-us-content" v-if="aboutText">
            <!-- <img src="assets/img/other/grunge5.png" alt="Textura de desgaste" class="about-us-texture"> -->
            <div class="about-us-container">
                <div class="about-us-text">
                    <p class="about-us-text" :style="{ color: aboutText.styles.color, fontSize: aboutText.styles.fontSize }">{{ aboutText.valor }}</p>
                    <!-- <p class="about-us-text-shadow" :style="{ color: aboutText.styles.color, fontSize: aboutText.styles.fontSize }">{{ aboutText.valor }}</p> -->
                </div>
            </div>
        </div>
    </section>
</div>
<!-- Page Content End -->
