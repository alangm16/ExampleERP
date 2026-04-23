<!-- Footer section start -->


<div class="footer-2">
    <div class="container-fluid pb-5">
        <div class="text-center d-none d-md-block">
            <a href="<?= $ref_rel; ?>inicio" class="d-flex justify-content-center">
                <img src="<?= $ref_rel; ?>assets/images/manzana.png" style="height: 44px; margin-left: 7px;">
            </a>
        </div>
        <div class="text-center d-md-none">
            <a href="<?= $ref_rel; ?>inicio" class="d-flex justify-content-center">
                <img src="<?= $ref_rel; ?>assets/images/manzana.png" style="height: 100px; margin-left: 7px;">
            </a>
        </div>
    </div>

    <nav id="responsive-menu" class="nav-wrap" style="border-top: 1px solid #ffffff; border-bottom: 1px solid #ffffff;">
        <ul class="menu text-uppercase" data-dropdown-menu data-responsive-menu="accordion medium-dropdown"
            style="justify-content: space-around; padding-left: 2%; padding-right: 2%;">
            <li class="single-sub parent-nav font-intertop2">
                <a id="toggleOffCanvas" data-toggle="offCanvasLeftSplit1" aria-expanded="false"
                    class="font-interfooter2">Diplomados y cursos</a>
            </li>

            <li class="single-sub parent-nav">
                <a href="eventos" class="font-interfooter2">Lo que nos mueve</a>
            </li>
            <li class="single-sub parent-nav">
                <a href="community" class="font-interfooter2">Por dónde empezar</a>
            </li>

            <li class="single-sub parent-nav">
                <a href="community" class="font-interfooter2">Comunidad</a>
            </li>

            <li class="single-sub parent-nav">
                <a href="recursos" class="font-interfooter2">Recursos</a>
            </li>

            <li class="single-sub parent-nav">
                <a href="contacto" class="font-interfooter2">Contacto</a>
            </li>
        </ul>
    </nav>

    <div class="row justify-content-center">
        <div class="col mx-auto pt-5 mb-3 mt-3">
            <ul class="list-inline" style="justify-content: space-around; text-align: center;">
                <li class="list-inline-item"><a href="https://www.facebook.com/foodforlifeinstitute">
                        <i class="fab fa-facebook-f" style="color: white !important; font-size: 20px;"></i>
                    </a></li>
                <li class="list-inline-item"><a href="https://www.instagram.com/foodforlifeinstitute/?hl=es">
                        <i class="fab fa-instagram" style="color: white !important; font-size: 20px;"></i>
                    </a></li>
            </ul>
        </div>
    </div>
</div>

<script>
    window.onload = function () {
        adjustFooterPosition();
        window.addEventListener('resize', adjustFooterPosition);
    };

    function adjustFooterPosition() {
        var wrapper = document.querySelector('.off-canvas-wrapper');
        var wrapperHeight = wrapper.clientHeight;
        var headerHeight;
        if (window.innerWidth >= 768) {
            headerHeight = document.querySelector('.fullheader').clientHeight;
        } else {
            headerHeight = document.querySelector('.fullheader2').clientHeight;
        }
        var windowHeight = window.innerHeight;
        var footer = document.querySelector('.footer-2');

        // Calcular la cantidad de píxeles necesarios para que el footer esté siempre hasta abajo
        var pixelsToBottom = windowHeight - (wrapperHeight + headerHeight) - footer.clientHeight;
    
        if (pixelsToBottom > 0) {
            //footer.style.position = 'fixed';
            footer.style.bottom = '0';
            wrapper.style.marginBottom = pixelsToBottom + 'px'; // Agregar el margen inferior al wrapper
        } else {
            footer.style.position = 'static';
            wrapper.style.marginBottom = '0'; // Restablecer el margen inferior del wrapper
        }
    }
</script>
