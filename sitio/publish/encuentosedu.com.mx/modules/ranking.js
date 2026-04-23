axios.defaults.headers.common['token'] = global_token;

var appRanking = new Vue(
{
    el: '#app-ranking',
    data:
    {
        global_id: GLOBAL_ID || 0,
        users: [],
        cupones: [],
        selectedEstado: '',
        selectedCupon: '',
        currentUserId: null,
        loading: true,
        error: null,
        apiBaseUrl: `${global_apiserver}/public/elearning`,
        estadosMexico: [
            "Aguascalientes", "Baja California", "Baja California Sur", "Campeche",
            "Chiapas", "Chihuahua", "Ciudad de México", "Coahuila", "Colima",
            "Durango", "Estado de México", "Guanajuato", "Guerrero", "Hidalgo",
            "Jalisco", "Michoacán", "Morelos", "Nayarit", "Nuevo León", "Oaxaca",
            "Puebla", "Querétaro", "Quintana Roo", "San Luis Potosí", "Sinaloa",
            "Sonora", "Tabasco", "Tamaulipas", "Tlaxcala", "Veracruz", "Yucatán",
            "Zacatecas"
        ]
    },

    mounted: async function()
    {
        if(!GLOBAL_ID || GLOBAL_ID === 0 || GLOBAL_ID === '0')
        {
            window.location.href = './inicio';
            return;
        }
        await this.esperarLibrerias();
        await this.inicializar();
        this.$nextTick(() =>
        {
            this.inicializarSelectPickers();
        });
    },

    methods:
    {
        esperarLibrerias: function()
        {
            return new Promise((resolve) =>
            {
                const verificarLibrerias = () =>
                {
                    if(typeof $ !== 'undefined' && typeof $.fn !== 'undefined' && typeof $.fn.selectpicker !== 'undefined')
                    {
                        resolve();
                    }
                    else
                    {
                        setTimeout(verificarLibrerias, 100);
                    }
                };
                verificarLibrerias();
            });
        },

        inicializar: async function()
        {
            this.currentUserId = this.obtenerUsuarioActual();
            await this.cargarCupones();
            await this.cargarRanking();
        },

        obtenerUsuarioActual: function()
        {
            return this.global_id || null;
        },

        cargarCupones: async function()
        {
            const response = await axios.get(`${this.apiBaseUrl}/cupones_canjeados/`, { params: { _t: new Date().getTime()
                },

                headers:
                {
                    'Cache-Control': 'no-cache',
                    'Pragma': 'no-cache'
                }
            });
            if(response.data.response === 'success')
            {
                this.cupones = response.data.data || [];
                this.$nextTick(() =>
                {
                    this.inicializarSelectPickers();
                });
            }
        },

        cargarRanking: async function()
        {
            this.loading = true;
            this.error = null;
            const params = {
                ID_USUARIO_PUBLICO: this.currentUserId
            };
            if(this.selectedEstado)
            {
                params.ESTADO = this.selectedEstado;
            }
            if(this.selectedCupon)
            {
                params.ID_RECOMPENSA = this.selectedCupon;
            }
            const response = await axios.get(`${this.apiBaseUrl}/ranking/`, { params });
            if(response.data.response === 'success')
            {
                this.users = response.data.data.map(user => (
                {
                    ...user,
                    PUNTOS: parseInt(user.PUNTOS) || 0,
                    NUM_INSIGNIAS: parseInt(user.NUM_INSIGNIAS) || 0
                }));
            }
            else
            {
                this.error = response.data.message;
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    html: response.data.message
                });
            }
            this.loading = false;
        },

        resetearFiltros: function()
        {
            this.selectedEstado = '';
            this.selectedCupon = '';
            this.$nextTick(() =>
            {
                $('.form-estado').selectpicker('val', '');
                $('.form-cupon').selectpicker('val', '');
                $('.form-estado').selectpicker('refresh');
                $('.form-cupon').selectpicker('refresh');
                this.updateSelectClasses();
            });
            this.cargarRanking();
        },

        obtenerIconoCorona: function(posicion)
        {
            if(posicion === 1) return './assets/images/insignias/medalla_gold.png';
            if(posicion === 2) return './assets/images/insignias/medalla_silver.png';
            if(posicion === 3) return './assets/images/insignias/medalla_bronze.png';
            return '';
        },

        obtenerClaseTopTres: function(posicion)
        {
            return posicion <= 3 ? 'highlighted-top-three' : '';
        },

        obtenerUrlAvatar: function(imagen)
        {
            if(imagen)
            {
                return `${global_reposerver}/public/${imagen}`;
            }
            return './assets/images/fundacion/defaultPerfil.png';
        },

        formatearFechaPuntos: function(fecha)
        {
            if(!fecha) return '';
            const fechaObj = new Date(fecha);
            const ahora = new Date();
            const diffMs = ahora - fechaObj;
            const diffDias = Math.floor(diffMs / (1000 * 60 * 60 * 24));
            const diffHoras = Math.floor(diffMs / (1000 * 60 * 60));
            const diffMinutos = Math.floor(diffMs / (1000 * 60));
            if(diffMinutos < 60)
            {
                return `Hace ${diffMinutos} min`;
            }
            else if(diffHoras < 24)
            {
                return `Hace ${diffHoras} h`;
            }
            else if(diffDias === 1)
            {
                return 'Ayer';
            }
            else if(diffDias < 7)
            {
                return `Hace ${diffDias} días`;
            }
            else
            {
                const opciones = {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                };
                return fechaObj.toLocaleDateString('es-MX', opciones);
            }
        },

        formatearFechaUltimosPuntos: function(fecha)
        {
            if(!fecha) return '';
            const fechaObj = new Date(fecha);
            const ahora = new Date();
            const diffMs = ahora - fechaObj;
            const diffHoras = Math.floor(diffMs / (1000 * 60 * 60));
            const diffMinutos = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));
            if(diffHoras === 0 && diffMinutos === 0)
            {
                return 'Ahora';
            }
            else if(diffHoras === 0)
            {
                return `${diffMinutos} min`;
            }
            else
            {
                return `${diffHoras}h ${diffMinutos}min`;
            }
        },

        inicializarSelectPickers: function()
        {
            if(typeof $ === 'undefined' || typeof $.fn === 'undefined' || typeof $.fn.selectpicker === 'undefined')
            {
                return;
            }
            const $selectEstado = $('.form-estado');
            if($selectEstado.length > 0)
            {
                if($selectEstado.data('selectpicker'))
                {
                    $selectEstado.selectpicker('destroy');
                }
                $selectEstado.selectpicker();
            }
            const $selectCupon = $('.form-cupon');
            if($selectCupon.length > 0)
            {
                if($selectCupon.data('selectpicker'))
                {
                    $selectCupon.selectpicker('destroy');
                }
                $selectCupon.selectpicker();
            }
            this.updateSelectClasses();
        },

        updateSelectClasses: function()
        {
            const $estadoBootstrap = $('.bootstrap-select.form-estado');
            if(this.selectedEstado)
            {
                $estadoBootstrap.addClass('filtro-activo');
            }
            else
            {
                $estadoBootstrap.removeClass('filtro-activo');
            }
            const $cuponBootstrap = $('.bootstrap-select.form-cupon');
            if(this.selectedCupon)
            {
                $cuponBootstrap.addClass('filtro-activo');
            }
            else
            {
                $cuponBootstrap.removeClass('filtro-activo');
            }
        },

        irAPerfil: function()
        {
            window.location.href = './perfil';
        }
    },

    watch:
    {
        cupones: function()
        {
            this.$nextTick(() =>
            {
                if(this.cupones.length > 0 && typeof $ !== 'undefined' && typeof $.fn !== 'undefined' && typeof $.fn.selectpicker !== 'undefined')
                {
                    const $selectCupon = $('.form-cupon');
                    if($selectCupon.length > 0)
                    {
                        if($selectCupon.data('selectpicker'))
                        {
                            $selectCupon.selectpicker('destroy');
                        }
                        $selectCupon.selectpicker('refresh');
                        this.updateSelectClasses();
                    }
                }
            });
        },

        selectedEstado: function()
        {
            this.cargarRanking();
            this.$nextTick(() =>
            {
                this.updateSelectClasses();
            });
        },

        selectedCupon: function()
        {
            this.cargarRanking();
            this.$nextTick(() =>
            {
                this.updateSelectClasses();
            });
        }
    }
});
