axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        bitacora: [],
        table:"",
        proyecto: "",
        
    },
    mounted: function(){
        let th = this;
        if(id) {
            this.id = id;
        }
        this.busca_actividad();
        this.obtener_proyecto();
    },
    methods: {
        busca_actividad:async function() {
            let th = this;
            await axios 
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividad_/')
                .then(response => {
                    let bitacora = response.data.data;
                    th.bitacora = bitacora;
                    console.log(response);

                    this.table = $('#datatable-actividad').DataTable({
                        responsive: true,
                        
                        data: bitacora,  
                        columns: [
                            {data: 'USUARIO', render: function(data, type, row, meta){
                                return data==null?"":data;
                            }},
                            {data: 'PARAMETROS', render: function(data, type, row, meta){
                                let parametros = data==null?"":JSON.stringify(data);
                                let data_parametros="";
                                if(parametros != ""){
                                let keys = Object.keys(data);
                                for(let i=0; i<keys.length; i++){
                                    data_parametros += keys[i] + ": " + data[keys[i]] + "<br>";
                                }}
                                return data_parametros;
                            }},
                            {data: 'DATOS', render: function(data, type, row, meta){
                                let datos = data==null?"":JSON.stringify(data);
                                let data_datos="";
                                if(datos != ""){
                                let keys = Object.keys(data);
                                for(let i=0; i<keys.length; i++){
                                    data_datos += keys[i] + ": " + data[keys[i]] + "<br>";
                                }}
                                return data_datos;
                            }},
                            {data: 'FECHA',   className: "dt-center", render: function(data, type, row, meta){
                                return moment(data).format('MM/DD/YYYY HH:mm:ss');
                            }},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [],
                        pageLength: 50,
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostrar _MENU_ registros",
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron registros",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros",
                            emptyTable:     "No hay datos disponibles",
                            aria: {
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        },
                    });
                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },

        obtener_proyecto:function() {
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id )
            .then(response => {
                console.log(response);
              /*   console.log(response.data); */
                this.proyecto = response.data.data[0];
                this.tecnicos = response.data.TECNICOS;
                this.acreditado=response.data.ACREDITADO;
                this.supervisor=response.data.SUPERVISOR;
                this.lider = response.data.LIDER.ID;
                let nombre_tecnicos= response.data.TECNICOS_N;
                this.idparque = response.data.ID_PARQUE.ID_PARQUE;
                
                th.nombre_tecnicos= "";
                nombre_tecnicos.forEach(element => {
                    th.nombre_tecnicos += element + "<br>";
                });
                console.log(th.nombre_tecnicos);
            }).catch(error => {
                 console.log(error);
            });
        }, 

    },
});