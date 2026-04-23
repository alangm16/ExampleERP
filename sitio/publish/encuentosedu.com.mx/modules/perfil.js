axios.defaults.headers.common['global_reposerver'] = global_reposerver;
axios.defaults.headers.common['token'] = global_token;

var perfilApp = new Vue(
{
    el: '#vue-perfil',
    data:
    {
        alumno: null,
        loading: false,
        error: null,
        imagenPerfilUrl: '',
        id_usuario: GLOBAL_ID || null,
        global_reposerver: global_public_repo,
        puntos_usuario: 0,
        puntos_historico_usuario: 0,
        insignias_usuario: [],
        insignias: [],
        total_insignias_usuario: 0,
        modulos: [],
        anchoVentana: window.innerWidth,
        recompensas_usuario: [],
        plantilla_certificado_base64: null,
        usuario_nombre: '',
        num_alumnos: 0,
        historial_puntos: [],
        puntos_mostrados: 5,
        incremento_puntos: 5,
        frase_motivacional_actual: '',
        frases_motivacionales: [
            '¡Sigue así! Cada paso te acerca más a tus metas',
            'El aprendizaje es un viaje, disfruta cada momento',
            'Tu dedicación hoy construye tu éxito mañana',
            'Cada clase completada es una victoria',
            'El conocimiento es poder, y tú lo estás adquiriendo',
            'No te rindas, estás haciendo un gran trabajo',
            'Cada insignia ganada es un logro que mereces celebrar',
            'Tu esfuerzo diario te llevará lejos',
            'La práctica hace al maestro, y tú estás practicando',
            'Cada punto ganado es un paso hacia adelante',
            'Tu progreso es inspirador, ¡sigue adelante!',
            'El éxito es la suma de pequeños esfuerzos repetidos',
            'Estás construyendo tu futuro con cada lección',
            'Cada desafío superado te hace más fuerte',
            'Tu constancia es tu mayor fortaleza',
            'El aprendizaje continuo es la clave del éxito',
            'Cada día es una nueva oportunidad de crecer',
            'Tu dedicación se refleja en tu progreso',
            'Sigue avanzando, estás en el camino correcto',
            'Cada módulo completado es un logro importante'
        ],
        intervalo_frase: null,
    },

    mounted: async function()
    {
        this.id_usuario = GLOBAL_ID;
        await this.obtener_datos_alumno();
        await this.configurar_upload_imagen();
        document.getElementById('new-password').addEventListener('input', () => { this.show_password_requirements(); });
        this.get_puntos_usuario();
        this.get_insignias();
        this.get_modulos();
        this.get_recompensas_usuario();
        this.get_historial_puntos();
        this.cargar_plantilla_certificado();
        window.addEventListener("resize", this.actualizarMapa);
        this.actualizarMapa();
        this.iniciar_frases_motivacionales();
    },

    computed:
    {
        historial_puntos_mostrados: function()
        {
            return this.historial_puntos.slice(0, this.puntos_mostrados);
        },

        hay_mas_puntos: function()
        {
            return this.puntos_mostrados < this.historial_puntos.length;
        },
    },

    methods:
    {

        obtener_datos_alumno: async function()
        {
            const imagenDefault = 'assets/images/fundacion/defaultPerfil.png';
            const idUsuario = this.id_usuario;
            if(!idUsuario)
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: 'Usuario no identificado',
                    confirmButtonText: 'Entendido'
                });
                window.location.href = './login';
                return;
            }

            const response = await axios.get(`${global_apiserver}/public/elearning/datos_alumno/`, { params: { ID_USUARIO_PUBLICO: idUsuario } });

            if(!response.data || response.data.response !== "success")
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: response.data?.message || 'Error en la respuesta del servidor',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            const datosUsuario = response.data.data.ELEARNING;

            const setValue = (elementId, value, isInput = false) =>
            {
                const element = document.getElementById(elementId);
                if(!element) return;
                if(isInput)
                {
                    element.value = value || '';
                    if(value && element.nextElementSibling?.tagName === 'LABEL')
                    {
                        element.nextElementSibling.classList.add('active');
                    }
                }
                else
                {
                    element.textContent = value || '';
                }
            };

            setValue('user-name', datosUsuario.NOMBRE);
            setValue('user-email', datosUsuario.EMAIL, true);
            setValue('user-telefono', datosUsuario.TELEFONO, true);
            setValue('user-grado', datosUsuario.GRADO_ESTUDIOS, true);
            setValue('user-instituto', datosUsuario.INSTITUTO, true);
            setValue('user-estado', datosUsuario.ESTADO, true);

            const fechaNacimiento = datosUsuario.FECHA_NACIMIENTO ?
                datosUsuario.FECHA_NACIMIENTO.split('-').reverse().join('/') : '';
            setValue('user-nacimiento', fechaNacimiento, true);
            setValue('user-sexo', datosUsuario.SEXO, true);
            setValue('user-num-alumnos', datosUsuario.NUM_ALUMNOS || '0', true);
            this.num_alumnos = parseInt(datosUsuario.NUM_ALUMNOS) || 0;

            const imgElement = document.getElementById('profile-image');
            if(imgElement)
            {
                const nombreImagen = datosUsuario.imagen || datosUsuario.IMAGEN;
                const globalReposerver = axios.defaults.headers.common['global_reposerver'];
                if(nombreImagen && globalReposerver)
                {
                    const imagenUrl = `${globalReposerver}/public/${nombreImagen}?t=${Date.now()}`;
                    imgElement.src = imagenUrl;
                    this.imagenPerfilUrl = imagenUrl;
                }
                else
                {
                    imgElement.src = imagenDefault;
                }
            }
            return datosUsuario;
        },

        subir_imagen_perfil: async function(file)
        {
            if(!file)
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: 'No se seleccionó archivo',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            const idUsuario = this.id_usuario;
            if(!idUsuario || isNaN(idUsuario))
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    text: 'Usuario no identificado correctamente',
                    confirmButtonText: 'Entendido'
                });
                window.location.href = './login';
                return;
            }
            const tiposPermitidos = ['image/jpeg', 'image/png', 'image/jpg'];
            if(!tiposPermitidos.includes(file.type))
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    text: 'Formato no soportado. Por favor use JPG, PNG o JPG',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            if(file.size > 10485760)
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    text: 'La imagen es demasiado grande (máx 10MB)',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            const formData = new FormData();
            formData.append('ID_USUARIO_PUBLICO', idUsuario);
            formData.append('imagen', file);
            this.loading = true;
            const response = await axios.post(`${global_apiserver}/public/elearning/actualizar_imagen_perfil/`, formData);
        
            if(!response.data || response.data.response !== "success")
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: 'Error',
                    text: response.data?.message || 'Error al guardar imagen',
                    confirmButtonText: 'Entendido'
                });
                this.loading = false;
                return;
            }
            const nuevaUrl = response.data.data.imagen_url + '?t=' + Date.now();
            this.imagenPerfilUrl = nuevaUrl;
            this.obtener_datos_alumno();
            await Swal.fire(
            {
                icon: 'success',
                title: '¡Éxito!',
                text: 'Imagen de perfil actualizada',
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
            });
            this.loading = false;
        },

        configurar_upload_imagen: function()
        {
            const uploadBtn = document.querySelector('.upload-btn');
            const fileInput = document.getElementById('profile-upload');
            if(uploadBtn && fileInput)
            {
                uploadBtn.addEventListener('click', () => fileInput.click());
                fileInput.addEventListener('change', async (e) =>
                {
                    if(e.target.files?.[0])
                    {
                        const reader = new FileReader();
                        reader.onload = (event) =>
                        {
                            const imgElement = document.getElementById('profile-image');
                            if(imgElement) imgElement.src = event.target.result;
                        };
                        reader.readAsDataURL(e.target.files[0]);
                        await this.subir_imagen_perfil(e.target.files[0]);
                        e.target.value = '';
                    }
                });
            }
        },

        validate_password(password)
        {
            const requirements = {
                length: password.length >= 8,
                upperCase: /[A-Z]/.test(password),
                lowerCase: /[a-z]/.test(password),
                number: /\d/.test(password)
            };
            return {
                valid: Object.values(requirements).every(Boolean),
                requirements
            };
        },

        show_password_requirements()
        {
            const password = document.getElementById('new-password').value;
            const validation = this.validate_password(password);
            this.update_requirement_status('length', validation.requirements.length);
            this.update_requirement_status('uppercase', validation.requirements.upperCase);
            this.update_requirement_status('lowercase', validation.requirements.lowerCase);
            this.update_requirement_status('number', validation.requirements.number);
            this.update_requirement_status('special', validation.requirements.specialChar);
            return validation.valid;
        },

        update_requirement_status(type, isValid)
        {
            const element = document.getElementById(`req-${type}`);
            if(element)
            {
                element.classList.toggle('valid', isValid);
                element.classList.toggle('invalid', !isValid);
            }
        },

        async verificar_actualizar_password()
        {
            const btn = document.getElementById('btn-update-password');

            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Procesando...';

            const currentPassword = document.getElementById('current-password').value.trim();
            const newPassword = document.getElementById('new-password').value.trim();
            const confirmPassword = document.getElementById('confirm-password').value.trim();

            if(!currentPassword)
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    text: 'Debes ingresar tu contraseña actual',
                    confirmButtonText: 'Entendido'
                });
                btn.disabled = false;
                btn.textContent = 'Actualizar Contraseña';
                return;
            }
            if(!newPassword || !confirmPassword)
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    text: 'Debes completar ambos campos de la nueva contraseña',
                    confirmButtonText: 'Entendido'
                });
                btn.disabled = false;
                btn.textContent = 'Actualizar Contraseña';
                return;
            }

            if(newPassword !== confirmPassword)
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    text: 'La contraseña nueva no coincide con la confirmación',
                    confirmButtonText: 'Entendido'
                });
                btn.disabled = false;
                btn.textContent = 'Actualizar Contraseña';
                return;
            }

            if(!this.show_password_requirements())
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    text: 'La nueva contraseña no cumple con los requisitos de seguridad',
                    confirmButtonText: 'Entendido'
                });
                btn.disabled = false;
                btn.textContent = 'Actualizar Contraseña';
                return;
            }

            const idUsuario = this.id_usuario;
            if(!idUsuario)
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    text: 'No se pudo obtener el ID de usuario. Por favor, inicia sesión nuevamente.',
                    confirmButtonText: 'Entendido'
                });
                btn.disabled = false;
                btn.textContent = 'Actualizar Contraseña';
                return;
            }

            const verifyResponse = await axios.post(`${global_apiserver}/public/elearning/verificar_password/`, { currentPassword: currentPassword, ID: idUsuario });
            if(verifyResponse.data.response !== "success")
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    html: verifyResponse.data.message || 'Error al verificar contraseña',
                    confirmButtonText: 'Entendido'
                });
                btn.disabled = false;
                btn.textContent = 'Actualizar Contraseña';
                return;
            }

            const updateResponse = await axios.post(`${global_apiserver}/public/elearning/actualizar_password/`, { newPassword: newPassword, confirmPassword: confirmPassword, ID: idUsuario });
            if(updateResponse.data.response !== "success")
            {
                await Swal.fire(
                {
                    icon: 'error',
                    title: '¡Atención!',
                    html: updateResponse.data.message || 'Error al actualizar contraseña',
                    confirmButtonText: 'Entendido'
                });
                btn.disabled = false;
                btn.textContent = 'Actualizar Contraseña';
                return;
            }
            // Éxito
            await Swal.fire(
            {
                icon: 'success',
                title: '¡Contraseña actualizada!',
                text: 'Tu contraseña ha sido actualizada exitosamente',
                confirmButtonText: 'Entendido'
            });
            this.limpiar_campos_contrasena();
            btn.disabled = false;
            btn.textContent = 'Actualizar Contraseña';
        },

        limpiar_campos_contrasena()
        {
            ['current-password', 'new-password', 'confirm-password'].forEach(id =>
            {
                const input = document.getElementById(id);
                if(input)
                {
                    // Resetear el valor y tipo del input
                    input.value = '';
                    input.type = 'password';
                    // Encontrar el toggle específico para este input
                    const container = input.closest('.password-field');
                    if(container)
                    {
                        const toggle = container.querySelector('.toggle-password');
                        if(toggle)
                        {
                            const icon = toggle.querySelector('i');
                            if(icon)
                            {
                                // Resetear ícono a "ojo cerrado"
                                icon.classList.remove('bi-eye');
                                icon.classList.add('bi-eye-slash');
                            }
                            // Resetear estado del toggle si existe
                            if(toggle.onclick)
                            {
                                toggle.onclick = function()
                                {
                                    togglePassword(id, this);
                                };
                            }
                        }
                    }
                }
            });
            // Resetear indicadores de requisitos
            document.querySelectorAll('.password-requirements li').forEach(li =>
            {
                if(li)
                {
                    li.classList.remove('valid');
                    li.classList.add('invalid');
                    li.innerHTML = li.innerHTML.replace('✓', '✗');
                }
            });
            // Opcional: Forzar actualización de validaciones
            setTimeout(() =>
            {
                ['current-password', 'new-password', 'confirm-password'].forEach(id =>
                {
                    const input = document.getElementById(id);
                    if(input)
                    {
                        const event = new Event('input');
                        input.dispatchEvent(event);
                    }
                });
            }, 50);
        },

        reset_error_messages()
        {
            const errorElements = document.querySelectorAll('.error-message');
            errorElements.forEach(el => el.textContent = '');
        },

        mostrar_ocultar_password(fieldId)
        {
            const input = document.getElementById(fieldId);
            const toggle = input.nextElementSibling;
            const icon = toggle.querySelector('i');
            if(input.type === 'password')
            {
                input.type = 'text';
                icon.className = 'bi bi-eye';
                toggle.dataset.state = 'visible';
            }
            else
            {
                input.type = 'password';
                icon.className = 'bi bi-eye-slash';
                toggle.dataset.state = 'hidden';
            }
        },

        get_puntos_usuario: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/puntos_usuario/`, { params: { ID_USUARIO_PUBLICO:  this.id_usuario } });
            if(response.data.response == "success")
            {
                this.puntos_usuario = response.data.puntos || 0;
                this.puntos_historico_usuario = response.data.puntos_historico || 0;
                this.insignias_usuario = response.data.insignias || [];
                this.total_insignias_usuario = response.data.total_insignias || 0;
            }
        },

        get_insignias: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/insignias/`);
            if(response.data.response == "success")
            {
                this.insignias = response.data.insignias || [];
            }
        },

        actualizarMapa() {
            this.anchoVentana = window.innerWidth;
            this.$forceUpdate();
        },

        esDesbloqueada(id) {
            return this.insignias_usuario.some(insignia => insignia.ID === id);
        },

        get_modulos: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/modulos_usuario/`);
            if(response.data.response == "success")
            {
                this.modulos = response.data.modulos || [];
            }
        },

        estadoModulo(insigniaId) {
            const tieneInsignia = this.insignias_usuario.some(
                (ins) => ins.ID === insigniaId
            );

            if (tieneInsignia) {
                return "completado estrella";
            }

            const indexInsignia = this.insignias.findIndex((i) => i.ID === insigniaId);

            const todasAnterioresCompletadas = this.insignias
                .slice(0, indexInsignia)
                .every((insignia) => 
                    this.insignias_usuario.some((ins) => ins.ID === insignia.ID)
                );

            if (todasAnterioresCompletadas) {
                const siguienteNoCompletada = this.insignias.findIndex((insignia, idx) => 
                    idx < indexInsignia && 
                    !this.insignias_usuario.some((ins) => ins.ID === insignia.ID)
                );

                if (siguienteNoCompletada === -1) {
                    return "actual";
                }
            }

            return "bloqueado";
        },

        posicionModulo(index, total) {
            //AJUSTES DE LINEA ONDA DENTADA MAPA NIVEL
            const filaAltura = 100;
            const columnaEspacio = 15;
            const amplitudOnda = 20;
            const frecuencia = 2;
            const desplazamientoX = 10;
            const desplazamientoY = 60;

            let fila = 0;
            let x = 0;
            let y = 0;

            // sentido tramo
            if (index < 6) {
                fila = 0;
                x = desplazamientoX + index * columnaEspacio;
            } else if (index < 11) {
                fila = 1;
                x = desplazamientoX + (10.5 - index) * columnaEspacio;
            } else if (index < 16) {
                fila = 2;
                x = desplazamientoX + (index - 11.2) * columnaEspacio;
            } else {
                fila = 2.2;
                x = desplazamientoX + (index - 11.2) * columnaEspacio;
            }

            y = desplazamientoY + fila * filaAltura;
            const fase = index * frecuencia;
            y += Math.sin(fase) * amplitudOnda;

            return {
                x,
                y,
                style: {
                left: `${x}%`,
                top: `${y}px`,
                position: "absolute",
                transition: "all 0.5s ease",
                },
            };
        },

        curvaConexion(index) {
            const inicio = this.posicionModulo(index, this.insignias.length);
            const fin = this.posicionModulo(index + 1, this.insignias.length);

            const contenedorAncho = document.querySelector(".mapa-niveles")?.offsetWidth || 800;
            const x1 = (inicio.x / 100) * contenedorAncho;
            const x2 = (fin.x / 100) * contenedorAncho;
            const y1 = inicio.y + 15;
            const y2 = fin.y + 15;

            const controlX1 = x1 + (x2 - x1) / 2;
            const controlY1 = y1;
            const controlX2 = x1 + (x2 - x1) / 2;
            const controlY2 = y2;

            return `M ${x1},${y1} C ${controlX1},${controlY1} ${controlX2},${controlY2} ${x2},${y2}`;
        },

        get_recompensas_usuario: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/recompensas_usuario/`, { params: { ID_USUARIO_PUBLICO: this.id_usuario } });
            if(response.data.response == "success")
            {
                this.recompensas_usuario = response.data.data || [];
                if(this.recompensas_usuario.length > 0)
                {
                    this.usuario_nombre = this.recompensas_usuario[0].NOMBRE_USUARIO || 'Usuario';
                }
            }
        },

        ruta_a_imagen: function(nombre_imagen)
        {
            return global_reposerver + "/public/" + nombre_imagen;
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

        obtener_plantilla_certificado: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/obtener_imagen_certificado/`);
            if(response.data.response === "success")
            {
                const imagen = response.data.imagen;
                if(!imagen)
                {
                    return null;
                }
                if(!imagen.startsWith('data:image/') && !imagen.startsWith('/9j/') && !imagen.startsWith('iVBORw0KGgo'))
                {
                    return null;
                }
                this.plantilla_certificado_base64 = imagen;
                return imagen;
            }
            else
            {
                return null;
            }
        },

        cargar_plantilla_certificado: async function()
        {
            await this.obtener_plantilla_certificado();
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

        generar_pdf_con_plantilla: function(nombre_usuario, nombre_recompensa, codigo_cupon, id_cupon, fecha_vencimiento, imagen_base64, clave_personalizada, descripcion_recompensa)
        {
            if(!imagen_base64)
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>No se proporcionó la imagen del certificado</strong><br>La imagen base64 está vacía o no está definida',
                    icon: 'error'
                });
                return;
            }
            let imagen_para_pdf = imagen_base64;
            if(!imagen_base64.startsWith('data:image/'))
            {
                if(imagen_base64.startsWith('/9j/'))
                {
                    imagen_para_pdf = 'data:image/jpeg;base64,' + imagen_base64;
                }
                else if(imagen_base64.startsWith('iVBORw0KGgo'))
                {
                    imagen_para_pdf = 'data:image/png;base64,' + imagen_base64;
                }
                else
                {
                    imagen_para_pdf = 'data:image/jpeg;base64,' + imagen_base64;
                }
            }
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
            try
            {
                const docDefinition = {
                    pageOrientation: 'landscape',
                    pageSize: 'A4',
                    pageMargins: [0, 0, 0, 0],
                    background:
                    {
                        image: imagen_para_pdf,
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
                const self = this;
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

        descargar_certificado: async function(recompensa)
        {
            if(!recompensa || !recompensa.CODIGO)
            {
                Swal.fire(
                {
                    title: 'Error',
                    html: '<strong>No se encontraron los datos del canje</strong>',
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
            const nombre_usuario = recompensa.NOMBRE_USUARIO || this.usuario_nombre;
            const codigo_cupon = recompensa.CODIGO;
            const id_cupon = recompensa.ID_CUPON;
            const fecha_vencimiento = recompensa.FECHA_EXPIRACION || 'Sin vencimiento';
            const id_recompensa_usuario = recompensa.ID;
            const nombre_opcion = recompensa.NOMBRE_OPCION || recompensa.DESCRIPCION || '';
            const clave_personalizada = this.generar_clave(nombre_usuario, recompensa.NOMBRE, fecha_vencimiento, id_cupon, codigo_cupon, id_recompensa_usuario);
            const self = this;
            if(this.plantilla_certificado_base64)
            {
                this.generar_pdf_con_plantilla(nombre_usuario, recompensa.NOMBRE, codigo_cupon, id_cupon, fecha_vencimiento, this.plantilla_certificado_base64, clave_personalizada, nombre_opcion);
            }
            else
            {
                this.image_to_data_url('assets/images/plantilla.jpg', function(dataURL)
                {
                    if(dataURL)
                    {
                        self.generar_pdf_con_plantilla(nombre_usuario, recompensa.NOMBRE, codigo_cupon, id_cupon, fecha_vencimiento, dataURL, clave_personalizada, nombre_opcion);
                    }
                    else
                    {
                        self.generar_pdf_sin_fondo(nombre_usuario, recompensa.NOMBRE, codigo_cupon, id_cupon, fecha_vencimiento, clave_personalizada, nombre_opcion);
                    }
                });
            }
        },

        get_historial_puntos: async function()
        {
            let response = await axios.get(`${global_apiserver}/public/elearning/historial_puntos/`, { params: { ID_USUARIO_PUBLICO: this.id_usuario } });
            if(response.data.response == "success")
            {
                this.historial_puntos = response.data.data || [];
            }
        },

        formatear_fecha_historial: function(fecha)
        {
            if(!fecha) return '';
            const fechaObj = new Date(fecha);
            return fechaObj.toLocaleDateString('es-ES',
            {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        ver_mas_puntos: function()
        {
            this.puntos_mostrados += this.incremento_puntos;
        },

        obtener_frase_aleatoria: function()
        {
            if(this.frases_motivacionales.length === 0)
            {
                return '';
            }
            const indice_aleatorio = Math.floor(Math.random() * this.frases_motivacionales.length);
            return this.frases_motivacionales[indice_aleatorio];
        },

        cambiar_frase_motivacional: function()
        {
            let nueva_frase = this.obtener_frase_aleatoria();
            while(nueva_frase === this.frase_motivacional_actual && this.frases_motivacionales.length > 1)
            {
                nueva_frase = this.obtener_frase_aleatoria();
            }
            this.frase_motivacional_actual = nueva_frase;
        },

        iniciar_frases_motivacionales: function()
        {
            this.frase_motivacional_actual = this.obtener_frase_aleatoria();
            this.intervalo_frase = setInterval(() =>
            {
                this.cambiar_frase_motivacional();
            }, 5000);
        },
    },

    beforeDestroy: function()
    {
        if(this.intervalo_frase)
        {
            clearInterval(this.intervalo_frase);
        }
    }
});
