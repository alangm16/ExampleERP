axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
    el: "#vue-content",
    data: {
        permalink: null,	
        datos_generales: [],
        secciones: [], 
        articulos_featured: [],
        ID:"",
        imagen: [],
        url: "",

    },
    mounted: function () {
        this.get_articulo();
    },
    methods: {
        get_articulo: async function () {
            let url = window.location.href;
            let wawa = url.split('/');
            this.permalink = wawa.slice(-1);
            let response = await axios.get(global_apiserver + '/public/blog/articulo/?articulo=' + this.permalink);
            this.datos_generales = response.data.data;
            ID = response.data.data.ID;
			this.ID = ID;
            this.get_secciones();
            this.get_featured(this.ID);
        },
        get_secciones: async function () {
            let response = await axios.get(global_apiserver + '/public/blog/articulo/secciones/?articulo=' + this.permalink);
            this.secciones = response.data.data;
            console.log(this.secciones); 
            for (const key in this.secciones) {
                let seccion = this.secciones[key];
                if (seccion.TIPO === 'youtube') {
                    this.secciones[key].VALUE = seccion.VALUE.replace("/watch?v=", "/embed/");
                };
                if (seccion.TIPO === 'imagen') {
                    this.secciones[key].VALUE = JSON.parse(seccion.VALUE);
                };
                if (seccion.TIP === 'embed'){
                    if (this.secciones[key].VALUE.includes('instagram.com/p/')) {
                        instgrm.Embeds.process()
                    }
                    if (this.secciones[key].VALUE.includes('tiktok.com/@')) {
                        this.is_tiktok = true
                        this.tiktok_url = this.data.TEXTO.match(/tiktok.com\/@[a-zA-Z0-9_]+\/video\/[a-zA-Z0-9_]+/)[0]
                    }
                    if (this.secciones[key].VALUE.includes('twitter-tweet')) {
                        twttr.widgets.load()
                    }
                }
            }
        },
        get_featured: async function () {
            let response = await axios.get(global_apiserver + '/public/blog/articulos/featured/?id_art=' + this.ID);
            this.articulos_featured = response.data.data;
        },
        copy_text: async function () {
            await navigator.clipboard.writeText(window.location.href);
            Swal.fire({
                /* position: 'top-end', */
                icon: 'success',
                title: 'Link copiado a tu portapapeles',
                showConfirmButton: false,
                timer: 1500
                });
            setTimeout(this.share_i,2500)
           
        },
        share_i: async function () {
            window.open("https://instagram.com")
        },
        share_f: async function(){
            let url = window.location.href;
            
            let share_face = "https://www.facebook.com/sharer.php?u=" + url;
            window.open(share_face,'_blank'); 
        },
        share_t: async function(){
            let url = window.location.href;
            let title = this.datos_generales.TITULO_ARTICULO;
            let share_twitter ="https://twitter.com/intent/tweet?url="+ url +"&amp;text=" + title;
            window.open(share_twitter,'_blank'); 	
            //console.log(share_twitter);	
        },
    }
});