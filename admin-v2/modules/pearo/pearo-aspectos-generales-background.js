axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        background: {},    
        table: "",    
        id: null,
        txtVac:"",
        txtPar:"",
        txtFam:"",          
        txtPue:"",
        txtEmp:"",
        txtOfr:"",
        txtCon:"",
        txtTra:"",
        txtFut:"",
        txtPal:"",
        Animo:"",
        Orden:"",
        Limpieza:"",
        Inmueble:"",
        Mobiliario:"",
        Disponibilidad: "",
        Puntualidad:"",
        Actitud:"",
        Interes:"",
        Estabilidad:"",
        Experiencia:"",
        Credibilidad:""

    },
    mounted: function() { // init
        let th = this;        
        this.id = id;        
        this.obtener_background();            
        this.carga_background_archivos();
        this.carga_background_respuestas();   
        this.cambiarNombreTitulo();             
    },
    methods: {     
        addColumn :function(id){

            $(`#${id}`).repeater({
                initEmpty: false,

                defaultValues: {
                    'text-input': 'foo'
                },

                show: function () {
                    $(this).slideDown();
                },

                hide: function (deleteElement) {
                    $(this).slideUp(deleteElement);
                }
            });

        },           
        obtener_background:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/pearo/background_check_id/?id=' + this.id )
            .then(response => {                
                this.background = response.data;                              
            }).catch(error => {
                 console.log(error);
            });
        },    
        carga_background_archivos: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/background_check_archivos/?id=' + this.id )
                .then(response => {                    
                    let background_checks = response.data.data;
                    th.background_checks = background_checks;                                 
                    this.table = $('#datatable-background-archivos').DataTable({
                        responsive: true,
                        pageLength: 50,                        
                        data: background_checks,
                        columns: [{
                                data: 'NOMBRE_DOCUMENTO',                                                                
                            },
                            {
                                data: 'FECHA',                                
                            },
                            {
                                data: 'NOMBRE_USUARIO',
                            },
                            {
                                data: 'COMENTARIOS',                                
                            },
                            {
                                data: 'ARCHIVO',
                                render: function (data, type, full, meta) {                                      
                                    return `<a href="${GLOBAL_PUBLIC_REPO}/${data}" target="_blank">Ir al archivo</a>`;                                
                                }
                            },
                            
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',                            
                        ],
                        order: [
                        ],
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron archivos de Background Check",
                            infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix: "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No hay datos disponibles",
                            aria: {
                                sortAscending: ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        
                    });
                
                })
                .catch(function (error) {
                    console.log(error);
                })
        },


        carga_background_respuestas: function(){
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/background_check_respuestas_aspectos_generales/?id=' + this.id)
                .then(response => {
                    //console.log(response);
                    let respuestas = response.data.data;
                    //console.log(respuestas);
                    if(respuestas){
                        respuestas.forEach(function(respuesta, index, array){
                            if(respuesta.ID_PREGUNTA == 1){
                                th.txtVac = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 2){
                                th.txtPar = respuesta.RESPUESTA;  
                            }else if(respuesta.ID_PREGUNTA == 3){
                                th.txtFam = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 4){
                                th.txtPue = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 6){
                                th.txtEmp = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 7){
                                th.txtOfr = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 8){
                                th.txtCon = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 9){
                                th.txtTra = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 10){
                                th.txtFut = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 11){
                                th.txtPal = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 12){
                                th.Animo = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 109){
                                th.Orden = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 110){
                                th.Limpieza = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 111){
                                th.Inmueble = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 112){
                                th.Mobiliario = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 113){
                                th.Disponibilidad = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 114){
                                th.Puntualidad = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 115){
                                th.Actitud = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 116){
                                th.Interes = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 117){
                                th.Estabilidad = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 118){
                                th.Experiencia = respuesta.RESPUESTA;
                            }else if(respuesta.ID_PREGUNTA == 119){
                                th.Credibilidad = respuesta.RESPUESTA;
                            }
                        });
                    }
                })
                .catch(function(error){
                    console.log(error);
                })
        },
        guardar_background_respuestas: function(){
            let th = this;
            this.respuestas=[];
            if(!this.txtVac){return toastr.error("Responde la pregunta de cómo se enteró de la vacante");}else{
                let obj = {'idPregunta': 1, 'idBackground': this.id, 'respuesta': this.txtVac};
                this.respuestas.push(obj);
            }    
            if(!this.txtPar){return toastr.error("Responde la pregunta si algún familiar se encuentra laborando en la empresa y cuál es su parentesco");}else{
                let obj = {'idPregunta': 2, 'idBackground': this.id, 'respuesta': this.txtPar};
                this.respuestas.push(obj);
            }
            if(!this.txtFam){return toastr.error("Responde con el nombre y puesto del familiar (N/A)");}else{
                let obj = {'idPregunta': 3, 'idBackground': this.id, 'respuesta': this.txtFam};
                this.respuestas.push(obj);
            }
            if(!this.txtPue){return toastr.error("Responde la pregunta si ha laborado anteriormente con la empresa? Mencione periodo y puesto");}else{
                let obj = {'idPregunta': 4, 'idBackground': this.id, 'respuesta': this.txtPue};
                this.respuestas.push(obj);
            }
            if(!this.txtEmp){return toastr.error("Responde la pregunta sobre qué es lo que más le gusta del empleo");}else{
                let obj = {'idPregunta': 6, 'idBackground': this.id, 'respuesta': this.txtEmp};
                this.respuestas.push(obj);
            }
            if(!this.txtOfr){return toastr.error("Responde la pregunta sobre como considera el trabajo en base a lo que te han ofrecido");}else{
                let obj = {'idPregunta': 7, 'idBackground': this.id, 'respuesta': this.txtOfr};
                this.respuestas.push(obj);
            }
            if(!this.txtCon){return toastr.error("Responde la pregunta sobre porque consideras que te deberían contratar");}else{
                let obj = {'idPregunta': 8, 'idBackground': this.id, 'respuesta': this.txtCon};
                this.respuestas.push(obj);
            }
            if(!this.txtTra){return toastr.error("Responde la pregunta si tendrías problemas con el traslado/transporte");}else{
                let obj = {'idPregunta': 9, 'idBackground': this.id, 'respuesta': this.txtTra};
                this.respuestas.push(obj);
            }
            if(!this.txtFut){return toastr.error("Responde la pregunta de cuales son tus proyectos a futuro");}else{
                let obj = {'idPregunta': 10, 'idBackground': this.id, 'respuesta': this.txtFut};
                this.respuestas.push(obj);
            }
            if(!this.txtPal){return toastr.error("Responde la pregunta de como te auto describes en 5 palabras");}else{
                let obj = {'idPregunta': 11, 'idBackground': this.id, 'respuesta': this.txtPal};
                this.respuestas.push(obj);
            }
            if(!this.Animo){return toastr.error("Elige el estado de ánimo");}else{
                let obj = {'idPregunta': 12, 'idBackground': this.id, 'respuesta': this.Animo};
                this.respuestas.push(obj);
            }
            if(!this.Orden){return toastr.error("Elige como es el orden del interior donde habita");}else{
                let obj = {'idPregunta': 109, 'idBackground': this.id, 'respuesta': this.Orden};
                this.respuestas.push(obj);
            }
            if(!this.Limpieza){return toastr.error("Elige como es la limpieza del interior donde habita");}else{
                let obj = {'idPregunta': 110, 'idBackground': this.id, 'respuesta': this.Limpieza};
                this.respuestas.push(obj);
            }
            if(!this.Inmueble){return toastr.error("Elige como es el inmueble del interior donde habita");}else{
                let obj = {'idPregunta': 111, 'idBackground': this.id, 'respuesta': this.Inmueble};
                this.respuestas.push(obj);
            }
            if(!this.Mobiliario){return toastr.error("Elige como es el mobiliario del interior donde habita");}else{
                let obj = {'idPregunta': 112, 'idBackground': this.id, 'respuesta': this.Mobiliario};
                this.respuestas.push(obj);
            }
            if(!this.Disponibilidad){return toastr.error("Elige como es la disponibilidad del entrevistado");}else{
                let obj = {'idPregunta': 113, 'idBackground': this.id, 'respuesta': this.Disponibilidad};
                this.respuestas.push(obj);
            }
            if(!this.Puntualidad){return toastr.error("Elige como es la puntualidad del entrevistado");}else{
                let obj = {'idPregunta': 114, 'idBackground': this.id, 'respuesta': this.Puntualidad};
                this.respuestas.push(obj);
            }
            if(!this.Puntualidad){return toastr.error("Elige como es la puntualidad del entrevistado");}else{
                let obj = {'idPregunta': 114, 'idBackground': this.id, 'respuesta': this.Puntualidad};
                this.respuestas.push(obj);
            }
            if(!this.Actitud){return toastr.error("Elige como es la actitud del entrevistado");}else{
                let obj = {'idPregunta': 115, 'idBackground': this.id, 'respuesta': this.Actitud};
                this.respuestas.push(obj);
            }
            if(!this.Interes){return toastr.error("Elige como es el interes del entrevistado");}else{
                let obj = {'idPregunta': 116, 'idBackground': this.id, 'respuesta': this.Interes};
                this.respuestas.push(obj);
            }
            if(!this.Estabilidad){return toastr.error("Elige como es la estabilidad econónomica del entrevistado");}else{
                let obj = {'idPregunta': 117, 'idBackground': this.id, 'respuesta': this.Estabilidad};
                this.respuestas.push(obj);
            }
            if(!this.Experiencia){return toastr.error("Elige como es la experiencia en el puesto del entrevistado");}else{
                let obj = {'idPregunta': 118, 'idBackground': this.id, 'respuesta': this.Experiencia};
                this.respuestas.push(obj);
            }
            if(!this.Credibilidad){return toastr.error("Elige como es la credibilidad del entrevistado");}else{
                let obj = {'idPregunta': 119, 'idBackground': this.id, 'respuesta': this.Credibilidad};
                this.respuestas.push(obj);
            }
            let post_data={
                respuestas: this.respuestas
            }
            console.log(post_data);
            axios.post(GLOBAL_APISERVER + '/private/pearo/guardar_respuestas_aspectos_generales/?resp=',post_data
            ).then(function(response){
                console.log(response);
                if(response.data.response === "success"){
                    Swal.fire({
                        title: "Hecho",
                        text: "Respuestas agregadas correctamente",
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then(()=>{
                        location.reload();
                    });
                }else{
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
    }
});