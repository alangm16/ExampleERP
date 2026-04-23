
<!-- Start Page Banner Area -->
<div class="page-banner-with-full-image item-bg3">
    <div class="container">
        <div class="page-banner-content-two">
            <h2>Inicia Sesión</h2>
            <ul>
                <li>
                    <a href="index.html">Inicio</a>
                </li>
                <li>Inicia Sesión</li>
            </ul>
        </div>
    </div>
</div>
<!-- End Page Banner Area -->

<!-- Start Login Area -->
<section class="login-area ptb-100">
    <div class="container">
        <div class="login-form">
            <h2>Inicia Sesión</h2>
            <form id="loginForm" method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" class="form-control" placeholder="Ingresa tu Email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Contraseña</label>
                    <input type="password" class="form-control" placeholder="Ingresa tu contraseña" id="password" name="password" required>
                </div>
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6 col-sm-6">

                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 lost-your-password">
                        <a href="#" class="lost-your-password">¿Olvidaste tu contraseña?</a>
                    </div>
                </div>
                <button type="submit" name="login" value="login">Iniciar Sesión</button>
            </form>
        </div>
        <div class="login-form-register">
            <p class="login-form-register__text">¿Aún no tienes cuenta? <a class="login-form-register__vinculo" href="<?=$ref_rel;?>registrar-cuenta">Registrate</a></p>
        </div>
        <?php if($mensaje_error != ""): ?>
            <script type="text/javascript">                    
                Swal.fire({
                    title: "Atención!",
                    text: "<?php echo $mensaje_error; ?>",
                    icon: "error",
                    comfirmButtonText: "Ok",
                }).then(result => {
                    if (result.value) {
                        window.location = "./login";
                    }
                })
            </script>
        <?php endif; ?>
    </div>
</section>
<!-- End Login Area -->

<style>
    .nice-select.swal2-select {
        display: none;
    }
</style>
