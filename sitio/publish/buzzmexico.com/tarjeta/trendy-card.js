axios.defaults.headers.common['token'] = global_token; // for all requests

const appVue = new Vue({
    el: '#vue-content',
    data: {
        language: "es",
		text : {},
        permalink: '',
		isEditable: false,
		clave: '',
		idUsuario: '',
    },
    async mounted() {
		this.Trans();
        this.permalink = permalink
		this.getUser()
		this.getTrendyCard()
    },
    methods: {
		getUser: async function() {
			const response = await axios.get(`${global_apiserver}/public/buzzmexico/usuario/?usuario=${this.permalink}`)
			const {ID} = response.data.data
			this.idUsuario = ID
		},
		getTrendyCard: async function() {
			const response = await axios.get(`${global_apiserver}/public/buzzmexico/redireccion/by_permalink/?ID=${this.permalink}`)
			const data = response.data

			this.isEditable = data.response === 'error'
			if (!this.isEditable) this.clave = data.data[0].CLAVE
		},
		saveTrendyCard: async function() {
			if (!this.isEditable) {
				Swal.fire({
					title: 'Error',
					text: 'No puedes editar esta tarjeta',
					icon: 'error',
					confirmButtonText: 'Ok'
				})
				return
			}

			const response = await axios.put(global_apiserver + '/public/buzzmexico/redireccion/', {
				CLAVE: this.clave,
				ID_USUARIO: this.idUsuario
			})

			const data = response.data

			if (data.response === 'error')
				Swal.fire({
					title: 'Error',
					text: data.message,
					icon: 'error',
				}).then(() => {window.location.reload()})
			else
				Swal.fire({
					title: 'Éxito',
					text: data.message,
					icon: 'success',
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
                    this.text = this.text[4]
                }
            })
            .catch(error => {
                console.log(error);
            })
         }
    },
});

new bootstrap.Tooltip(document.getElementById('tooltip-clave'), {})
