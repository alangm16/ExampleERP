<style scoped>
    .accordion-header {
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #000;
        border-radius: 5px;
        width: 320px;
    }

    .accordion-header:hover {
        cursor: default;
    }

    .accordion-header h4 {
        cursor: auto;
    }

    .btnToggleAcordeon {
        cursor: pointer;
    }

    .accordion-body {
        padding: 10px;
        border: 1px solid #ddd;
        color: #000;
        border-top: none;
        border-radius: 0 0 5px 5px;
        margin-left: 65px;
        background-color: white;
    }

    a:hover {
        color: #4977ce;
    }

    :root {
        --primary-color: #01276f;
        --secondary-color: #00A7E1;
    }

    body {
        background-color: #fff;
    }

    .profile-section {
        background-color: var(--primary-color);
        color: white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .requirements-section {
        background-color: var(--secondary-color);
    }

    .profile-image {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 4px solid var(--secondary-color);
    }

    .contact-btn {
        border-color: var(--secondary-color);
        color: var(--secondary-color);
    }

    .contact-btn:hover {
        background-color: var(--secondary-color);
        color: white;
    }

    .requirement-card {
        transition: transform 0.3s ease;
    }

    .requirement-card:hover {
        transform: translateY(-5px);
    }

    .requirement-icon {
        color: var(--secondary-color);
        font-size: 2rem;
    }

    .card-btn {
        cursor: pointer;
    }

    .dropzone {
        border: 2px dashed #00A7E1 !important;
        border-radius: 5px !important;
        background-color: #fff !important;
        min-height: 150px !important;
        padding: 20px !important;
        text-align: center !important;
        cursor: pointer !important;
        margin-bottom: 20px !important;
        transition: all 0.3s ease !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
    }

    .dropzone:hover {
        background-color: #f8f9fa !important;
    }

    .dropzone-item {
        display: flex !important;
        align-items: center !important;
        margin-bottom: 0.5rem !important;
        padding: 0.5rem !important;
        background-color: #f8f9fa !important;
        border-radius: 4px !important;
        border: 1px solid #e9ecef !important;
    }

    .dropzone-file {
        flex-grow: 1 !important;
        overflow: hidden !important;
    }

    .dropzone-progress {
        flex-basis: 30% !important;
        padding: 0 0.5rem !important;
    }

    .progress {
        height: 0.5rem !important;
        border-radius: 0.25rem !important;
        background-color: #e9ecef !important;
    }

    .progress-bar {
        height: 100% !important;
        border-radius: 0.25rem !important;
        background-color: #00A7E1 !important;
    }

    .dropzone-toolbar {
        margin-left: 0.5rem !important;
    }

    .dropzone-delete {
        color: #dc3545 !important;
        cursor: pointer !important;
        padding: 0.25rem !important;
    }

    .dropzone-delete:hover {
        color: #c82333 !important;
    }

    .dropzone {
        border: 2px dashed #00A7E1;
        border-radius: 5px;
        background-color: #fff;
        min-height: 150px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .dropzone:hover {
        background-color: #f8f9fa;
    }

    .dropzone-msg {
        margin: 2rem 0;
        color: #01276f;
    }

    .dropzone-msg-title {
        font-weight: 500;
        font-size: 1.2rem;
    }

    .dropzone-msg-desc {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .dropzone-upload-icon {
        font-size: 3rem;
        color: #00A7E1;
        margin-bottom: 0.5rem;
    }

    .dropzone-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start;
        width: 100%;
    }

    .dropzone-grid-item {
        width: 120px;
        margin: 10px;
        position: relative;
    }

    .dropzone-grid-preview {
        background-color: #f8f9fa;
        border-radius: 4px;
        padding: 15px;
        height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px solid #e9ecef;
        position: relative;
    }

    .dropzone-grid-icon {
        font-size: 2.5rem;
        color: #00A7E1;
        margin-bottom: 5px;
    }

    .dropzone-grid-info {
        width: 100%;
        text-align: center;
    }

    .dropzone-grid-size {
        font-size: 0.8rem;
        color: #6c757d;
    }

    .dropzone-grid-filename {
        width: 100% !important;
        display: block !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
        font-size: 10px !important;
        max-width: 140px !important;
        text-align: center !important;
        margin: 0 auto !important;
        padding: 0 5px !important;
    }

    .dropzone-grid-delete {
        position: absolute;
        top: -5px;
        right: -5px;
        background-color: #fff;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #dc3545;
        font-size: 0.75rem;
        cursor: pointer;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
    }

    .dropzone-grid-delete:hover {
        background-color: #dc3545;
        color: #fff;
    }

    .dropzone-error {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background-color: rgba(220, 53, 69, 0.8);
        color: #fff;
        padding: 2px 4px;
        font-size: 0.7rem;
        text-align: center;
        border-radius: 0 0 4px 4px;
    }

    .dropzone-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4px;
    }

    .progress {
        height: 100%;
        background-color: #e9ecef;
        border-radius: 0 0 4px 4px;
        overflow: hidden;
    }

    .progress-bar {
        height: 100%;
        background-color: #00A7E1;
    }

    .dropzone-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 15px;
    }

    .dropzone-grid-item,
    .dropzone-grid-add {
        width: 120px;
        height: 130px;
        margin: 5px;
        position: relative;
    }

    .dropzone-grid-preview {
        background-color: #f8f9fa;
        border-radius: 4px;
        padding: 15px;
        height: 130px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px solid #e9ecef;
        position: relative;
    }

    .dropzone-grid-icon {
        font-size: 2.5rem;
        color: #01276f !important;
        margin-bottom: 5px;
    }

    .dropzone-add-more {
        border: 2px dashed #00A7E1;
        background-color: #f0f9ff;
        cursor: pointer;
        height: 130px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .dropzone-add-more:hover {
        background-color: #e6f4fb;
    }

    .dropzone-grid-filename {
        width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 0.8rem;
        color: #01276f;
        margin-top: 5px;
        text-align: center;
    }

    .dropzone-grid-delete {
        position: absolute;
        top: -8px;
        right: -8px;
        background-color: #fff;
        border-radius: 50%;
        width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #dc3545;
        font-size: 14px;
        cursor: pointer;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
    }

    .dropzone-grid-delete:hover {
        background-color: #dc3545;
        color: #fff;
    }


    .archivo-excede-limite {
        background-color: #dc3545;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        text-align: center;
    }
</style>

<main>

    <!-- breadcrumb-area-start -->
    <div class="breadcrumb-area pt-60 pb-60">
        <div class="container">
            <div class="js-slick-carousel u-slick">
                <div class="js-slide">
                    <div class="col-xl-12">
                        <div class="breadcrumb-wrapper pt-5" data-scs-animation-in="fadeInUp" data-scs-animation-delay="200" style="height: 180px; width:450px;">
                            <div class="breadcrumb-text">
                                <h2 style="font-size: 3rem;">Contacto</h2>
                            </div>
                            <ul class="breadcrumb-menu mb-2" data-scs-animation-in="fadeInUp" data-scs-animation-delay="500">
                                <li><a href="index.html">Inicio</a></li>
                                <li><span>contacto</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area-end -->

    <!-- contact-area-start -->
    <div class="contact-area pos-rel pt-100 pb-50" id="vue-content">
        <div class="shape d-none d-xl-block">
            <!--div class="shape-item con-01"><img src="<?php echo $ref_rel ?>assets/img/icon/sdsd.png" alt=""></div-->
        </div>
        <div class="container">
            <div class="row">
                <div class="container py-5">
                    <div class="row no-gutters rounded overflow-hidden shadow bg-primary-blue-ultra">
                        <div class="col-md-4 profile-section p-4 text-center">
                            <img src="assets/img/logo/Contacto.png" alt="Foto de perfil" class="rounded-circle profile-image mb-3" style="border: 0px;">
                            <h2 class="mb-2 text-white">¡Hola!</h2>
                            <p class="mb-3 text-white">¿Quieres ser<br>Nuestro Cliente?</p>
                            <a class="btn contact-btn text-white bg-primary-red-ultra brd-primary-red-ultra" href="https://wa.me/523328340338" target="_blank">¡Contáctame!</a>
                        </div>
                        <div class="col-md-8 requirements-section p-4" style="background-color: #EFEFEF">
                            <h2 class="text-white mb-4 text-primary-blue-ultra">Requisitos</h2>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="card requirement-card h-100">
                                        <div class="card-body card-btn d-flex align-items-center text-primary-blue-ultra" @click="mostrar_modal_requisitos('Formato de solicitud')">
                                            <i class="fas fa-id-card requirement-icon mr-3 text-primary-blue-ultra"></i>
                                            <span>Llena tu solicitud</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card requirement-card h-100">
                                        <div class="card-body card-btn d-flex align-items-center text-primary-blue-ultra" @click="mostrar_modal_requisitos('Aviso de funcionamiento')">
                                            <i class="fas fa-home requirement-icon mr-3 text-primary-blue-ultra"></i>
                                            <span>Aviso de funcionamiento</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card requirement-card h-100">
                                        <div class="card-body card-btn d-flex align-items-center text-primary-blue-ultra" @click="mostrar_modal_requisitos('Políticas Comerciales')">
                                            <i class="fas fa-file-alt requirement-icon mr-3 text-primary-blue-ultra"></i>
                                            <span>Nuestras políticas comerciales</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card requirement-card h-100">
                                        <div class="card-body card-btn d-flex align-items-center text-primary-blue-ultra" @click="mostrar_modal_requisitos('Comprobante de domicilio fiscal')">
                                            <i class="fas fa-receipt requirement-icon mr-3 text-primary-blue-ultra"></i>
                                            <span>Comprobante de domicilio fiscal</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card requirement-card h-100">
                                        <div class="card-body card-btn d-flex align-items-center text-primary-blue-ultra" @click="mostrar_modal_requisitos('Constancia de Situación Fiscal')">
                                            <i class="fas fa-file-contract requirement-icon mr-3 text-primary-blue-ultra"></i>
                                            <div>
                                                <span>Constancia de Situación Fiscal</span>
                                                <!-- <small class="d-block text-muted">(persona moral)</small> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card requirement-card h-100">
                                        <div class="card-body card-btn d-flex align-items-center text-primary-blue-ultra" @click="mostrar_modal_requisitos('Responsable sanitario')">
                                            <i class="fas fa-file-contract requirement-icon mr-3 text-primary-blue-ultra"></i>
                                            <div>
                                                <span>Responsable sanitario</span>
                                                <!-- <small class="d-block text-muted">(persona moral)</small> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card requirement-card h-100">
                                        <div class="card-body card-btn d-flex align-items-center text-primary-blue-ultra" @click="mostrar_modal_requisitos('Identificación Oficial')">
                                            <i class="fas fa-file-contract requirement-icon mr-3 text-primary-blue-ultra"></i>
                                            <div>
                                                <span>Identificación Oficial</span>
                                                <!-- <small class="d-block text-muted">(persona moral)</small> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="card requirement-card h-100">
                                        <div class="card-body card-btn d-flex align-items-center text-primary-blue-ultra" @click="mostrar_modal_requisitos('Acta constitutiva')">
                                            <i class="fas fa-file-contract requirement-icon mr-3 text-primary-blue-ultra"></i>
                                            <div>
                                                <span>Acta constitutiva</span>
                                                <!-- <small class="d-block text-muted">(persona moral)</small> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 px-0">
                    <div class="contact-address-wrapper mt-20 mb-30">
                        <div class="section-title mb-30">
                            <h2>Contáctanos</h2>
                            <p>Si deseas información más específica</p>
                        </div>
                        <ul class="contact-address-link">
                            <li>
                                <div class="contact-address-icon f-left mr-25">
                                    <i class="fa fa-map-marked-alt"></i>
                                </div>
                                <div class="contact-address-text">
                                    <span>Dirección</span>
                                    <h4> Av. Anillo Periférico Manuel Gómez Morín 2507-25<br>
                                        Parque Logístico Sinergia<br>
                                        Col. San Juan de Ocotán<br>
                                        C.P. 45019 Zapopan, Jalisco<br>
                                    </h4>
                                </div>
                            </li>
                            <li>
                                <div class="contact-address-icon f-left mr-25">
                                    <i class="fa fa-phone"></i>
                                </div>
                                <div class="contact-address-text">
                                    <span>Teléfono</span>
                                    <h4> 33 3618 6018</h4>
                                </div>
                            </li>
                            <li>
                                <div class="contact-address-icon f-left mr-25">
                                    <i class="far fa-envelope-open"></i>
                                </div>
                                <div class="contact-address-text">
                                    <span>Correo</span>
                                    <h4>ventas@medicinasultra.com</h4>
                                </div>
                            </li>
                            <li>
                                <div class="contact-address-icon f-left mr-25">
                                    <i class="fa fa-clock"></i>
                                </div>
                                <div class="contact-address-text">
                                    <span>Horarios</span>
                                    <h4>Lunes - Viernes, <br> 09 am - 06 pm</h4>
                                    <h4>Sábado, <br> 09 am - 02 pm</h4>
                                </div>
                            </li>
                            <!--li>
                            <div class="contact-address-icon f-left mr-25">
                                <i class="fas fa-check-circle"></i>
                            </div>

                            <div class="contact-address-text">
                                <span>Requisitos</span>

                                <div class="accordion-header">
                                    <h4>¡Lo que necesitas para ser cliente Ultra!</h4>
                                    <div @click="toggle_acordion" class="bg-white px-2 border border-1 border-secondary rounded btnToggleAcordeon">
                                        <i :class="acordeon_abierto ? 'fa fa-chevron-up' : 'fa fa-chevron-down'"></i>
                                    </div>
                                </div>
                            </div>
                            <div v-if="acordeon_abierto" class="accordion-body border-0">
                                <ul class="list-unstyled ps-3">
                                    <li style="margin-top: 0.5rem; margin-bottom: 0.125rem;">
                                        <span class="text-primary">●</span> 
                                        <a class="text-decoration-none" href="https://demo.clevercloudapp.com/repo//kubotix/archivos_ingresos/Solicitud_de_contado.pdf41498f71c1ac5841268a3dfcbeb356f9.pdf" download target="_blank">
                                            Solicitud de contado 
                                            <i class="fas fa-download ms-2"></i>
                                        </a> 
                                        <br>
                                        <span class="text-muted ms-4">(firmada con tinta azul)</span>
                                    </li>
                                    <li style="margin-bottom: 0.125rem;">
                                        <span class="text-primary">●</span> 
                                        <a class="text-decoration-none" href="https://demo.clevercloudapp.com/repo//kubotix/archivos_ingresos/Pol%C3%ADticas_comerciales.pdf0d87e73a91fb60d3bfe14d6c0e963536.pdf" download target="_blank">
                                            Políticas comerciales 
                                            <i class="fas fa-download ms-2"></i>
                                        </a> 
                                        <br>
                                        <span class="text-muted ms-4">(firmadas con tinta azul)</span>
                                    </li>
                                    <li style="margin-bottom: 0.125rem;">
                                        <span class="text-primary">●</span> RFC <br>
                                        <span class="text-muted ms-4">(situación fiscal actual 2025)</span>
                                    </li>
                                    <li style="margin-bottom: 0.125rem;">
                                        <span class="text-primary">●</span> INE del representante legal <br>
                                        <span class="text-muted ms-4">(vigente)</span>
                                    </li>
                                    <li style="margin-bottom: 0.125rem;">
                                        <span class="text-primary">●</span> Aviso de funcionamiento <br>
                                        <span class="text-muted ms-4">(trámite completo)</span>
                                    </li>
                                    <li style="margin-bottom: 0.125rem;">
                                        <span class="text-primary">●</span> Comprobante de domicilio fiscal <br>
                                        <span class="text-muted ms-4">(recibo de luz no mayor a 3 meses)</span>
                                    </li>
                                    <li style="margin-bottom: 0.125rem;">
                                        <span class="text-primary">●</span> Responsable sanitario <br>
                                        <span class="text-muted ms-4">(de requerirlo)</span>
                                    </li>
                                    <li style="margin-bottom: 0.125rem;">
                                        <span class="text-primary">●</span> Acta constitutiva <br>
                                        <span class="text-muted ms-4">(para persona moral)</span>
                                    </li>
                                </ul>
                            </div>
                        </li-->
                        </ul>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-8">
                    <!-- <div class="contact-img mb-30">
                    <img src="<?php echo $ref_rel ?>assets/img/bg/contact.jpg" alt="">
                </div> -->
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 offset-lg-3 offset-xl-3">
                            <div class="section-title text-center mb-65">
                                <h2>Envíanos un mensaje</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <form id="contacts-form" class="contacts-form" action="enviar" method="POST">
                                <div class="row">
                                    <div class="col-lg-4 col-md-12">
                                        <div class="contacts-icon contactss-name">
                                            <input type="text" id="nombre" name="nombre" placeholder="Nombre completo " v-model="nombre" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="contacts-icon contactss-email">
                                            <input type="email" id="email" name="email" placeholder="Correo electrónico " v-model="email" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="contacts-icon contactss-website">
                                            <input type="text" id="telefono" name="telefono" placeholder="Teléfono contacto" v-model="telefono" required>
                                        </div>
                                    </div>
                                    <!-- Sección de documentos requeridos -->
                                    <div class="col-lg-12 mt-4">
                                        <div id="kt_dropzone" class="dropzone">
                                        <input type="file" id="fileInput" ref="fileInput" multiple accept=".pdf,.docx,.doc,.xlsx,.xls,.jpg,.jpeg" style="display: none" @change="handleFileSelection">
                                            <div class="dropzone-msg dz-message needsclick" v-if="!files.length" @click="openFileDialog">
                                                <div class="dropzone-upload-icon">
                                                    <i class="fas fa-cloud-upload-alt" style="color: #01276f;"></i>
                                                </div>
                                                <h3 class="dropzone-msg-title">Arrastra archivos aquí o haz clic para cargar</h3>
                                                <span class="dropzone-msg-desc">Puedes subir documentos PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG</span>                                             
                                            </div>

                                            <div class="dropzone-grid" v-if="files.length > 0">
                                                <div class="dropzone-grid-item" v-if="files.length < 8" @click="openFileDialog">
                                                    <div class="dropzone-grid-preview dropzone-add-more">
                                                        <div class="dropzone-grid-icon">
                                                            <i class="fas fa-plus"></i>
                                                        </div>
                                                        <div class="dropzone-grid-filename">Añadir</div>
                                                    </div>
                                                </div>

                                                <div class="dropzone-grid-item" v-for="(file, index) in files" :key="index">
                                                    <div class="dropzone-grid-preview">
                                                        <div class="dropzone-grid-icon">
                                                            <i :class="getFileIcon(file.name)"></i>
                                                        </div>
                                                        <div class="dropzone-grid-info">
                                                            <div class="dropzone-grid-size">{{ formatFileSizeShort(file.size) }}</div>
                                                        </div>
                                                        <div class="dropzone-grid-filename" :title="file.name">{{ getShortFileName(file.name) }}</div>
                                                        <div class="dropzone-grid-delete" @click="removeFile(index)">
                                                            <i class="fas fa-times"></i>
                                                        </div>
                                                        <div class="archivo-excede-limite" v-if="file.error">{{ file.error }}</div>
                                                        <div class="dropzone-progress" v-if="file.progress !== 100 && !file.error">
                                                            <div class="progress">
                                                                <div class="progress-bar" role="progressbar" :style="'width: ' + file.progress + '%'"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Contador de archivos -->
                                            <div class="files-counter" v-if="files.length > 0">
                                                {{ files.length }} de 8 archivos
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="contacts-icon contactss-message">
                                            <textarea name="comments" id="comments" cols="30" rows="10" style="height:425px;" placeholder="Tus comentarios...." v-model="comments" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="contacts-form-button text-center">
                                            <button type="button" @click="enviar()" class="c-btn">
                                                Enviar mensaje <i class="far fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <!-- contact-area-end -->

    <!-- map-area-start -->
    <div class="map-area">
        <div class="map-wrapper">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3732.1110716260846!2d-103.4476931!3d20.705713799999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8428af711bd21a33%3A0x7460c60fc0dd3f2b!2sAv.%20Perif.%20Pte.%20Manuel%20G%C3%B3mez%20Morin%202507-25%2C%20San%20Juan%20de%20Ocot%C3%A1n%2C%2045019%20Zapopan%2C%20Jal.!5e0!3m2!1ses-419!2smx!4v1728435192101!5m2!1ses-419!2smx" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
        </div>
    </div>

    <!-- Modal-->
    <div class="modal fade" id="vue-modal-requisitos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title text-primary-blue-ultra" id="title-modal">Modal Title</h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body text-center">
                    <p id="requisito_info" class="text-primary-blue-ultra"></p>
                </div>
                <!-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold">Descargar</button>
            </div> -->
            </div>
        </div>
    </div>
    <!-- map-area-end -->

    <!-- contact-area-start -->
    <!-- <div class="contact-area pt-100 pb-100">

</div> -->
    <!-- contact-area-end -->

    <!-- instagram-area-start -->
    <!-- <div class="instagram-area pl-130 pr-130">
    <div class="container-fluid">
        <div class="row instagram-active">
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/01.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/02.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/03.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/04.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/05.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/06.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 p-0">
                <div class="instagram-wrapper">
                    <div class="instagram-img">
                        <a href="#"><img src="<?php echo $ref_rel ?>assets/img/instagram/01.jpg" alt="">
                            <div class="instagram-icon">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
    <!-- instagram-area-end -->

</main>