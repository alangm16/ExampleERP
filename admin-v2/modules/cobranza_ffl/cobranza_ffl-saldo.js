axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests
//DOLOR DE CABEZA. MEJOR UN SELECT POR CURSO/WEBINAR
var app = new Vue({
    el: '#vue-content',
    data: {
        tipo_curso: "curso",
        lista_cursos: [],
        lista_webinars: [],
        lista_webinars_gen: [],
        cursos: [],
        sel_curso: null,
        sel_webinar_gen: null,
        usuarios: [],
        sel_usuario: null,
        saldo: {
            ID_CURSO: null,
            ID_WEBINAR: null,
            SALDO_INICIAL: 0,
            SALDO_TOTAL: 0,
            TIPO_DESCUENTO: "",
            CANTIDAD_DESCUENTO: 0,
            PLAZOS: 0
        },
        id: id,
        costo_plazo: '',
        val_plazos: true,
        textplazos: '',
        table:"",
       
        //Modal
        showModule: true,
        mode: '',
        id_balance: '',
        /*         id: '', */
        ammount: 0,
        paymentMethod: '',
        id_Pago: '',
        Pago:'',
        Fecha_Pago: '',
        checkedMethod: '',
        account: '',
        paymentPlace: '',
        date: '',
        archived: '',
        id_saldo: '',
    },
    mounted: async function() {
        let th = this;
        await this.obtenerSaldo();
        this.obtenerWebinarsGen();
        if(this.sel_webinar_gen)
            this.obtenerWebinars();
        this.obtenerCursos();
        this.obtenerUsuarios();
        //this.obtener_fechas_plazos();
        this.$nextTick(() => {
            //vigila la propiedad *después* de obtener los demás datos
            th.$watch('tipo_curso', (newValue) => {
                if(newValue === "curso") th.cursos = th.lista_cursos;
                else th.cursos = th.lista_webinars;

            });

            th.$watch('sel_webinar_gen', (newValue) => {
                if(newValue) th.obtenerWebinars();
            });

        });
        moment.locale("es-mx");
        await this.obtenerSaldosDetalles();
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

        $('#searchOuter').keyup(function(){
            th.table.search($(this).val()).draw();
        });
        
        $('#datatable-saldos-detalles').on( 'draw.dt', function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        $('#datatable-saldos-detalles').on("click", ".mostar-modal", function () {
          let hola = 'hola';
          th.show_modal_saldo_info(this.value);
        });
        
    },
    methods: {
        obtenerSaldo: async function() {
            let response = await axios.get(`${GLOBAL_APISERVER}/private/webinars/saldo/?id=${id}`)

            console.log("saldo", response);
            let saldo = response.data.data;
            let info = response.data.SALDO_TOTAL_SUMA;
            console.log(`La indo general de plazos es ${info}`);
            this.tipo_curso = saldo.ID_CURSO ? "curso" : "webinar";
            this.sel_curso = saldo.ID_CURSO ? saldo.ID_CURSO : saldo.ID_WEBINAR;

            if(saldo.ID_WEBINAR){
                this.sel_webinar_gen = saldo.ID_WEBINAR_GEN;
                this.sel_curso = saldo.ID_WEBINAR;
            }

            this.sel_usuario = saldo.ID_USUARIO;
            this.saldo.SALDO_INICIAL = saldo.SALDO_INICIAL;
            this.saldo.SALDO_TOTAL = parseInt(saldo.SALDO_INICIAL) + response.data.SALDO_TOTAL_SUMA;
            this.saldo.TIPO_DESCUENTO = saldo.TIPO_DESCUENTO ? saldo.TIPO_DESCUENTO : "";
            this.saldo.CANTIDAD_DESCUENTO = saldo.CANTIDAD_DESCUENTO ? saldo.CANTIDAD_DESCUENTO : 0;
            this.saldo.PLAZOS = response.data.SALDO[0].numero_registros;
            console.log(`El numero de plazos es ${this.saldo.PLAZOS}`);
            console.log(this.saldo)
            //calcularl el total saldo
            let numero = parseInt(saldo.SALDO_INICIAL);
            if (numero < 0) {
                numero = numero * -1;
                console.log(`El total del saldo es ${numero}`)
            }

        },
        obtenerWebinarsGen: function() {
            axios.get(`${GLOBAL_APISERVER}/private/webinars/cursos/`)
            .then(response => {
                //console.log("webinars", response);
                this.lista_webinars_gen = response.data.data;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtenerWebinars: function() {
            axios.get(`${GLOBAL_APISERVER}/private/webinars/fecha/all/?id=${this.sel_webinar_gen}`)
            .then(response => {
                //console.log("webinar fechas", response);
                let fechas = response.data.data.map(elem => {
                    return{
                        ID: elem.ID,
                        NOMBRE: `${elem.FECHA_INICIO} a ${elem.FECHA_FINAL}`
                    };
                })
                this.lista_webinars = fechas;
                if(this.tipo_curso == "webinar") this.cursos = fechas;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtenerCursos: function() {
            axios
            .get(`${GLOBAL_APISERVER}/private/cursos/cursos/`)
            .then(response => {
                this.lista_cursos = response.data.data; 
                if(this.tipo_curso == "curso") this.cursos = response.data.data; 
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtenerUsuarios: function() {
            axios
            .get(`${GLOBAL_APISERVER}/private/webinars/usuarios/all/`)
            .then(response => {
                console.log("usuarios", response);
                let usuarios = response.data.data.map(elem => {
                    let nombre = elem.NOMBRE + " " + elem.APELLIDO;
                    return{
                        ID: elem.ID,
                        USUARIO: `${nombre.trim()} (${elem.EMAIL})`
                    };
                    
                });
                this.usuarios = usuarios;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        actualizarSaldo: function() {
            let put_data = this.saldo;
            if(this.tipo_curso == "curso") put_data.ID_CURSO = this.sel_curso;
            else put_data.ID_WEBINAR = this.sel_curso;
            put_data.ID_USUARIO = this.sel_usuario;
            put_data.ID = this.id;
            axios
            .put(`${GLOBAL_APISERVER}/private/webinars/saldo/`,put_data)
            .then(response => {
                if(response.data.response == "success"){
                    Swal.fire({
                        icon:"success",
                        title: "¡Excelente!",
                        text:"Saldo actualizado"
                    })
                    .then(resp => {
                        location.reload();
                    })
                } else {
                    Swal.fire({
                        icon:"error",
                        title: "¡Atención!",
                        text:"No se actualizaron registros"
                    })
                    console.log("put saldo", response);
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        obtener_fechas_plazos: function(){
            let fecha = new Date();
            let MesEnMilisegundos = 1000 * 60 * 60 * 24 * 7 * 4;
            this.textplazos = '';
            this.textPlazosRevision = '';

            for(i = 0; i < this.saldo.PLAZOS; i++){
                if(i > 0){
                    fecha = fecha.getTime() + MesEnMilisegundos;
                    fecha = new Date(fecha);
                }
                this.textplazos +=`
                                <div class="col-4"></div>
                                <div class="col-4 d-flex justify-content-between">
                                    <span class="form-text text-muted">${fecha.toLocaleDateString()}:</span>
                                    <span class="form-text text-muted">${this.costo_plazo}</span>
                                </div>
                                <div class="col-4"></div>
                                `;
                this.textPlazosRevision +=`
                                <tr>
                                    <td class="font-weight-bold text-muted">${fecha.toLocaleDateString()}</td>
                                    <td class="font-weight-bold text-right">$ ${this.costo_plazo}</td>
                                </tr>
                                `;
            }
        },
        calcular_costo_plazo: function(){
            let valor;
            if (this.saldo.SALDO_TOTAL < 0) {
                valor = this.saldo.SALDO_TOTAL * -1;
                console.log(this.costo_plazo)
            }
            console.log(`El precio es: ${this.saldo.SALDO_TOTAL} en negativo, pero positivo es: ${valor}`);
            this.costo_plazo = parseFloat(parseInt(valor) / this.saldo.PLAZOS).toFixed(2);
            this.obtener_fechas_plazos();
        },
        obtenerSaldosDetalles: async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            await axios
            .get(`${GLOBAL_APISERVER}/private/webinars/saldo/detalles/?id=${id}`)
            .then(response => {
                let saldo = response.data.data;
                //this.saldo = saldo.SALDO;
                let saldo_detalles = saldo.DETALLES;
                console.log("saldos", response);
                this.table = $('#datatable-saldos-detalles').DataTable({
                    responsive: true,
                    data: saldo_detalles,

                    buttons: [
                        'print',
                        'copyHtml5',
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5',
                    ],
                    columns: [
                        {data: 'ID'},
                        {data: 'MONTO',
                        //href="./?view=cobranza_ffl-saldos-detalle&menu=cobranza_ffl-saldos-detalle&id=${full.ID}"
                        // value="${full.ID}" class="mostar-modal"
                        render: function(data, type, full, meta){
                                return /* html */`
                                     <button value="${full.ID}" class="btn  btn-light btn-hover-primary btn-sm mx-7 mostar-modal" data-toggle="tooltip" data-placement="top" data-original-title="Ver Detalles">
                                    $${data}         
                                    </button>`;
                                     
                            },
                        },
                        /* {data: 'TIPO_PAGO'}, */
                        {data: 'CUENTA'},
                        {data: 'LUGAR_COBRO'},
                        {
                            data: 'FECHA_CREACION', 
                            render: function(data, type, full, meta){
                                return moment(data).format("DD/MM/YYYY HH:mm:ss")
                            }
                        },
                        {
                            data: 'FECHA_PAGO', 
                            render: function(data, type, full, meta){
                                return moment(data).format("DD/MM/YYYY")
                            }
                        },
                        {
                            data: 'PAGO',
                            render: function(data, type, full, meta){
                                let tag_color = "label-light-primary";
                                let tag_text = "Pagado";
                                if(data == "pendiente") {

                                        tag_color = "label-light-danger";
                                        tag_text = "Pendiente";
                                        
                                    
                                    }else{
                                        tag_color = "label-light-primary";
                                        tag_text = "Pagado";
                                    }
                                
                                return `<span class="label label-lg ${tag_color} label-inline">${tag_text}</span>`;
                            }
                        }, 
                        {
                            data: 'ID', 
                            render: function(data, type, full, meta){
                                return /* html */`
                                    <a @click="archivarSaldo()" data-toggle="tooltip" v-show="showModule" @submit.prevent="onSubmit" data-placement="top" data-original-title="Archivar" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-3">
                                        <i class="fa fa-archive "></i>
                                    </a>
                                    `;
                            }
                        }

                    ],
                    order: [],
                    pageLength: 100,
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
                    dom: 'rtip',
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
            $("#datatable-saldos-detalles_previous").trigger( "click" );
        },
       /*  show_modal_nueva_vista:function(_op, _id){
            
            if (_op == "insertar") {
                this.vista_a_editar = {};
                $("#modal-nueva-vista-label").html("Agregar Detalle");
                this.vista_a_editar.ID_INSTANCIA = "";
            }
            else if (_op == "editar") {
                $("#modal-nueva-vista-label").html("Editar Detalle");
                this.obtener_una_vista(_id);
                
            }
            this.opcion_guardado = _op;
            $("#modal-nueva-vista").modal("show");
        }, */
        show_modal_nuevo_detalle: function(folio,tienda) {
            $("#modal-ver-visitas").modal("show");
            this.showModule = false,
            this.id_balance = id_saldo
            this.mode = 'agregar';
            //console.log('Modo: ', this.mode);
        },
        show_modal_saldo_info: function(id) {
          //console.log(id);
          $("#modal-ver-visitas").modal("show");
          this.showModule = true,
          this.mode = 'editar';
          //console.log('Modo', this.mode ,'para id: ', id);
          this.getSaldo(id);
          
        },
        hide_moda_saldo: function(){
          $("#modal-ver-visitas").modal("hide");
          //console.log('Cerrar');
          this.id='';
          this.id_balance='';
          this.ammount='';
          this.id_Pago='';
          this.Pago='';
          this.Fecha_Pago='';
          this.account='';
          this.paymentPlace='';
        },
        // Funciones para modales
        archivarSaldo: async function(){
            Swal.fire({
              icon: "warning",
              title: "¡Atención!",
              text: "¿Estás seguro de querer archivar este detalle?",
              confirmButtonText: 'Sí',
              cancelButtonText: 'No',
              cancelButtonColor: "#C82333",
              showCancelButton: true,
            })
            .then( async resp => {
              if(resp.isConfirmed){
                await axios({
                  method: 'delete',
                  url: `${GLOBAL_APISERVER}/private/webinars/detalles/set/archivar`,
                  data: {
                    ID: this.id,
                    ID_SALDO: this.id_balance,
                  }
                })
                .then( (response) => { 
                  if(response.data.response == "success"){
                    Swal.fire({
                      icon: "success",
                      title: "¡Excelente!",
                      text: "Detalle archivado"
                    })
                    .then( resp => {
                      location.href = `./?view=cobranza_ffl-saldo&menu=cobranza_ffl-saldos&id=${this.id_balance}`;
                    })
                  } else {
                    Swal.fire({
                      icon: "error",
                      title: "¡Atención!",
                      text: "No se archivó el detalle"
                    })
                    console.log(response);
                  }
                })
              }
            })
        },
      
        guardarSaldo: async function (){
          if(this.mode == 'editar'){
            this.editarSaldo();
            //console.log('Editando');
            //console.log('Test: editar guardado');
            // location.reload()
          }
    
          if(this.mode == 'agregar'){
            this.nuevoSaldo();
            //console.log('Test: nuevo guardado');
            // location.reload()
          }
        },
      
        getSaldo: async function(id_usar) {
          await axios
          .get(`${GLOBAL_APISERVER}/private/webinars/detalles/saldo?id=${id_usar}`)
          .then (response => {
            let balance = response.data.data;
            console.log(balance[0]);
    
            this.id = balance[0].ID;
            this.id_balance = balance[0].ID_SALDO
            this.ammount = balance[0].MONTO;
            this.paymentMethod = '';
           /*  this.id_MP = balance[0].ID_MP; */
            this.id_Pago = balance[0].ID_PAGO;
            this.Pago = balance[0].PAGO;
            this.Fecha_Pago = balance[0].FECHA_PAGO;
            /* this.id_Stripe = balance[0].ID_STRIPE; */
            this.account = balance[0].CUENTA;
            this.paymentPlace = balance[0].LUGAR_COBRO;
            this.archived = balance[0].ARCHIVADO;
    
    
            
          })
        },
      
        editarSaldo: async function() {
          let response;
            response = await axios({
              method: 'put',
              url: `${GLOBAL_APISERVER}/private/webinars/detalles/editar/saldo`,
              data: {
                ID: this.id,
                ID_SALDO: this.id_balance,
                MONTO: this.ammount,
                ID_PAGO: this.id_Pago,
                PAGO: this.Pago,
                FECHA_PAGO: this.Fecha_Pago,
                CUENTA: this.account,
                LUGAR_COBRO: this.paymentPlace
              }
            })
      
     
          console.log(response);
          if(response.data.response == "success"){
            Swal.fire({
              icon: "success",
              title: "¡Excelente!",
              text: "Detalle actualizado"
            })
            .then( resp => {
              location.href = `./?view=cobranza_ffl-saldo&menu=cobranza_ffl-saldos&id=${this.id_balance}`;
            })
          } else {
            Swal.fire({
              icon: "error",
              title: "¡Atención!",
              text: "No se actualizó el detalle"
            })
            console.log(response);
          }
        },
      
        nuevoSaldo: async function() {
    
          let response;
            response = await axios({
              method: 'post',
              url: `${GLOBAL_APISERVER}/private/webinars/detalles/nuevo/saldo`,
              data: {
                ID: this.id,
                ID_SALDO: this.id_balance,
                MONTO: this.ammount,
                ID_PAGO: this.id_Pago,
                PAGO: this.Pago,
                FECHA_PAGO: this.Fecha_Pago,
                CUENTA: this.account,
                LUGAR_COBRO: this.paymentPlace,
              }
            });
          if(response.data.response == "success"){
            Swal.fire({
              icon: "success",
              title: "¡Excelente!",
              text: "Detalle insertado"
            })
            .then( resp => {
              location.href = `./?view=cobranza_ffl-saldo&menu=cobranza_ffl-saldos&id=${this.id_balance}`;
            })
          } else {
            Swal.fire({
              icon: "error",
              title: "¡Atención!",
              text: "No se insertó el detalle"
            })
            console.log(response);
          }
        },
    },
    filters: {
        divisa: function (value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            });
            return formatter.format(value);
        },
        fecha: function (value) {
            if (isNaN(parseFloat(value))) {
                return value;
            }
            return moment(value).format("LLL");
        },
    },
});