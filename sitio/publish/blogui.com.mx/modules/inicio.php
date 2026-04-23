-<style>

.container-fecha-editar{
    height: auto;
}

.swal-alerta-sesion-confirm,
.swal-alerta-sesion-cancel {
    margin: 0 5px;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 14px;
    min-width: 100px;
    font-weight: 500;
}

.swal-alerta-sesion-confirm {
    background-color: #F1928D;
    color: white;
    border: none;
}

.swal-alerta-sesion-cancel {
    background-color: #ccc;
    color: #fff;
    border: none;
}

.resume-article {
    margin-top: -10px;
}

.compartir-link {
    display: flex;
    align-items: center;
    gap: 12px;

    padding: 0 16px;   
    width: 100%;
    box-sizing: border-box;
}

.compartir-link input {
    flex: 1;
    min-width: 0;
}

.copy-btn {
    flex-shrink: 0;
    white-space: nowrap;
}

@media (max-width: 426px) {
      button.copy-btn{
        position: relative;
        left: 50%;
        transform: translateX(-50%);
      }
    }

.swal-alertasesion-bg {
    background-color: white;
    border-radius: 10px;
    text-align: center;
    padding: 40px 30px !important;
    max-height: 300px;
    max-width: 800px;
    margin: 0 auto; 
}
    /* .swal2-popup {
        height: 60px !important;
        width: 90% !important;
    } */
    .swal2-icon.swal2-info {
        border-color:rgb(254, 254, 254);
        color:rgb(234, 234, 234);
    }
    .swal2-custom-title {
        font-size: 1em !important;
        font-weight: bold !important;
        color: #ffffff !important;
    }
    .swal2-custom-content {
        font-size: 1em !important;
        color: #ffffff !important;
        text-align: left !important;
    }
    .swal2-custom-text {
            color: #ffffff !important;
    }
    .swal2-popup.swal2-toast {
        max-width:700px !important; 
    }
    /* .swal2-popup.swal2-toast .swal2-title {
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        max-width: 800px !important; 
        display: block !important;
    }
    .swal2-popup.swal2-toast .swal2-title,
    .swal2-popup.swal2-toast .swal2-title a,
    .swal2-popup.swal2-toast .swal2-title p {
        font-size: 14px !important;
        font-weight: normal;
    }
    .swal2-popup.swal2-toast .swal2-content,
    .swal2-popup.swal2-toast .swal2-content p,
    .swal2-popup.swal2-toast .swal2-content a {
        font-size: 14px !important;
        font-weight: normal;
    } */
    .swal2-container {
        z-index: 999999 !important;
    }
    .swal2-toast {
        background-color: #F1928D !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2) !important;
        padding: 15px !important;
    }
    .swal2-custom-content a {
        color: #ffffff !important;
        text-decoration: underline !important;
        font-weight: bold !important;
    }
    .swal2-icon {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 40px !important;
        height: 40px !important;
        margin: 12px 8px 12px 8px !important;
        background: none !important;
        border: none !important;
        box-shadow: none !important;
    }
    .custom-icon {
        font-size: 1.5em !important;
        color: #ffffff !important;
        background: none !important;
        box-shadow: none !important;
    }
    /* Animación de entrada (deslizar desde arriba y aparecer gradualmente) */
    /* .swal2-toast {
        opacity: 0;
        transform: translateY(-30px);
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        backdrop-filter: blur(0px);
    } */
    .swal2-toast.swal2-animate {
        opacity: 1;
        transform: translateY(0);
    }
    /* Animación de salida (desaparecer gradualmente con difuminado) */
    .swal2-toast.swal2-hide {
        opacity: 0 !important;
        transform: translateY(-20px) scale(0.9) !important;
        filter: blur(10px); 
        transition: opacity 3s ease-in, transform 3s ease-in, filter 3s ease-in;
    }
    .swal2-container {
        z-index: 100010 !important;
        overflow: visible !important;
        position: fixed !important;
    }
    
    /* Estilos específicos para el botón de grupos de lectura en el modal de compartir */
    #btn-grupos-lectura {
        background-color: #e2988f;
        color: #ffffff;
    }

    #btn-grupos-lectura svg {
        stroke: #ffffff;
    }
    /* Estilos de menu lateral */
    .menu-lateral {
        top: 175px;
    }
    
    .menu-lateral ul li a {
        position: relative;
    }

    .menu-lateral ul li #homeMenu .option-icon {
        margin-left: -5px;
    }

    .menu-lateral ul li #homeMenu .menu-icon use {
        fill: #f57d76;
    }

    .menu-lateral ul li #homeMenu .menu-icon path {
        fill: #f57d76 !important;
        stroke: #f57d76 !important;
    }

    .menu-lateral ul li #homeMenu .menu-icon polyline {
        fill: #f57d76 !important;
        stroke: var(--bg-primary) !important;
    }

    .menu-lateral ul li #homeMenu:hover .menu-icon polyline {
        fill: #f57d76 !important;
        stroke: var(--bg-primary) !important;
    }

    .dark .menu-lateral ul li #homeMenu .menu-icon path {
        fill: #f57d76 !important;
        stroke: #f57d76 !important;
    }

    .dark .menu-lateral ul li #homeMenu .menu-icon polyline {
        fill: #f57d76 !important;
        stroke: var(--primary-bg) !important;
    }

    @media screen and (max-width: 1023px) {

        .menu-lateral ul li #homeMenu .menu-icon path {
            fill: #f57d76 !important;
            stroke: #f57d76 !important;
        }

        .menu-lateral ul li #homeMenu:hover .menu-icon path {
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .menu-lateral ul li #homeMenu .menu-icon polyline {
            fill: #f57d76 !important;
            stroke: #000000 !important;
        }

        .menu-lateral ul li #homeMenu:hover .menu-icon polyline {
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .dark .menu-lateral ul li #homeMenu .menu-icon path {
            fill: #f57d76 !important;
            stroke: #f57d76 !important;
        }

        .dark .menu-lateral ul li #homeMenu .menu-icon polyline {
            fill: #f57d76 !important;
            stroke: #000000 !important;
        }
    }

    .menu-lateral ul li #homeMenu .menu-icon svg {
        fill: #f57d76;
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

    .menu-lateral ul li #homeMenu::after {
        content: "";
        display: block;
        height: 3px;
        background-color: #f57d76;
        animation: expandAfter 0.4s ease forwards;
    }
    div.content-article {
        display: flex;
        flex-direction: column; 
        justify-content: center;
    }
    .anclado{
        display: none;
    }
    @media only screen and (min-width:360px ) and (max-width: 1300px) {
        .hero{
        margin-top: 110px;
        margin-bottom: 30px;
        }
    }
    .archivar-link{
        display: none;
    }
    .sidebar__crear{
        top: 200px;
    }
    /* Menú de categorías rediseñado */
    .menu-categories {
        margin-top: 10px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        background: #f1efe6;
        border: 2px solid #F1928D;
        border-radius: 25px;
        max-width: 400px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;  Solucion Para Que No Salga El Scroll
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
        color: #333333;
        font-weight: 600;
        font-size: 14px;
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

    .dark .menu-categories li a {
        color: #ffffff;
        text-decoration: none;
        font-family: 'Roboto', sans-serif;
    }

    .menu-categories li a {
        color: #000000;
        text-decoration: none;
        font-family: 'Roboto', sans-serif;
    }

    /* Estilos para el botón Cargar Más */
    .btn-cargar-mas:hover {
        background: #e07a75 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.4) !important;
    }

    .btn-cargar-mas:active {
        transform: translateY(0);
    }

    .dark .btn-cargar-mas {
        background: #F1928D !important;
        color: white !important;
    }

    .dark .btn-cargar-mas:hover {
        background: #e07a75 !important;
    }

    .dark .no-mas-articulos {
        color: #ccc !important;
    }
    .articles {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: wrap !important;
        justify-content: space-between;
        padding: 15px;
    }
    .articless {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        display: flex !important;
        flex-direction: column !important;
        flex-wrap: wrap !important;
        justify-content: space-between;
        padding: 15px;
    }
    .card-inicio_art-container .content-article {
        height: 290px;
    }
    .body-article {
        display: flex;
        flex-direction: column; 
        justify-content: flex-start;
        text-align: justify;
        font-size: 14px;
        padding-top: 0px;
        margin-bottom: 0px;
    }
    .body-article p {
        margin: 0 0 8px 0; 
        width: 100%; 
    }
    .credits-article {
        margin-top: 0px !important;
        margin-bottom: 10px !important;
    }

    .titulo-article {
        padding-bottom: 10px;
    }

    @media (max-width: 600px) {
        .resume-article {
            width: 100%;
            max-height: 310px;
        }

        .titulo-inicio svg {
            width: 19px !important;
            height: 19px !important;
            transform: translateY(14px)!important; 
        }
    }

    @media (max-width: 480px) {
    .articles {
        flex-direction: column !important;
     }
    }

    .card-button-pop {
     display: none !important;
    }

    .articles .card-inicio_art-container .titulo-article h5 {
     padding-top: 15px;
    }

    .dark .articles .card-inicio_art-container .titulo-article h5 {
     padding-top: 15px;
    }

    .articles .card-inicio_art-container .footer-article {
     padding-bottom: 10px;
     margin-bottom: 10px;
    }

    .dark .articles .card-inicio_art-container .footer-article {
     padding-bottom: 10px;
     margin-bottom: 10px;
    }
    body.no-scroll, html.no-scroll, #app.no-scroll {
        overflow: hidden !important;
        height: 100vh;
    }

    .perfil-titulo {
        top: 80px !important;
        margin-top: 0 !important;
        position: fixed !important;
        width: 100%;
        background-color: var(--bg-primary);
        z-index: 2 !important;
        padding-top: 0;
        padding-bottom: 10px;
    }

    .dark .perfil-titulo {
        background-color: #363636;
    }

    .titulo-inicio {
        display: flex;
        align-items: center;
        gap: 10px; 
        padding-left: 20px;
    }

    .titulo-inicio svg {
        width: 28px;
        height: 28px;
        margin: 0;
        padding: 0;
        display: block;
        transform: translateY(10px); 
    }

    .titulo-inicio svg path {
        stroke: #363636;
        fill: #363636;
    }

    .titulo-inicio svg polyline {
        fill: #363636;
        stroke: var(--bg-primary);
    }

    .dark .titulo-inicio svg path {
        stroke: #f2efe6;
        fill: #f2efe6;
    }

    .dark .titulo-inicio svg polyline {
        fill: #f2efe6;
        stroke: var(--primary-bg);
    }

    .titulo-inicio h1 {
        margin: 0;
        padding: 0;
    }

    /* Estilos para el modal de likes */
    .likes-modal-container {
        position: relative;
        display: inline-block;
    }

    .likes-modal {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        background-color: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        z-index: 99999;
        min-width: 180px;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease-in-out, visibility 0.2s ease-in-out;
    }

    .likes-modal.show {
        opacity: 1;
        visibility: visible;
    }

    .likes-user-item {
        display: flex;
        align-items: center;
        padding: 6px 4px;
        border-radius: 4px;
        transition: background-color 0.2s;
        cursor: pointer;
        border-bottom: 1px solid #f0f0f0;
    }

    .likes-user-item:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .likes-user-avatar {
        width: 30px;
        height: 30px;
        border-radius: 4px;
        margin-right: 8px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .likes-user-info {
        flex: 1;
        min-width: 0;
    }

    .likes-user-name {
        color: #333333;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .likes-user-username {
        color: #666666;
        font-size: 11px;
        line-height: 1.2;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .likes-modal-loading, .likes-modal-empty {
        text-align: center;
        color: #B9B9B9;
        font-size: 11px;
        padding: 8px;
    }

    .likes-modal.modal-below {
        top: 100%;
        margin-top: 10px;
    }

    .likes-modal.modal-below::after {
        content: '';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 8px solid transparent;
        border-bottom-color: white;
    }

    .likes-modal.modal-above {
        bottom: 100% ;
        top: auto;
        margin-bottom: 10px;
    }

    .likes-modal.modal-above::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 8px solid transparent;
        border-top-color: white;
    }

    /* Modal completo */
    .likes-full-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.05);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        visibility: hidden;
        transition: visibility opacity 0.3s ease;
    }

    .likes-full-modal-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .likes-full-modal {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 400px;
        max-height: 600px;
        overflow: hidden;
        position: relative;
        transform: scale(0.7);
        transition: transform 0.3s ease;
    }

    .likes-full-modal-overlay.show .likes-full-modal {
        transform: scale(1);
    }

    .likes-full-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #eee;
        background: white;
        border-radius: 12px 12px 0 0;
    }

    .likes-full-modal-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 4px; 
    }

    .likes-full-modal-title svg {
        margin-left: 8px; 
    }

    .likes-full-modal-close {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #666;
        padding: 4px;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background-color 0.2s;
    }

    .likes-full-modal-close:hover {
        background-color: #f0f0f0;
    }

    .likes-full-modal-body {
        max-height: 500px;
        overflow-y: auto;
        padding: 0;
    }

    .likes-full-user-item {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        transition: background-color 0.2s;
        cursor: pointer;
        border-bottom: 1px solid #f5f5f5;
    }

    .likes-full-user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 4px;
        margin-right: 12px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .likes-full-user-info {
        flex: 1;
        min-width: 0;
    }

    .likes-full-user-name {
        color: #333333;
        font-size: 18px;
        font-weight: bold;
        line-height: 1.2;
        margin: 0 0 2px 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .likes-full-user-username {
        color: #555555;
        font-size: 12px;
        line-height: 1.2;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #comenzar-escribir-a {
        color: black;
        transition: color 0.2s;
    }
    .dark #comenzar-escribir-a {
        color: #FEFFFA;
    }

    .likes-full-modal-loading, .likes-full-modal-empty {
        text-align: center;
        padding: 40px 20px;
        color: #666;
        font-size: 14px;
    }

    .likes-full-user-follow-btn {
        background: white;
        color: #ea806e;
        border: 1px solid #ea806e;
        border-radius: 20px;
        padding: 6px 16px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }

    .likes-full-user-follow-btn:hover {
        background: #ea806e;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(234, 128, 110, 0.3);
    }

    .likes-full-user-follow-btn.following {
        background: #ea806e;
        color: white;
        border: none;
    }

    .likes-full-user-follow-btn.following:hover {
        background: #d6726b;
    }

    .likes-full-user-follow-btn svg {
        fill: #ea806e;
        transition: fill 0.3s ease;
        width: 10px;
        height: 10px;
    }

    .likes-full-user-follow-btn:hover svg {
        fill: white;
    }

    .likes-full-user-follow-btn.following svg {
        fill: white;
    }

    .menu-container {
        height: 89px!important;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px; /* espacio entre menu y tag */
        
    }

    .tag-filter-active {
        display: flex;
        align-items: center;
        margin-right: 10px;
    }
    
    .tag-badge {
        background: #F1928D;
        color: white;
        text-decoration: none;
        font-family: 'Roboto', sans-serif;
        padding: 8px 30px 8px 16px;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 500;
        transition: background-color 0.2s ease;
        border: none;
        outline: none;
        position: relative;
    }
    
    .tag-close {
        background: none;
        border: none;
        color: white;
        font-size: 16px; 
        font-weight: bold; /**grosor de la tacha*/
        cursor: pointer;
        padding: 0;
        line-height: 1;
        transition: opacity 0.2s ease;
        position: absolute; 
        top: 1px; 
        right: 1px; 
        width: 20px; 
        height: 20px; 
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .tag-close:hover {
        opacity: 0.7;
    }

    .fecha-ed-article {
        color: gray;
        font-style: italic;
        font-size: 0.9em;
        margin-top: 0;
    }

    header {
        position: relative;
        z-index: 100002; 
    }

    .epic-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 2147483647 !important;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 16px;
        background-color: rgba(0, 0, 0, 0.65); 
        backdrop-filter: blur(2px);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.25s ease, visibility 0.25s ease;
        pointer-events: none; 
    }

    .epic-modal-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .epic-modal {
        width: 100%;
        max-width: 500px;
        background-color: var(--epic-modal-background, #ffffff);
        color: var(--epic-text);
        padding: 35px 40px;
        overflow-y: auto; 
        border-radius: 16px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.4);
        position: relative;
        transform: translateY(20px) scale(0.98);
        transition: transform 0.25s ease;
        display: flex;
        flex-direction: column;
        align-items: stretch;
        pointer-events: auto;
        z-index: 100001;
    }

    :root {
        --epic-modal-background: #ffffff; 
        --epic-modal-text-color: #363636; 
        --epic-modal-subtext-color: #666666; 
        --epic-modal-close-x-color: #666666; 
        --epic-modal-close-x-hover-bg: rgba(0, 0, 0, 0.05); 
    }

    .dark {
        --epic-modal-background: #000;
        --epic-modal-text-color: #FEFFFA; 
        --epic-modal-subtext-color: #ccc; 
        --epic-modal-close-x-color: #cccccc; 
        --epic-modal-close-x-hover-bg: rgba(255, 255, 255, 0.1); 
    }

    .epic-modal-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0 0 20px;
        text-align: center; 
    }

    .epic-modal-desc {
        font-size: 0.96rem;
        color: var(--epic-subtext);
        margin: 0 0 15px;
        text-align: center;
    }

    .epic-modal-points {
        list-style: none;
        padding: 0;
    }

    .epic-modal-points li {
        display: flex;
        align-items: baseline;
        gap: 12px;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .epic-modal-points .epic-bullet {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-top: 6px;
        flex-shrink: 0;
        background: #F1928D;
    }

    .epic-modal-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 16px;
        margin-top:20px;
    }

    .epic-btn {
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 0.96rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: background 0.15s ease, transform 0.15s ease;
        line-height: 1.2;
        width: 100%; 
        max-width: 200px; 
        margin: 0 auto;
    }

    .epic-btn:active {
        transform: scale(0.97);
    }

    .epic-btn-primary {
        background: #F1928D;
        color: white;
    }

    .epic-btn-primary:hover {
        background: #e07a75; 
    }

    .epic-btn-sec {
        background: #7a7a7a; 
        color: white;
    }

    .epic-btn-sec:hover {
        background: #666666;
    }

    .epic-modal-close-x {
        position: absolute;
        top: 12px;
        right: 12px;
        background: transparent;
        border: none;
        color: #cccccc;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        padding: 4px;
        border-radius: 50%;
        transition: background .15s;
    }

    .epic-modal-close-x:hover {
        background: rgba(255,255,255,0.1);
    }

    .epic-modal-video-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        gap: 1.5rem;
    }

    .epic-modal-video-wrapper {
        width: 100%;
        max-width: 560px;
        aspect-ratio: 16 / 9;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .epic-modal-video-wrapper iframe {
        width: 100%;
        height: 100%;
        border-radius: 8px;
        border: none;
    }

    .epic-modal-video-btn {
        display: flex;
        justify-content: center;
        width: 100%;
    }

    .epic-video-link {
        text-align: center;
        margin-top: 12px;
    }

    .epic-video-link a {
        color: #F1928D;
        text-decoration: underline;
        transition: opacity 0.2s ease;
        font-size: 0.8rem;
    }

    .epic-video-link a:hover {
        opacity: 0.75;
    }

    @media (max-width: 480px) {
        .epic-modal {
            padding: 30px 25px;
            border-radius: 10px;
            max-height: 400px; 
            max-width: 400px;
            overflow: hidden; 
        }

        .epic-modal-title {
            font-size: 1.1rem; 
            margin-bottom: 10px;
            text-align: center;
        }

        .epic-modal-desc {
            font-size: 0.85rem;
            margin-bottom: 14px;
            text-align: center;
        }

        .epic-modal-points li {
            font-size: 0.85rem;
            margin-bottom: 10px;
        }

        .epic-btn {
            font-size: 0.85rem;
            padding: 9px;
            margin: 0 auto;
            max-width: 140px; 
            width: 100%;
        }

        .epic-modal-actions {
            align-items: center;
            flex-direction: row;
            justify-content: center;
            gap: 5px;
            flex-wrap: wrap;
            margin-top: 0px;
        }

        .epic-bullet {
            width: 7px;
            height: 7px;
            margin-top: 5px;
        }

        .epic-video-link {
            text-align: center;
            margin-top: 12px;
        }

        .epic-video-link a {
            color: #F1928D;
            text-decoration: underline;
            transition: opacity 0.2s ease;
            font-size: 0.96rem;
        }

        .epic-video-link a:hover {
            opacity: 0.75;
        }
    }


    [v-cloak] {
        display: none !important;
    }
    .fade-enter-active, .fade-leave-active {
    transition: opacity .3s;
    }
    .fade-enter, .fade-leave-to {
    opacity: 0;
    }
    .fade-enter .epic-modal, .fade-leave-to .epic-modal {
    transform: translateY(20px) scale(0.98);
    }

    /* Estilos hover para iconos - Sin sesión */
    <?php if (!isset($_SESSION['login_blogui']) || $_SESSION['login_blogui'] == false): ?>    

    .footer-article .lucide-time,
    .footer-article .lucide-view,
    .footer-article .lucide-heart,
    .footer-article .lucide-comment,
    .footer-article .lucide-bookmark {
        stroke: #B9B9B9 !important;
    }

    .dark .footer-article .lucide-time,
    .dark .footer-article .lucide-view,
    .dark .footer-article .lucide-heart,
    .dark .footer-article .lucide-comment,
    .dark .footer-article .lucide-bookmark {
        stroke: #B9B9B9 !important;
    }

    .footer-article a:hover .lucide-heart,
    .footer-article a:hover .lucide-comment,
    .footer-article a:hover .lucide-bookmark {
        stroke: #F1928D !important;
    }

    .footer-article a:hover .lucide-heart svg,
    .footer-article a:hover .lucide-heart svg *,
    .footer-article a:hover .lucide-comment svg,
    .footer-article a:hover .lucide-comment svg *,
    .footer-article a:hover .lucide-bookmark svg,
    .footer-article a:hover .lucide-bookmark svg * {
        stroke: #F1928D !important;
        fill: none !important;
    }

    .dark .footer-article a:hover .lucide-heart,
    .dark .footer-article a:hover .lucide-comment,
    .dark .footer-article a:hover .lucide-bookmark {
        stroke: #F1928D !important;
    }

    .dark .footer-article a:hover .lucide-heart svg,
    .dark .footer-article a:hover .lucide-heart svg *,
    .dark .footer-article a:hover .lucide-comment svg,
    .dark .footer-article a:hover .lucide-comment svg *,
    .dark .footer-article a:hover .lucide-bookmark svg,
    .dark .footer-article a:hover .lucide-bookmark svg * {
        stroke: #F1928D !important;
        fill: none !important;
    }

    /* Alineación del icono de bookmark */
    .save-icon {
        display: flex !important;
        align-items: center !important;
    }

    .save-icon a {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    <?php endif ?>    
    
    /* Estilos para modal de anuncios */
    .announcements-types {
        margin: 20px 0;
    }

    .announcement-type-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 15px;
        padding: 12px;
        background: rgba(241, 146, 141, 0.1);
        border-radius: 8px;
        border-left: 4px solid #F1928D;
    }

    .announcement-emoji {
        font-size: 24px;
        margin-right: 12px;
        flex-shrink: 0;
    }

    .announcement-type-content {
        flex: 1;
    }

    .announcement-type-title {
        margin: 0 0 5px 0;
        font-size: 16px;
        font-weight: 600;
        color: var(--epic-modal-text-color);
    }

    .announcement-type-desc {
        margin: 0;
        font-size: 14px;
        color: var(--epic-modal-subtext-color);
        line-height: 1.4;
    }

    .dark .announcement-type-item {
        background: rgba(241, 146, 141, 0.15);
    }

    /* Estilos específicos para modal de anuncios en móviles */
    @media (max-width: 480px) {
        .epic-modal {
            padding: 20px 15px;
            border-radius: 8px;
            max-height: 90vh; 
            max-width: 95vw; 
            overflow-y: auto; 
            overflow-x: hidden;
            margin: 10px; 
        }

        .epic-modal-title {
            font-size: 1.1rem; 
            margin-bottom: 15px;
            text-align: center;
        }

        .epic-modal-desc {
            font-size: 0.85rem;
            margin-bottom: 15px;
            text-align: center;
        }

        .announcements-types {
            margin: 15px 0;
        }

        .announcement-type-item {
            margin-bottom: 12px;
            padding: 10px;
            flex-direction: column;
            align-items: flex-start;
        }

        .announcement-emoji {
            font-size: 20px;
            margin-right: 0;
            margin-bottom: 8px;
        }

        .announcement-type-content {
            width: 100%;
        }

        .announcement-type-title {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .announcement-type-desc {
            font-size: 12px;
            line-height: 1.3;
        }

        .epic-btn {
            font-size: 0.85rem;
            padding: 10px 15px;
            margin: 5px auto;
            max-width: 150px; 
            width: 100%;
        }

        .epic-modal-actions {
            align-items: center;
            flex-direction: column;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
        }

        .epic-video-link {
            text-align: center;
            margin-top: 10px;
        }

        .epic-video-link a {
            font-size: 0.85rem;
        }
    }

    /* Estilos adicionales para pantallas muy pequeñas */
    @media (max-width: 360px) {
        .epic-modal {
            padding: 15px 10px;
            max-height: 95vh;
            max-width: 98vw;
            margin: 5px;
        }

        .announcement-type-item {
            padding: 8px;
            margin-bottom: 10px;
        }

        .announcement-type-title {
            font-size: 13px;
        }

        .announcement-type-desc {
            font-size: 11px;
        }

        .epic-btn {
            font-size: 0.8rem;
            padding: 8px 12px;
        }
/* 1. FUERZA EL Z-INDEX MÁS ALTO POSIBLE PARA TODO EL MODAL */
.swal2-container {
    z-index: 100010 !important; /* Mayor que el header (100002) y cualquier otro elemento */
    overflow: visible !important;
    position: fixed !important;
}

/* 2. REAJUSTA LA POSICIÓN INICIAL Y AÑADE UN PEQUEÑO MARGEN SUPERIOR */
/* Esto empuja el toast hacia abajo para que no quede detrás del header */
.swal2-container.swal2-top-right {
    top: 90px !important; /* Posición por debajo del header (80px de altura + 10px de margen) */
    right: 20px !important;
    align-items: flex-start !important;
    z-index: 100010 !important;
    position: fixed !important;
}

/* 3. ASEGURA EL COLOR BLANCO DEL TEXTO SOBRE EL FONDO ROSADO */
.swal2-popup.swal2-toast .swal2-title,
.swal2-popup.swal2-toast .swal2-html-container {
    color: #ffffff !important;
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
    */
    .modal p {
        color: black;
        font-size: 19.38px;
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


    .landing-page {
        margin-top: 80px;
    }

    .landing-page.hide-landing-content .landing-hero,
    .landing-page.hide-landing-content .landing-about,
    .landing-page.hide-landing-content .landing-challenges-testimonials,
    .landing-page.hide-landing-content .landing-benefits,
    .landing-page.hide-landing-content .landing-cta {
        display: none;
    }

    .landing-articles {
        display: none;
        padding: 2rem 1rem;
        min-height: calc(100vh - 200px);
        background: #E9EAE4;
    }

    body.dark .landing-articles {
        background: #363636;
    }

    .landing-articles.show-articles {
        display: block;
        margin-top: 101px;
    }

    .landing-page.hide-landing-content .landing-articles.show-articles {
        background: #f8f7f4;
    }

    body.dark .landing-page.hide-landing-content .landing-articles.show-articles {
        background: #363636;
    }

    main#vue-app.landing-articles.landing-articles-explorar.show-articles {
        margin-top: 150px !important;
        padding-top: 0 !important;
    }

    @media (max-width: 1023px) {
        .landing-articles.show-articles {
            margin-top: -140px;
        }

        main#vue-app.landing-articles.landing-articles-explorar.show-articles {
            margin-top: 90px !important;
            padding-top: 0 !important;
        }
    }

    @media (max-width: 768px) {
        main#vue-app.landing-articles.landing-articles-explorar.show-articles {
            margin-top: -190px !important;
        }
    }

    @media (max-width: 480px) {
    .landing-articles.show-articles {
        margin-top: -150px !important;
    }
}

    .landing-articles .main-inicio {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 15px;
    }

    @media (min-width: 1024px) {
        .landing-articles-explorar .main-inicio {
            padding-top: 60px;
        }
    }

    .landing-articles .articless {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
        display: flex !important;
        flex-direction: column !important;
        flex-wrap: wrap !important;
        justify-content: space-between;
        padding: 15px 0;
        gap: 1.5rem;
    }

    .landing-articles .card-inicio_art-container:not(.pink-card) {
        border: 2.5px solid #F1928D !important;
    }

    body.dark .landing-articles .card-inicio_art-container:not(.pink-card) {
        background-color: #2d2d2d !important;
        border: 2.5px solid #F1928D !important;
    }

    .landing-articles .card-inicio_art-container.pink-card {
        border: 2.5px solid #ffffff !important;
    }

    @media (min-width: 1024px) {
        .landing-articles .card-inicio_art-container:not(.pink-card) {
            border: 3.5px solid #F1928D !important;
        }

        body.dark .landing-articles .card-inicio_art-container:not(.pink-card) {
            border: 3.5px solid #F1928D !important;
        }

        .landing-articles .card-inicio_art-container.pink-card {
            border: 3.5px solid #ffffff !important;
        }
    }

            .landing-page.hide-landing-content {
                background: #E9EAE4;
            }

            body.dark .landing-page.hide-landing-content {
                background: #363636;
            }

            #modal-compartir:not(.mostrar) {
                opacity: 0 !important;
                visibility: hidden !important;
                display: none !important;
            }

            #modal-compartir.mostrar {
                opacity: 1 !important;
                visibility: visible !important;
                display: block !important;
            }

    .landing-page.hide-landing-content .landing-footer {
        display: none !important;
    }

    body.landing-filtered {
        overflow: auto !important;
        height: auto !important;
    }

    @media (max-width: 500px) {
        .compartir-link {
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 0 auto;
            max-width: 100%;
            padding: 0 20px;
        }

        .compartir-link input {
            width: 100%;
        }

        button.copy-btn {
            width: 100%;
            text-align: center;
        }
    }


/* ================================================================
   FOCUS MODE / TUTORIAL (DRIVER.JS) - CORRECCIÓN DEFINITIVA
   ================================================================ */

/* 1. BLOQUEO DE LAYOUT: Evita que la página se mueva o scrollee */
body.driver-js-show-overlay {
    overflow: hidden !important;
    position: fixed !important; /* Congela la posición actual */
    width: 100% !important;
    height: 100vh !important;
}

/* Evita que el contenido de la app se recorra hacia abajo */
body.driver-js-show-overlay #vue-app {
    position: fixed !important;
    width: 100%;
    top: 0;
    left: 0;
}

/* Mantiene el título 'Inicio' en su lugar exacto sin desplazarse */
body.driver-js-show-overlay .perfil-titulo {
    margin-top: -100px !important; /* Tu margen original */
    position: relative !important;
    z-index: 1 !important;
}

/* 2. OSCURIDAD TOTAL: Overlay sobre Banner, Header e Inicio */
.driver-js-overlay {
    z-index: 999998 !important;
    position: fixed !important;
}

/* Asegura que los elementos críticos queden bajo la capa oscura */
body.driver-js-show-overlay header, 
body.driver-js-show-overlay .perfil-titulo,
body.driver-js-show-overlay .challenge-banner {
    z-index: 1 !important; 
}

/* 3. DISEÑO DEL MODAL (MODO OSCURO) */
.driver-popover {
    background-color: #212121 !important;
    color: #ffffff !important;
    border-radius: 24px !important;
    padding: 30px 25px 20px 25px !important;
    max-width: 400px !important;
    box-shadow: 0 0 0 2px #F1928D, 0 15px 50px rgba(0,0,0,0.5) !important;
    border: none !important;
    font-family: 'Roboto', sans-serif !important;
    z-index: 1000000 !important; 
    display: flex;
    flex-direction: column;
    overflow: visible !important;
}

.driver-popover-title {
    font-size: 1.3rem !important;
    font-weight: 800;
    margin-bottom: 10px;
    color: #ffffff !important;
    text-align: center;
}

.driver-popover-description {
    font-size: 0.8rem !important;
    line-height: 1.5;
    color: #cccccc !important;
    margin-bottom: 50px !important; 
    text-align: center;
    font-weight: 400;
}

.driver-popover-arrow { display: none !important; }

.driver-popover-footer {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    position: relative;
    margin-top: 0 !important;
}
.driver-popover-prev-btn {
    order: 1 !important; 
    margin-right: auto !important; 
    display: inline-block !important; 
}
.driver-popover-next-btn {
    order: 2 !important; 
    margin-left: auto !important; 
}

/* 4. BOTONES Y PUNTOS ROSITAS */
.driver-popover-next-btn {
    background-color: #F1928D !important;
    color: #ffffff !important;
    border-radius: 50px !important;
    padding: 10px 24px !important;
    font-weight: 700 !important;
    border: none !important;
    text-shadow: none !important;
}

.driver-popover-prev-btn {
    background: transparent !important;
    color: #ffffff !important; 
    border: none !important;
    font-weight: 700 !important; 
    opacity: 1 !important;
    text-shadow: none !important;
}

.driver-popover-close-btn { color: #aaaaaa !important; }
.driver-popover-progress-text { display: none !important; }

.custom-driver-dots {
    display: flex;
    gap: 8px;
    position: absolute;
    top: -35px; 
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
}

.custom-driver-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #444444 !important; 
    transition: all 0.3s ease;
}

.custom-driver-dot.active {
    background-color: #F1928D !important; 
    transform: scale(1.4) !important;
    box-shadow: 0 0 8px rgba(241, 146, 141, 0.8) !important;
    opacity: 1 !important;
}

/* 5. HIGHLIGHT: Brillo para el botón 'Escribe' */
.driver-js-active-element {
    box-shadow: 0 0 25px rgba(241, 146, 141, 0.5) !important;
    z-index: 1000001 !important; /* Arriba del modal */
}

/* Estilo para el focus del botón Escribe */
.tutorial-focus-button {
    box-shadow: 0 0 20px 10px rgba(241, 146, 141, 0.7) !important;
    animation: pulse-focus 2s infinite;
}

@keyframes pulse-focus {
    0% { box-shadow: 0 0 20px 5px rgba(241, 146, 141, 0.7); }
    50% { box-shadow: 0 0 30px 15px rgba(241, 146, 141, 0.9); }
    100% { box-shadow: 0 0 20px 5px rgba(241, 146, 141, 0.7); }
}

/* 6. SOPORTE TEMA CLARO */
body:not(.dark) .driver-popover {
    background-color: #ffffff !important;
    color: #333333 !important;
    box-shadow: 0 0 0 2px #F1928D, 0 10px 40px rgba(0,0,0,0.15) !important;
}

body:not(.dark) .driver-popover-title { color: #212121 !important; }
body:not(.dark) .driver-popover-description { color: #555555 !important; }
body:not(.dark) .driver-popover-prev-btn { color: #F1928D !important; }
body:not(.dark) .custom-driver-dot { background-color: #d1d1d1 !important; }


</style>
<?php if (!isset($_SESSION['login_blogui']) || $_SESSION['login_blogui'] == false): ?>
    <?php 
    $tagParam = isset($_REQUEST['tag']) ? $_REQUEST['tag'] : null;
    $categoriaParam = isset($_REQUEST['categoria']) ? $_REQUEST['categoria'] : null;
    $explorarParam = isset($_REQUEST['explorar']) ? $_REQUEST['explorar'] : null;
    if ($tagParam || $categoriaParam || $explorarParam): ?>
        <div id="contenido-loader" class="cargando-message">
            <div class="loader-content">
                <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
                <span>Cargando... <div class="loader"></div></span>
            </div>
        </div>
    <?php endif; ?>
    <main class="landing-page">
        <!-- HERO SECTION -->
        <section class="landing-hero">
            <div class="landing-hero__container">
                <div class="landing-hero__glow-circles">
                    <div class="landing-hero__glow-circle landing-hero__glow-circle--1"></div>
                    <div class="landing-hero__glow-circle landing-hero__glow-circle--2"></div>
                    <div class="landing-hero__glow-circle landing-hero__glow-circle--3"></div>
                </div>
                <!-- <div class="landing-hero__badge" onclick="window.location.href='./inicio?explorar=true'" style="cursor: pointer; transition: transform 0.2s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseleave="this.style.transform='scale(1)'">
                    <svg xmlns="http://www.w3.org/2000/svg" class="landing-hero__badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"></path>
                        <path d="M20 3v4"></path>
                        <path d="M22 5h-4"></path>
                        <path d="M4 17v2"></path>
                        <path d="M5 18H3"></path>
                    </svg>
                    ¡Tu historia importa y alguien quiere leerla!
                </div> -->
                
                <h1 class="landing-hero__headline">
                    Blogui: Conectando 
                    <br> lectores con escritores
                </h1>
                
                <p class="landing-hero__tagline">
                    Escribe lo que no dices.<br>
                    Comparte lo que sientes.<br>
                    Conecta con quien vibra como tú.
                </p>
                
                <a href="<?php echo $ref_rel ?>registro" class="landing-hero__cta">
                    Escribe tu primer Blogui
                    <svg xmlns="http://www.w3.org/2000/svg" class="landing-hero__cta-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
                
                <p class="landing-hero__features">✨ Una autentica comunidad de escritores activos • Cientos de historias publicadas</p>
            </div>
        </section>

        <!-- SECCIÓN ¿QUÉ ES BLOGUI? -->
        <section class="landing-about">
            <div class="landing-about__wrapper">
                <div class="landing-about__container">
                    <div class="landing-about__pattern"></div>
                    <div class="landing-about__content">
                        <div class="landing-about__header">
                            <h2 class="landing-about__title">¿Qué es Blogui?</h2>
                            <p class="landing-about__description">
                                Es una plataforma diseñada para ti —para tus pensamientos a las 3 a.m., tus memorias sin editar, tus letras que nadie oye. Porque no necesitas ser escritor para que tu voz importe.
                            </p>
                        </div>
                        
                        <div class="landing-about__features">
                            <div class="landing-feature-card">
                                <div class="landing-feature-card__image-wrapper">
                                    <img src="<?php echo $ref_rel ?>assets/images/crea.jpg" alt="Escribe sin límites" class="landing-feature-card__image">
                                    <div class="landing-feature-card__overlay"></div>
                                </div>
                                <h3 class="landing-feature-card__title">✍️ Crea</h3>
                                <p class="landing-feature-card__description">
                                    Abre tu Blogui y escribe lo que te inspira. No hay reglas, solo libertad.
                                </p>
                            </div>
                            
                            <div class="landing-feature-card">
                                <div class="landing-feature-card__image-wrapper">
                                    <img src="<?php echo $ref_rel ?>assets/images/explora_y_conecta.jpg" alt="Explora y Conecta" class="landing-feature-card__image">
                                    <div class="landing-feature-card__overlay"></div>
                                </div>
                                <h3 class="landing-feature-card__title">🌍 Explora y Conecta</h3>
                                <p class="landing-feature-card__description">
                                    Descubre historias como la tuya, sigue autores que te inspiran, haz comunidad.
                                </p>
                            </div>
                            
                            <div class="landing-feature-card">
                                <div class="landing-feature-card__image-wrapper">
                                    <img src="<?php echo $ref_rel ?>assets/images/Landig-Blogui-1.jpg" alt="Comparte" class="landing-feature-card__image">
                                    <div class="landing-feature-card__overlay"></div>
                                </div>
                                <h3 class="landing-feature-card__title">🚀 Comparte</h3>
                                <p class="landing-feature-card__description">
                                    En Blogui siempre habrá alguien que conectara con tu mensaje.
                                </p>
                            </div>
                        </div>
                        <div class="landing-about__cta-wrapper">
                            <a href="<?php echo $ref_rel ?>registro" class="landing-about__cta-button">
                                Crea tu cuenta gratis
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN CHALLENGES Y TESTIMONIOS UNIFICADOS -->
        <section class="landing-challenges-testimonials" id="vue-challenges" v-cloak>
            <div class="landing-challenges-testimonials__wrapper">
                <div class="landing-challenges-testimonials__container">
                    <div class="landing-challenges-testimonials__top-bar"></div>
                    <div class="landing-challenges-testimonials__glow-circles">
                        <div class="landing-challenges-testimonials__glow-circle landing-challenges-testimonials__glow-circle--1"></div>
                        <div class="landing-challenges-testimonials__glow-circle landing-challenges-testimonials__glow-circle--2"></div>
                    </div>
                    <div class="landing-challenges-testimonials__content">
                        <div class="landing-challenges-testimonials__challenges-section">
                            <div class="landing-challenges-testimonials__header">
                                <a href="<?php echo $ref_rel ?>challenges" class="landing-challenges-testimonials__badge">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="landing-challenges-testimonials__badge-icon">
                                        <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                        <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                        <path d="M4 22h16"></path>
                                        <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                                        <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                                        <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                                    </svg>
                                    <span>Blogui Challenges</span>
                                </a>
                                <h2 class="landing-challenges-testimonials__title">
                                    La forma de invertir tu tiempo <br>
                                    de mejor manera<br>
                                </h2>
                                <p class="landing-challenges-testimonials__description">
                                    Participa en desafíos creativos, gana premios increíbles y mejora tus habilidades mientras te diviertes escribiendo. ¡Nuevos retos te esperan!
                                </p>
                            </div>
                            
                            <div class="landing-challenges-preview" v-if="challenges && challenges.length > 0">
                                <div
                                    class="landing-challenges-preview__grid"
                                    :class="{
                                        'landing-challenges-preview__grid--single': challenges.slice(0, 3).length === 1,
                                        'landing-challenges-preview__grid--double': challenges.slice(0, 3).length === 2
                                    }"
                                >
                                    <div
                                        v-for="challenge in challenges.slice(0, 3)"
                                        :key="challenge.ID"
                                        class="landing-challenges-preview__card"
                                    >
                                        <div class="landing-challenges-preview__image">
                                            <span class="landing-challenges-preview__status" :class="{ 'landing-challenges-preview__status--finalizado': challenge.ESTADO === 'finalizado' }">
                                                {{ challenge.ESTADO === 'finalizado' ? 'FINALIZADO' : 'ACTIVO' }}
                                            </span>
                                            <span class="landing-challenges-preview__category" v-if="challenge.CATEGORIA_NOMBRE || challenge.CATEGORIA" @click.stop="irAFeedCategoria(challenge.ID_CATEGORIA)" :title="challenge.CATEGORIA_NOMBRE || challenge.CATEGORIA">
                                                {{ challenge.CATEGORIA_NOMBRE || challenge.CATEGORIA }}
                                            </span>
                                            <button
                                                class="landing-challenges-preview__share"
                                                aria-label="Compartir challenge"
                                                @click.stop="abrirModalCompartirChallenge(challenge)"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                    <polyline points="17,8 12,3 7,8"></polyline>
                                                    <line x1="12" x2="12" y1="3" y2="15"></line>
                                                </svg>
                                            </button>
                                            <div
                                                class="landing-challenges-preview__image-frame"
                                                :style="challenge.IMAGEN ? { backgroundImage: 'url(' + challenge.IMAGEN + ')' } : {}"
                                            >
                                                <div class="landing-challenges-preview__image-fallback" v-if="!challenge.IMAGEN">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="32" height="32">
                                                        <path fill="#F1928D" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="landing-challenges-preview__content">
                                            <div>
                                                <h3 class="landing-challenges-preview__title">{{ challenge.TITULO }}</h3>
                                                <p class="landing-challenges-preview__description">
                                                    {{ (challenge.DESCRIPCION || '').substring(0, 120) }}{{ challenge.DESCRIPCION && challenge.DESCRIPCION.length > 120 ? '…' : '' }}
                                                </p>
                                            </div>
                                            <div class="landing-challenges-preview__stats">
                                                <div class="landing-challenges-preview__stat">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                    <div>
                                                        <span>{{ challenge.PARTICIPANTES || 0 }}</span>
                                                        <small>participantes</small>
                                                </div>
                                            </div>
                                            <div class="landing-challenges-preview__stat">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                    <polyline points="14,2 14,8 20,8"></polyline>
                                                            <line x1="16" x2="8" y1="13" y2="13"></line>
                                                            <line x1="16" x2="8" y1="17" y2="17"></line>
                                                </svg>
                                                <div>
                                                    <span>{{ challenge.PUBLICACIONES || 0 }}</span>
                                                    <small>publicaciones</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="landing-challenges-preview__footer">
                                            <div class="landing-challenges-preview__tag" @click.stop="irAFeedTag(challenge.TAG || ('#' + (challenge.TITULO || '').replace(/\s+/g, '').toLowerCase()))">
                                                {{ challenge.TAG || ('#' + (challenge.TITULO || '').replace(/\s+/g, '').toLowerCase()) }}
                                            </div>
                                            <button
                                                class="landing-challenges-preview__button"
                                                @click.stop="irAChallengeCompartido(challenge.ID)"
                                            >
                                                Ver detalles
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="landing-challenges-preview__empty" v-else>
                            <p>No hay challenges activos en este momento.</p>
                            <a href="<?php echo $ref_rel ?>challenges">Visita la sección de challenges</a>
                        </div>

                        <!-- Modal compartir challenge (landing, mismo diseño que modal global) -->
                        <div v-if="mostrarModalCompartirChallenge" id="modal-compartir-landing" class="modal">
                            <div class="modal-contenido">
                                <h2>Compartir en Redes Sociales</h2>
                                <div class="compartir-link" style="max-width:fit-content">
                                    <input type="text" id="input-link-challenge" :value="enlaceCompartirChallenge" readonly>
                                    <button class="copy-btn"  @click="copiarEnlaceChallenge">Copiar Enlace</button>
                                </div>
                            </div>

                            <div class="redes-sociales">
                                <button @click="compartirRedChallenge('whatsapp')" class="btn-red" id="btn-whatsapp">
                                    <img src="<?php echo $ref_rel ?>assets/images/icono-whatsapp.png" alt="WhatsApp">
                                </button>
                                <button @click="compartirRedChallenge('facebook')" class="btn-red" id="btn-facebook">
                                    <img src="<?php echo $ref_rel ?>assets/images/icono-facebook2.png" alt="Facebook">
                                </button>
                                <button @click="compartirRedChallenge('instaStories')" class="btn-red" id="btn-instagram">
                                    <img src="<?php echo $ref_rel ?>assets/images/icono-instagram.png" alt="InstaStories">
                                </button>
                                <button @click="compartirRedChallenge('twitter')" class="btn-red" id="btn-twitter">
                                    <img src="<?php echo $ref_rel ?>assets/images/icono-twitterx.png" alt="X (Twitter)">
                                </button>
                                <button @click="compartirRedChallenge('telegram')" class="btn-red" id="btn-telegram">
                                    <img src="<?php echo $ref_rel ?>assets/images/icono-telegram.png" alt="Telegram">
                                </button>
                            </div>
                            <button class="close-btn" @click="cerrarModalCompartirChallenge">&times;</button>
                        </div>
                            
                        <div class="landing-challenges-testimonials__cta-wrapper">
                            <a href="<?php echo $ref_rel ?>challenges" class="landing-challenges-testimonials__cta">
                                Ver todos los challenges
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                    <path d="M4 22h16"></path>
                                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                        
                    <div class="landing-challenges-testimonials__divider">
                        <div class="landing-challenges-testimonials__divider-line"></div>
                        <span class="landing-challenges-testimonials__divider-text">Historias inspiradoras</span>
                        <div class="landing-challenges-testimonials__divider-line"></div>
                    </div>
                        
                    <div class="landing-challenges-testimonials__testimonials-section">
                        <div class="landing-challenges-testimonials__testimonials-header">
                        <h2 class="landing-challenges-testimonials__testimonials-title">Historias de éxito</h2>
                        <p class="landing-challenges-testimonials__testimonials-description">
                            Escritores que transformaron su pasión en una comunidad vibrante
                        </p>
                    </div>
                            
                    <div class="landing-challenges-testimonials__testimonials-grid">
                        <div class="landing-testimonial-card">
                            <div class="landing-testimonial-card__header">
                                <img src="https://demo.clevercloudapp.com/repo/public/20250708144636f3a2d6fa63b1eae2c880c1b75995ad5d.png" alt="Adriana Gregorio Trucíos" class="landing-testimonial-card__avatar">
                                <div>
                                    <h3 class="landing-testimonial-card__name">Adriana Gregorio Trucíos</h3>
                                    <p class="landing-testimonial-card__role">Ganadora del Blogui Challenge El viaje que me cambió la vida</p>
                                </div>
                            </div>
                            <p class="landing-testimonial-card__quote">
                                "Aunque llevo décadas trabajando con palabras, hay experiencias personales que todavía me cuesta escribir. Blogui me ayudó a reencontrarme con esa parte que había dejado en pausa. Volví a escribir por y para mí."
                            </p>
                        </div>
                        
                        <div class="landing-testimonial-card">
                            <div class="landing-testimonial-card__header">
                                <img src="https://demo.clevercloudapp.com/repo/public/20250728131159b2519746a0dc8a668ea9c9913d23631f.png" alt="Isabel Velázquez" class="landing-testimonial-card__avatar">
                                <div>
                                    <h3 class="landing-testimonial-card__name">Isabel Velázquez</h3>
                                    <p class="landing-testimonial-card__role">Ganadora del Concurso Interno Blogui: "El juicio de una brillante comunidad ilícita"</p>
                                </div>
                            </div>
                            <p class="landing-testimonial-card__quote">
                                "Blogui fue la chispa que necesitaba para volver a creer en el poder de mis palabras. Aquí me siento libre de compartir lo que antes guardaba solo para mí. Me emociona conectar con otros que sienten lo mismo y motivar a más personas a atreverse a contar sus historias."
                            </p>
                        </div>
                        
                        <div class="landing-testimonial-card">
                            <div class="landing-testimonial-card__header">
                                <img src="https://demo.clevercloudapp.com/repo/public/202508261118132bde3c87a4df1489a217dfa3713f0f17.png" alt="Francisco Guízar" class="landing-testimonial-card__avatar">
                                <div>
                                    <h3 class="landing-testimonial-card__name">Francisco Guízar</h3>
                                    <p class="landing-testimonial-card__role">Ganador del Blogui Challenge Mi encuentro con la muerte</p>
                                </div>
                            </div>
                            <p class="landing-testimonial-card__quote">
                                "Gracias a Blogui me siento en un espacio digital en el que me puedo expresar de forma libre y en confianza, como si fuera parte de una gran familia dedicada a las letras."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN BENEFICIOS -->
        <section class="landing-benefits">
            <div class="landing-benefits__wrapper">
                <div class="landing-benefits__container">
                    <div class="landing-benefits__pattern"></div>
                    <div class="landing-benefits__content">
                        <div class="landing-benefits__header">
                            <h2 class="landing-benefits__title">Beneficios de Blogui</h2>
                        </div>
                        
                        <div class="landing-benefits__grid">
                            <div class="landing-benefit-card">
                                <div class="landing-benefit-card__emoji">✍️</div>
                                <h3 class="landing-benefit-card__title">Escritura sin presión</h3>
                                <p class="landing-benefit-card__description">
                                    Editor limpio, cero ruido, solo tú y tus palabras.
                                </p>
                            </div>
                            
                            <div class="landing-benefit-card">
                                <div class="landing-benefit-card__emoji">🤝</div>
                                <h3 class="landing-benefit-card__title">Conecta sin necesidad de tener seguidores</h3>
                                <p class="landing-benefit-card__description">
                                    Cuando publicas un Blogui, <br>
                                    lo compartimos con lectores que <br>
                                    realmente buscan lo que tú escribes. <br>
                                </p>
                            </div>
                            
                            <div class="landing-benefit-card">
                                <div class="landing-benefit-card__emoji">🔐</div>
                                <h3 class="landing-benefit-card__title">Tus derechos, siempre tuyos</h3>
                                <p class="landing-benefit-card__description">
                                    Lo que escribes te pertenece. Punto. Aquí nadie te roba tu voz.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN CTA FINAL -->
        <section class="landing-cta">
            <div class="landing-cta__wrapper">
                <div class="landing-cta__container">
                    <div class="landing-cta__pattern"></div>
                    <div class="landing-cta__glow-circle landing-cta__glow-circle--1"></div>
                    <div class="landing-cta__glow-circle landing-cta__glow-circle--2"></div>
                    <div class="landing-cta__content">
                        <h2 class="landing-cta__title">
                            Somos la primer plataforma<br>de escritura <span class="landing-cta__title-highlight">en Español</span>
                        </h2>
                        <p class="landing-cta__description">
                            Creada por y para la comunidad hispanohablante. Celebramos la riqueza de nuestro idioma y la diversidad de voces que lo hablan en todo el mundo.<br>
                            Tu historia importa.
                        </p>
                        <a href="<?php echo $ref_rel ?>registro" class="landing-cta__button">
                            Escribe tu primer Blogui
                            <svg class="landing-cta__button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="landing-footer">
            <div class="landing-footer__wrapper">
                <div class="landing-footer__container">
                    <!-- <div class="landing-footer__social">
                        <h3 class="landing-footer__social-title">Síguenos en redes sociales</h3>
                        <p class="landing-footer__social-description">
                            Mantente al día con las últimas noticias, challenges y contenido destacado
                        </p>
                        <div class="landing-footer__social-icons">
                            <a href="https://www.facebook.com/profile.php?id=61584366625985" target="_blank" rel="noopener noreferrer" class="landing-footer__social-icon" aria-label="Facebook">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="landing-footer__social-icon-svg">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                </svg>
                            </a>
                            <a href="https://www.instagram.com/blogui_es/" target="_blank" rel="noopener noreferrer" class="landing-footer__social-icon" aria-label="Instagram">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="landing-footer__social-icon-svg">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                                </svg>
                            </a>
                            <a href="https://www.tiktok.com/@blogui_esp" target="_blank" rel="noopener noreferrer" class="landing-footer__social-icon" aria-label="TikTok">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="landing-footer__social-icon-svg">
                                    <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"></path>
                                </svg>
                            </a>
                            <a href="https://www.youtube.com/channel/UCrejhuH4PBzEFS4uRN1cWug" class="landing-footer__social-icon" aria-label="YouTube">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="landing-footer__social-icon-svg">
                                    <path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"></path>
                                    <path d="m10 15 5-3-5-3z"></path>
                                </svg>
                            </a>
                        </div>
                    </div> -->
                    <div class="landing-footer__copyright">
                        <p class="landing-footer__copyright-text">
                            © 2025 Blogui. Todos los derechos reservados.<span class="landing-footer__copyright-separator">•</span>Hecho con ❤️ para la comunidad hispanohablante
                        </p>
                    </div>
                </div>
            </div>
        </footer>

        <!-- SECCIÓN DE ARTÍCULOS (para búsquedas sin sesión) -->
        <main id="vue-app" class="landing-articles" :class="{ 'landing-articles-explorar': filtrandoPorExplorar }" v-cloak style="display: none;">
            <div class="main-inicio">
                <section id="categories" v-show="!filtrandoPorExplorar">
                    <div class="menu-container">
                        <div v-if="filtrandoPorTag" class="tag-filter-active">
                            <span class="tag-badge">{{ tagActivo.startsWith('#') ? tagActivo : '#' + tagActivo }} 
                                <button @click="limpiarFiltroTag()" class="tag-close">×</button>
                            </span>
                        </div>
                        <div v-if="filtrandoPorCategoria && categoriaActiva" class="tag-filter-active">
                            <span class="tag-badge">{{ categoriaActiva.nombre_categoria || 'Categoría' }} 
                                <button @click="limpiarFiltroCategoria()" class="tag-close">×</button>
                            </span>
                        </div>
                    </div>
                </section>
                <div class="content-container">
                    <section class="articless">
                        <div v-show="mensajeSinArticulos && articulos.length === 0" class="mensaje-info">
                            {{ mensajeSinArticulos }}
                        </div>
                        <div v-for="(index,indice) in articulos" :key="index.id" :class="['card-inicio_art-container', { 'pink-card': index.destacado == 1 }]" @click="navegarArticuloConContexto(index)" :data-article-id="index.id" :style="{ backgroundColor: index.color_hex || '#ffffff', height: 'auto', maxHeight: 'max-content', cursor: 'pointer'}">
                            <blogui-articulo 
                                class="resume-article"
                                :parent-clickable="true"
                                :data-id="index.id" 
                                :fecha="index.fecha_publicacion" 
                                :fecha-edicion="index.fecha_edicion"
                                :titulo="index.titulo"
                                :ia="index.ia"
                                :autor="index.author.nombre" 
                                :contenido="index.contenido"
                                :contenido-completo="index.contenidoCompleto" 
                                :likes="index.likes" 
                                :comentarios="index.comentarios" 
                                :reads="index.vistas" 
                                :url="'articulo?id='+index.id+ '&edit=false&progreso_lectura=' + (index.PROGRESO_LECTURA || 0) + (filtrandoPorTag && tagActivo ? '&contexto=tag&tag=' + encodeURIComponent(tagActivo) : (filtrandoPorCategoria && categoriaActiva ? '&contexto=categoria&categoria_id=' + categoriaActiva.id : ''))" 
                                :perfil="index.author.id" 
                                :liked="false" 
                                :indice="indice" 
                                :id="index.id" 
                                :usuario-id="index.author.id"
                                :save="false" 
                                :editar="0" 
                                :tiempo="index.time" 
                                :foto-perfil="index.author.imagen"
                                :ref-rel="'<?php echo $ref_rel ?>'"
                                :categoria="index.categoria"
                                :biografia-autor="index.author.biografia"
                                :seguidores="index.author.seguidores"
                                :username="index.author.username"
                                :nombre-completo="index.author.nombreCompleto"
                                :insignia="index.author.insignia"
                                :verificado="index.author.verificado"
                                :progreso-lectura="index.PROGRESO_LECTURA || 0"
                                :siguiendo="false"
                                :score="index.SCORE"
                                :privacidad="index.privacidad || 0"
                                :url-token="index.urlToken || null">
                            </blogui-articulo>
                        </div>
                        
                        <!-- Botón Cargar Más -->
                        <div v-if="hayMasArticulos && articulos.length > 0" class="cargar-mas-container" style="text-align: center; margin: 30px 0;">
                            <button 
                                @click="cargarMasArticulos" 
                                :disabled="cargandoMasArticulos"
                                class="btn-cargar-mas"
                                style="
                                    background: #F1928D;
                                    color: white;
                                    border: none;
                                    padding: 12px 30px;
                                    border-radius: 25px;
                                    font-size: 16px;
                                    font-weight: 600;
                                    cursor: pointer;
                                    transition: all 0.3s ease;
                                    box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
                                "
                                :style="{
                                    opacity: cargandoMasArticulos ? '0.7' : '1',
                                    cursor: cargandoMasArticulos ? 'not-allowed' : 'pointer'
                                }"
                            >
                                <span v-if="!cargandoMasArticulos">
                                    <i class="fas fa-plus" style="margin-right: 8px;"></i>
                                    Cargar más artículos
                                </span>
                                <span v-else>
                                    <i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i>
                                    Cargando...
                                </span>
                            </button>
                        </div>

                        <!-- Mensaje cuando no hay más artículos -->
                        <div v-if="!hayMasArticulos && articulos.length > 0" class="no-mas-articulos" style="text-align: center; margin: 30px 0; color: #ccc; font-style: italic;">
                            <i class="fas fa-check-circle" style="margin-right: 8px; color: #F1928D;"></i>
                            Has visto todos los artículos disponibles
                        </div>
                    </section>
                </div>
            </div>
            <!--Modal de compartir-->
            <div id="modal-compartir" class="modal" :class="{ 'mostrar': mostrarModalGlobal }" v-show="mostrarModalGlobal">
                <div class="modal-contenido">
                    <h2>Compartir en Redes Sociales</h2>
                    <div v-if="parseInt(privacidadArticuloActual) === 2" style="background-color: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 12px; margin-bottom: 15px; text-align: left;">
                        <p style="margin: 0; font-size: 14px; color: #856404;">
                            <strong>⚠️ Artículo Oculto:</strong> Este es un enlace especial con acceso directo. Cualquier persona con este enlace podrá ver el artículo, incluso si no está registrada.
                        </p>
                    </div>
                    <input type="text" id="input-link" readonly>
                    <button class="copy-btn" @click="copiarDesdeModal">Copiar Enlace</button>
                </div>
                <div class="redes-sociales">
                    <button @click="compartirRed('whatsapp')" class="btn-red" id="btn-whatsapp">
                        <img src="<?php echo $ref_rel; ?>assets/images/icono-whatsapp.png" alt="WhatsApp">
                    </button>
                    <button @click="compartirRed('facebook')" class="btn-red" id="btn-facebook">
                        <img src="<?php echo $ref_rel; ?>assets/images/icono-facebook2.png" alt="Facebook">
                    </button>
                    <button @click="compartirRed('instaStories')" class="btn-red" id="btn-facebook">
                        <img src="<?php echo $ref_rel; ?>assets/images/icono-instagram.png" alt="InstaStories">
                    </button>
                    <button @click="compartirRed('twitter')" class="btn-red" id="btn-twitter">
                        <img src="<?php echo $ref_rel; ?>assets/images/icono-twitterx.png" alt="X (Twitter)">
                    </button>
                    <button @click="compartirRed('telegram')" class="btn-red" id="btn-telegram">
                        <img src="<?php echo $ref_rel; ?>assets/images/icono-telegram.png" alt="Telegram">
                    </button>
                </div>
                <button class="close-btn" @click.stop="cerrarModal">&times;</button>
            </div>
        </main>
    </main>
    <?php include_once $ref_rel."articulosVue.php"; ?>
<?php else: ?>
    <div id="contenido-loader" class="cargando-message">
        <div class="loader-content">
            <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
            <span>Cargando... <div class="loader"></div></span>
        </div>
    </div>

    <main id="vue-app" class="hidden-contenido" v-cloak>
        <!-- MODAL DE REACTIVACIÓN -->
        <div
        v-if="!esUsuarioActivo"
        class="epic-modal-overlay show"
        role="dialog"
        aria-modal="true"
        aria-labelledby="reactivar-modal-title"
        aria-describedby="reactivar-modal-desc"
        >
        <div class="epic-modal">
            <!-- SIN botón cerrar -->
            
            <!-- Título -->
            <h2 class="epic-modal-title" id="reactivar-modal-title">
            Cuenta inactiva
            </h2>

            <!-- Descripción -->
            <p class="epic-modal-desc" id="reactivar-modal-desc">
            Tu cuenta se encuentra actualmente inactiva. Para volver a interactuar en ella,
            debes reactivarla.
            </p>

            <!-- Acciones -->
            <div class="epic-modal-actions">
            <button
                class="epic-btn epic-btn-primary"
                @click="reactivarCuenta"
            >
                Reactivar cuenta
            </button>
            </div>
        </div>
        </div>

        <!-- MODAL DE ANUNCIOS -->
        <div
            :class="['epic-modal-overlay', { show: showAnnouncementsModal }]" 
            v-if="showAnnouncementsModal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="announcements-modal-title"
            aria-describedby="announcements-modal-desc"
        >
            <div class="epic-modal">
                <!-- Botón cerrar -->
                <button
                    type="button"
                    class="epic-modal-close-x"
                    @click="closeAnnouncementsModal"
                    aria-label="Cerrar"
                >×</button>

                <!-- Título dinámico -->
                <h2 class="epic-modal-title" v-if="!announcementsInfo.videoEmbedVisible">
                    {{announcementsInfo.titulo}}
                </h2>

                <!-- Tipos de anuncio -->
                <div v-if="!announcementsInfo.videoEmbedVisible && announcementsInfo.tipos.length > 0" class="announcements-types">
                    <div v-for="tipo in announcementsInfo.tipos" :key="tipo.emoji_tipo" class="announcement-type-item">
                        <span class="announcement-emoji">{{tipo.emoji_tipo}}</span>
                        <div class="announcement-type-content">
                            <h4 class="announcement-type-title">{{tipo.tipo_personalizado}}</h4>
                            <p class="announcement-type-desc">{{tipo.descripcion_corta}}</p>
                        </div>
                    </div>
                </div>

                <!-- Descripción dinámica -->
                <p class="epic-modal-desc" v-if="!announcementsInfo.videoEmbedVisible">
                    {{announcementsInfo.descripcion}}
                </p>

                <!-- Video embebido (solo si hay URL) -->
                <div
                    v-if="announcementsInfo.videoEmbedVisible && announcementsInfo.urlVideo"
                    class="epic-modal-video-wrapper"
                >
                    <iframe
                        :src="announcementsInfo.urlVideo"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                        allowfullscreen
                    ></iframe>
                </div>

                <!-- Acciones -->
                <div class="epic-modal-actions">
                    <!-- Botón "Ver video" solo si hay URL y no se está mostrando el video -->
                    <button
                        v-if="!announcementsInfo.videoEmbedVisible && announcementsInfo.urlVideo"
                        class="epic-btn epic-btn-sec"
                        @click="showAnnouncementsVideo"
                    >
                        Ver video
                    </button>
                    
                    <!-- Botón "Enterado" siempre visible -->
                    <button
                        class="epic-btn epic-btn-primary"
                        @click="acknowledgeAnnouncement"
                    >
                        Enterado
                    </button>
                </div>

                <!-- Botón "ver video en otra pestaña" solo si hay URL y no se está mostrando el video -->
                <div 
                    v-if="!announcementsInfo.videoEmbedVisible && announcementsInfo.urlVideo" 
                    class="epic-video-link"
                >
                    <a :href="announcementsInfo.urlVideo" target="_blank">Ver video en otra pestaña</a>
                </div>
            </div> 
        </div>
        
        <!-- MODAL DE ÉPICA -->
        <div
        div :class="['epic-modal-overlay', { show: showEpicModal }]" v-if="showEpicModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="epic-modal-title"
        aria-describedby="epic-modal-desc"
        >
            <div class="epic-modal">
                <!-- Botón cerrar -->
                <button
                type="button"
                class="epic-modal-close-x"
                @click="closeEpicModal"
                aria-label="Cerrar"
                >×</button>

                <!-- Título dinámico -->
                <h2 class="epic-modal-title" v-if="!epicInfo.videoEmbedVisible">{{epicInfo.titulo}}</h2>

                <!-- Descripción dinámica -->
                <p class="epic-modal-desc" v-if="!epicInfo.videoEmbedVisible">
                    {{epicInfo.descripcion}}
                </p>

                <!-- Puntos clave dinámicos -->
                <ul class="epic-modal-points" v-if="!epicInfo.videoEmbedVisible">
                    <li v-for="punto in epicInfo.puntosClave" :key="punto">
                        <span class="epic-bullet"></span>{{punto}}
                    </li>
                </ul>

                <!-- Video embebido -->
                <div
                v-if="epicInfo.videoEmbedVisible"
                class="epic-modal-video-wrapper"
                >
                    <iframe
                        :src="epicInfo.video"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                        allowfullscreen
                    ></iframe>
                </div>

                <!-- Acciones -->
                <div class="epic-modal-actions">
                    <button
                        class="epic-btn epic-btn-sec"
                        v-if="!epicInfo.videoEmbedVisible"
                        @click="showEpicVideo"
                    >
                        Ver video
                    </button>
                    <button
                        class="epic-btn epic-btn-primary"
                        @click="acknowledgeEpic"
                    >
                        Enterado
                    </button>
                </div>

                <!-- Botón "ver video en otra pestaña" -->
                <div class="epic-video-link" v-if="!epicInfo.videoEmbedVisible">
                    <a :href="epicInfo.videoURL" target="_blank">Ver video en otra pestaña</a>
                </div>
            </div> 
        </div> 
        <div class="perfil-titulo">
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
                    class="lucide lucide-home "
                >
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9,22 9,12 15,12 15,22"></polyline>
                </svg>
                <h1>Inicio<span>.</span></h1>
            </div>
            <div class="perfil-separador"></div>
        </div>
        <?php include_once $ref_rel . "menu-lateral.php"; ?>

        <section id="vue-app">
            <span v-if="showPopup">
                <?php include_once $ref_rel . "popup-usuario.php"; ?>
            </span>
            <!-- ANTERIOR DISEÑO FEED -->
            <!-- <section id="categories">
                <ul class="menu-categories">
                    <li><a id="-1" v-on:click="articulosCategoria(-1)">SIGUIENDO</a></li>
                    <li><a style="  text-decoration: underline; " id="-2" v-on:click="articulosCategoria(-2)">PARA TI</a></li>
                    <li v-for="categoria in categorias"><a :id="categoria.id" v-on:click="articulosCategoria(categoria.id)">{{categoria.titulo}}</a></li>
                </ul>
            </section> -->
            <!-- DISEÑO EN PROGRESO -->
            <div class="main-inicio">
    <section id="categories">
        <div class="menu-container">
        <ul v-if="!filtrandoPorTag && !filtrandoPorBusqueda && !filtrandoPorCategoria" class="menu-categories">
            <li><a id="-1" v-on:click="articulosCategoria(-1)" :class="{'active-category': esCategoriaActiva(-1)}">Siguiendo</a></li>
            <li><a id="-2" v-on:click="articulosCategoria(-2)" :class="{'active-category': esCategoriaActiva(-2)}">Para ti</a></li>
            <li><a id="-3" v-on:click="articulosCategoria(-3)" :class="{'active-category': esCategoriaActiva(-3)}">Explorar</a></li>
        </ul>
        <!--  mostrarse el badge cuando se filtra por tag -->
            <div v-if="filtrandoPorTag" class="tag-filter-active">
                <span class="tag-badge" >{{ tagActivo.startsWith('#') ? tagActivo : '#' + tagActivo }} 
                    <button @click="limpiarFiltroTag()" class="tag-close">×</button>
                </span>
                
            </div>
            
        <!--  mostrarse el badge cuando se filtra por categoría -->
            <div v-if="filtrandoPorCategoria" class="tag-filter-active">
                <span class="tag-badge" >{{ categoriaActiva && categoriaActiva.nombre_categoria ? categoriaActiva.nombre_categoria : 'Categoría' }} 
                    <button @click="limpiarFiltroCategoria()" class="tag-close">×</button>
                </span>
            </div>
            
        <!--  mostrarse el badge cuando se filtra por búsqueda general -->
            <div v-if="filtrandoPorBusqueda" class="tag-filter-active">
                <span class="tag-badge" >Búsqueda: "{{ terminoBusqueda }}"
                    <button @click="limpiarBusquedaGeneral()" class="tag-close">×</button>
                </span>
                
            </div>
    </section>
    <div class="content-container">
    <section class="articless">

    <div v-show="mensajeNoSiguePerfiles" class="no-perfiles-mensaje">
    {{ mensajeNoSiguePerfiles }}
    </div>

    <div v-show="mensajeSinArticulos && articulos.length === 0" class="mensaje-info">
    {{ mensajeSinArticulos }}
    </div>
    <!--  fecha edicion cambio  -->
<div v-for="(index,indice) in articulos" :key="index.id" :class="['card-inicio_art-container', { 'pink-card': index.destacado == 1 }]" @click="navegarArticuloConContexto(index)" :data-article-id="index.id" :style="{ backgroundColor: index.color_hex || '#ffffff', height: 'auto', maxHeight: 'max-content', cursor: 'pointer'}">
<blogui-articulo 
    class="resume-article"
    :parent-clickable="true"
    @alerta="alertaPopup" 
    :data-id="index.id" 
    :fecha="index.fecha_publicacion" 
    :fecha-edicion="index.fecha_edicion"
    :titulo="index.titulo"
    :ia="index.ia"
    :autor="index.author.nombre" 
    :contenido="index.contenido"
    :contenido-completo="index.contenidoCompleto" 
    :likes="index.likes" 
    :comentarios="index.comentarios" 
    :reads="index.vistas" 
    :url="'articulo?id='+index.id+ '&edit=false&progreso_lectura=' + index.PROGRESO_LECTURA + (filtrandoPorTag && tagActivo ? '&contexto=tag&tag=' + encodeURIComponent(tagActivo) : (categoria !== -1 && categoria !== -2 && categoria !== -3 && categoria > 0 ? '&contexto=categoria&categoria_id=' + categoria : ''))" 
    :perfil="index.author.id" 
    :liked="index.isLike" 
    :indice="indice" 
    :id="index.id" 
    :usuario-id="index.author.id"
    :save="index.isSave" 
    :editar="0" 
    :tiempo="index.time" 
    :foto-perfil="index.author.imagen"
    :ref-rel="refRel"
    :categoria="index.categoria"
    :biografia-autor="index.author.biografia"
    :seguidores="index.author.seguidores"
    :username="index.author.username"
    :nombre-completo="index.author.nombreCompleto"
    :insignia="index.author.insignia"
    :verificado="index.author.verificado"
    :progreso-lectura="index.PROGRESO_LECTURA || 0"
    :siguiendo="index.SIGUIENDO || false"
    :score="index.SCORE">
  </blogui-articulo>
</div> 

<!-- Botón Cargar Más -->
<div v-if="hayMasArticulos && articulos.length > 0" class="cargar-mas-container" style="text-align: center; margin: 30px 0;">
    <button 
        @click="cargarMasArticulos" 
        :disabled="cargandoMasArticulos"
        class="btn-cargar-mas"
        style="
            background: #F1928D;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
        "
        :style="{
            opacity: cargandoMasArticulos ? '0.7' : '1',
            cursor: cargandoMasArticulos ? 'not-allowed' : 'pointer'
        }"
    >
        <span v-if="!cargandoMasArticulos">
            <i class="fas fa-plus" style="margin-right: 8px;"></i>
            Cargar más artículos
        </span>
        <span v-else>
            <i class="fas fa-spinner fa-spin" style="margin-right: 8px;"></i>
            Cargando...
        </span>
    </button>
</div>

<!-- Mensaje cuando no hay más artículos -->
<div v-if="!hayMasArticulos && articulos.length > 0" class="no-mas-articulos" style="text-align: center; margin: 30px 0; color: #666; font-style: italic;">
    <i class="fas fa-check-circle" style="margin-right: 8px; color: #F1928D;"></i>
    Has visto todos los artículos disponibles
</div>


    <section id="hero-articles" class="font-tinos" v-show="articulosIncompletos.length > 0">
        <h3 class="hero-articles-title">Continuar leyendo</h3>
        <a v-for="article in articulosIncompletos" :key="article.ID_ARTICULO"
        :href="'<?php echo $ref_rel; ?>articulo?id=' + article.ID_ARTICULO + '&edit=false&progreso_lectura=' + article.PROGRESO_LECTURA"
        class="card-historial-link">
            <div class="card-historial" style="height: auto; padding: 10px;">
                <div class="hero-text-content" style="margin-bottom: 0px;">
                    <p class="font-tios">{{ article.TITULO }}</p>
                </div>
                <div class="card-meta" style="padding: 2px 0;">
                    <div class="user-info" style="margin-top: 2px;">
                        <span class="user-label">@{{ article.AUTHOR_USERNAME || 'blogui' }}</span>
                    </div>
                </div>
                <div class="progress-info" style="display: block; padding: 2px 0;">
                    <span class="progress-percentage">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#F1928D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-library" style="margin-right: 4px; vertical-align: middle;">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path><path d="M6 8h2"></path><path d="M6 12h2"></path><path d="M16 8h2"></path><path d="M16 12h2"></path>
                        </svg>
                        {{ Math.round(article.PROGRESO_LECTURA) }}%
                    </span>
                </div>
                <div class="progress-container">
                    <div class="progress-indicator" :style="{ width: article.PROGRESO_LECTURA + '%' }"></div>
                </div>
            </div>
        </a>
    </section>

    <!--Modal de compartir (CON SESIÓN)-->
    <div id="modal-compartir" class="modal" :class="{ 'mostrar': mostrarModalGlobal }" v-show="mostrarModalGlobal">
        <div class="modal-contenido">
            <h2>Compartir en Redes Sociales</h2>
            <div v-if="parseInt(privacidadArticuloActual) === 2" style="background-color: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 12px; margin-bottom: 15px; text-align: left;">
                <p style="margin: 0; font-size: 14px; color: #856404;">
                    <strong>⚠️ Artículo Oculto:</strong> Este es un enlace especial con acceso directo. Cualquier persona con este enlace podrá ver el artículo, incluso si no está registrada.
                </p>
            </div>
            <input type="text" id="input-link" readonly>
            <button class="copy-btn" @click="copiarDesdeModal">Copiar Enlace</button>
        </div>
        <div class="redes-sociales">
            <button @click="compartirRed('whatsapp')" class="btn-red" id="btn-whatsapp">
                <img src="<?php echo $ref_rel; ?>assets/images/icono-whatsapp.png" alt="WhatsApp">
            </button>
            <button @click="compartirRed('facebook')" class="btn-red" id="btn-facebook">
                <img src="<?php echo $ref_rel; ?>assets/images/icono-facebook2.png" alt="Facebook">
            </button>
            <button @click="compartirRed('instaStories')" class="btn-red" id="btn-facebook">
                <img src="<?php echo $ref_rel; ?>assets/images/icono-instagram.png" alt="InstaStories">
            </button>
            <button @click="compartirRed('twitter')" class="btn-red" id="btn-twitter">
                <img src="<?php echo $ref_rel; ?>assets/images/icono-twitterx.png" alt="X (Twitter)">
            </button>
            <button @click="compartirRed('telegram')" class="btn-red" id="btn-telegram">
                <img src="<?php echo $ref_rel; ?>assets/images/icono-telegram.png" alt="Telegram">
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
        </div>
        <button class="close-btn" @click.stop="cerrarModal">&times;</button>
    </div>
</div>

        </section>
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
    </main>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css"/>
<script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>
<?php include_once $ref_rel."articulosVue.php"; ?>
<?php endif ?>
