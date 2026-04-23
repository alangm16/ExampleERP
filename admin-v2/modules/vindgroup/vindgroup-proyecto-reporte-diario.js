axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests



var app = new Vue({
    el: '#vue-content',
    data: {
      id: null,
      proyecto: {},
      fecha: "",
      firma: "",
      fecha_datepicker: "",      
      fecha_act: "",
      hora_actual: "",
      actividades: [],
      tecnicosview: [],
      table: "",
      tablet: "",
      tecnicos: 0,
      tecnicos_reporte: "",
      i: 0,
      reporte: "",
      supervisor:{},
      acreditado:{},
      actualizar_actividad: {}, 
      repo: GLOBAL_REPOSERVER + '/public/',
      actividadesProyectoSelect: [],
      aregeneradoresProject: [],
      op_concepto: {selected: ''},
      op_aerogenerador: {selected: ''},
      hora_inicioN: "",
      hora_finN: "",
      comentarioN: "",
      conceptoN: "",
      conceptoStandN: "",
      hora_inicioStN: "",
      hora_finStN: "",
      motivoStandN: "",
      comidaRepetida: false,
      llegadaRepetida: false,
      salidaRepetida: false,
      showSelectAero: true,
      //actualizar_actividadActividad: {},
      //actualizar_actividadBitacora: {},
      actividadID: null,
      reporteFirmado: true,
      reporteNoFirmado: true,
      lider: "",
      idparque: "",
      //
      agregar_actividad: null,
      es_bitacora: true,
      es_hora_standby: false,
      logo_empresa: "",
      existe_logo: false,
      usableData: [],
      horasEfectivasTrabajadas: "00:00",
      idContratista: null,
    },
    mounted: async function() {
        let th = this;
        if(id) {
            this.id = id;
        }
       await this.obtener_proyecto();
        this.fecha_actual();
        await this.obtener_actividades();
        this.obtener_tecnicos();
        $("#clevercloud-loading").hide();
        // $('#tecnicos-día').on("click", ".CheckboxLider", function () {
        //     checked = $(".CheckedLider:checked").length;
        //     if(checked >1){               
        //     }
        //     if(checked =1){
        //     console.log("");
        //         Swal.fire({
        //         title: "Atención",
        //         text: "¿Esta seguro de asignar Técnico Líder?",
        //         icon: "warning",
        //         showCancelButton: true,
        //         confirmButtonText: "SI",
        //         confirmButtonColor: "2B78C0",
        //         cancelButtonText: "NO",
        //         cancelButtonColor: "#C82333",
        //     }).then(function(res) {
        //         console.log(res);
        //         console.log("tecnicos despues de chec",this.tecnicosview);
        //         // if (res.value) {
        //         // th.actualizar_lider();
        //         // checked = 0;
        //         // location.reload();
        //         // }else{
        //         // location.reload();    
        //         // }
        //     });  
        //     }        
        // });
        $('#datepicker').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
        });    
        //Horas stand-by
        $("#datatable-actividades").on("click", ".editar-actividad", function() {
            let self_input = $(this);
            let act = $(this)[0];
            let id = $(act).attr("key");
            th.modalActividad('editar','standby',id);
        });
        $("#tecnicos-día").on("click", ".change_status_tecnico", function() {
            let self_input = $(this);
            let act = $(this)[0];
            let fechaf = $(act).attr("key1");
            let idtec = $(act).attr("key");
            Swal.fire({
                title: "¿Estás seguro?",
                text: "El estado del técnico se modificará",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo modificarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.change_status_tecnico(idtec,fechaf);
                }
            });

        });
        $("#datatable-actividades").on("click", ".eliminar-actividad", function() {
            let self_input = $(this);
            let act = $(this)[0];
            let id = $(act).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarla?",
                text: "La actividad ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_actividad(id);
                }
            });
        });
        //Actividades bitacora
        $("#datatable-actividades").on("click", ".editar-actividades", function() {
            let self_input = $(this);
            let act = $(this)[0];
            let id = $(act).attr("key");
            th.modalActividad('editar','bitacora',id);
        });
        $("#datatable-actividades").on("click", ".eliminar-actividades", function() {
            let self_input = $(this);
            let act = $(this)[0];
            let id = $(act).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarla?",
                text: "La actividad ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_actividad_actividad_bitacora(id);
                }
            });
        });
        
        //Actividades diarias
        $("#datatable-actividades").on("click", ".editar-actividades1", function() {
            let self_input = $(this);
            let act = $(this)[0];
            let id = $(act).attr("key");
            th.modalActividad('editar','actividad',id);
        });
        $("#datatable-actividades").on("click", ".eliminar-actividades1", function() {
            let self_input = $(this);
            let act = $(this)[0];
            let id = $(act).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarla?",
                text: "La actividad ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_actividad_actividad(id);
                }
            });
        });
        
    },
    methods: {         
        modal_reporte: async function() {
            let th = this;
            await this.obtener_tecnicos();
            this.reporte = "";
            let today = new Date();
            let hoy = today.toLocaleDateString();
            
            // Configuración del límite de horas diarias según la fecha
            let limiteHorasDiarias;
            let fechaReporte = new Date(th.fecha);
            let fechaLimite = new Date('2025-09-01'); // Fecha específica: 1 de enero de 2025
            
            // Resetear las horas para comparar solo la fecha (sin tiempo)
            fechaReporte.setHours(0, 0, 0, 0);
            fechaLimite.setHours(0, 0, 0, 0);
            
            if (fechaReporte < fechaLimite) 
            {
                // Registros anteriores al 1 de enero de 2025: 9.5 horas (570 minutos)
                limiteHorasDiarias = 570;
            } 
            else 
            {
                // Registros del 1 de enero de 2025 y futuros: 9.6 horas (576 minutos)
                limiteHorasDiarias = 576;
            }
            
            
            if(!th.actividades) return toastr.error("Sin actividades") 
            let data =[]
            for(let i = 0; i < th.actividades.length; i++) {
                data.push(th.actividades[i].NOMBRE);
            }
            let wtg_s = data.filter((item,index)=>{
                return data.indexOf(item) === index;
              })
             let indice = wtg_s.indexOf("")
             indice != -1 ? wtg_s.splice(indice, 1) : null;
             let indice2 = wtg_s.indexOf("Stand By")
             indice2 != -1 ? wtg_s.splice(indice2, 1) : null;
            let wtg = wtg_s.join(",");
            let reporte = `
        <div class="reporte" style="font-family: 'Arial Narrow', Arial, sans-serif;">
        <table>
            <tr>
                <th  rowspan="4"> <img style="width:70px; aspect-ratio: 1/1; object-fit: contain;" src="${this.logo_empresa}" alt=""></th>
                <th rowspan="2" colspan="2" class="title"> SISTEMA DE GESTIÓN INTEGRAL</th>
                <td class="restrictions">Código: F1-GS-MAL-CO-02</td>
               
            </tr>
            <tr>
                <td class="restrictions">Versión: 00</td>
               
            </tr>
            <tr>
                <td rowspan="2" colspan="2" class="title">Orden de trabajo y descripción de actividades diarias</td>
                <td class="restrictions">Actualización: 13/04/2023</td>  
            </tr>
            <tr>
               <td class="restrictions">Página 1 de 1</td>
            </tr>
            <tr>
                <td class="restrictions" colspan="5">Este documento contiene información privada y no puede ser duplicado, modificado o divulgado a terceros sin el consentimiento escrito de Grupo Salvacon. La única copia controlada de este documento está en el Sistema de Gestión Integral de las empresas que lo conforman.</td>
            </tr>  
        </table>
        <br>
        <table>
            <tr> 
                <th class="left" >Nombre del proyecto:</th>
                <td colspan="3" class="campo">${th.proyecto.NOMBRE}</td>
            </tr>
            <tr> 
                <th class="left">Fecha de reporte:</th>
                <td class="campo">${th.fecha}</td>
                <th class="left">Nombre del parque:</th>
                <td class="campo">${th.proyecto.PARQUE}</td>
            </tr>
            <tr> 
                <th class="left" >Tipo de servicio:</th>
                <td class="campo">${th.proyecto.SERVICIO}</td>
                <th class="left">Nombre de WTG's</th>
                <td class="campo">${wtg}</td>
            </tr>
            <tr>
                <th class="left">Jefe de equipo:</th>
                <td class="espacio">${th.acreditado.NOMBRE}</td>
                <th class="left">Supervisor:</th>
                <td class="espacio">${th.proyecto.SUPERVISOR_NOMBRE}</td>
            </tr>
        </table>
        <br>
        <table>
            <tr>
                <th class="background">HORA INICIO</th>
                <th class="background">HORA FIN</th>
                <th class="background actividades">ACTIVIDADES REALIZADAS
                </th>
                <th class="restrictions background wtg">
                WTG
                </th>
                <th class="restrictions background">
                HRS. <br> EFECTIVAS <br>
                TRABAJADAS 
                </th>
                <th class="restrictions background horas">HRS. EXTRA </th>
                <th class="restrictions background horas">HRS. STAND BY MOTIVO 1 POR CLIMA </th>
                <th class="restrictions background horas">HRS. STAND BY MOTIVO 2 POR CLIENTE </th>
            </tr>
            `;
            let horas_totales = 0;
            let horas_efectivasSuma = 0;
            let horas_extra_totales = 0;
            let horas_totales_standby = 0;
            let horas_totales_standby_2 = 0;
            this.actividades.forEach( actividad =>{

                    const { HORA_FIN , HORA_INICIO } = actividad;
                    let horas_efectivas = this.RestaHorasNumerico( HORA_FIN , HORA_INICIO );
                    let horas_extras = 0;

                    if( actividad.ACTIVO != 0 ){   
                        // LÓGICA DE CÁLCULO DE HORAS EFECTIVAS Y EXTRA
                        // Límite diario dinámico según fecha: ${limiteHorasDiarias} minutos (${limiteHorasDiarias/60} horas)
                        // Después de este límite, las horas se consideran "extra"
                        // validar si se cuentan o no las horas de comida y Stand by
                        if ( actividad.ACTIVIDAD != "Hora de comida " ) {
                            if ( horas_totales >= limiteHorasDiarias ) {                        
                                if ( !actividad.HORA_STAND ) {
                                    horas_extras = horas_efectivas;
                                    horas_efectivas = 0;
                                }                        
                            } else {
                                if ( ( horas_efectivas + horas_totales ) >= limiteHorasDiarias ) {
                                    const diferencia = limiteHorasDiarias - horas_totales;
                                    actividad.HORA_STAND == true ? horas_extras += 0 : horas_extras += ( horas_efectivas - diferencia );
                                    horas_efectivas -= horas_extras;                            
                                } 
                                horas_totales += horas_efectivas;
                            }
                            horas_extra_totales += horas_extras;
                        }
                        horas_extras = this.TimeFormNumber( horas_extras );
                        
                        if( actividad.HORA_STAND ) {

                            if( actividad.MOTIVO == 1 ) {

                                horas_totales_standby += horas_efectivas;
                                horas_efectivas = this.TimeFormNumber( horas_efectivas );
                                reporte += `
                                <tr>
                                <td class="espacio">${actividad.HORA_INICIO}</td>
                                <td class="espacio">${actividad.HORA_FIN}</td>
                                <td class="espacio">${actividad.ACTIVIDAD}</td>
                                <td class="espacio">${actividad.NOMBRE}</td>
                                <td class="espacio"></td>
                                <td class="espacio">${horas_extras}</td>
                                <td class="espacio">${horas_efectivas}</td>
                                <td class="espacio"></td>
                                </tr>`;

                            } else if( actividad.MOTIVO == 2 ) {

                                horas_totales_standby_2 += horas_efectivas;
                                horas_efectivas = this.TimeFormNumber( horas_efectivas );
                                reporte += `
                                <tr>
                                <td class="espacio">${actividad.HORA_INICIO}</td>
                                <td class="espacio">${actividad.HORA_FIN}</td>
                                <td class="espacio actividades">${actividad.ACTIVIDAD}</td>
                                <td class="espacio">${actividad.NOMBRE}</td>
                                <td class="espacio"></td>
                                <td class="espacio">${horas_extras}</td>
                                <td class="espacio"></td>
                                <td class="espacio">${horas_efectivas}</td>
                                </tr>`;

                            }
    
                        }else{
                            if(actividad.ACTIVIDAD == "Hora de comida "){

                                reporte += `
                                <tr>
                                <td class="espacio">${actividad.HORA_INICIO}</td>
                                <td class="espacio">${actividad.HORA_FIN}</td>
                                <td class="espacio actividades">${actividad.ACTIVIDAD}</td>
                                <td class="espacio">${actividad.NOMBRE}</td>
                                <td class="espacio"></td>
                                <td class="espacio"></td>
                                <td class="espacio"></td>
                                <td class="espacio"></td>
                                </tr>`;   

                            }else if(actividad.ACTIVIDAD!="Hora de comida "){     

                                horas_efectivasSuma = horas_efectivasSuma + horas_efectivas;
                                horas_efectivas = this.TimeFormNumber( horas_efectivas );

                                if (actividad.COMENTARIOS == "" || actividad.COMENTARIOS == null) {

                                    reporte += `
                                    <tr>
                                    <td class="espacio">${actividad.HORA_INICIO}</td>
                                    <td class="espacio">${actividad.HORA_FIN}</td>
                                    <td class="espacio actividades">${actividad.ACTIVIDAD}</td>
                                    <td class="espacio">${actividad.NOMBRE}</td>
                                    <td class="espacio">${horas_efectivas}</td>
                                    <td class="espacio">${horas_extras}</td>
                                    <td class="espacio"></td>
                                    <td class="espacio"></td>
                                    </tr>`;

                                } else {

                                    reporte += `
                                    <tr>
                                    <td class="espacio">${actividad.HORA_INICIO}</td>
                                    <td class="espacio">${actividad.HORA_FIN}</td>
                                    <td class="espacio actividades">${actividad.ACTIVIDAD} <br> Comentarios: ${actividad.COMENTARIOS}</td>
                                    <td class="espacio">${actividad.NOMBRE}</td>
                                    <td class="espacio">${horas_efectivas}</td>
                                    <td class="espacio">${horas_extras}</td>
                                    <td class="espacio"></td>
                                    <td class="espacio"></td>
                                    </tr>`;
    
                                }
                            }
                        }                    
                    }
                    
            });
            let horas_totales_h_t =  horas_efectivasSuma * th.tecnicos;
            let horas_totales_h_t_extra =  horas_extra_totales * th.tecnicos;
            let horas_totales_h_t_standby = horas_totales_standby * th.tecnicos;
            let horas_totales_h_t_standby_2 = horas_totales_standby_2 * th.tecnicos;

            horas_efectivasSuma = this.TimeFormTotalNumber( horas_efectivasSuma );
            horas_extra_totales = this.TimeFormTotalNumber( horas_extra_totales );
            horas_totales_standby = this.TimeFormTotalNumber( horas_totales_standby );
            horas_totales_standby_2 = this.TimeFormTotalNumber( horas_totales_standby_2 );
            horas_totales_h_t = this.TimeFormTotalNumber( horas_totales_h_t );
            horas_totales_h_t_extra = this.TimeFormTotalNumber( horas_totales_h_t_extra );
            horas_totales_h_t_standby = this.TimeFormTotalNumber( horas_totales_h_t_standby );
            horas_totales_h_t_standby_2 = this.TimeFormTotalNumber( horas_totales_h_t_standby_2 );

            reporte += `
            <tr>
                <th># técnicos</td>
                <th rowspan="2">Técnicos</td>
                <td rowspan="2" class="espacio"> ${th.tecnicos_reporte}</th>
                <td class="espacio">Total:</td>
                <td class="espacio">${horas_efectivasSuma}</td>
                <td class="espacio">${horas_extra_totales}</td>
                <td class="espacio">${horas_totales_standby}</td>
                <td class="espacio">${horas_totales_standby_2}</td>
            </tr>
            <tr>
                <th class="espacio">${th.tecnicos}</th>
                <th>Total:</th>
                <th>${horas_totales_h_t}</th>
                <th>${horas_totales_h_t_extra}</th>
                <th>${horas_totales_h_t_standby}</th>
                <th>${horas_totales_h_t_standby_2}</th>
            </tr>
            </table>
            <br>
            
            <table>
                <tr>
                    <th colspan="7">AUTORIZACIONES </th>
                </tr>
                <tr>
                    <th class="background">Fecha</th>
                    <th colspan="2" class="background">Técnico de parque del cliente</th>
                </tr>
                <tr>
                    <td class="espacio">${th.fecha}</td>
                    <td colspan="2" class="espacio">${th.proyecto.TECNICO_NOMBRE}</td>
                </tr>
                <tr>
                    <th class="background">Firma</th>
                    <th rowspan="2"> <img src="${GLOBAL_PUBLIC_REPO}/${th.firma}" alt="" style="max-width:25%; max-height:25%;"></th>
                </tr>
            </table>
            </div>
            `;


        this.reporte=reporte;
            $("#modal-imprimir").modal("show");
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
        obtener_proyecto:function() {
            this.existe_logo=false;
            let th = this;
            axios
            .get( GLOBAL_APISERVER + '/private/vindgroup/proyecto/?id=' + this.id )
            .then(response => {
                console.log(response);
              /*   console.log(response.data); */
                this.proyecto = response.data.data[0];
                // this.tecnicos = response.data.TECNICOS;
                this.acreditado=response.data.ACREDITADO;
                this.supervisor=response.data.SUPERVISOR;
                this.lider = response.data.LIDER.ID;
                let nombre_tecnicos= response.data.TECNICOS_N;
                this.idparque = response.data.ID_PARQUE.ID_PARQUE;
                this.obtenerActividadesRetroactividad();
                
                const contratistas = {
                    "Vind Group": "1",
                    "Visus": "2",
                    "Zona Epi": "3",
                    "Salvacon": "4"
                };
                  
                idContratista = contratistas[this.proyecto.CONTRATISTA];
                  
                this.obtenerImagenEmpresaContratista(idContratista);
                th.nombre_tecnicos= "";
                nombre_tecnicos.forEach(element => {
                    th.nombre_tecnicos += element + "<br>";
                });
                console.log(th.nombre_tecnicos);
            }).catch(error => {
                 console.log(error);
            });
        }, 
        obtenerImagenEmpresaContratista: function(idContratista){
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_imagen_empresa_contratista/?id=" + idContratista)
            .then(response => {
                console.log(response);
                let imagen = response.data.data[0].LOGO;
                console.log(imagen);
                if(imagen != ""){
                    this.existe_logo=true;
                    this.logo_empresa = imagen;
                }
            }
            ).catch(error => {
                this.logo_empresa = "./assets/images/logo.png";
                console.log(error);
            });
        },
        obtener_actividades_datepicker: function() {
            this.fecha_datepicker = $("input[name='fecha']").val(); 
            this.fecha = this.fecha_datepicker;
            this.firma = "";
            var inicio_f = new Date(this.proyecto.FECHA_INICIO);
            var fin_f = new Date(this.proyecto.FECHA_FIN);
            var datepicker_f = new Date(this.fecha_datepicker);                         
            if (datepicker_f.getTime() >= inicio_f.getTime() ){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
                });
                axios
                    .get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?'
                    + 'id=' + this.id
                    + '&fecha=' + this.fecha_datepicker ) 
                    .then(response => {
                        //console.log("obtener actividades datepicker", response);
                        if (response.data.num_actividades == 0) {
                            Swal.fire("Atención!","No hay actividades en el día seleccionado", "warning");
                            $('#datatable-actividades').dataTable().fnClearTable();                            
                        }
                        $('#datatable-actividades').dataTable().fnDestroy();
                        let actividades = response.data.data;
                        this.actividades = actividades;
                        this.comidaRepetida = false;
                        this.llegadaRepetida = false;
                        this.salidaRepetida = false;
                        for(let i = 0; i < this.actividades.length; i++){
                            if(this.actividades[i].ACTIVIDAD == "Hora de comida "){
                                this.comidaRepetida = true;
                            }
                            if(this.actividades[i].ACTIVIDAD == "Llegada a parque y traslado a subestación"){
                                this.llegadaRepetida = true;
                            }
                            if(this.actividades[i].ACTIVIDAD == "Salida de parque"){
                                this.salidaRepetida = true;
                            }
                        }
                        this.obtener_tecnicos();
                        this.carga_actividades(actividades); 
                        if(response.data.firma[0]) {
                            this.firma = response.data.firma[0].ARCHIVO;
                        }
                        this.verificarExisteFirma();                       
                        KTApp.unblockPage();
                    })
                    .catch(function(error) {
                        console.error(error);
                        KTApp.unblockPage();
                    })

            } else{
                console.log("Fuera de rango");
                Swal.fire("Atención!","Ese día no está dentro del rango de fechas del proyecto", "warning");
            }
        }, 
        fecha_actual:function (){
            let date = new Date();
            this.fecha = String(date.getFullYear()) + '-' + String(date.getMonth()+1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
            this.fecha_act = String(date.getFullYear()) + '-' + String(date.getMonth()+1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
           //console.log(this.fecha);
            hora_actual = String(date.getHours()).padStart(2, '0') + ':' + String(date.getMinutes()).padStart(2,'0') + ':' + String(date.getSeconds()).padStart(2,'0');
           // console.log(hora_actual);
        },
        suma_dia: function () {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            this.firma = "";
            let th = this;
            this.i = this.i + 1;
            let date = new Date();
            date.setDate(date.getDate() + this.i);
            this.fecha = String(date.getFullYear()) + '-' + String(date.getMonth()+1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');

            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?'
                + 'id=' + this.id
                + '&fecha=' + this.fecha ) 
                .then(response => {
                    if (response.data.response === "error") {
                        //console.log(response.data.response);
                        $('#datatable-actividades').dataTable().fnClearTable();
                    }
                    $('#datatable-actividades').dataTable().fnDestroy();
                    let actividades = response.data.data;
                    this.actividades = actividades;
                    this.obtener_tecnicos();
                    this.carga_actividades(actividades);
                    this.comidaRepetida = false;
                    this.llegadaRepetida = false;
                    this.salidaRepetida = false;
                    for(let i = 0; i < this.actividades.length; i++){
                        if(this.actividades[i].ACTIVIDAD == "Hora de comida "){
                            this.comidaRepetida = true;
                        }
                        if(this.actividades[i].ACTIVIDAD == "Llegada a parque y traslado a subestación"){
                            this.llegadaRepetida = true;
                        }
                        if(this.actividades[i].ACTIVIDAD == "Salida de parque"){
                            this.salidaRepetida = true;
                        }
                    }
                    this.reporteFirmado = true;
                    this.reporteNoFirmado = false;
                    if(response.data.firma[0]) {
                        this.firma = response.data.firma[0].ARCHIVO;
                    }
                    this.verificarExisteFirma();
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        resta_dia: function () {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            this.firma = "";            
            let th = this;
            this.i = this.i - 1;
            let date = new Date();
            date.setDate(date.getDate() + this.i);
            this.fecha = String(date.getFullYear()) + '-' + String(date.getMonth()+1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');

            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?'
                + 'id=' + this.id
                + '&fecha=' + this.fecha ) 
                .then(response => {
                    if (response.data.response === "error") {
                        $('#datatable-actividades').dataTable().fnClearTable();
                    }
                    $('#datatable-actividades').dataTable().fnDestroy();
                    let actividades = response.data.data;
                    this.actividades = actividades;
                    this.obtener_tecnicos();
                    this.carga_actividades(actividades);
                    this.comidaRepetida = false;
                    this.llegadaRepetida = false;
                    this.salidaRepetida = false;
                    for(let i = 0; i < actividades.length; i++){
                        if(this.actividades[i].ACTIVIDAD == "Hora de comida "){
                            this.comidaRepetida = true;
                        }
                        if(this.actividades[i].ACTIVIDAD == "Llegada a parque y traslado a subestación"){
                            this.llegadaRepetida = true;
                        }
                        if(this.actividades[i].ACTIVIDAD == "Salida de parque"){
                            this.salidaRepetida = true;
                        }
                    }
                    this.reporteFirmado = true;
                    this.reporteNoFirmado = false;
                    if(response.data.firma[0]) {
                        this.firma = response.data.firma[0].ARCHIVO;
                    }
                    this.verificarExisteFirma();
                    KTApp.unblockPage();
                
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        obtener_actividades: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });
            this.firma = "";            
            await axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?'
                + 'id=' + this.id
                + '&fecha=' + this.fecha ) 
                .then(response => {
                    //console.log("obtener actividades", response);
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let actividades = response.data.data;
                    this.actividades = actividades;
                    this.carga_actividades(actividades);
                    this.comidaRepetida = false;
                    this.llegadaRepetida = false;
                    this.salidaRepetida = false;
                    for(let i = 0; i < this.actividades.length; i++){
                        if(this.actividades[i].ACTIVIDAD == "Hora de comida "){
                            this.comidaRepetida = true;
                        }
                        if(this.actividades[i].ACTIVIDAD == "Llegada a parque y traslado a subestación"){
                            this.llegadaRepetida = true;
                        }
                        if(this.actividades[i].ACTIVIDAD == "Salida de parque"){
                            this.salidaRepetida = true;
                        }
                    }
                    this.reporteFirmado = true;
                    this.reporteNoFirmado = false;
                    if(response.data.firma[0]) {
                        this.firma = response.data.firma[0].ARCHIVO;
                    }
                    this.verificarExisteFirma();
                    KTApp.unblockPage();
                    // Conteo de horas ejectivas trabajadas
                    // calculo de tiempo que dura cada actividad
                    this.usableData = this.actividades.map( ( actividad ) => actividad.ACTIVIDAD === "Hora de comida " || actividad.HORA_STAND === true ? { 
                        ...actividad, 
                        "TIEMPO_DE_ACTIVIDAD": "00:00"
                    } : ({
                        ...actividad, 
                        "TIEMPO_DE_ACTIVIDAD" : this.RestaDeHorasString( actividad.HORA_FIN , actividad.HORA_INICIO  )
                    }));
                    // conteo total de las efectivas trabajadas
                    this.horasEfectivasTrabajadas = this.usableData.reduce( ( acumulador , actividad ) => this.SumatoriaHorasTrabajadas([acumulador, actividad.TIEMPO_DE_ACTIVIDAD]) , "00:00");
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        obtener_tecnicos: async function() {
            this.tecnicos_reporte = "";
            this.tecnicos = 0;
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Buscando...'
            });   
            await axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/tecnicos_in_project_con_actividad_dia2/?proyecto=' + this.id + "&fecha=" + this.fecha)
                .then(response => {                
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    let tecnicos = response.data.data;
                    this.tecnicosview = tecnicos;                    
                    tecnicos.forEach(tecnico => {
                        if (tecnico.ACTIVO == 0 || tecnico.ACTIVO == "0"){   
                            this.tecnicos += 1;                         
                            this.tecnicos_reporte += tecnico.NOMBRE + "<br>";      
                            console.log("tecnicos para reporte",this.tecnicos_reporte);                     
                        }
                        else{
                            console.log("tecnicos para reporte",this.tecnicos_reporte);
                        }
                        console.log(tecnico);
                    });
                    this.carga_tecnicos(tecnicos);;
                    KTApp.unblockPage();
                })
                .catch(function(error) {
                    console.error(error);
                    KTApp.unblockPage();
                })
        },
        change_status_tecnico: async function(idtec,fechaf){
            await axios
                .post(GLOBAL_APISERVER + '/private/vindgroup/change_tecnico_status/?proyecto=' + this.id + "&fecha=" + fechaf + "&tecnico=" + idtec)
                .then(response => {                
                    if (response.response === "error") return toastr.error("Algo salio mal");
                    console.log(fechaf);            
                })
                .catch(function(error) {
                    console.error(error);            
                })
        },


        carga_tecnicos: function (tecnicos) {
            let th = this;
            console.log("tecnicos",tecnicos);
            if (this.tablet != ""){
                this.tablet.destroy();
            }
                    this.tablet = $('#tecnicos-día').DataTable({
                        searching: false,
                        responsive: true,
                        data: tecnicos, 
                        columns: [{
                            data: 'ID'
                        },
                        {
                            data: 'NOMBRE'
                        },
                        {
                            data: 'ESPECIALIDAD'
                        },
                        {
                            data: 'TELEFONO'
                        },
                        {
                            data: 'ACTIVO',
                            render: function(data,type,full,meta){                                    
                            return `<div class="form-group CheckboxLider d-flex flex-row justify-content-center alig-items-center change_status_tecnico" key="${full.ID}" key1="${full.FECHA}"><label></label><div class="checkbox-inline"><label class="checkbox checkbox-lg"><input type="checkbox" class="CheckedLider"  `+ ((data == 0) ? 'checked' : '') + ` name="CheckboxLider"/><span></span></label></div></div>`;                                    
                            },
                        },
                               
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
                            infoEmpty: "No se encontraron actividades",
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
                    });                    
                //    // $('[data-toggle="tooltip"]').tooltip();
                //     $('#tecnicos-día').on( 'draw.dt', function () {
                //        // $('[data-toggle="tooltip"]').tooltip();
                //     });
                    KTApp.unblockPage();
        },

        carga_actividades: function (actividades) {
            let th = this;
             
                    this.table = $('#datatable-actividades').DataTable({
                        searching: false,
                        responsive: true,
                        data: actividades, 
                        columns: [
                            
                            { data: 'ACTIVIDAD' , width: "10%", render: function (data, type, row) {
                              return data;
                               
                            }},
                            { data: 'HORA_INICIO', width: "20%", className:"dt-center", render: function(data, type, row) {
                                if (row.HORA_FIN.HORA_STAND){
                                    return data + " - " + row.HORA_FIN.HORA_STAND;
                                }else
                                {
                                    return data + " - " + row.HORA_FIN;
                                }

                            }},
                            { data: 'NOMBRE', width: "30%"},
                           
                            /* { data: 'HORA_FIN', render: function(data) {
                                if(data.HORA_STAND){
                                    return data.HORA_FIN;
                                }else{
                                    return data;
                                }
                            }}, */
                            { data: 'ID', className:"dt-center",  render: function(data, type, row, meta) {
                                if(row.HORA_STAND && row.ACTIVO==1){
                                    return `<span class="badge rounded-pill bg-light-primary text-primary font-size-sm">Stand by</span>`;     
                                 }
                            //    if(row.HORA_STAND && row.ACTIVO==0){
                            //         return `<span class="badge rounded-pill bg-light-danger text-danger font-size-sm">Rechazada</span>`; 
                            //     }
                                else{
                                    if (th.fecha_act < row['FECHA']){
                                        return `<span class="badge rounded-pill bg-light-primary text-primary font-size-sm">Pendiente</span>`; 
                                    } else if (th.fecha_act > row['FECHA']){
                                        return `<span class="badge rounded-pill bg-light-success text-success font-size-sm">Concluida</span>`;
                                    } else {
                                        if(this.hora_actual < data.HORA_FIN){
                                        return `<span class="badge rounded-pill bg-light-primary text-primary font-size-sm">Pendiente</span>`;
                                        }
                                        else{
                                            return `<span class="badge rounded-pill bg-light-success text-success font-size-sm">Concluida</span>`;
                                        }                                
                                    }
                                }
                            }
                            },
                            { data: 'ID', className:"dt-center",  render: function(data, type, row, meta) {
                                if(row.HORA_STAND && row.ACTIVO==1 ){
                                    return `
                                             <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-actividad" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar actividad">
                                             <i class="fas fa-edit"></i>
                                             </a> 
                                             <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-actividad" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar actividad">
                                             <i class="fas fa-trash"></i>
                                              </a> 
                                    `;     
                                 }
                                 else if(row.hasOwnProperty('ID_AEROGENERADOR')){
                                    return `
                                        <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-actividades1" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar actividad">
                                        <i class="fas fa-edit"></i>
                                        </a> 
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-actividades1" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar actividad">
                                        <i class="fas fa-trash"></i>
                                        </a> 
                                     `;
                                 }else{
                                     return `
                                        <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-actividades" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar actividad">
                                        <i class="fas fa-edit"></i>
                                        </a> 
                                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-actividades" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar actividad">
                                        <i class="fas fa-trash"></i>
                                        </a> 
                                     `;
                                 }
                            } 
                        },     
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
                            infoEmpty: "No se encontraron actividades",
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
                    });                    
                   // $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-actividades').on( 'draw.dt', function () {
                       // $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
        },


   
    
        obtener_actividad_horas_no: function(id_actividad) {
            axios
                .get( GLOBAL_APISERVER + "/private/vindgroup/actividad/horas/no/?id="+id_actividad)
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return;
                    let { ID, CONCEPTO, HORA_INICIO, HORA_FIN, MOTIVO } = response.data.data[0];
                    this.actividadID = ID;
                    this.conceptoN = CONCEPTO;
                    this.hora_inicioN = HORA_INICIO;
                    this.hora_finN = HORA_FIN;
                    this.motivoStandN = MOTIVO;
                })
                .catch(error => {
                    console.log(error);
                });
        },
        guardar_actividad_horas_no: function() {
            if(!this.conceptoN) return toastr.error("Escribe un concepto");
            if(!this.hora_inicioN) return toastr.error("Escribe la hora incial");
            if(!this.hora_finN) return toastr.error("Escribe la hora final");
            if(!this.motivoStandN) return toastr.error("Escribe un motivo");
                let put_data = {
                    ID: this.actividadID,
                    CONCEPTO: this.conceptoN,
                    HORA_INICIO: this.hora_inicioN,
                    HORA_FIN: this.hora_finN,
                    MOTIVO: this.motivoStandN,
                    ID_TECNICO: this.lider
                }
                axios
                    .put(GLOBAL_APISERVER + "/private/vindgroup/actividad/horas/no/actualizar/", put_data)
                    .then(response => {
                        console.log("actualizar standby", response);
                        if(response.data.response === "error"){
                            return toastr.error(response.data.message);  
                        } 
                        //console.log(response);
                        Swal.fire("Excelente!","Actividad actualizada", "success");
                        $('#modal-agregar-editar-actividad').modal('hide');
                        this.table.destroy();
                        this.obtener_actividades();
                        this.obtener_tecnicos();
                    })
                    .catch(error => {
                        console.log(error);
                    });
        },
        eliminar_actividad: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0,
                ARCHIVADO: 1
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/actividad/horas/no/eliminar/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Actividad eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.table.destroy();
                                th.obtener_actividades();
                                th.obtener_tecnicos();
                            }else{}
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
        },
        //TODO: se ocupa?
        obtenerActividadesRetroactividad: async function(){
            let th = this;
            await axios.get(GLOBAL_APISERVER + '/private/vindgroup/get_actividades_proyecto/retroactividad/?id_proyecto='+this.id)
            .then(response => {
                console.log(response);
                this.actividadesProyectoSelect = response.data.data.actividades;
                this.$nextTick(() => {
                    $('#select_concepto').select2({
                        placeholder: "Elige un concepto"
                    });
                    $('#select_concepto').on("change", function (e) { 
                        th.op_concepto.selected = $(this).val();
                        th.validarMostrarAeroCheck();
                    });
                })
            }).catch(error => {
                console.log(error);
            });
            await axios.get(GLOBAL_APISERVER + '/private/vindgroup/get_aerogeneradores_numeracion/?id_parque='+this.idparque+'&id_proyecto='+this.id)
            .then(response => {
                console.log(response);
                this.aregeneradoresProject = response.data.data;
                console.log("5");
                console.log(this.aregeneradoresProject);
                this.$nextTick(() => {
                    $('#select_aerogenerador').select2({
                        placeholder: "Elige un aerogenerador"
                    });
                    $('#select_aerogenerador').on("change", function (e) { 
                        th.op_aerogenerador.selected = $(this).val();
                    });
                })
                
            }).catch(error => {
                console.log(error);
            });
        },
        show_modal_descartar_firma: function() {
            let th = this;
            Swal.fire({
                title: "¿Estás seguro de descartar la firma del reporte?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo descartarla",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.isConfirmed) {
                    th.descartar_firma_reporte_bitacora();
                }
            });
        },
        insertarActividad: function() {
            if(this.es_hora_standby){
                this.insertarHoraStandBy();
            } else {
                this.insertarActividadNueva();
            }
        },
        editarActividad: function() {
            if(this.es_bitacora){
                this.actualizarActividadBitacora();
            } else if(this.es_hora_standby) {
                this.guardar_actividad_horas_no();
            } else {
                this.actualizarActividadActividad();
            }
        },
        insertarActividadNueva: async function(){
            if(this.op_concepto.selected == "Llegada a parque y traslado a subestación" || this.op_concepto.selected == "Hora de comida " || this.op_concepto.selected == "Salida de parque"){
                // console.log("Insertar en TBL_CUSTOM_VINDGROUP_ACTIVIDADES_DIARIAS_BITACORA");
                if(this.op_concepto.selected == "" || this.hora_inicioN == "" || this.hora_finN == "") return toastr.error("Campos faltantes");
                if(this.comidaRepetida && this.op_concepto.selected == "Hora de comida "){this.limpiarModalActividad(); return toastr.error("No se puede tener Hora de comida dos veces");}
                if(this.llegadaRepetida && this.op_concepto.selected == "Llegada a parque y traslado a subestación"){this.limpiarModalActividad(); return toastr.error("No se puede tener Llegada a parque dos veces");}
                if(this.salidaRepetida && this.op_concepto.selected == "Salida de parque"){this.limpiarModalActividad(); return toastr.error("No se puede tener Salida de parque");}
                // PRUEBA 1 SOLO SE PUEDE AGREGAR UNA ACTIVIDAD DIARIA POR DÍA
                    if(this.op_concepto.selected == "Llegada a parque y traslado a subestación"){
                            this.llegadaRepetida = true;
                    }
                    else if (this.op_concepto.selected == "Hora de comida "){
                            this.comidaRepetida = true;
                    }
                    else if (this.op_concepto.selected == "Salida de parque"){
                            this.salidaRepetida = true;
                    }
                // AQUI TERMINA LA PRUEBA
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                let orden = this.actividadesProyectoSelect.find(x => x.ACTIVIDAD == this.op_concepto.selected).ORDEN;
                console.log("orden", orden);
                let post_data = {
                    ID_PROYECTO: this.id,
                    ACTIVIDAD: this.op_concepto.selected,
                    FECHA: this.fecha,
                    ORDEN: orden,
                    HORA_INICIO: this.hora_inicioN,
                    HORA_FIN: this.hora_finN,
                    COMENTARIOS: this.comentarioN,
                    ID_TECNICO: this.lider
                }
                await axios.post( GLOBAL_APISERVER + "/private/vindgroup/actividad_diaria_in_project/", post_data)
                .then(response => {
                    console.log("insertar actividad bitacora", response);
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Excelente!","Actividad agregada al proyecto", "success");
                    $('#modal-agregar-editar-actividad').modal('hide');
                })
                .catch(error => {
                    console.log(error);
                })
                KTApp.unblockPage();
            }else{
                //console.log("Insertar en TBL_CUSTOM_VINDGROUP_ACTIVIDADES");
                if(this.op_aerogenerador.selected == "" || this.op_concepto.selected == "" || this.hora_inicioN == "" || this.hora_finN == "") return toastr.error("Campos faltantes");
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                let orden = this.actividadesProyectoSelect.find(x => x.ACTIVIDAD == this.op_concepto.selected).ORDEN;
                console.log("orden", orden);
                let post_data = {
                    ID_PROYECTO: this.id,
                    ID_AEROGENERADOR: this.op_aerogenerador.selected,
                    ACTIVIDAD: this.op_concepto.selected,
                    FECHA: this.fecha,
                    ORDEN: orden,
                    HORA_INICIO: this.hora_inicioN,
                    HORA_FIN: this.hora_finN,
                    COMENTARIOS: this.comentarioN,
                    ID_TECNICO: this.lider,
                    ID_SERVICIO: this.proyecto.ID_SERVICIO
                }
                await axios.post( GLOBAL_APISERVER + "/private/vindgroup/actividad_in_project/", post_data)
                .then(response => {
                    Swal.fire({
                        title: response.data.title,
                        html: response.data.message,
                        icon: response.data.response,
                        showCancelButton: false,
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                    $('#modal-agregar-editar-actividad').modal('hide');
                })
                .catch(error => {
                    console.log(error);
                });
                KTApp.unblockPage();
            }
            this.limpiarModalActividad();
            await axios.get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?' + 'id=' + this.id + '&fecha=' + this.fecha ) 
            .then(response => {
                if (response.data.response === "error") {
                    $('#datatable-actividades').dataTable().fnClearTable();
                }
                $('#datatable-actividades').dataTable().fnDestroy();
                let actividades = response.data.data;
                this.actividades = actividades;
                this.carga_actividades(actividades);
                if(response.data.firma[0]) {
                    this.firma = response.data.firma[0].ARCHIVO;
                }
                KTApp.unblockPage();
            
            }).catch(function(error) {
                console.error(error);
                KTApp.unblockPage();
            });
        },
        insertarHoraStandBy: async function(){
            if(this.conceptoStandN == "" || this.hora_inicioN == "" || this.hora_finN == "" || this.motivoStandN == "") return toastr.error("Campos faltantes");
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let post_data = {
                ID_PROYECTO: this.id,
                CONCEPTO: this.conceptoStandN,
                FECHA: this.fecha,
                HORA_INICIO: this.hora_inicioN,
                HORA_FIN: this.hora_finN,
                MOTIVO: this.motivoStandN,
                ID_TECNICO: this.lider
            }
            await axios.post( GLOBAL_APISERVER + "/private/vindgroup/standby_in_project/", post_data)
            .then(response => {
                console.log("insertar standby", response);
                if(response.data.response === "error") return toastr.error(response.data.message);
                Swal.fire("Excelente!","Horas stand by agregadas al proyecto", "success");
                $('#modal-agregar-editar-actividad').modal('hide');
            }).catch(error => {
                console.log(error);
            });
            KTApp.unblockPage();
            this.conceptoStandN = "";
            this.hora_inicioN = "";
            this.hora_finN = "";
            this.motivoStandN = "";
            await axios.get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?'
            + 'id=' + this.id
            + '&fecha=' + this.fecha ) 
            .then(response => {
                if (response.data.response === "error") {
                    $('#datatable-actividades').dataTable().fnClearTable();
                }
                $('#datatable-actividades').dataTable().fnDestroy();
                let actividades = response.data.data;
                this.actividades = actividades;
                this.carga_actividades(actividades);
                if(response.data.firma[0]) {
                    this.firma = response.data.firma[0].ARCHIVO;
                }
            }).catch(function(error) {
                console.error(error);
            });
        },
        limpiarModalActividad: function(){
            this.op_aerogenerador.selected = "";
            this.op_concepto.selected = "";
            this.conceptoN = "";
            this.conceptoStandN = "";
            $("#select_concepto").val(null).trigger('change');
            $("#select_aerogenerador").val(null).trigger('change');
            this.hora_inicioN = "";
            this.hora_finN = "";
            this.comentarioN = "";
            this.motivoStandN = "";
        },
        validarMostrarAeroCheck: function(){
            if(this.op_concepto.selected == "Llegada a parque y traslado a subestación" || this.op_concepto.selected == "Hora de comida " || this.op_concepto.selected == "Salida de parque"){
                this.showSelectAero = false;
            }else{
                this.showSelectAero = true;
            }
        },
        obtenerSingleActividad: async function(id_actividad){
            this.showSelectAero = true;
            await axios.get(GLOBAL_APISERVER + '/private/vindgroup/get_actividad_single/actividades/?id='+id_actividad)
            .then(response => {
                //console.log(response);
                if(response.data.response === "error") return toastr.error("Ha ocurrido un error, intente de nuevo");
                let { ID, NOMBRE, ID_AEROGENERADOR, ACTIVIDAD, HORA_INICIO, HORA_FIN, COMENTARIOS } = response.data.data[0];
                this.actividadID = ID;
                //this.actualizar_actividadActividad.AEROGENERADOR = NOMBRE;
                $("#select_aerogenerador").val(ID_AEROGENERADOR).trigger('change');
                this.conceptoN = ACTIVIDAD;
                this.hora_inicioN = HORA_INICIO;
                this.hora_finN = HORA_FIN;
                this.comentarioN = COMENTARIOS;
            }).catch(error => {
                console.log(error);
            });
        },
        obtenerSingleActividadBitacora: async function(id_actividad){
            this.showSelectAero = false;
            await axios.get(GLOBAL_APISERVER + '/private/vindgroup/get_actividad_single/actividades_bitacora/?id='+id_actividad)
            .then(response => {
                //console.log(response);
                if(response.data.response === "error") return toastr.error("Ha ocurrido un error, intente de nuevo");
                let { ID, ACTIVIDAD, HORA_INICIO, HORA_FIN, COMENTARIOS } = response.data.data[0];
                this.actividadID = ID;
                this.conceptoN = ACTIVIDAD;
                this.hora_inicioN = HORA_INICIO;
                this.hora_finN = HORA_FIN;
                this.comentarioN = COMENTARIOS;
            }).catch(error => {
                console.log(error);
            });
        },
        actualizarActividadActividad: async function(){
            if(this.hora_inicioN == "") return toastr.error("La hora de inicio no puede estar vacía");
            if(this.hora_finN == "") return toastr.error("La hora de fin no puede estar vacía");
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let put_data = {
                ID : this.actividadID,
                ID_PROYECTO: this.id,
                HORA_INICIO: this.hora_inicioN,
                HORA_FIN: this.hora_finN,
                ID_TECNICO: this.lider,
                ID_AEROGENERADOR: this.op_aerogenerador.selected,
                COMENTARIOS: this.comentarioN
            }
            await axios.put(GLOBAL_APISERVER + '/private/vindgroup/actividad_in_project/', put_data)
            .then(response => {
                console.log("actualizar actividad", response);
                if(response.data.response === "error"){
                    return toastr.error(response.data.message);  
                } 
                Swal.fire("Excelente!","Actividad actualizada", "success");
                $('#modal-agregar-editar-actividad').modal('hide');
            }).catch(error => {
                console.log(error);
            });
            await axios.get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?'
            + 'id=' + this.id
            + '&fecha=' + this.fecha ) 
            .then(response => {
                if (response.data.response === "error") {
                    $('#datatable-actividades').dataTable().fnClearTable();
                }
                $('#datatable-actividades').dataTable().fnDestroy();
                let actividades = response.data.data;
                this.actividades = actividades;
                this.carga_actividades(actividades);
                if(response.data.firma[0]) {
                    this.firma = response.data.firma[0].ARCHIVO;
                }
                KTApp.unblockPage();
            
            }).catch(function(error) {
                console.error(error);
                KTApp.unblockPage();
            });
        },
        actualizarActividadBitacora: async function(){
            if(this.hora_inicioN == "") return toastr.error("La hora de inicio no puede estar vacía");
            if(this.hora_finN == "") return toastr.error("La hora de fin no puede estar vacía");
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let put_data = {
                ID : this.actividadID,
                ID_PROYECTO: this.id,
                HORA_INICIO: this.hora_inicioN,
                HORA_FIN: this.hora_finN,
                ID_TECNICO: this.lider,
                COMENTARIOS: this.comentarioN
            }
            await axios.put(GLOBAL_APISERVER + '/private/vindgroup/actividad_diaria_in_project/', put_data)
            .then(response => {
                console.log("actualizar actividad bitacora", response);
                if(response.data.response === "error"){
                    return toastr.error(response.data.message);  
                } 
                Swal.fire("Excelente!","Actividad actualizada", "success");
                $('#modal-agregar-editar-actividad').modal('hide');
            }).catch(error => {
                console.log(error);
            });
            await axios.get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?'
            + 'id=' + this.id
            + '&fecha=' + this.fecha ) 
            .then(response => {
                if (response.data.response === "error") {
                    $('#datatable-actividades').dataTable().fnClearTable();
                }
                $('#datatable-actividades').dataTable().fnDestroy();
                let actividades = response.data.data;
                this.actividades = actividades;
                this.carga_actividades(actividades);
                if(response.data.firma[0]) {
                    this.firma = response.data.firma[0].ARCHIVO;
                }
                KTApp.unblockPage();
            
            }).catch(function(error) {
                console.error(error);
                KTApp.unblockPage();
            });
        },
        eliminar_actividad_actividad: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/actividad_eliminar_actividad/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Actividad eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                KTApp.blockPage({
                                    overlayColor: '#000000',
                                    state: 'primary',
                                    message: 'Procesando...'
                                });
                                axios.get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?'
                                + 'id=' + th.id
                                + '&fecha=' + th.fecha ) 
                                .then(response => {
                                    if (response.data.response === "error") {
                                        $('#datatable-actividades').dataTable().fnClearTable();
                                    }
                                    $('#datatable-actividades').dataTable().fnDestroy();
                                    let actividades = response.data.data;
                                    th.actividades = actividades;
                                    th.carga_actividades(actividades);
                                    if(response.data.firma[0]) {
                                        th.firma = response.data.firma[0].ARCHIVO;
                                    }
                                    KTApp.unblockPage();
                                
                                }).catch(function(error) {
                                    console.error(error);
                                    KTApp.unblockPage();
                                });
                            }else{}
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
        },
        descartar_firma_reporte_bitacora: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios.put(GLOBAL_APISERVER + '/private/vindgroup/descartar_firma_reporte/?firma='+this.firma)
            .then(response=>{
                //console.log(response);
                if (response.data.response=="success"){
                    Swal.fire({
                        title: "¡Excelente!",
                        icon: "success",
                        text: "Firma descartada correctamente",
                        confirmButtonText: "Aceptar",
                    }).then(result=>{
                        if(result.isConfirmed){
                            location.reload();
                        }
                    });                
                }
                KTApp.unblockPage();
            }).catch(error=>{
                console.log(error);
                KTApp.unblockPage();
            });            
        },
        eliminar_actividad_actividad_bitacora: function(id) {
            let th = this;
            let put_data = {
                ID: id,
                ACTIVO: 0       
            }
            axios.put(GLOBAL_APISERVER + '/private/vindgroup/actividad_eliminar_actividad_bitacora/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        th.errors_inputs = [];
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Actividad eliminada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                KTApp.blockPage({
                                    overlayColor: '#000000',
                                    state: 'primary',
                                    message: 'Procesando...'
                                });
                                axios.get(GLOBAL_APISERVER + '/private/vindgroup/actividades_proy/?'
                                + 'id=' + th.id
                                + '&fecha=' + th.fecha ) 
                                .then(response => {
                                    if (response.data.response === "error") {
                                        $('#datatable-actividades').dataTable().fnClearTable();
                                    }
                                    $('#datatable-actividades').dataTable().fnDestroy();
                                    let actividades = response.data.data;
                                    th.actividades = actividades;
                                    th.carga_actividades(actividades);
                                    if(response.data.firma[0]) {
                                        th.firma = response.data.firma[0].ARCHIVO;
                                    }
                                    KTApp.unblockPage();
                                
                                }).catch(function(error) {
                                    console.error(error);
                                    KTApp.unblockPage();
                                });
                            }else{}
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
        },
        modalActividad: async function(op, tipo = null, id = null) {
            this.es_bitacora = false;
            this.es_hora_standby = false;
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            console.log(op,tipo,id);
            if(op == "agregar"){
                this.agregar_actividad = true;
                this.limpiarModalActividad();
                switch(tipo){
                    case 'standby':
                        this.es_hora_standby = true;
                        break;
                    default:
                        break;
                }
            } else{
                this.agregar_actividad = false;
                //inician en falso, cambian a verdadero segun el caso
                
                switch(tipo){
                    case 'bitacora':
                        this.es_bitacora = true;
                        await this.obtenerSingleActividadBitacora(id);
                        break;
                    case 'standby':
                        this.es_hora_standby = true;
                        await this.obtener_actividad_horas_no(id);
                        break;
                    default:
                        await this.obtenerSingleActividad(id);
                        break;
                }
            }
            $("#modal-agregar-editar-actividad").modal("show");
            KTApp.unblockPage();
        },

        verificarExisteFirma: function(){
            if(this.firma != ""){
                this.reporteFirmado = false;
                this.reporteNoFirmado = true;
            }else{
                this.reporteFirmado = true;
                this.reporteNoFirmado = false;
            }
        },
        RestaHorasNumerico( hora1 , hora2){
    
            const [ Hhora1 , Mhora1 ] = hora1.split(":");
            const [ Hhora2 , Mhora2] = hora2.split(":");
        
            return ( parseInt( Hhora1 ) * 60 + parseInt( Mhora1 ) ) - ( parseInt( Hhora2 ) * 60 + parseInt( Mhora2) ); 
        
        },
        TimeFormater( time ){
            if( time > 0 && time < 10 ) return `0${time}`;
            if( time <= 0 ) return `00`;
            return time;
        },
        TimeForm( time ){
            if( time > 0 && time < 10 ) return `0${time}`;
            if( time <= 0 ) return `00`;
            return time.toString()
        },
        TimeFormNumber( time ){
            const hora = Math.floor( time / 60 );
            const minutos = Math.floor( time % 60 );
        
            if( hora || minutos ){
                return this.TimeFormater( hora ) + ":" + this.TimeFormater( minutos );
            } else {
                return "";
            }
        },
        TimeFormTotalNumber( time ){
            const hora = Math.floor( time / 60 );
            const minutos = Math.floor( time % 60 );
        
            if( hora || minutos ){
                return this.TimeFormater( hora ) + ":" + this.TimeFormater( minutos );
            } else if( time === 0 ){
                return "00:00";
            }else {
                return "";
            }
        },
        SumatoriaHorasTrabajadas( array ){
        
            const horas_minutos = array.map( element => element.split( ":" ).map( item => parseInt( item ) ) );
            const horas_acumuladas = horas_minutos.reduce( (Acumulador, element) => Acumulador + element[0], 0 );
            const minutos_acumulados = horas_minutos.reduce( (Acumulador, element) => Acumulador + element[1], 0 );
        
            if( minutos_acumulados >= 60 ){
        
                return `${ this.TimeForm( horas_acumuladas + Math.trunc( minutos_acumulados / 60) ) }:${ this.TimeForm( minutos_acumulados % 60 ) }`;
        
            } else {
                
                return `${ this.TimeForm( horas_acumuladas ) }:${ this.TimeForm( minutos_acumulados ) }`;
        
            }
        },
        RestaDeHorasString( hora1 , hora2 ){
        
            const [ horaExtra , minutoExtra ] = hora1.split( ":" ).map( element => parseInt( element ) );
            const [ horaStandby, minutoStandby ] = hora2.split( ":" ).map( element => parseInt( element ) );
        
            if( horaExtra < horaStandby ) return;
        
            const horasTotales = horaExtra - horaStandby ;
            
            if ( minutoExtra < minutoStandby && horaExtra === horaStandby ) {

                return;
        
            } else if ( minutoExtra < minutoStandby ){
                const minutosAcumulados = ( horasTotales * 60 ) + minutoExtra ;
                const  minutosTotales = minutosAcumulados - minutoStandby ;
        
                return `${ this.TimeForm( Math.trunc( minutosTotales / 60) ) }:${ this.TimeForm( minutosTotales % 60 ) }`;
        
            } else {
        
                return `${ this.TimeForm( horaExtra - horaStandby ) }:${ this.TimeForm( minutoExtra - minutoStandby ) }`;
                
            }
        }
    }
});

