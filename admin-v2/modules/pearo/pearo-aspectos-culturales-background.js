axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        background: {},    
        table: "",    
        id: null,
        agrupacion:"",
        leer:"",
        lectura:"",
        libro:"",
        tiempo:"",
        deporte:"",
        frecuencia:"",
        vacaciones:"",
        gente:"",
        trabajo:"",
        aspirante:"",
        empresa:"",
        giro:"",
        direccion:"",
        telefono:"",
        jefe:"",
        rh:"",
        fecha_ingreso:"",
        fecha_egreso:"",
        puesto_inicial:"",
        puesto_final:"",
        sueldo_inicial:"",
        sueldo_final:"",
        contrato:"",
        motivo:"",
        recomendable:"",
        fecha_investigacion:"",
        re: []
        

    },
    mounted: function() { // init
        let th = this;        
        this.id = id;        
        this.obtener_background();            
        this.carga_background_archivos();   
        this.carga_background_respuestas_culturales();         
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
        
        guardar_respuestas:function(){

            let th = this;
            this.respuestas=[];
            var nom = "";
            var count = document.getElementsByName("nombreEmergen").length;
            for (i = 0; i < count; i++) {
                nom = nom+document.getElementsByName("nombreEmergen")[i].value+",";
            }           
            if(!this.agrupacion) {return toastr.error("Escribe el tipo de agrupacion y cual");}else{
                let obj = {'idPreg': 120, 'idBack': this.id, 'resp': this.agrupacion};
                this.re.push(obj);
            } 
            if(!this.leer) {return toastr.error("Escribe si usted lee");}else{
                let obj = {'idPreg': 121, 'idBack': this.id, 'resp': this.leer};
                this.re.push(obj);
            } 
            if(!this.lectura) {return toastr.error("Escribe Ninguna, si no tiene algo que le agrade");}else{
                let obj = {'idPreg': 122, 'idBack': this.id, 'resp': this.lectura};
                this.re.push(obj);
            } 
            if(!this.libro) {return toastr.error("Escribe el ultimo libro leido");}else{
                let obj = {'idPreg': 123, 'idBack': this.id, 'resp': this.libro};
                this.re.push(obj);
            } 
            if(!this.tiempo) {return toastr.error("Escribe la actividad que realiza en su tiempo libre");}else{
                let obj = {'idPreg': 124, 'idBack': this.id, 'resp': this.tiempo};
                this.re.push(obj);
            } 
            if(!this.deporte) {return toastr.error("Escribe si practica algun deporte y cual");}else{
                let obj = {'idPreg': 125, 'idBack': this.id, 'resp': this.deporte};
                this.re.push(obj);
            } 
            if(!this.frecuencia) {return toastr.error("Escribe Ninguna, si no frecuenta ningun deporte ");}else{
                let obj = {'idPreg': 126, 'idBack': this.id, 'resp': this.frecuencia};
                this.re.push(obj);
            }           
            if(!this.vacaciones) {return toastr.error("Escribe con que frecuencia sale de vacaciones");}else{
                let obj = {'idPreg': 127, 'idBack': this.id, 'resp': this.vacaciones};
                this.re.push(obj);
            } 
            if(!this.gente) {return toastr.error("Escribe si considera relacionarce con la gente facilmente ");}else{
                let obj = {'idPreg': 128, 'idBack': this.id, 'resp': this.gente};
                this.re.push(obj);
            } 
            if(!this.trabajo) {return toastr.error("Escribe la relacion con sus compañeros de trabajo");}else{
                let obj = {'idPreg': 129, 'idBack': this.id, 'resp': this.trabajo};
                this.re.push(obj);
            } 
            if(!this.aspirante){ return toastr.error("Escribe nombre de aspirante");}else{
                let obj = {'idPreg': 130, 'idBack': this.id, 'resp': this.aspirante};
                this.re.push(obj);
            } 
            if(!this.empresa) {return toastr.error("Escribe nombre de empresa");}else{
                let obj = {'idPreg': 131, 'idBack': this.id, 'resp': this.empresa};
                this.re.push(obj);
            } 
            if(!this.giro) {return toastr.error("Escribe un giro");}else{
                let obj = {'idPreg': 145, 'idBack': this.id, 'resp': this.giro};
                this.re.push(obj);
            } 
            if(!this.direccion){ return toastr.error("Escribe una direccion");}else{
                let obj = {'idPreg': 146, 'idBack': this.id, 'resp': this.direccion};
                this.re.push(obj);
            } 
            if(!this.telefono){ return toastr.error("Escribe un telefono");}else{
                let obj = {'idPreg': 132, 'idBack': this.id, 'resp': this.telefono};
                this.re.push(obj);
            } 
            if(!this.jefe) {return toastr.error("Escribe nombre de jefe");}else{
                let obj = {'idPreg': 133, 'idBack': this.id, 'resp': this.jefe};
                this.re.push(obj);
            } 
            if(!this.rh) {return toastr.error("Escribe resposable de R.H.");}else{
                let obj = {'idPreg': 134, 'idBack': this.id, 'resp': this.rh};
                this.re.push(obj);
            } 
            if(!this.fecha_ingreso) {return toastr.error("Seleccione una una fecha de ingreso");}else{
                let obj = {'idPreg': 135, 'idBack': this.id, 'resp': this.fecha_ingreso};
                this.re.push(obj);
            } 
            if(!this.fecha_egreso) {return toastr.error("Seleccione una fecha de egreso");}else{
                let obj = {'idPreg': 136, 'idBack': this.id, 'resp': this.fecha_egreso};
                this.re.push(obj);
            } 
            if(!this.puesto_inicial) {return toastr.error("Escribe puesto inicial");}else{
                let obj = {'idPreg': 137, 'idBack': this.id, 'resp': this.puesto_inicial};
                this.re.push(obj);
            } 
            if(!this.puesto_final) {return toastr.error("Escribe puesto final");}else{
                let obj = {'idPreg': 138, 'idBack': this.id, 'resp': this.puesto_final};
                this.re.push(obj);
            } 
            if(!this.sueldo_inicial) {return toastr.error("Escribe sueldo inicial");}else{
                let obj = {'idPreg': 139, 'idBack': this.id, 'resp': this.sueldo_inicial};
                this.re.push(obj);
            } 
            if(!this.sueldo_final) {return toastr.error("Escribe sueldo final");}else{
                let obj = {'idPreg': 140, 'idBack': this.id, 'resp': this.sueldo_final};
                this.re.push(obj);
            } 
            if(!this.contrato) {return toastr.error("Escribe tipo de contrato");}else{
                let obj = {'idPreg': 141, 'idBack': this.id, 'resp': this.contrato};
                this.re.push(obj);
            } 
            if(!this.motivo) {return toastr.error("Escribe motico de separacion");}else{
                let obj = {'idPreg': 142, 'idBack': this.id, 'resp': this.motivo};
                this.re.push(obj);
            } 
            if(!this.recomendable) {return toastr.error("Escribe recomendable");}else{
                let obj = {'idPreg': 143, 'idBack': this.id, 'resp': this.recomendable};
                this.re.push(obj);
            } 
            if(!this.fecha_investigacion) {return toastr.error("Seleccione una fecha de investigacion");}else{
                let obj = {'idPreg': 144, 'idBack': this.id, 'resp': this.fecha_investigacion};
                this.re.push(obj);
            } 
            let res = {
                re: this.re              
            }
            axios.post(GLOBAL_APISERVER + '/private/pearo/respuestas_aspectos_cultrales/?re=', res
            ).then(function(response) {
                console.log(response);
                if (response.data.response === "success") {                    
                    Swal.fire({
                        title: "¡Bien!",
                        text: "Se han guardado tus respuestas",
                        icon: "success",
                        confirmButtonText: "Ok",
                    }).then(() => {
                        location.reload();   
                    });                    
                } else {
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },   
        addRow: function(){
            this.nombreEmer.push({});
        },
        deleteRow: function(id){
            this.nombreEmer.splice(id,1);
        }, 
        
        carga_background_respuestas_culturales: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/respuestas_aspectos_cultrales/?id=' + this.id )
                .then(response => {   
                    let respuestas = response.data.data;
                    console.log(respuestas);
                    if(respuestas){
                        respuestas.forEach(function(respuesta, index, array){                            
                            if(respuesta.ID_PREGUNTA == 120){                                
                                th.agrupacion = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 121){
                                th.leer = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 122){
                                th.lectura = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 123){
                                th.libro = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 124){
                                th.tiempo = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 125){
                                th.deporte = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 126){
                                th.frecuencia = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 127){
                                th.vacaciones = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 128){
                                th.gente = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 129){
                                th.trabajo = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 130){
                                th.aspirante = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 131){
                                th.empresa = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 145){
                                th.giro = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 146){
                                th.direccion = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 132){
                                th.telefono = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 133){
                                th.jefe = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 134){
                                th.rh = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 135){
                                th.fecha_ingreso = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 136){
                                th.fecha_egreso = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 137){
                                th.puesto_inicial = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 138){
                                th.puesto_final = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 139){
                                th.sueldo_inicial = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 140){
                                th.sueldo_final = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 141){
                                th.contrato = respuesta.RESPUESTA;
                            } else if(respuesta.ID_PREGUNTA == 142){
                                th.motivo = respuesta.RESPUESTA;  
                            } else if(respuesta.ID_PREGUNTA == 143){
                                th.recomendable = respuesta.RESPUESTA;      
                            } else if(respuesta.ID_PREGUNTA == 144){
                                th.fecha_investigacion = respuesta.RESPUESTA;
                            }
                        });                                                                                                                                                                                                                                                                                             
                    }                    
                 })
                .catch(function (error) {
                    console.log(error);
                })
        },cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },       
                       
    }
});