<style>
    .notFound-container {
        text-align: center;
        max-width: 600px;
        margin: 6rem auto; /* deja espacio al header */
        padding: 2rem 4rem;
        border-radius: 1.5rem;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        animation: fadeIn 0.6s ease-in-out;
        transition: background 0.3s ease, color 0.3s ease;
    }

    /* --- Modo normal --- */
    .notFound-container {
        background: #ffffff;
        color: #1e293b;
    }

    .notFound-container h1 {
        font-size: 3rem;
        margin: 0.5rem 0;
        color: #0f172a;
    }

    .notFound-container p {
        font-size: 1.1rem;
        color: #312220ff;
        margin-bottom: 2rem;
    }

    /* --- Modo oscuro --- */
    .dark .notFound-container {
        background: rgba(255,255,255,0.05);
        backdrop-filter: blur(12px);
        color: #f1f5f9;
    }

    .dark .notFound-container h1 {
        color: #f8fafc;
    }

    .dark .notFound-container p {
        color: #dfd2d1ff;
    }

    /* Botón */
    .notFound-btn {
        display: inline-block;
        padding: 0.9rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        color: #fff;
        background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));;
        border: none;
        border-radius: 9999px;
        text-decoration: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .notFound-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 16px #aa726bff;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    html, body {
    overflow: hidden; /* bloquea el scroll */
    }

    .imagenConf {
        top: 101px;
        width: 390px;   /* antes 620px */
        height: 160px;  /* antes 250px */
        background-image: url('./assets/images/blogui-claro.svg');
        background-size: contain; 
        background-repeat: no-repeat;
        background-position: center;
    }

    .dark .imagenConf {
        top: 101px;
        width: 370px;  
        height: 160px;
        background-image: url('./assets/images/blogui-obscuro.svg');
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;
    }
</style>

<main>
    <div class="notFound-container">
        <div class="notFound-icon">
            <div class="imagenConf"></div>
        </div>
        
        <h1>404</h1>
        <p>Oops... La página que buscas no existe o fue movida.</p>
        <a href="javascript:void(0)" 
            class="notFound-btn"
            onclick="
                    if (window.history.length > 2) {
                        window.history.go(-2);
                    } else if (window.history.length > 1) {
                        window.history.go(-1);
                    } else {
                        window.location.href='<?php echo $ref_rel; ?>';
                    }
            ">
            Volver
        </a>
    </div>
</main>
