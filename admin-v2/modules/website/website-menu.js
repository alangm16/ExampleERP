axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        menu: [],
        table:"",
        imagen:null,
        menu_a_editar:{},
        opcion_guardado:"",
        button_quitar_imagen: false,
        categorias: [],
    },
    mounted: async function() {
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false });
        let foto_icono = new KTImageInput('imagen');
        foto_icono.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`); 
            this.button_quitar_imagen=false;
        });
        let th=this;
        $(".txt-moneda").inputmask({ alias : "currency", prefix: '', rightAlign: false });
        
        $("#datatable-menu").on("click", ".editar-menu", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_menu("editar",id);
        });

        $("#datatable-menu").on("click", ".subir-menu", function() {
            let menu = $(this)[0];
            let id = $(menu).attr("key");
            th.actualizar_orden_menu("subir",id);
        });

        $("#datatable-menu").on("click", ".bajar-menu", function() {
            let menu = $(this)[0];
            let id = $(menu).attr("key");
            th.actualizar_orden_menu("bajar",id);
        });

        $('#export_print').on('click', function(e) {
            e.preventDefault();
            th.table.button(0).trigger();
        });

        $('#export_copy').on('click', function(e) {
            e.preventDefault();
            th.table.button(1).trigger();
        });

        $('#export_excel').on('click', function(e) {
            e.preventDefault();
            th.table.button(2).trigger();
        });

        $('#export_csv').on('click', function(e) {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', function(e) {
            e.preventDefault();
            th.table.button(4).trigger();
        });
        
        await this.busca_menu();
        await this.crear_tabla();

        $('[data-toggle="tooltip"]').tooltip();
        $('#datatable-menu').on( 'draw.dt', function () {
            $('#datatable-menu [data-toggle="tooltip"]').tooltip();
        });
        // boton_editar_producto
    },
    methods: {
        obtener_menu:function(_id){
            let th=this;
            axios.get(GLOBAL_APISERVER + '/private/website/single_menu/?id='+_id)
            .then(response => {
               // console.log(response);
                let { ID, NOMBRE, IMAGEN, DESCRIPCION, PRECIO, STATUS, CATEGORIA } = response.data.data;
                this.menu_a_editar = { ID, NOMBRE, IMAGEN, DESCRIPCION, PRECIO, CATEGORIA };
                this.menu_a_editar.STATUS = STATUS === 1 ? true : false;
                this.imagen = IMAGEN;
                if(this.imagen !== null) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }else {
                    $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                    $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                       .css("background-position", `center`); 
                }
                
            })
            .catch(function(error){
                console.log(error);
            })
        },
        busca_menu: async function() {
            await axios
                .get(GLOBAL_APISERVER + '/private/website/menu/')
                .then(response => { 
                    let menu = response.data;
                    this.menu = menu;
                })
                .catch(function (error) {
                    console.log(error);
                })
            this.categorias = (await axios.get(GLOBAL_APISERVER + '/private/website/menu/categorias/')).data
        },
        crear_tabla: function () {
            let productos = this.menu.length;
            this.table = $('#datatable-menu').DataTable({
                responsive: true,
                data: this.menu,
                columns: [
                    {data: 'ORDEN'},
                    {data: 'IMAGEN', render : function(data) {
                        if(data == null || data == "") {
                            return '<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                        }
                        else{
                            return `<div class="symbol symbol-60 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen"></div>`;
                        }
                    }},
                    {data: 'NOMBRE'},
                    {data: 'DESCRIPCION'},
                    {data: 'PRECIO'},
                    {data: 'STATUS'},
                    {data: 'ID', width:'15%'},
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
                    infoEmpty:      "No se encontraron ventas",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No hay datos disponibles",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                columnDefs: [
                    {
                        targets: 5,
                        orderable: true,
                        render: function(data, type, row, meta) { 
                            let inv = data == 1 ? 'activo' : 'inactivo';
                            let status = {
                                'activo': {title: 'activo', class: 'label-light-success'},
                                'inactivo': {title: 'inactivo', class: 'label-light-warning'}
                            };
                            return `<span class="label label-lg font-weight-bold ${status[inv].class} label-inline"> ${status[inv].title} </span>`;
                        },
                    },
                    {
                        targets: 6,
                        orderable: false,
                        render: function(data, type, full, meta) { 
                            return  `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-menu" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar menu">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    ${ meta.row >= 1 ?
                                        `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 subir-menu" key="${meta.row}" data-toggle="tooltip" data-placement="top" data-original-title="Subir menu">
                                            <i class="fas fa-arrow-up"></i>
                                        </a>`
                                        : ''
                                    }
                                    ${ meta.row < productos - 1 ?
                                        `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon bajar-menu" key="${meta.row}" data-toggle="tooltip" data-placement="top" data-original-title="Bajar menu">
                                            <i class="fas fa-arrow-down"></i>
                                        </a>`
                                        : ''
                                    }`;
                        },
                    }
                ],
            });
        },
        actualiza_tabla: async function() {
            await this.table.clear();
            await this.busca_menu();
            await this.table.rows.add(this.menu);
            await this.table.draw();
        },
        subir_imagen:function() {
            //console.log("subir imagen");
            let formData = new FormData();
            let th = this;
            if(document.querySelector('[name="imagen"]').files.length === 0) {
                
                console.log("no files");
                return;
            }
            let imagen_menu = document.querySelector('[name="imagen"]').files;
            if (imagen_menu.length > 0) {
                formData.append('myFile', imagen_menu[0]);
            }

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                if(response.data.response === "ok") {
                    th.menu_a_editar.IMAGEN = response.data.filename;
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },
        insertar_menu: async function() {
            let th = this;
           
            if(this.button_quitar_imagen === true) {
                this.imagen = null;
            }else{
                await this.subir_imagen();
            }
            let data = th.menu_a_editar;
            data.STATUS = data.STATUS ? 1 : 0;
            axios.post(GLOBAL_APISERVER + '/private/website/menu/', data)
            .then(function(response){
                console.log(response);
                if(response.data.response == "success") {
                    th.actualiza_tabla();
                    $('#modal-nuevo-menu').modal('hide')
                    swal.fire({
                        title: '¡Excelente!',
                        text: 'Se ha agregado el menu',
                        type: 'success',
                    });
                }
            })
            .catch(function(error){
                console.log(error);
            })
        },
        editar_menu: async function() {
            let th = this;
            if(this.button_quitar_imagen === true) {
                this.imagen = null;
            ;
            }else{
                await this.subir_imagen();
            }
            let data = th.menu_a_editar;
            data.STATUS = data.STATUS ? 1 : 0;
            axios.put(GLOBAL_APISERVER + '/private/website/menu/', data)
            .then(function(response){
               // console.log(response);
                if(response.data.response == "success") {
                    th.actualiza_tabla();
                    $('#modal-nuevo-menu').modal('hide');
                    swal.fire({
                        title: "¡Excelente!",
                        text: "Se ha editado el menu",
                        icon: "success",
                    });
                }
            })
            .catch(function(error){
                console.log(error);
            })
        },
        actualizar_orden_menu: async function(_op, index) {
            try {
                let patch_data = {
                    orden: _op,
                    id: this.menu[index].ID
                };
                let response = await axios.patch(GLOBAL_APISERVER + '/private/website/menu/orden/', patch_data);
                if(response.data.response == "success") {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Se ha editado el menu",
                        icon: "success",
                    });
                    this.actualiza_tabla();
                }
            } catch (error) {
                console.log(error);
            }
        },
          guardar_menu: function(){
            if (this.opcion_guardado == "insertar") {
                this.insertar_menu();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_menu();
            }
        },
        show_modal_nuevo_menu:function(_op, _id){
            this.button_quitar_imagen=true;
            if (_op == "insertar") {
                
               this.menu_a_editar = {}
                $("#modal-nuevo-menu-label").html("Agregar a menú");
                $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                   .css("background-position", `center`); 
            }
            else if (_op == "editar") {
                $("#modal-nuevo-menu-label").html("Editar menú");
                this.obtener_menu(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-menu").modal("show");
        },
    },
});