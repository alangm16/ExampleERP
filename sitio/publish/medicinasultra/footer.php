<footer>
    <div class="footer-area pt-80 pb-45">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="footer-wrapper mb-30">
                        <h3 class="footer-title">Medicinas Ultra</h3>
                        <div class="footer-text">
                            <p class="text-primary-gray-black">Somos una empresa con más de 26 años en el mercado, dedicados a la venta y distribución de medicamentos genéricos y de patente a nivel nacional.</p>
                        </div>
                        <div class="footer-icon">
                            <a href="https://www.facebook.com/MedicinasUltraOficial" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://twitter.com/Medicinasultra_" target="_blank"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.instagram.com/medicinas.ultra/" target="_blank"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="footer-wrapper ml-80 mb-30">
                        <h3 class="footer-title">Páginas</h3>
                        <div class="footer-link">
                            <ul>
                                <li><a href="inicio" class="text-primary-gray-black">Inicio</a></li>
                                <li><a href="tienda" class="text-primary-gray-black">Tienda</a></li>
                                <li><a href="nosotros" class="text-primary-gray-black">Nosotros</a></li>
                                <li><a href="contacto" class="text-primary-gray-black">Contacto</a></li>
                                <li><a href="aviso_privacidad" class="text-primary-gray-black">Aviso de privacidad</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="footer-wrapper ml-80 mb-30">
                        <h3 class="footer-title">Productos</h3>
                        <div class="footer-link">
                            <ul>
                                <li><a href="about.html" class="text-primary-gray-black">Medicamentos</a></li>
                                <li><a href="our-history.html" class="text-primary-gray-black">Alta especialidad</a></li>
                                <li><a href="about.html" class="text-primary-gray-black">Vitaminas y suplementos</a></li>
                                <li><a href="team.html" class="text-primary-gray-black">Material de curación</a></li>
                                <li><a href="about.html" class="text-primary-gray-black">Nuevos productos</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="footer-wrapper ml-130 mb-30">
                        <h3 class="footer-title">Pagos</h3>
                        <div class="footer-img">
                            <img src="assets/img/footer/footer.png" alt="Métodos de pago" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom-area pt-25 pb-25">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                    <div class="copyright">
                        <p><i class="far fa-copyright"></i> 2024 <a href="#">Medicinas Ultra</a>. Marca registrada. Desarrollado por Clever Cloud.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
/* Estilos responsive para el footer */
@media screen and (max-width: 768px) {
    .footer-area {
        padding: 40px 0 25px 0 !important;
    }
    
    .footer-wrapper {
        text-align: center;
        margin-bottom: 30px !important;
    }
    
    .footer-title {
        font-size: 18px !important;
        margin-bottom: 15px !important;
    }
    
    .footer-text p {
        font-size: 14px !important;
        line-height: 1.5 !important;
        margin-bottom: 15px !important;
    }
    
    .footer-link ul {
        padding-left: 0 !important;
    }
    
    .footer-link ul li {
        margin-bottom: 8px !important;
    }
    
    .footer-link ul li a {
        font-size: 14px !important;
    }
    
    .footer-icon a {
        margin: 0 10px !important;
        font-size: 18px !important;
    }
    
    .footer-img img {
        max-width: 200px !important;
        height: auto !important;
    }
    
    .footer-bottom-area {
        margin: 0 !important;
        padding: 15px 0 !important;
    }
    
    .copyright p {
        font-size: 12px !important;
        text-align: center !important;
        margin-bottom: 0 !important;
    }
}

@media screen and (max-width: 576px) {
    .footer-area {
        padding: 30px 0 20px 0 !important;
    }
    
    .footer-wrapper {
        margin-bottom: 25px !important;
    }
    
    .footer-title {
        font-size: 16px !important;
        margin-bottom: 12px !important;
    }
    
    .footer-text p {
        font-size: 13px !important;
        line-height: 1.4 !important;
    }
    
    .footer-link ul li a {
        font-size: 13px !important;
    }
    
    .footer-icon a {
        margin: 0 8px !important;
        font-size: 16px !important;
    }
    
    .footer-img img {
        max-width: 150px !important;
    }
    
    .copyright p {
        font-size: 11px !important;
    }
}

/* Asegurar que las imágenes sean responsive */
.footer-img img {
    max-width: 100%;
    height: auto;
}

/* Estilos para scroll de categorías */
.categorias-scroll {
    max-height: 400px;       
    overflow-y: auto;        
    padding-right: 8px;
    scrollbar-width: thin;   
    scrollbar-color: rgb(1, 39, 111) #f1f1f1; 
    transition: all 0.3s ease;
}

/* Scroll personalizado para Chrome, Edge, Safari */
.categorias-scroll::-webkit-scrollbar {
    width: 8px;
}

.categorias-scroll::-webkit-scrollbar-thumb {
    background-color: rgb(1, 39, 111); 
    border-radius: 4px;
}

.categorias-scroll::-webkit-scrollbar-thumb:hover {
    background-color: rgba(1, 39, 111, 0.85); 
}

.categorias-scroll::-webkit-scrollbar-track {
    background-color: #f1f1f1;
    border-radius: 4px;
}

/* Mantiene el bloque de categorías fijo dentro de su columna */
.category-sidebar {
    position: sticky;
    top: 100px;
    align-self: start;
}

/* Estilos para margenes en desktop */
@media screen and (min-width: 1200px) {
    .footer-wrapper.ml-80 {
        margin-left: 80px !important;
    }
    
    .footer-wrapper.ml-130 {
        margin-left: 130px !important;
    }
    
    .footer-bottom-area.mr-70.ml-70 {
        margin-left: 70px !important;
        margin-right: 70px !important;
    }
}

/* Eliminar margenes en móviles para mejor responsive */
@media screen and (max-width: 1199px) {
    .footer-wrapper.ml-80,
    .footer-wrapper.ml-130 {
        margin-left: 0 !important;
    }

    .footer-bottom-area.mr-70.ml-70 {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
}
</style>
<!--script src="https://storage.keybeapi.com/keybejs/v6/keybe-prod.js"></script>
<script>
    window.addEventListener('load', function () {
        var configChat = {
        apiKey: '28c00357-996f-49a3-9e9a-313202693576',
        containerId: 'widget-sofia-ramos',
        formId: '67d85d068a363d1ec0ed2a44'
        }
        window.keybe.loadWidgetTesseract(configChat)
    })
</script--> 
