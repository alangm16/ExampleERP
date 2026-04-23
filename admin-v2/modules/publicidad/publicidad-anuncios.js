axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
        anuncio: {}
    },
    mounted:function() {
        let th = this;
        $("#datatable-anuncios").on("click", ".abrir-imagen", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.obtener_anuncio(id);
        });

        $("#datatable-anuncios").on("click", ".borrar-anuncio", function() {
            let self_input = $(this);
            let cliente = $(this)[0];
            let id = $(cliente).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El anuncio ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_anuncio(id);
                }
            });
        });
       
        this.obtener_anuncios();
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
    },
    methods: {
        obtener_anuncios: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/publicidad/anuncios/')
                .then(response => {
                   
                    let anuncios = response.data.response === "success" ? response.data.data : [];
                    let th= this;
                     for (var i = 0; i< anuncios.length; i++) {
                    //     ventas[i].HORA=ventas[i].FECHA_CREACION.substr(11,18);
                    if(anuncios[i].FECHA_LIMITE != null) {
                    anuncios[i].FECHA_LIMITE = anuncios[i].FECHA_LIMITE.substr(0,10).split('-').reverse().join('/'); 
                    
                    }
                    }
                    this.table = $('#datatable-anuncios').DataTable({
                        responsive: true,
                        data: anuncios,
                        columnDefs: [
                            { responsivePriority: 10001, targets: 2 },
                            { responsivePriority: 10002, targets: 3 },
                            { responsivePriority: 10003, targets: 4 },
                        ],
                        columns: [
                            {data: 'NOMBRE'}, 
                            {data: 'TIPO',   className:"dt-left"},
                            {data: 'ACTIVO',className: "dt-center"},
                            {data: 'TIPO_LIMITE', className: "dt-left"},
                            {data: 'FECHA_LIMITE'},
                            {data: 'PROPIETARIO'},
                            {data: 'CANTIDAD_LIMITE'},
                            {data: 'CONTADOR_VISTAS'},
                            {data: 'CONTADOR_CLICKS'},
                            {data: 'ID', className:"dt-center" ,render: function(data, type, full, meta) { 
                                return `<br>
                                <a href="./?view=publicidad-crear-anuncio&menu=publicidad-crear-anuncio&id=${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Editar anuncio">
                                    <i class="flaticon2-pen text-primary"></i>
                                </a>
                                <br>
                            `;
                            }},
                            {data: 'ID', className:"dt-center" ,render: function(data, type, full, meta) { 
                                return `<br>
                                <a class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3 abrir-imagen" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Imagen">
                                    <i class="fa far fa-image text-primary"></i>
                                </a>
                                <br>
                            `;
                            }},
                            {data: 'ID', className:"dt-center" ,render: function(data, type, full, meta) { 
                                return `<br>
                                <a class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3 borrar-anuncio" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Borrar">
                                    <i class="fa far fa-trash text-primary"></i>
                                </a>
                                <br>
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
                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron productos",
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
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-anuncios').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },    
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_productos();
        },
        modal_imagen: function(){ 
             $("#modal-imagen").modal("show");
        },
         
        obtener_anuncio: function(id){

            axios
            .get(GLOBAL_APISERVER + '/private/publicidad/anuncio/?id='+id)
            .then(response => {
                if(response.data.response === "success"){
                this.anuncio = response.data.data;
                this.anuncio.IMAGEN_M=GLOBAL_PUBLIC_REPO+"/"+this.anuncio.IMAGEN;
                this.modal_imagen();
               
            }
            })
            .catch(function (error) {
                console.log(error);
                
            })
        },
        eliminar_anuncio: function(id) {
            let th = this;
            axios.delete(GLOBAL_APISERVER + '/private/publicidad/anuncio/?anuncio=' + id
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Anuncio eliminado",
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
        }
        
    },
  
});