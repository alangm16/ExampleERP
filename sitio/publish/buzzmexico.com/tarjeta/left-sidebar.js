const appVueSide = new Vue({
    el: "#left-side-menu",
    data: {
        language: "es",
        text: {},
        permalink: '',
        perfil_publico: 0,
        habilitar_seccion_sitio_web: 0,
    },
    mounted() {
        this.Trans();
        this.permalink = permalink;
        this.getUser();
        //console.log('Ok Vue');
    },
    methods: {
        async showAlert(opts) {
            const alert = await Swal.fire(opts);
            return alert
        },
        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            this.perfil_publico = resUser.data.data?.HABILITAR_PERFIL_PUBLICO;
            //console.log(this.perfil_publico, "habilitado o no");
           
            // Obtener el ID de la empresa del usuario
            const empresa_id = resUser.data.data?.EMPRESA_ID ?? null;

            console.log("empresa_id", empresa_id);
      
            if (empresa_id === null) {
                this.habilitar_seccion_sitio_web = 1;
            } else {
                const resEmpresa = await axios.get(`${global_apiserver}/public/buzzmexico/empresa/habilitar_seccion_sitio_web/?empresa_id=${empresa_id}`);
                this.habilitar_seccion_sitio_web = resEmpresa.data.habilitar_seccion_sitio_web;
            }
            
            console.log("habilitar_seccion_sitio_web", this.habilitar_seccion_sitio_web);
        },
        /*async cambiarPagina(event) {
            event.preventDefault()
            if(typeof(appVue) !== 'undefined'){
                await appVue.verificarCambio();
            }
            window.location = event.path[0].href
        },*/
        setCookieLang(lang) {

            if (this.getCookiesLang() != "Lang=" + this.language) {
                window.location.reload();
            }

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
                    this.text = this.text[1]
                }
            })
            .catch(error => {
                console.log(error);
            })
         }
    }
});