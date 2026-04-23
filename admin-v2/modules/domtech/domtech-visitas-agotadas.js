axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table: '',
        visitaBuscadaTerm: '',
        visitas_encontradas: [],
    },
    mounted: function () {
        let th = this;
        this.initTable();
        $("#datatable-visitas").on("click", ".finalizar-visita", function() {
            th.elegirVisita(this.value);
        });
    },
    methods: {
        initTable: async function() {
            this.visitaBuscadaTerm = '';
            this.visitas_encontradas = [];

            KTApp.blockPage({overlayColor: '#000000', state: 'primary', message: 'Buscando...'});
            const updateVisitasAgotadas = await axios.get(`${GLOBAL_APISERVER}/private/domtech/visitas_agotadas/`);
            const respVisitas = await axios.get(`${GLOBAL_APISERVER}/private/domtech/registros_visita_agotada/by_term/?term=${this.visitaBuscadaTerm}`);
            KTApp.unblockPage();
            if(respVisitas.data.response === 'success') {
                this.visitas_encontradas = respVisitas.data.data;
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
                    {data: 'NOMBRE'},
                    {data: 'FECHA_ENTRADA'},
                    {data: 'FECHA_SALIDA'},
                    {data: 'NUMERO_DE_PREDIO'},
                    {data: 'ID'}
                ],
                order: [
                    [2, 'asc']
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
                columnDefs: [
                    {
                        targets: 4,
                        orderable: false,
                        render: function(data, type, row, meta) { 
                            return `<button value="${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 finalizar-visita" data-toggle="tooltip" data-placement="top" data-original-title="Finalizar visita">
                            <i class="fa fa-check-circle"></i>
                            </button>
                            `;
                        },
                    }
                ],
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
        }
    },
});