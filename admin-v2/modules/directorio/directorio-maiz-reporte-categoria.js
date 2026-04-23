axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
	data: {
		categorias: [],
		subcategorias: [],
		ubicaciones_n1: [],
		ubicaciones_n2: [],
		modal_proyectos: null,
		proyectos: [],
	},
	methods: {
		getData: async function(){
			let data = await axios.get(GLOBAL_APISERVER + '/private/directorio-maiz/reporte-categoria-ubicacion/')
			this.categorias = data.data.data.categorias
			this.subcategorias = data.data.data.subcategorias
			this.ubicaciones_n1 = data.data.data.ubicaciones_n1
			this.ubicaciones_n2 = data.data.data.ubicaciones_n2
		},
		getProyectos: async function (type, id) {
			let data = await axios.get(GLOBAL_APISERVER + '/private/directorio-maiz/reporte-categoria-ubicacion/proyecto?type=' + type + '&id=' + id)
			this.proyectos = data.data.data

			this.modal_proyectos.modal('show')
		}
	},
	mounted: function(){
		this.modal_proyectos = $('#modal-proyectos').modal({show: false})
		this.getData();
	}
})