axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let selected_items = []

function handleSelectedItems (id) {
    if(!selected_items.includes(id))
        selected_items.push(id);
    else
        selected_items = selected_items.filter(function(value){
            return value != id;
        })

    if(selected_items.length == 0)
        document.getElementById('acciones-en-lote').style.display = 'none';
    else
        document.getElementById('acciones-en-lote').style.display = 'inline-block';
}
document.getElementById('acciones-en-lote').style.display = 'none';
var app = new Vue({
	el: '#vue-content',
    data: {
        table:"",
        button_quitar_imagen: false,
        ad_a_editar: {},
        imagen: null,
        opcion_guardado: "",
        id_tab: null,
    },
    mounted:function() {
        this.id_tab=id_tab;
        let th = this;
        this.obtener_accesos_directos();
        $("#nuevo_acceso_directo").on('click', function() {
            th.show_modal_nuevo_acceso_directo('insertar')
        });
        let foto_profesor = new KTImageInput('imagen');
        foto_profesor.on('change', function(imageInput) {
            $("#imagen").css({ 'background-image' : '' });
            $("#image-wrapper").css("background-position", `center`); 
        });
        /* $("#datatable-accesos-directos").on("click", ".editar-acceso-directo", function() {
            let self_input = $(this);
            let ad = self_input[0];
            let id = $(ad).attr("adId");
            th.show_modal_nuevo_acceso_directo("editar",id);
        }); */
        $('#datatable-accesos-directos').on("click", ".eliminar-acceso-directo", function() {
            let self_input = $(this);
            let ad = $(this)[0];
            let id = $(ad).attr("adId");
            Swal.fire({
                title: "¿Estás seguro de eliminarlo?",
                text: "El acceso ya no estará disponible en el punto de venta ni aparecerá en la tabla de accesos directos",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, eliminarlo!",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
                }).then(function(result) {
                    if (result.value) {
                        th.eliminar_acceso_directo(id);
                    }
                });
        });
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
        obtener_accesos_directos:function() {
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let status = "";
            switch(id_tab) {
                case 1:
                    status = "todos";
                break;
                case 2:
                    status = "activos";
                break;
                case 3:
                    status = "borradores";
                break;
                case 4:
                    status = "archivados";
                break;
                default:
                    return toastr.error("No existe ese tipo de ordenes");
                break;
            }
            this.status=status;
        	let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/shortcuts/?status='+status)
                .then(response => { 
                    console.log(response);
                    let accesos_directos = response.data.response === "success" ? response.data.data : [];
                    this.table = $('#datatable-accesos-directos').DataTable({
                        responsive: true,
                       
                        data: accesos_directos,
                        columns: [
                            {data: 'ID', width: "0.1%",
                            render: function(data, type, full, meta) {
                                return `<label style="color: #fff;font-size: 1px;">${data}</label>`;
                            }},
                            {data: 'ID', width: "1%",
                            render: function(data, type, full, meta) { 
                                return `
                                    <label style="max-width: 24px; margin-left:-25px" class="checkbox checkbox-lg checkbox-lg flex-shrink-0">
                                        <input type="checkbox" value="1">
                                        <span onclick="handleSelectedItems(${data})"></span>
                                    </label>
                                    `;
                            }},
                            {data: 'IMAGEN', render: function(data) {
                                if(!data) {
                                    return '<div class="symbol symbol-70 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                }
                                else{
                                    return `<div class="symbol symbol-70 symbol-sm flex-shrink-0"><img src="${GLOBAL_PUBLIC_REPO}/${data}" alt="Sin imágen"></div>`;
                                }
                            }},
                            {data: 'NOMBRE'},
                           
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
                            infoEmpty:      "No se encontraron ventas",
                            infoFiltered:   "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix:    "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords:    "No se encontraron accesos directos",
                            emptyTable:     "No se encontraron registros",
                            aria: {
                                sortAscending:  ": activer pour trier la colonne par ordre croissant",
                                sortDescending: ": activer pour trier la colonne par ordre décroissant"
                            }
                        },
                        columnDefs: [
							{
								targets: -1,
								orderable: false,
							}
						],
                    });
                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-accesos-directos').on( 'draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    KTApp.unblockPage();
                    let registros = document
                        .getElementById('datatable-accesos-directos')
                        .getElementsByTagName('tr')

                    for (let registro of registros) {
                        let celdas = registro.getElementsByTagName('td')
                        if(celdas[0] != undefined){
                            let id = celdas[0].innerText
                            for (let i = 2; i <= celdas.length - 1; i++) {
                                celdas[i].onclick = () => {
                                    th.show_modal_nuevo_acceso_directo("editar",id);
                                }
                            }
                        }
                    }
                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                })
        },
        obtener_un_acceso_directo: function(_id) {
            axios
            .get(GLOBAL_APISERVER + '/private/inventario/shortcut/?id='+_id)
            .then(response => {
                let { ID, IMAGEN, NOMBRE } = response.data.data;
                this.ad_a_editar = { ID, IMAGEN, NOMBRE };
                this.imagen = IMAGEN;
                if(this.imagen) {
                    $("#imagen").css({ 'background-image' : `` });
                    $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${this.imagen}')`)  
                                       .css("background-position", `center`); 
                }else {
                    $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                    $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                       .css("background-position", `center`); 
                }
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        show_modal_nuevo_acceso_directo:function(_op, _id) {
            if (_op == "insertar") {
                this.ad_a_editar = {};
                $("#imagen").css({ 'background-image' : `assets/media/clever/no-image.png` });
                $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)  
                                    .css("background-position", `center`); 
                this.imagen = null;
                $("#modal-nuevo-ad-label").html("Agregar acceso directo");
            }
            else if (_op == "editar") {
                $("#modal-nuevo-ad-label").html("Editar acceso directo");
                this.obtener_un_acceso_directo(_id);
            }
            this.opcion_guardado = _op;
            $("#modal-nuevo-ad").modal("show");
        },
        guardar_acceso_directo: function() {
            if (this.opcion_guardado == "insertar") {
                this.insertar_acceso_directo();
            }
            else if (this.opcion_guardado == "editar") {
                this.editar_acceso_directo();
            }
        },
        insertar_acceso_directo: async function(opcion) {
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0){
                this.imagen = null;
                this.ad_a_editar.IMAGEN = null;
            }else{
                await this.subir_imagen();
            }
            await axios.post(GLOBAL_APISERVER + '/private/inventario/shortcut/', this.ad_a_editar
                ).then(function(response) {
                    if (response.data.response === "success") {
                        Swal.fire("¡Excelente!", "Acceso directo agregado", "success")
                        .then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                location.reload();
                            }
                        })
                        //location.reload();
                    }else if (response.data.response === "warning") {
                        toastr.warning(response.data.message);
                    }else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        editar_acceso_directo: async function(opcion) {
            if(this.button_quitar_imagen && document.querySelector('[name="imagen"]').files.length === 0) {
                this.imagen = null;
                this.ad_a_editar.IMAGEN = null;
            }else {
                await this.subir_imagen();
            }
            await axios.put(GLOBAL_APISERVER + '/private/inventario/shortcut/', this.ad_a_editar
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Acceso directo actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                                location.reload();
                            }
                        })
                    }else if (response.data.response === "warning") {
                        toastr.warning(response.data.message);
                    }else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },
        subir_imagen:function() {
            let formData = new FormData();
            let th = this;
            if(document.querySelector('[name="imagen"]').files.length === 0) {
                //console.log("no files");
                return;
            }
            let imagen_curso = document.querySelector('[name="imagen"]').files;
            if (imagen_curso.length > 0) {
                formData.append('myFile', imagen_curso[0]);
            }

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function(response) {
                if(response.data.response === "ok") {
                    th.ad_a_editar.IMAGEN = response.data.filename;
                }
            })
            .catch(function(error) {
                console.log(error);
            });
        },
       	actualizar_tabla:function() {
       		this.table.destroy();
            this.obtener_accsos_directos();
       	},
        borrar_en_lote: function() {
            Swal.fire({
                title: '¿Estás seguro de que deseas eliminar?',
                text: 'Los accesos directos seleccionados van a ser eliminados permanentemente.',
                icon: 'warning',
                confirmButtonText: 'Confirmar',
                cancelButtonText: 'Cancelar',
                showCancelButton: true,
            }).then(res => {
                if(res.isConfirmed) {
                    let request = {
                        accesos: selected_items
                    }
                    axios({
                        url: GLOBAL_APISERVER + "/private/inventario/shortcut/",
                        method: 'DELETE',
                        data: request
                    }).then(response => {
                        if(response.data.response === "success") {
                            Swal.fire("¡Excelente!", "Accesos directos eliminados", "success").
                            then(result => {
                                if (result.isConfirmed) {
                                    location.href ="?view=pos-accesos-directos&menu=pos-accesos-directos";
                                }
                            })
                           
                        }
                    })
                }
            })
        },
    },
});