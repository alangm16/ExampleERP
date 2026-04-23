<style>
    .main-articulos { 
        padding: 20px; 
        position: static; 
        height: auto;
        display: flex;
        flex-direction: column;
        overflow: visible;
    }
    .titulo-inicio {
         display: flex;
         align-items: center; 
         gap: 6px; 
         padding-left: 20px; 
         margin-top: 20px; 
        }
    .titulo-inicio svg {
        width: 33px;
        height: 33px;
        margin: 0;
        padding: 0;
        display: block;
        transform: translateY(11px);
    }
    .titulo-inicio h1 {
         margin: 0; 
         padding: 0; 
        }
    .perfil-separador { 
        width: 100%; height: 1px; 
        background: #D6D5D5; 
        margin-top: 10px; 
    }
    .bloq-container { 
        display: flex; 
        width: 100%; 
        height: 100%;
        flex: 1;
    }
    .bloq-card { 
        width: 100%; 
        background: var(--primary-bg); 
        border-radius: 15px; 
        padding: 24px; 
        border: 1px solid rgba(0,0,0,.1);
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .bloq-header { 
        display: flex; 
        align-items: center; 
        margin-bottom: 24px; 
        flex-shrink: 0;
    }
    .bloq-header h3 { margin: 0; font-size: 20px; font-weight: 600; }
    .gestion-usuarios {
        flex-shrink: 0;
        margin-bottom: 20px;
    }
    .bloq-search {
        display: flex;
        flex-direction: column;
        gap: 15px;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: background 0.3s, box-shadow 0.3s;
        max-width: 800px;
        margin: 2rem auto;
        margin-bottom: 2rem;
        margin-top: 2rem;
        background: #fff;
    }

    .dark .bloq-search {
        background: #1f1f1f;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }

    .dark .modal-card {
        background: #1f1f1f;
        color: #f0f0f0;
    }

    /* Scroll interno para textarea u otros elementos grandes */
    .modal-card .bloq-input,
    .modal-card textarea {
        width: 100%;
        margin-top: 10px;
    }
    /* Overlay modal */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.35);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 3;
        padding: 20px;
    }

    /* Modal card */
    .modal-card {
        background: #fff;
        border-radius: 16px;
        max-width: 600px;
        width: 100%;
        padding: 25px 30px;
        box-shadow: 0 12px 28px rgba(0,0,0,0.25);
        transition: background 0.3s, color 0.3s;
    }

    .dark .modal-card {
    background: #1e1e1e;
    color: #f0f0f0;
    }

    /* Header */
    .modal-card .bloq-header h3 {
    font-size: 1.6rem;
    margin-bottom: 15px;
    color: inherit;
    }

    /* Inputs y textarea */
    .modal-card .bloq-input {
        width: 100%;
        padding: 12px 15px;
        margin-top: 10px;
        margin-bottom: 10px;
        border-radius: 12px;
        border: 1px solid #ccc;
        font-size: 15px;
        background: #f9f9f9;
        color: #333;
        transition: all 0.3s;
    }

    .dark .modal-card .bloq-input {
        background: #2a2a2a;
        border: 1px solid #555;
        color: #f0f0f0;
    }

    .modal-card .bloq-input:focus,
    .modal-card textarea:focus {
        outline: none;
        border-color: rgb(241, 146, 141);
        box-shadow: 0 0 0 3px rgba(70, 42, 41, 1);
    }

    /* Textarea */
    .modal-card textarea {
        resize: vertical;
        min-height: 120px;
    }

    /* Botón de archivo */
    .modal-card input[type="file"] {
        display: inline-block;
        padding: 10px 15px;
        margin-top: 10px;
        border-radius: 12px;
        cursor: pointer;
        font-size: 14px;
        border: 1px solid #ccc;
        background: #f0f0f0;
        transition: all 0.3s;
    }

    .dark .modal-card input[type="file"] {
        background: #2b2b2b;
        border: 1px solid #555;
        color: #f0f0f0;
    }

    .modal-card input[type="file"]:hover {
        background: rgba(248, 207, 208, 1);
    }

    .dark .modal-card input[type="file"]:hover {
        background: rgba(230, 120, 122, 0.3);
    }

    /* Botones */
    .modal-card .btn-bloquear {
        padding: 12px 20px;
        font-size: 15px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        border-radius: 12px;
        background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
        color: #fff;
        transition: all 0.3s;
    }

    .modal-card .btn-bloquear:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(78, 38, 39, 1);
        background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    }

    .dark .modal-card .btn-bloquear {
        background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    }

    .dark .modal-card .btn-bloquear:hover {
        background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    }

    /* Botón cancelar */
    .modal-card .btn {
        padding: 12px 20px;
        font-size: 15px;
        border-radius: 12px;
        border: 1px solid #ccc;
        background: #fff;
        cursor: pointer;
        transition: all 0.3s;
        margin-right: 10px;
    }

    .modal-card .btn:hover {
        background: #f0f0f0;
    }

    .dark .modal-card .btn {
        background: #2b2b2b;
        border: 1px solid #555;
        color: #f0f0f0;
    }

    .dark .modal-card .btn:hover {
        background: #3c3c3c;
    }


    .search-wrapper select {
        width: 100%;
        padding: 12px 16px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 16px;
        background: #f9f9f9;
        color: #333;
        transition: all 0.3s;
        appearance: none; /* quitar flecha default */
    }

    .dark .search-wrapper select {
        background: #2b2b2b;
        border: 1px solid #444;
        color: #f0f0f0;
    }

    .search-wrapper select:focus {
        outline: none;
        border-color: rgb(230, 120, 122);
        box-shadow: 0 0 0 3px rgba(56, 29, 30, 1);
    }

    .bloq-actions {
        display: flex;
        justify-content: space-between; /* uno a la izquierda, otro a la derecha */
        gap: 10px; /* espacio entre botones */
        margin-top: 10px;
    }

    .bloq-actions .btn,
    .bloq-actions .btn-bloquear {
        flex: 1; /* mismo ancho */
        text-align: center;
    }

    /* Si quieres que tengan un mínimo y máximo ancho */
    .bloq-actions .btn,
    .bloq-actions .btn-bloquear {
        min-width: 120px;
        max-width: 200px;
    }


    .btn-bloquear {
        padding: 12px 20px;
        font-size: 16px;
        max-width: min-content;
        margin-left: auto;
        font-weight: 600;
        border: none;
        cursor: pointer;
        border-radius: 8px;
        background: linear-gradient(90deg,  rgb(241, 146, 141), rgb(230, 120, 122));
        color: #fff;
        transition: all 0.3s;
    }

    .btn-bloquear:hover {
        background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(83, 42, 43, 1);
    }

    .dark .btn-bloquear {
    background: linear-gradient(90deg,  rgb(241, 146, 141), rgb(230, 120, 122));
    color: #fff;
    }

    .dark .btn-bloquear:hover {
    background: linear-gradient(90deg,  rgb(241, 146, 141), rgb(230, 120, 122));
    }
    /* Ocultar el input real */
    .file-wrapper input[type="file"] {
    display: none;
    }

    /* Botón personalizado */
    .btn-file {
    display: inline-block;
    padding: 10px 18px;
    background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    color: #fff;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    font-size: 12px;
    transition: all 0.3s;
    text-align: center;
    }

    .btn-file:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(83, 42, 43, 1);
    background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    }

    .dark .btn-file {
    background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    }

    .dark .btn-file:hover {
    background: linear-gradient(90deg, rgb(241, 146, 141), rgb(230, 120, 122));
    }

    /* Mostrar nombre del archivo seleccionado */
    .file-name {
    margin-left: 10px;
    font-style: italic;
    color: #555;
    }

    .dark .file-name {
    color: #ccc;
    }

    .bloq-table-container {
        flex: 1;
        margin-top: 20px;
        overflow: visible;
        background: var(--secondary-bg);
        border-radius: 15px;
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: 100%;
    }
    .bloq-table { 
        width: 100%; 
        max-width: 100%;
        border-collapse: collapse;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow-x: visible;
    }
    .bloq-table thead {
        flex-shrink: 0;
        background: rgba(0,0,0,.05);
        position: sticky;
        top: 0;
    }
    .bloq-table thead tr {
        display: flex;
        width: 100%;
    }
    .bloq-table tbody {
        flex: 1;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }
    .bloq-table tbody tr {
        display: flex;
        width: 100%;
        min-height: 60px;
    }
    .bloq-table th:nth-child(1),
    .bloq-table td:nth-child(1) {
        flex: 0 0 35%;
        width: 35%;
    }
    .bloq-table th:nth-child(2),
    .bloq-table td:nth-child(2) {
        flex: 0 0 25%;
        width: 25%;
    }
    .bloq-table th:nth-child(3),
    .bloq-table td:nth-child(3) {
        flex: 0 0 25%;
        width: 25%;
    }
    .bloq-table th:nth-child(4),
    .bloq-table td:nth-child(4) {
        flex: 0 0 15%;
        width: 15%;
    }
    .bloq-table tbody::-webkit-scrollbar {
        width: 6px;
    }
    .bloq-table tbody::-webkit-scrollbar-track {
        background: rgba(0,0,0,.1);
        border-radius: 3px;
    }
    .bloq-table tbody::-webkit-scrollbar-thumb {
        background: #F1928D;
        border-radius: 3px;
    }
    .bloq-table tbody::-webkit-scrollbar-thumb:hover {
        background: #e67e7a;
    }
    .bloq-table th {
        position: sticky;
        top: 0;
        background: rgba(0,0,0,.05);
        z-index: 10;
    }
    .swal2-toast {
        width: auto !important;
    }
    .swal2-icon.swal2-warning {
        border-color: #F1928D !important;
        color: #F1928D !important;
    }
    .swal2-html-container p{
        color: #595959 !important;
    }
    .swal2-html-container strong{
        color: #F1928D !important;
    }
    .swal2-popup.swal2-toast * {
        color: #ffffff !important;
    }
    
    @media (max-width: 768px) {
        .main-articulos {
            height: calc(100vh - 60px);
            padding: 10px;
        }
        .bloq-table tbody {
            max-height: calc(100vh - 200px);
        }
    }
    
    /* Pantallas medianas (1300px hacia abajo) */
    @media (max-width: 1300px) {
        .bloq-table th:nth-child(1),
        .bloq-table td:nth-child(1) {
            flex: 0 0 30%;
            width: 30%;
        }
        
        .bloq-table th:nth-child(2),
        .bloq-table td:nth-child(2) {
            flex: 0 0 25%;
            width: 25%;
        }
        
        .bloq-table th:nth-child(3),
        .bloq-table td:nth-child(3) {
            flex: 0 0 20%;
            width: 20%;
        }
        
        .bloq-table th:nth-child(4),
        .bloq-table td:nth-child(4) {
            flex: 0 0 25%;
            width: 25%;
        }
        
        .bloq-table th, 
        .bloq-table td { 
            padding: 12px 15px;
            font-size: 14px;
        }
        
        .bloq-actions .btn {
            padding: 6px 12px;
            font-size: 12px;
        }
    }
    table td, table th {
        word-break: break-word;
        white-space: normal;
    }
    
    /* Tablets (768px hacia abajo) - Layout de 2 columnas */
    @media (max-width: 768px) {
        .main-articulos {
            height: calc(100vh - 60px);
            padding: 8px;
        }

        .swal2-html-container p {
            font-size: 14px !important;
        }
        
        .bloq-card {
            padding: 12px;
        }
        
        .bloq-table th:nth-child(1),
        .bloq-table td:nth-child(1) {
            flex: 0 0 70%;
            width: 70%;
        }
        
        .bloq-table th:nth-child(2),
        .bloq-table td:nth-child(2) {
            display: none;
        }
        
        .bloq-table th:nth-child(3),
        .bloq-table td:nth-child(3) {
            display: none;
        }
        
        .bloq-table th:nth-child(4),
        .bloq-table td:nth-child(4) {
            flex: 0 0 30%;
            width: 30%;
        }
        
        .bloq-table th, 
        .bloq-table td { 
            padding: 12px 8px;
            font-size: 14px;
        }
        
        .bloq-actions .btn {
            padding: 10px 16px;
            font-size: 13px;
            white-space: nowrap;
        }
        
        /* Estilos para la primera columna en móvil */
        .bloq-table td:nth-child(1) {
            flex-direction: row;
            align-items: flex-start;
            gap: 8px;
        }
        
        .bloq-table td:nth-child(1) img {
            width: 32px !important;
            height: 32px !important;
            margin-right: 0 !important;
            margin-bottom: 4px !important;
        }
        
        .bloq-table td:nth-child(1) .desktop-name {
            display: none !important; /* Oculto en móvil */
        }
        
        .bloq-table td:nth-child(1) .user-info {
            display: flex !important;
            flex-direction: column;
            align-items: flex-start;
            width: 100%;
            min-width: 0;
            flex: 1;
        }
        
        .bloq-table td:nth-child(1) .user-name {
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 2px;
        }
        
        .bloq-table td:nth-child(1) .user-details {
            display: flex;
            flex-direction: column;
            gap: 2px;
            font-size: 13px;
            color: #666;
        }
        
        .bloq-table td:nth-child(1) .user-details div {
            font-size: 13px;
        }
        
        .bloq-table td:nth-child(1) .user-name {
            width: 100%;
            overflow: visible;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    }
    
    /* Móviles pequeños (480px hacia abajo) - Layout de 2 columnas */
    @media (max-width: 480px) {
        .main-articulos {
            padding: 6px;
        }
        
        .bloq-card {
            padding: 8px;
        }
        
        .bloq-table tbody {
            max-height: calc(100vh - 250px);
        }
        
        .bloq-table th:nth-child(1),
        .bloq-table td:nth-child(1) {
            flex: 0 0 65%;
            width: 65%;
        }
        
        .bloq-table th:nth-child(2),
        .bloq-table td:nth-child(2) {
            display: none;
        }
        
        .bloq-table th:nth-child(3),
        .bloq-table td:nth-child(3) {
            display: none;
        }
        
        .bloq-table th:nth-child(4),
        .bloq-table td:nth-child(4) {
            flex: 0 0 35%;
            width: 35%;
        }
        
        .bloq-table th, 
        .bloq-table td { 
            padding: 10px 6px;
            font-size: 13px;
        }
        
        .bloq-actions .btn {
            padding: 8px 12px;
            font-size: 12px;
            white-space: nowrap;
        }
        
        .bloq-search {
            flex-direction: column;
            gap: 8px;
        }
        
        .bloq-search .search-wrapper {
            max-width: 100%;
        }
        
        .btn-bloquear {
            width: 100%;
            padding: 12px;
        }
        
        .bloq-table td:nth-child(1) {
            flex-direction: row;
            align-items: flex-start;
            gap: 6px;
        }
        
        .bloq-table td:nth-child(1) img {
            width: 28px !important;
            height: 28px !important;
            margin-right: 0 !important;
            margin-bottom: 0 !important;
        }
        
        .bloq-table td:nth-child(1) .user-name {
            font-size: 12px;
        }
        
        .bloq-table td:nth-child(1) .user-details {
            font-size: 12px;
        }
        
        .bloq-table td:nth-child(1) .user-details div {
            font-size: 12px;
        }
        
        .bloq-table td:nth-child(1) .user-name {
            width: 100%;
            overflow: visible;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .bloq-table td:nth-child(1) .desktop-name {
            display: none !important; /* Oculto en móvil */
        }
        
        .bloq-table td:nth-child(1) .user-info {
            display: flex !important;
            min-width: 0;
            flex: 1;
        }
    }
    
    /* Móviles muy pequeños (360px hacia abajo) - Layout de 2 columnas */
    @media (max-width: 400px) {
        .bloq-table th:nth-child(1),
        .bloq-table td:nth-child(1) {
            flex: 0 0 60%;
            width: 60%;
        }
        
        .bloq-table th:nth-child(2),
        .bloq-table td:nth-child(2) {
            display: none;
        }
        
        .bloq-table th:nth-child(3),
        .bloq-table td:nth-child(3) {
            display: none;
        }
        
        .bloq-table th:nth-child(4),
        .bloq-table td:nth-child(4) {
            flex: 0 0 40%;
            width: 40%;
        }
        
        .bloq-table th, 
        .bloq-table td { 
            padding: 8px 4px;
            font-size: 12px;
        }
        
        .bloq-actions .btn {
            padding: 7px 10px;
            font-size: 11px;
            white-space: nowrap;
        }
        
        .bloq-table td:nth-child(1) {
            flex-direction: row;
            align-items: flex-start;
            gap: 5px;
        }
        
        .bloq-table td:nth-child(1) img {
            width: 24px !important;
            height: 24px !important;
            margin-right: 0 !important;
            margin-bottom: 0 !important;
        }
        
        .bloq-table td:nth-child(1) .user-name {
            font-size: 11px;
        }
        
        .bloq-table td:nth-child(1) .user-details {
            font-size: 11px;
        }
        
        .bloq-table td:nth-child(1) .user-details div {
            font-size: 11px;
        }
        
        .bloq-table td:nth-child(1) .user-name {
            width: 100%;
            overflow: visible;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .bloq-table td:nth-child(1) .desktop-name {
            display: none !important; /* Oculto en móvil */
        }
        
        .bloq-table td:nth-child(1) .user-info {
            display: flex !important;
            min-width: 0;
            flex: 1;
        }
    }
    
    /* Pantallas extra pequeñas (320px hacia abajo) - Layout de 2 columnas */
    @media (max-width: 320px) {
        .main-articulos {
            padding: 4px;
        }
        
        .bloq-card {
            padding: 6px;
        }
        
        .bloq-table th:nth-child(1),
        .bloq-table td:nth-child(1) {
            flex: 0 0 55%;
            width: 55%;
        }
        
        .bloq-table th:nth-child(2),
        .bloq-table td:nth-child(2) {
            display: none;
        }
        
        .bloq-table th:nth-child(3),
        .bloq-table td:nth-child(3) {
            display: none;
        }
        
        .bloq-table th:nth-child(4),
        .bloq-table td:nth-child(4) {
            flex: 0 0 45%;
            width: 45%;
        }
        
        .bloq-table th, 
        .bloq-table td { 
            padding: 6px 3px;
            font-size: 11px;
        }
        
        .bloq-actions .btn {
            padding: 6px 8px;
            font-size: 10px;
            white-space: nowrap;
        }
        
        .bloq-table td:nth-child(1) {
            flex-direction: row;
            align-items: flex-start;
            gap: 4px;
        }
        
        .bloq-table td:nth-child(1) img {
            width: 20px !important;
            height: 20px !important;
            margin-right: 0 !important;
            margin-bottom: 0 !important;
        }
        
        .bloq-table td:nth-child(1) .user-name {
            font-size: 10px;
        }
        
        .bloq-table td:nth-child(1) .user-details {
            font-size: 10px;
        }
        
        .bloq-table td:nth-child(1) .user-details div {
            font-size: 10px;
        }
        
        .bloq-table td:nth-child(1) .user-name {
            width: 100%;
            overflow: visible;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .bloq-table td:nth-child(1) .desktop-name {
            display: none !important; /* Oculto en móvil */
        }
        
        .bloq-table td:nth-child(1) .user-info {
            display: flex !important;
            min-width: 0;
            flex: 1;
        }
    }
    
    @media only screen and (min-width: 360px) and (max-width: 884px) {
        .main-articulos { 
            margin-top: 150px; 
            margin-bottom: 100px; 
            padding: 20px; 
        }
        
        .bloq-card { 
            padding: 12px; 
        }
    }
    .bloq-table th, 
    .bloq-table td { 
        padding: 16px 20px; 
        border-bottom: 1px solid rgba(0,0,0,.1); 
        display: flex;
        align-items: center;
        text-align: left;
        overflow: visible;
    }
    
    /* Estilos base para la primera columna en escritorio */
    .bloq-table td:nth-child(1) {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .bloq-table td:nth-child(1) .desktop-name {
        display: block; /* Visible en escritorio */
    }
    
    .bloq-table td:nth-child(1) .user-info {
        display: none; /* Oculto en escritorio, visible en móvil */
    }
    .bloq-table th {
        background: rgba(0,0,0,.05);
        font-weight: 600;
        color: var(--text-primary);
    }
    .bloq-table tbody tr:last-child td {
        border-bottom: none;
    }
    .bloq-actions .btn {
        background: #F1928D;
        color: #fff;
        padding: 8px 16px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .bloq-actions .btn:hover {
        background: #e67e7a;
        transform: translateY(-1px);
    }
    
    /* Breakpoints específicos para el botón */
    @media (max-width: 1300px) {
        .bloq-actions .btn {
            padding: 6px 12px;
            font-size: 12px;
        }
    }
    
    @media (max-width: 768px) {
        .bloq-actions .btn {
            padding: 6px 12px;
            font-size: 12px;
        }
    }
    
    @media (max-width: 480px) {
        .bloq-actions .btn {
            padding: 8px 14px;
            font-size: 11px;
        }
    }
    
    @media (max-width: 400px) {
        .bloq-actions .btn {
            padding: 6px 10px;
            font-size: 10px;
        }
    }
    .btn-bloquear { 
        background: #F1928D; 
        color: #fff; 
        padding: 10px 20px; 
        border-radius: 8px; 
        border: none; 
        cursor: pointer; 
        font-weight: 600; 
        font-size: 14px;
        transition: all 0.2s ease;
    }
    .btn-bloquear:hover {
        background: #e67e7a;
        transform: translateY(-1px);
    }
    .btn-volver { 
        background: transparent; 
        color: #000; 
        padding: 8px 12px; 
        border-radius: 8px; 
        border: none; 
        cursor: pointer; 
        font-weight: 600; 
        font-size: 20px;
        transition: all 0.2s ease;
    }
    .dark .btn-volver { 
        color: #fff; 
    }
    .btn-volver:hover {
        color: #F1928D;
    }
    .radio-group {
        display: grid;
        gap: 12px;
        margin: 20px 0;
        width: 100%;
    }

    /* En pantallas chicas, cambiamos a columna */
    @media (max-width: 600px) {
        .radio-group {
            grid-template-columns: 1fr; /* una columna en móvil */
        }
        .radio-row.row-1 {
            grid-template-columns: repeat(1, 1fr)!important; /* 3 columnas */
        }
        .radio-row.row-2 {
            grid-template-columns: repeat(1, 1fr)!important; /* 2 columnas */
        }
        .radio-row.row-3 {
            grid-template-columns: repeat(1, 1fr)!important; /* 1 columna */
        }
        
    }
    /* En pantallas chicas quitamos la columna "Enviado" */
    @media (max-width: 768px) {
        table th:nth-child(4),
        table td:nth-child(4) {
            display: none;
        }
    }

    /* En pantallas muy chicas también quitamos "Estado" */
    @media (max-width: 568px) {
        table th:nth-child(3),
        table td:nth-child(3) {
            display: none;
        }
    }

    /* Distribución en pirámide */
    .radio-row {
        display: grid;
        gap: 12px;
    }

    .radio-row.row-1 {
        grid-template-columns: repeat(3, 1fr); /* 3 columnas */
    }
    .radio-row.row-2 {
        grid-template-columns: repeat(2, 1fr); /* 2 columnas */
    }
    .radio-row.row-3 {
        grid-template-columns: repeat(1, 1fr); /* 1 columna */
    }

    /* Estilos de cada opción */
    .radio-option {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 10px;
        padding: 10px 15px;
        border-radius: 10px;
        border: 1px solid #ccc;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 15px;
        background: var(--card-bg, #f1f1f1);
        box-sizing: border-box; /* evita que se desborde */
    }

    /* Estilo limpio del radio */
    .radio-option input[type="radio"] {
        flex-shrink: 0;           /* evita que se estire o deforme */
        width: 18px;
        height: 18px;
        border: 2px solid #777;
        border-radius: 50%;
        appearance: none;
        outline: none;
        cursor: pointer;
        display: inline-block;
        position: static;
        transition: border-color 0.2s, background 0.2s;
    }
    /* Efecto checked */
    .radio-option input[type="radio"]:checked {
        border-color: rgb(230, 120, 122);
        background: radial-gradient(circle, rgb(241, 146, 141) 50%, transparent 51%);
    }

    /* Hover */
    .radio-option:hover {
        background: rgba(230, 224, 224, 1);
        border-color: rgb(230, 120, 122);
    }

    /* Dark mode */
    .dark .radio-option {
        border: 1px solid #444;
        background: #2c2c2c;
        color: #f0f0f0;
    }
    .dark .radio-option:hover {
        background: #302c2cff;
        border-color: rgb(241, 146, 141);
    }
    .dark .radio-option input[type="radio"] {
        border-color: #aaa;
    }
    .dark .radio-option input[type="radio"]:checked {
        border-color: rgb(241, 146, 141);
        background: radial-gradient(circle, rgba(236, 165, 161, 1)50%, transparent 51%);
    }
    /* Contenedor centrado */
    .tabla-reportes {
    display: flex;
    justify-content: center;
    margin: 1.5rem 0;
    }

    /* Tabla base */
    .tabla-reportes table {
    width: 90%;
    max-width: 900px;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
    font-size: 0.95rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    background: #fff;
    }

    /* Encabezados */
    .tabla-reportes thead {
    background: linear-gradient(135deg, rgb(241,146,141), rgb(230,120,122));
    color: #fff;
    }

    .tabla-reportes th {
    text-align: left;
    padding: 12px 16px;
    font-weight: 600;
    letter-spacing: 0.5px;
    }

    /* Filas */
    .tabla-reportes td {
    padding: 12px 16px;
    border-bottom: 1px solid #eee;
    color: #333;
    }

    /* Última fila sin borde */
    .tabla-reportes tbody tr:last-child td {
    border-bottom: none;
    }

    /* Hover */
    .tabla-reportes tbody tr:hover {
    background: rgba(241,146,141,0.08);
    transition: background 0.2s ease-in-out;
    }

    /* Botones dentro de la tabla */
    .tabla-reportes button {
    margin: 0 4px;
    padding: 6px 12px;
    font-size: 0.85rem;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    background: linear-gradient(135deg, rgb(241,146,141), rgb(230,120,122));
    color: white;
    transition: opacity 0.2s;
    }
    .acc {
        display: inline-flex!important;
        align-items: center!important;
        justify-content: center!important;
        cursor: pointer; /* cambia a manita */
        color: #b9b9b9;
        margin: 0 4px;
    }
    .acc:hover {
        color: #f1928D!important;
    }
    .acc svg {
        display: block;              
        width: 20px;
        height: 20px;
    }

    .tabla-reportes button:hover {
    opacity: 0.9;
    }

    /* ================= DARK MODE ================= */
    .dark .tabla-reportes table {
    background: #1e1e1e;
    color: #ddd;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    }

    .dark .tabla-reportes thead {
    background: linear-gradient(135deg, rgb(241,146,141), rgb(230,120,122));
    }

    .dark .tabla-reportes td {
    border-bottom: 1px solid #333;
    color: #ccc;
    }

    .dark .tabla-reportes tbody tr:hover {
    background: rgba(241,146,141,0.12);
    }
    .tc-tabs{
        background-color: var(--secondary-bg)!important;
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.05)!important;
        border: 1px solid #e9ecef!important;
    }
    .dark .tc-tabs{
        box-shadow: 0 1px 5px rgba(0, 0, 0, 0.2)!important;
        border: 1px solid #333!important;
    }
    .img-adjunto {
        display: block;
        max-width: 100%;       /* no exceder ancho del modal */
        max-height: 60vh;     /* o ajusta según la altura de tu modal */
        width: auto;
        height: auto;
        margin: 0 auto;        /* centrar dentro del modal */
        border-radius: 6px;
        object-fit: contain;   /* ajusta la imagen sin deformar */
    }
    .fade-enter-active, .fade-leave-active {
        transition: opacity 0.3s ease;
    }
    .fade-enter-from, .fade-leave-to {
        opacity: 0;
    }
    .fade-enter-to, .fade-leave-from {
        opacity: 1;
    }
    .fade-slide-enter-active, .fade-slide-leave-active {
        transition: opacity 0.3s ease, max-height 0.9s ease;
    }
    .fade-slide-enter-from, .fade-slide-leave-to {
        opacity: 0;
        max-height: 0;
    }
    .fade-slide-enter-to, .fade-slide-leave-from {
        opacity: 1;
        max-height: 500px; /* o un valor que quepa la imagen más grande */
    }
</style>
<?php include_once $ref_rel . "menu-lateral.php"; ?>
<?php require_once $ref_rel . "menu-header.php" ?>
<main>
  <div class="todo">
    <div class="perfil-titulo" style="z-index: 2;">
      <div class="titulo-inicio">
        <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" width="20" height="20" viewBox="0 0 24 24">
          <path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2m0 18a8 8 0 1 1 8-8 8.009 8.009 0 0 1-8 8m-1-13h2v6h-2zm0 8h2v2h-2z"/>
        </svg>
        <h1>Soporte<span>.</span></h1>
      </div>
      <div class="perfil-separador"></div>
    </div>

    <section class="main-articulos" id="vue-soporte" v-cloak>
      <div class="bloq-container">
        <div class="bloq-card" style="width:100%">
            <div class="configPerfil-header-padre">
                <button @click="volverMenu" class="configPerfil-btn-volver">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back">
                        <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                    </svg>
                </button>
                <h2 v-if="seccionActiva ==='New'">Contáctanos</h2>
                <h2 v-else>Reportes anteriores</h2>
            </div>
            <div class="tc-tabs">
            <button id="New" 
                    @click="cambiarSeccion('New');" 
                    :class="['tc-tab', { active: seccionActiva === 'New' }]">
                Enviar un reporte
            </button>
            <button id="View" 
                    @click="cambiarSeccion('View');" 
                    :class="['tc-tab', { active: seccionActiva === 'View' }]">
                Historial
            </button>
            </div>
        <div class="configPerfil-seccion-vista">
            <!-- Tab de Nuevo Reporte -->
            <div v-if="seccionActiva === 'New'">
                <!-- Descripción -->
                <div class="gestion-usuarios">
                    <h5>Envía un reporte al equipo Blogui.</h5>
                    <div class="configPerfil-form-grupo">
                        <label class="configPerfil-form-etiqueta">
                            {{ error ? message : 'Porfavor selecciona la opción que más aplique a tu caso.' }}
                        </label>
                    </div>
                </div>
                <!-- Selección de tipo -->
                <div class="bloq-search">
                    <div class="radio-group">
                        <div class="radio-row row-1">
                            <label v-for="t in tipos.slice(0,3)" :key="t" class="radio-option">
                            <input type="radio" :value="t" v-model="selectedTipo" name="tipo-reporte" />
                            <span>{{ t }}</span>
                            </label>
                        </div>
                        <div class="radio-row row-2">
                            <label v-for="t in tipos.slice(3,5)" :key="t" class="radio-option">
                            <input type="radio" :value="t" v-model="selectedTipo" name="tipo-reporte" />
                            <span>{{ t }}</span>
                            </label>
                        </div>
                        <div class="radio-row row-3">
                            <label v-for="t in tipos.slice(5,6)" :key="t" class="radio-option">
                            <input type="radio" :value="t" v-model="selectedTipo" name="tipo-reporte"/>
                            <span>{{ t }}</span>
                            </label>
                        </div>
                    </div>
                <!-- Botón para enviar reporte -->
                <button class="btn-bloquear" style="border-radius:8px;" @click="nextStep">Siguiente</button>
                </div>
            </div>

                <!-- Tabla de reportes -->
                <div v-else-if="seccionActiva === 'View'" class="table-responsive">
                    <div v-if="reportes.length" class="tabla-reportes">
                    <table>
                        <thead>
                        <tr>
                            <th>Asunto</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                            <th>Enviado</th>
                            <th style="min-width: 120px;">Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="rep in reportes" :key="rep.id">
                            <td>{{ rep.asunto }}</td>
                            <td>{{ rep.tipo }}</td>
                            <td>{{ rep.estado }}</td>
                            <td>{{ rep.creadoRelativo }}</td>
                            <td class="acciones">
                                <span class="acc" @click="eliminarReporte(rep)" title="Eliminar">
                                    <!-- Trash icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" 
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-trash-2">
                                    <path d="M3 6h18"/>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>
                                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    <line x1="10" x2="10" y1="11" y2="17"/>
                                    <line x1="14" x2="14" y1="11" y2="17"/>
                                    </svg>
                                </span>

                                <span class="acc" @click="verDetalles(rep)" title="Ver detalles">
                                    <!-- Eye icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" 
                                        width="20" height="20" 
                                        viewBox="0 0 24 24" 
                                        fill="none"
                                        stroke="currentColor" 
                                        stroke-width="2" 
                                        stroke-linecap="round" 
                                        stroke-linejoin="round" 
                                        class="lucide lucide-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                    </div>
                    <p v-else>No hay reportes disponibles.</p>
                </div>
            </div>

            <!-- Modal -->
            <div v-show="showModal" class="modal-overlay" v-cloak>
                <div class="modal-card">
                    <div class="bloq-header">
                    <h3 v-if="!soloLectura">Detalles del reporte:</h3>
                    <h3 v-else>Visualización del reporte:</h3>
                    </div>
                    <div class="configPerfil-form-grupo"> 
                        <label class="configPerfil-form-etiqueta"> 
                            <span v-if="!soloLectura">{{ selectedTipo }}</span>
                            <span v-else>{{ reporteSeleccionado.tipo }}<br>
                                {{ reporteSeleccionado.creadoLargo }}
                            </span>  
                        </label> 
                    </div>
                    <!-- Mostrar info si es visualización -->
                    
                    <div v-if="soloLectura" class="gestion-usuarios">
                    <div v-show="!mostrarAdjunto">
                        <input type="text" 
                            :value="reporteSeleccionado.asunto" 
                            class="bloq-input" 
                            readonly/>
                        <textarea :value="reporteSeleccionado.detalles" 
                            class="bloq-input" 
                            rows="5" 
                            readonly>
                        </textarea>
                    </div>
                    <!-- Imagen -->
                    <div v-if="reporteSeleccionado.archivo" style="margin-top:10px;">
                        <div class="img-container" v-show="mostrarAdjunto">
                            <img :src="reporteSeleccionado.archivo" 
                                alt="Adjunto"
                                class="img-adjunto"
                            />
                            <br>
                        </div>
                        <div class="configPerfil-form-grupo"> 
                            <label class="configPerfil-form-etiqueta"> 
                                <span>Archivo adjunto:</span>
                                <span class="acc" @click="mostrarAdjunto = !mostrarAdjunto" title="Mostrar/ocultar imagen">
                                    <!-- Eye icon -->
                                    <svg v-if="!mostrarAdjunto"xmlns="http://www.w3.org/2000/svg" 
                                        width="20" height="20" 
                                        viewBox="0 0 24 24" 
                                        fill="none"
                                        stroke="currentColor" 
                                        stroke-width="2" 
                                        stroke-linecap="round" 
                                        stroke-linejoin="round" 
                                        class="lucide lucide-eye">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <!-- Closed eye icon -->
                                    <svg v-else
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="20" height="20"
                                        viewBox="0 0 24 24" 
                                        fill="none"
                                        stroke="currentColor" 
                                        stroke-width="2" 
                                        stroke-linecap="round" 
                                        stroke-linejoin="round" 
                                        class="lucide lucide-eye-off">
                                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a20.29 20.29 0 0 1 5.08-6.36M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a20.29 20.29 0 0 1-4.35 5.94M1 1l22 22"/>
                                        <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                    </svg>
                                </span>
                            </label> 
                        </div>
                    </div>
                    <input v-if="!mostrarAdjunto" type="text" 
                            :value="`Estado: ${reporteSeleccionado.estado}`" 
                            class="bloq-input" 
                            readonly />
                    </div>

                    <!-- Formulario normal cuando es nuevo reporte -->
                    <div v-else class="gestion-usuarios">
                    <input type="text" v-model="asunto" placeholder="Asunto o situación" class="bloq-input"/>
                    <textarea v-model="detalles" 
                        :placeholder="placeholderText" 
                        class="bloq-input" rows="5"></textarea>
                    <div v-show="subirArchivo" class="file-wrapper">
                        <label for="file-upload" class="btn-file">
                        Subir archivo (opcional)
                        </label>
                        <input id="file-upload" type="file" @change="onFileChange"/>
                        <span class="file-name" v-if="archivoNombre">{{ archivoNombre }}</span>
                    </div>
                    <div v-if="archivoNombre" style="margin-top:5px;">
                        Archivo: {{ archivoNombre }}
                    </div>
                    </div>

                    <!-- Botones -->
                    <div class="bloq-actions" style="margin-top:10px;">
                    <button v-show="!soloLectura" class="btn" @click="closeModal">Cerrar</button>
                    <button v-if="!soloLectura" class="btn-bloquear" @click="submit" :disabled="submitting">Enviar</button>
                    <button v-else class="btn-bloquear" @click="closeModal">Cerrar</button>
                    </div>

                    <div class="configPerfil-form-grupo" style="margin-top:1rem">
                    <label v-show="!soloLectura" class="configPerfil-form-etiqueta">
                        {{ message }}
                    </label>
                    </div>
                </div>
            </div>
        </div>
        </div>
      </div>
    </section>
  </div>
</main>



