axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    components: {
        Pagination,
    },
    data: {
        dividido_pago: [],
        pago: [],
        efectivo: [],
        cambio_d: [''],
        baucher: [],
        banco_d: [],
        cuenta_d: [],
        referencia_d: [],
        fecha_d: [],
        hora_d: [],
        suma_pago: 0,
        select: [],
        pago_tarjeta: [],
        dividido: Number,
        message: 'Hola Vue!',
        no_image: 'assets/media/clever/no-image.png',
        image: GLOBAL_PUBLIC_REPO,
        busqueda: '',
        categorias: [],
        accesos_directos: [],
        productos_ad: [],
        acceso_directo_seleccionado: "",
        op_categoria: { selected: '' },
        productos: [],
        carrito: [],
        paga_con: "",
        op_tarjeta: { selected: '' },
        folio_baucher: "",
        op_categoria_np: { selected: 'Cafetería' },
        sku_np: "",
        nombre_np: "",
        precio_np: "",
        boton_borrar_todo: "Borrar Todo",
        cantidad_np: 1,
        nombre_canasta: "",
        canastas: [],
        canasta: {
            nombre: "",
            carrito: []
        },
        index_canasta_borrar: -1,
        canasta_seleccionada: "",
        pagina_actual: 1,
        por_pagina: 20,
        // pago por transferencia
        banco: "",
        cuenta: "",
        referencia: "",
        numero_orden_externo: "",
        servicio_entrega: "uber eats",
        ticket: "",
        producto_np: "",
        loading: false,
        btn_producto: true,
        //fecha: "",
        //hora: ""
        requiere_factura: "si",
        rfc_factura: "",
        nombre_factura: "",
        tipo_factura: "",
        email_factura: "",
        id_venta: "",
        instancia: "",
        ubicacion: $("#dropdownSucursal").attr("ubicacion"),
        existencias: 0,
        tipo_descuento: { selected: '' },
        descuento_aplicar: 0,
        descuento_aplicado: 0,
        id_instancia: null,
        comision: {},
        cliente_elegido: null,
        clientes: [],
        eleccion_usuario: false
    },
    mounted: function () {
        this.init(); //init will execute at pageload
        this.busca_productos();
        this.buscar_canastas();
        this.obtener_accesos_directos();
        this.obtener_categorias();
        this.eventos();
        this.select[0] = "Efectivo";
        this.select[1] = "Efectivo";
        this.cambio_d[0] = 0.00;
        this.cambio_d[1] = 0.00;
        this.dividido = 2;

        $('#clientes').select2({
            placeholder: "Elige un cliente de mayoreo",
            language: {
                "noResults": function () {
                    return "Sin resultados";
                }
            }
        });

        $('#modal-comprobante').on('hidden.bs.modal', () => {
            $("#modal-requiere-factura").modal("show");
        });

        $('#kt_blockui_modal_custom_text_1_btn').click(function () {
            KTApp.block('#modal-pago-dividido .modal-content', {
                overlayColor: '#000000',
                state: 'danger',
                message: 'Espera un momento...'
            });
            setTimeout(function () {
                KTApp.unblock('#modal-pago-dividido .modal-content');
            }, 2000);
        });
        $('#kt_blockui_modal_custom_text_2_btn').click(function () {
            KTApp.block('#modal-pago-efectivo .modal-content', {
                overlayColor: '#000000',
                state: 'danger',
                message: 'Espera un momento...'
            });
            setTimeout(function () {
                KTApp.unblock('#modal-pago-efectivo .modal-content');
            }, 2000);
        });
        $('#kt_blockui_modal_custom_text_3_btn').click(function () {
            KTApp.block('#modal-pago-tarjeta .modal-content', {
                overlayColor: '#000000',
                state: 'danger',
                message: 'Espera un momento...'
            });
            setTimeout(function () {
                KTApp.unblock('#modal-pago-tarjeta .modal-content');
            }, 2000);
        });
        $('#kt_blockui_modal_custom_text_4_btn').click(function () {
            KTApp.block('#modal-pago-transferencia .modal-content', {
                overlayColor: '#000000',
                state: 'danger',
                message: 'Espera un momento...'
            });
            setTimeout(function () {
                KTApp.unblock('#modal-pago-transferencia .modal-content');
            }, 2000);
        });
        $('#kt_blockui_modal_custom_text_5_btn').click(function () {
            KTApp.block('#modal-pago-servicio-entrega .modal-content', {
                overlayColor: '#000000',
                state: 'danger',
                message: 'Espera un momento...'
            });
            setTimeout(function () {
                KTApp.unblock('#modal-pago-servicio-entrega .modal-content');
            }, 2000);
        });
    },
    computed: {
        total_carrito() {
            var result = 0.0;
            this.carrito.forEach(function (producto, index) {
                result += producto.PRECIO_DESCUENTO != "" ? parseFloat(parseFloat(producto.PRECIO_DESCUENTO) * producto.CANTIDAD_EN_CARRITO) :
                    parseFloat(parseFloat(producto.PRECIO) * producto.CANTIDAD_EN_CARRITO);
            });
            return result;
        },
        cambio() {
            var paga_con_float;
            var cambio;

            if (this.paga_con == "") {
                paga_con_float = 0.0;
            }
            else {
                paga_con_float = parseFloat(this.paga_con.replace(",", ""));
            }

            cambio = paga_con_float - this.total_carrito;
            if (cambio < 0) {
                cambio = 0;
            }

            return cambio;
        },
        mostar_productos_paginacion() {
            let startIndex = this.por_pagina * (this.pagina_actual - 1);
            let endIndex = startIndex + this.por_pagina;
            $(".VuePagination").children('nav').addClass("d-flex flex-column align-items-end");
            return this.productos.slice(startIndex, endIndex);
        }
    },
    methods: {
        init: function () {
            this.id_instancia = id_instancia;
            $(".txt-moneda").inputmask({ alias: "currency", prefix: '', rightAlign: false });
            // fecha pago transferencia
            if (KTUtil.isRTL()) {
                arrows = {
                    leftArrow: '<i class="la la-angle-right"></i>',
                    rightArrow: '<i class="la la-angle-left"></i>'
                }
            } else {
                arrows = {
                    leftArrow: '<i class="la la-angle-left"></i>',
                    rightArrow: '<i class="la la-angle-right"></i>'
                }
            }
            $('#fecha').datepicker({
                rtl: KTUtil.isRTL(),
                todayHighlight: true,
                orientation: "top left",
                templates: arrows,
                format: 'dd/mm/yyyy'
            });
            axios
                .get(
                    GLOBAL_APISERVER + '/private/inventario/ubicaciones_user/'
                )
                .then(response => {
                    if (typeof response.data.data === "undefined") {
                        if (typeof this.ubicacion != "undefined") {
                            location.replace("./?view=pos-nueva-venta&menu=pos-nueva-venta&new_sucursal=0");
                        }
                        Swal.fire("¡Atención!", "Contacta a tu administrador para asignarte sucursales", "warning");
                    } else {
                        if (!this.ubicacion) {
                            if (response.data.data.length > 1) {
                                $("#modal-permisos-a-ubicacion").modal("show");
                            } else {
                                location.replace("./?view=pos-nueva-venta&menu=pos-nueva-venta&new_sucursal=" + response.data.data[0]["ID"]);
                            }
                        }
                    }
                })
                .catch(function (error) {
                    console.error(error);
                });
            this.obtener_canastas();
        },
        agregar_dividido: function () {
            this.dividido++;
            this.select[this.dividido - 1] = "Efectivo";

        },
        quitar_dividido: function () {
            if (this.dividido <= 2) {
                this.dividido = 2;
            } else {
                this.select.splice(this.dividido, 1);
                this.dividido--;
            }
        },
        obtener_canastas: async function () {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/pos/canastas/')
                return JSON.parse(response.data.data)
            } catch (error) {
                return []
            }
        },
        obtener_canastas_listado: async function (canasta = "") {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/pos/canastas/listado/?id=' + canasta);
                let canastas = [];
                response.data.data.forEach(function (valor, indice1, array) {
                    let canastas_carritos = JSON.parse(valor.DATA);
                    canastas_carritos.forEach(function (valor1, indice, array) {
                        valor1.carrito.forEach(function (valor2, indice, array) {
                            if (!valor2.PRECIO_DESCUENTO && !valor2.DESCUENTO) {
                                valor2 = Object.assign(valor2, { PRECIO_DESCUENTO: "" },
                                    { DESCUENTO: "" });
                            }
                        });
                        let nombre = valor.NOMBRE_USUARIO.split(" ");
                        valor1 = Object.assign(valor1, { ID_USUARIO: valor.ID_USUARIO },
                            { NOMBRE_USUARIO: nombre[0] });
                        canastas.push(valor1);
                    });
                });
                //console.log(canastas);
                return canastas;
            } catch (error) {
                return []
            }

        },
        guardar_canastas: async function () {
            axios
                .post(
                    GLOBAL_APISERVER + '/private/pos/canastas/',
                    {
                        'data': JSON.stringify(this.canastas),
                        'id_usuario': this.usuario_canasta
                    }
                )
                .catch(function (error) {
                    console.error(error);
                });
        },
        convetir_numero: function () {
            this.dividido = Number(this.dividido);
            for (i = 0; i < this.dividido; i++) {
                this.select[i] = "Efectivo";
            }
        },
        busca_productos: function () {
            this.productos = [];
            this.loading = true;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/pos/buscar/?ubi=' + this.ubicacion + '&c=' + this.op_categoria.selected + '&b=' + this.busqueda
                )
                .then(response => {

                    setTimeout(() => {
                        this.loading = false;
                        this.productos = response.data.data;
                        //console.log(response);
                        if (response.data.producto) {

                            this.agregar_a_carrito(response.data.producto);
                        }
                    }, 200)
                })
                .catch(function (error) {
                    console.error(error);
                })
        },
        agregar_a_carrito: function (id_producto) {
            axios
                .get(
                    GLOBAL_APISERVER + '/private/pos/producto/?ubi=' + this.ubicacion + '&id=' + id_producto
                )
                .then(response => {
                    //console.log(response);
                    if (response.data.errors == "No hay datos para esta combinación de parámetros") {
                        let th = this;
                        let carrito = {};
                        carrito.CANTIDAD_EN_CARRITO = 1;
                        carrito.NOMBRE = this.nombre_np;
                        //carrito.CATEGORIA = this.op_categoria_np.selected;
                        carrito.PRECIO = this.precio_np;
                        carrito.IMAGEN = null;
                        carrito.PRECIO_DESCUENTO = "";
                        carrito.DESCUENTO = "";
                        this.carrito.push(carrito);
                    } else {
                        var index = this.carrito.findIndex(c => {

                            return c.ID_PRODUCTO === response.data.data.ID_PRODUCTO
                        });
                        if (index != -1) {

                            this.carrito[index].CANTIDAD_EN_CARRITO += 1;
                            if (response.data.data.CONTABLE == "T") {

                                if (this.carrito[index].CANTIDAD_EN_CARRITO > this.carrito[index].CANTIDAD) {

                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'No cuenta con suficientes existencias, te sugerimos revisar sus existencias en el inventario',
                                        html: 'El produto agotado es: <b>' + this.carrito[index].NOMBRE + '</b>',
                                    });
                                    this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
                                } else { toastr.success("Producto agregado"); }
                            } else { toastr.success("Producto agregado"); }
                        }
                        else {


                            if (response.data.data.CANTIDAD <= 0) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Producto no cuenta con suficientes existencias'

                                })

                            } else {
                                response.data.data.CANTIDAD_EN_CARRITO = 1;
                                response.data.data.PRECIO_DESCUENTO = "";
                                response.data.data.DESCUENTO = "";
                                this.carrito.push(response.data.data);
                                this.existencias = response.data.data.CANTIDAD;
                                toastr.success("Producto agregado");


                            }
                        }
                    }
                    this.actualizar_canasta_tiempo_real();
                    this.limpiar_campos_modal_producto();
                })
                .catch(function (error) {
                    console.error(error);
                });
        },
        tipo_de_pago: function () {
            if (this.carrito.length == 0) {
                // alert("El carrito está vacío");
                Swal.fire("¡Atención!", "No hay productos agregados al carrito", "warning");
                return;
            }
            this.obtener_comision();
            let validar_mayoreo = this.carrito.find(element => element.NOMBRE_CANAL_VENTA == 'Mayoreo')
            if (validar_mayoreo != undefined && this.eleccion_usuario == false) {
                this.obtener_clientes();
                $("#modal-buscar-usuario").modal("show");
                this.eleccion_usuario = true;

            } else {
                $("#modal-buscar-usuario").modal("hide");
                $("#modal-pago-efectivo").modal("hide");
                $("#modal-pago-tarjeta").modal("hide");
                $("#modal-pago-transferencia").modal("hide");
                $("#modal-pago-clip").modal("hide"); //Ana
                $("#modal-pago-servicio-entrega").modal("hide");
                $("#modal-pago-dividido").modal("hide");
                $("#modal-tipo-pago").modal("show");
            }
        },
        pago_en_efectivo: function () {
            this.paga_con = ""
            $("#modal-tipo-pago").modal("hide");
            $("#modal-pago-efectivo").modal("show");
        },
        pago_dividido: function () {
            this.paga_con = ""
            $("#modal-tipo-pago").modal("hide");
            $("#modal-pago-dividido").modal("show");
        },
        pago_con_tarjeta: function () {
            this.op_tarjeta.selected = "";
            this.folio_baucher = "";
            $("#modal-tipo-pago").modal("hide");
            $("#modal-pago-tarjeta").modal("show");
        },
        pago_por_transferencia: function () {
            this.banco = null;
            this.cuenta = null;
            this.referencia = null;
            $("#modal-tipo-pago").modal("hide");
            $("#modal-pago-transferencia").modal("show");
        },
        //Ana
        pago_con_clip: function () {
            this.folio_baucher = "";
            $("#modal-tipo-pago").modal("hide");
            $("#modal-pago-clip").modal("show");
        },
        pago_por_servicio_entrega_externo: function () {
            this.numero_orden_externo = null;
            // console.log(this.id_instancia);
            if (this.id_instancia == 45) {
                this.servicio_entrega = "Mercado Libre";
                const select = document.querySelector('#select_servicio_entrega');
                select.setAttribute("disabled", "true");
            } else {
                this.servicio_entrega = "uber eats";
            }
            $("#modal-tipo-pago").modal("hide");
            $("#modal-pago-servicio-entrega").modal("show");
        },
        print_comprobante: function () {
            $('#ticket').printThis({
                debug: false,
                importCSS: false,
                importStyle: true,
                loadCSS: "./assets/css/style.bundle.css",
                base: true
            });
        },
        imprime_comprobante: function (id_venta) {
            axios
                .get(
                    GLOBAL_APISERVER + '/private/pos/venta/?id=' + id_venta
                )
                .then(response => {
                    let comprobante = response.data.data;
                    let comprobante_productos = JSON.parse(comprobante.PRODUCTOS);
                    let comprobante_fecha = comprobante.FECHA ? comprobante.FECHA + " " + comprobante.HORA : comprobante.FECHA_CREACION;
                    // Format Date
                    let newdate = comprobante_fecha.split(" ");
                    newdate[0] = newdate[0].split('-').reverse().join('/');
                    comprobante_fecha = newdate[0] + ' ' + newdate[1];
                    let comprobante_plantilla = `
                    <div id="ticketbonito" class="card card-custom gutter-b" style="width: 208px !important;">
                    <div class="card-header px-5 pt-5 border-0">
                    <div class="card-title w-100 d-flex flex-column align-items-center m-0">
                    <span class="mt-4 font-weight-bolder font-size-h4 text-center">
                    ${TitleTicket}
                    </span>
                    <span class="mt-1 font-weight-normal font-size-sm text-center text-uppercase">
                    ${HeaderTicket}
                    </span>
                    <span class="mt-1 text-muted font-weight-bolder font-size-sm text-center">
                    ${comprobante_fecha}
                    </span>
                    <span class="mt-1 text-muted font-weight-bolder font-size-sm text-center">
                    ${rfc}
                    </span>
                    </div>
                    </div>
                    <div class="card-body scroll-pull px-5 pt-0 pb-5">
                    <div class="d-flex align-items-center flex-column">
                    <div class="separator separator-solid separator-border-3 w-100 my-3"></div>
                    <table class="table table-sm table-borderless text-dark font-size-sm">
                    <thead>
                    <tr>
                    <th scope="col" class="py-1 text-center">Cant</th>
                    <th scope="col" class="py-1 text-left">Producto</th>
                    <th></th>
                    <th scope="col" class="py-1 text-right">Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    `;
                    for (var i = 0; i < comprobante_productos.length; i++) {
                        comprobante_plantilla += `
                        <tr>
                        <th scope="row" class="align-middle text-center font-weight-normal">${comprobante_productos[i].CANTIDAD_EN_CARRITO}</th>
                        <td class="text-left">${comprobante_productos[i].NOMBRE}</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td class="align-middle text-right">${comprobante_productos[i].PRECIO}</td>
                        </tr>
                        `;
                    }
                    // Valida tipo de Venta, Tarjeta o Efectivo
                    if (comprobante.TIPO_DE_PAGO === "tarjeta") {
                        comprobante_plantilla += `
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td>Total</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.TOTAL}</td>
                        </tr>
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td class="text-right">${comprobante.TIPO_TARJETA}</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.TOTAL}</td>
                        </tr>    
                        `;
                    } else if (comprobante.TIPO_DE_PAGO === "efectivo") {
                        comprobante_plantilla += `
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td>Total</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.TOTAL}</td>
                        </tr>
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td class="text-right">efectivo</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.PAGA_CON}</td>
                        </tr>
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td class="text-right">cambio</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.CAMBIO}</td>
                        </tr>
                        `;
                    } else if (comprobante.TIPO_DE_PAGO === "transferencia") {
                        comprobante_plantilla += `
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td>Total</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.TOTAL}</td>
                        </tr>
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td class="text-right">transferencia</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.TOTAL}</td>
                        </tr>    
                        `;
                    } else if (comprobante.TIPO_DE_PAGO === "clip") { //Ana
                        comprobante_plantilla += `
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td>Total</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.TOTAL}</td>
                        </tr>
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.TOTAL}</td>
                        </tr>    
                        `;
                    } else if (comprobante.TIPO_DE_PAGO === "dividido") {
                        comprobante_plantilla += `
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td>Total</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.TOTAL}</td>
                        </tr>
                        <tr class="text-right text-uppercase">
                        <td></td>
                        <td class="text-right">dividido</td>
                        <th class="align-middle font-weight-normal">$</th>
                        <td>${comprobante.TOTAL}</td>
                        </tr>    
                        `;
                    }

                    comprobante_plantilla += `
                    </tbody>
                    </table>
                    <div class="separator separator-solid separator-border-3 w-100 mb-1"></div>
                    <div class="font-weight-mormal mb-2">
                    Productos ${comprobante_productos.length}
                    </div>
                    <div class="font-weight-mormal mb-1">
                    ${FooterTicket}
                    <br>
                    <span class="mt-1 font-weight-normal text-muted font-size-sm text-uppercase">
                    ${rfcemail}
                    </span>
                    </div>
                    </div>
                    </div>
                    </div>
                    `;
                    this.ticket = comprobante_plantilla;
                    // var mywindow = window.open('', 'PRINT');
                    // mywindow.document.write('<html><head><title>' + document.title + '</title>');
                    // mywindow.document.write('<link href="assets/css/style.bundle.css" rel="stylesheet" type="text/css" />');
                    // mywindow.document.write('</head><body>');
                    // mywindow.document.write(comprobante_plantilla);
                    // mywindow.document.write('</body></html>');
                });
        },
        cambio_efectivo: function (index) {
            if (parseFloat(this.efectivo[index]) >= this.pago[index]) {
                if (this.pago[index] === "") { this.cambio_d[index] = 0; } else {
                    this.cambio_d[index] = parseFloat(this.efectivo[index]) - parseFloat(this.pago[index]);

                }
            } else {
                this.cambio_d[index] = 0;

            }
            app.$set(this.cambio_d, index, this.cambio_d[index]);
        },
        guardar_pago: function () {
            this.dividido_pago = [];
            if (this.total_carrito > this.suma_pago) { return toastr.error("No se cubre el total de la venta") };
            if (this.total_carrito < this.suma_pago) { return toastr.error("El pago excede la venta") };
            let pago_dividido = {};
            for (i = 0; i <= this.dividido; i++) {
                if (this.select[i] === "Efectivo") {
                    if (this.pago[i] === "") { return toastr.error(`Llena el campo "Paga con"`) };
                    if (this.efectivo[i] === undefined) { return toastr.error(`Llena el campo "Paga con"`) };
                    if (!(parseFloat(this.efectivo[i]) >= parseFloat(this.pago[i]))) { let a = i + 1; return toastr.error(`Revisa el pago #` + a) };
                    pago_dividido.TIPO_DE_PAGO = "Efectivo";
                    pago_dividido.PAGO = this.pago[i];
                    pago_dividido.PAGO_CON = this.efectivo[i];
                    pago_dividido.CAMBIO = this.cambio_d[i];

                    this.dividido_pago.push(pago_dividido);
                }
                if (this.select[i] === "Tarjeta (débito/crédito)") {
                    if (this.pago_tarjeta[i] === undefined) { return toastr.error(`Selecciona un tipo de tarjeta`) };
                    if (this.baucher[i] === undefined) { return toastr.error(`Llena ell campo de "Folio de baucher"`) };
                    pago_dividido.TIPO_DE_PAGO = "Tarjeta";
                    pago_dividido.PAGO = this.pago[i];
                    pago_dividido.TARJETA = this.pago_tarjeta[i];
                    pago_dividido.FOLIO_BAUCHER = this.baucher[i];
                    this.dividido_pago.push(pago_dividido);

                }
                if (this.select[i] === "Transferencia") {
                    pago_dividido.TIPO_DE_PAGO = "Transferencia";
                    pago_dividido.PAGO = this.pago[i];
                    pago_dividido.BANCO = this.banco_d[i];
                    pago_dividido.CUENTA = this.cuenta_d[i];
                    pago_dividido.REFERENCIA = this.referencia_d[i];
                    pago_dividido.FECHA = this.fecha_d[i];
                    pago_dividido.HORA = this.hora_d[i];
                    this.dividido_pago.push(pago_dividido);
                }
                if (this.select[i] === "Clip") { //Ana
                    if (this.baucher[i] === undefined) { return toastr.error(`Llena ell campo de "Folio de baucher"`) };
                    pago_dividido.TIPO_DE_PAGO = "Clip";
                    pago_dividido.PAGO = this.pago[i];
                    pago_dividido.FOLIO_BAUCHER = this.baucher[i];
                    this.dividido_pago.push(pago_dividido);
                }

                pago_dividido = {};
            }
            this.guardar_venta("dividido");


        },
        guardar_venta: function (tipo_de_pago) {
            this.limpiar_factura_campos();
            console.log("venta guardada");
            let post_data = {
                ID_UBICACION: parseInt(this.ubicacion, 10),
                CLIENTE_MAYOREO: this.cliente_elegido,
                TIPO_DE_PAGO: tipo_de_pago,
                PAGO_DIVIDIDO: this.dividido_pago,
                TOTAL: this.total_carrito,
                PRODUCTOS: this.carrito,
                PAGA_CON: this.paga_con ? this.paga_con.replace(/,/g, '') : this.paga_con,
                CAMBIO: this.cambio,
                TIPO_TARJETA: this.op_tarjeta.selected,
                FOLIO_BAUCHER: this.folio_baucher,
                BANCO: this.banco,
                CUENTA: this.cuenta,
                REFERENCIA: this.referencia,
                FECHA: null,
                HORA: $("input[name='hora']").val(),
                TOTAL_COMISION: this.comision.TOTAL
            }
            switch (tipo_de_pago) {
                case "dividido":
                    post_data.TIPO_TARJETA = null;
                    post_data.FOLIO_BAUCHER = null;
                    post_data.BANCO = null;
                    post_data.CUENTA = null;
                    post_data.REFERENCIA = null;
                    post_data.HORA = null;
                    post_data.PAGA_CON = null;
                    post_data.CAMBIO = null;
                    break;
                case "efectivo":
                    if (!this.paga_con) { return toastr.error(`Llena el campo "Paga con"`) };
                    if (this.paga_con < this.total_carrito) { return toastr.error("No se cubre el total de venta") };
                    post_data.TIPO_TARJETA = null;
                    post_data.FOLIO_BAUCHER = null;
                    post_data.BANCO = null;
                    post_data.CUENTA = null;
                    post_data.REFERENCIA = null;
                    post_data.HORA = null;
                    post_data.PAGO_DIVIDIDO = null;
                    break;
                case "tarjeta":
                    if (!this.op_tarjeta.selected) { return toastr.error("Elije un tipo de tarjeta") };
                    if (!this.folio_baucher) { return toastr.error("Escribe el folio del baucher") };
                    post_data.PAGA_CON = null;
                    post_data.CAMBIO = null;
                    post_data.BANCO = null;
                    post_data.CUENTA = null;
                    post_data.REFERENCIA = null;
                    post_data.HORA = null;
                    post_data.PAGO_DIVIDIDO = null;
                    break;
                case "transferencia":
                    let fecha_transferencia = $("input[name='fecha']").val().split("/");
                    let fecha_trnsferencia_concat = `${fecha_transferencia[2]}-${fecha_transferencia[1]}-${fecha_transferencia[0]}`;
                    post_data.FECHA = fecha_trnsferencia_concat;
                    post_data.TIPO_TARJETA = null;
                    post_data.FOLIO_BAUCHER = null;
                    post_data.PAGA_CON = null;
                    post_data.CAMBIO = null;
                    post_data.PAGO_DIVIDIDO = null;
                    break;
                case "clip": //Ana 
                    if (!this.folio_baucher) { return toastr.error("Escribe el folio del baucher") };
                    post_data.PAGA_CON = null;
                    post_data.CAMBIO = null;
                    post_data.BANCO = null;
                    post_data.CUENTA = null;
                    post_data.REFERENCIA = null;
                    post_data.HORA = null;
                    post_data.PAGO_DIVIDIDO = null;
                    break;
                case "servicio de entrega":
                    post_data.PAGA_CON = null;
                    post_data.CAMBIO = null;
                    post_data.TIPO_TARJETA = null;
                    post_data.FOLIO_BAUCHER = null;
                    post_data.BANCO = null;
                    post_data.CUENTA = null;
                    post_data.REFERENCIA = null;
                    post_data.HORA = null;
                    post_data.FECHA = null;
                    post_data.NUMERO_ORDEN = this.numero_orden_externo;
                    post_data.TIPO_SERVICIO_ENTREGA = this.servicio_entrega;
                    if (!this.servicio_entrega) { return toastr.error("Elije un servicio de entrega") };
                    break;
            }
            axios
                .post(
                    GLOBAL_APISERVER + '/private/pos/venta/',
                    post_data
                )
                .then(response => {
                    console.log(response);
                    if (response.data.response == "success") {
                        $("#modal-pago-efectivo").modal("hide");
                        $("#modal-pago-tarjeta").modal("hide");
                        $("#modal-pago-transferencia").modal("hide");
                        $("#modal-pago-dividido").modal("hide");
                        $("#modal-pago-clip").modal("hide"); //Ana
                        $("#modal-pago-servicio-entrega").modal("hide");
                        let th = this;
                        this.agregar_venta_remisiones(this.carrito);
                        this.carrito = [];
                        this.limpiar_campos_modals_venta();
                        if (this.index_canasta_borrar >= 0) {
                            this.eliminar_canasta();

                        }
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Se ha guardado la venta",
                            icon: "success",
                            showCancelButton: false,
                            confirmButtonText: "Ver Comprobante"
                        }).then(function (result) {
                            if (result.value) {
                                $("#modal-comprobante").modal("show");
                                th.imprime_comprobante(parseInt(response.data.id));
                            } else {
                                $("#modal-requiere-factura").modal("show");
                            }
                        }).then(() => {
                            this.id_venta = response.data.id;
                            this.dividido_pago = [];
                            this.pago = [];
                            this.efectivo = [];
                            this.cambio_d = [];
                            this.baucher = [];
                            this.banco_d = [];
                            this.cuenta_d = [];
                            this.referencia_d = [];
                            this.fecha_d = [];
                            this.hora_d = [];
                            this.select[0] = "Efectivo";
                            this.select[1] = "Efectivo";
                            this.pago_tarjeta = [];
                            this.suma_pago = 0;
                            this.dividido = 2;
                            this.pago_con_clip = []; //Ana
                        });

                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function (error) {
                    console.error(error);
                });
        },
        borrar_todo: function () {
            this.carrito = [];
            if (this.canastas.length > 0) {
                this.canasta_seleccionada = "";
                this.boton_borrar_todo = "Borrar Todo";
                this.canasta.nombre = "";
                this.canasta.carrito = [];
            }
        },
        eliminar_producto: function (id_producto) {
            var index = this.carrito.findIndex(p => {
                return p.ID_PRODUCTO === id_producto
            });
            this.carrito.splice(index, 1);
            this.actualizar_canasta_tiempo_real();
        },
        decrementar_cantidad: function (id_producto) {

            var index = this.carrito.findIndex(p => {
                return p.ID_PRODUCTO === id_producto
            });
            if (this.carrito[index].CANTIDAD_EN_CARRITO > 1) {
                this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
                this.actualizar_canasta_tiempo_real();
            }
        },
        aumentar_cantidad: function (id_producto) {
            let th = this;
            var index = this.carrito.findIndex(p => {
                return p.ID_PRODUCTO === id_producto
            });
            this.carrito[index].CANTIDAD_EN_CARRITO += 1;
            if (this.carrito[index].CONTABLE == "T") {
                if (this.carrito[index].CANTIDAD_EN_CARRITO > this.carrito[index].CANTIDAD) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No cuenta con suficientes existencias, te sugerimos revisar sus existencias en el inventario',
                        html: 'El produto agotado es: <b>' + this.carrito[index].NOMBRE + '</b>',
                    });
                    this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
                } else {
                    this.actualizar_canasta_tiempo_real();
                    toastr.success("Producto agregado");
                }
            } else { toastr.success("Producto agregado"); }
        },
        actualizar_canasta_tiempo_real: async function () {
            let canastas = await this.obtener_canastas_listado();
            console.log(canastas);
            if (canastas) {
                for (var i = 0; i < canastas.length; i++) {
                    if (canastas[i].nombre === this.canasta_seleccionada) {
                        this.usuario_canasta = canastas[i].ID_USUARIO;
                        canastas[i].carrito = this.carrito;
                        this.canastas = canastas.filter(canasta => { return canasta.ID_USUARIO == this.usuario_canasta; });
                        await this.guardar_canastas();
                        this.canastas = await this.obtener_canastas_listado();
                        return;
                    }
                }

            }
        },
        busca_productos_2: function () {
            console.log("ok busqueda " + this.op_categoria.selected);
        },
        guardar_producto: function () {
            let post_data = {
                CATEGORIA: this.op_categoria_np.selected,
                SKU: this.sku_np,
                NOMBRE: this.nombre_np,
                PRECIO_SUGERIDO: this.precio_np,
                CANTIDAD: this.cantidad_np,
                ID_UBICACION: 1
            }
            axios
                .post(
                    GLOBAL_APISERVER + '/private/inventario/producto/',
                    post_data
                )
                .then(response => {
                    if (response.data.response == "success") {
                        $("#modal-nuevo-producto").modal("hide");
                        Swal.fire("¡Excelente!", "Producto Guardado", "success");
                        this.agregar_a_carrito(response.data.id);
                        this.busca_productos();
                        this.limpiar_campos_modal_producto();
                    } else if (response.data.response === "warning") {
                        $("#modal-nuevo-producto").modal("hide");
                        Swal.fire("¡Atención!", response.data.message, "warning");
                        this.agregar_a_carrito(response.data.id);
                        this.busca_productos();
                        this.limpiar_campos_modal_producto();
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function (error) {
                    console.error(error);
                });
        },
        limpiar_campos_modal_producto: async function () {
            this.op_categoria_np = { selected: 'Cafetería' };
            this.sku_np = "";
            this.nombre_np = "";
            this.precio_np = "";
            this.cantidad_np = 1;
            this.btn_producto = true;
        },
        nueva_canasta: async function () {
            console.log(this.canastas.length);
            this.nombre_canasta = "Canasta " + (this.canastas.length + 1);
            if (this.nombre_canasta !== "") {
                let canastas = await this.obtener_canastas_listado();
                /*for (var i = 0; i < canastas.length; i++) {
                    if (canastas[i].nombre === this.nombre_canasta) {
                        return toastr.error("Ya hay una canasta con ese nombre");
                    }
                }*/
                let i = 1;
                while (canastas.some(c => c.nombre === this.nombre_canasta)) {
                    this.nombre_canasta = "Canasta " + i;
                    i++;
                }
                let index_canasta_creada = 0;
                this.canasta.nombre = this.nombre_canasta;
                this.canasta.carrito = this.carrito;
                //Filtrar las canastas por el usuario actual
                canastas = canastas.filter(canasta => { return canasta.ID_USUARIO == id_usuario; });
                if (canastas) {
                    this.usuario_canasta = id_usuario;
                    canastas.push(this.canasta);
                    this.canastas = canastas;
                } else {
                    this.canastas.push(this.canasta);
                }
                await this.guardar_canastas();
                Swal.fire("¡Excelente!", "Se ha guardado la canasta", "success");
                this.canastas = await this.obtener_canastas_listado();
                //  Filtrar las canastas obtenidas nuevas para mostrar la correcta
                index_canasta_creada = this.canastas.findIndex(canasta => { return canasta.nombre == this.canasta.nombre; });
                this.mostrar_canasta(index_canasta_creada);
                this.nombre_canasta = "";
                $("#modal-nueva-canasta").modal("hide");
                /*  Swal.fire("¡Excelente!", "Canasta Guardada", "success"); */
            } else {
                if (this.canasta_seleccionada !== "") {
                    this.borrar_todo();
                }
                //this.nombre_canasta = 'Canasta ' + ((await this.obtener_canastas()).length + 1);
                $("#modal-nueva-canasta").modal("show");
            }
        }, actualizar_nombre: async function () {
            if (this.nombre_canasta !== "") {
                let canastas = await this.obtener_canastas_listado();
                for (var i = 0; i < canastas.length; i++) {
                    if (canastas[i].nombre === this.nombre_canasta) {
                        return toastr.error("Ya hay una canasta con ese nombre");
                    }
                }
                let index = canastas.findIndex(canasta => canasta.nombre == this.canasta_seleccionada);
                this.canastas[index].nombre = this.nombre_canasta;
                this.canastas[index].carrito = this.carrito;
                //console.log(this.carrito);
                console.log(this.canastas[index].carrito);
                this.usuario_canasta = this.canastas[index].ID_USUARIO;
                this.canastas = this.canastas.filter(canasta => { return canasta.ID_USUARIO == this.usuario_canasta; });
                console.log(this.canastas);
                await this.guardar_canastas();
                this.canastas = await this.obtener_canastas_listado();
                this.mostrar_canasta(index);
                $("#modal-nueva-canasta").modal("hide");
                Swal.fire("¡Excelente!", "Canasta actualizada", "success");
            } else {
                if (this.canasta_seleccionada !== "") {
                    this.borrar_todo();
                }
            }
        },
        cambiar_nombre: function () {
            this.nombre_canasta = this.canasta_seleccionada;
            $("#modal-nueva-canasta").modal("show");
        },
        buscar_canastas: async function () {
            if (await this.obtener_canastas_listado()) {
                this.canastas = await this.obtener_canastas_listado();
            }
        },
        mostrar_canasta: async function (index) {
            let canastas = await this.obtener_canastas_listado();
            if (canastas) {
                this.carrito = canastas[index].carrito;
                this.canasta_seleccionada = canastas[index].nombre;
                this.index_canasta_borrar = index;
                this.boton_borrar_todo = "Nueva venta";
            }
        },
        eliminar_canasta: async function () {
            let index = this.index_canasta_borrar;
            if (index >= 0) {
                let canastas = await this.obtener_canastas_listado();
                if (canastas) {
                    this.borrar_todo();
                    this.usuario_canasta = canastas[index].ID_USUARIO;
                    canastas.splice(index, 1);
                    //Filtrar las canastas del usuario para actualizar solo esas
                    this.canastas = canastas.filter(canasta => { return canasta.ID_USUARIO == this.usuario_canasta; });
                    await this.guardar_canastas();
                    Swal.fire("¡Excelente!", "Se ha eliminado la canasta", "success");
                    this.index_canasta_borrar = -1;
                    this.canasta_seleccionada = "";
                    this.nombre_canasta = "";
                    this.canastas = await this.obtener_canastas_listado();
                }
            }
        },
        cerrar_modal_nc: function () {
            this.nombre_canasta = "";
        },
        obtener_accesos_directos: function () {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/shortcuts/')
                .then(response => {
                    this.accesos_directos = response.data.data;
                })
                .catch(error => {
                    console.error(error);
                });
        },
        obtener_categorias: function () {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/categorias/')
                .then(response => {
                    this.categorias = response.data.data;
                }).catch(error => {
                    console.error(error);
                });
        },
        busca_productos_acceso_directo: function (id_acceso_direto, nombre_ad) {
            axios
                .get(GLOBAL_APISERVER + '/private/inventario/shortcuts/productos/?id_ad=' + id_acceso_direto + '&ubi=' + this.ubicacion)
                .then(response => {
                    if (response.data.data) {
                        this.productos_ad = response.data.data;
                        this.acceso_directo_seleccionado = nombre_ad;
                    } else {
                        toastr.warning("No se encontraron productos con ese acceso directo");
                    }
                })
                .catch(error => {
                    console.error(error);
                });
        },
        mostrar_accesos_directos: function () {
            this.productos_ad = [];
        },
        limpiar_campos_modals_venta: function () {
            //pago efectivo
            this.paga_con = "";
            // pago por tarjeta
            this.op_tarjeta.selected = "";
            this.folio_baucher = "";
            //pago por transferencia
            this.banco = "";
            this.cuenta = "";
            this.referencia = "";
            $("input[name='fecha']").val("");
            $("input[name='hora']").val("");
            //pago con clip //Ana
            this.folio_baucher = "";
        },
        limpiar_factura_campos: function () {
            this.rfc_factura = "";
            this.nombre_factura = "";
            this.tipo_factura = "";
            this.email_factura = "";
        },
        validar_SKU: async function () {
            let th = this;
            axios
                .get(
                    GLOBAL_APISERVER + '/private/inventario/sku/producto/?sku=' + this.sku_np
                )
                .then(response => {
                    let producto = response.data.data;
                    this.nombre_np = producto.NOMBRE;
                    this.precio_np = producto.PRECIO;
                    this.cantidad_np = producto.CANTIDAD;
                    this.op_categoria_np.selected = producto.CATEGORIA;
                    this.producto_np = producto.ID_PRODUCTO;
                    if (this.nombre_np != "") {
                        this.btn_producto = false;
                    }
                })
                .catch(function (error) {
                    console.error(error);
                });
        },
        cerrar_modal_np: function () {
            $("#modal-nuevo-producto").modal("hide");
        },
        lock_campos_factura: function (msg) {
            $("#rfc_factura").prop("disabled", msg);
            $("#nombre_factura").prop("disabled", msg);
            $("#tipo_factura").prop("disabled", msg);
            $("#email_factura").prop("disabled", msg);
            $("#btn_factura").prop("disabled", msg);
        },
        limpiar_campos_factura: function (msg) {
            $("#rfc_factura").val("");
            $("#nombre_factura").val("");
            $("#tipo_factura").val("");
            $("#email_factura").val("");
            $("#btn_factura").val("");

        },
        obtener_pago: function () {

            this.suma_pago = 0;
            for (i = 0; i < this.dividido; i++) {

                if (this.pago[i] != undefined && this.pago[i] != "") {
                    this.suma_pago = this.suma_pago + parseFloat(this.pago[i]);
                }


            }
        },
        facturar: function () {
            let email_factura = new RegExp(/^[-\w.%+]{1,64}@(?:[A-Z0-9-]{1,63}.){1,125}[A-Z]{2,63}$/i);
            let res = email_factura.test(this.email_factura.trim());
            if (!res) { return toastr.error(`Email invalido`) }; //Validación email

            let rfc_factura = new RegExp(/^([A-Z,Ñ,&]{3,4}([0-9]{2})(0[1-9]|1[0-2])(0[1-9]|1[0-9]|2[0-9]|3[0-1])[A-Z|\d]{3})$/);
            let res2 = rfc_factura.test(this.rfc_factura.trim());
            if (!res2) { return toastr.error(`RFC invalido`) };

            if (!this.nombre_factura) { return toastr.error(`Llena el campo "Nombre de Factura"`) }; //validación Nombre

            if (!this.tipo_factura) { return toastr.error(`Llena el campo "Tipo de Factura"`) }; //Validación Tipo Factura


            let factura_data = {
                ID_UBICACION: parseInt(this.ubicacion, 10),
                ID_VENTA: this.id_venta,
                RFC: this.rfc_factura,
                NOMBRE: this.nombre_factura,
                TIPO_FACTURA: this.tipo_factura,
                EMAIL: this.email_factura,
            }
            axios
                .post(
                    GLOBAL_APISERVER + '/private/pos/factura/',
                    factura_data
                )
                .then(response => {
                    if (response.data.response == "success") {
                        $("#modal-requiere-factura").modal("hide");
                        this.limpiar_campos_factura();

                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Se ha guardado la factura",
                            icon: "success",
                        });

                        this.id_venta = "";
                        this.rfc_factura = "";
                        this.nombre_factura = "";
                        this.tipo_factura = "";
                        this.email_factura = "";
                    }
                    else {
                        toastr.error(response.data.message);
                    }
                })
                .catch(function (error) {
                    console.error(error);
                });
        },
        show_aplicar_descuento: function (producto) {
            this.index_producto = this.carrito.findIndex(carrito => carrito.ID_PRODUCTO == producto);
            this.nombre_np = this.carrito[this.index_producto].NOMBRE;
            this.precio_np = this.carrito[this.index_producto].PRECIO;
            this.nombre_canasta = this.canasta_seleccionada;
            $("#modal-aplicar-descuento").modal("show");

        },
        generar_descuento: function () {
            if (this.tipo_descuento.selected == "Cantidad") {
                if (parseFloat(this.precio_np) - parseFloat(this.descuento_aplicar) < 0) {
                    Swal.fire("¡Atención!", "El descuento es mayor al precio del producto", "warning");
                    this.descuento_aplicar = "";
                } else {
                    if (parseFloat(this.precio_np - this.descuento_aplicar) >= 0) {
                        this.descuento_aplicado = parseFloat(this.precio_np - this.descuento_aplicar).toFixed(2);
                    } else {
                        this.descuento_aplicado = 0;
                    }
                }
            } else {
                if (parseFloat(this.descuento_aplicar) > 100) {
                    Swal.fire("¡Atención!", "El descuento es mayor al precio del producto", "warning");
                    this.descuento_aplicar = "";
                } else {
                    let porcentaje = (this.descuento_aplicar / 100) * this.precio_np;
                    if (parseFloat(this.precio_np - porcentaje) >= 0) {
                        this.descuento_aplicado = parseFloat(this.precio_np - porcentaje).toFixed(2);
                    } else {
                        this.descuento_aplicado = 0;
                    }
                }
            }
        },
        aplicar_descuento: function () {
            this.carrito[this.index_producto].DESCUENTO = this.tipo_descuento.selected == "Cantidad"
                ? '$' + parseFloat(this.descuento_aplicar).toFixed(2) : this.descuento_aplicar + '%';
            this.carrito[this.index_producto].PRECIO_DESCUENTO = this.descuento_aplicado;
            this.actualizar_canasta_tiempo_real();
            // console.log(this.carrito[this.index_producto]);
        },
        cerrar_modal_descuento: async function () {
            this.tipo_descuento.selected = "";
            this.descuento_aplicado = "";
            this.descuento_aplicar = "";
            $("#modal-aplicar-descuento").modal("hide");
        },
        obtener_comision: function () {
            axios
                .get(GLOBAL_APISERVER + '/private/pos/comision/')
                .then(response => {
                    console.log(response);
                    this.comision.PORCENTAJE = JSON.parse(response.data.data.VALUE);
                    this.comision.TOTAL = (this.comision.PORCENTAJE.comision * 0.01) * (this.total_carrito);
                })
                .catch(error => {
                    console.error(error);
                });
        },
        agregar_a_carrito_huaraches: async function (id_producto) {
            let response = await axios.get(GLOBAL_APISERVER + '/private/pos/producto/?ubi=' + this.ubicacion + '&id=' + id_producto)
            let precios_asociados = await axios.get(GLOBAL_APISERVER + '/private/inventario/huaraches-precios-canales/' + id_producto + '/')
            let precios_asociados_obj = {};
            precios_asociados.data.data.forEach(precio => {
                precios_asociados_obj[precio.ID] = precio.NOMBRE_CANAL_VENTA + ' ' + precio.PRECIO
            })
            precios_asociados_obj['None'] = 'Precio por defecto'

            let canal_venta = null

            var index = this.carrito.findIndex(c => { return c.ID_PRODUCTO === response.data.data.ID_PRODUCTO });
            var cantidad_elegido = response.data.data.CANTIDAD;
            if (precios_asociados.data.data.length > 0 && index === -1 && cantidad_elegido > 0) {
                let precio_seleccionado = await Swal.fire({
                    title: 'Selecciona el precio',
                    input: 'select',
                    inputOptions: precios_asociados_obj,
                    inputPlaceholder: 'Selecciona un precio',
                    showCancelButton: true,
                    confirmButtonText: 'Aceptar',
                    cancelButtonText: 'Cancelar',
                    inputValidator: (value) => {
                        return new Promise((resolve) => {
                            if (value === '') {
                                resolve('Selecciona un precio')
                            } else {
                                resolve()
                            }
                        })
                    }
                })

                if (precio_seleccionado.isDismissed)
                    return

                if (precio_seleccionado.value != 'None')
                    canal_venta = parseInt(precio_seleccionado.value)
            }

            if (response.data.errors == "No hay datos para esta combinación de parámetros") {
                let carrito = {};
                carrito.CANTIDAD_EN_CARRITO = 1;
                carrito.NOMBRE = this.nombre_np;
                carrito.PRECIO = this.precio_np;
                carrito.IMAGEN = null;
                carrito.PRECIO_DESCUENTO = "";
                carrito.DESCUENTO = "";
                this.carrito.push(carrito);
            } else if (cantidad_elegido > 0) {
                var index = this.carrito.findIndex(c => { return c.ID_PRODUCTO === response.data.data.ID_PRODUCTO });
                if (index != -1) {
                    this.carrito[index].CANTIDAD_EN_CARRITO += 1;
                    if (response.data.data.CONTABLE == "T") {
                        if (this.carrito[index].CANTIDAD_EN_CARRITO > this.carrito[index].CANTIDAD) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'No cuenta con suficientes existencias, te sugerimos revisar sus existencias en el inventario',
                                html: 'El produto agotado es: <b>' + this.carrito[index].NOMBRE + '</b>',
                            });
                            this.carrito[index].CANTIDAD_EN_CARRITO -= 1;
                        } else { toastr.success("Producto agregado"); }
                    } else { toastr.success("Producto agregado"); }
                    this.limpiar_campos_modal_producto();
                    return;
                }

                response.data.data.CANTIDAD_EN_CARRITO = 1;
                response.data.data.PRECIO_DESCUENTO = "";
                response.data.data.DESCUENTO = "";
                if (canal_venta != null) {
                    precios_asociados.data.data.forEach(precio => {
                        if (precio.ID == canal_venta) {
                            response.data.data.PRECIO = precio.PRECIO
                            response.data.data.ID_CANAL_VENTA = precio.ID
                            response.data.data.NOMBRE_CANAL_VENTA = precio.NOMBRE_CANAL_VENTA
                        }
                    })
                }
                this.carrito.push(response.data.data);
                this.existencias = response.data.data.CANTIDAD;
                toastr.success("Producto agregado");
                this.actualizar_canasta_tiempo_real();
            }
            else {
                Swal.fire({
                    icon: 'error',
                    title: 'Este producto está agotado.'
                });
            }
        },
        obtener_clientes: async function () {
            try {
                let response = await axios.get(GLOBAL_APISERVER + '/private/huaraches/clientes/');
                let { data: clientes = [] } = response.data;
                this.clientes = clientes;
            } catch (error) {
                console.log(error);
            }
        },
        eventos: async function () {
            $('#clientes').change((e) => {
                this.cliente_elegido = e.target.value;
                console.log(e.target.value);
            });
        },
        validar_compra: function (_id) {
            console.log(_id);
            if (this.id_instancia == 45) {
                this.agregar_a_carrito_huaraches(_id);
            } else {
                this.agregar_a_carrito(_id);
            }
        },
        agregar_venta_remisiones: async function (carrito) {
            axios
                .post(GLOBAL_APISERVER + '/private/pos/venta/remision/', carrito)
                .then(response => {
                    console.log(response);
                })
        },
        convertir_a_captura: async  function () {
            let nombre_archivo = this.id_venta + ".jpg"
            html2canvas($('#ticket')[0]).then(canvas => {
                var img = canvas.toDataURL()
                var link = document.createElement('a');
                    link.href = img;
                    link.download = nombre_archivo;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
            });
        },

    }
});