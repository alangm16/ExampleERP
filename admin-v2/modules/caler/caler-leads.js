// Asegúrate de tener axios y que los headers globales estén configurados
axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// Subheader Vue
const appCalerLeadsSubheader = new Vue({
    el: '#caler-leads-subheader',
    data: {
        filtroBusqueda: '',
        filtroFechaUltimo: '',
        filtroFechaProximo: '',
        filtroFecha: '',
        totalResultados: 0,
    },
   watch: {
        filtroBusqueda() {
            appCalerLeads.pagina_actual = 1;
            appCalerLeads.cargarLeads();
        },
        filtroFecha() {
            appCalerLeads.pagina_actual = 1;
            appCalerLeads.cargarLeads();
        }
    },
    methods: {
        agregarLead() {
            appCalerLeadsModal.abrirModal('nuevo');
        },
        limpiarFiltros() {
            this.filtroBusqueda = '';
            this.filtroFecha = '';
            appCalerLeads.pagina_actual = 1;
            appCalerLeads.cargarLeads();
        }
    }
});

// Tabla Vue
const appCalerLeads = new Vue({
    el: '#caler-leads-app',
    data: {
        leads: [],
        pagina_actual: 1,
        total_paginas: 1,
        total_registros: 0,
        limite: 12
    },
    mounted: function () {
        this.cargarLeads();
    },
    computed: {
        rangoMostrado() {
            const inicio = (this.pagina_actual - 1) * this.limite + 1;
            let fin = this.pagina_actual * this.limite;
            if (fin > this.total_registros) fin = this.total_registros;
            return { inicio, fin };
        }
    },
    methods: {
        cargarLeads: async function () {
            try {
               let params = {
                    pagina: this.pagina_actual,
                    limite: this.limite,
                    search: appCalerLeadsSubheader.filtroBusqueda || ''
                };

                if (appCalerLeadsSubheader.filtroFecha) {
                    params.fecha = appCalerLeadsSubheader.filtroFecha;
                }

                let response = await axios.get(GLOBAL_APISERVER + '/private/caler/leads', { params }
                );

                this.leads = response.data.data || [];
                this.total_registros = response.data.total_registros || 0;
                this.total_paginas = response.data.total_paginas || 1;
                appCalerLeadsSubheader.totalResultados = this.total_registros;
            } catch (error) {
                console.error(error);
            }
        },

        cambiarPagina: async function (pagina) {
            if (pagina < 1 || pagina > this.total_paginas) {
                return;
            }
            this.pagina_actual = pagina;
            await this.cargarLeads();
        },

        irAPagina(pagina) {
        if (pagina < 1 || pagina > this.total_paginas) return;
        this.pagina_actual = pagina;
        this.cargarLeads();
        },

        paginaAnterior: async function () {
            await this.cambiarPagina(this.pagina_actual - 1);
        },

        paginaSiguiente: async function () {
            await this.cambiarPagina(this.pagina_actual + 1);
        },

        eliminarLead: function (id_lead) {
            let self = this;
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción no se puede deshacer",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then(async function (result) {
                if (result.value) {
                    try {
                        await axios.patch(GLOBAL_APISERVER + '/private/caler/leads/' + id_lead);
                        Swal.fire({
                            title: "¡Lead eliminado!",
                            text: "El lead ha sido eliminado exitosamente",
                            icon: "success",
                            timer: 2000
                        });
                        await self.cargarLeads();
                    } catch (error) {
                        console.error('Error al eliminar lead:', error);
                        Swal.fire({
                            title: "Error al eliminar",
                            text: error.response?.data?.message || "Ocurrió un error al eliminar el lead",
                            icon: "error"
                        });
                    }
                }
            });
        },
        verDetallesLead: function (id_lead) {
            const url = `./?view=caler-leads-detalle&menu=caler-leads-detalle&id=${id_lead}`;
            window.open(url, '_blank');
        },
        editarLead: function (lead) {
            appCalerLeadsModal.abrirModal('editar', lead);
        },
        llamarLead: function (telefono) {
            const wa = telefono.replace(/\D/g, "")
            window.open(`https://wa.me/${wa}`)
        },
        formatearFecha(fecha) {
            if (!fecha) return '';
            const [year, month, day] = fecha.split('-');
            return `${day}/${month}/${year}`;
        }
    }
});

// Modal Vue
const appCalerLeadsModal = new Vue({
    el: '#caler-leads-modal',
    data: {
        modalModo: '', // 'nuevo', 'editar'
        leadSeleccionado: {
            NOMBRE: '',
            EMAIL: '',
            EXTENSION: '',
            TELEFONO: '',
            EMPRESA: '',
            NOTAS: '',
            FECHA_ULTIMO_CONTACTO: null,
            FECHA_PROXIMO_CONTACTO: null
        }
    },
    methods: {
        abrirModal: function (modo, lead) {
            this.modalModo = modo;
            if (lead) {
                this.leadSeleccionado = Object.assign({}, lead);
            } else {
                this.leadSeleccionado = {
                    NOMBRE: '',
                    EMAIL: '',
                    EXTENSION: '',
                    TELEFONO: '',
                    EMPRESA: '',
                    NOTAS: '',
                    FECHA_ULTIMO_CONTACTO: null,
                    FECHA_PROXIMO_CONTACTO: null
                };
            }
            $('#caler-leads-modal').modal('show');
        },
        soloNumerosTelefono() {
            this.leadSeleccionado.TELEFONO = this.leadSeleccionado.TELEFONO
                    .replace(/\D/g, '')
                    .slice(0, 10);
        },
        soloNumerosExtension() {
            if (!this.leadSeleccionado.EXTENSION) return;
            this.leadSeleccionado.EXTENSION = this.leadSeleccionado.EXTENSION
                    .replace(/\D/g, '')
                    .slice(0, 4); 
        },
        guardarLead: async function() {
            // Validar campos obligatorios
            if (!this.leadSeleccionado.NOMBRE || !this.leadSeleccionado.NOMBRE.trim()) {
                Swal.fire({
                    title: "Campo obligatorio",
                    text: "El campo Nombre es obligatorio",
                    icon: "warning"
                });
                return;
            }

            if (!this.leadSeleccionado.EMAIL || !this.leadSeleccionado.EMAIL.trim()) {
                Swal.fire({
                    title: "Campo obligatorio",
                    text: "El campo Email es obligatorio",
                    icon: "warning"
                });
                return;
            }

            if (!this.leadSeleccionado.TELEFONO || !this.leadSeleccionado.TELEFONO.trim()) {
                Swal.fire({
                    title: "Campo obligatorio",
                    text: "El campo Teléfono es obligatorio",
                    icon: "warning"
                });
                return;
            }

            if (this.leadSeleccionado.TELEFONO.length < 10) {
                Swal.fire({
                    title: "Teléfono incompleto",
                    text: "El teléfono debe contener 10 dígitos",
                    icon: "warning"
                });
                return;
            }
            
            // Validar formato de email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(this.leadSeleccionado.EMAIL)) {
                Swal.fire({
                    title: "Email inválido",
                    text: "Por favor ingresa un email válido",
                    icon: "warning"
                });
                return;
            }

            let status = "";
            try {
                if (this.modalModo === "nuevo") {
                    await axios.post(GLOBAL_APISERVER + '/private/caler/leads', this.leadSeleccionado);
                    status = "guardado";
                } else {
                    await axios.put(GLOBAL_APISERVER + `/private/caler/leads/${this.leadSeleccionado.ID}`, this.leadSeleccionado);
                    status = "actualizado";
                }

                Swal.fire({
                    title: `¡Lead ${status}!`,
                    text: `Registro ${status} exitosamente`,
                    icon: "success",
                    timer: 3000
                })

                await appCalerLeads.cargarLeads();
                $('#caler-leads-modal').modal('hide');
            } catch (error) {
                console.error('Error al guardar lead:', error);

                // Detectar si es un error de email duplicado
                const errorMsg = error.response?.data?.message || error.response?.data?.data || '';
                const isDuplicateEmail = errorMsg.includes('Duplicate entry') && errorMsg.includes('EMAIL');

                if (isDuplicateEmail) {
                    Swal.fire({
                        title: "Email ya registrado",
                        html: `<p>El correo electrónico <strong>${this.leadSeleccionado.EMAIL}</strong> ya está registrado en el sistema.</p>
                               <p>Por favor, utiliza un correo diferente.</p>`,
                        icon: "warning",
                        confirmButtonText: "Entendido"
                    });
                } else {
                    // Mostrar error genérico
                    Swal.fire({
                        title: error.response?.data?.title || "Error",
                        html: error.response?.data?.message || "Ocurrió un error al guardar el lead",
                        icon: "error",
                    });
                }
            }
        }
    }
});

const appCalerLeadsImportar = new Vue({
    el: '#caler-leads-importar-modal',
    data: {
        archivos: [],
        subiendo: false,
        resultadoImportacion: null
    },
    methods: {
        procesarMensajeError(error) {
            const errorLower = error.toLowerCase();

            if (errorLower.includes('duplicate entry') || errorLower.includes('duplicate key') || errorLower.includes('duplicado')) {
                const emailMatch = error.match(/[\w\.-]+@[\w\.-]+\.\w+/);
                const email = emailMatch ? emailMatch[0] : 'email no identificado';
                return `El email "${email}" ya existe en el sistema. Este registro fue omitido.`;
            }

            if (errorLower.includes('nombre') && (errorLower.includes('required') || errorLower.includes('obligatorio'))) {
                return 'Se encontró un registro sin nombre. Este campo es obligatorio.';
            }

            if (errorLower.includes('email') && (errorLower.includes('required') || errorLower.includes('obligatorio'))) {
                return 'Se encontró un registro sin email. Este campo es obligatorio.';
            }

            if (errorLower.includes('telefono') && (errorLower.includes('required') || errorLower.includes('obligatorio'))) {
                return 'Se encontró un registro sin teléfono. Este campo es obligatorio.';
            }

            if (errorLower.includes('invalid email') || errorLower.includes('email inválido') || errorLower.includes('formato de email')) {
                return 'Se encontró un email con formato inválido. Verifique que todos los emails tengan el formato correcto (ejemplo@dominio.com).';
            }

            if (errorLower.includes('connection') || errorLower.includes('conexión')) {
                return 'Error de conexión con la base de datos. Intente nuevamente en unos momentos.';
            }

            if (errorLower.includes('excel') || errorLower.includes('.xlsx') || errorLower.includes('archivo')) {
                return 'Error al procesar el archivo Excel. Verifique que el archivo no esté corrupto y tenga el formato correcto.';
            }

            return `Error: ${error}`;
        },
        onFileChange(e) {
            this.archivos = Array.from(e.target.files);
        },
        async subirExcel() {
            if (this.archivos.length === 0) return;
            this.subiendo = true;
            try {
                let formData = new FormData();
                this.archivos.forEach(file => formData.append('files[]', file));

                const response = await axios.post(
                    GLOBAL_APISERVER + '/private/caler/import_leads_excel',
                    formData,
                    { headers: { 'Content-Type': 'multipart/form-data' } }
                );

                this.resultadoImportacion = response.data;

                const errores = response.data && response.data.errores && response.data.errores.length > 0;
                const status = (response.data && response.data.status) ? response.data.status : 'importado';

                if (errores) {
                    let errorResumen = response.data.errores.join('<br>');
                    await Swal.fire({
                        title: 'Resumen de la importación',
                        html: `
                            <b>Leads importados correctamente:</b> ${response.data.leads_importados || 0}<br><br>
                            <b>Errores:</b><br>
                            <pre style="text-align:left;white-space:pre-wrap;">${errorResumen}</pre>
                        `,
                        icon: "warning",
                        width: 600
                    }).then(() => {
                        this.cerrarYRecargar();
                    });
                } else {
                    // Mostrar éxito sin temporizador
                    await Swal.fire({
                        title: `¡Lead ${status}!`,
                        text: `Registro ${status} exitosamente`,
                        icon: "success"
                        // No ponemos timer, requiere acción del usuario
                    }).then(() => {
                        // Al cerrar la alerta, cerrar el modal y recargar leads
                        this.cerrarYRecargar();
                    });
                }

            } catch (err) {
                console.error("Error en la importación:", err);
                Swal.fire({
                    title: 'Error',
                    text: (err.response && err.response.data && err.response.data.message) || 'Ocurrió un error al importar.',
                    icon: 'error'
                });
            }
            this.subiendo = false;
        },
        cerrarYRecargar() {
            this.archivos = [];
            this.resultadoImportacion = null;
            $('#caler-leads-importar-modal').modal('hide');
            appCalerLeads.cargarLeads();
        }
    }
});

window.abrirImportarModal = function () {
    appCalerLeadsImportar.archivos = [];
    appCalerLeadsImportar.resultadoImportacion = null;
    $('#caler-leads-importar-modal').modal('show');
};