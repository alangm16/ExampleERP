axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

function handleSelectedImpresa(item) {
    app.impresa_selected.push(item);
}

function handleSelectedPerdida(item) {
    app.perdida_selected.push(item);
}

function handleSelectedEntregada(item) {
    app.entregada_selected.push(item);
}

function handleSelectedRegistro(item) {
    app.registro_selected.push(item);
}

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
        cantidad: 1,
        qrcode: {},
        claveModal: "",
        impresa_selected: [],
        perdida_selected: [],
        entregada_selected: [],
        registro_selected:[],
        selectedEmpresa: "",
        empresas: [],
    },
    mounted: function() {
        let th = this;
        //console.log("hallo vue");
        this.obtenerEmpresas();
        this.obtenerURLs();
        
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
        
        $('#datatable-buzz-urls').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        $(`#datatable-buzz-urls`).on("click", ".dropDnRegistro", function(){
            handleSelectedRegistro(this.value);
            let th =this;
            this.registro = this.value;
        });
        

        // $('#datatable-buzz-urls').on("click", ".CheckboxImpresa", function () {
        //         Swal.fire({
        //         title: "Atención",
        //         text: "¿Desea cambiar el estado a Impresa de esta URL?",
        //         icon: "warning",
        //         showCancelButton: true,
        //         confirmButtonText: "SI",
        //         confirmButtonColor: "2B78C0",
        //         cancelButtonText: "NO",
        //         cancelButtonColor: "#C82333",
        //     }).then(function(res) {
        //         if (res.value) {
        //         th.actualizar_impresa();
        //         location.reload();
        //         }else{
        //         location.reload();    
        //         }
        //     });  
                
        // });

        // $('#datatable-buzz-urls').on("click", ".CheckboxPerdida", function () {
        //         Swal.fire({
        //         title: "Atención",
        //         text: "¿Desea cambiar el estado a Perdida de esta URL?",
        //         icon: "warning",
        //         showCancelButton: true,
        //         confirmButtonText: "SI",
        //         confirmButtonColor: "2B78C0",
        //         cancelButtonText: "NO",
        //         cancelButtonColor: "#C82333",
        //     }).then(function(res) {
        //         if (res.value) {
        //         th.actualizar_perdida();
        //         location.reload();
        //         }else{
        //         location.reload();    
        //         }
        //     });         
        // });
        // $('#datatable-buzz-urls').on("click", ".CheckboxEntregada", function () {
        //         Swal.fire({
        //         title: "Atención",
        //         text: "¿Desea cambiar el estado a Entregada de esta URL?",
        //         icon: "warning",
        //         showCancelButton: true,
        //         confirmButtonText: "SI",
        //         confirmButtonColor: "2B78C0",
        //         cancelButtonText: "NO",
        //         cancelButtonColor: "#C82333",
        //     }).then(function(res) {
        //         if (res.value) {
        //         th.actualizar_entregada();
        //         location.reload();
        //         }else{
        //         location.reload();    
        //         }
        //     });        
        // });

    },
    watch: {
        cantidad: {
            handler(newValue) {
                if(newValue < 1) this.cantidad = 1;
                if(newValue > 10000) this.cantidad = 10000;
            }
        },
        
    },
    methods: {
        obtenerURLs: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
                .get(GLOBAL_APISERVER + '/private/buzzmexico/urlredireccion_empresarial/')
                .then(response => {
                    
                    let urls = response.data.response === "success" ? response.data.data : [];
                        //console.log(response);
                    this.table = $('#datatable-buzz-urls').DataTable({
                        responsive: true,
                        data: urls,

                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        columns: [
                            {data: 'ID'},
                            {data: 'CLAVE'},
                            {data: 'EMPRESA'},
                            {data: 'CLAVE'},
                            {data: 'IMPRESA',
                                render: function(data,type,row){    
                                return `<span hidden>`+ ((data == 1) ? 'SI' : 'NO') + `</span><div class="CheckboxImpresa d-flex flex-row justify-content-center align-items-center"><label></label><div class="checkbox-inline"><label class="checkbox checkbox-lg"><input type="checkbox" class="CheckedImpresa" `+ ((data == 1) ? 'checked' : '') + ` name="CheckboxImpresa"/><span onclick="handleSelectedImpresa(${row['ID']})"></span></label></div></div>`;                                    
                                },
                            },
                            {data: 'PERDIDA',
                                render: function(data,type,row){                                    
                                return `<span hidden>`+ ((data == 1) ? 'SI' : 'NO') + `</span><div class="CheckboxPerdida d-flex flex-row justify-content-center align-items-center"><label></label><div class="checkbox-inline"><label class="checkbox checkbox-lg"><input type="checkbox" class="CheckedPerdida" `+ ((data == 1) ? 'checked' : '') + ` name="CheckboxPerdida"/><span onclick="handleSelectedPerdida(${row['ID']})"></span></label></div></div>`;                                    
                                },
                            },
                            {data: 'ENTREGADA',
                                render: function(data,type,row){                                    
                                return `<span hidden>`+ ((data == 1) ? 'SI' : 'NO') + `</span><div class="CheckboxEntregada d-flex flex-row justify-content-center align-items-center"><label></label><div class="checkbox-inline"><label class="checkbox checkbox-lg"><input type="checkbox"  class="CheckedEntregada"`+ ((data == 1) ? 'checked' : '') + ` name="CheckboxEntregada"/><span onclick="handleSelectedEntregada(${row['ID']})"></span></label></div></div>`;                                    
                                },
                            },
                            {data: 'REGISTRO',render : function(data,type,row){
                                var registro = data;
                                return `
                                <select class="dropDnRegistro custom-select mr-sm-2">
                                    <option selected disabled value="">${registro}</option>
                                    <option value="${row['ID']},Gafete">Gafete</option>
                                    <option value="${row['ID']},Tarjeta">Tarjeta</option>
                                    <option value="${row['ID']},Ninguno">Ninguno</option>
                                </select>
                                `;
                            }},
                        ],
                        order: [],
                        columnDefs: [
							/* {
								targets: -1,
								orderable: false,
								render: function(data, type, full, meta) { 
									return `
                                    <a href="" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Editar">
                                        <i class="flaticon2-pen text-primary"></i>
                                    </a>
                                    `;
								},
							} */
                            {
								targets: 1,
								orderable: false,
								render: function(data, _type, _full, _meta) { 
									return `https://hola.buzz/r/${data}`;
								},
                            },
                            {
								targets: 2,
								orderable: true,
								render: function(data, _type, _full, _meta) { 
                                    let usuario = data ? data : `<span class="font-italic text-muted">sin empresa</span>`;
									return usuario;
								},
                            },
                            {
								targets: 3,
								orderable: false,
								render: function(data, _type, _full, _meta) { 
                                    return `
                                    <a  class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3 mostrar-qr" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver QR">
                                        <i class="fas fa-qrcode"></i>
                                    </a>`;
								},
                            }
						],
                        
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
            $("#datatable-buzz-urls").trigger( "click" );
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
            console.log("ID de empresa seleccionada generar:", this.selectedEmpresa);
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.post(GLOBAL_APISERVER + `/private/buzzmexico/urlredireccion_empresarial/?cantidad=${this.cantidad}`,
            {
                ID_EMPRESA: this.selectedEmpresa // Agregar el ID de la empresa seleccionada en el cuerpo de la solicitud
            }
            )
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
            th.actualizar_perdida();
            th.actualizar_entregada();
            th.actualizar_registro();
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
        actualizar_perdida: function() {
            this.perdida_selected.forEach(function(data){                        
                axios
                .put(GLOBAL_APISERVER + '/private/buzzmexico/update_estado_url/?id=' + data + "&opcion=PERDIDA")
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
        actualizar_registro: function() {
            this.registro_selected.forEach(function(data){
                let datos =  data.split(',');                        
                axios
                .put(GLOBAL_APISERVER + '/private/buzzmexico/registro_url/?id=' + datos[0] + "&opcion=" + datos[1])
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

        obtenerEmpresas: async function(){
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/buzzmexico/nombre_empresa/');
                if (response.status === 200) { // Verificar si la respuesta es exitosa (código de estado 200)
                    
                    this.empresas = response.data.data; 
                    console.log(this.empresas);// Asignar los datos de la respuesta a la propiedad empresas
                } else {
                    console.error("Error: La solicitud no fue exitosa");
                }
            } catch (error) {
                console.error("Error al obtener las empresas:", error);
            }
        },

        seleccionarEmpresa: function(ID_EMPRESA) {
            this.selectedEmpresa = ID_EMPRESA;
            console.log("ID de empresa seleccionada:", this.selectedEmpresa);
        }
    },
});