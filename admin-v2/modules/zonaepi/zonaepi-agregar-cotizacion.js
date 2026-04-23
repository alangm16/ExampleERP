axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests


var app = new Vue({
    el: '#vue-content',
    data: {
        //Variables requeridas para cualquier formulario
        vistaIsNuevo: true,
        id: null,
        errors_inputs: [],
        //Variables de acuerdo con el formaulario
        band_fecha_fabri: false,
        band_fecha_compra: false,
        band_fecha_cadu: false,
        band_periocidad: false,
        band_moneda: false,
        band_parque: false,
        button_quitar_imagen: false,
        parques: [],
        parque: "",
        proveedores: [],
        proveedor: "",
        dropzone_files_requi: "",
        archivosUp: [],
        numero_items: 1,
        item_extra: 1,
        importe: [],
        arregloArticulos: [],
        cotizacion: [],
        descripcion: [],
        categoria: [],
        cantidad: [],
        precio: [],
        id_articulo: []
    },
    mounted: async function(){
        this.id = id;
        let th = this;
        
        this.dropzone_files_requi = new Dropzone('#dropzone_archivos',{
            url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/', // Set the url for your upload script location
            paramName: "myfile", // The name that will be used to transfer the file
            maxFiles: 10,
            addRemoveLinks: false,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "",
            success : function(file, response) { 
                console.log(response);
                th.archivosUp.push({FILENAME: response.filename, NAME: response.name});
                if(response.response === "success") {
                    KTApp.blockPage({
                      overlayColor: '#000000',
                      state: 'danger',
                      message: 'Por favor Espera...'
                    });
                }else{
                    
                }
                KTApp.unblockPage();
            }
        });
        this.button_quitar_archivo = $('#remove_file_dropzone');
        this.dropzone_files_requi.on("addedfile", function(file) {
            th.button_quitar_archivo.removeClass("d-none");
            th.file_excel_load = true;
        });
        this.obtener_parques();
        this.obtener_proveedores_compras();
        $('#datepicker3').datepicker({
            todayHighlight: true,
            format: 'yyyy-mm-dd',
            autoclose:true,
            orientation: "bottom auto"
        });
        // Se activa el flujo para actualizar un registro exsitente
        if(id) {
            this.vistaIsNuevo = false;
            await this.obtener_cotizacion(id);
        }
        // se activa el flujo para insertar un nuevo registro
        else{
            this.vistaIsNuevo = true;
        }
    },
    methods: {
        download: function(archivoN) {
            // console.log(archivoN, this.repo);
            axios({
                  url: this.repo+"/"+archivoN,
                  method: 'GET',
                  responseType: 'blob'
            })
                  .then((response) => {
                    // console.log(response);
                    const t = response.config.url.split('.');
                    const ts = t[t.length-1];
                    const tipo = response.data.type.split('/');
                    const typed = tipo[1];
                    console.log(typed, ts);
                        const url = window.URL
                              .createObjectURL(new Blob([response.data]));
                        const link = document.createElement('a');
                        link.href = url;
                        link.setAttribute('download', 'archivo_cotización.'+ts);
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                  })
        },
        eliminar_archivo_cotizacion: function (archivo){
            console.log(archivo);
            Swal.fire({
                title: "¡Advertencia!",
                text: "¿Estas seguro de eliminar este archivo?",
                icon: "warning",
                comfirmButtonText: "aceptar"
            }).then(result => {
                if (result.isConfirmed) {
                    axios.post(GLOBAL_APISERVER + '/private/zonaepi/delete_archivo_cotizacion/?id='+archivo, 
                    ).then(function(response) {
                        console.log(response)
                        if(response.data.response === "success"){                       
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Se ha eliminado el archivo",
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            })
                        }
                        else if (response.data.response === 'warning') {
                            let {message, errors} = response.data;
                            
                            th.errors_inputs = errors;
        
                            toastr.warning(`${message}`);
                        }
                        else {
                            toastr.error(response.data.message);
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                    });
                }
            })

        },
        eliminar_articulo_cotizacion: function (articulo){
            console.log(this.cotizacion.ARTICULOS.length, articulo);            
            if(this.cotizacion.ARTICULOS.length-1 >= articulo){
                Swal.fire({
                    title: "¡Advertencia!",
                    text: "¿Estas seguro de eliminar este artículo?",
                    icon: "warning",
                    comfirmButtonText: "aceptar"
                }).then(result => {
                    if (result.isConfirmed) {
                        axios.post(GLOBAL_APISERVER + '/private/zonaepi/delete_articulo_cotizacion/?id='+(this.cotizacion.ARTICULOS[articulo].ID)+'&items='+(this.numero_items-1)+'&id_cot='+(this.cotizacion.INFORMACION.ID), 
                        ).then(function(response) {
                            console.log(response)
                            if(response.data.response === "success"){                       
                                Swal.fire({
                                    title: "¡Excelente!",
                                    text: "Se ha eliminado el artículo",
                                    icon: "success",
                                    comfirmButtonText: "aceptar"
                                }).then(result => {
                                    if (result.isConfirmed) {
                                        location.reload();
                                    }
                                })
                            }
                            else if (response.data.response === 'warning') {
                                let {message, errors} = response.data;
                                
                                th.errors_inputs = errors;
            
                                toastr.warning(`${message}`);
                            }
                            else {
                                toastr.error(response.data.message);
                            }
                        })
                        .catch(function(error){
                            console.log(error);
                        });
                    }
                })
            }
            else{
                this.numero_items = this.numero_items-1;
                console.log(this.numero_items);
            }

        },        
        cancel: async function (){
            this.vistaIsNuevo = true,
            this.id = null,
            this.errors_inputs = [],
            //Variables de acuerdo con el formaulario
            this.textNombre = "",
            this.textMarca = "",
            this.textModelo = "",
            this.textNumSerie = "",
            this.textFechaFabricacion = "",
            this.textFechaCompra = "",
            this.band_fecha_fabri = false,
            this.band_fecha_compra = false,
            this.band_fecha_cadu = false,
            this.band_periocidad = false,            
            this.band_parque = false,
            this.parques = [],
            this.parque = ""
        },
        eliminar_items: async function (){
            if (this.numero_items == 1){

            }
            else{
                this.numero_items = this.numero_items - 1;
            }            
        },
        agregarItem: function(extra){
            let th = this; 
            for(let i=0; i<extra; i++){
            let numItemTemp = this.numero_items;        
            this.numero_items += 1;
        }
            this.item_extra = 1;            
        },
        onChangeH() {
            console.log("hola alberto");
            for (var i = 0; i < this.numero_items; i++) {
                var myBox1 = this.$el.querySelector("#cantidad"+i).value;
                var myBox2 = this.$el.querySelector("#precio"+i).value;
                let myResult = 0;
                myResult = myBox1*myBox2;
                this.importe[i] = myResult;                
                this.$forceUpdate();
            }

        },  
        eliminar_archivo: function(){
            this.button_quitar_archivo.addClass("d-none");
            this.dropzone_files_requi.removeAllFiles(true);
            this.archivosUp = [];
        },
        obtener_proveedores_compras: async function (){
            let response3 = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/proveedores_compras/');  
            this.proveedores = response3.data.data;          
        },
        obtener_parques: async function(){
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_parques_filtro_superadmin/');            
            this.parques = response.data.data;            
        },
        guardar: async function() {            
            let th = this;
            if(!$("input[name='fecha3']").val()) return toastr.error("Ingrese una fecha de Entrega Estimada");            
            if(this.$el.querySelector("#moneda").value == "#") return toastr.error("Seleccione un Tipo de Moneda");
            if(this.proveedor == "") return toastr.error("Seleccione un Proveedor de Compras");                        
            if(!this.parque) return toastr.error("Seleccione un Parque");                           
            let send_data = {
                ID: th.id,
                ID_PARQUE: this.parque,
                ID_PROVEEDOR: this.proveedor,
                MONEDA: this.$el.querySelector("#moneda").value,                
                FECHA_ESTIMADA: $("input[name='fecha3']").val(),   
                NUMERO_ARTICULOS: this.numero_items,             
            };
            for (var i = 0; i < this.numero_items; i++){
                if(this.$el.querySelector("#precio"+i).value === ""){
                    var precio = null;
                }
                else{
                    var precio = this.$el.querySelector("#precio"+i).value;
                }
                if(this.$el.querySelector("#descrip"+i).value == '') return toastr.error("Hay una descripción faltante en un artículo");                                
                if(this.$el.querySelector("#cantidad"+i).value == "") return toastr.error("Hay una cantidad faltante en un artículo");                                
                let dataelement = {
                    ID: this.id_articulo[i],
                    DESCRIPCION: this.$el.querySelector("#descrip"+i).value,
                    CATEGORIA: this.$el.querySelector("#categoria"+i).value,
                    CANTIDAD: this.$el.querySelector("#cantidad"+i).value,
                    PRECIO_UNITARIO: precio,
                    IMPORTE: this.importe[i],
                }
                this.arregloArticulos.push(dataelement);
            }
            send_data.ARTICULOS = this.arregloArticulos;
            send_data.ARCHIVOS = this.archivosUp;
            console.log(send_data);

            // Si es nuevo, se inserta
            if (th.vistaIsNuevo) { //Voy a insertar
                axios.post(GLOBAL_APISERVER + '/private/zonaepi/cotizacion/', send_data
                    ).then(function(response) {
                        console.log(response)
                        if(response.data.response === "success"){                       
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Cotización Insertada",
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            })
                        }
                        else if (response.data.response === 'warning') {
                            let {message, errors} = response.data;
                            
                            th.errors_inputs = errors;

                            toastr.warning(`${message}`);
                        }
                        else {
                            toastr.error(response.data.message);
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }
            //Si no es nuevo, es por qué ya existe y se actualiza
            else { //Voy a actualizar
                axios.put(GLOBAL_APISERVER + '/private/zonaepi/editar_cotizacion/', send_data
                    ).then(function(response) {
                        console.log(response)
                        if(response.data.response === "success"){                       
                            Swal.fire({
                                title: "¡Excelente!",
                                text: "Registro actualizado",
                                icon: "success",
                                comfirmButtonText: "aceptar"
                            }).then(result => {
                                if (result.isConfirmed) {
                                    location.reload();
                                }
                            })
                        }
                        else if (response.data.response === 'warning') {
                            let {message, errors} = response.data;
                            
                            th.errors_inputs = errors;

                            toastr.warning(`${message}`);
                        }
                        else {
                            toastr.error(response.data.message);
                        }
                    })
                    .catch(function(error){
                        console.log(error);
                });
            }

            
        },
        obtener_cotizacion: async function (id){
            let th = this;
            axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_single_cotizacion/?id='+id, 
            ).then(function(response) {
                console.log(response)
                if(response.data.response === "success"){                       
                    console.log(response.data.cotizacion);
                    th.cotizacion = response.data.cotizacion;
                    th.parque = th.cotizacion.INFORMACION.PARQUE;
                    th.proveedor = th.cotizacion.INFORMACION.PROVEEDOR;
                    th.numero_items = parseInt(th.cotizacion.INFORMACION.NUMERO_ARTICULOS);                      
                    th.$el.querySelector("#moneda").value = th.cotizacion.INFORMACION.MONEDA;
                    $("input[name='fecha3']").val(th.cotizacion.INFORMACION.FECHA_ESTIMADA);                                    
                    
                    th.cotizacion.ARTICULOS.forEach((element, i) => {
                        th.descripcion[i] = element.DESCRIPCION;                        
                        th.categoria[i] = element.CATEGORIA;
                        th.cantidad[i] = element.CANTIDAD;
                        th.precio[i] = element.PRECIO_UNITARIO;                        
                        th.importe[i] = th.cantidad[i]*th.precio[i];                                                           
                        th.id_articulo[i] = element.ID;
                    });                 
                }
                else if (response.data.response === 'warning') {
                    let {message, errors} = response.data;
                    
                    th.errors_inputs = errors;

                    toastr.warning(`${message}`);
                }
                else {
                    toastr.error(response.data.message);
                }
            })
            .catch(function(error){
                console.log(error);
        });
        },
    },
});