<header class="headerarea headerarea__3 header__sticky header__area">
    <div class="container desktop__menu__wrapper mx-auto flex justify-between items-center">
        <!-- Logo -->
        <div class="header-logo">
            <a href="./inicio" class="logo-link">
                <img src="./assets/images/logo PNG'S/blanco/LOGOTIPO blanco-01.png" alt="Libros Que Te Llegan">
            </a>
        </div>


        <!-- Navegación central -->
        <div class="header-navigation">
            <nav class="nav-menu">
                <div class="nav-links">
                    <a href="inicio#que-es"
                        class="nav-link text-white hover:text-green transition duration-300 font-medium">¿Qué es?</a>
                    <a href="inicio#como-funciona"
                        class="nav-link text-white hover:text-green transition duration-300 font-medium">¿Cómo funciona?</a>
                    <a href="inicio#libros"
                        class="nav-link text-white hover:text-green transition duration-300 font-medium">Libros</a>
                    <a href="inicio#faq"
                        class="nav-link text-white hover:text-green transition duration-300 font-medium">FAQ</a>
                    <a href="inicio#contacto"
                        class="nav-link text-white hover:text-green transition duration-300 font-medium">Contacto</a>
                </div>
            </nav>
        </div>


        <!-- Botones de acción -->
        <div class="header-actions">
            <div class="action-buttons">
                <!--
                <a href="./regalo"
                    class="btn-secondary border border-black text-black px-6 py-2 rounded-lg font-medium transition duration-300 hover:bg-black hover:text-white">Regálalo</a>
                -->
                <a class="br-suscribete" href="inicio#suscribete-ahora"
                    class="btn-primary bg-bldeack text-white px-6 py-2 rounded-lg font-medium transition duration-300 hover:bg-gray-800">Suscríbete</a>
            </div>
        </div>

        <!-- Botón móvil -->
        <button id="mobile-menu-button"
            class="mobile-menu-btn lg:hidden p-2 rounded-lg transition-all border border-white border-opacity-20">
                <svg class="w-6 h-6 stroke-white" fill="none" stroke="" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16" />
                </svg>
        </button>
    </div>

    <!-- Menú móvil -->
    <div id="mobile-menu" class="mobile-menu hidden px-4 pb-4 lg:hidden">
        <nav class="mobile-nav">
            <a href="inicio#que-es" class="mobile-link text-white hover:text-green py-2 font-medium">¿Qué es?</a>
            <a href="inicio#como-funciona" class="mobile-link text-white hover:text-green py-2 font-medium">¿Cómo
                Funciona?</a>
            <a href="inicio#libros" class="mobile-link text-white hover:text-green py-2 font-medium">Libros</a>
            <a href="inicio#faq" class="mobile-link text-white hover:text-green py-2 font-medium">FAQ</a>
            <a href="inicio#contacto" class="mobile-link text-white hover:text-green py-2 font-medium">Contacto</a>
            <div class="mobile-buttons mt-4 space-y-2 px-6">
                <a href="./regalo"
                    class="mobile-btn-secondary border border-gray-600 text-gray-600 w-full py-2 rounded-md font-medium transition duration-300 hover:bg-gray-600 hover:text-white block text-center">
                    Regálalo
                </a>
                <a href="inicio#planes"
                    class="mobile-btn-primary bg-black text-white w-full py-2 rounded-md font-medium transition duration-300 hover:bg-gray-800 block text-center">
                    Suscríbete
                </a>
            </div>
        </nav>
    </div>
</header>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const links = document.querySelectorAll(".nav-link, .mobile-link");

        // Función para activar un link
        function activateLink(clickedLink) {
            links.forEach(link => {
                link.classList.remove("text-black", "border-b-2", "border-black");
            });
            clickedLink.classList.add("text-black", "border-b-2", "border-black");
        }
        links.forEach(link => {
            link.addEventListener("click", function (e) {
                activateLink(this);
            });


        });

        // Menú móvil
        const menuBtn = document.getElementById("mobile-menu-button");
        const menu = document.getElementById("mobile-menu");

        if (menuBtn && menu) {
            menuBtn.addEventListener("click", () => {
                menu.classList.toggle("hidden");
            });

            menu.addEventListener("click", (e) => {
                if (e.target.tagName === "A" && !menu.classList.contains("hidden")) {
                    menu.classList.add("hidden");
                }
            });
        }
    });
</script>