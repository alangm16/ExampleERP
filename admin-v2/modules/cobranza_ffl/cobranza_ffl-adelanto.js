axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
    },
    mounted: function() {
        this.obtenerSaldos();
        $('#export_print').on('click', e => {
            e.preventDefault();
            this.table.button(0).trigger();
        });

        $('#export_copy').on('click', e => {
            e.preventDefault();
            this.table.button(1).trigger();
        });

        $('#export_excel').on('click', e => {
            e.preventDefault();
            this.table.button(2).trigger();
        });

        $('#export_csv').on('click', e => {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table.button(4).trigger();
        });
        
        $('#datatable-saldos').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        $("#datatable-saldos").on("click", ".arch-sald", function(){
            Swal.fire({
                title: '¿Deseas archivar este saldo?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, archivar'
              }).then((result) => {
                if (result.isConfirmed) {
                    th.archivar_saldo(this.value);
                }
              })
        });
    },
    methods: {
        obtenerSaldos: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
            .get(GLOBAL_APISERVER + '/private/webinars/adelanto/')
            .then(response => {
                let saldos = response.data.response === "success" ? response.data.data : [];
                console.log("saldos", response);
                this.table = $('#datatable-saldos').DataTable({
                    responsive: true,
                    data: saldos,

                    buttons: [
                        'print',
                        'copyHtml5',
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5',
                    ],
                    columns: [
                        {data: 'ID', 
                        render: function (data, value) {
                            return `<a href="./?view=cobranza_ffl-saldo&menu=cobranza_ffl-saldos&id=${data}">${data}</a>`;
                        }
                        },
                        {data: 'USUARIO',
                        render: function (value) {
                            // Si tiene mas de 25 char, devolver los 25 primeros + '...'
                            if (value.length > 25) return value.substr(0, 25) + '...';
                            return value;
                        }
                        },
                        {data: 'EMAIL',
                        render: function (value) {
                            // Si tiene mas de 25 char, devolver los 25 primeros + '...'
                            if (value.length > 30) return value.substr(0, 30) + '...';
                            return value;
                        }
                        },
                        {data: 'NOMBRE_CURSO',
                        render: function (value) {
                            // Si tiene mas de 25 char, devolver los 25 primeros + '...'
                            if (value.length > 30) return value.substr(0, 30) + '...';
                            return value;
                        }
                        },
                        {data: 'SALDO_TOTAL', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                        {
                            data: 'SALDO_TOTAL',
                            render: function(data, type, full, meta){
                                let tag_color = "label-light-primary";
                                let tag_text = "Saldado";
                                if(data != 0) {
                                    if(data > 0){
                                        tag_color = "label-light-success";
                                        tag_text = "Adelanto";
                                    }
                                    else{
                                        tag_color = "label-light-danger";
                                        tag_text = "Deuda";
                                    }
                                }
                                return `<span class="label label-lg ${tag_color} label-inline">${tag_text}</span>`;
                            }
                        },
                        {data: 'PLAZOS'},
                        {
                            data: 'TIPO_DESCUENTO', 
                            render: function(data, type, full, meta){
                                let val = data;
                                if(!val) val = "N/A";
                                return val; 
                            }
                        },
                        {
                            data: 'CANTIDAD_DESCUENTO', 
                            render: function(data, type, full, meta){
                                let val = data;
                                if(!val) val = "N/A";
                                return val; 
                            }
                        },
                        {
                            data: 'FECHA_CREACION', 
                            render: function(data, type, full, meta){
                                return moment(data).format("DD/MM/YYYY HH:mm:ss")
                            }
                        },
                        {
                            data: 'ID', 
                            render: function(data, type, full, meta){
                                return /* html */`
                                    <button value="${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3 arch-sald" data-toggle="tooltip" data-placement="top" data-original-title="Archivar">
                                        <i class="fas fa-archive"></i>
                                    </button>
                                    `;
                            }
                        }
                    ],
                    order: [],
                    
                    language: {
                        processing:     "Procesando...",
                        search:         "Buscar",
                        lengthMenu:     "Mostrar _MENU_ registros",
                        info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                        infoEmpty:      "No se encontraron subscriptores",
                        infoFiltered:   "(Se encontraron _TOTAL_ registros)",
                        infoPostFix:    "",
                        loadingRecords: "Cargando registros",
                        zeroRecords:    "No se encontraron registros",
                        emptyTable:     "No se encontraron registros",
                        aria: {
                            sortAscending:  ":orden ascendente",
                            sortDescending: ":orden descendente"
                        }
                    },
                });                    
                KTApp.unblockPage();
            })
            .catch(function (error) {
                console.log(error);
                KTApp.unblockPage();
            })
        },    
        actualizar_tabla: async function() {
            this.table.destroy();
            await this.obtener_subscriptores();
        },
        cambiar_tab_paginacion: function () {
            $("#datatable-saldos_previous").trigger( "click" );
        },
        archivar_saldo: function(id){
            setTimeout(this.actualizar_tabla,3000);
            let th= this
            let put_data = {
                ID: id,
                ARCHIVADO: 1,            
            }
            console.log(put_data);
            axios.put(GLOBAL_APISERVER + '/private/webinars/archivar-saldo/', put_data
                ).then(function(response) {
                    console.log(response)
                    if(response.data.response === "success"){
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                              toast.addEventListener('mouseenter', Swal.stopTimer)
                              toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                          })
                          
                          Toast.fire({
                            icon: 'success',
                            title: 'El saldo ha sido archivado!'
                          })
                    }
                    else if (response.data.response === 'warning') {
                        let {message, errors} = response.data;
                        toastr.warning(`${message}`);
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        actualizar_tabla: async function() {
            let th =this;
            th.table.destroy();
            await th.obtenerSaldos();
        },
        cambiar_tab_paginacion: function () {
            $("#datatable-saldos_previous").trigger( "click" );
        },
    },
});