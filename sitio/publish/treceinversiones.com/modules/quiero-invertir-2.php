
<style type="text/css">
   label{
        color: white;
        font-weight: 600;
        font-size: 15px;
        letter-spacing: 1px;
   }
   input[type="text"]{
        background-color: #ffffff;
        border-color: #e8e8e8;
        padding: 4px 12px;
        border: 0px;
   }
   p{
        color: #ffffff;
   }
   .form-control-custom{
        margin-bottom: 17px;
   }
   .form-control-custom label{
        margin-bottom: 8px;
   }
   .button-custom{
        height: 40px;
        width: 100%;
        background-color: #B1964D;
        border: 0px;
        transition: 0.3s;
   }
   .button-custom:hover{
        background-color: #000000;
   }
   .button-custom span{
        color: #ffffff;
        font-weight: bold;
   }
   .form-content-custom{
    margin-bottom: 34px;
   }
   .form-content-custom b{
        color: #B69C57;
        font-size: 65px;
   }
   .form-container{
    padding:55px
   }
</style>
<section style="background-image: url(assets/images/quiero-invertir-fondo.jpg); background-position: center center; margin-top: 17vh !important;">
    <div style="background-color: #231F1FC7; padding: 100px 0px 100px 0px;">
        <div class="container">
            <div class="row">
                <div class="col" style="padding: 0% 10% 0% 0%;">
                    <h1 class="form-content-custom" style="">
                        <b>Invierte y vive de tus rendimientos</b>
                    </h1>
                    <p class="form-content-custom" style="line-height: 2.1;">
                        En Trece Inversiones nos dimos la tarea de crear una plataforma innovadora para crecer el capital de nuestros clientes de manera exponencial, sin las limitaciones de invertir altas sumas de dinero individualmente.
                    </p>
                    <iframe width="462" height="315" src="https://www.youtube.com/embed/7ptl36J-W1I" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="col d-flex flex-column form-container">
                    <div class="d-flex flex-column form-control-custom">
                        <label for="e-mail-input">CORREO ELECTRÓNICO</label>
                        <input type="text" name="e-mail-input" placeholder="contacto@treceinversiones.com">
                    </div>
                    <div class="row form-control-custom">
                        <div class="col d-flex flex-column">
                            <label for="nombre-input">NOMBRE</label>
                            <input type="text" name="nombre-input" placeholder="Nombre">
                        </div>
                        <div class="col d-flex flex-column">
                            <label for="apellido-input">APELLIDO</label>
                            <input type="text" name="apellido-input" placeholder="Apellido">
                        </div>
                    </div>
                    <div class="row form-control-custom">
                        <div class="col">
                            <label for="monto-input">MONTO A INVERTIR</label>
                            <input type="text" name="monto-input" placeholder="$">
                        </div>
                        <div class="col form-control-custom">
                            <p style="font-size: 15px;font-weight: 600;letter-spacing: 1px;">¿CÓMO QUIERES REUNIRTE?</p>
                            <div>
                                <div>
                                    <input type="radio" id="zoom-radio" name="zoom-radio" value="zoom">
                                    <label for="zoom-radio">Zoom</label>
                                </div>
                                <div>
                                    <input type="radio" id="oficinas-radio" name="oficinas-radio" value="oficinas">
                                    <label for="oficinas-radio">Oficinas de Trece</label>    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-column form-control-custom">
                        <label for="dia-input">¿QUE DÍA 🗓?</label>
                        <input type="text" name="dia-imput" placeholder="dd/mm/aaa">
                    </div>
                    <div class="d-flex flex-column form-control-custom">
                        <label for="hora-input">¿QUÉ HORA 🕐?</label>
                        <input type="text" name="hora-input" placeholder="13:00">
                    </div>
                    <button type="submit" class="button-custom" aria-invalid="false">
                        <span>
                            RESERVA UNA CITA
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
