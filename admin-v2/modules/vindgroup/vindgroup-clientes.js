axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        clientes: [],
        table: "",
        errors_inputs: [],
        cliente_email:"",
    },
    mounted: function () {
        let th = this;
        this.carga_clientes();
        $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-clientes').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
        });
        $("#kt_subheader").on("click", ".agregar-cliente", function() {
            return location.href = "./?view=vindgroup-editar-cliente&menu=vindgroup-clientes";
        }); 
        $("#datatable-clientes").on("click", ".editar-cliente", function() {
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            return location.href = `./?view=vindgroup-editar-cliente&menu=vindgroup-clientes&id=${id}`;
        });
        $("#datatable-clientes").on("click", ".eliminar-cliente", function() {
            let self_input = $(this);
            let cliente = $(this)[0];
            let id = $(cliente).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El cliente ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_cliente(id);
                }
            });
        });

        $("#datatable-clientes").on("click", ".reestablecer-pass", function() {
            let id = $(this).attr("key");
            var email = th.clientes.find(function(elem){
                if(elem.ID== id) return elem.EMAIL_CONTACTO;
            });
            th.cliente_email = email;
            th.establecerContraseña(email.EMAIL_CONTACTO);
            console.log(th.cliente_email.EMAIL_CONTACTO);
        });

    },
    methods: {
        carga_clientes: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/clientes/')
                .then(response => {
                    let clientes = response.data.data;
                    th.clientes = clientes;


                    this.table = $('#datatable-clientes').DataTable({
                        responsive: true,
                        data: clientes,
                        columns: [{
                                data: 'ID'
                            },
                            {
                                data: 'NOMBRE_CONTACTO'
                            },
                            {
                                data: 'TELEFONO_CONTACTO'
                            },
                            {
                                data: 'EMAIL_CONTACTO'
                            },
                            {
                                data: 'NOMBRE_EMPRESA'
                            },
                            {
                                data: 'RAZON_SOCIAL'
                            },
                            {
                                data: 'DIRECCION_EMPRESA'
                            },
                            {
                                data: 'ID'
                            }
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
                            infoEmpty: "No se encontraron clientes",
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
                                return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-cliente" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar cliente">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 reestablecer-pass" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Reestablecer contraseña">
                                            <i class="far fa-envelope"></i>
                                        </a>                                        
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-cliente" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar cliente">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                            `;
                                // return `
                                // <form method='POST' action="./?view=golfhub-gestor-clientes&menu=golfhub-gestor-clientes">
                                //     <input name="id_curso" value="${data}" hidden>
                                //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                                //        <i class="la la-edit" ></i>
                                //     </button>
                                // </form>
                                // `;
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

                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        actualiza_tabla: function () {
            this.table.destroy();
            this.carga_clientes();
        },
        eliminar_cliente: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/cliente/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Cliente eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                //th.opciones(opcion);
                            }
                        })
                    }
                    else if (response.data.response === 'warning') {
                        let {message, errors} = response.data;
                        
                        th.errors_inputs = errors;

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
        async establecerContraseña(_email) {
            const url = `${GLOBAL_APISERVER}/public/usuarios/get/usuario/?email=${_email}`;
            const resResetPassword = await axios.get(url);
            if(resResetPassword.data.response === 'success') {
                const data = resResetPassword.data.data;
                const sendMailPassword = await this.sendEmailPassword(data);
                if(sendMailPassword.data.response === 'success') {
                    swal.fire({
                        title: '¡Correcto!',
                        text: 'Se ha enviado un correo para recuperar contraseña',
                        type: 'success',
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    });
                } else {
                    swal.fire({
                        title: '¡Error!',
                        text: 'No se pudo enviar el correo',
                        type: 'error',
                        icon: 'warning',
                        confirmButtonText: 'Aceptar'
                    });
                }
                
            }
        },
       
        async sendEmailPassword(data) {
            let url = `${GLOBAL_APISERVER}/public/usuarios/recuperapass/usuarios/publicos/?email=${this.cliente_email.EMAIL_CONTACTO}`
            url += `&link=${data.LINK_TOKEN}&titulo=${data.TITULO}&template=${data.ID_TEMPLATE_MAILJET}&einstancia=${data.EMAIL_INSTANCIA}&tipo=recupera`;

            const resSendEmail = await axios.get(url);
            return resSendEmail;
        }

    }
});