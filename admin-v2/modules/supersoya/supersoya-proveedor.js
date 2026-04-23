axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

var app = new Vue({
    el: '#vue-content',
    data: {
        ID:"",
        vistaNuevoProveedor: true,
        clave: "",
        razon: "",
        direccion: "",
        inactivar : false,
        //fax: "",
        tel1 : "",
        tel2: "",
        tel3: "",
        atencion: "",
        activo: false,
        fechaI: "",
        plazo: "",
        //desc1 : "",
        //desc2: "",
        //desc3: "",
        nombre: "",
        rfc : "",
        fechaU: "",
        email: "",
        emailp: "",//vch_2 en ext2
        tiempoEntrega: "",
        notas: "",
        detenerpago : false,
        motivo : "",
        tipoDistribucion: {selected: ''},
        almacen: {selected: ''},
        id_almacen : null,
        nombre_almacen: "",
        liquida : false,
        //no se utilizan aún en la vista
        userid : "1",
        //para fproveedores_ext, 
        emailv: "",
        banco: "",
        cuenta: "",
        clabe: "",
        cuentacont : "",
        vigencia : "",
        tipoMoneda: {selected: ''},
        fragil: false,
        poliza: false,
        //para fproveedores_ext para que no aparezca null
        int1 : "",
        int2 : "",
        int3 : "",
        int4 : "",
        int5 : "",
        num1 : "",
        num2 : "",
        num3 : "",
        date1 : "",
        date2 : "",
        date3 : "",
        dec1: "",
        dec2: "",
        dec3: "",
        vch1 : "",
        vch2 : "",
        vch3 : "",
        vch4 : "",
        vch5 : "",
        opciones_tipo_distr: [],
        almacenes: [],
        proveedor: 0,
        distribuidor: 0,
        pclaves: {},
        provedores: [],
        comforanea: "",
        comlocal: "",
        productos: [],
        existenVentas: false,
        checkFiltro: 'unidad',
        vistas: []
    },
    async mounted () {
        // Valida si hay un Id
       await this.obtener_provedores();
        let th = this;
        if(id_proveedor) {
            this.id_proveedor = id_proveedor;
            this.vistaNuevoProveedor = false;
           await this.obtener_proveedor();
        }
        this.mostrar_almacenes();
       
        this.$nextTick(() => {
            $('#select_provedores').select2({
                placeholder: "Clic para elegir",
            });
            $('#select_provedores').on("change", function (e) { 
                th.pclaves = $(this).val();
                console.log(th.pclaves);
            });
        });
        $('#motivo').hide();
        this.cambiarNombreTitulo();
    },
    methods: {
        on_change: function() {
            let th = this;
            this.$nextTick(() => {
                $('#select_provedores').select2({
                    placeholder: "Clic para elegir",
                });
                $('#select_provedores').on("change", function (e) { 
                    th.pclaves = $(this).val();
                    console.log(th.pclaves);
                });
            });
        }, 
        obtener_proveedor: function() {
            let th = this;
            axios
            .get(
                GLOBAL_APISERVER + '/private/supersoya/proveedor/?id_proveedor=' + this.id_proveedor)
            .then(response => {

                console.log(response);
                let data = response.data.data;
                let extension2 = response.data.data.ext2;
                this.emailp = extension2.vch_3;
                this.ID = data.ID;
                this.proveedor = data.PROVEEDOR == 1 ? true : false;
                this.distribuidor = data.DISTRIBUIDOR == 1 ? true : false;
                this.pclaves = data.PROVEEDOR_ID;
                this.comlocal = data.LOCAL;
                this.comforanea = data.FORANEO;
                this.clave = this.id_proveedor;
                console.log(this.clave);
                this.razon  = data.PRAZON;
                this.direccion =data.PDIR;
                //this.fax = data.PFAX;
                this.tel1 = data.PTEL1;
                this.tel2 = data.PTEL2;
                this.tel3 = data.PTEL3;
                this.atencion = data.PATENCION;
                this.activo = data.PACTIVO ;
                this.fechaI = data.PFECHAINICIO;
                this.plazo = data.PPLAZO;
                //this.desc1 = data.PDESC1;
                //this.desc2 = data.PDESC2;
                //this.desc3 = data.PDESC3;
                this.nombre = data.PNOMBRE;
                this.tipoDistribucion.selected = data.PSURTE;
                this.rfc = data.PRFC;
                this.fechaU = data.PFECHAULTREVICION;
                this.notas = data.PNOTAS;
                this.email = data.PEMAIL;
                this.emailv = data.vch_1;
                this.detenerpago = parseInt(data.PDETENERPAGO);
                this.motivo = data.PMOTIVONOPAGO;
                this.tiempoEntrega = data.PTIEMPOENT;
                this.almacen.selected = data.PFAXESTADISTICAS;
                this.id_almacen = data.PFAXESTADISTICAS;
                this.liquida = data.PTIEMPOENTR == "1" ? true : false;
                

                this.userid = data.USERID;
                //PARAFPROVEEDORES_EXT
                this.banco = data.vch_2;
                this.cuenta = data.vch_3;
                this.clabe = data.vch_4;
                this.tipoMoneda.selected = data.sint_1;
                this.vigencia = data.sint_2 == "1" ? true : false;
                this.inactivar = data. sint_3 == "1" ? true : false;
                this.poliza = data.sint_4 == "1" ? true : false;
                this.fragil = data.sint_5 == "1" ? true : false;
                //Paraquenoaparezcanull
                this.int1;
                this.int2;
                this.int3;
                this.int4;
                this.int5;
                this.num1;
                this.num2;
                this.num3;
                this.date1;
                this.date2;
                this.date3;
                this.dec1;
                this.dec2;
                this.dec3;
                this.$nextTick(() => {
                    $('#select_provedores').select2({
                        placeholder: "Elige un provedor",
                    });
                    $('#select_provedores').on("change", function (e) { 
                        th.pclaves = $(this).val();
                        console.log(th.pclaves);
                    });
                });
                if(this.id_almacen >= 1000){
                    this.obtener_info_almacen();
                }

            })
            .catch(function (error) {
                console.log(error);
            });
            
        },
        obtener_info_almacen: async function(){
            let th = this;
            let params = { id_tienda: this.id_almacen };
            await axios
                .get(GLOBAL_APISERVER + '/private/supersoya/tienda/', {params})
                .then(response => {
                    let { data: tienda = {} } = response.data;
                    this.nombre_almacen = tienda.NOMBRE_TIENDA;
                }).
                catch(error => {
                    console.log(error);
                });
        },
        obtener_provedores : function(){
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/proveedores/')
                .then(response => {
                    //console.log(response.data);
                    th.provedores = response.data.data;
                    //console.log(th.provedores);
                }).
                catch(error => {
                    console.log(error);
                });
        },
        guardar_proveedor: async function(opcion) {
            if(!this.clave) return toastr.error("Agrega el campo Clave");
            if(this.clave > 2147483647) return toastr.error("La clave no puede ser mayor a 2147483647");
            if(this.clave < 1) return toastr.error("La clave debe ser mayor a 1");
            if(this.plazo != "") if(this.plazo.length > 4) return toastr.error("Plazo debe tener máximo 4 números");
            if(this.tiempoEntrega != "") if(this.tiempoEntrega.length > 6) return toastr.error("Tiempo de Entrega debe tener máximo 6 números");
            if(this.cuenta != "") if(this.cuenta.length > 40) return toastr.error("Límites excedidos para Cuenta (40 dígitos)");
            if(this.clabe != "") if(this.clabe.length > 40) return toastr.error("Límites excedidos para Clabe (40 dígitos)");
            if(this.cuentacont != "") if(this.cuentacont.length > 40) return toastr.error("Límites excedidos para Cuenta contable (40 dígitos)");
            if(this.cuenta < 0) return toastr.error("La Cuenta no puede ser negativa");
            if(this.clabe < 0) return toastr.error("La Clabe no puede ser negativa");
            if(this.plazo > 127) return toastr.error("El Plazo no puede ser mayor a 127");
            if(this.plazo < 0) return toastr.error("El Plazo no puede ser menor a 0");
            if(this.tiempoEntrega > 32767) return toastr.error("El Tiempo de Entrega no puede ser mayor a 32767");
            if(this.tiempoEntrega < 0) return toastr.error("El Tiempo de Entrega no puede ser menor a 0");
            if(this.vigencia > 999999) return toastr.error("La vigencia no pueden ser mayor a 999999");
            if(this.vigencia < 0) return toastr.error("La vigencia no puede ser menor a 0");
            if(!this.tipoDistribucion.selected) this.tipoDistribucion == "";
            if(!this.almacen.selected) this.almacen == "";
            if(!this.tipoMoneda.selected) this.tipoMoneda == "1";
            if(!this.distribuidor) this.pclaves = {};

            let th = this;
            let post_data = {
                PCLAVE: this.clave,
                PRAZON: this.razon,
                PDIR: this.direccion,
                //PFAX: this.fax,
                PTEL1: this.tel1,
                PTEL2: this.tel2,
                PTEL3: this.tel3,
                PATENCION: this.atencion,
                PACTIVO: this.activo ? '1' : '0',
                PFECHAINICIO: this.fechaI,
                PPLAZO: this.plazo,
                PNOMBRE: this.nombre,
                PSURTE : this.tipoDistribucion.selected,
                PRFC: this.rfc,
                PFECHAULTREVICION: this.fechaU,
                PNOTAS : this.notas,
                PEMAIL: this.email,
                PDETENERPAGO : this.detenerpago ? '1': '0',
                PMOTIVONOPAGO : this.motivo,
                PTIEMPOENT: this.tiempoEntrega,
                PFAXESTADISTICAS: this.almacen.selected,
                TIEMPOENTRR : this.liquida ? '1' : '0',
                PCLAVES:this.pclaves, 
                proveedor: this.proveedor,
                distribuidor: this.distribuidor,
                USERID : this.userid,
                //PARA FPROVEEDORES_EXT
                EMAIL_PAGO: this.emailp,
                VCH1: this.emailv,
                VCH2: this.banco,
                VCH3: this.cuenta,
                VCH4: this.clabe,
                VCH5: this.vch_5,
                SINT1 : this.tipoMoneda.selected,
                SINT2: this.vigencia,
                SINT3: this.inactivar ? '1' : '0',
                SINT4 : this.poliza ? '1' : '0',
                SINT5 : this.fragil ? '1' : '0',
                //Para que no aparezca null
                INT1 : this.int1,
                INT2 : this.int2,
                INT3 : this.int3,
                INT4 : this.int4,
                INT5 : this.int5,
                NUM1 : this.num1,
                NUM2 : this.num2,
                NUM3 : this.num3,
                DATE1 : this.date1,
                DATE2 : this.date2,
                DATE3 : this.date3,
                DEC1: this.dec1,
                DEC2: this.dec2,
                DEC3: this.dec3,
                VCH1 : this.vch1,
                VCH2 : this.vch2,
                VCH3 : this.vch3,
                VCH4 : this.vch4,
                VCH5 : this.vch5,
            }
            axios.post(GLOBAL_APISERVER + '/private/supersoya/proveedor/', post_data
                ).then(function(response) {
                    if (response.data.response == "success") {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Proveedor guardado",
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
        },
        editar_proveedor: function(opcion) {
            if(!this.clave) return toastr.error("Agrega el campo Clave");
            if(this.clave > 2147483647) return toastr.error("La clave no puede ser mayor a 2147483647");
            if(this.clave < 1) return toastr.error("La clave debe ser mayor a 1");
            if(this.plazo != "") if(this.plazo.length > 4) return toastr.error("Plazo debe tener máximo 4 números");
            if(this.tiempoEntrega != "") if(this.tiempoEntrega.length > 6) return toastr.error("Tiempo de Entrega debe tener máximo 6 números");
            if(!this.distribuidor) this.pclaves = {};
            
            let th = this;
            let post_data = {
                ID: this.id,
                PCLAVE: this.clave,
                PRAZON: this.razon,
                PDIR: this.direccion,
                //PFAX: this.fax,
                PTEL1: this.tel1,
                PTEL2: this.tel2,
                PTEL3: this.tel3,
                PATENCION: this.atencion,
                PACTIVO: this.activo ? '1' : '0',
                PFECHAINICIO: this.fechaI,
                PPLAZO: this.plazo,
                PNOMBRE: this.nombre,
                PSURTE : this.tipoDistribucion.selected,
                PRFC: this.rfc,
                PFECHAULTREVICION: this.fechaU,
                PNOTAS : this.notas,
                PEMAIL: this.email,
                
                PDETENERPAGO : this.detenerpago ? '1': '0',
                PMOTIVONOPAGO : this.motivo,
                PTIEMPOENT: this.tiempoEntrega,
                PFAXESTADISTICAS: this.almacen.selected,
                TIEMPOENTRR : this.liquida ? '1' : '0',
                
                //De la BD no se utilizan:
                //PFAXPED
                //PDDESC1
                //PDDESC2
                //PDDESC3

                //No se utilizan aún en la vista:
                USERID : this.userid,
                //PARA FPROVEEDORES_EXT
                EMAIL_PAGO: this.emailp,
                VCH1: this.emailv,
                VCH2: this.banco,
                VCH3: this.cuenta,
                VCH4: this.clabe,
                VCH5: this.cuentacont,
                SINT1 : this.tipoMoneda.selected,
                SINT2: this.vigencia,
                SINT3: this.inactivar ? '1' : '0',
                SINT4 : this.poliza ? '1' : '0',
                SINT5 : this.fragil ? '1' : '0',
                FORANEO: this.comforanea,
                LOCAL: this.comlocal,
                PCLAVES:this.pclaves, 
                proveedor: this.proveedor,
                distribuidor: this.distribuidor,
                //Para que no aparezca null
                INT1 : this.int1,
                INT2 : this.int2,
                INT3 : this.int3,
                INT4 : this.int4,
                INT5 : this.int5,
                NUM1 : this.num1,
                NUM2 : this.num2,
                NUM3 : this.num3,
                DATE1 : this.date1,
                DATE2 : this.date2,
                DATE3 : this.date3,
                DEC1: this.dec1,
                DEC2: this.dec2,
                DEC3: this.dec3,
                VCH1 : this.vch1,
                VCH2 : this.vch2,
                VCH3 : this.vch3,
                VCH4 : this.vch4,
                VCH5 : this.vch5,
            };
            console.log(post_data);
            axios.put(GLOBAL_APISERVER + '/private/supersoya/proveedor/', post_data
            ).then(function(response) {
                console.log(response);
                if (response.data.response == "success") {
                    
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Proveedor guardado",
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
        },
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) { return this.obtener_proveedor(); }
            
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=supersoya-proveedor&menu=supersoya-proveedor"; }
        
            //Guardar/Actualizar y Salir
            if(opcion === 3) { location.href ="./?view=supersoya-proveedores&menu=supersoya-proveedores"; }
        },
        mostrar_almacenes: function() {
            let th = this;
            axios
                .get( GLOBAL_APISERVER + "/private/supersoya/almacenes/")
                .then(response => {
                    if(response.data.response === "error") return;
                    this.almacenes = response.data.data;
                    this.$nextTick(() => {
                        $('#select_almacen').select2({
                            placeholder: "Elige un almacén"
                        });
                        $('#select_almacen').on("change", function (e) { 
                            th.almacen.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }
});