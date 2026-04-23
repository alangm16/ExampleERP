<?php
    // ID opcional del grupo de lectura desde el que se crea el artículo
    $id_grupo = isset($_GET["id_grupo"]) ? intval($_GET["id_grupo"]) : 0;
?>

<!-- <style>
    .articulo__date{
        position: absolute;
        top: -100%;
    }
</style> -->
<style>
    .swal2-custom-popup {
        background-color: #F1928D !important;
        border-radius: 8px !important;
        box-shadow: none !important;
    }  
    .swal2-custom-title {
        font-size: 16px !important;
        text-align: left;
        font-weight: bold;
        margin-bottom: 5px;
    }
    .swal2-custom-popup, .swal2-custom-title, .swal2-custom-text, .swal2-custom-icon {
    color: white !important;
}
.swal2-icon.swal2-error {
        color: white;
        border-color: white;
    }

    .swal2-icon.swal2-error .swal2-x-mark-line-left,
    .swal2-icon.swal2-error .swal2-x-mark-line-right {
        background-color: white;
    }


    .container__crear__articulo ul {
        padding-left: 20px;
    }

    .container__crear__articulo ol {
        padding-left: 20px;
    }

    .container__crear__articulo p {
        font-size: 16px !important;
        margin-top: 10px;
        margin-bottom: 10px;
    }

    .container__crear__articulo strong {
        font-size: inherit;
    }
    .container__crear__articulo i {
        font-size: inherit;
    }

    /* ========== ESTILOS PARA SECCIÓN DE CHALLENGES ========== */
    .writing-mode .container__crear__articulo {
        margin-top: -5px !important;
        transition: margin-top 0.4s ease;
        position: relative;
        top: 0 !important;
    }

    .challenges-section {
        margin: 10px 0;
        padding: 8px 15px;
        background-color:  #f1928d1a;
        border-radius: 8px;
        border-left: 3px solid #F1928D;
        position: relative;
    }

    .no-challenges {
        text-align: center;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding-right: 30px;
    }
    
    .no-challenges .close-challenges-btn {
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
    }

    .no-challenges-text {
        color: #666666;
        font-size: 13px;
        margin: 0;
        line-height: 1.3;
    }

    .dark .no-challenges-text {
        color: #CCCCCC!important;
    }

    .challenges-link {
        color: #F1928D;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .challenges-link:hover {
        color: #e07a75;
        text-decoration: underline;
    }

    .user-challenges {
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-align: left;
    }

    .challenges-content {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
    }

    .challenges-label {
        color: #F1928D;
        font-size: 12px;
        font-weight: 600;
        margin: 0;
        white-space: nowrap;
    }

    .challenge-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .challenge-tag {
        background-color: #F1928D;
        color: white;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        cursor: help;
        transition: all 0.3s ease;
    }

    .challenge-tag:hover {
        background-color: #e07a75;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
    }

    .article-challenge {
        text-align: center;
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid rgba(241, 146, 141, 0.3);
    }

    .article-challenge-text {
        color: #F1928D;
        font-size: 13px;
        font-weight: 600;
        margin: 0;
    }

    .article-challenge .challenge-tag {
        background-color: rgba(241, 146, 141, 0.2);
        color: #F1928D;
        border: 1px solid #F1928D;
    }

    .close-challenges-btn {
        background: none;
        border: none;
        color: #666666;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        padding: 4px;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        margin-left: 10px;
        line-height: 1;
    }

    .dark .close-challenges-btn {
        color: #CCCCCC!important;
    }

    .close-challenges-btn:hover {
        background-color: rgba(241, 146, 141, 0.2);
        color: #F1928D;
    }

    .container__crear__articulo h3 {
        font-size: 30px;
    }

    .container__crear__articulo h5 {
        margin-top: 20px;
        margin-bottom: 20px;
        font-size: 30px;
    }

    .contText {
        position: relative;
        height: auto;
    }

    #highlightedText {
        position: absolute;
        top: 0;
        left: 0;
        width: 99%;
        height: 100%;
        pointer-events: none;
        padding: 8px;
        margin-left: 3px;
        border: 1px solid transparent;
        color: transparent;
        z-index: 1;
        overflow: hidden;
        white-space: pre-wrap;
    }

    #editor {
        min-height: 100px;
        overflow-y: hidden;
        padding: 10px;
        box-sizing: border-box;
        font-family: "Roboto Serif", serif;
        font-size: 20px !important;
        line-height: 1.5;
        border: 1px solid transparent;
        border-radius: 8px;
        outline: none;
        white-space: pre-wrap;
        word-wrap: break-word;
        transition: border-color 0.3s ease;
        position: relative;
        z-index: 1;
    }

    .dark #editor p a strong,
    #editor p a strong {
        color: #F1928D !important;
    }

    #editor p a {
        text-decoration: none !important;
    }

    /* Mostrar el borde cuando el editor esté listo */
    #editor.editor-ready {
        border: 1px solid #ccc;
    }

    #editor p {
        margin: 10px 0;
        font-family: inherit;
        font-size: inherit;
    }

    #highlightedText figure img {
        margin-bottom: 10px;
    }

    .highlight-error {
        text-decoration: none;
        border-bottom: 1px solid rgba(255, 0, 0, 0.3);
        color: inherit;
        display: inline;
        cursor: pointer;
        white-space: nowrap;
        word-wrap: normal;
        font-size: inherit;
        font-weight: inherit;
        cursor: pointer;
    }

    #highlightedText figure {
        opacity: 0;
    }

    #highlightedText a {
        color: transparent;
    }

    .inputs-programar {
        display: flex;
        align-items: center;
    }

    .form__input[type="date"] {
        position: relative;
        padding-left: 10px;
        color: #F1928D;
        border-color: #F1928D;
    }

    /* Oculta el icono de calendario nativo */
    .form__input[type="date"]::-webkit-calendar-picker-indicator {
        opacity: 0;
        position: absolute;
        right: 10px;
    }

    /* Agrega un icono personalizado a la izquierda */
    /* .form__input[type="date"]::before {
        content: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="coral" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zM5 8V6h14v2H5z"></path></svg>');
        position: absolute;
        left: 8px;
        top: 50%;
        transform: translateY(-50%);
    }
*/

    .form__input-wrapper {
        display: flex;
        align-items: center;
        padding: 0px;
        border: 1px solid #F1928D;
        border-radius: 0px;
        position: relative;
        padding-right: 20px;
        padding-left: 20px;
    }

    .icono-calendario {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .icono-reloj {
        position: absolute;
        left: 3px;
        pointer-events: none;
    }

    .form__input {
        padding-left: 30px;
        font-size: 14px;
        color: #F1928D;
        border: none;
        outline: none;
        background: none;
        appearance: none;
    }

    .form__input[type="date"]::-webkit-calendar-picker-indicator {
        opacity: 0;
        /* Oculta el icono predeterminado del calendario */
    }

    /* estilos menu lateral */
    .menu-lateral {
        width: 60px;
        position: fixed;
        left: 2px;
        background-color: transparent;
        z-index: 10;
    }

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
        fill: #f57d76;
    }

    .menu-lateral ul li #homeMenu .menu-icon svg {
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

    @media only screen and (min-width:300px) and (max-width: 884px) {
        .menu-lateral {
            display: flex;
            position: fixed;
            bottom: 0 !important;
            width: 100%;
            height: 70px;
            background-color: #171717;
            /* Color de fondo del menú */
            justify-content: space-around;
            align-items: center;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
            /* Sombra ligera */
            left: 0;
            top: auto;
        }

        .content-footer {
            margin-bottom: 70px;
        }

        .dark nav svg {
            fill: #FEFFFA !important;
        }

        .editor-buttons {
            /* background-color: transparent; */
            margin-bottom: 65px;
        }

        .editor-buttons button {
            color: #454444;
            width: auto;
            padding: 0 8px;
            margin: 0 15px !important;
        }

        .articulo__input {
            font-size: 18.62px;
            margin-top: 10px !important;
            padding: 5px 25px !important;
        }

        .tagify__input {
            padding: 5px 25px !important;
        }

        .articulo__input.articulo__descripcion {
            font-weight: 400;
            font-size: 14.5px;
            resize: none;
        }

        .tagify__input {
            font-size: 14.32px;
        }
        .editor-buttons button span{
            /*color: #CCCCCC;*/
        }
        
        .container__crear__articulo p{
            font-size: 13px !important; 
        }

        .container__crear__articulo i {
            font-size: inherit;
        }

        .container__crear__articulo strong {
            font-size: inherit;
        }

        #editor {
            max-height: 400px !important;
            margin-block: 0px !important;
            overflow: hidden;
            z-index: 1 !important;
        }

        .tagify__tag>div>:only-child {
            width: 100%;
            font-size: 12px;
        }

        .perfil-titulo {
            top: 70px !important;
        }

        .writing-mode .perfil-titulo {
            top: 20px !important;
        }

        .container__crear__articulo {
            top: 20px !important;
            margin-top: 25px !important;
        }

        /* Ajustes para modo escritura en móvil */
        .writing-mode .container__crear__articulo {
            margin-top: 10px !important;
        }

        .writing-mode {
            margin-top: 10px !important;
        }

        .todo {
            margin-top: 130px !important;
        }

        .writing-mode.todo {
            margin-top: 20px !important;
        }

        .tags {
            margin-top: 0px !important;
        }

        * {
            font-size: inherit;
        }
    }



    @media only screen and (min-width: 1024px) and (max-width:1036px) {
        .container__crear__articulo {
            margin-left: 100px !important;
        }

        .writing-mode .container__crear__articulo {
            margin-top: -5px !important;
        }
    }

    .perfil-titulo {
        margin-top: 0px;
        margin-left: 0px !important;
        transition: opacity 0.4s ease, transform 0.4s ease;
        position: relative;
        z-index: 2;
        opacity: 0;
        transform: translateY(-30px);
        pointer-events: none;
    }

    /* El header siempre está oculto en esta vista */
    .perfil-titulo {
        opacity: 0 !important;
        transform: translateY(-30px) !important;
        pointer-events: none !important;
    }

    /* Ajustar el contenedor de escritura cuando el header esté oculto */
    .writing-mode .container__crear__articulo {
        margin-top: -5px !important;
        transition: margin-top 0.4s ease;
        position: relative;
        top: 0 !important;
    }

    /* Ajustar el main cuando esté en modo escritura */
    .writing-mode {
        margin-top: -5px !important;
        transition: margin-top 0.4s ease;
    }

    /* Asegurar que el contenedor tenga transición suave */
    .container__crear__articulo {
        transition: margin-top 0.4s ease, top 0.4s ease;
    }

    /* Estilos para el toolbar del CKEditor en modo escritura */
    .writing-mode .ck-balloon-panel {
        transition: all 0.4s ease !important;
    }

    /* Ocultar el "Powered by CKEditor" inicialmente y en modo escritura */
    .ck-powered-by-balloon {
        display: none !important;
    }

    /* Eliminar scroll interno del CKEditor */
    .ck-editor__editable {
        overflow: hidden !important;
        max-height: none !important;
        height: auto !important;
    }

    /* Eliminar scroll de contenedores del CKEditor */
    .ck-editor__main {
        overflow: hidden !important;
    }

    .ck.ck-editor__main > .ck-editor__editable {
        overflow: hidden !important;
        max-height: none !important;
        height: auto !important;
    }

    /* Mostrar el toolbar del CKEditor siempre */
    .ck-balloon-panel {
        opacity: 1 !important;
        visibility: visible !important;
        transition: opacity 0.3s ease, visibility 0.3s ease !important;
    }

    /* Asegurar que el toolbar sea visible */
    .ck-editor__editable:focus ~ .ck-balloon-panel,
    .ck-editor__editable:focus + .ck-balloon-panel,
    .ck-balloon-panel {
        opacity: 1 !important;
        visibility: visible !important;
    }

    /* Mostrar el botón de "Click to edit block" siempre */
    .ck-block-toolbar-button {
        opacity: 1 !important;
        visibility: visible !important;
        transition: opacity 0.3s ease, visibility 0.3s ease !important;
    }

    /* Asegurar que el botón sea visible */
    .ck-editor__editable:focus ~ .ck-block-toolbar-button,
    .ck-editor__editable:focus + .ck-block-toolbar-button,
    .ck-block-toolbar-button {
        opacity: 1 !important;
        visibility: visible !important;
    }

    .editor-buttons {
        bottom: 0 !important;
        background-color: var(--bg-primary);
    }

    /* Ocultar el modal de programar inicialmente */
    .view-programar {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }

    /* Mostrar el modal cuando esté listo */
    .view-programar.modal-ready {
        opacity: 1;
        pointer-events: auto;
    }

    body.dark .editor-buttons{
        background-color: #363636;
        border-top: 1px solid #a9a9a9;
    }

    main.modal-open .editor-buttons {
        background-color: #727272e6;
        opacity: 0.1;
    }

    /*#editor {
        max-height: 500px !important;
        overflow: hidden;
    }*/
    #editor{
        min-height: 100px;
        /*max-height: 500px; /* Por defecto en pantallas grandes */
        overflow-y: hidden;
        padding: 10px;
        box-sizing: border-box;
    }
    body.dark textarea::placeholder {
        color: rgba(255, 255, 255, 0.3)!important;
    }
    body textarea::placeholder {
        color: rgba(0, 0, 0, 0.5)!important;
    }
    .ck .ck-placeholder:before,
    .ck.ck-placeholder:before,
    .ck-editor__editable.ck-placeholder:before {
        font-size: 16px !important;
        font-family: "Roboto Serif", serif !important;
    }

    @media (max-width: 768px) {
        .ck .ck-placeholder:before,
        .ck.ck-placeholder:before,
        .ck-editor__editable.ck-placeholder:before {
            font-size: 14px !important;
            font-family: "Roboto Serif", serif !important;
        }
    }

    body.no-scroll, html.no-scroll, #app.no-scroll {
        overflow: hidden !important;
        height: 100vh;
    }

    .hidden-contenido {
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

    .hidden-contenido .editor-buttons,
    .hidden-contenido .menu-lateral,
    .hidden-contenido .perfil-titulo {
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
    }

        /* Forzar prioridades de apilamiento en móvil para que los marcadores no cubran UI */
        @media (max-width: 1023px) {

        .ck.ck-block-toolbar-button {
            left: 5vw !important;
        }
    }

    @media (max-width: 800px) {
        #editor {
            position: relative !important;
            z-index: 1 !important;
            overflow: visible !important;
            word-wrap: break-word !important;
            white-space: normal !important;
            min-height: 200px !important;
            max-height: none !important;
            height: auto !important;
            padding: 10px 25px !important;
            margin-bottom: 20px !important;
        }
        
        /* ARREGLAR EL CONTENEDOR DEL EDITOR */
        .contText {
            position: relative !important;
            height: auto !important;
            min-height: 200px !important;
            overflow: visible !important;
            margin-bottom: 20px !important;
        }
        
        /* ARREGLAR EL CONTENEDOR PRINCIPAL */
        .container__crear__articulo {
            position: relative !important;
            height: auto !important;
            min-height: 100vh !important;
            overflow: visible !important;
            margin-bottom: 20px !important; /* Reducir margen para que no afecte los botones */
            padding-bottom: 20px !important;
        }
        
        /* ARREGLAR LOS BOTONES DEL EDITOR */
        .editor-buttons {
            /* Mantener estilos originales */
            margin-bottom: 65px;
        }
        
        .editor-buttons button {
            /* Mantener estilos originales */
            color: #454444;
            width: auto;
            padding: 0 8px;
            margin: 0 15px !important;
        }

        .ck.ck-block-toolbar-button {
            left: 12px !important;
        }
    }

    /* Forzar prioridades de apilamiento en móvil para que los marcadores no cubran UI */
    @media (max-width: 1023px) {
        .spell-checker-overlay { z-index: 5 !important; }
        .spell-error-mark { z-index: 6 !important; }
        .spell-suggestions-menu { z-index: 10000 !important; }
        .menu-lateral { z-index: 10 !important; }
        .editor-buttons { z-index: 20 !important; }
        .view-programar { position: fixed; z-index: 9998 !important; left: 0; top: 0; width: 100%; height: 100%; }
        .spell-btn{ font-size: 10px !important; padding: 4px 6px !important; }
    }

    @media (max-width: 480px) {
        #editor {
            min-height: 150px !important;
            padding: 5px 25px !important;
            font-size: 16px !important;
        }
        
        .contText {
            min-height: 150px !important;
        }
        
        .container__crear__articulo {
            margin-bottom: 120px !important;
        }
        
        .editor-buttons {
            margin-bottom: 65px;
        }
        
        .editor-buttons button {
            color: #454444;
            width: auto;
            padding: 0 8px;
            margin: 0 2px !important;
        }

        .ck.ck-block-toolbar-button {
            left: 12px !important;
            width: 32px !important;
            height: 32px !important;
        }

        .ck.ck-balloon-panel.ck-toolbar-container {
            left: 50% !important;
            transform: translateX(-50%) !important;
        }
    } 
    
    /* Estilos específicos para iOS */
    @supports (-webkit-touch-callout: none) {
        /* Prevenir zoom automático en iOS */
        #editor {
            font-size: 16px !important;
            -webkit-text-size-adjust: 100%;
            -webkit-transform: translateZ(0);
            transform: translateZ(0);
        }
        
        /* Prevenir scroll interno del editor */
        .ck-editor__editable {
            overflow: hidden !important;
            -webkit-overflow-scrolling: touch;
            max-height: none !important;
            height: auto !important;
        }
        
        /* Prevenir scroll interno de contenedores del CKEditor */
        .ck-editor__main {
            overflow: hidden !important;
            -webkit-overflow-scrolling: touch;
        }
        
        .ck.ck-editor__main > .ck-editor__editable {
            overflow: hidden !important;
            -webkit-overflow-scrolling: touch;
            max-height: none !important;
            height: auto !important;
        }
        
        /* Prevenir reflow del editor */
        #editor * {
            -webkit-transform: translateZ(0);
            transform: translateZ(0);
        }
        
        /* Solo aplicar cuando el teclado está abierto */
        body.keyboard-open {
            position: fixed !important;
            width: 100% !important;
            overflow: hidden !important;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Prevenir scroll interno del contenedor del editor */
        .contText {
            overflow: hidden !important;
            -webkit-overflow-scrolling: touch;
        }
    }


.content__comentario .body__comentario a,
.content__comentario .body__comentario a:visited {
  color: #F1928D !important; 
  font-weight: 700;
  text-decoration: underline;
  text-underline-offset: 2px;
}

.content__comentario .body__comentario a:hover {
  opacity: .9;
}



.highlighted a,
.highlighted a:visited {
  color: #fff !important;
  font-weight: 700;
  text-decoration: underline;
  text-underline-offset: 2px;
}

.content__comentario .body__comentario a,
.content__comentario .body__comentario a:link,
.content__comentario .body__comentario a:visited,
.content__comentario .body__comentario a:hover,
.content__comentario .body__comentario a:focus {
  color: #F1928D !important;
  font-weight: 700 !important;
  text-decoration: underline;
  text-underline-offset: 2px;
}


.content__comentario .body__comentario a *,
.content__comentario .body__comentario a strong,
.content__comentario .body__comentario a span {
  color: #F1928D !important;
}


.blogui-mention-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.blogui-mention-text {
  min-width: 0;         
  display: contents !important;
  flex-direction: column;
  gap: 2px;
}


.blogui-mention-followers svg{
  opacity: .8 !important;
}

.blogui-mention-followers .followers-number {
  font-size: 10px;
}

.blogui-mention-box {
  position: fixed;
  z-index: 999999;
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  box-shadow: 0 14px 28px rgba(0,0,0,.15);
  overflow: hidden;
  min-width: 300px; 
  max-width: 300px; 
  max-height: 220px;
  overflow-y: auto;
  padding: 4px;
}

.blogui-mention-item{
  display: grid !important;
  grid-template-columns: 32px 1fr;   
  grid-template-rows: auto auto;     
  column-gap: 10px;
  row-gap: 6px!important;
  align-items: center;
  padding: 10px 12px !important;               
  background: #ffffff;
  color: #333333;
  cursor: pointer;
  user-select: none;
}
.blogui-mention-item:hover{ background:#f3f4f6; }
.blogui-mention-item + .blogui-mention-item{ border-top: 3px solid #e5e7eb; }
.blogui-mention-item.active{ background:#f3f4f6; }

.blogui-mention-title{
  font-size: 18px;
  font-weight: 700;
  line-height: 1.3;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 100%;
  color: #333333 !important;
  grid-row: 1;
  grid-column: 1 / -1; 
}

/* NUEVO: Estilo para la descripción */
.blogui-mention-descripcion {
  font-size: 12px !important;
  color: #666 !important;
  margin-top: 1px !important;
  line-height: 1.3 !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
  display: -webkit-box !important;
  -webkit-line-clamp: 2 !important;
  -webkit-box-orient: vertical !important;
  font-family: inherit !important;
  max-height: 2.6em !important;
}

.blogui-mention-item .blogui-mention {
  font-weight: bold !important;
  text-decoration: underline !important;
  font-size: 14px !important;
  line-height: 1.3 !important;
  color: #666666;
}

.blogui-mention-id{
  display: none !important;
  visibility: hidden !important;
  font-size: 0 !important;
  line-height: 0 !important;
}

.blogui-mention{
  font-weight: bold;            
  text-decoration: underline;     
  font-size: inherit;               
  line-height: inherit;
  color: #666666;
}

.ck-content .blogui-mention,
.ck-editor__editable .blogui-mention {
  font-weight: 700 !important;
  text-decoration: underline !important;
  font-size: inherit !important;
  line-height: inherit !important;
  color: #666666 !important;
}

.ck-content .blogui-mention .blogui-mention-id,
.ck-editor__editable .blogui-mention .blogui-mention-id {
  display: none !important;
  visibility: hidden !important;
  font-size: 0 !important;
  line-height: 0 !important;
}

.blogui-mention-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 8px 12px;
}

.blogui-mention-avatar{
  grid-row: 2;
  grid-column: 1;
  width: 32px !important;
  height: 32px !important;
  border-radius: 20%;
  overflow: hidden;
}
.blogui-mention-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.blogui-mention-text {
  min-width: 0;         
  display: contents !important;
  flex-direction: column;
  gap: 2px;
}

.blogui-mention-meta {
  grid-row: 2;
  grid-column: 2;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 0px !important;
  overflow: hidden;
  width: 100%;
}

.blogui-mention-meta .blogui-mention-name {
  font-size: 14px;
  font-weight: 600;
  color: #333333;
  white-space: nowrap;
  margin: 0 !important;
  line-height: 1 !important;
}

.blogui-mention-byline {
  display: flex;
  align-items: center;
  gap: 6px; 
  font-size: 12px;
  color: #666666;
  width: 100%;
  white-space: nowrap;
  margin: 0 !important;
  line-height: 1 !important;
}

.blogui-mention-user {
  font-weight: 400;
  opacity: .95;
  overflow: hidden;
  text-overflow: ellipsis; 
  font-size:12px;
  color: #666666;
  margin: 0 !important;
  line-height: 1 !important;
}

.blogui-mention-followers {
  display: inline-flex;
  align-items: center;
  font-size: 11px;
  opacity: 0.8;
  color: #666666;
}

.blogui-mention-followers svg{
  opacity: .8 !important;
}

.blogui-mention-followers .followers-number {
  font-size: 10px;
}

.ck-editor__editable a.blogui-mention,
.container-comentar .sidebar__form__input .ck-editor__editable a.blogui-mention {
    color: #F1928D !important;
    text-decoration: none !important;
    text-underline-offset: 0;
}

/* ========== ESTILOS DEL CORRECTOR ORTOGRÁFICO ========== */
/* Estilos para la funcionalidad de corrección ortográfica integrada */
.spell-error {
    text-decoration: none; /* ← CAMBIO: Quitar subrayado */
    border-bottom: 1px solid rgba(255, 0, 0, 0.3); /* ← CAMBIO: Línea sólida tenue */
    cursor: pointer;
    position: relative;
}

.spell-corrected {
    text-decoration: underline;
    text-decoration-color: #00ff00;
    text-decoration-style: solid;
}

.spell-ignored {
    text-decoration: none;
}

/* Overlay para marcado visual de errores ortográficos */
.spell-checker-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1; /* CAMBIO: Reducido de 10 a 1 */
    overflow: visible;
}

.spell-error-mark {
    position: absolute;
    pointer-events: auto;
    cursor: pointer;
    border-bottom: 1px solid rgba(255, 0, 0, 0.3); /* ← CAMBIO: Línea sólida tenue */
    background: transparent;
    display: block;
    height: 20px;
    min-width: 20px;
    z-index: 1;
}

/* Menú contextual con sugerencias de corrección ortográfica */
.spell-suggestions-menu {
    background: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    padding: 4px 0;
    min-width: 150px;
    max-width: 250px;
    font-family: 'Roboto', sans-serif;
    font-size: 14px;
    z-index: 10000;
}

.spell-suggestion-option {
    padding: 8px 16px;
    cursor: pointer;
    transition: background-color 0.2s ease;
    color: #333;
}

.spell-suggestion-option:hover {
    background-color: #f5f5f5;
}

.spell-suggestion-option.ignore-option {
    border-top: 1px solid #e0e0e0;
    color: #666;
    font-style: italic;
}

.spell-suggestion-option.ignore-option:hover {
    background-color: #fff3cd;
}

/* Contador flotante que muestra el número de errores ortográficos encontrados */
.spell-error-count {
    position: fixed;
    bottom: 80px;
    right: 20px;
    background: #ff4444;
    color: white;
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    z-index: 1000;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

/* Asegurar que esté oculto también en pantallas muy pequeñas */
@media (max-width: 480px) {
    .spell-error-count {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }
}

/* ========== MODAL INTERACTIVO DE CORRECCIÓN ORTOGRÁFICA ========== */
/* Estilos para el modal personalizado que permite aplicar correcciones */
.suggestion-btn {
    transition: all 0.2s ease;
}

.suggestion-btn:hover {
    background: #0056b3 !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.ignore-btn {
    transition: all 0.2s ease;
}

.ignore-btn:hover {
    background: #5a6268 !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.error-item {
    transition: all 0.3s ease;
}

.error-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    border-color: #F1928D !important;
}

/* Modal principal del corrector ortográfico con fondo gris y animaciones */
.spell-modal {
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

.spell-modal.show {
    opacity: 1;
    visibility: visible;
}

/* Ocultar modal temporalmente durante confirmaciones de SweetAlert2 para evitar conflictos de z-index */
.spell-modal.confirmation-mode {
    z-index: 1;
    opacity: 0.3;
    pointer-events: none;
}

.spell-modal-content {
    background: #f5f5f5;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    max-width: 700px;
    width: 90%;
    max-height: 80vh;
    overflow: hidden;
    transform: scale(0.9);
    transition: transform 0.3s ease;
}

.spell-modal.show .spell-modal-content {
    transform: scale(1);
}

.spell-modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f5f5f5;
}

.spell-modal-header h3 {
    margin: 0;
    color: #1f2937;
    font-size: 18px;
    font-weight: 600;
}

.spell-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #6b7280;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s ease;
}

.spell-modal-close:hover {
    background: #e5e7eb;
    color: #374151;
}

.spell-modal-body {
    padding: 24px;
    max-height: 400px;
    overflow-y: auto;
}

.spell-errors-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.spell-error-item {
    padding: 16px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #f5f5f5;
    transition: all 0.2s ease;
}

.spell-error-item:hover {
    border-color: #F1928D;
    box-shadow: 0 2px 8px rgba(241, 146, 141, 0.1);
}

.spell-error-word {
    font-size: 16px;
    font-weight: 600;
    color: #dc2626;
    margin-bottom: 8px;
}

.spell-error-suggestions {
    margin-bottom: 12px;
}

.spell-error-suggestions-label {
    font-size: 12px;
    color: #6b7280;
    font-weight: 500;
    margin-bottom: 6px;
    display: block;
}

.spell-suggestion-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.spell-suggestion-btn {
    background-color: #F1928D;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.spell-suggestion-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.spell-suggestion-btn:hover::before {
    left: 100%;
}

.spell-suggestion-btn:hover {
    background-color: #e07a6b;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(241, 146, 141, 0.3);
}

.spell-ignore-btn {
    background-color: #6b7280;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.spell-ignore-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.spell-ignore-btn:hover::before {
    left: 100%;
}

.spell-ignore-btn:hover {
    background-color: #4b5563;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(107, 114, 128, 0.3);
}

.spell-modal-footer {
    padding: 20px 24px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    background: #f5f5f5;
}

/* Botones del modal con diseño consistente usando el estilo semi-round del editor */
.spell-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.spell-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.spell-btn:hover::before {
    left: 100%;
}

.spell-btn-primary {
    background-color: #F1928D;
    color: white;
}

.spell-btn-primary:hover {
    background-color: #e07a6b;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(241, 146, 141, 0.3);
}

.spell-btn-secondary {
    background-color: #6b7280;
    color: white;
}

.spell-btn-secondary:hover {
    background-color: #4b5563;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(107, 114, 128, 0.3);
}

.spell-btn-success {
    background-color: #10b981;
    color: white;
}

.spell-btn-success:hover {
    background-color: #059669;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
}

/* Forzar visibilidad del botón "Aplicar todas las correcciones" para evitar problemas de CSS */
#spell-apply-all {
    display: inline-block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

/* ========== MODO OSCURO DEL CORRECTOR ORTOGRÁFICO ========== */
/* Adaptación de colores para el tema oscuro del sitio */
body.dark .spell-modal-content {
    background: #363636;
    color: #f9fafb;
}

body.dark .spell-modal-header {
    background: #363636;
    border-bottom-color: #374151;
}

body.dark .spell-modal-header h3 {
    color: #f9fafb;
}

body.dark .spell-modal-close {
    color: #9ca3af;
}

body.dark .spell-modal-close:hover {
    background: #374151;
    color: #f9fafb;
}

body.dark .spell-error-item {
    background: #363636;
    border-color: #374151;
}

body.dark .spell-error-item:hover {
    border-color: #F1928D;
}

body.dark .spell-error-word {
    color: #fca5a5;
}

body.dark .spell-error-suggestions-label {
    color: #9ca3af;
}

body.dark .spell-modal-footer {
    background: #363636;
    border-top-color: #374151;
}

/* Modo oscuro */
body.dark .spell-suggestions-menu {
    background: #2d2d2d;
    border-color: #555;
    color: #fff;
}

body.dark .spell-suggestion-option {
    color: #fff;
}

body.dark .spell-suggestion-option:hover {
    background-color: #404040;
}

body.dark .spell-suggestion-option.ignore-option {
    border-top-color: #555;
    color: #ccc;
}

body.dark .spell-suggestion-option.ignore-option:hover {
    background-color: #4a3c00;
}

/* Menú contextual con sugerencias de corrección ortográfica */
.spell-suggestions-menu {
    background: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    padding: 4px 0;
    min-width: 150px;
    max-width: 250px;
    font-family: 'Roboto', sans-serif;
    font-size: 14px;
    z-index: 10000;
}

.spell-suggestion-option {
    padding: 8px 16px;
    cursor: pointer;
    transition: background-color 0.2s ease;
    color: #333;
}

.spell-suggestion-option:hover {
    background-color: #f5f5f5;
}

.spell-suggestion-option.ignore-option {
    border-top: 1px solid #e0e0e0;
    color: #666;
    font-style: italic;
}

.spell-suggestion-option.ignore-option:hover {
    background-color: #fff3cd;
}

@media only screen and (min-width: 360px) and (max-width: 1023px) {
        .container__crear__articulo {
            margin-bottom: 130px !important;
        }

        .writing-mode {
            margin-top: 80px !important;
        }
    }
    
body.driver-js-show-overlay {
    overflow: hidden !important;
    height: 100vh !important;
}

.driver-js-overlay {
    z-index: 999998 !important;
    pointer-events: none !important;
}

.driver-js-overlay .driver-js-highlighted-element {
    pointer-events: auto !important;
}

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
    display: flex !important;
    flex-direction: column !important;
    overflow: visible !important;
    position: fixed !important;
    pointer-events: auto !important;
}

@media (max-width: 480px) {
    .driver-popover {
        max-width: calc(100vw - 30px) !important;
        padding: 20px 18px 16px 18px !important;
        border-radius: 20px !important;
    }
    
    .driver-popover-title {
        font-size: 1.1rem !important;
        margin-bottom: 8px !important;
    }
    
    .driver-popover-description {
        font-size: 0.75rem !important;
        margin-bottom: 30px !important;
        line-height: 1.4 !important;
    }
    
    .driver-popover-done-btn,
    .driver-popover-next-btn,
    .driver-popover-prev-btn {
        padding: 6px 16px !important;
        font-size: 12px !important;
    }
}

body.driver-js-show-overlay header, 
body.driver-js-show-overlay .perfil-titulo,
body.driver-js-show-overlay .challenge-banner {
    z-index: 1 !important; 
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

.driver-popover-wrapper {
    position: fixed !important;
    z-index: 1000000 !important;
    pointer-events: auto !important;
}

.driver-popover-footer {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    position: relative !important;
    margin-top: 0 !important;
    pointer-events: auto !important;
    flex-direction: row !important;
    width: 100% !important;
}

.driver-popover-navigation-btns {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    gap: 10px !important;
    order: 0 !important;
}

.driver-popover-navigation-btns .driver-popover-prev-btn {
    order: 1 !important;
}

.driver-popover-navigation-btns .driver-popover-next-btn {
    order: 2 !important;
}

.driver-popover-done-btn {
    background-color: #F1928D !important;
    color: #ffffff !important;
    border-radius: 50px !important;
    padding: 8px 20px !important;
    font-weight: 700 !important;
    border: none !important;
    text-shadow: none !important;
    cursor: pointer !important;
    pointer-events: auto !important;
    position: relative !important;
    z-index: 1000001 !important;
    font-size: 14px !important;
    flex-shrink: 0 !important;
}

.driver-popover-next-btn {
    background-color: #F1928D !important;
    color: #ffffff !important;
    border-radius: 50px !important;
    padding: 8px 20px !important;
    font-weight: 700 !important;
    border: none !important;
    text-shadow: none !important;
    cursor: pointer !important;
    pointer-events: auto !important;
    position: relative !important;
    z-index: 1000001 !important;
    font-size: 14px !important;
    flex-shrink: 0 !important;
}

.driver-popover-prev-btn {
    background: transparent !important;
    color: #ffffff !important; 
    border: none !important;
    font-weight: 700 !important; 
    opacity: 1 !important;
    text-shadow: none !important;
    cursor: pointer !important;
    pointer-events: auto !important;
    position: relative !important;
    z-index: 1000001 !important;
    font-size: 14px !important;
    padding: 8px 12px !important;
    flex-shrink: 0 !important;
}

.driver-popover-close-btn {
    color: #aaaaaa !important;
    cursor: pointer !important;
    pointer-events: auto !important;
    position: absolute !important;
    top: 15px !important;
    right: 15px !important;
    z-index: 1000001 !important;
    width: auto !important;
    height: auto !important;
    padding: 0 !important;
    margin: 0 !important;
    background: none !important;
    border: none !important;
    font-size: 20px !important;
    line-height: 1 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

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

.driver-js-active-element {
    box-shadow: 0 0 25px rgba(241, 146, 141, 0.5) !important;
    z-index: 1000001 !important;
    position: relative !important;
}

.driver-js-highlighted-element {
    z-index: 1000001 !important;
    position: relative !important;
}

body:not(.dark) .driver-popover {
    background-color: #ffffff !important;
    color: #333333 !important;
    box-shadow: 0 0 0 2px #F1928D, 0 10px 40px rgba(0,0,0,0.15) !important;
}

body:not(.dark) .driver-popover-title {
    color: #212121 !important;
}

body:not(.dark) .driver-popover-description {
    color: #555555 !important;
}

body:not(.dark) .driver-popover-prev-btn {
    color: #F1928D !important; 
}

body:not(.dark) .custom-driver-dot {
    background-color: #d1d1d1 !important;
}
</style>
<div id="contenido-loader" class="cargando-message">
    <div class="loader-content">
        <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
        <span>Cargando... <div class="loader"></div></span>
    </div>
</div>
<div id="contenido" class="hidden-contenido">
<main v-show="esUsuarioActivo" style="display: flex; flex-direction: column; align-items: center; margin-top:101px; " 
id="app-crear-articulo" 
:class="'todo' + (this.showModal ? ' modal-open' : '') + (this.isWriting ? ' writing-mode' : '')"
v-cloak>

    <div class="perfil-titulo" style="z-index: 2;">
        <h1>Mi Blogui<span>.</span></h1>
        <div class="perfil-separador"></div>
    </div>
    <?php include_once $ref_rel . "menu-lateral.php"; ?>
    <section class="container__crear__articulo">

        <!-- ========== SECCIÓN DE CHALLENGES ========== -->
        <div class="challenges-section" v-show="!challengesSectionHidden">
            <!-- Si no está inscrito a ningún challenge -->
            <div v-if="userChallenges.length === 0" class="no-challenges">
                <p class="no-challenges-text">
                    ¿No sabes qué escribir? Revisa nuestros 
                    <a href="./challenges" class="challenges-link">Blogui Challenges</a> 
                    para inspirarte
                </p>
                <button class="close-challenges-btn" @click="hideChallengesSection" title="Ocultar">
                    ×
                </button>
            </div>
            
            <!-- Si está inscrito a challenges -->
            <div v-else class="user-challenges">
                <div class="challenges-content">
                    <p class="challenges-label">Estás participando en:</p>
                    <div class="challenge-tags">
                        <span 
                            v-for="challenge in userChallenges" 
                            :key="challenge.ID"
                            class="challenge-tag"
                            :title="challenge.DESCRIPCION"
                            data-toggle="tooltip"
                            data-placement="top"
                        >
                            {{ challenge.TAG }}
                        </span>
                    </div>
                </div>
                <button class="close-challenges-btn" @click="hideChallengesSection" title="Ocultar">
                    ×
                </button>
            </div>
            
            <!-- Si el artículo ya participa en un challenge -->
            <div v-if="articleChallenge" class="article-challenge">
                <p class="article-challenge-text">
                    Este artículo está publicado en el Challenge 
                    <span class="challenge-tag">{{ articleChallenge.TAG }}</span>
                </p>
            </div>
        </div>

        <textarea class="font-tinos articulo__input articulo__input_titulo" style="padding: 5px 15px; margin: 0px; min-height: 1em;" maxlength="140" placeholder="Título de tu Blogui aquí" v-model="articulo.titulo" rows="1" @input="autoResize($event)"></textarea>
        <!--<div style="height: 20px;"></div>-->
        <!-- <div class="perfil-separador"></div> -->
        <!-- <div v-if="textareaRows >= 2" style="height: 10px;"></div> -->
        <textarea class="font-tinos articulo__input articulo__input_titulo articulo__descripcion caja_descipcion" style="padding: 15px; margin: 0px; height: 2em;" maxlength="255" placeholder="Breve descripción de tu Blogui aquí" v-model="articulo.descripcion" rows="1" @input="autoResize($event)"></textarea>
        <!-- <div class="perfil-separador"></div> -->
        <!-- <div style="height: 20px;"></div> -->
        <div class="contText" id="contText">
            <div id="editor" class="font-tinos articulo__input articulo__descripcion margen-lista" contenteditable="true" spellcheck="false" data-placeholder="Empieza a escribir tu blogui aquí; tu mejor anécdota es una excelente idea para un blogui."></div>
        </div>
      
        <!-- ========== MODAL DE CORRECCIÓN ORTOGRÁFICA ========== -->
        <!-- Modal personalizado que permite revisar y corregir errores ortográficos -->
        <div id="spell-checker-modal" class="spell-modal" style="display: none;">
            <div class="spell-modal-content">
                <div class="spell-modal-header">
                    <h3 id="spell-modal-title">Errores ortográficos encontrados</h3>
                    <button id="spell-modal-close" class="spell-modal-close">&times;</button>
                </div>
                <div class="spell-modal-body">
                    <div id="spell-errors-list" class="spell-errors-list">
                        <!-- Los errores se cargarán aquí dinámicamente -->
                    </div>
                </div>
                <div class="spell-modal-footer">
                    <button id="spell-apply-all" class="spell-btn spell-btn-primary">
                        <span class="icon-button">
                            Aplicar todas las correcciones
                        </span>
                    </button>
                    <button id="spell-ignore-all" class="spell-btn spell-btn-secondary">
                        <span class="icon-button">
                            Ignorar todos
                        </span>
                    </button>
                    <button id="spell-modal-close-btn" class="spell-btn spell-btn-primary">
                        <span class="icon-button">
                            Cerrar
                        </span>
                    </button>
                </div>
            </div>
        </div>
        <!-- ========== FIN DEL MODAL DE CORRECCIÓN ORTOGRÁFICA ========== -->

        <div class="editor-buttons">
            <button @click="validarYProcesar(0)" class="semi-round" href="<?php echo $ref_rel ?>">
                <span class="icon-button">
                    Borrador
                </span>
            </button>
            <button @click="validarYProcesar(1)" id="publicar" class="semi-round" style="background-color: rgb(231 112 105); color: #CCCCCC" href="<?php echo $ref_rel ?>">
                <span class="icon-button" style="color:#fff;">
                    Publicar
                </span>
            </button>
            <button @click="validarYProcesar(-1)" class="semi-round" href="<?php echo $ref_rel ?>">
                <span class="icon-button">
                    Programar
                </span>
            </button>
            <button @click="revisarOrtografia" class="semi-round" style="background-color: #F1928D; color: #CCCCCC" href="<?php echo $ref_rel ?>">
                <span class="icon-button" style="color:#fff;">
                    <i class="fas fa-spell-check"></i> Revisar
                </span>
            </button>
        </div>
    </section>
        
        <div v-if="this.showModal" class="view-programar" :class="{ 'modal-ready': showModal }">
            <div class="card-programar">
                <p class="title">Programar Publicación</p>
                <p class="descripcion">¡Prepara tus ideas y compártelas con el mundo! <br>
                    Con la programación de publicaciones, puedes liberarte para enfocarte en crear más contenido mientras tu blogui sigue creciendo. </p>
                    <div class="inputs-programar">
                        <input type="date" v-model="strFecha">
                        <select v-model="strHora">
                            <option value="" disabled selected>Hora</option>
                            <option v-for="hora in listaHoras" :key="hora" :value="hora">{{ hora }}</option>
                        </select>
                    </div>
                <div class="buttons-programar">
                    <input v-on:click="disposeModal" class="large-button semi-round" type="button" value="Cancelar" />
                    <input v-on:click="guardarBlog(-1)" class="large-button semi-round" type="button" value="Programar" style="background-color: #F1928D;" />
                </div>
            </div>
        </div>
        <modal-extra-data :call-back="callBackExtraData"/>

    <!-- <select v-model="strHora">
                    <option value="" disabled selected>Hora</option>
                    <option v-for="hora in listaHoras" :key="hora" :value="hora">{{ hora }}</option>
                </select>
            </div>
            <div class="buttons-programar">
                <input v-on:click="disposeModal" class="large-button semi-round" type="button" value="Cancelar" />
                <input v-on:click="guardarBlog(-1)" class="large-button semi-round" type="button" value="Programar" style="background-color: #F1928D;" />
            </div>
        </div>
    </div> -->
    
    <!-- ========== DRIVER.JS PARA TUTORIAL INTERACTIVO ========== -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css"/>
    <script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>
</main>
</div>

<!-- ========== SCRIPTS FUERA DEL TEMPLATE DE VUE ========== -->
<script type="module" src="<?php echo $ref_rel ?>assets/js/simple_compresor.js"></script>
<script type="module" src="<?php echo $ref_rel ?>assets/js/editor.js"></script>
<!-- ========== SCRIPT DEL CORRECTOR ORTOGRÁFICO ========== -->
<!-- Integración del corrector ortográfico con diccionarios Hunspell -->
<script type="module" src="<?php echo $ref_rel ?>assets/js/nspell.js"></script>
<script>
    window.ID_GRUPO_ACTUAL = <?php echo $id_grupo; ?>;
</script>

<?php include_once $ref_rel . "extra-data.php"; ?>
