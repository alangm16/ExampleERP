axios.defaults.headers.common['token'] = global_token; // for all requests

const appVue = new Vue({
    el: '#vue-content',
    data: {
        language: "es",
        text : {},
        permalink: '',
        user: {}
    },
    watch: {
        user: {
            handler() { },
            deep: true
        }
    },
    async mounted() {
        this.Trans();
        this.permalink = permalink;
        await this.getUser();
    },
    methods: {

        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            const { ID, FOTO, PERMALINK_PROFILE, EMAIL_2, EMPRESA, TELEFONO, TELEFONO_2, FECHA_NACIMIENTO, PAGINA_WEB, TIPO, CUSTOM_SAVE_CONTACT } =  resUser.data.data
            this.user = { ID, FOTO, PERMALINK_PROFILE, EMAIL_2, EMPRESA, TELEFONO, TELEFONO_2, FECHA_NACIMIENTO, PAGINA_WEB, TIPO, CUSTOM_SAVE_CONTACT };
            
            arrows = {
                leftArrow: '<i class="fa fa-angle-left"></i>',
                rightArrow: '<i class="fa fa-angle-right"></i>'
            }

            $('#birthday').datepicker({
                // rtl: KTUtil.isRTL(),
                orientation: "top left",
                templates: arrows,
                format: 'dd/mm/yyyy',
                language: "es",
                endDate: new Date()
            }).on("change", () => {
                console.log("Changing date!");
                let fecha = $('#birthday').val().split("/");
                this.user.FECHA_NACIMIENTO = `${fecha[2]}-${fecha[1]}-${fecha[0]}`;
            });

            if(this.user.FECHA_NACIMIENTO) {
                let fecha = this.user.FECHA_NACIMIENTO.split("-");
                $("#birthday").datepicker("setDate", new Date(fecha[0], parseInt(fecha[1]) - 1, fecha[2]));
            }

            if(this.user.FOTO) {
                $(".img-panel-sesion").attr("src",`${global_public_repo}/${this.user.FOTO}`);
            }
            if(this.user.PERMALINK_PROFILE) $(".buzz-profile").attr("href", `../${this.user.PERMALINK_PROFILE}`)
        },
        async guardarDatos() {
            //modificando usuario
            await this.uploadUser();
        },

        async uploadUser() {
            let put_data;
                put_data = {
                    ID: this.user.ID,
                    TELEFONO: this.user.TELEFONO,
                    EMAIL_2: this.user.EMAIL_2,
                    EMPRESA: this.user.EMPRESA,
                    TELEFONO_2: this.user.TELEFONO_2,
                    FECHA_NACIMIENTO: this.user.FECHA_NACIMIENTO,
                    PAGINA_WEB: this.user.PAGINA_WEB,
                    CUSTOM_SAVE_CONTACT: this.user.CUSTOM_SAVE_CONTACT,
                    SECCION: "tarjeta-contacto"
                };

            const respEditar = await axios.put(global_apiserver + '/public/buzzmexico/usuario/', put_data);
            if (respEditar.data.response === 'success') {
                await this.showAlert({ icon: 'success', title: '¡Excelente!', text: 'Tus datos se han actualizado correctamente' })
            }else if(respEditar.data.response === 'warning') {
                await this.showAlert({ icon: 'warning', title: '¡Algo está mal!', text: respEditar.data.message });
            }
             else {
                await this.showAlert({ icon: 'error', title: '¡Algo está mal!', text: 'Ha ocurrido un error, intenta nuevamente más tarde' })
            }
            window.location = '';
        },
        validar_prefijo_url: function(value, opcion = "") {
            if (!/^(?:f|ht)tps?\:\/\//.test(value)) {
                url = "http://" + value; 
                if(opcion === "pagina_web") this.user.PAGINA_WEB = url;
            } 
        },
        async showAlert(opts) {
            const alert = await Swal.fire(opts);
            return alert
        },
        verificarCambio: async function() {
            let put_data;

                put_data = {
                    ID: this.user.ID,
                    TELEFONO: this.user.TELEFONO,
                    EMAIL_2: this.user.EMAIL_2,
                    EMPRESA: this.user.EMPRESA,
                    TELEFONO_2: this.user.TELEFONO_2,
                    FECHA_NACIMIENTO: this.user.FECHA_NACIMIENTO,
                    PAGINA_WEB: this.user.PAGINA_WEB,
                    SECCION: "tarjeta-contacto"
                };
                
            const response = await axios.put(global_apiserver + '/public/buzzmexico/usuario/', put_data);
            return response;
        },
        limpiarFecha:  function() {
            this.user.FECHA_NACIMIENTO = null;
            this.$refs.birthdayInput.value = "";
        },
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
                    this.text = this.text[3]
                }
            })
            .catch(error => {
                console.log(error);
            })
         }
    },
});