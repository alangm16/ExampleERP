axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
        saldo: {},

        //Modal
        showModule: true,
        mode: '',
        id_balance: '',
        id: '',
        ammount: 0,
        paymentMethod: '',
        id_MP: '',
        id_Stripe: '',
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
                this.saldo = saldo.SALDO;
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
                        {data: 'TIPO_PAGO'},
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
                                    <a href="./?view=cobranza_ffl-saldo&menu=cobranza_ffl-saldos&id=${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3" data-toggle="tooltip" data-placement="top" data-original-title="Ver Detalles">
                                        <i class="flaticon2-magnifier-tool text-primary"></i>
                                    </a>
                                    <button value="${data}" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3 arch-sald" data-toggle="tooltip" data-placement="top" data-original-title="Ver Detalles">
                                        <i class="fas fa-archive"></i>
                                    </button>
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
        show_modal_nueva_vista:function(_op, _id){
            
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
        },
        show_modal_ver_visitas: function(folio,tienda) {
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
                      location.href = `./?view=cobranza_ffl-saldos-detalles&menu=cobranza_ffl-saldos&id=${this.id_balance}`;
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
              location.href = `./?view=cobranza_ffl-saldos-detalles&menu=cobranza_ffl-saldos&id=${this.id_balance}`;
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
              location.href = `./?view=cobranza_ffl-saldos-detalles&menu=cobranza_ffl-saldos&id=${this.id_balance}`;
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
        }
    }
});