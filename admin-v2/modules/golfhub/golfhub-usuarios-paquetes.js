axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        ubicacion: 1,
        usuarios: [],
        table: "",
        idusuario: '',
        hash: '',
        email: '',
        tarjetas: [],
    },
    mounted: function () {
        let th = this;
        th.busca_usuarios();
        $(document).on('click', '.btn-view-card', function () {
            let rowData = th.table.row($(this).closest('tr')).data();
            $('#email').val(rowData.EMAIL);
            $('#hash').val('');
            $('#modal-conectar-tarjeta').modal('show');
        });
    },
    methods: {
        busca_usuarios: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/golfhub/paquetesprepago/' + '?ubi=' + this.ubicacion)
                .then(response => {
                    let usuarios = response.data.data;
                    th.usuarios = usuarios;

                    let _tabla = this.table = $('#datatable-usuarios').DataTable({
                        pageLength: 100,
                        dom: 'lrtip',
                        lengthChange: false,
                        responsive: true,
                        searching: {
                            search: $('#customSearch').val()
                        },
                        data: usuarios,
                        columns: [
                            { data: 'ID' },
                            { data: 'NOMBRE' },
                            { data: 'EMAIL' },
                            { data: 'VISITAS_RESTANTES' },
                            { data: 'VISITAS_USADAS' },
                            { data: 'FECHA_CREACION' },
                            { data: 'DIAS_RESTANTES' },
                            { data: 'FECHA_VENCIMIENTO' },
                            {
                                data: null,
                                orderable: false,
                                render: function (data, type, row, meta) {
                                    return `
                                        <div style="width: 10em;">
                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 btn-view-card" data-toggle="tooltip" data-placement="top" data-original-title="Asignar Tarjeta">
                                                <i class="fa fa-credit-card"></i>
                                            </a>
                                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 btn-view-card-config" data-toggle="tooltip" data-placement="top" data-original-title="Ajustes" data-email="${row.EMAIL}">
                                                <i class="fa fa-cog"></i>
                                            </a>
                                        </div>
                                    `;
                                }
                            }
                        ],
                        order: [
                            [0, 'asc']
                        ],
                        language: {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostrar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total",
                            infoEmpty: "No se encontraron usuarios",
                            infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                            loadingRecords: "Cargando Registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No hay datos disponibles",
                            aria: {
                                sortAscending: ": activar para ordenar la columna de manera ascendente",
                                sortDescending: ": activar para ordenar la columna de manera descendente"
                            }
                        },
                        footerCallback: function (row, data, start, end, display) {
                            var column = 2;
                            var api = this.api(),
                                data;

                            var intVal = function (i) {
                                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                            };

                            var total = api.column(column).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            var pageTotal = api.column(column, {
                                page: 'current'
                            }).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            $(api.column(column).footer()).html(
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Usuarios)',
                            );
                        },
                    });
                    $('#customSearch').on('keyup', function () {
                        _tabla.search(this.value).draw();
                    });
                    $('#datatable-usuarios tbody').on('click', '.btn-view-card-config', function () {
                        var email = $(this).data('email');
                        th.buscarTarjetasUsuario(email);
                    });
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        buscarTarjetasUsuario: function (email) {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/golfhub/usuarioprepago/', {
                    params: { email: email }
                })
                .then(response => {
                    let user = response.data.data;
                    let userId = user.ID_CLIENTE;
                    th.$refs.modalTitle.innerText = `Tarjetas de ${user.NOMBRE}`;
                    th.tablaTarjetas(userId);
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        tablaTarjetas: function (userId) {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/golfhub/usuariotarjetas/?id_usuario=' + userId)
                .then(response => {
                    let tarjetas = response.data.data;
                    let tableBody = $('#datatable-tarjetas tbody');
                    tableBody.empty();
                    tarjetas.forEach(tarjeta => {
                        tableBody.append(`
                            <tr>
                                <td>${tarjeta.HASH}</td>
                                <td><button class="btn btn-danger btn-sm btn-desvincular" data-id="${tarjeta.ID}">Desvincular</button></td>
                            </tr>
                        `);
                    });
                    $('#datatable-tarjetas').off('click', '.btn-desvincular').on('click', '.btn-desvincular', function () {
                        let idTarjeta = $(this).data('id');
                        th.desvincularTarjeta(idTarjeta);
                    });
                    $('#modal-configuracion-tarjeta').modal('show');
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        desvincularTarjeta: function (idTarjeta) {
            axios.post(GLOBAL_APISERVER + '/private/golfhub/desvincular/?id=' + idTarjeta)
            .then(response => {
                this.showAlert({ icon: 'success', title: 'Tarjeta desvinculada correctamente'})
                $('#modal-configuracion-tarjeta').modal('hide');
            })
            .catch(error => {
                this.showAlert({ icon: 'error', title: 'Error al desvincular tarjeta'})
                $('#modal-configuracion-tarjeta').modal('hide');
            });
        },
        actualiza_tabla: function () {
            this.table.destroy();
            this.busca_usuarios();
        },
        async conectarTarjeta() {
            let email = $('#email').val();
            let hash = $('#hash').val();
            this.email = email;
            this.hash = hash;
            const respClientes = await axios.get(GLOBAL_APISERVER + `/private/golfhub/usuarioprepago/?email=${this.email}`);
            this.idusuario = respClientes.data.data.ID_CLIENTE;
            try {
                const respuesta = await axios.post(GLOBAL_APISERVER + '/private/golfhub/validarhash/', {
                    hash: hash,
                    id_usuario: this.idusuario
                });
                if (respuesta.data.mensaje === "QR NO disponible") {
                    await this.showAlert({ icon: 'error', title: 'QR NO disponible', text: 'Verifica QR'})
                } else if (respuesta.data.mensaje === "QR asignado correctamente") {
                    await this.showAlert({ icon: 'success', title: 'Éxito', text: 'QR asignado correctamente'})
                    $('#modal-conectar-tarjeta').modal('hide');
                } else if (respuesta.data.mensaje === "QR no válido") {
                    await this.showAlert({ icon: 'error', title: 'QR no válido', text: 'Verifica QR'})
                } else if (respuesta.data.mensaje === "Entrada no válida") {
                    await this.showAlert({ icon: 'warning', title: 'Entrada no válida', text: 'Completa los campos correctamente'})
                }
            } catch (error) {
                console.error("Error al conectar tarjeta:", error);
            }
        },
        HashInput(event) {
            const hash = event.target.value;
            if (hash.length === 8) {
                this.conectarTarjeta();
            }
        },
        async showAlert(opts) {
            const alerta = await Swal.fire({
                ...opts,
                showConfirmButton: false,
                timer: 2000,
            });
            return alerta;
        }
    },
});