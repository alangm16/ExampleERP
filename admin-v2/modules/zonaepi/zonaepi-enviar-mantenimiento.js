axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

Vue.component('v-select', VueSelect.VueSelect);

var app = new Vue({
    el: '#vue-content',
    data: {
        proveedores: [],
        equipo_proteccion: [],
        equiposAgregados: [],
        dropzone_equipo_mantenimiento: "",
        archivosUp: [],
        id_proveedor: null,
        id_parque: null,
        equipoSeleccionado: null,
        parques: [],
        folio: "",
        currentArticuloIndex: 0,
        equiposSeleccionadosIds: [] // Para controlar los equipos ya seleccionados
    },
    computed: {
        tieneEquiposSeleccionados() {
            return this.equiposAgregados.length > 0;
        }
    },
    mounted: async function(){
        this.crear_folio();
        this.obtener_proveedores();
        this.obtener_parques();
        this.initializeDropzone();
    },
    watch: {
        id_parque: function(opcion) {
            if (opcion) {
                this.obtener_equipos_proteccion(opcion);
                this.equipoSeleccionado = null;
            } else {
                this.equipo_proteccion = [];
                this.equipoSeleccionado = null;
            }
        }
    },
    methods: {
        obtener_proveedores: async function() {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/zonaepi/proveedores_mantenimiento/`);
                this.proveedores = response.data.data;
            } catch (error) {
                console.error("Error al obtener proveedores:", error);
                toastr.error('Error al cargar los proveedores', '¡Error!');
            }
        },
        obtener_equipos_proteccion: async function(id_parque) {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/zonaepi/enviar_mantenimiento/equipo_proteccion/?id_parque=` + id_parque);
                
                const data = response.data.data;
                
                // Filtrar los equipos que ya están agregados
                const equiposFiltrados = data.filter(equipo => !this.equiposSeleccionadosIds.includes(equipo.ID));

                // Formatear para el dropdown
                const data_formated = equiposFiltrados.map(articulo => ({
                    ...articulo,
                    datos_equipo: `${articulo.NUMERO_SERIE} - ${articulo.NOMBRE}`
                }));

                this.equipo_proteccion = data_formated;
            } catch (error) {
                console.error("Error al obtener equipos:", error);
                toastr.error('Error al cargar los equipos de protección', '¡Error!');
            }
        },
        obtener_parques: async function() {
            try {
                let response = await axios.get(`${GLOBAL_APISERVER}/private/zonaepi/get_all_parques_filtro_superadmin/`);
                this.parques = response.data.data;
            } catch (error) {
                console.error("Error al obtener parques:", error);
                toastr.error('Error al cargar los parques', '¡Error!');
            }
        },
        obtener_detalle_equipo: async function(id_equipo) {
            try {
                // Obtener el equipo directamente de la lista ya cargada
                const equipoSeleccionado = this.equipo_proteccion.find(e => e.ID === id_equipo);
                
                if (!equipoSeleccionado) return null;
                
                // Obtener el nombre del parque usando el ID_PARQUE del equipo
                const nombreParque = this.parques.find(p => p.ID === equipoSeleccionado.ID_PARQUE)?.NOMBRE || 
                                    this.parques.find(p => p.ID === this.id_parque)?.NOMBRE || 
                                    'Parque';
                
                return {
                    id: equipoSeleccionado.ID,
                    nombre: equipoSeleccionado.NOMBRE || 'Equipo de protección',
                    marca: equipoSeleccionado.MARCA || 'Genérico',
                    serie: equipoSeleccionado.NUMERO_SERIE || '123456789',
                    tecnico: equipoSeleccionado.TECNICO || 'Ninguno',
                    proyecto: equipoSeleccionado.PROYECTO || 'Ninguno',
                    asignacion: equipoSeleccionado.ESTATUS_ASIGNACION,
                    planta: equipoSeleccionado.PLANTA || 'Ninguno',
                    parque: nombreParque,
                    id_parque: equipoSeleccionado.ID_PARQUE || this.id_parque
                };
            } catch (error) {
                console.error("Error al obtener detalle del equipo:", error);
                toastr.error('Error al cargar el detalle del equipo', '¡Error!');
                return null;
            }
        },
        agregarEquipo: async function() {
            if (!this.id_parque) {
                toastr.warning('Debe seleccionar un parque', '¡Error!');
                return;
            }
            
            if (!this.equipoSeleccionado) {
                toastr.warning('Debe seleccionar un equipo', '¡Error!');
                return;
            }
            
            // Verificar si el equipo ya está en la lista
            if (this.equiposSeleccionadosIds.includes(this.equipoSeleccionado)) {
                toastr.warning('Este equipo ya ha sido agregado', '¡Error!');
                return;
            }
            
            // Obtener detalles del equipo
            const detalleEquipo = await this.obtener_detalle_equipo(this.equipoSeleccionado);
            
            if (!detalleEquipo) {
                toastr.error('No se pudo obtener la información del equipo', '¡Error!');
                return;
            }
            
            // Agregar el equipo a la lista
            this.equiposAgregados.push({
                ...detalleEquipo,
                observaciones: "",
                fecha_retorno: ""
            });
            
            // Guardar el ID para evitar duplicados
            this.equiposSeleccionadosIds.push(this.equipoSeleccionado);
            
            // Limpiar selección actual
            this.equipoSeleccionado = null;
            
            // Actualizar lista de equipos disponibles (filtrar el recién agregado)
            this.obtener_equipos_proteccion(this.id_parque);
            
            toastr.success('Equipo agregado correctamente', '¡Éxito!');
        },
        eliminarEquipo: function(index) {
            // Obtener el ID del equipo a eliminar
            const idEquipo = this.equiposAgregados[index].id;
            
            // Eliminar de la lista de seleccionados
            const idIndex = this.equiposSeleccionadosIds.indexOf(idEquipo);
            if (idIndex !== -1) {
                this.equiposSeleccionadosIds.splice(idIndex, 1);
            }
            
            // Eliminar archivo asociado si existe
            this.eliminarArchivo(index);
            
            // Eliminar el equipo de la lista
            this.equiposAgregados.splice(index, 1);
            
            // Actualizar las referencias de índice en archivosUp
            this.actualizarIndicesArchivos();
            
            // Actualizar lista de equipos disponibles
            this.obtener_equipos_proteccion(this.id_parque);
            
            toastr.success('Equipo eliminado correctamente', '¡Éxito!');
        },
        initializeDropzone: function() {
            if (this.dropzone_equipo_mantenimiento) {
                this.dropzone_equipo_mantenimiento.destroy();
            }
            
            let thiss = this;
            
            this.dropzone_equipo_mantenimiento = new Dropzone("#dz-archivo-producto-mantenimiento", {
                url: GLOBAL_APISERVER + '/private/vindgroup/upload_archivos_requisicion/nueva_salvacon/',
                paramName: "myfile",
                maxFiles: 1,
                addRemoveLinks: true,
                dictRemoveFile: "Eliminar",
                headers: {
                    'token': GLOBAL_TOKEN,
                    'sesion': GLOBAL_SESION
                },
                acceptedFiles: "",
                init: function() {
                    this.on("addedfile", function(file) {
                        // Asignar el índice actual
                        file.articulo_index = thiss.currentArticuloIndex;
                    });
                    
                    this.on("sending", function(file, xhr, formData) {
                        formData.append("articulo_index", thiss.currentArticuloIndex);
                    });
                    
                    this.on("success", function(file, response) {
                        if (response.response === "success") {
                            // Usar Vue.set para asegurar reactividad
                            const nuevoArchivo = {
                                FILENAME: response.filename, 
                                NAME: response.name,
                                articulo_index: thiss.currentArticuloIndex
                            };
                            
                            // Verificar si ya existe un archivo para este índice
                            const archivoExistenteIndex = thiss.archivosUp.findIndex(
                                a => a.articulo_index === thiss.currentArticuloIndex
                            );
                            
                            if (archivoExistenteIndex !== -1) {
                                // Reemplazar el existente
                                Vue.set(thiss.archivosUp, archivoExistenteIndex, nuevoArchivo);
                            } else {
                                // Agregar nuevo
                                thiss.archivosUp.push(nuevoArchivo);
                            }
                            
                            toastr.success('Archivo agregado correctamente', '¡Éxito!');

                            setTimeout(() => {
                                $('#modal-mantenimiento-dz').modal('hide');
                                thiss.dropzone_equipo_mantenimiento.removeAllFiles(true);
                            }, 1000);
                        } else {
                            toastr.error('Algo salió mal', '¡Error!');
                        }
                    });
                    
                    this.on("error", function(file, errorMessage) {
                        console.error("Error en Dropzone:", errorMessage);
                        toastr.error('Error al subir el archivo', '¡Error!');
                    });
                }
            });
        },
        abrirModalArchivo: function(index) {
            // Guardar el índice actual para referencia
            this.currentArticuloIndex = index;
            
            // Limpiar el dropzone
            if (this.dropzone_equipo_mantenimiento) {
                this.dropzone_equipo_mantenimiento.removeAllFiles(true);
            }
            
            // Mostrar modal
            $('#modal-mantenimiento-dz').modal('show');
        },
        eliminarArchivo: function(index) {
            // Encontrar y eliminar el archivo asociado al índice
            const archivoIndex = this.archivosUp.findIndex(archivo => 
                archivo.articulo_index === index
            );
            
            if (archivoIndex !== -1) {
                // Usar splice para mantener reactividad
                this.archivosUp.splice(archivoIndex, 1);
                toastr.success('Archivo eliminado correctamente', '¡Éxito!');
            }
        },
        actualizarIndicesArchivos: function() {
            // Esta función actualiza los índices de los archivos después de eliminar un equipo
            const nuevosArchivos = [];
            
            // Recorrer los equipos actuales
            this.equiposAgregados.forEach((equipo, nuevoIndice) => {
                // Buscar si hay un archivo asociado a este equipo por su posición original
                const archivoOriginal = this.archivosUp.find(
                    archivo => archivo.articulo_index === nuevoIndice
                );
                
                // Si existe, agregar con el nuevo índice
                if (archivoOriginal) {
                    nuevosArchivos.push({
                        ...archivoOriginal,
                        articulo_index: nuevoIndice
                    });
                }
            });
            
            // Reemplazar la lista completa
            this.archivosUp = nuevosArchivos;
        },
        tieneArchivoAsociado: function(index) {
            return this.archivosUp.some(archivo => 
                archivo.articulo_index === index
            );
        },
        getNombreArchivo: function(index) {
            const archivoAsociado = this.archivosUp.find(archivo => 
                archivo.articulo_index === index
            );
            
            if (!archivoAsociado) return '';
            
            const nombreCompleto = archivoAsociado.NAME || '';
            const nombreCorto = nombreCompleto.split('/').pop();
            
            return nombreCorto.length > 20 ? nombreCorto.substring(0, 17) + '...' : nombreCorto;
        },
        validarDatos: function() {
            if (!this.id_proveedor) {
                toastr.error('Debe seleccionar un proveedor', '¡Error!');
                return false;
            }
            
            if (this.equiposAgregados.length === 0) {
                toastr.error('Debe agregar al menos un equipo', '¡Error!');
                return false;
            }
            
            return true;
        },
        guardarDatos: async function() {
            if (!this.validarDatos()) return;
            
            try {
                // Preparar datos para enviar
                const datosEnvio = {
                    id_proveedor: this.id_proveedor,
                    folio: this.folio,
                    articulos: this.equiposAgregados.map((equipo, index) => {
                        const archivoAsociado = this.archivosUp.find(archivo => 
                            archivo.articulo_index === index
                        );
                        
                        return {
                            id_articulo: equipo.id,
                            observaciones: equipo.observaciones || "",
                            fecha_retorno: equipo.fecha_retorno || "",
                            documento: archivoAsociado ? {
                                FILENAME: archivoAsociado.FILENAME,
                                NAME: archivoAsociado.NAME
                            } : null
                        };
                    })
                };
                
                // Enviar datos al servidor
                let response = await axios.put(`${GLOBAL_APISERVER}/private/zonaepi/enviar_mantenimiento/equipo_proteccion/`, datosEnvio);
                
                if (response.data.response === "success") {
                    Swal.fire({
                        title: 'Los productos han sido enviados a mantenimiento',
                        icon: 'success',
                        confirmButtonText: 'Continuar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location = "./?view=zonaepi-bitacora-mantenimiento&menu=zonaepi-bitacora-mantenimiento";
                        }
                    });
                } else {
                    Swal.fire({
                        title: response.data.response,
                        text: response.data.message,
                        icon: 'error',
                        confirmButtonText: 'Continuar'
                    });
                }
            } catch (error) {
                console.error("Error al guardar los datos:", error);
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudieron guardar los datos. Intente nuevamente.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar'
                });
            }
        },
        crear_folio: function() {
            const ahora = new Date();
            const año = String(ahora.getFullYear()).slice(-2);
            const mes = String(ahora.getMonth() + 1).padStart(2, '0');
            const dia = String(ahora.getDate()).padStart(2, '0');
            const milisegundos = String(ahora.getMilliseconds()).padStart(4, '0');
            this.folio = `${año}${mes}${dia}${milisegundos}`;
        }
    }
});