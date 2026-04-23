axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        id_orden: null,
        orden: {},
        productos: [],
        costos_extra: [],
        cupon_aplicado: {},
        subtotal: 0,
        descuento: 0,
        total: 0,
        costos_envio: {},
        status: "",
        email: "",
        paqueteria: "",
        rastreo: "",
        paqueterias:[],        
        recoger_tienda: "",
        PRODUCTO_STATUS: null,
        mostrarOpciones: false,
        id_instancia: "",
        productoModal: null,
        stockConfirmado: 0,
        datos_facturacion: [],
        notaStatus: "",
        tipo_ecommerce: null
    },
    mounted: function() { // init
        // Valida si hay un Id
        this.checar_tipo_ecommerce();
        this.obtener_paqueterias();
        if(id) {
           this.id_orden = id;
           this.obtener_orden();
        }
        this.obtener_id_instancia();
        console.log(this.productos);
        
    },
    methods: {
        checar_tipo_ecommerce: async function() {
            let response = await axios.get(GLOBAL_APISERVER + "/private/ecommerce/check_btb/");
            this.tipo_ecommerce = response.data.data[0].KEY;
            console.log(this.tipo_ecommerce);
        },
        obtener_orden: function() {
            axios
                .get( GLOBAL_APISERVER + '/private/ecommerce/orden/?id=' + this.id_orden )
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return;

                    this.orden = response.data.data;                    
                    if(this.orden.DATOS_FACTURACION != null){
                        this.datos_facturacion = JSON.parse(this.orden.DATOS_FACTURACION);
                    }   
                    if(this.orden.PRODUCTOS_STATUS === null){
                        this.productos = JSON.parse(this.orden.PRODUCTOS);
                    }
                    else{
                        this.productos = JSON.parse(this.orden.PRODUCTOS_STATUS);
                    }        
                    
                    /*this.productos.forEach(producto => {
                        this.$set(producto, 'PRODUCTO_STATUS', null);
                    });

                    this.productos.forEach(producto => {
                        this.$set(producto, 'stockConfirmado', -1);
                    })*/
                   
                    console.log(this.productos);
                    this.costos_extra = this.orden.COSTOS_EXTRA;
                    this.costos_envio  = JSON.parse(this.orden.COSTO_ENVIO);
                    this.recoger_tienda = this.orden.RECOGER_TIENDA;    
                     // se calcula subtotal

                    for (i=0; i < this.productos.length; i++) {
                        if(this.orden.PRODUCTOS_STATUS !== null){
                            console.log(this.productos[i].stockConfirmado);
                            if(this.productos[i].PRODUCTO_STATUS == "stocklimitado"){
                                this.subtotal += this.productos[i].stockConfirmado * this.productos[i].PRECIO;
                            }
                            else if(this.productos[i].PRODUCTO_STATUS == "agotado"){
                                this.subtotal += 0 * this.productos[i].PRECIO;
                            }
                            else{
                                this.subtotal += this.productos[i].CANTIDAD * this.productos[i].PRECIO;
                            }
                        }
                        else{
                            this.subtotal += this.productos[i].CANTIDAD * this.productos[i].PRECIO;
                        }
                    }
                    
                    // Cálculo de descuento por cupón aplicado
                    if (this.orden.CUPON) {
                        this.cupon_aplicado = JSON.parse(this.orden.CUPON);
                        if (this.cupon_aplicado.TIPO == "cantidad") {
                            this.descuento = this.cupon_aplicado.VALOR;
                            //$total = $subtotal - $descuento;
                        }else if (this.cupon_aplicado.TIPO == "porcentaje"){
                            this.descuento = this.subtotal * (this.cupon_aplicado.VALOR / 100);
                            // $total = $subtotal - $descuento;
                        }
                    }
                    
                    this.total = this.subtotal - this.descuento + parseInt(this.costos_envio.COSTO_ENVIO);
                    this.mostrarOpciones = this.orden.STATUS === "revision";
                })
                .catch(error => {
                    console.log(error);
                });
        },

        obtener_id_instancia: async function() {
            let response = await axios.get(GLOBAL_APISERVER + "/private/ecommerce/id_instancia/");
            this.id_instancia = response.data.data;
        },

        open_modal_cambiar_status_de_orden: async function(status) {
            let response = await axios.get(GLOBAL_APISERVER + "/private/ecommerce/check_btb/");
            if (response.data.response == "error") {
                if (status == "creada" || status == "pago rechazado" || status == "pago pendiente") {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"pagada\"");
                    this.notaStatus = "Hemos verificado el pago de tu órden.\nTe notificaremos en cuanto estemos preparando tus productos para su envío.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "pagada");
                }
                if (status == "pagada" && this.recoger_tienda == 0) {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"preparando envío\"");
                    this.notaStatus = "Estamos preparando tus productos para su envío.\nTe notificaremos en cuanto tu pedido esté en camino.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "preparando envío");
                }
                if (status == "pagada" && this.recoger_tienda == 1) {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"preparando orden\"");
                    this.notaStatus = "Estamos preparando tus productos.\nTe notificaremos en cuanto tu pedido esté listo para ser recogido en tienda.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "preparando envío");
                }
                if (status == "preparando envío" && this.recoger_tienda == 0) {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"enviada\"");
                    this.notaStatus = "Hemos enviado tu orden a la dirección que nos proporcionaste.\nPuedes seguir tu envío en: ...";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "enviada");
                }
                if (status == "preparando envío" && this.recoger_tienda == 1) {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"recoger en tienda\"");
                    this.notaStatus = "Tu orden está lista para ser recogida en tienda.\nPuedes pasar por ella en el horario de atención establecido.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "recoger en tienda");
                }
                if (status == "enviada" || status == "recoger en tienda") {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"entregada\"");
                    this.notaStatus = "Hemos confirmado que tu orden ha sido entregada. Gracias por tu compra.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "entregada");
                }
                $("#modal-cambiar-status-orden").modal("show"); 
            }
            else {
                if (status == "creada" || status == "pago rechazado" || status == "pago pendiente") {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"pendiente de confirmación\"");
                    this.notaStatus = "Hemos verificado el pago de tu órden.\nTe notificaremos en cuanto estemos preparando tus productos para su envío.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "pendiente de confirmación");
                }
                if (status == "revision") {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"pendientepago\"");
                    this.notaStatus = "Tu orden ha sido revisada y confirmada.\nTe enviamos la liga para hacer tu pago.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "pendientepago");
                }
                if (status == "pendientepago") {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"pagada\"");
                    this.notaStatus = "Hemos verificado el pago de tu órden.\nTe notificaremos en cuanto estemos preparando tus productos para su envío.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "pagada");
                }
                if (status == "pagada" && this.recoger_tienda == 0) {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"preparando envío\"");
                    this.notaStatus = "Estamos preparando tus productos para su envío.\nTe notificaremos en cuanto tu pedido esté en camino.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "preparando envío");
                }
                if (status == "pagada" && this.recoger_tienda == 1) {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"preparando orden\"");
                    this.notaStatus = "Estamos preparando tus productos.\nTe notificaremos en cuanto tu pedido esté listo para ser recogido en tienda.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "preparando envío");
                }
                if (status == "preparando envío" && this.recoger_tienda == 0) {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"enviada\"");
                    this.notaStatus = "Hemos enviado tu orden a la dirección que nos proporcionaste.\nPuedes seguir tu envío en: ...";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "enviada");
                }
                if (status == "preparando envío" && this.recoger_tienda == 1) {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"recoger en tienda\"");
                    this.notaStatus = "Tu orden está lista para ser recogida en tienda.\nPuedes pasar por ella en el horario de atención establecido.";
                    $("#txtNotaStatus").val(this.notaStatus);
                    $("#btn-modal-upload-aceptar").attr("status", "recoger en tienda");
                }
                if (status == "enviada" || status == "recoger en tienda") {
                    $("#txtTituloModalCambiarStatus").html("Cambiar a \"entregada\"");
                    this.notaStatus ="Hemos confirmado que tu orden ha sido entregada. Gracias por tu compra.";
                    $("#txtNotaStatus").val("Hemos confirmado que tu orden ha sido entregada. Gracias por tu compra.");
                    $("#btn-modal-upload-aceptar").attr("status", "entregada");
                }
                $("#modal-cambiar-status-orden").modal("show");
            }
        },
        open_modal_cancelar_orden: function() {
            $("#txtTituloModalCambiarStatus").html("Cambiar a \"cancelada\"");
            this.notaStatus = "Lo sentimos, por razones ajenas a nuestro control tuvimos que cancelar tu orden de compra.";
            $("#txtNotaStatus").val(this.notaStatus);
            $("#btn-modal-upload-aceptar").attr("status", "cancelada");
            $("#modal-cambiar-status-orden").modal("show");
        },
        update_orden: function () {   
            this.status = $("#btn-modal-upload-aceptar").attr("status"); 
            this.email = this.orden.EMAIL;
            if(this.status == "enviada"){
             if(!this.paqueteria) return toastr.error("Seleccione una paquetería");
                if (!this.rastreo) return toastr.error("Escriba el número de rastreo");
                let productos = this.productos;
                axios.put(GLOBAL_APISERVER + "/private/ecommerce/agregar_venta_remision/",productos)
                    .then(response => { 
                    if (response.data.success === "success") console.log("Venta agregada a remisiones");
                    })
                    .catch(error => {
                        console.log(error);
                    });
            }
            var producto_status = [];
            this.productos.forEach((producto) => {
                if(producto.PRODUCTO_STATUS  !== 'stocklimitado') {
                    delete producto.stockConfirmado;
                    console.log('producto sin stockConfirmado: ', producto);
                    var staus = {
                        ID: producto.ID,
                        NOMBRE: producto.NOMBRE,
                        IMAGEN: producto.IMAGEN,
                        PRECIO: producto.PRECIO,
                        CANTIDAD: producto.CANTIDAD,
                        PRODUCTO_STATUS: producto.PRODUCTO_STATUS
                    }
                }
                else{
                    var staus = {
                        ID: producto.ID,
                        NOMBRE: producto.NOMBRE,
                        IMAGEN: producto.IMAGEN,
                        PRECIO: producto.PRECIO,
                        CANTIDAD: producto.CANTIDAD,
                        PRODUCTO_STATUS: producto.PRODUCTO_STATUS,
                        stockConfirmado: producto.stockConfirmado
                    }
                }   
                console.log("staus: ", staus);
               
                //agregar status al objeto producto_status
                producto_status.push(staus);
            });

            var obj_status = {
                ID: this.id_orden,
                SUBTOTAL: this.subtotal,
                STATUS:$("#btn-modal-upload-aceptar").attr("status"),
                NOTA_STATUS:$("#txtNotaStatus").val(),
                PRODUCTO_STATUS: producto_status,
            }
            console.log("url: ", GLOBAL_APISERVER + "/private/ecommerce/orden/cambiar_status/");
            console.log("obj_status: ", obj_status);
            console.log(obj_status)
            axios
                .put( GLOBAL_APISERVER + "/private/ecommerce/orden/cambiar_status/", obj_status )
                .then(response => {
                    console.log(response);
                    if(response.data.response === "error") return toastr.error(response.data.message);        
                    swal.fire({
                    title: '¡Excelente!',
                    text: 'Orden actualizada',
                    type: 'success',
                    icon: 'success',
                    confirmButtonText: 'Aceptar'
                }).then((result) => {
                    if(result.isConfirmed){
                        this.mandar_correo();  
                    }
                })                       
                })
                .catch(error =>{
                    console.log(error);
                })
        },
        mandar_correo: function() {
            if(this.tipo_ecommerce == "ENABLE_B2B" && this.orden.STATUS === "revision"){
                axios.get(GLOBAL_APISERVER + '/public/usuarios/email/actualizacion/orden/link_pago/?email='+this.email+'&id_orden='+this.id_orden+'&status='+this.status+'&mensaje='+this.notaStatus).then(response => {
                    console.log(response);                
                if(response.data.response === 'success') {
                    location.reload();
                } else {
                    if(response.data.response === "error") return toastr.error(response.data.message);   
                }            
                })
                .catch(function (error) {
                    console.log(response);  
                    console.log(error);
                });   
            }
            else {
                axios.get(
                    GLOBAL_APISERVER + '/public/usuarios/email/actualizacion/orden/?email='+this.email+'&status='+this.status+'&paqueteria='+this.paqueteria+'&rastreo='+this.rastreo
                    ).then(response => {
                    console.log(response);                
                if(response.data.response === 'success') {
                    location.reload();
                } else {
                    if(response.data.response === "error") return toastr.error(response.data.message);   
                }            
                })
                .catch(function (error) {
                    console.log(error);
                });
            }
                     
        },   
        formatear_numero (number) {
            const exp = /(\d)(?=(\d{3})+(?!\d))/g;
            const rep = '$1,';
            return Number(number).toFixed(2).toString().replace(exp,rep);
        },
        obtener_paqueterias: function() {
            let th=this;
            axios
                .get( GLOBAL_APISERVER + '/private/ecommerce/all-paqueterias/' )
                .then(response => {
                    this.paqueterias=response.data.data;
                    //th.paqueterias.forEach(element => console.log(element.PAQUETERIA));
                })
                .catch(error => {
                    console.log(`No hay paqueterias en esta instancia,ERROR: ${error}`);
                });
        },
        mostrarModalStocklimitado(producto) {
            if (producto.PRODUCTO_STATUS  === 'stocklimitado') {
                this.productoModal = producto;
                $('#exampleModalCenter').modal('show');
            }
            else {
                this.calcularTotal();
            }
        },
        guardarStocklimitado(stock) {
           this.productoModal.stockConfirmado = stock;
           this.calcularTotal();
            $('#exampleModalCenter').modal('hide');
        },
        calcularTotal() {
            this.total = 0;
            this.subtotal = 0;
            this.productos.forEach(producto => {
                if(producto.PRODUCTO_STATUS === 'enexistencia') {
                    this.subtotal = this.subtotal + (producto.CANTIDAD * producto.PRECIO);
                }
                else if(producto.PRODUCTO_STATUS === 'stocklimitado') {
                    this.subtotal = this.subtotal + (producto.stockConfirmado * producto.PRECIO);
                    console.log("subtotal: ", this.subtotal);
                }
            });
            console.log("antes total", this.total);
            this.total = parseFloat(this.subtotal, 2) + parseFloat(this.costos_envio.COSTO_ENVIO, 2);   
            console.log("nuevo total", this.total );
        },
        cambiarrevision: function(){
            var obj_status = {
                ID: this.id_orden,
                STATUS:"revision",
                NOTA_STATUS:"Regresado desde el panel",
            }
            axios.put( GLOBAL_APISERVER + "/private/ecommerce/orden/cambiar_status/", obj_status)
            .then(response => {
                console.log(response);
                if(response.data.response === "error") return toastr.error(response.data.message);        
                swal.fire({
                title: '¡Excelente!',
                text: 'Orden actualizada',
                type: 'success',
                icon: 'success',
                confirmButtonText: 'Aceptar'
                })
            })
            .catch(error =>{
                console.log(error);
            })
            location.reload();
        },   
    }
});