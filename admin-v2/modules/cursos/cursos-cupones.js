axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table:"",
        cupon: {},
        editar_cupon_fechas: false
    },
    mounted:function() {
        let th = this;
        $("#datatable-cupones").on("click", ".editar-cupon", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            th.show_modal_cupon("editar",id);
        });

        this.obtener_cupones();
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
    },
    methods: {
        obtener_cupones: function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/webinars/cupones/')
                .then(response => {
                   
                    let cupones = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-cupones').DataTable({
                        
                        data: cupones,
                        columns: [
                            {data: 'CUPON', className: "dt-center"}, 
                            {data: 'TIPO',   className: "dt-center"},
                            {data: 'VALOR',className: "dt-center"},
                            {data: 'MINIMO_COMPRA', className: "dt-center"},
                            {data: 'CONTADOR', className: "dt-center"},
                            {data: 'LIMITE', className: "dt-center"},
                            {data: 'ACTIVO', className: "dt-center", render: function(data, type, row, meta) {
                                let clase = '';
                                    let title = '';
                                    if(data == 1) {
                                        clase = 'label-success';
                                        title = 'activo'
                                    }else {
                                        clase = 'label-warning';
                                        title = 'inactivo'
                                    }
                                    return '<span class="label label-lg font-weight-bold ' + clase + ' label-inline">' + title + '</span>';
                            }},
                            {data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                                return ` <a  class="btn btn-icon btn-light btn-hover-primary btn-sm mx-3 editar-cupon" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar cupon">
                                <i class="flaticon2-pen text-primary"></i> `
                            }},
                           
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
                            info:           "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                            infoEmpty:      "No se encontraron productos",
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
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-cupones').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },    
        actualizar_tabla: function() {
            this.table.destroy();
            this.obtener_cupones();
        },
        show_modal_cupon: function(_op,_id){
            if (_op == "insertar") {
                this.cupon = { ACTIVO: true };
                $("#modal-nuevo-cupon-label").html("Agregar cupon");
            }
            else if (_op == "editar") {
                $("#modal-nuevo-cupon-label").html("Editar cupon");
                this.editar_cupon_fechas = true;
                this.obtener_un_cupon(_id);
              
            }
            
            $("#modal-cupon").modal("show");
        },
        obtener_un_cupon: function(_id){

            axios
            .get(GLOBAL_APISERVER + '/private/webinars/cupon/?id='+_id)
            .then(response => {
                console.log(response);
                if(response.data.response === "success"){
                    
                this.cupon = response.data.data;
                this.cupon.ACTIVO = this.cupon.ACTIVO == 1 ? true: false;
                
                if(this.cupon.FECHA_CREACION)
                {
                    this.cupon.FECHA_CREACION = this.cupon.FECHA_CREACION.split(' ')[0];
                }
                if(this.cupon.FECHA_ACTUALIZACION)
                {
                    this.cupon.FECHA_ACTUALIZACION = this.cupon.FECHA_ACTUALIZACION.split(' ')[0];
                }
                
            }
            })
            .catch(function (error) {
                console.log(error);
                
            })
        },
        guardar_cupon: function(){
                let th = this;
            if(this.cupon.ID){
               th.editar_cupon();
            }
            else{
                console.log("insertar");
               th.insertar_cupon();
            }

        },
        insertar_cupon: async function(){
            
            let th = this;
    		let post_data = {
                CUPON: this.cupon.CUPON,
                TIPO: this.cupon.TIPO,
                VALOR: this.cupon.VALOR,
                MINIMO_COMPRA: this.cupon.MINIMO_COMPRA,
                ACTIVO: this.cupon.ACTIVO ? 1: 0,
                LIMITE: this.cupon.LIMITE,
            }
            console.log(post_data);
            await axios.post(`${GLOBAL_APISERVER}/private/webinars/cupon/`,
            post_data) .then(function(response) {
               
                Swal.fire({
                    title: '¡Excelente!',
                    text: "Cupon agregado",
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Ok'
                  }).then((result) => {
                    th.actualizar_tabla();
                    $("#modal-cupon").modal("hide");
                  })
            
               
             })
             .catch(function(error){
                 console.log(error);
             });


        },
        editar_cupon: async function(){
            
            let th = this;
    		let put_data = {
                CUPON: this.cupon.CUPON,
                TIPO: this.cupon.TIPO,
                VALOR: this.cupon.VALOR,
                MINIMO_COMPRA: this.cupon.MINIMO_COMPRA,
                LIMITE: this.cupon.LIMITE,
                ACTIVO: this.cupon.ACTIVO ? 1: 0,
                ID: this.cupon.ID,
                FECHA_CREACION: this.cupon.FECHA_CREACION,
                FECHA_ACTUALIZACION: this.cupon.FECHA_ACTUALIZACION

            }

            if(this.cupon.FECHA_CREACION && this.cupon.FECHA_ACTUALIZACION)
            {
                const fecha_inicio = new Date(this.cupon.FECHA_CREACION);
                const fecha_final = new Date(this.cupon.FECHA_ACTUALIZACION);
                if(fecha_final < fecha_inicio)
                {
                    Swal.fire(
                    {
                        title: "Fechas inválidas",
                        text: "La fecha de finalización debe ser posterior a la fecha de inicio",
                        icon: "warning"
                    });
                    return false;
                }
            }
            console.log(put_data);
            await axios.put(`${GLOBAL_APISERVER}/private/webinars/cupon/`,
            put_data) .then(function(response) {
               
                Swal.fire({
                    title: '¡Excelente!',
                    text: "Cupon modificado",
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Ok'
                  }).then((result) => {
                    th.actualizar_tabla();
                    $("#modal-cupon").modal("hide");
                  })
            
               
             })
             .catch(function(error){
                 console.log(error);
             });


        },

        
    },
  
});