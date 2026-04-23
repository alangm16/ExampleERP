<style>
    .chat {
        margin-top: 80px;
        padding: 50px 180px;
        height: calc(100vh - 80px);
        display: grid;
        grid-template-columns: 1fr 2fr;
        grid-template-rows: 100%;
        column-gap: 20px;
        position: relative;
    }
        @media (max-width: 768px) {
        .chat {
            padding: 20px 10px 20px 10px !important; /* menos padding para móvil */
            height: calc(100dvh - 160px);
            grid-template-columns: 1fr;
            margin-bottom: 80px;
        }
    }

    .chat__container {
        border: 2px solid #f59c9ccc;
        border-radius: 25px;
        overflow: hidden;
        position: relative;
    }

    .chat__conversation-header {
        flex-shrink: 0; /* altura fija */
    }

    .chat__input {
        flex-shrink: 0; /* altura fija */
    }

    .chat__conversation-messages {
        flex: 1; /* ocupa solo lo que sobra */
        overflow-y: auto; /* permite desplazarse solo si es necesario */
    }
    .chat__conversation-messages {
        flex: 1;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .chat__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 20px;
        background-color: #222;
        border-bottom: 2px solid #595959;
    }

    .chat__title {
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
        margin-left: 2rem;
        color: #fff;
    }

    .chat__button {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border: none;
        background-color: #222;
        color: white;
        transition: all 0.3s ease;
    }

    .chat__button:hover {
        background-color: #f4857a;
        color: #222;
    }

    .chat__add-button {
        border-radius: 10px;
        font-size: 1.2rem;
    }

    .chat__return-button {
        border-radius: 50%;
        position: absolute;
        top: 12px;
        left: 12px;
    }

    .chat__home-button {
    display: none;
    position: absolute;
    border-radius: 50%;
    top: -3px;
    left: 160px;
    z-index: 4;
    }

    .chat__conversations {
        padding: 10px;
        height: calc(100% - 62px);
        display: flex;
        gap: 10px;
        flex-direction: column;
        align-items: center;
        overflow-x: hidden;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #888 transparent;
    }

    .chat__conversation {
        height: auto;
        width: 100%;
        padding: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-radius: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .chat__conversation--selected {
        border: 2px solid #f59c9c;
        background-color: rgba(245, 156, 156, 0.1);
    }

    .chat__conversation--selected:hover {
    background-color: rgba(245, 156, 156, 0.2);
    }

    .dark .chat__conversation:hover {
        background-color: #4d4d4d;
    }

    .chat__empty {
        font-size: 0.95rem;
        background-color: #f59c9ccc;
        padding: 5px 15px;
        border-radius: 10px;
        text-align: center !important;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: max-content;
    }

    .conversation__image {
        height: 50px;
        width: 50px;
        border-radius: 50%;
        object-fit: contain;
    }

    .conversation__info {
        display: flex;
        flex-direction: column;
        gap: 5px;
        width: 100%;
        overflow: hidden;
    }

    .conversation__details{
        display: flex;
        width: 100%;
        align-items: center;
        justify-content: space-between;
    }

    .conversation__user {
        font-size: 0.8rem;
        margin: 0;
        text-overflow: ellipsis;
        overflow: hidden;
        white-space: nowrap;
    }

    .conversation__time {
        font-size: 0.5rem;
        width: 60px;
        text-align: right;
    }

    .conversation__message {
        font-size: 0.7rem;
        text-overflow: ellipsis;
        overflow: hidden;
        white-space: nowrap;
    }

    .chat__messages {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
    }

    .chat__conversation-header {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        background-color: #222;
        border-bottom: 2px solid #595959;
        width: 100%;    
        box-sizing: border-box; 
    }

    .chat__profile-image {
        height: 40px;
        width: 40px;
        border-radius: 50%;
        object-fit: cover;
        margin-left: 35px;
    }

    .chat__user-info {
        display: flex;
        flex-direction: column;
        margin-left: 10px;
        flex-grow: 1;
    }

    .chat__user-name {
        font-size: 0.9rem;
        font-weight: bold;
        color: #fff;
        margin: 0;
    }

    .chat__user-status {
        font-size: 0.75rem;
        color:rgb(226, 220, 220);
        margin: 0;
    }

    .chat__options-button {
        background: none;
        border: none;
        cursor: pointer;
        color: #fff;
        padding: 5px;
        border-radius: 10px;
        font-size: 1.2rem;
    }

    .chat__conversation-messages {
        width: 100%;
        height: 100%;
        overflow-y: auto;
        overflow-x: hidden;
        display: flex;
        flex-direction: column;
        position: relative;
        padding-inline: 10px;
        margin-block: 3px;
        scrollbar-width: thin;
        scrollbar-color: #888 transparent;
    }
    
    .chat__loading-indicator {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        display: none;
        justify-content: center;
        padding: 10px;
        background: rgba(34, 34, 34, 0.7);
        z-index: 5;
    }
    
    .chat__loading-top {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        padding: 10px 0;
    }
    
    /* Ensure messages are visible */
    .message-container {
        z-index: 2;
        position: relative;
        margin: 8px 0;
    }
    
    .loading-spinner {
        display: inline-block;
        width: 30px;
        height: 30px;
        border: 3px solid rgba(255,255,255,.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .chat__input {
        width: 100%;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        border-top: 2px solid #595959;
        background-color: #222;
        box-sizing: border-box;
        gap: 8px;
        flex-wrap: nowrap;
    }

    .chat__input-content {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }

    .chat__blocked-message {
        width: 100%;
        padding: 15px 20px;
        background-color: #444;
        border-radius: 10px;
        text-align: center;
        color: #f4857a;
        font-size: 0.9rem;
        font-weight: bold;
    }

    .chat__blocked-message p {
        margin: 0;
    }

    .chat__input-text {
        flex: 1;                
        padding: 12px 15px;
        border-radius: 10px;
        border: none;
        outline: none;
        font-size: 0.85rem;
        background-color: #2c2c2c;
        color: white;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat__input-text::placeholder {
        color: #aaa;
    }

    .chat__send-button {
        background-color: #f59c9ccc;
        border: none;
        padding: 10px;
        border-radius: 10px;
        margin-left: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .chat__send-button svg {
        width: 19px;
        height: 19px;
        display: block;
        margin: auto; 
    }

    .chat__send-button:hover {
        background-color: #f4857a;
    }

    .message-container {
        display: flex;
        align-items: flex-end;
        margin-bottom: 10px;
    }

    .message-container--other {
        justify-content: flex-start;
    }

    .message-container--current {
        justify-content: flex-end;
    }

    .message-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 8px;
    }

    .message-bubble {
        max-width: 70%;           
        padding: 12px 16px;
        border-radius: 18px;
        font-size: 0.95rem;
        word-wrap: break-word;     
        overflow-wrap: break-word;  
        white-space: normal;        
        display: inline-block;
    }

    .message-bubble--other {
        background-color: #444;
        color: white;
        border-bottom-left-radius: 0;
    }

    .message-bubble--current {
        background-color: #f59c9ccc;
        color: #222;
        border-bottom-right-radius: 0;
    }

    .message-sender {
        font-size: 0.9rem;
        font-weight: bold;
        margin: 0 0 5px 0;
    }

    .message-text {
        font-size: 0.85rem;
        margin: 0 0 5px 0;
        word-wrap: break-word;
    }

    .message-time {
        font-size: 0.5rem;
        opacity: 0.7;
        margin: 0;
        text-align: right;
    }

    .chat-modal {
        position: fixed;
        z-index: 9999;
        top: 0; left: 0;
        width: 100%;
        height: 100%;
    }

    .chat-modal__overlay {
        background-color: rgba(0, 0, 0, 0.6);
        position: absolute;
        width: 100%;
        height: 100%;
    }

    .chat-modal__box {
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        width: 90%;
        max-width: 500px;
        max-height: 80%;
        background-color: #222;
        border-radius: 20px 20px 0px 20px;
        overflow: hidden;
        position: absolute;
        display: flex;
        flex-direction: column;
        color: white;
    }

    .chat-modal__header {
        padding: 12px 20px;
        background-color: #333;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #595959;
    }

    .chat-modal__title {
        margin: 0;
        font-size: 1rem;
    }

    .chat-modal__close {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #f4857a;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .chat-modal__close:hover {
        color: white;
    }

    .chat-modal__body {
        display: flex;
        flex-direction: column;
        max-height: 60vh;
        overflow-y: auto;
        padding: 20px 24px;
        background-color: #222;
        scrollbar-width: thin;
        scrollbar-color: #555 #222;
    }

    /* Estilos para navegadores WebKit */
    .chat-modal__body::-webkit-scrollbar {
        width: 8px;
    }

    .chat-modal__body::-webkit-scrollbar-track {
        background-color: #222; /* negro sólido */
        border-radius: 8px;
    }

    .chat-modal__body::-webkit-scrollbar-thumb {
        background-color: #555;
        border-radius: 8px;
    }



    .chat-modal__user-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .chat-modal__user {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
        background-color: #2e2e2e;
        border-radius: 12px;
        padding: 10px;
        gap: 10px;
    }

    .chat-modal__user-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #f59c9ccc;
    }

    .chat-modal__user-info {
        flex: 1;
        overflow: hidden;
    }

    .chat-modal__user-name {
        margin: 0;
        font-size: 0.9rem;
        font-weight: bold;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-modal__user-email {
        margin: 0;
        font-size: 0.7rem;
        color: #aaa;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .chat-modal__user-btn {
        background-color: #f4857a;
        border: none;
        padding: 5px 10px;
        font-size: 0.75rem;
        border-radius: 6px;
        color: #F2EFE6;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .chat-modal__user-btn:hover {
        background-color: #fff;
    }

    .chat__search-container {
        position: relative;
        width: 100%;
        margin-bottom: 10px;
    }

    .search-input {
        width: 100%;
        padding: 10px 40px 10px 16px;
        border-radius: 999px;
        background-color: #333;
        color: #fff;
        border: 1px solid #555;
        font-size: 14px;
        outline: none;
    }

    .search-input:focus {
        border-color: #f4857a;
        box-shadow: 0 0 0 2px rgba(244, 133, 122, 0.3);
    }

    .chat__search-bar-icon {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        pointer-events: none;
        opacity: 0.7;
        z-index: 1;
    }

    .chat__empty--search {
        display: flex;
        align-items: center;
        justify-content: center;
        align-self: center;
        min-height: 40px;
        margin: 10px 0 20px 0;
        background-color: #f59c9ccc;
        padding: 10px 15px;
        border-radius: 10px;
        text-align: center;
        font-size: 0.95rem;
        box-sizing: border-box;
        word-break: break-word;
        position: static;
        max-width: 90%;
    }

    .chat__loading-indicator--center {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        width: 100%;
        background: inherit;
    }

    /* Estilos para el badge de mensajes no leídos */
    .conversation__avatar-container {
        position: relative;
        display: inline-block;
    }

    .conversation__unread-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background-color: #f4857a;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: bold;
        box-sizing: border-box;
        line-height: 1;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        z-index: 10;
    }

    /* Para números de 2 dígitos */
    .conversation__unread-badge:not([class*="99+"]) {
        font-size: 0.65rem;
    }

    .conversation__message--unread {
        font-weight: bold;
        color: #fff;
    }

    /* Estilos para la barra de herramientas del chat */
    .chat__toolbar {
        display: flex;
        align-items: center;
        margin-right: 8px;
        flex-shrink: 0;
    }

    .chat__tool-button {
        background: none;
        border: none;
        padding: 6px;
        margin-right: 6px;
        border-radius: 50%;
        cursor: pointer;
        color: #aaa;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chat__tool-button:hover {
        background-color: #3a3a3a;
        color: #f59c9ccc;
    }

    .chat__tool-button svg {
        width: 20px;
        height: 20px;
    }

    /* Estilos para el panel de emojis */
    .emoji-panel {
        position: absolute;
        bottom: 75px;
        left: 20px;
        background-color: #2c2c2c;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.5);
        padding: 10px;
        display: none;
        z-index: 10;
        max-height: 200px;
        overflow-y: auto;
    }

    .emoji-panel.active {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 5px;
        scrollbar-width: thin;
        scrollbar-color: #888 transparent;
    }

    .emoji-item {
        cursor: pointer;
        font-size: 20px;
        text-align: center;
        padding: 5px;
        border-radius: 5px;
        transition: background-color 0.2s;
    }

    .emoji-item:hover {
        background-color: #444;
    }

    /* Para el input de archivos oculto */
    .file-input-hidden {
        display: none;
    }

    .message-file {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    margin-bottom: 5px;
    }

    .file-icon {
        font-size: 1.5rem;
    }

    .file-info {
        flex: 1;
    }

    .file-name {
        margin: 0;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .file-download {
        color: #f59c9ccc;
        text-decoration: none;
        font-size: 0.8rem;
    }

    .file-download:hover {
        text-decoration: underline;
    }

    /* Media query específica para ajustes responsivos del badge */
    @media screen and (max-width: 884px) {
        .chat {
            padding: 0;
            padding-top: 10px;
            display: grid;
            grid-template-columns: 100%;
            grid-template-rows: 100%;
        }
        
        /* Ajustes específicos para el badge en móvil */
        .conversation__unread-badge {
            width: 18px;
            height: 18px;
            font-size: 0.6rem;
            top: -6px;
            right: -6px;
        }
    }

    @media screen and (max-width: 1200px) {
        .chat {
            padding: 30px 30px 30px 180px;
        }

        .chat__empty {
            font-size: 0.9rem;
        }

        .chat__home-button {
        left: 40px; 
        top: -13px;
        }
    }


    @media screen and (max-width: 1023px) {
        .chat {
            height: calc(100dvh - 150px);
            margin-bottom: 80px;
            padding: 20px 20px 20px 20px;
        }
    }

    @media screen and (max-width: 884px) {

        #writeButton {
            display: none !important;
        }

        .chat {
            height: calc(100dvh - 150px);
            margin-bottom: 80px;
            padding: 20px 20px 20px 20px;
            display: grid;
            grid-template-columns: 100%;
            grid-template-rows: 100%;
        }

        .chat__conversations {
            padding: 0;
        }

        .chat__conversation:not(:last-child) {
            border-bottom: 1px solid #595959;
            border-radius: 0;
        }

        .chat__home-button {
            display: none;
        }

        .chat__conversation-header {
            padding: 10px 12px;
        }

        .chat__title {
            margin-left: 2rem;
        }

        .message-avatar {
            width: 30px;    
            height: 30px;
        }

        .message-bubble--other {
            background-color: #444;
            color: white;
            border-bottom-left-radius: 0;
        }

        .message-bubble--current {
            background-color: #f59c9ccc;
            color: #222;
            border-bottom-right-radius: 0;
        }

        .message-sender {
            font-size: 0.8rem;
        }

        .message-text {
            font-size: 0.8rem;
        }

        .message-time {
            font-size: 0.5rem;
        }

        .chat__input {
            padding: 20px 15px;
        }

        .chat__input-text {
            font-size: 0.95rem;
        }

        .chat__input {
            padding: 12px 20px;
            border-top: 1px solid #595959;
        }
    }

    /* Media query específica para pantallas muy pequeñas (360x740 y similares) */
    @media screen and (max-width: 400px) {
        .chat__input {
            padding: 10px 12px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .chat__toolbar {
            margin-right: 6px;
            flex-shrink: 0;
        }

        .chat__tool-button {
            padding: 4px;
            margin-right: 4px;
        }

        .chat__tool-button svg {
            width: 18px;
            height: 18px;
        }

        .chat__input-text {
            flex: 1;
            min-width: 0;
            font-size: 0.8rem;
            padding: 10px 12px;
        }

        .chat__send-button {
            padding: 8px;
            margin-left: 6px;
            flex-shrink: 0;
        }

        .chat__send-button svg {
            width: 16px;
            height: 16px;
        }

        .emoji-panel {
            left: 10px;
            right: 10px;
            bottom: 60px;
            max-width: calc(100vw - 20px);
        }

        .emoji-panel.active {
            grid-template-columns: repeat(6, 1fr);
            gap: 4px;
        }

        .emoji-item {
            font-size: 18px;
            padding: 4px;
        }
    }

    /* Media query para pantallas extremadamente pequeñas */
    @media screen and (max-width: 360px) {
        .chat__input {
            padding: 8px 10px;
            gap: 6px;
        }

        .chat__toolbar {
            margin-right: 4px;
        }

        .chat__tool-button {
            padding: 3px;
            margin-right: 3px;
        }

        .chat__tool-button svg {
            width: 16px;
            height: 16px;
        }

        .chat__input-text {
            font-size: 0.75rem;
            padding: 8px 10px;
        }

        .chat__send-button {
            padding: 6px;
            margin-left: 4px;
        }

        .chat__send-button svg {
            width: 14px;
            height: 14px;
        }

        .emoji-panel.active {
            grid-template-columns: repeat(5, 1fr);
            gap: 3px;
        }

        .emoji-panel {
            bottom: 55px;
        }

        .emoji-item {
            font-size: 16px;
            padding: 3px;
        }
    }

    [v-cloak] { display: none !important; }
    
    /* Ocultar todo el contenido hasta que Vue.js se inicialice */
    .chat.hidden-contenido,
    .chat.hidden-contenido * {
        display: none !important;
    }

    body.driver-js-show-overlay {
        overflow: hidden !important; 
        position: fixed !important;
        width: 100% !important;
        height: 100vh !important;
    }

    .driver-js-overlay {
        z-index: 999998 !important; 
        background-color: rgba(0, 0, 0, 0.92) !important;
    }


    .driver-popover {
        background-color: #212121 !important;
        color: #ffffff !important;
        border-radius: 24px !important;
        padding: 25px !important;
        max-width: 350px !important;
        min-width: 280px !important;
        box-shadow: 0 0 0 2px #F1928D, 0 15px 50px rgba(0,0,0,0.5) !important;
        border: none !important;
        font-family: 'Roboto', sans-serif !important;
        z-index: 1000000 !important; 
        display: flex;
        flex-direction: column;
    }

    .driver-popover-title {
        font-size: 1.2rem !important;
        font-weight: 800;
        margin-bottom: 8px;
        text-align: center;
        color: #ffffff !important;
    }

    .driver-popover-description {
        font-size: 0.85rem !important;
        line-height: 1.5;
        color: #cccccc !important;
        text-align: center;
        margin-bottom: 45px !important;    
    }


    .driver-popover-next-btn {
        order: 1 !important;
        background-color: #F1928D !important;
        color: #ffffff !important;
        border-radius: 50px !important;
        padding: 8px 20px !important;
        font-weight: 700 !important;
        border: none !important;
        text-shadow: none !important;
        
    }

    .driver-popover-prev-btn {
        background: transparent !important;
        color: #ffffff !important; /* Blanco sólido */
    border: none !important;
    opacity: 1 !important; /* Quitar cualquier transparencia de la librería */
    text-shadow: none !important;
    cursor: pointer !important;
    margin-right: auto !important; 
    display: inline-block !important; 
}
.driver-popover-footer {
    margin-top: 10px !important;
}
.driver-popover-arrow { display: none !important; }
.driver-popover-close-btn { color: #aaaaaa !important; }
.driver-popover-progress-text { display: none !important; }

/* 4. PUNTOS DE PROGRESO (ROSITAS) */
.custom-driver-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin: 0 auto 15px auto; /* Centrados y con espacio abajo */
    position: relative; /* Cambiado de absolute a relative para que respete el flujo */
    top: 0; 
    left: 0;
    transform: none;
    width: 100%;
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
    transform: scale(1.3);
    box-shadow: 0 0 5px rgba(241, 146, 141, 0.8);
}

/* 5. EFECTO FOCUS PARA ELEMENTOS RESALTADOS */
.driver-js-active-element {
    box-shadow: 0 0 25px rgba(241, 146, 141, 0.6) !important; /* Brillo rosa alrededor del elemento */
    border: 2px solid #F1928D !important;
    z-index: 1000001 !important;
    border-radius: 12px !important;
    background-color: inherit !important;
}

/* 6. FIXES DE POSICIONAMIENTO PARA CHAT */

/* Asegura que el modal de bienvenida no se mueva */
.driver-popover.driver-popover-center {
    position: fixed !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
}

/* Evita que el modal del botón enviar se corte abajo */
.driver-popover[data-side="left"] {
    margin-right: 25px !important;
}

/* 7. SOPORTE TEMA CLARO */
body:not(.dark) .driver-popover {
    background-color: #ffffff !important;
    color: #333333 !important;
    box-shadow: 0 0 0 2px #F1928D, 0 10px 40px rgba(0,0,0,0.15) !important;
}

body:not(.dark) .driver-popover-title { color: #212121 !important; }
body:not(.dark) .driver-popover-description { color: #555555 !important; }
body:not(.dark) .driver-popover-prev-btn { color: #F1928D !important; }
body:not(.dark) .custom-driver-dot { background-color: #d1d1d1 !important; }

/* Empujar el modal del tutorial hacia arriba cuando esté sobre un elemento */
.driver-popover[data-side="top"] {
    transform: translateY(-25px) !important; /* Lo sube 25 píxeles extra */
    margin-bottom: 30px !important;
}

/* Ajuste específico para el paso del input de mensajes */
.chat__input-text.driver-js-active-element {
    /* Mantenemos el resplandor pero nos aseguramos que no empuje el modal */
    box-shadow: 0 0 15px rgba(241, 146, 141, 0.5) !important;
}
/* --- ILUMINACIÓN DEFINITIVA PARA EMOJIS --- */

/* Solo para la clase principal bb */
.chat__emoji-button.driver-js-active-element {
    background-color: rgba(241, 146, 141, 0.4) !important;
    border-radius: 50% !important;
    box-shadow: 0 0 20px 10px rgba(241, 146, 141, 0.9) !important;
    z-index: 1000001 !important;
    position: relative !important;
    border: 2px solid #F1928D !important;
}

/* Forzar que el icono se vea blanco y resalte del rosa */
.chat__emoji-button.driver-js-active-element i {
    color: #ffffff !important;
}

/* Asegurar que el modal del tutorial flote arriba del brillo rosa */
.driver-popover[data-side="top"] {
    transform: translateY(-15px) !important;
}

    .menu-lateral ul li #chatMenu .menu-icon * {
        fill: #f57d76 !important;
        stroke: #f57d76 !important;
    }

    .menu-lateral ul li #chatMenu .menu-icon svg {
        fill: #f1928d;
        transform: scale(1.2);
    }

    @keyframes expandAfterChat {
        from {
            width: 0;
        }

        to {
            width: 55px;
        }
    }

    .menu-lateral ul li #chatMenu::after {
        animation: expandAfterChat 0.4s ease forwards;
    }

    .menu-lateral ul li #chatMenu::after {
        width: 55px;
    }

    @media screen and (max-width: 1023px) {
        .menu-lateral ul li #chatMenu .menu-icon path {
            fill: #f57d76 !important;
            stroke: #f57d76 !important;
        }

        .menu-lateral ul li #chatMenu:hover .menu-icon path {
            fill: #ffffff !important;
            stroke: #000000 !important;
        }
    }
    
</style>

<main class="chat hidden-contenido">
    <?php include_once $ref_rel . "menu-lateral.php"; ?>
    <button class="chat__button chat__home-button" onclick="window.location.href='<?php echo $ref_rel; ?>'">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back">
            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
        </svg>
    </button>
    <section id="vue-chats" class="chat__container" v-if="!isMobile || (!sharedState.selectedConversation)" v-cloak>
        <!-- Loader dentro del componente vue-chats -->
        <div v-if="verificandoUsuario" class="cargando-message" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 9999; background-color: #343333;">
            <div class="loader-content">
                <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
                <span>Cargando... <div class="loader"></div></span>
            </div>
        </div>
        
        <div v-if="!verificandoUsuario">
        <div class="chat__header">
            <button class="chat__button chat__return-button" onclick="window.location.href='<?php echo $ref_rel; ?>'" id="returnButton">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back">
                    <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                </svg>
            </button>
            <h3 class="chat__title">Conversaciones</h3>
            <button class="chat__button chat__add-button" @click="openUserModal">+</button>
        </div>

        <div class="chat__conversations" v-cloak>
            <div v-if="isNotSilentLoading" class="chat__loading-indicator chat__loading-indicator--center">
                <div class="loading-spinner"></div>
            </div>
            <p v-else-if="conversations.length == 0" class="chat__empty">¡Inicia una conversación!</p>
            <div v-else v-for="conversation in conversations" :key="conversation.id" 
                class="chat__conversation" 
                :class="{ 'chat__conversation--unread': conversation.unreadCount > 0, 'chat__conversation--selected': currentConversation && currentConversation.id === conversation.id }"
                @click="selectConversation(conversation)">
                
                <div class="conversation__avatar-container">
                    <img :src="conversation.image" alt="Profile Picture" class="conversation__image" />
                    <div v-if="conversation.unreadCount > 0" class="conversation__unread-badge">
                        {{ conversation.unreadCount > 99 ? '99+' : conversation.unreadCount }}
                    </div>
                </div>
                
                <div class="conversation__info">
                    <div class="conversation__details">
                        <h4 class="conversation__user">{{ conversation.name }}<img v-if="Number(conversation.oficial) === 1 || Number(conversation.oficial) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;"></h4>
                        <div class="conversation__time-container">
                            <span class="conversation__time">{{ conversation.lastMessageTime }}</span>
                        </div>
                    </div>
                    <p class="conversation__message" :class="{ 'conversation__message--unread': conversation.unreadCount > 0 }">
                        {{conversation.authorLastMessage}}: {{conversation.lastMessage}}
                    </p>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section id="vue-messages" class="chat__container" v-if="!isMobile || sharedState.selectedConversation" v-cloak>
        <!-- Loader dentro del componente vue-messages -->
        <div v-if="verificandoUsuario" class="cargando-message" style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 9999; background-color: #343333;">
            <div class="loader-content">
                <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
                <span>Cargando... <div class="loader"></div></span>
            </div>
        </div>
        
        <template v-if="!currentConversation && !verificandoUsuario">
            <div class="chat__messages" style="height: 100%; display: flex; align-items: center; justify-content: center;">
                <p class="chat__empty">Selecciona una conversación para comenzar a chatear</p>
            </div>
        </template>
        <template v-else-if="!verificandoUsuario">
            <div class="chat__messages">
                <div class="chat__conversation-header">
                    <button class="chat__button chat__return-button" @click="returnToConversations">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg>
                    </button>
                    <div class="chat__header-content" style="display: flex; align-items: center; flex: 1;">
                        <img :src="currentConversation ? currentConversation.image : './assets/images/perfil.svg'" alt="Foto de perfil" class="chat__profile-image" />
                        <div class="chat__user-info">
                            <p class="chat__user-name">{{ currentConversation ? currentConversation.name : 'Nombre' }}<img v-if="currentConversation && (Number(currentConversation.oficial) === 1 || Number(currentConversation.oficial) === 2)" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;"></p>
                            <!-- <p class="chat__user-status">Online</p> -->
                        </div>
                    </div>
                    <!-- <button class="chat__button chat__options-button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="5" r="1"></circle>
                            <circle cx="12" cy="12" r="1"></circle>
                            <circle cx="12" cy="19" r="1"></circle>
                        </svg>
                    </button> -->
                </div>
                <div class="chat__conversation-messages" ref="messagesContainer">
                    <template v-if="isLoading && !isLoadingMore">
                        <div class="chat__loading-indicator chat__loading-indicator--center">
                            <div class="loading-spinner"></div>
                        </div>
                    </template>
                    <template v-else>
                        <template v-if="messages.length === 0">
                            <p class="chat__empty">No hay mensajes en esta conversación</p>
                        </template>
                        <template v-else>
                            <div>
                                <div v-if="isLoadingMore" class="chat__loading-top">
                                    <div class="loading-spinner"></div>
                                </div>
                                <div v-for="message in messages" :key="message.id" class="message-container" :data-id="message.id"
                                    :class="{'message-container--other': !message.isCurrentUser, 'message-container--current': message.isCurrentUser}">
                                    <img v-if="!message.isCurrentUser" :src="message.image" alt="User Profile" class="message-avatar">
                                    <div :class="{'message-bubble': true, 'message-bubble--other': !message.isCurrentUser, 'message-bubble--current': message.isCurrentUser}">
                                        <h4 v-if="!message.isCurrentUser" class="message-sender">{{ message.sender }}</h4>
                                        
                                        <!-- Mostrar archivo si es un mensaje de archivo -->
                                        <div v-if="message.isFile" class="message-file">
                                            <div class="file-icon">📎</div>
                                            <div class="file-info">
                                                <p class="file-name">{{ message.fileName }}</p>
                                                <a :href="message.filePath" target="_blank" class="file-download">Descargar</a>
                                            </div>
                                        </div>
                                        
                                        <!-- Mostrar texto normal si no es archivo -->
                                        <p v-else class="message-text">{{ message.text }}</p>
                                        
                                        <p class="message-time">{{ message.time }}
                                            <span v-if="message.isCurrentUser" title="Mensaje visto">
                                                <svg v-if="message.visto == 1" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline-block; vertical-align:middle;">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                </svg>
                                            </span>
                                        </p>
                                    </div>
                                    <img v-if="message.isCurrentUser" :src="message.image" alt="User Profile" class="message-avatar">
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
                <div class="chat__input">
                    <div v-if="otherUserInactive" class="chat__input-text" style="text-align:center; width:100%; font-style:italic; color:#777;">
                        Este usuario no está disponible en este momento.
                    </div>

                    <div v-else-if="isConversationBlocked" class="chat__blocked-message">
                        <p>Esta conversación está bloqueada. No puedes enviar mensajes.</p>
                    </div>

                    <div v-else class="chat__input-content">
                        <div class="chat__toolbar">
<button class="chat__tool-button chat__emoji-button" @click="toggleEmojiPanel">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"></circle>
        <path d="M8 14s1.5 2 4 2 4-2 4-2"></path>
        <line x1="9" y1="9" x2="9.01" y2="9"></line>
        <line x1="15" y1="9" x2="15.01" y2="9"></line>
    </svg>
</button>
                            
                            <input type="file" ref="fileInput" class="file-input-hidden" @change="onFileSelected">
                        </div>
                        
                        <div class="emoji-panel" :class="{ 'active': showEmojiPanel }">
                            <span v-for="emoji in emojis" :key="emoji" class="emoji-item" @click="addEmoji(emoji)">{{ emoji }}</span>
                        </div>
                        
                        <input type="text" class="chat__input-text" placeholder="Escribe un mensaje..." v-model="newMessage" @keypress.enter="handleSendMessage">
                        <button class="chat__send-button" @click="handleSendMessage">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-send">
                                <path d="m22 2-7 20-4-9-9-4Z"></path><path d="M22 2 11 13"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </section>

    <div id="vue-modal" v-if="showUserModal" v-cloak>
        <div class="chat-modal">
            <div class="chat-modal__overlay"></div>
            <div class="chat-modal__box">
                <div class="chat-modal__header">
                    <h3 class="chat-modal__title">Iniciar nueva conversación</h3>
                    <button class="chat-modal__close" @click="closeModal">×</button>
                </div>
                <div class="chat-modal__body">
                    <div class="chat__search-container">
                        <input
                            type="text"
                            class="search-input"
                            v-model="searchQuery"
                            placeholder="Buscar por nombre o usuario..."
                        />
                        <svg class="chat__search-bar-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search">
                            <circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </div>
                    <p v-if="filteredUsers.length === 0" class="chat__empty--search">No hay usuarios disponibles.</p>
                    <ul class="chat-modal__user-list">
                        <li class="chat-modal__user" v-for="user in filteredUsers" :key="user.ID">
                            <img :src="user.FOTO_PERFIL" class="chat-modal__user-img"/>
                            <div class="chat-modal__user-info">
                                <h4 class="chat-modal__user-name">{{ user.NOMBRE }}<img v-if="Number(user.OFICIAL) === 1 || Number(user.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" alt="Insignia" style="width:16px; height:16px; margin-left: 4px; vertical-align: middle;"></h4>
                                <p class="chat-modal__user-email">{{ user.EMAIL }}</p>
                            </div>
                            <button class="chat-modal__user-btn" @click="selectUser(user)">Iniciar</button>
                        </li>
                    </ul>    
                </div>
            </div>
        </div>
    </div>
</main>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css"/>
<script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>