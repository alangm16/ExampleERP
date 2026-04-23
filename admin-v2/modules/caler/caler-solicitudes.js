axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

// Subheader Vue
const appCalerCotizacionesSubheader = new Vue({
    el: '#caler-cotizaciones-subheader',
    data: {
        filtroBusqueda: '',
        filtroEstatus: '',
        filtroModalidad: '',
        totalResultados: 0
    },
    methods: {
        nuevaCotizacion() {
            console.log('Nueva cotización');
        }
    },
    watch: {
    filtroBusqueda() { this.$emit('filtro-cambiado'); },
    filtroEstatus() { this.$emit('filtro-cambiado'); },
    filtroModalidad() { this.$emit('filtro-cambiado'); }
    }
});

const appCalerCotizaciones = new Vue({
    el: '#caler-cotizaciones-app',
    data: {
        cotizaciones: [],
        cotizacionDetalle: null,
        cotizacionParaEstado: null,
        nuevoEstado: "",
        pagina_actual: 1,
        total_paginas: 0,
        total_registros: 0,
        limite: 13,
        // Configuración para calcular totales/retenciones y descuentos (para comparativa múltiple)
        config: {
            desc_3_participantes: 0,
            desc_mas_3_participantes: 0,
            desc_1semana: 0,
            desc_2semanas: 0,
            desc_remoto: 0,
            iva: 0,
            ret_isr: 0,
            ret_iva: 0,
        },
        estatusDisponibles: [
            { valor: 'Solicitada', label: 'Solicitadas', clase: 'badge-warning' },
            { valor: 'Trabajando', label: 'Trabajando', clase: 'badge-info' },
            { valor: 'Enviada', label: 'Enviadas', clase: 'badge-primary' },
            { valor: 'Aprobada', label: 'Aprobadas', clase: 'badge-success' },
            { valor: 'Rechazada', label: 'Rechazadas', clase: 'badge-danger' }
        ],
        opcionesCambioEstado: ['Trabajando', 'Enviada', 'Aprobada', 'Rechazada'],
        // Variables para el modal de comparativa múltiple (aunque no lo usemos, están en el PHP)
        grupoComparativa: [],
        comparativaCurso: '',
        comparativaHoras: '',
        comparativaFecha: '',
        comparativaMostrarMoral: false,
        comparativaMostrarFisica: false
    },
    methods: {
        // Carga configuración pública para poder calcular totales de comparativa (IVA/retenciones/desc.)
        obtenerConfiguracion: async function () {
            try {
                const url = `${GLOBAL_APISERVER}/public/caler/obtener_configuracion`;
                const res = await axios.get(url);
                if (res.data && res.data.response === 'success') {
                    const descuentos = res.data.data.descuentos || [];
                    const impuestos = res.data.data.impuestos || [];
                    const getPorcentaje = (arr, tipo) => {
                        const found = arr.find(x => x.TIPO === tipo);
                        return found ? parseFloat(found.PORCENTAJE) : 0;
                    };
                    this.config.desc_3_participantes = getPorcentaje(descuentos, 'TRES_PARTICIPANTES');
                    this.config.desc_mas_3_participantes = getPorcentaje(descuentos, 'MAS_TRES_PARTICIPANTES');
                    this.config.desc_1semana = getPorcentaje(descuentos, 'PAGO_ANTICIPADO_1_SEMANA');
                    this.config.desc_2semanas = getPorcentaje(descuentos, 'PAGO_ANTICIPADO_2_SEMANAS');
                    this.config.desc_remoto = getPorcentaje(descuentos, 'VIA_REMOTA');
                    this.config.iva = getPorcentaje(impuestos, 'IVA_GENERAL');
                    this.config.ret_isr = getPorcentaje(impuestos, 'RETENCION_ISR_MORAL');
                    this.config.ret_iva = getPorcentaje(impuestos, 'RETENCION_IVA_MORAL');
                }
            } catch (e) {
                // No bloquear por error de configuración
                console.warn('[caler-solicitudes] No se pudo cargar configuración pública para comparativa');
            }
        },

        getCotizaciones: async function () {
            let url = `${GLOBAL_APISERVER}/private/caler/obtener-cotizaciones`;
            const params = new URLSearchParams();
            params.append('pagina', this.pagina_actual);
            params.append('limite', this.limite);

            if (appCalerCotizacionesSubheader.filtroEstatus)
                params.append('estatus', appCalerCotizacionesSubheader.filtroEstatus);
            if (appCalerCotizacionesSubheader.filtroModalidad)
                params.append('modalidad', appCalerCotizacionesSubheader.filtroModalidad);
            if (appCalerCotizacionesSubheader.filtroBusqueda)
                params.append('busqueda', appCalerCotizacionesSubheader.filtroBusqueda);

            try {
                let response = await axios.get(`${url}?${params.toString()}`);
                const data = response.data;

                if (data.response === 'success') {
                    // Datos ya filtrados y paginados desde backend
                    this.cotizaciones = data.data || [];
                    this.total_registros = data.total_registros || 0;
                    this.total_paginas = data.total_paginas || 1;
                    appCalerCotizacionesSubheader.totalResultados = this.total_registros;
                } else {
                    this.cotizaciones = [];
                    this.total_registros = 0;
                    this.total_paginas = 1;
                    appCalerCotizacionesSubheader.totalResultados = 0;
                }
            } catch (error) {
                console.error('Error al cargar cotizaciones:', error);
                this.cotizaciones = [];
                this.total_registros = 0;
                this.total_paginas = 1;
                appCalerCotizacionesSubheader.totalResultados = 0;
                alert('No se pudieron cargar las cotizaciones');
            }
        },

        cambiarPagina: async function (pagina) {
            if (pagina < 1 || pagina > this.total_paginas) return;
            this.pagina_actual = pagina;
            await this.getCotizaciones();
        },

        paginaAnterior: async function () { await this.cambiarPagina(this.pagina_actual - 1); },
        paginaSiguiente: async function () { await this.cambiarPagina(this.pagina_actual + 1); },

        filtrarPorEstatus: function (estatus) {
            if (appCalerCotizacionesSubheader.filtroEstatus === estatus) {
                appCalerCotizacionesSubheader.filtroEstatus = '';
            } else {
                appCalerCotizacionesSubheader.filtroEstatus = estatus;
            }
            this.pagina_actual = 1;
            this.getCotizaciones();
        },

        filtrarPorModalidad: function (modalidad) {
            if (appCalerCotizacionesSubheader.filtroModalidad === modalidad) {
                appCalerCotizacionesSubheader.filtroModalidad = '';
            } else {
                appCalerCotizacionesSubheader.filtroModalidad = modalidad;
            }
            this.pagina_actual = 1;
            this.getCotizaciones();
        },

        filtrarPorBusqueda: function (texto) {
            appCalerCotizacionesSubheader.filtroBusqueda = texto;
            this.pagina_actual = 1;
            this.getCotizaciones();
        },

        obtenerClaseEstatus: function (estatus) {
            const clases = {
                'Solicitada': 'badge-warning',
                'Trabajando': 'badge-info',
                'Enviada': 'badge-primary',
                'Aprobada': 'badge-success',
                'Rechazada': 'badge-danger'
            };
            return clases[estatus] || 'badge-secondary';
        },
        resumenParticipantes: function (cotizacion) {
            if (Array.isArray(cotizacion._grupoMultiples) && cotizacion._grupoMultiples.length > 1) {
                const valores = cotizacion._grupoMultiples
                    .map(x => Number(x.CANTIDAD_PARTICIPANTES) || 0)
                    .filter(n => !Number.isNaN(n));
                if (!valores.length) return '';
                const min = Math.min(...valores);
                const max = Math.max(...valores);
                return (min === max) ? String(min) : `${min}–${max}`;
            }
            return cotizacion.CANTIDAD_PARTICIPANTES;
        },
        formatearFecha: function (fecha) {
            if (!fecha) return '';
            const fechaOriginal = new Date(fecha);
            const fechaCorregida = new Date(fechaOriginal.getTime() + fechaOriginal.getTimezoneOffset() * 60000);
            return fechaCorregida.toLocaleDateString('es-ES', {
                year: 'numeric', month: 'short', day: 'numeric'
            });
        },
        formatearMoneda(valor) {
            return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(Number(valor) || 0);
        },
        calcularDescuentoPorParticipantes(participantes) {
            let desc = 0;
            if (Number(participantes) === 3) desc = this.config.desc_3_participantes || 0;
            else if (Number(participantes) > 3) desc = this.config.desc_mas_3_participantes || 0;
            return desc;
        },
        calcularFechaMaximaPago(validez, pago) {
            if (!validez) return '';
            let dias = 0;
            if (pago === '1 semana antes' || pago === '1') dias = 7;
            else if (pago === '2 semanas antes' || pago === '2') dias = 14;

            // Usar la misma lógica de formatearFecha para evitar problemas de zona horaria
            const fechaOriginal = new Date(validez);
            if (isNaN(fechaOriginal.getTime())) return '';

            // Compensar la zona horaria primero
            const fechaCorregida = new Date(fechaOriginal.getTime() + fechaOriginal.getTimezoneOffset() * 60000);

            // Luego restar los días de anticipación
            fechaCorregida.setDate(fechaCorregida.getDate() - dias);

            const dd = String(fechaCorregida.getDate()).padStart(2, '0');
            const mm = String(fechaCorregida.getMonth() + 1).padStart(2, '0');
            const yy = fechaCorregida.getFullYear();
            return `${dd}/${mm}/${yy}`;
        },

        // Calcular fecha real del curso desde la fecha máxima de pago (inverso)
        calcularFechaCursoDesdeValidez(validez, pago) {
            if (!validez) return '';
            let dias = 0;
            if (pago === '1 semana antes' || pago === '1') dias = 7;
            else if (pago === '2 semanas antes' || pago === '2') dias = 14;

            const fechaOriginal = new Date(validez);
            if (isNaN(fechaOriginal.getTime())) return '';

            // Compensar la zona horaria primero
            const fechaCorregida = new Date(fechaOriginal.getTime() + fechaOriginal.getTimezoneOffset() * 60000);

            // SUMAR los días de anticipación para obtener la fecha del curso
            fechaCorregida.setDate(fechaCorregida.getDate() + dias);

            const dd = String(fechaCorregida.getDate()).padStart(2, '0');
            const mm = String(fechaCorregida.getMonth() + 1).padStart(2, '0');
            const yy = fechaCorregida.getFullYear();
            return `${dd}/${mm}/${yy}`;
        },
        calcularTotalesAmbos(c) {
            // Recalcular total Moral y Física desde SUBTOTAL/DESCUENTO e impuestos
            const subtotal = Number(c.SUBTOTAL || 0);
            const descuento = Number(c.DESCUENTO || 0);
            const base = subtotal + descuento;
            const iva = base * (this.config.iva / 100);
            const retISR = base * (this.config.ret_isr / 100);
            const retIVA = iva * (this.config.ret_iva / 100);
            const totalMoral = subtotal + iva - retISR - retIVA;
            const totalFisica = subtotal + iva;
            return { totalMoral, totalFisica };
        },

        verDetalle: function (cotizacion) {
            // Decidir por tipo de cotización reportado por backend
            const tipo = String(cotizacion.TIPO_COTIZACION || '').toLowerCase();
            // Si es múltiple, mostrar comparativa (usar grupo si viene adjunto; fallback al propio registro)
            if (tipo === 'multiple') {
                const grupo = (Array.isArray(cotizacion._grupoMultiples) && cotizacion._grupoMultiples.length
                    ? cotizacion._grupoMultiples.slice().sort((a, b) => (a.ID || 0) - (b.ID || 0))
                    : [cotizacion]);

                // Determinar columnas de totales a mostrar (según tipos presentes en grupo)
                const tipos = grupo.map(x => (x.TIPO_CLIENTE || '').trim());
                const tieneMoral = tipos.includes('Persona Moral') || tipos.includes('Ambos');
                const tieneFisica = tipos.includes('Persona Física') || tipos.includes('Ambos');

                let html = `
                    <div style="font-family: Arial, sans-serif; padding: 20px;">
                        <!-- SECCIÓN 1: Información del Solicitante -->
                        <div style="margin-bottom:24px; border: 1px solid #e3e6e8; border-radius: 8px; overflow: hidden;">
                            <div style="font-size:1.08em; margin-bottom:8px; padding: 12px 16px; background: #f8f9fa;">
                                <i class="fas fa-user" style="margin-right: 8px; color: #0456cc;"></i>Información del solicitante:
                            </div>
                            <div style="padding: 16px;">
                                <table class="table table-sm mb-0" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th style="width:43%; padding-left:32px;">CONCEPTO</th>
                                            <th style="width:57%; padding-right:32px; text-align:right;">DETALLE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="padding: 8px 32px;">Nombre:</td>
                                            <td style="padding: 8px 32px; text-align:right;">${cotizacion.NOMBRE_LEAD || 'No disponible'}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 8px 32px;">Email:</td>
                                            <td style="padding: 8px 32px; text-align:right;">${cotizacion.EMAIL_LEAD || 'No disponible'}</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 8px 32px;">Teléfono:</td>
                                            <td style="padding: 8px 32px; text-align:right;">${cotizacion.TELEFONO_LEAD || 'No disponible'}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- SECCIÓN 2: Información del Curso -->
                        <div style="margin-bottom:24px; border: 1px solid #e3e6e8; border-radius: 8px; overflow: hidden;">
                            <div style="font-size:1.08em; margin-bottom:8px; padding: 12px 16px; background: #f8f9fa;">
                                <i class="fas fa-book" style="margin-right: 8px; color: #0456cc;"></i>Información del curso:
                            </div>
                            <div style="padding: 16px;">
                                <table style="width:100%;margin-top:16px;margin-bottom:16px;border-collapse:separate;border-spacing:0 4px;">
                                    <thead>
                                        <tr style="background:#0456cc;color:#fff;">
                                            <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Nombre del curso</th>
                                            <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${cotizacion.NOMBRE_CURSO || cotizacion.CURSO_NOMBRE || ''}</td>
                                            <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${cotizacion.FECHA_CURSO ? this.formatearFecha(cotizacion.FECHA_CURSO) : this.calcularFechaCursoDesdeValidez(cotizacion.VALIDEZ_COTIZACION, cotizacion.PAGO_ANTICIPADO)}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- SECCIÓN 3: Comparativa Detallada -->
                        <div style="border: 1px solid #e3e6e8; border-radius: 8px; overflow: hidden;">
                            <div style="font-size:1.08em; margin-bottom:8px; padding: 12px 16px; background: #f8f9fa;">
                                <i class="fas fa-chart-bar" style="margin-right: 8px; color: #0456cc;"></i>Comparativa detallada:
                            </div>
                            <div style="padding: 16px;">
                                <div style="margin-bottom:20px;padding:16px;background:#f5f5f5;border-radius:8px;">
                                    A continuación le presentamos una comparativa detallada de cotizaciones según la cantidad de participantes, modalidad y políticas de descuento vigentes consultadas:
                                </div>
                        <table style="width:100%;margin-bottom:16px;border-collapse:separate;border-spacing:0 4px;">
                            <thead>
                                <tr style="background:#0456cc;color:#fff;">
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Número de participantes</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Descuento por número de participantes</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Semanas de anticipación</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Vía remota (si/no)</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Descuento total</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Fecha máxima de pago</th>
                                    ${tieneMoral ? `<th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Total a pagar si es persona moral</th>` : ''}
                                    ${tieneFisica ? `<th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Total a pagar si es persona física</th>` : ''}
                                    <th style="padding:10px 10px;min-width:90px;border:1px solid #e5e7eb;text-align:center;">Usted ahorra</th>
                                </tr>
                            </thead>
                            <tbody>`;

                grupo.forEach(c => {
                    const desc_part = this.calcularDescuentoPorParticipantes(Number(c.CANTIDAD_PARTICIPANTES));

                    let descTotalPct = desc_part; // Descuento por participantes

                    // Descuento por pago anticipado
                    if (c.PAGO_ANTICIPADO === '1 semana antes' || c.PAGO_ANTICIPADO === '1') {
                        descTotalPct += this.config.desc_1semana;
                    } else if (c.PAGO_ANTICIPADO === '2 semanas antes' || c.PAGO_ANTICIPADO === '2') {
                        descTotalPct += this.config.desc_2semanas;
                    }

                    // Descuento por modalidad remota/virtual
                    if (c.MODALIDAD === 'Virtual' || c.MODALIDAD === 'Remota') {
                        descTotalPct += this.config.desc_remoto;
                    }

                    const fechaMaxPago = c.FECHA_CURSO
                        ? this.calcularFechaMaximaPago(c.FECHA_CURSO, c.PAGO_ANTICIPADO)
                        : this.formatearFecha(c.VALIDEZ_COTIZACION);
                    const esRemota = (c.MODALIDAD === 'Virtual') ? 'Sí' : 'No';

                    let colsTotales = '';
                    if ((c.TIPO_CLIENTE || '').trim() === 'Ambos') {
                        // Para "Ambos", el TOTAL guardado es para Persona Física (sin retenciones)
                        // TOTAL = subtotal (después de descuentos) + IVA
                        const totalFisica = Number(c.TOTAL) || 0;

                        // Obtener subtotal sin IVA desde el TOTAL
                        const tasaIVA = this.config.iva / 100;
                        const subtotal = totalFisica / (1 + tasaIVA);
                        const iva = subtotal * tasaIVA;

                        // Retenciones sobre el subtotal (después de descuentos)
                        const retISR = subtotal * (this.config.ret_isr / 100);
                        const retIVA = iva * (this.config.ret_iva / 100);

                        // Total Moral = Total Física - retenciones
                        const totalMoral = totalFisica - retISR - retIVA;

                        if (tieneMoral) colsTotales += `<td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;text-align:center;">${this.formatearMoneda(totalMoral)}</td>`;
                        if (tieneFisica) colsTotales += `<td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;text-align:center;">${this.formatearMoneda(totalFisica)}</td>`;
                    } else if ((c.TIPO_CLIENTE || '').trim() === 'Persona Física') {
                        if (tieneMoral) colsTotales += `<td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">—</td>`;
                        if (tieneFisica) colsTotales += `<td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;text-align:center;">${this.formatearMoneda(c.TOTAL)}</td>`;
                    } else {
                        if (tieneMoral) colsTotales += `<td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;text-align:center;">${this.formatearMoneda(c.TOTAL)}</td>`;
                        if (tieneFisica) colsTotales += `<td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">—</td>`;
                    }

                    // CALCULAR AHORRO (igual que en el correo)
                    const precioCurso = Number(c.PRECIO_CURSO) || 150;
                    const base = precioCurso * Number(c.CANTIDAD_PARTICIPANTES);
                    const montoDescuento = base * (descTotalPct / 100);

                    html += `
                        <tr>
                            <td style=\"padding:10px 8px;border:1px solid #e5e7eb;text-align:center;\">${c.CANTIDAD_PARTICIPANTES}</td>
                            <td style=\"padding:10px 8px;border:1px solid #e5e7eb;text-align:center;\">${desc_part}%</td>
                            <td style=\"padding:10px 8px;border:1px solid #e5e7eb;text-align:center;\">${c.PAGO_ANTICIPADO || 'Sin anticipación'}</td>
                            <td style=\"padding:10px 8px;border:1px solid #e5e7eb;text-align:center;\">${esRemota}</td>
                            <td style=\"padding:10px 8px;border:1px solid #e5e7eb;text-align:center;\">${descTotalPct}%</td>
                            <td style=\"padding:10px 8px;border:1px solid #e5e7eb;text-align:center;\">${fechaMaxPago}</td>
                            ${colsTotales}
                            <td style=\"padding:10px 10px;min-width:90px;border:1px solid #e5e7eb;text-align:center;\">${this.formatearMoneda(montoDescuento)}</td>
                        </tr>`;
                });

                html += `</tbody></table>
                                <div style="background:#fff8e1;padding:16px;border-radius:8px;font-size:15px;margin-top:16px;">
                                    <span style="color:#f5a623;">Nota:</span> Los montos en <span style="color:#c00;">rojo</span> ya incluyen IVA, descuento y retenciones aplicables.
                                </div>
                            </div>
                        </div>
                    </div>`;

                Swal.fire({
                    title: '<div style="background: #ffffff; color: #000000; padding: 10px 20px 15px 20px; margin: -20px -20px 10px -20px; border: none;"><h5 style="margin: 0; font-weight: normal; color: #000000;">Detalle de cotización múltiple</h5></div>',
                    html: html,
                    width: '95%',
                    heightAuto: false,
                    showCloseButton: true,
                    showCancelButton: true,
                    showConfirmButton: true,
                    cancelButtonText: '<i class="fas fa-paper-plane mr-2"></i>Enviar Cotización',
                    confirmButtonText: '<i class="fas fa-times mr-2"></i>Cerrar',
                    customClass: {
                        popup: 'swal2-cotizacion-modal swal2-cotizacion-modal-large',
                        content: 'swal2-cotizacion-content',
                        title: 'swal2-title-white',
                        cancelButton: 'swal2-btn-enviar-custom',
                        confirmButton: 'mi-boton-cerrar-custom'
                    },
                    onOpen: () => {
                        const popup = Swal.getPopup();
                        if (popup) {
                            popup.style.height = '90vh';
                            popup.style.maxHeight = '90vh';
                            popup.style.minHeight = '80vh';
                            const content = popup.querySelector('.swal2-html-container');
                            if (content) {
                                content.style.height = '75vh';
                                content.style.maxHeight = '75vh';
                                content.style.overflowY = 'auto';
                                content.style.padding = '20px';
                            }
                            const container = popup.querySelector('.swal2-content');
                            if (container) {
                                container.style.height = '80vh';
                                container.style.maxHeight = '80vh';
                            }

                            setTimeout(() => {
                                // Estilizar botón Enviar Cotización (cancelButton - ahora a la izquierda)
                                const cancelBtn = popup.querySelector('.swal2-cancel');
                                if (cancelBtn) {
                                    cancelBtn.className = 'swal2-cancel swal2-btn-enviar-custom';
                                    cancelBtn.style.setProperty('background-color', '#d4e4ff', 'important');
                                    cancelBtn.style.setProperty('background', '#d4e4ff', 'important');
                                    cancelBtn.style.setProperty('border-color', '#d4e4ff', 'important');
                                    cancelBtn.style.setProperty('color', '#0456cc', 'important');
                                    cancelBtn.style.setProperty('background-image', 'none', 'important');
                                    cancelBtn.style.setProperty('box-shadow', 'none', 'important');
                                    cancelBtn.style.setProperty('opacity', '1', 'important');
                                    cancelBtn.style.setProperty('padding', '0.5rem 1rem', 'important');
                                    cancelBtn.style.setProperty('font-size', '1rem', 'important');
                                    cancelBtn.style.setProperty('border-radius', '0.375rem', 'important');
                                    cancelBtn.style.setProperty('min-width', '180px', 'important');
                                    cancelBtn.style.setProperty('order', '1', 'important');
                                    cancelBtn.style.setProperty('margin-right', '10px', 'important');
                                    cancelBtn.style.setProperty('outline', 'none', 'important');
                                    cancelBtn.style.setProperty('border', '1px solid #d4e4ff', 'important');

                                    cancelBtn.addEventListener('mouseenter', function () {
                                        this.style.setProperty('background-color', '#0456cc', 'important');
                                        this.style.setProperty('background', '#0456cc', 'important');
                                        this.style.setProperty('border-color', '#0456cc', 'important');
                                        this.style.setProperty('border', '1px solid #0456cc', 'important');
                                        this.style.setProperty('color', '#fff', 'important');
                                    });

                                    cancelBtn.addEventListener('mouseleave', function () {
                                        this.style.setProperty('background-color', '#d4e4ff', 'important');
                                        this.style.setProperty('background', '#d4e4ff', 'important');
                                        this.style.setProperty('border-color', '#d4e4ff', 'important');
                                        this.style.setProperty('border', '1px solid #d4e4ff', 'important');
                                        this.style.setProperty('color', '#0456cc', 'important');
                                    });

                                    // Agregar evento click para enviar cotización
                                    cancelBtn.addEventListener('click', async (e) => {
                                        e.preventDefault();
                                        e.stopPropagation();
                                        Swal.close();
                                        await this.enviarCorreoCotizacion(cotizacion);
                                    });
                                }

                                // Estilizar botón Cerrar (confirmButton - ahora a la derecha)
                                const confirmBtn = popup.querySelector('.swal2-confirm');
                                if (confirmBtn) {
                                    confirmBtn.className = 'swal2-confirm mi-boton-cerrar-custom';
                                    confirmBtn.style.setProperty('background-color', '#d4e4ff', 'important');
                                    confirmBtn.style.setProperty('background', '#d4e4ff', 'important');
                                    confirmBtn.style.setProperty('border-color', '#d4e4ff', 'important');
                                    confirmBtn.style.setProperty('color', '#0456cc', 'important');
                                    confirmBtn.style.setProperty('background-image', 'none', 'important');
                                    confirmBtn.style.setProperty('box-shadow', 'none', 'important');
                                    confirmBtn.style.setProperty('opacity', '1', 'important');
                                    confirmBtn.style.setProperty('padding', '0.5rem 1rem', 'important');
                                    confirmBtn.style.setProperty('font-size', '1rem', 'important');
                                    confirmBtn.style.setProperty('border-radius', '0.375rem', 'important');
                                    confirmBtn.style.setProperty('min-width', '120px', 'important');
                                    confirmBtn.style.setProperty('order', '2', 'important');
                                    confirmBtn.style.setProperty('outline', 'none', 'important');
                                    confirmBtn.style.setProperty('border', '1px solid #d4e4ff', 'important');

                                    confirmBtn.addEventListener('mouseenter', function () {
                                        this.style.setProperty('background-color', '#0456cc', 'important');
                                        this.style.setProperty('background', '#0456cc', 'important');
                                        this.style.setProperty('border-color', '#0456cc', 'important');
                                        this.style.setProperty('border', '1px solid #0456cc', 'important');
                                        this.style.setProperty('color', '#fff', 'important');
                                    });

                                    confirmBtn.addEventListener('mouseleave', function () {
                                        this.style.setProperty('background-color', '#d4e4ff', 'important');
                                        this.style.setProperty('background', '#d4e4ff', 'important');
                                        this.style.setProperty('border-color', '#d4e4ff', 'important');
                                        this.style.setProperty('border', '1px solid #d4e4ff', 'important');
                                        this.style.setProperty('color', '#0456cc', 'important');
                                    });
                                }
                            }, 50);
                        }
                    }
                });
                return;
            }

            this.cotizacionDetalle = null;
            this.$nextTick(() => {
                this.cotizacionDetalle = cotizacion;
                this.$nextTick(() => {
                    $('#modalCotizacionDetalle').modal('show');
                });
            });
        },
        cerrarDetalle: function () {
            this.cotizacionDetalle = null;
            $('#modalCotizacionDetalle').modal('hide');
        },
        abrirCambiarEstado: function (cotizacion) {
            this.cotizacionParaEstado = cotizacion;
            this.nuevoEstado = "";
            $('#modalCambiarEstado').modal('show');
        },
        cerrarCambiarEstado: function () {
            this.cotizacionParaEstado = null;
            this.nuevoEstado = "";
            $('#modalCambiarEstado').modal('hide');
        },
        confirmarCambioEstado: async function () {
            if (!this.cotizacionParaEstado || !this.nuevoEstado) return;
            try {
                let res = await axios.put(
                    GLOBAL_APISERVER + '/private/caler/actualizar_estado',
                    {
                        ID_COTIZACION: this.cotizacionParaEstado.ID,
                        ESTADO: this.nuevoEstado
                    }
                );
                Swal.fire('Éxito', 'El estado fue actualizado correctamente', 'success');
                this.cerrarCambiarEstado();
                await this.getCotizaciones();
            } catch (error) {
                Swal.fire('Error', 'No fue posible actualizar el estado', 'error');
            }
        },

        enviarCorreoCotizacion: async function (cotizacion) {
            try {
                // Mostrar loading
                Swal.fire({
                    title: 'Enviando cotización...',
                    text: 'Por favor espera',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Determinar si es múltiple o individual
                const tipo = String(cotizacion.TIPO_COTIZACION || '').toLowerCase();
                const esMultiple = tipo === 'multiple';

                let payload = null;
                let url = null;

                if (esMultiple) {
                    // Para cotización múltiple
                    const grupo = (Array.isArray(cotizacion._grupoMultiples) && cotizacion._grupoMultiples.length
                        ? cotizacion._grupoMultiples.slice().sort((a, b) => (a.ID || 0) - (b.ID || 0))
                        : [cotizacion]);

                    // Determinar columnas de totales a mostrar
                    const tipos = grupo.map(x => (x.TIPO_CLIENTE || '').trim());
                    const tieneMoral = tipos.includes('Persona Moral') || tipos.includes('Ambos');
                    const tieneFisica = tipos.includes('Persona Física') || tipos.includes('Ambos');

                    const resultados = grupo.map(c => {
                        const desc_part = this.calcularDescuentoPorParticipantes(Number(c.CANTIDAD_PARTICIPANTES));

                        let descTotalPct = desc_part; // Descuento por participantes

                        // Descuento por pago anticipado
                        if (c.PAGO_ANTICIPADO === '1 semana antes' || c.PAGO_ANTICIPADO === '1') {
                            descTotalPct += this.config.desc_1semana;
                        } else if (c.PAGO_ANTICIPADO === '2 semanas antes' || c.PAGO_ANTICIPADO === '2') {
                            descTotalPct += this.config.desc_2semanas;
                        }

                        // Descuento por modalidad remota/virtual
                        if (c.MODALIDAD === 'Virtual' || c.MODALIDAD === 'Remota') {
                            descTotalPct += this.config.desc_remoto;
                        }

                        // Texto de anticipo
                        const anticipoTexto =
                            c.PAGO_ANTICIPADO === "1 semana antes" ? "1 semana antes" :
                                c.PAGO_ANTICIPADO === "2 semanas antes" ? "2 semanas antes" :
                                    "Sin anticipación";

                        // Fecha máxima de pago
                        const fechaMaxPago = c.FECHA_CURSO
                            ? this.calcularFechaMaximaPago(c.FECHA_CURSO, c.PAGO_ANTICIPADO)
                            : this.formatearFecha(c.VALIDEZ_COTIZACION);

                        // Modalidad simplificada
                        const remotaTexto = c.MODALIDAD === "Virtual" ? "Sí" : "No";

                        // Calcular totales según tipo de cliente
                        let totalMoral = 0;
                        let totalFisica = 0;

                        if ((c.TIPO_CLIENTE || '').trim() === 'Ambos') {
                            totalFisica = Number(c.TOTAL) || 0;
                            const tasaIVA = this.config.iva / 100;
                            const subtotal = totalFisica / (1 + tasaIVA);
                            const iva = subtotal * tasaIVA;
                            const retISR = subtotal * (this.config.ret_isr / 100);
                            const retIVA = iva * (this.config.ret_iva / 100);
                            totalMoral = totalFisica - retISR - retIVA;
                        } else if ((c.TIPO_CLIENTE || '').trim() === 'Persona Física') {
                            totalFisica = Number(c.TOTAL) || 0;
                        } else {
                            totalMoral = Number(c.TOTAL) || 0;
                        }
                        const precioCurso = Number(c.PRECIO_CURSO) || 150;
                        const base = precioCurso * Number(c.CANTIDAD_PARTICIPANTES);
                        const montoDescuento = base * (descTotalPct / 100);

                        // DEBUG: Log solo para el primer registro
                        if (c.CANTIDAD_PARTICIPANTES == 4) {
                            console.group('🔍 DEBUG Ahorro - 4 participantes');
                            console.log('PRECIO_CURSO desde BD:', c.PRECIO_CURSO);
                            console.log('precioCurso usado:', precioCurso);
                            console.log('CANTIDAD_PARTICIPANTES:', c.CANTIDAD_PARTICIPANTES);
                            console.log('base (precio × part):', base);
                            console.log('descTotalPct:', descTotalPct);
                            console.log('montoDescuento calculado:', montoDescuento);
                            console.log('DESCUENTO desde BD:', c.DESCUENTO);
                            console.groupEnd();
                        }

                        return {
                            num_participantes: c.CANTIDAD_PARTICIPANTES,
                            desc_part: desc_part,
                            anticipo: anticipoTexto,
                            remota_si_no: remotaTexto,
                            desc_total: descTotalPct,
                            fecha_max_pago: fechaMaxPago,
                            total_moral: totalMoral.toFixed(2),
                            total_fisica: totalFisica.toFixed(2),
                            ahorro: montoDescuento.toFixed(2) 
                        };
                    });

                    // Verificar que ID_CURSO existe
                    if (!cotizacion.ID_CURSO) {
                        console.error('❌ Error: ID_CURSO no encontrado en la cotización:', cotizacion);
                        throw new Error('No se pudo obtener el ID del curso. Por favor, contacta al administrador.');
                    }

                    payload = {
                        id_lead: cotizacion.ID_LEAD,
                        tipo: 'multiple',
                        clave: cotizacion.CLAVE,
                        cotizacion: {
                            curso_ID: cotizacion.ID_CURSO,
                            id_fecha: cotizacion.ID_FECHA,
                            fecha: cotizacion.FECHA_CURSO || cotizacion.VALIDEZ_COTIZACION,
                            resultados,
                            mostrar_moral: tieneMoral,
                            mostrar_fisica: tieneFisica
                        }
                    };

                    url = `${GLOBAL_APISERVER}/private/caler/cotizacion/enviar-correo-multiple`;
                } else {
                    let totalMoral = 0;
                    let totalFisica = 0;

                    if ((cotizacion.TIPO_CLIENTE || '').trim() === 'Ambos') {
                        totalFisica = Number(cotizacion.TOTAL) || 0;
                        const tasaIVA = this.config.iva / 100;
                        const subtotal = totalFisica / (1 + tasaIVA);
                        const iva = subtotal * tasaIVA;
                        const retISR = subtotal * (this.config.ret_isr / 100);
                        const retIVA = iva * (this.config.ret_iva / 100);
                        totalMoral = totalFisica - retISR - retIVA;
                    } else if ((cotizacion.TIPO_CLIENTE || '').trim() === 'Persona Física') {
                        totalFisica = Number(cotizacion.TOTAL) || 0;
                    } else {
                        totalMoral = Number(cotizacion.TOTAL) || 0;
                    }

                    // Usar nombre del curso y horas directamente del objeto (ya vienen del backend)
                    const nombreCurso = cotizacion.NOMBRE_CURSO || '';
                    const horasCurso = cotizacion.HORAS || 0;


                    // Calcular descuento por participantes
                    const descPart = this.calcularDescuentoPorParticipantes(Number(cotizacion.CANTIDAD_PARTICIPANTES));

                    let descTotalPct = descPart; // Descuento por participantes

                    // Descuento por pago anticipado
                    if (cotizacion.PAGO_ANTICIPADO === '1 semana antes' || cotizacion.PAGO_ANTICIPADO === '1') {
                        descTotalPct += this.config.desc_1semana;
                    } else if (cotizacion.PAGO_ANTICIPADO === '2 semanas antes' || cotizacion.PAGO_ANTICIPADO === '2') {
                        descTotalPct += this.config.desc_2semanas;
                    }

                    // Descuento por modalidad remota/virtual
                    if (cotizacion.MODALIDAD === 'Virtual' || cotizacion.MODALIDAD === 'Remota') {
                        descTotalPct += this.config.desc_remoto;
                    }

                    // Calcular fecha máxima de pago
                    const fechaMaxPago = cotizacion.FECHA_CURSO
                        ? this.calcularFechaMaximaPago(cotizacion.FECHA_CURSO, cotizacion.PAGO_ANTICIPADO)
                        : this.formatearFecha(cotizacion.VALIDEZ_COTIZACION);

                    // El ahorro es simplemente el descuento guardado en la BD (igual que caler-cotizaciones)
                    const ahorro = Number(cotizacion.DESCUENTO) || 0;

                    payload = {
                        id_lead: cotizacion.ID_LEAD,
                        tipo: 'individual',
                        clave: cotizacion.CLAVE,
                        cotizacion: {
                            participantes: cotizacion.CANTIDAD_PARTICIPANTES,
                            modalidad: cotizacion.MODALIDAD,
                            pago_anticipado: cotizacion.PAGO_ANTICIPADO,
                            tipo_cliente: cotizacion.TIPO_CLIENTE,
                            fecha: cotizacion.FECHA_CURSO || cotizacion.VALIDEZ_COTIZACION,
                            subtotal: Number(cotizacion.SUBTOTAL) || 0,
                            iva: Number(cotizacion.IVA) || 0,
                            descuento: Number(cotizacion.DESCUENTO) || 0,
                            total: Number(cotizacion.TOTAL) || 0,
                            total_moral: totalMoral,
                            total_fisica: totalFisica,
                            nombre_curso: nombreCurso,
                            horas: horasCurso,
                            desc_part: descPart,
                            desc_total: descTotalPct,
                            fecha_max_pago: fechaMaxPago,
                            ahorro: ahorro.toFixed(2)
                        }
                    };

                    url = `${GLOBAL_APISERVER}/private/caler/cotizacion/enviar-correo-individual`;
                }


                // Enviar correo
                console.log('Payload a enviar:', JSON.stringify(payload, null, 2));
                await axios.post(url, payload);

                // Cambiar estado a "Enviada" después de enviar el correo
                try {
                    await axios.put(
                        GLOBAL_APISERVER + '/private/caler/actualizar_estado',
                        {
                            ID_COTIZACION: cotizacion.ID,
                            ESTADO: 'Enviada'
                        }
                    );
                } catch (errorEstado) {
                    console.warn('No se pudo actualizar el estado:', errorEstado);
                }

                Swal.fire({
                    icon: 'success',
                    title: '¡Enviado!',
                    text: `Correo de cotización ${esMultiple ? 'múltiple' : 'individual'} enviado exitosamente a ${cotizacion.EMAIL_LEAD || 'el usuario'}`,
                    timer: 3000
                });

                // Recargar la lista de cotizaciones para reflejar el cambio de estado
                await this.getCotizaciones();

                return true;

            } catch (err) {
                console.error('Error al enviar correo:', err);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: (err.response?.data?.message) || 'No se pudo enviar el correo. Por favor intenta nuevamente.'
                });
                return false;
            }
        },
    cerrarComparativa: function () {
            this.grupoComparativa = [];
            $('#modalCotizacionComparativa').modal('hide');
        },
        eliminarCotizacion: function (idCotizacion) {
        },
        editarCotizacion: function (cotizacion) {
        }
    },
    mounted: function () {
            this.obtenerConfiguracion();
            this.getCotizaciones();

            appCalerCotizacionesSubheader.$on('filtro-cambiado', () => {
            this.pagina_actual = 1;
            this.getCotizaciones();
        });
    },
    computed: {
        paginasVisibles: function() {
            let total = this.total_paginas;
            let actual = this.pagina_actual;
            let rango = 2; 
            let paginas = [];

            for (let i = 1; i <= total; i++) {
                if (i === 1 || i === total || (i >= actual - rango && i <= actual + rango)) {
                    paginas.push(i);
                } else if (i === actual - rango - 1 || i === actual + rango + 1) {
                    if (paginas[paginas.length - 1] !== '...') {
                        paginas.push('...');
                    }
                }
            }
            return paginas;
        },
        rangoMostrado: function() {
            let inicio = (this.pagina_actual - 1) * this.limite + 1;
            let fin = Math.min(this.pagina_actual * this.limite, this.total_registros);
            return { 
                inicio: this.total_registros === 0 ? 0 : inicio, 
                fin: fin || 0 
            };
        }
    }
});

