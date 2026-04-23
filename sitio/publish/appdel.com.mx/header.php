<script>
    //desplazar hacia otra seccion
    function desplazarSeccion(idSeccion) {
        const seccion = document.getElementById(idSeccion);

        seccion.scrollIntoView({
            behavior: 'smooth', 
            block: 'start'       
        });
    }
</script>
<style>
    @media only screen and (min-width: 1200px){
        header{
            padding: 15px 0;
        }
    }
</style>
<!-- Header area start here -->
<header class="header-area header-three-area">
        <div class="container header__container">
            <div class="header__main">
                <a href="index.php.html" class="logo">
                    <img src="assets/images/inuvika-logo/logo-blanco.png" alt="logo">
                </a>
                <!--
                <div class="main-menu">
                    <nav>
                        <ul>
                            <li class="has-megamenu">
                                <a href="#0">Inicio</a>
                            </li>
                            <li><a href="#0">About</a></li>
                            <li>
                                <a href="#0">Services</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                -->
                <div class="d-none d-lg-inline-block">
                    <a href="#0" class="btn-one" onclick="desplazarSeccion('sContacto')">Contacto <i class="fa-solid fa-arrow-right-long"></i></a>
                </div>
                <!-- <div class="bars d-block d-lg-none">
                    <i id="openButton" class="fa-solid fa-bars"></i>
                </div> -->
            </div>
        </div>
    </header>
    <!-- Header area end here -->

    <!-- Sidebar area start here -->
    <div id="targetElement" class="sidebar-area sidebar__hide">
    <div class="sidebar__overlay"></div>
    <a href="#0" class="logo mb-40">
        <img src="assets/images/inuvika-logo/logo-blanco.png" alt="logo">
    </a>
    <div class="mobile-menu overflow-hidden"></div>
    <ul class="info pt-40">
        <li class="py-2"><i class="fa-solid primary-color fa-phone-volume"></i> <a href="#0">+52 55-5669-2998</a>
        </li>
        <li><i class="fa-solid primary-color fa-paper-plane"></i> <a href="#0">contacto@appdel.com.mx</a></li>
    </ul>
    <button id="closeButton" class="text-white"><i class="fa-solid fa-xmark"></i></button>
    </div>    
    <!-- Sidebar area end here -->