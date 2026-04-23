axios.defaults.headers.common['token'] = global_token; // for all requests

const appVue = new Vue({
    el: '#vue-content',
    data: {
        r: "",
        url: 'gato.com',
        permalink:''
    },
    watch: {
    },
    async mounted() {
        this.geturl();
        this.fetchData();
    },

    methods: {
        geturl() {
            let queryString = window.location.search;
            let urlParams = new URLSearchParams(queryString);
            this.r = urlParams.get('r');
            console.log(this.r);
        },
        copiarportapapeles(){
            const textarea = document.createElement('textarea');
            textarea.value = this.r;
            //metodo donde se crea una area de texto fantasma para copiarla al portapapeles
            document.body.appendChild(textarea);
            textarea.select();
            try {
                document.execCommand('copy');
            } catch (err) {
            } finally {
                document.body.removeChild(textarea);
            }
            //en futuro puede ser deprecado por lo que podría fallar si se sube la versión de .js
            /* setTimeout( function() { window.open('https://dev.clevertechnology.com.mx/dev/helena/clevercloud/sitio/publish/buzzmexico.com/tarjeta/trendy-card?r=link', '_blank')}, 1000 ); */
        },
        fetchData() {
            // Realizar la solicitud GET al servidor PHP con el valor de r como parámetro
            axios.get(global_apiserver + '/public/buzzmexico/permalink_empresarial/?clave=' + this.r)
            .then(response => {
                // Manejar la respuesta del servidor
                console.log(response.data);
                if (response.data.response === "success") {
                    this.permalink = response.data.permalink;
                    // Verificar si el permalink no está vacío
                    if (this.permalink !== false) {
                        this.permalink = this.permalink; // Agregar "/" al final del permalink
                    }else{
                        this.permalink = "login";
                    }
        
                    console.log('Valor de permalink:', this.permalink);
                } else {
                    
                    console.error('Error:', response.data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        },
    },
});


