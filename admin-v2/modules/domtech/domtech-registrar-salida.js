axios.defaults.headers.common["token"] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common["sesion"] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table: '',
        visitaBuscadaTerm: '',
        visitas_encontradas: [],
        hora_actual: '',
        imagenAmpliada: '',
        tipoFoto: '',
    },
    mounted: function () {
        let th = this;
        this.initTable();
        $("#datatable-visitas").on("click", ".finalizar-visita", function () {
            th.elegirVisita(this.value);
        });
        $("#datatable-visitas").on("click", ".restringir-visitante", function () {
            th.restringirVisita(this.value);
        });
        this.tomarFechaActual();
    },
    methods: {
        initTable: async function () {
            this.visitaBuscadaTerm = '';
            this.visitas_encontradas = [];

            KTApp.blockPage({ overlayColor: '#000000', state: 'primary', message: 'Buscando...' });
            const respVisitas = await axios.get(`${GLOBAL_APISERVER}/private/domtech/visitas_all/`);
            KTApp.unblockPage();
            if (respVisitas.data.response === 'success') {
                this.visitas_encontradas = respVisitas.data.data;
            } else {
                this.visitas_encontradas = [];
            }
            this.crear_tabla(this.visitas_encontradas);
        },
        crear_tabla: function (visitas) {
            this.table = $('#datatable-visitas').DataTable({
                responsive: true,
                data: visitas,
                columns: [
                    {
                        data:  'FOLIO'
                    },
                    {
                        data: 'IMAGEN_AMBERSO',
                        render: function (data) {
                            const imgURLA = GLOBAL_REPOSERVER + "/public/foto_id/" + data;
                            return `<img src="${imgURLA}" alt="Amberso" data-url="${imgURLA}" class="imagen-ampliable" width="50" height="50">`;
                        }
                    },
                    {
                        data: 'IMAGEN_REVERSO',
                        render: function (data) {
                            const imgURLR = GLOBAL_REPOSERVER + "/public/foto_id/" + data;
                            return `<img src="${imgURLR}" alt="Reverso" data-url="${imgURLR}" class="imagen-ampliable" width="50" height="50">`;
                        }
                    },
                    { data: 'FECHA_ENTRADA' },
                    { data: 'FECHA_SALIDA',
                        render: function (data) {
                            if (data == null || data == '0000-00-00 00:00:00') {
                                return `La visita no ha finalizado`;
                            } else {
                                return data;
                            }
                    },
                    },
                    { data: 'NUMERO_CASA' },
                    { data: 'PASEO' },                    
                    {data: 'ID', render: function (data, type, row, meta) {
                        return `
                        <button value="${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 finalizar-visita" data-toggle="tooltip" data-placement="top" data-original-title="Finalizar visita">
                            <i class="fa fa-check-circle"></i>
                        </button>
                        <button value="${data}" class="btn btn-link-danger btn-hover-link-primary btn-sm btn-icon mr-2 restringir-visitante" data-toggle="tooltip" data-placement="top" data-original-title="Restringir visitante">
                            <i class="fa fa-times-circle"></i>
                        </button>
                        `;
                        },
                    },
                ],
                order: [
                    [2, 'asc']
                ],
                language: {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron registros",
                    infoFiltered: "(_TOTAL_ registros con estos filtros)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No hay datos disponibles",
                }
            });
        },
        mostratImagenAmpliada(event) {
            const target = event.target;
            if (target && target.classList.contains('imagen-ampliable')) {
                const imgUrl = target.getAttribute('data-url');
                const ladoFoto = target.getAttribute('alt');
                this.imagenAmpliada = imgUrl;
                this.tipoFoto = ladoFoto;
                //console.log("URL de la imagen: ", this.imagenAmpliada);
                $('#imagenModal').modal('show');
            }
        },
        actualizarTabla: function () {
            this.table.destroy();
            for (i = 0; i < this.visitas_encontradas.length; i++) {
                document.getElementById("datatable-visitas").deleteRow(-1);
            }
            this.tomarFechaActual();
            this.initTable();
        },
        elegirVisita: async function (id_visita_elegida) {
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
                            STATUS: 'FINALIZADA',
                            ID: id_visita_elegida,
                            FECHA_SALIDA: moment().format('yyyy-MM-DD HH:mm:ss'),
                        };

                        const putFinalizarVisita = await axios.put(`${GLOBAL_APISERVER}/private/domtech/registro_visita/`, put_data);

                        if (putFinalizarVisita.data.response === 'success') {
                            this.actualizarTabla();
                            Swal.fire("Visita Finalizada", "La visita ha sido finalizada exitosamente", "success");
                            this.updateQRStatus(id_visita_elegida);
                        } else {
                            this.actualizarTabla();
                            Swal.fire("Algo salió mal", "Vuelve a intentarlo, no se finalizó la visita", "error");
                        }
                    }
                });
        },
        restringirVisita: async function (id_visita) {
            Swal.fire({
                title: "Restringir visita",
                text: "¿Estás seguro de restringir al visitante?",
                icon: 'error',
                showCancelButton: true,
                confirmButtonText: "Sí, restringir",
                cancelButtonText: "Cancelar",
            })
                .then(async resultado => {
                    if (resultado.value) {
                        const post_data = {
                            STATUS: 'FINALIZADA',
                            ID: id_visita,
                            FECHA_SALIDA: this.hora_actual,
                        };

                        const postRestringirVisita = await axios.post(`${GLOBAL_APISERVER}/private/domtech/restringir_visita/`, post_data);

                        if (postRestringirVisita.data.response === 'success') {
                            this.actualizarTabla();
                            Swal.fire("Visitante restringido", "El visitante se ha restringido exitosamente", "success");
                            this.agregarDetallesRestriccion(id_visita);
                        } else {
                            this.actualizarTabla();
                            Swal.fire("Algo salió mal", "Vuelve a intentarlo, no se restringió la visita", "error");
                        }
                    }
                });


        },
        agregarDetallesRestriccion: async function (id_visita) {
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
                    const detallesRestriccion = resultado.value;

                    console.log("Detalles de la restricción: ", detallesRestriccion, typeof (detallesRestriccion));


                    const detallesObjeto = JSON.stringify(detallesRestriccion);

                    const post_data = {
                        idRegistro: id_visita,
                        detalles: detallesObjeto,
                    };

                    try {
                        const response = await axios.post(`${GLOBAL_APISERVER}/private/domtech/detalles_restriccion/`, post_data);
                        if (response.data.response === 'success') {
                            console.log("Detalles enviados al backend");
                        } else {
                            console.log("Algo salió mal", response.data.message);
                        }
                    } catch (error) {
                        console.log("Error al enviar los detalles al backend");
                    }
                }
            });
        },
        async updateQRStatus(idVisita) {
            const formData = new FormData();
            formData.append('ID', idVisita);

            await axios.post(`${GLOBAL_APISERVER}/private/domtech/liberar/qr_status/`, formData)
                .then(response => {
                    console.log(response.data);
                })
                .catch(error => {
                    console.error('Error al liberar el QR:', error);
                });
        },
        tomarFechaActual() {
            this.hora_actual = moment().format('yyyy-MM-DD HH:mm:ss');
            //console.log('La fecha de entrada es: ' + this.hora_actual);
        }
    },
});