axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {        
        table: "",
        opcion_guardado: "", 
        cliente_a_editar: {}
    },
    mounted: async function() {
        
        $("#clevercloud-loanding").hide();

        $('#export_excel').on('click', (e) => {
            e.preventDefault();
            this.table.button(2).trigger();
        });

        $('#export_pdf').on('click', (e) => {
            e.preventDefault();
            this.table.button(4).trigger();
        });
        
        $('[data-toggle="tooltip"]').tooltip();
        
        $('#datatable-clientes').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        $(".txt-porcentaje").inputmask({ alias : "numeric", min: 0, max: 1, rightAlign: false });

        await this.obtener_clientes();
        await this.crear_tabla();
    },
    methods: {
        obtener_clientes: async function() {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/clientes/');
                let { data: clientes = [] }  = response.data;
                this.clientes = clientes;
            } catch (error) {
                console.log(error);
            }
        },
        crear_tabla: function () {
            this.table = $('#datatable-clientes').DataTable({
                responsive: true,
                data: this.clientes,
                columnDefs: [
                    { responsivePriority: 1, targets: 0 },
                    { responsivePriority: 2, targets: 3 },
                    { responsivePriority: 3, targets: 1 },
                    { responsivePriority: 4, targets: 2 }
                ],
                columns: [
                    {data: 'NOMBRE'},
                    {data: 'TELEFONO'},
                    {data: 'DIRECCION'},
                    {data: 'ID', width: '10%', render: function(data, type, row, meta) { 
                        return `
                        <a onClick="app.show_modal_nuevo_cliente('editar', ${data})" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Editar cliente">
                                    <i class="fas fa-edit"></i>
                        </a>
                        <a onClick="app.eliminar_cliente(${data})" class="btn btn-link-danger btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar doctor">
                            <i class="fas fa-trash"></i>
                        </a>
                        `;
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
                language: {
                    processing:     "Procesando...",
                    search:         "Buscar",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron registros",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No hay datos disponibles",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                }
            });
        },
        show_modal_nuevo_cliente: function(_op, _id){
            if (_op == "insertar") {
                this.cliente_a_editar = {};
                $("#modal-nuevo-cliente-label").html("Agregar cliente");
                $("#btn-modal-nuevo-cliente").text("Agregar");
            }
            else if (_op == "editar") {
                $("#modal-nuevo-cliente-label").html("Editar cliente");
                this.obtener_cliente(_id);
                $("#btn-modal-nuevo-cliente").text("Actualizar");
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-cliente").modal("show");
        },
        obtener_cliente: async function(_id) {
            try {
                let response = await axios.get( GLOBAL_APISERVER + '/private/huaraches/cliente/?cliente='+_id )
                if (response.data.response === "success") {
                    let { ID, NOMBRE, TELEFONO, DIRECCION } = response.data.data;
                    this.cliente_a_editar = { ID, NOMBRE, TELEFONO, DIRECCION };
                }
            } catch (error) {
                console.log(error);
            }
        },
        guardar_cliente: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_cliente();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_cliente();
            }
        },
        insertar_cliente: async function(opcion) {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'warning', // a bootstrap color
                    size: 'lg' //available custom sizes: sm|lg
                });
                let post_data = {
                    NOMBRE: this.cliente_a_editar.NOMBRE,
                    TELEFONO: this.cliente_a_editar.TELEFONO,
                    DIRECCION: this.cliente_a_editar.DIRECCION
                }
                let response = await axios.post(GLOBAL_APISERVER + '/private/huaraches/cliente/', post_data);
                if (response.data.response == "success") {
                    $("#modal-nuevo-cliente").modal("hide");
                    Swal.fire("¡Excelente!", "Datos de cliente guardados", "success");
                    this.actualizar_tabla();
                }
                else{
                    toastr.error(response.data.message);
                }
                KTApp.unblockPage();
            } catch (error) {
                KTApp.unblockPage();
                console.log(error);
            }
        },
        editar_cliente: async function() {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'warning', // a bootstrap color
                    size: 'lg' //available custom sizes: sm|lg
                });
                let post_data = {
                    ID: this.cliente_a_editar.ID,
                    NOMBRE: this.cliente_a_editar.NOMBRE,
                    TELEFONO: this.cliente_a_editar.TELEFONO,
                    DIRECCION: this.cliente_a_editar.DIRECCION
                }
                let response = await axios.put(GLOBAL_APISERVER + '/private/huaraches/cliente/', post_data);
                if(response.data.response === "success"){
                    $("#modal-nuevo-cliente").modal("hide");
                    Swal.fire("¡Excelente!", "Datos de cliente actualizados", "success");
                    this.actualizar_tabla();
                }
                else {
                    toastr.error(response.data.message);
                }
                KTApp.unblockPage();
            } catch (error) {
                KTApp.unblockPage();
                console.log(error);   
            }
        },
        eliminar_cliente: async function(id) {
            try {
                let result = await Swal.fire({
                    title: '¿Está seguro de eliminar este cliente?',
                    text: "Ya no podrás ver los datos de este cliente",
                    icon: 'warning',
                    showCancelButton: true,
                    cancelButtonText: "Cancelar",
                    cancelButtonColor: "#C82333",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar'
                  });
                if (result.isConfirmed) {
                    let response = await axios.delete(GLOBAL_APISERVER + '/private/huaraches/cliente/?cliente=' + id);
                    if(response.data.response === "success"){
                        Swal.fire("¡Excelente!", "Cliente eliminado", "success");
                        this.actualizar_tabla();
                    }
                    else {
                        toastr.error(response.data.message);
                    }    
                } 
            } catch (error) {
                console.log(error);
            }
        },
        actualizar_tabla: async function() {
            await this.table.clear();
            await this.obtener_clientes();
            this.table.rows.add(this.clientes);
            this.table.draw();
        },
    },
});