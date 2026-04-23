axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        message: 'Hola Vue!',
        busqueda: '',
        paises: [],
        paisSelec: '',
        isLoading: false,
        error: null,
        mostrarSoloLadasPrincipales: true
    },
    computed:
    {
        paisesFiltrados()
        {
            let paisesFiltrados = this.paises;
            if(this.busqueda.trim())
            {
                const busquedaLower = this.busqueda.toLowerCase().trim();
                paisesFiltrados = paisesFiltrados.filter(pais =>
                    pais.paisNombre.toLowerCase().includes(busquedaLower) ||
                    pais.paisLada.toLowerCase().includes(busquedaLower) ||
                    pais.codigo.toLowerCase().includes(busquedaLower)
                );
            }
            if(this.mostrarSoloLadasPrincipales)
            {
                const paisesUnicos = {};
                paisesFiltrados.forEach(pais =>
                {
                    if(!paisesUnicos[pais.codigo])
                    {
                        paisesUnicos[pais.codigo] = pais;
                    }
                    else
                    {
                        const ladaActual = pais.paisLada.replace(/\D/g, '');
                        const ladaGuardada = paisesUnicos[pais.codigo].paisLada.replace(/\D/g, '');
                        if(ladaActual.length < ladaGuardada.length)
                        {
                            paisesUnicos[pais.codigo] = pais;
                        }
                    }
                });
                return Object.values(paisesUnicos);
            }
            return paisesFiltrados;
        }
    },

    mounted: function()
    {
        this.init();
        $('#toggleMenu').click(function()
        {
            $('#menuListLadas').collapse('toggle');
            $('#icon-despliega').toggleClass('fa-flip-vertical');
        });
    },

    created()
    {
        this.fetchPaises();
    },

    methods:
    {
        init: function()
        {
            //console.log("ok VUE");
        },

        validarEmail: function(email)
        {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        },

        validar_telefono: function(event)
        {
            const char = String.fromCharCode(event.which);
            if(!/[0-9]/.test(char))
            {
                event.preventDefault();
            }
        },

        limpiar_telefono: function(event)
        {
            event.target.value = event.target.value.replace(/\D/g, '');
        },

        enviar_mensaje: function(e)
        {
            e.preventDefault();
            var params = "?";
            const nombre = this.$refs.contactName.value;
            const tel = this.$refs.contactPhone.value;
            const email = this.$refs.contactEmail.value;
            const mensaje = this.$refs.contactMessage.value;
            let errorMessage = "";
            if(!nombre)
            {
                errorMessage += "El campo 'Nombre' es obligatorio.\n";
            }
            if(!tel)
            {
                errorMessage += "El campo 'Teléfono' es obligatorio.\n";
            }
            if(!this.paisSelec)
            {
                errorMessage += "Debe seleccionar su país.\n";
            }
            if(!email)
            {
                errorMessage += "El campo 'Correo electrónico' es obligatorio.\n";
            }
            else if(!this.validarEmail(email))
            {
                errorMessage += "El formato del correo electrónico no es válido.\n";
            }
            if(!mensaje)
            {
                errorMessage += "El campo 'Comentarios' es obligatorio.\n";
            }
            if(tel.length < 10)
            {
                errorMessage = "El número de teléfono debe tener al menos 10 dígitos.";
            }
            if(errorMessage)
            {
                Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage,
                    allowOutsideClick: false,
                    confirmButtonText: 'Aceptar'
                });
                return;
            }
            const telefono_completo = this.paisSelec.paisLada + " " + tel;
            const celular = encodeURIComponent(telefono_completo);
            params += "&nombre=" + nombre;
            params += "&apellidos=";
            params += "&celular=" + celular;
            params += "&correo=" + email;
            params += "&mensaje=" + mensaje;
            params += "&origen=" + "Contáctanos";
            axios.get(global_apiserver + "/public/webinars/contact/sendmail/" + params)
                .then(response =>
                {
                    if(response.data.response === "ok")
                    {
                        Swal.fire(
                        {
                            icon: 'success',
                            title: '¡Enviado con éxito!',
                            text: 'Serás redirigido en breve.',
                            allowOutsideClick: false,
                            confirmButtonText: 'Aceptar'
                        }).then(() =>
                        {
                            window.location.href = "./thank_you";
                        });
                        setTimeout(() =>
                        {
                            window.location.href = "./thank_you";
                        }, 2000);
                    }
                    else
                    {
                        Swal.fire(
                        {
                            icon: 'error',
                            title: 'Error',
                            text: response.data.message,
                            allowOutsideClick: false,
                            confirmButtonText: 'Aceptar'
                        });
                    }
                })
                .catch(error =>
                {
                    console.error("Ocurrió un error:", error);
                    Swal.fire(
                    {
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error inesperado.',
                        allowOutsideClick: false,
                        confirmButtonText: 'Aceptar'
                    });
                });
        },

        async fetchPaises()
        {
            this.isLoading = true;
            this.error = null;
            try
            {
                const response = await axios.get('https://restcountries.com/v3.1/all?fields=name,idd,cca2');
                const paises_response = [];
                response.data.forEach(infoPais =>
                {
                    if(!infoPais.idd || !infoPais.idd.root)
                    {
                        return;
                    }
                    const root = infoPais.idd.root;
                    if(infoPais.idd.suffixes && infoPais.idd.suffixes.length > 0)
                    {
                        infoPais.idd.suffixes.forEach(suffix =>
                        {
                            const codigo_completo = `${root}${suffix}`;
                            paises_response.push(
                            {
                                paisNombre: infoPais.name.common,
                                paisLada: codigo_completo,
                                codigo: infoPais.cca2,
                                id: `${infoPais.cca2}_${codigo_completo.replace(/\D/g, '')}`
                            });
                        });
                    }
                    else
                    {
                        paises_response.push(
                        {
                            paisNombre: infoPais.name.common,
                            paisLada: root,
                            codigo: infoPais.cca2,
                            id: `${infoPais.cca2}_${root.replace(/\D/g, '')}`
                        });
                    }
                });
                this.paises = paises_response.sort((a, b) =>
                {
                    const ladaA = parseInt(a.paisLada.replace(/\D/g, ''));
                    const ladaB = parseInt(b.paisLada.replace(/\D/g, ''));
                    if(ladaA === ladaB)
                    {
                        return a.paisNombre.localeCompare(b.paisNombre);
                    }
                    return ladaA - ladaB;
                });
            }
            catch (error)
            {
                console.error('Error al cargar países:', error);
                this.error = "No se pudieron cargar los países. Mostrando lista predeterminada.";
                this.paises = [
                {
                    paisNombre: 'United States',
                    paisLada: '+1',
                    codigo: 'US',
                    id: 'US_1'
                },
                {
                    paisNombre: 'Canada',
                    paisLada: '+1',
                    codigo: 'CA',
                    id: 'CA_1'
                },
                {
                    paisNombre: 'México',
                    paisLada: '+52',
                    codigo: 'MX',
                    id: 'MX_52'
                },
                {
                    paisNombre: 'España',
                    paisLada: '+34',
                    codigo: 'ES',
                    id: 'ES_34'
                },
                {
                    paisNombre: 'Colombia',
                    paisLada: '+57',
                    codigo: 'CO',
                    id: 'CO_57'
                },
                {
                    paisNombre: 'Argentina',
                    paisLada: '+54',
                    codigo: 'AR',
                    id: 'AR_54'
                }].sort((a, b) =>
                {
                    const ladaA = parseInt(a.paisLada.replace(/\D/g, ''));
                    const ladaB = parseInt(b.paisLada.replace(/\D/g, ''));
                    if(ladaA === ladaB)
                    {
                        return a.paisNombre.localeCompare(b.paisNombre);
                    }
                    return ladaA - ladaB;
                });
            }
            finally
            {
                this.isLoading = false;
            }
        },

        selectPais(paisInfo)
        {
            this.paisSelec = paisInfo;
            $('#menuListLadas').collapse('toggle');
            $('#icon-despliega').toggleClass('fa-flip-vertical');
        },

        obtenerLadaPrincipal(pais)
        {
            const ladasEspecificas = {
                'US': '+1',
                'CA': '+1',
            };
            return ladasEspecificas[pais.codigo] || pais.paisLada;
        }
    }
});
