axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({ 
    el: '#vue-content',
    data: {
        background: {},    
        table: "",    
        id: null,
        nombreEstrc: [{}],
        nombreEstrc2: [{}],
        ingresos: [{}],
        bienesInm: [{}],
        egresos: [{}],
        dependientes: [{}],
        tarjetas: [{}],
        vehiculos: [{}],
        respuesta: {},
        tipovivienda: "",
        regimenpro: "",
        tiempor: "",
        numeroh: "",
        zona: "",
        clase: "",
        servicios: "",
        serviciomedico: "",
        famsalud: "",
        lesion: "",
        embarazo: "",
        impedimento: "",
        enfermedad: "",
        intervenciones: "",
        salud:"",
        pesoestatura:"",
        otras:"",
        bano:{radio: "Si", numero:"0"},
        sala:{radio: "Si", numero:"0"},
        cocina:{radio: "Si", numero:"0"},
        comedor:{radio: "Si", numero:"0"},
        dormitorio:{radio: "Si", numero:"0"},
        cochera:{radio: "Si", numero:"0"},
        patio:{radio: "Si", numero:"0"},
        bodega:{radio: "Si", numero:"0"},
        estudio:{radio: "Si", numero:"0"},
        terraza:{radio: "Si", numero:"0"},
        estufa:{radio: "Si", numero:"0"},
        refrigerador:{radio: "Si", numero:"0"},
        microondas:{radio: "Si", numero:"0"},
        lavadora:{radio: "Si", numero:"0"},
        pantalla:{radio: "Si", numero:"0"},
        cable:{radio: "Si", numero:"0"},
        laptop:{radio: "Si", numero:"0"},
        cigarro:{radio: "Si", numero:"0"},
        alcohol:{radio: "Si", numero:"0"},
        cafe:{radio: "Si", numero:"0"},
        refresco:{radio: "Si", numero:"0"},
        respuestas: []
    },
    mounted: function() { // init
        let th = this;        
        this.id = id;        
        this.obtener_background();            
        this.carga_background_archivos();
        this.mostrar_estructura_fam();  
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
        addNombre: function(){
            this.nombreEstrc.push({});
        },
        deleteRow: function(id){
            this.nombreEstrc.splice(id,1);
        },
        
        addFam: function(){
            this.nombreEstrc2.push({});
        },

        deleteRowFam: function(id){
            this.nombreEstrc2.splice(id,1);
        },

        addIngreso: function(){
            this.ingresos.push({});
        },

        deleteRowIngreso: function(id){
            this.ingresos.splice(id,1);
        },

        addInmueble: function(){
            this.bienesInm.push({});
        },

        deleteRowInmueble: function(id){
            this.bienesInm.splice(id,1);
        },

        addEgreso: function(){
            this.egresos.push({});
        },

        deleteRowEgreso: function(id){
            this.egresos.splice(id,1);
        },

        addDependiente: function(){
            this.dependientes.push({});
        },  

        deleteRowDependiente: function(id){
            this.dependientes.splice(id,1);
        },

        addTarjeta: function(){
            this.tarjetas.push({});
        },

        deleteRowTarjeta: function(id){
            this.tarjetas.splice(id,1);
        },

        addVehiculo: function(){
            this.vehiculos.push({});
        },

        deleteRowVehiculo: function(id){
            this.vehiculos.splice(id,1);
        },

        mostrar_estructura_fam: function () {
            let th = this;
            //mostrar habitantes
            let habitantes = ["Nombre", "Parentezco", "Edad", "Ocupacion", "Estadocivil", "Escolaridad"];
            let nombrehab = "";
            let parentescohab = "";
            let edadhab = "";
            let ocupacionhab = "";
            let edocivilhab = "";
            let escolaridadhab = "";
            //mostrar no habitantes fam
            let nohabitantes = ["Nombrefam", "Parentezcofam", "Edadfam", "Ocupacionfam", "Estadocivilfam", "Escolaridadfam"];
            let nombrenohab = "";
            let parentesconohab = "";
            let edadnohab = "";
            let ocupacionnohab = "";
            let edocivilnohab = "";
            let escolaridadnohab = "";
            let nohabitantesJson = "";
            //mostrar ingresos
            let ingmensual = ["Nombrein","Parentezcoin","Ingresom","Otroingreso","Aportacion"];
            let nombrein = '';
            let parentescoin = '';
            let ingresosm ="";
            let otrosingresosm ="";
            let aportacionm ="";
            //mostrar egresos
            let tipoegreso = '';
            let egreso = ["Tipoegreso", "Valor"];
            //mostrar bienes inmuebles
            let tipoinm = '';
            let valors = '';
            let inmueble = ["Tipo", "Valorcomercial"];
            //mostrar dependientes
            let dependiente = ["Nombredep", "Parentezcodep"];
            let nombredep = '';
            let parentescodep = '';
            //mostrar tarjetas
            let bancos = '';
            let antiguedades = '';
            let banco = ["Banco", "Antiguedad"];
            //mostrar vehiculos
            let marcas = '';
            let modelos = '';
            let anios = '';
            let vehiculo = ["Marca", "Modelo", "Ano"];
            axios
                .get(GLOBAL_APISERVER + '/private/pearo/mostrar_estructura_familiar/?id=' + this.id )
                .then(response => {   
                    let respuestas = response.data.data;
                    console.log(respuestas);
                    if(respuestas){
                        respuestas.forEach(function(respuesta, index, array){   
                            switch(respuesta.ID_PREGUNTA){
                                case '42':
                                nombrehab = respuesta.RESPUESTA.split(',');
                                break;
                                case '43':
                                parentescohab = respuesta.RESPUESTA.split(',');
                                break;
                                case '44':
                                edadhab = respuesta.RESPUESTA.split(',');
                                break;
                                case '45':
                                ocupacionhab = respuesta.RESPUESTA.split(',');
                                break;
                                case '46':
                                edocivilhab = respuesta.RESPUESTA.split(',');
                                break;
                                case '47':
                                escolaridadhab = respuesta.RESPUESTA.split(',');
                                habitantesJson = "[";
                                nombrehab.forEach((nombre, indice, array)=>{
                                    habitantesJson = habitantesJson + '{"'+habitantes[0]+'": "'+nombre+'"'+',"'+habitantes[1]+'": "'+parentescohab[indice]+'","'+habitantes[2]+'": "'+edadhab[indice]+'","'+habitantes[3]+'": "'+ocupacionhab[indice]+'","'+habitantes[4]+'": "'+edocivilhab[indice]+'","'+habitantes[5]+'": "'+escolaridadhab[indice]+'"}';
                                    if(!(indice === array.length - 1)){
                                        habitantesJson = habitantesJson + ',';
                                    }
                                });
                                habitantesJson = habitantesJson + ']';                                
                                habitantesJson = JSON.parse(habitantesJson);                                    
                                th.nombreEstrc=habitantesJson;
                                break;
                                case '48':
                                nombrenohab = respuesta.RESPUESTA.split(',');
                                break;
                                case '49':
                                parentesconohab = respuesta.RESPUESTA.split(',');
                                break;
                                case '50':
                                edadnohab = respuesta.RESPUESTA.split(',');
                                break;
                                case '51':
                                ocupacionnohab = respuesta.RESPUESTA.split(',');
                                break;
                                case '52':
                                edocivilnohab = respuesta.RESPUESTA.split(',');
                                break;
                                case '53':
                                escolaridadnohab = respuesta.RESPUESTA.split(',');
                                nohabitantesJson = "[";
                                nombrenohab.forEach((nombren, indice, array)=>{
                                nohabitantesJson = nohabitantesJson + '{"'+nohabitantes[0]+'": "'+nombren+'"'+',"'+nohabitantes[1]+'": "'+parentesconohab[indice]+'","'+nohabitantes[2]+'": "'+edadnohab[indice]+'","'+nohabitantes[3]+'": "'+ocupacionnohab[indice]+'","'+nohabitantes[4]+'": "'+edocivilnohab[indice]+'","'+nohabitantes[5]+'": "'+escolaridadnohab[indice]+'"}';
                                if(!(indice === array.length - 1)){
                                    nohabitantesJson = nohabitantesJson + ',';
                                }
                                });
                                nohabitantesJson = nohabitantesJson + ']';
                                nohabitantesJson = JSON.parse(nohabitantesJson);
                                th.nombreEstrc2=nohabitantesJson;
                                break;
                                case '54':
                                nombrein = respuesta.RESPUESTA.split(',');
                                break;
                                case '55':
                                parentescoin = respuesta.RESPUESTA.split(',');
                                break;
                                case '56':
                                ingresosm = respuesta.RESPUESTA.split(',');
                                break;
                                case '57':
                                otrosingresosm = respuesta.RESPUESTA.split(',');
                                break;
                                case '58':
                                aportacionm = respuesta.RESPUESTA.split(',');
                                ingresosJson ='[';
                                nombrein.forEach((nombrei, indice, array)=>{
                                    ingresosJson = ingresosJson + '{"'+ingmensual[0]+'": "'+nombrei+'"'+',"'+ingmensual[1]+'": "'+parentescoin[indice]+'","'+ingmensual[2]+'": "'+ingresosm[indice]+'","'+ingmensual[3]+'": "'+otrosingresosm[indice]+'","'+ingmensual[4]+'": "'+aportacionm[indice]+'"}';
                                    if(!(indice === array.length - 1)){
                                        ingresosJson = ingresosJson + ',';
                                    }
                                });
                                ingresosJson = ingresosJson + ']';                                
                                ingresosJson = JSON.parse(ingresosJson);                                    
                                th.ingresos=ingresosJson;
                                break;
                                case '59':
                                tipoinm = respuesta.RESPUESTA.split(',');
                                break;
                                case '60':
                                valors = respuesta.RESPUESTA.split(',');
                                inmueblesJson = '[';
                                tipoinm.forEach(function(tipoin, indice, array){
                                    inmueblesJson = inmueblesJson + '{"'+inmueble[0]+'": "'+tipoin+'"'+',"'+inmueble[1]+'": "'+valors[indice]+'"}';
                                    if (!(indice === array.length-1)){
                                        inmueblesJson = inmueblesJson + ',';
                                    }
                                });
                                inmueblesJson = inmueblesJson+']';                                
                                inmueblesJson = JSON.parse(inmueblesJson);                                    
                                th.bienesInm=inmueblesJson;
                                break;
                                case '61':
                                tipoegreso = respuesta.RESPUESTA.split(',');
                                break;
                                case '62':
                                valors = respuesta.RESPUESTA.split(',');
                                egresosJson = '[';
                                tipoegreso.forEach(function(tipoegres, indice, array){
                                    egresosJson = egresosJson + '{"'+egreso[0]+'": "'+tipoegres+'"'+',"'+egreso[1]+'": "'+valors[indice]+'"}';
                                    if (!(indice === array.length-1)){
                                        egresosJson = egresosJson + ',';
                                    }
                                });
                                egresosJson = egresosJson+']';
                                egresosJson = JSON.parse(egresosJson);
                                th.egresos=egresosJson;
                                break;
                                case '63':
                                nombredep = respuesta.RESPUESTA.split(',');
                                break;
                                case '64':
                                parentescodep = respuesta.RESPUESTA.split(',');
                                dependientesJson = '[';
                                nombredep.forEach(function(nombre, indice, array){
                                    dependientesJson = dependientesJson + '{"'+dependiente[0]+'": "'+nombre+'"'+',"'+dependiente[1]+'": "'+parentescodep[indice]+'"}';
                                    if (!(indice === array.length-1)){
                                        dependientesJson = dependientesJson + ',';
                                    }
                                });
                                dependientesJson = dependientesJson+']';
                                dependientesJson = JSON.parse(dependientesJson);
                                th.dependientes=dependientesJson;
                                break;
                                case '65':
                                bancos = respuesta.RESPUESTA.split(',');
                                break;
                                case '66':
                                antiguedades = respuesta.RESPUESTA.split(',');
                                bancosJson = '[';
                                bancos.forEach(function(bank, indice, array){
                                    bancosJson = bancosJson + '{"'+banco[0]+'": "'+bank+'"'+',"'+banco[1]+'": "'+antiguedades[indice]+'"}';
                                    if (!(indice === array.length-1)){
                                        bancosJson = bancosJson + ',';
                                    }
                                });
                                bancosJson = bancosJson+']';
                                bancosJson = JSON.parse(bancosJson);
                                th.tarjetas=bancosJson;
                                break;
                                case '67':
                                marcas = respuesta.RESPUESTA.split(',');
                                break;
                                case '68':
                                modelos = respuesta.RESPUESTA.split(',');
                                break;
                                case '69':
                                anios = respuesta.RESPUESTA.split(',');
                                vehiculosJson = '[';
                                marcas.forEach(function(marca, indice, array){
                                    vehiculosJson = vehiculosJson + '{"'+vehiculo[0]+'": "'+marca+'"'+',"'+vehiculo[1]+'": "'+modelos[indice]+'","'+vehiculo[2]+'": "'+anios[indice]+'"}';
                                    if (!(indice === array.length-1)){
                                        vehiculosJson = vehiculosJson + ',';
                                    }
                                });
                                vehiculosJson = vehiculosJson+']';
                                vehiculosJson = JSON.parse(vehiculosJson);
                                th.vehiculos=vehiculosJson;
                                break;
                                case '70':
                                th.tipovivienda = respuesta.RESPUESTA;
                                break;
                                case '71':
                                th.regimenpro = respuesta.RESPUESTA;
                                break;
                                case '72':
                                th.tiempor = respuesta.RESPUESTA;
                                break;
                                case '73':
                                th.numeroh = respuesta.RESPUESTA;
                                break;
                                case '74':
                                th.zona = respuesta.RESPUESTA;
                                break;
                                case '75':
                                th.clase = respuesta.RESPUESTA;
                                break;
                                case '76':
                                th.servicios = respuesta.RESPUESTA;
                                break;
                                case '77':
                                let respuestabano = respuesta.RESPUESTA.split(',');
                                th.bano = {radio: respuestabano[0],numero: respuestabano[1]};
                                break;
                                case '78':
                                let respuestasala = respuesta.RESPUESTA.split(',');
                                th.sala = {radio: respuestasala[0],numero: respuestasala[1]};
                                break;
                                case '79':
                                let respuestacomedor = respuesta.RESPUESTA.split(',');
                                th.comedor = {radio: respuestacomedor[0],numero: respuestacomedor[1]};
                                break;
                                case '80':
                                let respuestacocina = respuesta.RESPUESTA.split(',');
                                th.cocina = {radio: respuestacocina[0],numero: respuestacocina[1]};
                                break;
                                case '81':
                                let respuestadormitorio = respuesta.RESPUESTA.split(',');
                                th.dormitorio = {radio: respuestadormitorio[0],numero: respuestadormitorio[1]};
                                break;
                                case '82':
                                let respuestacochera = respuesta.RESPUESTA.split(',');
                                th.cochera = {radio: respuestacochera[0],numero: respuestacochera[1]};
                                break;
                                case '83':
                                let respuestapatio = respuesta.RESPUESTA.split(',');
                                th.patio = {radio: respuestapatio[0],numero: respuestapatio[1]};
                                break;
                                case '84':
                                let respuestabodega = respuesta.RESPUESTA.split(',');
                                th.bodega = {radio: respuestabodega[0],numero: respuestabodega[1]};
                                break;
                                case '85':
                                let respuestaestudio = respuesta.RESPUESTA.split(',');
                                th.estudio = {radio: respuestaestudio[0],numero: respuestaestudio[1]};
                                break;
                                case '86':
                                let respuestaterraza = respuesta.RESPUESTA.split(',');
                                th.terraza = {radio: respuestaterraza[0],numero: respuestaterraza[1]};
                                break;
                                case '87':
                                let respuestaestufa = respuesta.RESPUESTA.split(',');
                                th.estufa = {radio: respuestaestufa[0],numero: respuestaestufa[1]};
                                break;
                                case '88':
                                let respuestarefrigerador = respuesta.RESPUESTA.split(',');
                                th.refrigerador = {radio: respuestarefrigerador[0],numero: respuestarefrigerador[1]};
                                break;
                                case '89':
                                let respuestamicroondas = respuesta.RESPUESTA.split(',');
                                th.microondas = {radio: respuestamicroondas[0],numero: respuestamicroondas[1]};
                                break;
                                case '90':
                                let respuestalavadora = respuesta.RESPUESTA.split(',');
                                th.lavadora = {radio: respuestalavadora[0],numero: respuestalavadora[1]};
                                break;
                                case '91':
                                let respuestapantalla = respuesta.RESPUESTA.split(',');
                                th.pantalla = {radio: respuestapantalla[0],numero: respuestapantalla[1]};
                                break;
                                case '92':
                                let respuestacable = respuesta.RESPUESTA.split(',');
                                th.cable = {radio: respuestacable[0],numero: respuestacable[1]};
                                break;
                                case '93':
                                let respuestalaptop = respuesta.RESPUESTA.split(',');
                                th.laptop = {radio: respuestalaptop[0],numero: respuestalaptop[1]};
                                break;
                                case '94':
                                th.serviciomedico = respuesta.RESPUESTA;
                                break;
                                case '95':
                                th.famsalud = respuesta.RESPUESTA;
                                break;
                                case '96':
                                th.lesion = respuesta.RESPUESTA;
                                break;
                                case '97':
                                th.embarazo = respuesta.RESPUESTA;
                                break;
                                case '98':
                                th.impedimento = respuesta.RESPUESTA;
                                break;
                                case '99':
                                th.enfermedad = respuesta.RESPUESTA;
                                break;
                                case '100':
                                th.intervenciones = respuesta.RESPUESTA;
                                break;
                                case '101':
                                th.salud = respuesta.RESPUESTA;
                                break;
                                case '103':
                                th.pesoestatura = respuesta.RESPUESTA;
                                break;
                                case '104':
                                let respuestacigarro = respuesta.RESPUESTA.split(',');
                                th.cigarro = {radio: respuestacigarro[0],numero: respuestacigarro[1]};
                                break;
                                case '105':
                                let respuestaalcohol = respuesta.RESPUESTA.split(',');
                                th.alcohol = {radio: respuestaalcohol[0],numero: respuestaalcohol[1]};
                                break;
                                case '106':
                                let respuestacafe = respuesta.RESPUESTA.split(',');
                                th.cafe = {radio: respuestacafe[0],numero: respuestacafe[1]};
                                break;
                                case '107':
                                let respuestarefresco = respuesta.RESPUESTA.split(',');
                                th.refresco = {radio: respuestarefresco[0],numero: respuestarefresco[1]};
                                break;
                                case '108':
                                th.otras = respuesta.RESPUESTA;
                                break;

                            }
                        });                                                                                                                                                                                                                                                                                             
                    }                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },     

        guardar_background:async function(){
            let th = this;
            this.respuestas = [];
            let nombreEstrc = this.nombreEstrc;
            let nombreEstrc2 = this.nombreEstrc2;
            let ingresos = this.ingresos;
            let bienesInm = this.bienesInm;
            let egresos = this.egresos;
            let dependientes = this.dependientes;
            let tarjetas = this.tarjetas;
            let vehiculos = this.vehiculos;
            let Nombre = "";
            let Nombrein = "";
            let Parentezcodep = "";
            let Parentezcoin = "";
            let Nombredep = "";
            let Parentezco = "";
            let Edad = "";
            let Nombrefam= "";
            let Parentezcofam = "";
            let Edadfam = "";
            let Ocupacionfam = "";
            let Estadocivilfam = "";
            let Escolaridadfam = "";
            let Ocupacion = "";
            let Estadocivil = "";
            let Escolaridad = "";
            let Ingresom = "";
            let Otroingreso = "";
            let Aportacion = "";
            let Tipo = "";
            let Tipoegreso = "";
            let Valor = "";
            let Valorcomercial = "";
            let Banco = "";
            let Antiguedad = "";
            let Marca = "";
            let Modelo = "";
            let Ano = "";
            nombreEstrc.forEach(element => {
                if(element.Nombre == undefined || element.Nombre == "" || element.Parentezco == undefined || element.Parentezco == "" || element.Edad == undefined || element.Edad == "" || element.Ocupacion == undefined || element.Ocupacion == "" || element.Estadocivil == undefined || element.Estadocivil == "" || element.Escolaridad == undefined || element.Escolaridad == ""){
                    return toastr.error("Llenar todos los campos de la sección de Estructura familiar (personas que integran el hogar)");
                }
                else{
                    if(Nombre == ""){
                        Nombre = element.Nombre;
                        Parentezco = element.Parentezco;
                        Edad = element.Edad;
                        Ocupacion = element.Ocupacion;
                        Estadocivil = element.Estadocivil;
                        Escolaridad = element.Escolaridad;
                    }
                    else{
                        Nombre = Nombre + "," + element.Nombre;
                        Parentezco = Parentezco + "," + element.Parentezco;
                        Edad = Edad + "," + element.Edad;
                        Ocupacion = Ocupacion + "," + element.Ocupacion;
                        Estadocivil = Estadocivil + "," + element.Estadocivil;
                        Escolaridad = Escolaridad + "," + element.Escolaridad;
                    }
                }
            });
            if(Nombre != ""|| Parentezco != "" || Edad != "" || Ocupacion != "" || Estadocivil != "" || Escolaridad != ""){
                let obj = {'idPregunta': 42, 'idBackground': this.id, 'respuesta': Nombre};
                th.respuestas.push(obj);
                obj = {'idPregunta': 43, 'idBackground': this.id, 'respuesta': Parentezco};
                th.respuestas.push(obj);
                obj = {'idPregunta': 44, 'idBackground': this.id, 'respuesta': Edad};
                th.respuestas.push(obj);
                obj = {'idPregunta': 45, 'idBackground': this.id, 'respuesta': Ocupacion};
                th.respuestas.push(obj);
                obj = {'idPregunta': 46, 'idBackground': this.id, 'respuesta': Estadocivil};
                th.respuestas.push(obj);
                obj = {'idPregunta': 47, 'idBackground': this.id, 'respuesta': Escolaridad};
                th.respuestas.push(obj);
            }
            nombreEstrc2.forEach(element => {
                if(element.Nombrefam == undefined || element.Nombrefam == "" || element.Parentezcofam == undefined || element.Parentezcofam == "" || element.Edadfam == undefined || element.Edadfam == "" || element.Ocupacionfam == undefined || element.Ocupacionfam == "" || element.Estadocivilfam == undefined || element.Estadocivilfam == "" || element.Escolaridadfam == undefined || element.Escolaridadfam == ""){
                    return toastr.error("Llenar todos los campos de la sección de Estructura familiar (personas que integran el hogar)");
                }
                else{
                    if(Nombrefam == ""){
                        Nombrefam = element.Nombrefam;
                        Parentezcofam = element.Parentezcofam;
                        Edadfam = element.Edadfam;
                        Ocupacionfam = element.Ocupacionfam;
                        Estadocivilfam = element.Estadocivilfam;
                        Escolaridadfam = element.Escolaridadfam;
                    }
                    else{
                        Nombrefam = Nombrefam + "," + element.Nombrefam;
                        Parentezcofam = Parentezcofam + "," + element.Parentezcofam;
                        Edadfam = Edadfam + "," + element.Edadfam;
                        Ocupacionfam = Ocupacionfam + "," + element.Ocupacionfam;
                        Estadocivilfam = Estadocivilfam + "," + element.Estadocivilfam;
                        Escolaridadfam = Escolaridadfam + "," + element.Escolaridadfam;
                    }
                }
            });
            if(Nombrefam != ""|| Parentezcofam != "" || Edadfam != "" || Ocupacionfam != "" || Estadocivilfam != "" || Escolaridadfam != ""){
                let obj = {'idPregunta': 48, 'idBackground': this.id, 'respuesta': Nombrefam};
                th.respuestas.push(obj);
                obj = {'idPregunta': 49, 'idBackground': this.id, 'respuesta': Parentezcofam};
                th.respuestas.push(obj);
                obj = {'idPregunta': 50, 'idBackground': this.id, 'respuesta': Edadfam};
                th.respuestas.push(obj);
                obj = {'idPregunta': 51, 'idBackground': this.id, 'respuesta': Ocupacionfam};
                th.respuestas.push(obj);
                obj = {'idPregunta': 52, 'idBackground': this.id, 'respuesta': Estadocivilfam};
                th.respuestas.push(obj);
                obj = {'idPregunta': 53, 'idBackground': this.id, 'respuesta': Escolaridadfam};
                th.respuestas.push(obj);
            }
            console.log(Nombrein);
            console.log(Parentezcoin);
            console.log(Ingresom);
            console.log(Otroingreso);
            console.log(Aportacion);
            ingresos.forEach(element => {
                if(element.Nombrein == undefined || element.Nombrein == "" || element.Parentezcoin == undefined || element.Parentezcoin =="" || element.Ingresom == undefined || element.Ingresom == "" || element.Otroingreso == undefined || element.Otroingreso == "" || element.Aportacion == undefined || element.Aportacion == ""){
                    return toastr.error("Llenar todos los campos de la sección de Ingresos");
                }
                else{
                    if(Nombrein == ""){
                        console.log("entro");
                        Nombrein = element.Nombrein;
                        Parentezcoin = element.Parentezcoin;
                        Ingresom = element.Ingresom;
                        Otroingreso = element.Otroingreso;
                        Aportacion = element.Aportacion;
                    }
                    else{
                        console.log("noentro");
                        Nombrein = Nombrein + "," + element.Nombrein;
                        Parentezcoin = Parentezcoin + "," + element.Parentezcoin;
                        Ingresom = Ingresom + "," + element.Ingresom;
                        Otroingreso = Otroingreso + "," + element.Otroingreso;
                        Aportacion = Aportacion + "," + element.Aportacion;
                    }
                }
            });
            if(Nombrein != ""|| Parentezcoin != "" || Ingresom != "" || Otroingreso != "" || Aportacion != ""){
                let obj = {'idPregunta': 54, 'idBackground': this.id, 'respuesta': Nombrein};
                th.respuestas.push(obj);
                obj = {'idPregunta': 55, 'idBackground': this.id, 'respuesta': Parentezcoin};
                th.respuestas.push(obj);
                obj = {'idPregunta': 56, 'idBackground': this.id, 'respuesta': Ingresom};
                th.respuestas.push(obj);
                obj = {'idPregunta': 57, 'idBackground': this.id, 'respuesta': Otroingreso};
                th.respuestas.push(obj);
                obj = {'idPregunta': 58, 'idBackground': this.id, 'respuesta': Aportacion};
                th.respuestas.push(obj);
            }
            bienesInm.forEach(element => {
                if(element.Tipo == undefined || element.Tipo == "" || element.Valorcomercial == undefined || element.Valorcomercial ==""){
                    return toastr.error("Llenar todos los campos de la sección de Bienes inmuebles");
                }
                else{
                    if(Tipo == ""){
                        Tipo = element.Tipo;
                        Valorcomercial = element.Valorcomercial;
                    }
                    else{
                        Tipo = Tipo + "," + element.Tipo;
                        Valorcomercial = Valorcomercial + "," + element.Valorcomercial;
                    }
                }
            });
            if(Tipo != ""|| Valorcomercial != ""){
                let obj = {'idPregunta': 59, 'idBackground': this.id, 'respuesta': Tipo};
                th.respuestas.push(obj);
                obj = {'idPregunta': 60, 'idBackground': this.id, 'respuesta': Valorcomercial};
                th.respuestas.push(obj);
            }
            egresos.forEach(element => {
                if(element.Tipoegreso == undefined || element.Tipoegreso == "" || element.Valor == undefined || element.Valor ==""){
                    return toastr.error("Llenar todos los campos de la sección de Egresos");
                }
                else{
                    if(Tipoegreso == ""){
                        Tipoegreso = element.Tipoegreso;
                        Valor = element.Valor;
                    }
                    else{
                        Tipoegreso = Tipoegreso + "," + element.Tipoegreso;
                        Valor = Valor + "," + element.Valor;
                    }
                }
            });
            if(Tipo != ""|| Valor != ""){
                let obj = {'idPregunta': 61, 'idBackground': this.id, 'respuesta': Tipoegreso};
                th.respuestas.push(obj);
                obj = {'idPregunta': 62, 'idBackground': this.id, 'respuesta': Valor};
                th.respuestas.push(obj);
            }
            dependientes.forEach(element => {
                if(element.Nombredep == undefined || element.Nombredep == "" || element.Parentezcodep == undefined || element.Parentezcodep ==""){
                    return toastr.error("Llenar todos los campos de la sección de Dependientes económicos");
                }
                else{
                    if(Nombredep == ""){
                        Nombredep = element.Nombredep;
                        Parentezcodep = element.Parentezcodep;
                    }
                    else{
                        Nombredep = Nombredep + "," + element.Nombredep;
                        Parentezcodep = Parentezcodep + "," + element.Parentezcodep;
                    }
                }
            });
            if(Nombre != ""|| Parentezco != ""){
                let obj = {'idPregunta': 63, 'idBackground': this.id, 'respuesta': Nombredep};
                th.respuestas.push(obj);
                obj = {'idPregunta': 64, 'idBackground': this.id, 'respuesta': Parentezcodep};
                th.respuestas.push(obj);
            }
            tarjetas.forEach(element => {
                if(element.Banco == undefined || element.Banco == "" || element.Antiguedad == undefined || element.Antiguedad ==""){
                    return toastr.error("Llenar todos los campos de la sección de Tarjetas");
                }
                else{
                    if(Banco == ""){
                        Banco = element.Banco;
                        Antiguedad = element.Antiguedad;
                    }
                    else{
                        Banco = Banco + "," + element.Banco;
                        Antiguedad = Antiguedad + "," + element.Antiguedad;
                    }
                }
            });
            if(Banco != ""|| Antiguedad != ""){
                let obj = {'idPregunta': 65, 'idBackground': this.id, 'respuesta': Banco};
                th.respuestas.push(obj);
                obj = {'idPregunta': 66, 'idBackground': this.id, 'respuesta': Antiguedad};
                th.respuestas.push(obj);
            }
            vehiculos.forEach(element => {
                if(element.Marca == undefined || element.Marca == "" || element.Modelo == undefined || element.Modelo =="" || element.Ano == undefined || element.Ano ==""){
                    return toastr.error("Llenar todos los campos de la sección de Vehículos");
                }
                else{
                    if(Marca == ""){
                        Marca = element.Marca;
                        Modelo = element.Modelo;
                        Ano = element.Ano;
                    }
                    else{
                        Marca = Marca + "," + element.Marca;
                        Modelo = Modelo + "," + element.Modelo;
                        Ano = Ano + "," + element.Ano;
                    }
                }
            });
            if(Marca != ""|| Modelo != "" || Ano != ""){
                let obj = {'idPregunta': 67, 'idBackground': this.id, 'respuesta': Marca};
                th.respuestas.push(obj);
                obj = {'idPregunta': 68, 'idBackground': this.id, 'respuesta': Modelo};
                th.respuestas.push(obj);
                obj = {'idPregunta': 69, 'idBackground': this.id, 'respuesta': Ano};
                th.respuestas.push(obj);
            }
            if(!this.tipovivienda){return toastr.error("Escribe el tipo de vivienda");}else{
                let obj = {'idPregunta': 70, 'idBackground': this.id, 'respuesta': this.tipovivienda};
                this.respuestas.push(obj);
            }
            if(!this.regimenpro){return toastr.error("Escribe el regimen de propiedad");}else{
                let obj = {'idPregunta': 71, 'idBackground': this.id, 'respuesta': this.regimenpro};
                this.respuestas.push(obj);
            }
            if(!this.tiempor){return toastr.error("Escribe el tiempo de residir en la vivienda");}else{
                let obj = {'idPregunta': 72, 'idBackground': this.id, 'respuesta': this.tiempor};
                this.respuestas.push(obj);
            }
            if(!this.numeroh){return toastr.error("Escribe el numero de personas que habitan en la vivienda");}else{
                let obj = {'idPregunta': 73, 'idBackground': this.id, 'respuesta': this.numeroh};
                this.respuestas.push(obj);
            }
            if(!this.zona){return toastr.error("Escribe la zona de la vivienda");}else{
                let obj = {'idPregunta': 74, 'idBackground': this.id, 'respuesta': this.zona};
                this.respuestas.push(obj);
            }
            if(!this.clase){return toastr.error("Escribe la clase de la vivienda");}else{
                let obj = {'idPregunta': 75, 'idBackground': this.id, 'respuesta': this.clase};
                this.respuestas.push(obj);
            }
            if(!this.servicios){return toastr.error("Escribe los servicios de la vivienda");}else{
                let obj = {'idPregunta': 76, 'idBackground': this.id, 'respuesta': this.servicios};
                this.respuestas.push(obj);
            }
            if(this.bano.radio == null && this.bano.numero == null) {return toastr.error("Llena orrectamente la información del baño")}else{
                let obj = {'idPregunta': 77, 'idBackground': this.id, 'respuesta': (this.bano.radio+","+this.bano.numero)};
                th.respuestas.push(obj);
            }

            //modificar 
            if(this.sala.radio == null && this.sala.numero == null) {return toastr.error("Llena orrectamente la información de la sala")}else{
                let obj = {'idPregunta': 78, 'idBackground': this.id, 'respuesta': (this.sala.radio+","+this.sala.numero)};
                th.respuestas.push(obj);
            }
            if(this.comedor.radio == null && this.comedor.numero == null) {return toastr.error("Llena orrectamente la información del comedor")}
            else{
                let obj = {'idPregunta': 79, 'idBackground': this.id, 'respuesta': (this.comedor.radio+","+this.comedor.numero)};
                th.respuestas.push(obj);
            }
            if(this.cocina.radio == null && this.cocina.numero == null) {return toastr.error("Llena orrectamente la información de la cocina")}
            else{
                let obj = {'idPregunta': 80, 'idBackground': this.id, 'respuesta': (this.cocina.radio+","+this.cocina.numero)};
                th.respuestas.push(obj);
            }
            if(this.dormitorio.radio == null && this.dormitorio.numero == null) {return toastr.error("Llena orrectamente la información del dormitorio")}
            else{
                let obj = {'idPregunta': 81, 'idBackground': this.id, 'respuesta': (this.dormitorio.radio+","+this.dormitorio.numero)};
                th.respuestas.push(obj);
            }
            if(this.cochera.radio == null && this.cochera.numero == null) {return toastr.error("Llena orrectamente la información de la cochera")}
            else{
                let obj = {'idPregunta': 82, 'idBackground': this.id, 'respuesta': (this.cochera.radio+","+this.cochera.numero)};
                th.respuestas.push(obj);
            }
            if(this.patio.radio == null && this.patio.numero == null) {return toastr.error("Llena orrectamente la información del patio")}
            else{
                let obj = {'idPregunta': 83, 'idBackground': this.id, 'respuesta': (this.patio.radio+","+this.patio.numero)};
                th.respuestas.push(obj);
            }
            if(this.bodega.radio == null && this.bodega.numero == null) {return toastr.error("Llena orrectamente la información de la bodega")}
            else{
                let obj = {'idPregunta': 84, 'idBackground': this.id, 'respuesta': (this.bodega.radio+","+this.bodega.numero)};
                th.respuestas.push(obj);
            }
            if(this.estudio.radio == null && this.estudio.numero == null) {return toastr.error("Llena orrectamente la información del estudio")}
            else{
                let obj = {'idPregunta': 85, 'idBackground': this.id, 'respuesta': (this.estudio.radio+","+this.estudio.numero)};
                th.respuestas.push(obj);
            }
            if(this.terraza.radio == null && this.terraza.numero == null) {return toastr.error("Llena orrectamente la información de la terraza")}
            else{
                let obj = {'idPregunta': 86, 'idBackground': this.id, 'respuesta': (this.terraza.radio+","+this.terraza.numero)};
                th.respuestas.push(obj);
            }
            if(this.estufa.radio == null && this.estufa.numero == null) {return toastr.error("Llena orrectamente la información de la estufa")}
            else{
                let obj = {'idPregunta': 87, 'idBackground': this.id, 'respuesta': (this.estufa.radio+","+this.estufa.numero)};
                th.respuestas.push(obj);
            }
            if(this.refrigerador.radio == null && this.refrigerador.numero == null) {return toastr.error("Llena orrectamente la información del refrigerador")}
            else{
                let obj = {'idPregunta': 88, 'idBackground': this.id, 'respuesta': (this.refrigerador.radio+","+this.refrigerador.numero)};
                th.respuestas.push(obj);
            }
            if(this.microondas.radio == null && this.microondas.numero == null) {return toastr.error("Llena orrectamente la información del microondas")}
            else{
                let obj = {'idPregunta': 89, 'idBackground': this.id, 'respuesta': (this.microondas.radio+","+this.microondas.numero)};
                th.respuestas.push(obj);
            }
            if(this.lavadora.radio == null && this.lavadora.numero == null) {return toastr.error("Llena orrectamente la información de la lavadora")}
            else{
                let obj = {'idPregunta': 90, 'idBackground': this.id, 'respuesta': (this.lavadora.radio+","+this.lavadora.numero)};
                th.respuestas.push(obj);
            }
            if(this.pantalla.radio == null && this.pantalla.numero == null) {return toastr.error("Llena orrectamente la información de la pantalla")}
            else{
                let obj = {'idPregunta': 91, 'idBackground': this.id, 'respuesta': (this.pantalla.radio+","+this.pantalla.numero)};
                th.respuestas.push(obj);
            }
            if(this.cable.radio == null && this.cable.numero == null) {return toastr.error("Llena orrectamente la información del cable")}
            else{
                let obj = {'idPregunta': 92, 'idBackground': this.id, 'respuesta': (this.cable.radio+","+this.cable.numero)};
                th.respuestas.push(obj);
            }
            if(this.laptop.radio == null && this.laptop.numero == null) {return toastr.error("Llena orrectamente la información de la laptop")}
            else{
                let obj = {'idPregunta': 93, 'idBackground': this.id, 'respuesta': (this.laptop.radio+","+this.laptop.numero)};
                th.respuestas.push(obj);
            }
            if(!this.serviciomedico){return toastr.error("Escribe el servicio medico con el que cuentas");}else{
                let obj = {'idPregunta': 94, 'idBackground': this.id, 'respuesta': this.serviciomedico};
                this.respuestas.push(obj);
            }
            if(!this.famsalud){return toastr.error("Responder: usted o algún familiar directo cuenta con problemas de diabetes o hipertensión");}else{
                let obj = {'idPregunta': 95, 'idBackground': this.id, 'respuesta': this.famsalud};
                this.respuestas.push(obj);
            }
            if(!this.lesion){return toastr.error("Responder: alguna lesión reciente y cuál sería?");}else{
                let obj = {'idPregunta': 96, 'idBackground': this.id, 'respuesta': this.lesion};
                this.respuestas.push(obj);
            }
            if(!this.embarazo){return toastr.error("Responder: estas embarazada o tu pareja");}else{
                let obj = {'idPregunta': 97, 'idBackground': this.id, 'respuesta': this.embarazo};
                this.respuestas.push(obj);
            }
            if(!this.impedimento){return toastr.error("Responder: tienes algún impedimento");}else{
                let obj = {'idPregunta': 98, 'idBackground': this.id, 'respuesta': this.impedimento};
                this.respuestas.push(obj);
            }
            if(!this.enfermedad){return toastr.error("Responder: tienes alguna enfermedad grave alergias");}else{
                let obj = {'idPregunta': 99, 'idBackground': this.id, 'respuesta': this.enfermedad};
                this.respuestas.push(obj);
            }
            if(!this.intervenciones){return toastr.error("Responder: Qué intervenciones quirúrgicas ha tenido")}else{
                let obj = {'idPregunta': 100, 'idBackground': this.id, 'respuesta': this.intervenciones};
                this.respuestas.push(obj);
            }
            if(!this.salud){return toastr.error("Responder: Cómo calificaría su salud actualmente");}else{
                let obj = {'idPregunta': 101, 'idBackground': this.id, 'respuesta': this.salud};
                this.respuestas.push(obj);
            }
            if(!this.pesoestatura){return toastr.error("Responder: Cuál es su peso y estatura");}else{
                let obj = {'idPregunta': 103, 'idBackground': this.id, 'respuesta': this.pesoestatura};
                this.respuestas.push(obj);
            }
            if(this.cigarro.radio == null && this.cigarro.numero == null) {return toastr.error("Llena orrectamente la información de cigarro")}
            else{
                let obj = {'idPregunta': 104, 'idBackground': this.id, 'respuesta': (this.cigarro.radio+","+this.cigarro.numero)};
                th.respuestas.push(obj);
            }
            if(this.alcohol.radio == null && this.alcohol.numero == null) {return toastr.error("Llena orrectamente la información de alcohol")}
            else{
                let obj = {'idPregunta': 105, 'idBackground': this.id, 'respuesta': (this.alcohol.radio+","+this.alcohol.numero)};
                th.respuestas.push(obj);
            }
            if(this.cafe.radio == null && this.cafe.numero == null) {return toastr.error("Llena orrectamente la información de cafe")}
            else{
                let obj = {'idPregunta': 106, 'idBackground': this.id, 'respuesta': (this.cafe.radio+","+this.cafe.numero)};
                th.respuestas.push(obj);
            }
            if(this.refresco.radio == null && this.refresco.numero == null) {return toastr.error("Llena orrectamente la información de refresco")}
            else{
                let obj = {'idPregunta': 107, 'idBackground': this.id, 'respuesta': (this.refresco.radio+","+this.refresco.numero)};
                th.respuestas.push(obj);
            }
            if(!this.otras){return toastr.error("Responder: Otras?");}else{
                let obj = {'idPregunta': 108, 'idBackground': this.id, 'respuesta': this.otras};
                this.respuestas.push(obj);
            }
            

            let post_data = {
                respuestas: this.respuestas
            }
            console.log(post_data);
            axios.post(GLOBAL_APISERVER + '/private/pearo/estructura_familiar/?resp=',post_data
            ).then(function(response) {
                console.log(response);
                if (response.data.response === "success") {                    
                    Swal.fire({
                        title: "¡Bien!",
                        text: "Respuestas agregadas correctamente",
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
        },cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
      
    }
});