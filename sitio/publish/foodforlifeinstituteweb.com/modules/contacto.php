<!-- CONTACTO -->
<div class="main-wrapper">

    <!--Contacto Section Start-->
    <div id="SecContacto">

        <!-- Form contacto Section Start -->
        <div class="section contacto-form-section">
            <div class="container">
                <div class="row">
                    <div class="col-left apartado-info">
                        <h2 class="visiontit h-title color-letras-active mb-3 mt-4"> Contáctanos</h2>
                        <p class="color-letras p-parrafo">Si estás buscando formarte con nosotros o
                            quieres proponer una colaboración,
                            escribenos. Nos encantará saber más de ti
                            y explorar posibilidades juntos.</p>
                        <div class="img-contact mt-4">
                            <img src="<?php echo $ref_rel; ?>assets/images/contact/_DSC3565.jpg" alt="Contacto">
                        </div>
                    </div>
                    <div class="col-right">
                        <!-- Formulario de contacto -->
                        <div class="bg-form-contacto" id="vue-content">
                            <form @submit="enviar_mensaje" class="form-c-cuerpo">
                                <div class="form-row mb-not-gap">
                                    <div class="form-group apartado-info">
                                        <label class="txt-title" for="contact-name">Nombre completo</label>
                                        <input id="contact-name" type="text" name="name" ref="contactName" class="input-form">
                                    </div>
                                    <div class="form-group apartado-info">
                                        <div class="title-apartado">
                                            <label class="txt-title" for="contact-phone">Teléfono</label>
                                        </div>
                                        <div class="input-group-tel">
                                            <div class="apartado-input">
                                                <div class="flex-tel">
                                                    <div class="dp-lada">
                                                        <div class="btn-des-lada" id="toggleMenu">
                                                            <div class="op-selec">
                                                                <div v-if="paisSelec" class="lada-selec">
                                                                    <img class="flag-pais" v-if="paisSelec" :src="'https://flagcdn.com/h40/' + paisSelec.codigo.toLowerCase() + '.png'" alt="Bandera" v-show="paisSelec">
                                                                    <span class="lada-pais" v-if="paisSelec">{{ paisSelec.paisLada }}</span>
                                                                </div>
                                                                <span v-else class="">---</span>
                                                            </div>
                                                            <div class="icon-dp"><i id="icon-despliega" class="fa-solid fa-angle-down"></i></div>
                                                        </div>
                                                    <div id="menuListLadas" class="collapse menu-list-ladas">
                                                        <div class="search-container">
                                                            <input type="text" v-model="busqueda" placeholder="Buscar país..." class="search-input">
                                                        </div>
                                                        <div v-if="isLoading" class="loading-text">
                                                            Cargando países...
                                                        </div>
                                                        <div v-else-if="error" class="error-text">
                                                            {{ error }}
                                                        </div>
                                                        <ul class="custom-list" v-else>
                                                            <li class="op-lada" v-for="(paisInfo, index) in paisesFiltrados" :key="paisInfo.id" @click="selectPais(paisInfo)"
                                                                :class="{ 'selected-pais-lada': paisSelec && paisSelec.id === paisInfo.id }">
                                                                <img class="flag-pais" :src="'https://flagcdn.com/h40/' + paisInfo.codigo.toLowerCase() + '.png'":alt="'Bandera de ' + paisInfo.paisNombre">
                                                                <span class="lada-pais">({{ paisInfo.paisLada }})</span>
                                                                <span class="nombre-pais">{{ paisInfo.paisNombre }}</span>
                                                            </li>
                                                            <li v-if="paisesFiltrados.length === 0 && !isLoading" class="no-results">
                                                                No se encontraron países
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    </div>
                                                    <input class="input-tel-form"  id="contact-phone" type="text" name="phone" ref="contactPhone" @keypress="validar_telefono" @input="limpiar_telefono" @paste.prevent="$event.clipboardData.getData('Text').replace(/\D/g, '') && ($event.target.value = $event.clipboardData.getData('Text').replace(/\D/g, ''))" inputmode="numeric" pattern="[0-9]*" maxlength="10">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row apartado-info">
                                    <div class="form-group title-apartado w-100">
                                        <label class="txt-title" for="contact-email">Correo electrónico</label>
                                        <input id="contact-email" type="email" name="email" ref="contactEmail" class="input-form">
                                    </div>
                                </div>
                                <div class="form-row apartado-info">
                                    <div class="form-group title-apartado w-100">
                                        <label class="txt-title" for="contact-message">Comentarios</label>
                                        <textarea id="contact-message" name="message" ref="contactMessage" class="input-form textarea-form"></textarea>
                                    </div>
                                </div>
                                <div class="form-row apartado-btn center">
                                        <button type="submit" class="btn-enviar-form">Enviar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Form contacto Section End-->
    </div>
    <!--Contacto Section End-->
</div>