axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests



var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        termino_tecnico: "",
        termino_eppepc: "",
        band_tec: false,
        band_eppepc: false,
        asignaciones_encontrados: [],
        tecnicos_encontrados: [],
        eppepc_encontrados: [],
        colaborador_selected: [],
        tecnico_selected: {},
        eppepc_selected: [],
        nombre_proyecto: "",
        reporte: "",
        fecha_inicio: "",
        colaboradores: [],
        fecha_fin: "",
        eppepc_asig: 0,
        equipo: null,
        nombre_instancia: "",
    },
    mounted: async function(){
        let th = this;
        this.equipo = equipo;
        if (equipo){
            this.cargar_equipo_asignacion();
        }
        $('#datepicker').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
        }); 
        $('#datepicker2').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
        }); 
        $("#datatable-colaboradores").on("click", ".editar-colaborador", function() {
            let self_input = $(this);
            let puesto = $(this)[0];
            let id = $(puesto).attr("key");            
            th.seleccionar_eppepc(id);
        });

        try {
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_instancia/');
            if (response.data.response === 'success') {
                // Asignamos el valor a la variable nombre_instancia en data
                this.nombre_instancia = response.data.data.ID;
                console.log("ID de la instancia:", this.nombre_instancia);
            } else {
                console.error("Error obteniendo instancia:", response.data.message);
            }
        } catch (error) {
            console.error("Error en la solicitud:", error);
        }

    },
    methods: {
        cancelar: async function (){
            this.asignaciones_encontrados = [];
            this.tecnicos_encontrados = [];
            this.eppepc_encontrados = [];
            this.tecnico_selected = [];
            this.eppepc_selected = [];
        },
        recargar_pagina: async function (){
            location.href = "./?view=zonaepi-asignar-equipo";    
        },
        cargar_equipo_asignacion: async function (){
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/search_eppepc/")
            .then(response => {                    
                if(response.response === "error") return;    
                this.eppepc_encontrados = response.data.data;                                                                                
            })
            .catch(error => {
                console.log(error);
            })
            let epp = this.eppepc_encontrados.find(element => element.ID == this.equipo);   
            this.seleccionar_eppepc(epp.ID);         
            // this.eppepc_selected.push(epp);    
        },
        show_modal_buscar_tecnico: async function(){
            $("#modal-buscar-tecnico").modal("show");
            await axios.get(GLOBAL_APISERVER + "/private/zonaepi/search_tecnicos/")
            .then(response => {
                console.log(response);
                this.colaboradores = response.data;
                this.selector = $("#select_colaborador");
                this.selector.empty();
                var option = $("<option>").val("").text("Seleccióna un colaborador");
                this.selector.append(option);
                this.selector.selectpicker("refresh");
                this.colaboradores.forEach(colaborador => {
                    var option = $("<option>").val(colaborador.ID).text(colaborador.NOMBRE);
                    this.selector.append(option);
                    this.selector.selectpicker("refresh");
                });                
                
            }).catch(error => {
                console.log(error);
            });
        },
        show_modal_buscar_eppepc: async function(){
            $("#modal-buscar-eppepc").modal("show");
            this.buscar_eppepc();
        },
        buscar_tecnico: async function (){
            if(!this.termino_tecnico) return toastr.error("Escribe un término para buscar técnico");
            let th = this;           
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/search_tecnico/?b="+this.termino_tecnico)
                .then(response => {                    
                    if(response.response === "error") return;  
                    this.tecnicos_encontrados = response.data;
                    if(this.tecnicos_encontrados.length==0){
                        this.band_tec = false;
                        return toastr.error("No hubo resultados para esta búsqueda");
                    } 
                    this.band_tec = true;
                })
            .catch(error => {
                console.log(error);
            });
        },
        seleccionar_tecnico: async function(tecnico){            
            console.log(tecnico);
            if (tecnico == ""){
                toastr.error("Selecciona un Colaborador");  
            }
            else{
                await axios.get( GLOBAL_APISERVER + "/private/zonaepi/buscar_tecnico/?id="+tecnico)
                .then(response => {         
                    this.tecnico_selected = response.data[0];
                })
                .catch(error => {
                    console.log(error);
                })            
                this.buscar_asignaciones();
                toastr.success("Colaborador seleccionado");   
            }          
        },
        buscar_asignaciones: async function (){            
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/search_asignaciones_tecnico/?idTec="+this.tecnico_selected.ID)
                .then(response => {         
                    // console.log(response);
                    $("#modal-buscar-tecnico").modal("hide");    
                    if(response.response === "error") return;    
                    this.asignaciones_encontrados = response.data;
                    if(this.asignaciones_encontrados.length==0){                                 
                        return toastr.error("No hay asignaciones para este técnico");
                    }                                                       
                })
            .catch(error => {
                console.log(error);
            })
        },
        buildTable: function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            this.table = $('#datatable-colaboradores').DataTable({
                responsive: true,
                data: this.eppepc_encontrados,
                columns: [
                    { data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                        return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-colaborador" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar colaborador">
                            <i class="fas fa-plus"></i>
                        </a>                                      
                            `;
                        }
                    },
                    {data: 'NOMBRE'},
                    {data: 'EPPEPC'},
                    {data: 'MARCA'},
                    {data: 'MODELO'},
                    {data: 'NUMERO_SERIE'},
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
                    infoEmpty: "No se encontraron proyectos",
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
                pageLength: 10
            });
            KTApp.unblockPage();
        },
        buscar_eppepc: async function (){        
            if(this.table != "") this.table.destroy();    
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/search_eppepc/")
                .then(response => {                    
                    if(response.response === "error") return;    
                    this.eppepc_encontrados = response.data.data;
                    this.buildTable();                                                     
                })
            .catch(error => {
                console.log(error);
            })
        },
        seleccionar_eppepc: async function(eppepc){  
            await axios.get( GLOBAL_APISERVER + "/private/zonaepi/equipo_proteccion/?id="+eppepc)
            .then(response => {                    
                if(response.response === "error") return;  
                console.log(response.data.data);
                eppepc = response.data.data;
            })
            .catch(error => {
                console.log(error);
            });
            if (!this.eppepc_selected.some(obj => obj.ID === eppepc.ID)) {
                if (this.eppepc_selected.length == 0){
                    this.eppepc_asig = eppepc.EPPEPC;
                    this.eppepc_selected.push(eppepc);                
                    toastr.success("EPP/EPC seleccionado");  
                }
                else{
                    if(this.eppepc_asig == eppepc.EPPEPC){
                        this.eppepc_selected.push(eppepc);                
                        toastr.success("EPP/EPC seleccionado");  
                    }
                    else{
                        toastr.error("Todos los EPP/EPC seleccionados deben de ser del mismo tipo");  
                    }
                }
            }
            else{
                toastr.error("Este EPP/EPC ya ha sido seleccionado");
            }
            this.$nextTick(function () {
                $('#datepicker').datepicker({
                    todayHighlight: true,
                    format: 'yyyy-mm-dd',
                    autoclose:true,
                }); 
                $('#datepicker2').datepicker({
                    todayHighlight: true,
                    format: 'yyyy-mm-dd',
                    autoclose:true,
                }); 
            });    
        },
        vaciar_encontrados: async function(){                        
                this.eppepc_selected = []; 
                this.eppepc_asig = 0;              
        },        
        guardar(){  
            let th = this;          
            if(!this.tecnico_selected.ID) return toastr.error("Selecciona un técnico");
            if(this.eppepc_selected.length == 0) return toastr.error("Selecciona al menos un EPP/EPC");
            if(!this.nombre_proyecto) return toastr.error("Escribe un nombre del proyecto");
            if(!$("input[name='fecha']").val() && this.eppepc_asig == 2) return toastr.error("Selecciona una fecha inicio");
            if(!$("input[name='fecha2']").val() && this.eppepc_asig == 2) return toastr.error("Selecciona una fecha fin");  

            let post_data = {
                ID_PARQUE: this.tecnico_selected.ID_PARQUE,
                ID_TECNICO: this.tecnico_selected.ID,
                EPPEPC: this.eppepc_selected,
                ASIG: this.eppepc_asig,
                NOMBRE_PROYECTO: this.nombre_proyecto,                
                FECHA_INICIO: $("input[name='fecha']").val(),     
                FECHA_FIN:  $("input[name='fecha2']").val()
            }  
            this.fecha_fin = post_data.FECHA_FIN;
            this.fecha_inicio = post_data.FECHA_INICIO;
            console.log(post_data);
            axios
            .post(GLOBAL_APISERVER + "/private/zonaepi/insert_asignacion_eppepc_tecnico/", post_data)
            .then(response => {
                console.log(response);
                if(response.response === "error"){
                    return toastr.error(response.data.message);  
                }                         
                Swal.fire({
                    title: "¡Excelente!",
                    text: "Asignación de EPPs/EPCs completada",
                    icon: "success",
                    comfirmButtonText: "Ok"
                }).then(result => {
                    if (result.isConfirmed) {
                        // location.reload();
                        th.modal_reporte();
                        th.sendEmailBoss();
                    }
                })
            })
            .catch(error => {
                console.log(error);
            })
        },
        modal_reporte: async function () {
                let today = new Date();
                const opciones = { year: 'numeric', month: 'long', day: 'numeric' };
                const fechaActual = new Date().toLocaleDateString('es-ES', { year: 'numeric', month: 'long', day: 'numeric' });

                

                // Definición de tu PDF personalizada
                if (this.nombre_instancia == 74) {
                    
                let hoy = today.toLocaleDateString('es-MX', opciones);

                let fecha1 = $("input[name='fecha']").val() || "--No Aplica--";
                let fecha2 = $("input[name='fecha2']").val() || "--No Aplica--";

                let base64Image = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAACT8AAANaCAYAAABFw6ouAAAACXBIWXMAAFxGAABcRgEUlENBAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAABNtZJREFUeNrs3VuQJNd9J+bMjebMgBehAZKieJ0GMPIAK++iteKSAF7QftonBxDhiKHu09q1SIoUBUiWLc1KqxlRJDGybAPetfceMa0XO2LDERjty/oNzRfjEc0VBYcjHGbzwdrrgN0zE2ECw4h0ZnXV9GWqqjOrTmaeU/V9weQ0qqszT57Krs6T9cv/yYuiyAAAAAAAAAAAAFKzogsAAAAAAAAAANL35ptvqoATgWeffTbXC935K7oAAAAAAAAAAABIkfATAAAAAAAAAACQJOEnAAAAAAAAAAAgScJPAAAAAAAAAABAkoSfAAAAAAAAAACAJAk/AQAAAAAAAAAASRJ+AgAAAAAAAAAAkiT8BAAAAAAAAAAAJEn4CQAAAAAAAAAASJLwEwAAAAAAAAAAkCThJwAAAAAAAAAAIEnCTwAAAAAAAAAAQJKEnwAAAAAAAAAAgCQJPwEAAAAAAAAAAEkSfgIAAAAAAAAAAJIk/AQAAAAAAAAAACRJ+AkAAAAAAAAAAEiS8BMAAAAAAAAAAJAk4ScAAAAAAAAAACBJwk8AAAAAAAAAAECShJ8AAAAAAAAAAIAkCT8BAAAAAAAAAABJEn4CAAAAAAAAAACSJPwEAAAAAAAAAAAkSfgJAAAAAAAAAABIkvATAAAAAAAAAACQJOEnAAAAAAAAAAAgScJPAAAAAAAAAABAkoSfAAAAAAAAAACAJAk/AQAAAAAAAAAASRJ+AgAAAAAAAAAAkiT8BAAAAAAAAAAAJEn4CQAAAAAAAAAASJLwEwAAAAAAAAAAkCThJwAAAAAAAAAAIEnCTwAAAAAAAAAAQJKEnwAAAAAAAAAAgCQJPwEAAAAAAAAAAEkSfgIAAAAAAAAAAJIk/AQAAAAAAAAAACRJ+AkAAAAAAAAAAEiS8BMAAAAAAAAAAJAk4ScAAAAAAAAAACBJwk8AAAAAAAAAAECShJ8AAAAAAAAAAIAkCT8BAAAAAAAAAABJEn4CAAAAAAAAAACSJPwEAAAAAAAAAAAkSfgJAAAAAAAAAABIkvATAAAAAAAAAACQJOEnAAAAAAAAAAAgScJPAAAAAAAAAABAkoSfAAAAAAAAAACAJAk/AQAAAAAAAAAASRJ+AgAAAAAAAAAAkiT8BAAAAAAAAAAAJEn4CQAAAAAAAAAASJLwEwAAAAAAAAAAkCThJwAAAAAAAAAAIEnCTwAAAAAAAAAAQJKEnwAAAAAAAAAAgCQJPwEAAAAAAAAAAEkSfgIAAAAAAAAAAJIk/AQAAAAAAAAAACRJ+AkAAAAAAAAAAEiS8BMAAAAAAAAAAJAk4ScAAAAAAAAAACBJwk8AAAAAAAAAAECShJ8AAAAAAAAAAIAkCT8BAAAAAAAAAABJEn4CAAAAAAAAAACSJPwEAAAAAAAAAAAkSfgJAAAAAAAAAABIkvATAAAAAAAAAACQJOEnAAAAAAAAAAAgScJPAAAAAAAAAABAkoSfAAAAAAAAAACAJAk/AQAAAAAAAAAASRJ+AgAAAAAAAAAAkiT8BAAAAAAAAAAAJEn4CQAAAAAAAAAASJLwEwAAAAAAAAAAkCThJwAAAAAAAAAAIEnCTwAAAAAAAAAAQJKEnwAAAAAAAAAAgCQJPwEAAAAAAAAAAEkSfgIAAAAAAAAAAJIk/AQAAAAAAAAAACRJ+AkAAAAAAAAAAEiS8BMAAAAAAAAAAJAk4ScAAAAAAAAAACBJwk8AAAAAAAAAAECShJ8AAAAAAAAAAIAkCT8BAAAAAAAAAABJEn4CAAAAAAAAAACSJPwEAAAAAAAAAAAkSfgJAAAAAAAAAABIkvATAAAAAAAAAACQJOEnAAAAAAAAAAAgScJPAAAAAAAAAABAkoSfAAAAAAAAAACAJAk/AQAAAAAAAAAASRJ+AgAAAAAAAAAAkiT8BAAAAAAAAAAAJEn4CQAAAAAAAAAASJLwEwAAAAAAAAAAkCThJwAAAAAAAAAAIEnCTwAAAAAAAAAAQJKEnwAAAAAAAAAAgCQJPwEAAAAAAAAAAEkSfgIAAAAAAAAAAJIk/AQAAAAAAAAAACRJ+AkAAAAAAAAAAEiS8BMAAAAAAAAAAJAk4ScAAAAAAAAAACBJwk8AAAAAAAAAAECShJ8AAAAAAAAAAIAkCT8BAAAAAAAAAABJEn4CAAAAAAAAAACSJPwEAAAAAAAAAAAkSfgJAAAAAAAAAABIkvATAAAAAAAAAACQJOEnAAAAAAAAAAAgScJPAAAAAAAAAABAkoSfAAAAAAAAAACAJAk/AQAAAAAAAAAASRJ+AgAAAAAAAAAAkiT8BAAAAAAAAAAAJEn4CQAAAAAAAAAASJLwEwAAAAAAAAAAkCThJwAAAAAAAAAAIEnCTwAAAAAAAAAAQJKEnwAAAAAAAAAAgCQJPwEAAAAAAAAAAEkSfgIAAAAAAAAAAJIk/AQAAAAAAAAAACRJ+AkAAAAAAAAAAEiS8BMAAAAAAAAAAJAk4ScAAAAAAAAAACBJwk8AAAAAAAAAAECShJ8AAAAAAAAAAIAkCT8BAAAAAAAAAABJEn4CAAAAAAAAAACSJPwEAAAAAAAAAAAkSfgJAAAAAAAAAABIkvATAAAAAAAAAACQJOEnAAAAAAAAAAAgScJPAAAAAAAAAABAkoSfAAAAAAAAAACAJAk/AQAAAAAAAAAASRJ+AgAAAAAAAAAAkiT8BAAAAAAAAAAAJEn4CQAAAAAAAAAASJLwEwAAAAAAAAAAkCThJwAAAAAAAAAAIEnCTwAAAAAAAAAAQJKEnwAAAAAAAAAAgCQJPwEAAAAAAAAAAEkSfgIAAAAAAAAAAJIk/AQAAAAAAAAAACRJ+AkAAAAAAAAAAEiS8BMAAAAAAAAAAJAk4ScAAAAAAAAAACBJwk8AAAAAAAAAAECShJ8AAAAAAAAAAIAkCT8BAAAAAAAAAABJEn4CAAAAAAAAAACSJPwEAAAAAAAAAAAkSfgJAAAAAAAAAABIkvATAAAAAAAAAACQJOEnAAAAAAAAAAAgScJPAAAAAAAAAABAkoSfAAAAAAAAAACAJAk/AQAAAAAAAAAASRJ+AgAAAAAAAAAAkiT8BAAAAAAAAAAAJEn4CQAAAAAAAAAASJLwEwAAAAAAAAAAkCThJwAAAAAAAAAAIEnCTwAAAAAAAAAAQJKEnwAAAAAAAAAAgCQJPwEAAAAAAAAAAEkSfgIAAAAAAAAAAJIk/AQAAAAAAAAAACRJ+AkAAAAAAAAAAEiS8BMAAAAAAAAAAJAk4ScAAAAAAAAAACBJwk8AAAAAAAAAAECShJ8AAAAAAAAAAIAkCT8BAAAAAAAAAABJEn4CAAAAAAAAAACSJPwEAAAAAAAAAAAkSfgJAAAAAAAAAABIkvATAAAAAAAAAACQJOEnAAAAAAAAAAAgScJPAAAAAAAAAABAkoSfAAAAAAAAAACAJAk/AQAAAAAAAAAASRJ+AgAAAAAAAAAAkiT8BAAAAAAAAAAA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";

                var dd = {
                    content: [
                        {
                            table: {
                                widths: ['20%', '60%', '20%'],
                                body: [
                                    [
                                        {
                                            rowSpan: 4,
                                            image: base64Image,
                                            width: 80,
                                            alignment: 'center',
                                            margin: [0, 5, 0, 0],
                                            height: 40
                                        },
                                        {
                                            rowSpan: 2,
                                            text: 'SISTEMA DE GESTIÓN INTEGRAL',
                                            alignment: 'center',
                                            fontSize: 12,
                                            bold: true,
                                            margin: [0, 5, 0, 0]
                                        },
                                        { text: 'Código: 1', alignment: 'center', fontSize: 8 }
                                    ],
                                    [
                                        '',
                                        '',
                                        { text: 'Versión: 00', alignment: 'center', fontSize: 8 }
                                    ],
                                    [
                                        '',
                                        {
                                            rowSpan: 2,
                                            text: 'ASIGNACIÓN DE EQUIPOS DE PROTECCIÓN (EPPs Y EPCs)',
                                            fontSize: 10,
                                            alignment: 'center',
                                            margin: [0, 5, 0, 0]
                                        },
                                        { text: 'Actualización: 15/02/2023', alignment: 'center', fontSize: 7 }
                                    ],
                                    [
                                        '',
                                        '',
                                        { text: 'Página 1 de 1', alignment: 'center', fontSize: 8 }
                                    ]
                                ]
                            },
                            layout: {
                                hLineWidth: function (i, node) {
                                    return 1;
                                },
                                vLineWidth: function (i, node) {
                                    return 1;
                                },
                                hLineColor: function (i, node) {
                                    return 'black';
                                },
                                vLineColor: function (i, node) {
                                    return 'black';
                                }
                            }
                        },
                        { text: ' ', margin: [0, 5] },
                        {
                            table: {
                                widths: ['45%', '35%', '10%', '10%'],
                                body: [
                                    [
                                        { text: 'Fecha de inicio de la asignación:', style: 'tableHeader' },
                                        { text: this.fecha_inicio || 'Fecha de inicio no especificada', colSpan: 3, style: 'tableData', alignment: 'center' }, {}, {}
                                    ],
                                    [
                                        { text: 'Fecha de fin de la asignación:', style: 'tableHeader' },
                                        { text: this.fecha_fin || 'Fecha de fin no especificada', colSpan: 3, style: 'tableData', alignment: 'center' }, {}, {}
                                    ],
                                    [
                                        { text: 'Nombre del proyecto:', style: 'tableHeader' },
                                        { text: this.nombre_proyecto || 'Nombre de proyecto sin especificar', colSpan: 3, style: 'tableData', alignment: 'center' }, {}, {}
                                    ],
                                    [
                                        { text: 'Nombre del parque:', style: 'tableHeader' },
                                        { text: this.tecnico_selected.ID_PARQUE || 'Nombre del parque no especificado', colSpan: 3, style: 'tableData', alignment: 'center' }, {}, {}
                                    ]
                                ]
                            },
                            layout: {
                                fillColor: function (rowIndex, node, columnIndex) {
                                    return columnIndex % 2 === 0 ? '#d3d3d3' : null;
                                }
                            }
                        },
                        {
                            table: {
                                widths: ['22%', '23%', '26%', '29%'],
                                body: [
                                    [
                                        { text: 'Nombre del técnico', style: 'tableHeader' },
                                        { text: this.tecnico_selected.NOMBRE || 'Nombre del técnico no especificado', style: 'tableData' },
                                        { text: 'Email del técnico:', style: 'tableHeader' },
                                        { text: this.tecnico_selected.EMAIL || 'Email no especificado', style: 'tableData' }
                                    ],
                                    [
                                        { text: 'Teléfono del técnico:', style: 'tableHeader' },
                                        { text: this.tecnico_selected.TELEFONO || 'Teléfono no especificado', style: 'tableData' },
                                        { text: 'Cantidad de EPPs/EPCs :', style: 'tableHeader' },
                                        { text: this.eppepc_asig || 'Cantidad de EPPs no especificada', style: 'tableData' }
                                    ]
                                ]
                            },
                            layout: {
                                fillColor: function (rowIndex, node, columnIndex) {
                                    return columnIndex % 2 === 0 ? '#d3d3d3' : null;
                                },
                                hLineWidth: function (i, node) {
                                    return i === 0 ? 0 : 1; // Elimina el borde superior
                                }
                            }
                        },
                        { text: ' ', margin: [0, 5] },
                        {
                            table: {
                                widths: ['6%', '11%', '9%', '10%', '12%', '13%', '13%', '13%', '13%'],
                                body: [
                                    // Encabezados
                                    [
                                        { text: 'ITEM', style: 'header' },
                                        { text: 'NOMBRE', style: 'header' },
                                        { text: 'MARCA', style: 'header' },
                                        { text: 'MODELO', style: 'header' },
                                        { text: 'NÚMERO DE SERIE', style: 'header' },
                                        { text: 'FECHA DE FABRICACIÓN', style: 'header' },
                                        { text: 'FECHA DE COMPRA', style: 'header' },
                                        { text: 'FECHA DE CADUCIDAD', style: 'header' },
                                        { text: 'PRÓXIMA INSPECCIÓN', style: 'header' }
                                    ],
                                    // Filas dinámicas
                                    ...this.eppepc_selected.map((item, index) => [
                                        { text: index + 1, style: 'cell' }, // ITEM (index + 1)
                                        { text: item.NOMBRE || 'No especificado', style: 'cell' },
                                        { text: item.MARCA || 'No especificado', style: 'cell' },
                                        { text: item.MODELO || 'No especificado', style: 'cell' },
                                        { text: item.NUMERO_SERIE || 'No especificado', style: 'cell' },
                                        { text: item.FECHA_FABRICACION || 'No especificado', style: 'cell' },
                                        { text: item.FECHA_COMPRA || 'No especificado', style: 'cell' },
                                        { text: item.FECHA_CADUCIDAD || 'No especificado', style: 'cell' },
                                        { text: item.PROXIMA_INSPECCION || 'No especificado', style: 'cell' }
                                    ])
                                ]
                            }
                        },
                        { text: ' ', margin: [0, 5] },
                        // Tabla RESPONSABLE al final
                        {
                            table: {

                                widths: ['50%', '50%'], // Ancho distribuido en dos columnas iguales
                                body: [
                                    [
                                        { text: 'RESPONSABLE', style: 'header2', colSpan: 2, alignment: 'center' }, {}
                                    ],
                                    [
                                        { text: 'Fecha', style: 'subHeader', fillColor: '#A9A9A9', bold: true, alignment: 'center' },
                                        { text: 'Técnico', style: 'subHeader', fillColor: '#A9A9A9', bold: true, alignment: 'center' }
                                    ],
                                    [
                                        { text: fechaActual, alignment: 'center' },
                                        { text: this.tecnico_selected.NOMBRE || 'No especificado', alignment: 'center' }
                                    ],
                                    [
                                        { text: 'Firma', colSpan: 1, alignment: 'center' },
                                        { text: '-', colSpan: 1, alignment: 'center' }
                                    ]
                                ]
                            },
                            layout: {
                                fillColor: function (rowIndex, node, columnIndex) {
                                    return rowIndex === 1 ? '#A9A9A9' : null;
                                }
                            }
                        }
                    ],
                    styles: {
                        tableHeader: {
                            bold: true,
                            fontSize: 11,
                            color: 'black'
                        },
                        tableData: {
                            fontSize: 11,
                            alignment: 'center'
                        },
                        header: {
                            fillColor: '#d3d3d3',
                            bold: true,
                            alignment: 'center',
                            margin: [0, 5, 0, 0],
                            fontSize: 9
                        },
                        header2: {
                            fillColor: 'white',
                            bold: true,
                            alignment: 'center',
                            margin: [0, 2, 0, 2],
                            fontSize: 12
                        },
                        subHeader: {
                            fontSize: 12,
                            bold: true
                        },
                        cell: {
                            alignment: 'center',
                            margin: [0, 2, 0, 2],
                            fontSize: 10
                        }
                    }
                };

                // Generar el PDF y desplegarlo en el iframe
                pdfMake.createPdf(dd).getBlob((blob) => {
                    var blobUrl = URL.createObjectURL(blob);

                    var iframe = document.getElementById('pdfFrame');
                    if (iframe) {
                        iframe.src = blobUrl;
                        $('#modal-imprimir').modal('show');
                        console.log("Modal should be opening...");

                    }else {
                        console.error("No iframe found with ID pdfFrame.");
                    }
                });
            } else if (this.nombre_instancia == 144) {
                
                this.groupPdf = {

                    pageSize: "LETTER",
                    pageOrientation: "portrait",
                    // left, top, right, bottom
                

                    styles: {
                        header: {
                            fontSize: 12,
                            bold: true,
                            margin: [0, 10, 0, 10]
                        }, 
                        normalText: {
                            fontSize: 8,
                            margin: [0, 10, 0, 5],
                            bold: false 
                        },
                        subText: {
                            fontSize: 10,
                            alignment: 'justify',
                            bold: true
                        },
                        superBold: {
                            bold: true,
                            fontSize: 13,
                            color: 'black'
                        },
                        textBlue:{
                            color: '#012060',
                            fontSize:7,
                            alignment: 'center',
                        }
                    },

                    images: {
                        logotipo: 'https://i.imgur.com/iS3Cfpj.png'
                    },
                
                    header: function(currentPage, pageCount) {
                        return {
                        columns: [
                            { text: `Página ${currentPage} de ${pageCount}`, alignment: 'center', fontSize: 8, margin: 10}
                        ]
                        };
                    },
                    content: [
                        {
                            style: 'tableExample',
                            color: '#444',
                            table: {
                                widths: [100, '*', 150],
                                heights: ['auto', 'auto', "auto"],
                                // keepWithHeaderRows: 1,
                                body: [
                                    [{rowSpan: 3, image: 'logotipo', 
                                        fit: [100, 100], alignment: 'center'}, {rowSpan: 2, text: 'SISTEMA DE GESTION INTEGRAL', style: 'superBold', alignment: 'center'}, {text: 'Código: GS-F01-PRO-S-ALN-02', style: 'normalText', alignment: 'left'}],
                                    ['', '', {text: 'Version: 01', style: 'normalText'}],
                                    ['', {text: 'Acta Entrega', style: 'subText', alignment: 'center'}, {text:'Actualizacion: 29-07-2024', style: 'normalText'}],
                                    //['', '', {text: 'Pagin:', style: 'normalText'}],
                                ]
                            },
                            margin: [0, 0, 0, 0]
                        }, 
                        {text:'Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de GRUPO SALVACON. La única copia controlada de este documento está en el Sistema de Gestión Integral', style:'textBlue'},

                        {
                        text: '\nLa empresa VND GROUP SA DE CV, en cumplimiento a lo establecido en el Reglamento Federal de Seguridad y Salud en el Trabajo, en los Artículos 7, 31 y 51, así también en la disposición 5.4 de la NOM-017-STPS-2008 Equipo de protección personal, hace entrega de uniforme, EPP y herramientas enlistados en la siguiente tabla, junto con sus instrucciones de uso y mantenimiento a: \n\n',
                        style: 'normalText'
                        },

                        {
                        alignment: 'justify',
                        style: 'subText',
                        margin: [0, 0, 0, 10],
                        columns: [
                            {text: `Nombre: ${this.tecnico_selected.NOMBRE}`},
                            {text: `Proyecto: ${this.nombre_proyecto} \n`},
                            {text: `Puesto:`}
                            ]
                        },
                        {
                            table: {
                                
                            widths: ['auto', 'auto', 'auto', 'auto', 'auto', 'auto', 'auto', 'auto'],
                            heights: ['auto', 'auto', 'auto', 10],
                            //margin: [0, 10, 0, 10],
                    
                            body: [
                                [{text:'Num. de equipos', style: 'subText', alignment: 'center'}, {text: 'REFERENCIA (Marca)',style: 'subText', alignment: 'center'}, {text: 'DESCRIPCIÓN (modelo, talla, características)', style: 'subText', alignment: 'center'}, {text: 'Nº SERIE', style: 'subText', alignment: 'center'}, {text: 'FABRICACIÓN', style: 'subText', alignment: 'center'}, {text: 'DURACIÓN', style: 'subText', alignment: 'center'}, {text: 'ENTREGA', style: 'subText', alignment: 'center'}, {text: 'FECHA DE INSPECCIÓN', style: 'subText', alignment: 'center'}],
                                ...this.eppepc_selected.map(equipo => [
                                    {text: equipo.NOMBRE || '', alignment: 'center', style: 'normalText'},
                                    {text: equipo.MARCA || '', alignment: 'center', style: 'normalText'},
                                    {text: equipo.MODELO + '\n' + equipo.CARACTERISTICAS|| '', alignment: 'center', style: 'normalText'},
                                    {text: equipo.NUMERO_SERIE || '', alignment: 'center', style: 'normalText'},
                                    {text: equipo.FECHA_FABRICACION || '', alignment: 'center', style: 'normalText'},
                                    {text: equipo.DURACION || '', alignment: 'center', style: 'normalText'},
                                    {text: equipo.PUESTA_SERVICIO || '', alignment: 'center', style: 'normalText'},
                                    {text: equipo.PROXIMA_INSPECCION || '', alignment: 'center', style: 'normalText'}
                                ]),
                                [{colSpan: 8, text: 'COMENTARIOS U OBSERVACIONES', alignment: 'center'}],
                                [{colSpan: 8, text: '\n', alignment: 'center'}]
                            ]
                            },
                                layout: {
                                    defaultBorder: true, 
                                    
                                    paddingLeft: function(i, node) { return 2; }, // Padding izquierdo
                                    paddingRight: function(i, node) { return 2; }, // Padding derecho
                                    paddingTop: function(i, node) { return 2; }, // Padding superior
                                    paddingBottom: function(i, node) { return 2; }, 
                                
                                    fillColor: function (rowIndex, node, columnIndex) {
                                        return (rowIndex === 0 ) ? '#CCCCCC' : null;
                                }
                            }
                        },
                        
                        {
                            text: '\nNOTA:\n', style: 'superBold'
                        },
                        
                        {
                            text: 'Con base en la normativa descrita anteriormente, el trabajador a través de su firma declara haber recibido los equipos enlistados, usar los equipos proporcionados por su centro de trabajo de acuerdo con las instrucciones recibidas (manual del fabricante, capacitaciones, evaluaciones de riesgo, procedimiento de trabajo), e informar de inmediato a su superior, cualquier situación que genere riesgos en materia de seguridad y salud derivadas por el uso de los mismos.\n\n El trabajador acepta y asume la responsabilidad del uso adecuado, correcto almacenamiento y la devolución en las mismas condiciones en las que fue recibida, salvo aquel daño o desgaste que se derive su uso habitual. En caso de pérdida o avería imputable al trabajador, deberá reponer a la empresa con la depreciación respectiva del valor de lo perdido o averiado. En caso de pérdida o deterioro no imputable al trabajador, se solicitará un equipo nuevo de inmediato al departamento de QSHE y jefe inmediato, cuando las razones lo justifiquen.\n\n\n',
                            style: 'normalText'    
                        },

                        {
                            style: 'tableExample',
                            table: {
                                widths: [100, '*', 200, '*'],
                                body: [
                                        [{text:'Firma de entregado por almacén', style: 'normalText', bold: true, 	alignment: 'center'}, {text: 'Firma del técnico', style: 'normalText', bold: true, 	alignment: 'center'}, {text: 'Firma del Coordinador de QHSE', style: 'normalText', bold: true, 	alignment: 'center'}, {text: 'Firma de recibido por almacén', style: 'normalText', bold: true, 	alignment: 'center'}],
                                        ['\n\n', '', '', '']
                                    ]}, 
                                    layout: {
                                    fillColor: function (rowIndex) {
                                    return (rowIndex === 0) ? '#CCCCCC' : null;
                                    }
                                },
                        }
                    ],
                    footer: function(currentPage, pageCount) {
                        return {
                            text: 'Empresas que pertenecen a la misma línea de negocio y se encuentran dentro de GRUPO SALVACON: \nSALVACON SC, VND GROUP SA DE CV y FONTALVO  CASTILLO CONSULTANCY GROUP HOLDING SA DE CV.',
                            style: 'normalText', bold: true, alignment: 'center'
                        };
                        // {text: `Página ${currentPage} de ${pageCount}`, alignment: 'rigth', fontSize: 8 },
                    },
                };

                pdfMake.createPdf(this.groupPdf).getBlob((blob) => {
                    const blobUrl = URL.createObjectURL(blob);
                    console.log("PDF generated, Blob URL:", blobUrl); // Ensure this log appears
                    
                    var iframe = document.getElementById('pdfFrame'); // Ensure the iframe has this ID
                    if (iframe) {
                        iframe.src = blobUrl;
                        $('#modal-imprimir').modal('show'); // Open the modal
                        console.log("Modal should be opening...");

                    } else {
                        console.error("No iframe found with ID pdfFrame.");
                    }
                });
            }
        },
        sendEmailBoss: async function(){
            let post_data = {
                MAIL_JEFE: this.tecnico_selected.EMAIL,
                NOMBRE_JEFE: this.tecnico_selected.NOMBRE,                
                PROYECTO: this.nombre_proyecto,
                FECHA_INICIO: this.fecha_inicio,
                FECHA_FIN: this.fecha_fin,
                ARTICULOS: this.eppepc_selected.length
            }
            await axios.post(GLOBAL_APISERVER + "/public/usuarios/asignacion_creada/notificacion_colaborador/zonaepi/",post_data)
            .then(response => {
                console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        title: '¡Excelente!',
                        text: 'Correo enviado',
                        icon: 'success',
                        showConfirmButton: true,
                        textConfirmButton: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            swal.close();
                        }
                    })
                }else{
                    Swal.fire({
                        title: response.data.title,
                        text: response.data.message,
                        icon: 'warning',
                        confirmButtonText: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            swal.close();
                        }
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        },
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
                loadCSS: "./assets/css/style.doc.zona.epi.css",
                base: true,
            });
        },
    },
});