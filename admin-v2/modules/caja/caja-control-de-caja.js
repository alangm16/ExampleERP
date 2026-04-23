axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        ubicacion : 1,
        table:"",
        maximo: 0,
        minimo:0,
        total:0,
        etiquetas:[],
        tipo:"",
        ingreso:"",
        concepto:"",
        retiro:"",
    },
    mounted:function() {
        let th = this;
        this.obtener_datos();
        this.obtener_movimientos();
        
      
       /*  this.obtener_grafico(); */
      /*   this.obtener_caja(); */
    },
    methods: {
        obtener_grafico:function(data){ 
            let saldo=[];
            let etiquetas=[];
           for(i=0;i<data.length;i++){
                saldo.push(Math.abs(data[i]["SALDO"]));
                this.total=this.total+data[i]["SALDO"];
                etiquetas.push(data[i]["ETIQUETA"]);
           }
         
            const apexChart = "#chart_control";
		var options = {           
            series: saldo,
            labels:etiquetas,
			chart: {
				width: 400,
				type: 'pie',
			},
			
			responsive: [{
				breakpoint: 480,
				options: {
					chart: {
						width: 400
					},
					legend: {
						position: 'bottom'
					}
				}
			}],
        colors: ['#549413', '#1D45E0', '#74E006', '#E04A1D', '#942B0C']
		};

		var chart = new ApexCharts(document.querySelector(apexChart), options);
		chart.render();
        jQuery(document).ready(function () {
            KTApexChartsDemo.init();

        });
        this.comparar();
        

        },
        comparar: function(){
            if(this.total>this.maximo) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Advertencia',
                    text: 'Se a excedido el limite maximo en la caja',
                   
                  })
            }else if (this.total<this.minimo){
                Swal.fire({
                    icon: 'warning',
                    title: 'Advertencia',
                    text: 'Hay poco dinero en la caja',
                   
                  })
            }
        },
        obtener_datos:function(){
            axios
            .get(GLOBAL_APISERVER + '/private/control-caja/caja_configuracion/'
                )
            .then(response => { 
                console.log(response);
                if(response.data.errors=="No hay datos para esta combinación de parámetros")
                {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Advertencia',
                        text: 'No se han definido algunos datos en la configuracion',
                       
                      })
                    
                }else{
                    this.maximo=response.data.data.MAXIMO;
                    this.minimo=response.data.data.MINIMO;
                }
             
                                    
                
                
            })
            .catch(function (error) {
                console.log(error);
            })
        },
        ingreso_modal: function () {
            axios
            .get(GLOBAL_APISERVER + '/private/control-caja/caja_etiquetas/'
                )
            .then(response => { 
                
              this.etiquetas=response.data.data;
               console.log(this.etiquetas)                     
                
                
            })
            .catch(function (error) {
                console.log(error);
            })
            $("#modal-nuevo-ingreso").modal("show");

        },
        retiro_modal: function () {
            axios
            .get(GLOBAL_APISERVER + '/private/control-caja/caja_etiquetas/'
                )
            .then(response => { 
                
              this.etiquetas=response.data.data;
               console.log(this.etiquetas)                     
                
                
            })
            .catch(function (error) {
                console.log(error);
            })
            $("#modal-nuevo-retiro").modal("show");

        },
        guardar:function(tipo){ 

            let post_data = {
                TIPO_DE_CAJA: this.tipo,
                CONCEPTO: this.concepto,
                ENTRADA: this.ingreso,
                SALIDA: this.retiro,
                
            }
            if(tipo==="ingreso"){
                post_data.SALIDA=undefined;
               
            }else{
                post_data.ENTRADA=undefined;
            }
            console.log(post_data);
            axios
                .post(
                    GLOBAL_APISERVER + '/private/control-caja/movimientos/',
                    post_data
                )
                .then(response => {
                    console.log(response);
                    if (response.data.response == "success") {

                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Se ha guardado el "+tipo,
                            icon: "success",
                            
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }});

                     
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });

        },
        crear_tabla: function(datos){
           
            this.table = $('#datatable-etiquetas').DataTable({
                data: datos,
               
                 paging: false, 
                 searching: false,
                 scrollCollapse: false,
                 scrollX: false,
                columns: [

                    {data:'ETIQUETA'},
                   
                    {data:'SALDO'},
                   
                ],
                
                order: [],
                ordering: false,
                        bInfo: false,
                language: {
                    processing:     "Procesando...",
                    search:         "",
                    lengthMenu:     "Mostar _MENU_ registros",
                    info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty:      "No se encontraron ventas",
                    infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                    infoPostFix:    "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords:    "No se encontraron registros de venta",
                    emptyTable:     "No se encontraron registros",
                    aria: {
                        sortAscending:  ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },
                
                
            });                    
            $('[data-toggle="tooltip"]').tooltip();
            
            KTApp.unblockPage();
        
        },
        obtener_movimientos:async function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
        	let th = this;
              axios
                .get(GLOBAL_APISERVER + '/private/control-caja/movimientos/'
                    )
                .then(response => { 
                    
                    
                    let movimientos = response.data.response === "success" ? response.data.data : [];
                   let etiquetas = response.data.etiquetas;
                   for (var i = 0; i< movimientos.length; i++) {
                    movimientos[i].HORA=movimientos[i].FECHA_CREACION.substr(11,18);
                    movimientos[i].FECHA_CREACION = movimientos[i].FECHA_CREACION.substr(0,10).split('-').reverse().join('/'); 
                  
                }
                   
                   
                      this.crear_tabla(etiquetas);
                      this.obtener_grafico(etiquetas);
                    
                    this.table = $('#datatable-movimientos').DataTable({
                        responsive: true,
                        paging: false,
                        scrollY: "400px",
                        scrollCollapse: true,
                        searching: false,
                        data: movimientos,
                        
                       
                        columns: [

                            {data:'FECHA_CREACION'},
                            {data: 'CONCEPTO',render : function(data, type, full, meta) {
                                if(data.length>50){
                                    let movimientos = JSON.parse(data);
                                    let size = movimientos.length;
                                    let movimientos_template = "";
                                    for (let j = 0; j < size ; j++) {
                                        movimientos_template += `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">${movimientos[j].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())} <span class="text-muted font-weight-bold">${movimientos[j].CATEGORIA} (${movimientos[j].SKU})</span></span>`;
                                        if(j !== size -1) movimientos_template += "<br>";
                                    }
                                    data = movimientos_template;
                                    return data;
                                 }else{
                                 return data;
                              }
                            }},
                            {data:'TIPO_DE_CAJA'},
                            {data:'ENTRADA'},
                            {data:'SALIDA'},
                            {data:'SALDO'},
                           
                        
                           
                        ],
                        
                        order: [],
                        language: {
                            processing:     "Procesando...",
                            search:         "",
                            lengthMenu:     "Mostar _MENU_ registros",
                            info:           "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty:      "No se encontraron ventas",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron registros de venta",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        ordering: false,
                        bInfo: false,
                        
                        
                    });                    
                    $('[data-toggle="tooltip"]').tooltip();
                    
                    KTApp.unblockPage();
                    
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },    
        
        
    },
});