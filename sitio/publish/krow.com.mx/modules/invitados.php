<style>
    .page-title:before {
        background-color: rgba(0, 0, 0, 0.4);
    }

    .page-title {
        background-image: url('<?php echo $global_public_repo . '/' . $SECCIONES["Invitados"]["Invitados-2-fondo"][0]; ?>');
        /* background-image: url('assets/images/background/reglas-casa.jpg'); */
        background-position: center center;
        background-size: cover;
    }

    .reglas-casa {
        margin: 0 10rem;

    }

    .reglas-casa div.text {
        font-size: 17px;
    }

    .page-title li {
        font-size: 24px !important;
    }

    .yellow {
        color: #f7dc67;
    }

    .title {
        color: white;
        font-size: 50px;
    }

    p.main-text {
        text-align: center;
        font-weight: bold;
        font-size: 1.5rem;
    }

    .image-container {
        display: flex;
        justify-content: center;
    }

    .reglas-image {
        width: 20rem;
    }

    .reglas-casa li {
        margin: 2rem 0;
        padding: 0 1.5rem;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .reglas-casa em {
        display: block;
        width: 80%;
    }

    @media (max-width: 768px) {
        .reglas-casa {
            margin: 0 3rem;
        }
    }
</style>

<section id="invitados">

    <section class="page-title">
        <div class="auto-container">
            <div class="content">
                <h2 class="title"><?php echo $SECCIONES["Invitados"]["Introduccion-1-titulo"][0]; ?></h2>
                <!-- <h2 class="title">Reglas de Invitados</h2> -->
                <div class="text">
                    <p><?php echo $SECCIONES["Invitados"]["Introduccion-1-descripcion"][0]; ?></p>
                    <!-- <p>Descubre las normas para una visita segura en KROW.</p> -->
                </div>
                <ul class="page-breadcrumb">
                    <li><span class="yellow">Inicio</span></li>
                    <li><?php echo $SECCIONES["Invitados"]["Introduccion-1-ruta"][0]; ?></li>
                    <!-- <li>Reglas de Invitados</li> -->
                </ul>
            </div>
        </div>
    </section>


    <div class="reglas-casa">
        <div class="content">
            <p class="main-text"><?php echo $SECCIONES["Invitados"]["Normas-1-titulo"][0]; ?></p>
            <!-- <p class="main-text">Las normas para invitados aseguran un ambiente seguro y organizado en KROW.</p> -->
            <ul class="accordion-box">
                <li class="accordion block active-block">
                    <div class="acc-btn active">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Invitados"]["Regla-1"][0]; ?></em>
                        <!-- <em>Registro de Invitados</em> -->
                    </div>
                    <div class="acc-content" style="display: block;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Invitados"]["Regla-1-descripcion"][0]; ?></div>
                            <!-- <div class="text">Todo invitado debe ser registrado en el área de <b>Front Desk</b> al llegar. La persona que está siendo 
                            visitada debe ir a Front Desk para autorizar el acceso de su invitado.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Invitados"]["Regla-2"][0]; ?></em>
                        <!-- <em>Recepción y Atención de Visitas</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Invitados"]["Regla-2-descripcion"][0]; ?></div>
                            <!-- <div class="text">Las visitas deben ser recibidas y atendidas en la recepción o en las áreas designadas, para preservar la 
                            privacidad de los <b>KROWWORKERS</b>.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Invitados"]["Regla-3"][0]; ?></em>
                        <!-- <em>Tiempo de Permanencia de las Visitas</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Invitados"]["Regla-3-descripcion"][0]; ?></div>
                            <!-- <div class="text">El tiempo de permanencia para las visitas es de acuerdo con la política de <b>KROW</b>, con un límite de cuatro 
                            horas. Para extensiones o necesidades especiales, comunícate con el equipo de <b>KROW</b>.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Invitados"]["Regla-4"][0]; ?></em>
                        <!-- <em>Responsabilidad del Anfitrión</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Invitados"]["Regla-4-descripcion"][0]; ?></div>
                            <!-- <div class="text">El <b>KROWWORKER</b> anfitrión es responsable de la conducta de su invitado y de cualquier incidente 
                            relacionado con su comportamiento. El anfitrión también es responsable de asegurarse de que su invitado esté 
                            familiarizado y cumpla con todas las reglas y normativas de <b>KROW</b>.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Invitados"]["Regla-5"][0]; ?></em>
                        <!-- <em>Cumplimiento de Normativas por Parte de los Invitados</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Invitados"]["Regla-5-descripcion"][0]; ?></b></div>
                            <!-- <div class="text">Los invitados, al entrar a <b>KROW</b>, aceptan automáticamente las reglas de la casa, 
                            términos y condiciones establecidos por <b>KROW.</b></div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Invitados"]["Regla-6"][0]; ?></em>
                        <!-- <em>Devolución de Tarjeta de Acceso</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Invitados"]["Regla-6-descripcion"][0]; ?></div>
                            <!-- <div class="text">Al finalizar la visita, los invitados deberán regresar la tarjeta de acceso que se les 
                            proporcionó. En caso de pérdida o no devolución, el anfitrión deberá reponerla con un costo de <b>$500 pesos mexicanos.</b></div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Invitados"]["Regla-7"][0]; ?></em>
                        <!-- <em>Notificación de Visitas Recurrentes o Eventos Especiales</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Invitados"]["Regla-7-descripcion"][0]; ?></div>
                            <!-- <div class="text">En caso de visitas recurrentes o eventos especiales, notifica al equipo de <b>KROW</b> 
                            con al menos <b>48 horas</b> de antelación.</div> -->
                        </div>
                    </div>
                </li>
                
            </ul>

            <br><br>

            <div class="text">
                <p class="main-text"><?php echo $SECCIONES["Invitados"]["Aviso-1"][0]; ?></p>
                <!-- <p class="main-text">Estas reglas adicionales para invitados y anfitriones contribuyen a mantener un ambiente seguro, organizado y respetuoso para todos los miembros de KROW. </p> -->
            </div>
            <br>

            <p class="main-text"><?php echo $SECCIONES["Invitados"]["Aviso-2"][0]; ?></p>
            <!-- <p class="main-text">¡Bienvenido a la familia KROW!</p> -->
            
            <div class="image-container"><img class="reglas-image" src="<?php echo $global_public_repo . '/' . $SECCIONES["Invitados"]["Imagen-1"][0]; ?>" alt=""></div>
            <!-- <div class="image-container"><img class="reglas-image" src="assets/images/stickers/hot-dog.png" alt=""></div> -->

        </div>
        <br>
    </div>

</section>