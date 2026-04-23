axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
	el: '#vue-content',
    data: {
        tclave,
        tienda: {},
        tipoTienda: {selected: ''},
        diaPedido: {selected: ''},
        activo: false,
        franquicia: false,
        controlPagos: false,
        pedidosAutom: false,
        tipo_tienda: [],
        dias: [],
        diabd: "",
        vistas: []
    },
    mounted: async function() {
        let th = this; 

        if(tclave) {
        this.tienda.TCLAVE = tclave;               	
        }        
        this.obtener_tienda();
        this.mostrar_tipo_tienda();
        this.mostrar_dia();
        this.cambiarNombreTitulo();
    },
    methods: {
        obtener_tienda: function() {
        	axios
                .get(GLOBAL_APISERVER + '/private/supersoya/tienda/tclave/?tclave=' + this.tienda.TCLAVE)
                .then(response => {
                    this.tienda = response.data.data;
                    if(this.tienda.TDATOSARRENDADOR>0) {this.activo = true;}
                    if(this.tienda.TPRODASURTIR>0) {this.franquicia = true;}
                    if(this.tienda.TPEDIDOCENTRALIZADO>0) {this.pedidosAutom = true;}
                    if(this.tienda.TCONTROLPAGOSYBANCOS>0) {this.controlPagos = true;}
                    this.diaPedido.selected = this.tienda.TDPEDIDO;
                    this.tipoTienda.selected = this.tienda.TTAMANOTIPO;
                    switch(this.tienda.TDPEDIDO){
                        case '1':
                        this.diabd="Lunes";
                        break;
                        case '2':
                        this.diabd="Martes";
                        break;
                        case '3':
                        this.diabd="Miércoles";
                        break;
                        case '4':
                        this.diabd="Jueves";
                        break;
                        case '5':
                        this.diabd="Viernes";
                        break;
                        case '6':
                        this.diabd="Sábado";
                        break; 
                        case '7':
                        this.diabd="Domingo";
                        break;                                                                                                                      
                    }
                    if(this.tienda.TDPEDIDO){
                    this.$nextTick(() => {
                    $('#select_dia_pedido').select2({
                        placeholder: "El día seleccionado previamente es "+this.diabd
                    });
                    })}
                    if(this.tienda.TTAMANOTIPO){
                    this.$nextTick(() => {
                    $('#select_tipo_tienda').select2({
                        placeholder: "El tipo de tienda seleccionao previamente es "+this.tienda.TTAMANOTIPO
                    });
                    })}
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        actualizar_tienda: function(){
            if(!this.tienda.TRAZON) return toastr.error("Agrega la razon de la tienda");            
            if(!this.tienda.TNOMBRE) return toastr.error("Agrega el nombre de la tienda");
            if(!this.tienda.TRFC) return toastr.error("Agrega el RFC de la tienda");
            if(!this.tienda.vch_1) return toastr.error("Agrega el nombre para reportes de la tienda");
            if(!this.tienda.TCLIENTESMN) return toastr.error("Agrega clave cliente SMN de la tienda");
            if(!this.tienda.TDIR) return toastr.error("Agrega la dirección de la tienda");
            if(!this.tienda.int_1) return toastr.error("Agrega la zona de supervisión de la tienda");
            if(!this.tienda.TDIAS) return toastr.error("Agrega días de inventario de la tienda");
            if(!this.tienda.sint_4) return toastr.error("Agrega días de inventario (Perecederos) de la tienda");
            if(!this.tienda.TTELS) return toastr.error("Agrega el telefono de la tienda");
            if(!this.tienda.TEMAIL) return toastr.error("Agrega el e-mail de la tienda");
            if(!this.tienda.TGTE) return toastr.error("Agrega gerente de la tienda"); 
            if(!this.tienda.TSUB) return toastr.error("Agrega subgerente de la tienda"); 
            if(!this.tienda.TFRENTE) return toastr.error("Agrega semana de la tienda"); 
            if(!this.tienda.TFACTOR) return toastr.error("Agrega factor de la tienda"); 
            if(!this.tienda.vch_2) return toastr.error("Agrega segmento contable de la tienda"); 
            if(!this.tipoTienda.selected) this.tipoTienda.selected = "";
            if(!this.pedidosAutom) this.diaPedido.selected = "0";
            if(!this.diaPedido.selected) this.diaPedido = "0";
            let th = this;
            let post_data = {
                TCLAVE: this.tienda.TCLAVE,
                TRAZON: this.tienda.TRAZON,
                TNOMBRE: this.tienda.TNOMBRE,
                TRFC: this.tienda.TRFC,
                vch_1: this.tienda.vch_1,
                TCLIENTESMN: this.tienda.TCLIENTESMN,
                TDIR: this.tienda.TDIR,
                int_1: this.tienda.int_1,
                TDIAS: this.tienda.TDIAS,
                sint_4: this.tienda.sint_4,
                TTELS: this.tienda.TTELS,
                TEMAIL: this.tienda.TEMAIL,
                TGTE: this.tienda.TGTE,
                TSUB: this.tienda.TSUB,
                TFRENTE: this.tienda.TFRENTE,
                TFACTOR: this.tienda.TFACTOR,
                vch_2: this.tienda.vch_2,
                TDATOSARRENDADOR: this.activo ? '1' : '0',      
                TPRODASURTIR: this.franquicia ? '1' : '0',  
                TCONTROLPAGOSYBANCOS : this.controlPagos ? '1' : '0',
                TPEDIDOCENTRALIZADO : this.pedidosAutom ? '1' : '0', 
                TTAMANOTIPO : this.tipoTienda.selected, 
                TDPEDIDO: this.diaPedido.selected,      
            };
            axios.put(GLOBAL_APISERVER + '/private/supersoya/tienda/update/', post_data
            ).then(function(response) {
                console.log(response);
                if (response.data.response == "success") {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Tienda actualizada",
                        icon: "success",
                        comfirmButtonText: "Ok"
                    }).then(result => {
                        location.reload();
                    })
                }
                else{
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
            });
        },
        mostrar_tipo_tienda: function() {
            let th = this;
            this.tipo_tienda = [
                {"TIPO": "A",},
                {"TIPO": "B",},
                {"TIPO": "C",},
                {"TIPO": "D",}
            ];   
            
            this.$nextTick(() => {
                $('#select_dia_pedido').select2({
                    placeholder: "No hay un dato guardado previamente"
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
                $('#select_tipo_tienda').select2({
                    placeholder: "No hay un dato guardado previamente"
                });
                $('#select_dia_pedido').on("change", function (e) { 
                    th.diaPedido.selected = $(this).val();
                });
            })
        },
        on_change_dia_pedido: function() {
            if (this.pedidosAutom==true) {
                $('#diaPed').show();
            } else {
                $('#diaPed').hide();
            }
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});
