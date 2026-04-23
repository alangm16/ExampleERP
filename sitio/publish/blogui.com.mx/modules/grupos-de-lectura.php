<?php
/**
 * Encabezado visual para el módulo Grupos de Lectura.
 * Representa el layout superior con título, tabs, búsqueda y acción primaria.
 */
?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        [v-cloak] {
        display: none !important;
    }
    .layout-challenges {
        display: flex;
        height: auto;
        justify-content: flex-start;
    }

    .menu-lateral-container {
        position: sticky;
        top: 130px;
        height: min-content;
        width: 160px;
        flex-shrink: 0;
        transform: translate(-50px, -130px) !important;
    }

    .menu-lateral {
        position: relative!important;
        transform: translateY(-70px)!important;
    }
    .challenges-container .texto-menuL{
        font-size: 10px!important;
    }
    .contenido-challenges {
        flex: 1;
        min-width: 0;
    }

    div.option-icon svg {
        fill: #363636 !important;
    }

    .menu-lateral ul li a .menu-icon polyline {
        fill: #363636 !important;
        stroke: #e9eae4 !important;
    }

    .menu-lateral ul li #homeMenu .menu-icon polyline {
        fill: #363636 !important;
        stroke: #e9eae4 !important;
    }

    .menu-lateral ul li #challengesMenu .menu-icon path {
        fill: #363636;
        stroke: #363636;
    }

    .menu-lateral ul li #challengesMenu:hover .menu-icon path {
        fill: #f57d76;
        stroke: #f57d76;
    }
    
    .dark .div.option-icon svg {
        fill: #e9eae4 !important;
        stroke: #e9eae4 !important;
    }

    .dark .menu-lateral ul li .menu-icon path {
        fill: #e9eae4 !important;
        stroke: #e9eae4 !important;
    }

    .dark .menu-lateral ul li #guardadosMenu .menu-icon path {
        fill: #e9eae4 !important;
        stroke: #202020 !important;
    }

    .menu-lateral::after {
        content: "";
        position: absolute;
        top: 0px;
        right: -80px;
        width: 1px;
        height: 100%;
        background-color: rgb(197, 197, 197);
    }

    @media screen and (max-width: 1023px) {
        .menu-lateral-container {
            position: fixed;
            bottom: 0;          
            left: 0;
            width: 100%;
            height: auto;
            z-index: 1000;
            background-color: transparent;
            padding: 10px 0;
            transform: translateY(0) !important;
            pointer-events: none;
        }
        .menu-lateral {
            position: fixed!important;
            transform: translateY(0px)!important;
            display: flex;
            pointer-events: auto;
        }
        .grupos-lectura {
            padding-bottom: 90px !important;
        }
    }
    
    .menu-lateral ul li #gruposDeLecturaMenu {
        position: relative;
        font-weight: 600;
        font-size: 16px;
        color: var(--text-primary);
    }

    .menu-lateral ul li a {
        position: relative;
    }

    .menu-lateral ul li #gruposDeLecturaMenu .option-icon {
        margin-left: -5px;
    }

    .menu-lateral ul li #gruposDeLecturaMenu .menu-icon use {
        fill: #f57d76;
    }

    .menu-lateral ul li #gruposDeLecturaMenu:hover .menu-icon polyline {
        fill: #f57d76 !important;
        stroke: var(--bg-primary) !important;
    }

    .menu-lateral ul li #gruposDeLecturaMenu .menu-icon path {
        fill: #f57d76 !important;
        stroke: #f57d76 !important;
    }

    .menu-lateral ul li #gruposDeLecturaMenu .menu-icon polyline {
        fill: #f57d76 !important;
        stroke: var(--primary-bg) !important;
    }

    @media screen and (max-width: 1023px) {

        .menu-lateral ul li #gruposDeLecturaMenu .menu-icon polyline {
            fill: #f57d76 !important;
            stroke: #000000 !important;
        }

        .menu-lateral ul li #gruposDeLecturaMenu:hover .menu-icon polyline {
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .dark .menu-lateral ul li #gruposDeLecturaMenu .menu-icon path {
            fill: #f57d76 !important;
            stroke: #f57d76 !important;
        }

        .dark .menu-lateral ul li #gruposDeLecturaMenu .menu-icon polyline {
            fill: #f57d76 !important;
            stroke: #000000 !important;
        }
    }

    .menu-lateral ul li #gruposDeLecturaMenu .menu-icon svg {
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

    .menu-lateral ul li #gruposDeLecturaMenu {
        position: relative;
    }

    .menu-lateral ul li #gruposDeLecturaMenu::after {
        content: "";
        position: absolute;
        height: 3px;
        width: 100px;
        background-color: #f57d76;
        transform-origin: left;
        animation: expandAfter 0.4s ease forwards;
    }
    .dark .menu-lateral ul li :hover .menu-icon polyline,
    .dark .menu-lateral ul li :hover .menu-icon path {
        fill: #f57d76 !important;
        stroke: #f57d76 !important;
    }

    .grupos-lectura {
        font-family: var(--font-primary);
        background: #f4f4f5;
        color: #1c1c1e;
        min-height: 100vh;
        padding: 120px clamp(16px, 4vw, 48px) clamp(32px, 4vw, 48px);
        box-sizing: border-box;
    }

    .grupos-lectura__header {
        display: flex;
        flex-direction: column;
        gap: 32px;
        margin-bottom: 32px;
    }

    .grupos-lectura__top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 24px;
        justify-content: space-between;
    }

    .grupos-lectura__title {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .grupos-lectura__title h1 {
        margin: 0;
        font-size: clamp(28px, 4vw, 36px);
        font-weight: 700;
        color: #1c1c1e;
    }

    .grupos-lectura__title-icon {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: rgba(245, 125, 118, 0.15);
        display: grid;
        place-items: center;
        color: #f57d76;
    }

    .grupos-lectura__actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex: 1 1 380px;
        max-width: 520px;
    }

    @media (min-width: 768px) {
        .grupos-lectura__actions {
            flex: 1 1 420px;
            max-width: 560px;
        }
    }

    @media (max-width: 640px) {
        .grupos-lectura__actions {
            flex-direction: column;
            align-items: stretch;
            max-width: none;
        }

        .grupos-lectura__create {
            width: 100%;
            justify-content: center;
        }
    }

    .grupos-lectura__search {
        position: relative;
        flex: 1 1 auto;
        min-width: 220px;
        max-width: 100%;
    }

    .grupos-lectura__search input {
        width: 100%;
        padding: 12px 16px 12px 42px;
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid #e0e0e0;
        color: #1c1c1e;
        font-size: 15px;
    }

    .grupos-lectura__search input::placeholder {
        color: rgba(245, 245, 247, 0.6);
    }

    .grupos-lectura__search-icon {
        position: absolute;
        top: 50%;
        left: 16px;
        transform: translateY(-50%);
        color: rgba(245, 245, 247, 0.65);
        pointer-events: none;
    }

    .grupos-lectura__create {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        min-height: 40px;
        background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
        color: #ffffff;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
        font-family: var(--font-primary);
        border: none;
        cursor: pointer;
        flex-shrink: 0;
        box-shadow: 0 4px 15px rgba(241, 146, 141, 0.3);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-decoration: none;
    }

    .grupos-lectura__create:hover,
    .grupos-lectura__create:focus-visible {
        box-shadow: 0 6px 18px rgba(241, 146, 141, 0.4);
        transform: translateY(-1px);
        color: #ffffff;
        outline: none;
    }

    .grupos-lectura__create[disabled] {
        opacity: 0.6;
        cursor: not-allowed;
        box-shadow: none;
    }

    .grupos-lectura__create span {
        font-size: 16px;
        line-height: 1;
    }

    .grupos-lectura__tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: flex-start;
    }

    .grupos-lectura__tab {
        background: transparent;
        color: #1c1c1e;
        border: none;
        padding: 0.5rem 1.25rem;
        border-radius: 9999px;
        font-size: 15px;
        font-weight: 600;
        font-family: var(--font-primary);
        cursor: pointer;
        transition: background-color 0.25s ease, color 0.25s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    
    @media (max-width: 480px) {
        .grupos-lectura__tabs {
            flex-wrap: nowrap;
            gap: 0.5rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        
        .grupos-lectura__tabs::-webkit-scrollbar {
            display: none;
        }
        
        .grupos-lectura__tab {
            padding: 0.5rem 0.875rem;
            font-size: 14px;
            flex-shrink: 0;
        }
    }
    
    @media (max-width: 375px) {
        .grupos-lectura__tabs {
            gap: 0.375rem;
        }
        
        .grupos-lectura__tab {
            padding: 0.5rem 0.75rem;
            font-size: 13px;
        }
    }

    .grupos-lectura__tab:hover {
        background-color: rgba(245, 125, 118, 0.15);
    }

    .grupos-lectura__tab:focus-visible {
        outline: 2px solid #f1928D;
        outline-offset: 2px;
    }

    .grupos-lectura__tab--active {
        background-color: #f1928D;
        color: #ffffff;
    }

    .grupos-lectura__tab--active:hover {
        background-color: #f1928D;
    }

    .grupos-lectura__divider {
        width: 100%;
        height: 1px;
        background: #e5e5e7;
    }

    .grupos-lectura__content {
        margin-top: 32px;
        width: 100%;
    }

    .grupos-lectura__content--placeholder {
        padding: clamp(24px, 5vw, 48px);
        border-radius: 20px;
        background: rgba(42, 42, 44, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.06);
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 180px;
        text-align: center;
    }

    .grupos-lectura__misgrupos {
        padding: 0;
        background: transparent;
        border: none;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .grupos-lectura__lista {
        padding: 0;
        background: transparent;
        border: none;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .grupos-lectura__lista-header {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #ffffff;
    }

    .grupos-lectura__lista-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: rgba(245, 125, 118, 0.15);
        color: #f57d76;
        display: grid;
        place-items: center;
    }

    .grupos-lectura__lista-title {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: inherit;
    }

    .grupos-lectura__misgrupos-header {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #ffffff;
    }

    .grupos-lectura__misgrupos-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: rgba(245, 125, 118, 0.15);
        color: #f57d76;
        display: grid;
        place-items: center;
    }

    .grupos-lectura__misgrupos-title {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: inherit;
        display: flex;
        align-items: baseline;
        gap: 6px;
    }

    .grupos-lectura__misgrupos-count {
        font-size: inherit;
        font-weight: inherit;
        color: rgba(42, 42, 44, 0.65);
    }

    .grupos-lectura__status {
        margin: 0;
        font-size: clamp(18px, 2.8vw, 22px);
        font-weight: 600;
        color: rgba(245, 245, 247, 0.85);
        letter-spacing: 0.02em;
    }

    .grupos-lectura__state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: clamp(24px, 5vw, 48px);
        border-radius: 18px;
        background: rgba(42, 42, 44, 0.65);
        border: 1px solid rgba(255, 255, 255, 0.05);
        color: rgba(245, 245, 247, 0.85);
        min-height: 200px;
        text-align: center;
    }

    .grupos-lectura__state--error {
        background: rgba(245, 125, 118, 0.1);
        color: #fbc4c0;
        border-color: rgba(245, 125, 118, 0.35);
    }

    .grupos-lectura__again {
        margin-top: 8px;
        padding: 10px 20px;
        border-radius: 18px;
        border: none;
        background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
        color: #ffffff;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 4px 15px rgba(241, 146, 141, 0.3);
    }

    .grupos-lectura__again:hover,
    .grupos-lectura__again:focus-visible {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(241, 146, 141, 0.4);
        outline: none;
    }

    .grupos-lectura__grid {
        display: grid;
        gap: 24px;
        grid-template-columns: repeat(1, minmax(0, 1fr));
    }

    @media (min-width: 768px) {
        .grupos-lectura__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1200px) {
        .grupos-lectura__grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    .grupos-lectura__categorias {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .grupos-lectura__categorias-grupos {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .grupos-lectura__categorias-header {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .grupos-lectura__categorias-icon {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: rgba(245, 125, 118, 0.15);
        display: grid;
        place-items: center;
        color: #f57d76;
        flex-shrink: 0;
    }

    .grupos-lectura__categorias-text {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .grupos-lectura__categorias-title {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #ffffff;
    }

    .grupos-lectura__categorias-subtitle {
        margin: 0;
        font-size: 14px;
        color: rgba(42, 42, 44, 0.65);
    }
    .dark .grupos-lectura__categorias-subtitle {
        margin: 0;
        font-size: 14px;
        color: #ffffff;
    }


    .grupos-lectura__categorias-grid {
        display: grid;
        gap: 24px;
        grid-template-columns: repeat(1, minmax(0, 1fr));
    }

    @media (min-width: 640px) {
        .grupos-lectura__categorias-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 1024px) {
        .grupos-lectura__categorias-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }
.categoria-card {
        background: #F8F7F2;
        border: 1px solid #e5e5e5;
        border-radius: 20px;
        color: #1c1c1e;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        box-sizing: border-box;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        height: auto;     /* QUE NO SE ESTIRE */
        min-height: 0 !important;       /* SIN ALTURA MÍNIMA */
        padding: 14px 10px !important;  /* Relleno pequeño */
        gap: 1px !important;           /* Icono y texto pegaditos */
        /* ------------------------------------------------ */
    }

    .categoria-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(245, 125, 118, 0.2);
        border-color: rgba(245, 125, 118, 0.5);
    }

    .categoria-card:focus-visible {
        outline: 2px solid #f57d76;
        outline-offset: 3px;
    }

.categoria-card__media {

        width: 64px !important; 
        height: 64px !important;        
        border-radius: 50%;
        flex-shrink: 0; 
        background: rgba(245, 125, 118, 0.15) !important; 
        color: #f57d76 !important; 
        border: 1px solid rgba(245, 125, 118, 0.4); 

        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
        margin: 0 auto;
        
        /* Tamaño de la letra/icono */
        font-size: 24px; 
        font-weight: 600;
        
        transition: transform 0.25s ease, background 0.25s ease;
    }
    body:not(.dark) .grupos-lectura__categorias-grid {
    grid-auto-rows: auto;
}

    .categoria-card__media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        display: block;
    }

    .categoria-card__media span {
        color: inherit;
    }

    /* EFECTO HOVER */
    .categoria-card:hover .categoria-card__media {
        transform: scale(1.05);
        /* Se oscurece un poquitito al pasar el mouse para dar feedback */
        background: rgba(245, 125, 118, 0.25) !important;
        border-color: #f57d76; /* El borde se pone del color sólido */
    }

    /* TÍTULO */
    .categoria-card__title {
        margin: 0;
        font-size: 15px; /* Ajustado ligeramente */
        font-weight: 600;
        color: inherit; /* Hereda el negro de la tarjeta */
        line-height: 1.3;
    }

    /* FIX: Asegurar Texto Negro en tema claro */
    body:not(.dark) .categoria-card__title {
        color: #1c1c1e !important; 
    }

    /* SKELETONS (Carga) */
    .categoria-card--skeleton {
        background: rgba(42, 42, 44, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.06);
        box-shadow: none;
        pointer-events: none;
        gap: 16px; 
    }

    .categoria-card__skeleton-icon {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.06);
    }

    .categoria-card__skeleton-title {
        height: 14px;
        margin: 0 auto;
        width: 70%;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 4px;
    }

    
    .dark .categoria-card {
        background: linear-gradient(140deg, rgba(30, 30, 32, 0.92), rgba(22, 22, 24, 0.92));
        border: 1px solid rgba(245, 125, 118, 0.22);
        color: #ffffff; /* Texto se vuelve blanco */
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
    }

    .dark .categoria-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 36px rgba(245, 125, 118, 0.32);
        border-color: #f57d76;
    }
    
    .dark .categoria-card__title {
        color: #ffffff !important;
    }
    body:not(.dark) .categoria-card {
    height: auto !important;
}


    .grupos-lectura__categorias-grid--skeleton {
        opacity: 0.85;
    }

    .grupos-lectura__card {
        background: #F8F7F2; 
        border: 2px solid #e5e5e5;
        border-radius: 20px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .grupos-lectura__card[role="button"] {
        cursor: pointer;
    }

    .grupos-lectura__card-actions {
        margin-top: auto;
        display: flex;
        justify-content: flex-end;
    }

    .grupos-lectura__card-action {
        border-radius: 999px;
        padding: 8px 16px;
        font-size: 14px !important;
        line-height: 1.4;
        font-weight: 600;
        font-family: var(--font-primary);
        border: 1px solid transparent;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .grupos-lectura__card-action > span {
        font-size: 14px !important;
        line-height: inherit;
    }

    .grupos-lectura__card-action--primary {
        background: #f57d76;
        color: #ffffff;
        border-color: #f57d76;
    }

    .grupos-lectura__card-action--primary:hover {
        background: #ffaa9f;
        border-color: #ffaa9f;
    }

    .grupos-lectura__card-action--ghost {
        background: rgba(255, 255, 255, 0.08);
        color: rgba(255, 255, 255, 0.85);
        border-color: rgba(255, 255, 255, 0.18);
    }

    .grupos-lectura__card-action:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        pointer-events: none;
    }

    .grupos-lectura__card-action--ghost:hover {
        background: rgba(255, 255, 255, 0.16);
        border-color: rgba(255, 255, 255, 0.25);
    }

    .grupos-lectura__card-action--cancel {
        background: rgba(255, 255, 255, 0.08); 
        color: #f57d76; 
        border-color: rgba(245, 125, 118, 0.55); 
    }

    .grupos-lectura__card-action--cancel:hover {
        background: rgba(245, 125, 118, 0.18); 
        color: #ffffff; 
        border-color: #f57d76;
    }

    .grupos-lectura__card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        border-color: #f1928d;
    }

    .grupos-lectura__card:focus-visible {
        outline: 2px solid rgba(245, 125, 118, 0.8);
        outline-offset: 3px;
    }

    .grupos-lectura__card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .grupos-lectura__card-banner {
        position: relative;
        overflow: hidden;
        border-radius: 16px;
    }

    .grupos-lectura__card-banner img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 16px;
        transition: transform 0.3s ease;
    }

    .grupos-lectura__card-banner--fallback {
        height: 160px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, rgba(25, 40, 221, 0.3), rgba(245, 125, 118, 0.55));
    }

    .grupos-lectura__card-fallback {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: rgba(245, 125, 118, 0.22);
        font-size: 28px;
        font-weight: 700;
        color: #fdf7f6;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .grupos-lectura__card:hover .grupos-lectura__card-banner img {
        transform: scale(1.05);
    }

    .grupos-lectura__badge-stack {
        position: absolute;
        top: 12px;
        left: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .grupos-lectura__badge-stack--right {
        left: auto;
        right: 12px;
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

    .grupos-lectura__badge-category {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: #f0f0f0;
        background: #f57d76;
        border: 1px solid rgba(245, 125, 118, 0.35);
    }

    .grupos-lectura__avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(245, 125, 118, 0.18);
        color: #f57d76;
        font-weight: 700;
        font-size: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .grupos-lectura__badge {
        padding: 6px 14px;
        border-radius: 16px;
        background: rgba(245, 125, 118, 0.15);
        color: #fcd2cd;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .grupos-lectura__title {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #1c1c1e;
    }

    .grupos-lectura__description {
        margin: 0;
        font-size: 14px;
        line-height: 1.6;
        color: #444444;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .grupos-lectura__meta {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #555555;
    }

    .grupos-lectura__meta svg {
        color: #6e6e73;
    }

    .grupos-lectura__empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 16px;
        padding: clamp(24px, 5vw, 48px);
        border-radius: 20px;
        background: rgba(54, 54, 54, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.08);
        text-align: center;
    }

    .grupos-lectura__empty h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 600;
        color: #F2EFE6;
    }

    .grupos-lectura__empty p {
        margin: 0;
        font-size: 15px;
        color: rgba(242, 239, 230, 0.7);
    }

    .grupos-lectura__empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 24px;
        background: rgba(245, 125, 118, 0.18);
        color: #f57d76;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .grupos-lectura__empty--search-result {
        grid-column: 1 / -1;
    }

    .grupos-lectura__grid--skeleton {
        opacity: 0.85;
    }

    .grupos-lectura__card--skeleton {
        position: relative;
        overflow: hidden;
        background: #1f1f1f;
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    .grupos-lectura__card--skeleton::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.08), transparent);
        animation: grupos-lectura-skeleton 1.4s infinite;
    }

    .grupos-lectura__skeleton-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        margin-bottom: 16px;
    }

    .grupos-lectura__skeleton-line {
        height: 10px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 6px;
        margin-bottom: 10px;
    }

    .grupos-lectura__skeleton-line--title {
        width: 60%;
        height: 16px;
    }

    .grupos-lectura__skeleton-line--text {
        width: 100%;
    }

    .grupos-lectura__skeleton-line--meta {
        width: 45%;
    }


    .dark .grupos-lectura {
        background: #1c1c1e; 
        color: #f5f5f7; 
    }


    .dark .grupos-lectura__title h1 {
        color: #ffffff;
    }


    .dark .grupos-lectura__search input {
        background: #2a2a2c;
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #f5f5f7;
    }
    .dark .grupos-lectura__search input::placeholder {
        color: rgba(245, 245, 247, 0.6);
    }
    .dark .grupos-lectura__search-icon {
        color: rgba(245, 245, 247, 0.65);
    }


    .dark .grupos-lectura__tab {
        color: rgba(255, 255, 255, 0.9); 
    }
    .dark .grupos-lectura__tab:hover {
        background-color: rgba(255, 155, 142, 0.25);
    }
    .dark .grupos-lectura__tab--active {
        color: #f0f0f0;
    }

    .dark .grupos-lectura__divider {
        background: rgba(255, 255, 255, 0.08);
    }


    .dark .grupos-lectura__content--placeholder {
        background: rgba(54, 54, 54, 0.85);
        border-color: rgba(255, 255, 255, 0.08);
    }
    .dark .grupos-lectura__status {
        color: rgba(242, 239, 230, 0.85);
    }
    .dark .grupos-lectura__state {
        background: rgba(54, 54, 54, 0.7);
        border-color: rgba(255, 255, 255, 0.08);
        color: rgba(242, 239, 230, 0.85);
    }
    .dark .grupos-lectura__empty {
        background: rgba(54, 54, 54, 0.8);
        border-color: rgba(255, 255, 255, 0.08);
    }


    .dark .grupos-lectura__card {
        background: rgba(45, 45, 47, 0.85);
        border-color: rgba(241, 146, 141, 0.45);
        border-width: 2px; /* Asegura que el borde tenga el grosor */
    }
    .dark .grupos-lectura__card:hover {
        border-color: #f1928d;
        box-shadow: 0 20px 40px rgba(241, 146, 141, 0.3);
    }


    .dark .grupos-lectura__title {
        color: #ffffff; 
    }
    .dark .grupos-lectura__misgrupos-count {
        color: rgba(242, 239, 230, 0.85);
    }
    .dark .grupos-lectura__description {
        color: rgba(242, 239, 230, 0.7);
    }
    .dark .grupos-lectura__meta {
        color: rgba(242, 239, 230, 0.7);
    }
    .dark .grupos-lectura__meta svg {
        color: rgba(242, 239, 230, 0.6);
    }
    .dark .categoria-card {
        background: linear-gradient(140deg, rgba(30, 30, 32, 0.92), rgba(22, 22, 24, 0.92));
        border: 1px solid rgba(245, 125, 118, 0.22);
        color: #ffffff;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
    }
    .dark .categoria-card:hover {
        transform: translateY(-4px) scale(1.02);
        box-shadow: 0 18px 36px rgba(245, 125, 118, 0.32);
        border-color: #f57d76;
    }

    body:not(.dark) input::placeholder,
    body:not(.dark) input,
    body:not(.dark) .buscador-grupos input {
      color: #000 !important;          
    }

    body:not(.dark) .titulo-recomendados,
    body:not(.dark) h2,
    body:not(.dark) h3 {
        color: #000 !important;          
    }

    body:not(.dark) .buscador-grupos svg,
    body:not(.dark) .buscador-grupos svg path {
      fill: #000 !important;
      stroke: #000 !important;
    }

    body.dark .buscador-grupos svg,
    body.dark .buscador-grupos svg path {
      fill: #fff !important;
      stroke: #fff !important;
    }

    .grupo-detalle {
        display: flex;
        flex-direction: column;
        gap: clamp(24px, 5vw, 56px);
        width: 100%;
        outline: none;
        color: #f5f5f7;
    }

    .grupo-detalle__banner {
        position: relative;
        width: 100%;
        min-height: clamp(320px, 45vh, 420px);
        padding: clamp(24px, 5vw, 48px);
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        background: linear-gradient(135deg, rgba(25, 40, 221, 0.35), rgba(245, 125, 118, 0.6));
        background-size: cover;
        background-position: center;
        border-radius: 28px;
        overflow: hidden;
    }

    .grupo-detalle__banner::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(10, 11, 20, 0.2) 0%, rgba(10, 11, 20, 0.85) 100%);
        pointer-events: none;
    }

    .grupo-detalle__hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        gap: clamp(32px, 6vh, 64px);
        align-items: flex-start;
    }

.grupo-detalle__hero-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    padding-right: 56px;
}

    .grupo-detalle__volver {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: transparent;
        color: #ffffff;
        border: none;
        padding: 0.45rem 0.9rem;
        border-radius: 0.6rem;
        cursor: pointer;
        font-weight: 600;
        font-family: var(--font-primary);
        letter-spacing: 0.01em;
        transition: background-color 0.2s ease, transform 0.2s ease, color 0.2s ease;
    }

    .grupo-detalle__volver:hover,
    .grupo-detalle__volver:focus-visible {
        background: rgba(245, 125, 118, 0.2);
        color: #ffffff;
        transform: translateY(-1px);
        outline: none;
    }

    body:not(.dark) .grupos-lectura__categorias-header .grupo-detalle__volver {
        color: #000000;
    }

    body:not(.dark) .grupos-lectura__categorias-header .grupo-detalle__volver span {
        color: #000000;
    }

.grupo-detalle__categoria {
    background: rgba(245, 125, 118, 0.92);
    color: #ffffff;
    font-weight: 600;
    border-radius: 9999px;
    padding: 0.35rem 1rem;
    font-size: 0.85rem;
    letter-spacing: 0.02em;
    backdrop-filter: blur(2px);
    margin-left: auto;
    align-self: flex-start;
}

.grupo-detalle__options {
    position: absolute;
    top: 16px;
    right: 16px;
}

.grupo-detalle__options-trigger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.22);
    background: rgba(17, 18, 26, 0.45);
    color: #f5f5f7;
    cursor: pointer;
    transition: border-color 0.2s ease, background 0.2s ease, color 0.2s ease, transform 0.2s ease;
}

.grupo-detalle__options-trigger:hover,
.grupo-detalle__options-trigger:focus-visible,
.grupo-detalle__options-trigger[aria-expanded="true"] {
    border-color: rgba(245, 125, 118, 0.6);
    background: rgba(245, 125, 118, 0.18);
    color: #ffffff;
    outline: none;
}

.grupo-detalle__options-trigger svg {
    width: 18px;
    height: 18px;
}

.grupo-detalle__options-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    min-width: 220px;
    padding: 10px;
    border-radius: 14px;
    background: rgba(20, 20, 24, 0.94);
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
    display: flex;
    flex-direction: column;
    gap: 4px;
    z-index: 4;
    list-style: none;
    margin: 0;
}

.grupo-detalle__options-item {
    width: 100%;
    background: transparent;
    border: none;
    color: #f5f5f7;
    font-size: 14px;
    text-align: left;
    padding: 8px 12px;
    border-radius: 10px;
    cursor: pointer;
    transition: background 0.2s ease, color 0.2s ease;
}

.grupo-detalle__options-item:hover,
.grupo-detalle__options-item:focus-visible {
    background: rgba(245, 125, 118, 0.18);
    color: #ffffff;
    outline: none;
}

.grupo-detalle__options-item[disabled] {
    opacity: 0.5;
    cursor: not-allowed;
    background: transparent;
}

.grupo-detalle-options-enter-active,
.grupo-detalle-options-leave-active {
    transition: opacity 0.18s ease, transform 0.18s ease;
    transform-origin: top right;
}

.grupo-detalle-options-enter-from,
.grupo-detalle-options-leave-to {
    opacity: 0;
    transform: scale(0.95);
}

.sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

    .grupo-detalle__hero-content {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        max-width: min(720px, 100%);
        align-items: flex-start;
    }

    .grupo-detalle__info {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .grupo-detalle__title {
        margin: 0;
        font-size: clamp(26px, 5vw, 40px);
        font-weight: 700;
        color: #ffffff;
        letter-spacing: 0.01em;
    }

    .grupo-detalle__description {
        margin: 0;
        color: rgba(245, 245, 247, 0.78);
        font-size: 1.05rem;
        line-height: 1.7;
        max-width: 68ch;
    }

    .grupo-detalle__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        color: rgba(223, 223, 229, 0.85);
        font-weight: 500;
    }

    .grupo-detalle__meta-item {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.95rem;
    }

    .grupo-detalle__meta-icon {
        width: 18px;
        height: 18px;
        color: rgba(223, 223, 229, 0.85);
    }

    .grupo-detalle__meta-item--link {
        cursor: pointer;
        transition: color 0.2s ease;
    }

    .grupo-detalle__meta-item--link:hover,
    .grupo-detalle__meta-item--link:focus-visible {
        color: #f57d76;
        outline: none;
    }

    .grupo-detalle__meta-item--link:hover .grupo-detalle__meta-icon,
    .grupo-detalle__meta-item--link:focus-visible .grupo-detalle__meta-icon {
        color: #f57d76;
    }

    .grupo-detalle__meta-item--muted {
        color: rgba(223, 223, 229, 0.65);
        font-weight: 400;
    }

    .grupo-detalle__acciones {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
        justify-content: center;
    }

    .grupo-detalle__btn {
        border-radius: 10px;
        padding: 0.65rem 1.4rem;
        font-weight: 600;
        font-family: var(--font-primary);
        cursor: pointer;
        border: 1px solid transparent;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .grupo-detalle__btn-icon {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .grupo-detalle__btn--primary {
        background: #f57d76;
        color: #ffffff;
        box-shadow: 0 10px 24px rgba(245, 125, 118, 0.45);
    }

    .grupo-detalle__btn--primary:hover,
    .grupo-detalle__btn--primary:focus-visible {
        background: #ffa49b;
        box-shadow: 0 12px 28px rgba(245, 125, 118, 0.55);
        transform: translateY(-1px);
        outline: none;
    }

    .grupo-detalle__btn--ghost {
        background: transparent;
        border-color: rgba(241, 146, 141, 0.55);
        color: rgba(241, 146, 141, 0.9);
    }

    .grupo-detalle__btn--ghost:hover,
    .grupo-detalle__btn--ghost:focus-visible {
        border-color: #f57d76;
        background: rgba(245, 125, 118, 0.18);
        color: #ffffff;
        outline: none;
        box-shadow: 0 10px 24px rgba(245, 125, 118, 0.35);
    }

    .grupo-detalle__btn--tertiary {
        background: rgba(255, 255, 255, 0.04);
        border: 1px dashed rgba(255, 255, 255, 0.25);
        color: rgba(223, 223, 229, 0.7);
    }

    .grupo-detalle__btn--tertiary:hover,
    .grupo-detalle__btn--tertiary:focus-visible {
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.45);
        background: rgba(255, 255, 255, 0.08);
        outline: none;
    }

    .grupo-detalle__btn--tertiary[disabled] {
        cursor: default;
        opacity: 0.7;
    }

    .grupo-detalle__publicaciones {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
        margin-top: 2.5rem;
    }

    .grupo-detalle__publicaciones-title {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: #ffffff;
    }

.grupo-detalle__solicitudes-banner {
        /* TEMA CLARO: Degradado Rosita Sutil */
        background: linear-gradient(135deg, rgba(245, 125, 118, 0.12) 0%, rgba(245, 125, 118, 0.25) 100%);
        border: 1px solid rgba(245, 125, 118, 0.4);
        border-radius: 12px;
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        /* Texto oscuro con tinte rojizo para que combine */
        color: #5c2b29; 
        font-size: 15px;
        font-weight: 500;
        margin-bottom: clamp(24px, 5vw, 56px);
        margin-top: -32px;
    }

    .grupo-detalle__solicitudes-banner a {
        color: #f57d76; /* Rojo/Rosa fuerte para el link */
        font-weight: 700;
        text-decoration: underline;
        cursor: pointer;
        flex-shrink: 0;
    }

    .grupo-detalle__solicitudes-banner a:hover {
        color: #ffffff; /* Un poco más oscuro al hover */
        text-decoration: none;
    }

    @media (max-width: 720px) {
        .grupo-detalle__solicitudes-banner {
            margin-top: 0;
            margin-bottom: 24px;
            text-align: left;
            justify-content: flex-start;
        }
    }
    .dark .grupo-detalle__solicitudes-banner {
        background: #3f2e2c; /* Fondo café oscuro */
        border: 1px solid #7a4a44;
        color: #fceceb; /* Texto claro */
    }

    .dark .grupo-detalle__solicitudes-banner a {
        color: #f57d76; /* Link rosa neón */
    }
    
    .dark .grupo-detalle__solicitudes-banner a:hover {
        color: #ffffff;
    }

    .grupo-detalle__placeholder-post {
        background: #1e1e1f;
        border-radius: 12px;
        padding: clamp(16px, 3vw, 24px);
        color: rgba(214, 214, 222, 0.75);
        border: 1px solid rgba(255, 255, 255, 0.06);
    }
    
    body:not(.dark) .grupo-detalle__placeholder-post {
        background: #F2EFE6;
        border: 1px solid rgba(245, 125, 118, 0.4);
        color: #666666;
    }
    
    .grupo-detalle__placeholder-post-text {
        color: #cfcfcf;
    }
    
    body:not(.dark) .grupo-detalle__placeholder-post-text {
        color: #666666;
    }

    @media (max-width: 720px) {
        .grupo-detalle__banner {
            min-height: 260px;
            padding: 24px;
        }

        .grupo-detalle__hero-top {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
            padding-right: 48px;
        }

        .grupo-detalle__categoria {
            margin-left: 0;
            margin-right: 0;
            margin-top: 0.5rem;
        }

        .grupo-detalle__options {
            top: 12px;
            right: 12px;
        }

        .grupo-detalle__hero-content {
            max-width: 100%;
        }

        .grupo-detalle__acciones {
            flex-direction: column;
            align-items: stretch;
        }

        .grupo-detalle__btn {
            width: 100%;
            justify-content: center;
            text-align: center;
        }

        .grupo-detalle__publicaciones {
            margin-top: 2rem;
            gap: 2rem;
        }

        .grupo-detalle__publicaciones-title {
            margin: 0 0 2.5rem 0;
            padding-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .grupo-detalle__publicaciones-lista {
            margin-top: 0;
            padding-top: 1rem;
        }

        .grupo-detalle__publicaciones-lista .card-inicio_art-container {
            margin-top: 0 !important;
        }
    }

    .grupo-miembros-overlay {
        position: fixed;
        inset: 0;
        background: rgba(6, 6, 12, 0.78);
        backdrop-filter: blur(2px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: clamp(16px, 4vw, 32px);
        z-index: 1600;
    }

.grupo-miembros-modal {
        width: min(520px, 100%);
        background: #F2EFE6; /* Fondo Blanco */
        border-radius: 12px;
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.25);
        color: #1c1c1e; /* Texto Negro */
        display: flex;
        flex-direction: column;
        outline: none;
        border: 1px solid rgba(245, 125, 118, 0.5); /* Borde rosa sutil */
    }

    .grupo-miembros-modal__header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 24px clamp(20px, 4vw, 32px) 16px;
        border-bottom: 1px solid #f0f0f0; /* Línea gris suave */
    }

    /* El ícono rosa se queda igual */
    .grupo-miembros-modal__icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #f57d76;
        background: rgba(245, 125, 118, 0.15);
        border-radius: 10px;
        padding: 8px;
    }

    .grupo-miembros-modal__title {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: #1c1c1e; /* Título negro */
    }

    .grupo-miembros-modal__header-content {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex: 1 1 auto;
    }

    /* TABS (Pestañas dentro del modal) */
    .grupo-miembros-tabs {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #F8F7F2; /* Fondo gris claro para las tabs */
        border-radius: 999px;
        padding: 4px;
    }

    .grupo-miembros-tabs__button {
        border: none;
        background: transparent;
        color: #666666; /* Texto gris */
        font-size: 0.82rem;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 999px;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    /* .grupo-miembros-tabs__button:hover,
    .grupo-miembros-tabs__button:focus-visible {
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        outline: none;
    } */

    .grupo-miembros-tabs__button:hover {
        background: rgba(0, 0, 0, 0.05);
        color: #1c1c1e;
    }

    .grupo-miembros-tabs__button--active {
        background: #F1928D;
        color: #ffffff;
    }

.grupo-miembros-modal__body {
        padding: 16px clamp(20px, 4vw, 32px);
        max-height: 420px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .grupo-miembros-modal__loader {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px 0;
    }

    .grupo-miembros-modal__spinner {
        width: 32px;
        height: 32px;
        border-radius: 999px;
        border: 3px solid rgba(255, 255, 255, 0.15);
        border-top-color: #f57d76;
        animation: grupos-lectura-spin 0.7s linear infinite;
    }

    .grupo-miembros-modal__error,
    .grupo-miembros-modal__empty {
        margin: 0;
        text-align: center;
        color: #cfcfcf;
    }

    .grupo-miembros-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

.grupo-miembros-list__item {
        display: grid;
        grid-template-columns: auto 1fr auto;
        gap: 1rem;
        align-items: center;
        background: #F8F7F2; 
        border: 1px solid #e5e5e5; /* Borde gris */
        border-radius: 10px;
        padding: 12px 16px;
    }

    .grupo-miembros-list__avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(245, 125, 118, 0.18);
        color: #f57d76;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-size: 0.95rem;
        text-transform: uppercase;
    }

    .grupo-miembros-list__avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .grupo-miembros-list__info {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
    }

.grupo-miembros-list__name {
        font-weight: 600;
        color: #1c1c1e; /* Nombre negro */
    }

.grupo-miembros-list__username {
        color: #888888; /* Usuario gris */
        font-size: 0.85rem;
    }

    .grupo-miembros-list__badges {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        justify-content: flex-end;
    }

    .grupo-miembros-list__meta {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        align-items: flex-end;
    }

    .grupo-miembros-list__actions {
        display: flex;
        gap: 8px;
    }

    .grupo-miembros-list__actions .grupos-lectura__card-action {
        padding: 6px 14px;
        font-size: 13px !important;
        line-height: 1.4;
    }

    .grupo-miembros-list__actions .grupos-lectura__card-action:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .grupo-miembros-list__action-spinner {
        width: 16px;
        height: 16px;
        border-radius: 999px;
        border: 2px solid rgba(255, 255, 255, 0.25);
        border-top-color: #ffffff;
        animation: grupos-lectura-spin 0.8s linear infinite;
        display: inline-block;
    }

    .grupo-miembros-badge {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-radius: 999px;
        padding: 0.25rem 0.7rem;
        border: 1px solid transparent;
    }

    .grupo-miembros-badge--pending-placeholder {
        text-transform: none;
        letter-spacing: normal;
        background: rgba(245, 125, 118, 0.18);
        color: #f57d76;
        border-color: rgba(245, 125, 118, 0.35);
    }

    .grupo-miembros-badge--role {
        background: rgba(245, 125, 118, 0.18);
        color: #f57d76;
        border-color: rgba(245, 125, 118, 0.35);
    }

    .grupo-miembros-badge--state {
        background: rgba(204, 204, 204, 0.12);
        color: #cfcfcf;
        border-color: rgba(204, 204, 204, 0.3);
    }

.grupo-miembros-modal__footer {
        padding: 16px clamp(20px, 4vw, 32px) 24px;
        border-top: 1px solid #f0f0f0;
        display: flex;
        justify-content: flex-end;
    }

    .grupo-miembros-modal__close-btn {
        background: #f57d76;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 0.55rem 1.6rem;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .grupo-miembros-modal__close-btn:hover,
    .grupo-miembros-modal__close-btn:focus-visible {
        background: #ffa49b;
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(245, 125, 118, 0.35);
        outline: none;
    }
    .dark .grupo-miembros-modal {
        background: #1f1f1f;
        color: #ffffff;
        border-color: rgba(255, 255, 255, 0.08); /* O borde rosa si prefieres */
    }
    .dark .grupo-miembros-modal__header { border-bottom-color: rgba(255, 255, 255, 0.08); }
    .dark .grupo-miembros-modal__title { color: #ffffff; }
    .dark .grupo-miembros-tabs { background: rgba(255, 255, 255, 0.08); }
    .dark .grupo-miembros-tabs__button { color: rgba(245, 245, 247, 0.75); }
    .dark .grupo-miembros-tabs__button:hover { color: #ffffff; background: rgba(255, 255, 255, 0.16); }
    .dark .grupo-miembros-tabs__button--active { background: #F1928D; color: #f0f0f0; }
    
    .dark .grupo-miembros-list__item {
        background: rgba(255, 255, 255, 0.04);
        border-color: rgba(255, 255, 255, 0.05);
    }
    .dark .grupo-miembros-list__name { color: #ffffff; }
    .dark .grupo-miembros-list__username { color: #cfcfcf; }
    .dark .grupo-miembros-modal__footer { border-top-color: rgba(255, 255, 255, 0.08); }


.gestion-miembros-overlay {
        position: fixed;
        inset: 0;
        background: rgba(5, 6, 12, 0.82);
        backdrop-filter: blur(2px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: clamp(16px, 4vw, 32px);
        z-index: 1650;
    }

    /* =========================================
       MODAL GRANDE: GESTIÓN DE MIEMBROS (TABLA)
       ========================================= */

    /* 1. CONTENEDOR PRINCIPAL (TEMA CLARO - AJUSTADO) */
    .gestion-miembros-modal {
        width: min(920px, 100%);
        max-height: 90vh;
        /* CAMBIO: Fondo color "cremita" en lugar de blanco puro */
        background: #f9f9f7; 
        border-radius: 16px;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(245, 125, 118, 0.5); /* Borde rosa */
        color: #1c1c1e; /* Texto general negro */
        display: flex;
        flex-direction: column;
        overflow: hidden;
        outline: none;
    }

    .gestion-miembros-modal__header {
        padding: clamp(20px, 4vw, 32px);
        border-bottom: 1px solid #e5e5e5; /* Línea un poco más visible */
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        /* CAMBIO: Fondo cremita para coincidir */
        background: #f9f9f7;
    }

    .gestion-miembros-modal__title {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
        color: #1c1c1e; /* Título negro */
    }

    .gestion-miembros-modal__subtitle {
        margin: 0;
        /* CAMBIO: Subtítulo en color negro */
        color: #1c1c1e !important; 
        font-size: 0.92rem;
        margin-top: 4px;
    }

    /* Botón cerrar (X) */
    .gestion-miembros-modal__close {
        border: none;
        background: rgba(0,0,0,0.05); 
        color: #1c1c1e; /* X negra */
        width: 38px;
        height: 38px;
        border-radius: 12px;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }
    
    .gestion-miembros-modal__close:hover {
        background: #e4e4e7;
        color: #f57d76;
    }

    .gestion-miembros-modal__body {
        padding: 0 clamp(20px, 4vw, 32px) clamp(20px, 4vw, 32px);
        overflow: auto;
        /* CAMBIO: Fondo cremita */
        background: #f9f9f7;
    }

    /* 2. ESTILOS DE LA TABLA (TEMA CLARO - AJUSTADO) */
    .gestion-miembros-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        color: #1c1c1e; /* Texto de la tabla negro */
    }

    .gestion-miembros-table thead {
        position: sticky;
        top: 0;
        /* CAMBIO: Fondo cremita para el header sticky */
        background: #f9f9f7; 
        border-bottom: 1px solid rgba(245, 125, 118, 0.3);
        z-index: 10;
    }

    .gestion-miembros-table th {
        text-align: left;
        padding: 14px 12px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: #ffffff;
        color: #1c1c1e !important;
        font-weight: 700;
    }

    .gestion-miembros-table td {
        padding: 12px 12px;
        border-bottom: 1px solid #e5e5e5; /* Líneas de división sutiles */
        vertical-align: middle;
        /* CAMBIO: Fondo fila cremita */
        background: #f9f9f7;
    }

    /* Hover en las filas de la tabla */
    .gestion-miembros-table tbody tr:hover td {
        background-color: #fff0f0; /* Un rosa muy sutil al pasar el mouse */
    }

    /* Avatar */
    .gestion-miembros-avatar {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        overflow: hidden;
        background: rgba(245, 125, 118, 0.15);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: #f57d76;
        text-transform: uppercase;
    }
    
    .gestion-miembros-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Textos de Nombre y Usuario */
    .gestion-miembros-name {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .gestion-miembros-name__title {
        font-weight: 600;
        color: #1c1c1e; /* Nombre negro */
        font-size: 1rem;
        line-height: 1.25;
        font-family: var(--font-primary);
    }

    .gestion-miembros-name span {
        font-size: 0.9rem;
        color: #666666; /* @usuario un poco más oscuro */
    }
    
    .gestion-miembros-name__status {
        font-size: 0.78rem;
        color: #999;
    }

    /* 3. PILLS / BOTONES DE ROL */
    .gestion-miembros-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        font-family: var(--font-primary);
        font-size: 17px;
        font-weight: 500;
        text-transform: capitalize;
        white-space: nowrap;
        line-height: 1.2;
        
        /* Estilo base en claro */
        background: rgba(245, 125, 118, 0.1); 
        color: #1c1c1e; 
        border: 1px solid rgba(245, 125, 118, 0.3);
        cursor: default;
    }

    /* Botón interactivo (con flechita) */
    .gestion-miembros-pill--button {
        cursor: pointer;
        transition: all 0.2s ease;
        background: #ffffff; /* Fondo blanco para resaltar */
    }

    .gestion-miembros-pill--button:hover {
        background: #fff0f0; /* Hover rosita */
        border-color: #f57d76;
    }

    .gestion-miembros-pill--button.gestion-miembros-pill--admin,
    body:not(.dark) .gestion-miembros-pill--button.gestion-miembros-pill--admin {
        background: #f57d76 !important;
        color: #ffffff !important;
        border-color: #f57d76 !important;
    }

    .gestion-miembros-pill--button.gestion-miembros-pill--admin:hover,
    body:not(.dark) .gestion-miembros-pill--button.gestion-miembros-pill--admin:hover {
        background: #f57d76 !important;
        color: #ffffff !important;
        border-color: #f57d76 !important;
    }
    
    .gestion-miembros-pill--button[disabled] {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .gestion-miembros-pill__chevron {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 16px; 
        height: 16px;
        color: inherit;
        opacity: 0.85;
    }
    
    .gestion-miembros-pill__chevron svg {
        width: 16px; height: 16px;
    }

    /* Estilos específicos */
    .gestion-miembros-pill--creador,
    .gestion-miembros-pill--admin {
        background: #f57d76; /* Sólido rosa */
        color: #ffffff;
        border-color: #f57d76;
    }
    
    .gestion-miembros-pill--privilegio {
        background: #ffffff;
        color: #1c1c1e;
        border-color: rgba(245, 125, 118, 0.5);
    }

    /* Menú desplegable (El popup al dar clic) */
    .gestion-miembros-pill__menu {
        position: absolute;
        min-width: 180px;
        background: #ffffff; /* Fondo blanco */
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        padding: 6px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        z-index: 15;
    }
    
    @media (max-width: 720px) {
        .gestion-miembros-pill__menu {
            z-index: 9999;
        }
        
        .gestion-miembros-mobile-item {
            overflow: visible;
        }
        
        .gestion-miembros-mobile-item__content {
            overflow: visible;
        }
        
        .gestion-miembros-pill__wrapper {
            overflow: visible;
        }
        
        .gestion-miembros-modal {
            overflow-y: auto;
            overflow-x: visible;
        }
        
        .gestion-miembros-modal__body {
            overflow: visible;
        }
        
        .gestion-miembros-pill__menu--top {
            bottom: 100% !important;
            top: auto !important;
            margin-bottom: 6px;
        }
    }
    
    @media (max-width: 720px) {
        .crear-grupo-select,
        .crear-grupo-form-column .crear-grupo-select {
            font-size: 18px !important;
            padding: 16px 20px !important;
            line-height: 1.6 !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            font-family: var(--font-primary) !important;
            font-weight: 500;
            min-height: 56px;
        }
        
        .crear-grupo-select option {
            font-size: 18px !important;
            padding: 14px 16px !important;
            line-height: 1.6 !important;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            font-family: var(--font-primary) !important;
            font-weight: 400;
            min-height: 48px;
        }
        
        .dark .crear-grupo-select,
        .dark .crear-grupo-form-column .crear-grupo-select {
            font-size: 18px !important;
            padding: 16px 20px !important;
            font-weight: 500;
        }
        
        .dark .crear-grupo-select option {
            font-size: 18px !important;
            padding: 14px 16px !important;
            background: #252527 !important;
            color: #ffffff !important;
            font-weight: 400;
        }
    }
    
    .gestion-miembros-pill__menu--bottom {
        top: calc(100% + 6px);
        bottom: auto;
        left: 0;
        right: auto;
        transform-origin: top left;
    }
    .gestion-miembros-pill__menu--top {
        bottom: calc(100% + 6px);
        top: auto;
        left: 0;
        right: auto;
        transform-origin: bottom left;
    }

    .gestion-miembros-pill__option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 8px 10px;
        background: transparent;
        border: none;
        color: #1c1c1e; /* Opciones en negro */
        border-radius: 10px;
        cursor: pointer;
        text-align: left;
        font-size: 0.9rem;
        transition: background 0.2s ease;
    }

    .gestion-miembros-pill__option:hover {
        background: #fff0f0; /* Hover rosita */
        color: #f57d76;
    }
    
    .gestion-miembros-pill__option-check {
        color: #f57d76; margin-left: 8px; display: inline-flex; align-items: center; justify-content: center;
    }
    
    .gestion-miembros-pill__wrapper { position: relative; display: inline-flex; }
    .gestion-miembros-actions { display: inline-flex; gap: 0.5rem; flex-wrap: wrap; }

    /* Botón Expulsar */
    .gestion-miembros-action-btn {
        border: 1px solid rgba(245, 125, 118, 0.5);
        background: #ffffff;
        color: #f57d76;
        border-radius: 10px;
        padding: 0.4rem 0.95rem;
        font-weight: 500;
        font-size: 0.88rem;
        font-family: var(--font-primary);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .gestion-miembros-action-btn:hover {
        background: #f57d76;
        color: #ffffff;
        border-color: #f57d76;
        transform: translateY(-1px);
    }
    
    .gestion-miembros-action-btn--danger { border-color: #f57d76; color: #f57d76; }
    .gestion-miembros-action-btn--danger:hover { background: #ffebeb; color: #d32f2f; border-color: #d32f2f; }

    .gestion-miembros-empty, .gestion-miembros-error { text-align: center; padding: 64px 24px; color: #666; }
    .gestion-miembros-loader { display: flex; align-items: center; justify-content: center; padding: 64px 24px; }
    .gestion-miembros-loader span { width: 40px; height: 40px; border-radius: 50%; border: 3px solid rgba(245, 125, 118, 0.3); border-top-color: #f57d76; animation: grupos-lectura-spin 0.9s linear infinite; }

    /* =========================================
       4. MODO OSCURO (SIN CAMBIOS)
       ========================================= */
    
    .dark .gestion-miembros-modal {
        background: #1c1c1e;
        color: #ffffff;
        border-color: rgba(245, 125, 118, 0.3);
    }
    
    .dark .gestion-miembros-modal__header {
        background: #1c1c1e;
        border-bottom-color: rgba(255, 255, 255, 0.08);
    }
    
    .dark .gestion-miembros-modal__title { color: #ffffff; }
    .dark .gestion-miembros-modal__subtitle { color: #ffffff !important; }
    
    .dark .gestion-miembros-modal__close {
        background: rgba(255, 255, 255, 0.06);
        color: #ffffff;
    }
    .dark .gestion-miembros-modal__close:hover { background: rgba(255, 255, 255, 0.15); }
    
    .dark .gestion-miembros-modal__body { background: #1c1c1e; }
    
    /* Tabla oscura */
    .dark .gestion-miembros-table { color: #ffffff; }
    .dark .gestion-miembros-table thead { background: #18181a; border-bottom-color: rgba(245, 125, 118, 0.2); }
    .dark .gestion-miembros-table th { background: #18181a; color: #ffffff !important; }
    .dark .gestion-miembros-table td { background: #1c1c1e; border-bottom-color: rgba(255, 255, 255, 0.05); }
    .dark .gestion-miembros-table tbody tr:hover td { background-color: rgba(255, 255, 255, 0.03); }
    
    /* Textos oscuros */
    .dark .gestion-miembros-name__title { color: #ffffff; }
    .dark .gestion-miembros-name span { color: rgba(245, 245, 247, 0.7); }
    .dark .gestion-miembros-name__status { color: rgba(245, 245, 247, 0.55); }
    
    /* Pills y Menús oscuros */
    .dark .gestion-miembros-pill {
        background: rgba(245, 125, 118, 0.16);
        color: #ffffff;
        border-color: rgba(245, 125, 118, 0.4);
    }
    .dark .gestion-miembros-pill--button { background: transparent; }
    .dark .gestion-miembros-pill--button:hover { background: rgba(245, 125, 118, 0.24); }
    
    .dark .gestion-miembros-pill--button.gestion-miembros-pill--admin {
        background: #f57d76 !important;
        color: #ffffff !important;
        border-color: #f57d76 !important;
    }

    .dark .gestion-miembros-pill--button.gestion-miembros-pill--admin:hover {
        background: #f57d76 !important;
        color: #ffffff !important;
        border-color: #f57d76 !important;
    }
    
    .dark .gestion-miembros-pill--privilegio {
        background: #333333;
        color: #ffffff;
        border-color: #f57d76;
    }
    
    .dark .gestion-miembros-pill__menu {
        background: rgba(20, 20, 24, 0.94);
        border-color: rgba(255, 255, 255, 0.08);
    }
    
    .dark .gestion-miembros-pill__option { color: #f5f5f7; }
    .dark .gestion-miembros-pill__option:hover { background: rgba(245, 125, 118, 0.2); color: #ffffff; }
    
    .dark .gestion-miembros-action-btn {
        background: #333333;
        color: #ffffff;
        border-color: rgba(245, 125, 118, 0.92);
    }
    .dark .gestion-miembros-action-btn:hover {
        background: rgba(245, 125, 118, 0.12);
        color: #ffffff;
    }
    
    .dark .gestion-miembros-empty, .dark .gestion-miembros-error { color: rgba(245, 245, 247, 0.75); }

    body:not(.dark) .gestion-miembros-modal {
        background: #ffffff;
        color: #1c1c1e;
        border: 1px solid rgba(245, 125, 118, 0.3);
    }

    body:not(.dark) .gestion-miembros-modal__title {
        color: #1c1c1e;
    }

    body:not(.dark) .gestion-miembros-modal__subtitle {
        color: #1c1c1e;
    }

    body:not(.dark) .gestion-miembros-name__status {
        color: rgba(245, 245, 247, 0.55);
    }

    body:not(.dark) .gestion-miembros-modal__close {
        background: #ffffff;
        color: #000000;
    }

    body:not(.dark) .gestion-miembros-table thead {
        background: #1c1c1e;
        border-bottom: 1px solid rgba(245, 125, 118, 0.15);
    }

    body:not(.dark) .gestion-miembros-table th {
        color: rgba(245, 245, 247, 0.8);
        border-bottom-color: rgba(245, 125, 118, 0.1);
    }

    body:not(.dark) .gestion-miembros-table td {
        border-bottom-color: rgba(15, 23, 42, 0.06);
    }

    @media (max-width: 720px) {
        .gestion-miembros-table-wrapper {
            display: none !important;
        }
        
        .gestion-miembros-pill__menu--bottom {
            right: 0 !important;
            left: auto !important;
            transform-origin: top right !important;
        }
        
        .gestion-miembros-pill__menu--top {
            right: 0 !important;
            left: auto !important;
            transform-origin: bottom right !important;
        }

        .gestion-miembros-mobile-list {
            display: block !important;
            margin-top: 24px;
        }
    }

    .gestion-miembros-mobile-list {
        display: none;
    }

    @media (min-width: 721px) {
        .gestion-miembros-mobile-list {
            display: none !important;
        }
    }

    .gestion-miembros-mobile-item {
        background: #ffffff;
        border-radius: 16px;
        margin-bottom: 16px;
        overflow: visible;
        transition: all 0.3s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .gestion-miembros-mobile-item__header {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px;
        background: transparent;
        border: none;
        cursor: pointer;
        text-align: left;
    }

    .gestion-miembros-mobile-item__header--no-click {
        cursor: default;
    }

    .gestion-miembros-mobile-item__info {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }

    .gestion-miembros-avatar--mobile {
        width: 48px;
        height: 48px;
        min-width: 48px;
    }

    .gestion-miembros-avatar--mobile img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .gestion-miembros-name--mobile {
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex: 1;
    }

    .gestion-miembros-name__username {
        font-size: 0.875rem;
        color: #666;
        font-weight: 400;
        font-family: var(--font-primary);
    }

    .gestion-miembros-name__title {
        color: #1c1c1e;
        font-weight: 600;
        font-family: var(--font-primary);
    }

    .gestion-miembros-mobile-item__header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .gestion-miembros-mobile-item__role-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        font-size: 0.75rem;
        white-space: nowrap;
        background: #f57d76;
        color: #ffffff;
        border-color: #f57d76;
    }

    .gestion-miembros-pill--compact {
        padding: 4px 10px;
        font-size: 0.75rem;
        white-space: nowrap;
    }

    .gestion-miembros-pill--compact .gestion-miembros-pill__chevron {
        width: 16px;
        height: 16px;
        margin-left: 4px;
    }

    .gestion-miembros-mobile-item__chevron {
        width: 24px;
        height: 24px;
        min-width: 24px;
        color: #1c1c1e;
        transition: transform 0.3s ease;
    }

    .gestion-miembros-mobile-item__chevron--expanded {
        transform: rotate(180deg);
    }

    .gestion-miembros-mobile-item__content {
        padding: 0 16px 16px 16px;
        animation: slideDown 0.3s ease;
        display: block;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .gestion-miembros-mobile-item__section {
        margin-bottom: 16px;
    }

    .gestion-miembros-mobile-item__section:last-child {
        margin-bottom: 0;
    }

    .gestion-miembros-mobile-item__section--row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .gestion-miembros-mobile-item__section-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .gestion-miembros-mobile-item__section--actions {
        margin-top: 8px;
        padding-top: 16px;
        border-top: 1px solid #e5e5e5;
    }

    body:not(.dark) .gestion-miembros-mobile-item__content {
        background: #ffffff;
    }

    .gestion-miembros-mobile-item__label {
        display: block;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #666;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .gestion-miembros-action-btn--mobile {
        width: 100%;
        justify-content: center;
    }

    .dark .gestion-miembros-mobile-item {
        background: #2a2a2c;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    .dark .gestion-miembros-mobile-item__header {
        color: #ffffff;
    }

    .dark .gestion-miembros-name__username {
        color: rgba(245, 245, 247, 0.7);
    }

    .dark .gestion-miembros-mobile-item__chevron {
        color: #ffffff;
    }

    .dark .gestion-miembros-mobile-item__label {
        color: rgba(245, 245, 247, 0.8);
    }

    .dark .gestion-miembros-mobile-item__section--actions {
        border-top-color: rgba(255, 255, 255, 0.05);
    }

    body:not(.dark) .gestion-miembros-mobile-item {
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    body:not(.dark) .gestion-miembros-mobile-item__header {
        color: #1c1c1e;
    }

    body:not(.dark) .gestion-miembros-name__title {
        color: #1c1c1e;
    }

    body:not(.dark) .gestion-miembros-name__username {
        color: #666;
    }

    body:not(.dark) .gestion-miembros-mobile-item__chevron {
        color: #1c1c1e;
    }

    body:not(.dark) .gestion-miembros-mobile-item__label {
        color: #666;
    }

    body:not(.dark) .gestion-miembros-mobile-item__section--actions {
        border-top-color: #e5e5e5;
    }

    body:not(.dark) .gestion-miembros-mobile-item__role-badge {
        color: #ffffff;
    }

    body:not(.dark) .gestion-miembros-mobile-item__content {
        background: #ffffff;
    }

    body:not(.dark) .gestion-miembros-mobile-item__section--row {
        color: #1c1c1e;
    }


    .modal-fade-enter-active,
    .modal-fade-leave-active {
        transition: opacity 0.25s ease;
    }

    .modal-fade-enter-from,
    .modal-fade-leave-to {
        opacity: 0;
    }

    body.modal-open {
        overflow: hidden;
    }

    .crear-grupo-overlay,
    .modificar-grupo-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: clamp(16px, 4vw, 32px);
        z-index: 1050;
        backdrop-filter: blur(2px);
    }

    /* Contenedor Principal del Modal (Blanco) */
    .crear-grupo-modal,
    .modificar-grupo-modal {
        background: #ffffff; /* FONDO BLANCO */
        border-radius: 12px;
        width: min(720px, 100%);
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 32px 80px rgba(0, 0, 0, 0.25);
        border: 1px solid rgba(245, 125, 118, 0.5); /* Borde Rosita */
        color: #1c1c1e; /* Texto Negro */
        display: flex;
        flex-direction: column;
        font-family: var(--font-primary);
    }

    /* Cabecera */
    .crear-grupo-modal__header,
    .modificar-grupo-modal__header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        padding: 24px 24px 20px 24px;
        border-bottom: 1px solid #f0f0f0;
    }

    .crear-grupo-modal__titles h2,
    .modificar-grupo-modal__titles h2 {
        margin: 0 0 6px;
        font-size: 24px;
        font-weight: 600;
        color: #1c1c1e; /* Negro */
        letter-spacing: 0.02em;
    }

    .crear-grupo-modal__titles p,
    .modificar-grupo-modal__titles p {
        margin: 0;
        color: #666666; /* Gris oscuro */
        font-size: 15px;
    }

    .crear-grupo-modal__close,
    .modificar-grupo-modal__close {
        background: transparent;
        border: none;
        color: #1c1c1e; /* X Negra */
        font-size: 28px;
        line-height: 1;
        cursor: pointer;
        padding: 0 4px;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    .crear-grupo-modal__close:hover, 
    .modificar-grupo-modal__close:hover {
        color: #f57d76; /* Hover Rosa */
        transform: scale(1.08);
    }

    /* Cuerpo del Modal */
    .crear-grupo-modal__body,
    .modificar-grupo-modal__body {
        padding: 20px 24px 8px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .crear-grupo-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        color: #1c1c1e;
        font-size: 14px;
    }

    .crear-grupo-field__label {
        font-weight: 500;
    }

    .crear-grupo-field__required {
        color: #f57d76; /* Asterisco Rosa */
    }

    /* INPUTS, TEXTAREAS Y SELECTS (BLANCOS) */
    .crear-grupo-input,
    .crear-grupo-textarea,
    .crear-grupo-select,
    .crear-grupo-form-column .crear-grupo-select { /* Forzamos especificidad */
        background: #ffffff; /* Fondo Blanco */
        border: 1px solid #e0e0e0; /* Borde gris suave */
        border-radius: 12px;
        padding: 12px 16px;
        color: #1c1c1e; /* Letra Negra */
        font-size: 15px;
        font-family: inherit;
        line-height: 1.5;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        width: 100%; /* Asegura ancho completo */
        box-sizing: border-box;
    }

    .crear-grupo-input::placeholder,
    .crear-grupo-textarea::placeholder {
        color: #9ca3af;
        opacity: 1;
    }

    .crear-grupo-input:focus,
    .crear-grupo-textarea:focus,
    .crear-grupo-select:focus,
    .crear-grupo-form-column .crear-grupo-select:focus {
        border-color: #f57d76; /* Foco Rosa */
        box-shadow: 0 0 0 3px rgba(245, 125, 118, 0.2);
    }

    .crear-grupo-textarea {
        resize: vertical;
        min-height: 120px;
    }

    .crear-grupo-dropzone {
        border: 2px dashed rgba(245, 125, 118, 0.45); /* Borde rosa punteado */
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        color: #666666; /* Texto gris */
        background: #f9f9f9; /* Fondo claro */
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 160px; /* Altura forzada */
        position: relative;
    }
    
    .crear-grupo-dropzone:hover {
        background: #fff0f0;
        border-color: #f57d76;
    }

    .crear-grupo-dropzone__input,
    .crear-grupo-dropzone input[type="file"] {
        display: none !important;
        opacity: 0;
        position: absolute;
        width: 1px;
        height: 1px;
    }

    .crear-grupo-dropzone__hint {
        color: #666666;
        font-size: 14px;
        line-height: 1.6;
    }

    .crear-grupo-dropzone__filename {
        margin-top: 12px;
        padding: 8px 16px;
        border-radius: 10px;
        background: #eeeeee;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #1c1c1e;
        font-weight: 500;
        z-index: 2; 
    }

    .crear-grupo-dropzone--preview {
        padding: 0; /* Sin padding para que la foto llene todo */
        overflow: hidden;
        border-style: solid; /* Borde sólido cuando hay foto */
    }

    .crear-grupo-dropzone__preview {
        width: 100%;
        height: 100%;
        position: absolute;
        inset: 0;
    }

    .crear-grupo-dropzone__preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .crear-grupo-dropzone__overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        opacity: 0;
        transition: opacity 0.2s ease;
        pointer-events: none;
    }

    .crear-grupo-dropzone--has-image:hover .crear-grupo-dropzone__overlay {
        opacity: 1;
    }


    .dark .crear-grupo-dropzone {
        background: rgba(37, 37, 39, 0.6);
        color: #cfcfcf;
        border-color: rgba(245, 125, 118, 0.45);
    }
    
    .dark .crear-grupo-dropzone:hover {
        background: rgba(37, 37, 39, 0.8);
    }

    .dark .crear-grupo-dropzone__hint {
        color: #cfcfcf;
    }

    .dark .crear-grupo-dropzone__filename {
        background: rgba(60, 60, 63, 0.9);
        color: #f5f5f7;
    }

    .crear-grupo-form-column {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 12px;
    }

    .crear-grupo-form-column .form-group {
        display: flex;
        flex-direction: column;
    }

    .crear-grupo-modal__footer,
    .modificar-grupo-modal__footer {
        padding: 12px 24px 24px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: #f9f9f9; /* Gris muy claro */
        border-top: 1px solid #f0f0f0;
    }

    /* Botones */
    .crear-grupo-btn {
        border-radius: 12px;
        padding: 12px 24px;
        font-size: 15px;
        font-weight: 600;
        font-family: var(--font-primary);
        border: none;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .crear-grupo-btn--ghost {
        background: #e4e4e7; /* Botón cancelar gris */
        color: #1c1c1e;
    }

    .crear-grupo-btn--ghost:hover {
        background: #d4d4d8;
    }

    .crear-grupo-btn--primary {
        background: #f57d76;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(245, 125, 118, 0.25);
    }

    .crear-grupo-btn--primary:hover {
        background: #ff8e87;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(245, 125, 118, 0.35);
    }

    
    .dark .crear-grupo-modal,
    .dark .modificar-grupo-modal {
        background: #1c1c1e; /* Fondo oscuro */
        color: #ffffff;
        border-color: rgba(245, 125, 118, 0.3);
    }

    .dark .crear-grupo-modal__header,
    .dark .modificar-grupo-modal__header {
        border-bottom-color: rgba(255, 255, 255, 0.07);
    }

    .dark .crear-grupo-modal__titles h2,
    .dark .modificar-grupo-modal__titles h2 {
        color: #ffffff;
    }

    .dark .crear-grupo-modal__titles p,
    .dark .modificar-grupo-modal__titles p {
        color: #cfcfcf;
    }

    .dark .crear-grupo-modal__close, 
    .dark .modificar-grupo-modal__close {
        color: #f5f5f7;
    }

    .dark .crear-grupo-field {
        color: #f5f5f7;
    }

    /* Inputs oscuros */
    .dark .crear-grupo-input,
    .dark .crear-grupo-textarea,
    .dark .crear-grupo-select,
    .dark .crear-grupo-form-column .crear-grupo-select {
        background: #252527;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #ffffff;
    }

    .dark .crear-grupo-input::placeholder,
    .dark .crear-grupo-textarea::placeholder {
        color: #cfcfcf;
    }

    .dark .crear-grupo-dropzone {
        background: rgba(37, 37, 39, 0.6);
        color: #cfcfcf;
        border-color: rgba(245, 125, 118, 0.45);
    }

    .dark .crear-grupo-dropzone__filename {
        background: rgba(37, 37, 39, 0.9);
        color: #f5f5f7;
    }

    .dark .crear-grupo-modal__footer, 
    .dark .modificar-grupo-modal__footer {
        background: rgba(28, 28, 30, 0.85);
        border-top-color: rgba(255, 255, 255, 0.05);
    }

    .dark .crear-grupo-btn--ghost {
        background: #252527;
        color: #f5f5f7;
    }
    
    .dark .crear-grupo-btn--ghost:hover {
        background: #343437;
    }

    @keyframes grupos-lectura-spin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes grupos-lectura-skeleton {
        0% {
            transform: translateX(-100%);
        }
        50% {
            transform: translateX(0%);
        }
        100% {
            transform: translateX(100%);
        }
    }
    .swal2-container .swal2-popup.swal2-toast {
      background: #f57d76 !important;
      color: #fff !important;
      --swal2-background: #f57d76;
      --swal2-title-color: #fff;
      --swal2-html-container-color: #fff;
      --swal2-icon-color: #fff;
    }
    .swal2-container .swal2-popup.swal2-toast .swal2-title,
    .swal2-container .swal2-popup.swal2-toast .swal2-html-container {
          color: #fff !important;
    }
    .swal2-container .swal2-popup.swal2-toast .swal2-icon {
      border-color: rgba(255,255,255,.5) !important;
    }
    .swal2-container .swal2-popup.swal2-toast .swal2-success-ring,
    .swal2-container .swal2-popup.swal2-toast .swal2-success-circular-line-left,
    .swal2-container .swal2-popup.swal2-toast .swal2-success-circular-line-right {
      border-color: transparent !important;
      background: transparent !important;
    }
    .swal2-container .swal2-popup.swal2-toast .swal2-success-line-tip,
    .swal2-container .swal2-popup.swal2-toast .swal2-success-line-long {
      background: #fff !important;
      stroke: #fff !important;
    }
    .swal2-container .swal2-popup.swal2-toast .swal2-x-mark-line-left,
    .swal2-container .swal2-popup.swal2-toast .swal2-x-mark-line-right {
      background: #fff !important;
    }
    
    .swal2-container .swal2-popup.swal2-toast .swal2-timer-progress-bar {
      background: rgba(255, 255, 255, 0.6) !important;
    }
    
    .swal2-container .swal2-popup.swal2-toast .swal2-timer-progress-bar-container {
      background: rgba(255, 255, 255, 0.2) !important;
    }

    .swal2-popup.swal2-small {
       background: #ffffff !important;         
       color: #222222 !important;
       padding: 1.75rem 2.25rem 1.75rem !important; 
       width: 420px !important;
       max-width: calc(100% - 32px) !important;
       border-radius: 16px !important;
       border: 1px solid rgba(245, 125, 118, 0.6) !important; 
       box-shadow: 0 18px 45px rgba(0, 0, 0, 0.35) !important;
    }


    .swal2-popup.swal2-small .swal2-title {
       margin-bottom: 0.75rem !important;
       padding-top: 0 !important;
       font-size: 1.3rem !important;
       line-height: 1.25 !important;
       color: #111111 !important;
    }
    .swal2-popup.swal2-small .swal2-html-container {
       margin-bottom: 1.25rem !important;
       font-size: 0.95rem !important;
       line-height: 1.5;
       color: #444444 !important;
    }

    body.dark .swal2-popup.swal2-small,
    .dark .swal2-popup.swal2-small {
       background: #1f1f1f !important;
       color: #f5f5f7 !important;
       border-color: rgba(245, 125, 118, 0.6) !important;
   }

    body.dark .swal2-popup.swal2-small .swal2-title,
    .dark .swal2-popup.swal2-small .swal2-title,
    body.dark .swal2-popup.swal2-small .swal2-html-container,
    .dark .swal2-popup.swal2-small .swal2-html-container {
       color: #ffffff !important;                
    }

   .swal2-popup.swal2-small .swal2-actions {
       margin-top: 0.5rem !important;
       flex-direction: column !important;
       gap: 0.5rem !important;
   }

   .swal2-popup.swal2-small .swal2-confirm,
   .swal2-popup.swal2-small .swal2-cancel {
       width: 100% !important;
       margin: 0 !important;
       padding: 0.7rem 1.2rem !important;
       font-size: 1rem !important;
       font-weight: 600 !important;
       border-radius: 10px !important;
    }

   .swal2-popup.swal2-small .swal2-confirm {
       background-color: #f57d76 !important;
       border: none !important;
       color: #ffffff !important;
    }

   .swal2-popup.swal2-small .swal2-cancel {
       background-color: #6c757d !important;
       border: none !important;
       color: #ffffff !important;
    }

   .swal2-container.swal2-gestion-miembros-expulsar {
       z-index: 20000 !important;
   }
    .grupos-lectura__feed-section {
        margin-top: 64px;
        padding-top: 32px;
        border-top: 1px solid #e5e5e5;
    }
    .dark .grupos-lectura__feed-section {
        border-color: rgba(255, 255, 255, 0.08);
    }

    .grupos-lectura__feed-title {
        font-size: 18px; 
        font-weight: 600;
        margin-bottom: 24px;
        color: #1c1c1e;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dark .grupos-lectura__feed-title {
        color: #ffffff;
    }
    .feed-wrapper {
        margin-bottom: 32px;
        position: relative;
        width: 100%;
    }

    .feed-big-card {
        background-color: #18181b; 
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        padding: 24px;
        position: relative;
    }
    .feed-context {
        display: flex; align-items: center; gap: 8px;
        font-size: 13px; color: #9ca3af;
        margin-bottom: 16px; padding-left: 4px;
    }
    .feed-context svg { color: #f57d76; }
    .feed-group-link { font-weight: 600; color: #fff; cursor: pointer; }
    .feed-group-link:hover { text-decoration: underline; color: #f57d76; }


    .feed-single-share {
        display: flex; align-items: center; gap: 10px;
        margin-bottom: 16px; padding-left: 4px;
        font-size: 14px; color: #ccc;
    }
    .feed-tiny-avatar {
        width: 24px; height: 24px; border-radius: 50%; object-fit: cover;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .feed-share-text strong { color: #fff; font-weight: 600; }
    .feed-share-link { color: #fff; font-weight: 600; cursor: pointer; }
    .feed-share-link:hover { color: #f57d76; text-decoration: underline; }

    .feed-pill-container {
        margin-bottom: 16px; display: flex; padding-left: 2px;
    }
    .feed-shared-pill {
        display: inline-flex; align-items: center; gap: 8px;
        background-color: rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        padding: 6px 16px;
        font-size: 13px; font-weight: 500; color: #e5e5e5;
        cursor: pointer; transition: background 0.2s ease; user-select: none;
    }
    .feed-shared-pill:hover { background-color: rgba(255, 255, 255, 0.15); color: #fff; }
    .feed-shared-pill svg { color: #f57d76; }

    .feed-context-social {
        display: flex; align-items: center; gap: 10px;
        margin-bottom: 16px; padding-left: 4px;
        font-size: 13px; color: #9ca3af;
    }
    .feed-context-star { color: #f57d76; filter: drop-shadow(0 0 4px rgba(245, 125, 118, 0.4)); }

    .feed-article-embed {
        background-color: #252526; 
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 16px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .feed-article-embed:hover {
        border-color: #f57d76; 
        background-color: #2a2a2c;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }


    .feed-post-header { display: flex; justify-content: space-between; margin-bottom: 12px; }
    .feed-author { display: flex; align-items: center; gap: 10px; }
    .feed-author img { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; background: #333; }
    .feed-author-meta { display: flex; flex-direction: column; line-height: 1.2; }
    .feed-author-meta .name { font-size: 14px; font-weight: 600; color: #fff; }
    .feed-author-meta .date { font-size: 12px; color: #888; }
    
.feed-category-tag {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    color: #f57d76;
    background: rgba(245, 125, 118, 0.1);
    display: inline-flex;      
    align-items: center;    
    justify-content: center;   
    line-height: 1;           
    padding: 6px 10px;
    border-radius: 8px;
    height: fit-content;   
}

    .feed-post-title { font-size: 16px; font-weight: 700; color: #fff; margin: 0 0 8px 0; line-height: 1.4; }
    .feed-post-text { font-size: 14px; line-height: 1.6; color: #ccc; margin: 0; }
    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }


    .feed-actions-row {
        display: flex; align-items: center; gap: 16px;
        margin-top: 16px; padding-left: 4px;
    }
    .feed-action-btn {
        background: none; border: none; padding: 0;
        display: flex; align-items: center; gap: 6px;
        font-size: 14px; color: #888; cursor: pointer; transition: color 0.2s;
    }
    .feed-action-btn:hover { color: #fff; }

    .feed-thread-area { margin-top: 16px; cursor: pointer; }
    .thread-divider { height: 1px; background: rgba(255, 255, 255, 0.08); width: 100%; margin-bottom: 12px; }
    .thread-content { display: flex; align-items: center; gap: 8px; color: #f57d76; font-size: 13px; font-weight: 600; }
    .thread-content span {
        font-size: 13px !important;
    }
    .thread-muted { color: #666; font-weight: 400; font-size: 13px; margin-left: 4px; }
    .feed-comments-thread { margin-top: 16px; }
    .thread-header { margin-bottom: 12px; }
    .comments-list { max-height: 600px; overflow-y: auto; }
    .comment-item:last-child { border-bottom: none !important; }
    .feed-comments-thread .body__comentario {
        font-size: 13px !important;
        color: #cfcfcf !important;
        line-height: 1.5 !important;
    }
    .feed-comments-thread .body__comentario * {
        font-size: 13px !important;
    }
    .feed-comments-thread .comment-item .comment-author-name {
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #fff !important;
    }
    .feed-comments-thread .comment-item {
        padding: 12px 16px !important;
    }
    .feed-comments-thread .comment-item .comment-author-name {
        margin-bottom: 4px !important;
    }
    .feed-comments-thread .thread-header span {
        font-size: 13px !important;
    }
    .shares-overlay {
        position: fixed; inset: 0;
        background: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(2px);
        display: flex; align-items: center; justify-content: center;
        z-index: 2000;
    }

    .shares-modal {
        background: #18181b;
        width: 100%; max-width: 480px;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        overflow: hidden;
        animation: modalPop 0.3s ease;
    }

    .shares-header {
        display: flex; justify-content: space-between; align-items: center;
        padding: 16px 24px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .shares-header h3 { margin: 0; font-size: 18px; color: #fff; font-weight: 700; }
    
    .shares-close {
        background: rgba(255,255,255,0.1); border: none; color: #ccc;
        width: 32px; height: 32px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.2s;
    }
    .shares-close:hover { background: rgba(245, 125, 118, 0.2); color: #f57d76; }

    .shares-body {
        max-height: 400px; overflow-y: auto;
        padding: 0;
    }

    /* Lista de Usuarios */
    .shares-list { list-style: none; padding: 0; margin: 0; }
    
    .shares-item {
        display: flex; align-items: center; gap: 14px;
        padding: 14px 24px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        transition: background 0.2s;
    }
    .shares-item:hover { background: rgba(255, 255, 255, 0.03); }

    .shares-avatar {
        width: 44px; height: 44px; border-radius: 50%; object-fit: cover;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .shares-info { display: flex; flex-direction: column; flex: 1; }
    .shares-name { color: #fff; font-weight: 600; font-size: 15px; }
    .shares-action { color: #999; font-size: 13px; }
    
    .shares-time { color: #666; font-size: 13px; }

    @keyframes modalPop {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .feed-popular-wrapper {
        display: inline-flex; align-items: center; position: relative;
        margin-bottom: 16px; padding-left: 4px; cursor: default;
    }
    .feed-popular-star {
        color: #f57d76; width: 22px; height: 22px;
        filter: drop-shadow(0 0 6px rgba(245, 125, 118, 0.5));
    }
    .feed-popular-tooltip {
        visibility: hidden; opacity: 0;
        position: absolute; left: 30px; top: 50%; transform: translateY(-50%);
        background-color: #1f1f1f; border: 1px solid rgba(255,255,255,0.1);
        color: #fff; padding: 6px 12px; border-radius: 8px;
        font-size: 13px; font-weight: 500; white-space: nowrap;
        box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        transition: opacity 0.2s; z-index: 10;
    }
    .feed-popular-wrapper:hover .feed-popular-tooltip {
        visibility: visible; opacity: 1;
    }
    /* Caja de comentarios Inline */
.feed-inline-comments {
    margin-top: 16px;
    padding: 16px;
    background: rgba(0, 0, 0, 0.2);
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.05);
    animation: fadeIn 0.2s ease-in-out;
}
.feed-comment-input {
    width: 100%;
    background: transparent;
    border: none;
    color: #fff;
    font-size: 14px;
    resize: none;
    outline: none;
    min-height: 40px;
}
.feed-comment-input::placeholder { color: rgba(255, 255, 255, 0.4); }
.feed-comment-footer {
    display: flex; justify-content: flex-end; margin-top: 8px;
}
.feed-btn-send {
    background: #f57d76; color: #fff; border: none;
    padding: 4px 8px !important; border-radius: 20px; font-size: 8px; font-weight: 600;
    cursor: pointer; display: inline-flex; align-items: center; gap: 3px;
}
.feed-btn-send:disabled { opacity: 0.5; cursor: not-allowed; }

/* --- Ajuste específico para el Feed dentro del Detalle de Grupo --- */
.grupo-detalle__publicaciones-lista .feed-wrapper {
    max-width: 90%; /* Ajusta este % si las quieres más o menos anchas */
    margin-left: auto;
    margin-right: auto;
    width: 100%;
}

/* Opcional: Si quieres que en móviles sí ocupen todo el ancho */
@media (max-width: 768px) {
    .grupo-detalle__publicaciones-lista .feed-wrapper {
        max-width: 100%;
    }
}
@keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }


/* =========================================
       FEED DE PUBLICACIONES (MODO CLARO)
       ========================================= */

    /* 1. TARJETA GRANDE (CONTENEDOR EXTERNO) */
    body:not(.dark) .feed-big-card {
        background-color: #F2EFE6; /* Fondo Beige suave */
        border: 2px solid rgba(245, 125, 118, 0.5); /* Borde Rosita más grueso */
        box-shadow: 0 8px 24px rgba(245, 125, 118, 0.15); /* Sombra suave */
        color: #1c1c1e;
    }

    /* 2. TEXTOS DE CABECERA Y CONTEXTO (Quién compartió, etc.) */
    body:not(.dark) .feed-context,
    body:not(.dark) .feed-single-share,
    body:not(.dark) .feed-share-text,
    body:not(.dark) .feed-share-text strong,
    body:not(.dark) .feed-group-link {
        color: #444444;
    }
    
    body:not(.dark) .feed-group-link:hover,
    body:not(.dark) .feed-share-link:hover {
        color: #f57d76;
    }

    body:not(.dark) .feed-share-link {
        color: #1c1c1e;
    }

    /* 3. LA PUBLICACIÓN COMPARTIDA (TARJETA INTERNA) */
    /* Aquí hacemos que sea BLANCA para que resalte sobre el beige */
    body:not(.dark) .feed-article-embed {
        background-color: #ffffff; /* Blanco limpio */
        border: 1px solid rgba(245, 125, 118, 0.2);
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }

    body:not(.dark) .feed-article-embed:hover {
        border-color: #f57d76;
        background-color: #ffffff;
        transform: translateY(-2px);
    }

    /* 4. TEXTOS DENTRO DE LA PUBLICACIÓN */
    body:not(.dark) .feed-author-meta .name {
        color: #1c1c1e;
    }
    
    body:not(.dark) .feed-author-meta .date {
        color: #666666;
    }

    body:not(.dark) .feed-post-title {
        color: #1c1c1e;
    }

    body:not(.dark) .feed-post-text {
        color: #444444;
    }

    /* 5. BOTONES DE ACCIÓN (Like, Comentar) */
    body:not(.dark) .feed-action-btn {
        color: #666666;
    }
    
    body:not(.dark) .feed-action-btn:hover {
        color: #1c1c1e;
    }

    /* 6. PILDORAS (Etiquetas y "Amigos compartieron") */
    body:not(.dark) .feed-shared-pill {
        background-color: rgba(255, 255, 255, 0.6);
        border: 1px solid rgba(245, 125, 118, 0.3);
        color: #1c1c1e;
    }
    
    body:not(.dark) .feed-shared-pill:hover {
        background-color: #ffffff;
    }
    
    /* 7. ÁREA DE COMENTARIOS (Input) */
    body:not(.dark) .feed-inline-comments {
        background-color: rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    body:not(.dark) .feed-comment-input {
        color: #1c1c1e;
    }
    
    body:not(.dark) .feed-comment-input::placeholder {
        color: #888;
    }

/* OVERLAY */
.grupo-eliminar-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(3px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px; 
    z-index: 2000;
    overflow-y: auto; 
}

/* MODAL */
.grupo-eliminar-modal {
    background: #18181b;
    width: 100%;
    max-width: 480px;
    border-radius: 16px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    overflow: hidden;
    animation: modalPop 0.3s ease;
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 40px);
}

/* HEADER */
.grupo-eliminar-modal__header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    flex-shrink: 0;
}

.grupo-eliminar-modal__title {
    margin: 0;
    font-size: 18px;
    color: #fff;
    font-weight: 700;
}

/* CLOSE BUTTON */
.grupo-eliminar-close {
    background: rgba(255,255,255,0.1); 
    border: none; 
    color: #ccc;
    width: 32px;
    height: 32px; 
    border-radius: 50%;
    display: flex; 
    align-items: center; 
    justify-content: center;
    cursor: pointer; 
    transition: all 0.2s;
    flex-shrink: 0;
}
.grupo-eliminar-close:hover {
    background: rgba(245, 125, 118, 0.2); 
    color: #f57d76;
}

/* BODY */
.grupo-eliminar-modal__body {
    padding: 16px 20px;
    overflow-y: auto;
    flex: 1; 
}
.grupo-eliminar-modal__body p {
    font-size: 16px;
    color: #e4e4e7;
    line-height: 1.5;
    margin-bottom: 10px;
}

@media (max-width: 480px) {
    .grupo-eliminar-modal__body p {
        font-size: 17px;
        line-height: 1.55;
    }
}

@media (max-width: 360px) {
    .grupo-eliminar-modal__body p {
        font-size: 16px;
    }
}
.grupo-eliminar-modal__error {
    color: #f57d76;
    margin-top: 12px;
    font-size: 14px;
}

/* FOOTER */
.grupo-eliminar-modal__footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 16px 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    flex-shrink: 0;
}

/* BUTTONS */
.grupo-eliminar-modal__cancel-btn {
    background: rgba(255,255,255,0.1);
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    color: #ccc;
    cursor: pointer;
    transition: 0.2s;
}
.grupo-eliminar-modal__cancel-btn:hover {
    background: rgba(255,255,255,0.15);
}

.grupo-eliminar-modal__delete-btn {
    background: #f57d76;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    color: #fff;
    cursor: pointer;
    transition: 0.2s;
}
.grupo-eliminar-modal__delete-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.grupo-eliminar-modal__delete-btn:hover:not(:disabled) {
    background: #e36b65;
}

/* ANIMACIÓN */
@keyframes modalPop {
    0% { transform: scale(0.92); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}


</style>

<main id="vue-grupos-lectura" class="grupos-lectura" v-cloak>
    <!-- Menú lateral -->
    <div class="layout-challenges">
        <aside class="menu-lateral-container">
            <?php include_once $ref_rel . "menu-lateral.php"; ?>
        </aside>
    <main class="contenido-challenges">
        <section class="grupos-lectura__header">
            <div class="grupos-lectura__top">
                <div class="grupos-lectura__title">
                    <div class="grupos-lectura__title-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                    </div>
                    <h1>Grupos de Lectura</h1>
                </div>
                <div class="grupos-lectura__actions">
                    <div class="grupos-lectura__search">
                        <span class="grupos-lectura__search-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-3.5-3.5"></path></svg>
                        </span>
                        <input type="search" placeholder="Buscar grupos..." v-model="terminoBusqueda">
                    </div>
                    <button type="button" class="grupos-lectura__create" @click="openCrearGrupo">
                        <span>+</span> Crear grupo
                    </button>
                </div>
            </div>
            <nav class="grupos-lectura__tabs">
                <button class="grupos-lectura__tab" :class="{'grupos-lectura__tab--active': activeTab === 'Para ti'}" :aria-pressed="activeTab === 'Para ti'" type="button" @click="selectTab('Para ti')">Para ti</button>
                <button class="grupos-lectura__tab" :class="{'grupos-lectura__tab--active': activeTab === 'Mis grupos'}" :aria-pressed="activeTab === 'Mis grupos'" type="button" @click="selectTab('Mis grupos')">Mis grupos</button>
                <button class="grupos-lectura__tab" :class="{'grupos-lectura__tab--active': activeTab === 'Categorías'}" :aria-pressed="activeTab === 'Categorías'" type="button" @click="selectTab('Categorías')">Categorías</button>
            </nav>
            <span class="grupos-lectura__divider"></span>
        </section>
        <template v-if="grupoSeleccionado">
            <section class="grupos-lectura__content grupo-detalle" role="region" aria-live="polite" tabindex="-1" ref="groupDetailCard" @keydown.esc="closeGroupDetail">
                <div class="grupo-detalle__banner" :style="selectedGroupBannerStyle">
                    <div class="grupo-detalle__hero-inner">
                        <div class="grupo-detalle__hero-top">
                            <button type="button" class="grupo-detalle__volver" @click="closeGroupDetail" aria-label="Volver">
                                <span aria-hidden="true">←</span> Volver
                            </button>
                            <span class="grupo-detalle__categoria" v-if="grupoSeleccionado.categoria_nombre">{{ grupoSeleccionado.categoria_nombre }}</span>
                        </div>

                        <div v-if="canEditSelectedGroup" class="grupo-detalle__options" ref="groupOptions" @click.stop @keydown.esc.stop.prevent="closeGroupOptionsMenu">
                            <button type="button" class="grupo-detalle__options-trigger" :aria-expanded="groupOptionsMenuOpen ? 'true' : 'false'" aria-haspopup="true" title="Opciones del grupo" @click.stop="toggleGroupOptionsMenu">
                                <span class="sr-only">Opciones</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.8"></circle><circle cx="12" cy="12" r="1.8"></circle><circle cx="19" cy="12" r="1.8"></circle></svg>
                            </button>
                            <transition name="grupo-detalle-options">
                                <ul v-if="groupOptionsMenuOpen" class="grupo-detalle__options-menu" role="menu">
                                    <li role="none"><button type="button" class="grupo-detalle__options-item" role="menuitem" ref="groupOptionsFirstItem" @click="onSelectGroupOption('edit')">Modificar grupo</button></li>
                                    <li role="none"><button type="button" class="grupo-detalle__options-item" role="menuitem" @click="onSelectGroupOption('manage-members')">Gestionar miembros</button></li>
                                    <li role="none"><button type="button" class="grupo-detalle__options-item" role="menuitem" @click="onSelectGroupOption('delete')">Eliminar grupo</button></li>
                                </ul>
                            </transition>
                        </div>

                        <div class="grupo-detalle__hero-content">
                            <header class="grupo-detalle__info">
                                <h1 class="grupo-detalle__title">{{ grupoSeleccionado.nombre_grupo }}</h1>
                                <p class="grupo-detalle__description" v-if="grupoSeleccionado.descripcion">{{ grupoSeleccionado.descripcion }}</p>
                                <div class="grupo-detalle__meta">
                                    <span class="grupo-detalle__meta-item grupo-detalle__meta-item--link" role="button" tabindex="0" @click="mostrarModalMiembros(grupoSeleccionado.id_grupo)">
                                        <svg class="grupo-detalle__meta-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                        {{ formattedSelectedGroupMembers }} miembros
                                    </span>
                                    <span class="grupo-detalle__meta-item grupo-detalle__meta-item--muted" v-if="grupoSeleccionado.privacidad">
                                        • Grupo {{ grupoSeleccionado.privacidad === 'privado' ? 'privado' : 'público' }}
                                    </span>
                                </div>
                            </header>
                        </div>
                    </div>
                </div>
                <div v-if="solicitudesPendientesParaAdmin" class="grupo-detalle__solicitudes-banner" role="alert">
                    <span>Tienes {{ solicitudesPendientesParaAdmin.count === 1 ? '1 solicitud pendiente' : solicitudesPendientesParaAdmin.count + ' solicitudes pendientes' }} para unirte al grupo.</span>
                    <a href="#" @click.prevent="verSolicitudesGrupo">Ver solicitudes</a>
                </div>
                <div class="grupo-detalle__acciones">
                    <button 
                        v-if="selectedGroupCanCreatePost"
                        type="button" 
                        class="grupo-detalle__btn grupo-detalle__btn--primary"
                        @click="crearPublicacionEnGrupo">
                        <svg class="grupo-detalle__btn-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true">
                            <path d="M7.6,77.8C4.7,80.7,3,84.7,3,88.9V97h8.1c4.2,0,8.2-1.6,11.1-4.6L74.6,40L60,25.4L7.6,77.8z M93.9,6.1c-4-4-10.5-4-14.6,0c0,0,0,0,0,0L65.6,19.8l14.6,14.6l13.8-13.8C98,16.6,98,10.1,93.9,6.1C93.9,6.1,93.9,6.1,93.9,6.1z"/>
                        </svg>
                        Crear publicación
                    </button>
                    <button 
                        v-if="selectedGroupLeaveButtonVisible"
                        type="button" 
                        class="grupo-detalle__btn grupo-detalle__btn--ghost"
                        @click="handleSelectedGroupLeave"
                        :disabled="selectedGroupLeaveButtonDisabled">
                        <span v-if="selectedGroupLeaveButtonDisabled" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px; margin-right: 8px;"></span>
                        <svg v-else class="grupo-detalle__btn-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14.5 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h8.5"></path>
                            <path d="M10 12h11"></path>
                            <path d="M16 8l5 4-5 4"></path>
                        </svg>
                        {{ selectedGroupLeaveButtonText }}
                    </button>
                    <button 
                        v-else-if="selectedGroupJoinButtonVisible"
                        type="button" 
                        class="grupo-detalle__btn grupo-detalle__btn--ghost"
                        @click="handleSelectedGroupJoin"
                        :disabled="selectedGroupLeaveButtonDisabled">
                        <span v-if="selectedGroupLeaveButtonDisabled" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px; margin-right: 8px;"></span>
                        <svg v-else class="grupo-detalle__btn-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <line x1="19" y1="8" x2="19" y2="14"></line>
                            <line x1="22" y1="11" x2="16" y2="11"></line>
                        </svg>
                        Unirse al grupo
    </button>
    </div>

    <section class="grupo-detalle__publicaciones">
        <h2 class="grupo-detalle__publicaciones-title">
            Publicaciones recientes 
            <span v-if="!publicacionesGrupoLoading && publicacionesGrupo.length > 0">
                ({{ publicacionesGrupo.length }})
            </span>
        </h2>

        <!-- Estado: cargando -->
        <div
            v-if="publicacionesGrupoLoading"
            class="grupo-detalle__placeholder-post"
            style="text-align: center; color: #f5d776;"
        >
            <span
                class="crear-grupo-btn__spinner"
                style="width: 20px; height: 20px; border-width: 3px; border-top-color: #f5d776; margin-bottom: 10px;"
            ></span>
            <p style="margin: 0; color: #cfcfcf; font-size: 15px;">
                Cargando publicaciones...
            </p>
        </div>

        <!-- Estado: error o vacío -->
        <div
            v-else-if="publicacionesGrupoError || publicacionesGrupo.length === 0"
            class="grupo-detalle__placeholder-post"
            style="text-align: center;"
        >
            <p class="grupo-detalle__placeholder-post-text" style="margin: 0; font-size: 15px;">
                {{ publicacionesGrupoError || 'Aún no hay artículos compartidos en este grupo.' }}
            </p>
        </div>

        <!-- Estado: lista de publicaciones -->
    <div
        v-else
        class="grupo-detalle__publicaciones-lista"
        style="display: flex; flex-direction: column; gap: 20px; width: 100%;"
    >
        <article 
            v-for="(post, indice) in publicacionesGrupo" 
            :key="'pub-grupo-' + post.id" 
            class="feed-wrapper"
        >
            <div class="feed-big-card">
                
                <div class="feed-article-embed" @click="irAArticulo(post)">
                    <div class="feed-post-header">
                        <div class="feed-author">
                            <img :src="post.author.fotoPerfil" alt="Avatar">
                            <div class="feed-author-meta">
                                <span class="name">{{ post.author.nombre }}</span>
                                <span class="date">{{ formatRelativeTime(post.fecha_publicacion) }}</span>
                            </div>
                        </div>
                        <span v-if="post.categoria" class="feed-category-tag">
                            {{ post.categoria.nombre_categoria }}
                        </span>
                    </div>

                    <h3 class="feed-post-title">{{ post.titulo }}</h3>
                    <p class="feed-post-text line-clamp-3">
                        {{ stripHtml(post.contenido) }}
                    </p>
                </div> 
    <div class="feed-actions-row">
                    <button 
                        class="feed-action-btn" 
                        @click.stop="toggleLikeGrupo(post)"
                        :style="{ color: post.isLike ? '#f57d76' : '#888' }"
                        title="Me gusta"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" 
                            :fill="post.isLike ? 'currentColor' : 'none'" 
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        {{ post.likes }}
                    </button>

                    <button 
                        v-if="puedoComentar" 
                        class="feed-action-btn" 
                        @click.stop="toggleComentarios(post)"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 0-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 0 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                        </svg>
                        {{ post.comentarios }} respuestas
                    </button>

                    <span 
                        v-else 
                        class="feed-action-btn" 
                        style="cursor: default; color: #555; pointer-events: none;"
                        title="Solo lectura"
                    >
                        {{ post.comentarios }} respuestas
                    </span>
                    
                    <div style="flex:1"></div>
                </div>

    <div v-if="post.mostrarComentarios" class="feed-inline-comments" @click.stop>
        
        <textarea 
            v-if="puedoComentar"
            :ref="'inputComentario_' + post.id"
            v-model="post.nuevoComentario"
            class="feed-comment-input"
            placeholder="Escribe una respuesta en este grupo..."
            rows="2"
            @keydown.enter.ctrl.exact="enviarComentarioInline(post)"
        ></textarea>

        <div v-else class="feed-comment-input" style="color: #888; font-style: italic; padding: 10px 0;">
            Solo lectura: No tienes permisos para comentar en este grupo.
        </div>

        <div class="feed-comment-footer" v-if="puedoComentar">
            <button 
                class="feed-btn-send" 
                @click="enviarComentarioInline(post)"
                :disabled="post.enviandoComentario || !post.nuevoComentario.trim()"
            >
                <span v-if="post.enviandoComentario">...</span>
                <span v-else style="font-size: 13px !important;">Responder</span>
                <svg v-if="!post.enviandoComentario" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
        </div>
    </div>

                <div class="feed-thread-area" v-if="post.comentarios > 0 && !post.mostrarComentarios && !post.mostrarHiloComentarios" @click.stop="irAlHilo(post)">
                    <div class="thread-divider"></div>
                    <div class="thread-content">
                        <span style="display:flex;align-items:center;gap:6px;font-size:13px;">
                            Ver hilo completo ({{ post.comentarios }})
                        </span>
                    </div>
                </div>

                <div v-if="post.mostrarHiloComentarios" class="feed-comments-thread" @click.stop>
                    <div class="thread-divider"></div>
                    <div class="thread-header" @click.stop="irAlHilo(post)" style="cursor: pointer; padding: 12px 0;">
                        <span style="display:flex;align-items:center;gap:6px;color:#f57d76;font-weight:600;font-size:13px;">
                            Ocultar discusión ({{ post.comentarios }})
                        </span>
                    </div>
                    
                    <div v-if="post.cargandoComentarios" style="padding: 20px; text-align: center; color: #888;">
                        Cargando comentarios...
                    </div>
                    
                    <div v-else-if="post.comentariosHilo.length === 0" style="padding: 20px; text-align: center; color: #888;">
                        No hay comentarios aún.
                    </div>
                    
                    <div v-else class="comments-list" style="padding: 0;">
                        <div v-for="comentario in post.comentariosHilo" :key="'comentario-' + comentario.ID" class="comment-item" style="padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <div style="display: flex; gap: 12px;">
                                <img :src="resolveMemberAvatar(comentario.FOTO_PERFIL) || '/assets/images/perfil-1.png'" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                <div style="flex: 1;">
                                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                        <span class="comment-author-name" style="font-size: 13px !important; font-weight: 600 !important; color: #fff !important;">{{ comentario.NOMBRE || comentario.USUARIO }}</span>
                                        <span v-if="comentario.VERIFICADO" style="color: #f57d76; font-size: 13px !important;">•</span>
                                        <span style="color: #888; font-size: 12px !important;">{{ formatRelativeTime(comentario.FECHA_CREACION) }}</span>
                                    </div>
                                    <div class="body__comentario" v-html="comentario.CONTENIDO" style="color: #cfcfcf !important; line-height: 1.5 !important; font-size: 13px !important;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </article>
    </div>
    </section>
    </section>


            <transition name="modal-fade">
                <div
                    v-if="modalMiembrosVisible"
                    class="grupo-miembros-overlay"
                    @click.self="closeMiembrosModal"
                >
                    <section
                        class="grupo-miembros-modal"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="grupo-miembros-titulo"
                        tabindex="-1"
                        ref="miembrosModal"
                        @keydown.esc="closeMiembrosModal"
                    >
                        <header class="grupo-miembros-modal__header">
                            <span class="grupo-miembros-modal__icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </span>
                            <div class="grupo-miembros-modal__header-content">
                                <h2 class="grupo-miembros-modal__title" id="grupo-miembros-titulo">
                                    Miembros ({{ miembrosAceptados.length }})
                                </h2>
                                <div
                                    class="grupo-miembros-tabs"
                                    v-if="mostrarMiembrosTabs"
                                    role="tablist"
                                    aria-label="Tabs de miembros"
                                >
                                    <button
                                        type="button"
                                        class="grupo-miembros-tabs__button"
                                        :class="{ 'grupo-miembros-tabs__button--active': miembrosModalTab === 'miembros' }"
                                        @click="setMiembrosModalTab('miembros')"
                                        :aria-pressed="miembrosModalTab === 'miembros'"
                                    >
                                        Miembros ({{ miembrosAceptados.length }})
                                    </button>
                                    <button
                                        type="button"
                                        class="grupo-miembros-tabs__button"
                                        :class="{ 'grupo-miembros-tabs__button--active': miembrosModalTab === 'solicitudes' }"
                                        @click="setMiembrosModalTab('solicitudes')"
                                        :aria-pressed="miembrosModalTab === 'solicitudes'"
                                    >
                                        Solicitudes ({{ miembrosPendientes.length }})
                                    </button>
                                </div>
                            </div>
                        </header>
                        <section class="grupo-miembros-modal__body" role="presentation">
                            <div v-if="miembrosModalLoading" class="grupo-miembros-modal__loader">
                                <span class="grupo-miembros-modal__spinner" aria-label="Cargando miembros"></span>
                            </div>
                            <p v-else-if="miembrosModalError" class="grupo-miembros-modal__error">{{ miembrosModalError }}</p>
                            <template v-else>
                                <template v-if="miembrosModalTab === 'miembros'">
                                    <p v-if="!miembrosAceptados.length" class="grupo-miembros-modal__empty">
                                        Aún no hay integrantes aceptados en este grupo.
                                    </p>
                                    <ul v-else class="grupo-miembros-list" role="list">
                                        <li
                                            v-for="miembro in miembrosAceptados"
                                            :key="miembro.id_membresia"
                                            class="grupo-miembros-list__item"
                                        >
                                            <div class="grupo-miembros-list__avatar" aria-hidden="true">
                                                <img
                                                    v-if="resolveMemberAvatar(miembro.foto_perfil)"
                                                    :src="resolveMemberAvatar(miembro.foto_perfil)"
                                                    :alt="'Foto de ' + (miembro.nombre_usuario || miembro.nombre || 'miembro')"
                                                    loading="lazy"
                                                >
                                                <img
                                                    v-else
                                                    src="./assets/images/perfil_cuadrado.svg"
                                                    :alt="'Foto de ' + (miembro.nombre_usuario || miembro.nombre || 'miembro')"
                                                    loading="lazy"
                                                >
                                            </div>
                                            <div class="grupo-miembros-list__info">
                                                <span class="grupo-miembros-list__name">{{ miembro.nombre_usuario || miembro.nombre || 'Miembro sin nombre' }}</span>
                                                <span class="grupo-miembros-list__username">{{ miembro.username || '—' }}</span>
                                            </div>
                                            <div class="grupo-miembros-list__meta">
                                                <div class="grupo-miembros-list__badges">
                                                    <span class="grupo-miembros-badge grupo-miembros-badge--role">{{ miembro.rol || 'miembro' }}</span>
                                                    <span class="grupo-miembros-badge grupo-miembros-badge--state">{{ miembro.estado || 'aceptado' }}</span>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </template>
                                <template v-else>
                                    <p v-if="!miembrosPendientes.length" class="grupo-miembros-modal__empty">
                                        No hay solicitudes pendientes en este momento.
                                    </p>
                                    <ul v-else class="grupo-miembros-list" role="list">
                                        <li
                                            v-for="miembro in miembrosPendientes"
                                            :key="miembro.id_membresia"
                                            class="grupo-miembros-list__item"
                                        >
                                            <div class="grupo-miembros-list__avatar" aria-hidden="true">
                                                <img
                                                    v-if="resolveMemberAvatar(miembro.foto_perfil)"
                                                    :src="resolveMemberAvatar(miembro.foto_perfil)"
                                                    :alt="'Foto de ' + (miembro.nombre_usuario || miembro.nombre || 'miembro')"
                                                    loading="lazy"
                                                >
                                                <img
                                                    v-else
                                                    src="./assets/images/perfil_cuadrado.svg"
                                                    :alt="'Foto de ' + (miembro.nombre_usuario || miembro.nombre || 'miembro')"
                                                    loading="lazy"
                                                >
                                            </div>
                                            <div class="grupo-miembros-list__info">
                                                <span class="grupo-miembros-list__name">{{ miembro.nombre_usuario || miembro.nombre || 'Miembro sin nombre' }}</span>
                                                <span class="grupo-miembros-list__username">{{ miembro.username || '—' }}</span>
                                            </div>
                                            <div class="grupo-miembros-list__meta">
                                                <div class="grupo-miembros-list__actions" v-if="canManageSolicitudes">
                                                    <button
                                                        type="button"
                                                        class="grupos-lectura__card-action grupos-lectura__card-action--primary"
                                                        @click="updateMemberStatus(miembro, 'aceptado')"
                                                        :disabled="isMemberActionLoading(miembro)"
                                                    >
                                                        <span v-if="isMemberActionLoading(miembro)" class="grupo-miembros-list__action-spinner" aria-hidden="true"></span>
                                                        <span v-else>Aceptar</span>
                                                    </button>
                                                    <button
                                                        type="button"
                                                        class="grupos-lectura__card-action grupos-lectura__card-action--ghost"
                                                        @click="updateMemberStatus(miembro, 'rechazado')"
                                                        :disabled="isMemberActionLoading(miembro)"
                                                    >
                                                        <span v-if="isMemberActionLoading(miembro)" class="grupo-miembros-list__action-spinner" aria-hidden="true"></span>
                                                        <span v-else>Rechazar</span>
                                                    </button>
                                                </div>
                                                <span
                                                    v-else
                                                    class="grupo-miembros-badge grupo-miembros-badge--pending-placeholder"
                                                >
                                                    Solicitud pendiente
                                                </span>
                                            </div>
                                        </li>
                                    </ul>
                                </template>
                            </template>
                        </section>
                        <footer class="grupo-miembros-modal__footer">
                            <button type="button" class="grupo-miembros-modal__close-btn" @click="closeMiembrosModal">
                                Cerrar
                            </button>
                        </footer>
                    </section>
                </div>
            </transition>
        </template>
        <section class="grupos-lectura__content grupos-lectura__lista" v-else-if="isTodosGruposActive">
            <header class="grupos-lectura__lista-header">
                <span class="grupos-lectura__lista-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                </span>
                <div class="grupos-lectura__categorias-text">
                    <h2 class="grupos-lectura__categorias-title">Explora por categorías</h2>
                    <p class="grupos-lectura__categorias-subtitle">Descubre comunidades según tus géneros literarios favoritos.</p>
                </div>
            </header>

            <div v-if="todosGruposLoading" class="grupos-lectura__grid grupos-lectura__grid--skeleton">
                <article
                    v-for="n in 6"
                    :key="'todos-grupos-skeleton-' + n"
                    class="grupos-lectura__card grupos-lectura__card--skeleton">
                    <div class="grupos-lectura__skeleton-avatar"></div>
                    <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--title"></div>
                    <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--text"></div>
                    <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--text"></div>
                    <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--meta"></div>
                </article>
            </div>

            <div v-else-if="todosGruposError" class="grupos-lectura__state grupos-lectura__state--error">
                <p>{{ todosGruposError }}</p>
                <button type="button" class="grupos-lectura__again" @click="fetchTodosGrupos(true)">
                    Reintentar
                </button>
            </div>

                <div v-else-if="todosGrupos.length === 0" class="grupos-lectura__empty">
                <div class="grupos-lectura__empty-icon" aria-hidden="true">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                </div>
                <h3>No hay grupos de lectura disponibles por el momento.</h3>
                <p>Vuelve más tarde para descubrir nuevas comunidades.</p>
            </div>

            <div v-else class="grupos-lectura__grid">
                <template v-if="gruposParaTiFiltrados.length > 0">
                    <article
                        class="grupos-lectura__card"
                        v-for="group in gruposParaTiFiltrados"
                        :key="group.id_grupo"
                        role="button"
                        tabindex="0"
                        :aria-label="group.nombre_grupo"
                        @click="onOpenGroup(group)"
                        @keydown.enter.prevent="onOpenGroup(group)"
                        @keydown.space.prevent="onOpenGroup(group)">
                        
                        <div class="grupos-lectura__card-banner" v-if="resolveBannerUrl(group.banner_url)">
                            <img :src="resolveBannerUrl(group.banner_url)" :alt="'Banner de ' + (group.nombre_grupo || 'grupo')" loading="lazy">
                            <div class="grupos-lectura__badge-stack">
                                <span class="grupos-lectura__badge-privacy" :class="{'grupos-lectura__badge-privacy--private': group.privacidad === 'privado'}" aria-hidden="true">
                                    {{ group.privacidad === 'privado' ? 'Privado' : 'Público' }}
                                </span>
                            </div>
                            <div class="grupos-lectura__badge-stack grupos-lectura__badge-stack--right" v-if="group.categoria_nombre">
                                <span class="grupos-lectura__badge-category" aria-hidden="true">{{ group.categoria_nombre }}</span>
                            </div>
                        </div>
            
                        <div class="grupos-lectura__card-header">
                            <h3 class="grupos-lectura__title">{{ group.nombre_grupo }}</h3>
                        </div>
                        <p class="grupos-lectura__description" v-if="group.descripcion">{{ group.descripcion }}</p>
            
                        <div class="grupos-lectura__meta">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <span>{{ formatMembers(group.num_miembros) }} miembros</span>
                        </div>

                        <div class="grupos-lectura__card-actions">

                            <template v-if="!group.estado_miembro_actual">
                                <button
                                    v-if="group.privacidad === 'publico'"
                                    type="button"
                                    class="grupos-lectura__card-action grupos-lectura__card-action--primary"
                                    @click.stop="onJoinGroup(group)"
                                    :disabled="joinGroupLoading[group.id_grupo]"
                                    style="font-size: 14px;">
                                    
                                    <span v-if="joinGroupLoading[group.id_grupo]" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px;"></span>
                                    <span v-else>Unirse</span>
                                </button>
                                <button
                                    v-else
                                    type="button"
                                    class="grupos-lectura__card-action grupos-lectura__card-action--primary"
                                    @click.stop="onRequestJoinGroup(group)"
                                    :disabled="joinGroupLoading[group.id_grupo]"
                                    style="font-size: 14px;">
                                    
                                    <span v-if="joinGroupLoading[group.id_grupo]" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px;"></span>
                                    <span v-else>Solicitar unirse</span>
                                </button>
                            </template>
                            
                            <button
                                v-else-if="group.estado_miembro_actual === 'aceptado'"
                                type="button"
                                class="grupos-lectura__card-action grupos-lectura__card-action--ghost"
                                @click.stop="onLeaveGroup(group)"
                                :disabled="joinGroupLoading[group.id_grupo]"
                                style="font-size: 14px; border-color: #f87171; color: #f87171;"> <span v-if="joinGroupLoading[group.id_grupo]" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px;"></span>
                                <span v-else>Salir del grupo</span>
                            </button>
                            
                            <button
                                v-else-if="group.estado_miembro_actual === 'pendiente'"
                                type="button"
                                class="grupos-lectura__card-action grupos-lectura__card-action--cancel"
                                @click.stop="onLeaveGroup(group)"
                                :disabled="joinGroupLoading[group.id_grupo]"
                                style="font-size: 14px;">
                                <span v-if="joinGroupLoading[group.id_grupo]" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px;"></span>
                                <span v-else>Cancelar solicitud</span>
                            </button>
                        
                        </div>
                    </article>
                </template>
                <div v-else class="grupos-lectura__empty grupos-lectura__empty--search-result">
                    <h3>No se encontraron resultados</h3>
                    <p>Intenta con otras palabras clave.</p>
                </div>
            </div>
        </section>
        <section class="grupos-lectura__content grupos-lectura__misgrupos" v-else-if="isMisGruposActive">
            <header class="grupos-lectura__misgrupos-header">
                <span class="grupos-lectura__misgrupos-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    </svg>
                </span>
                <h2 class="grupos-lectura__misgrupos-title">
                    Mis grupos <span class="grupos-lectura__misgrupos-count">({{ misGrupos.length }})</span>
                </h2>
            </header>

            <div v-if="misGruposLoading" class="grupos-lectura__grid grupos-lectura__grid--skeleton">
                <article
                    v-for="n in 6"
                    :key="'mis-grupos-skeleton-' + n"
                    class="grupos-lectura__card grupos-lectura__card--skeleton">
                    <div class="grupos-lectura__skeleton-avatar"></div>
                    <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--title"></div>
                    <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--text"></div>
                    <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--meta"></div>
                </article>
            </div>

            <div v-else-if="misGruposError" class="grupos-lectura__state grupos-lectura__state--error">
                <p>{{ misGruposError }}</p>
                <button type="button" class="grupos-lectura__again" @click="fetchMisGrupos(true)">
                    Reintentar
                </button>
            </div>

    <div v-else-if="misGrupos.length === 0" class="grupos-lectura__empty">
                <div class="grupos-lectura__empty-icon" aria-hidden="true">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 3H5a2 2 0 0 0-2 2v3"></path>
                        <path d="M16 3h3a2 2 0 0 1 2 2v3"></path>
                        <path d="M3 16v3a2 2 0 0 0 2 2h3"></path>
                        <path d="M21 16v3a2 2 0 0 1-2 2h-3"></path>
                        <rect x="8" y="8" width="8" height="8" rx="2"></rect>
                    </svg>
                </div>
                <h3>Aún no tienes grupos de lectura.</h3>
                <p>¡Comienza uno nuevo!</p>
                <button type="button" class="grupos-lectura__create" @click="openCrearGrupo">
                    <span>+</span> Crear grupo
                </button>
            </div>

            <div v-else class="grupos-lectura__grid">
                <template v-if="misGruposFiltrados.length > 0">
                    <article
                        class="grupos-lectura__card"
                        v-for="group in misGruposFiltrados"
                        :key="group.id_grupo"
                        role="button"
                        tabindex="0"
                        :aria-label="group.nombre_grupo"
                        @click="onOpenGroup(group)"
                        @keydown.enter.prevent="onOpenGroup(group)"
                        @keydown.space.prevent="onOpenGroup(group)">
                        <div class="grupos-lectura__card-banner" v-if="resolveBannerUrl(group.banner_url)">
                            <img :src="resolveBannerUrl(group.banner_url)" :alt="'Banner de ' + (group.nombre_grupo || 'grupo')" loading="lazy">
                            <div class="grupos-lectura__badge-stack">
                                <span class="grupos-lectura__badge-privacy" :class="{'grupos-lectura__badge-privacy--private': group.privacidad === 'privado'}" aria-hidden="true">
                                    {{ group.privacidad === 'privado' ? 'Privado' : 'Público' }}
                                </span>
                            </div>
                            <div class="grupos-lectura__badge-stack grupos-lectura__badge-stack--right" v-if="group.categoria_nombre">
                                <span class="grupos-lectura__badge-category" aria-hidden="true">{{ group.categoria_nombre }}</span>
                            </div>
                        </div>
                        <div class="grupos-lectura__card-banner grupos-lectura__card-banner--fallback" v-else>
                            <span class="grupos-lectura__card-fallback">{{ groupInitial(group.nombre_grupo) }}</span>
                            <div class="grupos-lectura__badge-stack">
                                <span class="grupos-lectura__badge-privacy" :class="{'grupos-lectura__badge-privacy--private': group.privacidad === 'privado'}" aria-hidden="true">
                                    {{ group.privacidad === 'privado' ? 'Privado' : 'Público' }}
                                </span>
                            </div>
                            <div class="grupos-lectura__badge-stack grupos-lectura__badge-stack--right" v-if="group.categoria_nombre">
                                <span class="grupos-lectura__badge-category" aria-hidden="true">{{ group.categoria_nombre }}</span>
                            </div>
                        </div>
                        <div class="grupos-lectura__card-header">
                            <h3 class="grupos-lectura__title">{{ group.nombre_grupo }}</h3>
                        </div>
                        <p class="grupos-lectura__description" v-if="group.descripcion">{{ group.descripcion }}</p>
                        <div class="grupos-lectura__meta">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <span>{{ formatMembers(group.num_miembros) }} miembros</span>
                        </div>
                        <div class="grupos-lectura__card-actions">
                            <button
                                type="button"
                                class="grupos-lectura__card-action"
                                :class="getMisGrupoActionVariant(group)"
                                @click.stop="handleMisGrupoAction(group)"
                                :disabled="isMisGrupoActionDisabled(group)">
                                {{ getMisGrupoActionLabel(group) }}
                            </button>
                        </div>
                    </article>
                </template>
                <div v-else class="grupos-lectura__empty grupos-lectura__empty--search-result">
                    <h3>No se encontraron resultados</h3>
                    <p>Ninguno de tus grupos coincide con la búsqueda.</p>
                </div>
            </div>
            <div class="grupos-lectura__feed-section" v-if="misGrupos.length > 0"> <h3 class="grupos-lectura__feed-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f57d76" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    Publicaciones recientes de tus grupos
                </h3>

                <div v-if="feedGlobalLoading" class="gestion-miembros-loader">
                    <span aria-hidden="true"></span>
                </div>

                <div v-else-if="feedGlobalError" class="modificar-grupo-modal__error" style="text-align: center;">
                    {{ feedGlobalError }}
                    <button type="button" class="modificar-grupo-modal__reset" @click="fetchFeedGlobal()">Reintentar</button>
                </div>

                <div v-else-if="feedGlobal.length === 0" class="grupos-lectura__empty" style="background: transparent; border: 1px dashed rgba(255,255,255,0.1);">
                    <p>No hay actividad reciente en tus grupos.</p>
                </div>

    <div v-else>
        <article 
            v-for="(post, idx) in feedGlobal" 
            :key="'feed-global-' + post.id + '-' + (post.grupo_origen?.id || idx)" 
            class="feed-wrapper"
        >
            <div class="feed-big-card">
                
                <div class="feed-context" v-if="post.header_info.type === 'NORMAL'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 2.1l4 4-4 4"/><path d="M3 12.2v-2a4 4 0 0 1 4-4h12.8M7 21.9l-4-4 4-4"/><path d="M21 11.8v2a4 4 0 0 1-4 4H4.2"/></svg>
                    <span>
                        Compartido en <span class="feed-group-link" @click.stop="onOpenGroup(post.grupo_origen.id)">{{ post.grupo_origen.nombre }}</span>
                    </span>
                </div>

    <div class="feed-single-share" v-else-if="post.header_info.type === 'AMIGO_UNICO'">
                <img :src="resolveMemberAvatar(post.header_info.data.foto_amigo)" class="feed-tiny-avatar" alt="Amigo">
                <span class="feed-share-text">
                    <strong>{{ post.header_info.data.nombre_amigo || 'Un amigo' }}</strong> 
                    ha compartido este blogui en 
                    <span class="feed-share-link" @click.stop="onOpenGroup(post.grupo_origen.id)">{{ post.grupo_origen.nombre }}</span>
                </span>
            </div>

                <div class="feed-pill-container" v-else-if="post.header_info.type === 'VARIOS_AMIGOS'">
                    <div class="feed-shared-pill" @click.stop="verUsuariosCompartieron(post)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span>{{ post.header_info.data.total }} amigos compartieron</span>
                    </div>
                </div>

    <div class="feed-popular-wrapper" v-else-if="post.header_info.type === 'POPULAR'">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="feed-popular-star">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <div class="feed-popular-tooltip">
                    Muchas personas han compartido este blogui
                </div>
            </div>


                <div class="feed-article-embed" @click="irAArticulo(post)">
                    <div class="feed-post-header">
                        <div class="feed-author">
                            <img :src="post.author.fotoPerfil" alt="Avatar">
                            <div class="feed-author-meta">
                                <span class="name">{{ post.author.nombre }}</span>
                                <span class="date">{{ formatRelativeTime(post.fecha_publicacion) }}</span>
                            </div>
                        </div>
                        <span v-if="post.categoria" class="feed-category-tag">
                            {{ post.categoria.nombre_categoria }}
                        </span>
                    </div>

                    <h3 class="feed-post-title">{{ post.titulo }}</h3>
                    <p class="feed-post-text line-clamp-3">
                        {{ stripHtml(post.contenido) }}
                    </p>
                </div> 

    <div class="feed-actions-row">
        <button 
            class="feed-action-btn" 
            @click.stop="toggleLikeGrupo(post)"
            :style="{ color: post.isLike ? '#f57d76' : '#888' }"
            title="Me gusta"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" 
                :fill="post.isLike ? 'currentColor' : 'none'" 
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
            </svg>
            {{ post.likes }}
        </button>

        <button class="feed-action-btn" @click.stop="toggleComentarios(post)">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 0-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 0 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
            </svg>
            {{ post.comentarios }} respuestas
        </button>
        
        <div style="flex:1"></div>
    </div>

    <div v-if="post.mostrarComentarios" class="feed-inline-comments" @click.stop>
        <textarea 
            :ref="'inputComentario_' + post.id"
            v-model="post.nuevoComentario"
            class="feed-comment-input"
            placeholder="Escribe una respuesta en este grupo..."
            rows="2"
            @keydown.enter.ctrl.exact="enviarComentarioInline(post)"
        ></textarea>
        <div class="feed-comment-footer">
            <button 
                class="feed-btn-send" 
                @click="enviarComentarioInline(post)"
                :disabled="post.enviandoComentario || !post.nuevoComentario.trim()"
            >
                <span v-if="post.enviandoComentario">...</span>
                <span v-else style="font-size: 13px !important;">Responder</span>
                <svg v-if="!post.enviandoComentario" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            </button>
        </div>
    </div>

    <div class="feed-thread-area" v-if="post.comentarios > 0 && !post.mostrarComentarios && !post.mostrarHiloComentarios" @click.stop="irAlHilo(post)">
        <div class="thread-divider"></div>
        <div class="thread-content">
            <span style="display:flex;align-items:center;gap:6px;font-size:13px;">
                Ver hilo completo ({{ post.comentarios }})
            </span>
        </div>
    </div>

    <div v-if="post.mostrarHiloComentarios" class="feed-comments-thread" @click.stop>
        <div class="thread-divider"></div>
        <div class="thread-header" @click.stop="irAlHilo(post)" style="cursor: pointer; padding: 12px 0;">
            <span style="display:flex;align-items:center;gap:6px;color:#f57d76;font-weight:600;font-size:13px;">
                Ocultar discusión ({{ post.comentarios }})
            </span>
        </div>
        
        <div v-if="post.cargandoComentarios" style="padding: 20px; text-align: center; color: #888;">
            Cargando comentarios...
        </div>
        
        <div v-else-if="post.comentariosHilo.length === 0" style="padding: 20px; text-align: center; color: #888;">
            No hay comentarios aún.
        </div>
        
        <div v-else class="comments-list" style="padding: 0;">
            <div v-for="comentario in post.comentariosHilo" :key="'comentario-' + comentario.ID" class="comment-item" style="padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.05);">
                <div style="display: flex; gap: 12px;">
                    <img :src="comentario.FOTO_PERFIL ? (global_reposerver + '/public/' + comentario.FOTO_PERFIL) : '/assets/images/perfil-1.png'" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    <div style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span class="comment-author-name" style="font-size: 13px !important; font-weight: 600 !important; color: #fff !important;">{{ comentario.NOMBRE || comentario.USUARIO }}</span>
                            <span v-if="comentario.VERIFICADO" style="color: #f57d76; font-size: 13px !important;">•</span>
                            <span style="color: #888; font-size: 12px !important;">{{ formatRelativeTime(comentario.FECHA_CREACION) }}</span>
                        </div>
                        <div class="body__comentario" v-html="comentario.CONTENIDO" style="color: #cfcfcf !important; line-height: 1.5 !important; font-size: 13px !important;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

            </div>
        </article>
    </div>

            </div>
            
        </section>
        <section class="grupos-lectura__content grupos-lectura__categorias" v-else-if="isCategoriasActive">
            <header class="grupos-lectura__categorias-header">
                <span class="grupos-lectura__categorias-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 3H3v7h7z"></path>
                        <path d="M21 3h-7v7h7z"></path>
                        <path d="M21 14h-7v7h7z"></path>
                        <path d="M10 14H3v7h7z"></path>
                    </svg>
                </span>
                <div class="grupos-lectura__categorias-text">
                    <h2 class="grupos-lectura__categorias-title">Explora por categorías</h2>
                    <p class="grupos-lectura__categorias-subtitle">Descubre comunidades según tus géneros literarios favoritos.</p>
                </div>
            </header>

            <div v-if="categoriasLoading" class="grupos-lectura__categorias-grid grupos-lectura__categorias-grid--skeleton">
                <article
                    v-for="n in categoriasSkeletonCount"
                    :key="'categoria-skeleton-' + n"
                    class="categoria-card categoria-card--skeleton"
                    aria-hidden="true">
                    <div class="categoria-card__skeleton-icon"></div>
                    <div class="categoria-card__skeleton-title"></div>
                </article>
            </div>

            <div v-else-if="categoriasError" class="grupos-lectura__state grupos-lectura__state--error">
                <p>{{ categoriasError }}</p>
                <button type="button" class="grupos-lectura__again" @click="fetchCategories(true)">
                    Reintentar
                </button>
            </div>

            <div v-else-if="categorias.length === 0" class="grupos-lectura__empty">
                <div class="grupos-lectura__empty-icon" aria-hidden="true">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5c-1.1 0-2-.9-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                </div>
                <h3>Aún no hay categorías disponibles.</h3>
                <p>Pronto podrás explorar nuevos temas y géneros.</p>
            </div>

            <div v-else-if="!isCategoriaSelected">
                <div v-if="categoriasFiltradas.length === 0" class="grupos-lectura__empty grupos-lectura__empty--search-result">
                    <h3>No se encontraron categorías</h3>
                    <p>No se encontraron categorías que coincidan con tu búsqueda.</p>
                </div>
                <div v-else class="grupos-lectura__categorias-grid" role="list">
                    <article
                        class="categoria-card"
                        v-for="categoria in categoriasFiltradas"
                        :key="categoria.id"
                        role="listitem"
                        tabindex="0"
                        :aria-label="'Categoría ' + (categoria.nombre || 'sin nombre')"
                        @click="selectCategoria(categoria)"
                        @keydown.enter.prevent="selectCategoria(categoria)"
                        @keydown.space.prevent="selectCategoria(categoria)"
                        style="cursor: pointer;">
                        <div class="categoria-card__media" :class="{'categoria-card__media--fallback': !categoria.imagenUrl}">
                            <img
                                v-if="categoria.imagenUrl"
                                :src="categoria.imagenUrl"
                                :alt="'Ícono de ' + (categoria.nombre || 'categoría')"
                                loading="lazy"
                                @error="handleCategoryImageError(categoria)">
                            <span v-else>{{ categoria.inicial }}</span>
                        </div>
                        <h3 class="categoria-card__title">{{ categoria.nombre }}</h3>
                    </article>
                </div>
            </div>
            <div v-else-if="isCategoriaSelected" class="grupos-lectura__categorias-grupos" ref="gruposPorCategoriaSection">
                <header class="grupos-lectura__categorias-header">
                    <button type="button" class="grupo-detalle__volver" @click="volverACategorias" aria-label="Volver a categorías">
                        <span aria-hidden="true">←</span>
                        Volver
                    </button>
                    <div class="grupos-lectura__categorias-text">
                        <h2 class="grupos-lectura__categorias-title">{{ categoriaSeleccionada.nombre }}</h2>
                        <p class="grupos-lectura__categorias-subtitle">{{ gruposPorCategoriaFiltrados.length }} {{ gruposPorCategoriaFiltrados.length === 1 ? 'grupo disponible' : 'grupos disponibles' }}</p>
                    </div>
                </header>
                <div v-if="todosGruposLoading" class="grupos-lectura__grid grupos-lectura__grid--skeleton">
                    <article
                        v-for="n in 6"
                        :key="'categoria-grupos-skeleton-' + n"
                        class="grupos-lectura__card grupos-lectura__card--skeleton">
                        <div class="grupos-lectura__skeleton-avatar"></div>
                        <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--title"></div>
                        <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--text"></div>
                        <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--text"></div>
                        <div class="grupos-lectura__skeleton-line grupos-lectura__skeleton-line--meta"></div>
                    </article>
                </div>
                <div v-else-if="gruposPorCategoria.length === 0" class="grupos-lectura__empty">
                    <div class="grupos-lectura__empty-icon" aria-hidden="true">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                    </div>
                    <h3>No hay grupos en esta categoría</h3>
                    <p>Aún no se han creado grupos para {{ categoriaSeleccionada.nombre }}.</p>
                </div>
                <div v-else-if="gruposPorCategoriaFiltrados.length === 0 && isBusquedaGruposCategoriaActiva" class="grupos-lectura__empty grupos-lectura__empty--search-result">
                    <h3>No se encontraron grupos</h3>
                    <p>No se encontraron grupos en esta categoría que coincidan con tu búsqueda.</p>
                </div>
                <div v-else class="grupos-lectura__grid">
                    <article
                        class="grupos-lectura__card"
                        v-for="group in gruposPorCategoriaFiltrados"
                        :key="'categoria-grupo-' + group.id_grupo"
                        role="button"
                        tabindex="0"
                        :aria-label="group.nombre_grupo"
                        @click="onOpenGroup(group)"
                        @keydown.enter.prevent="onOpenGroup(group)"
                        @keydown.space.prevent="onOpenGroup(group)">
                        
                        <div class="grupos-lectura__card-banner" v-if="resolveBannerUrl(group.banner_url)">
                            <img :src="resolveBannerUrl(group.banner_url)" :alt="'Banner de ' + (group.nombre_grupo || 'grupo')" loading="lazy">
                            <div class="grupos-lectura__badge-stack">
                                <span class="grupos-lectura__badge-privacy" :class="{'grupos-lectura__badge-privacy--private': group.privacidad === 'privado'}" aria-hidden="true">
                                    {{ group.privacidad === 'privado' ? 'Privado' : 'Público' }}
                                </span>
                            </div>
                            <div class="grupos-lectura__badge-stack grupos-lectura__badge-stack--right" v-if="group.categoria_nombre">
                                <span class="grupos-lectura__badge-category" aria-hidden="true">{{ group.categoria_nombre }}</span>
                            </div>
                        </div>
            
                        <div class="grupos-lectura__card-header">
                            <h3 class="grupos-lectura__title">{{ group.nombre_grupo }}</h3>
                        </div>
                        <p class="grupos-lectura__description" v-if="group.descripcion">{{ group.descripcion }}</p>
            
                        <div class="grupos-lectura__meta">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <span>{{ formatMembers(group.num_miembros) }} miembros</span>
                        </div>

                        <div class="grupos-lectura__card-actions">

                            <template v-if="!group.estado_miembro_actual">
                                <button
                                    v-if="group.privacidad === 'publico'"
                                    type="button"
                                    class="grupos-lectura__card-action grupos-lectura__card-action--primary"
                                    @click.stop="onJoinGroup(group)"
                                    :disabled="joinGroupLoading[group.id_grupo]"
                                    style="font-size: 14px;">
                                    
                                    <span v-if="joinGroupLoading[group.id_grupo]" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px;"></span>
                                    <span v-else>Unirse</span>
                                </button>
                                <button
                                    v-else
                                    type="button"
                                    class="grupos-lectura__card-action grupos-lectura__card-action--primary"
                                    @click.stop="onRequestJoinGroup(group)"
                                    :disabled="joinGroupLoading[group.id_grupo]"
                                    style="font-size: 14px;">
                                    
                                    <span v-if="joinGroupLoading[group.id_grupo]" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px;"></span>
                                    <span v-else>Solicitar unirse</span>
                                </button>
                            </template>
                            
                            <button
                                v-else-if="group.estado_miembro_actual === 'aceptado'"
                                type="button"
                                class="grupos-lectura__card-action grupos-lectura__card-action--ghost"
                                @click.stop="onLeaveGroup(group)"
                                :disabled="joinGroupLoading[group.id_grupo]"
                                style="font-size: 14px; border-color: #f87171; color: #f87171;"> <span v-if="joinGroupLoading[group.id_grupo]" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px;"></span>
                                <span v-else>Salir del grupo</span>
                            </button>
                            
                            <button
                                v-else-if="group.estado_miembro_actual === 'pendiente'"
                                type="button"
                                class="grupos-lectura__card-action grupos-lectura__card-action--cancel"
                                @click.stop="onLeaveGroup(group)"
                                :disabled="joinGroupLoading[group.id_grupo]"
                                style="font-size: 14px;">
                                <span v-if="joinGroupLoading[group.id_grupo]" class="crear-grupo-btn__spinner" style="width: 14px; height: 14px; border-width: 2px;"></span>
                                <span v-else>Cancelar solicitud</span>
                            </button>
                        
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="grupos-lectura__content grupos-lectura__content--placeholder" v-else-if="isActiveTabInDevelopment">
            <p class="grupos-lectura__status">En desarrollo</p>
        </section>
        <transition name="modal-fade">
            <div v-if="modalMiembrosVisible" class="grupo-miembros-overlay" @click.self="closeMiembrosModal">
                <section class="grupo-miembros-modal" role="dialog" aria-modal="true" ref="miembrosModal" @keydown.esc="closeMiembrosModal">
                    <header class="grupo-miembros-modal__header">
                        <span class="grupo-miembros-modal__icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
                        <div class="grupo-miembros-modal__header-content">
                            <h2 class="grupo-miembros-modal__title">Miembros ({{ miembrosAceptados.length }})</h2>
                            <div class="grupo-miembros-tabs" v-if="mostrarMiembrosTabs">
                                <button type="button" class="grupo-miembros-tabs__button" :class="{ 'grupo-miembros-tabs__button--active': miembrosModalTab === 'miembros' }" @click="setMiembrosModalTab('miembros')">Miembros ({{ miembrosAceptados.length }})</button>
                                <button type="button" class="grupo-miembros-tabs__button" :class="{ 'grupo-miembros-tabs__button--active': miembrosModalTab === 'solicitudes' }" @click="setMiembrosModalTab('solicitudes')">Solicitudes ({{ miembrosPendientes.length }})</button>
                            </div>
                        </div>
                    </header>
                    <section class="grupo-miembros-modal__body">
                        <div v-if="miembrosModalLoading" class="grupo-miembros-modal__loader"><span class="grupo-miembros-modal__spinner"></span></div>
                        <p v-else-if="miembrosModalError" class="grupo-miembros-modal__error">{{ miembrosModalError }}</p>
                        <template v-else>
                            <template v-if="miembrosModalTab === 'miembros'">
                                <p v-if="!miembrosAceptados.length" class="grupo-miembros-modal__empty">No hay integrantes aún.</p>
                                <ul v-else class="grupo-miembros-list">
                                    <li v-for="m in miembrosAceptados" :key="m.id_membresia" class="grupo-miembros-list__item">
                                        <div class="grupo-miembros-list__avatar">
                                            <img v-if="resolveMemberAvatar(m.foto_perfil)" :src="resolveMemberAvatar(m.foto_perfil)">
                                            <img v-else src="./assets/images/perfil_cuadrado.svg">
                                        </div>
                                        <div class="grupo-miembros-list__info"><span class="grupo-miembros-list__name">{{ m.nombre_usuario || 'Miembro' }}</span><span class="grupo-miembros-list__username">{{ m.username || '—' }}</span></div>
                                        <div class="grupo-miembros-list__meta"><span class="grupo-miembros-badge grupo-miembros-badge--role">{{ m.rol }}</span></div>
                                    </li>
                                </ul>
                            </template>
                            <template v-else>
                                <p v-if="!miembrosPendientes.length" class="grupo-miembros-modal__empty">No hay solicitudes.</p>
                                <ul v-else class="grupo-miembros-list">
                                    <li v-for="m in miembrosPendientes" :key="m.id_membresia" class="grupo-miembros-list__item">
                                        <div class="grupo-miembros-list__avatar">
                                            <img v-if="resolveMemberAvatar(m.foto_perfil)" :src="resolveMemberAvatar(m.foto_perfil)">
                                            <img v-else src="./assets/images/perfil_cuadrado.svg">
                                        </div>
                                        <div class="grupo-miembros-list__info"><span class="grupo-miembros-list__name">{{ m.nombre_usuario }}</span></div>
                                        <div class="grupo-miembros-list__meta">
                                            <div class="grupo-miembros-list__actions">
                                                <button type="button" class="grupos-lectura__card-action grupos-lectura__card-action--primary" @click="updateMemberStatus(m, 'aceptado')" :disabled="isMemberActionLoading(m)">Aceptar</button>
                                                <button type="button" class="grupos-lectura__card-action grupos-lectura__card-action--ghost" @click="updateMemberStatus(m, 'rechazado')" :disabled="isMemberActionLoading(m)">Rechazar</button>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </template>
                        </template>
                    </section>
                    <footer class="grupo-miembros-modal__footer"><button type="button" class="grupo-miembros-modal__close-btn" @click="closeMiembrosModal">Cerrar</button></footer>
                </section>
            </div>
        </transition>

        <transition name="modal-fade">
            <div
                v-if="gestionMiembrosModalVisible"
                class="gestion-miembros-overlay"
                @click.self="closeGestionMiembrosModal"
            >
                <section
                    class="gestion-miembros-modal"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="gestion-miembros-titulo"
                    tabindex="-1"
                    ref="gestionMiembrosModal"
                    @keydown.esc="closeGestionMiembrosModal"
                >
                    <header class="gestion-miembros-modal__header">
                        <div class="gestion-miembros-modal__heading">
                            <h2 id="gestion-miembros-titulo" class="gestion-miembros-modal__title">Gestión de miembros del grupo</h2>
                            <p class="gestion-miembros-modal__subtitle">Visualiza todos los integrantes, ajusta roles o expulsa miembros.</p>
                        </div>
                        <button
                            type="button"
                            class="gestion-miembros-modal__close"
                            aria-label="Cerrar modal"
                            @click="closeGestionMiembrosModal"
                        >
                            &times;
                        </button>
                    </header>
                    <section class="gestion-miembros-modal__body">
                        <div v-if="gestionMiembrosLoading" class="gestion-miembros-loader">
                            <span aria-hidden="true"></span>
                        </div>
                        <div v-else-if="gestionMiembrosError" class="gestion-miembros-error">
                            <p>{{ gestionMiembrosError }}</p>
                            <button type="button" class="grupos-lectura__again" @click="fetchGestionMiembros(true)">Reintentar</button>
                        </div>
                        <template v-else>
                            <p v-if="!gestionMiembrosLista.length" class="gestion-miembros-empty">
                                Aún no hay miembros para gestionar.
                            </p>
                            <template v-else>
                                <div class="gestion-miembros-table-wrapper" ref="gestionMiembrosWrapper">
                                <table class="gestion-miembros-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Foto</th>
                                            <th scope="col">Nombre</th>
                                            <th scope="col">Rol actual</th>
                                            <th scope="col">Privilegio</th>
                                            <th scope="col">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="miembro in gestionMiembrosLista"
                                            :key="miembro.id_membresia || miembro.ID || miembro.id_usuario"
                                            :ref="'gestionMiembroRow_' + normalizeMemberId(miembro)"
                                        >
                                            <td data-label="Foto">
                                                <div class="gestion-miembros-avatar">
                                                    <img
                                                        v-if="resolveMemberAvatar(miembro.foto_perfil)"
                                                        :src="resolveMemberAvatar(miembro.foto_perfil)"
                                                        :alt="miembro.nombre_usuario || miembro.username || 'Miembro'"
                                                    >
                                                    <img
                                                        v-else
                                                        src="./assets/images/perfil_cuadrado.svg"
                                                        :alt="miembro.nombre_usuario || miembro.username || 'Miembro'"
                                                    >
                                                </div>
                                            </td>
                                            <td data-label="Nombre">
                                                <div class="gestion-miembros-name">
                                                    <span class="gestion-miembros-name__title">{{ miembro.nombre_usuario || miembro.username || 'Miembro' }}</span>
                                                    <span v-if="miembro.username">@{{ miembro.username }}</span>
                                                    <span v-if="miembro.estado && miembro.estado !== 'aceptado'" class="gestion-miembros-name__status">
                                                        Estado: {{ miembro.estado }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td data-label="Rol actual">
                                                <span
                                                    v-if="esMiembroCreador(miembro)"
                                                    class="gestion-miembros-pill gestion-miembros-pill--creador"
                                                >
                                                    Creador
                                                </span>
                                                <div v-else class="gestion-miembros-pill__wrapper">
                                                    <button
                                                        type="button"
                                                        class="gestion-miembros-pill gestion-miembros-pill--button"
                                                        :class="{
                                                            'gestion-miembros-pill--admin': isMemberAdmin(miembro) && !esMiembroCreador(miembro),
                                                            'gestion-miembros-pill--creador': esMiembroCreador(miembro)
                                                        }"
                                                        :disabled="!puedeGestionarRol(miembro) || isGestionMemberLoading(miembro)"
                                                        @click.stop="toggleRoleMenu(miembro)"
                                                        :ref="'gestionMiembrosRoleBtn_' + normalizeMemberId(miembro)"
                                                    >
                                                        <span>{{ getMemberRoleLabel(miembro) }}</span>
                                                        <span class="gestion-miembros-pill__chevron" aria-hidden="true">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                                                <path d="m6 9 6 6 6-6"></path>
                                                            </svg>
                                                        </span>
                                                    </button>
                                                    <div
                                                        v-if="isRoleMenuOpen(miembro)"
                                                        class="gestion-miembros-pill__menu"
                                                        :class="menuDirectionClass(miembro, 'rol')"
                                                        :ref="'gestionMiembrosRoleMenu_' + normalizeMemberId(miembro)"
                                                    >
                                                        <button
                                                            v-for="role in getRoleOptions(miembro)"
                                                            :key="role"
                                                            type="button"
                                                            class="gestion-miembros-pill__option"
                                                            @click.stop="selectMemberRole(miembro, role)"
                                                            :disabled="isGestionMemberLoading(miembro)"
                                                        >
                                                            <span>{{ formatRoleOption(role) }}</span>
                                                            <span v-if="isCurrentRole(miembro, role)" class="gestion-miembros-pill__option-check">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-icon lucide-check">
                                                                    <path d="M20 6 9 17l-5-5"></path>
                                                                </svg>
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-label="Privilegio">
                                                <span
                                                    v-if="esMiembroCreador(miembro)"
                                                    class="gestion-miembros-pill gestion-miembros-pill--privilegio"
                                                >
                                                    {{ getMemberPrivilege(miembro) }}
                                                </span>
                                                <div v-else class="gestion-miembros-pill__wrapper">
                                                    <button
                                                        type="button"
                                                        class="gestion-miembros-pill gestion-miembros-pill--button gestion-miembros-pill--privilegio"
                                                        :disabled="!puedeGestionarPrivilegio(miembro) || isGestionPrivilegeLoading(miembro)"
                                                        @click.stop="togglePrivilegeMenu(miembro)"
                                                        :ref="'gestionMiembrosPrivilegeBtn_' + normalizeMemberId(miembro)"
                                                    >
                                                        <span>{{ getMemberPrivilege(miembro) }}</span>
                                                        <span class="gestion-miembros-pill__chevron" aria-hidden="true">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                                                <path d="m6 9 6 6 6-6"></path>
                                                            </svg>
                                                        </span>
                                                    </button>
                                                    <div
                                                        v-if="isPrivilegeMenuOpen(miembro)"
                                                        class="gestion-miembros-pill__menu"
                                                        :class="menuDirectionClass(miembro, 'privilegio')"
                                                        :ref="'gestionMiembrosPrivilegeMenu_' + normalizeMemberId(miembro)"
                                                    >
                                                        <button
                                                            v-for="option in privilegeOptionsStatic"
                                                            :key="option"
                                                            type="button"
                                                            class="gestion-miembros-pill__option"
                                                            @click.stop="selectMemberPrivilege(miembro, option)"
                                                            :disabled="isGestionPrivilegeLoading(miembro)"
                                                        >
                                                            <span>{{ option }}</span>
                                                            <span v-if="isCurrentPrivilege(miembro, option)" class="gestion-miembros-pill__option-check">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-icon lucide-check">
                                                                    <path d="M20 6 9 17l-5-5"></path>
                                                                </svg>
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td data-label="Acciones">
                                                <div class="gestion-miembros-actions">
                                                    <button
                                                        type="button"
                                                        class="gestion-miembros-action-btn gestion-miembros-action-btn--danger"
                                                        @click="confirmExpulsarMiembro(miembro)"
                                                        :disabled="!puedeExpulsarMiembro(miembro) || isGestionMemberLoading(miembro)"
                                                    >
                                                        Expulsar
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="gestion-miembros-mobile-list">
                                <div
                                    v-for="miembro in gestionMiembrosLista"
                                    :key="'mobile-' + (miembro.id_membresia || miembro.ID || miembro.id_usuario)"
                                    class="gestion-miembros-mobile-item"
                                    :class="{ 'gestion-miembros-mobile-item--expanded': isMiembroExpandido(miembro) }"
                                >
                                    <button
                                        type="button"
                                        class="gestion-miembros-mobile-item__header"
                                        :class="{ 'gestion-miembros-mobile-item__header--no-click': esMiembroCreador(miembro) }"
                                        @click="!esMiembroCreador(miembro) && toggleMiembroExpandido(miembro)"
                                    >
                                        <div class="gestion-miembros-mobile-item__info">
                                            <div class="gestion-miembros-avatar gestion-miembros-avatar--mobile">
                                                <img
                                                    v-if="resolveMemberAvatar(miembro.foto_perfil)"
                                                    :src="resolveMemberAvatar(miembro.foto_perfil)"
                                                    :alt="miembro.nombre_usuario || miembro.username || 'Miembro'"
                                                >
                                                <img
                                                    v-else
                                                    src="./assets/images/perfil_cuadrado.svg"
                                                    :alt="miembro.nombre_usuario || miembro.username || 'Miembro'"
                                                >
                                            </div>
                                            <div class="gestion-miembros-name gestion-miembros-name--mobile">
                                                <span class="gestion-miembros-name__title">{{ miembro.nombre_usuario || miembro.username || 'Miembro' }}</span>
                                                <span v-if="miembro.username" class="gestion-miembros-name__username">@{{ miembro.username }}</span>
                                            </div>
                                        </div>
                                        <div class="gestion-miembros-mobile-item__header-actions">
                                            <span
                                                v-if="esMiembroCreador(miembro)"
                                                class="gestion-miembros-mobile-item__role-badge gestion-miembros-pill gestion-miembros-pill--creador gestion-miembros-pill--compact"
                                            >
                                                Creador
                                            </span>
                                            <svg
                                                v-if="!esMiembroCreador(miembro)"
                                                class="gestion-miembros-mobile-item__chevron"
                                                :class="{ 'gestion-miembros-mobile-item__chevron--expanded': isMiembroExpandido(miembro) }"
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="24"
                                                height="24"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path d="m6 9 6 6 6-6"></path>
                                            </svg>
                                        </div>
                                    </button>
                                    <div
                                        v-if="!esMiembroCreador(miembro) && isMiembroExpandido(miembro)"
                                        class="gestion-miembros-mobile-item__content"
                                    >
                                        <div class="gestion-miembros-mobile-item__section gestion-miembros-mobile-item__section--row">
                                            <label class="gestion-miembros-mobile-item__label">Rol actual</label>
                                            <div class="gestion-miembros-mobile-item__section-right">
                                                <span
                                                    v-if="esMiembroCreador(miembro)"
                                                    class="gestion-miembros-pill gestion-miembros-pill--creador"
                                                >
                                                    Creador
                                                </span>
                                                <div v-else class="gestion-miembros-pill__wrapper">
                                                    <button
                                                        type="button"
                                                        class="gestion-miembros-pill gestion-miembros-pill--button"
                                                        :class="{
                                                            'gestion-miembros-pill--admin': isMemberAdmin(miembro) && !esMiembroCreador(miembro),
                                                            'gestion-miembros-pill--creador': esMiembroCreador(miembro)
                                                        }"
                                                        :disabled="!puedeGestionarRol(miembro) || isGestionMemberLoading(miembro)"
                                                        @click.stop="toggleRoleMenu(miembro)"
                                                        :ref="'gestionMiembrosRoleBtn_' + normalizeMemberId(miembro)"
                                                    >
                                                        <span>{{ getMemberRoleLabel(miembro) }}</span>
                                                        <span class="gestion-miembros-pill__chevron" aria-hidden="true">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                                                <path d="m6 9 6 6 6-6"></path>
                                                            </svg>
                                                        </span>
                                                    </button>
                                                    <div
                                                        v-if="isRoleMenuOpen(miembro)"
                                                        class="gestion-miembros-pill__menu"
                                                        :class="menuDirectionClass(miembro, 'rol')"
                                                        :ref="'gestionMiembrosRoleMenu_' + normalizeMemberId(miembro)"
                                                    >
                                                        <button
                                                            v-for="role in getRoleOptions(miembro)"
                                                            :key="role"
                                                            type="button"
                                                            class="gestion-miembros-pill__option"
                                                            @click.stop="selectMemberRole(miembro, role)"
                                                            :disabled="isGestionMemberLoading(miembro)"
                                                        >
                                                            <span>{{ formatRoleOption(role) }}</span>
                                                            <span v-if="isCurrentRole(miembro, role)" class="gestion-miembros-pill__option-check">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-icon lucide-check">
                                                                    <path d="M20 6 9 17l-5-5"></path>
                                                                </svg>
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="gestion-miembros-mobile-item__section gestion-miembros-mobile-item__section--row">
                                            <label class="gestion-miembros-mobile-item__label">Privilegio</label>
                                            <div class="gestion-miembros-mobile-item__section-right">
                                                <span
                                                    v-if="esMiembroCreador(miembro)"
                                                    class="gestion-miembros-pill gestion-miembros-pill--privilegio"
                                                >
                                                    {{ getMemberPrivilege(miembro) }}
                                                </span>
                                                <div v-else class="gestion-miembros-pill__wrapper">
                                                    <button
                                                        type="button"
                                                        class="gestion-miembros-pill gestion-miembros-pill--button gestion-miembros-pill--privilegio"
                                                        :disabled="!puedeGestionarPrivilegio(miembro) || isGestionPrivilegeLoading(miembro)"
                                                        @click.stop="togglePrivilegeMenu(miembro)"
                                                        :ref="'gestionMiembrosPrivilegeBtn_' + normalizeMemberId(miembro)"
                                                    >
                                                        <span>{{ getMemberPrivilege(miembro) }}</span>
                                                        <span class="gestion-miembros-pill__chevron" aria-hidden="true">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                                                <path d="m6 9 6 6 6-6"></path>
                                                            </svg>
                                                        </span>
                                                    </button>
                                                    <div
                                                        v-if="isPrivilegeMenuOpen(miembro)"
                                                        class="gestion-miembros-pill__menu"
                                                        :class="menuDirectionClass(miembro, 'privilegio')"
                                                        :ref="'gestionMiembrosPrivilegeMenu_' + normalizeMemberId(miembro)"
                                                    >
                                                        <button
                                                            v-for="option in privilegeOptionsStatic"
                                                            :key="option"
                                                            type="button"
                                                            class="gestion-miembros-pill__option"
                                                            @click.stop="selectMemberPrivilege(miembro, option)"
                                                            :disabled="isGestionPrivilegeLoading(miembro)"
                                                        >
                                                            <span>{{ option }}</span>
                                                            <span v-if="isCurrentPrivilege(miembro, option)" class="gestion-miembros-pill__option-check">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-icon lucide-check">
                                                                    <path d="M20 6 9 17l-5-5"></path>
                                                                </svg>
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="gestion-miembros-mobile-item__section gestion-miembros-mobile-item__section--actions">
                                            <button
                                                type="button"
                                                class="gestion-miembros-action-btn gestion-miembros-action-btn--danger gestion-miembros-action-btn--mobile"
                                                @click="confirmExpulsarMiembro(miembro)"
                                                :disabled="!puedeExpulsarMiembro(miembro) || isGestionMemberLoading(miembro)"
                                            >
                                                Expulsar
                                            </button>
                                    </div>
                                </div>
                            </div>
                            </template>
                        </template>
                    </section>
                </section>
            </div>
        </transition>

        <transition name="modal-fade">
            <div
                class="modificar-grupo-overlay"
                v-if="showEditGroupModal"
                @click.self="closeEditGroupModal"
            >
                <div
                    class="modificar-grupo-modal"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="modificar-grupo-titulo"
                    tabindex="-1"
                    ref="modificarGrupoModal"
                    @keydown.esc="closeEditGroupModal"
                >
                    <header class="modificar-grupo-modal__header">
                        <div class="modificar-grupo-modal__titles">
                            <h2 id="modificar-grupo-titulo">Modificar grupo</h2>
                            <p>Actualiza los detalles visibles para los miembros.</p>
                        </div>
                        <button
                            type="button"
                            class="modificar-grupo-modal__close"
                            aria-label="Cerrar modal"
                            @click="closeEditGroupModal"
                        >
                            &times;
                        </button>
                    </header>
                    <section class="modificar-grupo-modal__body">
                        <div v-if="editGroupLoading" class="modificar-grupo-modal__loading">
                            <span class="modificar-grupo-modal__spinner" aria-hidden="true"></span>
                            <p>Cargando detalles del grupo...</p>
                        </div>
                        <template v-else>
                            <p v-if="editGroupError" class="modificar-grupo-modal__error">
                                {{ editGroupError }}
                            </p>
                            <label class="crear-grupo-field">
                                <span class="crear-grupo-field__label">
                                    Nombre del grupo <span class="crear-grupo-field__required">*</span>
                                </span>
                                <input
                                    class="crear-grupo-input"
                                    type="text"
                                    placeholder="Ej: Club de Fantasía Épica"
                                    v-model="editGroupForm.name"
                                >
                            </label>
                            <label class="crear-grupo-field">
                                <span class="crear-grupo-field__label">
                                    Descripción <span class="crear-grupo-field__required">*</span>
                                </span>
                                <textarea
                                    class="crear-grupo-textarea"
                                    rows="4"
                                    placeholder="Describe de qué trata tu grupo y qué tipo de contenido se compartirá…"
                                    v-model="editGroupForm.description"
                                ></textarea>
                            </label>
                            <div class="crear-grupo-field">
                                <span class="crear-grupo-field__label">
                                    Banner <span class="crear-grupo-field__required">*</span>
                                </span>
                                <div
                                    :class="['crear-grupo-dropzone', 'crear-grupo-dropzone--preview', { 'crear-grupo-dropzone--has-image': editGroupBannerPreview && !editGroupBannerPreviewError }]"
                                    role="button"
                                    tabindex="0"
                                    @click="triggerEditBannerUpload"
                                    @keydown.enter.prevent="triggerEditBannerUpload"
                                    @keydown.space.prevent="triggerEditBannerUpload"
                                >
                                    <template v-if="editGroupBannerPreview && !editGroupBannerPreviewError">
                                        <div class="crear-grupo-dropzone__preview">
                                            <img
                                                :src="editGroupBannerPreview"
                                                :alt="`Banner de ${editGroupForm.name || 'grupo'}`"
                                                loading="lazy"
                                                @error="handleEditBannerPreviewError"
                                            >
                                            <div class="crear-grupo-dropzone__overlay" aria-hidden="true">
                                                <span>Cambiar imagen</span>
                                            </div>
                                        </div>
                                    </template>
                                    <div
                                        class="crear-grupo-dropzone__hint"
                                        v-else
                                    >
                                        Selecciona una imagen<br>
                                        <small>(PNG, JPG o WEBP máx. 5MB)</small>
                                    </div>
                                    <input
                                        ref="editBannerInput"
                                        type="file"
                                        accept=".png,.jpg,.jpeg,.webp"
                                        class="crear-grupo-dropzone__input"
                                        @change="handleEditBannerSelection"
                                    >
                                </div>
                                <div
                                    class="crear-grupo-dropzone__filename"
                                    v-if="editBannerName"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f57d76" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 16.5V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v11.5"></path>
                                        <path d="M9 21h6"></path>
                                        <path d="M12 17v4"></path>
                                        <path d="m12 11 3 3-3-3-3 3"></path>
                                    </svg>
                                    {{ editBannerName }}
                                </div>

                                <p
                                    v-if="editGroupBannerPreviewError"
                                    class="modificar-grupo-modal__banner-help"
                                >
                                    No se pudo mostrar la vista previa del banner. Verifica la imagen seleccionada.
                                </p>

                            </div>
                            <div class="crear-grupo-form-column">
                                <div class="form-group">
                                    <label class="crear-grupo-field">
                                        <span class="crear-grupo-field__label">
                                            Privacidad <span class="crear-grupo-field__required">*</span>
                                        </span>
                                        <select class="crear-grupo-select" v-model="editGroupForm.privacy">
                                            <option disabled value="">Selecciona la privacidad</option>
                                            <option
                                                v-for="option in privacyOptions"
                                                :key="'editar-privacidad-' + option.value"
                                                :value="option.value"
                                            >
                                                {{ option.label }}
                                            </option>
                                        </select>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="crear-grupo-field">
                                        <span class="crear-grupo-field__label">
                                            Categoría <span class="crear-grupo-field__required">*</span>
                                        </span>
                                        <select class="crear-grupo-select" v-model="editGroupForm.category">
                                            <option disabled value="">Selecciona una categoría</option>
                                            <option
                                                v-for="option in categoryOptions"
                                                :key="'editar-categoria-' + option.value"
                                                :value="option.value"
                                            >
                                                {{ option.label }}
                                            </option>
                                        </select>
                                    </label>
                                </div>
                                <div class="form-group">
                                    <label class="crear-grupo-field">
                                        <span class="crear-grupo-field__label">
                                            Privilegios iniciales <span class="crear-grupo-field__required">*</span>
                                        </span>
                                        <select class="crear-grupo-select" v-model="editGroupForm.privileges">
                                            <option disabled value="">Selecciona los privilegios</option>
                                            <option
                                                v-for="option in privilegeOptions"
                                                :key="'editar-privilegio-' + option.value"
                                                :value="option.value"
                                            >
                                                {{ option.label }}
                                            </option>
                                        </select>
                                    </label>
                                </div>
                            </div>
                        </template>
                    </section>
                    <footer class="modificar-grupo-modal__footer">
                        <button
                            type="button"
                            class="crear-grupo-btn crear-grupo-btn--ghost"
                            @click="closeEditGroupModal"
                            :disabled="editGroupSaving"
                        >
                            Cancelar
                        </button>
                        <button
                            type="button"
                            class="crear-grupo-btn crear-grupo-btn--primary"
                            :disabled="editGroupSaving || !isEditGroupDirty"
                            @click="submitEditGroup"
                        >
                            <span
                                v-if="editGroupSaving"
                                class="crear-grupo-btn__spinner"
                                aria-hidden="true"
                            ></span>
                            <span>{{ editGroupSaving ? 'Guardando...' : 'Guardar cambios' }}</span>
                        </button>
                    </footer>
                </div>
            </div>
        </transition>
        <transition name="modal-fade">
            <div class="crear-grupo-overlay" v-if="showModal" @click.self="closeModal">
                <div class="crear-grupo-modal">
                    <header class="crear-grupo-modal__header">
                        <div class="crear-grupo-modal__titles">
                            <h2>Crear nuevo grupo</h2>
                            <p>Completa los detalles para crear tu grupo de lectura</p>
                        </div>
                        <button type="button" class="crear-grupo-modal__close" aria-label="Cerrar modal" @click="closeModal">
                            &times;
                        </button>
                    </header>
    <div class="crear-grupo-modal__body">
                        <label class="crear-grupo-field">
                            <span class="crear-grupo-field__label">Nombre del grupo <span class="crear-grupo-field__required">*</span></span>
                            <input class="crear-grupo-input" type="text" placeholder="Ej: Club de Fantasía Épica" v-model="createGroupForm.name" required>
                        </label>

                        <label class="crear-grupo-field">
                            <span class="crear-grupo-field__label">Descripción <span class="crear-grupo-field__required">*</span></span>
                            <textarea
                                class="crear-grupo-textarea"
                                rows="4"
                                placeholder="Describe de qué trata tu grupo y qué tipo de contenido se compartirá…"
                                v-model="createGroupForm.description"
                                required
                            ></textarea>
                        </label>

                        <div class="crear-grupo-field">
                            <span class="crear-grupo-field__label">
                                Banner <span class="crear-grupo-field__required">*</span>
                            </span>
                            <div
                                :class="['crear-grupo-dropzone', 'crear-grupo-dropzone--preview', { 'crear-grupo-dropzone--has-image': createGroupBannerPreview && !createGroupBannerPreviewError }]"
                                role="button"
                                tabindex="0"
                                @click="triggerBannerUpload"
                                @keydown.enter.prevent="triggerBannerUpload"
                                @keydown.space.prevent="triggerBannerUpload"
                            >
                                <template v-if="createGroupBannerPreview && !createGroupBannerPreviewError">
                                    <div class="crear-grupo-dropzone__preview">
                                        <img
                                            :src="createGroupBannerPreview"
                                            :alt="`Banner de ${createGroupForm.name || 'grupo'}`"
                                            loading="lazy"
                                            @error="handleCreateBannerPreviewError"
                                        >
                                        <div class="crear-grupo-dropzone__overlay" aria-hidden="true">
                                            <span>Cambiar imagen</span>
                                        </div>
                                    </div>
                                </template>
                                <div class="crear-grupo-dropzone__hint" v-else>
                                    Selecciona una imagen<br>
                                    <small>(PNG, JPG o WEBP máx. 5MB)</small>
                                </div>
                                <input ref="bannerInput" type="file" accept=".png,.jpg,.jpeg,.webp" class="crear-grupo-dropzone__input" @change="handleBannerSelection">
                            </div>
                            <div class="crear-grupo-dropzone__filename" v-if="bannerName">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#f57d76" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 16.5V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v11.5"></path>
                                    <path d="M9 21h6"></path>
                                    <path d="M12 17v4"></path>
                                    <path d="m12 11 3 3-3-3-3 3"></path>
                                </svg>
                                {{ bannerName }}
                            </div>
                            <p
                                v-if="createGroupBannerPreviewError"
                                class="modificar-grupo-modal__banner-help"
                            >
                                No se pudo mostrar la vista previa del banner. Verifica la imagen seleccionada.
                            </p>
                        </div>

                        <div class="crear-grupo-form-column">

                            <div class="form-group">
                                <label class="crear-grupo-field">
                                    <span class="crear-grupo-field__label">Privacidad <span class="crear-grupo-field__required">*</span></span>
                                    <select class="crear-grupo-select" v-model="createGroupForm.privacy">
                                        <option disabled value="">Selecciona la privacidad</option>
                                        <option v-for="option in privacyOptions" :key="option.value" :value="option.value">
                                            {{ option.label }}
                                        </option>
                                    </select>
                                </label>
                            </div>

                            <div class="form-group">
                                <label class="crear-grupo-field">
                                    <span class="crear-grupo-field__label">Categoría <span class="crear-grupo-field__required">*</span></span>
                                    <select class="crear-grupo-select" v-model="createGroupForm.category">
                                        <option disabled value="">Selecciona una categoría</option>
                                        <option v-for="option in categoryOptions" :key="option.value" :value="option.value">
                                            {{ option.label }}
                                        </option>
                                    </select>
                                </label>
                            </div>

                            <div class="form-group">
                                <label class="crear-grupo-field">
                                    <span class="crear-grupo-field__label">Privilegios de Miembros <span class="crear-grupo-field__required">*</span></span>
                                    <select class="crear-grupo-select" v-model="createGroupForm.privileges">
                                        <option disabled value="">Selecciona los privilegios</option>
                                        <option v-for="option in privilegeOptions" :key="option.value" :value="option.value">
                                            {{ option.label }}
                                        </option>
                                    </select>
                                </label>
                            </div>

                        </div> </div> <footer class="crear-grupo-modal__footer">
                        <button
                            type="button"
                            class="crear-grupo-btn crear-grupo-btn--ghost"
                            @click="closeModal"
                            :disabled="createGroupLoading">
                            Cancelar
                        </button>
                        <button
                            type="button"
                            class="crear-grupo-btn crear-grupo-btn--primary"
                            :disabled="createGroupLoading"
                            @click="createGroup">
                            <span v-if="createGroupLoading" class="crear-grupo-btn__spinner" aria-hidden="true"></span>
                            <span>{{ createGroupLoading ? 'Creando grupo...' : 'Crear grupo' }}</span>
                        </button>
                    </footer>
                </div>
            </div>
        </transition>
        <transition name="modal-fade">
            <div v-if="modalSharesVisible" class="shares-overlay" @click.self="closeModalShares">
                <div class="shares-modal">
                    <header class="shares-header">
                        <h3>Publicaciones compartidas</h3>
                        <button class="shares-close" @click="closeModalShares">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </header>
                    
                    <div class="shares-body">
                        <div v-if="modalSharesLoading" class="gestion-miembros-loader">
                            <span></span> </div>
                        
                        <ul v-else class="shares-list">
                            <li v-for="(user, i) in modalSharesList" :key="i" class="shares-item">
                                <img :src="user.foto" alt="Foto" class="shares-avatar">
                                <div class="shares-info">
                                    <span class="shares-name">{{ user.nombre }}</span>
                                    <span class="shares-action">Compartió en el grupo</span>
                                </div>
                                <span class="shares-time">{{ user.fecha }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </transition>
    <transition name="modal-fade">
        <div 
            v-if="deleteGroupModalVisible" 
            class="grupo-eliminar-overlay" 
            @click.self="closeDeleteGroupModal"
        >
            <section 
                class="grupo-eliminar-modal" 
                role="dialog" 
                aria-modal="true" 
                ref="eliminarGrupoModal" 
                @keydown.esc="closeDeleteGroupModal"
            >

                <!-- HEADER -->
                <header class="grupo-eliminar-modal__header">
                    <h3 class="grupo-eliminar-modal__title">Eliminar grupo</h3>

                    <button class="grupo-eliminar-close" @click="closeDeleteGroupModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" 
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </header>


                <!-- BODY -->
                <section class="grupo-eliminar-modal__body">
                    <p>¿Estás seguro de que deseas eliminar este grupo?</p>
                    <p 
                        v-if="eliminarGrupoError" 
                        class="grupo-eliminar-modal__error"
                    >
                        {{ eliminarGrupoError }}
                    </p>
                </section>


                <!-- FOOTER -->
                <footer class="grupo-eliminar-modal__footer">
                    <button 
                        type="button" 
                        class="grupo-eliminar-modal__cancel-btn"
                        @click="closeDeleteGroupModal"
                    >
                        Cancelar
                    </button>

                    <button 
                        type="button" 
                        class="grupo-eliminar-modal__delete-btn" 
                        @click="confirmDeleteGroupFromModal"
                        :disabled="deleteGroupModalLoading"
                    >
                        {{ deleteGroupModalLoading ? 'Eliminando...' : 'Eliminar' }}
                    </button>
                </footer>

            </section>
        </div>
    </transition>
    </main>
<div class="layout-challenges">
</main>
<?php include_once $ref_rel . "articulosVue.php"; ?>
