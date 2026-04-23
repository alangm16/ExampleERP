<div id="mailReset" class="account-pages my-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6 col-xl-4">
        <div class="card">
          <div class="card-body p-4">

            <div class="text-center mb-4">
              <h4 class="text-uppercase mt-0 mb-3">Recuperar contraseña</h4>
              <p class="text-muted mb-0 font-13">
                Ingresa la dirección de tu correo elecrónico y te enviaremos un email con un link para recuperar tu contraseña.
              </p>
            </div>

            <div class="login-form">
              <div class="recuperar">
                <label for="password1">Email:</label>
                <input class="recuinput" type="text" placeholder="e-mail" v-model="correo">
                <div style="text-align: right;">
                  <button class="btn btn-primary" @click="recuperar()">Recuperar</button>
                </div>
              </div>
            </div>

          </div> <!-- end card-body -->
        </div>
        <!-- end card -->
        <!-- end row -->
      </div> <!-- end col -->
    </div>
    <!-- end row -->
  </div>
  <!-- end container -->
</div>