axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests 

let selected_items = []

function handleSelectedItems (id) {
    if(!selected_items.includes(id))
        selected_items.push(id)
    else
        selected_items = selected_items.filter(function(value){
            return value != id;
        })

    if(selected_items.length == 0)
        document.getElementById('acciones-en-lote').style.display = 'none'
    else
        document.getElementById('acciones-en-lote').style.display = 'inline-block'
}

document.getElementById('acciones-en-lote').style.display = 'none'

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        fotos: [],
        opcion_mostrar: "",
        prueba: [],
        newSituacion: false,
        foto: {},
        situacion: "",
        detalle: "",
        componente: "",
        situacion_nueva: "",
        daño: "",
        proyectos: [],
        proyecto: "",
        parques: [],
        parque: "",
        aeros: [],
        aero: "",
        ubicacion: {selected: null},
        categoria: "",
        radio: "",
        recomendacion: "",
        id_foto: "",
        repo: "",
        archivo_foto: "",
        editar_lote: false,
    },
    mounted: function() {
        let th = this;
        $("modal-foto-zoom").modal("show");
        this.opcion_mostrar = "si";
        this.obtener_fotos_clasificadas();
        this.obtener_situaciones();
        this.repo = GLOBAL_REPOSERVER;
        const selectElement = document.querySelector('.select-clas');
        selectElement.addEventListener('change', (event) => {
            let opcion = event.target.value;
            if (opcion == "si") {
                this.table.destroy();
                this.obtener_fotos_clasificadas();
            } else if (opcion == "no") {
                this.table.destroy();
                this.obtener_fotos_no_clasificadas();
            }
        });
        $("#datatable-fotos").on("click", ".editar-foto", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");            
            th.show_modal_editar_foto(id,"editar");
        });
        $("#datatable-fotos").on("click", ".ver-foto", function() {
            let self_input = $(this);
            let lote = $(this)[0];
            let id = $(lote).attr("key");            
            th.show_modal_editar_foto(id,"ver");
        });
    },

    methods: {
        obtener_fotos_clasificadas: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/wtg/fotos/condicion/calsificadas/')
                .then(response => {
                    let fotos = response.data.data;
                    th.fotos = fotos;
                    this.table = $('#datatable-fotos').DataTable({
                        responsive: true,
                        data: fotos,
                        columns: [
                            {data: 'ID',
                            render: function(data, type, full, meta) { 
                                return `
                                    <label style="max-width: 24px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                        <input type="checkbox" value="1" class="seleccion">
                                        <span onclick="handleSelectedItems(${data})"></span>
                                    </label>
                                    `;
                            }},
                            {
                                data: 'ARCHIVO',
                                render: function(data) {
                                    if (data === null) {
                                        return '<div class="symbol symbol-100 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                    } else {
                                        return `<div class="symbol symbol-100 symbol-sm flex-shrink-0"><img src="${GLOBAL_REPOSERVER}/visus_fotos/${data}" alt="Sin imágen"></div>`;
                                    }
                                }
                            },
                            {
                                data: 'TIPO_COMPONENTE'
                            },
                            {
                                data: 'DETALLE'
                            },
                            {
                                data: 'SITUACION'
                            },
                            {
                                data: 'ID'
                            }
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
                            infoEmpty: "No se encontraron aerogeneradores",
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
                        columnDefs: [{
                            targets: -1,
                            orderable: false,
                            render: function(data, type, full, meta, row) {
                                return `
                                        <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 ver-foto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver foto">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-foto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar datos foto">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        `;
                            },
                        }],
                    });

                    $('#export_print').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });

                })
                .catch(function(error) {
                    console.log(error);
                }) 
        },
        obtener_fotos_no_clasificadas: function() {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/vindgroup/wtg/fotos/condicion/no/calsificadas/')
                .then(response => {
                    let fotos = response.data.data;
                    th.fotos = fotos;
                    this.table = $('#datatable-fotos').DataTable({
                        responsive: true,
                        data: fotos,
                        columns: [
                            {data: 'ID',
                            render: function(data, type, full, meta) { 
                                return `
                                    <label style="max-width: 24px;" class="checkbox checkbox-lg checkbox-lg flex-shrink-0 ml-4">
                                        <input type="checkbox" value="1" class="seleccion">
                                        <span onclick="handleSelectedItems(${data})"></span>
                                    </label>
                                    `;
                            }},
                            {
                                data: 'ARCHIVO',
                                render: function(data) {
                                    if (data === null) {
                                        return '<div class="symbol symbol-100 symbol-sm flex-shrink-0"><img src="assets/media/clever/no-image.png" alt="Sin imágen"></div>';
                                    } else {
                                        return `<div class="symbol symbol-100 symbol-sm flex-shrink-0"><img src="${GLOBAL_REPOSERVER}/visus_fotos/${data}" alt="Sin imágen"></div>`;
                                    }
                                }
                            },
                            {
                                data: 'TIPO_COMPONENTE'
                            },
                            {
                                data: 'DETALLE'
                            },
                            {
                                data: 'SITUACION'
                            },
                            {
                                data: 'ID'
                            }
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
                            infoEmpty: "No se encontraron aerogeneradores",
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
                        columnDefs: [{
                            targets: -1,
                            orderable: false,
                            render: function(data, type, full, meta, row) {
                                return `
                                        <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 ver-foto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Ver foto">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a  class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2 editar-foto" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar datos foto">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        `;
                            },
                        }],
                    });


                    $('#export_print').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_excel').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(2).trigger();
                    });

                    $('#export_csv').on('click', function(e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('#export_pdf').on('click', function(e) {
                        e.preventDefault();
                        th.table.button(4).trigger();
                    });

                })
                .catch(function(error) {
                    console.log(error);
                })
        },
        show_modal_editar_foto: function(id,accion) {
                this.id_foto = id;  
                if(accion==="editar"){   
                    this.editar_lote = false;
                    this.obtener_datos_foto(id);  
                }else{
                    this.abrir_modal_ver_foto(id);
                }               
        },
        abrir_modal_ver_foto: function(id){
            axios
                .get(GLOBAL_APISERVER + "/private/vindgroup/wtg/fotos/info/?id=" + id)
                .then(response => {
                    this.archivo_foto = this.situacion = response.data.data[0].ARCHIVO;
                    $("#modal-ver-fotos").modal("show");
                })
                .catch(error => {
                    console.log(error);
                });            
        },
        obtener_datos_foto: function(id) {
            this.parque = "";
            this.proyecto = "";
            this.proyectos = [];
            this.aero = "";
            this.aeros = [];
            axios
                .get(GLOBAL_APISERVER + "/private/vindgroup/wtg/fotos/info/?id=" + id)
                .then(response => {
                    console.log(response.data);
                    this.obtener_parques();
                    this.parque = response.data.data[0].ID_PARQUE;
                    this.parque && this.obtener_proyectos(this.parque);
                    this.proyecto = response.data.data[0].ID_PROYECTO;
                    this.proyecto && this.obtener_wtgs(this.proyecto);
                    this.aero = response.data.data[0].ID_AEROGENERADOR;
                    this.situacion = response.data.data[0].SITUACION ?? "";
                    this.detalle = response.data.data[0].DETALLE;
                    this.componente = response.data.data[0].TIPO_COMPONENTE;
                    this.daño = response.data.data[0].TIPO_DAÑO;
                    this.ubicacion.selected = response.data.data[0].UBICACION_PALA ?? "";
                    this.categoria = response.data.data[0].CATEGORIA_DAÑO;
                    this.recomendacion = response.data.data[0].RECOMENDACION_DAÑO;
                    $("#modal-editar-fotos").modal("show");
                })
                .catch(error => {
                    console.log(error);
                });
        },
        obtener_situaciones: function() {
            axios
                .get(GLOBAL_APISERVER + "/private/vindgroup/wtg/fotos/")
                .then(response => {
                    let situaciones = response.data.situaciones;
                    this.prueba = situaciones.map(function(x){
                        return x.SITUACION;
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_parques: function() {
            th = this;
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/parques/")
                .then(response => {
                    this.parques = response.data.data;
                    this.$nextTick(() => {
                        $('#selectParque').select2({
                            placeholder: "Elige un parque"
                        });
                        $('#selectParque').on("change", function (e) {
                            th.parque = $(this).val();
                            th.obtener_proyectos();
                        });
                    })
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_proyectos: function() {
            th = this;
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/proyectos_by_parque/?parque=" + this.parque)
                .then(response => {
                    this.proyectos = response.data.data;
                    this.$nextTick(() => {
                        $('#selectProyecto').select2({
                            placeholder: "Elige un proyecto"
                        });
                        $('#selectProyecto').on("change", function (e) {
                            th.proyecto = $(this).val();
                            th.obtener_wtgs();
                        });
                    })
                }).catch(error => {
                    console.log(error);
                });
        },
        obtener_wtgs: function() {
            th = this;
            axios.get(GLOBAL_APISERVER + "/private/vindgroup/wtgs_in_project/?proyecto=" + this.proyecto)
                .then(response => {
                    this.aeros = response.data.data;
                    this.$nextTick(() => {
                        $('#selectAero').select2({
                            placeholder: "Elige un aerogenerador"
                        });
                        $('#selectAero').on("change", function (e) {
                            th.aero = $(this).val();
                        });
                    })
                }).catch(error => {
                    console.log(error);
                });
        },
        quitar_seleccion_en_lote: function (){
            console.log(selected_items);
            selected_items = [];
            document.querySelectorAll('.seleccion').forEach(function(checkElement){
                checkElement.checked = false;
            });
            document.getElementById('acciones-en-lote').style.display = 'none'
            this.editar_lote = false;
        },
        editar_en_lote: function() {
            this.editar_lote = true;
            this.parque = "";
            this.proyecto = "";
            this.proyectos = [];
            this.aero = "";
            this.aeros = [];
            this.situacion = "";
            this.detalle = "";
            this.componente = "";
            this.daño = "";
            this.ubicacion.selected = "";
            this.categoria = "";
            this.recomendacion = "";
            this.obtener_parques();
            $("#modal-editar-fotos").modal("show");
        },
        guardar_datos_fotos: function(){
            let situacion = "";
            this.newSituacion ? situacion = this.situacion_nueva : situacion = this.situacion;
            if(this.editar_lote){
                let datos = {
                    fotos: selected_items,
                    parque: this.parque,
                    proyecto: this.proyecto,
                    aero: this.aero,
                    situacion: situacion,
                    detalle: this.detalle,
                    componente: this.componente,
                    daño: this.daño,
                    ubicacion: this.ubicacion.selected,
                    categoria: this.categoria,
                    recomendacion: this.recomendacion
                }
                axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/editar_fotos_lote_wtg/", datos)
                    .then(response => {
                        if (response.data.response === "success") {
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Esta imagen fue editada correctamente",
                                icon: "success",
                                confirmButtonText: "Ok"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }else{
                                }
                            })
                        } else {
                            toastr.error(response.data.message);
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });
            }else{
                if(!this.detalle) return toastr.error("Escribe el detalle");
                if(!this.componente) return toastr.error("Escribe el tipo de componente");
                if(!situacion) return toastr.error("Elige una situacion");
                let datos = {
                    foto: this.id_foto,
                    parque: this.parque,
                    proyecto: this.proyecto,
                    aero: this.aero,
                    situacion: situacion,
                    detalle: this.detalle,
                    componente: this.componente,
                    daño: this.daño,
                    ubicacion: this.ubicacion.selected,
                    categoria: this.categoria,
                    recomendacion: this.recomendacion
            }
                axios
                    .post(GLOBAL_APISERVER + "/private/vindgroup/wtg/fotos/datos/editar/", datos)
                    .then(response => {
                    if (response.data.response === "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Esta imagen fue editada correctamente",
                            icon: "success",
                            confirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                location.reload();
                            }else{
                            }
                        })
                    } else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(error => {
                    console.log(error);
                });
            }           
        }
    },
});