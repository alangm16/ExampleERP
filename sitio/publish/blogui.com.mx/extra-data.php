<style>
    @keyframes buzz {
        0% {
            transform: translate(0, 0) rotate(0);
        }

        25% {
            transform: translate(-2px, 2px) rotate(-1deg);
        }

        50% {
            transform: translate(2px, -2px) rotate(1deg);
        }

        75% {
            transform: translate(-2px, 2px) rotate(-1deg);
        }

        100% {
            transform: translate(0, 0) rotate(0);
        }
    }

    .modal-extra-data {
        position: fixed;
        height: 100vh;
        height: 100dvh; /* Usa viewport dinámico si está disponible */
        width: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        top: 0;
        left: 0;
        z-index: 999;
        overflow-y: auto;
        padding: 20px 0;
        box-sizing: border-box;
    }

    .modal-extra-data .modal-form {
        width: 600px;
        max-width: 90vw;
        background-color: #FFFFFF;
        border-radius: .375rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        color: #363636;
        padding: 5rem 2rem 1rem 2rem;
        text-align: center;
        margin: auto;
        max-height: calc(100vh - 40px);
        max-height: calc(100dvh - 40px);
        overflow-y: auto;
        position: relative;
    }

    .modal-extra-data .modal-form .field {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 16px;
        padding: 1rem;
        font-family: var(--font-primary) !important;
        gap: 1rem;
    }

     .modal-extra-data .modal-form .field-sugest {
        display: flex;
        justify-content: start;
        align-items: center;
        font-size: 16px;
        padding: 1rem;
        font-family: var(--font-primary) !important;
        gap: 5px;
    }

    .modal-extra-data .modal-form .field p {
        font-size: 16px;
        flex: 1;
        text-align: left;
        min-width: 0;
    }

    .modal-extra-data .modal-form .field div.content input {
        all: initial;
        font-size: 14px;
        font-family: var(--font-primary) !important;
        font-weight: 400 !important;
        color: #333;
        border-radius: .375rem;
        padding: .5rem;
        border: .8px solid #363636;
        display: block;
        width: 130px;
        text-align: center;
    }

    .modal-extra-data .modal-form .field div.content input:focus {
        all: initial;
        font-size: 14px;
        font-family: var(--font-primary) !important;
        font-weight: 400 !important;
        color: #333;
        border-radius: .375rem;
        padding: .5rem;
        border: .8px solid #363636;
        display: block;
        width: 130px;
        text-align: center;
    }

    .modal-extra-data .modal-form .field div .suggestions {
        width: 150px;
        position: absolute;
        border-bottom-left-radius: .375rem;
        border-bottom-right-radius: .375rem;
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        overflow: hidden;
    }

    .modal-extra-data .modal-form .field div .suggestions p.suggestion {
        background-color: #ffffff;
        color: var(--logo-dot-color);
        cursor: pointer;
    }

    .modal-extra-data .modal-form .field div .suggestions p.suggestion:hover {
        background-color: var(--logo-dot-color);
        color: #ffffff;
        cursor: pointer;
    }

    .modal-extra-data .modal-form .field div.content {
        display: block;
        position: relative;
        gap: 4px;
        flex-shrink: 0;
        min-width: 15rem;
        width: 100px;
        overflow: auto;
    }

    .modal-extra-data .modal-form .field div a {
        font-size: 12px;
        color: #363636;
        text-decoration: none;
        display: block;
    }

    /* Estilos para el campo de etiquetas en el modal */
    .modal-extra-data .modal-form .field div.content input[type="text"] {
        all: initial;
        font-size: 14px;
        font-family: var(--font-primary) !important;
        font-weight: 400 !important;
        color: #333;
        border-radius: .375rem;
        padding: .5rem;
        border: .8px solid #363636;
        display: block;
        width: 100%;
        text-align: left;
        box-sizing: border-box;
    }

    .modal-extra-data .modal-form .field div.content input[type="text"]:focus {
        all: initial;
        font-size: 14px;
        font-family: var(--font-primary) !important;
        font-weight: 400 !important;
        color: #333;
        border-radius: .375rem;
        padding: .5rem;
        border: .8px solid #F1928D;
        display: block;
        width: 100%;
        text-align: left;
        box-sizing: border-box;
        outline: none;
    }

    /* Estilos específicos solo para Tagify */
    .modal-extra-data .modal-form .field div.content .tagify {
        width: 100%;
        min-height: 40px;
        border: .8px solid #363636;
        border-radius: .375rem;
        background-color: #ffffff;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        padding: 8px;
        box-sizing: border-box;
        max-height: 120px;
        overflow-y: auto;
    }

    .tagify__input {
        flex-grow: 1;
        display: inline-block;
        min-width: 110px;
        margin: 5px;
        padding: var(--tag-pad);
        line-height: normal;
        position: relative;
        white-space: pre-wrap;
        color: #363636;
        box-sizing: inherit;
        overflow: hidden;
        text-align: left;
    }

    .dark .modal-extra-data .modal-form .field div.content .tagify .tagify__tag-text {
        color: #f1928d !important;
    }

    .dark .modal-extra-data .modal-form .field div.content .tagify .tagify__tag:hover .tagify__tag-text {
        color: white !important;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag--readonly {
        background-color: #F1928D !important;
        color: #ffffff !important;
        border-color: #F1928D !important;
        font-weight: 600;
        border-radius: 15px
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag--readonly .tagify__tag-text {
        color: #ffffff !important;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag--readonly:hover {
        background-color: #E07B75 !important;
        border-color: #E07B75 !important;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag[readonly] > div::before {
        background: none !important;
        box-shadow: none !important;
        filter: none !important;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag--readonly > div::before {
        background: none !important;
        box-shadow: none !important;
        filter: none !important;
    }

    .dark .modal-extra-data .modal-form .field div.content .tagify .tagify__tag--readonly .tagify__tag-text {
        color: #ffffff !important;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag {
        position: relative;
        margin: 5px;
        cursor: default;
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag {
        position: relative;
        margin: 5px;
        cursor: default;
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag > div {
        pointer-events: none;
        flex: 1;
        display: flex;
        align-items: center;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag__removeBtn {
        cursor: pointer !important;
        pointer-events: auto !important;
        z-index: 10;
        position: relative;
        width: 22px;
        height: 22px;
        min-width: 22px;
        min-height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 6px;
        flex-shrink: 0;
        border-radius: 50%;
        transition: background-color 0.2s;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag__removeBtn:hover {
        background-color: rgba(0, 0, 0, 0.1);
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag__removeBtn::after {
        content: '×';
        font-size: 16px;
        line-height: 1;
        font-weight: bold;
        color: inherit;
        display: block;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__tag:hover {
        z-index: 5;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__input:focus {
        outline: none;
    }

    .modal-extra-data .modal-form .field div.content .tagify .tagify__input {
        pointer-events: auto;
    }

    .modal-extra-data .modal-form select {
        background-color: #ffffff;
        border-radius: .375rem;
        font-size: 14px;
        font-family: var(--font-primary) !important;
        color: #333;
        cursor: pointer;
        border: 1px solid #c5bbbb;
        max-width: 250px;
        min-width: 150px;
        padding: .5rem;
        padding-right: 32px;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23333' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 8px center;
        background-size: 16px;
    }

    .modal-extra-data .modal-form select option {
        font-size: 14px;
        white-space: normal;
        word-wrap: break-word;
        overflow-wrap: break-word;
        padding: 8px;
    }

    .challenge-info-message {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        padding: 8px 10px;
        margin-top: 8px;
        background: linear-gradient(135deg, rgba(241, 146, 141, 0.12), rgba(230, 120, 122, 0.12));
        border-left: 2px solid #F1928D;
        border-radius: 4px;
        width: 100%;
        box-sizing: border-box;
    }

    .challenge-info-message svg {
        flex-shrink: 0;
        color: #F1928D;
        margin-top: 1px;
    }

    .challenge-info-message span {
        flex: 1;
        font-size: 10px;
        color: #333;
        line-height: 1.4;
        font-weight: 500;
    }

    .modal-extra-data .modal-form h3 {
        font-size: larger;
    }

    .modal-extra-data .modal-form .buttons {
        display: flex;
        align-items: center;
        justify-content: end;
        gap: .375rem;
        margin-top: 1rem;
        position: sticky;
        bottom: 0;
        background-color: #ffffff;
        padding: 1rem 0 0;
        margin-left: -2rem;
        margin-right: -2rem;
        padding-left: 2rem;
        padding-right: 2rem;
        border-top: 1px solid #e5e5e5;
        z-index: 1001;
    }

    .modal-extra-data .modal-form .buttons::after {
        content: '';
        position: absolute;
        bottom: -20px;
        left: 0;
        right: 0;
        height: 70px;
        background-color: #ffffff;
        z-index: -1;
    }

    .modal-extra-data .modal-form .buttons button {
        border-radius: .375rem;
        border: 0;
        font-size: medium;
        padding: .5rem;
        transition: background-color 0.3s ease;
        min-width: 80px;
    }

    .modal-extra-data .modal-form .icons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        position: absolute;
        top: 0;
        left: 0;
        right: 0; 
        background-color: #ffffff;
        padding: 1rem 2rem 1rem 2rem;
        border-bottom: 1px solid #e5e5e5;
        z-index: 10;
    }

    .modal-extra-data .modal-form .icons p {
        font-size: 1.5rem;
        font-weight: 700;
        /* color: var(--logo-dot-color); */
    }

    .modal-extra-data .modal-form .icons p span {
        font-size: 2rem;
        font-weight: 700;
        color: var(--logo-dot-color);
    }

    .modal-extra-data .modal-form .icons svg {
        transition: opacity 0.3s ease-in-out;
    }

    .buzz {
        animation: buzz 0.3s infinite;
    }

    /* Tooltip */
    .tooltip-container {
    position: relative;
    display: inline-block;
    }

    .tooltip-icon {
    font-size: 13px;
    color: #b6b6b6;
    cursor: help;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    }

    .tooltip-icon:hover {
    color: #fff;
    background-color: #e06666;
    border-color: #e06666;
    }

    /* Tooltip text */
    .tooltip-text {
    visibility: hidden;
    width: 200px;
    background-color: #f1938d;
    color: #fff;
    text-align: center;
    border-radius: 6px;
    padding: 6px;
    position: absolute;
    z-index: 1;
    bottom: 130%; /* arriba del icono */
    left: 50%;
    transform: translateX(-50%);
    opacity: 0;
    transition: opacity 0.2s;
    font-size: 12px;
    line-height: 1.3;
    }

    .tooltip-container:hover .tooltip-text {
    visibility: visible;
    opacity: 1;
    }

    /* Estilos responsivos para pantallas medianas */
    @media (max-width: 768px) {
        .modal-extra-data {
            padding: 10px;
        }
        
        .modal-extra-data .modal-form {
            width: 95%;
            max-width: 500px;
            padding: 1rem;
            margin: 0;
        }

        .modal-extra-data .modal-form .field {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
            padding: 0.75rem;
        }

        .modal-extra-data .modal-form .field p {
            text-align: left;
            width: 100%;
        }

        .modal-extra-data .modal-form .field div.content {
            width: 100%;
            min-width: auto;
        }

        .modal-extra-data .modal-form .field div.content input[type="text"] {
            width: 100%;
        }

        .modal-extra-data .modal-form select {
            width: 100%;
            max-width: 100%;
            min-width: 100%;
            font-size: 14px;
        }

        .challenge-info-message {
            padding: 6px 8px;
            margin-top: 6px;
            gap: 5px;
        }

        .challenge-info-message span {
            font-size: 10px;
        }

        .challenge-info-message svg {
            width: 12px;
            height: 12px;
        }

        .modal-extra-data .modal-form .buttons {
            margin-left: -1rem;
            margin-right: -1rem;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .modal-extra-data .modal-form .icons {
            margin-left: -1rem;
            margin-right: -1rem;
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }
    
    /* Estilos para pantallas pequeñas */
    @media (max-width: 480px) {
        .modal-extra-data {
            padding: 5px;
        }
        
        .modal-extra-data .modal-form {
            width: calc(100vw - 10px);
            max-width: none;
            margin: 0;
            padding: 0.75rem;
            border-radius: .25rem;
            max-height: calc(100vh - 10px);
            max-height: calc(100dvh - 10px);
        }
        
        .modal-extra-data .modal-form .field {
            padding: 0.5rem;
        }

        .modal-extra-data .modal-form select {
            width: 100%;
            max-width: 100%;
            min-width: 100%;
            font-size: 13px;
        }

        .challenge-info-message {
            padding: 5px 7px;
            margin-top: 5px;
            gap: 4px;
        }

        .challenge-info-message span {
            font-size: 9px;
        }

        .challenge-info-message svg {
            width: 10px;
            height: 10px;
        }

        .modal-extra-data .modal-form .buttons {
            margin-left: -0.75rem;
            margin-right: -0.75rem;
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        .modal-extra-data .modal-form .icons {
            margin-left: -0.75rem;
            margin-right: -0.75rem;
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
    }
    
    /* Estilos para dispositivos con altura muy pequeña (landscape móviles) */
    @media (max-height: 600px) {
        .modal-extra-data {
            align-items: flex-start;
            padding: 5px;
        }
        
        .modal-extra-data .modal-form {
            margin: 0;
            max-height: calc(100vh - 10px);
            max-height: calc(100dvh - 10px);
        }

        .modal-extra-data .modal-form .field {
            padding: 0.5rem;
        }
    }

    /* Estilos específicos para pantallas muy pequeñas en altura */
    @media (max-height: 500px) {
        .modal-extra-data .modal-form .field {
            padding: 0.25rem;
        }
        
        .modal-extra-data .modal-form h3 {
            margin: 0.5rem 0;
            font-size: 1.1rem;
        }

        .modal-extra-data .modal-form .icons {
            padding: 0.5rem 0.75rem;
        }

        .modal-extra-data .modal-form .buttons {
            padding: 0.5rem 0.75rem 0;
            z-index: 1000;
        }
    }

    /* Fix para iOS Safari viewport height issues */
    @supports (-webkit-touch-callout: none) {
        .modal-extra-data {
            height: -webkit-fill-available;
        }
        
        .modal-extra-data .modal-form {
            max-height: calc(-webkit-fill-available - 40px);
        }
    }
</style>
<template id="modal-extra-data">
    <!-- MODAL PRINCIPAL -->
    <div>
        <div class="modal-extra-data" v-if="show">
            <form class="modal-form">
                <div class="icons">
                    <p class="logo_blogui">B<span>.</span></p>
                    <svg width="20" height="20" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" :class="buzz">
                        <path d="M15.9458 11.3133L14.7325 5.46C14.1592 3.38 12.4458 1.84 10.3858 1.44C9.35251 0.513333 8.04584 0 6.65918 0C4.01918 0 1.76584 1.81333 1.19251 4.42L0.0391764 10.0467C-0.0674902 10.52 0.0458431 11.0133 0.35251 11.4C0.659176 11.78 1.11251 12 1.59918 12H2.69918C2.74584 12.2667 2.84584 12.5133 3.01918 12.7333C3.32584 13.1133 3.77918 13.3333 4.26584 13.3333H6.66584C6.66584 14.8067 7.85918 16 9.33251 16C10.8058 16 11.9992 14.8067 11.9992 13.3333H14.3992C14.8858 13.3333 15.3392 13.12 15.6458 12.74L15.6792 12.7C15.9858 12.3 16.0792 11.7867 15.9525 11.32L15.9458 11.3133ZM2.71251 11.3333H1.59918C1.31251 11.3333 1.05251 11.2067 0.87251 10.98C0.69251 10.7533 0.625843 10.4667 0.69251 10.18L1.84584 4.56C2.35251 2.26667 4.33251 0.666667 6.66584 0.666667C7.54584 0.666667 8.38584 0.906667 9.13251 1.34C6.57251 1.42667 4.41918 3.21333 3.85918 5.75333L2.71251 11.3333ZM9.33251 15.3333C8.23251 15.3333 7.33251 14.4333 7.33251 13.3333H11.3325C11.3325 14.4333 10.4325 15.3333 9.33251 15.3333ZM15.1592 12.2733L15.1392 12.2933C14.9592 12.5267 14.6925 12.6667 14.3992 12.6667H4.26584C3.97918 12.6667 3.71918 12.54 3.53918 12.3133C3.35918 12.0867 3.29251 11.8 3.35918 11.5133L4.51251 5.88667C5.01918 3.59333 6.99918 1.99333 9.33251 1.99333C9.59251 1.99333 9.83918 2.02 10.0925 2.06C10.0925 2.06 10.0925 2.06 10.0992 2.06667H10.1058C11.9858 2.36 13.5658 3.74667 14.0858 5.61333L15.2992 11.4667C15.3725 11.7467 15.3258 12.0333 15.1592 12.2667V12.2733Z" fill="#363636" />
                    </svg>
                </div>

                <h3>Información Adicional</h3>

                <div class="field" style="border-bottom: .8px solid #363636;">
                    <p>¿Es apto para menores de edad?</p>
                    <input type="checkbox" name="is_suitable" id="is_suitable" v-model="is_suitable">
                </div>
                <!-- <div class="field" style="border-bottom: .8px solid #363636;">
                    <p>¿Se redactó generado o asistido por IA?</p>
                    <input type="checkbox" name="is_IA" id="is_IA" v-model="is_IA">
                </div> -->
                <div class="field" style="border-bottom: .8px solid rgb(255, 255, 255);">
                    <p>Categoría del Blogui: </p>
                    <select name="article-category" id="article-category" v-model="category_selected" v-if="category_selected !== 'otro'">
                        <option
                            v-for="(category, index) in categories"
                            :key="index"
                            :value="category.ID">
                            {{ category.NOMBRE }}
                        </option>
                    </select>
                    <div v-if="category_selected === 'otro'" class="content">
                        <input type="text" v-model="input_category" @input="handleInput">
                        <div class="suggestions" v-if="suggestions.length > 0">
                            <p v-for="(suggestion, index) in suggestions" @click="onSuggestionClick(suggestion)" class="suggestion">{{suggestion.NOMBRE}}</p>
                        </div>
                    </div>
                </div>
                <div class="field-sugest" style=" padding-top: 0;">
                    <a href="#" @click.prevent="suggestCategory" style="color: #F1928D; font-size: 16px;">Sugerir una categoría</a>
                    <div class="tooltip-container">
                        <span class="tooltip-icon"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"><g fill="none" stroke="#F1928D" stroke-width="2"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" d="M10 8.484C10.5 7.494 11 7 12 7c1.246 0 2 .989 2 1.978s-.5 1.483-2 2.473V13m0 3.5v.5"/></g></svg></span>
                        <div class="tooltip-text">
                        Tu sugerencia será revisada antes de agregarse
                        </div>
                    </div>
                </div>
                <div class="field" style="border-bottom: .8px solid #363636; border-top: .8px solid #363636;">
                    <p>Etiquetas del Blogui: </p>
                    <div class="content">
                        <input type="text" id="etiquetas-modal" placeholder="Agrega etiquetas">
                        <div v-if="userChallenges.length > 0 && privacidad == 0" class="challenge-info-message">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="16" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12.01" y2="8"></line>
                            </svg>
                            <span>Si seleccionas un challenge, su etiqueta se agregará automáticamente</span>
                        </div>
                    </div>
                </div>
                <div class="field" style="border-bottom: .8px solid #363636; flex-direction: column; align-items: flex-start;">
                    <p>Privacidad del Blogui: </p>
                    <div class="content" style="width: 100%;">
                        <select name="article-privacy" id="article-privacy" v-model="privacidad" style="width: 100%;">
                            <option value="0"> Público - Todos pueden verlo</option>
                            <option value="1"> Privado - Solo con invitación</option>
                            <option value="2"> Oculto - Solo por enlace directo</option>
                        </select>
                        <small v-if="privacidad == 0" style="display: block; margin-top: 0.5rem; color: #666; font-size: 12px; text-align: left;">
                            Tu blogui aparecerá en el feed y podrá ser encontrado en búsquedas.
                        </small>
                        <small v-if="privacidad == 1" style="display: block; margin-top: 0.5rem; color: #666; font-size: 12px; text-align: left;">
                            Solo las personas que invites podrán ver tu blogui. No aparecerá en búsquedas.
                        </small>
                        <small v-if="privacidad == 2" style="display: block; margin-top: 0.5rem; color: #666; font-size: 12px; text-align: left;">
                            Solo quienes tengan el enlace directo podrán acceder. No aparecerá en el feed ni en búsquedas.
                        </small>
                        <div v-if="privacidad == 1" style="margin-top: 1rem; padding: 1rem; background-color: #fef2f1; border-radius: 0.375rem; border: 1px solid #f1928d;">
                            <p style="font-weight: 600; margin-bottom: 0.5rem; font-size: 14px; color: #e6787a;">Invitar usuarios</p>
                            <div style="position: relative;">
                                <input 
                                    v-model="busquedaUsuarios" 
                                    @input="buscarUsuarios" 
                                    type="text" 
                                    placeholder="Buscar usuarios para invitar..." 
                                    style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 0.375rem; font-size: 14px; margin-bottom: 0.5rem;">
                                    <div v-if="usuariosEncontrados.length > 0" style="position: absolute; width: 100%; background: white; border: 1px solid #ddd; border-radius: 0.375rem; max-height: 200px; overflow-y: auto; z-index: 100; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                                        <div 
                                            v-for="usuario in usuariosEncontrados" 
                                            :key="usuario.ID"
                                            @click="invitarUsuario(usuario)"
                                            style="padding: 0.75rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid #eee; transition: background 0.2s;"
                                            @mouseover="$event.currentTarget.style.backgroundColor='#f0f0f0'"
                                            @mouseout="$event.currentTarget.style.backgroundColor='white'">
                                            <img 
                                                :src="usuario.FOTO" 
                                                @error="$event.target.src = './assets/images/perfil.png'"
                                                style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                                        <div style="flex: 1; text-align: left;">
                                            <div style="font-weight: 600; font-size: 14px; color: #e6787a;">{{ usuario.NOMBRE }}</div>
                                            <div style="font-size: 12px; color: #b9b9b9;">@{{ usuario.USUARIO }}</div>
                                            </div>
                                            <span style="font-size: 12px; color: #F1928D; font-weight: 600;">Invitar</span>
                                        </div>
                                    </div>
                                <div v-if="buscandoUsuarios" style="text-align: center; padding: 0.5rem; color: #666; font-size: 12px;">
                                    Buscando...
                                </div>
                            </div>
                            <div v-if="article && (article.id || usuariosPendientes.length > 0)" style="margin-top: 1rem;">
                                <p style="font-weight: 600; margin-bottom: 0.5rem; font-size: 13px; color: #666;">
                                    {{ article.id ? 'Usuarios invitados:' : 'Usuarios a invitar:' }}
                                </p>
                                
                                <!-- Mostrar usuarios pendientes si el artículo no tiene ID -->
                                <div v-if="!article.id && usuariosPendientes.length > 0" style="max-height: 150px; overflow-y: auto; margin-bottom: 1rem;">
                                    <div 
                                        v-for="(pendiente, index) in usuariosPendientes" 
                                        :key="'pendiente-' + pendiente.ID + '-' + index"
                                        style="padding: 0.5rem; display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid #f6c9c5; background-color: #fef5f4;">
                                        <img 
                                            :src="pendiente.FOTO" 
                                            @error="$event.target.src = './assets/images/perfil.png'"
                                            style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover;">
                                        <div style="flex: 1; text-align: left;">
                                            <div style="font-weight: 600; font-size: 13px; color: #e6787a;">{{ pendiente.NOMBRE }}</div>
                                            <div style="font-size: 11px; color: #f1928d;">⏳ Pendiente (se enviará al guardar)</div>
                                        </div>
                                        <button 
                                            @click.prevent="eliminarPendiente(index)"
                                            style="padding: 0.25rem 0.5rem; background: transparent; border: 1px solid #e74c3c; color: #e74c3c; border-radius: 0.25rem; font-size: 11px; cursor: pointer; transition: all 0.2s;"
                                            @mouseover="$event.target.style.backgroundColor='#e74c3c'; $event.target.style.color='white'"
                                            @mouseout="$event.target.style.backgroundColor='transparent'; $event.target.style.color='#e74c3c'">
                                            Eliminar
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Mostrar usuarios ya invitados si el artículo tiene ID -->
                                <div v-if="article.id && usuariosInvitados.length > 0" style="max-height: 150px; overflow-y: auto;">
                                    <div 
                                        v-for="invitado in usuariosInvitados" 
                                        :key="'invitado-' + invitado.ID"
                                        style="padding: 0.5rem; display: flex; align-items: center; gap: 0.5rem; border-bottom: 1px solid #f6c9c5;">
                                        <img 
                                            :src="invitado.FOTO" 
                                            @error="$event.target.src = './assets/images/perfil.png'"
                                            style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover;">
                                        <div style="flex: 1; text-align: left;">
                                            <div style="font-weight: 600; font-size: 13px; color: #e6787a;">{{ invitado.NOMBRE }}</div>
                                            <div style="font-size: 11px; color: #b9b9b9;">
                                                <span v-if="invitado.ESTADO == 1" style="color: #f1928d;">✓ Aceptada</span>
                                                <span v-else style="color: #f1928d;">⏳ Pendiente</span>
                                            </div>
                                        </div>
                                        <button 
                                            @click.prevent="cancelarInvitacion(invitado)"
                                            style="padding: 0.25rem 0.5rem; background: transparent; border: 1px solid #e74c3c; color: #e74c3c; border-radius: 0.25rem; font-size: 11px; cursor: pointer; transition: all 0.2s;"
                                            @mouseover="$event.target.style.backgroundColor='#e74c3c'; $event.target.style.color='white'"
                                            @mouseout="$event.target.style.backgroundColor='transparent'; $event.target.style.color='#e74c3c'">
                                            Cancelar
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <small v-if="!article || (!article.id && usuariosPendientes.length === 0)" style="display: block; color: #888; font-size: 12px; margin-top: 0.5rem;">
                                Puedes agregar usuarios ahora. Las invitaciones se enviarán cuando guardes el artículo.
                            </small>
                        </div>
                        <div v-if="privacidad == 2" style="margin-top: 1rem; padding: 1rem; background-color: #fef2f1; border-radius: 0.375rem; border: 1px solid #f1928d;">
                            <p style="font-weight: 600; margin-bottom: 0.5rem; font-size: 14px; color: #e6787a;">Enlace privado</p>
                            <div style="display: flex; gap: 0.5rem; align-items: center;">
                                <input :value="urlOculta" readonly type="text" style="flex: 1; padding: 0.5rem; border: 1px solid #f1928d; border-radius: 0.375rem; font-size: 12px; background-color: #fff; color: #e6787a;">
                                <button @click.prevent="copiarURL" type="button" style="padding: 0.5rem 1rem; background-color: #f1928d; color: #ffffff; border: none; border-radius: 0.375rem; font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap;">
                                    {{ urlCopiada ? '✓ Copiado' : 'Copiar' }}
                                </button>
                            </div>
                            <small style="display: block; margin-top: 0.5rem; color: #e6787a; font-size: 12px;">
                                ⚠️ Cualquier persona con este enlace podrá leer tu blogui. No lo compartas públicamente.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="field" style="border-bottom: .8px solid #363636;" v-if="userChallenges.length > 0 && privacidad == 0">
                    <p>Participar en Challenge: </p>
                    <select name="challenge-selected" id="challenge-selected" v-model="challenge_selected">
                        <option value="">Sin challenge</option>
                        <option
                            v-for="challenge in userChallenges"
                            :key="challenge.ID"
                            :value="challenge.ID">
                            {{ challenge.TITULO }}
                        </option>
                    </select>
                </div>
                <div class="field" style="border-bottom: .8px solid #363636;" v-if="gruposLectura && gruposLectura.length > 0">
                    <p>Publicar en grupo: </p>
                   <template v-if="grupoDesdeUrl && grupoDesdeUrl.nombre_grupo">
                        <input type="text" :value="grupoDesdeUrl.nombre_grupo" disabled>
                    </template>
                    <template v-else>
                        <select name="selectedGrupo" v-model="selectedGrupo">
                            <option value="">Sin grupo</option>
                            <option v-for="grupo in gruposLectura" 
                                    :key="grupo.id_grupo" 
                                    :value="grupo.id_grupo">
                                {{ grupo.nombre_grupo }}
                            </option>
                        </select>
                    </template>
                </div>
                <div class="buttons">
                    <button style="background-color: #ccc;" @click="cancel">Cancelar</button>
                    <button style="background-color:rgb(240, 107, 107); color:#eeeeee;" @click="sentData">Guardar</button>
                </div>
            </form>
        </div>

        <!-- MODAL DE SUGERENCIA -->
        <div class="modal-extra-data" v-if="showSuggestModal" style="z-index: 10000;">
            <form class="modal-form">
                <div class="icons">
                    <p class="logo_blogui">B<span>.</span></p>
                    <svg width="20" height="20" viewBox="0 0 24 24" @click="closeSuggestModal" style="cursor:pointer;">
                        <path d="M6 6L18 18M6 18L18 6" stroke="#363636" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>
                <h3>Sugerir nueva categoría</h3>

                <div class="field">
                    <p>Nombre de la categoría:</p>
                    <div class="content">
                        <input type="text" v-model="suggestedName" placeholder="Ej. Tecnología Verde" />
                    </div>
                </div>

                <div class="field">
                    <p>Motivo de la sugerencia:</p>
                    <div class="content">
                        <textarea v-model="suggestedReason" placeholder="Explica por qué debería añadirse..." style="width:100%;height:80px;border:.8px solid #363636;border-radius:.375rem;padding:.5rem;resize:none;font-family:var(--font-primary);font-size:14px;"></textarea>
                    </div>
                </div>

                <div class="buttons">
                    <button style="background-color:#ccc;" @click.prevent="closeSuggestModal">Cancelar</button>
                    <button style="background-color:rgb(240,107,107);color:#fff;" @click.prevent="sendSuggestion">Enviar</button>
                </div>
            </form>
        </div>
    </div>
</template>



<script>
    let ModalExtraData = Vue.component('modal-extra-data', {
        props: {
            callBack: {
                type: Function,
                default: () => {}
            },
            article: {
                type: Object,
                default: () => ({ })
            }
        },
        data: function() {

            return {
                show: false,
                categories: [],
                color: [],
                color_selected: null,
                is_suitable: false,
                is_IA: false,
                category_selected: null,
                input_category: "",
                buzz: 'buzz',
                suggestions: [],
                tags: "",
                etiquetas: null,
                challenge_selected: "",
                challenge_anterior: "",
                userChallenges: [],
                privacidad: 0,
                urlCopiada: false,
                busquedaUsuarios: '',
                usuariosEncontrados: [],
                usuariosInvitados: [],
                usuariosPendientes: [],
                buscandoUsuarios: false,
                cargandoInvitados: false,
                colorStyles: {
                    2: { background: "#F2EFE6", color: "#000000" },
                    3: { background: "#585656", color: "#FFFFFF" }
                },
                showSuggestModal: false,
                suggestedName: "",
                suggestedReason: "",
                bloguiUser: null,
                localArticle: {},
                gruposLectura: [],         
                gruposLecturaLoading: false,
                gruposLecturaLoaded: false,
                gruposLecturaError: '',
                selectedGrupo: "",
                grupoDesdeUrl: {},
                allChallengesTags: {}
            }
        },
        template: '#modal-extra-data',
        computed: {
            selectStyle() {
                return this.colorStyles[this.color_selected] || {};
            },
            urlOculta() {
                const article = this.localArticle.id ? this.localArticle : this.article;
                if (!article || !article.id) {
                    return 'Se generará después de publicar...';
                }
                const baseUrl = window.location.origin;
                const token = article.url_token || 'token-pendiente';
                return `${baseUrl}/articulo?id=${article.id}&token=${token}`;
            },
            currentArticle() {
                if (this.localArticle && (this.localArticle.id || Object.keys(this.localArticle).length > 0)) {
                    return this.localArticle;
                }
                return this.article || {};
            }
        },
        mounted() {
            const params = new URLSearchParams(window.location.search);
            const idGrupo = params.get("id_grupo");
            if (idGrupo) {
                this.grupoDesdeUrl = { ID: Number(idGrupo), nombre_grupo: "Cargando..." };
            }
            this.cargarGruposLectura();
            this.getColors()
            this.getCategories()
            this.loadAllChallengesTags()
            this.loadUserChallenges()
            this.getUser()
            this.$root.$on('showExtraDataModal', (extra) => {
                this.extraData = extra
                this.localArticle = Object.assign({}, extra.article || {})
                
                // Verificar challenge desde múltiples fuentes
                let challengeId = sessionStorage.getItem('pending_challenge_id');
                if (!challengeId) {
                    // Si no está en sessionStorage, verificar la URL directamente
                    const urlParams = new URLSearchParams(window.location.search);
                    challengeId = urlParams.get('challenge_id');
                    if (challengeId) {
                        sessionStorage.setItem('pending_challenge_id', challengeId);
                        console.log('✅ Challenge recuperado de URL:', challengeId);
                    }
                }
                
                // Si encontramos un challenge y el artículo no lo tiene, agregarlo
                if (challengeId && (!this.localArticle.challenge_selected && !this.localArticle.id_challenge)) {
                    this.localArticle.challenge_selected = challengeId;
                    this.localArticle.id_challenge = parseInt(challengeId);
                    console.log('✅ Challenge agregado al artículo local:', challengeId);
                }
                
                console.log('📥 Artículo recibido en modal:', {
                    challenge_selected: this.localArticle.challenge_selected,
                    id_challenge: this.localArticle.id_challenge,
                    pending_challenge: sessionStorage.getItem('pending_challenge_id'),
                    url_challenge: new URLSearchParams(window.location.search).get('challenge_id')
                });
                this.changeShow(true)
            })
            this.$root.$on('cancelExtraDataModal', () => this.changeShow(false))
            this.$root.$on('chargeArticle', this.loadArticle)

            this.$root.$on('invitacionesEnviadas', () => {
                this.usuariosPendientes = [];
                if (this.privacidad == 1 && this.article && this.article.id) {
                    this.cargarInvitados();
                }
            })
        },
        watch: {
            category_selected(newValue, oldValue) {
            },
            color_selected(newValue, oldValue) {
            },
            challenge_selected(newValue, oldValue) {
                this.actualizarTagsChallenge(newValue, oldValue);
            },
            privacidad(newValue, oldValue) {
                if (this.article && this.article.id) {
                    if (newValue == 1) {
                        this.cargarInvitados();
                    }
                    
                    if (oldValue !== undefined && oldValue !== newValue) {
                        console.log('💾 Guardando privacidad automáticamente');
                        this.guardarPrivacidadAutomatica(newValue);
                    } else {
                        console.log('⚠️ No se guarda porque:', {
                            oldValueUndefined: oldValue === undefined,
                            valoresIguales: oldValue === newValue
                        });
                    }
                } else {
                    console.log('❌ No se puede guardar:', {
                        articleExists: !!this.article,
                        hasId: !!(this.article?.id)
                    });
                }
                
                if (newValue != 0) {
                    this.removeChallengeSelection();
                }
            },
            'article.tags': function(newTags) {
                if (this.etiquetas) {
                    this.etiquetas.removeAllTags();
                    let tagsArray = [];
                    if (typeof newTags === 'string') {
                        tagsArray = newTags.split(',').filter(tag => tag.trim() !== '');
                    } else if (Array.isArray(newTags)) {
                        tagsArray = newTags.map(tag => typeof tag === 'string' ? tag : tag.value);
                    }
                    
                    if (this.challenge_selected && this.challenge_selected !== "") {
                        const challengeActual = this.userChallenges.find(c => String(c.ID) === String(this.challenge_selected));
                        if (challengeActual && challengeActual.TAG) {
                            const tagChallengeOriginal = challengeActual.TAG.replace('#', '').trim();
                            const tagChallenge = tagChallengeOriginal.toLowerCase();
                            tagsArray = tagsArray.map(tag => {
                                const tagLimpio = tag.trim().toLowerCase();
                                if (tagLimpio === tagChallenge) {
                                    return tagChallengeOriginal;
                                }
                                return tag;
                            });
                            if (!tagsArray.some(tag => tag.trim().toLowerCase() === tagChallenge)) {
                                tagsArray.push(tagChallengeOriginal);
                            }
                        }
                    }
                    
                    this.etiquetas.addTags(tagsArray);
                    
                    if (this.challenge_selected && this.challenge_selected !== "") {
                        setTimeout(() => {
                            this.marcarTagChallengeComoReadonly();
                        }, 100);
                    }
                }
            },
            selectedGrupo(newVal) {
                const id = Number(newVal) || null;
                window.ID_GRUPO_ACTUAL = id;
                if (this.articulo) {
                    this.articulo.id_grupo = id;
                }
            }
        },
        methods: {
            async getUser() {
                try {
                    // Intentar obtener el usuario del appNav global si existe
                    if (window.appNav && window.appNav.bloguiUser) {
                        this.bloguiUser = window.appNav.bloguiUser;
                        console.log('Usuario obtenido de appNav:', this.bloguiUser);
                        return;
                    }
                    
                    // Si no está en appNav, intentar obtenerlo directamente
                    if (typeof window.BLOGUI_USER_EMAIL !== 'undefined' && window.BLOGUI_USER_EMAIL) {
                        let response = await axios.get(`${global_apiserver}/public/blogui/usuario/?EMAIL=${window.BLOGUI_USER_EMAIL}`);
                        if (response.data.response === "success") {
                            this.bloguiUser = response.data.data;
                            console.log('Usuario obtenido por email:', this.bloguiUser);
                        } else {
                            console.warn('No se pudo obtener el usuario');
                            this.bloguiUser = null;
                        }
                    } else {
                        console.warn('BLOGUI_USER_EMAIL no está definido');
                        this.bloguiUser = null;
                    }
                } catch (error) {
                    console.error('Error al obtener usuario:', error);
                    this.bloguiUser = null;
                }
            },

            changeShow(status) {
                this.show = status
                if (status) {
                    this.changeBuzz()
                    this.loadArticle()
                    if (this.privacidad == 1 && this.article && this.article.id) {
                        this.cargarInvitados();
                    }
                    this.$nextTick(() => {
                        let tag_control = document.querySelector('#etiquetas-modal');
                        if (tag_control) {
                            if (this.etiquetas) {
                                this.etiquetas.destroy();
                            }
                            
                            const self = this;
                            
                            this.etiquetas = new Tagify(tag_control, {
                                delimiters: /,|\s/,
                                pattern: /^[a-zA-Z0-9\u00C0-\u00FF .]+$/,
                                duplicates: false,
                                editTags: false,
                                maxTags: Infinity,
                                dropdown: {
                                    enabled: 0
                                },
                                mixTagsAllowedAfter: /,|\s/,
                                backspace: 'edit',
                                skipInvalid: true,
                                transformTag: function(tagData) {
                                    tagData.class = '';
                                },
                                hooks: {
                                    beforePaste: function(pastedText, tagify) {
                                        return pastedText;
                                    },
                                    beforeAdd: function(tagData) {
                                        if(!self.allChallengesTags || Object.keys(self.allChallengesTags).length === 0) {
                                            return tagData;
                                        }
                                        
                                        const tagValue = tagData.value ? tagData.value.toLowerCase().trim() : '';
                                        if(!tagValue) {
                                            return tagData;
                                        }
                                        
                                        const challengeInfo = self.allChallengesTags[tagValue];
                                        
                                        if (challengeInfo) {
                                            const esChallengeSeleccionado = self.challenge_selected && String(self.challenge_selected) === String(challengeInfo.ID);
                                            
                                            if (!esChallengeSeleccionado) {
                                                setTimeout(() => {
                                                    Swal.fire({
                                                        icon: 'warning',
                                                        title: 'Etiqueta de challenge',
                                                        text: `Selecciona el challenge en "Participar en Challenge" para usar esta etiqueta.`,
                                                        toast: true,
                                                        position: 'top-end',
                                                        showConfirmButton: false,
                                                        timer: 4000
                                                    });
                                                }, 0);
                                                return false;
                                            }
                                        }
                                        
                                        return tagData;
                                    }
                                },
                                    templates: {
                                    tag: function(tagData) {
                                        const readonly = tagData.readonly ? 'tagify__tag--readonly' : '';
                                        const removeBtn = tagData.readonly ? '' : '<x title="Eliminar" class="tagify__tag__removeBtn" role="button" aria-label="remove tag" tabindex="0"></x>';
                                        const readonlyStyle = tagData.readonly ? 'style="background-color: #F1928D !important; color: #ffffff !important; border-color: #F1928D !important;"' : '';
                                        return `
                                            <tag title="${tagData.value}"
                                                contenteditable='false'
                                                spellcheck='false'
                                                class='tagify__tag ${tagData.class ? tagData.class : ""} ${readonly}'
                                                ${readonlyStyle}
                                                ${this.getAttributes(tagData)}
                                                data-value="${tagData.value}">
                                                <div>
                                                    <div class='tagify__tag__avatar-wrap'>
                                                        <img onerror="this.style.visibility='hidden'" src="${tagData.avatar}">
                                                    </div>
                                                    <div class='tagify__tag-text'>#${tagData.value}</div>
                                                </div>
                                                ${removeBtn}
                                            </tag>
                                        `
                                    },
                                    dropdownItem: function(tagData) {
                                        return `
                                            <div class='tagify__dropdown__item ${tagData.class ? tagData.class : ""}'
                                                tabindex="0"
                                                role="option">
                                                <span>#${tagData.value}</span>
                                            </div>
                                        `
                                    }
                                }
                            });

                            const tagifyInstance = this.etiquetas;
                            
                            tag_control.addEventListener('mousedown', function(e) {
                                const tag = e.target.closest('.tagify__tag');
                                if (tag) {
                                    if (tag.hasAttribute('readonly')) {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        return false;
                                    }
                                    
                                    const removeBtn = tag.querySelector('.tagify__tag__removeBtn');
                                    const clickedOnRemoveBtn = removeBtn && (e.target === removeBtn || removeBtn.contains(e.target) || e.target.closest('.tagify__tag__removeBtn'));
                                    
                                    if (clickedOnRemoveBtn) {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        e.stopImmediatePropagation();
                                        
                                        setTimeout(() => {
                                            const tagValue = tag.getAttribute('data-value') || tag.textContent.replace('#', '').trim();
                                            if (tagValue) {
                                                try {
                                                    tagifyInstance.removeTag(tagValue);
                                                } catch(err) {
                                                    const allTags = tagifyInstance.value || [];
                                                    const tagToRemove = allTags.find(t => {
                                                        const tagVal = typeof t === 'string' ? t : t.value;
                                                        return tagVal && tagVal.toLowerCase().trim() === tagValue.toLowerCase().trim();
                                                    });
                                                    if (tagToRemove) {
                                                        const valToRemove = typeof tagToRemove === 'string' ? tagToRemove : tagToRemove.value;
                                                        tagifyInstance.removeTag(valToRemove);
                                                    }
                                                }
                                            }
                                        }, 10);
                                        return false;
                                    }
                                    
                                    e.preventDefault();
                                    e.stopPropagation();
                                    return false;
                                }
                            }, true);
                            
                            tag_control.addEventListener('click', function(e) {
                                const tag = e.target.closest('.tagify__tag');
                                if (tag) {
                                    e.stopPropagation();
                                    e.preventDefault();
                                    const input = tag_control.querySelector('.tagify__input');
                                    if (input) {
                                        input.blur();
                                    }
                                    return false;
                                }
                            }, true);
                            
                            this.etiquetas.on('add', function(e) {
                                const tagValue = e.detail.data.value.toLowerCase().trim();
                                
                                if(!self.allChallengesTags || Object.keys(self.allChallengesTags).length === 0) {
                                    return;
                                }
                                
                                const challengeInfo = self.allChallengesTags[tagValue];
                                
                                if (challengeInfo) {
                                    const esChallengeSeleccionado = self.challenge_selected && String(self.challenge_selected) === String(challengeInfo.ID);
                                    
                                    if (!esChallengeSeleccionado) {
                                        e.preventDefault && e.preventDefault();
                                        setTimeout(() => {
                                            try {
                                                tagifyInstance.removeTag(tagValue);
                                            } catch(err) {
                                                const tagsFiltrados = tagifyInstance.value.filter(t => t.value.toLowerCase().trim() !== tagValue);
                                                tagifyInstance.removeAllTags();
                                                if(tagsFiltrados.length > 0) {
                                                    tagifyInstance.addTags(tagsFiltrados.map(t => t.value));
                                                }
                                            }
                                            Swal.fire({
                                                icon: 'warning',
                                                title: 'Etiqueta de challenge',
                                                text: `Selecciona el challenge en "Participar en Challenge" para usar esta etiqueta.`,
                                                toast: true,
                                                position: 'top-end',
                                                showConfirmButton: false,
                                                timer: 4000
                                            });
                                        }, 0);
                                        return false;
                                    }
                                    
                                    if (esChallengeSeleccionado) {
                                        setTimeout(() => {
                                            const tagOriginal = challengeInfo.TAG ? challengeInfo.TAG.replace('#', '').trim() : tagValue;
                                            const tagElm = tagifyInstance.getTagElmByValue ? tagifyInstance.getTagElmByValue(tagOriginal) : document.querySelector(`tag[data-value="${tagOriginal}"]`);
                                            if(!tagElm) {
                                                const allTags = tagifyInstance.value || [];
                                                const tagEncontrado = allTags.find(t => t.value.toLowerCase().trim() === tagValue);
                                                if(tagEncontrado) {
                                                    const tagElmAlt = tagifyInstance.getTagElmByValue ? tagifyInstance.getTagElmByValue(tagEncontrado.value) : document.querySelector(`tag[data-value="${tagEncontrado.value}"]`);
                                                    if(tagElmAlt) {
                                                        tagElmAlt.setAttribute('readonly', 'true');
                                                        tagElmAlt.classList.add('tagify__tag--readonly');
                                                        const removeBtn = tagElmAlt.querySelector('.tagify__tag__removeBtn');
                                                        if(removeBtn) {
                                                            removeBtn.style.display = 'none';
                                                        }
                                                    }
                                                }
                                            } else {
                                                tagElm.setAttribute('readonly', 'true');
                                                tagElm.classList.add('tagify__tag--readonly');
                                                const removeBtn = tagElm.querySelector('.tagify__tag__removeBtn');
                                                if(removeBtn) {
                                                    removeBtn.style.display = 'none';
                                                }
                                            }
                                        }, 50);
                                    }
                                }
                            });
                            
                            this.etiquetas.on('click', function(e) {
                                const tagValue = e.detail.data ? e.detail.data.value.toLowerCase().trim() : '';
                                if(!tagValue) return;
                                
                                if (self.challenge_selected && self.challenge_selected !== "") {
                                    const challengeActual = self.userChallenges.find(c => String(c.ID) === String(self.challenge_selected));
                                    if (challengeActual && challengeActual.TAG) {
                                        const tagChallenge = challengeActual.TAG.replace('#', '').toLowerCase().trim();
                                        if (tagValue === tagChallenge) {
                                            Swal.fire({
                                                icon: 'info',
                                                title: 'Etiqueta protegida',
                                                text: 'No puedes eliminar esta etiqueta porque estás participando en el challenge.',
                                                toast: true,
                                                position: 'top-end',
                                                showConfirmButton: false,
                                                timer: 3000
                                            });
                                        }
                                    }
                                }
                            });
                            
                            this.etiquetas.on('remove', function(e) {
                                const tagValue = e.detail.data.value.toLowerCase().trim();
                                
                                if (self.challenge_selected && self.challenge_selected !== "") {
                                    const challengeActual = self.userChallenges.find(c => String(c.ID) === String(self.challenge_selected));
                                    if (challengeActual && challengeActual.TAG) {
                                        const tagChallengeOriginal = challengeActual.TAG.replace('#', '').trim();
                                        const tagChallenge = tagChallengeOriginal.toLowerCase();
                                        if (tagValue === tagChallenge) {
                                            tagifyInstance.addTags([{
                                                value: tagChallengeOriginal,
                                                readonly: true
                                            }]);
                                            Swal.fire({
                                                icon: 'info',
                                                title: 'Etiqueta protegida',
                                                text: 'No puedes eliminar esta etiqueta porque estás participando en el challenge.',
                                                toast: true,
                                                position: 'top-end',
                                                showConfirmButton: false,
                                                timer: 3000
                                            });
                                            return false;
                                        }
                                    }
                                }
                            });

                            this.etiquetas.on('invalid', function(e) {
                                const reason = e.detail?.data?.__isValid;

                                let mensaje = '';
                                let titulo = '';
                                let icono = 'error';

                                if (reason === 'already exists') {
                                    titulo = 'Etiqueta duplicada';
                                    mensaje = 'Esta etiqueta ya fue agregada.';
                                    icono = 'warning';
                                } else if (reason === 'pattern mismatch') {
                                    titulo = 'Etiqueta inválida';
                                    mensaje = 'Solo se permiten letras, números, espacios y puntos (.)';
                                } else {
                                    titulo = 'Error desconocido';
                                    mensaje = 'No se pudo agregar la etiqueta.';
                                }

                                Swal.fire({
                                    icon: icono,
                                    title: titulo,
                                    text: mensaje,
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 3000
                                });
                            });
                            if (this.article.tags) {
                                let tagsArray = [];
                                if (typeof this.article.tags === 'string') {
                                    tagsArray = this.article.tags.split(',').filter(tag => tag.trim() !== '');
                                } else if (Array.isArray(this.article.tags)) {
                                    tagsArray = this.article.tags.map(tag => typeof tag === 'string' ? tag : tag.value);
                                }
                                this.etiquetas.removeAllTags();
                                this.etiquetas.addTags(tagsArray);
                            }
                            
                            // Después de inicializar Tagify y cargar tags, agregar el tag del challenge si existe
                            if (this.challenge_selected && this.challenge_selected !== "") {
                                setTimeout(() => {
                                    this.actualizarTagsChallenge(this.challenge_selected, "");
                                }, 100);
                            } else if (this.article.tags) {
                                setTimeout(() => {
                                    this.marcarTagChallengeComoReadonly();
                                }, 100);
                            }
                        }
                    });
                }
            },
            /* Extraer todos los colores
            async getColors() {
                    this.color = (await axios.get(`${global_apiserver}/public/blogui/color`)).data.data
                    if (this.color_selected === null) {
                        this.color_selected = this.color[0].ID
                    }
                    // return categories.data
                }*/
            async getColors() {
                try {
                    const response = await axios.get(`${global_apiserver}/public/blogui/color`);
                    this.color = response.data.data.slice(1); // Omite el primer color
                    console.log('Colores disponibles:', this.color); // Ver los colores

                    if (this.color_selected === null && this.color.length > 0) {
                        this.color_selected = this.color[0].ID;
                    }
                } catch (error) {
                    console.error('Error al obtener los colores:', error);
                }
            },
            async getCategories() {
                this.categories = (await axios.get(`${global_apiserver}/public/blogui/categorias/getAll`)).data.data
                if (this.categories.length > 0) {
                    if (this.category_selected === null || this.category_selected === undefined || this.category_selected === '') {
                        this.category_selected = this.categories[0].ID
                    }
                }
                // return categories.data
            },
            async sentData(e) {
                e.preventDefault()

                let category = this.getCategory()

                // Si no se encuentra en nuestra lista se manda una peticion a getByName donde si no existe se crea
                category = category === null ? await this.upCategory() : category

                // Obtener las etiquetas del Tagify
                let tags = "";
                if (this.etiquetas && this.etiquetas.value) {
                    tags = this.etiquetas.value.map(tag => tag.value).join(',');
                }

                this.callBack({
                    is_IA: this.is_IA,
                    is_suitable: this.is_suitable,
                    category_selected: category,
                    color_selected: this.color_selected,
                    tags: tags,
                    challenge_selected: this.challenge_selected,
                    privacidad: parseInt(this.privacidad),
                    extraData: this.extraData,
                })
            },
            cancel(e) {
                e.preventDefault()
                this.changeShow(false)
                this.clean()
            },
            async loadArticle() {
                // Usar localArticle si tiene contenido, sino usar article prop (solo lectura)
                let article = {};
                if (this.localArticle && (this.localArticle.id || Object.keys(this.localArticle).length > 0)) {
                    article = this.localArticle;
                } else if (this.article && Object.keys(this.article).length > 0) {
                    article = this.article;
                }
                this.is_suitable = article.is_suitable === "1" || article.is_suitable === 1;
                this.is_IA = article.is_IA === "1" || article.is_IA === 1;
                this.category_selected = article.id_categoria;
                if ((this.category_selected === null || this.category_selected === undefined || this.category_selected === '') && this.categories.length > 0) {
                    this.category_selected = this.categories[0].ID;
                }
                this.color_selected = article.id_color;
                
                // Asegurar que los challenges estén cargados antes de verificar el pendiente
                if (this.userChallenges.length === 0) {
                    await this.loadUserChallenges();
                }
                
                // Verificar si hay un challenge pendiente antes de cargar el del artículo
                const pendingChallengeId = sessionStorage.getItem('pending_challenge_id');
                const articleChallengeId = article.id_challenge || article.challenge_selected;
                
                console.log('🔍 Verificando challenge:', {
                    articleChallengeId,
                    pendingChallengeId,
                    article: {
                        id_challenge: article.id_challenge,
                        challenge_selected: article.challenge_selected
                    },
                    userChallengesCount: this.userChallenges.length
                });
                
                // Prioridad: 1) challenge del artículo si existe, 2) pendingChallengeId si existe
                if (articleChallengeId && (articleChallengeId !== null && articleChallengeId !== '')) {
                    // El artículo ya tiene un challenge, usarlo
                    this.challenge_selected = String(articleChallengeId);
                    this.challenge_anterior = String(articleChallengeId);
                    if (pendingChallengeId) {
                        sessionStorage.removeItem('pending_challenge_id');
                    }
                } else if (pendingChallengeId && this.userChallenges.length > 0) {
                    // No hay challenge en el artículo, verificar si hay uno pendiente
                    const challengeExists = this.userChallenges.some(c => String(c.ID) === String(pendingChallengeId));
                    if (challengeExists) {
                        this.challenge_selected = String(pendingChallengeId);
                        this.challenge_anterior = String(pendingChallengeId);
                        if (!this.localArticle.id) {
                            this.localArticle.id_challenge = parseInt(pendingChallengeId);
                            this.localArticle.challenge_selected = String(pendingChallengeId);
                        }
                        sessionStorage.removeItem('pending_challenge_id');
                    } else {
                        // Challenge pendiente no existe en la lista
                        this.challenge_selected = "";
                        this.challenge_anterior = "";
                        sessionStorage.removeItem('pending_challenge_id');
                    }
                } else {
                    // No hay challenge ni pendiente ni en el artículo
                    this.challenge_selected = "";
                    this.challenge_anterior = "";
                }
                this.privacidad = parseInt(article.privacidad) || 0;
                
                if (this.article.tags && this.etiquetas) {
                    this.etiquetas.removeAllTags();
                    let tagsArray = [];
                    if (typeof this.article.tags === 'string') {
                        tagsArray = this.article.tags.split(',').filter(tag => tag.trim() !== '');
                    } else if (Array.isArray(this.article.tags)) {
                        tagsArray = this.article.tags.map(tag => typeof tag === 'string' ? tag : tag.value);
                    }
                    
                    if (this.challenge_selected && this.challenge_selected !== "") {
                        const challengeActual = this.userChallenges.find(c => String(c.ID) === String(this.challenge_selected));
                        if (challengeActual && challengeActual.TAG) {
                            const tagChallengeOriginal = challengeActual.TAG.replace('#', '').trim();
                            const tagChallenge = tagChallengeOriginal.toLowerCase();
                            tagsArray = tagsArray.map(tag => {
                                const tagLimpio = tag.trim().toLowerCase();
                                if (tagLimpio === tagChallenge) {
                                    return tagChallengeOriginal;
                                }
                                return tag;
                            });
                            if (!tagsArray.some(tag => tag.trim().toLowerCase() === tagChallenge)) {
                                tagsArray.push(tagChallengeOriginal);
                            }
                        }
                    }
                    
                    this.etiquetas.addTags(tagsArray);
                    
                    if (this.challenge_selected && this.challenge_selected !== "") {
                        setTimeout(() => {
                            this.marcarTagChallengeComoReadonly();
                        }, 100);
                    }
                }
            },
            changeBuzz() {
                this.buzz = 'buzz'
                setTimeout(() => {
                    this.buzz = ''
                }, 400);
            },
            removeChallengeSelection() {
                const anterior = this.challenge_selected;
                if (!anterior) {
                    return;
                }
                this.actualizarTagsChallenge("", anterior);
                this.challenge_selected = "";
                this.challenge_anterior = "";
                if (!this.localArticle.id && this.localArticle) {
                    this.localArticle.id_challenge = null;
                }
            },
            resetCategory() {
                this.category_selected = this.categories[0].ID
            },
            resetColor() {
                this.color_selected = this.color[0].ID
            },
            inputSuggestions({
                text
            }) {
                const regex = new RegExp(text, "i");
                this.suggestions = this.categories.filter((value, index) => value.NOMBRE.match(regex) && text !== '')
            },
            handleInput(event) {
                let text = event.target.value
                this.inputSuggestions({
                    text
                })
            },
            onSuggestionClick({
                ID,
                NOMBRE,
                ...extra
            }) {
                this.input_category = NOMBRE
                this.suggestions = []
            },
            getCategory() {
                return this.category_selected === 'otro' ?
                    this.categories.reduce((prev, curr) => this.input_category === curr.NOMBRE ? curr.ID : prev, null) :
                    this.category_selected
            },
            async upCategory() {
                const {
                    data
                } = await axios.put(`${global_apiserver}/public/blogui/categorias/getByName`, {
                    nombre: this.input_category
                })
                return data.data.ID
            },
            clean() {
                this.suggestions = []
                this.challenge_selected = ""
                this.challenge_anterior = ""
                this.usuariosPendientes = [];
                if (this.etiquetas) {
                    this.etiquetas.removeAllTags();
                    this.etiquetas.destroy();
                    this.etiquetas = null;
                }
                this.urlCopiada = false;
                this.busquedaUsuarios = '';
                this.usuariosEncontrados = [];
                this.usuariosInvitados = [];
            },
            getOptionStyle(id) {
                return this.colorStyles[id] || {};
            },
            async loadAllChallengesTags() {
                try {
                    const challenges_response = await axios.get(`${global_apiserver}/public/blogui/challenges/`);
                    if (challenges_response.data.response === "success" && challenges_response.data.data) {
                        const challenges = challenges_response.data.data;
                        this.allChallengesTags = {};
                        challenges.forEach(challenge => {
                            if (challenge.TAG) {
                                const tagLimpio = challenge.TAG.replace('#', '').toLowerCase().trim();
                                this.allChallengesTags[tagLimpio] = {
                                    ID: challenge.ID,
                                    TITULO: challenge.TITULO,
                                    TAG: challenge.TAG
                                };
                            }
                        });
                    }
                } catch (error) {
                    console.error('Error al cargar tags de challenges:', error);
                }
            },
            async loadUserChallenges() {
                try {
                    const id_usuario = this.getUsuario();
                    if (id_usuario) {
                        const response = await axios.get(`${global_apiserver}/public/blogui/challenges_inscripciones_usuario/?id_usuario=${id_usuario}&tipo_escritura=1`);
                        if (response.data.response === "success") {
                            this.userChallenges = response.data.data.challenges || [];
                        }
                    }
                } catch (error) {
                    console.error('Error al cargar challenges del usuario:', error);
                }
            },
            getUsuario() {
                if (window.BLOGUI_USER_ID) {
                    return window.BLOGUI_USER_ID;
                }
                if (localStorage.getItem('blogui_user_id')) {
                    return localStorage.getItem('blogui_user_id');
                }
                return null;
            },
            actualizarTagsChallenge(nuevoChallenge, anteriorChallenge) {
                if(!this.etiquetas) return;
                
                let tagAnterior = null;
                if(this.challenge_anterior && this.challenge_anterior !== "") {
                    const challengeAnterior = this.userChallenges.find(c => String(c.ID) === String(this.challenge_anterior));
                    if(challengeAnterior && challengeAnterior.TAG) {
                        tagAnterior = challengeAnterior.TAG.replace('#', '').toLowerCase().trim();
                    }
                }
                
                const nuevoChallengeStr = nuevoChallenge ? String(nuevoChallenge) : "";
                const anteriorChallengeStr = this.challenge_anterior ? String(this.challenge_anterior) : "";
                
                if(tagAnterior && (nuevoChallengeStr !== anteriorChallengeStr || nuevoChallengeStr === "")) {
                    const tagsActuales = this.etiquetas.value.map(tag => tag.value.toLowerCase().trim());
                    const tagExiste = tagsActuales.includes(tagAnterior);
                    if(tagExiste) {
                        try {
                            const allTags = [...this.etiquetas.value] || [];
                            const tagToRemove = allTags.find(t => t.value.toLowerCase().trim() === tagAnterior);
                            if(tagToRemove) {
                                const valorExacto = tagToRemove.value;
                                this.etiquetas.removeTag(valorExacto);
                                
                                setTimeout(() => {
                                    const tagsDespues = this.etiquetas.value.map(tag => tag.value.toLowerCase().trim());
                                    const sigueExistiendo = tagsDespues.includes(tagAnterior);
                                    
                                    if(sigueExistiendo) {
                                        const tagToRemoveAgain = this.etiquetas.value.find(t => t.value.toLowerCase().trim() === tagAnterior);
                                        if(tagToRemoveAgain) {
                                            this.etiquetas.removeTag(tagToRemoveAgain.value);
                                            
                                            setTimeout(() => {
                                                const tagsFinal = this.etiquetas.value.map(tag => tag.value.toLowerCase().trim());
                                                const aunExiste = tagsFinal.includes(tagAnterior);
                                                
                                                if(aunExiste) {
                                                    const tagsFiltrados = this.etiquetas.value.filter(t => t.value.toLowerCase().trim() !== tagAnterior);
                                                    this.etiquetas.removeAllTags();
                                                    if(tagsFiltrados.length > 0) {
                                                        this.etiquetas.addTags(tagsFiltrados.map(t => t.value));
                                                    }
                                                }
                                            }, 100);
                                        }
                                    }
                                }, 100);
                            } else {
                                this.etiquetas.removeTag(tagAnterior);
                            }
                        } catch(e) {
                            console.error('Error al eliminar tag:', e);
                        }
                    }
                }
                
                if(nuevoChallenge && nuevoChallenge !== "") {
                    const challengeNuevo = this.userChallenges.find(c => String(c.ID) === String(nuevoChallenge));
                    if(challengeNuevo && challengeNuevo.TAG) {
                        const tagNuevoOriginal = challengeNuevo.TAG.replace('#', '').trim();
                        const tagNuevo = tagNuevoOriginal.toLowerCase();
                        const tagsActualizados = this.etiquetas.value.map(tag => tag.value.toLowerCase().trim());
                        if(!tagsActualizados.includes(tagNuevo)) {
                            this.etiquetas.addTags([{
                                value: tagNuevoOriginal,
                                readonly: true
                            }]);
                        }
                        setTimeout(() => {
                            const tagElm = this.etiquetas.getTagElmByValue ? this.etiquetas.getTagElmByValue(tagNuevoOriginal) : document.querySelector(`tag[data-value="${tagNuevoOriginal}"]`);
                            if(tagElm) {
                                tagElm.setAttribute('readonly', 'true');
                                tagElm.classList.add('tagify__tag--readonly');
                                const removeBtn = tagElm.querySelector('.tagify__tag__removeBtn');
                                if(removeBtn) {
                                    removeBtn.style.display = 'none';
                                }
                            }
                        }, 50);
                    }
                }
                
                this.challenge_anterior = nuevoChallenge;
            },
            marcarTagChallengeComoReadonly() {
                if(!this.etiquetas || !this.challenge_selected || this.challenge_selected === "") return;
                
                const challengeActual = this.userChallenges.find(c => String(c.ID) === String(this.challenge_selected));
                if(challengeActual && challengeActual.TAG) {
                    const tagChallengeOriginal = challengeActual.TAG.replace('#', '').trim();
                    const tagChallenge = tagChallengeOriginal.toLowerCase();
                    setTimeout(() => {
                        const tagElm = this.etiquetas.getTagElmByValue ? this.etiquetas.getTagElmByValue(tagChallengeOriginal) : document.querySelector(`tag[data-value="${tagChallengeOriginal}"]`);
                        if(!tagElm) {
                            const allTags = this.etiquetas.value || [];
                            const tagEncontrado = allTags.find(t => t.value.toLowerCase().trim() === tagChallenge);
                            if(tagEncontrado) {
                                const tagElmAlt = this.etiquetas.getTagElmByValue ? this.etiquetas.getTagElmByValue(tagEncontrado.value) : document.querySelector(`tag[data-value="${tagEncontrado.value}"]`);
                                if(tagElmAlt) {
                                    tagElmAlt.setAttribute('readonly', 'true');
                                    tagElmAlt.classList.add('tagify__tag--readonly');
                                    const removeBtn = tagElmAlt.querySelector('.tagify__tag__removeBtn');
                                    if(removeBtn) {
                                        removeBtn.style.display = 'none';
                                    }
                                }
                            }
                        } else {
                            tagElm.setAttribute('readonly', 'true');
                            tagElm.classList.add('tagify__tag--readonly');
                            const removeBtn = tagElm.querySelector('.tagify__tag__removeBtn');
                            if(removeBtn) {
                                removeBtn.style.display = 'none';
                            }
                        }
                    }, 50);
                }
            },
            async suggestCategory() {
                // Asegurar que tenemos el usuario actualizado antes de abrir el modal
                if (!this.bloguiUser) {
                    await this.getUser();
                }
                this.showSuggestModal = true;
            },
            closeSuggestModal() {
                this.showSuggestModal = false;
                this.suggestedName = "";
                this.suggestedReason = "";
                this.suggestedUser = "";
            },
            async sendSuggestion() {
                // Validar que los campos no estén vacíos
                if (!this.suggestedName.trim() || !this.suggestedReason.trim()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos incompletos',
                        text: 'Por favor completa todos los campos',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    return;
                }
                const userId = this.bloguiUser?.ID;
                
                // Validar que el usuario esté logueado
                if (!userId) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Usuario no identificado',
                        text: 'Debes iniciar sesión para enviar sugerencias',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    return;
                }

                try {
                    let idArticulo = null;
    
                    if (window.appArticulo && window.appArticulo.articulo && window.appArticulo.articulo.id) {
                        idArticulo = window.appArticulo.articulo.id;
                    }
                    else if (window.appCrearArticulo && window.appCrearArticulo.articulo && window.appCrearArticulo.articulo.id) {
                        idArticulo = window.appCrearArticulo.articulo.id;
                    }
                    else if (sessionStorage.getItem('ID_ARTICULO_RECIENTE')) {
                        idArticulo = sessionStorage.getItem('ID_ARTICULO_RECIENTE');
                    }
                    else {
                        const urlParams = new URLSearchParams(window.location.search);
                        const idFromUrl = urlParams.get('id');
                        if (idFromUrl) {
                            idArticulo = idFromUrl;
                        }
                    }
                    
                    // Llamada al endpoint
                    const response = await axios.post(
                        `${global_apiserver}/public/blogui/insert_sugerencia_categoria/`,
                        {
                            NOMBRE: this.suggestedName.trim(),
                            MOTIVO: this.suggestedReason.trim(),
                            ID_USUARIO: userId,
                            ID_ARTICULO: idArticulo,
                            ACTUALIZAR_ARTICULO: 1
                        }
                    );


                    // Verificar la respuesta del servidor
                    if (response.data.response === 'success') {
                        sessionStorage.removeItem('ID_ARTICULO_RECIENTE');
                        Swal.fire({
                            icon: 'success',
                            title: '¡Sugerencia enviada!',
                            text: 'Tu sugerencia será revisada pronto',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        this.closeSuggestModal();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: response.data.title || 'Error',
                            html: response.data.message || 'No se pudo enviar la sugerencia',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 5000
                        });
                    }
                } catch (error) {
                    console.error('Error al enviar sugerencia:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'No se pudo conectar con el servidor. Intenta de nuevo.',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            },
            async copiarURL() {
                try {
                    await navigator.clipboard.writeText(this.urlOculta);
                    this.urlCopiada = true;
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Enlace copiado',
                        text: 'El enlace ha sido copiado al portapapeles',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    
                    setTimeout(() => {
                        this.urlCopiada = false;
                    }, 2000);
                } catch (err) {
                    const input = document.createElement('input');
                    input.value = this.urlOculta;
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    document.body.removeChild(input);
                    
                    this.urlCopiada = true;
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Enlace copiado',
                        text: 'El enlace ha sido copiado al portapapeles',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    
                    setTimeout(() => {
                        this.urlCopiada = false;
                    }, 2000);
                }
            },
            async buscarUsuarios() {
                if (this.busquedaUsuarios.length < 2) {
                    this.usuariosEncontrados = [];
                    return;
                }
                
                this.buscandoUsuarios = true;
                try {
                    const id_articulo = this.article && this.article.id ? this.article.id : null;
                    let url = `${global_apiserver}/public/blogui/buscar-usuarios?q=${encodeURIComponent(this.busquedaUsuarios)}&usuario_actual=${window.BLOGUI_USER_ID || 0}`;
                    if (id_articulo) {
                        url += `&id_articulo=${id_articulo}`;
                    }
                    
                    const response = await axios.get(url);
                    const usuarios = response.data.data || [];
                    
                    // Procesar las fotos de los usuarios
                    this.usuariosEncontrados = usuarios.map(usuario => {
                        const fotoUrl = usuario.FOTO_PERFIL 
                            ? `${global_reposerver}/public/${usuario.FOTO_PERFIL}`
                            : './assets/images/perfil.png';
                        
                        return {
                            ...usuario,
                            FOTO: fotoUrl
                        };
                    });
                    
                } catch (error) {
                    console.error('Error buscando usuarios:', error);
                    this.usuariosEncontrados = [];
                } finally {
                    this.buscandoUsuarios = false;
                }
            },
            async invitarUsuario(usuario) {
                if (!this.article || !this.article.id) {
                    // Verificar que no esté ya en la lista de pendientes
                    const yaExiste = this.usuariosPendientes.some(u => u.ID === usuario.ID);
                    if (yaExiste) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Usuario ya agregado',
                            text: `${usuario.NOMBRE} ya está en la lista de invitaciones`,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000
                        });
                        return;
                    }
                    
                    // Agregar a la lista de pendientes
                    this.usuariosPendientes.push(usuario);
                    
                    if (window.appCrearArticulo) {
                        window.appCrearArticulo.invitacionesPendientes.push(usuario);
                    }
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Usuario agregado',
                        text: `${usuario.NOMBRE} será invitado cuando guardes el artículo`,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    
                    this.busquedaUsuarios = '';
                    this.usuariosEncontrados = [];
                    return;
                }
                
                const payload = {
                    id_articulo: this.article.id,
                    id_usuario: usuario.ID,
                    usuario_actual: window.BLOGUI_USER_ID || 0
                };
                
                try {
                    const response = await axios.post(`${global_apiserver}/public/blogui/articulo/invitar`, payload);
                    
                    if (response.data.response === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Invitación enviada',
                            text: `Se ha invitado a ${usuario.NOMBRE}`,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000
                        });
                        
                        this.busquedaUsuarios = '';
                        this.usuariosEncontrados = [];
                        await this.cargarInvitados();
                    } else {
                        console.error('❌ Respuesta no exitosa:', response.data);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.data.message || 'No se pudo enviar la invitación',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    }
                } catch (error) {
                    console.error('❌ Error al invitar:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.response?.data?.message || 'No se pudo enviar la invitación',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            },

            eliminarPendiente(index) {
                const usuario = this.usuariosPendientes[index];
                
                // Eliminar del array local
                this.usuariosPendientes.splice(index, 1);
                
                // También eliminar de las invitaciones pendientes del padre (crear-articulo)
                if (window.appCrearArticulo && window.appCrearArticulo.invitacionesPendientes) {
                    const indexPadre = window.appCrearArticulo.invitacionesPendientes.findIndex(u => u.ID === usuario.ID);
                    if (indexPadre > -1) {
                        window.appCrearArticulo.invitacionesPendientes.splice(indexPadre, 1);
                    }
                }
                
                Swal.fire({
                    icon: 'success',
                    title: 'Usuario eliminado',
                    text: `${usuario.NOMBRE} ha sido eliminado de las invitaciones pendientes`,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
            },
            async cargarInvitados() {
                if (!this.article || !this.article.id) {
                    this.usuariosInvitados = [];
                    return;
                }
                
                this.cargandoInvitados = true;
                try {
                    const response = await axios.get(`${global_apiserver}/public/blogui/articulo/invitados?id_articulo=${this.article.id}&usuario_actual=${window.BLOGUI_USER_ID || 0}`);
                    const invitados = response.data.data || [];
                    
                    // Procesar las fotos de los invitados
                    this.usuariosInvitados = invitados.map(invitado => {
                        const fotoUrl = invitado.FOTO_PERFIL 
                            ? `${global_reposerver}/public/${invitado.FOTO_PERFIL}`
                            : './assets/images/perfil.png';
                        
                        return {
                            ...invitado,
                            FOTO: fotoUrl
                        };
                    });
                    
                } catch (error) {
                    console.error('Error cargando invitados:', error);
                    this.usuariosInvitados = [];
                } finally {
                    this.cargandoInvitados = false;
                }
            },
            async cancelarInvitacion(invitacion) {
                const confirmacion = await Swal.fire({
                    title: '¿Cancelar invitación?',
                    text: `Se eliminará la invitación de ${invitacion.NOMBRE}`,
                    showCancelButton: true,
                    confirmButtonColor: '#F1928D',
                    cancelButtonColor: '#ccc',
                    confirmButtonText: 'Sí, cancelar',
                    cancelButtonText: 'No'
                });
                
                if (!confirmacion.isConfirmed) return;
                
                try {
                    const response = await axios.delete(`${global_apiserver}/public/blogui/articulo/invitacion?id=${invitacion.ID}&usuario_actual=${window.BLOGUI_USER_ID || 0}`);
                    
                    if (response.data.response === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Invitación cancelada',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000
                        });
                        
                        await this.cargarInvitados();
                    }
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo cancelar la invitación',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            },
            async guardarPrivacidadAutomatica(nuevoValor) {
                const article = this.currentArticle;
                if (!article || !article.id) {
                    return;
                }
                
                try {
                    const payload = {
                        privacidad: parseInt(nuevoValor),
                        usuario_actual: window.BLOGUI_USER_ID || article.author
                    };
                    
                    const response = await axios.put(
                        `${global_apiserver}/public/blogui/articulo/privacidad?id=${article.id}`,
                        payload
                    );
                    
                    if (response.data.response === 'success') {
                        if (this.localArticle.id) {
                            this.localArticle.privacidad = response.data.privacidad;
                            
                            if (response.data.url_token) {
                                this.localArticle.url_token = response.data.url_token;
                            }
                        }
                    }
                } catch (error) {                   
                    this.$nextTick(() => {
                        this.privacidad = parseInt(article.privacidad) || 0;
                    });
                }
            },
           async cargarGruposLectura() {
            if (this.gruposLecturaLoading) {
                    return;
                }
        
                this.gruposLecturaLoading = true;
                this.gruposLecturaError = '';

                try {
                    const response = await axios.get(`${global_apiserver}/public/blogui/grupos/obtener-grupos`, {
                        params: { miembro_id: this.usuarioId || window.BLOGUI_USER_ID, filtrar_por_miembro: true }
                    });
                
                    if (response?.data?.response === 'success') {
                        this.gruposLectura = Array.isArray(response.data.data) ? response.data.data : [];
                    
                        // Si viene id_grupo desde la URL
                        if (this.grupoDesdeUrl?.ID) {
                            const idUrl = Number(this.grupoDesdeUrl.ID);

                            const grupoReal = this.gruposLectura.find(
                                g => Number(g.ID || g.id_grupo) === idUrl
                            );
                        
                            if (grupoReal) {
                                this.$set(this.grupoDesdeUrl, 'nombre_grupo', grupoReal.nombre_grupo);
                                this.selectedGrupo = grupoReal.ID || grupoReal.id_grupo;
                            } else {
                                this.$set(this.grupoDesdeUrl, 'nombre_grupo', "Grupo no encontrado");
                            }
                        } else {
                            this.grupoDesdeUrl = null;
                        }
                        this.gruposLecturaLoaded = true;      
                    } else {
                        this.gruposLectura = [];
                        this.gruposLecturaLoaded = false;
                        this.gruposLecturaError = response?.data?.message || 'No se pudieron cargar tus grupos.';
                    }
                } catch (error) {
                    this.gruposLectura = [];
                    this.gruposLecturaLoaded = false;
                    this.gruposLecturaError = 'No se pudieron cargar tus grupos.';
                } finally {
                    this.gruposLecturaLoading = false;
                }
            },
           async cargarGruposLectura() {
            if (this.gruposLecturaLoading) {
                    return;
                }
        
                this.gruposLecturaLoading = true;
                this.gruposLecturaError = '';

                try {
                    const response = await axios.get(`${global_apiserver}/public/blogui/grupos/obtener-grupos`, {
                        params: { miembro_id: this.usuarioId || window.BLOGUI_USER_ID, filtrar_por_miembro: true }
                    });
                
                    if (response?.data?.response === 'success') {
                        this.gruposLectura = Array.isArray(response.data.data) ? response.data.data : [];
                    
                        // Si viene id_grupo desde la URL
                        if (this.grupoDesdeUrl?.ID) {
                            const idUrl = Number(this.grupoDesdeUrl.ID);

                            const grupoReal = this.gruposLectura.find(
                                g => Number(g.ID || g.id_grupo) === idUrl
                            );
                        
                            if (grupoReal) {
                                this.$set(this.grupoDesdeUrl, 'nombre_grupo', grupoReal.nombre_grupo);
                                this.selectedGrupo = grupoReal.ID || grupoReal.id_grupo;
                            } else {
                                this.$set(this.grupoDesdeUrl, 'nombre_grupo', "Grupo no encontrado");
                            }
                        } else {
                            this.grupoDesdeUrl = null;
                        }
                        this.gruposLecturaLoaded = true;      
                    } else {
                        this.gruposLectura = [];
                        this.gruposLecturaLoaded = false;
                        this.gruposLecturaError = response?.data?.message || 'No se pudieron cargar tus grupos.';
                    }
                } catch (error) {
                    this.gruposLectura = [];
                    this.gruposLecturaLoaded = false;
                    this.gruposLecturaError = 'No se pudieron cargar tus grupos.';
                } finally {
                    this.gruposLecturaLoading = false;
                }
            }
        }
    })
</script>