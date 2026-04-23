axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        table: "",
        nombre: "",
        nombreAutomatico: "",
        proveedor: "",
        remision_a_agregar: { NOMBRE: '' },
        proveedores: [],
        nuevo: false,
        selectDias: false,
        id_remision: 0,
        clientes: [],
        statusRemision: true, // bandera
        errorsForm: {},
        //cantidadRemisiones: 0,
    },
    mounted: function () {
        this.init();
    },
    methods: {
        init() {
            let th = this;
            this.obtener_remisiones();
            this.obtener_proveedores();
            this.buildSelectProveedor();
            $("#datatable-remisiones").on("click", ".modifcar-remision", function () {
                let producto = $(this)[0];
                let id_remision = $(producto).attr("key");
                th.id_remision = id_remision;
                th.obtener_remision(id_remision);
            });
            $("#datatable-remisiones").on("click", ".eliminar-remision", function () {
                let producto = $(this)[0];
                let id_remision = $(producto).attr("key");
                th.id_remision = id_remision;
                th.eliminar_remision(id_remision);
            });
        },

        obtener_remisiones: async function () {
            let th = this;
            await axios
                .get(GLOBAL_APISERVER + '/private/eldesastre/remisiones/')
                .then(response => {
                    this.clientes = response.data.data;
                    console.log("REMISIONES", this.clientes);
                    // this.cantidadRemisiones = this.clientes.length;
                    // console.log("CANTIDAD REMISIONES",this.cantidadRemisiones);

                    this.table = $('#datatable-remisiones').DataTable({
                        responsive: true,
                        data: this.clientes,
                        columns: [
                            { data: 'ID' },
                            {
                                data: function (data, type, row, meta) {
                                    return '<a href="./?view=desastre-nueva-remision&menu=desastre-nueva-remision&id=' + data.ID + '">' + data.NOMBRE + '</a>';
                                }
                            },
                            { data: 'NUMERO_DOCUMENTO' },
                            { data: 'PROVEEDOR' },
                            { data: 'ADQUISICION' },
                            {
                                data: 'FECHA_CREACION', render: function (data, type, row, meta) {
                                    return th.formatDate(data);
                                }
                            },
                            {
                                data: 'FECHA_RECEPCION', render: function (data, type) {
                                    return th.formatDate(data);
                                }
                            },
                            {
                                data: 'FECHA_FIN', render: function (data, type, row) {
                                    return th.formatDate(data);
                                }
                            },
                            {
                                data: 'FECHA_CARGADA', render: function (data) {
                                    return th.etiquetaStatus(data);
                                }
                            },


                            {
                                data: 'ID', render: function (data, type, row, meta) {
                                    if (row.VENDIDOS > 0) {
                                        return `<a class="btn btn-icon btn-light btn-hover-primary btn-sm modifcar-remision" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar remisión">
                                        <span class="svg-icon svg-icon-md svg-icon-primary">
                                            <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Write.svg-->
                                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"></rect>
                                                    <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953)"></path>
                                                    <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                </g>
                                            </svg>
                                            <!--end::Svg Icon-->
                                        </span>
                                    </a>
                                    <div class="btn btn-icon btn-sm">
                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                        </g>
                                    </svg>
                                    <!--end::Svg Icon-->
                                    </span>
                                </div>`
                                    } else {
                                        return `<a class="btn btn-icon btn-light btn-hover-primary btn-sm modifcar-remision" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Editar remisión">
                                <span class="svg-icon svg-icon-md svg-icon-primary">
                                    <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Write.svg-->
                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"></rect>
                                            <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953)"></path>
                                            <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                        </g>
                                    </svg>
                                    <!--end::Svg Icon-->
                                </span>
                            </a>
                            <a class="btn btn-icon btn-light btn-hover-primary btn-sm eliminar-remision" style="pointer-event:none" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar remisión">
                            <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"/>
                                    <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                    <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                            </span>
                        </a>`
                                    }
                                }
                            }
                        ],
                        buttons: [
                            'print',
                            'copyHtml5',
                            'csvHtml5',
                        ],
                        order: [],
                        language: {

                            processing: "Procesando...",
                            search: "Buscar",
                            lengthMenu: "Mostar _MENU_ registros",
                            info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                            infoEmpty: "No se encontraron registros",
                            infoFiltered: "(Se encontraron _TOTAL_ registros en este periodo)",
                            infoPostFix: "",
                            loadingRecords: "Cargando Registros",
                            zeroRecords: "No se encontraron registros",
                            emptyTable: "No hay datos disponibles",
                            aria: {
                                sortAscending: ": Activar para ordenar la columna en orden ascendente",
                                sortDescending: ": Activar para ordenar la columna en orden descendente"
                            }
                        },
                    });


                    $('#export_print').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(0).trigger();
                    });

                    $('#export_copy').on('click', function (e) {
                        e.preventDefault();
                        th.table.button(1).trigger();
                    });

                    $('#export_csv').on('click', function (e) {
                        e.preventDefault();
                        this.table.button(3).trigger();
                    });

                    $('[data-toggle="tooltip"]').tooltip();
                    $('#datatable-remisiones').on('draw.dt', function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });

                })
                .catch(function (error) {
                    console.log(error);
                })
            $('[data-toggle="tooltip"]').tooltip();

        },

        etiquetaStatus(data) {
            let th = this;
            return `<span class="badge badge-${data != null ? 'success' : 'danger'}">
            <div class="mt-2 mb-2" style="color: ${data != null ? 'black' : 'white'}">
            ${data != null ? th.formatDate(data) : 'No Cargado'}
            </div>
            </span>`;
        },
        obtener_remision: async function (id) {
            let th = this;
            await axios
                .get(GLOBAL_APISERVER + '/private/eldesastre/remision/?id=' + id)
                .then(response => {
                    th.remision_a_agregar = response.data.remision;
                    this.statusRemision = false;
                    console.log("EDITAR REMISION", th.remision_a_agregar);
                    this.setOnlyDate(th.remision_a_agregar); //setear solo la fecha
                    th.buildSelectProveedor();
                    //abrir modal de agregar remision
                    $('#modal-nuevo-usuario').modal('show');
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        eliminar_remision: async function (id) {
            let th = this;

            await axios
                .get(GLOBAL_APISERVER + "/private/eldesastre/remision/?id=" + id)
                .then(response => {
                    let remisiones_detalles = response.data;
                    Swal.fire({
                        title: "¿Estás seguro de eliminar la remisión?",
                        text: "",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Si, deseo eliminarla",
                        confirmButtonColor: "2B78C0",
                        cancelButtonText: "Cancelar",
                        cancelButtonColor: "#C82333",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios
                                .put(GLOBAL_APISERVER + '/private/eldesastre/eliminar/remision/', remisiones_detalles)
                                .then(response => {
                                    console.log(response);
                                    location.reload();
                                })
                                .catch(function (error) {
                                    console.log(error);
                                })
                        }
                    })
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        obtener_proveedores: async function () {
            let th = this;
            await axios
                .get(GLOBAL_APISERVER + '/private/inventario/productos/proveedores/')
                .then(response => {
                    console.log("OBTENER PROVEEDORES", response);
                    //let clientes = response.data.data;
                    this.proveedores = response.data.data;
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        abrir_modal_remision: function () {
            this.remision_a_agregar = {};
            this.id_remision = 0;
            this.statusRemision = true;
            //abrir modal
            $('#modal-nuevo-usuario').modal('show');
        },
        guardar_proveedor: function () {

            if (this.id_remision != 0) {
                this.update_remision();
            } else {
                this.insertar_nombre_proveedor();
            }
        },
        insertar_nombre_proveedor: function () {
            let th = this;
            this.obtener_plazo(this.remision_a_agregar.FECHA_RECEPCION, this.remision_a_agregar.FECHA_FIN);
            let post_data = {
                //NOMBRE: this.insertar_nombre_automatico(this.remision_a_agregar.PROVEEDOR),
                PROVEEDOR: this.remision_a_agregar.PROVEEDOR,
                ADQUISICION: this.remision_a_agregar.ADQUISICION,
                NUMERO_DOCUMENTO: this.remision_a_agregar.NUMERO_DOCUMENTO,
                FECHA_DOCUMENTO: this.remision_a_agregar.FECHA_DOCUMENTO,
                FECHA_FIN: this.remision_a_agregar.FECHA_FIN,
                NOMBRE: this.remision_a_agregar.PROVEEDOR + " #" + this.remision_a_agregar.NUMERO_DOCUMENTO,
                FECHA_CREACION: this.remision_a_agregar.FECHA_CREACION,
                FECHA_RECEPCION: this.remision_a_agregar.FECHA_RECEPCION,

            }

            if (this.checkFormValidity(post_data)) {
                console.log(post_data);

                axios
                    .post(GLOBAL_APISERVER + '/private/eldesastre/nombre_proveedor_remision/', post_data)
                    .then(function (response) {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "¡Datos guardados!",
                            icon: "success",
                            confirmButtonText: "Aceptar",
                            confirmButtonColor: "2B78C0"
                        }).then(function (result) {
                            $('#modal-nuevo-usuario').modal('hide');
                            th.clean_data();
                        });
                    })
                    .catch(error => {
                        console.log(error);
                    });
            } else {
                toastr.error("Faltan campos por llenar");
            }

        },
        obtener_plazo: function (fechaOrigen, diasNaturales) {

            if (this.selectDias == true) {

                const fechaOrigenObjeto = new Date(fechaOrigen);


                const fechaResultanteObjeto = new Date(fechaOrigenObjeto.getTime() + ((parseInt(diasNaturales)) * 86400000));


                const fechaResultante = fechaResultanteObjeto.toISOString().slice(0, 10);


                return this.remision_a_agregar.FECHA_FIN = fechaResultante;
            } else {
                return this.remision_a_agregar.FECHA_FIN = diasNaturales;
            }
        },

        buildSelectProveedor: async function () {
            let th = this;
            this.$nextTick(() => {
                $('#select_proveedores').select2({
                    placeholder: 'Elige un proveedor',
                    allowClear: true
                });
                $('#select_proveedores').on("change", function (e) {
                    th.remision_a_agregar.PROVEEDOR = $(this).val();
                    if (!$(this).val()) {
                        th.remision_a_agregar.PROVEEDOR = null;
                    }
                });

            });
        },
        update_remision: function () {
            let th = this;
            this.obtener_plazo(this.remision_a_agregar.FECHA_RECEPCION, this.remision_a_agregar.FECHA_FIN)
            let post_data = {
                ID: this.id_remision,
                //NOMBRE: this.remision_a_agregar.NOMBRE,
                PROVEEDOR: this.remision_a_agregar.PROVEEDOR,
                ADQUISICION: this.remision_a_agregar.ADQUISICION,
                NUMERO_DOCUMENTO: this.remision_a_agregar.NUMERO_DOCUMENTO,
                FECHA_DOCUMENTO: this.remision_a_agregar.FECHA_DOCUMENTO,
                FECHA_FIN: this.remision_a_agregar.FECHA_FIN,
                NOMBRE: this.remision_a_agregar.PROVEEDOR + " #" + this.remision_a_agregar.NUMERO_DOCUMENTO,
                FECHA_CREACION: this.remision_a_agregar.FECHA_CREACION,
                FECHA_RECEPCION: this.remision_a_agregar.FECHA_RECEPCION,
            }

            if (this.checkFormValidity(post_data)) {
                console.log(post_data);
                axios
                    .put(GLOBAL_APISERVER + '/private/eldesastre/nombre_proveedor_remision/', post_data)
                    .then(function (response) {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "¡Datos guardados!",
                            icon: "success",
                            confirmButtonText: "Aceptar",
                            confirmButtonColor: "2B78C0"
                        }).then(function (result) {
                            $('#modal-nuevo-usuario').modal('hide');
                            th.clean_data();
                        });
                    })
                    .catch(error => {
                        console.log(error);
                    });
            } else {
                toastr.error("Faltan campos por llenar");
            }

        },
        //////////////////////////// Utilities ////////////////////////////
        checkFormValidity: function (data) { // Metodo para asegurarse de que los campos obligatiorios esten llenos
            let errorsForm = this.errorsForm;
            const errorMessages = {
                proveedor: 'Escribe un proveedor',
                nombre: 'Escribe un nombre',
                numero_documento: 'Añade un número al documento',
                adquisicion: 'Añade un tipo de adquisición',
                fecha_documento: 'Añade una fecha al documento',
                fecha_recepcion: 'Añade una fecha de recepción',
            };

            if (!data.PROVEEDOR) {
                errorsForm.proveedor = errorMessages.proveedor;
                errorsForm.proveedorNuevo = errorMessages.proveedor;
            } else {
                errorsForm.proveedor = null;
                errorsForm.proveedorNuevo = null;
            }
            if (!data.NUMERO_DOCUMENTO) {
                errorsForm.numero_documento = errorMessages.numero_documento;
            } else {
                errorsForm.numero_documento = null;
            }
            if (!data.ADQUISICION) {
                errorsForm.adquisicion = errorMessages.adquisicion;
            } else {
                errorsForm.adquisicion = null;
            }
            if (!data.FECHA_DOCUMENTO) {
                errorsForm.fecha_documento = errorMessages.fecha_documento;
            } else {
                errorsForm.fecha_documento = null;
            }
            if (!data.FECHA_RECEPCION) {
                errorsForm.fecha_recepcion = errorMessages.fecha_recepcion;
            } else {
                errorsForm.fecha_recepcion = null;
            }

            // Buscar los elementos HTML relevantes
            const errorElements = {};
            for (const field in errorsForm) {
                errorElements[field] = document.querySelector(`#validationInputs-${field}`);
            }

            // Asignar los mensajes de error a las etiquetas HTML correspondientes y verificar si hay algún mensaje de error
            let isValid = true;
            for (const field in errorsForm) {
                const errorMessage = errorsForm[field];
                const errorElement = errorElements[field];
                if (errorElement) {
                    errorElement.textContent = errorMessage;
                }
                if (errorMessage) {
                    isValid = false;
                }
            }

            return isValid;
        },
        clearFormErrors: function () {
            // Buscar los elementos HTML relevantes
            const errorElements = {};
            for (const field in this.errorsForm) {
                errorElements[field] = document.querySelector(`#validationInputs-${field}`);
            }
            for (const field in this.errorsForm) {
                const errorElement = errorElements[field];
                if (errorElement) {
                    errorElement.textContent = null
                }
            }

        },
        formatDate: function (date) { // 2020-01-01T00:00:00.000Z -> 2020/01/01
            if (date == null) {
                return "Sin fecha";
            } else {
                //return moment(date).format('YYYY/MM/DD');
                return moment(date).format('DD/MM/YYYY');
            }

        },
        setOnlyDate: function (value) { // 2020-01-01T00:00:00.000Z -> 2020-01-01
            const fechaCompleta = new Date(value.FECHA_CREACION);
            const fechaSinHora = new Date(fechaCompleta.setHours(0, 0, 0, 0));
            value.FECHA_CREACION = fechaSinHora.toISOString().slice(0, 10);
        },
        clean_data: function () {
            this.table.clear();
            this.table.destroy();
            this.obtener_remisiones();

        },
        obtenerFechaActual: function () {
            const fechaActual = new Date();
            const year = fechaActual.getFullYear();
            const month = String(fechaActual.getMonth() + 1).padStart(2, '0');
            const day = String(fechaActual.getDate()).padStart(2, '0');

            return  `${year}-${month}-${day}`;
        },
    },
    computed: {
        fechaActual: function (){
            return this.obtenerFechaActual();
        }
    }
});