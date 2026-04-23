export default {
    props: ['data'],
    template: /* html */`
    <div
        :class="['frame mosaico', data.collapse !== -1 ? 'collapse' : '', data.MOSTRAR === '1' ? 'show' : '']"
        :id="data.collapse !== -1 ? 'collapse' + data.collapse : 'collapse'"
    >
        <!--a :href="globalPublicRepo +  data.LINK" target="_blank"-->
        <a id="element-action-show-reserva" @click.once="showFormReserva">
            <div class="sidebar">
                <div class="custom-element" style="display: flex;align-items: center;">
                    <div class="tile-leading">
                        <img
                            v-if="data.IMAGEN"
                            :src="globalPublicRepo + data.IMAGEN"
                            id="image-complete"
                            :class="[user.COLOR.startsWith('#') ? 'custom' : user.COLOR, 'img-center']"
                        >
                        <div
                            v-else
                            :class="'container-custom background ' + user.COLOR"
                            style="background-image: url('./tarjeta/assets/img/WHITE.PNG')"
                        ></div>
                    </div>
                    <div
                        class="custom-element-interior"
                        :class="user.COLOR.startsWith('#') ? 'custom' : user.COLOR"
                        style="border-radius: 10px"
                    >
                        <div class="custom-element-text" style="width: 85%;">
                            <span class="tile-title fix-texto-mosaicos">
                                {{ data.TITULO }}
                            </span><br>
                            <span class="tile-subtitle fix-texto-mosaicos">
                                {{ data.TEXTO }}
                            </span>
                        </div>
                        <div class="custom-element-action">
                            <span class="color" :class="user.COLOR.startsWith('#') ? 'custom' : user.COLOR">
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </a>
        <div id="prueba">
        </div>
    </div>

    
    `,
    data() {
        return {
            
        }
    },
    methods: {
        showFormReserva() {
            let data = this.data;
            let formViewHtml = `
            <div class="sidebar">
                <div class="custom-element" style="display: flex;align-items: center; ${$(window).width() < 390 ? 'width: 95%;':$(window).width() <= 767 ? 'width: 94%;':''}">
                    <div class="tile-leading" style="align-self: flex-start; justify-self: flex-start;">
                        ${
                            data.IMAGEN?`
                                <img
                                    
                                    id="image-complete"
                                    class="img-mosaico-reservacion ${user.COLOR.startsWith('#') ? 'custom' : user.COLOR} img-center"
                                >
                            ` : `
                                <div
                                    class="container-custom background ${user.COLOR}"
                                    style="background-image: url('./tarjeta/assets/img/WHITE.PNG')"
                                ></div>
                            `
                        }
                    </div>
                    <div
                        class="row custom-element-interior ${user.COLOR.startsWith('#') ? 'custom' : user.COLOR}"
                        style="border-radius: 10px"
                    >
                        <div class="row d-block w-100 d-flex flex-row custom-element-text">
                            <div class="col-9">
                                <span class="tile-title fix-texto-mosaicos">
                                    ${ data.TITULO }
                                </span><br>
                                <span class="tile-subtitle fix-texto-mosaicos">
                                    ${ data.TEXTO }
                                </span>
                            </div>
                            <div class="col-2 custom-element-action" style="position:absolute; margin-left:${$(window).width() <= 360? '31.5%': $(window).width() <= 414 ? '34.5%': $(window).width() > 767 && $(window).width() < 820? '50%' : $(window).width() < 860? '48%' : $(window).width() < 905? '45%' : $(window).width() < 965? '42%' : $(window).width() < 1025? '40%' : $(window).width() < 1070? '38%' : $(window).width() < 1130? '36%'  : $(window).width() < 1210? '34%' :'31.5%'};">
                                <span class="color ${user.COLOR.startsWith('#') ? 'custom' : user.COLOR}">
                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-12 container-inputs-reservacion" id="form-reservacion">
                            <div class="container container-form-reservacion w-100 d-block" style="display: flex; justify-content: center; align-items: center;">
                                <div class="col-12">
                                    <input type="text" placeholder="Nombre*" class="input-form-reservacion mt-3 inputs-form-reservacion text-montserrat">
                                    <input type="text" placeholder="Correo*" class="input-form-reservacion mt-3 inputs-form-reservacion text-montserrat">
                                    <input type="text" placeholder="Telefono*" class="input-form-reservacion mt-3 inputs-form-reservacion text-montserrat">
                                </div>
                                <div class="col-12" d-flex>
                                    <input type="date"  class="input-form-reservacion mt-3 input-col-2-form-reservacion-1 text-montserrat inputs-form-reservacion">
                                    <input type="time"  class="input-form-reservacion mx-6 mt-3 input-col-2-form-reservacion-2 text-montserrat inputs-form-reservacion">
                                </div>
                                <div class="col-12 mt-3 mb-2">
                                    <a class="btn btn-reservar background ${user.COLOR.startsWith('#') ? 'custom' : user.COLOR}"> Reservar </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            `;

            $("#element-action-show-reserva").fadeOut(750, function(){
                $("#element-action-show-reserva").html("");
                $("#element-action-show-reserva").html(formViewHtml);
                $(".img-mosaico-reservacion").attr("src",'./tarjeta/assets/img/icono-calendario.png');
                $("#element-action-show-reserva").fadeIn(750);
            });
        },
    }
}
