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
	get_all_articulos: async function() {
		let th = this;

		/* if (global_busqueda == null) {  *//* ?p='+th.pagina_actual+'&c='+global_categoria+'&a='+global_almacen+'&pr='+global_proveedor */
			let response = await axios.get(global_apiserver + '/public/blog/articulos/activos/')
			th.articulos = response.data.data;
			/* th.total_de_resultados = response.data.total; */
			/* console.log(total_de_resultados) */
		/* } */
		/*  else{ //Cuando si hay búsqueda se solicita al servicio
			let response = await axios.get(GLOBAL_APISERVER + '/private/kubotix/inventario/buscar/productos/?b='+global_busqueda+'&p='+th.pagina_actual+'&c='+global_categoria+'&a='+global_almacen+'&pr='+global_proveedor)
			th.productos = response.data.data;
			appSearch.total_de_resultados = response.data.total;
		}
		th.total_de_paginas = Math.ceil(appSearch.total_de_resultados / th.resultados_por_pagina); */
	},
  }
});