<style>
  /* Estilos de la marca */
  :root {
    --degradado-naranja-caler: linear-gradient(90deg,
        rgb(241, 150, 77) 0%,
        rgb(236, 113, 13) 50%,
        rgb(210, 91, 26) 100%);
    --pantone-490: #642a0b;
    --degradado-azul-caler: linear-gradient(90deg,
        rgb(120, 179, 221) 0%,
        rgb(20, 144, 203) 58.43%,
        rgb(9, 122, 187) 100%);
    --pantone-660: #0066ac;

    --blanco-secundario: #e5e8e4;
    --naranja-oscuro: #ab471a;
    --azul-claro: #9cd4f0;
    --naranja-claro: #f29757;
  }

  header {
    background: #FFFFFF;
    padding: 10px 0;
    position: relative;  /* Fijar el header al top */
    top: 0;
    left: 0;
    right: 0;
    z-index: 1001; /* Asegura que el header esté encima del menú */
    transition: top 0.3s ease;
  }

  .headerarea__main__menu {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
  }

  .headerarea__main__menu a {
    color: #797979ff;
    margin: 0 15px;
    font-size: 17px;
    text-decoration: none;
    transition: color 0.3s ease;
  }

  .headerarea__main__menu a:hover {
    color: var(--pantone-660);
  }

  .btn-contact {
    background-color: var(--naranja-claro);
    color: white;
    padding: 8px 20px;
    border-radius: 8px;
    font-weight: bold;
    text-transform: uppercase;
    text-decoration: none;
    transition: background-color 0.3s ease;
  }

  .btn-contact:hover {
    background-color: var(--pantone-490);
  }
  .btn-contact-header {
    background-color: var(--naranja-claro);
    color: white;
    padding: 8px 20px;
    border-radius: 8px;
    font-weight: bold;
    text-transform: uppercase;
    text-decoration: none;
  }
  .btn-contact-header:hover {
    background-color: var(--pantone-490);
  }
  .btn-CTA-iniciarSesion {
    background-color: #0066AC;
    color: white;
    padding: 8px 20px;
    border-radius: 8px;
    font-weight: bold;
    text-transform: uppercase;
    text-decoration: none;
  }

  .btn-CTA-iniciarSesion:hover {
    background-color: #043e64ff;
  }

  /* Mobile Menu */
  #mobile-menu {
  display: none;
  background-color: #FFFFFF;
  position: fixed; 
  top: 50px; 
  right: 0;
  width: 100%;
  padding: 10px;
  text-align: center;
  z-index: 1000;
  max-height: 80vh;
  overflow-y: auto; 
  border-radius: 5px;
}

  #mobile-menu-button {
    display: none;
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    font-size: 30px;
    position: absolute;
    top: 10px;
    right: 10px;
  }
  #mobile-menu .btn-contact-header {
  background-color: var(--pantone-660); 
  color: white;
  padding: 8px 20px;
  border-radius: 8px;
  font-weight: bold;
  text-transform: uppercase;
  font-size: 13px;
  text-decoration: none;
  transition: background-color 0.3s ease, border 0.3s ease;
}
#mobile-menu .btn-contact-iniciarSesion {
  background-color: var(--naranja-claro);
  color: white;
  padding: 8px 20px;
  border-radius: 8px;
  font-weight: bold;
  text-transform: uppercase;
  font-size: 13px;
  text-decoration: none;
  transition: background-color 0.3s ease, border 0.3s ease;
}
.headerarea__main__menu.mobile-menu-open #mobile-menu {
  display: block;
  transform: translateY(0); 
  opacity: 1;
  z-index: 10;
}

  /* Mostrar el botón móvil en todos los anchos menores a 1024px */
  @media (max-width: 1024px) {
    #mobile-menu-button {
      display: inline-block;
    }
    body {
      padding-top: 68px;
    }
  }

  @media (min-width: 320px) and (max-width: 377px) {
    .headerarea__main__menu {
      flex-direction: column;
      align-items: flex-start; 
    }
    header {
      background: #FFFFFF;
      padding: 10px 0;
      position:fixed;  /* Fijar el header al top */
      top: 0;
      left: 0;
      right: 0;
      z-index: 1001; /* Asegura que el header esté encima del menú */
      transition: top 0.3s ease;
    }
    .btn-contact-iniciarSesion {
      padding: 10px 1px !important;
      width: 210px !important;
      align-self: center;
    }
    .btn-contact-header{
      padding: 10px 1px !important;
      width: 210px !important;
      align-self: center;
    }
    .headerarea__main__menu a {
      margin: 10px 0; 
      font-size: 13px !important;;
    }

    #mobile-menu-button {
      display: inline-block; 
    }

    .headerarea__main__menu.mobile-menu-open #mobile-menu {
      display: block; 
    }

    .headerarea__main__menu.hidden {
      display: none;
    }
  }

  @media (min-width: 376px) and (max-width: 421px) {
    .headerarea__main__menu a {
      font-size: 19px;
    }

    header {
      background: #FFFFFF;
      padding: 10px 0;
      position:fixed;  /* Fijar el header al top */
      top: 0;
      left: 0;
      right: 0;
      z-index: 1001; /* Asegura que el header esté encima del menú */
      transition: top 0.3s ease;
    }
    .btn-contact-iniciarSesion {
      padding: 10px 1px !important;
      width: 210px !important;
      align-self: center;
    }
    .btn-contact-header{
      padding: 10px 1px !important;
      width: 210px !important;
      align-self: center;
    }
  }

  @media (min-width: 420px) and (max-width: 641px) {
    .headerarea__main__menu {
      flex-direction: column;
      align-items: flex-start;
    }

    .headerarea__main__menu a {
      font-size: 20px;
    }
    header {
        position: fixed;  /* Fijar el header al top en móviles */
        top: 0;
        z-index: 1001;  /* Asegura que el header esté siempre encima del menú móvil */
    }
    #mobile-menu-button {
      display: inline-block;
    }

    .headerarea__main__menu.mobile-menu-open #mobile-menu {
      display: block;
    }
    .btn-contact-iniciarSesion {
      padding: 10px 1px !important;
      width: 210px !important;
      align-self: center;
    }
    .btn-contact-header{
      padding: 10px 1px !important; 
      width: 210px !important;
      align-self: center;
    }
  }

  @media (min-width: 640px) and (max-width: 756px) {
    .headerarea__main__menu {
      flex-direction: row; 
      justify-content: center;
    }
    header {
      background: #FFFFFF;
      padding: 10px 0;
      position:fixed;  /* Fijar el header al top */
      top: 0;
      left: 0;
      right: 0;
      z-index: 1001; /* Asegura que el header esté encima del menú */
      transition: top 0.3s ease;
    }
    .headerarea__main__menu a {
      font-size: 20px; 
      margin: 0 20px;
    }
    .btn-contact-iniciarSesion {
      padding: 10px 1px !important;  /* Reduce el tamaño de los botones */
      width: 240px !important;
      align-self: center;
    }
    .btn-contact-header{
      padding: 10px 1px !important;  /* Reduce el tamaño de los botones */
      width: 240px !important;
      align-self: center;
    }
  }

  .caler-logo {
    max-width: 150px;
  }

  .btn-contact-header {
    margin-top: 10px;
  }
</style>
<?php
require_once "includes/config.php";
require_once CALER_INCLUDES . "/session-manager.php";

// Detecta si el usuario está autenticado
$isLogged = CalerSessionManager::isAuthenticated();
$userData = $isLogged ? CalerSessionManager::getUserSession() : null;

?>
<script>
// Imprime el usuario en sesión en la consola del navegador
console.log("Datos de Usuario desde header:", <?php echo json_encode($userData); ?>);
</script>
<script src="https://cdn.tailwindcss.com"></script>

<header class="headerarea headerarea__3 header__sticky header__area">
  <div class="container desktop__menu__wrapper mx-auto flex justify-between items-center">
    <a href="index.html"><img loading="lazy"  src="./assets/img/logo.png" alt="logo" class="caler-logo"></a>

      <div class="headerarea__main__menu block lg:block">
          <nav class="block w-full px-6 py-4">
            <div class="flex justify-end items-center">
              <!-- Desktop Navigation -->
              <div class="hidden lg:flex items-center space-x-8">
                <a href="./inicio" class="text-gray-600 hover:subs-caler transition duration-300 font-medium">Inicio</a>
                <a href="./nosotros" class="text-gray-600 hover:subs-caler transition duration-300 font-medium">Nosotros</a>
                <a href="./cursos" class="text-gray-600 hover:subs-caler transition duration-300 font-medium">Cursos</a>
                <a href="./asesorias" class="text-gray-600 hover:subs-caler transition duration-300 font-medium">Asesorías</a>
                <a href="./auditorias" class="text-gray-600 hover:subs-caler transition duration-300 font-medium">Auditorías</a>
                <a href="./contacto" class="btn-contact text-white px-6 py-2 rounded-lg font-medium transition duration-300">Contáctanos</a>
                <?php if (!$isLogged): ?>
                  <a href="./login" class="ml-2 btn-CTA-iniciarSesion px-6 py-2 rounded-lg font-medium transition duration-300 text-white">Iniciar sesión</a>
                <?php else: ?>
                  <div class="relative ml-2 group">
                    <button class="btn-CTA flex items-center gap-2 focus:outline-none">
                      Cuenta
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                      </svg>
                    </button>
                    <div class="absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg border border-gray-200 z-50 opacity-0 group-hover:opacity-100 pointer-events-none group-hover:pointer-events-auto transition-opacity duration-200">
                      <a href="./perfil" class="block px-4 py-2 text-gray-700 hover:bg-blue-100 text-center">Mi perfil</a>
                      <a href="./cotizaciones" class="block px-4 py-2 text-gray-700 hover:bg-blue-100 text-center">Mis cotizaciones</a>
                      <button onclick="cerrarSesion()" class="block px-4 py-2 text-gray-700 hover:bg-blue-100 w-full text-center">Cerrar sesión</button>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
                                
              <!-- Mobile Menu Button -->
              <button id="mobile-menu-button" class="lg:hidden block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
              </button>
            </div>
      </div>
  </div>

  <!-- Menú móvil -->
  <div id="mobile-menu" class="hidden px-4 pb-4 lg:hidden">
    <nav class="flex flex-col space-y-2 pt-2">
        <a href="./inicio" class="text-gray-600 hover:subs-caler  py-2 font-medium">Inicio</a>
        <a href="./nosotros" class="subs-caler py-2 font-medium">Nosotros</a>
        <a href="./cursos" class="text-gray-600 hover:subs-caler py-2 font-medium">Cursos</a>
        <a href="./asesorias" class="text-gray-600 hover:subs-caler py-2 font-medium">Asesorías</a>
        <a href="./auditorias" class="text-gray-600 hover:subs-caler py-2 font-medium">Auditorías</a>
        <a href="./contacto" class="btn-contact-header text-white px-6 py-2 rounded-lg font-medium transition duration-300 text-center mt-2">Contáctanos</a>
        <?php if (!$isLogged): ?>
        <a href="./login" class="btn-contact-iniciarSesion text-white px-6 py-2 rounded-lg font-medium transition duration-300 text-center mt-2">Iniciar sesión</a>
        <?php else: ?>
          <a href="./perfil" class="btn-contact text-white px-6 py-2 rounded-lg font-medium transition duration-300 text-center mt-2">Mi perfil</a>
          <button onclick="cerrarSesion()" class="btn-contact text-white px-6 py-2 rounded-lg font-medium transition duration-300 text-center mt-2 w-full">Cerrar sesión</button>
        <?php endif; ?>
    </nav>
  </div>
</header>
<!-- FUNCIÓN DE CERRAR SESIÓN -->
<script>
  axios.defaults.withCredentials = true;
// Verificar que global_apiserver esté definido
if (typeof global_apiserver === 'undefined') {
    console.error('global_apiserver no está definido. Verificando si apiserver.js se cargó correctamente...');
    var global_apiserver = 'https://dev.clevertechnology.com.mx/dev/jaimeel/clevercloud/api';
}
axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['sesion'] = global_sesion;

function cerrarSesion() {
    axios.post(`${global_apiserver}/public/caler/logout/`)
    .then(response => {
        console.log('Response data:', response.data); // Para debug
        if (response.data.response === 'success') {
            window.location.href = './index';
        } else {
            alert('Error al cerrar sesión: ' + response.data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al cerrar sesión');
    });
}
</script>

<script>
  // Menú desplegable "Cuenta"
document.addEventListener("DOMContentLoaded", function () {
    const cuentaBtn = document.querySelector('.group > .btn-CTA');
    const cuentaMenu = document.querySelector('.group > div.absolute');

    if (cuentaBtn && cuentaMenu) {
        cuentaBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            cuentaMenu.classList.toggle('opacity-0');
            cuentaMenu.classList.toggle('pointer-events-none');
        });

        // Cierra el menú si haces clic fuera
        document.addEventListener('click', function () {
            cuentaMenu.classList.add('opacity-0');
            cuentaMenu.classList.add('pointer-events-none');
        });

        // Evita que el menú se cierre si haces clic dentro
        cuentaMenu.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const links = document.querySelectorAll("nav a[href]");
    const currentPath = window.location.pathname;

    links.forEach(link => {
        link.classList.remove("subs-caler", "border-b-2", "border-subs");

        const linkPath = new URL(link.href).pathname;

        if (linkPath === currentPath && !linkPath.endsWith("/contacto")) {
            link.classList.add("subs-caler", "border-b-2", "border-subs");
        }
    });

    const menuBtn = document.getElementById("mobile-menu-button");
    const menu = document.getElementById("mobile-menu");

    if (menuBtn && menu) {
        menuBtn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });

        // Escucha clics dentro del menú móvil usando delegación de eventos
        menu.addEventListener("click", (e) => {
            if (e.target.tagName === "A" && !menu.classList.contains("hidden")) {
                menu.classList.add("hidden");
            }
        });
    }
});
</script>