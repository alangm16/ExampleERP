axios.defaults.headers.common['token'] = GLOBAL_TOKEN; // for all requests 
axios.defaults.headers.common['sesion'] = GLOBAL_SESION; // for all requests

Vue.directive('select2-app-productos-cliente', {
    inserted: function (el, binding, vnode) {
      $(el).select2();

      $(el).on('change', function (_elemento) {
        app.$data[_elemento.target.getAttribute('data-var-name')] = _elemento.target.value;
        app.$forceUpdate();
      });

      $(el).on('input', function (_elemento) {  
        console.log(_elemento);      
            app.selectEquipoSeleccionado = _elemento.target.value;
            app.$forceUpdate();
            app.actualizarMarcaModelo();
        });
    },
    unbind: function (el) {
      $(el).select2('destroy');
    },

});

var app = new Vue({
    el: '#vue-content',
    data: {
        //Variables requeridas para cualquier formulario
        vistaIsNuevo: true,
        id: null,
        errors_inputs: [],
        ArraydataImage: [],
        base: GLOBAL_PUBLIC_REPO + "/",
        //Variables de acuerdo con el formaulario
        textNombre: "",
        textMarca: "",
        textModelo: "",
        textNumSerie: "",
        eppepc: "",
        familia: "",
        revision: "",
        textFechaFabricacion: "",
        textFechaCompra: "",
        foto_selected: [],
        button_quitar_imagen: false,
        parques: [],
        categorias: [],
        familias: [],      
        familiasCheck : [],  
        parque: "",
        busqueda: "",
        mostrarFormulario: 0,
        cantidad: 0,
        equipos: [],
        equipoSeleccionado: null,
        selectEquipoSeleccionado: null,
        pagina_actual: 1,
        showBuscarButton: false,
        equipoSeleccionado: '',
        textMarca: '',
        textMarcaOpciones: [],
        textModelo: '',
        mostrarInputEquipo: false,
        numero_serie: [],
        consumible: false,
        caracteristicasEpp: "",       
        textProveedor: '',        
        textNormativa: '',
        manual_pdf: null,
    },
    mounted: async function () {
        let th = this;

        this.id = id;
        this.consumible = consumible;

        if(this.consumible){
            this.mostrarFormulario = 1;
        }
        let imagen_producto = new KTImageInput('imagen');
        imagen_producto.on('change', function (imageInput) {
            $("#imagen").css({ 'background-image': '' });
            $("#image-wrapper").css("background-position", `center`);
        });
        this.obtener_parques();
        this.obtener_categorias();
        this.inicializarDatepicker();
        this.obtenerEPP_EPC();
        // Se activa el flujo para actualizar un registro exsitente
        if (id) {
            this.vistaIsNuevo = false;
            await this.obtener_equipo();
        }
        // se activa el flujo para insertar un nuevo registro
        else {
            this.vistaIsNuevo = true;
        }        

        this.dropzone_manual = new Dropzone('#manual',{
            url: GLOBAL_APISERVER + '/public/repository/upload/', // Set the url for your upload script location
            paramName: "myFile", // The name that will be used to transfer the file
            maxFiles: 1,
            maxFilesize: 800,
            addRemoveLinks: true,
            //autoQueue: false, // Make sure the files aren't queued until manually added
            headers: {
                'token': GLOBAL_TOKEN,
                'sesion': GLOBAL_SESION
            },
            acceptedFiles: "application/pdf,.psd",
            success : function(file, response) { 
                if(response.response === "ok") {
                    th.manual_pdf = response.filename;
                    //th.editar_curso(1);
                }else{
                    toastr.error(response.message);
                }
            }
        });
        
        ///NUEVO///
        console.log("   Cargando verificación de equipos...");
        await this.verificarCargaEquipos();
        console.log("   Contando equipos actuales...")
        await this.contarEquiposActuales();
    },
    methods: {

        updateCantidad: async function() {
            // Convierte la cadena a un entero y actualiza la variable cantidad
            this.cantidad = parseInt(this.cantidad, 10);
        },
        inicializarDatepicker: function () {
            $('#datepicker').datepicker({
                todayHighlight: true,
                format: 'yyyy-mm-dd',
                autoclose: true,
                orientation: "bottom auto",
                startDate: '1990-00-00'
            });
            $('#datepicker2').datepicker({
                todayHighlight: true,
                format: 'yyyy-mm-dd',
                autoclose: true,
                orientation: "bottom auto",
                startDate: '1990-00-00'
            });
            $('#datepicker3').datepicker({
                todayHighlight: true,
                format: 'yyyy-mm-dd',
                autoclose: true,
                orientation: "bottom auto",
                startDate: '1990-00-00'
            });
            $('#datepicker4').datepicker({
                todayHighlight: true,
                format: 'yyyy-mm-dd',
                autoclose: true,
                orientation: "bottom auto",
                startDate: '1990-00-00'
            });
            $('#datepicker5').datepicker({
                todayHighlight: true,
                format: 'yyyy-mm-dd',
                autoclose: true,
                orientation: "bottom auto",
                startDate: '1990-00-00'
            });

        },
        cancel: async function () {
            this.vistaIsNuevo = true,
                this.id = null,
                this.errors_inputs = [],
                //Variables de acuerdo con el formaulario
                this.selectEquipoSeleccionado = "",
                this.textMarca = "",
                this.textModelo = "",
                this.textNumSerie = "",
                this.textFechaFabricacion = "",
                this.textFechaCompra = "",
                this.parques = [],
                this.parque = ""
        },
        asignar_foto: async function (foto) {
            this.foto_selected = foto;
        },
        borrar_foto: async function () {
            this.foto_selected = [];
        },
        open_galeria: async function () {
            await axios
                .get(GLOBAL_APISERVER + "/private/zonaepi/fotos/")
                .then(response => {
                    this.ArraydataImage = response.data.data;

                })
                .catch(error => {
                    console.log(error);
                })
            $("#modal-galeria-fotos").modal("show");
        },
        limpiar_busqueda: function () {
            axios
                .get(GLOBAL_APISERVER + "/private/zonaepi/fotos/")
                .then(response => {
                    this.ArraydataImage = response.data.data;
                    this.busqueda = "";

                })
                .catch(error => {
                    console.log(error);
                })
        },
        ejecutar_busqueda: function () {
            axios
                .get(GLOBAL_APISERVER + "/private/zonaepi/buscar_fotos/?busqueda=" + this.busqueda)
                .then(response => {
                    if (response.data.data.length == 0) {
                        return toastr.error("No se encontraron resultados para la busqueda.");
                    }
                    else {
                        this.ArraydataImage = response.data.data;
                    }
                })
                .catch(error => {
                    console.log(error);
                })
        },
        subir_imagen: function () {
            let formData = new FormData();
            let th = this;
            if (document.querySelector('[name="imagen"]').files.length === 0) {
                console.log("no files");
                return;
            }
            let imagen_producto = document.querySelector('[name="imagen"]').files;
            if (imagen_producto.length > 0) {
                formData.append('myFile', imagen_producto[0]);
            }

            return axios.post(GLOBAL_APISERVER + '/public/repository/upload/', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then(function (response) {
                if (response.data.response === "ok") {
                    th.imagen_equipo = response.data.filename;
                }
            })
                .catch(function (error) {
                    console.log(error);
                });
        },
        obtener_parques: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_parques_filtro_superadmin/');
            this.parques = response.data.data;
        },
        obtener_categorias: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_all_categorias/');
            this.categorias = response.data.CATEGORIAS;         
            this.familiasCheck = response.data.FAMILIAS;   
        },
        filtroFamilias: async function(){            
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_familias_by_categoria/?ID_CATEGORIA='+this.eppepc);
            this.familias = response.data.FAMILIAS;
            this.familia = '';
            
        },
        obtener_equipo: async function () {
            let th = this;
            if(this.consumible){
                axios
                .get(
                    GLOBAL_APISERVER + '/private/zonaepi/equipo_generico/?id=' + this.id
                )
                .then(response => {
                    let equipo = response.data.data;
                    if (equipo.IMAGEN) {
                        $("#imagen").css({ 'background-image': '' });
                        $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${equipo.IMAGEN}')`)
                            .css("background-position", `center`);
                    } else {
                        $("#imagen").css({ 'background-image': '' });
                        $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)
                            .css("background-position", `center`);
                    }

                    console.log(equipo);

                    this.textNombre = equipo.NOMBRE;
                    this.textMarca = equipo.MARCA;
                    this.textModelo = equipo.MODELO;     
                    this.cantidad = equipo.CANTIDAD;               
                    this.parque = equipo.ID_PARQUE;
                    this.imagen_equipo = equipo.IMAGEN;                    

                })
                .catch(function (error) {
                    console.log(error);
                });
            }
            else{
                await axios
                .get(
                    GLOBAL_APISERVER + '/private/zonaepi/equipo_proteccion/?id=' + this.id
                )
                .then(response => {
                    let equipo = response.data.data;
                    if (equipo.IMAGEN) {
                        $("#imagen").css({ 'background-image': '' });
                        $("#image-wrapper").css("background-image", `url('${GLOBAL_PUBLIC_REPO}/${equipo.IMAGEN}')`)
                            .css("background-position", `center`);
                    } else {
                        $("#imagen").css({ 'background-image': '' });
                        $("#image-wrapper").css("background-image", `url('assets/media/clever/no-image.png')`)
                            .css("background-position", `center`);
                    }

                    console.log(equipo);

                    this.eppepc = equipo.EPPEPC;
                    this.familia = equipo.FAMILIA ? equipo.FAMILIA : '';
                    this.selectEquipoSeleccionado = equipo.NOMBRE;
                    this.textNombre = equipo.NOMBRE;
                    this.textMarca = equipo.MARCA;
                    this.textModelo = equipo.MODELO;
                    this.textNumSerie = equipo.NUMERO_SERIE;
                    this.parque = equipo.ID_PARQUE;
                    this.imagen_equipo = equipo.IMAGEN;
                    this.textNormativa = equipo.NORMATIVA;
                    this.textProveedor = equipo.PROVEEDOR
                    this.caracteristicasEpp = equipo.CARACTERISTICAS
                    this.manual_pdf = equipo.MANUAL_PDF;
                    // this.revision = equipo.REVISION;
                    this.revision = equipo.REVISION ? equipo.REVISION : '';
                    $("input[name='fecha']").val(equipo.FECHA_FABRICACION);
                    $("input[name='fecha2']").val(equipo.FECHA_COMPRA);
                    $("input[name='fecha3']").val(equipo.FECHA_CADUCIDAD);
                    $("select[id='selectPeriodo']").val(equipo.PERIOCIDAD)
                    $("input[name='fecha4']").val(equipo.PROXIMA_INSPECCION);
                    $("select[id='selectDuracion']").val(equipo.DURACION);
                    $("input[name='fecha5']").val(equipo.PUESTA_SERVICIO);

                })
                .catch(function (error) {
                    console.log(error);
                });
            }           
            
            const existe = this.equipos.some(equipo => equipo.DESCRIPCION_GENERAL == this.textNombre);

            if(!existe){
                this.showBuscarButton = true;
            }

            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/get_familias_by_categoria/?ID_CATEGORIA='+this.eppepc);
            this.familias = response.data.FAMILIAS;

        },   
        guardar: async function () {
            const tipoEquipo = this.mostrarFormulario === 0 ? 'proteccion' : 'generico';
            let cantidadIngresada = 1; // Inicializamos con 1 por defecto para equipos de protección
        
            if (tipoEquipo === 'generico') {
                // Para equipos genéricos, la cantidad es la que ingresa el usuario
                cantidadIngresada = parseInt(this.cantidad, 10);  // Convertir a número entero
            }
        
            let equiposRestantesProteccion = 0;
            let equiposRestantesGenericos = 0;
        
            try {
                // Enviar al backend el tipo de equipo y la cantidad para validación
                const verificarResponse = await axios.post(GLOBAL_APISERVER + '/private/zonaepi/verificar_equipos_guardar/', {
                    tipoEquipo: tipoEquipo,
                    cantidad: cantidadIngresada
                });
        
                console.log("Respuesta del backend: ", verificarResponse);

                // Verificar la respuesta del backend
                if (verificarResponse.data.response === 'error') {
                    toastr.error(verificarResponse.data.message);
                    return;  // Detener si hay un error
                } 
                else if (verificarResponse.data.response === 'warning') {
                    toastr.warning(verificarResponse.data.message);  // Advertencia de que estás cerca del límite
                }
                
                // Asignar equipos restantes directamente desde la respuesta
                equiposRestantesProteccion = verificarResponse.data.equiposProteccionRestantes || 0;
                equiposRestantesGenericos = verificarResponse.data.equiposGenericosRestantes || 0;

            } catch (error) {
                console.error("Error al verificar los equipos: ", error);
                return;  // No proceder si hay error en la verificación
            }
        
            // Proceso de carga de imagen
            if (this.foto_selected.length != 0) {
                this.imagen_equipo = this.foto_selected.IMAGEN;
            } else if (this.foto_selected.length == 0) {
                await this.subir_imagen();
            }
        
            let th = this;
            if (this.mostrarFormulario == 0) {
                if (!this.showBuscarButton) {
                    th.textNombre = this.equipos.find(equipo => equipo.ID == this.selectEquipoSeleccionado);
                    th.textNombre = th.textNombre.DESCRIPCION_GENERAL;
                } else {
                    this.textNombre = this.selectEquipoSeleccionado;
                }
            }
        
            let send_data = {
                ID: th.id,
                ID_PARQUE: this.parque,
                NOMBRE: this.textNombre,
                MARCA: th.textMarca,
                MODELO: th.textModelo,
                NUMERO_SERIE: th.textNumSerie,
                IMAGEN: th.imagen_equipo,
                EPPEPC: th.eppepc,
                FAMILIA: th.familia,
                REVISION: th.revision,
                FECHA_FABRICACION: $("input[name='fecha']").val(),
                FECHA_COMPRA: $("input[name='fecha2']").val(),
                FECHA_CADUCIDAD: $("input[name='fecha3']").val(),
                PERIOCIDAD: $("select[id='selectPeriodo']").val(),
                PROXIMA_INSPECCION: $("input[name='fecha4']").val(),
                DURACION: this.calcularDuracion(),
                CARACTERISTICAS: th.caracteristicasEpp,
                PROVEEDOR: th.textProveedor, 
                NORMATIVA: th.textNormativa,
                MANUAL_PDF: this.manual_pdf,
                PUESTA_SERVICIO: $("input[name='fecha5']").val(),
                ID_INSTANCIA: this.instancia
            };
        
            let send_data_generico = {
                ID: th.id,
                ID_PARQUE: this.parque,
                NOMBRE: this.textNombre,
                MARCA: th.textMarca,
                MODELO: th.textModelo,
                IMAGEN: th.imagen_equipo,
                CANTIDAD: th.cantidad,
                NUMEROS_SERIE: th.numero_serie,
                ID_INSTANCIA: this.instancia 
            };
        
            try {
                // Guardar o actualizar según sea protección o genérico
                if (tipoEquipo === 'proteccion') {
                    if (this.vistaIsNuevo) {
                        await this.insertarEquipo('/private/zonaepi/equipo_proteccion/', send_data);
                    } else {
                        await this.actualizarEquipo('/private/zonaepi/equipo_proteccion/', send_data);
                    }
        
                    // Mostrar éxito con el número actualizado de equipos de protección restantes
                    toastr.success(`Equipo de protección añadido correctamente. Te quedan ${equiposRestantesProteccion} equipos de protección disponibles.`);
                    } else if (tipoEquipo === 'generico') {
                        if (this.vistaIsNuevo) {
                            await this.insertarEquipo('/private/zonaepi/equipo_proteccion/generico/', send_data_generico);
                        } else {
                            await this.actualizarEquipo('/private/zonaepi/equipo_proteccion/generico/', send_data_generico);
                        }
        
                    // Mostrar éxito con el número actualizado de equipos genéricos restantes
                    toastr.success(`Equipo genérico añadido correctamente. Te quedan ${equiposRestantesGenericos} equipos genéricos disponibles.`);
                }
        
                // Mostrar Swal después de guardar correctamente
                Swal.fire({
                    title: "¡Excelente!",
                    text: `Equipo ${tipoEquipo} añadido correctamente.`,
                    icon: "success",
                    confirmButtonText: "Aceptar"
                }).then(result => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
        
            } catch (error) {
                console.error("Error al guardar equipo:", error);
            }
        },
        // Métodos auxiliares para insertar y actualizar equipo
        insertarEquipo: async function (url, data) {
            try {
                const response = await axios.post(GLOBAL_APISERVER + url, data);
                if (response.data.response === "success") {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Registro insertado",
                        icon: "success",
                        showCancelButton: true,
                        cancelButtonText: "Asignar",
                        confirmButtonText: "Aceptar",
                    }).then(result => {
                        if (result.isConfirmed) {
                            location.reload();
                        } else if (result.isDismissed) {
                            location.href = "./?view=zonaepi-asignar-equipo&equipo=" + response.data.id;
                        }
                    });
                } else {
                   // toastr.error("Error en la operación de insertar."); // Mostrar error sin depender de funciones externas
                }
            } catch (error) {
                console.error("Error al insertar equipo:", error);
                toastr.error("Error al insertar equipo."); // Manejo de errores
            }
        },
        
        actualizarEquipo: async function (url, data) {
            try {
                const response = await axios.put(GLOBAL_APISERVER + url, data);
                if (response.data.response === "success") {
                    Swal.fire({
                        title: "¡Excelente!",
                        text: "Registro actualizado",
                        icon: "success",
                        confirmButtonText: "Aceptar"
                    }).then(result => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                    });
                } else {
                    toastr.error("Error en la operación de actualizar."); // Mostrar error sin depender de funciones externas
                }
            } catch (error) {
                console.error("Error al insertar equipo:", error);
                toastr.error("Error al insertar equipo."); // Manejo de errores
            }
        },     
        // Método para actualizar el conteo de equipos
        actualizarConteo: async function (tipoEquipo) {
            try {
                await axios.post(GLOBAL_APISERVER + '/private/zonaepi/actualizar_conteo_equipos/', {
                    tipoEquipo: tipoEquipo
                });
                console.log("Conteo de equipos actualizado.");
            } catch (error) {
                console.error("Error al actualizar conteo de equipos:", error);
            }
        },        
        mostrar_formulario: async function (formulario) {
            this.mostrarFormulario = formulario;

            this.$nextTick(() => {
                $('#datepicker').datepicker('destroy');
                $('#datepicker2').datepicker('destroy');
                $('#datepicker3').datepicker('destroy');
                $('#datepicker4').datepicker('destroy');
                $('#datepicker5').datepicker('destroy');

                this.inicializarDatepicker();
            });
        },
        obtenerEPP_EPC: async function () {
            let response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/agregar_equipo/epp_epc/');
            this.equipos = response.data.data;
        },
        actualizarMarcaModelo() {
            // Actualiza los valores de Marca y Modelo            
                // Obtener el Equipo seleccionado                
                const equipoId = this.selectEquipoSeleccionado;
                const equipoSeleccionado = this.equipos.find(equipo => equipo.ID === equipoId);                
                // Actualizar los valores de Marca y Modelo
                console.log(equipoSeleccionado);
                if (equipoSeleccionado.MARCAS_REFERENCIA.length == 1) {
                    this.textMarcaOpciones = [];
                    this.textMarca = equipoSeleccionado.MARCAS_REFERENCIA[0].MARCA_REFERENCIA;
                    this.textModelo = equipoSeleccionado.MARCAS_REFERENCIA[0].MODELO;
                } 
                else if (equipoSeleccionado.MARCAS_REFERENCIA.length > 1) {
                    this.textMarcaOpciones = equipoSeleccionado.MARCAS_REFERENCIA;
                    this.selectEquipoSeleccionado = '';
                    this.textMarca = '';
                    this.textModelo = '';
                }            
                else{
                    this.textMarcaOpciones = [];
                    this.selectEquipoSeleccionado = '';
                    this.textMarca = '';
                    this.textModelo = '';
                }
                if(equipoSeleccionado.APOYO_VISUAL != ''){                                    
                    $("#image-wrapper").css("background-image",`url('${GLOBAL_REPOSERVER}/public/${equipoSeleccionado.APOYO_VISUAL}')`);    
                    this.imagen_equipo = equipoSeleccionado.APOYO_VISUAL;            
                }
                else {
                    $("#image-wrapper").css("background-image", "none"); 
                    $("#image-wrapper input").val(''); 
                }
        },
        actualizarModelo(){
                const modeloEquipo = this.textMarca;
                const modeloSeleccionado = this.textMarcaOpciones.find(marca => marca.MARCA_REFERENCIA === modeloEquipo);                

                this.textModelo = modeloSeleccionado.MODELO;
        },
        resetEquipoSeleccionado() {                 
            // Restablece el valor de equipoSeleccionado cuando la casilla se marca
            if (this.showBuscarButton) {
                this.textMarcaOpciones = [];
                this.selectEquipoSeleccionado = '';
                this.textMarca = '';
                this.textModelo = '';
            }   
        },
        calcular: async function () {
            this.mostrarFechaExpiracion();
        },
        vaciar_dropzone: async function (){
            this.manual_pdf = null;
            this.dropzone_manual.removeAllFiles(true);
        },
        calcularDuracion:  function () {
            var fechaInicial = $("input[id='datepicker']").val();
            if (fechaInicial) {
                var duracion = parseInt($("select[id='selectDuracion']").val(), 10);
                return duracion;
            }
            return 0;
        },
        //Determina la fecha de expiracion del equipo 
        mostrarFechaExpiracion: async function () {
            console.log('duracion calculada');
            var fechaInicial = $("input[id='datepicker']").val();
            console.log(fechaInicial)
            var fechaTmp = new Date(fechaInicial + "T00:00:00");
            let duracion = this.calcularDuracion();
            console.log("duracion")
            console.log(duracion)
            if (duracion != 0) {
                fechaTmp.setFullYear(fechaTmp.getFullYear() + duracion);
                var getYear = fechaTmp.getFullYear();
                var getMonth = String(fechaTmp.getMonth() + 1).padStart(2, '0');
                var getDay = String(fechaTmp.getDate()).padStart(2, '0');
                
                $("input[id='datepicker3']").val(`${getYear}-${getMonth}-${getDay}`);
            }
        },
        //Verifica la carga de equipos // NUEVO
        async verificarCargaEquipos() {
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/verificar_carga_equipos/');
                if (response.data.response === 'success') {
                    console.log("Plan asignado: " + response.data.plan);
                    console.log("Equipos de protección restantes: " + response.data.equiposProteccionRestantes);
                    console.log("Equipos genéricos restantes: " + response.data.equiposGenericosRestantes);
                }
            } catch (error) {
                console.error("Error al verificar carga de equipos:", error);
            }
        },
        //Cuenta los equipos actuales // NUEVO
        async contarEquiposActuales() {
            console.log(GLOBAL_APISERVER + '/private/zonaepi/contar_equipos_actuales/');
            try {
                const response = await axios.get(GLOBAL_APISERVER + '/private/zonaepi/contar_equipos_actuales/');
                if (response.data.response === 'success') {
                    console.log("Equipos de protección actuales: " + response.data.equiposProteccion);
                    console.log("Equipos genéricos actuales: " + response.data.equiposGenericos);
        
                    // Devolver los datos de los equipos actuales para su uso posterior
                    return {
                        equiposProteccionRestantes: response.data.equiposProteccion,
                        equiposGenericosRestantes: response.data.equiposGenericos
                    };
                }
            } catch (error) {
                console.error("Error al contar equipos actuales:", error);
                return null; // En caso de error, devolver null
            }
        }
    },
});