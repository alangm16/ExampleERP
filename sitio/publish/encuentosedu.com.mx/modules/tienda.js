axios.defaults.headers.common['token'] = global_token;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        recompensas: [],
        recompensas_filtradas: [],
        puntos_usuario: 0,
        categoria_actual: 'todos',
        categorias_disponibles: [],
        GLOBAL_ID: GLOBAL_ID || 0,
        recompensa_actual: null,
        opcion_seleccionada: null,
        usuario_nombre: '',
        certificado_recompensa: null,
        plantilla_certificado_base64: null,
        ultima_vista_registrada: {},
        tiempo_espera_vista: 3000,
        archivo_modal_url: null,
        archivo_modal_tipo: null
    },

    mounted: function()
    {
        if(!GLOBAL_ID || GLOBAL_ID === 0 || GLOBAL_ID === '0')
        {
            window.location.href = './inicio';
            return;
        }
        this.get_recompensas();
        this.get_puntos_usuario();
        this.get_usuario_info();
        this.cargar_plantilla_certificado();
    },

    methods:
    {
        iniciar_particulas: function()
        {
            const container = this.$refs.particulasContainer;
            if(!container) return;
            container.innerHTML = '';
            const numParticulas = 15;
            for(let i = 0; i < numParticulas; i++)
            {
                this.crear_particula(container);
            }
        },

        crear_particula: function(container)
        {
            const particula = document.createElement('div');
            particula.className = 'particula';
            const posicion = this.obtener_posicion_segura();
            particula.style.left = `${posicion.x}%`;
            particula.style.top = `${posicion.y}%`;
            const size = Math.random() * 3 + 2;
            particula.style.width = `${size}px`;
            particula.style.height = `${size}px`;
            const duracion = Math.random() * 4 + 3;
            const delay = Math.random() * 5;
            particula.style.animation = `
            particulaAparecer ${duracion}s ease-in-out ${delay}s infinite,
            particulaBrillar 2s ease-in-out ${delay}s infinite
        `;
            container.appendChild(particula);
            setTimeout(() =>
            {
                if(particula.parentNode === container)
                {
                    container.removeChild(particula);
                    this.crear_particula(container);
                }
            }, (duracion + delay) * 1000);
        },

        obtener_posicion_segura: function()
        {
            let x, y;
            let esPosicionSegura = false;
            while(!esPosicionSegura)
            {
                x = Math.random() * 100;
                y = Math.random() * 100;
                const distanciaAlCentroX = Math.abs(x - 50);
                const distanciaAlCentroY = Math.abs(y - 35);
                esPosicionSegura = distanciaAlCentroX > 20 || distanciaAlCentroY > 20;
            }
            return {
                x,
                y
            };
        },

        detener_particulas: function()
        {
            const container = this.$refs.particulasContainer;
            if(container)
            {
                container.innerHTML = '';
            }
        },

        obtener_plantilla_certificado: async function(id_imagen = 14)
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/obtener_imagen_certificado/`);
            if(response.data.response === "success")
            {
                this.plantilla_certificado_base64 = response.data.imagen;
                return response.data.imagen;
            }
            else
            {
                return null;
            }
        },

        image_to_data_url: function(url, callback)
        {
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = function()
            {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = img.width;
                canvas.height = img.height;
                ctx.drawImage(img, 0, 0);
                callback(canvas.toDataURL('image/jpeg', 0.9));
            };
            img.onerror = function()
            {
                callback(null);
            };
            img.src = url;
        },

        generar_clave: function(nombre_usuario, nombre_recompensa, fecha, id_cupon, codigo_cupon, id_recompensa_usuario)
        {
            const nombre_cupon = codigo_cupon || 'XX';
            const cupon_id = id_cupon || 'XX';
            const recompensa_usuario_id = id_recompensa_usuario || 'XX';
            let fecha_formateada = '';
            if(fecha && fecha !== 'Sin vencimiento')
            {
                const fecha_obj = new Date(fecha);
                if(!isNaN(fecha_obj.getTime()))
                {
                    const day = String(fecha_obj.getDate()).padStart(2, '0');
                    const month = String(fecha_obj.getMonth() + 1).padStart(2, '0');
                    const year = String(fecha_obj.getFullYear()).slice(-2);
                    fecha_formateada = `${day}${month}${year}`;
                }
                else
                {
                    const hoy = new Date();
                    const day = String(hoy.getDate()).padStart(2, '0');
                    const month = String(hoy.getMonth() + 1).padStart(2, '0');
                    const year = String(hoy.getFullYear()).slice(-2);
                    fecha_formateada = `${day}${month}${year}`;
                }
            }
            else
            {
                const hoy = new Date();
                const day = String(hoy.getDate()).padStart(2, '0');
                const month = String(hoy.getMonth() + 1).padStart(2, '0');
                const year = String(hoy.getFullYear()).slice(-2);
                fecha_formateada = `${day}${month}${year}`;
            }
            const clave_final = `${nombre_cupon}-${cupon_id}-${recompensa_usuario_id}-${fecha_formateada}`;
            return clave_final;
        },

        generar_certificado_pdf: async function(nombre_usuario, nombre_recompensa, codigo_cupon, id_cupon, fecha_vencimiento, id_recompensa_usuario, descripcion_recompensa)
        {
            const self = this;
            if(typeof pdfMake === 'undefined')
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>No se pudo generar el certificado</strong><br>La librería PDF no está disponible',
                    icon: 'error'
                });
                return;
            }
            Swal.fire(
            {
                title: 'Generando certificado...',
                html: 'Por favor espera mientras se genera tu certificado',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () =>
                {
                    Swal.showLoading();
                }
            });
            if(!this.plantilla_certificado_base64)
            {
                await this.obtener_plantilla_certificado();
            }
            const clave_personalizada = this.generar_clave(nombre_usuario, nombre_recompensa, fecha_vencimiento, id_cupon, codigo_cupon, id_recompensa_usuario);
            if(this.plantilla_certificado_base64)
            {
                this.generar_pdf_con_plantilla(nombre_usuario, nombre_recompensa, codigo_cupon, id_cupon, fecha_vencimiento, this.plantilla_certificado_base64, clave_personalizada, descripcion_recompensa);
            }
            else
            {
                this.image_to_data_url('assets/images/plantilla.jpg', function(dataURL)
                {
                    if(dataURL)
                    {
                        self.generar_pdf_con_plantilla(nombre_usuario, nombre_recompensa, codigo_cupon, id_cupon, fecha_vencimiento, dataURL, clave_personalizada, descripcion_recompensa);
                    }
                    else
                    {
                        self.generar_pdf_sin_fondo(nombre_usuario, nombre_recompensa, codigo_cupon, id_cupon, fecha_vencimiento, clave_personalizada, descripcion_recompensa);
                    }
                });
            }
        },

        generar_pdf_con_plantilla: function(nombre_usuario, nombre_recompensa, codigo_cupon, id_cupon, fecha_vencimiento, imagen_base64, clave_personalizada, descripcion_recompensa)
        {
            let fecha_formateada = fecha_vencimiento;
            if(fecha_vencimiento && fecha_vencimiento.includes('-') && fecha_vencimiento.length > 7)
            {
                const fecha = new Date(fecha_vencimiento);
                if(!isNaN(fecha.getTime()))
                {
                    fecha_formateada = fecha.toLocaleDateString('es-ES',
                    {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                }
            }
            const docDefinition = {
                pageOrientation: 'landscape',
                pageSize: 'A4',
                pageMargins: [0, 0, 0, 0],
                background:
                {
                    image: imagen_base64,
                    width: 842,
                    height: 595
                },

                content: [
                {
                    absolutePosition:
                    {
                        x: 450,
                        y: 250
                    },
                    text: nombre_recompensa,
                    fontSize: 11,
                    color: '#2F4F4F',
                    alignment: 'left'
                },
                {
                    absolutePosition:
                    {
                        x: 480,
                        y: 289
                    },
                    text: nombre_usuario,
                    fontSize: 11,
                    color: '#2F4F4F',
                    alignment: 'left'
                },
                {
                    absolutePosition:
                    {
                        x: 510,
                        y: 328
                    },
                    text: descripcion_recompensa || '',
                    fontSize: 11,
                    color: '#2F4F4F',
                    alignment: 'left'
                },
                {
                    absolutePosition:
                    {
                        x: 560,
                        y: 365
                    },
                    text: fecha_formateada,
                    fontSize: 11,
                    color: '#2F4F4F',
                    alignment: 'left'
                },
                {
                    absolutePosition:
                    {
                        x: 350,
                        y: 485
                    },
                    text: clave_personalizada,
                    fontSize: 14,
                    bold: true,
                    color: '#2F4F4F',
                    alignment: 'left'
                },
                {
                    absolutePosition:
                    {
                        x: 50,
                        y: 550
                    },
                    text: `* Para hacer válido este certificado, es necesario presentar identificación oficial vigente que coincida con el nombre del beneficiario.`,
                    fontSize: 11,
                    color: '#4A5568',
                    alignment: 'left',
                    italics: true
                }]
            };
            try
            {
                setTimeout(() =>
                {
                    try
                    {
                        const pdf = pdfMake.createPdf(docDefinition);
                        const fileName = `Certificado_${(nombre_usuario || 'Usuario').replace(/\s+/g, '_')}.pdf`;
                        pdf.download(fileName);
                        Swal.close();
                        setTimeout(() =>
                        {
                            Swal.fire(
                            {
                                title: '¡Certificado descargado!',
                                html: '<strong>Tu certificado se ha descargado correctamente</strong><br>Revisa tu carpeta de descargas',
                                icon: 'success',
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            });
                        }, 300);
                    }
                    catch(error)
                    {
                        Swal.close();
                        Swal.fire(
                        {
                            title: 'Error al generar PDF',
                            html: '<strong>No se pudo generar el certificado</strong><br><br>' +
                                '<strong>Error:</strong> ' + (error.message || 'Error desconocido'),
                            icon: 'error'
                        });
                    }
                }, 0);
            }
            catch(error)
            {
                Swal.close();
                Swal.fire(
                {
                    title: 'Error al preparar PDF',
                    html: '<strong>No se pudo preparar el certificado</strong><br><br>' +
                        '<strong>Error:</strong> ' + (error.message || 'Error desconocido'),
                    icon: 'error'
                });
            }
        },

        generar_pdf_sin_fondo: function(nombre_usuario, nombre_recompensa, codigo_cupon, id_cupon, fecha_vencimiento, clave_personalizada, descripcion_recompensa)
        {
            let fecha_formateada = fecha_vencimiento;
            if(fecha_vencimiento && fecha_vencimiento.includes('-') && fecha_vencimiento.length > 7)
            {
                const fecha = new Date(fecha_vencimiento);
                if(!isNaN(fecha.getTime()))
                {
                    fecha_formateada = fecha.toLocaleDateString('es-ES',
                    {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                }
            }
            const docDefinition = {
                pageOrientation: 'landscape',
                pageSize: 'A4',
                pageMargins: [40, 40, 40, 40],
                content: [
                {
                    text: 'CERTIFICADO DE RECOMPENSA',
                    fontSize: 24,
                    bold: true,
                    alignment: 'center',
                    margin: [0, 50, 0, 40],
                    color: '#2E8B57'
                },
                {
                    text: `DE: ${nombre_recompensa}`,
                    fontSize: 14,
                    margin: [0, 20, 0, 10]
                },
                {
                    text: `PARA: ${nombre_usuario}`,
                    fontSize: 14,
                    margin: [0, 0, 0, 10]
                },
                {
                    text: `VALE POR: ${descripcion_recompensa || ''}`,
                    fontSize: 14,
                    margin: [0, 0, 0, 10]
                },
                {
                    text: `VENCIMIENTO: ${fecha_formateada}`,
                    fontSize: 14,
                    margin: [0, 0, 0, 20]
                },
                {
                    text: `CLAVE: ${clave_personalizada}`,
                    fontSize: 18,
                    bold: true,
                    alignment: 'center',
                    margin: [0, 20, 0, 0]
                },
                {
                    text: `* Para hacer válido este certificado, es necesario presentar identificación oficial vigente que coincida con el nombre del beneficiario.`,
                    fontSize: 11,
                    color: '#4A5568',
                    alignment: 'center',
                    margin: [0, 30, 0, 0],
                    italics: true
                }]
            };
            try
            {
                setTimeout(() =>
                {
                    try
                    {
                        const pdf = pdfMake.createPdf(docDefinition);
                        const fileName = `Certificado_${(nombre_usuario || 'Usuario').replace(/\s+/g, '_')}_${new Date().getTime()}.pdf`;
                        pdf.download(fileName);
                        Swal.close();
                        setTimeout(() =>
                        {
                            Swal.fire(
                            {
                                title: '¡Certificado descargado!',
                                html: '<strong>Tu certificado se ha descargado correctamente</strong><br>Revisa tu carpeta de descargas',
                                icon: 'success',
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            });
                        }, 300);
                    }
                    catch(error)
                    {
                        Swal.close();
                        Swal.fire(
                        {
                            title: 'Error al generar PDF',
                            html: '<strong>No se pudo generar el certificado</strong><br><br>' +
                                '<strong>Error:</strong> ' + (error.message || 'Error desconocido'),
                            icon: 'error'
                        });
                    }
                }, 0);
            }
            catch(error)
            {
                Swal.close();
                Swal.fire(
                {
                    title: 'Error al preparar PDF',
                    html: '<strong>No se pudo preparar el certificado</strong><br><br>' +
                        '<strong>Error:</strong> ' + (error.message || 'Error desconocido'),
                    icon: 'error'
                });
            }
        },

        cargar_plantilla_certificado: async function()
        {
            await this.obtener_plantilla_certificado();
        },

        get_recompensas: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/recompensas_tienda/`);
            if(response.data.response == "success")
            {
                this.recompensas = response.data.data;
                this.recompensas_filtradas = [...this.recompensas];
                this.extraer_categorias();
            }
        },

        get_puntos_usuario: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/puntos_usuario/`, { params: { ID_USUARIO_PUBLICO: this.GLOBAL_ID } });
            if(response.data.response == "success")
            {
                this.puntos_usuario = parseInt(response.data.puntos) || 0;
            }
        },

        get_usuario_info: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/info_usuario/`, { params: { ID_USUARIO_PUBLICO: this.GLOBAL_ID } });
            if(response.data.response == "success")
            {
                this.usuario_nombre = response.data.data.NOMBRE || 'Usuario';
            }
        },

        extraer_categorias: function()
        {
            const categorias = new Set();
            this.recompensas.forEach(recompensa =>
            {
                if(recompensa.CATEGORIAS && Array.isArray(recompensa.CATEGORIAS))
                {
                    recompensa.CATEGORIAS.forEach(categoria =>
                    {
                        if(categoria && categoria.trim() !== '')
                        {
                            categorias.add(categoria);
                        }
                    });
                }
            });
            this.categorias_disponibles = Array.from(categorias).sort();
        },

        filtrar_por_categoria: function(categoria)
        {
            this.categoria_actual = categoria;
            if(categoria === 'todos')
            {
                this.recompensas_filtradas = [...this.recompensas];
            }
            else
            {
                this.recompensas_filtradas = this.recompensas.filter(recompensa =>
                {
                    if(!recompensa.CATEGORIAS || !Array.isArray(recompensa.CATEGORIAS))
                    {
                        return false;
                    }
                    return recompensa.CATEGORIAS.includes(categoria);
                });
            }
        },

        ruta_a_imagen: function(nombre_imagen)
        {
            return global_reposerver + "/public/" + nombre_imagen;
        },

        ruta_a_archivo: function(nombre_archivo)
        {
            return global_reposerver + "/public/" + nombre_archivo;
        },

        es_imagen_documento: function(nombre_archivo)
        {
            if(!nombre_archivo) return false;
            return /\.(jpg|jpeg|png|gif)$/i.test(nombre_archivo);
        },

        abrir_archivo_modal: function(nombre_archivo, tipo)
        {
            this.archivo_modal_url = this.ruta_a_archivo(nombre_archivo);
            this.archivo_modal_tipo = tipo;
            const modal = document.getElementById("tienda-modal-archivo");
            if(modal)
            {
                modal.style.display = "flex";
                document.body.style.overflow = 'hidden';
            }
        },

        cerrar_archivo_modal: function()
        {
            const modal = document.getElementById("tienda-modal-archivo");
            if(modal)
            {
                modal.style.display = "none";
                document.body.style.overflow = '';
                this.archivo_modal_url = null;
                this.archivo_modal_tipo = null;
            }
        },

        ver_detalles: async function(recompensa)
        {
            if(recompensa.NOMBRE === 'SAMSUNG')
            {
                window.open('https://www.samsung.com/mx/students-offers/?gclsrc=aw.ds&&cid=mx_pd_pmax_google_vd-aon-lao-d2c-web-26q1ao_ecommerce_scom_multi_none_conversion_23424620790-6658609408--_pf-ce_~pla&gad_source=1&gad_campaignid=23429711465&gbraid=0AAAAADgkidfR7Zs0ISWkLzmD39KcGkzGA&gclid=CjwKCAiA7LzLBhAgEiwAjMWzCPFFNDXefNwZOGziXmbR-Tc0kbVcaUwNHJmJIbCHvTM6iiOhvxjItRoCDgAQAvD_BwE', '_blank');
                return;
            }
            const ahora = Date.now();
            const ultima_vista = this.ultima_vista_registrada[recompensa.ID] || 0;
            const tiempo_transcurrido = ahora - ultima_vista;
            if(tiempo_transcurrido < this.tiempo_espera_vista)
            {
                const segundos_restantes = Math.ceil((this.tiempo_espera_vista - tiempo_transcurrido) / 1000);
                Swal.fire(
                {
                    title: 'Por favor espera',
                    html: `Estás haciendo clic muy rápido. <br>Por favor espera <strong>${segundos_restantes} segundo${segundos_restantes > 1 ? 's' : ''}</strong> antes de intentar de nuevo para evitar errores.`,
                    icon: 'warning',
                    timer: 2500,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
                return;
            }
            this.ultima_vista_registrada[recompensa.ID] = ahora;
            await this.registrar_vista_recompensa(recompensa.ID);
            await this.obtener_detalle_recompensa(recompensa.ID);
        },

        cerrar_modal: function()
        {
            const modal = document.getElementById("tienda-modal");
            modal.style.display = "none";
            this.opcion_seleccionada = null;
            
            document.body.style.overflow = '';
            document.body.style.overflowX = '';
            document.documentElement.style.overflow = '';
            document.documentElement.style.overflowX = '';
        },

        seleccionar_opcion: function(opcion)
        {
            if(opcion.EXISTENCIAS_DISPONIBLES <= 0)
            {
                return;
            }
            this.opcion_seleccionada = opcion;
        },

        registrar_vista_recompensa: async function(id_recompensa)
        {
            if(!id_recompensa)
            {
                return;
            }
            await axios.post(`${global_apiserver}/public/elearning/registrar_vista_recompensa/`, { ID_RECOMPENSA: id_recompensa });
        },

        obtener_detalle_recompensa: async function(id_recompensa)
        {
            const modal = document.getElementById("tienda-modal");
            const imgElement = document.getElementById("tienda-modal-image");
            const containerElement = document.querySelector('.tienda-modal-image-container');
            
            this.recompensa_actual = null;
            this.opcion_seleccionada = null;
            imgElement.src = '';
            imgElement.style.opacity = '0';
            containerElement.classList.remove('loaded');
            document.getElementById("tienda-modal-title").textContent = '';
            document.getElementById("tienda-modal-description").textContent = '';
            
            let response = await axios.get(`${global_apiserver}/public/elearning/recompensa_detalle/`, { params: { ID_RECOMPENSA: id_recompensa } });
            if(response.data.response == "success")
            {
                this.recompensa_actual = response.data.data;
                this.opcion_seleccionada = null;
                document.getElementById("tienda-modal-title").textContent = this.recompensa_actual.NOMBRE;
                document.getElementById("tienda-modal-description").textContent = this.recompensa_actual.DESCRIPCION;
                const imageUrl = this.recompensa_actual.IMAGEN ? this.ruta_a_imagen(this.recompensa_actual.IMAGEN) : 'assets/images/fundacion/defaultPerfil.png';
                const tempImg = new Image();
                const self = this;
                tempImg.onload = function()
                {
                    imgElement.src = imageUrl;
                    imgElement.style.opacity = '1';
                    containerElement.classList.add('loaded');
                    modal.style.display = "flex";
                    
                    document.body.style.overflow = 'hidden';
                    document.body.style.overflowX = 'hidden';
                    document.documentElement.style.overflow = 'hidden';
                    document.documentElement.style.overflowX = 'hidden';
                };
                tempImg.onerror = function()
                {
                    imgElement.src = 'assets/images/fundacion/defaultPerfil.png';
                    imgElement.style.opacity = '1';
                    containerElement.classList.add('loaded');
                    modal.style.display = "flex";
                    
                    document.body.style.overflow = 'hidden';
                    document.body.style.overflowX = 'hidden';
                    document.documentElement.style.overflow = 'hidden';
                    document.documentElement.style.overflowX = 'hidden';
                };
                tempImg.src = imageUrl;
                this.$nextTick(() =>
                {
                    if(this.recompensa_actual && this.recompensa_actual.OPCIONES && this.recompensa_actual.OPCIONES.length > 0)
                    {
                        const primera_disponible = this.recompensa_actual.OPCIONES.find(op => op.EXISTENCIAS_DISPONIBLES > 0);
                        if(primera_disponible)
                        {
                            this.opcion_seleccionada = primera_disponible;
                        }
                    }
                });
            }
        },

        formatear_fecha: function(fecha)
        {
            if(!fecha || fecha === 'Sin vencimiento') return 'Sin vencimiento';
            const fechaObj = new Date(fecha);
            return fechaObj.toLocaleDateString('es-ES',
            {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        },

        fecha_expiro: function(fecha)
        {
            if(!fecha) return false;
            const fecha_expiracion = new Date(fecha);
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);
            fecha_expiracion.setHours(0, 0, 0, 0);
            return fecha_expiracion < hoy;
        },

        canjear_recompensa: async function(recompensa)
        {
            if(!this.opcion_seleccionada)
            {
                Swal.fire(
                {
                    title: 'Selecciona una opción',
                    html: '<strong>Por favor selecciona una opción antes de canjear</strong>',
                    icon: 'warning'
                });
                return;
            }

            const existencias = parseInt(this.opcion_seleccionada.EXISTENCIAS_DISPONIBLES) || 0;
            if(existencias <= 0)
            {
                Swal.fire(
                {
                    title: 'Sin existencias',
                    html: '<strong>Esta opción no tiene existencias disponibles</strong>',
                    icon: 'warning'
                });
                return;
            }

            const costo_opcion = parseInt(this.opcion_seleccionada.COSTO) || 0;
            const puntos_disponibles = parseInt(this.puntos_usuario) || 0;
            if(puntos_disponibles < costo_opcion)
            {
                Swal.fire(
                {
                    title: 'Puntos insuficientes',
                    html: '<strong>No tienes suficientes puntos para canjear esta opción</strong><br>Necesitas: ' + costo_opcion + ' puntos<br>Tienes: ' + puntos_disponibles + ' puntos',
                    icon: 'warning'
                });
                return;
            }

            const confirmResult = await Swal.fire(
            {
                title: '¿Confirmar canje?',
                html: '<strong>¿Estás seguro de que quieres canjear esta recompensa?</strong><br><br>' +
                    '<strong>Recompensa:</strong> ' + recompensa.NOMBRE + '<br>' +
                    '<strong>Opción:</strong> ' + this.opcion_seleccionada.NOMBRE + '<br>' +
                    '<strong>Costo:</strong> ' + costo_opcion + ' puntos<br>' +
                    '<strong>Puntos restantes:</strong> ' + (puntos_disponibles - costo_opcion) + ' puntos',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, canjear',
                cancelButtonText: 'Cancelar'
            });
            if(confirmResult.isConfirmed)
            {
                let response = await axios.post(`${global_apiserver}/public/elearning/canjear_recompensa/`, { ID_USUARIO_PUBLICO: this.GLOBAL_ID, ID_OPCION: this.opcion_seleccionada.ID });
                if(response.data.response == "success")
                {
                    const nombreUsuario = response.data.nombre_usuario;
                    const recompensaNombre = response.data.recompensa_nombre;
                    const codigoCupon = response.data.cupon;
                    const idCupon = response.data.id_cupon;
                    const puntosRestantes = response.data.puntos_restantes;
                    const fechaExpiracionRaw = response.data.fecha_expiracion;
                    const fechaExpiracion = this.formatear_fecha(fechaExpiracionRaw);
                    const idRecompensaUsuario = response.data.id_recompensa_usuario;
                    let mensajeExpiracion = fechaExpiracion && fechaExpiracion !== 'Sin vencimiento' ? `<br>Fecha de expiración: <strong>${fechaExpiracion}</strong>` : '<br>Sin fecha de expiración';
                    await Swal.fire(
                    {
                        title: response.data.title,
                        html: '<strong>¡Felicidades ' + nombreUsuario + '!</strong><br><br>' +
                            'Has canjeado exitosamente: <strong>' + recompensaNombre + '</strong><br>' +
                            'Tu cupón es: <strong>' + codigoCupon + ' - ID: ' + idCupon + '</strong><br>' +
                            'Puntos restantes: <strong>' + puntosRestantes + '</strong>' +
                            mensajeExpiracion,
                        icon: 'success',
                        timer: 4000,
                        timerProgressBar: true
                    });
                    this.puntos_usuario = puntosRestantes;
                    this.usuario_nombre = nombreUsuario;
                    
                    const nombre_opcion_canjeada = this.opcion_seleccionada ? this.opcion_seleccionada.NOMBRE : '';
                    
                    if(!this.plantilla_certificado_base64)
                    {
                        await this.obtener_plantilla_certificado();
                    }
                    
                    const recompensaCanjeada = {
                        ...recompensa,
                        ya_canjeada: true,
                        codigo_cupon: codigoCupon,
                        id_cupon: idCupon,
                        fecha_vencimiento: fechaExpiracion,
                        fecha_vencimiento_raw: fechaExpiracionRaw,
                        nombre_usuario: nombreUsuario,
                        id_recompensa_usuario: idRecompensaUsuario,
                        nombre_opcion: nombre_opcion_canjeada
                    };
                    
                    this.cerrar_modal();
                    
                    if(this.opcion_seleccionada)
                    {
                        this.opcion_seleccionada.EXISTENCIAS_DISPONIBLES = this.opcion_seleccionada.EXISTENCIAS_DISPONIBLES - 1;
                        if(this.opcion_seleccionada.EXISTENCIAS_DISPONIBLES <= 0)
                        {
                            const recompensa_en_lista = this.recompensas.find(r => r.ID === recompensa.ID);
                            if(recompensa_en_lista)
                            {
                                const tiene_disponibles = recompensa_en_lista.OPCIONES.some(op => op.EXISTENCIAS_DISPONIBLES > 0);
                                if(!tiene_disponibles)
                                {
                                    recompensa_en_lista.DISPONIBLE = 0;
                                }
                            }
                        }
                    }
                    
                    setTimeout(() =>
                    {
                        this.mostrar_modal_certificado(recompensaCanjeada);
                    }, 300);
                }
                else
                {
                    Swal.fire(
                    {
                        title: 'Error',
                        html: '<strong>No se pudo canjear la recompensa</strong><br>' + (response.data.message || 'Error desconocido'),
                        icon: 'error'
                    });
                }
            }
        },

        mostrar_modal_certificado: function(recompensa)
        {
            const modal = document.getElementById("tienda-modal-certificado");
            if(!modal)
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>No se pudo abrir el modal de certificado</strong><br>Elemento no encontrado en la página',
                    icon: 'error'
                });
                return;
            }
            this.certificado_recompensa = recompensa;
            const titleElement = document.getElementById("certificado-modal-title");
            if(titleElement)
            {
                titleElement.textContent = recompensa.NOMBRE;
            }
            const descriptionElement = document.getElementById("certificado-modal-description");
            if(descriptionElement)
            {
                descriptionElement.textContent = recompensa.DESCRIPCION;
            }
            modal.style.display = "flex";
            this.$nextTick(() =>
            {
                this.iniciar_particulas();
            });
            setTimeout(() =>
            {
                this.descargar_certificado(recompensa);
            }, 500);
        },

        cerrar_modal_certificado: function()
        {
            const modal = document.getElementById('tienda-modal-certificado');
            if(modal)
            {
                modal.style.display = 'none';
            }
            this.certificado_recompensa = null;
            this.detener_particulas();
        },

        descargar_certificado: function(recompensa)
        {
            if(!recompensa || !recompensa.ya_canjeada || (!recompensa.codigo_cupon && !recompensa.detalles_canje))
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>No se encontraron los datos del canje</strong>',
                    icon: 'error'
                });
                return;
            }
            const codigo_cupon = recompensa.codigo_cupon ||
                (recompensa.detalles_canje ? recompensa.detalles_canje.CODIGO_CUPON : null);
            const id_cupon = recompensa.id_cupon ||
                (recompensa.detalles_canje ? recompensa.detalles_canje.ID_CUPON : null);
            if(!codigo_cupon)
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>No se encontró el código de cupón</strong>',
                    icon: 'error'
                });
                return;
            }
            const fecha_vencimiento = recompensa.fecha_vencimiento || 'Sin vencimiento';
            const id_recompensa_usuario = recompensa.id_recompensa_usuario ||
                (recompensa.detalles_canje ? recompensa.detalles_canje.ID_RECOMPENSA_USUARIO : null);
            const nombre_opcion = recompensa.nombre_opcion || recompensa.DESCRIPCION || '';
            this.generar_certificado_pdf(
                recompensa.nombre_usuario || this.usuario_nombre,
                recompensa.NOMBRE,
                codigo_cupon,
                id_cupon,
                fecha_vencimiento,
                id_recompensa_usuario,
                nombre_opcion
            );
        },
    },
});

var appPotenciadores = new Vue(
{
    el: '#vue-potenciadores',
    data:
    {
        potenciadores_activos: false,
        potenciadores_clases: []
    },

    mounted: async function()
    {
        await this.getPotenciadoresInfo();
    },

    methods:
    {
        getPotenciadoresInfo: async function()
        {
            const response = await axios.get(global_apiserver + '/public/elearning/potenciadores_info/');
            if(response.data.response == "success")
            {
                this.potenciadores_activos = response.data.potenciadores_activos;
                this.potenciadores_clases = response.data.potenciadores_clases || [];
            }
        }
    }
});
