axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
        id_saldo: '',
        lista_webinars: [],
        lista_webinars_gen: [],
        sel_webinar_gen: null,
        sel_curso: null,
        cursos: '',
        data_webinar: [],
        usuarios: [],
        sel_usuario: null,
        fechas: [],
        fecha:null,
        webinar: null,
        curso: [],

    },
    mounted: function() {
        let th = this;
        this.obtenerWebinarsGen();
        this.obtenerUsuarios();
        if(this.sel_webinar_gen)
            this.obtenerWebinars();
        this.obtenerSaldos();
        this.obtener_webinar();
        this.obtener_webinars();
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
        
        $('#datatable-saldos').on('draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        $('#datatable-saldos').on("click", ".mostar-modal", function () {
            let hola = 'hola';
            th.show_modal_saldo_info(this.value);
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
            .get(GLOBAL_APISERVER + '/private/webinars/deuda/')
            .then(response => {
                let saldos = response.data.response === "success" ? response.data.data : [];
               /*  console.log("saldos", response); */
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
                        }},
                        /* En caso de que se requiera convertir el nombre del usuario en un permalink */
                        /* {data: 'USUARIO',
                        render: function (value, type, full) {
                            // Si tiene mas de 25 char, devolver los 25 primeros + '...'
                            if (value.length > 25) return `<a href="./?view=cobranza_ffl-saldo&menu=cobranza_ffl-saldos&id=${full.ID}">${value.substr(0,25)}...</a>`;
                            return `<a href="./?view=cobranza_ffl-saldo&menu=cobranza_ffl-saldos&id=${full.ID}">${value}</a>`;
                        }}, */
                        {data: 'USUARIO',
                        render: function (value) {
                            // Si tiene mas de 25 char, devolver los 25 primeros + '...'
                            if (value.length > 25) return value.substr(0, 25) + '...';
                            return value;
                        }},
                        {
                            data: 'EMAIL',
                            render: function (value) {
                                // Si tiene mas de 25 char, devolver los 25 primeros + '...'
                                if (value.length > 30) return value.substr(0, 30) + '...';
                                return value;
                            }
                        },
                        {
                            data: 'NOMBRE_CURSO',
                            render: function (value) {
                                // Si tiene mas de 30 char, devolver los 30 primeros + '...'
                                if (value.length > 30) return value.substr(0, 30) + '...';
                                return value;
                            }
                        },
                        {data: 'MONTO_ADEUDADO_REAL', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                        {
                            data: 'MONTO_ADEUDADO_REAL',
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
                        {data: 'PLAZOS_REALES'},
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
                    /* <a href="./?view=cobranza_ffl-saldo&menu=cobranza_ffl-saldos&id=${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Ver Detalles">
                        <i class="flaticon2-magnifier-tool text-primary"></i>
                    </a> */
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
            let th =this;
            th.table.destroy();
            await th.obtenerSaldos();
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
        
        show_modal_agregar_saldo: function(folio,tienda) {
            $("#modal-ver-visitas").modal("show");
            this.showModule = false,
            this.id_balance = id_saldo
            //console.log('Modo: ', this.mode);
        },
        hide_moda_saldo: function(){
            $("#modal-ver-visitas").modal("hide");
            //console.log('Cerrar');
            /* this.id='';
            this.id_balance='';
            this.ammount='';
            this.id_Pago='';
            this.Pago='';
            this.Fecha_Pago='';
            this.account='';
            this.paymentPlace=''; */
          },
        guardarSaldo: async function (){

        },
        obtenerWebinarsGen: function() {
            axios.get(`${GLOBAL_APISERVER}/private/webinars/cursos/`)
            .then(response => {
                //console.log("webinars", response);
                this.lista_webinars_gen = response.data.data;
                this.data_webinar = response.data.data;
                console.log(this.data_webinar);

            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtenerWebinars: function() {
            axios.get(`${GLOBAL_APISERVER}/private/webinars/fecha/all/?id=44`)
            .then(response => {
                let fechas = response.data.data.map(elem => {
                    return{
                        ID: elem.ID,
                        NOMBRE: `${elem.FECHA_INICIO} a ${elem.FECHA_FINAL}`
                    };
                })
                this.lista_webinars = fechas;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtenerUsuarios: function() {
            axios
            .get(`${GLOBAL_APISERVER}/private/webinars/usuarios/all/`)
            .then(response => {
                console.log("usuarios", response);
                let usuarios = response.data.data.map(elem => {
                    let nombre = elem.NOMBRE + " " + elem.APELLIDO;
                    return{
                        ID: elem.ID,
                        USUARIO: `${nombre.trim()} (${elem.EMAIL})`
                    };
                    
                });
                this.usuarios = usuarios;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_fechas: function() {
            //console.log(this.webinar);
            //console.log(this.curso);
            axios.get(GLOBAL_APISERVER + '/private/webinars/curso/?id='+this.webinar)
            .then(response => {
                if (response.data.response == "success") {
                    this.modalidad_asistencia = response.data.data.MODALIDAD_ASISTENCIA;
                    this.modalidad_seleccionada = 'zoom';
                }
            })
            .catch(function (error) {
                console.log(error);
            });

            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/fecha/?id='+this.webinar
                )
            .then(response => {
                if (response.data.response == "success") {
                    this.fechas = response.data.data;

                    for (var i = 0; i< this.fechas.length; i++) {
                        this.fechas[i].FECHA_INICIO = this.fechas[i].FECHA_INICIO.substr(0,10).split('-').reverse().join('/');
                    
                    }
                    if(this.fechas.length === 1) {
                        this.fecha =  this.fechas[0].ID;
                        this.obtener_precio();
                    }
                    let plazo = this.encontrar_plazo_curso(this.curso, this.webinar);
                    //console.log(plazo);
                    this.id_categoria = plazo.ID_CATEGORIA;
                    if(plazo.PLAZOS == "1" || plazo.PLAZOS == "0"){//agregue el or para evitar borrar codigo que podria ser reutilizado
                        this.val_plazos = true;
                    }else{
                        this.val_plazos = false;
                    }
                }else{
                    this.fechas = [];
                    this.fecha = null;
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_webinars: function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/cursos/'
                )
            .then(response => {
              
                
                this.curso = response.data.data;
                
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_webinar: function(){
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/nombre/?id='+this.id_curso
                )
            .then(response => {
              console.log(response);

                this.webinar=response.data.data.ID_WEBINAR;
                this.obtener_fechas();
                this.fecha=response.data.data.ID;
                this.obtener_precio();
                    
            })
            .catch(function (error) {
                console.log(error);
            });
        },
          
    },
});