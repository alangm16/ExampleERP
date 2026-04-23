axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
		categoria: {
			ID: null,
			CATEGORIA: '',
		}
    },
    mounted: async function() {
        if(id_categoria) await this.getCategoria();
    },
    methods: {
		async getCategoria() {
			let response = await axios.get(GLOBAL_APISERVER+'/private/inventario/categoria/?id='+id_categoria)
			this.categoria = response.data.data
		},
		async saveCategoria() {
			if(this.categoria.ID)
				await this.editCategoria()
			else
				await this.newCategoria()
		},
		async newCategoria(){
			let date = new Date();
            const data = {
                CATEGORIA: this.categoria.CATEGORIA,
                FECHA_CREACION: date.getFullYear() + "-" + ("0" + (date.getMonth() + 1)).slice(-2) + "-" + ("0" + (date.getDate())).slice(-2) + " "
            }
            let response = await axios.post(GLOBAL_APISERVER + '/private/inventario/categoria/', data)
            if(response.data.response === "success"){
                await Swal.fire({
                    title: "¡Excelente!",
                    text: "Categoría agregada",
                    icon: "success",
                    comfirmButtonText: "Ok"
                })
				location.href = "./?view=inventario-categorias&menu=inventario-categorias"
			}
            else
				toastr.error(response.data.message);
        },
        async editCategoria(){
			let date = new Date();
			const data = {
                ID: this.categoria.ID,
                CATEGORIA: this.categoria.CATEGORIA,
                FECHA_ACTUALIZACION: date.getFullYear() + "-" + ("0" + (date.getMonth() + 1)).slice(-2) + "-" + ("0" + (date.getDate())).slice(-2) + " "
            }
            let response = await axios.put(GLOBAL_APISERVER + '/private/inventario/categoria/', data)
			if(response.data.response === "success"){
                await Swal.fire({
                    title: "¡Excelente!",
                    text: "Categoría actualizada",
                    icon: "success",
                    comfirmButtonText: "Ok"
                })
                location.reload();
			}
            else
                toastr.error(response.data.message);
        },
    }
});
