axios.defaults.headers.common['token'] = global_token; // for all requests

import TypeCarousel from './mosaics/TypeCarousel.js'
import TypeEmbed from './mosaics/TypeEmbed.js'
import TypeImage from './mosaics/TypeImage.js'
import TypeLink from './mosaics/TypeLink.js'
import TypeSocial from './mosaics/TypeSocial.js'
import TypeText from './mosaics/TypeText.js'
import TypeTitle from './mosaics/TypeTitle.js'
import TypeVideo from './mosaics/TypeVideo.js'
import TypePDF from './mosaics/TypePDF.js'
import TypeWhats from './mosaics/TypeWhats.js'
import TypeEmail from './mosaics/TypeEmail.js'
import TypeReservacion from './mosaics/TypeReservacion.js'


var app = new Vue({
    el: '#vue-content',
    components: {
        'type-carousel': TypeCarousel,
        'type-embed': TypeEmbed,
        'type-image': TypeImage,
        'type-link': TypeLink,
        'type-social': TypeSocial,
        'type-text': TypeText,
        'type-title': TypeTitle,
        'type-video': TypeVideo,
        'type-pdf': TypePDF,
        'type-whats': TypeWhats,
        'type-email': TypeEmail,
        'type-reservacion': TypeReservacion,
    },
    data: {
        language: "es",
        text: {},
        user,
        mosaics,
        nombre: "",
        mail: "",
        tel: "",
        msg: "",
        terms: "",
        clientIP: "",
    },
    mounted: function() {
        this.init();
        this.obtenerIP();
    },

    methods:{
        setCookieLang(lang) {
            var date = new Date();
            date.setTime(date.getTime() + 90 * 24 * 60 * 60 * 1000);
            console.log("Setting lang cookie to: " + lang); // Debug statement
            document.cookie = "Lang=" + lang + "; expires=" + date.toUTCString() + ";path=/";
          },
          getCookiesLang(){
            var lang = "";
            document.cookie.split('; ').forEach(
                function(cookie) {
                    if (cookie == "Lang=es" || cookie == "Lang=en" || cookie == "Lang=de") {
                      lang = cookie;
                    }
                }
            );
      
            if (lang == "" ) {
              lang = "Lang=es";
              this.setCookieLang("es");
            }
      
            return lang;
          },
          getNewTransLink() {
            var lang = this.getCookiesLang();
            if (lang == "Lang=es") {
                this.language = "es";
                console.log(global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json");
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json";
                //return "./text_spanish.json";
            } else if (lang == "Lang=en") {
                this.language = "en";
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_english.json";
            } else if (lang == "Lang=de") {
                this.language = "de";
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_german.json";
            }
          },
          ChangeTrans() {
            console.log(this.language);
            this.setCookieLang(this.language);
            this.Trans();
          },
          Trans() {
            var file = this.getNewTransLink();
            axios.get(file)
            .then(response => {
                console.log(response.data);
                if (response.status == 200) {
                    this.text = response.data;
                    this.text = this.text[11]
                }
            })
            .catch(error => {
                console.log(error);
            })
          },

        init:function(){
        },

        sendMail: function() {

            if(this.nombre === '' || this.mail === '') {

                return Swal.fire ({
                    icon: 'warning',
                    title: '¡Aviso!',
                    text: 'Debe incluir tu nombre y correo',
                });

            }

            if(this.terms == false) {

                return Swal.fire ({
                    icon: 'warning',
                    title: '¡Aviso!',
                    text: 'Debes aceptar los términos y condiciones',
                });

            }

            var params = new URLSearchParams({
                nombre : this.nombre,
                mail : this.mail,
                tel : this.tel,
                msg : this.msg,
                permprof : user.PERMALINK_PROFILE,
            });

            console.log(params);

            axios.post(`${global_apiserver}/public/buzzmexico/sendmail/?${params.toString()}`)

                .then(response => {

                    console.table(response.data.data);
                    console.log(response);

                    this.nombre = "";
                    this.mail = "";
                    this.tel = "";
                    this.msg = "";

                    if (response.data.response == 'success'){

                        return Swal.fire ({
                            icon: 'success',
                            title: '¡Muy bien!',
                            text: 'Se ha enviado tu mensaje.',
                        });

                    } else (response.response == 'error')

                        return Swal.fire ({
                            icon: 'error',
                            title: 'No pudimos enviar tu mensaje',
                            text: 'Al parecer sucedió un error, intenta de nuevo.',
                        });

                }).catch(function (error) {

                    console.log(error);

                })

        },

        async obtenerIP() {
            try{
                const data = await $.getJSON('https://api.ipify.org?format=json');
                this.clientIP = data.ip;
                const post_data = {
                    ip: this.clientIP,
                    permprof: user.PERMALINK_PROFILE,
                }
                const response = await axios.post(`${global_apiserver}/public/buzzmexico/views/`, post_data);
                
            } catch (error) {
                console.error('Error al obtener la IP', error);
            }
        }
    }
})

const lt = '<img style="height: 25px; width: auto" src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyB3aWR0aD0iNzUycHQiIGhlaWdodD0iNzUycHQiIHZlcnNpb249IjEuMSIgdmlld0JveD0iMCAwIDc1MiA3NTIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CiA8ZGVmcz4KICA8Y2xpcFBhdGggaWQ9ImEiPgogICA8cGF0aCBkPSJtMjM4IDEzOS4yMWgyNzZ2NDczLjU4aC0yNzZ6Ii8+CiAgPC9jbGlwUGF0aD4KIDwvZGVmcz4KIDxnIGNsaXAtcGF0aD0idXJsKCNhKSI+CiAgPHBhdGggZD0ibTQ0OS4wNCA2MDEuNzktMTk5LjIxLTE5OS4yMmMtNi45OTYxLTcuMDA3OC0xMC45OTYtMTYuNjgtMTAuOTk2LTI2LjU3IDAtOS44OTg0IDQtMTkuNTkgMTAuOTk2LTI2LjU2NmwxOTkuMjEtMTk5LjIxYzE0LjY2OC0xNC42OCAzOC40NjktMTQuNjggNTMuMTI5IDAgMTQuNjY4IDE0LjY2OCAxNC42NjggMzguNDM4IDAgNTMuMTA5bC0xNzIuNjYgMTcyLjY3IDE3Mi42NyAxNzIuNjZjMTQuNjY4IDE0LjY2OCAxNC42NjggMzguNDY5IDAgNTMuMTI5LTcuMzM1OSA3LjMzNTktMTYuOTUzIDExLjAwOC0yNi41NTkgMTEuMDA4LTkuNjI4OSAwLTE5LjIzNC0zLjY2NDEtMjYuNTc4LTExLjAwOHoiLz4KIDwvZz4KPC9zdmc+Cg==" alt="Less Than Symbol Icon 517807" class="styles__Image-sc-2erpfv-1 gbnltd">';
const gt = '<img style="height: 25px; width: auto" src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyB3aWR0aD0iNzUycHQiIGhlaWdodD0iNzUycHQiIHZlcnNpb249IjEuMSIgdmlld0JveD0iMCAwIDc1MiA3NTIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CiA8ZGVmcz4KICA8Y2xpcFBhdGggaWQ9ImEiPgogICA8cGF0aCBkPSJtMjM4IDEzOS4yMWgyNzZ2NDczLjU4aC0yNzZ6Ii8+CiAgPC9jbGlwUGF0aD4KIDwvZGVmcz4KIDxnIGNsaXAtcGF0aD0idXJsKCNhKSI+CiAgPHBhdGggZD0ibTI0OS44NCA2MDEuNzhjLTE0LjY4LTE0LjY2OC0xNC42OC0zOC40NjkgMC01My4xMjlsMTcyLjY1LTE3Mi42Ny0xNzIuNjUtMTcyLjYzdjAuMDE5NTMxYy0xNC42NjgtMTQuNjY4LTE0LjY4LTM4LjQ2OSAwLTUzLjEyOSAxNC42NDEtMTQuNjg4IDM4LjQzOC0xNC42ODggNTMuMTMzLTAuMDI3MzQ0bDE5OS4xOSAxOTkuMjNjNy4wMDc4IDYuOTc2NiAxMS4wMDggMTYuNjY4IDExLjAwOCAyNi41NTkgMCA5Ljg5ODQtNCAxOS41NjItMTEuMDA4IDI2LjU2NmwtMTk5LjE5IDE5OS4yM2MtNy4zNDM4IDcuMzM1OS0xNi45NjEgMTAuOTk2LTI2LjU2NiAxMC45OTYtOS42MTcyIDAuMDAzOTA3LTE5LjIzNC0zLjY2MDItMjYuNTY2LTExLjAxMnoiLz4KIDwvZz4KPC9zdmc+Cg==" alt="Greater Than Icon 517805" class="styles__Image-sc-2erpfv-1 gbnltd">'

$('.owl-carousel').owlCarousel({
    center:false,
    loop:true,
    margin:10,
    nav:true,
    navText:[lt,gt],
    autoplay:false,
    autoplayTimeout:5000,
    autoplayHoverPause:true,
    autoHeight:true,
    responsive:{
        0:{
            items:1,
        },
        768:{
            items:1,
        }
    }
});

$(window).on("load", () => {
    $('.owl-carousel').trigger('refresh.owl.carousel');
});
