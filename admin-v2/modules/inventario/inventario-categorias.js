axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

function handleSelectedItems(item) {
    if(app.categorias_selected.indexOf(item) == -1)
        app.categorias_selected.push(item);
    else
        app.categorias_selected.splice(app.categorias_selected.indexOf(item), 1);

    if(app.categorias_selected.length > 0)
        document.getElementById('acciones-en-lote').style.display = 'block';
    else
        document.getElementById('acciones-en-lote').style.display = 'none';
}

var app = new Vue({
    el: '#vue-content',
    data: {
        message: 'Hola Vue!',
        table: '',
        categoria:'',
        fecha: '',
        op_guardado:'',
        id_categoria:'',
        categorias_selected: [],
    },
    mounted: async function() {
        let th= this;
        this.obtener_categorias();
        let date = new Date();
        this.fecha = this.date = date.getFullYear() + "-" + ("0" + (date.getMonth() + 1)).slice(-2) + "-" + ("0" + (date.getDate())).slice(-2) + " ";
         $("#datatable-categorias").on("click", ".editar-categoria", function() {
            let lote = $(this)[0];
            let id_categoria = $(lote).attr("key");
            th.id_categoria=id_categoria;
            th.show_modal_nueva_categoria('editar',id_categoria);
        });
         $("#datatable-categorias").on("click", ".eliminar-categoria", function() {
            let lote = $(this)[0];
            let id_categoria = $(lote).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "La categoría ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                }).then(function(result) {
                    if (result.value) {
                        th.eliminar_categoria(id_categoria);
                    }
                });
        });
    },
    methods:{
            obtener_categorias: function() {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                axios
                .get(GLOBAL_APISERVER + "/private/inventario/categorias/activas/")
                .then(response => {
                        //console.log(response);
                        if (response.response === "error") return toastr.error("Algo salio mal");
                        let categorias = response.data.data;
                        this.crear_tabla(categorias);
                        KTApp.unblockPage();
                    })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
            },
            crear_tabla: function(categorias) {
                let th= this;
                this.table = $('#datatable-categorias').DataTable({
                    responsive: true,
                    data: categorias,
                    columns: [
                    {
                        data: 'ID',
                        render: function(data, type, full, meta) {
                                return `
                                    <label style="max-width: 24px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                        <input type="checkbox" value="1">
                                        <span onclick="handleSelectedItems(${data})"></span>
                                    </label>
                                    `;
                            }
                    },
                    {data: 'ID'},
                    {data: 'CATEGORIA'},
                    {data: 'CANTIDAD'},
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
                        infoFiltered:   "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                        infoPostFix:    "",
                        loadingRecords: "Cargando Registros",
                        zeroRecords:    "No se encontraron categorías",
                        emptyTable:     "No se encontraron categorías",
                        aria: {
                            sortAscending:  ": activer pour trier la colonne par ordre croissant",
                            sortDescending: ": activer pour trier la colonne par ordre décroissant"
                        }
                    },
                });
                const rows = document.getElementById('datatable-categorias')
                    .getElementsByTagName('tbody')[0]
                    .getElementsByTagName('tr')

                for (let row of rows) {
                    const cells = row.getElementsByTagName('td')
                    const id = cells[1].innerHTML

                    for (let i = 1; i < cells.length; i++) {
                        cells[i].addEventListener('click', function() {
                            window.location.href = "./?view=inventario-categoria&menu=inventario-categorias&id="+id;
                        })
                    }
                }
            },
            show_modal_nueva_categoria:function(_op, _id){
                if (_op == "insertar") {
                    this.id_categoria = '';
                    $("#modal-nueva-categoria-label").html("Agregar nueva categoría");
                }
                else if (_op == "editar") {
                    $("#modal-nueva-categoria-label").html("Editar categoría");
                    this.id_categoria = _id;
                    this.obtener_categoria();
                }
                this.op_guardado = _op;
                $("#modal-nueva-categoria").modal("show");
            },
            limpiar_campos:function()
            {
                this.categoria="";
            },
            guardar_categoria: function(){
                if (this.op_guardado == "insertar") {
                    this.insertar_categoria();
                }
                else if (this.op_guardado == "editar") {
                    this.editar_categoria();
                }
            },
            insertar_categoria: function()
            {
                let post_data=
                {
                    CATEGORIA: this.categoria,
                    FECHA_CREACION: this.fecha
                }
                axios.post(GLOBAL_APISERVER + '/private/inventario/categoria/', post_data
                    ).then(function(response) {
                            if(response.data.response === "success"){
                                Swal.fire({
                                    title: "¡Excelente!",
                                    text: "Categoría agregada",
                                    icon: "success",
                                    comfirmButtonText: "Ok"
                                }).then(result => {
                                    if (result.isConfirmed) {
                                        location.reload();
                                    }else{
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
            editar_categoria: function()
            {
                let put_data=
                {
                    ID: this.id_categoria,
                    CATEGORIA: this.categoria,
                    FECHA_ACTUALIZACION: this.fecha
                }
               axios.put(GLOBAL_APISERVER + '/private/inventario/categoria/', put_data
                ).then(function(response) {
                      //  console.log(response)
                      if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Categoría actualizada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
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
            obtener_categoria: function()
            {
                axios.get(GLOBAL_APISERVER+'/private/inventario/categoria/?id='+this.id_categoria)
                .then(response => { 
                       // console.log(response);
                        if (response.response === "error") return toastr.error("Algo salio mal");
                        this.categoria=response.data.data.CATEGORIA;
                    })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
            },
            eliminar_categoria: function(id)
            {
                if(id == null) id = this.id_categoria;
                axios.delete(GLOBAL_APISERVER+'/private/inventario/categoria/?id='+id)
                .then(response => { 
                       // console.log(response);
                        if (response.response === "error") return toastr.error("Algo salio mal");
                         Swal.fire("¡Eliminado!", "La categoría ya fue eliminada", "success");
                         this.actualizar_tabla();
                    })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
                .finally(function () {
                    window.location.reload();
                });
            },
            borrar_en_lote: function() {
                this.categorias_selected.forEach(function(id){
                    app.eliminar_categoria(id);
                });
            },
            actualizar_tabla: function()
            {
                this.table.destroy();
                this.obtener_categorias();
            }
    }
})

