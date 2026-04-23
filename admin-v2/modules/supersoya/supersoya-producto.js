axios.defaults.headers.common['token'] = GLOBAL_TOKEN; 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; 

var app = new Vue({
    el: '#vue-content',
    data: {
        producto: {},
        proveedores: [],
        grupos: [],
        lineas: [],
        tiendas: [],
        vistaNuevoproducto: true,
        id: null,
        iclave : null,
        
        margen: "",
        ID: "",
        ICODIGOBARRAS: "",
        ICB: "",
        IDESC: "",
        INOMREGIST: "",
        ICLAVEPROV: "",
        IINFO: "",
        IUNIDAD: "",
        IV_CLAVE: false,
        IE_CLAVE: false,
        grupo: {selected: ''},
        GRUPO: "",
        linea: {selected: ''},
        LINEA: "",
        proveedor: {selected: ''},
        PROVEEDOR: "",
        IDESCVENTA: "",
        ICOSTO: "",
        ICOSTONETO: "",
        IVENTA: "",
        IVENTANETO: "",
        IVENTAS: "",
        ICOSTOANT: "",
        costo_anterior: "",
        IVENTAANT: "",
        venta_anterior: "",
        IACTIVO: false,
        INOSURTESMN: false,
        ITRASBARRA: false,
        IBARRA: false,
        IPEDMANUAL: false,
        ITECLA: "",
        IEMPAQUE: "",
        IMAX: "",
        IMIN: "",
        tienda: {selected: ''},
        TIENDA: "",

        vch_3: "",
        vch_4: "",
        date_1: "",
        date_2: "",
        reload: 0,
        editor: "",
        //info: "",
        vistas: []
    },
    mounted: async function () {
       let th = this;
        if(id){
            this.id = id;
            this.iclave = id;
            await this.obtener_producto();
            this.vistaNuevoproducto = false;
        }
        await this.obtener_proveedores();
        await this.obtener_grupos();
        await this.obtener_lineas();
        await this.mostrar_tipo_tienda();
        document.getElementById('select_linea').disabled = true;
        this.cambiarNombreTitulo();
    },
    updated: function(){
        this.reload += 1
        if(this.reload == 2){
            let txt = document.getElementById(`txtarea`);
            ClassicEditor.create(txt).then(editor => {this.IINFO.editor = editor; this.editor = editor;}).catch(error => {console.log(error);});
        }
    },
    methods: {
        obtener_producto: async function () {
            let th = this;
            await axios
                .get(GLOBAL_APISERVER + '/private/supersoya/datos_producto/?ICLAVE=' + id)
                .then(response => {
                    th.producto = response.data.data[0];
                    //this.ICLAVE = th.producto.ICLAVE;
                    this.ID = th.id;
                    this.ICODIGOBARRAS = th.producto.ICODIGOBARRAS;
                    // this.ICB = th.producto.ICB;
                    this.IDESC = th.producto.IDESC;
                    this.INOMREGIST = th.producto.INOMREGIST;
                    this.ICLAVEPROV = th.producto.ICLAVEPROV.length < 1 ? 'Sin Clave' : th.producto.ICLAVEPROV;
                    this.IINFO = th.producto.IINFO;
                    this.IUNIDAD = th.producto.IUNIDAD;
                    this.IV_CLAVE = (th.producto.IV_CLAVE > 0) ? true : false;
                    this.IE_CLAVE = (th.producto.IE_CLAVE > 0) ? true : false;
                    this.GRUPO = th.producto.GCLAVE;
                    this.LINEA = th.producto.LCLAVE;
                    this.PROVEEDOR = th.producto.PCLAVE;
                    this.IDESCVENTA = th.producto.IDESCVENTA;
                    this.ICOSTO = th.producto.ICOSTO;
                    this.ICOSTONETO = th.producto.ICOSTONETO;
                    this.IVENTA = th.producto.IVENTA;
                    this.IVENTANETO = th.producto.IVENTANETO;
                    this.IVENTAS = th.producto.IVENTAS;
                    this.ICOSTOANT = th.producto.ICOSTOANT;
                    this.costo_anterior = th.producto.ICOSTO;
                    this.IVENTAANT = th.producto.IVENTAANT;
                    this.venta_anterior = this.producto.IVENTA;
                    this.IACTIVO = (th.producto.IACTIVO == 1) ? true : false;
                    this.INOSURTESMN = (th.producto.INOSURTESMN == 1) ? false : true;
                    this.ITRASBARRA = (th.producto.ITRASBARRA == 1) ? true : false;
                    this.IBARRA = (th.producto.IBARRA == 1) ? true : false;
                    this.IPEDMANUAL = (th.producto.IPEDMANUAL == 1) ? true : false;
                    this.ITECLA = th.producto.ITECLA;
                    this.IEMPAQUE = th.producto.IEMPAQUE;
                    this.IMAX = th.producto.IMAX;
                    this.IMIN = th.producto.IMIN; 
                    this.TIENDA = th.producto.ITIPOTIENDA;
                    let margen2 = parseFloat((this.IVENTA - this.ICOSTO) / this.IVENTA * 100).toFixed('2');
                    let porc = "%"
                    this.margen = margen2.valueOf().concat(porc);
                }).
                catch(error => {
                    console.log(error);
                });
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/datos_producto_extension/?ICLAVE=' + id)
                .then(response => {
                    th.producto = response.data.data[0];
                    this.vch_3 = th.producto.vch_3;
                    this.vch_4 = th.producto.vch_4;
                    this.date_1 = th.producto.date_1;
                    this.date_2 = th.producto.date_2;
                    this.ICB = th.producto.vch_2;
                }).
                catch(error => {
                    console.log(error);
                });
        },
        obtener_margen: async function(){
            let venta = parseFloat(this.IVENTA).toFixed('4');
            let costo = parseFloat(this.ICOSTO).toFixed('4');
            //this.margen = parseFloat(venta * 100 / costo - 100).toFixed('2');
            let margen2 = parseFloat((venta-costo)/venta*100).toFixed('2');
            let porc = "%"
            this.margen = margen2.valueOf().concat(porc);
        },
        obtener_proveedores : function(){
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/proveedores2/')
                .then(response => {
                    if(response.data.response === "error") return;
                    this.proveedores = response.data.data;
                    this.$nextTick(() => {
                        $('#select_proveedor').select2({
                            placeholder: "Elige un proveedor"
                        });
                        $('#select_proveedor').on("change", function (e) { 
                            th.proveedor.selected = $(this).val();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_grupos : function(){
            let th = this;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/grupos/')
                .then(response => {
                    if(response.data.response === "error") return;
                    this.grupos = response.data.data;
                    this.$nextTick(() => {
                        $('#select_grupo').select2({
                            placeholder: "Elige un grupo"
                        });
                        $('#select_grupo').on("change", function (e) { 
                            th.grupo.selected = $(this).val();
                            document.getElementById('select_linea').disabled = false;
                            th.obtener_lineas();
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        obtener_lineas : function(){
            let th = this;
            th.id = this.grupo.selected;
            axios
                .get(GLOBAL_APISERVER + '/private/supersoya/lineas/?id='+th.id)
                .then(response => {
                    if(response.data.response === "error") return;
                    this.lineas = response.data.data;
                    this.$nextTick(() => {
                        $('#select_linea').select2({
                            placeholder: "Elige una línea"
                        });
                        $('#select_linea').on("change", function (e) { 
                            th.linea.selected = $(this).val();
                            document.getElementById('select_linea').disabled = false;
                        });
                    })
                })
                .catch(error => {
                    console.log(error);
                })
        },
        mostrar_tipo_tienda: function() {
            let th = this;
            this.tiendas = [
                {
                    "NUMERO": "1",
                    "TIPO": "A"
                },
                {
                    "NUMERO": "2",
                    "TIPO": "B"
                },
                {
                    "NUMERO": "3",
                    "TIPO": "C"
                },
                {
                    "NUMERO": "4",
                    "TIPO": "D"
                }
            ];            
            this.$nextTick(() => {
                $('#select_tipo_tienda').select2({
                    placeholder: "Elige un tipo"
                });
                $('#select_tipo_tienda').on("change", function (e) { 
                    th.tienda.selected = $(this).val();
                });
            })
        },
        actualizar_producto: function (opcion) {
            let th = this;
            let editor = this.editor;
            if(this.IDESCVENTA != "") if(this.IDESCVENTA < 0 || this.IDESCVENTA > 1) return toastr.error("El Descuento en la Venta debe ser mayor a 0 y menor a 1");
            if(this.IDESCVENTA != "") this.IDESCVENTA = parseFloat(this.IDESCVENTA).toFixed(4);
            if(this.ICOSTONETO != "") this.ICOSTONETO = parseFloat(this.ICOSTONETO).toFixed(2);
            if(this.IVENTANETO != "") this.IVENTANETO = parseFloat(this.IVENTANETO).toFixed(2);
            if(this.ICOSTO != "") this.ICOSTO = parseFloat(this.ICOSTO).toFixed(2);
            if(this.IVENTA != "") this.IVENTA = parseFloat(this.IVENTA).toFixed(2);
            if(this.IVENTAS != "") this.IVENTAS = parseFloat(this.IVENTAS).toFixed(2);
            if(!this.grupo.selected) return toastr.error("Elige un Grupo por favor");
            if(!this.linea.selected) return toastr.error("Elige una Línea por favor");
            if(!this.proveedor.selected) return toastr.error("Elige un Proveedor por favor");
            if(this.venta_anterior != this.IVENTA) this.IVENTAANT = this.venta_anterior;
            if(this.costo_anterior != this.ICOSTO) this.ICOSTOANT = this.costo_anterior;

            put_data = {
                ICLAVE: id,
                ICODIGOBARRAS: this.ICODIGOBARRAS,
                ICB: this.ICB,
                IDESC: this.IDESC,
                INOMREGIST: this.INOMREGIST,
                ICLAVEPROV: this.ICLAVEPROV != 'Sin clave' ? this.ICLAVEPROV : '',
                IINFO: editor.getData(),
                IUNIDAD: this.IUNIDAD,
                IV_CLAVE: this.IV_CLAVE ? '1' : '0',
                IE_CLAVE: this.IE_CLAVE ? '1' : '0',
                GCLAVE: this.grupo.selected,
                LCLAVE: this.linea.selected,
                PCLAVE: this.proveedor.selected,
                IDESCVENTA: this.IDESCVENTA,
                ICOSTO: this.ICOSTO,
                ICOSTONETO: this.ICOSTONETO,
                IVENTA: this.IVENTA,
                IVENTANETO : this.IVENTANETO,
                IVENTAS: this.IVENTAS,
                ICOSTOANT: this.ICOSTOANT,
                IVENTAANT: this.IVENTAANT,
                IACTIVO: this.IACTIVO ? '1' : '0',
                INOSURTESMN: this.INOSURTESMN ? '0' : '1',
                ITRASBARRA: this.ITRASBARRA ? '1' : '0',
                IBARRA: this.IBARRA ? '1' : '0',
                IPEDMANUAL: this.IPEDMANUAL ? '1' : '0',
                ITECLA: this.ITECLA,
                IEMPAQUE: this.IEMPAQUE,
                IMAX: this.IMAX,
                IMIN: this.IMIN,
                ITIPOTIENDA: this.tienda.selected,
        
                vch_3: this.vch_3,
                vch_4: this.vch_4,
                date_1: this.date_1,
                date_2: this.date_2,
            }
            axios
                .put(GLOBAL_APISERVER + '/private/supersoya/producto/', put_data)
                .then(response => {
                    if(response.data.response === "error"){
                        toastr.error("No se actualizó el producto");
                        console.log(response.data.message);
                        
                    } else {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Producto actualizado con éxito",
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
                }).
                catch(error => {
                    console.log(error);
                });
        },
        guardar_producto: function (opcion) { // insertar producto
            let th = this;
            let editor = this.editor;
            this.producto.PCLAVE = this.proveedor.selected; 
            if(this.IDESCVENTA != "") if(this.IDESCVENTA < 0 || this.IDESCVENTA > 1) return toastr.error("El Descuento en la Venta debe ser mayor a 0 y menor a 1");
            if(this.IDESCVENTA != "") this.IDESCVENTA = parseFloat(this.IDESCVENTA).toFixed(4);
            if(this.ICOSTONETO != "") this.ICOSTONETO = parseFloat(this.ICOSTONETO).toFixed(2);
            if(this.IVENTANETO != "") this.IVENTANETO = parseFloat(this.IVENTANETO).toFixed(2);
            if(this.ICOSTO != "") this.ICOSTO = parseFloat(this.ICOSTO).toFixed(2);
            if(this.IVENTA != "") this.IVENTA = parseFloat(this.IVENTA).toFixed(2);
            if(this.IVENTAS != "") this.IVENTAS = parseFloat(this.IVENTAS).toFixed(2);
            if(!this.grupo.selected) return toastr.error("Elige un Grupo por favor");
            if(!this.linea.selected) return toastr.error("Elige una Línea por favor");
            if(!this.proveedor.selected) return toastr.error("Elige un Proveedor por favor");

            post_data = {
                ICODIGOBARRAS: this.ICODIGOBARRAS,
                ICB: this.ICB,
                IDESC: this.IDESC,
                INOMREGIST: this.INOMREGIST,
                ICLAVEPROV: this.ICLAVEPROV,
                IINFO: editor.getData(),
                IUNIDAD: this.IUNIDAD,
                IV_CLAVE: this.IV_CLAVE ? '1' : '0',
                IE_CLAVE: this.IE_CLAVE ? '1' : '0',
                GCLAVE: this.grupo.selected,
                LCLAVE: this.linea.selected,
                PCLAVE: this.proveedor.selected,
                IDESCVENTA: this.IDESCVENTA,
                ICOSTO: this.ICOSTO,
                ICOSTONETO: this.ICOSTONETO,
                IVENTA: this.IVENTA,
                IVENTANETO : this.IVENTANETO,
                IVENTAS: this.IVENTAS,
                IACTIVO: this.IACTIVO ? '1' : '0',
                INOSURTESMN: this.INOSURTESMN ? '0' : '1',
                ITRASBARRA: this.ITRASBARRA ? '1' : '0',
                IBARRA: this.IBARRA ? '1' : '0',
                IPEDMANUAL: this.IPEDMANUAL ? '1' : '0',
                ITECLA: this.ITECLA,
                IEMPAQUE: this.IEMPAQUE,
                IMAX: this.IMAX,
                IMIN: this.IMIN,
                ITIPOTIENDA: this.tienda.selected,
        
                vch_3: this.vch_3,
                vch_4: this.vch_4,
                date_1: this.date_1,
                date_2: this.date_2,
            }
            axios
                .post(GLOBAL_APISERVER + '/private/supersoya/producto/', post_data)
                .then(response => {
                    if(response.data.response === "error"){
                        toastr.error("No se insertó el producto");
                        console.log(response.data.message);
                    } else {
                        Swal.fire({
                            title: "¡Excelente!",
                            text: "Producto insertado con éxito",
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
                }).
                catch(error => {
                    console.log(error);
                });
        },
        opciones(opcion){
            //Actualizar y Seguir
            if(opcion === 1) {  //recargar pagina
              return location.reload(); 
              }
            //Guardar/Actualizar y Agregar Nuevo
            if(opcion === 2) { return location.href ="./?view=supersoya-producto&menu=supersoya-producto"; }
            //Guardar/Actualizar y Salir
            if(opcion === 3) { return location.href ="./?view=supersoya-productos&menu=supersoya-productos"; }    
          },
          cambiarNombreTitulo: function(){
            let modulo = document.getElementById('moduloName').textContent;
            let vista = document.getElementById('vistaNombre').textContent;
            document.title = modulo.trim() +' - '+vista.trim();
        }
    }    
});