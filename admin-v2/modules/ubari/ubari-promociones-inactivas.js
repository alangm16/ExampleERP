axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
	data: {
        promociones: [],
        opcion_guardado: "",
        id_promocion: null,
        op_tipo_promocion: {selected:'calor'},
        valor_promocion: ''
	},
	mounted: function () {
        let th = this;
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false });
        $(".txt-porcentaje").inputmask({ alias : "numeric", min: 0, max: 100, rightAlign: false });
        this.obtener_promociones();
    },
	methods: {        
        obtener_promociones: function (){
            axios
            .get(GLOBAL_APISERVER + '/private/ubari/promociones/?activo=0')
            .then(response => {
                if(response.data.response === "error") return;
                this.promociones = response.data.data;
            })
            .catch(e => {
                console.log(e);
            })
        },
        activar_promocion: function (_id) {
            axios
            .put(GLOBAL_APISERVER + '/private/ubari/promocion/activar/?id='+_id)
            .then(response => {
                console.log(response);
                if(response.data.response === "success") {
                    Swal.fire("¡Excelente!", "Promoción activada", "success");
                    location.reload();
                }
                else {
                    toastr.error(response.data.message);
                }
            })
            .catch(e => {
                console.log(e);
            })
        },
        formatear_numero (number) {
            const exp = /(\d)(?=(\d{3})+(?!\d))/g;
            const rep = '$1,';
            return number.toString().replace(exp,rep);
        },
        on_change_tipo_promocion: function(value) {
            this.valor_promocion = null;
        },
	}
});