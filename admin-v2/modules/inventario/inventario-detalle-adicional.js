axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        modulos: [],
        table:"",
        id: null,
        caracteristica_a_editar: {},
        categoria: [],
        nombreCaracteristica:"",
        caracteristica_a_editar:{},
        allCategorias: false
    },
    mounted:function(){
        let th = this;
        this.obtener_categoria();
        this.busca_caracteristicas(); 
        $("#datatable-caracteristicas").on("click", ".editar-caracteristica", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
            let categoria = $(self_input).closest('tr').find('td:eq(2)').text().trim();
            th.show_modal_nueva_caracteristica("editar",id, categoria);
        }); 
        $("#datatable-caracteristicas").on("click", ".eliminar-caracteristica", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");
           th.validacion(id);
        }); 
        $('#export_pdf').on('click', e => {
            e.preventDefault();
            this.table.button(4).trigger();
        });          
    },
    methods: {
        validacion: function(index){
            Swal.fire({
                title: '¿Estas seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText:'Cancelar',
                confirmButtonText: 'Si, eliminar'
              }).then((result) => {
                if (result.isConfirmed) {
                  this.eliminar_caracteristica(index);
                }
              })
        },
        guardar_caracteristica:async function(){
            let th = this;
        	let carac=this.caracteristica_a_editar.CARACTERISTICA.toUpperCase();
            if(this.allCategorias){
                this.nombreCaracteristica = null;
            }
            let post_data = {
            	CARACTERISTICA: carac,
            	DESCRIPCION: this.caracteristica_a_editar.DESCRIPCION,
            	ID_CATEGORIA: this.nombreCaracteristica,
            	
            }
            console.log(post_data);
            await axios.post(GLOBAL_APISERVER + '/private/inventario/producto_carateristica/', post_data
            	).then(function(response) {
            		if (response.data.response == "success") {
            			Swal.fire("¡Excelente!", "Caracteristica  guardada", "success");
                        $("#imagen").css({ 'background-image' : '' });
                        location.reload();
            		}
            		else if(response.data.response === "warning"){
                        Swal.fire({
                            title: "¡Atención!",
                            text: response.data.message,
                            icon: "warning",
                            comfirmButtonText: "Ok"
                        })
                    }
                    else{
                        toastr.error(response.data.message);   
                    }
            	})
            	.catch(function(error){
            		console.log(error);
            	});
        },
        editar_caracteristica: function()
        {
            
            let th = this;
            let carac=this.caracteristica_a_editar.CARACTERISTICA.toUpperCase();
            if(this.allCategorias){
                this.nombreCaracteristica = null;
            }
    		let put_data = {
                ID:this.id,
                CARACTERISTICA: carac,
            	DESCRIPCION: this.caracteristica_a_editar.DESCRIPCION,
            	ID_CATEGORIA: this.nombreCaracteristica,
            }
            axios.put(GLOBAL_APISERVER + '/private/inventario/carateristica_editar/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Categoria actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        })
                        location.reload();
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        }
        ,eliminar_caracteristica:  function(_id){
            axios
                .delete(GLOBAL_APISERVER + '/private/inventario/producto/caracteristicas_delete/?id='+_id)
                .then(response => {
                    if(response.data.response === "error") return toastr.error(response.data.message);
                    Swal.fire("Eliminado!", "El producto fue eliminado", "success");
                    this.actualiza_tabla();
                })
                .catch(error => {
                    console.log(error);
                });
        },
        busca_caracteristicas:async function() {
            let th = this;
            await axios
                .get(GLOBAL_APISERVER + '/private/inventario/producto/caracteristicas_adicionales/')
                .then(response => {
                    console.log(response); 
                    let modulos = response.data.data;
                    th.moduls = modulos;
                    
                    this.table = $('#datatable-caracteristicas').DataTable({
                        responsive: true, 
                        data: modulos,
                        columns: [
                            {data: 'CARACTERISTICA'}, 
                            {data: 'DESCRIPCION'},
                            {data: function(row) {
                                if(row.CATEGORIA){
                                    return row.CATEGORIA;
                                } else {
                                    return 'TODAS';
                                }
                            }},
                            {data: 'ID'},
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
                                    return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-caracteristica" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar caracteristica">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- <a  class="btn btn-link-danger btn-outline-danger btn-sm btn-icon mr-2 eliminar-caracteristica" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar caracteritica">
                                    <i class="fas fa-trash-alt"></i>
                                </a> -->
                                `;
                                           
                                            
                                   
                                },
                            }
                        ],
                    });

 
                    
                    
                })
                .catch(function (error) {
                    console.log(error);
                })
            $('[data-toggle="tooltip"]').tooltip();
        },
        btn_guardar_caracteristica_modal: function() {
            if (this.opcion_guardado == "insertar") {
               this.guardar_caracteristica();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_caracteristica();
            }
        },
        show_modal_nueva_caracteristica:function(_op,_id, _categoria){
            this.id=_id;
            this.allCategorias = false;
            if (_op == "insertar") {
                this.caracteristica_a_editar = {};
                $("#modal-nueva-caracteristica-label").html("Agregar caracteristica");
                this.caracteristica_a_editar.ID_MODULO =_id;
                this.nombreCaracteristica="";
            }
            else if (_op == "editar") {
                $("#modal-nueva-caracteristica-label").html("Editar Caracteristica");
                
                this.obtener_caracteristica(_id,_categoria);
            }
            
            this.opcion_guardado = _op;
            $("#modal-nueva-caracteristica").modal("show");
        },
        obtener_caracteristica: async function(_id,_categoria){
            if(_categoria == "TODAS"){
                axios
                .get(GLOBAL_APISERVER + '/private/inventario/producto/caracteristica_cat_null/?id='+_id)
                .then(response => {
                    
                    let {CARACTERISTICA,DESCRIPCION,ID_CATEGORIA } = response.data.data; 
                    this.caracteristica_a_editar = {CARACTERISTICA,DESCRIPCION,ID_CATEGORIA };
                    this.allCategorias = true;
                })

                .catch(function (error) {
                    console.log(error);
                });
            }else{
                axios
                .get(GLOBAL_APISERVER + '/private/inventario/producto/caracteristica_adicional/?id='+_id)
                .then(response => {
                    
                    let {CARACTERISTICA,DESCRIPCION,CATEGORIA,ID_CATEGORIA } = response.data.data; 
                    this.caracteristica_a_editar = {CARACTERISTICA,DESCRIPCION,CATEGORIA,ID_CATEGORIA }; 
                    this.nombreCaracteristica=this.caracteristica_a_editar.ID_CATEGORIA;
                    this.allCategorias = false;
                })

                .catch(function (error) {
                    console.log(error);
                });
            }   
        },
        obtener_categoria: function(){
            axios
            .get(GLOBAL_APISERVER + '/private/inventario/producto/carategoria/')
            .then(response => {
                this.categoria = response.data.data;
            })

            .catch(function (error) {
                console.log(error);
            });
        },
        actualiza_tabla:function() {
            this.table.destroy();
            this.busca_caracteristicas();
        },
    },
});