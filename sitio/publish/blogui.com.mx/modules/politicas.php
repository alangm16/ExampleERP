<style>
.titulo-inicio {
  display: flex;
  align-items: center;
  gap: 6px;
  padding-left: 20px;
  margin-top: 20px;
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
</style>

<main>
    <div class="todo">
        <div class="perfil-titulo" style="z-index: 2;">
            <div class="titulo-inicio">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-article">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14,2 14,8 20,8"></polyline><line x1="16" x2="8" y1="13" y2="13"></line><line x1="16" x2="8" y1="17" y2="17"></line><polyline points="10,9 9,9 8,9"></polyline>
                </svg>
                <h1>Políticas<span>.</span></h1>
            </div>
            <div class="perfil-separador"></div>
        </div>
        <?php include_once $ref_rel . "menu-lateral.php"; ?>

        <section class="main-articulos" id="appConfiguracion">
            <!-- Términos y Condiciones -->
            <div class="menu-configuracion" v-if="seccionActiva === 'TyC'">
                <div class="seleccion-vista">
                    <div class="tc-container">
                    <div @click="Configuracion" class="tc-title">Políticas</div>

                        <div class="tc-tabs">
                            <button id="TyC" @click="seccionActiva = 'TyC'; cambiarColor('#f77b7b', 'TyC')" class="tc-tab">Términos y Condiciones</button>
                            <button id="EdC" @click="seccionActiva = 'EdC'; cambiarColor('#f77b7b', 'EdC')" class="tc-tab">Estándares de Contenido</button>
                        </div>



                        <div v-if="seccionActiva === 'TyC'" class="tc-content-box">
                            <h2>Términos y Condiciones para el uso del sitio Blogui.com</h2>
                            <h2>Aceptación de los Términos de Uso</h2>
                            <p>
                            Estos Términos de Uso constituyen un acuerdo entre usted y Parafarmacia SA de CV (en lo sucesivo, “nosotros”, “nos” o “el titular”). Los presentes términos y condiciones, junto con los documentos que se incorporan expresamente por referencia (en conjunto, los “Términos de Uso”), rigen el acceso y uso que usted haga de Blogui.com, incluyendo cualquier contenido, funcionalidad y servicios ofrecidos en o a través de dicho sitio web (en adelante, el “Sitio Web”), ya sea como visitante o como usuario registrado.
                            </p>
                            <p> Lea los Términos de Uso detenidamente antes de comenzar a usar el Sitio Web. Al
                                hacer clic para aceptar o acordar los Términos de Uso, cuando esta opción esté
                                disponible, usted acepta cumplir y regirse por estos Términos de Uso y nuestra
                                Política de Privacidad, disponible en [URL DE LA POLÍTICA DE PRIVACIDAD],
                                que se incorpora aquí por referencia. Si no está de acuerdo con estos Términos de
                                Uso o la Política de Privacidad, no debe acceder ni utilizar el Sitio Web.
                            </p>
                            <p>Este Sitio Web se ofrece y está disponible para usuarios que tengan dieciocho
                                (18) años de edad o más. Aunque el Sitio está destinado principalmente a usuarios
                                residentes en México, también puede ser accesible desde otros países. Al utilizar
                                este Sitio Web, usted declara y garantiza que cumple con la mayoría de edad legal
                                en su país de residencia para celebrar un contrato vinculante y que acepta
                                sujetarse a los presentes Términos y Condiciones, los cuales se rigen conforme a
                                las leyes de los Estados Unidos Mexicanos. Si no cumple con estos requisitos, no
                                debe acceder ni utilizar el Sitio Web.</p> <br>
                            <h2>Cambios en los Términos de Uso</h2>
                            <p>Podemos revisar y actualizar estos Términos de Uso ocasionalmente a nuestra
                                entera discreción. Todos los cambios entran en vigor de inmediato cuando los
                                publicamos y se aplican a todo acceso y uso del Sitio Web a partir de entonces.
                                Sin embargo, cualquier cambio en las disposiciones de resolución de disputas
                                establecidas en Legislación Aplicable y Jurisdicción no se aplicará a cualquier
                                disputa de la cual las partes tengan conocimiento real en o antes de la fecha en
                                que se publique el cambio en el Sitio Web.
                                Su uso continuado del Sitio Web después de la publicación de los Términos de
                                Uso revisados significa que acepta los cambios. Se espera que revise esta página
                                de vez en cuando para conocer cualquier cambio, ya que estos son vinculantes
                                para usted.</p> <br>
                            <h2>Acceso al Sitio Web y Seguridad de la Cuenta</h2>
                            <p>Nos reservamos el derecho de retirar o modificar este Sitio Web y cualquier
                                servicio o material que proporcionemos en el Sitio Web, a nuestra entera
                                discreción y sin previo aviso. No seremos responsables si, por cualquier motivo,
                                alguna parte o la totalidad del Sitio Web no está disponible en cualquier momento
                                o durante cualquier período. De vez en cuando, podemos restringir el acceso de
                                los usuarios, incluidos los usuarios registrados, a algunas partes del Sitio Web o al
                                Sitio Web en su totalidad.</p>
                            <p>Usted es responsable de:</p>
                            <ul>
                                <li>Realizar todas las gestiones necesarias para tener acceso al Sitio Web.
                                </li>
                                <li>Asegurarse de que todas las personas que accedan al Sitio Web a través
                                    de su conexión a Internet conozcan y cumplan estos Términos de Uso.
                                </li>
                            </ul>
                            <p>Para acceder al Sitio Web o a algunos de los recursos que ofrece, es posible que
                                deba proporcionar ciertos datos de registro u otra información. Es condición para
                                el uso del Sitio Web que toda la información que proporcione sea correcta, actual y
                                completa. Usted acepta que toda la información proporcionada para registrarse en
                                este Sitio Web o de otro modo, incluyendo, entre otros, a través del uso de
                                cualquier característica interactiva en el Sitio Web, se rige por nuestra Política de
                                Privacidad [ENLACE A LA POLÍTICA DE PRIVACIDAD], y consiente todas las
                                acciones que tomemos con respecto a su información de acuerdo con nuestra
                                Política de Privacidad.</p>
                            <p>Si elige, o se le proporciona, un nombre de usuario, contraseña u otra pieza de
                                información como parte de nuestros procedimientos de seguridad, debe tratar
                                dicha información como confidencial y no debe divulgarla a ninguna otra persona o
                                entidad. También reconoce que su cuenta es personal para usted y acepta no
                                permitir que ninguna otra persona acceda a este Sitio Web o a partes de él
                                utilizando su nombre de usuario, contraseña u otra información de seguridad.
                                Acepta notificarnos de inmediato cualquier acceso o uso no autorizado de su
                                nombre de usuario o contraseña o cualquier otra violación de seguridad. También
                                acepta asegurarse de cerrar su cuenta al final de cada sesión. Debe tener especial
                                cuidado al acceder a su cuenta desde una computadora pública o compartida para
                                que otros no puedan ver o registrar su contraseña u otra información personal.
                            </p>
                            <p>Tenemos derecho a deshabilitar cualquier nombre de usuario, contraseña u otro
                                identificador, ya sea que haya sido elegido por usted o proporcionado por
                                nosotros, en cualquier momento a nuestra entera discreción por cualquier motivo o
                                sin motivo incluso si, a nuestra opinión, ha violado alguna disposición de estos
                                Términos de Uso o nuestro Estándar de Contenido. </p> <br>
                            <h2>Derechos de Propiedad Intelectual</h2>
                            <p>El Sitio Web y todos sus contenidos, características y funcionalidades (incluyendo,
                                entre otros, toda la información, software, texto, exhibiciones, imágenes, video y
                                audio, así como el diseño, selección y disposición de estos) son propiedad del
                                Titular, sus licenciatarios o de otros proveedores de dicho material y están
                                protegidos por las leyes mexicanas e internacionales de derechos de autor,
                                marcas registradas, patentes, secretos comerciales y otros derechos de propiedad
                                intelectual o de derechos de propiedad.</p>
                            <p> Estos Términos de Uso le permiten utilizar el Sitio Web solo para su uso personal
                                y no comercial. No debe reproducir, distribuir, modificar, crear obras derivadas de,
                                exhibir públicamente, ejecutar públicamente, republicar, descargar, almacenar o
                                transmitir ningún material de nuestro Sitio Web, salvo en los siguientes casos:</p>
                            <ul>
                                <li>Su computadora puede almacenar temporalmente copias de dichos
                                    materiales en la memoria RAM como resultado incidental de su acceso y
                                    visualización de esos materiales.</li>
                                <li>Puede almacenar archivos que son almacenados en caché
                                    automáticamente por su navegador web para mejorar la visualización.</li>
                                <li>Puede imprimir o descargar una copia de un número razonable de páginas
                                    del Sitio Web para su propio uso personal y no comercial, y no para su
                                    reproducción, publicación o distribución posterior.</li>
                                <li>Si proporcionamos aplicaciones de escritorio, móviles u otras para su
                                    descarga, puede descargar una sola copia a su computadora o dispositivo
                                    móvil únicamente para su uso personal y no comercial, siempre que acepte
                                    estar sujeto a nuestro acuerdo de licencia de usuario final para dichas
                                    aplicaciones.</li>
                                <li>Si proporcionamos funciones de redes sociales con cierto contenido, puede
                                    realizar las acciones habilitadas por dichas funciones.</li>
                            </ul>
                            <p>No debe:</p>
                            <ul>
                                <li>Modificar copias de cualquier material de este sitio.</li>
                                <li>Usar ilustraciones, fotografías, secuencias de video o audio, o gráficos por
                                    separado del texto que las acompaña.</li>
                                <li>Eliminar o alterar avisos de derechos de autor, marcas registradas u otros
                                    derechos de propiedad en copias de materiales de este sitio.</li>
                                <li>No debe acceder ni utilizar ninguna parte del Sitio Web o cualquier servicio
                                    o material disponible a través del Sitio Web con fines comerciales.</li>
                            </ul>
                            <p> Si desea hacer algún uso de los materiales en el Sitio Web distinto al establecido
                                en esta sección, envíe su solicitud a: hola@blogui.com</p>
                            <p>Si imprime, copia, modifica, descarga o de otro modo utiliza o proporciona a otra
                                persona acceso a cualquier parte del Sitio Web en violación de estos Términos de
                                Uso, su derecho a utilizar el Sitio Web cesará de inmediato y deberá, a nuestra
                                elección, devolver o destruir cualquier copia de los materiales que haya realizado.
                                No se transfiere a usted ningún derecho, título o interés en o hacia el Sitio Web o
                                cualquier contenido del Sitio Web, y todos los derechos no otorgados
                                expresamente están reservados por el Titular. Cualquier uso del Sitio Web que no
                                esté expresamente permitido por estos Términos de Uso constituye una violación
                                de los mismos y puede infringir leyes de derechos de autor, marcas registradas y
                                otras leyes.</p><br>
                            <h2>Marcas Registradas</h2>
                            <p> El término BLOGUI, y todos los nombres relacionados, logotipos, nombres de
                                productos y servicios, diseños y eslóganes son marcas registradas del Titular o de
                                sus afiliados o licenciatarios. No debe usar dichas marcas sin el permiso previo
                                por escrito del Titular. Todos los demás nombres, logotipos, nombres de productos
                                y servicios, diseños y eslóganes en este Sitio Web son marcas registradas de sus
                                respectivos propietarios.</p> <br>
                            <h2>Usos Prohibidos</h2>
                            <p> Puede usar el Sitio Web únicamente para fines legales y de acuerdo con estos
                                Términos de Uso. Usted acepta no utilizar el Sitio Web:</p>
                            <ul>
                                <li>De cualquier forma que viole cualquier ley o regulación federal, estatal, local
                                    o internacional aplicable (incluidas, sin limitación, las leyes sobre la
                                    exportación de datos o software hacia y desde México u otros países).</li>
                                <li>Con el propósito de explotar, dañar o intentar explotar o dañar a menores
                                    de cualquier manera, exponiéndolos a contenido inapropiado, solicitando
                                    información de identificación personal o de otra manera.</li>
                                <li>Para enviar, recibir, cargar, descargar, utilizar o reutilizar material que no
                                    cumpla con los Estándares de Contenido [ENLACE A LOS ESTÁNDARES
                                    DE CONTENIDO] establecidos en estos Términos de Uso.</li>
                                <li>Para transmitir o procurar la transmisión de cualquier material publicitario o
                                    promocional, incluido cualquier “correo basura”, “carta en cadena”, “spam” o
                                    cualquier otra solicitud similar.</li>
                                <li>Para hacerse pasar o intentar hacerse pasar por el Titular, un empleado del
                                    Titular, otro usuario o cualquier otra persona o entidad, incluyendo, sin
                                    limitación, el uso de direcciones de correo electrónico o nombres de usuario
                                    asociados con cualquiera de los anteriores.</li>
                                <li>Para participar en cualquier otra conducta que restrinja o inhiba el uso o
                                    disfrute del Sitio Web por parte de cualquier persona, o que, según
                                    determinemos, pueda dañar a el Titular o a los usuarios del Sitio Web, o
                                    exponerlos a responsabilidades.</li>
                            </ul>
                            <p>Además, acepta no:</p>
                            <ul>
                                <li>Usar el Sitio Web de manera que pueda desactivar, sobrecargar, dañar o
                                    perjudicar el sitio o interferir con el uso del Sitio Web por parte de cualquier
                                    otra parte, incluida su capacidad de participar en actividades en tiempo real
                                    a través del Sitio Web.</li>
                                <li>Usar cualquier robot, araña u otro dispositivo automático, proceso o medio
                                    para acceder al Sitio Web para cualquier propósito, incluido el monitoreo o
                                    la copia de cualquier material en el Sitio Web.</li>
                                <li>Usar cualquier proceso manual para monitorear o copiar cualquier material
                                    en el Sitio Web, o para cualquier otro propósito no autorizado expresamente
                                    en estos Términos de Uso, sin nuestro previo consentimiento por escrito.</li>
                                <li>Usar cualquier dispositivo, software o rutina que interfiera con el
                                    funcionamiento adecuado del Sitio Web.</li>
                                <li>Introducir cualquier virus, caballo de Troya, gusano, bomba lógica o
                                    cualquier otro material que sea malicioso o tecnológicamente dañino.</li>
                                <li>Intentar obtener acceso no autorizado, interferir con, dañar o interrumpir
                                    cualquier parte del Sitio Web, el servidor en el que se almacena el Sitio
                                    Web o cualquier servidor, computadora o base de datos conectada al Sitio
                                    Web.</li>
                                <li>Atacar el Sitio Web mediante un ataque de denegación de servicio o un
                                    ataque distribuido de denegación de servicio.</li>
                                <li>Intentar interferir de otra manera con el funcionamiento adecuado del Sitio
                                    Web.</li>
                            </ul> <br>
                            <h2> Contribuciones del Usuario</h2>
                            <p>El Sitio Web contiene blogs personales y puede incluir tableros de mensajes,
                                foros, perfiles, tablones de anuncios y otras funcionalidades interactivas
                                (colectivamente, “Servicios Interactivos”) que permiten a los usuarios publicar,
                                enviar, mostrar o compartir contenido o materiales (colectivamente,
                                “Contribuciones del Usuario”) dentro o a través del Sitio Web.</p>
                            <p>Todas las Contribuciones del Usuario deben cumplir con los Estándares de
                                Contenido establecidos en estos Términos de Uso.</p>
                            <p>Usted conservará todos los derechos de propiedad intelectual y, en su caso, los
                                derechos morales sobre sus Contribuciones del Usuario. Al publicar contenido en
                                el Sitio Web, nos otorga una licencia no exclusiva, mundial, libre de regalías,
                                sublicenciable y transferible para usar, reproducir, modificar, adaptar, ejecutar,
                                mostrar públicamente y distribuir dicho contenido únicamente en relación con la
                                operación, promoción y mejora del Sitio Web y sus Servicios Interactivos.</p>
                            <p> Esta licencia continuará vigente mientras su contenido permanezca publicado en
                                el Sitio Web, y se extinguirá cuando usted lo elimine o solicite su eliminación, salvo
                                en la medida en que se haya compartido con otros usuarios y estos no lo hayan
                                eliminado.</p>
                            <p>Asimismo, usted reconoce y acepta que podremos incluir su nombre o seudónimo
                                como autor del contenido, respetando en todo momento su derecho a ser
                                reconocido como autor, salvo que nos indique lo contrario. Nos comprometemos a
                                no modificar el sentido del contenido ni a usarlo de manera que pueda perjudicar
                                su integridad o reputación.</p>
                            <p>Usted declara y garantiza que:</p>
                            <ul>
                                <li>Es propietario o controla todos los derechos sobre las Contribuciones del
                                    Usuario y tiene el derecho de otorgar la licencia mencionada anteriormente
                                    a nosotros, a nuestras afiliadas y proveedores de servicios, y a cada uno de
                                    sus respectivos licenciatarios, sucesores y cesionarios. </li>
                                <li>Todas sus Contribuciones del Usuario cumplen y cumplirán con estos
                                    Términos de Uso. Usted comprende y reconoce que es responsable de
                                    cualquier Contribución del Usuario que envíe o aporte, y que usted, no el
                                    Titular, asume plena responsabilidad por dicho contenido, incluyendo su
                                    legalidad, fiabilidad, precisión y adecuación. No somos responsables ante
                                    terceros por el contenido o la precisión de ninguna Contribución del Usuario
                                    publicada por usted o cualquier otro usuario del Sitio Web.</li>
                            </ul> <br>
                            <h2>Supervisión y Cumplimiento; Terminación</h2>
                            <p>Tenemos el derecho de:</p>
                            <ul>
                                <li>Eliminar o negarnos a publicar cualquier Contribución del Usuario por
                                    cualquier motivo o sin motivo alguno, a nuestra sola discreción.</li>
                                <li>Tomar cualquier medida con respecto a cualquier Contribución del Usuario
                                    que consideremos necesaria o apropiada a nuestra sola discreción,
                                    incluyendo si creemos que dicha Contribución del Usuario infringe los
                                    Términos de Uso, incluidos los Estándares de Contenido, infringe cualquier
                                    derecho de propiedad intelectual u otro derecho de cualquier persona o
                                    entidad, amenaza la seguridad personal de los usuarios del Sitio Web o del
                                    público, o podría crear responsabilidad para el Titular.</li>
                                <li>Revelar su identidad u otra información sobre usted a cualquier tercero que
                                    afirme que el material publicado por usted infringe sus derechos, incluidos
                                    sus derechos de propiedad intelectual o su derecho a la privacidad.</li>
                                <li>Tomar las acciones legales apropiadas, incluyendo sin limitación, la
                                    remisión a las autoridades legales, por cualquier uso ilegal o no autorizado
                                    del Sitio Web. </li>
                                <li>Terminar o suspender su acceso a la totalidad o parte del Sitio Web por
                                    cualquier motivo o sin motivo alguno, incluyendo sin limitación, cualquier
                                    violación de estos Términos de Uso.</li>
                            </ul>
                            <p>Sin limitar lo anterior, tenemos el derecho de cooperar plenamente con las
                                autoridades de orden público o en cumplimiento de una orden judicial que nos
                                solicite o instruya divulgar la identidad u otra información de cualquier persona que
                                publique materiales en o a través del Sitio Web. USTED RENUNCIA Y LIBERA A
                                EL TITULAR Y A SUS AFILIADOS, LICENCIATARIOS Y PROVEEDORES DE
                                CUALQUIER RECLAMACIÓN QUE RESULTE DE CUALQUIER ACCIÓN
                                TOMADA POR EL TITULAR Y/O CUALQUIERA DE LAS PARTES
                                ANTERIORMENTE MENCIONADAS DURANTE, O COMO CONSECUENCIA DE,
                                INVESTIGACIONES LLEVADAS A CABO POR EL TITULAR, TALES PARTES O
                                LAS AUTORIDADES DE ORDEN PÚBLICO.</p>
                            <p> Sin embargo, no podemos ni nos comprometemos a revisar el material antes de
                                que se publique en el Sitio Web y no podemos asegurar la pronta eliminación de
                                material objetable después de que haya sido publicado. En consecuencia, no
                                asumimos ninguna responsabilidad por cualquier acción u omisión respecto a las
                                transmisiones, comunicaciones o contenido proporcionado por cualquier usuario o
                                tercero. No tenemos responsabilidad alguna frente a ninguna persona por el
                                desempeño o incumplimiento de las actividades descritas en esta sección.</p> <br>
                            <h2>Estándares de Contenido</h2>
                            <p>Estos estándares de contenido se aplican a todas las Contribuciones de Usuarios
                                y al uso de los Servicios Interactivos. Las Contribuciones de Usuarios deben
                                cumplir en su totalidad con todas las leyes y regulaciones federales, estatales,
                                locales e internacionales aplicables. Sin limitar lo anterior, las Contribuciones de
                                Usuarios no deben:</p>
                            <ul>
                                <li>Contener material difamatorio, obsceno, indecente, abusivo, ofensivo,
                                    acosador, violento, odioso, incendiario o de otro modo objetable. </li>
                                <li>Promover material sexualmente explícito o pornográfico, violencia o
                                    discriminación basada en raza, sexo, religión, nacionalidad, discapacidad,
                                    orientación sexual o edad. </li>
                                <li>Infringir cualquier patente, marca registrada, secreto comercial, derechos de
                                    autor, u otros derechos de propiedad intelectual o derechos de cualquier
                                    otra persona.</li>
                                <li>Violar los derechos legales (incluidos los derechos de publicidad y
                                    privacidad) de otros o contener cualquier material que pudiera dar lugar a
                                    responsabilidad civil o penal bajo las leyes o regulaciones aplicables o que,
                                    de otro modo, pudiera estar en conflicto con estos Términos de Uso y
                                    nuestra Política de Privacidad [ENLACE A POLÍTICA DE PRIVACIDAD].</li>
                                <li>Ser probable que engañe a cualquier persona. </li>
                                <li>Promover cualquier actividad ilegal, o incitar, promover o ayudar a cualquier
                                    acto ilegal.</li>
                                <li>Causar molestia, inconveniencia o ansiedad innecesaria, o ser probable
                                    que moleste, avergüence, alarme o moleste a cualquier otra persona.</li>
                                <li>Suplantar a cualquier persona o tergiversar su identidad o afiliación con
                                    cualquier persona u organización.</li>
                                <li>Involucrar actividades o ventas comerciales, tales como concursos, sorteos
                                    y otras promociones de ventas, trueque o publicidad.</li>
                                <li>Dar la impresión de que provienen de nosotros o que están respaldados por
                                    nosotros o cualquier otra persona o entidad, si este no es el caso.</li>
                            </ul> <br>
                            <h2>Infracción de Derechos de Autor</h2>
                            <p>Si considera que alguna Contribución del Usuario infringe sus derechos de autor,
                                consulte nuestra Política de Derechos de Autor [ENLACE A POLÍTICA DE
                                DERECHOS DE AUTOR] para obtener instrucciones sobre cómo enviarnos una
                                notificación de infracción de derechos de autor. Es política del Titular terminar las
                                cuentas de usuarios reincidentes en infracciones.</p><br>
                            <h2> Confianza en la Información Publicada</h2>
                            <p> La información presentada en o a través del Sitio Web se pone a disposición
                                únicamente con fines de información general. No garantizamos la exactitud,
                                integridad o utilidad de esta información. Cualquier confianza que deposite en
                                dicha información es estrictamente bajo su propio riesgo. Renunciamos a toda
                                responsabilidad que surja de cualquier confianza depositada en tales materiales
                                por usted o cualquier otro visitante del Sitio Web, o por cualquier persona que
                                pueda ser informada sobre su contenido.</p>
                            <p>Este Sitio Web incluye contenido proporcionado por terceros, incluidos materiales
                                proporcionados por otros usuarios, blogueros, y licenciatarios, sindicadores,
                                agregadores y/o servicios de reportes de terceros. Todas las declaraciones y/o
                                opiniones expresadas en estos materiales, y todos los artículos y respuestas a
                                preguntas y otros contenidos, además del contenido proporcionado por el Titular,
                                son únicamente las opiniones y la responsabilidad de la persona o entidad que
                                proporciona dichos materiales. Estos materiales no reflejan necesariamente la
                                opinión del Titular. No somos responsables, ni frente a usted ni a ningún tercero,
                                por el contenido o la exactitud de cualquier material proporcionado por terceros.</p> <br>
                            <h2>Cambios en el Sitio Web</h2>
                            <p>Podemos actualizar el contenido de este Sitio Web de vez en cuando, pero su
                                contenido no está necesariamente completo ni actualizado. Cualquiera de los
                                materiales en el Sitio Web puede estar desactualizado en cualquier momento, y no
                                estamos obligados a actualizar dicho material.</p> <br>
                            <h2> Información sobre Usted y Sus Visitas al Sitio Web</h2>
                            <p>Toda la información que recopilamos en este Sitio Web está sujeta a nuestra
                                Política de Privacidad [ENLACE A POLÍTICA DE PRIVACIDAD]. Al utilizar el Sitio
                                Web, usted consiente todas las acciones que tomemos con respecto a su
                                información en cumplimiento con la Política de Privacidad.</p><br>
                            <h2> Vinculación al Sitio Web y Funciones de Redes Sociales</h2>
                            <p> Puede enlazar a nuestra página de inicio, siempre que lo haga de manera justa y
                                legal y no dañe nuestra reputación ni se aproveche de ella. No obstante, no debe
                                establecer un enlace de manera que sugiera cualquier forma de asociación,
                                aprobación o respaldo de nuestra parte sin nuestro consentimiento expreso por
                                escrito.</p>
                            <p>Este Sitio Web puede proporcionar ciertas funciones de redes sociales que le
                                permiten:</p>
                            <ul>
                                <li>Enlazar desde su propio sitio web o de terceros a contenido específico de
                                    este Sitio Web.</li>
                                <li>Enviar correos electrónicos u otras comunicaciones con contenido
                                    específico, o enlaces a contenido específico, de este Sitio Web.</li>
                                <li>Hacer que se muestren o parezcan mostrarse partes limitadas del
                                    contenido de este Sitio Web en su propio sitio web o en sitios de terceros.</li>
                                <p></p>
                            </ul>
                            <p>Puede usar estas funciones únicamente tal como se las proporcionamos y
                                exclusivamente en relación con el contenido con el que se muestran, y de acuerdo
                                con cualquier término o condición adicional que proporcionemos con respecto a
                                dichas funciones. Sujeto a lo anterior, usted no debe:</p>
                            <ul>
                                <li>Establecer un enlace desde cualquier sitio web que no sea de su propiedad.</li>
                                <li>Hacer que el Sitio Web o partes de este se muestren o parezcan mostrarse
                                    en cualquier otro sitio, por ejemplo, mediante marcos, enlaces profundos o
                                    enlaces integrados.</li>
                                <li>Enlazar a ninguna parte del Sitio Web que no sea la página de inicio. </li>
                                <li>Tomar cualquier otra acción con respecto a los materiales de este Sitio Web
                                    que sea inconsistente con cualquier otra disposición de estos Términos de
                                    Uso.</li>
                            </ul>
                            <p>El sitio web desde el cual está vinculando o en el cual hace accesible cierto
                                contenido debe cumplir en todos los aspectos con los Estándares de Contenido
                                establecidos en estos Términos de Uso.</p>
                            <p>Usted acepta cooperar con nosotros para detener inmediatamente cualquier
                                encuadre o enlace no autorizado. Nos reservamos el derecho de retirar el permiso
                                de enlace sin previo aviso.</p>
                            <p>Podemos desactivar todas o cualquiera de las funciones de redes sociales y
                                enlaces en cualquier momento, sin previo aviso, a nuestra entera discreción.</p> <br>
                            <h2>Enlaces desde el Sitio Web</h2>
                            <p>Si el Sitio Web contiene enlaces a otros sitios y recursos proporcionados por
                                terceros, estos enlaces se proporcionan únicamente para su conveniencia. Esto
                                incluye enlaces incluidos en anuncios, incluidos anuncios en banners y enlaces
                                patrocinados. No tenemos control sobre el contenido de esos sitios o recursos y
                                no aceptamos ninguna responsabilidad por ellos ni por cualquier pérdida o daño
                                que pueda surgir de su uso. Si decide acceder a cualquiera de los sitios web de
                                terceros enlazados a este Sitio Web, lo hace completamente bajo su propio riesgo
                                y sujeto a los términos y condiciones de uso de dichos sitios.</p> <br>
                            <h2>Restricciones Geográficas</h2>
                            <p> El propietario del Sitio Web tiene su sede en Ciudad de México, México.
                                Proporcionamos este Sitio Web para uso exclusivo de personas ubicadas en
                                México. No hacemos afirmaciones de que el Sitio Web o cualquiera de sus
                                contenidos sea accesible o adecuado fuera de México. El acceso al Sitio Web
                                puede no ser legal para ciertas personas o en ciertos países. Si accede al Sitio
                                Web desde fuera de México, lo hace bajo su propia iniciativa y es responsable de
                                cumplir con las leyes locales.</p> <br>
                            <h2>Renuncia de Garantías</h2>
                            <p> Comprende que no podemos y no garantizamos ni aseguramos que los archivos
                                disponibles para descargar desde internet o el Sitio Web estén libres de virus u
                                otros códigos destructivos. Usted es responsable de implementar procedimientos y
                                puntos de verificación suficientes para satisfacer sus requisitos particulares de
                                protección contra virus y precisión en la entrada y salida de datos, y de mantener
                                un medio externo a nuestro sitio para cualquier reconstrucción de datos perdidos.
                                EN LA MEDIDA COMPLETA QUE PERMITA LA LEY, NO SEREMOS
                                RESPONSABLES DE NINGUNA PÉRDIDA O DAÑO CAUSADO POR UN
                                ATAQUE DE DENEGACIÓN DE SERVICIO DISTRIBUIDO, VIRUS U OTRO
                                MATERIAL TECNOLÓGICAMENTE DAÑINO QUE PUEDA INFECTAR SU
                                EQUIPO INFORMÁTICO, PROGRAMAS DE COMPUTADORA, DATOS U OTRO
                                MATERIAL PROPIETARIO DEBIDO A SU USO DEL SITIO WEB O CUALQUIER
                                SERVICIO O ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB O SU
                                DESCARGA DE CUALQUIER MATERIAL PUBLICADO EN EL MISMO, O EN
                                CUALQUIER SITIO WEB ENLAZADO A ÉL.</p>
                            <p> SU USO DEL SITIO WEB, SU CONTENIDO Y CUALQUIER SERVICIO O
                                ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB ES BAJO SU PROPIO
                                RIESGO. EL SITIO WEB, SU CONTENIDO Y CUALQUIER SERVICIO O
                                ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB SE PROPORCIONAN "TAL
                                COMO ESTÁN" Y "SEGÚN DISPONIBILIDAD", SIN NINGUNA GARANTÍA DE
                                NINGÚN TIPO, YA SEA EXPRESA O IMPLÍCITA. NI EL TITULAR NI NINGUNA
                                PERSONA ASOCIADA CON EL TITULAR HACEN NINGUNA GARANTÍA O
                                DECLARACIÓN CON RESPECTO A LA INTEGRIDAD, SEGURIDAD,
                                FIABILIDAD, CALIDAD, PRECISIÓN O DISPONIBILIDAD DEL SITIO WEB. SIN
                                LIMITAR LO ANTERIOR, NI EL TITULAR NI NADIE ASOCIADO CON EL
                                TITULAR REPRESENTA O GARANTIZA QUE EL SITIO WEB, SU CONTENIDO O
                                CUALQUIER SERVICIO O ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB
                                SERÁ PRECISO, FIABLE, LIBRE DE ERRORES O ININTERRUMPIDO, QUE
                                LOS DEFECTOS SERÁN CORREGIDOS, QUE NUESTRO SITIO O EL
                                SERVIDOR QUE LO HACE DISPONIBLE ESTÉ LIBRE DE VIRUS U OTROS
                                COMPONENTES DAÑINOS, O QUE EL SITIO WEB O CUALQUIER SERVICIO O
                                ELEMENTO OBTENIDO A TRAVÉS DEL SITIO WEB CUMPLIRÁ CON SUS
                                NECESIDADES O EXPECTATIVAS.</p>
                            <p> HASTA DONDE LA LEY LO PERMITA, EL TITULAR RENUNCIA A TODAS LAS
                                GARANTÍAS DE CUALQUIER TIPO, YA SEAN EXPRESAS O IMPLÍCITAS,
                                LEGALES O DE OTRO TIPO, INCLUYENDO PERO NO LIMITADO A
                                CUALQUIER GARANTÍA DE COMERCIABILIDAD, NO INFRACCIÓN Y
                                ADECUACIÓN PARA UN PROPÓSITO PARTICULAR. LO ANTERIOR NO
                                AFECTA NINGUNA GARANTÍA QUE NO PUEDA SER EXCLUIDA O LIMITADA
                                BAJO LA LEGISLACIÓN APLICABLE.</p> <br>
                            <h2>Limitación de Responsabilidad</h2>
                            <p>HASTA DONDE LA LEY LO PERMITA, EN NINGÚN CASO EL TITULAR, SUS
                                AFILIADAS, O SUS LICENCIANTES, PROVEEDORES DE SERVICIOS,
                                EMPLEADOS, AGENTES, FUNCIONARIOS O DIRECTORES SERÁN
                                RESPONSABLES POR DAÑOS DE CUALQUIER TIPO, BAJO CUALQUIER
                                TEORÍA LEGAL, QUE SURJAN O ESTÉN RELACIONADOS CON SU USO O
                                INCAPACIDAD PARA USAR EL SITIO WEB, CUALQUIER SITIO WEB
                                VINCULADO, CUALQUIER CONTENIDO EN EL SITIO WEB O TALES OTROS
                                SITIOS WEB, INCLUYENDO CUALQUIER DAÑO DIRECTO, INDIRECTO,
                                ESPECIAL, INCIDENTAL, CONSECUENTE O PUNITIVO, INCLUYENDO PERO
                                NO LIMITADO A, LESIONES PERSONALES, DOLOR Y SUFRIMIENTO,
                                ANGUSTIA EMOCIONAL, PÉRDIDA DE INGRESOS, PÉRDIDA DE GANANCIAS,
                                PÉRDIDA DE NEGOCIO O AHORROS ANTICIPADOS, PÉRDIDA DE USO,
                                PÉRDIDA DE BUENA VOLUNTAD, PÉRDIDA DE DATOS, Y YA SEA CAUSADO
                                POR AGRAVIO (INCLUYENDO NEGLIGENCIA), INCUMPLIMIENTO DE
                                CONTRATO U OTRO, AUNQUE SEA PREVISIBLE.</p>
                            <p> LO ANTERIOR NO AFECTA NINGUNA RESPONSABILIDAD QUE NO PUEDA
                                SER EXCLUIDA O LIMITADA BAJO LA LEGISLACIÓN APLICABLE.</p> <br>
                            <h2>Indemnización</h2>
                            <p>Usted acepta defender, indemnizar y eximir de responsabilidad a el Titular, sus
                                afiliadas, licenciantes y proveedores de servicios, y a sus respectivos funcionarios,
                                directores, empleados, contratistas, agentes, licenciantes, proveedores, sucesores
                                y cesionarios de y contra cualquier reclamo, responsabilidad, daño, sentencia,
                                compensación, pérdida, costo, gasto o tarifa (incluidos los honorarios razonables
                                de abogados) que surjan de o se relacionen con su violación de estos Términos de
                                Uso o su uso del Sitio Web, incluidos, pero no limitados a, sus Contribuciones de
                                Usuario, cualquier uso del contenido, servicios y productos del Sitio Web que no
                                esté expresamente autorizado en estos Términos de Uso, o su uso de cualquier
                                información obtenida del Sitio Web.</p> <br>
                            <h2>Ley Aplicable y Jurisdicción</h2>
                            <p> Todos los asuntos relacionados con el Sitio Web y estos Términos de Uso, y
                                cualquier disputa o reclamación derivada de o relacionada con los mismos (en
                                cada caso, incluidas disputas o reclamaciones no contractuales), se regirán e
                                interpretarán de acuerdo con las leyes aplicables de México, sin dar efecto a
                                ninguna disposición o norma de elección o conflicto de leyes.</p>
                            <p> Cualquier demanda, acción o procedimiento legal derivado de o relacionado con
                                estos Términos de Uso o el Sitio Web se presentará exclusivamente en los
                                tribunales federales de México o en los tribunales de la Ciudad de México, en cada
                                caso ubicados en la Ciudad de México, México. Usted renuncia a cualquier
                                objeción que pueda tener respecto de la jurisdicción de dichos tribunales sobre
                                usted y a la competencia territorial de dichos tribunales.</p> <br>
                            <h2>Arbitraje</h2>
                            <p> A discreción exclusiva del Titular, puede requerirse que usted someta cualquier
                                disputa derivada de estos Términos de Uso o del uso del Sitio Web, incluidas
                                disputas relacionadas con su interpretación, violación, invalidez, incumplimiento o
                                terminación, a un arbitraje final y vinculante bajo las Reglas de Arbitraje de la
                                Asociación Americana de Arbitraje, aplicando la legislación aplicable en México.</p> <br>
                            <h2>Limitación de Tiempo para Presentar Reclamaciones</h2>
                            <p>CUALQUIER ACCIÓN O RECLAMACIÓN QUE USTED PUEDA TENER
                                DERIVADA DE O RELACIONADA CON ESTOS TÉRMINOS DE USO O EL SITIO
                                WEB DEBE INICIARSE DENTRO DE UN (1) AÑO DESPUÉS DE QUE SURJA LA
                                CAUSA DE LA ACCIÓN; DE LO CONTRARIO, DICHA ACCIÓN O
                                RECLAMACIÓN QUEDARÁ PERMANENTEMENTE PROHIBIDA.</p> <br>
                            <h2>Renuncia y Divisibilidad</h2>
                            <p> Ninguna renuncia por parte del Titular a cualquier término o condición establecido
                                en estos Términos de Uso se considerará una renuncia adicional o continua a
                                dicho término o condición o una renuncia a cualquier otro término o condición, y
                                cualquier falta del Titular para hacer valer un derecho o disposición bajo estos
                                Términos de Uso no constituirá una renuncia a dicho derecho o disposición.</p>
                            <p> Si alguna disposición de estos Términos de Uso es declarada inválida, ilegal o
                                inaplicable por un tribunal u otro tribunal competente por cualquier motivo, dicha
                                disposición se eliminará o se limitará en la medida mínima necesaria para que las
                                disposiciones restantes de los Términos de Uso continúen en pleno vigor y efecto.</p> <br>
                            <h2>Acuerdo Completo</h2>
                            <p> Los Términos de Uso, nuestra Política de Privacidad y nuestro Estándar de
                                contenido constituyen el acuerdo completo y total entre usted y Sergio Brondo
                                Mayorga con respecto al Sitio Web y reemplazan todos los entendimientos,
                                acuerdos, representaciones y garantías previos y contemporáneos, tanto escritos
                                como orales, con respecto al Sitio Web.</p> <br>
                            <h2>Sus Comentarios y Preocupaciones</h2>
                            <p> Este sitio web es operado por Parafarmacia SA de CV, Providencia No. 1507, Col
                                Tlacoquemecatl Del Valle, Alcaldía Benito Juárez, CP 03100, Ciudad de México,
                                México.</p>
                            <p>
                                Todas las notificaciones de reclamos por infracción de derechos de autor deben
                                enviarse al agente de derechos de autor designado en nuestra Política de
                                Derechos de Autor de la manera y por los medios establecidos en la misma.</p>
                            <p> Todos los demás comentarios, solicitudes de soporte técnico y otras
                                comunicaciones relacionadas con el Sitio Web deben dirigirse a:
                                hola@blogui.com.</p>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Estándares de Contenido -->
            <div class="menu-configuracion" v-if="seccionActiva === 'EdC'">
                <div class="seleccion-vista">
                    <div class="tc-container">
                        <div @click="Configuracion" class="tc-title">Políticas</div>

                        <div class="tc-tabs">
                            <button id="TyC" @click="seccionActiva = 'TyC'; cambiarColor('#f77b7b', 'TyC')" class="tc-tab">Términos y Condiciones</button>
                            <button id="EdC" @click="seccionActiva = 'EdC'; cambiarColor('#f77b7b', 'EdC')" class="tc-tab">Estándares de Contenido</button>
                        </div>
                        <div v-if="seccionActiva === 'EdC'" class="tc-content-box">
                            <h2>Estándares de Contenido de Blogui.com</h2>
                            <p>
                                En Blogui creemos en la expresión auténtica, diversa y transformadora. Esta plataforma existe para que voces de todos los rincones puedan compartir ideas, experiencias y visiones del mundo. Pero para que ese intercambio florezca de forma sana, todos debemos comprometernos con algunas reglas básicas de respeto y convivencia.
                            </p>
                            <p>
                                A continuación, te presentamos las pautas que orientan lo que se puede y no se puede publicar en Blogui:
                            </p>
                            <h2>1. Violencia, odio y amenazas</h2>
                            <ul>
                                <li>Publicar contenidos que amenacen o inciten, directa o indirectamente, a la
                                    violencia. </li>
                                <li>Promover el odio, acoso o violencia hacia personas o grupos por su raza, etnia,
                                    nacionalidad, religión, discapacidad, enfermedad, edad, género, identidad o
                                    expresión de género, orientación sexual u otras condiciones personales. </li>
                                <li>Glorificar o trivializar el sufrimiento, la violencia o la muerte. </li>
                                <li>Usar lenguaje o imágenes que deshumanicen, degraden o refuercen
                                    estereotipos dañinos. </li>
                            </ul> <br>
                            <h2>2. Acoso y trato ofensivo </h2>
                            <ul>
                                <li>Intimidar, amenazar, burlarse o avergonzar a otras personas. </li>
                                <li>Publicar repetidamente contra una persona o grupo con ánimo de hostigar. </li>
                                <li>Usar lenguaje despectivo, discriminatorio u obsceno con fines de ataque. </li>
                                <li>Utilizar funcionalidades de la plataforma (comentarios, menciones, mensajes)
                                    para molestar, acosar o invadir. </li>
                            </ul> <br>
                            <h2>3. Privacidad y datos personales</h2>
                            <ul>
                                <li>Compartir comunicaciones privadas sin el consentimiento de todas las partes. </li>
                                <li>Publicar datos personales o sensibles (como teléfonos, direcciones, correos,
                                    etc.) sin autorización. </li>
                                <li>Publicar imágenes íntimas sin consentimiento expreso. </li>
                                <li>Participar en doxing o divulgación maliciosa de información personal. </li>
                            </ul> <br>
                            <h2>4. Contenido restringido</h2>
                            <ul>
                                <li>Promuevan juegos de azar, servicios sexuales, piratería informática,
                                    pseudociencia peligrosa o desinformación sanitaria. </li>
                                <li>Faciliten violaciones a derechos de autor o propiedad intelectual.</li>
                                <li>Promuevan la discriminación, la intolerancia o la exclusión. </li>
                            </ul> <br>
                            <h2>5. Contenido gráfico y sensible</h2>
                            <ul>
                                <li>Imágenes o videos sexualmente explícitos o extremadamente violentos.</li>
                                <li>Contenido gratuito o sensacionalista que busque impactar sin contexto o
                                    justificación.</li>
                                <li>Contenido relacionado con la explotación de menores, incluso si es ficticio. </li>
                                <li>La escritura erótica y artística está permitida siempre que se mantenga en un
                                    marco respetuoso.</li>
                            </ul> <br>
                            <h2>6. Autolesión y bienestar</h2>
                            <ul>
                                <li>Glorifiquen, promuevan o fomenten la autolesión, trastornos alimenticios o el
                                    suicidio. </li>
                                <li>Den consejos dañinos o desinformados sobre salud mental. </li>
                                <li>Si detectas a alguien en riesgo, repórtalo. Estamos aquí para cuidar. </li>
                            </ul> <br>
                            <h2>7. Contenido duplicado o spam</h2>
                            <ul>
                                <li>Publicar el mismo contenido múltiples veces o con ligeras variaciones.</li>
                                <li>Copiar contenido de otras fuentes solo para monetizarlo. </li>
                                <li>Utilizar la plataforma para enlazar fuera de Blogui sin contexto o con ánimo de
                                    desviar tráfico.</li>
                            </ul> <br>
                            <h2>8. Propiedad intelectual</h2>
                            <ul>
                                <li>No publiques contenido que no sea tuyo sin permiso.</li>
                                <li>Si haces uso de contenido ajeno (texto, imágenes, citas), cita adecuadamente
                                    y con respeto.</li>
                                <li>Si tu contenido fue eliminado por infracción, no tienes derecho automático a su
                                    restauración.</li>
                            </ul> <br>
                            <h2>9. Conductas engañosas</h2>
                            <ul>
                                <li>Hacerse pasar por otra persona u organización.</li>
                                <li>Publicar enlaces o contenido con malware, phishing o publicidad encubierta.</li>
                                <li>Omitir el aviso cuando hayas recibido algo a cambio por hablar de un producto
                                    o servicio.</li>
                            </ul> <br>
                            <h2>10. Publicidad y promociones</h2>
                            <ul>
                                <li>No está permitida la publicidad de terceros o patrocinadores.</li>
                            </ul> <br>
                            <h2>11. Recolección de datos personales</h2>
                            <ul>
                                <li>Hacerlo a través de formularios externos y dejar claro que el lector está saliendo
                                    de Blogui.</li>
                                <li>Explicar qué uso darás a esa información.</li>
                                <li>No recolectar datos directamente desde el contenido en Blogui (por ejemplo,
                                    en un formulario embebido).</li>
                            </ul> <br>
                            <h2>12. Automatización y manipulación</h2>
                            <ul>
                                <li>Usar bots, scripts u otros métodos automáticos para generar tráfico,
                                    interacciones o contenido.</li>
                                <li>Comprar o vender cuentas, seguidores o interacciones.</li>
                                <li>Inflar artificialmente el alcance de publicaciones o perfiles.</li>
                            </ul> <br>
                            <h2>13. Otras prácticas prohibidas</h2>
                            <ul>
                                <li>Acceder o manipular zonas no públicas de Blogui.</li>
                                <li>Utilizar métodos para alterar visualmente el contenido (como inyectar
                                    anuncios).</li>
                                <li>Saltarse estas normas mediante dominios personalizados.</li>
                            </ul> <br>
                            <p>¿Tienes dudas o algo que reportar? Escríbenos a hola@blogui.com</p>
                        </div>
                    </div>
                </div>
            </div>
</main>