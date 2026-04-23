axios.defaults.headers.common['token'] = global_token; // for all requests
axios.defaults.headers.common['sesion'] = global_token; // for all requests

const appVue = new Vue({
    el: '#vue-content',
    data: {
        language: "es",
        text: {},
        permalink: '',
        table: "",
        qrcode: {},
        claveModal: "",
        clave:'',
        tarjetas: []
    },
    watch: {
        user: {
            handler() { },
            deep: true
        },
    },
    mounted: async function() {
        this.Trans();
        this.permalink = permalink;
        await this.getUser();
        
        $('.dropify').dropify({
            messages: {
                'default': 'Arrastra y suelta tu archivo o haz click aquí',
                'replace': 'Arrastra y suelta tu archivo o haz click aquí para reemplazar',
                'remove':  'Quitar',
                'error':   'Ooops, algo salio mal.'
            },
            tpl: {
                wrap:            '<div class="dropify-wrapper"></div>',
                loader:          '<div class="dropify-loader"></div>',
                message:         '<div class="dropify-message"><span class="file-icon" /> <p>{{ default }}</p></div>',
                preview:         '<div class="dropify-preview"><span class="dropify-render"></span><div class="dropify-infos"><div class="dropify-infos-inner"><p class="dropify-infos-message">{{ replace }}</p></div></div></div>',
                filename:        '',
                clearButton:     '',
                errorLine:       '<p class="dropify-error">{{ error }}</p>',
                errorsContainer: '<div class="dropify-errors-container"><ul></ul></div>'
            },
            error: {
                'fileSize': 'La imagen es muy grande, ({{ value }}B máximo. Utilice Paint o un compresor online de imágenes para disminuir su tamaño).',/*
                'minWidth': 'The image width is too small ({{ value }}}px min).',
                'maxWidth': 'The image width is too big ({{ value }}}px max).',
                'minHeight': 'The image height is too small ({{ value }}}px min).',
                'maxHeight': 'The image height is too big ({{ value }}px max).',
                'imageFormat': 'The image format is not allowed ({{ value }} only).'*/
            }
        });

        this.misTarjetas();
        
        this.qrcode.init = new QRCode(document.getElementById("qr-buzz-url"), {
            width: 120,
            height: 120
        });      
    },

    methods: {

        async getUser() {
            const resUser = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`);
            let { ID, PERMALINK_PROFILE, FOTO, FOTO_PROFILE, FONDO_PROFILE, VIEWS, TIPO, PASSWORD_PERFIL } = resUser.data.data;
            this.user = { ID, PERMALINK_PROFILE, FOTO, FOTO_PROFILE, FONDO_PROFILE, VIEWS, TIPO, PASSWORD_PERFIL };
            if(this.user.FOTO) {
                $(".img-panel-sesion").attr("src",`${global_public_repo}/${this.user.FOTO}`);
            }
            if(this.user.PERMALINK_PROFILE) $(".buzz-mis-tarjetas").attr("href", `../${this.user.PERMALINK_PROFILE}`)
        },

        misTarjetas: async function(){
            let th = this;

            let response = await axios.get(global_apiserver + '/public/buzzmexico/misTarjetas/?permalink='+this.permalink);
            th.tarjetas = response.data.data;
            console.log(th.tarjetas);
        },
        showModalQR: async function(clave) {
            let url = "hola.buzz/r/"+clave;

            this.claveModal = url;
            $("#modal-qr").modal("show");
            this.qrcode.init.makeCode(`https://${url}`);
            this.qrcode.link = url;
        },

        descargarQR: function() {
            let uri = document.querySelector('#qr-buzz-url').querySelector('img').src;
            let link = document.createElement("a");
            link.download = this.claveModal.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replaceAll("/", "-") + '.jpg';
            link.href = uri;
            document.getElementById("qr-buzz-url").appendChild(link);
            link.click();
            document.getElementById("qr-buzz-url").removeChild(link);
            
        },
        cerrarModal: function() {
            $("#modal-qr").modal("hide");
            $("#modal-desconcetar-usuario").modal("hide");
        },

        modalDesconectarUsuario: async function(clave){
            this.clave = clave;
            $("#modal-desconcetar-usuario").modal("show");
        },

        desconectarUsuario: async function() {
            const response = await axios.put(global_apiserver + '/public/buzzmexico/desconectar_tarjeta_usuario/?clave='+this.clave);
            console.log(this.clave);
            const data = response.data;
            console.log(data);
        
            if (data.response === 'success')
                Swal.fire({
                    title: 'Éxito',
                    text: data.message,
                    icon: 'success',
                }).then(() => {window.location.reload()})
            else
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                }).then(() => {window.location.reload()})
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
                    this.text = this.text[12]
                }
            })
            .catch(error => {
                console.log(error);
            })
         }
    },
});