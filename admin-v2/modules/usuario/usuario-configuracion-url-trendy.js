axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

function handleSelectedImpresa(item) {
    app.impresa_selected.push(item);
}

function handleSelectedEntregada(item) {
    app.entregada_selected.push(item);
}

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        cantidad: 1,
        qrcode: {},
        claveModal: "",
        impresa_selected: [],
        entregada_selected: [],
        lista_filtrado: ["Asignadas a un Usuario", "No Asignadas a un Usuario"],
        selectedFiltro: null,
        empresas: [],
        selectedEmpresaFiltrado: null,
        selectedEmpresaGenerarURLs: null,
        selectedEmpresaConectar: null,
        clave:'',
        usuarios: [],
        selectedUsuario:null,
    },
    
    mounted: async function() {
        let th = this;
        
        this.obtenerURLs();

        $('#export_print').on('click', e => {
            e.preventDefault();
            this.table.button(0).trigger();
        });

        $('#export_copy').on('click', e => {
            e.preventDefault();
            this.table.button(1).trigger();
        });

        

        $('#export_csv').on('click', e => {
            e.preventDefault();
            this.table.button(3).trigger();
        });

        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table.button(4).trigger();
        });

        this.qrcode.init = new QRCode(document.getElementById("qr-buzz-url"), {
            width: 120,
            height: 120
        });

        $("#datatable-buzz-urls").on("click", ".mostrar-qr", async function() {
            let url = "hola.buzz/r/"+$(this).attr("key");

            app.claveModal = url;
            $("#modal-qr").modal("show");
            app.qrcode.init.makeCode(`https://${url}`);
            app.qrcode.link = url;
            
        });

        $('#datatable-buzz-urls').on('draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        $('#datatable-buzz-urls').on('click', '.copiar-portapapeles', function() {
            var clave = $(this).attr("key");
            navigator.clipboard.writeText(clave).then(function() {
                toastr.success( 'Clave copiada: ' + clave, 'CORRECTO');
            }).catch(function(err) {
                console.error('Error al copiar al portapapeles: ', err);
            });
        });

        $(document).on("click", ".conectarURL", function(){
            $("#modal-conectar-URL").modal("show");
            let codigo = $(this).attr("key");
            app.clave = codigo;
        });
        const self = this;
        $(document).on("click", ".desconectarEmpresa", function(){
            let codigo = $(this).attr("key");
            app.clave = codigo;
            self.desconectarEmpresa();
        });
        $(document).on("click", ".desconectarUsuario", function(){
            let codigo = $(this).attr("key");
            app.clave = codigo;
            self.desconectarUsuario();
        });

        await this.getEmpresas();
        await this.getUsuariosDeEmpresa();
        
        $('#empresa-select-filtrado').select2({
            placeholder: 'Elige una empresa',
            allowClear: true
        });
        $('#empresa-select-filtrado').on('change', (e) => {
            this.selectedEmpresaFiltrado = e.target.value;
        });
        $('#empresa-select-generarURLs').select2({
            placeholder: 'Elige una empresa',
            allowClear: true
        });
        $('#empresa-select-generarURLs').on('change', (e) => {
            this.selectedEmpresaGenerarURLs = e.target.value;
        });
        $('#empresa-select-conectar').select2({
            placeholder: 'Elige una empresa',
            allowClear: true
        });
        $('#empresa-select-conectar').on('change', (e) => {
            this.selectedEmpresaConectar = e.target.value;
            this.getUsuariosDeEmpresa();
        });
        
        $('#usuario-select').select2({
            placeholder: 'Elige un usuario',
            allowClear: true
        });
        $('#usuario-select').on('change', (e) => {
            this.selectedUsuario = e.target.value;
        });
        
    },
    watch: {
        cantidad: {
            handler(newValue) {
                if (newValue < 1) this.cantidad = 1;
                if (newValue > 10000) this.cantidad = 10000;
            }
        },
    },
    
    methods: {
        
        async getEmpresas() {
            try {
              const respEmpresa = await axios.get(GLOBAL_APISERVER + '/private/buzzmexico/empresas/');
              let empresas = respEmpresa.data.data;
              this.empresas = empresas;
            } catch (error) {
              console.error("Error empresas:", error);
            }
        },

        async getUsuariosDeEmpresa() {
            let params = {empresa:this.selectedEmpresaConectar};
                const respUsuariosDeEmpresa = await axios.get(GLOBAL_APISERVER + '/private/buzzmexico/usuariosDeUnaEmpresa/', {params});
                console.log(this.selectedEmpresaConectar);
                let usuarios = respUsuariosDeEmpresa.data.data;
                console.log(usuarios);
                this.usuarios = usuarios;
        },
        
        
        obtenerURLs: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let params = {
                filtro: this.selectedFiltro,
                empresa: this.selectedEmpresaFiltrado
            };
            await axios
                .get(GLOBAL_APISERVER + '/private/buzzmexico/urlredireccionFiltradas/',{params})
                .then(response => {
                    console.log(response);
                    let urls = response.data.response === "success" ? response.data.data : [];
                    let _tabla = this.table = $('#datatable-buzz-urls').DataTable({
                        pageLength: 100,
                        dom: 'lrtip',
                        lengthChange: false, // Desactiva el combo para mostrar registros
                        responsive: true,
                        searching: true, // Oculta el cuadro de búsqueda por defecto
                        search: {
                            search: $('#customSearch').val() // Usa el valor del campo de búsqueda externo
                        },
                        data: urls,
                        buttons: [
                            {
                                extend: 'print',
                                exportOptions: {
                                    columns: [0, 1, 3, 4, 6, 7] // Exporta solo las columnas 0 a 4
                                }
                            },
                            {
                                extend: 'copyHtml5',
                                exportOptions: {
                                    columns: [0, 1, 3, 4, 6, 7]
                                }
                            },
                            {
                                extend: 'excelHtml5',
                                exportOptions: {
                                    columns: [0, 1, 3, 4, 6, 7]
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                exportOptions: {
                                    columns: [0, 1, 3, 4, 6, 7]
                                }
                            },
                            {
                                extend: 'pdfHtml5',
                                exportOptions: {
                                    columns: [0, 1, 3, 4, 6, 7]
                                }
                            }
                        ],
                        columns: [
                            { data: 'ID' },
                            { data: 'CLAVE' },
                            { data: 'CLAVE' },
                            { data: 'USUARIO' },
                            { data: 'EMPRESA' },
                            { data: 'CLAVE'},
                            { data: 'IMPRESA',
                                render: function(data,type,row){    
                                return `<span hidden>`+ ((data == 1) ? 'SI' : 'NO') + `</span><div class="CheckboxImpresa d-flex flex-row justify-content-center align-items-center"><label></label><div class="checkbox-inline"><label class="checkbox checkbox-lg"><input type="checkbox" class="CheckedImpresa" `+ ((data == 1) ? 'checked' : '') + ` name="CheckboxImpresa"/><span onclick="handleSelectedImpresa(${row['ID']})"></span></label></div></div>`;                                    
                                },
                            },
                            {data: 'ENTREGADA',
                                render: function(data,type,row){                                    
                                return `<span hidden>`+ ((data == 1) ? 'SI' : 'NO') + `</span><div class="CheckboxEntregada d-flex flex-row justify-content-center align-items-center"><label></label><div class="checkbox-inline"><label class="checkbox checkbox-lg"><input type="checkbox"  class="CheckedEntregada"`+ ((data == 1) ? 'checked' : '') + ` name="CheckboxEntregada"/><span onclick="handleSelectedEntregada(${row['ID']})"></span></label></div></div>`;                                    
                                },
                            },
                            { data: 'CLAVE'},
                        ],
                        order: [],
                        columnDefs: [
                            {
                                targets: 1,
                                orderable: false,
                                render: function (data, _type, _full, _meta) {
                                    return `https://hola.buzz/r/${data}`;
                                },
                            },
                            {
								targets: 2,
								orderable: false,
								render: function(data, _type, _full, _meta) { 
                                    return `
                                    <a class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3 copiar-portapapeles" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Copiar Clave">
                                        <i class="fa fa-clipboard"></i>
                                    </a>`;
								},
                            },
                            {
                                targets: 3,
                                orderable: true,
                                render: function (data, _type, _full, _meta) {
                                    let usuario = data ? data : `<div class="wrap-text"><span class="font-italic text-muted">sin usuario</span> </div>`;
                                    return `<div class="wrap-text"">${usuario}</div>`;
                                },
                            },
                            {
                                targets: 4,
                                orderable: true,
                                render: function (data, _type, _full, _meta) {
                                    let empresa = data ? data : `<div class="wrap-text"><span class="font-italic text-muted">sin usuario</span> </div>`;
                                    return `<div class="wrap-text"">${empresa}</div>`;
                                },
                            },
                            {
								targets: 5,
								orderable: false,
								render: function(data, _type, _full, _meta) { 
                                    return `
                                    <a class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3 mostrar-qr" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver QR">
                                        <i class="fas fa-qrcode"></i>
                                    </a>`;
								},
                            },
                            {
                                targets: 8,
                                orderable: false,
                                render: function (data, _type, _full, _meta) {
                                    return `
                                    <div class="btn-group dropdown">
                                        <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown">
                                            Opciones
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item conectarURL" key="${data}" data-toggle="tooltip" data-placement="top">
                                                Conectar 
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a  class="dropdown-item desconectarUsuario" key="${data}" data-toggle="tooltip" data-placement="top" >
                                                Desconectar Usuario 
                                            </a>
                                            <a  class="dropdown-item desconectarEmpresa" key="${data}" data-toggle="tooltip" data-placement="top" >
                                                Desconectar Empresa
                                            </a>
                                        </div>
                                    </div>`
                                    ;
                                },
                            }
                        ],
                        language: {
                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostrar _MENU_ registros",
                            info: "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty: "No se encontraron subscriptores",
                            infoFiltered: "(Se encontraron _TOTAL_ registros)",
                            infoPostFix: "",
                            loadingRecords: "Cargando registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No se encontraron registros",
                            aria: {
                                sortAscending: ":orden ascendente",
                                sortDescending: ":orden descendente"
                            }
                        },
                    });
                    KTApp.unblockPage();

                    $('#customSearch').on('keyup', function () {
                        console.log(this.value);
                        _tabla.search(this.value).draw();
                    });

                    $('#export_excel').on('click', e => {
                        e.preventDefault();
                        console.log("Botón exportar clickeado");
                        _tabla.button(2).trigger();
                    });
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },

        filtrar: function() {
            this.actualizar_tabla();
        },
        actualizar_tabla: async function() {
            this.table.destroy();
            await this.obtenerURLs();
        },
        cambiar_tab_paginacion: function () {
            $("#datatable-buzz-urls").trigger("click");
        },

        descargarQR: function() {
            let uri = document.querySelector('#qr-buzz-url').querySelector('img').src;
            let link = document.createElement("a");
            link.download = this.claveModal.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replaceAll("/", "-") + '.jpg';
            link.href = uri;
            document.getElementById("qr-buzz-url").appendChild(link);
            link.click();
            document.getElementById("qr-buzz-url").removeChild(link);
            delete link;
        },

        showModalgenerarURLs: function() {
            $("#modal-add-urls").modal("show");
        },

        generarURLs: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .post(GLOBAL_APISERVER + `/private/buzzmexico/urlredireccion_empresarial/?cantidad=${this.cantidad}`,
                {
                    ID_EMPRESA: this.selectedEmpresaGenerarURLs 
                })
                .then( response => {

                    console.log('Solicitud realizada:', response.config);
                    // También puedes imprimir la respuesta del servidor si lo deseas
                    console.log('Respuesta del servidor:', response.data);
                    
                    KTApp.unblockPage();
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: response.data.message,
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            location.reload();
                        });
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                    
                })
                .catch( error => {
                    console.log(error);
                });
        },

        actualizar_impresa_valor: function() {  
            let th = this;
            th.actualizar_impresa();
            th.actualizar_entregada();
        },
        actualizar_impresa: function() {  
            this.impresa_selected.forEach(function(data){      
                axios
                .put(GLOBAL_APISERVER + '/private/buzzmexico/update_estado_url/?id=' + data + "&opcion=IMPRESA")
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Éxito", "Los datos se han actualizado", "success");
                    location.reload();
                })
                .catch(error => {
                console.log(error);     
                });
            });
        },
        actualizar_entregada: function() {
            this.entregada_selected.forEach(function(data){                        
                axios
                .put(GLOBAL_APISERVER + '/private/buzzmexico/update_estado_url/?id=' + data + "&opcion=ENTREGADA")
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Éxito", "Los datos se han actualizado", "success");
                    location.reload();
                })
                .catch(error => {
                console.log(error);     
                });
            });
        },

        saveTrendyCard: async function() {
            const response = await axios.put(GLOBAL_APISERVER + '/private/buzzmexico/conectar_tarjeta/', {
                CLAVE: this.clave,
                ID_USUARIO: this.selectedUsuario,
                ID_EMPRESA: this.selectedEmpresaConectar
            })
        
            const data = response.data
        
            if (data.response === 'error')
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                }).then(() => {window.location.reload()})
            else
                Swal.fire({
                    title: 'Éxito',
                    text: data.message,
                    icon: 'success',
                }).then(() => {window.location.reload()})
        },

        desconectarEmpresa: async function() {
            const response = await axios.put(GLOBAL_APISERVER + `/private/buzzmexico/desconectar_tarjeta_empresa/?clave=${app.clave}`);
            console.log(app.clave);
            const data = response.data;
            console.log(data);
        
            if (data.response === 'success')
                Swal.fire({
                    title: 'Éxito',
                    text: data.message,
                    icon: 'success',
                }).then(() => {window.location.reload()})
            else
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                }).then(() => {window.location.reload()})
        },
        desconectarUsuario: async function() {
            const response = await axios.put(GLOBAL_APISERVER + '/private/buzzmexico/desconectar_tarjeta_usuario/?clave='+app.clave);
            console.log(app.clave);
            const data = response.data;
            console.log(data);
        
            if (data.response === 'success')
                Swal.fire({
                    title: 'Éxito',
                    text: data.message,
                    icon: 'success',
                }).then(() => {window.location.reload()})
            else
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                }).then(() => {window.location.reload()})
        },
    },
});