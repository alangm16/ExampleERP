<style>
    .page-title:before {
        background-color: rgba(0, 0, 0, 0.4);
    }

    .page-title {
        background-image: url('<?php echo $global_public_repo . '/' . $SECCIONES["Casa"]["Introduccion-1-fondo"][0]; ?>');
        /* background-image: url('assets/images/background/reglas-casa.jpg'); */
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
<section id="reglas">
    <section class="page-title">
        <div class="auto-container">
            <div class="content">
                <h3 class="title"><?php echo $SECCIONES["Casa"]["Introduccion-1-titulo"][0]; ?></h3>
                <!-- <h3 class="title">Reglas de la casa</h3> -->
                <ul class="page-breadcrumb">
                    <li><span class="yellow">Inicio</span></li>
                    <li><?php echo $SECCIONES["Casa"]["Introduccion-1-ruta"][0]; ?></li>
                    <!-- <li>Reglas de la casa</li> -->
                </ul>
            </div>
        </div>
    </section>
    <br><br>

    <div class="reglas-casa">
        <div class="content">
            <p class="main-text"><?php echo $SECCIONES["Casa"]["Reglas-1-titulo"][0]; ?></p>
            <!-- <p class="main-text">En Krow creemos y practicamos los siguientes principios y normas de convivencia:</p> -->
            <ul class="accordion-box">
                
                <li class="accordion block active-block">
                    <div class="acc-btn active">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-1-titulo"][0]; ?></em>
                        <!-- <em>Respeto mutuo</em> -->
                    </div>
                    <div class="acc-content" style="display: block;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-1-descripcion"][0]; ?></div>
                            <!-- <div class="text">En KROW, creemos en la cultura del respeto. Valoramos la diversidad y esperamos que cada miembro de nuestra comunidad se comporte con respeto y cortesía hacia los demás KROWWORKERS. Los comentarios y comportamientos ofensivos no serán tolerados en ningún caso.</div> -->
                        </div>
                    </div>
                </li>

                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-2-titulo"][0]; ?></em>
                        <!-- <em>Seguridad y Acceso</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-2-descripcion"][0]; ?></div>
                            <!-- <div class="text">Solo se permitirá el acceso a las instalaciones de KROW a las personas registradas. Las visitas se deben recibir y atender en la recepción o en una sala de juntas, no en las oficinas privadas. Esto es para garantizar la seguridad y privacidad de todos los KROWWORKERS.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-3-titulo"][0]; ?></em>
                        <!-- <em>Limpieza</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-3-descripcion"][0]; ?></div>
                            <!-- <div class="text">Como comunidad corresponsable, te pedimos que ayudes a mantener limpios los baños y las áreas comunes. No está permitido comer en las áreas de coworking ni depositar restos de alimentos en los botes de basura de estas áreas. Cada sábado, se realiza una limpieza profunda del refrigerador comunitario, por lo que cualquier recipiente con comida será desechado, excepto las bebidas cerradas. Si encuentras algún problema, te pedimos que lo reportes a nuestro equipo de inmediato.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-4-titulo"][0]; ?></em>
                        <!-- <em>Mascotas en el espacio de trabajo</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-4-descripcion"][0]; ?></div>
                            <!-- <div class="text">Nuestro espacio es pet-friendly y nos encanta ver a tus compañeros de cuatro patas. Sin embargo, para asegurar la comodidad y seguridad de todos nuestros miembros, todas las mascotas deben estar bien comportadas y no causar ninguna molestia a otros miembros; si una mascota está ladrando o causando alguna molestia, solicitaremos a su dueño que salga de las instalaciones. Las mascotas deben utilizar correa en todo momento dentro de las instalaciones. Los dueños serán responsables de cualquier daño causado por sus mascotas, incluyendo la limpieza y reparación de cualquier daño. Las mascotas no pueden hacer sus necesidades (pipí y/o popó) dentro de las instalaciones. En caso de que esto ocurra, los dueños serán responsables de limpiar inmediatamente. Si esto llegara a suceder, negaremos el acceso a la mascota la siguiente vez que se presente. Agradecemos tu cooperación para mantener un ambiente agradable y seguro para todos en KROW.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-5-titulo"][0]; ?></em>
                        <!-- <em>Utilización de espacios de trabajo</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-5-descripcion"][0]; ?></div>
                            <!-- <div class="text">Cada KROWWORKER tiene derecho a utilizar su propio espacio contratado. Te pedimos que no excedas los límites de tu área designada. Si necesitas espacio adicional, nuestro equipo estará encantado de ayudarte a encontrar una solución adecuada. Queda prohibido utilizar las áreas comunes para almacenar mobiliario, paquetería y/o cualquier otro artículo que pertenezca exclusivamente al espacio asignado y contratado. Queda prohibido reservar espacios o dejar artículos y/o aparatos para continuar la jornada laboral al día siguiente. La utilización de las salas de juntas es exclusivamente mediante reservación, el Play Room puede ser utilizado libremente por los Koworkers, sin embargo tendrán prioridad las reservaciones y contrataciones para uso privado.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-6-titulo"][0]; ?></em>
                        <!-- <em>Manejo del ruido</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-6-descripcion"][0]; ?></div>
                            <!-- <div class="text">Para mantener un ambiente de trabajo agradable y productivo, se debe controlar el nivel de ruido. Las llamadas telefónicas y las conversaciones ruidosas deben realizarse en las áreas asignadas, te pedimos no mantener conversaciones telefónicas o video llamadas con speaker en las áreas comunes por respeto a los demás KROWWORKERS y como medida de confidencialidad a tu trabajo.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-7-titulo"][0]; ?></em>
                        <!-- <em>Eventos y comidas</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-7-descripcion"][0]; ?></div>
                            <!-- <div class="text">La organización de eventos de integración, juntas, capacitaciones, grabaciones u otros eventos especiales, así como el consumo de comida, solo está permitido en las áreas específicamente designadas para ello (salas de juntas, play room y comedor). En el caso de eventos y/o grabaciones, se deberá notificar al menos 48 horas antes al equipo KROW. Esto nos ayuda a mantener nuestras áreas de trabajo limpias, seguras y ordenadas.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-8-titulo"][0]; ?></em>
                        <!-- <em>Proveeduría e Instalación en oficinas</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-8-descripcion"][0]; ?></div>
                            <!-- <div class="text">En caso de recibir o retirar algún mobiliario y/o equipo para tu oficina, deberás avisar al equipo de KROW con 48 horas de anticipación para que te puedan ser asignados los permisos y horarios pertinentes. En caso de necesitar realizar alguna adecuación o instalación en tu oficina, esto solo se podrá realizar después de las 19:00 horas y con previa notificación y aviso del equipo de KROW. Así mismo, debes asegurarte de que las adecuaciones a tu oficina cumplan con lo establecido en el contrato.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-9-titulo"][0]; ?></em>
                        <!-- <em>Niños en el espacio de trabajo</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-9-descripcion"][0]; ?></div>
                            <!-- <div class="text">Apreciamos la presencia de los niños en KROW, pero debemos recordar que este no es un espacio diseñado para ellos. Por su seguridad, su permanencia debe ser de no más de 2 horas en caso de ser visitante (En caso de que necesites más tiempo, será necesario solicitar un permiso especial) y siempre acompañados de un adulto. Los pequeños pueden estar en las oficinas privadas pero no pueden deambular por el edificio sin supervisión.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-10-titulo"][0]; ?></em>
                        <!-- <em>Respeto al medio ambiente</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-10-descripcion"][0]; ?></div>
                            <!-- <div class="text">En KROW, nos preocupamos por el medio ambiente. Te pedimos que apagues aires acondicionados, luces y el equipo electrónico cuando no los estés utilizando, que recicles cuando sea posible y que utilices los recursos de manera responsable. KROW es un espacio libre de humo de tabaco, por lo que está estrictamente prohibido fumar al interior del edificio, aún en terrazas y rooftop.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-11-titulo"][0]; ?></em>
                        <!-- <em>Uso de las instalaciones y equipamiento</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-11-descripcion"][0]; ?></div>
                            <!-- <div class="text">Las instalaciones y equipos de KROW deben usarse de manera responsable. Cualquier daño a la propiedad de KROW debe ser informado de inmediato a nuestro equipo. El costo de cualquier daño puede ser cobrado al responsable.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-12-titulo"][0]; ?></em>
                        <!-- <em>Paquetería</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-12-descripcion"][0]; ?></div>
                            <!-- <div class="text">Nos encanta ayudarte y recibir tus paquetes. Recuerda que nuestros espacios son limitados, por lo que la paquetería solo puede permanecer 12 horas en la recepción. Posteriormente, será trasladada a la bodega y se aplicarán los costos de almacenamiento correspondientes. Si estás fuera y vas a recibir un paquete, comunícate con nuestro equipo. El horario de recepción de paquetería es de lunes a viernes de 8:00 a 20:00 horas.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-13-titulo"][0]; ?></em>
                        <!-- <em>Incumplimiento de las reglas</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-13-descripcion"][0]; ?></div>
                            <!-- <div class="text">El incumplimiento de estas reglas puede resultar en medidas correctivas, hasta e incluyendo la terminación del contrato de coworking.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-14-titulo"][0]; ?></em>
                        <!-- <em>Modificaciones del Reglamento</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-14-descripcion"][0]; ?></div>
                            <!-- <div class="text">KROW se reserva el derecho de cambiar o modificar este reglamento sin previo aviso. Cualquier actualización será efectiva inmediatamente después de su publicación en la página web oficial de KROW: www.krow.com.mx. Los miembros y visitantes son responsables de revisar regularmente la versión más reciente del reglamento para asegurarse de estar al tanto de cualquier cambio.</div> -->
                        </div>
                    </div>
                </li>
                <li class="accordion block">
                    <div class="acc-btn">
                        <div class="icon-outer">
                            <span class="icon icon-pluss flaticon-plus-symbol"></span>
                            <span class="icon icon-minuss flaticon-substract"></span>
                        </div>
                        <em><?php echo $SECCIONES["Casa"]["Regla-15-titulo"][0]; ?></em>
                        <!-- <em>Regla Krow</em> -->
                    </div>
                    <div class="acc-content" style="display: none;">
                        <div class="content">
                            <div class="text"><?php echo $SECCIONES["Casa"]["Regla-15-descripcion"][0]; ?></div>
                            <!-- <div class="text">La más importante de nuestras reglas es: mantente creativo, mantente disruptivo y con una perspectiva diferente. Recuerda, “Create something today, even if it's shit”.</div> -->
                        </div>
                    </div>
                </li>
            </ul>
            <br><br>
            <div class="text"><?php echo $SECCIONES["Casa"]["Aviso-1"][0]; ?></div>
            <!-- <div class="text">Recuerda, estas reglas existen para mantener un ambiente de trabajo seguro, limpio y agradable para todos. Gracias por tu comprensión y cooperación.</div> -->
            <br>
            <p class="main-text"><?php echo $SECCIONES["Casa"]["Aviso-2"][0]; ?></p>
            <!-- <p class="main-text">¡Bienvenido a la familia KROW!</p> -->
            <div class="image-container"><img class="reglas-image"
                    src="<?php echo $global_public_repo . '/' . $SECCIONES["Casa"]["Imagen-1"][0]; ?>" alt=""></div>
            <!-- <div class="image-container"><img class="reglas-image" src="assets/images/stickers/taza-cafe.png" alt=""></div> -->
        </div>
        <br>
    </div>
</section>