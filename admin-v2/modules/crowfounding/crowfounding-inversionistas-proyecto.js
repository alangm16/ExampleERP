axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevoProyecto: true,
        nombre: "",
        id: "",
        check_deuda: false,
        check_capital: false,
        deuda_personalizada: 0,
        capital_personalizado: 0,
        inversionistas: [],
        inversionistas_not_in_project: [],
        op_inversionista: {selected: ''}, // agregar inversionista de los que ya existen
        inversionista: { DEUDA: 0, CAPITAL: 0, TASA_ANUAL: 0, TIR_ESTIMADA: 0, PAGO_INTERESES: 'Mensual' },
        table: "",
        table_inversionistas_pago: "",
        proyecto_inversionista: {},
        nuevo_pago: { TIPO_PAGO: 'Capital'},
        inversionista_elegido: { NOMBRE: '' },
        proyecto: {},
        dropzone_archivo: "",
        inversionista_editar: {},
        intereses: ["Mensual", "Anual"],
        tipo_pago: ["Capital", "Intereses", "Capital/Intereses"],
    },
    mounted:function() {
        let th = this;
        if(id) {
            this.id = id;
            this.vistaNuevoProyecto = false;
            this.obtener_proyecto();
            this.carga_inversionistas();
            this.obtener_inversionistas_not_in_project();
            this.crear_tabla_inversionista_pagos();
        }
        $("#datatable-inversionistas").on("click", ".remover-inversionista", function() {
            let self_input = $(this);
            let inversionista = $(this)[0];
            let id_tec = $(inversionista).attr("key");
            Swal.fire({
                title: "¿Estás seguro de removerlo?",
                text: "El inversionista ya no estará en este proyecto",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo removerlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.remover_inversionista(id_tec);
                }
            });
        });

        $("#datatable-inversionistas").on("click", ".ver-pagos", function() {
            let proyecto_inversionista = $(this)[0];
            let id_tec = $(proyecto_inversionista).attr("key");
            $("#modal-ver-pagos").modal("show");
            $(".txt-moneda").val("0");
            th.obtener_pagos(id_tec);
        });

        $("#datatable-inversionistas").on("click", ".editar-inversionista-proyecto", function() {
            let proyecto_inversionista = $(this)[0];
            let id_tec = $(proyecto_inversionista).attr("key");
            $("#modal-editar-inversionista").modal("show");
            th.inversionista_editar.ID = id_tec;
            th.obtener_inversionista_proyecto();
        });

        $("#datatable-inversionistas").on("click", ".eliminar-inversionista-proyecto", async function() {
            let proyecto_inversionista = $(this)[0];
            let id_tec = $(proyecto_inversionista).attr("key");
            let result = await Swal.fire({
                title: "Aviso",
                text: "¿Estás seguro de eliminar este inversionista de este proyecto?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminar!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            });
            if(result.value) {
                th.eliminar_inversionista_proyecto(id_tec);
            }
        });

        $("#datatable-inversionistas-pagos").on("click", ".eliminar-pago", async function() {
            let proyecto_inversionista = $(this)[0];
            let id_tec = $(proyecto_inversionista).attr("key");
            let result = await Swal.fire({
                title: "Aviso",
                text: "¿Estás seguro de eliminar este pago?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminar!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            });
            if(result.value) {
                th.eliminar_pago(id_tec);
            }
        });

        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false, digits: 8 });

        $(".txt-d2").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false, digits: 2 });

        $('#datatable-inversionistas').on( 'draw.dt', function () {
            $('#datatable-inversionistas [data-toggle="tooltip"]').tooltip();
        });

        $('#datatable-inversionistas-pagos').on( 'draw.dt', function () {
            $('#datatable-inversionistas-pagos [data-toggle="tooltip"]').tooltip();
        });

        this.dropzone_archivo = new Dropzone('#dropzone_archivo',{
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            autoQueue: false, // Make sure the files aren't queued until manually added
            acceptedFiles: "image/*, application/pdf,.psd",
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            success : function(file, response) { 
                if(response.response === "ok") {
                    th.agregar_pago(response.filename);
                }else{
                    toastr.error('No se pudo subir el archivo');
                    th.dropzone_archivo.enqueueFiles(th.dropzone_archivo.getFilesWithStatus(Dropzone.ADDED));
                }
            }
        });
        $('#kt_daterangepicker_3').daterangepicker({
            buttonClasses: ' btn',
            applyClass: 'btn-primary',
            cancelClass: 'btn-secondary',
            startDate: moment('2022-01-01', 'YYYY-MM-DD').toDate(),
            endDate: moment('2022-02-01', 'YYYY-MM-DD').toDate(),
        }, function(start, end, label) {
            $('#kt_daterangepicker_3 .form-control').val( start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
            th.inversionista_editar.FECHA_INVERSION = start.format('YYYY-MM-DD');
            th.inversionista_editar.FECHA_INVERSION_FIN = end.format('YYYY-MM-DD');
        });
        $('#kt_daterangepicker_4').daterangepicker({
            buttonClasses: ' btn',
            applyClass: 'btn-primary',
            cancelClass: 'btn-secondary',
            startDate: moment('2022-01-01', 'YYYY-MM-DD').toDate(),
            endDate: moment('2022-02-01', 'YYYY-MM-DD').toDate(),
        }, function(start, end, label) {
            $('#kt_daterangepicker_4 .form-control').val( start.format('YYYY-MM-DD') + ' / ' + end.format('YYYY-MM-DD'));
            th.inversionista.FECHA_INVERSION = start.format('YYYY-MM-DD');
            th.inversionista.FECHA_INVERSION_FIN = end.format('YYYY-MM-DD');
        });
    },
    methods: {
        obtener_proyecto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/crowfounding/proyecto/?id=' + id
                )
            .then(response => {
                let proyecto = response.data.data[0];
                this.proyecto = proyecto;
                this.deuda_personalizada = this.proyecto.DEUDA;
                this.capital_personalizado = this.proyecto.CAPITAL;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        carga_inversionistas: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/crowfounding/inversionistas_in_project/?proyecto=' + id)
                .then(response => {
                    let inversionistas = response.data.data;
                    th.inversionistas = inversionistas;
                    KTApp.blockPage({
                        overlayColor: '#000000',
                        state: 'primary',
                        message: 'Procesando...'
                    });

                    this.table = $('#datatable-inversionistas').DataTable({
                        responsive: true,
                        data: inversionistas,
                        columns: [
                            { data: 'FECHA_INVERSION', render: function(data) {
                                return moment(data, 'YYYY-MM-DD').format('DD-MM-YYYY');
                            }},
                            { data: 'FECHA_INVERSION_FIN', render: function(data) {
                                return moment(data, 'YYYY-MM-DD').format('DD-MM-YYYY');
                            }},
                            { data: 'NOMBRE'},
                            { data: 'MONTO_INVERTIDO', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                            { data: 'DEUDA', render: $.fn.dataTable.render.number( ',', '.', 2, '', '%')},
                            { data: 'CAPITAL', render: $.fn.dataTable.render.number( ',', '.', 2, '', '%')},
                            { data: 'VAL_DEUDA', render: $.fn.dataTable.render.number( ',', '.', 2, '', '%')},
                            { data: 'VAL_CAPITAL', render: $.fn.dataTable.render.number( ',', '.', 2, '', '%')},
                            { data: 'ID_PROYECTO_INVERSIONISTA', width:'20%' }
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [
                        ],
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron inversionistas",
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
                        columnDefs: [{
                            targets: -1,
                            orderable: false,
                            render: function (data, type, full, meta) {
                                return `
                                        <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-inversionista-proyecto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="./?view=crowfounding-inversionista-proyectos-archivos&menu=crowfounding-inversionista-proyectos-archivos&id=${data}" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Ver/subir documentos">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                        <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 ver-pagos" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Historial de pagos">
                                            <i class="fas fa-file-invoice-dollar"></i>
                                        </a>
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon eliminar-inversionista-proyecto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                            `;
                            },
                        }],
                        footerCallback: function (row, data, start, end, display) {

                            var column = 2;
                            var api = this.api(),
                                data;

                            // Remove the formatting to get integer data for summation
                            var intVal = function (i) {
                                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
                            };

                            // Total over all pages
                            var total = api.column(column).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Total over this page
                            var pageTotal = api.column(column, {
                                page: 'current'
                            }).data().reduce(function (a, b) {
                                return intVal(a) + intVal(b);
                            }, 0);

                            // Update footer
                            $(api.column(column).footer()).html(
                                '$' + KTUtil.numberString(pageTotal.toFixed(2)) + '<br/> (Total de Ventas)',
                            );
                        },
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
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    KTApp.unblockPage();
                    console.log(error);
                })
        },
        obtener_inversionistas_not_in_project: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/crowfounding/inversionistas_not_in_project/?proyecto=" + id)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.inversionistas_not_in_project = response.data.data;
                    this.$nextTick(() => {
                        $('#select_inversionistas').select2({
                            placeholder: "Elige un inversionista"
                        });
                        $('#select_inversionistas').on("change", function (e) { 
                            th.op_inversionista.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        agregar_inversionista: function() {
            if(!this.op_inversionista.selected) return toastr.error("Elige un inversionista");
            let monto = this.inversionista.MONTO_INVERTIDO ? Number(this.inversionista.MONTO_INVERTIDO.replaceAll(",", "")) : 0;
            if(monto <= 0) return toastr.error("El monto debe ser mayor a 0");
            let rendimiento = this.inversionista.CAPITAL + this.inversionista.DEUDA;
            if(rendimiento != 100) return toastr.error('La suma de capital y deuda debe dar 100%');
            let tasa_anual = this.inversionista.TASA_ANUAL ? Number(this.inversionista.TASA_ANUAL.replaceAll(",", "")) : 0;
            if(tasa_anual <= 0) return toastr.error("La tasa anual debe ser mayor a 0");
            let tir_estimada = this.inversionista.TIR_ESTIMADA ? Number(this.inversionista.TIR_ESTIMADA.replaceAll(",", "")) : 0;
            if(tir_estimada <= 0) return toastr.error("La TIR estimada debe ser mayor a 0");
            if(this.inversionista.PAGO_INTERESES == '') return toastr.error("El pago intereses no puede quedar vacío");
            let post_data = {
                ID_PROYECTO: this.id,
                ID_INVERSIONISTA: this.op_inversionista.selected,
                MONTO_INVERTIDO: monto,
                DEUDA: this.inversionista.DEUDA,
                CAPITAL: this.inversionista.CAPITAL,
                VAL_DEUDA: this.check_deuda==true ? this.deuda_personalizada: this.proyecto.DEUDA,
                VAL_CAPITAL: this.check_capital==true ? this.capital_personalizado: this.proyecto.CAPITAL,
                MESES: this.proyecto.MESES,
                FECHA_INVERSION: this.inversionista.FECHA_INVERSION ,
                FECHA_INVERSION_FIN: this.inversionista.FECHA_INVERSION_FIN,
                TASA_ANUAL: tasa_anual,
                TIR_ESTIMADA: tir_estimada,
                PAGO_INTERESES: this.inversionista.PAGO_INTERESES,
            };
            this.guardar_inversionista_proyecto(post_data);
            
        },
        guardar_inversionista_proyecto: function(post_data) {
            axios
                .post( GLOBAL_APISERVER + "/private/crowfounding/inv_in_project/", post_data)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Excelente!","inversionista agregado al proyecto", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                })
        },
        remover_inversionista: function(id_tec) {
            axios
                .delete(GLOBAL_APISERVER + '/private/crowfounding/inversionista_in_project/?proyecto=' + id + "&inversionista=" + id_tec)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Removido!", "El inversionista fue removido", "success");
                    location.reload();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        crear_tabla_inversionista_pagos: function () {
            this.table_inversionistas_pago = $('#datatable-inversionistas-pagos').DataTable({
                responsive: true,
                data: [],
                pageLength: 3,
                aLengthMenu: [[3, 10, 50, -1], [3, 10, 50, "Todos"]],
                columns: [
                    {data: 'PAGO', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    {data: 'TIPO_PAGO'},
                    {data: 'IVA', render: $.fn.dataTable.render.number( null, '.', 2, null, '%' )},
                    {data: 'IVA_RETENIDO', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    {data: 'ISR_RETENIDO', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                    {data: 'FECHA_CREACION', render: function (data) {
                        return moment(data, "YYYY-MM-DD HH:mm:ss").format("DD-MM-YYYY HH:mm:ss");
                    }},
                    {data: 'ARCHIVO', render: function (data, type, row) {
                        if(data) return `
                            <a href="${GLOBAL_PUBLIC_REPO}/${data}" target="_blank"> Ver/descargar archivo </a>
                        `;
                        return 'No hay archivo';
                    }},
                    {data: 'ID', render: function (data) {
                        return `
                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon eliminar-pago" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </a>
                        `;
                    }}
                ],
                buttons: [
                    'print',
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5',
                ],
                order: [],
                language: {
                    processing: "Procesando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron inversionistas",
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
        },
        obtener_pagos: async function (id) {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                this.nuevo_pago.ID_PROYECTO_INVERSIONISTA = id;
                $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false, allowMinus: false });
                let params = {
                    proyecto_inversionista: id
                }
                let { NOMBRE, MONTO_INVERTIDO } = {...this.inversionistas.find(i => i.ID_PROYECTO_INVERSIONISTA === id)};
                let response = await axios.get(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/inversionista/pagos/`, { params });
                let { data: pagos = [] } = response.data;
                let { total_pagos: total_pagos = 0 } = response.data;
                this.proyecto_inversionista = { 
                    NOMBRE_INVERSIONISTA: NOMBRE, 
                    MONTO_INVERTIDO: MONTO_INVERTIDO,
                    TOTAL_PAGOS: total_pagos,
                    POR_PAGAR: MONTO_INVERTIDO - total_pagos
                }
                await this.actualizar_tabla_pagos(pagos);
                KTApp.unblockPage();
            } catch (error) {
                KTApp.unblockPage();
                console.log(error);
            }
        },
        actualizar_tabla_pagos: async function (pagos) {
            await this.table_inversionistas_pago.clear();
            await this.table_inversionistas_pago.rows.add(pagos);
            await this.table_inversionistas_pago.draw();
        },
        agregar_pago_archivo: function () {
            let th = this;
            if (th.dropzone_archivo.files && th.dropzone_archivo.files.length > 0) {
                th.dropzone_archivo.enqueueFiles(th.dropzone_archivo.getFilesWithStatus(Dropzone.ADDED));    
            }else {
                this.agregar_pago();
            }  
        },
        agregar_pago: async function (archivo = '') {
            try {
                let pago = this.nuevo_pago.PAGO ? Number(this.nuevo_pago.PAGO.replaceAll(",","")) : 0;
                if (pago <= 0) return toastr.warning("El pago debe ser mayor a 0");
                if (pago > this.proyecto_inversionista.POR_PAGAR) return toastr.warning("El pago debe ser menor o igual a lo que le falta por cubrir");
                let iva = this.nuevo_pago.IVA ? Number(this.nuevo_pago.IVA.replaceAll(",","")) : 0;
                if (iva <= 0) return toastr.warning("El IVA debe ser mayor a 0");
                let iva_retenido = this.nuevo_pago.IVA_RETENIDO ? Number(this.nuevo_pago.IVA_RETENIDO.replaceAll(",","")) : 0;
                if (iva_retenido <= 0) return toastr.warning("El IVA retenido debe ser mayor a 0");
                let isr_retenido = this.nuevo_pago.ISR_RETENIDO ? Number(this.nuevo_pago.ISR_RETENIDO.replaceAll(",","")) : 0;
                if (isr_retenido <= 0) return toastr.warning("El ISR retenido debe ser mayor a 0");
                let post_data = {
                    ID_PROYECTO_INVERSIONISTA: this.nuevo_pago.ID_PROYECTO_INVERSIONISTA,
                    PAGO: pago,
                    ARCHIVO: archivo,
                    IVA: iva,
                    IVA_RETENIDO: iva_retenido,
                    ISR_RETENIDO: isr_retenido,
                    TIPO_PAGO: this.nuevo_pago.TIPO_PAGO,
                }
                let response = await axios.post(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/inversionista/pago/`, post_data );
                if(response.data.response === "success") {
                    Swal.fire("¡Excelente!","Pago guardado","success");
                    $(".txt-moneda").val("0");
                    this.obtener_pagos(this.nuevo_pago.ID_PROYECTO_INVERSIONISTA);
                }else {
                    toastr.error("Algo salio mal");
                }
                this.dropzone_archivo.removeAllFiles(true);
            } catch (error) {
                console.log(error);
            }
        },
        formatear_numero_moneda: function (numero = 0) {
            return KTUtil.numberString(numero);
        },
        validar_deuda: function () {
            this.inversionista.DEUDA = Math.abs(parseFloat(this.inversionista.DEUDA));
            if(this.inversionista.DEUDA > 100) this.inversionista.DEUDA = 100;
            this.inversionista.CAPITAL = 100 - this.inversionista.DEUDA;
        },
        validar_capital: function () {
            this.inversionista.CAPITAL = Math.abs(parseFloat(this.inversionista.CAPITAL));
            if(this.inversionista.CAPITAL > 100) this.inversionista.CAPITAL = 100;
            this.inversionista.DEUDA = 100 - this.inversionista.CAPITAL;
        },
        validar_deuda_u: function () {
            this.inversionista_editar.DEUDA = Math.abs(parseFloat(this.inversionista_editar.DEUDA.toFixed(8)));
            if(this.inversionista_editar.DEUDA > 100) this.inversionista_editar.DEUDA = 100;
            this.inversionista_editar.CAPITAL = 100 - this.inversionista_editar.DEUDA;
        },
        validar_capital_u: function () {
            
            this.inversionista_editar.CAPITAL = Math.abs(parseFloat(this.inversionista_editar.CAPITAL.toFixed(8)));
            if(this.inversionista_editar.CAPITAL > 100) this.inversionista_editar.CAPITAL = 100;
            this.inversionista_editar.DEUDA = 100 - this.inversionista_editar.CAPITAL;
        },
        obtener_inversionista_proyecto: async function () {
            try {
                let params = { id: this.inversionista_editar.ID }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/crowfounding/inv_in_project/`, { params });
                let { data: inversionista_proyecto = {} } = response.data;
                this.inversionista_editar = {
                    ID: inversionista_proyecto.ID,
                    DEUDA: inversionista_proyecto.DEUDA,
                    VAL_DEUDA: inversionista_proyecto.VAL_DEUDA,
                    MONTO_INVERTIDO: inversionista_proyecto.MONTO_INVERTIDO,
                    CAPITAL: inversionista_proyecto.CAPITAL,
                    VAL_CAPITAL: inversionista_proyecto.VAL_CAPITAL,
                    FECHA_INVERSION: inversionista_proyecto.FECHA_INVERSION,
                    FECHA_INVERSION_FIN:inversionista_proyecto.FECHA_INVERSION_FIN,
                    TASA_ANUAL: inversionista_proyecto.TASA_ANUAL,
                    TIR_ESTIMADA: inversionista_proyecto.TIR_ESTIMADA,
                    PAGO_INTERESES: inversionista_proyecto.PAGO_INTERESES,
                }
                $('#kt_daterangepicker_3 .form-control').val(this.inversionista_editar.FECHA_INVERSION + ' / ' + this.inversionista_editar.FECHA_INVERSION_FIN);
            } catch (error) {
                console.log(error);
            }
        },
        editar_inversionista_proyecto: async function () {
            try {
                this.inversionista_editar.MONTO_INVERTIDO = this.inversionista_editar.MONTO_INVERTIDO.replace(/,/g, "");
                this.inversionista_editar.TASA_ANUAL = this.inversionista_editar.TASA_ANUAL.replace(/,/g, "");
                this.inversionista_editar.TIR_ESTIMADA = this.inversionista_editar.TIR_ESTIMADA.replace(/,/g, "");
                let { ID, DEUDA, VAL_DEUDA, MONTO_INVERTIDO, CAPITAL, VAL_CAPITAL, FECHA_INVERSION, FECHA_INVERSION_FIN, TASA_ANUAL, TIR_ESTIMADA, PAGO_INTERESES} = this.inversionista_editar;
                let put_data = {ID, DEUDA, VAL_DEUDA, MONTO_INVERTIDO, CAPITAL, VAL_CAPITAL, FECHA_INVERSION, FECHA_INVERSION_FIN, TASA_ANUAL, TIR_ESTIMADA, PAGO_INTERESES};
                let response = await axios.put(`${GLOBAL_APISERVER}/private/crowfounding/inv_in_project/`, put_data);                
                if(response.data.response === 'success') {                    
                    await Swal.fire('!Excelente¡','Datos Actualizados','success');
                    location.reload();
                }else {
                    toastr.error('Algo salio mal, intentalo más tarde');
                }
            } catch (error) {
                console.log(error);
            }
        },
        eliminar_inversionista_proyecto: async function (id) {
            try {
                let params = { id }
                let response = await axios.delete(`${GLOBAL_APISERVER}/private/crowfounding/inv_in_project/`, { params });
                if(response.data.response === 'success') {
                    await Swal.fire('!Excelente¡','Dato eliminado','success');
                    location.reload();
                }else {
                    toastr.error('Algo salio mal, intentalo más tarde');
                }
            } catch (error) {
                console.log(error);
            }
        },
        eliminar_pago: async function (id) {
            try {
                let params = { id }
                let response = await axios.delete(`${GLOBAL_APISERVER}/private/crowfounding/proyecto/inversionista/pago/`, { params });
                if(response.data.response === 'success') {
                    await Swal.fire('!Excelente¡','Pago eliminado','success');
                    location.reload();
                }else {
                    toastr.error('Algo salio mal, intentalo más tarde');
                }
            } catch (error) {
                console.log(error);
            }
        }
    },
});