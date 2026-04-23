<style>
    .titulo-inicio {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-left: 20px;
    }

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
        fill: none;
    }

    .dark .titulo-inicio svg * {
        stroke: #f2efe6;
        fill: none;
    }

    .titulo-inicio h1 {
        margin: 0;
        padding: 0;
    }

    @media (max-width: 600px) {
        .titulo-inicio svg {
            width: 19px !important;
            height: 19px !important;
            transform: translateY(14px)!important;
        }
    }
</style>
  <main>
  <div class="todo">
    <div class="todo-faq">
      <div class="perfil-titulo" style="z-index: 2;">
        <div class="titulo-inicio">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-helpcircle">
                <circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><path d="M12 17h.01"></path>
            </svg>
            <h1>Preguntas frecuentes<span>.</span></h1>
        </div>
        <div class="perfil-separador"></div>
      </div>

      <?php include_once $ref_rel . "menu-lateral.php"; ?>

      <section class="main-articulos" id="appFaq">
  <div class="dp-container">
    <div @click="volver" class="titlo-faq">
      Preguntas realizadas frecuentemente
    </div>
    <p class="t-faq">
      Encuentra respuestas a las preguntas más comunes sobre Blogui.
    </p>

    <div class="contenedor-preguntas">
      <div v-if="faqs.length > 0">
        <div v-for="(faq, index) in faqs" :key="faq.ID" class="faq-item">
        
          <div
            class="faq-pregunta"
            @click="toggle(index)"
            :class="{ activo: faq.abierto }"
          >
            {{ faq.PREGUNTA }}
            <span :class="['flecha', { abierto: faq.abierto }]">▼</span>
          </div>

          <transition name="desplegar">
            <div v-if="faq.abierto">
              <p class="T-Respuesta">{{ faq.RESPUESTA }}</p>
              <p class="T-Respuesta" v-if="faq.LINK_EXTERNO">
                Puedes revisar más a fondo haciendo click
                <a :href="faq.LINK_EXTERNO" target="_blank" class="T-Link">aquí</a>.
              </p>
            </div>
          </transition>

          <div class="separador-faq" v-if="index < faqs.length - 1"></div>
        </div>
      </div>

      <div v-else>
        <p>No se encontraron preguntas frecuentes.</p>
      </div>
    </div>
  </div>
</section>

</div>
    </div>
  </main>