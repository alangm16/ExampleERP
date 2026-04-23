axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        pagos: [],
        table: "",
    },
    mounted: function () {
        this.busca_pagos();
        // boton_editar_producto
    },
    methods: {
        busca_pagos: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/public/golfhub/pagos_rechazados/')
                .then(async response => {
                    this.pagos = response.data.data;

                    this.table = $('#datatable-pagos').DataTable({
                        responsive: true,
                        data: this.pagos,
                        columns: [
                            {
                                data: 'FECHA'
                            },
                            {
                                data: 'ZONA'
                            },
                            {
                                data: 'TOTAL'
                            },
                            {
                                data: 'NOMBRE'
                            },
                            {
                                data: 'EMAIL'
                            },
                            {
                                data: 'STATUS'
                            },
                            
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ]
                    });


                    $('#export_print').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function (e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla: function () {
            this.table.destroy();
            this.busca_pagos();
        },
    },
});