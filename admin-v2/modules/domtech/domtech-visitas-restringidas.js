axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table: '',
        visitaBuscadaTerm: '',
        visitas_encontradas: [],
        hora_actual: '',
    },
    mounted: function () {
        let th = this;
        this.initTable();
        $("#datatable-visitas").on("click", ".editar-detalle", function() {
            th.agregarDetallesRestriccion(this.value);
        });
        
    },
    methods: {
        initTable: async function() {
            this.visitaBuscadaTerm = '';
            this.visitas_encontradas = [];

            KTApp.blockPage({overlayColor: '#000000', state: 'primary', message: 'Buscando...'});
            const respVisitas = await axios.get(`${GLOBAL_APISERVER}/private/domtech/personas_baneadas/`);
            console.log("Respuesta de visitas: ", respVisitas);
            KTApp.unblockPage();
            if(respVisitas.data.response === 'success') {
                this.visitas_encontradas = respVisitas.data.data.filter(visita => visita.ESTADO === "1");
            } else {
                this.visitas_encontradas = [];
            }
            this.crear_tabla(this.visitas_encontradas);
        },
        crear_tabla: function(visitas) {
            

            this.table = $('#datatable-visitas').DataTable({
                responsive: true,
                data: visitas,
                columns: [
                    { data: 'ID' },
                    { data: 'NOMBRE' },
                    { data: 'FECHA_SALIDA' },
                    {
                        data: 'DETALLE',
                        render: function (data, type, row) {
                            // Convertir el valor JSON en un objeto JavaScript
                            var detalleObj = JSON.parse(data);
                            return detalleObj;
                        }
                    },
                    {
                        data: 'ID_REGISTRO',
                        className: 'text-center',
                        orderable: false,
                        render: function (data, type, row) {
                            return `<button class="btn btn-primary btn-sm" onclick="app.agregarDetallesRestriccion(${row.ID_REGISTRO})">Editar</button>`;
                        },
                    },
                ],
                order: [
                    [0, 'asc'],
                ],
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(_TOTAL_ registros con estos filtros)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No hay datos disponibles",
                },
                
            });
        },
        actualizarTabla: function(){
            this.table.destroy();
            for(i = 0; i < this.visitas_encontradas.length; i++){
                document.getElementById("datatable-visitas").deleteRow(-1);
            }
            this.initTable();
        },
        elegirVisita: async function(id_visita_elegida){
            Swal.fire({
                title: "Finalizar visita",
                text: "¿Estás seguro de finalizar la visita?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: "Sí, finalizar",
                cancelButtonText: "Cancelar",
            })
            .then(async resultado => {
                if (resultado.value) {
                    const put_data = {
                        STATUS: 'finalizada',
                        ID: id_visita_elegida, 
                        FECHA_SALIDA: this.hora_actual,
                    };
                    
                    const putFinalizarVisita = await axios.put(`${GLOBAL_APISERVER}/private/domtech/registro_visita/`,put_data);
        
                    if (putFinalizarVisita.data.response === 'success') {
                        this.actualizarTabla();
                        Swal.fire("Visita Finalizada","La visita ha sido finalizada exitosamente", "success");
                    } else {
                        this.actualizarTabla();
                        Swal.fire("Algo salió mal","Vuelve a intentarlo, no se finalizó la visita", "error");
                    }
                }
            });
        },
        // restringirVisita: async function (id_visita) {
        //     Swal.fire({
        //         title: "Restringir visita",
        //         text: "¿Estás seguro de restringir al visitante?",
        //         icon: 'error',
        //         showCancelButton: true,
        //         confirmButtonText: "Sí, restringir",
        //         cancelButtonText: "Cancelar",
        //     })
        //     .then(async resultado => {
        //         if (resultado.value) {
        //             const post_data = {
        //                 STATUS: 'finalizada',
        //                 ID: id_visita, 
        //                 FECHA_SALIDA: this.hora_actual,
        //             };
                    
        //             const postRestringirVisita = await axios.post(`${GLOBAL_APISERVER}/private/domtech/restringir_visita/`,post_data);
    
        //             if (postRestringirVisita.data.response === 'success') {
        //                 this.actualizarTabla();
        //                 Swal.fire("Visitante restringido","El visitante se ha restringido exitosamente", "success");
        //                 this.agregarDetallesRestriccion(id_visita);
        //             } else {
        //                 this.actualizarTabla();
        //                 Swal.fire("Algo salió mal","Vuelve a intentarlo, no se restringió la visita", "error");
        //             }
        //         }
        //     });

            
        // },
        agregarDetallesRestriccion: async function(id_visita) {
            Swal.fire({
                title: "Detalles de la restricción",
                text: "Ingresa los detalles de la restricción",
                input: 'text',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                confirmButtonText: "Guardar",
                cancelButtonText: "Cancelar",
            }).then(async (resultado) => {
                if (resultado.isConfirmed) {
                    const detallesRestriccion =resultado.value;
                    
                    console.log("Detalles de la restricción: ", detallesRestriccion, typeof(detallesRestriccion));


                    const detallesObjeto= JSON.stringify(detallesRestriccion);

                    const post_data_detalle = {
                        idRegistro: id_visita,
                        detalles: detallesObjeto, 
                        
                    };

                    try{
                        const response= await axios.post(`${GLOBAL_APISERVER}/private/domtech/detalles_restriccion/`,post_data_detalle);
                        if(response.data.response === 'success') {
                            swal.fire("Detalles guardados exitosamente", "Los detalles de la restricción se han guardado exitosamente", "success");
                            this.actualizarTabla();

                        } else {
                            console.log("Algo salió mal", response.data.message);
                            this.actualizarTabla();
                        }
                    } catch (error) {
                        console.log("Error al enviar los detalles al backend");
                    }
                }
            });
        },

        tomarFechaActual() {
            this.hora_actual = moment().format('yyyy-MM-DDTHH:mm');
            //console.log('La fecha de entrada es: ' + this.hora_actual);
        }
    },
});