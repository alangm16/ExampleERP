
<!-- Start Page Banner Area -->
<div class="page-banner-with-full-image item-bg4">
    <div class="container">
        <div class="page-banner-content-two">
            <h2>Registrate</h2>
            <ul>
                <li>
                    <a href="index.html">Inicio</a>
                </li>
                <li>Registrate</li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Banner Area -->

<!-- Start Register Area -->
<section class="register-area ptb-100">
    <div class="container" id="registrar">
        <div class="register-form">
            <h2>Registrate</h2>
            <form>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" v-model.trim="cliente.NOMBRE" class="form-control" placeholder="Escribe tu nombre">
                </div>
                <div class="form-group">
                    <label>Fecha de nacimiento</label>
                    <input type="date" v-model="cliente.FECHA_DE_NACIMIENTO" class="form-control" placeholder="Email">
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
                    <label>Email</label>
                    <input type="text" v-model.trim="cliente.EMAIL" class="form-control" placeholder="Escribe tu email">
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" v-model.trim="cliente.TELEFONO" class="form-control" placeholder="Escribe tu teléfono">
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" v-model.trim="cliente.PASSWORD" class="form-control" placeholder="Escribe tu contraseña">
                </div>
                <p class="description">Es necesario que la contraseña tenga al menos 8 caracteres, una letra mayúscula, una letra minúscula, un número y un caracter especial de los siguientes: $@!%*?&</p>
                <button type="button" @click="registrarUsuario">Registrar Cuenta</button>
            </form>
        </div>
    </div>
</section>
<!-- End Register Area -->
