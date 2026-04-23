<style>
.FAQmaurten .tab-content {
    max-width: 100%;
    overflow-x: hidden;
    word-break: break-word;
}
.FAQmaurten h4,
.FAQmaurten p {
    white-space: normal !important;
    word-break: break-word;
    overflow-wrap: break-word;
}
</style>
<div class="page-wrapper faq" id="vue-faq-content">
    <main class="main">
        <div class="page-content container-fluid">
            <div class="FAQmaurten row mt-5">
                <div class="col-md-12 text-center">
                    <h1 class="FQAtitle">Información sobre pedidos</h1>
                </div>
                <div class="col-md-10 mx-auto">
                    <div class="tabs-vertical">
                        <ul class="nav nav-tabs flex-column" id="tabs-8" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link" :class="{ active: activeTab === 'tab-29' }"
                                    @click="changeTab('tab-29')" id="tab-29-tab" data-toggle="tab" href="#tab-29"
                                    role="tab" aria-controls="tab-29"
                                    :aria-selected="activeTab === 'tab-29'">Pedidos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" :class="{ active: activeTab === 'tab-30' }"
                                    @click="changeTab('tab-30')" id="tab-30-tab" data-toggle="tab" href="#tab-30"
                                    role="tab" aria-controls="tab-30" :aria-selected="activeTab === 'tab-30'">Métodos de
                                    pago</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" :class="{ active: activeTab === 'tab-31' }"
                                    @click="changeTab('tab-31')" id="tab-31-tab" data-toggle="tab" href="#tab-31"
                                    role="tab" aria-controls="tab-31" :aria-selected="activeTab === 'tab-31'">Envío</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" :class="{ active: activeTab === 'tab-32' }"
                                    @click="changeTab('tab-32')" id="tab-32-tab" data-toggle="tab" href="#tab-32"
                                    role="tab" aria-controls="tab-32"
                                    :aria-selected="activeTab === 'tab-32'">Información personal</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" :class="{ active: activeTab === 'tab-33' }"
                                    @click="changeTab('tab-33')" id="tab-33-tab" data-toggle="tab" href="#tab-33"
                                    role="tab" aria-controls="tab-33"
                                    :aria-selected="activeTab === 'tab-33'">Contacto</a>
                            </li>
                        </ul>
                        <div class="tab-content tab-content-border" id="tab-content-8">
                            <!-- Pestaña Pedidos -->
                            <div class="tab-pane fade" :class="{ 'show active': activeTab === 'tab-29' }" id="tab-29"
                                role="tabpanel" aria-labelledby="tab-29-tab">
                                <h4>¿Puedo comprar sus productos en otros tamaños y formatos?</h4>
                                <p class="questionmau">El Maurten Drink Mix 160 sólo viene en una caja de 18 porciones;
                                    el Maurten Drink Mix 320 viene en una caja de 14 porciones. El Gel 100 y el Gel 100
                                    Caf 100 vienen en una caja de 12 porciones.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Me enviarán una confirmación del pedido y un recibo? </h4>
                                <p class="questionmau">Sí, la confirmación y el recibo se enviarán a tu correo
                                    electrónico después de que completes el pedido</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cómo pido cantidades más grandes para mi equipo/federación/organización?</h4>
                                <p class="questionmau">Por favor envía un correo electrónico a info@maurten.mx y te
                                    ayudaremos con tu pedido.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Qué pasa si realizo mi pedido durante sábado o domingo? </h4>
                                <p class="questionmau">Los pedidos se procesan de lunes a viernes, por lo que a partir
                                    del siguiente lunes, tu pedido será procesado para su envío.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Puedo comprar mi producto Maurten en otro sitio en el extranjero? </h4>
                                <p class="questionmau">Sí, pero al llegar a la Aduana Mexicana no lo podrás importar, ya
                                    que carece de los sellos correspondientes de COFEPRIS, por lo que perderás tu
                                    compra.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                            </div>
                            <!-- Pestaña Métodos de pago -->
                            <div class="tab-pane fade" :class="{ 'show active': activeTab === 'tab-30' }" id="tab-30"
                                role="tabpanel" aria-labelledby="tab-30-tab">
                                <h4> ¿Qué métodos de pago están disponibles en maurten.mx?</h4>
                                <p class="questionmau">1.- Tarjetas de crédito y débito Visa, Mastercard y American
                                    Express </br> 2.- Tarjetas de Vales Carnet y Si Vale </br>3.- Pago en efectivo en
                                    tiendas de conveniencia </br> 4.- Transferencia bancaria</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> Tengo un código de cupón. ¿Cómo lo uso?</h4>
                                <p class="questionmau">Ve al carrito de compras en la parte superior de la página.
                                    Introduce tu código en el campo "Cupón" y haz clic en "Aplicar cupón".</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿El precio incluye IVA?</h4>
                                <p class="questionmau">Sí, todos los precios incluyen IVA.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Cómo puedo asegurarme de que el método de pago es seguro?</h4>
                                <p class="questionmau">Todas las transacciones en maurten.mx están cifradas de forma
                                    segura. Usamos Open Pay para todos los pagos, lo que significa que no almacenamos ni
                                    recopilamos ningún dato de tu pago.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                            </div>
                            <!-- Pestaña Envío -->
                            <div class="tab-pane fade" :class="{ 'show active': activeTab === 'tab-31' }" id="tab-31"
                                role="tabpanel" aria-labelledby="tab-31-tab">
                                <h4> ¿Cuánto cuesta el envío?</h4>
                                <p class="questionmau">El costo de envío varía según la entidad federativa y la región a
                                    la que quieras enviar. Al momento del cobro se te desglosa el monto a pagar por
                                    envío.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cuál es el tiempo de entrega? </h4>
                                <p class="questionmau">El tiempo promedio de envío son 4 días. Al momento de confirmar
                                    tu pedido te llegará un número de guía para que puedas saber dónde esta tu producto
                                    Maurten.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cuentan con envío gratis? </h4>
                                <p class="questionmau">Si tu compra cumple con un monto mínimo de $2,000.00 MXN, será
                                    elegible para envío gratis.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Temporadas altas </h4>
                                <p class="questionmau">Durante los periodos de alta demanda (como el Buen Fin o la
                                    temporada de fiestas), las empresas de mensajería tienen más trabajo y, por tanto,
                                    la entrega puede demorar uno o dos días más de lo habitual.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Qué servicio de mensajería utiliza Maurten?</h4>
                                <p class="questionmau">Tu pedido se entregará por medio de DHL.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cómo puedo rastrear mi envío? </h4>
                                <p class="questionmau">Recibirás un código de seguimiento una vez que se te envíe el
                                    pedido desde nuestro almacén.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Qué puedo hacer si no recibo mi pedido?</h4>
                                <p class="questionmau">Si no has recibido tu pedido en un plazo de 14 días, envía un
                                    correo electrónico a info@maurten.mx. Recuerda incluir tu número de pedido en el
                                    correo.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> Recibí el artículo equivocado. ¿Qué hago? </h4>
                                <p class="questionmau">Ponte en contacto con info@maurten.mx para obtener ayuda. Incluye
                                    siempre tu número de pedido en el correo electrónico.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿A dónde puedo dirigirme si tengo más preguntas relacionadas con el envío? </h4>
                                <p class="questionmau">Envía un correo electrónico a info@maurten.mx</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                            </div>
                            <!-- Pestaña Información personal -->
                            <div class="tab-pane fade" :class="{ 'show active': activeTab === 'tab-32' }" id="tab-32"
                                role="tabpanel" aria-labelledby="tab-32-tab">
                                <h4> ¿Dónde puedo encontrar su política de privacidad? </h4>
                                <p class="questionmau">Encontrarás nuestra política de privacidad <a href="./aviso-privacidad" target="_blank"><strong>aquí</strong></a>.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Cómo elimino mi cuenta?</h4>
                                <p class="questionmau">Envía un correo electrónico a info@maurten.mx y nos encargaremos
                                    de eliminar tu cuenta.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4> ¿Qué harán con la información que recopilen sobre mí?</h4>
                                <p class="questionmau">Encontrarás todos los detalles sobre cómo tratamos tu información
                                    personal en la política de privacidad y la política de cookies.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>¿Cómo me doy de baja de su boletín? </h4>
                                <p class="questionmau">Simplemente haz clic en "darse de baja de esta lista" en la parte
                                    inferior del correo electrónico del boletín. También puedes enviarnos un correo
                                    electrónico a info@maurten.mx y eliminaremos tu dirección de correo electrónico de
                                    la lista.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Contacto</h4>
                                <p class="questionmau">No dudes en contactarnos si tienes alguna pregunta sobre los
                                    productos o la empresa. También nos encantaría saber de ti si estás buscando
                                    asociarte con nosotros.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Servicio al cliente </h4>
                                <p class="questionmau">Para preguntas sobre pedidos, envíos, devoluciones, etc., envía
                                    un correo electrónico a info@maurten.mx. Negocios, consultas y prensa </br>Para
                                    preguntas sobre negocios, consultas, prensa, etc., envía un correo electrónico a
                                    info@maurten.mx.</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Dirección</h4>
                                <p class="questionmau">Paseo de las Palmas #1 int.101 </br>Lomas de Cocoyoc
                                    </br>Atlatlahucan, Morelos </br>C.P. 62840</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                            </div>
                            <!-- Pestaña Contacto -->
                            <div class="tab-pane fade" :class="{ 'show active': activeTab === 'tab-33' }" id="tab-33"
                                role="tabpanel" aria-labelledby="tab-33-tab">
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Servicio al cliente </h4>
                                <p class="questionmau">Para preguntas sobre pedidos, envíos, devoluciones, etc.,
                                    escríbenos a info@maurten.mx o envía un mensaje al teléfono: +52 56 1620 1151</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Negocio, consultas y prensa </h4>
                                <p class="questionmau">Para preguntas sobre nuestro negocio, consultas o prensa, etc.,
                                    escríbenos a info@maurten.mx o envía un mensaje al teléfono: +52 56 1620 1151</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                                <h4>Dirección</h4>
                                <p class="questionmau">Paseo de las Palmas #1 int.101 </br>Lomas de Cocoyoc
                                    </br>Atlatlahucan, Morelos </br>C.P. 62840</p>
                                <hr style="border: none; border-top: 1px solid #000; margin-top: -2rem;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>