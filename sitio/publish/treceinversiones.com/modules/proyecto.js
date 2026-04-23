axios.defaults.headers.common['token'] = global_token; // for all requests

var app = new Vue({
    el: '#informacion-proyecto',
    data: { 
        proyectos: [],
        usuario: { },
        proyecto: {},
        fecha:"",        
        loanding: false,
        proyecto_sesion: null,
        notigen: [],
        id_proyecto: "",        
        fotos: [],
        capital: capital,
        deuda: deuda,
        tasa: '',
        cantidad_invertir: '',
        cantidad_invertird: '',
        ganancia: '',
        totali: '',
        mostrar: false,
        inversionista: inversionista,
        proyectoJ: proyectoJ
    },
    mounted: async function() {
        let th = this     
        this.proyecto.ID = id; 
        this.obtener_noticias(); 
        this.obtener_fotos();

        var myCarousel = document.querySelector('#carouselExampleControls')
        var myModalEl = document.getElementById('exampleModal')

        myModalEl.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget
            var bsCarousel = bootstrap.Carousel.getInstance(myCarousel)
            bsCarousel.to(trigger.dataset.bsSlideTo)
        })

        $(".popup-images").click(function()
        {
            $("#exampleModal").modal("show");
        });

        $(document).ready(function()
        {
            $('oembed').each(function () 
            {
                let urlOriginal = $(this).attr("url");
                let IdVideo = urlOriginal.indexOf("youtu.be/")>-1? urlOriginal.substring(urlOriginal.indexOf("youtu.be/")+9, urlOriginal.length) : ( urlOriginal.substring(urlOriginal.indexOf("v=")+2, urlOriginal.indexOf("&")>-1? urlOriginal.indexOf("&"): urlOriginal.length) );
                let urlEmbedded = "https://www.youtube.com/embed/" + IdVideo;
                let html =  `<div class="embed-responsive embed-responsive-16by9"><iframe class="w-100 embed-responsive-item" src="`+urlEmbedded+`" > </iframe></div>`;
                $(this).replaceWith(html);
            });
        }
        );
    },
    methods: {
            obtener_noticias: async function() {
            try {        
                 let params = {
                    id: this.proyecto.ID
                }         
                let response = await axios.get(global_apiserver+ '/public/crowfounding/noticias/proyectos/actualizaciones/', { params });
                let { data: notigen = [] } = response.data;
                this.notigen = notigen; 
                this.noticias = response.data;            
                this.$nextTick(() => {
                        $('.test-popup-link').magnificPopup({
                          type: 'image',
                          gallery:{
                            enabled:true,
                            gallery: {
                            enabled: false, 
                            preload: [0,2], 
                            navigateByImgClick: true,
                            arrowMarkup: '<button title="%title%" type="button" class="mfp-arrow mfp-arrow-%dir%"></button>', 
                            tPrev: 'Previous (Left arrow key)',
                            tNext: 'Next (Right arrow key)', 
                            tCounter: '<span class="mfp-counter">%curr% of %total%</span>' 
                            }
                          }
                        });
                    })                
            } catch (error) {
                console.log(error);
            }
            },  
            obtener_fotos: async function() {
            try {    
                 let params = {
                    id: this.proyecto.ID
                }             
                let response = await axios.get(global_apiserver+ '/public/crowfounding/proyecto/fotos/id/', { params });
                let { data: fotos = [] } = response.data;
                this.fotos = fotos;              
                this.$nextTick(() => {
                        $('.test-popup-link-gallery').magnificPopup({
                          type: 'image',
                          gallery:{
                            enabled:true,
                            gallery: {
                            enabled: false, 
                            preload: [0,2], 
                            navigateByImgClick: true,
                            arrowMarkup: '<button title="%title%" type="button" class="mfp-arrow mfp-arrow-%dir%"></button>', 
                            tPrev: 'Previous (Left arrow key)', 
                            tNext: 'Next (Right arrow key)', 
                            tCounter: '<span class="mfp-counter">%curr% of %total%</span>' 
                            }
                          }
                        });
                    })                 
            } catch (error) {
                console.log(error);
            }
            },   
            formatear_fecha: function(fecha){

                var timestamp = Date.parse(fecha);
                var dateObject = new Date(fecha.replace(/-/g, "/"));
                var date = dateObject;
                var options = {
                    weekday: "long",
                    year: "numeric",
                    month: "long",
                    day: "numeric"
                };               
                return  date.toLocaleDateString('es-MX',options)                
            },
        obtenerTasa: function(){
            if(this.tasa === "capital"){
                return this.capital + "%";
            }else if(this.tasa === "deuda"){
                return this.deuda + "%";
            }else{
                return "";
            }
        },
        calcularInversion: function(){
            if((this.tasa === "capital" || this.tasa === "deuda") && this.cantidad_invertir != ""){                
                if(this.tasa === "capital"){
                    let cantidad_invertida = parseFloat(this.cantidad_invertir);
                    let cantidad_invertidaStr = cantidad_invertida + "";
                    if(cantidad_invertidaStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            cantidad_invertidaStr = "$" + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(cantidad_invertidaStr.match(/\d+[.]\d/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+[.]\d/g)[0].length){
                            cantidad_invertidaStr = "$" + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(cantidad_invertidaStr.match(/\d+/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+/g)[0].length){
                            cantidad_invertidaStr = "$" + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.cantidad_invertird = cantidad_invertidaStr;
                    let tasa_capital = parseFloat(this.capital) / 100;
                    let ganancia = cantidad_invertida * tasa_capital;
                    let gananciaStr = ganancia + "";
                    if(gananciaStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            gananciaStr = "$" + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(gananciaStr.match(/\d+[.]\d/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+[.]\d/g)[0].length){
                            gananciaStr = "$" + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(gananciaStr.match(/\d+/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+/g)[0].length){
                            gananciaStr = "$" + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.ganancia = gananciaStr;
                    let total = cantidad_invertida + ganancia;
                    let totalStr = total + "";
                    if(totalStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(totalStr.length === totalStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            totalStr = "$" + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(totalStr.match(/\d+[.]\d/g) != null){
                        if(totalStr.length === totalStr.match(/\d+[.]\d/g)[0].length){
                            totalStr = "$" + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(totalStr.match(/\d+/g) != null){
                        if(totalStr.length === totalStr.match(/\d+/g)[0].length){
                            totalStr = "$" + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.totali = totalStr;
                    this.mostrar = true;
                }else if(this.tasa === "deuda"){
                    let cantidad_invertida = parseFloat(this.cantidad_invertir);
                    let cantidad_invertidaStr = cantidad_invertida + "";
                    if(cantidad_invertidaStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            cantidad_invertidaStr = "$" + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(cantidad_invertidaStr.match(/\d+[.]\d/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+[.]\d/g)[0].length){
                            cantidad_invertidaStr = "$" + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(cantidad_invertidaStr.match(/\d+/g) != null){
                        if(cantidad_invertidaStr.length === cantidad_invertidaStr.match(/\d+/g)[0].length){
                            cantidad_invertidaStr = "$" + Intl.NumberFormat('ja-JP').format(cantidad_invertidaStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.cantidad_invertird = cantidad_invertidaStr;
                    let tasa_deuda = parseFloat(this.deuda) / 100;
                    let ganancia = cantidad_invertida * tasa_deuda;
                    let gananciaStr = ganancia + "";
                    if(gananciaStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            gananciaStr = "$" + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(gananciaStr.match(/\d+[.]\d/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+[.]\d/g)[0].length){
                            gananciaStr = "$" + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(gananciaStr.match(/\d+/g) != null){
                        if(gananciaStr.length === gananciaStr.match(/\d+/g)[0].length){
                            gananciaStr = "$" + Intl.NumberFormat('ja-JP').format(gananciaStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.ganancia = gananciaStr;
                    let total = cantidad_invertida + ganancia;
                    let totalStr = total + "";
                    if(totalStr.match(/\d+[.]\d\d\d*/g) != null){
                        if(totalStr.length === totalStr.match(/\d+[.]\d\d\d*/g)[0].length){
                            totalStr = "$" + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+[.]\d\d/g)[0]);
                        }
                    }else if(totalStr.match(/\d+[.]\d/g) != null){
                        if(totalStr.length === totalStr.match(/\d+[.]\d/g)[0].length){
                            totalStr = "$" + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+[.]\d/g)[0]) + "0";
                        }
                    }else if(totalStr.match(/\d+/g) != null){
                        if(totalStr.length === totalStr.match(/\d+/g)[0].length){
                            totalStr = "$" + Intl.NumberFormat('ja-JP').format(totalStr.match(/\d+/g)[0]) + ".00";
                        }
                    }
                    this.totali = totalStr;
                    this.mostrar = true;
                }
            }else if(this.cantidad_invertir === ""){
                this.cantidad_invertird = "";
                this.ganancia = "";
                this.totali = "";
                this.mostrar = false;
            }
        },
        invierteAhora: function(){
            window.location.href = "../formulario";
        },
        notificarInversion: async function (){
            let nombre = this.inversionista.NOMBRE;
            nombre += this.inversionista.APELLIDOS != "" ? " " + this.inversionista.APELLIDOS : "";
            let response = await axios.post(`${global_apiserver}/public/crowfounding/notificacion/nuevo/?nombre=${nombre}&correo=${this.inversionista.EMAIL}&nombre_proyecto=${this.proyectoJ.NOMBRE}&cantidad_invertir=${this.cantidad_invertird}&tasa=${this.tasa}&porcentaje=${[this.proyectoJ.CAPITAL, this.proyectoJ.DEUDA]}`);
            if(response.data.response === "success") {
                Swal.fire({
                    title: "¡Excelente!",
                    text: "En unos momentos el equipo de trece inversiones se comunicará contigo vía correo, para mandarte los contratos y los datos de la cuenta.",
                    icon: "success",
                    comfirmButtonText: "Ok"
                });
            }else if(response.data.response === "error"){
                Swal.fire({
                    title: "¡Algo salió mal!",
                    text: "No se pudo enviar tu solicitud, por favor vuelve a intentar.",
                    icon: "error",
                    comfirmButtonText: "Ok"
                });
            }
        },
        llamar_calculadora: function(){
            document.getElementsByClassName('nav-link active')[0].classList.remove('active');
            document.getElementById('pills-5-tab').classList.add('active');
            document.getElementsByClassName('tab-pane fade show active')[0].classList.remove('show', 'active');
            document.getElementById('pills-5').classList.add('show', 'active');
            location.href = "#pills-5-tab";
        }
    },
});
