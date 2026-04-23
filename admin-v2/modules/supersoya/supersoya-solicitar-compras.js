axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        proveedores: [],
        select_proveedor: null,
        flag_busqueda: false,
        productos: [],
        nombres_tiendas: [],
        ides: [],
        tiendas: [],
        
        tiendas_lista: [],
        tiendas_seleccionadas: [],
        total_compras: {},
        sum_compras: {},
        info_existencia: { SEMANA1: {FECHA_INICIAL:''}, SEMANA2: {FECHA_INICIAL:''}, SEMANA3: {FECHA_INICIAL:''}, SEMANA4: {FECHA_INICIAL:''} },
        orden_compra: {},
        sum_total_compras: {},
        proveedor_selected: {},
        comentario: '',
        id_producto: null,
        id_tienda: null,
        folioUpdate: '',
        vistas: [],
        considerar: false,
        borrador: false,
        headerExistenciaProducto: [],
        fechaLimiteOrden: "",
        retomarOrden: "",
        excelBlob: "",
        base64Data: "",
        emailProveedor: '',
        editarOrden: false,
        folioEditar: "",
        editar_borrador: ''
    },
    computed: {
        total_orden_compra() {
            var result = 0.0;
            let orden_compra = this.orden_compra;
            for (const productos in orden_compra) {
                let producto = orden_compra[productos];
                for (const key in producto) {
                    if(key != 'NOMBRE_TIENDA') {
                        result += producto[key].SUBTOTAL;
                    }
                }
            }
            return result;
        },
    },
    mounted: async function() {
        KTApp.block('#card_body', {
            overlayColor: '#000000',
            state: 'primary',
            message: 'Cargando...'
        });
        let th = this;
        await this.getTiendas();
        await this.obtener_proveedores();
        this.$nextTick(() => {
            $('#select_proveedores').select2({
                placeholder: 'Elige un proveedor',
                allowClear: true
            });
            $('#select_proveedores').on("change", function (e) { 
                th.select_proveedor = $(this).val();
                th.proveedor_selected = th.proveedores.find((e) => e.ID_PROVEEDOR === $(this).val());
                if(!$(this).val()) {
                    th.productos = [];
                    th.tiendas = [];
                    th.flag_busqueda = false;
                }
            });
            KTApp.unblock('#card_body');
        });


        // let isSyncingLeftScroll = false;
        // let isSyncingRightScroll = false;
        // let leftDiv = document.getElementById('first_table');
        // let rightDiv = document.getElementById('second_table');

        // leftDiv.onscroll = function() {
        //     if (!isSyncingLeftScroll) {
        //         isSyncingRightScroll = true;
        //         rightDiv.scrollTop = this.scrollTop;
        //     }
        //     isSyncingLeftScroll = false;
        // }

        // rightDiv.onscroll = function() {
        //     if (!isSyncingRightScroll) {
        //         isSyncingLeftScroll = true;
        //         leftDiv.scrollTop = this.scrollTop;
        //     }
        //     isSyncingRightScroll = false;
        // }

        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": false,
            "positionClass": "toast-bottom-left",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
        await this.revisarCancelarOrden();
        this.cambiarNombreTitulo();
        this.cambiarFolio();
    },
    methods: {
        distribuidores() {
            return this.select_proveedor == 1 || this.select_proveedor == 2;
        },
        getTiendas: async function() {
            await axios.get(`${GLOBAL_APISERVER}/private/supersoya/get_tiendas_nombres_alf/`)
            .then(response => {
                this.tiendas_lista = response.data.data;

            })
            .catch(error => {
                console.log(error);
            });
        },

        mostrarModalTiendas() {
            $("#select_tiendas").modal("show");
        },

        selectAllTiendas() {
            this.tiendas_seleccionadas = this.tiendas_lista.map(tienda => {
                return tienda.TCLAVE;
            })
        },
        deselectAllTiendas() {
            this.tiendas_seleccionadas = [];
        },

        obtener_proveedores: async function() {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/proveedores/`);
                let { data: proveedores = [] } = response.data;
                this.proveedores = proveedores
                $('#kt_select2_1').select2({
                    placeholder: "Select a state"
                });
            } catch (error) {
                console.log(error);
            }
        },
        obtener_productos: async function() {
            this.info_existencia = "";
            try {
                this.flag_busqueda = false;
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                let params = {
                    id_proveedor: this.select_proveedor,
                    tiendas: this.tiendas_seleccionadas
                }
                let provEspecial = "";
                if(this.select_proveedor == 1) provEspecial = "cedis/";
                if(this.select_proveedor == 2) provEspecial = "smn/";
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/productos_by_proveedor/${provEspecial}`, { params });
                console.log(response);
                let { 
                    PRODUCTOS: productos = [], 
                    TIENDAS: tiendas = [], 
                    TOTAL_COMPRAS: total_compras = {},
                    SUM_COMPRAS: sum_compras = {},
                    SUM_TOTAL: sum_total_compras = {},
                    NOMBRES : nombres_tiendas = {},
                    IDES: ides = {}
                } = response.data.data;
                this.nombres_tiendas = nombres_tiendas;
                this.ides = ides;
                this.productos = productos;
                this.tiendas = tiendas;
                this.total_compras = total_compras;
                this.sum_compras = sum_compras;
                this.sum_total_compras = sum_total_compras;
                this.orden_compra = {};
                            
                productos.forEach(producto =>{
                    console.log(producto);
                    tiendas.forEach(tienda=>{
                        //console.log(tienda.ID_TIENDA);
                        if(producto.EXISTENCIAS[tienda.ID_TIENDA].ORDENAR==0){
                            producto.EXISTENCIAS[tienda.ID_TIENDA].ORDENAR=null;
                        }
                    })
                });
                this.$nextTick(async () => {
                    await $('#card_body [data-toggle="tooltip"]').tooltip('dispose');
                    await $('#card_body [data-toggle="tooltip"]').tooltip();
                    KTApp.unblock('#card_body');
                    await this.navigation_table();
                })
                this.flag_busqueda = true;
            } catch (error) {
                console.log(error);
                KTApp.unblock('#card_body');
            }
        },
        obtener_existencia_producto_tienda: async function (index, id_tienda) {
            try {
                KTApp.block('#header-existencia-producto-tienda', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                let id_producto = this.productos[index].EXISTENCIAS[id_tienda].ID_PRODUCTO;
                let params = { id_tienda, id_producto };
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/existencia_by_tienda_producto/`, { params });
                let { data: info_existencia = {} } = response.data;
                if(info_existencia.CANTIDAD_RECIBIDA == null){
                    info_existencia.CANTIDAD_RECIBIDA = 0;
                }
                moment.locale('es');
                //Obtener días transcurridos (ultima venta - ultima entrada mercancia)
                let diasTrans = moment(info_existencia.FECHA_ULTIMA_VENTA).diff(moment(info_existencia.FECHA_ULTIMA_COMPRA), 'days');
                if(diasTrans < 0){diasTrans = (diasTrans * Number(-1)) +1;}else{diasTrans+=1;}
                //Cálculo días en cero
                let diasCero;
                if(info_existencia.EXISTENCIA == 0){
                    diasCero = moment().diff(moment(info_existencia.FECHA_ULTIMA_VENTA), 'days')+1;
                }else{
                    diasCero = 0;
                }
                this.headerExistenciaProducto = [
                    //['Tienda', info_existencia.NOMBRE_TIENDA],
                    ['Clave', info_existencia.ID_PRODUCTO],
                    //['Descripción', info_existencia.NOMBRE_PRODUCTO],
                    ['Existencia', info_existencia.EXISTENCIA],
                    ['Últ. Inv.', moment(info_existencia.FECHA_ULTIMA_COMPRA).format('DD-MMM-YYYY')],
                    ['Cant. Rec.', info_existencia.CANTIDAD_RECIBIDA],
                    ['Últ venta', moment(info_existencia.FECHA_ULTIMA_VENTA).format('DD-MMM-YYYY')],
                    ['Días transc.', diasTrans],
                    ['Días en cero', diasCero],
                    ['Mín.', info_existencia.TIENDA_MINIMO],
                    ['Máx.', info_existencia.TIENDA_MAXIMO],
                    //[`Vta. Sem. ${info_existencia.SEMANA4.FECHA_INICIAL}`, info_existencia.SEMANA4.CANTIDAD],
                    [`Vta. Sem. ${info_existencia.SEMANA3.FECHA_INICIAL}`, info_existencia.SEMANA3.CANTIDAD],
                    [`Vta. Sem. ${info_existencia.SEMANA2.FECHA_INICIAL}`, info_existencia.SEMANA2.CANTIDAD],
                    [`Vta. Sem. ${info_existencia.SEMANA1.FECHA_INICIAL}`, info_existencia.SEMANA1.CANTIDAD],
                    ['Vta. Sem. Prom.', info_existencia.SEMANA_PROMEDIO]
                ]

                this.info_existencia = info_existencia;
                
                KTApp.unblock('#header-existencia-producto-tienda');
            } catch (error) {
                KTApp.unblock('#header-existencia-producto-tienda');
                console.log(error);
            }
        },
        obtener_compra: function (id_tienda) {
            try {
                return this.total_compras[id_tienda].COMPRA;
            } catch (error) {
                return 0;
            }
        },
        obtener_sum_compra: function (id_tienda) {
            try {
                return Number(this.sum_compras[id_tienda].PAGAR_2).toFixed(2);
            } catch (error) {
                return 0;
            }
        },
        validar_read_only: function (status, valor) {
            // let value = false;
            // switch (status) {
            //     case 'bg-primary':
            //         value = true;
            //         break;
            //     case 'bg-danger':
            //         value = true;
            //         break;
            //     case 'bg-warning':
            //         value = true;
            //         break;
            //     default:
            //         break;
            // }
            // switch (valor) {
            //     case '0':
            //         value = true;
            //         //value = false;
            //         break;
            //     default:
            //         break;
            // }
            // return value;
        },
        validar_orden_compra: function name(orden, recomendado, indexp, id_producto, id_tienda, tipo_empaque, existencias, maximo) {
            try {
                //if(recomendado == 0) return;
                if(orden == "") this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = 0;
                //if(recomendado == 0) return;
                orden = parseInt(orden);
                recomendado = parseInt(recomendado);
                id_producto = parseInt(id_producto);
                id_tienda = parseInt(id_tienda);
                tipo_empaque = parseInt(tipo_empaque);
                // console.log(orden);
                // console.log(recomendado);
                // console.log(indexp);
                // console.log(id_producto);
                // console.log(id_tienda);
                if(tipo_empaque > 1) {
                    if(!Number.isInteger(orden/tipo_empaque)) {
                        if (this.orden_compra[id_tienda]) {
                            if(this.orden_compra[id_tienda][id_producto]) this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = this.orden_compra[id_tienda][id_producto].ORDEN;
                            // else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;
                            else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = orden;
                        }
                        // else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;
                        else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = orden;
                        return toastr.warning(`La orden debe ser multiplo de ${tipo_empaque}`);
                    }
                    if(orden/tipo_empaque > 2) {
                        // if (this.orden_compra[id_tienda]) {
                        //     if(this.orden_compra[id_tienda][id_producto]) this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = this.orden_compra[id_tienda][id_producto].ORDEN;
                        //     else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;
                        // }
                        // else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;
                        //return toastr.warning(`La orden no puede ser mayor al doble de ${tipo_empaque}`);
                    }        
                }
                if(tipo_empaque === 1) {
                    maximo = parseInt(maximo);
                    existencias = parseInt(existencias);
                    let porcentaje = 1.3;
                    let rango = Math.round(maximo * porcentaje);
                    //if((orden + existencias ) > rango) {
                        // if (this.orden_compra[id_tienda]) {
                        //     if(this.orden_compra[id_tienda][id_producto]) this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = this.orden_compra[id_tienda][id_producto].ORDEN;
                        //     else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;
                        // }
                        // else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;
                        //return toastr.warning(`Solo puedes levantar una orden un 30% más`);
                    //}
                }
                // if(orden > recomendado) {
                //     if (this.orden_compra[id_tienda]) {
                //         if(this.orden_compra[id_tienda][id_producto]) this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = this.orden_compra[id_tienda][id_producto].ORDEN;
                //         else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;
                //     }
                //     else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;
                //     return toastr.warning('La orden no debe pasar la cantidad recomendada');
                // }
                if(orden < 0) {
                    if (this.orden_compra[id_tienda]) {
                        if(this.orden_compra[id_tienda][id_producto]) this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = this.orden_compra[id_tienda][id_producto].ORDEN ;
                        else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;    
                    }
                    else this.productos[indexp].EXISTENCIAS[id_tienda].ORDENAR = recomendado;
                    return toastr.warning('La orden no puede ser negativa');
                }
                let subtotal = 0;
                subtotal = Number(Number(this.productos[indexp].COSTO_PRODUCTO) * orden);
                Vue.set(this.orden_compra, id_tienda, {
                    ...this.orden_compra[id_tienda],
                    NOMBRE_TIENDA: this.productos[indexp].EXISTENCIAS[id_tienda].NOMBRE_TIENDA,
                    [id_producto]: {
                        NOMBRE_PRODUCTO: this.productos[indexp].NOMBRE_PRODUCTO,
                        COSTO: this.productos[indexp].COSTO_PRODUCTO,
                        SUBTOTAL: subtotal,
                        ORDEN: orden,
                        COMENTARIO: '',
                        FLAG: false
                    }
                });
                if(tipo_empaque > 1) {
                    this.id_tienda = parseInt(id_tienda);
                }
                if(tipo_empaque === 1) {
                    this.comentario="";
                    this.id_tienda = parseInt(id_tienda);
                    this.id_producto = parseInt(id_producto);
                 if(orden+existencias > maximo) {
                    $('#comentario').modal('show');
                 }else{
                    this.orden_compra[this.id_tienda][this.id_producto].COMENTARIO = "";
                    this.orden_compra[this.id_tienda][this.id_producto].FLAG = false;
                    this.id_producto = null;
                 }
                }
               this.calcular_total(indexp, id_producto,id_tienda);
                //toastr.success('Dato capturado');
            } catch (error) {
                console.log(error);
                toastr.warning('No pudo capturarse la orden de este producto');
            }
        },
        calcular_total: function(_index,_id_producto, _id_tienda) {
            let th = this;
            // let tiendas = this.tiendas;
            let tiendas = this.tiendas_seleccionadas;
            let total = 0;
            tiendas.forEach(function(tienda, index) {
                //convetir a int
            //  let producto = parseInt(th.productos[_index].EXISTENCIAS[tienda.ID_TIENDA].ORDENAR);
            let producto = parseInt(th.productos[_index].EXISTENCIAS[tienda].ORDENAR);
             total = total+ producto;

            });
            this.productos[_index].TOTAL_COMPRAR = total;
            total =0;
            let total_compras = 0;
            let total_ordenes = 0;
            let total_ordenes_compras = 0;
            this.productos.forEach(function(producto, index) {
                total = total + Number(producto.TOTAL_COMPRAR);
                total_compras = total_compras + Number(producto.TOTAL_COMPRAR * producto.COSTO_PRODUCTO);
                total_ordenes = total_ordenes + Number(producto.EXISTENCIAS[th.id_tienda].ORDENAR);
                total_ordenes_compras=total_ordenes_compras+Number(producto.EXISTENCIAS[th.id_tienda].ORDENAR*producto.COSTO_PRODUCTO);
               ;
                
            });
            this.obtener_compra(_id_tienda);
            if(this.sum_compras[_id_tienda] != null){
                this.sum_compras[_id_tienda].PAGAR= total_ordenes_compras;
            }else{
                this.sum_compras[_id_tienda]= {PAGAR: total_ordenes_compras, PAGAR_2: total_ordenes_compras};
            }
            if(this.total_compras[_id_tienda] != null){
                this.total_compras[_id_tienda].COMPRA = total_ordenes;
            }else{
                this.total_compras[_id_tienda] = {COMPRA: total_ordenes};
            }
            this.sum_total_compras.TOTAL_SUM_PRODUCTOS = total.toFixed(2);
            this.sum_total_compras.TOTAL_SUMA_COMPRAS = total_compras.toFixed(2);
            
        },
        guardar_comentario() {
            $('#comentario').modal('hide');
            this.orden_compra[this.id_tienda][this.id_producto].COMENTARIO = this.comentario;
            this.orden_compra[this.id_tienda][this.id_producto].FLAG = true;
            this.comentario = "";
            this.id_producto = null;

        },
        insertar_orden_compra: async function () {
        console.log("aqui empieza", "this.borrador", this.borrador)
        if (this.borrador = false){
            try {
                let post_data = {
                    TOTAL: this.total_orden_compra,
                    PROVEEDOR: this.select_proveedor,
                    PRODUCTOS: this.orden_compra
                }
                let response = await axios.post(`${GLOBAL_APISERVER}/private/supersoya/orden_compra/`, post_data);
                if(response.data.response === 'success') {
                    await Swal.fire('!Excelente¡', 'Orden de compra generada', 'success');
                    location.reload();
                }else {
                    await Swal.fire('!Algo salio mal', 'La orden de compra generada no pudo ser generada', 'warning');
                }
            } catch (error) {
                console.log(error);
            }
        }
        else {
            try {
                let post_data = {
                    TOTAL: this.total_orden_compra,
                    PROVEEDOR: this.select_proveedor,
                    PRODUCTOS: this.orden_compra
                }
                let response = await axios.post(`${GLOBAL_APISERVER}/private/supersoya/orden_compra_borrador/`, post_data);
                if(response.data.response === 'success') {
                    await Swal.fire('!Excelente¡', 'Se ha generado un borrador', 'success');
                    location.reload();
                }else {
                    await Swal.fire('!Algo salio mal', 'El borrador de compra generado no pudo ser generado', 'warning');
                }
            } catch (error) {
                console.log(error);
            }
        }
        },
        number_to_currency: function (number) {
            var formatter = new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN',
              });
            return formatter.format(number);
        },
        navigation_table: function() {
            (function ($) {
                $.fn.enableCellNavigation = function () {
              
                  var arrow = {
                    left: 37,
                    up: 38,
                    right: 39,
                    down: 40
                  };
              
                  this.find('input').keydown(function (e) {
              
                    // shortcut for key other than arrow keys
                    if ($.inArray(e.which, [arrow.left, arrow.up, arrow.right, arrow.down]) < 0) {
                      return;
                    }
              
                    var input = e.target;
                    var td = $(e.target).closest('td');
                    var moveTo = null;
              
                    switch (e.which) {
              
                      case arrow.left:
                        {
                          if (input.selectionStart == 0) {
                            moveTo = td.prev('td:has(input,textarea)');
                          }
                          break;
                        }
                      case arrow.right:
                        {
                          if (input.selectionEnd == input.value.length) {
                            moveTo = td.next('td:has(input,textarea)');
                          }
                          break;
                        }
              
                      case arrow.up:
                      case arrow.down:
                        {
              
                          var tr = td.closest('tr');
                          var pos = td[0].cellIndex;
              
                          var moveToRow = null;
                          if (e.which == arrow.down) {
                            moveToRow = tr.next('tr');
                          } else if (e.which == arrow.up) {
                            moveToRow = tr.prev('tr');
                          }
              
                          if (moveToRow.length) {
                            moveTo = $(moveToRow[0].cells[pos]);
                          }
              
                          break;
                        }
              
                    }
              
                    if (moveTo && moveTo.length) {
              
                      e.preventDefault();
              
                      moveTo.find('input,textarea').each(function (i, input) {
                        input.focus();
                        input.select();
                      });
              
                    }
              
                  });
              
                };
              
              })(jQuery);
              
              
              // use the plugin
              $(function () {
                $('#second_table').enableCellNavigation();
              }); 
        },
        generar_orden_compra_completa: async function (params) {
            let th = this;
            let productos_array = [...this.productos.map(e => ({ID_PRODUCTO: e.ID_PRODUCTO, TIPO_EMPAQUE: e.TIPO_EMPAQUE, COSTO_PRODUCTO: e.COSTO_PRODUCTO, EXISTENCIAS: e.EXISTENCIAS}))];
            let total = 0;
            let unidades = 0;
            orden_compra = this.orden_compra;
            let tiendas =[];
            let nombre_tienda =[]
            //console.log(orden_compra);
            
            this.tiendas.forEach(e => {
                ;
                if( typeof(th.sum_compras[e.ID_TIENDA]) != 'undefined') {
                    console.log(e.UBICACION + " " + e.LOCAL)
                    if(e.UBICACION == "1" && e.LOCAL != null ){
                        if(Number(e.LOCAL) > Number(th.sum_compras[e.ID_TIENDA].PAGAR)){ 
                            console.log(e.LOCAL + " " + th.sum_compras[e.ID_TIENDA].PAGAR);
                            nombre_tienda.push(e.NOMBRE_TIENDA)
                            tiendas.push(e.ID_TIENDA)
                        }
                    }else if(e.UBICACION == "0" && e.FORANEO != null ){
                        if(Number(e.FORANEO) > Number(th.sum_compras[e.ID_TIENDA].PAGAR)){
                            console.log(e.FORANEO + " " + th.sum_compras[e.ID_TIENDA].PAGAR);
                            nombre_tienda.push(e.NOMBRE_TIENDA)
                            tiendas.push(e.ID_TIENDA)
                        }
                    }
                }
            });

            if(nombre_tienda.length >0){
                let html= `
                <div class="d-flex flex-column">`;
               // console.log(id_tiendas);
                for(let i = 0; i < nombre_tienda.length; i++){
                    console.log(nombre_tienda[i]);
                    html += ` <span class="d-flex justify-content-center">${nombre_tienda[i]}</span>`;
                }
               html += `</div>`;
               console.log(html);
                let confirm = await Swal.fire({
                    title: 'Los siguientes tiendas no cuentan con el pedido minimo para poder generar la orden de compra',
                    icon: 'warning',
                    html: html,
                    showCloseButton: true,
                    showCancelButton: true,
                    focusConfirm: false,
                    confirmButtonText:
                        'Continuar',
                    cancelButtonText: 'Cancelar',
                });
                if(!confirm.isConfirmed) return;
                this.productos.map(p => {
                    for (const property in p.EXISTENCIAS) {
                        if(tiendas.includes(property)) {
                            p.EXISTENCIAS[property].MARCADO_CERO = true;
                            if(parseInt(p.EXISTENCIAS[property].ORDENAR) > 0) p.TOTAL_COMPRAR -= parseInt(p.EXISTENCIAS[property].ORDENAR);
                            p.EXISTENCIAS[property].ORDENAR = 0;
                        }
                    }
                    return p;
                });
                tiendas.forEach(t => {
                    let compra = this.total_compras[t].COMPRA;
                    let pagar = this.sum_compras[t].PAGAR_2;
                    this.total_compras[t].COMPRA = 0;
                    this.sum_compras[t].PAGAR = 0;
                    this.sum_total_compras.TOTAL_SUM_PRODUCTOS -= compra;
                    this.sum_total_compras.TOTAL_SUMA_COMPRAS -= pagar;
                });
            }
            productos_array.filter(function (e) {
                let existencias_tienda = e.EXISTENCIAS;
                let existencias_filter = {};
                let subtotal = 0;
                let COMENTARIO = "";
                let FLAG = false;
                for (const tienda_id in existencias_tienda) {
                    let producto = existencias_tienda[tienda_id];
                    let ordenar = parseInt(producto.ORDENAR);
                    if(typeof(orden_compra[tienda_id]) != 'undefined'){
                     orden_compra = orden_compra[tienda_id];
                     if(typeof(orden_compra[e.ID_PRODUCTO]) != 'undefined'  ){
                     COMENTARIO = orden_compra[e.ID_PRODUCTO].COMENTARIO;
                     FLAG = orden_compra[e.ID_PRODUCTO].FLAG;
                     }else
                        {
                            COMENTARIO = "";
                            FLAG = false;
                        }
                    }
                    else{
                        COMENTARIO = "";
                        FLAG = false;
                    }
                    if( ordenar > 0) {
                        let empaque = parseInt(e.TIPO_EMPAQUE);
                        let SUBTOTAL_EMPAQUE = 0
                        if(empaque > 1) SUBTOTAL_EMPAQUE = Number(Number(e.COSTO_PRODUCTO) * ordenar * empaque);
                        if(empaque === 1) SUBTOTAL_EMPAQUE = Number(Number(e.COSTO_PRODUCTO) * ordenar);
                        existencias_filter[tienda_id] = {
                            ...existencias_filter[tienda_id],
                            ORDEN: ordenar,
                            SUBTOTAL: SUBTOTAL_EMPAQUE,
                            COMENTARIO: COMENTARIO,
                            FLAG: FLAG
                        }
                        subtotal += SUBTOTAL_EMPAQUE;
                        unidades += ordenar;
                    }
                }
                total += subtotal;
                e.EXISTENCIAS = existencias_filter;
                return Object.keys(existencias_filter).length > 0
            }
            );
            let proveedor = await this.proveedores.find((e) => e.ID_PROVEEDOR == this.select_proveedor);

            let considerarHTML = this.considerar ? '<br><span class="d-flex justify-content-between"><strong>Esta orden se considerará para el cálculo.</strong></span>' : '';

            let confirm = await Swal.fire({
                title: 'Detalles de orden de compra',
                icon: 'info',
                html: `<div class="d-flex flex-column">
                        <span class="d-flex justify-content-between"><strong>Proveedor:</strong>${proveedor.PROVEEDOR_BUSCADOR}</span>
                        <span class="d-flex justify-content-between"><strong>Total:</strong> ${unidades}</span>
                        <span class="d-flex justify-content-between"><strong>Importe:</strong> ${this.number_to_currency(total)}</span>
                        ${considerarHTML}
                            <span class="d-flex justify-content-between"><strong>Fecha límite:</strong></span>
                            <div class="input-group date">
                                <input id="selectFechaLimite" class="form-control" type="date">
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-calendar-check-o"></i>
                                    </span>
                                </div>
                            </div>
                        </div>`,
                showCloseButton: true,
                showCancelButton: true,
                focusConfirm: false,
                confirmButtonText:
                    'Sí, registrar',
                cancelButtonText: 'Cancelar',
            });
            //Fecha límite
            let fecha_limite_orden = document.getElementById("selectFechaLimite").value;
            //Plazo fecha actual y fecha limite
            let today = moment().startOf('day');
            let dateLimit = moment(fecha_limite_orden);
            let diference = (dateLimit.diff(today, 'days'));
            if(fecha_limite_orden == "") return toastr.error("Selecciona una fecha límite");
            if(!confirm.isConfirmed) return;
            let post_data = {
                PROVEEDOR: this.select_proveedor,
                PRODUCTOS: productos_array,
                TOTAL: total,
                FOLIO: this.folioUpdate,
                CONSIDERAR: this.considerar,
                FECHA_LIMITE: fecha_limite_orden,
                PLAZO: diference,
                TIENDAS: this.tiendas_seleccionadas,
                RETOMAR_ORDEN: this.retomarOrden
            };
            function makeFolio(length){
                var result = '';
                var characters = '123456789';
                var charactersLength = characters.length;
                for ( var i = 0; i < length; i++){
                    result += characters.charAt(Math.floor(Math.random() * charactersLength));
                }
                return result;
            }
            let post_data_borrador = {
                PROVEEDOR: this.select_proveedor,
                PRODUCTOS: productos_array,
                TOTAL: total,
                CONSIDERAR: this.considerar,
                FECHA_LIMITE: fecha_limite_orden,
                PLAZO: diference,
                FOLIO: this.folioUpdate,
                TIENDAS: this.tiendas_seleccionadas,
                RETOMAR_ORDEN: this.retomarOrden,
                EDITAR_BORRADOR: this.editar_borrador
            };

            if (this.borrador == true){
            let response = await axios.post(`${GLOBAL_APISERVER}/private/supersoya/orden_compra/`, post_data);
            console.log(response);
            if(response.data.response === 'success') {
                await Swal.fire({
                    title: '¡Excelente!', text: 'Orden de compra generada', icon: 'success', confirmButtonText: 'Aceptar'
                }).then(value => {
                    if(value.isConfirmed){
                        th.generarExcelToSend(fecha_limite_orden);
                    }
                })
                //location.reload();
                // window.location = "?view=supersoya-solicitar-compras&menu=supersoya-solicitar-compras";
            }else {
                await Swal.fire('¡Algo salió mal!', 'La orden de compra generada no pudo ser generada', 'warning');
            }
            }
            else{
            let response = await axios.post(`${GLOBAL_APISERVER}/private/supersoya/orden_compra_borrador/`, post_data_borrador);
            console.log(response);
            if(response.data.response === 'success') {
                await Swal.fire({
                    title: '¡Excelente!', text: 'Borrador de orden de compra generado', icon: 'success', confirmButtonText: 'Aceptar'
                }).then(value => {
                    if(value.isConfirmed){
                        location.reload();
                    }
                })
                //location.reload();
                // window.location = "?view=supersoya-solicitar-compras&menu=supersoya-solicitar-compras";
            }else {
                await Swal.fire('¡Algo salió mal!', 'El borrador de orden de compra generado no pudo ser generado', 'warning');
            }
            }

        },
        marcar_productos_en_cero: async function() {
            let confirm = await Swal.fire({
                title: '¿Estás seguro de marcar estas tiendas en 0?',
                icon: 'info',
                showCloseButton: true,
                showCancelButton: true,
                focusConfirm: false,
                confirmButtonText:
                    'Si, continuar',
                cancelButtonText: 'Cancelar',
            });
            if(!confirm.isConfirmed) return;
            $("#modal-ver-tiendas-a-marcar-cero").modal("hide");
            this.tiendas = this.tiendas.map(t => {
                if(t.CHECK_CAMBIAR_CERO) t.DISABLED = true;
                return t;
            });
            let tiendas = [...this.tiendas.filter(e => e.CHECK_CAMBIAR_CERO).map(e => e.ID_TIENDA)];
            this.productos.map(p => {
                for (const property in p.EXISTENCIAS) {
                    if(tiendas.includes(property)) {
                        p.EXISTENCIAS[property].MARCADO_CERO = true;
                        if(parseInt(p.EXISTENCIAS[property].ORDENAR) > 0) p.TOTAL_COMPRAR -= parseInt(p.EXISTENCIAS[property].ORDENAR);
                        p.EXISTENCIAS[property].ORDENAR = "";
                    }
                }
                return p;
            });
            tiendas.forEach(t => {
                let compra = "";
                let pagar = "";
                this.total_compras[t].COMPRA = "";
                this.sum_compras[t].PAGAR = "";
                this.sum_total_compras.TOTAL_SUM_PRODUCTOS = compra;
                this.sum_total_compras.TOTAL_SUMA_COMPRAS = pagar;
                this.sum_compras[t].PAGAR_2=0;
            });
        },
        revisarCancelarOrden: async function(){
            const params = window.location.search;
            const urlParams = new URLSearchParams(params);
            let proveedorUrl = urlParams.get('id_proveedor');
            let folioUrl = urlParams.get('folio');
            let nuevo = urlParams.get('nueva');
            let borrador = urlParams.get('id_borrador');
            this.editar_borrador = nuevo;

            if(proveedorUrl != null && folioUrl != null && nuevo != null){
                console.log("Viene de cancelación de orden");
                await this.obtener_orden_compra(proveedorUrl, folioUrl, nuevo);
                this.proveedor_selected = {ID_PROVEEDOR: proveedorUrl};
                this.editarOrden = true;
                this.folioEditar = folioUrl;
            }else if (borrador != null && proveedorUrl != null){
                console.log("Es un borrador");
                await this.obtener_orden_borrador(borrador, proveedorUrl);
                this.proveedor_selected = {ID_PROVEEDOR: proveedorUrl};
            }else{
                console.log("Generar orden nueva");
                this.editarOrden = false;
            }
        },
        obtener_orden_compra: async function(proveedorPa, folio, esNueva) {
            try{
                this.flag_busqueda = false;
                this.select_proveedor = proveedorPa;
                this.folioUpdate = folio;
                this.retomarOrden = esNueva; 
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                let params = {
                    id_proveedor: proveedorPa,
                    folio
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/orden_compra/cancelacion/`, { params });
                let { 
                    PRODUCTOS: productos = [], 
                    TIENDAS: tiendas = [], 
                    TOTAL_COMPRAS: total_compras = {},
                    SUM_COMPRAS: sum_compras = {},
                    SUM_TOTAL: sum_total_compras = {}
                } = response.data.data;
                console.log(response);
                let tiendasId = [];
                for(let i = 0; i < tiendas.length; i++){
                    tiendasId.push(tiendas[i].ID_TIENDA);
                }
                for(let i = 0; i < productos.length; i++){
                    for(let j = 0; j < tiendasId.length; j++){
                        if(productos[i].EXISTENCIAS[tiendasId[j]] != undefined){
                        }else{
                            productos[i].EXISTENCIAS[tiendasId[j]] = {ID_PRODUCTO: productos[i].ID_PRODUCTO, ID_PROVEEDOR: proveedorPa, ORDENAR: 0, COMPRAR: 0};
                        }
                    }
                }
                let nameTienda = [];
                let ides = [];
                tiendas.forEach(tienda => {
                    nameTienda.push(tienda.NOMBRE_TIENDA);
                    ides.push(tienda.ID_TIENDA);
                });
                this.productos = productos;
                this.tiendas = tiendas;
                this.nombres_tiendas = nameTienda;
                this.ides = ides;
                this.tiendas_seleccionadas = ides;
                this.total_compras = total_compras;
                this.sum_compras = sum_compras;
                this.sum_total_compras = sum_total_compras;
                this.orden_compra = {};
                this.$nextTick(async () => {
                    await $('#card_body [data-toggle="tooltip"]').tooltip('dispose');
                    await $('#card_body [data-toggle="tooltip"]').tooltip();
                    KTApp.unblock('#card_body');
                    await this.navigation_table();
                })
                this.flag_busqueda = true;
            } catch(error){
                console.log(error);
                KTApp.unblock('#card_body');
            }
        },

        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        },
        cambiarFolio: function(){
            const urlSearchParams = new URLSearchParams(window.location.search);
            const folio = urlSearchParams.get("folio");
            console.log("El folio es:", folio);
            document.getElementById('vistaFolio').textContent = "Folio: "+folio ;
        },
        generarExcelToSend: async function(fecha){
            moment.locale('es');
            let fechaFormato = moment(fecha).format('DD-MMMM-YYYY');
            this.excelBlob = "";
            let tiendasResponse = [];
            await this.obtenerEmailProveedor();
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/obtener_lista_tiendas/nombres/excel_to_proveedor/?ids="+this.tiendas_seleccionadas)
            .then(response => {
                //console.log(response);
                tiendasResponse = response.data.data;
            }).catch(error => {
                console.log(error);
                tiendasResponse = [];
            });
            let tiendasArr = [];
            let idTiendasArr = [];
            tiendasResponse.forEach(tienda => {
                tiendasArr.push(tienda.TNOMBRE);
                idTiendasArr.push(tienda.TCLAVE);
            });
            const workbook = new ExcelJS.Workbook();
            workbook.creator = 'Clever';
            workbook.calcProperties.fullCalcOnLoad = true;
            workbook.addWorksheet('Hoja 1', {properties:{}});
            const worksheet = workbook.getWorksheet('Hoja 1');
            worksheet.getColumn('D').numFmt = '$#,##0.00';
            //Headers
            let row = worksheet.getRow(1);
            let columnsFirst = ["Clave", "Descripción", "Empaque", "Costo"];
            let columnsLast = ["TOTAL"];
            let AllColumns = columnsFirst.concat(tiendasArr, columnsLast);
            worksheet.getColumn('D').numFmt = '$#,##0.00';
            row.values = AllColumns;
            fila = 2;


            //Pintado de productos, cantidad a pedir y total
            this.productos.forEach(producto => {
                let costo = "$".concat(producto.COSTO_PRODUCTO);
                costo.toString();
                console.log(costo);
                if(producto.TOTAL_COMPRAR == 0){

                }else{
                    let productoInfo = [parseInt(producto.ID_PRODUCTO), String(producto.NOMBRE_PRODUCTO), String(producto.UNIDAD_PRODUCTO), parseFloat(producto.COSTO_PRODUCTO)];
                    let cantidadPedido = [];                    
                    Object.entries(producto.EXISTENCIAS).forEach(existencia => {
                        cantidadPedido.push(parseInt(existencia[1].ORDENAR));
                    });
                    let totalProducto = [parseInt(producto.TOTAL_COMPRAR)]
                    let rowProducto = productoInfo.concat(cantidadPedido, totalProducto);
                    row = worksheet.getRow(fila);
                    row.values = rowProducto;
                    fila++;
                }
            });
            //Obtención de totales para última linea
            let totalesCantidad = [], totalesCosto = [];
            idTiendasArr.forEach(tienda => {
                let sumaCompras,total_compras;
                if(this.sum_compras[tienda] != null){
                    sumaCompras = (this.sum_compras[tienda].PAGAR.toString()).replace(',','');
                }else{
                    sumaCompras = 0;
                }
                if(this.total_compras[tienda] != null){
                    total_compras = (this.total_compras[tienda].COMPRA.toString()).replace(',','');
                }else{
                    total_compras = 0;
                }
                // let valor = "$".concat(sumaCompras);
                totalesCantidad.push(parseInt(total_compras));
                totalesCosto.push(parseInt(sumaCompras));
            });
            let sumTotalCantidad = [parseInt(this.sum_total_compras.TOTAL_SUM_PRODUCTOS)];            
            let emptySpaces1 = ["","","","Total (Cantidad)"];
            let rowTotalesCantidades = emptySpaces1.concat(totalesCantidad, sumTotalCantidad);
            let sumTotalCosto = [parseFloat(this.sum_total_compras.TOTAL_SUMA_COMPRAS)];
            let emptySpaces2 = ["","","","Total (Costo)"];
            let rowTotalesCosto = emptySpaces2.concat(totalesCosto ,sumTotalCosto);

            //Pintado de linea de totales
            row = worksheet.getRow(fila);
            row.font = {bold: true};
            row.values = rowTotalesCantidades;
            fila++;
            worksheet.getRow(fila).numFmt = '$#,##0.00';
            row = worksheet.getRow(fila);
            row.font = {bold: true};
            row.values = rowTotalesCosto;
            worksheet.getRow(fila).numFmt = '$#,##0.00';

            await workbook.xlsx.writeBuffer().then(data => {
                const blob = new Blob([data], {type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8'});
                this.excelBlob = blob;
                let blobURL = URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.download = "Orden de compra proveedor"+this.proveedor_selected.ID_PROVEEDOR;
                a.href = blobURL;
                document.body.appendChild(a);
                a.click();
                a.remove();
            });
            //Generación de Blob para adjuntar a email
            let reader = new FileReader();
            reader.readAsDataURL(this.excelBlob);
            let th = this;
            reader.onloadend = function(){
                var base64data = reader.result;
                th.base64Data = base64data;
                let infoExcelArr = base64data.split(',');
                let post_data = {};
                if (th.retomarOrden == ""){
                if(th.emailProveedor == ""){
                    Swal.fire({
                        title: 'El proveedor no tiene correo almacenado, ingresa uno',
                        html: `<input id="emailProveedor" type="email" class="form-control" placeholder="Ingresa el correo del proveedor">`,
                        icon: 'warning',
                        showConfirmButton: true,
                        confirmButtonText: 'Continuar'
                    }).then(value => {
                        if(value.isConfirmed){
                            post_data = {
                                EMAIL: document.getElementById('emailProveedor').value,
                                BASE: infoExcelArr[1],
                                TIPO_ARCHIVO: th.excelBlob.type,
                                FECHA_LIMITE: fechaFormato
                            }; 
                        }
                        //Envío de email
                        axios.post(GLOBAL_APISERVER + "/public/usuarios/odc/generada/notificacion/proveedor/supersoya/", post_data)
                        .then(response => {
                            //console.log(response);
                            if(response.data.status.Messages[0].Status == "success"){
                                Swal.fire({
                                    title: '¡Excelente!',
                                    text: 'Correo enviado al proveedor',
                                    icon: 'success',
                                    confirmButtonText: 'Aceptar'
                                }).then(value => {
                                    if(value.isConfirmed){
                                        location.reload();
                                    }
                                })
                            }else{
                                Swal.fire({
                                    title: 'Error',
                                    text: 'No se ha podido enviar el correo al proveedor',
                                    icon: 'error',
                                    confirmButtonText: 'Aceptar'
                                }).then(value => {
                                    if(value.isConfirmed){
                                        location.reload();
                                    }
                                })
                            }
                        }).catch(error => {
                            console.log(error);
                        });
                    })
                }else{
                    post_data = {
                        EMAIL: 'Tesoreria@supersoya.mx,Cuentasporpagar@supersoya.mx,Compras1@supersoya.mx,Compras2@supersoya.mx',
                        BASE: infoExcelArr[1],
                        TIPO_ARCHIVO: th.excelBlob.type,
                        FECHA_LIMITE: fechaFormato,
                        EMAIL_PROVEEDOR: th.emailProveedor
                    };
                    //Envío de email
                    axios.post(GLOBAL_APISERVER + "/public/usuarios/odc/generada/notificacion/proveedor/supersoya/", post_data)
                    .then(response => {
                        //console.log(response);
                        if(response.data.status.Messages[0].Status == "success"){
                            Swal.fire({
                                title: '¡Excelente!',
                                text: 'Correo enviado al proveedor',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then(value => {
                                if(value.isConfirmed){
                                    location.reload();
                                }
                            })
                        }else{
                            Swal.fire({
                                title: 'Error',
                                text: 'No se ha podido enviar el correo al proveedor',
                                icon: 'error',
                                confirmButtonText: 'Aceptar'
                            }).then(value => {
                                if(value.isConfirmed){
                                    location.reload();
                                }
                            })
                        }
                    }).catch(error => {
                        console.log(error);
                    });
                }}
                else{
                    if(th.emailProveedor == ""){
                        Swal.fire({
                            title: 'El proveedor no tiene correo almacenado, ingresa uno',
                            html: `<input id="emailProveedor" type="email" class="form-control" placeholder="Ingresa el correo del proveedor">`,
                            icon: 'warning',
                            showConfirmButton: true,
                            confirmButtonText: 'Continuar'
                        }).then(value => {
                            if(value.isConfirmed){
                                post_data = {
                                    EMAIL: th.emailProveedor,
                                    BASE: infoExcelArr[1],
                                    TIPO_ARCHIVO: th.excelBlob.type,
                                    FECHA_LIMITE: fechaFormato,
                                    FOLIO: th.folioUpdate,
                                    EMAIL_PROVEEDOR: document.getElementById('emailProveedor').value
                                }; 
                            }
                            //Envío de email
                            axios.post(GLOBAL_APISERVER + "/public/usuarios/odc/editada/notificacion/proveedor/supersoya/", post_data)
                            .then(response => {
                                //console.log(response);
                                if(response.data.status.Messages[0].Status == "success"){
                                    Swal.fire({
                                        title: '¡Excelente!',
                                        text: 'Correo enviado al proveedor',
                                        icon: 'success',
                                        confirmButtonText: 'Aceptar'
                                    }).then(value => {
                                        if(value.isConfirmed){
                                            location.reload();
                                        }
                                    })
                                }else{
                                    Swal.fire({
                                        title: 'Error',
                                        text: 'No se ha podido enviar el correo al proveedor',
                                        icon: 'error',
                                        confirmButtonText: 'Aceptar'
                                    }).then(value => {
                                        if(value.isConfirmed){
                                            location.reload();
                                        }
                                    })
                                }
                            }).catch(error => {
                                console.log(error);
                            });
                        })
                    }else{
                        post_data = {
                            EMAIL: 'Tesoreria@supersoya.mx,Cuentasporpagar@supersoya.mx,Compras1@supersoya.mx,Compras2@supersoya.mx',
                            BASE: infoExcelArr[1],
                            TIPO_ARCHIVO: th.excelBlob.type,
                            FECHA_LIMITE: fechaFormato,
                            EMAIL_PROVEEDOR: th.emailProveedor,
                            FOLIO: th.folioUpdate
                        };
                        //Envío de email
                        axios.post(GLOBAL_APISERVER + "/public/usuarios/odc/editada/notificacion/proveedor/supersoya/", post_data)
                        .then(response => {
                            //console.log(response);
                            if(response.data.status.Messages[0].Status == "success"){
                                Swal.fire({
                                    title: '¡Excelente!',
                                    text: 'Correo enviado al proveedor',
                                    icon: 'success',
                                    confirmButtonText: 'Aceptar'
                                }).then(value => {
                                    if(value.isConfirmed){
                                        location.reload();
                                    }
                                })
                            }else{
                                Swal.fire({
                                    title: 'Error',
                                    text: 'No se ha podido enviar el correo al proveedor',
                                    icon: 'error',
                                    confirmButtonText: 'Aceptar'
                                }).then(value => {
                                    if(value.isConfirmed){
                                        location.reload();
                                    }
                                })
                            }
                        }).catch(error => {
                            console.log(error);
                        });
                    }
                }
            }
        },
        obtenerEmailProveedor: async function(){
            await axios.get(GLOBAL_APISERVER + "/private/supersoya/get_email_proveedor/send_notificacion/?id="+this.proveedor_selected.ID_PROVEEDOR)
            .then(response => {
                //console.log(response)
                this.emailProveedor = response.data.data[0].PEMAIL;
            }).catch(error => {
                console.log(error);
            });
        },
        obtener_orden_borrador: async function(borrador, proveedorPa){
            try{
                this.flag_busqueda = false;
                this.select_proveedor = proveedorPa;
                this.folioUpdate = borrador;
                KTApp.block('#card_body', {
                    overlayColor: '#000000',
                    state: 'primary',
                    message: 'Cargando...'
                });
                let params = {
                    id_proveedor: proveedorPa,
                    folio: borrador
                }
                let response = await axios.get(`${GLOBAL_APISERVER}/private/supersoya/orden_compra/borrador/`, { params });
                console.log(response);
                let { 
                    PRODUCTOS: productos = [], 
                    TIENDAS: tiendas = [], 
                    TOTAL_COMPRAS: total_compras = {},
                    SUM_COMPRAS: sum_compras = {},
                    SUM_TOTAL: sum_total_compras = {}
                } = response.data.data;
                console.log(response);
                let tiendasId = [];
                for(let i = 0; i < tiendas.length; i++){
                    tiendasId.push(tiendas[i].ID_TIENDA);
                }
                for(let i = 0; i < productos.length; i++){
                    for(let j = 0; j < tiendasId.length; j++){
                        if(productos[i].EXISTENCIAS[tiendasId[j]] != undefined){
                        }else{
                            productos[i].EXISTENCIAS[tiendasId[j]] = {ID_PRODUCTO: productos[i].ID_PRODUCTO, ID_PROVEEDOR: proveedorPa, ORDENAR: 0, COMPRAR: 0};
                        }
                    }
                }
                let nameTienda = [];
                let ides = [];
                tiendas.forEach(tienda => {
                    nameTienda.push(tienda.NOMBRE_TIENDA);
                    ides.push(tienda.ID_TIENDA);
                });
                this.productos = productos;
                this.tiendas = tiendas;
                this.nombres_tiendas = nameTienda;
                this.ides = ides;
                this.tiendas_seleccionadas = ides;
                this.total_compras = total_compras;
                this.sum_compras = sum_compras;
                this.sum_total_compras = sum_total_compras;
                this.orden_compra = {};
                this.$nextTick(async () => {
                    await $('#card_body [data-toggle="tooltip"]').tooltip('dispose');
                    await $('#card_body [data-toggle="tooltip"]').tooltip();
                    KTApp.unblock('#card_body');
                    await this.navigation_table();
                })
                this.flag_busqueda = true;
            } catch(error){
                console.log(error);
                KTApp.unblock('#card_body');
            }
        },
    },
});
