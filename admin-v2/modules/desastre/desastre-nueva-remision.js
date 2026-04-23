axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        busqueda: "",
        resultado: "",
        res_tabla: [],
        table: '',
        tableModal: '',
        tableDevolucion: '',
        table_archivos: '',
        productos_en_remision: [],
        nombre: "",
        autor: "",
        sku: "",
        op_editorial: "",
        tipo_costo: "",
        valor_costo: "",
        descuento: "",
        cantidad: "",
        inventario: false,
        metabooks: false,
        remision: {},
        remisiones: [],
        id_editar: 0,
        precio: "",
        token: "",
        dropzone: "",
        button_quitar_archivo: "",
        dropzone_facturas: "",
        dropzone_extras: "",
        dropzone_corte_id: null,
        dropzone_archivo: {},
        file_excel_name: "",
        file_excel_load: false,
        total_pagar: 0,
        total_pagado: 0,
        vendidos: 0,
        vendido: 0,
        ganancias: 0,
        corte: 1,
        id_rem: 0,
        remision_detalle_id: 0,
        remision_detalle_idProducto: 0,
        total_vendidos: 0,
        vendidos_remision: 0,
        cargados: 0,
        adquisicion: "",
        all_data: [],
        all_corte: [],
        totales: 0,
        ecommerce: 0,
        id_tab: 1,
        archivo: "",
        documento: {},
        nombre: "",
        mostrar_valores_default: false,
        tipo_costo_default: "",
        valor_costo_default: "",
        remisiones_detalles: {},
        cantidad_registros: 0,
        cantidad_ejemplares: 0,
        remisiones_porcentaje: 0.00,
        total: 0,
        descuento: 0,
        subtotal: 0,
        subTotales: [],
        preciosTotales: [],
        descuentosTotales: [],
        fecha_carga: "",
        global_repo: GLOBAL_REPOSERVER + "/public",
        loadingxd: false,
        datos: "",
        validar: {},
        url_archivo: "",
        guardar_total: 0,
        guardar_tabla: [],
        id_producto: "",

    },

    mounted: async function () {

        // this.crear_tabla();

        let th = this;
        await this.obtener_corte();
        await this.obtener_remision();
        //await this.cantidad_registros_ejemplares();
        await this.crear_table_devolucion();
        await this.obtener_archivos();
        $("#datatable-resultados").on("click", ".eliminar-remision", function () {
            let producto = $(this)[0];
            let id_remision = $(producto).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminar el producto?",
                text: "El producto ya no estará disponible para la remisión",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, deseo eliminarlo",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                let nuevos_productos = [];
                if (result.isConfirmed) {
                    th.elimir_producto_remision(id_remision);
                }
            });

        });
        //TODO: Descomentar si se llega a trabajar con los cortes por registro
        /* $("#datatable-modal").on("click", ".corte-remision", function() { 
            let productos = $(this)[0];
            let id_remision = $(productos).attr("key");
         th.realizar_corte_detalles(id_remision);
        }); */

        $("#datatable-resultados").on("click", ".modifcar-remision", function () {
            let producto = $(this)[0];
            let id_remision = $(producto).attr("key");
            th.id_editar = id_remision;
            th.obtener_remision_detalle(id_remision);


        });
        $("#datatable-resultados").on("click", ".modifcar-vendidos", function () {
            let producto = $(this)[0];

            let id_remision = $(producto).attr("key");
            th.id_editar = id_remision;
            th.obtener_remision_detalles(id_remision);


        });
        $("#databale-archivos").on("click", ".eliminar-archivo", function () {
            let archivo = $(this)[0];
            let id_archivo = $(archivo).attr("key");
            Swal.fire({
                title: "¿Estás seguro de eliminar el archivos?",
                text: "El archivo ya no estará disponible para la remisión",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then((result) => {
                console.log(result);
                if (result.value) {
                    console.log("Eliminar archivo");
                    th.eliminar_archivo(id_archivo);
                }
            });
        });
        $("#databale-archivos").on("click", ".modificar-archivo", function () {
            let archivo = $(this)[0];
            let id_archivo = $(archivo).attr("key");
            console.log(id_archivo);
            th.url_archivo = "";
            th.obtener_archivo(id_archivo);
        });
        // let th = this;
        this.dropzone_archivo = new Dropzone('#archivo_remision', {
            url: `${GLOBAL_APISERVER}`, // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,application/pdf,application/xml",
            success: function (file, response) {
                console.log(response);
                if (response.response === "success") {
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "El archivo se ha cargado correctamente",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "2B78C0",
                    }).then(function (result) {
                        $('#modal_archivos').modal('hide');
                        th.dropzone_archivo.removeAllFiles();
                        th.table_archivos.destroy();
                        th.documento = {};
                        th.obtener_archivos();
                    });

                }
            }
        });
        this.dropzone_archivo.on("addedfile", function (file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });
        this.dropzone_facturas = new Dropzone('#dropzone_facturas', {
            url: `${GLOBAL_APISERVER}`, // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,application/pdf,application/xml",
            success: function (file, response) {

                if (response.response === "success") {
                    console.log("dropzone factura", response);
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "El archivo se ha cargado correctamente",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "2B78C0",
                    }).then(function (result) {
                        $("#modal-carga").modal("hide");
                        th.dropzone_corte_id = null;
                        location.reload();
                    });
                } else {
                    console.log(response);
                    //th.textarea_errores_carga_prod.val(response.message);
                }
            }
        });
        // Setup the button for remove all file
        this.button_quitar_archivo = $('#remove_file_dropzone');

        this.dropzone_facturas.on("addedfile", function (file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });

        //tooltips
        window.onload = (event) => {

            $('[data-toggle="tooltip"]').tooltip();
        }
        $(document).ready(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
        this.dropzone_extras = new Dropzone('#dropzone_extras', {
            url: `${GLOBAL_APISERVER}`, // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,application/pdf,application/xml",
            success: function (file, response) {

                if (response.response === "success") {
                    console.log("dropzone factura", response);
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "El archivo se ha cargado correctamente",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "2B78C0",
                    }).then(function (result) {
                        $("#modal-carga").modal("hide");
                        th.dropzone_corte_id = null;
                        location.reload();
                    });
                } else {
                    console.log(response);
                    //th.textarea_errores_carga_prod.val(response.message);
                }
            }
        });
        // Setup the button for remove all file
        this.button_quitar_archivo = $('#remove_file_dropzone');

        this.dropzone_extras.on("addedfile", function (file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });

        //tooltips
        window.onload = (event) => {

            $('[data-toggle="tooltip"]').tooltip();
        }
        this.dropzone = new Dropzone('#dropzone', {
            url: `${GLOBAL_APISERVER}`, // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            addRemoveLinks: true,
            autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,application/pdf,application/xml",
            success: function (file, response) {

                if (response.response === "success") {
                    console.log("dropzone factura", response);
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "El archivo se ha cargado correctamente",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "2B78C0",
                    }).then(function (result) {
                        $("#modal-carga3").modal("hide");
                        th.dropzone_id = null;
                        location.reload();
                    });
                } else {
                    console.log(response);
                    //th.textarea_errores_carga_prod.val(response.message);
                }
            }
        });
        // Setup the button for remove all file
        this.button_quitar_archivo = $('#remove_file_dropzone');

        this.dropzone.on("addedfile", function (file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });

        //tooltips
        window.onload = (event) => {

            $('[data-toggle="tooltip"]').tooltip();
        }



    },

    methods: {

        cargar_existencias: async function () {
            axios.post(GLOBAL_APISERVER + '/private/eldesastre/remision_exis/', this.all_data).then((response) => {

                window.location.reload();
            });
            //recargar la pagina
        },
        tabs: function (num) {
            this.id_tab = num;
        },
        // validacion(data) {
        //     let th = this;
        //     let val = data.cantidad - data.VENDIDOS;
        //     let val2 = data.cantidad - data.VENDIDOS;
        //     if (data.totales < 0) {
        //         data.totales = null;
        //         toastr.warning("La cantidad a devolver no puede ser menor a 0", "¡Atención!");
        //     }
        //     if (data.totales > val || data.ecommerce > val2) {
        //         data.totales = null;
        //         data.ecommerce = 0;
        //         toastr.warning("La cantidad a devolver no puede ser mayor a la cantidad vendida", "¡Atención!");
        //     }
        //     else {
        //         val2 -= data.ecommerce;
        //         val -= data.totales;
        //         if (data.ecommerce > val || data.totales > val2) {
        //             data.ecommerce = 0;
        //             data.totales = null;
        //         }
        //     }
        // },
        suma_inputs: function () {
            let th = this;
            let data = th.all_data;
            console.log(data);
            Swal.fire({
                title: "¿Estás seguro de realizar las devoluciones?",
                text: "El producto ya no estará disponible para la remisión",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function (result) {
                if (result.value) {
                    if (data.length > 0) {
                        axios
                            .post(GLOBAL_APISERVER + "/private/eldesastre/finRemision/", data)
                            .then(function (result) {
                                Swal.fire({
                                    title: "¡Éxito!",
                                    text: "El archivo se ha cargado correctamente",
                                    icon: "success",
                                    showCancelButton: false,
                                    confirmButtonText: "Aceptar",
                                    confirmButtonColor: "2B78C0",
                                });
                                //recargar la pagina
                                window.location.reload();
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    } else {
                        alert("No hay datos para enviar");
                    }
                }
            });

        },
        obtener_token: function () {
            let tv = this;
            axios
                .get(GLOBAL_APISERVER + '/private/eldesastre/get/token/metabooks')
                .then(response => {
                    console.log(response);
                    let token = response.data;
                    token = token.replace(/\s/g, '');
                    tv.token = token;
                    console.log(tv.token);
                })
                .catch(function (error) {
                    console.log(error);
                })
        },
        eliminar_archivo: function (_id) {
            console.log("entroooo");
            let th = this;
            console.log(_id);
            axios
                .delete(GLOBAL_APISERVER + '/private/eldesastre/remisiones/archivos/' + _id)
                .then(response => {
                    console.log(response);
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "El archivo se ha eliminado correctamente",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "2B78C0",
                    }).then(function (result) {
                        th.table_archivos.destroy();
                        th.obtener_archivos();
                    });
                })
                .catch(function (error) {
                    console.log(error);
                })
        },

        subir_factura: function () {
            let th = this;
            Swal.fire({
                title: "¿Estás seguro de subir el archivo?",
                text: "El archivo será cargado en el sistema",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function (result) {
                if (result.value) {
                    th.dropzone_facturas.options.url = `${GLOBAL_APISERVER}/private/eldesastre/upload/remisiones/cortes/factura/?id=${th.dropzone_corte_id}`, // Set the url for your upload script location
                        th.dropzone_facturas.enqueueFiles(th.dropzone_facturas.getFilesWithStatus(Dropzone.ADDED));
                }
            });
        },
        subir_facturaR: function () {
            let th = this;
            Swal.fire({
                title: "¿Estás seguro de subir el archivo?",
                text: "El archivo será cargado en el sistema",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function (result) {
                if (result.value) {
                    th.dropzone.options.url = `${GLOBAL_APISERVER}/private/eldesastre/upload/remisiones/factura/?id=${id}`, // Set the url for your upload script location
                        th.dropzone.enqueueFiles(th.dropzone.getFilesWithStatus(Dropzone.ADDED));
                }
            });
        },
        obtener_archivo: function (_id) {
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/eldesastre/remisiones/archivo/' + _id)
                .then(response => {
                    console.log(response);
                    th.documento = response.data;
                    th.url_archivo = `${th.global_repo}/${th.documento.ARCHIVO}`;
                    console.log(th.documento);
                    $("#modal_archivos").modal("show");
                })
                .catch(function (error) {
                    console.log(error);
                })
        },

        subir_extra: function () {
            let th = this;
            Swal.fire({
                title: "¿Estás seguro de subir el archivo?",
                text: "El archivo será cargado en el sistema",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function (result) {
                if (result.value) {
                    th.dropzone_extras.options.url = `${GLOBAL_APISERVER}/private/eldesastre/upload/remisiones/cortes/extra/?id=${th.dropzone_corte_id}`, // Set the url for your upload script location
                        th.dropzone_extras.enqueueFiles(th.dropzone_extras.getFilesWithStatus(Dropzone.ADDED));
                }
            });
        },
        elimiar_archivo: function () {
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_facturas.removeAllFiles(true);
            this.dropzone.removeAllFiles(true);
            this.dropzone_extras.removeAllFiles(true);
            this.file_excel_load = false;
        },
        limpiar_campos: function () {
            this.busqueda = "";
            this.table.clear();
            this.table.destroy();
            this.tableModal.clear();
            this.tableModal.destroy();
            this.obtener_remision();
        },
        obtener_corte: function () {
            let th = this;
            axios.get(GLOBAL_APISERVER + "/private/eldesastre/corte/?id=" + id)
                .then(function (response) {
                    /*   console.log("corte", response); */
                    th.all_corte = response.data.data;
                })
                .catch(function (error) {
                    console.log(error);
                });
        }
        ,
        obtener_remision: async function () { //obtener todas las remisiones
            KTApp.blockPage({
                overlayColor: '#000000',
                state: 'primary',
                message: 'Procesando...'
            });
            let th = this;
            await axios.get(GLOBAL_APISERVER + "/private/eldesastre/remision/?id=" + id)
                .then(function (response) {
                    console.log("remision", response);
                    //Obtener si la remison ya fue cargada o no
                    th.validar_remision_cargada(response);
                    th.remision = response.data.remision;
                    th.remisiones_detalles = response.data.remision_detalles;

                    th.porciento_a_deber(th.remisiones_detalles);
                    //console.log("remisiones_detalles", th.remisiones_detalles);
                    th.crear_tabla(th.remisiones_detalles);
                    //th.crear_table_devolucion(th.remisiones_detalles);
                    console.log("REMISIONES_DETALLE_PRECIO", th.remisiones_detalles);
                    //th.crear_tabla_modal(remisiones_detalles);
                    th.all_data = (th.remisiones_detalles);
                    //th.calcular_subtotal(response);
                    //console.log("ALL DATA",th.all_data);
                    th.adquisicion = th.all_data[0].ADQUISICION;
                    th.cargados = th.all_data[th.all_data.length - 1].CARGADA;

                    //console.log(th.adquisicion);

                    th.vendidos_remision = 0;
                    th.remisiones_detalles.forEach(elem => {
                        //console.log("ventas: "+elem.VENDIDOS_REMISION);
                        th.vendidos_remision += parseInt(elem.VENDIDOS_REMISION);
                    });
                    console.log("REMISIONES_DETALLES", th.remisiones_detalles);
                    KTApp.unblockPage();

                })
                .catch(function (error) {
                    console.log(error);
                    KTApp.unblockPage();
                });
            await axios.get(GLOBAL_APISERVER + "/private/eldesastre/corte/modal/?id=" + id)
                .then(function (response) {

                    th.remisiones_detalles = response.data.data;
                    //console.log("REMISIONES_DETALLES", th.remisiones_detalles);
                    //th.porciento_a_deber(th.remisiones_detalles);
                    th.crear_tabla_modal(th.remisiones_detalles);
                    console.log("REMISIONES_DETALLES_DOS", th.remisiones_detalles);
                });



        },
        validar_remision_cargada: function (response) {
            // validar si existe una fecha en el campo FECHA_CARGADA de la tabla remisiones
            let th = this;
            th.fecha_carga = response.data.remision.FECHA_CARGADA;

            if (th.fecha_carga === null) {
                th.fecha_carga = "No Cargado";
            }

        },
        eliminar_archivo_drop: function () {
            let th = this;
            Swal.fire({
                title: "¿Estás seguro de eliminar el archivo?",
                text: "El archivo será eliminado del sistema",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function (result) {
                if (result.value) {
                    th.documento.ARCHIVO = "";
                    th.url_archivo = "";
                    /* limpiar dropzone */
                    th.dropzone_archivo = "";
                    /* espera a que rederise la pagina */
                    setTimeout(function () {
                        th.dropzone_archivo = new Dropzone('#archivo_remision', {
                            url: `${GLOBAL_APISERVER}`, // Set the url for your upload script location
                            paramName: "myFile", // The name that will be used to transfer the file
                            maxFiles: 1,
                            addRemoveLinks: true,
                            autoQueue: false, // Make sure the files aren't queued until manually added
                            headers: {
                                'token': GLOBAL_TOKEN,
                                'sesion': GLOBAL_SESION
                            },
                            acceptedFiles: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,application/pdf,application/xml",
                            success: function (file, response) {
                                console.log(response);
                                if (response.response === "success") {
                                    Swal.fire({
                                        title: "¡Éxito!",
                                        text: "El archivo se ha cargado correctamente",
                                        icon: "success",
                                        showCancelButton: false,
                                        confirmButtonText: "Aceptar",
                                        confirmButtonColor: "2B78C0",
                                    }).then(function (result) {
                                        $('#modal_archivos').modal('hide');
                                        th.dropzone_archivo.removeAllFiles();
                                        th.table_archivos.destroy();
                                        th.documento = {};
                                        th.obtener_archivos();
                                    });

                                }
                            }
                        });
                    }, 1000);

                }
            });
        },
        insertar_archivo: function () {
            let th = this;
            Swal.fire({
                title: "¿Estás seguro de subir el archivo?",
                text: "El archivo será cargado en el sistema",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            }).then(function (result) {
                if (result.value) {
                    if (th.documento.ARCHIVO != "" && th.documento.ID) {
                        let put_data = {
                            ID: th.documento.ID,
                            NOMBRE: th.documento.NOMBRE,
                            COMENTARIO: th.documento.COMENTARIO
                        };
                        axios.
                            put(GLOBAL_APISERVER + "/private/eldesastre/archivo_datos/", put_data)
                            .then(function (response) {
                                Swal.fire({
                                    title: "Archivo actualizado",
                                    text: "El archivo ha sido actualizado",
                                    icon: "success",
                                    confirmButtonText: "Continuar",
                                    confirmButtonColor: "2B78C0",
                                }).then(function (result) {
                                    if (result.value) {
                                        /* CERRAR MODAL */
                                        $("#modal_archivos").modal("hide");
                                        th.table_archivos.destroy();
                                        th.obtener_archivos();
                                    }
                                });
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    } else {
                        th.dropzone_archivo.options.url = `${GLOBAL_APISERVER}/private/eldesastre/upload/remisiones/archivo/?id=${id}&nombre=${th.documento.NOMBRE}&comentario=${th.documento.COMENTARIO}&id_archivo=${th.documento.ID}`;
                        console.log(th.dropzone_archivo.options.url);
                        th.dropzone_archivo.enqueueFiles(th.dropzone_archivo.getFilesWithStatus(Dropzone.ADDED));
                    }
                    // console.log(th.dropzone_archivo.getFilesWithStatus(Dropzone.ADDED));  
                }
            });
        },
        obtener_archivos: function () {
            let th = this;
            axios.get(GLOBAL_APISERVER + "/private/eldesastre/remisiones/archivos/" + id)
                .then(function (response) {
                    console.log("archivos", response);
                    /* pintar tabala */
                    let archivos = response.data;
                    console.log(archivos);
                    th.crear_tabla_archivos(archivos),
                        th.tabs(1);
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        crear_tabla_archivos: function (data) {
            let th = this;
            console.log("data", data);
            this.table_archivos = $('#databale-archivos').DataTable({
                data: data,
                columns: [
                    { "data": "NOMBRE" },
                    { "data": "FECHA" },
                    { "data": "COMENTARIO" },
                    {
                        "data": "ARCHIVO", render: function (data, type, row) {
                            return `<a href="${th.global_repo}/${data}" target="_blank" title="Ver archivo">
                        Ver Archivo 
                        </a>`;
                        }
                    },
                    {
                        "data": "ID", render: function (data, type, row) {
                            /* editar e eliminar */
                            return `<div class="form-group d-flex justify-content-center align-items-center">
                        <a class="btn btn-icon btn-light btn-hover-danger btn-sm eliminar-archivo" key="${data}">
                                    <span class="svg-icon svg-icon-danger svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                        </g>
                                    </svg>
                                    <!--end::Svg Icon-->
                                    </span>
                                </a>
                                <a class="btn btn-icon btn-light btn-hover-primary btn-sm modificar-archivo" key="${data}">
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
                                </div>`;
                        }
                    },
                ],
                language: {
                    processing: "Procesando...",
                    search: "",
                    searchPlaceholder: "Buscar productos",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty: "No se encontraron productos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros)",
                    infoPostFix: "",
                    loadingRecords: "Cargando registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No se encontraron registros",
                    aria: {
                        sortAscending: ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
                columnDefs: [],
            });
        },
        carga_productos: function () {
            let th = this;
            let post_data = {
                'FILE': th.file_excel_name,
                'ID_REMISION': id,
                'ADQUISICION': th.remision.ADQUISICION
            };
            console.log(post_data);
            axios.post(GLOBAL_APISERVER + "/private/eldesastre/bulk/remisiones_excel/", post_data)
                .then(function (response) {
                    KTApp.unblockPage();
                    Swal.fire({
                        title: "¡Éxito!",
                        text: "El archivo se ha cargado correctamente",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "2B78C0",
                    }).then(function (result) {
                        if (result.value) {
                            //recargar la pagina
                            window.location.reload();
                        }
                    });

                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        abrir_modal: function (id) {
            this.dropzone_corte_id = id;
            $("#modal-carga").modal("show");
        },
        abrir_modal3: function () {
            this.dropzone_corte_id = id;
            $("#modal-carga3").modal("show");
        },
        abrir_modalExtra: function (id) {
            this.dropzone_corte_id = id;
            $("#modal-cargaExtra").modal("show");
        },
        obtener_remision_detalle: function (id_remision) {
            let th = this;
            axios.get(GLOBAL_APISERVER + "/private/eldesastre/remision_detalle/?id=" + id_remision)
                .then(function (response) {
                    console.log("AGREGANDO", response);
                    let remision = response.data.remision_detalles[0];
                    th.nombre = remision.title;
                    th.sku = remision.gtin;
                    th.autor = remision.AUTOR;
                    th.op_editorial = remision.publisher;
                    remision.tipo_de_costo == null ? th.tipo_costo = th.tipo_costo_default : th.tipo_costo = remision.tipo_de_costo;
                    remision.valor_de_costo == null ? th.valor_costo = th.valor_costo_default : th.valor_costo = remision.valor_de_costo;
                    th.cantidad = remision.cantidad;
                    th.precio = remision.precio;
                    th.descuento = remision.descuento;
                    th.mostrar_modal_editar();

                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        cantidad_registros_ejemplares: function () {
            //<--- Mostar la cantidad de registros que existe de los productos de una remision --->
            this.cantidad_registros = Object.keys(this.remisiones_detalles).length;

            //<--- Sumar y mostrar la cantidad de ejemplares que hay en la remision --->
            let sumaEjemplares = 0;
            for (let key in this.remisiones_detalles) {
                sumaEjemplares += +this.remisiones_detalles[key].CANTIDAD_RECIBIDA;
                this.cantidad_ejemplares = sumaEjemplares;
            }
        },
        porciento_a_deber: async function (response) {
            //<--- Calcular el porciento de deuda --->
            //console.log("RESPUESTA DESDE METODO",response);
            for (let key in response) {
                let ObjetoP = response[key];
                let cantidad = parseInt(ObjetoP.cantidad);
                //console.log("CANTIDAD",cantidad);
                let vendidos = parseFloat(ObjetoP.VENDIDOS_REMISION);
                //console.log("VENDIDOS",vendidos);

                let restante = cantidad - vendidos;

                if (restante == 0) {
                    ObjetoP.PORCIENTO_DEUDA = 0.00;
                } else {
                    ObjetoP.PORCIENTO_DEUDA = ((restante / cantidad) * 100).toFixed(2);
                }
            }
            //console.log("RESPUESTA DESDE METODO",response);  
        },
        obtener_remision_detalles: function (id_remision) {
            let th = this;
            axios.get(GLOBAL_APISERVER + "/private/eldesastre/remision_detalle/?id=" + id_remision)
                .then(function (response) {
                    console.log(response);
                    let remision = response.data.remision_detalles[0];
                    th.nombre = remision.title;
                    th.sku = remision.gtin;
                    th.autor = remision.AUTOR;
                    th.op_editorial = remision.publisher;
                    th.vendidos = remision.vendidos;
                    remision.tipo_de_costo == null ? th.tipo_costo = th.tipo_costo_default : th.tipo_costo = remision.tipo_de_costo;
                    remision.valor_de_costo == null ? th.valor_costo = th.valor_costo_default : th.valor_costo = remision.valor_de_costo;
                    th.cantidad = remision.cantidad;
                    th.descuento = remision.descuento;
                    th.precio = remision.precio;
                    th.mostrar_modal_vendidos();

                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        elimir_producto_remision: function (id) {
            let th = this;
            axios.delete(GLOBAL_APISERVER + "/private/eldesastre/remision_detalle/?id=" + id)
                .then(function (response) {
                    console.log(response);
                    Swal.fire({
                        title: "Producto eliminado",
                        text: "El producto ha sido eliminado de la remisión",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "2B78C0",
                    }).then((result) => {

                        th.limpiar_campos();
                    }
                    );
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_busqueda: async function () {
            // console.log(this.productos_en_remision);
            window.addEventListener("keypress", function (event) {
                if (event.keyCode == 13) {
                    event.preventDefault();
                }
            }, false);

            if (this.loadingxd) {
                return;
            }
            this.datos = "";
            this.validar = {};
            this.loadingxd = true;
            await this.limpiar_modal();
            let busqueda = this.busqueda;
            //quitar - y espacios
            busqueda = busqueda.replace(/-/g, "");
            let th = this;
            this.sku = th.busqueda.trim();
            const meta = await axios.get(GLOBAL_APISERVER + "/private/eldesastre/search/producto/isbn/meta?isbn=" + busqueda)
            const inventario = await axios.get(GLOBAL_APISERVER + "/private/inventario/sku/producto/?sku=" + busqueda)  
            let data;
            console.log("INVENTARIO", inventario);
            if (meta.data.message != "No se encontraron datos") {
                data = JSON.parse(meta.data);
                th.nombre = data.content[0].title;
                th.validar.NOMBRE = true;
                console.log(th.validar.NOMBRE);
                //th.autor = data.content[0].contributors[0].firstName + " " + data.content[0].contributors[0].lastName;
                let autores = '';
                const contributors = data.content[0].contributors;
                for (let i = 0; i < contributors.length; i++) {
                    const autor = contributors[i].firstName + ' ' + contributors[i].lastName;
                    autores += autor;
                    if (i < contributors.length - 1) {
                        autores += '; ';
                    }
                }
                th.autor = autores;
                th.autor ? th.validar.AUTOR = true : th.validar.AUTOR = "";
                th.op_editorial = data.content[0].publisher;
                th.op_editorial ? th.validar.EDITORIAL = true : th.validar.EDITORIAL = "";
                th.valor_costo = th.valor_costo_default;
                th.tipo_costo = th.tipo_costo_default;
                th.precio = "";
                if (inventario.data.response != "error") {
                    th.precio = inventario.data.data.PRECIO;
                    th.precio ? th.validar.PRECIO = false : th.validar.PRECIO = "";
                    /* console.log(inventario.data.data.ID_PRODUCTO); */
                    this.id_producto = inventario.data.data.ID_PRODUCTO;
                }

                $('#modal-agregar-producto').modal('show');
                toastr.success("Producto encontrado");
                this.sku = th.busqueda.trim();
                this.busqueda = "";
                this.datos = "Metabooks";
            } else if (inventario.data.response != "error") { 
                if(inventario.data.response != ""){ 
                    this.id_producto = inventario.data.data.ID_PRODUCTO;
                }
                data = inventario.data;
                let caracteristicas = JSON.parse(data.data.CARACTERISTICAS);
                let editorial;
                let autor;
                await this.limpiar_modal();
                th.datos = "Inventario";
                th.nombre = data.data.NOMBRE;
                th.validar.NOMBRE = false
                th.valor_costo = th.valor_costo_default;
                th.tipo_costo = th.tipo_costo_default;
                th.cantidad = data.data.CANTIDAD;
                th.precio = data.data.PRECIO;
                th.validar.PRECIO = false;
                if (Object.keys(caracteristicas).length > 0) {
                    if (caracteristicas.hasOwnProperty('AUTOR')) {
                        //console.log('Existe el autor');
                        if (caracteristicas.AUTOR == "" || caracteristicas.AUTOR == null) {
                            autor = "";
                        } else {
                            autor = caracteristicas.AUTOR;
                        }
                    } else {
                        console.log('No existe el autor');
                    }

                    if (caracteristicas.hasOwnProperty('EDITORIAL')) {
                        // console.log('Existe la editorial');
                        if (caracteristicas.EDITORIAL == "" || caracteristicas.EDITORIAL == null) {
                            editorial = "";
                        } else {
                            editorial = caracteristicas.EDITORIAL;
                        }
                    } else {
                        console.log('No existe la editorial');
                    }
                }
                th.autor = autor;
                th.autor ? th.validar.AUTOR = false : th.validar.AUTOR = "";
                th.op_editorial = editorial;
                th.op_editorial ? th.validar.EDITORIAL = false : th.validar.EDITORIAL = "";
                toastr.success("Producto encontrado");
                $('#modal-agregar-producto').modal('show');
                this.busqueda = "";
            } else {
                this.limpiar_modal();
                toastr.error('Libro no encontrado');
                $('#modal-agregar-producto').modal('show');
                this.busqueda = "";
            }

            this.loadingxd = false;


        },
        guardar_remision: function () {
            if (this.id_editar == 0) {
                this.guardar_remision_nueva();
            }
            else {
                this.actualizar_producto();
            }
        },
        actualizar_vendidos: function () {
            let th = this;
            let sales = {
                TOTAL_VENDIDOS: th.vendido
            }
            Swal.fire({
                title: "¿Estás seguro de modificar estas ventas?",
                text: "",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Si, continuar",
                confirmButtonColor: "2B78C0",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#C82333",
            })
                .then(function (result) {
                    if (result.value) {
                        axios.put(GLOBAL_APISERVER + "/private/eldesastre/remision_vendidos/?id=" + th.id_editar, sales)
                            .then(function (response) {
                                console.log(response);
                                Swal.fire({
                                    title: "Producto actualizado",
                                    text: "El producto ha sido actualizado",
                                    icon: "success",
                                    showCancelButton: false,
                                    confirmButtonText: "Aceptar",
                                    confirmButtonColor: "2B78C0",
                                }).then((result) => {

                                    location.reload()
                                }
                                );
                            })
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });

        },
        actualizar_producto: function () {
            let th = this;
            let producto = {
                NOMBRE: th.nombre,
                SKU: th.sku,
                AUTOR: th.autor,
                EDITORIAL: th.op_editorial,
                TIPO_COSTO: th.tipo_costo,
                VALOR_COSTO: th.valor_costo,
                CANTIDAD: th.cantidad,
                PRECIO: th.precio,
                PROVEEDOR: th.remision.PROVEEDOR,
                ADQUISICION: th.remision.ADQUISICION,
                CARGADA: 0,
                DESCUENTO: th.descuento,
            };
            axios.put(GLOBAL_APISERVER + "/private/eldesastre/remision_detalle/?id=" + th.id_editar, producto)
                .then(function (response) {
                    console.log(response);
                    Swal.fire({
                        title: "Producto actualizado",
                        text: "El producto ha sido actualizado",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "2B78C0",
                    }).then((result) => {
                        //CERRAR MODAL
                        $('#modal-editar-producto').modal('hide');
                        th.limpiar_campos();
                    }
                    );
                })
                .catch(function (error) {
                    console.log(error);
                });

        },
        guardar_remision_nueva: function () {
            let th = this;
            let remision = {
                ID_REMISION: id,
                ID_PRODUCTO: th.id_producto,
                NOMBRE: th.nombre,
                SKU: th.sku,
                AUTOR: th.autor,
                EDITORIAL: th.op_editorial,
                TIPO_COSTO: th.tipo_costo,
                VALOR_COSTO: th.valor_costo,
                CANTIDAD: th.cantidad,
                PRECIO: th.precio,
                PROVEEDOR: th.remision.PROVEEDOR,
                ADQUISICION: th.remision.ADQUISICION,
                CARGADA: 0,
                DESCUENTO: th.descuento,
            };
            console.log("AGREGAR REMISION", remision);
            axios.post(GLOBAL_APISERVER + "/private/eldesastre/remision_detalle/", remision)
                .then(function (response) {
                    console.log(response);
                    Swal.fire({
                        title: "Producto agregado",
                        text: "El producto ha sido agregado",
                        icon: "success",
                        showCancelButton: false,
                        confirmButtonText: "Aceptar",
                        confirmButtonColor: "2B78C0",
                    }).then((result) => {
                        //CERRAR MODAL
                        $('#modal-agregar-producto').modal('hide');
                        th.limpiar_campos();
                    }
                    );
                })
                .catch(function (error) {
                    console.log(error);
                });

        },
        cargar_archivo: function () {
            let th = this;
            /* abrir modal */
            if (this.documento.ID != undefined) {
                this.documento = {}
                th.url_archivo = "";
            }
            $('#modal_archivos').modal('show');
        },

        agregar_producto: function (producto) {
            let th = this;
            producto.PROVEEDOR = this.remision.PROVEEDOR;
            producto.ID_REMISION = id;
            producto.precio = this.precio;
            axios
                .post(GLOBAL_APISERVER + "/private/eldesastre/remision/producto/", producto)
                .then(response => {
                    th.limpiar_campos();
                }).catch(error => {
                    console.log(error);
                });

            // console.log(producto);
            /*  this.productos_en_remision.push(producto); */
            /*   this.table.destroy();
              this.table.clear();  */
            /* this.crear_tabla(this.productos_en_remision); */
        },


        crear_tabla: function (resultados) {
            console.log("RESULTADOS", resultados);
            let tv = this;
            let descuentosCalculados = 0;

            this.table = $('#datatable-resultados').DataTable({
                responsive: true,
                dom: 'tip',
                "pageLength": 50,
                data: resultados,
                fixedHeader: true,
                columns: [
                    { data: 'gtin', width: "50px", },
                    { data: 'title', width: "50px", },
                    {
                        data: 'title', render: function (data, type, row) {

                            let colum = row['contributors'];
                            let autores = [];
                            if (row['contributors']) {


                                if (colum.filter(e => e.firstName != '').length > 0) {
                                    colum.forEach(function (nombre) {
                                        if (nombre.firstName != undefined || nombre.lastName != undefined) {
                                            autores.push(` ${nombre.firstName} ${nombre.lastName}`);
                                        }
                                    }
                                    );
                                }
                                if (autores.length > 0) {
                                    autores = autores[0];
                                } else {
                                    autores = "Autor Desconocido";
                                }
                            }
                            if (row['isbn']) {
                                return autores
                            } else {
                                return autores
                            }
                        }
                    },
                    { data: 'publisher', width: "50px", },
                    { data: 'cantidad', width: "50px", "className": "text-center", },
                    {
                        data: 'PRECIO2', width: "50px", "className": "text-center", render: function (data, type, full, meta) { //PRECIO2 es el precio correcto al hacer una actualización dentro de la tabla
                            return `<div>${'$' + data}</div>`
                        }
                    },
                    {// Columna para la informacion de ventas
                        data: 'ID', render: function (data, row, full, type, meta) {
                            const { cantidad, VENDIDOS, DEVUELTOS, tipo_de_costo, valor_de_costo, VENDIDOS_REMISION, PORCIENTO_DEUDA } = full;

                            const restantes = cantidad - parseInt(VENDIDOS) - parseInt(DEVUELTOS);
                            const valorDeCostoStr = tipo_de_costo === 'porcentaje' ? `${valor_de_costo + '%'}` : `${'$' + valor_de_costo}`;
                            const porcentajeDeudaStr = `${PORCIENTO_DEUDA}%`;



                            return `
                            <div style="text-align: left;"><b>Restantes:</b> ${restantes} </div>
                            <div style="text-align: left;"><b>Total Vendidos:</b> ${VENDIDOS} </div>
                            <div style="text-align: left;"><b>Total Devueltos:</b> ${DEVUELTOS} </div>
                            <div style="text-align: left;"><b>Tipo de Costo:</b> ${tipo_de_costo} </div>
                            <div style="text-align: left;"><b>Valor de Costo:</b> ${valorDeCostoStr} </div>
                            <div style="text-align: left;"><b>Vendidos en la Remision:</b> ${VENDIDOS_REMISION} </div>
                            <div style="text-align: left;"><b>Porciento Deuda:</b> ${porcentajeDeudaStr} </div>
                           
                            `;
                        }
                    },
                    {// Columna para los detalles del precio
                        data: 'ID', render: function (data, row, full, type, meta) {
                            const { VENDIDOS, tipo_de_costo, valor_de_costo, ID, PRECIO2, PRECIO } = full;

                            const porcentajeDescuento = 100 - parseFloat(valor_de_costo);
                            const descuento = tv.calcularDescuento(parseInt(ID), parseFloat(PRECIO2), porcentajeDescuento, tipo_de_costo, parseInt(VENDIDOS), parseFloat(PRECIO));

                            const TipoValorCosto = tipo_de_costo === 'porcentaje' ? `${porcentajeDescuento}%` : `$${porcentajeDescuento}`;

                            return `
                            <div style="text-align: left;"><b>Subtotal:</b> $${descuento.subtotal} </div>
                            <div style="text-align: left;"><b>Descuento:</b> $${descuento.descuentoTotal} </div>
                            <div style="text-align: left;"><b>Total:</b> $${descuento.total} </div>
                            <div style="text-align: left;"><b>A pagar:</b> ${TipoValorCosto} </div>
                            <div style="text-align: left;"><b>Ganancia:</b> $${descuento.ganancia} = ${descuento.gananciaPorcentaje}%</div>
                           
                            `;
                        }
                    },
                    {
                        data: 'ID', width: "50px", render: function (data, type, full, meta) {
                            return `
                    <div class="form-group d-flex justify-content-center align-items-center">
                        <a class="btn btn-icon btn-light btn-hover-primary btn-sm eliminar-remision" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar producto">
                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                        </g>
                                    </svg>
                                    <!--end::Svg Icon-->
                                    </span>
                                </a>
                                <a class="btn btn-icon btn-light btn-hover-primary btn-sm modifcar-remision" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Modificar producto">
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

                                <a class="btn btn-icon btn-light btn-hover-primary btn-sm modifcar-vendidos" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Modificar ventas">
                                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Cart2.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"/>
                                    <path d="M12,4.56204994 L7.76822128,9.6401844 C7.4146572,10.0644613 6.7840925,10.1217854 6.3598156,9.76822128 C5.9355387,9.4146572 5.87821464,8.7840925 6.23177872,8.3598156 L11.2317787,2.3598156 C11.6315738,1.88006147 12.3684262,1.88006147 12.7682213,2.3598156 L17.7682213,8.3598156 C18.1217854,8.7840925 18.0644613,9.4146572 17.6401844,9.76822128 C17.2159075,10.1217854 16.5853428,10.0644613 16.2317787,9.6401844 L12,4.56204994 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                    <path d="M3.28077641,9 L20.7192236,9 C21.2715083,9 21.7192236,9.44771525 21.7192236,10 C21.7192236,10.0817618 21.7091962,10.163215 21.6893661,10.2425356 L19.5680983,18.7276069 C19.234223,20.0631079 18.0342737,21 16.6576708,21 L7.34232922,21 C5.96572629,21 4.76577697,20.0631079 4.43190172,18.7276069 L2.31063391,10.2425356 C2.17668518,9.70674072 2.50244587,9.16380623 3.03824078,9.0298575 C3.11756139,9.01002735 3.1990146,9 3.28077641,9 Z M12,12 C11.4477153,12 11,12.4477153 11,13 L11,17 C11,17.5522847 11.4477153,18 12,18 C12.5522847,18 13,17.5522847 13,17 L13,13 C13,12.4477153 12.5522847,12 12,12 Z M6.96472382,12.1362967 C6.43125772,12.2792385 6.11467523,12.8275755 6.25761704,13.3610416 L7.29289322,17.2247449 C7.43583503,17.758211 7.98417199,18.0747935 8.51763809,17.9318517 C9.05110419,17.7889098 9.36768668,17.2405729 9.22474487,16.7071068 L8.18946869,12.8434035 C8.04652688,12.3099374 7.49818992,11.9933549 6.96472382,12.1362967 Z M17.0352762,12.1362967 C16.5018101,11.9933549 15.9534731,12.3099374 15.8105313,12.8434035 L14.7752551,16.7071068 C14.6323133,17.2405729 14.9488958,17.7889098 15.4823619,17.9318517 C16.015828,18.0747935 16.564165,17.758211 16.7071068,17.2247449 L17.742383,13.3610416 C17.8853248,12.8275755 17.5687423,12.2792385 17.0352762,12.1362967 Z" fill="#000000"/>
                                </g>
                            </svg><!--end::Svg Icon-->
                            </span>
                                </a>
                                
                            </div>
                                `;
                        }
                    },
                ],
                order: [],
                language: {
                    processing: "Procesando...",
                    search: "",
                    searchPlaceholder: "Buscar productos",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty: "No se encontraron productos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros)",
                    infoPostFix: "",
                    loadingRecords: "Cargando registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No se encontraron registros",
                    aria: {
                        sortAscending: ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
            });
        },

        calcularDescuento: function (id, precioVenta, descuento, tipoCosto, vendidos, costoProducto) {

            let subtotal, descuentoPesos, descuentoTotal, total, ganancia;

            if (tipoCosto == "porcentaje") {
                subtotal = vendidos * precioVenta;
                descuentoPesos = precioVenta * descuento / 100;
                descuentoTotal = descuentoPesos * vendidos;
                total = subtotal - descuentoTotal;
                ganancia = (precioVenta - costoProducto).toFixed(2);
                gananciaPorcentaje = (ganancia / precioVenta * 100).toFixed(2);
            } else {
                subtotal = vendidos * precioVenta; // 5 * 69 = 345
                descuentoTotal = descuento * vendidos; // 
                total = subtotal - descuentoTotal;
                ganancia = (precioVenta - costoProducto).toFixed(2);
                gananciaPorcentaje = (ganancia / precioVenta * 100).toFixed(2);
            }
            // Los if ayudan a almacenar los valores totales de cada producto sin que se repitan en un array
            if (!this.subTotales[id]) {
                this.subTotales[id] = 0;
                this.subtotal += subtotal;
            }
            this.subTotales[id] = subtotal;

            if (!this.descuentosTotales[id]) {
                this.descuentosTotales[id] = 0;
                this.descuento += descuentoTotal;
            }
            this.descuentosTotales[id] = descuentoTotal;

            if (!this.preciosTotales[id]) {
                this.preciosTotales[id] = 0;
                this.total += total;
            }
            this.preciosTotales[id] = total;

            return {
                subtotal: subtotal.toFixed(2),
                descuentoTotal: descuentoTotal.toFixed(2),
                total: total.toFixed(2),
                ganancia: ganancia,
                gananciaPorcentaje: gananciaPorcentaje,
            };
        },
        mostrar_total: function () { // muestra el total de la remision para ganancias y pagos

            this.total_pagar = 0;
            this.total_pagado = 0;
            this.ganancias = 0;

            for (const corte of this.all_corte) {
                this.total_pagar += corte.TOTAL_PAGAR;
                if (corte.ARCHIVO !== "") {
                    this.total_pagado += corte.TOTAL_PAGAR;
                    this.ganancias += corte.GANANCIA;
                }
            }
        },
        insertar_producto: function () {
            //Metodo para agregar un nuevo libro mediante el modal
            /*    let th = this;
              let producto = {
                   NOMBRE: th.nombre,
               this.limpiar_modal(); */


            console.log("entro a insertar producto");
        },
        limpiar_modal: function () {
            this.nombre = "";
            this.autor = "";
            this.gtin = "";
            this.op_editorial = "";
            this.tipo_costo = this.tipo_costo_default;
            this.valor_costo = this.valor_costo_default;
            this.cantidad = "";
            this.precio = ""
            this.id_editar = 0;
        },
        mostrar_modal_editar: function () {
            $('#modal-editar-producto').modal('show');
        },
        mostrar_modal_vendidos: function () {
            $('#modal-editar-vendidos').modal('show');
        },
        crear_tabla_modal: function (resultados) { // Crear tabla para el modal de corte
            let th = this;
            console.log("TABLA CORTE", resultados);
            this.tableModal = $('#datatable-modal').DataTable({
                responsive: true,
                dom: 'tip',
                "pageLength": 5,
                data: resultados,
                columnDefs: [
                    { "className": "text-center", "targets": 4 },
                ],
                columns: [
                    { data: 'NOMBRE' },
                    {
                        data: 'VENDIDOS_REMISION', width: "10%",
                        render: function (data, type, row) {
                            if (data == 0) {
                                return `
                            <input type="number" name="carritoProducto" id="carritoProducto" value="${data}" aria-describedby="passwordHelpBlock" class="form-control cantidad_productos text-center" disabled  required="true" data-precio-producto="${data}>
                            <small id="passwordHelpBlock" class="form-text text-muted">
                                No se puede realizar el corte
                            </small>`
                            } else {
                                if (row.TIPO_COSTO == "valor") {
                                    return `   
                                <input type="number" name="carritoProducto" id="carritoProducto" aria-describedby="passwordHelpBlock" class="form-control cantidad_productos text-center" value="${data}"  required="true" data-precio-producto="${row.VAL_COSTO}">
                                <small id="passwordHelpBlock" class="form-text text-muted">
                                No debe ser mayor a ${data}
                            </small>
                                `
                                } else if (row.TIPO_COSTO == "porcentaje") {
                                    let valor = (row.PRECIO * (row.VAL_COSTO / 100));
                                    return `   
                            <input type="number" name="carritoProducto" id="carritoProducto" aria-describedby="passwordHelpBlock" class="form-control cantidad_productos text-center" value="${data}"  required="true" data-precio-producto="${valor}">
                            <small id="passwordHelpBlock" class="form-text text-muted">
                                No debe ser mayor a ${data}
                            </small>
                            `
                                }
                            }
                        }
                    },
                    {
                        data: 'PRECIO',
                        render: function (data, type, row) {
                            let formateado = data.toLocaleString("en", {
                                style: "currency",
                                currency: "MXN"
                            });
                            return `<div>        
                            <th scope="row"><p class="font-weight-bold precio"><b>$${formateado}</b></p></th>
                        </div>`
                        }
                    },
                    { data: 'VAL_COSTO' },
                    {
                        data: "TOTAL",
                        render: function (data, type, row) {
                            // sumar total
                            return `<div class="input-group">
                        <div class="input-group-prepend">
                          <div class="input-group-text">$</div>
                        </div>
                        <input type="number" name="precioTotal" id="precioTotal" value="${row.TOTAL}" class="form-control text-center total_productos" disabled style="width: 70%;" readonly="true">
                      </div>`
                        }
                    },

                ],
                footerCallback: function (row, data, start, end, display) {
                    console.log("1");
                    var api = this.api(), data;
                    var intVal = function (i) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                                i : 0;
                    };
                    total = api
                        .column(4)
                        .data()
                        .reduce(function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                    $(api.column(4).footer()).html(
                        total.toLocaleString("en", {
                            style: "currency",
                            currency: "MXN"
                        })
                    );
                    th.guardar_total = total;
                    $('#datatable-modal').on('keyup', '.cantidad_productos', function () {
                        console.log("2");
                        var precio_p = $(this).data('precio-producto') // obtenemos el valor asignado en el atributo data-precio-producto
                        var cantidad = $(this).val() //obtenemos el valor propio del input
                        var input_total = $(this).closest('tr').find('.total_productos'); //con closest obtenemos el padre mas cercano tipo 'tr' y buscamos dentro de el input con la clase .total_productos
                        var total = precio_p * cantidad; //calculamos
                        input_total.val(total); //asignamos el valor
                        let total1 = 0;
                        let formateado = 0;
                        let total_productos = document.getElementsByClassName("total_productos");
                        for (let i = 0; i < total_productos.length; i++) {
                            total1 += parseFloat(total_productos[i].value);
                        }
                        formateado = total1.toLocaleString("en", {
                            style: "currency",
                            currency: "MXN"
                        });
                        console.log(formateado);
                        document.getElementById("total").value = formateado;
                        $(api.column(4).footer()).html(
                            formateado.toLocaleString("en", {
                                style: "currency",
                                currency: "MXN"
                            }));
                        th.guardar_total = total1;
                    });
                    // Total over this page
                    pageTotal = api
                        .column(4, { page: 'current' })
                        .data()
                        .reduce(function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);
                    let formateado = total.toLocaleString("en", {
                        style: "currency",
                        currency: "MXN"
                    });
                    // Update footer
                    $(api.column(4).footer()).html(formateado);
                },
                order: [],
                language: {
                    processing: "Procesando...",
                    search: "",
                    searchPlaceholder: "Buscar productos",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Página _PAGE_ de _PAGES_, de _TOTAL_ registros en total  ",
                    infoEmpty: "No se encontraron productos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros)",
                    infoPostFix: "",
                    loadingRecords: "Cargando registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No se encontraron registros",
                    aria: {
                        sortAscending: ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
            });
        },
        realizar_corte_detalles: function (id_remision) {
            let th = this;

            axios.get(GLOBAL_APISERVER + "/private/eldesastre/remisione/?id=" + id_remision)
                .then(function (response) {
                    let remision = response.data.remision;
                    let remision_detalle = response.data.remision_detalles[0];
                    th.Cantidad = remision.CANTIDAD_RECIBIDA
                    th.id_rem = remision.ID_REMISION
                    th.tipo_costo = remision_detalle.tipo_de_costo
                    th.valor_costo = remision_detalle.valor_de_costo
                    th.remision_detalle_id = remision_detalle.ID
                    th.remision_detalle_idProducto = remision_detalle.ID_PRODUCTO
                    th.total_vendidos = remision.TOTAL_VENDIDOS
                    th.nombre = remision_detalle.title
                    $productos = {
                        NOMBRE: th.nombre,
                        ID: th.remision_detalle_id,
                        REGRESADOS: th.Cantidad,
                        ID_PRODUCTOS: th.remision_detalle_idProducto,
                        ID_REMISIONs: th.id_rem,
                        TIPO_COSTO: th.tipo_costo,
                        VALOR_COSTO: th.valor_costo,
                        CANTIDAD_CORTE: th.total_vendidos
                    }

                    axios.post(GLOBAL_APISERVER + "/private/eldesastre/corte/", $productos)
                        .then(function (response) {

                            Swal.fire({
                                title: "Producto actualizado",
                                text: "El producto ha sido actualizado",
                                icon: "success",
                                showCancelButton: false,
                                confirmButtonText: "Aceptar",
                                confirmButtonColor: "2B78C0",
                            });
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                })

        },
        realizar_corte_detalles_todos: function (id_remision) {
            let th = this;
            let tabla_dddd = [];
            document.querySelectorAll('#datatable-modal tbody tr').forEach(function (e) {
                let filas = {
                    Nombre: e.querySelector('td').innerText,
                    VENDIDOS: e.querySelector('input').value,
                }
                tabla_dddd.push(filas);
            });
            tabla_dddd.forEach((elem, idx) => {
                tabla_dddd[idx].ID_REMISION = th.all_data[idx].ID_REMISION;
                tabla_dddd[idx].ID_PRODUCTO = th.all_data[idx].ID_PRODUCTO;
                tabla_dddd[idx].cantidad = th.all_data[idx].cantidad;
                tabla_dddd[idx].ID_DETALLES = th.all_data[idx].ID_DETALLES;
                tabla_dddd[idx].tipo_de_costo = th.all_data[idx].tipo_de_costo;
                tabla_dddd[idx].valor_de_costo = th.all_data[idx].valor_de_costo;
            })
            console.log(tabla_dddd);
            axios.post(GLOBAL_APISERVER + "/private/eldesastre/corte/", tabla_dddd)
                .then(function (response) {
                    console.log("realizar corte", response);
                    if (response.data.response == "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Corte realizado",
                            icon: "success",
                            showCancelButton: false,
                            confirmButtonText: "Aceptar",
                            confirmButtonColor: "2B78C0",
                        })
                            .then(result => {
                                location.reload();
                            });
                    } else {
                        Swal.fire({
                            title: "¡Atención!",
                            text: response.data.message,
                            icon: "error",
                            showCancelButton: false,
                            confirmButtonText: "Aceptar",
                            confirmButtonColor: "2B78C0",
                        });
                    }

                })
                .catch(function (error) {
                    console.log(error);
                });
        },

        crear_table_devolucion: function () { // Cerar tabla para el modal de devolución
            var resultados = this.all_data;
            console.log("TABLA MODAL DEVOLUCIONES", resultados);
            this.tableDevolucion = $('#datatable-modal-devolucion').DataTable({
                responsive: true,
                dom: 'tip',
                "pageLength": 5,
                data: resultados,
                columns: [
                    { data: 'title' },
                    {
                        data: 'valor_de_costo', "className": "text-center", render: function (data, row, full) {
                            //return valorDeCostoStr = full.tipo_de_costo === 'porcentaje' ? `${data + '%'}` : `${'$' + data}`;
                            if(full.tipo_de_costo === 'porcentaje'){
                                let total = (parseFloat(full.PRECIO2) * (parseFloat(data) / 100)) * parseInt(full.VENDIDOS_REMISION);
                                return `${'$' + total.toFixed(2)}`;
                            }else if(full.tipo_de_costo === 'valor'){
                                let total = parseFloat(data) * parseInt(full.VENDIDOS_REMISION);
                                return `${'$' + total.toFixed(2)}`;
                            }
                        }
                    },
                    { data: 'VENDIDOS', "className": "text-center" },
                    {
                        data: 'VENDIDOS', "className": "text-center", render: function (data, full, row) {
                            return parseInt(row['cantidad']) - parseInt(data) - parseInt(row['DEVUELTOS']);
                        }
                    },
                    {
                        data: 'ID', render: function (data, full, row) {
                            var maxDevolver = parseInt(row['cantidad']) - parseInt(row['VENDIDOS']) - parseInt(row['DEVUELTOS']);
                            return `  
                            <input type="number" class="form-control form-control-lg form-control-solid" id="input-devolver-${data}"> 
                            <small id="passwordHelpBlock" class="form-text text-muted">
                                'Máximo a devolver:' ${maxDevolver}
                            </small>
                            `;
                        }
                    },
                ],
                order: [],
                language: {
                    processing: "Procesando...",
                    search: "",
                    searchPlaceholder: "Buscar productos",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Página _PAGE_ de _PAGES_, Mostrando _END_ de _TOTAL_ registros en total ",
                    infoEmpty: "No se encontraron productos",
                    infoFiltered: "(Se encontraron _TOTAL_ registros)",
                    infoPostFix: "",
                    loadingRecords: "Cargando registros",
                    zeroRecords: "No se encontraron registros",
                    emptyTable: "No se encontraron registros",
                    aria: {
                        sortAscending: ":orden ascendente",
                        sortDescending: ":orden descendente"
                    }
                },
            });
            // Agregar evento change a todos los inputs de devolución
            var self = this;
            $(document).on('change', 'input[id^="input-devolver-"]', function () {
                var id = $(this).attr('id').split('-')[2];
                console.log(id);

                for (var i = 0; i < self.all_data.length; i++) {
                    var item = self.all_data[i];
                    
                    if (item.ID == id) {
                        item.totales = 0;
                        var maxDevolver = parseInt(item.cantidad) - parseInt(item.VENDIDOS) - parseInt(item.DEVUELTOS);
                        var valor = parseInt($(this).val());

                        if (valor > maxDevolver) {
                            toastr.warning('El valor ingresado es mayor que el máximo permitido.', "¡Atención!");
                            $(this).val(0);
                            item.totales = 0;
                        } else if (valor < 0) {
                            toastr.warning('El valor ingresado es menor que el mínimo permitido.', "¡Atención!");
                            $(this).val(0);
                            item.totales = 0;
                        } else {
                            item.totales = valor;
                        }
                    }
                }

            });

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

        formatDate: function (value) {
            if (value) {
                if (value != "No Cargado") { // Esto es especifico para la Fecha de Carga de la Remision
                    return moment(String(value)).format('DD/MM/YYYY');
                } else {
                    return value;
                }
            } else {
                return value = "Sin Fecha";
            }
        },
    },

});