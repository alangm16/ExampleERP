axios.defaults.headers.common['token'] = global_token;

var app = new Vue({
	el: '#vue-app-blog',
	data: {
		busqueda:"",
		total_de_resultados:"",
		categoria:"",
		almacen:"",
		proveedor: "",
		todas_categorias:[],
		todos_almacenes:[],
		lista_proveedores:[],
		articulos: [],
		users:[],
		total_de_paginas:null,
		resultados_por_pagina:50,
		arrArticulos:[],
		pagina_actual:1,

		/* pagina_actual:global_pagina, */
},
	mounted: async function () {
	this.get_all_categorias();
	this.get_all_articulos();
},
methods: {
	get_all_categorias: async function(){
		let th = this;
		let response = await axios.get(global_apiserver + '/public/blog/articulos/categorias/');
		th.todas_categorias = response.data.data;
	},

	ejecutar_busqueda: async function(){
		app.get_all_articulos();
	},
	ejecutar_busqueda_categoria: async function(categoria){
		this.categoria = categoria;
		console.log(this.categoria);
		app.get_all_articulos();
	},
	get_all_articulos: async function() {
		let th = this;

		if(th.busqueda === "" || th.busqueda == null){
			let response = await axios.get(global_apiserver + '/public/blog/articulos/paginacion/?p='+th.pagina_actual+'&c='+th.categoria)
			th.articulos = response.data.data;
			total_de_resultados = response.data.total;
			this.total_de_resultados = total_de_resultados;
			console.log(total_de_resultados);
		}
		else{
			let response = await axios.get(global_apiserver + '/public/blog/articulos/buscar/?b='+th.busqueda+'&p='+th.pagina_actual+'&c='+th.categoria)
			th.articulos = response.data.data;
			total_de_resultados = response.data.total;
			this.total_de_resultados = total_de_resultados;
			console.log(total_de_resultados);
			console.log(response)
		}
		/* th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina);  */
	},
  }
});