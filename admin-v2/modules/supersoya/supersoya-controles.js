axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        productoNuevaVista: true,
        curso: {nombre: ""},
        control_a_editar: {},
        opcion_guardado: "",
        table:"",
        tablexcel:"",
        iclave: null,
        nombre_modulo: null,
        IDESC: "",
        producto: {},
        tienda41: false,
        tienda42 : false,
        blocked_status_changed: [],
        ID_bloqueos_a_cambiar: [],
        ID_bloqueos_no_cambiar: [],
        i1 : 0,
        valor_existe : false,
        valor : null,
        comparar: null,
        veredicto : null,
        instancias : 1,
        flag_error : false,
        vistas: []
    },
    mounted:function(){
        // Valida si hay un Id
        let th = this;
       if(id){
            this.iclave = id;
            this.obtener_controles();
                KTApp.blockPage({
                overlayColor: '#000000',
                state: 'danger',
                message: 'Por favor Espera...'
                });
            this.obtener_producto();
            
       }
       $("#datatable-controles").on("click", ".editar-control", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_nuevo_control("editar",id);
        });
        $("#datatable-controles").on("click", ".editar-bloqueo", function(e) {
            e.preventDefault();
            e.stopImmediatePropagation();
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            console.log(id);
            th.bloqueo(id);
            if (document.getElementById(id).checked == true)
                document.getElementById(id).checked = false;
            else
                document.getElementById(id).checked = true;
            
        });
        KTApp.unblockPage();
        this.cambiarNombreTitulo();
    },
    methods: {
        obtener_producto: function () {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/producto/simple/?id=' + this.iclave)
                .then(response => {
                    th.producto = response.data.data;
                    this.IDESC = th.producto.IDESC;
                }).
                catch(error => {
                    console.log(error);
                    KTApp.unblockPage();
                });
        },
        obtener_controles:function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/info/controles/?ICLAVE=' + this.iclave)
                .then(response => { 
                    console.log(response.data);
                    let controles = response.data.data;
                    this.table = $('#datatable-controles').DataTable({
                        responsive: true,
                        data: controles,
                        columns: [
                            {data: 'TNOMBRE',
                            render: function(data, type, full, meta) {                                    
                                return `<div class=""><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${full.TCLAVE}" target="_blank">
                                ${data}
                                </a></div>`; 
                                    },},
                            {data: 'ATMIN'},
                            {data: 'ATMAX'},
                            {data: 'ATCENEFA'},
                            {data: 'TCLAVE'},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        //dom: `'<'col-sm-12 col-md-11 d-flex align-items-end flex-row-reverse mt-0'f>'`,
                        dom: 'lrtip',
                        "lengthChange": false,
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
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        },
                        pageLength: 100,
                        columnDefs: [
                            {
                                targets: -1,
                                orderable: false,
                                render: function(data, type, full, meta) { 
                                    return `<a  class="btn btn-sm btn-text-dark-50 btn-icon-primary font-weight-bold btn-hover-bg-light ml-2 editar-control" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar control">
                                        <i class="fas text-dark-50 fa-edit"></i> Editar control
                                    </a>
                                    `;
                                },
                            },
                            {
                                targets: -2,
                                orderable: false,
                                render: function(data) {

 
                                    if(data.ATCENEFA === true){
                                        return `
                                        <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-bloqueo" key="${data.TCLAVE}" data-toggle="tooltip" data-placement="top" data-original-title="Bloquear">
                                        <span class="switch switch-primary switch-sm ml-5">
                                        <label><input type="checkbox" dname="select" checked id="${data.TCLAVE}">
                                        <span></span></label></span></a>`;
                                    }else{
                                        return `
                                        <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-bloqueo" key="${data.TCLAVE}" data-toggle="tooltip" data-placement="top" data-original-title="Bloquear">
                                        <span class="switch switch-primary switch-sm ml-5">
                                        <label><input type="checkbox" dname="select" id="${data.TCLAVE}">
                                        <span></span></label></span></a>`;
                                    }
                                },
                            }
                        ],
                    });
                    this.tablexcel = $('#datatable-controles-excel').DataTable({
                        responsive: true,
                        data: controles,
                        columns: [
                            {data: 'TNOMBRE',
                            render: function(data, type, full, meta) {                                    
                                return `<div class=""><a href="./?view=supersoya-entidad-central&menu=supersoya-entidad-central&tclave=${full.TCLAVE}" target="_blank">
                                ${data}
                                </a></div>`; 
                                    },},
                            {data: 'ATMIN'},
                            {data: 'ATMAX'},
                            {data: 'ATCENEFA'},
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        //dom: `'<'col-sm-12 col-md-11 d-flex align-items-end flex-row-reverse mt-0'f>'`,
                        dom: 'lrtip',
                        "lengthChange": false,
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
                                sortAscending:  ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        },
                        pageLength: 100,
                        columnDefs: [

                            {
                                targets: -1,
                                orderable: false,
                                render: function(data) {

                                    if(data.ATCENEFA === true){
                                        return `
                                                1`;
                                    }else{
                                        return `                                        
                                                0`;
                                    }
                                },
                            }
                        ],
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
                        th.tablexcel.button(2).trigger();
                    });
                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });
                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });
                    $('#searchOuter').keyup(function(){
                        th.table.search($(this).val()).draw();
                    });                  
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        
        bloqueo: async function(_id){
            this.blocked_status_changed.push(_id);
        },
        show_modal_nuevo_control:function(_op, _id){
            if (_op == "insertar") {
                this.control_a_editar = {};
                $("#modal-nuevo-control-label").html("Agregar control");
                //this.control_a_editar.ID_MODULO = this.iclave;
            }
            else if (_op == "editar") {
                $("#modal-nuevo-control-label").html("Editar control");
                this.obtener_un_control(_id);
                this.control_a_editar.TCLAVE = this._id;
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-control").modal("show");
        },
        guardar_control: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_control();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_control();
            }
        },
        obtener_un_control: function(_id) {
            axios
            .get(
                GLOBAL_APISERVER + '/private/supersoya/info/controles/unico/?ICLAVE=' + this.iclave+'&TCLAVE='+_id
                )
            .then(response => {
                //console.log(response.data.data[0]);
                
                this.control_a_editar = response.data.data[0];
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        cambiosBloqueo: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'danger',
                message: 'Por favor Espera...'
                });
            console.log(this.blocked_status_changed);
            while(this.blocked_status_changed.length > 0 ){
                this.valor_existe = false;
                this.valor = this.blocked_status_changed.shift();
                if(this.ID_bloqueos_a_cambiar.length > 0){
                    for(let i = 0; i < this.ID_bloqueos_a_cambiar.length ; i++){
                        this.comparar = this.ID_bloqueos_a_cambiar[i];
                        if(this.comparar == this.valor){
                            this.valor_existe = true;
                        }
                    }
                }
                if (this.valor_existe == false){
                    if(this.ID_bloqueos_no_cambiar.length > 0){
                        for(let ii = 0; ii< this.ID_bloqueos_no_cambiar.length ; ii++){
                            this.comparar = this.ID_bloqueos_no_cambiar[ii];
                            if(this.comparar == this.valor){
                                this.valor_existe = true;
                            }
                        }
                    }
                    if(this.valor_existe == false){
                        this.instancias = 1;
                        for(let iii = 0; iii < this.blocked_status_changed.length ; iii++){
                            this.comparar = this.blocked_status_changed[iii];
                            if(this.comparar == this.valor){
                                this.instancias++;
                                
                            }
                        }
                        console.log(this.instancias);
                        this.veredicto = this.instancias%2;
                        if(this.veredicto == 1){
                            this.ID_bloqueos_a_cambiar.push(this.valor);
                        } else {
                            this.ID_bloqueos_no_cambiar.push(this.valor);
                        }
                    }
                    
                }
            }
            KTApp.unblockPage();
            console.log(this.ID_bloqueos_a_cambiar);
            let th = this;
            for(let iv = 0; iv < this.ID_bloqueos_a_cambiar.length ; iv++){
                await axios.put(GLOBAL_APISERVER + '/private/supersoya/bloqueo_articulo/?TCLAVE='+this.ID_bloqueos_a_cambiar[iv]+"&ICLAVE="+th.iclave)
                .then(function(response) {
                    console.log(response);
                    if (!response.data.response == "success") {
                        toastr.error(response.data.message);
                        this.flag_error=true;
                    }
                })
                .catch(function(error){
                    console.log(error);
                    this.flag_error=true;
                });
            }
            if(this.flag_error == false){
                Swal.fire("¡Excelente!", "Bloqueos actualizados", "success");
                location.reload();
            }
        },
        editar_control: async function() {
            this.control_a_editar.ICLAVE = this.iclave;
            console.log(this.control_a_editar);
            await axios.put(GLOBAL_APISERVER + '/private/supersoya/controles_articulo/', this.control_a_editar
                ).then(function(response) {
                    console.log(response);
                    if(response.data.response === "success"){
                       Swal.fire({
                           title: "¡Excelente!",
                           text: "Controles actualizados",
                           icon: "success",
                           comfirmButtonText: "Ok"
                       }).then(result => {
                           if (result.isConfirmed) {
                               location.reload();
                           }else{
                               location.reload();
                           }
                       })
                   }
                   else {
                    toastr.error(response.data.message);
                }
            })
                .catch(function(error){
                    console.log(error);
                });
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.obtener_controles();
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    },
});
