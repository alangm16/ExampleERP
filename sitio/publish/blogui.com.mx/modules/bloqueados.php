<style>
    .main-articulos { 
        padding: 20px; 
        position: relative; 
        height: calc(100dvh - 25dvh);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    .titulo-inicio { display: flex; align-items: center; gap: 6px; padding-left: 20px; margin-top: 20px; }
    .titulo-inicio svg {
        width: 28px;
        height: 28px;
        margin: 0;
        padding: 0;
        display: block;
        transform: translateY(10px); 
    }
    .titulo-inicio svg * {
        stroke: #363636;
        fill: #363636;
    }
    .dark .titulo-inicio svg * {
        stroke: #f2efe6;
        fill: #f2efe6;
    }
    .titulo-inicio h1 { margin: 0; padding: 0; }
    .perfil-separador { width: 100%; height: 1px; background: #D6D5D5; margin-top: 10px; }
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
        align-items: center; 
        gap: 12px; 
        width: 100%; 
        margin: 20px 0; 
        flex-shrink: 0;
    }
    .bloq-search .search-wrapper { position: relative; width: 100%; max-width: 420px; }
    .bloq-search input { width: 100%; padding: 10px 40px 10px 16px; border-radius: 999px; border: none; background: var(--input-bg); color: var(--text-primary); }
    .bloq-search input:focus { outline: none; border: 2px solid #F1928D; }
    .bloq-search input::selection { background: #F1928D; color: #fff; }
    .bloq-search .search-wrapper svg { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; opacity: .8; }
    .bloq-search-results { position: absolute; top: 100%; width: 100%; background: #171717; z-index: 10; border: 1px solid rgba(255,255,255,.2); border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,.4); overflow-y: auto; padding: 0; left: 0; max-height: 60vh; }
    .bloq-search-result-item { 
        padding: 12px 16px; 
        border-bottom: 1px solid rgba(255,255,255,.1); 
        cursor: pointer; 
        display: flex; 
        align-items: flex-start; 
        gap: 12px; 
        transition: background .2s;
    }
    .bloq-search-result-item:hover {
        background: rgba(255,255,255,.05);
    }
    .bloq-search-result-item img { 
        width: 44px !important; 
        height: 44px !important; 
        border-radius: 50% !important; 
        object-fit: cover !important; 
        flex-shrink: 0 !important;
        position: static !important;
        top: auto !important;
        right: auto !important;
        transform: none !important;
        opacity: 1 !important;
    }
    .bloq-search-result-item .user-info {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        flex: 1;
        min-width: 0;
    }
    .bloq-search-result-item .user-name-row {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 2px;
    }
    .bloq-search-result-item .nombre { 
        color: #fff; 
        font-weight: 600; 
        font-size: 14px; 
    }
    .bloq-search-result-item .badge {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #F1928D;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
    }
    .bloq-search-result-item .usuario-container {
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 2px;
    }
    .bloq-search-result-item .usuario { 
        color: #666; 
        font-size: 14px; 
        font-weight: 600;
    }
    .bloq-search-result-item .seguidores { 
        color: #8e8e8e; 
        font-size: 14px; 
    }
    .bloq-table-container {
        flex: 1;
        margin-top: 20px;
        overflow: hidden;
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
        overflow-x: hidden;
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
            overflow: hidden;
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
            overflow: hidden;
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
            overflow: hidden;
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
            overflow: hidden;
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
        overflow: hidden;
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
</style>

<main>
    <div class="todo">
        <div class="perfil-titulo" style="z-index: 2;">
            <div class="titulo-inicio">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-blocked">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="17" x2="22" y1="8" y2="13"></line><line x1="22" x2="17" y1="8" y2="13"></line>
                </svg>
                <h1>Bloqueados<span>.</span></h1>
            </div>
            <div class="perfil-separador"></div>
        </div>
        <?php include_once $ref_rel . "menu-lateral.php"; ?>
        <?php require_once $ref_rel . "menu-header.php" ?>

        <section class="main-articulos" id="appBloqueados">
            <div class="bloq-container">
                <div class="bloq-card" style="width:100%">
                    <div class="bloq-header">
                        <button @click="volverMenu" class="btn-volver">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back">
                                <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                            </svg>
                        </button>
                        <h3>Bloqueados</h3>
                    </div>
                    <div class="gestion-usuarios">
                        <h4>Gestion de usuarios bloqueados.</h4>
                    </div>

                    <div class="bloq-search">
                        <div class="search-wrapper">
                            <input ref="inputBusqueda" v-model="busqueda" @input="buscarUsuarios" id="bloq-read" type="text" name="bloq-read" placeholder="Nombre o usuario" />
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search">
                                <circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>
                            </svg>
                            <div v-if="mostrarResultados && resultadosBusqueda.length" class="bloq-search-results">
                                <div v-for="res in resultadosBusqueda" :key="res.ID" class="bloq-search-result-item" @click="seleccionarUsuario(res)">
                                    <img :src="res.FOTO_PERFIL ? (global_reposerver + '/public/' + res.FOTO_PERFIL) : './assets/images/perfil.svg'"
                                         :alt="res.NOMBRE">
                                    <div class="user-info">
                                        <div class="user-name-row">
                                            <span class="nombre">{{ res.NOMBRE }}</span>
                                        </div>
                                        <div class="usuario-container">
                                            <span class="usuario">{{ res.USUARIO }}</span>
                                            <span v-if="res.SEGUIDORES && res.SEGUIDORES > 0" class="seguidores">
                                                • {{ res.SEGUIDORES >= 1000000 ? (res.SEGUIDORES/1000000).toFixed(1) + ' mill.' : res.SEGUIDORES >= 1000 ? (res.SEGUIDORES/1000).toFixed(1) + 'k' : res.SEGUIDORES }} seguidores
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button class="btn-bloquear" style="border-radius:8px;" @click="bloquearSeleccion">Bloquear</button>
                    </div>

                    <div class="bloq-table-container">
                        <table class="bloq-table">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Usuario</th>
                                    <th>Fecha de bloqueo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="b in bloqueados" :key="b.ID">
                                    <td>
                                        <img :src="b.FOTO_PERFIL ? (global_reposerver + '/public/' + b.FOTO_PERFIL) : './assets/images/perfil.svg'" style="width:32px;height:32px;border-radius:50%;object-fit:cover;margin-right:10px;">
                                        <span class="desktop-name">{{ b.NOMBRE }}</span>
                                        <div class="user-info">
                                            <div class="user-name">{{ b.NOMBRE }}</div>
                                            <div class="user-details">
                                                <div>@{{ b.USUARIO }}</div>
                                                <div>{{ formatFecha(b.FECHA_ACTUALIZACION || b.FECHA_CREACION) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>@{{ b.USUARIO }}</td>
                                    <td>{{ formatFecha(b.FECHA_ACTUALIZACION || b.FECHA_CREACION) }}</td>
                                    <td class="bloq-actions">
                                        <button class="btn" @click="confirmarDesbloqueo(b)">Desbloquear</button>
                                    </td>
                                </tr>
                                <tr v-if="!bloqueados.length">
                                    <td colspan="4">No hay usuarios bloqueados</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>


