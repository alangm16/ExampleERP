axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

var app = new Vue({
    el: '#vue-content',
    data: {
        puestos: [],
        table: "",
        infoPuesto: {PUESTO: '', EMPRESA: ''}
    },
    mounted: async function () {
        let th = this;
        await this.obtenerPuestos();
        $("#datatable-puestos").on("click", ".eliminar-puesto", function() {
            let self_input = $(this);
            let puesto = $(this)[0];
            let id = $(puesto).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El puesto ya no estará disponible",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function(result) {
                if (result.value) {
                    th.eliminar_puesto(id);
                }
            });
        });
        $("#datatable-puestos").on("click", ".editar-puesto", function() {
            let self_input = $(this);
            let puesto = $(this)[0];
            let id = $(puesto).attr("key");
            th.editarPuesto(id);
        });
    },
    methods: {
        obtenerPuestos: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_todos_puestos_recursos_humanos/")
            .then(response => {
                //console.log(response)
                this.puestos = response.data.data;
                this.buildTable();
            }).catch(error => {
                console.log(error);
            });
        },
        buildTable: function(){
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            this.table = $('#datatable-puestos').DataTable({
                responsive: true,
                data: this.puestos,
                columns: [
                    {data: 'PUESTO'},
                    {data: 'EMPRESA'},
                    { data: 'ID', className:"dt-center", render: function(data, type, full, meta) { 
                        return `<a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-puesto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar puesto">
                            <i class="fas fa-edit"></i>
                        </a>                                      
                        <a class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2 eliminar-puesto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar puesto">
                            <i class="fas fa-trash"></i>
                        </a>
                            `;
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
                    infoEmpty: "No se encontraron proyectos",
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
                pageLength: 50
            });
            KTApp.unblockPage();
        },
        eliminar_puesto: async function(id){
            await axios.put(GLOBAL_APISERVER + "/private/vindgroup/delete/puesto_salvacon_rrhh/?id=" + id)
            .then(response => {
                //console.log(response)
                if(response.data.response == "success"){
                    Swal.fire({
                        icon: 'success',
                        title: '¡Excelente!',
                        text: 'Puesto eliminado correctamente',
                        showButtonConfirm: true,
                        textButtonConfirm: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se ha podido eliminar el puesto, intente más tarde'
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        },
        editarPuesto: async function(id){
            await axios.get(GLOBAL_APISERVER + "/private/vindgroup/obtener_puesto/especifico_editar/?id="+id)
            .then(response => {
                //console.log(response)
                this.infoPuesto = response.data.data;
                $("#modal-editar-puesto").modal("show");
            }).catch(error => {
                console.log(error);
            });
        },
        nuevoPuesto: async function(){
            $("#modal-nuevo-puesto").modal("show");
        },
        actualizarPuesto: async function(){
            await axios.put(GLOBAL_APISERVER + "/private/vindgroup/update_puesto/salvacon_rrhh/",this.infoPuesto)
            .then(response => {
                //console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        icon: 'success',
                        title: '¡Excelente!',
                        text: 'Puesto actualizado correctamente',
                        showButtonConfirm: true,
                        textButtonConfirm: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se ha podido actualizar el puesto, intente más tarde'
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        },
        agregarPuesto: async function(){
            await axios.post(GLOBAL_APISERVER + "/private/vindgroup/insert_puesto_nuevo/salvacon_rrhh/", this.infoPuesto)
            .then(response => {
                console.log(response);
                if(response.data.response == "success"){
                    Swal.fire({
                        icon: 'success',
                        title: '¡Excelente!',
                        text: 'Puesto agregado correctamente',
                        showButtonConfirm: true,
                        textButtonConfirm: 'Aceptar'
                    }).then(value => {
                        if(value.isConfirmed){
                            location.reload();
                        }
                    })
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se ha podido agregar el puesto, intente más tarde'
                    })
                }
            }).catch(error => {
                console.log(error);
            });
        }
    },
});