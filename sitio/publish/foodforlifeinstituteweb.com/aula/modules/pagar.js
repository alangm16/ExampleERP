axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        id_usuario: "",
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
        console.log("VueJS OK");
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
            this.obj_orden.STATUS = "pagada";
            this.obj_orden.ID_PAGO = id;
            await axios.put(global_apiserver + '/public/webinars/inscripcion_cupon/', this.obj_orden).then(function(response)
                {
                    //console.log(response);
                    if(response.data.response == "success")
                    {
                        window.location = "../pago-cupon?id=" + id;
                    }
                    else
                    {
                        Swal.fire(
                        {
                            title: "Atención!",
                            text: response.data.message,
                            icon: "error",
                            comfirmButtonText: "Ok"
                        }).then(result =>
                        {
                            if(result.isConfirmed)
                            {
                                window.location = "../inicio";
                            }
                            else
                            {}
                        })
                    }
                })
                .catch(function(error)
                {
                    console.log(error);
                });
        }
    }
});
