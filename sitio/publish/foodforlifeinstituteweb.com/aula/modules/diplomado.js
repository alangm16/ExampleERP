axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        categoria: '',
        costos: '',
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
        inscribirse()
        {
            //window.location = "../compra-taller/"+permalink;
            if(logged_in)
            {
                window.location = `${ref_rel}compra-taller/${permalink}`;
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
            link.target = '_blank'; // Abre el enlace en una nueva ventana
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
/* var btnAbrirPopup = document.getElementById('btn-abrir-popup'),
    overlay = document.getElementById('overlay'),
    popup = document.getElementById('popup'),
    btnCerrarPopup = document.getElementById('btn-cerrar-popup'),
    login = document.getElementById('login'),
    registropopup = document.getElementById('registro'),
    overlayre = document.getElementById('overlay-registro'),
    popupre = document.getElementById('popup-registro'),
    btnCerrarPopupre = document.getElementById('btn-cerrar-popupre');

btnAbrirPopup.addEventListener('click', function(){
    overlay.classList.add('active');
    popup.classList.add('active');
});

btnCerrarPopup.addEventListener('click', function(e){
    e.preventDefault();
    overlay.classList.remove('active');
    popup.classList.remove('active');

});

btnCerrarPopupre.addEventListener('click', function(e){
    e.preventDefault();
    overlayre.classList.remove('active');
    popupre.classList.remove('active');

});

var btnRegistrar=document.getElementById("btnRegistrar");
btnRegistrar.addEventListener('click', function(){
    overlay.classList.remove('active');
    popup.classList.remove('active');
    overlayre.classList.add('active');
    popupre.classList.add('active');
});

var btnAbrirLo=document.getElementById("btn-abrir-popuplo");
btnAbrirLo.addEventListener('click', function(){
    overlayre.classList.remove('active');
    popupre.classList.remove('active');
    overlay.classList.add('active');
    popup.classList.add('active');
}); */
