var app = new Vue(
{
    el: '#vue-validar',
    data:
    {
        hash_certificado: '',
        estado_carga: false,
        mostrar_resultado: false,
        certificado_valido: false,
        certificado: {}
    },

    mounted: function()
    {
        this.manejar_navegacion();
    },

    methods:
    {
        validar_certificado: function()
        {
            const hash = this.hash_certificado.trim();
            
            if(!hash)
            {
                this.mostrar_notificacion('Por favor ingresa un HASH de certificado válido', 'warning');
        return;
    }

            if(!/^[a-z0-9]+$/.test(hash))
            {
                this.mostrar_notificacion('El HASH debe contener solo caracteres alfanuméricos (letras y números)', 'warning');
        return;
    }

            this.estado_carga = true;
            this.mostrar_resultado = false;
            
            setTimeout(() => {
                this.simular_validacion(hash);
            }, 1000);
        },

        copiar_hash: function(hash)
        {
            this.hash_certificado = hash;
            this.mostrar_notificacion(`HASH copiado: ${hash}`, 'success');
        },

        mostrar_notificacion: function(mensaje, tipo = 'info')
        {
    const notificacion = document.createElement('div');
    notificacion.className = `notificacion notificacion-${tipo}`;
    notificacion.innerHTML = `
        <div class="notificacion-contenido">
                    <i class="fas fa-${this.get_icono_tipo(tipo)}"></i>
            <span>${mensaje}</span>
        </div>
    `;
    
    document.body.appendChild(notificacion);
    
    setTimeout(() => {
        notificacion.classList.add('mostrar');
    }, 100);
    
    setTimeout(() => {
        notificacion.classList.remove('mostrar');
        setTimeout(() => {
            document.body.removeChild(notificacion);
        }, 300);
    }, 3000);
        },

        get_icono_tipo: function(tipo)
        {
    const iconos = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    return iconos[tipo] || 'info-circle';
        },

        manejar_navegacion: function()
        {
            let hash = null;
            
            // Método 1: Buscar en los parámetros de la URL
            const urlParams = new URLSearchParams(window.location.search);
            hash = urlParams.get('hash');
            
            // Método 2: Si no se encuentra en parámetros, buscar en el path
            if(!hash)
            {
                const pathMatch = window.location.pathname.match(/validar\/([a-z0-9]+)$/i);
                if(pathMatch)
                {
                    hash = pathMatch[1];
                }
            }
            
            if(hash)
            {
                this.hash_certificado = hash;
                this.estado_carga = true;
                this.mostrar_resultado = false;
                
                setTimeout(() => {
                    this.simular_validacion(hash);
                }, 1000);
            }
        },

        simular_validacion: async function(hash)
        {
            this.estado_carga = false;

            try {
                const response = await axios.get(`${global_apiserver}/public/nubira/valida_certificado/?hash=${hash}`, {
                    headers: {
                        'token': '3bdff7ed136cdd744a512b82ba8b92df6b6'
                    }
                });
                
                if(response.data.response === "success")
                {
                    const certificado_api = response.data.data;
                    const certificado_formateado = {
                        nombre: certificado_api.NOMBRE_INTERN,
                        iniciales: this.obtener_iniciales(certificado_api.NOMBRE_INTERN),
                        periodo: certificado_api.PERIODO,
                        duracion: this.calcular_duracion(certificado_api.PERIODO),
                        fecha: this.formatear_fecha(certificado_api.FECHA_CREACION),
            estado: 'Completado',
                        mensaje: `Se certifica que ${certificado_api.NOMBRE_INTERN} ha completado exitosamente sus prácticas profesionales en la empresa Clever Cloud durante el período ${certificado_api.PERIODO}, demostrando competencias técnicas, responsabilidad profesional y contribuciones valiosas a nuestros proyectos.`,
            valido: true,
                        hash: certificado_api.HASH_VALIDACION
                    };
                    this.mostrar_certificado_valido(certificado_formateado);
                }
                else
                {
                    this.mostrar_error();
                }
            }
            catch(error)
            {
                this.mostrar_notificacion('Error de conexión al validar el certificado', 'error');
                this.mostrar_error();
            }
        },

        mostrar_certificado_valido: function(certificado)
        {
            this.certificado = certificado;
            this.certificado_valido = true;
            this.mostrar_resultado = true;
            
            this.$nextTick(() => {
                const elemento = document.querySelector('.validation-result');
                if(elemento)
                {
                    elemento.scrollIntoView({ behavior: 'smooth' });
                }
            });
        },

        mostrar_error: function()
        {
            this.certificado_valido = false;
            this.mostrar_resultado = true;
            
            this.$nextTick(() => {
                const elemento = document.querySelector('.validation-result');
                if(elemento)
                {
                    elemento.scrollIntoView({ behavior: 'smooth' });
                }
            });
        },

        obtener_iniciales: function(nombre_completo)
        {
            if(!nombre_completo) return '';
            const palabras = nombre_completo.trim().split(' ');
            return palabras.map(palabra => palabra.charAt(0).toUpperCase()).join('');
        },

        calcular_duracion: function(periodo)
        {
            if(!periodo) return '6 Meses';
            
            // Si el período tiene formato "02/2023 - 07/2023"
            const partes = periodo.split(' - ');
            if(partes.length === 2)
            {
                const [mes_inicio, año_inicio] = partes[0].split('/');
                const [mes_fin, año_fin] = partes[1].split('/');
                
                const fecha_inicio = new Date(parseInt(año_inicio), parseInt(mes_inicio) - 1);
                const fecha_fin = new Date(parseInt(año_fin), parseInt(mes_fin) - 1);
                
                const diferencia_meses = (fecha_fin.getFullYear() - fecha_inicio.getFullYear()) * 12 + 
                                       (fecha_fin.getMonth() - fecha_inicio.getMonth()) + 1;
                
                return diferencia_meses + ' Meses';
            }
            
            return '6 Meses';
        },

        formatear_fecha: function(fecha_creacion)
        {
            if(!fecha_creacion) return new Date().toLocaleDateString('es-ES', { 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            });
            
            const fecha = new Date(fecha_creacion);
            return fecha.toLocaleDateString('es-ES', { 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            });
        }
    }
});