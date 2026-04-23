axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: "#vue-content",
	data: {
		table: "",
	},
	created: function() {
		this.obtener_pagos();
	},
	mounted: function() {
        let th = this;
        $("#datatable-pagos").on("click", ".marcar_pagado", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("pagoId");
            Swal.fire({
                title: "¿Estás seguro de marcar el saldo como pagado?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, saldar deuda!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                }).then(function(result) {
                    if (result.value) {
                        th.pagar_adeudo(id);
                    }
                });
        });
	},
	methods: {
		obtener_pagos: function() {
			axios
				.get(GLOBAL_APISERVER + '/private/ubari/pagos/expedientes/clientes/')
				.then(response => {
					if(response.data.message === "error") return toastr.error("Algo salio mal");
                    this.crear_tabla_pagos(response.data.data);                    
                })
				.catch(error => {
					console.log(error);
				})
		},
		crear_tabla_pagos: function(pagos) {
			let th = this;
            KTApp.blockPage({
              overlayColor: '#000000',
              state: 'primary',
              message: 'Procesando...'
            });
            this.table = $('#datatable-pagos').DataTable({
                responsive: true,
                data: pagos,
                columns: [
                    {data: 'NOMBRE'},
                    {data: 'EMAIL'},
                    {data: 'PAGO'},
                    {data: 'CANTIDAD', className: "dt-right"},
                    {data: 'ESTATUS_PAGO'},
                    {data: 'FECHA_LIMITE'},
                    {data: 'ID_LOTE'},
                    {data: 'ID_PAGO', visible: false},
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
                    infoEmpty:      "No se encontraron pagos",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros de pagos",
                    emptyTable:     "No se encontraron pagos",
                            /*aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }*/
                },
                columnDefs: [
                {
                    targets: -2,
                    orderable: false,
                    className: "dt-center",
                    render: function(data, type, row, meta) { 
                        return `
                        <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 marcar_pagado" pagoId="${row["ID_PAGO"]}" data-toggle="tooltip" data-placement="top" data-original-title="Marcar como pagado">
                            <i class="icon-xl la la-clipboard-check"></i>
                        </a>
                        <a href="./?view=ubari-expediente-lote&amp;menu=ubari-expediente-lote&id_lote=${data}&tab=control_pagos" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Control de pagos">
                            <i class="far fa-money-bill-alt"></i>
                        </a>
                        `;
                    },
                },
                {
                    targets: -4,
                    render: function(data, type, full, meta) {
                        let status = {
                            "adeudo": {'title': 'adeudo', 'class': ' label-light-danger'},
                            "pagado": {'title': 'pagado', 'class': ' label-light-success'},
                        };
                        if (typeof status[data] === 'undefined') {
                            return data;
                        }
                        return '<span class="label label-lg font-weight-bold' + status[data].class + ' label-inline">' + status[data].title + '</span>';
                    },
                },
                {
                    targets: -5,
                    render: function(data, type, full, meta) {
                        return "$" + th.formatear_numero(data);
                    },
                },
                {
                    targets: -3,
                    render: function(data, type, full, meta) {

                        // Variables para semaforo de pagos
                    	let semaforo_fecha = {
                            "danger": {'class': ' label-light-danger'},
                            "warning": {'class': ' label-light-warning'},
                            "success": {'class': ' label-light-success'},
                        };

                        let dif_danger = 3;
                        let dif_warning = 7;
                        let dif_success = 14;
                        let current_date = new Date();


                    	// Dar formata a la fecha
                        let date = data.split("-");
                        let fecha_pago = new Date(date[0], date[1]-1, date[2]);
                        let options = { year: 'numeric', month: 'long', day: 'numeric' };
                        fecha_pago_text = fecha_pago.toLocaleDateString("es-ES", options);
                        let aux_fecha = fecha_pago_text.split(" ");
                        fecha_pago_text = aux_fecha[0] + '-' + aux_fecha[2].toUpperCase().slice(0,3) + '-' + aux_fecha[4];

                        let res = th.diferencia_fechas(current_date, fecha_pago);
                        
                        switch(true) {
                            case (res < dif_danger):
                                return `<span class="label label-lg font-weight-bold label-inline ${semaforo_fecha["danger"].class}"> ${fecha_pago_text} </span>`; 
                            break;
                            case res < dif_warning:
                                return `<span class="label label-lg font-weight-bold label-inline ${semaforo_fecha["warning"].class}"> ${fecha_pago_text} </span>`; 
                            break;
                            case res >= dif_success:
                                return `<span class="label label-lg font-weight-bold label-inline ${semaforo_fecha["success"].class}"> ${fecha_pago_text} </span>`; 
                            break;
                            default:
                                return `<span class="label label-lg font-weight-bold label-inline"> ${fecha_pago_text} </span>`; 
                            break;
                        }
                        //return data.substr(0,10).split('-').reverse().join('/');
                    },
                },
                ],
            });
            $('[data-toggle="tooltip"]').tooltip();
            $('#datatable-lotes').on( 'draw.dt', function () {
                $('[data-toggle="tooltip"]').tooltip();
            });
            KTApp.unblockPage();
		},
        pagar_adeudo: function(id_pago) {
            let fecha_pago = new Date(); 
            let fecha_pago_concat = fecha_pago.getFullYear() + '-' + (fecha_pago.getMonth() + 1) + '-' + fecha_pago.getDate();
            let put_data = {
                ESTATUS: "pagado",
                ID: id_pago,
                FECHA_ACREDITADA: fecha_pago_concat
            }
            console.log(put_data);
            axios
            .put(GLOBAL_APISERVER + '/private/ubari/pago/estatus/', put_data)
            .then(response => {
                console.log(response);
                if(response.data.response === "error") return toastr.error(response.data.message);
                Swal.fire("Excelente!", "Adeudo pagado" , "success");
                this.table.destroy();
                this.obtener_pagos();
            })
            .catch(e => {
                console.log(e);
            })
        },
		formatear_numero: function (number) {
            const exp = /(\d)(?=(\d{3})+(?!\d))/g;
            const rep = '$1,';
            return number.toString().replace(exp,rep);
        },
        diferencia_fechas: function(date1, date2) {  
          const date1utc = Date.UTC(date1.getFullYear(), date1.getMonth(), date1.getDate());
          const date2utc = Date.UTC(date2.getFullYear(), date2.getMonth(), date2.getDate());
          day = 1000*60*60*24;
          return(date2utc - date1utc)/day
        }
  }
});