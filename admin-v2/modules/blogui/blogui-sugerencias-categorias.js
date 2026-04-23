axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

function buildIconFullUrl(raw) {
    if (!raw) return null; // Si no hay nada, regresa null

    // Si ya es una URL completa (http), no la toques
    if (/^https?:\/\//i.test(raw)) {
        return raw;
    }

    // Esta es la parte clave:
    // 1. Quita "/public/" o "public/" del inicio (por si está en la BD)
    const filename = raw.replace(/^\/?public\//, '');

    // 2. Ahora, arma la URL correcta, asegurándonos de poner /public/
    return `${GLOBAL_REPOSERVER}/public/${filename}`;
}

var app = new Vue({
    el: "#vue-content",
    data: {
        table: null,
        filtroActual: 'PENDIENTE',
        sugerencias: [],
        tabActivo: 'sugerencias', 
        tableCategorias: null, 
        categorias: [],
        modalModoEdicion: false,
        modalVisible: false,
        modalKey: 0, 
        guardando: false,        
        categoriaActual: {    
            ID: null,
            NOMBRE: '',
            IMAGEN_URL: ''
        },
        croppedPreviewSrc: '', 
        fileToUpload: null
        
    },
    mounted() {
        this.cargarSugerencias();
    },
    methods: {
        cargarSugerencias() {
            const vm = this;

            axios.get(`${GLOBAL_APISERVER}/private/custom-blogui/get_all_sugerencias_categorias/`, {
                params: {
                    filtro: this.filtroActual
                }
            })
            .then(response => {
                if (response.data.response === 'success') {
                    vm.sugerencias = response.data.data;

                    // Formateo de fechas
                    vm.sugerencias.forEach(sugerencia => {
                        if (sugerencia.FECHA_CREACION) {
                            sugerencia.FECHA_CREACION_FORMATEADA = vm.formatearFecha(sugerencia.FECHA_CREACION);
                        }
                    });

                    if (vm.table) {
                        vm.table.destroy();
                    }

                    vm.inicializarDataTable();
                } else {
                    Swal.fire('Error', response.data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error al cargar sugerencias:', error);
                Swal.fire('Error', 'No se pudieron cargar las sugerencias', 'error');
            });
        },

        inicializarDataTable() {
            // Definir columnas base
            const columnasBase = [
                {
                    data: 'ID',
                    width: '5%'
                },
                {
                    data: 'NOMBRE_CATEGORIA',
                    width: '15%'
                },
                {
                    data: 'MOTIVO',
                    width: '25%',
                    render: function(data) {
                        if (data && data.length > 100) {
                            return data.substring(0, 100) + '...';
                        }
                        return data || 'Sin motivo';
                    }
                },
                {
                    data: 'ID_USUARIO',
                    width: '8%',
                    render: function(data) {
                        return data || 'N/A';
                    }
                },
                {
                    data: 'USUARIO',
                    width: '10%',
                    render: function(data) {
                        return data || 'N/A';
                    }
                },
                {
                    data: 'NOMBRE_USUARIO',
                    width: '12%',
                    render: function(data) {
                        return data || 'N/A';
                    }
                },
                {
                    data: 'ESTATUS',
                    width: '10%',
                    render: function(data) {
                        let badgeClass = '';
                        switch(data) {
                            case 'APROBADO':
                                badgeClass = 'success';
                                break;
                            case 'RECHAZADO':
                                badgeClass = 'danger';
                                break;
                            case 'PENDIENTE':
                                badgeClass = 'warning';
                                break;
                            default:
                                badgeClass = 'secondary';
                        }
                        return `<span class="label label-lg label-light-${badgeClass} label-inline font-weight-bold">${data}</span>`;
                    }
                },
                {
                    data: 'FECHA_CREACION_FORMATEADA',
                    width: '12%'
                }
            ];

            // Configuración de columnas para DataTable
            const columnConfig = {
                0: { visible: true },
                1: { visible: true },
                2: { visible: true },
                3: { visible: true },
                4: { visible: true },
                5: { visible: true },
                6: { visible: true },
                7: { visible: true }
            };

            // Agregar columna de opciones solo si el filtro es PENDIENTE
            if (this.filtroActual === 'PENDIENTE') {
                columnasBase.push({
                    data: null,
                    width: '15%',
                    orderable: false,
                    render: function(data, type, full) {
                        return `
                            <div class="dropdown">
                                <button class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
                                        type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="#" onclick="app.aprobarSugerencia(${full.ID}); return false;">
                                        Aprobar
                                    </a>
                                    <a class="dropdown-item" href="#" onclick="app.rechazarSugerencia(${full.ID}); return false;">
                                        Rechazar
                                    </a>
                                </div>
                            </div>
                        `;
                    }
                });
                columnConfig[8] = { visible: true };
            } else {
                // Agregar columna invisible para mantener consistencia
                columnasBase.push({
                    data: null,
                    width: '0%',
                    orderable: false,
                    defaultContent: ''
                });
                columnConfig[8] = { visible: false };
            }

            this.table = $('#datatable-sugerencias').DataTable({
                pageLength: 10,
                dom: 'lrtip',
                lengthChange: false,
                responsive: true,
                searching: true,
                data: this.sugerencias,
                columns: columnasBase,
                columnDefs: [
                    { targets: 8, visible: this.filtroActual === 'PENDIENTE' }
                ],
                language: {
                    processing: "Procesando...",
                    lengthMenu: "Mostrar _MENU_ registros",
                    zeroRecords: "No se encontraron sugerencias",
                    emptyTable: "No hay datos disponibles",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    infoFiltered: "(filtrado de _MAX_ registros totales)",
                    search: "Buscar:",
                    paginate: {
                        first: "Primero",
                        last: "Último",
                        next: "Siguiente",
                        previous: "Anterior"
                    }
                },
                order: [[0, 'desc']]
            });
        },

        cambiarFiltro(nuevoFiltro) {
            this.filtroActual = nuevoFiltro;
            
            // Actualizar clases de los botones manualmente
            this.actualizarBotonesFiltro(nuevoFiltro);
            
            // Recargar datos
            this.cargarSugerencias();
        },

        actualizarBotonesFiltro(filtroActivo) {
            // Remover todas las clases activas
            $('#btn-pendientes').removeClass('btn-warning active').addClass('btn-light-warning');
            $('#btn-aprobadas').removeClass('btn-success active').addClass('btn-light-success');
            $('#btn-rechazadas').removeClass('btn-danger active').addClass('btn-light-danger');
            
            // Agregar clase activa al botón seleccionado
            switch(filtroActivo) {
                case 'PENDIENTE':
                    $('#btn-pendientes').removeClass('btn-light-warning').addClass('btn-warning active');
                    break;
                case 'APROBADO':
                    $('#btn-aprobadas').removeClass('btn-light-success').addClass('btn-success active');
                    break;
                case 'RECHAZADO':
                    $('#btn-rechazadas').removeClass('btn-light-danger').addClass('btn-danger active');
                    break;
            }
        },

        aprobarSugerencia(id) {
            const vm = this;
            
            Swal.fire({
                title: '¿Aprobar sugerencia?',
                text: "Esta categoría será aprobada y se creará automáticamente",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, aprobar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Procesando...',
                        text: 'Por favor espera',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const putData = {
                        ID: id,
                        ESTATUS: 'APROBADO'
                    };

                    axios.put(`${GLOBAL_APISERVER}/private/custom-blogui/update_sugerencia_categoria/`, putData)
                        .then(response => {
                            if (response.data.response === 'success') {
                                Swal.fire({
                                    title: '¡Aprobado!',
                                    text: response.data.message,
                                    icon: 'success',
                                    timer: 2000
                                });

                                vm.cargarSugerencias();
                            } else {
                                Swal.fire('Error', response.data.message, 'error');
                            }
                        })
                        .catch(error => {
                            let errorMsg = 'Ocurrió un error al procesar la solicitud';
                            if (error.response && error.response.data && error.response.data.message) {
                                errorMsg = error.response.data.message;
                            }
                            
                            Swal.fire('Error', errorMsg, 'error');
                        });
                }
            });
        },

        rechazarSugerencia(id) {
            const vm = this;
            
            Swal.fire({
                title: '¿Rechazar sugerencia?',
                text: "Esta sugerencia será marcada como rechazada",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, rechazar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Procesando...',
                        text: 'Por favor espera',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const putData = {
                        ID: id,
                        ESTATUS: 'RECHAZADO'
                    };

                    axios.put(`${GLOBAL_APISERVER}/private/custom-blogui/update_sugerencia_categoria/`, putData)
                        .then(response => {
                            if (response.data.response === 'success') {
                                Swal.fire({
                                    title: '¡Rechazado!',
                                    text: response.data.message,
                                    icon: 'success',
                                    timer: 2000
                                });

                                vm.cargarSugerencias();
                            } else {
                                Swal.fire('Error', response.data.message, 'error');
                            }
                        })
                        .catch(error => {              
                            let errorMsg = 'Ocurrió un error';
                            if (error.response && error.response.data && error.response.data.message) {
                                errorMsg = error.response.data.message;
                            }
                            
                            Swal.fire('Error', errorMsg, 'error');
                        });
                }
            });
        },

        formatearFecha(fecha) {
            if (!fecha) return '';

            try {
                const fechaObj = new Date(fecha);
                return fechaObj.toLocaleString('es-MX', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit'
                });
            } catch (e) {
                if (fecha.includes('-')) {
                    return fecha.substr(0, 10).split('-').reverse().join('/');
                }
                return fecha;
            }
        },   
        cargarCategorias() {
            const vm = this;
            
axios.get(`${GLOBAL_APISERVER}/private/custom-blogui/get_all_categorias/`, {
            params: {
                // Esto agrega un número único a la URL (ej: ?_t=123456789)
                // y fuerza al navegador a pedir los datos nuevos.
                _t: new Date().getTime()
            }
        })
        .then(response => {
                if (response.data.response === 'success') {
                    vm.categorias = response.data.data;

                    vm.categorias.forEach(cat => {
                        if (cat.FECHA_CREACION) {
                            cat.FECHA_CREACION_FORMATEADA = vm.formatearFecha(cat.FECHA_CREACION);
                        }
                        cat.IMAGEN_URL_COMPLETA = buildIconFullUrl(cat.IMAGEN_URL);
                    });

                    if (vm.tableCategorias) {
                        vm.tableCategorias.destroy();
                    }
                    vm.inicializarDataTableCategorias();
                } else {
                    Swal.fire('Error', 'No se pudieron cargar las categorías existentes', 'error');
                }
            })
            .catch(error => {
                console.error('Error al cargar categorías:', error);
                Swal.fire('Error', 'Error de red al cargar categorías', 'error');
            });
        },

        inicializarDataTableCategorias() {
            const vm = this;
            this.tableCategorias = $('#datatable-categorias').DataTable({
                pageLength: 10,
                dom: 'lrtip',
                lengthChange: false,
                responsive: true,
                searching: true,
                data: this.categorias,
                columns: [
                    { data: 'ID', width: '5%' },
                    {
                        data: 'IMAGEN_URL_COMPLETA', 
                        width: '10%',
                        orderable: false,
                        render: function(data) {
                            if (data) {
                                return `<img src="${data}" alt="Icono" style="width: 40px; height: 40px; border-radius: 4px; object-fit: cover;">`;
                            }
                            return 'Sin icono';
                        }
                    },
                    { data: 'NOMBRE', width: '40%' },
                    { data: 'FECHA_CREACION_FORMATEADA', width: '20%' },
                    {
                        data: null, 
                        width: '25%',
                        orderable: false,
                        render: function(data, type, full) {
                            return `
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"
                                            type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Opciones
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a class="dropdown-item" href="#" onclick="app.abrirModalEditar(${full.ID}); return false;">
                                            Editar
                                        </a>
                                        <a class="dropdown-item" href="#" onclick="app.eliminarCategoria(${full.ID}); return false;">
                                            Eliminar
                                        </a>
                                    </div>
                                </div>
                            `;
                        }
                    }
                ],
                language: { 
                    processing: "Procesando...",
                    lengthMenu: "Mostrar _MENU_ registros",
                    zeroRecords: "No se encontraron categorías",
                    emptyTable: "No hay categorías disponibles",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    infoFiltered: "(filtrado de _MAX_ registros totales)",
                    search: "Buscar:",
                    paginate: {
                        first: "Primero",
                        last: "Último",
                        next: "Siguiente",
                        previous: "Anterior"
                    }
                 },
                order: [[0, 'asc']]
            });
        },

        eliminarCategoria(id) {
            const categoria = this.categorias.find(cat => cat.ID == id); 

            if (!categoria) {
                Swal.fire('Error', 'No se pudo encontrar la categoría para eliminar. Intenta recargar la página.', 'error');
                return; 
            }
            
            Swal.fire({
                title: '¿Eliminar Categoría?',
                text: `¿Estás segura que quieres eliminar "${categoria.NOMBRE}"? Esta acción no se puede deshacer.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    
                    axios.delete(`${GLOBAL_APISERVER}/private/custom-blogui/delete_categoria/`, {
                        data: { ID: id } 
                    })
                    .then(response => {
                        if (response.data.response === 'success') {
                            Swal.fire('¡Eliminado!', response.data.message, 'success');
                            this.cargarCategorias(); 
                        } else {
                            Swal.fire('Error', response.data.message, 'error');
                        }
                    })
                    .catch(error => {
                        let errorMsg = 'Ocurrió un error';
                        if (error.response && error.response.data && error.response.data.message) {
                            errorMsg = error.response.data.message;
                        }
                        Swal.fire('Error', errorMsg, 'error');
                    });
                }
            });
        },

        abrirModalCrear() {
              this.modalModoEdicion = false;
              this.guardando = false;
              this.categoriaActual = { ID: null, NOMBRE: '', IMAGEN_URL: '' };
              this.croppedPreviewSrc = '';
              this.fileToUpload = null;
              this.modalVisible = true; 
        },

        abrirModalEditar(id) {
                  const categoria = this.categorias.find(cat => cat.ID == id);
                  if (!categoria) {
                  Swal.fire('Error', 'No se encontró la categoría', 'error');
            return;
                  }
              this.modalModoEdicion = true;
              this.guardando = false;
              this.categoriaActual = {
                    ID: categoria.ID,
                    NOMBRE: categoria.NOMBRE,
                    IMAGEN_URL: categoria.IMAGEN_URL || ''
                };

              this.croppedPreviewSrc = categoria.IMAGEN_URL_COMPLETA || '';
              this.fileToUpload = null;
              this.modalVisible = true; // Vue muestra el modal
        },

        cerrarModal() {
              this.modalVisible = false;
        },

        async guardarCategoria() {
            if (!this.categoriaActual.NOMBRE || this.categoriaActual.NOMBRE.trim() === '') {
                toastr.error('El nombre de la categoría es obligatorio.');
                return;
            }

            this.guardando = true;
            if (this.fileToUpload) {
                try {
                    const formData = new FormData();
                    formData.append("myFile", this.fileToUpload, this.fileToUpload.name); 
                    
                    const uploadResponse = await axios.post(`${GLOBAL_APISERVER}/public/repository/upload/`, formData, {
                        headers: { "Content-Type": "multipart/form-data" }
                    });

                    const ok = uploadResponse?.data?.response;
                    if (ok !== "ok" && ok !== "success") {
                         throw new Error("Error al subir imagen al repositorio");
                    }
                    const r = uploadResponse.data;
                    const rutaRelativa = r.path || r.filepath || r.filename || null;

                    if (!rutaRelativa) {
                         throw new Error("Upload sin ruta utilizable");
                    }

                    let cleanPath = rutaRelativa.replace(/^\//, '');
                    this.categoriaActual.IMAGEN_URL = cleanPath;
                    
                    toastr.success("Icono subido correctamente");

                } catch (error) {
                    console.error("Error al subir imagen:", error);
                    toastr.error("Error al subir el icono");
                    this.guardando = false;
                    return; 
                }
            }

            const endpoint = this.modalModoEdicion 
                ? `${GLOBAL_APISERVER}/private/custom-blogui/update_categoria/`
                : `${GLOBAL_APISERVER}/private/custom-blogui/create_categoria/`;

            const metodo = this.modalModoEdicion ? 'put' : 'post';
            const payload = {
                ID: this.categoriaActual.ID,
                NOMBRE: this.categoriaActual.NOMBRE,
                IMAGEN_URL: this.categoriaActual.IMAGEN_URL
            };

                 axios[metodo](endpoint, payload)
                .then(response => {
                    if (response.data.response === 'success') {
                        Swal.fire('¡Éxito!', response.data.message, 'success');
                        this.cerrarModal(); 
                        this.cargarCategorias(); 
                    } else {
                        Swal.fire('Error', response.data.message, 'error');
                    }
                })
                .catch(error => {
                    let errorMsg = 'Ocurrió un error al guardar';
                    if (error.response && error.response.data && error.response.data.message) {
                        errorMsg = error.response.data.message;
                    }
                    Swal.fire('Error de Conexión', errorMsg, 'error');
                })
                .finally(() => {
                    this.guardando = false;
                });
        },


        onFileChange(e) {
            const f = e.target.files[0];
            if (!f) return;
            e.target.value = null;
            
            if (!f.type.startsWith('image/')) {
                toastr.error('Solo se permiten imágenes.');
                return;
            }
            if (f.size > 10 * 1024 * 1024) { 
                toastr.error('Archivo demasiado grande (máx 10MB).');
                return;
            }
            this.fileToUpload = f;
            const reader = new FileReader();
            reader.onload = (ev) => {
                this.croppedPreviewSrc = ev.target.result; 
            };
            reader.readAsDataURL(f);
        },
        activarTabGestionar() {
            this.tabActivo = 'gestionar';
            if (!this.tableCategorias) {
                this.cargarCategorias();
            }
        },
    }
});