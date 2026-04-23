<body id="pagina-registro">
  <h2 class="mt-5">Únete a la comunidad Maurten</h2>
  
  <div class="container-reg mt-5 mb-5 " id="vue-registro-maurten">
    <div class="left d-flex flex-column justify-content-center align-items-center">
      <p>Regístrate, y obtén un 10% de descuento al hacer tu primera compra.</p>
      
      <p>Al ser parte de nuestro programa de lealtad tendrás acceso a promociones especiales a las que nadie más tiene acceso.</p>
    </div>

    <div class="right">
      <form id="registro-form" @submit.prevent="nuevo_prospecto">
        <div class="name-row">
            <div class="input-group">
                <label class="required">Nombre:</label>
                <input type="text" v-model="nombre" required>
            </div>

            <div class="input-group">
                <label class="required">Apellidos:</label>
                <input type="text" v-model="apellidos" required>
            </div>
        </div>

        <div class="email-row">
            <div class="input-group">
                <label class="required">Correo electrónico:</label>
                <input type="email" v-model="correo" required>
            </div>

            <div class="input-group">
                <label class="required">Celular:</label>
                <input type="text" v-model="celular" required>
            </div>
        </div>

        <label class="required" for="estado">Estado</label>
        <select v-model="estado" required>
            <option value="">-- Seleccione --</option>
            <option v-for="estado in estadosMexico" :key="estado" :value="estado">
            {{ estado }}
            </option>
        </select>
        <!-- <span class="error-message">Completa este campo obligatorio.</span> -->

        <label class="required" for="razon">¿Cómo te enteraste de Maurten.mx?</label>
        <select v-model="razon" required>
          <option value="" disabled>-- Seleccione --</option>
          <option v-for="razon in razones" :key="razon" :value="razon">
            {{ razon }}
          </option>
        </select>

        <p class="note">
       <a href="./inicio">maurten.mx</a> necesita la información de contacto que nos proporcionas para contactarte acerca de nuestros productos y servicios. Puedes cancelar la recepción de estas comunicaciones en cualquier momento. Para obtener más información sobre cómo cancelar la recepción de comunicaciones, así como sobre nuestras prácticas de privacidad y cómo nos comprometemos a proteger y respetar tu privacidad, revisa nuestra <a href="https://maurten.mx/aviso-de-privacidad/">Política de privacidad</a>.
        </p>

      <button type="submit" class="submit-btn">Enviar</button>
      </form>
    </div>
  </div>
</body>