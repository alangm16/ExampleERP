axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        vistaNuevaTienda: true,
        razon: "",
        calle: "",
        numero: "",
        colonia: "",
        estado: "",
        CP: "",
        nombre: "",
        rfc : "",
        smn: "",
        dInv: "",
        tels : "",
        email: "",
        gerente: "",
        subgerente: "",
        pedidosAutom: false,
        controlPagos: false,
        tipoTienda: {selected: ''},
        diaPedido: {selected: ''},
        factor: "",
        activo: false,
        semana: "",
        franquicia: false,
        //no se utilizan en la vista, para que no aparezca null
        fax : "",
        zonaPrecios: "",
        zonaIVA: "",
        almacen: "",
        userid: "1",
        //campos de la BD que no se utilizan aún en la vista y no están en la imagen (para que no aparezca null)
        inicioContrato: "",
        modContrato: "",
        finContrato: "",
        ultEnvio: "",
        metros2: "",
        fondo: "",
        renta: "",
        pedidoFlete: "",
        directorio: "",
        publisher: "",
        etiqLinea: "",
        etiqLineaGR: "",
        vendFlag: "",
        maqFlag1: "",
        maqFlag2: "",
        maqFlag3: "",
        max: "",
        min: "",
        
        //para fproveedores_ext
        dInvP : "",
        nombreReportes: "",
        zona: "",
        segmento: "",
        //para que no aparezca null
        sint1 : "",
        sint2 : "",
        sint3 : "",
        sint5 : "",
        int2 : "",
        int3 : "",
        int4 : "",
        int5 : "",
        num1 : "",
        num2 : "",
        num3 : "",
        date2 : "",
        date3 : "",
        dec1: "",
        dec2: "",
        dec3: "",
        vch3 : "",
        vch4 : "",
        vch5 : "",

        dias: [],
        tipo_tienda: [],
        vistas: []
    },
    mounted: function() {
        // Valida si hay un Id
        if(id_tienda) {
            this.id_tienda = id_tienda;
            this.vistaNuevaTienda = false;
            this.obtener_tienda();
        }
        this.mostrar_tipo_tienda();
        this.mostrar_dia();
        $('#diaPed').hide();
        this.cambiarNombreTitulo();
    },
    methods: {/*
        obtener_tienda: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/superadmin/modulo/?id_modulo=' + this.id_modulo)
            .then(response => {
                let { response: res } = response.data;
                if(res === "error") return "Algo salio mal";
                let modulo = response.data.data;
                this.nombre = modulo.NOMBRE;
                this.key = modulo.KEY;
                this.icono_v2 = modulo.ICONO_V2;
                this.descripcion    = modulo.DESCRIPCION;
                this.orden = modulo.ORDEN
            })
            .catch(function (error) {
                console.log(error);
            });
        },*/
        guardar_tienda: function(opcion) {
            if(this.dInv > 2147483647) return toastr.error("Los Días de Inventario no pueden ser mayores a 2147483647");
            if(this.dInvP > 999999) return toastr.error("Los Días de Inventario (Perecedero) no pueden ser mayores a 999999");
            if(this.zona > 2147483647) return toastr.error("La Zona de Supervisión no puede ser mayor a 2147483647");
            if(this.semana > 32767) return toastr.error("El valor de Semana no puede ser mayor a 32767");
            if(this.dInv < 0) return toastr.error("Los Días de Inventario no pueden ser menores a 0");
            if(this.dInvP < 0) return toastr.error("Los Días de Inventario (Perecedero) no pueden ser menores a 0");
            if(this.zona < 0) return toastr.error("La Zona de Supervisión no pueden ser menores a 0");
            if(this.semana < 0) return toastr.error("El valor de Semana debe ser mayor a 0");
            if(this.smn != "") if(this.smn.length > 10) return toastr.error("La clave cliente SMN debe tener máximo 10 caracteres");
            if(this.factor != "") if(this.factor < 0 || this.factor > 1) return toastr.error("El Factor debe ser un número entre 0 y 1");
            if(this.factor != "") this.factor = parseFloat(this.factor).toFixed(4);
            if(!this.tipoTienda.selected) this.tipoTienda.selected = "";
            if(!this.pedidosAutom) this.diaPedido.selected = "0";
            if(!this.diaPedido.selected) this.diaPedido = "0";

            let th = this;
            let post_data = {
                TRAZON: this.razon,
                TNOMBRE: this.nombre,
                TRFC: this.rfc,
                TDIR: this.calle + " " + this.numero + " " + this.colonia + " " + this.estado + " " + this.CP,
                TDIAS: this.dInv,
                TCLIENTESMN: this.smn,
                TTELS : this.tels,
                TEMAIL: this.email,
                TGTE : this.gerente,
                TSUB: this.subgerente,
                TPEDIDOCENTRALIZADO : this.pedidosAutom ? '1' : '0',
                TCONTROLPAGOSYBANCOS : this.controlPagos ? '1' : '0',
                TTAMANOTIPO : this.tipoTienda.selected,
                TDPEDIDO: this.diaPedido.selected,
                TFACTOR : this.factor != "" ? this.factor : "0.0000",
                TDATOSARRENDADOR: this.activo ? '1' : '0',
                TFRENTE: this.semana,
                TPRODASURTIR: this.franquicia ? '1' : '0',
                USERID: this.userid,
                //No se utilizan aún, declarados para que no aparezca null:
                TFAX : this.fax,
                ZPCLAVE: this.zonaPrecios,
                ZIEClave: this.zonaIVA,
                TALMACEN: this.almacen,
                TINICIOCONTRATO: this.inicioContrato,
                TMODIFICACIONCONTRATO: this.modContrato,
                TFINCONTRATO: this.finContrato,
                TULTENVIODATOS: this.ultEnvio,
                TMETROS2: this.metros2,
                TFONDO: this.fondo,
                TRENTA: this.renta,
                TPEDIDOFLETE: this.pedidoFlete,
                TDIRECTORIO: this.directorio,
                TNCRLINEA1: this.razon,
                TNCRLINEA2: this.calle + " " +this.numero,
                TNCRLINEA3: this.colonia,
                TNCRLINEA4: this.estado,
                TNCRLINEA5: this.CP + " " + this.rfc,
                TPUBLISHER: this.publisher,
                TEtiqLinea: this.etiqLinea,
                TEtiqLineaGR: this.etiqLineaGR,
                TNCRVendFlag: this.vendFlag,
                TNCRMaqFlag1: this.maqFlag1,
                TNCRMaqFlag2: this.maqFlag2,
                TNCRMaqFlag3: this.maqFlag3,
                TFMAX: this.max,
                TFMIN: this.min,

                //PARA FTIENDAS_EXT
                SINT1 : this.sint1,
                SINT2 : this.sint2,
                SINT3 : this.sint3,
                SINT4 : this.dInvP,
                SINT5 : this.sint5,
                INT1 : this.zona,
                INT2 : this.int2,
                INT3 : this.int3,
                INT4 : this.int4,
                INT5 : this.int5,
                NUM1 : this.num1,
                NUM2 : this.num2,
                NUM3 : this.num3,
                //DATE1 : this.date1,
                DATE2 : this.date2,
                DATE3 : this.date3,
                DEC1: this.dec1,
                DEC2: this.dec2,
                DEC3: this.dec3,
                VCH1 : this.nombreReportes,
                VCH2 : this.segmento,
                VCH3 : this.vch3,
                VCH4 : this.vch4,
                VCH5 : this.vch5,
            }

            axios.post(GLOBAL_APISERVER + '/private/supersoya/tienda/', post_data
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Tienda guardada",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
                            }
                        })
                    }
                    else{
                        toastr.error(response.data.message);
                    }
                })
                .catch(function(error){
                    console.log(error);
                });
        },/*
        editar_proveedor: function(opcion) {
            if(!this.clave) return toastr.error("Agrega el campo Clave");
            let th = this;
            let put_data = {
                ID: this.id_modulo,
                NOMBRE: this.nombre,
                KEY: this.key,
                ICONO_V2: this.icono_v2,
                DESCRIPCION: this.descripcion,
                ORDEN: this.orden

            }
            axios.put(GLOBAL_APISERVER + '/private/superadmin/modulo/', put_data
                ).then(function(response) {
                    if(response.data.response === "success"){
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Proveedor Actualizado",
                            icon: "success",
                            comfirmButtonText: "Ok"
                        }).then(result => {
                            if (result.isConfirmed) {
                                th.opciones(opcion);
                            }else{
                                th.opciones(opcion);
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
        },*/
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_modulo(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=supersoya-tienda&menu=supersoya-tienda"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=supersoya-tiendas&menu=supersoya-tiendas"; }
        },
        mostrar_tipo_tienda: function() {
            let th = this;
            this.tipo_tienda = [
                {
                    "TIPO": "A",
                },
                {
                    "TIPO": "B",
                },
                {
                    "TIPO": "C",
                },
                {
                    "TIPO": "D",
                }
            ];            
            this.$nextTick(() => {
                $('#select_tipo_tienda').select2({
                    placeholder: "Elige un tipo de tienda"
                });
                $('#select_tipo_tienda').on("change", function (e) { 
                    th.tipoTienda.selected = $(this).val();
                });
            })
        },
        mostrar_dia: function() {
            let th = this;
            this.dias = [
                {"NUMERO": "1", "NOMBRE": "LUNES"},
                {"NUMERO": "2", "NOMBRE": "MARTES"},
                {"NUMERO": "3", "NOMBRE": "MIÉRCOLES"},
                {"NUMERO": "4", "NOMBRE": "JUEVES"},
                {"NUMERO": "5", "NOMBRE": "VIERNES"},
                {"NUMERO": "6", "NOMBRE": "SÁBADO"},
                {"NUMERO": "7", "NOMBRE": "DOMINGO"}
            ];            
            this.$nextTick(() => {
                $('#select_dia_pedido').select2({
                    placeholder: "Elige un día"
                });
                $('#select_dia_pedido').on("change", function (e) { 
                    th.diaPedido.selected = $(this).val();
                });
            })
        },
        on_change_dia_pedido: function() {
            if (!this.pedidosAutom) {
                $('#diaPed').hide();
            } else {
                $('#diaPed').show();
            }
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});