<style>
    .etiqueta-no-verificado {
        background-color: #6c757d;
        color: white;
        border: 1px solid #5a6268;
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

    .body__comentario * {
        font-size: 14px !important;
    }

    .dark .sidebar__crear svg {
        fill: #F1928D;
    }

    .extract-del svg {
        fill: #F2EFE6 !important;
        stroke: #8c8a8a !important;
    }

    .dark.extract-del svg {
        fill: #F2EFE6 !important;
        stroke: #8c8a8a !important;
    }

    .blogui-thread {
        position: relative !important;
        margin-left: 10px;
        width: 100%;
        box-shadow: none;
        padding: 10px 0 0 0 !important;
    }

    .ck-placeholder {
        text-overflow: ellipsis;
        overflow: hidden;
    }

    /* Placeholder visual */
    .ck-placeholder::before {
        font-size: 14px !important;
    }

    @media (max-width: 768px) {
        .ck-placeholder::before {
            font-size: 12px !important;
        }
    }

    .sidebar__form__input {
        min-height: 22px !important;
        max-height: none !important;
        overflow: visible !important;
        resize: none !important;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .editor-custom-style p,
    .editor-custom-style ul,
    .editor-custom-style ol,
    .editor-custom-style li,
    .editor-custom-style,
    .editor-custom-style strong {
        font-size: 14px !important;
        margin: 2px !important;
    }

    .body__comentario {
        word-break: break-word;
        white-space: pre-wrap;
    }

    /* NUEVOS ESTILOS PARA EL REDISEÑO */
    .comentario-acciones {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
        z-index: 10;
    }

    .like-button {
        display: flex;
        align-items: center;
        gap: 5px;
        text-decoration: none;
        color: inherit;
        padding: 5px 8px;
        border-radius: 20px;
        transition: background-color 0.2s;
    }

    .like-button:hover {
        background-color: rgba(241, 146, 141, 0.1);
    }

    .liked:hover path {
        fill: #f1928d !important;
        stroke: #f1928d !important;
    }

    .dark .liked:hover path {
        fill: #f1928d !important;
        stroke: #f1928d !important;
    }

    .like-button.liked:hover {
        background-color: rgba(241, 146, 141, 0.2);
    }

    .dropdown-toggle__tres_puntos {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 40px !important;
        height: 40px !important;
        border-radius: 50% !important;
        border: 1px solid rgba(0, 0, 0, 0.2) !important;
        background: rgba(169, 169, 169, 1) !important;
        color: #ffffff !important;
        cursor: pointer !important;
        transition: border-color 0.2s ease, background 0.2s ease, color 0.2s ease, transform 0.2s ease !important;
        padding: 0 !important;
    }

    .dropdown-toggle__tres_puntos:hover,
    .dropdown-toggle__tres_puntos:focus-visible,
    .dropdown-toggle__tres_puntos[aria-expanded="true"] {
        border-color: rgba(245, 125, 118, 0.6) !important;
        background: rgba(245, 125, 118, 0.18) !important;
        color: #ffffff !important;
        outline: none !important;
    }

    .dropdown-toggle__tres_puntos svg {
        fill: currentColor !important;
        width: 20px !important;
        height: 20px !important;
    }

    .dark .dropdown-toggle__tres_puntos {
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        background: rgba(17, 18, 26, 0.45) !important;
        color: #f5f5f7 !important;
    }

    .dark .dropdown-toggle__tres_puntos:hover,
    .dark .dropdown-toggle__tres_puntos:focus-visible,
    .dark .dropdown-toggle__tres_puntos[aria-expanded="true"] {
        border-color: rgba(245, 125, 118, 0.6) !important;
        background: rgba(245, 125, 118, 0.18) !important;
        color: #ffffff !important;
        outline: none !important;
    }

    .dropdown-menu__tres_puntos {
        position: absolute !important;
        top: calc(100% + 8px) !important;
        right: 0 !important;
        background: #ffffff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        min-width: 140px !important;
        z-index: 999999 !important;
        margin-top: 0 !important;
        animation: fadeInUp 0.2s ease-out !important;
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        overflow: hidden !important;
        padding: 10px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 4px !important;
    }

    .dark .dropdown-menu__tres_puntos {
        background: rgba(20, 20, 24, 0.94) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 14px !important;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45) !important;
    }

    .pink-article .dropdown-menu__tres_puntos,
    .dark .pink-article .dropdown-menu__tres_puntos {
        background: #ffffff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
    }


    .dropdown__comentario {
        position: relative;
        display: inline-block;
        z-index: 1000;
    }

    .dropdown-item {
        display: flex !important;
        /* Cambiar a flexbox para mejor alineación */
        align-items: center !important;
        /* Centrar verticalmente */
        padding: 8px 12px;
        text-decoration: none;
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.2s;
        font-size: 14px;
        cursor: pointer;
        background: white;
        font-weight: 650;
        gap: 8px !important;
        /* Espacio consistente entre icono y texto */
        border-radius: 10px !important;
        color: #363636 !important;
    }

    .dropdown-item:hover {
        background-color: rgb(235, 235, 235) !important;
    }

    .dropdown-item svg {
        fill: none !important;
        stroke: #333333 !important;
    }

    .dropdown-item .lucide-flag {
        fill: #333333 !important;
        stroke: #333333 !important;
    }

    .dark .dropdown-item {
        color: #ffffff !important;
        background: transparent !important;
        border-bottom: none !important;
    }

    .dark .blogui-comentario .dropdown-item {
        color: #ffffff !important;
    }

    .dark .blogui-comentario .content__comentario .dropdown-item {
        color: #ffffff !important;
    }

    .dark .dropdown-menu__tres_puntos .dropdown-item {
        color: #ffffff !important;
    }

    .dark .dropdown-item:last-child {
        border-bottom: none !important;
    }

    .dark .dropdown-item:hover,
    .dark .dropdown-item:focus-visible {
        background: rgba(245, 125, 118, 0.18) !important;
        color: #ffffff !important;
        outline: none !important;
    }

    .dark .dropdown-item svg,
    .dark .dropdown-item .lucide-flag {
        stroke: #ffffff !important;
        fill: none !important;
        color: #ffffff !important;
    }

    .dark .blogui-comentario .content__comentario .dropdown-item {
        color: #ffffff !important;
    }

    .pink-article .dropdown-item .lucide-flag,
    .dark .pink-article .dropdown-item .lucide-flag,
    .pink-article .dropdown-item svg.lucide-flag,
    .dark .pink-article .dropdown-item svg.lucide-flag,
    .pink-article .dropdown-menu__tres_puntos .dropdown-item .lucide-flag,
    .dark .pink-article .dropdown-menu__tres_puntos .dropdown-item .lucide-flag {
        fill: #333333 !important;
        stroke: #333333 !important;
        color: #333333 !important;
    }

    .pink-article .dropdown-item,
    .dark .pink-article .dropdown-item {
        color: #363636 !important;
        background: white !important;
        border-bottom: 1px solid #f0f0f0 !important;
    }

    .pink-article .dropdown-item:last-child,
    .dark .pink-article .dropdown-item:last-child {
        border-bottom: 1px solid #f0f0f0 !important;
    }

    .pink-article .dropdown-item:hover,
    .pink-article .dropdown-item:focus-visible,
    .dark .pink-article .dropdown-item:hover,
    .dark .pink-article .dropdown-item:focus-visible {
        background-color: rgb(235, 235, 235) !important;
    }

    .pink-article .dropdown-item .lucide-flag,
    .dark .pink-article .dropdown-item .lucide-flag,
    .pink-article .dropdown-item svg.lucide-flag,
    .dark .pink-article .dropdown-item svg.lucide-flag {
        fill: #333333 !important;
        stroke: #333333 !important;
        color: #333333 !important;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .menu-icon {
        width: 14px;
        height: 14px;
        fill: #333333 !important;
        flex-shrink: 0;
    }

    /* Estilos para los modales de likes de comentarios */
    .likes-preview-tooltip-comentario::after {
        content: '';
        position: absolute;
        top: -6px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 6px solid transparent;
        border-right: 6px solid transparent;
        border-bottom: 6px solid white;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 20px;
        max-width: 550px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
    }

    .usuario-like-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.2s;
    }

    .usuario-like-item:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }

    .usuario-foto {
        width: 40px;
        height: 40px;
        border-radius: 4px;
        overflow: hidden;
    }

    .usuario-foto img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Asegurar que el contenedor de comentarios no tape los tooltips */
    .comentarios-mostrar {
        position: relative;
        z-index: 1;
        overflow: visible;
    }

    .content__comentario {
        position: relative;
        overflow: visible !important;
    }

    /* Asegurar que el contenedor de likes tenga el contexto de posicionamiento correcto */
    .likes-container {
        position: relative;
    }

    /* Asegurar que el preview aparezca por encima de todo */
    .likes-preview-tooltip-comentario {
        position: absolute;
        z-index: 999999;
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        min-width: 200px;
        max-width: 300px;
        pointer-events: none;
    }

    /* Asegurar que el modal aparezca por encima de todo */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Prevenir que el contenedor de comentarios crezca cuando aparece el preview */
    .comentarios-mostrar {
        overflow: visible !important;
    }

    .content__comentario {
        overflow: visible !important;
    }

    /* Asegurar que el contenedor de likes permita overflow */
    .likes-container {
        position: relative;
        overflow: visible !important;
    }

    /* Asegurar que el contenedor padre de comentarios permita overflow */
    #section-comentarios-art {
        overflow: visible !important;
    }

    .comentarios-container {
        overflow: visible !important;
    }

    .blogui-comentario {
        overflow: visible !important;
    }

    .blogui-mention-box {
        position: fixed;
        z-index: 999999;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 14px 28px rgba(0, 0, 0, .15);
        overflow: hidden;
        min-width: 300px;
        max-width: 300px;
        max-height: 220px;
        overflow-y: auto;
        padding: 4px;
    }

    .blogui-mention-item,
    .blogui-mention-item * {
        cursor: pointer;
        user-select: none;
    }

    .blogui-mention-item:hover {
        background: #f3f4f6;
    }


    .blogui-mention-item+.blogui-mention-item {
        border-top: 3px solid #e5e7eb;
    }

    .blogui-mention-item.active {
        background: #f3f4f6;
    }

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

    .blogui-mention-title {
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

    .blogui-mention-item .blogui-mention {
        font-weight: bold !important;
        text-decoration: underline !important;
        font-size: 14px !important;
        line-height: 1.3 !important;
        color: #666666;
    }

    .blogui-mention-item {
        display: grid !important;
        grid-template-columns: 32px 1fr;
        grid-template-rows: auto auto;
        column-gap: 10px;
        row-gap: 6px !important;
        align-items: center;
        padding: 10px 12px !important;
        background: #ffffff;
    }

    .blogui-mention-id {
        display: none !important;
        visibility: hidden !important;
        font-size: 0 !important;
        line-height: 0 !important;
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

    .blogui-comentario .content__comentario .body__comentario a,
    .blogui-comentario .content__comentario .body__comentario a:visited {
        color: #F1928D !important;
        font-weight: 700;
        text-decoration: none !important;
    }

    .container-comentar .sidebar__form__input a,
    .container-comentar .sidebar__form__input a:visited {
        color: #F1928D !important;
        font-weight: 700;
        text-decoration: none !important;
        text-underline-offset: 2px;
    }

    .highlighted a,
    .highlighted a:visited {
        color: #fff !important;
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .blogui-mention-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 8px 12px;
    }

    .blogui-mention-avatar {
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
        font-size: 12px;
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

    .blogui-mention-followers svg {
        opacity: .8 !important;
    }

    .blogui-mention-followers .followers-number {
        font-size: 10px;
    }

    .blogui-comentario .content__comentario #editor-container-main a,
    .blogui-comentario .content__comentario .cont-com-txt a {
        text-decoration: none !important;
        color: #F1928D !important;
    }

    .comentarios-mostrar .insignia-verificado text {
        font-size: 270px !important;
    }

    .report-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .5);
        backdrop-filter: blur(2px);
        z-index: 1000;
    }


    .pink-article .dropdown-toggle__tres_puntos {
        border: 1px solid rgba(0, 0, 0, 0.15) !important;
        background: rgba(255, 255, 255, 0.6) !important;
        color: #333333 !important;
    }

    .pink-article .dropdown-toggle__tres_puntos:hover,
    .pink-article .dropdown-toggle__tres_puntos:focus-visible,
    .pink-article .dropdown-toggle__tres_puntos[aria-expanded="true"] {
        border-color: rgba(241, 146, 141, 0.6) !important;
        background: rgba(241, 146, 141, 0.18) !important;
        color: #333333 !important;
    }

    .pink-article .dropdown-toggle__tres_puntos svg {
        fill: currentColor !important;
    }

    .pink-article .dropdown-toggle__tres_puntos svg path,
    .pink-article .dropdown-toggle__tres_puntos svg circle {
        fill: currentColor !important;
        stroke: none !important;
    }

    .dark .pink-article .dropdown-toggle__tres_puntos {
        border: 1px solid rgba(0, 0, 0, 0.15) !important;
        background: rgba(255, 255, 255, 0.6) !important;
        color: #333333 !important;
    }

    .dark .pink-article .dropdown-toggle__tres_puntos:hover,
    .dark .pink-article .dropdown-toggle__tres_puntos:focus-visible,
    .dark .pink-article .dropdown-toggle__tres_puntos[aria-expanded="true"] {
        border-color: rgba(241, 146, 141, 0.6) !important;
        background: rgba(241, 146, 141, 0.18) !important;
        color: #333333 !important;
    }

    /* Estilos para modo dark y colores */


    .report-textarea::placeholder {
        color: #999999 !important;
    }

    .dark .report-textarea::placeholder {
        color: #666666 !important;
    }

    /* Estilos responsive para modal de reporte */
    @media (max-width: 768px) {
        .dropdown-toggle__tres_puntos {
            width: 34px !important;
            height: 34px !important;
        }

        .dropdown-toggle__tres_puntos svg {
            width: 20px !important;
            height: 20px !important;
        }

        .report-textarea {
            min-height: 80px !important;
            font-size: 14px !important;
        }

        .report-buttons {
            gap: 6px !important;
        }

        .report-buttons button {
            padding: 10px 12px !important;
            font-size: 14px !important;
        }
    }





    .btn {
        min-width: 120px;
        padding: 12px 20px;
        border-radius: 10px;
        border: 1px solid transparent;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        cursor: pointer;
        transition: all .2s ease;
    }

    .btn.ghost {
        background: transparent;
        border-color: rgba(255, 255, 255, .14);
    }

    .btn.primary {
        background: #f1928d;
        color: #fff;
        border: none;
    }

    .btn.primary:hover {
        background: #e67b77;
    }

    .btn[disabled] {
        opacity: .5;
        cursor: not-allowed;
    }

    input.report-radio {
        -webkit-appearance: none;
        appearance: none;
        background-color: transparent;
        margin: 0;
        width: 20px;
        height: 20px;
        border: 2px solid #888;
        border-radius: 50%;
        display: grid;
        place-content: center;
        transition: border-color 0.2s ease;
    }

    input.report-radio::before {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 50%;
        transform: scale(0);
        transition: transform 0.2s ease-in-out;
        background-color: #f1928d;
    }

    input.report-radio:checked {
        border-color: #f1928d;
    }

    input.report-radio:checked::before {
        transform: scale(1);
    }

    .report-option:hover input.report-radio {
        border-color: #f1928d;
    }

    .report-option.selected {
        border-color: #f1928d;
    }
</style>
<?php if (!isset($_REQUEST["edit"]) || $_REQUEST["edit"] == 'false' || $_REQUEST["edit"] == null): ?>
    <style>
        button.ck.ck-button.ck-block-toolbar-button {
            display: none !important;
        }
    </style>
<?php endif ?>
<!-- ========= comentarios sin sesión ===================== -->
<?php if (isset($_SESSION["login_blogui"]) && $_SESSION["login_blogui"] == false): ?>
    <template id="blogui-comentario">
        <section class="blogui-comentario blogui-scroll" :class="this.side_open === 0 ? 'none' : 'fadeRightIn'">
            <!--<aside class="sidebar__crear">
                <div class="sidebar__close-btn">
                    <a @click="closeComents()" style="cursor:pointer">
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6.65 5.00032L9.74364 1.90668C10.0855 1.56487 10.0855 1.0107 9.74364 0.669423L9.33122 0.257002C8.9893 -0.0849196 8.43513 -0.0849196 8.09385 0.257002L5.00032 3.35053L1.90668 0.256361C1.56487 -0.0854537 1.0107 -0.0854537 0.669423 0.256361L0.256361 0.668782C-0.0854537 1.0107 -0.0854537 1.56487 0.256361 1.90615L3.35053 5.00032L0.257002 8.09385C-0.0849196 8.43577 -0.0849196 8.98994 0.257002 9.33122L0.669423 9.74364C1.01124 10.0855 1.5654 10.0855 1.90668 9.74364L5.00032 6.65L8.09385 9.74364C8.43577 10.0855 8.98994 10.0855 9.33122 9.74364L9.74364 9.33122C10.0855 8.9893 10.0855 8.43513 9.74364 8.09385L6.65 5.00032Z" />
                        </svg>
                    </a>
                </div>
            </aside>-->
            <div v-for="coment in comentarios" class="content__comentario">
                <div class="header__comentario">
                    <div class="user-info">
                        <div class="user-info__left">
                            <img :src="ref_rel + 'assets/images/perfil.png'" alt="">
                        </div>
                        <div class="user-info__right" @click="showUser(coment.AUTHOR)" style="cursor:pointer">
                            <p>{{ coment.NOMBRE }}</p>
                            <svg v-if="coment.INSIGNIA == 1" class="insignia-verificado" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 600 600" style="height: 18px; margin-left: 4px; vertical-align: middle;">
                                <circle fill="#F2928E" cx="300" cy="300" r="254.33" />
                                <text fill="#fff" font-family="Roboto-Black, Roboto" font-size="270" font-weight="800"
                                    transform="translate(125.41 383.06)">FG</text>
                            </svg>
                            <span v-else-if="coment.VERIFICADO !== 1 && coment.VERIFICADO !== '1'"
                                class="etiqueta-no-verificado">
                                No verificado
                            </span>
                            <p>{{ coment.FECHA_MODIFICACION | formatTimeToRemaining }}</p>
                        </div>
                    </div>
                </div>
                <div class="body__comentario" v-html="coment.CONTENIDO">
                </div>
            </div>
        </section>
    </template>
<?php endif ?>
<!-- ========= comentarios con sesión iniciada ===================== -->
<template id="blogui-comentario">
    <aside class="sidebar__crear blogui-scroll">
        <span v-if="showHeader && !isThread" id="comentar-container">
            <div class="container-comentar" id="editorMain">
                <div class="user-com">
                    <div class="user-photo">
                        <img :src="SesionUsuarioFoto()" alt="">
                    </div>
                    <div class="user-info-com">
                        <p class="com-nombre">
                            {{ usuario_sesion && usuario_sesion.NOMBRE ? usuario_sesion.NOMBRE : 'Anonimo' }}
                            <svg v-if="usuario_sesion && usuario_sesion.INSIGNIA == 1" class="insignia-verificado"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600"
                                style="height: 22px; margin-left: 4px; vertical-align: middle;">
                                <circle fill="#F2928E" cx="300" cy="300" r="254.33" />
                                <text fill="#fff" font-family="Roboto-Black, Roboto" font-size="284.23"
                                    font-weight="800" transform="translate(125.41 383.06)">FG</text>
                            </svg>
                            <span
                                v-else-if="usuario_sesion && usuario_sesion.VERIFICADO !== 1 && usuario_sesion.VERIFICADO !== '1'"
                                class="etiqueta-no-verificado">
                                No verificado
                            </span>
                        </p>
                        <p class="com-user">{{ usuario_sesion && usuario_sesion.USUARIO ? '@' + usuario_sesion.USUARIO :
                            '@usuario' }}</p>
                    </div>
                </div>

                <div class="cont-com">
                    <div class="cont-com-txt">
                        <!-- <div v-if="hightlight.htlr" 
                        style="margin-top:10px; border:2px solid #d5a3a352; padding: 3px; border-radius:10px; width:100%;
                        display:flex; align-items:center; gap:8px;">
                            <span class="highlighted" v-html="hightlight.htlr" style="font-size: 16px;"></span>
                            <a class="extract-del"
                            style="cursor:pointer; margin-left:auto;"
                            @click="quitarExtracto(hightlight)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="#8c8a8a !important" stroke="#8c8a8a!important" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                    <line x1="10" x2="10" y1="11" y2="17"></line>
                                    <line x1="14" x2="14" y1="11" y2="17"></line>
                                </svg>
                            </a>
                        </div> -->
                        <div id="editor-container-main" class="sidebar__form__input"
                            style="padding:0; margin:0; font-size: 14px !important; background: none; border: none; width: 100%;">
                        </div>
                    </div>
                    <div class="btn-comenta" @click="guardarComentario($event, 'editorMain', highlight)">
                        <i class="fa fa-share"></i>
                    </div>
                </div>
            </div>
        </span>
        <div class="comentarios-mostrar" v-if="comentarios.length > 0">
            <div v-for="(coment,index) in comentarios" class="content__comentario fadeDownIn" :key="index"
                :id="'comentario-' + coment.ID">
                <div class="user-com">
                    <div class="user-photo photo-comentario">
                        <img :src="coment.BLOQUEADO == 1 ? './assets/images/perfil_cuadrado.svg' : coment.FOTO_PERFIL"
                            alt="">
                    </div>
                    <div class="user-info-com" :style="coment.BLOQUEADO == 1 ? 'cursor: default;' : 'cursor:pointer'">
                        <p @click="coment.BLOQUEADO != 1 && perfilURL(coment)" class="com-nombre"
                            :style="coment.BLOQUEADO == 1 ? 'text-decoration: none; color: inherit; cursor: default;' : 'text-decoration: none; color: inherit; cursor: pointer;'">
                            {{ coment.BLOQUEADO == 1 ? 'Usuario bloqueado' : coment.NOMBRE }}
                            <svg v-if="coment.BLOQUEADO != 1 && coment.INSIGNIA == 1" class="insignia-verificado"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600"
                                style="height: 18px; margin-left: 4px; vertical-align: middle;">
                                <circle fill="#F2928E" cx="300" cy="300" r="254.33" />
                                <text fill="#fff" font-family="Roboto-Black, Roboto" font-size="270" font-weight="800"
                                    transform="translate(125.41 383.06)">FG</text>
                            </svg>
                            <span
                                v-else-if="coment.BLOQUEADO != 1 && coment.VERIFICADO !== 1 && coment.VERIFICADO !== '1'"
                                class="etiqueta-no-verificado">
                                No verificado
                            </span>
                        </p>
                        <div class="com-fecha-container">
                            <p class="com-fecha">
                                Publicado {{ coment.FECHA_CREACION | formatTimeToRemaining }}
                            </p>
                            <span v-if="coment.FECHA_EDICION && coment.FECHA_EDICION !== coment.FECHA_CREACION">•</span>
                            <p v-if="coment.FECHA_EDICION && coment.FECHA_EDICION !== coment.FECHA_CREACION"
                                class="com-fecha">
                                Editado
                            </p>
                        </div>
                    </div>

                    <!-- ACCIONES DEL COMENTARIO - PARTE SUPERIOR DERECHA -->
                    <div class="comentario-acciones"
                        style="margin-left: auto; display: flex; align-items: center; gap: 10px;">
                        <!-- BOTÓN DE LIKE Y CONTADOR -->
                        <div class="likes-container"
                            style="position: relative; display: flex; align-items: center; gap: 5px;">
                            <a @click.prevent="coment.BLOQUEADO != 1 && toggleCommentLike(index)"
                                :class="['like-button', coment.isLike ? 'liked' : '', coment.BLOQUEADO == 1 ? 'disabled' : '']"
                                :style="coment.BLOQUEADO == 1 ? 'cursor: not-allowed; opacity: 0.5; display: flex; align-items: center; gap: 5px; text-decoration: none; color: inherit;' : 'cursor: pointer; display: flex; align-items: center; gap: 5px; text-decoration: none; color: inherit;'"
                                alt="Like Icon">

                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                    viewBox="0 0 24 24" stroke="#B9B9B9" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-heart">
                                    <path fill="#B9B9B9" :style="{ fill: coment.isLike ? '#f1928d' : '#B9B9B9' }"
                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                    </path>
                                </svg>
                                <span
                                    :style="coment.BLOQUEADO == 1 ? 'font-size: 15px; cursor: not-allowed; color: #666; opacity: 0.5;' : 'font-size: 15px; cursor: pointer; color: #666;'"
                                    :onmouseover="coment.BLOQUEADO == 1 ? null : 'this.style.textDecoration=\'underline\''"
                                    :onmouseout="coment.BLOQUEADO == 1 ? null : 'this.style.textDecoration=\'none\''"
                                    @click.stop="coment.BLOQUEADO != 1 && abrirModalLikesComentario(coment.ID, coment.LIKES)">
                                    {{coment.LIKES}}
                                </span>
                            </a>

                            <!-- PREVISUALIZACIÓN DE LIKES DEL COMENTARIO -->
                            <div v-if="coment.showLikesPreview" class="likes-preview-tooltip-comentario"
                                style="top: 100%; left: 50%; transform: translateX(-50%) translateY(12px);">

                                <!-- Lista de hasta 5 usuarios -->
                                <div v-for="usuario in coment.likesPreviewUsers" :key="usuario.ID"
                                    style="margin-bottom: 6px; padding-bottom: 8px; border-bottom: 1px solid #f0f0f0;">

                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img :src="usuario.FOTO_PERFIL ? repo + '/public/' + usuario.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                                            style="width: 30px; height: 30px; border-radius: 4px; object-fit: cover;">

                                        <div style="flex: 1; min-width: 0;">
                                            <div class="usuario-nombre"
                                                style="font-size: 13px; font-family: var(--font-primary);">
                                                {{usuario.NOMBRE}}
                                            </div>
                                            <div class="usuario-usuario"
                                                style="font-size: 11px; font-family: var(--font-primary);">
                                                @{{usuario.USUARIO}}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Si hay más de 5 usuarios -->
                                <div v-if="coment.likesUsers && coment.likesUsers.length > 5"
                                    style="font-family: var(--font-primary); font-size: 11px; color: #666; margin-top: 4px;">

                                    y {{coment.likesUsers.length - 5}} persona{{(coment.likesUsers.length - 5) > 1 ? 's'
                                    : ''}} más...
                                </div>

                                <!-- Flecha del tooltip -->
                                <div
                                    style="position: absolute; top: -6px; left: 50%; transform: translateX(-50%); 
                                    width: 0; height: 0; border-left: 6px solid transparent; border-right: 6px solid transparent; border-bottom: 6px solid white;">
                                </div>
                            </div>
                        </div>

                        <!-- DROPDOWN DE ACCIONES (Editar/Eliminar) - Solo para dueño del comentario -->
                        <div v-if="usuario_sesion && (
                            (coment.AUTHOR == usuario_sesion.ID && puedeEditarComentario(coment.FECHA_CREACION)) ||
                            (coment.AUTHOR == usuario_sesion.ID) ||
                            (coment.AUTHOR_BLOGUI == usuario_sesion.ID) ||
                            (coment.AUTHOR != usuario_sesion.ID && coment.BLOQUEADO != 1)
                        )" class="dropdown__comentario" style="position: relative; display: inline-block;">

                            <button class="dropdown-toggle__tres_puntos" @click="toggleDropdown(index)"
                                :aria-expanded="coment.showDropdown" :title="'Opciones del comentario'">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="none" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-morehorizontal">
                                    <circle cx="12" cy="12" r="1.8"></circle>
                                    <circle cx="19" cy="12" r="1.8"></circle>
                                    <circle cx="5" cy="12" r="1.8"></circle>
                                </svg>
                            </button>

                            <!-- Menú dropdown -->
                            <div v-if="coment.showDropdown" class="dropdown-menu__tres_puntos"
                                style="position: absolute; top: 100%; right: 0; background: white; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); min-width: 120px; z-index: 999999; margin-top: 5px;">

                                <a v-if="coment.AUTHOR == usuario_sesion.ID && puedeEditarComentario(coment.FECHA_CREACION)"
                                    @click.prevent="toggleEditarComentario(index)" class="dropdown-item"
                                    style="display: flex; padding: 8px 12px; text-decoration: none; border-bottom: 1px solid #f0f0f0; transition: background-color 0.2s; cursor: pointer;">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-edit menu-icon">
                                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                                        <path d="m15 5 4 4"></path>
                                    </svg>
                                    Editar
                                </a>

                                <a v-if="coment.AUTHOR == usuario_sesion.ID"
                                    @click.prevent="eliminarComentario(coment.ID, index)" class="dropdown-item"
                                    style="display: flex; padding: 8px 12px; text-decoration: none; transition: background-color 0.2s; cursor: pointer;">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-trash menu-icon">
                                        <path d="M3 6h18"></path>
                                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                        <line x1="10" x2="10" y1="11" y2="17"></line>
                                        <line x1="14" x2="14" y1="11" y2="17"></line>
                                    </svg>
                                    Eliminar
                                </a>
                                <a v-if="coment.AUTHOR_BLOGUI == usuario_sesion.ID"
                                    @click.prevent="ocultarComentario(index)" class="dropdown-item"
                                    style="display: flex; padding: 8px 12px; text-decoration: none; transition: background-color 0.2s; cursor: pointer;">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-eyeoff menu-icon">
                                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                                        <path
                                            d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68">
                                        </path>
                                        <path
                                            d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61">
                                        </path>
                                        <line x1="2" x2="22" y1="2" y2="22"></line>
                                    </svg>
                                    Ocultar
                                </a>
                                <a v-if="coment.AUTHOR != usuario_sesion.ID && coment.BLOQUEADO != 1"
                                    @click.prevent="openReportModal(coment.ID); toggleDropdown(index)"
                                    class="dropdown-item"
                                    style="display: flex; padding: 8px 12px; text-decoration: none; transition: background-color 0.2s; cursor: pointer;">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-flag menu-icon">
                                        <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path>
                                        <line x1="4" x2="4" y1="22" y2="15"></line>
                                    </svg>
                                    Reportar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EXTRACTO -->
                <!-- <div v-if="coment.EXTRACTO" style="margin-top:10px; border:2px solid #d5a3a352; padding: 3px; border-radius:10px; width:100%;">
                    <span class="highlighted" @click="scrollToExtracto(coment.EXTRACTO)">
                        {{coment.EXTRACTO|extractoToText}}
                    </span>
                </div> -->
                <div class="body__comentario" v-html="coment.CONTENIDO"></div>

                <!-- Editor de edición de comentario -->
                <span id="editar-comentario-container">
                    <div v-show="coment.toEdit" class="container-comentar" :id="'editor-edit-' + coment.ID">
                        <div class="respuesta-coment">
                            <div class="info-resp">
                                Editar comentario
                            </div>
                            <div class="cancel-resp" @click="toggleEditarComentarioCancel(index)">
                                <i class="fa fa-times"></i>
                            </div>
                        </div>

                        <div class="cont-com">
                            <div class="cont-com-txt">
                                <!-- EXTRACTO -->
                                <!-- <div v-if="comentEd.EXTRACTO"
                                    style="margin-top:10px; border:2px solid #d5a3a352; padding: 3px; border-radius:10px; width:100%;
                                            display:flex; align-items:center; gap:8px;">

                                    <span class="highlighted" style="flex:1;max-width:min-content;" @click="scrollToExtracto(comentEd.EXTRACTO)">
                                        {{ comentEd.EXTRACTO | extractoToText }}
                                    </span>

                                    <a class="extract-del"
                                    style="cursor:pointer; margin-left:auto;"
                                    @click="quitarExtracto(comentEd)">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="#8c8a8a !important" stroke="#8c8a8a!important" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path>
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path>
                                            <line x1="10" x2="10" y1="11" y2="17"></line>
                                            <line x1="14" x2="14" y1="11" y2="17"></line>
                                        </svg>
                                    </a>
                                </div> -->
                                <div :id="'editor-container-edit-' + coment.ID" class="sidebar__form__input"
                                    style="padding:0; margin:0; font-size: 14px !important; background: none; border: none; width: 100%;">
                                </div>
                            </div>
                            <div class="btn-comenta"
                                @click="guardarEdicionComentario($event, 'editor-edit-' + coment.ID, comentEd)">
                                <i class="fa fa-check"></i>
                            </div>
                        </div>
                    </div>
                </span>

                <!-- ACCIONES INFERIORES - Solo Responder y Ocultar -->
                <div class="social-icons icons-respuestas">
                    <a class="icon" @click.prevent="coment.BLOQUEADO != 1 && toggleResponder(index)"
                        :style="coment.BLOQUEADO == 1 ? 'font-size:12px; cursor: not-allowed; opacity: 0.5;' : 'font-size:12px;'">Responder</a>
                    <a v-if="coment.TOTAL_RESPUESTAS > 0 && coment.showRespuestas" class="icon"
                        @click="toggleRespuestas(index)" style="font-size:12px">ocultar</a>
                </div>


                <div class="resumen-comentarios" v-if="coment.TOTAL_RESPUESTAS > 0 && !coment.showRespuestas">
                    <img :src="(coment.ULTIMA_RESPUESTA && coment.ULTIMA_RESPUESTA.FOTO_PERFIL) ? coment.ULTIMA_RESPUESTA.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                        alt="">
                    <span style="font-weight: 600;">
                        {{ (coment.ULTIMA_RESPUESTA && coment.ULTIMA_RESPUESTA.NOMBRE) ? coment.ULTIMA_RESPUESTA.NOMBRE
                        : 'Usuario' }}
                    </span>
                    <span>respondió</span>
                    <span>•</span>
                    <a class="icon btn-ver-respuestas" @click="toggleRespuestas(index)"> {{ coment.TOTAL_RESPUESTAS }}
                        {{ coment.TOTAL_RESPUESTAS > 1 ? 'respuestas' : 'respuesta' }}</a>
                </div>

                <div class="thread-res-comp">
                    <blogui-comment v-if="coment.showRespuestas" class="blogui-thread thread-respuestas "
                        :thread="coment.ID" :is-thread="true" :ref_rel="'<?php echo $ref_rel; ?>' " :blogui="blogui"
                        :usuario="usuario" :usuario_sesion="usuario_sesion" :show-header="false"
                        :respuestas-cargadas="coment.respuestas" :ref="'thread'+coment.ID" />
                </div>

                <!-- Editor de respuesta -->
                <span id="comentar-container">
                    <div v-show="coment.toResponse" class="container-comentar" :id="'editor-' + coment.ID">
                        <div class="respuesta-coment">
                            <div class="info-resp">
                                Responder a <b>{{ coment.NOMBRE }}</b>
                            </div>
                            <div class="cancel-resp" @click="toggleResponderCancel(index)">
                                <i class="fa fa-times"></i>
                            </div>
                        </div>

                        <div class="cont-com">
                            <div class="cont-com-txt">
                                <!-- <div v-if="hightlight.htlr" style="border:2px solid #d5a3a352; padding: 3px; border-radius:10px;  width:100%;">
                                    <span class="highlighted" v-html="hightlight.htlr" style="font-size: 16px;"></span>
                                </div> -->
                                <div :id="'editor-container-' + coment.ID" class="sidebar__form__input"
                                    style="padding:0; margin:0; font-size: 14px !important; background: none; border: none; width: 100%;">
                                </div>
                            </div>
                            <div class="btn-comenta" @click="guardarComentario($event, 'editor-' + coment.ID)">
                                <i class="fa fa-share"></i>
                            </div>
                        </div>
                    </div>
                </span>
            </div>

            <!-- Botón "Mostrar más comentarios" -->
            <div v-if="hasMoreComments && !isThread" class="mostrar-mas-comentarios"
                style="text-align: center; margin-top: 20px; padding: 15px;">
                <button @click="cargarMasComentarios"
                    class="btn btn-light-primary font-weight-bold btn-mostrar-mas-comentarios"
                    style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e5e7eb; background: white; color: #666; cursor: pointer; transition: all 0.2s ease;"
                    :disabled="cargandoMasComentarios">
                    <i class="fas fa-plus" style="margin-right: 8px;"></i>
                    <span v-if="!cargandoMasComentarios">Mostrar más comentarios</span>
                    <span v-else>
                        <i class="fa fa-spinner fa-spin" style="margin-right: 8px;"></i>
                        Cargando...
                    </span>
                </button>
            </div>
        </div>
        <div v-else-if="!isThread" class="comm-null">
            Aún no hay comentarios, ¡sé el primero en opinar!
        </div>
        <!-- MODAL DE REPORTAR -->
        <div v-if="showReportModal" class="report-overlay" @click="closeReportModal"
            style="position:fixed; inset:0; background:rgba(0,0,0,.5); backdrop-filter:blur(2px); z-index:1000; display:flex; align-items:center; justify-content:center;">
            <div @click.stop class="articulo-report-modal"
                style="position:relative; width:min(520px,92vw); padding:24px; border-radius:16px; background:#1f1f1f; color:#e5e5e5; border:1px solid rgba(245, 125, 118, 0.3); box-shadow:0 20px 60px rgba(0,0,0,.55);">
                <button @click="closeReportModal" class="articulo-report-close" style="position:absolute; right:12px; top:8px; width:36px; height:36px; border:none;
                     border-radius:999px; background:transparent; color:#bdbdbd; font-size:22px; cursor:pointer;">
                    ×
                </button>

                <h3>Reportar comentario</h3>
                <p>¿Qué está pasando?</p>
                <p style="font-size:12.5px; opacity:.75; margin:8px 0 16px;">
                    Checaremos las normas de la comunidad, así que no te preocupes de escoger la opción perfecta.
                </p>

                <form @submit.prevent="submitReport" style="width: 100%;">
                    <!-- Mostrar opciones de reporte -->
                    <div v-if="showReportOptions" style="width:100%;">
                        <fieldset style="border:0; padding:0; margin:0 0 18px; display:grid; gap:10px; width:100%;">

                            <div v-for="opt in reportOptions" :key="opt.value" class="articulo-report-option"
                                @click="selectedReportReason = opt.value; onReasonChange()"
                                style="display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px; background:#232323; border:1px solid rgba(255,255,255,.06); cursor:pointer; width:100%;">

                                <input class="report-radio" type="radio"
                                    :id="`reason-${reportingCommentId || 'global'}-${opt.value}`"
                                    :name="`reason-${reportingCommentId || 'global'}`" :value="opt.value"
                                    v-model="selectedReportReason" style="flex:0 0 auto; pointer-events: none;" />
                                <label :for="`reason-${reportingCommentId || 'global'}-${opt.value}`"
                                    style="cursor:pointer; user-select:none; flex-grow: 1;">
                                    {{ opt.label }}
                                </label>
                            </div>
                        </fieldset>
                    </div>

                    <!-- Mostrar opción seleccionada con botón volver -->
                    <div v-else style="width:100%;">
                        <div style="margin-bottom: 18px;">
                            <button type="button" @click="volverAOpciones"
                                style="display:flex; align-items:center; gap:8px; padding:8px 12px; border-radius:8px; background:transparent; color:#bdbdbd; border:1px solid rgba(255,255,255,.1); cursor:pointer; margin-bottom:16px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-back">
                                    <path d="m12 19-7-7 7-7"></path>
                                    <path d="M19 12H5"></path>
                                </svg>
                                Volver
                            </button>

                            <div
                                style="padding:12px; border-radius:10px; background:#232323; border:1px solid rgba(255,255,255,.06);">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <input type="radio" checked disabled style="flex:0 0 auto;" />
                                    <label style="font-weight:500;">{{ (reportOptions.find(opt => opt.value ===
                                        selectedReportReason) &&
                                        reportOptions.find(opt => opt.value === selectedReportReason).label)
                                        }}</label>
                                </div>
                            </div>
                        </div>

                        <!-- Mostrar textarea solo si se seleccionó "Otro" -->
                        <div v-if="selectedReportReason === 'other'" style="margin-bottom:18px; width:100%;">
                            <label for="reportDetails" style="display:block; margin-bottom:6px; font-size:14px;">
                                Detalles (obligatorio)
                            </label>
                            <textarea id="reportDetails" class="report-textarea" v-model="reportDetails"
                                :maxlength="500"
                                placeholder="Describe por qué este comentario infringe las normas (máx. 500 caracteres)"
                                style="width:100%; min-height:80px; padding:10px; border-radius:10px; background:#232323; color:#e5e5e5; border:1px solid rgba(255,255,255,.1); resize:vertical; box-sizing:border-box;"></textarea>
                            <p v-if="reportDetails.trim().length > 0 && reportDetails.trim().length < 10"
                                style="font-size:12px; color:#f1928d; margin-top:6px;">
                                Mínimo 10 caracteres requeridos.
                            </p>
                        </div>

                        <!-- Botones de acción -->
                        <div class="report-buttons" style="display:flex; justify-content:center; gap:8px; width:100%;">
                            <button type="button" @click="closeReportModal" class="report-cancel-btn" style="padding:10px 14px; border-radius:10px; background:transparent; color:#eaeaea;
                           border:1px solid rgba(255,255,255,.14); cursor:pointer; flex-grow:1;">
                                Cancelar
                            </button>
                            <button type="submit" class="report-submit-btn"
                                :disabled="!selectedReportReason || (selectedReportReason === 'other' && reportDetails.trim().length < 10) || isSubmittingReport"
                                :style="{
                        padding: '10px 14px',
                        borderRadius: '10px',
                        background: '#f1928d', 
                        color: '#ffffff',
                        border: '1px solid transparent',
                        cursor: 'pointer',
                        flexGrow: '1', 
                        opacity: (!selectedReportReason || (selectedReportReason === 'other' && reportDetails.trim().length < 10) || isSubmittingReport) ? 0.5 : 1
                    }">
                                Denunciar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <!-- MODAL COMPLETO DE USUARIOS QUE DIERON LIKE AL COMENTARIO -->
        <div v-for="coment in comentarios" :key="'modal-' + coment.ID">
            <div v-if="coment.showLikesModal" class="modal-overlay" @click.self="cerrarModalLikesComentario(coment.ID)">

                <div class="modal-content">

                    <!-- Encabezado del modal -->
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <h2 style="margin: 0; font-size: 20px; color: #333; font-family: var(--font-primary);">
                            <span style="margin-right: 10px;">Todas</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                viewBox="0 0 10 9">
                                <path fill="#f1928d"
                                    d="M7.29 0a2.738 2.738 0 0 0-1.33.366 2.616 2.616 0 0 0-.96.96 2.616 2.616 0 0 0-.96-.96A2.738 2.738 0 0 0 2.71 0 2.876 2.876 0 0 0 .75.878a2.678 2.678 0 0 0-.748 1.956c0 2.723 4.563 5.868 4.757 6.002L5 9l.24-.164c.195-.133 4.758-3.28 4.758-6.002A2.678 2.678 0 0 0 9.25.878 2.876 2.876 0 0 0 7.29 0Z" />
                            </svg>
                            {{coment.likesUsers ? coment.likesUsers.length : 0}}
                        </h2>
                        <button @click="cerrarModalLikesComentario(coment.ID)"
                            style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">
                            ×
                        </button>
                    </div>
                    <div style="border-bottom: 2px solid #ddd; margin-bottom: 15px;">
                    </div>

                    <!-- Lista completa de usuarios -->
                    <div v-if="coment.likesUsers && coment.likesUsers.length > 0" class="usuarios-likes-list">
                        <div v-for="usuario in coment.likesUsers" :key="usuario.ID" class="usuario-like-item"
                            style="display: flex; align-items: center; gap: 12px; padding: 8px 0; border-bottom: 1px solid #f0f0f0;">

                            <!-- Foto de perfil -->
                            <div class="usuario-foto">
                                <img :src="usuario.FOTO_PERFIL ? repo + '/public/' + usuario.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'"
                                    alt="Imagen del perfil del usuario"
                                    style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">
                            </div>

                            <!-- Información del usuario -->
                            <div class="usuario-info" style="flex: 1; min-width: 0;">
                                <a v-if="!usuario.BLOQUEADO" :href="`perfil?id=${usuario.ID}`"
                                    style="text-decoration: none; color: inherit;">
                                    <p class="usuario-nombre"
                                        style="margin-top: 2px; margin-bottom: 4px; font-size: 20px; font-family: var(--font-primary);">
                                        {{usuario.NOMBRE}}</p>
                                    <p class="usuario-usuario"
                                        style="margin-top: 4px; font-size: 12px; font-family: var(--font-primary);">
                                        @{{usuario.USUARIO}}</p>
                                </a>
                                <div v-else style="text-decoration: none; color: inherit;">
                                    <p class="usuario-nombre"
                                        style="margin-top: 2px; margin-bottom: 4px; font-size: 20px; font-family: var(--font-primary);">
                                        {{usuario.NOMBRE}}</p>
                                    <p class="usuario-usuario"
                                        style="margin-top: 4px; font-size: 12px; font-family: var(--font-primary);">
                                        @{{usuario.USUARIO}}</p>
                                </div>
                            </div>

                            <!-- Botón de seguir/dejar de seguir -->
                            <div class="usuario-actions" v-if="usuario.ID !== usuario_sesion.ID && !usuario.BLOQUEADO && this.usuario_sesion">
                                <!-- Botón: Dejar de seguir -->
                                <button v-if="usuario.esSeguido === true"
                                    @click="dejarDeSeguirUsuario(usuario.ID, usuario)"
                                    style="background-color: #ea806e; color: white; border: none; border-radius: 20px; padding: 6px 12px; font-size: 12px; cursor: pointer; display: flex; align-items: center; gap: 4px;">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24"
                                        fill="white">
                                        <rect x="4" y="10" width="16" height="4" />
                                    </svg>
                                    Dejar de seguir
                                </button>

                                <!-- Botón: Seguir -->
                                <button v-else @click="seguirUsuario(usuario.ID, usuario)"
                                    class="likes-full-user-follow-btn"
                                    style="background-color: white; color: #ea806e; border: 1px solid #ea806e; border-radius: 20px; padding: 6px 12px; font-size: 12px; cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24"
                                        fill="#ea806e">
                                        <rect x="10" y="4" width="4" height="16" />
                                        <rect x="4" y="10" width="16" height="4" />
                                    </svg>
                                    Seguir
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Mensaje si no hay usuarios -->
                    <div v-else style="text-align: center; color: #666; padding: 20px;">
                        Aún no hay usuarios que hayan dado like a este comentario.
                    </div>
                </div>
            </div>
        </div>
        <script v-if="!isThread && showHeader" type="module" src="<?php echo $ref_rel ?>assets/js/editor.js"></script>
    </aside>
</template>

<script>
    let BloguiComment = Vue.component('blogui-comment', {
        props: [
            'blogui',
            'usuario',
            'ref_rel',
            'showHeader',
            'isThread',
            'thread',
            'usuario_sesion',
            'respuestasCargadas'
        ],
        data: function () {
            return {
                repo: '',
                comentarios: [],
                contenido: '',
                hightlight: {},
                editorInstance: null,
                showReportModal: false,
                reportingCommentId: null,
                selectedReportReason: '',
                showReportOptions: true,
                reportOptions: [
                    { value: 'sexual', label: 'Contenido sexual' },
                    { value: 'violence', label: 'Contenido violento o repugnante' },
                    { value: 'hate', label: 'Contenido vejatorio o que incite al odio' },
                    { value: 'harassment', label: 'Hostigamiento o acoso' },
                    { value: 'dangerous', label: 'Actividades dañinas o peligrosas' },
                    { value: 'other', label: 'Otro' }
                ],
                reportDetails: '',
                isSubmittingReport: false,
                hilo_responder: { //para controlar los datos de las respuestas
                    respuesta: false,
                    comentario_respuesta: null,
                    usuario: null,
                },
                mentionBox: {
                    visible: false,
                    items: [],
                    index: 0,
                    query: "",
                    editorName: null,
                    anchorRect: null
                },
                _debounceMentionTimer: null,
                globalClickHandlerActive: false,
                // Variables para paginación
                offset: 0,
                limit: 5,
                totalComentarios: 0,
                hasMoreComments: false,
                cargandoMasComentarios: false,
                comentarioObjetivo: null,
                comentEd: [],
                _mentionJustInserted: false,
            };
        },
        template: `#blogui-comentario`,
        async mounted() {
            this.repo = global_reposerver;

            // Detectar si hay un comentario objetivo en la URL
            if (window.location.hash.startsWith("#comentario-")) {
                const comentarioId = window.location.hash.replace("#comentario-", "");
                this.comentarioObjetivo = parseInt(comentarioId);
            }

            // Si es un thread (respuestas), cargar las respuestas específicas
            if (this.isThread && this.thread) {
                // Si hay respuestas ya cargadas, usarlas directamente
                if (this.respuestasCargadas && this.respuestasCargadas.length > 0) {
                    this.comentarios = this.respuestasCargadas;
                    this.totalComentarios = this.respuestasCargadas.length;
                    this.hasMoreComments = false;
                } else {
                    // Si no hay respuestas cargadas, cargar desde el API
                    const esLlamadaManual = !this.comentarioObjetivo;
                    await this.cargarRespuestasThread(esLlamadaManual);
                }
            } else if (!this.isThread) {
                // Si hay un comentario objetivo, cargar primero ese comentario específico
                if (this.comentarioObjetivo) {
                    await this.cargarComentarioObjetivoRapido();
                } else {
                    // Solo cargar comentarios principales si NO es un thread
                    // Verificar si es navegación rápida desde notificaciones
                    const navegacionRapida = sessionStorage.getItem('navegacionRapida');

                    if (navegacionRapida === 'true') {
                        // Carga prioritaria para navegación rápida
                        await this.cargarComentariosOptimizado();
                    } else {
                        // Carga normal
                        await this.cargarComentarios();
                    }
                }
            }

            // Emitir evento cuando los comentarios están cargados
            this.$root.$emit('comentariosCargados', this.comentarios);

            // Solo crear el editor principal si NO es un thread y showHeader es true
            if (!this.isThread && this.showHeader) {
                this.esperarScrollTerminado(() => {
                    const editorElement = document.getElementById('editor-container-main');
                    if (!editorElement) {
                        console.warn('No se encontró el elemento editor-container-main');
                        return;
                    }
                    // Crea el nuevo editor
                    try {
                        this.crearEditorRespuesta(
                            editorElement,
                            `editorMain`,
                            `Escribe tu comentario...`
                        );

                    } catch (error) {
                        console.error('Error al crear el editorMain:', error);
                    }
                });
            }

            this.$root.$on('fromChildOpenPopup', (e) => {
                this.openPopup(e);
            });

            this.$root.$on('setResponderInfo', (hiloData) => {
                this.hilo_responder = hiloData;
            });

            // Listener para cerrar todos los editores globalmente
            this.$root.$on('cerrar-todos-los-editores', async () => {
                await this.cerrarTodosLosEditoresLocales();
            });

            this.setupGlobalClickHandler();
        },
        unmounted() {
            this.$root.$off('closeComent', this.closeComents);
        },
        beforeUnmount() {
            this.$root.$off('closeAllEditors', this.handleCloseAllEditors);
        },
        beforeDestroy() {
            this.$root.$off('cerrarEditoresGlobal', this.cerrarEditorPropio);
            this.removeGlobalClickHandler();
        },
        methods: {
            puedeEditarComentario(fechaCreacion) {
                try {
                    if (!fechaCreacion) return false;
                    const fechaComentario = new Date(fechaCreacion);
                    if (isNaN(fechaComentario.getTime())) return false;
                    const fechaActual = new Date();

                    const diferenciaMs = fechaActual - fechaComentario;
                    const horasTranscurridas = diferenciaMs / (1000 * 60 * 60);

                    return horasTranscurridas < 24;
                } catch (error) {
                    console.error('Error al verificar si se puede editar:', error);
                    return false;
                }
            },
            async ocultarComentario(index) {
                const comentario = this.comentarios[index];

                // Cerrar el dropdown
                this.$set(this.comentarios[index], 'showDropdown', false);

                const result = await Swal.fire({
                    title: '¿Estás seguro?',
                    text: '¿Deseas ocultar este comentario del blogui?',
                    showCancelButton: true,
                    confirmButtonColor: '#f1928D',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Sí, ocultar',
                    cancelButtonText: 'Cancelar',
                    width: '500px',
                    padding: '1rem',
                    customClass: {
                        popup: 'swal2-small',
                        title: 'titulo-comentario-ocultar',
                        content: 'swal2-content-small',
                    }
                });

                if (!result.isConfirmed) {
                    return;
                }

                try {
                    const response = await axios.put(`${global_apiserver}/public/blogui/comentario/ocultar/`, {
                        id_comentario: comentario.ID,
                        id_usuario: this.usuario_sesion.ID,
                        id_blogui: this.blogui
                    });

                    if (response.data.response === "success") {
                        // Remover el comentario y sus respuestas de la vista
                        this.comentarios.splice(index, 1);

                        Swal.fire({
                            title: 'Comentario ocultado',
                            icon: 'success',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                    } else {
                        console.warn("Error al ocultar el comentario");
                    }
                } catch (error) {
                    console.warn("Error al ocultar el comentario");
                }
            },
            setupGlobalClickHandler() {
                this.globalClickHandler = (event) => {
                    // Verificar si el click fue fuera de cualquier dropdown
                    const clickedDropdown = event.target.closest('.dropdown__comentario');
                    if (!clickedDropdown) {
                        // Si no se hizo click dentro de un dropdown, cerrar todos
                        this.cerrarTodosLosDropdowns();
                    }
                };

                // AGREGAR EL LISTENER INMEDIATAMENTE, sin setTimeout
                document.addEventListener('click', this.globalClickHandler);

                // Marcar que el listener está activo
                this.globalClickHandlerActive = true;
            },
            // NUEVO MÉTODO: Remover el event listener global
            removeGlobalClickHandler() {
                if (this.globalClickHandler && this.globalClickHandlerActive) {
                    document.removeEventListener('click', this.globalClickHandler);
                    this.globalClickHandler = null;
                    this.globalClickHandlerActive = false;
                }
            },
            esperarScrollTerminado(callback, delay = 150) {
                // Si hay un comentario objetivo, reducir el delay para hacer el scroll más rápido
                if (this.comentarioObjetivo) {
                    delay = 50; // Delay más corto para comentarios objetivo
                }

                let isScrolling;
                let hasScrolled = false;

                const onScroll = () => {
                    hasScrolled = true;
                    clearTimeout(isScrolling);
                    isScrolling = setTimeout(() => {
                        window.removeEventListener('scroll', onScroll);
                        callback();

                    }, delay);
                };

                window.addEventListener('scroll', onScroll);

                // Si no hay scroll en los primeros X ms, asumir que no habrá
                setTimeout(() => {
                    if (!hasScrolled) {
                        window.removeEventListener('scroll', onScroll);
                        callback();
                    }
                }, delay + 50); // ese "+50" es margen para asegurarte que no esté justo al borde
            },
            // NUEVO MÉTODO PARA MANEJAR EL DROPDOWN
            toggleDropdown(index) {


                // Cerrar todos los otros dropdowns abiertos
                this.comentarios.forEach((coment, i) => {
                    if (i !== index) {
                        this.$set(coment, 'showDropdown', false);
                    }
                });

                // Alternar el estado del dropdown actual
                const nuevoEstado = !this.comentarios[index].showDropdown;
                this.$set(this.comentarios[index], 'showDropdown', nuevoEstado);



                // Asegurar que el event listener esté activo
                if (nuevoEstado && !this.globalClickHandlerActive) {
                    this.setupGlobalClickHandler();
                }

                // Forzar la actualización de la vista
                this.$forceUpdate();
            },
            // Cerrar todos los dropdowns cuando se hace click fuera
            cerrarTodosLosDropdowns() {
                this.comentarios.forEach((coment, index) => {
                    if (coment.showDropdown) {
                        this.$set(coment, 'showDropdown', false);
                    }
                });
                this.$forceUpdate();
            },
            async crearEditorRespuesta(element, editorName, placeholderText) {
                try {
                    const editor = await BalloonEditor.create(element, {
                        autofocus: false,
                        placeholder: placeholderText,
                        blockToolbar: {
                            items: [
                                'heading', 'bold', 'italic',
                                '|', 'link', 'code',
                                '|', 'uploadImage',
                                '|', 'bulletedList'
                            ]
                        },
                        heading: {
                            options: [
                                { model: 'paragraph', title: 'Párrafo', class: 'ck-heading_paragraph' },
                                { model: 'heading1', view: 'h5', title: 'Título', class: 'ck-heading_heading1' }
                            ]
                        }
                    });

                    window[editorName] = editor;

                    this.wireBloguiMentions(editor, editorName);

                    const editableElement = editor.ui.view.editable.element;

                    editableElement.style.overflow = 'hidden';
                    editableElement.style.resize = 'none';
                    editableElement.style.minHeight = '40px';
                    editableElement.style.height = 'auto'; // <- esto puede ser útil

                    function autoResize() {
                        editableElement.style.height = 'auto';
                        editableElement.style.height = (editableElement.scrollHeight + 2) + 'px';
                    }

                    editor.model.document.on('change:data', autoResize);
                    editor.editing.view.document.on('keydown', (evt, data) => {
                        if (data.keyCode === 13 && !data.shiftKey) {
                            data.preventDefault();
                            setTimeout(() => {
                                const btn = element.closest('.cont-com').querySelector('.btn-comenta');
                                if (btn) btn.click();
                            }, 0);
                        }
                    });

                    setTimeout(autoResize, 100); // primer ajuste

                    const observer = new ResizeObserver(() => autoResize());
                    observer.observe(editableElement);
                    editor._resizeObserver = observer;

                    editor.editing.view.change(writer => {
                        const editable = editor.editing.view.document.getRoot();
                        writer.addClass('editor-custom-style', editable);
                        writer.setStyle('font-size', '14px', editable);
                        writer.setStyle('color', '#FFFFFF', editable);
                        writer.setStyle('line-height', '1.5', editable);
                    });

                    editor.editing.view.document.on('change:isFocused', (evt, name, isFocused) => {
                        if (isFocused) {
                            const editable = editor.editing.view.document.getRoot();
                            editor.editing.view.change(writer => {
                                writer.setStyle('font-size', '14px', editable);
                                writer.setStyle('line-height', '1.5', editable);
                                writer.setStyle('color', '#FFFFFF', editable);
                            });
                        }
                    });

                    if (!element.hasAttribute("data-no-focus")) {
                        editor.editing.view.focus();
                    }

                } catch (error) {
                    console.error('Error al crear el editor de respuesta:', error);
                }
            },
            async cargarComentarioObjetivoRapido(doScroll = true) {
                try {
                    // PASO 1: Cargar el comentario objetivo con todo su árbol
                    let urlObjetivo = `${global_apiserver}/public/blogui/comentario/buscar_objetivo?id=${this.blogui}&comentario_objetivo=${this.comentarioObjetivo}`;
                    let responseObjetivo = await axios.get(urlObjetivo);

                    // PASO 2: Cargar los comentarios recientes por separado
                    let urlRecientes = `${global_apiserver}/public/blogui/comentario/recientes?id=${this.blogui}&offset=0&limit=${this.limit}`;
                    if (this.usuario_sesion && this.usuario_sesion.ID) {
                        urlRecientes += `&usuario_actual=${this.usuario_sesion.ID}`;
                    }
                    let responseRecientes = await axios.get(urlRecientes);

                    if (responseObjetivo.data.response === "success" && responseRecientes.data.response === "success") {
                        // Combinar comentario objetivo con comentarios recientes
                        let comentariosObjetivo = responseObjetivo.data.data || [];
                        let comentariosRecientes = responseRecientes.data.data || [];

                        // Filtrar comentarios recientes para excluir el comentario objetivo y su árbol completo
                        const comentarioObjetivoId = this.comentarioObjetivo;

                        // Obtener todos los IDs del árbol del comentario objetivo (incluyendo padres y hermanos)
                        const idsDelArbol = this.obtenerIdsDelArbolComentario(comentariosObjetivo);

                        const comentariosRecientesFiltrados = comentariosRecientes.filter(comentario => {
                            // Excluir cualquier comentario que esté en el árbol del objetivo
                            if (idsDelArbol.includes(comentario.ID)) {
                                return false;
                            }
                            return true;
                        });

                        // Combinar ambos arrays
                        this.comentarios = [...comentariosObjetivo, ...comentariosRecientesFiltrados];


                        // Usar datos de paginación de los comentarios recientes
                        this.totalComentarios = responseRecientes.data.total;
                        this.hasMoreComments = responseRecientes.data.has_more;
                        this.offset = this.limit; // Empezar desde el siguiente lote

                        // Marcar el comentario objetivo para resaltado especial
                        const comentarioObjetivo = this.comentarios.find(c => c.ID == this.comentarioObjetivo);
                        if (comentarioObjetivo) {
                            comentarioObjetivo.isTargetComment = true;
                            if (comentarioObjetivo.THREAD !== null) {
                                comentarioObjetivo.isReply = true;
                                comentarioObjetivo.isMainComment = false;
                            } else {
                                comentarioObjetivo.isMainComment = true;
                                comentarioObjetivo.isReply = false;
                            }

                            // Si el comentario objetivo es un comentario principal, expandir sus respuestas
                            if (comentarioObjetivo.THREAD === null) {
                                // Para comentarios principales (nivel 1), NO expandir nada - mantener todo colapsado
                                // El usuario puede expandir manualmente si lo desea
                                this.$set(comentarioObjetivo, 'showRespuestas', false);
                            }
                        } else {
                        }

                        // Procesamiento recursivo para comentarios y respuestas anidadas (DESPUÉS de la expansión)
                        this.procesarComentariosRecursivamente(this.comentarios);

                        // Asegurar que el comentario padre del objetivo tenga showRespuestas = true
                        for (const coment of this.comentarios) {
                            if (coment.respuestas && coment.respuestas.length > 0) {
                                // Verificar si alguna respuesta es el comentario objetivo
                                const tieneObjetivo = this.buscarComentarioEnRespuestas(coment.respuestas, this.comentarioObjetivo);
                                if (tieneObjetivo) {
                                    this.$set(coment, 'showRespuestas', true);

                                    // Expandir el path hasta el comentario objetivo
                                    await this.expandirPathHastaObjetivo(coment.respuestas, this.comentarioObjetivo);
                                }
                            }
                        }

                        // DESHABILITADO TEMPORALMENTE - Ya se expandió el path arriba
                        // await this.cargarRespuestasObjetivoEnSegundoPlano();

                        // HACER SCROLL DESPUÉS de cargar las respuestas solo si se solicita
                        if (doScroll) {
                            // Usar múltiples $nextTick para asegurar que el DOM esté completamente actualizado
                            this.$nextTick(() => {
                                this.$nextTick(() => {
                                    this.$nextTick(() => {
                                        this.scrollToComentarioObjetivoRapido();
                                    });
                                });
                            });
                        }

                        // Cargar likes en segundo plano
                        setTimeout(() => {
                            this.cargarLikesComentarios();
                        }, 100);

                    } else {
                        this.comentarios = [];
                        this.hasMoreComments = false;
                    }
                } catch (error) {
                    console.error('Error in cargarComentarioObjetivoRapido:', error);
                    this.comentarios = [];
                    this.hasMoreComments = false;
                }
                this.$forceUpdate();
            },

            async cargarComentariosOptimizado() {
                try {
                    // Usar el endpoint de comentarios recientes
                    let url = `${global_apiserver}/public/blogui/comentario/recientes?id=${this.blogui}&offset=0&limit=${this.limit}`;
                    if (this.usuario_sesion && this.usuario_sesion.ID) {
                        url += `&usuario_actual=${this.usuario_sesion.ID}`;
                    }

                    let response = await axios.get(url);

                    if (response.data.response === "success" && Array.isArray(response.data.data)) {
                        this.comentarios = response.data.data;
                        this.totalComentarios = response.data.total;
                        this.hasMoreComments = response.data.has_more;
                        this.offset = this.limit; // Empezar desde el siguiente lote

                        // Procesamiento optimizado - solo lo esencial para navegación rápida
                        for (const coment of this.comentarios) {
                            if (!coment.FOTO_PERFIL) {
                                coment.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                            } else {
                                coment.FOTO_PERFIL = global_reposerver + '/public/' + coment.FOTO_PERFIL;
                            }
                            if (coment.ULTIMA_RESPUESTA && coment.ULTIMA_RESPUESTA !== null) {
                                if (!coment.ULTIMA_RESPUESTA.FOTO_PERFIL) {
                                    coment.ULTIMA_RESPUESTA.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                                }
                                else {
                                    coment.ULTIMA_RESPUESTA.FOTO_PERFIL = global_reposerver + '/public/' + coment.ULTIMA_RESPUESTA.FOTO_PERFIL;
                                }
                            }
                            coment.toResponse = false;
                            coment.respuestaContenido = '';
                            coment.respondiendoA = null;
                            coment.LIKES = parseInt(coment.LIKES);
                            this.$set(coment, 'isLike', false); // No verificar likes en navegación rápida

                            // Inicializar propiedades mínimas para likes de comentarios
                            coment.likesUsers = [];
                            coment.likesPreviewUsers = [];
                            coment.showLikesPreview = false;
                            coment.showLikesModal = false;
                            coment.isProcessingLike = false;
                            coment.toEdit = false;
                            coment.showDropdown = false; // NUEVA PROPIEDAD PARA EL DROPDOWN
                        }

                        // Cargar likes en paralelo después de mostrar los comentarios
                        setTimeout(() => {
                            this.cargarLikesComentarios();
                        }, 100);
                    } else {
                        this.comentarios = [];
                        this.hasMoreComments = false;
                    }
                } catch (error) {
                    console.error('Error in cargarComentariosOptimizado:', error);
                    this.comentarios = [];
                    this.hasMoreComments = false;
                }
                this.$forceUpdate();
            },

            async cargarLikesComentarios() {
                // Función recursiva para cargar likes de comentarios y sus respuestas
                const cargarLikesRecursivamente = async (comentarios) => {
                    const promises = [];

                    for (const coment of comentarios) {
                        // Cargar like del comentario principal
                        promises.push(
                            (async () => {
                                try {
                                    this.$set(coment, 'isLike', await this.userHasLiked(coment.ID));
                                } catch (error) {
                                    console.warn('Error cargando like para comentario:', coment.ID, error);
                                    this.$set(coment, 'isLike', false);
                                }
                            })()
                        );

                        // Cargar likes de las respuestas si existen
                        if (coment.respuestas && Array.isArray(coment.respuestas)) {
                            promises.push(cargarLikesRecursivamente(coment.respuestas));
                        }
                    }

                    await Promise.all(promises);
                };

                // Función para cargar likes de comentarios colapsados que tienen respuestas
                const cargarLikesComentariosColapsados = async () => {
                    const promises = [];

                    const procesarComentario = async (comentario) => {
                        // Si el comentario tiene respuestas pero no están cargadas (colapsado)
                        if (comentario.TOTAL_RESPUESTAS > 0 && (!comentario.respuestas || comentario.respuestas.length === 0)) {
                            try {
                                // Cargar las respuestas temporalmente para obtener sus likes
                                let urlRespuestas = `${global_apiserver}/public/blogui/comentario/respuestas/?thread_id=${comentario.ID}`;
                                if (this.usuario_sesion && this.usuario_sesion.ID) {
                                    urlRespuestas += `&usuario_actual=${this.usuario_sesion.ID}`;
                                }
                                const response = await axios.get(urlRespuestas);

                                if (response.data && response.data.response === 'success') {
                                    const respuestas = response.data.data;

                                    // Procesar cada respuesta para cargar sus likes
                                    for (const respuesta of respuestas) {
                                        promises.push(
                                            (async () => {
                                                try {
                                                    // Cargar like de la respuesta
                                                    const isLike = await this.userHasLiked(respuesta.ID);

                                                    // Buscar la respuesta en el DOM y actualizar su isLike
                                                    const respuestaEncontrada = this.buscarComentarioEnRespuestas([comentario], respuesta.ID);
                                                    if (respuestaEncontrada) {
                                                        this.$set(respuestaEncontrada, 'isLike', isLike);
                                                    }

                                                    // Si la respuesta tiene respuestas propias, procesarlas también
                                                    if (respuesta.TOTAL_RESPUESTAS > 0) {
                                                        await procesarComentario(respuesta);
                                                    }
                                                } catch (error) {
                                                    console.warn('Error cargando like para respuesta colapsada:', respuesta.ID, error);
                                                }
                                            })()
                                        );
                                    }
                                }
                            } catch (error) {
                                console.warn('Error cargando respuestas colapsadas para comentario:', comentario.ID, error);
                            }
                        }

                        // Si el comentario ya tiene respuestas cargadas, procesarlas recursivamente
                        if (comentario.respuestas && Array.isArray(comentario.respuestas)) {
                            for (const respuesta of comentario.respuestas) {
                                await procesarComentario(respuesta);
                            }
                        }
                    };

                    // Procesar todos los comentarios principales
                    for (const comentario of this.comentarios) {
                        await procesarComentario(comentario);
                    }

                    await Promise.all(promises);
                };

                // Cargar likes de todos los comentarios y sus respuestas anidadas
                await cargarLikesRecursivamente(this.comentarios);

                // Cargar likes de comentarios colapsados que tienen respuestas
                await cargarLikesComentariosColapsados();
            },

            async cargarComentarios() {
                try {
                    // Usar el endpoint de comentarios recientes
                    let url = `${global_apiserver}/public/blogui/comentario/recientes?id=${this.blogui}&offset=0&limit=${this.limit}`;
                    if (this.usuario_sesion && this.usuario_sesion.ID) {
                        url += `&usuario_actual=${this.usuario_sesion.ID}`;
                    }

                    let response = await axios.get(url);
                    console.log(response.data);

                    if (response.data.response === "success" && Array.isArray(response.data.data)) {
                        this.comentarios = response.data.data;
                        this.totalComentarios = response.data.total;
                        this.hasMoreComments = response.data.has_more;
                        this.offset = this.limit; // Empezar desde el siguiente lote

                        for (const coment of this.comentarios) {
                            if (!coment.FOTO_PERFIL) {
                                coment.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                            } else {
                                coment.FOTO_PERFIL = global_reposerver + '/public/' + coment.FOTO_PERFIL;
                            }
                            if (coment.ULTIMA_RESPUESTA && coment.ULTIMA_RESPUESTA !== null) {
                                if (!coment.ULTIMA_RESPUESTA.FOTO_PERFIL) {
                                    coment.ULTIMA_RESPUESTA.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                                }
                                else {
                                    coment.ULTIMA_RESPUESTA.FOTO_PERFIL = global_reposerver + '/public/' + coment.ULTIMA_RESPUESTA.FOTO_PERFIL;
                                }
                            }
                            coment.toResponse = false;       // Solo este controlará su editor
                            coment.respuestaContenido = '';  // Contenido del editor dinámico
                            coment.respondiendoA = null;     // A quién estamos respondiendo
                            coment.LIKES = parseInt(coment.LIKES)
                            this.$set(coment, 'isLike', await this.userHasLiked(coment.ID));

                            // Inicializar propiedades para likes de comentarios
                            coment.likesUsers = [];           // Lista completa de usuarios que dieron like
                            coment.likesPreviewUsers = [];    // Primeros 5 usuarios para la previsualización
                            coment.showLikesPreview = false;  // Controla si se muestra la previsualización
                            coment.showLikesModal = false;    // Controla si se muestra el modal completo
                            coment.isProcessingLike = false;  // Flag para prevenir múltiples ejecuciones simultáneas
                            coment.toEdit = false;             // Control para el editor de edición
                            coment.showDropdown = false;       // NUEVA PROPIEDAD PARA EL DROPDOWN

                            // Debug: verificar que la propiedad se inicialice
                        }
                    } else {
                        console.error('No se encontraron comentarios');
                        this.comentarios = [];
                        this.hasMoreComments = false;
                    }
                } catch (error) {
                    console.error('Error in cargarComentarios:', error);
                    this.comentarios = [];
                    this.hasMoreComments = false;
                }
                this.$forceUpdate();
            },

            async cargarMasComentarios() {
                if (this.cargandoMasComentarios) return;

                this.cargandoMasComentarios = true;

                try {
                    // Usar el endpoint de comentarios recientes para cargar más
                    let url = `${global_apiserver}/public/blogui/comentario/recientes?id=${this.blogui}&offset=${this.offset}&limit=${this.limit}`;
                    if (this.usuario_sesion && this.usuario_sesion.ID) {
                        url += `&usuario_actual=${this.usuario_sesion.ID}`;
                    }

                    let response = await axios.get(url);

                    if (response.data.response === "success" && Array.isArray(response.data.data)) {
                        const nuevosComentarios = response.data.data;

                        // Filtrar solo comentarios duplicados (el comentario objetivo ya no se incluye en recientes)
                        const comentariosFiltrados = nuevosComentarios.filter(nuevoComent => {
                            // Verificar si ya existe en el array principal
                            const yaExiste = this.comentarios.some(existente => existente.ID === nuevoComent.ID);

                            return !yaExiste;
                        });

                        // Procesar comentarios filtrados
                        for (const coment of comentariosFiltrados) {
                            if (!coment.FOTO_PERFIL) {
                                coment.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                            } else {
                                coment.FOTO_PERFIL = global_reposerver + '/public/' + coment.FOTO_PERFIL;
                            }
                            if (coment.ULTIMA_RESPUESTA && coment.ULTIMA_RESPUESTA !== null) {
                                if (!coment.ULTIMA_RESPUESTA.FOTO_PERFIL) {
                                    coment.ULTIMA_RESPUESTA.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                                }
                                else {
                                    coment.ULTIMA_RESPUESTA.FOTO_PERFIL = global_reposerver + '/public/' + coment.ULTIMA_RESPUESTA.FOTO_PERFIL;
                                }
                            }
                            coment.toResponse = false;
                            coment.respuestaContenido = '';
                            coment.respondiendoA = null;
                            coment.LIKES = parseInt(coment.LIKES);
                            this.$set(coment, 'isLike', await this.userHasLiked(coment.ID));

                            // Inicializar propiedades para likes de comentarios
                            coment.likesUsers = [];
                            coment.likesPreviewUsers = [];
                            coment.showLikesPreview = false;
                            coment.showLikesModal = false;
                            coment.isProcessingLike = false;
                            coment.toEdit = false;
                            coment.showDropdown = false;
                        }

                        // Agregar comentarios filtrados al array existente
                        this.comentarios = this.comentarios.concat(comentariosFiltrados);

                        // Actualizar variables de paginación
                        this.hasMoreComments = response.data.has_more;
                        this.offset += this.limit; // Incrementar offset para la siguiente carga


                    }
                } catch (error) {
                    console.error('Error al cargar más comentarios:', error);
                } finally {
                    this.cargandoMasComentarios = false;
                }

                this.$forceUpdate();
            },

            showUser(author) {
                this.$root.$emit('fromChildOpenPopup', author);
            },

            async toggleRespuestas(index) {
                const comentario = this.comentarios[index];
                const wasShowing = comentario.showRespuestas;

                // Preservar ULTIMA_RESPUESTA antes de cargar respuestas
                const ultimaRespuestaOriginal = comentario.ULTIMA_RESPUESTA;

                // Toggle the visibility
                this.$set(this.comentarios[index], 'showRespuestas', !wasShowing);

                // If we're showing replies and they haven't been loaded yet, load them
                if (!wasShowing && comentario.TOTAL_RESPUESTAS > 0 && (!comentario.respuestas || comentario.respuestas.length === 0)) {

                    // Cargar respuestas para expansión manual
                    await this.cargarRespuestasComentario(comentario.ID, 'MANUAL_EXPANSION');
                }

                // Restaurar ULTIMA_RESPUESTA si se perdió durante la carga
                if (ultimaRespuestaOriginal && (!comentario.ULTIMA_RESPUESTA || !comentario.ULTIMA_RESPUESTA.FOTO_PERFIL)) {
                    this.$set(this.comentarios[index], 'ULTIMA_RESPUESTA', ultimaRespuestaOriginal);
                }

                // Asegurar que las fotos de perfil estén correctas en las respuestas y cargar respuestas anidadas
                if (comentario.respuestas && comentario.respuestas.length > 0) {
                    for (const respuesta of comentario.respuestas) {
                        if (!respuesta.FOTO_PERFIL) {
                            respuesta.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                        } else if (!respuesta.FOTO_PERFIL.startsWith('http') && !respuesta.FOTO_PERFIL.startsWith('./')) {
                            respuesta.FOTO_PERFIL = global_reposerver + '/public/' + respuesta.FOTO_PERFIL;
                        }

                        // Si la respuesta tiene respuestas propias y no están cargadas, cargarlas
                        if (respuesta.TOTAL_RESPUESTAS > 0 && (!respuesta.respuestas || respuesta.respuestas.length === 0)) {
                            await this.cargarRespuestasComentario(respuesta.ID, null);
                        }
                    }
                }

                // Forzar actualización del componente para evitar problemas de reactividad
                this.$forceUpdate();
            },

            async toggleResponder(index) {
                const comentario = this.comentarios[index];

                // Emitir evento global para cerrar TODOS los editores en todos los componentes
                this.$root.$emit('cerrar-todos-los-editores');

                // Cerrar editores locales de forma síncrona
                this.comentarios.forEach((c, i) => {
                    if (c.toResponse) {
                        this.$set(this.comentarios[i], 'toResponse', false);
                        const editorKey = `editor-${c.ID}`;
                        if (window[editorKey]) {
                            try {
                                const editor = window[editorKey];
                                if (editor && typeof editor.destroy === 'function') {
                                    editor.destroy();
                                }
                                delete window[editorKey];
                            } catch (e) {
                                console.warn(`Error al destruir editor ${editorKey}:`, e);
                            }
                        }
                    }
                });

                // Cerrar editores globales
                await this.cerrarTodosLosEditores();

                // Cerrar editores en componentes anidados (nivel 5+)
                await this.cerrarEditoresEnComponentesAnidados();

                // Limpieza adicional más agresiva para nivel 5+
                await this.limpiarTodosLosEditoresDelDOM();

                // Limpieza específica para editores problemáticos
                await this.limpiarEditoresProblematicos();

                // Esperar un tick para que se complete la limpieza
                await this.$nextTick();

                // Activar editor para este comentario
                this.$set(this.comentarios[index], 'toResponse', true);

                // Forzar actualización de Vue
                this.$forceUpdate();

                // Verificar si estamos en un componente anidado
                const isNestedComponent = this.$parent && this.$parent.$options.name === 'blogui-comment';
                if (isNestedComponent) {
                    // Forzar actualización del componente padre también
                    this.$parent.$forceUpdate();
                }

                // Esperar otro tick para que se renderice el elemento
                await this.$nextTick(async () => {
                    // Agregar timeout adicional para niveles profundos
                    setTimeout(async () => {
                        // Buscar el elemento en el contexto correcto
                        let editorElement = document.getElementById('editor-container-' + comentario.ID);

                        // Si no se encuentra, buscar en el contexto del componente actual
                        if (!editorElement) {
                            // Buscar en el contexto del componente actual
                            const currentComponent = this.$el;
                            if (currentComponent) {
                                editorElement = currentComponent.querySelector('#editor-container-' + comentario.ID);
                            }
                        }

                        // Si aún no se encuentra, buscar en todos los componentes anidados
                        if (!editorElement) {
                            const allEditorElements = document.querySelectorAll('[id*="editor-container"]');
                            for (let element of allEditorElements) {
                                if (element.id === 'editor-container-' + comentario.ID) {
                                    editorElement = element;
                                    break;
                                }
                            }
                        }

                        // Si aún no se encuentra, crear el elemento dinámicamente
                        if (!editorElement) {
                            console.warn('Elemento no encontrado, creando dinámicamente para comentario:', comentario.ID);

                            // Buscar el contenedor del comentario
                            const comentarioElement = document.getElementById('comentario-' + comentario.ID);
                            if (comentarioElement) {
                                // Crear el elemento editor dinámicamente
                                const editorDiv = document.createElement('div');
                                editorDiv.id = 'editor-container-' + comentario.ID;
                                editorDiv.className = 'sidebar__form__input';
                                editorDiv.style.cssText = 'padding:0; margin:0; font-size: 14px !important; background: none; border: none; width: 100%;';

                                // Insertar después del comentario
                                comentarioElement.appendChild(editorDiv);
                                editorElement = editorDiv;

                                console.log('Elemento editor creado dinámicamente:', editorElement);
                            } else {
                                console.error('No se pudo encontrar el elemento del comentario para crear el editor');
                                return;
                            }
                        }


                        // Verificar y corregir el estado si es necesario
                        if (!this.comentarios[index].toResponse) {
                            this.$set(this.comentarios[index], 'toResponse', true);
                            this.$forceUpdate();
                        }

                        // Verificar que el elemento esté limpio
                        if (editorElement.innerHTML.trim() !== '') {
                            editorElement.innerHTML = '';
                        }

                        // Crea el nuevo editor
                        try {
                            await this.crearEditorRespuesta(
                                editorElement,
                                `editor-${comentario.ID}`,
                                `Escribe tu respuesta a ${comentario.NOMBRE}...`
                            );

                            // Verificar estado final después de crear el editor
                            setTimeout(() => {
                                if (!this.comentarios[index].toResponse) {
                                    console.warn('Estado final incorrecto, corrigiendo...');
                                    this.$set(this.comentarios[index], 'toResponse', true);
                                    this.$forceUpdate();
                                }
                            }, 100);
                        } catch (error) {
                            console.error('Error al crear el editor:', error);
                        }
                    }, 200); // Aumentar timeout a 200ms para niveles profundos
                });

                this.$forceUpdate();
            },

            async toggleResponderCancel(index) {
                this.$set(this.comentarios[index], 'toResponse', false);
                await this.$nextTick(async () => {
                    if (window['editor-' + this.comentarios[index].ID]) {
                        const editor = window['editor-' + this.comentarios[index].ID];
                        if (editor._resizeObserver) {
                            editor._resizeObserver.disconnect();
                        }
                        if (editor && typeof editor.destroy === 'function') {
                            await editor.destroy();
                        }
                        delete window['editor-' + this.comentarios[index].ID];
                    }
                });
                this.$forceUpdate();
            },

            // Función para cerrar todos los editores locales (respuesta y edición)
            async cerrarTodosLosEditoresLocales() {
                // Cerrar editores de forma síncrona para evitar problemas de timing
                this.comentarios.forEach((c, i) => {
                    if (c.toResponse) {
                        this.$set(this.comentarios[i], 'toResponse', false);
                        const editorKey = `editor-${c.ID}`;
                        if (window[editorKey]) {
                            try {
                                const editor = window[editorKey];
                                if (editor && typeof editor.destroy === 'function') {
                                    if (editor._resizeObserver) {
                                        editor._resizeObserver.disconnect();
                                    }
                                    editor.destroy();
                                }
                                delete window[editorKey];
                            } catch (e) {
                                console.warn(`Error al destruir editor ${editorKey}:`, e);
                            }
                        }
                    }
                    if (c.toEdit) {
                        this.$set(this.comentarios[i], 'toEdit', false);
                        const editorKey = `editor-edit-${c.ID}`;
                        if (window[editorKey]) {
                            try {
                                const editor = window[editorKey];
                                if (editor && typeof editor.destroy === 'function') {
                                    if (editor._resizeObserver) {
                                        editor._resizeObserver.disconnect();
                                    }
                                    editor.destroy();
                                }
                                delete window[editorKey];
                            } catch (e) {
                                console.warn(`Error al destruir editor ${editorKey}:`, e);
                            }
                        }
                    }
                });

                await this.cerrarTodosLosEditores();
                this.$forceUpdate();
            },

            // Función para cerrar editores en componentes anidados (nivel 5+)
            async cerrarEditoresEnComponentesAnidados() {
                try {
                    // Buscar todos los elementos con editores CKEditor en el DOM
                    const editorElements = document.querySelectorAll('[id^="editor-container-"]');

                    editorElements.forEach(element => {
                        const editorId = element.id.replace('editor-container-', '');
                        const editorKey = `editor-${editorId}`;

                        if (window[editorKey]) {
                            try {
                                const editor = window[editorKey];
                                if (editor && typeof editor.destroy === 'function') {
                                    if (editor._resizeObserver) {
                                        editor._resizeObserver.disconnect();
                                    }
                                    editor.destroy();
                                }
                                delete window[editorKey];
                            } catch (e) {
                                console.warn(`Error al destruir editor anidado ${editorKey}:`, e);
                                // Forzar limpieza si falla la destrucción
                                delete window[editorKey];
                            }
                        }
                    });

                    // También buscar editores de edición
                    const editEditorElements = document.querySelectorAll('[id^="editor-container-edit-"]');

                    editEditorElements.forEach(element => {
                        const editorId = element.id.replace('editor-container-edit-', '');
                        const editorKey = `editor-edit-${editorId}`;

                        if (window[editorKey]) {
                            try {
                                const editor = window[editorKey];
                                if (editor && typeof editor.destroy === 'function') {
                                    if (editor._resizeObserver) {
                                        editor._resizeObserver.disconnect();
                                    }
                                    editor.destroy();
                                }
                                delete window[editorKey];
                            } catch (e) {
                                console.warn(`Error al destruir editor de edición anidado ${editorKey}:`, e);
                                // Forzar limpieza si falla la destrucción
                                delete window[editorKey];
                            }
                        }
                    });

                    // Limpiar elementos DOM de editores
                    editorElements.forEach(element => {
                        try {
                            element.innerHTML = '';
                        } catch (e) {
                            console.warn(`Error al limpiar elemento DOM:`, e);
                        }
                    });

                    editEditorElements.forEach(element => {
                        try {
                            element.innerHTML = '';
                        } catch (e) {
                            console.warn(`Error al limpiar elemento DOM de edición:`, e);
                        }
                    });
                } catch (e) {
                    console.warn(`Error general en cerrarEditoresEnComponentesAnidados:`, e);
                }
            },

            // Función de limpieza más agresiva para nivel 5+
            async limpiarTodosLosEditoresDelDOM() {
                try {
                    // Buscar TODOS los elementos que puedan contener editores
                    const allEditorElements = document.querySelectorAll('[id*="editor-container"]');

                    allEditorElements.forEach(element => {
                        try {
                            // Limpiar contenido del elemento
                            element.innerHTML = '';

                            // Buscar el ID del editor
                            const elementId = element.id;
                            let editorKey = null;

                            if (elementId.includes('editor-container-edit-')) {
                                const editorId = elementId.replace('editor-container-edit-', '');
                                editorKey = `editor-edit-${editorId}`;
                            } else if (elementId.includes('editor-container-')) {
                                const editorId = elementId.replace('editor-container-', '');
                                editorKey = `editor-${editorId}`;
                            }

                            // Limpiar referencia en window si existe
                            if (editorKey && window[editorKey]) {
                                try {
                                    const editor = window[editorKey];
                                    if (editor && typeof editor.destroy === 'function') {
                                        editor.destroy();
                                    }
                                } catch (e) {
                                    // Ignorar errores de destrucción
                                }
                                delete window[editorKey];
                            }
                        } catch (e) {
                            // Ignorar errores individuales
                        }
                    });
                } catch (e) {
                    console.warn(`Error en limpiarTodosLosEditoresDelDOM:`, e);
                }
            },

            // Función de limpieza ULTRA agresiva para cualquier nivel
            async limpiarTodosLosEditoresUniversal() {
                try {
                    // 1. Limpiar TODAS las referencias en window que contengan 'editor'
                    Object.keys(window).forEach(key => {
                        if (key.includes('editor') && window[key]) {
                            try {
                                const editor = window[key];
                                if (editor && typeof editor.destroy === 'function') {
                                    editor.destroy();
                                }
                            } catch (e) {
                                // Ignorar errores
                            }
                            delete window[key];
                        }
                    });

                    // 2. Buscar solo elementos de contenedores de editores (NO eliminar)
                    const allEditorElements = document.querySelectorAll('[id*="editor-container"]');

                    allEditorElements.forEach(element => {
                        try {
                            // Solo limpiar contenido, NO eliminar el elemento
                            element.innerHTML = '';

                            // Remover clases de CKEditor pero mantener el elemento
                            element.className = element.className.replace(/ck-editor|ck|ckeditor/gi, '').trim();

                            // Remover atributos relacionados con CKEditor
                            const attributesToRemove = ['data-ck-editor', 'data-ckeditor', 'contenteditable'];
                            attributesToRemove.forEach(attr => {
                                if (element.hasAttribute(attr)) {
                                    element.removeAttribute(attr);
                                }
                            });
                        } catch (e) {
                            // Ignorar errores individuales
                        }
                    });

                    // 3. Buscar y limpiar elementos con clases de CKEditor (solo los generados por CKEditor)
                    const ckEditorElements = document.querySelectorAll('.ck-editor, .ck, .ckeditor, [class*="ck-"]');
                    ckEditorElements.forEach(element => {
                        try {
                            // Solo limpiar contenido, NO eliminar elementos de contenedor
                            if (!element.id.includes('editor-container')) {
                                element.innerHTML = '';
                                element.remove();
                            }
                        } catch (e) {
                            // Ignorar errores
                        }
                    });

                    // 4. Limpiar elementos con data-attributes de CKEditor
                    const dataEditorElements = document.querySelectorAll('[data-ck-editor], [data-ckeditor]');
                    dataEditorElements.forEach(element => {
                        try {
                            element.innerHTML = '';
                        } catch (e) {
                            // Ignorar errores
                        }
                    });

                } catch (e) {
                    console.warn(`Error en limpiarTodosLosEditoresUniversal:`, e);
                }
            },

            // Función específica para limpiar editores problemáticos
            async limpiarEditoresProblematicos() {
                try {
                    // Buscar todos los elementos que puedan tener editores problemáticos
                    const problematicElements = document.querySelectorAll('[id*="editor-container"]');

                    problematicElements.forEach(element => {
                        try {
                            const elementId = element.id;
                            let editorKey = null;

                            if (elementId.includes('editor-container-edit-')) {
                                const editorId = elementId.replace('editor-container-edit-', '');
                                editorKey = `editor-edit-${editorId}`;
                            } else if (elementId.includes('editor-container-')) {
                                const editorId = elementId.replace('editor-container-', '');
                                editorKey = `editor-${editorId}`;
                            }

                            // Limpiar referencia problemática
                            if (editorKey && window[editorKey]) {
                                try {
                                    const editor = window[editorKey];
                                    if (editor) {
                                        // Intentar destruir de forma segura
                                        if (typeof editor.destroy === 'function') {
                                            editor.destroy();
                                        }
                                        // Desconectar observers si existen
                                        if (editor._resizeObserver) {
                                            editor._resizeObserver.disconnect();
                                        }
                                    }
                                } catch (e) {
                                    // Ignorar errores de destrucción
                                }
                                // Forzar eliminación de la referencia
                                delete window[editorKey];
                            }

                            // Limpiar el elemento DOM
                            element.innerHTML = '';

                        } catch (e) {
                            // Ignorar errores individuales
                        }
                    });
                } catch (e) {
                    console.warn(`Error en limpiarEditoresProblematicos:`, e);
                }
            },

            async toggleEditarComentario(index) {
                const comentario = this.comentarios[index];
                this.comentEd.EXTRACTO = this.comentarios[index].EXTRACTO;
                // CERRAR EL DROPDOWN INMEDIATAMENTE
                this.$set(this.comentarios[index], 'showDropdown', false);

                // Emitir evento global para cerrar TODOS los editores en todos los componentes
                this.$root.$emit('cerrar-todos-los-editores');

                // Cerrar editores locales de forma síncrona
                this.comentarios.forEach((c, i) => {
                    if (c.toResponse) {
                        this.$set(this.comentarios[i], 'toResponse', false);
                        const editorKey = `editor-${c.ID}`;
                        if (window[editorKey]) {
                            try {
                                const editor = window[editorKey];
                                if (editor && typeof editor.destroy === 'function') {
                                    editor.destroy();
                                }
                                delete window[editorKey];
                            } catch (e) {
                                console.warn(`Error al destruir editor ${editorKey}:`, e);
                            }
                        }
                    }
                    if (c.toEdit) {
                        this.$set(this.comentarios[i], 'toEdit', false);
                        const editorKey = `editor-edit-${c.ID}`;
                        if (window[editorKey]) {
                            try {
                                const editor = window[editorKey];
                                if (editor && typeof editor.destroy === 'function') {
                                    editor.destroy();
                                }
                                delete window[editorKey];
                            } catch (e) {
                                console.warn(`Error al destruir editor ${editorKey}:`, e);
                            }
                        }
                    }
                });

                // Cerrar editores globales
                await this.cerrarTodosLosEditores();

                // Cerrar editores en componentes anidados (nivel 5+)
                await this.cerrarEditoresEnComponentesAnidados();

                // Limpieza adicional más agresiva para nivel 5+
                await this.limpiarTodosLosEditoresDelDOM();

                // Limpieza específica para editores problemáticos
                await this.limpiarEditoresProblematicos();

                // Esperar un tick para que se complete la limpieza
                await this.$nextTick();

                this.$set(this.comentarios[index], 'toEdit', true);

                // Esperar otro tick para que se renderice el elemento
                await this.$nextTick(async () => {
                    const editorElement = document.getElementById('editor-container-edit-' + comentario.ID);
                    if (!editorElement) {
                        console.warn('No se encontró el elemento editor-container-edit-' + comentario.ID);
                        return;
                    }

                    // Verificar que el elemento esté limpio
                    if (editorElement.innerHTML.trim() !== '') {
                        editorElement.innerHTML = '';
                    }

                    try {
                        await this.crearEditorEdicion(
                            editorElement,
                            `editor-edit-${comentario.ID}`,
                            comentario.CONTENIDO
                        );
                    } catch (error) {
                        console.error('Error al crear el editor de edición:', error);
                    }
                });

                this.$forceUpdate();
            },

            async toggleEditarComentarioCancel(index) {
                this.$set(this.comentarios[index], 'toEdit', false);
                await this.$nextTick(async () => {
                    if (window['editor-edit-' + this.comentarios[index].ID]) {
                        const editor = window['editor-edit-' + this.comentarios[index].ID];
                        if (editor._resizeObserver) {
                            editor._resizeObserver.disconnect();
                        }
                        if (editor && typeof editor.destroy === 'function') {
                            await editor.destroy();
                        }
                        delete window['editor-edit-' + this.comentarios[index].ID];
                    }
                });
                this.$forceUpdate();
            },

            async crearEditorEdicion(element, editorName, contenidoInicial) {
                try {
                    const editor = await BalloonEditor.create(element, {
                        autofocus: false,
                        placeholder: 'Edita tu comentario...',
                        blockToolbar: {
                            items: [
                                'heading', 'bold', 'italic',
                                '|', 'link', 'code',
                                '|', 'uploadImage',
                                '|', 'bulletedList'
                            ]
                        },
                        heading: {
                            options: [
                                { model: 'paragraph', title: 'Párrafo', class: 'ck-heading_paragraph' },
                                { model: 'heading1', view: 'h5', title: 'Título', class: 'ck-heading_heading1' }
                            ]
                        }
                    });

                    window[editorName] = editor;

                    this.wireBloguiMentions(editor, editorName);

                    editor.setData(contenidoInicial);

                    const editableElement = editor.ui.view.editable.element;

                    editableElement.style.overflow = 'hidden';
                    editableElement.style.resize = 'none';
                    editableElement.style.minHeight = '40px';
                    editableElement.style.height = 'auto';

                    function autoResize() {
                        editableElement.style.height = 'auto';
                        editableElement.style.height = (editableElement.scrollHeight + 2) + 'px';
                    }

                    editor.model.document.on('change:data', autoResize);
                    editor.editing.view.document.on('keydown', (evt, data) => {
                        if (data.keyCode === 13 && !data.shiftKey) {
                            data.preventDefault();
                            setTimeout(() => {
                                const btn = element.closest('.cont-com').querySelector('.btn-comenta');
                                if (btn) btn.click();
                            }, 0);
                        }
                    });

                    setTimeout(autoResize, 100);

                    const observer = new ResizeObserver(() => autoResize());
                    observer.observe(editableElement);
                    editor._resizeObserver = observer;

                    editor.editing.view.change(writer => {
                        const editable = editor.editing.view.document.getRoot();
                        writer.addClass('editor-custom-style', editable);
                        writer.setStyle('font-size', '14px', editable);
                        writer.setStyle('color', '#FFFFFF', editable);
                        writer.setStyle('line-height', '1.5', editable);
                    });

                    editor.editing.view.document.on('change:isFocused', (evt, name, isFocused) => {
                        if (isFocused) {
                            const editable = editor.editing.view.document.getRoot();
                            editor.editing.view.change(writer => {
                                writer.setStyle('font-size', '14px', editable);
                                writer.setStyle('line-height', '1.5', editable);
                                writer.setStyle('color', '#FFFFFF', editable);
                            });
                        }
                    });

                    if (!element.hasAttribute("data-no-focus")) {
                        editor.editing.view.focus();
                    }

                } catch (error) {
                    console.error('Error al crear el editor de edición:', error);
                }
            },

            async guardarEdicionComentario(event, editor, comentEd) {
                event.preventDefault();

                if (!this.usuario_sesion) {
                    Swal.fire({
                        title: '<strong>¡Debes iniciar sesión para editar comentarios!</strong>',
                        showConfirmButton: true,
                        showCancelButton: true,
                        focusConfirm: false,
                        confirmButtonText: 'Iniciar sesion',
                        cancelButtonText: 'Cancelar',
                        customClass: {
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

                const contenido = window[editor].getData();
                if (contenido === '') {
                    Swal.fire('Error', 'El comentario no puede estar vacío', 'error');
                    return;
                }

                const comentarioId = editor.split('-').pop();
                const extracto = comentEd.EXTRACTO;

                const comentario = {
                    author: this.usuario_sesion.ID,
                    contenido: contenido,
                    extracto: extracto
                };

                try {
                    const response = await axios.put(`${global_apiserver}/public/blogui/comentario?id=${comentarioId}`, comentario);

                    if (response.data.response === "success") {
                        const comentarioIndex = this.comentarios.findIndex(c => c.ID == comentarioId);
                        if (comentarioIndex !== -1) {
                            this.$set(this.comentarios[comentarioIndex], 'CONTENIDO', contenido);
                            this.$set(this.comentarios[comentarioIndex], 'EXTRACTO', extracto);
                            this.$set(this.comentarios[comentarioIndex], 'toEdit', false);
                        }

                        if (window[editor]) {
                            const editorInstance = window[editor];
                            if (editorInstance._resizeObserver) {
                                editorInstance._resizeObserver.disconnect();
                            }
                            await editorInstance.destroy();
                            delete window[editor];
                        }

                        Swal.fire({
                            title: 'Comentario actualizado',
                            icon: 'success',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });

                        this.$forceUpdate();
                    } else {
                        Swal.fire('Error', response.data.message || 'Error al actualizar el comentario', 'error');
                    }
                } catch (error) {
                    console.error('Error al actualizar comentario:', error);
                }
            },

            async eliminarComentario(comentarioId, index) {
                if (!this.usuario_sesion) {
                    Swal.fire({
                        title: '<strong>¡Debes iniciar sesión para eliminar comentarios!</strong>',
                        showConfirmButton: true,
                        showCancelButton: true,
                        focusConfirm: false,
                        confirmButtonText: 'Iniciar sesion',
                        cancelButtonText: 'Cancelar',
                        customClass: {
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

                // Confirmar eliminación
                const result = await Swal.fire({
                    title: '¿Eliminar comentario?',
                    text: "Esta acción no se puede deshacer",
                    showCancelButton: true,
                    confirmButtonColor: '#f1928D ',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Eliminar',
                    cancelButtonText: 'Cancelar',
                    width: '400px',
                    padding: '1rem',
                    customClass: {
                        popup: 'swal2-small',
                        title: 'titulo-comentario-eliminar',
                        content: 'swal2-content-small'
                    }
                });

                if (result.isConfirmed) {
                    try {
                        const response = await axios.delete(`${global_apiserver}/public/blogui/comentario?id=${comentarioId}&author=${this.usuario_sesion.ID}`);
                        if (response.data.response === "success") {
                            // Remover el comentario del array local
                            this.comentarios.splice(index, 1);

                            // Mostrar mensaje de éxito discreto
                            Swal.fire({
                                title: 'Comentario eliminado',
                                icon: 'success',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            });

                            this.$forceUpdate();
                        } else {
                            Swal.fire('Error', response.data.message || 'Error al eliminar el comentario', 'error');
                        }
                    } catch (error) {
                        console.error('Error al eliminar comentario:', error);
                        Swal.fire('Error', 'Error al eliminar el comentario', 'error');
                    }
                }
            },

            focusMainEditor() {
                this.comentarios.forEach((coment, index) => {
                    if (coment.toResponse) {
                        this.toggleResponderCancel(index);
                    }
                    if (coment.toEdit) {
                        this.toggleEditarComentarioCancel(index);
                    }
                });
            },
            closeComents() {
                this.$root.closeComents();
            },

            scrollToHightlight(id) {

                this.$root.scrollToHightlight(id);
            },

            async guardarComentario(event, editor, hightlight) {
                event.preventDefault();

                this.contenido = window[editor].getData();

                if (!this.usuario_sesion && this.contenido) {
                    Swal.fire({
                        title: '<strong>¡Debes iniciar sesión para comentar!</strong>',
                        showConfirmButton: true,
                        showCancelButton: true,
                        focusConfirm: false,
                        confirmButtonText: 'Iniciar sesion',
                        cancelButtonText: 'Cancelar',
                        customClass: {
                            cancelButton: 'swal-alerta-sesion-cancel',
                            confirmButton: 'swal-alerta-sesion-confirm'
                        },
                        didOpen: () => {
                            document.activeElement.blur(); //para quitar el focus, focusConrifm: false no me funcionó
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = './login';
                        }
                    });
                    return;
                }

                if (this.contenido === '') return;

                let thread = null;
                if (editor !== 'editor' && editor !== 'editorMain') {
                    let parts = editor.split('-');
                    let comentarioId = parts[1]; // ID del comentario al que responde

                    // Usar directamente el ID del comentario al que se responde
                    // No buscar el comentario principal, ya que queremos responder a este comentario específico
                    thread = parseInt(comentarioId);
                }

                // obtener el texto seleccionado
                let serialized = this.hightlight.serializedHightlighted;
                let text = this.hightlight.text;
                let extracto;
                if (serialized && text) {
                    extracto = JSON.stringify({
                        serialized,
                        text
                    });
                }
                if (!this.hightlight.htlr) {
                    extracto = null;
                }

                let comentario = {
                    id_articulo: parseInt(this.blogui),
                    author: this.usuario,
                    contenido: this.contenido,
                    thread: thread,
                    extracto
                }

                let response = await axios.post(`${global_apiserver}/public/blogui/comentario`, comentario);

                if (response.data.response === "success") {
                    const datosComentario = {
                        comentario: this.contenido,
                        idArticulo: parseInt(this.blogui),
                        id: response.data.data.id
                    };

                    this.$root.$emit('comentario-guardado', datosComentario);

                    window[editor].setData('');

                    // LÓGICA DE RECARGA CON VERIFICACIÓN DE ÁRBOL OBJETIVO
                    if (this.isThread) {
                        // Si estamos en un thread, verificar si está en el árbol del comentario objetivo
                        if (this.comentarioObjetivo && this.esThreadDelArbolObjetivo(this.thread)) {
                            // El thread está en el árbol del objetivo, recargar con objetivo
                            await this.cargarComentarioObjetivoRapido(false);
                        } else {
                            // El thread no está en el árbol del objetivo, recargar thread específico
                            await this.cargarRespuestasThread(false, true);
                        }
                    } else {
                        // Si estamos en comentarios principales (main comments)
                        if (this.comentarioObjetivo) {
                            // Si hay un comentario objetivo, hacer reload normal para mostrar el nuevo comentario principal
                            await this.cargarComentarios();
                        } else {
                            // Sin comentario objetivo, recarga normal
                            await this.cargarComentarios();
                        }
                    }

                    this.hilo_responder = {
                        responder: false,
                        comentario_respuesta: null,
                        usuario: null
                    };
                    // Actualizar el placeholder del editor correcto
                    if (this.isThread && thread) {
                        // Si estamos en un thread y tenemos thread válido, actualizar el placeholder del editor de respuestas
                        this.actualizarPlaceholder(`editor-${thread}`, `Escribe tu respuesta...`);
                    } else if (!this.isThread) {
                        // Si estamos en comentarios principales, actualizar el placeholder del editor principal
                        this.actualizarPlaceholder();
                    }
                    this.$nextTick(() => {
                        highlightComentario.removeHighlights([this.$root.selection]);
                        this.hightlight = {};
                        this.contenido = '';
                    });
                }
            },

            scrollToExtracto(text) {
                let extractoText = JSON.parse(text);
                if (extractoText.serialized) {
                    deserializeAndScroll(extractoText.serialized);
                }
            },
            quitarExtracto(obj) {
                if (!obj) return;
                if ('EXTRACTO' in obj) {
                    obj.EXTRACTO = null;
                } else if ('htlr' in obj) {
                    obj.htlr = null;
                }
            },

            scrollToComentarioObjetivoRapido() {
                if (!this.comentarioObjetivo) return;

                const maxAttempts = 30; // Aumentar a 30 intentos
                let attempts = 0;
                const retryDelay = 150; // Aumentar delay a 150ms para dar más tiempo al DOM

                const attemptScroll = () => {
                    const comentarioElement = document.getElementById(`comentario-${this.comentarioObjetivo}`);

                    if (comentarioElement) {
                        // Calcular posición mejorada para comentarios anidados
                        const elementRect = comentarioElement.getBoundingClientRect();
                        const windowHeight = window.innerHeight;
                        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                        // Detectar nivel de anidación basado en la estructura del DOM
                        let nivelReal = 1; // Nivel por defecto

                        // Buscar el elemento padre más cercano que sea un comentario
                        let elementoPadre = comentarioElement.parentElement;
                        while (elementoPadre && elementoPadre !== document.body) {
                            if (elementoPadre.classList.contains('comentario-item') ||
                                elementoPadre.id && elementoPadre.id.startsWith('comentario-')) {
                                nivelReal++;
                            }
                            elementoPadre = elementoPadre.parentElement;
                        }

                        // Calcular margen dinámico basado en el nivel real de anidación
                        let marginTop;
                        if (nivelReal >= 5) {
                            // Para niveles 5+ usar margen mínimo
                            marginTop = Math.min(windowHeight * 0.1, 60);
                        } else if (nivelReal >= 3) {
                            // Para niveles 3-4 usar margen pequeño
                            marginTop = Math.min(windowHeight * 0.08, 50);
                        } else {
                            // Para niveles 1-2 usar margen mínimo
                            marginTop = Math.min(windowHeight * 0.05, 30);
                        }

                        const idealPosition = scrollTop + elementRect.top - marginTop;

                        // Asegurar que no se vaya más arriba del inicio de la página
                        const finalPosition = Math.max(0, idealPosition);

                        // Asegurar que el comentario esté visible en la parte superior de la ventana
                        let scrollPosition = finalPosition;

                        // Verificar que el comentario no quede muy abajo en la ventana
                        const elementTop = elementRect.top + scrollTop;
                        const currentViewTop = scrollTop;
                        const currentViewBottom = scrollTop + windowHeight;

                        // Si el comentario está en la parte inferior de la ventana, ajustar
                        if (elementTop > currentViewBottom - (windowHeight * 0.3)) {
                            // Posicionar el comentario en la parte superior de la ventana
                            scrollPosition = elementTop - (windowHeight * 0.1);
                        }

                        // Hacer scroll a la posición calculada
                        window.scrollTo({
                            top: scrollPosition,
                            behavior: 'smooth'
                        });

                        console.warn('Scroll realizado hacia comentario objetivo:', this.comentarioObjetivo, 'Nivel real:', nivelReal, 'Margen:', marginTop, 'Posición final:', scrollPosition);
                        comentarioElement.classList.add('comentario-objetivo-resaltado');

                        setTimeout(() => {
                            comentarioElement.classList.remove('comentario-objetivo-resaltado');
                        }, 1500);

                        if (window.location.hash === `#comentario-${this.comentarioObjetivo}`) {
                            history.replaceState(null, null, window.location.pathname + window.location.search);
                        }
                        return true; // Success
                    } else {
                        console.warn('⚠️ Elemento no encontrado.');
                        attempts++;
                        if (attempts < maxAttempts) {
                            setTimeout(attemptScroll, retryDelay);
                        } else {
                            console.warn(`No se encontró el elemento del comentario objetivo después de ${maxAttempts} intentos: ${this.comentarioObjetivo}`);
                        }
                        return false; // Keep trying
                    }
                };


                setTimeout(attemptScroll, 200);
            },

            scrollToComentarioObjetivo() {
                if (!this.comentarioObjetivo) return;

                const comentarioElement = document.getElementById(`comentario-${this.comentarioObjetivo}`);
                if (comentarioElement) {
                    // Hacer scroll suave hacia el comentario
                    comentarioElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    // Agregar una clase de resaltado temporal
                    comentarioElement.classList.add('comentario-objetivo-resaltado');

                    // Remover la clase después de 1 segundo
                    setTimeout(() => {
                        comentarioElement.classList.remove('comentario-objetivo-resaltado');
                    }, 2000);

                    // Limpiar el hash después del scroll
                    setTimeout(() => {
                        if (window.location.hash === `#comentario-${this.comentarioObjetivo}`) {
                            // Usar history.replaceState para limpiar el hash sin afectar el historial
                            history.replaceState(null, null, window.location.pathname + window.location.search);
                        }
                    }, 1500);

                    console.warn('Scroll realizado hacia comentario objetivo:', this.comentarioObjetivo);
                } else {
                    console.warn('No se encontró el elemento del comentario objetivo:', this.comentarioObjetivo);
                }
            },
            SesionUsuarioFoto() { /* Si hay foto la tomo del repo y sino toma la foto por default */
                if (this.usuario_sesion && this.usuario_sesion.FOTO_PERFIL) {
                    return global_reposerver + '/public/' + this.usuario_sesion.FOTO_PERFIL;
                }
                else {
                    return this.ref_rel + 'assets/images/perfil_cuadrado.svg';
                }
            },
            async actualizarPlaceholder(editorName, nuevoPlaceholder) {
                if (!editorName) {
                    console.warn('⚠️ actualizarPlaceholder: editorName es undefined');
                    return;
                }

                if (window[editorName]) {
                    const editor = window[editorName];

                    // Verificar que el editor esté completamente inicializado
                    if (!editor.editing || !editor.editing.view) {
                        console.warn(`⚠️ actualizarPlaceholder: Editor ${editorName} no está completamente inicializado`);
                        return;
                    }

                    const view = editor.editing.view;
                    const root = view.document.getRoot();

                    // Actualizar el placeholder
                    view.change(writer => {
                        writer.setAttribute('data-placeholder', nuevoPlaceholder, root);
                        writer.setStyle('font-size', '14px', root);
                        writer.setStyle('padding', '5px', root);
                    });
                    // Forzar a que cada que el editor gane foco, se mantenga el estilo
                    editor.editing.view.document.on('change:isFocused', (evt, name, isFocused) => {
                        if (isFocused) {
                            view.change(writer => {
                                writer.setStyle('font-size', '14px', root);
                                writer.setStyle('padding', '5px', root);
                            });
                        }
                    });

                    editor.editing.view.focus();
                } else {
                    console.warn(`⚠️ actualizarPlaceholder: Editor ${editorName} no existe en window`);
                }
            },
            async cerrarTodosLosEditores() {
                // 1. Cierra editores de este componente
                const cierresLocales = this.comentarios.map(async (coment, index) => {
                    if (coment.toResponse) {
                        await this.toggleResponderCancel(index);
                    }
                    if (coment.toEdit) {
                        await this.toggleEditarComentarioCancel(index);
                    }
                });
                await Promise.all(cierresLocales);

                // 2. Llama recursivamente a subcomponentes hijos
                const cierresHijos = Object.values(this.$refs).flatMap(ref => {
                    const children = Array.isArray(ref) ? ref : [ref];
                    return children.map(child => {
                        if (typeof child.cerrarTodosLosEditores === 'function') {
                            return child.cerrarTodosLosEditores(); // esto también puede ser async
                        }
                    }).filter(Boolean);
                });

                await Promise.all(cierresHijos);
            },
            perfilURL(coment) {
                let destino;
                if (coment.AUTHOR && this.usuario_sesion && coment.AUTHOR == this.usuario_sesion.ID) {
                    destino = `<?php echo $ref_rel ?>mis-articulos`;
                } else {
                    destino = `<?php echo $ref_rel ?>perfil?id=${coment.AUTHOR}`;
                }

                // Redirigir a la URL del perfil
                window.location.href = destino;
            },
            async userHasLiked(comentarioId) {
                let result = false;
                if (this.usuario_sesion) {
                    try {
                        const { data } = await axios.get(`${global_apiserver}/public/blogui/comentario/usuariolikes/?id_articulo=${this.blogui}&id_usuario=${this.usuario_sesion.ID}&id_comentario=${comentarioId}`);
                        result = data.like;
                    } catch (e) {
                        console.warn(`Error al tratar de verificar like en comentario ${comentarioId}: ${e}`);
                    }
                }
                return result;
            },

            // Función auxiliar para buscar un comentario en respuestas anidadas
            buscarComentarioEnRespuestas(comentarios, comentarioId) {
                if (!comentarios || !Array.isArray(comentarios)) {
                    return null;
                }

                for (const comentario of comentarios) {
                    if (comentario.ID == comentarioId) {
                        return comentario;
                    }
                    if (comentario.respuestas && comentario.respuestas.length > 0) {
                        const encontrado = this.buscarComentarioEnRespuestas(comentario.respuestas, comentarioId);
                        if (encontrado) {
                            return encontrado;
                        }
                    }
                }
                return null;
            },

            // Función auxiliar para encontrar el comentario principal (THREAD) de un comentario anidado
            encontrarComentarioPrincipal(comentarioId) {

                // Obtener los comentarios del componente raíz
                const comentariosRaiz = this.isThread ? this.$parent.comentarios : this.comentarios;

                // Buscar recursivamente el comentario principal
                const buscarComentarioPrincipal = (comentarios, idBuscado) => {
                    for (const coment of comentarios) {
                        // Si este comentario es el que estamos buscando
                        if (coment.ID == idBuscado) {
                            // Si es un comentario principal (sin THREAD), devolver su ID
                            if (!coment.THREAD || coment.THREAD === null) {
                                return coment.ID;
                            }
                            // Si tiene THREAD, buscar el comentario principal
                            return buscarComentarioPrincipal(comentariosRaiz, coment.THREAD);
                        }

                        // Buscar recursivamente en las respuestas
                        if (coment.respuestas && coment.respuestas.length > 0) {
                            const resultado = buscarComentarioPrincipal(coment.respuestas, idBuscado);
                            if (resultado) return resultado;
                        }
                    }
                    return null;
                };

                const resultado = buscarComentarioPrincipal(comentariosRaiz, comentarioId);
                return resultado;
            },

            // Función auxiliar para determinar si un comentario está en el árbol del comentario objetivo
            esComentarioRelacionadoConObjetivo(comentarioId) {
                if (!this.comentarioObjetivo) return false;

                // Si es el comentario objetivo mismo
                if (comentarioId == this.comentarioObjetivo) return true;

                // Obtener los comentarios del componente raíz
                const comentariosRaiz = this.isThread ? this.$parent.comentarios : this.comentarios;

                // Buscar recursivamente si el comentario está en el árbol del objetivo
                const buscarEnArbol = (comentarios, objetivoId) => {
                    for (const coment of comentarios) {
                        // Si este comentario es el que estamos verificando
                        if (coment.ID == comentarioId) {
                            // Verificar si el objetivo está en las respuestas de este comentario
                            const objetivoEnRespuestas = this.buscarComentarioEnRespuestas(coment.respuestas || [], objetivoId);
                            if (objetivoEnRespuestas) return true;
                        }

                        // Si encontramos el objetivo, verificar si el comentarioId está en su árbol
                        if (coment.ID == objetivoId) {
                            const comentarioEnRespuestas = this.buscarComentarioEnRespuestas(coment.respuestas || [], comentarioId);
                            if (comentarioEnRespuestas) return true;
                        }

                        // Buscar recursivamente en respuestas
                        if (coment.respuestas && coment.respuestas.length > 0) {
                            const encontrado = buscarEnArbol(coment.respuestas, objetivoId);
                            if (encontrado) return true;
                        }
                    }
                    return false;
                };

                return buscarEnArbol(comentariosRaiz, this.comentarioObjetivo);
            },

            // Función auxiliar para determinar si el comentario objetivo es una respuesta anidada
            esComentarioObjetivoRespuestaAnidada() {
                if (!this.comentarioObjetivo) return false;

                // Buscar el comentario objetivo en los comentarios principales
                const comentarioObjetivoEnPrincipales = this.comentarios.find(c => c.ID == this.comentarioObjetivo);

                // Si no está en los principales, es una respuesta anidada
                return !comentarioObjetivoEnPrincipales;
            },

            async cargarLikesComentarios() {
                // Función recursiva para cargar likes de comentarios y sus respuestas
                const cargarLikesRecursivamente = async (comentarios) => {
                    const promises = [];

                    for (const coment of comentarios) {
                        // Cargar like del comentario principal
                        promises.push(
                            (async () => {
                                try {
                                    this.$set(coment, 'isLike', await this.userHasLiked(coment.ID));
                                } catch (error) {
                                    console.warn('Error cargando like para comentario:', coment.ID, error);
                                    this.$set(coment, 'isLike', false);
                                }
                            })()
                        );

                        // Cargar likes de las respuestas si existen
                        if (coment.respuestas && Array.isArray(coment.respuestas)) {
                            promises.push(cargarLikesRecursivamente(coment.respuestas));
                        }
                    }

                    await Promise.all(promises);
                };

                // Función para cargar likes de comentarios colapsados que tienen respuestas
                const cargarLikesComentariosColapsados = async () => {
                    const promises = [];

                    const procesarComentario = async (comentario) => {
                        // Si el comentario tiene respuestas pero no están cargadas (colapsado)
                        if (comentario.TOTAL_RESPUESTAS > 0 && (!comentario.respuestas || comentario.respuestas.length === 0)) {
                            try {
                                // Cargar las respuestas temporalmente para obtener sus likes
                                let urlRespuestas = `${global_apiserver}/public/blogui/comentario/respuestas/?thread_id=${comentario.ID}`;
                                if (this.usuario_sesion && this.usuario_sesion.ID) {
                                    urlRespuestas += `&usuario_actual=${this.usuario_sesion.ID}`;
                                }
                                const response = await axios.get(urlRespuestas);

                                if (response.data && response.data.response === 'success') {
                                    const respuestas = response.data.data;

                                    // Procesar cada respuesta para cargar sus likes
                                    for (const respuesta of respuestas) {
                                        promises.push(
                                            (async () => {
                                                try {
                                                    // Cargar like de la respuesta
                                                    const isLike = await this.userHasLiked(respuesta.ID);

                                                    // Buscar la respuesta en el DOM y actualizar su isLike
                                                    const respuestaEncontrada = this.buscarComentarioEnRespuestas([comentario], respuesta.ID);
                                                    if (respuestaEncontrada) {
                                                        this.$set(respuestaEncontrada, 'isLike', isLike);
                                                    }

                                                    // Si la respuesta tiene respuestas propias, procesarlas también
                                                    if (respuesta.TOTAL_RESPUESTAS > 0) {
                                                        await procesarComentario(respuesta);
                                                    }
                                                } catch (error) {
                                                    console.warn('Error cargando like para respuesta colapsada:', respuesta.ID, error);
                                                }
                                            })()
                                        );
                                    }
                                }
                            } catch (error) {
                                console.warn('Error cargando respuestas colapsadas para comentario:', comentario.ID, error);
                            }
                        }

                        // Si el comentario ya tiene respuestas cargadas, procesarlas recursivamente
                        if (comentario.respuestas && Array.isArray(comentario.respuestas)) {
                            for (const respuesta of comentario.respuestas) {
                                await procesarComentario(respuesta);
                            }
                        }
                    };

                    // Procesar todos los comentarios principales
                    for (const comentario of this.comentarios) {
                        await procesarComentario(comentario);
                    }

                    await Promise.all(promises);
                };

                // Cargar likes de todos los comentarios y sus respuestas anidadas
                await cargarLikesRecursivamente(this.comentarios);

                // Cargar likes de comentarios colapsados que tienen respuestas
                await cargarLikesComentariosColapsados();
            },
            async toggleCommentLike(index) {
                // Prevenir múltiples ejecuciones simultáneas
                if (this.comentarios[index].isProcessingLike) {
                    return;
                }

                // Marcar que se está procesando
                this.comentarios[index].isProcessingLike = true;

                if (!this.usuario_sesion) {
                    this.comentarios[index].isProcessingLike = false;
                    Swal.fire({
                        title: '<strong>¡Debes iniciar sesión para dar like a los comentarios!</strong>',
                        showConfirmButton: true,
                        showCancelButton: true,
                        focusConfirm: false,
                        confirmButtonText: 'Iniciar sesion',
                        cancelButtonText: 'Cancelar',
                        customClass: {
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


                const id_usuario = this.usuario_sesion.ID;

                // Nos aseguramos de tener el estado real del like
                const currentlyLiked = await this.userHasLiked(this.comentarios[index].ID);
                if (currentlyLiked !== this.comentarios[index].isLike) {
                    this.$set(this.comentarios[index], 'isLike', currentlyLiked);
                }

                try {
                    const toggleLikeUrl = currentlyLiked ? `${global_apiserver}/public/blogui/comentario/quitarlike` : `${global_apiserver}/public/blogui/comentario/like`;
                    const method = currentlyLiked ? 'PUT' : 'POST';
                    const likePayload = {
                        id_usuario: id_usuario,
                        id_articulo: this.blogui,
                        id_comentario: this.comentarios[index].ID
                    };
                    const { data } = await axios.request({
                        method: method,
                        url: toggleLikeUrl,
                        data: likePayload
                    });

                    if (data.response === 'success') {
                        this.$set(this.comentarios[index], 'isLike', data.data.like);
                        this.comentarios[index].LIKES = data.data.count;

                        if (data.data.like && !currentlyLiked) {
                            await this.enviarNotificacionLikeComentario(this.comentarios[index]);
                        }
                    } else {
                        Swal.fire('Error', `Error al intentar actualizar like, causa: ${data.message}`, 'error');
                        console.warn(`Error actualizando like, causa: ${data.message}`);
                    }
                } catch (e) {
                    Swal.fire('Error', 'Error al intentar actualizar like, intente nuevamente', 'error');
                    console.warn(`Error actualizando like, causa: ${e}`);
                } finally {
                    // Siempre liberar el flag de procesamiento
                    this.comentarios[index].isProcessingLike = false;
                }

                this.$forceUpdate();
            },
            async obtenerUrlBaseSitio() {
                try {
                    const response = await axios.get(`${global_apiserver}/public/blogui/config/sitio_blogui/`);
                    if (response.data.response === 'success') {
                        return response.data.data.sitio_url;
                    } else {
                        // Fallback a la URL actual si no se puede obtener la configuración
                        return window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '');
                    }
                } catch (error) {
                    console.error('Error al obtener URL base del sitio:', error);
                    // Fallback a la URL actual
                    return window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '');
                }
            },
            async enviarNotificacionLikeComentario(comentario) {
                try {

                    // Solo enviar notificación si no es el propio autor del comentario
                    if (this.usuario_sesion?.ID === comentario.AUTHOR) {
                        return; // No enviar notificación si el usuario da like a su propio comentario
                    }

                    // Obtener datos del autor del comentario
                    const datosAutor = await this.obtenerDatosAutorComentario(comentario.AUTHOR);

                    if (!datosAutor || !datosAutor.email) {
                        console.warn("No se pueden obtener los datos del autor del comentario");
                        return;
                    }

                    // Obtener datos del usuario que da like
                    const usuarioInteractor = this.usuario_sesion;
                    if (!usuarioInteractor || !usuarioInteractor.USUARIO) {
                        console.warn("No se pueden obtener los datos del usuario");
                        return;
                    }

                    // Obtener URL base del sitio y construir link completo con anchor del comentario
                    const sitioUrl = await this.obtenerUrlBaseSitio();
                    // Construir link que incluya el anchor del comentario para redirección directa
                    const linkCompletoComentario = `${sitioUrl}/articulo?id=${this.blogui}&edit=false&progreso_lectura=100.000#comentario-${comentario.ID}`;
                    const linkFotoPerfil = usuarioInteractor.FOTO_PERFIL ? `${global_reposerver}/public/${usuarioInteractor.FOTO_PERFIL}` : `${sitioUrl}/assets/images/perfil-1.png`;

                    // Preparar datos para el correo
                    const datosCorreo = {
                        email_receptor: datosAutor.email,
                        id_usuario_receptor: datosAutor.id,
                        imagen_circular: linkFotoPerfil,
                        usuario_receptor: datosAutor.usuario || 'Usuario',
                        usuario_interactor: usuarioInteractor.USUARIO || 'Usuario',
                        tipo_interaccion: 'ha dado like a tu comentario',
                        contenido_interactuado: "",
                        link: linkCompletoComentario
                    };



                    // Enviar notificación
                    const response = await axios.post(`${global_apiserver}/public/blogui/email_notificacion_like_comentario/`, datosCorreo);

                    if (response.data.response === 'success') {
                        console.warn("Notificación de like al comentario enviada exitosamente");
                    } else {
                        console.warn("Error al enviar notificación de like al comentario:", response.data.message);
                    }
                } catch (error) {
                    console.error('Error al enviar notificación de like al comentario:', error);
                }
            },

            // Función auxiliar para obtener datos del autor del comentario
            async obtenerDatosAutorComentario(autorId) {
                try {

                    const response = await axios.get(`${global_apiserver}/public/blogui/usuario/?ID=${autorId}`);
                    if (response.data.response === 'success') {
                        const usuario = response.data.data;

                        return {
                            id: usuario.ID,
                            email: usuario.EMAIL,
                            usuario: usuario.USUARIO
                        };
                    }
                } catch (error) {
                    console.error('Error al obtener datos del autor del comentario:', error);
                }
                return null;
            },
            async obtenerUsuariosLikesComentario(idComentario) {
                try {
                    const idUsuarioActual = this.usuario_sesion.ID;

                    const response = await axios.get(
                        `${global_apiserver}/public/blogui/comentario/likes-users/?id_comentario=${idComentario}&id_usuario=${idUsuarioActual}`
                    );



                    if (response.data.response === 'success') {
                        const usuarios = response.data.data || [];
                        return usuarios.map(usuario => ({
                            ID: usuario.ID,
                            NOMBRE: usuario.BLOQUEADO ? 'Usuario bloqueado' : usuario.NOMBRE,
                            USUARIO: usuario.BLOQUEADO ? 'usuario_bloqueado' : usuario.USUARIO,
                            FOTO_PERFIL: usuario.BLOQUEADO ? null : usuario.FOTO_PERFIL,
                            esSeguido: usuario.BLOQUEADO ? false : (usuario.esSeguido || false),
                            BLOQUEADO: usuario.BLOQUEADO || false
                        }));
                    } else {
                        console.error('Error al obtener usuarios del comentario:', response.data.message);
                        return [];
                    }

                } catch (error) {
                    console.error('Error en petición de usuarios likes del comentario:', error);
                    return [];
                }
            },
            async mostrarPreviewLikesComentario(idComentario, totalLikes) {
                // Solo mostrar si hay likes
                if (totalLikes === 0) {
                    return;
                }

                const comentario = this.comentarios.find(c => c.ID === idComentario);
                if (!comentario) {
                    return;
                }

                // Si no tenemos los datos de usuarios, obtenerlos
                if (!comentario.likesUsers || comentario.likesUsers.length === 0) {
                    comentario.likesUsers = await this.obtenerUsuariosLikesComentario(idComentario);
                    comentario.likesPreviewUsers = comentario.likesUsers.slice(0, 5);
                }

                // Mostrar la previsualización usando Vue.set para asegurar reactividad
                Vue.set(comentario, 'showLikesPreview', true);
                this.$forceUpdate();
            },
            ocultarPreviewLikesComentario(idComentario) {
                const comentario = this.comentarios.find(c => c.ID === idComentario);
                if (comentario) {
                    Vue.set(comentario, 'showLikesPreview', false);
                }
                this.$forceUpdate();
            },
            async abrirModalLikesComentario(idComentario, totalLikes) {
                // Solo abrir si hay likes
                if (totalLikes === 0) {
                    return;
                }

                const comentario = this.comentarios.find(c => c.ID === idComentario);
                if (!comentario) {
                    return;
                }

                // Si no tenemos los datos de usuarios, obtenerlos
                if (!comentario.likesUsers || comentario.likesUsers.length === 0) {
                    comentario.likesUsers = await this.obtenerUsuariosLikesComentario(idComentario);
                }

                // Abrir el modal usando Vue.set para asegurar reactividad
                Vue.set(comentario, 'showLikesModal', true);
                this.$forceUpdate();
            },
            cerrarModalLikesComentario(idComentario) {
                const comentario = this.comentarios.find(c => c.ID === idComentario);
                if (comentario) {
                    Vue.set(comentario, 'showLikesModal', false);
                }
                this.$forceUpdate();
            },
            async seguirUsuario(idUsuario, usuario) {
                try {
                    if (!window.isUserAuthenticated()) return;

                    let follow = {
                        id_usuario: window.BLOGUI_USER_ID,
                        id_follow: idUsuario
                    };

                    if (follow.id_usuario === follow.id_follow) {
                        return;
                    }

                    await axios.post(`${global_apiserver}/public/blogui/usuario/seguir`, follow);

                    this.comentarios.forEach(comentario => {
                        if (comentario.likesUsers) {
                            const usuarioIndex = comentario.likesUsers.findIndex(u => u.ID === idUsuario);
                            if (usuarioIndex !== -1) {
                                Vue.set(comentario.likesUsers[usuarioIndex], 'esSeguido', true);
                            }
                        }
                        if (comentario.likesPreviewUsers) {
                            const usuarioPreviewIndex = comentario.likesPreviewUsers.findIndex(u => u.ID === idUsuario);
                            if (usuarioPreviewIndex !== -1) {
                                Vue.set(comentario.likesPreviewUsers[usuarioPreviewIndex], 'esSeguido', true);
                            }
                        }
                    });

                    this.$forceUpdate();

                    // Mostrar mensaje de éxito
                    Swal.fire({
                        title: '<strong>¡Perfecto!</strong>',
                        html: `<p>Ahora sigues a ${usuario.NOMBRE}</p>`,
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

                } catch (error) {
                    console.error('Error al seguir usuario:', error);
                    Swal.fire('Error', 'No se pudo seguir al usuario', 'error');
                }
            },
            async dejarDeSeguirUsuario(idUsuario, usuario) {
                try {
                    if (!window.isUserAuthenticated()) return;

                    let follow = {
                        id_usuario: window.BLOGUI_USER_ID,
                        id_follow: idUsuario
                    };

                    if (follow.id_usuario === follow.id_follow) {
                        return;
                    }

                    await axios.put(`${global_apiserver}/public/blogui/usuario/noseguir`, follow);

                    this.comentarios.forEach(comentario => {
                        if (comentario.likesUsers) {
                            const usuarioIndex = comentario.likesUsers.findIndex(u => u.ID === idUsuario);
                            if (usuarioIndex !== -1) {
                                Vue.set(comentario.likesUsers[usuarioIndex], 'esSeguido', false);
                            }
                        }
                        if (comentario.likesPreviewUsers) {
                            const usuarioPreviewIndex = comentario.likesPreviewUsers.findIndex(u => u.ID === idUsuario);
                            if (usuarioPreviewIndex !== -1) {
                                Vue.set(comentario.likesPreviewUsers[usuarioPreviewIndex], 'esSeguido', false);
                            }
                        }
                    });

                    this.$forceUpdate();

                    Swal.fire({
                        title: '<strong>Listo</strong>',
                        html: `<p>Ya no sigues a ${usuario.NOMBRE}</p>`,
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

                } catch (error) {
                    console.error('Error al dejar de seguir usuario:', error);
                    Swal.fire('Error', 'No se pudo dejar de seguir al usuario', 'error');
                }
            },
            /* ================== MENCIONES /BLOGUI ================== */
            wireBloguiMentions(editor, editorName) {
                const editable = editor.ui.view.editable.element;

                editable.addEventListener('keydown', (e) => {
                    if (!this.mentionBox.visible) return;

                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        if (this.mentionBox.items.length) {
                            this.mentionBox.index = (this.mentionBox.index + 1) % this.mentionBox.items.length;
                            this.renderMentionBox();
                        }
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        if (this.mentionBox.items.length) {
                            this.mentionBox.index = (this.mentionBox.index - 1 + this.mentionBox.items.length) % this.mentionBox.items.length;
                            this.renderMentionBox();
                        }
                    } else if (e.key === 'Enter') {
                        if (this.mentionBox.items.length) {
                            e.preventDefault();
                            if (this.mentionBox.type === 'user') {
                                this.applyUserMention(
                                    this.mentionBox.items[this.mentionBox.index],
                                    editor,
                                    editorName
                                );
                            } else {
                                this.applyBloguiMention(
                                    this.mentionBox.items[this.mentionBox.index],
                                    editor,
                                    editorName
                                );
                            }
                        }
                    } else if (e.key === 'Escape') {
                        this.closeMentionBox();
                    }
                });

                editor.model.document.on('change:data', () => {
                    this.onEditorTypingForMention(editor, editorName);
                });

                editor.editing.view.document.on('change:isFocused', (evt, name, isFocused) => {
                    if (!isFocused) this.closeMentionBox();
                });
            },

            onEditorTypingForMention(editor, editorName) {
                queueMicrotask(() => this._processMention(editor, editorName));
            },

            _processMention(editor, editorName) {
                if (this._mentionJustInserted) {
                    const { textBefore } = this.getDomTextBeforeCaret();
                    const lastChar = (textBefore || '').slice(-1);
                    if (/\s|,|\.|\!|\?|;|:/.test(lastChar)) {
                        this._mentionJustInserted = false;
                    } else {
                        return;
                    }
                }

                const domInfo = this.getDomTextBeforeCaret();
                const text = this.getAccurateTokenBeforeCaret(domInfo.range);

                const matchArticle = text.match(/(?:^|[\s\n\r>])\/([^\s<>{}\[\]\(\)]*)$/u);
                const matchUser = text.match(/(?:^|[\s>])@([^\s@<>{}\[\]\(\)]*)$/u);

                if (matchArticle) {
                    const query = matchArticle[1] || "";
                    this.mentionBox.query = query;
                    this.mentionBox.type = 'article';
                    this.mentionBox.editorName = editorName;

                    if (domInfo.range) {
                        const r = domInfo.range.getClientRects()[0] || domInfo.range.getBoundingClientRect();
                        if (r) this.mentionBox.anchorRect = r;
                    }

                    this.fetchBloguiSuggestionsDebounced(query);
                    return;
                }

                if (matchUser) {
                    const query = matchUser[1] || "";
                    this.mentionBox.query = query;
                    this.mentionBox.type = 'user';
                    this.mentionBox.editorName = editorName;

                    if (domInfo.range) {
                        const r = domInfo.range.getClientRects()[0] || domInfo.range.getBoundingClientRect();
                        if (r) this.mentionBox.anchorRect = r;
                    }

                    this.fetchUserSuggestionsDebounced(query);
                    return;
                }

                clearTimeout(this._debounceMentionTimer);
                this.closeMentionBox();
            },

            getDomTextBeforeCaret() {
                const sel = document.getSelection();
                if (!sel || sel.rangeCount === 0)
                    return { textBefore: '', range: null };

                const range = sel.getRangeAt(0).cloneRange();
                const caretNode = range.startContainer;
                const caretOffset = range.startOffset;

                const walker = document.createTreeWalker(
                    document.body,
                    NodeFilter.SHOW_TEXT,
                    null,
                    false
                );

                let textBefore = "";
                let current;

                while ((current = walker.nextNode())) {
                    if (current === caretNode) {
                        textBefore += current.textContent.slice(0, caretOffset);
                        break;
                    } else {
                        textBefore += current.textContent;
                    }
                }

                return { textBefore, range };
            },

            getAccurateTokenBeforeCaret(range) {
                if (!range) return "";

                const node = range.startContainer;
                let text = "";

                if (node.nodeType === Node.TEXT_NODE) {
                    text = node.textContent.slice(0, range.startOffset);
                } else if (node.nodeType === Node.ELEMENT_NODE) {
                    const walker = document.createTreeWalker(node, NodeFilter.SHOW_TEXT, null);
                    let lastTextNode = null;
                    while (walker.nextNode()) lastTextNode = walker.currentNode;
                    if (lastTextNode) text = lastTextNode.textContent;
                }

                return text
                    .replace(/\u200B/g, "")
                    .replace(/\u00A0/g, " ")
                    .trimEnd();
            },

            stripHtml(html) {
                const div = document.createElement('div');
                div.innerHTML = html;
                return (div.textContent || div.innerText || "").replace(/\u00A0/g, ' ');
            },

            fetchBloguiSuggestionsDebounced(query) {
                clearTimeout(this._debounceMentionTimer);
                this._debounceMentionTimer = setTimeout(async () => {
                    try {
                        let endpoint, params;

                        if ((this.usuario_sesion && this.usuario_sesion.ID) && query === "") {
                            // Solo "//" → mostrar MIS bloguis recientes
                            endpoint = `${global_apiserver}/public/blogui/buscar-mis-blogui-mencion`;
                            params = { q: "", id_usuario: this.usuario_sesion.ID };
                            const { data } = await axios.get(endpoint, { params });
                            this.renderMentionResults(data);
                            return;
                        }

                        // Hay texto → buscar en TODOS
                        endpoint = `${global_apiserver}/public/blogui/buscar-blogui-mencion`;
                        params = { q: query };
                        if (this.usuario_sesion && this.usuario_sesion.ID) {
                            params.usuario_actual = this.usuario_sesion.ID;
                        }
                        const respGeneral = await axios.get(endpoint, { params });

                        // Opcional: anteponer mis coincidencias
                        let data = respGeneral.data;
                        if (this.usuario_sesion && this.usuario_sesion.ID) {
                            const respMine = await axios.get(`${global_apiserver}/public/blogui/buscar-mis-blogui-mencion`, {
                                params: { q: query, id_usuario: this.usuario_sesion.ID }
                            });
                            if (respMine.data?.response === 'success') {
                                // Convertir ambos a arrays si es necesario
                                let mine = [];
                                if (Array.isArray(respMine.data.data)) {
                                    mine = respMine.data.data;
                                } else if (respMine.data.data && typeof respMine.data.data === 'object') {
                                    mine = Object.values(respMine.data.data);
                                }

                                let all = [];
                                if (Array.isArray(data.data)) {
                                    all = data.data;
                                } else if (data.data && typeof data.data === 'object') {
                                    all = Object.values(data.data);
                                }

                                const merged = [...mine, ...all].filter((x, i, arr) => x && x.ID && arr.findIndex(y => y.ID === x.ID) === i);
                                data = { response: 'success', data: merged };
                            }
                        }

                        this.renderMentionResults(data);
                    } catch (e) {
                        this.closeMentionBox();
                    }
                }, 180);
            },

            renderMentionResults(data) {
                if (data?.response === 'success') {
                    // Convertir objeto a array si es necesario
                    let arr = [];
                    if (Array.isArray(data.data)) {
                        arr = data.data;
                    } else if (data.data && typeof data.data === 'object') {
                        arr = Object.values(data.data);
                    }

                    this.mentionBox.items = arr
                        .filter(r => r && r.TITULO && String(r.TITULO).trim() !== "")
                        .map(r => ({
                            ...r,
                            AUTHOR_PHOTO: r.AUTHOR_PHOTO ? `${global_reposerver}/public/${r.AUTHOR_PHOTO}` : './assets/images/perfil_cuadrado.svg'
                        }))
                        .filter(x => x.ID);
                    this.mentionBox.index = 0;
                    this.mentionBox.items.length ? this.openMentionBox() : this.closeMentionBox();
                } else {
                    this.closeMentionBox();
                }
            },

            fetchUserSuggestionsDebounced(query) {
                clearTimeout(this._debounceMentionTimer);
                this._debounceMentionTimer = setTimeout(async () => {
                    try {
                        const usuario_actual = this.usuario_sesion?.ID || window.BLOGUI_USER_ID || 0;

                        if (usuario_actual > 0 && query === "") {
                            const endpoint = `${global_apiserver}/public/blogui/buscar-usuarios-seguidos-mencion`;
                            const params = { q: "", id_usuario: usuario_actual };
                            const { data } = await axios.get(endpoint, { params });
                            this.renderUserMentionResults(data);
                            return;
                        }

                        let params = { q: query };
                        if (usuario_actual > 0) {
                            params.usuario_actual = usuario_actual;
                        }
                        const { data } = await axios.get(`${global_apiserver}/public/blogui/buscar-usuarios-mencion`, { params });

                        let merged = data;
                        if (usuario_actual > 0) {
                            const respSeg = await axios.get(`${global_apiserver}/public/blogui/buscar-usuarios-seguidos-mencion`, { params: { q: query, id_usuario: usuario_actual } });
                            if (respSeg.data?.response === 'success') {
                                // Convertir ambos a arrays si es necesario
                                let mine = [];
                                if (Array.isArray(respSeg.data.data)) {
                                    mine = respSeg.data.data;
                                } else if (respSeg.data.data && typeof respSeg.data.data === 'object') {
                                    mine = Object.values(respSeg.data.data);
                                }

                                let all = [];
                                if (Array.isArray(data.data)) {
                                    all = data.data;
                                } else if (data.data && typeof data.data === 'object') {
                                    all = Object.values(data.data);
                                }

                                merged = { response: 'success', data: [...mine, ...all].filter((x, i, arr) => x && x.ID && arr.findIndex(y => y.ID === x.ID) === i) };
                            }
                        }

                        this.renderUserMentionResults(merged);
                    } catch (e) {
                        console.error('Error en fetchUserSuggestionsDebounced:', e);
                        this.closeMentionBox();
                    }
                }, 180);
            },

            renderUserMentionResults(data) {
                if (data?.response === 'success') {
                    // Convertir objeto a array si es necesario
                    let arr = [];
                    if (Array.isArray(data.data)) {
                        arr = data.data;
                    } else if (data.data && typeof data.data === 'object') {
                        arr = Object.values(data.data);
                    }

                    this.mentionBox.items = arr.map(r => ({
                        ...r,
                        AVATAR: r.FOTO ? `${global_reposerver}/public/${r.FOTO}`
                            : './assets/images/perfil.png'
                    })).filter(x => x.ID);

                    this.mentionBox.index = 0;
                    if (this.mentionBox.items.length) {
                        this.openMentionBox();
                    } else {
                        this.closeMentionBox();
                    }
                } else {
                    this.closeMentionBox();
                }
            },

            openMentionBox() {
                this.mentionBox.visible = true;
                this.renderMentionBox();
                if (!this._outsideMentionClickListener) {
                    this._outsideMentionClickListener = (e) => {
                        const boxId = `mention-box-${this.mentionBox.editorName || 'default'}`;
                        const el = document.querySelector(`#${boxId}`);
                        if (!el) return;
                        if (!el.contains(e.target)) this.closeMentionBox();
                    };
                    document.addEventListener('mousedown', this._outsideMentionClickListener);
                }
            },

            closeMentionBox() {
                this.mentionBox.visible = false;
                this.mentionBox.items = [];
                this.mentionBox.index = 0;

                // Cerrar la caja específica del editor actual
                const boxId = `mention-box-${this.mentionBox.editorName || 'default'}`;
                const box = document.querySelector(`#${boxId}`);
                if (box && box.parentNode) box.parentNode.removeChild(box);

                if (this._outsideMentionClickListener) {
                    document.removeEventListener('mousedown', this._outsideMentionClickListener);
                    this._outsideMentionClickListener = null;
                }
            },

            renderMentionBox() {
                if (!this.mentionBox.visible || !this.mentionBox.anchorRect) return;

                // Crear ID único para cada editor
                const boxId = `mention-box-${this.mentionBox.editorName || 'default'}`;
                let box = document.querySelector(`#${boxId}`);

                if (!box) {
                    box = document.createElement('div');
                    box.id = boxId;
                    box.className = 'blogui-mention-box';
                    document.body.appendChild(box);
                }

                // Obtener la posición del editor específico
                const editorElement = document.querySelector(`[data-editor="${this.mentionBox.editorName}"]`) ||
                    document.querySelector(`#${this.mentionBox.editorName}`) ||
                    document.querySelector('.ck-editor__editable') ||
                    document.querySelector('#editor');

                if (editorElement) {
                    const rect = editorElement.getBoundingClientRect();
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    const scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;

                    box.style.position = 'absolute';
                    box.style.left = `${rect.left + scrollLeft}px`;
                    box.style.top = `${rect.bottom + scrollTop + 8}px`;
                    box.style.width = `${Math.min(520, Math.max(280, rect.width))}px`;
                    box.style.zIndex = '999999';
                }

                box.innerHTML = '';

                const items = this.mentionBox.items || [];
                if (!items.length) {
                    const empty = document.createElement('div');
                    empty.className = 'blogui-mention-item';
                    empty.textContent = 'Sin resultados…';
                    box.appendChild(empty);
                    return;
                }

                items.forEach((item, idx) => {
                    const row = document.createElement('div');
                    row.className = `blogui-mention-item ${idx === this.mentionBox.index ? 'active' : ''}`;
                    row.dataset.idx = String(idx);

                    if (this.mentionBox.type === 'user') {
                        // Limpia la fila y define layout base
                        row.style.display = 'flex';
                        row.style.alignItems = 'center';
                        row.style.padding = '12px 16px';
                        row.style.gap = '30px';
                        row.style.color = 'var(--text-primary, #e8eaed)';

                        // Avatar
                        const avatar = document.createElement('img');
                        avatar.src = item.AVATAR || (item.FOTO_PERFIL ? `${global_reposerver}/public/${item.FOTO_PERFIL}` : './assets/images/perfil_cuadrado.svg');
                        avatar.alt = (item.NOMBRE && item.NOMBRE.trim() !== '') ? item.NOMBRE : (item.USUARIO || 'usuario');
                        avatar.style.width = '48px';
                        avatar.style.height = '48px';
                        avatar.style.borderRadius = '12px';
                        avatar.style.objectFit = 'cover';
                        avatar.style.flex = '0 0 auto';

                        // Columna derecha
                        const right = document.createElement('div');
                        right.style.display = 'flex';
                        right.style.flexDirection = 'column';
                        right.style.minWidth = '0';
                        right.style.flex = '1 1 auto';

                        // Nombre grande + insignia
                        const displayName = (item.NOMBRE && String(item.NOMBRE).trim() !== '') ? item.NOMBRE : (item.USUARIO || '');
                        const nameRow = document.createElement('div');
                        nameRow.style.display = 'flex';
                        nameRow.style.alignItems = 'center';
                        nameRow.style.gap = '8px';
                        nameRow.style.color = 'var(--text-primary, #666666)';

                        const nameEl = document.createElement('div');
                        nameEl.textContent = displayName;
                        nameEl.style.fontWeight = '700';
                        nameEl.style.fontSize = '20px';
                        nameEl.style.lineHeight = '1.15';
                        nameEl.style.whiteSpace = 'nowrap';
                        nameEl.style.overflow = 'hidden';
                        nameEl.style.textOverflow = 'ellipsis';
                        nameEl.style.color = 'var(--text-primary, #333333)';

                        if (Number(item.INSIGNIA ?? 0) === 1) {
                            const badge = document.createElement('img');
                            badge.src = './assets/images/insignia.svg';
                            badge.alt = 'Insignia';
                            badge.style.height = '18px';
                            badge.style.flex = '0 0 auto';
                            nameRow.appendChild(badge);
                        }
                        nameRow.prepend(nameEl);

                        // @usuario
                        const userLine = document.createElement('div');
                        userLine.textContent = `@${item.USUARIO || ''}`;
                        userLine.style.fontSize = '16px';
                        userLine.style.lineHeight = '1.2';
                        userLine.style.whiteSpace = 'nowrap';
                        userLine.style.overflow = 'hidden';
                        userLine.style.textOverflow = 'ellipsis';
                        userLine.style.color = 'var(--text-muted, #666666)';

                        right.appendChild(nameRow);
                        right.appendChild(userLine);

                        row.appendChild(avatar);
                        row.appendChild(right);

                        row.addEventListener('mouseenter', (e) => {
                            const parent = e.currentTarget.parentNode;
                            if (parent) {
                                const actives = parent.querySelectorAll('.blogui-mention-item.active');
                                actives.forEach(el => el.classList.remove('active'));
                            }
                            e.currentTarget.classList.add('active');
                            this.mentionBox.index = idx;
                        });

                        row.addEventListener('mousedown', (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            const picked = this.mentionBox.items[idx];
                            if (!picked) return;
                            const name = this.mentionBox.editorName || '';
                            const ed = name && window[name] ? window[name] : null;
                            if (typeof this.applyUserMention === 'function') this.applyUserMention(picked, ed, name);
                            if (typeof this.closeMentionBox === 'function') this.closeMentionBox();
                        });

                        box.appendChild(row);
                        return;
                    }

                    const avatar = document.createElement('div');
                    avatar.className = 'blogui-mention-avatar';
                    const img = document.createElement('img');
                    img.src = item.AUTHOR_PHOTO || './assets/images/perfil_cuadrado.svg';
                    img.alt = (item.AUTHOR_USER || item.AUTHOR_NAME || 'autor');
                    avatar.appendChild(img);

                    const title = document.createElement('div');
                    title.className = 'blogui-mention-title';
                    title.textContent = item.TITULO || '';

                    if (item.DESCRIPCION) {
                        const descripcion = document.createElement('div');
                        descripcion.className = 'blogui-mention-descripcion';
                        descripcion.style.cssText = 'font-size: 12px; color: #666; margin-top: 4px; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;';
                        descripcion.textContent = item.DESCRIPCION;
                        title.appendChild(descripcion);
                    }

                    const meta = document.createElement('div');
                    meta.className = 'blogui-mention-meta';

                    const nameEl = document.createElement('span');
                    nameEl.className = 'blogui-mention-name';
                    nameEl.textContent = item.AUTHOR_NAME || '';

                    // Aquí usamos la insignia que viene del backend
                    const hasBadge = Number(item.AUTHOR_INSIGNIA ?? 0) === 2;
                    if (hasBadge) {
                        const badge = document.createElement('div');
                        badge.innerHTML = '<svg class="insignia-verificado" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600" style="height: 14px; margin-left: 6px; vertical-align: middle;"><circle fill="#F2928E" cx="300" cy="300" r="254.33"/><text fill="#fff" font-family="Roboto-Black, Roboto" font-size="284.23" font-weight="800" transform="translate(125.41 383.06)">FG</text></svg>';
                        badge.style.verticalAlign = 'middle';
                        nameEl.appendChild(badge);
                    }
                    meta.appendChild(nameEl);

                    const line2 = document.createElement('div');
                    line2.className = 'blogui-mention-byline';

                    if (item.AUTHOR_USER) {
                        const user = document.createElement('span');
                        user.className = 'blogui-mention-user';
                        user.textContent = `@${item.AUTHOR_USER}`;
                        line2.appendChild(user);

                        const dot = document.createElement('span');
                        dot.textContent = '•';
                        line2.appendChild(dot);
                    }

                    const followers = document.createElement('span');
                    followers.className = 'blogui-mention-followers';
                    followers.innerHTML = `
                        <svg width="12" height="12" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 2px;">
                            <path fill="currentColor" d="M12 12a4 4 0 1 0-0.001-8.001A4 4 0 0 0 12 12zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                        <span class="followers-number" style="display:inline-block; font-weight: 600;"></span>&nbsp;seguidores
                    `;

                    // Aquí usamos el número de seguidores que viene del backend
                    const num = item.FOLLOWERS;
                    const followersNumberEl = followers.querySelector('.followers-number');
                    followersNumberEl.textContent = (num !== null && num !== undefined) ? String(num) : '-';

                    line2.appendChild(followers);
                    meta.appendChild(line2);

                    const idHidden = document.createElement('div');
                    idHidden.className = 'blogui-mention-id';
                    idHidden.textContent = `/${item.ID}`;

                    row.appendChild(avatar);
                    row.appendChild(title);
                    row.appendChild(meta);
                    row.appendChild(idHidden);

                    row.addEventListener('mouseenter', (e) => {
                        const parent = e.currentTarget.parentNode;
                        if (parent) {
                            const actives = parent.querySelectorAll('.blogui-mention-item.active');
                            actives.forEach(el => el.classList.remove('active'));
                        }
                        e.currentTarget.classList.add('active');
                        this.mentionBox.index = idx;
                    });

                    // Click: prevenir blur del editor y aplicar la mención
                    row.addEventListener('mousedown', (e) => {
                        e.preventDefault();          // <- clave: no perder la selección del editor
                        e.stopPropagation();
                        try {
                            const picked = this.mentionBox.items[idx];
                            if (!picked) return;

                            const name = this.mentionBox.editorName || '';
                            const ed = name && window[name] ? window[name] : null;

                            if (typeof this.applyBloguiMention === 'function') {
                                this.applyBloguiMention(picked, ed, name);
                            }
                            if (typeof this.closeMentionBox === 'function') this.closeMentionBox();
                        } catch (err) { }
                    });
                    box.appendChild(row);
                });
            },

            applyBloguiMention(item, editor, editorName) {
                const toDeleteLength = ('/' + (this.mentionBox.query || '')).length;
                editor.model.change(writer => {
                    const selection = editor.model.document.selection;
                    const pos = selection.getFirstPosition();
                    const start = pos.getShiftedBy(-toDeleteLength);
                    const range = editor.model.createRange(start, pos);
                    writer.remove(range);
                });

                const safeTitle = this.escapeHtml(item.TITULO);
                let newPathname = window.location.pathname.replace("crear-articulo", "articulo");
                const URL = `${newPathname}?id=${item.ID}&edit=false&mention=article`;


                const hasBadge = Number(item.AUTHOR_BADGE ?? item.INSIGNIA ?? 0) === 2;
                const badgeHtml = hasBadge
                    ? `<svg class="insignia-verificado" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600" style="height:14px; vertical-align:middle; margin-left:4px;"><circle fill="#F2928E" cx="300" cy="300" r="254.33"/><text fill="#fff" font-family="Roboto-Black, Roboto" font-size="284.23" font-weight="800" transform="translate(125.41 383.06)">FG</text></svg>`
                    : '';

                const html = `
                    <a class="blogui-mention"
                        href="${URL}"
                        contenteditable="false"
                        data-mention="article"
                        data-id-article="${item.ID}"
                        style="color:#F1928D; text-decoration:none; font-weight:700; display:inline-flex; align-items:center; gap:6px;">
                        
                        <span class="blogui-mention-text-inline">${safeTitle}</span>${badgeHtml}
                    </a>&nbsp;`;

                const viewFragment = editor.data.processor.toView(html);
                const modelFragment = editor.data.toModel(viewFragment);
                editor.model.insertContent(modelFragment);

                this.closeMentionBox();

                this.$nextTick(() => {
                    editor.editing.view.focus();
                });

                try {
                    const dataHtml = editor.getData();
                    this.articulo.contenido = dataHtml;

                } catch (e) { }
                this._mentionJustInserted = true;

                this.$nextTick(() => {
                    editor.editing.view.focus();
                });

                setTimeout(() => {
                    this._mentionJustInserted = false;
                }, 250);

            },

            applyUserMention(item, editor, editorName) {
                const toDeleteLength = ('@' + (this.mentionBox.query || '')).length;
                editor.model.change(writer => {
                    const selection = editor.model.document.selection;
                    const pos = selection.getFirstPosition();
                    const start = pos.getShiftedBy(-toDeleteLength);
                    const range = editor.model.createRange(start, pos);
                    writer.remove(range);
                });

                let newPathname = window.location.pathname.replace("articulo", "perfil");
                const URL = `${newPathname}?id=${item.ID}&mention=user-in-comment`;

                const html = `
                    <a class="blogui-mention"
                    href="${URL}"
                    contenteditable="false"
                    data-mention="user"
                    data-id-user="${item.ID}"
                    style="color:#F1928D; text-decoration:none; font-weight:700; display:inline-flex; align-items:center; gap:6px;">
                    <span class="blogui-mention-text-inline">@${this.escapeHtml(item.USUARIO)}</span>
                    </a>&nbsp;`;

                const viewFragment = editor.data.processor.toView(html);
                const modelFragment = editor.data.toModel(viewFragment);
                editor.model.insertContent(modelFragment);
                this.closeMentionBox();
                this.$nextTick(() => editor.editing.view.focus());

                this._mentionJustInserted = true;

                this.$nextTick(() => {
                    editor.editing.view.focus();
                });

                setTimeout(() => {
                    this._mentionJustInserted = false;
                }, 250);

            },

            escapeHtml(str) {
                return (str || '').replace(/[&<>"']/g, s => ({
                    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                }[s]));
            },

            // Función auxiliar para buscar un comentario en respuestas anidadas
            buscarComentarioEnRespuestas(comentarios, comentarioId) {
                for (const comentario of comentarios) {
                    if (comentario.ID == comentarioId) {
                        return comentario;
                    }
                    if (comentario.respuestas && comentario.respuestas.length > 0) {
                        const encontrado = this.buscarComentarioEnRespuestas(comentario.respuestas, comentarioId);
                        if (encontrado) {
                            return encontrado;
                        }
                    }
                }
                return null;
            },

            // Función para buscar un comentario por ID en todo el árbol
            buscarComentarioPorId(comentarioId) {
                // Buscar en comentarios principales
                for (const comentario of this.comentarios) {
                    if (comentario.ID == comentarioId) {
                        return comentario;
                    }
                    // Buscar recursivamente en respuestas
                    if (comentario.respuestas && comentario.respuestas.length > 0) {
                        const encontrado = this.buscarComentarioEnRespuestas(comentario.respuestas, comentarioId);
                        if (encontrado) {
                            return encontrado;
                        }
                    }
                }
                return null;
            },

            // Función para cargar respuestas de un comentario específico
            async cargarRespuestasComentarioRecursivo(comentarioId, targetCommentId = null) {
                // Función recursiva que carga TODOS los niveles de respuestas sin expandir visualmente
                let urlRespuestas = `${global_apiserver}/public/blogui/comentario/respuestas/?thread_id=${comentarioId}`;
                if (this.usuario_sesion && this.usuario_sesion.ID) {
                    urlRespuestas += `&usuario_actual=${this.usuario_sesion.ID}`;
                }
                const response = await axios.get(urlRespuestas);
                const respuestas = response.data && response.data.response === 'success' ? response.data.data : [];

                if (respuestas && respuestas.length > 0) {
                    // Encontrar el comentario padre y asignar las respuestas
                    const comentarioPadre = this.buscarComentarioPorId(comentarioId);
                    if (comentarioPadre) {
                        comentarioPadre.respuestas = respuestas;
                    }

                    for (const respuesta of respuestas) {
                        // Inicializar propiedades básicas
                        if (!respuesta.FOTO_PERFIL) {
                            respuesta.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                        } else if (!respuesta.FOTO_PERFIL.startsWith('http') && !respuesta.FOTO_PERFIL.startsWith('./')) {
                            respuesta.FOTO_PERFIL = global_reposerver + '/public/' + respuesta.FOTO_PERFIL;
                        }

                        respuesta.toResponse = false;
                        respuesta.respuestaContenido = '';
                        respuesta.respondiendoA = null;
                        respuesta.LIKES = parseInt(respuesta.LIKES);
                        this.$set(respuesta, 'isLike', false);
                        respuesta.likesUsers = [];
                        respuesta.likesPreviewUsers = [];
                        respuesta.showLikesPreview = false;
                        respuesta.showLikesModal = false;
                        respuesta.TOTAL_RESPUESTAS = parseInt(respuesta.TOTAL_RESPUESTAS) || 0;

                        if (!respuesta.respuestas) {
                            respuesta.respuestas = [];
                        }

                        // NO expandir visualmente - solo cargar datos
                        this.$set(respuesta, 'showRespuestas', false);

                        // Cargar recursivamente TODOS los niveles
                        if (respuesta.TOTAL_RESPUESTAS > 0) {
                            await this.cargarRespuestasComentarioRecursivo(respuesta.ID, targetCommentId);
                        }
                    }
                }
            },

            async cargarRespuestasComentario(comentarioId, targetCommentId = null) {
                try {
                    if (targetCommentId && targetCommentId !== 'BUSCAR_SIN_EXPANDIR') {
                    } else if (targetCommentId === 'BUSCAR_SIN_EXPANDIR') {
                    }
                    let urlRespuestas = `${global_apiserver}/public/blogui/comentario/respuestas/?thread_id=${comentarioId}`;
                    if (this.usuario_sesion && this.usuario_sesion.ID) {
                        urlRespuestas += `&usuario_actual=${this.usuario_sesion.ID}`;
                    }
                    const response = await axios.get(urlRespuestas);

                    if (response.data && response.data.response === 'success') {
                        const respuestas = response.data.data;
                        if (targetCommentId && targetCommentId !== 'BUSCAR_SIN_EXPANDIR') {
                        }

                        // Buscar el comentario padre en la lista principal o en respuestas anidadas
                        let comentarioPadre = this.comentarios.find(c => c.ID == comentarioId);

                        // Si no se encuentra en comentarios principales, buscar en respuestas anidadas
                        if (!comentarioPadre) {
                            comentarioPadre = this.buscarComentarioEnRespuestas(this.comentarios, comentarioId);
                        }

                        if (comentarioPadre) {
                            // Actualizar el comentario padre con las respuestas
                            this.$set(comentarioPadre, 'respuestas', respuestas);

                            // Procesar cada respuesta ANTES de determinar la expansión
                            for (const respuesta of respuestas) {
                                // Inicializar propiedades de la respuesta
                                if (!respuesta.FOTO_PERFIL) {
                                    respuesta.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                                } else if (!respuesta.FOTO_PERFIL.startsWith('http') && !respuesta.FOTO_PERFIL.startsWith('./')) {
                                    respuesta.FOTO_PERFIL = global_reposerver + '/public/' + respuesta.FOTO_PERFIL;
                                }

                                respuesta.toResponse = false;
                                respuesta.respuestaContenido = '';
                                respuesta.respondiendoA = null;
                                respuesta.LIKES = parseInt(respuesta.LIKES);
                                this.$set(respuesta, 'isLike', false);
                                respuesta.likesUsers = [];
                                respuesta.likesPreviewUsers = [];
                                respuesta.showLikesPreview = false;
                                respuesta.showLikesModal = false;
                                respuesta.isProcessingLike = false;
                                respuesta.toEdit = false;
                                respuesta.showDropdown = false;

                                // Asegurar que TOTAL_RESPUESTAS sea un número
                                respuesta.TOTAL_RESPUESTAS = parseInt(respuesta.TOTAL_RESPUESTAS) || 0;

                                // Inicializar respuestas como array vacío si no tiene respuestas inmediatas
                                if (!respuesta.respuestas) {
                                    respuesta.respuestas = [];
                                }
                            }

                            // Actualizar ULTIMA_RESPUESTA si hay respuestas y no está ya configurada
                            if (respuestas && respuestas.length > 0 && (!comentarioPadre.ULTIMA_RESPUESTA || !comentarioPadre.ULTIMA_RESPUESTA.FOTO_PERFIL)) {
                                const ultimaRespuesta = respuestas[0]; // La más reciente
                                this.$set(comentarioPadre, 'ULTIMA_RESPUESTA', {
                                    FOTO_PERFIL: ultimaRespuesta.FOTO_PERFIL || './assets/images/perfil_cuadrado.svg',
                                    NOMBRE: ultimaRespuesta.NOMBRE || 'Usuario'
                                });
                            }

                            // Expandir el padre solo si contiene el comentario objetivo
                            const contieneObjetivo = targetCommentId && targetCommentId !== 'BUSCAR_SIN_EXPANDIR' && respuestas.some(r => r.ID == targetCommentId);
                            const esExpansionManual = targetCommentId === 'MANUAL_EXPANSION';
                            const esBusquedaSinExpandir = targetCommentId === 'BUSCAR_SIN_EXPANDIR';

                            // Solo expandir si contiene el objetivo Y no está ya definido Y no es búsqueda sin expandir
                            if (contieneObjetivo && comentarioPadre.showRespuestas === undefined) {
                                this.$set(comentarioPadre, 'showRespuestas', true);
                            } else if (esExpansionManual) {
                                // Para expansión manual, NO tocar showRespuestas - dejar que se maneje normalmente
                            } else if (esBusquedaSinExpandir) {
                                // Para búsqueda sin expandir, NO tocar showRespuestas - solo cargar datos
                            } else if (!targetCommentId && comentarioPadre.showRespuestas === undefined) {
                                // Si no hay objetivo, NO expandir automáticamente SOLO si no está ya definido
                                // Esto evita interferir con la expansión manual normal
                                this.$set(comentarioPadre, 'showRespuestas', false);
                            }

                            // Procesar expansión de respuestas anidadas
                            for (const respuesta of respuestas) {
                                // Inicializar propiedades de la respuesta
                                if (!respuesta.FOTO_PERFIL) {
                                    respuesta.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                                } else if (!respuesta.FOTO_PERFIL.startsWith('http') && !respuesta.FOTO_PERFIL.startsWith('./')) {
                                    respuesta.FOTO_PERFIL = global_reposerver + '/public/' + respuesta.FOTO_PERFIL;
                                }

                                respuesta.toResponse = false;
                                respuesta.respuestaContenido = '';
                                respuesta.respondiendoA = null;
                                respuesta.LIKES = parseInt(respuesta.LIKES);
                                this.$set(respuesta, 'isLike', false);
                                respuesta.likesUsers = [];
                                respuesta.likesPreviewUsers = [];
                                respuesta.showLikesPreview = false;
                                respuesta.showLikesModal = false;
                                respuesta.isProcessingLike = false;
                                respuesta.toEdit = false;
                                respuesta.showDropdown = false;

                                // Asegurar que TOTAL_RESPUESTAS sea un número
                                respuesta.TOTAL_RESPUESTAS = parseInt(respuesta.TOTAL_RESPUESTAS) || 0;

                                // Inicializar respuestas como array vacío si no tiene respuestas inmediatas
                                if (!respuesta.respuestas) {
                                    respuesta.respuestas = [];
                                }

                                // CLAVE: Determinar si esta respuesta debe expandirse
                                // Expandir si contiene el objetivo en su camino, pero NO si ES el objetivo mismo
                                let shouldExpandThisReply = false;

                                if (targetCommentId === 'BUSCAR_SIN_EXPANDIR') {
                                    // Modo búsqueda sin expandir: NO expandir nada, solo cargar datos
                                    shouldExpandThisReply = false;
                                    // PERO SÍ cargar recursivamente las respuestas anidadas para búsqueda completa
                                    if (respuesta.TOTAL_RESPUESTAS > 0) {
                                        await this.cargarRespuestasComentario(respuesta.ID, 'BUSCAR_SIN_EXPANDIR');
                                    }
                                } else if (targetCommentId && respuesta.ID == targetCommentId) {
                                    // NO expandir el comentario objetivo mismo - solo cargar sus respuestas sin expandir
                                    shouldExpandThisReply = false;
                                } else if (targetCommentId && respuesta.TOTAL_RESPUESTAS > 0) {
                                    // Si tiene respuestas, cargarlas recursivamente PRIMERO para determinar si debe expandirse
                                    await this.cargarRespuestasComentario(respuesta.ID, targetCommentId);

                                    // Después de cargar, verificar si esta respuesta contiene el objetivo
                                    if (respuesta.respuestas) {
                                        const contieneObjetivo = this.buscarComentarioEnRespuestas(respuesta.respuestas, targetCommentId);
                                        if (contieneObjetivo) {
                                            // Si contiene el objetivo, expandir esta respuesta
                                            shouldExpandThisReply = true;
                                        } else {
                                        }
                                    }
                                } else if (!targetCommentId && respuesta.TOTAL_RESPUESTAS > 0) {
                                    // Si no hay objetivo (llamada desde toggleRespuestas), NO cargar respuestas recursivamente
                                    // Solo marcar que tiene respuestas pero no expandirlas
                                }

                                // Establecer la expansión: si contiene el objetivo, expandir; si no, usar la lógica original
                                if (shouldExpandThisReply) {
                                    this.$set(respuesta, 'showRespuestas', true);
                                } else if (targetCommentId && targetCommentId !== 'BUSCAR_SIN_EXPANDIR') {
                                    // Si hay objetivo pero esta respuesta no lo contiene, mantener colapsado
                                    this.$set(respuesta, 'showRespuestas', false);
                                } else {
                                    // Si no hay objetivo, NO expandir automáticamente (solo cargar)
                                    this.$set(respuesta, 'showRespuestas', false);
                                }
                            }

                            // Forzar actualización del componente
                            this.$forceUpdate();

                            // Emitir evento para notificar al componente padre
                            this.$root.$emit('respuestasCargadas', {
                                comentarioId: comentarioId,
                                respuestas: respuestas,
                                targetCommentId: targetCommentId
                            });
                        }
                    }
                } catch (error) {
                    console.error('Error al cargar respuestas del comentario:', error);
                }
            },



            // Función simplificada para expandir el path al comentario objetivo
            // Ahora el backend ya carga todo el árbol completo, solo necesitamos expandir visualmente
            async cargarRespuestasObjetivoEnSegundoPlano() {
                try {
                    // Buscar el comentario objetivo en la lista principal
                    const comentarioObjetivoDirecto = this.comentarios.find(c => c.ID == this.comentarioObjetivo);

                    if (comentarioObjetivoDirecto) {
                        // Si el comentario objetivo es un comentario principal (THREAD === null)
                        if (comentarioObjetivoDirecto.THREAD === null) {
                            // Solo expandir visualmente si tiene respuestas
                            if (comentarioObjetivoDirecto.TOTAL_RESPUESTAS > 0) {
                                this.$set(comentarioObjetivoDirecto, 'showRespuestas', true);
                            }
                        }
                        // Si el comentario objetivo es una respuesta (THREAD !== null)
                        else if (comentarioObjetivoDirecto.THREAD !== null) {
                            const comentarioPadre = this.comentarios.find(c => c.ID == comentarioObjetivoDirecto.THREAD);
                            if (comentarioPadre && comentarioPadre.TOTAL_RESPUESTAS > 0) {
                                // Expandir el comentario padre
                                this.$set(comentarioPadre, 'showRespuestas', true);

                                // Buscar y expandir el path hasta el comentario objetivo
                                await this.expandirPathHastaObjetivo(comentarioPadre.respuestas, this.comentarioObjetivo);
                            }
                        }
                    } else {
                        // El comentario objetivo no está en la lista principal (es un comentario anidado profundo)
                        // Buscar en todos los comentarios principales
                        for (const mainComent of this.comentarios) {
                            if (mainComent.TOTAL_RESPUESTAS > 0) {

                                // Expandir el comentario principal
                                this.$set(mainComent, 'showRespuestas', true);

                                // Buscar y expandir el path hasta el comentario objetivo
                                const pathFound = await this.expandirPathHastaObjetivo(mainComent.respuestas, this.comentarioObjetivo);
                                if (pathFound) {
                                    break; // El camino al objetivo ha sido encontrado y expandido
                                } else {
                                }
                            }
                        }

                        // Forzar actualización del componente después de expandir el camino
                        this.$forceUpdate();
                    }
                } catch (error) {
                    console.error('Error al cargar respuestas del objetivo en segundo plano:', error);
                }
            },

            // Función recursiva para procesar comentarios y respuestas anidadas
            procesarComentariosRecursivamente(comentarios) {
                for (const coment of comentarios) {
                    // Procesar foto de perfil
                    if (!coment.FOTO_PERFIL) {
                        coment.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                    } else {
                        coment.FOTO_PERFIL = global_reposerver + '/public/' + coment.FOTO_PERFIL;
                    }

                    // Procesar última respuesta si existe
                    if (coment.ULTIMA_RESPUESTA && coment.ULTIMA_RESPUESTA !== null) {
                        if (!coment.ULTIMA_RESPUESTA.FOTO_PERFIL) {
                            coment.ULTIMA_RESPUESTA.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                        } else {
                            coment.ULTIMA_RESPUESTA.FOTO_PERFIL = global_reposerver + '/public/' + coment.ULTIMA_RESPUESTA.FOTO_PERFIL;
                        }
                    }

                    // Inicializar propiedades básicas
                    coment.toResponse = false;
                    coment.respuestaContenido = '';
                    coment.respondiendoA = null;
                    coment.LIKES = parseInt(coment.LIKES);
                    this.$set(coment, 'isLike', false);

                    // Asegurar que TOTAL_RESPUESTAS sea un número
                    coment.TOTAL_RESPUESTAS = parseInt(coment.TOTAL_RESPUESTAS) || 0;

                    // Inicializar propiedades de likes
                    this.$set(coment, 'likesUsers', []);
                    this.$set(coment, 'likesPreviewUsers', []);
                    this.$set(coment, 'showLikesPreview', false);
                    this.$set(coment, 'showLikesModal', false);
                    this.$set(coment, 'isProcessingLike', false);
                    this.$set(coment, 'toEdit', false);
                    this.$set(coment, 'showDropdown', false);

                    // Inicializar respuestas como array vacío si no tiene respuestas inmediatas
                    if (!coment.respuestas) {
                        coment.respuestas = [];
                    }

                    // Establecer showRespuestas basado en TOTAL_RESPUESTAS (funcionalidad original)
                    // PERO solo si NO hay un comentario objetivo activo (para evitar expansión automática)
                    // Y solo si showRespuestas no está ya definido
                    if (coment.TOTAL_RESPUESTAS > 0 && !this.comentarioObjetivo) {
                        this.$set(coment, 'showRespuestas', true);
                    } else if (coment.showRespuestas === undefined) {
                        // Solo establecer showRespuestas = false si no está ya definido
                        // Esto es importante para comentarios anidados que no deben expandirse automáticamente
                        this.$set(coment, 'showRespuestas', false);
                    } else {
                        // Respeta el valor ya establecido (por ejemplo, por expandirPrimerNivelRespuestas)
                    }

                    // Procesar respuestas recursivamente
                    if (coment.respuestas && coment.respuestas.length > 0) {
                        this.procesarComentariosRecursivamente(coment.respuestas);
                    }
                }
            },

            // Función para expandir solo el primer nivel de respuestas (para comentarios objetivo nivel 1)
            expandirPrimerNivelRespuestas(respuestas) {
                if (!respuestas || respuestas.length === 0) {
                    return;
                }


                for (const respuesta of respuestas) {
                    // Expandir solo este nivel, NO recursivamente
                    this.$set(respuesta, 'showRespuestas', true);
                }
            },

            // Función para expandir todas las respuestas de un comentario principal (para comentarios objetivo anidados)
            expandirTodasLasRespuestas(respuestas) {
                if (!respuestas || respuestas.length === 0) {
                    return;
                }


                for (const respuesta of respuestas) {
                    // Expandir esta respuesta
                    this.$set(respuesta, 'showRespuestas', true);

                    // Expandir recursivamente sus respuestas
                    if (respuesta.respuestas && respuesta.respuestas.length > 0) {
                        this.expandirTodasLasRespuestas(respuesta.respuestas);
                    }
                }
            },

            // Función auxiliar para expandir recursivamente el path hasta encontrar el comentario objetivo
            obtenerIdsDelArbolComentario(comentarios) {
                const ids = [];

                const procesarComentario = (comentario) => {
                    ids.push(comentario.ID);
                    if (comentario.respuestas && comentario.respuestas.length > 0) {
                        comentario.respuestas.forEach(respuesta => procesarComentario(respuesta));
                    }
                };

                comentarios.forEach(comentario => procesarComentario(comentario));
                return ids;
            },

            // Función para verificar si un thread está dentro del árbol del comentario objetivo
            esThreadDelArbolObjetivo(threadId) {
                if (!this.comentarioObjetivo || !this.comentarios) {
                    return false;
                }

                // Buscar el comentario objetivo en la lista actual
                const comentarioObjetivo = this.comentarios.find(c => c.ID == this.comentarioObjetivo);
                if (!comentarioObjetivo) {
                    return false;
                }

                // Obtener todos los IDs del árbol del comentario objetivo
                const idsDelArbol = this.obtenerIdsDelArbolComentario([comentarioObjetivo]);

                // Verificar si el thread está en el árbol
                return idsDelArbol.includes(threadId);
            },

            async expandirPathHastaObjetivo(respuestas, comentarioObjetivo) {
                if (!respuestas || respuestas.length === 0) {
                    return false;
                }

                for (const respuesta of respuestas) {
                    // Si encontramos el comentario objetivo, no expandir sus respuestas
                    if (respuesta.ID == comentarioObjetivo) {
                        return true;
                    }

                    // Si esta respuesta tiene respuestas, buscar primero si contiene al objetivo
                    if (respuesta.TOTAL_RESPUESTAS > 0) {
                        // Buscar recursivamente en las respuestas de esta respuesta
                        const found = await this.expandirPathHastaObjetivo(respuesta.respuestas, comentarioObjetivo);
                        if (found) {
                            // Solo expandir si encontramos el objetivo en sus respuestas
                            this.$set(respuesta, 'showRespuestas', true);
                            return true;
                        }
                    }
                }

                return false;
            },

            async cargarRespuestasThread(esLlamadaManual = false, desdeGuardarComentario = false) {

                try {

                    // Si es el comentario objetivo, cargar sus respuestas específicas
                    if (this.comentarioObjetivo && this.thread == this.comentarioObjetivo) {
                        // Cargar las respuestas específicas del comentario objetivo
                        await this.cargarRespuestasComentario(this.thread, this.comentarioObjetivo);

                        // Buscar el comentario padre y asignar sus respuestas a this.comentarios
                        const parentComponent = this.$parent;
                        if (parentComponent && parentComponent.comentarios) {
                            const comentarioPadre = parentComponent.comentarios.find(c => c.ID == this.thread);
                            if (comentarioPadre && comentarioPadre.respuestas) {
                                this.comentarios = comentarioPadre.respuestas;
                                this.$forceUpdate();
                            }
                        }
                        return;
                    }

                    // Verificar si el componente padre ya tiene las respuestas cargadas
                    // PERO NO usar respuestas del padre si hay un comentario objetivo activo (para evitar datos desactualizados)
                    // TAMPOCO usar respuestas del padre si es una llamada manual (para evitar expansión automática)
                    // TAMPOCO usar respuestas del padre si viene de guardarComentario (para evitar datos desactualizados)
                    const parentComponent = this.$parent;
                    if (parentComponent && parentComponent.comentarios && !this.comentarioObjetivo && !esLlamadaManual && !desdeGuardarComentario) {
                        const comentarioPadre = parentComponent.comentarios.find(c => c.ID == this.thread);
                        if (comentarioPadre && comentarioPadre.respuestas && comentarioPadre.respuestas.length > 0) {
                            // Usar las respuestas ya cargadas del componente padre
                            this.comentarios = comentarioPadre.respuestas;

                            // Forzar actualización del componente para renderizar las respuestas
                            this.$forceUpdate();

                            // Procesar cada respuesta para asegurar que las fotos estén correctas
                            for (const respuesta of this.comentarios) {
                                // Inicializar propiedades de la respuesta
                                if (!respuesta.FOTO_PERFIL) {
                                    respuesta.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                                } else if (!respuesta.FOTO_PERFIL.startsWith('http') && !respuesta.FOTO_PERFIL.startsWith('./')) {
                                    respuesta.FOTO_PERFIL = global_reposerver + '/public/' + respuesta.FOTO_PERFIL;
                                }

                                respuesta.toResponse = false;
                                respuesta.respuestaContenido = '';
                                respuesta.respondiendoA = null;
                                respuesta.LIKES = parseInt(respuesta.LIKES);
                                this.$set(respuesta, 'isLike', false);
                                respuesta.likesUsers = [];
                                respuesta.likesPreviewUsers = [];
                                respuesta.showLikesPreview = false;
                                respuesta.showLikesModal = false;
                                respuesta.isProcessingLike = false;
                                respuesta.toEdit = false;
                                respuesta.showDropdown = false;

                                // Asegurar que TOTAL_RESPUESTAS sea un número
                                respuesta.TOTAL_RESPUESTAS = parseInt(respuesta.TOTAL_RESPUESTAS) || 0;

                                // Inicializar respuestas como array vacío si no tiene respuestas inmediatas
                                if (!respuesta.respuestas) {
                                    respuesta.respuestas = [];
                                }

                                // Establecer showRespuestas basado en si es el comentario objetivo o no
                                if (this.comentarioObjetivo && respuesta.ID == this.comentarioObjetivo) {
                                    // El comentario objetivo NO debe expandir sus propias respuestas
                                    this.$set(respuesta, 'showRespuestas', false);
                                } else if (respuesta.TOTAL_RESPUESTAS > 0 && !esLlamadaManual) {
                                    // SOLO expandir si esta respuesta está en el camino hacia el comentario objetivo
                                    // Verificar si esta respuesta contiene el comentario objetivo en su árbol
                                    const contieneObjetivo = this.buscarComentarioEnRespuestas([respuesta], this.comentarioObjetivo);
                                    if (contieneObjetivo) {
                                        this.$set(respuesta, 'showRespuestas', true);
                                    } else {
                                        this.$set(respuesta, 'showRespuestas', false);
                                    }
                                } else {
                                    // Si es llamada manual, mantener colapsado para evitar expansión automática
                                    this.$set(respuesta, 'showRespuestas', false);
                                }
                            }

                            // Forzar actualización del componente
                            this.$forceUpdate();

                            // Cargar likes de los comentarios después de que estén cargados
                            await this.cargarLikesComentarios();
                            return;
                        }
                    }


                    // Si no hay respuestas cargadas en el padre, cargarlas desde el API
                    let urlRespuestas = `${global_apiserver}/public/blogui/comentario/respuestas/?thread_id=${this.thread}`;
                    if (this.usuario_sesion && this.usuario_sesion.ID) {
                        urlRespuestas += `&usuario_actual=${this.usuario_sesion.ID}`;
                    }
                    const response = await axios.get(urlRespuestas);

                    if (response.data && response.data.response === 'success') {
                        const respuestas = response.data.data;

                        // Asignar las respuestas directamente a this.comentarios
                        this.comentarios = respuestas;

                        // Procesar cada respuesta
                        for (const respuesta of respuestas) {
                            // Inicializar propiedades de la respuesta
                            if (!respuesta.FOTO_PERFIL) {
                                respuesta.FOTO_PERFIL = './assets/images/perfil_cuadrado.svg';
                            } else if (!respuesta.FOTO_PERFIL.startsWith('http') && !respuesta.FOTO_PERFIL.startsWith('./')) {
                                respuesta.FOTO_PERFIL = global_reposerver + '/public/' + respuesta.FOTO_PERFIL;
                            }

                            respuesta.toResponse = false;
                            respuesta.respuestaContenido = '';
                            respuesta.respondiendoA = null;
                            respuesta.LIKES = parseInt(respuesta.LIKES);
                            this.$set(respuesta, 'isLike', false);
                            respuesta.likesUsers = [];
                            respuesta.likesPreviewUsers = [];
                            respuesta.showLikesPreview = false;
                            respuesta.showLikesModal = false;
                            respuesta.isProcessingLike = false;
                            respuesta.toEdit = false;
                            respuesta.showDropdown = false;

                            // Asegurar que TOTAL_RESPUESTAS sea un número
                            respuesta.TOTAL_RESPUESTAS = parseInt(respuesta.TOTAL_RESPUESTAS) || 0;

                            // Inicializar respuestas como array vacío si no tiene respuestas inmediatas
                            if (!respuesta.respuestas) {
                                respuesta.respuestas = [];
                            }

                            // Establecer showRespuestas basado en si es el comentario objetivo o no
                            if (this.comentarioObjetivo && respuesta.ID == this.comentarioObjetivo) {
                                // El comentario objetivo NO debe expandir sus propias respuestas
                                this.$set(respuesta, 'showRespuestas', false);
                            } else if (respuesta.TOTAL_RESPUESTAS > 0 && !esLlamadaManual) {
                                // SOLO expandir si esta respuesta está en el camino hacia el comentario objetivo
                                // Verificar si esta respuesta contiene el comentario objetivo en su árbol
                                const contieneObjetivo = this.buscarComentarioEnRespuestas([respuesta], this.comentarioObjetivo);
                                if (contieneObjetivo) {
                                    this.$set(respuesta, 'showRespuestas', true);
                                } else {
                                    this.$set(respuesta, 'showRespuestas', false);
                                }
                            } else {
                                // Si es llamada manual, mantener colapsado para evitar expansión automática
                                this.$set(respuesta, 'showRespuestas', false);
                            }
                        }

                        // Si es el comentario objetivo, usar la lógica de cargarRespuestasComentario para manejar la expansión
                        if (this.comentarioObjetivo && this.thread == this.comentarioObjetivo) {
                            // Si este thread es el comentario objetivo, cargar sus respuestas
                            // y dejar que cargarRespuestasComentario maneje la expansión del camino
                            await this.cargarRespuestasComentario(this.thread, this.comentarioObjetivo);
                            this.comentarios = respuestas; // Asignar las respuestas cargadas
                        } else {
                            // Cargar respuestas anidadas para cada respuesta que las tenga
                            if (!esLlamadaManual) {
                                // Navegación automática: Cargar recursivamente hasta encontrar el objetivo
                                for (const respuesta of respuestas) {
                                    if (respuesta.TOTAL_RESPUESTAS > 0) {
                                        // Usar cargarRespuestasComentario para manejar toda la lógica de expansión
                                        // Esto asegura que el camino al comentario objetivo se expanda correctamente
                                        await this.cargarRespuestasComentario(respuesta.ID, this.comentarioObjetivo);
                                    }
                                }
                            } else {
                                // Expansión manual: Cargar solo las respuestas del nivel inmediatamente siguiente
                                // (no recursivamente) para que el usuario pueda hacer click en "expandir respuestas"
                                for (const respuesta of respuestas) {
                                    if (respuesta.TOTAL_RESPUESTAS > 0) {
                                        // Cargar solo las respuestas inmediatas, sin recursión
                                        // Usar un targetCommentId especial para indicar que es expansión manual
                                        await this.cargarRespuestasComentario(respuesta.ID, 'MANUAL_EXPANSION');
                                    }
                                }
                            }
                        }

                        // Forzar actualización del componente
                        this.$forceUpdate();

                        // Cargar likes de los comentarios después de que estén cargados
                        await this.cargarLikesComentarios();
                    }
                } catch (error) {
                    console.error('Error al cargar respuestas del thread:', error);
                    this.comentarios = [];
                }
            },
            /* ================== REPORTES ================== */
            openReportModal(commentId) {
                this.reportingCommentId = commentId;
                this.selectedReportReason = '';
                this.reportDetails = '';
                this.showReportOptions = true;
                this.showReportModal = true;
                document.documentElement.style.overflow = 'hidden';
            },
            closeReportModal() {
                this.showReportModal = false;
                this.showReportOptions = true;
                this.selectedReportReason = '';
                this.reportDetails = '';
                document.documentElement.style.overflow = '';
            },
            onReasonChange() {
                if (this.selectedReportReason !== 'other') {
                    this.reportDetails = '';
                    this.showReportOptions = false;
                } else {
                    this.showReportOptions = false;
                }
            },
            volverAOpciones() {
                this.showReportOptions = true;
                this.selectedReportReason = '';
                this.reportDetails = '';
            },
            async submitReport() {
                if (!this.usuario_sesion) {
                    await Swal.fire({
                        title: '<strong>¡Debes iniciar sesión para reportar!</strong>',
                        showConfirmButton: true, showCancelButton: true,
                        confirmButtonText: 'Iniciar sesion', cancelButtonText: 'Cancelar',
                        customClass: { cancelButton: 'swal-alerta-sesion-cancel', confirmButton: 'swal-alerta-sesion-confirm' },
                        didOpen: () => { document.activeElement.blur(); }
                    }).then((r) => { if (r.isConfirmed) window.location.href = './login'; });
                    return;
                }

                const payload = {
                    id_comentario: this.reportingCommentId,
                    id_usuario: this.usuario_sesion.ID,
                    reason: this.selectedReportReason,
                    details: this.selectedReportReason === 'other' ? this.reportDetails.trim() : null
                };


                if (!payload.reason) return;
                if (payload.reason === 'other' && (!payload.details || payload.details.length < 10)) return;

                this.isSubmittingReport = true;
                try {
                    const { data } = await axios.post(`${global_apiserver}/public/blogui/comentario/reporte`, payload);
                    if (data.response === 'success') {
                        if (data.already_exists) {
                            Swal.fire('Error', 'Ya habías reportado este comentario', 'error');
                        } else {
                            Swal.fire({
                                title: 'Reporte enviado. Gracias por ayudar a la comunidad',
                                icon: 'success',
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                            });
                        }
                        this.closeReportModal();
                        const idx = this.comentarios.findIndex(c => c.ID === this.reportingCommentId);
                        if (idx !== -1) this.$set(this.comentarios[idx], 'reportadoPorMi', true);
                    } else {
                        Swal.fire('Error', 'No pudimos enviar tu reporte', 'error');
                    }
                } catch (e) {
                    console.error(e);
                    Swal.fire({ icon: 'error', title: 'Error al enviar el reporte', text: 'Revisa tu conexión e inténtalo otra vez.' });
                } finally {
                    this.isSubmittingReport = false;
                }
            }
        },
        filters: {
            formatTimeToRemaining: function (date) {
                if (!date) {
                    return "fecha no disponible";
                }

                // Preparar componentes de fecha en zona MX sin depender del parseo de Date
                const nowUtcMs = Date.now();
                const MX_OFFSET_HOURS = 6; // Hora estándar de CDMX (sin horario de verano)
                const nowMxUtcMs = nowUtcMs - (MX_OFFSET_HOURS * 60 * 60 * 1000);
                const nowMx = new Date(nowMxUtcMs);

                const yNow = nowMx.getUTCFullYear();
                const mNow = nowMx.getUTCMonth() + 1;
                const dNow = nowMx.getUTCDate();
                const hNow = nowMx.getUTCHours();
                const minNow = nowMx.getUTCMinutes();
                const sNow = nowMx.getUTCSeconds();

                // Parsear la fecha de entrada asumiendo que ya está en hora de México
                let yB, mB, dB, hB, minB, sB;
                try {
                    if (typeof date === 'string') {
                        const m = date.match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})(?::(\d{2}))?/);
                        if (m) {
                            yB = parseInt(m[1], 10);
                            mB = parseInt(m[2], 10);
                            dB = parseInt(m[3], 10);
                            hB = parseInt(m[4], 10);
                            minB = parseInt(m[5], 10);
                            sB = parseInt(m[6] || '0', 10);
                        } else {
                            // Si no coincide, caer a Date y extraer componentes MX
                            const tmp = new Date(date);
                            if (isNaN(tmp.getTime())) return "fecha inválida";
                            const partsBefore = mxFmt.formatToParts(tmp);
                            yB = getNum(partsBefore, 'year');
                            mB = getNum(partsBefore, 'month');
                            dB = getNum(partsBefore, 'day');
                            hB = getNum(partsBefore, 'hour');
                            minB = getNum(partsBefore, 'minute');
                            sB = getNum(partsBefore, 'second');
                        }
                    } else {
                        const partsBefore = mxFmt.formatToParts(new Date(date));
                        yB = getNum(partsBefore, 'year');
                        mB = getNum(partsBefore, 'month');
                        dB = getNum(partsBefore, 'day');
                        hB = getNum(partsBefore, 'hour');
                        minB = getNum(partsBefore, 'minute');
                        sB = getNum(partsBefore, 'second');
                    }
                } catch (e) {
                    return "error de fecha";
                }

                // Diferencia en segundos entre ahora (MX) y before (MX) usando Date.UTC para evitar offsets
                const nowCalcUtcMs = Date.UTC(yNow, mNow - 1, dNow, hNow, minNow, sNow);
                const beforeUtcMs = Date.UTC(yB, mB - 1, dB, hB, minB, sB);
                const timeDiffSeconds = Math.floor((nowCalcUtcMs - beforeUtcMs) / 1000);

                // Si es menos de 5 segundos
                if (timeDiffSeconds < 5) {
                    return "hace un momento";
                }

                // Si es menos de 1 minuto
                if (timeDiffSeconds < 60) {
                    return "hace " + timeDiffSeconds + " seg";
                }

                // Si es menos de 1 hora
                const minutes = Math.floor(timeDiffSeconds / 60);
                if (minutes < 60) {
                    return "hace " + minutes + " min";
                }

                // Determinar "hoy" y "ayer" usando el calendario de Ciudad de México
                const ymdNow = `${String(yNow).padStart(4, '0')}-${String(mNow).padStart(2, '0')}-${String(dNow).padStart(2, '0')}`;
                const ymdBefore = `${String(yB).padStart(4, '0')}-${String(mB).padStart(2, '0')}-${String(dB).padStart(2, '0')}`;

                if (ymdBefore === ymdNow) {
                    // Usar floor para no sobreestimar horas
                    const hours = Math.floor(timeDiffSeconds / 3600);
                    return "hace " + hours + " hrs";
                }

                // Si es un día diferente en MX y la diferencia es menor a 36 horas, considerar "ayer"
                if (timeDiffSeconds >= 3600 && timeDiffSeconds < (36 * 3600)) {
                    return "ayer";
                }

                // Para fechas más antiguas, mostrar la fecha formateada
                const meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
                const fechaFormateada = `${String(dB).padStart(2, '0')} de ${meses[mB - 1]} de ${yB}`;

                return "el " + fechaFormateada;
            },
            extractoToText(extracto) {
                try {
                    let result = JSON.parse(extracto);
                    if (result.text) {
                        return result.text;
                    }
                } catch (error) {
                    return extracto

                }

            },
        }
    });
</script>

<style>
    /* Estilos para el resaltado del comentario objetivo */
    .comentario-objetivo-resaltado {
        animation: resaltadoComentario 1s ease-in-out;
        border: 2px solid #f1928d !important;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(241, 146, 141, 0.3);
        background-color: rgba(241, 146, 141, 0.05);
    }

    @keyframes resaltadoComentario {
        0% {
            transform: scale(1);
            box-shadow: 0 0 15px rgba(241, 146, 141, 0.3);
        }

        50% {
            transform: scale(1.02);
            box-shadow: 0 0 25px rgba(241, 146, 141, 0.5);
        }

        100% {
            transform: scale(1);
            box-shadow: 0 0 15px rgba(241, 146, 141, 0.3);
        }
    }

    /* Estilos para el botón "Mostrar más comentarios" */
    .btn-mostrar-mas-comentarios {
        border: none;
        border-radius: 25px !important;
        padding: 12px 24px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(241, 146, 141, 0.3);
        margin: 20px auto;
        display: block;
    }

    .btn-mostrar-mas-comentarios:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(241, 146, 141, 0.4);
        background: linear-gradient(135deg, #e67e78 0%, #d46a64 100%);
    }

    .btn-mostrar-mas-comentarios:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .btn-mostrar-mas-comentarios .spinner {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s ease-in-out infinite;
        margin-right: 8px;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
</style>