const TopStartThre = new Vue({
    el: "#top-side-menu-list",
    data: {
        language: "es",
        text: {},
        permalink: '',
        usertipo: {},
        permalink_empresa: null,
        perfil_publico: 0
    },
    mounted() {
        this.Trans();
        this.permalink = permalink;
        //console.log('Hi Vuetopside3');
        this.getUser();
        this.obtenerEmpresa();
    },
    methods: {
        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            //console.log("getUser3");
            this.usertipo = resUser.data.data?.TIPO;
            // this.perfil_publico = resUser.data.data.HABILITAR_PERFIL_PUBLICO;
            //console.log(this.usertipo);
            //console.log(this.perfil_publico, "hay o no");
            // this.url_redireccion = this.user.URL_REDIRECCION;
        },
        async obtenerEmpresa() {
            const resGetEmpresa = await axios.get(`${global_apiserver}/public/buzzmexico/empresa/?usuario=${this.permalink}`);
            if (resGetEmpresa.data.response === 'success') {
                this.usertipo2 = resGetEmpresa.data.data;
                this.permalink_empresa = resGetEmpresa.data.data.PERMALINK;
                console.log(this.usertipo2)
                console.log("SI HAY EMPRESA3",this.permalink_empresa)
            } else {
                console.log("No pertenece a empresa3");
            }
        },
        setCookieLang(lang) {
            var date = new Date();
            date.setTime(date.getTime() + 90 * 24 * 60 * 60 * 1000);
            console.log("Setting lang cookie to: " + lang); // Debug statement
            document.cookie = "Lang=" + lang + "; expires=" + date.toUTCString() + ";path=/";
        },
        getCookiesLang() {
            var lang = "";
            document.cookie.split('; ').forEach(
                function (cookie) {
                    if (cookie == "Lang=es" || cookie == "Lang=en" || cookie == "Lang=de") {
                        lang = cookie;
                    }
                }
            );

            if (lang == "") {
                lang = "Lang=es";
                this.setCookieLang("es");
            }

            return lang;
        },
        getNewTransLink() {
            var lang = this.getCookiesLang();
            if (lang == "Lang=es") {
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json";
            } else if (lang == "Lang=en") {
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_english.json";
            } else if (lang == "Lang=de") {
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_german.json";;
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
                        this.text = this.text[1]
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        }
    }
});

axios.defaults.headers.common['token'] = global_token; // for all requests

const TopStart = new Vue({
    el: "#top-side-menu",
    data: {
        permalink: '',
        usertipo: {}
    },
    async mounted() {
        this.permalink = permalink;
        //console.log('Hi Vuetopside1');
        this.getUser();
    },
    methods: {
        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            //console.log("getUser1");
            this.usertipo = resUser.data.data?.TIPO;
            console.log(this.usertipo);
            // this.url_redireccion = this.user.URL_REDIRECCION;
        },
    },
});

axios.defaults.headers.common['token'] = global_token; // for all requests

const TopStartTwo = new Vue({
    el: "#top-side-menu-two",
    data: {
        language: "es",
        text: {},
        permalink: '', 
        usertipo: {},
        title: ""
    },
    async mounted() {
        this.permalink = permalink;
        //console.log('Hi Vue2');
        this.getUser();
        this.Trans();
    },

    methods: {
        getTitle() {
            this.title = this.$el.getAttribute('data-header-title');
            if (this.title == "Gestiona tu Tarjeta de Presentación") {
                this.text.ManageBussinesCard = this.text.ManageOne
                console.log("Entre")
                return
            }

            if (this.title == "Gestiona tus Redes Sociales") {
                this.text.ManageBussinesCard = this.text.ManageTwo
                console.log("Entre 2")
                return
            }

            if (this.title == "Gestiona tu Tarjeta de Contacto") {
                this.text.ManageBussinesCard = this.text.ManageThree
                console.log("Entre 3")
                return
            }

            if (this.title == "Conecta tu nueva Card") {
                this.text.ManageBussinesCard = this.text.ManageFour
                console.log("Entren 4")
                return
            }

            if (this.title == "Gestiona tus tarjetas BUZZ") {
                this.text.ManageBussinesCard = this.text.ManageFive
                console.log("Entren 5")
                return
            }

            if (this.title == "Gestiona tu Perfil Público") {
                this.text.ManageBussinesCard = this.text.ManageSix
                console.log("Entre 6")
                return
            }

            if (this.title == "Gestiona tus Mosaicos") {
                this.text.ManageBussinesCard = this.text.ManageSeven
                console.log("Entre 7")
                return
            }

            if (this.title == "Soporte técnico") {
                this.text.ManageBussinesCard = this.text.Support
                console.log("Entre 8")
                return
            }

        },
        setCookieLang(lang) {
            var date = new Date();
            date.setTime(date.getTime() + 90 * 24 * 60 * 60 * 1000);
            console.log("Setting lang cookie to: " + lang); // Debug statement
            document.cookie = "Lang=" + lang + "; expires=" + date.toUTCString() + ";path=/";
        },
        getCookiesLang() {
            var lang = "";
            document.cookie.split('; ').forEach(
                function (cookie) {
                    if (cookie == "Lang=es" || cookie == "Lang=en" || cookie == "Lang=de") {
                        lang = cookie;
                    }
                }
            );

            if (lang == "") {
                lang = "Lang=es";
                this.setCookieLang("es");
            }

            return lang;
        },
        getNewTransLink() {
            var lang = this.getCookiesLang();
            if (lang == "Lang=es") {
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_spanish.json";
            } else if (lang == "Lang=en") {
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_english.json";
            } else if (lang == "Lang=de") {
                return global_apiserver.slice(0, -3) + "sitio/publish/buzzmexico.com/tarjeta/text_german.json";;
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
                        this.text = this.text[1]
                        this.getTitle();
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        },
        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            //console.log("getUser2");
            this.usertipo = resUser.data.data?.TIPO;
            console.log(this.usertipo);
            // this.url_redireccion = this.user.URL_REDIRECCION;
        },
    },
});