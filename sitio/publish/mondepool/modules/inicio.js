axios.defaults.headers.common['token'] = global_token;

var blogSection = new Vue({
    el: '#vue-blog-section',
    data: {
        pagina_actual: 1,
        categoria: '',
        articulos: [],
        total_de_resultados: 0,
        loaded: false
    },
    mounted: async function(){
        console.log("Vue cargó correctamente");
        await this.get_tres_articulos();
        this.initCarousel();
    },
    methods: {
        get_tres_articulos: async function(){
            try {
                let response = await axios.get(`${global_apiserver}/public/blog/articulos/paginacion/?p=${this.pagina_actual}&c=${this.categoria}`);
                this.articulos = response.data.data.slice(0, 3);
                this.total_de_resultados = this.articulos.length;
                console.log("Articulos obtenidos: ", this.articulos);
                console.log("Total de articulos: ", this.total_de_resultados);
            }
            catch(error) {
                console.log("Error al obtener los articulos: ", error);
            }
        },
        initCarousel: function(){
            this.$nextTick(() => {
                var owl = $(".team-items-3col");
			    owl.owlCarousel({
				    loop: true,
				    margin: 30,
				    autoplay: true,
				    autoplayTimeout: 8000,
				    nav: true,
				    dots: false,
				    navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"],
				    responsive: {
					    0: {
						    items: 1
					    },
					    425: {
						    items: 1
					    },
					    768: {
						    items: 2
					    },
					    1024: {
						    items: 3
					    },
					    1440: {
						    items: 3
					    }
				    }
			    });
            });
        }
    }
});