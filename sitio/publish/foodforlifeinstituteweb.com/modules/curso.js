axios.defaults.headers.common['token'] = global_token; // o define el token donde corresponda
new Vue(
{
    el: '#curso-app',
    data()
    {
        return {
            permalink: '',
            curso: null,
            fechas_objeto: [],
            fechas: '',
            horario: ''
        };
    },

    computed:
    {
        nombre_instructor()
        {
            if(this.permalink === 'laboratorio-de-salud-sabores-del-mundo')
            {
                return 'Ileana Martinez';
            }
            return 'Mónica Strauss';
        },

        costo_numerico()
        {
            if(!this.curso)
            {
                return 0;
            }
            const costo = this.curso.COSTO;
            if(costo && typeof costo === 'object' && costo.COSTO)
            {
                return parseFloat(costo.COSTO || 0);
            }
            return parseFloat(costo || 0);
        },

        porcentaje_descuento_valor()
        {
            if(!this.curso)
            {
                return 0;
            }
            return parseFloat(this.curso.PORCENTAJE_DESCUENTO || 0);
        },

        precio_original_numerico()
        {
            if(!this.curso)
            {
                return null;
            }
            if(this.curso.PRECIO_ORIGINAL !== null && this.curso.PRECIO_ORIGINAL !== undefined && this.curso.PRECIO_ORIGINAL !== '')
            {
                return parseFloat(this.curso.PRECIO_ORIGINAL);
            }
            if(this.porcentaje_descuento_valor > 0 && this.costo_numerico > 0 && this.porcentaje_descuento_valor < 100)
            {
                const denominador = 1 - (this.porcentaje_descuento_valor / 100);
                if(denominador > 0)
                {
                    return this.costo_numerico / denominador;
                }
            }
            return null;
        },

        mostrar_descuento()
        {
            return this.precio_original_numerico !== null && this.precio_original_numerico > this.costo_numerico && this.porcentaje_descuento_valor > 0;
        },

        precio_actual_texto()
        {
            return `$ ${this.formatPrice(this.costo_numerico)}`;
        },

        precio_original_texto()
        {
            if(this.precio_original_numerico === null)
            {
                return null;
            }
            return `$ ${this.formatPrice(this.precio_original_numerico)}`;
        },

        porcentaje_descuento_texto()
        {
            return `${this.porcentaje_descuento_valor.toFixed(0)}%`;
        }
    },

    mounted()
    {
        this.permalink = this.$el.getAttribute('data-permalink');
        if(this.permalink)
        {
            this.get_dropin_information();
        }
    },

    methods:
    {
        async get_dropin_information()
        {
            try
            {
                const response = await axios.get(global_apiserver + "/public/webinars/webinar/?permalink=" + this.permalink);
                this.curso = response.data.data;
                const response2 = await axios.get(global_apiserver + "/public/webinars/fecha/?id=" + this.curso.ID);
                this.fechas_objeto = response2.data.data;
                this.fechas = '';
                if(this.fechas_objeto && this.fechas_objeto.length > 0)
                {
                    this.fechas = 'Fechas disponibles: ';
                    const meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
                    const formatearFecha = (fecha) =>
                    {
                        const fechaObjeto = new Date(fecha);
                        const dia = fechaObjeto.getDate();
                        const mes = meses[fechaObjeto.getMonth()];
                        const año = fechaObjeto.getFullYear();
                        return (dia + 1) + ' de ' + mes + ' del ' + año;
                    };
                    this.fechas_objeto.forEach(element =>
                    {
                        this.fechas += formatearFecha(element.FECHA_INICIO) + ", ";
                    });
                    this.fechas = this.fechas.slice(0, -2);
                }
                else
                {
                    this.fechas = 'No hay fechas disponibles';
                }
                this.horario = this.curso.HORARIO || 'No hay horario disponible';
            }
            catch (error)
            {
                console.error("Error al cargar información del curso:", error);
            }
        },

        formatPrice(price)
        {
            if(!price) return '0.00';
            return parseFloat(price).toLocaleString('en-US',
            {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
    }
});
