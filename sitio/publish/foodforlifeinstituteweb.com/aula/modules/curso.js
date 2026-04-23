axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-taller',
    data:
    {
        categoria: '',
        costos: '',
        curso: {},
        fechas_objeto: {},
        fechas: '',
        horario: '',
        accordionOpen: false,
        descripcion_l_filtrada: '',
    },

    mounted()
    {
        th = this
        //console.log("VueJS curso OK");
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
        this.get_dropin_information().then(() =>
        {
            // Reinicializar Foundation.js después de cargar los datos
            $(document).foundation();
        });
    },

    computed:
    {
        videoSrc()
        {
            return global_public_repo + this.curso.LINK_VIDEO;
        }
    },

    methods:
    {
        get_dropin_information: async function()
        {
            let url = window.location.href;
            let wawa = url.split('/');
            let permalink = wawa.slice(-1);
            let response = await axios.get(global_apiserver + "/public/webinars/webinar/?permalink=" + permalink);
            this.curso = response.data.data;
            let response2 = await axios.get(global_apiserver + "/public/webinars/fecha/?id=" + this.curso.ID);
            this.fechas_objeto = response2.data.data;
            this.fechas = '';
            if(this.fechas_objeto != undefined && this.fechas_objeto.length > 0)
            {
                this.fechas += 'Fechas disponibles: ';
                // Función para convertir la fecha en un formato más legible
                let meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

                function formatearFecha(fecha)
                {
                    // Convertir la fecha a objeto Date
                    var fechaObjeto = new Date(fecha);
                    // Obtener el día, mes y año
                    var dia = fechaObjeto.getDate();
                    var mes = meses[fechaObjeto.getMonth()];
                    var año = fechaObjeto.getFullYear();
                    // Crear la cadena de texto formateada
                    var fechaFormateada = dia + 1 + ' de ' + mes + ' del ' + año;
                    return fechaFormateada;
                }
                this.fechas_objeto.forEach(element =>
                {
                    var fechaFormateada = formatearFecha(element.FECHA_INICIO);
                    this.fechas += fechaFormateada + ", ";
                });
                // Eliminar la coma extra al final
                this.fechas = this.fechas.slice(0, -2);
            }
            else
            {
                this.fechas = 'No hay fechas disponibles';
            }
            this.horario = this.curso.HORARIO;
            if(this.horario === '')
            {
                this.horario = 'No hay horario disponible';
            }
            this.descripcion_l_filtrada = this.curso.DESCRIPCION_LARGA.replace(/<\/?p[^>]*>/gi, '');
            this.descripcion_l_filtrada = this.descripcion_l_filtrada.replace(/&nbsp;/gi, '');
        },

        toggleAccordion()
        {
            this.accordionOpen = !this.accordionOpen;
        },
        // Función para convertir la fecha en un formato más legible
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
