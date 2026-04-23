axios.defaults.withCredentials = true;

// Verificar que global_apiserver esté definido
if (typeof global_apiserver === 'undefined') {
    console.error('global_apiserver no está definido.');
    var global_apiserver = 'https://dev.clevertechnology.com.mx/dev/jaimeel/clevercloud/api';
}

axios.defaults.headers.common['token'] = global_token;
axios.defaults.headers.common['sesion'] = global_sesion;

new Vue({
    el: '#mis-cotizaciones-app',
    data: {
        cotizaciones: [],
        cargando: true,
        detalleCotizacion: null,
        email_usuario: null,
        error: null,
        config: {
            desc_3_participantes: 0,
            desc_mas_3_participantes: 0,
            desc_1semana: 0,
            desc_2semanas: 0,
            desc_remoto: 0,
            iva: 0,
            ret_isr: 0,
            ret_iva: 0,
        }
    },
    mounted() {
        this.obtenerConfiguracion();
    },
    methods: {
        async obtenerConfiguracion() {
            this.cargando = true;
            console.log('[CONFIG cotizaciones] Iniciando obtención de configuración...');
            try {
                const url = `${global_apiserver}/public/caler/obtener_configuracion`;
                console.log('[CONFIG cotizaciones] URL:', url);
                const res = await axios.get(url);
                console.log('[CONFIG cotizaciones] Respuesta:', res);

                if (res.data.response === 'success') {
                    const descuentos = res.data.data.descuentos || [];
                    const impuestos = res.data.data.impuestos || [];

                    const getPorcentaje = (arr, tipo) => {
                        const found = arr.find(x => x.TIPO === tipo);
                        return found ? parseFloat(found.PORCENTAJE) : 0;
                    };

                    this.config.desc_3_participantes = getPorcentaje(descuentos, "TRES_PARTICIPANTES");
                    this.config.desc_mas_3_participantes = getPorcentaje(descuentos, "MAS_TRES_PARTICIPANTES");
                    this.config.desc_1semana = getPorcentaje(descuentos, "PAGO_ANTICIPADO_1_SEMANA");
                    this.config.desc_2semanas = getPorcentaje(descuentos, "PAGO_ANTICIPADO_2_SEMANAS");
                    this.config.desc_remoto = getPorcentaje(descuentos, "VIA_REMOTA");

                    this.config.iva = getPorcentaje(impuestos, "IVA_GENERAL");
                    this.config.ret_isr = getPorcentaje(impuestos, "RETENCION_ISR_MORAL");
                    this.config.ret_iva = getPorcentaje(impuestos, "RETENCION_IVA_MORAL");
                }
                console.log('[CONFIG cotizaciones] Configuración obtenida:', this.config);
            } catch (e) {
                console.error('[CONFIG cotizaciones] Error al obtener configuración:', e);
                this.error = "No se pudo cargar la configuración de cotizaciones.";
            } finally {
                this.cargando = false;

                if (typeof userData !== 'undefined' && userData.EMAIL) {
                    this.email_usuario = userData.EMAIL;
                } else {
                    this.email_usuario = null;
                }
                if (this.email_usuario) {
                    this.obtenerCotizaciones();
                } else {
                    this.error = 'No se pudo obtener el email del usuario';
                }
            }
        },
        async obtenerCotizaciones() {
            this.cargando = true;
            this.error = null;
            try {
                const url = `${global_apiserver}/public/caler/cotizaciones-usuario?email=${encodeURIComponent(this.email_usuario)}`;
                const res = await axios.get(url);
                if (res.data.response === 'success') {
                    const cotizacionesRaw = res.data.data || [];
                    const cotizacionesFiltradas = [];
                    const gruposMultiples = {};
                    cotizacionesRaw.forEach(cot => {
                        if (cot.TIPO_COTIZACION === 'multiple') {
                            const key = cot.CLAVE || cot.ID;
                            if (!gruposMultiples[key]) gruposMultiples[key] = [];
                            gruposMultiples[key].push(cot);
                        } else {
                            cotizacionesFiltradas.push(cot);
                        }
                    });
                    Object.values(gruposMultiples).forEach(grupo => {
                        const representativa = grupo.reduce((min, cot) => cot.TOTAL < min.TOTAL ? cot : min, grupo[0]);
                        representativa._grupoMultiples = grupo;
                        cotizacionesFiltradas.push(representativa);
                    });
                    // Ordena por fecha descendente
                    cotizacionesFiltradas.sort((a, b) => {
                        const fechaA = new Date(a.FECHA_CREACION || a.VALIDEZ_COTIZACION);
                        const fechaB = new Date(b.FECHA_CREACION || b.VALIDEZ_COTIZACION);
                        return fechaB - fechaA;
                    });
                    this.cotizaciones = cotizacionesFiltradas;
                } else {
                    this.cotizaciones = [];
                    this.error = res.data.message || 'No se pudieron cargar las cotizaciones';
                }
            } catch (e) {
                if (e.response && e.response.status === 404) {
                    this.cotizaciones = [];
                } else {
                    this.error = 'Error al cargar las cotizaciones';
                }
            } finally {
                this.cargando = false;
            }
        },
        calcularTotalesAmbos(c) {
            const config = this.config;
            const subtotal = Number(c.SUBTOTAL || 0);
            const descuento = Number(c.DESCUENTO || 0);
            const base = subtotal + descuento;
            const iva = subtotal * (config.iva / 100);
            const retISR = subtotal * (config.ret_isr / 100);
            const retIVA = iva * (config.ret_iva / 100);

            const totalMoral = subtotal + iva - retISR - retIVA;
            const totalFisica = subtotal + iva;
            return { totalMoral, totalFisica };
        },
        calcularDescuentoPorParticipantes(participantes) {
            let desc_part = 0;
            if (participantes === 3) {
                desc_part = this.config.desc_3_participantes || 0;
            } else if (participantes > 3) {
                desc_part = this.config.desc_mas_3_participantes || 0;
            }
            return desc_part;
        },

        calcularFechaMaximaPago(validez, pago) {
            if (!validez) return '';
            let diasRestar = 0;
            if (pago === "1 semana antes" || pago === "1") diasRestar = 7;
            else if (pago === "2 semanas antes" || pago === "2") diasRestar = 14;
            const [año, mes, dia] = validez.split('-');
            let fecha = new Date(Number(año), Number(mes) - 1, Number(dia));
            fecha.setDate(fecha.getDate() - diasRestar);
            const diaL = String(fecha.getDate()).padStart(2, "0");
            const mesL = String(fecha.getMonth() + 1).padStart(2, "0");
            const anioL = fecha.getFullYear();
            return `${diaL}/${mesL}/${anioL}`;
        },
        formatearFecha(fecha) {
            if (!fecha || fecha === "Sin anticipación") return fecha || 'N/A';
            if (/^\d{4}-\d{2}-\d{2}$/.test(fecha)) {
                const [año, mes, dia] = fecha.split('-');
                return `${dia}/${mes}/${año}`;
            }
            const d = new Date(fecha);
            const dia = String(d.getDate()).padStart(2, '0');
            const mes = String(d.getMonth() + 1).padStart(2, '0');
            const año = d.getFullYear();
            return `${dia}/${mes}/${año}`;
        },
        formatoClaveReferencia(cot) {
            const idCurso = String(cot.ID_CURSO).padStart(2, '0');
            let correlativo = '';
            if (cot.CLAVE) {
                correlativo = String(cot.CLAVE).substring(String(cot.CLAVE).length - 5);
            }
            return idCurso + correlativo;
        },

        formatearMoneda(valor) {
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN'
            }).format(valor || 0);
        },
        verDetalle(cot) {
            if (cot.TIPO_COTIZACION === 'multiple' && Array.isArray(cot._grupoMultiples)) {
                const ordenPago = {
                    '1 semana antes': 0,
                    'Sin anticipación': 1,
                    '2 semanas antes': 2,
                    '1': 0,
                    '2': 2
                };
                const grupo = cot._grupoMultiples.slice().sort((a, b) => {
                    if (a.ID && b.ID) {
                        return a.ID - b.ID;
                    }
                    return 0;
                });
                let html = `<div style="font-family: Arial, sans-serif; padding: 16px 32px;">
                    <div style="margin-bottom:32px;">
                        <b>Con base a su cotización realizada respecto al curso:</b>
                        <table style="width:100%;margin-top:16px;margin-bottom:24px;border-collapse:separate;border-spacing:0 10px;">
                            <thead>
                                <tr style="background:#0052cc;color:#fff;">
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Nombre del curso</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Hrs</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${cot.NOMBRE || cot.CURSO_NOMBRE}</td>
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${cot.DURACION_HORAS || ''}</td>
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${this.formatearFecha(cot.FECHA_CURSO || cot.VALIDEZ_COTIZACION) || ''}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-bottom:32px;padding:18px;background:#f5f5f5;border-radius:12px;">
                        A continuación le presentamos una comparativa detallada de cotizaciones según la cantidad de participantes, modalidad y políticas de descuento vigentes consultadas:
                    </div>
                    <table style="width:100%;margin-bottom:24px;border-collapse:separate;border-spacing:0 10px;">
                        <thead>
                            <tr style="background:#0052cc;color:#fff;">
                                <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Número de participantes</th>
                                <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Descuento por número de participantes</th>
                                <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Semanas de anticipación</th>
                                <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Vía Remota (si/no)</th>
                                <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Descuento Total</th>
                                <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Fecha máxima de pago</th>
                                ${(() => {
                        const tipos = grupo.map(x => x.TIPO_CLIENTE);
                        const tieneMoral = tipos.includes('Persona Moral');
                        const tieneFisica = tipos.includes('Persona Física');
                        const tieneAmbos = tipos.includes('Ambos');
                        if (tieneAmbos || (tieneMoral && tieneFisica)) {
                            return `
                                            <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Total a pagar si es Persona Moral</th>
                                            <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Total a pagar si es Persona Física</th>
                                        `;
                        } else if (tieneMoral) {
                            return `<th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Total a pagar si es Persona Moral</th>`;
                        } else {
                            return `<th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">Total a pagar si es Persona Física</th>`;
                        }
                    })()}
                                <th style="padding:10px 10px;min-width:90px;border:1px solid #e5e7eb;text-align:center;">Usted Ahorra</th>
                            </tr>
                        </thead>
                        <tbody>`;
                grupo.forEach(c => {
                    const desc_part = this.calcularDescuentoPorParticipantes(Number(c.CANTIDAD_PARTICIPANTES));

                    // Calcular descuento total sumando porcentajes
                    let descTotalPct = desc_part;
                    if (c.PAGO_ANTICIPADO === '1 semana antes' || c.PAGO_ANTICIPADO === '1') {
                        descTotalPct += this.config.desc_1semana;
                    } else if (c.PAGO_ANTICIPADO === '2 semanas antes' || c.PAGO_ANTICIPADO === '2') {
                        descTotalPct += this.config.desc_2semanas;
                    }
                    if (c.MODALIDAD === 'Virtual' || c.MODALIDAD === 'Remota') {
                        descTotalPct += this.config.desc_remoto;
                    }

                    const fechaMaxPago = this.calcularFechaMaximaPago(c.FECHA_CURSO || c.VALIDEZ_COTIZACION, c.PAGO_ANTICIPADO);
                    const modalidadRemota = c.MODALIDAD === 'Virtual' ? 'Sí' : 'No';

                    // Calcular ahorro y totales desde el precio base
                    const precioCurso = Number(c.PRECIO_BASE) || 150;
                    const base = precioCurso * Number(c.CANTIDAD_PARTICIPANTES);
                    const montoDescuento = base * (descTotalPct / 100);
                    const subtotal = base - montoDescuento;
                    const iva = subtotal * (this.config.iva / 100);
                    const retISR = subtotal * (this.config.ret_isr / 100);
                    const retIVA = iva * (this.config.ret_iva / 100);
                    const totalMoral = subtotal + iva - retISR - retIVA;
                    const totalFisica = subtotal + iva;
                    let columnasTotales = '';
                    if (c.TIPO_CLIENTE === 'Ambos') {
                        columnasTotales = `
                            <td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;font-weight:bold;text-align:center;">${this.formatearMoneda(totalMoral)}</td>
                            <td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;font-weight:bold;text-align:center;">${this.formatearMoneda(totalFisica)}</td>
                        `;
                    } else if (c.TIPO_CLIENTE === 'Persona Física') {
                        columnasTotales = `<td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;font-weight:bold;text-align:center;">${this.formatearMoneda(totalFisica)}</td>`;
                    } else {
                        columnasTotales = `<td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;font-weight:bold;text-align:center;">${this.formatearMoneda(totalMoral)}</td>`;
                    }
                    html += `<tr>
                        <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${c.CANTIDAD_PARTICIPANTES}</td>
                        <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${desc_part}%</td>
                        <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${c.PAGO_ANTICIPADO || 'Sin anticipación'}</td>
                        <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${modalidadRemota}</td>
                        <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${descTotalPct}%</td>
                        <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${fechaMaxPago}</td>
                        ${columnasTotales}
                        <td style="padding:10px 10px;min-width:90px;border:1px solid #e5e7eb;text-align:center;">${this.formatearMoneda(montoDescuento)}</td>
                    </tr>`;
                });
                html += `</tbody></table>
                    <div style="background:#fff8e1;padding:16px;border-radius:8px;font-size:15px;margin-top:16px;">
                        <b style="color:#f5a623;">Nota:</b> Los montos resaltados en color <span style="color:#c00;font-weight:bold;">rojo</span> ya incluyen IVA, descuento y retención de impuestos aplicables.
                        <br><br>
                        <span style="font-weight:bold;color:#0052cc;">
                        Así mismo, le informo que su número de referencia del pago es: ${this.formatoClaveReferencia(cot)}, agradecería que se utilice dicha referencia (en ventanilla y/o al hacer la transferencia) para poder identificar correctamente su pago.
                        </span>
                    </div>
                </div>`;

                Swal.fire({
                    title: 'Comparativa de cotización múltiple',
                    html: html,
                    width: 950,
                    showCloseButton: true,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'swal2-cotizacion-modal'
                    }
                });
            } else {
                const desc_part = this.calcularDescuentoPorParticipantes(Number(cot.CANTIDAD_PARTICIPANTES));
                const montoBase = (cot.SUBTOTAL || 0) + (cot.DESCUENTO || 0);
                const descuentoPorcentaje = montoBase > 0
                    ? Math.round((cot.DESCUENTO / montoBase) * 100)
                    : 0;
                const fechaMaxPago = this.calcularFechaMaximaPago(cot.VALIDEZ_COTIZACION, cot.PAGO_ANTICIPADO);
                const modalidadRemota = cot.MODALIDAD === 'Virtual' ? 'Sí' : 'No';
                let tipoCliente = (cot.TIPO_CLIENTE && cot.TIPO_CLIENTE.trim() !== '') ? cot.TIPO_CLIENTE : 'Persona Moral';
                let columnasTotales = '';
                if (tipoCliente === 'Ambos') {
                    columnasTotales = `
                        <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">TOTAL A PAGAR SI ES PERSONA MORAL</th>
                        <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">TOTAL A PAGAR SI ES PERSONA FÍSICA</th>
                    `;
                } else if (tipoCliente === 'Persona Física') {
                    columnasTotales = `<th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">TOTAL A PAGAR SI ES PERSONA FÍSICA</th>`;
                } else {
                    columnasTotales = `<th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">TOTAL A PAGAR SI ES PERSONA MORAL</th>`;
                }

                let filasTotales = '';
                if (tipoCliente === 'Ambos') {
                    filasTotales = `
                        <td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;font-weight:bold;text-align:center;">${this.formatearMoneda(cot.totalMoral || cot.TOTAL)}</td>
                        <td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;font-weight:bold;text-align:center;">${this.formatearMoneda(cot.totalFisica || cot.TOTAL)}</td>
                    `;
                } else if (tipoCliente === 'Persona Física') {
                    filasTotales = `<td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;font-weight:bold;text-align:center;">${this.formatearMoneda(cot.totalFisica || cot.TOTAL)}</td>`;
                } else {
                    filasTotales = `<td style="padding:10px 8px;border:1px solid #e5e7eb;color:#c00;font-weight:bold;text-align:center;">${this.formatearMoneda(cot.totalMoral || cot.TOTAL)}</td>`;
                }

                const html = `
                    <div style="font-family: Arial, sans-serif; padding: 16px 32px;">
                        <div style="margin-bottom:32px;">
                            <b>Con base a su cotización realizada respecto al curso:</b>
                            <table style="width:100%;margin-top:16px;margin-bottom:24px;border-collapse:separate;border-spacing:0 10px;">
                                <thead>
                                    <tr style="background:#0052cc;color:#fff;">
                                        <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">NOMBRE DEL CURSO</th>
                                        <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">HRS</th>
                                        <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">FECHA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${cot.NOMBRE || cot.CURSO_NOMBRE}</td>
                                        <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${cot.DURACION_HORAS || ''}</td>
                                        <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${this.formatearFecha(cot.VALIDEZ_COTIZACION) || ''}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div style="margin-bottom:32px;padding:18px;background:#f5f5f5;border-radius:12px;">
                                A continuación, se envía el monto a pagar de la inversión por el curso para <b>${cot.CANTIDAD_PARTICIPANTES}</b> participante(s), vía <b>${cot.MODALIDAD === 'Virtual' ? 'Remota' : cot.MODALIDAD}</b>, facturando a <b>${tipoCliente}</b>, aplicando las políticas de descuento de CALER:
                        </div>
                        <table style="width:100%;margin-bottom:24px;border-collapse:separate;border-spacing:0 10px;">
                            <thead>
                                <tr style="background:#0052cc;color:#fff;">
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">NÚMERO DE PARTICIPANTES</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">DESCUENTO POR NÚMERO DE PARTICIPANTES</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">SEMANAS DE ANTICIPACIÓN</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">VÍA REMOTA</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">DESCUENTO TOTAL</th>
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">FECHA MÁXIMA DE PAGO</th>
                                    ${columnasTotales}
                                    <th style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">USTED AHORRA</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${cot.CANTIDAD_PARTICIPANTES}</td>
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${desc_part}%</td>
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${cot.PAGO_ANTICIPADO || 'Sin anticipación'}</td>
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${modalidadRemota}</td>
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${descuentoPorcentaje}%</td>
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${fechaMaxPago}</td>
                                    ${filasTotales}
                                    <td style="padding:10px 8px;border:1px solid #e5e7eb;text-align:center;">${this.formatearMoneda(cot.DESCUENTO)}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div style="background:#fff8e1;padding:16px;border-radius:8px;font-size:15px;margin-top:16px;">
                            <b style="color:#f5a623;">Nota:</b> Los montos resaltados en color <span style="color:#c00;font-weight:bold;">rojo</span> ya incluyen IVA, descuento y retención de impuestos aplicables.
                            <br><br>
                            <span style="font-weight:bold;color:#0052cc;">
                            Así mismo, le informo que su número de referencia del pago es: ${this.formatoClaveReferencia(cot)}, agradecería que se utilice dicha referencia (en ventanilla y/o al hacer la transferencia) para poder identificar correctamente su pago.
                            </span>
                        </div>
                    </div>
                `;
                Swal.fire({
                    title: 'Detalle de cotización',
                    html: html,
                    width: 950,
                    showCloseButton: true,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'swal2-cotizacion-modal'
                    }
                });
            }
        }
    }
});
