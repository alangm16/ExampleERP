<style>
    [v-cloak] {
        display: none;
    }

    .menu.close {
        display: none;
    }

    /* Alert for unverified accounts */
    .verification-alert {
        background: #F1928D;
        color: white;
        padding: 12px 0;
        width: 100%;
        position: fixed;
        top: 80px;
        left: 0;
        z-index: 998;
        box-shadow: 0 2px 8px rgba(74, 144, 226, 0.3);
        margin-top: 0;
    }

    /* Challenge Banner */
    .challenge-banner {
        background: #F1928D;
        color: white;
        padding: 12px 0;
        width: 100%;
        position: fixed;
        top: 80px;
        left: 0;
        z-index: 997;
        box-shadow: 0 2px 8px rgba(139, 69, 69, 0.3);
        margin-top: 0;
        animation: slideDown 0.5s ease-out;
    }

    .challenge-banner.with-verification {
        top: 140px;
    }

    @keyframes slideDown {
        from {
            transform: translateY(-100%);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    body.has-challenge-banner {
        margin-top: 60px;
    }

    body.has-verification-alert.has-challenge-banner {
        margin-top: 120px;
    }

    /* Add margin to body when alert is shown to prevent content from being hidden */
    body.has-verification-alert {
        margin-top: 60px;
    }

    .verification-alert-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
    }

    .verification-alert-text {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 16px;
        font-weight: 500;
    }

    .verification-icon {
        flex-shrink: 0;
        opacity: 0.9;
    }

    .verification-link {
        color: white;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .verification-link:hover {
        color: #FFF;
        text-decoration: underline;
    }

    .verification-dismiss {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        padding: 8px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s ease;
        opacity: 0.8;
    }

    .verification-dismiss:hover {
        background-color: rgba(255, 255, 255, 0.2);
        opacity: 1;
    }

    .verification-close {
        background: none !important;
        border: none !important;
        color: white !important;
        cursor: pointer !important;
        padding: 8px !important;
        border-radius: 50% !important;
    }

    .verification-close:hover {
        transform: scale(1.1) !important;

    }

    .verification-close svg {
        fill: white !important;
        color: black !important;
    }

    .challenge-banner-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
    }

    .challenge-banner-text {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 16px;
        font-weight: 500;
        line-height: 1.6;
    }

    .challenge-icon {
        flex-shrink: 0;
        opacity: 0.9;
        animation: trophy-bounce 2s ease-in-out infinite;
    }

    @keyframes trophy-bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-5px);
        }
    }

    .challenge-link {
        color: white;
        text-decoration: none;
        font-weight: 700;
        padding: 2px 6px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.3);
        white-space: nowrap;
        display: inline-block;
    }

    .challenge-link:hover {
        background: rgba(255, 255, 255, 0.3);
        border-color: white;
        color: #FFF;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .challenge-tag-banner {
        background: rgba(255, 255, 255, 0.25);
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        margin-left: 8px;
        color: white !important;
        text-decoration: none !important;
        display: inline-block;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .challenge-tag-banner:hover {
        background: rgba(255, 255, 255, 0.4);
        transform: scale(1.05);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        color: white !important;
    }

    .challenge-close {
        background: none !important;
        border: none !important;
        color: white !important;
        cursor: pointer !important;
        padding: 8px !important;
        border-radius: 50% !important;
        transition: all 0.2s ease !important;
    }

    .challenge-close:hover {
        transform: scale(1.1) !important;
        background-color: rgba(255, 255, 255, 0.2) !important;
    }

    .challenge-close svg {
        fill: white !important;
        color: white !important;
    }

    body:has(.pink-article) .challenge-banner {
        background: #ffffff;
        color: #F1928D;
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
    }

    body:has(.pink-article) .challenge-banner-text {
        color: #F1928D;
    }

    body:has(.pink-article) .challenge-banner-text strong {
        color: #F1928D;
    }

    body:has(.pink-article) .challenge-link {
        color: #ffffff;
        background: #F1928D;
        border: 1px solid #F1928D;
    }

    body:has(.pink-article) .challenge-link:hover {
        background: #e07a75;
        border-color: #e07a75;
        color: #ffffff;
    }

    body:has(.pink-article) .challenge-tag-banner {
        background: rgba(241, 146, 141, 0.15);
        color: #F1928D !important;
        border: 1px solid rgba(241, 146, 141, 0.3);
    }

    body:has(.pink-article) .challenge-tag-banner:hover {
        background: rgba(241, 146, 141, 0.25);
        color: #F1928D !important;
    }

    body:has(.pink-article) .challenge-close {
        color: #F1928D !important;
    }

    body:has(.pink-article) .challenge-close:hover {
        background-color: rgba(241, 146, 141, 0.1) !important;
    }

    body:has(.pink-article) .challenge-close svg {
        fill: #F1928D !important;
        color: #F1928D !important;
    }

    .app-download-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        pointer-events: none;
        background-color: rgba(0, 0, 0, 0.6);
    }

    .app-download-modal {
        pointer-events: auto;
        width: 100%;
        max-width: 480px;
        margin: 0 16px 24px 16px;
        border-radius: 16px;
        background: #171717;
        color: #FEFFFA;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.7);
        padding: 20px 18px 14px 18px;
    }

    .app-download-modal-logo {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 12px;
    }

    .app-download-modal-logo img {
        height: 40px;
        width: auto;
        object-fit: contain;
    }

    .dark .app-download-modal {
        background: #000000;
    }

    .app-download-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 6px;
    }

    .app-download-modal-title {
        font-size: 16px;
        font-weight: 700;
    }

    .app-download-modal-text {
        font-size: 13px;
        margin: 0 0 12px 0;
        line-height: 1.4;
    }

    .app-download-modal-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .app-download-primary {
        flex: 1;
        border: none;
        border-radius: 999px;
        background: #F1928D;
        color: #ffffff;
        font-weight: 600;
        font-size: 14px;
        padding: 9px 14px;
        cursor: pointer;
    }

    .app-download-secondary {
        border: none;
        border-radius: 999px;
        background: transparent;
        color: #F1928D;
        font-weight: 500;
        font-size: 13px;
        padding: 6px 10px;
        cursor: pointer;
    }

    @media (min-width: 769px) {
        .app-download-modal-overlay {
            display: none;
        }
    }

    /* Responsive para móviles */
    @media only screen and (max-width: 768px) {
        #lista-campos-faltantes {
        padding-left: 25px !important; 
        font-size: 9px !important;   
        margin: 10px 0 20px 0 !important;
        }

        .verification-alert span {
            font-size: 12px !important;
        }

        .verification-alert-content {
            padding: 0 15px;
            gap: 10px;
            text-align: center;
        }

        .verification-alert-text {
            font-size: 14px;
            flex-direction: column;
            gap: 8px;
        }

        .verification-icon {
            display: none;
        }

        .verification-dismiss {
            align-self: flex-end;
            margin-top: -10px;
        }

        .challenge-banner span, .challenge-banner strong {
            font-size: 12px !important;
            line-height: 20px;
        }

        .challenge-banner-content {
            padding: 0 15px;
            gap: 10px;
            flex-direction: row;
        }

        .challenge-banner-text {
            font-size: 13px;
            gap: 6px;
            flex: 1;
        }

        .challenge-icon {
            font-size: 18px;
        }

        .challenge-tag-banner {
            font-size: 11px;
            padding: 2px 8px;
            margin-left: 4px;
            color: white !important;
            white-space: nowrap;
        }

        .challenge-tag-banner:hover {
            background: rgba(255, 255, 255, 0.4);
            color: white !important;
        }

        body:has(.pink-article) .challenge-tag-banner {
            color: #F1928D !important;
        }

        body:has(.pink-article) .challenge-tag-banner:hover {
            background: rgba(241, 146, 141, 0.25);
            color: #F1928D !important;
        }

        .challenge-link {
            font-size: 12px;
            padding: 3px 10px;
            white-space: nowrap;
        }

        .challenge-close {
            padding: 4px !important;
        }
    }

    .menu--notificaciones {
        position: absolute;
        background-color: var(--bg-primary);
        top: 108%;
        right: 0.2%;
        width: 350px;
        height: calc(100vh - 20vh);
        border-radius: 10px;
        border: 1px solid #F1928D;
        box-shadow: 1px 1px 3px 0px #9f9f9f;
        z-index: 999999 !important;
        display: flex;
        flex-direction: column;
    }

    .menu--perfil {
        position: absolute;
        background-color: #DEDEDE;
        top: 100%;
        right: 0px;
        width: 250px;
        height: calc(100dvh - 101px);
        padding: 10px;
        box-shadow: 1px 1px 3px 0px #9f9f9f;
        z-index: 999999 !important;
        display: flex;
        flex-direction: column;
    }

    .menu-header {
        padding: 0 10px;
        margin-bottom: 10px;
    }

    .menu-header--profile .menu-header__content {
        text-decoration: none;
        width: 100%;
        height: 70px;
        padding: 5px;
        border-bottom: 1px solid #CCC;
        display: flex;
        align-items: center;
        justify-content: flex-start;
    }

    .menu-header__top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .menu-header--notifications .menu-header__content {
        text-decoration: none;
        width: 100%;
        padding: 15px;
        border-bottom: 1px solid #333;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .menu-header--notifications .menu-header__content .menu-header__user {
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: flex-start;
    }

    .menu-header__notification-count {
        background-color: #F1928D;
        color: #fff;
        border-radius: 12px;
        padding: 2px 6px;
        font-size: 12px;
    }

    .mark-all-read-btn {
        background: none;
        border: none;
        color: #888;
        font-size: 12px;
        cursor: pointer !important;
        padding: 8px 0px;
        transition: color 0.2s ease;
        border-radius: 4px;
        pointer-events: auto !important;
        z-index: 999;
        position: relative;
    }

    .mark-all-read-btn:hover {
        color: #F1928D !important;
        cursor: pointer !important;
    }

    .mark-all-read-btn:active {
        background-color: rgba(241, 146, 141, 0.2);
        transform: scale(0.98);
    }

    .menu-header__img {
        display: flex;
        align-items: center;
        margin: 0 10px;
        height: 100%;

    }

    .lucide-image {
        fill: none !important;
        stroke: #ffffff !important;
    }

    .dark .lucide-image {
        fill: none !important;
        stroke: #ffffff !important;
    }

    .h-icon:hover .lucide-image {
        fill: none !important;
        stroke: #F1928D !important;
    }

    .dot-icon-div svg {
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }

    .h-icon:hover .dot-icon-div svg {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .dropdown-menu svg {
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }

    .dropdown-menu .lucide-image {
        fill: none !important;
        stroke: #ffffff !important;
    }

    .help-dropdown-wrapper {
        position: relative;
    }

    .help-dropdown-wrapper .h-icon svg {
        fill: none !important;
        stroke: #FEFFFA !important;
        transition: stroke 0.2s ease;
    }

    .help-dropdown-wrapper .h-icon:hover svg {
        stroke: #F1928D !important;
    }

    .help-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        background: var(--nav-bg-color, #ffffff);
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        min-width: 200px;
        z-index: 10000;
        padding: 8px 0;
        border: 1px solid rgba(0, 0, 0, 0.1);
        animation: fadeRightIn 0.3s ease;
    }

    .dark .help-dropdown {
        background: var(--nav-bg-color, #1a1a1a);
        border-color: rgba(255, 255, 255, 0.1);
    }

    .help-dropdown-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        color: var(--text-color, #363636);
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: background-color 0.2s ease;
        cursor: pointer;
    }

    .dark .help-dropdown-item {
        color: #FEFFFA;
    }

    .help-dropdown-item:hover {
        background-color: rgba(241, 146, 141, 0.1);
        color: #F1928D;
    }

    .dark .help-dropdown-item:hover {
        background-color: rgba(241, 146, 141, 0.2);
    }

    .dropdown-menu .fuente-icon svg {
        fill: #ffffff !important;
        stroke: none !important;
    }

    .menu-header__img img {
        width: 100%;
        object-fit: cover;
    }

    .menu-header__user p {
        font-weight: 600;
        font-size: 14px;
        color: #171717;
    }

    .menu-header--profile:hover {
    background-color: #CCC;
    border-radius: 10px;
    cursor: pointer;
    }
    .menu-header--profile .menu-header__content {
        cursor: pointer;
    }
    .menu-header--notifications .menu-header__content {
        pointer-events: auto;
        cursor: default;
    }
    .menu-header--notifications .menu-header__user p {
    font-size: 16px;
    }

    .menu-body .menu-body__options {
        list-style: none;
        width: 100%;
    }

    /* Estilos para el nuevo diseño de notificaciones */
    .notifications-container {
        padding: 0;
        overflow-y: auto;
    }

    /* Estilos personalizados para el scrollbar */
    .notifications-container::-webkit-scrollbar {
        width: 6px;
    }

    .notifications-container::-webkit-scrollbar-track {
        background: var(--bg-primary);
        border-radius: 10px;
    }

    .notifications-container::-webkit-scrollbar-thumb {
        background: var(--bg-primary);
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .notifications-container::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .notifications-section {
        margin-bottom: 20px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.2);
    }

    .section-title {
        color: #888 !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        margin: 15px 0 10px 15px !important;
        text-transform: none !important;
    }

    .notification-item {
        margin-bottom: 8px;
        padding: 0 10px;
    }

    .notification-link {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px;
        border: 1px solid rgba(241, 146, 141, 0.5);
        background: rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        text-decoration: none;
        color: inherit;
        transition: background-color 0.2s ease;
        position: relative;
        max-height: 120px;
        overflow: hidden;
    }

    .notification-link:hover {
        border: 1px solid #F1928D;
        background: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        color: inherit;
    }

    .notification-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        position: relative;
    }

    .notification-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .notification-icon {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--bg-primary);
    }

    .notification-icon.comment-icon {
        background-color: #4A90E2;
    }

    .notification-icon.like-icon {
        background-color: #E74C3C;
    }

    .notification-icon.follow-icon {
        background-color: #27AE60;
    }

    .notification-icon svg {
        width: 10px;
        height: 10px;
        fill: white;
    }

    .notification-info {
        flex: 1;
        min-width: 0;
    }

    .notification-type {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
    }

    .notification-type svg {
        flex-shrink: 0;
    }

    .type-label {
        font-size: 13px;
        font-weight: 600;
        color: black;
        position: relative;
    }

    .type-label.unread::after {
        content: '•';
        color: #F1928D;
        font-size: 20px;
        font-weight: bold;
        margin-left: 4px;
        position: relative;
        top: -1px;
    }

    .notification-link.unread {
        background: rgba(241, 146, 141, 0.15);
        border: 1px solid #F1928D;
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.2);
    }

    .notification-text {
        margin-bottom: 4px;
    }

    .notification-description {
        max-width: 100%;
        color: #171717;
        font-size: 14px;
        line-height: 1.4;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .notification-description strong {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 14px;
        color: #F1928D;
    }

    .notification-description span {
        font-size: 14px;
    }

    .notification-description span strong {
        color: #F1928D;
        font-weight: 600;
        text-decoration: none;
    }

    .notification-time {
        margin-top: 4px;
    }

    .notification-time span {
        color: #888;
        font-size: 12px;
    }

    .menu-body__option {
        border-radius: 10px;
        height: 40px;
        display: flex;
        align-items: center;
        padding: 0px 10px;
        margin: 1px;
    }

    .menu-body__option .option-href .option-icon {
        width: 30px;
        height: 30px;
        padding: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgb(241, 146, 141);
        border-radius: 50%;
    }

    .menu-body__option:hover {
        background-color: #CCC;
    }

    .menu-body__option .option-href {
        width: 100%;
        display: flex;
        justify-content: flex-start;
        text-decoration: none;
        color: #171717;
        fill: white;
    }

    .menu-body__option .text {
        display: flex;
        align-items: center;
    }

    .menu-body__option .text p {
        font-size: 16px;
    }

    .option-icon svg {
        width: 90%;
        height: 90%;
        fill: #FEFAFA !important;
    }

    /* Estilos para modo oscuro en notificaciones */
    .dark .menu--notificaciones {
        background-color: #171717;
        border: 1px solid #F1928D;
    }

    .dark .menu-header--notifications .menu-header__content {
        border-bottom: 1px solid #444;
    }

    .dark .menu-header--notifications .menu-header__user p {
        color: #fff;
    }

    .dark .mark-all-read-btn {
        color: #ccc;
    }

    .dark .mark-all-read-btn:hover {
        color: #F1928D !important;
    }

    .dark .section-title {
        color: #ccc;
    }

    .dark .notification-link {
        border: 1px solid rgba(241, 146, 141, 0.5);
        background: rgba(255, 255, 255, 0.05);
    }

    .dark .notification-link:hover {
        border: 1px solid #F1928D;
        background: rgba(255, 255, 255, 0.1);
    }

    .dark .notification-description {
        color: #ccc;
    }

    .dark .notification-description strong {
        color: white;
    }

    .dark .notification-time span {
        color: #ccc;
    }

    .dark .type-label {
        color: #F1928D;
    }

    .dark .notifications-container::-webkit-scrollbar-track {
        background: #1a1a1a;
    }

    .dark .notifications-container::-webkit-scrollbar-thumb {
        background: #444;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .dark .notifications-container::-webkit-scrollbar-thumb:hover {
        background: #666;
    }

    .dark .notifications-section {
        border-bottom: 1px solid #444;
    }

    .dark .notification-link.unread {
        background: rgba(241, 146, 141, 0.1);
        border: 1px solid #F1928D;
        box-shadow: 0 2px 8px rgba(241, 146, 141, 0.15);
    }

    .dark .type-label.unread::after {
        color: #F1928D;
    }

    .dark .notification-description span strong {
        color: white;
    }
    .search-wrapper {
        position: relative;
        width: 100%;
        display: inline-block;
        max-width: 450px!important;
    }

    .search-container {
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
        display: flex;
    }

    .search-input {
        width: 100%;
        max-width: 450px;
         padding: 12px 180px 12px 20px; /* deja espacio para la lupa */
        border-radius: 999px;
        background-color: #333;
        color: #fff;
        border: none;
        outline: none;
        font-size: 16px;
        box-sizing: border-box;
    }

    .search-bar-icon {
        position: absolute;
        right: 15px!important;
        top: 50%;
        transform: translateY(-50%);
        width: 20px !important;
        height: 20px !important;
        pointer-events: none;
        opacity: 0.7;
        fill: none !important;
    }

    .search-results {
        position: absolute;
        top: 100%;
        width: 100%;
        background: #171717;
        z-index: 1000;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        overflow-y: auto;
        padding: 0;
        left: 0;
        transform: none;
        max-height: 70vh;
    }

    .search-results-section {
        padding: 10px;
        padding-bottom: 3px;
        color: #fff;
    }

    .search-results-section>h3 {
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #ffffff;
        border-bottom: 2px solid rgba(255, 255, 255, 0.52);
        padding-bottom: 3px;
        position: sticky;
        top: 0;
        background: #171717; 
        z-index: 10;
        padding-top: 10px;
    }
        .search-results::-webkit-scrollbar {
        width: 8px;
    }

    .search-results::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
    }

    .search-results::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 4px;
    }

    .search-results::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.5);
    }

    .search-results-section:last-child {
        border-bottom: none;
    }

    .search-result-item {
        padding: 5px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .search-result-item>a {
        text-decoration: none;
        color: var(--font-primary);
    }

    .search-icon {
        display: none;
    }

    #read {
        width: 100%;
        padding: 14px 50px 14px 20px;
        border: none;
        border-radius: 40px;
        height: 45px;
        font-size: 16px;
        background-color: #333;
        color: white;
        box-shadow: inset 1px 1px 3px #1a1a1a, inset -1px -1px 3px #444;
        outline: none;
    }

    .search-results {
        width: 100%;
        border-radius: 7px !important;
        left: 50%;
        transform: translateX(-50%) !important;
        right: auto;
        max-width: 600px;
        max-height: 70vh;
    }

    

    .autor-info {
        display: flex;
        flex-direction: column;
        padding: 6px 0;
    }

    .autor-nombre {
        font-weight: 600;
        font-size: 16px;
        color: #ffffff;
        margin-bottom: 2px;
    }

    .autor-usuario {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.6);
    }

    .nombre-bloguis {
        font-size: 16px;
        color: #ffffff;
        margin-bottom: 2px;
    }
    #writeButton {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 0 16px;
        height: 40px;
        background-color: #F1928D;
        border-radius: 20px;
        text-decoration: none;
        border: none;
        font-weight: 500;
        transition: all 0.2s ease-in-out;
        box-shadow: rgba(241, 146, 141, 0.3) 0px 4px 15px;
    }

    #writeButton svg {
        stroke: rgb(255, 255, 255);
        fill: none;
        width: 16px;
        height: 16px;
    }

    .write-button-text {
        color: #fff;
        font-size: 15px;
    }
    [v-cloak] {
     display: none !important;
    }

    @media only screen and (max-width: 500px) {
        .menu--notificaciones {
            width: calc(100vw - 30vw);
            height: calc(100vh - 30vh);
            right: 0.5%;
        }

        .notification-link {
            padding: 6px;
        }

        .notification-description strong {
            max-width: 100px;
            font-size: 11px;
        }

        .notification-description span {
            font-size: 11px;
        }

        .notification-description {
            font-size: 13px;
            -webkit-line-clamp: 2;
        }

        .notification-time {
            margin-top: 0;
        }

        .notification-time span {
            font-size: 10px;
        }

        .notification-type {
            margin-bottom: 0;
        }

        .type-label {
            font-size: 12px;
        }

    }

    @media only screen and (min-width: 885px) and (max-width: 1024px) {
        #writeButton {
            width: 48px;
            height: 48px;
            padding: 0;
            border-radius: 50%!important;
            justify-content: center;
            align-items: center;
            gap: 0;
        }

        #writeButton .write-button-text {
            display: none;
        }

        #writeButton svg {
            width: 22px;
            height: 22px;
        }
    }

    @media only screen and (min-width:360px) and (max-width: 884px) {
        .search-results {
            top: 166px !important;
            width: 215px !important;
            border-radius: 0 0 12px 12px !important;
            right: 0 !important;
            left: auto !important;
            transform: none !important;
        }

        .search-mobile-wrapper {
            background-color: #171717;
            padding: 10px;
            border-radius: 0;
            width: fit-content;
            position: absolute;
            right: 0;
            top: 101px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
        }

        #read {
            background-color: #333;
            color: #ccc;
            border: none;
            padding: 8px 16px;
            font-size: 15px;
            border-radius: 999px;
            box-shadow: inset 1px 1px 3px #1a1a1a, inset -1px -1px 3px #444;
            width: 100%;
            min-width: 180px;
        }

        .search-icon {
            fill: none !important;
            stroke: #ffffff !important;
            display: block;
        }

        .dark .search-icon {
            fill: none !important;
            stroke: #ffffff !important;
        }
    }

    @media only screen and (max-width: 884px) {

        .autor-usuario-container {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .search-result-item {
            padding: 5px 0;
        }

        .autor-nombre {
            font-size: 14px;
        }

        .autor-usuario, .autor-seguidores {
            font-size: 12px;
        }

        .insignia-verificado {
            position: relative;
            margin-left: 4px;
        }


        #writeButton {
            width: 48px;
            height: 48px;
            padding: 0;
            border-radius: 50%!important;
            background-color: #F1928D;
            justify-content: center;
            align-items: center;
            gap: 0;
            border: none;
            box-shadow: rgba(241, 146, 141, 0.3) 0px 4px 15px;
        }

        #writeButton svg {
            stroke: #fff !important; /* Blanco */
            fill: none;
            width: 22px;
            height: 22px;
        }

        .dark #writeButton svg {
            stroke: #fff !important; /* Blanco */
            fill: none !important;
        }

        .write-button-text {
            display: none !important;
        }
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

    .winners-modal-overlay {
        position: fixed;
        inset: 0;
        z-index: 100000;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 16px;
        background-color: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(3px);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
        pointer-events: none;
    }

    .winners-modal-overlay.show {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .winners-modal {
        width: 100%;
        max-width: 550px;
        background-color: var(--epic-modal-background, #ffffff);
        color: var(--epic-modal-text-color, #363636);
        padding: 35px 40px;
        overflow-y: auto;
        border-radius: 16px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.4);
        position: relative;
        transform: translateY(20px) scale(0.98);
        transition: transform 0.3s ease;
        max-height: 90vh;
    }

    .winners-modal-overlay.show .winners-modal {
        transform: translateY(0) scale(1);
    }

    .winners-modal-close-x {
        position: absolute;
        top: 12px;
        right: 12px;
        background: transparent;
        border: none;
        color: var(--epic-modal-close-x-color, #666666);
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
        padding: 6px;
        border-radius: 50%;
        transition: background 0.2s;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .winners-modal-close-x:hover {
        background: var(--epic-modal-close-x-hover-bg, rgba(0, 0, 0, 0.05));
    }

    .dark .winners-modal-close-x {
        color: #cccccc;
    }

    .dark .winners-modal-close-x:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .winners-modal-header {
        text-align: center;
        margin-bottom: 25px;
    }

    .winners-modal-brand {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 0.95rem;
        font-weight: 700;
        color: #F1928D;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin: 0 0 16px 0;
        padding: 6px 16px;
        border: 1px solid rgba(241, 146, 141, 0.4);
        border-radius: 999px;
        background: rgba(241, 146, 141, 0.12);
        box-shadow: inset 0 0 10px rgba(241, 146, 141, 0.15);
    }

    .winners-modal-brand::before,
    .winners-modal-brand::after {
        content: "";
        width: 12px;
        height: 2px;
        background: currentColor;
        opacity: 0.5;
        border-radius: 2px;
    }

    .winners-modal-trophy {
        font-size: 48px;
        margin-bottom: 12px;
        animation: trophy-pulse 2s ease-in-out infinite;
    }

    @keyframes trophy-pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
    }

    .winners-modal-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 0 12px 0;
        color: var(--epic-modal-text-color, #363636);
        line-height: 1.4;
    }

    .dark .winners-modal-title {
        color: #FEFFFA;
    }

    .winners-modal-challenge {
        font-size: 1.1rem;
        color: #F1928D;
        font-weight: 600;
        margin: 0 0 20px 0;
    }

    .winners-list-container {
        margin: 20px 0;
    }

    .winner-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 15px;
        margin-bottom: 12px;
        background: rgba(241, 146, 141, 0.3);
        border-radius: 12px;
        border-left: 4px solid #F1928D;
        transition: all 0.3s ease;
    }

    .winner-item:hover {
        background: rgba(241, 146, 141, 0.35);
        transform: translateX(5px);
    }

    .winner-medal {
        font-size: 32px;
        flex-shrink: 0;
        line-height: 1;
    }

    .winner-info {
        flex: 1;
    }

    .winner-place {
        font-size: 0.9rem;
        font-weight: 700;
        color: #F1928D;
        margin: 0 0 5px 0;
        text-transform: uppercase;
    }

    .winner-username {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--epic-modal-text-color, #363636);
        margin: 0 0 5px 0;
        text-decoration: none;
        display: inline-block;
        transition: color 0.3s ease;
    }

    .dark .winner-username {
        color: #FEFFFA;
    }

    .winner-username:hover {
        color: #F1928D;
        text-decoration: underline;
    }

    .winner-prize {
        font-size: 0.85rem;
        color: var(--epic-modal-subtext-color, #666666);
        margin: 0 0 8px 0;
        font-style: italic;
    }

    .dark .winner-prize {
        color: #ccc;
    }

    .winner-article-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #F1928D;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .winner-article-link:hover {
        background: #e07a75;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.3);
        text-decoration: none;
        color: white;
    }

    .winners-modal-actions {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 25px;
    }

    .winners-btn {
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.3s ease;
        min-width: 140px;
    }

    .winners-btn-primary {
        background: #F1928D;
        color: white;
    }

    .winners-btn-primary:hover {
        background: #e07a75;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.3);
    }

    .winners-btn-secondary {
        background: transparent;
        color: #666;
        border: 2px solid #666;
    }

    .winners-btn-secondary:hover {
        background: #666;
        color: white;
        transform: translateY(-2px);
    }

    .dark .winners-btn-secondary {
        color: #ccc;
        border-color: #ccc;
    }

    .dark .winners-btn-secondary:hover {
        background: #ccc;
        color: #000;
    }

    .dark .winner-item {
        background: rgba(241, 146, 141, 0.5);
    }

    .dark .winner-item:hover {
        background: rgba(241, 146, 141, 0.55);
    }

    @media (max-width: 768px) {
        .winners-modal {
            padding: 25px 20px;
            max-width: 95vw;
        }

        .winners-modal-title {
            font-size: 1.3rem;
        }

        .winners-modal-challenge {
            font-size: 1rem;
        }

        .winner-item {
            padding: 12px;
            gap: 12px;
        }

        .winner-medal {
            font-size: 28px;
        }

        .winner-username {
            font-size: 1rem;
        }

        .winners-btn {
            padding: 10px 20px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .winners-modal {
            padding: 20px 15px;
            border-radius: 12px;
        }

        .winners-modal-trophy {
            font-size: 40px;
        }

        .winners-modal-title {
            font-size: 1.1rem;
        }

        .winners-modal-challenge {
            font-size: 0.95rem;
        }

        .winner-item {
            padding: 10px;
            gap: 10px;
        }

        .winner-medal {
            font-size: 24px;
        }

        .winner-place {
            font-size: 0.8rem;
        }

        .winner-username {
            font-size: 0.95rem;
        }

        .winner-prize {
            font-size: 0.75rem;
        }

        .winner-article-link {
            font-size: 0.75rem;
            padding: 5px 10px;
        }

        .winners-btn {
            padding: 8px 16px;
            font-size: 0.85rem;
            min-width: 120px;
        }
    }
    /* Efecto de iluminación para el botón Escribe durante el tutorial */
.tutorial-focus-button {
    z-index: 1000001 !important; /* Por encima del overlay del tutorial */
    position: relative !important;
    box-shadow: 0 0 20px 10px rgba(241, 146, 141, 0.7) !important; /* Resplandor rosa */
    transform: scale(1.05);
    transition: all 0.4s ease;
    animation: pulse-focus 2s infinite;
}

@keyframes pulse-focus {
    0% { box-shadow: 0 0 20px 5px rgba(241, 146, 141, 0.7); }
    50% { box-shadow: 0 0 30px 15px rgba(241, 146, 141, 0.9); }
    100% { box-shadow: 0 0 20px 5px rgba(241, 146, 141, 0.7); }
}

    /* ========== MODAL PERFIL DEMOGRÁFICO ========== */
    .modal-perfil-demografico {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 10000;
        display: none; /* Oculto por defecto */
        align-items: center;
        justify-content: center;
    }

    .modal-perfil-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(4px);
    }

    .modal-perfil-contenedor {
        position: relative;
        background: #3A3A3A;
        border-radius: 16px;
        padding: 40px 50px;
        max-width: 500px;
        width: 90%;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        z-index: 1;
        text-align: center;
    }

    .modal-perfil-cerrar {
        position: absolute;
        top: 20px;
        right: 20px;
        background: none;
        border: none;
        color: #fff;
        font-size: 32px;
        line-height: 1;
        cursor: pointer;
        padding: 0;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease;
    }

    .modal-perfil-cerrar:hover {
        transform: scale(1.1);
    }

    .modal-perfil-titulo {
        color: #fff;
        font-size: 32px;
        font-weight: 700;
        margin: 0 0 20px 0;
        letter-spacing: -0.5px;
    }

    .modal-perfil-descripcion {
        color: #fff;
        font-size: 16px;
        line-height: 1.5;
        margin: 0 0 35px 0;
        font-weight: 400;
    }

    .modal-perfil-botones {
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .modal-perfil-btn {
        flex: 1;
        padding: 14px 24px;
        border: none;
        border-radius: 10px;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        max-width: 200px;
    }

    .modal-perfil-btn-secundario {
        background: #8B8B8B;
        color: #fff;
    }

    .modal-perfil-btn-secundario:hover {
        background: #757575;
        transform: translateY(-2px);
    }

    .modal-perfil-btn-primario {
        background: #F1928D;
        color: #fff;
    }

    .modal-perfil-btn-primario:hover {
        background: #E87D77;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(241, 146, 141, 0.4);
    }

    /* Animaciones */
    @keyframes fadeInScale {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes fadeOutScale {
        from {
            opacity: 1;
            transform: scale(1);
        }
        to {
            opacity: 0;
            transform: scale(0.9);
        }
    }

    /* Responsive para móviles */
    @media only screen and (max-width: 768px) {
        .modal-perfil-contenedor {
            padding: 30px 25px;
            max-width: 90%;
        }
        
        .modal-perfil-titulo {
            font-size: 26px;
        }
        
        .modal-perfil-descripcion {
            font-size: 14px;
        }
        
        .modal-perfil-botones {
            flex-direction: column;
        }
        
        .modal-perfil-btn {
            max-width: 100%;
        }
    }

#lista-campos-faltantes {
    list-style-type: disc; 
    color: #ffffff;       
    text-align: left;      
    margin: 15px 0 25px 0; 
    padding-left: 45px;   
    font-size: 16px !important;
    line-height: 1.6;      
}

#lista-campos-faltantes li {    
    text-transform: capitalize; 
    margin-bottom: 8px;
}

#lista-campos-faltantes li::marker {
    color: #F1928D; 
    
}

#lista-campos-faltantes li {
    font-size: 16px !important; 
    line-height: 1.6 !important;
    margin-bottom: 8px !important;
}


</style>
<?php
$cambiarFondo = '';

$cambiarFondo = '<a class="h-icon" alt="Theme Icon" @click="changeTheme" title="Cambiar modo claro/oscuro">
                            <svg width="22" viewBox="0 0 11 11" fill="#FEFFFA">
                                <use :class="this.theme===\'dark\' ? \'\' : \'\'"
                                    :href="this.theme===\'dark\' ? \'#sun\' : \'#moon\'"></use>
                            </svg>
                        </a>';

$vista_actual = isset($_REQUEST["view"]) ? $_REQUEST["view"] : "";
$edit_articulo = isset($_REQUEST["edit"]) && $_REQUEST["edit"] == 'true';
$sesion_iniciada = isset($_SESSION['login_blogui']) && $_SESSION['login_blogui'] == true;
$vistas_mostrar_ayuda = ["inicio", "guardados", "mis-articulos"];
if($vista_actual == "" || $vista_actual == null) {
    $vista_actual = "inicio";
}
$mostrar_boton_ayuda = $sesion_iniciada && in_array($vista_actual, $vistas_mostrar_ayuda) && !($vista_actual == "articulo" && $edit_articulo);

if (!isset($_REQUEST["view"]) || ($_REQUEST["view"] != "crear-articulo" && $_REQUEST["view"] != "articulo")): ?>
    <nav id="app-nav" v-cloak>
        <div class="nav-main nav-dark">
            <div id="nav-left">
                <a class="h-icon" href="<?php echo $ref_rel ?>" title="Inicio"><img src="<?php echo $ref_rel ?>assets/images/logo.png" alt="Logo"></a>
                <div v-if="mostrarBusqueda && esMovil" class="search-mobile-wrapper">
                    <input
                        ref="inputBusqueda"
                        v-model="busqueda"
                        @focus="mostrarResultados = true"
                        @keydown="handleKeydown"
                        id="read"
                        type="text"
                        name="read"
                        placeholder="Búsqueda" />
                </div>

                <div
                    v-if="mostrarResultados && esUsuarioActivo && busqueda && (
                        (busquedaAutores && busquedaAutores.length) || 
                        (busquedaArticulos && busquedaArticulos.length) || 
                        (busquedaCategorias && busquedaCategorias.length) ||
                        (busquedaTags && busquedaTags.length)
                    )"
                    ref="resultadosBusqueda"
                    class="search-results"
                    v-cloak>

                    <div v-if="busquedaAutores && busquedaAutores.length" class="search-results-section autores">
                        <h3>Autores</h3>
                        <div v-for="res in busquedaAutores" :key="res.ID" class="search-result-item" style="padding: 12px 16px; border-bottom: 1px solid #f0f0f0;">
                            <a class="link" :href="'perfil?id=' + res.ID" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 12px;">
                                <img :src="res.FOTO_PERFIL ? (global_reposerver + '/public/' + res.FOTO_PERFIL) : './assets/images/perfil.svg'"
                                     :alt="res.NOMBRE"
                                     class="autor-foto"
                                     style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
                                        <span class="autor-nombre">{{ res.NOMBRE }}</span>
                                        <img v-if="Number(res.OFICIAL) === 1 || Number(res.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" class="insignia-verificado" alt="Insignia" style="width:16px; height:16px; vertical-align: middle;">
                                    </div>
                                    <div class="autor-usuario-container" style="display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                        <span class="autor-usuario" style="font-weight: 600; font-size: 14px; color: #666666;">{{ res.USUARIO }}</span>                                       
                                        <span v-if="res.SEGUIDORES && res.SEGUIDORES > 0" class="autor-seguidores" style="color: #8e8e8e; font-size: 14px;">
                                            • {{ res.SEGUIDORES >= 1000000 ? (res.SEGUIDORES/1000000).toFixed(1) + ' mill.' : res.SEGUIDORES >= 1000 ? (res.SEGUIDORES/1000).toFixed(1) + 'k' : res.SEGUIDORES }} seguidores
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div v-if="busquedaArticulos && busquedaArticulos.length" class="search-results-section">
                        <h3>Bloguis</h3>
                        <div v-for="res in busquedaArticulos" :key="res.ID" class="search-result-item">
                            <a class="link" :href="'articulo?id='+res.ID+ '&edit=false'">
                                <p class="nombre-bloguis">{{ res.TITULO }}</p>
                            </a>
                        </div>
                    </div>

                    <!-- <div v-if="busquedaCategorias && busquedaCategorias.length" class="search-results-section">
                        <h3>Temas</h3>
                        <div v-for="res in busquedaCategorias" :key="res.ID" class="search-result-item">
                            <p class="nombre-bloguis">{{ res.NOMBRE }}</p>
                        </div>
                    </div> -->
                    <div v-if="busquedaTags && busquedaTags.length" class="search-results-section">
                        <h3>Tags</h3>
                        <div v-for="res in busquedaTags" :key="res.ID" class="search-result-item">
                            <a href="#" @click.prevent="filtrarPorTag(res.NOMBRE)" class="link">
                                <p class="nombre-bloguis">{{ res.NOMBRE.startsWith('#') ? res.NOMBRE : '#' + res.NOMBRE }}</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="!esMovil" class="search-container">
                <div class="search-wrapper">
                    <input
                        ref="inputBusqueda"
                        v-model="busqueda"
                        @keydown="esUsuarioActivo ? handleKeydown($event) : null"
                        id="read"
                        type="text"
                        name="read"
                        class="search-input">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search search-bar-icon">
                            <circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </input>
                </div>
            </div>
            <div id="nav-right">
                <!--<a id="writeButton" class="semi-round h-icon" href="<?php echo $ref_rel ?>crear-articulo" class="semi-round" style="justify-content: flex-start; background-color: #FEFFFA; text-decoration:none;"  >
                        <span class="icon-button" style="display: flex; align-items: center;">
                            <svg width="12" heigth='12' viewBox="0 0 50 50" style="fill: #D9D9D9">
                                <use href="#pencil"></use>
                            </svg>
                            
                        </span>                        
                    </a>-->
                <a href="#" @click.prevent="toggleSearch" title="Buscar"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search search-icon"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg></a>
                <a id="writeButton" :href="esUsuarioActivo ? ref_rel + 'crear-articulo' : ref_rel + 'confi-perfil'" title="Crear nuevo artículo" style="display: flex; justify-content: center; align-items: center; gap: 8px; padding: 0 16px; height: 40px; background-color: #F1928D; border-radius: 20px; text-decoration: none; border: none; font-weight: 600; color: white; box-shadow: rgba(241, 146, 141, 0.3) 0px 4px 15px; transition: all 0.3s ease; animation: writeButtonPulse 2s ease-in-out infinite;">
                    <span class="icon-button" style="display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-write">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4Z"></path>
                        </svg>
                    </span>
                    <span class="write-button-text" style="color: white; font-size: 15px;">Escribe</span>
                </a>
                <?= $cambiarFondo ?>
                <?php if ($mostrar_boton_ayuda): ?>
                <div class="help-dropdown-wrapper" style="position: relative;">
                    <a class="h-icon" alt="Help Icon" @click.prevent="toggleHelpDropdown" title="Ayuda">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-help-circle">
                            <circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path>
                        </svg>
                    </a>
                    <div v-if="showHelpDropdown" class="help-dropdown" @click.stop>
                        <a href="#" @click.prevent="reproducirTutorial" class="help-dropdown-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path>
                            </svg>
                            Reproducir tutorial
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                <a class="h-icon" alt="Notify Icon" @mouseover="notificacionesSilenciosas" 
                @click.prevent="openMenu()"  title="Notificaciones">
                    <div class="dot-icon-div">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                        </svg>
                        <div class="dot-icon" v-if="nuevas && esUsuarioActivo"></div>
                    </div>
                </a>
                <a class="h-icon" @click="openSimpleMenu()" alt="Perfil Icon" title="Mi perfil">
                    <img :src="fotoPerfil ? `${fotoPerfil}` : './assets/images/perfil.svg'" alt="" class="imagen_perfil_header">
                </a>
            </div>
            <!-- Alert for unverified accounts -->
            <div v-if="bloguiUser && bloguiUser.VERIFICADO === '0' && showVerificationAlert" class="verification-alert">
                <div class="verification-alert-content">
                    <div class="verification-alert-text">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="verification-icon">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                        <span>Cuenta no verificada. <a href="./confi-perfil" class="verification-link">Verifica tu cuenta aquí</a></span>
                    </div>
                    <button @click="dismissVerificationAlert" class="verification-close" aria-label="Cerrar alerta">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Challenge Banner -->
            <div v-if="currentBanner" class="challenge-banner" :class="{'with-verification': showVerificationAlert}">
                <div class="challenge-banner-content">
                    <div class="challenge-banner-text">
                        <span class="challenge-icon">{{ currentBanner.icon }}</span>
                        <span v-if="currentBanner.type === 'challenge-pending'" style="line-height: 1.5;">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-progress'" style="line-height: 1.5;">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-discovery'">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'article-challenge'" style="line-height: 1.5;">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-grupos-lectura'" style="line-height: 1.5;">
                            <span v-if="contextualBannerText" v-html="contextualBannerText"></span>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-escribir' || currentBanner.type === 'contextual-escribir'" style="line-height: 1.5;">
                            <span v-if="contextualBannerText" v-html="contextualBannerText"></span>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type && currentBanner.type.startsWith('contextual-') && currentBanner.type !== 'contextual-challenge'" style="line-height: 1.5;">
                            <span v-if="contextualBannerText" v-html="contextualBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'contextual-challenge'" style="line-height: 1.5;">
                            <span v-if="contextualBannerText" v-html="contextualBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" @click.prevent="handleBannerButtonClick(currentBanner)" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'winner'" style="line-height: 1.5;">
                            <span v-if="currentBanner.winnerBannerText" v-html="currentBanner.winnerBannerText"></span>
                            <span v-else-if="winnerBannerText" v-html="winnerBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                            <a v-else-if="currentBanner.tagHref" :href="currentBanner.tagHref" class="challenge-link">Ver publicaciones</a>
                        </span>
                    </div>
                    <button @click="dismissCurrentBanner" class="challenge-close" aria-label="Cerrar banner">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div v-if="showAppDownloadModal && esMovil" class="app-download-modal-overlay" v-cloak>
                <div class="app-download-modal">
                    <div class="app-download-modal-logo">
                        <img src="<?php echo $ref_rel ?>assets/images/logo.png" alt="Blogui Logo">
                    </div>
                    <div class="app-download-modal-header">
                        <div class="app-download-modal-title">Descarga la app de Blogui</div>
                        <button type="button" class="app-download-secondary" @click="dismissAppDownload">Ahora no</button>
                    </div>
                    <p class="app-download-modal-text">
                        Lleva tus bloguis contigo, escribe y lee desde la app oficial de Blogui.
                    </p>
                    <div class="app-download-modal-actions">
                        <button type="button" class="app-download-primary" @click="openAppDownload">
                            Descargar ahora
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Modal de Ganadores de Challenge -->
            <div :class="['winners-modal-overlay', { show: showWinnersModal }]" v-if="showWinnersModal && winnersModalData">
                <div class="winners-modal">
                    <button type="button" class="winners-modal-close-x" @click="closeWinnersModal" aria-label="Cerrar">×</button>
                    
                    <div class="winners-modal-header">
                        <p class="winners-modal-brand">Blogui Challenge</p>
                        <div class="winners-modal-trophy">🏆</div>
                        <h2 class="winners-modal-title">¡{{winnersModalData.GANADORES.length === 1 ? 'Conoce al ganador' : 'Conoce a los ganadores'}}!</h2>
                        <p class="winners-modal-challenge">{{winnersModalData.CHALLENGE_TITULO}}</p>
                    </div>
                    
                    <div class="winners-list-container">
                        <div v-for="(ganador, index) in winnersModalData.GANADORES" :key="ganador.GANADOR_ID" class="winner-item">
                            <div class="winner-medal">
                                <span v-if="ganador.LUGAR == 1">🥇</span>
                                <span v-else-if="ganador.LUGAR == 2">🥈</span>
                                <span v-else-if="ganador.LUGAR == 3">🥉</span>
                                <span v-else>🎁</span>
                            </div>
                            <div class="winner-info">
                                <p class="winner-place">{{ganador.PUESTO_NOMBRE}}</p>
                                <a :href="'./perfil?id=' + ganador.USUARIO_ID" class="winner-username" @click="acknowledgeWinners">@{{ganador.USUARIO_USERNAME}}</a>
                                <p class="winner-prize" v-if="ganador.PREMIO">{{ganador.PREMIO}}</p>
                                <a v-if="ganador.BLOGUI_ID && winnersModalData.GANADORES.length > 1" :href="'./articulo?id=' + ganador.BLOGUI_ID" class="winner-article-link" @click="acknowledgeWinners">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14,2 14,8 20,8"></polyline>
                                        <line x1="16" x2="8" y1="13" y2="13"></line>
                                        <line x1="16" x2="8" y1="17" y2="17"></line>
                                        <polyline points="10,9 9,9 8,9"></polyline>
                                    </svg>
                                    Leer publicación
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="winners-modal-actions">
                        <a v-if="winnersModalData.GANADORES.length === 1 && winnersModalData.GANADORES[0].BLOGUI_ID" :href="'./articulo?id=' + winnersModalData.GANADORES[0].BLOGUI_ID" class="winners-btn winners-btn-primary" @click="acknowledgeWinners" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14,2 14,8 20,8"></polyline>
                                <line x1="16" x2="8" y1="13" y2="13"></line>
                                <line x1="16" x2="8" y1="17" y2="17"></line>
                                <polyline points="10,9 9,9 8,9"></polyline>
                            </svg>
                            Leer publicación
                        </a>
                        <button v-else class="winners-btn winners-btn-primary" @click="acknowledgeWinners">
                            Enterado
                        </button>
                        <button v-if="winnersModalData.GANADORES.length === 1 && winnersModalData.GANADORES[0].BLOGUI_ID" class="winners-btn winners-btn-secondary" @click="acknowledgeWinners">
                            Enterado
                        </button>
                    </div>
                </div>
            </div>
            
            <?php require_once $ref_rel . "menu-header.php" ?>
        </div>
    </nav>

<?php elseif ($_REQUEST["view"] == "crear-articulo" || (isset($_REQUEST["edit"]) && $_REQUEST["edit"] == "true")): ?>
    <nav id="app-nav" v-cloak>
        <div class="nav-main nav-dark">
            <div id="nav-left">
                <a class="h-icon" href="<?php echo $ref_rel ?>" title="Inicio"><img src="<?php echo $ref_rel ?>assets/images/logo.png" alt="Logo"></a>
                <div v-if="mostrarBusqueda && esMovil" class="search-mobile-wrapper">
                    <input
                        ref="inputBusqueda"
                        v-model="busqueda"
                        @focus="mostrarResultados = true"
                        @keydown="handleKeydown"
                        id="read"
                        type="text"
                        name="read"
                        placeholder="Búsqueda" />
                </div>

                <div
                    v-if="mostrarResultados && busqueda && (
                        (busquedaAutores && busquedaAutores.length) || 
                        (busquedaArticulos && busquedaArticulos.length) || 
                        (busquedaCategorias && busquedaCategorias.length) ||
                        (busquedaTags && busquedaTags.length)
                    )"
                    ref="resultadosBusqueda"
                    class="search-results"
                    v-cloak>

                    <div v-if="busquedaAutores && busquedaAutores.length" class="search-results-section autores">
                        <h3>Autores</h3>
                        <div v-for="res in busquedaAutores" :key="res.ID" class="search-result-item" style="padding: 12px 16px; border-bottom: 1px solid #f0f0f0;">
                            <a class="link" :href="'perfil?id=' + res.ID" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 12px;">
                                <img :src="res.FOTO_PERFIL ? (global_reposerver + '/public/' + res.FOTO_PERFIL) : './assets/images/perfil.svg'"
                                     :alt="res.NOMBRE"
                                     class="autor-foto"
                                     style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
                                        <span class="autor-nombre">{{ res.NOMBRE }}</span>
                                        <img v-if="Number(res.OFICIAL) === 1 || Number(res.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" class="insignia-verificado" alt="Insignia" style="width:16px; height:16px; vertical-align: middle;">
                                    </div>
                                    <div class="autor-usuario-container" style="display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                        <span class="autor-usuario" style="font-weight: 600; font-size: 14px; color: #666666;">{{ res.USUARIO }}</span>
                                        <span v-if="res.SEGUIDORES && res.SEGUIDORES > 0" class="autor-seguidores" style="color: #8e8e8e; font-size: 14px;">
                                            • {{ res.SEGUIDORES >= 1000000 ? (res.SEGUIDORES/1000000).toFixed(1) + ' mill.' : res.SEGUIDORES >= 1000 ? (res.SEGUIDORES/1000).toFixed(1) + 'k' : res.SEGUIDORES }} seguidores
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div v-if="busquedaArticulos && busquedaArticulos.length" class="search-results-section">
                        <h3>Bloguis</h3>
                        <div v-for="res in busquedaArticulos" :key="res.ID" class="search-result-item">
                            <a class="link" :href="'articulo?id='+res.ID+ '&edit=false'">
                                <p class="nombre-bloguis">{{ res.TITULO }}</p>
                            </a>
                        </div>
                    </div>

                    <!-- <div v-if="busquedaCategorias && busquedaCategorias.length" class="search-results-section">
                        <h3>Temas</h3>
                        <div v-for="res in busquedaCategorias" :key="res.ID" class="search-result-item">
                            <p class="nombre-bloguis">{{ res.NOMBRE }}</p>
                        </div>
                    </div> -->
                    <div v-if="busquedaTags && busquedaTags.length" class="search-results-section">
                        <h3>Tags</h3>
                        <div v-for="res in busquedaTags" :key="res.ID" class="search-result-item">
                            <a href="#" @click.prevent="filtrarPorTag(res.NOMBRE)" class="link">
                                <p class="nombre-bloguis">{{ res.NOMBRE.startsWith('#') ? res.NOMBRE : '#' + res.NOMBRE }}</p>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
            <div v-if="!esMovil" class="search-container">
                <div class="search-wrapper">
                    <input
                        ref="inputBusqueda"
                        v-model="busqueda"
                        @keydown="handleKeydown"
                        id="read"
                        type="text"
                        name="read"
                        class="search-input">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search search-bar-icon">
                            <circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </input>
                </div>
            </div>
            <div id="nav-right">
                <a href="#" @click.prevent="toggleSearch" title="Buscar"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search search-icon"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg></a>
                <div class="configIcons">

                    <img src="./assets/images/Gear.svg" onclick="showButtons()" class="dropMenu" style="display: flex;" title="Configuración">


                    <div id="botonDropdown" class="dropdown-menu">
                        <a class="h-icon" class="" alt="Theme Icon" onclick="cambiarImagen()" title="Cambiar imagen">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-image">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                            </svg>
                        </a>
                        <a class="h-icon" class="" alt="Theme Icon" onclick="justificarTexto();" title="Justificar texto">
                            <svg v-if="textoJustificado" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alignjustify">
                                <line x1="21" x2="3" y1="6" y2="6"></line><line x1="21" x2="3" y1="12" y2="12"></line><line x1="21" x2="3" y1="18" y2="18"></line>
                            </svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alignleft">
                                <line x1="21" x2="3" y1="6" y2="6"></line><line x1="15" x2="3" y1="12" y2="12"></line><line x1="17" x2="3" y1="18" y2="18"></line>
                            </svg>
                        </a>

                        <a class="h-icon fuente-icon" alt="Theme Icon" onclick="cambiarFuente()" title="Cambiar fuente">
                            <svg width="20" height="20" viewBox="0 0 14 10" fill="#FEFFFA">
                                <use href="#font"></use>
                            </svg>

                        </a>

                        <!-- <a class="h-icon" class=""  alt="Theme Icon" onclick="cambiarTamaño()">
                                <svg  width="24" height="20" viewBox="0 0 24 24"  fill="#FEFFFA">
                                    <use href="#fontSize"></use>
                                </svg>
                            </a> -->

                    </div>

                </div>

                <div class="header-icons-mobile">
                    <a class="h-icon" class="" alt="Theme Icon" onclick="cambiarImagen()" title="Cambiar imagen">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-image">
                            <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                        </svg>
                    </a>
                    <a class="h-icon" class="" alt="Theme Icon" onclick="justificarTexto()" title="Justificar texto">
                        <svg v-if="textoJustificado" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alignjustify">
                            <line x1="21" x2="3" y1="6" y2="6"></line><line x1="21" x2="3" y1="12" y2="12"></line><line x1="21" x2="3" y1="18" y2="18"></line>
                        </svg>
                        <svg v-else xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alignleft">
                            <line x1="21" x2="3" y1="6" y2="6"></line><line x1="15" x2="3" y1="12" y2="12"></line><line x1="17" x2="3" y1="18" y2="18"></line>
                        </svg>
                    </a>

                    <a class="h-icon" class="" alt="Theme Icon" onclick="cambiarFuente()" title="Cambiar fuente">
                        <svg width="20" height="20" viewBox="0 0 14 10" fill="#FEFFFA">
                            <use href="#font"></use>
                        </svg>

                    </a>

                    <!-- <a class="h-icon" class=""  alt="Theme Icon" onclick="cambiarTamaño()">
                                <svg  width="24" height="20" viewBox="0 0 24 24"  fill="#FEFFFA">
                                    <use href="#fontSize"></use>
                                </svg>
                            </a> -->
                </div>

                <?= $cambiarFondo ?>
                <?php if ($mostrar_boton_ayuda): ?>
                <div class="help-dropdown-wrapper" style="position: relative;">
                    <a class="h-icon" alt="Help Icon" @click.prevent="toggleHelpDropdown" title="Ayuda">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-help-circle">
                            <circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path>
                        </svg>
                    </a>
                    <div v-if="showHelpDropdown" class="help-dropdown" @click.stop>
                        <a href="#" @click.prevent="reproducirTutorial" class="help-dropdown-item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 8px;">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path>
                            </svg>
                            Reproducir tutorial
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                <a class="h-icon" alt="Notify Icon" style="margin-left: 3px;" @mouseover="notificacionesSilenciosas" @click="openMenu()" title="Notificaciones">
                    <div class="dot-icon-div">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                        </svg>
                        <div class="dot-icon" v-if="nuevas"></div>
                    </div>
                </a>
                <a class="h-icon" @click="openSimpleMenu()" alt="Perfil Icon" title="Mi perfil">
                    <img :src="fotoPerfil ? `${fotoPerfil}` : './assets/images/perfil.svg'" alt="" class="imagen_perfil_header">
                </a>
            </div>

            <!-- Alert for unverified accounts -->
            <div v-if="bloguiUser && bloguiUser.VERIFICADO === '0' && showVerificationAlert" class="verification-alert">
                <div class="verification-alert-content">
                    <div class="verification-alert-text">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="verification-icon">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                        <span>Cuenta no verificada. <a href="./confi-perfil" class="verification-link">Verifica tu cuenta aquí</a></span>
                    </div>
                    <button @click="dismissVerificationAlert" class="verification-close" aria-label="Cerrar alerta">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Challenge Banner -->
            <div v-if="currentBanner" class="challenge-banner" :class="{'with-verification': showVerificationAlert}">
                <div class="challenge-banner-content">
                    <div class="challenge-banner-text">
                        <span class="challenge-icon">{{ currentBanner.icon }}</span>
                        <span v-if="currentBanner.type === 'challenge-pending'" style="line-height: 1.5;">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-progress'" style="line-height: 1.5;">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-discovery'">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'article-challenge'" style="line-height: 1.5;">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-grupos-lectura'" style="line-height: 1.5;">
                            <span v-if="contextualBannerText" v-html="contextualBannerText"></span>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-escribir' || currentBanner.type === 'contextual-escribir'" style="line-height: 1.5;">
                            <span v-if="contextualBannerText" v-html="contextualBannerText"></span>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type && currentBanner.type.startsWith('contextual-') && currentBanner.type !== 'contextual-challenge'" style="line-height: 1.5;">
                            <span v-if="contextualBannerText" v-html="contextualBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'contextual-challenge'" style="line-height: 1.5;">
                            <span v-if="contextualBannerText" v-html="contextualBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" @click.prevent="handleBannerButtonClick(currentBanner)" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'winner'" style="line-height: 1.5;">
                            <span v-if="currentBanner.winnerBannerText" v-html="currentBanner.winnerBannerText"></span>
                            <span v-else-if="winnerBannerText" v-html="winnerBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                            <a v-else-if="currentBanner.tagHref" :href="currentBanner.tagHref" class="challenge-link">Ver publicaciones</a>
                        </span>
                    </div>
                    <button @click="dismissCurrentBanner" class="challenge-close" aria-label="Cerrar banner">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div v-if="showAppDownloadModal && esMovil" class="app-download-modal-overlay" v-cloak>
                <div class="app-download-modal">
                    <div class="app-download-modal-logo">
                        <img src="<?php echo $ref_rel ?>assets/images/logo.png" alt="Blogui Logo">
                    </div>
                    <div class="app-download-modal-header">
                        <div class="app-download-modal-title">Descarga la app de Blogui</div>
                        <button type="button" class="app-download-secondary" @click="dismissAppDownload">Ahora no</button>
                    </div>
                    <p class="app-download-modal-text">
                        Lleva tus bloguis contigo, escribe y lee desde la app oficial de Blogui.
                    </p>
                    <div class="app-download-modal-actions">
                        <button type="button" class="app-download-primary" @click="openAppDownload">
                            Descargar ahora
                        </button>
                    </div>
                </div>
            </div>
            <?php require_once $ref_rel . "menu-header.php" ?>
        </div>
    </nav>

<?php else: ?>
    <nav id="app-nav" v-cloak>
        <div class="nav-main nav-dark">
            <div id="nav-left">
                <a class="h-icon" href="<?php echo $ref_rel ?>" title="Inicio"><img src="<?php echo $ref_rel ?>assets/images/logo.png" alt="Logo"></a>
                <div v-if="mostrarBusqueda && esMovil" class="search-mobile-wrapper">
                    <input
                        ref="inputBusqueda"
                        v-model="busqueda"
                        @focus="mostrarResultados = true"
                        @keydown="handleKeydown"
                        id="read"
                        type="text"
                        name="read"
                        placeholder="Búsqueda" />
                </div>

                <div
                    v-if="mostrarResultados && busqueda && (
                        (busquedaAutores && busquedaAutores.length) || 
                        (busquedaArticulos && busquedaArticulos.length) || 
                        (busquedaCategorias && busquedaCategorias.length) ||
                        (busquedaTags && busquedaTags.length)
                    )"
                    ref="resultadosBusqueda"
                    class="search-results"
                    v-cloak>

                    <div v-if="busquedaAutores && busquedaAutores.length" class="search-results-section autores">
                        <h3>Autores</h3>
                        <div v-for="res in busquedaAutores" :key="res.ID" class="search-result-item" style="padding: 12px 16px; border-bottom: 1px solid #f0f0f0;">
                            <a class="link" :href="'perfil?id=' + res.ID" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 12px;">
                                <img :src="res.FOTO_PERFIL ? (global_reposerver + '/public/' + res.FOTO_PERFIL) : './assets/images/perfil.svg'"
                                     :alt="res.NOMBRE"
                                     class="autor-foto"
                                     style="width: 44px; height: 44px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 2px;">
                                        <span class="autor-nombre">{{ res.NOMBRE }}</span>
                                        <img v-if="Number(res.OFICIAL) === 1 || Number(res.OFICIAL) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" class="insignia-verificado" alt="Insignia" style="width:16px; height:16px; vertical-align: middle;">
                                    </div>
                                    <div class="autor-usuario-container" style="display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                        <span class="autor-usuario" style="font-weight: 600; font-size: 14px; color: #666666;">{{ res.USUARIO }}</span>
                                        <span v-if="res.SEGUIDORES && res.SEGUIDORES > 0" class="autor-seguidores" style="color: #8e8e8e; font-size: 14px;">
                                            • {{ res.SEGUIDORES >= 1000000 ? (res.SEGUIDORES/1000000).toFixed(1) + ' mill.' : res.SEGUIDORES >= 1000 ? (res.SEGUIDORES/1000).toFixed(1) + 'k' : res.SEGUIDORES }} seguidores
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div v-if="busquedaArticulos && busquedaArticulos.length" class="search-results-section">
                        <h3>Bloguis</h3>
                        <div v-for="res in busquedaArticulos" :key="res.ID" class="search-result-item">
                            <a class="link" :href="'articulo?id='+res.ID+ '&edit=false'">
                                <p class="nombre-bloguis">{{ res.TITULO }}</p>
                            </a>
                        </div>
                    </div>

                    <!-- <div v-if="busquedaCategorias && busquedaCategorias.length" class="search-results-section">
                        <h3>Temas</h3>
                        <div v-for="res in busquedaCategorias" :key="res.ID" class="search-result-item">
                            <p class="nombre-bloguis">{{ res.NOMBRE }}</p>
                        </div>
                    </div> -->
                    <div v-if="busquedaTags && busquedaTags.length" class="search-results-section">
                        <h3>Tags</h3>
                        <div v-for="res in busquedaTags" :key="res.ID" class="search-result-item">
                            <a href="#" @click.prevent="filtrarPorTag(res.NOMBRE)" class="link">
                                <p class="nombre-bloguis">{{ res.NOMBRE.startsWith('#') ? res.NOMBRE : '#' + res.NOMBRE }}</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="!esMovil" class="search-container">
                <div class="search-wrapper">
                    <input
                        ref="inputBusqueda"
                        v-model="busqueda"
                        @keydown="handleKeydown"
                        id="read"
                        type="text"
                        name="read"
                        class="search-input">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search search-bar-icon">
                            <circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </input>
                </div>
            </div>
            <div id="nav-right">
                <a href="#" @click.prevent="toggleSearch" title="Buscar"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search search-icon"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg></a>
                <a id="writeButton" href="<?php echo $ref_rel ?>crear-articulo" title="Crear nuevo artículo" style="display: flex; justify-content: center; align-items: center; gap: 8px; padding: 0 16px; height: 40px; background-color: #F1928D; border-radius: 20px; text-decoration: none; border: none; font-weight: 600; color: white; box-shadow: rgba(241, 146, 141, 0.3) 0px 4px 15px; transition: all 0.3s ease; animation: writeButtonPulse 2s ease-in-out infinite;">
                    <span class="icon-button" style="display: flex; align-items: center; justify-content: center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-write">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4Z"></path>
                        </svg>
                    </span>
                    <span class="write-button-text" style="color: white; font-size: 15px;">Escribe</span>
                </a>
                <div class="header-icons-mobile">

                    <a class="h-icon" class="" alt="Theme Icon" onclick="cambiarImagen()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-image">
                            <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                        </svg>
                    </a>
                    <a class="h-icon" class="" alt="Theme Icon" onclick="justificarTexto();">
                        <svg v-if="textoJustificado" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alignjustify">
                            <line x1="21" x2="3" y1="6" y2="6"></line><line x1="21" x2="3" y1="12" y2="12"></line><line x1="21" x2="3" y1="18" y2="18"></line>
                        </svg>
                        <svg v-else xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alignleft">
                            <line x1="21" x2="3" y1="6" y2="6"></line><line x1="15" x2="3" y1="12" y2="12"></line><line x1="17" x2="3" y1="18" y2="18"></line>
                        </svg>
                    </a>

                    <a class="h-icon" alt="Theme Icon" onclick="cambiarFuente()">
                        <svg width="20" height="20" viewBox="0 0 14 10" fill="#FEFFFA">
                            <use href="#font"></use>
                        </svg>

                    </a>

                    <!-- <a class="h-icon" class=""  alt="Theme Icon" onclick="cambiarTamaño()">
                                <svg  width="24" height="20" viewBox="0 0 24 24"  fill="#FEFFFA">
                                    <use href="#fontSize"></use>
                                </svg>
                            </a> -->
                </div>
                <div class="configIcons">

                    <img src="./assets/images/Gear.svg" onclick="showButtons()" class="dropMenu" title="Configuración">


                    <div id="botonDropdown" class="dropdown-menu">
                        <a class="h-icon" class="" alt="Theme Icon" onclick="cambiarImagen()" title="Cambiar imagen">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-image">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"></rect><circle cx="9" cy="9" r="2"></circle><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                            </svg>
                        </a>
                        <a class="h-icon" class="" alt="Theme Icon" onclick="justificarTexto();" title="Justificar texto">
                            <svg v-if="textoJustificado" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alignjustify">
                                <line x1="21" x2="3" y1="6" y2="6"></line><line x1="21" x2="3" y1="12" y2="12"></line><line x1="21" x2="3" y1="18" y2="18"></line>
                            </svg>
                            <svg v-else xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-alignleft">
                                <line x1="21" x2="3" y1="6" y2="6"></line><line x1="15" x2="3" y1="12" y2="12"></line><line x1="17" x2="3" y1="18" y2="18"></line>
                            </svg>
                        </a>

                        <a class="h-icon fuente-icon" alt="Theme Icon" onclick="cambiarFuente()" title="Cambiar fuente">
                            <svg width="20" height="20" viewBox="0 0 14 10" fill="#FEFFFA">
                                <use href="#font"></use>
                            </svg>

                        </a>

                        <!-- <a class="h-icon" class=""  alt="Theme Icon" onclick="cambiarTamaño()">
                                    <svg  width="24" height="20" viewBox="0 0 24 24"  fill="#FEFFFA">
                                        <use href="#fontSize"></use>
                                    </svg>
                                </a> -->

                    </div>

                </div>
                <!-- <a class="h-icon" href="<?php echo $ref_rel ?>registro" class="semi-round"  style="margin: 1px;justify-content: flex-start; background-color: #F8F8F8; text-decoration:none;"  >
                            <span class="icon-button" style="display: flex; align-items: center;">
                                <svg width="12" heigth='12' viewBox="0 0 9 8" style="fill: #CCC">
                                    <use href="#tree"></use>
                                </svg>
                                &nbsp;Read
                            </span>                        
                        </a> -->
                <?= $cambiarFondo ?>
                <a class="h-icon" alt="Notify Icon" @mouseover="notificacionesSilenciosas" @click="openMenu()">
                    <div class="dot-icon-div">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bell">
                            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                        </svg>
                        <div class="dot-icon" v-if="nuevas"></div>
                    </div>
                </a>

                <a class="h-icon" @click="openSimpleMenu()" alt="Perfil Icon">
                    <img :src="fotoPerfil ? `${fotoPerfil}` : './assets/images/perfil.svg'" alt="" class="imagen_perfil_header">
                </a>
            </div>
            <!-- Alert for unverified accounts -->
            <div v-if="bloguiUser && bloguiUser.VERIFICADO === '0' && showVerificationAlert" class="verification-alert">
                <div class="verification-alert-content">
                    <div class="verification-alert-text">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" class="verification-icon">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                        <span>Cuenta no verificada. <a href="./confi-perfil" class="verification-link">Verifica tu cuenta aquí</a></span>
                    </div>
                    <button @click="dismissVerificationAlert" class="verification-close" aria-label="Cerrar alerta">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Challenge Banner -->
            <div v-if="currentBanner" class="challenge-banner" :class="{'with-verification': showVerificationAlert}">
                <div class="challenge-banner-content">
                    <div class="challenge-banner-text">
                        <span class="challenge-icon">{{ currentBanner.icon }}</span>
                        <span v-if="currentBanner.type === 'challenge-pending'" style="line-height: 1.5;">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <span v-else>¡Estás inscrito en <strong>{{ currentBanner.challengeTitle }}</strong>{{ currentBanner.extraChallenges }}!</span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-progress'" style="line-height: 1.5;">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <span v-else>¡{{ currentBanner.challengeCount > 1 ? 'Tus textos están en marcha' : 'Tu texto está en marcha' }}! Interactúa en el hashtag</span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'challenge-discovery'">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <span v-else>🎯 ¡Hay {{ currentBanner.challengeCount }} challenge{{ currentBanner.challengeCount > 1 ? 's' : '' }} activo{{ currentBanner.challengeCount > 1 ? 's' : '' }}! Demuestra tu talento.</span>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                        <span v-else-if="currentBanner.type === 'article-challenge'" style="line-height: 1.5;">
                            <span v-if="currentBanner.challengeBannerText" v-html="currentBanner.challengeBannerText"></span>
                            <a v-if="currentBanner.challengeTag" :href="currentBanner.tagHref" class="challenge-tag-banner" style="text-decoration: none; cursor: pointer;">{{ currentBanner.challengeTag }}</a>
                            <a v-if="currentBanner.primaryAction && currentBanner.primaryAction.label && currentBanner.primaryAction.label.trim()" :href="currentBanner.primaryAction.href" class="challenge-link">{{ currentBanner.primaryAction.label }}</a>
                        </span>
                    </div>
                    <button @click="dismissCurrentBanner" class="challenge-close" aria-label="Cerrar banner">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div v-if="showAppDownloadModal && esMovil" class="app-download-modal-overlay" v-cloak>
                <div class="app-download-modal">
                    <div class="app-download-modal-logo">
                        <img src="<?php echo $ref_rel ?>assets/images/logo.png" alt="Blogui Logo">
                    </div>
                    <div class="app-download-modal-header">
                        <div class="app-download-modal-title">Descarga la app de Blogui</div>
                        <button type="button" class="app-download-secondary" @click="dismissAppDownload">Ahora no</button>
                    </div>
                    <p class="app-download-modal-text">
                        Lleva tus bloguis contigo, escribe y lee desde la app oficial de Blogui.
                    </p>
                    <div class="app-download-modal-actions">
                        <button type="button" class="app-download-primary" @click="openAppDownload">
                            Descargar ahora
                        </button>
                    </div>
                </div>
            </div>
            <?php require_once $ref_rel . "menu-header.php" ?>
        </div>
    </nav>

<?php endif ?>

<style>
@keyframes writeButtonPulse {
    0%, 100% {
        box-shadow: rgba(241, 146, 141, 0.3) 0px 4px 15px;
        transform: scale(1);
    }
    50% {
        box-shadow: rgba(241, 146, 141, 0.5) 0px 6px 20px;
        transform: scale(1.02);
    }
}

#writeButton:hover {
    transform: scale(1.05);
    box-shadow: rgba(241, 146, 141, 0.4) 0px 8px 25px;
}

/* Estilos para el modal de términos y condiciones */
.modal-terminos-global {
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
    padding: 20px;
    box-sizing: border-box;
}

.modal-terminos-content {
    background: white;
    border-radius: 8px;
    width: 90%;
    max-width: 800px;
    max-height: 80vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.modal-terminos-header {
    background: #f77b7b;
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-terminos-header h2 {
    margin: 0;
    font-size: 18px;
}

.modal-terminos-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}

.terminos-tabs {
    display: flex;
    margin-bottom: 20px;
    border-bottom: 1px solid #ddd;
}

.terminos-tab {
    background: none;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    transition: all 0.3s;
    font-size: 14px;
}

.terminos-tab.active {
    border-bottom-color: #f77b7b;
    color: #f77b7b;
    font-weight: bold;
}

.terminos-content {
    line-height: 1.6;
}

.terminos-content h2 {
    color: #333;
    margin-top: 20px;
    margin-bottom: 10px;
    font-size: 16px;
    font-weight: bold;
}

.terminos-content p {
    margin-bottom: 15px;
    color: #666;
    font-size: 14px;
}

.terminos-content ul {
    margin-bottom: 15px;
    padding-left: 20px;
}

.terminos-content li {
    margin-bottom: 5px;
    color: #666;
    font-size: 14px;
}

.modal-terminos-footer {
    padding: 20px;
    border-top: 1px solid #ddd;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.btn-aceptar-terminos {
    background: #f77b7b;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
}

.btn-cancelar-terminos {
    background: #6c757d;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
}

.btn-aceptar-terminos:hover {
    background: #e66a6a;
}

.btn-cancelar-terminos:hover {
    background: #5a6268;
}

.modal-terminos-global[style*="display: flex"] ~ .swal2-container,
.modal-terminos-global[style*="display: flex"] ~ * .swal2-container {
    z-index: 1000000 !important;
}

.modal-terminos-global[style*="display: flex"] ~ .swal2-popup,
.modal-terminos-global[style*="display: flex"] ~ * .swal2-popup {
    z-index: 1000001 !important;
}

.modal-terminos-global[style*="display: flex"] ~ .swal2-backdrop,
.modal-terminos-global[style*="display: flex"] ~ * .swal2-backdrop {
    z-index: 999999 !important;
}

.modal-terminos-visible .swal2-container {
    z-index: 1000000 !important;
}

.modal-terminos-visible .swal2-popup {
    z-index: 1000001 !important;
}

.modal-terminos-visible .swal2-backdrop {
    z-index: 999999 !important;
}

@media only screen and (max-width: 767.98px) {
    .modal-terminos-visible .swal2-html-container p {
        font-size: 14px !important;
    }

    .modal-terminos-visible .swal2-title strong{
        font-size: 18px !important;
        text-align: center !important;
    }

    .modal-terminos-visible .swal2-icon-content {
        font-size: 50px !important;
    }

    .modal-terminos-visible .swal2-styled.swal2-confirm {
        font-size: 16px !important;
    }

.modal-terminos-visible .swal2-styled.swal2-cancel {
    font-size: 16px !important;
}

/* Overlay de protección adicional */
.modal-terminos-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
    z-index: 9998;
    pointer-events: all;
    display: none;
}

/* Bloquear scroll cuando el modal esté visible */
.modal-terminos-visible {
    overflow: hidden !important;
}

.modal-terminos-visible body {
    overflow: hidden !important;
}
}
</style>

<!-- Overlay de protección adicional -->
<div id="modal-terminos-overlay" class="modal-terminos-overlay" style="display: none;"></div>

<!-- Modal de Términos y Condiciones Global -->
<div id="modal-terminos-global" class="modal-terminos-global" style="display: none;">
    <div class="modal-terminos-content">
        <div class="modal-terminos-header">
            <h2 id="modal-terminos-titulo">Términos y Condiciones</h2>
        </div>
        <div class="modal-terminos-body">
            <div class="terminos-tabs">
                <button type="button" onclick="cambiarSeccionTerminos('TyC')" id="tab-tyc" class="terminos-tab active">Términos y Condiciones</button>
                <button type="button" onclick="cambiarSeccionTerminos('EdC')" id="tab-edc" class="terminos-tab">Estándares de Contenido</button>
            </div>
            
            <div id="contenido-tyc" class="terminos-content">
                <h2>Términos y Condiciones para el uso del sitio Blogui.com</h2>
                <h2>Aceptación de los Términos de Uso</h2>
                <p>
                Estos Términos de Uso constituyen un acuerdo entre usted y Parafarmacia SA de CV (en lo sucesivo, “nosotros”, “nos” o “el titular”). Los presentes términos y condiciones, junto con los documentos que se incorporan expresamente por referencia (en conjunto, los “Términos de Uso”), rigen el acceso y uso que usted haga de Blogui.com, incluyendo cualquier contenido, funcionalidad y servicios ofrecidos en o a través de dicho sitio web (en adelante, el “Sitio Web”), ya sea como visitante o como usuario registrado.
                </p>
                <p> Lea los Términos de Uso detenidamente antes de comenzar a usar el Sitio Web. Al
                    hacer clic para aceptar o acordar los Términos de Uso, cuando esta opción esté
                    disponible, usted acepta cumplir y regirse por estos Términos de Uso y nuestra
                    Política de Privacidad, disponible en [URL DE LA POLÍTICA DE PRIVACIDAD],
                    que se incorpora aquí por referencia. Si no está de acuerdo con estos Términos de
                    Uso o la Política de Privacidad, no debe acceder ni utilizar el Sitio Web.
                </p>
                <p>Este Sitio Web se ofrece y está disponible para usuarios que tengan dieciocho
                    (18) años de edad o más. Aunque el Sitio está destinado principalmente a usuarios
                    residentes en México, también puede ser accesible desde otros países. Al utilizar
                    este Sitio Web, usted declara y garantiza que cumple con la mayoría de edad legal
                    en su país de residencia para celebrar un contrato vinculante y que acepta
                    sujetarse a los presentes Términos y Condiciones, los cuales se rigen conforme a
                    las leyes de los Estados Unidos Mexicanos. Si no cumple con estos requisitos, no
                    debe acceder ni utilizar el Sitio Web.</p> <br>
                <h2>Cambios en los Términos de Uso</h2>
                <p>Podemos revisar y actualizar estos Términos de Uso ocasionalmente a nuestra
                    entera discreción. Todos los cambios entran en vigor de inmediato cuando los
                    publicamos y se aplican a todo acceso y uso del Sitio Web a partir de entonces.
                    Sin embargo, cualquier cambio en las disposiciones de resolución de disputas
                    establecidas en Legislación Aplicable y Jurisdicción no se aplicará a cualquier
                    disputa de la cual las partes tengan conocimiento real en o antes de la fecha en
                    que se publique el cambio en el Sitio Web.
                    Su uso continuado del Sitio Web después de la publicación de los Términos de
                    Uso revisados significa que acepta los cambios. Se espera que revise esta página
                    de vez en cuando para conocer cualquier cambio, ya que estos son vinculantes
                    para usted.</p> <br>
                <h2>Acceso al Sitio Web y Seguridad de la Cuenta</h2>
                <p>Nos reservamos el derecho de retirar o modificar este Sitio Web y cualquier
                    servicio o material que proporcionemos en el Sitio Web, a nuestra entera
                    discreción y sin previo aviso. No seremos responsables si, por cualquier motivo,
                    alguna parte o la totalidad del Sitio Web no está disponible en cualquier momento
                    o durante cualquier período. De vez en cuando, podemos restringir el acceso de
                    los usuarios, incluidos los usuarios registrados, a algunas partes del Sitio Web o al
                    Sitio Web en su totalidad.</p>
                <p>Usted es responsable de:</p>
                <ul>
                    <li>Realizar todas las gestiones necesarias para tener acceso al Sitio Web.
                    </li>
                    <li>Asegurarse de que todas las personas que accedan al Sitio Web a través
                        de su conexión a Internet conozcan y cumplan estos Términos de Uso.
                    </li>
                </ul>
                <p>Para acceder al Sitio Web o a algunos de los recursos que ofrece, es posible que
                    deba proporcionar ciertos datos de registro u otra información. Es condición para
                    el uso del Sitio Web que toda la información que proporcione sea correcta, actual y
                    completa. Usted acepta que toda la información proporcionada para registrarse en
                    este Sitio Web o de otro modo, incluyendo, entre otros, a través del uso de
                    cualquier característica interactiva en el Sitio Web, se rige por nuestra Política de
                    Privacidad [ENLACE A LA POLÍTICA DE PRIVACIDAD], y consiente todas las
                    acciones que tomemos con respecto a su información de acuerdo con nuestra
                    Política de Privacidad.</p>
                <p>Si elige, o se le proporciona, un nombre de usuario, contraseña u otra pieza de
                    información como parte de nuestros procedimientos de seguridad, debe tratar
                    dicha información como confidencial y no debe divulgarla a ninguna otra persona o
                    entidad. También reconoce que su cuenta es personal para usted y acepta no
                    permitir que ninguna otra persona acceda a este Sitio Web o a partes de él
                    utilizando su nombre de usuario, contraseña u otra información de seguridad.
                    Acepta notificarnos de inmediato cualquier acceso o uso no autorizado de su
                    nombre de usuario o contraseña o cualquier otra violación de seguridad. También
                    acepta asegurarse de cerrar su cuenta al final de cada sesión. Debe tener especial
                    cuidado al acceder a su cuenta desde una computadora pública o compartida para
                    que otros no puedan ver o registrar su contraseña u otra información personal.
                </p>
                <p>Tenemos derecho a deshabilitar cualquier nombre de usuario, contraseña u otro
                    identificador, ya sea que haya sido elegido por usted o proporcionado por
                    nosotros, en cualquier momento a nuestra entera discreción por cualquier motivo o
                    sin motivo incluso si, a nuestra opinión, ha violado alguna disposición de estos
                    Términos de Uso o nuestro Estándar de Contenido. </p> <br>
                <h2>Derechos de Propiedad Intelectual</h2>
                <p>El Sitio Web y todos sus contenidos, características y funcionalidades (incluyendo,
                    entre otros, toda la información, software, texto, exhibiciones, imágenes, video y
                    audio, así como el diseño, selección y disposición de estos) son propiedad del
                    Titular, sus licenciatarios o de otros proveedores de dicho material y están
                    protegidos por las leyes mexicanas e internacionales de derechos de autor,
                    marcas registradas, patentes, secretos comerciales y otros derechos de propiedad
                    intelectual o de derechos de propiedad.</p>
                <p> Estos Términos de Uso le permiten utilizar el Sitio Web solo para su uso personal
                    y no comercial. No debe reproducir, distribuir, modificar, crear obras derivadas de,
                    exhibir públicamente, ejecutar públicamente, republicar, descargar, almacenar o
                    transmitir ningún material de nuestro Sitio Web, salvo en los siguientes casos:</p>
                <ul>
                    <li>Su computadora puede almacenar temporalmente copias de dichos
                        materiales en la memoria RAM como resultado incidental de su acceso y
                        visualización de esos materiales.</li>
                    <li>Puede almacenar archivos que son almacenados en caché
                        automáticamente por su navegador web para mejorar la visualización.</li>
                    <li>Puede imprimir o descargar una copia de un número razonable de páginas
                        del Sitio Web para su propio uso personal y no comercial, y no para su
                        reproducción, publicación o distribución posterior.</li>
                    <li>Si proporcionamos aplicaciones de escritorio, móviles u otras para su
                        descarga, puede descargar una sola copia a su computadora o dispositivo
                        móvil únicamente para su uso personal y no comercial, siempre que acepte
                        estar sujeto a nuestro acuerdo de licencia de usuario final para dichas
                        aplicaciones.</li>
                    <li>Si proporcionamos funciones de redes sociales con cierto contenido, puede
                        realizar las acciones habilitadas por dichas funciones.</li>
                </ul>
                <p>No debe:</p>
                <ul>
                    <li>Modificar copias de cualquier material de este sitio.</li>
                    <li>Usar ilustraciones, fotografías, secuencias de video o audio, o gráficos por
                        separado del texto que las acompaña.</li>
                    <li>Eliminar o alterar avisos de derechos de autor, marcas registradas u otros
                        derechos de propiedad en copias de materiales de este sitio.</li>
                    <li>No debe acceder ni utilizar ninguna parte del Sitio Web o cualquier servicio
                        o material disponible a través del Sitio Web con fines comerciales.</li>
                </ul>
                <p> Si desea hacer algún uso de los materiales en el Sitio Web distinto al establecido
                    en esta sección, envíe su solicitud a: hola@blogui.com</p>
                <p>Si imprime, copia, modifica, descarga o de otro modo utiliza o proporciona a otra
                    persona acceso a cualquier parte del Sitio Web en violación de estos Términos de
                    Uso, su derecho a utilizar el Sitio Web cesará de inmediato y deberá, a nuestra
                    elección, devolver o destruir cualquier copia de los materiales que haya realizado.
                    No se transfiere a usted ningún derecho, título o interés en o hacia el Sitio Web o
                    cualquier contenido del Sitio Web, y todos los derechos no otorgados
                    expresamente están reservados por el Titular. Cualquier uso del Sitio Web que no
                    esté expresamente permitido por estos Términos de Uso constituye una violación
                    de los mismos y puede infringir leyes de derechos de autor, marcas registradas y
                    otras leyes.</p><br>
                <h2>Marcas Registradas</h2>
                <p> El término BLOGUI, y todos los nombres relacionados, logotipos, nombres de
                    productos y servicios, diseños y eslóganes son marcas registradas del Titular o de
                    sus afiliados o licenciatarios. No debe usar dichas marcas sin el permiso previo
                    por escrito del Titular. Todos los demás nombres, logotipos, nombres de productos
                    y servicios, diseños y eslóganes en este Sitio Web son marcas registradas de sus
                    respectivos propietarios.</p> <br>
                <h2>Usos Prohibidos</h2>
                <p> Puede usar el Sitio Web únicamente para fines legales y de acuerdo con estos
                    Términos de Uso. Usted acepta no utilizar el Sitio Web:</p>
                <ul>
                    <li>De cualquier forma que viole cualquier ley o regulación federal, estatal, local
                        o internacional aplicable (incluidas, sin limitación, las leyes sobre la
                        exportación de datos o software hacia y desde México u otros países).</li>
                    <li>Con el propósito de explotar, dañar o intentar explotar o dañar a menores
                        de cualquier manera, exponiéndolos a contenido inapropiado, solicitando
                        información de identificación personal o de otra manera.</li>
                    <li>Para enviar, recibir, cargar, descargar, utilizar o reutilizar material que no
                        cumpla con los Estándares de Contenido [ENLACE A LOS ESTÁNDARES
                        DE CONTENIDO] establecidos en estos Términos de Uso.</li>
                    <li>Para transmitir o procurar la transmisión de cualquier material publicitario o
                        promocional, incluido cualquier “correo basura”, “carta en cadena”, “spam” o
                        cualquier otra solicitud similar.</li>
                    <li>Para hacerse pasar o intentar hacerse pasar por el Titular, un empleado del
                        Titular, otro usuario o cualquier otra persona o entidad, incluyendo, sin
                        limitación, el uso de direcciones de correo electrónico o nombres de usuario
                        asociados con cualquiera de los anteriores.</li>
                    <li>Para participar en cualquier otra conducta que restrinja o inhiba el uso o
                        disfrute del Sitio Web por parte de cualquier persona, o que, según
                        determinemos, pueda dañar a el Titular o a los usuarios del Sitio Web, o
                        exponerlos a responsabilidades.</li>
                </ul>
                <p>Además, acepta no:</p>
                <ul>
                    <li>Usar el Sitio Web de manera que pueda desactivar, sobrecargar, dañar o
                        perjudicar el sitio o interferir con el uso del Sitio Web por parte de cualquier
                        otra parte, incluida su capacidad de participar en actividades en tiempo real
                        a través del Sitio Web.</li>
                    <li>Usar cualquier robot, araña u otro dispositivo automático, proceso o medio
                        para acceder al Sitio Web para cualquier propósito, incluido el monitoreo o
                        la copia de cualquier material en el Sitio Web.</li>
                    <li>Usar cualquier proceso manual para monitorear o copiar cualquier material
                        en el Sitio Web, o para cualquier otro propósito no autorizado expresamente
                        en estos Términos de Uso, sin nuestro previo consentimiento por escrito.</li>
                    <li>Usar cualquier dispositivo, software o rutina que interfiera con el
                        funcionamiento adecuado del Sitio Web.</li>
                    <li>Introducir cualquier virus, caballo de Troya, gusano, bomba lógica o
                        cualquier otro material que sea malicioso o tecnológicamente dañino.</li>
                    <li>Intentar obtener acceso no autorizado, interferir con, dañar o interrumpir
                        cualquier parte del Sitio Web, el servidor en el que se almacena el Sitio
                        Web o cualquier servidor, computadora o base de datos conectada al Sitio
                        Web.</li>
                    <li>Atacar el Sitio Web mediante un ataque de denegación de servicio o un
                        ataque distribuido de denegación de servicio.</li>
                    <li>Intentar interferir de otra manera con el funcionamiento adecuado del Sitio
                        Web.</li>
                </ul> <br>
                <h2> Contribuciones del Usuario</h2>
                <p>El Sitio Web contiene blogs personales y puede incluir tableros de mensajes,
                    foros, perfiles, tablones de anuncios y otras funcionalidades interactivas
                    (colectivamente, “Servicios Interactivos”) que permiten a los usuarios publicar,
                    enviar, mostrar o compartir contenido o materiales (colectivamente,
                    “Contribuciones del Usuario”) dentro o a través del Sitio Web.</p>
                <p>Todas las Contribuciones del Usuario deben cumplir con los Estándares de
                    Contenido establecidos en estos Términos de Uso.</p>
                <p>Usted conservará todos los derechos de propiedad intelectual y, en su caso, los
                    derechos morales sobre sus Contribuciones del Usuario. Al publicar contenido en
                    el Sitio Web, nos otorga una licencia no exclusiva, mundial, libre de regalías,
                    sublicenciable y transferible para usar, reproducir, modificar, adaptar, ejecutar,
                    mostrar públicamente y distribuir dicho contenido únicamente en relación con la
                    operación, promoción y mejora del Sitio Web y sus Servicios Interactivos.</p>
                <p> Esta licencia continuará vigente mientras su contenido permanezca publicado en
                    el Sitio Web, y se extinguirá cuando usted lo elimine o solicite su eliminación, salvo
                    en la medida en que se haya compartido con otros usuarios y estos no lo hayan
                    eliminado.</p>
                <p>Asimismo, usted reconoce y acepta que podremos incluir su nombre o seudónimo
                    como autor del contenido, respetando en todo momento su derecho a ser
                    reconocido como autor, salvo que nos indique lo contrario. Nos comprometemos a
                    no modificar el sentido del contenido ni a usarlo de manera que pueda perjudicar
                    su integridad o reputación.</p>
                <p>Usted declara y garantiza que:</p>
                <ul>
                    <li>Es propietario o controla todos los derechos sobre las Contribuciones del
                        Usuario y tiene el derecho de otorgar la licencia mencionada anteriormente
                        a nosotros, a nuestras afiliadas y proveedores de servicios, y a cada uno de
                        sus respectivos licenciatarios, sucesores y cesionarios. </li>
                    <li>Todas sus Contribuciones del Usuario cumplen y cumplirán con estos
                        Términos de Uso. Usted comprende y reconoce que es responsable de
                        cualquier Contribución del Usuario que envíe o aporte, y que usted, no el
                        Titular, asume plena responsabilidad por dicho contenido, incluyendo su
                        legalidad, fiabilidad, precisión y adecuación. No somos responsables ante
                        terceros por el contenido o la precisión de ninguna Contribución del Usuario
                        publicada por usted o cualquier otro usuario del Sitio Web.</li>
                </ul> <br>
                <h2>Supervisión y Cumplimiento; Terminación</h2>
                <p>Tenemos el derecho de:</p>
                <ul>
                    <li>Eliminar o negarnos a publicar cualquier Contribución del Usuario por
                        cualquier motivo o sin motivo alguno, a nuestra sola discreción.</li>
                    <li>Tomar cualquier medida con respecto a cualquier Contribución del Usuario
                        que consideremos necesaria o apropiada a nuestra sola discreción,
                        incluyendo si creemos que dicha Contribución del Usuario infringe los
                        Términos de Uso, incluidos los Estándares de Contenido, infringe cualquier
                        derecho de propiedad intelectual u otro derecho de cualquier persona o
                        entidad, amenaza la seguridad personal de los usuarios del Sitio Web o del
                        público, o podría crear responsabilidad para el Titular.</li>
                    <li>Revelar su identidad u otra información sobre usted a cualquier tercero que
                        afirme que el material publicado por usted infringe sus derechos, incluidos
                        sus derechos de propiedad intelectual o su derecho a la privacidad.</li>
                    <li>Tomar las acciones legales apropiadas, incluyendo sin limitación, la
                        remisión a las autoridades legales, por cualquier uso ilegal o no autorizado
                        del Sitio Web. </li>
                    <li>Terminar o suspender su acceso a la totalidad o parte del Sitio Web por
                        cualquier motivo o sin motivo alguno, incluyendo sin limitación, cualquier
                        violación de estos Términos de Uso.</li>
                </ul>
                <p>Sin limitar lo anterior, tenemos el derecho de cooperar plenamente con las
                    autoridades de orden público o en cumplimiento de una orden judicial que nos
                    solicite o instruya divulgar la identidad u otra información de cualquier persona que
                    publique materiales en o a través del Sitio Web. USTED RENUNCIA Y LIBERA A
                    EL TITULAR Y A SUS AFILIADOS, LICENCIATARIOS Y PROVEEDORES DE
                    CUALQUIER RECLAMACIÓN QUE RESULTE DE CUALQUIER ACCIÓN
                    TOMADA POR EL TITULAR Y/O CUALQUIERA DE LAS PARTES
                    ANTERIORMENTE MENCIONADAS DURANTE, O COMO CONSECUENCIA DE,
                    INVESTIGACIONES LLEVADAS A CABO POR EL TITULAR, TALES PARTES O
                    LAS AUTORIDADES DE ORDEN PÚBLICO.</p>
                <p> Sin embargo, no podemos ni nos comprometemos a revisar el material antes de
                    que se publique en el Sitio Web y no podemos asegurar la pronta eliminación de
                    material objetable después de que haya sido publicado. En consecuencia, no
                    asumimos ninguna responsabilidad por cualquier acción u omisión respecto a las
                    transmisiones, comunicaciones o contenido proporcionado por cualquier usuario o
                    tercero. No tenemos responsabilidad alguna frente a ninguna persona por el
                    desempeño o incumplimiento de las actividades descritas en esta sección.</p> <br>
                <h2>Estándares de Contenido</h2>
                <p>Estos estándares de contenido se aplican a todas las Contribuciones de Usuarios
                    y al uso de los Servicios Interactivos. Las Contribuciones de Usuarios deben
                    cumplir en su totalidad con todas las leyes y regulaciones federales, estatales,
                    locales e internacionales aplicables. Sin limitar lo anterior, las Contribuciones de
                    Usuarios no deben:</p>
                <ul>
                    <li>Contener material difamatorio, obsceno, indecente, abusivo, ofensivo,
                        acosador, violento, odioso, incendiario o de otro modo objetable. </li>
                    <li>Promover material sexualmente explícito o pornográfico, violencia o
                        discriminación basada en raza, sexo, religión, nacionalidad, discapacidad,
                        orientación sexual o edad. </li>
                    <li>Infringir cualquier patente, marca registrada, secreto comercial, derechos de
                        autor, u otros derechos de propiedad intelectual o derechos de cualquier
                        otra persona.</li>
                    <li>Violar los derechos legales (incluidos los derechos de publicidad y
                        privacidad) de otros o contener cualquier material que pudiera dar lugar a
                        responsabilidad civil o penal bajo las leyes o regulaciones aplicables o que,
                        de otro modo, pudiera estar en conflicto con estos Términos de Uso y
                        nuestra Política de Privacidad [ENLACE A POLÍTICA DE PRIVACIDAD].</li>
                    <li>Ser probable que engañe a cualquier persona. </li>
                    <li>Promover cualquier actividad ilegal, o incitar, promover o ayudar a cualquier
                        acto ilegal.</li>
                    <li>Causar molestia, inconveniencia o ansiedad innecesaria, o ser probable
                        que moleste, avergüence, alarme o moleste a cualquier otra persona.</li>
                    <li>Suplantar a cualquier persona o tergiversar su identidad o afiliación con
                        cualquier persona u organización.</li>
                    <li>Involucrar actividades o ventas comerciales, tales como concursos, sorteos
                        y otras promociones de ventas, trueque o publicidad.</li>
                    <li>Dar la impresión de que provienen de nosotros o que están respaldados por
                        nosotros o cualquier otra persona o entidad, si este no es el caso.</li>
                </ul> <br>
                <h2>Infracción de Derechos de Autor</h2>
                <p>Si considera que alguna Contribución del Usuario infringe sus derechos de autor,
                    consulte nuestra Política de Derechos de Autor [ENLACE A POLÍTICA DE
                    DERECHOS DE AUTOR] para obtener instrucciones sobre cómo enviarnos una
                    notificación de infracción de derechos de autor. Es política del Titular terminar las
                    cuentas de usuarios reincidentes en infracciones.</p><br>
                <h2> Confianza en la Información Publicada</h2>
                <p> La información presentada en o a través del Sitio Web se pone a disposición
                    únicamente con fines de información general. No garantizamos la exactitud,
                    integridad o utilidad de esta información. Cualquier confianza que deposite en
                    dicha información es estrictamente bajo su propio riesgo. Renunciamos a toda
                    responsabilidad que surja de cualquier confianza depositada en tales materiales
                    por usted o cualquier otro visitante del Sitio Web, o por cualquier persona que
                    pueda ser informada sobre su contenido.</p>
                <p>Este Sitio Web incluye contenido proporcionado por terceros, incluidos materiales
                    proporcionados por otros usuarios, blogueros, y licenciatarios, sindicadores,
                    agregadores y/o servicios de reportes de terceros. Todas las declaraciones y/o
                    opiniones expresadas en estos materiales, y todos los artículos y respuestas a
                    preguntas y otros contenidos, además del contenido proporcionado por el Titular,
                    son únicamente las opiniones y la responsabilidad de la persona o entidad que
                    proporciona dichos materiales. Estos materiales no reflejan necesariamente la
                    opinión del Titular. No somos responsables, ni frente a usted ni a ningún tercero,
                    por el contenido o la exactitud de cualquier material proporcionado por terceros.</p> <br>
                <h2>Cambios en el Sitio Web</h2>
                <p>Podemos actualizar el contenido de este Sitio Web de vez en cuando, pero su
                    contenido no está necesariamente completo ni actualizado. Cualquiera de los
                    materiales en el Sitio Web puede estar desactualizado en cualquier momento, y no
                    estamos obligados a actualizar dicho material.</p> <br>
                <h2> Información sobre Usted y Sus Visitas al Sitio Web</h2>
                <p>Toda la información que recopilamos en este Sitio Web está sujeta a nuestra
                    Política de Privacidad [ENLACE A POLÍTICA DE PRIVACIDAD]. Al utilizar el Sitio
                    Web, usted consiente todas las acciones que tomemos con respecto a su
                    información en cumplimiento con la Política de Privacidad.</p><br>
                <h2> Vinculación al Sitio Web y Funciones de Redes Sociales</h2>
                <p> Puede enlazar a nuestra página de inicio, siempre que lo haga de manera justa y
                    legal y no dañe nuestra reputación ni se aproveche de ella. No obstante, no debe
                    establecer un enlace de manera que sugiera cualquier forma de asociación,
                    aprobación o respaldo de nuestra parte sin nuestro consentimiento expreso por
                    escrito.</p>
                <p>Este Sitio Web puede proporcionar ciertas funciones de redes sociales que le
                    permiten:</p>
                <ul>
                    <li>Enlazar desde su propio sitio web o de terceros a contenido específico de
                        este Sitio Web.</li>
                    <li>Enviar correos electrónicos u otras comunicaciones con contenido
                        específico, o enlaces a contenido específico, de este Sitio Web.</li>
                    <li>Hacer que se muestren o parezcan mostrarse partes limitadas del
                        contenido de este Sitio Web en su propio sitio web o en sitios de terceros.</li>
                    <p></p>
                </ul>
                <p>Puede usar estas funciones únicamente tal como se las proporcionamos y
                    exclusivamente en relación con el contenido con el que se muestran, y de acuerdo
                    con cualquier término o condición adicional que proporcionemos con respecto a
                    dichas funciones. Sujeto a lo anterior, usted no debe:</p>
                <ul>
                    <li>Establecer un enlace desde cualquier sitio web que no sea de su propiedad.</li>
                    <li>Hacer que el Sitio Web o partes de este se muestren o parezcan mostrarse
                        en cualquier otro sitio, por ejemplo, mediante marcos, enlaces profundos o
                        enlaces integrados.</li>
                    <li>Enlazar a ninguna parte del Sitio Web que no sea la página de inicio. </li>
                    <li>Tomar cualquier otra acción con respecto a los materiales de este Sitio Web
                        que sea inconsistente con cualquier otra disposición de estos Términos de
                        Uso.</li>
                </ul>
                <p>El sitio web desde el cual está vinculando o en el cual hace accesible cierto
                    contenido debe cumplir en todos los aspectos con los Estándares de Contenido
                    establecidos en estos Términos de Uso.</p>
                <p>Usted acepta cooperar con nosotros para detener inmediatamente cualquier
                    encuadre o enlace no autorizado. Nos reservamos el derecho de retirar el permiso
                    de enlace sin previo aviso.</p>
                <p>Podemos desactivar todas o cualquiera de las funciones de redes sociales y
                    enlaces en cualquier momento, sin previo aviso, a nuestra entera discreción.</p> <br>
                <h2>Enlaces desde el Sitio Web</h2>
                <p>Si el Sitio Web contiene enlaces a otros sitios y recursos proporcionados por
                    terceros, estos enlaces se proporcionan únicamente para su conveniencia. Esto
                    incluye enlaces incluidos en anuncios, incluidos anuncios en banners y enlaces
                    patrocinados. No tenemos control sobre el contenido de esos sitios o recursos y
                    no aceptamos ninguna responsabilidad por ellos ni por cualquier pérdida o daño
                    que pueda surgir de su uso. Si decide acceder a cualquiera de los sitios web de
                    terceros enlazados a este Sitio Web, lo hace completamente bajo su propio riesgo
                    y sujeto a los términos y condiciones de uso de dichos sitios.</p> <br>
                <h2>Restricciones Geográficas</h2>
                <p> El propietario del Sitio Web tiene su sede en Ciudad de México, México.
                    Proporcionamos este Sitio Web para uso exclusivo de personas ubicadas en
                    México. No hacemos afirmaciones de que el Sitio Web o cualquiera de sus
                    contenidos sea accesible o adecuado fuera de México. El acceso al Sitio Web
                    puede no ser legal para ciertas personas o en ciertos países. Si accede al Sitio
                    Web desde fuera de México, lo hace bajo su propia iniciativa y es responsable de
                    cumplir con las leyes locales.</p> <br>
                <h2>Renuncia de Garantías</h2>
                <p> Comprende que no podemos y no garantizamos ni aseguramos que los archivos
                    disponibles para descargar desde internet o el Sitio Web estén libres de virus u
                    otros códigos destructivos. Usted es responsable de implementar procedimientos y
                    puntos de verificación suficientes para satisfacer sus requisitos particulares de
                    protección contra virus y precisión en la entrada y salida de datos, y de mantener
                    un medio externo a nuestro sitio para cualquier reconstrucción de datos perdidos.
                    EN LA MEDIDA COMPLETA QUE PERMITA LA LEY, NO SEREMOS
                    RESPONSABLES DE NINGUNA PÉRDIDA O DAÑO CAUSADO POR UN
                    ATAQUE DE DENEGACIÓN DE SERVICIO DISTRIBUIDO, VIRUS U OTRO
                    MATERIAL TECNOLÓGICAMENTE DAÑINO QUE PUEDA INFECTAR SU
                    EQUIPO INFORMÁTICO, PROGRAMAS DE COMPUTADORA, DATOS U OTRO
                    MATERIAL PROPIETARIO DEBIDO A SU USO DEL SITIO WEB O CUALQUIER
                    SERVICIO O ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB O SU
                    DESCARGA DE CUALQUIER MATERIAL PUBLICADO EN EL MISMO, O EN
                    CUALQUIER SITIO WEB ENLAZADO A ÉL.</p>
                <p> SU USO DEL SITIO WEB, SU CONTENIDO Y CUALQUIER SERVICIO O
                    ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB ES BAJO SU PROPIO
                    RIESGO. EL SITIO WEB, SU CONTENIDO Y CUALQUIER SERVICIO O
                    ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB SE PROPORCIONAN "TAL
                    COMO ESTÁN" Y "SEGÚN DISPONIBILIDAD", SIN NINGUNA GARANTÍA DE
                    NINGÚN TIPO, YA SEA EXPRESA O IMPLÍCITA. NI EL TITULAR NI NINGUNA
                    PERSONA ASOCIADA CON EL TITULAR HACEN NINGUNA GARANTÍA O
                    DECLARACIÓN CON RESPECTO A LA INTEGRIDAD, SEGURIDAD,
                    FIABILIDAD, CALIDAD, PRECISIÓN O DISPONIBILIDAD DEL SITIO WEB. SIN
                    LIMITAR LO ANTERIOR, NI EL TITULAR NI NADIE ASOCIADO CON EL
                    TITULAR REPRESENTA O GARANTIZA QUE EL SITIO WEB, SU CONTENIDO O
                    CUALQUIER SERVICIO O ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB
                    SERÁ PRECISO, FIABLE, LIBRE DE ERRORES O ININTERRUMPIDO, QUE
                    LOS DEFECTOS SERÁN CORREGIDOS, QUE NUESTRO SITIO O EL
                    SERVIDOR QUE LO HACE DISPONIBLE ESTÉ LIBRE DE VIRUS U OTROS
                    COMPONENTES DAÑINOS, O QUE EL SITIO WEB O CUALQUIER SERVICIO O
                    ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB CUMPLIRÁ CON SUS
                    NECESIDADES O EXPECTATIVAS.</p>
                <p> HASTA DONDE LA LEY LO PERMITA, EL TITULAR RENUNCIA A TODAS LAS
                    GARANTÍAS DE CUALQUIER TIPO, YA SEAN EXPRESAS O IMPLÍCITAS,
                    LEGALES O DE OTRO TIPO, INCLUYENDO PERO NO LIMITADO A
                    CUALQUIER GARANTÍA DE COMERCIABILIDAD, NO INFRACCIÓN Y
                    ADECUACIÓN PARA UN PROPÓSITO PARTICULAR. LO ANTERIOR NO
                    AFECTA NINGUNA GARANTÍA QUE NO PUEDA SER EXCLUIDA O LIMITADA
                    BAJO LA LEGISLACIÓN APLICABLE.</p> <br>
                <h2>Limitación de Responsabilidad</h2>
                <p>HASTA DONDE LA LEY LO PERMITA, EN NINGÚN CASO EL TITULAR, SUS
                    AFILIADAS, O SUS LICENCIANTES, PROVEEDORES DE SERVICIOS,
                    EMPLEADOS, AGENTES, FUNCIONARIOS O DIRECTORES SERÁN
                    RESPONSABLES POR DAÑOS DE CUALQUIER TIPO, BAJO CUALQUIER
                    TEORÍA LEGAL, QUE SURJAN O ESTÉN RELACIONADOS CON SU USO O
                    INCAPACIDAD PARA USAR EL SITIO WEB, CUALQUIER SITIO WEB
                    VINCULADO, CUALQUIER CONTENIDO EN EL SITIO WEB O TALES OTROS
                    SITIOS WEB, INCLUYENDO CUALQUIER DAÑO DIRECTO, INDIRECTO,
                    ESPECIAL, INCIDENTAL, CONSECUENTE O PUNITIVO, INCLUYENDO PERO
                    NO LIMITADO A, LESIONES PERSONALES, DOLOR Y SUFRIMIENTO,
                    ANGUSTIA EMOCIONAL, PÉRDIDA DE INGRESOS, PÉRDIDA DE GANANCIAS,
                    PÉRDIDA DE NEGOCIO O AHORROS ANTICIPADOS, PÉRDIDA DE USO,
                    PÉRDIDA DE BUENA VOLUNTAD, PÉRDIDA DE DATOS, Y YA SEA CAUSADO
                    POR AGRAVIO (INCLUYENDO NEGLIGENCIA), INCUMPLIMIENTO DE
                    CONTRATO U OTRO, AUNQUE SEA PREVISIBLE.</p>
                <p> LO ANTERIOR NO AFECTA NINGUNA RESPONSABILIDAD QUE NO PUEDA
                    SER EXCLUIDA O LIMITADA BAJO LA LEGISLACIÓN APLICABLE.</p> <br>
                <h2>Indemnización</h2>
                <p>Usted acepta defender, indemnizar y eximir de responsabilidad a el Titular, sus
                    afiliadas, licenciantes y proveedores de servicios, y a sus respectivos funcionarios,
                    directores, empleados, contratistas, agentes, licenciantes, proveedores, sucesores
                    y cesionarios de y contra cualquier reclamo, responsabilidad, daño, sentencia,
                    compensación, pérdida, costo, gasto o tarifa (incluidos los honorarios razonables
                    de abogados) que surjan de o se relacionen con su violación de estos Términos de
                    Uso o su uso del Sitio Web, incluidos, pero no limitados a, sus Contribuciones de
                    Usuario, cualquier uso del contenido, servicios y productos del Sitio Web que no
                    esté expresamente autorizado en estos Términos de Uso, o su uso de cualquier
                    información obtenida del Sitio Web.</p> <br>
                <h2>Ley Aplicable y Jurisdicción</h2>
                <p> Todos los asuntos relacionados con el Sitio Web y estos Términos de Uso, y
                    cualquier disputa o reclamación derivada de o relacionada con los mismos (en
                    cada caso, incluidas disputas o reclamaciones no contractuales), se regirán e
                    interpretarán de acuerdo con las leyes aplicables de México, sin dar efecto a
                    ninguna disposición o norma de elección o conflicto de leyes.</p>
                <p> Cualquier demanda, acción o procedimiento legal derivado de o relacionado con
                    estos Términos de Uso o el Sitio Web se presentará exclusivamente en los
                    tribunales federales de México o en los tribunales de la Ciudad de México, en cada
                    caso ubicados en la Ciudad de México, México. Usted renuncia a cualquier
                    objeción que pueda tener respecto de la jurisdicción de dichos tribunales sobre
                    usted y a la competencia territorial de dichos tribunales.</p> <br>
                <h2>Arbitraje</h2>
                <p> A discreción exclusiva del Titular, puede requerirse que usted someta cualquier
                    disputa derivada de estos Términos de Uso o del uso del Sitio Web, incluidas
                    disputas relacionadas con su interpretación, violación, invalidez, incumplimiento o
                    terminación, a un arbitraje final y vinculante bajo las Reglas de Arbitraje de la
                    Asociación Americana de Arbitraje, aplicando la legislación aplicable en México.</p> <br>
                <h2>Limitación de Tiempo para Presentar Reclamaciones</h2>
                <p>CUALQUIER ACCIÓN O RECLAMACIÓN QUE USTED PUEDA TENER
                    DERIVADA DE O RELACIONADA CON ESTOS TÉRMINOS DE USO O EL SITIO
                    WEB DEBE INICIARSE DENTRO DE UN (1) AÑO DESPUÉS DE QUE SURJA LA
                    CAUSA DE LA ACCIÓN; DE LO CONTRARIO, DICHA ACCIÓN O
                    RECLAMACIÓN QUEDARÁ PERMANENTEMENTE PROHIBIDA.</p> <br>
                <h2>Renuncia y Divisibilidad</h2>
                <p> Ninguna renuncia por parte del Titular a cualquier término o condición establecido
                    en estos Términos de Uso se considerará una renuncia adicional o continua a
                    dicho término o condición o una renuncia a cualquier otro término o condición, y
                    cualquier falta del Titular para hacer valer un derecho o disposición bajo estos
                    Términos de Uso no constituirá una renuncia a dicho derecho o disposición.</p>
                <p> Si alguna disposición de estos Términos de Uso es declarada inválida, ilegal o
                    inaplicable por un tribunal u otro tribunal competente por cualquier motivo, dicha
                    disposición se eliminará o se limitará en la medida mínima necesaria para que las
                    disposiciones restantes de los Términos de Uso continúen en pleno vigor y efecto.</p> <br>
                <h2>Acuerdo Completo</h2>
                <p> Los Términos de Uso, nuestra Política de Privacidad y nuestro Estándar de
                    contenido constituyen el acuerdo completo y total entre usted y Sergio Brondo
                    Mayorga con respecto al Sitio Web y reemplazan todos los entendimientos,
                    acuerdos, representaciones y garantías previos y contemporáneos, tanto escritos
                    como orales, con respecto al Sitio Web.</p> <br>
                <h2>Sus Comentarios y Preocupaciones</h2>
                <p> Este sitio web es operado por Parafarmacia SA de CV, Providencia No. 1507, Col
                    Tlacoquemecatl Del Valle, Alcaldía Benito Juárez, CP 03100, Ciudad de México,
                    México.</p>
                <p>
                    Todas las notificaciones de reclamos por infracción de derechos de autor deben
                    enviarse al agente de derechos de autor designado en nuestra Política de
                    Derechos de Autor de la manera y por los medios establecidos en la misma.</p>
                <p> Todos los demás comentarios, solicitudes de soporte técnico y otras
                    comunicaciones relacionadas con el Sitio Web deben dirigirse a:
                    hola@blogui.com.</p>
            </div>
            
            <div id="contenido-edc" class="terminos-content" style="display: none;">
                <h2>Estándares de Contenido de Blogui.com</h2>
                <p>
                    En Blogui creemos en la expresión auténtica, diversa y transformadora. Esta plataforma existe para que voces de todos los rincones puedan compartir ideas, experiencias y visiones del mundo. Pero para que ese intercambio florezca de forma sana, todos debemos comprometernos con algunas reglas básicas de respeto y convivencia.
                </p>
                <p>
                    A continuación, te presentamos las pautas que orientan lo que se puede y no se puede publicar en Blogui:
                </p>
                <h2>1. Violencia, odio y amenazas</h2>
                <ul>
                    <li>Publicar contenidos que amenacen o inciten, directa o indirectamente, a la
                        violencia. </li>
                    <li>Promover el odio, acoso o violencia hacia personas o grupos por su raza, etnia,
                        nacionalidad, religión, discapacidad, enfermedad, edad, género, identidad o
                        expresión de género, orientación sexual u otras condiciones personales. </li>
                    <li>Glorificar o trivializar el sufrimiento, la violencia o la muerte. </li>
                    <li>Usar lenguaje o imágenes que deshumanicen, degraden o refuercen
                        estereotipos dañinos. </li>
                </ul> <br>
                <h2>2. Acoso y trato ofensivo </h2>
                <ul>
                    <li>Intimidar, amenazar, burlarse o avergonzar a otras personas. </li>
                    <li>Publicar repetidamente contra una persona o grupo con ánimo de hostigar. </li>
                    <li>Usar lenguaje despectivo, discriminatorio u obsceno con fines de ataque. </li>
                    <li>Utilizar funcionalidades de la plataforma (comentarios, menciones, mensajes)
                        para molestar, acosar o invadir. </li>
                </ul> <br>
                <h2>3. Privacidad y datos personales</h2>
                <ul>
                    <li>Compartir comunicaciones privadas sin el consentimiento de todas las partes. </li>
                    <li>Publicar datos personales o sensibles (como teléfonos, direcciones, correos,
                        etc.) sin autorización. </li>
                    <li>Publicar imágenes íntimas sin consentimiento expreso. </li>
                    <li>Participar en doxing o divulgación maliciosa de información personal. </li>
                </ul> <br>
                <h2>4. Contenido restringido</h2>
                <ul>
                    <li>Promuevan juegos de azar, servicios sexuales, piratería informática,
                        pseudociencia peligrosa o desinformación sanitaria. </li>
                    <li>Faciliten violaciones a derechos de autor o propiedad intelectual.</li>
                    <li>Promuevan la discriminación, la intolerancia o la exclusión. </li>
                </ul> <br>
                <h2>5. Contenido gráfico y sensible</h2>
                <ul>
                    <li>Imágenes o videos sexualmente explícitos o extremadamente violentos.</li>
                    <li>Contenido gratuito o sensacionalista que busque impactar sin contexto o
                        justificación.</li>
                    <li>Contenido relacionado con la explotación de menores, incluso si es ficticio. </li>
                    <li>La escritura erótica y artística está permitida siempre que se mantenga en un
                        marco respetuoso.</li>
                </ul> <br>
                <h2>6. Autolesión y bienestar</h2>
                <ul>
                    <li>Glorifiquen, promuevan o fomenten la autolesión, trastornos alimenticios o el
                        suicidio. </li>
                    <li>Den consejos dañinos o desinformados sobre salud mental. </li>
                    <li>Si detectas a alguien en riesgo, repórtalo. Estamos aquí para cuidar. </li>
                </ul> <br>
                <h2>7. Contenido duplicado o spam</h2>
                <ul>
                    <li>Publicar el mismo contenido múltiples veces o con ligeras variaciones.</li>
                    <li>Copiar contenido de otras fuentes solo para monetizarlo. </li>
                    <li>Utilizar la plataforma para enlazar fuera de Blogui sin contexto o con ánimo de
                        desviar tráfico.</li>
                </ul> <br>
                <h2>8. Propiedad intelectual</h2>
                <ul>
                    <li>No publiques contenido que no sea tuyo sin permiso.</li>
                    <li>Si haces uso de contenido ajeno (texto, imágenes, citas), cita adecuadamente
                        y con respeto.</li>
                    <li>Si tu contenido fue eliminado por infracción, no tienes derecho automático a su
                        restauración.</li>
                </ul> <br>
                <h2>9. Conductas engañosas</h2>
                <ul>
                    <li>Hacerse pasar por otra persona u organización.</li>
                    <li>Publicar enlaces o contenido con malware, phishing o publicidad encubierta.</li>
                    <li>Omitir el aviso cuando hayas recibido algo a cambio por hablar de un producto
                        o servicio.</li>
                </ul> <br>
                <h2>10. Publicidad y promociones</h2>
                <ul>
                    <li>No está permitida la publicidad de terceros o patrocinadores.</li>
                </ul> <br>
                <h2>11. Recolección de datos personales</h2>
                <ul>
                    <li>Hacerlo a través de formularios externos y dejar claro que el lector está saliendo
                        de Blogui.</li>
                    <li>Explicar qué uso darás a esa información.</li>
                    <li>No recolectar datos directamente desde el contenido en Blogui (por ejemplo,
                        en un formulario embebido).</li>
                </ul> <br>
                <h2>12. Automatización y manipulación</h2>
                <ul>
                    <li>Usar bots, scripts u otros métodos automáticos para generar tráfico,
                        interacciones o contenido.</li>
                    <li>Comprar o vender cuentas, seguidores o interacciones.</li>
                    <li>Inflar artificialmente el alcance de publicaciones o perfiles.</li>
                </ul> <br>
                <h2>13. Otras prácticas prohibidas</h2>
                <ul>
                    <li>Acceder o manipular zonas no públicas de Blogui.</li>
                    <li>Utilizar métodos para alterar visualmente el contenido (como inyectar
                        anuncios).</li>
                    <li>Saltarse estas normas mediante dominios personalizados.</li>
                </ul> <br>
                <p>¿Tienes dudas o algo que reportar? Escríbenos a hola@blogui.com</p>
            </div>
        </div>
        <div class="modal-terminos-footer">
            <button type="button" onclick="aceptarTerminosGlobal()" class="btn-aceptar-terminos">Aceptar Términos y Condiciones</button>
            <button type="button" onclick="cerrarSesion()" class="btn-cancelar-terminos">Cerrar Sesión</button>
        </div>
    </div>
</div>

<!-- Modal Perfil Demográfico Incompleto -->
<div id="modalPerfilIncompleto" class="modal-perfil-demografico">
    <div class="modal-perfil-overlay" onclick="cerrarModalPerfil()"></div>
    <div class="modal-perfil-contenedor">
        <button class="modal-perfil-cerrar" onclick="cerrarModalPerfil()">&times;</button>
        <h2 class="modal-perfil-titulo">Completa tu perfil</h2>
        <p class="modal-perfil-descripcion">
            Para brindarte una mejor experiencia, necesitamos que completes algunos datos de tu perfil.
        </p>
        <ul id="lista-campos-faltantes">
        </ul>
        <div class="modal-perfil-botones">
            <button class="modal-perfil-btn modal-perfil-btn-secundario" onclick="cerrarModalPerfil()">
                Después
            </button>
            <button class="modal-perfil-btn modal-perfil-btn-primario" onclick="irACompletarPerfil()">
                Completar ahora
            </button>
        </div>
    </div>
</div>

<script src="modules/iconos.js"></script>
<script>
// ========== CONTROL DEL MODAL PERFIL DEMOGRÁFICO ==========

// Funciones auxiliares (GLOBALES)
function getModalKey() {
    if (typeof appNav !== 'undefined' && appNav.bloguiUser && appNav.bloguiUser.ID) {
        return `modal_perfil_mostrado_${appNav.bloguiUser.ID}`;
    }
    return null;
}

function yaSeMovioModal() {
    const key = getModalKey();
    if (!key) return false;
    
    const currentLoginId = localStorage.getItem('BLOGUI_CURRENT_LOGIN_ID');
    const modalShownForLogin = localStorage.getItem(key);
    
    if (modalShownForLogin && modalShownForLogin !== currentLoginId) {
        localStorage.removeItem(key);
        return false;
    }
    
    return modalShownForLogin === currentLoginId;
}

function marcarModalMostrado() {
    const key = getModalKey();
    const currentLoginId = localStorage.getItem('BLOGUI_CURRENT_LOGIN_ID');
    
    if (key && currentLoginId) {
        localStorage.setItem(key, currentLoginId);
        console.log('Modal marcado - Usuario:', key.split('_').pop(), 'Login:', currentLoginId);
    } else {
        console.warn('No se pudo marcar modal - key:', key, 'loginId:', currentLoginId);
    }
}

// Lógica de verificación (se ejecuta automáticamente)
(function() {
    // Esperar a que el usuario esté cargado en appNav
    function verificarYMostrarModal() {
        if (typeof appNav === 'undefined' || !appNav.bloguiUser || !appNav.bloguiUser.ID) {
            setTimeout(verificarYMostrarModal, 500);
            return;
        }
                
        // verificar si ya se mostro
        if (yaSeMovioModal()) {
            return;
        }
        
        const userId = appNav.bloguiUser.ID;
        
        verificarPerfilDemografico(userId);
    }
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', verificarYMostrarModal);
    } else {
        setTimeout(verificarYMostrarModal, 1000);
    }
})();

async function verificarPerfilDemografico(userId) {
    try {
        const apiUrl = global_apiserver + `/public/blogui/verificar-perfil/?user_id=${userId}`;
        
        const response = await axios.get(apiUrl);
        
        if (response.data.response === 'success' && response.data.data.mostrar_modal) {
            const listaDeCampos = response.data.data.campos_faltantes || [];
            setTimeout(() => {
                const modalTerminos = document.getElementById('modal-terminos-global');
                if (modalTerminos && modalTerminos.style.display !== 'flex') {
                    mostrarModalPerfil(listaDeCampos);
                } else {
                    const observer = new MutationObserver(() => {
                        if (modalTerminos.style.display !== 'flex') {
                            observer.disconnect();
                            mostrarModalPerfil(listaDeCampos);
                        }
                    });
                    observer.observe(modalTerminos, { attributes: true, attributeFilter: ['style'] });
                }
            }, 1500);
        } else {
        }
    } catch (error) {
        console.error('Error al verificar perfil demografico:', error);
    }
}

function mostrarModalPerfil(campos) {
    const modal = document.getElementById('modalPerfilIncompleto');
    const contenedorLista = document.getElementById('lista-campos-faltantes');
    const nombresAmigables = {
        'SEXO': 'Sexo',
        'FECHA_NACIMIENTO': 'Fecha de nacimiento',
        'TELEFONO': 'Teléfono'
    };
    if (modal) {
        if (campos && campos.length > 0 && contenedorLista) {
            contenedorLista.innerHTML = campos.map(c =>{ const nombreLimpio = nombresAmigables[c] || c.replace(/_/g, ' ').toLowerCase();
                return `<li>${nombreLimpio}</li>`;
            }).join('');
        }
        modal.style.display = 'flex';
        const contenedor = modal.querySelector('.modal-perfil-contenedor');
        if (contenedor) {
            contenedor.style.animation = 'fadeInScale 0.3s ease';
        }
        
        // Marcar que ya se mostró para este login
        marcarModalMostrado();
    }
}

function cerrarModalPerfil() {
    const modal = document.getElementById('modalPerfilIncompleto');
    if (modal) {
        const contenedor = modal.querySelector('.modal-perfil-contenedor');
        if (contenedor) {
            contenedor.style.animation = 'fadeOutScale 0.3s ease';
        }
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }
}

function irACompletarPerfil() {
    const contenedorLista = document.getElementById('lista-campos-faltantes');
    let highlight = '';

    if (contenedorLista) {
        const items = Array.from(contenedorLista.querySelectorAll('li'))
                           .map(li => li.innerText.trim());
        highlight = items.join(',').toLowerCase()
                         .normalize("NFD").replace(/[\u0300-\u036f]/g, ""); 
    }
    window.location.href = `./confi-perfil?fromModal=true&highlight=${highlight}`;
}
</script>