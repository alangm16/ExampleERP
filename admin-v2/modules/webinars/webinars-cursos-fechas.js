axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        fechas: [],
        table: '',
        id: null,
        nombre: null,
        fecha_inicio: null,
        fecha_final: null,
        precio: null,
        porcentaje_descuento: null,
        hora_inicio: null,
        hora_final: null,
        id_tabla:null, 
        descripcion:null,
        docente: ""
    },
    computed:
    {
        precio_con_descuento_format: function()
        {
            const costo = this.obtener_numero(this.precio);
            if(costo === null)
            {
                return "--";
            }
            return this.formatear_precio(costo);
        },

        precio_original_format: function()
        {
            const costo = this.obtener_numero(this.precio);
            if(costo === null)
            {
                return "--";
            }
            const descuento = parseFloat(this.porcentaje_descuento);
            if(isNaN(descuento) || descuento <= 0 || descuento >= 100)
            {
                return this.formatear_precio(costo);
            }
            const original = costo / (1 - (descuento / 100));
            return this.formatear_precio(original);
        },

        mostrar_vista_previa: function()
        {
            const valor = parseFloat(this.porcentaje_descuento);
            return !isNaN(valor) && valor > 0;
        }
    },
    mounted:function(){
         //init will execute at pageload
         this.id = id;

         if(id){
            this.obtener_nombre();
            this.obtener_fechas();
        }
        $('#periodo_curso').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
        });
        
    },
    methods:{
        obtener_numero: function(_valor)
        {
            if(_valor === undefined || _valor === null || _valor === "")
            {
                return null;
            }
            const texto = _valor.toString().replace(/[^0-9.,-]/g, "").replace(/,/g, "");
            const numero = parseFloat(texto);
            if(isNaN(numero))
            {
                return null;
            }
            return numero;
        },
        formatear_precio: function(_valor)
        {
            const numero = this.obtener_numero(_valor);
            if(numero === null)
            {
                return "--";
            }
            return numero.toLocaleString('es-MX', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        },
        validar_porcentaje_descuento: function(){
            if(this.porcentaje_descuento === null || this.porcentaje_descuento === ""){
                return true;
            }

            const valor = parseFloat(this.porcentaje_descuento);
            if(isNaN(valor) || valor < 0 || valor > 100){
                toastr.warning("El porcentaje de descuento debe estar entre 0 y 100.");
                return false;
            }

            this.porcentaje_descuento = valor;
            return true;
        },
        insertar_fecha: async function(){
            if(!this.validar_porcentaje_descuento()){
                return;
            }
            let post_data = {
            	ID_WEBINAR: this.id,
            	COSTO: this.precio,
                FECHA_INICIO: this.fecha_inicio,
                FECHA_FINAL: this.fecha_final,
                HORA_INICIO:this.hora_inicio,
                HORA_FINAL:this.hora_final,
                DESCRIPCION: this.descripcion,
                DOCENTE: this.docente,
                PORCENTAJE_DESCUENTO: this.porcentaje_descuento
            }
            await axios.post(GLOBAL_APISERVER + '/private/webinars/fecha/', post_data
            	).then(function(response) {
            	if (response.data.response == "success") {
                    Swal.fire({
                        text: "Fecha Agregada Correctamente",
                        icon: 'success',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                    })
                }
                else{
                   toastr.error(response.data.message);
                }
            })
            .catch(function(error){
            });
        }, 
        obtener_nombre: function(){
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/curso/?id='+this.id
            )
            .then(response => {
                val_nombre = response.data.data.NOMBRE;
                this.nombre=val_nombre;
            })
            .catch(function (error) {
            });  
        },
        obtener_curso_fecha: function(){
            axios
            .get(
                GLOBAL_APISERVER + '/private/webinars/nombre/?id='+this.id_tabla
            )
            .then(response => {
                // Formatear fechas para inputs tipo date (YYYY-MM-DD)
                let fechaInicio = response.data.data.FECHA_INICIO;
                let fechaFinal = response.data.data.FECHA_FINAL;
                
                // Si las fechas vienen en formato completo (con hora), extraer solo la fecha
                if (fechaInicio && fechaInicio.includes(' ')) 
                {
                    fechaInicio = fechaInicio.split(' ')[0];
                }
                if (fechaFinal && fechaFinal.includes(' ')) 
                {
                    fechaFinal = fechaFinal.split(' ')[0];
                }
                
                this.fecha_inicio = fechaInicio;
                this.fecha_final = fechaFinal;
                this.precio = response.data.data.COSTO;
                this.porcentaje_descuento = response.data.data.PORCENTAJE_DESCUENTO;
                this.hora_inicio = response.data.data.HORA_INICIO;
                this.hora_final = response.data.data.HORA_FINAL;
                this.descripcion = response.data.data.DESCRIPCION;
                this.docente = response.data.data.DOCENTE;
                
                // Abrir el modal después de cargar los datos
                $("#modal-editar-fecha").modal("show");
            })
            .catch(function (error) {
                toastr.error('Error al cargar los datos del curso');
            });  
        },
        obtener_fechas:function() {
                axios
                .get(GLOBAL_APISERVER + '/private/webinars/fechas/?id='+this.id)
                .then(response => { 
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let { data: fechas = [] } = response.data;

                    const toTS = (s) =>
                    {
                        if (!s) return Number.NaN;
                        const d = s.substr(0,10);
                        const [y,m,day] = d.split('-').map(Number);
                        if (!y || !m || !day) return Number.NaN;
                        return new Date(y, m - 1, day).getTime();
                    };

                    const tsEfectivo = (f) =>
                    {
                        const ini = toTS(f.FECHA_INICIO);
                        if (Number.isFinite(ini)) return ini;
                        const fin = toTS(f.FECHA_FINAL);
                        return Number.isFinite(fin) ? fin : Number.NEGATIVE_INFINITY;
                    };
                    fechas.sort((a, b) => tsEfectivo(b) - tsEfectivo(a));

                    for (let i = 0; i < fechas.length; i++)
                    {
                        if (fechas[i].FECHA_INICIO) fechas[i].FECHA_INICIO = fechas[i].FECHA_INICIO.substr(0,10).split('-').reverse().join('/');
                        if (fechas[i].FECHA_FINAL)  fechas[i].FECHA_FINAL  = fechas[i].FECHA_FINAL.substr(0,10).split('-').reverse().join('/');
                    }
                    this.fechas=fechas;
                    this.crear_tabla(fechas);

                })
                .catch(function (error) {
                    console.log(error);
                })
                /*  console.log(this.id); */
        }, 
        btn_agregar_fecha: function () {
                // Limpiar campos antes de abrir el modal
                this.fecha_inicio = null;
                this.fecha_final = null;
                this.precio = null;
                this.porcentaje_descuento = null;
                this.hora_inicio = null;
                this.hora_final = null;
                this.descripcion = null;
                this.docente = "";
                $("#modal-agregar-fecha").modal("show");
        },
        btn_editar_fecha: function () {
              this.obtener_curso_fecha();
        },
        editar_fecha: async function(){
            if(!this.validar_porcentaje_descuento()){
                return;
            }
            let put_data = {
                ID: this.id_tabla,
                FECHA_INICIO: this.fecha_inicio,
                FECHA_FINAL: this.fecha_final,
                COSTO: this.precio,
                PORCENTAJE_DESCUENTO: this.porcentaje_descuento,
                HORA_INICIO:this.hora_inicio,
                HORA_FINAL:this.hora_final,
                DESCRIPCION: this.descripcion,
                DOCENTE: this.docente
            }
            await axios.put(GLOBAL_APISERVER + '/private/webinars/curso/fecha/', put_data
                ).then(function(response) 
                {
                    if(response.data.response === "success")
                    {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Datos actualizados correctamente",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed)
                            {
                                location.reload();
                            }
                            else
                            {
                                location.reload();
                            }
                        })
                    }
                    else
                    {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                });
        },
        limpiar_campos: function(){
            this.fecha_inicio = "";
            this.fecha_final = "";
            this.precio = "";
            this.porcentaje_descuento = "";
            this.hora_inicio = "";
            this.hora_final = "";
            this.descripcion = "";
            this.id_tabla = null;
            this.docente = "";
        },
        crear_tabla: function(fechas) {
            let th= this;
            this.table = $('#datatable-fechas').DataTable({
                dom: ' <"d-flex justify-content-between"fl>rt<"d-flex justify-content-between"ip>',
                responsive: true,
                data: fechas,
                columns: [  
                {data: 'NOMBRE'},
                {data: 'DESCRIPCION'},
                { data: 'DOCENTE' },
                {data: 'COSTO', render: $.fn.dataTable.render.number( ',', '.', 2, '$' )},
                {data: 'PORCENTAJE_DESCUENTO', render: function(value){ return value !== null && value !== undefined && value !== "" ? value + '%' : '--'; }},
                {data: 'FECHA_INICIO'},
                {data: 'FECHA_FINAL'},
                {data: 'ID'}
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
                    infoEmpty:      "No se encontraron Webimar",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros",
                    emptyTable:     "No se encontraron registros",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                columnDefs: [
                {
                    targets: 7,
                    orderable: false,
                    render: function(data, type, full, meta) { 
                        return `
                        <div class="dropdown">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton${data}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton${data}">
                                <a class="dropdown-item" href="#" onclick="app.id_tabla=${data}; app.btn_editar_fecha(); $('.dropdown-menu').removeClass('show'); return false;">
                                     Editar fecha
                                 </a>
                                <a class="dropdown-item" href="./?view=webinars-usuario&menu=webinars-usuario&id_curso=${data}">
                                    Usuarios inscritos
                                </a>
                                <a class="dropdown-item" href="./?view=webinars-cursos-documentos&menu=webinars-cursos-documentos&id_curso=${data}">
                                    Ver recursos
                                </a>
                                <a class="dropdown-item" href="./?view=webinars-curso-clase&menu=webinars-curso-clase&id_curso=${data}">
                                    Ver clases
                                </a>
                                <a class="dropdown-item" href="#" onclick="Swal.fire({title: '¿Estás seguro de duplicar esta fecha?', text: 'Se copiarán las clases asignadas', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí, deseo duplicar', confirmButtonColor: '2B78C0', cancelButtonText: 'Cancelar', cancelButtonColor: '#C82333'}).then(function(result) { if (result.value) { app.duplicar_fecha(${data}); } }); $('.dropdown-menu').removeClass('show'); return false;">
                                    Duplicar fecha
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-danger" href="#" onclick="Swal.fire({title: '¿Estás seguro de eliminarla?', text: 'La fecha ya no estará disponible', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí, deseo eliminarla', confirmButtonColor: '2B78C0', cancelButtonText: 'Cancelar', cancelButtonColor: '#C82333'}).then(function(result) { if (result.value) { app.eliminar_fecha(${data}); } }); $('.dropdown-menu').removeClass('show'); return false;">
                                    Eliminar fecha
                                </a>
                            </div>
                        </div>`;
                            // return `
                            // <form method='POST' action="./?view=webinars-curso&menu=webinars-curso">
                            //     <input name="id_curso" value="${data}" hidden>
                            //     <button type="submit" attr-id="${data}" class="btn btn-sm btn-clean btn-ico boton_editar_curso" title="Editar">\
                            //        <i class="la la-edit" ></i>
                            //     </button>
                            // </form>
                            // `;
                        },
                    }
                    ]
            });
            $("#datatable-fechas_filter,label:first, input:first").css( "width", "300px" );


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
                th.table.button(3).trigger();
            });

            $('#export_pdf').on('click', function(e) {
                e.preventDefault();                
                th.table.button(4).trigger();
            });
            
            // Los botones de editar y eliminar ahora funcionan directamente con onclick
        },
        eliminar_fecha: function(id) {
            let th = this;
            axios.put(GLOBAL_APISERVER + '/private/webinars/eliminar/fecha/?id_fecha=' + id
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Fecha eliminada",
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
            });
        },
        duplicar_fecha: function(id){
            let th = this;
            let fecha = {}
            axios.get(GLOBAL_APISERVER + '/private/webinars/fechas/duplicar/?id_fecha=' + id
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        fecha = response.data.data;
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Fecha duplicada",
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
                    else 
                    {
                        toastr.error(response.data.message);
                    }
            }) 
            .catch(function(error){
            });
        }
    },
})

