<main>
    <section class="d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 1vh); background-image: url(<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["banner-imagen"][0]; ?>); background-size: cover; background-position: center;">
        <div class="container" id="vue-content">
            <div class="row justify-content-center">
                <div class="col-lg-6 container mt-7 pt-7">
                    <div class="card shadow">
                        <div class="card-body mb-5">
                                <div class="mb-2 text-left">
                                    <h4>Registro</h4>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-1">
                                        <label for="nombre" class="form-label">Nombres <span class="text-danger"> *</span></label>
                                        <input type="text" id="nombre" name="nombre" class="form-control" required v-model="nombre">
                                    </div>
                                    <div class="col-md-6 mb-1">
                                        <label for="apellidos" class="form-label">Apellidos <span class="text-danger"> *</span></label>
                                        <input type="text" id="apellidos" name="apellidos" class="form-control" required v-model="apellidos">
                                    </div>
                                </div>
                                <div class="row">
                                    <!-- <div class="col-md-6 mb-1">
                                        <label for="usuario" class="form-label">Usuario <span class="text-danger"> *</span></label>
                                        <input type="text" id="usuario" name="usuario" class="form-control" required v-model="usuario">
                                    </div> -->
                                    <div class="col-md-6 mb-1">
                                        <label for="email" class="form-label">Correo electrónico <span class="text-danger"> *</span></label>
                                        <input type="email" id="email" name="email" class="form-control" required v-model="email">
                                    </div>
                                    <div class="col-md-6 mb-1">
                                        <label for="telefono" class="form-label">Teléfono <span class="text-danger"> *</span></label>
                                        <input type="text" id="telefono" name="telefono" class="form-control" required v-model="telefono">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="password" class="form-label">Contraseña <span class="text-danger"> *</span></label>
                                        <input type="password" id="password" name="password" class="form-control" required v-model="password">
                                    </div>
                                </div>
                            <div class="text-center mb-2">
                                <button @click="guardar_usuario()" class="c-btn rounded-pill mt-2 text-center">CONTINUAR</button>
                            </div>
                                
                            <div class="text-center">
                                <p class="mb-1">¿Ya tienes una cuenta?</p>
                                <button type="button" onclick="window.location.href='./login'" class="btn custom-btn w-20 rounded-pill mt-2 text-center">Inicia Sesión</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.c-btn{
    background-color: #007bff;
    width: 30%;
    color: #fff;
}
.c-btn:hover{
    background-color: #083abf;
    color: #fff;
}
.btn ,
.c-btn{
    padding: 10px 20px;
    border-radius: 5px;
    text-align: center;
    border: none;
}
.btn-primary {
    background-color: #007bff;
    color: #fff;
}
.btn-secondary {
    background-color: #6c757d;
    color: #fff;
}
.custom-btn {
    background-color: #ffffff; 
    border: 1px solid #007bff; 
    color: #007bff; 
    padding: 10px 20px;
    border-radius: 25px;
}
.custom-btn:hover {
    background-color: #f2f2f2; 
    border-color: #007bff;
    color: #007bff; 
}
@media screen and (max-width:700px){   
.c-btn{
    width: 50%;
}
}
</style>
