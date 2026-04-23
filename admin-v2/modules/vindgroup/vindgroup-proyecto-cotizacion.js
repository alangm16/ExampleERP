axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vacante_a_editar: {},
        table:"",
        nombre:"",
        id:null,
        cotizacion:{}, 
        cotizaciones: [],  
        guardado:"",
        costo: 0 , 
        fecha_limite: "",
        mensaje: "",
        reporte: "",
        fecha: "",
        total: 0,
        proyecto: [],
        mostrarDescargaCostos: false,
        cotizacionesFaltantes: [],
        infoCotizacionProyecto: {},
        costo_total: 0,
        suma_costos_extra: 0
    },
    mounted:async function(){
        let th = this;
        if(id){
            this.id=id;
            this.obtener_proyecto();
            await this.getInfromacionCotiacion();
            this.obtener_costos();
        }
        this.obtener_vacantes();
        $("#datatable-vacantes").on("click", ".eliminar-vacante", function() {
            //let self_input = $(this);
            let vacante = $(this)[0];
            let id = $(vacante).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarla?",
                text: "El costo extra ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, deseo eliminarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                if (result.isConfirmed) {
                    th.eliminar_vacante(id);
                }
            });
        });
        $("#datatable-vacantes").on("click", ".editar-cotizacion", function() {
            let id = $(this).attr("key");
            console.log(id);
            th.obtenercotizacion(id);
        });
    },
    methods: {
        obtenercotizacion:function(_id){
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/cotizacion/?id="+_id)
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    this.cotizacion = response.data.data[0];
                    //ordenar fecha de nacimiento para que sea en formato dd/mm/yyyy
                  /*   let fecha_nacimiento = this.cotizacion.FECHA_NACIMIENTO.split("-");
                    this.cotizacion.FECHA_NACIMIENTO = fecha_nacimiento[2]+"-"+fecha_nacimiento[1]+"-"+fecha_nacimiento[0]; */
                    console.log(th.cotizacion);
                    th.abrir_modal_vacante();
                }).catch(error => {
                    console.log(error);
                });
        },
        guardar_cotizacion: async function () {
            if(this.guardado =="agregar"){
                this.guardar_cotizacion_data();
            }else{
                this.editar_cotizacion();
            }
        },
        guardar_cotizacion_data: async function () {
            if(!this.cotizacion.CONCEPTO) return toastr.error("Escribe un concepto");
            if(!this.cotizacion.DESCRIPCION) return toastr.error("Escribe una descripción");
            post_data = this.cotizacion;
           await axios
            .post(GLOBAL_APISERVER + "/private/pearo/estructura_familiar/?id="+id, post_data)
            .then(response => {  
                console.log(response);              
                if (response.data.error) {
                    toastr.error(response.data.message);
                } else {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "cotizacion creada con éxito",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        if (result.isConfirmed) {
                            //recargar pagina
                            location.reload();
                        }else{
                            location.reload();
                        }
                    })
                }
            }). catch(error => {
                console.log(error);
            }
            );
        },
        editar_cotizacion: async function () {
            if(!this.cotizacion.CONCEPTO) return toastr.error("Escribe un concepto");
            if(!this.cotizacion.DESCRIPCION) return toastr.error("Escribe una descripción");

            put_data = this.cotizacion;
            await  axios
                    .put(GLOBAL_APISERVER + "/private/vindgroup/cotizacion/", put_data)
                    .then(response => {
                        if (response.data.error) {
                            toastr.error(response.data.mensaje);
                        } else {
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "costo extra actualizado con éxito",
                                icon: "success",
                                comfirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }else{
                                    location.reload();   
                                }
                            });
                        }
                    }). catch(error => {
                        console.log(error);
                    });
        },
        abrir_modal_correo: function() {
            $("#modal-correo-cotizacion").modal("show");
        },            
        mandar_correo: function() {
            var fecha = new Date(this.fecha_limite);
            fecha.setDate(fecha.getDate() + 1);
            fecha.innerText = fecha.getDate() + '/' +(fecha.getMonth() + 1) + '/' + fecha.getFullYear();
            var options = { year: 'numeric', month: 'long', day: 'numeric' };
            fecha = fecha.toLocaleDateString("es-ES", options);
            //Convertir objeto de cotizaciones faltantes a string
            let cotizacionesFString = "";
            if(this.cotizacionesFaltantes.length > 0){
                this.cotizacionesFaltantes.forEach(cotizacion => {
                    cotizacionesFString += cotizacion.CONCEPTO + ": " + cotizacion.DESCRIPCION + "<br>";
                });
            }else{
                cotizacionesFString = "Este proyecto no tiene costos extras o todos los costos extras ya han sido cotizados";
            }
            axios
            .get(
                GLOBAL_APISERVER + '/public/usuarios/cotizacion/vindgroup/?id='+this.id+'&fecha_limite='+fecha+'&mensaje='+this.mensaje+'&template=4019428'+'&cotizaciones='+cotizacionesFString
                )
            .then(response => {
                console.log(response);
            if(response.data.response === 'success') {
                swal.fire({
                    title: '¡Correcto!',
                    text: 'Se ha enviado el correo',
                    type: 'success',
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                }).then((result) => {
                    if(result.isConfirmed){
                        location.reload();
                    }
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
            })
            .catch(function (error) {
                console.log(error);
            });            
        },   
        abrir_modal_vacante: function(_tipo) {
            let th = this;
            
            if (_tipo == "agregar") {
                this.cotizacion={};
                this.guardado="agregar";
                $("#modal-nuevo-cotizacion").modal("show");
                $("#modal-nuevo-cotizacion-label").html("Nuevo costo extra");
            } else {
                this.guardado="editar";
                $("#modal-nuevo-cotizacion").modal("show");
                $("#modal-nuevo-cotizacion-label").html("Editar costo extra");
            }
        },
        obtener_proyecto: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/proyecto-cotizador/?id='+this.id
                )
            .then(response => {
               // console.log(response);
                let proyecto = response.data.data[0];
                this.proyecto = proyecto;
                this.nombre = proyecto.NOMBRE;
                

            })

            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_costos: async function() {
            axios
            .get(
                GLOBAL_APISERVER + '/private/vindgroup/obtener_total/?id=' + this.id
                )
            .then(response => {
                this.costo = response.data.data[0].COSTO_WTGS;
                let valor_porcentaje = Number(this.infoCotizacionProyecto.SUBTOTAL) * (Number(this.infoCotizacionProyecto.MARGEN) / 100);
                let total_con_margen = Number(this.costo) + Number(valor_porcentaje);
                this.costo_total = total_con_margen;
              console.log(this.costo);
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_vacantes:function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/obtener_cotizaciones/?id='+this.id)
                .then(response => { 
                    //console.log(response);
                    let vistas = response.data.data;
                    this.cotizaciones = response.data.data;
                    let suma = 0;
                    let cotizacionesFaltantes = [];
                    this.verificarCostosCompletos();
                    this.cotizaciones.forEach((item) => {
                        suma += Number(item.COSTO);
                        if(item.COSTO == "0.00"){
                            cotizacionesFaltantes.push({CONCEPTO: item.CONCEPTO, DESCRIPCION: item.DESCRIPCION});
                        }
                    });
                    this.total = suma;
                    this.cotizacionesFaltantes = cotizacionesFaltantes;
                    this.table = $('#datatable-vacantes').DataTable({
                        responsive: true,
                        data: vistas,
                        columns: [
                           // {data: 'NOMBRE_EMPRESA'},
                            {data: 'CONCEPTO'},
                            {data: 'DESCRIPCION'},
                            {data: 'COSTO',
                                render: function (data, type, row) {
                                    if(row.COSTO == null){
                                        return "Sin-asignar";
                                    }else{
                                        return row.COSTO;
                                    }
                                },
                            },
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
                                    return `<a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2  
                                            editar-cotizacion" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar costo extra">
                                            <i class="fas fa-edit"></i>
                                            </a>
                                            </a>
                                            <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-vacante" 
                                            key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar costo extra">
                                            <i class="fas fa-trash"></i>
                                            </a>
                                            `;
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
        eliminar_vacante: async function(id) {
            //let th = this;
            let put_data = {
                "ID_cotizacion": id,
                "ARCHIVADO": 1
            }
            await axios.put(GLOBAL_APISERVER + '/private/pearo/cotizacion_eliminar/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "costo extra eliminado correctamente",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then((result) => {
                            if (result.isConfirmed) 
                                location.reload();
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
        modal_cotizacion_reporte: async function(){
            let th = this;
            this.reporte = "";
            moment.locale("es-MX")
            this.fecha = moment().format("DD-MMMM-YYYY");
            let fecha_inicio = moment(this.proyecto.FECHA_INICIO).format("DD-MMMM-YYYY");
            let fecha_fin = moment(this.proyecto.FECHA_FIN).format("DD-MMMM-YYYY");
            let valor_porcentaje = Number(this.infoCotizacionProyecto.SUBTOTAL) * (Number(this.infoCotizacionProyecto.MARGEN) / 100);
            let subtotal_margen = Number(this.infoCotizacionProyecto.SUBTOTAL) + Number(valor_porcentaje);
            let total_con_margen = Number(this.costo) + Number(valor_porcentaje);
            let reporte = `
            <div class="reporte">
                <div class="row header-logo">
                    <div class="header-img"><img src="./assets/images/logo.png" alt=""></div>
                    <div class="header-title">PROPUESTA DE PROYECTO</div>
                    <div class="header-empresa">${th.proyecto.CLIENTE}</div>
                </div>
                <br>
                <div class="titulo-cliente">A quien corresponda:</div>
                <div class="texto-f">La presente cotización corresponde al servicio: <strong>${th.proyecto.SERVICIO}</strong> de la categoría <strong>${th.proyecto.CATEGORIA}</strong>, registrado en el proyecto con nombre: <strong>${th.nombre}</strong> y código: <strong>${th.proyecto.CODIGO}</strong> con fecha ${th.fecha}.</div>
                <div class="texto-f">Servicio a iniciar el día <strong>${fecha_inicio}</strong> y a terminar el día <strong>${fecha_fin}</strong>, el cual se realizará en el parque con nombre <strong>${th.proyecto.PARQUE}</strong>, teniendo un total de ${th.infoCotizacionProyecto.WTGS} WTGS.</div>
                <div class="texto-f">El servicio lo realizará la empresa ${th.infoCotizacionProyecto.EMPRESA}, siendo el encargado el ${th.proyecto.ENCARGADO_PUESTO} <strong>${th.proyecto.ENCARGADO_NOMBRE}</strong>.</div>
                <div class="texto-f">El tipo de cotización es por: <strong>${th.infoCotizacionProyecto.COTIZACION}</strong>, desglosando los costos a continuación:</div>
                <table class="tabla-estilo">
                    <tr>
                        <th class="background actividadesm" colspan="2">CONCEPTO</th>
                        <th class="background actividadesm">COSTO</th>
                    </tr>
                    `;
                    if(th.infoCotizacionProyecto.COTIZACION == "WTG"){
                        reporte += `
                        <tr>
                            <td class="espacio" colspan="2">Costo por WTG</td>
                            <td class="espacio">$ ${th.infoCotizacionProyecto.COSTO_WTG}</td>
                        </tr>
                        <tr>
                            <th class="espacio total" colspan="2">Subtotal X WTG</th>
                            <th class="espacio total">$ ${subtotal_margen}</th>
                        </tr>
                        `;
                    }else{
                        reporte += `
                        <tr>
                            <td class="espacio" colspan="2">Costo hora hombre</td>
                            <td class="espacio">$ ${th.infoCotizacionProyecto.COSTO_HORA}</td>
                        </tr>
                        <tr>
                            <td class="espacio" colspan="2">Número de técnicos</td>
                            <td class="espacio">${th.infoCotizacionProyecto.NUM_TECNICOS}</td>
                        </tr>
                        <tr>
                            <th class="espacio total" colspan="2">Subtotal X horas</th>
                            <th class="espacio total">$ ${subtotal_margen}</th>
                        </tr>
                        `;
                    }
                    if(typeof(this.cotizaciones) == 'undefined'){}else{
                        th.cotizaciones.forEach((cotiz) => {
                            reporte += `
                                <tr>
                                    <td class="espacio" colspan="2">${cotiz.CONCEPTO}: ${cotiz.DESCRIPCION}</td>
                                    <td class="espacio">$ ${cotiz.COSTO}</td>
                                </tr>
                            `;
                        });
                        reporte += `
                        <tr>
                            <th class="espacio total" colspan="2">Total costos extras</th>
                            <th class="espacio total">$ ${th.suma_costos_extra}</th>
                        </tr>
                        `;
                    }
                    reporte += `
                    <tr>
                        <th class="espacio total" colspan="2">Cotización de proyecto en total</th>
                        <th class="espacio total">$ ${total_con_margen}</th>
                    </tr>
                    `;
                    if(th.infoCotizacionProyecto.COTIZACION == "WTG"){
                    reporte += `
                    <tr>
                        <th class="espacio total" colspan="2">Cotización de proyecto X horas</th>
                        <th class="espacio total">$ ${th.proyecto.COTIZACION_INVERSA}</th>
                    </tr>
                    `;
                    }else{
                    reporte += `
                    <tr>
                        <th class="espacio total" colspan="2">Cotización de proyecto X WTG</th>
                        <th class="espacio total">$ ${th.proyecto.COTIZACION_INVERSA}</th>
                    </tr>
                    `;
                    }
                    reporte += `
                </table>
                <div class="texto-f">SALVACON tiene la certeza de que la estrategia
                propuesta realizará la reducción de cargas
                administrativas y contingencias legales,
                manteniendo al 100 por ciento la deducibilidad
                del costo de los servicios, así como también se
                reducen costos fijos y de capacitación.</div>
                <div class="texto-f">Sinceramente, esperamos que nos considerará
                un socio a largo plazo y nos permita ingresar en
                una relación mutuamente beneficiosa.
                Estamos dispuestos a contestar cualquier pregunta
                que tenga y esperamos conversar sobre esta
                oportunidad más adelante.</div>
                <div class="texto-f">Después de recibir este documento, se deben
                realizar los siguientes pasos para llegar al final
                del acuerdo.</div>
                <div class="texto-f">
                    &nbsp;&nbsp;&nbsp;&nbsp;• Presentación de preguntas/sugerencias<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;• Contrapropuesta o aprobación por USTED<br>
                    &nbsp;&nbsp;&nbsp;&nbsp;• Negociación de aranceles, términos, cláusulas
                y condiciones</div>
                <div class="texto-f">Declaramos que esta oferta es vinculante y está
                libre de errores u omisiones. Se ha puesto la debida
                atención para asegurar el cumplimiento de sus
                requerimientos y situación particular. Acordamos
                mantener nuestra propuesta abierta para su
                aceptación.</div>
            </div>
            `;
        this.reporte = reporte;
        $('#modal-imprimir-cotizacion').modal('show');
        },
        print_comprobante: function () {
            $('#reporte').printThis({
                debug : false,
                importCSS: false,
                importStyle: true,
                style: '@page { size: Letter  portrait; }',
               /*  loadCSS: "./assets/css/style.bundle.css",   */
                base: true,
            });
        },
        verificarCostosCompletos: function(){
            if(typeof(this.cotizaciones) == 'undefined'){
                this.mostrarDescargaCostos = true;
            }else{
                let suma = 0;
                let arrCotizaciones = [];
                this.cotizaciones.forEach((cotizacion) => {
                    suma += Number(cotizacion.COSTO);
                    if(cotizacion.COSTO != "0.00"){
                        arrCotizaciones.push(true);
                    }
                    this.suma_costos_extra = suma;
                });
                if(this.cotizaciones.length == arrCotizaciones.length){
                    this.mostrarDescargaCostos = true;
                }else{
                    this.mostrarDescargaCostos = false;
                }
            }
        },
        getInfromacionCotiacion: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/get/informacion/proyecto_cotizacion/?id="+this.id)
            .then(response => {
                this.infoCotizacionProyecto = response.data.data[0];
            }).catch(error => {
                console.log(error);
            });
        },
        //Formato almacenado para Requisiciones del departamento de Compras
        // modal_cotizacion_reporte: function(){
        //     let th = this;
        //     this.reporte = "";
        //     moment.locale("es-MX")
        //     this.fecha = moment().format("DD-MMMM-YYYY");
        //     let reporte = `
        //     <div class="reporte">
        //         <table>
        //             <tr>
        //                 <th  rowspan="4"> <img src="./assets/images/logo.png" alt=""></th>
        //                 <th rowspan="2" colspan="2" class="title">REPORTE DE COTIZACIÓN</th>
        //                 <td class="restrictions">Código: F7-P-25-VND</td>
                    
        //             </tr>
        //             <tr>
        //                 <td class="restrictions">Versión: 00</td>
                    
        //             </tr>
        //             <tr>
        //                 <td rowspan="2" colspan="2" class="title">${th.nombre}</td>
        //                 <td class="restrictions">Actualización: 09-12-2021</td>  
        //             </tr>
        //             <tr>
        //                 <td class="restrictions">Página 1 de 1</td>
        //             </tr>  
        //         </table>
        //         <br>
        //         <br>
        //         <table>
        //             <tr> 
        //                 <th colspan="2" class="left">Fecha de cotización:</th>
        //                 <td colspan="2" class="campo">${th.fecha}</td>
        //             </tr>
        //             <tr> 
        //                 <th class="left">Nombre del parque:</th>
        //                 <td class="campo">${th.proyecto.PARQUE}</td>
        //                 <th class="left" >Tipo de servicio:</th>
        //                 <td class="campo">${th.proyecto.SERVICIO}</td>
        //             </tr>
        //             <tr> 
        //                 <th class="left">Categoria:</th>
        //                 <td class="campo">${th.proyecto.CATEGORIA}</td>
        //                 <th class="left">Cliente:</th>
        //                 <td class="campo">${th.proyecto.CLIENTE}</td>
        //             </tr>
        //             <tr> 
        //                 <th class="left" >Nombre de encargado:</th>
        //                 <td class="campo">${th.proyecto.ENCARGADO_NOMBRE}</td>
        //                 <th class="left">Puesto de encargado:</th>
        //                 <td class="campo">${th.proyecto.ENCARGADO_PUESTO}</td>
        //             </tr>
        //             <tr> 
        //                 <th class="left">Código:</th>
        //                 <td class="campo">${th.proyecto.CODIGO}</td>
        //                 <th class="left" >WTGS:</th>
        //                 <td class="campo">${th.proyecto.WTGS}</td>
        //             </tr>
        //         </table>
        //         <table>
        //             <tr>
        //                 <th class="background actividadesm">CONCEPTO</th>
        //                 <th class="background actividadesM">DESCRIPCION</th>
        //                 <th class="background actividadesm">COSTO</th>
        //             </tr>
        //             `;
        //             th.cotizaciones.forEach((cotiz) => {
        //                 reporte += `
        //                     <tr>
        //                         <td class="espacio">${cotiz.CONCEPTO}</td>
        //                         <td class="espacio">${cotiz.DESCRIPCION}</td>
        //                         <td class="espacio">$ ${cotiz.COSTO}</td>
        //                     </tr>
        //                 `;
        //             });
        //             reporte += `
        //             <tr>
        //                 <td class="espacio"></td>
        //                 <td class="espacio total">Total</td>
        //                 <td class="espacio total">$ ${th.total}</td>
        //             </tr>
        //         </table>
        //     </div>
        //     `;
        // this.reporte = reporte;
        // $('#modal-imprimir-cotizacion').modal('show');
        // },
    },
});