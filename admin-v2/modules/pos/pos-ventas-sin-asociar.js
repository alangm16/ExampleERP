axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

let id_venta_factura = null;

var app = new Vue({
    el: '#vue-content',
    data: {
        ubicacion: $("#dropdownSucursal").attr("ubicacion"),
        ventas: [],
        productos_en_venta: {},
        table: '',
        op_tipo_pago: { selected: '' },
        usuario: [],
        productos: [],
        vendedor: '',
        venta: {},
        select2Producto: {}
    },
    mounted: async function () {

        let th = this;

        $('#rango_fechas').datepicker({
            todayHighlight: true,
            templates: {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>',
            },
            format: 'dd/mm/yyyy',
        });

        await this.obtener_ventas();
        await this.crear_tabla();
        await this.obtener_usuarios();
        await this.obtener_productos();

        $('#datatable-ventas').on('draw.dt', function () {
            $('#datatable-ventas [data-toggle="tooltip"]').tooltip();
        });
        $('#datatable-ventas [data-toggle="tooltip"]').tooltip();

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
        $('#datatable-ventas').on("click", ".asociar-inventario", function () {
            let id = $(this)[0];
            let idVenta = $(id).attr("key");
            th.show_modal_asociar_inventario(idVenta);
        });

    },
    methods: {
        obtener_ventas: async function () {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Buscando...'
                });
                let fecha_inicial = $("input[name='fecha_inicial']").val() ? `${moment($("input[name='fecha_inicial']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD')} 00:00:00` : '';
                let fecha_final = $("input[name='fecha_final']").val() ? `${moment($("input[name='fecha_final']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD')} 23:59:59` : '';
                let params = {
                    ubi: this.ubicacion,
                    fecha_inicial,
                    fecha_final
                }
                let response = await axios.get(GLOBAL_APISERVER + '/private/pos/ventas/no_asociadas_a_inv/', { params })
                if (response.response === "error") return toastr.error("Algo salio mal");
                let { data: ventas = [] } = response.data;
                let { total_ventas: total_ventas = [] } = response.data;
                this.ventas = ventas;
                this.total_ventas = total_ventas;
                KTApp.unblockPage();
            } catch (error) {
                console.error(error);
                KTApp.unblockPage();
            }
        },
        obtener_usuarios: async function () {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/pos/usuarios/');
                let { data: usuario = [] } = response.data;
                this.usuario = usuario;
            } catch (error) {
                console.log(error);
            }
        },
        obtener_productos: async function () {
            try {
                let params = {
                    ubi: this.ubicacion
                }
                let response = await axios.get(GLOBAL_APISERVER + '/private/inventario/all/productos/', { params });
                let { data: productos = [] } = response.data;
                this.productos = productos;
            } catch (error) {
                console.log(error);
            }
        },
        crear_tabla: function () {
            let th = this;
            this.table = $('#datatable-ventas').DataTable({
                responsive: true,
                pageLength: 50,
                columnDefs: [
                    { responsivePriority: 10001, targets: 7 },
                    { responsivePriority: 10002, targets: 9 }
                ],
                data: this.ventas,
                dom: `<'row'<'col-sm-12 col-md-4 d-flex align-items-center' <'#total_ventas'> ><'col-sm-12 col-md-4 d-flex justify-content-center'f><'col-sm-12 col-md-4 d-flex justify-content-center'l>>
                <'row'<'col-sm-12'tr>>
                <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'p>>`,
                columns: [
                    { data: 'ID', width: "10%" },
                    {
                        data: 'TIPO_DE_PAGO', width: "10%", render: function (data, type, row) {
                            let aux = '';
                            if (data === 'servicio de entrega') {
                                aux = row['TIPO_SERVICIO_ENTREGA'] ? `<br>(${row['TIPO_SERVICIO_ENTREGA']})` : '';
                            }
                            else if (data === 'tarjeta') {
                                aux = row['TIPO_TARJETA'] ? `<br>(${row['TIPO_TARJETA']})` : '';
                            }
                            return data.replace(/\b\w/g, l => l.toUpperCase()) + aux
                        }
                    },
                    { data: 'TOTAL', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'PAGA_CON', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    { data: 'CAMBIO', render: $.fn.dataTable.render.number(',', '.', 2, '$') },
                    {
                        data: 'FECHA_CREACION', width: "15%", render: function (data, type, row, meta) {
                            row["HORA"] = data.substr(11, 18);
                            data = data.substr(0, 10).split('-').reverse().join('/');
                            return data;
                        }
                    },
                    { data: 'HORA' },
                    {
                        data: 'PRODUCTOS', render: function (data, type, full, meta) {
                            let productos = JSON.parse(data);
                            let size = productos.length;
                            let productos_template = "";
                            for (let j = 0; j < size; j++) {
                                productos_template += `<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">${productos[j].NOMBRE.replace(/\b\w/g, l => l.toUpperCase())} <span class="text-muted font-weight-bold">${productos[j].CATEGORIA ? productos[j].CATEGORIA : 'no en inventario'} (${productos[j].SKU ? productos[j].SKU : 'no en inventario'}) Cantidad  ${productos[j].CANTIDAD_EN_CARRITO} - $${productos[j].PRECIO_DESCUENTO ? productos[j].PRECIO_DESCUENTO : productos[j].PRECIO}</span></span>`;
                                if (productos[j].NOMBRE_CANAL_VENTA)
                                    productos_template += `<span class="font-weight-bold text-muted font-size-sm"> - Vendido a través del canal de ${productos[j].NOMBRE_CANAL_VENTA}</span>`;
                                productos_template += "<br>";
                                if (productos[j].PRECIO_DESCUENTO) {
                                    productos_template += `<span class="text-dark-75 font-size-sm">Precio: $${productos[j].PRECIO_DESCUENTO}, descuento aplicado: ${productos[j].DESCUENTO} </span>`;
                                    if (j !== size - 1) productos_template += "<br>";
                                }
                            }
                            data = productos_template;
                            return data;
                        }
                    },
                    { data: 'NOMBRE' },
                    {
                        data: 'PAGO_DIVIDIDO', render: function (data, type, row, meta) {
                            try {
                                if (data === null || data === "null") return 'No Aplica';
                                let pago_dividido = JSON.parse(data);
                                if (pago_dividido.length === 0) return 'No Aplica';
                                let pago_div_template = "";
                                pago_dividido.forEach((pd) => {
                                    //console.log(pd + row["ID"]);
                                    let text_primary = "";
                                    let text_primary_end = ""
                                    if (th.op_tipo_pago.selected.toUpperCase() === pd.TIPO_DE_PAGO.toUpperCase()) {
                                        text_primary = '<span class="text-primary">';
                                        text_primary_end = "</span>"
                                    }
                                    pago_div_template += `${pd.TIPO_DE_PAGO}: ${text_primary} $${KTUtil.numberString(Number(pd.PAGO).toFixed(2))} ${text_primary_end} <br>`;
                                });
                                return pago_div_template;
                            }
                            catch (e) {
                                return "Error al procesar el pago dividido";
                            }
                        }
                    },
                    {
                        data: 'ID', render: function (data, type, row, meta) {
                            return `
                            <a class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon asociar-inventario" key="${data}" data-toggle="tooltip" data-placement="top" data-original-title="Asociar a inventario">
                                <i class="fas fa-exchange-alt"></i>
                            </a>
                        `;
                        }
                    }
                ],

                buttons: [
                    'print',
                    'copyHtml5',
                    {
                        extend: 'excelHtml5',
                        exportOptions: {
                            format: {
                                body: function (data, type, row, meta) {
                                    if (row === 1) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n ');
                                        return valor;
                                    }
                                    if (row === 9) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="text-primary">', '\n')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    if (row === 7) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">', '• ')
                                            .replaceAll('<span class="text-muted font-weight-bold">', '')
                                            .replaceAll('</span>', '');
                                        //            console.log(valor);
                                        return valor;
                                    }
                                    if (row === 10) {
                                        return '';
                                    }
                                    return data;
                                }
                            }
                        }
                    },
                    'csvHtml5',
                    {
                        extend: 'pdfHtml5',
                        exportOptions: {
                            format: {
                                body: function (data, type, row, meta) {
                                    if (row === 1) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n ');
                                        return valor;
                                    }
                                    if (row === 9) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll('<br>', '\n')
                                            .replaceAll('<span class="text-primary">', '\n')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    if (row === 7) {
                                        let valor = data.toString();
                                        valor = valor.replaceAll("<br>", "\n")
                                            .replaceAll('<span class="font-weight-bold text-dark-75 text-hover-primary font-size-sm">', '• ')
                                            .replaceAll('<span class="text-muted font-weight-bold">', '')
                                            .replaceAll('</span>', '');
                                        return valor;
                                    }
                                    if (row === 10) {
                                        return '';
                                    }
                                    return data;
                                }
                            }
                        }
                    },
                ],
                order: [],
                language: {
                    processing: "Buscando...",
                    search: "Buscar",
                    lengthMenu: "Mostar _MENU_ registros",
                    info: "Mostrando _TOTAL_ registros de página _PAGE_ de _PAGES_, de _MAX_ registros en total  ",
                    infoEmpty: "No se encontraron ventas",
                    infoFiltered: "(Se encontraron _TOTAL_ registros con los filtros aplicados)",
                    infoPostFix: "",
                    loadingRecords: "Cargando Registros",
                    zeroRecords: "No se encontraron registros de venta",
                    emptyTable: "No se encontraron registros de venta",
                    aria: {
                        sortAscending: ": activer pour trier la colonne par ordre croissant",
                        sortDescending: ": activer pour trier la colonne par ordre décroissant"
                    }
                },


            });

            if (!this.total_ventas) this.total_ventas = 0;
            $("#total_ventas").html('<p style="margin-top:16px"><span  class="font-weight-bolder">Total de ventas:</span> $' + KTUtil.numberString(this.total_ventas) + '</p>');
        },
        actualizar_tabla: async function () {
            await this.table.destroy();
            await this.crear_tabla();
        },
        obtener_ventas_filtros: async function () {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Buscando...'
                });
                let fecha_inicial = $("input[name='fecha_inicial']").val() ? `${moment($("input[name='fecha_inicial']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD')} 00:00:00` : '';
                let fecha_final = $("input[name='fecha_final']").val() ? `${moment($("input[name='fecha_final']").val(), 'DD-MM-YYYY').format('YYYY-MM-DD')} 23:59:59` : '';
                let params = {
                    ubi: this.ubicacion,
                    fecha_inicial,
                    fecha_final,
                    tipo_pago: this.op_tipo_pago.selected,
                    usuario: this.vendedor
                }
                let response = await axios.get(GLOBAL_APISERVER + '/private/pos/ventas/no_asociadas_a_inv/filtros/', { params })
                if (response.response === "error") toastr.error("Algo salio mal!");
                let { data: ventas = [] } = response.data;
                let { total_ventas: total_ventas = [] } = response.data;
                this.ventas = ventas;
                this.total_ventas = total_ventas;
                await this.actualizar_tabla();
                KTApp.unblockPage();
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
        show_modal_asociar_inventario: async function (idVenta) {
            try {
                KTApp.blockPage({
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Procesando...'
                });
                this.productos_en_venta = {};
                let params = {
                    id: idVenta
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/pos/venta/`, { params })
                if (response.data.response === "error") return toastr.error("Algo salio mal");
                this.venta = response.data.data;
                this.venta.PRODUCTOS = JSON.parse(this.venta.PRODUCTOS);
                $("#modal-productos-en-venta").modal("show");
                KTApp.unblockPage();
            } catch (error) {
                console.log(error);
                KTApp.unblockPage();
            }
        },
        resetear_filtros: async function () {
            this.vendedor = '';
            this.op_tipo_pago.selected = '';
            $('#rango_fechas').datepicker('setDate', null);
            $("input[name='fecha_inicial']").val("");
            $("input[name='fecha_final']").val("");
            await this.obtener_ventas();
            await this.actualizar_tabla();
        },
        init_select2: function (id) {
            let th = this;
            this.$nextTick(() => {
                if (this.select2Producto[id]) return;
                this.select2Producto[id] = true;
                $('#' + id).select2({
                    placeholder: "Elige un producto"
                });
                $('#' + id).on("change", function (e) {
                    th.productos_en_venta[$('#' + id).attr("index")] = {
                        ID_PRODUCTO: $(this).val(),
                    }
                });
            });
        },
        asociar_venta_a_inventario: async function () {
            try {
                let productos = [... this.venta.PRODUCTOS];
                for (let index = 0; index < productos.length; index++) {
                    if (this.productos_en_venta[index]) {
                        let prop = { ...this.productos.find(p => p.ID_PRODUCTO === this.productos_en_venta[index].ID_PRODUCTO) };
                        if (prop.PRECIO) delete (prop.PRECIO);
                        productos[index] = {
                            ASOCIADO_A_INVENTARIO: true,
                            ...productos[index],
                            ...prop,
                            ID_UBICACION: this.ubicacion
                        };
                        if (productos[index].ID) delete (productos[index].ID);
                    }
                }

                let productosAsociados = productos.filter(p => p.ASOCIADO_A_INVENTARIO); // Agregar al post_data solo los productos que se asociaron
                let post_data = {
                    ID_VENTA: this.venta.ID,
                    ID_UBICACION: this.ubicacion,
                    PRODUCTOS: productosAsociados,
                }
                console.log(post_data);
                let response = await axios.put(`${GLOBAL_APISERVER}/private/pos/venta/productos/asociar_a_invetario/`, post_data)
                if (response.data.response === "success") {
                    await Swal.fire("¡Excelente!", "Los productos se han asociado correctamente al inventario", "success");
                    location.reload();
                } else {
                    toastr.error("Algo salio mal, intentalo más tarde");
                }
            } catch (error) {
                console.log(error);
            }
        }
    },
})

