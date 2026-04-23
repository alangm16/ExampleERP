<!-- Hero Section -->
<section id="inicio-app" class="hero-section relative overflow-hidden">
    <div class="container mx-auto px-6 py-20">
        <div class="hero-grid">
            <div class="hero-content">
                <h1 class="titles">
                    Sorpréndete con libros que te llegan cada mes a la puerta de tu casa.
                </h1>
                <p class="text-4xl md:text-6xl font-extrabold tracking-tight text-background">
                    La librería El Desastre y Nadie Distribuye se unen para acercarte libros de las mejores editoriales
                    independientes.
                    Una experiencia lectora única que llega directo a tu hogar.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#suscribete-ahora"
                        class="text-white px-8 py-4 rounded-lg font-medium text-center hover:bg-gray-800 transition duration-300">
                        Suscríbete ahora
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <img src="./assets/images/logo PNG'S/blanco/LOGOTIPO blanco-01.png" alt="Libros Que Te Llegan"
                    class="w-full max-w-xs sm:max-w-sm md:max-w-md lg:max-w-sm xl:max-w-md h-auto object-contain">
            </div>
        </div>
    </div>
</section>

<!-- ¿Qué es? / ¿Qué ofrecemos? -->
<section class="features">
    <div class="container text-center">
        <h2 id="que-es" class="section-title">¿Quiénes somos?</h2>
        <p class="section-subtitle">La librería El Desastre y Nadie distribuye nos unimos para ofrecerte una
            experiencia literaria única que transformará tu manera de descubrir nuevos libros.</p>

        <div class="books-grid">
            <!-- Bloque 1 -->
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="./assets/images/actualizadas/logos/LOGO NEGRO-01.png" alt="LogoDESASTRE">
                </div>
                <h3>Selección</h3>
                <p>El equipo de la Librería El Desastre seleccionará cada mes una novedad exclusiva para ti.</p>
            </div>

            <!-- Bloque 2 -->
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="./assets/images/actualizadas/logos/LOGO OFICIAL-NADIE-02.png" alt="LogoNADIE">
                </div>
                <h3>Entrega</h3>
                <p>El equipo de Nadie Distribuye empacará cuidadosamente tu libro y se encargará de
                    entregarlo puntualmente en tu casa cada inicio del mes.</p>
            </div>

            <!-- Bloque 3 -->
            <div class="feature-item">
                <div class="feature-icon">
                    <img src="./assets/images/logo PNG'S/negro/LOGOTIPOnegro-01.png" alt="LogoLQT">
                </div>
                <h3>Novedades</h3>
                <p>Recibe el paquete en tu casa y descubre las novedades que elegimos para ti.</p>
            </div>
        </div>
        <!-- Caja de "Nuestra promesa" -->
        <div class="promise-box">
            <h4>Libros únicos</h4>
            <p>Accede a las últimas novedades de editoriales independientes de México, Argentina, Chile y España antes
                que nadie.</p>
        </div>
    </div>
</section>

<!-- Sección de Planes -->
<section class="pricing-section">
    <div class="pricing-header">
        <h2 id="suscribete-ahora" class="pricing-title">Elige tu plan</h2>
        <p class="pricing-subtitle">Selecciona el plan que mejor se adapte a tu ritmo de lectura</p>
    </div>

    <div class="pricing-cards">
        <!-- Plan Mensual -->
        <div class="pricing-card">
            <div class="plan-header">
                <h3 class="plan-name">Plan Mensual</h3>
                <p class="plan-description">Perfecto para empezar tu aventura literaria</p>
            </div>

            <div class="plan-price">
                <span class="price">$449</span>
                <span class="price-period">/mes</span>
            </div>

            <ul class="plan-features">
                <li>1 libro seleccionado cada mes</li>
                <li>Envío gratuito a todo México</li>
                <li>Sin permanencia</li>
            </ul>

            <button class="plan-button" onclick="window.location.href='./?view=suscripcion&plan=mensual'">Empezar
                ahora</button>
        </div>

        <!-- Plan Semestral (Destacado) -->
        <div class="pricing-card featured">
            <div class="popular-badge">Más Popular</div>
            <div class="plan-header">
                <h3 class="plan-name">Plan Semestral</h3>
                <p class="plan-description">El favorito de nuestros lectores</p>
            </div>

            <div class="plan-price">
                <span class="price">$375</span>
                <span class="price-period">/mes</span>
            </div>

            <ul class="plan-features">
                <li>1 libro seleccionado cada mes</li>
                <li>Envío gratuito a todo México</li>
                <li>Paga 5 meses y te regalamos un mes</li>
            </ul>

            <button class="plan-button" onclick="window.location.href='./?view=suscripcion&plan=semestral'">Empezar
                ahora</button>
        </div>

        <!-- Plan Anual -->
        <div class="pricing-card">
            <div class="plan-header">
                <h3 class="plan-name">Plan Anual</h3>
                <p class="plan-description">El máximo ahorro para verdaderos bibliófilos</p>
            </div>

            <div class="plan-price">
                <span class="price">$375</span>
                <span class="price-period">/mes</span>
            </div>

            <ul class="plan-features">
                <li>1 libro seleccionado cada mes</li>
                <li>Envío gratuito a todo México</li>
                <li>Paga 10 y te regalamos dos meses</li>
                <li>Tote Bag de regalo</li>
            </ul>

            <button class="plan-button" onclick="window.location.href='./?view=suscripcion&plan=anual'">Empezar
                ahora</button>
        </div>
    </div>

    <!-- Sección de Regalo -->
    <div class="gift-section">
        <p class="gift-question">¿Quieres regalar una suscripción?</p>
        <button class="gift-button">Regalar Libros que te llegan</button>
    </div>
</section>


<!-- Libros anteriores -->
<section class="previous-books">
    <div id="libros" class="container">
        <div class="books-container">
            <!-- Texto a la izquierda -->
            <div class="books-text">
                <h2 class="section-title-books">LIBROS</h2>
                <div class="text-content">
                    <p><span class="bukku-highlight">Libros que te llegan</span> es la unión de una librería y una
                        distribuidora para ofrecerte una nueva experiencia literaria que transformará tu manera de
                        descubrir libros.</p>

                    <p>Cada mes seleccionaremos una novedad de una editorial independiente: apostaremos por voces
                        nuevas, únicas y que sabemos que te encantarán. Libros que te llegan.
                    </p>

                    <span class="books-showcase">Estos son algunos de los libros que hemos enviado.</span>
                </div>
            </div>

            <!-- Carrusel de libros a la derecha -->
            <div class="books-carousel-container">
                <div class="books-carousel">
                    <div class="books-carousel-track">
                        <div class="book-item active">
                            <div class="book-cover-image-container">
                                <img src=".\assets\images\actualizadas\libros\Nuestra gloria los escombros_Portada_Alta.jpg"
                                    alt="Libro de Lucía Calderas" class="book-cover-image">
                                <div class="book-author">Lucía Calderas</div>
                            </div>
                            <!-- <p class="book-date">Febrero 2025</p> -->
                        </div>

                        <div class="book-item">
                            <div class="book-cover-image-container">
                                <img src=".\assets\images\actualizadas\libros\Copia de Portada_Niñapájaroglaciar.jpg"
                                    alt="Libro de Mariana Matija" class="book-cover-image">
                                <div class="book-author">Mariana Matija</div>
                            </div>
                            <!-- <p class="book-date">Marzo 2025</p> -->
                        </div>

                        <div class="book-item">
                            <div class="book-cover-image-container">
                                <img src=".\assets\images\actualizadas\libros\ShopifyProduct3copy7_0047_Layer3.webp"
                                    alt="Libro de Jang Eun-jin" class="book-cover-image">
                                <div class="book-author">Jang Eun-jin</div>
                            </div>
                            <!-- <p class="book-date">Abril 2025</p> -->
                        </div>

                        <div class="book-item">
                            <div class="book-cover-image-container">
                                <img src="assets/images/actualizadas/libros/como bestias.jpeg"
                                    alt="Libro de Violaine Bérot" class="book-cover-image">
                                <div class="book-author">Violaine Bérot</div>
                            </div>
                            <!-- <p class="book-date">Mayo 2025</p> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Cómo funciona -->
<section class="features funcion-bg">
    <div class="container text-center">
        <h2 id="como-funciona" class="section-title-funcion">¿Cómo funciona?</h2>
        <p class="section-subtitle">Un proceso simple que te conecta con tu próxima lectura favorita.</p>

        <div class="books-grid-v2">
            <!-- Bloque 1 -->
            <div class="feature-item">
                <div class="feature-icon-v2 funcion-icon" data-step="1">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3>Suscríbete</h3>
                <p>Elige tu plan preferido. Sin compromisos, con la flexibilidad de cancelar cuando desees.</p>
            </div>

            <!-- Bloque 2 -->
            <div class="feature-item">
                <div class="feature-icon-v2 funcion-icon" data-step="2">
                    <i class="fas fa-star"></i>
                </div>
                <h3>Seleccionamos</h3>
                <p>Cada mes elegimos cuidadosamente un libro basándonos en tendencias literarias y calidad editorial.
                </p>
            </div>

            <!-- Bloque 3 -->
            <div class="feature-item">
                <div class="feature-icon-v2 funcion-icon" data-step="3">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>Recibes y disfrutas</h3>
                <p>Tu libro llega directamente a casa para que puedas sumergirte en una nueva aventura literaria.</p>
            </div>
        </div>
        <div class="cta-section">
            <p class="cta-text">¿Listo para comenzar tu aventura literaria?</p>
            <a href="#" class="cta-button">
                Comenzar ahora
                <i class="fas fa-truck"></i>
            </a>
        </div>
    </div>
</section>

<!-- Editoriales aliadas -->
<section class="publishers py-20">
    <div class="container mx-auto px-6 text-center">
        <div class="container text-center">
            <h2 id="editoriales" class="section-title-ver-3">Editoriales aliadas</h2>
            <p class="section-subtitle">Colaboramos con las mejores editoriales independientes para ofrecerte una
                selección única y diversa</p>
        </div>
        <div class="slider slider-left">
            <div class="slide-track">
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Aquelarre.png" alt="Editorial 1"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Blatt y Ríos.png" alt="Editorial 2"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Consonni.png" alt="Editorial 3"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Fiordo.png" alt="Editorial 4"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Gris tormenta.png" alt="Editorial 5"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Las Afueras.png" alt="Editorial 6"
                        class="publisher-logo-image"></div>

                <!-- duplicados para efecto infinito -->
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Aquelarre.png" alt="Editorial 1"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Blatt y Ríos.png" alt="Editorial 2"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Consonni.png" alt="Editorial 3"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Fiordo.png" alt="Editorial 4"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Gris tormenta.png" alt="Editorial 5"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Las Afueras.png" alt="Editorial 6"
                        class="publisher-logo-image"></div>
            </div>
        </div>

        <div class="slider slider-right">
            <div class="slide-track">
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Tres editores.png" alt="Editorial 7"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Mesa de trabajo 1.jpg"
                        alt="Editorial 8" class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Mesa de trabajo 9.jpg"
                        alt="Editorial 9" class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\LOGO_20.jpg" alt="Editorial 10"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\ELEFANTA ED.png" alt="Editorial 11"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Logo Concreto - horizontal@4x22.png"
                        alt="Editorial 12" class="publisher-logo-image"></div>

                <!-- duplicados para efecto infinito -->
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Tres editores.png" alt="Editorial 7"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Mesa de trabajo 1.jpg"
                        alt="Editorial 8" class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Mesa de trabajo 9.jpg"
                        alt="Editorial 9" class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\LOGO_20.jpg" alt="Editorial 10"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\ELEFANTA ED.png" alt="Editorial 11"
                        class="publisher-logo-image"></div>
                <div class="slide"><img src="assets\images\actualizadas\editoriales\Logo Concreto - horizontal@4x22.png"
                        alt="Editorial 12" class="publisher-logo-image"></div>
            </div>
        </div>
        <div class="container text-center">
            <p class="section-subtitle">Y muchas más editoriales que se suman cada mes</p>
        </div>
    </div>
</section>

<!-- Preguntas frecuentes -->
<section class="faq bg-gray-50 py-20">
    <div class="container mx-auto px-6">
        <div class="container text-center">
            <h2 id="faq" class="section-title-ver-4">Preguntas frecuentes</h2>
            <p class="section-subtitle">Encuentra respuestas a las preguntas más comunes sobre nuestro servicio</p>
        </div>
        <div class="max-w-4xl mx-auto">
            <div class="faq-list space-y-4">
                <div class="faq-item">
                    <div class="faq-question p-6 cursor-pointer flex justify-between items-center">
                        <span class="question-hover font-medium text-lg text-black">¿Cómo funciona la
                            suscripción?</span>
                        <span class="faq-arrow text-gray-500 transition-transform duration-300">▼</span>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <div class="px-6 pb-6 text-gray-600">
                            <p>Cada mes recibirás un libro cuidadosamente seleccionado por nuestro equipo de expertos.
                                Los envíos se realizan los primeros días de cada mes directamente a tu domicilio.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question p-6 cursor-pointer flex justify-between items-center">
                        <span class="question-hover font-medium text-lg text-black">¿Puedo cancelar mi
                            suscripción?</span>
                        <span class="faq-arrow text-gray-500 transition-transform duration-300">▼</span>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <div class="px-6 pb-6 text-gray-600">
                            <p>Sí, puedes cancelar tu suscripción en cualquier momento sin penalizaciones. La
                                cancelación será efectiva al final del período de facturación actual.</p>
                        </div>
                        <!-- Botón para abrir modal -->
                        <div class="container contact-wrapper rounded-lg p-8 shadow-lg mt-12 flex justify-center">
                            <button id="show-form-cancel-btn" class="btn-cancelar-suscription">
                                Cancelar Suscripción
                            </button>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question p-6 cursor-pointer flex justify-between items-center">
                        <span class="question-hover font-medium text-lg text-black">¿Como actualizo mis datos?</span>
                        <span class="faq-arrow text-gray-500 transition-transform duration-300">▼</span>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <div class="px-6 pb-6 text-gray-600">
                            <p>Sí, puedes modificar tus datos personales en cualquier momento desde el siguiente boton
                            </p>
                        </div>
                        <!-- Botón para abrir modal -->
                        <div class="container contact-wrapper rounded-lg p-8 shadow-lg mt-12 flex justify-center">
                            <button class="btn-editar-datos">
                                Modificar datos
                            </button>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question p-6 cursor-pointer flex justify-between items-center">
                        <span class="question-hover font-medium text-lg text-black">¿Qué tipo de libros recibiré?</span>
                        <span class="faq-arrow text-gray-500 transition-transform duration-300">▼</span>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <div class="px-6 pb-6 text-gray-600">
                            <p>Seleccionamos libros contemporáneos de diferentes géneros: ficción, no ficción, novelas,
                                ensayos, biografías y más. Cada libro es una cuidadosa selección de novedades y títulos
                                destacados.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question p-6 cursor-pointer flex justify-between items-center">
                        <span class="question-hover font-medium text-lg text-black">¿Cuánto tiempo tarda en llegar mi
                            pedido?</span>
                        <span class="faq-arrow text-gray-500 transition-transform duration-300">▼</span>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <div class="px-6 pb-6 text-gray-600">
                            <p>Los envíos dentro de México tardan entre 3-7 días hábiles. Todos nuestros envíos incluyen
                                número de seguimiento para que puedas rastrear tu paquete.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question p-6 cursor-pointer flex justify-between items-center">
                        <span class="question-hover font-medium text-lg text-black">¿Puedo elegir los libros que
                            recibo?</span>
                        <span class="faq-arrow text-gray-500 transition-transform duration-300">▼</span>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <div class="px-6 pb-6 text-gray-600">
                            <p>Nuestro modelo se basa en la sorpresa y el descubrimiento. Nuestro equipo selecciona cada
                                libro pensando en ofrecer variedad y calidad, pero no es posible elegir títulos
                                específicos.</p>
                        </div>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question p-6 cursor-pointer flex justify-between items-center">
                        <span class="question-hover font-medium text-lg text-black">¿Qué pasa si no me gusta el libro
                            que recibí?</span>
                        <span class="faq-arrow text-gray-500 transition-transform duration-300">▼</span>
                    </div>
                    <div class="faq-answer max-h-0 overflow-hidden transition-all duration-300">
                        <div class="px-6 pb-6 text-gray-600">
                            <p>Ofrecemos garantía de satisfacción. Si no estás completamente satisfecho con tu
                                selección, contáctanos y encontraremos una solución.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contacto -->
<section class="contact-section py-20">
    <div class="container mx-auto px-6">
        <div class="container text-center mb-12">
            <h2 id="contacto" class="section-title-ver-4">Contáctanos</h2>
            <p class="section-subtitle">¿Tienes alguna pregunta? Estamos aquí para ayudarte en tu aventura literaria</p>
        </div>
    </div>
    <div class="container contact-wrapper grid lg:grid-cols-1 gap-12 rounded-lg p-8 shadow-lg">
        <!-- Formulario de contacto -->
        <div class="contact-form-box contact-form-area space-y-6 rounded-lg p-6">
            <div class="container text-center">
                <h3 class="contact-subtitles-ver-4">Envíanos un mensaje</h3>
                <p class="section-subtitle">Te responderemos lo antes posible</p>
            </div>

            <form class="contact-form space-y-6">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="contact-section-subtitle-form">Nombre*</label>
                        <input type="text" id="name" name="name" placeholder="Tu nombre" required class="form-input">
                    </div>
                    <div class="form-group">
                        <label for="email" class="contact-section-subtitle-form">Email*</label>
                        <input type="email" id="email" name="email" placeholder="tu@email.com" required
                            class="form-input">
                    </div>
                </div>

                <div class="form-group">
                    <label for="asunto" class="contact-section-subtitle-form">Asunto*</label>
                    <input type="text" id="asunto" name="asunto" placeholder="¿En qué podemos ayudarte?" required
                        class="form-input">
                </div>

                <div class="form-group">
                    <label for="message" class="contact-section-subtitle-form">Mensaje*</label>
                    <textarea id="message" name="message" rows="5" required
                        placeholder="Cuéntanos más detalle sobre tu consulta..." class="form-input"></textarea>
                </div>

                <button type="submit" class="contact-button" id="contact-submit-btn">
                    <i class="fa-regular fa-message"></i> <span id="btn-text">Enviar mensaje</span>
                </button>

                <p class="highlight-text-description text-center">* Campos obligatorios - Respetamos tu privacidad</p>
            </form>
        </div>
    </div>
</section>

<!-- Modal de cancelacion -->
<div id="cancel-modal">
    <div class="modal-cancel-content">
        <button id="modal-cancel-close" class="modal-cancel-close-btn">&times;</button>
        <div class="modal-cancel-header">
            <div class="modal-cancel-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="contact-subtitles-ver-4 text-center">Cancela tu suscripción</h3>
            <p class="section-subtitle text-center">
                Ingresa tu correo para recibir el correo de confirmación.
            </p>
        </div>

        <form id="cancel-form">
            <div class="cancel-form-group">
                <label for="gmail" class="contact-section-subtitle-form">Correo electrónico</label>
                <input type="email" id="gmail" name="gmail" placeholder="tu@email.com" required class="form-input">
            </div>
            <button type="submit" class="contact-cancel-button" id="gmail-submit-btn">
                <i class="fa-regular fa-envelope"></i>
                <span>Enviar correo de cancelación</span>
            </button>
        </form>
    </div>
</div>

<!-- Modal de modificar email -->
<div id="edit-modal">
    <div class="modal-edit-content">
        <!-- Botón de cerrar -->
        <button id="modal-edit-close" class="modal-edit-close-btn">&times;</button>

        <!-- Encabezado del modal -->
        <div class="modal-edit-header">
            <div class="modal-edit-icon">
                <i class="fas fa-user-edit"></i>
            </div>
            <h3 class="contact-subtitles-ver-4 text-center">Modifica tus datos</h3>
            <p class="section-subtitle text-center">
                Ingresa tu correo electrónico para modificar tus datos.
            </p>
        </div>

        <!-- Formulario de edición -->
        <form id="edit-form">
            <div class="edit-form-group">
                <label for="edit-email" class="contact-section-subtitle-form">Correo electrónico</label>
                <input type="email" id="edit-email" name="email" placeholder="Ejemplo@gmail.com" required class="form-input">
            </div>

            <button type="submit" class="contact-edit-button" id="edit-submit-btn">
                <i class="fa-solid fa-file-pen"></i>
                <span>Modificar datos</span>
            </button>
        </form>
    </div>
</div>



<div class="social-box">
    <div class="container text-center">
        <p class="social-section">Siguenos en nuestras redes, queremos saber de ti 📚</p>
    </div>
    <div class="social-links">
        <a href="https://www.instagram.com/librostellegan/?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw%3D%3D#"
            class="social-link" aria-label="Instagram">
            <i class="fab fa-instagram"></i>
        </a>
        <!--
            <a href="#" class="social-link" aria-label="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#" class="social-link" aria-label="Tik Tok">
                <i class="fab fa-tiktok"></i>
            </a>
            -->
    </div>
</div>
</section>