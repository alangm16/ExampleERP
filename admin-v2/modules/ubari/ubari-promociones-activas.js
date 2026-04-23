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
            .get(GLOBAL_APISERVER + '/private/ubari/promociones/?activo=1')
            .then(response => {
                if(response.data.response === "error") return;
                this.promociones = response.data.data;
            })
            .catch(e => {
                console.log(e);
            })
        },
        obtener_promocion: function (_id){
            axios
            .get(GLOBAL_APISERVER + '/private/ubari/promocion/?id=' + _id)
            .then(response => {
                if(response.data.response === "error") return;
                let { TIPO_PROMOCION, VALOR_PROMOCION } = response.data.data;
                this.op_tipo_promocion.selected = TIPO_PROMOCION;
                this.valor_promocion = VALOR_PROMOCION;
                this.id_promocion = _id;
            })
            .catch(e => {
                console.log(e);
            })
        },
        show_modal_nueva_promocion:function(_op, _id){
            if (_op == "insertar") {      
                this.op_tipo_promocion.selected = 'valor';
                this.valor_promocion = null;          
                $("#modal-nueva-promocion-label").html("Agregar promoción");
            }
            else if (_op == "editar") {
                $("#modal-nueva-promocion-label").html("Editar promoción");
                this.obtener_promocion(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-promocion").modal("show");
        },
        guardar_promocion: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_promocion();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_promocion();
            }
        },
        insertar_promocion: function () {
            let put_data = {
                TIPO_PROMOCION: this.op_tipo_promocion.selected,
                VALOR_PROMOCION: parseFloat(this.valor_promocion.replace("," , ""))
            }
            axios
            .post(GLOBAL_APISERVER + '/private/ubari/promocion/', put_data)
            .then(response => {
                console.log(response);
                if(response.data.response === "error") return;
                if (response.data.response == "success") {
                        Swal.fire("¡Excelente!", "Promoción agregada", "success");
                        location.reload();
                }
                else{
                    toastr.error(response.data.message);
                }
            })
            .catch(e => {
                console.log(e);
            })
        },
        editar_promocion: function () {
            let put_data = {
                ID: this.id_promocion,
                TIPO_PROMOCION: this.op_tipo_promocion.selected,
                VALOR_PROMOCION: parseFloat(this.valor_promocion.replace("," , ""))
            }
            axios
            .put(GLOBAL_APISERVER + '/private/ubari/promocion/', put_data)
            .then(response => {
                if(response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Datos de promoción actualizados",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                location.reload();
                            }
                        })
                }
                else {
                    toastr.error(response.data.message);
                }

            })
            .catch(e => {
                console.log(e);
            })
        },
        inactivar_promocion: function (_id) {
            Swal.fire({
                title: "¿Deseas inactivar la promocion?",
                text: "La promocion ya no podrá ser aplicada en cotizaciones y en generación de pagos",
                icon: "warning",
                showConfirmButton: true,
                confirmButtonText: "Si, inactivar",
                showCancelButton: true,
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    axios
                    .put(GLOBAL_APISERVER + '/private/ubari/promocion/inactivar/?id='+_id)
                    .then(response => {
                        if(response.data.response === "success") {
                            Swal.fire("¡Excelente!", "Promoción inactivada", "success");
                            location.reload();
                        }
                        else {
                            toastr.error(response.data.message);
                        }
                    })
                    .catch(e => {
                        console.log(e);
                    })
                }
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