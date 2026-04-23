
<!-- Start Page Banner Area -->
<div class="page-banner-with-full-image item-bg4">
    <div class="container">
        <div class="page-banner-content-two">
            <h2>Registrar entrenador</h2>
            <ul>
                <li>
                    <a href="index.html">Inicio</a>
                </li>
                <li>Registrar entrenador</li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Banner Area -->

<!-- Start Register Area -->
<section class="register-area ptb-100">
    <div class="container" id="registrar">
        <div class="register-form">
            <h2>Registro</h2>
            <form>
                <div class="form-group">
                    <label>Selecciona un entrenador</label>
                    <select id="selectEntrenador" v-model="entrenador_seleccionado" class="form-control register__select">
                        <option value="0" disabled>-- Selecciona una opción --</option>
                        <option v-for="(entrenador, index) in entrenadores" :value="entrenador.EMAIL">{{entrenador.NOMBRE}}</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Fecha de nacimiento</label>
                    <input type="date" v-model="entrenador.FECHA_DE_NACIMIENTO" class="form-control" placeholder="Email">
                </div>
                <div class="form-group">
                    <label>Género</label>
                    <select id="selectGenero2" class="form-control register__select">
                        <option selected disabled>-- Selecciona una opción --</option>
                        <option value="H">Hombre</option>
                        <option value="M">Mujer</option>
                        <option value="I">Prefiero no contestar</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" v-model.trim="entrenador.PASSWORD" class="form-control" placeholder="Escribe tu contraseña">
                </div>
                <p class="description">Es necesario que la contraseña tenga al menos 8 caracteres, una letra mayúscula, una letra minúscula, un número y un caracter especial de los siguientes: $@!%*?&</p>
                <button type="button" @click="registrarUsuario" :disabled="sinEntrenadores">Registrar Cuenta</button>
            </form>
        </div>
    </div>
</section>
<!-- End Register Area -->
