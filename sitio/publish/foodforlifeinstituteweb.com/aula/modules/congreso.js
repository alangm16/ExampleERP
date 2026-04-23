axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        categoria: '',
        costos: ''
    },

    async mounted()
    {
        th = this
        console.log("VueJS OK");
        // console.log(permalink);
        // console.log(categoria);
        this.categoria = categoria;
        this.costos = costos;
        this.pdf = pdf
        window.addEventListener('message', event =>
        {
            if(event.data.type === 'hsFormCallback' && event.data.eventName === 'onFormSubmit')
            {
                //someAnalyticsLib('formSubmitted');
                Swal.fire(
                {
                    title: 'Datos enviados',
                    text: "¿Quiéres descargar el programa?",
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Descargar',
                    cancelButtonText: 'Cerrar'
                }).then((result) =>
                {
                    if(result.isConfirmed)
                    {
                        th.descargar_pdf();
                    }
                })
            }
        });
    },

    methods:
    {
        inscribirse(fecha)
        {
            if(logged_in)
            {
                window.location = `./compra-taller/${permalink}?fecha=${fecha}`;
            }
            else
            {
                this.abrirPopup();
            }
        },

        descargar_pdf()
        {
            var link = document.createElement('a');
            link.href = `${global_public_repo}/` + this.pdf;
            //link.download = 'BROCHURE.pdf';
            link.click();
        },

        modal()
        {
            $("#modal-diplomado").modal("show");
        },

        abrirPopup: function()
        {
            if(popup == "login")
            {
                document.querySelector("#overlay").classList.add('active');
                document.querySelector("#popup").classList.add('active');
            }
            else
            {
                document.querySelector("#overlay-registro").classList.add('active');
                document.querySelector("#popup-registro").classList.add('active');
            }
        },
    }
});
