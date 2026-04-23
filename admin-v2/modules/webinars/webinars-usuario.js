axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        modulos: [],
        table:"",
        nombre:"",
        id:"",
        fechas: "",
        hora:"",
        filtros_status: ['creada', 'pagada'],
        sel_filtros_status: "",
        datos_completos: []
    },
    watch: {
        sel_filtros_status: {
            handler(newValue, _oldValue) {

                this.filtrar();
            },
        }
    },
    mounted: function(){
        this.id=id_curso;
        this.busca_usuarios();
        this.obtener_nombre();
        let th = this;  
        $("#datatable-usuarios").on("click", ".eliminar-alumno", function() {
            //let self_input = $(this);
            let usuario = $(this)[0];
            let id_pago = $(usuario).attr("key");
            Swal.fire({
                title: "¿Estás seguro?",
                text: "El alumno se eliminará del curso",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_usuario(id_pago);
                }
            });
        });    
    },
    methods: {
        busca_usuarios:async function() {
            let th = this;
            await axios
                //.get(GLOBAL_APISERVER + '/private/webinars/usuarios/?id='+this.id)
                .get(GLOBAL_APISERVER + '/private/webinars/usuarios/activos/?id='+this.id)
                .then(response => {
                    if (response.data.data) {
                        response.data.data.forEach( function(valor, indice, array) {
                            const nombreCompleto={ NOMBRE_COMPLETO : valor.NOMBRE + " "+ valor.APELLIDO };
                            response.data.data[indice]=Object.assign(response.data.data[indice],nombreCompleto);
                            if(valor.CUPON !== null && valor.CUPON != ""){
                                let cuponJSON = JSON.parse(valor.CUPON);
                                valor.CUPON = cuponJSON;
                            }else{
                                valor.CUPON = {CUPON: "-", TIPO: "-", VALOR: 0};
                            }
                            if(valor.LUGAR_INSCRIPCION == ""){
                                valor.LUGAR_INSCRIPCION = "-";
                            }
                        });
                    } 
                    let modulos = response.data.data;
                    th.modulos = modulos;
                    /*console.log(modulos);*/
                    
                    this.table = $('#datatable-usuarios').DataTable({
                        responsive: true,
                        
                        data: modulos,  
                        columns: [
                            {data: 'NOMBRE_COMPLETO'},
                            {data: 'EMAIL'}, 
                            //{data: 'TELEFONO'},
                            //{data: 'FECHA_NACIMIENTO'},
                            {data: 'STATUS'},
                            {data: 'TIPO_DE_PAGO'},
                            {data: 'CUPON.CUPON'},
                            {data: 'CUPON.VALOR'},
                            {data: 'TOTAL'},
                            {data: 'ID_PAGO'},
                            {data: 'GRUPO_WHATSAPP', render: function(data, type, row, meta){
                                if(data==="1"){
                                    return '<span class="label label-lg font-weight-bold label-success label-inline">Ingresó</span>'; 
                                }else{
                                    return '<span class="label label-lg font-weight-bold label-danger label-inline">No ingresó</span>'; 
                                }
                            }},
                            {data: 'LUGAR_INSCRIPCION'},
                            {data: 'MODALIDAD_ASISTENCIA'},
                            {data: 'FECHA_ACTUALIZACION',   className: "dt-center", render: function(data, type, row, meta){
                                return moment(data).format('MM/DD/YYYY HH:mm:ss');
                            }},
                            {data: 'ID', width:"5%"}
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'excelHtml5',
                            'csvHtml5',
                            'pdfHtml5',
                        ],
                        order: [],
                        pageLength: 50,
                        language: {

                            processing:     "Procesando...",
                            search:         "Buscar",
                            lengthMenu:     "Mostrar _MENU_ registros",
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
                        columnDefs: [
                            {
                            targets: -1,
                            orderable: false,
                            render: function(data, type, full, meta) { 
                                return `<a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-alumno" 
                                        key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar alumno">
                                        <i class="fas fa-trash"></i>
                                        </a>`
                                        ;
                            }
                        }
                        ]
                    });

                    this.datos_completos = this.table.data();

 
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
                    
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        obtener_nombre: function(){
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/nombre/?id='+this.id
                )
            .then(response => {
                val_nombre = response.data.data.NOMBRE;
                val_hora = response.data.data.HORA_INICIO;
                this.hora=val_hora.substr(0,5);
                this.nombre=val_nombre;
                this.fechas = response.data.data.FECHA_INICIO;
                this.fechas = this.fechas.substr(0,10).split('-').reverse().join('/');
            })
            .catch(function (error) {
                console.log(error);
            });  
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.busca_modulos();
        },
        
        eliminar_usuario: async function(id) {
            let th = this;
            let put_data = {
                ARCHIVADO: 1,
                ID: id
            }
            await axios.put(GLOBAL_APISERVER + '/private/webinars/usuarios/eliminar/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Usuario eliminado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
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

        filtrar() {
            this.table.clear();
            this.table.rows.add(this.datos_completos);
            let filtro = this.table.data().filter( (item, index) => {
                console.log(this.sel_filtros_status, item.STATUS);
                //filtra por status de pago
                if(this.sel_filtros_status !== '') {
                    if(this.sel_filtros_status == "pagada") {
                        if(item.STATUS !== "pagado" && item.STATUS !== "pagada") {
                            return false;
                        }
                    }
                    else {
                        if (item.STATUS !== this.sel_filtros_status) {
                            return false;
                        }
                    }
    
                }
                return true;
            } );
            this.table.clear();
            this.table.rows.add(filtro).draw();
            //console.log(filtro);
        },
    },
});