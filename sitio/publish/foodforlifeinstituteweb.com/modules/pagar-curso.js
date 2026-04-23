axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        paypal_approval_url: paypal_approval_url, //url de paypal
        mercado_pago_url: mercado_pago_url, //url de mercado pago
        id_orden: orden_id, //Id de la orden
        nuevo_metodo_pago: '',
        metodo_pago: '',
        id_usuario: '',
        fechas: [],
        precio: [],
        costo: '',
        webinar: '',
        fecha: '',
        nombre: '',
        email: '',
        telefono: '',
        tab_seleccionada: 1,
        tarjeta: '',
        mes: '',
        anio: '',
        codigo: '',
        obj_orden: {}
    },

    async mounted()
    {
        //console.log("VueJS OK");
        //this.webinar=webinar;
        //this.obtener_fechas();
    },
    methods:
    {
        cambiar_tab(tab)
        {
            this.tab_seleccionada += tab;
        },

        async inscribir()
        {
            const id_orden_value = this.id_orden;
            this.obj_orden.STATUS = "pagada";
            this.obj_orden.ID_PAGO = id_orden_value;
            await axios.put(global_apiserver + '/public/webinars/inscripcion_cupon/', this.obj_orden).then(function(response)
                {
                    if(response.data.response == "success")
                    {
                        window.location = "./pago-cupon?id=" + id_orden_value;
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: "Atención!",
                            text: response.data.message,
                            icon: "error",
                            confirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                window.location = "./inicio";
                            }
                            else
                            {}
                        })
                    }
                })
                .catch(function(error)
                {
                    toast.error(error);
                });
        },

        async actualizar_metodo_pago(metodo, id_orden) //Metodo para actualizar metodo de pago
        {
            const payload = 
            {
                id_orden: id_orden,
                nuevo_metodo_pago: metodo
            };

            await axios.post(global_apiserver + '/public/cursos/actualizar_metodo_pago/', payload)
                .then(response => {
                if(response.data.response === "success") 
                {
                    if(metodo === "paypal") 
                    {
                        window.location.href = this.paypal_approval_url;
                    } 
                    else if(metodo === "mercado_pago") 
                    {
                        window.location.href = this.mercado_pago_url;
                    }
                } 
                else 
                {
                    Swal.fire({
                    title: "Error",
                    text: response.data.message || "No se pudo actualizar el método de pago",
                    icon: "error",
                    confirmButtonText: "Ok"
                    });
                }
                })
                .catch(error => {
                toast.error(error);
                });
        }
    }
});
