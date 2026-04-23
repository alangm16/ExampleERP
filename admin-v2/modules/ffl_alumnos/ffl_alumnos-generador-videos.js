axios.defaults.headers.common['token'] = GLOBAL_TOKEN;
axios.defaults.headers.common['sesion'] = GLOBAL_SESION;

var app = new Vue(
{
    el: '#vue-content',
    data:
    {
        total_de_resultados: 0,
        videos: [],
        videos_excel: [],
        cantidad_registros_elegida: 10,
        cantidades_registros: [10, 25, 50, 100],
        pagina_actual: 1,
        total_de_paginas: 0,
        current_step: 1,
        show_advanced_options: false,
        video_file: null,
        plantilla_seleccionada: {},
        plantillas_disponibles: [],
        tipo_medio_seleccionado: 'VIDEO',
        plantillas_imagenes: [],
        plantillas_videos: [],
        nueva_plantilla_categoria: 'cumpleanos',
        archivo_plantilla_seleccionado: null,
        subiendo_plantilla: false,
        cargando_plantillas: false,
        dropzone_active: false,
        csv_dropzone_active: false,
        single_name_box_active: false,
        csv_file: null,
        csv_upload_box_active: false,
        people_data: [],
        ready_to_generate: false,
        font_size: 40,
        font_color: '#FFFFFF',
        font_family: "'Montserrat'",
        text_position: 45,
        text_position_horizontal: 19,
        text_template: '',
        duration: 7,
        videos_generados: [],
        generated_videos: [],
        dropzone_csv: null,
        csv_file_info: {
            nombre: '',
            peso: '',
            total_registros: 0
        },
        texto_breve: '',
        texto_breve_font_size: 30,
        texto_breve_font_color: '#000000',
        texto_breve_font_family: 'Arial',
        texto_breve_position: 20,
        texto_breve_position_horizontal: 50,
        texto_breve_duration: 7,
        show_texto_breve_config: false
    },

    mounted: async function()
    {
        await this.obtener_plantillas();
        await this.obtener_videos();
        this.actualizar_estilo_overlay();
        this.mostrar_advertencia_firefox();
    },

    watch:
    {
        font_size: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        font_color: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        font_family: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        text_position: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        text_position_horizontal: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        text_template: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },

        tipo_medio_seleccionado: function()
        {
            this.$nextTick(() => {
                this.mostrar_advertencia_firefox();
            });
        },
        plantilla_seleccionada: function()
        {
            this.verificar_listo_para_generar();
        },
        people_data: function()
        {
            this.verificar_listo_para_generar();
        },
        video_file: function()
        {
            this.verificar_listo_para_generar();
        },

        texto_breve_font_size: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        texto_breve_font_color: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        texto_breve_font_family: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        texto_breve_position: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        texto_breve_position_horizontal: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },
        texto_breve: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        }
    },

    methods:
    {
        draw_multiline_text: function(ctx, text, x, y, line_height_multiplier)
        {
            if(!text) return;
            line_height_multiplier = line_height_multiplier || 1.2;
            const normalized_text = text.replace(/\r\n/g, '\n').replace(/\r/g, '\n');
            const lines = normalized_text.split('\n');
            const font_size_match = ctx.font.match(/(\d+(?:\.\d+)?)px/);
            const current_font_size = font_size_match ? parseFloat(font_size_match[1]) : 40;
            const line_height = current_font_size * line_height_multiplier;
            const total_height = lines.length * line_height;
            const start_y = y - (total_height / 2) + (line_height / 2);
            for(let i = 0; i < lines.length; i++)
            {
                const current_y = start_y + (i * line_height);
                ctx.fillText(lines[i], x, current_y);
            }
        },

        next_step: function()
        {
            if(this.current_step < 5)
            {
                this.current_step++;
            }
        },

        generar_y_continuar: async function()
        {
            if(this.tipo_medio_seleccionado === 'VIDEO')
            {
                await this.generate_videos();
            }
            else
            {
                await this.generate_images();
            }
            if(this.generated_videos && this.generated_videos.length > 0)
            {
                this.current_step = 5;
            }
        },

        prev_step: function()
        {
            if(this.current_step > 1)
            {
                this.current_step--;
            }
        },

        toggle_advanced_options: function()
        {
            this.show_advanced_options = !this.show_advanced_options;
            if(this.show_advanced_options)
            {
                this.show_texto_breve_config = false;
            }
        },

        toggle_texto_breve_config: function()
        {
            this.show_texto_breve_config = !this.show_texto_breve_config;
            if(this.show_texto_breve_config)
            {
                this.show_advanced_options = false;
            }
        },

        obtener_plantillas: async function()
        {
            this.cargando_plantillas = true;
            const response_videos = await axios.get(GLOBAL_APISERVER + '/private/webinars/plantillas_obtener_todas/?tipo_archivo=VIDEO');
            const response_imagenes = await axios.get(GLOBAL_APISERVER + '/private/webinars/plantillas_obtener_todas/?tipo_archivo=IMAGEN');
            if(response_videos.data.response === "success")
            {
                this.plantillas_videos = response_videos.data.data || [];
            }
            else
            {
                toastr.error(response_videos.data.message || 'Error al obtener videos');
            }
            if(response_imagenes.data.response === "success")
            {
                this.plantillas_imagenes = response_imagenes.data.data || [];
            }
            else
            {
                toastr.error(response_imagenes.data.message || 'Error al obtener imágenes');
            }
            this.actualizar_plantillas_disponibles();
            this.cargando_plantillas = false;
        },

        actualizar_plantillas_disponibles: function()
        {
            if(this.tipo_medio_seleccionado === 'VIDEO')
            {
                this.plantillas_disponibles = this.plantillas_videos;
            }
            else
            {
                this.plantillas_disponibles = this.plantillas_imagenes;
            }
        },

        cambiar_tipo_medio: function(tipo)
        {
            this.tipo_medio_seleccionado = tipo;
            this.plantilla_seleccionada = {};
            this.video_file = null;
            this.actualizar_plantillas_disponibles();
        },

        get_video_url: function(archivo)
        {
            if(this.tipo_medio_seleccionado === 'VIDEO')
            {
                return GLOBAL_PUBLIC_REPO + '/videos_plantillas/' + archivo;
            }
            else
            {
                return GLOBAL_PUBLIC_REPO + '/imagenes_plantillas/' + archivo;
            }
        },

        formatear_peso: function(bytes)
        {
            if(bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },

        iniciar_subida_plantilla: function()
        {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = this.tipo_medio_seleccionado === 'VIDEO' ? 'video/*' : 'image/*';
            input.style.display = 'none';
            input.onchange = (event) => {
                const file = event.target.files[0];
                if(file)
                {
                    const es_valido = this.tipo_medio_seleccionado === 'VIDEO' ? this.validar_archivo_video(file) : this.validar_archivo_imagen(file);
                    if(es_valido)
                    {
                        this.archivo_plantilla_seleccionado = file;
                        this.mostrar_selector_categoria();
                    }
                }
            };
            document.body.appendChild(input);
            input.click();
            document.body.removeChild(input);
        },

        mostrar_selector_categoria: function()
        {
            const categorias = [
                { value: 'cumpleanos', text: 'Cumpleaños' },
                { value: 'aniversario', text: 'Aniversario' },
                { value: 'graduacion', text: 'Graduación' },
                { value: 'reunion', text: 'Reunión' },
                { value: 'otro', text: 'Otro' },
                { value: 'general', text: 'General' }
            ];

            const opciones = categorias.map(cat => 
                `<option value="${cat.value}">${cat.text}</option>`
            ).join('');

            const icono = this.tipo_medio_seleccionado === 'VIDEO' ? 'fa-video' : 'fa-image';
            const tipo_texto = this.tipo_medio_seleccionado === 'VIDEO' ? 'video' : 'imagen';

            Swal.fire({
                title: 'Selecciona la categoría',
                html: `
                    <div class="text-center mb-3">
                        <i class="fas ${icono} fa-3x text-primary mb-3"></i>
                        <p class="mb-3">Archivo seleccionado: <strong>${this.archivo_plantilla_seleccionado.name}</strong></p>
                        <p class="text-muted">Elige la categoría que mejor describa tu ${tipo_texto}</p>
                    </div>
                    <select id="categoria_select" class="form-control form-control-lg">
                        ${opciones}
                    </select>
                `,
                showCancelButton: true,
                confirmButtonText: 'Subir plantilla',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#3699ff',
                cancelButtonColor: '#6c757d',
                backdrop: true,
                width: '500px',
                preConfirm: () => {
                    const categoria = document.getElementById('categoria_select').value;
                    if(!categoria)
                    {
                        Swal.showValidationMessage('Por favor selecciona una categoría');
                        return false;
                    }
                    return categoria;
                }
            }).then((result) => {
                if(result.isConfirmed)
                {
                    this.nueva_plantilla_categoria = result.value;
                    this.subir_plantilla();
                }
                else
                {
                    this.archivo_plantilla_seleccionado = null;
                }
            });
        },

        seleccionar_archivo_plantilla: function(event)
        {
            const file = event.target.files[0];
            if(file)
            {
                if(this.validar_archivo_video(file))
                {
                    this.archivo_plantilla_seleccionado = file;
                    toastr.success('Archivo seleccionado: ' + file.name);
                }
                else
                {
                    event.target.value = '';
                }
            }
        },

        subir_plantilla: async function()
        {
            if(!this.archivo_plantilla_seleccionado)
            {
                const tipo_texto = this.tipo_medio_seleccionado === 'VIDEO' ? 'video' : 'imagen';
                Swal.fire({
                    icon: 'warning',
                    title: 'Archivo requerido',
                    text: `Por favor selecciona un archivo de ${tipo_texto} para subir`,
                    confirmButtonColor: '#3699ff',
                    backdrop: true
                });
                return;
            }

            this.subiendo_plantilla = true;

            const tipo_texto = this.tipo_medio_seleccionado === 'VIDEO' ? 'video' : 'imagen';
            Swal.fire({
                title: 'Subiendo plantilla...',
                text: `Por favor espera mientras se sube tu ${tipo_texto}`,
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                backdrop: true,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const form_data = new FormData();
            const campo_nombre = this.tipo_medio_seleccionado === 'VIDEO' ? 'video' : 'imagen';
            const endpoint = this.tipo_medio_seleccionado === 'VIDEO' ? '/private/webinars/upload_video_plantilla/' : '/private/webinars/upload_imagen_plantilla/'; 
            form_data.append(campo_nombre, this.archivo_plantilla_seleccionado);
            form_data.append('categoria', this.nueva_plantilla_categoria);
            const response = await axios.post(GLOBAL_APISERVER + endpoint, form_data, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            });

            if(response.data.response === "success")
            {
                Swal.fire({
                    icon: 'success',
                    title: '¡Plantilla subida!',
                    text: `Tu plantilla de ${tipo_texto} se ha subido correctamente`,
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    confirmButtonColor: '#3699ff',
                    backdrop: true
                }); 
                await this.refrescar_plantillas();
                this.archivo_plantilla_seleccionado = null;
                const input_element = document.getElementById('archivo_plantilla');
                if(input_element) input_element.value = '';
            }
            else
            {
                Swal.fire({
                    icon: 'error',
                    title: 'Error al subir',
                    text: response.data.message || 'No se pudo subir la plantilla',
                    backdrop: true
                });
            }
            this.subiendo_plantilla = false;
        },

        seleccionar_plantilla: function(plantilla)
        {
            this.plantilla_seleccionada = plantilla;
            this.cargar_video_desde_plantilla();

            const tipo_texto = this.tipo_medio_seleccionado === 'VIDEO' ? 'Video' : 'Imagen';
            const tipo_plural = this.tipo_medio_seleccionado === 'VIDEO' ? 'videos' : 'imágenes';

            Swal.fire({
                icon: 'success',
                title: `¡${tipo_texto} listo!`,
                html: `Plantilla seleccionada: <strong>${this.plantilla_seleccionada.NOMBRE_ARCHIVO}</strong><br><br>Ya puedes configurar el texto y generar tus ${tipo_plural}`,
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false,
                backdrop: true
            });
        },

        trigger_file_select: function()
        {
            document.getElementById('archivo_plantilla').click();
        },

        cambiar_archivo: function()
        {
            this.archivo_plantilla_seleccionado = null;
            this.trigger_file_select();
        },

        handle_drag_over: function(event)
        {
            event.preventDefault();
            this.dropzone_active = true;
        },

        handle_drag_leave: function(event)
        {
            event.preventDefault();
            this.dropzone_active = false;
        },

        handle_drop: function(event)
        {
            event.preventDefault();
            this.dropzone_active = false;
            const files = event.dataTransfer.files;
            if(files.length > 0)
            {
                const file = files[0];
                if(this.validar_archivo_video(file))
                {
                    this.archivo_plantilla_seleccionado = file;
                    toastr.success('Archivo seleccionado: ' + file.name);
                }
            }
        },

        validar_archivo_video: function(file)
        {
            const tipos_permitidos = ['video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/flv', 'video/webm', 'video/x-msvideo', 'video/quicktime'];
            const extensiones_permitidas = ['.mp4', '.avi', '.mov', '.wmv', '.flv', '.webm', '.mkv'];
            const nombre_archivo = file.name.toLowerCase();
            const extension_valida = extensiones_permitidas.some(ext => nombre_archivo.endsWith(ext));
            if(!extension_valida)
            {
                toastr.error('Formato de archivo no válido. Use: MP4, AVI, MOV, WMV, FLV, WEBM, MKV');
                return false;
            }
            if(file.size > 100 * 1024 * 1024)
            {
                toastr.error('El archivo es demasiado grande. Máximo 100MB');
                return false;
            }
            return true;
        },

        validar_archivo_imagen: function(file)
        {
            const extensiones_permitidas = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg', '.bmp'];
            const nombre_archivo = file.name.toLowerCase();
            const extension_valida = extensiones_permitidas.some(ext => nombre_archivo.endsWith(ext));
            if(!extension_valida)
            {
                toastr.error('Formato de archivo no válido. Use: JPG, JPEG, PNG, GIF, WEBP, SVG, BMP');
                return false;
            }
            if(file.size > 10 * 1024 * 1024)
            {
                toastr.error('El archivo es demasiado grande. Máximo 10MB');
                return false;
            }
            return true;
        },

        handle_csv_drag_over: function(event)
        {
            event.preventDefault();
            this.csv_dropzone_active = true;
        },

        handle_csv_drag_leave: function(event)
        {
            event.preventDefault();
            this.csv_dropzone_active = false;
        },

        handle_csv_drop: function(event)
        {
            event.preventDefault();
            this.csv_dropzone_active = false;
            const files = event.dataTransfer.files;
            if(files.length > 0)
            {
                const file = files[0];
                if(this.validar_archivo_csv(file))
                {
                    this.text_template = '';
                    this.single_name_box_active = false;
                    this.csv_file = file;
                    this.csv_upload_box_active = true;
                    this.csv_info = `Seleccionado: ${file.name}`;
                    toastr.success('Archivo CSV seleccionado: ' + file.name);
                    this.procesar_csv(file);
                }
            }
        },

        validar_archivo_csv: function(file)
        {
            const nombre_archivo = file.name.toLowerCase();
            if(!nombre_archivo.endsWith('.csv'))
            {
                toastr.error('Formato de archivo no válido. Solo se permiten archivos CSV');
                return false;
            }
            if(file.size > 10 * 1024 * 1024)
            {
                toastr.error('El archivo es demasiado grande. Máximo 10MB');
                return false;
            }
            return true;
        },

        cambiar_csv_archivo: function()
        {
            this.csv_file = null;
            this.csv_upload_box_active = false;
            document.getElementById('csv_file').value = '';
            this.people_data = [];
            if(!this.text_template || this.text_template.trim() === '')
            {
                this.text_template = '';
            }
            this.verificar_listo_para_generar();
        },

        refrescar_plantillas: async function()
        {
            const plantilla_actual = this.plantilla_seleccionada;
            await this.obtener_plantillas();
            if(plantilla_actual.ID)
            {
                const plantilla_encontrada = this.plantillas_disponibles.find(p => p.ID === plantilla_actual.ID);
                if(plantilla_encontrada)
                {
                    this.plantilla_seleccionada = plantilla_encontrada;
                }
            }
        },

        cargar_video_desde_plantilla: async function()
        {
            if(!this.plantilla_seleccionada.ID || !this.plantilla_seleccionada.ARCHIVO)
            {
                return;
            }

            const video_status = document.getElementById('video_status');
            const video_status_text = document.getElementById('video_status_text');
            video_status_text.textContent = `Cargando video: ${this.plantilla_seleccionada.NOMBRE_ARCHIVO}...`;
            video_status.className = 'alert alert-info';
            this.mostrar_spinner_carga();
            this.limpiar_video_anterior();
            const overlay = document.getElementById('name_overlay');
            if(overlay)
            {
                overlay.style.opacity = '0.3';
                overlay.textContent = 'Cargando nueva plantilla...';
                overlay.style.color = '#FFA500';
            }

            const video_url = this.get_video_url(this.plantilla_seleccionada.ARCHIVO);
            const response = await axios.get(video_url, { responseType: 'blob' });
            if(response.status === 200)
            {
                const blob = response.data;
                this.video_file = new File([blob], this.plantilla_seleccionada.NOMBRE_ARCHIVO, {type: blob.type});
                video_status_text.textContent = `Video cargado: ${this.plantilla_seleccionada.NOMBRE_ARCHIVO}`;
                video_status.className = 'alert alert-success'; 
                this.ocultar_spinner_carga();
                if(overlay)
                {
                    overlay.style.opacity = '1';
                }
                setTimeout(() => {
                    this.cargar_vista_previa_video();
                }, 200);
                this.verificar_listo_para_generar();
            }
            else
            {
                this.ocultar_spinner_carga();
                video_status_text.textContent = `Error al cargar video: ${this.plantilla_seleccionada.NOMBRE_ARCHIVO}`;
                video_status.className = 'alert alert-danger';
                toastr.error('Error al cargar el video de la plantilla');
                if(overlay)
                {
                    overlay.style.opacity = '1';
                    overlay.textContent = 'Espera un momento...';
                    overlay.style.color = '#FF0000';
                }
            }
        },

        activate_single_name_box: function()
        {
            if(this.single_name_box_active)
            {
                return;
            }
            this.single_name_box_active = true;
            this.csv_upload_box_active = false;
            if(this.dropzone_csv)
            {
                this.dropzone_csv.destroy();
                this.dropzone_csv = null;
            }
            this.csv_file_info = {
                nombre: '',
                peso: '',
                total_registros: 0
            };
            if(this.csv_file)
            {
                this.csv_file = null;
                document.getElementById('csv_file').value = '';
            }
        },

        activate_csv_box: function()
        {
            if(this.csv_upload_box_active)
            {
                return;
            } 
            this.csv_upload_box_active = true;
            this.single_name_box_active = false;
            if(this.text_template)
            {
                this.text_template = '';
                this.people_data = [];
            }
            this.$nextTick(() => {
                if(this.dropzone_csv)
                {
                    this.dropzone_csv.destroy();
                    this.dropzone_csv = null;
                }
                this.crear_dropzone_csv();
            });
        },

        handle_single_name_input: function()
        {
            const template = this.text_template.trim();
            if(template)
            {
                let name = 'Usuario';
                name = template.trim();
                this.people_data = [{
                    name: name
                }];
                this.single_name_box_active = true;
                this.csv_upload_box_active = false;
                if(this.csv_file)
                {
                    this.csv_file = null;
                    document.getElementById('csv_file').value = '';
                }
                this.verificar_listo_para_generar();
            }
            else
            {
                this.people_data = [];
                this.single_name_box_active = false;
                this.verificar_listo_para_generar();
            }
        },

        handle_csv_file_change: function(event)
        {
            const file = event.target.files[0];
            if(file)
            {
                if(this.validar_archivo_csv(file))
                {
                    this.text_template = '';
                    this.single_name_box_active = false;
                    this.csv_file = file;
                    this.csv_upload_box_active = true;
                    toastr.success('Archivo CSV seleccionado: ' + file.name);
                    this.procesar_csv(file);
                }
                else
                {
                    event.target.value = '';
                }
            }
        },

        trigger_csv_upload: function()
        {
            document.getElementById('csv_file').click();
        },

        procesar_csv: function(file)
        {
            const self = this;
            Papa.parse(file, {
                complete: function(results)
                {
                    self.people_data = [];
                    const data = results.data;
                    let count = 0; 
                    for(let i = 0; i < data.length; i++)
                    {
                        const row = data[i];
                        if(row && row.length >= 1 && row[0])
                        {
                            const name = row[0].trim();     
                            if(!name)
                            {
                                continue;
                            }
                            if(i === 0 && (name.toLowerCase() === 'nombre' || name.toLowerCase() === 'name'))
                            {
                                continue;
                            }
                            self.people_data.push({
                                name: name
                            });
                            count++;
                        }
                    }
                    if(count > 0)
                    {
                        toastr.success(`${count} nombre(s) cargado(s) correctamente`);
                    }
                    self.verificar_listo_para_generar();
                    self.forzar_actualizacion_overlay();
                },
                error: function(error)
                {
                    toastr.error('Error al procesar CSV: ' + error.message);
                }
            });
        },

        cargar_vista_previa_video: function()
        {
            if(this.video_file)
            {
                if(this.tipo_medio_seleccionado === 'VIDEO')
                {
                    const video = document.getElementById('preview_video');
                    if(video.src)
                    {
                        URL.revokeObjectURL(video.src);
                        video.src = '';
                        video.load();
                    }
                    const overlay = document.getElementById('name_overlay');
                    if(overlay)
                    {
                        overlay.style.opacity = '0.5';
                        overlay.textContent = 'Preparando video...';
                        overlay.style.color = '#FFA500';
                    }
                    const video_url = URL.createObjectURL(this.video_file);
                    video.src = video_url;
                    const self = this;
                    video.onloadstart = () => {
                        if(overlay)
                        {
                            overlay.textContent = 'Cargando video...';
                            overlay.style.color = '#FFA500';
                        }
                    };
                    video.oncanplay = () => {
                        if(overlay)
                        {
                            overlay.style.opacity = '1';
                        }
                        this.actualizar_estilo_overlay();
                    };
                    video.onerror = () => {
                        if(overlay)
                        {
                            overlay.style.opacity = '1';
                            overlay.textContent = 'Espera un momento...';
                            overlay.style.color = '#FF0000';
                        }
                    };
                    video.ontimeupdate = function() {
                        self.actualizar_opacidad_preview();
                    };
                    setTimeout(() => {
                        this.actualizar_estilo_overlay();
                    }, 500);
                }
                else
                {
                    const image = document.getElementById('preview_image');
                    if(image.src)
                    {
                        URL.revokeObjectURL(image.src);
                        image.src = '';
                    }
                    const overlay = document.getElementById('name_overlay');
                    if(overlay)
                    {
                        overlay.style.opacity = '0.5';
                        overlay.textContent = 'Preparando imagen...';
                        overlay.style.color = '#FFA500';
                    }
                    const image_url = URL.createObjectURL(this.video_file);
                    image.src = image_url;
                    image.onload = () => {
                        if(overlay)
                        {
                            overlay.style.opacity = '1';
                        }
                        this.actualizar_estilo_overlay();
                    };
                    image.onerror = () => {
                        if(overlay)
                        {
                            overlay.style.opacity = '1';
                            overlay.textContent = 'Error al cargar imagen...';
                            overlay.style.color = '#FF0000';
                        }
                    };
                    setTimeout(() => {
                        this.actualizar_estilo_overlay();
                    }, 500);
                }
            }
        },

        actualizar_estilo_overlay: function()
        {
            const OVERLAY_BASE_WIDTH = 800;
            const overlay = document.getElementById('name_overlay');
            const media_element = this.tipo_medio_seleccionado === 'VIDEO' ? document.getElementById('preview_video') : document.getElementById('preview_image');
            if(!overlay) return;
            let font_size_final = this.font_size;
            let effective_left = this.text_position_horizontal;
            let effective_top = this.text_position;
            if(media_element && this.video_file)
            {
                if(this.tipo_medio_seleccionado === 'IMAGEN')
                {
                    if(media_element.naturalWidth && media_element.naturalHeight &&
                       media_element.clientWidth && media_element.clientHeight)
                    {
                        const container_ratio = media_element.clientWidth / media_element.clientHeight;
                        const image_ratio = media_element.naturalWidth / media_element.naturalHeight;
                        const is_image_wider = image_ratio > container_ratio;

                        let effective_width, effective_height;
                        let offset_x = 0, offset_y = 0;

                        if(is_image_wider)
                        {
                            effective_width = media_element.clientWidth;
                            effective_height = media_element.clientWidth / image_ratio;
                            offset_y = (media_element.clientHeight - effective_height) / 2;
                        }
                        else
                        {
                            effective_height = media_element.clientHeight;
                            effective_width = media_element.clientHeight * image_ratio;
                            offset_x = (media_element.clientWidth - effective_width) / 2;
                        }

                        font_size_final = this.font_size * (effective_width / OVERLAY_BASE_WIDTH);

                        effective_left = ((offset_x + (effective_width * this.text_position_horizontal / 100)) / media_element.clientWidth) * 100;
                        effective_top = ((offset_y + (effective_height * this.text_position / 100)) / media_element.clientHeight) * 100;
                    }
                    else if(media_element.naturalWidth > 0)
                    {
                        font_size_final = this.font_size * (media_element.naturalWidth / OVERLAY_BASE_WIDTH);
                    }
                }
                else if(this.tipo_medio_seleccionado === 'VIDEO')
                {
                    if(media_element.clientWidth > 0)
                    {
                        font_size_final = this.font_size * (media_element.clientWidth / OVERLAY_BASE_WIDTH);
                    }
                }
            }
            overlay.style.setProperty('font-size', font_size_final + 'px', 'important');
            overlay.style.setProperty('color', this.font_color, 'important');
            overlay.style.setProperty('font-family', this.font_family, 'important');
            overlay.style.setProperty('top', effective_top + '%', 'important');
            overlay.style.setProperty('left', effective_left + '%', 'important');
            overlay.style.setProperty('transform', 'translate(-50%, -50%)', 'important');
            overlay.style.setProperty('white-space', 'pre-line', 'important');
            const texto_preview = this.people_data.length > 0 && (!this.text_template || this.text_template.trim() === '')
                ? this.people_data[0].name
                : (this.text_template || 'escribe aquí el nombre');
            overlay.textContent = texto_preview;
            const texto_breve_overlay = document.getElementById('texto_breve_overlay');
            if(texto_breve_overlay && this.texto_breve && this.texto_breve.trim() !== '')
            {
                let texto_breve_font_size_final = this.texto_breve_font_size;
                let texto_breve_effective_left = this.texto_breve_position_horizontal;
                let texto_breve_effective_top = this.texto_breve_position;

                if(media_element && this.video_file)
                {
                    if(this.tipo_medio_seleccionado === 'IMAGEN')
                    {
                        if(media_element.naturalWidth && media_element.naturalHeight &&
                           media_element.clientWidth && media_element.clientHeight)
                        {
                            const container_ratio = media_element.clientWidth / media_element.clientHeight;
                            const image_ratio = media_element.naturalWidth / media_element.naturalHeight;
                            const is_image_wider = image_ratio > container_ratio;

                            let effective_width, effective_height;
                            let offset_x = 0, offset_y = 0;

                            if(is_image_wider)
                            {
                                effective_width = media_element.clientWidth;
                                effective_height = media_element.clientWidth / image_ratio;
                                offset_y = (media_element.clientHeight - effective_height) / 2;
                            }
                            else
                            {
                                effective_height = media_element.clientHeight;
                                effective_width = media_element.clientHeight * image_ratio;
                                offset_x = (media_element.clientWidth - effective_width) / 2;
                            }

                            texto_breve_font_size_final = this.texto_breve_font_size * (effective_width / OVERLAY_BASE_WIDTH);

                            texto_breve_effective_left = ((offset_x + (effective_width * this.texto_breve_position_horizontal / 100)) / media_element.clientWidth) * 100;
                            texto_breve_effective_top = ((offset_y + (effective_height * this.texto_breve_position / 100)) / media_element.clientHeight) * 100;
                        }
                        else if(media_element.naturalWidth > 0)
                        {
                            texto_breve_font_size_final = this.texto_breve_font_size * (media_element.naturalWidth / OVERLAY_BASE_WIDTH);
                        }
                    }
                    else if(this.tipo_medio_seleccionado === 'VIDEO')
                    {
                        if(media_element.clientWidth > 0)
                        {
                            texto_breve_font_size_final = this.texto_breve_font_size * (media_element.clientWidth / OVERLAY_BASE_WIDTH);
                        }
                    }
                }
                texto_breve_overlay.style.setProperty('font-size', texto_breve_font_size_final + 'px', 'important');
                texto_breve_overlay.style.setProperty('color', this.texto_breve_font_color, 'important');
                texto_breve_overlay.style.setProperty('font-family', this.texto_breve_font_family, 'important');
                texto_breve_overlay.style.setProperty('top', texto_breve_effective_top + '%', 'important');
                texto_breve_overlay.style.setProperty('left', texto_breve_effective_left + '%', 'important');
                texto_breve_overlay.style.setProperty('transform', 'translate(-50%, -50%)', 'important');
                texto_breve_overlay.style.setProperty('white-space', 'pre-line', 'important');
                texto_breve_overlay.textContent = this.texto_breve;
                texto_breve_overlay.style.display = 'block';
            }
            else if(texto_breve_overlay)
            {
                texto_breve_overlay.style.display = 'none';
            }
        },

        actualizar_opacidad_preview: function()
        {
            const video = document.getElementById('preview_video');
            const overlay = document.getElementById('name_overlay');
            const texto_breve_overlay = document.getElementById('texto_breve_overlay');
            if(!video || (!overlay && !texto_breve_overlay) || video.paused) return;
            const t = video.currentTime;
            const text_duration = parseFloat(this.duration) || 7;
            const texto_breve_duration = parseFloat(this.texto_breve_duration) || 3;
            const fade_duration = 0.5;
            let alpha = 1;
            if(overlay)
            {
                if(text_duration > 0)
                {
                    if(t < text_duration - fade_duration)
                    {
                        alpha = 1;
                    }
                    else if(t < text_duration)
                    {
                        alpha = 1 - ((t - (text_duration - fade_duration)) / fade_duration);
                    }
                    else
                    {
                        alpha = 0;
                    }
                }
                else
                {
                    const video_total = video.duration || 10;
                    const fade_start = video_total - fade_duration;
                    if(t < fade_start)
                    {
                        alpha = 1;
                    }
                    else if(t <= fade_start + fade_duration)
                    {
                        alpha = 1 - (t - fade_start) / fade_duration;
                    }
                    else
                    {
                        alpha = 0;
                    }
                }
                overlay.style.setProperty('opacity', Math.max(0, Math.min(1, alpha)), 'important');
            }
            if(texto_breve_overlay && this.texto_breve && this.texto_breve.trim() !== '')
            {
                let texto_breve_alpha = 1;

                if(texto_breve_duration > 0)
                {
                    if(t < texto_breve_duration - fade_duration)
                    {
                        texto_breve_alpha = 1;
                    }
                    else if(t < texto_breve_duration)
                    {
                        texto_breve_alpha = 1 - ((t - (texto_breve_duration - fade_duration)) / fade_duration);
                    }
                    else
                    {
                        texto_breve_alpha = 0;
                    }
                }
                else
                {
                    const video_total = video.duration || 10;
                    const fade_start = video_total - fade_duration;
                    if(t < fade_start)
                    {
                        texto_breve_alpha = 1;
                    }
                    else if(t <= fade_start + fade_duration)
                    {
                        texto_breve_alpha = 1 - (t - fade_start) / fade_duration;
                    }
                    else
                    {
                        texto_breve_alpha = 0;
                    }
                }

                texto_breve_overlay.style.setProperty('opacity', Math.max(0, Math.min(1, texto_breve_alpha)), 'important');
            }
        },

        forzar_actualizacion_overlay: function()
        {
            this.$nextTick(() => {
                this.actualizar_estilo_overlay();
            });
        },

        limpiar_video_anterior: function()
        {
            const video = document.getElementById('preview_video');
            if(video && video.src)
            {
                URL.revokeObjectURL(video.src);
                video.src = '';
                video.load();
            }
            this.video_file = null;
        },

        mostrar_spinner_carga: function()
        {
            const spinner = document.getElementById('video_loading_spinner');
            if(spinner)
            {
                spinner.style.display = 'block';
            }
        },

        ocultar_spinner_carga: function()
        {
            const spinner = document.getElementById('video_loading_spinner');
            if(spinner)
            {
                spinner.style.display = 'none';
            }
        },

        verificar_listo_para_generar: function()
        {
            this.ready_to_generate = this.video_file && this.people_data && this.people_data.length > 0 && this.plantilla_seleccionada.ID && this.plantilla_seleccionada.ARCHIVO;
        },

        esperar_carga_fuentes: async function()
        {
            if(document.fonts && document.fonts.ready)
            {
                await document.fonts.ready;
            }
            else
            {
                await new Promise(resolve => setTimeout(resolve, 1000));
            }

            await new Promise(resolve => setTimeout(resolve, 500));
        },

        generate_videos: async function()
        {
            if(!this.video_file || !this.people_data || this.people_data.length === 0 || !this.plantilla_seleccionada.ID)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Faltan datos',
                    text: 'Por favor selecciona una plantilla de video e ingresa un nombre o sube un CSV antes de generar',
                    backdrop: true
                });
                return;
            }

            await this.esperar_carga_fuentes();

            const user_agent = navigator.userAgent.toLowerCase();
            const is_chrome = user_agent.includes('chrome') && !user_agent.includes('edg');
            let confirm_html = `Se van a generar <strong>${this.people_data.length}</strong> video(s) personalizado(s)<br><br>Esta operación puede tomar varios minutos`;
            
            if(!is_chrome)
            {
                confirm_html = `
                    <div class="text-left">
                        <p>Se van a generar <strong>${this.people_data.length}</strong> video(s) personalizado(s)</p>
                        <div class="alert alert-warning mt-3 mb-3">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Recomendación:</strong> Para una mejor experiencia, 
                            te sugerimos usar <strong>Chrome</strong>.
                        </div>
                        <p class="text-muted">Esta operación puede tomar varios minutos</p>
                    </div>
                `;
            }

            const result = await Swal.fire({
                title: '¿Generar videos?',
                html: confirm_html,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3699ff',
                cancelButtonColor: '#d33',
                confirmButtonText: '¡Sí, generar!',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                backdrop: true,
                width: !is_chrome ? '500px' : '400px'
            });

            if(!result.isConfirmed)
            {
                return;
            }

            Swal.fire({
                title: 'Generando videos...',
                html: `
                    <div class="progress mb-3" style="height: 25px; overflow: hidden; background-color: #E4E6EF;">
                        <div class="progress-bar bg-primary" role="progressbar" id="swal-progress-bar" style="width: 0%; transition: width 0.3s ease;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                    </div>
                    <p id="swal-progress-text" class="text-center mb-2">Iniciando generación...</p>
                    <div class="text-center">
                        <small class="text-muted">No cierres esta ventana mientras se generan los videos</small>
                    </div>
                `,
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                backdrop: true,
                width: '500px'
            });

            const progress_bar = document.getElementById('progress_bar');
            const progress_fill = document.getElementById('progress_fill');
            const download_container = document.getElementById('download_links_container');
            if(progress_bar) progress_bar.style.display = 'block';
            if(download_container) download_container.innerHTML = ''; 
            this.generated_videos = [];
            this.update_swal_progress(0, 'Preparando generación de videos...');
            const template = this.text_template;
            const font_size = parseFloat(this.font_size) || 60;
            const font_color = this.font_color || '#FFFFFF';
            const font_family = this.font_family || "'Montserrat'";
            const position_vertical = parseFloat(this.text_position) || 45;
            const position_horizontal = parseFloat(this.text_position_horizontal) || 19;
            const text_duration = parseFloat(this.duration) || 7;
            const texto_breve_duration = parseFloat(this.texto_breve_duration) || 7;
            const fade_duration = 0.5;
            const texto_breve = this.texto_breve || '';
            const texto_breve_font_size = parseFloat(this.texto_breve_font_size) || 30;
            const texto_breve_font_color = this.texto_breve_font_color || '#FFFFFF';
            const texto_breve_font_family = this.texto_breve_font_family || 'Arial';
            const texto_breve_position_vertical = parseFloat(this.texto_breve_position) || 20;
            const texto_breve_position_horizontal = parseFloat(this.texto_breve_position_horizontal) || 50;
            const preferred_mime = this.get_preferred_mime_type();
            this.update_swal_progress(5, `Iniciando generación de ${this.people_data.length} video(s)...`);
            for(let i = 0; i < this.people_data.length; i++)
            {
                try
                {
                    const person = this.people_data[i];
                    const progress_start = Math.round(5 + ((i) / this.people_data.length) * 90);
                    const progress_end = Math.round(5 + ((i + 1) / this.people_data.length) * 90);
                    progress_fill.style.width = progress_start + '%';
                    progress_fill.textContent = progress_start + '%';
                    this.update_swal_progress(progress_start, `Preparando video para ${person.name}...`);
                    // ============= CONFIGURACIÓN DEL VIDEO =============
                    const video = document.createElement('video');
                    video.crossOrigin = 'anonymous';
                    video.muted = true;
                    video.volume = 0;
                    video.playsInline = true;
                    video.controls = false;
                    video.playbackRate = 1.0;
                    const array_buffer = await this.video_file.arrayBuffer();
                    const blob = new Blob([array_buffer], {type: this.video_file.type});
                    this.update_swal_progress(progress_start + 5, `Preparando video en memoria para ${person.name}...`);
                    const reader = new FileReader();
                    const data_url = await new Promise((resolve, reject) => {
                        reader.onload = () => resolve(reader.result);
                        reader.onerror = reject;
                        reader.readAsDataURL(blob);
                    });
                    video.src = data_url;
                    video.preload = 'auto';
                    await new Promise((resolve, reject) => {
                        const timeout = setTimeout(() => reject(new Error('Timeout cargando video')), 60000);
                        video.addEventListener('loadedmetadata', () => {
                            clearTimeout(timeout);
                            resolve();
                        }, {once: true});
                        video.addEventListener('error', (e) => {
                            clearTimeout(timeout);
                            reject(new Error('Error cargando video: ' + e.message));
                        }, {once: true});
                        video.load();
                    });
                    await this.sleep(500);
                    const original_width = video.videoWidth || 1280;
                    const original_height = video.videoHeight || 720;
                    let video_width = original_width;
                    let video_height = original_height;
                    if(video_height > 720)
                    {
                        const scale_factor = 720 / video_height;
                        video_height = 720;
                        video_width = Math.round(original_width * scale_factor);
                    }
                    if(video_width > 1280)
                    {
                        const scale_factor = 1280 / video_width;
                        video_width = 1280;
                        video_height = Math.round(video_height * scale_factor);
                    }
                    const video_duration = video.duration;
                    //  ============= CONFIGURACIÓN DEL CANVAS =============
                    const canvas = document.createElement('canvas');
                    canvas.width = video_width;
                    canvas.height = video_height;
                    const ctx = canvas.getContext('2d', {
                        alpha: false,
                        desynchronized: false,
                        willReadFrequently: false
                    });
                    const fps = 24;
                    const canvas_stream = canvas.captureStream();
                    // ============= CAPTURA DE AUDIO =============
                    let combined_stream = canvas_stream;
                    try {
                        let video_stream = null;
                        if(video.captureStream)
                        {
                            video_stream = video.captureStream();
                        }
                        else if(video.mozCaptureStream)
                        {
                            video_stream = video.mozCaptureStream();
                        }
                        if(video_stream)
                        {
                            const audio_tracks = video_stream.getAudioTracks();
                            if(audio_tracks && audio_tracks.length > 0)
                            {
                                audio_tracks.forEach(track =>
                                {
                                    combined_stream.addTrack(track);
                                });
                            }
                        }
                    } catch(audio_error) {
                        console.warn('No se pudo capturar audio:', audio_error);
                    }
                    //  ============= CONFIGURACIÓN DEL MEDIARECORDER =============
                    const pixels = video_width * video_height;
                    const base_bitrate = Math.max(4000000, pixels * 0.12);
                    const recorder_options = {
                        mimeType: preferred_mime,
                        videoBitsPerSecond: base_bitrate,
                        audioBitsPerSecond: 128000,
                        videoKeyFrameIntervalDuration: 2000
                    };
                    const recorder = new MediaRecorder(combined_stream, recorder_options);
                    const chunks = [];
                    recorder.ondataavailable = (e) => {
                        if(e.data && e.data.size > 0) {
                            chunks.push(e.data);
                        }
                    };
                    const recording_finished = new Promise((resolve) => {
                        recorder.onstop = () => {
                            setTimeout(resolve, 200);
                        };
                    });
                    // ============= CONFIGURACIÓN DEL TEXTO =============
                    const text = template || person.name;
                    const scaled_font_size = font_size * (video_width / 800);
                    const y_position = (video_height * position_vertical) / 100;
                    const x_position = (video_width * position_horizontal) / 100;

                    const texto_breve_scaled_font_size = texto_breve_font_size * (video_width / 800);
                    const texto_breve_y_position = (video_height * texto_breve_position_vertical) / 100;
                    const texto_breve_x_position = (video_width * texto_breve_position_horizontal) / 100;
                    ctx.font = `bold ${scaled_font_size}px ${font_family}`;
                    ctx.fillStyle = font_color;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.shadowColor = 'transparent';
                    ctx.shadowBlur = 0;
                    ctx.shadowOffsetX = 0;
                    ctx.shadowOffsetY = 0;
                    const progress_generating = Math.round(progress_start + (progress_end - progress_start) * 0.3);
                    this.update_swal_progress(progress_generating, `Generando video para ${person.name}...`);
                    // ============= FUNCIÓN DE RENDERIZADO =============
                    const self = this;
                    let frame_count = 0;
                    let last_update = 0;
                    let video_ended = false;
                    function drawFrame()
                    {
                        if(video.ended || video_ended) {
                            if(recorder.state === 'recording') {
                                recorder.stop();
                            }
                            return;
                        }

                        if(video.readyState < 2 || video.paused) {
                            requestAnimationFrame(drawFrame);
                            return;
                        }

                        const time_until_end = video_duration - video.currentTime;
                        if(time_until_end > 0.1 && video.readyState < 4)
                        {
                            requestAnimationFrame(drawFrame);
                            return;
                        }
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                        const t = video.currentTime;
                        let alpha = 1;
                        let texto_breve_alpha = 1;

                        if(text_duration > 0)
                        {
                            if(t < text_duration - fade_duration)
                            {
                                alpha = 1;
                            }
                            else if(t < text_duration)
                            {
                                alpha = 1 - ((t - (text_duration - fade_duration)) / fade_duration);
                            }
                            else
                            {
                                alpha = 0;
                            }
                        }
                        else
                        {
                            const fade_start = video_duration - fade_duration;
                            if(t < fade_start)
                            {
                                alpha = 1;
                            }
                            else if(t <= video_duration)
                            {
                                alpha = 1 - (t - fade_start) / fade_duration;
                            }
                            else
                            {
                                alpha = 0;
                            }
                        }

                        if(texto_breve && texto_breve.trim() !== '')
                        {
                            if(texto_breve_duration > 0)
                            {
                                if(t < texto_breve_duration - fade_duration)
                                {
                                    texto_breve_alpha = 1;
                                }
                                else if(t < texto_breve_duration)
                                {
                                    texto_breve_alpha = 1 - ((t - (texto_breve_duration - fade_duration)) / fade_duration);
                                }
                                else
                                {
                                    texto_breve_alpha = 0;
                                }
                            }
                            else
                            {
                                const fade_start = video_duration - fade_duration;
                                if(t < fade_start)
                                {
                                    texto_breve_alpha = 1;
                                }
                                else if(t <= video_duration)
                                {
                                    texto_breve_alpha = 1 - (t - fade_start) / fade_duration;
                                }
                                else
                                {
                                    texto_breve_alpha = 0;
                                }
                            }
                        }  
                        if(alpha > 0) {
                            ctx.save();
                            ctx.globalAlpha = Math.max(0, Math.min(1, alpha));
                            ctx.font = `bold ${scaled_font_size}px ${font_family}`;
                            ctx.fillStyle = font_color;
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            self.draw_multiline_text(ctx, text, x_position, y_position, 1.2);
                            ctx.restore();
                        }

                        if(texto_breve && texto_breve.trim() !== '' && texto_breve_alpha > 0) {
                            ctx.save();
                            ctx.globalAlpha = Math.max(0, Math.min(1, texto_breve_alpha));
                            ctx.font = `bold ${texto_breve_scaled_font_size}px ${texto_breve_font_family}`;
                            ctx.fillStyle = texto_breve_font_color;
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            self.draw_multiline_text(ctx, texto_breve, texto_breve_x_position, texto_breve_y_position, 1.2);
                            ctx.restore();
                        }
                        frame_count++;
                        if(frame_count % 60 === 0) 
                        {
                            const video_progress = video.currentTime / video_duration;
                            const progress_current = Math.round(progress_start + (progress_end - progress_start) * (0.3 + video_progress * 0.6));
                            self.update_swal_progress(progress_current, `Generando video para ${person.name}...`);
                        }

                        if(!video.ended && !video_ended) {
                            requestAnimationFrame(drawFrame);
                        }
                    }
                    // ============= INICIAR GRABACIÓN =============
                    try 
                    {
                        await video.play();
                    } 
                    catch(play_error) 
                    {
                        throw new Error('No se pudo reproducir el video');
                    }

                    await new Promise(resolve => {
                        let check_count = 0;
                        const check_playing = () => {
                            if(!video.paused && video.currentTime > 0 && video.readyState >= 3)
                            {
                                check_count++;
                                if(check_count > 3)
                                {
                                    resolve();
                                }
                                else
                                {
                                    requestAnimationFrame(check_playing);
                                }
                            }
                            else
                            {
                                check_count = 0;
                                requestAnimationFrame(check_playing);
                            }
                        };
                        check_playing();
                    });
                    recorder.start(100);
                    requestAnimationFrame(drawFrame);
                    await new Promise((resolve) => {
                        let resolved = false;

                        video.addEventListener('ended', () => {
                            video_ended = true;
                            setTimeout(() => {
                                if(!resolved) {
                                    resolved = true;
                                    if(recorder.state === 'recording') {
                                        recorder.stop();
                                    }
                                    resolve();
                                }
                            }, 300);
                        }, {once: true});

                        setTimeout(() => {
                            if(!resolved && !video_ended) 
                            {
                                resolved = true;
                                video_ended = true;
                                if(recorder.state === 'recording') 
                                {
                                    recorder.stop();
                                }
                                resolve();
                            }
                        }, (video_duration + 1) * 1000);
                    });
                    await recording_finished;
                    // ============= CREAR BLOB Y ARCHIVO =============
                    const recorded_blob = new Blob(chunks, {type: preferred_mime || 'video/webm'});
                    const file_ext = preferred_mime.includes('mp4') ? 'mp4' : 'webm';
                    const file_url = URL.createObjectURL(recorded_blob);
                    const categoria = this.plantilla_seleccionada.CATEGORIA ? this.plantilla_seleccionada.CATEGORIA.replace(/\s+/g, '_') : 'sin_categoria';
                    const nombre_alumno = person.name.replace(/\s+/g, '_');
                    const filename = `${nombre_alumno}_${categoria}.${file_ext}`;
                    const entry = {
                        name: person.name, 
                        url: file_url, 
                        blob: recorded_blob, 
                        ext: file_ext, 
                        filename: filename,
                        size: recorded_blob.size
                    };
                    this.generated_videos.push(entry);
                    // ============= LIMPIEZA =============
                    video.src = '';
                    video.load();
                    video.src = '';
                    video.load();
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    combined_stream.getTracks().forEach(track => track.stop());
                    const progress_after = Math.round(5 + ((i + 1) / this.people_data.length) * 90);
                    progress_fill.style.width = progress_after + '%';
                    progress_fill.textContent = progress_after + '%';
                    this.update_swal_progress(progress_after, `Video ${i + 1}/${this.people_data.length} completado`);
                    await this.sleep(150);
                }
                catch(error)
                {
                    this.update_swal_progress(progress_start, `Error: ${error.message}`);
                    toastr.error(`Error generando video para ${this.people_data[i].name}: ${error.message}`);
                }
            }
            // ============= FINALIZACIÓN =============o
            this.update_swal_progress(95, 'Finalizando generación...');
            await this.sleep(50);
            this.update_swal_progress(100, `¡Completado! ${this.generated_videos.length} video(s) generado(s)`);
            if(download_container)
            {
                download_container.innerHTML = '';
                this.generated_videos.forEach(v => {
                    const download_item = document.createElement('div');
                    download_item.className = 'download-item d-flex align-items-center justify-content-between p-4';
                    download_item.innerHTML = `
                        <div class="download-item-info d-flex align-items-center">
                            <div class="download-item-icon d-flex align-items-center justify-content-center rounded-circle mr-3">
                                <i class="fas fa-video"></i>
                            </div>
                            <div class="download-item-details flex-fill">
                                <div class="download-item-title">${v.name}</div>
                                <div class="download-item-format">${v.ext.toUpperCase()} - ${this.formatear_peso(v.size)}</div>
                            </div>
                        </div>
                        <a href="${v.url}" download="${v.filename}" class="download-item-btn">
                            <i class="fas fa-download mr-1"></i>Descargar
                        </a>
                    `;
                    download_container.appendChild(download_item);
                });
            }
            this.videos_generados = this.generated_videos.map((video, index) => ({
                id: index + 1,
                filename: video.filename,
                size: video.size,
                timestamp: 'ahora',
                url: video.url,
                blob: video.blob
            }));
            Swal.fire({
                icon: 'success',
                title: '¡Videos generados!',
                html: `
                    <p>Se han generado <strong>${this.generated_videos.length}</strong> video(s) exitosamente</p>
                    <p>Puedes descargarlos individualmente o todos en un archivo ZIP</p>
                `,
                confirmButtonText: 'Ver videos',
                confirmButtonColor: '#3699ff',
                backdrop: true
            });
        },

        update_swal_progress: function(percent, text)
        {
            const swal_content = Swal.getContent();
            if(swal_content)
            {
                const progress_bar = swal_content.querySelector('#swal-progress-bar');
                const progress_text = swal_content.querySelector('#swal-progress-text');
                if(progress_bar)
                {
                    progress_bar.style.width = percent + '%';
                    progress_bar.setAttribute('aria-valuenow', percent);
                    progress_bar.textContent = percent + '%';
                    progress_bar.offsetHeight;
                }
                if(progress_text)
                {
                    progress_text.textContent = text;
                }
            }
            const main_progress_bar = document.getElementById('progress_fill');
            const main_progress_container = document.getElementById('progress_bar');
            if(main_progress_bar && main_progress_container)
            {
                main_progress_bar.style.width = percent + '%';
                main_progress_bar.textContent = percent + '%';
                main_progress_container.style.display = 'block';
                main_progress_bar.offsetHeight;
            }
        },

        get_preferred_mime_type: function()
        {
            const candidates = [
                'video/mp4;codecs=avc1.42E01E,mp4a.40.2',
                'video/mp4',
                'video/webm;codecs=vp9,opus',
                'video/webm;codecs=vp8,opus',
                'video/webm'
            ];
            for(const t of candidates)
            {
                if(MediaRecorder.isTypeSupported && MediaRecorder.isTypeSupported(t)) return t;
            }
            return '';
        },

        sleep: function(ms)
        {
            return new Promise(r => setTimeout(r, ms));
        },

        mostrar_advertencia_firefox: function()
        {
            const user_agent = navigator.userAgent.toLowerCase();
            const is_chrome = user_agent.includes('chrome') && !user_agent.includes('edg');
            const browser_warning = document.getElementById('firefox-warning');
            
            if(!is_chrome && browser_warning)
            {
                browser_warning.classList.remove('d-none');
                browser_warning.classList.add('d-block');
            }
        },

        generate_images: async function()
        {
            if(!this.video_file || !this.people_data || this.people_data.length === 0 || !this.plantilla_seleccionada.ID)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'Faltan datos',
                    text: 'Por favor selecciona una plantilla de imagen e ingresa un nombre o sube un CSV antes de generar',
                    backdrop: true
                });
                return;
            }
            await this.esperar_carga_fuentes();
            await new Promise(resolve => setTimeout(resolve, 200));
            const result = await Swal.fire({
                title: '¿Generar imágenes?',
                html: `Se van a generar <strong>${this.people_data.length}</strong> imagen(es) personalizada(s)<br><br>Esta operación puede tomar algunos segundos`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3699ff',
                cancelButtonColor: '#d33',
                confirmButtonText: '¡Sí, generar!',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                backdrop: true
            });
            if(!result.isConfirmed)
            {
                return;
            }
            Swal.fire({
                title: 'Generando imágenes...',
                html: `
                    <div class="progress mb-3" style="height: 25px; overflow: hidden; background-color: #E4E6EF;">
                        <div class="progress-bar bg-primary" role="progressbar" id="swal-progress-bar" style="width: 0%; transition: width 0.3s ease;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                    </div>
                    <p id="swal-progress-text" class="text-center mb-2">Iniciando generación...</p>
                    <div class="text-center">
                        <small class="text-muted">No cierres esta ventana mientras se generan las imágenes</small>
                    </div>
                `,
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                backdrop: true,
                width: '500px',
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            const progress_bar = document.getElementById('progress_bar');
            const progress_fill = document.getElementById('progress_fill');
            const download_container = document.getElementById('download_links_container');
            if(progress_bar) progress_bar.style.display = 'block';
            if(download_container) download_container.innerHTML = '';
            this.generated_videos = [];
            this.update_swal_progress(0, 'Preparando generación de imágenes...');
            const template = this.text_template;
            const font_size = parseFloat(this.font_size) || 60;
            const font_color = this.font_color || '#FFFFFF';
            const font_family = this.font_family || "'Montserrat'";
            const position_vertical = parseFloat(this.text_position) || 45;
            const position_horizontal = parseFloat(this.text_position_horizontal) || 19;
            // Variables para texto breve
            const texto_breve = this.texto_breve || '';
            const texto_breve_font_size = parseFloat(this.texto_breve_font_size) || 30;
            const texto_breve_font_color = this.texto_breve_font_color || '#FFFFFF';
            const texto_breve_font_family = this.texto_breve_font_family || 'Arial';
            const texto_breve_position_vertical = parseFloat(this.texto_breve_position) || 20;
            const texto_breve_position_horizontal = parseFloat(this.texto_breve_position_horizontal) || 50;
            const image_source = new Image();
            image_source.crossOrigin = 'anonymous';
            await new Promise((resolve, reject) => {
                image_source.onload = resolve;
                image_source.onerror = reject;
                image_source.src = URL.createObjectURL(this.video_file);
            });
            this.update_swal_progress(10, `Iniciando generación de ${this.people_data.length} imagen(es)...`);
            for(let i = 0; i < this.people_data.length; i++)
            {
                try
                {
                    const person = this.people_data[i];
                    const progress_start = Math.round(10 + ((i) / this.people_data.length) * 85);
                    const progress_end = Math.round(10 + ((i + 1) / this.people_data.length) * 85); 
                    this.update_swal_progress(progress_start, `Generando imagen para ${person.name}...`);
                    const canvas = document.createElement('canvas');
                    canvas.width = image_source.width;
                    canvas.height = image_source.height;
                    const ctx = canvas.getContext('2d');
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.font = `12px Arial`;
                    ctx.drawImage(image_source, 0, 0, canvas.width, canvas.height);
                    const text = template || person.name;
                    const scaled_font_size = font_size * (canvas.width / 800);
                    const y_position = (canvas.height * position_vertical) / 100;
                    const x_position = (canvas.width * position_horizontal) / 100;
                    ctx.font = `bold ${scaled_font_size}px ${font_family}`;
                    ctx.fillStyle = font_color;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    this.draw_multiline_text(ctx, text, x_position, y_position, 1.2);
                    // Dibujar texto breve si existe
                    if(texto_breve.trim() !== '')
                    {
                        const texto_breve_scaled_font_size = texto_breve_font_size * (canvas.width / 800);
                        const texto_breve_y_position = (canvas.height * texto_breve_position_vertical) / 100;
                        const texto_breve_x_position = (canvas.width * texto_breve_position_horizontal) / 100;

                        ctx.font = `bold ${texto_breve_scaled_font_size}px ${texto_breve_font_family}`;
                        ctx.fillStyle = texto_breve_font_color;
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        this.draw_multiline_text(ctx, texto_breve, texto_breve_x_position, texto_breve_y_position, 1.2);
                    }
                    const image_blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
                    const file_url = URL.createObjectURL(image_blob);
                    const categoria = this.plantilla_seleccionada.CATEGORIA ? this.plantilla_seleccionada.CATEGORIA.replace(/\s+/g, '_') : 'sin_categoria';
                    const nombre_alumno = person.name.replace(/\s+/g, '_');
                    const filename = `${nombre_alumno}_${categoria}.png`;
                    const entry = {
                        name: person.name,
                        url: file_url,
                        blob: image_blob,
                        ext: 'png',
                        filename: filename
                    };
                    this.generated_videos.push(entry);

                    const progress_after = Math.round(10 + ((i + 1) / this.people_data.length) * 85);
                    if(progress_fill)
                    {
                        progress_fill.style.width = progress_after + '%';
                        progress_fill.textContent = progress_after + '%';
                    }
                    this.update_swal_progress(progress_after, `Lista ${person.name}. (${progress_after}%)`);
                }
                catch(error)
                {
                    toastr.error(`Error generando imagen para ${person.name}: ${error.message}`);
                }
            }
            URL.revokeObjectURL(image_source.src);
            this.update_swal_progress(95, `Finalizando generación...`);
            await this.sleep(50);
            this.update_swal_progress(100, `¡Completado! ${this.generated_videos.length} imagen(es) generada(s)`);
            if(download_container)
            {
                download_container.innerHTML = '';
                this.generated_videos.forEach(v => {
                    const download_item = document.createElement('div');
                    download_item.className = 'download-item d-flex align-items-center justify-content-between p-4';
                    download_item.innerHTML = `
                        <div class="download-item-info d-flex align-items-center">
                            <div class="download-item-icon d-flex align-items-center justify-content-center rounded-circle mr-3">
                                <i class="fas fa-image"></i>
                            </div>
                            <div class="download-item-details flex-fill">
                                <div class="download-item-title">${v.name}</div>
                                <div class="download-item-format">${v.ext.toUpperCase()}</div>
                            </div>
                        </div>
                        <a href="${v.url}" download="${v.filename}" class="download-item-btn">
                            <i class="fas fa-download mr-1"></i>Descargar
                        </a>
                    `;
                    download_container.appendChild(download_item);
                });
            }
            Swal.fire({
                icon: 'success',
                title: '¡Generación completada!',
                html: `Se generaron exitosamente <strong>${this.generated_videos.length}</strong> imagen(es)`,
                confirmButtonColor: '#3699ff',
                confirmButtonText: 'Aceptar',
                backdrop: true
            });
            this.videos_generados = this.generated_videos;
        },

        obtener_videos: async function()
        {
            const response = await axios.get(GLOBAL_APISERVER + '/private/ffl_alumnos/videos/obtener_todos/');
            if(response.data.response === "success")
            {
                this.videos = response.data.data;
                this.videos_excel = response.data.data;
                this.total_de_resultados = response.data.data.length;
                this.calcular_paginas();
            }
        },

        calcular_paginas: function()
        {
            this.total_de_paginas = this.cantidad_registros_elegida ? Math.ceil(this.total_de_resultados / this.cantidad_registros_elegida) : 1;
        },

        cambiar_cantidad_registros: async function()
        {
            this.pagina_actual = 1;
            this.calcular_paginas();
        },

        mover_pagina: async function(pagina)
        {
            if(pagina < 1 || pagina > this.total_de_paginas)
            {
                return;
            }
            this.pagina_actual = pagina;
        },

        eliminar_plantilla_confirmacion: function(plantilla)
        {
            if(!plantilla || !plantilla.ID)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'No hay plantilla seleccionada',
                    text: 'Por favor selecciona una plantilla para eliminar',
                    backdrop: true
                });
                return;
            }

            Swal.fire({
                title: '¿Eliminar plantilla?',
                html: `
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <p class="mb-2">¿Estás seguro de que quieres eliminar esta plantilla?</p>
                        <p class="font-weight-bold text-dark mb-2">${plantilla.NOMBRE_ARCHIVO}</p>
                        <small class="text-muted">
                            Esta acción no se puede deshacer.
                        </small>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3699ff',
                confirmButtonText: '<i class="fas fa-trash mr-1"></i>Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                backdrop: true,
                width: '400px'
            }).then((result) => {
                if(result.isConfirmed)
                {
                    this.eliminar_plantilla(plantilla);
                }
            });
        },

        eliminar_plantilla: async function(plantilla)
        {
            if(!plantilla || !plantilla.ID)
            {
                return;
            }

            Swal.fire({
                title: 'Eliminando plantilla...',
                text: 'Por favor espera mientras se elimina la plantilla',
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                backdrop: true,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            const endpoint = this.tipo_medio_seleccionado === 'VIDEO' 
                ? '/private/webinars/delete_video_plantilla/?id=' 
                : '/private/webinars/delete_imagen_plantilla/?id=';

            const response = await axios.delete(GLOBAL_APISERVER + endpoint + plantilla.ID);
            if(response.data.response === "success")
            {
                Swal.fire({
                    icon: 'success',
                    title: '¡Plantilla eliminada!',
                    text: 'La plantilla se ha eliminado correctamente',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    backdrop: true
                });

                if(this.plantilla_seleccionada.ID === plantilla.ID)
                {
                    this.plantilla_seleccionada = {};
                }
                
                await this.refrescar_plantillas();
            }
            else
            {
                Swal.fire({
                    icon: 'error',
                    title: 'Error al eliminar',
                    text: response.data.message || 'No se pudo eliminar la plantilla',
                    backdrop: true
                });
            }
        },

        descargar_todos_zip: async function()
        {
            if(!this.generated_videos || this.generated_videos.length === 0)
            {
                Swal.fire({
                    icon: 'warning',
                    title: 'No hay videos',
                    text: 'No hay videos generados para descargar',
                    backdrop: true
                });
                return;
            }

            Swal.fire({
                title: 'Preparando descarga ZIP...',
                html: `
                    <div class="progress mb-3" style="height: 25px; overflow: hidden; background-color: #E4E6EF;">
                        <div class="progress-bar" role="progressbar" id="swal-zip-progress-bar" style="width: 0%; background-color: #3699FF; transition: width 0.3s ease;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                    </div>
                    <p id="swal-zip-progress-text" class="text-center mb-2">Preparando archivos...</p>
                `,
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                backdrop: true,
                width: '500px'
            });
            const zip = new JSZip();
            const total_files = this.generated_videos.length;
            for(let i = 0; i < this.generated_videos.length; i++)
            {
                const video = this.generated_videos[i];
                const progress = Math.round(((i + 1) / total_files) * 100);  
                this.update_swal_zip_progress(progress, `Agregando ${video.name}... (${i + 1}/${total_files})`); 
                zip.file(video.filename, video.blob);
                await this.sleep(50);
            }
            this.update_swal_zip_progress(100, 'Comprimiendo archivos...');
            const zip_blob = await zip.generateAsync({
                type: 'blob',
                compression: 'DEFLATE',
                compressionOptions: {
                    level: 1
                }
            }, function updateCallback(metadata)
            {
                const compression_progress = Math.round(metadata.percent);
                // Actualizar progreso de compresión si es necesario
            });
            const zip_url = URL.createObjectURL(zip_blob);
            const download_link = document.createElement('a');
            download_link.href = zip_url;
            download_link.download = `birthday_videos_${new Date().toISOString().split('T')[0]}.zip`;
            download_link.click();
            Swal.fire({
                icon: 'success',
                title: '¡Descarga iniciada!',
                text: `Se está descargando un archivo ZIP con ${total_files} video(s)`,
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false,
                backdrop: true
            });
            setTimeout(() => {
                URL.revokeObjectURL(zip_url);
            }, 5000);
        },

        update_swal_zip_progress: function(percent, text)
        {
            const swal_content = Swal.getContent();
            if(swal_content)
            {
                const progress_bar = swal_content.querySelector('#swal-zip-progress-bar');
                const progress_text = swal_content.querySelector('#swal-zip-progress-text');  
                if(progress_bar)
                {
                    progress_bar.style.width = percent + '%';
                    progress_bar.setAttribute('aria-valuenow', percent);
                    progress_bar.textContent = percent + '%';
                }
                if(progress_text)
                {
                    progress_text.textContent = text;
                }
            }
        },


        generar_mas_videos: function()
        {
            this.videos_generados = [];
            this.generated_videos = [];
            this.current_step = 1;
            this.people_data = [];
            this.text_template = '';
            this.csv_file = null;
            this.csv_file_info = {
                nombre: '',
                peso: '',
                total_registros: 0
            };
            this.single_name_box_active = false;
            this.csv_upload_box_active = false;
            this.people_list_visible = false;
            this.font_size = 40;
            this.font_color = '#FFFFFF';
            this.font_family = "'Montserrat'";
            this.text_position = 45;
            this.text_position_horizontal = 19;
            this.duration = 7;
            this.texto_breve = '';
            this.texto_breve_font_size = 30;
            this.texto_breve_font_color = '#000000';
            this.texto_breve_font_family = 'Arial';
            this.texto_breve_position = 20;
            this.texto_breve_position_horizontal = 50;
            this.texto_breve_duration = 7;
            this.show_texto_breve_config = false;
            this.show_advanced_options = false;
            // Limpiar dropzone CSV si existe
            if(this.dropzone_csv)
            {
                this.dropzone_csv.destroy();
                this.dropzone_csv = null;
            }
            this.verificar_listo_para_generar();
            this.forzar_actualizacion_overlay();
        },

        crear_dropzone_csv: function()
        {
            const th = this;
            const dropzone_element = document.getElementById('dropzone-csv-alumnos');
            if(!dropzone_element)
            {
                return;
            }
            dropzone_element.classList.remove('dz-clickable', 'dz-started', 'dz-max-files-reached');
            const existing_inputs = dropzone_element.querySelectorAll('input[type="file"]');
            existing_inputs.forEach(input => input.remove());
            const existing_previews = dropzone_element.querySelectorAll('.dz-preview');
            existing_previews.forEach(preview => preview.remove());
            Dropzone.autoDiscover = false;
            this.dropzone_csv = new Dropzone("#dropzone-csv-alumnos", {
                url: "#",
                autoProcessQueue: true,
                acceptedFiles: ".csv,text/csv,application/vnd.ms-excel",
                maxFiles: 1,
                maxFilesize: 10,
                addRemoveLinks: false,
                clickable: true,
                dictRemoveFile: "Eliminar",
                dictInvalidFileType: "Tipo de archivo inválido. Solo se permiten archivos CSV",
                dictMaxFilesExceeded: "Solo se permite un archivo",
                dictFileTooBig: "El archivo es demasiado grande ({{filesize}}MB). Tamaño máximo: {{maxFilesize}}MB",
                dictCancelUpload: "Cancelar",
                dictFallbackMessage: "Tu navegador no soporta la carga de archivos mediante arrastrar y soltar.",
            });
            this.dropzone_csv.on("error", function(file, errorMessage)
            {
                toastr.error(errorMessage);
                th.dropzone_csv.element.classList.add('dropzone-danger');
                th.dropzone_csv.element.classList.remove('dropzone-success');
            });
            this.dropzone_csv.on("addedfile", function(file)
            {
                if(th.dropzone_csv.files.length > 1)
                {
                    toastr.error('Solo se permite un archivo a la vez');
                    th.dropzone_csv.removeFile(th.dropzone_csv.files[0]);
                }
                if(!file.name.toLowerCase().endsWith('.csv'))
                {
                    toastr.error('Solo se permiten archivos CSV');
                    th.dropzone_csv.removeFile(file);
                    return;
                }
            });
            this.dropzone_csv.on("success", function(file)
            {
                // Validar contenido del archivo
                th.validar_y_procesar_csv(file);
            });
            this.dropzone_csv.on("removedfile", function(file)
            {
                th.limpiar_csv();
            });
            this.dropzone_csv.on("maxfilesexceeded", function(file)
            {
                th.dropzone_csv.removeFile(th.dropzone_csv.files[0]);
            });
            setTimeout(() => {
                const hidden_input = th.dropzone_csv.hiddenFileInput;
                if(hidden_input)
                {
                    hidden_input.removeAttribute('multiple');
                    hidden_input.setAttribute('accept', '.csv,text/csv,application/vnd.ms-excel');
                }
            }, 100);
        },

        validar_y_procesar_csv: function(file)
        {
            const self = this;
            Papa.parse(file, {
                complete: function(results)
                {
                    // Validar contenido
                    const data = results.data;
                    let count = 0;
                    self.people_data = [];    
                    for(let i = 0; i < data.length; i++)
                    {
                        const row = data[i];
                        if(row && row.length >= 1 && row[0])
                        {
                            const name = row[0].trim();
                            if(!name)
                            {
                                continue;
                            }
                            if(i === 0 && (name.toLowerCase() === 'nombre' || name.toLowerCase() === 'name'))
                            {
                                continue;
                            }
                            self.people_data.push({
                                name: name
                            });
                            count++;
                        }
                    }
                    if(count === 0)
                    {
                        // Archivo inválido - remover y mostrar error
                        self.dropzone_csv.removeFile(file);
                        toastr.error('El archivo CSV está vacío o no contiene nombres válidos');
                        return;
                    } 
                    // Archivo válido - mostrar success y actualizar info
                    self.dropzone_csv.element.classList.add('dropzone-success');
                    self.dropzone_csv.element.classList.remove('dropzone-danger');
                    self.csv_file_info.nombre = file.name;
                    self.csv_file_info.peso = self.formatear_peso(file.size);
                    self.csv_file_info.total_registros = count;
                    self.verificar_listo_para_generar();
                    self.forzar_actualizacion_overlay();
                    toastr.success('Archivo CSV cargado: ' + file.name);
                    toastr.success(`${count} nombre(s) cargado(s) correctamente`);
                },
                error: function(error)
                {
                    self.dropzone_csv.removeFile(file);
                    toastr.error('Error al procesar CSV: ' + error.message);
                }
            });
        },

        limpiar_csv: function()
        {
            if(this.dropzone_csv)
            {
                this.dropzone_csv.removeAllFiles();
                this.dropzone_csv.element.classList.remove('dropzone-success');
                this.dropzone_csv.element.classList.remove('dropzone-danger');
                this.dropzone_csv.element.classList.add('dropzone-primary');
            }
            this.csv_file_info = {
                nombre: '',
                peso: '',
                total_registros: 0
            };
            this.people_data = [];
            this.verificar_listo_para_generar();
            this.forzar_actualizacion_overlay();
        }
    }
});
