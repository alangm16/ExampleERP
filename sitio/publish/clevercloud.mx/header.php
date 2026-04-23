<div id="menu-global">
    <ul>
        <li><a href="./inicio">Inicio</a></li>
        <li><a href="./clientes">Clientes</a></li>
        <li><a href="./nosotros">Nosotros</a></li>
        <li>
            <a id="btn-programas">Programas <i class="fas fa-chevron-down"></i></a>
            <ul id="menu-programas">
                <li><a href="./internship">Internship</a></li>
            </ul>
        </li>
        <li><a href="./contacto">Contacto</a></li>
    </ul>

    <section class="header--btn-container">
        <a href="https://clevercloudapp.com/" class="btn-header">Iniciar sesión &nbsp;<i class="fas fa-chevron-right"></i></a>
    </section>
</div>

<section id="header--hamburger-button">
<i class="fas fa-bars"></i>
</section>

<script type="text/javascript">
    let menu_programas = document.getElementById('menu-programas')
    let btn_programas = document.getElementById('btn-programas')
    let menu_programas_state = false
      
    btn_programas.addEventListener('click', () => {
        if(menu_programas_state) menu_programas.style.display = 'none';
        else menu_programas.style.display = 'flex';
        menu_programas_state = !menu_programas_state
    });

    btn_programas.addEventListener('blur', () => {
        menu_programas.style.display = 'none';
        menu_programas_state = false;
    });

    let menu_global = document.getElementById('menu-global')
    let btn_mobile = document.getElementById('header--hamburger-button')
    let menu_mobile_state = false
      
    btn_mobile.addEventListener('click', () => {
        if(menu_mobile_state) menu_global.style.display = 'none';
        else menu_global.style.display = 'grid';
        menu_mobile_state = !menu_mobile_state
    });

    btn_programas.addEventListener('blur', () => {
        menu_programas.style.display = 'none';
        menu_programas_state = false;
    });
</script>