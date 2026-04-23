<?php
if (isset($_GET['buscar'])) {
    $search = htmlspecialchars($_GET['buscar']);
}
?>

<?php
    $current_page = basename($_SERVER['REQUEST_URI'], ".php");
?>
<script><?php echo 'let search_text = "'.$search.'";'; ?></script>
<body>

<style>
    @media screen and (max-width: 1024px) {
        .logo2 {
            width: 10vh !important;
        }
    }

    #sticky-header {
        z-index: 1040 !important;
    }
    
    /* Agregar padding vertical al header para separar el logo del borde superior */
    .main-menu-area {
        padding-top: 15px !important;
        padding-bottom: 15px !important;
    }
    
    /* SOLUCIÓN FORZADA para que todo esté en una línea */
    .main-menu-area .row {
        display: flex !important;
        align-items: center !important;
        flex-wrap: nowrap !important;
    }
    /*
    .col-xl-3.col-lg-3 {
        flex: 0 0 auto !important;
        width: auto !important;
        margin-right: 20px !important;
    }
    
    .col-xl-9.col-lg-9 {
        flex: 1 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 20px !important;
    }
    */
    .main-menu {
        flex: 1 !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .main-menu ul {
        display: flex !important;
        flex-wrap: nowrap !important;
        justify-content: flex-start !important;
        align-items: center !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        list-style: none !important;
        gap: 20px !important;
    }
    
    .main-menu ul li {
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .main-menu ul li a {
        text-decoration: none !important;
        display: block !important;
        padding: 8px 0 !important;
        transition: color 0.3s ease !important;
        white-space: nowrap !important;
    }
    
    .header-search {
        flex-shrink: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    /* Responsive para pantallas medianas */
    @media screen and (max-width: 1200px) {
        .main-menu ul li a {
            font-size: 14px !important;
            padding: 6px 0 !important;
        }
        
        .main-menu ul {
            gap: 15px !important;
        }
    }
    
    /* Responsive para pantallas pequeñas */
    @media screen and (max-width: 992px) {
        .main-menu ul {
            justify-content: flex-start !important;
            gap: 10px !important;
        }
        
        .main-menu ul li a {
            font-size: 13px !important;
            padding: 5px 0 !important;
        }
    }
    
    /* Botón hamburguesa para móviles */
    .mobile-menu-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 24px;
        color: #333;
        cursor: pointer;
        padding: 10px;
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
    }
    
    /* Menú móvil */
    .mobile-menu-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background: rgba(0,0,0,0.8);
        z-index: 9999;
    }
    
    .mobile-menu-panel {
        position: fixed;
        top: 0;
        right: -300px;
        width: 300px;
        height: 100vh;
        background: white;
        z-index: 10000;
        transition: right 0.3s ease;
        overflow-y: auto;
    }
    
    .mobile-menu-panel.active {
        right: 0;
    }
    
    .mobile-menu-header {
        background: #007bff;
        color: white;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .mobile-menu-close {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
    }
    
    .mobile-menu-nav {
        padding: 20px;
    }
    
    .mobile-menu-nav ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    
    .mobile-menu-nav ul li {
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-menu-nav ul li:last-child {
        border-bottom: none;
    }
    
    .mobile-menu-nav ul li a {
        display: block;
        padding: 15px 0;
        color: #333;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }
    
    .mobile-menu-nav ul li a:hover,
    .mobile-menu-nav ul li.active a {
        color: #007bff;
    }
    
    .mobile-search {
        padding: 20px;
        border-bottom: 1px solid #e9ecef;
    }
    
    .mobile-search-form {
        display: flex;
        gap: 10px;
    }
    
    .mobile-search-form input {
        flex: 1;
        padding: 10px;
        border: 1px solid #e9ecef;
        border-radius: 5px;
        outline: none;
    }
    
    .mobile-search-form button {
        background: #007bff;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
    }
    
    /* Mostrar botón hamburguesa en móviles */
    @media screen and (max-width: 768px) {
        .mobile-menu-toggle {
            display: block;
        }
        
        .main-menu {
            display: none !important;
        }
        
        .header-search {
            display: none !important;
        }
        
        .logo {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }
        
        .logo a {
            flex: 1;
        }
        
        .mobile-menu-toggle {
            position: relative;
            right: auto;
            top: auto;
            transform: none;
            margin-left: 15px;
        }
        
        /* Arreglar desbordamiento en móviles */
        .pl-165 {
            padding-left: 15px !important;
        }
        
        .pr-165 {
            padding-right: 15px !important;
        }
        
        .header-top-area {
            padding: 10px 15px !important;
        }
        
        .main-menu-area {
            padding: 10px 15px !important;
        }
        
        .logo2 {
            width: 50px !important;
        }
        
        .mobile-menu-toggle {
            margin-left: 10px;
            font-size: 20px;
        }
        
        .shop-menu ul {
            flex-direction: column !important;
            gap: 5px !important;
            align-items: center !important;
        }
        
        .shop-menu ul li a {
            font-size: 12px !important;
        }
        
        .header-top-info {
            font-size: 14px !important;
        }
        
        .bg-primary-blue-ultra {
            font-size: 12px !important;
            padding: 3px 8px !important;
        }
    }
    
    @media screen and (max-width: 576px) {
        .pl-165 {
            padding-left: 10px !important;
        }
        
        .pr-165 {
            padding-right: 10px !important;
        }
        
        .header-top-area {
            padding: 8px 10px !important;
        }
        
        .main-menu-area {
            padding: 8px 10px !important;
        }
        
        .logo2 {
            width: 50px !important;
        }
        
        .shop-menu ul li a {
            font-size: 11px !important;
        }
        
        .header-top-info {
            font-size: 12px !important;
        }
    }
    
    /* Estilos para las sugerencias de búsqueda */
    .suggestions {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 5px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
        max-height: 200px;
        overflow-y: auto;
    }
    
    .suggestions ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    
    .suggestions li {
        padding: 8px 12px;
        border-bottom: 1px solid #f8f9fa;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    
    .suggestions li:hover {
        background: #f8f9fa;
    }
    
    .suggestions li:last-child {
        border-bottom: none;
    }
</style>
<header>    
    <div class="header-top-area pl-165 pr-165">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-8 col-lg-6 col-md-6">
                    <div class="header-top-wrapper">
                        <div class="header-top-info d-none d-xl-block f-left">
                            <span style="font-size: 18px;"><!--i class="fas fa-heart"></i--> Bienvenidos a <a href="#"> <label class="text-primary-blue-ultra" style="font-size: 20px;">Medicinas</label> <label class="text-primary-red-ultra" style="font-size: 20px;">Ultra</label> </a>tu proveedor de confianza</span>
                        </div>
                        <div class="header-link f-left">
                            <span><a href="#" class="bg-primary-blue-ultra"><i class="fa-solid fa-phone"></i> 33 3618 6018</a></span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="header-top-right text-md-right">
                        <div class="shop-menu">
                            <ul>
                                <?php if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] == "true"): ?>
                                    <li><a href="<?php echo $ref_rel;?>perfil_cliente"><i class="fa-user-circle fa-solid"></i> Mi cuenta</a></li>
                                    <li><a href="<?php echo $ref_rel;?>carrito"><i class="fa-sharp fa-solid fa-cart-plus"></i> Carrito</a></li>
                                    <!--li><a href="wishlist.html"><i class="far fa-heart"></i> Wishlist</a></li-->
                                    <li><a href="<?php echo $ref_rel;?>login?logout=true"><i class="fa-lock fa-solid"></i> Cerrar sesión</a></li>
                                <?php else: ?>
                                    <li><a href="<?php echo $ref_rel;?>login"><i class="fa-sharp fa-solid fa-user-circle"></i> Iniciar sesión</a></li>
                                    <li><a href="<?php echo $ref_rel;?>carrito"><i class="fa-sharp fa-solid fa-cart-plus"></i> Carrito</a></li>
                                    <!--li><a href="wishlist.html"><i class="far fa-heart"></i> Wishlist</a></li-->
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="sticky-header" class="main-menu-area menu-01 pl-165 pr-165 py-4">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-xl-3 col-lg-3">
                    <div class="logo">
                        <a href="<?php echo $ref_rel;?>inicio"><img class="logo2" src="<?php echo $ref_rel ?>assets/img/logo/capsula_medicinas_ultra.png" alt="" style="width: 40%;"></a>
                    </div>
                    <!-- Botón hamburguesa para móviles -->
                    <button class="mobile-menu-toggle d-lg-none" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                <div class="col-xl-6 col-lg-6 d-none d-lg-block">
                    <div class="main-menu">
                        <nav id="mobile-menu">
                            <ul>
                                <li class="<?php echo $current_page == 'inicio'? 'active':'';?>">
                                    <a href="<?php echo $ref_rel;?>inicio" class="">Inicio</a>
                                </li>
                                <li class="<?php echo $current_page == 'tienda'? 'active':'';?>">
                                    <a href="<?php echo $ref_rel;?>tienda">Tienda</a>
                                </li>
                                <li class="<?php echo $current_page == 'contacto'? 'active':'';?>">
                                    <a href="<?php echo $ref_rel;?>contacto">Contacto</a>
                                </li>
                                <li class="<?php echo $current_page == 'Blog'? 'active':'';?>">
                                    <a href="<?php echo $ref_rel;?>blog">Labor Social</a>
                                </li>
                                <!--li class="<?php echo $current_page == 'blog_Donar'? 'active':'';?>">
                                    <a href="<?php echo $ref_rel;?>blog_Donar">Donativos</a>
                                </li-->
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 d-none d-lg-block">
                    <div id="header-search" class="header-search">
                        <form class="header-search-form" @submit.prevent="submitForm">
                            <input v-model="searchText" @input="fetchSuggestions" placeholder="Buscar"
                                name="buscar" type="text">
                            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                        </form>
                        <div v-if="suggestions.length" class="suggestions mt-2" style="position: absolute; z-index: 1000;">
                            <ul class="list-group">
                                <li v-for="suggestion in suggestions" :key="suggestion"
                                    @click="selectSuggestion(suggestion)"
                                    class="list-group-item list-group-item-action">
                                    {{ suggestion }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="extra-info">
        <div class="close-icon">
            <button>
                <i class="far fa-window-close"></i>
            </button>
        </div>
        <div class="logo-side mb-30">
            <a href="index.html">
                <img src="<?php echo $ref_rel ?>assets/img/logo/logo1.png" alt="">
            </a>
        </div>
        <div class="side-info mb-30">
            <div class="contact-list mb-30">
                <h4>Office Address</h4>
                <p>123/A, Miranda City Likaoli
                    Prikano, Dope</p>
            </div>
            <div class="contact-list mb-30">
                <h4>Phone Number</h4>
                <p>+0989 7876 9865 9</p>
                <p>+(090) 8765 86543 85</p>
            </div>
            <div class="contact-list mb-30">
                <h4>Email Address</h4>
                <p><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="9bf2f5fdf4dbfee3faf6ebf7feb5f8f4f6">[email&#160;protected]</a></p>
                <p><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="d8bda0b9b5a8b4bdf6b5b9b1b498b0adb5f6bbb7b5">[email&#160;protected]</a></p>
            </div>
        </div>
        <div class="instagram">
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p1.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p2.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p3.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p4.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p5.jpg" alt="">
            </a>
            <a href="#">
                <img src="<?php echo $ref_rel ?>assets/img/portfolio/p6.jpg" alt="">
            </a>
        </div>
        <div class="social-icon-right mt-20">
            <a href="#">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#">
                <i class="fab fa-google-plus-g"></i>
            </a>
            <a href="#">
                <i class="fab fa-instagram"></i>
            </a>
        </div>
    </div>
</header>

<!-- Menú móvil -->
<div class="mobile-menu-overlay" id="mobileMenuOverlay">
    <div class="mobile-menu-panel" id="mobileMenuPanel">
        <div class="mobile-menu-header">
            <h5>Menú</h5>
            <button class="mobile-menu-close" onclick="toggleMobileMenu()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="mobile-search">
            <form class="mobile-search-form" @submit.prevent="submitForm">
                <input v-model="searchText" placeholder="Buscar" name="buscar" type="text">
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
        
        <div class="mobile-menu-nav">
            <ul>
                <li class="<?php echo $current_page == 'inicio'? 'active':'';?>">
                    <a href="<?php echo $ref_rel;?>inicio">Inicio</a>
                </li>
                <li class="<?php echo $current_page == 'tienda'? 'active':'';?>">
                    <a href="<?php echo $ref_rel;?>tienda">Tienda</a>
                </li>
                <li class="<?php echo $current_page == 'contacto'? 'active':'';?>">
                    <a href="<?php echo $ref_rel;?>contacto">Contacto</a>
                </li>
                <li class="<?php echo $current_page == 'Blog'? 'active':'';?>">
                    <a href="<?php echo $ref_rel;?>blog">Labor Social</a>
                </li>
                <!--li class="<?php echo $current_page == 'blog_Donar'? 'active':'';?>">
                    <a href="<?php echo $ref_rel;?>blog_Donar">Donativos</a>
                </li-->
            </ul>
        </div>
    </div>
</div>
<script>
// Función para alternar el menú móvil
function toggleMobileMenu() {
    const overlay = document.getElementById('mobileMenuOverlay');
    const panel = document.getElementById('mobileMenuPanel');
    
    if (overlay.style.display === 'block') {
        // Cerrar menú
        overlay.style.display = 'none';
        panel.classList.remove('active');
        document.body.style.overflow = '';
    } else {
        // Abrir menú
        overlay.style.display = 'block';
        panel.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

// Cerrar menú al hacer clic en un enlace
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuLinks = document.querySelectorAll('.mobile-menu-nav a');
    mobileMenuLinks.forEach(link => {
        link.addEventListener('click', function() {
            toggleMobileMenu();
        });
    });
    
    // Cerrar menú al hacer clic en el overlay
    document.getElementById('mobileMenuOverlay').addEventListener('click', function(e) {
        if (e.target === this) {
            toggleMobileMenu();
        }
    });
    
    // Cerrar menú con ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const overlay = document.getElementById('mobileMenuOverlay');
            if (overlay.style.display === 'block') {
                toggleMobileMenu();
            }
        }
    });
});

// Vue.js para la búsqueda
new Vue({
    el: '#header-search',
    data: {
        searchText: '<?php echo $search; ?>',
        suggestions: []
    },
    methods: {
        async fetchSuggestions() {
            if (this.searchText.length < 3) {
                this.suggestions = [];
                return;
            }
            try {
                const response = await axios.get(`${global_apiserver}/public/nodum/productos/sugerencias/?busqueda=${encodeURIComponent(this.searchText)}`);
                if (response.data.response === "success") {
                    this.suggestions = response.data.data;
                } else {
                    this.suggestions = [];
                }
            } catch (error) {
                this.suggestions = [];
            }
        },
        selectSuggestion(suggestion) {
            this.searchText = suggestion;
            this.suggestions = [];
        },
        submitForm() {
            window.location.href = 'tienda?buscar=' + encodeURIComponent(this.searchText);
        }
    }
});

// Vue.js para la búsqueda móvil
new Vue({
    el: '.mobile-search',
    data: {
        searchText: '<?php echo $search; ?>'
    },
    methods: {
        submitForm() {
            window.location.href = 'tienda?buscar=' + encodeURIComponent(this.searchText);
        }
    }
});
</script>  
</body>