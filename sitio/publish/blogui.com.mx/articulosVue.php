<style>
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    /* Estilo para el botón de confirmación */
    .swal2-confirm-button-coral {
        background-color: #F1928D !important;
        color: #ffffff !important;
        font-size: 14px;
        padding: 10px 24px;
        border-radius: 5px;
        border: none;
        box-shadow: none !important;
        cursor: pointer;
    }

    .swal2-confirm-button-coral:hover {
        background-color: #e6787a !important;
    }

    /* Estilo para el botón de cancelar */
    .swal2-cancel-button-default {
        background-color: #e0e0e0 !important;
        color: #000 !important;
        border-radius: 5px;
        font-size: 14px;
    }

    /* Estilo general de alertas */
    .swal2-custom-popup {
        animation: fadeInDown 0.5s ease-out !important;
        background-color: #F1928D !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        color: white !important;
    }

    .swal2-custom-icon {
        color: white !important;
    }

    .swal2-custom-title {
        font-size: 16px !important;
        text-align: left;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .swal2-custom-content {
        font-size: 14px !important;
        text-align: left;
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

    .titulo-article {
        min-height: 40px;
        display: flex;
        align-items: flex-start;
    }

    .container-fecha-editar {
        display: flex;
        align-items: baseline !important;
        justify-content: flex-start !important;
    }

    .izqFecha {
        margin-left: auto;
    }

    .content-anclado {
        display: flex !important;
        align-items: center !important;
        position: static !important;
        justify-content: flex-end !important;
    }

    /* Estilos para el modal de likes */
    .likes-modal-container {
        position: relative;
        display: inline-block;
    }

    .likes-modal {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        background-color:white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        z-index: 99999;
        min-width: 180px;
        margin-top: 10px;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease-in-out, visibility 0.2s ease-in-out;
    }

    .likes-modal.show {
        opacity: 1;
        visibility: visible;
    }

    .likes-modal::after {
        content: '';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        border: 8px solid transparent;
        border-bottom-color: white;
    }

    .likes-modal-header {
        color: #333333;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
        text-align: center;
        padding: 0 5px;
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

    .likes-modal-loading {
        text-align: center;
        color: #B9B9B9;
        font-size: 11px;
        padding: 8px;
    }

    .likes-modal-empty {
        text-align: center;
        color: #B9B9B9;
        font-size: 11px;
        padding: 8px;
    }
    .privacy-indicator{

    }

    .privacy-indicator span{
        color: #ffffff !important;
    }

    .privacy-indicator span.privacy-private{
        color: #f1928d !important;
    }

    .privacy-indicator span.privacy-hidden{
        color: #b9b9b9 !important;
    }

    .pink-card .privacy-indicator span{
        border-color: #ffffff !important;
    }

    .pink-card .privacy-indicator span.privacy-public{
        color: #ffffff !important;
        background: #f1928d !important;
    }

    .pink-card .privacy-indicator span.privacy-private{
        color: #ffffff !important;
        background: rgba(255,255,255,0.15) !important;
    }

    .pink-card .privacy-indicator span.privacy-hidden{
        color: #ffffff !important;
        background: rgba(255,255,255,0.1) !important;
    }

    /* Añadir estilo para que el ícono de like tenga cursor pointer */
    .like-icon {
        cursor: pointer;
    }
    /* Modal para mostrar todos los usuarios que dieron like */
    .likes-full-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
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

    .iconos-responsive .lucide-upload *{
        color: #b9b9b9 !important;
        fill: none !important;
        stroke: #b9b9b9!important
    }

    .iconos-responsive:hover .lucide-upload *{
        color: #f1928d !important;
        fill: none !important;
        stroke: #f1928d !important;
    }

    .pink-card .footer-article .iconos-responsive:hover .lucide-upload *{
        color: #ffffff !important;
        fill: none !important;
        stroke: #ffffff !important;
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

    /* .likes-full-user-item:hover {
        background-color: #f8f9fa;
    } */

    /* .likes-full-user-item:last-child {
        border-bottom: none;
    } */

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

    .likes-full-modal-loading {
        text-align: center;
        padding: 40px 20px;
        color: #666;
        font-size: 14px;
    }

    .likes-full-modal-empty {
        text-align: center;
        padding: 40px 20px;
        color: #666;
        font-size: 14px;
    }

    .heart-icon {
        color: #f1928d;
        font-size: 18px;
    }

    .likes-modal.modal-below {
        top: 100%;
        bottom: auto;
        margin-top: 10px;
        margin-bottom: 0;
        z-index: 10000;
    }

    .likes-modal.modal-below::after {
        top: -8px;
        bottom: auto;
        border-top-color: transparent;
        border-bottom-color: white;
    }

    /* Modal de quienes le dieron lik este posicionado arriba*/
    .likes-modal.modal-above {
        bottom: 100%;
        top: auto;
        margin-bottom: 10px;
        margin-top: 0;
    }

    .likes-modal.modal-above::after {
        top: 100%;
        bottom: auto;
        border-top-color: white;
        border-bottom-color: transparent;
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
        min-width: auto;
        height: auto;
    }

    /* Efecto hover para botón seguir */
    .likes-full-user-follow-btn:hover {
        background: #ea806e;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(234, 128, 110, 0.3);
    }

    /* Estilo para botón "Dejar de seguir" */
    .likes-full-user-follow-btn.following {
        background: #ea806e;
        color: white;
        border: none;
        border-radius: 20px;
        padding: 6px 16px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Efecto hover para botón "Dejar de seguir" */
    .likes-full-user-follow-btn.following:hover {
        background: #d6726b;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(234, 128, 110, 0.4);
    }

    /* Estados activos */
    .likes-full-user-follow-btn:active {
        transform: translateY(0);
        box-shadow: 0 1px 4px rgba(234, 128, 110, 0.2);
    }

    /* Estados deshabilitados */
    .likes-full-user-follow-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    /* Iconos SVG dentro de los botones */
    .likes-full-user-follow-btn svg {
        fill: #ea806e;
        transition: fill 0.3s ease;
        width: 10px !important;
        height: 10px !important;
    }

    .likes-full-user-follow-btn:hover svg {
        fill: white;
    }

    .likes-full-user-follow-btn.following svg {
        fill: white;
    }

    /* Responsive para móviles */
    @media (max-width: 480px) {
        .likes-full-user-follow-btn,
        .likes-full-user-follow-btn.following {
            padding: 5px 12px;
            font-size: 11px;
            gap: 3px;
        }
        
        .likes-full-user-follow-btn svg {
            width: 8px;
            height: 8px;
        }
    }

    .likes-full-user-follow-btn::selection {
        background: transparent;
    }

    .author-name .insignia-verificado {
        margin-left: 4px;
        min-width: 20px;
    }
    
    .etiqueta-no-verificado {
        background-color: white;
        color: #000000 !important;
        border: 1px solid #F1928D;
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 10px !important;
        font-weight: 500;
        margin-left: 4px;
        vertical-align: middle;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .dark .etiqueta-no-verificado {
        background-color: #3d3838;

    }
    
    .fecha-article p {
        font-size: 13px;
        line-height: 1.4;
        white-space: nowrap;
        gap: 6px;
        margin: 0;
    }

    .fecha-edicion {
        font-style: italic;
        margin: 0;
        display: flex;
    }

    .fecha-edicion p {
        font-size: 9px;
        color: gray;
    }

    .author-name {
        display: inline-flex;
        align-items: baseline;
        max-width: 100%;
        gap: 4px;
    }
    .verified-icon-author{
        width: 10px;
        height: 10px;
        display: inline-block;
        vertical-align: middle;
        flex: 0 0 auto;
    }
    /* Override tamaños heredados de .author-article img */
    .author-info img.verified-icon-author{
        width: 10px !important;
        height: 10px !important;
        min-width: 10px !important;
        min-height: 10px !important;
        max-width: 10px !important;
        max-height: 10px !important;
        margin: 0 !important;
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
        transition: opacity 0.3s ease-in-out, visibility 0.3s ease-in-out;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
    }

    .modal.mostrar {
        opacity: 1;
        visibility: visible;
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

    @media screen and (max-width: 768px) {
        .texto-compartir{
            display: none; /* oculta en móvil */
        }
    }

    @media screen and (max-width: 600px) {
        .fecha-article {
            flex-direction: column; /* Apila verticalmente */
            gap: 1px;              /* Reduce el espacio entre fechas */
        }
        .fecha-article p {
            font-size: 11px;
            white-space: normal; 
        }

        .fecha-edicion {
            padding-left: 0;
        }

        .fecha-edicion p {
            font-size: 8px;
        }

        .author-text {
            flex: 1 1 auto;                /* Toma todo el espacio disponible */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            min-width: 0;                  /* IMPORTANTE: permite que se trunque */
        }

        .insignia-verificado {
            flex: 0 0 auto;                /* No se reduce nunca */
            margin-left: 4px;
        }
        .palabra-seguidor {
            display: none; /* oculta en móvil */
        }
        #palabra-min {
            display: none; /* oculta en móvil */
        }
    }

    .active svg, .active path{
        fill: #f1928d !important;
        stroke: #f1928d !important;
    }

    .active:hover svg, .active:hover path{
        fill: #f1928d !important;
        stroke: #333333 !important;
    }

    .dark .active:hover svg, .dark .active:hover path{
        fill: #f1928d !important;
        stroke: #ffffff !important;
    }

    .pink-card{
        background-color: #E2988F !important;
    }

    .pink-card .insignia-verificado circle {
        fill: #ffffff !important;
    }

    .pink-card .insignia-verificado text {
        fill: #F2928E !important;
    }

    .pink-card .fecha-edicion p{
        color: #333333 !important;
    }

    /* Estilos para tarjetas rosadas (ID_COLOR = 1) */
    .pink-card::before,
    .pink-card ::before,
    .pink-card .division-article{
        background: #ffffff !important;
    }

    /* Iconos SVG en tarjetas rosadas */
    .pink-card .footer-article svg path,
    .pink-card .footer-article svg,
    .pink-card .footer-article svg *{
        overflow: visible !important;
        fill: none !important;
        stroke: #333333 !important;
    }

    /* Iconos hover en tarjetas rosadas */

    .pink-card .footer-article .iconos-responsive:hover,
    .pink-card .footer-article .iconos-responsive:hover svg,
    .pink-card .footer-article .iconos-responsive:hover path,
    .pink-card .footer-article .iconos-responsive:hover svg * {
        color: white !important;
        fill: white !important;
        stroke: white !important;
    }


    /* Iconos activos en tarjetas rosadas */
    .pink-card .footer-article .active svg,
    .pink-card .footer-article .active path {
        fill: white !important;
        stroke: white !important;
    }

    .pink-card .footer-article .active:hover svg,
    .pink-card .footer-article .active:hover path {
        fill: white !important;
        stroke: #333333 !important;
    }

    /*Icono de fijar y archivar en tarjetas rosadas */
    .pink-card .anclado-link svg *,
    .pink-card .no-anclado-link svg *{
        fill: #333333 !important;
        stroke: #333333 !important;
    }

    .pink-card .anclado-link:hover svg *,
    .pink-card .no-anclado-link:hover svg *{
        fill: white !important;
    }

    .pink-card .archivar-link svg *{
        fill: none !important;
        stroke: #333333 !important;
    }

    .pink-card .archivar-link:hover svg *{
        fill: none !important;
        stroke: white !important;
    }

    /* Categoria de tarjetas rosadas */
    .pink-card .categoria-badge{
        background-color: #E2988F !important;
        border-color: white !important;
        color: #000000 !important;
    }

    .pink-card .categoria-badge:hover{
        color: #ffffff !important;
    }

    .pink-card .categoria-badge:hover span{
        color: #ffffff !important;
    }

    .pink-card .likes-full-modal-title svg,
    .pink-card .likes-full-modal-title svg path{
        fill: #f1928d !important;
        stroke: none !important;
    }

    .pink-card .follower-tag{
        border-color: white !important;
    }


    .pink-card .icon-perfil{
        fill: #000000 !important;
        stroke: #000000 !important;
    }

    .dark .pink-card .categoria-badge:hover{
        color: #ffffff !important;
    }

    .dark .pink-card .categoria-badge:hover span{
        color: #ffffff !important;
    }

    .dark .pink-card{
        background-color: #E2988F !important;
    }
    
    .dark .pink-card .follower-tag{
        border-color: white !important;
    }

    .dark .pink-card .article-content-preview, .dark .pink-card .body-article p, .dark .pink-card .titulo-article h5, .dark .pink-card .fecha-article p,
    .dark .pink-card .author-article a, .dark .pink-card .categoria-badge span, .dark .pink-card .author-article span{
        color: #000000 !important;
    }

    .dark .pink-card .author-biography p, .dark .pink-card .fecha-edicion p{
        color: #333333 !important;
    }

    .dark .pink-card .icon-perfil{
        fill: #000000 !important;
        stroke: #000000 !important;
    }

    .dark .pink-card .social-icons span{
        color: #000000 !important;
    }

    .dark .pink-card .etiqueta-no-verificado{
        background-color: #ffffff !important;
    }

    .icon-perfil{
        fill: #000000 !important;
        stroke: #000000 !important;
    }

    .dark .icon-perfil{
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }



    @media (max-width: 480px) {
        .footer-article {
            padding: 0 4px !important;
        }

        .social-icons {
            gap: 2px !important;
        }

        .social-icons a {
            gap: 0px !important;
        }

        .share-icon {
            gap: 2px !important;
        }

        .share-icon .social-icons {
            gap: 2px !important;
        }

        /* Mantener tamaño de iconos en 16x16 */
        .footer-article svg {
            width: 16px !important;
            height: 16px !important;
        }

        .footer-article span {
            font-size: 11px !important;
        }

        /* ESTILOS CUANDO APARECE EL PROGRESO DE LECTURA (7 iconos) */
        .social-icons:has(a[alt="Reading Progress"]) {
            gap: 5px !important;
        }

        .social-icons:has(a[alt="Reading Progress"]) a {
            margin-right: 1px !important;
            gap: 1px !important;
            flex: 0 1 auto !important;
        }

        .social-icons:has(a[alt="Reading Progress"]) a span{
            margin-left: 1px;
        }

        .footer-article:has(.social-icons a[alt="Reading Progress"]) .bookmark-icon {
            margin-right: 1px !important;
        }

        .footer-article:has(.social-icons a[alt="Reading Progress"]) .share-icon {
            gap: 5px !important;
        }

        .footer-article:has(.social-icons a[alt="Reading Progress"]) {
            gap: 5px !important;
        }
    }

</style>
<template id="blogui-articulo">
    <div @click="handleClick" style="cursor: pointer;">
        <article class="resume-article" style="padding-top: -20px;">
            <div class="categoria-article posicion-default" style="display: flex; align-items: center;">
                <a v-if="editar == 1" @click.stop :href="`<?php echo $ref_rel ?>articulo?id=${id}&edit=true`" class="round edit" style="background-color: white; text-decoration: none; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                    <span class="icon-button" style="display: flex; align-items: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="#e2988f" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-edit">
                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path><path d="m15 5 4 4"></path>
                        </svg>
                    </span>
                </a>
                <div style="display: flex; align-items: center; margin-left: auto;">
                    <span class="content-anclado">
                        <span v-if="totalArticulos>=3">
                                        <!-- SI ESTÁ ANCLADO -->
                            <span class="anclado" style="margin-left: auto;" v-if="ancladoComputed && status > 0">
                                <span alt="Desanclar blogui" @click.stop.prevent="quitarAnclado()" class="anclado-link">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="#8c8a8a" stroke="#8c8a8a" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-pin">
                                        <path d="M12 17v5"></path><path d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z"></path>
                                    </svg>
                                </span>
                            </span>
                                        <!-- SI NO ESTÁ ANCLADO -->
                            <span class="content-anclado" v-else-if="status > 0">
                                <span alt="Anclar blogui" @click.stop.prevent="anclar()" class="no-anclado-link">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="#8c8a8a" stroke="#8c8a8a" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-pin">
                                        <path d="M12 17v5"></path><path d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V7a1 1 0 0 1 1-1 2 2 0 0 0 0-4H8a2 2 0 0 0 0 4 1 1 0 0 1 1 1z"></path>
                                    </svg>
                                </span>
                            </span>
                        </span>
                        <!-- Botón de archivar artículo -->
                            <span class="archivar">
                                <a alt="Archivar blogui" @click="confirmarArchivado($event)" class="archivar-link">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="#8c8a8a" stroke="#8c8a8a" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-trash">
                                        <path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line>
                                    </svg>
                                </a>
                            </span>
                    </span>
                    <!-- <span class="categoria-badge" v-if="ia == 1">
                        <span style="font-size: 11px;">IA</span>
                    </span> -->
                    <span class="categoria-badge" @click.prevent.stop="clickCategoria" :title="categoria && categoria.nombre_categoria ? categoria.nombre_categoria : ''" style="cursor: pointer;">
                        <span style="font-size: 11px;">{{categoria && categoria.nombre_categoria ? categoria.nombre_categoria : 'Sin categoría'}}</span>
                    </span>
                </div>
            </div>

            <div class="content-article">
                <div class="head-article">
                    <!-- contenedor fecha y boton -->
                    <div class="container-fecha-editar" style="display: flex; align-items: center; position: relative;">

                        <!-- Bloque de la fecha -->
                        <div class="fecha-article">
                            <p v-if='status == -1'>Programado para {{fecha}}</p>
                            <p v-else-if='status == 0'>Borrador editado el {{fecha}}</p>
                            <p v-else>{{fecha}}</p>
                            <div class="fecha-edicion" v-if="status != 0 && fechaEdicion">
                                <p> &nbsp;&nbsp;&nbsp;{{ fechaEd }}</p>  <!-- fecha edicion cambio -->
                            </div>
                        </div>
                        <div class="izqFecha">
                            
                        </div>

                    </div>
                    <div class="titulo-article">
                        <a class="link" :href="url">
                            <h5 class="font-tinos">{{titulo}}</h5>
                        </a>
                        <!-- Score del algoritmo de recomendaciones -->
                        <span v-if="score !== undefined" class="score-badge" style="display: inline-block; background: linear-gradient(45deg, #F1928D, #F2928E); color: white; font-size: 10px; padding: 2px 6px; border-radius: 8px; margin-left: 8px; font-weight: 500; vertical-align: middle;">
                            {{ (score * 100).toFixed(0) }}
                        </span>
                    </div>

                <div class="body-article">
                    <p>{{contenido}}</p>
                </div>
                <div class="article-content-preview" v-if="contenidoCompleto">
                    {{contenidoCompleto}}
                </div>

                    <div class="credits-article">
                        <div class="author-article" style="display: flex; align-items: center; margin-top: 10px;">
                            <img :src="fotoPerfil || './assets/images/perfil_cuadrado.svg'"
                                alt="Imagen del perfil del autor" class="imagen_perfil_header">

                            <div class="author-info" style="display: flex; flex-direction: column; margin-left: 8px;">
                                <!-- Nombre completo -->
                                <a class="author-name"  @click.stop
                                    style="font-size: 14px; font-weight: 500; line-height: 1; margin-bottom: 2px; color: white; text-decoration: none; cursor: pointer;"
                                    :href="perfilUrl">
                                    {{ nombreCompleto || autorNombre || autor }}
                                    <img v-if="verificado" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" class="verified-icon-author" style="width: 16px; height: 16px; vertical-align: middle; margin-left: 4px;">
                                </a>

                                <!-- Username, separador y seguidores -->
                                <div style="display: flex; align-items: center;">
                                    <span style="margin-right: 2px; font-size: 11px;">@</span>
                                <a  @click.stop style="font-size: 11px; text-decoration: none; color: white; font-style: italic; margin-right: 5px;"
                                    :href="perfilUrl">
                                    {{ (username || autorUsername || autor).length > 18 
                                    ? (username || autorUsername || autor).substring(0, 15) + '...' 
                                    : (username || autorUsername || autor) }}
                                </a>
                                    <span style="margin: 0 3px; font-size: 10.82px;">·</span>
                                    <svg class="icon-perfil lucide lucide-profile" xmlns="http://www.w3.org/2000/svg" width="12" height="12"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" style="margin-right: 3px;">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    <span class="follower-count" style="font-size: 12px; color: white;">
                                        {{ formatearSeguidores(seguidores) }}
                                        <span class="palabra-seguidor"style="font-size: 12px; color: white;">
                                        {{ seguidores === 1 ? 'seguidor' :'seguidores' }}
                                    </span> 
                                    </span>
                                    
                                    <!-- Etiqueta de "Siguiendo" -->
                                    <span v-if="siguiendo" class="follower-tag" style="margin-left: 8px; font-size: 10px; color: #F1928D; font-weight: 500; background-color: rgba(241, 146, 141, 0.1); padding: 2px 6px; border-radius: 10px; border: 1px solid rgba(241, 146, 141, 0.3);">
                                        Siguiendo
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sección de biografía del autor -->
                    <div class="author-biography" v-if="biografiaAutor" style="margin-top: 20px; margin-bottom: 10px;">
                        <p> 
                            <span v-if="biografiaAutor !== '\u200B'" style="font-size: 12px; font-style: italic; margin: 0; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; max-height: 36px; position: relative; padding-left: 8px; padding-right: 8px;">"{{ biografiaAutor }}"</span>
                            <span v-else style="font-size: 12px; font-style: italic; margin: 0; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; max-height: 36px; position: relative; padding-left: 8px; padding-right: 8px;">{{ biografiaAutor }}</span>
                        </p>
                    </div>
                </div>

                <div class="footer-section" style="margin-top: auto !important;">
                    <div class="division-article"></div>
                    <div class="footer-article">
                        <div class="social-icons">
                            <a href="#" alt="Reading Time">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-time">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                <span style="font-size: 12px; color: white;">{{tiempo === 0?1:tiempo}}
                                    <span id="palabra-min" style="font-size: 12px; color: white;">min</span>
                                </span>
                            </a>

                            <!-- Views with eye icon -->
                            <a href="#" alt="Views">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-view">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <span style="font-size: 12px; color: white;">{{reads}}</span>
                            </a>

                            <!-- Like icon with modal -->
                            <div class="likes-modal-container" >
                                <a @click.stop="likedComputed?quitarLike(indice,id):darLike(indice,id)"
                                    :class="['like-icon', 'heart-icon', likedComputed ? 'liked active' : '']" alt="Like Icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-heart">
                                        <path class="iconos-responsive" :id="'like'+indice"
                                            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                    </svg>
                                    <span @click.stop="openFullLikesModal" @mouseenter="showLikesModal" @mouseleave="hideLikesModal" :style="'font-size: 12px; cursor: pointer;' + (likesComputed > 0 ? 'text-decoration: underline !important; font-weight: bold !important;' : '')"> 
                                        {{likesComputed}}
                                    </span>
                                </a>

                            <!-- Modal pequeño en hover (el que ya existe)
                            <div :class="['likes-modal', { 'show': showModalLikes, 'modal-below': modalPosition === 'below', 'modal-above': modalPosition === 'above' }]">
                                <div class="likes-modal-header">
                                    Le gustó a {{ likesComputed }} {{ likesComputed === 1 ? 'persona' : 'personas' }}
                                </div>
                                
                                <div v-if="loadingLikesUsers" class="likes-modal-loading">
                                    Cargando...
                                </div>
                                
                                <div v-else-if="!likesUsers || likesUsers.length === 0" class="likes-modal-empty">
                                    No se encontraron usuarios
                                </div>
                                
                                <div v-else>                                    
                                    <div v-for="user in likesUsers" :key="user.id" class="likes-user-item">
                                        <img :src="user.avatar" :alt="user.nombre" class="likes-user-avatar">
                                        <div class="likes-user-info">
                                            <div class="likes-user-name">{{ user.nombre }}</div>
                                            <div class="likes-user-username">@{{ user.username }}</div>
                                        </div>
                                    </div>
                                    <div v-if="likesComputed > 5" 
                                        style="font-family: var(--font-primary); font-size: 11px; color: #666666; margin-top: 8px;">
                                        y {{ likesComputed - 5 }} {{ (likesComputed - 5) === 1 ? 'persona' : 'personas' }} más...
                                    </div>
                                </div>
                            </div> -->
                            </div>

                            <!-- Modal completo para mostrar todos los likes -->
                            <div :class="['likes-full-modal-overlay', { 'show': showFullLikesModal }]" @click="closeFullLikesModal">
                            <div class="likes-full-modal" @click.stop>
                                <div class="likes-full-modal-header">
                                    <h3 class="likes-full-modal-title">
                                        Todas
                                       <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                            viewBox="0 0 24 24" stroke="#f1928d" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" class="lucide lucide-heart">
                                            <path fill="#f1928d"
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                        </svg>
                                        {{ totalLikesCount }}
                                    </h3>
                                    <button class="likes-full-modal-close" @click="closeFullLikesModal">&times;</button>
                                </div>
                                
                                <div class="likes-full-modal-body">
                                    <div v-if="loadingAllLikesUsers" class="likes-full-modal-loading">
                                        Cargando...
                                    </div>
                                    
                                    <div v-else-if="!allLikesUsers || allLikesUsers.length === 0" class="likes-full-modal-empty">
                                        No se encontraron usuarios
                                    </div>
                                    
                                    <div v-else>
                                        <div v-for="user in allLikesUsers" :key="user.id" class="likes-full-user-item" @click="goToUserProfile(user.id)">
                                            <img :src="user.avatar" :alt="user.nombre" class="likes-full-user-avatar">
                                            <div class="likes-full-user-info">
                                                <div class="likes-full-user-name">{{ user.nombre }}</div>
                                                <div class="likes-full-user-username">@{{ user.username }}</div>
                                            </div>                                            

                                            <!-- Mostrar botón solo si no es el usuario actual y no está bloqueado -->
                                            <button 
                                                v-if="!user.esUsuarioActual && !user.BLOQUEADO" 
                                                :class="['likes-full-user-follow-btn', { 'following': user.seguido }]"
                                                @click.stop="user.seguido ? unFollowUser(user.id, user.nombre) : followUser(user.id, user.nombre)"
                                            >
                                                <!-- Icono para seguir (cruz/plus) -->
                                                <svg v-if="!user.seguido" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24">
                                                    <rect x="10" y="4" width="4" height="16" />
                                                    <rect x="4" y="10" width="16" height="4" />
                                                </svg>
                                                
                                                <!-- Icono para dejar de seguir (línea/minus) -->
                                                <svg v-else xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24">
                                                    <rect x="4" y="10" width="16" height="4" />
                                                </svg>
                                                
                                                {{ user.seguido ? 'Dejar de seguir' : 'Seguir' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>

                            <!-- Comment icon -->
                            <a alt="Comment Icon" @click.stop="openComents()" class="iconos-responsive comment-icon" 
                                :href="`<?php echo $ref_rel?>articulo?id=${id}&edit=false`">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-comment">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                </svg>
                                <span style="font-size: 12px; color: white;">{{comentarios}}</span>
                            </a>
                            
                            <!-- Privacy Indicator -->
                            <div class="privacy-indicator" v-if="editar === 1 && privacidad !== undefined" style="display: flex; align-items: center; margin-right: 15px;">
                                <span :class="privacidadClase" :style="privacidadEstilos">
                                    {{ privacidadTexto }}
                                </span>
                            </div>
                            
                            <!-- Progress indicator -->
                            <a v-if="progresoLectura > 0" href="#" alt="Reading Progress" style="display: flex; align-items: center; text-decoration: none; margin-right: 15px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="#F1928D" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-library">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path><path d="M6 8h2"></path><path d="M6 12h2"></path><path d="M16 8h2"></path><path d="M16 12h2"></path>
                                </svg>
                                <span style="font-size: 12px; color: #F1928D; font-weight: 500;">{{Math.round(progresoLectura)}}%</span>
                            </a>
                        </div>

    <!-- <div class="right-actions" style="display: flex; align-items: center; gap: 15px;">

                        <div class="save-icon">
                            <a alt="Save Icon" @click.stop="saveComputed ? quitarGuardado() : guardarBlogui()"
                                :class="{'saved': saveComputed}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="14"
                                    :fill="saveComputed?'#f1928d':'#B9B9B9'">
                                    <use href="#save"></use> -->

                        <div class="share-icon">
                            <div class="social-icons">
                                <a alt="Save Icon" @click.stop="saveComputed ? quitarGuardado() : guardarBlogui()"
                                    :class="['bookmark-icon', {'saved active': saveComputed}]">
                                    <svg class="iconos-responsive" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-bookmark">
                                        <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                                    </svg>
                                </a>
                            </div>
                            <a class="iconos-responsive share-icon" href="#" @click.stop="abrirModal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-upload">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17,8 12,3 7,8"></polyline><line x1="12" x2="12" y1="3" y2="15"></line>
                                </svg>
                            </a>
                        </div>
                        <!--  para compartir -->
                          <!-- <div class="share-icon">
                            <a class="icon" href="#" @click.stop="abrirModal" alt="Share Icon">
                                <svg width="18" height="18" fill="#B9B9B9">
                                    <use href="#share"></use>
                                </svg>
                            </a>
                        </div> -->
                    </div>
                </div>
                    <div v-if='status < 0' style="display: flex; flex-direction:row; justify-content: center; align-items: center; gap:5px;">

                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_1063_1274)">
                                <path d="M5.00002 1.63039C4.88045 1.63039 4.78262 1.53257 4.78262 1.413V1.30431C4.78262 1.18474 4.88045 1.08691 5.00002 1.08691C5.11958 1.08691 5.21741 1.18474 5.21741 1.30431V1.413C5.21741 1.53257 5.11958 1.63039 5.00002 1.63039Z" fill="black" />
                                <path d="M5.00002 8.36963C5.11958 8.36963 5.21741 8.46745 5.21741 8.58702V8.69572C5.21741 8.81528 5.11958 8.91311 5.00002 8.91311C4.88045 8.91311 4.78262 8.81528 4.78262 8.69572V8.58702C4.78262 8.46745 4.88045 8.36963 5.00002 8.36963Z" fill="black" />
                                <path d="M8.58694 4.78271H8.69563C8.8152 4.78271 8.91302 4.88054 8.91302 5.00011C8.91302 5.11967 8.8152 5.2175 8.69563 5.2175H8.58694C8.46737 5.2175 8.36955 5.11967 8.36955 5.00011C8.36955 4.88054 8.46737 4.78271 8.58694 4.78271Z" fill="black" />
                                <path d="M1.30435 4.78271H1.41304C1.53261 4.78271 1.63043 4.88054 1.63043 5.00011C1.63043 5.11967 1.53261 5.2175 1.41304 5.2175H1.30435C1.18478 5.2175 1.08695 5.11967 1.08695 5.00011C1.08695 4.88054 1.18478 4.78271 1.30435 4.78271Z" fill="black" />
                                <path d="M7.45655 2.23905C7.5435 2.15209 7.67394 2.15209 7.76089 2.23905C7.84785 2.326 7.84785 2.45644 7.76089 2.54339L7.68481 2.61948C7.64133 2.66296 7.58698 2.6847 7.53263 2.6847C7.47828 2.6847 7.42394 2.66296 7.38046 2.61948C7.2935 2.53252 7.2935 2.40209 7.38046 2.31513L7.45655 2.23905Z" fill="black" />
                                <path d="M7.68481 7.38065L7.76089 7.45673C7.84785 7.54369 7.84785 7.67413 7.76089 7.76108C7.71742 7.80456 7.66307 7.8263 7.60872 7.8263C7.55437 7.8263 7.50002 7.80456 7.45655 7.76108L7.38046 7.68499C7.2935 7.59804 7.2935 7.4676 7.38046 7.38065C7.46742 7.29369 7.59785 7.29369 7.68481 7.38065Z" fill="black" />
                                <path d="M2.54345 2.23905L2.61954 2.31513C2.70649 2.40209 2.70649 2.53252 2.61954 2.61948C2.57606 2.66296 2.52171 2.6847 2.46736 2.6847C2.41301 2.6847 2.35867 2.66296 2.31519 2.61948L2.2391 2.54339C2.15214 2.45644 2.15214 2.326 2.2391 2.23905C2.32606 2.15209 2.45649 2.15209 2.54345 2.23905Z" fill="black" />
                                <path d="M4.78262 4.91294V2.93468C4.78262 2.81511 4.88045 2.71729 5.00002 2.71729C5.11958 2.71729 5.21741 2.81511 5.21741 2.93468V4.99989C5.21741 5.05424 5.19567 5.10859 5.15219 5.15207L2.77176 7.5325C2.72828 7.57598 2.67393 7.59772 2.61958 7.59772C2.56523 7.59772 2.51089 7.57598 2.46741 7.5325C2.38045 7.44555 2.38045 7.31511 2.46741 7.22815L4.78262 4.91294Z" fill="black" />
                                <path d="M5 0C7.76087 0 10 2.23913 10 5C10 7.76087 7.76087 10 5 10C2.23913 10 0 7.76087 0 5C0 2.23913 2.23913 0 5 0ZM5 9.56522C7.52174 9.56522 9.56522 7.52174 9.56522 5C9.56522 2.47826 7.52174 0.434783 5 0.434783C2.47826 0.434783 0.434783 2.47826 0.434783 5C0.434783 7.52174 2.47826 9.56522 5 9.56522Z" fill="black" />
                            </g>
                            <defs>
                                <clipPath id="clip0_1063_1274">
                                    <rect width="10" height="10" fill="white" transform="matrix(-1 0 0 1 10 0)" />
                                </clipPath>
                            </defs>
                        </svg>

                        <span class="programadoPara" style=" font-size: 10px; color: #b9b9b9; ">Programado para el {{fecha}}</span>
                    </div>
                </div>
            </div>
        </article>
        <!--<blogui-comment 
                v-if="showComent"
                :key="id"
                class="blogui-comentario blogui-scroll fadeRightIn"
                :ref_rel="'<?php echo $ref_rel; ?>' "
                :blogui="id"
                :usuario="user"
                :show-header="true" />-->
    </div>
</template>
<?php /*require_once $ref_rel . "comments.php" */?>

<script>
    let BloguiArticle = Vue.component('blogui-articulo', {
        props: [
            'fecha',
            'fechaEdicion', /*fecha edicion cambio*/
            'url',
            'titulo',
            'ia',
            'perfil',
            'autor',
            'contenido',
            'comentarios',
            'likes',
            'reads',
            'liked',
            'indice',
            'id',
            'status',
            'save',
            'editar',
            'tiempo',
            'anclado',
            'fotoPerfil',
            'totalArticulos',
            'categoria',
            'contenidoCompleto',
            'biografiaAutor',
            'seguidores',
            'refRel',
            'username', 
            'nombreCompleto',
            'usuarioId',
            'insignia',
            'verificado',
            'parentClickable',
            'progresoLectura',
            'siguiendo',
            'score',
            'privacidad',
            'urlToken'
        ],

        data: function() {
            return {
                idUsuario: -1,
                bloguiUser: null,
                showComent: false,
                user: "",
                showModalLikes: false,
                likesUsers: [],
                loadingLikesUsers: false,
                hoverTimeout: null,
                showFullLikesModal: false,
                allLikesUsers: [],
                loadingAllLikesUsers: false,
                totalLikesCount: 0,
                modalPosition: 'below',
                isMobile: window.innerWidth <= 1023 ? 1 : 0,
                guardado: this.save || 0,
                showShareModal: false,
                shareUrl: '',
                localLiked: this.liked,
                localLikes: this.likes,
                localAnclado: this.anclado
            }
        },
        template: '#blogui-articulo',
        computed: {
            /**Fecha edicion cambio */
            fechaEd() {
                return this.fechaEdicion || '';
            },
            autorNombre() {
                return this.nombreCompleto || (this.autor && this.autor.nombreCompleto) || this.autor;
            },
            autorUsername() {
                return this.username || (this.autor && this.autor.username) || this.autor;
            },
            likedComputed: {
                get() {
                    return this.localLiked;
                },
                set(value) {
                    this.localLiked = value;
                    this.$emit('update:liked', value);
                }
            },
            likesComputed: {
                get() {
                    return this.localLikes;
                },
                set(value) {
                    this.localLikes = value;
                    this.$emit('update:likes', value);
                }
            },
            saveComputed: {
                get() {
                return this.guardado === 1;
                },
                set(value) {
                this.guardado = value ? 1 : 0;
                }
            },
            ancladoComputed: {
                get() {
                    return this.localAnclado;
                },
                set(value) {
                    this.localAnclado = value;
                    this.$emit('update:anclado', value);
                }
            },
             nombreCategoria() {
                return this.categoria && this.categoria.nombre ? this.categoria.nombre : 'Sin categoría';
            },
            userIdParaPerfil() {
                return this.usuarioId || this.id;
            },
            perfilUrl() {
                // Comparar IDs y decidir la URL
                if (this.bloguiUser && this.usuarioId &&
                    this.bloguiUser.ID == this.usuarioId) {
                    return `<?php echo $ref_rel ?>mis-articulos`;
                }
                return `<?php echo $ref_rel ?>perfil?id=${this.usuarioId}`;
            },
            privacidadTexto() {
                const priv = parseInt(this.privacidad) || 0;
                if (priv === 0) return 'Público';
                if (priv === 1) return 'Privado';
                if (priv === 2) return 'Oculto';
                return 'Público';
            },
            privacidadColor() {
                const priv = parseInt(this.privacidad) || 0;
                if (priv === 0) return '#f1928d';
                if (priv === 1) return '#f1928d';
                if (priv === 2) return '#b9b9b9';
                return '#22c55e';
            },
            privacidadEstilos() {
                const priv = parseInt(this.privacidad) || 0;
                const baseStyle = {
                    fontSize: '11px',
                    fontWeight: 600,
                    padding: '3px 8px',
                    borderRadius: '10px',
                    border: '1px solid transparent',
                    display: 'inline-flex',
                    alignItems: 'center',
                    color: '#ffffff',
                    background: '#f1928d'
                };

                if (priv === 0) {
                    return {
                        ...baseStyle,
                        color: '#ffffff',
                        background: '#f1928d',
                        border: '1px solid #f1928d'
                    };
                }

                if (priv === 1) {
                    return {
                        ...baseStyle,
                        color: '#f1928d',
                        background: 'transparent',
                        border: '1px solid #f1928d'
                    };
                }

                if (priv === 2) {
                    return {
                        ...baseStyle,
                        color: '#6b7280',
                        background: '#6b728022',
                        border: '1px solid #6b7280'
                    };
                }

                return baseStyle;
            },
            privacidadClase() {
                const priv = parseInt(this.privacidad) || 0;
                if (priv === 0) return 'privacy-public';
                if (priv === 1) return 'privacy-private';
                if (priv === 2) return 'privacy-hidden';
                return 'privacy-public';
            }
        },
        mounted() {
            this.getUsuario();
            this.GetUsuarioLogueado();
            this.verificarLike(this.id);
            this.verificarGuardadoEstado();

            if (this.usuarioId) {
               this.cargarDatosAutor(this.usuarioId);
            }

            this.$root.$on('close-comentarios', this.closeComents);
            this.$root.$on('like-updated', this.updateLikeStatus);
            this.$root.$on('cerrar-todos-modales', this.cerrarModal);
            window.addEventListener("resize", this.checkIsMobile);
        },
        
        watch: {
            liked: {
                handler(newVal) {
                    this.localLiked = newVal;
                },
                immediate: true
            },
            likes: {
                handler(newVal) {
                    this.localLikes = newVal;
                },
                immediate: true
            },
            anclado: {
                handler(newVal) {
                    this.localAnclado = newVal;
                },
                immediate: true
            }
        },
        
        beforeDestroy() {
            this.$root.$off('close-comentarios', this.closeComents);
            this.$root.$off('like-updated', this.updateLikeStatus);
            this.$root.$off('cerrar-todos-modales', this.cerrarModal);
            window.removeEventListener("resize", this.checkIsMobile);

            if (this.hoverTimeout) {
                clearTimeout(this.hoverTimeout);
            }

            if (this.showFullLikesModal) {
                this.showFullLikesModal = false;
            }
        },

        methods: {
            async obtenerUrlBaseSitio() {
                try {
                    const response = await axios.get(`${global_apiserver}/public/blogui/config/sitio_blogui/`);
                    if (response.data.response === 'success') {
                        return response.data.data.sitio_url;
                    } else {
                        console.warn('No se pudo obtener la URL base del sitio, usando fallback');
                    }
                } catch (error) {
                    console.error('Error al obtener URL base del sitio:', error);
                }
            },
            handleClick(){
                window.location.href = this.url;
            },
            async getUser(){
                // Usar solo las variables globales de PHP session
                if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
                    return window.BLOGUI_USER_ID;
                }
                return null;
            },
            async obtenerIdUsuario(){
                this.idUsuario = await this.getUser();
            },
            async GetUsuarioLogueado() {
                try {
                    if (typeof window.BLOGUI_USER !== 'undefined' && window.BLOGUI_USER) {
                        this.bloguiUser = window.BLOGUI_USER;
                        return;
                    }

                } catch (error) {
                    console.error('Error al obtener usuario logueado: ', error);
                }
            },
            irAPerfil() {
                window.location.href = this.perfilUrl;
            },
            cargarCategoria: async function (idCategoria) {
                try {
                    if (!idCategoria) {
                        return {
                            id: null,
                            nombre_categoria: "Sin categoría" 
                        };
                    }

                    let response = await axios.get(`${global_apiserver}/public/blogui/categoria/${idCategoria}`);

                    if (response.data && response.data.data && response.data.data.NOMBRE) {
                        return {
                            id: idCategoria,
                            nombre_categoria: response.data.data.NOMBRE 
                        };
                    } else {
                        return {
                            id: idCategoria,
                            nombre_categoria: "Sin categoría"
                        };
                    }

                } catch (error) {
                    console.log(`Error al cargar la categoría ${idCategoria}:`, error);
                    return {
                        id: idCategoria,
                        nombre_categoria: "Sin categoría"
                    };
                }
            },

            cargarContenidoCompleto: async function (idArticulo) {
                try {
                    if (!idArticulo) {
                        console.log('ID de artículo no proporcionado');
                        return "";
                    }

                    // Realizar petición para obtener el artículo completo
                    let response = await axios.get(`${global_apiserver}/public/blogui/articulo/${idArticulo}`);

                    // Función para limpiar HTML (reutilizada del método original)
                    function limpiarHTML(texto) {
                        if (!texto) return "";
                        const textoLimpio = texto.replace(/<[^>]*>/g, '');
                        return textoLimpio
                            .replace(/&lt;/g, '<')
                            .replace(/&gt;/g, '>')
                            .replace(/&amp;/g, '&')
                            .replace(/&quot;/g, '"')
                            .replace(/&nbsp;/g, ' ');
                    }

                    if (response.data && response.data.data && response.data.data.CONTENIDO) {
                        let contenidoCompleto = limpiarHTML(response.data.data.CONTENIDO || response.data.data.DESCRIPCION || "");
                        return contenidoCompleto;
                    } else {
                        console.log(`No se encontró contenido para el artículo ${idArticulo}`);
                        return "";
                    }

                } catch (error) {
                    console.log(`Error al cargar contenido completo del artículo ${idArticulo}:`, error);
                    return "";
                }
            },

            cargarContenidosCompletos: async function (idsArticulos) {
                try {
                    function limpiarHTML(texto) {
                        if (!texto) return "";
                        const textoLimpio = texto.replace(/<[^>]*>/g, '');
                        return textoLimpio
                            .replace(/&lt;/g, '<')
                            .replace(/&gt;/g, '>')
                            .replace(/&amp;/g, '&')
                            .replace(/&quot;/g, '"')
                            .replace(/&nbsp;/g, ' ');
                    }

                    const contenidosPromises = idsArticulos.map(async (id) => {
                        if (!id) return { id: id, contenidoCompleto: "" };

                        try {
                            let response = await axios.get(`${global_apiserver}/public/blogui/articulo/${id}`);
                            let contenidoCompleto = "";

                            if (response.data?.data?.CONTENIDO) {
                                contenidoCompleto = limpiarHTML(response.data.data.CONTENIDO || response.data.data.DESCRIPCION || "");
                            }

                            return {
                                id: id,
                                ia: response.data?.data?.ASISTIDO_IA || false,
                                contenidoCompleto: contenidoCompleto
                            };
                        } catch (error) {
                            console.log(`Error al cargar contenido completo del artículo ${id}:`, error);
                            return { id: id, contenidoCompleto: "" };
                        }
                    });

                    return await Promise.all(contenidosPromises);
                } catch (error) {
                    console.error('Error cargando contenidos completos:', error);
                    return [];
                }
            },

            cargarDatosAutor: async function (autorId) {
                try {
                    const userId = autorId;

                    if (!userId) {
                        console.warn('No se encontró ID del autor');
                        return null;
                    }

                    let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${userId}`);

                    if (response.data && response.data.data) {
                        const autor = response.data.data;
                        const autorData = {
                            id: autor.ID,
                            nombre: autor.NOMBRE_USUARIO || "Sin nombre",
                            nombreCompleto: autor.NOMBRE_USUARIO || autor.USUARIO,
                            username: autor.USUARIO,
                            biografia: autor.BIOGRAFIA || "",
                            seguidores: autor.SEGUIDORES || 0,
                            insignia: autor.INSIGNIA || '0',
                            imagen: autor.FOTO_PERFIL ?
                                (global_reposerver + '/public/' + autor.FOTO_PERFIL) :
                                './assets/images/perfil_cuadrado.svg'
                        };
                        return autorData;
                    }

                    return null;
                } catch (error) {
                    console.error(`Error al cargar datos del autor ${autorId}:`, error);
                    return null;
                }
            },
           
            cargarBiografiaAutor: async function (autorId) {
                try {
                    if (!autorId) return "";

                    let response = await axios.get(`${global_apiserver}/public/blogui/autor/${autorId}/biografia`);

                    if (response.data && response.data.data && response.data.data.BIOGRAFIA) {
                        return response.data.data.BIOGRAFIA;
                    }

                    return "";
                } catch (error) {
                    console.error(`Error al cargar biografía del autor ${autorId}:`, error);
                    return "";
                }
            },

            cargarSeguidoresAutor: async function (autorId) {
                try {
                    if (!autorId) return 0;

                    let response = await axios.get(`${global_apiserver}/public/blogui/autor/${autorId}/seguidores`);

                    if (response.data && response.data.data && typeof response.data.data.SEGUIDORES !== 'undefined') {
                        return parseInt(response.data.data.SEGUIDORES) || 0;
                    }

                    return 0;
                } catch (error) {
                    console.error(`Error al cargar seguidores del autor ${autorId}:`, error);
                    return 0;
                }
            },

            formatearSeguidores: function (numero) {
                if (!numero || numero === 0) return '0';

                if (numero >= 1000000) {
                    return (numero / 1000000).toFixed(1).replace(/\.0$/, '') + 'M';
                } else if (numero >= 1000) {
                    return (numero / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
                }

                return numero.toString();
            },

            inicializarAutor: async function () {
                if (this.id && (!this.biografiaAutor || !this.seguidores)) {
                    try {
                        const datosAutor = await this.cargarDatosAutor(this.id);
                        if (datosAutor) {
                            if (!this.biografiaAutor && datosAutor.biografia) {
                                this.$emit('update-biografia', datosAutor.biografia);
                            }
                            if (!this.seguidores && datosAutor.seguidores) {
                                this.$emit('update-seguidores', datosAutor.seguidores);
                            }
                        }
                    } catch (error) {
                        console.error('Error inicializando datos del autor:', error);
                    }
                }
            },
            
            openComents()
            {
                sessionStorage.setItem('verComentarios', 'true');
                //window.location = './articulo?id=' + id + '&edit=false';
                /*this.showComent=true;
                console.log('comentario abierto', this.showComent, );*/
            },
            closeComents(){
                this.showComent=false;
                this.$emit('close-comentarios');
            },
            popupAlert() {
                this.$emit('alerta', [this.perfil, true]);
            },
            // Abrir modal completo de likes
            openFullLikesModal() {
                document.body.classList.add('modal-open');
                this.showFullLikesModal = true;
                this.totalLikesCount = this.likesComputed;

                if(window.innerWidth <= 1025 && this.likesComputed > 5 && window.location.pathname.includes('inicio')) {
                    const perfilTitulo = document.querySelector('.perfil-titulo');
                    if (perfilTitulo) {
                        perfilTitulo.style.display = 'none';
                    }
                }

                this.cargarTodosLosUsuariosLikes();
            },
            // Cerrar modal completo
            closeFullLikesModal() {
                document.body.classList.remove('modal-open');
                this.showFullLikesModal = false;
                const perfilTitulo = document.querySelector('.perfil-titulo');
                if(perfilTitulo.style.display === 'none') {
                    perfilTitulo.style.display = '';
                }
            },
            // Cargar todos los usuarios que dieron like (sin límite)
            async cargarTodosLosUsuariosLikes() {
                try {
                    this.loadingAllLikesUsers = true;

                    // Usar las variables globales de PHP session
                    let idUsuarioActual = null;
                    if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
                        idUsuarioActual = window.BLOGUI_USER_ID;
                    } else {
                        // Fallback a localStorage si las variables globales no están disponibles
                        let usuarioSesion = JSON.parse(localStorage.getItem('usuario'));
                        if (usuarioSesion && usuarioSesion.EMAIL) {
                            let actualUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuarioSesion.EMAIL}`);
                            idUsuarioActual = actualUser.data.data.ID;
                        }
                    }
                    
                    let response = await axios.get(
                        `${global_apiserver}/public/blogui/articulo/likes-users/?id_articulo=${this.id}&id_usuario=${idUsuarioActual}`
                    );
                    
                    if (response.data && response.data.data) {
                        const usuarios = response.data.data;
                        
                        // Para cada usuario, verificar si el usuario actual ya lo sigue
                        const usuariosConSeguimiento = await Promise.all(usuarios.map(async (usuario) => {
                            let esSeguido = false;
                            let esUsuarioActual = false;
                            
                            if (idUsuarioActual) {
                                // Verificar si es el usuario actual
                                esUsuarioActual = idUsuarioActual == usuario.ID;
                                
                                // Solo verificar seguimiento si no es el usuario actual
                                if (!esUsuarioActual) {
                                    try {
                                        const respSeguido = await axios.get(
                                            `${global_apiserver}/public/blogui/usuario/seguir/?id_follow=${usuario.ID}&id_usuario=${idUsuarioActual}`
                                        );
                                        esSeguido = respSeguido.data.seguido || false;
                                    } catch (err) {
                                        console.error('Error verificando seguimiento:', err);
                                        esSeguido = false;
                                    }
                                }
                            }
                            
                            return {
                                id: usuario.ID,
                                nombre: usuario.BLOQUEADO ? 'Usuario bloqueado' : usuario.NOMBRE,
                                username: usuario.BLOQUEADO ? 'usuario_bloqueado' : (usuario.USUARIO || 'usuario'),
                                avatar: usuario.BLOQUEADO ? './assets/images/perfil_cuadrado.svg' : 
                                    (usuario.FOTO_PERFIL ? 
                                        (global_reposerver + '/public/' + usuario.FOTO_PERFIL) : 
                                        './assets/images/perfil_cuadrado.svg'),
                                seguido: usuario.BLOQUEADO ? false : esSeguido,
                                esUsuarioActual: esUsuarioActual,
                                BLOQUEADO: usuario.BLOQUEADO || false
                            };
                        }));
                        
                        this.allLikesUsers = usuariosConSeguimiento;
                        this.totalLikesCount = usuariosConSeguimiento.length;
                    } else {
                        this.allLikesUsers = [];
                        this.totalLikesCount = 0;
                    }
                } catch (error) {
                    console.error('Error al cargar todos los usuarios que dieron like:', error);
                    this.allLikesUsers = [];
                    this.totalLikesCount = 0;
                } finally {
                    this.loadingAllLikesUsers = false;
                }
            },
            // Ir al perfil del usuario
            goToUserProfile(userId) {
                window.open(`<?php echo $ref_rel ?>perfil?id=${userId}`, '_blank');
            },
            // Seguir usuario desde el modal de likes
            async followUser(idUsuario) {
                try {                  
                    // Usar las variables globales de PHP session
                    let idUsuarioActual = null;
                    if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
                        idUsuarioActual = window.BLOGUI_USER_ID;
                    } else {
                        // Fallback a localStorage si las variables globales no están disponibles
                        let usuarioSesion = JSON.parse(localStorage.getItem('usuario'));
                        if (usuarioSesion && usuarioSesion.EMAIL) {
                            let userFollow = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuarioSesion.EMAIL}`);
                            idUsuarioActual = userFollow.data.data.ID;
                        }
                    }
                    
                    if (!idUsuarioActual) {
                        console.warn('No se pudo obtener el ID del usuario actual');
                        return;
                    }

                    let user = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${idUsuario}`);
                    let userData = user.data.data;

                    let follow = {
                        id_usuario : idUsuarioActual,
                        id_follow : idUsuario
                    }

                    if (follow.id_usuario === follow.id_follow) {
                        return;
                    }

                    response = await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`, follow);

                    if (response.data.response == 'success'){
                        // Actualizar estado local inmediatamente
                        this.actualizarEstadoSeguimiento(idUsuario, true);
                        // Mostrar mensaje de éxito
                        Swal.fire({
                            title: '<strong>¡Perfecto!</strong>',
                            html: `<p>Ahora sigues a ${userData.NOMBRE}</p>`,
                            icon: 'success',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                            popup: 'swal2-toast', 
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            }
                        });
                    }
                
                } catch (error) {
                    Swal.fire('Error', 'No se pudo seguir al usuario', 'error');
                }
            },
            async unFollowUser(idUsuario){
                try {
                    // Usar las variables globales de PHP session
                    let idUsuarioActual = null;
                    if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
                        idUsuarioActual = window.BLOGUI_USER_ID;
                    } else {
                        // Fallback a localStorage si las variables globales no están disponibles
                        let usuarioSesion = JSON.parse(localStorage.getItem('usuario'));
                        if (usuarioSesion && usuarioSesion.EMAIL) {
                            let userFollow = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuarioSesion.EMAIL}`);
                            idUsuarioActual = userFollow.data.data.ID;
                        }
                    }
                    
                    if (!idUsuarioActual) {
                        console.warn('No se pudo obtener el ID del usuario actual');
                        return;
                    }

                    let user = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${idUsuario}`);
                    let userData = user.data.data;

                    let follow = {
                        id_usuario : idUsuarioActual,
                        id_follow : idUsuario
                    }

                    if (follow.id_usuario === follow.id_follow) {
                        return;
                    }

                    response = await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`, follow);

                    if (response.data.response == 'success') {
                        // Actualizar estado local inmediatamente
                         this.actualizarEstadoSeguimiento(idUsuario, false);                      
                        // Mostrar mensaje de éxito
                        Swal.fire({
                            title: '<strong>Listo</strong>',
                            html: `<p>Ya no sigues a ${userData.NOMBRE}</p>`,
                            icon: 'info',
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-right',
                            timer: 3000,
                            customClass: {
                            popup: 'swal2-toast', 
                            title: 'swal2-custom-title',
                            htmlContainer: 'swal2-custom-text',
                            }
                        });
                    }

                } catch (error) {
                    Swal.fire('Error', 'No se pudo dejar de seguir al usuario', 'error');
                }
            },
            actualizarEstadoSeguimiento(idUsuario, seguido) {
                // Actualizar en la lista completa de usuarios que dieron like
                this.allLikesUsers = this.allLikesUsers.map(usuario => {
                    if (usuario.id == idUsuario) {
                        return { ...usuario, seguido: seguido };
                    }
                    return usuario;
                });
            
                // También actualizar en la lista pequeña si existe
                if (this.likesUsers && this.likesUsers.length > 0) {
                    this.likesUsers = this.likesUsers.map(usuario => {
                        if (usuario.id == idUsuario) {
                            return { ...usuario, seguido: seguido };
                        }
                        return usuario;
                    });
                }
            },

            // Mostrar modal de likes al pasar el mouse
            async showLikesModal() {
                if (this.likesComputed <= 0 || this.isMobile) return;

                this.calculateModalPosition();
                this.showModalLikes = true;
                
                // Si no tenemos usuarios cargados, cargarlos
                if (this.likesUsers.length === 0) {
                    await this.cargarUsuariosLikes();
                }
            },

            hideLikesModal() {
                this.showModalLikes = false;
            },

            calculateModalPosition() {
                this.$nextTick(() => {
                    const container = this.$el.querySelector('.likes-modal-container');
                    if (!container) return;
                    
                    const rect = container.getBoundingClientRect();
                    const modalHeight = 250; // altura máxima estimada
                    const spaceBelow = window.innerHeight - rect.bottom;
                    
                    // Si hay suficiente espacio abajo, posicionar abajo
                    // Si no, posicionar arriba
                    this.modalPosition = spaceBelow >= modalHeight ? 'below' : 'above';
                });
            },

            // Método para cargar usuarios que dieron like
           async cargarUsuariosLikes() {
                try {
                    this.loadingLikesUsers = true;

                    // Usar las variables globales de PHP session
                    let idUsuarioActual = null;
                    if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
                        idUsuarioActual = window.BLOGUI_USER_ID;
                    } else {
                        // Fallback a localStorage si las variables globales no están disponibles
                        let usuarioSesion = JSON.parse(localStorage.getItem('usuario'));
                        if (usuarioSesion && usuarioSesion.ID) {
                            idUsuarioActual = usuarioSesion.ID;
                        }
                    }
                    
                    let response = await axios.get(
                        `${global_apiserver}/public/blogui/articulo/likes-users/?id_articulo=${this.id}&id_usuario=${idUsuarioActual}`
                    );
                    
                    if (response.data && response.data.data) {
                        // Obtener solo los primeros 5 usuarios
                        const usuarios = response.data.data.slice(0, 5);
                        
                        this.likesUsers = usuarios.map(usuario => {
                            // Formatear datos
                            return {
                                id: usuario.ID,
                                nombre: usuario.BLOQUEADO ? 'Usuario bloqueado' : usuario.NOMBRE,
                                username: usuario.BLOQUEADO ? 'usuario_bloqueado' : (usuario.USUARIO || 'usuario'),
                                avatar: usuario.BLOQUEADO ? './assets/images/perfil_cuadrado.svg' : 
                                    (usuario.FOTO_PERFIL ? 
                                        (global_reposerver + '/public/' + usuario.FOTO_PERFIL) : 
                                        './assets/images/perfil_cuadrado.svg'),
                                BLOQUEADO: usuario.BLOQUEADO || false
                            };
                        });
                    } else {
                        this.likesUsers = [];
                    }
                } catch (error) {
                    console.error('Error al cargar usuarios que dieron like:', error);
                    this.likesUsers = [];
                } finally {
                    this.loadingLikesUsers = false;
                }
            },
             
            updateLikeStatus(data) {
                // Si este artículo es el mismo que se actualizó en el popup
                if (data.id_articulo === this.id) {
                    this.likedComputed = data.isLiked;
                    this.likesComputed = data.likes;
                    this.likesUsers = []; // Resetear lista
                }
            },
            
            async darLike(index, id_articulo) {
                // Validación de usuario logueado usando variables globales de PHP session
                if (typeof window.BLOGUI_USER_ID === 'undefined' || !window.BLOGUI_USER_ID) {
                    // Fallback a localStorage si las variables globales no están disponibles
                    console.log('No se pudo obtener el ID del usuario actual');
                    let usuario = localStorage.getItem('usuario');
                    try {
                        usuario = usuario ? JSON.parse(usuario) : null;
                    } catch (e) {
                        usuario = null;
                    }
                    if (!usuario || !usuario.EMAIL) {
                        Swal.fire({
                            title: '<strong>¡Debes iniciar sesión para dar like!</strong>',
                            showConfirmButton: true,
                            showCancelButton: true,
                            focusConfirm: false,
                            confirmButtonText: 'Iniciar sesión',
                            cancelButtonText: 'Cancelar',
                            customClass: {
                                popup: 'swal-alertasesion-bg',
                                actions: 'swal-alertasesion-actions',
                                cancelButton: 'swal-alerta-sesion-cancel',
                                confirmButton: 'swal-alerta-sesion-confirm'
                            },
                            didOpen: () => {
                                document.activeElement.blur();
                            }
                        }).then((result) => {  
                            if (result.isConfirmed) {
                                window.location.href = './login'; 
                        }
                    });
                        return;
                    }
                }

                let id_usuario = await this.getUsuario()
                let response = await axios.post(`${global_apiserver}/public/blogui/articulo/like`, {
                    id_usuario,
                    id_articulo
                });

                this.likedComputed = true;
                this.likesComputed++;
                this.likesUsers = []; // Resetear lista

                await this.enviarNotificacionLike();

                // Emitir evento para sincronizar con el popup
                this.$root.$emit('like-updated', {
                    id_articulo: id_articulo,
                    isLiked: true,
                    likes: this.likesComputed
                });
            },
            
            async verificarLike(id_articulo) {
                let id_usuario = await this.getUsuario()
                let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuariolikes/?id_articulo=${id_articulo}&id_usuario=${id_usuario}`);
                this.likedComputed = response.data.like;
            },

            async obtenerDatosAutorFuncional(autorId) {
                try {
                    if (!autorId) return null;

                    let response = await axios.get(`${global_apiserver}/public/blogui/articulo/?id=${this.id}`);
                    
                    if (response.data && response.data.data) {
                        const articuloData = response.data.data;
                        
                        return {
                            id: autorId,
                            usuario: articuloData.USUARIO,
                            email: articuloData.EMAIL
                        };
                    }
                    return null;
                } catch (error) {
                    console.error('Error obteniendo datos del autor:', error);
                    return null;
                }
            },

            async enviarNotificacionLike() {
                try {
                    // Obtener datos del usuario que da like (usuario actual)
                    let usuarioActual = null;
                    if (typeof window.BLOGUI_USER !== 'undefined' && window.BLOGUI_USER) {
                        usuarioActual = window.BLOGUI_USER;
                    } else {
                        let usuarioSesion = JSON.parse(localStorage.getItem('usuario'));
                        if (usuarioSesion && usuarioSesion.EMAIL) {
                            let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuarioSesion.EMAIL}`);
                            usuarioActual = response.data.data;
                        }
                    }

                    if (!usuarioActual) {
                        console.warn('No se pudo obtener datos del usuario actual');
                        return;
                    }

                    // Obtener datos del autor del artículo
                    const datosAutor = await this.obtenerDatosAutorFuncional(this.usuarioId);
                    
                    if (!datosAutor || !datosAutor.email) {
                        console.warn('No se pudieron obtener datos del autor');
                        return;
                    }

                    // Verificar que no se esté dando like a sí mismo
                    if (usuarioActual.ID == this.usuarioId) {
                        console.log('Usuario dando like a su propio artículo');
                        return;
                    }

                    // Obtener URL base del sitio y construir link completo
                    const sitioUrl = await this.obtenerUrlBaseSitio();
                    const linkCompletoLike = `${sitioUrl}/articulo?id=${this.id}`;
                    const linkFotoPerfil = usuarioActual.FOTO_PERFIL ? `${global_reposerver}/public/${usuarioActual.FOTO_PERFIL}` : `${sitioUrl}/assets/images/perfil-1.png`;

                    // Preparar datos para el correo
                    const datosCorreo = {
                        id_articulo: this.id,
                        email_receptor: datosAutor.email || 'gonzalezabrahamtanya@gmail.com',
                        id_usuario_receptor: datosAutor.id,
                        imagen_circular: linkFotoPerfil,
                        usuario_receptor: datosAutor.usuario || 'Usuario',
                        usuario_interactor: usuarioActual.NOMBRE_USUARIO || usuarioActual.USUARIO,
                        tipo_interaccion: "le ha dado like a tu blogui",
                        contenido_interactuado: this.titulo,
                        link: linkCompletoLike
                    };

                    // Enviar notificación
                    
                    let response = await axios.post(`${global_apiserver}/public/blogui/email_notificacion_like/`, datosCorreo);
                    
                    if (response.data.response === 'success') {
                        console.log('Notificación de like enviada correctamente');
                    } else {
                        console.log('Error al enviar notificación:', response.data.message);
                    }
                } catch (error) {
                    console.error('Error al enviar notificación de like:', error);
                }
            },

            async verificarGuardado(id_articulo) {
                let id_usuario = await this.getUsuario()
                let response = await axios.get(`${global_apiserver}/public/blogui/guardado?id=${id_articulo}&autor=${id_usuario}`);
                return response.data;
            },
            
            async verificarGuardadoEstado() {
                try {
                    const resultado = await this.verificarGuardado(this.id); // Reutiliza la función

                    // Si el endpoint devuelve directamente el objeto con `.guardado`, usamos eso
                    this.guardado = resultado.guardado === 1 ? 1 : 0;


                    // Emitimos evento para sincronizar con el componente padre (si aplica)
                    this.$root.$emit('save-updated', {
                        id_articulo: this.id,
                        isSaved: this.guardado === 1
                    });
                } catch (e) {
                    console.error('Error al verificar si está guardado:', e);
                }
            },

            async quitarLike(index, id_articulo) {
                // Validación de usuario logueado usando variables globales de PHP session
                if (typeof window.BLOGUI_USER_ID === 'undefined' || !window.BLOGUI_USER_ID) {
                    // Fallback a localStorage si las variables globales no están disponibles
                    let usuario = localStorage.getItem('usuario');
                    try {
                        usuario = usuario ? JSON.parse(usuario) : null;
                    } catch (e) {
                        usuario = null;
                    }
                    if (!usuario || !usuario.EMAIL) {
                        Swal.fire({
                            title: '<strong>¡Debes iniciar sesión para quitar el like!</strong>',
                            showConfirmButton: true,
                            showCancelButton: true,
                            focusConfirm: false,
                            confirmButtonText: 'Iniciar sesión',
                            cancelButtonText: 'Cancelar',
                            customClass: {
                                popup: 'swal-alertasesion-bg',
                                actions: 'swal-alertasesion-actions',
                                cancelButton: 'swal-alerta-sesion-cancel',
                                confirmButton: 'swal-alerta-sesion-confirm'
                            },
                            didOpen: () => {
                                document.activeElement.blur();
                            }
                        }).then((result) => {  
                            if (result.isConfirmed) {
                                window.location.href = './login'; 
                            }
                        });
                        return;
                    }
                }

                let id_usuario = await this.getUsuario()
                let response = await axios.put(`${global_apiserver}/public/blogui/articulo/quitarlike`, {
                    id_usuario,
                    id_articulo
                });
                this.likedComputed = false;
                this.likesComputed--;
                this.likesUsers = [];

                // Emitir evento para sincronizar con el popup
                this.$root.$emit('like-updated', {
                    id_articulo: id_articulo,
                    isLiked: false,
                    likes: this.likesComputed
                });
            },
            
            async guardarBlogui() {
                // Verificar si el usuario está logueado usando variables globales de PHP session
                if (typeof window.BLOGUI_USER_ID === 'undefined' || !window.BLOGUI_USER_ID) {
                    // Fallback a localStorage si las variables globales no están disponibles
                    let usuario = localStorage.getItem('usuario');
                    try {
                        usuario = usuario ? JSON.parse(usuario) : null;
                    } catch (e) {
                        usuario = null;
                    }
                    
                    if (!usuario || !usuario.EMAIL) {
                        // Mostrar mensaje de login
                        Swal.fire({
                            title: '<strong>¡Debes iniciar sesión para guardar el blogui!</strong>',
                            showConfirmButton: true,
                            showCancelButton: true,
                            focusConfirm: false,
                            confirmButtonText: 'Iniciar sesion',
                            cancelButtonText: 'Cancelar',
                            customClass: {
                                popup: 'swal-alertasesion-bg',
                                actions: 'swal-alertasesion-actions',
                                cancelButton: 'swal-alerta-sesion-cancel',
                                confirmButton: 'swal-alerta-sesion-confirm'
                            },
                            didOpen: () => {
                                document.activeElement.blur();
                            }
                        }).then((result) => {  
                            if (result.isConfirmed) {
                                window.location.href = './login'; 
                            }
                        });
                        return;
                    }
                }

                try {
                    if (this.idUsuario == -1) {
                        this.idUsuario = await this.getUsuario();
                    }

                    let bloguiSave = {
                        autor: this.idUsuario,
                        idarticulo: this.id,
                    };
                    
                    let response = await axios.post(`${global_apiserver}/public/blogui/guardar/`, bloguiSave);
                    
                    // Actualizar el estado visual
                    this.guardado = 1;
                    // Emitir evento para sincronizar con el componente padre
                    this.$root.$emit('save-updated', {
                        id_articulo: this.id,
                        isSaved: true
                    });
                } catch (error) {
                    console.error('Error al guardar:', error);
                }
            },
            async quitarGuardado() {
                // Verificar si el usuario está logueado usando variables globales de PHP session
                if (typeof window.BLOGUI_USER_ID === 'undefined' || !window.BLOGUI_USER_ID) {
                    // Fallback a localStorage si las variables globales no están disponibles
                    let usuario = localStorage.getItem('usuario');
                    try {
                        usuario = usuario ? JSON.parse(usuario) : null;
                    } catch (e) {
                        usuario = null;
                    }
                    
                    if (!usuario || !usuario.EMAIL) {
                        // Mostrar mensaje de login
                        Swal.fire({
                            title: '<strong>¡Debes iniciar sesión para guardar el blogui!</strong>',
                            showConfirmButton: true,
                            showCancelButton: true,
                            focusConfirm: false,
                            confirmButtonText: 'Iniciar sesion',
                            cancelButtonText: 'Cancelar',
                            customClass: {
                                popup: 'swal-alertasesion-bg',
                                actions: 'swal-alertasesion-actions',
                                cancelButton: 'swal-alerta-sesion-cancel',
                                confirmButton: 'swal-alerta-sesion-confirm'
                            },
                            buttonsStyling: false,
                            padding: '0',
                            width: '100%',
                            didOpen: () => {
                                document.activeElement.blur();
                            }
                        }).then((result) => {  
                            if (result.isConfirmed) {
                                window.location.href = './login'; 
                            }
                        });
                        return;
                    }
                }

                try {
                    if (this.idUsuario == -1) {
                        this.idUsuario = await this.getUsuario();
                    }
                    
                    let response = await axios.put(`${global_apiserver}/public/blogui/guardado?id=${this.id}&autor=${this.idUsuario}`);
                    
                    // Actualizar el estado visual
                    this.guardado = 0;
                    // Emitir evento para sincronizar con el componente padre
                    this.$root.$emit('save-updated', {
                        id_articulo: this.id,
                        isSaved: false
                    });
                } catch (error) {
                    console.error('Error al quitar guardado:', error);
                }
            },
            async getUsuario() {
                if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
                    this.user = window.BLOGUI_USER_ID;
                    return window.BLOGUI_USER_ID;
                }
                return null;
            },
            async anclar() {
                this.ancladoComputed = true;
                const idarticulo = this.id;

                try {
                    // 1. Verificar si hay uno anclado
                    const articuloAncladoAnterior = await this.verificarArticuloAnclado();

                    // 2. Intentar desanclar el anterior (pero no bloquear si falla)
                    if (articuloAncladoAnterior && articuloAncladoAnterior !== idarticulo) {
                        try {
                            await this.quitarAncladoAnterior(articuloAncladoAnterior);
                        } catch (err) {
                            Swal.fire({
                            icon: 'error',
                            title: 'No se pudo desanclar',
                            text: err,
                            confirmButtonText: 'Aceptar'
                        });
                        }
                    }

                    // 3. Intentar anclar el nuevo siempre
                    const response = await axios.post(
                        `${global_apiserver}/public/blogui/usuario/anclar_articulo/?ID=${idarticulo}`
                    );

                    if (response.data.status === 'success') {
                        window.location.reload(true);
                    } else {
                        this.ancladoComputed = false;
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo anclar el Blogui',
                            confirmButtonText: 'Aceptar'
                        });
                    }

                } catch (error) {
                    this.ancladoComputed = false;
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ha habido un error al anclar el elemento',
                        confirmButtonText: 'Aceptar'
                    });
                }
            },
            async verificarArticuloAnclado() {
                // Usar las variables globales de PHP session
                let idUsuarioActual = null;
                if (typeof window.BLOGUI_USER_ID !== 'undefined' && window.BLOGUI_USER_ID) {
                    idUsuarioActual = window.BLOGUI_USER_ID;
                } else {
                    // Fallback a localStorage si las variables globales no están disponibles
                    let usuario = JSON.parse(localStorage.getItem('usuario'));
                    if (usuario && usuario.EMAIL) {
                        let responseUser = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${usuario.EMAIL}`);
                        idUsuarioActual = responseUser.data.data.ID;
                    }
                }
                
                if (!idUsuarioActual) {
                    console.warn('No se pudo obtener el ID del usuario actual');
                    return null;
                }
                
                let response = await axios.get(`${global_apiserver}/public/blogui/articulo/usuario?id=${idUsuarioActual}`);

                let articuloAncladoID = null;

                response.data.data.forEach(articulo => {
                    if (articulo.ANCLADO == 1) {
                        articuloAncladoID = articulo.ID;
                    }
                });
                return articuloAncladoID;
            },
            async quitarAncladoAnterior(idArticuloAnclado) {
                if (this.idUsuario == -1) {
                    this.idUsuario = await this.getUsuario();
                }
                let response = await axios.put(`${global_apiserver}/public/blogui/usuario/desanclar_articulo/?ID=${idArticuloAnclado}`, );
            },
            async quitarAnclado() {
                if (this.idUsuario == -1) {
                    this.idUsuario = await this.getUsuario();
                }
                const idarticulo = this.id;
                let response = await axios.put(`${global_apiserver}/public/blogui/usuario/desanclar_articulo/?ID=${idarticulo}`, );
                this.ancladoComputed = false;
                location.reload();
            },
            async confirmarArchivado(event) {
                try {
                    event.stopPropagation();
                    const result = await Swal.fire({
                        title: '¿Estás seguro?',
                        text: "¿Quieres eliminar este artículo?",
                        /* icon: 'warning',*/
                        showCancelButton: true,
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar',
                        allowOutsideClick: false,
                        customClass: {
                            confirmButton: 'swal2-confirm-button-coral',
                            cancelButton: 'swal2-cancel-button-default'
                        }
                    });

                    if (result.isConfirmed) {
                        let id_articulo = this.id;

                        let response = await axios.put(`${global_apiserver}/public/blogui/archivar_articulo`, {
                            id_articulo: id_articulo
                        });


                        if (response.data.status === 'success') {
                            Swal.fire({
                                title: '<strong>Eliminado</strong>',
                                html: '<p>El artículo ha sido eliminado exitosamente</p>',
                                icon: 'success',
                                showConfirmButton: false,
                                toast: true,
                                position: 'top-right',
                                timer: 2000,
                                customClass: {
                                    popup: 'swal2-custom-popup',
                                    title: 'swal2-custom-title',
                                    htmlContainer: 'swal2-custom-text',
                                    confirmButton: 'swal2-custom-button',
                                },
                                /* showConfirmButton: true,
                                confirmButtonText: 'Aceptar',*/
                                background: '#F1928D',
                                color: '#ffffff',
                                allowOutsideClick: false,
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            console.error("Error al archivar el artículo:", response.data.message);
                            Swal.fire({
                                title: '<strong>Error</strong>',
                                html: '<p>Ocurrió un problema al intentar archivar el artículo. Por favor, inténtalo más tarde.</p>',
                                icon: 'error',
                                toast: true,
                                position: 'top-right',
                                showConfirmButton: false,
                                timer: 5000,
                                customClass: {
                                    popup: 'swal2-custom-popup',
                                    title: 'swal2-custom-title',
                                    htmlContainer: 'swal2-custom-text',
                                },
                                /* showConfirmButton: true,
                                confirmButtonText: 'Aceptar',*/
                                background: '#F1928D',
                                color: '#ffffff',
                            });
                        }
                    } else {
                        console.log("El usuario canceló la acción de archivado.");
                    }
                } catch (error) {
                    console.error('Error en el proceso de archivado:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un problema al intentar archivar el artículo. Por favor, inténtalo más tarde.',
                    });
                }
            },
            checkIsMobile: function() {
                this.isMobile = window.innerWidth <= 1023 ? 1 : 0;
            },
            
            abrirModal(event) {
                if (event) event.preventDefault();
                console.log('[blogui-articulo] abrirModal llamado', {
                    url: this.url,
                    id: this.id,
                    privacidad: this.privacidad,
                    urlToken: this.urlToken,
                    hasRoot: !!this.$root,
                    rootMethods: this.$root ? Object.keys(this.$root) : 'no root'
                });
                if (!this.$root) {
                    console.error('[blogui-articulo] ERROR: this.$root no existe');
                    return;
                }
                if (typeof this.$root.abrirModalDesdeHijo !== 'function') {
                    console.error('[blogui-articulo] ERROR: abrirModalDesdeHijo no es una función');
                    return;
                }
                this.$root.abrirModalDesdeHijo(this.url, this.id, this.privacidad, this.urlToken);
            },

            clickCategoria(event) {
                if(event)
                {
                    event.preventDefault();
                    event.stopPropagation();
                    event.stopImmediatePropagation();
                }
                
                if(this.$root && this.$root.clickCategoriaBadge)
                {
                    this.$root.clickCategoriaBadge(this.categoria, event);
                }
                else if(window.app && window.app.clickCategoriaBadge)
                {
                    window.app.clickCategoriaBadge(this.categoria, event);
                }
                
                return false;
            },
        }
    })

    //popup
    function setViewportHeightVariable() {
     const vh = window.innerHeight;
    document.documentElement.style.setProperty('--viewport-height', `${vh}px`);
    }
    setViewportHeightVariable();
    window.addEventListener('resize', setViewportHeightVariable);

</script>
