<script>
    function ajustar_bombeo_industrias(){
        let device = document.body.getAttribute('data-device-mode');
        let carouselBombeoIndustrias = document.querySelector('.carousel-mobile');
        let deskBombeoIndustrias = document.querySelector('.content-desktop');
        let featuresItem = document.querySelectorAll('.features-item');
        let navButtons = document.querySelectorAll('.owl-prev, .owl-next');

        if(device === 'mobile'){
            carouselBombeoIndustrias.style.display = 'block';
            deskBombeoIndustrias.style.display = 'none';
            featuresItem.forEach(item => {
                item.style.height = 'auto';
            });
            navButtons.forEach(button => {
                button.style.setProperty('top', '50%', 'important');
            })
        }
        else {
            carouselBombeoIndustrias.style.display = 'none';
            deskBombeoIndustrias.style.display = 'block';
        }
    }

    window.addEventListener('DOMContentLoaded', function(){
        ajustar_bombeo_industrias();
        window.addEventListener('resize', ajustar_bombeo_industrias);
    })
</script>
<!-- Page Title Start -->
<section class="page-title-section" id="equipo-plantas-titulo">
    <div class="container">
        <div class="row">
            <div class="col-xl-12 text-center">
                <h2 class="text-uppercase text-white mrb-10">Plantas de tratamiento</h2>
                <ul class="mb-0 justify-content-center">
                    <li class="breadcrumb-item"><a href="./inicio" class="text-white">Inicio</a></li>
                    <li class="breadcrumb-item">Todo público</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- Page Title End -->

<style>
    .features-item {
        height: 98vh;
        margin-bottom: 20px;
    }
        .popup-overlay {
        display: none; /* Ocultamos el popup por defecto */
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 1000;
    }

    .popup-content {
        position: relative;
        flex-direction: column; /* Para que las imágenes se coloquen una debajo de la otra */
        justify-content: center; /* Centra horizontalmente */
        align-items: center; /* Centra verticalmente */        
        margin: 9% auto;
        padding: 20px;
        width: 80%;
        max-width: 600px;
        background: #fff;
        border-radius: 5px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        max-height: 80vh; /* Limita la altura máxima del contenido */
        overflow-y: auto; /* Habilita el scroll vertical si es necesario */
    }

    .popup-close {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 40px;
        cursor: pointer;
    }

    .popup-close:hover {
        color:#23629B;
    }
</style>

<!-- Services Section Start -->
<section class="service-section pdt-110 pdt-lg-105 pdb-80 tabcontent" id="bombasb2b">
    <div class="section-content">
        <div class="container content-desktop" style="display: block;">
            <div class="row">
                <?php for ($i = 1; $i <= 5; $i++) {
                    echo '
                            <div class="col-md-6 col-lg-4 col-xl-4">
                                <div class="features-item">
                                    <img src="' . $global_public_repo . '/' . $SECCIONES["Plantas_de_tratamiento"]["equipo-".$i."-imagen"][0] . '" alt="">
                                    <h4 class="service-title" style="margin-bottom: 2vh;">
                                        <a href="#" class="open-popup" data-popup="popup-'.$i.'">' . $SECCIONES["Plantas_de_tratamiento"]["equipo-".$i][0] . '</a>
                                    </h4>
                                    <p class="mrb-0">' . $SECCIONES["Plantas_de_tratamiento"]["equipo-".$i."-descripcion"][0] . '</p>
                                    <a class="service-link toggle-link open-popup" href="#" data-popup="popup-'.$i.'">Leer más<span class="fa fa-long-arrow-right mrl-10"></span></a>
                                    <a class="service-link toggle-link open-popup" href="#" data-popup="galeria-'.$i.'">Mostar galería<span class="fa fa-long-arrow-right mrl-10"></span></a>
                                </div>
                            </div>
                    ';
                } ?>
            </div>
        </div>

        <!-- Popups -->
        <?php for ($i = 1; $i <= 5; $i++) {
            echo '
                    <div class="popup-overlay" id="popup-'.$i.'">
                        <div class="popup-content">
                            <span class="popup-close">&times;</span>
                            <h4>' . $SECCIONES["Plantas_de_tratamiento"]["equipo-".$i][0] . '</h4>
                            </br><p>' . str_replace("\n", "<br>", $SECCIONES["Plantas_de_tratamiento"]["equipo-".$i."-descripcion-completa"][0]) . '</p>
                        </div>
                    </div>
            ';
        } ?>

        <?php for ($i = 1; $i <= 5; $i++) {
            echo '
                    <div class="popup-overlay" id="galeria-'.$i.'">
                        <div class="popup-content">
                            <span class="popup-close">&times;</span>                                                        
                            <img class="mb-3" src="' . $global_public_repo . '/' . $SECCIONES["Galeria"]["equipo-".$i."-galeria-1"][0] . '" alt="">
                            <img class="mb-3" src="' . $global_public_repo . '/' . $SECCIONES["Galeria"]["equipo-".$i."-galeria-2"][0] . '" alt="">
                            <img class="mb-3" src="' . $global_public_repo . '/' . $SECCIONES["Galeria"]["equipo-".$i."-galeria-3"][0] . '" alt="">
                            <img class="mb-3" src="' . $global_public_repo . '/' . $SECCIONES["Galeria"]["equipo-".$i."-galeria-4"][0] . '" alt="">
                        </div>
                    </div>
            ';
        } ?>

        <div class="container carousel-mobile" style="display: none;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="owl-carousel client-items">
                        <?php for ($i = 1; $i <= 5; $i++) {
                            echo '
                                <div class="col-md-6 col-lg-4 col-xl-4">
                                    <div class="features-item">
                                        <img src="' . $global_public_repo . '/' . $SECCIONES["Plantas_de_tratamiento"]["equipo-".$i."-imagen"][0] . '" alt="">
                                        <h4 class="service-title" style="margin-bottom: 2vh;">
                                            <a href="#" class="open-popup" data-popup="popup-'.$i.'">' . $SECCIONES["Plantas_de_tratamiento"]["equipo-".$i][0] . '</a>
                                        </h4>
                                        <p class="mrb-0">' . $SECCIONES["Plantas_de_tratamiento"]["equipo-".$i."-descripcion"][0] . '</p>
                                        <a class="service-link toggle-link open-popup" href="#" data-popup="popup-'.$i.'">Leer más<span class="fa fa-long-arrow-right mrl-10"></span></a>
                                    </div>
                                </div>
                            ';
                        } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Services Section End -->

<script>
        // JavaScript para abrir y cerrar popups
        document.querySelectorAll('.open-popup').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const popupId = link.getAttribute('data-popup');
            document.getElementById(popupId).style.display = 'block';
        });
    });

    document.querySelectorAll('.popup-close').forEach(closeBtn => {
        closeBtn.addEventListener('click', () => {
            closeBtn.closest('.popup-overlay').style.display = 'none';
        });
    });

    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('popup-overlay')) {
            e.target.style.display = 'none';
        }
    });
</script>