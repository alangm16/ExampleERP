<style>
 /*   .footer-article { display: none !important; } .division-article { display: none !important; } */ #categories { display: none !important; } .articles__mobile.editable { display: none !important; }

    .author-article img {
    width: 19.74px !important;
    height: 19.74px !important;
    margin-top: -5px;
    margin-bottom: -5px;
    }
    .container-fecha-editar {
    margin-top: 5px;
    width: 470px;
    }
    .categoria-badge {
        max-width: 100px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    /* Estilo general de alertas */
    .swal2-custom-popup {
        background-color: #F1928D !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        color: white !important;
    }
    .round{
        margin: 0px !important;
        margin-left: 5px !important;
    }

    .swal2-custom-icon {
        color: white !important;
    }

    .swal2-custom-title {
        font-size: 16px !important;
        color: #ffffff !important;
        text-align: left;
        font-weight: bold;
        margin-bottom: 5px;
    }
    .verified-icon{
        width:16px;
        height:16px;
        display:inline-block;
        vertical-align:middle;
        margin-left:6px;
    }
    .profile-title{
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .profile-name-row{
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .profile-username{
        margin: 0;
        color: grey;
    }

    .swal2-custom-content {
        font-size: 14px !important;
        text-align: left;
        color: #ffffff !important;
    }

    .swal2-custom-text {
        font-size: 14px;
        color: #ffffff !important;
        /* Forzar el texto blanco */
    }

    .swal2-icon.swal2-success {
        color: white;
        border-color: white;
    }

    .swal2-icon.swal2-success .swal2-success-ring {
        border-color: white;
    }

    .swal2-icon.swal2-success .swal2-success-line-tip,
    .swal2-icon.swal2-success .swal2-success-line-long {
        background-color: white;
    }

    .swal2-popup.swal2-toast {
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    .swal2-icon.swal2-error {
        color: white;
        border-color: white;
    }

    .swal2-icon.swal2-error .swal2-x-mark-line-left,
    .swal2-icon.swal2-error .swal2-x-mark-line-right {
        background-color: white;
    }
    .articles {
        margin-top: 0px !important;
        gap: 0px;
    }
    .resume-article {
        display: flex;
        max-width: 100vw !important;
        margin-left: 24px;
        -ms-flex-align: center;
        position: relative;
        width: -webkit-fill-available;
        position: relative;
    }

    .content-anclado span {
        display: flex !important;
        align-items: center !important;
    }

    .anclado-link,
    .no-anclado-link,
    .archivar-link {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .anclado-link svg,
    .no-anclado-link svg,
    .archivar-link svg {
        display: block !important;
    }

    .resume-article.card-mis-articulos .short.para.solito {
    display: flex;
    max-width: -webkit-fill-available;
    margin-left: 24px;
    -ms-flex-align: center;
    }

    .fecha-article {
        position: relative;
        margin-bottom: 11px;
    }

    .fecha-article .edit {
        position: absolute;
        left: -3%;
        top: 10%;
    }
    .contenidoPerfil {
        display: flex;
        flex-direction: column;
        margin-top: 20px;
    }
    .contenidoPerfil h3 {
        margin-bottom: 0;
        font-family: 'Roboto';
        font-weight: 600;
        font-size: 33.96px;
    }
    .contenidoPerfil p {
        font-family: 'Roboto';
        font-weight: 400;
        font-size: 11.93px;
    }
    .perfil-header h3 {
        font-size: 24px;
        margin: 0;
    }
    .round.edit:hover {
        background-color: #e2988f !important;
    }

    .round.edit:hover svg {
        fill: white !important;
    }

    .perfil-info {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        align-items: center;
        margin-top: 10px;
    }

    /* Para pantallas pequeñas (menores a 880px) */
    @media (max-width: 880px) {
        .perfil-info {
            flex-direction: column; 
            align-items: flex-start; 
        }

        .dropdown {
            width: 100%; /* opcional, para que ocupe todo el ancho */
            justify-content: flex-start;
        }
    }

    .info-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        min-width: 55px!important;
    }
    .info-number {
        font-size: 10px;
        font-weight: bold;
        margin-right: 5px;
    }
    .info-label {
        font-size: 9px;
        color: white;
    }
    .bio-container {
        display: flex;
        margin-top: 2%;
        margin-bottom: 1%;
        margin-left: auto;          /* ← centrar bloque */
        margin-right: auto;         /* ← centrar bloque */
        width: 60%;                 /* ← ancho cómodo y consistente */
        justify-content: center;
        align-items: center;        /* ← centra verticalmente el contenido interno */
        text-align: center;         /* ← centra el texto de la bio */
    }

    .bio-content {
        display: flex;
        flex-direction: column;
        align-items: center;        /* ← alinea texto e íconos al centro */
        width: 100%;
    }
    
    .bio-container p {
        font-family: 'Roboto', sans-serif;
        font-size: 12.64px;
        margin: 0;
        margin-bottom: 10px;
    }
    
    .link-externo-inline {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #e2988f;
        text-decoration: none;
        font-family: 'Roboto', sans-serif;
        font-size: 12.64px;
        font-weight: 500;
        border: 1px solid #e2988f;
        background-color: white;
        padding: 4px 8px;
        border-radius: 10px;
        transition: all 0.3s ease;
        margin-bottom: 0;
        align-self: flex-start;
    }
    
    .link-externo-inline:hover {
        background-color: #e2988f;
        color: white;
        text-decoration: none;
    }

    .dark .link-externo-inline {
        border: 1px solid #e2988f;
        background-color: transparent;
        color: white;
    }

    .dark .link-externo-inline:hover {
        background-color: #e2988f;
        color: white;
    }
    
    .link-externo-inline svg {
        flex-shrink: 0;
        width: 14px;
        height: 14px;
    }
    
    .link-text-inline {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 250px;
        font-size: 11px;
    }

    @media (max-width: 885px) {
        .categoria-article{
            right: 0px !important;
        }
    }

    @media screen and (max-width: 1023px) {
        .menu-lateral ul li #articulosMenu .menu-icon * {
            stroke: #f57d76 !important;
            fill: #f57d76 !important;
        }
    }
    
    @media (max-width: 480px) {
        .bio-container {
            margin-left: 10%;
            margin-right: 10%;
            width: 80%;
        }
        
        .link-externo-inline {
            font-size: 11px;
            padding: 5px 8px;
            max-width: 200px;
        }
        
        .link-externo-inline svg {
            width: 12px;
            height: 12px;
        }
        
        .link-text-inline {
            max-width: 200px;
            font-size: 10px;
        }
        
        .bio-container p {
            font-size: 11px;
        }
    }
    /* Estilos de menu lateral. */
    .menu-lateral ul li #articulosMenu .menu-icon *{
        fill: #f57d76;
        stroke: #f57d76;
    }

    .menu-lateral ul li #articulosMenu .menu-icon svg {
        fill: #f1928d;
        transform: scale(1.2);
    }
    @keyframes expandAfter {
        from {
            width: 0;
        }

        to {
            width: 55px;
        }
    }
    .menu-lateral ul li #articulosMenu::after {
        animation: expandAfter 0.4s ease forwards;
    }
    .menu-lateral ul li #articulosMenu::after {
        width: 55px;
    }
    .round.edit svg {
        fill: #ffffff !important;
        width: 14px !important;
        height: 14px !important;
    }

    .archivar-link svg {
        fill: none !important;
        stroke: #8c8a8a !important;
    }

    .archivar-link:hover svg {
        fill: none !important;
        stroke: #f1928d !important;
    }

    .anclado-link:hover svg,
    .no-anclado-link:hover svg {
        fill: #f1928d !important;
        stroke: #f1928d !important;
    }
    .resume-article .no-anclado-link {

        top: 5px;
    }
    .resume-article:hover .no-anclado-link {
        cursor: pointer;
    }
    .no-anclado-link:hover .icon-path {
        fill: #e2988f;
        cursor: pointer;
    }
    .resume-article .no-anclado-link {
        visibility: hidden;
        top: 5px;
    }
    .resume-article:hover .no-anclado-link {
        visibility: visible;
        cursor: pointer;
    }
    .no-anclado-link:hover .icon-path {
        fill: #e2988f;
        cursor: pointer;
    }
    input[type="file"] {
        display: none;
    }
    .row {
        display: flex;
        flex-direction: row;
        align-items: center;
        margin-bottom: 15px;
        width: 100%;
        padding: 5px;
    }
    .compartir {
        display: flex;
        justify-content: center;
        align-items: center;
        position: fixed;
        flex-direction: column;
        z-index: 9999 !important;
        height: auto;
    }
    .modal h2 {
        color: black;
        font-size: 20px;
        position: relative;
        color: #7a7979;
        width: 100%;
        margin-bottom: 20px;
    }
    .modal h2::after {
        content: '';
        position: absolute;
        display: block;
        width: 100%;
        height: 1px;
        bottom: -10px;
        background-color: #D6D5D5;
    }
    .modal p {
        color: black;
        font-size: 19.38px;
    }
    .cabecera-perfil {
        margin-top: 10px;
    }
    .articles {
        width: 60%;
    }
    @media only screen and (min-width:360px) and (max-width: 884px) {
        .categories-my-profile li {
            background-color: #696969;
        }

        .categories-my-profile li a {
            color: white;
        }

        .dark .categories-my-profile li {
            background-color: transparent;
        }

        .dark .categories-my-profile li a {
            color: white !important;
        }

        .titulo-inicio svg {
            width: 22px !important;
            height: 22px !important;
            transform: translateY(15px)!important; 
        }
    }

    .cropper-container {
        position: relative;
        width: 100%;
        height: 100%;
        max-width: 400px;
        max-height: 400px;
        margin: auto;
    }


    .titulo-inicio {
        display: flex;
        align-items: center;
        gap: 6px;
        padding-left: 20px;
    }

    .titulo-inicio svg {
        width: 33px;
        height: 33px;
        margin: 0;
        padding: 0;
        display: block;
        transform: translateY(11px);
        fill: #363636;
        stroke: #363636;
    }

    .dark .titulo-inicio svg {
        fill: #f2efe6;
        stroke: #f2efe6;
    }

    .titulo-inicio h1 {
        margin: 0;
        padding: 0;
    }

    .categoria-article{
        width: 100% !important;
        gap: 2px;
        display: flex;
        text-align: center;
    }

    /* Menú de categorías (mismo diseño que inicio.php) */
    .menu-categories {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 8px;
        background: #f1efe6;
        border: 2px solid #F1928D;
        border-radius: 25px;
        margin: 20px auto;
        max-width: 400px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .menu-categories li {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .menu-categories a {
        display: block;
        padding: 12px 24px;
        border-radius: 20px;
        color: #000000;
        font-weight: 600;
        font-size: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .menu-categories a:hover {
        background: rgba(0, 0, 0, 0.05);
    }

    .menu-categories a.active-category {
        background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
        color: white !important;
        text-decoration: none !important;
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
    }

    /* Modo oscuro */
    .dark .menu-categories {
        background: #2d2d2d;
        border: 2px solid #F1928D;
        box-shadow: 10px 10px 10px rgba(0, 0, 0, 0.3);
    }

    .dark .menu-categories a {
        color: #ffffff;
    }

    .dark .menu-categories a:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .dark .menu-categories a.active-category {
        background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
        color: white !important;
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.4);
    }

    /* Forzar color de texto según tema, solo en el menú de Mis Artículos */
    #categories-mis-articulos .menu-categories a,
    #categories-mis-articulos .menu-categories a:visited {
        color: #000000 !important; /* Light mode: negro */
    }

    .dark #categories-mis-articulos .menu-categories a,
    .dark #categories-mis-articulos .menu-categories a:visited {
        color: #ffffff !important; /* Dark mode: blanco */
    }

    /* Estado activo en light mode: texto blanco sobre fondo rosado */
    #categories-mis-articulos .menu-categories a.active-category,
    #categories-mis-articulos .menu-categories a.active-category:visited {
        color: #ffffff !important;
    }

    /* Mejora de usabilidad con muchas categorías (solo Mis Artículos) */
    #categories-mis-articulos {
        position: relative;
        max-width: 95%;
        width: 100%;
    }

    #categories-mis-articulos .menu-categories {
        max-width: 100%;
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
        flex-wrap: nowrap;
        justify-content: flex-start; /* evitar centrado que corta el primer chip */
        gap: 5px; /* más espacio entre chips */
        padding-inline: 5px; /* aire a los costados */
        scroll-padding-inline: 24px; /* snap no oculta el primero/último */
        -webkit-overflow-scrolling: touch; /* scroll suave en móviles */
    }

    #categories-mis-articulos .menu-categories.menu-categories--single {
        justify-content: center;
        align-items: center;
        padding-inline: 0;
        gap: 0;
    }

    #categories-mis-articulos .menu-categories.menu-categories--single::before,
    #categories-mis-articulos .menu-categories.menu-categories--single::after {
        display: none;
    }

    #categories-mis-articulos .menu-categories.menu-categories--single li,
    #categories-mis-articulos .menu-categories.menu-categories--single li:last-child {
        margin-right: 0;
    }
    #categories-mis-articulos .menu-categories::-webkit-scrollbar {
        height: 0; /* ocultar scrollbar en WebKit */
    }
    #categories-mis-articulos .menu-categories {
        scrollbar-width: none; /* ocultar scrollbar en Firefox */
    }
    #categories-mis-articulos .menu-categories li {
        scroll-snap-align: start;
        margin-right: 14px; /* fallback si gap no aplica */
    }
    #categories-mis-articulos .menu-categories li:last-child { margin-right: 20px; }

    /* Espaciadores virtuales para que el scroll llegue al inicio/fin exacto */
    #categories-mis-articulos .menu-categories::before,
    #categories-mis-articulos .menu-categories::after {
        content: "";
        display: block;
        flex: 0 0 2px; /* pequeño colchón visual */
    }
    #categories-mis-articulos .menu-categories {
        scroll-snap-type: x proximity;
    }
    #categories-mis-articulos .menu-categories a {
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        white-space: normal;
        flex: 0 0 auto; /* evitar que se encojan los chips */
        line-height: 1.3;
        box-sizing: border-box;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
        min-width: 100px;
        word-break: break-word;
        font-size: 12px;
        padding: 10px 14px;
        height: 32px;
    }

    /* Ajustes específicos para móvil */
    @media (max-width: 767px) {
        #categories-mis-articulos .menu-categories a {
            max-width: 150px; /* ancho controlado en móvil */
            min-width: 90px;
            padding: 5px 4px; /* padding más pequeño */
            font-size: 11px; /* texto más pequeño */
            line-height: 1.2;
        }
    }

    /* Ajustes para tablets */
    @media (min-width: 768px) and (max-width: 1024px) {
        #categories-mis-articulos .menu-categories a {
            max-width: 180px;
            padding: 5px 5px;
        }
    }

    /* Ajustes para desktop */
    @media (min-width: 1025px) {
        #categories-mis-articulos .menu-categories a {
            max-width: 220px; /* ancho controlado en desktop */
            padding: 5px 5px;
        }
    }


    .modal {
        position: fixed !important;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999 !important;
        background: white;
        padding: 24px;
        border-radius: 16px;
        width: 400px;
        max-width: 90vw;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.2);
        opacity: 1;
        transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
    }

    .modal h2 {
        font-size: 20px;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
        text-align: center;
        width: 100%;
    }

    .modal-contenido {
        display: flex;
        align-items: center;
        width: 100%;
        gap: 12px;
        padding: 12px 0;
        flex-wrap: wrap;
    }

    #input-link {
        flex-grow: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        background-color: #f7f7f8;
        color: #333;
        outline: none;
        min-width: 60%;
    }

    #input-link-grupos {
        flex-grow: 1;
        padding: 10px 30px;
        border: 1px solid #F8F8F8;
        border-radius: 20px;
        font-size: 12px;
        background-color: #F8F8F8;
        color: #848484;
        outline: none;
        min-width: 60%;
        height: 32px;
    }

    #input-link-grupos::placeholder {
        color: #848484;
    }

    #input-link-grupos:focus {
        outline: none;
        border: 1px solid #F1928D;
        transition: border 0.5s ease-in-out;
    }

    button.copy-btn {
        padding: 8px 14px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        background-color: #e2988f;
        color: white;
        transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        white-space: nowrap;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    button.close-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        background-color: transparent;
        border: none;
        color: #333;
        font-size: 22px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    button.close-btn:hover {
        color: #d17b74;
    }

    .redes-sociales {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 15px;
        flex-wrap: wrap;
    }

    .btn-red {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.3s ease;
        margin: 5px;

    }

    .btn-red:hover {
        transform: scale(1.15);
    }

    .btn-red img {
        width: 38px;
        height: 38px;
    }

    #btn-grupos-lectura {
        background-color: #e2988f;
        color: #ffffff;
    }

    #btn-grupos-lectura svg {
        stroke: #ffffff;
    }

    #btn-whatsapp {
        background-color: rgb(255, 255, 255);
    }

    #btn-facebook {
        background-color: rgb(255, 255, 255);
    }

    #btn-twitter {
        background-color: rgb(255, 255, 255);
    }

    #btn-telegram {
        background-color: rgb(255, 255, 255);
    }

    /*#btn-messenger { background-color:rgb(255, 255, 255); }*/

    @media (max-width: 480px) {
        .card-mis-articulos .resume-article{
            padding-left: 10px !important;
            padding-right: 10px !important;
        }
        .categoria-article{
            right: 8px !important;
        }
        .card-mis-articulos .division-article{
            width: calc(97% + 20px) !important;
            margin: 10px -10px !important;
        }
        .container-fecha-editar{
            margin-left: 10px !important;
            margin-top: -10px !important;
        }
        .modal {
            width: 90vw;
            padding: 18px;
            max-height: 75vh;
        }

        .modal h2 {
            font-size: 18px;
        }

        #input-link {
            font-size: 12px;
        }

        .copy-btn {
            font-size: 12px;
            padding: 6px 10px;
            margin: 0 auto;
            /* Centra el botón */
            display: block;
            /* Asegura que sea un bloque para centrarlo */
        }

        .btn-red {
            width: 35px;
            height: 35px;
        }

        .btn-red img {
            width: 35px;
            height: 35px;
        }
    }

    @media (max-width: 390px) {
        .card-mis-articulos .resume-article{
            padding-left: 0px !important;
            padding-right: 10px !important;
        }
        .card-mis-articulos .division-article{
            width: 100% !important;
            margin: 10px 0 !important;
        }
        .container-fecha-editar{
            margin-left: 20px !important;
        }
        .social-icons a, .info-article a{
            margin-right: 5px !important;
        }
        .privacy-indicator{
            margin-right: 0px !important;
        }
    }
    /*
    body.dark .modal,
    .dark .modal {
        background: #1c1c1e;
        color: #f2efe6;
    }

    body.dark .modal h2,
    .dark .modal h2 {
        color: #ffffff;
    }

    body.dark .modal p,
    .dark .modal p {
        color: #cfcfcf;
    }
    
    body.dark #input-link-grupos,
    .dark #input-link-grupos {
        background-color: #363636;
        color: #ffffff;
        border: 1px solid #555555;
    }

    body.dark #input-link-grupos::placeholder,
    .dark #input-link-grupos::placeholder {
        color: #999999;
    }

    body.dark #input-link-grupos:focus,
    .dark #input-link-grupos:focus {
        border: 1px solid #F1928D;
    }

    body.dark button.close-btn,
    .dark button.close-btn {
        color: #ffffff;
    }

    body.dark button.close-btn:hover,
    .dark button.close-btn:hover {
        color: #f57d76;
    }

    body.dark .modal-contenido span,
    .dark .modal-contenido span {
        color: #cfcfcf;
    }
    */
    .grupos-lectura__badge-privacy {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: #ffffff;
        background: #f57d76;
    }

    .grupos-lectura__badge-privacy--private {
        background: #444444;
        color: #ffffff;
    }

    .modal-foto-perfil {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .imagen-grande {
        display: flex;
        align-items: center;
        justify-content: center;
        aspect-ratio: 1 / 1 !important;
        width: auto !important;
        height: 80%;
        border-radius: 10px;
        border: 3px solid #E2988F;
        transition: width 0.5s ease, height 0.5s ease; /* transición suave */
    }

    @media (max-width: 1200px){
        .imagen-grande {
            height: 60%;
        }
    }

    @media (max-width: 900px){
        .imagen-grande {
            height: 40%;
        }
    }

    @media (max-width: 540px){
        .imagen-grande {
            height: auto !important;
            width: 80%;
        }
    }

    .imagen-wrapper {
        position: relative; 
        width: auto !important;
        transition: width 0.5s ease, height 0.5s ease;
        height: 100%;
        display: inline-block;                 
        top: 10%;
    }

    .cerrar-modal {
        position: absolute;
        top: 6px;   
        right: 6px;
        width: 20px;  
        height: 20px;
        background: #444;
        border: none;
        border-radius: 50%;
        font-size: 16px;
        color: #d8d8d8ff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .redes-sociales-perfil {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: center;    /* ← centra los íconos */
        width: 100%;
    }

    .redes-sociales-lista {
        display: flex;
        gap: 16px;
        align-items: center;
        justify-content: center;    /* ← centra la fila de íconos */
    }
    
    .red-social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: rgba(241, 146, 141, 0.2); /* ← Cambiar a fondo rosita transparente */
        color: #F1928D; /* ← Cambiar color del ícono a rosita */
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 18px;
    }
    
    .red-social-link:hover {
        background-color: #F1928D;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.3);
    }
    
    .red-social-link i {
        font-size: 18px;
    }

    .svg-icon {
        width: 1.5em;
        height: 1.5em;
        display: block;
        background-color: currentColor;
        mask-repeat: no-repeat;
        mask-position: center;
        mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
    }

    .red-social-link .svg-icon {
        width: 1.5em;
        height: 1.5em;
    }

    .svg-icon--wattpad {
        mask-image: url('<?php echo $ref_rel; ?>assets/images/wattpad-icon-logo.svg');
        -webkit-mask-image: url('<?php echo $ref_rel; ?>assets/images/wattpad-icon-logo.svg');
        mask-size: 70%;
        -webkit-mask-size: 70%;
    }

    .svg-icon--onlyfans {
        mask-image: url('<?php echo $ref_rel; ?>assets/images/onlyfans-2.svg');
        -webkit-mask-image: url('<?php echo $ref_rel; ?>assets/images/onlyfans-2.svg');
        mask-size: 70%;
        -webkit-mask-size: 70%;
    }
    
    /* Responsive para móvil */
    @media (max-width: 768px) {
        .redes-sociales-lista {
            gap: 12px;
        }
        
        .red-social-link {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }
        
        .red-social-link i {
            font-size: 16px;
        }

        .red-social-link .svg-icon {
            width: 0.85em;
            height: 0.85em;
        }
    }
/* --- ESTILOS REDISEÑO PERFIL  --- */

:root {
    --pink-accent: #E2988F;
    --bg-card: transparent; 
    --text-main: #555555; 
    --text-muted: #777777;
    --text-title: #333333; 
    
    --border-color: #555555; 
}

body.dark {
    --text-main: #e0e0e0;
    --text-muted: #aaaaaa;
    --text-title: #ffffff;
    --border-color: #777777;
}

.profile-new-container {
    width: 100%;
    max-width: 950px;
    margin: 20px auto;
    font-family: 'Roboto', sans-serif;
}

/* Tarjeta Principal */
.profile-card {
    display: flex;
    flex-direction: row;
    border: 4px solid var(--pink-accent);
    border-radius: 25px;
    padding: 30px;
    background-color: var(--bg-card);
    gap: 30px;
    align-items: flex-start;
    position: relative;
}

/* Columna Izquierda: Foto */
.profile-avatar-section {
    flex-shrink: 0;
}

.avatar-new-wrapper {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    border: 4px solid var(--pink-accent);
    overflow: hidden;
    cursor: pointer;
    background-color: #333;
    position: relative;
}

.avatar-new-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Columna Derecha: Info */
.profile-info-section {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    width: 100%;
}

.profile-header-row {
    margin-bottom: 10px;
    text-align: left;
}

.profile-name-lg {
    font-family: 'Times New Roman', serif;
    font-size: 1.8rem;
    color: var(--text-title); 
    margin: 0;
    line-height: 1.1;
    font-weight: normal;
    display: flex;
    align-items: center;
    gap: 0px;
}

.profile-username-sm {
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    font-size: 0.8rem;
    color: var(--text-muted) !important;
    margin: 2px 0 0 0;
    opacity: 0.9;
}

.profile-bio-text {
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    font-size: 0.8rem;
    color: var(--text-main) !important;
    line-height: 1.5;
    margin-bottom: 15px;
    max-width: 90%;
    text-align: left;
}

.profile-external-link {
    color: var(--pink-accent);
    font-size: 0.9rem; 
    text-decoration: none;
    font-family: 'Roboto', sans-serif;
}

/* Redes Sociales */
.profile-socials-row {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.social-icon-new {
    color: var(--text-muted);
    font-size: 1.3rem;
    text-decoration: none;
    transition: color 0.3s;
    display: flex;
    align-items: center;
}

.social-icon-new:hover {
    color: var(--pink-accent);
}

.social-icon-new .svg-icon {
    width: 1.3em;
    height: 1.3em;
    background-color: currentColor;
}


.profile-actions-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
}

.stat-pill {
    background-color: var(--pink-accent);
    color: #ffffff;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 500; 
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    letter-spacing: 0.5px;
    display: inline-flex;
    align-items: center;
    cursor: default;
}

.btn-action-primary {
    background-color: var(--pink-accent);
    color: #333;
    border: none;
    padding: 8px 24px;
    border-radius: 20px;
    font-weight: 500;
    font-family: 'Roboto', sans-serif !important;
    letter-spacing: 0.5px;
    cursor: pointer;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.3s;
}

.btn-action-primary:hover {
    background-color: #d17d74;
}

.btn-action-outline {
    background-color: transparent;
    border: 1px solid var(--border-color); 
    color: var(--text-main);
    padding: 7px 16px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    letter-spacing: 0.5px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-action-outline:hover {
    border-color: var(--pink-accent); 
    color: var(--pink-accent); 
}

.btn-action-outline svg {
    width: 16px;
    height: 16px;
}


.btn-config-square {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    color: var(--text-muted);
    transition: all 0.3s ease;
    background: transparent;
    cursor: pointer;
    text-decoration: none;
}

.btn-config-square:hover {
    border-color: var(--pink-accent);
    color: var(--pink-accent);
}

.profile-nav-tabs {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 50px; 
    margin-bottom: 0px; 
    border-top: none; 
    padding-top: 0;
    flex-wrap: wrap;
}

.nav-tab-btn {
    background: transparent;
    border: 1px solid var(--border-color);
    color: var(--text-main);
    padding: 10px 24px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.8rem;
    font-weight: 500;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    letter-spacing: 0.5px;
    transition: all 0.3s ease; 
}

.nav-tab-btn:hover {
    border-color: var(--pink-accent);
    color: var(--text-main); 
}


.nav-tab-btn.active {
    background-color: var(--pink-accent);
    color: #ffffff; 
    border-color: var(--pink-accent);
    font-weight: 500; 
}

.categories-btn-trigger {
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    letter-spacing: 0.5px;
}


@media (max-width: 768px) {
    .profile-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 20px;
    }
    
    .profile-info-section {
        align-items: center;
    }

    .profile-header-row {
        text-align: center;
    }
    
    .profile-name-lg {
        font-size: 1.5rem;
    }

    .profile-socials-row {
        justify-content: center;
    }

    .profile-actions-bar {
        justify-content: center;
    }
    
    .profile-nav-tabs {
        gap: 10px;
    }
    
    .nav-tab-btn {
        padding: 8px 16px;
        font-size: 0.85rem;
    }
}

.dropdown-container-relative {
    display: inline-block;
}

.categories-btn-trigger.active-trigger {
    border-color: var(--pink-accent);
    color: var(--pink-accent);
}

.categories-dropdown-menu {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 220px;
    background-color: #ffffff;
    border: 1px solid var(--pink-accent);
    border-radius: 12px;
    padding: 8px 0;
    z-index: 100;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

body.dark .categories-dropdown-menu {
    background-color: #363636;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

.categories-dropdown-menu ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.categories-dropdown-menu li span {
    padding: 10px 15px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--text-main);
    font-size: 0.8rem;
    transition: background 0.2s;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
}

.categories-dropdown-menu li:hover {
    background-color: rgba(241, 146, 141, 0.1);
    color: var(--pink-accent);
}

@media (max-width: 768px) {

    .profile-new-container {
        width: 92% !important; 
        margin-left: auto !important; 
        margin-right: auto !important;
    }

    .profile-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 20px;
    }
    .categories-dropdown-menu {
        left: 50%;
        transform: translateX(-50%);
        right: auto;
    }
}
/* --- ESTILOS TUTORIAL MI PERFIL (MODO CLARO Y OSCURO) --- */

/* Popover General (Modo Claro por defecto) */
.driver-popover { 
    background-color: #ffffff !important; /* Fondo blanco bb */
    border-radius: 24px !important; 
    padding: 25px !important; 
    box-shadow: 0 10px 30px rgba(0,0,0,0.1), 0 0 0 2px #F1928D !important; 
    color: #212121 !important; /* Texto oscuro */
}

/* Forzar títulos y descripciones legibles en modo claro */
.driver-popover-title {
    color: #212121 !important;
    font-weight: bold !important;
    font-size: 20px !important;
    margin-bottom: 10px !important;
}

.driver-popover-description {
    color: #444444 !important;
    font-size: 15px !important;
    line-height: 1.4 !important;
}

/* --- AJUSTES ESPECÍFICOS PARA MODO OSCURO --- */
.dark .driver-popover { 
    background-color: #212121 !important; 
    color: #ffffff !important;
    box-shadow: 0 0 0 2px #F1928D !important;
}

.dark .driver-popover-title { color: #ffffff !important; }
.dark .driver-popover-description { color: #e0e0e0 !important; }

/* Botón Siguiente rosita Blogui */
.driver-popover-next-btn { 
    background-color: #F1928D !important; 
    border-radius: 50px !important; 
    font-weight: 700 !important;
    color: #ffffff !important;
    border: none !important;
    text-shadow: none !important;
    padding: 8px 18px !important;
    margin-left: auto !important;
}
body:not(.dark) .driver-popover-prev-btn {
    color: #F1928D !important; 
    background: transparent !important;
}
body.dark .driver-popover-prev-btn {
    color: #cccccc !important;
}


/* --- RESET DE BOTONES Y TEXTOS DEL TUTORIAL --- */

/* Botón Anterior limpio (Modo Claro) */
.driver-popover-prev-btn { 
    background: transparent !important;
    background-color: transparent !important;
    border: none !important;
    box-shadow: none !important;
    color: #666666 !important; /* Gris para modo claro */
    font-weight: 800 !important;
    text-shadow: none !important;
    padding: 0 !important;
    outline: none !important;
}

/* Botón Anterior limpio (Modo Oscuro) */
.dark .driver-popover-prev-btn { 
    color: #ffffff !important; 
}

/* Ocultar números de progreso "1 of 6" */
.driver-popover-progress-text {
    display: none !important;
}

/* --- ILUMINACIÓN GENERAL Y RESPLANDOR ROSA --- */

/* Brillo rosa Blogui para el elemento activo (Tarjetas, botones o cabecera) */
.driver-js-active-element {
    box-shadow: 0 0 25px 5px rgba(241, 146, 141, 0.7) !important; 
    border: 2px solid #F1928D !important;
    border-radius: 12px !important; 
    z-index: 999999 !important;
}

/* Ajuste específico para botones circulares (.round.edit) */
.round.edit.driver-js-active-element {
    background-color: #F1928D !important;
    border-radius: 50% !important;
}

/* Forzar que los iconos (SVG) sean blancos cuando el elemento está iluminado */
.driver-js-active-element svg, .driver-js-active-element svg use {
    fill: #ffffff !important;
    stroke: #ffffff !important;
}

/* --- AJUSTES DE POSICIÓN --- */

/* Paso 4 (Borradores): Lo bajamos para que no tape el nombre del usuario */
.driver-popover[data-side="bottom"] {
    transform: translateY(20px) !important;
}

/* Asegurar que los botones pequeños también tengan el resplandor rosa */
#btnBorradores.driver-js-active-element, 
#btnInvitaciones.driver-js-active-element {
    background-color: #F1928D !important;
    color: white !important;
    border: 2px solid white !important;
    box-shadow: 0 0 15px 5px rgba(241, 146, 141, 0.8) !important;
    z-index: 999999 !important;
}

/* Estilos de los puntos de navegación rositas */
.custom-driver-dots { display: flex; justify-content: center; gap: 8px; margin: 15px 0; }

/* Puntos inactivos en modo claro */
.custom-driver-dot { 
    width: 8px; height: 8px; border-radius: 50%; 
    background-color: #dddddd !important; 
}

/* Puntos inactivos en modo oscuro */
.dark .custom-driver-dot { 
    background-color: #444 !important; 
}

/* Punto activo siempre rosa */
.custom-driver-dot.active { 
    background-color: #F1928D !important; 
    transform: scale(1.3); 
}

/* --- ESTILOS PERFIL OFICIAL (OFICIAL = 2) - DISEÑO CENTRADO --- */
.profile-oficial-2 .profile-card {
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 40px 30px;
    gap: 0;
}

.profile-oficial-2 .profile-avatar-section-oficial {
    width: 100%;
    display: flex;
    justify-content: center;
    margin-bottom: 10px;
}

.profile-oficial-2 .avatar-oficial {
    width: 160px;
    height: 160px;
    border: 4px solid var(--pink-accent);
    box-shadow: 0 0 20px rgba(241, 146, 141, 0.3);
}

.profile-oficial-2 .profile-info-section-oficial {
    width: 100%;
    align-items: center;
    text-align: center;
}

.profile-oficial-2 .profile-header-row-oficial {
    text-align: center;
    margin-bottom: 15px;
    margin-top: 5px;
}

.profile-oficial-2 .profile-name-lg {
    justify-content: center;
    font-size: 2rem;
}

.profile-oficial-2 .profile-username-sm {
    text-align: center;
}

.profile-oficial-2 .profile-bio-text-oficial {
    text-align: center;
    max-width: 100%;
    margin-bottom: 20px;
}

.profile-oficial-2 .profile-socials-row-oficial {
    justify-content: center;
    margin-bottom: 25px;
}

.profile-oficial-2 .profile-actions-bar-oficial {
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
}

.profile-oficial-2 .stat-pill-oficial {
    background-color: var(--pink-accent);
    color: #ffffff;
    padding: 10px 20px;
    font-size: 0.9rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    border-radius: 8px;
}

.profile-oficial-2 .stat-pill-oficial svg {
    flex-shrink: 0;
    width: 16px;
    height: 16px;
}

.profile-oficial-2 .btn-action-outline {
    border: 1px solid var(--border-color);
    color: var(--text-main);
}

.profile-oficial-2 .btn-action-outline:hover {
    border-color: var(--pink-accent);
    color: var(--pink-accent);
}

.profile-oficial-2 .btn-config-square {
    border: 1px solid var(--border-color);
    color: var(--text-muted);
}

.profile-oficial-2 .btn-config-square:hover {
    border-color: var(--pink-accent);
    color: var(--pink-accent);
}

.profile-oficial-2 .profile-nav-tabs {
    margin-top: 40px;
    justify-content: center;
}

@media (max-width: 768px) {
    .profile-oficial-2 .profile-card {
        padding: 30px 20px;
    }
    
    .profile-oficial-2 .avatar-oficial {
        width: 140px;
        height: 140px;
    }
    
    .profile-oficial-2 .profile-name-lg {
        font-size: 1.6rem;
    }
}

.btn-ver-mas {
    background-color: transparent;
    border: 1px solid var(--border-color);
    color: var(--text-main);
    padding: 12px 32px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 500;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin: 30px auto;
    display: block;
}

.btn-ver-mas:hover {
    border-color: var(--pink-accent);
    color: var(--pink-accent);
    background-color: rgba(241, 146, 141, 0.1);
}

.dark .btn-ver-mas {
    border-color: var(--border-color);
    color: var(--text-main);
}

.dark .btn-ver-mas:hover {
    border-color: var(--pink-accent);
    color: var(--pink-accent);
    background-color: rgba(241, 146, 141, 0.2);
}
</style> 

<div id="contenido-loader" class="cargando-message">
    <div class="loader-content">
        <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
        <span>Cargando... <div class="loader"></div></span>
    </div>
</div>
<main id="vue-articulos" class="hidden-contenido"><!-- lo oculto solo antes de cargar, despues se quita la clase -->
    <!--Compressor js-->
    <script src="https://cdn.jsdelivr.net/npm/compressorjs@1.1.1/dist/compressor.min.js"></script>
    <!-- Cropper js -->
    <script src="./assets/js/cropper/cropper.js"></script>

    <div class="todo">
        <div class="perfil-titulo" style="z-index: 100;">
            <div class="titulo-inicio">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="lucide lucide-profile "
                >
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>
                </svg>
                <h1>Mi Perfil<span>.</span></h1>
            </div>
            <div class="perfil-separador"></div>
        </div>
        <?php include_once $ref_rel . "menu-lateral.php"; ?>
        <?php include_once $ref_rel . "articulosVue.php"; ?>
<section id="mis-articulos-app" class="main-articulos">
<div class="profile-new-container" :class="{ 'profile-oficial-2': usuario.OFICIAL == 2 }">
    
    <div class="profile-card" :class="{ 'profile-card-oficial': usuario.OFICIAL == 2 }">
        
        <div class="profile-avatar-section" :class="{ 'profile-avatar-section-oficial': usuario.OFICIAL == 2 }">
            <div class="avatar-new-wrapper" :class="{ 'avatar-oficial': usuario.OFICIAL == 2 }" @click="expandirFoto">
                <img 
                    :src="fotoPerfilPut ? `${global_reposerver}/public/${fotoPerfilPut}` : './assets/images/perfil.svg'" 
                    alt="Foto de perfil" 
                    class="avatar-new-img"
                >
            </div>
        </div>

        <div class="profile-info-section" :class="{ 'profile-info-section-oficial': usuario.OFICIAL == 2 }">
            
            <div class="profile-header-row" :class="{ 'profile-header-row-oficial': usuario.OFICIAL == 2 }">
                <h1 class="profile-name-lg">
                    {{ usuario.NOMBRE }}
                    <img v-if="Number(usuario.OFICIAL) === 1 || Number(usuario.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" class="verified-icon" alt="Insignia" style="width:24px; height:24px; vertical-align: middle; margin-left:5px;">
                </h1>
                <p class="profile-username-sm">@{{ usuario.USUARIO }}</p>
            </div>

            <div class="profile-bio-text" :class="{ 'profile-bio-text-oficial': usuario.OFICIAL == 2 }">
                {{ usuario.BIOGRAFIA || 'Sin descripción.' }}
            </div>

            <div class="profile-socials-row" :class="{ 'profile-socials-row-oficial': usuario.OFICIAL == 2 }" v-if="redesSociales && redesSociales.length > 0">
                <a v-for="red in redesSociales" :key="red.ID" :href="red.ENLACE" target="_blank" rel="noopener noreferrer" class="social-icon-new">
                    <template v-if="isSvgIcon(red.ICONO)">
                        <span :class="['svg-icon', getSvgClass(red.ICONO)]"></span>
                    </template>
                    <i v-else :class="red.ICONO"></i>
                </a>
            </div>

            <div class="profile-actions-bar" :class="{ 'profile-actions-bar-oficial': usuario.OFICIAL == 2 }" style="margin-bottom: 12px;">
                <template v-if="usuario.OFICIAL == 2">
                    <div class="stat-pill stat-pill-oficial">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px; vertical-align: middle;">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216Z"/>
                            <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                        </svg>
                        {{ formatearNumero(totalEscritores) }} Escritores
                    </div>
                    <div class="stat-pill stat-pill-oficial">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px; vertical-align: middle;">
                            <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.81 8.985.936 8 1.783z"/>
                        </svg>
                        {{ formatearNumero(totalBloguisSitio) }} Bloguis
                    </div>
                    <div class="stat-pill stat-pill-oficial" @click="compartirPerfil" style="cursor: pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px; vertical-align: middle;">
                            <path d="M13.5 1a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zM11 2.5a2.5 2.5 0 1 1 .603 1.628l-6.718 3.12a2.499 2.499 0 0 1 0 1.504l6.718 3.12a2.5 2.5 0 1 1-.488.876l-6.718-3.12a2.5 2.5 0 1 1 0-3.256l6.718-3.12A2.5 2.5 0 0 1 11 2.5zm-8.5 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm11 5.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/>
                        </svg>
                        Compartir perfil
                    </div>
                </template>
                <template v-else>
                    <div class="stat-pill" @click="irAComunidad('seguidores')" style="cursor: pointer;">
                        {{ totalSeguidores }} Seguidores
                    </div>
                    <div class="stat-pill">
                        {{ totalArticulos }} Bloguis
                    </div>
                </template>
            </div>

            <div class="profile-actions-bar" :class="{ 'profile-actions-bar-oficial': usuario.OFICIAL == 2 }">

                            <button v-if="usuarioId != usuario.ID" class="btn-action-primary">
                                <i class="fas fa-user-plus"></i> Seguir
                            </button>

                            <template v-if="usuarioId == usuario.ID">
                                <button id="btnInvitaciones" id="btnInvitaciones" @click="mostrarInvitaciones" class="btn-action-outline">
                                    Invitaciones
                                </button>

                                <a href="./mis-estadisticas" class="btn-action-outline">
                                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 5px;">
                                        <path d="M4 11a1 1 0 1 1 2 0v1a1 1 0 1 1-2 0v-1zm6-4a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0V7zM7 9a1 1 0 0 1 2 0v3a1 1 0 1 1-2 0V9z"/>
                                        <path d="M4 1.5A1.5 1.5 0 0 1 5.5 0h.473l.449 1.5H5.5a.5.5 0 0 0 0 1V2a.5.5 0 0 0 0 1H5v2.5a1 1 0 0 1-2 0V2a.5.5 0 0 0 0-1h-.5a.5.5 0 0 0 0-1H4V1.5z"/>
                                    </svg>
                                    Estadísticas
                                </a>

                                <a href="./configuracion" class="btn-config-square" title="Configuración">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="3"></circle>
                                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                    </svg>
                                </a>
                            </template>
                        </div>
        </div>
    </div>

    <div class="profile-nav-tabs">
        <button 
            class="nav-tab-btn" 
            :class="{ active: vistaBorrador && !vistaInvitaciones }" 
            @click="nonShowBorrador(); ocultarInvitaciones(); mostrarDropdownCategorias = false">
            Mis Bloguis
        </button>

        <button 
            id="btnBorradores"
            class="nav-tab-btn" 
            :class="{ active: !vistaBorrador && !vistaInvitaciones }" 
            @click="showBorrador(); mostrarDropdownCategorias = false">
            Borradores
        </button>

<!--    <button class="nav-tab-btn" @click="mostrarDropdownCategorias = false">Compartidos</button>-->

        <div class="dropdown-container-relative" style="position: relative;" v-show="vistaBorrador">
            
    <button id="btnCategorias" 
                    class="nav-tab-btn categories-btn-trigger" 
                    :class="{ 'active-trigger': mostrarDropdownCategorias }"
                    @click.stop="mostrarDropdownCategorias = !mostrarDropdownCategorias">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="margin-right: 5px;">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                Categorías
            </button>

            <div class="categories-dropdown-menu" v-show="mostrarDropdownCategorias" @click.stop>
                <ul>
                    <li v-for="cat in menuCategoriasMisArticulos" 
                        :key="cat.esTodos ? 'todos' : cat.id" 
                        @click="seleccionarCategoriaUsuario(cat.esTodos ? null : cat.id); mostrarDropdownCategorias = false">
                        
                        <span :style="esCategoriaUsuarioActiva(cat.esTodos ? null : cat.id) ? 'color: var(--pink-accent); font-weight: bold;' : ''">
                            {{ cat.titulo }}
                        </span>
                    </li>
                </ul>
                
                <div v-if="menuCategoriasMisArticulos.length === 0" style="padding: 10px; text-align: center; color: #999; font-size: 0.85rem;">
                    Sin categorías aún
                </div>
            </div>
        </div> 
    </div>
</div>
            
            <section class="articles" v-if="vistaBorrador">
                <blogui-articulo
                    class="card-mis-articulos"
                    :class="[isImparElement(indice), { 'pink-card': index.destacado == 1 }]"
                    v-for="(index, indice) in articulosVisibles"
                    :key="index.id"
                    :fecha="index.fecha_publicacion"
                    :fecha-edicion="index.fecha_edicion"
                    :titulo="index.titulo?.trim() || 'Sin título'"
                    :autor="index.author.nombre"
                    :ia="index.ia"
                    :contenido="(index.contenido?.replace(/<[^>]*>/g, '').trim()) || 'Sin descripción'"
                    :contenido-completo="index.contenidoCompleto" 
                    :likes="index.likes"
                    :comentarios="index.comentarios"
                    :reads="index.vistas"
                    :url="'articulo?id='+index.id+ '&edit=false'"
                    :perfil="index.author.id"
                    :liked="index.isLike"
                    :indice="indice"
                    :id="index.id"
                    :usuario-id="index.author.id"
                    :status="index.estado"
                    :save="index.isSave"
                    :editar="1"
                    :tiempo="index.time"
                    :anclado="index.anclado"
                    :total-articulos="articulosVisibles.length"
                    :key="index.id"
                    :foto-perfil="index.fotoPerfil"
                    :categoria="index.categoria"
                    :privacidad="index.privacidad"
                    :url-token="index.urlToken"
                    :biografia-autor="index.author.biografia"
                    :seguidores="index.author.seguidores"
                    :username="index.author.username"
                    :nombre-completo="index.author.nombreCompleto"
                    :insignia="index.author.insignia"
                    :verificado="index.author.verificado">
                <template v-slot:extra-button>
                    <a class="card-button-pop" :href="`<?php echo $ref_rel?>articulo?id=${index.id}&edit=false`" style="margin-left: 10px; text-decoration: none;"></a>
                </template>
                </blogui-articulo>
                <div v-if="hayMasArticulos" style="text-align: center; margin: 30px 0;">
                    <button @click="cargarMasArticulos" class="btn-ver-mas">
                        Ver más bloguis
                    </button>
                </div>
            </section>

            <section class="articles" style="z-index: 0;" v-else-if="!vistaInvitaciones">
                <blogui-articulo
                    class="card-mis-articulos"
                    :class="[isImparElementBorrador(indice), { 'pink-card': index.destacado == 1 }]"
                    v-for="(index, indice) in borradoresVisibles"
                    :key="index.id"
                    :fecha="index.fecha_publicacion"
                    :fecha-edicion="index.fecha_edicion"
                    :titulo="index.titulo?.trim() || 'Sin título'"
                    :autor="index.author.nombre"
                    :ia="index.ia"
                    :contenido="(index.contenido?.replace(/<[^>]*>/g, '').trim()) || 'Sin descripción'"
                    :contenido-completo="index.contenidoCompleto" 
                    :likes="index.likes"
                    :comentarios="index.comentarios"
                    :reads="index.vistas"
                    :url="'articulo?id='+index.id+ '&edit=false'"
                    :perfil="index.author.id"
                    :liked="index.isLike"
                    :indice="indice"
                    :id="index.id"
                    :usuario-id="index.author.id"
                    :status="index.estado"
                    :save="index.isSave"
                    :editar="1"
                    :tiempo="index.time"
                    :total-articulos="borradoresVisibles.length"
                    :key="index.id"
                    style="z-index: 1;"
                    :foto-perfil="index.fotoPerfil"
                    :categoria="index.categoria"
                    :privacidad="index.privacidad"
                    :url-token="index.urlToken"
                    :biografia-autor="index.author.biografia"
                    :seguidores="index.author.seguidores"
                    :username="index.author.username"
                    :nombre-completo="index.author.nombreCompleto"
                    :insignia="index.author.insignia"
                    :verificado="index.author.verificado">
                    <template v-slot:extra-button>
                    <a class="card-button-pop" :href="`<?php echo $ref_rel?>articulo?id=${index.id}&edit=false`" style="margin-left: 10px; text-decoration: none;"></a>
                </template>
                </blogui-articulo>
                <div v-if="hayMasBorradores" style="text-align: center; margin: 30px 0;">
                    <button @click="cargarMasBorradores" class="btn-ver-mas">
                        Ver más borradores
                    </button>
                </div>
            </section>

            <section class="articles" style="z-index: 0;" v-else-if="vistaInvitaciones">
                <div v-if="articulosInvitados.length === 0" style="text-align: center; padding: 4rem 2rem; color: #888;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" viewBox="0 0 16 16" style="opacity: 0.3; margin-bottom: 1rem;">
                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                        <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
                        <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
                    </svg>
                    <p style="font-size: 16px; font-weight: 600; margin: 0 0 0.5rem 0;">No tienes invitaciones aceptadas</p>
                    <p style="font-size: 14px; margin: 0;">Cuando aceptes invitaciones a artículos privados, aparecerán aquí</p>
                </div>
                <blogui-articulo
                    v-else
                    class="card-mis-articulos"
                    :class="[isImparElement(indice), { 'pink-card': index.destacado == 1 }]"
                    v-for="(index, indice) in articulosInvitados"
                    :key="index.id"
                    :fecha="index.fecha_publicacion"
                    :fecha-edicion="index.fecha_edicion"
                    :titulo="index.titulo?.trim() || 'Sin título'"
                    :autor="index.author.nombre"
                    :ia="index.ia"
                    :contenido="(index.contenido?.replace(/<[^>]*>/g, '').trim()) || 'Sin descripción'"
                    :contenido-completo="index.contenidoCompleto" 
                    :likes="index.likes"
                    :comentarios="index.comentarios"
                    :reads="index.vistas"
                    :url="'articulo?id='+index.id+ '&edit=false'"
                    :perfil="index.author.id"
                    :liked="index.isLike"
                    :indice="indice"
                    :id="index.id"
                    :usuario-id="index.author.id"
                    :status="index.estado"
                    :save="index.isSave"
                    :editar="0"
                    :tiempo="index.time"
                    :total-articulos="articulosInvitados.length"
                    :key="index.id"
                    style="z-index: 1;"
                    :foto-perfil="index.fotoPerfil"
                    :categoria="index.categoria"
                    :privacidad="1"
                    :biografia-autor="index.author.biografia"
                    :seguidores="index.author.seguidores"
                    :username="index.author.username"
                    :nombre-completo="index.author.nombreCompleto"
                    :insignia="index.author.insignia"
                    :verificado="index.author.verificado">
                </blogui-articulo>
            </section>

            <!-- ARTICULOS RESPONSIVe -->
            <section class="articles__mobile editable" v-if="vistaBorrador" style="display: none; z-index:0;">
                <blogui-articulo
                    class="card-mis-articulos"
                    :class="[isImparElement(indice), { 'pink-card': index.destacado == 1 }]"
                    v-for="(index, indice) in articulos"
                    :key="index.id"
                    :fecha="index.fecha_publicacion"
                    :fecha-edicion="index.fecha_edicion"
                    :titulo="index.titulo?.trim() || 'Sin título'"
                    :autor="index.author.nombre"
                    :ia="index.ia"
                    :contenido="(index.contenido?.replace(/<[^>]*>/g, '').trim()) || 'Sin descripción'"
                    :contenido-completo="index.contenidoCompleto"
                    :likes="index.likes"
                    :comentarios="index.comentarios"
                    :reads="index.vistas"
                    :url="'articulo?id='+index.id+ '&edit=false'"
                    :perfil="index.author.id"
                    :liked="index.isLike"
                    :indice="indice"
                    :id="index.id"
                    :usuario-id="index.author.id"
                    :status="index.estado"
                    :save="index.isSave"
                    :editar="1"
                    :tiempo="index.time"
                    :anclado="index.anclado"
                    :total-articulos="articulos.length"
                    :key="index.id"
                    style="z-index: 1;"
                    :foto-perfil="index.fotoPerfil"
                    :categoria="index.categoria"
                    :privacidad="index.privacidad"
                    :url-token="index.urlToken"
                    :biografia-autor="index.author.biografia"
                    :seguidores="index.author.seguidores"
                    :username="index.author.username"
                    :nombre-completo="index.author.nombreCompleto"
                    :insignia="index.author.insignia"
                    :verificado="index.author.verificado">
                <template v-slot:extra-button>
                    <a class="card-button-pop" :href="`<?php echo $ref_rel?>articulo?id=${index.id}&edit=false`" style="margin-left: 10px; text-decoration: none;"></a>
                </template>
                </blogui-articulo>
            </section>
            <section class="articles__mobile editable" v-else-if="!vistaInvitaciones" style="display: none; z-index:0;">
                <blogui-articulo
                    class="card-mis-articulos"
                    :class="[isImparElementBorrador(indice), { 'pink-card': index.destacado == 1 }]"
                    v-for="(index, indice) in borradores"
                    :key="index.id"
                    :fecha="index.fecha_publicacion"
                    :fecha-edicion="index.fecha_edicion"
                    :titulo="index.titulo?.trim() || 'Sin título'"
                    :autor="index.author.nombre"
                    :ia="index.ia"
                    :contenido="(index.contenido?.replace(/<[^>]*>/g, '').trim()) || 'Sin descripción'"
                    :contenido-completo="index.contenidoCompleto"
                    :likes="index.likes"
                    :comentarios="index.comentarios"
                    :reads="index.vistas"
                    :url="'articulo?id='+index.id+ '&edit=false'"
                    :perfil="index.author.id"
                    :liked="index.isLike"
                    :indice="indice"
                    :id="index.id"
                    :usuario-id="index.author.id"
                    :status="index.estado"
                    :save="index.isSave"
                    :editar="1"
                    :tiempo="index.time"
                    :anclado="index.anclado"
                    :total-articulos="borradores.length"
                    :key="index.id"
                    style="z-index: 1;"
                    :foto-perfil="index.fotoPerfil"
                    :categoria="index.categoria"
                    :privacidad="index.privacidad"
                    :url-token="index.urlToken"
                    :biografia-autor="index.author.biografia"
                    :seguidores="index.author.seguidores"
                    :username="index.author.username"
                    :nombre-completo="index.author.nombreCompleto"
                    :insignia="index.author.insignia"
                    :verificado="index.author.verificado">
                    <template v-slot:extra-button>
                    <a class="card-button-pop" :href="`<?php echo $ref_rel?>articulo?id=${index.id}&edit=false`" style="margin-left: 10px; text-decoration: none;"></a>
                </template>
                </blogui-articulo>
            </section>
            <section class="articles__mobile" v-else-if="vistaInvitaciones" style="display: none; z-index:0;">
                <div v-if="articulosInvitados.length === 0" style="text-align: center; padding: 4rem 2rem; color: #888;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" viewBox="0 0 16 16" style="opacity: 0.3; margin-bottom: 1rem;">
                        <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                        <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
                        <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
                    </svg>
                    <p style="font-size: 16px; font-weight: 600; margin: 0 0 0.5rem 0;">No tienes invitaciones aceptadas</p>
                    <p style="font-size: 14px; margin: 0;">Cuando aceptes invitaciones a artículos privados, aparecerán aquí</p>
                </div>
                <blogui-articulo
                    v-else
                    class="card-mis-articulos"
                    :class="[isImparElement(indice), { 'pink-card': index.destacado == 1 }]"
                    v-for="(index, indice) in articulosInvitados"
                    :key="index.id"
                    :fecha="index.fecha_publicacion"
                    :fecha-edicion="index.fecha_edicion"
                    :titulo="index.titulo?.trim() || 'Sin título'"
                    :autor="index.author.nombre"
                    :ia="index.ia"
                    :contenido="(index.contenido?.replace(/<[^>]*>/g, '').trim()) || 'Sin descripción'"
                    :contenido-completo="index.contenidoCompleto"
                    :likes="index.likes"
                    :comentarios="index.comentarios"
                    :reads="index.vistas"
                    :url="'articulo?id='+index.id+ '&edit=false'"
                    :perfil="index.author.id"
                    :liked="index.isLike"
                    :indice="indice"
                    :id="index.id"
                    :usuario-id="index.author.id"
                    :status="index.estado"
                    :save="index.isSave"
                    :editar="0"
                    :tiempo="index.time"
                    :anclado="index.anclado"
                    :total-articulos="articulosInvitados.length"
                    :key="index.id"
                    style="z-index: 1;"
                    :foto-perfil="index.fotoPerfil"
                    :categoria="index.categoria"
                    :privacidad="1"
                    :biografia-autor="index.author.biografia"
                    :seguidores="index.author.seguidores"
                    :username="index.author.username"
                    :nombre-completo="index.author.nombreCompleto"
                    :insignia="index.author.insignia"
                    :verificado="index.author.verificado">
                </blogui-articulo>
            </section>
        <div v-if="mostrarImagenGrande" class="modal-foto-perfil" @click.self="cerrarImagenGrande">
            <div class="imagen-wrapper">
                <img :src="fotoPerfil" alt="Foto ampliada" class="imagen-grande" />
                <button class="cerrar-modal" @click="cerrarImagenGrande">✕</button>
            </div>
        </div>
        <!--Modal de compartir-->
    <div id="modal-compartir" class="modal" v-show="mostrarModalGlobal">
            <div class="modal-contenido">
                <h2>Compartir en Redes Sociales</h2>
                <div v-if="privacidadArticuloActual == 2" style="background-color: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 12px; margin-bottom: 15px; text-align: left;">
                    <p style="margin: 0; font-size: 14px; color: #856404;">
                        <strong>⚠️ Artículo Oculto:</strong> Este es un enlace especial con acceso directo. Cualquier persona con este enlace podrá ver el artículo, incluso si no está registrada.
                    </p>
                </div>
                <input type="text" id="input-link" readonly>
                <button class="copy-btn" @click="copiarDesdeModal">Copiar Enlace</button>
            </div>

            <div class="redes-sociales">
                <button @click="compartirRed('whatsapp')" class="btn-red" id="btn-whatsapp">
                    <img src="./assets/images/icono-whatsapp.png" alt="WhatsApp">
                </button>
                <button @click="compartirRed('facebook')" class="btn-red" id="btn-facebook">
                    <img src="./assets/images/icono-facebook2.png" alt="Facebook">
                </button>
                <button @click="compartirRed('instaStories')" class="btn-red" id="btn-instagram">
                    <img src="./assets/images/icono-instagram.png" alt="InstaStories">
                </button>
                <button @click="compartirRed('twitter')" class="btn-red" id="btn-twitter">
                    <img src="./assets/images/icono-twitterx.png" alt="X (Twitter)">
                </button>
                <button @click="compartirRed('telegram')" class="btn-red" id="btn-telegram">
                    <img src="./assets/images/icono-telegram.png" alt="Telegram">
                </button>
                <button @click="abrirModalGruposLectura" class="btn-red" id="btn-grupos-lectura" title="Compartir en grupos de lectura">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                </button>
                <!-- <button onclick="compartirRed('messenger')" class="btn-red" id="btn-messenger">
                    <img src="./assets/images/icono-messenger.png" alt="Messenger">
                </button>-->
            </div>
            <button class="close-btn" @click="cerrarModal">&times;</button>
        </div>

        <!-- Modal compartir en grupos de lectura -->
        <div id="modal-compartir-grupos" class="modal" v-show="mostrarModalGruposLectura">
            <div class="modal-contenido" style="justify-content: space-between; width: 100%;">
                <button
                    type="button"
                    class="copy-btn"
                    @click="volverDesdeGruposLectura"
                    aria-label="Regresar"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <polyline points="15,18 9,12 15,6"></polyline>
                    </svg>
                </button>
                <h2 style="margin-bottom: 0; text-align: center;">Compartir en grupos de lectura</h2>
            </div>
           <div class="modal-contenido" style="width: 100%;">
                <input
                    type="text"
                    id="input-link-grupos"
                    v-model="buscarGruposLectura"
                    placeholder="Buscar grupos..."
                >
            </div>
<div class="modal-contenido" style="width: 100%; flex-direction: column; align-items: stretch;">
    <p v-if="gruposLecturaLoading">Cargando tus grupos...</p>
    <p v-else-if="!gruposLecturaLoading && gruposLectura.length === 0">Aún no perteneces a ningún grupo de lectura.</p>
    <p v-else-if="gruposLecturaFiltrados.length === 0">No se encontraron grupos.</p>
    <div v-else style="width: 100%;">
<div
    v-for="grupo in gruposParaCompartirFiltrados" 
    :key="grupo.id_grupo"
    class="modal-contenido"
    style="width: 100%; justify-content: space-between; align-items: center; flex-wrap: nowrap;"
>
    <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
        <div class="btn-red" style="width: 40px; height: 40px; overflow: hidden; border-radius: 8px;">
            <img
                v-if="resolveGroupBannerUrl(grupo.banner_url)"
                :src="resolveGroupBannerUrl(grupo.banner_url)"
                :alt="grupo.nombre_grupo"
                style="width: 40px; height: 40px; object-fit: cover;"
            >
        </div>
        <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0;">
            <span style="font-weight: 600; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                {{ grupo.nombre_grupo }}
            </span>
            <span v-if="grupo.privacidad" class="grupos-lectura__badge-privacy" :class="{'grupos-lectura__badge-privacy--private': grupo.privacidad === 'privado'}" style="display: inline-block; width: fit-content;">
                {{ grupo.privacidad === 'privado' ? 'Privado' : 'Público' }}
            </span>
        </div>
    </div>
    <button
        type="button"
        class="copy-btn"
        style="flex-shrink: 0;"
        @click="compartirEnGrupo(grupo)"
        :disabled="cargandoMasArticulos"
    >
        Publicar
    </button>
</div>

<div v-if="gruposParaCompartirFiltrados.length === 0" style="text-align: center; padding: 20px; color: #888;">
    <p>No tienes grupos donde tengas permisos para publicar.</p>
    <small>(Necesitas ser Escritor o Administrador)</small>
</div>
    </div>
</div>
<button class="close-btn" @click="cerrarModalGruposLectura">&times;</button>
        </div>
        </section>
    </div>
</main>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css"/>
<script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>